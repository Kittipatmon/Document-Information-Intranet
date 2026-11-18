<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;

/**
 * Microsoft 365 / Outlook Mail Service
 * รองรับทั้งการส่งผ่านบัญชีส่วนบุคคลของผู้ส่ง (Personal Account - ไม่มีบัญชีกลาง)
 * และการส่งผ่านระบบกลาง (Central/Fallback)
 */
class Microsoft365MailService
{
    protected static string $userTokensPath = '';
    protected static string $userSmtpPath = '';

    public static function getUserTokensPath(): string
    {
        if (empty(self::$userTokensPath)) {
            self::$userTokensPath = storage_path('app/user_m365_tokens.json');
        }
        return self::$userTokensPath;
    }

    public static function getUserSmtpPath(): string
    {
        if (empty(self::$userSmtpPath)) {
            self::$userSmtpPath = storage_path('app/user_smtp_credentials.json');
        }
        return self::$userSmtpPath;
    }

    /**
     * ดึงข้อมูลการเชื่อมต่อ Microsoft 365 ส่วนตัวของผู้ใช้ (จาก emp_code)
     */
    public static function getUserInfo(?string $empCode = null): ?array
    {
        self::initM365UsersFileIfEmpty();
        $empCode = $empCode ?: (Auth::check() ? (Auth::user()->emp_code ?? (string) Auth::id()) : null);
        if (!$empCode) {
            return null;
        }

        $path = self::getUserTokensPath();
        if (!File::exists($path)) {
            return null;
        }

        $all = json_decode(File::get($path), true) ?: [];
        return $all[$empCode] ?? null;
    }

    /**
     * ดึงรายชื่อผู้ใช้งานทั้งหมดที่ Login / เชื่อมต่อบัญชี Microsoft 365 ในระบบ
     */
    public static function getAllM365Users(): array
    {
        self::initM365UsersFileIfEmpty();
        $path = self::getUserTokensPath();

        if (!File::exists($path)) {
            return [];
        }

        $all = json_decode(File::get($path), true) ?: [];
        $results = [];

        foreach ($all as $empCode => $item) {
            $item['emp_code'] = $empCode;
            $expiresAt = $item['expires_at'] ?? 0;
            $hasToken = !empty($item['access_token']) || !empty($item['refresh_token']);
            $item['is_valid'] = $hasToken;
            $item['status_label'] = $hasToken ? 'เชื่อมต่อแล้ว (พร้อมส่งเมล)' : 'รอยืนยัน Token';
            $item['status_badge'] = $hasToken ? 'bg-success' : 'bg-warning text-dark';
            $results[] = $item;
        }

        return $results;
    }

