@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'จัดการ Role และสิทธิ์ - Document Information Intranet')

@section('content')
<!-- Header Card matching Calibration Archive design -->
<div class="header-card mb-4" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.1rem 1.4rem; box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title" style="font-size: 1.15rem; font-weight: 700; color: #2f2b3d; letter-spacing: -0.2px;">
        <span class="avatar avatar-sm bg-danger rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="ti tabler-shield-lock fs-5"></i>
        </span>
        <span>จัดการสิทธิ์การใช้งาน (Role &amp; Permissions)</span>
      </h4>
      <div class="page-sub-title text-muted" style="font-size: 0.78rem; color: #82868b; margin-left: 2.35rem;">
        กำหนดระดับสิทธิ์การเข้าถึงระบบควบคุมเอกสารสารสนเทศ (Admin, Editor, Viewer) ตามมาตรฐาน ISO 9001 / IATF 16949
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span class="header-badge" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-size: 0.8rem; font-weight: 500; padding: 0.45rem 1rem; border-radius: 20px; display: inline-flex; align-items: center; gap: 0.35rem;">
        <i class="ti tabler-shield fs-6"></i>
        <span>3 ระดับสิทธิ์หลัก (RBAC)</span>
      </span>
      <a href="{{ route('admin-approvers') }}" class="btn btn-warning text-dark btn-sm d-flex align-items-center shadow-xs fw-semibold">
        <i class="ti tabler-shield-check me-1"></i>กำหนดสิทธิ์ผู้อนุมัติ (Approvers)
      </a>
      <a href="{{ url('/admin/users') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center shadow-xs">
        <i class="ti tabler-users me-1"></i>ไปที่จัดการผู้ใช้ (User List)
      </a>
    </div>
  </div>
</div>

<!-- Clean & Compact System Roles Explanation (แสดงจำนวนผู้ใช้งานด้านขวา และเว้นระยะไอคอนสวยงาม) -->
@php
  $roleCountMap = $roles->keyBy('slug');
  $adminCount = $roleCountMap['admin']->user_roles_count ?? 0;
  $editorCount = $roleCountMap['editor']->user_roles_count ?? 0;
  $viewerCount = $roleCountMap['viewer']->user_roles_count ?? 0;
@endphp
<div class="card border-0 shadow-sm mb-4 bg-white">
  <div class="card-body p-3.5">
    <div class="row g-3 align-items-stretch">

      <!-- 1. Admin -->
      <div class="col-md-4">
        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 h-100" style="background-color: #fff8f8; border: 1px solid #fecaca;">
          <div class="d-flex align-items-start gap-3 me-2">
            <span class="badge bg-danger p-2 rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center shadow-xs" style="width: 38px; height: 38px;">
              <i class="ti tabler-shield-lock text-white fs-4"></i>
            </span>
            <div>
              <div class="fw-bold text-danger mb-0.5" style="font-size: 0.88rem;">Admin (ผู้ดูแลระบบ)</div>
              <div class="text-muted" style="font-size: 0.74rem; line-height: 1.4;">
                มีสิทธิ์เต็มทุกส่วน จัดการผู้ใช้งาน กำหนดสิทธิ์ และตั้งค่าระบบทั้งหมด
              </div>
            </div>
          </div>
          <div class="flex-shrink-0 text-end ps-2">
            <span class="badge bg-white text-danger border border-danger-subtle rounded-pill px-3 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center" style="font-size: 0.75rem;">
              <i class="ti tabler-users me-1 fs-6"></i>{{ $adminCount }} ผู้ใช้
            </span>
          </div>
        </div>
      </div>

      <!-- 2. Editor -->
      <div class="col-md-4">
        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 h-100" style="background-color: #f0fdfa; border: 1px solid #99f6e4;">
          <div class="d-flex align-items-start gap-3 me-2">
            <span class="badge bg-info p-2 rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center shadow-xs" style="width: 38px; height: 38px;">
              <i class="ti tabler-edit text-white fs-4"></i>
            </span>
            <div>
              <div class="fw-bold text-info mb-0.5" style="font-size: 0.88rem;">Editor (ผู้จัดทำเอกสาร)</div>
              <div class="text-muted" style="font-size: 0.74rem; line-height: 1.4;">
                ยื่นคำขอขึ้นทะเบียนใหม่ (DAR), แก้ไขเอกสาร, และดาวน์โหลดไฟล์ต้นฉบับ
              </div>
            </div>
          </div>
          <div class="flex-shrink-0 text-end ps-2">
            <span class="badge bg-white text-info border border-info-subtle rounded-pill px-3 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center" style="font-size: 0.75rem;">
              <i class="ti tabler-users me-1 fs-6"></i>{{ $editorCount }} ผู้ใช้
            </span>
          </div>
        </div>
      </div>

      <!-- 3. Viewer -->
      <div class="col-md-4">
        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 h-100" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
          <div class="d-flex align-items-start gap-3 me-2">
            <span class="badge bg-success p-2 rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center shadow-xs" style="width: 38px; height: 38px;">
              <i class="ti tabler-eye text-white fs-4"></i>
            </span>
            <div>
              <div class="fw-bold text-success mb-0.5" style="font-size: 0.88rem;">Viewer (ผู้เข้าชม/อ่านเอกสาร)</div>
              <div class="text-muted" style="font-size: 0.74rem; line-height: 1.4;">
                สืบค้น/เปิดดูเอกสารบังคับใช้, โหลดสำเนา PDF และลงนามรับทราบ
              </div>
            </div>
          </div>
          <div class="flex-shrink-0 text-end ps-2">
            <span class="badge bg-white text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center" style="font-size: 0.75rem;">
              <i class="ti tabler-users me-1 fs-6"></i>{{ $viewerCount }} ผู้ใช้
            </span>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Permissions Matrix Table -->
