<?php

namespace App\Modules\DAR\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class DarService
{
    protected string $filePath;
    protected string $notificationsPath;
    protected string $emailLogsPath;

    public function __construct()
    {
        $this->filePath = storage_path('app/dar_registration_records.json');
        $this->notificationsPath = storage_path('app/dar_notifications.json');
        $this->emailLogsPath = storage_path('app/dar_email_logs.json');
        $this->ensureDataInitialized();
    }

    /**
     * ดึงประเภทเอกสารตามมาตรฐาน SS-MS-01
     */
    public static function getDocTypesSSMS01(): array
    {
        return [
            'QF' => 'QF (Quality Form - แบบฟอร์มคุณภาพ)',
            'WI' => 'WI (Work Instruction - วิธีการปฏิบัติงาน)',
            'PR' => 'PR (Procedure - ระเบียบปฏิบัติงาน)',
            'PO' => 'PO (Policy - นโยบายและแนวปฏิบัติ)',
            'JD' => 'JD (Job Description - คำบรรยายลักษณะงาน)',
            'QM' => 'QM (Quality Manual - คู่มือระบบคุณภาพ)',
            'FM' => 'FM (Form - แบบฟอร์มทั่วไป)',
            'SD' => 'SD (Standard Document - เอกสารมาตรฐาน)',
        ];
    }

    protected static ?array $cachedDepts = null;

    /**
     * ดึงแผนกเป้าหมายสำหรับเลือกหน่วยงานรับผิดชอบ
     */
    public static function getDepartmentsSSMS04(): array
    {
        if (static::$cachedDepts !== null) {
            return static::$cachedDepts;
        }

        try {
            static::$cachedDepts = \Illuminate\Support\Facades\Cache::remember('dar_departments_ssms04', 3600, function () {
                if (\Illuminate\Support\Facades\Schema::hasTable('departments')) {
                    $dbDepts = \App\Models\Department::where('status', 'active')
                        ->orderBy('seq')
                        ->orderBy('is_main', 'desc')
                        ->orderBy('code')
                        ->get();

                    if ($dbDepts->isNotEmpty()) {
                        $result = [];
                        foreach ($dbDepts as $d) {
                            $label = $d->code . ' - ' . $d->name;
                            if (!empty($d->name_th)) {
                                $label .= ' (' . $d->name_th . ')';
                            }
                            $result[$d->code] = $label;
                        }
                        return $result;
                    }
                }
                return static::getDefaultDepartmentsSSMS04();
            });
            return static::$cachedDepts;
        } catch (\Throwable $e) {
            static::$cachedDepts = static::getDefaultDepartmentsSSMS04();
            return static::$cachedDepts;
        }
    }

    public static function getDefaultDepartmentsSSMS04(): array
    {
        return [
            'LPST' => 'LPST (Lightning Protection & Surge Technology)',
            'QA'   => 'QA / QC (Quality Assurance & Control)',
            'PROD' => 'Production (ฝ่ายการผลิตและประกอบ)',
            'ENG'  => 'Engineering (ฝ่ายวิศวกรรมและเทคนิค)',
            'HR'   => 'HR / HRD (ฝ่ายทรัพยากรบุคคลและพัฒนาองค์กร)',
            'IT'   => 'IT (เทคโนโลยีสารสนเทศและการสื่อสาร)',
            'PUR'  => 'Purchasing (ฝ่ายจัดซื้อและจัดหาต่างประเทศ)',
            'DCC'  => 'DCC / HA (ศูนย์ควบคุมเอกสารสารสนเทศ)',
            'SFT'  => 'Safety & Environment (ความปลอดภัยและสิ่งแวดล้อม)',
            'MKT'  => 'Sales & Marketing (ฝ่ายการตลาดและงานขาย)',
            'MNT'  => 'Maintenance (ฝ่ายซ่อมบำรุงและเครื่องจักร)',
        ];
    }

