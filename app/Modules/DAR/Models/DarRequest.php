<?php

namespace App\Modules\DAR\Models;

use Illuminate\Database\Eloquent\Model;

class DarRequest extends Model
{
    protected $table = 'dar_requests';

    protected $fillable = [
        'dar_no',
        'request_type', // new, revise, cancel
        'document_code',
        'document_title',
        'department',
        'factory',
        'reason',
        'description',
        'urgency', // normal, urgent
        'status', // draft, pending_dept, pending_qmr, pending_dcc, approved, rejected
        'requester_name',
        'requester_id',
        'current_step',
        'submitted_at',
    ];

    /**
     * Mock DAR requests for UI presentation
     */
    public static function getMockRequests(): array
    {
        return [
            [
                'id' => 1,
                'dar_no' => 'DAR-2026-0042',
                'request_type' => 'Revise',
                'request_type_label' => 'ขอแก้ไข',
                'badge' => 'warning',
                'document_code' => 'WI-QA-001',
                'document_title' => 'ขั้นตอนการตรวจสอบคุณภาพชิ้นงานฉีดพลาสติกขั้นต้น',
                'department' => 'QA',
                'factory' => 'โรงงาน 1 (ฉะเชิงเทรา)',
                'reason' => 'ปรับปรุงขั้นตอนการสุ่มตรวจตามข้อกำหนดลูกค้าใหม่ (Customer Audit Finding 2026)',
                'urgency' => 'Normal',
                'status' => 'Pending Review',
                'status_label' => 'รอ ผจก. แผนก ทบทวน',
                'status_badge' => 'warning',
                'current_step' => 'Dept Head Review',
                'requester_name' => 'สมชาย รักดี',
                'created_at' => '2026-03-28 09:30',
            ],
            [
                'id' => 2,
                'dar_no' => 'DAR-2026-0041',
                'request_type' => 'New',
                'request_type_label' => 'ขอจัดทำใหม่',
                'badge' => 'info',
                'document_code' => 'SOP-ENG-015',
                'document_title' => 'ขั้นตอนการควบคุมพารามิเตอร์เครื่องพิมพ์ 3 มิติสำหรับแม่พิมพ์ต้นแบบ',
                'department' => 'Engineering',
                'factory' => 'โรงงาน 2 (ชลบุรี)',
                'reason' => 'เพิ่มเทคโนโลยี Rapid Prototyping ใหม่ในกระบวนการ R&D',
                'urgency' => 'Urgent',
                'status' => 'Pending QMR',
                'status_label' => 'รอ QMR อนุมัติ',
                'status_badge' => 'primary',
                'current_step' => 'QMR Approval',
                'requester_name' => 'ธีรพงษ์ ยอดแก้ว',
                'created_at' => '2026-03-27 14:15',
            ],
            [
                'id' => 3,
                'dar_no' => 'DAR-2026-0039',
                'request_type' => 'Cancel',
                'request_type_label' => 'ขอยกเลิก',
                'badge' => 'danger',
                'document_code' => 'FM-HR-007',
                'document_title' => 'ใบลงเวลาทำงานกะดึกแบบกระดาษ (Paper Timesheet)',
                'department' => 'HR',
                'factory' => 'ทุกโรงงาน',
                'reason' => 'เปลี่ยนไปใช้ระบบสแกนใบหน้าและแอปพลิเคชัน Mobile Time Attendance 100%',
                'urgency' => 'Normal',
                'status' => 'Approved',
                'status_label' => 'อนุมัติเรียบร้อย',
                'status_badge' => 'success',
                'current_step' => 'DCC Distribution Completed',
                'requester_name' => 'กาญจนา นวลตา',
                'created_at' => '2026-03-20 11:00',
            ],
            [
                'id' => 4,
                'dar_no' => 'DAR-2026-0038',
                'request_type' => 'Revise',
                'request_type_label' => 'ขอแก้ไข',
                'badge' => 'warning',
                'document_code' => 'SOP-PROD-004',
                'document_title' => 'ระเบียบปฏิบัติการตั้งค่าแม่พิมพ์และความปลอดภัยของเครื่องฉีด',
                'department' => 'Production',
                'factory' => 'โรงงาน 1 (ฉะเชิงเทรา)',
                'reason' => 'เพิ่ม Checklist ความปลอดภัยก่อนเริ่มเดินเครื่องรอบกะ',
                'urgency' => 'Normal',
                'status' => 'Pending DCC',
                'status_label' => 'รอ DCC ประกาศใช้',
                'status_badge' => 'info',
                'current_step' => 'DCC Issuance',
                'requester_name' => 'วิชัย มีทรัพย์',
                'created_at' => '2026-03-18 16:45',
            ],
        ];
    }
}
