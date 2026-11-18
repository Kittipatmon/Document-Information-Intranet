<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('seq')->default(1)->comment('ลำดับที่ตามตารางเอกสารมาตรฐาน');
            $table->string('name')->comment('ชื่อหน่วยงาน (ภาษาอังกฤษหรือไทย)');
            $table->string('name_th')->nullable()->comment('ชื่อหน่วยงานภาษาไทย');
            $table->string('code', 50)->unique()->comment('อักษรย่อหน่วยงาน เช่น IB, LPS, LPS-EN');
            $table->foreignId('parent_id')->nullable()->constrained('departments')->nullOnDelete()->comment('รหัสแผนกหลัก (ถ้าเป็นส่วนงานย่อย)');
            $table->string('parent_code', 50)->nullable()->comment('รหัสย่อแผนกหลัก เช่น LPS, EXO, HA, QMES');
            $table->boolean('is_main')->default(true)->comment('เป็นแผนกหลัก (true) หรือแผนกย่อย (false)');
            $table->string('status', 20)->default('active')->comment('สถานะ: active, inactive');
            $table->text('description')->nullable()->comment('คำอธิบาย / รายละเอียดเพิ่มเติม');
            $table->timestamps();

            $table->index(['code', 'status']);
            $table->index('seq');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
