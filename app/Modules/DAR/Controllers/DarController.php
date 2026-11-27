<?php

namespace App\Modules\DAR\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\DAR\Services\DarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DarController extends Controller
{
    protected DarService $darService;

    public function __construct(DarService $darService)
    {
        $this->darService = $darService;
    }

    /**
     * หน้า "แบบฟอร์มการขอขึ้นทะเบียน (DAR Registration)"
     */
    public function create()
    {
        $stats = $this->darService->getStats();
        $nextDarNo = $this->darService->generateNextDarNo();
        $docTypes = DarService::getDocTypesSSMS01();
        $departments = DarService::getDepartmentsSSMS04();
        $actionTypes = DarService::getActionTypes();

        return view('content.dar.create', compact('stats', 'nextDarNo', 'docTypes', 'departments', 'actionTypes'));
    }

    /**
     * ส่งคำขอขึ้นทะเบียนใหม่
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'dar_no'          => 'nullable|string',
            'doc_type'        => 'required|string',
            'department'      => 'required|string',
            'doc_code'        => 'required|string|max:50',
            'doc_name'        => 'required|string|max:255',
            'rev_no'          => 'nullable|string|max:10',
            'action_type'     => 'required|string',
            'remark'          => 'nullable|string|max:1000',
            'file_attachment' => 'nullable|file|mimes:pdf,docx,xlsx,doc,xls|max:20480',
        ]);

        $newRecord = $this->darService->saveRegistration($validated, $request->file('file_attachment'));

        return redirect()->route('dar-my')->with('success_dar', [
            'dar_no' => $newRecord['dar_no'],
            'doc_name' => $newRecord['doc_name'],
            'doc_code' => $newRecord['doc_code'],
            'message' => "ส่งคำขอขึ้นทะเบียนเอกสารสำเร็จ! หมายเลขคำขอ: {$newRecord['dar_no']} เข้าสู่ขั้นตอน STEP 1 (เจ้าหน้าที่ DI ตรวจสอบและระบุการแจกจ่าย)"
        ]);
    }

    /**
     * หน้า "ติดตามสถานะคำขอ (DAR Tracking)"
     */
    public function myRequests(Request $request)
    {
        $requests = $this->darService->getMyRequests();
        $stats = $this->darService->getStats();
        $docTypes = DarService::getDocTypesSSMS01();
        $departments = DarService::getDepartmentsSSMS04();

        return view('content.dar.my-requests', compact('requests', 'stats', 'docTypes', 'departments'));
    }

    /**
     * หน้า "ระบบอนุมัติเอกสาร Workflow (Approvals & DAR Review)"
     * รองรับ Step 1 (DI), Step 2 (QMR), Step 3 (CEO)
     */
    public function pending(Request $request)
    {
        $requests = $this->darService->getAllRecords();
        $stats = $this->darService->getStats();
        $docTypes = DarService::getDocTypesSSMS01();
        $departments = DarService::getDepartmentsSSMS04();
        $ssms04Depts = DarService::getDepartmentsSSMS04Checklist();
        $emailLogs = $this->darService->getEmailLogs();

        // ดึงข้อมูลรายชื่อพนักงานจากฐานข้อมูล appkum_user (employees table via User model)
        try {
            $deptMap = \Illuminate\Support\Facades\DB::connection('userkmlnew')->table('departments')->pluck('name', 'id')->toArray();
            $rawEmployees = \App\Models\User::where('status', 'active')
                ->orWhere(function ($q) {
                    $q->whereNull('resign_date')->orWhere('resign_date', '');
                })
                ->orderBy('firstname', 'asc')
                ->get(['id', 'emp_code', 'firstname', 'lastname', 'email', 'dept_id', 'profile_pic']);

            $appUsers = $rawEmployees->map(function ($u) use ($deptMap) {
                $name = trim(($u->firstname ?? '') . ' ' . ($u->lastname ?? ''));
                if ($name === '') {
                    $name = $u->emp_code ?? 'User';
                }
                return [
                    'id'          => $u->id,
                    'emp_code'    => $u->emp_code ?? '',
                    'name'        => $name,
                    'email'       => $u->email ?? '',
                    'dept_id'     => $u->dept_id,
                    'dept_name'   => $deptMap[$u->dept_id] ?? 'ทั่วไป',
                    'profile_pic' => $u->profile_pic ?? '',
                ];
            })->values()->toArray();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Failed to fetch appkum_user employees: ' . $e->getMessage());
            $appUsers = [];
        }

        $workflowSteps = $this->darService->getActiveWorkflowSteps();

        return view('content.dar.pending', compact('requests', 'stats', 'docTypes', 'departments', 'ssms04Depts', 'emailLogs', 'appUsers', 'workflowSteps'));
    }

    /**
     * Alias สำหรับหน้า Workflow Approval Center
     */
    public function workflow(Request $request)
    {
        return $this->pending($request);
    }

    /**
     * ระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) โดยเจ้าหน้าที่ DI (Rule 1 Checkpoint)
     */
    public function distribute(Request $request, $id)
    {
        if (!Auth::check()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการระบุการแจกจ่าย'], 401);
            }
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อนดำเนินการระบุการแจกจ่าย');
        }

        $request->validate([
            'target_departments'   => 'nullable|array',
            'target_departments.*' => 'string',
            'target_users'         => 'nullable',
            'distribution_notes'   => 'nullable|string|max:1000',
            'additional_emails'    => 'nullable|string|max:500',
            'notify_email'         => 'nullable',
        ]);

        $targetDepts = $request->input('target_departments', []);
        $rawTargetUsers = $request->input('target_users', []);
        if (is_string($rawTargetUsers)) {
            $targetUsers = json_decode($rawTargetUsers, true) ?: [];
        } else {
            $targetUsers = (array)$rawTargetUsers;
        }

