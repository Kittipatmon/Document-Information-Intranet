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
        Schema::connection('mysql')->create('calibration_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('equipment_id', 50)->comment('รหัสอุปกรณ์ (ID) เช่น ICM-29, ICG-68');
            $table->string('equipment_name', 150)->nullable()->comment('ชื่ออุปกรณ์ / ยี่ห้อ / รุ่น');
            $table->string('department', 50)->comment('สังกัดแผนกที่ครอบครองอุปกรณ์ เช่น GR, LG, LPS, GM, MP, QA');
            $table->string('serial_number', 100)->comment('Serial Number (S/N) หมายเลขเครื่องจากผู้ผลิต');
            $table->string('certificate_no', 100)->comment('Certificate No. เลขที่ใบรับรองผลสอบเทียบ');
            $table->date('calibration_date')->comment('วันที่สอบเทียบ (Cer.Date)');
            $table->date('due_date')->comment('วันครบกำหนดสอบเทียบรอบถัดไป (Due.Date)');
            $table->string('certificate_file', 255)->nullable()->comment('ที่อยู่ไฟล์ใบรับรองที่อัปโหลด (PDF/Image)');
            $table->string('status', 30)->default('active')->comment('สถานะ: active (ปกติ [สีเขียว]), repair (ส่งซ่อม), due_soon (ใกล้ครบกำหนด), overdue (เกินกำหนด)');
            $table->string('recorded_by', 100)->nullable()->comment('ชื่อผู้บันทึกข้อมูล');
            $table->text('notes')->nullable()->comment('หมายเหตุเพิ่มเติม');
            $table->timestamps();

            // Indexing for rapid search & filtering
            $table->index(['equipment_id', 'department']);
            $table->index('serial_number');
            $table->index('certificate_no');
            $table->index('status');
            $table->index('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('calibration_certificates');
    }
};
