@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'กำหนดสิทธิ์ผู้อนุมัติ (Approver Management & Approval Authority) - QMES')

@section('vendor-style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.min.css" />
<!-- Select2 CSS for searchable dropdown -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
@endsection

@section('page-style')
<style>
  .summary-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .summary-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.35rem 1.25rem rgba(115, 103, 240, 0.12) !important;
  }
  .approver-table {
    width: 100% !important;
  }
  .approver-table th {
    font-size: 0.74rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background-color: #1e293b !important;
    color: #f8fafc !important;
    border: none !important;
    padding: 0.75rem 0.65rem !important;
    vertical-align: middle;
    white-space: nowrap;
  }
  .approver-table td {
    vertical-align: middle;
    font-size: 0.82rem;
    padding: 0.65rem 0.65rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .approver-table tbody tr:hover {
    background-color: #f8fafc;
  }
  .badge-step {
    padding: 0.35rem 0.65rem;
    font-weight: 600;
    font-size: 0.74rem;
  }
  .shadow-2xs {
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
  }
  .cursor-pointer {
    cursor: pointer;
  }

  /* ป้องกันรูปพนักงานทับซ้อนกับชื่อ-นามสกุล */
  .approver-avatar-wrap {
    width: 38px !important;
    min-width: 38px !important;
    max-width: 38px !important;
    height: 38px !important;
    margin-right: 12px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    position: relative !important;
  }
  .approver-avatar-wrap img {
    width: 38px !important;
    min-width: 38px !important;
    max-width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    object-fit: cover !important;
    display: block !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
  }

  /* Select2 Searchable Dropdown Styling */
  .select2-container--bootstrap-5 .select2-selection {
    min-height: 42px;
    padding: 0.35rem 3rem 0.35rem 0.75rem !important;
    font-size: 0.875rem;
    border-radius: 6px;
    border-color: #dbdade;
    display: flex;
    align-items: center;
  }
  .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    padding-left: 0 !important;
    padding-right: 0 !important;
    line-height: 1.5;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    width: 100%;
  }
  .select2-container--bootstrap-5 .select2-selection--single .select2-selection__clear {
    right: 2.2rem !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    font-size: 1.15rem !important;
    color: #a1acb8 !important;
  }
  .select2-container--bootstrap-5 .select2-selection--single .select2-selection__clear:hover {
    color: #ea5455 !important;
  }
  .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
    right: 0.75rem !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
  }
  .select2-container--bootstrap-5.select2-container--focus .select2-selection,
  .select2-container--bootstrap-5.select2-container--open .select2-selection {
    border-color: #7367f0 !important;
    box-shadow: 0 0 0 0.2rem rgba(115, 103, 240, 0.2) !important;
  }
  .select2-dropdown {
    border-radius: 8px !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
    border: 1px solid #e2e8f0 !important;
    z-index: 99999 !important;
  }
  .select2-container {
    z-index: 1060;
  }
  .select2-container--open {
    z-index: 99999 !important;
  }
  .select2-results__option {
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
    border-bottom: 1px dashed #f1f5f9;
  }
  .select2-results__option:last-child {
    border-bottom: none;
  }
  .select2-results__option--highlighted {
    background-color: #7367f0 !important;
    color: #ffffff !important;
  }
  .select2-container--bootstrap-5 .select2-dropdown .select2-search .select2-search__field {
    border-radius: 6px !important;
    font-size: 0.85rem !important;
    padding: 0.45rem 0.75rem !important;
  }
</style>
@endsection

@section('content')
<!-- Header Card matching Calibration Archive design -->
<div class="header-card mb-4" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.1rem 1.4rem; box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title" style="font-size: 1.15rem; font-weight: 700; color: #2f2b3d; letter-spacing: -0.2px;">
        <span class="avatar avatar-sm bg-warning rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="ti tabler-shield-check fs-5"></i>
        </span>
        <span>กำหนดสิทธิ์ผู้อนุมัติ (Approver Management &amp; Approval Authority)</span>
      </h4>
      <div class="page-sub-title text-muted" style="font-size: 0.78rem; color: #82868b; margin-left: 2.35rem;">
        บริหารจัดการสายการอนุมัติ DAR รายบุคคล แยกชัดเจนจากสิทธิ์ระบบ พร้อมระบุขอบเขตแผนกและประเภทเอกสาร
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span class="header-badge" style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a; font-size: 0.8rem; font-weight: 500; padding: 0.45rem 1rem; border-radius: 20px; display: inline-flex; align-items: center; gap: 0.35rem;">
        <i class="ti tabler-award fs-6"></i>
        <span>สายการอนุมัติ 4 ขั้นตอน (Step 1-4)</span>
      </span>
      <button type="button" class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-xs" onclick="window.print()">
        <i class="ti tabler-printer me-1"></i>พิมพ์รายงาน
      </button>
      <a href="{{ route('admin-users') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center shadow-xs">
        <i class="ti tabler-users me-1"></i>จัดการผู้ใช้ทั่วไป (Users)
      </a>
      <button type="button" class="btn btn-primary btn-sm d-flex align-items-center shadow-sm fw-medium"
              style="background-color: #7367f0; border-color: #7367f0;"
              onclick="openCreateApproverModal()">
        <i class="ti tabler-user-plus me-1"></i>กำหนดผู้อนุมัติใหม่
      </button>
    </div>
  </div>
</div>

<!-- Alert: สรุปหลักการแบ่งสิทธิ์ระบบ vs สิทธิ์ผู้อนุมัติ -->
<div class="alert alert-primary bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 p-3 mb-4 d-flex align-items-start gap-3 shadow-2xs">
  <div class="badge bg-primary rounded-circle p-2 flex-shrink-0 mt-0.5">
    <i class="ti tabler-info-circle fs-5 text-white"></i>
  </div>
  <div class="small flex-grow-1">
    <div class="fw-bold text-dark mb-1" style="font-size: 0.92rem;">
      หลักการจัดการสิทธิ์: แยกสิทธิ์การเข้าใช้งานระบบ (System Role) ออกจากสิทธิ์สายการอนุมัติ (Approval Authority)
    </div>
    <div class="text-secondary d-flex flex-wrap gap-4 mt-1">
      <div>
        <strong class="text-dark"><i class="ti tabler-shield me-1 text-primary"></i>สิทธิ์ระบบ (System Roles):</strong> 
        Admin (ผู้ดูแลระบบ), Editor (ผู้จัดทำ/แก้ไขคำขอ), Viewer (ผู้เข้าชม/อ่านเอกสาร)
      </div>
      <div>
        <strong class="text-dark"><i class="ti tabler-certificate me-1 text-warning"></i>สิทธิ์การอนุมัติ (Approval Authority):</strong> 
        Step 1 เจ้าหน้าที่ DI &bull; Step 2 ผู้จัดการ/QMR &bull; Step 3 CEO/ผู้บริหาร &bull; DCC ผู้ควบคุมระบบ
      </div>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible d-flex align-items-center mb-4 shadow-xs" role="alert">
    <i class="ti tabler-check fs-4 me-2"></i>
    <div class="fw-medium">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- 4 Top Summary Cards -->
