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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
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
        });
    }
}
