@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'ตารางแสดงชื่อแผนกและรหัสย่อของแต่ละหน่วยงาน - Database: appkml_qms')

@section('vendor-style')
<!-- DataTables Bootstrap 5 CDN CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" />
@endsection

@section('page-style')
<style>
  .card-stat-count {
    font-size: 2.15rem;
    font-weight: 700;
    line-height: 1.1;
  }
  .dept-table th {
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background-color: #1e293b !important;
    color: #f8fafc !important;
    border: none !important;
    padding: 0.9rem 0.85rem !important;
    vertical-align: middle;
  }
  .dept-table td {
    vertical-align: middle;
    font-size: 0.88rem;
    padding: 0.9rem 0.85rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .dept-table tbody tr:hover {
    background-color: #f8fafc;
  }
  .code-badge {
    font-family: var(--bs-font-monospace);
    font-weight: 700;
    font-size: 0.85rem;
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    display: inline-block;
    letter-spacing: 0.5px;
  }
  .sub-indent {
    padding-left: 2.25rem !important;
    position: relative;
  }
  .sub-indent::before {
    content: "↳";
    position: absolute;
    left: 0.85rem;
    color: #94a3b8;
    font-size: 1.15rem;
    font-weight: bold;
  }

  /* Department Type Radio Cards */
  .dept-type-option {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
    cursor: pointer;
    background-color: #ffffff;
    transition: all 0.2s ease-in-out;
    position: relative;
    user-select: none;
  }
  .dept-type-option:hover {
    border-color: #cbd5e1;
    background-color: #f8fafc;
  }
  .dept-type-option.active-main {
    border-color: #7367f0 !important;
    background-color: #f5f4fe !important;
    box-shadow: 0 4px 12px rgba(115, 103, 240, 0.12);
  }
  .dept-type-option.active-sub {
    border-color: #00bad1 !important;
    background-color: #e6f8fa !important;
    box-shadow: 0 4px 12px rgba(0, 186, 209, 0.12);
  }
  .dept-radio-input {
    float: none !important;
    margin: 0 !important;
    width: 1.25rem !important;
    height: 1.25rem !important;
    cursor: pointer;
    flex-shrink: 0;
  }

  /* DataTables Styling Adjustments */
  .dataTables_wrapper .dataTables_length select {
    display: inline-block;
    width: auto;
    padding: 0.375rem 2rem 0.375rem 0.75rem;
    font-size: 0.875rem;
    border-radius: 0.375rem;
    border: 1px solid #dbdade;
  }
  .dataTables_wrapper .dataTables_filter input {
    margin-left: 0.5em;
    display: inline-block;
    width: auto;
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
    border-radius: 0.375rem;
    border: 1px solid #dbdade;
  }
  .dataTables_wrapper .dataTables_paginate .pagination {
    margin: 0;
  }

  /* Print Styling */
  @media print {
    body * {
      visibility: hidden !important;
    }
    #printableDeptTableArea,
    #printableDeptTableArea * {
      visibility: visible !important;
    }
    #printableDeptTableArea {
      position: absolute !important;
      left: 0 !important;
      top: 0 !important;
      width: 100% !important;
      display: block !important;
      background: #ffffff !important;
      padding: 10px !important;
    }
    .no-print, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info {
      display: none !important;
    }
    .print-table {
      width: 100% !important;
      border-collapse: collapse !important;
    }
    .print-table th, .print-table td {
      border: 1px solid #000000 !important;
      padding: 6px 10px !important;
      color: #000000 !important;
      font-size: 11pt !important;
    }
    .print-table th {
      background-color: #e2e8f0 !important;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
    @page {
      size: A4 portrait;
      margin: 10mm;
    }
  }
</style>
@endsection

@section('content')

<!-- Header Card matching Calibration Archive design -->
<div class="header-card mb-4" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.1rem 1.4rem; box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title" style="font-size: 1.15rem; font-weight: 700; color: #2f2b3d; letter-spacing: -0.2px;">
        <span class="avatar avatar-sm bg-info rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="ti tabler-building fs-5"></i>
        </span>
        <span>ตารางแสดงชื่อแผนกและรหัสย่อของแต่ละหน่วยงาน (Departments Master)</span>
      </h4>
      <div class="page-sub-title text-muted" style="font-size: 0.78rem; color: #82868b; margin-left: 2.35rem;">
        เพื่อใช้สำหรับการดำเนินงานด้านเอกสารสารสนเทศและระบบบริหารคุณภาพ QMES &bull; Database: appkml_qms
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span class="header-badge" style="background: #ecfeff; color: #0891b2; border: 1px solid #a5f3fc; font-size: 0.8rem; font-weight: 500; padding: 0.45rem 1rem; border-radius: 20px; display: inline-flex; align-items: center; gap: 0.35rem;">
        <i class="ti tabler-building-community fs-6"></i>
        <span>ทั้งหมด {{ number_format(count($departments ?? [])) }} แผนก</span>
      </span>
      <button type="button" class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-xs" onclick="window.print()">
        <i class="ti tabler-printer me-1"></i>พิมพ์ตาราง
      </button>
      <button type="button" class="btn btn-primary btn-sm d-flex align-items-center fw-semibold shadow-xs"
              id="btnAddDeptModal" onclick="openAddDeptModal()"
              data-bs-toggle="modal" data-bs-target="#modalAddDepartment"
              style="background-color: #7367f0; border-color: #7367f0;">
        <i class="ti tabler-plus me-1"></i>เพิ่มแผนกใหม่
      </button>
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