<div class="row g-4 mb-4">
  <!-- Card 1: Total Approvers -->
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 summary-card bg-white">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-warning">
              <i class="ti tabler-users fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-success rounded-pill fw-semibold">เปิดใช้ {{ $activeCount }} รายการ</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">{{ $totalApprovers }} <small class="fs-6 text-muted fw-normal">คน</small></h3>
        <p class="text-muted mb-0 small fw-medium">ผู้อนุมัติทั้งหมดในระบบ (Total Approvers)</p>
      </div>
    </div>
  </div>

  <!-- Card 2: Step 1 DI Reviewers -->
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 summary-card bg-white">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-warning">
              <i class="ti tabler-clipboard-check fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-warning rounded-pill fw-semibold">Step 1</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading text-warning">{{ $step1Count }} <small class="fs-6 text-muted fw-normal">คน</small></h3>
        <p class="text-muted mb-0 small fw-medium">ผู้ทบทวนคำขอ DI (DI Reviewer)</p>
      </div>
    </div>
  </div>

  <!-- Card 3: Step 2 QMR / Dept Managers -->
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 summary-card bg-white">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-info">
              <i class="ti tabler-shield-check fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-info rounded-pill fw-semibold">Step 2</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading text-info">{{ $step2Count }} <small class="fs-6 text-muted fw-normal">คน</small></h3>
        <p class="text-muted mb-0 small fw-medium">ผู้อนุมัติฝ่าย / QMR (Dept Head / QMR)</p>
      </div>
    </div>
  </div>

  <!-- Card 4: Step 3 CEO / Executives -->
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 summary-card bg-white">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-primary">
              <i class="ti tabler-award fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-primary rounded-pill fw-semibold">Step 3 CEO</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading text-primary">{{ $step3Count }} <small class="fs-6 text-muted fw-normal">คน</small></h3>
        <p class="text-muted mb-0 small fw-medium">ผู้บริหารสูงสุด / CEO ลงนามประกาศใช้</p>
      </div>
    </div>
  </div>
</div>

