<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * สร้างตาราง workflow_steps ในฐานข้อมูล appkml_qms (connection: mysql)
     * สำหรับจัดการขั้นตอนการอนุมัติ: เพิ่มขั้นตอน ลดขั้นตอน กำหนดสิทธิ์ และกรอบเวลา SLA
     */
    public function up(): void
    {
        Schema::create('workflow_steps', function (Blueprint $table) {
            $table->id();
            $table->string('workflow_code', 50)->default('dar_workflow')->index()->comment('กลุ่ม workflow เช่น dar_workflow, calibration_workflow');
            $table->string('step_code', 50)->unique()->comment('รหัสขั้นตอน เช่น step1_di, step2_qmr, step3_ceo, step4_dcc');
            $table->unsignedInteger('step_no')->comment('หมายเลขขั้นตอน เช่น 1, 2, 3, 4');
            $table->string('name', 150)->comment('ชื่อขั้นตอนภาษาไทย');
            $table->string('name_en', 150)->nullable()->comment('ชื่อขั้นตอนภาษาอังกฤษ');
            $table->string('role_slug', 50)->nullable()->comment('Slug ของ Role ในระบบ เช่น di, qmr, ceo, dcc, dept_head');
            $table->string('required_role', 150)->nullable()->comment('ชื่อตำแหน่ง/บทบาทผู้มีสิทธิ์ เช่น DI Officer, QMR, CEO');
            $table->unsignedInteger('sla_days')->default(3)->comment('กรอบเวลาดำเนินการตาม SLA (วัน)');
            $table->boolean('can_approve')->default(true)->comment('สิทธิ์ในการอนุมัติ');
            $table->boolean('can_reject')->default(true)->comment('สิทธิ์ในการปฏิเสธ');
            $table->boolean('can_return')->default(true)->comment('สิทธิ์ในการส่งกลับแก้ไข');
            $table->boolean('can_skip')->default(false)->comment('อนุญาตให้ข้ามขั้นตอนนี้ได้หรือไม่');
            $table->string('color', 30)->default('primary')->comment('สีประจำ Step: warning, info, primary, success, secondary');
            $table->string('icon', 100)->default('ti tabler-clipboard-check')->comment('ไอคอน Tabler');
            $table->text('description')->nullable()->comment('คำอธิบายหน้าที่ความรับผิดชอบในขั้นตอนนี้');
            $table->string('status', 20)->default('active')->index()->comment('สถานะ: active (เปิดใช้), inactive (ปิด/ลดขั้นตอน)');
            $table->unsignedInteger('sort_order')->default(1)->index()->comment('ลำดับการเรียง');
            $table->timestamps();
        });

        // Seed ข้อมูลขั้นตอนการอนุมัติต้นแบบ 4 ขั้นตอนมาตรฐาน
        DB::table('workflow_steps')->insert([
            [
                'workflow_code' => 'dar_workflow',
                'step_code'     => 'step1_di',
                'step_no'       => 1,
                'name'          => 'Step 1: เจ้าหน้าที่ DI / ผู้ทบทวน',
                'name_en'       => 'DI Officer / Reviewer',
                'role_slug'     => 'di',
                'required_role' => 'เจ้าหน้าที่ควบคุมเอกสารสารสนเทศ (DI Officer)',
                'sla_days'      => 2,
                'can_approve'   => true,
                'can_reject'    => true,
                'can_return'    => true,
                'can_skip'      => false,
                'color'         => 'warning',
                'icon'          => 'ti tabler-clipboard-check',
                'description'   => 'ทบทวนความครบถ้วนสมบูรณ์ของคำขอขึ้นทะเบียน แก้ไข หรือยกเลิกเอกสาร และระบุหน่วยงานแจกจ่าย',
                'status'        => 'active',
                'sort_order'    => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'workflow_code' => 'dar_workflow',
                'step_code'     => 'step2_qmr',
                'step_no'       => 2,
                'name'          => 'Step 2: ผู้จัดการแผนก / QMR ตรวจสอบ',
                'name_en'       => 'Dept Head / QMR Review',
                'role_slug'     => 'qmr',
                'required_role' => 'ผู้จัดการแผนก / ตัวแทนฝ่ายบริหาร (QMR)',
                'sla_days'      => 3,
                'can_approve'   => true,
                'can_reject'    => true,
                'can_return'    => true,
                'can_skip'      => false,
                'color'         => 'info',
                'icon'          => 'ti tabler-shield-check',
                'description'   => 'ตรวจสอบความถูกต้องทางเทคนิค ข้อกำหนด ISO และรับรองความสอดคล้องกับระบบบริหารคุณภาพ',
                'status'        => 'active',
                'sort_order'    => 2,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'workflow_code' => 'dar_workflow',
                'step_code'     => 'step3_ceo',
                'step_no'       => 3,
                'name'          => 'Step 3: ผู้บริหารสูงสุด / CEO ลงนามอนุมัติ',
                'name_en'       => 'CEO / Executive Sign-off',
                'role_slug'     => 'ceo',
                'required_role' => 'ประธานเจ้าหน้าที่บริหาร (CEO / MD)',
                'sla_days'      => 2,
                'can_approve'   => true,
                'can_reject'    => true,
                'can_return'    => true,
                'can_skip'      => false,
                'color'         => 'primary',
                'icon'          => 'ti tabler-award',
                'description'   => 'ลงนามอนุมัติเพื่อประกาศบังคับใช้และแจกจ่ายเอกสารอย่างเป็นทางการ (Official Approval)',
                'status'        => 'active',
                'sort_order'    => 3,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'workflow_code' => 'dar_workflow',
                'step_code'     => 'dcc',
                'step_no'       => 4,
                'name'          => 'Step 4: DCC ดำเนินการแจกจ่าย / เผยแพร่',
                'name_en'       => 'DCC / Distribution & Publish',
                'role_slug'     => 'dcc',
                'required_role' => 'ผู้ควบคุมระบบเอกสารกลาง (DCC Controller)',
                'sla_days'      => 1,
                'can_approve'   => true,
                'can_reject'    => false,
                'can_return'    => false,
                'can_skip'      => false,
                'color'         => 'success',
                'icon'          => 'ti tabler-folders',
                'description'   => 'จัดเก็บเอกสารฉบับสมบูรณ์ ออกเลขที่ แจกจ่ายไปยังผู้รับ และบันทึกประวัติ Master List',
                'status'        => 'active',
                'sort_order'    => 4,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_steps');
    }
};
