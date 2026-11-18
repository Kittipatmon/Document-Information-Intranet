<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * เพิ่มข้อมูล roles ใน appkml_qms และผูกสิทธิ์ให้กับ user จาก appkum_user
     */
    public function run(): void
    {
        $rolesData = [
            [
                'name' => 'Admin (ผู้ดูแลระบบ)',
                'slug' => 'admin',
                'description' => 'มีสิทธิ์เต็มทุกส่วนในระบบ จัดการผู้ใช้งาน กำหนดสิทธิ์ และตั้งค่าระบบทั้งหมด',
                'color' => 'danger',
                'icon' => 'ti tabler-shield-lock',
                'permissions' => ['all', 'admin', 'manage_users', 'manage_roles', 'manage_departments', 'manage_workflow', 'audit_log'],
            ],
            [
                'name' => 'Editor (ผู้จัดทำเอกสาร)',
                'slug' => 'editor',
                'description' => 'มีสิทธิ์ยื่นคำขอขึ้นทะเบียนเอกสารใหม่ (DAR), แก้ไขเอกสาร, และติดตามสถานะคำขอของตนเอง',
                'color' => 'info',
                'icon' => 'ti tabler-edit',
                'permissions' => ['dar_create', 'dar_edit', 'dar_view_my', 'doc_view'],
            ],
            [
                'name' => 'Viewer (ผู้เข้าชม/อ่านเอกสาร)',
                'slug' => 'viewer',
                'description' => 'มีสิทธิ์สืบค้นและอ่านเอกสารฉบับมีผลบังคับใช้ (Master List) และรับทราบการแจกจ่ายเอกสาร',
                'color' => 'success',
                'icon' => 'ti tabler-eye',
                'permissions' => ['doc_view', 'doc_search', 'ack_view'],
            ],
            [
                'name' => 'Approver (ผู้ทบทวนและอนุมัติ)',
                'slug' => 'approver',
                'description' => 'มีสิทธิ์พิจารณาทบทวน อนุมัติ ส่งกลับแก้ไข หรือปฏิเสธคำขอ DAR, ข้อมูลเครื่องมือวัด และเอกสารที่เกี่ยวข้อง',
                'color' => 'warning',
                'icon' => 'ti tabler-circle-check',
                'permissions' => ['approval_view', 'approval_action', 'doc_view'],
            ],
            [
                'name' => 'DCC Controller (ผู้ควบคุมเอกสาร)',
                'slug' => 'dcc',
                'description' => 'เจ้าหน้าที่ควบคุมเอกสารสารสนเทศกลาง ออกรหัสเอกสาร ทบทวน DAR และแจกจ่ายเอกสารควบคุม',
                'color' => 'primary',
                'icon' => 'ti tabler-file-certificate',
                'permissions' => ['dcc_control', 'dar_review', 'distribution_manage', 'doc_view'],
            ],
            [
                'name' => 'Auditor (ผู้ตรวจประเมิน)',
                'slug' => 'auditor',
                'description' => 'ผู้ตรวจประเมินคุณภาพภายใน มีสิทธิ์ตรวจสอบ Audit Trail & Diff Log, รายงาน และประวัติเอกสาร',
                'color' => 'dark',
                'icon' => 'ti tabler-clipboard-check',
                'permissions' => ['audit_view', 'reports_view', 'doc_view'],
            ],
        ];

        $roleModels = [];
        foreach ($rolesData as $item) {
            $roleModels[$item['slug']] = Role::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'color' => $item['color'],
                    'icon' => $item['icon'],
                    'permissions' => $item['permissions'],
                    'status' => 'active',
                ]
            );
        }

        // ผูกสิทธิ์พนักงานจากฐานข้อมูล appkum_user.employees
        try {
            $employees = DB::connection('userkmlnew')->table('employees')->take(60)->get();

            foreach ($employees as $idx => $emp) {
                $targetRole = 'viewer';

                // กำหนด Role ตามเงื่อนไขตัวอย่าง
                if ($emp->emp_code === 'SYS-001' || $emp->emp_code === '11668' || $emp->role === 'admin') {
                    $targetRole = 'admin';
                } elseif ($idx % 5 === 0) {
                    $targetRole = 'approver';
                } elseif ($idx % 3 === 0) {
                    $targetRole = 'editor';
                } elseif ($idx % 7 === 0) {
                    $targetRole = 'dcc';
                } elseif ($idx % 11 === 0) {
                    $targetRole = 'auditor';
                }

                $roleObj = $roleModels[$targetRole] ?? $roleModels['viewer'];

                UserRole::updateOrCreate(
                    ['emp_id' => $emp->id],
                    [
                        'emp_code' => $emp->emp_code,
                        'role_id' => $roleObj->id,
                        'role_code' => $roleObj->slug,
                        'assigned_by' => 'System Initializer',
                        'notes' => 'สิทธิ์เริ่มต้นจากการเชื่อมต่อระบบ appkum_user',
                    ]
                );
            }
        } catch (\Exception $e) {
            // กรณี connection ขัดข้องให้ข้าม
        }
    }
}
