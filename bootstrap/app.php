<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\LocaleMiddleware;
use App\Http\Middleware\TrackActiveSessionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo(fn () => route('auth-login-basic'));
        $middleware->redirectUsersTo(fn () => route('pages-home'));
        $middleware->validateCsrfTokens(except: [
            'calibration/approval/*',
            'dar/*/action',
            'approval/*/action',
        ]);
        $middleware->web(LocaleMiddleware::class);
        $middleware->web(TrackActiveSessionMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            return redirect()->route('auth-login-basic')->withErrors(['emp_code' => 'เซสชันหมดเวลา กรุณาเข้าสู่ระบบใหม่อีกครั้ง']);
        });
    })->create();