    /**
     * รายชื่อแผนกเป้าหมายสำหรับแจกจ่ายเอกสาร อ้างอิงตามมาตรฐาน SS-MS-04
     * จัดลำดับและแสดงเป็น Checkbox Grid ใน Modal แจกจ่ายเอกสาร (Distribute)
     */
    public static function getDepartmentsSSMS04Checklist(): array
    {
        return [
            'GM'   => 'GM (Graphite Mould - แผนกแม่พิมพ์กราไฟต์)',
            'GR'   => 'GR (Ground Rod - ฝ่ายแท่งกราวด์)',
            'LPS1' => 'LPS1 (LPS Production & Planning - ฝ่ายผลิตและวางแผน LPS)',
            'LPS2' => 'LPS2 (LPS Engineering & QA - ฝ่ายวิศวกรรมและประกันคุณภาพ LPS)',
            'ACC'  => 'ACC (Accounting & Finance - ฝ่ายบัญชีและการเงิน)',
            'ICT'  => 'ICT (Information & Communication Technology - ฝ่ายไอทีและการสื่อสาร)',
            'PS'   => 'PS (Product Strategy - ฝ่ายกลยุทธ์ผลิตภัณฑ์)',
            'LAB'  => 'LAB (Testing Laboratory - ฝ่ายห้องปฏิบัติการทดสอบ)',
            'QA'   => 'QA (Quality Assurance & Control - ฝ่ายประกันและควบคุมคุณภาพ)',
            'HR'   => 'HR (Human Resources / HA - ฝ่ายทรัพยากรมนุษย์)',
            'PUR'  => 'PUR (Purchasing - ฝ่ายจัดซื้อและคลังสินค้า)',
            'MN'   => 'MN (Plant & Maintenance - ฝ่ายซ่อมบำรุงและโรงงาน)',
            'SFT'  => 'SFT (Safety & Environment - ส่วนงานความปลอดภัยและสิ่งแวดล้อม)',
            'MKT'  => 'MKT (Sales & Marketing - ฝ่ายขายและการตลาด)',
            'DCC'  => 'DCC (Document Control Center - ศูนย์ควบคุมเอกสารข้อมูลสารสนเทศ)',
            'ES'   => 'ES (Engineering Solution - ฝ่ายวิศวกรรมโซลูชัน)',
            'SS'   => 'SS (System Solution - ฝ่ายระบบโซลูชัน)',
            'QMES' => 'QMES (Quality Management Systems - สายงานบริหารระบบคุณภาพ)',
        ];
    }

    /**
     * การขอดำเนินการ (Action Types)
     */
    public static function getActionTypes(): array
    {
        return [
            'ขอจัดทำเอกสารใหม่' => 'ขอจัดทำเอกสารใหม่ (New Document)',
            'ขอปรับปรุงเอกสาร'   => 'ขอปรับปรุงเอกสาร (Revise Document)',
            'ขอยกเลิกเอกสาร'     => 'ขอยกเลิกเอกสาร (Cancel / Obsolete)',
        ];
    }

    /**
     * ออกหมายเลข DAR No. อัตโนมัติในรูปแบบ YY/NNNN เช่น 26/0001
     */
    public function generateNextDarNo(): string
    {
        $yearPrefix = date('y');
        $records = $this->getAllRecords();
        $maxSeq = 0;

        foreach ($records as $r) {
            $no = $r['dar_no'] ?? '';
            if (preg_match('/(\d{2})\/(\d{3,4})/', $no, $matches)) {
                if ($matches[1] == $yearPrefix) {
                    $seq = (int) $matches[2];
                    if ($seq > $maxSeq) {
                        $maxSeq = $seq;
                    }
                }
            }
        }

        $nextSeq = $maxSeq + 1;
        return sprintf('%s/%04d', $yearPrefix, $nextSeq);
    }

