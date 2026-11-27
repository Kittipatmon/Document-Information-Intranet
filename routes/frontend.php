<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pages\FrontController;
use App\Modules\Document\Controllers\DocumentController as DocumentCenterController;
use App\Modules\Distribution\Controllers\DistributionController;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\pages\MiscError;

/*
|--------------------------------------------------------------------------
| Frontend Routes - หน้าบ้าน (พอร์ทัลข้อมูลสำหรับผู้ใช้งานทั่วไป - รูปที่ 1)
|--------------------------------------------------------------------------
|
| เส้นทางสำหรับหน้าบ้าน (Frontend Public Portal)
| - หน้าหลักพอร์ทัลสารสนเทศ QMS & DCC Online
| - ข้อมูลผลิตภัณฑ์และมาตรฐานที่เกี่ยวข้อง
| - ศูนย์รวมข่าวสารและประกาศ
| - คลังข้อมูลเอกสารขึ้นทะเบียน (Document Master List)
|
*/

// 1. หน้าหลักพอร์ทัล (Frontend Portal Index)
Route::get('/', [FrontController::class, 'index'])->name('front-index');
Route::get('/portal', [FrontController::class, 'index'])->name('front-portal');

// 2. ข่าวสารและประกาศ (News & Announcements)
Route::get('/news', [FrontController::class, 'news'])->name('front-news');
Route::get('/news/{id}', [FrontController::class, 'newsDetail'])->name('front-news-detail');

// 3. ทะเบียนเอกสารสารสนเทศ (Master List of Registered Documents)
Route::get('/registered-documents', [FrontController::class, 'registeredDocuments'])->name('front-registered-documents');

// 4. ศูนย์เอกสารเผยแพร่ (Document Center Public Catalog - รวมเข้ากับ Master List หน้าแรก)
Route::prefix('document-center')->group(function () {
    Route::get('/all', function () {
        return redirect()->route('front-registered-documents', request()->query());
    })->name('document-center-all');
    Route::get('/effective', function () {
        return redirect()->route('front-registered-documents', array_merge(request()->query(), ['status' => 'effective']));
    })->name('document-center-effective');
    Route::get('/latest', function () {
        return redirect()->route('front-registered-documents', array_merge(request()->query(), ['sort' => 'newest']));
    })->name('document-center-latest');
    Route::get('/cancelled', function () {
        return redirect()->route('front-registered-documents', array_merge(request()->query(), ['status' => 'cancelled']));
    })->name('document-center-cancelled');
    Route::get('/detail/{id}', [App\Modules\DAR\Controllers\DarController::class, 'detail'])->name('document-center-detail');
});

// 5. เปลี่ยนภาษาและหน้าข้อผิดพลาด (Utility)
Route::get('/lang/{locale}', [LanguageController::class, 'swap'])->name('lang-swap');
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');

// 6. ยื่นคำขอและดูรายละเอียดเครื่องมือวัดจากหน้าบ้าน (Frontend Calibration Requests & Detail)
Route::get('/calibration/request-registration', [App\Modules\Calibration\Controllers\CalibrationController::class, 'createRegistration'])->name('front-calibration-create-registration');
Route::post('/calibration/request-registration', [App\Modules\Calibration\Controllers\CalibrationController::class, 'storeRegistration'])->name('front-calibration-store-registration');
Route::get('/calibration/equipment/detail/{id}', [App\Modules\Calibration\Controllers\CalibrationController::class, 'equipmentDetail'])->where('id', '.*')->name('front-calibration-equipment-detail');
Route::get('/calibration/detail/{id}', [App\Modules\Calibration\Controllers\CalibrationController::class, 'equipmentDetail'])->where('id', '.*')->name('front-calibration-detail');
Route::post('/calibration/front-repair', [App\Modules\Calibration\Controllers\CalibrationController::class, 'storeRepairRequest'])->name('front-calibration-store-repair');
Route::post('/calibration/front-cancellation', [App\Modules\Calibration\Controllers\CalibrationController::class, 'storeCancellationRequest'])->name('front-calibration-store-cancellation');

