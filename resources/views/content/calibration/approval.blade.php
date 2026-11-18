@php
  $pageConfigs = ['contentLayout' => 'wide'];
  $configData = Helper::appClasses();
@endphp
@extends('layouts/layoutMaster')

@section('title', 'ศูนย์อนุมัติคำขอ (เฉพาะผู้ควบคุม) - ระบบเครื่องมือวัด')

@section('vendor-style')
<style>
  /* Exact Typography & Sizing Matching Wireframe Screenshot */

  /* Header Card */
  .approval-header-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.1rem 1.4rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
  }
  .page-main-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #2f2b3d;
    letter-spacing: -0.2px;
  }
  .page-sub-title {
    font-size: 0.78rem;
    color: #82868b;
    margin-left: 2.35rem;
  }
  .pending-alert-badge {
    font-size: 0.8rem;
    font-weight: 500;
    color: #d97706;
    background: #fffbeb;
    border: 1px solid #fef3c7;
    border-radius: 20px;
    padding: 0.45rem 1rem;
  }
  .pending-pill-number {
    background: #f59e0b;
    color: #ffffff;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
    margin: 0 0.25rem;
  }

  /* Quick Tabs (Exact font size & proportion) */
  .quick-tabs-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.5rem 0.65rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
  }
  .nav-pills.spacious-tabs {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.65rem;
    width: 100%;
    margin: 0;
    padding: 0;
  }
  @media (max-width: 991px) {
    .nav-pills.spacious-tabs {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  @media (max-width: 575px) {
    .nav-pills.spacious-tabs {
      grid-template-columns: 1fr;
    }
  }
  .nav-pills.spacious-tabs .nav-link {
    border-radius: 8px;
    padding: 0.65rem 0.75rem;
    font-weight: 500;
    font-size: 0.82rem;
    border: 1px solid #f1f5f9;
    background: #f8fafc;
    color: #4b465c;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    white-space: nowrap;
    transition: all 0.15s ease;
  }
  .nav-pills.spacious-tabs .nav-link:hover {
    background: #f1f5f9;
    color: #2f2b3d;
  }
  .nav-pills.spacious-tabs .nav-link.active {
    background-color: #f59e0b !important;
    border-color: #f59e0b !important;
    color: #ffffff !important;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(245, 158, 11, 0.3);
  }
  .nav-pills.spacious-tabs .nav-link .badge {
    font-size: 0.75rem;
    font-weight: 700;
    padding: 0.18rem 0.5rem;
    border-radius: 6px;
  }
  .nav-pills.spacious-tabs .nav-link.active .badge {
    background-color: #ffffff !important;
    color: #d97706 !important;
  }

  /* Filter Card Typography */
  .filter-spacious-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.1rem 1.35rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
  }
  .filter-section-title {
    font-size: 0.85rem;
    font-weight: 600;
    color: #2f2b3d;
  }
  .filter-result-count {
    font-size: 0.78rem;
    color: #82868b;
  }
  .filter-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #4b465c;
    margin-bottom: 0.4rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
  }
  .filter-control {
    height: 40px;
    border-radius: 7px;
    border: 1px solid #dbdade;
    font-size: 0.83rem;
    color: #4b465c;
    padding: 0.45rem 0.8rem;
  }
  .filter-control::placeholder {
    color: #b1b0b5;
    font-size: 0.82rem;
  }
  .filter-control:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.12);
  }
  .btn-reset-filter {
    height: 40px;
    border-radius: 7px;
    font-weight: 500;
    font-size: 0.82rem;
    border: 1px solid #dbdade;
    color: #5d596c;
    background: #fdfdfd;
    transition: all 0.15s;
  }
  .btn-reset-filter:hover {
    background: #f1f1f2;
    color: #2f2b3d;
  }

  /* Table Typography & Compact Sizing */
  .table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
    overflow: hidden;
  }
  #requestsTable {
    width: 100% !important;
    margin-bottom: 0;
    table-layout: auto;
    border-collapse: separate;
    border-spacing: 0;
  }
  #requestsTable th {
    background: #fafafa;
    color: #5d596c;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.85rem 1rem !important;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
    letter-spacing: 0.1px;
  }
  #requestsTable td {
    padding: 0.85rem 1rem !important;
    vertical-align: middle;
    border-bottom: 1px solid #f3f3f5;
  }
  /* First column: generous spacing from left border */
  #requestsTable th:first-child,
  #requestsTable td:first-child {
    padding-left: 1.5rem !important;
  }
  /* Last column: generous spacing from right border */
  #requestsTable th:last-child,
  #requestsTable td:last-child {
    padding-right: 1.5rem !important;
  }
  #requestsTable tr:hover td {
    background-color: #fafbfc;
  }

  /* Row Typography Specifics */
  .req-code-active {
    font-size: 0.8rem;
    font-weight: 700;
    color: #f59e0b;
    white-space: nowrap;
  }
  .req-code-inactive {
    font-size: 0.8rem;
    font-weight: 700;
    color: #7b8089;
    white-space: nowrap;
  }

  .tool-name-title {
    font-size: 0.81rem;
    font-weight: 600;
    color: #2f2b3d;
    margin-bottom: 0.1rem;
    line-height: 1.25;
  }
  .tool-name-sub {
    font-size: 0.73rem;
    color: #82868b;
    line-height: 1.2;
  }

  .requester-name {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2f2b3d;
    margin-bottom: 0.1rem;
    line-height: 1.25;
  }
  .requester-dept {
    font-size: 0.73rem;
    color: #82868b;
    display: flex;
    align-items: center;
    gap: 0.2rem;
  }

  .date-text {
    font-size: 0.76rem;
    color: #4b465c;
    white-space: nowrap;
  }

  /* Status Badges */
  .status-badge-pending {
    font-size: 0.74rem;
    font-weight: 500;
    color: #d97706;
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-radius: 20px;
    padding: 0.35rem 0.85rem !important;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    white-space: nowrap;
    letter-spacing: 0.2px;
  }
  .status-badge-approved {
    font-size: 0.74rem;
    font-weight: 500;
    color: #059669;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    border-radius: 20px;
    padding: 0.35rem 0.85rem !important;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    white-space: nowrap;
    letter-spacing: 0.2px;
  }
  .status-badge-rejected {
    font-size: 0.74rem;
    font-weight: 500;
    color: #dc2626;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 20px;
    padding: 0.35rem 0.85rem !important;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    white-space: nowrap;
    letter-spacing: 0.2px;
  }

  /* Request Type Badges */
  .type-badge-reg {
    font-size: 0.74rem;
    font-weight: 600;
    color: #1d4ed8;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    border-radius: 20px;
    padding: 0.35rem 0.85rem !important;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    letter-spacing: 0.2px;
  }
  .type-badge-repair {
    font-size: 0.74rem;
    font-weight: 600;
    color: #92400e;
    background: #fef3c7;
    border: 1px solid #fde68a;
    border-radius: 20px;
    padding: 0.35rem 0.85rem !important;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    letter-spacing: 0.2px;
  }
  .type-badge-repair-square {
    display: none;
  }
  .type-badge-cancel {
    font-size: 0.74rem;
    font-weight: 600;
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fee2e2;
    border-radius: 20px;
    padding: 0.35rem 0.85rem !important;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    letter-spacing: 0.2px;
  }

  /* Action Buttons (Clean 3-Dots Dropdown) */
  .action-buttons-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
  }
  .action-buttons-wrap .action-dot-btn {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: #64748b;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: all 0.15s ease-in-out;
  }
  .action-buttons-wrap .action-dot-btn:hover,
  .action-buttons-wrap .action-dot-btn[aria-expanded="true"] {
    background-color: #f1f5f9;
    color: #0f172a;
    border-color: #cbd5e1;
    transform: scale(1.08);
  }
  .action-buttons-wrap .dropdown-menu {
    z-index: 1060 !important;
    font-size: 0.8rem;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
  }
  .action-buttons-wrap .dropdown-item {
    font-size: 0.8rem;
    font-weight: 500;
  }
  .table-card .table-responsive {
    overflow: visible;
  }
  .btn-action-approve {
    border-radius: 20px;
    padding: 0.32rem 0.85rem;
    font-size: 0.78rem;
    font-weight: 600;
    background-color: #10b981;
    border-color: #10b981;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    box-shadow: 0 1px 4px rgba(16, 185, 129, 0.25);
    transition: all 0.15s;
  }
  .btn-action-approve:hover {
    background-color: #059669;
    border-color: #059669;
    color: #ffffff;
    transform: translateY(-1px);
  }
  .btn-action-reject {
    border-radius: 20px;
    padding: 0.32rem 0.85rem;
    font-size: 0.78rem;
    font-weight: 600;
    background-color: #ffffff;
    border: 1px solid #ef4444;
    color: #ef4444;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    transition: all 0.15s;
  }
  .btn-action-reject:hover {
    background-color: #fef2f2;
    color: #dc2626;
    transform: translateY(-1px);
  }

  .status-text-issued {
    font-size: 0.78rem;
    font-weight: 600;
    color: #10b981;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    border-radius: 20px;
    padding: 0.25rem 0.75rem;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    white-space: nowrap;
  }
  .status-text-resend {
    font-size: 0.78rem;
    font-weight: 500;
    color: #ef4444;
    white-space: nowrap;
  }

  /* 3 Main Approval Group Cards */
  .approval-group-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.25rem 1.35rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
    transition: all 0.2s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }
  .approval-group-card:hover {
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
    border-color: #cbd5e1;
    transform: translateY(-2px);
  }
  .group-card-header {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    margin-bottom: 0.75rem;
  }
  .group-icon-circle {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
  }
  .group-icon-reg {
    background: #eff6ff;
    color: #2563eb;
  }
  .group-icon-repair {
    background: #fffbeb;
    color: #d97706;
  }
  .group-icon-cancel {
    background: #fef2f2;
    color: #dc2626;
  }
  .group-badge-title {
    font-size: 0.74rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
  }
  .group-card-title {
    font-size: 0.98rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
    line-height: 1.3;
  }
  .group-card-purpose {
    font-size: 0.8rem;
    color: #64748b;
    line-height: 1.45;
    margin-bottom: 0.9rem;
    flex-grow: 1;
  }
  .group-card-metrics {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f8fafc;
    border-radius: 8px;
    padding: 0.6rem 0.85rem;
    margin-bottom: 0.9rem;
    font-size: 0.8rem;
    border: 1px solid #f1f5f9;
  }
  .group-metric-item {
    display: flex;
    align-items: center;
    gap: 0.4rem;
  }
  .group-metric-num {
    font-weight: 700;
    font-size: 0.95rem;
  }
  .group-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  .btn-group-action {
    flex: 1;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 0.45rem 0.75rem;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    transition: all 0.15s ease;
  }
