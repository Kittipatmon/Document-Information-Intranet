@echo off
:: ============================================================================
:: Document Information Intranet - Automated Scheduler Background Worker
:: ดับเบิ้ลคลิกไฟล์นี้เพื่อเปิดรันระบบอัตโนมัติค้างไว้ในพื้นหลัง (Background Worker)
:: ============================================================================
title Audit Log Scheduler Daemon
echo =====================================================================
echo  Document Information Intranet - Audit Scheduler Worker is running...
echo  - Monthly ZIP Archive: Runs on 1st of every month at 00:00
echo  - Yearly ZIP Archive:  Runs on Jan 1st of every year at 01:00
echo  - 5-Year Auto Purge:   Runs daily at 02:00
echo =====================================================================
cd /d "%~dp0"
php artisan schedule:work
pause
