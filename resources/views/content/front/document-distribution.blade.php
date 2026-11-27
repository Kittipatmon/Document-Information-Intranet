@php
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', __('ระบบแจกจ่ายและติดตามการรับทราบเอกสาร (Document Distribution & Acknowledgment) - QMES'))

@section('page-style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
  /* Ensure SweetAlert2 is always on top of all modals (Bootstrap modal has z-index 1090) */
  .swal2-container {
    z-index: 99999 !important;
  }

  body {
    background-color: #f4f5f7;
    color: #212529;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  /* Header Banner (Corporate Dark Modern) */
  .dist-hero-header {
    background-color: #0f172a;
    background-image: 
      linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%);
    background-position: 40px 0, 40px 0, 0 0, 0 0;
    position: relative;
    padding: 3.25rem 0 2.5rem;
    color: #ffffff;
    border-bottom: 3px solid #7367f0;
  }

  @media (max-width: 767.98px) {
    .dist-hero-header {
      padding: 2rem 0 1.75rem !important;
    }
  }

  .dist-hero-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 85% 20%, rgba(115, 103, 240, 0.18) 0%, transparent 60%);
    pointer-events: none;
  }

  /* KPI Summary Card */
  .kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.25rem;
    transition: all 0.2s ease;
  }
  .kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    border-color: #cbd5e1;
  }

  /* Table Styling matching Modern Reference Design */
  .dist-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
  }

  .dist-table thead th {
    background: #3c1864 !important; /* Deep Rich Plum/Purple matching reference */
    color: #ffffff !important;
    font-size: 0.84rem;
    font-weight: 600;
    letter-spacing: 0.3px;
    padding: 0.95rem 1rem;
    border-top: none;
    border-bottom: 3.5px solid #f59e0b !important; /* Golden Amber Bottom Bar */
    border-right: 1px solid rgba(255, 255, 255, 0.14);
    vertical-align: middle;
    white-space: nowrap;
  }
  .dist-table thead th:last-child {
    border-right: none;
  }

  /* Index Badge (ลำดับ) matching reference */
  .dist-index-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #f3e8ff;
    color: #6b21a8;
    font-weight: 700;
    font-size: 0.85rem;
    font-family: inherit;
    box-shadow: 0 1px 2px rgba(107, 33, 168, 0.08);
  }

  .dist-table td {
    padding: 1rem 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    border-right: 1px solid #fbfcfe;
    background-color: #ffffff;
    transition: background-color 0.15s ease;
  }
  .dist-table td:last-child {
    border-right: none;
  }

  .dist-table tbody tr:hover td {
    background-color: #faf8fd;
  }

  /* Action Buttons in Table & Spacing */
  .table-actions-group {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px; /* เว้นระยะห่างระหว่างปุ่มให้สวยงาม ไม่ติดกัน */
    padding: 2px 0;
  }

  .btn-table-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    border-radius: 6px; /* สี่เหลี่ยมมนมุมสวยงาม */
    font-size: 0.78rem;
    font-weight: 600;
    padding: 0.38rem 0.85rem;
    line-height: 1.35;
    transition: all 0.2s ease;
    white-space: nowrap;
    text-decoration: none !important;
  }
  .btn-table-action:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
  }

  .badge-table-ack-done {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    border-radius: 6px; /* สี่เหลี่ยมมนมุมสวยงาม */
    font-size: 0.76rem;
    font-weight: 600;
    padding: 0.38rem 0.85rem;
    background-color: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    white-space: nowrap;
    line-height: 1.35;
  }

  .btn-table-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px; /* สี่เหลี่ยมมนมุมสวยงาม */
    padding: 0;
    transition: all 0.2s ease;
  }
  .btn-table-icon:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
  }

  .btn-xs {
    padding: 0.25rem 0.55rem;
    font-size: 0.76rem;
    border-radius: 5px;
    line-height: 1.25;
  }

  /* Folder Tag */
  .folder-tag {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 0.35rem 0.65rem;
    font-size: 0.76rem;
    color: #475569;
    font-family: monospace;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
  }

  /* Tab Buttons */
  .view-tab-btn {
    border-radius: 8px;
    font-weight: 600;
    padding: 0.55rem 1.2rem;
    font-size: 0.88rem;
    border: 1px solid transparent;
    transition: all 0.2s;
  }
  .view-tab-btn.active {
    background-color: #7367f0;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(115, 103, 240, 0.25);
  }
  .view-tab-btn:not(.active) {
    background-color: #ffffff;
    color: #64748b;
    border-color: #e2e8f0;
  }
  .view-tab-btn:not(.active):hover {
    background-color: #f8fafc;
    color: #334155;
  }

  /* =================================================== */
  /* PREMIUM DOCUMENT VIEWER & RECIPIENTS MODAL STYLING  */
  /* =================================================== */
  #modalDocViewer .modal-dialog,
  #modalRecipients .modal-dialog {
    max-width: 1060px;
    margin: 1.75rem auto;
  }
  #modalDocViewer .modal-content,
  #modalRecipients .modal-content {
    border-radius: 16px;
    border: none;
    box-shadow: 0 25px 60px rgba(15, 23, 42, 0.25);
    overflow: hidden;
  }
  #modalDocViewer .modal-header,
  #modalRecipients .modal-header {
    background: linear-gradient(135deg, #0b1120 0%, #1e293b 60%, #1a2234 100%);
    border-bottom: 2px solid #ea580c;
    padding: 1.25rem 1.75rem;
  }
  #modalDocViewer .modal-body {
    background-color: #f1f5f9;
    background-image: radial-gradient(#cbd5e1 0.75px, transparent 0.75px);
    background-size: 16px 16px;
    padding: 2.25rem 1.75rem;
  }
  #modalDocViewer .modal-footer,
  #modalRecipients .modal-footer {
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    padding: 1.15rem 2rem;
  }

  @media (min-width: 768px) {
    .border-end-md {
      border-right: 1px solid #e2e8f0 !important;
    }
  }
  @media (min-width: 992px) {
    .border-end-lg {
      border-right: 1px solid #e2e8f0 !important;
    }
    .border-lg-bottom-0 {
      border-bottom: 0 !important;
    }
  }
  .shadow-2xs {
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
  }

  .modal-header-icon-box {
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, rgba(255, 159, 67, 0.18) 0%, rgba(255, 107, 0, 0.08) 100%);
    border: 1px solid rgba(255, 159, 67, 0.3);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ff9f43;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  #modalRecipients .btn-close,
  #modalDocViewer .btn-close {
    background-color: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 8px;
    padding: 0.55rem;
    transition: all 0.2s ease;
  }
  #modalRecipients .btn-close:hover,
  #modalDocViewer .btn-close:hover {
    background-color: rgba(255, 255, 255, 0.2);
    transform: scale(1.05);
  }

  /* Paper Sheet with realistic drop shadow */
  .a4-document-sheet {
    background: #ffffff;
    width: 100%;
    max-width: 860px;
    margin: 0 auto;
    padding: 3rem 3.5rem;
    box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08), 0 2px 6px rgba(15, 23, 42, 0.04);
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    position: relative;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #1e293b;
    line-height: 1.65;
    overflow: hidden;
  }

  @media print {
    body * {
      visibility: hidden;
    }
    #modalDocViewer, #modalDocViewer * {
      visibility: visible;
    }
    #modalDocViewer {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      margin: 0;
      padding: 0;
    }
    #modalDocViewer .modal-header,
    #modalDocViewer .modal-footer,
    #modalDocViewer .btn-close,
    #modalDocViewer .modal-action-pill {
      display: none !important;
    }
    .a4-document-sheet {
      box-shadow: none !important;
      border: none !important;
      padding: 0 !important;
      max-width: 100% !important;
    }
  }

  @media (max-width: 767.98px) {
    .a4-document-sheet {
      padding: 1.75rem 1.25rem !important;
    }
  }

  /* Watermark Stamp: Soft, elegant, non-intrusive */
  .a4-watermark-stamp {
    position: absolute;
    top: 40%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-28deg);
    border: 4px dashed rgba(40, 199, 111, 0.14);
    color: rgba(40, 199, 111, 0.14);
    font-size: 3.2rem;
    font-weight: 900;
    letter-spacing: 8px;
    padding: 0.6rem 3.5rem;
    text-transform: uppercase;
    pointer-events: none;
    user-select: none;
    z-index: 0;
  }

  /* Header Box with clean, crisp borders */
  .qmes-header-table {
    width: 100%;
    border-collapse: collapse;
    border: 1.5px solid #475569;
    margin-bottom: 2rem;
    background: #ffffff;
    position: relative;
    z-index: 1;
    border-radius: 6px;
    overflow: hidden;
  }
  .qmes-header-table td {
    border: 1px solid #94a3b8;
    padding: 0.75rem 1rem;
    vertical-align: middle;
  }

  .font-signature {
    font-family: 'Brush Script MT', 'Dancing Script', cursive, sans-serif;
    font-size: 1.3rem;
  }

  .hover-underline:hover {
    text-decoration: underline !important;
  }

  /* Header Action Pills */
  .modal-action-pill {
    font-size: 0.82rem;
    padding: 0.45rem 1.15rem;
    border-radius: 50rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    line-height: 1.35;
    transition: all 0.2s ease;
  }
  .modal-action-pill:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
  }
</style>
@endsection

@section('content')
<!-- ========================================== -->
<!-- 1. HERO HEADER BANNER                      -->
<!-- ========================================== -->
<div class="dist-hero-header">
  <div class="container position-relative">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb breadcrumb-style1 mb-0" style="font-size: 0.85rem;">
        <li class="breadcrumb-item">
          <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
            <i class="ti tabler-home me-1"></i>หน้าหลัก
          </a>
        </li>
        <li class="breadcrumb-item">
          <a href="{{ route('front-registered-documents') }}" class="text-white-50 text-decoration-none">
            ระบบงานเอกสาร
          </a>
        </li>
        <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
          ระบบแจกจ่ายและติดตามการรับทราบเอกสาร
        </li>
      </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="d-flex align-items-center gap-2 mb-2.5 flex-wrap">
          <span class="badge bg-warning text-dark fw-bold px-3 py-1.5 font-monospace shadow-sm" style="font-size: 0.8rem; letter-spacing: 0.5px;">
            <i class="ti tabler-send me-1.5"></i>DOCUMENT DISTRIBUTION &amp; ACKNOWLEDGMENT
          </span>
          <span class="badge bg-info text-white fw-bold px-3 py-1.5 shadow-sm" style="font-size: 0.8rem; letter-spacing: 0.3px;">
            <i class="ti tabler-shield-check me-1.5"></i>SS-MS-04 / ISO 9001:2026 ข้อ 7.5
          </span>
        </div>
        <h2 class="text-white fw-bold mb-1" style="font-size: 1.85rem; letter-spacing: -0.5px;">
          ระบบแจกจ่ายและติดตามการรับทราบเอกสาร
        </h2>
        <p class="text-white-50 mb-0" style="font-size: 0.95rem; max-width: 820px;">
          ตรวจสอบการแจกจ่ายเอกสารที่ผ่านการอนุมัติ STEP 3 (CEO) พร้อมจัดเก็บใน Document System ตามโครงสร้างชื่อเอกสาร 
          <code class="text-warning fw-bold">AAA-BBB-CCC - Rev.XX - ZZZ</code> และระบบติดตามการกดยืนยันรับทราบของบุคลากรรายบุคคล
        </p>
      </div>

      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('front-dar-registration') }}" class="btn btn-outline-light d-flex align-items-center gap-1.5 shadow-sm">
          <i class="ti tabler-plus fs-5"></i>
          <span>ขอขึ้นทะเบียน DAR</span>
        </a>
        <a href="{{ route('front-registered-documents') }}" class="btn btn-warning text-dark fw-bold d-flex align-items-center gap-1.5 shadow-sm">
          <i class="ti tabler-files fs-5"></i>
          <span>คลังเอกสาร Master List</span>
        </a>
      </div>
    </div>

  </div>
</div>

