<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorkflowStep;
use App\Models\ApprovalAuthority;
use App\Models\User;
use App\Models\Department;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminWorkflowController extends Controller
{
    /**
     * หน้าจัดการขั้นตอนการอนุมัติ (Workflow & Approval Steps Management)
     * รองรับ: เพิ่มขั้นตอน, ลดขั้นตอน, ปิด/เปิดขั้นตอน, ปรับลำดับ, และกำหนดสิทธิ์ผู้อนุมัติ
     */
    public function index(Request $request)
    {
        $workflowCode = $request->query('workflow', 'dar_workflow');

        // รายการขั้นตอนทั้งหมด เรียงตาม sort_order
        $steps = WorkflowStep::where('workflow_code', $workflowCode)
            ->with(['authorities.user'])
            ->orderBy('sort_order')
            ->orderBy('step_no')
            ->get();

        // คำนวณสถิติภาพรวม
        $totalSteps    = $steps->count();
        $activeSteps   = $steps->where('status', 'active')->count();
        $inactiveSteps = $steps->where('status', 'inactive')->count();
        
        $totalApprovers = ApprovalAuthority::whereIn('approval_step', $steps->pluck('step_code'))
            ->where('status', 'active')
            ->distinct('emp_id')
            ->count('emp_id');

        // รายชื่อพนักงานสำหรับ Modal เพิ่มผู้อนุมัติ
        try {
            $employees = User::where('status', 'active')
                ->orWhere(function ($q) {
                    $q->whereNull('resign_date')->orWhere('resign_date', '');
                })
                ->orderBy('firstname')
                ->get();

            $deptMap = DB::connection('userkmlnew')->table('departments')->pluck('name', 'id')->toArray();
        } catch (\Throwable $e) {
            $employees = collect();
            $deptMap = [];
        }

        // รายชื่อแผนกสำหรับ Scope
        $departments = Department::where('status', 'active')->orderBy('seq')->get();

        // รายการ System Roles
        $roles = Role::where('status', 'active')->get();

        // รายการไอคอนแนะนำ
        $recommendedIcons = [
            'ti tabler-clipboard-check',
            'ti tabler-shield-check',
            'ti tabler-award',
            'ti tabler-folders',
            'ti tabler-user-check',
            'ti tabler-signature',
            'ti tabler-check',
            'ti tabler-file-certificate',
            'ti tabler-briefcase',
            'ti tabler-stamp',
            'ti tabler-circle-check',
            'ti tabler-eye-check',
        ];

        return view('content.admin.workflow', compact(
            'steps',
            'totalSteps',
            'activeSteps',
            'inactiveSteps',
            'totalApprovers',
            'employees',
            'deptMap',
            'departments',
            'roles',
            'recommendedIcons',
            'workflowCode'
        ));
    }

    /**
     * เพิ่มขั้นตอนการอนุมัติใหม่ (Add Step)
     */
    public function storeStep(Request $request)
    {
        $validated = $request->validate([
            'step_code'     => 'required|string|max:50|unique:workflow_steps,step_code',
            'name'          => 'required|string|max:150',
            'name_en'       => 'nullable|string|max:150',
            'required_role' => 'nullable|string|max:150',
            'role_slug'     => 'nullable|string|max:50',
            'sla_days'      => 'required|integer|min:1|max:60',
            'color'         => 'required|string|max:30',
            'icon'          => 'nullable|string|max:100',
            'description'   => 'nullable|string|max:1000',
            'can_approve'   => 'nullable',
            'can_reject'    => 'nullable',
            'can_return'    => 'nullable',
            'can_skip'      => 'nullable',
            'workflow_code' => 'nullable|string|max:50',
        ]);

        $wfCode = $validated['workflow_code'] ?? 'dar_workflow';

        // คำนวณลำดับขั้นตอนถัดไป
        $maxStepNo = (int) WorkflowStep::where('workflow_code', $wfCode)->max('step_no');
        $maxSort   = (int) WorkflowStep::where('workflow_code', $wfCode)->max('sort_order');

        $step = WorkflowStep::create([
            'workflow_code' => $wfCode,
            'step_code'     => Str::slug($validated['step_code'], '_'),
            'step_no'       => $maxStepNo + 1,
            'name'          => trim($validated['name']),
            'name_en'       => !empty($validated['name_en']) ? trim($validated['name_en']) : null,
            'required_role' => $validated['required_role'] ?? null,
            'role_slug'     => $validated['role_slug'] ?? null,
            'sla_days'      => (int) $validated['sla_days'],
            'can_approve'   => $request->has('can_approve'),
            'can_reject'    => $request->has('can_reject'),
            'can_return'    => $request->has('can_return'),
            'can_skip'      => $request->has('can_skip'),
            'color'         => $validated['color'],
            'icon'          => $validated['icon'] ?: 'ti tabler-clipboard-check',
            'description'   => $validated['description'] ?? null,
            'status'        => 'active',
            'sort_order'    => $maxSort + 1,
        ]);

        $this->resequenceSteps($wfCode);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'เพิ่มขั้นตอนการอนุมัติ "' . $step->name . '" เรียบร้อยแล้ว',
                'step'    => $step,
            ]);
        }

        return redirect()->back()->with('success', 'เพิ่มขั้นตอนการอนุมัติ "' . $step->name . '" เรียบร้อยแล้ว');
    }

    /**
     * แก้ไขขั้นตอนการอนุมัติ (Edit Step)
     */
    public function updateStep(Request $request, $id)
    {
        $step = WorkflowStep::findOrFail($id);

        $validated = $request->validate([
            'name'          => 'required|string|max:150',
            'name_en'       => 'nullable|string|max:150',
            'required_role' => 'nullable|string|max:150',
            'role_slug'     => 'nullable|string|max:50',
            'sla_days'      => 'required|integer|min:1|max:60',
            'color'         => 'required|string|max:30',
            'icon'          => 'nullable|string|max:100',
            'description'   => 'nullable|string|max:1000',
            'can_approve'   => 'nullable',
            'can_reject'    => 'nullable',
            'can_return'    => 'nullable',
            'can_skip'      => 'nullable',
        ]);

        $step->update([
            'name'          => trim($validated['name']),
            'name_en'       => !empty($validated['name_en']) ? trim($validated['name_en']) : null,
            'required_role' => $validated['required_role'] ?? null,
            'role_slug'     => $validated['role_slug'] ?? null,
            'sla_days'      => (int) $validated['sla_days'],
            'can_approve'   => $request->has('can_approve'),
            'can_reject'    => $request->has('can_reject'),
            'can_return'    => $request->has('can_return'),
            'can_skip'      => $request->has('can_skip'),
            'color'         => $validated['color'],
            'icon'          => $validated['icon'] ?: $step->icon,
            'description'   => $validated['description'] ?? null,
        ]);

        // ปรับปรุงชื่อขั้นตอนใน approval_authorities หากมีการเปลี่ยนชื่อ
        ApprovalAuthority::where('approval_step', $step->step_code)
            ->update(['step_name' => $step->name]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'บันทึกการแก้ไขขั้นตอน "' . $step->name . '" เรียบร้อยแล้ว',
                'step'    => $step,
            ]);
        }

        return redirect()->back()->with('success', 'บันทึกการแก้ไขขั้นตอนเรียบร้อยแล้ว');
    }

    /**
     * ลบ/ลดขั้นตอนการอนุมัติ (Delete / Reduce Step)
     */
    public function destroyStep(Request $request, $id)
    {
        $step = WorkflowStep::findOrFail($id);
        $wfCode = $step->workflow_code;
        $name = $step->name;

        // ลบผู้อนุมัติที่ผูกกับขั้นตอนนี้
        ApprovalAuthority::where('approval_step', $step->step_code)->delete();

        $step->delete();

        // เรียงลำดับหมายเลขขั้นตอนใหม่
        $this->resequenceSteps($wfCode);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ลดขั้นตอน / ลบขั้นตอน "' . $name . '" เรียบร้อยแล้ว',
            ]);
        }

        return redirect()->back()->with('success', 'ลดขั้นตอน / ลบขั้นตอนเรียบร้อยแล้ว');
    }

    /**
     * สลับเปิด/ปิดขั้นตอนการอนุมัติ (Toggle Active/Inactive) เพื่อลดขั้นตอนทันที
     */
    public function toggleStep(Request $request, $id)
    {
        $step = WorkflowStep::findOrFail($id);
        $newStatus = ($step->status === 'active') ? 'inactive' : 'active';
        $step->status = $newStatus;
        $step->save();

        $this->resequenceSteps($step->workflow_code);

        $statusMsg = ($newStatus === 'active')
            ? 'เปิดใช้งานขั้นตอน "' . $step->name . '" เรียบร้อยแล้ว'
            : 'ปิดใช้งาน / ลดขั้นตอน "' . $step->name . '" ในสายอนุมัติแล้ว';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'    => true,
                'status'     => $newStatus,
                'is_active'  => ($newStatus === 'active'),
                'message'    => $statusMsg,
            ]);
        }

        return redirect()->back()->with('success', $statusMsg);
    }

    /**
     * ปรับลำดับขั้นตอน (Move Up / Down)
     */
    public function moveStep(Request $request, $id, string $direction)
    {
        $step = WorkflowStep::findOrFail($id);
        $wfCode = $step->workflow_code;

        $orderedSteps = WorkflowStep::where('workflow_code', $wfCode)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $currentIndex = $orderedSteps->search(fn($item) => $item->id === $step->id);

        if ($currentIndex !== false) {
            if ($direction === 'up' && $currentIndex > 0) {
                $swapWith = $orderedSteps[$currentIndex - 1];
                $tempSort = $step->sort_order;
                $step->sort_order = $swapWith->sort_order;
                $swapWith->sort_order = $tempSort;
                $step->save();
                $swapWith->save();
            } elseif ($direction === 'down' && $currentIndex < ($orderedSteps->count() - 1)) {
                $swapWith = $orderedSteps[$currentIndex + 1];
                $tempSort = $step->sort_order;
                $step->sort_order = $swapWith->sort_order;
                $swapWith->sort_order = $tempSort;
                $step->save();
                $swapWith->save();
            }
        }

        $this->resequenceSteps($wfCode);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ปรับลำดับขั้นตอนเรียบร้อยแล้ว',
            ]);
        }

        return redirect()->back()->with('success', 'ปรับลำดับขั้นตอนเรียบร้อยแล้ว');
    }

    /**
     * กำหนดสิทธิ์ผู้อนุมัติให้กับขั้นตอน (Assign Approver Authority)
     */
    public function assignApprover(Request $request, $stepId)
    {
        $step = WorkflowStep::findOrFail($stepId);

        $validated = $request->validate([
            'emp_id'              => 'required',
            'position_title'      => 'nullable|string|max:150',
            'can_approve'         => 'nullable',
            'can_reject'          => 'nullable',
            'can_return'          => 'nullable',
            'department_scope'    => 'nullable|array',
            'document_type_scope' => 'nullable|array',
            'notes'               => 'nullable|string|max:500',
        ]);

        $user = User::find($validated['emp_id']);
        $empCode = $user ? $user->emp_code : null;
        $empName = $user ? ($user->firstname . ' ' . $user->lastname) : 'พนักงาน';

        $deptScope = $request->input('department_scope', ['ALL']);
        if (empty($deptScope)) $deptScope = ['ALL'];

        $docScope = $request->input('document_type_scope', ['ALL']);
        if (empty($docScope)) $docScope = ['ALL'];

        // ตรวจสอบว่าเคยเพิ่มผู้อนุมัตินี้ในขั้นตอนนี้แล้วหรือไม่
        $authority = ApprovalAuthority::where('emp_id', $validated['emp_id'])
            ->where('approval_step', $step->step_code)
            ->first();

        $data = [
            'emp_id'              => $validated['emp_id'],
            'emp_code'            => $empCode,
            'emp_name'            => $empName,
            'position_title'      => $validated['position_title'] ?: ($step->required_role ?: 'ผู้อนุมัติ'),
            'approval_step'       => $step->step_code,
            'step_name'           => $step->name,
            'department_scope'    => $deptScope,
            'document_type_scope' => $docScope,
            'can_approve'         => $request->has('can_approve'),
            'can_reject'          => $request->has('can_reject'),
            'can_return'          => $request->has('can_return'),
            'status'              => 'active',
            'assigned_by'         => Auth::check() ? (Auth::user()->firstname ?? 'Admin') : 'ผู้ดูแลระบบ',
            'notes'               => $validated['notes'] ?? null,
        ];

        if ($authority) {
            $authority->update($data);
            $msg = 'อัปเดตสิทธิ์ผู้อนุมัติ "' . $empName . '" ในขั้นตอน ' . $step->name . ' สำเร็จ';
        } else {
            $authority = ApprovalAuthority::create($data);
            $msg = 'กำหนดสิทธิ์ผู้อนุมัติ "' . $empName . '" ในขั้นตอน ' . $step->name . ' เรียบร้อยแล้ว';
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'   => true,
                'message'   => $msg,
                'authority' => $authority,
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * ลบผู้อนุมัติออกจากขั้นตอน (Remove Approver Authority)
     */
    public function removeApprover(Request $request, $authorityId)
    {
        $authority = ApprovalAuthority::findOrFail($authorityId);
        $name = $authority->emp_name;
        $authority->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ลบสิทธิ์ผู้อนุมัติ "' . $name . '" เรียบร้อยแล้ว',
            ]);
        }

        return redirect()->back()->with('success', 'ลบสิทธิ์ผู้อนุมัติเรียบร้อยแล้ว');
    }

    /**
     * จัดลำดับเลข step_no และ sort_order ใหม่ให้ต่อเนื่องกัน
     */
    private function resequenceSteps(string $workflowCode = 'dar_workflow'): void
    {
        $allSteps = WorkflowStep::where('workflow_code', $workflowCode)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $activeStepCounter = 1;
        $orderCounter = 1;

        foreach ($allSteps as $s) {
            $s->sort_order = $orderCounter++;
            if ($s->status === 'active') {
                $s->step_no = $activeStepCounter++;
            }
            $s->save();
        }
    }
}