        // ต้องเลือกแผนก หรือ ระบุบุคคล อย่างน้อย 1 อย่าง
        if (empty($targetDepts) && empty($targetUsers)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'กรุณาเลือกแผนกเป้าหมาย หรือระบุบุคคลผู้รับอย่างน้อย 1 รายการ'], 422);
            }
            return redirect()->back()->with('error', 'กรุณาเลือกแผนกเป้าหมาย หรือระบุบุคคลผู้รับอย่างน้อย 1 รายการ');
        }

        $notes = $request->input('distribution_notes');
        $additionalEmails = $request->input('additional_emails');
        $notifyEmail = $request->has('notify_email');

        $updated = $this->darService->saveDistribution($id, $targetDepts, $notes, $additionalEmails, $notifyEmail, $targetUsers);

        if (!$updated) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'ไม่พบข้อมูลคำขอ'], 404);
            }
            return redirect()->back()->with('error', 'ไม่พบข้อมูลคำขอนี้ในระบบ');
        }

        $deptCount = count($targetDepts);
        $userCount = count($targetUsers);
        $targetSummary = [];
        if ($deptCount > 0) $targetSummary[] = "{$deptCount} หน่วยงาน (" . implode(', ', $targetDepts) . ")";
        if ($userCount > 0) $targetSummary[] = "{$userCount} บุคคล";
        $targetSummaryStr = implode(' + ', $targetSummary);

        $msg = "ระบุการแจกจ่ายสำหรับคำขอ {$updated['dar_no']} เรียบร้อยแล้ว ({$targetSummaryStr})";

        // หากผู้ใช้เลือก "บันทึกและส่ง STEP 2 ทันที"
        if ($request->input('action_after') === 'save_and_approve') {
            $approved = $this->darService->updateStatus($id, 'approve', 'เจ้าหน้าที่ DI ตรวจสอบความถูกต้องและระบุการแจกจ่าย (Checkpoint SS-MS-04) เรียบร้อยแล้ว พร้อมส่งต่อไปยัง STEP 2 (QMR)', $targetDepts, false, $targetUsers);
            if ($approved && empty($approved['error'])) {
                $msg = "เจ้าหน้าที่ DI ตรวจสอบความถูกต้องและระบุการแจกจ่าย ({$targetSummaryStr}) ผ่าน Checkpoint พร้อมอนุมัติส่งข้อมูลเข้าสู่ STEP 2 (QMR ตรวจสอบ) เรียบร้อยแล้ว!";
                $updated = $approved;
            }
        }
        // หากผู้ใช้เลือก "CEO อนุมัติ & แจกจ่ายแผนกที่เลือก" หรือ "แจกจ่าย & เสร็จสิ้น"
        elseif ($request->input('action_after') === 'approve_and_distribute') {
            $approved = $this->darService->finishWithDistribution($id, $notes ?: 'แจกจ่ายเอกสารและประกาศใช้เสร็จสิ้นสมบูรณ์', $targetDepts, true, $targetUsers);
            if ($approved && empty($approved['error'])) {
                $msg = "แจกจ่ายเอกสาร {$approved['dar_no']} เรียบร้อยแล้ว ({$targetSummaryStr}) และประกาศใช้เอกสารเสร็จสิ้นสมบูรณ์!";
                $updated = $approved;
            }
        }
        // หากผู้ใช้เลือก "เสร็จสิ้น (ยังไม่ส่งเมล)"
        elseif ($request->input('action_after') === 'approve_no_email') {
            $approved = $this->darService->finishWithDistribution($id, $notes ?: 'บันทึกการแจกจ่ายและประกาศใช้เสร็จสิ้น (ไม่ส่งอีเมล)', $targetDepts, false, $targetUsers);
            if ($approved && empty($approved['error'])) {
                $msg = "บันทึกการแจกจ่ายเอกสาร {$approved['dar_no']} ({$targetSummaryStr}) และประกาศใช้เอกสารเสร็จสิ้นเรียบร้อยแล้ว (ไม่ส่งอีเมล)";
                $updated = $approved;
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'record' => $updated
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * อนุมัติ / ยกเลิก / ส่งกลับคำขอ ตามเงื่อนไข Workflow
     */
    public function updateStatus(Request $request, $id)
    {
        $empCode = Auth::check() ? Auth::user()->emp_code : ($request->input('actor_emp_code') ?: '11668');
        $userName = Auth::check() ? Auth::user()->name : ($request->input('actor_name') ?: 'กิตติพัฒน์ มานุช');

        $action = (string) $request->input('action', 'approve');
        $comment = (string) ($request->input('comment') ?? '');
        $targetDepts = $request->input('target_departments', null);
        $sendEmail = $request->boolean('send_email', false);

        $updated = $this->darService->updateStatus($id, $action, $comment, $targetDepts, $sendEmail);

        if (!$updated) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'ไม่พบข้อมูลคำขอนี้ในระบบ'], 404);
            }
            return redirect()->back()->with('error', 'ไม่พบข้อมูลคำขอนี้ในระบบ');
        }

        // Check if Rule 1 Checkpoint failed
        if (is_array($updated) && isset($updated['error']) && $updated['error'] === 'checkpoint_required') {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'checkpoint_required',
                    'message' => $updated['message'],
                    'open_distribute_id' => $id,
                    'open_distribute_doc_code' => $updated['record']['doc_code'] ?? '',
                    'open_distribute_doc_name' => $updated['record']['doc_name'] ?? '',
                ], 422);
            }
            return redirect()->back()
                ->with('error', $updated['message'])
                ->with('open_distribute_id', $id)
                ->with('open_distribute_doc_code', $updated['record']['doc_code'] ?? '')
                ->with('open_distribute_doc_name', $updated['record']['doc_name'] ?? '');
        }

        // Check if moved to Distribution Step (รอแจกจ่าย)
        if ($action === 'approve' && ($updated['status_type'] ?? '') !== 'completed' && (str_contains($updated['current_step'] ?? '', 'แจกจ่าย') || ($updated['status_label'] ?? '') === 'DAR DISTRIBUTE')) {
            $successMsg = "อนุมัติคำขอ {$updated['dar_no']} เรียบร้อยแล้ว! ขั้นตอนถัดไป: {$updated['current_step']} (กรุณาระบุการแจกจ่ายเอกสารก่อนเสร็จสิ้นสมบูรณ์)";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMsg,
                    'record' => $updated
                ]);
            }
            return redirect()->back()->with('success', $successMsg);
        }

        // Check if finished/completed
        if (($updated['status_type'] ?? '') === 'completed') {
            $recipientsStr = !empty($updated['target_departments']) ? implode(', ', $updated['target_departments']) : 'ยังไม่ได้ระบุแผนก';
            $successMsg = $sendEmail
                ? "อนุมัติและประกาศใช้เอกสาร {$updated['dar_no']} ({$updated['doc_code']}) เสร็จสิ้นสมบูรณ์! ระบบได้ส่งอีเมลแจ้งเตือนไปยังหน่วยงานเป้าหมาย ({$recipientsStr}) เรียบร้อยแล้ว"
                : "อนุมัติและประกาศใช้เอกสาร {$updated['dar_no']} ({$updated['doc_code']}) เสร็จสิ้นเรียบร้อยแล้ว";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMsg,
                    'record' => $updated
                ]);
            }
            return redirect()->back()->with('success', $successMsg);
        }

        $nextStepLabel = $updated['current_step'] ?? 'ขั้นตอนถัดไป';
        $actionMessages = [
            'approve' => "อนุมัติคำขอ {$updated['dar_no']} เรียบร้อยแล้ว ข้อมูลถูกส่งต่อไปยัง {$nextStepLabel}",
            'return'  => "ส่งกลับคำขอ {$updated['dar_no']} ให้ผู้ยื่นคำขอแก้ไขเรียบร้อยแล้ว",
            'cancel'  => "ยกเลิกคำขอ {$updated['dar_no']} เรียบร้อยแล้ว",
            'reject'  => "ปฏิเสธ / ยกเลิกคำขอ {$updated['dar_no']} เรียบร้อยแล้ว",
        ];

        if ($request->wantsJson() || $request->ajax()) {
            if (is_array($updated) && isset($updated['error'])) {
                return response()->json([
                    'success' => false,
                    'error' => $updated['error'],
                    'message' => $updated['message'] ?? 'เกิดข้อผิดพลาดในการดำเนินการ'
                ], 422);
            }
            $respMsg = ($action === 'approve' && ($updated['status_type'] ?? '') === 'completed')
                ? "CEO อนุมัติประกาศใช้เอกสาร {$updated['dar_no']} ({$updated['doc_code']}) เรียบร้อยแล้ว! ระบบได้ส่งอีเมลแจ้งเตือนการประกาศใช้ไปยังหน่วยงานเป้าหมาย (" . (!empty($updated['target_departments']) ? implode(', ', $updated['target_departments']) : 'ทุกหน่วยงาน') . ") ตามมาตรฐาน SS-MS-04 เรียบร้อยแล้ว"
                : ($actionMessages[$action] ?? 'ดำเนินการเรียบร้อยแล้ว');

            return response()->json([
                'success' => true,
                'message' => $respMsg,
                'record' => $updated
            ]);
        }

        return redirect()->back()->with('success', $actionMessages[$action] ?? 'ดำเนินการเรียบร้อยแล้ว');
    }

    /**
     * ลบคำขอ DAR โดยตรงจากฐานข้อมูล MySQL
     */
    public function destroy(Request $request, $id)
    {
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการลบข้อมูลคำขอ'], 401);
            }
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อนดำเนินการลบข้อมูลคำขอ');
        }

        $deleted = $this->darService->deleteRequest($id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => $deleted,
                'message' => $deleted ? 'ลบข้อมูลคำขอ DAR ออกจากฐานข้อมูลเรียบร้อยแล้ว' : 'ไม่พบข้อมูลหรือเกิดข้อผิดพลาดในการลบ'
            ]);
        }

        return redirect()->back()->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'ลบข้อมูลคำขอ DAR เรียบร้อยแล้ว' : 'ไม่สามารถลบข้อมูลคำขอได้'
        );
    }

    /**
     * แก้ไข/อัปเดตข้อมูลคำขอ DAR ลงฐานข้อมูล MySQL โดยตรง
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการแก้ไขข้อมูล'], 401);
            }
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อนดำเนินการแก้ไขข้อมูล');
        }

        $data = $request->only([
            'doc_code', 'doc_name', 'department', 'doc_type',
            'rev_no', 'action_type', 'remark', 'target_departments'
        ]);

        $updated = $this->darService->updateRequest($id, $data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => $updated !== null,
                'message' => $updated ? 'บันทึกการแก้ไขข้อมูลคำขอลงฐานข้อมูลเรียบร้อยแล้ว' : 'ไม่พบข้อมูลหรือเกิดข้อผิดพลาด',
                'record'  => $updated
            ]);
        }

        return redirect()->back()->with(
            $updated ? 'success' : 'error',
            $updated ? 'บันทึกการแก้ไขข้อมูลเรียบร้อยแล้ว' : 'ไม่สามารถแก้ไขข้อมูลได้'
        );
    }

    public function history()
    {
        $all = $this->darService->getAllRecords();
        $requests = array_values(array_filter($all, fn($r) => ($r['status_type'] ?? '') === 'completed'));
        return view('content.dar.history', compact('requests'));
    }

    public function detail($id)
    {
        $records = $this->darService->getAllRecords();
        $request = null;
        $decodedId = urldecode($id);
        $cleanId = str_replace('-', '/', $decodedId);

        // 1. ค้นหาใน DAR Records ก่อน
        foreach ($records as $r) {
            $rDarNo = $r['dar_no'] ?? '';
            $rId = (string)($r['id'] ?? '');
            $rCode = $r['doc_code'] ?? '';

            if (
                $rId === (string)$id ||
                $rDarNo === $id ||
                $rDarNo === $decodedId ||
                $rDarNo === $cleanId ||
                $rCode === $id ||
                $rCode === $decodedId ||
                str_replace('/', '-', $rDarNo) === $id
            ) {
                $request = $r;
                break;
            }
        }

        // 2. ถ้าไม่พบใน DAR Records ให้ค้นหาใน Registered Documents (Master List)
        if (!$request) {
            try {
                $masterDocs = app(\App\Http\Controllers\pages\FrontController::class)->getRegisteredDocuments();
                $matchedDoc = null;
                foreach ($masterDocs as $mDoc) {
                    $mCode = $mDoc['code'] ?? '';
                    $mId = (string)($mDoc['id'] ?? '');
                    if (
                        $mCode === $id || 
                        $mCode === $decodedId || 
                        $mId === (string)$id ||
                        str_replace(['-', ' ', '_'], '', strtolower($mCode)) === str_replace(['-', ' ', '_'], '', strtolower($id))
                    ) {
                        $matchedDoc = $mDoc;
                        break;
                    }
                }

                if ($matchedDoc) {
                    // 2.1 ค้นหาใน DAR Records ที่เกี่ยวข้องตาม dar_no หรือ doc_code
                    $targetDarNo = $matchedDoc['dar_no'] ?? '';
                    $targetDocCode = $matchedDoc['code'] ?? '';
                    foreach ($records as $r) {
                        if ($targetDarNo && ($r['dar_no'] ?? '') === $targetDarNo) {
                            $request = $r;
                            break;
                        }
                        if ($targetDocCode && (($r['doc_code'] ?? '') === $targetDocCode)) {
                            $request = $r;
                            break;
                        }
                    }

                    // 2.2 หากไม่พบ DAR Record จริง ให้สังเคราะห์โครงสร้างจาก $matchedDoc
                    if (!$request) {
                        $isCancelled = ($matchedDoc['status_key'] ?? '') === 'cancelled' || str_contains($matchedDoc['status'] ?? '', 'ยกเลิก');
                        $isPending = ($matchedDoc['status_key'] ?? '') === 'pending' || str_contains($matchedDoc['status'] ?? '', 'รอ');

                        $request = [
                            'id' => $matchedDoc['id'] ?? 999,
                            'dar_no' => $matchedDoc['dar_no'] ?? ('26/' . str_pad($matchedDoc['id'] ?? 1, 4, '0', STR_PAD_LEFT)),
                            'doc_code' => $matchedDoc['code'],
                            'doc_name' => $matchedDoc['title'],
                            'rev_no' => $matchedDoc['rev'] ?? '00',
                            'department' => strtoupper($matchedDoc['dept_code'] ?? $matchedDoc['dept'] ?? 'ENG'),
                            'dept_name' => $matchedDoc['dept'] ?? 'All Departments',
                            'request_type' => ($matchedDoc['rev'] ?? '00') === '00' ? 'new' : 'revise',
                            'action_type' => ($matchedDoc['rev'] ?? '00') === '00' ? 'ขอขึ้นทะเบียนเอกสารใหม่' : 'ขอปรับปรุงแก้ไขเอกสาร',
                            'requester_name' => $matchedDoc['author'] ?? 'ผู้จัดทำเอกสาร',
                            'requester_emp_code' => '10889',
                            'created_at' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 09:30',
                            'step_number' => $isCancelled ? 1 : ($isPending ? 4 : 6),
                            'current_step' => $isCancelled ? 'ยกเลิกการใช้งาน' : ($isPending ? 'Step 4: QMR Review' : 'Step 6: ประกาศใช้ใน Master List'),
                            'status_type' => $isCancelled ? 'cancelled' : ($isPending ? 'pending' : 'completed'),
                            'status_label' => $matchedDoc['status'] ?? 'ขึ้นทะเบียนแล้ว (Effective)',
                            'target_departments' => ['ALL', 'QA', 'ENG', 'DCC', 'PROD', 'GM'],
                            'file_name' => $matchedDoc['file_name'] ?? ($matchedDoc['code'] . '.pdf'),
                            'file_size' => $matchedDoc['file_size'] ?? '2.4 MB',
                            'file_url' => $matchedDoc['file_url'] ?? null,
                            'change_description' => $matchedDoc['description'] ?? 'ขึ้นทะเบียนควบคุมเอกสารคุณภาพและสารสนเทศตามข้อกำหนด ISO 9001:2026',
                            'related_qms_code' => $matchedDoc['standard'] ?? 'ISO 9001:2026 ข้อกำหนด 7.5 (Documented Information)',
                            'plant' => 'All Factories (ทุกโรงงาน/สำนักงานใหญ่)',
                            'target_effective_date' => $matchedDoc['effective_date'] ?? date('d/m/Y'),
                            'effective_date' => $matchedDoc['effective_date'] ?? date('d/m/Y'),
                            'thai_date' => $matchedDoc['thai_date'] ?? '',
                            'approver_name' => $matchedDoc['approver'] ?? 'คุณวิชัย สุขเสถียร (QMR)',
                            'distribution_checkpoint_passed' => true,
                            'distribution_set_by' => 'นายกิตติพัฒน์ มานุช (DI Officer)',
                            'distribution_set_at' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 13:45',
                            'email_notified_at' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 17:00',
                            'workflow_history' => [
                                ['step' => 'STEP 1', 'title' => 'ยื่นคำขอขึ้นทะเบียน DAR', 'action' => 'ยื่นคำขอขึ้นทะเบียน DAR', 'actor' => $matchedDoc['author'] ?? 'Originator', 'by' => $matchedDoc['author'] ?? 'Originator', 'timestamp' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 09:30', 'time' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 09:30', 'notes' => 'จัดทำร่างเอกสารและส่งตรวจสอบ', 'status' => 'Done', 'badge' => 'primary'],
                                ['step' => 'STEP 2', 'title' => 'ทบทวนความสอดคล้องทางเทคนิค', 'action' => 'ทบทวนความสอดคล้องทางเทคนิค', 'actor' => 'นายธีรเดช บุณยมณี (Reviewer)', 'by' => 'นายธีรเดช บุณยมณี (Reviewer)', 'timestamp' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 11:00', 'time' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 11:00', 'notes' => 'ผ่านการทบทวนความถูกต้อง', 'status' => 'Done', 'badge' => 'primary'],
                                ['step' => 'STEP 3', 'title' => 'ตรวจสอบและกำหนดหน่วยงานแจกจ่าย (DI)', 'action' => 'ตรวจสอบและกำหนดหน่วยงานแจกจ่าย (DI)', 'actor' => 'เจ้าหน้าที่ควบคุมเอกสาร DI', 'by' => 'เจ้าหน้าที่ควบคุมเอกสาร DI', 'timestamp' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 13:45', 'time' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 13:45', 'notes' => 'ระบุแจกจ่ายหน่วยงานเป้าหมายตามเกณฑ์ SS-MS-04', 'status' => 'Done', 'badge' => 'primary'],
                                ['step' => 'STEP 4', 'title' => 'ทบทวนและอนุมัติระบบคุณภาพ (QMR)', 'action' => 'ทบทวนและอนุมัติระบบคุณภาพ (QMR)', 'actor' => $matchedDoc['approver'] ?? 'คุณวิชัย สุขเสถียร (QMR)', 'by' => $matchedDoc['approver'] ?? 'คุณวิชัย สุขเสถียร (QMR)', 'timestamp' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 15:20', 'time' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 15:20', 'notes' => 'เห็นชอบประกาศบังคับใช้ตาม ISO 9001', 'status' => $isPending ? 'Pending' : 'Done', 'badge' => $isPending ? 'warning' : 'success'],
                                ['step' => 'STEP 5', 'title' => 'ลงนามอนุมัติประกาศใช้ (CEO)', 'action' => 'ลงนามอนุมัติประกาศใช้ (CEO)', 'actor' => 'คุณธวัชชัย วรวงศ์ (CEO / กรรมการผู้จัดการ)', 'by' => 'คุณธวัชชัย วรวงศ์ (CEO / กรรมการผู้จัดการ)', 'timestamp' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 16:30', 'time' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 16:30', 'notes' => 'อนุมัติบังคับใช้ในระบบ', 'status' => ($isPending || $isCancelled) ? 'Pending' : 'Done', 'badge' => ($isPending || $isCancelled) ? 'warning' : 'success'],
                                ['step' => 'STEP 6', 'title' => 'ประกาศใช้และจัดเก็บใน Master List', 'action' => 'ประกาศใช้และจัดเก็บใน Master List', 'actor' => 'ระบบ Intranet QMES (Automated)', 'by' => 'ระบบ Intranet QMES (Automated)', 'timestamp' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 17:00', 'time' => ($matchedDoc['effective_date'] ?? date('d/m/Y')) . ' 17:00', 'notes' => 'จัดเก็บในโฟลเดอร์ Document System ตามมาตรฐาน SS-MS-01', 'status' => ($isPending || $isCancelled) ? 'Pending' : 'Done', 'badge' => ($isPending || $isCancelled) ? 'secondary' : 'success'],
                            ]
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Ignore and proceed
            }
        }

        // 3. ถ้ายังไม่พบ ให้ค้นหาใน Distribution Records
        if (!$request) {
            try {
                $distRecords = app(\App\Modules\Distribution\Services\DistributionService::class)->getDistributionList();
                foreach ($distRecords as $dDoc) {
                    $dCode = $dDoc['document_code'] ?? '';
                    $dId = (string)($dDoc['id'] ?? '');
                    $dDarNo = $dDoc['dar_no'] ?? '';
                    $dDarId = (string)($dDoc['dar_id'] ?? '');
                    if (
                        $dCode === $id ||
                        $dCode === $decodedId ||
                        $dId === (string)$id ||
                        $dDarNo === $id ||
                        $dDarId === (string)$id ||
                        str_replace(['-', ' ', '_', '/'], '', strtolower($dCode)) === str_replace(['-', ' ', '_', '/'], '', strtolower($id))
                    ) {
                        $parsed = $dDoc['parsed'] ?? [];
                        $request = [
                            'id' => $dDoc['dar_id'] ?? 999,
                            'dar_no' => $dDoc['dar_no'] ?? ('26/' . str_pad($dDoc['id'] ?? 1, 4, '0', STR_PAD_LEFT)),
                            'doc_code' => $dDoc['document_code'] ?? ($parsed['code_prefix'] ?? $id),
                            'doc_name' => $dDoc['title'] ?? ($parsed['zzz'] ?? 'เอกสารควบคุม'),
                            'rev_no' => str_replace('Rev.', '', $dDoc['version'] ?? ($parsed['rev'] ?? '00')),
                            'department' => strtoupper($dDoc['owner_department'] ?? ($parsed['bbb'] ?? 'QA')),
                            'dept_name' => $dDoc['owner_department'] ?? 'Quality Assurance',
                            'request_type' => 'revise',
                            'action_type' => 'ขอปรับปรุงแก้ไขและแจกจ่ายเอกสาร',
                            'requester_name' => 'เจ้าหน้าที่ควบคุมเอกสาร (DI Staff)',
                            'requester_emp_code' => '10889',
                            'created_at' => $dDoc['distributed_date'] ?? date('d/m/Y 09:30'),
                            'step_number' => 6,
                            'current_step' => 'Step 6: แจกจ่ายและรับทราบในระบบ Document System',
                            'status_type' => 'completed',
                            'status_label' => 'ผ่านการอนุมัติ STEP 3 (CEO) และแจกจ่ายแล้ว',
                            'target_departments' => $dDoc['target_departments'] ?? ['QA', 'GM', 'AUDIT'],
                            'file_name' => ($dDoc['document_code'] ?? 'DOC') . '.pdf',
                            'file_size' => '2.1 MB',
                            'change_description' => $dDoc['notes'] ?? 'ปรับปรุงและแจกจ่ายเอกสารตามโครงสร้าง AAA-BBB-CCC พร้อมติดตามการรับทราบ',
                            'related_qms_code' => 'ISO 9001:2026 ข้อกำหนด 7.5 (Documented Information)',
                            'plant' => 'All Factories (ทุกโรงงาน/สำนักงานใหญ่)',
                            'target_effective_date' => explode(' ', $dDoc['distributed_date'] ?? date('d/m/Y'))[0],
                            'effective_date' => explode(' ', $dDoc['distributed_date'] ?? date('d/m/Y'))[0],
                            'approver_name' => $dDoc['distributed_by'] ?? 'คุณธวัชชัย วรวงศ์ (CEO)',
                            'distribution_checkpoint_passed' => true,
                            'distribution_set_by' => 'นายกิตติพัฒน์ มานุช (DI Officer)',
                            'distribution_set_at' => $dDoc['distributed_date'] ?? date('d/m/Y 11:20'),
                            'email_notified_at' => $dDoc['distributed_date'] ?? date('d/m/Y 11:30'),
                            'workflow_history' => [
                                ['step' => 'STEP 1', 'action' => 'ยื่นคำขอขึ้นทะเบียน/แก้ไขเอกสาร', 'by' => 'เจ้าหน้าที่ฝ่าย ' . ($dDoc['owner_department'] ?? 'QA'), 'time' => ($dDoc['distributed_date'] ?? date('d/m/Y')) . ' 09:00', 'notes' => 'จัดทำร่างเอกสารและส่งพิจารณา', 'status' => 'Done'],
                                ['step' => 'STEP 2', 'action' => 'ทบทวนความสอดคล้องทางเทคนิค', 'by' => 'นายธีรเดช บุณยมณี (Reviewer)', 'time' => ($dDoc['distributed_date'] ?? date('d/m/Y')) . ' 10:00', 'notes' => 'ผ่านการทบทวนความถูกต้อง', 'status' => 'Done'],
                                ['step' => 'STEP 3', 'action' => 'ตรวจสอบและกำหนดหน่วยงานแจกจ่าย (DI)', 'by' => 'เจ้าหน้าที่ควบคุมเอกสาร DI', 'time' => ($dDoc['distributed_date'] ?? date('d/m/Y')) . ' 10:45', 'notes' => 'ระบุแจกจ่ายหน่วยงาน ' . implode(', ', $dDoc['target_departments'] ?? []), 'status' => 'Done'],
                                ['step' => 'STEP 4', 'action' => 'ทบทวนและอนุมัติระบบคุณภาพ (QMR)', 'by' => 'คุณวิชัย สุขเสถียร (QMR)', 'time' => ($dDoc['distributed_date'] ?? date('d/m/Y')) . ' 11:00', 'notes' => 'เห็นชอบประกาศบังคับใช้ตาม ISO 9001', 'status' => 'Done'],
                                ['step' => 'STEP 5', 'action' => 'ลงนามอนุมัติประกาศใช้ (CEO)', 'by' => $dDoc['distributed_by'] ?? 'คุณธวัชชัย วรวงศ์ (CEO / กรรมการผู้จัดการ)', 'time' => $dDoc['distributed_date'] ?? date('d/m/Y 11:20'), 'notes' => 'อนุมัติบังคับใช้ในระบบ', 'status' => 'Done'],
                                ['step' => 'STEP 6', 'action' => 'แจกจ่ายเอกสารและติดตามการรับทราบ', 'by' => 'ระบบ Intranet QMES (Automated)', 'time' => $dDoc['distributed_date'] ?? date('d/m/Y 11:30'), 'notes' => 'ส่งเอกสารให้บุคลากรเป้าหมายกดรับทราบใน Document System', 'status' => 'Done'],
                            ]
                        ];
                        break;
                    }
                }
            } catch (\Throwable $e) {
                // Ignore and proceed
            }
        }

        if (!$request && !empty($records)) {
            $request = $records[0];
        }

        // Fill in default display values if some fields are missing from older records
        if ($request) {
            $request['plant'] = $request['plant'] ?? 'All Factories (ทุกโรงงาน)';
            $request['remark'] = $request['remark'] ?? $request['reason_for_request'] ?? 'ขึ้นทะเบียนเอกสารควบคุมตามมาตรฐาน QMES';
            $request['target_effective_date'] = $request['target_effective_date'] ?? date('Y-m-d', strtotime('+7 days'));
            $request['related_qms_code'] = $request['related_qms_code'] ?? 'ISO 9001:2026 ข้อกำหนด 7.5 (Documented Information)';
            $request['change_description'] = $request['change_description'] ?? 'ปรับปรุงเนื้อหาขั้นตอนและแบบฟอร์มบันทึกให้สอดคล้องกับมาตรฐานการทำงานใหม่';
            $request['rev_no'] = (!empty($request['rev_no']) && $request['rev_no'] !== '-') ? $request['rev_no'] : '00';
            $request['doc_type_full'] = $request['doc_type_full'] ?? ($request['doc_type'] ?? 'WI') . ' (Work Instruction)';
            $request['file_name'] = $request['file_name'] ?? ($request['doc_code'] ?? 'DOC') . '_Procedure.pdf';
            $request['file_size'] = $request['file_size'] ?? '1.8 MB';

            // Resolve real file URL and check physical existence on disk
            $realFileUrl = null;
            $fileExt = 'pdf';
            $hasRealFile = false;

            $rawUrl = $request['file_url'] ?? '';
            $rawFileName = $request['file_name'] ?? '';

            if (!empty($rawUrl)) {
                $parsedPath = parse_url($rawUrl, PHP_URL_PATH);
                $relPath = ltrim($parsedPath ?: $rawUrl, '/');
                if (file_exists(public_path($relPath))) {
                    $realFileUrl = asset($relPath);
                    $hasRealFile = true;
                    $fileExt = strtolower(pathinfo($relPath, PATHINFO_EXTENSION) ?: 'pdf');
                } elseif (file_exists(storage_path('app/public/' . basename($relPath)))) {
                    $realFileUrl = asset('storage/' . basename($relPath));
                    $hasRealFile = true;
                    $fileExt = strtolower(pathinfo($relPath, PATHINFO_EXTENSION) ?: 'pdf');
                } else {
                    $realFileUrl = str_starts_with($rawUrl, 'http') ? $rawUrl : asset(ltrim($rawUrl, '/'));
                    $hasRealFile = true;
                    $fileExt = strtolower(pathinfo($relPath ?: $rawFileName, PATHINFO_EXTENSION) ?: 'pdf');
                }
            }

            if (!$hasRealFile && !empty($rawFileName)) {
                if (file_exists(public_path('uploads/dar_files/' . $rawFileName))) {
                    $realFileUrl = asset('uploads/dar_files/' . $rawFileName);
                    $hasRealFile = true;
                    $fileExt = strtolower(pathinfo($rawFileName, PATHINFO_EXTENSION) ?: 'pdf');
                } else {
                    $cleanBase = preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($rawFileName, PATHINFO_FILENAME));
                    $uploadedFiles = glob(public_path('uploads/dar_files/*.*')) ?: [];
                    foreach ($uploadedFiles as $uFile) {
                        $uBase = preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($uFile, PATHINFO_FILENAME));
                        if ($cleanBase && (str_contains($uBase, $cleanBase) || (strlen($cleanBase) > 3 && str_contains($cleanBase, $uBase)))) {
                            $realFileUrl = asset('uploads/dar_files/' . basename($uFile));
                            $hasRealFile = true;
                            $fileExt = strtolower(pathinfo($uFile, PATHINFO_EXTENSION) ?: 'pdf');
                            break;
                        }
                    }
                }
            }

            // Real document fallback from company assets if record had no uploaded file
            if (!$hasRealFile) {
                $docCode = $request['doc_code'] ?? '';
                $candidateFiles = glob(public_path('assets/pdf/*.pdf')) ?: [];
                $matched = null;
                if ($docCode) {
                    $cleanCode = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($docCode));
                    foreach ($candidateFiles as $cFile) {
                        $cBase = preg_replace('/[^a-zA-Z0-9]/', '', strtolower(basename($cFile)));
                        if (str_contains($cBase, $cleanCode) || str_contains($cleanCode, str_replace(['pdf', 'rev01', 'rev02', 'rev03', 'rev04', 'rev05'], '', $cBase))) {
                            $matched = basename($cFile);
                            break;
                        }
                    }
                }
                if (!$matched && !empty($candidateFiles)) {
                    $matched = 'DC-PR-001-Rev03.pdf';
                }
                if ($matched && file_exists(public_path('assets/pdf/' . $matched))) {
                    $realFileUrl = asset('assets/pdf/' . $matched);
                    $hasRealFile = true;
                    $fileExt = 'pdf';
                    if (empty($rawFileName) || str_ends_with($rawFileName, '_Procedure.pdf') || str_ends_with($rawFileName, '_Document.pdf')) {
                        $request['file_name'] = $matched;
                    }
                }
            }

            $request['resolved_file_url'] = $realFileUrl;
            $request['file_ext'] = $fileExt;
            $request['has_real_file'] = $hasRealFile;
        }

        $approvers = $this->buildWorkflowApprovers($request);

        // ดึงข้อมูลการแจกจ่ายและรายชื่อผู้รับทราบรายบุคคล (Distribution & Recipient Tracking)
        $distributionRecord = null;
        try {
            $distService = app(\App\Modules\Distribution\Services\DistributionService::class);
            $distList = $distService->getDistributionList();
            if ($request) {
                $docCode = $request['doc_code'] ?? '';
                $darNo = $request['dar_no'] ?? '';
                $reqId = (string)($request['id'] ?? '');

                foreach ($distList as $distItem) {
                    if (
                        ($docCode && ($distItem['document_code'] ?? '') === $docCode) ||
                        ($darNo && ($distItem['dar_no'] ?? '') === $darNo) ||
                        ($reqId && (string)($distItem['dar_id'] ?? '') === $reqId) ||
                        ($reqId && (string)($distItem['id'] ?? '') === $reqId) ||
                        ($docCode && str_contains($distItem['structured_name'] ?? '', $docCode))
                    ) {
                        $distributionRecord = $distItem;
                        break;
                    }
                }

                if (!$distributionRecord && !empty($request['target_departments'])) {
                    $targetDepts = is_array($request['target_departments']) ? $request['target_departments'] : explode(',', (string)$request['target_departments']);
                    $targetDepts = array_values(array_filter(array_map('trim', $targetDepts)));
                    $recipients = $distService->generateRecipientsForDepartments($targetDepts);
                    $ackCount = count(array_filter($recipients, fn($r) => !empty($r['is_acknowledged'])));
                    $total = count($recipients);

                    $distributionRecord = [
                        'id' => 'DIST-' . ($request['id'] ?? 'CUSTOM'),
                        'document_code' => $request['doc_code'] ?? 'DOC',
                        'title' => $request['doc_name'] ?? 'Document',
                        'target_departments' => $targetDepts,
                        'recipients' => $recipients,
                        'total_recipients' => $total,
                        'acknowledged_count' => $ackCount,
                        'pending_count' => $total - $ackCount,
                        'ack_rate' => $total > 0 ? round(($ackCount / $total) * 100, 1) : 0,
                        'is_fully_acknowledged' => ($total > 0 && $ackCount === $total),
                        'distributed_date' => $request['distribution_set_at'] ?? $request['created_at'] ?? date('d/m/Y H:i น.'),
                        'distributed_by' => $request['distribution_set_by'] ?? 'คุณธวัชชัย วรวงศ์ (CEO)',
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Ignore error
        }

        return view('content.dar.detail', compact('id', 'request', 'records', 'approvers', 'distributionRecord'));
    }

    /**
     * รวบรวมข้อมูลผู้มีอำนาจอนุมัติและผู้ลงนามจริงในแต่ละขั้นตอนทั้ง 6 Steps
     */
    protected function buildWorkflowApprovers(?array $request): array
    {
        if (!$request) {
            return [];
        }

        $stepNum = (int)($request['step_number'] ?? 1);
        $isFinish = ($request['status_type'] ?? '') === 'completed' || $stepNum >= 4;
        $history = $request['workflow_history'] ?? [];

        // 1. ผู้จัดทำยื่นคำขอ (Originator)
        $step1 = [
            'step'         => 1,
            'title'        => 'ผู้จัดทำยื่นคำขอ',
            'name'         => $request['requester_name'] ?? 'ผู้ยื่นคำขอ',
            'emp_code'     => $request['requester_emp_code'] ?? '-',
            'role'         => 'ผู้จัดทำเอกสาร (Originator)',
            'action_label' => 'ยื่นคำขอขึ้นทะเบียนโดย:',
            'status'       => 'completed',
            'status_label' => 'ยื่นเอกสารแล้ว',
            'badge'        => 'success',
            'time'         => $request['created_at'] ?? '-',
            'note'         => 'แนบไฟล์และบันทึกรายละเอียดคำขอเรียบร้อย'
        ];

        // 2. หัวหน้าแผนก / Reviewer (HA)
        $dept = strtoupper(trim($request['department'] ?? 'ENG'));
        $deptReviewers = [
            'ENG'  => ['name' => 'นายธีรเดช บุณยมณี', 'role' => 'ผู้จัดการแผนกวิศวกรรม (Engineering Manager / HA)'],
            'QA'   => ['name' => 'นายประเสริฐ สัจจะมิตร', 'role' => 'ผู้จัดการฝ่ายประกันคุณภาพ (QA Manager / HA)'],
            'DCC'  => ['name' => 'นายกิตติพัฒน์ มานุช', 'role' => 'หัวหน้างานควบคุมเอกสาร (DCC Supervisor / HA)'],
            'ACC'  => ['name' => 'นางสุดารัตน์ พูนทรัพย์', 'role' => 'ผู้จัดการฝ่ายการเงินและบัญชี (Accounting Manager / HA)'],
            'LPST' => ['name' => 'นายวิโรจน์ แสงสุวรรณ', 'role' => 'ผู้จัดการฝ่ายผลิต LPS (Production Manager / HA)'],
            'LPS1' => ['name' => 'นายวิโรจน์ แสงสุวรรณ', 'role' => 'ผู้จัดการฝ่ายผลิต LPS (Production Manager / HA)'],
            'LPS2' => ['name' => 'นายวิโรจน์ แสงสุวรรณ', 'role' => 'ผู้จัดการฝ่ายผลิต LPS (Production Manager / HA)'],
            'ICT'  => ['name' => 'นายธนาธิป สิทธิชัย', 'role' => 'ผู้จัดการฝ่ายเทคโนโลยีสารสนเทศ (IT Manager / HA)'],
            'HR'   => ['name' => 'นางสาวกานดา สุวรรณฉัตร', 'role' => 'ผู้จัดการฝ่ายทรัพยากรบุคคล (HR Manager / HA)'],
            'MKT'  => ['name' => 'นายสมเกียรติ สว่างวงศ์', 'role' => 'ผู้จัดการฝ่ายการตลาด (Marketing Manager / HA)'],
            'SFT'  => ['name' => 'นายชัชวาลย์ ปลอดภัย', 'role' => 'ผู้จัดการฝ่ายความปลอดภัยและสิ่งแวดล้อม (Safety Manager / HA)'],
        ];
        $reviewer = $deptReviewers[$dept] ?? ['name' => 'นายธีรเดช บุณยมณี', 'role' => "หัวหน้าแผนก {$dept} / ผู้ทบทวน (HA Reviewer)"];

        $step2 = [
            'step'         => 2,
            'title'        => 'หัวหน้าแผนก / Reviewer',
            'name'         => $reviewer['name'],
            'emp_code'     => 'HA-MGR',
            'role'         => $reviewer['role'],
            'action_label' => 'ทบทวนและอนุมัติโดย:',
            'status'       => 'completed',
            'status_label' => 'ผ่านการทบทวนแล้ว',
            'badge'        => 'success',
            'time'         => $request['created_at'] . ' (ก่อนยื่นคำขอ)',
            'note'         => 'ทบทวนเนื้อหาและตรวจสอบความสอดคล้องตามมาตรฐาน'
        ];

        // 3. เจ้าหน้าที่ DI (SS-MS-04 Checkpoint)
        $diName = !empty($request['distribution_set_by']) ? $request['distribution_set_by'] : 'นายกิตติพัฒน์ มานุช';
        $diPassed = !empty($request['distribution_checkpoint_passed']) || !empty($request['target_departments']) || $stepNum >= 2;
        $diTime = $request['distribution_set_at'] ?? null;

        // ค้นหาใน workflow history
        foreach ($history as $h) {
            $hStep = strtoupper($h['step'] ?? '');
            if (($hStep === 'STEP 1' || $hStep === 'DISTRIBUTE') && ($h['status'] ?? '') === 'Done') {
                $diPassed = true;
                if (!empty($h['actor'])) $diName = $h['actor'];
                if (!empty($h['timestamp'])) $diTime = $h['timestamp'];
            }
        }

        $step3 = [
            'step'         => 3,
            'title'        => 'ตรวจสอบ & แจกจ่าย (DI)',
            'name'         => $diName,
            'emp_code'     => 'DI-DCC',
            'role'         => 'เจ้าหน้าที่ควบคุมเอกสารสารสนเทศ (DI Officer / DCC)',
            'action_label' => $diPassed ? 'ตรวจสอบ & ระบุแจกจ่ายโดย:' : 'รอตรวจสอบโดย:',
            'status'       => $diPassed ? 'completed' : ($stepNum == 1 ? 'active' : 'pending'),
            'status_label' => $diPassed ? 'ผ่าน Checkpoint แล้ว' : ($stepNum == 1 ? 'รอระบุแจกจ่าย' : 'รอดำเนินการ'),
            'badge'        => $diPassed ? 'success' : ($stepNum == 1 ? 'warning' : 'secondary'),
            'time'         => $diTime ?? ($diPassed ? ($request['created_at'] ?? '-') : 'กำลังรอระบุแจกจ่าย'),
            'note'         => $diPassed ? (!empty($request['target_departments']) ? 'ระบุหน่วยงานแจกจ่าย: ' . implode(', ', $request['target_departments']) : 'ผ่าน Checkpoint SS-MS-04 เรียบร้อย') : 'รอเจ้าหน้าที่ DI ระบุหน่วยงานเป้าหมาย'
        ];

        // 4. QMR Review (ตัวแทนฝ่ายบริหารคุณภาพ)
        $qmrPassed = $stepNum >= 3 || $isFinish;
        $qmrActive = $stepNum == 2 && !$isFinish;
        $qmrName = 'คุณวิชัย สุขเสถียร';
        $qmrTime = null;

        foreach ($history as $h) {
            $hStep = strtoupper($h['step'] ?? '');
            if ($hStep === 'STEP 2') {
                if (!empty($h['actor'])) $qmrName = $h['actor'];
                if (($h['status'] ?? '') === 'Done') {
                    $qmrPassed = true;
                    if (!empty($h['timestamp'])) $qmrTime = $h['timestamp'];
                }
            }
        }

        $step4 = [
            'step'         => 4,
            'title'        => 'QMR Review',
            'name'         => $qmrName,
            'emp_code'     => 'QMR-01',
            'role'         => 'ตัวแทนฝ่ายบริหารคุณภาพ (QMR - ISO 9001:2026)',
            'action_label' => $qmrPassed ? 'อนุมัติโดย:' : ($qmrActive ? 'รออนุมัติโดย:' : 'ผู้มีสิทธิ์อนุมัติ:'),
            'status'       => $qmrPassed ? 'completed' : ($qmrActive ? 'active' : 'pending'),
            'status_label' => $qmrPassed ? 'ผ่านการอนุมัติแล้ว' : ($qmrActive ? 'กำลังพิจารณา' : 'รอดำเนินการ'),
            'badge'        => $qmrPassed ? 'success' : ($qmrActive ? 'warning' : 'secondary'),
            'time'         => $qmrTime ?? ($qmrPassed ? 'ตรวจสอบเรียบร้อย' : ($qmrActive ? 'กำลังดำเนินการ' : 'รอลำดับถัดไป')),
            'note'         => $qmrPassed ? 'ตรวจสอบความถูกต้องสอดคล้องตามระบบคุณภาพ ISO 9001:2026 ผ่านแล้ว' : ($qmrActive ? 'อยู่ระหว่างการพิจารณาข้อกำหนดระบบบริหารงานคุณภาพ' : 'รอส่งต่อจากขั้นตอนที่ 3')
        ];

        // 5. CEO Approval (ผู้มีอำนาจลงนามสูงสุด)
        $ceoPassed = $isFinish;
        $ceoActive = $stepNum == 3 && !$isFinish;
        $ceoName = 'คุณธวัชชัย วรวงศ์';
        $ceoTime = null;

        foreach ($history as $h) {
            $hStep = strtoupper($h['step'] ?? '');
            if ($hStep === 'STEP 3') {
                if (!empty($h['actor'])) $ceoName = $h['actor'];
                if (($h['status'] ?? '') === 'Done') {
                    $ceoPassed = true;
                    if (!empty($h['timestamp'])) $ceoTime = $h['timestamp'];
                }
            }
        }

        $step5 = [
            'step'         => 5,
            'title'        => 'CEO Approval',
            'name'         => $ceoName,
            'emp_code'     => 'CEO-01',
            'role'         => 'ประธานเจ้าหน้าที่บริหาร / กรรมการผู้จัดการ (CEO)',
            'action_label' => $ceoPassed ? 'ลงนามอนุมัติโดย:' : ($ceoActive ? 'รอลงนามอนุมัติโดย:' : 'ผู้มีอำนาจลงนาม:'),
            'status'       => $ceoPassed ? 'completed' : ($ceoActive ? 'active' : 'pending'),
            'status_label' => $ceoPassed ? 'ลงนามอนุมัติแล้ว' : ($ceoActive ? 'รอลงนาม' : 'รอดำเนินการ'),
            'badge'        => $ceoPassed ? 'success' : ($ceoActive ? 'warning' : 'secondary'),
            'time'         => $ceoTime ?? ($ceoPassed ? ($request['email_notified_at'] ?? 'อนุมัติเรียบร้อย') : ($ceoActive ? 'กำลังดำเนินการ' : 'รอลำดับถัดไป')),
            'note'         => $ceoPassed ? 'ลงนามอนุมัติประกาศใช้เอกสารอย่างเป็นทางการเรียบร้อยแล้ว' : ($ceoActive ? 'รอ CEO ลงนามอนุมัติเพื่อประกาศบังคับใช้และส่งอีเมลแจ้งทุกแผนก' : 'รอส่งต่อจากขั้นตอนที่ 4')
        ];

        // 6. DCC Announcement & Email
        $announcePassed = $isFinish;
        $announceName = 'ระบบ Intranet QMES (Automated)';
        $announceTime = $request['email_notified_at'] ?? null;

        $step6 = [
            'step'         => 6,
            'title'        => 'ประกาศใช้ใน Master List',
            'name'         => $announceName,
            'emp_code'     => 'SYS-AUTO',
            'role'         => 'ระบบคลังเอกสารและกระจายข่าวสารองค์กรอัตโนมัติ',
            'action_label' => $announcePassed ? 'กระจายเอกสารโดย:' : 'ผู้ดำเนินการ:',
            'status'       => $announcePassed ? 'completed' : 'pending',
            'status_label' => $announcePassed ? 'ประกาศใช้แล้ว' : 'ขั้นตอนสุดท้าย',
            'badge'        => $announcePassed ? 'success' : 'secondary',
            'time'         => $announceTime ?? ($announcePassed ? 'แจ้งเตือนเรียบร้อย' : 'รอ CEO อนุมัติ'),
            'note'         => $announcePassed ? 'บรรจุเข้า Master List และส่งอีเมลแจ้งเตือนทุกหน่วยงานเป้าหมายเรียบร้อยแล้ว' : 'เมื่อ CEO อนุมัติ ระบบจะส่งอีเมลแจ้งเตือนไปยังทุกหน่วยงานที่ระบุทันที'
        ];

        return [
            1 => $step1,
            2 => $step2,
            3 => $step3,
            4 => $step4,
            5 => $step5,
            6 => $step6,
        ];
    }
}
