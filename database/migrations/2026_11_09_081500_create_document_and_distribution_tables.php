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
        // 1. ตาราง documents (คลังเอกสารขึ้นทะเบียน Master List)
        if (!Schema::hasTable('documents')) {
            Schema::create('documents', function (Blueprint $table) {
                $table->id();
                $table->string('document_code')->index();
                $table->string('code')->nullable();
                $table->string('title');
                $table->string('type')->default('Procedure (PR)');
                $table->string('type_code', 20)->default('PR');
                $table->string('rev', 20)->default('00');
                $table->string('current_version', 20)->nullable();
                $table->string('effective_date')->nullable();
                $table->string('thai_date')->nullable();
                $table->string('department')->nullable();
                $table->string('dept')->nullable();
                $table->string('dept_code', 50)->nullable();
                $table->string('factory')->nullable();
                $table->string('badge', 30)->default('primary');
                $table->string('status', 50)->default('ขึ้นทะเบียนแล้ว');
                $table->string('author')->nullable();
                $table->string('approver')->nullable();
                $table->string('standard')->nullable();
                $table->integer('pages')->default(1);
                $table->string('file_name')->nullable();
                $table->string('file_size', 50)->nullable();
                $table->string('file_url')->nullable();
                $table->string('storage_location')->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // 2. ตาราง dar_requests (คำขอขึ้นทะเบียน/แก้ไข/ยกเลิกเอกสาร DAR)
        if (!Schema::hasTable('dar_requests')) {
            Schema::create('dar_requests', function (Blueprint $table) {
                $table->id();
                $table->string('dar_no')->unique();
                $table->string('date_raw')->nullable();
                $table->string('doc_code')->index();
                $table->string('doc_name');
                $table->string('department');
                $table->string('doc_type');
                $table->string('doc_type_full')->nullable();
                $table->string('rev_no', 20)->default('00');
                $table->string('action_type', 50)->default('new');
                $table->string('file_name')->nullable();
                $table->string('file_size', 50)->nullable();
                $table->text('remark')->nullable();
                $table->string('requester_name');
                $table->string('requester_emp_code')->index();
                $table->string('current_step')->default('Step 1: เจ้าหน้าที่ DI');
                $table->integer('step_number')->default(1);
                $table->string('status', 50)->default('pending_di');
                $table->string('status_label', 100)->default('รอตรวจสอบเอกสาร');
                $table->string('status_type', 50)->default('pending');
                $table->string('status_badge', 50)->default('warning');
                $table->json('target_departments')->nullable();
                $table->boolean('distribution_checkpoint_passed')->default(false);
                $table->json('workflow_history')->nullable();
                $table->text('distribution_notes')->nullable();
                $table->string('additional_emails')->nullable();
                $table->boolean('notify_email')->default(true);
                $table->string('distribution_set_by')->nullable();
                $table->string('distribution_set_at')->nullable();
                $table->timestamps();
            });
        }

        // 3. ตาราง document_distributions (การแจกจ่ายเอกสารและติดตามการรับทราบ)
        if (!Schema::hasTable('document_distributions')) {
            Schema::create('document_distributions', function (Blueprint $table) {
                $table->id();
                $table->string('dist_code')->unique();
                $table->string('dar_id')->nullable()->index();
                $table->string('dar_no')->nullable()->index();
                $table->string('document_code')->index();
                $table->string('raw_code')->nullable();
                $table->string('title');
                $table->string('version', 20)->default('Rev.00');
                $table->string('structured_name');
                $table->text('folder_path')->nullable();
                $table->string('owner_department', 50);
                $table->json('target_departments')->nullable();
                $table->boolean('is_auditor_related')->default(false);
                $table->string('distributed_date');
                $table->string('distributed_by');
                $table->text('notes')->nullable();
                $table->string('status', 50)->default('In Progress');
                $table->timestamps();
            });
        }

        // 4. ตาราง distribution_recipients (รายชื่อผู้รับการแจกจ่ายและการรับทราบของแต่ละคน)
        if (!Schema::hasTable('distribution_recipients')) {
            Schema::create('distribution_recipients', function (Blueprint $table) {
                $table->id();
                $table->foreignId('distribution_id')->constrained('document_distributions')->onDelete('cascade');
                $table->string('recipient_uid')->nullable()->index();
                $table->string('emp_code')->index();
                $table->string('name');
                $table->string('position')->nullable();
                $table->string('department', 50);
                $table->string('email')->nullable();
                $table->boolean('is_acknowledged')->default(false)->index();
                $table->string('acknowledged_at')->nullable();
                $table->text('acknowledgment_note')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('last_reminder_at')->nullable();
                $table->integer('reminder_count')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribution_recipients');
        Schema::dropIfExists('document_distributions');
        Schema::dropIfExists('dar_requests');
        Schema::dropIfExists('documents');
    }
};