@if($errors->any())
  <div class="alert alert-danger alert-dismissible mb-4 shadow-xs" role="alert">
    <div class="fw-bold mb-1"><i class="ti tabler-alert-circle me-1"></i>เกิดข้อผิดพลาดในการบันทึกข้อมูล:</div>
    <ul class="mb-0 ps-3">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- 4 Top KPI Summary Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card border-0 shadow-sm h-100 bg-white">
      <div class="card-body py-3 px-4">
        <div class="d-flex align-items-center justify-content-between mb-1">
          <span class="text-muted small fw-bold">หน่วยงานทั้งหมด</span>
          <span class="badge bg-label-primary rounded-pill"><i class="ti tabler-list-numbers"></i></span>
        </div>
        <div class="card-stat-count text-primary mb-1">{{ $totalCount }}</div>
        <small class="text-muted">รายการในระบบ (Master List)</small>
      </div>
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="card border-0 shadow-sm h-100 bg-white">
      <div class="card-body py-3 px-4">
        <div class="d-flex align-items-center justify-content-between mb-1">
          <span class="text-muted small fw-bold">แผนกหลัก (Main)</span>
          <span class="badge bg-label-success rounded-pill"><i class="ti tabler-building"></i></span>
        </div>
        <div class="card-stat-count text-success mb-1">{{ $mainCount }}</div>
        <small class="text-muted">ลำดับ 1 ถึง 27 ตามมาตรฐาน</small>
      </div>
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="card border-0 shadow-sm h-100 bg-white">
      <div class="card-body py-3 px-4">
        <div class="d-flex align-items-center justify-content-between mb-1">
          <span class="text-muted small fw-bold">ส่วนงานย่อย (Sub-sections)</span>
          <span class="badge bg-label-info rounded-pill"><i class="ti tabler-git-branch"></i></span>
        </div>
        <div class="card-stat-count text-info mb-1">{{ $subCount }}</div>
        <small class="text-muted">แผนกย่อยภายใต้สายงานหลัก</small>
      </div>
    </div>
  </div>

  <div class="col-6 col-md-3">
    <div class="card border-0 shadow-sm h-100 bg-white">
      <div class="card-body py-3 px-4">
        <div class="d-flex align-items-center justify-content-between mb-1">
          <span class="text-muted small fw-bold">สถานะเปิดใช้งาน</span>
          <span class="badge bg-label-warning rounded-pill"><i class="ti tabler-shield-check"></i></span>
        </div>
        <div class="card-stat-count text-warning mb-1">{{ $activeCount }}</div>
        <small class="text-muted">พร้อมนำไปใช้ในเอกสารและ DAR</small>
      </div>
    </div>
  </div>
</div>