// 7. ระบบการขอดำเนินการขึ้นทะเบียนและติดตามสถานะฝั่งหน้าบ้าน (Frontend DAR Registration & Tracking)
Route::get('/dar-registration', [FrontController::class, 'darRegistration'])->name('front-dar-registration');
Route::post('/dar-registration', [FrontController::class, 'storeDarRegistration'])->name('front-dar-registration-store');
Route::get('/dar-tracking', [FrontController::class, 'darTracking'])->name('front-dar-tracking');
Route::get('/dar-detail/{id}', [App\Modules\DAR\Controllers\DarController::class, 'detail'])->where('id', '.*')->name('front-dar-detail');
Route::get('/dar/detail/{id}', [App\Modules\DAR\Controllers\DarController::class, 'detail'])->where('id', '.*')->name('front-dar-detail-full');
Route::get('/registered-documents/detail/{id}', [App\Modules\DAR\Controllers\DarController::class, 'detail'])->where('id', '.*')->name('front-registered-doc-detail');
Route::get('/dar-check-code', [FrontController::class, 'checkDocCodeDuplicate'])->name('front-dar-check-code');
Route::get('/dar-next-code', [FrontController::class, 'getNextDocCode'])->name('front-dar-next-code');

// 8. ศูนย์ผู้ทบทวนและอนุมัติ (Frontend Reviewer & Approver Center)
Route::get('/reviewer-approval', [FrontController::class, 'reviewerApproval'])->name('front-reviewer-approval');
Route::post('/calibration/approval/approve-part2', [App\Modules\Calibration\Controllers\CalibrationController::class, 'approveRegistrationPart2'])->name('front-calibration-approve-part2');
Route::post('/calibration/approval/approve-qf-qa-05', [App\Modules\Calibration\Controllers\CalibrationController::class, 'approveQFQA05'])->name('front-calibration-approve-qf-qa-05');
Route::post('/calibration/approval/reject-request', [App\Modules\Calibration\Controllers\CalibrationController::class, 'rejectRegistration'])->name('front-calibration-reject-request');
Route::post('/calibration/approval/resubmit-request', [App\Modules\Calibration\Controllers\CalibrationController::class, 'resubmitRegistration'])->name('front-calibration-resubmit-request');
Route::post('/dar/{id}/action', [App\Modules\DAR\Controllers\DarController::class, 'updateStatus'])->where('id', '.*')->name('front-dar-action');

// 9. ปฏิทินแผนสอบเทียบประจำปี (Frontend Calibration Schedule Calendar)
Route::get('/calibration-calendar', [FrontController::class, 'calibrationCalendar'])->name('front-calibration-calendar');

// 10. ศูนย์รับเรื่องร้องเรียนและข้อเสนอแนะ DCC Online (Frontend DCC Complaint & Suggestion Center)
Route::get('/complaint', [FrontController::class, 'complaint'])->name('front-complaint');
Route::post('/complaint', [FrontController::class, 'storeComplaint'])->name('front-complaint-store');
Route::get('/complaint/ticket/{ticket}', [FrontController::class, 'complaintTicketApi'])->name('front-complaint-ticket-api');

// 11. ระบบดูข้อมูลการแจกจ่ายเอกสารและติดตามการรับทราบ (Document Distribution & Acknowledgment)
Route::get('/document-distribution', [DistributionController::class, 'index'])->name('front-document-distribution');
Route::post('/document-distribution/{id}/acknowledge', [DistributionController::class, 'acknowledge'])->name('front-document-distribution-ack')->where('id', '.*');
Route::get('/document-distribution/{id}/recipients', [DistributionController::class, 'getRecipients'])->name('front-document-distribution-recipients')->where('id', '.*');

// 12. ระบบติดตามตัวชี้วัดคุณภาพ (KPI Tracking Dashboard - ข้อมูลจริงจากฐานข้อมูล)
Route::get('/kpi', [App\Http\Controllers\pages\KpiController::class, 'index'])->name('front-kpi');
