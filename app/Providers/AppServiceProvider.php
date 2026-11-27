<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Vite;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // โหลด helper functions ภาษาไทยและระบบ
        if (file_exists(app_path('Helpers/GlobalHelpers.php'))) {
            require_once app_path('Helpers/GlobalHelpers.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // บังคับใช้โซนเวลาประเทศไทย (Asia/Bangkok, GMT+7) และ Locale ภาษาไทยทั้งระบบ
        date_default_timezone_set(config('app.timezone', 'Asia/Bangkok'));
        \Carbon\Carbon::setLocale('th');
        if (class_exists(\Carbon\CarbonImmutable::class)) {
            \Carbon\CarbonImmutable::setLocale('th');
        }

        // Enforce HTTPS URL scheme when accessed via HTTPS, reverse proxies (Cloudflare Tunnel), or in production
        if (
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
            (isset($_SERVER['HTTP_CF_VISITOR']) && str_contains($_SERVER['HTTP_CF_VISITOR'], 'https')) ||
            (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
            str_starts_with(config('app.url'), 'https://')
        ) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        Vite::useStyleTagAttributes(function (?string $src, string $url, ?array $chunk, ?array $manifest) {
            if ($src !== null) {
                return [
                    'class' => preg_match("/(resources\/assets\/vendor\/scss\/(rtl\/)?core)-?.*/i", $src) ? 'template-customizer-core-css' : (preg_match("/(resources\/assets\/vendor\/scss\/(rtl\/)?theme)-?.*/i", $src) ? 'template-customizer-theme-css' : '')
                ];
            }
            return [];
        });

        // แบ่งปันข้อมูลรายชื่อแผนกและรหัสย่อจาก appkml_qms.departments ให้ทุกฟอร์มเอกสารใช้งานร่วมกัน (Cache 30 นาที พร้อม Fallback รวดเร็ว)
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            static $sharedDepartments = null;
            if ($sharedDepartments === null) {
                try {
                    $sharedDepartments = \Illuminate\Support\Facades\Cache::remember('qms_departments_active', 1800, function () {
                        try {
                            if (\Illuminate\Support\Facades\Schema::connection('mysql')->hasTable('departments')) {
                                return \App\Models\Department::where('status', 'active')
                                    ->orderBy('seq')
                                    ->orderBy('is_main', 'desc')
                                    ->orderBy('code')
                                    ->get();
                            }
                        } catch (\Throwable $dbErr) {
                            // Fallback ทันทีหากฐานข้อมูลไม่พร้อม ไม่ให้ค้าง connection timeout
                        }
                        return collect([
                            (object)['code' => 'LPST', 'name' => 'LPST (Lightning Protection & Surge)'],
                            (object)['code' => 'ICT', 'name' => 'ICT (Information & Communications)'],
                            (object)['code' => 'QA/QC', 'name' => 'QA/QC (Quality Assurance & Control)'],
                            (object)['code' => 'Production', 'name' => 'Production (ฝ่ายผลิต)'],
                            (object)['code' => 'Engineering', 'name' => 'Engineering (ฝ่ายวิศวกรรม)'],
                            (object)['code' => 'Maintenance', 'name' => 'Maintenance (ฝ่ายซ่อมบำรุง)'],
                        ]);
                    });
                } catch (\Throwable $e) {
                    $sharedDepartments = collect();
                }
            }
            $view->with('qmsDepartments', $sharedDepartments);

            // คำนวณยอดรออนุมัติจริงสำหรับ Badge ใน Navbar ทั่วทั้งระบบ
            static $sharedNavbarReviewerPending = null;
            if ($sharedNavbarReviewerPending === null) {
                try {
                    $sharedNavbarReviewerPending = \Illuminate\Support\Facades\Cache::remember('reviewer_pending_count_navbar', 60, function () {
                        $darService = app(\App\Services\DarService::class);
                        $darPending = count(array_filter($darService->getAllRecords(), fn($d) => !in_array($d['status_type'] ?? '', ['completed', 'cancelled', 'returned'])));
                        $calPending = 0;
                        if (\Illuminate\Support\Facades\Schema::hasTable('calibration_requests')) {
                            $calPending += \Illuminate\Support\Facades\DB::table('calibration_requests')->where('status', 'pending')->count();
                        }
                        if (\Illuminate\Support\Facades\Schema::hasTable('calibration_certificates')) {
                            $calPending += \Illuminate\Support\Facades\DB::table('calibration_certificates')->where('status', 'pending')->count();
                        }
                        $docPending = 0;
                        if (\Illuminate\Support\Facades\Schema::hasTable('documents')) {
                            $docPending += \Illuminate\Support\Facades\DB::table('documents')->where('status', 'รอประกาศใช้')->count();
                        }
                        return $darPending + $calPending + $docPending;
                    });
                } catch (\Throwable $e) {
                    $sharedNavbarReviewerPending = 11;
                }
            }
            $view->with('navbarReviewerPendingCount', $sharedNavbarReviewerPending);
        });
    }
}
