@php
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', __('ปฏิทินแผนสอบเทียบประจำปี (Annual Calibration Schedule Calendar) - QMES'))

@section('page-style')
  <style>
    body {
      background-color: #f4f5f7;
      color: #212529;
      font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    /* Header Banner (Corporate Dark Modern - Matching registered-documents.blade.php) */
    .cal-hero-header {
      background-color: #0f172a;
      background-image:
        linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%);
      background-position: 40px 0, 40px 0, 0 0, 0 0;
      position: relative;
      padding: 3rem 0 2.5rem;
      color: #ffffff;
      border-bottom: 3px solid #0284c7;
    }

    .cal-hero-header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 85% 20%, rgba(2, 132, 199, 0.18) 0%, transparent 60%);
      pointer-events: none;
    }

    /* KPI Summary Card */
    .kpi-card {
      background: #ffffff;
      border: none !important;
      border-radius: 12px;
      padding: 1.15rem 1.25rem;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
      transition: all 0.2s ease;
    }

    .kpi-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1);
    }

    /* Control & Container Cards */
    .front-cal-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
      width: 100% !important;
    }

    /* Calendar Table Grid */
    .front-calendar-table {
      width: 100%;
      table-layout: fixed;
      border-collapse: collapse;
      margin-bottom: 0;
    }

    .front-calendar-table th {
      background: #f8fafc;
      color: #475569;
      font-size: 0.84rem;
      font-weight: 700;
      text-align: center;
      padding: 0.85rem 0.5rem;
      border-bottom: 1px solid #e2e8f0;
      border-right: 1px solid #f1f5f9;
    }

    .front-calendar-table th.weekend-col {
      color: #dc2626;
      background: #fffafa;
    }

    .front-calendar-table td {
      height: 115px;
      vertical-align: top;
      padding: 0.5rem;
      border-right: 1px solid #f1f5f9;
      border-bottom: 1px solid #f1f5f9;
      background: #ffffff;
      transition: background-color 0.15s ease;
    }

    .front-calendar-table td:hover {
      background-color: #f8fafc;
    }

    .front-calendar-table td.other-month {
      background-color: #fafbfc;
      opacity: 0.45;
    }

    .front-calendar-table td.today-cell {
      background-color: #fffdf5;
      border: 2px solid #f59e0b;
    }

    /* Date Number Badge */
    .date-number {
      font-size: 0.85rem;
      font-weight: 700;
      color: #334155;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 26px;
      height: 26px;
      border-radius: 50%;
    }

    /* Event Tags in Calendar Cells */
    .front-cal-event-tag {
      font-size: 0.74rem;
      font-weight: 600;
      padding: 0.28rem 0.5rem;
      border-radius: 5px;
      margin-bottom: 0.3rem;
      display: block;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      cursor: pointer;
      transition: all 0.15s ease;
      border-left: 3.5px solid transparent;
    }

    .front-cal-event-tag:hover {
      transform: translateY(-1px);
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.12);
    }

    /* Event Status Color Schemes */
    .front-event-overdue {
      background: #fee2e2;
      color: #991b1b;
      border-left-color: #dc2626;
    }

    .front-event-due-soon {
      background: #fef3c7;
      color: #92400e;
      border-left-color: #d97706;
    }

    .front-event-upcoming {
      background: #e0f2fe;
      color: #0369a1;
      border-left-color: #0284c7;
    }

    .front-event-completed {
      background: #dcfce7;
      color: #166534;
      border-left-color: #16a34a;
    }

    /* Legend Badges */
    .legend-dot {
      width: 11px;
      height: 11px;
      border-radius: 50%;
      display: inline-block;
    }

    /* Table View 100% Full Width Styles */
    #frontCalendarListView,
    #frontCalendarListView .dataTables_wrapper,
    #frontCalendarListView .dataTables_wrapper table.dataTable,
    #frontCalendarListTable {
      width: 100% !important;
      min-width: 100% !important;
      margin: 0 !important;
    }

    #frontCalendarListTable th,
    #frontCalendarListTable td {
      padding: 0.85rem 1rem !important;
      vertical-align: middle !important;
    }

    #frontCalendarListTable thead th {
      background-color: #f8fafc !important;
      color: #334155 !important;
      font-weight: 700 !important;
      font-size: 0.84rem !important;
      border-bottom: 2px solid #e2e8f0 !important;
    }

    .dataTables_wrapper .card-header {
      background: #ffffff !important;
      border-bottom: 1px solid #e2e8f0 !important;
      padding: 0.85rem 1.25rem !important;
    }

    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      padding: 0.75rem 1.25rem !important;
    }

    /* Yearly Table Matrix */
    #frontCalendarYearlyView table {
      width: 100% !important;
      min-width: 100% !important;
    }

    /* Print Styles */
    @media print {
      body * {
        visibility: hidden !important;
      }

      #printableCalendarArea,
      #printableCalendarArea * {
        visibility: visible !important;
      }

      #printableCalendarArea {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        background: #ffffff !important;
      }

      .no-print {
        display: none !important;
      }

      @page {
        size: A4 landscape;
        margin: 10mm;
      }
    }

    /* Hero Header Buttons Responsive */
    .hero-top-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.5rem;
    }

    .hero-top-actions .btn {
      white-space: nowrap !important;
      font-size: 0.82rem;
      padding: 0.45rem 0.85rem;
      border-radius: 6px;
    }

    /* Mobile Enhancements (< 768px & < 576px) */
    @media (max-width: 767.98px) {
      .cal-hero-header {
        padding: 1.5rem 0 1.25rem !important;
      }

      .hero-top-actions {
        margin-bottom: 1.25rem;
      }

      .hero-title-main {
        font-size: 1.35rem !important;
        line-height: 1.35 !important;
      }

      .hero-counter-box {
        width: 100% !important;
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 0.75rem 1rem !important;
        margin-top: 1rem !important;
        background: rgba(15, 23, 42, 0.8) !important;
      }
    }

    @media (max-width: 575.98px) {
      .hero-top-actions {
        width: 100%;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        margin-top: 0.75rem;
        margin-bottom: 1.5rem !important;
      }

      .hero-top-actions .btn-main-action {
        grid-column: 1 / -1;
        padding: 0.6rem 1rem !important;
        font-size: 0.88rem !important;
        justify-content: center;
      }

      .hero-top-actions .btn-sub-action {
        justify-content: center;
        padding: 0.45rem 0.5rem !important;
        font-size: 0.78rem !important;
      }

      .hero-title-main {
        font-size: 1.25rem !important;
      }
    }

    .cal-hero-header .badge {
      white-space: normal !important;
      max-width: 100%;
      line-height: 1.35;
      word-break: break-word;
      text-align: left;
    }
  </style>
