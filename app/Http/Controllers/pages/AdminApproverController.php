<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ApprovalAuthority;
use App\Models\User;
use App\Models\Department;
use App\Models\Role;
use App\Models\UserRole;
use Illuminate\Support\Facades\Auth;

class AdminApproverController extends Controller
{
    /**
     * หน้าแสดงรายการและกำหนดสิทธิ์ผู้อนุมัติ (Approver Management & Approval Authority)
     */
    public function index(Request $request)
    {
        $search = trim($request->query('q', ''));
        $filterStep = $request->query('step', 'all');
        $filterDept = $request->query('dept', 'all');
        $filterStatus = $request->query('status', 'all');

        $query = ApprovalAuthority::with('user');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('emp_name', 'LIKE', "%{$search}%")
                  ->orWhere('emp_code', 'LIKE', "%{$search}%")
                  ->orWhere('position_title', 'LIKE', "%{$search}%")
                  ->orWhere('notes', 'LIKE', "%{$search}%");
            });
        }

        if ($filterStep !== 'all') {
            $query->where('approval_step', $filterStep);
        }

        if ($filterStatus !== 'all') {
            $query->where('status', $filterStatus);
        }

        if ($filterDept !== 'all') {
            $query->where(function ($q) use ($filterDept) {
                $q->whereJsonContains('department_scope', 'ALL')
                  ->orWhereJsonContains('department_scope', $filterDept);
            });
        }

        $approvers = $query->orderBy('approval_step')->orderBy('id', 'desc')->get();

        // สถิติสรุป
        $allAuthorities = ApprovalAuthority::all();
        $totalApprovers = $allAuthorities->unique('emp_id')->count();
        $step1Count = $allAuthorities->where('approval_step', 'step1_di')->where('status', 'active')->count();
        $step2Count = $allAuthorities->where('approval_step', 'step2_qmr')->where('status', 'active')->count();
        $step3Count = $allAuthorities->where('approval_step', 'step3_ceo')->where('status', 'active')->count();
        $dccCount = $allAuthorities->where('approval_step', 'dcc')->where('status', 'active')->count();
        $activeCount = $allAuthorities->where('status', 'active')->count();

        // รายชื่อพนักงานทั้งหมดสำหรับ Dropdown เลือกเพิ่มผู้อนุมัติ พร้อมข้อมูลประกอบที่ครบถ้วน
        try {
            $employees = User::where('status', 'active')->orderBy('firstname')->get();
            $deptMap = \Illuminate\Support\Facades\DB::connection('userkmlnew')->table('departments')->pluck('name', 'id')->toArray();
            $deptManagers = \Illuminate\Support\Facades\DB::connection('userkmlnew')->table('departments')->whereNotNull('manager_id')->pluck('name', 'manager_id')->toArray();
            $existingApproversMap = ApprovalAuthority::all()->groupBy('emp_id');
        } catch (\Exception $e) {
            $employees = collect();
            $deptMap = [];
            $deptManagers = [];
            $existingApproversMap = collect();
        }

        // Map dept_id (appkum_user) -> code (appkml_qms departments)
        $deptCodeMap = [
            1 => 'QMES', 2 => 'CEO', 3 => 'BM', 4 => 'CSP', 5 => 'CC',
            6 => 'LG', 7 => 'CSP', 8 => 'ACC', 9 => 'ACC', 10 => 'ACC',
            11 => 'IR', 12 => 'MN', 13 => 'HA', 14 => 'HAMS', 15 => 'HA',
            16 => 'ICT', 17 => 'MN', 18 => 'EP', 19 => 'LPS', 20 => 'LPS',
            21 => 'PC', 22 => 'GR', 23 => 'GM', 24 => 'MP', 31 => 'SS',
            35 => 'PS', 42 => 'DB', 43 => 'IB', 44 => 'ES', 45 => 'LAB',
            46 => 'RI', 50 => 'CEO', 52 => 'LAW', 54 => 'ICT', 55 => 'HA',
            56 => 'ACC', 57 => 'PC',
        ];

        // รายการแผนกสำหรับ Checkbox กำหนดขอบเขต
        $departments = Department::where('status', 'active')->orderBy('seq')->get();

        // System Roles สำหรับแสดงผลสิทธิ์ระบบ (Admin / Editor / Viewer)
        $systemRoles = Role::whereIn('slug', ['admin', 'editor', 'viewer', 'dcc', 'auditor'])->get()->keyBy('slug');
        $userRolesMap = UserRole::with('role')->get()->keyBy('emp_id');

        // ขั้นตอนการอนุมัติมาตรฐาน
        $approvalSteps = ApprovalAuthority::getApprovalSteps();

        // เอกสารมาตรฐานที่สามารถเลือกกำหนดขอบเขตได้
        $docTypes = [
            'Procedure' => 'ระเบียบปฏิบัติ (Procedure - PR/SOP)',
            'Work Instruction' => 'วิธีการปฏิบัติงาน (Work Instruction - WI)',
            'Policy & Manual' => 'นโยบายและคู่มือคุณภาพ (Policy & Manual - QM/PO)',
            'Form' => 'แบบฟอร์มบันทึกคุณภาพ (Form/FM/QF)',
            'External Document' => 'เอกสารภายนอกและใบรับรอง (External Document / Certificate)',
        ];

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $approvers,
                'stats' => compact('totalApprovers', 'step1Count', 'step2Count', 'step3Count', 'dccCount', 'activeCount')
            ]);
        }

        return view('content.admin.approvers', compact(
            'approvers',
            'employees',
            'deptMap',
            'deptManagers',
            'existingApproversMap',
            'deptCodeMap',
            'departments',
            'systemRoles',
            'userRolesMap',
            'approvalSteps',
            'docTypes',
            'totalApprovers',
            'step1Count',
            'step2Count',
            'step3Count',
            'dccCount',
            'activeCount',
            'search',
            'filterStep',
            'filterDept',
            'filterStatus'
        ));
    }

    /**
     * บันทึกเพิ่มสิทธิ์ผู้อนุมัติใหม่ (Create Approver Authority)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'emp_id' => 'required|integer',
            'approval_step' => 'required|string|in:step1_di,step2_qmr,step3_ceo,dcc',
            'position_title' => 'nullable|string|max:150',
            'scope_type_dept' => 'required|in:all,custom',
            'department_scope' => 'nullable|array',
            'scope_type_doc' => 'required|in:all,custom',
            'document_type_scope' => 'nullable|array',
            'can_approve' => 'nullable|boolean',
            'can_reject' => 'nullable|boolean',
            'can_return' => 'nullable|boolean',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ], [
            'emp_id.required' => 'กรุณาเลือกพนักงานที่ต้องการกำหนดสิทธิ์',
            'approval_step.required' => 'กรุณาเลือกระดับขั้นตอนการอนุมัติ',
        ]);

        $user = User::findOrFail($validated['emp_id']);
        $steps = ApprovalAuthority::getApprovalSteps();
        $stepConfig = $steps[$validated['approval_step']] ?? null;

        $deptScope = ($validated['scope_type_dept'] === 'all') ? ['ALL'] : ($validated['department_scope'] ?? ['ALL']);
        $docScope = ($validated['scope_type_doc'] === 'all') ? ['ALL'] : ($validated['document_type_scope'] ?? ['ALL']);

        $assignedBy = Auth::check() ? Auth::user()->name : 'Admin';

        $authority = ApprovalAuthority::updateOrCreate(
            [
                'emp_id' => $user->id,
                'approval_step' => $validated['approval_step'],
            ],
            [
                'emp_code' => $user->emp_code,
                'emp_name' => $user->name,
                'position_title' => $validated['position_title'] ?? ($stepConfig['name_en'] ?? 'Approver'),
                'step_name' => $stepConfig['name'] ?? $validated['approval_step'],
                'department_scope' => $deptScope,
                'document_type_scope' => $docScope,
                'can_approve' => $request->has('can_approve') ? (bool)$request->can_approve : true,
                'can_reject' => $request->has('can_reject') ? (bool)$request->can_reject : true,
                'can_return' => $request->has('can_return') ? (bool)$request->can_return : true,
                'status' => $validated['status'] ?? 'active',
                'assigned_by' => $assignedBy,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "กำหนดสิทธิ์ผู้อนุมัติ '{$stepConfig['name']}' ให้แก่ '{$user->name}' เรียบร้อยแล้ว",
                'data' => $authority
            ]);
        }

        return redirect()->route('admin-approvers')->with('success', "กำหนดสิทธิ์ผู้อนุมัติ '{$stepConfig['name']}' ให้แก่ '{$user->name}' เรียบร้อยแล้ว");
    }

    /**
     * แก้ไขข้อมูลสิทธิ์ผู้อนุมัติ (Update Approver Authority)
     */
    public function update(Request $request, $id)
    {
        $authority = ApprovalAuthority::findOrFail($id);

        $validated = $request->validate([
            'approval_step' => 'required|string|in:step1_di,step2_qmr,step3_ceo,dcc',
            'position_title' => 'nullable|string|max:150',
            'scope_type_dept' => 'required|in:all,custom',
            'department_scope' => 'nullable|array',
            'scope_type_doc' => 'required|in:all,custom',
            'document_type_scope' => 'nullable|array',
            'can_approve' => 'nullable|boolean',
            'can_reject' => 'nullable|boolean',
            'can_return' => 'nullable|boolean',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);

        $steps = ApprovalAuthority::getApprovalSteps();
        $stepConfig = $steps[$validated['approval_step']] ?? null;

        $deptScope = ($validated['scope_type_dept'] === 'all') ? ['ALL'] : ($validated['department_scope'] ?? ['ALL']);
        $docScope = ($validated['scope_type_doc'] === 'all') ? ['ALL'] : ($validated['document_type_scope'] ?? ['ALL']);

        $assignedBy = Auth::check() ? Auth::user()->name : 'Admin';

        $authority->update([
            'approval_step' => $validated['approval_step'],
            'position_title' => $validated['position_title'] ?? $authority->position_title,
            'step_name' => $stepConfig['name'] ?? $authority->step_name,
            'department_scope' => $deptScope,
            'document_type_scope' => $docScope,
            'can_approve' => $request->has('can_approve') ? (bool)$request->can_approve : false,
            'can_reject' => $request->has('can_reject') ? (bool)$request->can_reject : false,
            'can_return' => $request->has('can_return') ? (bool)$request->can_return : false,
            'status' => $validated['status'] ?? 'active',
            'assigned_by' => $assignedBy,
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "อัปเดตสิทธิ์ผู้อนุมัติของ '{$authority->emp_name}' เรียบร้อยแล้ว",
                'data' => $authority
            ]);
        }

        return redirect()->route('admin-approvers')->with('success', "อัปเดตสิทธิ์ผู้อนุมัติของ '{$authority->emp_name}' เรียบร้อยแล้ว");
    }

    /**
     * สลับสถานะเปิด/ปิดการใช้งาน (Toggle Status)
     */
    public function toggleStatus(Request $request, $id)
    {
        $authority = ApprovalAuthority::findOrFail($id);
        $newStatus = ($authority->status === 'active') ? 'inactive' : 'active';
        $authority->status = $newStatus;
        $authority->save();

        $statusText = ($newStatus === 'active') ? 'เปิดใช้งาน' : 'ระงับชั่วคราว';

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "เปลี่ยนสถานะของ '{$authority->emp_name}' เป็น '{$statusText}' แล้ว",
                'status' => $newStatus,
            ]);
        }

        return redirect()->back()->with('success', "เปลี่ยนสถานะเป็น '{$statusText}' แล้ว");
    }

    /**
     * ลบ/ยกเลิกสิทธิ์ผู้อนุมัติ (Revoke Authority)
     */
    public function destroy(Request $request, $id)
    {
        $authority = ApprovalAuthority::findOrFail($id);
        $name = $authority->emp_name;
        $step = $authority->step_name;
        $authority->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "ยกเลิกสิทธิ์ผู้อนุมัติ '{$step}' ของ '{$name}' เรียบร้อยแล้ว",
            ]);
        }

        return redirect()->route('admin-approvers')->with('success', "ยกเลิกสิทธิ์ผู้อนุมัติของ '{$name}' เรียบร้อยแล้ว");
    }
}
