<?php

use Illuminate\Foundation\Console\ClosureCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    /** @var ClosureCommand $this */
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Audit Trail & Log Lifecycle Automated Schedule (ISO 9001 / IATF 16949 Compliant)
 */
// 1. เมื่อครบเดือน: บีบอัด Log ทั้งเดือนเป็น ZIP อัตโนมัติในวันที่ 1 ของทุกเดือน เวลา 00:00 น.
Schedule::command('audit:archive --type=month')
    ->monthlyOn(1, '00:00')
    ->appendOutputTo(storage_path('logs/audit_archive.log'))
    ->description('บีบอัด Audit Log รายเดือนเป็น ZIP อัตโนมัติ และลบ Log เก่าออกจาก Active DB');

// 2. เมื่อครบปี: รวบรวม Log ทั้ง 12 เดือนเป็น ZIP ประจำปีอัตโนมัติในวันที่ 1 มกราคม เวลา 01:00 น.
Schedule::command('audit:archive --type=year')
    ->yearlyOn(1, 1, '01:00')
    ->appendOutputTo(storage_path('logs/audit_archive.log'))
    ->description('รวบรวม Audit Log เป็น ZIP ประจำปีอัตโนมัติ (จัดเก็บ 5 ปี)');

// 3. นโยบายจัดเก็บ 5 ปี: ตรวจสอบและลบไฟล์ Archive เก่าสุดที่อายุเกิน 5 ปีออกอัตโนมัติ ทุกวันเวลา 02:00 น.
Schedule::command('audit:archive --purge')
    ->dailyAt('02:00')
    ->appendOutputTo(storage_path('logs/audit_archive.log'))
    ->description('ตรวจสอบและลบไฟล์ Archive เก่าที่อายุเกิน 5 ปีออกอัตโนมัติ (Auto Purge)');