<!-- Departments Management Card -->
<div class="card border-0 shadow-sm bg-white" id="printableDeptTableArea">

  <!-- Header & Filters (ซ่อนเมื่อพิมพ์) -->
  <div class="card-header bg-white border-bottom py-3 no-print">
    <div class="row g-2 align-items-center justify-content-between">
      
      <!-- Search Input -->
      <div class="col-md-5 col-12">
        <div class="input-group input-group-merge">
          <span class="input-group-text bg-light border-end-0 text-muted ps-3 pe-2">
            <i class="ti tabler-search fs-5"></i>
          </span>
          <input type="text" id="deptSearchInput" class="form-control border-start-0" 
                 value="{{ $search }}"
                 placeholder="ค้นหารหัสย่อ, ชื่อหน่วยงาน (EN/TH)...">
        </div>
      </div>

      <!-- Filters & Reset -->
      <div class="col-md-7 col-12 d-flex flex-wrap align-items-center justify-content-md-end gap-2">
        <select id="typeFilter" class="form-select form-select-sm" style="width: 175px;">
          <option value="all" {{ $filterType === 'all' ? 'selected' : '' }}>ทุกประเภท (ทั้งหมด)</option>
          <option value="main" {{ $filterType === 'main' ? 'selected' : '' }}>เฉพาะแผนกหลัก (27)</option>
          <option value="sub" {{ $filterType === 'sub' ? 'selected' : '' }}>เฉพาะส่วนงานย่อย (12)</option>
        </select>

        <select id="statusFilter" class="form-select form-select-sm" style="width: 155px;">
          <option value="all" {{ $filterStatus === 'all' ? 'selected' : '' }}>ทุกสถานะ</option>
          <option value="active" {{ $filterStatus === 'active' ? 'selected' : '' }}>เปิดใช้งาน (Active)</option>
          <option value="inactive" {{ $filterStatus === 'inactive' ? 'selected' : '' }}>ปิดใช้งาน (Inactive)</option>
        </select>

        <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="resetDeptFilters()">
          <i class="ti tabler-refresh me-1"></i>รีเซ็ต
        </button>
      </div>

    </div>
  </div>

  <!-- Print Header Only (แสดงเฉพาะตอน Print) -->
  <div class="d-none d-print-block p-3 text-center border-bottom mb-3">
    <h4 class="fw-bold mb-1">ตารางแสดงชื่อแผนกและรหัสย่อของแต่ละหน่วยงาน เพื่อใช้สำหรับในการดำเนินงานด้านเอกสาร</h4>
    <p class="text-muted small mb-0">ระบบสารสนเทศและการควบคุมเอกสารคุณภาพ QMES &bull; บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)</p>
  </div>

  <!-- Table Body (DataTables CDN Initialized) -->
  <div class="table-responsive p-3">
    <table class="table dept-table table-hover align-middle mb-0" id="mainDeptTable" style="width: 100%;">
      <thead>
        <tr>
          <th class="text-center" style="width: 80px;">ลำดับ</th>
          <th style="width: 150px;">อักษรย่อหน่วยงาน</th>
          <th>ชื่อหน่วยงาน (Department Name)</th>
          <th style="width: 220px;">สังกัดสายงาน / แผนกหลัก</th>
          <th class="text-center" style="width: 120px;">ประเภท</th>
          <th class="text-center" style="width: 110px;">สถานะ</th>
          <th class="text-center no-print" style="width: 120px;">การจัดการ</th>
        </tr>
      </thead>
      <tbody id="deptTableBody">
        @forelse($departments as $dept)
          @php
            $isSub = !$dept->is_main;
            $badgeColor = match($dept->code) {
              'IB', 'DB', 'SS', 'ES' => 'primary',
              'LPS', 'LPS-EN', 'LPS-PD', 'LPS-PN', 'LPS-QA' => 'warning',
              'EXO', 'MP', 'GM', 'MO' => 'danger',
              'QMES', 'MS', 'HAS', 'PI', 'IA' => 'success',
              'HA', 'HAMS' => 'info',
              'ICT' => 'dark',
              default => 'secondary'
            };
            $jsonDept = htmlspecialchars(json_encode($dept), ENT_QUOTES, 'UTF-8');
          @endphp
          <tr class="dept-row {{ $isSub ? 'table-light' : '' }}"
              data-id="{{ $dept->id }}"
              data-seq="{{ $dept->seq }}"
              data-code="{{ strtolower($dept->code) }}"
              data-parent-code="{{ strtolower($dept->parent_code ?? '') }}"
              data-type="{{ $dept->is_main ? 'main' : 'sub' }}"
              data-status="{{ $dept->status }}"
              data-search="{{ strtolower($dept->seq . ' ' . $dept->code . ' ' . $dept->name . ' ' . $dept->name_th . ' ' . ($dept->parent_code ?? '')) }}">
            
            <!-- Col 1: ลำดับ -->
            <td class="text-center fw-bold text-dark">
              @if($dept->is_main)
                <span class="badge bg-label-dark px-2.5 py-1">{{ $dept->seq }}</span>
              @else
                <span class="text-muted small ps-2">{{ $dept->seq }}</span>
              @endif
            </td>

            <!-- Col 2: อักษรย่อหน่วยงาน -->
            <td>
              <span class="code-badge bg-label-{{ $badgeColor }} text-{{ $badgeColor }}">
                {{ $dept->code }}
              </span>
            </td>

            <!-- Col 3: ชื่อหน่วยงาน -->
            <td class="{{ $isSub ? 'sub-indent' : '' }}">
              <div class="fw-bold text-dark fs-6">{{ $dept->name }}</div>
              @if($dept->name_th)
                <div class="text-muted small">{{ $dept->name_th }}</div>
              @endif
            </td>

            <!-- Col 4: สังกัดสายงาน / แผนกหลัก -->
            <td>
              @if($dept->is_main)
                <span class="badge bg-label-primary px-2 py-1">
                  <i class="ti tabler-circle-check me-1"></i>หน่วยงานหลัก (Main)
                </span>
              @else
                <div class="d-flex align-items-center gap-1.5">
                  <span class="badge bg-label-warning fw-semibold font-monospace">{{ $dept->parent_code }}</span>
                  <span class="text-muted small text-truncate" style="max-width: 150px;">{{ $dept->parent?->name }}</span>
                </div>
              @endif
            </td>

            <!-- Col 5: ประเภท -->
            <td class="text-center">
              @if($dept->is_main)
                <span class="badge bg-label-info px-2.5 py-1">แผนกหลัก</span>
              @else
                <span class="badge bg-label-secondary px-2.5 py-1">ส่วนงานย่อย</span>
              @endif
            </td>

            <!-- Col 6: สถานะ -->
            <td class="text-center">
              @if($dept->status === 'active')
                <span class="badge bg-success px-2 py-1"><i class="ti tabler-check me-1"></i>Active</span>
              @else
                <span class="badge bg-secondary px-2 py-1"><i class="ti tabler-ban me-1"></i>Inactive</span>
              @endif
            </td>

            <!-- Col 7: การจัดการ (Action) -->
            <td class="text-center no-print">
              <div class="d-inline-flex gap-1">
                <button type="button" class="btn btn-sm btn-icon btn-outline-primary"
                        onclick="openEditDeptModal({{ $jsonDept }})"
                        title="แก้ไขข้อมูล">
                  <i class="ti tabler-edit"></i>
                </button>
                <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                        onclick="confirmDeleteDept({{ $dept->id }}, '{{ $dept->name }}', '{{ $dept->code }}')"
                        title="ลบแผนก">
                  <i class="ti tabler-trash"></i>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-5">
              <div class="text-muted mb-2"><i class="ti tabler-database-off fs-1"></i></div>
              <h6 class="fw-bold text-dark">ยังไม่มีข้อมูลแผนกในฐานข้อมูล appkml_qms</h6>
              <p class="text-muted small mb-0">กรุณากดปุ่ม "เพิ่มแผนกใหม่" เพื่อเริ่มต้นบันทึกข้อมูล</p>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>