<!-- Main Approvers Card -->
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom py-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div class="d-flex align-items-center gap-2">
        <i class="ti tabler-list-check fs-4 text-primary"></i>
        <h5 class="card-title mb-0 fw-bold">รายชื่อผู้มีสิทธิ์อนุมัติและขอบเขตความรับผิดชอบ</h5>
        <span class="badge bg-label-primary rounded-pill">{{ $approvers->count() }} รายการ</span>
      </div>

      <!-- Filters Toolbar -->
      <form method="GET" action="{{ route('admin-approvers') }}" class="d-flex align-items-center gap-2 flex-wrap" id="filterForm">
        <!-- Search -->
        <div class="input-group input-group-sm" style="width: 240px;">
          <span class="input-group-text bg-white border-end-0"><i class="ti tabler-search text-muted"></i></span>
          <input type="text" name="q" value="{{ $search }}" class="form-control border-start-0" placeholder="ค้นหาชื่อ, รหัส, แผนก..." />
        </div>

        <!-- Filter Step -->
        <select name="step" class="form-select form-select-sm" style="width: 175px;" onchange="document.getElementById('filterForm').submit()">
          <option value="all" {{ $filterStep === 'all' ? 'selected' : '' }}>ทุกขั้นตอนการอนุมัติ</option>
          <option value="step1_di" {{ $filterStep === 'step1_di' ? 'selected' : '' }}>Step 1: เจ้าหน้าที่ DI</option>
          <option value="step2_qmr" {{ $filterStep === 'step2_qmr' ? 'selected' : '' }}>Step 2: ผู้จัดการ / QMR</option>
          <option value="step3_ceo" {{ $filterStep === 'step3_ceo' ? 'selected' : '' }}>Step 3: CEO / ผู้บริหาร</option>
          <option value="dcc" {{ $filterStep === 'dcc' ? 'selected' : '' }}>DCC Controller</option>
        </select>

        <!-- Filter Dept -->
        <select name="dept" class="form-select form-select-sm" style="width: 155px;" onchange="document.getElementById('filterForm').submit()">
          <option value="all" {{ $filterDept === 'all' ? 'selected' : '' }}>ทุกขอบเขตแผนก</option>
          @foreach($departments as $dept)
            <option value="{{ $dept->code }}" {{ $filterDept === $dept->code ? 'selected' : '' }}>{{ $dept->code }} - {{ $dept->name }}</option>
          @endforeach
        </select>

        <!-- Filter Status -->
        <select name="status" class="form-select form-select-sm" style="width: 130px;" onchange="document.getElementById('filterForm').submit()">
          <option value="all" {{ $filterStatus === 'all' ? 'selected' : '' }}>ทุกสถานะ</option>
          <option value="active" {{ $filterStatus === 'active' ? 'selected' : '' }}>เปิดใช้งาน</option>
          <option value="inactive" {{ $filterStatus === 'inactive' ? 'selected' : '' }}>ระงับชั่วคราว</option>
        </select>

        @if(!empty($search) || $filterStep !== 'all' || $filterDept !== 'all' || $filterStatus !== 'all')
          <a href="{{ route('admin-approvers') }}" class="btn btn-sm btn-outline-secondary" title="ล้างตัวกรอง">
            <i class="ti tabler-refresh"></i>
          </a>
        @endif
      </form>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover approver-table no-datatable mb-0 align-middle w-100">
      <thead>
        <tr>
          <th style="width: 23%;">พนักงาน / ผู้มีสิทธิ์อนุมัติ</th>
          <th class="text-center" style="width: 8%;">สิทธิ์ระบบ</th>
          <th style="width: 20%;">ขั้นตอนการอนุมัติ (STEP)</th>
          <th style="width: 13%;">ขอบเขตแผนก</th>
          <th style="width: 14%;">ขอบเขตประเภทเอกสาร</th>
          <th class="text-center" style="width: 7%;">สิทธิ์</th>
          <th class="text-center" style="width: 8%;">สถานะ</th>
          <th class="text-center no-print" style="width: 7%;">จัดการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($approvers as $item)
          @php
            $user = $item->user;
            $stepCfg = $item->step_config;
            $userRole = $userRolesMap[$item->emp_id] ?? null;
            $sysRoleSlug = $userRole ? $userRole->role_code : ($user ? ($user->role ?? 'viewer') : 'viewer');
            $sysRoleName = match($sysRoleSlug) {
              'admin' => 'Admin',
              'editor' => 'Editor',
              'viewer' => 'Viewer',
              'dcc' => 'DCC',
              'auditor' => 'Auditor',
              default => ucfirst($sysRoleSlug)
            };
            $sysRoleColor = match($sysRoleSlug) {
              'admin' => 'danger',
              'editor' => 'info',
              'viewer' => 'success',
              default => 'secondary'
            };
            $avatarUrl = $user ? $user->profile_photo_url : asset('assets/img/avatars/1.png');
          @endphp
          <tr>
            <!-- Col 1: พนักงาน / ผู้มีสิทธิ์อนุมัติ -->
            <td>
              <div class="d-flex align-items-center">
                <div class="approver-avatar-wrap">
                  <img src="{{ $avatarUrl }}" alt="{{ $item->emp_name }}" onerror="this.src='{{ asset('assets/img/avatars/1.png') }}'" />
                </div>
                <div class="d-flex flex-column justify-content-center min-w-0" style="flex: 1 1 auto;">
                  <div class="fw-bold text-dark text-truncate" style="font-size: 0.88rem; line-height: 1.35;" title="{{ $item->emp_name }}">
                    {{ $item->emp_name }}
                  </div>
                  <div class="small text-muted d-flex align-items-center gap-1.5 mt-0.5">
                    <span class="badge bg-label-secondary font-monospace px-1.5 py-0" style="font-size: 0.7rem;">{{ $item->emp_code ?? '-' }}</span>
                    <span class="text-muted opacity-50">&bull;</span>
                    <span class="text-truncate text-secondary" style="max-width: 140px;" title="{{ $item->position_title ?? 'Approver' }}">{{ $item->position_title ?? 'Approver' }}</span>
                  </div>
                </div>
              </div>
            </td>

            <!-- Col 2: สิทธิ์ระบบ (System Role) -->
            <td class="text-center">
              <span class="badge bg-label-{{ $sysRoleColor }} px-2 py-0.5 fw-semibold" style="font-size: 0.74rem;" title="สิทธิ์การใช้งานระบบหลัก">
                {{ $sysRoleName }}
              </span>
            </td>

            <!-- Col 3: ขั้นตอนการอนุมัติ (Approval Step) -->
            <td>
              <div class="d-flex align-items-center gap-1.5">
                <span class="badge {{ $stepCfg['badge_class'] }} badge-step d-inline-flex align-items-center gap-1 text-truncate" style="max-width: 100%;">
                  <i class="{{ $stepCfg['icon'] }} fs-6"></i>
                  <span class="text-truncate">{{ $stepCfg['name'] }}</span>
                </span>
              </div>
              @if(!empty($item->notes))
                <small class="text-muted d-block mt-0.5 text-truncate" style="font-size: 0.7rem; max-width: 200px;" title="{{ $item->notes }}">
                  {{ $item->notes }}
                </small>
              @endif
            </td>

            <!-- Col 4: ขอบเขตแผนก (Dept Scope) -->
            <td>
              @php
                $depts = (array)($item->department_scope ?? ['ALL']);
              @endphp
              @if(in_array('ALL', $depts))
                <span class="badge bg-label-success px-2 py-0.5 fw-medium" style="font-size: 0.72rem;">
                  <i class="ti tabler-world me-0.5"></i>ทุกแผนก (All)
                </span>
              @else
                <div class="d-flex flex-wrap gap-1">
                  @foreach(array_slice($depts, 0, 3) as $dCode)
                    <span class="badge bg-label-secondary font-monospace px-1.5 py-0.5" style="font-size: 0.68rem;">{{ $dCode }}</span>
                  @endforeach
                  @if(count($depts) > 3)
                    <span class="badge bg-label-dark px-1.5 py-0.5" style="font-size: 0.68rem;">+{{ count($depts) - 3 }}</span>
                  @endif
                </div>
              @endif
            </td>

            <!-- Col 5: ขอบเขตประเภทเอกสาร (Doc Types) -->
            <td>
              @php
                $docTypesList = (array)($item->document_type_scope ?? ['ALL']);
              @endphp
              @if(in_array('ALL', $docTypesList))
                <span class="badge bg-label-primary px-2 py-0.5 fw-medium" style="font-size: 0.72rem;">
                  <i class="ti tabler-files me-0.5"></i>ทุกประเภทเอกสาร
                </span>
              @else
                <div class="d-flex flex-wrap gap-1">
                  @foreach($docTypesList as $dt)
                    <span class="badge bg-label-info px-1.5 py-0.5" style="font-size: 0.68rem;">{{ $dt }}</span>
                  @endforeach
                </div>
              @endif
            </td>

            <!-- Col 6: สิทธิ์ดำเนินการ (Permissions) -->
            <td class="text-center">
              <div class="d-inline-flex align-items-center gap-1 text-secondary">
                <span class="{{ $item->can_approve ? 'text-success fw-bold' : 'text-muted opacity-25' }}" title="สิทธิ์การอนุมัติ (Approve)">
                  <i class="ti tabler-circle-check fs-6"></i>
                </span>
                <span class="{{ $item->can_return ? 'text-warning fw-bold' : 'text-muted opacity-25' }}" title="สิทธิ์ส่งกลับแก้ไข (Return)">
                  <i class="ti tabler-arrow-back-up fs-6"></i>
                </span>
                <span class="{{ $item->can_reject ? 'text-danger fw-bold' : 'text-muted opacity-25' }}" title="สิทธิ์ปฏิเสธ/ไม่อนุมัติ (Reject)">
                  <i class="ti tabler-circle-x fs-6"></i>
                </span>
              </div>
            </td>

            <!-- Col 7: สถานะ (Status) -->
            <td class="text-center">
              @if($item->status === 'active')
                <span class="badge bg-label-success rounded-pill px-2 py-0.5 fw-semibold cursor-pointer"
                      onclick="toggleApproverStatus({{ $item->id }})" title="คลิกเพื่อระงับสิทธิ์ชั่วคราว" style="font-size: 0.72rem;">
                  <i class="ti tabler-circle-check me-0.5"></i>เปิดใช้งาน
                </span>
              @else
                <span class="badge bg-label-secondary rounded-pill px-2 py-0.5 fw-semibold cursor-pointer"
                      onclick="toggleApproverStatus({{ $item->id }})" title="คลิกเพื่อเปิดใช้งานสิทธิ์" style="font-size: 0.72rem;">
                  <i class="ti tabler-ban me-0.5"></i>ระงับชั่วคราว
                </span>
              @endif
            </td>

            <!-- Col 8: Actions -->
            <td class="text-center no-print">
              <div class="d-inline-flex align-items-center">
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill"
                        onclick="openEditApproverModal({{ json_encode($item) }})"
                        title="แก้ไขสิทธิ์ผู้อนุมัติ" style="width: 28px; height: 28px;">
                  <i class="ti tabler-edit fs-5 text-primary"></i>
                </button>
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill"
                        onclick="confirmDeleteApprover({{ $item->id }}, '{{ $item->emp_name }}', '{{ $item->step_name }}')"
                        title="ยกเลิกสิทธิ์ผู้อนุมัตินี้" style="width: 28px; height: 28px;">
                  <i class="ti tabler-trash fs-5 text-danger"></i>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              <div class="avatar avatar-lg bg-label-secondary mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center">
                <i class="ti tabler-user-off fs-1"></i>
              </div>
              <h6 class="fw-bold mb-1">ไม่พบข้อมูลผู้อนุมัติตามเงื่อนไขที่ค้นหา</h6>
              <p class="small text-muted mb-3">กรุณาลองเปลี่ยนคำค้นหาหรือตัวกรอง หรือคลิกปุ่มด้านล่างเพื่อเพิ่มผู้อนุมัติใหม่</p>
              <button type="button" class="btn btn-sm btn-primary" onclick="openCreateApproverModal()">
                <i class="ti tabler-user-plus me-1"></i>กำหนดผู้อนุมัติคนแรก
              </button>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: เพิ่ม/แก้ไขสิทธิ์ผู้อนุมัติ (ADD / EDIT APPROVER MODAL) -->
