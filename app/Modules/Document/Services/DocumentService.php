<?php

namespace App\Modules\Document\Services;

use App\Modules\Document\Models\Document;

class DocumentService
{
    /**
     * Get all documents with optional filters (from Database)
     */
    public function getDocuments(array $filters = []): array
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('documents')) {
            $dbDocs = \Illuminate\Support\Facades\DB::table('documents')->get();
            $docs = $dbDocs->map(fn($d) => (array)$d)->toArray();
        } else {
            $docs = [];
        }

        if (!empty($filters['search'])) {
            $keyword = mb_strtolower($filters['search']);
            $docs = array_filter($docs, function ($doc) use ($keyword) {
                return str_contains(mb_strtolower($doc['document_code'] ?? ''), $keyword)
                    || str_contains(mb_strtolower($doc['title'] ?? ''), $keyword)
                    || str_contains(mb_strtolower($doc['owner'] ?? ''), $keyword)
                    || str_contains(mb_strtolower($doc['department'] ?? ''), $keyword);
            });
        }

        if (!empty($filters['department']) && $filters['department'] !== 'ทั้งหมด') {
            $deptFilter = mb_strtolower($filters['department']);
            $docs = array_filter($docs, function ($doc) use ($deptFilter) {
                return str_contains(mb_strtolower($doc['department'] ?? ''), $deptFilter);
            });
        }

        if (!empty($filters['type']) && $filters['type'] !== 'ทั้งหมด') {
            $typeFilter = mb_strtolower($filters['type']);
            $docs = array_filter($docs, function ($doc) use ($typeFilter) {
                return str_contains(mb_strtolower($doc['type'] ?? ''), $typeFilter)
                    || str_contains(mb_strtolower($doc['type_code'] ?? ''), $typeFilter);
            });
        }

        if (!empty($filters['factory']) && $filters['factory'] !== 'ทั้งหมด') {
            $facFilter = mb_strtolower($filters['factory']);
            $docs = array_filter($docs, function ($doc) use ($facFilter) {
                return str_contains(mb_strtolower($doc['factory'] ?? ''), $facFilter);
            });
        }

        if (!empty($filters['status']) && $filters['status'] !== 'ทั้งหมด') {
            $docs = array_filter($docs, fn($doc) => ($doc['status'] ?? '') === $filters['status']);
        }

        return array_values($docs);
    }

    /**
     * Get single document by ID
     */
    public function findById(int|string $id): ?array
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('documents')) {
            $doc = \Illuminate\Support\Facades\DB::table('documents')
                ->where('id', is_numeric($id) ? (int)$id : 0)
                ->orWhere('document_code', $id)
                ->orWhere('code', $id)
                ->first();
            if ($doc) {
                return (array)$doc;
            }
        }

        return null;
    }

    /**
     * Get effective documents only
     */
    public function getEffectiveDocuments(): array
    {
        return $this->getDocuments(['status' => 'Effective']);
    }

    /**
     * Get latest revised documents
     */
    public function getLatestRevisions(): array
    {
        return array_slice($this->getDocuments(), 0, 5);
    }

    /**
     * ดำเนินการ Revision Control และปรับสถานะเอกสาร Rev เก่าเป็น Obsolete / Superseded โดยอัตโนมัติ
     * เมื่อคำขอ DAR ผ่านการอนุมัติ Step 3 (CEO Approve) หรือเมื่อมีการลงทะเบียนเอกสารฉบับแก้ไขใหม่
     */
    public function handleDarApproval(array $darRecord): array
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('documents')) {
            return ['success' => false, 'message' => 'ตาราง documents ไม่พร้อมใช้งาน'];
        }

        $docCode = trim($darRecord['doc_code'] ?? '');
        $docName = trim($darRecord['doc_name'] ?? '');
        $rawRev = trim($darRecord['rev_no'] ?? '');
        $newRev = (!empty($rawRev) && $rawRev !== '-') ? $rawRev : '00';
        $actionType = $darRecord['action_type'] ?? '';
        $darNo = $darRecord['dar_no'] ?? '-';
        $department = $darRecord['department'] ?? 'DCC';
        $docType = $darRecord['doc_type'] ?? 'PR';
        $docTypeFull = $darRecord['doc_type_full'] ?? 'Procedure (PR)';
        $effectiveDate = $darRecord['target_effective_date'] ?? date('d/m/Y');
        $requesterName = $darRecord['requester_name'] ?? 'ผู้จัดทำเอกสาร';
        $changeDesc = $darRecord['change_description'] ?? ($darRecord['remark'] ?? '');
        $fileName = $darRecord['file_name'] ?? null;
        $fileSize = $darRecord['file_size'] ?? '2.5 MB';
        $now = date('d/m/Y H:i');

        $isCancellation = str_contains($actionType, 'ยกเลิก');
        $supersededCount = 0;

        // 1. กรณีขอยกเลิกเอกสาร (Cancellation / Obsolete)
        if ($isCancellation) {
            $updated = \Illuminate\Support\Facades\DB::table('documents')
                ->where(function ($q) use ($docCode) {
                    $q->where('document_code', $docCode)
                      ->orWhere('code', $docCode);
                })
                ->where('status', 'not like', '%ยกเลิก%')
                ->update([
                    'status' => 'ยกเลิกแล้ว (Obsolete)',
                    'badge' => 'danger',
                    'is_current_version' => 0,
                    'obsolete_date' => $now,
                    'cancellation_reason' => $changeDesc ?: ("ยกเลิกตามคำขอ DAR No. " . $darNo),
                    'superseded_by_dar' => $darNo,
                    'updated_at' => now(),
                ]);

            return [
                'success' => true,
                'action' => 'cancelled',
                'affected' => $updated,
                'message' => "ปรับสถานะเอกสาร {$docCode} เป็น 'ยกเลิกแล้ว (Obsolete)' เรียบร้อยแล้ว",
            ];
        }

        // 2. กรณีขอขึ้นทะเบียนใหม่ หรือ ขอปรับปรุงแก้ไขเอกสาร (Revise -> Auto-supersede previous revs!)
        // ค้นหาเอกสารฉบับเดิมที่มีใน Master List (Rev เก่ากว่า หรือ Rev อื่นที่ไม่ใช่ Rev ใหม่)
        $previousDocs = \Illuminate\Support\Facades\DB::table('documents')
            ->where(function ($q) use ($docCode) {
                $q->where('document_code', $docCode)
                  ->orWhere('code', $docCode);
            })
            ->where('rev', '!=', $newRev)
            ->where('status', 'not like', '%ยกเลิก%')
            ->get();

        foreach ($previousDocs as $prevDoc) {
            \Illuminate\Support\Facades\DB::table('documents')
                ->where('id', $prevDoc->id)
                ->update([
                    'status' => 'ยกเลิกแล้ว (Superseded)',
                    'badge' => 'danger',
                    'is_current_version' => 0,
                    'superseded_by_rev' => $newRev,
                    'superseded_by_dar' => $darNo,
                    'obsolete_date' => $now,
                    'cancellation_reason' => "ยกเลิกอัตโนมัติเนื่องจากประกาศใช้เอกสารฉบับแก้ไขใหม่ Rev.{$newRev} (ตาม DAR No. {$darNo})",
                    'updated_at' => now(),
                ]);
            $supersededCount++;
        }

        // 3. นำเอกสารฉบับใหม่ (New Revision) บันทึก/ขึ้นทะเบียนเข้าสู่ Master List (documents table)
        $thaiDate = $this->formatThaiDate($effectiveDate);
        \Illuminate\Support\Facades\DB::table('documents')->updateOrInsert(
            [
                'document_code' => $docCode,
                'rev' => $newRev,
            ],
            [
                'code' => $docCode,
                'title' => $docName,
                'type' => $docTypeFull,
                'type_code' => $docType,
                'current_version' => number_format((float)intval($newRev), 1),
                'effective_date' => $effectiveDate,
                'thai_date' => $thaiDate,
                'department' => $department,
                'dept' => $department,
                'dept_code' => strtolower($department),
                'badge' => 'primary',
                'status' => 'ขึ้นทะเบียนแล้ว',
                'is_current_version' => 1,
                'superseded_by_rev' => null,
                'superseded_by_dar' => null,
                'obsolete_date' => null,
                'cancellation_reason' => null,
                'dar_no' => $darNo,
                'author' => $requesterName,
                'approver' => 'คุณธวัชชัย วรวงศ์ (CEO - อนุมัติประกาศใช้)',
                'standard' => $darRecord['related_qms_code'] ?? 'ISO 9001:2026',
                'file_name' => $fileName ?: ($docCode . '-Rev' . $newRev . '.pdf'),
                'file_size' => $fileSize,
                'file_url' => !empty($darRecord['file_url']) ? (parse_url($darRecord['file_url'], PHP_URL_PATH) ?: $darRecord['file_url']) : null,
                'description' => $changeDesc ?: "ขึ้นทะเบียนประกาศใช้เอกสารฉบับแก้ไข Rev.{$newRev} ตามคำขอ DAR No. {$darNo}",
                'updated_at' => now(),
            ]
        );

        // 4. บันทึก/อัปเดตแคมเปญการแจกจ่าย (Distribution) ให้สอดคล้องกัน
        if (\Illuminate\Support\Facades\Schema::hasTable('document_distributions')) {
            $cleanRev = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', (string) $newRev);
            \Illuminate\Support\Facades\DB::table('document_distributions')
                ->where(function ($q) use ($docCode) {
                    $q->where('document_code', $docCode)
                      ->orWhere('raw_code', $docCode);
                })
                ->where('version', '!=', $newRev)
                ->where('status', '!=', 'Superseded')
                ->update([
                    'status' => 'Superseded',
                    'notes' => \Illuminate\Support\Facades\DB::raw("CONCAT(COALESCE(notes, ''), ' [แทนที่ด้วยฉบับแก้ไข Rev." . addslashes($cleanRev) . " แล้ว]')"),
                    'updated_at' => now(),
                ]);
        }

        return [
            'success' => true,
            'action' => 'published_and_superseded',
            'doc_code' => $docCode,
            'new_rev' => $newRev,
            'superseded_count' => $supersededCount,
            'message' => "ประกาศใช้ {$docCode} Rev.{$newRev} สำเร็จ และปรับสถานะฉบับก่อนหน้าจำนวน {$supersededCount} ฉบับเป็น 'ยกเลิกแล้ว (Superseded)' โดยอัตโนมัติ",
        ];
    }

    /**
     * แปลงวันที่เป็นฟอร์แมตภาษาไทย เช่น 10 พ.ย. 2569
     */
    public function formatThaiDate(string $dateStr): string
    {
        $thaiMonths = [
            1 => 'ม.ค.', 2 => 'ก.พ.', 3 => 'มี.ค.', 4 => 'เม.ย.',
            5 => 'พ.ค.', 6 => 'มิ.ย.', 7 => 'ก.ค.', 8 => 'ส.ค.',
            9 => 'ก.ย.', 10 => 'ต.ค.', 11 => 'พ.ย.', 12 => 'ธ.ค.'
        ];

        try {
            $ts = strtotime(str_replace('/', '-', $dateStr));
            if (!$ts) {
                return $dateStr;
            }
            $d = date('j', $ts);
            $m = (int)date('n', $ts);
            $y = (int)date('Y', $ts) + 543;
            return sprintf('%02d %s %d', $d, $thaiMonths[$m] ?? '', $y);
        } catch (\Throwable $e) {
            return $dateStr;
        }
    }
}