<!-- ========================================================
     MODAL 1: เพิ่มแผนกใหม่ (ADD DEPARTMENT MODAL)
     * ไม่มีปุ่มกากบาท [X] บนขวาตามมาตรฐานที่กำหนด
     ======================================================== -->
<div class="modal fade" id="modalAddDepartment" tabindex="-1" aria-labelledby="modalAddDepartmentLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Modal Header (ไม่มีปุ่มกากบาทมุมบนขวา) -->
      <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 3px solid #7367f0;">
        <div class="d-flex align-items-center gap-3">
          <div class="d-flex align-items-center justify-content-center bg-white bg-opacity-10 rounded-3 p-2 text-warning" style="width: 44px; height: 44px;">
            <i class="ti tabler-plus fs-2"></i>
          </div>
          <div>
            <h5 class="modal-title text-white fw-bold mb-0" id="modalAddDepartmentLabel">
              เพิ่มแผนก / หน่วยงานใหม่ (Add Department)
            </h5>
            <small class="text-white-50">
              บันทึกเข้าสู่ฐานข้อมูล <strong class="text-warning">appkml_qms</strong> ตาราง <strong class="text-warning">departments</strong>
            </small>
          </div>
        </div>
      </div>

      <form action="{{ route('admin-departments-store') }}" method="POST" id="formAddDept">
        @csrf
        <div class="modal-body p-4 bg-light">
          <div class="card border-0 shadow-xs rounded-3 p-4 bg-white">
            <div class="row g-3">
              
              <!-- ลำดับที่ & รหัสย่อ -->
              <div class="col-md-4">
                <label class="form-label fw-bold text-dark" for="add_seq">
                  ลำดับที่ (Seq No.) <span class="text-danger">*</span>
                </label>
                <input type="number" class="form-control" id="add_seq" name="seq" min="1" value="{{ ($departments->max('seq') ?? 27) + 1 }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-bold text-dark" for="add_code">
                  อักษรย่อหน่วยงาน (Code) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control font-monospace text-uppercase" id="add_code" name="code" placeholder="เช่น IB, LPS-EN, QA" required>
                <small class="text-muted">ใช้อ้างอิงในเลขที่เอกสารและ DAR</small>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-bold text-dark" for="add_status">
                  สถานะ (Status) <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="add_status" name="status" required>
                  <option value="active" selected>เปิดใช้งาน (Active)</option>
                  <option value="inactive">ปิดใช้งาน (Inactive)</option>
                </select>
              </div>

              <!-- ชื่อหน่วยงานภาษาอังกฤษ & ภาษาไทย -->
              <div class="col-12">
                <label class="form-label fw-bold text-dark" for="add_name">
                  ชื่อหน่วยงาน (ภาษาอังกฤษ / Department Name) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="add_name" name="name" placeholder="เช่น Lightning Protection System Production Department" required>
              </div>

              <div class="col-12">
                <label class="form-label fw-bold text-dark" for="add_name_th">
                  ชื่อหน่วยงาน (ภาษาไทย)
                </label>
                <input type="text" class="form-control" id="add_name_th" name="name_th" placeholder="เช่น แผนกผลิตระบบป้องกันฟ้าผ่า">
              </div>

              <!-- เลือกระดับประเภทหน่วยงาน: แผนกหลัก vs แผนกรอง -->
              <div class="col-12">
                <label class="form-label fw-bold text-dark d-flex align-items-center gap-1 mb-2">
                  <i class="ti tabler-hierarchy-2 text-primary fs-5"></i>
                  <span>ประเภทหน่วยงาน (Department Type)</span>
                  <span class="text-danger">*</span>
                </label>
                <div class="row g-2">
                  <div class="col-sm-6">
                    <div class="dept-type-option active-main h-100" id="add_type_main_card" onclick="selectDeptType('add', 'main')">
                      <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom border-light">
                        <div class="d-flex align-items-center gap-2">
                          <span class="badge bg-label-primary px-2.5 py-1 rounded-pill fw-semibold">
                            <i class="ti tabler-building me-1"></i>Main
                          </span>
                          <span class="fw-bold text-dark">แผนกหลัก</span>
                        </div>
                        <input class="form-check-input dept-radio-input" type="radio" name="add_dept_type" id="add_type_main" value="main" checked onchange="toggleDeptParentSelect('add')">
                      </div>
                      <div class="fw-semibold text-secondary small mb-1">ระดับฝ่าย / สำนักหลัก (Main Department)</div>
                      <p class="text-muted mb-0" style="font-size: 0.78rem; line-height: 1.35;">
                        หน่วยงานระดับฝ่าย/สำนักหลัก มีรหัสย่อใช้ในเลขที่เอกสารและ DAR (เช่น 27 แผนกมาตรฐาน)
                      </p>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="dept-type-option h-100" id="add_type_sub_card" onclick="selectDeptType('add', 'sub')">
                      <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom border-light">
                        <div class="d-flex align-items-center gap-2">
                          <span class="badge bg-label-info px-2.5 py-1 rounded-pill fw-semibold">
                            <i class="ti tabler-subtask me-1"></i>Sub
                          </span>
                          <span class="fw-bold text-dark">แผนกรอง / ย่อย</span>
                        </div>
                        <input class="form-check-input dept-radio-input" type="radio" name="add_dept_type" id="add_type_sub" value="sub" onchange="toggleDeptParentSelect('add')">
                      </div>
                      <div class="fw-semibold text-secondary small mb-1">ส่วนงานย่อยในฝ่าย (Sub-section)</div>
                      <p class="text-muted mb-0" style="font-size: 0.78rem; line-height: 1.35;">
                        หน่วยงานย่อย/ส่วนงานปฏิบัติการที่สังกัดอยู่ภายใต้แผนกหลัก
                      </p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- สังกัดแผนกหลัก (จะแสดงเมื่อเลือกเป็นแผนกรอง / ส่วนงานย่อย) -->
              <div class="col-12" id="add_parent_container" style="display: none;">
                <label class="form-label fw-bold text-dark" for="add_parent_id">
                  <i class="ti tabler-arrow-elbow-right text-info me-1"></i>เลือกแผนกหลักที่สังกัด (Parent Department) <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="add_parent_id" name="parent_id">
                  <option value="">-- กรุณาเลือกแผนกหลักที่สังกัด --</option>
                  @foreach($mainDepartments as $main)
                    <option value="{{ $main->id }}">
                      [{{ $main->code }}] {{ $main->name }} {{ $main->name_th ? '('.$main->name_th.')' : '' }}
                    </option>
                  @endforeach
                </select>
                <small class="text-muted">หน่วยงานนี้จะถูกจัดเป็นส่วนงานย่อยภายใต้สายงานของแผนกหลักที่เลือก</small>
              </div>

              <!-- ข้อความแจ้งสถานะเมื่อเลือกแผนกหลัก -->
              <div class="col-12" id="add_main_info_box">
                <div class="alert alert-light border border-primary border-opacity-25 d-flex align-items-center py-2 px-3 mb-0 rounded-2" style="background-color: #f8faff;">
                  <i class="ti tabler-circle-check text-primary fs-5 me-2"></i>
                  <span class="small text-muted">
                    หน่วยงานนี้จะถูกบันทึกเป็น <strong>แผนกหลัก (Main Department)</strong> ขึ้นตรงตามโครงสร้างองค์กรหลักโดยไม่ต้องระบุสังกัด
                  </span>
                </div>
              </div>

              <!-- รายละเอียดเพิ่มเติม -->
              <div class="col-12">
                <label class="form-label fw-bold text-dark" for="add_desc">
                  รายละเอียด / หน้าที่รับผิดชอบเพิ่มเติม
                </label>
                <textarea class="form-control" id="add_desc" name="description" rows="2" placeholder="ระบุขอบเขตงานหรือเอกสารที่ดูแล..."></textarea>
              </div>

            </div>
          </div>
        </div>

        <!-- Modal Footer (ไม่มีปุ่มกากบาทมุมบนขวา มีปุ่มปิดและบันทึกที่ด้านล่าง) -->
        <div class="modal-footer bg-light px-4 py-3 border-top d-flex justify-content-between align-items-center">
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">
            <i class="ti tabler-x me-1"></i>ปิดหน้าต่าง
          </button>
          <button type="submit" class="btn btn-primary px-4 fw-bold shadow-xs" style="background-color: #7367f0; border-color: #7367f0;">
            <i class="ti tabler-check me-1"></i>บันทึกข้อมูลแผนก
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- ========================================================
     MODAL 2: แก้ไขข้อมูลแผนก (EDIT DEPARTMENT MODAL)
     * ไม่มีปุ่มกากบาท [X] บนขวาตามมาตรฐานที่กำหนด
     ======================================================== -->
