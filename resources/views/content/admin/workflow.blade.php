@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'จัดการขั้นตอนการอนุมัติ (Workflow Steps & Approval Matrix) - QMES')

@section('vendor-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
@endsection

@section('page-style')
<style>
  .workflow-pipeline-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    transition: all 0.25s ease;
  }
  .pipeline-step-node {
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    padding: 1rem;
    position: relative;
    transition: all 0.2s ease;
    height: 100%;
  }
  .pipeline-step-node.active-node {
    background: #ffffff;
    box-shadow: 0 4px 12px rgba(115, 103, 240, 0.08);
  }
  .pipeline-step-node.inactive-node {
    opacity: 0.55;
    background: #f1f5f9;
    border-style: dashed;
  }
  .pipeline-step-node:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
  }
  .step-connector-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 1.5rem;
  }
  .step-table th {
    background-color: #1e293b !important;
    color: #f8fafc !important;
    font-size: 0.76rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none !important;
    padding: 0.75rem 0.65rem !important;
    vertical-align: middle;
  }
  .step-table td {
    vertical-align: middle;
    font-size: 0.84rem;
    padding: 0.75rem 0.65rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .approver-avatar-mini {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ffffff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    margin-left: -8px;
  }
  .approver-avatar-mini:first-child {
    margin-left: 0;
  }
  .avatar-stack-wrap {
    display: inline-flex;
    align-items: center;
  }
  .perm-badge {
    font-size: 0.70rem;
    font-weight: 600;
    padding: 0.2rem 0.45rem;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 3px;
  }
  /* Popover รหัสขั้นตอน */
  .step-code-popover { max-width: 320px; border: 0; border-radius: 12px; box-shadow: 0 10px 30px rgba(15,23,42,.15); overflow: hidden; }
  .step-code-popover .popover-header { background: #7367f0; color: #fff; font-size: .82rem; font-weight: 600; padding: .6rem .9rem; border: 0; }
  .step-code-popover .popover-header::before { display: none; }
  .step-code-popover.bs-popover-bottom .popover-arrow::after { border-bottom-color: #7367f0; }
  .step-code-popover .popover-body { padding: .35rem; }
  .scp-item { display: flex; align-items: center; gap: .6rem; padding: .45rem .55rem; border-radius: 8px; }
  .scp-item:hover { background: #f8f7fa; }
  .scp-icon { width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 15px; }
  .scp-body { flex: 1; min-width: 0; }
  .scp-code { font-family: monospace; font-weight: 700; font-size: .8rem; color: #5d596c; }
  .scp-name { font-size: .7rem; color: #a5a3ae; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .scp-status { font-size: .65rem; font-weight: 600; padding: .15rem .45rem; border-radius: 20px; flex-shrink: 0; }
  .scp-status.on { background: #dff7e9; color: #28c76f; }
  .scp-status.off { background: #f1f1f2; color: #a8aaae; }
  .select2-container--bootstrap-5 .select2-selection {
    min-height: 42px;
    padding: 0.35rem 0.75rem !important;
    border-radius: 6px;
    border-color: #dbdade;
  }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <div>
    <h4 class="fw-bold mb-1 d-flex align-items-center">
      <span class="badge bg-label-primary p-2 rounded-2 me-2">
        <i class="ti tabler-git-branch fs-4"></i>
      </span>
      จัดการขั้นตอนการอนุมัติ (Workflow & Approval Steps Management)
    </h4>
    <p class="text-muted mb-0 small ps-1">
      กำหนดสายการพิจารณาอนุมัติคำขอ: เพิ่มขั้นตอน, ลดขั้นตอน, ปิด/เปิดขั้นตอนการทำงาน และกำหนดสิทธิ์ผู้อนุมัติในแต่ละระดับ
    </p>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin-approvers') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-xs">
      <i class="ti tabler-users-group me-1"></i>เมทริกซ์สิทธิ์ผู้อนุมัติรวม (Approver Matrix)
    </a>
    <button class="btn btn-primary btn-sm d-flex align-items-center fw-medium shadow-sm"
            data-bs-toggle="modal" data-bs-target="#addStepModal"
            style="background-color: #7367f0; border-color: #7367f0;">
      <i class="ti tabler-plus me-1"></i>เพิ่มขั้นตอนใหม่ (Add Step)
    </button>
  </div>
</div>

<!-- 4 Top Summary Stats Cards -->
<div class="row g-3 mb-4">
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body py-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-primary">
              <i class="ti tabler-git-branch fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-primary rounded-pill fw-semibold">รวมในระบบ</span>
        </div>
        <h3 class="mb-0 fw-bold text-heading">{{ $totalSteps }} <small class="text-muted fs-6 fw-normal">ขั้นตอน</small></h3>
        <p class="text-muted mb-0 small mt-1">ขั้นตอนการอนุมัติที่กำหนดไว้</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body py-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-success">
              <i class="ti tabler-circle-check fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-success rounded-pill fw-semibold">เปิดใช้งาน</span>
        </div>
        <h3 class="mb-0 fw-bold text-success">{{ $activeSteps }} <small class="text-muted fs-6 fw-normal">ขั้นตอน</small></h3>
        <p class="text-muted mb-0 small mt-1">อยู่ในสายการพิจารณาขณะนี้</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body py-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-secondary">
              <i class="ti tabler-circle-minus fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-secondary rounded-pill fw-semibold">ลดทอน/ปิด</span>
        </div>
        <h3 class="mb-0 fw-bold text-muted">{{ $inactiveSteps }} <small class="text-muted fs-6 fw-normal">ขั้นตอน</small></h3>
        <p class="text-muted mb-0 small mt-1">ปิดใช้งาน/ลดขั้นตอน (เปิดคืนได้)</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body py-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-info">
              <i class="ti tabler-users fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-info rounded-pill fw-semibold">Active</span>
        </div>
        <h3 class="mb-0 fw-bold text-info">{{ $totalApprovers }} <small class="text-muted fs-6 fw-normal">ท่าน</small></h3>
        <p class="text-muted mb-0 small mt-1">ผู้อนุมัติที่ได้รับมอบหมายสิทธิ์</p>
      </div>
    </div>
  </div>
</div>

<!-- Interactive Visual Workflow Pipeline (จำลองสายการอนุมัติ) -->
<div class="card border-0 shadow-sm mb-4">
  <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h6 class="mb-0 fw-bold d-flex align-items-center">
        <i class="ti tabler-arrows-split-2 me-2 text-primary"></i>
        ผังลำดับสายการอนุมัติเอกสาร DAR (Active Approval Flow Pipeline)
      </h6>
      <small class="text-muted">ลำดับขั้นตอนการพิจารณาตามมาตรฐาน ISO 9001 ที่ระบบกำลังใช้งานจริง</small>
    </div>
    <span class="badge bg-label-primary px-3 py-1.5 font-monospace">
      สายการอนุมัติ: {{ $activeSteps }} ขั้นตอน
    </span>
  </div>
  <div class="card-body py-4">
    <div class="row g-3 align-items-stretch justify-content-center">
      @php $activeList = $steps->where('status', 'active')->values(); @endphp
      @forelse($activeList as $idx => $s)
        <div class="col-lg-3 col-md-6">
          <div class="pipeline-step-node active-node border-{{ $s->color }} d-flex flex-column justify-content-between">
            <div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-{{ $s->color }} text-white font-monospace" style="font-size: 0.72rem;">
                  Step {{ $s->step_no }}
                </span>
                <span class="badge bg-label-info font-monospace" style="font-size: 0.70rem;">
                  <i class="ti tabler-clock me-1"></i>SLA {{ $s->sla_days }} วัน
                </span>
              </div>
              <div class="d-flex align-items-center mb-2">
                <div class="avatar avatar-sm me-2 bg-label-{{ $s->color }} rounded-circle d-flex align-items-center justify-content-center">
                  <i class="{{ $s->icon ?: 'ti tabler-clipboard-check' }} fs-5"></i>
                </div>
                <div>
                  <h6 class="mb-0 fw-bold text-dark text-truncate" style="max-width: 170px;" title="{{ $s->name }}">{{ $s->name }}</h6>
                  <small class="text-muted" style="font-size: 0.72rem;">{{ $s->name_en ?: 'Approval Step' }}</small>
                </div>
              </div>
              <p class="text-muted small mb-2 text-truncate-2" style="font-size: 0.76rem; min-height: 2.3em;">
                {{ $s->description ?: 'พิจารณาและตรวจสอบตามสิทธิ์ที่ได้รับมอบหมาย' }}
              </p>
            </div>

            <div class="pt-2 border-top">
              <div class="d-flex justify-content-between align-items-center">
                <div class="avatar-stack-wrap" title="ผู้อนุมัติที่มีสิทธิ์ในขั้นตอนนี้">
                  @php $auths = $s->activeAuthorities->take(3); @endphp
                  @forelse($auths as $au)
                    <img src="{{ $au->user && $au->user->profile_pic ? asset($au->user->profile_pic) : 'https://ui-avatars.com/api/?name='.urlencode($au->emp_name).'&background=random&color=fff' }}"
                         class="approver-avatar-mini" title="{{ $au->emp_name }}">
                  @empty
                    <span class="text-danger small" style="font-size: 0.72rem;"><i class="ti tabler-alert-circle me-1"></i>ยังไม่มีผู้อนุมัติ</span>
                  @endforelse
                  @if($s->activeAuthorities->count() > 3)
                    <span class="badge rounded-pill bg-light text-dark ms-1" style="font-size: 0.65rem;">+{{ $s->activeAuthorities->count() - 3 }}</span>
                  @endif
                </div>
                <button type="button" class="btn btn-xs btn-label-primary px-2"
                        onclick="openAssignApproverModal({{ $s->id }}, '{{ addslashes($s->name) }}', '{{ $s->required_role }}')"
                        title="มอบหมายผู้อนุมัติ">
                  <i class="ti tabler-user-plus me-1"></i>{{ $s->activeAuthorities->count() }} ท่าน
                </button>
              </div>
            </div>
          </div>
        </div>
        @if(!$loop->last)
          <div class="col-auto d-none d-lg-flex align-items-center px-0">
            <i class="ti tabler-arrow-right fs-4 text-muted"></i>
          </div>
        @endif
      @empty
        <div class="col-12 text-center py-4 text-muted">
          <i class="ti tabler-git-branch-deleted fs-2 mb-2 d-block opacity-50"></i>
          ยังไม่มีขั้นตอนการอนุมัติที่เปิดใช้งาน กรุณากดปุ่ม "เพิ่มขั้นตอนใหม่" ด้านบน
        </div>
      @endforelse
    </div>
  </div>
</div>

<!-- Main Step Management Table (ตารางจัดการขั้นตอน & สิทธิ์การอนุมัติ) -->
<div class="card border-0 shadow-sm">
  <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h6 class="mb-0 fw-bold d-flex align-items-center">
        <i class="ti tabler-list-details me-2 text-primary"></i>
        ตารางจัดการขั้นตอนการอนุมัติ (Approval Step Rules & Permissions)
      </h6>
      <small class="text-muted">คลิกสวิตช์เพื่อ "ลดขั้นตอน" หรือ "เปิดใช้งาน" ทันที / ปรับลำดับ / จัดการสิทธิ์ผู้อนุมัติ</small>
    </div>
    <div class="d-flex align-items-center gap-2">
      <input type="text" id="searchStepInput" class="form-control form-control-sm" placeholder="ค้นหาขั้นตอน..." style="width: 200px;">
    </div>
  </div>

  <div class="table-responsive">
    <table class="table step-table align-middle mb-0" id="workflowStepTable">
      <thead>
        <tr>
          <th class="text-center" style="width: 80px;">ลำดับ</th>
          <th style="min-width: 220px;">รหัส & ชื่อขั้นตอน (Step Name)</th>
          <th style="min-width: 170px;">ตำแหน่ง/บทบาทผู้มีสิทธิ์ (Required Role)</th>
          <th class="text-center" style="width: 170px;">สิทธิ์ในขั้นตอนนี้</th>
          <th style="min-width: 180px;">ผู้อนุมัติในขั้นตอนนี้ (Approvers)</th>
          <th class="text-center" style="width: 90px;">SLA</th>
          <th class="text-center" style="width: 110px;">สถานะขั้นตอน</th>
          <th class="text-center pe-3" style="width: 140px;">จัดการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($steps as $s)
        <tr class="{{ $s->status === 'inactive' ? 'table-light opacity-75' : '' }}" id="step-row-{{ $s->id }}">
          <!-- ลำดับ และปุ่มย้าย -->
          <td class="text-center">
            <div class="d-flex align-items-center justify-content-center gap-1">
              <span class="badge bg-label-dark font-monospace fw-bold" style="font-size: 0.78rem;">
                {{ $s->status === 'active' ? 'Step ' . $s->step_no : '-' }}
              </span>
              <div class="btn-group-vertical btn-group-xs ms-1">
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary py-0" style="height: 16px;"
                        onclick="moveStepOrder({{ $s->id }}, 'up')" title="เลื่อนขึ้น">
                  <i class="ti tabler-chevron-up fs-6"></i>
                </button>
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary py-0" style="height: 16px;"
                        onclick="moveStepOrder({{ $s->id }}, 'down')" title="เลื่อนลง">
                  <i class="ti tabler-chevron-down fs-6"></i>
                </button>
              </div>
            </div>
          </td>

          <!-- ชื่อขั้นตอน และรหัส -->
          <td>
            <div class="d-flex align-items-center">
              <div class="avatar avatar-sm me-2.5 bg-label-{{ $s->color }} rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                <i class="{{ $s->icon ?: 'ti tabler-clipboard-check' }} fs-5"></i>
              </div>
              <div>
                <span class="fw-bold text-heading d-block" style="font-size: 0.88rem;">{{ $s->name }}</span>
                <div class="d-flex align-items-center gap-1 mt-0.5">
                  <span class="badge bg-label-secondary font-monospace" style="font-size: 0.68rem;">{{ $s->step_code }}</span>
                  @if($s->name_en)
                    <small class="text-muted" style="font-size: 0.74rem;">{{ $s->name_en }}</small>
                  @endif
                </div>
                @if($s->description)
                  <small class="text-muted d-block text-truncate mt-0.5" style="max-width: 250px;" title="{{ $s->description }}">
                    {{ $s->description }}
                  </small>
                @endif
              </div>
            </div>
          </td>

          <!-- บทบาทผู้มีสิทธิ์ -->
          <td>
            <div class="d-flex flex-column gap-1">
              <span class="fw-semibold text-dark small">
                {{ $s->required_role ?: 'ผู้มีอำนาจอนุมัติ' }}
              </span>
              @if($s->role_slug)
                <span class="badge bg-label-primary font-monospace" style="font-size: 0.68rem; width: fit-content;">
                  Role: {{ strtoupper($s->role_slug) }}
                </span>
              @endif
            </div>
          </td>

          <!-- สิทธิ์ในขั้นตอนนี้ -->
          <td class="text-center">
            <div class="d-flex flex-wrap gap-1 justify-content-center">
              @if($s->can_approve)
                <span class="perm-badge bg-label-success" title="อนุมัติได้"><i class="ti tabler-check"></i>อนุมัติ</span>
              @endif
              @if($s->can_reject)
                <span class="perm-badge bg-label-danger" title="ปฏิเสธได้"><i class="ti tabler-x"></i>ปฏิเสธ</span>
              @endif
              @if($s->can_return)
                <span class="perm-badge bg-label-warning" title="ส่งกลับแก้ไขได้"><i class="ti tabler-rotate"></i>ส่งกลับ</span>
              @endif
              @if($s->can_skip)
                <span class="perm-badge bg-label-info" title="ข้ามขั้นตอนนี้ได้"><i class="ti tabler-player-skip-forward"></i>ข้ามได้</span>
              @endif
            </div>
          </td>

          <!-- ผู้อนุมัติในขั้นตอนนี้ -->
          <td>
            <div class="d-flex align-items-center justify-content-between">
              <div class="avatar-stack-wrap">
                @php $authList = $s->authorities->where('status', 'active'); @endphp
                @forelse($authList->take(4) as $au)
                  <img src="{{ $au->user && $au->user->profile_pic ? asset($au->user->profile_pic) : 'https://ui-avatars.com/api/?name='.urlencode($au->emp_name).'&background=random&color=fff' }}"
                       class="approver-avatar-mini" title="{{ $au->emp_name }} ({{ $au->emp_code }})">
                @empty
                  <span class="text-muted small" style="font-size: 0.74rem;">ยังไม่ได้กำหนด</span>
                @endforelse
                @if($authList->count() > 4)
                  <span class="badge rounded-pill bg-light text-dark ms-1" style="font-size: 0.68rem;">+{{ $authList->count() - 4 }}</span>
                @endif
              </div>
              <button type="button" class="btn btn-xs btn-outline-primary ms-1"
                      onclick="openAssignApproverModal({{ $s->id }}, '{{ addslashes($s->name) }}', '{{ $s->required_role }}')"
                      title="เพิ่ม/จัดการผู้อนุมัติในขั้นตอนนี้">
                <i class="ti tabler-user-plus me-0.5"></i>กำหนดสิทธิ์
              </button>
            </div>
          </td>

          <!-- SLA -->
          <td class="text-center">
            <span class="badge bg-label-info font-monospace">
              <i class="ti tabler-clock me-1"></i>{{ $s->sla_days }} วัน
            </span>
          </td>

          <!-- สถานะ (เปิด / ลดขั้นตอน) -->
          <td class="text-center">
            <div class="form-check form-switch d-inline-block">
              <input class="form-check-input cursor-pointer" type="checkbox" id="toggle-step-{{ $s->id }}"
                     {{ $s->status === 'active' ? 'checked' : '' }}
                     onchange="toggleStepStatus({{ $s->id }}, '{{ addslashes($s->name) }}', this)">
              <label class="form-check-label small fw-semibold {{ $s->status === 'active' ? 'text-success' : 'text-muted' }}" for="toggle-step-{{ $s->id }}">
                {{ $s->status === 'active' ? 'ใช้งาน' : 'ลดขั้นตอน' }}
              </label>
            </div>
          </td>

          <!-- การจัดการ -->
          <td class="text-center pe-3">
            <div class="d-inline-flex gap-1">
              <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill" title="แก้ไขขั้นตอน"
                      onclick="openEditStepModal({{ json_encode($s) }})">
                <i class="ti tabler-edit fs-5"></i>
              </button>
              <button type="button" class="btn btn-sm btn-icon btn-text-danger rounded-pill" title="ลบขั้นตอน"
                      onclick="deleteStep({{ $s->id }}, '{{ addslashes($s->name) }}')">
                <i class="ti tabler-trash fs-5"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center py-5 text-muted">
            <i class="ti tabler-inbox fs-1 mb-2 d-block opacity-50"></i>
            ไม่พบข้อมูลขั้นตอนการอนุมัติในระบบ
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- ================= MODALS ================= -->

<!-- 1. Modal: เพิ่มขั้นตอนใหม่ (Add Step Modal) -->
<div class="modal fade" id="addStepModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom py-3 bg-light">
        <h5 class="modal-title fw-bold d-flex align-items-center">
          <span class="badge bg-label-primary p-2 rounded-2 me-2">
            <i class="ti tabler-git-branch fs-5"></i>
          </span>
          เพิ่มขั้นตอนการอนุมัติใหม่ (Add Approval Step)
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addStepForm" onsubmit="event.preventDefault(); submitAddStep();">
        @csrf
        <div class="modal-body py-4">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <label class="form-label fw-semibold small text-muted mb-0">
                  รหัสขั้นตอน (Step Code) <span class="text-danger">*</span>
                </label>
                <span class="badge bg-label-info cursor-pointer d-inline-flex align-items-center gap-1 shadow-2xs"
                      data-bs-toggle="popover" 
                      data-bs-trigger="hover focus" 
                      data-bs-html="true" 
                      data-bs-placement="bottom" 
                      data-bs-custom-class="step-code-popover"
                      title="&lt;i class='ti tabler-list-check me-1'&gt;&lt;/i&gt;รหัสที่มีอยู่แล้ว &lt;span class='opacity-75 fw-normal'&gt;({{ $steps->count() }})&lt;/span&gt;" 
                      data-bs-content="@foreach($steps as $st)&lt;div class='scp-item'&gt;&lt;span class='scp-icon bg-label-{{ $st->color }}'&gt;&lt;i class='{{ $st->icon }}'&gt;&lt;/i&gt;&lt;/span&gt;&lt;div class='scp-body'&gt;&lt;div class='scp-code'&gt;{{ $st->step_code }}&lt;/div&gt;&lt;div class='scp-name'&gt;{{ $st->name }}&lt;/div&gt;&lt;/div&gt;&lt;span class='scp-status {{ $st->status === 'active' ? 'on' : 'off' }}'&gt;{{ $st->status === 'active' ? 'Step ' . $st->step_no : 'ปิด' }}&lt;/span&gt;&lt;/div&gt;@endforeach">
                  <i class="ti tabler-info-circle fs-6"></i> รหัสที่มีอยู่ ({{ $steps->count() }})
                </span>
              </div>
              <input type="text" name="step_code" class="form-control font-monospace" placeholder="เช่น step_dept_head" required>
              <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">ภาษาอังกฤษ + ขีดล่าง _ และห้ามซ้ำกับรหัสที่มีอยู่</small>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">กรอบเวลา SLA ดำเนินการ (วัน) <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="number" name="sla_days" class="form-control" value="2" min="1" max="60" required>
                <span class="input-group-text">วันทำการ</span>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ชื่อขั้นตอนภาษาไทย <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="เช่น Step 2: ผู้จัดการฝ่ายตรวจสอบ" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ชื่อขั้นตอนภาษาอังกฤษ</label>
              <input type="text" name="name_en" class="form-control" placeholder="เช่น Department Manager Review">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ตำแหน่ง/บทบาทผู้มีสิทธิ์</label>
              <input type="text" name="required_role" class="form-control" placeholder="เช่น ผู้จัดการแผนก / QMR">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ผูกกับ Role ในระบบ (System Role Slug)</label>
              <select name="role_slug" class="form-select">
                <option value="">-- ไม่ระบุ Role บังคับ --</option>
                <option value="di">DI Officer (เจ้าหน้าที่ DI)</option>
                <option value="qmr">QMR (ตัวแทนฝ่ายบริหาร)</option>
                <option value="ceo">CEO / Executive (ผู้บริหารสูงสุด)</option>
                <option value="dcc">DCC Controller (ผู้ควบคุมระบบเอกสาร)</option>
                <option value="dept_head">Department Head (ผู้จัดการฝ่าย)</option>
                <option value="admin">System Admin (ผู้ดูแลระบบ)</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">สีประจำขั้นตอน (Badge Color) <span class="text-danger">*</span></label>
              <select name="color" class="form-select" required>
                <option value="primary" selected>สีน้ำเงิน / ม่วง (Primary)</option>
                <option value="warning">สีส้ม (Warning - รอดำเนินการ)</option>
                <option value="info">สีฟ้า (Info - ตรวจสอบ)</option>
                <option value="success">สีเขียว (Success - อนุมัติสำเร็จ)</option>
                <option value="danger">สีแดง (Danger - ด่วน/ฉุกเฉิน)</option>
                <option value="secondary">สีเทา (Secondary)</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ไอคอน (Tabler Icon)</label>
              <select name="icon" class="form-select">
                <option value="ti tabler-clipboard-check" selected>Clipboard Check (ตรวจสอบคำขอ)</option>
                <option value="ti tabler-shield-check">Shield Check (รับรองมาตรฐาน ISO)</option>
                <option value="ti tabler-award">Award (อนุมัติลงนาม CEO)</option>
                <option value="ti tabler-folders">Folders (จัดเก็บแจกจ่าย DCC)</option>
                <option value="ti tabler-user-check">User Check (หัวหน้างานตรวจทาน)</option>
                <option value="ti tabler-signature">Signature (ลงนามอนุมัติ)</option>
                <option value="ti tabler-stamp">Stamp (ประทับตรารับรอง)</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-muted d-block">สิทธิ์การดำเนินการในขั้นตอนนี้ (Step Permissions)</label>
              <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded border">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_approve" id="add_can_approve" value="1" checked>
                  <label class="form-check-label fw-semibold text-success small" for="add_can_approve">
                    <i class="ti tabler-check me-1"></i>มีสิทธิ์อนุมัติ (Can Approve)
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_reject" id="add_can_reject" value="1" checked>
                  <label class="form-check-label fw-semibold text-danger small" for="add_can_reject">
                    <i class="ti tabler-x me-1"></i>มีสิทธิ์ปฏิเสธ (Can Reject)
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_return" id="add_can_return" value="1" checked>
                  <label class="form-check-label fw-semibold text-warning small" for="add_can_return">
                    <i class="ti tabler-rotate me-1"></i>มีสิทธิ์ส่งกลับแก้ไข (Can Return)
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_skip" id="add_can_skip" value="1">
                  <label class="form-check-label fw-semibold text-info small" for="add_can_skip">
                    <i class="ti tabler-player-skip-forward me-1"></i>ข้ามขั้นตอนนี้ได้ (Optional Skip)
                  </label>
                </div>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-muted">คำอธิบายรายละเอียดงานในขั้นตอนนี้</label>
              <textarea name="description" class="form-control" rows="2" placeholder="อธิบายหน้าที่ของผู้รับผิดชอบในขั้นตอนนี้ เช่น ตรวจสอบความสอดคล้องกับระเบียบปฏิบัติ..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top py-2.5">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-primary btn-sm px-4" style="background-color: #7367f0;">
            <i class="ti tabler-check me-1"></i>บันทึกขั้นตอนใหม่
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 2. Modal: แก้ไขขั้นตอน (Edit Step Modal) -->
<div class="modal fade" id="editStepModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom py-3 bg-light">
        <h5 class="modal-title fw-bold d-flex align-items-center">
          <span class="badge bg-label-info p-2 rounded-2 me-2">
            <i class="ti tabler-edit fs-5"></i>
          </span>
          แก้ไขขั้นตอนการอนุมัติ (Edit Step)
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editStepForm" onsubmit="event.preventDefault(); submitEditStep();">
        @csrf
        @method('PUT')
        <input type="hidden" id="edit_step_id">
        <div class="modal-body py-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">รหัสขั้นตอน (ห้ามแก้ไข)</label>
              <input type="text" id="edit_step_code" class="form-control font-monospace bg-light" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">กรอบเวลา SLA ดำเนินการ (วัน) <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="number" id="edit_sla_days" name="sla_days" class="form-control" min="1" max="60" required>
                <span class="input-group-text">วันทำการ</span>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ชื่อขั้นตอนภาษาไทย <span class="text-danger">*</span></label>
              <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ชื่อขั้นตอนภาษาอังกฤษ</label>
              <input type="text" id="edit_name_en" name="name_en" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ตำแหน่ง/บทบาทผู้มีสิทธิ์</label>
              <input type="text" id="edit_required_role" name="required_role" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ผูกกับ Role ในระบบ (System Role Slug)</label>
              <select id="edit_role_slug" name="role_slug" class="form-select">
                <option value="">-- ไม่ระบุ Role บังคับ --</option>
                <option value="di">DI Officer (เจ้าหน้าที่ DI)</option>
                <option value="qmr">QMR (ตัวแทนฝ่ายบริหาร)</option>
                <option value="ceo">CEO / Executive (ผู้บริหารสูงสุด)</option>
                <option value="dcc">DCC Controller (ผู้ควบคุมระบบเอกสาร)</option>
                <option value="dept_head">Department Head (ผู้จัดการฝ่าย)</option>
                <option value="admin">System Admin (ผู้ดูแลระบบ)</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">สีประจำขั้นตอน <span class="text-danger">*</span></label>
              <select id="edit_color" name="color" class="form-select" required>
                <option value="primary">สีน้ำเงิน / ม่วง (Primary)</option>
                <option value="warning">สีส้ม (Warning - รอดำเนินการ)</option>
                <option value="info">สีฟ้า (Info - ตรวจสอบ)</option>
                <option value="success">สีเขียว (Success - อนุมัติสำเร็จ)</option>
                <option value="danger">สีแดง (Danger - ด่วน/ฉุกเฉิน)</option>
                <option value="secondary">สีเทา (Secondary)</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ไอคอน (Tabler Icon)</label>
              <select id="edit_icon" name="icon" class="form-select">
                <option value="ti tabler-clipboard-check">Clipboard Check (ตรวจสอบคำขอ)</option>
                <option value="ti tabler-shield-check">Shield Check (รับรองมาตรฐาน ISO)</option>
                <option value="ti tabler-award">Award (อนุมัติลงนาม CEO)</option>
                <option value="ti tabler-folders">Folders (จัดเก็บแจกจ่าย DCC)</option>
                <option value="ti tabler-user-check">User Check (หัวหน้างานตรวจทาน)</option>
                <option value="ti tabler-signature">Signature (ลงนามอนุมัติ)</option>
                <option value="ti tabler-stamp">Stamp (ประทับตรารับรอง)</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-muted d-block">สิทธิ์การดำเนินการในขั้นตอนนี้ (Step Permissions)</label>
              <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded border">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_approve" id="edit_can_approve" value="1">
                  <label class="form-check-label fw-semibold text-success small" for="edit_can_approve">
                    <i class="ti tabler-check me-1"></i>มีสิทธิ์อนุมัติ (Can Approve)
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_reject" id="edit_can_reject" value="1">
                  <label class="form-check-label fw-semibold text-danger small" for="edit_can_reject">
                    <i class="ti tabler-x me-1"></i>มีสิทธิ์ปฏิเสธ (Can Reject)
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_return" id="edit_can_return" value="1">
                  <label class="form-check-label fw-semibold text-warning small" for="edit_can_return">
                    <i class="ti tabler-rotate me-1"></i>มีสิทธิ์ส่งกลับแก้ไข (Can Return)
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_skip" id="edit_can_skip" value="1">
                  <label class="form-check-label fw-semibold text-info small" for="edit_can_skip">
                    <i class="ti tabler-player-skip-forward me-1"></i>ข้ามขั้นตอนนี้ได้ (Optional Skip)
                  </label>
                </div>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-muted">คำอธิบายรายละเอียดงานในขั้นตอนนี้</label>
              <textarea id="edit_description" name="description" class="form-control" rows="2"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top py-2.5">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-primary btn-sm px-4" style="background-color: #7367f0;">
            <i class="ti tabler-check me-1"></i>บันทึกการแก้ไข
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 3. Modal: กำหนดสิทธิ์ผู้อนุมัติในขั้นตอนนี้ (Assign Approver Modal) -->
<div class="modal fade" id="assignApproverModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom py-3 bg-light">
        <h5 class="modal-title fw-bold d-flex align-items-center">
          <span class="badge bg-label-success p-2 rounded-2 me-2">
            <i class="ti tabler-user-check fs-5"></i>
          </span>
          กำหนดสิทธิ์ผู้อนุมัติ (Assign Approver Authority)
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="assignApproverForm" onsubmit="event.preventDefault(); submitAssignApprover();">
        @csrf
        <input type="hidden" id="assign_step_id">
        <div class="modal-body py-4">
          <div class="alert alert-primary d-flex align-items-center py-2 px-3 mb-3" role="alert">
            <i class="ti tabler-info-circle fs-4 me-2"></i>
            <div>
              กำหนดสิทธิ์ผู้อนุมัติสำหรับขั้นตอน: <strong id="assign_step_title_display">-</strong>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-7">
              <label class="form-label fw-semibold small text-muted">เลือกพนักงานผู้อนุมัติ <span class="text-danger">*</span></label>
              <select name="emp_id" id="assign_emp_id" class="form-select select2" required style="width: 100%;">
                <option value="">-- พิมพ์ชื่อ หรือ รหัสพนักงานเพื่อค้นหา --</option>
                @foreach($employees as $emp)
                  @php
                    $dName = $deptMap[$emp->dept_id] ?? 'Kumwell';
                  @endphp
                  <option value="{{ $emp->id }}" data-code="{{ $emp->emp_code }}" data-name="{{ $emp->firstname }} {{ $emp->lastname }}">
                    {{ $emp->emp_code }} - {{ $emp->firstname }} {{ $emp->lastname }} ({{ $dName }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold small text-muted">ตำแหน่งที่ใช้ในการอนุมัติ</label>
              <input type="text" name="position_title" id="assign_position_title" class="form-control" placeholder="เช่น ผู้จัดการฝ่าย / QMR">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-muted d-block">สิทธิ์ของผู้อนุมัติท่านนี้</label>
              <div class="d-flex flex-wrap gap-4 p-2.5 bg-light rounded border">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_approve" id="assign_can_approve" value="1" checked>
                  <label class="form-check-label fw-semibold text-success small" for="assign_can_approve">
                    <i class="ti tabler-check me-1"></i>อนุมัติคำขอได้
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_reject" id="assign_can_reject" value="1" checked>
                  <label class="form-check-label fw-semibold text-danger small" for="assign_can_reject">
                    <i class="ti tabler-x me-1"></i>ปฏิเสธคำขอได้
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="can_return" id="assign_can_return" value="1" checked>
                  <label class="form-check-label fw-semibold text-warning small" for="assign_can_return">
                    <i class="ti tabler-rotate me-1"></i>ส่งกลับแก้ไขได้
                  </label>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ขอบเขตแผนกที่อนุมัติได้</label>
              <select name="department_scope[]" class="form-select select2" multiple style="width: 100%;">
                <option value="ALL" selected>ทุกแผนกในองค์กร (ALL)</option>
                @foreach($departments as $dept)
                  <option value="{{ $dept->code }}">{{ $dept->code }} - {{ $dept->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-muted">ขอบเขตประเภทเอกสาร</label>
              <select name="document_type_scope[]" class="form-select select2" multiple style="width: 100%;">
                <option value="ALL" selected>ทุกประเภทเอกสาร (ALL)</option>
                <option value="Procedure">Procedure (ระเบียบปฏิบัติ - PR/SOP)</option>
                <option value="Work Instruction">Work Instruction (วิธีปฏิบัติงาน - WI)</option>
                <option value="Form">Form (แบบฟอร์ม - FM)</option>
                <option value="Standard">Standard / Spec (มาตรฐาน - SD/SPEC)</option>
                <option value="Quality Manual">Quality Manual (คู่มือคุณภาพ - QM)</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-muted">หมายเหตุเพิ่มเติม</label>
              <input type="text" name="notes" class="form-control" placeholder="เช่น ผู้อนุมัติหลักฝ่ายวิศวกรรม, ผู้มีอำนาจลงนามแทน">
            </div>
          </div>
        </div>
        <div class="modal-footer border-top py-2.5">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-primary btn-sm px-4" style="background-color: #7367f0;">
            <i class="ti tabler-user-check me-1"></i>บันทึกสิทธิ์ผู้อนุมัติ
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('vendor-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
  // Initialize Popovers with HTML
  const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
  popoverTriggerList.map(function (el) {
    return new bootstrap.Popover(el, { sanitize: false });
  });

  // Initialize Tooltips
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (el) {
    return new bootstrap.Tooltip(el);
  });

  // Initialize Select2 in modals
  $('.select2').select2({
    theme: 'bootstrap-5',
    dropdownParent: $('#assignApproverModal')
  });

  // Search in steps table
  $('#searchStepInput').on('keyup', function() {
    const val = $(this).val().toLowerCase();
    $('#workflowStepTable tbody tr').filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
    });
  });
});

// 1. Submit Add Step
function submitAddStep() {
  const form = document.getElementById('addStepForm');
  const formData = new FormData(form);

  Swal.fire({
    title: 'กำลังบันทึกขั้นตอนใหม่...',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  });

  fetch("{{ route('admin-workflow-step-store') }}", {
    method: 'POST',
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      Swal.fire({
        icon: 'success',
        title: 'สำเร็จ!',
        text: data.message,
        timer: 1500,
        showConfirmButton: false
      }).then(() => location.reload());
    } else {
      Swal.fire({
        icon: 'error',
        title: 'เกิดข้อผิดพลาด',
        text: data.message || 'ไม่สามารถบันทึกขั้นตอนได้'
      });
    }
  })
  .catch(err => {
    console.error(err);
    Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'เชื่อมต่อเซิร์ฟเวอร์ล้มเหลว' });
  });
}

// 2. Open Edit Step Modal
function openEditStepModal(step) {
  $('#edit_step_id').val(step.id);
  $('#edit_step_code').val(step.step_code);
  $('#edit_name').val(step.name);
  $('#edit_name_en').val(step.name_en || '');
  $('#edit_required_role').val(step.required_role || '');
  $('#edit_role_slug').val(step.role_slug || '');
  $('#edit_sla_days').val(step.sla_days);
  $('#edit_color').val(step.color || 'primary');
  $('#edit_icon').val(step.icon || 'ti tabler-clipboard-check');
  $('#edit_description').val(step.description || '');

  $('#edit_can_approve').prop('checked', !!step.can_approve);
  $('#edit_can_reject').prop('checked', !!step.can_reject);
  $('#edit_can_return').prop('checked', !!step.can_return);
  $('#edit_can_skip').prop('checked', !!step.can_skip);

  const modal = new bootstrap.Modal(document.getElementById('editStepModal'));
  modal.show();
}

// 3. Submit Edit Step
function submitEditStep() {
  const stepId = $('#edit_step_id').val();
  const form = document.getElementById('editStepForm');
  const formData = new FormData(form);

  Swal.fire({
    title: 'กำลังบันทึกการแก้ไข...',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  });

  fetch(`/admin/workflow/steps/${stepId}`, {
    method: 'POST',
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      Swal.fire({
        icon: 'success',
        title: 'สำเร็จ!',
        text: data.message,
        timer: 1500,
        showConfirmButton: false
      }).then(() => location.reload());
    } else {
      Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: data.message });
    }
  })
  .catch(err => {
    console.error(err);
    Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'เชื่อมต่อเซิร์ฟเวอร์ล้มเหลว' });
  });
}

