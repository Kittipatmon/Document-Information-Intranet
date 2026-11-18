<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ComplaintService
{
    protected string $filePath;
    protected string $emailLogsPath;

    public function __construct()
    {
        $this->filePath = storage_path('app/complaint_records.json');
        $this->emailLogsPath = storage_path('app/complaint_email_logs.json');
        $this->ensureDataInitialized();
    }

    /**
     * รายการหมวดหมู่เรื่องร้องเรียนและข้อเสนอแนะ
     */
    public static function getCategories(): array
    {
        return [
            'it_system' => [
                'id' => 'it_system',
                'name' => 'ระบบ IT / โปรแกรม / เครือข่าย',
                'name_en' => 'IT Systems & Network',
                'icon' => 'tabler-device-laptop',
                'color' => 'primary',
                'desc' => 'ปัญหาการเข้าใช้งานระบบ อินเทอร์เน็ต คอมพิวเตอร์ หรือโปรแกรม Intranet',
            ],
            'operation' => [
                'id' => 'operation',
                'name' => 'การทำงาน / ขั้นตอนการปฏิบัติงาน',
                'name_en' => 'Operation & Workflow',
                'icon' => 'tabler-settings-cog',
                'color' => 'warning',
                'desc' => 'ขั้นตอนการทำงานที่ล่าช้า ซ้ำซ้อน หรือต้องการปรับปรุงกระบวนการ',
            ],
            'personnel' => [
                'id' => 'personnel',
                'name' => 'บุคลากร / การบริการ',
                'name_en' => 'Personnel & Service',
                'icon' => 'tabler-users',
                'color' => 'info',
                'desc' => 'การประสานงาน พฤติกรรมบริการ หรือข้อเสนอแนะเกี่ยวกับบุคลากร',
            ],
            'dcc_document' => [
                'id' => 'dcc_document',
                'name' => 'เอกสาร / ระบบควบคุมเอกสาร DCC',
                'name_en' => 'Document Control & DCC Online',
                'icon' => 'tabler-file-certificate',
                'color' => 'success',
                'desc' => 'รหัสเอกสารผิดพลาด ลิงก์ดาวน์โหลดใช้งานไม่ได้ หรือขอปรับปรุงแบบฟอร์ม',
            ],
            'facility' => [
                'id' => 'facility',
                'name' => 'สถานที่ / อุปกรณ์ / อาคาร',
                'name_en' => 'Facility & Equipment',
                'icon' => 'tabler-building',
                'color' => 'danger',
                'desc' => 'สิ่งอำนวยความสะดวก ความปลอดภัย หรือสภาพแวดล้อมในการปฏิบัติงาน',
            ],
            'other' => [
                'id' => 'other',
                'name' => 'ข้อเสนอแนะและเรื่องอื่นๆ',
                'name_en' => 'Other Suggestions',
                'icon' => 'tabler-bulb',
                'color' => 'secondary',
                'desc' => 'ไอเดียพัฒนาองค์กร นวัตกรรม หรือเรื่องร้องเรียนทั่วไป',
            ],
        ];
    }

    /**
     * แผนกที่สามารถมอบหมายเรื่องร้องเรียนให้รับผิดชอบ
     */
    public static function getDepartments(): array
    {
        return [
            'IT' => 'ฝ่ายเทคโนโลยีสารสนเทศ (IT Department)',
            'DCC' => 'ฝ่ายควบคุมเอกสารและระบบคุณภาพ (DCC & QMES)',
            'HR' => 'ฝ่ายทรัพยากรบุคคล (Human Resources - HR)',
            'Admin' => 'ฝ่ายบริหารทั่วไปและอาคารสถานที่ (General Admin)',
            'QA/QC' => 'ฝ่ายควบคุมและประกันคุณภาพ (QA/QC)',
            'Production' => 'ฝ่ายผลิตและปฏิบัติการ (Production)',
            'Safety' => 'ฝ่ายความปลอดภัยและชีวอนามัย (Safety & EHS)',
            'Purchasing' => 'ฝ่ายจัดซื้อและคลังสินค้า (Procurement & Warehouse)',
        ];
    }

    /**
     * สถานะเรื่องร้องเรียน
     */
    public static function getStatuses(): array
    {
        return [
            'pending' => [
                'key' => 'pending',
                'label' => 'รอรับเรื่อง',
                'label_en' => 'Pending',
                'badge' => 'warning',
                'color' => '#f59e0b',
                'icon' => 'tabler-clock-hour-4',
            ],
            'in_progress' => [
                'key' => 'in_progress',
                'label' => 'กำลังดำเนินการ',
                'label_en' => 'In Progress',
                'badge' => 'info',
                'color' => '#0ea5e9',
                'icon' => 'tabler-loader',
            ],
            'resolved' => [
                'key' => 'resolved',
                'label' => 'แก้ไขแล้ว',
                'label_en' => 'Resolved',
                'badge' => 'success',
                'color' => '#10b981',
                'icon' => 'tabler-circle-check',
            ],
            'closed' => [
                'key' => 'closed',
                'label' => 'ปิดเรื่อง',
                'label_en' => 'Closed',
                'badge' => 'secondary',
                'color' => '#64748b',
                'icon' => 'tabler-circle-minus',
            ],
        ];
    }

    /**
     * โหลดข้อมูลเรื่องร้องเรียนทั้งหมด
     */
    public function getAllComplaints(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $json = file_get_contents($this->filePath);
        $data = json_decode($json, true);

        return is_array($data) ? $data : [];
    }

    /**
     * ดึงข้อมูลเรื่องร้องเรียนตาม Ticket ID หรือ Ticket No.
     */
    public function getComplaintById(string $identifier): ?array
    {
        $all = $this->getAllComplaints();
        foreach ($all as $item) {
            if (($item['id'] ?? '') === $identifier || ($item['ticket_no'] ?? '') === $identifier) {
                return $item;
            }
        }
        return null;
    }

    /**
     * คำนวณสรุปสถิติสถานะ
     */
    public function getStats(?array $records = null): array
    {
        $records = $records ?? $this->getAllComplaints();

        $stats = [
            'total' => count($records),
            'pending' => 0,
            'in_progress' => 0,
            'resolved' => 0,
            'closed' => 0,
        ];

        foreach ($records as $r) {
            $status = $r['status'] ?? 'pending';
            if (isset($stats[$status])) {
                $stats[$status]++;
            }
        }

        return $stats;
    }

    /**
     * สร้างหมายเลข Ticket อัตโนมัติ (เช่น CMP-2026-0005)
     */
    public function generateNextTicketNo(): string
    {
        $all = $this->getAllComplaints();
        $year = date('Y');
        $maxSeq = 0;

        foreach ($all as $item) {
            $ticket = $item['ticket_no'] ?? '';
            if (preg_match('/CMP-' . $year . '-(\d+)/', $ticket, $matches)) {
                $seq = (int)$matches[1];
                if ($seq > $maxSeq) {
                    $maxSeq = $seq;
                }
            }
        }

        $nextSeq = $maxSeq + 1;
        return sprintf('CMP-%s-%04d', $year, $nextSeq);
    }

    /**
     * บันทึกคำร้องเรียนใหม่
     */
    public function saveComplaint(array $input, array $uploadedFiles = []): array
    {
        $all = $this->getAllComplaints();
        $ticketNo = $this->generateNextTicketNo();
        $now = date('Y-m-d H:i:s');
        $categories = self::getCategories();
        $catKey = $input['category'] ?? 'other';
        $categoryInfo = $categories[$catKey] ?? $categories['other'];

        // จัดการไฟล์แนบ
        $attachedFiles = [];
        $uploadDir = public_path('uploads/complaints');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $allowedExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'zip'];

        foreach ($uploadedFiles as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $extension = strtolower($file->getClientOriginalExtension());
                if (!in_array($extension, $allowedExts, true)) {
                    continue; // ข้ามไฟล์ที่ไม่ได้รับอนุญาตเพื่อความปลอดภัย
                }

                $originalName = $file->getClientOriginalName();
                $cleanName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
                $fileName = time() . '_' . uniqid() . '_' . $cleanName . '.' . $extension;
                $file->move($uploadDir, $fileName);

                $attachedFiles[] = [
                    'original_name' => $originalName,
                    'file_name' => $fileName,
                    'file_path' => 'uploads/complaints/' . $fileName,
                    'file_size' => $this->formatFileSize($file->getSize() ?: 1024),
                    'extension' => $extension,
                    'is_image' => in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']),
                ];
            }
        }

        $isAnonymous = !empty($input['is_anonymous']);
        $complainantName = $isAnonymous ? 'ไม่เปิดเผยตัวตน (Anonymous)' : ($input['complainant_name'] ?? 'ผู้ใช้งานทั่วไป');
        $complainantEmpCode = $isAnonymous ? '-' : ($input['complainant_emp_code'] ?? '-');
        $complainantDept = $isAnonymous ? '-' : ($input['complainant_dept'] ?? '-');
        $complainantEmail = $isAnonymous ? ($input['contact_email'] ?? '') : ($input['complainant_email'] ?? '');
        $complainantPhone = $isAnonymous ? '' : ($input['complainant_phone'] ?? '');

        // แผนกที่ถูกมอบหมายเบื้องต้นตามประเภท
        $assignedDept = $input['target_department'] ?? $this->suggestDepartmentByCategory($catKey);

        $newRecord = [
            'id' => (string)time() . rand(100, 999),
            'ticket_no' => $ticketNo,
            'subject' => trim($input['subject'] ?? 'แจ้งข้อเสนอแนะ'),
            'description' => trim($input['description'] ?? ''),
            'location' => trim($input['location'] ?? 'อาคารสำนักงาน / โรงงาน'),
            'category' => $catKey,
            'category_name' => $categoryInfo['name'],
            'category_color' => $categoryInfo['color'],
            'urgency' => $input['urgency'] ?? 'normal', // normal, medium, high
            'is_anonymous' => $isAnonymous,
            'complainant_name' => $complainantName,
            'complainant_emp_code' => $complainantEmpCode,
            'complainant_dept' => $complainantDept,
            'complainant_email' => $complainantEmail,
            'complainant_phone' => $complainantPhone,
            'assigned_department' => $assignedDept,
            'assigned_person' => 'เจ้าหน้าที่ผู้ประสานงาน DCC',
            'status' => 'pending',
            'created_at' => date('d/m/Y H:i', strtotime($now)),
            'date_raw' => $now,
            'updated_at' => date('d/m/Y H:i', strtotime($now)),
            'resolution_note' => '',
            'closed_at' => null,
            'files' => $attachedFiles,
            'timeline' => [
                [
                    'step' => '1. รับแจ้งเรื่อง',
                    'title' => 'ส่งเรื่องร้องเรียนเข้าสู่ระบบ DCC Online เรียบร้อย',
                    'actor' => $complainantName,
                    'role' => $isAnonymous ? 'ผู้แจ้ง (นิรนาม)' : 'ผู้แจ้งเรื่อง',
                    'timestamp' => date('d/m/Y H:i น.', strtotime($now)),
                    'status' => 'Done',
                    'badge' => 'primary',
                    'comment' => 'เรื่องร้องเรียนได้รับการบันทึกในระบบและออกหมายเลขอ้างอิง ' . $ticketNo,
                ],
                [
                    'step' => '2. ตรวจสอบ & มอบหมาย',
                    'title' => 'เจ้าหน้าที่ DCC ตรวจสอบความสมบูรณ์และส่งต่อแผนก ' . $assignedDept,
                    'actor' => 'เจ้าหน้าที่ DCC Online (HA)',
                    'role' => 'Document Controller / Center Admin',
                    'timestamp' => date('d/m/Y H:i น.', strtotime('+5 minutes', strtotime($now))),
                    'status' => 'In Progress',
                    'badge' => 'warning',
                    'comment' => 'ส่งเรื่องไปยังหัวหน้างานและผู้ดูแลแผนก ' . $assignedDept . ' เพื่อตรวจสอบข้อเท็จจริง',
                ],
            ],
        ];

        // แทรกไว้บนสุด (ใหม่ล่าสุด)
        array_unshift($all, $newRecord);
        $this->saveAllComplaints($all);

        // ส่ง Email แจ้งเตือน
        $this->sendEmailNotification('new_complaint', $newRecord, [
            'to_email' => $complainantEmail,
            'to_name' => $complainantName,
            'assigned_dept' => $assignedDept,
        ]);

        return $newRecord;
    }

    /**
     * อัปเดตสถานะและข้อมูลการมอบหมาย
     */
    public function updateComplaintStatus(
        string $identifier,
        string $newStatus,
        ?string $assignedDept = null,
        ?string $assignedPerson = null,
        ?string $resolutionNote = null,
        ?string $actionBy = null
    ): ?array {
        $all = $this->getAllComplaints();
        $foundIndex = -1;

        foreach ($all as $index => $item) {
            if (($item['id'] ?? '') === $identifier || ($item['ticket_no'] ?? '') === $identifier) {
                $foundIndex = $index;
                break;
            }
        }

        if ($foundIndex === -1) {
            return null;
        }

        $now = date('Y-m-d H:i:s');
        $item = $all[$foundIndex];
        $oldStatus = $item['status'] ?? 'pending';
        $statuses = self::getStatuses();
        $statusInfo = $statuses[$newStatus] ?? $statuses['in_progress'];
        $actorName = $actionBy ?: (Auth::user()->name ?? 'เจ้าหน้าที่ DCC / ผู้ดูแลระบบ');

        $item['status'] = $newStatus;
        $item['updated_at'] = date('d/m/Y H:i', strtotime($now));

        if ($assignedDept) {
            $item['assigned_department'] = $assignedDept;
        }
        if ($assignedPerson) {
            $item['assigned_person'] = $assignedPerson;
        }
        if ($resolutionNote !== null) {
            $item['resolution_note'] = trim($resolutionNote);
        }
        if ($newStatus === 'closed') {
            $item['closed_at'] = date('d/m/Y H:i', strtotime($now));
        }

        // เพิ่ม Timeline Event
        $timelineTitle = 'ปรับปรุงสถานะเป็น: ' . $statusInfo['label'];
        $comment = $resolutionNote ?: ('เปลี่ยนสถานะเรื่องร้องเรียนโดย ' . $actorName);
        if ($assignedDept || $assignedPerson) {
            $comment .= ' (มอบหมาย: ' . ($assignedPerson ?: 'หัวหน้าแผนก') . ' แผนก ' . ($assignedDept ?: $item['assigned_department']) . ')';
        }

        $item['timeline'][] = [
            'step' => 'สถานะ: ' . $statusInfo['label'],
            'title' => $timelineTitle,
            'actor' => $actorName,
            'role' => 'ผู้จัดการเรื่องร้องเรียน',
            'timestamp' => date('d/m/Y H:i น.', strtotime($now)),
            'status' => 'Done',
            'badge' => $statusInfo['badge'],
            'comment' => $comment,
        ];

        $all[$foundIndex] = $item;
        $this->saveAllComplaints($all);

        // ส่ง Email แจ้งเตือนการอัปเดตสถานะ
        $this->sendEmailNotification('status_changed', $item, [
            'to_email' => $item['complainant_email'] ?? '',
            'to_name' => $item['complainant_name'] ?? 'ผู้แจ้งเรื่อง',
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'resolution_note' => $resolutionNote,
            'action_by' => $actorName,
        ]);

        return $item;
    }

    /**
     * แนะนำแผนกที่เกี่ยวข้องตามหมวดหมู่
     */
    protected function suggestDepartmentByCategory(string $category): string
    {
        return match ($category) {
            'it_system' => 'IT',
            'dcc_document' => 'DCC',
            'personnel' => 'HR',
            'facility' => 'Admin',
            'operation' => 'QA/QC',
            default => 'DCC',
        };
    }

    /**
     * ส่งการแจ้งเตือนทาง Email (Simulated & Real fallback)
     */
    public function sendEmailNotification(string $event, array $complaint, array $extra = []): void
    {
        $ticketNo = $complaint['ticket_no'] ?? 'CMP-XXXX';
        $subject = $complaint['subject'] ?? '';
        $toEmail = $extra['to_email'] ?? ($complaint['complainant_email'] ?? '');
        $toName = $extra['to_name'] ?? ($complaint['complainant_name'] ?? 'ผู้แจ้งเรื่อง');
        $statusLabels = [
            'pending' => 'รอรับเรื่อง',
            'in_progress' => 'กำลังดำเนินการ',
            'resolved' => 'แก้ไขแล้ว',
            'closed' => 'ปิดเรื่อง',
        ];

        $emailSubject = match ($event) {
            'new_complaint' => "[DCC Online] ยืนยันการรับเรื่องร้องเรียน {$ticketNo}: {$subject}",
            'status_changed' => "[DCC Online] อัปเดตสถานะเรื่องร้องเรียน {$ticketNo} เป็น '" . ($statusLabels[$complaint['status']] ?? '') . "'",
            default => "[DCC Online] แจ้งเตือนเกี่ยวกับเรื่องร้องเรียน {$ticketNo}",
        };

        $emailBody = "
            <div style='font-family: sans-serif; line-height: 1.6; color: #333;'>
                <div style='background: #0f172a; padding: 20px; color: #ffffff;'>
                    <h2 style='color: #ff9f43; margin: 0;'>Kumwell DOCUMENT INTRANET</h2>
                    <p style='margin: 5px 0 0; font-size: 14px;'>ศูนย์รับเรื่องร้องเรียนและข้อเสนอแนะ DCC Online</p>
                </div>
                <div style='padding: 24px; background: #f8fafc; border: 1px solid #e2e8f0;'>
                    <p>เรียน <strong>{$toName}</strong>,</p>
                    <p>ระบบขอแจ้งความคืบหน้าเรื่องร้องเรียน/ข้อเสนอแนะของท่าน ดังนี้:</p>
                    <table style='width: 100%; border-collapse: collapse; margin: 15px 0; background: #ffffff;'>
                        <tr><td style='padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: bold; width: 140px;'>หมายเลข Ticket:</td><td style='padding: 8px 12px; border: 1px solid #e2e8f0; color: #7367f0; font-weight: bold;'>{$ticketNo}</td></tr>
                        <tr><td style='padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: bold;'>หัวข้อเรื่อง:</td><td style='padding: 8px 12px; border: 1px solid #e2e8f0;'>{$subject}</td></tr>
                        <tr><td style='padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: bold;'>หมวดหมู่:</td><td style='padding: 8px 12px; border: 1px solid #e2e8f0;'>{$complaint['category_name']}</td></tr>
                        <tr><td style='padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: bold;'>สถานะปัจจุบัน:</td><td style='padding: 8px 12px; border: 1px solid #e2e8f0;'><strong style='color: #0ea5e9;'>" . ($statusLabels[$complaint['status']] ?? $complaint['status']) . "</strong></td></tr>
                        <tr><td style='padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: bold;'>แผนกที่รับผิดชอบ:</td><td style='padding: 8px 12px; border: 1px solid #e2e8f0;'>{$complaint['assigned_department']} (" . ($complaint['assigned_person'] ?? 'เจ้าหน้าที่') . ")</td></tr>
                        " . (!empty($complaint['resolution_note']) ? "<tr><td style='padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: bold;'>บันทึกการแก้ไข:</td><td style='padding: 8px 12px; border: 1px solid #e2e8f0; color: #10b981;'>{$complaint['resolution_note']}</td></tr>" : '') . "
                    </table>
                    <p style='font-size: 13px; color: #64748b;'>ท่านสามารถติดตามความคืบหน้าได้ตลอด 24 ชั่วโมงผ่านหน้าเว็บ DCC Online ด้วยหมายเลข Ticket ข้างต้น</p>
                </div>
                <div style='background: #e2e8f0; padding: 12px 20px; font-size: 12px; color: #64748b; text-align: center;'>
                    อีเมลฉบับนี้ส่งโดยระบบอัตโนมัติ QMES & DCC Online • มาตรฐาน ISO 9001:2026
                </div>
            </div>
        ";

        // บันทึก Log การส่ง Email เสมอ
        $this->logEmailDispatch([
            'id' => uniqid('mail_'),
            'event' => $event,
            'ticket_no' => $ticketNo,
            'recipient_email' => $toEmail ?: 'dcc-admin@kumwell.com (Admin Notification)',
            'recipient_name' => $toName,
            'subject' => $emailSubject,
            'body_preview' => strip_tags(substr($emailBody, 0, 300)) . '...',
            'sent_at' => date('d/m/Y H:i:s'),
            'status' => 'Delivered (จำลองการส่งสำเร็จ)',
        ]);

        // ส่งจริงผ่าน Mail Facade เฉพาะเมื่อมีการตั้งค่า SMTP จริง (ไม่ติดค้าง Timeout หากเป็นค่าเริ่มต้น)
        $mailUser = config('mail.mailers.smtp.username', '');
        $isConfigured = !empty($mailUser) && !str_contains($mailUser, 'your-outlook') && !str_contains($mailUser, 'placeholder');

        if ($isConfigured && !empty($toEmail) && filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::html($emailBody, function ($msg) use ($toEmail, $toName, $emailSubject) {
                    $msg->to($toEmail, $toName)->subject($emailSubject);
                });
            } catch (\Throwable $e) {
                Log::info("Complaint Email Dispatch notice: " . $e->getMessage());
            }
        }
    }

    /**
     * ดึงประวัติ Email Logs
     */
    public function getEmailLogs(): array
    {
        if (!file_exists($this->emailLogsPath)) {
            return [];
        }
        $json = file_get_contents($this->emailLogsPath);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    /**
     * บันทึก Email Log ลงไฟล์
     */
    protected function logEmailDispatch(array $logItem): void
    {
        $logs = $this->getEmailLogs();
        array_unshift($logs, $logItem);
        // เก็บ 50 รายการล่าสุด
        $logs = array_slice($logs, 0, 50);
        file_put_contents($this->emailLogsPath, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * บันทึกข้อมูลเรื่องร้องเรียนทั้งหมดลงไฟล์
     */
    protected function saveAllComplaints(array $records): void
    {
        file_put_contents($this->filePath, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * แปลงขนาดไฟล์ให้อ่านง่าย
     */
    protected function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    /**
     * ข้อมูลเริ่มต้น (Seeding)
     */
    protected function ensureDataInitialized(): void
    {
        if (!file_exists($this->emailLogsPath)) {
            $initialEmailLogs = [
                [
                    'id' => 'mail_seed_01',
                    'event' => 'status_changed',
                    'ticket_no' => 'CMP-2026-0001',
                    'recipient_email' => 'kittipat.m@kumwell.com',
                    'recipient_name' => 'กิตติพัฒน์ มานุช',
                    'subject' => "[DCC Online] อัปเดตสถานะเรื่องร้องเรียน CMP-2026-0001 เป็น 'แก้ไขแล้ว'",
                    'body_preview' => 'เรียน กิตติพัฒน์ มานุช, ฝ่าย IT ได้ตรวจสอบและแก้ไขสิทธิ์ Network Share Folder ที่โรงงาน 2 เรียบร้อยแล้ว ขณะนี้สามารถเปิดไฟล์ได้ตามปกติ...',
                    'sent_at' => '29/10/2026 14:30:15',
                    'status' => 'Delivered (ส่งสำเร็จ)',
                ],
                [
                    'id' => 'mail_seed_02',
                    'event' => 'new_complaint',
                    'ticket_no' => 'CMP-2026-0004',
                    'recipient_email' => 'dcc-admin@kumwell.com (Admin Notification)',
                    'recipient_name' => 'เจ้าหน้าที่ DCC Online (HA)',
                    'subject' => '[DCC Online] มีเรื่องร้องเรียนใหม่เข้าสู่ระบบ CMP-2026-0004: พบข้อความคำทับศัพท์ภาษาอังกฤษในคู่มือ WI-QA-002',
                    'body_preview' => 'แจ้งเตือนเจ้าหน้าที่ DCC: ได้รับเรื่องร้องเรียนใหม่แบบไม่เปิดเผยตัวตน (Anonymous) หมวดหมู่ เอกสาร DCC Online โปรดเข้าตรวจสอบและมอบหมาย...',
                    'sent_at' => '02/11/2026 15:40:02',
                    'status' => 'Delivered (ส่งสำเร็จ)',
                ],
            ];
            file_put_contents($this->emailLogsPath, json_encode($initialEmailLogs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        if (file_exists($this->filePath) && filesize($this->filePath) > 10) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $initialData = [
            [
                'id' => '1793610001001',
                'ticket_no' => 'CMP-2026-0001',
                'subject' => 'ไม่สามารถเปิดไฟล์แนบแบบฟอร์ม QF-LPS-99 จากเครือข่ายโรงงาน 2 ได้',
                'description' => 'เมื่อคลิกดาวน์โหลดไฟล์แนบ PDF ในหน้าคลังเอกสาร ระบบแจ้งเตือนว่าเครือข่ายขัดข้อง ขอให้ตรวจสอบสิทธิ์การแชร์ไฟล์บนเซิร์ฟเวอร์กลางของโรงงาน 2',
                'location' => 'โรงงาน 2 สายการผลิต LPS',
                'category' => 'it_system',
                'category_name' => 'ระบบ IT / โปรแกรม / เครือข่าย',
                'category_color' => 'primary',
                'urgency' => 'high',
                'is_anonymous' => false,
                'complainant_name' => 'กิตติพัฒน์ มานุช',
                'complainant_emp_code' => '11668',
                'complainant_dept' => 'LPST',
                'complainant_email' => 'kittipat.m@kumwell.com',
                'complainant_phone' => '081-234-5678',
                'assigned_department' => 'IT',
                'assigned_person' => 'คุณพงษ์ศักดิ์ เจริญดี (IT Support)',
                'status' => 'resolved',
                'created_at' => '28/10/2026 09:15',
                'date_raw' => '2026-10-28 09:15:00',
                'updated_at' => '29/10/2026 14:30',
                'resolution_note' => 'ฝ่าย IT ได้ตรวจสอบและแก้ไขสิทธิ์ Network Share Folder ที่โรงงาน 2 เรียบร้อยแล้ว ขณะนี้สามารถเปิดไฟล์ได้ตามปกติ',
                'closed_at' => null,
                'files' => [
                    [
                        'original_name' => 'error_screenshot_factory2.png',
                        'file_name' => 'demo_err_1.png',
                        'file_path' => 'assets/img/illustrations/page-pricing-enterprise.png',
                        'file_size' => '420 KB',
                        'extension' => 'png',
                        'is_image' => true,
                    ]
                ],
                'timeline' => [
                    [
                        'step' => '1. รับแจ้งเรื่อง',
                        'title' => 'ยื่นเรื่องร้องเรียนเข้าสู่ระบบ DCC Online',
                        'actor' => 'กิตติพัฒน์ มานุช',
                        'role' => 'ผู้แจ้งเรื่อง (Originator)',
                        'timestamp' => '28/10/2026 09:15 น.',
                        'status' => 'Done',
                        'badge' => 'primary',
                        'comment' => 'แจ้งปัญหาไฟล์แนบไม่สามารถเปิดได้ที่โรงงาน 2',
                    ],
                    [
                        'step' => '2. ตรวจสอบ & มอบหมาย',
                        'title' => 'ส่งต่อให้ฝ่าย IT ตรวจสอบการเชื่อมต่อเครือข่าย',
                        'actor' => 'เจ้าหน้าที่ DCC Online (HA)',
                        'role' => 'Document Controller',
                        'timestamp' => '28/10/2026 10:00 น.',
                        'status' => 'Done',
                        'badge' => 'info',
                        'comment' => 'มอบหมายคุณพงษ์ศักดิ์ (IT) เข้าตรวจสอบ Network Firewall & Shared Drive',
                    ],
                    [
                        'step' => '3. ดำเนินการแก้ไข',
                        'title' => 'ปรับปรุงการตั้งค่าและแก้ไขสิทธิ์การเข้าถึงไฟล์',
                        'actor' => 'คุณพงษ์ศักดิ์ เจริญดี (IT Support)',
                        'role' => 'IT Officer',
                        'timestamp' => '29/10/2026 14:30 น.',
                        'status' => 'Done',
                        'badge' => 'success',
                        'comment' => 'แก้ไขสิทธิ์การเข้าถึงและทดสอบเปิดไฟล์จากเครื่องปลายทางสำเร็จ',
                    ],
                ],
            ],
            [
                'id' => '1793610001002',
                'ticket_no' => 'CMP-2026-0002',
                'subject' => 'ขั้นตอนการส่งมอบใบแจ้งหนี้ไปยังฝ่ายบัญชีมีความซ้ำซ้อนและใช้เวลานาน',
                'description' => 'ขั้นตอนตาม Procedure เดิมต้องให้พิมพ์เอกสารออกมาลงนามซ้ำซ้อน 3 จุด ทั้งที่มีการอนุมัติผ่านระบบ Digital Intranet เรียบร้อยแล้ว ขอเสนอแนะให้ปรับลดขั้นตอนที่ไม่จำเป็นเพื่อความสะดวกรวดเร็ว',
                'location' => 'สำนักงานใหญ่ ฝ่ายจัดซื้อและคลัง',
                'category' => 'operation',
                'category_name' => 'การทำงาน / ขั้นตอนการปฏิบัติงาน',
                'category_color' => 'warning',
                'urgency' => 'medium',
                'is_anonymous' => false,
                'complainant_name' => 'สุภา จันทร์ดี',
                'complainant_emp_code' => '10892',
                'complainant_dept' => 'QA/QC',
                'complainant_email' => 'supha.c@kumwell.com',
                'complainant_phone' => '089-876-5432',
                'assigned_department' => 'DCC',
                'assigned_person' => 'คุณสมศรี เจริญสุข (DCC Head)',
                'status' => 'in_progress',
                'created_at' => '30/10/2026 11:20',
                'date_raw' => '2026-10-30 11:20:00',
                'updated_at' => '01/11/2026 10:15',
                'resolution_note' => 'ฝ่าย DCC และ QMR กำลังประชุมร่วมกับฝ่ายบัญชีเพื่อแก้ไขระเบียบปฏิบัติ QP-ACC-003 ปรับเป็น Paperless Approval 100%',
                'closed_at' => null,
                'files' => [],
                'timeline' => [
                    [
                        'step' => '1. รับแจ้งเรื่อง',
                        'title' => 'ยื่นข้อเสนอแนะปรับปรุงขั้นตอนการทำงาน',
                        'actor' => 'สุภา จันทร์ดี',
                        'role' => 'ผู้แจ้งข้อเสนอแนะ',
                        'timestamp' => '30/10/2026 11:20 น.',
                        'status' => 'Done',
                        'badge' => 'primary',
                        'comment' => 'เสนอแนะลดขั้นตอนพิมพ์เอกสารซ้ำซ้อนตามระเบียบ QP',
                    ],
                    [
                        'step' => '2. อยู่ระหว่างดำเนินการ',
                        'title' => 'ประชุมทบทวนขั้นตอนร่วมกับฝ่ายบัญชีและการเงิน',
                        'actor' => 'คุณสมศรี เจริญสุข (DCC Head)',
                        'role' => 'QMES Reviewer',
                        'timestamp' => '01/11/2026 10:15 น.',
                        'status' => 'In Progress',
                        'badge' => 'info',
                        'comment' => 'จัดทำร่าง DAR เพื่อขอยกเลิกขั้นตอน Hardcopy คาดว่าจะแล้วเสร็จภายในสัปดาห์นี้',
                    ],
                ],
            ],
            [
                'id' => '1793610001003',
                'ticket_no' => 'CMP-2026-0003',
                'subject' => 'เจ้าหน้าที่ห้องแล็บสอบเทียบให้บริการรวดเร็วและให้คำแนะนำดีมาก ขอเสนอแนะให้เพิ่มรอบการรับเครื่องมือช่วงบ่าย',
                'description' => 'ชื่นชมการให้บริการสอบเทียบเครื่องมือวัดที่รวดเร็วและตรงเวลา และขอเสนอแนะให้เปิดรับเครื่องมือสอบเทียบด่วนในช่วง 13.00-15.00 น. เพิ่มเติมเพื่อรองรับงานกะบ่าย',
                'location' => 'อาคาร Calibration Laboratory ชั้น 1',
                'category' => 'personnel',
                'category_name' => 'บุคลากร / การบริการ',
                'category_color' => 'info',
                'urgency' => 'normal',
                'is_anonymous' => false,
                'complainant_name' => 'วิชัย สุขสันต์',
                'complainant_emp_code' => '11204',
                'complainant_dept' => 'QC Production',
                'complainant_email' => 'wichai.s@kumwell.com',
                'complainant_phone' => '086-555-4321',
                'assigned_department' => 'QA/QC',
                'assigned_person' => 'หัวหน้าห้องปฏิบัติการสอบเทียบ (Lab Supervisor)',
                'status' => 'closed',
                'created_at' => '25/10/2026 14:00',
                'date_raw' => '2026-10-25 14:00:00',
                'updated_at' => '27/10/2026 16:00',
                'resolution_note' => 'ขอบคุณสำหรับข้อเสนอแนะ ทางแล็บได้ปรับตารางเปิดรับเครื่องมือกะบ่ายเวลา 13.30-15.00 น. เรียบร้อยแล้ว และแจ้งหัวหน้าแผนกรับทราบ',
                'closed_at' => '27/10/2026 16:00',
                'files' => [],
                'timeline' => [
                    [
                        'step' => '1. รับแจ้งเรื่อง',
                        'title' => 'ส่งข้อเสนอแนะการบริการห้องแล็บสอบเทียบ',
                        'actor' => 'วิชัย สุขสันต์',
                        'role' => 'ผู้แจ้งเรื่อง',
                        'timestamp' => '25/10/2026 14:00 น.',
                        'status' => 'Done',
                        'badge' => 'primary',
                        'comment' => 'ชมเชยการให้บริการและเสนอแนะเพิ่มรอบรับเครื่องมือ',
                    ],
                    [
                        'step' => '2. ดำเนินการและปิดเรื่อง',
                        'title' => 'ปรับปรุงตารางเวลาและแจ้งเวียนประกาศใช้งาน',
                        'actor' => 'Lab Supervisor',
                        'role' => 'ผู้รับผิดชอบ',
                        'timestamp' => '27/10/2026 16:00 น.',
                        'status' => 'Done',
                        'badge' => 'success',
                        'comment' => 'ประกาศเพิ่มรอบรับเครื่องมือวัดกะบ่าย และปิดเรื่องเรียบร้อย',
                    ],
                ],
            ],
            [
                'id' => '1793610001004',
                'ticket_no' => 'CMP-2026-0004',
                'subject' => 'พบข้อความคำทับศัพท์ภาษาอังกฤษในคู่มือ WI-QA-002 ไม่ตรงกับฉบับประกาศใช้ในหน้างาน',
                'description' => 'ในเอกสารควบคุมบนระบบ Intranet หน้า 4 มีการสะกดคำว่า Calibration Point ไม่ตรงกับป้ายบอกจุดตรวจที่ติดตั้งหน้างาน ขอให้ฝ่าย DCC ช่วยตรวจสอบความสอดคล้อง',
                'location' => 'สายการผลิต Ground Rod โรงงาน 1',
                'category' => 'dcc_document',
                'category_name' => 'เอกสาร / ระบบควบคุมเอกสาร DCC',
                'category_color' => 'success',
                'urgency' => 'normal',
                'is_anonymous' => true,
                'complainant_name' => 'ไม่เปิดเผยตัวตน (Anonymous)',
                'complainant_emp_code' => '-',
                'complainant_dept' => '-',
                'complainant_email' => 'anonymous-alert@kumwell.com',
                'complainant_phone' => '',
                'assigned_department' => 'DCC',
                'assigned_person' => 'เจ้าหน้าที่ควบคุมเอกสาร (DI / DCC)',
                'status' => 'pending',
                'created_at' => '02/11/2026 15:40',
                'date_raw' => '2026-11-02 15:40:00',
                'updated_at' => '02/11/2026 15:40',
                'resolution_note' => '',
                'closed_at' => null,
                'files' => [],
                'timeline' => [
                    [
                        'step' => '1. รับแจ้งเรื่อง',
                        'title' => 'ส่งเรื่องร้องเรียนแบบไม่เปิดเผยตัวตนเข้าสู่ระบบ',
                        'actor' => 'ไม่เปิดเผยตัวตน (Anonymous)',
                        'role' => 'ผู้แจ้ง (นิรนาม)',
                        'timestamp' => '02/11/2026 15:40 น.',
                        'status' => 'Done',
                        'badge' => 'primary',
                        'comment' => 'แจ้งข้อสังเกตความไม่สอดคล้องของคำศัพท์ใน WI-QA-002',
                    ],
                    [
                        'step' => '2. รอเจ้าหน้าที่รับเรื่อง',
                        'title' => 'รอเจ้าหน้าที่ DCC เข้าตรวจสอบเอกสารและมอบหมาย',
                        'actor' => 'ระบบ DCC Online',
                        'role' => 'ระบบอัตโนมัติ',
                        'timestamp' => '02/11/2026 15:40 น.',
                        'status' => 'In Progress',
                        'badge' => 'warning',
                        'comment' => 'รอการพิจารณารับเรื่องและตรวจสอบข้อมูลจากต้นฉบับ',
                    ],
                ],
            ],
        ];

        $dir = dirname($this->filePath);
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }

        file_put_contents($this->filePath, json_encode($initialData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        if (!file_exists($this->emailLogsPath)) {
            $initialEmailLogs = [
                [
                    'id' => 'mail_seed_01',
                    'event' => 'status_changed',
                    'ticket_no' => 'CMP-2026-0001',
                    'recipient_email' => 'kittipat.m@kumwell.com',
                    'recipient_name' => 'กิตติพัฒน์ มานุช',
                    'subject' => "[DCC Online] อัปเดตสถานะเรื่องร้องเรียน CMP-2026-0001 เป็น 'แก้ไขแล้ว'",
                    'body_preview' => 'เรียน กิตติพัฒน์ มานุช, ฝ่าย IT ได้ตรวจสอบและแก้ไขสิทธิ์ Network Share Folder ที่โรงงาน 2 เรียบร้อยแล้ว ขณะนี้สามารถเปิดไฟล์ได้ตามปกติ...',
                    'sent_at' => '29/10/2026 14:30:15',
                    'status' => 'Delivered (ส่งสำเร็จ)',
                ],
                [
                    'id' => 'mail_seed_02',
                    'event' => 'new_complaint',
                    'ticket_no' => 'CMP-2026-0004',
                    'recipient_email' => 'dcc-admin@kumwell.com (Admin Notification)',
                    'recipient_name' => 'เจ้าหน้าที่ DCC Online (HA)',
                    'subject' => '[DCC Online] มีเรื่องร้องเรียนใหม่เข้าสู่ระบบ CMP-2026-0004: พบข้อความคำทับศัพท์ภาษาอังกฤษในคู่มือ WI-QA-002',
                    'body_preview' => 'แจ้งเตือนเจ้าหน้าที่ DCC: ได้รับเรื่องร้องเรียนใหม่แบบไม่เปิดเผยตัวตน (Anonymous) หมวดหมู่ เอกสาร DCC Online โปรดเข้าตรวจสอบและมอบหมาย...',
                    'sent_at' => '02/11/2026 15:40:02',
                    'status' => 'Delivered (ส่งสำเร็จ)',
                ],
            ];
            file_put_contents($this->emailLogsPath, json_encode($initialEmailLogs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }
}
