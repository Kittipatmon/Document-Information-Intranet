<?php

namespace App\Modules\Approval\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalStep extends Model
{
    protected $table = 'approval_steps';

    protected $fillable = [
        'dar_id',
        'step_order',
        'step_name',
        'approver_role',
        'approver_id',
        'approver_name',
        'status', // pending, approved, rejected, returned
        'comment',
        'action_date',
    ];

    /**
     * Get mock approval queue items for UI presentation
     */
    public static function getMockApprovals(): array
    {
        return [
            [
                'id' => 1,
                'dar_no' => 'DAR-2026-0042',
                'doc_code' => 'WI-QA-001',
                'title' => 'ขั้นตอนการตรวจสอบคุณภาพชิ้นงานฉีดพลาสติกขั้นต้น',
                'type' => 'Revise',
                'department' => 'QA',
                'requester' => 'สมชาย รักดี',
                'step' => 'ทบทวนโดยผู้จัดการแผนก (Dept Head)',
                'days_waiting' => 1,
                'status' => 'Pending',
                'urgency' => 'Normal',
            ],
            [
                'id' => 2,
                'dar_no' => 'DAR-2026-0041',
                'doc_code' => 'SOP-ENG-015',
                'title' => 'ขั้นตอนการควบคุมพารามิเตอร์เครื่องพิมพ์ 3 มิติสำหรับแม่พิมพ์ต้นแบบ',
                'type' => 'New',
                'department' => 'Engineering',
                'requester' => 'ธีรพงษ์ ยอดแก้ว',
                'step' => 'อนุมัติโดยตัวแทนฝ่ายบริหาร (QMR)',
                'days_waiting' => 2,
                'status' => 'Pending',
                'urgency' => 'Urgent',
            ],
            [
                'id' => 3,
                'dar_no' => 'DAR-2026-0038',
                'doc_code' => 'SOP-PROD-004',
                'title' => 'ระเบียบปฏิบัติการตั้งค่าแม่พิมพ์และความปลอดภัยของเครื่องฉีด',
                'type' => 'Revise',
                'department' => 'Production',
                'requester' => 'วิชัย มีทรัพย์',
                'step' => 'ตรวจสอบและลงทะเบียนโดย DCC',
                'days_waiting' => 3,
                'status' => 'Pending',
                'urgency' => 'Normal',
            ],
        ];
    }
}