// 4. Toggle Step Status (เปิด / ลดขั้นตอน)
function toggleStepStatus(stepId, stepName, checkbox) {
  const willDeactivate = !checkbox.checked;

  Swal.fire({
    title: willDeactivate ? 'ยืนยันลดขั้นตอนการอนุมัตินี้?' : 'เปิดใช้งานขั้นตอนการอนุมัตินี้?',
    text: willDeactivate 
      ? `ต้องการปิดใช้งาน / ลดขั้นตอน "${stepName}" ออกจากสายการพิจารณาหรือไม่? (คำขอในอนาคตจะข้ามขั้นตอนนี้)`
      : `ต้องการเปิดใช้งานขั้นตอน "${stepName}" ในสายการพิจารณาหรือไม่?`,
    icon: willDeactivate ? 'warning' : 'question',
    showCancelButton: true,
    confirmButtonColor: willDeactivate ? '#ea5455' : '#7367f0',
    cancelButtonColor: '#82868b',
    confirmButtonText: willDeactivate ? 'ยืนยันลดขั้นตอน' : 'ยืนยันเปิดใช้งาน',
    cancelButtonText: 'ยกเลิก'
  }).then((result) => {
    if (result.isConfirmed) {
      fetch(`/admin/workflow/steps/${stepId}/toggle`, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: 'สำเร็จ!',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
          }).then(() => location.reload());
        } else {
          checkbox.checked = !checkbox.checked;
          Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: data.message });
        }
      })
      .catch(() => {
        checkbox.checked = !checkbox.checked;
        Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'เชื่อมต่อเซิร์ฟเวอร์ล้มเหลว' });
      });
    } else {
      checkbox.checked = !checkbox.checked;
    }
  });
}

