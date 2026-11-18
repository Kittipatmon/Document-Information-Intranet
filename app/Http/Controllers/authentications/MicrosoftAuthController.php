<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Services\LoginLogService;
use App\Services\Microsoft365MailService;

class MicrosoftAuthController extends Controller
{
    /**
     * เปลี่ยนเส้นทางไปยังหน้า Login ของ Microsoft 365 (User OAuth Consent)
     */
    public function redirect(Request $request)
    {
        $clientId = env('MICROSOFT_365_CLIENT_ID');
        $tenantId = env('MICROSOFT_365_TENANT_ID', 'common');

        if (empty($clientId)) {
            return redirect()->route('admin-microsoft365', ['tab' => 'm365-config'])
                ->with('error', 'ยังไม่ได้กำหนดค่า Application (Client) ID ในระบบ กรุณาระบุ Client ID ในหน้าตั้งค่าก่อนเริ่มใช้งาน Login ด้วยตนเอง');
        }

        $state = bin2hex(random_bytes(16));
        session(['oauth_state' => $state]);
        session(['oauth_redirect_after' => $request->input('redirect_to', url()->previous())]);

        $redirectUri = route('auth-microsoft-callback');
        $scopes = 'openid profile email offline_access User.Read Mail.Send';

        $authUrl = "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/authorize?" . http_build_query([
            'client_id'     => $clientId,
            'response_type' => 'code',
            'redirect_uri'  => $redirectUri,
            'response_mode' => 'query',
            'scope'         => $scopes,
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);

        return redirect()->away($authUrl);
    }

    /**
     * จัดการ Callback หลังจากผู้ใช้ Login Microsoft 365 สำเร็จ
     */
    public function callback(Request $request)
    {
        if ($request->has('error')) {
            $errorDesc = $request->input('error_description', $request->input('error'));
            return redirect('/login')->withErrors(['emp_code' => 'การเข้าสู่ระบบผ่าน Microsoft 365 ถูกยกเลิก: ' . $errorDesc]);
        }

        $code = $request->input('code');
        if (!$code) {
            return redirect('/login')->withErrors(['emp_code' => 'ไม่ได้รับ Authorization Code จาก Microsoft']);
        }

        $clientId = env('MICROSOFT_365_CLIENT_ID');
        $clientSecret = env('MICROSOFT_365_CLIENT_SECRET');
        $tenantId = env('MICROSOFT_365_TENANT_ID', 'common');
        $redirectUri = route('auth-microsoft-callback');

        try {
            // แลกเปลี่ยน Code เพื่อรับ Access Token และ Refresh Token ของผู้ใช้
            $tokenEndpoint = "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/token";
            $response = Http::asForm()->timeout(15)->post($tokenEndpoint, [
                'client_id'     => $clientId,
                'client_secret' => $clientSecret,
                'code'          => $code,
                'redirect_uri'  => $redirectUri,
                'grant_type'    => 'authorization_code',
            ]);

            if (!$response->successful()) {
                Log::error('Microsoft OAuth Token Exchange Failed: ' . $response->body());
                return redirect('/login')->withErrors(['emp_code' => 'ขอ Access Token จาก Microsoft ไม่สำเร็จ: ' . $response->body()]);
            }

            $tokenData = $response->json();
            $accessToken = $tokenData['access_token'];
            $refreshToken = $tokenData['refresh_token'] ?? null;
            $expiresIn = $tokenData['expires_in'] ?? 3600;

            // ดึงข้อมูลโปรไฟล์ผู้ใช้จาก Microsoft Graph API (/v1.0/me)
            $meResponse = Http::withToken($accessToken)->timeout(10)->get('https://graph.microsoft.com/v1.0/me');
            if (!$meResponse->successful()) {
                return redirect('/login')->withErrors(['emp_code' => 'ไม่สามารถดึงข้อมูลโปรไฟล์จาก Microsoft Graph API ได้']);
            }

            $me = $meResponse->json();
            $userEmail = strtolower($me['mail'] ?? $me['userPrincipalName'] ?? '');
            $userName = $me['displayName'] ?? 'Microsoft 365 User';

            // ถ้ามีผู้ใช้งานล็อกอินอยู่ในระบบแล้ว -> ทำการเชื่อมต่อบัญชี M365 เข้ากับบัญชีของตนเอง
            if (Auth::check()) {
                $currentUser = Auth::user();
                $empCode = $currentUser->emp_code ?? $currentUser->id;

                Microsoft365MailService::saveUserToken($empCode, [
                    'email'         => $userEmail,
                    'name'          => $userName,
                    'access_token'  => $accessToken,
                    'refresh_token' => $refreshToken,
                    'expires_at'    => time() + $expiresIn,
                    'connected_at'  => date('d/m/Y H:i:s'),
                ]);

                // อัปเดต session ปัจจุบัน
                session([
                    'm365_user_token' => $accessToken,
                    'm365_user_email' => $userEmail,
                ]);

                LoginLogService::record([
                    'emp_code'       => $empCode,
                    'user_name'      => $currentUser->name ?? $userName,
                    'department'     => $currentUser->department ?? 'Kumwell',
                    'email'          => $userEmail,
                    'login_method'   => 'microsoft_365',
                    'status'         => 'success',
                    'failure_reason' => null,
                ], $request);

                $redirectUrl = session('oauth_redirect_after', route('admin-microsoft365'));
                return redirect($redirectUrl)->with('success', "เชื่อมต่อบัญชี Microsoft 365 ส่วนตัว ({$userEmail}) สำหรับใช้ส่งอีเมลในนามของคุณเรียบร้อยแล้ว");
            }

            // ถ้ายังไม่ได้ล็อกอิน -> ค้นหาพนักงานจากอีเมล และทำการล็อกอินเข้าสู่ระบบ
            $user = User::where('email', $userEmail)
                        ->orWhere('username', $userEmail)
                        ->first();

            if (!$user) {
                // ถ้าค้นหาด้วยอีเมลตรงๆ ไม่เจอ ให้ลองหาจาก username นำหน้า @
                $emailPrefix = explode('@', $userEmail)[0];
                $user = User::where('username', $emailPrefix)
                            ->orWhere('emp_code', $emailPrefix)
                            ->first();
            }

            if (!$user) {
                LoginLogService::record([
                    'emp_code'       => '-',
                    'user_name'      => $userName,
                    'department'     => 'Microsoft 365 Account',
                    'email'          => $userEmail,
                    'login_method'   => 'microsoft_365',
                    'status'         => 'failed',
                    'failure_reason' => "ไม่พบข้อมูลพนักงานที่มีอีเมล {$userEmail} ในฐานข้อมูล Intranet",
                ], $request);

                return redirect('/login')->withErrors([
                    'emp_code' => "บัญชี Microsoft 365 ({$userEmail}) ล็อกอินสำเร็จ แต่ไม่พบข้อมูลรหัสพนักงานนี้ในระบบฐานข้อมูล Kumwell Intranet"
                ]);
            }

            // ตรวจสอบสถานะการทำงานของพนักงาน
            if (!empty($user->status) && strtolower($user->status) !== 'active') {
                return redirect('/login')->withErrors(['emp_code' => 'บัญชีผู้ใช้นี้ถูกระงับการใช้งานในระบบแล้ว']);
            }

            // บันทึก Token ประจำตัวพนักงาน
            $empCode = $user->emp_code ?? $user->id;
            Microsoft365MailService::saveUserToken($empCode, [
                'email'         => $userEmail,
                'name'          => $userName,
                'access_token'  => $accessToken,
                'refresh_token' => $refreshToken,
                'expires_at'    => time() + $expiresIn,
                'connected_at'  => date('d/m/Y H:i:s'),
            ]);

            Auth::login($user, true);
            $request->session()->regenerate();

            session([
                'emp_code'        => $user->emp_code,
                'user_name'       => $user->name ?? $userName,
                'user_role'       => $user->role ?? 'staff',
                'dept_id'         => $user->dept_id,
                'email'           => $userEmail,
                'm365_user_token' => $accessToken,
                'm365_user_email' => $userEmail,
            ]);

            LoginLogService::record([
                'emp_code'       => $user->emp_code,
                'user_name'      => $user->name ?? $userName,
                'department'     => $user->department ?? 'Kumwell Corp',
                'email'          => $userEmail,
                'login_method'   => 'microsoft_365',
                'status'         => 'success',
                'failure_reason' => null,
            ], $request);

            // บันทึกสถานะออนไลน์
            \App\Services\ActiveSessionService::recordLogin($user, $request, 'microsoft_365');

            return redirect()->intended('/dashboard')
                ->with('success', "เข้าสู่ระบบด้วย Microsoft 365 สำเร็จ ยินดีต้อนรับ {$userName} (ระบบพร้อมส่งอีเมลในนามบัญชีของคุณ)");

        } catch (\Throwable $e) {
            Log::error('Microsoft Callback Exception: ' . $e->getMessage());
            return redirect('/login')->withErrors(['emp_code' => 'เกิดข้อผิดพลาดในการเชื่อมต่อกับ Microsoft: ' . $e->getMessage()]);
        }
    }

    /**
     * บันทึกรหัสผ่าน Outlook App Password ส่วนบุคคลของผู้ใช้งาน (สำหรับโหมด SMTP ส่วนตัว)
     */
    public function savePersonalSmtp(Request $request)
    {
        $request->validate([
            'personal_email'    => 'required|email',
            'personal_password' => 'required|string',
        ]);

        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        $empCode = $user->emp_code ?? $user->id;

        Microsoft365MailService::saveUserSmtpCredentials(
            $empCode,
            trim($request->input('personal_email')),
            trim($request->input('personal_password'))
        );

        return back()->with('success', 'บันทึกข้อมูลบัญชี Outlook ส่วนตัวของคุณสำหรับใช้เป็นผู้ส่งเรียบร้อยแล้ว');
    }

    /**
     * ตัดการเชื่อมต่อบัญชี Microsoft 365 หรือ SMTP ส่วนตัวของผู้ใช้
     */
    public function disconnect(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $empCode = $user->emp_code ?? $user->id;

            Microsoft365MailService::removeUserToken($empCode);
            Microsoft365MailService::removeUserSmtpCredentials($empCode);

            session()->forget(['m365_user_token', 'm365_user_email']);
        }

        return back()->with('success', 'ยกเลิกการเชื่อมต่อบัญชีส่วนตัวเรียบร้อยแล้ว');
    }
}

