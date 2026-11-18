<?php

namespace App\Modules\Approval\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Approval\Requests\ApprovalActionRequest;
use App\Modules\Approval\Services\ApprovalService;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    protected ApprovalService $approvalService;

    public function __construct(ApprovalService $approvalService)
    {
        $this->approvalService = $approvalService;
    }

    public function pending()
    {
        $approvals = $this->approvalService->getPendingApprovals();
        return view('content.approval.pending', compact('approvals'));
    }

    public function approved()
    {
        $approvals = $this->approvalService->getApprovedHistory();
        return view('content.approval.approved', compact('approvals'));
    }

    public function rejected()
    {
        $approvals = $this->approvalService->getRejectedHistory();
        return view('content.approval.rejected', compact('approvals'));
    }

    public function returned()
    {
        $approvals = $this->approvalService->getReturnedHistory();
        return view('content.approval.returned', compact('approvals'));
    }

    public function detail($id)
    {
        $approval = $this->approvalService->findById($id);
        return view('content.approval.detail', compact('id', 'approval'));
    }

    public function action(ApprovalActionRequest $request, $id)
    {
        $action = $request->input('action', 'approve');
        $comment = $request->input('comment', '');
        
        $darService = app(\App\Modules\DAR\Services\DarService::class);
        $updated = $darService->updateStatus($id, $action, $comment);

        return redirect()->route('approval-pending')->with('success', 'บันทึกผลการพิจารณาลงฐานข้อมูลเรียบร้อยแล้ว');
    }
}
