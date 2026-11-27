<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Role;
use App\Models\UserRole;
use App\Models\ApprovalAuthority;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * ดึงข้อมูลผู้ใช้งานจาก appkum_user.employees และเชื่อมโยงสิทธิ์จาก appkml_qms.roles / user_roles
     */
    public function users(Request $request)
    {
        try {
            $users = User::orderBy('id', 'asc')->get();
            $deptMap = DB::connection('userkmlnew')->table('departments')->pluck('name', 'id')->toArray();
        } catch (\Exception $e) {
            $users = collect();
            $deptMap = [];
        }

        // ดึงสิทธิ์ System Roles เฉพาะ Admin, Editor, Viewer ตามโครงสร้างสิทธิ์ระบบ (แยกต่างหากจากสิทธิ์การอนุมัติ)
        $systemRoleSlugs = ['admin', 'editor', 'viewer'];
        $roles = Role::where('status', 'active')
            ->whereIn('slug', $systemRoleSlugs)
            ->orderByRaw("FIELD(slug, 'admin', 'editor', 'viewer')")
            ->get();
        // ดึงการกำหนดสิทธิ์ของแต่ละผู้ใช้จาก appkml_qms.user_roles
        $userRoles = UserRole::with('role')->get()->keyBy('emp_id');
        // ดึงข้อมูลสิทธิ์การอนุมัติ (Approval Authorities) ที่แยกต่างหากจากสิทธิ์ระบบ
        $approvalAuthoritiesMap = ApprovalAuthority::where('status', 'active')->get()->groupBy('emp_id');

        $totalUsers = $users->count();
        $activeUsers = $users->where('status', 'active')->count();
        $inactiveUsers = $users->where('status', 'resign')->count();
        $pendingUsers = $totalUsers - $activeUsers - $inactiveUsers;
        if ($pendingUsers < 0) $pendingUsers = 0;

        return view('content.admin.users', compact(
            'users',
            'deptMap',
            'roles',
            'userRoles',
            'approvalAuthoritiesMap',
            'totalUsers',
            'activeUsers',
            'pendingUsers',
            'inactiveUsers'
        ));
    }

    /**
     * กำหนดสิทธิ์การใช้งาน (Role) ให้กับผู้ใช้ โดยบันทึกลงใน Database: appkml_qms.user_roles
     */
    public function assignUserRole(Request $request, $id)
    {
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::findOrFail($id);
        $role = Role::findOrFail($validated['role_id']);

        $assignedBy = Auth::check() ? Auth::user()->name : 'Admin';

        $userRole = UserRole::updateOrCreate(
            ['emp_id' => $user->id],
            [
                'emp_code' => $user->emp_code,
                'role_id' => $role->id,
                'role_code' => $role->slug,
                'assigned_by' => $assignedBy,
                'notes' => $request->notes ?? 'กำหนดสิทธิ์ผ่านระบบ User Management',
            ]
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "กำหนดสิทธิ์ '{$role->name}' ให้กับผู้ใช้ '{$user->name}' สำเร็จแล้ว",
                'role' => $role,
            ]);
        }

        return redirect()->back()->with('success', "กำหนดสิทธิ์ '{$role->name}' ให้กับผู้ใช้ '{$user->name}' สำเร็จแล้ว");
    }

    /**
     * หน้ากำหนดสิทธิ์ Role & Matrix ใน Database: appkml_qms
     */
    public function roles()
    {
        $roles = Role::withCount('userRoles')->orderBy('id')->get();
        return view('content.admin.roles', compact('roles'));
    }
    public function factories()    { return view('content.admin.factories'); }
    public function documentTypes(){ return view('content.admin.document-types'); }
    public function workflow()     { return view('content.admin.workflow'); }
    public function auditLog()     { return view('content.admin.audit-log'); }

    /**
     * หน้าจัดการตารางแผนก / หน่วยงาน (Department Management)
     * ดึงข้อมูลจากฐานข้อมูล appkml_qms
     */
    public function departments(Request $request)
    {
        $search = trim($request->query('q', ''));
        $filterType = $request->query('type', 'all'); // all, main, sub
        $filterStatus = $request->query('status', 'all'); // all, active, inactive

        $query = Department::with('parent', 'children')->orderBy('seq')->orderBy('is_main', 'desc')->orderBy('code');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('name_th', 'LIKE', "%{$search}%")
                  ->orWhere('code', 'LIKE', "%{$search}%")
                  ->orWhere('parent_code', 'LIKE', "%{$search}%");
            });
        }

        if ($filterType === 'main') {
            $query->where('is_main', true);
        } elseif ($filterType === 'sub') {
            $query->where('is_main', false);
        }

        if ($filterStatus === 'active') {
            $query->where('status', 'active');
        } elseif ($filterStatus === 'inactive') {
            $query->where('status', 'inactive');
        }

        $departments = $query->get();

        // สถิติภาพรวม
        $totalCount = Department::count();
        $mainCount = Department::where('is_main', true)->count();
        $subCount = Department::where('is_main', false)->count();
        $activeCount = Department::where('status', 'active')->count();

        // รายการแผนกหลัก สำหรับใช้ใน dropdown เลือกรหัสแผนกแม่ (Parent Dept)
        $mainDepartments = Department::where('is_main', true)->orderBy('seq')->get();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $departments,
                'stats' => compact('totalCount', 'mainCount', 'subCount', 'activeCount')
            ]);
        }

        return view('content.admin.departments', compact(
            'departments',
            'mainDepartments',
            'totalCount',
            'mainCount',
            'subCount',
            'activeCount',
            'search',
            'filterType',
            'filterStatus'
        ));
    }

    /**
     * บันทึกเพิ่มแผนกใหม่ (Create Department)
     */
    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'seq' => 'required|integer|min:1',
            'name' => 'required|string|max:255',
            'name_th' => 'nullable|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code',
            'parent_id' => 'nullable|exists:departments,id',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string',
        ], [
            'seq.required' => 'กรุณาระบุลำดับที่',
            'name.required' => 'กรุณาระบุชื่อหน่วยงาน',
            'code.required' => 'กรุณาระบุรหัสย่อหน่วยงาน',
            'code.unique' => 'รหัสย่อหน่วยงานนี้มีอยู่ในระบบแล้ว',
        ]);

        $parentId = $validated['parent_id'] ?? null;
        $parentDept = $parentId ? Department::find($parentId) : null;

        $department = Department::create([
            'seq' => $validated['seq'],
            'name' => $validated['name'],
            'name_th' => $validated['name_th'] ?? null,
            'code' => strtoupper(trim($validated['code'])),
            'parent_id' => $parentId,
            'parent_code' => $parentDept ? $parentDept->code : null,
            'is_main' => empty($parentId),
            'status' => $validated['status'] ?? 'active',
            'description' => $validated['description'] ?? null,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "เพิ่มแผนก '{$department->name} ({$department->code})' เรียบร้อยแล้ว",
                'data' => $department
            ]);
        }

        return redirect()->route('admin-departments')->with('success', "เพิ่มแผนก '{$department->name} ({$department->code})' เรียบร้อยแล้ว");
    }

    /**
     * อัปเดตข้อมูลแผนก (Update Department)
     */
    public function updateDepartment(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'seq' => 'required|integer|min:1',
            'name' => 'required|string|max:255',
            'name_th' => 'nullable|string|max:255',
            'code' => "required|string|max:50|unique:departments,code,{$id}",
            'parent_id' => 'nullable|exists:departments,id',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string',
        ], [
            'seq.required' => 'กรุณาระบุลำดับที่',
            'name.required' => 'กรุณาระบุชื่อหน่วยงาน',
            'code.required' => 'กรุณาระบุรหัสย่อหน่วยงาน',
            'code.unique' => 'รหัสย่อหน่วยงานนี้มีอยู่ในระบบแล้ว',
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId && $parentId == $id) {
            $parentId = null; // ป้องกันการเลือกตัวเองเป็น Parent
        }
        $parentDept = $parentId ? Department::find($parentId) : null;

        $department->update([
            'seq' => $validated['seq'],
            'name' => $validated['name'],
            'name_th' => $validated['name_th'] ?? null,
            'code' => strtoupper(trim($validated['code'])),
            'parent_id' => $parentId,
            'parent_code' => $parentDept ? $parentDept->code : null,
            'is_main' => empty($parentId),
            'status' => $validated['status'] ?? 'active',
            'description' => $validated['description'] ?? null,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "อัปเดตข้อมูลแผนก '{$department->code}' เรียบร้อยแล้ว",
                'data' => $department
            ]);
        }

        return redirect()->route('admin-departments')->with('success', "อัปเดตข้อมูลแผนก '{$department->code}' เรียบร้อยแล้ว");
    }

    /**
     * ลบแผนก (Delete Department)
     */
    public function deleteDepartment(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        $code = $department->code;
        $name = $department->name;

        // ถ้ามีแผนกย่อย ให้ปลด parent_id ออก
        Department::where('parent_id', $id)->update([
            'parent_id' => null,
            'parent_code' => null,
            'is_main' => true,
        ]);

        $department->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "ลบแผนก '{$name} ({$code})' เรียบร้อยแล้ว"
            ]);
        }

        return redirect()->route('admin-departments')->with('success', "ลบแผนก '{$name} ({$code})' เรียบร้อยแล้ว");
    }
}
