<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Microsoft365MailService;

class TestMailCommand extends Command
{
    protected $signature = 'mail:test {email : อีเมลปลายทางที่ต้องการทดสอบส่ง}';
    protected $description = 'ทดสอบการส่งอีเมลผ่าน Microsoft 365 (Graph API หรือ SMTP)';

    public function handle(): int
    {
        $recipient = $this->argument('email');
        $this->info("กำลังทดสอบส่งอีเมลไปยัง: {$recipient}");

        $isGraphConfigured = Microsoft365MailService::isConfigured();
        $this->line("โหมดที่ตรวจพบ: " . ($isGraphConfigured ? "Microsoft 365 Graph API (OAuth2)" : "SMTP / Laravel Mailer (" . config('mail.default') . ")"));

        $subject = "[ทดสอบระบบ Intranet] ทดสอบการส่งอีเมลผ่าน Microsoft 365 / Outlook";
        $body = "<h2>ระบบ Document Information Intranet</h2><p>อีเมลนี้เป็นการทดสอบการส่งอีเมลแจ้งเตือนผ่าน Microsoft 365 / Outlook สำเร็จเรียบร้อยแล้ว เมื่อวันที่: " . date('d/m/Y H:i:s') . "</p>";

        $result = Microsoft365MailService::send([$recipient], $subject, $body);

        if ($result['success']) {
            $this->info("✓ สำเร็จ! " . $result['message']);
            return Command::SUCCESS;
        } else {
            $this->error("✗ ไม่สำเร็จ: " . $result['message']);
            $this->warn("ข้อแนะนำสำหรับ Microsoft 365:");
            $this->line("1. หากใช้ SMTP ให้ตรวจสอบว่าเปิด 'Authenticated SMTP' ใน M365 Admin Center แล้วหรือไม่ หรือใช้ App Password หากมี 2FA");
            $this->line("2. หาก M365 ปิด Basic Auth ให้ใส่ MICROSOFT_365_TENANT_ID, CLIENT_ID, CLIENT_SECRET ใน .env เพื่อส่งผ่าน Graph API แทน");
            return Command::FAILURE;
        }
    }
}