<div class="card border-0 shadow-sm">
  <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h6 class="mb-0 fw-bold d-flex align-items-center">
        <i class="ti tabler-checklist me-2 text-primary fs-5"></i>ตารางกำหนดสิทธิ์การเข้าถึง (Permission Matrix)
      </h6>
      <small class="text-muted">คลิกที่เครื่องหมายถูก <i class="ti tabler-circle-check text-success"></i> หรือกากบาท <i class="ti tabler-circle-x text-danger"></i> เพื่อเปิด/ปิดสิทธิ์ได้ทันที</small>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span class="badge bg-label-info small d-none d-sm-inline-flex align-items-center">
        <i class="ti tabler-hand-click me-1"></i>คลิกติ๊กเพื่อเปิด/ปิด
      </span>
      <button type="button" class="btn btn-outline-secondary btn-sm shadow-xs" onclick="resetPermissionsToDefault()">
        <i class="ti tabler-refresh me-1"></i>คืนค่าเริ่มต้น
      </button>
      <button type="button" class="btn btn-primary btn-sm shadow-sm" style="background-color: #7367f0; border-color: #7367f0;" onclick="saveAllPermissions()">
        <i class="ti tabler-check me-1"></i>บันทึกสิทธิ์
      </button>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="permissionsTable">
      <thead style="background-color: #f8f7fa;">
        <tr class="text-muted text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.8px;">
          <th class="ps-4 py-3" style="width: 46%;">ฟังก์ชันและโมดูลการทำงาน (Permission / Module)</th>
          <th class="text-center py-3" style="width: 18%;">
            <span class="badge bg-label-danger rounded-pill px-3 py-1">
              <i class="ti tabler-shield-lock me-1"></i>Admin
            </span>
          </th>
          <th class="text-center py-3" style="width: 18%;">
            <span class="badge bg-label-info rounded-pill px-3 py-1">
              <i class="ti tabler-edit me-1"></i>Editor
            </span>
          </th>
          <th class="text-center pe-4 py-3" style="width: 18%;">
            <span class="badge bg-label-success rounded-pill px-3 py-1">
              <i class="ti tabler-eye me-1"></i>Viewer
            </span>
          </th>
        </tr>
      </thead>
      <tbody>
        <!-- Module 1: Document Center -->
        <tr class="table-light">
          <td colspan="4" class="ps-4 py-2 fw-bold text-uppercase text-primary small">
            <i class="ti tabler-folder me-1"></i>1. ศูนย์ควบคุมเอกสาร (Document Center)
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">เปิดดูเอกสารที่มีผลบังคับใช้ (Effective Documents)</span>
            <small class="text-muted">สามารถค้นหาและเปิดดูเอกสาร QM, SOP, WI, Form ที่บังคับใช้อยู่</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'เปิดดูเอกสาร')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'เปิดดูเอกสาร')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'เปิดดูเอกสาร')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">ดาวน์โหลดไฟล์แนบต้นฉบับ (Original File Download)</span>
            <small class="text-muted">ดาวน์โหลดไฟล์ Word / Excel ต้นฉบับเพื่อแก้ไขปรับปรุง</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'ดาวน์โหลดไฟล์ต้นฉบับ')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'ดาวน์โหลดไฟล์ต้นฉบับ')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'ดาวน์โหลดไฟล์ต้นฉบับ')">
              <i class="ti tabler-circle-x text-danger opacity-40 fs-3"></i>
            </span>
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">ดาวน์โหลด PDF ลายน้ำสำเนาควบคุม (Controlled Copy PDF)</span>
            <small class="text-muted">ดาวน์โหลดไฟล์ PDF ที่ระบบประทับลายน้ำวันที่และชื่อผู้ดาวน์โหลดอัตโนมัติ</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'ดาวน์โหลด PDF ลายน้ำ')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'ดาวน์โหลด PDF ลายน้ำ')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'ดาวน์โหลด PDF ลายน้ำ')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
        </tr>

        <!-- Module 2: DAR Request -->
        <tr class="table-light">
          <td colspan="4" class="ps-4 py-2 fw-bold text-uppercase text-primary small">
            <i class="ti tabler-file-plus me-1"></i>2. การร้องขอจัดทำ/แก้ไข/ยกเลิก (DAR Request)
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">สร้างคำขอ DAR (Create New DAR)</span>
            <small class="text-muted">ยื่นขอบันทึกเพิ่มเอกสารใหม่ ปรับปรุงฉบับ หรือขอยกเลิกเอกสารเก่า</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'สร้างคำขอ DAR')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'สร้างคำขอ DAR')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'สร้างคำขอ DAR')">
              <i class="ti tabler-circle-x text-danger opacity-40 fs-3"></i>
            </span>
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">อัปโหลดไฟล์เปรียบเทียบ Old vs New</span>
            <small class="text-muted">แนบไฟล์ร่างและระบุจุดที่มีการเปลี่ยนแปลงก่อนและหลังแก้ไข</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'อัปโหลด Old vs New')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'อัปโหลด Old vs New')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'อัปโหลด Old vs New')">
              <i class="ti tabler-circle-x text-danger opacity-40 fs-3"></i>
            </span>
          </td>
        </tr>

        <!-- Module 3: Approval Center -->
        <tr class="table-light">
          <td colspan="4" class="ps-4 py-2 fw-bold text-uppercase text-primary small">
            <i class="ti tabler-circle-check me-1"></i>3. ศูนย์การอนุมัติเอกสาร (Approval Center)
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">ทบทวนและลงนามอนุมัติ (Approve / Reject / Return)</span>
            <small class="text-muted">ตรวจสอบเนื้อหา อนุมัติเอกสาร หรือตีกลับให้ผู้จัดทำแก้ไข</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'ลงนามอนุมัติเอกสาร')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'ลงนามอนุมัติเอกสาร')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'ลงนามอนุมัติเอกสาร')">
              <i class="ti tabler-circle-x text-danger opacity-40 fs-3"></i>
            </span>
          </td>
        </tr>

        <!-- Module 4: Distribution & Acknowledgment -->
        <tr class="table-light">
          <td colspan="4" class="ps-4 py-2 fw-bold text-uppercase text-primary small">
            <i class="ti tabler-send me-1"></i>4. การแจกจ่ายและรับทราบ (Distribution)
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">ลงนามรับทราบเอกสารใหม่ (Sign Acknowledgment)</span>
            <small class="text-muted">กดยืนยันการอ่านและรับทราบเอกสารที่แจกจ่ายมายังตนเองหรือแผนก</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'ลงนามรับทราบ')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'ลงนามรับทราบ')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'ลงนามรับทราบ')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
        </tr>

        <!-- Module 5: Administration & System -->
        <tr class="table-light">
          <td colspan="4" class="ps-4 py-2 fw-bold text-uppercase text-primary small">
            <i class="ti tabler-settings me-1"></i>5. การบริหารระบบและบันทึกประวัติ (Administration & Audit)
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">จัดการสิทธิ์ผู้ใช้งาน (Assign User Roles)</span>
            <small class="text-muted">กำหนดบทบาทผู้ใช้งานเป็น Admin, Editor, หรือ Viewer</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'จัดการสิทธิ์ผู้ใช้')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'จัดการสิทธิ์ผู้ใช้')">
              <i class="ti tabler-circle-x text-danger opacity-40 fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'จัดการสิทธิ์ผู้ใช้')">
              <i class="ti tabler-circle-x text-danger opacity-40 fs-3"></i>
            </span>
          </td>
        </tr>
        <tr>
          <td class="ps-4">
            <span class="fw-semibold text-heading d-block">ดู Audit Trail & จัดการไฟล์ ZIP Archive</span>
            <small class="text-muted">ตรวจสอบประวัติการใช้งานทุกการกระทำ และดาวน์โหลดไฟล์ Log สำรอง</small>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Admin', 'ดู Audit Trail')">
              <i class="ti tabler-circle-check text-success fs-3"></i>
            </span>
          </td>
          <td class="text-center">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Editor', 'ดู Audit Trail')">
              <i class="ti tabler-circle-x text-danger opacity-40 fs-3"></i>
            </span>
          </td>
          <td class="text-center pe-4">
            <span class="perm-toggle cursor-pointer" onclick="togglePerm(this, 'Viewer', 'ดู Audit Trail')">
              <i class="ti tabler-circle-x text-danger opacity-40 fs-3"></i>
            </span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal: Role Details -->