</style>
@endsection

@section('content')
<div class="w-100">

  {{-- Breadcrumb Navigation --}}
  @include('content.calibration.partials.breadcrumb', [
    'active' => 'ศูนย์อนุมัติคำขอ (เฉพาะผู้ควบคุม)'
  ])

  {{-- Session Flash Alert --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center gap-2 shadow-sm" role="alert" style="border-radius: 10px; border-left: 4px solid #16a34a; background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
      <i class="ti tabler-circle-check fs-4 text-success flex-shrink-0"></i>
      <div class="flex-grow-1">
        <strong>สำเร็จ!</strong> {{ session('success') }}
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  {{-- Header Section --}}
  <div class="approval-header-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title">
          <span class="avatar avatar-sm bg-warning rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
            <i class="ti tabler-clipboard-check fs-5"></i>
          </span>
          ศูนย์อนุมัติคำขอ (เฉพาะผู้ควบคุม)
        </h4>
        <div class="page-sub-title">
          พิจารณา อนุมัติ / ปฏิเสธ คำขอขึ้นทะเบียนใหม่ (QF-QA-02), แจ้งซ่อมบำรุง และแจ้งยกเลิกเครื่องมือวัด
        </div>
      </div>
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#registerToolModal">
          <i class="ti tabler-plus fs-5"></i> ขอขึ้นทะเบียนใหม่ (QF-QA-02)
        </button>
        <div class="pending-alert-badge d-flex align-items-center">
          <i class="ti tabler-clock-hour-4 me-1"></i>
          <span>มีรายการรอพิจารณา</span>
          <span id="badgePendingCount" class="pending-pill-number">{{ $totalPendingCount }}</span>
          <span>รายการ</span>
        </div>
      </div>
    </div>
  </div>

  {{-- 2. ศูนย์อนุมัติคำขอ (Approval Center) - แสดงผล 3 การ์ดหลัก (3 Approval Groups) --}}
  <div class="row g-3 mb-4">
    {{-- กลุ่มที่ 1: รายการคำขอขึ้นทะเบียนเครื่องมือวัด (QF-QA-02) --}}
    <div class="col-12 col-lg-4">
      <div class="approval-group-card group-reg">
        <div>
          <div class="group-card-header mb-3">
            <div class="group-icon-circle group-icon-reg">
              <i class="ti tabler-clipboard-check"></i>
            </div>
            <div>
              <div class="group-badge-title text-primary">กลุ่มที่ 1 • เครื่องมือวัดตัวใหม่</div>
              <h5 class="group-card-title">รายการคำขอขึ้นทะเบียนเครื่องมือวัด</h5>
            </div>
          </div>
          <div class="group-card-metrics mb-3">
            <div class="d-flex align-items-center gap-2">
              <span class="badge rounded-circle p-1 bg-warning text-white"><i class="ti tabler-clock"></i></span>
              <span class="fw-semibold text-secondary">รอดำเนินการ:</span>
            </div>
            <div>
              <span class="group-metric-num text-warning fs-5 fw-bold">{{ $pendingRegCount }}</span>
              <span class="text-muted small ms-1">รายการ</span>
            </div>
          </div>
        </div>
        <div>
          <div class="group-actions">
            <button type="button" class="btn btn-primary btn-group-action" onclick="setQuickTab('registration', document.querySelector('#requestTabNav a[onclick*=\'registration\']'))">
              <i class="ti tabler-list"></i> ดูกลุ่มขึ้นทะเบียน
            </button>
            <button type="button" class="btn btn-outline-primary btn-group-action" data-bs-toggle="modal" data-bs-target="#registerToolModal">
              <i class="ti tabler-plus"></i> ขอขึ้นทะเบียน
            </button>
          </div>
        </div>
      </div>
    </div>

    {{-- กลุ่มที่ 2: รายการอนุมัติแจ้งซ่อม --}}
    <div class="col-12 col-lg-4">
      <div class="approval-group-card group-repair">
        <div>
          <div class="group-card-header mb-3">
            <div class="group-icon-circle group-icon-repair">
              <i class="ti tabler-tool"></i>
            </div>
            <div>
              <div class="group-badge-title text-warning">กลุ่มที่ 2 • ส่งซ่อมบำรุง</div>
              <h5 class="group-card-title">รายการอนุมัติแจ้งซ่อม</h5>
            </div>
          </div>
          <div class="group-card-metrics mb-3">
            <div class="d-flex align-items-center gap-2">
              <span class="badge rounded-circle p-1 bg-warning text-white"><i class="ti tabler-clock"></i></span>
              <span class="fw-semibold text-secondary">รอดำเนินการ:</span>
            </div>
            <div>
              <span class="group-metric-num text-warning fs-5 fw-bold">{{ $pendingRepairCount }}</span>
              <span class="text-muted small ms-1">รายการ</span>
            </div>
          </div>
        </div>
        <div>
          <div class="group-actions">
            <button type="button" class="btn btn-warning text-dark btn-group-action" onclick="setQuickTab('repair', document.querySelector('#requestTabNav a[onclick*=\'repair\']'))">
              <i class="ti tabler-list"></i> ดูกลุ่มแจ้งซ่อม
            </button>
          </div>
        </div>
      </div>
    </div>

    {{-- กลุ่มที่ 3: รายการขออนุมัติยกเลิกใช้งาน --}}
    <div class="col-12 col-lg-4">
      <div class="approval-group-card group-cancel">
        <div>
          <div class="group-card-header mb-3">
            <div class="group-icon-circle group-icon-cancel">
              <i class="ti tabler-trash-x"></i>
            </div>
            <div>
              <div class="group-badge-title text-danger">กลุ่มที่ 3 • ปลดระวาง / ตัดจำหน่าย</div>
              <h5 class="group-card-title">รายการขออนุมัติยกเลิกใช้งาน</h5>
            </div>
          </div>
          <div class="group-card-metrics mb-3">
            <div class="d-flex align-items-center gap-2">
              <span class="badge rounded-circle p-1 bg-warning text-white"><i class="ti tabler-clock"></i></span>
              <span class="fw-semibold text-secondary">รอดำเนินการ:</span>
            </div>
            <div>
              <span class="group-metric-num text-warning fs-5 fw-bold">{{ $pendingCancelCount }}</span>
              <span class="text-muted small ms-1">รายการ</span>
            </div>
          </div>
        </div>
        <div>
          <div class="group-actions">
            <button type="button" class="btn btn-danger btn-group-action" onclick="setQuickTab('cancellation', document.querySelector('#requestTabNav a[onclick*=\'cancellation\']'))">
              <i class="ti tabler-list"></i> ดูกลุ่มขอยกเลิก
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Quick Tabs Section --}}
  <div class="quick-tabs-card mb-4">
    <ul class="nav nav-pills spacious-tabs" id="requestTabNav">
      <li class="nav-item">
        <a class="nav-link {{ $type == 'all' ? 'active' : '' }}" href="javascript:void(0)" onclick="setQuickTab('all', this)">
          <i class="ti tabler-list-details"></i>
          <span>คำขอทั้งหมด</span>
          <span class="badge bg-warning text-dark ms-1" id="tabCountAll">{{ $totalAllCount }}</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $type == 'registration' ? 'active' : '' }}" href="javascript:void(0)" onclick="setQuickTab('registration', this)">
          <i class="ti tabler-file-plus"></i>
          <span>ขอขึ้นทะเบียนใหม่ (QF-QA-02)</span>
          <span class="badge bg-label-primary ms-1" id="tabCountReg">{{ $totalRegCount }}</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $type == 'repair' ? 'active' : '' }}" href="javascript:void(0)" onclick="setQuickTab('repair', this)">
          <i class="ti tabler-tool"></i>
          <span>แจ้งซ่อมเครื่องมือ</span>
          <span class="badge bg-label-warning ms-1" id="tabCountRepair">{{ $totalRepairCount }}</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $type == 'cancellation' ? 'active' : '' }}" href="javascript:void(0)" onclick="setQuickTab('cancellation', this)">
          <i class="ti tabler-trash-x"></i>
          <span>แจ้งขอยกเลิกใช้งาน</span>
          <span class="badge bg-label-danger ms-1" id="tabCountCancel">{{ $totalCancelCount }}</span>
        </a>
      </li>
    </ul>
  </div>

  {{-- Search & Filter Section --}}
  <div class="filter-spacious-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
      <div class="d-flex align-items-center gap-2">
        <i class="ti tabler-filter text-warning fs-5"></i>
        <span class="filter-section-title">
          ตัวกรองและค้นหารายการคำขอ (Search & Filter)
        </span>
      </div>
      <div class="filter-result-count" id="searchResultCount">
        แสดง <strong class="text-primary" id="showingCount">{{ $totalAllCount }}</strong> จากทั้งหมด <span id="totalRequestCount">{{ $totalAllCount }}</span> รายการ
      </div>
    </div>

    <div class="row g-3 align-items-end">
      {{-- 1. ค้นหาคำขอ --}}
      <div class="col-12 col-md-4">
        <label class="filter-label">
          <i class="ti tabler-search text-muted"></i> ค้นหาคำขอ
        </label>
        <div class="input-group">
          <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 7px 0 0 7px; padding: 0.4rem 0.65rem;">
            <i class="ti tabler-search fs-6"></i>
          </span>
          <input type="text" id="filterKeyword" class="form-control filter-control border-start-0 ps-1" placeholder="เลขที่คำขอ, ชื่อเครื่องมือ, ผู้ยื่น, แผนก..." oninput="applyFilters()" style="border-radius: 0 7px 7px 0;">
        </div>
      </div>

      {{-- 2. ประเภทคำขอ --}}
      <div class="col-12 col-sm-6 col-md-3">
        <label class="filter-label">
          ประเภทคำขอ
        </label>
        <select id="filterRequestType" class="form-select filter-control" onchange="syncFromSelectAndFilter()">
          <option value="all">ทุกประเภทคำขอ</option>
          <option value="registration" {{ $type == 'registration' ? 'selected' : '' }}>ขอขึ้นทะเบียนใหม่ (QF-QA-02)</option>
          <option value="repair" {{ $type == 'repair' ? 'selected' : '' }}>แจ้งซ่อมเครื่องมือ</option>
          <option value="cancellation" {{ $type == 'cancellation' ? 'selected' : '' }}>แจ้งขอยกเลิกใช้งาน</option>
        </select>
      </div>

      {{-- 3. สถานะคำขอ --}}
      <div class="col-12 col-sm-6 col-md-3">
        <label class="filter-label">
          <i class="ti tabler-clock-hour-4 text-muted"></i> สถานะคำขอ
        </label>
        <select id="filterStatus" class="form-select filter-control" onchange="applyFilters()">
          <option value="all">ทุกสถานะ</option>
          <option value="pending" selected>รอผู้ควบคุมอนุมัติ (Pending)</option>
          <option value="approved">อนุมัติแล้ว (Approved)</option>
          <option value="rejected">ปฏิเสธ / ไม่อนุมัติ (Rejected)</option>
          <option value="returned">ส่งกลับแก้ไข (Returned)</option>
        </select>
      </div>

      {{-- 4. ปุ่มรีเซ็ตตัวกรอง --}}
      <div class="col-12 col-md-2">
        <button type="button" class="btn btn-reset-filter w-100 d-flex align-items-center justify-content-center gap-1" onclick="resetFilters()">
          <i class="ti tabler-refresh"></i>
          <span>รีเซ็ตตัวกรอง</span>
        </button>
      </div>
    </div>
  </div>

  @php
    $allRequestsMap = [];
    foreach($allRequests ?? [] as $rItem) {
      $r = (array) $rItem;
      if (!empty($r['part2_data']) && is_string($r['part2_data'])) {
        $p2 = json_decode($r['part2_data'], true);
        if (is_array($p2)) {
          $r = array_merge($r, $p2);
        }
      }
      if (!empty($r['request_no'])) {
        $allRequestsMap[$r['request_no']] = $r;
      }
    }
  @endphp

  {{-- Embed Safe JSON Map for Instant Access Without Broken Quotes --}}
  <script id="calibration-requests-data" type="application/json">
    {!! json_encode($allRequestsMap, JSON_UNESCAPED_UNICODE) !!}
  </script>

  {{-- Request List Table --}}
  <div class="table-card">
    <div class="table-responsive">
      <table class="table table-hover align-middle datatable" id="requestsTable">
        <thead>
          <tr>
            <th style="width: 12%;">เลขที่คำขอ</th>
            <th style="width: 13%;">ประเภทคำขอ</th>
            <th style="width: 28%;">รหัส / ชื่อเครื่องมือวัด</th>
            <th style="width: 15%;">ผู้ยื่นคำขอ / แผนก</th>
            <th style="width: 10%;">วันที่ยื่น</th>
            <th style="width: 12%;">สถานะ</th>
            <th class="text-center" style="width: 10%;">การดำเนินการ</th>
          </tr>
        </thead>
        <tbody id="requestTableBody">
          @forelse($allRequests ?? [] as $reqObj)
            @php
              $req = (array) $reqObj;
              if (!empty($req['part2_data']) && is_string($req['part2_data'])) {
                $p2 = json_decode($req['part2_data'], true);
                if (is_array($p2)) {
                  $req = array_merge($req, $p2);
                }
              }
              $reqType = strtolower($req['type'] ?? 'registration');
              $reqStatus = strtolower($req['status'] ?? 'pending');
              $isPending = in_array($reqStatus, ['pending', 'pending_approval']);
              $isRejected = in_array($reqStatus, ['rejected_for_revision', 'returned', 'need_revision']);
              $isApproved = in_array($reqStatus, ['approved', 'approved_repair', 'approved_decommission']);
              $isDenied = in_array($reqStatus, ['rejected', 'denied']);

              $statusFilterVal = $isPending ? 'pending' : ($isRejected ? 'returned' : ($isDenied ? 'rejected' : 'approved'));
              $jsonReq = htmlspecialchars(json_encode($req, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
            @endphp
            <tr class="table-request-item" data-type="{{ $reqType }}" data-status="{{ $statusFilterVal }}" data-dept="{{ $req['department'] ?? '' }}" data-search="{{ $req['request_no'] ?? '' }} {{ $req['equipment_name'] ?? '' }} {{ $req['brand'] ?? '' }} {{ $req['serial_number'] ?? '' }} {{ $req['requested_by'] ?? '' }} {{ $req['department'] ?? '' }} {{ $req['equipment_id'] ?? '' }}">
              <td>
                <a href="{{ route('calibration-equipment-detail', $req['request_no'] ?? ($req['equipment_id'] ?? '')) }}" class="req-code-active text-decoration-none" title="คลิกเปิดหน้าดูรายละเอียด">
                  {{ $req['request_no'] }}
                </a>
                @if(!empty($req['equipment_id']))
                  <div class="mt-1">
                    <a href="{{ route('calibration-equipment-detail', $req['equipment_id']) }}" class="badge bg-label-success font-monospace text-decoration-none" style="font-size: 0.74rem;" title="คลิกดูประวัติเครื่องมือ">
                      {{ $req['equipment_id'] }}
                    </a>
                  </div>
                @endif
              </td>
              <td>
                @if($reqType === 'registration')
                  <span class="type-badge-reg">
                    ขอขึ้นทะเบียน (QF-QA-02)
                  </span>
                @elseif($reqType === 'repair')
                  <span class="type-badge-repair">
                    แจ้งซ่อมเครื่องมือ
                  </span>
                @else
                  <span class="type-badge-cancel">
                    ขอยกเลิกใช้งาน (QF-QA-05)
                  </span>
                @endif
              </td>
              <td>
                <div class="tool-name-title">{{ $req['equipment_name'] ?? '-' }}</div>
                <div class="tool-name-sub">
                  {{ $req['brand'] ?? '-' }}
                  @if(!empty($req['serial_number']) && $req['serial_number'] !== '-')
                    (SN: {{ $req['serial_number'] }})
                  @endif
                  @if(!empty($req['measurement_range']) && $req['measurement_range'] !== '-')
                    | ย่านวัด: {{ $req['measurement_range'] }}
                  @endif
                  @if(!empty($req['damage_symptom']) && $req['damage_symptom'] !== '-')
                    | อาการ: {{ \Illuminate\Support\Str::limit($req['damage_symptom'], 45) }}
                  @endif
                  @if(!empty($req['cancel_reason']) && $req['cancel_reason'] !== '-')
                    | สาเหตุ: {{ \Illuminate\Support\Str::limit($req['cancel_reason'], 45) }}
                  @endif
                </div>
                @if(!empty($req['attachment_path']))
                  <div class="mt-1">
                    <a href="{{ asset($req['attachment_path']) }}" target="_blank" class="badge bg-label-info text-decoration-none">
                      <i class="ti tabler-paperclip me-1"></i> ดูไฟล์แนบ/รูปภาพ
                    </a>
                  </div>
                @endif
                @if(($isRejected || $isDenied) && !empty($req['action_comment']))
                  <div class="mt-1.5 p-1.5 rounded small" style="background: #fef2f2; border: 1px dashed #fca5a5; font-size: 0.75rem; color: #991b1b;">
                    <i class="ti tabler-alert-circle me-1"></i> <strong>เหตุผลที่ตีกลับ/ปฏิเสธ:</strong> {{ $req['action_comment'] }}
                  </div>
                @endif
              </td>
              <td>
                <div class="requester-name">{{ $req['requested_by'] ?? '-' }}</div>
                <div class="requester-dept">
                  <i class="ti tabler-building"></i> แผนก {{ $req['department'] ?? '-' }}
                </div>
              </td>
              <td>
                <span class="date-text">{{ !empty($req['created_at']) ? date('d M Y', strtotime($req['created_at'])) : '-' }}</span>
              </td>
              <td>
                @if($isPending)
                  <span class="status-badge-pending">
                    <i class="ti tabler-clock"></i> รอผู้ควบคุมอนุมัติ
                  </span>
                @elseif($isRejected)
                  <span class="status-badge-pending" style="color: #dc2626; background: #fef2f2; border-color: #fecaca;">
                    <i class="ti tabler-arrow-back-up"></i> ตีกลับให้แก้ไข
                  </span>
                @elseif($isDenied)
                  <span class="status-badge-pending" style="color: #991b1b; background: #fee2e2; border-color: #fca5a5;">
                    <i class="ti tabler-circle-x"></i> ปฏิเสธคำขอ
                  </span>
                @else
                  <span class="status-badge-approved">
                    <i class="ti tabler-circle-check"></i> {{ $req['status_label'] ?? 'อนุมัติแล้ว' }}
                  </span>
                @endif
              </td>
              <td>
                <div class="action-buttons-wrap">
                  <div class="dropdown">
                    <button type="button" class="btn btn-sm action-dot-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" title="การดำเนินการ">
                      <i class="ti tabler-dots-vertical fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-1">
                      <li>
                        <a class="dropdown-item d-flex align-items-center py-2 text-info fw-medium btn-open-request-detail" href="javascript:void(0);" data-req-no="{{ $req['request_no'] }}" onclick="openViewRequestDetailModal('{{ $req['request_no'] }}')">
                          <i class="ti tabler-eye me-2 fs-5"></i>
                          <span>ดูรายละเอียด (Modal)</span>
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item d-flex align-items-center py-2 text-primary fw-medium" href="{{ url('/calibration/detail/' . ($req['request_no'] ?? ($req['equipment_id'] ?? ''))) }}" onclick="window.location.href=this.href;">
                          <i class="ti tabler-file-analytics me-2 fs-5"></i>
                          <span>หน้าดูรายละเอียด (Full Page)</span>
                        </a>
                      </li>
                      <li><hr class="dropdown-divider my-1"></li>
                      @if($isPending)
                        @if($reqType === 'registration')
                          <li>
                            <a class="dropdown-item d-flex align-items-center py-2 text-success fw-medium" href="javascript:void(0);" onclick="openPart2Modal('{{ $req['request_no'] }}')">
                              <i class="ti tabler-clipboard-check me-2 fs-5"></i>
                              <span>กรอกข้อมูล / อนุมัติ (Part 2)</span>
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item d-flex align-items-center py-2 text-danger" href="javascript:void(0);" onclick="openRejectRevisionModal('{{ $req['request_no'] }}', '{{ addslashes($req['equipment_name'] ?? '') }}', '{{ addslashes($req['requested_by'] ?? '') }}')">
                              <i class="ti tabler-arrow-back-up me-2 fs-5"></i>
                              <span>ตีกลับคำขอ (REJECTED)</span>
                            </a>
                          </li>
                        @else
                          <li>
                            <a class="dropdown-item d-flex align-items-center py-2 text-warning fw-medium" href="javascript:void(0);" onclick="openQFQA05Modal('{{ $req['request_no'] }}', '{{ $reqType }}')">
                              <i class="ti tabler-clipboard-check me-2 fs-5"></i>
                              <span>พิจารณาอนุมัติ (QF-QA-05)</span>
                            </a>
                          </li>
                        @endif
                      @elseif($isRejected)
                        @if($reqType === 'registration')
                          <li>
                            <a class="dropdown-item d-flex align-items-center py-2 text-primary fw-medium" href="javascript:void(0);" onclick="openResubmitModal({{ $jsonReq }})">
                              <i class="ti tabler-edit me-2 fs-5"></i>
                              <span>แก้ไขคำขอ (Resubmit)</span>
                            </a>
                          </li>
                        @endif
                      @else
                        <li>
                          <a class="dropdown-item d-flex align-items-center py-2 text-success fw-medium" href="{{ route('calibration-history') }}">
                            <i class="ti tabler-book me-2 fs-5"></i>
                            <span>ดูสมุดประวัติ (QF-QA-04)</span>
                          </a>
                        </li>
                      @endif
                      @if(!empty($req['attachment_path']))
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                          <a class="dropdown-item d-flex align-items-center py-2 text-info" href="{{ asset($req['attachment_path']) }}" target="_blank">
                            <i class="ti tabler-paperclip me-2 fs-5"></i>
                            <span>ดูไฟล์แนบ</span>
                          </a>
                        </li>
                      @endif
                    </ul>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr id="emptyTableRow">
              <td colspan="7" class="text-center py-5 text-muted">
                <i class="ti tabler-inbox fs-1 d-block mb-2 text-secondary"></i>
                <div class="fw-bold mb-1">ยังไม่มีรายการคำขอในระบบ</div>
                <div class="small">ข้อมูลจะปรากฏที่นี่เมื่อมีการยื่นแบบฟอร์มขอขึ้นทะเบียน แจ้งซ่อม หรือขอยกเลิกใช้งาน</div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

      {{-- Empty State --}}
      <div id="noResultsState" class="text-center py-5 d-none">
        <div class="avatar avatar-lg bg-label-secondary mx-auto mb-2 rounded-circle p-2">
          <i class="ti tabler-search-off fs-3"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">ไม่พบรายการคำขอที่ตรงกับเงื่อนไขการค้นหา</h6>
        <p class="text-muted small mb-3" style="font-size: 0.78rem;">ลองปรับเปลี่ยนคำค้นหา หรือกดปุ่ม "รีเซ็ตตัวกรอง" เพื่อดูรายการคำขอทั้งหมด</p>
        <button type="button" class="btn btn-sm btn-outline-primary px-3 py-1.5 rounded-pill" onclick="resetFilters()" style="font-size: 0.78rem;">
          <i class="ti tabler-refresh me-1"></i> รีเซ็ตตัวกรองทั้งหมด
        </button>
      </div>
    </div>
  </div>

</div>

{{-- MODALS: ระบบขอขึ้นทะเบียน QF-QA-02 ส่วนที่ 1, ส่วนที่ 2 สำหรับเจ้าหน้าที่ควบคุม, การตีกลับแก้ไข และการส่งใหม่ --}}
@include('content.calibration.partials.modal-register-qf-qa-02')
@include('content.calibration.partials.modal-approve-part2-qf-qa-02')
@include('content.calibration.partials.modal-reject-revision-qf-qa-02')
@include('content.calibration.partials.modal-resubmit-qf-qa-02')
@include('content.calibration.partials.modal-approve-qf-qa-05')
@include('content.calibration.partials.modal-view-request-detail')

{{-- MODAL: ยืนยันการอนุมัติคำขอ --}}
<div class="modal fade" id="modalApproveConfirm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
      <div class="modal-header bg-success text-white py-3 px-4">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2 mb-0" style="font-size: 1.05rem;">
          <i class="ti tabler-clipboard-check fs-4"></i>
          ยืนยันการอนุมัติคำขอ
        </h5>
      </div>
      <form id="formApproveAction" onsubmit="executeApprove(event)">
        <div class="modal-body p-4">
          <div class="alert alert-success py-2 px-3 small mb-3 rounded-3" style="font-size: 0.82rem;">
            คุณกำลังพิจารณาอนุมัติคำขอ: <strong id="approveReqNo">REQ-XXX</strong>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold text-muted small" style="font-size: 0.8rem;">เครื่องมือวัด:</label>
            <div id="approveToolName" class="fw-bold text-dark" style="font-size: 0.9rem;"></div>
          </div>
          <div id="regExtraFields" class="mb-3 d-none">
            <label class="form-label fw-bold small" style="font-size: 0.8rem;">กำหนดรหัสควบคุมเครื่องมือวัด (Control No.) <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="controlNoInput" placeholder="เช่น KW-CAL-150" style="font-size: 0.85rem;">
          </div>
          <div class="mb-2">
            <label class="form-label fw-bold small" style="font-size: 0.8rem;">บันทึกความเห็นของผู้ควบคุม (Optional)</label>
            <textarea class="form-control" rows="3" placeholder="ระบุเงื่อนไขเพิ่มเติม หรือคำแนะนำการใช้งาน" style="font-size: 0.85rem;"></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light px-4 py-2">
          <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal" style="font-size: 0.82rem;">ยกเลิก</button>
          <button type="submit" class="btn btn-success px-4 d-inline-flex align-items-center gap-1 shadow-sm" style="font-size: 0.82rem;">
            <i class="ti tabler-check"></i> ยืนยันอนุมัติคำขอ
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- MODAL: ปฏิเสธคำขอ --}}
<div class="modal fade" id="modalRejectConfirm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
      <div class="modal-header bg-danger text-white py-3 px-4">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2 mb-0" style="font-size: 1.05rem;">
          <i class="ti tabler-alert-circle fs-4"></i>
          ปฏิเสธคำขอ
        </h5>
      </div>
      <form id="formRejectAction" onsubmit="executeReject(event)">
        <div class="modal-body p-4">
          <div class="alert alert-danger py-2 px-3 small mb-3 rounded-3" style="font-size: 0.82rem;">
            ปฏิเสธคำขอ: <strong id="rejectReqNo">REQ-XXX</strong>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold text-muted small" style="font-size: 0.8rem;">เครื่องมือวัด:</label>
            <div id="rejectToolName" class="fw-bold text-dark" style="font-size: 0.9rem;"></div>
          </div>
          <div class="mb-2">
            <label class="form-label fw-bold small" style="font-size: 0.8rem;">เหตุผลที่ปฏิเสธ / ส่งกลับแก้ไข <span class="text-danger">*</span></label>
            <textarea class="form-control" rows="3" placeholder="ระบุเหตุผล เช่น เอกสารประกอบไม่ถูกต้อง, ข้อมูลสเปกไม่ครบถ้วน ฯลฯ" required style="font-size: 0.85rem;"></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light px-4 py-2">
          <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal" style="font-size: 0.82rem;">ยกเลิก</button>
          <button type="submit" class="btn btn-danger px-4 d-inline-flex align-items-center gap-1 shadow-sm" style="font-size: 0.82rem;">
            <i class="ti tabler-x"></i> ยืนยันการปฏิเสธ
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
let requestsDataTable = null;