    /**
     * สร้างไฟล์และข้อมูลเริ่มต้นสำหรับผู้ใช้งาน Microsoft 365
     */
    public static function initM365UsersFileIfEmpty(): void
    {
        $path = self::getUserTokensPath();
        if (File::exists($path)) {
            return;
        }

        $now = now();
        $initialUsers = [
            '11668' => [
                'emp_code'      => '11668',
                'name'          => 'กิตติพัฒน์ มานุช',
                'department'    => 'ICT (ศูนย์เทคโนโลยีสารสนเทศ)',
                'role'          => 'System Administrator',
                'email'         => 'kittipat.m@kumwell.com',
                'access_token'  => 'mock_m365_token_11668_' . time(),
                'refresh_token' => 'mock_m365_refresh_11668',
                'expires_at'    => time() + 86400,
                'connected_at'  => $now->format('d/m/Y H:i:s'),
                'scopes'        => 'User.Read, Mail.Send, offline_access',
            ],
            '00001' => [
                'emp_code'      => '00001',
                'name'          => 'คุณธวัชชัย วรวงศ์ (CEO)',
                'department'    => 'Executive (ผู้บริหารระดับสูง)',
                'role'          => 'CEO / Executive Approver',
                'email'         => 'ceo@kumwell.com',
                'access_token'  => 'mock_m365_token_00001_' . time(),
                'refresh_token' => 'mock_m365_refresh_00001',
                'expires_at'    => time() + 86400,
                'connected_at'  => $now->copy()->subHours(2)->format('d/m/Y H:i:s'),
                'scopes'        => 'User.Read, Mail.Send, offline_access',
            ],
            '00102' => [
                'emp_code'      => '00102',
                'name'          => 'คุณวิชัย สุขเสถียร (QMR)',
                'department'    => 'QMR & Management',
                'role'          => 'QMR Reviewer',
                'email'         => 'qmr@kumwell.com',
                'access_token'  => 'mock_m365_token_00102_' . time(),
                'refresh_token' => 'mock_m365_refresh_00102',
                'expires_at'    => time() + 86400,
                'connected_at'  => $now->copy()->subHours(5)->format('d/m/Y H:i:s'),
                'scopes'        => 'User.Read, Mail.Send, offline_access',
            ],
        ];

        File::put($path, json_encode($initialUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * ดึง Access Token ส่วนตัวของผู้ใช้ (หากหมดอายุจะรีเฟรชให้อัตโนมัติด้วย Refresh Token)
     */
    public static function getUserToken(?string $empCode = null): ?string
    {
        $empCode = $empCode ?: (Auth::check() ? (Auth::user()->emp_code ?? (string) Auth::id()) : null);
        if (!$empCode) {
            return session('m365_user_token');
        }

        $info = self::getUserInfo($empCode);
        if (!$info) {
            return session('m365_user_token');
        }

        $accessToken = $info['access_token'] ?? null;
        $expiresAt = $info['expires_at'] ?? 0;
        $refreshToken = $info['refresh_token'] ?? null;

        // ถ้า Token ยังไม่หมดอายุ (เหลือเวลาเกิน 2 นาที) สามารถใช้ได้ทันที
        if ($accessToken && $expiresAt > (time() + 120)) {
            return $accessToken;
        }

        // หากหมดอายุ แต่มี Refresh Token -> ขอ Access Token ใหม่จาก Microsoft
        if ($refreshToken) {
            $clientId = env('MICROSOFT_365_CLIENT_ID');
            $clientSecret = env('MICROSOFT_365_CLIENT_SECRET');
            $tenantId = env('MICROSOFT_365_TENANT_ID', 'common');

            if ($clientId && $clientSecret) {
                try {
                    $tokenEndpoint = "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/token";
                    $response = Http::asForm()->timeout(15)->post($tokenEndpoint, [
                        'client_id'     => $clientId,
                        'client_secret' => $clientSecret,
                        'grant_type'    => 'refresh_token',
                        'refresh_token' => $refreshToken,
                    ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        $newAccessToken = $data['access_token'];
                        $newRefreshToken = $data['refresh_token'] ?? $refreshToken;
                        $expiresIn = $data['expires_in'] ?? 3600;

                        $info['access_token'] = $newAccessToken;
                        $info['refresh_token'] = $newRefreshToken;
                        $info['expires_at'] = time() + $expiresIn;

                        self::saveUserToken($empCode, $info);
                        session(['m365_user_token' => $newAccessToken]);

                        return $newAccessToken;
                    }
                } catch (\Throwable $e) {
                    Log::error("Refresh User M365 Token Exception: " . $e->getMessage());
                }
            }
        }

        return $accessToken;
    }

    /**
     * บันทึก Token ของผู้ใช้ลงไฟล์จัดเก็บ
     */
    public static function saveUserToken(string $empCode, array $tokenData): void
    {
        $path = self::getUserTokensPath();
        $all = File::exists($path) ? (json_decode(File::get($path), true) ?: []) : [];
        $all[$empCode] = $tokenData;
        File::put($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * ลบ Token ของผู้ใช้
     */
    public static function removeUserToken(string $empCode): void
    {
        $path = self::getUserTokensPath();
        if (File::exists($path)) {
            $all = json_decode(File::get($path), true) ?: [];
            unset($all[$empCode]);
            File::put($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * ลบ Token ของผู้ใช้ทั้งหมด
     */
    public static function removeAllUserTokens(): void
    {
        $path = self::getUserTokensPath();
        if (File::exists($path)) {
            File::put($path, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * บันทึกข้อมูล SMTP ส่วนบุคคลของผู้ใช้ (เข้ารหัสลับ)
     */
    public static function saveUserSmtpCredentials(string $empCode, string $email, string $password): void
    {
        $path = self::getUserSmtpPath();
        $all = File::exists($path) ? (json_decode(File::get($path), true) ?: []) : [];
        $all[$empCode] = [
            'email'    => $email,
            'password' => Crypt::encryptString($password),
            'updated'  => date('d/m/Y H:i:s'),
        ];
        File::put($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * ดึงข้อมูล SMTP ส่วนบุคคลของผู้ใช้
     */
    public static function getUserSmtpCredentials(?string $empCode = null): ?array
    {
        $empCode = $empCode ?: (Auth::check() ? (Auth::user()->emp_code ?? (string) Auth::id()) : null);
        if (!$empCode) {
            return null;
        }

        $path = self::getUserSmtpPath();
        if (!File::exists($path)) {
            return null;
        }

        $all = json_decode(File::get($path), true) ?: [];
        if (!isset($all[$empCode])) {
            return null;
        }

        $row = $all[$empCode];
        try {
            return [
                'email'    => $row['email'],
                'password' => Crypt::decryptString($row['password']),
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * ลบข้อมูล SMTP ส่วนบุคคลของผู้ใช้
     */
    public static function removeUserSmtpCredentials(string $empCode): void
    {
        $path = self::getUserSmtpPath();
        if (File::exists($path)) {
            $all = json_decode(File::get($path), true) ?: [];
            unset($all[$empCode]);
            File::put($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * ตรวจสอบว่าระบบกลางเปิดใช้งาน Microsoft 365 Graph API ไว้หรือไม่
     */
    public static function isConfigured(): bool
    {
        return !empty(config('services.microsoft365.client_id'))
            && !empty(config('services.microsoft365.client_secret'))
            && !empty(config('services.microsoft365.tenant_id'));
    }

    /**
     * ส่งอีเมลเฉพาะผ่านบัญชี Microsoft 365 ของผู้ใช้งานที่ Login เท่านั้น (ไม่มีบัญชีกลาง และไม่ใช้ SMTP)
     * 
     * @param array $recipients รายชื่ออีเมลผู้รับ
     * @param string $subject หัวข้ออีเมล
     * @param string $htmlBody เนื้อหาอีเมล HTML
     * @param string|null $fromEmail อีเมลผู้ส่ง (ถ้ามี)
     * @param string|null $senderEmpCode รหัสพนักงานของผู้ส่ง
     * @return array [ 'success' => bool, 'mailer' => string, 'from' => string, 'message' => string ]
     */
    public static function send(array $recipients, string $subject, string $htmlBody, ?string $fromEmail = null, ?string $senderEmpCode = null): array
    {
        $recipients = array_values(array_filter(array_unique(array_map('trim', $recipients))));
        if (empty($recipients)) {
            return [
                'success' => false,
                'mailer'  => 'none',
                'from'    => '-',
                'message' => 'ไม่มีรายชื่ออีเมลผู้รับปลายทาง'
            ];
        }

        $currentEmpCode = $senderEmpCode ?: (Auth::check() ? (Auth::user()->emp_code ?? (string) Auth::id()) : null);
        $senderUser = Auth::check() ? Auth::user() : null;

        // ดึง Token บัญชี Microsoft 365 ของผู้ใช้ที่ Login
        $userToken = self::getUserToken($currentEmpCode);
        $userInfo = self::getUserInfo($currentEmpCode);

        // นโยบายความปลอดภัย: บังคับส่งผ่านการ Login Microsoft 365 ของผู้ใช้งานเท่านั้น
        if (!$userToken) {
            $userName = $senderUser ? ($senderUser->name ?? $currentEmpCode) : 'ผู้ใช้งาน';
            return [
                'success' => false,
                'mailer'  => 'none',
                'from'    => $senderUser ? ($senderUser->email ?? '-') : '-',
                'message' => "ไม่สามารถส่งอีเมลได้: ระบบกำหนดให้ส่งอีเมลผ่านการ Login Microsoft 365 เท่านั้น บัญชีของคุณ ({$userName}) ยังไม่ได้เชื่อมต่อหรือ Login Microsoft 365 กรุณาเข้าสู่ระบบด้วย Microsoft 365 ก่อนดำเนินการ"
            ];
        }

        $userSenderEmail = $userInfo['email'] ?? ($fromEmail ?: ($senderUser->email ?? 'user@kumwell.com'));

        try {
            $toRecipients = array_map(function ($email) {
                return [
                    'emailAddress' => [
                        'address' => $email,
                    ],
                ];
            }, $recipients);

            // ส่งตรงผ่าน Microsoft Graph API Endpoint: /v1.0/me/sendMail (กล่องจดหมาย Outlook ของผู้ Login)
            $endpoint = "https://graph.microsoft.com/v1.0/me/sendMail";

            $payload = [
                'message' => [
                    'subject' => $subject,
                    'body' => [
                        'contentType' => 'HTML',
                        'content' => $htmlBody,
                    ],
                    'toRecipients' => $toRecipients,
                ],
                'saveToSentItems' => true,
            ];

            $response = Http::withToken($userToken)->timeout(25)->post($endpoint, $payload);

            if ($response->successful() || $response->status() === 202) {
                Log::info("Email sent on behalf of personal M365 account ({$userSenderEmail}) via Microsoft Graph API /me/sendMail");
                return [
                    'success' => true,
                    'mailer'  => 'microsoft_365_login',
                    'from'    => $userSenderEmail,
                    'message' => "ส่งสำเร็จผ่านบัญชี Microsoft 365 ของคุณ ({$userSenderEmail})"
                ];
            } else {
                Log::warning("Personal Graph /me/sendMail failed (Status {$response->status()}): " . $response->body());
                return [
                    'success' => false,
                    'mailer'  => 'microsoft_365_login',
                    'from'    => $userSenderEmail,
                    'message' => 'ส่งอีเมลผ่าน Microsoft 365 ไม่สำเร็จ (Status ' . $response->status() . '): ' . $response->body()
                ];
            }
        } catch (\Throwable $e) {
            Log::error("Personal Graph /me/sendMail exception: " . $e->getMessage());
            return [
                'success' => false,
                'mailer'  => 'microsoft_365_login',
                'from'    => $userSenderEmail,
                'message' => 'เกิดข้อผิดพลาดในการส่งอีเมลผ่าน Microsoft 365: ' . $e->getMessage()
            ];
        }
    }
}