<div class="modal fade" id="modalEditDepartment" tabindex="-1" aria-labelledby="modalEditDepartmentLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Modal Header (ไม่มีปุ่มกากบาทมุมบนขวา) -->
      <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border-bottom: 3px solid #7367f0;">
        <div class="d-flex align-items-center gap-3">
          <div class="d-flex align-items-center justify-content-center bg-white bg-opacity-10 rounded-3 p-2 text-warning" style="width: 44px; height: 44px;">
            <i class="ti tabler-edit fs-2"></i>
          </div>
          <div>
            <h5 class="modal-title text-white fw-bold mb-0" id="modalEditDepartmentLabel">
              แก้ไขข้อมูลแผนก / หน่วยงาน (Edit Department)
            </h5>
            <small class="text-white-50">
              รหัสอ้างอิง: <strong id="edit_modal_title_code" class="text-warning font-monospace fs-6">IB</strong>
            </small>
          </div>
        </div>
      </div>

      <form action="" method="POST" id="formEditDept">
        @csrf
        @method('PUT')
        <div class="modal-body p-4 bg-light">
          <div class="card border-0 shadow-xs rounded-3 p-4 bg-white">
            <div class="row g-3">
              
              <!-- ลำดับที่ & รหัสย่อ -->
              <div class="col-md-4">
                <label class="form-label fw-bold text-dark" for="edit_seq">
                  ลำดับที่ (Seq No.) <span class="text-danger">*</span>
                </label>
                <input type="number" class="form-control" id="edit_seq" name="seq" min="1" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-bold text-dark" for="edit_code">
                  อักษรย่อหน่วยงาน (Code) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control font-monospace text-uppercase" id="edit_code" name="code" required>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-bold text-dark" for="edit_status">
                  สถานะ (Status) <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="edit_status" name="status" required>
                  <option value="active">เปิดใช้งาน (Active)</option>
                  <option value="inactive">ปิดใช้งาน (Inactive)</option>
                </select>
              </div>

              <!-- ชื่อหน่วยงานภาษาอังกฤษ & ภาษาไทย -->
              <div class="col-12">
                <label class="form-label fw-bold text-dark" for="edit_name">
                  ชื่อหน่วยงาน (ภาษาอังกฤษ / Department Name) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="edit_name" name="name" required>
              </div>

              <div class="col-12">
                <label class="form-label fw-bold text-dark" for="edit_name_th">
                  ชื่อหน่วยงาน (ภาษาไทย)
                </label>
                <input type="text" class="form-control" id="edit_name_th" name="name_th">
              </div>

              <!-- เลือกระดับประเภทหน่วยงาน: แผนกหลัก vs แผนกรอง (Edit) -->
              <div class="col-12">
                <label class="form-label fw-bold text-dark d-flex align-items-center gap-1 mb-2">
                  <i class="ti tabler-hierarchy-2 text-primary fs-5"></i>
                  <span>ประเภทหน่วยงาน (Department Type)</span>
                  <span class="text-danger">*</span>
                </label>
                <div class="row g-2">
                  <div class="col-sm-6">
                    <div class="dept-type-option active-main h-100" id="edit_type_main_card" onclick="selectDeptType('edit', 'main')">
                      <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom border-light">
                        <div class="d-flex align-items-center gap-2">
                          <span class="badge bg-label-primary px-2.5 py-1 rounded-pill fw-semibold">
                            <i class="ti tabler-building me-1"></i>Main
                          </span>
                          <span class="fw-bold text-dark">แผนกหลัก</span>
                        </div>
                        <input class="form-check-input dept-radio-input" type="radio" name="edit_dept_type" id="edit_type_main" value="main" checked onchange="toggleDeptParentSelect('edit')">
                      </div>
                      <div class="fw-semibold text-secondary small mb-1">ระดับฝ่าย / สำนักหลัก (Main Department)</div>
                      <p class="text-muted mb-0" style="font-size: 0.78rem; line-height: 1.35;">
                        หน่วยงานระดับฝ่าย/สำนักหลัก (27 แผนกมาตรฐาน)
                      </p>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="dept-type-option h-100" id="edit_type_sub_card" onclick="selectDeptType('edit', 'sub')">
                      <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom border-light">
                        <div class="d-flex align-items-center gap-2">
                          <span class="badge bg-label-info px-2.5 py-1 rounded-pill fw-semibold">
                            <i class="ti tabler-subtask me-1"></i>Sub
                          </span>
                          <span class="fw-bold text-dark">แผนกรอง / ย่อย</span>
                        </div>
                        <input class="form-check-input dept-radio-input" type="radio" name="edit_dept_type" id="edit_type_sub" value="sub" onchange="toggleDeptParentSelect('edit')">
                      </div>
                      <div class="fw-semibold text-secondary small mb-1">ส่วนงานย่อยในฝ่าย (Sub-section)</div>
                      <p class="text-muted mb-0" style="font-size: 0.78rem; line-height: 1.35;">
                        หน่วยงานย่อย/ส่วนงานปฏิบัติการที่สังกัดอยู่ภายใต้แผนกหลัก
                      </p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- สังกัดแผนกหลัก (จะแสดงเมื่อเลือกเป็นแผนกรอง / ส่วนงานย่อย) -->
              <div class="col-12" id="edit_parent_container" style="display: none;">
                <label class="form-label fw-bold text-dark" for="edit_parent_id">
                  <i class="ti tabler-arrow-elbow-right text-info me-1"></i>เลือกแผนกหลักที่สังกัด (Parent Department) <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="edit_parent_id" name="parent_id">
                  <option value="">-- กรุณาเลือกแผนกหลักที่สังกัด --</option>
                  @foreach($mainDepartments as $main)
                    <option value="{{ $main->id }}">
                      [{{ $main->code }}] {{ $main->name }} {{ $main->name_th ? '('.$main->name_th.')' : '' }}
                    </option>
                  @endforeach
                </select>
                <small class="text-muted">หน่วยงานนี้จะถูกจัดเป็นส่วนงานย่อยภายใต้สายงานของแผนกหลักที่เลือก</small>
              </div>

              <!-- ข้อความแจ้งสถานะเมื่อเลือกแผนกหลัก -->
              <div class="col-12" id="edit_main_info_box">
                <div class="alert alert-light border border-primary border-opacity-25 d-flex align-items-center py-2 px-3 mb-0 rounded-2" style="background-color: #f8faff;">
                  <i class="ti tabler-circle-check text-primary fs-5 me-2"></i>
                  <span class="small text-muted">
                    หน่วยงานนี้เป็น <strong>แผนกหลัก (Main Department)</strong> ขึ้นตรงตามโครงสร้างองค์กรหลัก
                  </span>
                </div>
              </div>

              <!-- รายละเอียดเพิ่มเติม -->
              <div class="col-12">
                <label class="form-label fw-bold text-dark" for="edit_desc">
                  รายละเอียด / หน้าที่รับผิดชอบเพิ่มเติม
                </label>
                <textarea class="form-control" id="edit_desc" name="description" rows="2"></textarea>
              </div>

            </div>
          </div>
        </div>

        <!-- Modal Footer (ไม่มีปุ่มกากบาทมุมบนขวา มีปุ่มปิดและบันทึกที่ด้านล่าง) -->
        <div class="modal-footer bg-light px-4 py-3 border-top d-flex justify-content-between align-items-center">
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">
            <i class="ti tabler-x me-1"></i>ปิดหน้าต่าง
          </button>
          <button type="submit" class="btn btn-primary px-4 fw-bold shadow-xs" style="background-color: #7367f0; border-color: #7367f0;">
            <i class="ti tabler-check me-1"></i>บันทึกการแก้ไข
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- Hidden Delete Form -->
<form id="formDeleteDept" action="" method="POST" class="d-none">
  @csrf
  @method('DELETE')
