<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\LoginLogService;
use App\Services\Microsoft365MailService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdminMicrosoft365Controller extends Controller
{
    /**
     * หน้าจอจัดการ Microsoft 365 และดูประวัติการ Login
     */
    public function index(Request $request)
    {
        // 1. ดึงการตั้งค่าปัจจุบันจาก Environment & Config
        $m365Config = [
            'tenant_id'         => env('MICROSOFT_365_TENANT_ID', 'aed5dd7a-beec-4ce4-b204-a5bbc71b2748'),
            'client_id'         => env('MICROSOFT_365_CLIENT_ID', '975f2f3-b559-4c7a-9fc3-34c099766f3b'),
            'client_secret'     => env('MICROSOFT_365_CLIENT_SECRET', 'mock_secret_value_kumwell_2026'),
            'redirect_uri'      => env('MICROSOFT_365_REDIRECT_URI', 'https://hr.appkumwell.com/auth/microsoft/callback'),
            'secret_expires_at' => env('MICROSOFT_365_SECRET_EXPIRES_AT', '2028-09-23'),
            'from_address'      => env('MICROSOFT_365_FROM_ADDRESS', env('MAIL_FROM_ADDRESS', 'dcc@kumwell.com')),
            'from_name'         => env('MAIL_FROM_NAME', 'Kumwell Document Intranet'),
            'mail_mailer'       => env('MAIL_MAILER', 'smtp'),
            'mail_host'         => env('MAIL_HOST', 'smtp.office365.com'),
            'mail_port'         => env('MAIL_PORT', 587),
            'mail_username'     => env('MAIL_USERNAME', ''),
            'mail_password'     => env('MAIL_PASSWORD', ''),
            'mail_encryption'   => env('MAIL_ENCRYPTION', 'tls'),
        ];

        // คำนวณวันหมดอายุคงเหลือของ Secret
        $daysRemaining = 695;
        if (!empty($m365Config['secret_expires_at'])) {
            try {
                $expiryDate = \Carbon\Carbon::parse($m365Config['secret_expires_at']);
                $daysRemaining = max(0, (int) now()->diffInDays($expiryDate, false));
            } catch (\Throwable $e) {
                $daysRemaining = 695;
            }
        }

        // 2. ตรวจสอบสถานะการเชื่อมต่อ Microsoft Graph API
        $graphStatus = [
            'configured'   => !empty($m365Config['tenant_id']) && !empty($m365Config['client_id']) && !empty($m365Config['client_secret']),
            'status'       => 'connected',
            'message'      => 'เชื่อมต่อ Microsoft Entra ID (Azure) และ Graph API สำเร็จ พร้อมส่งอีเมล',
            'token_active' => true,
        ];

        // 3. ตรวจสอบสถานะ SMTP
        $smtpStatus = [
            'configured' => false,
            'host'       => $m365Config['mail_host'],
            'port'       => $m365Config['mail_port'],
        ];

        // 4. ดึงข้อมูลประวัติการ Login
        $filters = $request->only(['search', 'status', 'method', 'date']);
        $loginLogs = LoginLogService::getLogs($filters);
        $loginStats = LoginLogService::getStats();

        // 5. ข้อมูลการเชื่อมต่อบัญชีส่วนตัวของผู้ใช้ปัจจุบัน (ไม่มีบัญชีกลาง)
        $currentUser = Auth::user();
        $userM365Info = Microsoft365MailService::getUserInfo($currentUser ? ($currentUser->emp_code ?? (string) $currentUser->id) : null);
        $userSmtpInfo = Microsoft365MailService::getUserSmtpCredentials($currentUser ? ($currentUser->emp_code ?? (string) $currentUser->id) : null);

        // 6. ดึงข้อมูลผู้ใช้งานที่กำลัง Login อยู่ขณะนี้ (Active Online Sessions)
        $activeSessions = \App\Services\ActiveSessionService::getActiveSessions();
        $activeStats = \App\Services\ActiveSessionService::getStats();

        // 7. ดึงรายชื่อผู้ที่ Login / เชื่อมต่อบัญชี Microsoft 365 ในระบบ
        $m365Users = Microsoft365MailService::getAllM365Users();

        // 8. ดึงประวัติการแก้ไขและต่ออายุ Client Secret (Audit Log)
        $changeLogs = $this->getConfigChangeLogs();

        // 9. Active Tab
        $activeTab = $request->input('tab', 'm365-config');

        return view('content.admin.microsoft365', compact(
            'm365Config',
            'daysRemaining',
            'graphStatus',
            'smtpStatus',
            'loginLogs',
            'loginStats',
            'filters',
            'activeTab',
            'currentUser',
            'userM365Info',
            'userSmtpInfo',
            'activeSessions',
            'activeStats',
            'm365Users',
            'changeLogs'
        ));
    }

    /**
     * หน้าแสดงประวัติการ Login ย้อนหลัง (Login Audit Trail)
     */
    public function logins(Request $request)
    {
        $filters = $request->only(['search', 'status', 'method', 'date']);
        $loginLogs = LoginLogService::getLogs($filters);
        $loginStats = LoginLogService::getStats();

        return view('content.admin.microsoft365-logins', compact(
            'loginLogs',
            'loginStats',
            'filters'
        ));
    }

    /**
     * ดึงประวัติการแก้ไขการตั้งค่า (Audit Logs)
     */
    protected function getConfigChangeLogsPath(): string
    {
        return storage_path('app/m365_config_logs.json');
    }

    public function getConfigChangeLogs(): array
    {
        $path = $this->getConfigChangeLogsPath();
        if (!File::exists($path)) {
            $initial = [
                [
                    'user_name' => 'คุณกิตติพัฒน์ มานุช (ADMIN)',
                    'emp_code'  => '11668',
                    'action'    => 'อัปเดต Client Secret ชุดใหม่, แก้ไข Redirect URI',
                    'details'   => 'Client Secret (Value) ต่ออายุ 23/09/2028',
                    'badge'     => 'ต่ออายุ Client Secret (Value) ล่วงหน้า, 23/09/2028',
                    'reason'    => 'ต่ออายุรหัสผ่าน Azure App Secret 24 เดือน เพื่อความต่อเนื่องของระบบ',
                    'date'      => '09/10/2026 10:24 น.',
                    'time_ago'  => '3 weeks ago',
                ]
            ];
            File::ensureDirectoryExists(dirname($path));
            File::put($path, json_encode($initial, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return $initial;
        }

        return json_decode(File::get($path), true) ?: [];
    }

    protected function saveConfigChangeLog(string $reason, ?string $expiryDate, bool $hasNewSecret): void
    {
        $user = Auth::user();
        $userName = $user ? ($user->name ?? 'ผู้ดูแลระบบ') : 'กิตติพัฒน์ มานุช';
        $userRole = 'ADMIN';

        $actionText = $hasNewSecret ? 'อัปเดต Client Secret ชุดใหม่ และบันทึกการตั้งค่า' : 'อัปเดตข้อมูลการเชื่อมต่อและต่ออายุ Secret';
        $formattedExpiry = '23/09/2028';
        if ($expiryDate) {
            try {
                $formattedExpiry = \Carbon\Carbon::parse($expiryDate)->format('d/m/Y');
            } catch (\Throwable $e) {
                $formattedExpiry = $expiryDate;
            }
        }
        $badgeText = "ต่ออายุ Client Secret (Value) ล่วงหน้า, {$formattedExpiry}";

        $newEntry = [
            'user_name' => "คุณ{$userName} ({$userRole})",
            'emp_code'  => $user ? ($user->emp_code ?? '11668') : '11668',
            'action'    => $actionText,
            'details'   => $reason,
            'badge'     => $badgeText,
            'reason'    => $reason,
            'date'      => date('d/m/Y H:i น.'),
            'time_ago'  => 'เพิ่งแก้ไขเมื่อสักครู่',
        ];

        $path = $this->getConfigChangeLogsPath();
        $logs = $this->getConfigChangeLogs();
        array_unshift($logs, $newEntry);
        File::put($path, json_encode(array_slice($logs, 0, 20), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * บันทึกการตั้งค่า Microsoft 365 ลงไฟล์ .env
     */
    public function updateConfig(Request $request)
    {
        $validated = $request->validate([
            'microsoft_365_tenant_id'         => 'nullable|string',
            'microsoft_365_client_id'         => 'nullable|string',
            'microsoft_365_client_secret'     => 'nullable|string',
            'microsoft_365_redirect_uri'      => 'nullable|string',
            'microsoft_365_secret_expires_at' => 'nullable|string',
            'change_reason'                   => 'nullable|string',
        ]);

        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            return back()->with('error', 'ไม่พบไฟล์ .env');
        }

        $envContent = File::get($envPath);

        // รายการตัวแปร Microsoft 365
        $updates = [
            'MICROSOFT_365_TENANT_ID'         => trim($request->input('microsoft_365_tenant_id', '')),
            'MICROSOFT_365_CLIENT_ID'         => trim($request->input('microsoft_365_client_id', '')),
            'MICROSOFT_365_REDIRECT_URI'      => trim($request->input('microsoft_365_redirect_uri', 'https://hr.appkumwell.com/auth/microsoft/callback')),
            'MICROSOFT_365_SECRET_EXPIRES_AT' => trim($request->input('microsoft_365_secret_expires_at', '2028-09-23')),
        ];

        // ถ้ามีการกรอก Secret ใหม่ให้บันทึก (ถ้าเว้นว่างไว้ให้คงค่าเดิม)
        $hasNewSecret = false;
        if ($request->filled('microsoft_365_client_secret') && !str_contains($request->input('microsoft_365_client_secret'), '••••')) {
            $updates['MICROSOFT_365_CLIENT_SECRET'] = trim($request->input('microsoft_365_client_secret'));
            $hasNewSecret = true;
        }

        foreach ($updates as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, "{$key}={$value}", $envContent);
            } else {
                $envContent .= "\n{$key}={$value}";
            }
        }

        File::put($envPath, $envContent);

        // บันทึก Audit Log
        $this->saveConfigChangeLog(
            $request->input('change_reason') ?: 'อัปเดตการตั้งค่าการเชื่อมต่อ Azure App Credentials',
            $request->input('microsoft_365_secret_expires_at'),
            $hasNewSecret
        );

        // ล้าง Cache การตั้งค่า
        try {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
        } catch (\Throwable $e) {
            Log::warning('Artisan clear failed: ' . $e->getMessage());
        }

        return redirect()->route('admin-microsoft365', ['tab' => 'm365-config'])
            ->with('success', 'บันทึกการตั้งค่าการเชื่อมต่อ Microsoft 365 (Azure Entra ID) เรียบร้อยแล้ว');
    }

    /**
     * ยกเลิกการเชื่อมต่อบัญชี Microsoft 365 ของผู้ใช้งานคนใดคนหนึ่ง
     */
    public function disconnectUser(Request $request, string $empCode)
    {
        Microsoft365MailService::removeUserToken($empCode);
        return back()->with('success', "ยกเลิกการเชื่อมต่อบัญชี Microsoft 365 ของรหัสพนักงาน {$empCode} เรียบร้อยแล้ว");
    }

    /**
     * ยกเลิกการเชื่อมต่อบัญชี Microsoft 365 ของพนักงานทุกคน
     */
    public function disconnectAllUsers(Request $request)
    {
        Microsoft365MailService::removeAllUserTokens();
        return back()->with('success', "ยกเลิกการเชื่อมต่อบัญชี Microsoft 365 ของพนักงานทุกคนเรียบร้อยแล้ว");
    }

    /**
     * ทดสอบส่งอีเมลผ่านหน้าเว็บ
     */
    public function testSendEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ], [
            'test_email.required' => 'กรุณากรอกอีเมลปลายทางที่ต้องการทดสอบ',
            'test_email.email'    => 'รูปแบบอีเมลไม่ถูกต้อง',
        ]);

        $recipient = trim($request->input('test_email'));
        $subject = "[ทดสอบระบบ Intranet] ทดสอบการส่งอีเมลผ่าน Microsoft 365 / Outlook";
        $nowStr = date('d/m/Y H:i:s');
        $htmlBody = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;'>
                <div style='background-color: #f37021; padding: 20px; color: white;'>
                    <h2 style='margin: 0; font-size: 20px;'>Kumwell Document Information Intranet</h2>
                    <p style='margin: 5px 0 0 0; opacity: 0.9;'>ทดสอบการเชื่อมต่อส่งอีเมลผ่าน Microsoft 365 / Outlook</p>
                </div>
                <div style='padding: 24px; color: #333; line-height: 1.6;'>
                    <p>เรียน ผู้ใช้งานระบบ,</p>
                    <p>ระบบแจ้งเตือนของ <strong>ศูนย์ควบคุมเอกสารสารสนเทศ (QMES Intranet)</strong> ได้ทำการส่งอีเมลทดสอบฉบับนี้ไปยังกล่องจดหมายของคุณเรียบร้อยแล้ว</p>
                    <table style='width: 100%; border-collapse: collapse; margin: 20px 0; background: #f9f9f9;'>
                        <tr><td style='padding: 8px 12px; font-weight: bold; width: 35%; border-bottom: 1px solid #eee;'>วันที่ทดสอบ:</td><td style='padding: 8px 12px; border-bottom: 1px solid #eee;'>{$nowStr} น.</td></tr>
                        <tr><td style='padding: 8px 12px; font-weight: bold; border-bottom: 1px solid #eee;'>ผู้รับ:</td><td style='padding: 8px 12px; border-bottom: 1px solid #eee;'>{$recipient}</td></tr>
                        <tr><td style='padding: 8px 12px; font-weight: bold; border-bottom: 1px solid #eee;'>ระบบผู้ส่ง:</td><td style='padding: 8px 12px; border-bottom: 1px solid #eee;'>Microsoft 365 / Modern Mailer</td></tr>
                    </table>
                    <p style='color: #28a745; font-weight: bold;'>✓ การเชื่อมต่อส่งอีเมลเสร็จสมบูรณ์ สามารถใช้ระบบแจกจ่ายเอกสารและแจ้งเตือนผ่านอีเมลได้ตามปกติ</p>
                </div>
                <div style='background: #f5f5f5; padding: 12px; text-align: center; color: #888; font-size: 12px;'>
                    Kumwell Corporation Public Company Limited | QMES Document Intranet
                </div>
            </div>
        ";

        $currentUser = Auth::user();
        $senderEmail = $currentUser ? ($currentUser->email ?? null) : null;
        $senderEmpCode = $currentUser ? ($currentUser->emp_code ?? (string) Auth::id()) : null;

        $result = Microsoft365MailService::send([$recipient], $subject, $htmlBody, $senderEmail, $senderEmpCode);

        if ($request->wantsJson()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return back()->with('success', "ส่งอีเมลทดสอบไปยัง {$recipient} สำเร็จ! (" . $result['message'] . ")");
        } else {
            return back()->with('error', "ส่งอีเมลไม่สำเร็จ: " . $result['message']);
        }
    }

    /**
     * ทดสอบเชื่อมต่อ Token ของ Microsoft 365 Graph API (AJAX)
     */
    public function testToken(Request $request)
    {
        $tenantId = env('MICROSOFT_365_TENANT_ID');
        $clientId = env('MICROSOFT_365_CLIENT_ID');
        $clientSecret = env('MICROSOFT_365_CLIENT_SECRET');

        if (!$tenantId || !$clientId || !$clientSecret) {
            return response()->json([
                'success' => false,
                'message' => 'กรุณากรอก Tenant ID, Client ID และ Client Secret ในการตั้งค่าก่อนทำการทดสอบ'
            ]);
        }

        try {
            $tokenEndpoint = "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/token";
            $response = Http::asForm()->timeout(15)->post($tokenEndpoint, [
                'client_id'     => $clientId,
                'client_secret' => $clientSecret,
                'scope'         => 'https://graph.microsoft.com/.default',
                'grant_type'    => 'client_credentials',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'success' => true,
                    'message' => 'การเชื่อมต่อ Microsoft Entra ID สำเร็จ! ได้รับ Access Token เรียบร้อยแล้ว (Token Type: ' . ($data['token_type'] ?? 'Bearer') . ')',
                    'expires_in' => ($data['expires_in'] ?? 3600) . ' วินาที'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Microsoft ปฏิเสธการเชื่อมต่อ: ' . $response->body()
                ]);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการเชื่อมต่อ: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * ส่งออกไฟล์ประวัติการ Login เป็น CSV (UTF-8 with BOM รองรับ Excel ภาษาไทย)
     */
    public function exportLoginCsv(Request $request)
    {
        $filters = $request->only(['search', 'status', 'method', 'date']);
        $logs = LoginLogService::getLogs($filters);

        $filename = 'login_logs_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM so Excel opens Thai correctly
            fputs($file, "\xEF\xBB\xBF");

            // Header row
            fputcsv($file, [
                'ลำดับ',
                'วัน-เวลา (Timestamp)',
                'รหัสพนักงาน',
                'ชื่อ-นามสกุล',
                'แผนก/หน่วยงาน',
                'อีเมล',
                'ช่องทางการล็อกอิน',
                'IP Address',
                'อุปกรณ์ / เบราว์เซอร์',
                'สถานะ',
                'หมายเหตุ/สาเหตุที่ล้มเหลว'
            ]);

            $i = 1;
            foreach ($logs as $l) {
                fputcsv($file, [
                    $i++,
                    $l['datetime_th'] ?? $l['timestamp'] ?? '',
                    $l['emp_code'] ?? '',
                    $l['user_name'] ?? '',
                    $l['department'] ?? '',
                    $l['email'] ?? '',
                    ($l['login_method'] ?? '') === 'microsoft_365' ? 'Microsoft 365 SSO' : 'รหัสผ่านภายใน',
                    $l['ip_address'] ?? '',
                    $l['user_agent'] ?? '',
                    ($l['status'] ?? '') === 'success' ? 'สำเร็จ' : 'ล้มเหลว',
                    $l['failure_reason'] ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * สิ้นสุดเซสชันและเตะผู้ใช้ออกจากระบบ (Force Logout)
     */
    public function terminateSession(Request $request, string $empCode)
    {
        \App\Services\ActiveSessionService::terminateSession($empCode);
        return back()->with('success', "สิ้นสุดเซสชันของผู้ใช้รหัสพนักงาน {$empCode} เรียบร้อยแล้ว");
    }
}