<!-- ======================================================== -->
<div class="modal fade" id="modalApprover" tabindex="-1" aria-labelledby="modalApproverLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Modal Header -->
      <div class="modal-header bg-dark text-white p-3" style="border-bottom: 3px solid #ff9f43;">
        <div class="d-flex align-items-center gap-2.5">
          <div class="avatar avatar-sm bg-warning text-dark rounded d-flex align-items-center justify-content-center">
            <i class="ti tabler-shield-check fs-4"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-white mb-0" id="modalApproverLabel">กำหนดสิทธิ์ผู้อนุมัติ (Approval Authority)</h5>
            <small class="text-white-50" style="font-size: 0.75rem;">ระบุขั้นตอนสายการอนุมัติและขอบเขตแผนก/ประเภทเอกสารที่สามารถพิจารณาได้</small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body Form -->
      <form id="formApprover" method="POST" action="{{ route('admin-approvers-store') }}">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST" />
        <input type="hidden" name="id" id="approverId" value="" />

        <div class="modal-body p-4 bg-light">
          
          <!-- Section 1: ข้อมูลพนักงานและขั้นตอนการอนุมัติ -->
          <div class="card border rounded-3 p-3 mb-3 bg-white shadow-2xs">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-1.5 border-bottom pb-2">
              <i class="ti tabler-user-check text-primary"></i>1. ข้อมูลผู้ได้รับสิทธิ์ &amp; ระดับขั้นตอนการอนุมัติ
            </h6>
            
            <div class="row g-3">
              <!-- เลือกพนักงาน (Searchable Select2) - เต็มแถวเพื่อแสดงข้อมูลครบถ้วน -->
              <div class="col-12" id="empSelectContainer">
                <label class="form-label fw-bold small text-dark d-flex align-items-center justify-content-between mb-1">
                  <span class="d-flex align-items-center gap-1"><i class="ti tabler-user text-primary"></i>เลือกพนักงาน <span class="text-danger">*</span></span>
                  <span class="text-muted fw-normal" style="font-size: 0.72rem;"><i class="ti tabler-search me-1"></i>พิมพ์รหัสพนักงาน หรือชื่อ-นามสกุล เพื่อค้นหา</span>
                </label>
                <select name="emp_id" id="modalEmpId" class="form-select select2-emp" style="width: 100%;">
                  <option value=""></option>
                  @foreach($employees as $emp)
                    @php
                      $empDept = $deptMap[$emp->dept_id] ?? '';
                      $deptCode = $deptCodeMap[$emp->dept_id] ?? '';
                      $uRole = $userRolesMap[$emp->id] ?? null;
                      $sysRoleSlug = $uRole ? $uRole->role_code : ($emp->role ?? 'viewer');
                      $sysRoleName = match($sysRoleSlug) {
                        'admin' => 'Admin',
                        'editor' => 'Editor',
                        'viewer' => 'Viewer',
                        'dcc' => 'DCC',
                        'auditor' => 'Auditor',
                        default => ucfirst($sysRoleSlug)
                      };
                      $sysRoleColor = match($sysRoleSlug) {
                        'admin' => 'danger',
                        'editor' => 'info',
                        'viewer' => 'success',
                        default => 'secondary'
                      };
                      
                      // ดึงตำแหน่งจริงที่มีอยู่เดิม หรือตำแหน่งผู้จัดการแผนก
                      $existingAuthorities = $existingApproversMap[$emp->id] ?? null;
                      if ($existingAuthorities && $existingAuthorities->isNotEmpty()) {
                        $empPosition = $existingAuthorities->first()->position_title;
                        $existingStepNames = $existingAuthorities->pluck('step_name')->implode(', ');
                      } elseif (isset($deptManagers[$emp->id])) {
                        $empPosition = 'ผู้จัดการแผนก ' . $deptManagers[$emp->id];
                        $existingStepNames = '';
                      } elseif ($emp->role === 'admin') {
                        $empPosition = 'เจ้าหน้าที่ดูแลระบบ (System Administrator)';
                        $existingStepNames = '';
                      } else {
                        $empPosition = $empDept ? 'เจ้าหน้าที่ฝ่าย ' . $empDept : 'ผู้ปฏิบัติงาน';
                        $existingStepNames = '';
                      }
                      $avatarUrl = $emp->profile_photo_url;
                    @endphp
                    <option value="{{ $emp->id }}"
                            data-code="{{ $emp->emp_code }}"
                            data-name="{{ $emp->name }}"
                            data-email="{{ $emp->email }}"
                            data-dept="{{ $empDept }}"
                            data-dept-code="{{ $deptCode }}"
                            data-role="{{ $sysRoleSlug }}"
                            data-role-name="{{ $sysRoleName }}"
                            data-role-color="{{ $sysRoleColor }}"
                            data-avatar="{{ $avatarUrl }}"
                            data-position="{{ $empPosition }}"
                            data-existing-step="{{ $existingStepNames }}">
                      [{{ $emp->emp_code }}] {{ $emp->name }}{{ $empDept ? ' — แผนก ' . $empDept : '' }}
                    </option>
                  @endforeach
                </select>

                <!-- กล่องแสดงรายละเอียดพนักงานที่เลือกแบบครบถ้วน (Selected Employee Info Card) -->
                <div id="selectedEmpCard" class="card border border-primary-subtle bg-light rounded-3 p-3 mt-2 d-none shadow-2xs">
                  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                      <div class="approver-avatar-wrap" style="width: 44px; height: 44px;">
                        <img id="selectedEmpAvatar" src="{{ asset('assets/img/avatars/1.png') }}" alt="avatar" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover;" onerror="this.src='{{ asset('assets/img/avatars/1.png') }}'" />
                      </div>
                      <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                          <h6 class="mb-0 fw-bold text-dark fs-6" id="selectedEmpName">-</h6>
                          <span class="badge bg-label-dark font-monospace" id="selectedEmpCode">-</span>
                          <span class="badge bg-label-success" id="selectedEmpSysRole">Viewer</span>
                          <span class="badge bg-label-warning d-none" id="selectedEmpExistingStep"></span>
                        </div>
                        <div class="small text-muted mt-1 d-flex align-items-center gap-3 flex-wrap" style="font-size: 0.78rem;">
                          <span><i class="ti tabler-building text-primary me-1"></i>แผนก: <strong class="text-dark" id="selectedEmpDept">-</strong></span>
                          <span><i class="ti tabler-mail text-info me-1"></i>อีเมล: <span class="text-secondary" id="selectedEmpEmail">-</span></span>
                          <span><i class="ti tabler-id-badge text-warning me-1"></i>ตำแหน่งเดิม: <span class="text-dark fw-medium" id="selectedEmpPos">-</span></span>
                        </div>
                      </div>
                    </div>
                    <div id="quickDeptScopeBtnWrap" class="d-none">
                      <button type="button" class="btn btn-xs btn-outline-primary" id="btnQuickSelectDept" title="คลิกเพื่อเลือกขอบเขตแผนกให้ตรงกับแผนกของพนักงานคนนี้ทันที">
                        <i class="ti tabler-check me-1"></i>เลือกแผนกนี้ในขอบเขตทันที
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- แสดงพนักงานแบบ Read-only เมื่อแก้ไข -->
              <div class="col-12 d-none" id="empStaticContainer">
                <label class="form-label fw-bold small text-dark"><i class="ti tabler-user text-primary me-1"></i>พนักงานที่ได้รับสิทธิ์</label>
                <div class="form-control form-control-sm bg-light fw-bold text-dark d-flex align-items-center gap-2 p-2" id="modalEmpStaticName">-</div>
              </div>

              <!-- ขั้นตอนการอนุมัติ (Approval Step) -->
              <div class="col-md-5">
                <label class="form-label fw-bold small text-dark">ระดับขั้นตอนการอนุมัติ <span class="text-danger">*</span></label>
                <select name="approval_step" id="modalApprovalStep" class="form-select form-select-sm" required>
                  <option value="step1_di">Step 1: เจ้าหน้าที่ DI / ผู้ทบทวน (DI Reviewer)</option>
                  <option value="step2_qmr">Step 2: ผู้จัดการแผนก / QMR (Dept Head / QMR)</option>
                  <option value="step3_ceo">Step 3: ผู้บริหารสูงสุด / CEO (CEO Final Sign-off)</option>
                  <option value="dcc">DCC Controller (ผู้ควบคุมระบบเอกสาร)</option>
                </select>
                <div class="form-text small" style="font-size: 0.72rem;">ขั้นตอนที่บุคคลนี้มีอำนาจลงนาม/พิจารณา</div>
              </div>

              <!-- ตำแหน่งในการอนุมัติ -->
              <div class="col-md-4">
                <label class="form-label fw-bold small text-dark">ตำแหน่ง/บทบาทในการอนุมัติ</label>
                <input type="text" name="position_title" id="modalPositionTitle" class="form-control form-control-sm" placeholder="เช่น ตัวแทนฝ่ายบริหาร (QMR), ผจก.ฝ่าย QA" />
                <div class="form-text small text-muted" style="font-size: 0.72rem;"><i class="ti tabler-sparkles text-warning me-1"></i>ดึงจากข้อมูลตำแหน่งพนักงานอัตโนมัติ</div>
              </div>

              <!-- สถานะ -->
              <div class="col-md-3">
                <label class="form-label fw-bold small text-dark">สถานะการใช้งาน</label>
                <select name="status" id="modalStatus" class="form-select form-select-sm">
                  <option value="active">เปิดใช้งาน (Active)</option>
                  <option value="inactive">ระงับชั่วคราว (Inactive)</option>
                </select>
                <div class="form-text small" style="font-size: 0.72rem;">เปิด/ปิดสิทธิ์อนุมัติ</div>
              </div>
            </div>
          </div>

          <!-- Section 2: ขอบเขตแผนกที่สามารถอนุมัติได้ -->
          <div class="card border rounded-3 p-3 mb-3 bg-white shadow-2xs">
            <h6 class="fw-bold text-dark mb-2 d-flex align-items-center justify-content-between border-bottom pb-2">
              <span class="d-flex align-items-center gap-1.5">
                <i class="ti tabler-building text-warning"></i>2. ขอบเขตแผนก/หน่วยงานที่รับผิดชอบ (Department Scope)
              </span>
              <small class="text-muted fw-normal" style="font-size: 0.72rem;">ระบุว่าอนุมัติเอกสารของแผนกใดได้บ้าง</small>
            </h6>

            <div class="mb-2">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="scope_type_dept" id="scopeDeptAll" value="all" checked onchange="toggleDeptCustom(false)">
                <label class="form-check-label small fw-bold text-dark" for="scopeDeptAll">
                  <i class="ti tabler-world me-1 text-success"></i>อนุมัติได้ทุกแผนกในบริษัทฯ (Global Authority)
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="scope_type_dept" id="scopeDeptCustom" value="custom" onchange="toggleDeptCustom(true)">
                <label class="form-check-label small fw-bold text-dark" for="scopeDeptCustom">
                  <i class="ti tabler-filter me-1 text-primary"></i>เฉพาะแผนกที่กำหนด (Department Specific)
                </label>
              </div>
            </div>

            <div id="deptCheckboxesContainer" class="p-2 border rounded bg-light mt-2 d-none" style="max-height: 140px; overflow-y: auto;">
              <div class="row g-2">
                @foreach($departments as $dept)
                  <div class="col-4 col-sm-3 col-md-2">
                    <div class="form-check">
                      <input class="form-check-input dept-chk" type="checkbox" name="department_scope[]" value="{{ $dept->code }}" id="chkDept_{{ $dept->code }}">
                      <label class="form-check-label font-monospace small" for="chkDept_{{ $dept->code }}" title="{{ $dept->name }}">
                        {{ $dept->code }}
                      </label>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>

          <!-- Section 3: ขอบเขตประเภทเอกสาร -->
          <div class="card border rounded-3 p-3 mb-3 bg-white shadow-2xs">
            <h6 class="fw-bold text-dark mb-2 d-flex align-items-center justify-content-between border-bottom pb-2">
              <span class="d-flex align-items-center gap-1.5">
                <i class="ti tabler-files text-info"></i>3. ขอบเขตประเภทเอกสาร (Document Type Scope)
              </span>
              <small class="text-muted fw-normal" style="font-size: 0.72rem;">จำกัดเฉพาะประเภทเอกสารที่พิจารณาได้</small>
            </h6>

            <div class="mb-2">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="scope_type_doc" id="scopeDocAll" value="all" checked onchange="toggleDocCustom(false)">
                <label class="form-check-label small fw-bold text-dark" for="scopeDocAll">
                  <i class="ti tabler-check me-1 text-success"></i>ทุกประเภทเอกสาร (All Types)
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="scope_type_doc" id="scopeDocCustom" value="custom" onchange="toggleDocCustom(true)">
                <label class="form-check-label small fw-bold text-dark" for="scopeDocCustom">
                  <i class="ti tabler-list me-1 text-info"></i>เฉพาะประเภทที่กำหนด
                </label>
              </div>
            </div>

            <div id="docCheckboxesContainer" class="p-2 border rounded bg-light mt-2 d-none">
              <div class="row g-2">
                @foreach($docTypes as $key => $title)
                  <div class="col-sm-6">
                    <div class="form-check">
                      <input class="form-check-input doc-chk" type="checkbox" name="document_type_scope[]" value="{{ $key }}" id="chkDoc_{{ md5($key) }}">
                      <label class="form-check-label small" for="chkDoc_{{ md5($key) }}">
                        {{ $title }}
                      </label>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>

          <!-- Section 4: สิทธิ์การดำเนินการ & บันทึกเพิ่มเติม -->
          <div class="card border rounded-3 p-3 bg-white shadow-2xs">
            <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-1.5 border-bottom pb-2">
              <i class="ti tabler-adjustments text-secondary"></i>4. สิทธิ์การดำเนินการ &amp; บันทึกเพิ่มเติม
            </h6>

            <div class="d-flex align-items-center gap-4 mb-3 flex-wrap">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="can_approve" id="canApprove" value="1" checked>
                <label class="form-check-label small text-success fw-bold" for="canApprove">
                  <i class="ti tabler-circle-check me-1"></i>อนุมัติ (Approve)
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="can_return" id="canReturn" value="1" checked>
                <label class="form-check-label small text-warning fw-bold" for="canReturn">
                  <i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข (Return/Revise)
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="can_reject" id="canReject" value="1" checked>
                <label class="form-check-label small text-danger fw-bold" for="canReject">
                  <i class="ti tabler-circle-x me-1"></i>ไม่อนุมัติ / ปฏิเสธ (Reject)
                </label>
              </div>
            </div>

            <div>
              <label class="form-label small fw-bold text-dark">บันทึกเพิ่มเติม / เงื่อนไขอำนาจอนุมัติ (Notes)</label>
              <textarea name="notes" id="modalNotes" rows="2" class="form-control form-control-sm" placeholder="เช่น ผู้อนุมัติหลักของสายงานเทคนิค, ได้รับมอบอำนาจตามคำสั่ง บก. 01/2026"></textarea>
            </div>
          </div>

        </div>

        <!-- Modal Footer -->
        <div class="modal-footer bg-white border-top p-3 d-flex justify-content-between">
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
            <i class="ti tabler-x me-1"></i>ยกเลิก
          </button>
          <button type="submit" class="btn btn-sm btn-primary fw-medium" id="btnSubmitApprover" style="background-color: #7367f0; border-color: #7367f0;">
            <i class="ti tabler-device-floppy me-1"></i>บันทึกข้อมูลสิทธิ์ผู้อนุมัติ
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
  // ป้องกันปัญหา Bootstrap 5 Modal focus trap กับ Select2 search input
  if (typeof $.fn.modal !== 'undefined' && $.fn.modal.Constructor && $.fn.modal.Constructor.prototype) {
    $.fn.modal.Constructor.prototype._enforceFocus = function() {};
  }

  // Formatting for Select2 Search Results (Dropdown List)
  function formatEmpOption(state) {
    if (!state.id) return state.text;
    const opt = $(state.element);
    const code = opt.data('code') || '';
    const name = opt.data('name') || state.text;
    const dept = opt.data('dept') || '';
    const email = opt.data('email') || '';
    const roleName = opt.data('role-name') || '';
    const roleColor = opt.data('role-color') || 'secondary';
    const avatar = opt.data('avatar') || '{{ asset("assets/img/avatars/1.png") }}';

    return $(`
      <div class="d-flex align-items-center justify-content-between py-1">
        <div class="d-flex align-items-center gap-2 min-w-0">
          <img src="${avatar}" class="rounded-circle border flex-shrink-0" style="width: 32px; height: 32px; object-fit: cover;" onerror="this.src='{{ asset("assets/img/avatars/1.png") }}'">
          <div class="min-w-0">
            <div class="fw-bold text-dark text-truncate" style="font-size: 0.86rem;">
              <span class="badge bg-label-dark font-monospace me-1 px-1 py-0">${code}</span> ${name}
            </div>
            <div class="small text-muted d-flex align-items-center gap-2 flex-wrap" style="font-size: 0.73rem;">
              ${dept ? `<span><i class="ti tabler-building me-0.5"></i>${dept}</span>` : ''}
              ${email ? `<span><i class="ti tabler-mail me-0.5"></i>${email}</span>` : ''}
            </div>
          </div>
        </div>
        ${roleName ? `<span class="badge bg-label-${roleColor} text-uppercase flex-shrink-0 ms-2" style="font-size: 0.68rem;">${roleName}</span>` : ''}
      </div>
    `);
  }

  // Formatting for Selected Employee in Input Box
  function formatEmpSelection(state) {
    if (!state.id) return state.text;
    const opt = $(state.element);
    const code = opt.data('code') || '';
    const name = opt.data('name') || state.text;
    const dept = opt.data('dept') || '';

    return $(`
      <span class="d-inline-flex align-items-center gap-1.5 text-dark fw-semibold" style="font-size: 0.85rem;">
        <span class="badge bg-label-primary font-monospace px-1.5 py-0">${code}</span>
        <span class="text-truncate">${name}</span>
        ${dept ? `<span class="badge bg-label-secondary fw-normal ms-1 px-1.5 py-0 text-truncate" style="font-size: 0.72rem; max-width: 250px;">${dept}</span>` : ''}
      </span>
    `);
  }

  // กำหนดการทำงานของ Select2 ให้สามารถพิมพ์ค้นหาได้ทันที
  function initEmpSelect2() {
    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
      if ($('#modalEmpId').hasClass('select2-hidden-accessible')) {
        $('#modalEmpId').select2('destroy');
      }
      $('#modalEmpId').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#modalApprover'),
        placeholder: '-- ค้นหาและเลือกพนักงาน (พิมพ์รหัส หรือชื่อ) --',
        allowClear: true,
        width: '100%',
        templateResult: formatEmpOption,
        templateSelection: formatEmpSelection,
        escapeMarkup: function(m) { return m; },
        language: {
          noResults: function() {
            return "ไม่พบข้อมูลพนักงานที่ค้นหา";
          },
          searching: function() {
            return "กำลังค้นหา...";
          }
        }
      });
    }
  }

  $(document).ready(function() {
    initEmpSelect2();

    // เมื่อเลือกพนักงาน ดึงข้อมูลมาแสดงให้ครบถ้วนทันที
    $('#modalEmpId').on('change', function() {
      const selectedOption = $(this).find(':selected');
      const empId = $(this).val();

      if (empId) {
        const empCode = selectedOption.data('code') || '';
        const empName = selectedOption.data('name') || '';
        const empEmail = selectedOption.data('email') || '-';
        const empDept = selectedOption.data('dept') || 'ทั่วไป';
        const empDeptCode = selectedOption.data('dept-code') || '';
        const empRole = selectedOption.data('role') || 'viewer';
        const empRoleName = selectedOption.data('role-name') || 'Viewer';
        const empRoleColor = selectedOption.data('role-color') || 'success';
        const empAvatar = selectedOption.data('avatar') || '{{ asset("assets/img/avatars/1.png") }}';
        const empPos = selectedOption.data('position') || '';
        const existingStep = selectedOption.data('existing-step') || '';

        // แสดง Card ข้อมูลพนักงานครบถ้วน
        $('#selectedEmpName').text(empName);
        $('#selectedEmpCode').text(empCode);
        $('#selectedEmpEmail').text(empEmail);
        $('#selectedEmpDept').text(empDept + (empDeptCode ? ` [${empDeptCode}]` : ''));
        $('#selectedEmpPos').text(empPos || '-');
        $('#selectedEmpAvatar').attr('src', empAvatar);
        
        $('#selectedEmpSysRole')
          .removeClass('bg-label-danger bg-label-info bg-label-success bg-label-secondary bg-label-dark')
          .addClass(`bg-label-${empRoleColor}`)
          .text(empRoleName);

        if (existingStep) {
          $('#selectedEmpExistingStep').removeClass('d-none').text(`สิทธิ์เดิม: ${existingStep}`);
        } else {
          $('#selectedEmpExistingStep').addClass('d-none');
        }

        // ดึงตำแหน่งมาใส่ในช่องตำแหน่ง/บทบาทในการอนุมัติอัตโนมัติ
        const posInput = document.getElementById('modalPositionTitle');
        if (!posInput.value || posInput.dataset.autofilled === 'true') {
          posInput.value = empPos || '';
          posInput.dataset.autofilled = 'true';
        }

        // ปุ่มด่วนเลือกขอบเขตแผนกให้ตรงกับแผนกของพนักงาน
        if (empDeptCode) {
          $('#quickDeptScopeBtnWrap').removeClass('d-none');
          $('#btnQuickSelectDept').text(`เลือกแผนก ${empDeptCode} ในขอบเขตทันที`).off('click').on('click', function() {
            $('#scopeDeptCustom').prop('checked', true);
            toggleDeptCustom(true);
            $(`#chkDept_${empDeptCode}`).prop('checked', true);
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'กำหนดขอบเขตแผนกสำเร็จ',
                text: `เลือกแผนก '${empDeptCode}' (${empDept}) ให้โดยอัตโนมัติเรียบร้อยแล้ว`,
                timer: 1500,
                showConfirmButton: false
              });
            }
          });
        } else {
          $('#quickDeptScopeBtnWrap').addClass('d-none');
        }

        $('#selectedEmpCard').removeClass('d-none');
      } else {
        $('#selectedEmpCard').addClass('d-none');
        const posInput = document.getElementById('modalPositionTitle');
        if (posInput && posInput.dataset.autofilled === 'true') {
          posInput.value = '';
          posInput.dataset.autofilled = 'false';
        }
      }
    });

    // เมื่อผู้ใช้พิมพ์แก้ไขตำแหน่งเอง ให้ปลดธง autofilled
    $('#modalPositionTitle').on('input', function() {
      this.dataset.autofilled = 'false';
    });

    // เมื่อเปลี่ยนระดับขั้นตอนการอนุมัติ แนะนำตำแหน่งเริ่มต้นหากยังว่างอยู่
    $('#modalApprovalStep').on('change', function() {
      const posInput = document.getElementById('modalPositionTitle');
      if (!posInput.value || posInput.dataset.autofilled === 'true') {
        const stepVal = $(this).val();
        const selectedEmp = $('#modalEmpId').find(':selected');
        const empDept = selectedEmp.data('dept') || '';
        const empPos = selectedEmp.data('position') || '';

        let suggestedPos = empPos;
        if (!suggestedPos) {
          if (stepVal === 'step1_di') suggestedPos = 'เจ้าหน้าที่ DI / ผู้ทบทวน';
          else if (stepVal === 'step2_qmr') suggestedPos = empDept ? `ผู้จัดการแผนก ${empDept}` : 'ผู้จัดการแผนก / QMR';
          else if (stepVal === 'step3_ceo') suggestedPos = 'ผู้บริหารสูงสุด / CEO';
          else if (stepVal === 'dcc') suggestedPos = 'เจ้าหน้าที่ควบคุมเอกสาร (DCC)';
        }
        posInput.value = suggestedPos;
        posInput.dataset.autofilled = 'true';
      }
    });

    // เมื่อเปิด Modal ให้เปิดช่องค้นหาของ Select2 อัตโนมัติ เพื่อพิมพ์ค้นหาได้ทันที
    $('#modalApprover').on('shown.bs.modal', function () {
      if ($('#empSelectContainer').is(':visible') && typeof jQuery !== 'undefined' && jQuery.fn.select2) {
        setTimeout(function() {
          $('#modalEmpId').select2('open');
        }, 120);
      }
    });

    // ตรวจสอบความถูกต้องของแบบฟอร์มก่อน submit
    $('#formApprover').on('submit', function(e) {
      if ($('#empSelectContainer').is(':visible')) {
        const empVal = $('#modalEmpId').val();
        if (!empVal) {
          e.preventDefault();
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'warning',
              title: 'กรุณาเลือกพนักงาน',
              text: 'โปรดค้นหาและเลือกพนักงานที่ต้องการกำหนดสิทธิ์ผู้อนุมัติ',
              confirmButtonText: 'ตกลง',
              customClass: { confirmButton: 'btn btn-primary' },
              buttonsStyling: false
            }).then(function() {
              if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
                $('#modalEmpId').select2('open');
              }
            });
          } else {
            alert('กรุณาเลือกพนักงานที่ต้องการกำหนดสิทธิ์');
          }
          return false;
        }
      }
    });
  });

  // Toggle Department Custom Scope Container
  function toggleDeptCustom(show) {
    const el = document.getElementById('deptCheckboxesContainer');
    if (show) {
      el.classList.remove('d-none');
    } else {
      el.classList.add('d-none');
      document.querySelectorAll('.dept-chk').forEach(c => c.checked = false);
    }
  }

  // Toggle Document Type Custom Scope Container
  function toggleDocCustom(show) {
    const el = document.getElementById('docCheckboxesContainer');
    if (show) {
      el.classList.remove('d-none');
    } else {
      el.classList.add('d-none');
      document.querySelectorAll('.doc-chk').forEach(c => c.checked = false);
    }
  }

  // Open Create Modal
  function openCreateApproverModal() {
    const form = document.getElementById('formApprover');
    form.reset();
    document.getElementById('formMethod').value = 'POST';
    form.action = "{{ route('admin-approvers-store') }}";
    document.getElementById('approverId').value = '';

    document.getElementById('modalApproverLabel').innerText = 'กำหนดผู้อนุมัติใหม่ (Add New Approver)';
    document.getElementById('empSelectContainer').classList.remove('d-none');
    document.getElementById('empStaticContainer').classList.add('d-none');
    document.getElementById('selectedEmpCard').classList.add('d-none');
    document.getElementById('modalPositionTitle').value = '';
    document.getElementById('modalPositionTitle').dataset.autofilled = 'true';

    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
      $('#modalEmpId').val('').trigger('change');
    }

    document.getElementById('scopeDeptAll').checked = true;
    toggleDeptCustom(false);

    document.getElementById('scopeDocAll').checked = true;
    toggleDocCustom(false);

    document.getElementById('canApprove').checked = true;
    document.getElementById('canReturn').checked = true;
    document.getElementById('canReject').checked = true;
    document.getElementById('modalStatus').value = 'active';

    const modal = new bootstrap.Modal(document.getElementById('modalApprover'));
    modal.show();
  }

  // Open Edit Modal
  function openEditApproverModal(item) {
    const form = document.getElementById('formApprover');
    form.reset();
    document.getElementById('formMethod').value = 'PUT';
    form.action = `/admin/approvers/${item.id}`;
    document.getElementById('approverId').value = item.id;

    document.getElementById('modalApproverLabel').innerText = `แก้ไขสิทธิ์ผู้อนุมัติ: ${item.emp_name} (${item.emp_code || '-'})`;
    document.getElementById('empSelectContainer').classList.add('d-none');
    document.getElementById('empStaticContainer').classList.remove('d-none');
    document.getElementById('selectedEmpCard').classList.add('d-none');
    document.getElementById('modalPositionTitle').dataset.autofilled = 'false';
    document.getElementById('modalEmpStaticName').innerHTML = `
      <i class="ti tabler-user-check text-success fs-5"></i>
      <span>${item.emp_name}</span>
      <span class="badge bg-label-dark font-monospace">${item.emp_code || '-'}</span>
      ${item.position_title ? `<span class="badge bg-label-primary ms-1">${item.position_title}</span>` : ''}
    `;

    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
      $('#modalEmpId').val(item.emp_id).trigger('change');
    }

    document.getElementById('modalApprovalStep').value = item.approval_step;
    document.getElementById('modalPositionTitle').value = item.position_title || '';
    document.getElementById('modalStatus').value = item.status;
    document.getElementById('modalNotes').value = item.notes || '';

    // Dept Scope
    const deptScope = Array.isArray(item.department_scope) ? item.department_scope : [];
    if (deptScope.includes('ALL') || deptScope.length === 0) {
      document.getElementById('scopeDeptAll').checked = true;
      toggleDeptCustom(false);
    } else {
      document.getElementById('scopeDeptCustom').checked = true;
      toggleDeptCustom(true);
      document.querySelectorAll('.dept-chk').forEach(c => {
        c.checked = deptScope.includes(c.value);
      });
    }

    // Doc Scope
    const docScope = Array.isArray(item.document_type_scope) ? item.document_type_scope : [];
    if (docScope.includes('ALL') || docScope.length === 0) {
      document.getElementById('scopeDocAll').checked = true;
      toggleDocCustom(false);
    } else {
      document.getElementById('scopeDocCustom').checked = true;
      toggleDocCustom(true);
      document.querySelectorAll('.doc-chk').forEach(c => {
        c.checked = docScope.includes(c.value);
      });
    }

    document.getElementById('canApprove').checked = !!item.can_approve;
    document.getElementById('canReturn').checked = !!item.can_return;
    document.getElementById('canReject').checked = !!item.can_reject;

    const modal = new bootstrap.Modal(document.getElementById('modalApprover'));
    modal.show();
  }

  // Toggle Status via AJAX
  function toggleApproverStatus(id) {
    fetch(`/admin/approvers/${id}/toggle`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
      }
    })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        Swal.fire({
          icon: 'success',
          title: 'สำเร็จ',
          text: res.message,
          timer: 1500,
          showConfirmButton: false
        }).then(() => location.reload());
      }
    })
    .catch(() => location.reload());
  }

  // Confirm Delete Approver Authority
  function confirmDeleteApprover(id, name, step) {
    Swal.fire({
      title: 'ยืนยันการยกเลิกสิทธิ์?',
      html: `คุณต้องการยกเลิกสิทธิ์ <strong>${step}</strong> ของ <strong>${name}</strong> ใช่หรือไม่?<br><small class="text-muted">พนักงานจะยังคงสามารถเข้าใช้งานระบบได้ตามปกติในสิทธิ์ System Role เดิม</small>`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ea5455',
      cancelButtonColor: '#a8aaae',
      confirmButtonText: 'ใช่, ยกเลิกสิทธิ์',
      cancelButtonText: 'ยกเลิก',
      customClass: {
        confirmButton: 'btn btn-danger me-2',
        cancelButton: 'btn btn-outline-secondary'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        const f = document.createElement('form');
        f.method = 'POST';
        f.action = `/admin/approvers/${id}`;
        f.innerHTML = `@csrf @method('DELETE')`;
        document.body.appendChild(f);
        f.submit();
      }
    });
  }
</script>
@endsection

