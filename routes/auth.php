<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\MicrosoftAuthController;

/*
|--------------------------------------------------------------------------
| Authentication Routes (ระบบยืนยันตัวตน)
|--------------------------------------------------------------------------
*/

Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('login');
Route::get('/login', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::post('/auth/login-basic', [LoginBasic::class, 'login'])->name('auth-login-basic-post');
Route::post('/logout', [LoginBasic::class, 'logout'])->name('logout');
Route::get('/logout', [LoginBasic::class, 'logout']);
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');

// Microsoft 365 Personal Account Login & OAuth (ส่งอีเมลด้วยบัญชีส่วนตัวของผู้ส่ง - ไม่มีบัญชีกลาง)
Route::get('/auth/microsoft',              [MicrosoftAuthController::class, 'redirect'])->name('auth-microsoft-redirect');
Route::get('/auth/microsoft/callback',     [MicrosoftAuthController::class, 'callback'])->name('auth-microsoft-callback');
Route::post('/auth/microsoft/disconnect',  [MicrosoftAuthController::class, 'disconnect'])->name('auth-microsoft-disconnect');
Route::post('/auth/personal-smtp',         [MicrosoftAuthController::class, 'savePersonalSmtp'])->name('auth-personal-smtp-save');
