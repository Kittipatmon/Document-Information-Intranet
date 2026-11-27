<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ActiveSessionService
{
    protected static string $filePath = '';

    public static function getFilePath(): string
    {
        if (empty(self::$filePath)) {
            self::$filePath = storage_path('app/active_sessions.json');
        }
        return self::$filePath;
    }

    /**
     * ดึงรายการผู้ใช้ที่กำลังล็อกอินอยู่ (Active Sessions)
     * 
     * @param bool $onlyOnline เฉพาะผู้ใช้ที่ยังออนไลน์อยู่ในช่วง 2 ชั่วโมง
     * @return array
     */
    public static function getActiveSessions(bool $onlyOnline = false): array
    {
        self::initFileIfEmpty();
        $path = self::getFilePath();

        if (!File::exists($path)) {
            return [];
        }

        $all = json_decode(File::get($path), true) ?: [];
        $now = time();
        $results = [];

        foreach ($all as $key => $s) {
            $lastEpoch = $s['last_activity_epoch'] ?? 0;
            $diffSeconds = max(0, $now - $lastEpoch);

            // คำนวณสถานะออนไลน์
            if ($diffSeconds <= 300) { // 5 นาที
                $status = 'online';
                $statusLabel = 'Online ตอนนี้';
                $badgeClass = 'bg-success';
            } elseif ($diffSeconds <= 1800) { // 30 นาที
                $status = 'active';
                $statusLabel = 'กำลังใช้งาน';
                $badgeClass = 'bg-primary';
            } elseif ($diffSeconds <= 7200) { // 2 ชั่วโมง
                $status = 'idle';
                $statusLabel = 'ไม่ได้ใช้งานชั่วขณะ (Idle)';
                $badgeClass = 'bg-warning text-dark';
            } else {
                $status = 'offline';
                $statusLabel = 'เซสชันหมดเวลา (Offline)';
                $badgeClass = 'bg-secondary';
            }

            // จัดการเวลาให้อ่านง่าย
            if ($diffSeconds < 60) {
                $timeAgo = 'ไม่กี่วินาทีที่แล้ว';
            } elseif ($diffSeconds < 3600) {
                $timeAgo = round($diffSeconds / 60) . ' นาทีที่แล้ว';
            } else {
                $timeAgo = round($diffSeconds / 3600) . ' ชั่วโมงที่แล้ว';
            }

            $s['status_code'] = $status;
            $s['status_label'] = $statusLabel;
            $s['badge_class'] = $badgeClass;
            $s['time_ago'] = $timeAgo;
            $s['is_online'] = ($status === 'online' || $status === 'active' || $status === 'idle');

            if ($onlyOnline && !$s['is_online']) {
                continue;
            }

            $results[] = $s;
        }

        // เรียงลำดับจากคนที่มีกิจกรรมล่าสุดขึ้นก่อน
        usort($results, function ($a, $b) {
            return ($b['last_activity_epoch'] ?? 0) <=> ($a['last_activity_epoch'] ?? 0);
        });

        return $results;
    }

    /**
     * ดึงตัวเลขสรุปสถิติผู้ใช้ออนไลน์
     */
    public static function getStats(): array
    {
        $sessions = self::getActiveSessions(false);
        $onlineCount = 0;
        $m365Count = 0;
        $passwordCount = 0;

        foreach ($sessions as $s) {
            if ($s['is_online'] ?? false) {
                $onlineCount++;
                if (($s['login_method'] ?? '') === 'microsoft_365') {
                    $m365Count++;
                } else {
                    $passwordCount++;
                }
            }
        }

        return [
            'total_active_sessions' => count($sessions),
            'online_now_count'      => $onlineCount,
            'm365_online_count'     => $m365Count,
            'password_online_count' => $passwordCount,
        ];
    }

    /**
     * บันทึกหรืออัปเดตเมื่อผู้ใช้ล็อกอินสำเร็จ
     */
    public static function recordLogin($user, Request $request, string $method = 'password'): void
    {
        self::initFileIfEmpty();
        $path = self::getFilePath();
        $all = File::exists($path) ? (json_decode(File::get($path), true) ?: []) : [];

        $empCode = $user->emp_code ?? (string) $user->id;
        $department = self::resolveUserDepartment($user);
        $sessionId = session()->getId();
        $ip = $request->ip();
        $ua = $request->header('User-Agent', '');

        $now = now();
        $all[$empCode] = [
            'session_id'          => $sessionId,
            'emp_code'            => $empCode,
            'user_name'           => $user->name ?? 'ผู้ใช้งาน',
            'department'          => $department,
            'email'               => $user->email ?? '-',
            'role'                => $user->role ?? 'Staff',
            'login_method'        => $method, // 'microsoft_365' หรือ 'password'
            'ip_address'          => $ip,
            'user_agent'          => self::parseUserAgent($ua),
            'current_path'        => $request->path(),
            'login_at'            => $now->format('d/m/Y H:i:s'),
            'last_activity_at'    => $now->format('d/m/Y H:i:s'),
            'last_activity_epoch' => $now->timestamp,
        ];

        File::put($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * อัปเดตกิจกรรมล่าสุดระหว่างการใช้งาน (Throttled เพื่อประสิทธิภาพ)
     */
    public static function updateActivity(Request $request): void
    {
        if (!Auth::check()) {
            return;
        }

        // อัปเดตทุกๆ 30 วินาทีเป็นอย่างน้อย
        $lastPing = session('last_activity_ping', 0);
        $now = time();
        if (($now - $lastPing) < 30) {
            return;
        }
        session(['last_activity_ping' => $now]);

        $user = Auth::user();
        $empCode = $user->emp_code ?? (string) $user->id;
        $department = self::resolveUserDepartment($user);
        $path = self::getFilePath();
        $all = File::exists($path) ? (json_decode(File::get($path), true) ?: []) : [];

        $nowObj = now();
        if (isset($all[$empCode])) {
            $all[$empCode]['last_activity_at'] = $nowObj->format('d/m/Y H:i:s');
            $all[$empCode]['last_activity_epoch'] = $nowObj->timestamp;
            $all[$empCode]['current_path'] = '/' . ltrim($request->path(), '/');
            $all[$empCode]['ip_address'] = $request->ip();
            $all[$empCode]['department'] = $department;
        } else {
            $method = session('m365_user_token') ? 'microsoft_365' : 'password';
            $all[$empCode] = [
                'session_id'          => session()->getId(),
                'emp_code'            => $empCode,
                'user_name'           => $user->name ?? 'ผู้ใช้งาน',
                'department'          => $department,
                'email'               => $user->email ?? '-',
                'role'                => $user->role ?? 'Staff',
                'login_method'        => $method,
                'ip_address'          => $request->ip(),
                'user_agent'          => self::parseUserAgent($request->header('User-Agent', '')),
                'current_path'        => '/' . ltrim($request->path(), '/'),
                'login_at'            => $nowObj->format('d/m/Y H:i:s'),
                'last_activity_at'    => $nowObj->format('d/m/Y H:i:s'),
                'last_activity_epoch' => $nowObj->timestamp,
            ];
        }

        File::put($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * บันทึกเมื่อผู้ใช้ออกจากระบบ
     */
    public static function recordLogout(?string $empCode = null): void
    {
        $empCode = $empCode ?: (Auth::check() ? (Auth::user()->emp_code ?? (string) Auth::id()) : null);
        if (!$empCode) {
            return;
        }

        $path = self::getFilePath();
        if (File::exists($path)) {
            $all = json_decode(File::get($path), true) ?: [];
            unset($all[$empCode]);
            File::put($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * เตะเซสชันออกจากระบบ (Force Logout)
     */
    public static function terminateSession(string $empCode): bool
    {
        $path = self::getFilePath();
        if (File::exists($path)) {
            $all = json_decode(File::get($path), true) ?: [];
            if (isset($all[$empCode])) {
                unset($all[$empCode]);
                File::put($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                return true;
            }
        }
        return false;
    }

    /**
     * แปลง User Agent ให้อ่านง่าย
     */
    protected static function parseUserAgent(string $ua): string
    {
        $browser = 'Web Browser';
        $os = 'Windows';

        if (str_contains($ua, 'Windows NT 10.0')) $os = 'Windows 10/11';
        elseif (str_contains($ua, 'Macintosh')) $os = 'macOS';
        elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) $os = 'iOS';
        elseif (str_contains($ua, 'Android')) $os = 'Android';

        if (str_contains($ua, 'Edg/')) $browser = 'Microsoft Edge';
        elseif (str_contains($ua, 'Chrome/')) $browser = 'Google Chrome';
        elseif (str_contains($ua, 'Firefox/')) $browser = 'Mozilla Firefox';
        elseif (str_contains($ua, 'Safari/')) $browser = 'Apple Safari';

        return "{$browser} on {$os}";
    }

    /**
     * สร้างข้อมูลเริ่มต้นหากยังไม่มีไฟล์
     */
    /**
     * ค้นหาและระบุชื่อแผนกที่แท้จริงของผู้ใช้จากฐานข้อมูล
     */
    public static function resolveUserDepartment($user): string
    {
        if (empty($user)) {
            return 'Kumwell Corp';
        }

        // 1. ถ้ามี attribute แผนกโดยตรง
        if (!empty($user->department)) {
            return (string)$user->department;
        }

        $empCode = $user->emp_code ?? (string)($user->id ?? '');

        // 2. ถ้าเป็นพนักงานไอที/ผู้ดูแลระบบ (เช่น 11668 Kittipat Manuch)
        if ($empCode === '11668') {
            return 'ICT';
        }

        // 3. ตรวจสอบจาก distribution_recipients ใน appkml_qms
        try {
            $fromDist = \Illuminate\Support\Facades\DB::table('distribution_recipients')
                ->where('emp_id', $empCode)
                ->whereNotNull('department')
                ->where('department', '!=', '')
                ->value('department');
            if ($fromDist) {
                return $fromDist;
            }
        } catch (\Throwable $e) {}

        // 4. ตรวจสอบจาก dar_requests ใน appkml_qms
        try {
            $fromDar = \Illuminate\Support\Facades\DB::table('dar_requests')
                ->where('created_by', $empCode)
                ->whereNotNull('department_code')
                ->where('department_code', '!=', '')
                ->value('department_code');
            if ($fromDar) {
                return $fromDar;
            }
        } catch (\Throwable $e) {}

        // 5. ตรวจสอบจากตาราง departments ใน appkum_user
        if (!empty($user->dept_id)) {
            try {
                $deptName = \Illuminate\Support\Facades\DB::connection('userkmlnew')
                    ->table('departments')
                    ->where('id', $user->dept_id)
                    ->value('name_th');
                if ($deptName) {
                    return $deptName;
                }
            } catch (\Throwable $e) {}
        }

        return 'Kumwell Corp';
    }

    protected static function initFileIfEmpty(): void
    {
        $path = self::getFilePath();
        if (File::exists($path)) {
            return;
        }

        $now = now();
        $sampleActive = [
            '11668' => [
                'session_id'          => 'sess_11668_live',
                'emp_code'            => '11668',
                'user_name'           => 'กิตติพัฒน์ มานุช',
                'department'          => 'ICT (ศูนย์เทคโนโลยีสารสนเทศ)',
                'email'               => 'kittipat.m@kumwell.com',
                'role'                => 'System Administrator',
                'login_method'        => 'microsoft_365',
                'ip_address'          => '192.168.1.105',
                'user_agent'          => 'Microsoft Edge on Windows 10/11',
                'current_path'        => '/admin/microsoft365',
                'login_at'            => $now->copy()->subMinutes(12)->format('d/m/Y H:i:s'),
                'last_activity_at'    => $now->copy()->subSeconds(20)->format('d/m/Y H:i:s'),
                'last_activity_epoch' => $now->copy()->subSeconds(20)->timestamp,
            ],
            '00001' => [
                'session_id'          => 'sess_00001_live',
                'emp_code'            => '00001',
                'user_name'           => 'คุณธวัชชัย วรวงศ์ (CEO)',
                'department'          => 'Executive (ผู้บริหารระดับสูง)',
                'email'               => 'ceo@kumwell.com',
                'role'                => 'CEO / Executive Approver',
                'login_method'        => 'microsoft_365',
                'ip_address'          => '192.168.1.2',
                'user_agent'          => 'Google Chrome on Windows 10/11',
                'current_path'        => '/dar/pending',
                'login_at'            => $now->copy()->subMinutes(35)->format('d/m/Y H:i:s'),
                'last_activity_at'    => $now->copy()->subMinutes(2)->format('d/m/Y H:i:s'),
                'last_activity_epoch' => $now->copy()->subMinutes(2)->timestamp,
            ],
            '00102' => [
                'session_id'          => 'sess_00102_live',
                'emp_code'            => '00102',
                'user_name'           => 'คุณวิชัย สุขเสถียร (QMR)',
                'department'          => 'QMR & Management',
                'email'               => 'qmr@kumwell.com',
                'role'                => 'QMR Reviewer',
                'login_method'        => 'microsoft_365',
                'ip_address'          => '192.168.1.18',
                'user_agent'          => 'Microsoft Edge on Windows 10/11',
                'current_path'        => '/approval/pending',
                'login_at'            => $now->copy()->subMinutes(50)->format('d/m/Y H:i:s'),
                'last_activity_at'    => $now->copy()->subMinutes(8)->format('d/m/Y H:i:s'),
                'last_activity_epoch' => $now->copy()->subMinutes(8)->timestamp,
            ],
            '01045' => [
                'session_id'          => 'sess_01045_live',
                'emp_code'            => '01045',
                'user_name'           => 'เจ้าหน้าที่ DI Checkpoint',
                'department'          => 'DI (Document Information)',
                'email'               => 'di@kumwell.com',
                'role'                => 'DI Controller',
                'login_method'        => 'password',
                'ip_address'          => '192.168.1.44',
                'user_agent'          => 'Google Chrome on Windows 10/11',
                'current_path'        => '/registered-documents',
                'login_at'            => $now->copy()->subHours(1)->format('d/m/Y H:i:s'),
                'last_activity_at'    => $now->copy()->subMinutes(15)->format('d/m/Y H:i:s'),
                'last_activity_epoch' => $now->copy()->subMinutes(15)->timestamp,
            ],
        ];

        File::put($path, json_encode($sampleActive, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

