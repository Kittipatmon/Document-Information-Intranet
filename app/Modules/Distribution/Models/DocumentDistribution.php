<?php

namespace App\Modules\Distribution\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Distribution\Services\DistributionService;

class DocumentDistribution extends Model
{
    protected $table = 'document_distributions';

    protected $fillable = [
        'dist_code',
        'dar_id',
        'dar_no',
        'document_code',
        'raw_code',
        'title',
        'version',
        'structured_name',
        'folder_path',
        'owner_department',
        'target_departments',
        'is_auditor_related',
        'distributed_date',
        'distributed_by',
        'notes',
        'status',
    ];

    protected $casts = [
        'target_departments' => 'array',
        'is_auditor_related' => 'boolean',
    ];

    /**
     * ความสัมพันธ์กับผู้รับการแจกจ่าย (Recipients)
     */
    public function recipients(): HasMany
    {
        return $this->hasMany(DistributionRecipient::class, 'distribution_id');
    }

    /**
     * แปลงข้อมูลให้อยู่ในรูปแบบ array ที่สมบูรณ์สำหรับ Blade template
     */
    public function toDetailedArray(): array
    {
        $recipientsList = $this->recipients->map(function ($r) {
            return [
                'id' => $r->recipient_uid ?: (string)$r->id,
                'db_id' => $r->id,
                'emp_code' => $r->emp_code,
                'name' => $r->name,
                'position' => $r->position,
                'department' => $r->department,
                'email' => $r->email,
                'is_acknowledged' => (bool)$r->is_acknowledged,
                'acknowledged_at' => $r->acknowledged_at,
                'acknowledgment_note' => $r->acknowledgment_note,
                'ip_address' => $r->ip_address,
                'last_reminder_at' => $r->last_reminder_at,
                'reminder_count' => (int)$r->reminder_count,
            ];
        })->toArray();

        $total = count($recipientsList);
        $ackCount = 0;
        foreach ($recipientsList as $rec) {
            if (!empty($rec['is_acknowledged'])) {
                $ackCount++;
            }
        }

        $ackRate = $total > 0 ? round(($ackCount / $total) * 100, 1) : 0;
        $isCompleted = ($total > 0 && $ackCount === $total);

        // โครงสร้างชื่อ AAA-BBB-CCC
        $parsed = DistributionService::parseDocumentStructure(
            $this->document_code ?: ($this->raw_code ?: 'DOC-001'),
            $this->version ?: 'Rev.00',
            $this->title ?: 'เอกสารควบคุมคุณภาพ',
            '',
            $this->owner_department ?: 'GEN'
        );

        return [
            'id' => $this->dist_code ?: ('DIST-' . $this->id),
            'db_id' => $this->id,
            'dar_id' => $this->dar_id,
            'dar_no' => $this->dar_no ?: '-',
            'document_code' => $this->document_code ?: $parsed['code_prefix'],
            'raw_code' => $this->raw_code ?: $this->document_code,
            'parsed' => $parsed,
            'title' => $this->title,
            'version' => $this->version,
            'structured_name' => $this->structured_name ?: $parsed['structured_name'],
            'folder_path' => $this->folder_path ?: $parsed['folder_path'],
            'owner_department' => $this->owner_department,
            'target_departments' => (array)($this->target_departments ?? []),
            'is_auditor_related' => (bool)$this->is_auditor_related,
            'distributed_date' => $this->distributed_date,
            'distributed_by' => $this->distributed_by,
            'notes' => $this->notes,
            'total_recipients' => $total,
            'acknowledged_count' => $ackCount,
            'pending_count' => $total - $ackCount,
            'ack_rate' => $ackRate,
            'is_fully_acknowledged' => $isCompleted,
            'status' => $isCompleted ? 'Completed' : 'In Progress',
            'status_label' => $isCompleted ? 'รับทราบครบ 100%' : 'กำลังดำเนินการรับทราบ',
            'recipients' => $recipientsList,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : date('Y-m-d H:i:s'),
        ];
    }
}