function initRequestsDataTable() {
  if (typeof $.fn.DataTable !== 'undefined' && $('#requestsTable').length) {
    if ($.fn.DataTable.isDataTable('#requestsTable')) {
      requestsDataTable = $('#requestsTable').DataTable();
      return;
    }

    // Connect custom filters to DataTables draw
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
      if (settings.nTable.id !== 'requestsTable') return true;

      const row = settings.aoData[dataIndex].nTr;
      if (!row) return true;

      const rowType = row.getAttribute('data-type') || '';
      const rowStatus = row.getAttribute('data-status') || '';
      const rowSearch = (row.getAttribute('data-search') || '').toLowerCase();

      const reqTypeEl = document.getElementById('filterRequestType');
      const statusEl = document.getElementById('filterStatus');
      const keywordEl = document.getElementById('filterKeyword');

      const requestType = reqTypeEl ? reqTypeEl.value : 'all';
      const status = statusEl ? statusEl.value : 'all';
      const keyword = keywordEl ? keywordEl.value.trim().toLowerCase() : '';

      const matchType = (requestType === 'all') || (rowType === requestType);
      const matchStatus = (status === 'all') || (rowStatus === status);
      const matchKeyword = !keyword || rowSearch.includes(keyword);

      return matchType && matchStatus && matchKeyword;
    });

    requestsDataTable = $('#requestsTable').DataTable({
      autoWidth: false,
      responsive: false,
      pageLength: 10,
      order: [],
      columnDefs: [
        { targets: -1, orderable: false, searchable: false }
      ],
      language: {
        lengthMenu: "แสดง _MENU_ รายการ",
        info: "แสดง _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
        infoEmpty: "ไม่มีรายการคำขอ",
        infoFiltered: "(กรองจากทั้งหมด _MAX_ รายการ)",
        zeroRecords: "ไม่พบข้อมูลที่ค้นหา",
        emptyTable: "ไม่มีข้อมูลในตาราง",
        paginate: {
          first: '<i class="ti tabler-chevrons-left"></i>',
          previous: '<i class="ti tabler-chevron-left"></i>',
          next: '<i class="ti tabler-chevron-right"></i>',
          last: '<i class="ti tabler-chevrons-right"></i>'
        }
      },
      dom: '<"row px-4 py-3 m-0 align-items-center"<"col-sm-12 col-md-6 d-flex align-items-center gap-2"l><"col-sm-12 col-md-6 d-flex justify-content-md-end text-muted small"i>>t<"row px-4 py-3 m-0 align-items-center"<"col-12 d-flex justify-content-md-end"p>>'
    });
  }
}

