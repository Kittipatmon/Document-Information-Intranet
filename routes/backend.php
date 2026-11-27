<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pages\DashboardController;
use App\Http\Controllers\pages\Page2;
use App\Modules\Document\Controllers\DocumentController as DocumentCenterController;
use App\Modules\DAR\Controllers\DarController;
use App\Modules\Approval\Controllers\ApprovalController;
use App\Modules\Distribution\Controllers\DistributionController;
use App\Modules\Audit\Controllers\AuditController;
use App\Http\Controllers\pages\ReportsController;
use App\Http\Controllers\pages\AdminController;
use App\Http\Controllers\pages\AdminNewsController;
use App\Http\Controllers\pages\AdminBackgroundController;
use App\Http\Controllers\pages\AdminMicrosoft365Controller;
use App\Http\Controllers\pages\AdminApproverController;
use App\Http\Controllers\pages\AdminWorkflowController;
use App\Http\Controllers\pages\AdminAnalyticsController;
use App\Modules\Calibration\Controllers\CalibrationController;

/*
|--------------------------------------------------------------------------
| Backend Routes - หลังบ้าน (ระบบจัดการควบคุมเอกสารและ Dashboard - รูปที่ 2)
|--------------------------------------------------------------------------
|
| เส้นทางสำหรับหลังบ้าน (Backend Admin & Management System)
| - ต้องผ่านการยืนยันตัวตน (Authentication)
| - หน้าจอ Dashboard & Metrics
| - ระบบคำขอและอนุมัติ DAR (DAR & Approval Center)
| - ระบบแจกจ่ายเอกสาร (Distribution & Acknowledgment)
| - รายงานผลและ Audit Trail
| - การตั้งค่าระบบและการจัดการผู้ใช้ (Administration)
|
*/

// Public Document Detail (รองรับทั้งผู้ใช้งานทั่วไปและผู้ดูแลระบบดูขั้นตอนและสายการอนุมัติ)
Route::get('/dar/detail/{id}', [DarController::class, 'detail'])->name('dar-detail');

// Public Calibration Registration (แบบฟอร์มขอขึ้นทะเบียนเครื่องมือวัดใหม่ QF-QA-02 เข้าได้ทั้งพนักงานและหน้าบ้าน)
Route::get('/calibration/request-registration', [CalibrationController::class, 'createRegistration'])->name('calibration-create-registration');
Route::post('/calibration/request-registration', [CalibrationController::class, 'storeRegistration'])->name('calibration-store-registration');

// หน้าดูรายละเอียดเครื่องมือวัดและประวัติการสอบเทียบ (Equipment & Calibration Detail)
Route::get('/calibration/equipment/detail/{id}', [CalibrationController::class, 'equipmentDetail'])->where('id', '.*')->name('calibration-equipment-detail');
Route::get('/calibration/detail/{id}', [CalibrationController::class, 'equipmentDetail'])->where('id', '.*')->name('calibration-detail');

// Approval Actions (รองรับการอนุมัติ/ปฏิเสธคำขอทั้งจากหน้าบ้าน Reviewer & Approver Center และหลังบ้าน)
Route::post('/calibration/approval/approve-part2', [CalibrationController::class, 'approveRegistrationPart2'])->name('calibration-approve-part2');
Route::post('/calibration/approval/approve-qf-qa-05', [CalibrationController::class, 'approveQFQA05'])->name('calibration-approve-qf-qa-05');
Route::post('/calibration/approval/reject-request', [CalibrationController::class, 'rejectRegistration'])->name('calibration-reject-request');
Route::post('/calibration/approval/resubmit-request', [CalibrationController::class, 'resubmitRegistration'])->name('calibration-resubmit-request');
Route::post('/dar/{id}/action', [DarController::class, 'updateStatus'])->name('dar-action')->where('id', '.*');
Route::post('/approval/{id}/action', [DarController::class, 'updateStatus'])->name('approval-action')->where('id', '.*');

