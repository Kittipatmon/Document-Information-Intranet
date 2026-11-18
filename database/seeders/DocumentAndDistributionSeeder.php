<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Modules\Distribution\Models\DocumentDistribution;
use App\Modules\Distribution\Models\DistributionRecipient;
use App\Modules\Document\Models\Document;
use App\Modules\DAR\Models\DarRequest;

class DocumentAndDistributionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Documents (Master List 20 รายการ)
        $this->seedDocuments();

        // 2. Seed DAR Requests (คำขอขึ้นทะเบียน 5 รายการ)
        $this->seedDarRequests();

        // 3. Seed Document Distributions & Recipients (การแจกจ่าย 12 รายการ)
        $this->seedDistributions();
    }

    protected function seedDocuments(): void
    {
        if (DB::table('documents')->count() > 0) {
            return;
        }

        $ctrl = app(\App\Http\Controllers\pages\FrontController::class);
        $docs = $ctrl->getRegisteredDocuments();

        foreach ($docs as $d) {
            DB::table('documents')->insert([
                'id' => $d['id'],
                'document_code' => $d['code'] ?? 'DOC-' . $d['id'],
                'code' => $d['code'] ?? 'DOC-' . $d['id'],
                'title' => $d['title'],
                'type' => $d['type'] ?? 'Procedure (PR)',
                'type_code' => $d['type_code'] ?? 'PR',
                'rev' => $d['rev'] ?? '00',
                'current_version' => $d['rev'] ?? '00',
                'effective_date' => $d['effective_date'] ?? null,
                'thai_date' => $d['thai_date'] ?? null,
                'dept' => $d['dept'] ?? 'DCC',
                'department' => $d['dept'] ?? 'DCC',
                'dept_code' => $d['dept_code'] ?? 'dcc',
                'factory' => $d['factory'] ?? 'สำนักงานใหญ่',
                'badge' => $d['badge'] ?? 'primary',
                'status' => $d['status'] ?? 'ขึ้นทะเบียนแล้ว',
                'author' => $d['author'] ?? 'เจ้าหน้าที่ควบคุมเอกสาร (DCC)',
                'approver' => $d['approver'] ?? 'ตัวแทนฝ่ายบริหาร (QMR)',
                'standard' => $d['standard'] ?? 'ISO 9001:2026',
                'pages' => $d['pages'] ?? 1,
                'file_name' => $d['file_name'] ?? ($d['code'] . '.pdf'),
                'file_size' => $d['file_size'] ?? '2.5 MB',
                'file_url' => '/assets/pdf/' . ($d['file_name'] ?? ($d['code'] . '.pdf')),
                'storage_location' => '📁 Document System / ' . ($d['type'] ?? 'PR') . ' / ' . ($d['dept'] ?? 'DCC'),
                'description' => $d['description'] ?? '',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    protected function seedDarRequests(): void
    {
        if (DB::table('dar_requests')->count() > 0) {
            return;
        }

        $darJsonPath = storage_path('app/dar_registration_records.json');
        if (file_exists($darJsonPath)) {
            $records = json_decode(file_get_contents($darJsonPath), true) ?: [];
            foreach ($records as $r) {
                DB::table('dar_requests')->insert([
                    'id' => is_numeric($r['id'] ?? null) ? $r['id'] : null,
                    'dar_no' => $r['dar_no'] ?? ('DAR-' . uniqid()),
                    'date_raw' => $r['date_raw'] ?? date('Y-m-d'),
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
                    'target_departments' => isset($r['target_departments']) ? json_encode($r['target_departments'], JSON_UNESCAPED_UNICODE) : null,
                    'distribution_checkpoint_passed' => !empty($r['distribution_checkpoint_passed']),
                    'workflow_history' => isset($r['workflow_history']) ? json_encode($r['workflow_history'], JSON_UNESCAPED_UNICODE) : null,
                    'distribution_notes' => $r['distribution_notes'] ?? null,
                    'additional_emails' => $r['additional_emails'] ?? null,
                    'notify_email' => $r['notify_email'] ?? true,
                    'distribution_set_by' => $r['distribution_set_by'] ?? null,
                    'distribution_set_at' => $r['distribution_set_at'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    protected function seedDistributions(): void
    {
        if (DB::table('document_distributions')->count() > 0) {
            return;
        }

        $distJsonPath = storage_path('app/document_distribution_records.json');
        if (!file_exists($distJsonPath)) {
            return;
        }

        $records = json_decode(file_get_contents($distJsonPath), true) ?: [];

        foreach ($records as $item) {
            $distCode = $item['id'] ?? ('DIST-' . uniqid());
            
            $distId = DB::table('document_distributions')->insertGetId([
                'dist_code' => $distCode,
                'dar_id' => $item['dar_id'] ?? null,
                'dar_no' => $item['dar_no'] ?? null,
                'document_code' => $item['document_code'] ?? 'DOC-001',
                'raw_code' => $item['raw_code'] ?? ($item['document_code'] ?? 'DOC-001'),
                'title' => $item['title'] ?? 'เอกสารควบคุมคุณภาพ',
                'version' => $item['version'] ?? 'Rev.00',
                'structured_name' => $item['structured_name'] ?? ($item['document_code'] . ' - ' . $item['title']),
                'folder_path' => $item['folder_path'] ?? '',
                'owner_department' => $item['owner_department'] ?? 'QA',
                'target_departments' => json_encode($item['target_departments'] ?? ['QA', 'ICT'], JSON_UNESCAPED_UNICODE),
                'is_auditor_related' => !empty($item['is_auditor_related']),
                'distributed_date' => $item['distributed_date'] ?? date('d/m/Y H:i น.'),
                'distributed_by' => $item['distributed_by'] ?? 'คุณธวัชชัย วรวงศ์ (CEO - ลงนามอนุมัติ STEP 3)',
                'notes' => $item['notes'] ?? null,
                'status' => !empty($item['is_fully_acknowledged']) ? 'Completed' : 'In Progress',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // บันทึกรายชื่อผู้รับการแจกจ่าย (Recipients)
            if (!empty($item['recipients']) && is_array($item['recipients'])) {
                foreach ($item['recipients'] as $rec) {
                    DB::table('distribution_recipients')->insert([
                        'distribution_id' => $distId,
                        'recipient_uid' => $rec['id'] ?? uniqid(),
                        'emp_code' => $rec['emp_code'] ?? '-',
                        'name' => $rec['name'] ?? 'พนักงาน',
                        'position' => $rec['position'] ?? null,
                        'department' => $rec['department'] ?? 'GEN',
                        'email' => $rec['email'] ?? null,
                        'is_acknowledged' => !empty($rec['is_acknowledged']),
                        'acknowledged_at' => $rec['acknowledged_at'] ?? null,
                        'acknowledgment_note' => $rec['acknowledgment_note'] ?? null,
                        'ip_address' => $rec['ip_address'] ?? null,
                        'last_reminder_at' => $rec['last_reminder_at'] ?? null,
                        'reminder_count' => (int)($rec['reminder_count'] ?? 0),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}