</form>

@endsection

@section('vendor-script')
<!-- DataTables Bootstrap 5 CDN JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    // Destroy previous DataTable instance if auto-initialized by layout
    if ($.fn.DataTable && $.fn.DataTable.isDataTable('#mainDeptTable')) {
      $('#mainDeptTable').DataTable().destroy();
    }

    // Initialize DataTable on #mainDeptTable via CDN
    var deptTable = $('#mainDeptTable').DataTable({
      responsive: true,
      pageLength: 25,
      lengthMenu: [
        [10, 25, 50, 100, -1],
        ['10 รายการ', '25 รายการ', '50 รายการ', '100 รายการ', 'แสดงทั้งหมด']
      ],
      order: [[0, 'asc']],
      columnDefs: [
        { targets: 0, width: '75px', className: 'text-center' },
        { targets: 1, width: '150px' },
        { targets: 3, width: '220px' },
        { targets: 4, width: '120px', className: 'text-center' },
        { targets: 5, width: '110px', className: 'text-center' },
        { targets: 6, width: '120px', className: 'text-center no-print', orderable: false, searchable: false }
      ],
      language: {
        search: "ค้นหาด่วน:",
        searchPlaceholder: "พิมพ์เพื่อค้นหา...",
        lengthMenu: "แสดง _MENU_",
        info: "แสดงลำดับที่ _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
        infoEmpty: "ไม่มีข้อมูลหน่วยงาน",
        infoFiltered: "(กรองจากทั้งหมด _MAX_ รายการ)",
        zeroRecords: "ไม่พบข้อมูลแผนกที่ตรงกับเงื่อนไข",
        emptyTable: "ไม่มีข้อมูลในตาราง",
        paginate: {
          first: '<i class="ti tabler-chevrons-left"></i>',
          previous: '<i class="ti tabler-chevron-left"></i>',
          next: '<i class="ti tabler-chevron-right"></i>',
          last: '<i class="ti tabler-chevrons-right"></i>'
        }
      },
      dom: '<"row mx-2 my-2 align-items-center"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-md-end"f>>t<"row mx-2 my-2 align-items-center"<"col-sm-12 col-md-6 text-muted small"i><"col-sm-12 col-md-6 d-flex justify-content-md-end"p>>'
    });

    // Custom DataTables Filter: Type (Main / Sub) & Status (Active / Inactive)
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
      if (settings.nTable.id !== 'mainDeptTable') return true;

      var typeVal = $('#typeFilter').val();
      var statusVal = $('#statusFilter').val();

      var rowNode = deptTable.row(dataIndex).node();
      if (!rowNode) return true;

      var row = $(rowNode);
      var rowType = row.attr('data-type') || '';
      var rowStatus = row.attr('data-status') || '';

      var matchType = (typeVal === 'all' || rowType === typeVal);
      var matchStatus = (statusVal === 'all' || rowStatus === statusVal);

      return matchType && matchStatus;
    });

    // Custom Search Input hooked to DataTables
    $('#deptSearchInput').on('keyup input', function() {
      deptTable.search(this.value).draw();
    });

    // Dropdown filters trigger DataTables redraw
    $('#typeFilter, #statusFilter').on('change', function() {
      deptTable.draw();
    });

    // Reset button
    window.resetDeptFilters = function() {
      $('#deptSearchInput').val('');
      $('#typeFilter').val('all');
      $('#statusFilter').val('all');
      deptTable.search('').draw();
    };
  });

  // Open Add Department Modal
  window.openAddDeptModal = function() {
    selectDeptType('add', 'main');
    const modalEl = document.getElementById('modalAddDepartment');
    if (modalEl) {
      const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
      modal.show();
    }
  };

  // Department Type Toggle Functions
  window.selectDeptType = function(prefix, type) {
    const radio = document.getElementById(`${prefix}_type_${type}`);
    if (radio) {
      radio.checked = true;
      toggleDeptParentSelect(prefix);
    }
  };

  window.toggleDeptParentSelect = function(prefix) {
    const isMain = document.getElementById(`${prefix}_type_main`).checked;
    const parentContainer = document.getElementById(`${prefix}_parent_container`);
    const mainInfoBox = document.getElementById(`${prefix}_main_info_box`);
    const parentSelect = document.getElementById(`${prefix}_parent_id`);
    const cardMain = document.getElementById(`${prefix}_type_main_card`);
    const cardSub = document.getElementById(`${prefix}_type_sub_card`);

    if (isMain) {
      cardMain.classList.add('active-main');
      cardSub.classList.remove('active-sub');
      parentContainer.style.display = 'none';
      mainInfoBox.style.display = 'block';
      parentSelect.value = '';
      parentSelect.removeAttribute('required');
    } else {
      cardMain.classList.remove('active-main');
      cardSub.classList.add('active-sub');
      parentContainer.style.display = 'block';
      mainInfoBox.style.display = 'none';
      parentSelect.setAttribute('required', 'required');
    }
  };

  // Open Edit Modal & Populate Form
  function openEditDeptModal(dept) {
    if (typeof dept === 'string') {
      try { dept = JSON.parse(dept); } catch(e) { return; }
    }

    document.getElementById('edit_modal_title_code').innerText = dept.code || '';
    document.getElementById('edit_seq').value = dept.seq || 1;
    document.getElementById('edit_code').value = dept.code || '';
    document.getElementById('edit_name').value = dept.name || '';
    document.getElementById('edit_name_th').value = dept.name_th || '';
    document.getElementById('edit_status').value = dept.status || 'active';
    document.getElementById('edit_desc').value = dept.description || '';

    // Set Department Type (Main or Sub)
    if (dept.parent_id) {
      selectDeptType('edit', 'sub');
      document.getElementById('edit_parent_id').value = dept.parent_id;
    } else {
      selectDeptType('edit', 'main');
    }

    // Set Form Action URL
    const form = document.getElementById('formEditDept');
    form.action = `{{ url('/admin/departments') }}/${dept.id}`;

    const modal = new bootstrap.Modal(document.getElementById('modalEditDepartment'));
    modal.show();
  }

  // Delete Confirmation
  function confirmDeleteDept(id, name, code) {
    if (confirm(`คุณต้องการลบแผนก "${name} (${code})" ออกจากฐานข้อมูล appkml_qms ใช่หรือไม่?`)) {
      const form = document.getElementById('formDeleteDept');
      form.action = `{{ url('/admin/departments') }}/${id}`;
      form.submit();
    }
  }
</script>
@endsection
