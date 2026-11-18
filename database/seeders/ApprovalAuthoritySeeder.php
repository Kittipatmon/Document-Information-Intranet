<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApprovalAuthority;
use App\Models\User;

class ApprovalAuthoritySeeder extends Seeder
{
    public function run(): void
    {
        $initialApprovers = [
            [
                'emp_id' => 652,
                'emp_code' => '11668',
                'emp_name' => 'กิตติพัฒน์ มานุช',
                'position_title' => 'ตัวแทนฝ่ายบริหารด้านคุณภาพ (QMR) / ผู้จัดการฝ่าย',
                'approval_step' => 'step2_qmr',
                'step_name' => 'Step 2: ผู้จัดการแผนก / QMR',
                'department_scope' => ['ALL'],
                'document_type_scope' => ['ALL'],
                'can_approve' => true,
                'can_reject' => true,
                'can_return' => true,
                'status' => 'active',
                'assigned_by' => 'System Initializer',
                'notes' => 'ผู้อนุมัติหลักระดับ QMR ตรวจสอบความถูกต้องตามระบบ ISO 9001:2026',
            ],
            [
                'emp_id' => 6,
                'emp_code' => 'SYS-001',
                'emp_name' => 'คุณธวัชชัย วรวงศ์ (CEO Approval)',
                'position_title' => 'ประธานเจ้าหน้าที่บริหาร (CEO) / กรรมการผู้จัดการ',
                'approval_step' => 'step3_ceo',
                'step_name' => 'Step 3: ผู้บริหารสูงสุด / CEO',
                'department_scope' => ['ALL'],
                'document_type_scope' => ['ALL'],
                'can_approve' => true,
                'can_reject' => true,
                'can_return' => true,
                'status' => 'active',
                'assigned_by' => 'Board of Directors',
                'notes' => 'ผู้ลงนามอนุมัติประกาศบังคับใช้และแจกจ่ายเอกสารอย่างเป็นทางการ (CEO Step 3)',
            ],
            [
                'emp_id' => 340,
                'emp_code' => '10040',
                'emp_name' => 'ทัศนีย์ น้อยบัว',
                'position_title' => 'เจ้าหน้าที่ควบคุมสารสนเทศเอกสาร (DI Officer)',
                'approval_step' => 'step1_di',
                'step_name' => 'Step 1: เจ้าหน้าที่ DI / ผู้ทบทวน',
                'department_scope' => ['ALL'],
                'document_type_scope' => ['ALL'],
                'can_approve' => true,
                'can_reject' => true,
                'can_return' => true,
                'status' => 'active',
                'assigned_by' => 'Admin',
                'notes' => 'ผู้ทบทวนความครบถ้วนสมบูรณ์ของคำขอขึ้นทะเบียนและเอกสารแนบ',
            ],
            [
                'emp_id' => 345,
                'emp_code' => '10052',
                'emp_name' => 'มะลิ ยิ้มเรือง',
                'position_title' => 'ผู้จัดการฝ่ายบัญชีและการเงิน (Accounting Head)',
                'approval_step' => 'step2_qmr',
                'step_name' => 'Step 2: ผู้จัดการแผนก / QMR',
                'department_scope' => ['ACC', 'PC', 'BM'],
                'document_type_scope' => ['Procedure', 'Work Instruction', 'Form'],
                'can_approve' => true,
                'can_reject' => true,
                'can_return' => true,
                'status' => 'active',
                'assigned_by' => 'Admin',
                'notes' => 'อนุมัติเฉพาะเอกสารกลุ่มบัญชี การเงิน และการจัดซื้อ',
            ],
            [
                'emp_id' => 352,
                'emp_code' => '10075',
                'emp_name' => 'กัลยา พูลศิริ',
                'position_title' => 'ผู้จัดการฝ่ายวิศวกรรมโซลูชัน (Engineering Head)',
                'approval_step' => 'step2_qmr',
                'step_name' => 'Step 2: ผู้จัดการแผนก / QMR',
                'department_scope' => ['ES', 'SS', 'PS'],
                'document_type_scope' => ['Work Instruction', 'Form', 'External Document'],
                'can_approve' => true,
                'can_reject' => true,
                'can_return' => true,
                'status' => 'active',
                'assigned_by' => 'Admin',
                'notes' => 'อนุมัติเอกสารเชิงเทคนิค วิธีปฏิบัติงาน และมาตรฐานวิศวกรรม',
            ],
            [
                'emp_id' => 376,
                'emp_code' => '10240',
                'emp_name' => 'สิงห์ศิลป์ บัวศรี',
                'position_title' => 'หัวหน้างานควบคุมระบบเอกสารกลาง (DCC Controller)',
                'approval_step' => 'dcc',
                'step_name' => 'DCC Controller (ผู้ควบคุมระบบเอกสาร)',
                'department_scope' => ['ALL'],
                'document_type_scope' => ['ALL'],
                'can_approve' => true,
                'can_reject' => false,
                'can_return' => true,
                'status' => 'active',
                'assigned_by' => 'Admin',
                'notes' => 'ผู้ควบคุมระบบทะเบียน Master List และแจกจ่ายเอกสารในระบบ',
            ],
        ];

        foreach ($initialApprovers as $data) {
            // Find real user name if available
            $user = User::find($data['emp_id']);
            if ($user) {
                $data['emp_name'] = $user->name;
                $data['emp_code'] = $user->emp_code;
            }
            ApprovalAuthority::updateOrCreate(
                [
                    'emp_id' => $data['emp_id'],
                    'approval_step' => $data['approval_step'],
                ],
                $data
            );
        }
    }
}