@endsection

@section('content')

  <!-- 1. Hero Header Banner (Corporate Dark Modern) -->
  <header class="cal-hero-header no-print">
    <div class="container position-relative">

      <!-- Breadcrumb & Top Action Links -->
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent;">
            <li class="breadcrumb-item">
              <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
                <i class="ti tabler-home me-1"></i>{{ __('หน้าหลัก') }}
              </a>
            </li>
            <li class="breadcrumb-item">
              <span class="text-white-50">{{ __('ระบบเครื่องมือวัดและสอบเทียบ') }}</span>
            </li>
            <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
              {{ __('ปฏิทินแผนสอบเทียบประจำปี (Calendar)') }}
            </li>
          </ol>
        </nav>

        <div class="hero-top-actions">
          <a href="{{ route('calibration-calendar') }}"
            class="btn btn-sm btn-primary fw-bold shadow-sm d-inline-flex align-items-center btn-main-action"
            title="เข้าสู่ระบบจัดการสอบเทียบหลังบ้าน">
            <i class="ti tabler-dashboard me-1"></i>{{ __('ระบบจัดการหลังบ้าน') }}
          </a>
          <button type="button"
            class="btn btn-sm btn-outline-light d-inline-flex align-items-center shadow-sm btn-sub-action"
            onclick="window.print()">
            <i class="ti tabler-printer me-1"></i>{{ __('พิมพ์แผนงาน') }}
          </button>
          <a href="{{ url('/') }}" class="btn btn-sm text-white d-inline-flex align-items-center btn-sub-action"
            style="background: rgba(255, 255, 255, 0.15);">
            <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
          </a>
        </div>
      </div>

      <!-- Title and Subtitle -->
      <div class="row align-items-center">
        <div class="col-lg-9">
          <div class="d-flex align-items-center gap-2 mb-2 flex-wrap mt-2 mt-md-0"
            style="row-gap: 0.5rem; column-gap: 0.5rem;">
            <span class="badge bg-warning text-dark px-2.5 py-1 fw-bold fs-7">
              <i class="ti tabler-calendar-event me-1"></i>{{ __('ปฏิทินแผนสอบเทียบ') }}
            </span>
            <span class="text-white-50 d-none d-sm-inline">|</span>
            <span class="badge bg-dark text-light border border-secondary px-2 py-1">ISO 9001:2026 ข้อ 7.1.5</span>
            <span class="badge bg-success px-2 py-1">
              <i class="ti tabler-circle-check me-1"></i>{{ __('ควบคุมความเที่ยงตรงแม่นยำ') }}
            </span>
          </div>
          <h2 class="fw-bold text-white mb-2 hero-title-main" style="letter-spacing: -0.5px;">
            {{ __('ปฏิทินแผนสอบเทียบประจำปี') }}
            <span class="text-warning fw-normal fs-4"> (Annual Calibration Schedule Calendar)</span>
          </h2>
          <p class="text-white-50 mb-0 fs-6 lh-base" style="max-width: 860px;">
            {{ __('ระบบติดตามกำหนดการส่งสอบเทียบเครื่องมือวัดทุกหน่วยงาน ตรวจสอบวันครบกำหนดล่วงหน้าเพื่อไม่ให้กระทบกระบวนการผลิต สอดคล้องตามมาตรฐาน ISO 9001:2026 ข้อกำหนด 7.1.5 การติดตามและวัดผลทรัพยากร') }}
          </p>
        </div>

        <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
          <div class="hero-counter-box d-inline-flex flex-column align-items-lg-end p-3 rounded-3"
            style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);">
            <div>
              <span class="text-white-50 small mb-1 d-block">{{ __('เครื่องมือวัดในแผนงาน') }}</span>
              <span class="text-success small fw-medium mt-1">
                <i class="ti tabler-shield-check me-1"></i>{{ __('สถานะ: ควบคุมรอบประจำปี 2026') }}
              </span>
            </div>
            <div class="display-6 fw-bold text-warning mb-0">9 <span class="fs-6 text-white-50 fw-normal">รายการ</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </header>

  <!-- 2. Main Content Container -->
  <div class="container py-4" id="printableCalendarArea">

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4 no-print">
      <!-- Card 1: เกินกำหนด -->
      <div class="col-6 col-md-3">
        <div class="kpi-card border-0 shadow-sm bg-white">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted small fw-bold">เกินกำหนด (Overdue)</span>
            <span class="avatar avatar-sm bg-danger bg-opacity-10 text-danger rounded p-1">
              <i class="ti tabler-alert-triangle fs-5"></i>
            </span>
          </div>
          <div class="d-flex align-items-baseline gap-2">
            <h3 class="fw-bold text-danger mb-0">1</h3>
            <span class="text-muted small">เครื่องมือ</span>
          </div>
          <small class="text-danger d-block mt-1">ต้องระงับใช้/รีบส่งสอบเทียบ</small>
        </div>
      </div>

      <!-- Card 2: ครบกำหนดเดือนนี้ -->
      <div class="col-6 col-md-3">
        <div class="kpi-card border-0 shadow-sm bg-white">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted small fw-bold">ครบกำหนดเดือนนี้ (Due Soon)</span>
            <span class="avatar avatar-sm bg-warning bg-opacity-10 text-warning rounded p-1">
              <i class="ti tabler-clock fs-5"></i>
            </span>
          </div>
          <div class="d-flex align-items-baseline gap-2">
            <h3 class="fw-bold text-warning mb-0">3</h3>
            <span class="text-muted small">เครื่องมือ</span>
          </div>
          <small class="text-warning d-block mt-1">เตรียมส่งสอบเทียบตามรอบ</small>
        </div>
      </div>

      <!-- Card 3: แผนงานล่วงหน้า -->
      <div class="col-6 col-md-3">
        <div class="kpi-card border-0 shadow-sm bg-white">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted small fw-bold">แผนงานล่วงหน้า (Upcoming)</span>
            <span class="avatar avatar-sm bg-info bg-opacity-10 text-info rounded p-1">
              <i class="ti tabler-calendar-plus fs-5"></i>
            </span>
          </div>
          <div class="d-flex align-items-baseline gap-2">
            <h3 class="fw-bold text-info mb-0">2</h3>
            <span class="text-muted small">เครื่องมือ</span>
          </div>
          <small class="text-info d-block mt-1">อยู่ในเกณฑ์รอบ 30-60 วัน</small>
        </div>
      </div>

      <!-- Card 4: สอบเทียบแล้ว -->
      <div class="col-6 col-md-3">
        <div class="kpi-card border-0 shadow-sm bg-white">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted small fw-bold">สอบเทียบแล้ว (In-Cal)</span>
            <span class="avatar avatar-sm bg-success bg-opacity-10 text-success rounded p-1">
              <i class="ti tabler-circle-check fs-5"></i>
            </span>
          </div>
          <div class="d-flex align-items-baseline gap-2">
            <h3 class="fw-bold text-success mb-0">3</h3>
            <span class="text-muted small">เครื่องมือ</span>
          </div>
          <small class="text-success d-block mt-1">มีใบรับรองและสติกเกอร์ถูกต้อง</small>
        </div>
      </div>
    </div>

    <!-- Calendar Controls & Month Switcher Bar -->
    <div class="front-cal-card mb-4 p-3 p-md-3.5">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

        {{-- Month Navigator --}}
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="frontChangeMonth(-1)"
            title="เดือนก่อนหน้า">
            <i class="ti tabler-chevron-left"></i>
          </button>
          <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-3" onclick="frontGoToToday()">
            วันนี้
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="frontChangeMonth(1)"
            title="เดือนถัดไป">
            <i class="ti tabler-chevron-right"></i>
          </button>
          <h5 class="mb-0 fw-bold text-dark ms-2" id="frontCurrentMonthLabel" style="font-size: 1.15rem;">
            ตุลาคม 2026
          </h5>
        </div>

        {{-- Filters & View Switcher --}}
        <div class="d-flex flex-wrap align-items-center gap-3">
          {{-- Department Filter --}}
          <div class="d-flex align-items-center gap-1">
            <label class="small text-muted fw-semibold me-1">แผนก:</label>
            <select id="frontCalendarDeptFilter" class="form-select form-select-sm"
              style="width: 155px; font-size: 0.82rem;" onchange="frontRenderCalendar()">
              <option value="all">ทุกแผนก</option>
              <option value="QC Production">QC Production</option>
              <option value="QA Laboratory">QA Lab</option>
              <option value="Maintenance">Maintenance</option>
              <option value="LPS">LPS</option>
              <option value="Electrical">Electrical</option>
              <option value="GR">GR</option>
              <option value="MP">MP</option>
              <option value="LG">LG</option>
            </select>
          </div>

          {{-- View Switcher Buttons --}}
          <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-primary" id="frontBtnViewCalendar"
              onclick="frontSwitchView('calendar')">
              <i class="ti tabler-calendar me-1"></i> ปฏิทินรายเดือน
            </button>
            <button type="button" class="btn btn-outline-secondary" id="frontBtnViewYearly"
              onclick="frontSwitchView('yearly')">
              <i class="ti tabler-calendar-time me-1"></i> แผนงานรายปี 12 เดือน (Yearly)
            </button>
            <button type="button" class="btn btn-outline-secondary" id="frontBtnViewList"
              onclick="frontSwitchView('list')">
              <i class="ti tabler-list me-1"></i> รายการ (List)
            </button>
          </div>
        </div>

      </div>

      {{-- Legend Bar --}}
      <div class="d-flex flex-wrap align-items-center gap-3 mt-4 pt-3 pb-1 border-top no-print"
        style="font-size: 0.84rem; padding-top: 15px !important;">
        <span class="text-muted fw-bold">สัญลักษณ์สถานะ:</span>
        <span class="d-inline-flex align-items-center gap-1.5 text-danger fw-semibold">
          <span class="legend-dot bg-danger"></span> เกินกำหนด (Overdue)
        </span>
        <span class="d-inline-flex align-items-center gap-1.5 text-warning fw-semibold">
          <span class="legend-dot bg-warning"></span> ครบกำหนดเดือนนี้ (Due Soon)
        </span>
        <span class="d-inline-flex align-items-center gap-1.5 text-info fw-semibold">
          <span class="legend-dot bg-info"></span> แผนงานล่วงหน้า (Upcoming)
        </span>
        <span class="d-inline-flex align-items-center gap-1.5 text-success fw-semibold">
          <span class="legend-dot bg-success"></span> สอบเทียบแล้ว (In-Cal)
        </span>
      </div>
    </div>

    {{-- VIEW 1: Interactive Monthly Calendar Grid --}}
    <div class="front-cal-card mb-4" id="frontCalendarGridView">
      <div class="table-responsive w-100">
        <table class="front-calendar-table">
          <thead>
            <tr>
              <th class="weekend-col">อา. (Sun)</th>
              <th>จ. (Mon)</th>
              <th>อ. (Tue)</th>
              <th>พ. (Wed)</th>
              <th>พฤ. (Thu)</th>
              <th>ศ. (Fri)</th>
              <th>ส. (Sat)</th>
            </tr>
          </thead>
          <tbody id="frontCalendarGridBody">
            {{-- Rendered via Javascript --}}
          </tbody>
        </table>
      </div>
    </div>

    {{-- VIEW 2: Monthly List Table View (Toggleable & 100% Full Width) --}}
    <div class="front-cal-card mb-4 d-none w-100" id="frontCalendarListView">
      <div class="table-responsive w-100">
        <table class="table table-hover align-middle mb-0 no-datatable w-100" id="frontCalendarListTable"
          style="width: 100% !important;">
          <thead class="table-light">
            <tr>
              <th style="width: 14%; min-width: 120px; font-size: 0.84rem;">วันครบกำหนด</th>
              <th style="width: 15%; min-width: 130px; font-size: 0.84rem;">รหัสเครื่องมือ (Control No.)</th>
              <th style="width: 25%; min-width: 180px; font-size: 0.84rem;">ชื่อเครื่องมือวัด</th>
              <th style="width: 14%; min-width: 120px; font-size: 0.84rem;">แผนก / สถานที่ใช้งาน</th>
              <th style="width: 16%; min-width: 130px; font-size: 0.84rem;">ประเภทการสอบเทียบ</th>
              <th style="width: 8%; min-width: 85px; font-size: 0.84rem;">สถานะ</th>
              <th class="text-center" style="width: 8%; min-width: 80px; font-size: 0.84rem;">จัดการ</th>
            </tr>
          </thead>
          <tbody id="frontCalendarListBody">
            {{-- Rendered via Javascript --}}
          </tbody>
        </table>
      </div>
    </div>

    {{-- VIEW 3: Yearly Matrix Table View (แผนงานสอบเทียบประจำปี 12 เดือน) --}}
    <div class="front-cal-card mb-4 d-none w-100" id="frontCalendarYearlyView">
      <div class="p-3 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h6 class="fw-bold mb-0 text-dark"><i class="ti tabler-table me-1 text-primary"></i>
            แผนแม่บทการสอบเทียบเครื่องมือวัดประจำปี (Yearly Calibration Master Plan)</h6>
          <small class="text-muted">ตารางแสดงรอบการสอบเทียบตลอดทั้งปี 12 เดือน
            เพื่อช่วยให้เจ้าหน้าที่เตรียมส่งเครื่องมือได้ทันเวลา</small>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-label-primary px-3 py-1.5 fw-bold" style="font-size: 0.82rem;">ปี พ.ศ. 2569
            (2026)</span>
        </div>
      </div>
      <div class="table-responsive w-100">
        <table class="table table-bordered table-hover align-middle mb-0 text-center no-datatable w-100"
          style="font-size: 0.82rem; width: 100% !important;">
          <thead class="table-light">
            <tr>
              <th class="align-middle text-start" style="min-width: 130px;">รหัสเครื่องมือ</th>
              <th class="align-middle text-start" style="min-width: 170px;">ชื่อเครื่องมือวัด</th>
              <th class="align-middle" style="min-width: 100px;">แผนก</th>
              <th class="align-middle" style="min-width: 80px;">รอบความถี่</th>
              <th style="min-width: 48px;">ม.ค.</th>
              <th style="min-width: 48px;">ก.พ.</th>
              <th style="min-width: 48px;">มี.ค.</th>
              <th style="min-width: 48px;">เม.ย.</th>
              <th style="min-width: 48px;">พ.ค.</th>
              <th style="min-width: 48px;">มิ.ย.</th>
              <th style="min-width: 48px;">ก.ค.</th>
              <th style="min-width: 48px;">ส.ค.</th>
              <th style="min-width: 48px;">ก.ย.</th>
              <th style="min-width: 48px; background: #fffbeb;">ต.ค.</th>
              <th style="min-width: 48px;">พ.ย.</th>
              <th style="min-width: 48px;">ธ.ค.</th>
            </tr>
          </thead>
          <tbody id="frontCalendarYearlyBody">
            {{-- Rendered via Javascript --}}
          </tbody>
        </table>
      </div>
    </div>

  </div>

  {{-- MODAL: รายละเอียดเครื่องมือวัดในแผนสอบเทียบ --}}
  <div class="modal fade" id="modalEventDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
        <div class="modal-header text-white py-3 px-4" id="modalDetailHeader" style="background: #172b4d;">
          <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2 mb-0" style="font-size: 1rem;">
            <i class="ti tabler-calendar-event fs-5"></i>
            รายละเอียดแผนการสอบเทียบเครื่องมือวัด
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <div>
              <span class="text-muted small">รหัสควบคุมเครื่องมือ:</span>
              <h5 class="mb-0 fw-bold text-primary font-monospace" id="detailControlNo">KW-CAL-000</h5>
            </div>
            <div id="detailStatusBadge">
              <span class="badge bg-warning text-dark">ครบกำหนด</span>
            </div>
          </div>

          <div class="row g-3" style="font-size: 0.85rem;">
            <div class="col-12">
              <label class="text-muted small">ชื่อเครื่องมือวัด:</label>
              <div class="fw-bold text-dark fs-6" id="detailToolName">-</div>
            </div>
            <div class="col-6">
              <label class="text-muted small">แผนกผู้ถือครอง:</label>
              <div class="fw-semibold text-dark" id="detailDept">-</div>
            </div>
            <div class="col-6">
              <label class="text-muted small">วันครบกำหนดสอบเทียบ:</label>
              <div class="fw-bold text-danger" id="detailDueDate">-</div>
            </div>
            <div class="col-6">
              <label class="text-muted small">รอบการสอบเทียบ:</label>
              <div class="text-dark" id="detailInterval">12 เดือน</div>
            </div>
            <div class="col-6">
              <label class="text-muted small">รูปแบบการสอบเทียบ:</label>
              <div class="text-dark" id="detailCalType">ส่งแล็บภายนอก (ISO/IEC 17025)</div>
            </div>
            <div class="col-12">
              <label class="text-muted small">สถานที่ส่ง / แผนงาน:</label>
              <div class="p-2 bg-light rounded text-muted" id="detailRemark" style="font-size: 0.8rem;">
                วางแผนส่งสอบเทียบกับห้องแล็บภายนอก พร้อมสำรองเครื่องมือทดแทนสำหรับไลน์ผลิต
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light px-4 py-3 d-flex align-items-center justify-content-between">
          <a href="{{ route('calibration-history') }}"
            class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1.5"
            title="ดูประวัติเครื่องมือวัด QF-QA-04">
            <i class="ti tabler-file-text"></i>
            <span>ดูประวัติ QF-QA-04</span>
          </a>
          <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">
            <span>ปิดหน้าต่าง</span>
          </button>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('page-script')
  <script>
    // Mock Calibration Schedule Data (ISO 9001:2026)
    const frontCalibrationEvents = [{
        id: 1,
        date: '2026-10-01',
        controlNo: 'EQ-MT-008',
        toolName: 'Insulation Tester 1000V',
        brand: 'Hioki IR4056',
        department: 'Maintenance',
        status: 'overdue',
        statusLabel: 'เกินกำหนด',
        calType: 'สอบเทียบภายใน (Internal Cal)',
        interval: '1 ปี',
        remark: 'เกินกำหนดส่งสอบเทียบ กรุณาระงับใช้หรือรีบส่งตรวจสอบทันที'
      },
      {
        id: 2,
        date: '2026-10-08',
        controlNo: 'KW-CAL-042',
        toolName: 'Digital Caliper 150mm',
        brand: 'Mitutoyo 500-196-30',
        department: 'QC Production',
        status: 'completed',
        statusLabel: 'สอบเทียบแล้ว',
        calType: 'ส่งแล็บภายนอก (NIMT)',
        interval: '1 ปี',
        remark: 'ดำเนินการสอบเทียบและออกใบรับรองเรียบร้อยแล้ว'
      },
      {
        id: 3,
        date: '2026-10-14',
        controlNo: 'KW-CAL-073',
        toolName: 'Thickness Gauge 0-10mm',
        brand: 'Peacock G-1M',
        department: 'LPS',
        status: 'due-soon',
        statusLabel: 'ครบกำหนด',
        calType: 'สอบเทียบภายใน (Internal Cal)',
        interval: '1 ปี',
        remark: 'นัดหมายส่งเข้าห้องแล็บ QA ประจำโรงงาน'
      },
      {
        id: 4,
        date: '2026-10-25',
        controlNo: 'EQ-QA-015',
        toolName: 'Digital Torque Wrench 20-100 Nm',
        brand: 'Tohnichi CEM100N3',
        department: 'QA Laboratory',
        status: 'due-soon',
        statusLabel: 'ครบกำหนด',
        calType: 'ส่งแล็บภายนอก (ISO 17025)',
        interval: '6 เดือน',
        remark: 'ติดต่อรับบริการกับห้องปฏิบัติการภายนอกที่ได้รับการรับรอง'
      },
      {
        id: 5,
        date: '2026-10-28',
        controlNo: 'KW-CAL-104',
        toolName: 'Earth Tester Spike 3-Wire',
        brand: 'Kyoritsu 4105A',
        department: 'Electrical',
        status: 'due-soon',
        statusLabel: 'ครบกำหนด',
        calType: 'ส่งแล็บภายนอก (Third Party)',
        interval: '1 ปี',
        remark: 'เตรียมเอกสารส่งสอบเทียบสเปกงาน Grounding'
      },
      {
        id: 6,
        date: '2026-11-15',
        controlNo: 'EQ-QC-001',
        toolName: 'Vernier Caliper 0-150mm',
        brand: 'Mitutoyo 530-104',
        department: 'QC Production',
        status: 'upcoming',
        statusLabel: 'ล่วงหน้า',
        calType: 'ส่งแล็บภายนอก (NIMT)',
        interval: '1 ปี',
        remark: 'แผนงานสอบเทียบรอบประจำปีถัดไป'
      },
      {
        id: 7,
        date: '2026-03-10',
        controlNo: 'ICG-68',
        toolName: 'Digital Multimeter 6.5 Digit',
        brand: 'Fluke 8846A',
        department: 'GR',
        status: 'completed',
        statusLabel: 'สอบเทียบแล้ว',
        calType: 'ส่งแล็บภายนอก (NIMT)',
        interval: '1 ปี',
        remark: 'สอบเทียบประจำปี ผลผ่านเกณฑ์มาตรฐานทุกย่านวัด'
      },
      {
        id: 8,
        date: '2026-04-12',
        controlNo: 'ICM-29',
        toolName: 'Micrometer 0-25mm',
        brand: 'Mitutoyo 293-240-30',
        department: 'MP',
        status: 'completed',
        statusLabel: 'สอบเทียบแล้ว',
        calType: 'สอบเทียบภายใน (Internal Cal)',
        interval: '1 ปี',
        remark: 'สอบเทียบประจำปี ผลการตรวจวัดค่าความคลาดเคลื่อนอยู่ในเกณฑ์'
      },
      {
        id: 9,
        date: '2026-11-20',
        controlNo: 'EQ-LG-012',
        toolName: 'Dial Indicator 0-10mm',
        brand: 'Mitutoyo 2046S',
        department: 'LG',
        status: 'upcoming',
        statusLabel: 'ล่วงหน้า',
        calType: 'ส่งแล็บภายนอก (ISO 17025)',
        interval: '1 ปี',
        remark: 'ใกล้ถึงรอบสอบเทียบ เตรียมรวบรวมเอกสาร'
      }
    ];

    const frontThaiMonthNames = [
      'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
      'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
    ];

    let frontCurrentYear = 2026;
    let frontCurrentMonth = 9; // October (0-indexed: 9)
    let frontListDataTable = null;

    function frontRenderCalendar() {
      const deptFilterEl = document.getElementById('frontCalendarDeptFilter');
      const deptFilter = deptFilterEl ? deptFilterEl.value : 'all';
      const monthLabel = document.getElementById('frontCurrentMonthLabel');
      if (monthLabel) {
        monthLabel.textContent = `${frontThaiMonthNames[frontCurrentMonth]} ${frontCurrentYear}`;
      }

      const firstDay = new Date(frontCurrentYear, frontCurrentMonth, 1).getDay(); // 0 = Sun
      const daysInMonth = new Date(frontCurrentYear, frontCurrentMonth + 1, 0).getDate();
      const prevMonthDays = new Date(frontCurrentYear, frontCurrentMonth, 0).getDate();

      const gridBody = document.getElementById('frontCalendarGridBody');
      if (!gridBody) return;
      gridBody.innerHTML = '';

      let dateCounter = 1;
      let nextMonthCounter = 1;
      let rowHtml = '<tr>';

      const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;

      for (let i = 0; i < totalCells; i++) {
        const isSunday = (i % 7 === 0);

        if (i < firstDay) {
          const prevDate = prevMonthDays - firstDay + i + 1;
          rowHtml += `<td class="other-month ${isSunday ? 'weekend-col text-danger' : ''}">
        <span class="date-number text-muted">${prevDate}</span>
      </td>`;
        } else if (dateCounter <= daysInMonth) {
          const formattedDate =
            `${frontCurrentYear}-${String(frontCurrentMonth + 1).padStart(2, '0')}-${String(dateCounter).padStart(2, '0')}`;
          const isToday = (frontCurrentYear === 2026 && frontCurrentMonth === 9 && dateCounter === 14);

          const dayEvents = frontCalibrationEvents.filter(ev => {
            const matchDept = (deptFilter === 'all') || (ev.department === deptFilter);
            return ev.date === formattedDate && matchDept;
          });

          let eventsHtml = '';
          dayEvents.forEach(ev => {
            let tagClass = 'front-event-due-soon';
            if (ev.status === 'overdue') tagClass = 'front-event-overdue';
            else if (ev.status === 'upcoming') tagClass = 'front-event-upcoming';
            else if (ev.status === 'completed') tagClass = 'front-event-completed';

            eventsHtml += `
          <div class="front-cal-event-tag ${tagClass}" onclick="openEventDetail(${ev.id})" title="${ev.controlNo}: ${ev.toolName} (${ev.department})">
            <strong>${ev.controlNo}</strong>: ${ev.toolName}
          </div>
        `;
          });

          rowHtml += `<td class="${isToday ? 'today-cell' : ''}">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="date-number fw-bold ${isSunday ? 'text-danger' : 'text-dark'}" style="font-size: 0.85rem;">${dateCounter}</span>
          ${isToday ? '<span class="badge bg-warning text-dark px-1.5 py-0.5 rounded-pill" style="font-size: 0.65rem;">วันนี้</span>' : ''}
        </div>
        ${eventsHtml}
      </td>`;

          dateCounter++;
        } else {
          rowHtml += `<td class="other-month">
        <span class="date-number text-muted">${nextMonthCounter}</span>
      </td>`;
          nextMonthCounter++;
        }

        if ((i + 1) % 7 === 0) {
          rowHtml += '</tr>';
          if (i + 1 < totalCells) {
            rowHtml += '<tr>';
          }
        }
      }

      gridBody.innerHTML = rowHtml;
      frontRenderListView();
    }

    function frontRenderListView() {
      const deptFilterEl = document.getElementById('frontCalendarDeptFilter');
      const deptFilter = deptFilterEl ? deptFilterEl.value : 'all';
      const listBody = document.getElementById('frontCalendarListBody');
      if (!listBody) return;

      if (typeof $.fn.DataTable !== 'undefined' && $.fn.DataTable.isDataTable('#frontCalendarListTable')) {
        $('#frontCalendarListTable').DataTable().destroy();
      }

      listBody.innerHTML = '';

      const filteredEvents = frontCalibrationEvents.filter(ev => {
        const evDate = new Date(ev.date);
        const matchMonth = (evDate.getFullYear() === frontCurrentYear && evDate.getMonth() === frontCurrentMonth);
        const matchDept = (deptFilter === 'all') || (ev.department === deptFilter);
        return matchMonth && matchDept;
      });

      if (filteredEvents.length === 0) {
        listBody.innerHTML =
          `<tr><td colspan="7" class="text-center py-4 text-muted small">ไม่มีแผนการสอบเทียบสำหรับแผนกและเดือนที่เลือก</td></tr>`;
      } else {
        filteredEvents.forEach(ev => {
          let statusBadge = '<span class="badge bg-warning text-dark">ครบกำหนด</span>';
          if (ev.status === 'overdue') statusBadge = '<span class="badge bg-danger">เกินกำหนด</span>';
          else if (ev.status === 'upcoming') statusBadge = '<span class="badge bg-info">ล่วงหน้า</span>';
          else if (ev.status === 'completed') statusBadge = '<span class="badge bg-success">สอบเทียบแล้ว</span>';

          const [y, m, d] = ev.date.split('-');
          const formattedThaiDate = `${parseInt(d)} ${frontThaiMonthNames[parseInt(m) - 1]} ${y}`;

          listBody.innerHTML += `
        <tr>
          <td><strong class="text-dark">${formattedThaiDate}</strong></td>
          <td><span class="text-primary fw-bold font-monospace">${ev.controlNo}</span></td>
          <td>
            <div class="fw-bold text-dark">${ev.toolName}</div>
            <small class="text-muted">${ev.brand}</small>
          </td>
          <td><span class="badge bg-label-secondary">${ev.department}</span></td>
          <td><span class="small text-dark">${ev.calType}</span></td>
          <td>${statusBadge}</td>
          <td class="text-center">
            <button class="btn btn-sm btn-outline-primary py-1 px-2.5 d-inline-flex align-items-center gap-1" onclick="openEventDetail(${ev.id})">
              <i class="ti tabler-eye"></i> ดูสเปก
            </button>
          </td>
        </tr>
      `;
        });
      }

      frontInitOrUpdateListDataTable();
    }

    function frontInitOrUpdateListDataTable() {
      if (typeof $.fn.DataTable === 'undefined') return;

      if ($.fn.DataTable.isDataTable('#frontCalendarListTable')) {
        $('#frontCalendarListTable').DataTable().destroy();
      }

      frontListDataTable = $('#frontCalendarListTable').DataTable({
        autoWidth: false,
        responsive: false,
        pageLength: 10,
        order: [],
        columnDefs: [{
          targets: -1,
          orderable: false,
          searchable: false
        }],
        language: {
          search: "",
          searchPlaceholder: "ค้นหาข้อมูล...",
          lengthMenu: "แสดง _MENU_",
          info: "แสดง _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
          infoEmpty: "แสดง 0 ถึง 0 จากทั้งหมด 0 รายการ",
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
        dom: '<"card-header flex-column flex-md-row d-flex justify-content-between align-items-center py-2 px-3 gap-2"<"d-flex align-items-center gap-2"l><"d-flex align-items-center gap-2"f>>t<"row mx-2 my-2 align-items-center"<"col-sm-12 col-md-6 text-muted small"i><"col-sm-12 col-md-6 d-flex justify-content-md-end"p>>'
      });

      $('#frontCalendarListTable').css('width', '100%');
      setTimeout(function() {
        if (frontListDataTable) {
          frontListDataTable.columns.adjust();
          $('#frontCalendarListTable').css('width', '100%');
        }
      }, 50);
    }

    function frontChangeMonth(delta) {
      frontCurrentMonth += delta;
      if (frontCurrentMonth < 0) {
        frontCurrentMonth = 11;
        frontCurrentYear--;
      } else if (frontCurrentMonth > 11) {
        frontCurrentMonth = 0;
        frontCurrentYear++;
      }
      frontRenderCalendar();
    }

    function frontGoToToday() {
      frontCurrentYear = 2026;
      frontCurrentMonth = 9; // October 2026
      frontRenderCalendar();
    }

    function frontSwitchView(viewType) {
      const gridView = document.getElementById('frontCalendarGridView');
      const listView = document.getElementById('frontCalendarListView');
      const yearlyView = document.getElementById('frontCalendarYearlyView');
      const btnCal = document.getElementById('frontBtnViewCalendar');
      const btnYearly = document.getElementById('frontBtnViewYearly');
      const btnList = document.getElementById('frontBtnViewList');

      if (viewType === 'calendar') {
        if (gridView) gridView.classList.remove('d-none');
        if (listView) listView.classList.add('d-none');
        if (yearlyView) yearlyView.classList.add('d-none');
        if (btnCal) btnCal.className = 'btn btn-primary';
        if (btnYearly) btnYearly.className = 'btn btn-outline-secondary';
        if (btnList) btnList.className = 'btn btn-outline-secondary';
      } else if (viewType === 'yearly') {
        if (gridView) gridView.classList.add('d-none');
        if (listView) listView.classList.add('d-none');
        if (yearlyView) yearlyView.classList.remove('d-none');
        if (btnCal) btnCal.className = 'btn btn-outline-secondary';
        if (btnYearly) btnYearly.className = 'btn btn-primary';
        if (btnList) btnList.className = 'btn btn-outline-secondary';
        frontRenderYearlyView();
      } else {
        if (gridView) gridView.classList.add('d-none');
        if (listView) listView.classList.remove('d-none');
        if (yearlyView) yearlyView.classList.add('d-none');
        if (btnCal) btnCal.className = 'btn btn-outline-secondary';
        if (btnYearly) btnYearly.className = 'btn btn-outline-secondary';
        if (btnList) btnList.className = 'btn btn-primary';

        $('#frontCalendarListTable').css('width', '100%');
        setTimeout(function() {
          if (typeof $.fn.DataTable !== 'undefined' && $.fn.DataTable.isDataTable('#frontCalendarListTable')) {
            const dt = $('#frontCalendarListTable').DataTable();
            dt.columns.adjust();
            if (dt.responsive) dt.responsive.recalc();
            $('#frontCalendarListTable').css('width', '100%');
          }
        }, 50);
      }
    }

    function frontRenderYearlyView() {
      const deptFilterEl = document.getElementById('frontCalendarDeptFilter');
      const deptFilter = deptFilterEl ? deptFilterEl.value : 'all';
      const yearlyBody = document.getElementById('frontCalendarYearlyBody');
      if (!yearlyBody) return;
      yearlyBody.innerHTML = '';

      const toolsMap = [{
          controlNo: 'EQ-QC-001',
          name: 'Vernier Caliper 0-150mm',
          brand: 'Mitutoyo 530-104',
          dept: 'QC Production',
          interval: '1 ปี',
          dueMonth: 10,
          status: 'upcoming'
        },
        {
          controlNo: 'EQ-QA-015',
          name: 'Digital Torque Wrench 20-100 Nm',
          brand: 'Tohnichi CEM100N3',
          dept: 'QA Laboratory',
          interval: '6 เดือน',
          dueMonth: 9,
          status: 'due_soon'
        },
        {
          controlNo: 'EQ-MT-008',
          name: 'Insulation Tester 1000V',
          brand: 'Hioki IR4056',
          dept: 'Maintenance',
          interval: '1 ปี',
          dueMonth: 9,
          status: 'overdue'
        },
        {
          controlNo: 'ICM-29',
          name: 'Micrometer 0-25mm',
          brand: 'Mitutoyo 293-240-30',
          dept: 'MP',
          interval: '1 ปี',
          dueMonth: 3,
          status: 'completed'
        },
        {
          controlNo: 'ICG-68',
          name: 'Digital Multimeter 6.5 Digit',
          brand: 'Fluke 8846A',
          dept: 'GR',
          interval: '1 ปี',
          dueMonth: 2,
          status: 'completed'
        },
        {
          controlNo: 'KW-CAL-042',
          name: 'Digital Caliper 150mm',
          brand: 'Mitutoyo 500-196-30',
          dept: 'QC Production',
          interval: '1 ปี',
          dueMonth: 9,
          status: 'completed'
        },
        {
          controlNo: 'KW-CAL-073',
          name: 'Thickness Gauge 0-10mm',
          brand: 'Peacock G-1M',
          dept: 'LPS',
          interval: '1 ปี',
          dueMonth: 9,
          status: 'due_soon'
        },
        {
          controlNo: 'KW-CAL-104',
          name: 'Earth Tester Spike 3-Wire',
          brand: 'Kyoritsu 4105A',
          dept: 'Electrical',
          interval: '1 ปี',
          dueMonth: 9,
          status: 'due_soon'
        },
        {
          controlNo: 'EQ-LG-012',
          name: 'Dial Indicator 0-10mm',
          brand: 'Mitutoyo 2046S',
          dept: 'LG',
          interval: '1 ปี',
          dueMonth: 10,
          status: 'upcoming'
        },
      ];

      const filtered = toolsMap.filter(t => (deptFilter === 'all') || (t.dept === deptFilter));

      filtered.forEach(t => {
        let monthsHtml = '';
        for (let m = 0; m < 12; m++) {
          let isDue = (t.dueMonth === m);
          let content = '<span class="text-muted" style="opacity:0.3;">-</span>';
          if (isDue) {
            if (t.status === 'overdue') {
              content =
                '<span class="badge bg-danger p-1" style="font-size:0.68rem;" title="เกินกำหนด">Overdue</span>';
            } else if (t.status === 'completed') {
              content =
                '<span class="badge bg-success p-1" style="font-size:0.68rem;" title="สอบเทียบแล้ว">Passed</span>';
            } else if (t.status === 'repair') {
              content =
                '<span class="badge bg-warning text-dark p-1" style="font-size:0.68rem;" title="ส่งซ่อม">Repair</span>';
            } else {
              content = '<span class="badge bg-primary p-1" style="font-size:0.68rem;" title="ตามแผนงาน">Plan</span>';
            }
          }
          monthsHtml += `<td class="${m === 9 ? 'bg-light' : ''}">${content}</td>`;
        }

        yearlyBody.innerHTML += `
      <tr>
        <td class="text-start"><strong class="text-primary font-monospace">${t.controlNo}</strong></td>
        <td class="text-start">
          <div class="fw-bold">${t.name}</div>
          <small class="text-muted">${t.brand}</small>
        </td>
        <td><span class="badge bg-label-secondary">${t.dept}</span></td>
        <td><small>${t.interval}</small></td>
        ${monthsHtml}
      </tr>
    `;
      });
    }

    function openEventDetail(id) {
      const event = frontCalibrationEvents.find(e => e.id === id);
      if (!event) return;

      document.getElementById('detailControlNo').textContent = event.controlNo;
      document.getElementById('detailToolName').textContent = `${event.toolName} (${event.brand})`;
      document.getElementById('detailDept').textContent = event.department;

      const [y, m, d] = event.date.split('-');
      document.getElementById('detailDueDate').textContent =
      `${parseInt(d)} ${frontThaiMonthNames[parseInt(m) - 1]} ${y}`;
      document.getElementById('detailInterval').textContent = event.interval || '1 ปี';
      document.getElementById('detailCalType').textContent = event.calType;
      document.getElementById('detailRemark').textContent = event.remark;

      const badgeEl = document.getElementById('detailStatusBadge');
      if (badgeEl) {
        if (event.status === 'overdue') {
          badgeEl.innerHTML = '<span class="badge bg-danger">เกินกำหนดสอบเทียบ</span>';
        } else if (event.status === 'upcoming') {
          badgeEl.innerHTML = '<span class="badge bg-info">แผนงานล่วงหน้า</span>';
        } else if (event.status === 'completed') {
          badgeEl.innerHTML = '<span class="badge bg-success">สอบเทียบแล้ว</span>';
        } else {
          badgeEl.innerHTML = '<span class="badge bg-warning text-dark">ครบกำหนดเดือนนี้</span>';
        }
      }

      const modal = new bootstrap.Modal(document.getElementById('modalEventDetail'));
      modal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
      frontRenderCalendar();
    });
  </script>
@endsection