// Filter state logic
function applyFilters() {
  if (requestsDataTable) {
    requestsDataTable.draw();
    const info = requestsDataTable.page.info();
    const showingCountEl = document.getElementById('showingCount');
    if (showingCountEl) showingCountEl.textContent = info.recordsDisplay;
    const noResultsState = document.getElementById('noResultsState');
    if (noResultsState) {
      if (info.recordsDisplay === 0) noResultsState.classList.remove('d-none');
      else noResultsState.classList.add('d-none');
    }
    return;
  }

  const keyword = (document.getElementById('filterKeyword')?.value || '').trim().toLowerCase();
  const requestType = document.getElementById('filterRequestType')?.value || 'all';
  const status = document.getElementById('filterStatus')?.value || 'all';

  const rows = document.querySelectorAll('#requestTableBody .table-request-item');
  let visibleCount = 0;

  rows.forEach(row => {
    const rowType = row.getAttribute('data-type');
    const rowStatus = row.getAttribute('data-status');
    const rowSearch = (row.getAttribute('data-search') || '').toLowerCase();

    // Check Type condition
    const matchType = (requestType === 'all') || (rowType === requestType);

    // Check Status condition
    const matchStatus = (status === 'all') || (rowStatus === status);

    // Check Keyword condition
    const matchKeyword = !keyword || rowSearch.includes(keyword);

    if (matchType && matchStatus && matchKeyword) {
      row.style.display = '';
      visibleCount++;
    } else {
      row.style.display = 'none';
    }
  });

  // Update counts
  const showingCountEl = document.getElementById('showingCount');
  if (showingCountEl) showingCountEl.textContent = visibleCount;

  // Empty state handling
  const noResultsState = document.getElementById('noResultsState');
  const emptyTableRow = document.getElementById('emptyTableRow');
  if (emptyTableRow) {
    if (rows.length === 0) {
      emptyTableRow.style.display = '';
      if (noResultsState) noResultsState.classList.add('d-none');
    } else {
      emptyTableRow.style.display = 'none';
      if (noResultsState) {
        if (visibleCount === 0) {
          noResultsState.classList.remove('d-none');
        } else {
          noResultsState.classList.add('d-none');
        }
      }
    }
  } else if (noResultsState) {
    if (visibleCount === 0) {
      noResultsState.classList.remove('d-none');
    } else {
      noResultsState.classList.add('d-none');
    }
  }
}

