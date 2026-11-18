<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * สร้างตาราง roles และ user_roles บนฐานข้อมูล appkml_qms
     */
    public function up(): void
    {
        // 1. ตาราง roles ในฐานข้อมูล appkml_qms
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('ชื่อสิทธิ์การใช้งาน เช่น Admin, Editor, Viewer');
            $table->string('slug', 50)->unique()->comment('รหัสสิทธิ์ (Slug) เช่น admin, editor, viewer, approver, dcc');
            $table->text('description')->nullable()->comment('คำอธิบายขอบเขตสิทธิ์');
            $table->string('color', 30)->default('primary')->comment('สี Badge เช่น primary, danger, info, success, warning');
            $table->string('icon', 50)->default('ti tabler-shield')->comment('ไอคอนประจำสิทธิ์');
            $table->json('permissions')->nullable()->comment('รายการ Permissions ที่ได้รับอนุญาต');
            $table->string('status', 20)->default('active')->comment('สถานะ: active, inactive');
            $table->timestamps();

            $table->index(['slug', 'status']);
        });

        // 2. ตาราง user_roles ในฐานข้อมูล appkml_qms (เชื่อมโยงกับ employees จาก appkum_user)
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_id')->unique()->comment('รหัส ID จากฐานข้อมูล appkum_user.employees');
            $table->string('emp_code', 50)->nullable()->index()->comment('รหัสพนักงาน เช่น SYS-001, 10004, 11668');
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete()->comment('รหัสสิทธิ์จากตาราง roles ใน appkml_qms');
            $table->string('role_code', 50)->index()->comment('รหัสย่อสิทธิ์ เช่น admin, editor, viewer');
            $table->string('assigned_by', 100)->nullable()->comment('ผู้กำหนดสิทธิ์');
            $table->text('notes')->nullable()->comment('บันทึกเพิ่มเติม');
            $table->timestamps();

            $table->index(['emp_id', 'role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('roles');
    }
};
