<?php

namespace App\Modules\Distribution\Services;

use App\Modules\DAR\Services\DarService;
use App\Modules\Distribution\Models\DocumentDistribution;
use App\Modules\Distribution\Models\DistributionRecipient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DistributionService
{
    protected string $storagePath;
    protected ?DarService $darService;
    protected ?array $cachedList = null;
    protected static bool $isInitialized = false;

    public function __construct(?DarService $darService = null)
    {
        $this->storagePath = storage_path('app/document_distribution_records.json');
        $this->darService = $darService ?: new DarService();
        $this->ensureDatabaseInitialized();
    }

    /**
     * ดึงรายการแจกจ่ายเอกสารทั้งหมด จากฐานข้อมูล MySQL
     * พร้อมประมวลผลโครงสร้างชื่อ AA-BB-CCC - Rev.XX - ZZZ
     */
    public function getDistributionList(bool $forceRefresh = false): array
    {
        if ($this->cachedList !== null && !$forceRefresh) {
            return $this->cachedList;
        }

        if (Schema::hasTable('document_distributions')) {
            $distributions = DocumentDistribution::with('recipients')
                ->orderBy('id', 'desc')
                ->get();

            if ($distributions->isNotEmpty()) {
                $this->cachedList = $distributions->map(fn($d) => $d->toDetailedArray())->toArray();
                return $this->cachedList;
            }
        }

        // Fallback จากไฟล์ JSON ถ้าตารางยังไม่มีข้อมูล
        $this->cachedList = $this->loadRecords();
        return $this->cachedList;
    }

    /**
     * ดึงเฉพาะเอกสารที่เกี่ยวข้องกับผู้ตรวจประเมิน (Auditor Documents)
     */
    public function getAuditorDocuments(): array
    {
        $all = $this->getDistributionList();
        return array_values(array_filter($all, fn($item) => !empty($item['is_auditor_related'])));
    }

    /**
     * ดึงเอกสารเฉพาะที่ผู้ใช้งานปัจจุบัน (Current User) ต้องกดยืนยันรับทราบ
     */
    public function getMyPendingAcknowledgments(?string $userEmpCode = null): array
    {
        $all = $this->getDistributionList();
        $userEmpCode = $userEmpCode ?: (Auth::check() ? Auth::user()->emp_code : '11668');
        $userName = Auth::check() ? Auth::user()->name : 'กิตติพัฒน์ มานุช';

        $myPending = [];
        foreach ($all as $doc) {
            foreach ($doc['recipients'] as $rec) {
                $isMatch = ($rec['emp_code'] === $userEmpCode) || (str_contains($rec['name'], $userName));
                if ($isMatch && empty($rec['is_acknowledged'])) {
                    $docCopy = $doc;
                    $docCopy['my_recipient_info'] = $rec;
                    $myPending[] = $docCopy;
                    break;
                }
            }
        }

        return $myPending;
    }

    /**
     * ดึงเอกสารที่ผู้ใช้งานปัจจุบันกดยืนยันรับทราบแล้ว
     */
    public function getMyAcknowledgedList(?string $userEmpCode = null): array
    {
        $all = $this->getDistributionList();
        $userEmpCode = $userEmpCode ?: (Auth::check() ? Auth::user()->emp_code : '11668');
        $userName = Auth::check() ? Auth::user()->name : 'กิตติพัฒน์ มานุช';

        $myAck = [];
        foreach ($all as $doc) {
            foreach ($doc['recipients'] as $rec) {
                $isMatch = ($rec['emp_code'] === $userEmpCode) || (str_contains($rec['name'], $userName));
                if ($isMatch && !empty($rec['is_acknowledged'])) {
                    $docCopy = $doc;
                    $docCopy['my_recipient_info'] = $rec;
                    $myAck[] = $docCopy;
                    break;
                }
            }
        }

        return $myAck;
    }

    /**
     * ดึงสรุปสถิติภาพรวม (KPI Overview Stats) จาก Database
     */
    public function getStats(): array
    {
        if (Schema::hasTable('document_distributions') && Schema::hasTable('distribution_recipients')) {
            $totalDocs = DocumentDistribution::count();
            $totalRecipients = DistributionRecipient::count();
            $totalAck = DistributionRecipient::where('is_acknowledged', true)->count();

            // นับเอกสารที่รับทราบครบทุกคน
            $distWithPending = DistributionRecipient::where('is_acknowledged', false)
                ->distinct()
                ->pluck('distribution_id')
                ->toArray();
            
            $completedDocs = DocumentDistribution::whereNotIn('id', $distWithPending)->count();
            if ($totalDocs === 0) {
                $completedDocs = 0;
            }

            $overallRate = $totalRecipients > 0 ? round(($totalAck / $totalRecipients) * 100, 1) : 0;

            return [
                'total_documents' => $totalDocs,
                'completed_documents' => $completedDocs,
                'pending_documents' => max(0, $totalDocs - $completedDocs),
                'total_recipients' => $totalRecipients,
                'total_acknowledged' => $totalAck,
                'total_pending_recipients' => max(0, $totalRecipients - $totalAck),
                'overall_rate' => $overallRate,
            ];
        }

        // Fallback
        $list = $this->getDistributionList();
        $totalDocs = count($list);
        $totalRecipients = 0;
        $totalAck = 0;
        $completedDocs = 0;

        foreach ($list as $doc) {
            $totalRecipients += $doc['total_recipients'];
            $totalAck += $doc['acknowledged_count'];
            if (!empty($doc['is_fully_acknowledged'])) {
                $completedDocs++;
            }
        }

        $overallRate = $totalRecipients > 0 ? round(($totalAck / $totalRecipients) * 100, 1) : 0;

        return [
            'total_documents' => $totalDocs,
            'completed_documents' => $completedDocs,
            'pending_documents' => $totalDocs - $completedDocs,
            'total_recipients' => $totalRecipients,
            'total_acknowledged' => $totalAck,
            'total_pending_recipients' => $totalRecipients - $totalAck,
            'overall_rate' => $overallRate,
        ];
    }

    /**
     * บันทึกการรับทราบเอกสารของผู้รับการแจกจ่าย ลงฐานข้อมูล MySQL
     */
    public function acknowledge(string|int $docId, ?string $empCode = null, ?string $userName = null, ?string $remarks = null): ?array
    {
        $empCode = $empCode ?: (Auth::check() ? Auth::user()->emp_code : '11668');
        $userName = $userName ?: (Auth::check() ? Auth::user()->name : 'กิตติพัฒน์ มานุช');
        $now = date('d/m/Y H:i น.');
        $ip = request()->ip() ?: '127.0.0.1';
        $note = $remarks ?: 'รับทราบและทำความเข้าใจเนื้อหาเอกสารเรียบร้อยแล้ว';

        if (Schema::hasTable('document_distributions')) {
            $dist = DocumentDistribution::where('dist_code', $docId)
                ->orWhere('id', is_numeric($docId) ? (int)$docId : 0)
                ->orWhere('document_code', $docId)
                ->first();

            if ($dist) {
                // ค้นหา recipient ที่ตรงกับ emp_code หรือชื่อ
                $recipient = DistributionRecipient::where('distribution_id', $dist->id)
                    ->where(function ($q) use ($empCode, $userName) {
                        $q->where('emp_code', $empCode)
                          ->orWhere('name', 'like', "%{$userName}%");
                    })
                    ->first();

                if ($recipient) {
                    $recipient->update([
                        'is_acknowledged' => true,
                        'acknowledged_at' => $now,
                        'acknowledgment_note' => $note,
                        'ip_address' => $ip,
                    ]);
                } else {
                    // หากยังไม่อยู่ในรายชื่อ ให้เพิ่มเข้าในตารางแจกจ่ายและบันทึกรับทราบทันที
                    DistributionRecipient::create([
                        'distribution_id' => $dist->id,
                        'recipient_uid' => uniqid(),
                        'emp_code' => $empCode,
                        'name' => $userName,
                        'position' => 'ผู้ปฏิบัติงาน',
                        'department' => Auth::check() ? (Auth::user()->department ?? 'ICT') : 'ICT',
                        'email' => Auth::check() ? Auth::user()->email : 'kittipat.ma@kumwell.com',
                        'is_acknowledged' => true,
                        'acknowledged_at' => $now,
                        'acknowledgment_note' => $note,
                        'ip_address' => $ip,
                    ]);
                }

                // ตรวจสอบว่ารับทราบครบทุกคนแล้วหรือไม่ เพื่ออัพเดทสถานะของเอกสาร
                $pendingCount = DistributionRecipient::where('distribution_id', $dist->id)
                    ->where('is_acknowledged', false)
                    ->count();

                if ($pendingCount === 0) {
                    $dist->update(['status' => 'Completed']);
                }

                $dist->load('recipients');
                return $dist->toDetailedArray();
            }
        }

        // Fallback สำหรับ JSON storage
        $records = $this->loadRecords();
        $updatedDoc = null;

        foreach ($records as &$item) {
            if ($item['id'] == $docId || ($item['document_code'] ?? '') == $docId) {
                $userFound = false;
                foreach ($item['recipients'] as &$rec) {
                    if ($rec['emp_code'] === $empCode || str_contains($rec['name'], $userName)) {
                        $rec['is_acknowledged'] = true;
                        $rec['acknowledged_at'] = $now;
                        $rec['acknowledgment_note'] = $note;
                        $rec['ip_address'] = $ip;
                        $userFound = true;
                        break;
                    }
                }

                if (!$userFound) {
                    $item['recipients'][] = [
                        'id' => uniqid(),
                        'name' => $userName,
                        'emp_code' => $empCode,
                        'department' => Auth::check() ? (Auth::user()->department ?? 'ICT') : 'ICT',
                        'position' => 'ผู้ปฏิบัติงาน',
                        'email' => Auth::check() ? Auth::user()->email : 'kittipat.ma@kumwell.com',
                        'is_acknowledged' => true,
                        'acknowledged_at' => $now,
                        'acknowledgment_note' => $note,
                        'ip_address' => $ip,
                    ];
                }

                $updatedDoc = $item;
                break;
            }
        }

        if ($updatedDoc) {
            $this->saveRecords($records);
        }

        return $updatedDoc;
    }

    /**
     * ส่งอีเมลแจ้งเตือนซ้ำ (Resend Reminder Notification) ลง Database
     */
    public function resendReminder(string|int $docId, ?string $targetEmpCode = null): array
    {
        $now = date('d/m/Y H:i น.');
        $sentCount = 0;

        if (Schema::hasTable('document_distributions')) {
            $dist = DocumentDistribution::where('dist_code', $docId)
                ->orWhere('id', is_numeric($docId) ? (int)$docId : 0)
                ->orWhere('document_code', $docId)
                ->first();

            if ($dist) {
                $query = DistributionRecipient::where('distribution_id', $dist->id)
                    ->where('is_acknowledged', false);

                if ($targetEmpCode) {
                    $query->where('emp_code', $targetEmpCode);
                }

                $recipients = $query->get();
                foreach ($recipients as $rec) {
                    $rec->update([
                        'last_reminder_at' => $now,
                        'reminder_count' => ($rec->reminder_count ?? 0) + 1,
                    ]);
                    $sentCount++;
                }

                return [
                    'success' => true,
                    'sent_count' => $sentCount,
                    'timestamp' => $now,
                ];
            }
        }

        // Fallback JSON
        $records = $this->loadRecords();
        foreach ($records as &$item) {
            if ($item['id'] == $docId || ($item['document_code'] ?? '') == $docId) {
                foreach ($item['recipients'] as &$rec) {
                    if (empty($rec['is_acknowledged'])) {
                        if (!$targetEmpCode || $rec['emp_code'] === $targetEmpCode) {
                            $rec['last_reminder_at'] = $now;
                            $rec['reminder_count'] = ($rec['reminder_count'] ?? 0) + 1;
                            $sentCount++;
                        }
                    }
                }
                $item['last_reminder_batch'] = $now;
                break;
            }
        }

        $this->saveRecords($records);

        return [
            'success' => true,
            'sent_count' => $sentCount,
            'timestamp' => $now,
        ];
    }

    /**
     * ซิงค์เอกสาร DAR 1 ฉบับเข้าสู่ระบบการแจกจ่ายเอกสารทันทีเมื่อผ่าน CEO Step 3 (Event-driven Sync)
     */
    public function syncDarRecord(array $dar): ?DocumentDistribution
    {
        if (!Schema::hasTable('document_distributions')) {
            return null;
        }

        $darId = (string)($dar['id'] ?? '');
        $darNo = (string)($dar['dar_no'] ?? '');

        // ตรวจสอบว่ามีรายการในฐานข้อมูลแล้วหรือยัง
        $existing = DocumentDistribution::where(function ($q) use ($darId, $darNo) {
            if ($darId) $q->where('dar_id', $darId);
            if ($darNo) $q->orWhere('dar_no', $darNo);
        })->first();

        if ($existing) {
            return $existing;
        }

        $parsed = self::parseDocumentStructure(
            $dar['doc_code'] ?? 'DOC-001',
            $dar['rev_no'] ?? '00',
            $dar['doc_name'] ?? 'เอกสารขึ้นทะเบียน',
            $dar['doc_type'] ?? 'PR',
            $dar['department'] ?? 'DCC'
        );

        $targetDepts = $dar['target_departments'] ?? ['ICT', 'QA', 'GM'];
        $distCode = 'DIST-' . ($darNo ? str_replace('/', '-', $darNo) : uniqid());

        $dist = DocumentDistribution::create([
            'dist_code' => $distCode,
            'dar_id' => $darId,
            'dar_no' => $darNo,
            'document_code' => $parsed['code_prefix'],
            'raw_code' => $dar['doc_code'] ?? $parsed['code_prefix'],
            'title' => $parsed['zzz'],
            'version' => $parsed['rev'],
            'structured_name' => $parsed['structured_name'],
            'folder_path' => $parsed['folder_path'],
            'owner_department' => $dar['department'] ?? $parsed['bbb'],
            'target_departments' => $targetDepts,
            'is_auditor_related' => in_array('AUDIT', $targetDepts) || str_contains($parsed['zzz'], 'ตรวจประเมิน'),
            'distributed_date' => $dar['email_notified_at'] ?? ($dar['created_at'] ?? date('d/m/Y H:i น.')),
            'distributed_by' => 'คุณธวัชชัย วรวงศ์ (CEO - ลงนามอนุมัติ STEP 3)',
            'notes' => $dar['distribution_notes'] ?? 'แจกจ่ายตามมาตรฐาน SS-MS-04 ภายหลัง CEO ลงนามอนุมัติประกาศใช้',
            'status' => 'In Progress',
        ]);

        // สร้าง recipients ใน DB
        $recipientsData = $this->generateRecipientsForDepartments($targetDepts);
        foreach ($recipientsData as $r) {
            DistributionRecipient::create([
                'distribution_id' => $dist->id,
                'recipient_uid' => $r['id'] ?? uniqid(),
                'emp_code' => $r['emp_code'] ?? '-',
                'name' => $r['name'],
                'position' => $r['position'] ?? null,
                'department' => $r['department'] ?? 'GEN',
                'email' => $r['email'] ?? null,
                'is_acknowledged' => !empty($r['is_acknowledged']),
                'acknowledged_at' => $r['acknowledged_at'] ?? null,
                'acknowledgment_note' => $r['acknowledgment_note'] ?? null,
                'ip_address' => $r['ip_address'] ?? null,
            ]);
        }

        $this->cachedList = null;

        return $dist;
    }

    /**
     * ซิงค์เอกสาร DAR ที่ผ่าน STEP 3 (CEO อนุมัติประกาศใช้) เข้าสู่ระบบการแจกจ่ายเอกสารใน Database (Manual/Batch Sync)
     */
    public function syncFromDarCompletedRecords(): void
    {
        if (!Schema::hasTable('document_distributions')) {
            return;
        }

        // ดึงจาก DAR Service หรือ dar_requests table
        $darRecords = $this->darService->getAllRecords();
        $existingDarNos = DocumentDistribution::pluck('dar_no')->filter()->toArray();
        $existingDarIds = DocumentDistribution::pluck('dar_id')->filter()->toArray();

        foreach ($darRecords as $dar) {
            $isCompleted = ($dar['status_type'] ?? '') === 'completed' || ($dar['step_number'] ?? 0) >= 4;
            $hasDistDepts = !empty($dar['target_departments']);

            $darId = (string)($dar['id'] ?? '');
            $darNo = (string)($dar['dar_no'] ?? '');

            if (($isCompleted || $hasDistDepts) && !in_array($darId, $existingDarIds) && !in_array($darNo, $existingDarNos)) {
                $parsed = self::parseDocumentStructure(
                    $dar['doc_code'] ?? 'DOC-001',
                    $dar['rev_no'] ?? '00',
                    $dar['doc_name'] ?? 'เอกสารขึ้นทะเบียน',
                    $dar['doc_type'] ?? 'PR',
                    $dar['department'] ?? 'DCC'
                );

                $targetDepts = $dar['target_departments'] ?? ['ICT', 'QA', 'GM'];
                $distCode = 'DIST-' . ($dar['dar_no'] ? str_replace('/', '-', $dar['dar_no']) : uniqid());

                $dist = DocumentDistribution::create([
                    'dist_code' => $distCode,
                    'dar_id' => $darId,
                    'dar_no' => $darNo,
                    'document_code' => $parsed['code_prefix'],
                    'raw_code' => $dar['doc_code'] ?? $parsed['code_prefix'],
                    'title' => $parsed['zzz'],
                    'version' => $parsed['rev'],
                    'structured_name' => $parsed['structured_name'],
                    'folder_path' => $parsed['folder_path'],
                    'owner_department' => $dar['department'] ?? $parsed['bbb'],
                    'target_departments' => $targetDepts,
                    'is_auditor_related' => in_array('AUDIT', $targetDepts) || str_contains($parsed['zzz'], 'ตรวจประเมิน'),
                    'distributed_date' => $dar['email_notified_at'] ?? ($dar['created_at'] ?? date('d/m/Y H:i น.')),
                    'distributed_by' => 'คุณธวัชชัย วรวงศ์ (CEO - ลงนามอนุมัติ STEP 3)',
                    'notes' => $dar['distribution_notes'] ?? 'แจกจ่ายตามมาตรฐาน SS-MS-04 ภายหลัง CEO ลงนามอนุมัติประกาศใช้',
                    'status' => 'In Progress',
                ]);

                // สร้าง recipients ใน DB
                $recipientsData = $this->generateRecipientsForDepartments($targetDepts);
                foreach ($recipientsData as $r) {
                    DistributionRecipient::create([
                        'distribution_id' => $dist->id,
                        'recipient_uid' => $r['id'] ?? uniqid(),
                        'emp_code' => $r['emp_code'] ?? '-',
                        'name' => $r['name'],
                        'position' => $r['position'] ?? null,
                        'department' => $r['department'] ?? 'GEN',
                        'email' => $r['email'] ?? null,
                        'is_acknowledged' => !empty($r['is_acknowledged']),
                        'acknowledged_at' => $r['acknowledged_at'] ?? null,
                        'acknowledgment_note' => $r['acknowledgment_note'] ?? null,
                        'ip_address' => $r['ip_address'] ?? null,
                    ]);
                }
            }
        }
    }

    /**
     * ตัวแปลงโครงสร้างชื่อเอกสารตามมาตรฐาน:
     * AAA-BBB-CCC - Rev.XX - ZZZ
     */
    public static function parseDocumentStructure(string $docCode, string $revNo = '00', string $docName = '', string $docType = '', string $department = ''): array
    {
        $aaa = 'QP';
        $bbb = 'QA';
        $ccc = '001';

        $parts = explode('-', trim($docCode));
        if (count($parts) >= 3) {
            if (in_array(strtoupper($parts[0]), ['QP', 'WI', 'QF', 'SS', 'DWG', 'IM', 'PSD', 'PR', 'SOP', 'QM'])) {
                $aaa = strtoupper($parts[0]);
                $bbb = strtoupper($parts[1]);
                $ccc = str_pad($parts[2], 3, '0', STR_PAD_LEFT);
            } else {
                $aaa = strtoupper($parts[1]);
                $bbb = strtoupper($parts[0]);
                $ccc = str_pad($parts[2], 3, '0', STR_PAD_LEFT);
            }
        } elseif (count($parts) === 2) {
            $aaa = strtoupper($parts[0]);
            $bbb = strtoupper(trim(str_replace(['(', ')'], '', $department))) ?: 'GEN';
            $ccc = str_pad($parts[1], 3, '0', STR_PAD_LEFT);
        }

        $revClean = preg_replace('/[^0-9]/', '', $revNo);
        $revFormatted = 'Rev.' . str_pad($revClean ?: '00', 2, '0', STR_PAD_LEFT);
        $zzz = trim($docName) ?: 'เอกสารควบคุมคุณภาพ';

        $codePrefix = "{$aaa}-{$bbb}-{$ccc}";
        $structuredName = "{$codePrefix} - {$revFormatted} - {$zzz}";

        $typeNames = [
            'QP'  => 'ระเบียบปฏิบัติงาน (Quality Procedure)',
            'PR'  => 'ระเบียบปฏิบัติการ (Procedure)',
            'WI'  => 'วิธีปฏิบัติงาน (Work Instruction)',
            'QF'  => 'แบบฟอร์มบันทึกคุณภาพ (Quality Form)',
            'SS'  => 'มาตรฐานระบบ (System Standard)',
            'DWG' => 'แบบทางวิศวกรรม (Engineering Drawing)',
            'IM'  => 'คู่มือการติดตั้ง (Installation Manual)',
            'PSD' => 'เอกสารข้อมูลจำเพาะผลิตภัณฑ์ (Product Spec)',
            'QM'  => 'คู่มือคุณภาพ (Quality Manual)',
            'SOP' => 'ขั้นตอนการปฏิบัติงานมาตรฐาน (SOP)',
        ];

        $folderPath = "📁 Document System / 📁 [{$aaa}] " . ($typeNames[$aaa] ?? $aaa) . " / 📁 [{$bbb}] แผนก {$bbb} / 📄 {$structuredName}.pdf";

        return [
            'aaa' => $aaa,
            'aaa_label' => $typeNames[$aaa] ?? $aaa,
            'bbb' => $bbb,
            'ccc' => $ccc,
            'rev' => $revFormatted,
            'zzz' => $zzz,
            'code_prefix' => $codePrefix,
            'structured_name' => $structuredName,
            'folder_path' => $folderPath,
            'file_name' => "{$structuredName}.pdf",
        ];
    }

    /**
     * ดึงพนักงานจริงจากฐานข้อมูลแผนก / พนักงาน หรือสร้างรายชื่อตามแผนก
     */
    /**
     * ดึงพนักงานจริงจากฐานข้อมูลแผนก / พนักงาน (MySQL: userkmlnew.employees)
     */
    public function generateRecipientsForDepartments(array $departments): array
    {
        $recipients = [];
        $deptList = empty($departments) ? ['ICT', 'QA', 'GM'] : $departments;
        $isAll = in_array('ALL', $deptList) || in_array('ทุกแผนก', $deptList) || in_array('all', $deptList);

        try {
            // ดึงพนักงานจริงที่มีสถานะ active จากฐานข้อมูล userkmlnew.employees พร้อมชื่อแผนก
            $query = \Illuminate\Support\Facades\DB::connection('userkmlnew')
                ->table('employees')
                ->leftJoin('departments', 'employees.dept_id', '=', 'departments.id')
                ->select(
                    'employees.id',
                    'employees.emp_code',
                    'employees.firstname',
                    'employees.lastname',
                    'employees.email',
                    'employees.dept_id',
                    'departments.name as dept_name'
                )
                ->where('employees.status', 'active');

            if ($isAll) {
                // ถ้าเลือกแจกจ่ายทุกแผนก (ALL) ให้ดึงตัวแทนหรือพนักงานจริงจากแต่ละแผนก (1-2 คนต่อแผนกเพื่อเป็นตัวแทน)
                $employees = $query->orderBy('employees.dept_id')->orderBy('employees.id')->get();
                $grouped = $employees->groupBy('dept_name');
                $selectedEmps = collect();

                foreach ($grouped as $dName => $grp) {
                    if (empty($dName)) continue;
                    // ดึง 1-2 คนแรกของแต่ละแผนก
                    foreach ($grp->take(2) as $emp) {
                        $selectedEmps->push($emp);
                    }
                }

                foreach ($selectedEmps as $emp) {
                    $fullName = trim($emp->firstname . ' ' . $emp->lastname);
                    $deptDisplay = $emp->dept_name ?: 'ทั่วไป';
                    $recipients[] = [
                        'id' => uniqid(),
                        'emp_code' => $emp->emp_code ?: '-',
                        'name' => $fullName,
                        'position' => 'เจ้าหน้าที่ประจำแผนก ' . $deptDisplay,
                        'department' => $deptDisplay,
                        'email' => $emp->email ?: (strtolower($emp->emp_code) . '@kumwell.com'),
                        'is_acknowledged' => false,
                        'acknowledged_at' => null,
                        'acknowledgment_note' => null,
                        'ip_address' => null,
                    ];
                }
            } else {
                // กรองตามแผนกที่ระบุ
                $employees = $query->get();
                foreach ($deptList as $deptCode) {
                    $matched = $employees->filter(function ($e) use ($deptCode) {
                        $dName = strtolower($e->dept_name ?? '');
                        $c = strtolower($deptCode);
                        return str_contains($dName, $c) || str_contains($c, $dName);
                    });

                    if ($matched->isNotEmpty()) {
                        foreach ($matched as $emp) {
                            $fullName = trim($emp->firstname . ' ' . $emp->lastname);
                            $deptDisplay = $emp->dept_name ?: $deptCode;
                            $recipients[] = [
                                'id' => uniqid(),
                                'emp_code' => $emp->emp_code ?: '-',
                                'name' => $fullName,
                                'position' => 'เจ้าหน้าที่ประจำแผนก ' . $deptDisplay,
                                'department' => $deptDisplay,
                                'email' => $emp->email ?: (strtolower($emp->emp_code) . '@kumwell.com'),
                                'is_acknowledged' => false,
                                'acknowledged_at' => null,
                                'acknowledgment_note' => null,
                                'ip_address' => null,
                            ];
                        }
                    } else {
                        // ค้นหาพนักงานจากฐานข้อมูลกลางที่มีอยู่
                        $sample = $employees->first();
                        if ($sample) {
                            $recipients[] = [
                                'id' => uniqid(),
                                'emp_code' => $sample->emp_code,
                                'name' => trim($sample->firstname . ' ' . $sample->lastname),
                                'position' => 'ตัวแทนฝ่าย ' . $deptCode,
                                'department' => $deptCode,
                                'email' => $sample->email,
                                'is_acknowledged' => false,
                                'acknowledged_at' => null,
                                'acknowledgment_note' => null,
                                'ip_address' => null,
                            ];
                        }
                    }
                }
            }

            if (!empty($recipients)) {
                return $recipients;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('generateRecipientsForDepartments DB error: ' . $e->getMessage());
        }

        // Fallback พนักงานจริงรายชื่อหลัก (ไม่ใช้ชื่อตัวแทน ALL หรือ mock เก่า)
        $fallbackDirectory = [
            'ICT' => [
                ['name' => 'กิตติพัฒน์ มานุช', 'emp_code' => '11668', 'position' => 'ผู้จัดการฝ่ายสารสนเทศและไอที', 'email' => 'kittipat.ma@kumwell.com'],
                ['name' => 'เกรียงศักดิ์ อำนวยโชค', 'emp_code' => '10349', 'position' => 'System & Network Engineer', 'email' => 'kriangsak.duk@kumwell.com'],
            ],
            'QA' => [
                ['name' => 'นิพนธ์ นาคเอี่ยม', 'emp_code' => '10368', 'position' => 'ผู้จัดการฝ่ายประกันคุณภาพ (QMR)', 'email' => 'nipon.na@kumwell.com'],
                ['name' => 'ทัศนีย์ น้อยบัว', 'emp_code' => '10040', 'position' => 'เจ้าหน้าที่ควบคุมเอกสาร (DCC)', 'email' => 'thassanee.no@kumwell.com'],
            ],
            'GM' => [
                ['name' => 'มัทนา โพธิ์เกษม', 'emp_code' => '10100', 'position' => 'หัวหน้าแผนกแม่พิมพ์กราไฟต์', 'email' => 'mattana.po@kumwell.com'],
            ],
            'GR' => [
                ['name' => 'อนุสรณ์ ไตรรักษ์', 'emp_code' => '10028', 'position' => 'หัวหน้าฝ่ายแท่งกราวด์', 'email' => 'anusorn.tr@kumwell.com'],
            ],
        ];

        foreach ($deptList as $deptCode) {
            $staffs = $fallbackDirectory[$deptCode] ?? $fallbackDirectory['ICT'];
            foreach ($staffs as $s) {
                $recipients[] = [
                    'id' => uniqid(),
                    'emp_code' => $s['emp_code'],
                    'name' => $s['name'],
                    'position' => $s['position'],
                    'department' => $deptCode,
                    'email' => $s['email'],
                    'is_acknowledged' => false,
                    'acknowledged_at' => null,
                    'acknowledgment_note' => null,
                    'ip_address' => null,
                ];
            }
        }

        return $recipients;
    }

    /**
     * ตรวจสอบความพร้อมของฐานข้อมูล ถ้ายังไม่มีข้อมูลให้ seed อัตโนมัติ
     */
    protected function ensureDatabaseInitialized(): void
    {
        if (self::$isInitialized) {
            return;
        }
        self::$isInitialized = true;

        if (Schema::hasTable('document_distributions') && DocumentDistribution::count() === 0) {
            \Illuminate\Support\Facades\Artisan::call('db:seed', [
                '--class' => 'DocumentAndDistributionSeeder',
                '--force' => true,
            ]);
        }
    }

    protected function loadRecords(): array
    {
        if (!file_exists($this->storagePath)) {
            return [];
        }
        $data = json_decode(file_get_contents($this->storagePath), true);
        return is_array($data) ? $data : [];
    }

    protected function saveRecords(array $records): void
    {
        file_put_contents($this->storagePath, json_encode(array_values($records), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