// Quick Tab Filter Click Handler
function setQuickTab(type, el) {
  const navLinks = document.querySelectorAll('#requestTabNav .nav-link');
  navLinks.forEach(link => link.classList.remove('active'));
  if (el) el.classList.add('active');

  const filterTypeSelect = document.getElementById('filterRequestType');
  if (filterTypeSelect) {
    filterTypeSelect.value = type;
  }

  applyFilters();
}

// Sync from Request Type Select to Quick Tab
function syncFromSelectAndFilter() {
  const selectedType = document.getElementById('filterRequestType').value;
  const navLinks = document.querySelectorAll('#requestTabNav .nav-link');

  navLinks.forEach(link => {
    link.classList.remove('active');
    const hrefAttr = link.getAttribute('onclick') || '';
    if (selectedType === 'all' && hrefAttr.includes("'all'")) {
      link.classList.add('active');
    } else if (selectedType === 'registration' && hrefAttr.includes("'registration'")) {
      link.classList.add('active');
    } else if (selectedType === 'repair' && hrefAttr.includes("'repair'")) {
      link.classList.add('active');
    } else if (selectedType === 'cancellation' && hrefAttr.includes("'cancellation'")) {
      link.classList.add('active');
    }
  });

  applyFilters();
}

// Reset all filters
function resetFilters() {
  document.getElementById('filterKeyword').value = '';
  document.getElementById('filterRequestType').value = 'all';
  document.getElementById('filterStatus').value = 'all';

  const allTab = document.querySelector('#requestTabNav .nav-link');
  if (allTab) {
    const navLinks = document.querySelectorAll('#requestTabNav .nav-link');
    navLinks.forEach(link => link.classList.remove('active'));
    allTab.classList.add('active');
  }

  applyFilters();
}

