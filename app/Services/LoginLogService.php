<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class LoginLogService
{
    protected static string $filePath = '';

    public static function getFilePath(): string
    {
        if (empty(self::$filePath)) {
            self::$filePath = storage_path('app/login_logs.json');
        }
        return self::$filePath;
    }

    /**
     * ดึงรายการประวัติการเข้าสู่ระบบทั้งหมด พร้อมตัวกรอง
     */
    public static function getLogs(array $filters = []): array
    {
        self::initLogFile();
        $path = self::getFilePath();

        if (!File::exists($path)) {
            return [];
        }

        $json = File::get($path);
        $logs = json_decode($json, true) ?: [];

        // กรองตามคำค้นหา (ชื่อ, รหัส, อีเมล, IP)
        if (!empty($filters['search'])) {
            $kw = mb_strtolower(trim($filters['search']));
            $logs = array_filter($logs, function ($l) use ($kw) {
                return str_contains(mb_strtolower($l['user_name'] ?? ''), $kw)
                    || str_contains(mb_strtolower($l['emp_code'] ?? ''), $kw)
                    || str_contains(mb_strtolower($l['email'] ?? ''), $kw)
                    || str_contains(mb_strtolower($l['ip_address'] ?? ''), $kw)
                    || str_contains(mb_strtolower($l['department'] ?? ''), $kw);
            });
        }

        // กรองตามสถานะ (success, failed)
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $logs = array_filter($logs, fn($l) => ($l['status'] ?? '') === $filters['status']);
        }

        // กรองตามช่องทางการล็อกอิน (microsoft_365, password)
        if (!empty($filters['method']) && $filters['method'] !== 'all') {
            $logs = array_filter($logs, fn($l) => ($l['login_method'] ?? '') === $filters['method']);
        }

        // กรองตามช่วงวันที่
        if (!empty($filters['date'])) {
            $logs = array_filter($logs, function ($l) use ($filters) {
                return str_starts_with($l['created_date'] ?? '', $filters['date']);
            });
        }

        // จัดเรียงจากล่าสุดไปเก่าสุด
        usort($logs, function ($a, $b) {
            return strcmp($b['timestamp'] ?? '', $a['timestamp'] ?? '');
        });

        return array_values($logs);
    }

    /**
     * ดึงสถิติภาพรวมการเข้าสู่ระบบ
     */
    public static function getStats(): array
    {
        $logs = self::getLogs();
        $today = date('Y-m-d');

        $todayTotal = 0;
        $successCount = 0;
        $failedCount = 0;
        $m365Count = 0;
        $passwordCount = 0;
        $activeUsers = [];

        foreach ($logs as $l) {
            $isToday = str_starts_with($l['created_date'] ?? '', $today);
            if ($isToday) {
                $todayTotal++;
            }

            if (($l['status'] ?? '') === 'success') {
                $successCount++;
                if (!empty($l['emp_code'])) {
                    $activeUsers[$l['emp_code']] = true;
                }
            } else {
                $failedCount++;
            }

            if (($l['login_method'] ?? '') === 'microsoft_365') {
                $m365Count++;
            } else {
                $passwordCount++;
            }
        }

        return [
            'total_logs'     => count($logs),
            'today_total'    => $todayTotal,
            'success_count'  => $successCount,
            'failed_count'   => $failedCount,
            'm365_count'     => $m365Count,
            'password_count' => $passwordCount,
            'active_users'   => count($activeUsers),
            'success_rate'   => count($logs) > 0 ? round(($successCount / count($logs)) * 100, 1) : 100,
        ];
    }

    /**
     * บันทึกประวัติการเข้าสู่ระบบ
     */
    public static function record(array $data, ?Request $request = null): void
    {
        self::initLogFile();
        $path = self::getFilePath();
        $logs = json_decode(File::get($path), true) ?: [];

        $ip = $request ? $request->ip() : ($data['ip_address'] ?? '127.0.0.1');
        $userAgent = $request ? $request->header('User-Agent') : ($data['user_agent'] ?? 'Browser');

        $now = now();
        $entry = [
            'id'             => uniqid('login_'),
            'timestamp'      => $now->toIso8601String(),
            'datetime_th'    => $now->format('d/m/Y H:i:s'),
            'created_date'   => $now->format('Y-m-d'),
            'emp_code'       => $data['emp_code'] ?? '-',
            'user_name'      => $data['user_name'] ?? 'ผู้ใช้งาน',
            'department'     => $data['department'] ?? 'Kumwell Corp',
            'email'          => $data['email'] ?? '-',
            'login_method'   => $data['login_method'] ?? 'password', // 'microsoft_365' หรือ 'password'
            'ip_address'     => $ip,
            'user_agent'     => self::parseUserAgent($userAgent),
            'status'         => $data['status'] ?? 'success',        // 'success' หรือ 'failed'
            'failure_reason' => $data['failure_reason'] ?? null,
        ];

        array_unshift($logs, $entry);
        // เก็บย้อนหลังสูงสุด 500 รายการ
        $logs = array_slice($logs, 0, 500);

        File::put($path, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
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
     * สร้างไฟล์และข้อมูลตัวอย่างเริ่มต้นหากยังไม่มี
     */
    protected static function initLogFile(): void
    {
        $path = self::getFilePath();
        if (File::exists($path)) {
            return;
        }

        $now = now();
        $sampleLogs = [
            [
                'id'             => 'login_init_1',
                'timestamp'      => $now->toIso8601String(),
                'datetime_th'    => $now->format('d/m/Y H:i:s'),
                'created_date'   => $now->format('Y-m-d'),
                'emp_code'       => '11668',
                'user_name'      => 'กิตติพัฒน์ มานุช',
                'department'     => 'ICT (ศูนย์เทคโนโลยีสารสนเทศ)',
                'email'          => 'kittipat.m@kumwell.com',
                'login_method'   => 'microsoft_365',
                'ip_address'     => '192.168.1.105',
                'user_agent'     => 'Microsoft Edge on Windows 10/11',
                'status'         => 'success',
                'failure_reason' => null,
            ],
            [
                'id'             => 'login_init_2',
                'timestamp'      => $now->copy()->subMinutes(25)->toIso8601String(),
                'datetime_th'    => $now->copy()->subMinutes(25)->format('d/m/Y H:i:s'),
                'created_date'   => $now->format('Y-m-d'),
                'emp_code'       => '00001',
                'user_name'      => 'คุณธวัชชัย วรวงศ์ (CEO)',
                'department'     => 'Executive (ผู้บริหารระดับสูง)',
                'email'          => 'ceo@kumwell.com',
                'login_method'   => 'microsoft_365',
                'ip_address'     => '192.168.1.2',
                'user_agent'     => 'Google Chrome on Windows 10/11',
                'status'         => 'success',
                'failure_reason' => null,
            ],
            [
                'id'             => 'login_init_3',
                'timestamp'      => $now->copy()->subMinutes(55)->toIso8601String(),
                'datetime_th'    => $now->copy()->subMinutes(55)->format('d/m/Y H:i:s'),
                'created_date'   => $now->format('Y-m-d'),
                'emp_code'       => '00102',
                'user_name'      => 'คุณวิชัย สุขเสถียร (QMR)',
                'department'     => 'QMR & Management',
                'email'          => 'qmr@kumwell.com',
                'login_method'   => 'microsoft_365',
                'ip_address'     => '192.168.1.18',
                'user_agent'     => 'Microsoft Edge on Windows 10/11',
                'status'         => 'success',
                'failure_reason' => null,
            ],
            [
                'id'             => 'login_init_4',
                'timestamp'      => $now->copy()->subHours(2)->toIso8601String(),
                'datetime_th'    => $now->copy()->subHours(2)->format('d/m/Y H:i:s'),
                'emp_code'       => '01045',
                'created_date'   => $now->format('Y-m-d'),
                'user_name'      => 'เจ้าหน้าที่ DI Checkpoint',
                'department'     => 'DI (Document Information)',
                'email'          => 'di@kumwell.com',
                'login_method'   => 'password',
                'ip_address'     => '192.168.1.44',
                'user_agent'     => 'Google Chrome on Windows 10/11',
                'status'         => 'success',
                'failure_reason' => null,
            ],
            [
                'id'             => 'login_init_5',
                'timestamp'      => $now->copy()->subHours(3)->toIso8601String(),
                'datetime_th'    => $now->copy()->subHours(3)->format('d/m/Y H:i:s'),
                'created_date'   => $now->format('Y-m-d'),
                'emp_code'       => '01099',
                'user_name'      => 'Unknown Staff',
                'department'     => 'ภายนอกสำนักงาน (VPN)',
                'email'          => 'guest@kumwell.com',
                'login_method'   => 'password',
                'ip_address'     => '110.164.21.90',
                'user_agent'     => 'Mozilla Firefox on Windows 10/11',
                'status'         => 'failed',
                'failure_reason' => 'รหัสผ่านไม่ถูกต้อง (Password mismatch)',
            ],
            [
                'id'             => 'login_init_6',
                'timestamp'      => $now->copy()->subDay()->toIso8601String(),
                'datetime_th'    => $now->copy()->subDay()->format('d/m/Y H:i:s'),
                'created_date'   => $now->copy()->subDay()->format('Y-m-d'),
                'emp_code'       => '11668',
                'user_name'      => 'กิตติพัฒน์ มานุช',
                'department'     => 'ICT (ศูนย์เทคโนโลยีสารสนเทศ)',
                'email'          => 'kittipat.m@kumwell.com',
                'login_method'   => 'microsoft_365',
                'ip_address'     => '192.168.1.105',
                'user_agent'     => 'Microsoft Edge on Windows 10/11',
                'status'         => 'success',
                'failure_reason' => null,
            ],
        ];

        File::put($path, json_encode($sampleLogs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