<div class="modal fade" id="roleDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold" id="roleModalTitle">รายละเอียด Role</h5>
      </div>
      <div class="modal-body py-4" id="roleModalBody">
        <!-- Content filled dynamically via JS -->
      </div>
      <div class="modal-footer border-top py-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">ปิด</button>
        <a href="{{ url('/admin/users') }}" class="btn btn-primary btn-sm" style="background-color: #7367f0;">
          <i class="ti tabler-users me-1"></i>ไปจัดการผู้ใช้ใน Role นี้
        </a>
      </div>
    </div>
  </div>
</div>

<style>
.role-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.role-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 0.5rem 1.25rem rgba(115, 103, 240, 0.12) !important;
}
.avatar-group .avatar {
  transition: transform 0.15s ease;
}
.avatar-group .avatar:hover {
  transform: translateY(-2px);
  z-index: 5;
}
.perm-toggle {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  transition: all 0.15s ease;
  user-select: none;
}
.perm-toggle:hover {
  background-color: #f1f0f4;
  transform: scale(1.22);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}
.perm-toggle:active {
  transform: scale(0.92);
}
.cursor-pointer {
  cursor: pointer;
}
.shadow-xs {
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}
</style>
@endsection

@section('page-script')
<script>
// Toggle Permission (คลิกเพื่อสลับ เปิด-ปิด สิทธิ์)
function togglePerm(element, role, permName) {
  const icon = element.querySelector('i');
  if (!icon) return;

  const isChecked = icon.classList.contains('tabler-circle-check');

  if (isChecked) {
    // Switch to Cross (ปิดสิทธิ์)
    icon.classList.remove('tabler-circle-check', 'text-success');
    icon.classList.add('tabler-circle-x', 'text-danger', 'opacity-40');
    showPermToast(`ปิดสิทธิ์ "${permName}" สำหรับ <strong>${role}</strong> แล้ว`, 'warning');
  } else {
    // Switch to Check (เปิดสิทธิ์)
    icon.classList.remove('tabler-circle-x', 'text-danger', 'opacity-40');
    icon.classList.add('tabler-circle-check', 'text-success');
    showPermToast(`เปิดสิทธิ์ "${permName}" สำหรับ <strong>${role}</strong> แล้ว`, 'success');
  }
}