// Modal handling
let currentActiveRowReq = null;

function openApproveModal(reqNo, toolName, reqType) {
  currentActiveRowReq = reqNo;
  document.getElementById('approveReqNo').textContent = reqNo;
  document.getElementById('approveToolName').textContent = toolName;

  const regExtra = document.getElementById('regExtraFields');
  if (reqType === 'registration') {
    regExtra.classList.remove('d-none');
    document.getElementById('controlNoInput').value = 'KW-CAL-' + Math.floor(150 + Math.random() * 50);
  } else {
    regExtra.classList.add('d-none');
  }

  const modal = new bootstrap.Modal(document.getElementById('modalApproveConfirm'));
  modal.show();
}

function executeApprove(e) {
  e.preventDefault();
  const modalEl = document.getElementById('modalApproveConfirm');
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();

  alert('อนุมัติคำขอ ' + currentActiveRowReq + ' เรียบร้อยแล้ว!');

  const rows = document.querySelectorAll('#requestTableBody .table-request-item');
  rows.forEach(row => {
    if (row.getAttribute('data-search').includes(currentActiveRowReq)) {
      row.setAttribute('data-status', 'approved');
      const statusTd = row.children[5];
      if (statusTd) {
        statusTd.innerHTML = '<span class="status-badge-approved"><i class="ti tabler-circle-check"></i> อนุมัติแล้ว</span>';
      }
      const actionTd = row.children[6];
      if (actionTd) {
        actionTd.innerHTML = '<div class="text-center"><span class="status-text-issued"><i class="ti tabler-check"></i> ออกรหัสแล้ว</span></div>';
      }
    }
  });

  let pendingCount = 0;
  document.querySelectorAll('#requestTableBody .table-request-item').forEach(r => {
    if (r.getAttribute('data-status') === 'pending') pendingCount++;
  });
  const badgePending = document.getElementById('badgePendingCount');
  if (badgePending) badgePending.textContent = pendingCount;

  applyFilters();
}

function openRejectModal(reqNo, toolName) {
  currentActiveRowReq = reqNo;
  document.getElementById('rejectReqNo').textContent = reqNo;
  document.getElementById('rejectToolName').textContent = toolName;

  const modal = new bootstrap.Modal(document.getElementById('modalRejectConfirm'));
  modal.show();
}

function executeReject(e) {
  e.preventDefault();
  const modalEl = document.getElementById('modalRejectConfirm');
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();

  alert('ปฏิเสธคำขอ ' + currentActiveRowReq + ' เรียบร้อยแล้ว');

  const rows = document.querySelectorAll('#requestTableBody .table-request-item');
  rows.forEach(row => {
    if (row.getAttribute('data-search').includes(currentActiveRowReq)) {
      row.setAttribute('data-status', 'rejected');
      const statusTd = row.children[5];
      if (statusTd) {
        statusTd.innerHTML = '<span class="status-badge-rejected"><i class="ti tabler-x"></i> ปฏิเสธคำขอ</span>';
      }
      const actionTd = row.children[6];
      if (actionTd) {
        actionTd.innerHTML = '<div class="text-center"><span class="status-text-resend">ให้ส่ง Calibrate ใหม่</span></div>';
      }
    }
  });

  applyFilters();
}

