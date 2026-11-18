<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * สร้างตาราง approval_authorities ในฐานข้อมูล appkml_qms (connection: mysql)
     */
    public function up(): void
    {
        Schema::create('approval_authorities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_id')->index()->comment('รหัส ID จาก employees');
            $table->string('emp_code', 50)->nullable()->index()->comment('รหัสพนักงาน เช่น 10040, 11668');
            $table->string('emp_name', 150)->nullable()->comment('ชื่อ-นามสกุลพนักงาน');
            $table->string('position_title', 150)->nullable()->comment('ตำแหน่งที่รับผิดชอบในการอนุมัติ เช่น QMR, ผจก.ฝ่าย');
            $table->string('approval_step', 50)->index()->comment('ระดับขั้นตอน: step1_di, step2_qmr, step3_ceo, dcc');
            $table->string('step_name', 100)->nullable()->comment('ชื่อขั้นตอน เช่น Step 2: ผู้จัดการฝ่าย / QMR');
            $table->json('department_scope')->nullable()->comment('ขอบเขตแผนกที่อนุมัติได้ เช่น ["ALL"] หรือ ["QA","ENG"]');
            $table->json('document_type_scope')->nullable()->comment('ขอบเขตประเภทเอกสาร เช่น ["ALL"] หรือ ["PR","WI"]');
            $table->boolean('can_approve')->default(true)->comment('สิทธิ์ในการอนุมัติ');
            $table->boolean('can_reject')->default(true)->comment('สิทธิ์ในการไม่อนุมัติ (ปฏิเสธ)');
            $table->boolean('can_return')->default(true)->comment('สิทธิ์ในการส่งกลับแก้ไข');
            $table->string('status', 20)->default('active')->index()->comment('สถานะ: active, inactive');
            $table->string('assigned_by', 100)->nullable()->comment('ผู้กำหนดสิทธิ์');
            $table->text('notes')->nullable()->comment('บันทึกเพิ่มเติม');
            $table->timestamps();

            $table->index(['emp_id', 'approval_step', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_authorities');
    }
};