Route::middleware(['auth'])->group(function () {

    // 1. Dashboard & ภาพรวมระบบ (รูปที่ 2)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('pages-home');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');
    Route::get('/page-2', [Page2::class, 'index'])->name('pages-page-2');

    // 2. เอกสารส่วนบุคคล (My Documents) -> รวมเข้ากับหน้า Master List
    Route::get('/document-center/my-documents', function () {
        return redirect()->route('front-registered-documents');
    })->name('document-center-my');

    // 3. ระบบคำขอขึ้นทะเบียนและแก้ไขเอกสาร (DAR Request)
    Route::prefix('dar')->group(function () {
        Route::get('/create',       [DarController::class, 'create'])->name('dar-create');
        Route::post('/store',       [DarController::class, 'store'])->name('dar-store');
        Route::get('/my-requests',  [DarController::class, 'myRequests'])->name('dar-my');
        Route::get('/tracking',     [DarController::class, 'myRequests'])->name('dar-tracking');
        Route::get('/pending',      [DarController::class, 'pending'])->name('dar-pending');
        Route::get('/admin-table',  [DarController::class, 'pending'])->name('dar-admin-table');
        Route::post('/{id}/distribute', [DarController::class, 'distribute'])->name('dar-distribute')->where('id', '.*');
        Route::post('/{id}/delete', [DarController::class, 'destroy'])->name('dar-delete')->where('id', '.*');
        Route::delete('/{id}',      [DarController::class, 'destroy'])->name('dar-destroy')->where('id', '.*');
        Route::post('/{id}/update', [DarController::class, 'update'])->name('dar-update')->where('id', '.*');
        Route::get('/history',      [DarController::class, 'history'])->name('dar-history');
    });

    // 4. ศูนย์ผู้ทบทวนและอนุมัติ (Redirect ไปยังหน้า Frontend Reviewer & Approver Center)
    // 4. ระบบอนุมัติเอกสาร Workflow (Approvals & DAR Review)
    Route::prefix('approval')->group(function () {
        Route::get('/workflow',     [DarController::class, 'workflow'])->name('approval-workflow');
        Route::get('/pending',      [DarController::class, 'workflow'])->name('approval-pending');
        Route::post('/{id}/distribute', [DarController::class, 'distribute'])->name('approval-distribute')->where('id', '.*');
        Route::get('/approved', function () { return redirect()->route('front-reviewer-approval'); })->name('approval-approved');
        Route::get('/rejected', function () { return redirect()->route('front-reviewer-approval'); })->name('approval-rejected');
        Route::get('/returned', function () { return redirect()->route('front-reviewer-approval'); })->name('approval-returned');
        Route::get('/detail/{id}', function () { return redirect()->route('front-reviewer-approval'); })->name('approval-detail');
    });

    // 5. ระบบแจกจ่ายและรับทราบเอกสาร (Distribution & Acknowledgment)
    Route::prefix('distribution')->group(function () {
        Route::get('/list',              [DistributionController::class, 'list'])->name('distribution-list');
        Route::get('/pending-ack',       [DistributionController::class, 'pendingAck'])->name('distribution-pending-ack');
        Route::get('/acknowledged',      [DistributionController::class, 'acknowledged'])->name('distribution-acknowledged');
        Route::get('/history',           [DistributionController::class, 'history'])->name('distribution-history');
        Route::post('/{id}/acknowledge', [DistributionController::class, 'acknowledge'])->name('distribution-ack')->where('id', '.*');
        Route::post('/{id}/resend',      [DistributionController::class, 'resendReminder'])->name('distribution-resend')->where('id', '.*');
        Route::get('/{id}/recipients',   [DistributionController::class, 'getRecipients'])->name('distribution-recipients')->where('id', '.*');
    });

    // Alias สำหรับการส่งเมลเตือนซ้ำจากหน้าบ้าน (Frontend Distribution Resend - ต้อง Auth)
    Route::post('/document-distribution/{id}/resend', [DistributionController::class, 'resendReminder'])->name('front-document-distribution-resend')->where('id', '.*');

    // อัปเดตสถานะและมอบหมายเรื่องร้องเรียน (Complaint Management - ต้อง Auth)
    Route::post('/complaint/{id}/status', [\App\Http\Controllers\pages\FrontController::class, 'updateComplaintStatus'])->name('front-complaint-update-status');

    // 6. ศูนย์รายงานและสถิติ (Reports)
    Route::prefix('reports')->group(function () {
        Route::get('/documents',      [ReportsController::class, 'documents'])->name('reports-documents');
        Route::get('/approval',       [ReportsController::class, 'approval'])->name('reports-approval');
        Route::get('/acknowledgment', [ReportsController::class, 'acknowledgment'])->name('reports-acknowledgment');
        Route::get('/audit',          [ReportsController::class, 'audit'])->name('reports-audit');
    });

    // 7. ส่วนการบริหารและตั้งค่าระบบ (Administration)
    Route::prefix('admin')->group(function () {
        Route::get('/users',                [AdminController::class, 'users'])->name('admin-users');
        Route::post('/users/{id}/assign-role', [AdminController::class, 'assignUserRole'])->name('admin-users-assign-role');
        Route::get('/roles',          [AdminController::class, 'roles'])->name('admin-roles');

        // จัดการสิทธิ์ผู้อนุมัติ (Approver Management & Approval Authority)
        Route::get('/approvers',                  [AdminApproverController::class, 'index'])->name('admin-approvers');
        Route::post('/approvers',                 [AdminApproverController::class, 'store'])->name('admin-approvers-store');
        Route::put('/approvers/{id}',             [AdminApproverController::class, 'update'])->name('admin-approvers-update');
        Route::delete('/approvers/{id}',          [AdminApproverController::class, 'destroy'])->name('admin-approvers-destroy');
        Route::post('/approvers/{id}/toggle',     [AdminApproverController::class, 'toggleStatus'])->name('admin-approvers-toggle');
        Route::get('/departments',         [AdminController::class, 'departments'])->name('admin-departments');
        Route::post('/departments',        [AdminController::class, 'storeDepartment'])->name('admin-departments-store');
        Route::put('/departments/{id}',    [AdminController::class, 'updateDepartment'])->name('admin-departments-update');
        Route::delete('/departments/{id}', [AdminController::class, 'deleteDepartment'])->name('admin-departments-delete');
        Route::get('/factories',      [AdminController::class, 'factories'])->name('admin-factories');
        Route::get('/document-types', [AdminController::class, 'documentTypes'])->name('admin-doctypes');
        // จัดการขั้นตอนการอนุมัติและสายอนุมัติ (Approval Workflow Steps & Authority Management)
        Route::get('/workflow',                                [AdminWorkflowController::class, 'index'])->name('admin-workflow');
        Route::post('/workflow/steps',                         [AdminWorkflowController::class, 'storeStep'])->name('admin-workflow-step-store');
        Route::put('/workflow/steps/{id}',                     [AdminWorkflowController::class, 'updateStep'])->name('admin-workflow-step-update');
        Route::delete('/workflow/steps/{id}',                  [AdminWorkflowController::class, 'destroyStep'])->name('admin-workflow-step-destroy');
        Route::post('/workflow/steps/{id}/toggle',             [AdminWorkflowController::class, 'toggleStep'])->name('admin-workflow-step-toggle');
        Route::post('/workflow/steps/{id}/move/{direction}',   [AdminWorkflowController::class, 'moveStep'])->name('admin-workflow-step-move');
        Route::post('/workflow/steps/{id}/assign-approver',    [AdminWorkflowController::class, 'assignApprover'])->name('admin-workflow-approver-assign');
        Route::delete('/workflow/approvers/{id}',              [AdminWorkflowController::class, 'removeApprover'])->name('admin-workflow-approver-remove');
        Route::get('/audit-log',      [AuditController::class, 'index'])->name('admin-audit-log');
        Route::post('/audit-log/archive', [AuditController::class, 'archive'])->name('admin-audit-archive');
        Route::post('/audit-log/purge',   [AuditController::class, 'purge'])->name('admin-audit-purge');
        Route::get('/audit-log/download/{type}/{filename}', [AuditController::class, 'download'])->name('admin-audit-download');
        Route::get('/audit-log/detail/{id}', [AuditController::class, 'detail'])->name('admin-audit-detail');

        // สถิติและวิเคราะห์การใช้งานเว็บไซต์ (Website Analytics & Active Usage)
        Route::get('/analytics',        [AdminAnalyticsController::class, 'index'])->name('admin-analytics');
        Route::get('/analytics/export', [AdminAnalyticsController::class, 'exportCsv'])->name('admin-analytics-export');

        // จัดการข่าวสารและประกาศ
        Route::prefix('news')->group(function () {
            Route::get('/',                      [AdminNewsController::class, 'index'])->name('admin-news-index');
            Route::get('/create',                [AdminNewsController::class, 'create'])->name('admin-news-create');
            Route::post('/store',                [AdminNewsController::class, 'store'])->name('admin-news-store');
            Route::get('/{id}/edit',             [AdminNewsController::class, 'edit'])->name('admin-news-edit');
            Route::post('/{id}/update',          [AdminNewsController::class, 'update'])->name('admin-news-update');
            Route::post('/{id}/delete',          [AdminNewsController::class, 'destroy'])->name('admin-news-delete');
            Route::post('/{id}/toggle-featured', [AdminNewsController::class, 'toggleFeatured'])->name('admin-news-toggle-featured');
        });

        // จัดการพื้นหลังและแบนเนอร์
        Route::prefix('backgrounds')->group(function () {
            Route::get('/',                      [AdminBackgroundController::class, 'index'])->name('admin-backgrounds-index');
            Route::post('/update',               [AdminBackgroundController::class, 'update'])->name('admin-backgrounds-update');
            Route::post('/reset',                [AdminBackgroundController::class, 'reset'])->name('admin-backgrounds-reset');
        });

        // จัดการ Microsoft 365 และดูรายการเข้าสู่ระบบ (Login Activities)
        Route::prefix('microsoft365')->group(function () {
            Route::get('/',                      [AdminMicrosoft365Controller::class, 'index'])->name('admin-microsoft365');
            Route::get('/logins',                [AdminMicrosoft365Controller::class, 'logins'])->name('admin-microsoft365-logins');
            Route::get('/online',                function() { return redirect()->route('admin-microsoft365'); })->name('admin-microsoft365-online');
            Route::post('/config',               [AdminMicrosoft365Controller::class, 'updateConfig'])->name('admin-microsoft365-config-update');
            Route::post('/test-email',           [AdminMicrosoft365Controller::class, 'testSendEmail'])->name('admin-microsoft365-test-email');
            Route::post('/test-token',           [AdminMicrosoft365Controller::class, 'testToken'])->name('admin-microsoft365-test-token');
            Route::get('/export-logins',         [AdminMicrosoft365Controller::class, 'exportLoginCsv'])->name('admin-microsoft365-export-logins');
            Route::post('/terminate/{empCode}',  [AdminMicrosoft365Controller::class, 'terminateSession'])->name('admin-microsoft365-terminate');
            Route::post('/disconnect/{empCode}', [AdminMicrosoft365Controller::class, 'disconnectUser'])->name('admin-microsoft365-disconnect-user');
            Route::post('/disconnect-all',       [AdminMicrosoft365Controller::class, 'disconnectAllUsers'])->name('admin-microsoft365-disconnect-all');
        });
    });

    // 8. ระบบเครื่องมือวัดและการสอบเทียบ (Calibration Management System)
    Route::prefix('calibration')->group(function () {
        // 1. ภาพรวมระบบ (Dashboard & Overview)
        Route::get('/dashboard', [CalibrationController::class, 'dashboard'])->name('calibration-dashboard');

        // 2. ศูนย์อนุมัติคำขอ (ขอขึ้นทะเบียน/แจ้งซ่อมและยกเลิก -- เฉพาะผู้ควบคุม)
        Route::get('/approval', [CalibrationController::class, 'approval'])->name('calibration-approval');
        Route::get('/approval/registration', [CalibrationController::class, 'approval'])->defaults('type', 'registration')->name('calibration-approval-reg');
        Route::get('/approval/repair', [CalibrationController::class, 'approval'])->defaults('type', 'repair')->name('calibration-approval-repair');
        Route::get('/approval/cancellation', [CalibrationController::class, 'approval'])->defaults('type', 'cancellation')->name('calibration-approval-cancel');

        // 3. จัดการใบรับรอง / ทะเบียนเครื่องมือวัด
        Route::get('/equipment', [CalibrationController::class, 'equipment'])->name('calibration-equipment');
        Route::get('/equipment/list', [CalibrationController::class, 'equipment'])->name('calibration-equipment-list');
        Route::get('/equipment/certificates', [CalibrationController::class, 'certificates'])->name('calibration-equipment-certs');
        Route::get('/certificates', [CalibrationController::class, 'certificates'])->name('calibration-certificates');
        Route::post('/certificates', [CalibrationController::class, 'storeCertificate'])->name('calibration-certificates-store');
        Route::post('/certificates/{id}/update', [CalibrationController::class, 'updateCertificate'])->name('calibration-certificates-update');
        Route::post('/certificates/{id}/delete', [CalibrationController::class, 'destroyCertificate'])->name('calibration-certificates-destroy');
        Route::delete('/certificates/{id}', [CalibrationController::class, 'destroyCertificate']);

        // 4. ปฏิทินแผนสอบเทียบ (Calibration Schedule Calendar)
        Route::get('/calendar', [CalibrationController::class, 'calendar'])->name('calibration-calendar');

        // 5. สมุดประวัติเครื่องมือวัด (อ้างอิงฟอร์ม QF-QA-04 History Card)
        Route::get('/history-card', [CalibrationController::class, 'historyCard'])->name('calibration-history');
        Route::post('/history-card/record', [CalibrationController::class, 'storeHistoryRecord'])->name('calibration-store-history-record');

        // 6. แฟ้มประวัติยกเลิกใช้งาน (Cancelled Equipment Archive)
        Route::get('/archive', [CalibrationController::class, 'archive'])->name('calibration-archive');

        // 7. ขอขึ้นทะเบียนเครื่องมือวัดใหม่ (QF-QA-02) - ย้ายไปอยู่นอกกลุ่ม auth ด้านบน เพื่อให้หน้าบ้านเข้าถึงได้โดยตรง

        // 8. แจ้งส่งซ่อมเครื่องมือวัด (Calibration Repair Request)
        Route::post('/request-repair', [CalibrationController::class, 'storeRepairRequest'])->name('calibration-store-repair');

        // 9. แจ้งขอยกเลิกใช้งานเครื่องมือวัด (Equipment Cancellation & Scrap Request)
        Route::post('/request-cancellation', [CalibrationController::class, 'storeCancellationRequest'])->name('calibration-store-cancellation');
    });
});