// Modal QF-QA-02 ส่วนที่ 2: สำหรับเจ้าหน้าที่ควบคุมเครื่องมือกดปุ่ม "กรอกข้อมูล"
function openPart2Modal(data) {
  if (typeof data === 'string') {
    if (window.calibrationRequestsMap && window.calibrationRequestsMap[data]) {
      data = window.calibrationRequestsMap[data];
    } else {
      try { data = JSON.parse(data); } catch(e) { data = { request_no: data }; }
    }
  }
  if (!data) data = { request_no: '-' };
  document.getElementById('part2_request_no').value = data.request_no || '';
  document.getElementById('part1_badge_req_no').textContent = data.request_no || 'REQ-REG-XXXX';
  document.getElementById('part1_tool_name').textContent = data.equipment_name || '-';
  document.getElementById('part1_brand').textContent = data.brand || '-';
  document.getElementById('part1_category').textContent = data.category || '-';
  document.getElementById('part1_serial_no').textContent = data.serial_number || '-';
  document.getElementById('part1_department').textContent = data.department || '-';
  document.getElementById('part1_range').textContent = data.measurement_range || '-';
  document.getElementById('part1_tolerance').textContent = data.acceptable_error || '-';
  document.getElementById('part1_requested_by').textContent = data.requested_by || '-';

  const attachContainer = document.getElementById('part1_attachment_container');
  if (attachContainer) {
    if (data.attachment_path) {
      const href = (data.attachment_path.startsWith('http') || data.attachment_path.startsWith('/')) ? data.attachment_path : ('/' + data.attachment_path);
      attachContainer.innerHTML = `<a href="${href}" target="_blank" class="badge bg-label-info text-decoration-none"><i class="ti tabler-paperclip me-1"></i> ดูไฟล์แนบ/รูปภาพ</a>`;
    } else {
      attachContainer.innerHTML = `<span class="text-muted small">- ไม่มีไฟล์แนบ -</span>`;
    }
  }

  // Pre-fill Part 2 fields according to specification table
  const defaultId = data.equipment_id || ('ICM-' + Math.floor(25 + Math.random() * 70));
  document.getElementById('part2_equipment_id').value = defaultId;
  document.getElementById('part2_calibration_frequency').value = data.calibration_frequency || 'ทุกๆ 1 ปี';
  document.getElementById('part2_calibration_location').value = data.calibration_location || 'สอบเทียบภายใน (Internal Lab)';
  if (typeof toggleExternalInstitute === 'function') {
    toggleExternalInstitute(document.getElementById('part2_calibration_location').value);
  }
  if (data.external_institute && document.getElementById('part2_external_institute')) {
    document.getElementById('part2_external_institute').value = data.external_institute;
  }

  const modal = new bootstrap.Modal(document.getElementById('modalApprovePart2'));
  modal.show();
}

// Modal ตีกลับคำขอ (REJECTED FOR REVISION): บังคับระบุเหตุผล (Remark Mandatory)
function openRejectRevisionModal(reqNo, toolName, requester) {
  document.getElementById('reject_request_no').value = reqNo;
  document.getElementById('reject_display_req_no').textContent = reqNo;
  document.getElementById('reject_display_tool_name').textContent = toolName || '-';
  document.getElementById('reject_display_requester').textContent = requester || '-';
  document.getElementById('reject_reason_text').value = '';

  const modal = new bootstrap.Modal(document.getElementById('modalRejectRevision'));
  modal.show();
}

// Modal ปลดล็อกให้ผู้ขอแก้ไขและส่งคำขออีกครั้ง (Edit & Resubmit)
function openResubmitModal(data) {
  if (typeof data === 'string') {
    if (window.calibrationRequestsMap && window.calibrationRequestsMap[data]) {
      data = window.calibrationRequestsMap[data];
    } else {
      try { data = JSON.parse(data); } catch(e) { data = { request_no: data }; }
    }
  }
  if (!data) data = { request_no: '-' };
  document.getElementById('resubmit_request_no').value = data.request_no || '';
  document.getElementById('resubmit_badge_req_no').textContent = data.request_no || 'REQ-REG-XXXX';
  document.getElementById('resubmit_reject_reason').textContent = data.reject_reason || 'เอกสารแนบไม่ครบถ้วน หรือรูปถ่ายมองไม่เห็น Serial Number กรุณาแก้ไขข้อมูลและแนบไฟล์เพิ่มเติม';
  document.getElementById('resubmit_equipment_name').value = data.equipment_name || '';
  document.getElementById('resubmit_brand').value = data.brand || '';
  document.getElementById('resubmit_category').value = data.category || '';
  document.getElementById('resubmit_serial_number').value = data.serial_number || '';
  if (data.department && document.getElementById('resubmit_department')) {
    document.getElementById('resubmit_department').value = data.department;
  }
  document.getElementById('resubmit_measurement_range').value = data.measurement_range || '';
  document.getElementById('resubmit_acceptable_error').value = data.acceptable_error || '';

  const modal = new bootstrap.Modal(document.getElementById('modalResubmitRequest'));
  modal.show();
}

// Modal QF-QA-05: สำหรับเจ้าหน้าที่ควบคุมพิจารณาอนุมัติส่งซ่อม / อนุมัติยกเลิกเครื่องมือวัด
function openQFQA05Modal(data, type) {
  if (typeof data === 'string') {
    if (window.calibrationRequestsMap && window.calibrationRequestsMap[data]) {
      data = window.calibrationRequestsMap[data];
    } else {
      try { data = JSON.parse(data); } catch(e) { data = { request_no: data }; }
    }
  }
  if (!data) data = { request_no: '-' };
  type = type || data.type || (data.request_no && data.request_no.includes('REP') ? 'repair' : 'cancellation');

  document.getElementById('qf05_request_no').value = data.request_no || '';
  document.getElementById('qf05_request_type').value = type;
  document.getElementById('qf05_equipment_id').value = data.equipment_id || '';

  document.getElementById('qf05_display_req_no').textContent = data.request_no || 'REQ-XXXX';
  document.getElementById('qf05_display_equipment_id').textContent = data.equipment_id || '-';
  document.getElementById('qf05_display_tool_name').textContent = data.equipment_name || '-';
  document.getElementById('qf05_display_serial_no').textContent = data.serial_number || '-';
  document.getElementById('qf05_display_department').textContent = data.department || '-';

  const reasonText = data.damage_symptom || data.cancel_reason || data.reason_detail || '-';
  document.getElementById('qf05_display_reason').textContent = reasonText;
  document.getElementById('qf05_display_requester_info').textContent = (data.requested_by || '-') + ' (' + (data.created_at || '-') + ')';

  // Toggle Header and Badges based on type
  const badgeType = document.getElementById('qf05_badge_type');
  const icon = document.getElementById('qf05_header_icon');
  const iconBox = document.getElementById('qf05_header_icon_box');
  const labelReason = document.getElementById('qf05_label_reason');
  const methodWrapper = document.getElementById('wrapper_repair_method');
  const extWrapper = document.getElementById('wrapper_external_institute');
  const verifyWrapper = document.getElementById('wrapper_verification_result');

  if (type === 'repair') {
    badgeType.className = 'badge bg-label-warning';
    badgeType.textContent = 'แบบฟอร์มแจ้งส่งซ่อมเครื่องมือวัด (QF-QA-05)';
    icon.className = 'ti tabler-tool fs-2';
    iconBox.style.background = 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)';
    labelReason.textContent = 'อาการชำรุด / ปัญหา:';
    if (methodWrapper) methodWrapper.classList.remove('d-none');
    if (extWrapper) extWrapper.classList.remove('d-none');
    if (verifyWrapper) verifyWrapper.classList.remove('d-none');
    document.getElementById('c_decision_repair').checked = true;
    document.getElementById('m_decision_approve').checked = true;
  } else {
    badgeType.className = 'badge bg-label-danger';
    badgeType.textContent = 'แบบฟอร์มแจ้งยกเลิกเครื่องมือวัด (QF-QA-05)';
    icon.className = 'ti tabler-trash-x fs-2';
    iconBox.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
    labelReason.textContent = 'เหตุผลที่ขอยกเลิก:';
    if (methodWrapper) methodWrapper.classList.add('d-none');
    if (extWrapper) extWrapper.classList.add('d-none');
    if (verifyWrapper) verifyWrapper.classList.add('d-none');
    document.getElementById('c_decision_cancel').checked = true;
    document.getElementById('m_decision_cancel').checked = true;
  }

  // Pre-fill existing QF-QA-05 data if already processed
  if (data.qf_qa_05) {
    if (data.qf_qa_05.controller_remarks) {
      document.getElementById('qf05_controller_remarks').value = data.qf_qa_05.controller_remarks;
    }
    if (data.qf_qa_05.external_institute && document.getElementById('qf05_external_institute')) {
      document.getElementById('qf05_external_institute').value = data.qf_qa_05.external_institute;
    }
    if (data.qf_qa_05.manager_remarks && document.getElementById('qf05_manager_remarks')) {
      document.getElementById('qf05_manager_remarks').value = data.qf_qa_05.manager_remarks;
    }
  }

  // File attachment link
  const attachContainer = document.getElementById('qf05_attachment_container');
  if (attachContainer) {
    if (data.attachment_path) {
      const href = (data.attachment_path.startsWith('http') || data.attachment_path.startsWith('/')) ? data.attachment_path : ('/' + data.attachment_path);
      attachContainer.innerHTML = `<a href="${href}" target="_blank" class="badge bg-label-info text-decoration-none"><i class="ti tabler-paperclip me-1"></i> ดูไฟล์แนบ / รูปถ่ายอาการชำรุด</a>`;
    } else {
      attachContainer.innerHTML = '';
    }
  }

  handleControllerDecisionChange(type === 'repair' ? 'ดำเนินการส่งซ่อม/สอบเทียบ' : 'อนุมัติการยกเลิกใช้งาน');

  const modal = new bootstrap.Modal(document.getElementById('modalApproveQFQA05'));
  modal.show();
}