// 5. Move Step Order (เลื่อนขึ้น / ลง)
function moveStepOrder(stepId, direction) {
  fetch(`/admin/workflow/steps/${stepId}/move/${direction}`, {
    method: 'POST',
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      location.reload();
    } else {
      Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: data.message });
    }
  })
  .catch(() => {
    Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'ไม่สามารถปรับลำดับได้' });
  });
}

// 6. Delete Step (ลบขั้นตอนถาวร)
function deleteStep(stepId, stepName) {
  Swal.fire({
    title: 'ยืนยันลบขั้นตอนการอนุมัติ?',
    html: `คุณกำลังจะลบขั้นตอน <strong>"${stepName}"</strong> ออกจากระบบอย่างถาวร!<br><small class="text-danger">* สิทธิ์ผู้อนุมัติที่ผูกกับขั้นตอนนี้จะถูกลบไปด้วย</small>`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ea5455',
    cancelButtonColor: '#82868b',
    confirmButtonText: 'ยืนยันลบขั้นตอน',
    cancelButtonText: 'ยกเลิก'
  }).then((result) => {
    if (result.isConfirmed) {
      fetch(`/admin/workflow/steps/${stepId}`, {
        method: 'DELETE',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: 'ลบขั้นตอนสำเร็จ',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
          }).then(() => location.reload());
        } else {
          Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: data.message });
        }
      })
      .catch(() => {
        Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'เชื่อมต่อเซิร์ฟเวอร์ล้มเหลว' });
      });
    }
  });
}