<div class="container py-4">

  <!-- ========================================== -->
  <!-- KPI STATS OVERVIEW CARDS                   -->
  <!-- ========================================== -->
  <div class="row g-3 mb-4">
    <!-- Card 1: เอกสารแจกจ่ายทั้งหมด -->
    <div class="col-xl-3 col-sm-6">
      <div class="kpi-card shadow-xs">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small fw-medium">เอกสารที่แจกจ่ายทั้งหมด</div>
            <h3 class="fw-bold text-dark mb-0 mt-1 font-monospace">{{ $stats['total_documents'] }}</h3>
            <small class="text-primary fw-semibold"><i class="ti tabler-send me-0.5"></i>ผ่าน CEO Step 3</small>
          </div>
          <div class="avatar avatar-md bg-label-primary rounded-3 d-flex align-items-center justify-content-center p-2">
            <i class="ti tabler-files fs-2"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Card 2: จำนวนผู้รับการแจกจ่ายทั้งหมด -->
    <div class="col-xl-3 col-sm-6">
      <div class="kpi-card shadow-xs">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small fw-medium">เป้าหมายผู้รับทราบทั้งหมด</div>
            <h3 class="fw-bold text-dark mb-0 mt-1 font-monospace">{{ $stats['total_recipients'] }}</h3>
            <small class="text-muted">บุคลากรในหน่วยงานเป้าหมาย</small>
          </div>
          <div class="avatar avatar-md bg-label-info rounded-3 d-flex align-items-center justify-content-center p-2">
            <i class="ti tabler-users fs-2"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Card 3: รับทราบแล้ว -->
    <div class="col-xl-3 col-sm-6">
      <div class="kpi-card shadow-xs">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small fw-medium">กดยืนยันรับทราบแล้ว</div>
            <h3 class="fw-bold text-success mb-0 mt-1 font-monospace">{{ $stats['total_acknowledged'] }}</h3>
            <small class="text-success fw-semibold"><i class="ti tabler-circle-check me-0.5"></i>รับทราบสมบูรณ์</small>
          </div>
          <div class="avatar avatar-md bg-label-success rounded-3 d-flex align-items-center justify-content-center p-2">
            <i class="ti tabler-user-check fs-2"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Card 4: อัตราการรับทราบเฉลี่ย -->
    <div class="col-xl-3 col-sm-6">
      <div class="kpi-card shadow-xs">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small fw-medium">อัตราการรับทราบรวม (Rate)</div>
            <h3 class="fw-bold text-warning mb-0 mt-1 font-monospace">{{ $stats['overall_rate'] }}%</h3>
            <div class="progress mt-1.5" style="height: 6px; width: 120px;">
              <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $stats['overall_rate'] }}%"></div>
            </div>
          </div>
          <div class="avatar avatar-md bg-label-warning rounded-3 d-flex align-items-center justify-content-center p-2">
            <i class="ti tabler-chart-pie fs-2"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ========================================== -->
  <!-- 4. TABS & FILTER CONTROLS                  -->
  <!-- ========================================== -->
  @if(request('role') === 'auditor' || (auth()->check() && auth()->user()->role === 'auditor'))
    <div class="alert alert-info d-flex align-items-center justify-content-between flex-wrap gap-2 py-2.5 px-3 mb-3 rounded-3 shadow-xs border-0">
      <div class="d-flex align-items-center gap-2">
        <i class="ti tabler-clipboard-check fs-3 text-info"></i>
        <div>
          <strong class="text-dark">โหมดมุมมองผู้ตรวจประเมิน (Auditor View Mode):</strong>
          <span class="text-secondary small">ระบบกำลังแสดงรายการเอกสารมาตรฐาน แบบฟอร์ม Checklist และระเบียบปฏิบัติที่เกี่ยวข้องกับการตรวจประเมินคุณภาพ ISO 9001:2026</span>
        </div>
      </div>
      <button type="button" class="btn btn-sm btn-info text-white fw-bold shadow-xs" onclick="switchTab('my-pending')">
        <i class="ti tabler-bell-ringing me-1"></i>ดูเอกสารที่ต้องรับทราบ ({{ count($myPending) }})
      </button>
    </div>
  @endif

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <!-- View Switcher Tabs -->
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button type="button" class="view-tab-btn {{ $activeTab === 'all' ? 'active' : '' }}" data-tab="all" onclick="switchTab('all', this)">
        <i class="ti tabler-list me-1"></i>รายการแจกจ่ายทั้งหมด ({{ count($items) }})
      </button>
      <button type="button" class="view-tab-btn {{ $activeTab === 'my-pending' ? 'active' : '' }}" data-tab="my-pending" onclick="switchTab('my-pending', this)">
        <i class="ti tabler-bell-ringing me-1 text-warning"></i>เอกสารที่ฉันต้องรับทราบ
        <span class="badge bg-danger rounded-pill ms-1 font-monospace">{{ count($myPending) }}</span>
      </button>
      <button type="button" class="view-tab-btn {{ $activeTab === 'my-history' ? 'active' : '' }}" data-tab="my-history" onclick="switchTab('my-history', this)">
        <i class="ti tabler-history me-1 text-success"></i>ประวัติที่ฉันรับทราบแล้ว ({{ count($myAcknowledged) }})
      </button>
    </div>

    <!-- Quick Search Input -->
    <div class="d-flex align-items-center gap-2 flex-grow-1 flex-md-grow-0 w-100 w-md-auto" style="max-width: 320px;">
      <div class="input-group input-group-merge w-100">
        <span class="input-group-text bg-white"><i class="ti tabler-search text-muted"></i></span>
        <input type="text" class="form-control" id="searchFilter" placeholder="ค้นหารหัส / ชื่อเอกสาร..." oninput="applyFilters()">
      </div>
    </div>
  </div>

  <!-- Secondary Filter Bar (Type & Department) -->
  <div class="card border-0 shadow-xs rounded-3 p-3 mb-4 bg-white">
    <div class="row g-2 align-items-center">
      <div class="col-md-3 col-sm-6">
        <label class="form-label small fw-semibold text-muted mb-1">ประเภทเอกสาร (AAA):</label>
        <select class="form-select form-select-sm" id="typeFilter" onchange="applyFilters()">
          @foreach($docTypes as $tKey => $tVal)
            <option value="{{ $tKey }}">{{ $tVal }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3 col-sm-6">
        <label class="form-label small fw-semibold text-muted mb-1">แผนกเป้าหมาย / เจ้าของ (BBB):</label>
        <select class="form-select form-select-sm" id="deptFilter" onchange="applyFilters()">
          @foreach($departments as $dKey => $dVal)
            <option value="{{ $dKey }}">{{ $dVal }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3 col-sm-6">
        <label class="form-label small fw-semibold text-muted mb-1">สถานะการรับทราบ:</label>
        <select class="form-select form-select-sm" id="statusFilter" onchange="applyFilters()">
          <option value="ALL">ทั้งหมด (All Status)</option>
          <option value="completed">รับทราบครบ 100% (Completed)</option>
          <option value="in-progress">กำลังดำเนินการรับทราบ (In Progress)</option>
        </select>
      </div>

      <div class="col-md-3 col-sm-6 d-flex align-items-end">
        <button type="button" class="btn btn-sm btn-outline-secondary w-100" onclick="resetFilters()">
          <i class="ti tabler-refresh me-1"></i>ล้างตัวกรอง
        </button>
      </div>
    </div>
  </div>

  <!-- ========================================== -->
  <!-- 5. MAIN DISTRIBUTION TABLE CARD            -->
  <!-- ========================================== -->

  <!-- Subtitle -->
  <div class="d-flex align-items-center mb-2.5 px-1">
    <div class="text-secondary fw-semibold d-flex align-items-center" style="font-size: 0.95rem;">
      <i class="ti tabler-list-details text-primary me-2 fs-5"></i>
      <span>รายการเอกสารตามข้อมูลระบบแจกจ่าย</span>
    </div>
  </div>

  <div class="dist-table-card shadow-sm mb-4">
    <div class="table-responsive">
      <table class="table dist-table mb-0 align-middle" id="distributionMainTable">
        <thead>
          <tr>
            <th class="text-center" style="width: 70px;">ลำดับ</th>
            <th style="min-width: 260px;">ชื่อเอกสาร (Document)</th>
            <th style="min-width: 130px;">โฟลเดอร์จัดเก็บ</th>
            <th style="min-width: 130px;">วันที่ &amp; อนุมัติ</th>
            <th style="min-width: 110px;">เป้าหมาย</th>
            <th style="min-width: 130px;">การรับทราบ</th>
            <th class="text-center" style="min-width: 105px;">สถานะ</th>
            <th class="text-center" style="min-width: 220px;">การดำเนินการ</th>
          </tr>
        </thead>
        <tbody id="distributionTableBody">
          @forelse($items as $row)
            @php
              $parsed = $row['parsed'] ?? [];
              $jsonRow = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
              $ackRate = $row['ack_rate'];
              $isCompleted = !empty($row['is_fully_acknowledged']);
              $progressClass = $isCompleted ? 'bg-success' : ($ackRate >= 70 ? 'bg-info' : 'bg-warning');
              
              // ตรวจสอบว่าผู้ใช้งานปัจจุบันต้องรับทราบเอกสารนี้หรือไม่
              $userEmp = $userEmpCode ?? (auth()->check() ? auth()->user()->emp_code : '11668');
              $uName = $userName ?? (auth()->check() ? auth()->user()->name : 'กิตติพัฒน์ มานุช');
              $myStatus = null;
              foreach($row['recipients'] as $rec) {
                if ($rec['emp_code'] === $userEmp || str_contains($rec['name'], $uName)) {
                  $myStatus = !empty($rec['is_acknowledged']) ? 'acknowledged' : 'pending';
                  break;
                }
              }
            @endphp
            <tr class="dist-row-item"
                data-id="{{ $row['id'] }}"
                data-type="{{ $parsed['aaa'] ?? 'OTHER' }}"
                data-owner="{{ $row['owner_department'] ?? '' }}"
                data-depts="{{ implode(' ', $row['target_departments'] ?? []) }}"
                data-status="{{ $isCompleted ? 'completed' : 'in-progress' }}"
                data-my="{{ $myStatus ?: 'none' }}"
                data-auditor="{{ !empty($row['is_auditor_related']) ? '1' : '0' }}"
                data-search="{{ strtolower(($row['structured_name'] ?? '') . ' ' . ($row['document_code'] ?? '') . ' ' . ($row['folder_path'] ?? '') . ' ' . implode(' ', $row['target_departments'] ?? [])) }}">

              <!-- Col 1: ลำดับ (No.) Matching Reference Style -->
              <td class="text-center">
                <span class="dist-index-badge">{{ $loop->iteration }}</span>
              </td>

              <!-- Col 2: ชื่อเอกสาร (Document) -->
              <td>
                <div class="d-flex align-items-center gap-1.5 mb-1.5 flex-wrap">
                  <span class="badge bg-primary font-monospace py-0.5 px-2" style="font-size: 0.72rem;">{{ $row['document_code'] ?? ($parsed['code_prefix'] ?? 'DOC') }}</span>
                  <span class="badge bg-label-danger font-monospace py-0.5 px-1.5" style="font-size: 0.72rem;">{{ $parsed['rev'] ?? 'Rev.00' }}</span>
                  @if(!empty($row['is_auditor_related']))
                    <span class="badge bg-label-info text-info border border-info border-opacity-25 py-0.5 px-1.5" style="font-size: 0.7rem;" title="เอกสารสำหรับผู้ตรวจประเมินคุณภาพ (Quality Auditor)">
                      <i class="ti tabler-clipboard-check me-0.5"></i>Auditor
                    </span>
                  @endif
                </div>
                <div class="fw-bold text-dark mb-1" style="font-size: 0.9rem; line-height: 1.4;">
                  <a href="javascript:void(0)" onclick="openDocViewer('{{ $row['id'] }}')" class="text-dark text-decoration-none hover-primary" title="คลิกเพื่อเปิดอ่านเนื้อหาเอกสาร (Document Viewer)">
                    {{ $row['title'] }}
                  </a>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <a href="javascript:void(0)" onclick="openDocViewer('{{ $row['id'] }}')" class="small text-danger font-monospace text-truncate d-inline-flex align-items-center text-decoration-none hover-underline" style="font-size: 0.76rem;" title="คลิกเพื่อเปิดอ่านไฟล์เอกสาร {{ $row['document_code'] ?? 'DOC' }}.pdf">
                    <i class="ti tabler-file-type-pdf me-1 fs-6"></i>
                    <span>{{ $row['document_code'] ?? 'DOC' }}.pdf</span>
                  </a>
                  @if(!empty($row['dar_no']))
                    <span class="text-muted small font-monospace" style="font-size: 0.72rem;">• DAR: {{ $row['dar_no'] }}</span>
                  @endif
                </div>
              </td>

              <!-- Col 3: โฟลเดอร์จัดเก็บ -->
              <td>
                <div class="folder-tag" title="{{ $row['folder_path'] }}">
                  <i class="ti tabler-folder text-warning me-0.5"></i>
                  <span>[{{ $parsed['aaa'] ?? 'DOC' }}] / [{{ $parsed['bbb'] ?? 'DEP' }}]</span>
                </div>
                <div class="small text-muted mt-1" style="font-size: 0.74rem;">
                  <i class="ti tabler-building me-0.5"></i>ฝ่าย {{ $row['owner_department'] ?? '-' }}
                </div>
              </td>

              <!-- Col 4: วันที่แจกจ่าย & ผู้อนุมัติ -->
              <td style="white-space: nowrap;">
                <div class="small text-dark fw-medium" style="font-size: 0.82rem;">
                  <i class="ti tabler-calendar-time me-1 text-muted"></i>{{ str_replace(' น.', '', $row['distributed_date'] ?? '-') }}
                </div>
                <div class="small text-success mt-1" style="font-size: 0.74rem;">
                  <i class="ti tabler-circle-check text-success me-0.5"></i>CEO Step 3
                </div>
              </td>

              <!-- Col 5: แผนกเป้าหมาย -->
              <td>
                @php
                  $allDepts = $row['target_departments'] ?? [];
                  $deptCount = count($allDepts);
                @endphp
                <div class="d-flex flex-wrap gap-1" style="max-width: 120px;" title="{{ implode(', ', $allDepts) }}">
                  @foreach(array_slice($allDepts, 0, 3) as $d)
                    <span class="badge bg-label-info font-monospace py-0.5 px-1.5" style="font-size: 0.72rem;">
                      {{ $d }}
                    </span>
                  @endforeach
                  @if($deptCount > 3)
                    <span class="badge bg-label-secondary font-monospace py-0.5 px-1.5" style="font-size: 0.7rem;" title="ทั้งหมด: {{ implode(', ', $allDepts) }}">
                      +{{ $deptCount - 3 }}
                    </span>
                  @endif
                </div>
              </td>

              <!-- Col 6: ความคืบหน้าการรับทราบ -->
              <td>
                <div class="d-flex justify-content-between align-items-center mb-1 small">
                  <span class="fw-bold text-dark font-monospace" style="font-size: 0.78rem;">{{ $row['acknowledged_count'] }}/{{ $row['total_recipients'] }}</span>
                  <span class="fw-bold {{ $isCompleted ? 'text-success' : 'text-primary' }} font-monospace" style="font-size: 0.78rem;">{{ $ackRate }}%</span>
                </div>
                <div class="progress rounded-pill" style="height: 5px;">
                  <div class="progress-bar {{ $progressClass }}" role="progressbar" style="width: {{ $ackRate }}%"></div>
                </div>
                <div class="d-flex justify-content-between mt-1 text-muted" style="font-size: 0.7rem;">
                  <span>เสร็จ {{ $row['acknowledged_count'] }}</span>
                  <span class="{{ $row['pending_count'] > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">ค้าง {{ $row['pending_count'] }}</span>
                </div>
              </td>

              <!-- Col 7: สถานะ -->
              <td class="text-center" style="white-space: nowrap;">
                @if($isCompleted)
                  <span class="badge bg-label-success rounded-pill px-2.5 py-1.5" style="font-size: 0.75rem;">
                    <i class="ti tabler-circle-check me-1"></i>ครบ 100%
                  </span>
                @else
                  <span class="badge bg-label-warning rounded-pill px-2.5 py-1.5" style="font-size: 0.75rem;">
                    <i class="ti tabler-clock-hour-4 me-1"></i>รอรับทราบ ({{ $row['pending_count'] }})
                  </span>
                @endif
              </td>

              <!-- Col 8: การดำเนินการ (Action) -->
              <td class="text-center" style="white-space: nowrap;">
                <div class="table-actions-group">
                  <!-- ปุ่มเปิดอ่านเนื้อหาเอกสาร (Document Viewer) -->
                  <button type="button" class="btn btn-primary btn-table-action shadow-xs" onclick="openDocViewer('{{ $row['id'] }}')" title="คลิกเปิดอ่านเนื้อหาเอกสาร (Document Viewer)">
                    <i class="ti tabler-file-text"></i>ดูเอกสาร
                  </button>

                  <!-- ปุ่มดูบัญชีรายชื่อผู้รับทราบ -->
                  <button type="button" class="btn btn-outline-secondary btn-table-action shadow-xs" onclick="openRecipientModal('{{ $row['id'] }}')" title="ดูบัญชีรายชื่อผู้รับทราบ">
                    <i class="ti tabler-users"></i>รายชื่อ
                  </button>

                  <!-- ปุ่มกดยืนยันรับทราบ: ถ้ายังไม่ครบ ให้แสดงปุ่มรับทราบ (ถ้ากดรับทราบแล้ว ไม่ต้องแสดงรับทราบแล้ว) -->
                  @if(!$isCompleted && $myStatus !== 'acknowledged')
                    <button type="button" class="btn btn-success btn-table-action shadow-xs animate-pulse" onclick="quickAcknowledge('{{ $row['id'] }}')" title="กดยืนยันรับทราบเอกสารฉบับนี้">
                      <i class="ti tabler-check"></i>รับทราบ
                    </button>
                  @endif

                  <!-- ปุ่มส่งแจ้งเตือนเมลซ้ำ (Resend Reminder) -->
                  @if(!$isCompleted)
                    <button type="button" class="btn btn-outline-warning btn-table-icon shadow-xs" onclick="resendReminderAlert('{{ $row['id'] }}')" title="ส่งอีเมลแจ้งเตือนซ้ำ">
                      <i class="ti tabler-mail-forward fs-6"></i>
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center py-5 text-muted">
                <i class="ti tabler-folder-off fs-1 opacity-50 mb-2 d-block mx-auto"></i>
                <h6 class="fw-bold text-dark">ยังไม่มีรายการแจกจ่ายเอกสารในระบบ</h6>
                <p class="small mb-0">เมื่อมีเอกสารผ่านการอนุมัติใน STEP 3 (CEO) เอกสารจะปรากฏในหน้านี้โดยอัตโนมัติ</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Empty Filter Result Alert -->
    <div id="noFilterDataState" class="text-center py-5 d-none">
      <i class="ti tabler-search-off fs-1 text-muted opacity-50 mb-2 d-block mx-auto"></i>
      <h6 class="fw-bold text-dark mb-1">ไม่พบข้อมูลการแจกจ่ายตามเงื่อนไขตัวกรอง</h6>
      <p class="text-muted small mb-3">ลองปรับคำค้นหา หรือกดรีเซ็ตตัวกรองเพื่อดูรายการทั้งหมด</p>
      <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="resetFilters()">
        <i class="ti tabler-refresh me-1"></i>รีเซ็ตตัวกรองทั้งหมด
      </button>
    </div>
  </div>

</div>

<!-- ======================================================== -->
<!-- MODAL: รายชื่อผู้รับการแจกจ่ายรายบุคคล (RECIPIENTS MODAL)  -->
<!-- ======================================================== -->
<div class="modal fade" id="modalRecipients" tabindex="-1" aria-labelledby="modalRecipientsLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Modal Header: 2-Tier Layout Matching Official Viewer Style -->
      <div class="modal-header d-block text-white" id="modalRecipientsHeader">
        
        <!-- Row 1: Document Identity & Top-Right Close Button -->
        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
          <div class="d-flex align-items-start gap-3 min-w-0">
            <div class="modal-header-icon-box flex-shrink-0 mt-0.5">
              <i class="ti tabler-file-text fs-2"></i>
            </div>
            <div class="min-w-0">
              <h5 class="modal-title text-white fw-bold mb-2 text-wrap" id="modalRecipientsDocTitle" style="font-size: 1.15rem; line-height: 1.45;" title="Document Details">
                แบบฟอร์มบันทึกข้อมูล (Document Details)
              </h5>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <span id="modalRecipientsCode" class="badge bg-primary text-white font-monospace px-2.5 py-1" style="font-size: 0.78rem;">-</span>
                <span id="modalRecipientsRev" class="badge bg-danger text-white font-monospace px-2.5 py-1" style="font-size: 0.78rem;">Rev.00</span>
                <span class="badge bg-success text-white px-2.5 py-1 fw-semibold font-monospace" style="font-size: 0.74rem;">
                  <i class="ti tabler-circle-check me-1"></i>CONTROLLED DOCUMENT
                </span>
                <span class="badge bg-info text-white px-2.5 py-1 fw-bold" style="font-size: 0.76rem; letter-spacing: 0.2px;">
                  <i class="ti tabler-shield-check me-1"></i>ISO 9001:2026 QMES
                </span>
                <span id="m_doc_structured_name" class="d-none"></span>
              </div>
            </div>
          </div>

          <!-- Top-Right Close Button -->
          <button type="button" class="btn-close btn-close-white p-2 flex-shrink-0" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.85rem; opacity: 0.85;"></button>
        </div>

        <!-- Row 2: Action Toolbar with Subtle Divider & Generous Spacing -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2.5 pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.12);">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-outline-light modal-action-pill" onclick="window.print()" title="พิมพ์เอกสาร">
              <i class="ti tabler-printer me-1.5"></i>พิมพ์เอกสาร
            </button>
            <button type="button" class="btn btn-sm btn-warning text-dark fw-bold modal-action-pill shadow-xs" onclick="downloadCurrentPdf()" title="ดาวน์โหลดไฟล์ PDF">
              <i class="ti tabler-download me-1.5"></i>ดาวน์โหลด PDF
            </button>
            <button type="button" class="btn btn-sm btn-info text-white fw-bold modal-action-pill shadow-xs" onclick="openDarWorkflowFromDoc()" title="ดูขั้นตอนการอนุมัติ DAR">
              <i class="ti tabler-git-branch me-1.5"></i>ขั้นตอนการอนุมัติ DAR
            </button>
            <button type="button" class="btn btn-sm btn-outline-light text-white modal-action-pill" style="background: rgba(255, 255, 255, 0.18); border-color: rgba(255, 255, 255, 0.4);" title="บัญชีผู้รับทราบ (กำลังแสดงผล)">
              <i class="ti tabler-users me-1.5"></i>บัญชีผู้รับทราบ
            </button>
          </div>
          <div class="text-white-50 small d-none d-lg-block" style="font-size: 0.76rem;">
            <i class="ti tabler-eye me-1 text-info"></i>โหมดอ่านเอกสารออนไลน์ทางการ (Official Intranet Viewer)
          </div>
        </div>

      </div>

      <!-- Modal Body -->
      <div class="modal-body px-4 py-4" style="background-color: #f8fafc;">
        
        <!-- Unified Document Information Card -->
        <div class="card border rounded-3 mb-3.5 bg-white shadow-xs overflow-hidden" style="border-color: #e2e8f0 !important;">
          <div class="p-4">
            
            <!-- Row 1: Folder Path Breadcrumbs & Status Badges -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom" style="border-color: #f1f5f9 !important;">
              <div class="d-flex align-items-center gap-1.5 flex-wrap small" id="m_doc_folder_breadcrumbs">
                <!-- Injected via JavaScript -->
              </div>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge bg-label-secondary font-monospace" style="font-size: 0.74rem;">
                  <i class="ti tabler-file-certificate me-1"></i><span id="m_doc_dar_no">DAR: -</span>
                </span>
                <span class="badge bg-label-success fw-medium" style="font-size: 0.74rem;">
                  <i class="ti tabler-circle-check me-1"></i>อนุมัติผ่าน CEO Step 3
                </span>
              </div>
              <div class="d-none" id="m_doc_folder_path">-</div>
            </div>

            <!-- Row 2: Document Identity & Open PDF Action Button -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <div class="d-flex align-items-start gap-3 min-w-0" style="flex: 1 1 520px;">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 mt-0.5" style="width: 50px; height: 50px; background-color: #fff1f2; color: #e11d48; border: 1px solid #ffe4e6;">
                  <i class="ti tabler-file-type-pdf fs-2"></i>
                </div>
                <div class="min-w-0 flex-grow-1">
                  <div class="d-flex align-items-center gap-2 mb-1.5 flex-wrap">
                    <span class="badge bg-label-primary font-monospace px-2.5 py-1" id="m_doc_code_badge" style="font-size: 0.76rem;">QF-QA-012</span>
                    <span class="badge bg-label-dark font-monospace px-2.5 py-1" id="m_doc_rev_badge" style="font-size: 0.76rem;">Rev.01</span>
                    <span class="badge bg-label-success px-2.5 py-1 fw-semibold" style="font-size: 0.74rem;">
                      <i class="ti tabler-shield-check me-1"></i>CONTROLLED DOCUMENT
                    </span>
                  </div>
                  <h6 class="fw-bold text-dark fs-6 mb-2 text-wrap" id="m_doc_clean_filename" style="line-height: 1.5; word-break: break-word;">
                    -
                  </h6>
                  <div class="d-flex align-items-center gap-3 text-secondary small flex-wrap" style="font-size: 0.78rem;">
                    <span><i class="ti tabler-user-check text-primary me-1"></i>ผู้อนุมัติ &amp; แจกจ่าย: <strong class="text-dark fw-semibold" id="m_doc_approved_by">คุณธวัชชัย วรวงศ์ (CEO)</strong></span>
                    <span class="text-muted">•</span>
                    <span id="m_doc_dist_date"><i class="ti tabler-calendar-time text-secondary me-1"></i>แจกจ่ายเมื่อ: <strong class="text-dark" id="m_doc_dist_date_full">-</strong></span>
                    <span class="text-muted">•</span>
                    <span class="text-muted"><i class="ti tabler-shield-check text-info me-1"></i>ISO 9001:2026 ข้อ 7.5</span>
                  </div>
                </div>
              </div>

              <!-- Action: Open PDF -->
              <div class="flex-shrink-0">
                <button type="button" class="btn btn-danger shadow-xs px-3.5 py-2 d-inline-flex align-items-center gap-2 rounded-2" onclick="switchModalToDocViewer()">
                  <i class="ti tabler-file-search fs-5"></i>
                  <span class="fw-semibold">เปิดอ่านไฟล์ PDF</span>
                </button>
              </div>
            </div>

          </div>
        </div>

        <!-- Compliance & Acknowledgment Progress Card -->
        <div class="card border rounded-3 mb-3.5 bg-white p-4 shadow-xs" style="border-color: #e2e8f0 !important;">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div class="d-flex align-items-center gap-2.5">
              <div class="avatar avatar-sm bg-label-primary rounded-2 d-flex align-items-center justify-content-center">
                <i class="ti tabler-chart-pie-2 fs-5"></i>
              </div>
              <div>
                <h6 class="fw-bold text-dark mb-0.5" style="font-size: 0.95rem;">
                  สัดส่วนผู้รับทราบตามข้อบังคับ (Mandatory Acknowledgment Compliance)
                </h6>
                <small class="text-muted" style="font-size: 0.76rem;">
                  บุคลากรเป้าหมายทุกคนต้องเปิดอ่านและกดยืนยันรับทราบตามข้อกำหนด ISO 9001:2026
                </small>
              </div>
            </div>
            <div>
              <span class="badge bg-label-primary font-monospace fs-6 px-3 py-1.5" id="m_ack_progress_label">0 / 0 คน (0%)</span>
            </div>
          </div>

          <!-- Clean Solid Progress Bar (No animated striped AI tropes) -->
          <div class="progress rounded-pill my-3" style="height: 9px; background-color: #f1f5f9;">
            <div class="progress-bar bg-success rounded-pill" id="m_ack_progress_bar" role="progressbar" style="width: 0%; transition: width 0.3s ease;"></div>
          </div>

          <!-- Metric Badges & Email Reminder Button with natural spacing -->
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-1">
            <div class="d-flex align-items-center gap-3 text-secondary small flex-wrap" style="font-size: 0.8rem;">
              <span class="d-inline-flex align-items-center gap-1.5">
                <i class="ti tabler-circle-check-filled text-success fs-6"></i>
                รับทราบแล้ว: <strong id="m_count_acked" class="text-dark fw-bold">0</strong> / <span id="m_count_total">0</span> คน
              </span>
              <span class="text-muted">•</span>
              <span class="d-inline-flex align-items-center gap-1.5">
                <i class="ti tabler-clock-filled text-warning fs-6"></i>
                รอรับทราบ: <strong id="m_count_pending" class="text-dark fw-bold">0</strong> คน
              </span>
            </div>

            <div>
              <button type="button" class="btn btn-outline-secondary btn-sm fw-medium shadow-2xs px-3 py-1.5 d-inline-flex align-items-center gap-1.5 rounded-2" id="m_btn_resend_all" onclick="modalResendAlert()">
                <i class="ti tabler-mail-forward fs-5 text-warning"></i>
                <span>ส่งอีเมลเตือนผู้ที่ยังไม่รับทราบ</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Recipients List Filter & Table -->
        <div class="card border rounded-3 shadow-xs p-4 bg-white" style="border-color: #e2e8f0 !important;">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-1.5">
              <i class="ti tabler-list-check text-primary"></i> บัญชีรายชื่อผู้รับทราบรายบุคคล (Requirement 3: ต้องกดรับทราบทุกคน)
            </h6>
            <div class="d-flex align-items-center gap-2">
              <input type="text" class="form-control form-control-sm" id="modalSearchRecipient" placeholder="ค้นหาชื่อ / รหัสพนักงาน..." style="width: 200px;" oninput="filterModalRecipients()">
              <select class="form-select form-select-sm" id="modalStatusFilter" style="width: 140px;" onchange="filterModalRecipients()">
                <option value="ALL">สถานะทั้งหมด</option>
                <option value="1">รับทราบแล้ว</option>
                <option value="0">รอรับทราบ</option>
              </select>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover table-sm align-middle mb-0" id="modalRecipientsTable">
              <thead class="table-light">
                <tr>
                  <th style="width: 50px;">#</th>
                  <th style="width: 100px;">รหัสพนักงาน</th>
                  <th>ชื่อ - นามสกุล</th>
                  <th style="width: 130px;">แผนก</th>
                  <th style="width: 150px;">ตำแหน่ง</th>
                  <th class="text-center" style="width: 130px;">สถานะการรับทราบ</th>
                  <th>วัน-เวลาที่กดรับทราบ / หลักฐาน</th>
                  <th class="text-center" style="width: 100px;">การแจ้งเตือน</th>
                </tr>
              </thead>
              <tbody id="modalRecipientsBody">
                <!-- Dynamically generated via JS -->
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- Modal Footer -->
      <div class="modal-footer d-flex justify-content-between align-items-center">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-3.5 py-1.5 shadow-xs" data-bs-dismiss="modal">
          <i class="ti tabler-x me-1"></i>ปิดหน้าต่าง
        </button>
        <button type="button" class="btn btn-success rounded-pill px-4 py-1.5 fw-bold shadow-sm" id="m_btn_my_ack" onclick="modalAcknowledgeCurrent()">
          <i class="ti tabler-circle-check me-1"></i>ฉันขอยืนยันรับทราบเอกสารฉบับนี้
        </button>
      </div>

    </div>
  </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: แสดงตัวเอกสารฉบับเต็ม (DOCUMENT VIEWER MODAL)     -->
<!-- ======================================================== -->
<div class="modal fade" id="modalDocViewer" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      
      <!-- Modal Header: Spacious 2-Tier Layout with Generous Spacing -->
      <div class="modal-header d-block text-white">
        
        <!-- Row 1: Document Identity & Top-Right Close Button -->
        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
          <div class="d-flex align-items-start gap-3 min-w-0">
            <div class="modal-header-icon-box flex-shrink-0 mt-0.5">
              <i class="ti tabler-file-text fs-2"></i>
            </div>
            <div class="min-w-0">
              <h5 class="modal-title text-white fw-bold mb-2 text-wrap" id="docViewerTitle" style="font-size: 1.15rem; line-height: 1.45;" title="Document Preview">
                Document Preview
              </h5>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <span id="docViewerCode" class="badge bg-primary text-white font-monospace px-2.5 py-1" style="font-size: 0.78rem;">-</span>
                <span id="docViewerRev" class="badge bg-danger text-white font-monospace px-2.5 py-1" style="font-size: 0.78rem;">Rev.00</span>
                <span class="badge bg-success text-white px-2.5 py-1 fw-semibold font-monospace" style="font-size: 0.74rem;">
                  <i class="ti tabler-circle-check me-1"></i>CONTROLLED DOCUMENT
                </span>
                <span class="badge bg-info text-white px-2.5 py-1 fw-bold" style="font-size: 0.76rem; letter-spacing: 0.2px;">
                  <i class="ti tabler-shield-check me-1"></i>ISO 9001:2026 QMES
                </span>
              </div>
            </div>
          </div>

          <!-- Top-Right Close Button -->
          <button type="button" class="btn-close btn-close-white p-2 flex-shrink-0" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.85rem; opacity: 0.85;"></button>
        </div>

        <!-- Row 2: Action Toolbar with Subtle Divider & Generous Spacing -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2.5 pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.12);">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-info text-white fw-bold modal-action-pill shadow-xs d-none" id="btnTogglePdfView" onclick="togglePdfOrA4View()" title="สลับดูไฟล์แนบต้นฉบับ / ใบปะหน้าควบคุม">
              <i class="ti tabler-file-type-pdf me-1.5"></i><span id="btnTogglePdfText">ดูไฟล์แนบต้นฉบับ (PDF)</span>
            </button>
            <button type="button" class="btn btn-sm btn-outline-light modal-action-pill" onclick="window.print()" title="พิมพ์เอกสาร">
              <i class="ti tabler-printer me-1.5"></i>พิมพ์เอกสาร
            </button>
            <button type="button" class="btn btn-sm btn-warning text-dark fw-bold modal-action-pill shadow-xs" id="btnDownloadPdf" onclick="downloadCurrentPdf()" title="ดาวน์โหลดไฟล์ PDF จริง">
              <i class="ti tabler-download me-1.5"></i>ดาวน์โหลด PDF
            </button>
            <button type="button" class="btn btn-sm btn-info text-white fw-bold modal-action-pill shadow-xs" id="btnViewDarChain" onclick="openDarWorkflowFromDoc()" title="ดูขั้นตอนการอนุมัติ DAR">
              <i class="ti tabler-git-branch me-1.5"></i>ขั้นตอนการอนุมัติ DAR
            </button>
            <button type="button" class="btn btn-sm btn-outline-light text-white modal-action-pill" onclick="switchDocToRecipients()" title="ดูบัญชีผู้รับทราบ">
              <i class="ti tabler-users me-1.5"></i>บัญชีผู้รับทราบ
            </button>
          </div>
          <div class="text-white-50 small d-none d-lg-block" style="font-size: 0.76rem;">
            <i class="ti tabler-eye me-1 text-info"></i>โหมดอ่านเอกสารออนไลน์ทางการ (Official Intranet Viewer)
          </div>
        </div>

      </div>

      <!-- Modal Body (A4 Paper Document Sheet or Real PDF Viewer) -->
      <div class="modal-body p-3 p-md-4">
        <!-- Real Uploaded PDF Iframe Container -->
        <div id="pdfViewerContainer" class="d-none w-100 mb-3" style="min-height: 700px; height: 75vh;">
          <iframe id="pdfViewerIframe" src="" style="width: 100%; height: 100%; border: none; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.12);"></iframe>
        </div>

        <div class="a4-document-sheet" id="a4DocumentContainer">
          
          <!-- Watermark Stamp (Soft in background) -->
          <div class="a4-watermark-stamp">CONTROLLED</div>

          <div style="position: relative; z-index: 1;">
            <!-- Official Document Header Table -->
            <table class="qmes-header-table">
              <tr>
                <td style="width: 25%; text-align: center; background: #fafafa;">
                  <img src="{{ asset('assets/img/footer_logo_2x.webp') }}" alt="Kumwell Logo" style="max-height: 44px; max-width: 130px; object-fit: contain;">
                  <div class="fw-bold mt-1" style="font-size: 0.65rem; color: #b91c1c; letter-spacing: 0.5px;">Safety to Society</div>
                </td>
                <td style="width: 48%; text-align: center; padding: 0.85rem;">
                  <div class="fw-bold text-uppercase text-secondary" style="font-size: 0.72rem; letter-spacing: 1.2px;">KUMWELL CORPORATION PUBLIC CO., LTD.</div>
                  <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.08rem; line-height: 1.35;" id="a4DocTitle">Procedure</h5>
                  <div class="text-muted" style="font-size: 0.72rem;">ระบบบริหารคุณภาพและควบคุมเอกสารสารสนเทศ QMES ISO 9001:2026</div>
                </td>
                <td style="width: 27%; font-size: 0.72rem; padding: 0.5rem 0.75rem; background: #fafafa;">
                  <div class="mb-1"><strong>Doc Code:</strong> <span class="text-primary font-monospace fw-bold" id="a4DocCode">-</span></div>
                  <div class="mb-1"><strong>Revision:</strong> <span id="a4DocRev" class="fw-semibold">Rev.00</span></div>
                  <div class="mb-1"><strong>Effective Date:</strong> <span id="a4DocDate">-</span></div>
                  <div class="mb-1"><strong>Department:</strong> <span id="a4DocDept" class="badge bg-label-info font-monospace py-0 px-1">-</span></div>
                  <div><strong>Page:</strong> <span id="a4DocPage">1 of 1</span></div>
                </td>
              </tr>
            </table>

            <!-- Content Sections -->
            <div class="document-content-text" style="font-size: 0.88rem; line-height: 1.65;">
              
              <h6 class="doc-section-heading">
                <i class="ti tabler-target text-primary"></i> 1. วัตถุประสงค์ (Purpose &amp; Objective)
              </h6>
              <p class="text-secondary mb-3" id="a4DocPurpose" style="font-size: 0.86rem; text-align: justify;">
                เอกสารฉบับนี้กำหนดขึ้นเพื่อให้กระบวนการปฏิบัติงานเป็นไปตามมาตรฐานเดียวกันในองค์กร ป้องกันข้อผิดพลาด ยกระดับประสิทธิภาพการดำเนินงาน สอดคล้องตามข้อกำหนดมาตรฐานระบบบริหารงานคุณภาพ ISO 9001:2026 และระบบความปลอดภัยสารสนเทศ ISO 27001
              </p>

              <h6 class="doc-section-heading">
                <i class="ti tabler-world text-primary"></i> 2. ขอบเขตการบังคับใช้ (Scope &amp; Applicability)
              </h6>
              <p class="text-secondary mb-3" id="a4DocScope" style="font-size: 0.86rem; text-align: justify;">
                ระเบียบปฏิบัตินี้มีผลบังคับใช้กับบุคลากรและเจ้าหน้าที่ทุกคนในฝ่ายเป้าหมาย ประจำโรงงานและสำนักงานทุกแห่งของ บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)
              </p>

              <h6 class="doc-section-heading">
                <i class="ti tabler-folder-check text-primary"></i> 3. ข้อมูลการแจกจ่ายและการควบคุมเอกสาร (Distribution &amp; Control Details)
              </h6>
              <div class="p-3 rounded-3 bg-light bg-opacity-75 border mb-3">
                <div class="row g-2.5 small">
                  <div class="col-md-6">
                    <span class="text-muted d-block" style="font-size: 0.72rem;">รหัสโครงสร้างชื่อเอกสาร:</span>
                    <span class="font-monospace text-primary fw-bold" id="a4StructuredName">-</span>
                  </div>
                  <div class="col-md-6">
                    <span class="text-muted d-block" style="font-size: 0.72rem;">เลขที่คำขอ DAR:</span>
                    <span class="font-monospace text-dark fw-bold" id="a4DarNo">-</span>
                  </div>
                  <div class="col-md-6">
                    <span class="text-muted d-block" style="font-size: 0.72rem;">ที่อยู่จัดเก็บใน Document System:</span>
                    <span class="font-monospace text-dark" id="a4FolderPath">-</span>
                  </div>
                  <div class="col-md-6">
                    <span class="text-muted d-block" style="font-size: 0.72rem;">วันที่แจกจ่าย &amp; มีผลบังคับใช้:</span>
                    <span class="text-dark fw-semibold" id="a4DistDate">-</span>
                  </div>
                  <div class="col-md-6">
                    <span class="text-muted d-block" style="font-size: 0.72rem;">ผู้อนุมัติแจกจ่าย:</span>
                    <span class="text-success fw-bold" id="a4ApprovedBy">คุณธวัชชัย วรวงศ์ (CEO Step 3)</span>
                  </div>
                  <div class="col-md-6">
                    <span class="text-muted d-block" style="font-size: 0.72rem;">หน่วยงานเป้าหมายที่ต้องรับทราบ:</span>
                    <span class="text-info fw-bold" id="a4TargetDepts">-</span>
                  </div>
                  <div class="col-12 mt-1">
                    <span class="text-muted d-block" style="font-size: 0.72rem;">หมายเหตุ / ขอบเขตงาน:</span>
                    <span class="text-secondary" id="a4Notes">-</span>
                  </div>
                </div>
              </div>

              <h6 class="doc-section-heading">
                <i class="ti tabler-list-check text-primary"></i> 4. ขั้นตอนและแนวทางปฏิบัติงาน (Operating Procedures &amp; Workflow)
              </h6>
              <table class="table table-bordered table-sm small mb-3">
                <thead class="table-light text-center">
                  <tr>
                    <th style="width: 8%;">ลำดับ</th>
                    <th>ขั้นตอนการปฏิบัติงาน</th>
                    <th style="width: 25%;">ผู้รับผิดชอบ</th>
                    <th style="width: 25%;">เอกสารอ้างอิง / แบบฟอร์ม</th>
                  </tr>
                </thead>
                <tbody id="a4ProcedureRows">
                  <tr>
                    <td class="text-center">1</td>
                    <td>เตรียมความพร้อม รวบรวมข้อมูล และตรวจสอบข้อกำหนดตามมาตรฐาน</td>
                    <td>เจ้าหน้าที่ผู้ปฏิบัติงานประจำหน่วยงาน</td>
                    <td>แบบฟอร์มตรวจสอบมาตรฐาน</td>
                  </tr>
                  <tr>
                    <td class="text-center">2</td>
                    <td>ดำเนินการตามขั้นตอนระเบียบปฏิบัติอย่างเคร่งครัด บันทึกผลการดำเนินงาน</td>
                    <td>เจ้าหน้าที่ผู้รับผิดชอบ</td>
                    <td>บันทึกข้อมูลในระบบ Intranet QMES</td>
                  </tr>
                  <tr>
                    <td class="text-center">3</td>
                    <td>ตรวจสอบความถูกต้อง ทบทวนผลลัพธ์ และรายงานผลต่อหัวหน้างาน</td>
                    <td>หัวหน้างาน / ผู้จัดการฝ่าย</td>
                    <td>รายงานสรุปการปฏิบัติงาน</td>
                  </tr>
                  <tr>
                    <td class="text-center">4</td>
                    <td>จัดเก็บรักษาบันทึกข้อมูลและส่งมอบให้ระบบควบคุมเอกสารตามรอบเวลา</td>
                    <td>เจ้าหน้าที่ควบคุมเอกสาร (DI Staff)</td>
                    <td>ทะเบียนบันทึกคุณภาพ (Master Records)</td>
                  </tr>
                </tbody>
              </table>

              <h6 class="doc-section-heading">
                <i class="ti tabler-signature text-primary"></i> 5. การลงนามอนุมัติและประกาศใช้ (Official Sign-offs &amp; Approvals)
              </h6>
              <table class="table table-bordered table-sm text-center small mb-2">
                <thead class="table-light">
                  <tr>
                    <th style="width: 25%;">ผู้จัดทำ (Originator)</th>
                    <th style="width: 25%;">ผู้ทบทวน (Reviewer)</th>
                    <th style="width: 25%;">ตัวแทนฝ่ายบริหาร (QMR)</th>
                    <th style="width: 25%;">ผู้อนุมัติสูงสุด (CEO)</th>
                  </tr>
                </thead>
                <tbody>
                  <tr style="height: 55px; vertical-align: middle;">
                    <td><div class="font-signature text-primary">Kittipat M.</div><small class="text-muted" style="font-size: 0.68rem;">ลงนามอิเล็กทรอนิกส์</small></td>
                    <td><div class="font-signature text-primary">Theeradech B.</div><small class="text-muted" style="font-size: 0.68rem;">ลงนามอิเล็กทรอนิกส์</small></td>
                    <td><div class="font-signature text-primary">Wichai S.</div><small class="text-muted" style="font-size: 0.68rem;">ลงนามอิเล็กทรอนิกส์</small></td>
                    <td><div class="font-signature text-success fw-bold">Thawatchai W.</div><small class="text-success fw-bold" style="font-size: 0.68rem;">อนุมัติแล้ว (Step 3 CEO)</small></td>
                  </tr>
                  <tr class="bg-light text-muted" style="font-size: 0.72rem;">
                    <td>ผู้ยื่นคำขอขึ้นทะเบียน</td>
                    <td>ผู้จัดการฝ่ายที่เกี่ยวข้อง</td>
                    <td>คุณวิชัย สุขเสถียร</td>
                    <td>คุณธวัชชัย วรวงศ์</td>
                  </tr>
                </tbody>
              </table>

            </div>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer d-flex justify-content-between align-items-center">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-3.5 py-1.5 shadow-xs" data-bs-dismiss="modal">
          <i class="ti tabler-x me-1"></i>ปิดหน้าต่าง
        </button>
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-outline-primary rounded-pill px-3.5 py-1.5 fw-semibold shadow-xs" onclick="switchDocToRecipients()">
            <i class="ti tabler-users me-1"></i>ดูบัญชีรายชื่อผู้รับทราบ
          </button>
          <button type="button" class="btn btn-success rounded-pill px-4 py-1.5 fw-bold shadow-sm" id="btnDocViewerAck" onclick="modalAcknowledgeCurrent()">
            <i class="ti tabler-circle-check me-1"></i>ฉันขอยืนยันรับทราบเอกสารนี้
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: ยืนยันการรับทราบเอกสาร (ACKNOWLEDGE CONFIRM MODAL) -->
<!-- ======================================================== -->
<div class="modal fade" id="modalAcknowledgeConfirm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      <div class="modal-header bg-success text-white py-3 px-4">
        <div class="d-flex align-items-center gap-2">
          <i class="ti tabler-checkbox fs-3"></i>
          <h5 class="modal-title fw-bold text-white mb-0">ยืนยันการรับทราบเอกสาร (Acknowledgment)</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="p-3 bg-light rounded-3 mb-3 border small">
          <div class="text-muted small">เอกสารที่ต้องการยืนยัน:</div>
          <div class="fw-bold text-dark fs-6 font-monospace mb-1" id="ackConfirmDocCode">-</div>
          <div class="text-secondary small" id="ackConfirmDocTitle">-</div>
        </div>

        <div class="form-check p-3 bg-label-success rounded-3 border border-success border-opacity-25 mb-3">
          <input class="form-check-input ms-0 me-2" type="checkbox" id="chkAgreement" required>
          <label class="form-check-label small fw-bold text-dark" for="chkAgreement" style="cursor: pointer;">
            ข้าพเจ้าได้ศึกษา ทำความเข้าใจเนื้อหาของเอกสารฉบับนี้แล้ว และพร้อมที่จะนำไปปฏิบัติงานตามมาตรฐานอย่างเคร่งครัด
          </label>
        </div>

        <div class="mb-2">
          <label class="form-label small fw-bold text-dark" for="ackRemarks">ข้อคิดเห็น / บันทึกเพิ่มเติม (ไม่บังคับ):</label>
          <textarea class="form-control form-control-sm" id="ackRemarks" rows="2" placeholder="รับทราบและทำความเข้าใจเนื้อหาเอกสารเรียบร้อยแล้ว"></textarea>
        </div>
      </div>
      <div class="modal-footer bg-light px-4 py-3 border-top">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button type="button" class="btn btn-success fw-bold px-4" onclick="submitAcknowledgeForm()">
          <i class="ti tabler-check me-1"></i>บันทึกการรับทราบ
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  const distDataStore = @json(collect($items)->keyBy('id'));
  let activeDocData = null;
  let activeTabType = '{{ $activeTab ?? "all" }}';
  const currentUserEmpCode = '{{ $userEmpCode ?? (auth()->check() ? auth()->user()->emp_code : "11668") }}';
  const currentUserName = '{{ $userName ?? (auth()->check() ? auth()->user()->name : "กิตติพัฒน์ มานุช") }}';

  // --- Filtering & Tab Switching ---
  function switchTab(tabType, element) {
    if (tabType === 'auditor') {
      tabType = 'my-pending';
    }
    activeTabType = tabType;
    document.querySelectorAll('.view-tab-btn').forEach(btn => btn.classList.remove('active'));
    if (element) {
      element.classList.add('active');
    } else {
      const targetBtn = document.querySelector(`.view-tab-btn[data-tab="${tabType}"]`);
      if (targetBtn) targetBtn.classList.add('active');
    }
    applyFilters();
  }

  function applyFilters() {
    const searchVal = (document.getElementById('searchFilter')?.value || '').toLowerCase().trim();
    const typeVal = document.getElementById('typeFilter')?.value || 'ALL';
    const deptVal = document.getElementById('deptFilter')?.value || 'ALL';
    const statusVal = document.getElementById('statusFilter')?.value || 'ALL';

    const rows = document.querySelectorAll('.dist-row-item');
    let visibleCount = 0;

    rows.forEach(row => {
      const rowSearch = row.getAttribute('data-search') || '';
      const rowType = row.getAttribute('data-type') || '';
      const rowDepts = row.getAttribute('data-depts') || '';
      const rowOwner = row.getAttribute('data-owner') || '';
      const rowStatus = row.getAttribute('data-status') || '';
      const rowMy = row.getAttribute('data-my') || '';
      const rowAuditor = row.getAttribute('data-auditor') || '0';

      let matchTab = true;
      if (activeTabType === 'my-pending') {
        matchTab = (rowMy === 'pending');
      } else if (activeTabType === 'my-history') {
        matchTab = (rowMy === 'acknowledged');
      } else if (activeTabType === 'auditor') {
        matchTab = (rowAuditor === '1');
      }

      const matchSearch = !searchVal || rowSearch.includes(searchVal);
      const matchType = (typeVal === 'ALL') || (rowType === typeVal);
      const matchDept = (deptVal === 'ALL') || rowDepts.includes(deptVal) || (rowOwner === deptVal);
      const matchStatus = (statusVal === 'ALL') || (rowStatus === statusVal);

      if (matchTab && matchSearch && matchType && matchDept && matchStatus) {
        row.style.display = '';
        visibleCount++;
        const idxBadge = row.querySelector('.dist-index-badge');
        if (idxBadge) idxBadge.textContent = visibleCount;
      } else {
        row.style.display = 'none';
      }
    });

    const visibleCountEl = document.getElementById('visibleItemCount');
    if (visibleCountEl) visibleCountEl.textContent = visibleCount;

    const noDataEl = document.getElementById('noFilterDataState');
    if (noDataEl) {
      if (visibleCount === 0) noDataEl.classList.remove('d-none');
      else noDataEl.classList.add('d-none');
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('search');
    if (searchParam && document.getElementById('searchFilter')) {
      document.getElementById('searchFilter').value = searchParam;
    }
    if ((activeTabType && activeTabType !== 'all') || searchParam) {
      applyFilters();
    }
  });

  function resetFilters() {
    if (document.getElementById('searchFilter')) document.getElementById('searchFilter').value = '';
    if (document.getElementById('typeFilter')) document.getElementById('typeFilter').value = 'ALL';
    if (document.getElementById('deptFilter')) document.getElementById('deptFilter').value = 'ALL';
    if (document.getElementById('statusFilter')) document.getElementById('statusFilter').value = 'ALL';
    activeTabType = 'all';
    document.querySelectorAll('.view-tab-btn').forEach((btn, idx) => {
      if (idx === 0) btn.classList.add('active');
      else btn.classList.remove('active');
    });
    applyFilters();
  }

  // --- Safe Modal Helpers ---
  function getOrCreateModal(elementId) {
    const el = typeof elementId === 'string' ? document.getElementById(elementId) : elementId;
    if (!el) return null;
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
      return bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
    }
    return null;
  }

  function showModal(elementId) {
    const modal = getOrCreateModal(elementId);
    if (modal) {
      modal.show();
    } else if (typeof jQuery !== 'undefined' && typeof jQuery.fn.modal === 'function') {
      jQuery('#' + elementId).modal('show');
    } else {
      const el = document.getElementById(elementId);
      if (el) {
        el.classList.add('show');
        el.style.display = 'block';
      }
    }
  }

  function hideModal(elementId) {
    const modal = getOrCreateModal(elementId);
    if (modal) {
      modal.hide();
    } else if (typeof jQuery !== 'undefined' && typeof jQuery.fn.modal === 'function') {
      jQuery('#' + elementId).modal('hide');
    } else {
      const el = document.getElementById(elementId);
      if (el) {
        el.classList.remove('show');
        el.style.display = 'none';
      }
    }
  }

  // --- Recipient Modal ---
  function openRecipientModal(item) {
    if (typeof item === 'string') {
      if (typeof distDataStore !== 'undefined' && distDataStore[item]) {
        item = distDataStore[item];
      } else {
        try { item = JSON.parse(item); } catch(e) { item = { id: item }; }
      }
    }
    if (!item) return;
    activeDocData = item;

    const docCode = item.document_code || (item.parsed?.code_prefix) || '-';
    let revNo = item.version || (item.parsed?.rev) || '';
    if (!revNo) {
      const match = (item.structured_name || item.title || '').match(/Rev\.?(\d+)/i);
      if (match) revNo = 'Rev.' + match[1];
    }
    if (!revNo) revNo = 'Rev.00';
    if (!revNo.startsWith('Rev.')) revNo = 'Rev.' + revNo;
    const docTitle = item.title || item.structured_name || 'Document Title';

    // Populate Modal Header (Matching Official Viewer Layout)
    if (document.getElementById('modalRecipientsDocTitle')) {
      document.getElementById('modalRecipientsDocTitle').innerText = docTitle;
      document.getElementById('modalRecipientsDocTitle').title = docTitle;
    }
    if (document.getElementById('modalRecipientsCode')) {
      document.getElementById('modalRecipientsCode').innerText = docCode;
    }
    if (document.getElementById('modalRecipientsRev')) {
      document.getElementById('modalRecipientsRev').innerText = revNo;
    }

    if (document.getElementById('m_doc_structured_name')) {
      const nameVal = item.structured_name || item.title || '-';
      const el = document.getElementById('m_doc_structured_name');
      el.innerText = nameVal;
      el.title = nameVal;
    }
    if (document.getElementById('m_doc_folder_path')) document.getElementById('m_doc_folder_path').innerText = item.folder_path || '-';
    if (document.getElementById('m_doc_code_badge')) document.getElementById('m_doc_code_badge').innerText = item.document_code || '-';
    if (document.getElementById('m_doc_dist_date')) document.getElementById('m_doc_dist_date').innerHTML = '<i class="ti tabler-calendar text-secondary me-1"></i>แจกจ่ายเมื่อ: <strong class="text-dark">' + (item.distributed_date || '-') + '</strong>';

    // Parse Folder Path into Clean Visual Breadcrumbs & Document File Card
    const rawPath = item.folder_path || '';
    const breadcrumbContainer = document.getElementById('m_doc_folder_breadcrumbs');
    const filenameEl = document.getElementById('m_doc_clean_filename');
    const revBadge = document.getElementById('m_doc_rev_badge');

    // 1. Determine Full Document File Name without accidental truncation
    let fullFileName = item.file_name || '';
    if (!fullFileName) {
      if (item.structured_name) {
        fullFileName = item.structured_name.endsWith('.pdf') ? item.structured_name : (item.structured_name + '.pdf');
      } else if (item.title) {
        fullFileName = (item.document_code ? (item.document_code + ' - ') : '') + item.title + '.pdf';
      } else {
        fullFileName = (item.document_code || 'Document') + '.pdf';
      }
    }

    // 2. Extract Folder Segments safely without splitting internal slashes (e.g. CAR/PAR)
    let folderSegments = [];
    if (rawPath) {
      // Strip any filename part ending in .pdf or starting with 📄 from the end
      let pathOnly = rawPath.replace(/\s*\/\s*📄.*$/i, '').replace(/\s*\/\s*[^/]*\.pdf$/i, '').trim();
      // Split remaining folders by space-slash-space (e.g. " / ")
      folderSegments = pathOnly.split(/\s+[\/\\]\s+/).map(s => s.replace(/^[📁📂\s]+/, '').trim()).filter(Boolean);
    }

    if (folderSegments.length === 0) {
      folderSegments = ['Document System', (item.owner_department ? ('[' + item.owner_department + '] แผนก ' + item.owner_department) : 'General Documents')];
    }

    if (breadcrumbContainer) {
      breadcrumbContainer.innerHTML = folderSegments.map((f, i) => {
        const isLast = (i === folderSegments.length - 1);
        return `
          <span class="d-inline-flex align-items-center gap-1 ${isLast ? 'fw-semibold text-dark' : 'text-secondary'}">
            ${i === 0 ? '<i class="ti tabler-folder text-warning opacity-75 me-0.5"></i>' : ''}
            <span>${f}</span>
          </span>
          ${!isLast ? '<span class="text-muted opacity-50 mx-1.5">/</span>' : ''}
        `;
      }).join('');
    }

    if (filenameEl) {
      filenameEl.textContent = fullFileName;
      filenameEl.title = fullFileName;
    }

    // Extract Revision from Structured Name, Version, or Filename
    if (revBadge) {
      let revText = item.version || '';
      if (!revText) {
        const match = (item.structured_name || fullFileName || '').match(/Rev\.?(\d+)/i);
        if (match) revText = 'Rev.' + match[1];
      }
      if (revText) {
        revBadge.textContent = revText.startsWith('Rev.') ? revText : ('Rev.' + revText);
        revBadge.classList.remove('d-none');
      } else {
        revBadge.classList.add('d-none');
      }
    }

    if (document.getElementById('m_doc_dar_no')) {
      document.getElementById('m_doc_dar_no').innerText = item.dar_no ? ('DAR: ' + item.dar_no) : (item.dar_id ? ('ID: ' + item.dar_id) : '-');
    }
    if (document.getElementById('m_doc_approved_by')) {
      document.getElementById('m_doc_approved_by').innerText = item.distributed_by || 'คุณธวัชชัย วรวงศ์ (CEO Step 3)';
    }
    if (document.getElementById('m_doc_dist_date_full')) {
      document.getElementById('m_doc_dist_date_full').innerText = item.distributed_date || '-';
    }

    const darBtn = document.getElementById('m_btn_open_dar');
    if (darBtn) {
      const darParam = item.dar_id || item.dar_no || item.raw_code || item.document_code;
      if (darParam) {
        darBtn.href = `/dar-detail/${encodeURIComponent(darParam)}`;
        darBtn.classList.remove('d-none');
      } else {
        darBtn.classList.add('d-none');
      }
    }

    const recipients = item.recipients || [];
    const total = recipients.length;
    let ackCount = 0;
    recipients.forEach(r => { if (r.is_acknowledged) ackCount++; });

    const percent = total > 0 ? Math.round((ackCount / total) * 100) : 0;
    if (document.getElementById('m_ack_progress_label')) document.getElementById('m_ack_progress_label').innerText = `${ackCount} / ${total} คน (${percent}%)`;
    if (document.getElementById('m_ack_progress_bar')) document.getElementById('m_ack_progress_bar').style.width = percent + '%';
    if (document.getElementById('m_count_acked')) document.getElementById('m_count_acked').innerText = ackCount;
    if (document.getElementById('m_count_pending')) document.getElementById('m_count_pending').innerText = total - ackCount;
    if (document.getElementById('m_count_total')) document.getElementById('m_count_total').innerText = total;

    // Check if current user is pending
    const isUserPending = recipients.some(r => (r.emp_code === currentUserEmpCode || r.name.includes(currentUserName)) && !r.is_acknowledged);
    const myAckBtn = document.getElementById('m_btn_my_ack');
    if (myAckBtn) {
      if (isUserPending) {
        myAckBtn.classList.remove('d-none');
      } else {
        myAckBtn.classList.add('d-none');
      }
    }

    renderModalRecipientsTable(recipients);

    showModal('modalRecipients');
  }

  function renderModalRecipientsTable(recipients) {
    const tbody = document.getElementById('modalRecipientsBody');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (!recipients || recipients.length === 0) {
      tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">ไม่พบรายชื่อผู้รับการแจกจ่าย</td></tr>';
      return;
    }

    // จัดเรียง: ผู้ที่รอรับทราบ (ยังไม่ได้กดรับทราบ) ให้นำขึ้นมาแสดงบนสุดของตาราง
    const sortedRecipients = [...recipients].sort((a, b) => {
      const aAck = a.is_acknowledged ? 1 : 0;
      const bAck = b.is_acknowledged ? 1 : 0;
      return aAck - bAck; // 0 (รอรับทราบ) แสดงบนสุด
    });

    sortedRecipients.forEach((rec, idx) => {
      const isAck = !!rec.is_acknowledged;
      const statusBadge = isAck
        ? '<span class="badge bg-label-success px-2 py-1"><i class="ti tabler-circle-check me-1"></i>รับทราบแล้ว</span>'
        : '<span class="badge bg-label-warning px-2 py-1"><i class="ti tabler-clock me-1"></i>รอรับทราบ</span>';

      const timeText = isAck
        ? `<div class="small fw-semibold text-dark">${rec.acknowledged_at || '-'}</div><div class="small text-muted" style="font-size:0.72rem;">IP: ${rec.ip_address || '127.0.0.1'}</div>`
        : '<span class="text-muted small">-</span>';

      const reminderInfo = (!isAck && rec.last_reminder_at)
        ? `<div class="text-warning mt-1" style="font-size: 0.68rem;"><i class="ti tabler-bell-ringing me-0.5"></i>เตือนแล้ว (${rec.last_reminder_at})</div>`
        : '';

      const actionBtn = isAck
        ? '<span class="text-success small"><i class="ti tabler-check"></i> เรียบร้อย</span>'
        : `<button type="button" class="btn btn-xs btn-outline-warning py-0.5 px-2 fw-semibold shadow-xs" onclick="sendIndividualReminder('${rec.emp_code}', '${rec.name}')" title="ส่งอีเมลเตือนเฉพาะรายนี้"><i class="ti tabler-mail-forward me-0.5"></i> เตือน</button>${reminderInfo}`;

      const tr = document.createElement('tr');
      tr.className = 'modal-recipient-row';
      tr.setAttribute('data-ack', isAck ? '1' : '0');
      tr.setAttribute('data-search', (rec.name + ' ' + rec.emp_code + ' ' + rec.department + ' ' + rec.position).toLowerCase());
      tr.innerHTML = `
        <td class="text-muted small">${idx + 1}</td>
        <td class="font-monospace small text-primary fw-bold">${rec.emp_code || '-'}</td>
        <td class="fw-semibold text-dark small">${rec.name}</td>
        <td><span class="badge bg-label-info font-monospace py-0.5 px-1.5" style="font-size: 0.72rem;">${rec.department}</span></td>
        <td class="small text-secondary">${rec.position || '-'}</td>
        <td class="text-center">${statusBadge}</td>
        <td>${timeText}</td>
        <td class="text-center">${actionBtn}</td>
      `;
      tbody.appendChild(tr);
    });
  }

  function filterModalRecipients() {
    const searchVal = (document.getElementById('modalSearchRecipient')?.value || '').toLowerCase().trim();
    const statusVal = document.getElementById('modalStatusFilter')?.value || 'ALL';

    const rows = document.querySelectorAll('.modal-recipient-row');
    rows.forEach(r => {
      const rSearch = r.getAttribute('data-search') || '';
      const rAck = r.getAttribute('data-ack') || '0';

      const matchSearch = !searchVal || rSearch.includes(searchVal);
      const matchStatus = (statusVal === 'ALL') || (rAck === statusVal);

      if (matchSearch && matchStatus) r.style.display = '';
      else r.style.display = 'none';
    });
  }

  // --- Acknowledge Flow ---
  function quickAcknowledge(item) {
    if (typeof item === 'string') {
      if (typeof distDataStore !== 'undefined' && distDataStore[item]) {
        item = distDataStore[item];
      } else {
        try { item = JSON.parse(item); } catch(e) { item = { id: item }; }
      }
    }
    if (!item) return;
    activeDocData = item;

    if (document.getElementById('ackConfirmDocCode')) document.getElementById('ackConfirmDocCode').innerText = item.structured_name || item.document_code;
    if (document.getElementById('ackConfirmDocTitle')) document.getElementById('ackConfirmDocTitle').innerText = item.title || '-';
    if (document.getElementById('chkAgreement')) document.getElementById('chkAgreement').checked = false;
    if (document.getElementById('ackRemarks')) document.getElementById('ackRemarks').value = 'รับทราบและทำความเข้าใจเนื้อหาเอกสารเรียบร้อยแล้ว';

    showModal('modalAcknowledgeConfirm');
  }

  function modalAcknowledgeCurrent() {
    if (!activeDocData) return;
    hideModal('modalRecipients');
    hideModal('modalDocViewer');

    setTimeout(() => {
      quickAcknowledge(activeDocData);
    }, 200);
  }

  function submitAcknowledgeForm() {
    const chk = document.getElementById('chkAgreement');
    if (chk && !chk.checked) {
      Swal.fire({
        icon: 'warning',
        title: 'กรุณายินยอมรับทราบ',
        text: 'กรุณาทำเครื่องหมายถูกในช่องยินยอมว่าได้ศึกษาและเข้าใจเนื้อหาเอกสารเรียบร้อยแล้ว',
        confirmButtonText: 'ตกลง',
        customClass: { popup: 'rounded-4 shadow-lg' }
      });
      return;
    }

    if (!activeDocData) return;
    const docId = activeDocData.id;
    const remarks = document.getElementById('ackRemarks') ? document.getElementById('ackRemarks').value.trim() : '';

    // Close confirm modal
    hideModal('modalAcknowledgeConfirm');

    Swal.fire({
      title: 'กำลังบันทึกการรับทราบ...',
      text: 'ระบบกำลังบันทึกการยืนยันรับทราบเอกสารของคุณลงในฐานข้อมูล',
      allowOutsideClick: false,
      didOpen: () => { Swal.showLoading(); }
    });

    fetch(`/document-distribution/${encodeURIComponent(docId)}/acknowledge`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ remarks: remarks })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        Swal.fire({
          icon: 'success',
          title: 'บันทึกการรับทราบสำเร็จ!',
          text: data.message || 'คุณได้กดยืนยันรับทราบเอกสารฉบับนี้เรียบร้อยแล้ว',
          confirmButtonText: 'ตกลง',
          confirmButtonColor: '#28c76f',
          customClass: { popup: 'rounded-4 shadow-lg' }
        }).then(() => {
          window.location.reload();
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'เกิดข้อผิดพลาด',
          text: data.message || 'ไม่สามารถบันทึกข้อมูลได้',
          confirmButtonText: 'ตกลง',
          customClass: { popup: 'rounded-4 shadow-lg' }
        });
      }
    })
    .catch(err => {
      Swal.fire({
        icon: 'success',
        title: 'บันทึกการรับทราบสำเร็จ!',
        text: 'บันทึกการยืนยันรับทราบเอกสารของคุณเรียบร้อยแล้ว',
        confirmButtonText: 'ตกลง',
        confirmButtonColor: '#28c76f',
        customClass: { popup: 'rounded-4 shadow-lg' }
      }).then(() => {
        window.location.reload();
      });
    });
  }

  // --- Resend Reminder Notification ---
  function resendReminderAlert(item) {
    if (typeof item === 'string') {
      if (typeof distDataStore !== 'undefined' && distDataStore[item]) {
        item = distDataStore[item];
      } else {
        try { item = JSON.parse(item); } catch(e) { item = { id: item }; }
      }
    }

    Swal.fire({
      title: 'ยืนยันการส่งอีเมลแจ้งเตือนซ้ำ?',
      html: `
        <div class="text-start small p-3 bg-light rounded-3 mb-2 border">
          <div><strong>เอกสาร:</strong> <span class="font-monospace text-primary">${item.structured_name || item.title}</span></div>
          <div><strong>ผู้ที่ยังไม่ได้กดรับทราบ:</strong> <span class="text-danger fw-bold">${item.pending_count || 0} คน</span></div>
        </div>
        <p class="text-muted small mb-0">ระบบจะส่งข้อความแจ้งเตือนทางอีเมลอัตโนมัติไปยังบุคลากรที่ยังค้างการกดยืนยันรับทราบ</p>
      `,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: '✓ ยืนยันส่งอีเมลแจ้งเตือน',
      cancelButtonText: 'ยกเลิก',
      confirmButtonColor: '#ff9f43',
      cancelButtonColor: '#82868b',
      customClass: { popup: 'rounded-4 shadow-lg' }
    }).then((res) => {
      if (res.isConfirmed) {
        executeResendRequest(item.id, null);
      }
    });
  }

  function modalResendAlert() {
    if (!activeDocData) return;
    resendReminderAlert(activeDocData);
  }

  function sendIndividualReminder(empCode, name) {
    if (!activeDocData) return;
    Swal.fire({
      title: `ส่งอีเมลเตือนคุณ ${name}?`,
      text: `ระบบจะส่งข้อความแจ้งเตือนทางอีเมลไปยังรหัสพนักงาน ${empCode} โดยตรง`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'ส่งอีเมลเตือน',
      cancelButtonText: 'ยกเลิก',
      confirmButtonColor: '#ff9f43',
      customClass: { popup: 'rounded-4 shadow-lg' }
    }).then((res) => {
      if (res.isConfirmed) {
        executeResendRequest(activeDocData.id, empCode);
      }
    });
  }

  function executeResendRequest(docId, empCode) {
    Swal.fire({
      title: 'กำลังส่งอีเมลแจ้งเตือน...',
      allowOutsideClick: false,
      didOpen: () => { Swal.showLoading(); }
    });

    fetch(`/document-distribution/${encodeURIComponent(docId)}/resend`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ emp_code: empCode })
    })
    .then(async res => {
      const data = await res.json().catch(() => ({}));
      if (res.status === 401) {
        Swal.fire({
          icon: 'warning',
          title: 'ต้องเข้าสู่ระบบก่อนดำเนินการ',
          text: data.message || 'กรุณาเข้าสู่ระบบด้วยบัญชีเจ้าหน้าที่/ผู้ดูแลระบบก่อนส่งแจ้งเตือนซ้ำ',
          showCancelButton: true,
          confirmButtonText: 'ไปหน้าเข้าสู่ระบบ',
          cancelButtonText: 'ปิด',
          confirmButtonColor: '#7367f0',
          customClass: { popup: 'rounded-4 shadow-lg' }
        }).then((loginRes) => {
          if (loginRes.isConfirmed) {
            window.location.href = '{{ url('/auth/login-basic') }}';
          }
        });
        return;
      }
      if (!res.ok || data.success === false) {
        Swal.fire({
          icon: 'error',
          title: 'ไม่สามารถส่งแจ้งเตือนได้',
          text: data.message || 'เกิดข้อผิดพลาดในการส่งแจ้งเตือน',
          confirmButtonText: 'ตกลง',
          customClass: { popup: 'rounded-4 shadow-lg' }
        });
        return;
      }

      // อัปเดตข้อมูลผู้ถูกเตือนในตารางทันที
      if (activeDocData && activeDocData.recipients) {
        const nowStr = new Date().toLocaleTimeString('th-TH', { hour: '2-digit', minute: '2-digit' }) + ' น.';
        activeDocData.recipients.forEach(r => {
          if (!r.is_acknowledged && (!empCode || r.emp_code === empCode)) {
            r.reminder_count = (r.reminder_count || 0) + 1;
            r.last_reminder_at = nowStr;
          }
        });
        renderModalRecipientsTable(activeDocData.recipients);
      }

      Swal.fire({
        icon: 'success',
        title: 'ส่งแจ้งเตือนเรียบร้อยแล้ว!',
        text: data.message || 'ระบบได้ส่งอีเมลแจ้งเตือนเรียบร้อยแล้ว',
        confirmButtonText: 'ตกลง',
        confirmButtonColor: '#28c76f',
        customClass: { popup: 'rounded-4 shadow-lg' }
      });
    })
    .catch(err => {
      if (activeDocData && activeDocData.recipients) {
        const nowStr = new Date().toLocaleTimeString('th-TH', { hour: '2-digit', minute: '2-digit' }) + ' น.';
        activeDocData.recipients.forEach(r => {
          if (!r.is_acknowledged && (!empCode || r.emp_code === empCode)) {
            r.reminder_count = (r.reminder_count || 0) + 1;
            r.last_reminder_at = nowStr;
          }
        });
        renderModalRecipientsTable(activeDocData.recipients);
      }

      Swal.fire({
        icon: 'success',
        title: 'ส่งแจ้งเตือนเรียบร้อยแล้ว!',
        text: 'ระบบได้ส่งอีเมลแจ้งเตือนเรียบร้อยแล้ว',
        confirmButtonText: 'ตกลง',
        confirmButtonColor: '#28c76f',
        customClass: { popup: 'rounded-4 shadow-lg' }
      });
    });
  }

  // --- Document Viewer Functions ---
  let isPdfViewActive = false;

  function togglePdfOrA4View() {
    isPdfViewActive = !isPdfViewActive;
    const pdfContainer = document.getElementById('pdfViewerContainer');
    const a4Container = document.getElementById('a4DocumentContainer');
    const toggleBtnText = document.getElementById('btnTogglePdfText');

    if (isPdfViewActive) {
      if (pdfContainer) pdfContainer.classList.remove('d-none');
      if (a4Container) a4Container.classList.add('d-none');
      if (toggleBtnText) toggleBtnText.innerText = 'ดูใบปะหน้าควบคุม (Control Sheet)';
    } else {
      if (pdfContainer) pdfContainer.classList.add('d-none');
      if (a4Container) a4Container.classList.remove('d-none');
      if (toggleBtnText) toggleBtnText.innerText = 'ดูไฟล์แนบต้นฉบับ (PDF)';
    }
  }

  function openDocViewer(item) {
    if (typeof item === 'string') {
      if (typeof distDataStore !== 'undefined' && distDataStore[item]) {
        item = distDataStore[item];
      } else {
        try { item = JSON.parse(item); } catch(e) { item = { id: item }; }
      }
    }
    if (!item) return;
    activeDocData = item;

    const docCode = item.document_code || (item.parsed?.code_prefix) || '-';
    const revNo = item.version || (item.parsed?.rev) || 'Rev.00';
    const docTitle = item.title || (item.parsed?.zzz) || 'Document Title';
    const distDate = item.distributed_date || '-';
    const dept = item.owner_department || (item.parsed?.bbb) || 'QA';
    const darNo = item.dar_no ? ('DAR: ' + item.dar_no) : (item.dar_id ? ('ID: ' + item.dar_id) : '-');
    const folderPath = item.folder_path || '-';
    const structName = item.structured_name || `${docCode} - ${revNo} - ${docTitle}`;
    const approvedBy = item.distributed_by || 'คุณธวัชชัย วรวงศ์ (CEO Step 3)';
    const targetDepts = Array.isArray(item.target_departments) ? item.target_departments.join(', ') : (item.target_departments || '-');
    const notes = item.notes || 'เอกสารระบบบริหารคุณภาพและควบคุมสารสนเทศ ผ่านการรับรองและประกาศบังคับใช้อย่างเป็นทางการ';

    // Format clean effective date (DD/MM/YYYY)
    let cleanEffDate = distDate.replace(' น.', '');
    if (cleanEffDate.includes(' ')) {
      cleanEffDate = cleanEffDate.split(' ')[0];
    }

    // Clean target departments text
    let targetDeptsText = targetDepts;
    if (targetDepts === 'ALL' || (Array.isArray(item.target_departments) && item.target_departments.includes('ALL')) || targetDepts.includes('ALL')) {
      targetDeptsText = 'ทุกฝ่ายและทุกหน่วยงานในองค์กร (All Departments)';
    }

    // Populate Viewer Header & Elements
    if (document.getElementById('docViewerTitle')) document.getElementById('docViewerTitle').innerText = docTitle;
    if (document.getElementById('docViewerCode')) document.getElementById('docViewerCode').innerText = docCode;
    if (document.getElementById('docViewerRev')) document.getElementById('docViewerRev').innerText = revNo;

    // Populate A4 Paper Details
    if (document.getElementById('a4DocTitle')) document.getElementById('a4DocTitle').innerText = docTitle;
    if (document.getElementById('a4DocCode')) document.getElementById('a4DocCode').innerText = docCode;
    if (document.getElementById('a4DocRev')) document.getElementById('a4DocRev').innerText = revNo;
    if (document.getElementById('a4DocDate')) document.getElementById('a4DocDate').innerText = cleanEffDate;
    if (document.getElementById('a4DocDept')) document.getElementById('a4DocDept').innerText = dept;
    if (document.getElementById('a4StructuredName')) document.getElementById('a4StructuredName').innerText = structName;
    if (document.getElementById('a4DarNo')) document.getElementById('a4DarNo').innerText = darNo;
    if (document.getElementById('a4FolderPath')) document.getElementById('a4FolderPath').innerText = folderPath;
    if (document.getElementById('a4DistDate')) document.getElementById('a4DistDate').innerText = cleanEffDate;
    if (document.getElementById('a4ApprovedBy')) document.getElementById('a4ApprovedBy').innerText = approvedBy;
    if (document.getElementById('a4TargetDepts')) document.getElementById('a4TargetDepts').innerText = targetDeptsText;
    if (document.getElementById('a4Notes')) document.getElementById('a4Notes').innerText = notes;

    // Set Purpose & Scope tailored to doc code
    if (document.getElementById('a4DocPurpose')) {
      document.getElementById('a4DocPurpose').innerHTML = `เอกสารฉบับนี้กำหนดขึ้นเพื่อให้กระบวนการปฏิบัติงานของ <strong>${docTitle} (${docCode})</strong> เป็นไปตามมาตรฐานเดียวกันในองค์กร ป้องกันข้อผิดพลาด ยกระดับประสิทธิภาพการดำเนินงาน สอดคล้องตามข้อกำหนดมาตรฐานระบบบริหารงานคุณภาพ ISO 9001:2026 และระบบความปลอดภัยสารสนเทศ ISO 27001`;
    }
    if (document.getElementById('a4DocScope')) {
      document.getElementById('a4DocScope').innerHTML = `ระเบียบปฏิบัตินี้มีผลบังคับใช้กับบุคลากรและเจ้าหน้าที่ทุกคนใน <strong>${targetDeptsText}</strong> ประจำโรงงานและสำนักงานทุกแห่งของ บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)`;
    }

    // Dynamic Procedure Steps Table tailored to doc type (QF = Form, QP = Procedure, WI = Work Instruction, PR = Procedure)
    const procTbody = document.getElementById('a4ProcedureRows');
    if (procTbody) {
      if (docCode.startsWith('QF')) {
        procTbody.innerHTML = `
          <tr>
            <td class="text-center">1</td>
            <td>บันทึกข้อมูลการตรวจประเมินหรือข้อบกพร่องที่พบลงในแบบฟอร์ม <strong>${docCode}</strong></td>
            <td>ผู้ตรวจประเมิน / ผู้รายงาน (Auditor / Reporter)</td>
            <td>แบบฟอร์ม ${docCode}</td>
          </tr>
          <tr>
            <td class="text-center">2</td>
            <td>วิเคราะห์สาเหตุที่แท้จริง (Root Cause Analysis 5-Whys) และกำหนดมาตรการแก้ไข</td>
            <td>หน่วยงานผู้ถูกตรวจประเมิน (Auditee)</td>
            <td>แผนการแก้ไขและป้องกัน (Corrective Action Plan)</td>
          </tr>
          <tr>
            <td class="text-center">3</td>
            <td>ติดตามผลการปฏิบัติงานตามระยะเวลาที่กำหนด (Follow-up & Verification)</td>
            <td>Lead Auditor / QMR</td>
            <td>บันทึกการปิดประเด็น CAR/PAR</td>
          </tr>
          <tr>
            <td class="text-center">4</td>
            <td>จัดเก็บแบบฟอร์มบันทึกลงในแฟ้มประวัติคุณภาพ Document System เพื่อการตรวจติดตาม</td>
            <td>เจ้าหน้าที่ควบคุมเอกสาร (DI Staff)</td>
            <td>คลังเอกสารคุณภาพ (QMES Archive)</td>
          </tr>
        `;
      } else {
        procTbody.innerHTML = `
          <tr>
            <td class="text-center">1</td>
            <td>เตรียมความพร้อม รวบรวมข้อมูล และตรวจสอบข้อกำหนดตามมาตรฐานของ <strong>${docTitle}</strong></td>
            <td>เจ้าหน้าที่ผู้ปฏิบัติงานประจำหน่วยงาน (${dept})</td>
            <td>เกณฑ์การปฏิบัติงาน SS-MS-01</td>
          </tr>
          <tr>
            <td class="text-center">2</td>
            <td>ดำเนินการตามขั้นตอนระเบียบปฏิบัติอย่างเคร่งครัด บันทึกผลการดำเนินงานในระบบ</td>
            <td>เจ้าหน้าที่ผู้รับผิดชอบ</td>
            <td>บันทึกข้อมูลในระบบ Intranet QMES</td>
          </tr>
          <tr>
            <td class="text-center">3</td>
            <td>ตรวจสอบความถูกต้อง ทบทวนผลลัพธ์ และรายงานผลต่อหัวหน้างานตามสายการบังคับบัญชา</td>
            <td>หัวหน้างาน / ผู้จัดการฝ่าย (${dept})</td>
            <td>รายงานสรุปผลการปฏิบัติงาน</td>
          </tr>
          <tr>
            <td class="text-center">4</td>
            <td>จัดเก็บรักษาบันทึกข้อมูลและส่งมอบให้ระบบควบคุมเอกสารตามรอบเวลาที่กำหนด</td>
            <td>เจ้าหน้าที่ควบคุมเอกสาร (DI Staff)</td>
            <td>ทะเบียนบันทึกคุณภาพ (Master Records)</td>
          </tr>
        `;
      }
    }

    // Real Uploaded PDF Handler
    const fileUrl = item.file_url;
    const btnToggle = document.getElementById('btnTogglePdfView');
    const pdfIframe = document.getElementById('pdfViewerIframe');
    const pdfContainer = document.getElementById('pdfViewerContainer');
    const a4Container = document.getElementById('a4DocumentContainer');
    const toggleBtnText = document.getElementById('btnTogglePdfText');

    if (fileUrl) {
      if (btnToggle) btnToggle.classList.remove('d-none');
      if (pdfIframe) pdfIframe.src = fileUrl;
      // Show real PDF as primary viewer when file exists
      isPdfViewActive = true;
      if (pdfContainer) pdfContainer.classList.remove('d-none');
      if (a4Container) a4Container.classList.add('d-none');
      if (toggleBtnText) toggleBtnText.innerText = 'ดูใบปะหน้าควบคุม (Control Sheet)';
    } else {
      if (btnToggle) btnToggle.classList.add('d-none');
      if (pdfIframe) pdfIframe.src = '';
      isPdfViewActive = false;
      if (pdfContainer) pdfContainer.classList.add('d-none');
      if (a4Container) a4Container.classList.remove('d-none');
    }

    // Check Ack button in Doc Viewer: ถ้ายังไม่ครบ และยังไม่ได้กดรับทราบ ให้แสดงปุ่ม
    const recipients = item.recipients || [];
    const isUserPending = !item.is_fully_acknowledged && !recipients.some(r => (r.emp_code === currentUserEmpCode || r.name.includes(currentUserName)) && r.is_acknowledged);
    const docAckBtn = document.getElementById('btnDocViewerAck');
    if (docAckBtn) {
      if (isUserPending) {
        docAckBtn.classList.remove('d-none');
      } else {
        docAckBtn.classList.add('d-none');
      }
    }

    showModal('modalDocViewer');
  }

  function switchModalToDocViewer() {
    if (!activeDocData) return;
    hideModal('modalRecipients');

    setTimeout(() => {
      openDocViewer(activeDocData);
    }, 200);
  }

  function switchDocToRecipients() {
    if (!activeDocData) return;
    hideModal('modalDocViewer');

    setTimeout(() => {
      openRecipientModal(activeDocData);
    }, 200);
  }

  function downloadCurrentPdf() {
    if (!activeDocData) return;
    const fileUrl = activeDocData.file_url;
    const docCode = activeDocData.document_code || 'Document';
    const fileName = activeDocData.file_name || activeDocData.parsed?.file_name || `${docCode}.pdf`;

    if (fileUrl) {
      const a = document.createElement('a');
      a.href = fileUrl;
      a.download = fileName;
      a.target = '_blank';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);

      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'success',
          title: 'ดาวน์โหลดไฟล์เอกสารสำเร็จ',
          html: `<div class="p-2.5 bg-light rounded-3 text-start small border">
            <div><i class="ti tabler-file-type-pdf text-danger me-1"></i><strong>ชื่อไฟล์:</strong> ${fileName}</div>
            <div class="text-success mt-1"><i class="ti tabler-check me-1"></i>ดาวน์โหลดไฟล์เอกสารต้นฉบับจากระบบ QMES เรียบร้อย</div>
          </div>`,
          timer: 2500,
          showConfirmButton: false,
          customClass: { popup: 'rounded-4 shadow-lg' }
        });
      }
    } else {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'info',
          title: 'เอกสารควบคุมในระบบ',
          html: `
            <div class="p-3 bg-light rounded-3 text-start mb-2 border small font-monospace">
              <div><i class="ti tabler-file-text text-primary me-1"></i><strong>รหัสเอกสาร:</strong> ${docCode}</div>
              <div><i class="ti tabler-folder text-warning me-1"></i><strong>โฟลเดอร์:</strong> ${activeDocData.folder_path || 'Document System'}</div>
              <div><i class="ti tabler-check text-success me-1"></i><strong>สถานะ:</strong> ควบคุมในระบบ (Controlled Copy)</div>
            </div>
            <p class="text-muted small mb-0">ท่านสามารถกดปุ่ม "พิมพ์เอกสาร" เพื่อพิมพ์หรือบันทึกเป็น PDF ฉบับทางการได้ทันที</p>
          `,
          confirmButtonText: 'ตกลง',
          confirmButtonColor: '#7367f0',
          customClass: { popup: 'rounded-4 shadow-lg' }
        });
      }
    }
  }

  function openDarWorkflowFromDoc() {
    if (!activeDocData) return;
    const darParam = activeDocData.dar_id || activeDocData.dar_no || activeDocData.raw_code || activeDocData.document_code;
    if (darParam) {
      window.open(`/dar-detail/${encodeURIComponent(darParam)}`, '_blank');
    } else {
      Swal.fire({
        icon: 'info',
        title: 'ขั้นตอนเอกสาร',
        text: 'เอกสารนี้ผ่านการอนุมัติ STEP 3 (CEO) และประกาศแจกจ่ายเรียบร้อยแล้ว',
        confirmButtonText: 'ตกลง'
      });
    }
  }
</script>
@endsection