// Modal สำหรับดูรายละเอียดคำขอ (Read-Only Detail Modal)
function openViewRequestDetailModal(dataInput) {
  let data = dataInput;
  if (typeof dataInput === 'string') {
    if (window.calibrationRequestsMap && window.calibrationRequestsMap[dataInput]) {
      data = window.calibrationRequestsMap[dataInput];
    } else {
      try { data = JSON.parse(dataInput); } catch(e) { data = { request_no: dataInput }; }
    }
  }
  if (!data) data = { request_no: dataInput || '-' };

  // Request No
  document.getElementById('vr_req_no').textContent = data.request_no || '-';

  // Request Type Badge
  const typeBadge = document.getElementById('vr_type_badge');
  const type = data.type || (data.request_no && data.request_no.includes('REP') ? 'repair' : (data.request_no && data.request_no.includes('CAN') ? 'cancellation' : 'registration'));
  if (type === 'repair') {
    typeBadge.className = 'badge bg-label-warning px-3 py-1.5';
    typeBadge.textContent = 'แจ้งส่งซ่อมเครื่องมือวัด (QF-QA-05)';
  } else if (type === 'cancellation') {
    typeBadge.className = 'badge bg-label-danger px-3 py-1.5';
    typeBadge.textContent = 'ขอยกเลิกใช้งานเครื่องมือวัด (QF-QA-05)';
  } else {
    typeBadge.className = 'badge bg-label-primary px-3 py-1.5';
    typeBadge.textContent = 'ขอขึ้นทะเบียน (QF-QA-02)';
  }

  // Status Badge
  const statusBadge = document.getElementById('vr_status_badge');
  const rawStatus = (data.status || 'pending').toLowerCase();
  if (rawStatus.includes('reject') || rawStatus.includes('return')) {
    statusBadge.className = 'badge bg-danger text-white px-3 py-1.5';
    statusBadge.textContent = 'ตีกลับให้แก้ไข';
  } else if (rawStatus.includes('approve')) {
    statusBadge.className = 'badge bg-success text-white px-3 py-1.5';
    statusBadge.textContent = 'อนุมัติแล้ว';
  } else {
    statusBadge.className = 'badge bg-warning text-dark px-3 py-1.5';
    statusBadge.textContent = 'รอผู้ควบคุมอนุมัติ';
  }

  // Created at
  document.getElementById('vr_created_at').textContent = data.created_at || '-';

  // Reason box (damage symptom, cancel reason, reject reason)
  const reasonBox = document.getElementById('vr_reason_box');
  const reasonLabel = document.getElementById('vr_reason_label');
  const reasonContent = document.getElementById('vr_reason_content');
  const reasonText = data.reject_reason || data.damage_symptom || data.cancel_reason || data.reason_detail;
  if (reasonText) {
    reasonBox.classList.remove('d-none');
    if (data.reject_reason) {
      reasonBox.className = 'alert alert-danger py-2 px-3 mb-3 rounded-3';
      reasonLabel.textContent = 'เหตุผลที่ตีกลับให้แก้ไข (Revision Reason):';
    } else if (data.damage_symptom) {
      reasonBox.className = 'alert alert-warning py-2 px-3 mb-3 rounded-3';
      reasonLabel.textContent = 'อาการชำรุด / ปัญหาที่พบ (Damage Symptom):';
    } else {
      reasonBox.className = 'alert alert-danger py-2 px-3 mb-3 rounded-3';
      reasonLabel.textContent = 'เหตุผลที่ขอยกเลิกใช้งาน (Cancellation Reason):';
    }
    reasonContent.textContent = reasonText;
  } else {
    reasonBox.classList.add('d-none');
  }

  // Equipment Specs
  document.getElementById('vr_tool_name').textContent = data.equipment_name || '-';
  document.getElementById('vr_equipment_id').textContent = data.equipment_id || 'ยังไม่กำหนดรหัส';
  document.getElementById('vr_brand').textContent = data.brand || '-';
  document.getElementById('vr_serial_no').textContent = data.serial_number || '-';
  document.getElementById('vr_category').textContent = data.category || 'เครื่องมือวัดทั่วไป';
  document.getElementById('vr_range').textContent = data.measurement_range || '-';
  document.getElementById('vr_tolerance').textContent = data.acceptable_error || '-';
  document.getElementById('vr_frequency').textContent = data.calibration_frequency || 'ทุกๆ 1 ปี';
  document.getElementById('vr_location').textContent = data.calibration_location || 'สอบเทียบภายใน (Internal)';

  // Requester Info
  document.getElementById('vr_requested_by').textContent = data.requested_by || '-';
  document.getElementById('vr_department').textContent = data.department || '-';

  // Attachment
  const attachBox = document.getElementById('vr_attachment_box');
  const targetAttach = data.attachment_path || data.certificate_file;
  if (targetAttach) {
    const fileUrl = (targetAttach.startsWith('http') || targetAttach.startsWith('/')) ? targetAttach : ('/' + targetAttach);
    const fileName = fileUrl.split('/').pop();
    const isImage = fileUrl.match(/\.(jpeg|jpg|png|gif|svg|webp)($|\?)/i);
    attachBox.innerHTML = `
      <div class="p-2.5 rounded-3 border bg-light mt-1">
        <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
          <span class="badge bg-label-primary"><i class="ti tabler-paperclip me-1"></i>ไฟล์แนบ / รูปภาพจากคำขอขึ้นทะเบียน (QF-QA-02)</span>
          <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 shadow-xs">
            <i class="ti tabler-external-link"></i> เปิดดูไฟล์ขนาดเต็ม
          </a>
        </div>
        ${isImage ? `
          <div class="text-center p-2 bg-white rounded border mt-2">
            <a href="${fileUrl}" target="_blank">
              <img src="${fileUrl}" alt="Attachment Preview" class="img-fluid rounded shadow-xs" style="max-height: 220px; object-fit: contain; cursor: zoom-in;" title="คลิกเพื่อดูภาพขนาดเต็ม">
            </a>
          </div>
        ` : `
          <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-between mt-2">
            <div class="d-flex align-items-center gap-2">
              <i class="ti tabler-file-type-pdf text-danger fs-3"></i>
              <span class="font-monospace small text-dark">${fileName}</span>
            </div>
            <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-danger">เปิด PDF</a>
          </div>
        `}
      </div>
    `;
  } else {
    attachBox.innerHTML = '<span class="text-muted small">- ไม่มีไฟล์แนบ -</span>';
  }

  // Set Full Detail Page Link
  const detailKey = data.equipment_id || data.request_no || data.id || '';
  const fullDetailUrl = "{{ url('/calibration/detail') }}/" + encodeURIComponent(detailKey);
  const btnFullHeader = document.getElementById('btnOpenFullEquipmentPageHeader');
  if (btnFullHeader) btnFullHeader.href = fullDetailUrl;
  const btnFullFooter = document.getElementById('btnOpenFullEquipmentPage');
  if (btnFullFooter) btnFullFooter.href = fullDetailUrl;

  // Show Modal reliably
  const modalEl = document.getElementById('modalViewRequestDetail');
  if (modalEl) {
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
  }
}

// Parse requests data map on document ready
try {
  const reqDataEl = document.getElementById('calibration-requests-data');
  if (reqDataEl) {
    window.calibrationRequestsMap = JSON.parse(reqDataEl.textContent);
  }
} catch(e) {
  console.error('Error parsing calibration requests map:', e);
}

// Global Delegated click handler for View Detail Buttons
$(document).on('click', '.btn-open-request-detail', function(e) {
  e.preventDefault();
  const reqNo = $(this).data('req-no');
  if (reqNo) {
    openViewRequestDetailModal(reqNo);
  }
});

// Initial load filter
document.addEventListener('DOMContentLoaded', function () {
  const initialType = "{{ $type }}";
  if (initialType && initialType !== 'all') {
    const select = document.getElementById('filterRequestType');
    if (select) select.value = initialType;
  }
  document.getElementById('filterStatus').value = 'all';

  initRequestsDataTable();
  applyFilters();
});
</script>
@endsection