    /**
     * ดึงข้อมูลคำขอทั้งหมด (เชื่อมต่อกับ MySQL Database: dar_requests table โดยตรง)
     */
    public function getAllRecords(): array
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('dar_requests')) {
                $dbRecords = \Illuminate\Support\Facades\DB::table('dar_requests')->orderBy('id', 'desc')->get();
                return $dbRecords->map(function ($r) {
                    $arr = (array)$r;
                    if (!empty($arr['target_departments']) && is_string($arr['target_departments'])) {
                        $arr['target_departments'] = json_decode($arr['target_departments'], true) ?: [];
                    }
                    if (!empty($arr['workflow_history']) && is_string($arr['workflow_history'])) {
                        $arr['workflow_history'] = json_decode($arr['workflow_history'], true) ?: [];
                    }
                    return $arr;
                })->toArray();
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('getAllRecords DB connection error: ' . $e->getMessage());
        }

        if (!file_exists($this->filePath)) {
            return [];
        }
        $data = json_decode(file_get_contents($this->filePath), true);
        return is_array($data) ? $data : [];
    }

    /**
     * ดึงข้อมูลคำขอของผู้ใช้งานปัจจุบัน (User Tracking)
     */
    public function getMyRequests(?string $empCode = null, ?string $userName = null): array
    {
        $all = $this->getAllRecords();
        if (!$empCode && !$userName && Auth::check()) {
            $empCode = Auth::user()->emp_code ?? null;
            $userName = Auth::user()->name ?? null;
        }

        if (!empty($empCode) || !empty($userName)) {
            $myRecords = array_filter($all, function ($r) use ($empCode, $userName) {
                $rCode = $r['requester_emp_code'] ?? '';
                $rName = $r['requester_name'] ?? '';
                if (!empty($empCode) && $rCode === $empCode) {
                    return true;
                }
                if (!empty($userName) && (mb_stripos($rName, $userName) !== false || mb_stripos($userName, $rName) !== false)) {
                    return true;
                }
                return false;
            });
            return array_values($myRecords);
        }

        return $all;
    }

    /**
     * ดึงคำขอที่อยู่ระหว่างดำเนินการ
     */
    public function getPendingRequests(): array
    {
        $all = $this->getAllRecords();
        return array_values(array_filter($all, function ($r) {
            return ($r['status_type'] ?? '') !== 'completed' && ($r['status_type'] ?? '') !== 'cancelled';
        }));
    }

    /**
     * คำนวณสรุปยอดสถิติ 3 การ์ดด้านบน
     */
    public function getStats(?array $records = null): array
    {
        $all = $records !== null ? $records : $this->getAllRecords();
        $newCount = 0;
        $procCount = 0;
        $compCount = 0;

        foreach ($all as $r) {
            $step = $r['current_step'] ?? '';
            $statusType = $r['status_type'] ?? '';

            if ($statusType === 'completed') {
                $compCount++;
            } elseif (str_contains($step, 'Step 1') || $statusType === 'new') {
                $newCount++;
            } else {
                $procCount++;
            }
        }

        return [
            'new' => $newCount,
            'process' => $procCount,
            'completed' => $compCount,
        ];
    }

    /**
     * สร้างและบันทึกคำขอขึ้นทะเบียนใหม่
     */
    public function saveRegistration(array $data, ?UploadedFile $file = null): array
    {
        $records = $this->getAllRecords();
        $darNo = !empty($data['dar_no']) ? trim($data['dar_no']) : $this->generateNextDarNo();

        $fileName = 'document_attachment.pdf';
        $fileSize = '1.8 MB';
        $savedPath = null;
        if ($file && $file->isValid()) {
            $allowedExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt', 'png', 'jpg', 'jpeg'];
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, $allowedExts, true)) {
                throw new \InvalidArgumentException("ประเภทไฟล์ '{$extension}' ไม่ได้รับอนุญาตให้อัปโหลดเพื่อความปลอดภัยของระบบ");
            }

            $fileName = $file->getClientOriginalName();
            $bytes = $file->getSize();
            $fileSize = $bytes < 1048576 ? round($bytes / 1024, 1) . ' KB' : round($bytes / 1048576, 2) . ' MB';
            $baseName = pathinfo($fileName, PATHINFO_FILENAME);
            $cleanBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $baseName);
            $safeName = time() . '_' . uniqid() . '_' . $cleanBase . '.' . $extension;
            $uploadDir = public_path('uploads/dar_files');
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }
            $file->storeAs('public/dar_files', $safeName);
            @copy($file->getRealPath(), $uploadDir . '/' . $safeName);
            $savedPath = 'uploads/dar_files/' . $safeName;
        }

        $requesterName = Auth::check() ? Auth::user()->name : ($data['owner'] ?? $data['requester_name'] ?? 'กิตติพัฒน์ มานุช');
        $requesterEmpCode = Auth::check() ? (Auth::user()->emp_code ?? '11668') : '11668';

        $nowFormatted = date('d/m/Y H:i');
        $newRecord = [
            'id' => (string) (time() . rand(100, 999)),
            'dar_no' => $darNo,
            'doc_type' => $data['doc_type'] ?? 'QF',
            'doc_type_full' => $data['doc_type'] ?? 'QF (Quality Form)',
            'department' => $data['department'] ?? 'LPST',
            'plant' => $data['plant'] ?? 'All Factories (ทุกโรงงาน)',
            'doc_code' => $data['doc_code'] ?? 'QF-NEW',
            'doc_name' => $data['doc_name'] ?? 'เอกสารร่างใหม่',
            'rev_no' => isset($data['rev_no']) && $data['rev_no'] !== '' ? $data['rev_no'] : '00',
            'action_type' => $data['action_type'] ?? 'ขอขึ้นทะเบียนเอกสารใหม่',
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'file_url' => $savedPath ? asset($savedPath) : null,
            'remark' => $data['remark'] ?? 'ยื่นคำขอขึ้นทะเบียนเอกสารใหม่เข้าสู่ระบบ QMES',
            'change_description' => $data['change_description'] ?? '',
            'target_effective_date' => $data['target_effective_date'] ?? date('Y-m-d', strtotime('+7 days')),
            'requester_name' => $requesterName,
            'requester_emp_code' => $requesterEmpCode,
            'created_at' => $nowFormatted,
            'date_raw' => date('Y-m-d H:i:s'),
            'current_step' => 'Step 1: เจ้าหน้าที่ DI',
            'step_number' => 1,
            'status' => 'รอเจ้าหน้าที่ DI ตรวจสอบ (Step 1)',
            'status_label' => 'DAR NEW (STEP 1)',
            'status_type' => 'new',
            'status_badge' => 'warning',
            'target_departments' => [],
            'distribution_checkpoint_passed' => false,
            'workflow_history' => [
                [
                    'step' => 'START',
                    'title' => 'ผู้ใช้งานขึ้นทะเบียน',
                    'actor' => "{$requesterName} (Originator)",
                    'action' => 'ยื่นคำขอขึ้นทะเบียนและส่งเอกสารร่าง',
                    'timestamp' => $nowFormatted . ' น.',
                    'badge' => 'primary',
                    'status' => 'Done',
                    'comment' => 'กรอกข้อมูลและแนบไฟล์ร่างเอกสารเรียบร้อยแล้ว'
                ],
                [
                    'step' => 'STEP 1',
                    'title' => 'เจ้าหน้าที่ DI',
                    'actor' => 'เจ้าหน้าที่ DI (Document Information)',
                    'action' => 'รอตรวจสอบความถูกต้องและระบุการแจกจ่าย (Checkpoint)',
                    'timestamp' => 'กำลังดำเนินการ',
                    'badge' => 'warning',
                    'status' => 'In Progress',
                    'comment' => 'รอเจ้าหน้าที่ DI ตรวจสอบและระบุหน่วยงานแจกจ่ายตามมาตรฐาน SS-MS-04'
                ]
            ]
        ];

        array_unshift($records, $newRecord);
        file_put_contents($this->filePath, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->syncDarRecordToDb($newRecord);

        $this->addNotification([
            'id' => uniqid(),
            'dar_no' => $darNo,
            'title' => 'มีคำขอขึ้นทะเบียนเอกสารใหม่!',
            'message' => "คำขอ {$darNo} ({$newRecord['doc_name']}) จาก {$requesterName} รอเจ้าหน้าที่ DI ตรวจสอบ (Step 1)",
            'link' => url('/dar/pending'),
            'type' => 'dar_new',
            'timestamp' => date('d/m/Y H:i'),
            'time_ago' => 'เมื่อสักครู่',
            'is_read' => false
        ]);

        return $newRecord;
    }

    /**
     * บันทึกการแจกจ่ายเอกสารโดยเจ้าหน้าที่ DI (Rule 1 Checkpoint: เป็นการแจ้งเตือนผ่านเมล)
     * อ้างอิงรายชื่อแผนกตามมาตรฐาน SS-MS-04
     */
    public function saveDistribution($id, array $targetDepartments, ?string $notes = null, ?string $additionalEmails = null, bool $notifyEmail = true): ?array
    {
        $records = $this->getAllRecords();
        $updated = null;
        $now = date('d/m/Y H:i');

        foreach ($records as &$r) {
            if ($r['id'] == $id || ($r['dar_no'] ?? '') == $id) {
                $targetDeptsClean = array_values(array_unique(array_filter($targetDepartments)));
                $r['target_departments'] = $targetDeptsClean;
                $r['distribution_notes'] = $notes ?? '';
                $r['additional_emails'] = $additionalEmails ?? '';
                $r['notify_email'] = $notifyEmail;
                $r['distribution_checkpoint_passed'] = !empty($targetDeptsClean);
                $r['distribution_set_by'] = Auth::check() ? Auth::user()->name : 'เจ้าหน้าที่ DI (Document Information)';
                $r['distribution_set_at'] = $now;

                $deptListStr = implode(', ', $targetDeptsClean);

                // Add Checkpoint record to workflow history
                $r['workflow_history'][] = [
                    'step' => 'DISTRIBUTE',
                    'title' => 'ระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล)',
                    'actor' => $r['distribution_set_by'],
                    'action' => 'ระบุการแจกจ่ายแจ้งเตือนผ่านเมลไปยังหน่วยงาน: ' . $deptListStr . (!empty($additionalEmails) ? " (อีเมลเพิ่มเติม: {$additionalEmails})" : ""),
                    'timestamp' => $now . ' น.',
                    'badge' => 'info',
                    'status' => 'Checkpoint Passed',
                    'comment' => $notes ?: 'ระบุการแจกจ่ายตามมาตรฐาน SS-MS-04 เรียบร้อยแล้ว (ระบบจะส่งอีเมลแจ้งเตือนเมื่อ CEO อนุมัติ)'
                ];

                $updated = $r;
                break;
            }
        }

        if ($updated) {
            file_put_contents($this->filePath, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->syncDarRecordToDb($updated);
        }

        return $updated;
    }

    /**
     * อัปเดตสถานะและขั้นตอนตามเงื่อนไข Workflow 3 ขั้นตอน:
     * Rule 1: Step 1 (DI) ตรวจสอบและระบุการแจกจ่าย (Checkpoint) ก่อนส่ง Step 2
     * Rule 2: Step 2 (QMR) ตรวจสอบก่อนส่ง Step 3 หรือยกเลิกได้
     * Rule 3: Step 3 (CEO) อนุมัติเอกสาร และส่งอีเมลแจ้งเตือนไปยังหน่วยงานเป้าหมาย
     */
    public function updateStatus($id, string $action, string $comment = ''): ?array
    {
        $records = $this->getAllRecords();
        $updatedRecord = null;
        $now = date('d/m/Y H:i');

        foreach ($records as &$r) {
            if ($r['id'] == $id || ($r['dar_no'] ?? '') == $id) {

                if ($action === 'approve') {
                    // STEP 1 -> STEP 2
                    if ($r['step_number'] == 1 || str_contains($r['current_step'] ?? '', 'Step 1')) {
                        // Enforce Rule 1 Checkpoint: DI must specify target distribution departments before advancing!
                        if (empty($r['distribution_checkpoint_passed']) || empty($r['target_departments'])) {
                            return [
                                'error' => 'checkpoint_required',
                                'message' => "เจ้าหน้าที่ DI ต้องกำหนดการแจกจ่ายเอกสาร (เลือกแผนกเป้าหมายตามมาตรฐาน SS-MS-04) ให้เป็น Checkpoint ก่อนกดอนุมัติส่งข้อมูลไปยัง STEP 2",
                                'dar_no' => $r['dar_no'],
                                'record' => $r
                            ];
                        }

                        $r['current_step'] = 'Step 2: เจ้าหน้าที่ QMR';
                        $r['step_number'] = 2;
                        $r['status'] = 'รอเจ้าหน้าที่ QMR ตรวจสอบ (Step 2)';
                        $r['status_label'] = 'DAR PROCESS (QMR)';
                        $r['status_type'] = 'process';
                        $r['status_badge'] = 'info';

                        $r['workflow_history'][] = [
                            'step' => 'STEP 1',
                            'title' => 'เจ้าหน้าที่ DI อนุมัติผ่าน Checkpoint',
                            'actor' => Auth::check() ? Auth::user()->name : 'เจ้าหน้าที่ DI',
                            'action' => 'ตรวจสอบความถูกต้องและอนุมัติส่งต่อไปยัง STEP 2 (QMR)',
                            'timestamp' => $now . ' น.',
                            'badge' => 'success',
                            'status' => 'Done',
                            'comment' => $comment ?: 'ตรวจสอบความถูกต้องของเอกสารและการแจกจ่ายเรียบร้อยแล้ว'
                        ];

                    // STEP 2 -> STEP 3
                    } elseif ($r['step_number'] == 2 || str_contains($r['current_step'] ?? '', 'Step 2')) {
                        $r['current_step'] = 'Step 3: CEO';
                        $r['step_number'] = 3;
                        $r['status'] = 'รอ CEO อนุมัติเอกสาร (Step 3)';
                        $r['status_label'] = 'DAR PROCESS (CEO)';
                        $r['status_type'] = 'process';
                        $r['status_badge'] = 'primary';

                        $r['workflow_history'][] = [
                            'step' => 'STEP 2',
                            'title' => 'เจ้าหน้าที่ QMR ตรวจสอบเรียบร้อย',
                            'actor' => Auth::check() ? Auth::user()->name : 'คุณวิชัย สุขเสถียร (QMR)',
                            'action' => 'ตรวจสอบความสอดคล้องตามระบบบริหารคุณภาพและส่งต่อไปยัง STEP 3 (CEO)',
                            'timestamp' => $now . ' น.',
                            'badge' => 'success',
                            'status' => 'Done',
                            'comment' => $comment ?: 'ตรวจสอบความถูกต้องเรียบร้อยแล้ว ส่งต่อให้ CEO พิจารณาอนุมัติ'
                        ];

                    // STEP 3 -> FINISH (CEO Approve -> Trigger Email Notification!)
                    } elseif ($r['step_number'] == 3 || str_contains($r['current_step'] ?? '', 'Step 3')) {
                        $r['current_step'] = 'Finish: ขึ้นทะเบียนเสร็จสิ้น';
                        $r['step_number'] = 4;
                        $r['status'] = 'ขึ้นทะเบียนเสร็จสิ้น (ประกาศบังคับใช้)';
                        $r['status_label'] = 'DAR COMPLETED';
                        $r['status_type'] = 'completed';
                        $r['status_badge'] = 'success';
                        $r['email_notified_at'] = $now;

                        // Trigger Email Notification to target departments defined by DI
                        $emailLog = $this->sendDistributionEmails($r);

                        // Auto-sync เข้าสู่ระบบแจกจ่ายเอกสารทันทีเมื่อ CEO อนุมัติ (Event-driven Sync)
                        try {
                            app(\App\Modules\Distribution\Services\DistributionService::class)->syncDarRecord($r);
                        } catch (\Throwable $e) {
                            \Illuminate\Support\Facades\Log::warning('Auto sync DAR to distribution failed: ' . $e->getMessage());
                        }

                        $deptListStr = !empty($r['target_departments']) ? implode(', ', $r['target_departments']) : 'ทุกหน่วยงาน';
                        $r['workflow_history'][] = [
                            'step' => 'STEP 3',
                            'title' => 'CEO อนุมัติเอกสาร',
                            'actor' => Auth::check() ? Auth::user()->name : 'คุณธวัชชัย วรวงศ์ (CEO)',
                            'action' => 'อนุมัติประกาศใช้เอกสารอย่างเป็นทางการ',
                            'timestamp' => $now . ' น.',
                            'badge' => 'success',
                            'status' => 'Done',
                            'comment' => $comment ?: 'อนุมัติให้ประกาศใช้เอกสารในระบบ Intranet'
                        ];
                        $r['workflow_history'][] = [
                            'step' => 'FINISH',
                            'title' => 'ขึ้นทะเบียนเสร็จสิ้น & แจ้งเตือนผ่านอีเมล',
                            'actor' => 'ระบบ Intranet QMES (Automated)',
                            'action' => "ส่งอีเมลแจ้งเตือนประกาศใช้เอกสารถึงหน่วยงานเป้าหมาย ({$deptListStr}) เรียบร้อยแล้ว",
                            'timestamp' => $now . ' น.',
                            'badge' => 'success',
                            'status' => 'Done',
                            'comment' => 'เอกสารมีผลบังคับใช้และบรรจุใน Document Master List เรียบร้อยแล้ว'
                        ];

                        // Trigger Revision Control: ปรับสถานะ Rev เก่าเป็น Obsolete / Superseded อัตโนมัติ & บันทึกฉบับใหม่
                        try {
                            $docService = app(\App\Modules\Document\Services\DocumentService::class);
                            $revResult = $docService->handleDarApproval($r);
                            \Illuminate\Support\Facades\Log::info("Revision Control applied for DAR {$r['dar_no']}: ", $revResult);
                        } catch (\Throwable $e) {
                            \Illuminate\Support\Facades\Log::error("Error applying revision control for DAR {$r['dar_no']}: " . $e->getMessage());
                        }
                    }

                } elseif ($action === 'cancel' || $action === 'reject') {
                    $r['status'] = 'ยกเลิกคำขอ (Cancelled)';
                    $r['status_label'] = 'ยกเลิกแล้ว';
                    $r['status_type'] = 'cancelled';
                    $r['status_badge'] = 'danger';

                    $currentStepName = $r['current_step'] ?? 'Workflow';
                    $r['workflow_history'][] = [
                        'step' => 'CANCEL',
                        'title' => "ยกเลิกคำขอที่ {$currentStepName}",
                        'actor' => Auth::check() ? Auth::user()->name : 'ผู้อนุมัติ/เจ้าหน้าที่',
                        'action' => 'ยกเลิกคำขอ: ' . ($comment ?: 'ขอยกเลิกคำขอขึ้นทะเบียนเอกสารนี้'),
                        'timestamp' => $now . ' น.',
                        'badge' => 'danger',
                        'status' => 'Cancelled',
                        'comment' => $comment ?: 'ยกเลิกคำขอเรียบร้อยแล้ว'
                    ];

                } elseif ($action === 'return') {
                    $r['status'] = 'ส่งกลับแก้ไข (Return to Originator)';
                    $r['status_label'] = 'ส่งกลับแก้ไข';
                    $r['status_type'] = 'returned';
                    $r['status_badge'] = 'warning';

                    $r['workflow_history'][] = [
                        'step' => 'RETURN',
                        'title' => 'ส่งกลับให้ผู้ยื่นแก้ไข',
                        'actor' => Auth::check() ? Auth::user()->name : 'เจ้าหน้าที่/ผู้อนุมัติ',
                        'action' => 'ส่งกลับแก้ไข: ' . ($comment ?: 'กรุณาตรวจสอบและแนบเอกสารเพิ่มเติม'),
                        'timestamp' => $now . ' น.',
                        'badge' => 'warning',
                        'status' => 'Returned',
                        'comment' => $comment ?: 'ส่งกลับให้ผู้ยื่นแก้ไข'
                    ];
                }

                $updatedRecord = $r;
                break;
            }
        }

        if ($updatedRecord && (!isset($updatedRecord['error']))) {
            file_put_contents($this->filePath, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->syncDarRecordToDb($updatedRecord);
        }

        return $updatedRecord;
    }

    /**
     * ส่งอีเมลแจ้งเตือนไปยังหน่วยงานเป้าหมายที่ DI กำหนดไว้เมื่อ CEO อนุมัติใน Step 3
     */
    public function sendDistributionEmails(array $r): array
    {
        $targetDepts = $r['target_departments'] ?? [];
        if (empty($targetDepts)) {
            $targetDepts = ['ALL'];
        }

        $docCode = $r['doc_code'] ?? 'DOC-NEW';
        $docName = $r['doc_name'] ?? 'เอกสารควบคุมคุณภาพ';
        $revNo = $r['rev_no'] ?? '00';
        $darNo = $r['dar_no'] ?? '-';
        $effDate = $r['target_effective_date'] ?? date('d/m/Y');
        $deptListStr = implode(', ', $targetDepts);
        $notes = $r['distribution_notes'] ?? 'เอกสารนี้ผ่านการพิจารณาตรวจสอบและได้รับอนุมัติจาก CEO เรียบร้อยแล้ว';

        $subject = "[QMES แจ้งเตือนการประกาศใช้เอกสารใหม่] {$docCode} : {$docName} (Rev. {$revNo})";

        $recipients = [];
        foreach ($targetDepts as $deptCode) {
            $recipients[] = strtolower(trim($deptCode)) . '@kumwell.com';
        }
        if (!empty($r['additional_emails'])) {
            $extraEmails = array_map('trim', explode(',', $r['additional_emails']));
            foreach ($extraEmails as $extra) {
                if (filter_var($extra, FILTER_VALIDATE_EMAIL)) {
                    $recipients[] = strtolower($extra);
                }
            }
        }
        if (!empty($r['requester_emp_code'])) {
            $recipients[] = 'originator@kumwell.com';
        }
        $recipients = array_values(array_unique($recipients));

        $sendSuccess = true;
        try {
            if (view()->exists('emails.document-distribution')) {
                $emailHtml = view('emails.document-distribution', [
                    'r' => $r,
                    'docCode' => $docCode,
                    'docName' => $docName,
                    'revNo' => $revNo,
                    'darNo' => $darNo,
                    'effDate' => $effDate,
                    'targetDepts' => $targetDepts,
                    'deptListStr' => $deptListStr,
                    'notes' => $notes,
                ])->render();
            } else {
                $emailHtml = "<p>แจ้งเตือนการประกาศใช้เอกสารใหม่: <strong>{$docCode} : {$docName} (Rev. {$revNo})</strong> ให้แผนก: <strong>{$deptListStr}</strong> รับทราบ</p>";
            }

            $currentAuth = Auth::user();
            $senderEmail = $currentAuth ? ($currentAuth->email ?? null) : null;
            $senderEmpCode = $currentAuth ? ($currentAuth->emp_code ?? (string) Auth::id()) : null;

            // ส่งอีเมลผ่าน Microsoft 365 ด้วยบัญชีส่วนตัวของผู้ส่ง (ไม่มีบัญชีกลาง)
            $sendResult = \App\Services\Microsoft365MailService::send($recipients, $subject, $emailHtml, $senderEmail, $senderEmpCode);
            $sendSuccess = $sendResult['success'];
        } catch (\Throwable $e) {
            Log::warning("DAR Distribution email warning: " . $e->getMessage());
            $sendSuccess = false;
        }

        // Record email delivery log
        $emailLogs = $this->getEmailLogs();
        $logEntry = [
            'id' => uniqid('email_'),
            'dar_no' => $darNo,
            'doc_code' => $docCode,
            'doc_name' => $docName,
            'rev_no' => $revNo,
            'subject' => $subject,
            'target_departments' => $targetDepts,
            'recipients' => $recipients,
            'sent_at' => date('d/m/Y H:i:s'),
            'status' => $sendSuccess ? 'sent' : 'logged',
            'notes' => $notes,
        ];
        array_unshift($emailLogs, $logEntry);
        $emailLogs = array_slice($emailLogs, 0, 50);
        file_put_contents($this->emailLogsPath, json_encode($emailLogs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Add in-app notification
        $this->addNotification([
            'id' => uniqid(),
            'dar_no' => $darNo,
            'title' => "ประกาศใช้เอกสารใหม่: {$docCode}",
            'message' => "เอกสาร {$docCode} : {$docName} ได้รับการอนุมัติจาก CEO และระบบได้ส่งอีเมลแจ้งเตือนไปยังแผนก: {$deptListStr} เรียบร้อยแล้ว",
            'link' => url('/dar/pending'),
            'type' => 'dar_distributed',
            'timestamp' => date('d/m/Y H:i'),
            'time_ago' => 'เมื่อสักครู่',
            'is_read' => false
        ]);

        return $logEntry;
    }

    /**
     * ดึงประวัติการส่งอีเมลแจ้งเตือน
     */
    public function getEmailLogs(): array
    {
        if (!file_exists($this->emailLogsPath)) {
            return [];
        }
        $data = json_decode(file_get_contents($this->emailLogsPath), true);
        return is_array($data) ? $data : [];
    }

    /**
     * ดึงรายการแจ้งเตือนทั้งหมด
     */
    public function getNotifications(): array
    {
        if (!file_exists($this->notificationsPath)) {
            return [];
        }
        $data = json_decode(file_get_contents($this->notificationsPath), true);
        return is_array($data) ? $data : [];
    }

    /**
     * ดึงจำนวนการแจ้งเตือนที่ยังไม่ได้อ่าน
     */
    public function getUnreadNotificationCount(): int
    {
        $notifs = $this->getNotifications();
        $unread = array_filter($notifs, fn($n) => empty($n['is_read']));
        return count($unread);
    }

    /**
     * เพิ่มการแจ้งเตือนใหม่
     */
    public function addNotification(array $notif): void
    {
        $notifs = $this->getNotifications();
        array_unshift($notifs, $notif);
        $notifs = array_slice($notifs, 0, 30);
        file_put_contents($this->notificationsPath, json_encode($notifs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * ทำเครื่องหมายว่าอ่านการแจ้งเตือนแล้ว
     */
    public function markNotificationsAsRead(): void
    {
        $notifs = $this->getNotifications();
        foreach ($notifs as &$n) {
            $n['is_read'] = true;
        }
        file_put_contents($this->notificationsPath, json_encode($notifs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * ลบคำขอ DAR ออกจากฐานข้อมูลโดยตรง
     */
    public function deleteRequest($id): bool
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('dar_requests')) {
            $deleted = \Illuminate\Support\Facades\DB::table('dar_requests')
                ->where('id', $id)
                ->orWhere('dar_no', $id)
                ->delete();

            if (file_exists($this->filePath)) {
                $records = json_decode(file_get_contents($this->filePath), true) ?: [];
                $records = array_values(array_filter($records, fn($r) => ($r['id'] ?? '') != $id && ($r['dar_no'] ?? '') != $id));
                file_put_contents($this->filePath, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }

            return $deleted > 0;
        }
        return false;
    }

    /**
     * แก้ไข/อัปเดตข้อมูลคำขอ DAR ลงฐานข้อมูลโดยตรง
     */
    public function updateRequest($id, array $data): ?array
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('dar_requests')) {
            return null;
        }

        $record = \Illuminate\Support\Facades\DB::table('dar_requests')
            ->where('id', $id)
            ->orWhere('dar_no', $id)
            ->first();

        if (!$record) {
            return null;
        }

        $updateFields = [];
        $allowed = [
            'doc_code', 'doc_name', 'department', 'doc_type', 'doc_type_full',
            'rev_no', 'action_type', 'remark', 'target_departments', 'current_step',
            'step_number', 'status', 'status_label', 'status_type', 'status_badge'
        ];

        foreach ($allowed as $f) {
            if (array_key_exists($f, $data)) {
                if ($f === 'target_departments' && is_array($data[$f])) {
                    $updateFields[$f] = json_encode($data[$f], JSON_UNESCAPED_UNICODE);
                } else {
                    $updateFields[$f] = $data[$f];
                }
            }
        }
        $updateFields['updated_at'] = now();

        \Illuminate\Support\Facades\DB::table('dar_requests')
            ->where('id', $record->id)
            ->update($updateFields);

        $fresh = (array)\Illuminate\Support\Facades\DB::table('dar_requests')->where('id', $record->id)->first();
        if (!empty($fresh['target_departments']) && is_string($fresh['target_departments'])) {
            $fresh['target_departments'] = json_decode($fresh['target_departments'], true) ?: [];
        }
        if (!empty($fresh['workflow_history']) && is_string($fresh['workflow_history'])) {
            $fresh['workflow_history'] = json_decode($fresh['workflow_history'], true) ?: [];
        }

        return $fresh;
    }

    /**
     * อัปเดต/บันทึกข้อมูลคำขอ DAR ลงฐานข้อมูล MySQL โดยตรง
     */
    public function syncDarRecordToDb(array $r): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('dar_requests')) {
            return;
        }

        try {
            $targetDepts = isset($r['target_departments'])
                ? (is_array($r['target_departments']) ? json_encode($r['target_departments'], JSON_UNESCAPED_UNICODE) : $r['target_departments'])
                : null;
            $workflowHistory = isset($r['workflow_history'])
                ? (is_array($r['workflow_history']) ? json_encode($r['workflow_history'], JSON_UNESCAPED_UNICODE) : $r['workflow_history'])
                : null;

            $updateData = [
                'date_raw' => $r['date_raw'] ?? date('Y-m-d H:i:s'),
                'doc_code' => $r['doc_code'] ?? 'DOC-001',
                'doc_name' => $r['doc_name'] ?? 'เอกสารขึ้นทะเบียน',
                'department' => $r['department'] ?? 'DCC',
                'doc_type' => $r['doc_type'] ?? 'PR',
                'doc_type_full' => $r['doc_type_full'] ?? 'Procedure',
                'rev_no' => $r['rev_no'] ?? '00',
                'action_type' => $r['action_type'] ?? 'new',
                'file_name' => $r['file_name'] ?? null,
                'file_size' => $r['file_size'] ?? null,
                'remark' => $r['remark'] ?? null,
                'requester_name' => $r['requester_name'] ?? 'พนักงาน',
                'requester_emp_code' => $r['requester_emp_code'] ?? '11668',
                'current_step' => $r['current_step'] ?? 'Step 1: เจ้าหน้าที่ DI',
                'step_number' => $r['step_number'] ?? 1,
                'status' => $r['status'] ?? 'pending_di',
                'status_label' => $r['status_label'] ?? 'รอตรวจสอบ',
                'status_type' => $r['status_type'] ?? 'pending',
                'status_badge' => $r['status_badge'] ?? 'warning',
                'target_departments' => $targetDepts,
                'distribution_checkpoint_passed' => !empty($r['distribution_checkpoint_passed']) ? 1 : 0,
                'workflow_history' => $workflowHistory,
                'distribution_notes' => $r['distribution_notes'] ?? null,
                'additional_emails' => $r['additional_emails'] ?? null,
                'notify_email' => !empty($r['notify_email']) ? 1 : 0,
                'distribution_set_by' => $r['distribution_set_by'] ?? null,
                'distribution_set_at' => $r['distribution_set_at'] ?? null,
                'updated_at' => now(),
            ];

            $exists = \Illuminate\Support\Facades\DB::table('dar_requests')
                ->where('dar_no', $r['dar_no'])
                ->orWhere('id', $r['id'] ?? 0)
                ->first();

            if ($exists) {
                \Illuminate\Support\Facades\DB::table('dar_requests')
                    ->where('id', $exists->id)
                    ->update($updateData);
            } else {
                $updateData['dar_no'] = $r['dar_no'];
                $updateData['created_at'] = now();
                \Illuminate\Support\Facades\DB::table('dar_requests')->insert($updateData);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Error syncing DAR to database: ' . $e->getMessage());
        }
    }

    /**
     * ตรวจสอบความพร้อมของข้อมูล (ไม่สร้าง Mock Data ใดๆ อีกต่อไป)
     */
    protected function ensureDataInitialized(): void
    {
        // ใช้งานข้อมูลจริงจากฐานข้อมูล MySQL โดยตรง ไม่มีการสร้างข้อมูล Mockup
    }
}
