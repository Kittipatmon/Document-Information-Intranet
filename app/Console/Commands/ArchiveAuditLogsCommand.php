<?php

namespace App\Console\Commands;

use App\Modules\Audit\Services\AuditService;
use Illuminate\Console\Command;

class ArchiveAuditLogsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'audit:archive 
                            {--type=month : ประเภทการจัดเก็บ (month, year, all)} 
                            {--period= : ระบุช่วงเวลา เช่น 2026-02 หรือ 2025} 
                            {--purge : บังคับรันการลบ Log ที่อายุเกิน 5 ปีทันที}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'บีบอัด Audit Trail / Log เป็นไฟล์ ZIP รายเดือน/รายปี และลบไฟล์เก่าที่เกิน 5 ปีอัตโนมัติ';

    /**
     * Execute the console command.
     */
    public function handle(AuditService $auditService): int
    {
        $type = $this->option('type') ?? 'month';
        $period = $this->option('period');

        $this->info("=== กำลังประมวลผล Audit Log Archive & Retention ===");

        if ($type === 'month' || $type === 'all') {
            $this->info("1. กำลังสร้าง ZIP Archive ประจำเดือน...");
            $res = $auditService->archiveMonthlyLogs($period);
            $this->line("   -> " . $res['message']);
            $this->line("   -> ไฟล์: " . $res['file_name'] . " (" . $res['file_size'] . ")");
        }

        if ($type === 'year' || $type === 'all') {
            $this->info("2. กำลังรวบรวม ZIP Archive ประจำปี (จัดเก็บ 5 ปี)...");
            $res = $auditService->archiveYearlyLogs($period);
            $this->line("   -> " . $res['message']);
            $this->line("   -> ไฟล์: " . $res['file_name'] . " (" . $res['file_size'] . ")");
        }

        if ($this->option('purge') || $type === 'all' || $type === 'year') {
            $this->info("3. กำลังตรวจสอบนโยบายการจัดเก็บ 5 ปี (Auto-Purge เก่าสุด)...");
            $res = $auditService->purgeOldArchives(5);
            $this->line("   -> " . $res['message']);
        }

        $this->info("=== ดำเนินการเสร็จสมบูรณ์ตามมาตรฐาน QMS / ISO 9001:2026 ===");
        return Command::SUCCESS;
    }
}
