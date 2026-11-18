@echo off
:: ============================================================================
:: Document Information Intranet - Automated Audit Archive Task Runner
:: ตั้งค่าใน Windows Task Scheduler ให้รันไฟล์นี้ทุก 1 นาที หรือรันตามรอบเวลา
:: ============================================================================
cd /d "%~dp0"
echo [%date% %time%] Running Laravel Schedule for Audit Archives... >> "storage\logs\audit_archive.log"
php artisan schedule:run >> "storage\logs\audit_archive.log" 2>&1