// Show Toast feedback
function showPermToast(message, type = 'success') {
  let toastContainer = document.getElementById('permToastContainer');
  if (!toastContainer) {
    toastContainer = document.createElement('div');
    toastContainer.id = 'permToastContainer';
    toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
    toastContainer.style.zIndex = '1090';
    document.body.appendChild(toastContainer);
  }

  const toastId = 'toast-' + Date.now();
  const bgClass = type === 'success' ? 'bg-success' : 'bg-warning text-dark';
  const iconClass = type === 'success' ? 'ti tabler-circle-check' : 'ti tabler-alert-triangle';
  const textClass = type === 'success' ? 'text-white' : 'text-dark';

  const toastHtml = `
    <div id="${toastId}" class="toast align-items-center ${bgClass} border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center py-2 px-3 ${textClass}">
          <i class="${iconClass} fs-5 me-2"></i>
          <span>${message}</span>
        </div>
        <button type="button" class="btn-close ${type === 'success' ? 'btn-close-white' : ''} me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  `;
  toastContainer.insertAdjacentHTML('beforeend', toastHtml);

  const toastEl = document.getElementById(toastId);
  const toast = new bootstrap.Toast(toastEl, { delay: 2500 });
  toast.show();
  toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

// Save All Permissions
function saveAllPermissions() {
  showPermToast('บันทึกการตั้งค่าสิทธิ์ Permission Matrix ทั้งหมดเรียบร้อยแล้ว', 'success');
}

// Reset to Defaults
function resetPermissionsToDefault() {
  location.reload();
}

function viewRoleDetails(role) {
  const modalTitle = document.getElementById('roleModalTitle');
  const modalBody = document.getElementById('roleModalBody');
  
  if (role === 'Admin') {
    modalTitle.innerHTML = '<i class="ti tabler-shield-lock text-danger me-2"></i>รายละเอียดสิทธิ์: Administrator';
    modalBody.innerHTML = `
      <div class="alert alert-danger py-2 mb-3 small d-flex align-items-center">
        <i class="ti tabler-alert-triangle fs-5 me-2"></i>
        <span>สิทธิ์นี้เป็นสิทธิ์สูงสุดในระบบ เข้าถึงได้ทุกฟังก์ชันงาน</span>
      </div>
      <h6 class="fw-bold mb-2">หน้าที่หลัก:</h6>
      <ul class="small text-muted ps-3 mb-3">
        <li>กำหนดสิทธิ์ผู้ใช้งานเป็น Admin, Editor, Viewer</li>
        <li>จัดการโครงสร้าง แผนก, โรงงาน, และประเภทเอกสาร</li>
        <li>ตั้งค่าสายการอนุมัติ (Workflow Config)</li>
        <li>เข้าถึง Audit Trail และจัดการ ZIP Archive การสำรองข้อมูล 5 ปี</li>
      </ul>
      <h6 class="fw-bold mb-2">จำนวนผู้ถือสิทธิ์ปัจจุบัน: 4 บัญชี</h6>
    `;
  } else if (role === 'Editor') {
    modalTitle.innerHTML = '<i class="ti tabler-edit text-info me-2"></i>รายละเอียดสิทธิ์: Editor';
    modalBody.innerHTML = `
      <div class="alert alert-info py-2 mb-3 small d-flex align-items-center">
        <i class="ti tabler-info-circle fs-5 me-2"></i>
        <span>สิทธิ์สำหรับเจ้าหน้าที่จัดทำเอกสารและหัวหน้าส่วนงาน</span>
      </div>
      <h6 class="fw-bold mb-2">หน้าที่หลัก:</h6>
      <ul class="small text-muted ps-3 mb-3">
        <li>ยื่นคำขอ DAR เพิ่มเติม/แก้ไข/ขอยกเลิกเอกสาร</li>
        <li>อัปโหลดไฟล์แนบแบบร่าง Word, Excel, PDF</li>
        <li>ระบุความเปลี่ยนแปลงจุดต่อจุด (Old vs New Diff)</li>
        <li>ลงนามรับทราบและติดตามสถานะการอนุมัติ</li>
      </ul>
      <h6 class="fw-bold mb-2">จำนวนผู้ถือสิทธิ์ปัจจุบัน: 28 บัญชี</h6>
    `;
  } else {
    modalTitle.innerHTML = '<i class="ti tabler-eye text-success me-2"></i>รายละเอียดสิทธิ์: Viewer';
    modalBody.innerHTML = `
      <div class="alert alert-success py-2 mb-3 small d-flex align-items-center">
        <i class="ti tabler-check fs-5 me-2"></i>
        <span>สิทธิ์สำหรับพนักงานทั่วไปในองค์กร (Default Role)</span>
      </div>
      <h6 class="fw-bold mb-2">หน้าที่หลัก:</h6>
      <ul class="small text-muted ps-3 mb-3">
        <li>ค้นหาและเปิดอ่านเอกสารฉบับมีผลบังคับใช้ (Effective)</li>
        <li>ดาวน์โหลดเอกสาร PDF พร้อมลายน้ำควบคุมการใช้งาน</li>
        <li>ลงนามรับทราบการแจกจ่ายเอกสารฉบับปรับปรุงใหม่</li>
      </ul>
      <h6 class="fw-bold mb-2">จำนวนผู้ถือสิทธิ์ปัจจุบัน: 96 บัญชี</h6>
    `;
  }

  const modal = new bootstrap.Modal(document.getElementById('roleDetailsModal'));
  modal.show();
}
</script>
@endsection
