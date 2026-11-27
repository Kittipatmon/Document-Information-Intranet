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
        // Load JSON records for supplementary fields (like file_url, uploaded file paths, etc.)
        $jsonMap = [];
        if (file_exists($this->filePath)) {
            $jsonRaw = json_decode(file_get_contents($this->filePath), true);
            if (is_array($jsonRaw)) {
                foreach ($jsonRaw as $jr) {
                    if (!empty($jr['dar_no'])) {
                        $jsonMap[$jr['dar_no']] = $jr;
                        $jsonMap[str_replace('/', '-', $jr['dar_no'])] = $jr;
                    }
                    if (!empty($jr['id'])) {
                        $jsonMap[(string)$jr['id']] = $jr;
                    }
                    if (!empty($jr['doc_code'])) {
                        $jsonMap[$jr['doc_code']] = $jr;
                    }
                }
            }
        }

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('dar_requests')) {
                $dbRecords = \Illuminate\Support\Facades\DB::table('dar_requests')->orderBy('id', 'desc')->get();
                return $dbRecords->map(function ($r) use ($jsonMap) {
                    $arr = (array)$r;
                    $key = $arr['dar_no'] ?? ($arr['id'] ?? '');
                    $jMatch = $jsonMap[$key] ?? ($jsonMap[(string)($arr['id'] ?? '')] ?? ($jsonMap[$arr['doc_code'] ?? ''] ?? null));

                    if ($jMatch) {
                        if (empty($arr['file_url']) && !empty($jMatch['file_url'])) {
                            $fUrl = $jMatch['file_url'];
                            // Normalize stored URLs with hardcoded localhost/127.0.0.1 to current asset base URL
                            if (preg_match('#/(uploads/dar_files/[^/\s]+)$#', $fUrl, $mUrl)) {
                                $arr['file_url'] = asset($mUrl[1]);
                            } else {
                                $arr['file_url'] = $fUrl;
                            }
                        }
                        if (empty($arr['plant']) && !empty($jMatch['plant'])) {
                            $arr['plant'] = $jMatch['plant'];
                        }
                        if (empty($arr['target_effective_date']) && !empty($jMatch['target_effective_date'])) {
                            $arr['target_effective_date'] = $jMatch['target_effective_date'];
                        }
                        if (empty($arr['file_name']) && !empty($jMatch['file_name'])) {
                            $arr['file_name'] = $jMatch['file_name'];
                        }
                        if (empty($arr['file_size']) && !empty($jMatch['file_size'])) {
                            $arr['file_size'] = $jMatch['file_size'];
                        }
                    }

                    // Normalize stored URLs with hardcoded domains/tunnels to current asset base URL
                    if (!empty($arr['file_url'])) {
                        if (preg_match('#/(uploads/dar_files/[^/\s]+)$#', $arr['file_url'], $mUrl)) {
                            $arr['file_url'] = asset($mUrl[1]);
                        }
                    }

                    if (empty($arr['file_url']) && !empty($arr['file_name'])) {
                        $cleanBase = preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($arr['file_name'], PATHINFO_FILENAME));
                        $uploadedFiles = glob(public_path('uploads/dar_files/*.*')) ?: [];
                        foreach ($uploadedFiles as $uFile) {
                            $uBase = preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($uFile, PATHINFO_FILENAME));
                            if ($cleanBase && (str_contains($uBase, $cleanBase) || (strlen($cleanBase) > 3 && str_contains($cleanBase, $uBase)))) {
                                $arr['file_url'] = asset('uploads/dar_files/' . basename($uFile));
                                break;
                            }
                        }
                    }

                    if (!empty($arr['target_departments']) && is_string($arr['target_departments'])) {
                        $arr['target_departments'] = json_decode($arr['target_departments'], true) ?: [];
                    }
                    if (!empty($arr['workflow_history']) && is_string($arr['workflow_history'])) {
                        $arr['workflow_history'] = json_decode($arr['workflow_history'], true) ?: [];
                    }

                    // จัดรูปแบบวันที่สร้างและวันที่ต้องการให้มีผลให้เป็นรูปแบบไทย (Asia/Bangkok)
                    $rawCreated = $arr['created_at'] ?? ($arr['date_raw'] ?? '');
                    $arr['created_at_display'] = \App\Helpers\Helpers::thaiDateTime($rawCreated);
                    if (!empty($arr['created_at']) && preg_match('#^\d{4}-\d{2}-\d{2}#', (string)$arr['created_at'])) {
                        $arr['created_at'] = \App\Helpers\Helpers::thaiDateTime($arr['created_at']);
                    }
                    if (!empty($arr['target_effective_date'])) {
                        $arr['target_effective_date_display'] = \App\Helpers\Helpers::thaiDate($arr['target_effective_date']);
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
     * คำนวณสรุปยอดสถิติการ์ดสถานะคำขอ
     */
    /**
     * ดึงขั้นตอนการอนุมัติที่เปิดใช้งานจริงจากตาราง workflow_steps (Backend Workflow Config)
     * หากเพิ่ม/ลด/ปิด/สลับลำดับขั้นตอนในหลังบ้าน ระบบอนุมัติจะเปลี่ยนตามทันที
     */
    public function getActiveWorkflowSteps(string $workflowCode = 'dar_workflow'): array
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('workflow_steps')) {
                $dbSteps = \App\Models\WorkflowStep::getActiveSteps($workflowCode);
                if ($dbSteps->isNotEmpty()) {
                    $result = [];
                    $idx = 1;
                    foreach ($dbSteps as $s) {
                        $shortName = trim(preg_replace('/^Step\s*\d+\s*:\s*/i', '', (string)$s->name));
                        $codeLower = strtolower((string)$s->step_code);
                        $isDist = ($codeLower === 'dcc' || str_contains($codeLower, 'distribut') || str_contains((string)$s->name, 'แจกจ่าย'));
                        $isDiCheckpoint = ($codeLower === 'step1_di' || ($idx === 1 && str_contains($codeLower, 'di')));

                        $result[] = [
                            'id'                   => $s->id,
                            'step_no'              => $idx,
                            'step_code'            => $s->step_code,
                            'name'                 => $s->name,
                            'short_name'           => $shortName ?: $s->name,
                            'name_en'              => $s->name_en ?: $shortName,
                            'required_role'        => $s->required_role ?: $shortName,
                            'role_slug'            => $s->role_slug,
                            'sla_days'             => (int)$s->sla_days,
                            'color'                => $s->color ?: 'primary',
                            'icon'                 => $s->icon ?: 'ti tabler-clipboard-check',
                            'description'          => $s->description ?? '',
                            'can_approve'          => (bool)$s->can_approve,
                            'can_reject'           => (bool)$s->can_reject,
                            'can_return'           => (bool)$s->can_return,
                            'can_skip'             => (bool)$s->can_skip,
                            'is_distribution_step' => $isDist,
                            'is_di_checkpoint'     => $isDiCheckpoint,
                        ];
                        $idx++;
                    }
                    return $result;
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Failed to load workflow_steps: ' . $e->getMessage());
        }

        // Fallback 4 ขั้นตอนมาตรฐาน
        return [
            [
                'id' => 1, 'step_no' => 1, 'step_code' => 'step1_di',
                'name' => 'Step 1: เจ้าหน้าที่ DI / ผู้ทบทวน', 'short_name' => 'เจ้าหน้าที่ DI',
                'name_en' => 'DI Officer', 'required_role' => 'เจ้าหน้าที่ DI', 'role_slug' => 'di',
                'sla_days' => 2, 'color' => 'warning', 'icon' => 'ti tabler-clipboard-check',
                'description' => 'ตรวจสอบความถูกต้องและระบุการแจกจ่าย',
                'can_approve' => true, 'can_reject' => true, 'can_return' => true, 'can_skip' => false,
                'is_distribution_step' => false, 'is_di_checkpoint' => true,
            ],
            [
                'id' => 2, 'step_no' => 2, 'step_code' => 'step2_qmr',
                'name' => 'Step 2: ผู้จัดการแผนก / QMR ตรวจสอบ', 'short_name' => 'QMR ตรวจสอบ',
                'name_en' => 'QMR Review', 'required_role' => 'QMR', 'role_slug' => 'qmr',
                'sla_days' => 3, 'color' => 'info', 'icon' => 'ti tabler-shield-check',
                'description' => 'ตรวจสอบความสอดคล้องตามระบบคุณภาพ',
                'can_approve' => true, 'can_reject' => true, 'can_return' => true, 'can_skip' => false,
                'is_distribution_step' => false, 'is_di_checkpoint' => false,
            ],
            [
                'id' => 3, 'step_no' => 3, 'step_code' => 'step3_ceo',
                'name' => 'Step 3: ผู้บริหารสูงสุด / CEO ลงนามอนุมัติ', 'short_name' => 'CEO อนุมัติ',
                'name_en' => 'CEO Sign-off', 'required_role' => 'CEO', 'role_slug' => 'ceo',
                'sla_days' => 2, 'color' => 'primary', 'icon' => 'ti tabler-award',
                'description' => 'ลงนามอนุมัติบังคับใช้',
                'can_approve' => true, 'can_reject' => true, 'can_return' => true, 'can_skip' => false,
                'is_distribution_step' => false, 'is_di_checkpoint' => false,
            ],
            [
                'id' => 4, 'step_no' => 4, 'step_code' => 'dcc',
                'name' => 'Step 4: DCC ดำเนินการแจกจ่าย / เผยแพร่', 'short_name' => 'รอแจกจ่าย',
                'name_en' => 'DCC Distribution', 'required_role' => 'DCC Controller', 'role_slug' => 'dcc',
                'sla_days' => 1, 'color' => 'success', 'icon' => 'ti tabler-folders',
                'description' => 'แจกจ่ายและประกาศใช้เอกสาร',
                'can_approve' => true, 'can_reject' => false, 'can_return' => false, 'can_skip' => false,
                'is_distribution_step' => true, 'is_di_checkpoint' => false,
            ],
        ];
    }

    public function getStats(?array $records = null): array
    {
        $all = $records !== null ? $records : $this->getAllRecords();
        $activeSteps = $this->getActiveWorkflowSteps();
        $totalSteps = count($activeSteps);

        $newCount = 0;
        $procCount = 0;
        $compCount = 0;
        $retCount = 0;
        $rejCount = 0;
        $stepCounts = [];
        for ($i = 1; $i <= max(4, $totalSteps); $i++) {
            $stepCounts[$i] = 0;
        }

        foreach ($all as $r) {
            $step = $r['current_step'] ?? '';
            $statusType = $r['status_type'] ?? '';
            $status = $r['status'] ?? '';
            $stepNum = isset($r['step_number']) ? (int)$r['step_number'] : (
                preg_match('/Step\s*(\d+)/i', $step, $m) ? (int)$m[1]
                : (str_contains($step, 'แจกจ่าย') ? $totalSteps
                : ((str_contains($step, 'Finish') || str_contains($step, 'เสร็จ')) ? ($totalSteps + 1) : 1))
            );

            if ($statusType === 'cancelled' || $statusType === 'rejected' || str_contains($status, 'ยกเลิก') || str_contains($status, 'ปฏิเสธ')) {
                $rejCount++;
            } elseif ($statusType === 'completed' || str_contains($step, 'เสร็จ') || str_contains($step, 'Finish') || $stepNum > $totalSteps) {
                $compCount++;
            } elseif ($statusType === 'returned' || str_contains($status, 'ส่งกลับ')) {
                $retCount++;
            } else {
                $clampedStep = max(1, min($totalSteps, $stepNum));
                $stepCounts[$clampedStep] = ($stepCounts[$clampedStep] ?? 0) + 1;
                if ($clampedStep === 1 || $statusType === 'new') {
                    $newCount++;
                } else {
                    $procCount++;
                }
            }
        }

        $pendingCount = $newCount + $procCount;

        return [
            'new'         => $newCount,
            'steps'       => $stepCounts,
            'total_steps' => $totalSteps,
            'step1'       => $stepCounts[1] ?? 0,
            'step2'       => $stepCounts[2] ?? 0,
            'step3'       => $stepCounts[3] ?? 0,
            'step4'       => $stepCounts[4] ?? 0,
            'process'     => $procCount,
            'pending'     => $pendingCount,
            'in_progress' => $pendingCount,
            'returned'    => $retCount,
            'completed'   => $compCount,
            'rejected'    => $rejCount,
            'cancelled'   => $rejCount,
            'finish'      => $compCount,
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

        $activeSteps = $this->getActiveWorkflowSteps();
        $firstStep = $activeSteps[0];
        $firstShortName = $firstStep['short_name'] ?? 'เจ้าหน้าที่ DI';
        $firstRole = $firstStep['required_role'] ?: $firstShortName;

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
            'rev_no' => (isset($data['rev_no']) && $data['rev_no'] !== '' && $data['rev_no'] !== '-') ? $data['rev_no'] : '00',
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
            'current_step' => "Step 1: {$firstShortName}",
            'step_number' => 1,
            'status' => "รอ{$firstShortName} (Step 1)",
            'status_label' => 'DAR NEW (STEP 1)',
            'status_type' => 'new',
            'status_badge' => $firstStep['color'] ?? 'warning',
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
                    'title' => $firstShortName,
                    'actor' => $firstRole,
                    'action' => 'รอพิจารณาตรวจสอบเอกสาร (Step 1)',
                    'timestamp' => 'กำลังดำเนินการ',
                    'badge' => $firstStep['color'] ?? 'warning',
                    'status' => 'In Progress',
                    'comment' => $firstStep['description'] ?: "รอ{$firstShortName} ตรวจสอบความถูกต้องของคำขอ"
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
    public function saveDistribution($id, array $targetDepartments, ?string $notes = null, ?string $additionalEmails = null, bool $notifyEmail = true, array $targetUsers = []): ?array
    {
        $records = $this->getAllRecords();
        $updated = null;
        $now = date('d/m/Y H:i');

        foreach ($records as &$r) {
            if ($r['id'] == $id || ($r['dar_no'] ?? '') == $id) {
                $targetDeptsClean = array_values(array_unique(array_filter($targetDepartments)));
                $r['target_departments'] = $targetDeptsClean;
                $r['target_users'] = $targetUsers;
                $r['distribution_notes'] = $notes ?? '';
                $r['additional_emails'] = $additionalEmails ?? '';
                $r['notify_email'] = $notifyEmail;
                $r['distribution_checkpoint_passed'] = (!empty($targetDeptsClean) || !empty($targetUsers));
                $r['distribution_set_by'] = Auth::check() ? Auth::user()->name : 'เจ้าหน้าที่ DI (Document Information)';
                $r['distribution_set_at'] = $now;

                $deptListStr = implode(', ', $targetDeptsClean);
                $userCount = count($targetUsers);
                $targetDescParts = [];
                if (!empty($targetDeptsClean)) {
                    $targetDescParts[] = 'หน่วยงาน: ' . $deptListStr;
                }
                if ($userCount > 0) {
                    $targetDescParts[] = "รายบุคคล ({$userCount} ท่าน)";
                }
                $targetDesc = implode(' + ', $targetDescParts) ?: 'ยังไม่ได้ระบุ';

                // Add Checkpoint record to workflow history
                $r['workflow_history'][] = [
                    'step' => 'DISTRIBUTE',
                    'title' => 'ระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล)',
                    'actor' => $r['distribution_set_by'],
                    'action' => 'ระบุการแจกจ่ายแจ้งเตือนผ่านเมลไปยัง: ' . $targetDesc . (!empty($additionalEmails) ? " (อีเมลเพิ่มเติม: {$additionalEmails})" : ""),
                    'timestamp' => $now . ' น.',
                    'badge' => 'info',
                    'status' => 'Checkpoint Passed',
                    'comment' => $notes ?: 'ระบุการแจกจ่ายเรียบร้อยแล้ว (ระบบจะส่งอีเมลแจ้งเตือนเมื่อ CEO อนุมัติ)'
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
     * อัปเดตสถานะและขั้นตอนแบบไดนามิกตามตาราง workflow_steps ที่ตั้งค่าในหลังบ้าน
     * รองรับการเพิ่มขั้นตอน, ลดขั้นตอน, ปิดขั้นตอน และปรับลำดับขั้นตอนได้จริง
     */
    public function updateStatus($id, string $action, ?string $comment = '', ?array $targetDepts = null, bool $sendEmail = false, ?array $targetUsers = null): ?array
    {
        $records = $this->getAllRecords();
        $activeSteps = $this->getActiveWorkflowSteps();
        $totalSteps = count($activeSteps);
        $updatedRecord = null;
        $now = date('d/m/Y H:i');
        $comment = (string)($comment ?? '');

        foreach ($records as &$r) {
            if ($r['id'] == $id || ($r['dar_no'] ?? '') == $id) {

                if ($action === 'approve') {
                    // หา step ปัจจุบันของคำขอ
                    $currentStepNum = isset($r['step_number']) ? (int)$r['step_number'] : (
                        preg_match('/Step\s*(\d+)/i', (string)($r['current_step'] ?? ''), $m) ? (int)$m[1] : 1
                    );
                    if ($currentStepNum < 1) $currentStepNum = 1;

                    $currentStepObj = $activeSteps[$currentStepNum - 1] ?? end($activeSteps);
                    $actorName = Auth::check() ? Auth::user()->name : ($currentStepObj['required_role'] ?: $currentStepObj['short_name']);

                    // หากมีการส่ง target_departments หรือ target_users มา ให้อัปเดตเก็บไว้
                    if ($targetDepts !== null && !empty($targetDepts)) {
                        $r['target_departments'] = $targetDepts;
                    }
                    if ($targetUsers !== null) {
                        $r['target_users'] = $targetUsers;
                    }

                    // หากเป็นขั้น DI Checkpoint (Step 1) และยังไม่ได้ระบุการแจกจ่าย ให้ตั้งค่าเริ่มต้น ['ALL']
                    if (!empty($currentStepObj['is_di_checkpoint'])) {
                        if (empty($r['target_departments']) && empty($r['target_users'])) {
                            $r['target_departments'] = ['ALL'];
                        }
                        $r['distribution_checkpoint_passed'] = (!empty($r['target_departments']) || !empty($r['target_users']));
                        $r['distribution_set_by'] = $actorName;
                        $r['distribution_set_at'] = $now;
                    }

                    $nextStepNum = $currentStepNum + 1;

                    // กรณีที่ 1: ยังมีขั้นตอนถัดไปใน workflow_steps ที่เปิดใช้งาน
                    if ($nextStepNum <= $totalSteps) {
                        $nextStepObj = $activeSteps[$nextStepNum - 1];
                        $nextShort = $nextStepObj['short_name'];

                        $r['current_step'] = "Step {$nextStepNum}: {$nextShort}";
                        $r['step_number'] = $nextStepNum;
                        $r['status'] = "รอ{$nextShort} (Step {$nextStepNum})";
                        $r['status_label'] = !empty($nextStepObj['is_distribution_step'])
                            ? 'DAR DISTRIBUTE'
                            : "DAR STEP {$nextStepNum}";
                        $r['status_type'] = 'process';
                        $r['status_badge'] = $nextStepObj['color'] ?: 'primary';

                        // บันทึกประวัติอนุมัติระดับบริหารเมื่อผ่านขั้น CEO หรือกำลังเข้าขั้นแจกจ่าย
                        if (($currentStepObj['step_code'] ?? '') === 'step3_ceo' || !empty($nextStepObj['is_distribution_step'])) {
                            $r['ceo_approved_at'] = $now;
                            $r['ceo_approved_by'] = $actorName;
                        }

                        $r['workflow_history'][] = [
                            'step'      => "STEP {$currentStepNum}",
                            'title'     => "{$currentStepObj['short_name']} อนุมัติเรียบร้อย",
                            'actor'     => $actorName,
                            'action'    => "อนุมัติและส่งต่อไปยัง Step {$nextStepNum}: {$nextShort}",
                            'timestamp' => $now . ' น.',
                            'badge'     => 'success',
                            'status'    => 'Done',
                            'comment'   => $comment ?: "พิจารณาตรวจสอบและอนุมัติเรียบร้อยแล้ว ส่งต่อไปยัง Step {$nextStepNum} ({$nextShort})"
                        ];

                    // กรณีที่ 2: อนุมัติครบขั้นตอนสุดท้ายแล้ว -> ประกาศใช้เสร็จสิ้นสมบูรณ์!
                    } else {
                        $r['current_step'] = 'Finish: ขึ้นทะเบียนเสร็จสิ้น';
                        $r['step_number'] = $totalSteps + 1;
                        $r['status'] = 'ขึ้นทะเบียนเสร็จสิ้น (ประกาศบังคับใช้)';
                        $r['status_label'] = 'DAR COMPLETED';
                        $r['status_type'] = 'completed';
                        $r['status_badge'] = 'success';

                        if (empty($r['ceo_approved_at'])) {
                            $r['ceo_approved_at'] = $now;
                            $r['ceo_approved_by'] = $actorName;
                        }

                        // ส่งอีเมลเฉพาะเมื่อ sendEmail เป็นจริง และมีเป้าหมายระบุไว้
                        $emailSent = false;
                        $hasTarget = (!empty($r['target_departments']) || !empty($r['target_users']));
                        if ($sendEmail && $hasTarget) {
                            $r['email_notified_at'] = $now;
                            $this->sendDistributionEmails($r);
                            $emailSent = true;
                        } else {
                            $r['email_notified_at'] = null;
                        }

                        // Auto-sync เข้าสู่ระบบแจกจ่ายเอกสารทันทีเมื่อประกาศใช้เสร็จสิ้น
                        try {
                            app(\App\Modules\Distribution\Services\DistributionService::class)->syncDarRecord($r);
                        } catch (\Throwable $e) {
                            \Illuminate\Support\Facades\Log::warning('Auto sync DAR to distribution failed: ' . $e->getMessage());
                        }

                        $deptListStr = !empty($r['target_departments']) ? implode(', ', $r['target_departments']) : 'ยังไม่ได้ระบุ';
                        $r['workflow_history'][] = [
                            'step'      => !empty($currentStepObj['is_distribution_step']) ? 'DISTRIBUTE' : "STEP {$currentStepNum}",
                            'title'     => "{$currentStepObj['short_name']} อนุมัติและประกาศใช้เสร็จสิ้น" . ($emailSent ? ' & ส่งอีเมลแจ้งเตือน' : ''),
                            'actor'     => $actorName,
                            'action'    => $emailSent
                                ? "อนุมัติขั้นตอนสุดท้ายและส่งอีเมลแจ้งเตือนประกาศใช้ถึงหน่วยงานเป้าหมาย ({$deptListStr}) เรียบร้อยแล้ว"
                                : "อนุมัติขั้นตอนสุดท้ายและประกาศบังคับใช้เอกสารเรียบร้อยแล้ว (หน่วยงานเป้าหมาย: {$deptListStr})",
                            'timestamp' => $now . ' น.',
                            'badge'     => 'success',
                            'status'    => 'Done',
                            'comment'   => $comment ?: 'เอกสารมีผลบังคับใช้ใน Document Master List เรียบร้อยแล้ว'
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

                } elseif ($action === 'finish_distribute') {
                    // Force finish from distribution stage
                    $r['current_step'] = 'Finish: ขึ้นทะเบียนเสร็จสิ้น';
                    $r['step_number'] = $totalSteps + 1;
                    $r['status'] = 'ขึ้นทะเบียนเสร็จสิ้น (ประกาศบังคับใช้)';
                    $r['status_label'] = 'DAR COMPLETED';
                    $r['status_type'] = 'completed';
                    $r['status_badge'] = 'success';

                    if ($targetDepts !== null) {
                        $r['target_departments'] = $targetDepts;
                    }
                    if ($targetUsers !== null) {
                        $r['target_users'] = $targetUsers;
                    }

                    $emailSent = false;
                    $hasTarget = (!empty($r['target_departments']) || !empty($r['target_users']));
                    if ($sendEmail && $hasTarget) {
                        $r['email_notified_at'] = $now;
                        $emailLog = $this->sendDistributionEmails($r);
                        $emailSent = true;
                    } else {
                        $r['email_notified_at'] = null;
                    }

                    try {
                        app(\App\Modules\Distribution\Services\DistributionService::class)->syncDarRecord($r);
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Auto sync DAR to distribution failed: ' . $e->getMessage());
                    }

                    $deptListStr = !empty($r['target_departments']) ? implode(', ', $r['target_departments']) : '';
                    $userCount = !empty($r['target_users']) ? count($r['target_users']) : 0;
                    $distParts = [];
                    if (!empty($deptListStr)) $distParts[] = "หน่วยงาน: {$deptListStr}";
                    if ($userCount > 0) $distParts[] = "บุคคล ({$userCount} ท่าน)";
                    $distSummary = implode(' + ', $distParts) ?: 'ยังไม่ได้ระบุ';

                    $r['workflow_history'][] = [
                        'step' => 'DISTRIBUTE',
                        'title' => 'แจกจ่ายเอกสารและประกาศใช้เสร็จสิ้น',
                        'actor' => Auth::check() ? Auth::user()->name : 'เจ้าหน้าที่ DI',
                        'action' => 'แจกจ่ายไปยัง: ' . $distSummary . ($emailSent ? ' (ส่งอีเมลแจ้งเตือนแล้ว)' : ' (ไม่ส่งอีเมล)'),
                        'timestamp' => $now . ' น.',
                        'badge' => 'success',
                        'status' => 'Done',
                        'comment' => $comment ?: ($emailSent ? 'จัดส่งอีเมลแจ้งเตือนการแจกจ่ายเรียบร้อยแล้ว' : 'บันทึกการแจกจ่ายเรียบร้อย (ไม่ส่งอีเมล)')
                    ];

                    try {
                        $docService = app(\App\Modules\Document\Services\DocumentService::class);
                        $revResult = $docService->handleDarApproval($r);
                        \Illuminate\Support\Facades\Log::info("Revision Control applied for DAR {$r['dar_no']}: ", $revResult);
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::error("Error applying revision control for DAR {$r['dar_no']}: " . $e->getMessage());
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
     * ดำเนินการแจกจ่ายและเปลี่ยนสถานะเป็น เสร็จสิ้น (Finish) ทันที
     */
    public function finishWithDistribution($id, ?string $comment = '', ?array $targetDepts = null, bool $sendEmail = false, ?array $targetUsers = null): ?array
    {
        return $this->updateStatus($id, 'finish_distribute', $comment, $targetDepts, $sendEmail, $targetUsers);
    }

    /**
     * ส่งอีเมลแจ้งเตือนไปยังหน่วยงานเป้าหมายและบุคคลที่ DI กำหนดไว้เมื่อ CEO อนุมัติใน Step 3
     */
    public function sendDistributionEmails(array $r): array
    {
        $targetDepts = $r['target_departments'] ?? [];
        $rawTargetUsers = $r['target_users'] ?? [];
        if (is_string($rawTargetUsers)) {
            $targetUsers = json_decode($rawTargetUsers, true) ?: [];
        } else {
            $targetUsers = (array)$rawTargetUsers;
        }

        if (empty($targetDepts) && empty($targetUsers)) {
            return []; // อย่าส่งอีเมลหากไม่ได้ระบุแผนกหรือบุคคลเป้าหมาย
        }

        $docCode = $r['doc_code'] ?? 'DOC-NEW';
        $docName = $r['doc_name'] ?? 'เอกสารควบคุมคุณภาพ';
        $revNo = (!empty($r['rev_no']) && $r['rev_no'] !== '-') ? $r['rev_no'] : '00';
        $darNo = $r['dar_no'] ?? '-';
        $effDate = $r['target_effective_date'] ?? date('d/m/Y');
        $deptListStr = implode(', ', $targetDepts);
        $notes = $r['distribution_notes'] ?? 'เอกสารนี้ผ่านการพิจารณาตรวจสอบและได้รับอนุมัติจาก CEO เรียบร้อยแล้ว';

        $subject = "[QMES แจ้งเตือนการประกาศใช้เอกสารใหม่] {$docCode} : {$docName} (Rev. {$revNo})";

        $recipients = [];
        foreach ($targetDepts as $deptCode) {
            $recipients[] = strtolower(trim($deptCode)) . '@kumwell.com';
        }
        foreach ($targetUsers as $u) {
            $uEmail = is_array($u) ? ($u['email'] ?? '') : '';
            if (!empty($uEmail) && filter_var($uEmail, FILTER_VALIDATE_EMAIL)) {
                $recipients[] = strtolower(trim($uEmail));
            }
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

            $targetUsers = isset($r['target_users'])
                ? (is_array($r['target_users']) ? json_encode($r['target_users'], JSON_UNESCAPED_UNICODE) : $r['target_users'])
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
                'target_users' => $targetUsers,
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
