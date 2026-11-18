<?php

namespace App\Modules\Audit\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'user_name',
        'role',
        'department',
        'factory',
        'action', // CREATE, UPDATE, DELETE, LOGIN, LOGOUT, APPROVE, REJECT, DOWNLOAD, DISTRIBUTE
        'module', // Document, DAR, Approval, Distribution, QMS, Auth, Admin
        'target_type',
        'target_id',
        'document_code',
        'description',
        'changes', // JSON: [{field, old, new}]
        'deleted_files', // JSON: [{name, size, type}]
        'file_count',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'changes' => 'array',
        'deleted_files' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get rich mock audit logs for UI demonstration
     */
    public static function getMockLogs(): array
    {
        return [
            [
                'id' => 1,
                'created_at' => '2026-10-05 14:15:22',
                'user_name' => 'วิชัย มีทรัพย์',
                'role' => 'Dept Head (Production)',
                'department' => 'Production',
                'factory' => 'โรงงาน 1 (ฉะเชิงเทรา)',
                'action' => 'UPDATE',
                'action_badge' => 'info',
                'module' => 'Document',
                'target_type' => 'Document SOP',
                'target_id' => 'DOC-004',
                'document_code' => 'SOP-PROD-004',
                'description' => 'แก้ไขข้อมูลขั้นตอนการทำงานและระยะเวลาทบทวนเอกสาร',
                'file_count' => 0,
                'changes' => [
                    [
                        'field' => 'ชื่อเอกสาร (Title)',
                        'old' => 'ระเบียบปฏิบัติการตั้งค่าแม่พิมพ์เครื่องฉีด',
                        'new' => 'ระเบียบปฏิบัติการตั้งค่าแม่พิมพ์และความปลอดภัยของเครื่องฉีด'
                    ],
                    [
                        'field' => 'รอบการทบทวน (Review Cycle)',
                        'old' => '2 ปี',
                        'new' => '1 ปี (ตามข้อกำหนด IATF 16949 ใหม่)'
                    ],
                    [
                        'field' => 'ระดับชั้นความลับ (Confidentiality)',
                        'old' => 'Internal Use',
                        'new' => 'Confidential (ห้ามเผยแพร่ภายนอก)'
                    ],
                    [
                        'field' => 'ผู้จัดการรับผิดชอบ',
                        'old' => 'สมเกียรติ มั่นคง',
                        'new' => 'วิชัย มีทรัพย์'
                    ]
                ],
                'deleted_files' => [],
                'ip_address' => '192.168.1.104',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/129.0',
            ],
            [
                'id' => 2,
                'created_at' => '2026-10-05 13:40:10',
                'user_name' => 'ประสิทธิ์ เกียรติคุณ',
                'role' => 'QMR Officer',
                'department' => 'QMS',
                'factory' => 'สำนักงานใหญ่',
                'action' => 'DELETE',
                'action_badge' => 'danger',
                'module' => 'Document',
                'target_type' => 'Draft Revisions & Attachments',
                'target_id' => 'DOC-OLD-089',
                'document_code' => 'WI-QA-089 (ยกเลิก)',
                'description' => 'ลบฉบับร่างที่หมดอายุและไฟล์แบบแปลนเก่าที่ไม่ได้ใช้งาน (ลบ 3 ไฟล์)',
                'file_count' => 3,
                'changes' => [],
                'deleted_files' => [
                    ['name' => 'Mold_Inspection_Drawing_v1.dwg', 'size' => '14.8 MB', 'type' => 'CAD Drawing'],
                    ['name' => 'Quality_Checklist_Old_2024.xlsx', 'size' => '420 KB', 'type' => 'Excel Sheet'],
                    ['name' => 'Scan_Draft_Spec_Signed.pdf', 'size' => '3.2 MB', 'type' => 'PDF Document']
                ],
                'ip_address' => '192.168.1.10',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/129.0',
            ],
            [
                'id' => 3,
                'created_at' => '2026-10-05 11:25:00',
                'user_name' => 'สมชาย รักดี',
                'role' => 'QA Engineer',
                'department' => 'QA',
                'factory' => 'โรงงาน 1 (ฉะเชิงเทรา)',
                'action' => 'CREATE',
                'action_badge' => 'success',
                'module' => 'DAR',
                'target_type' => 'DAR Request',
                'target_id' => 'DAR-2026-0042',
                'document_code' => 'WI-QA-001',
                'description' => 'สร้างคำขอแก้ไขเอกสาร DAR-2026-0042 พร้อมแนบไฟล์ต้นฉบับ 2 ไฟล์',
                'file_count' => 2,
                'changes' => [],
                'deleted_files' => [],
                'attached_files' => [
                    ['name' => 'WI-QA-001-Draft-Rev3.docx', 'size' => '2.1 MB'],
                    ['name' => 'Customer_Audit_Finding_2026.pdf', 'size' => '850 KB']
                ],
                'ip_address' => '192.168.1.55',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/129.0',
            ],
            [
                'id' => 4,
                'created_at' => '2026-10-05 08:30:15',
                'user_name' => 'กาญจนา นวลตา',
                'role' => 'DCC Officer',
                'department' => 'DCC',
                'factory' => 'สำนักงานใหญ่',
                'action' => 'LOGIN',
                'action_badge' => 'primary',
                'module' => 'Auth',
                'target_type' => 'User Session',
                'target_id' => 'SESS-881923',
                'document_code' => '-',
                'description' => 'เข้าสู่ระบบสำเร็จ (Two-Factor Authentication Passed)',
                'file_count' => 0,
                'changes' => [],
                'deleted_files' => [],
                'ip_address' => '192.168.1.20',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/129.0',
            ],
            [
                'id' => 5,
                'created_at' => '2026-10-04 17:35:40',
                'user_name' => 'สมศักดิ์ ชัยชนะ',
                'role' => 'CEO / Executive',
                'department' => 'Management',
                'factory' => 'สำนักงานใหญ่',
                'action' => 'LOGOUT',
                'action_badge' => 'secondary',
                'module' => 'Auth',
                'target_type' => 'User Session',
                'target_id' => 'SESS-881750',
                'document_code' => '-',
                'description' => 'ออกจากระบบตามปกติ (Session Terminated)',
                'file_count' => 0,
                'changes' => [],
                'deleted_files' => [],
                'ip_address' => '192.168.1.5',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Safari/605.1.15',
            ],
            [
                'id' => 6,
                'created_at' => '2026-10-04 14:20:00',
                'user_name' => 'สมศักดิ์ ชัยชนะ',
                'role' => 'CEO / Executive',
                'department' => 'Management',
                'factory' => 'ทุกโรงงาน',
                'action' => 'APPROVE',
                'action_badge' => 'success',
                'module' => 'Approval',
                'target_type' => 'DAR Approval Step',
                'target_id' => 'DAR-2026-00125',
                'document_code' => 'QM-ALL-001',
                'description' => 'อนุมัติคำขอ DAR-2026-00125 ขั้นตอนการพิจารณาสูงสุดระดับผู้บริหาร',
                'file_count' => 0,
                'changes' => [
                    [
                        'field' => 'สถานะคำขอ (Status)',
                        'old' => 'Pending Executive Approval',
                        'new' => 'Approved (รอประกาศใช้โดย DCC)'
                    ]
                ],
                'deleted_files' => [],
                'ip_address' => '192.168.1.5',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Safari/605.1.15',
            ],
            [
                'id' => 7,
                'created_at' => '2026-10-03 16:45:12',
                'user_name' => 'ธีรพงษ์ ยอดแก้ว',
                'role' => 'Engineer',
                'department' => 'Engineering',
                'factory' => 'โรงงาน 2 (ชลบุรี)',
                'action' => 'DOWNLOAD',
                'action_badge' => 'dark',
                'module' => 'Document',
                'target_type' => 'Controlled Document Copy',
                'target_id' => 'DOC-ENG-008',
                'document_code' => 'SOP-ENG-008',
                'description' => 'ดาวน์โหลดสำเนาควบคุม PDF พร้อมพิมพ์ Watermark (รหัสพนักงาน: EMP-0419)',
                'file_count' => 1,
                'changes' => [],
                'deleted_files' => [],
                'ip_address' => '192.168.2.18',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Edge/129.0',
            ],
            [
                'id' => 8,
                'created_at' => '2026-10-02 09:10:00',
                'user_name' => 'กาญจนา นวลตา',
                'role' => 'DCC Officer',
                'department' => 'DCC',
                'factory' => 'สำนักงานใหญ่',
                'action' => 'DISTRIBUTE',
                'action_badge' => 'warning',
                'module' => 'Distribution',
                'target_type' => 'Document Distribution',
                'target_id' => 'DIST-2026-009',
                'document_code' => 'WI-QA-001 Rev 3.0',
                'description' => 'แจกจ่ายเอกสารฉบับบังคับใช้ให้แก่ 3 แผนก (QA, Production, Warehouse) รวม 45 คน',
                'file_count' => 1,
                'changes' => [],
                'deleted_files' => [],
                'ip_address' => '192.168.1.20',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/129.0',
            ]
        ];
    }
}
