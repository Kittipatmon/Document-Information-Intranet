<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginBasic extends Controller
{
    /**
     * Show the login page
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()->intended('/dashboard');
        }

        $pageConfigs = ['myLayout' => 'blank'];
        return view('content.authentications.auth-login-basic', ['pageConfigs' => $pageConfigs]);
    }

    /**
     * Handle authentication with emp_code and password
     */
    public function login(Request $request)
    {
        // Support both emp_code and email-username input names
        $empCodeInput = $request->input('emp_code') ?? $request->input('email-username');

        $request->merge(['emp_code' => $empCodeInput]);

        $request->validate([
            'emp_code' => 'required|string',
            'password' => 'required|string',
        ], [
            'emp_code.required' => 'กรุณากรอกรหัสพนักงาน (emp_code)',
            'password.required' => 'กรุณากรอกรหัสผ่าน (password)',
        ]);

        $empCode = trim($request->input('emp_code'));
        $password = $request->input('password');
        $remember = $request->boolean('remember-me') || $request->boolean('remember');

        // Find user by emp_code, or username / email fallback
        $user = User::where(function ($query) use ($empCode) {
            $query->where('emp_code', $empCode)
                  ->orWhere('username', $empCode)
                  ->orWhere('email', $empCode);
        })->first();

        if (!$user) {
            \App\Services\LoginLogService::record([
                'emp_code'       => $empCode,
                'user_name'      => 'ไม่พบในระบบ',
                'department'     => '-',
                'email'          => '-',
                'login_method'   => 'password',
                'status'         => 'failed',
                'failure_reason' => 'รหัสพนักงาน หรือ รหัสผ่าน ผิดพลาด (ไม่พบรหัสพนักงาน)',
            ], $request);

            return back()
                ->withErrors(['emp_code' => 'รหัสพนักงาน หรือ รหัสผ่าน ผิดพลาด'])
                ->withInput($request->only('emp_code'));
        }

        // Check if user account is active
        if (!empty($user->status) && strtolower($user->status) !== 'active') {
            \App\Services\LoginLogService::record([
                'emp_code'       => $user->emp_code ?? $empCode,
                'user_name'      => $user->name ?? 'พนักงาน',
                'department'     => $user->department ?? 'Kumwell',
                'email'          => $user->email ?? '-',
                'login_method'   => 'password',
                'status'         => 'failed',
                'failure_reason' => 'บัญชีผู้ใช้นี้ถูกระงับการใช้งานหรือพ้นสภาพพนักงานแล้ว',
            ], $request);

            return back()
                ->withErrors(['emp_code' => 'บัญชีผู้ใช้นี้ถูกระงับการใช้งานหรือพ้นสภาพพนักงานแล้ว'])
                ->withInput($request->only('emp_code'));
        }

        // Verify password (Bcrypt or direct comparison fallback)
        $passwordValid = Hash::check($password, $user->password) || ($password === $user->password);

        if (!$passwordValid) {
            \App\Services\LoginLogService::record([
                'emp_code'       => $user->emp_code ?? $empCode,
                'user_name'      => $user->name ?? 'พนักงาน',
                'department'     => $user->department ?? 'Kumwell',
                'email'          => $user->email ?? '-',
                'login_method'   => 'password',
                'status'         => 'failed',
                'failure_reason' => 'รหัสพนักงาน หรือ รหัสผ่าน ผิดพลาด (Password mismatch)',
            ], $request);

            return back()
                ->withErrors(['emp_code' => 'รหัสพนักงาน หรือ รหัสผ่าน ผิดพลาด'])
                ->withInput($request->only('emp_code'));
        }

        // Log the user in
        Auth::login($user, $remember);
        $request->session()->regenerate();

        // บันทึก Log การเข้าสู่ระบบสำเร็จ
        \App\Services\LoginLogService::record([
            'emp_code'       => $user->emp_code ?? $empCode,
            'user_name'      => $user->name ?? 'พนักงาน',
            'department'     => $user->department ?? 'Kumwell Corp',
            'email'          => $user->email ?? '-',
            'login_method'   => 'password',
            'status'         => 'success',
            'failure_reason' => null,
        ], $request);

        // บันทึกสถานะผู้ใช้งานออนไลน์ (Active Online Session)
        \App\Services\ActiveSessionService::recordLogin($user, $request, 'password');

        // Store user attributes into session for quick global access
        session([
            'emp_code'   => $user->emp_code,
            'user_name'  => $user->name,
            'user_role'  => $user->role ?? 'staff',
            'dept_id'    => $user->dept_id,
            'email'      => $user->email,
        ]);

        return redirect()->intended('/dashboard')->with('success', 'เข้าสู่ระบบสำเร็จ ยินดีต้อนรับ ' . $user->name);
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        \App\Services\ActiveSessionService::recordLogout();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/auth/login-basic')->with('success', 'ออกจากระบบเรียบร้อยแล้ว');
    }
}