// 7. Open Assign Approver Modal
function openAssignApproverModal(stepId, stepName, requiredRole) {
  $('#assign_step_id').val(stepId);
  $('#assign_step_title_display').text(stepName);
  $('#assign_position_title').val(requiredRole || '');
  $('#assign_emp_id').val('').trigger('change');

  const modal = new bootstrap.Modal(document.getElementById('assignApproverModal'));
  modal.show();
}

// 8. Submit Assign Approver
function submitAssignApprover() {
  const stepId = $('#assign_step_id').val();
  const form = document.getElementById('assignApproverForm');
  const formData = new FormData(form);

  Swal.fire({
    title: 'กำลังบันทึกสิทธิ์ผู้อนุมัติ...',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  });

  fetch(`/admin/workflow/steps/${stepId}/assign-approver`, {
    method: 'POST',
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      Swal.fire({
        icon: 'success',
        title: 'สำเร็จ!',
        text: data.message,
        timer: 1500,
        showConfirmButton: false
      }).then(() => location.reload());
    } else {
      Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: data.message });
    }
  })
  .catch(err => {
    console.error(err);
    Swal.fire({ icon: 'error', title: 'ผิดพลาด', text: 'บันทึกสิทธิ์ผู้อนุมัติล้มเหลว' });
  });
}
</script>
@endsection
