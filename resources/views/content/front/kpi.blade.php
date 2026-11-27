@php
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', __('ระบบติดตามตัวชี้วัดคุณภาพ (KPI Tracking Dashboard) - QMES'))

@section('page-style')
<style>
  body {
    background-color: #f4f5f7;
    color: #212529;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  /* Header Banner (Corporate Dark Modern) */
  .kpi-hero-header {
    background-color: #0f172a;
    background-image: 
      linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%);
    background-position: 40px 0, 40px 0, 0 0, 0 0;
    position: relative;
    padding: 2.25rem 0 2rem;
    color: #ffffff;
    border-bottom: 3px solid #ff9f43;
  }

  .kpi-hero-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.16) 0%, transparent 60%);
    pointer-events: none;
  }

  .kpi-page-wrapper {
    max-width: 1440px;
    margin: 0 auto;
    padding: 2rem 1.25rem 3.5rem;
  }

  /* Metric Card */
  .kpi-metric-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.25rem 1.4rem;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
  }

  .kpi-metric-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
  }

  .kpi-metric-card.status-pass {
    border-top: 3.5px solid #16a34a;
  }

  .kpi-metric-card.status-warn {
    border-top: 3.5px solid #ff9f43;
  }

  .kpi-metric-card.status-fail {
    border-top: 3.5px solid #ef4444;
  }

  .kpi-value-display {
    font-size: 2.15rem;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.5px;
    color: #0f172a;
  }

  /* Year filter button */
  .year-filter-btn {
    border-radius: 6px;
    padding: 0.35rem 0.85rem;
    font-size: 0.82rem;
    font-weight: 600;
    transition: all 0.15s ease;
  }
  .year-filter-btn.active {
    background-color: #ff9f43 !important;
    color: #1e293b !important;
    border-color: #ff9f43 !important;
    box-shadow: 0 2px 8px rgba(255, 159, 67, 0.35);
  }

  /* Table styling */
  .kpi-table th {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: #475569;
    background-color: #f8fafc !important;
    vertical-align: middle;
  }

  .kpi-table td {
    vertical-align: middle;
    font-size: 0.86rem;
  }

  /* Excel Crimson / Kumwell Department KPI Theme (Modern Executive SaaS Edition) */
  .kpi-crimson-banner {
    background: linear-gradient(135deg, #500709 0%, #740e18 45%, #941723 100%);
    position: relative;
    color: #ffffff;
    border-radius: 12px 12px 0 0;
    padding: 1.5rem 1.85rem;
    box-shadow: 0 10px 25px -5px rgba(112, 11, 14, 0.3);
    overflow: hidden;
  }
  .kpi-crimson-banner::before {
    content: "";
    position: absolute;
    top: -50%;
    right: -10%;
    width: 420px;
    height: 420px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
  }
  .kpi-crimson-banner::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  }

  .kpi-crimson-header-table th {
    background: linear-gradient(180deg, #6b101c 0%, #560b15 100%) !important;
    color: #ffffff !important;
    font-weight: 600 !important;
    font-size: 0.78rem !important;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    border-color: rgba(255, 255, 255, 0.12) !important;
    padding: 10px 6px !important;
    vertical-align: middle !important;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
  }

  .kpi-stat-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 1.25rem 1.35rem;
    border: 1px solid #eef2f6;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
  }
  .kpi-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    border-color: #cbd5e1;
  }
  .kpi-stat-card.card-total {
    border-top: 3.5px solid #475569;
  }
  .kpi-stat-card.card-completed {
    border-top: 3.5px solid #10b981;
  }
  .kpi-stat-card.card-pending {
    border-top: 3.5px solid #f43f5e;
  }
  .kpi-stat-card.card-rate {
    border-top: 3.5px solid #0284c7;
  }

  .kpi-stat-label {
    font-size: 0.78rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .kpi-stat-number {
    font-size: 2.25rem;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.8px;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  }

  .kpi-stat-icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    transition: transform 0.2s ease;
  }
  .kpi-stat-card:hover .kpi-stat-icon-wrapper {
    transform: scale(1.08);
  }

  .kpi-filter-bar {
    background: #fafbfc;
    border-bottom: 1px solid #edf2f7;
    padding: 0.85rem 1.5rem;
  }

  .kpi-check-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    border-radius: 6px;
    font-size: 0.95rem;
    transition: all 0.15s ease;
  }
  .kpi-check-icon.checked {
    background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
    color: #ffffff;
    border: 1px solid #0284c7;
    box-shadow: 0 2px 4px rgba(2, 132, 199, 0.3);
  }
  .kpi-check-icon.empty {
    border: 1.5px solid #e2e8f0;
    background-color: #f8fafc;
    color: transparent;
  }
  .kpi-check-icon.empty:hover {
    border-color: #cbd5e1;
    background-color: #f1f5f9;
  }

  #deptKpiTable tbody tr:nth-child(even) {
    background-color: #fafbfc;
  }
  #deptKpiTable tbody tr:hover {
    background-color: #f1f5f9 !important;
  }

  .kpi-remark-pill {
    display: inline-flex;
    align-items: center;
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
    font-size: 0.74rem;
    font-weight: 500;
    padding: 2px 8px;
    border-radius: 5px;
    line-height: 1.35;
  }

  .kpi-summary-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.25rem 1.4rem;
  }

  /* Bar chart visualizer */
  .monthly-bar-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    min-width: 0;
  }
  .monthly-bar-track {
    height: 150px;
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    gap: 4px;
    padding-bottom: 4px;
  }
  .monthly-bar-item {
    width: 12px;
    border-radius: 4px 4px 0 0;
    transition: height 0.3s ease;
    position: relative;
  }

  /* ==========================================================================
     KPI RESPONSIVE SYSTEM (Mobile, iPad, Laptop, PC Standard)
     ========================================================================== */
  @media (max-width: 767.98px) {
    .kpi-hero-header {
      padding: 1.25rem 0 1.5rem !important;
    }
    .kpi-hero-header h2 {
      font-size: 1.25rem !important;
      line-height: 1.35 !important;
    }
    .kpi-hero-header p {
      font-size: 0.8rem !important;
    }
    .kpi-page-wrapper {
      padding: 1rem 0.65rem 2.5rem !important;
    }
    .kpi-value-display {
      font-size: 1.6rem !important;
    }
    .kpi-card .card-body {
      padding: 1rem 0.85rem !important;
    }
    .kpi-table th, .kpi-table td {
      padding: 0.65rem 0.5rem !important;
      font-size: 0.8rem !important;
    }
  }

  @media (min-width: 768px) and (max-width: 991.98px) {
    .kpi-hero-header {
      padding: 1.5rem 0 1.75rem !important;
    }
    .kpi-hero-header h2 {
      font-size: 1.35rem !important;
    }
    .kpi-page-wrapper {
      padding: 1.25rem 1rem 2.5rem !important;
    }
    .kpi-value-display {
      font-size: 1.85rem !important;
    }
  }

  @media (min-width: 992px) and (max-width: 1399.98px) {
    .kpi-hero-header {
      padding: 1.5rem 0 2rem !important;
    }
    .kpi-hero-header h2 {
      font-size: 1.45rem !important;
    }
    .kpi-page-wrapper {
      padding: 1.5rem 1.25rem 2.5rem !important;
    }
  }
</style>
@endsection

@section('content')

<!-- 1. Corporate Dark Hero Header -->
<header class="kpi-hero-header no-print">
  <div class="container-xxl position-relative px-3 px-lg-4">
    
    <!-- Breadcrumb & Top Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent;">
          <li class="breadcrumb-item">
            <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
              <i class="ti tabler-home me-1"></i>{{ __('หน้าหลัก') }}
            </a>
          </li>
          <li class="breadcrumb-item">
            <a href="{{ route('front-registered-documents') }}" class="text-white-50 text-decoration-none">
              {{ __('คลังเอกสาร') }}
            </a>
          </li>
          <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
            {{ __('ระบบติดตามตัวชี้วัดคุณภาพ (KPI Tracking)') }}
          </li>
        </ol>
      </nav>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Year Switcher Buttons -->
        <div class="btn-group shadow-xs" role="group" aria-label="Year Selector">
          @foreach($years as $y)
            <a href="{{ route('front-kpi', ['year' => $y]) }}"
               class="btn btn-sm btn-outline-light year-filter-btn {{ $kpi['year'] == $y ? 'active' : '' }}">
              ปี {{ $y + 543 }} ({{ $y }})
            </a>
          @endforeach
        </div>

        <button type="button" class="btn btn-sm btn-outline-light d-inline-flex align-items-center" onclick="window.print()">
          <i class="ti tabler-printer me-1"></i>{{ __('พิมพ์รายงาน') }}
        </button>
        <a href="{{ url('/') }}" class="btn btn-sm text-white d-inline-flex align-items-center" style="background: rgba(255, 255, 255, 0.15);">
          <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
        </a>
      </div>
    </div>

    <!-- Title and Subtitle Row -->
    <div class="row align-items-center">
      <div class="col-lg-9">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
          <span class="badge bg-warning text-dark px-2.5 py-1 fw-bold fs-7 font-monospace">
            <i class="ti tabler-chart-arrows me-1"></i>KPI METRICS 2026
          </span>
          <span class="badge bg-dark text-light border border-secondary px-2.5 py-1">ISO 9001:2026 Quality Objectives</span>
          <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-2.5 py-1">
            <i class="ti tabler-broadcast me-1"></i>Real-time Data Calculation
          </span>
        </div>

        <h2 class="fw-bold text-white mb-2 hero-title-main" style="letter-spacing: -0.5px;">
          {{ __('ระบบติดตามตัวชี้วัดคุณภาพ (KPI Tracking Dashboard)') }}
        </h2>
        <p class="text-white-50 mb-0 fs-6 lh-base hero-desc" style="max-width: 860px;">
          {{ __('สรุปผลการดำเนินงานและสถิติกระบวนการควบคุมเอกสารสารสนเทศ QMES ประจำปี พ.ศ.') }} {{ $kpi['year_th'] }} 
          {{ __('ประเมินผลตามวัตถุประสงค์คุณภาพและข้อกำหนดมาตรฐานสากล คำนวณจากบันทึกการทำงานจริงทั้งหมดในระบบ') }}
        </p>
      </div>

      <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
        <div class="d-inline-flex flex-column align-items-lg-end p-3 rounded-3" 
             style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); min-width: 200px;">
          <span class="text-white-50 small mb-1 d-block">{{ __('อัปเดตข้อมูลล่าสุด') }}</span>
          <span class="text-warning fw-bold font-monospace fs-6">
            <i class="ti tabler-clock-check me-1"></i>{{ $kpi['generated'] }} น.
          </span>
          <span class="text-white-50" style="font-size: 0.72rem;">จากฐานข้อมูล QMES Live</span>
        </div>
      </div>
    </div>

  </div>
</header>

<div class="kpi-page-wrapper">

  <!-- ========================================================
       SECTION 1: 5 KEY HEADLINE METRICS (เหมือนกรอบด้านบนในรูปที่ 1)
       ======================================================== -->
  <div class="row g-3 mb-4">
    @foreach($kpi['headline'] as $m)
      @php
        $statusClass = $m['pass'] === true ? 'status-pass' : ($m['pass'] === false ? 'status-fail' : 'status-warn');
        $badgeClass = $m['pass'] === true ? 'bg-success' : ($m['pass'] === false ? 'bg-danger' : 'bg-warning text-dark');
        $badgeLabel = $m['pass'] === true ? 'บรรลุเป้า' : ($m['pass'] === false ? 'ไม่บรรลุเป้า' : 'กำลังดำเนินการ');
        if ($m['key'] === 'cycle' && $m['pass']) $badgeLabel = '▼ เร็วกว่าเป้า';
      @endphp
      <div class="col-xl col-md-6 col-12">
        <div class="kpi-metric-card h-100 {{ $statusClass }}">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="text-muted small fw-bold text-truncate" title="{{ $m['label'] }}">
              <i class="ti {{ $m['icon'] }} me-1 text-primary"></i>{{ $m['label'] }}
            </span>
            <span class="badge {{ $badgeClass }} fw-bold" style="font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">
              {{ $badgeLabel }}
            </span>
          </div>

          <div class="kpi-value-display mb-1">
            @if($m['value'] !== null)
              {{ $m['value'] }} <span class="fs-6 fw-normal text-muted">{{ $m['unit'] }}</span>
            @else
              <span class="text-muted fs-4">-</span>
            @endif
          </div>

          <div class="d-flex flex-column gap-1">
            <span class="text-dark small fw-semibold" style="font-size: 0.76rem;">{{ $m['target_text'] }}</span>
            <span class="text-muted" style="font-size: 0.72rem;">{{ $m['note'] }}</span>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- ========================================================
       SECTION 1.5: DEPARTMENT KPI TRACKING MATRIX (การติดตามตัวชี้วัดความสำเร็จของงานรายหน่วยงาน 2026)
       ======================================================== -->
  @if(!empty($kpi['dept_tracking']))
    @php
      $deptTrack = $kpi['dept_tracking'];
      $summary = $deptTrack['summary'];
      $monthly = $deptTrack['monthly_summary'];
    @endphp
    <div class="card border-0 shadow-sm rounded-3 mb-4 overflow-hidden">
      <!-- Excel Style Crimson Header -->
      <div class="kpi-crimson-banner d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
          <h3 class="fw-bold mb-1 text-white fs-4" style="letter-spacing: -0.3px; font-family: 'Public Sans', -apple-system, sans-serif;">
            {{ $deptTrack['title'] }}
          </h3>
          <div class="text-white mb-1 fs-6 fw-normal" style="opacity: 0.95;">
            {{ $deptTrack['subtitle'] }}
          </div>
          <div class="text-white small" style="opacity: 0.85; font-size: 0.82rem;">
            {{ $deptTrack['period_text'] }}
          </div>
        </div>
        <div class="text-lg-end text-white small font-monospace" style="opacity: 0.85; font-size: 0.82rem;">
          Update: {{ $deptTrack['updated_at'] }}
        </div>
      </div>

      <!-- 4 Top KPI Cards (Clean, Elevated, Executive Typography) -->
      <div class="p-3 p-lg-4 bg-white border-bottom">
        <div class="row g-3">
          <!-- 1. หน่วยงานทั้งหมด -->
          <div class="col-xl-3 col-sm-6">
            <div class="kpi-stat-card card-total d-flex align-items-center justify-content-between h-100">
              <div>
                <span class="kpi-stat-label d-block mb-1">หน่วยงานทั้งหมด</span>
                <div class="kpi-stat-number text-dark">
                  {{ $summary['total_departments'] }}
                </div>
                <span class="text-muted small" style="font-size: 0.76rem;">ฝ่าย / แผนกทั้งหมดในระบบ</span>
              </div>
              <div class="kpi-stat-icon-wrapper" style="background: #f1f5f9; color: #475569;">
                <i class="ti tabler-users"></i>
              </div>
            </div>
          </div>

          <!-- 2. ส่งครบแล้ว -->
          <div class="col-xl-3 col-sm-6">
            <div class="kpi-stat-card card-completed d-flex align-items-center justify-content-between h-100">
              <div>
                <span class="kpi-stat-label text-success d-block mb-1">ส่งครบแล้ว</span>
                <div class="kpi-stat-number text-success">
                  {{ $summary['completed_departments'] }}
                </div>
                <span class="text-success small fw-medium" style="font-size: 0.76rem;">ส่งข้อมูลครบถึงปัจจุบัน</span>
              </div>
              <div class="kpi-stat-icon-wrapper" style="background: #ecfdf5; color: #059669;">
                <i class="ti tabler-clipboard-check"></i>
              </div>
            </div>
          </div>

          <!-- 3. ยังไม่ได้ส่ง -->
          <div class="col-xl-3 col-sm-6">
            <div class="kpi-stat-card card-pending d-flex align-items-center justify-content-between h-100">
              <div>
                <span class="kpi-stat-label text-danger d-block mb-1">ยังส่งไม่ครบ</span>
                <div class="kpi-stat-number text-danger">
                  {{ $summary['pending_departments'] }}
                </div>
                <span class="text-danger small fw-medium" style="font-size: 0.76rem;">มีรอบการส่งที่ยังค้างอยู่</span>
              </div>
              <div class="kpi-stat-icon-wrapper" style="background: #fff1f2; color: #e11d48;">
                <i class="ti tabler-alert-triangle"></i>
              </div>
            </div>
          </div>

          <!-- 4. อัตราการส่ง -->
          <div class="col-xl-3 col-sm-6">
            <div class="kpi-stat-card card-rate d-flex align-items-center justify-content-between h-100">
              <div>
                <span class="kpi-stat-label text-primary d-block mb-1">อัตราการส่ง</span>
                <div class="kpi-stat-number text-dark">
                  {{ $summary['submission_rate'] }}
                </div>
                <span class="text-muted small" style="font-size: 0.76rem;">ภาพรวมการนำส่งตัวชี้วัด</span>
              </div>
              <div class="kpi-stat-icon-wrapper" style="background: #f0f9ff; color: #0284c7;">
                <i class="ti tabler-percentage"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Search & Segmented Filter Bar -->
      <div class="kpi-filter-bar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 440px;">
          <div class="input-group input-group-merge input-group-sm shadow-xs rounded-2 overflow-hidden border">
            <span class="input-group-text bg-white border-0 pe-1"><i class="ti tabler-search text-muted"></i></span>
            <input type="text" id="deptFilterInput" class="form-control bg-white border-0 ps-2" placeholder="ค้นหาชื่อฝ่าย / แผนก (เช่น Export, LPS, QC)...">
          </div>
        </div>
        <div class="d-flex align-items-center gap-1.5 flex-wrap">
          <span class="small text-muted fw-semibold me-1">แสดงตามสถานะ:</span>
          <div class="btn-group btn-group-sm p-1 rounded-pill bg-white border shadow-xs" role="group">
            <button type="button" class="btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn active btn-primary" data-filter="all">
              ทั้งหมด ({{ $summary['total_departments'] }})
            </button>
            <button type="button" class="btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn btn-outline-success border-0" data-filter="completed">
              ส่งครบแล้ว ({{ $summary['completed_departments'] }})
            </button>
            <button type="button" class="btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn btn-outline-danger border-0" data-filter="pending">
              ยังส่งไม่ครบ ({{ $summary['pending_departments'] }})
            </button>
          </div>
        </div>
      </div>

      <!-- Department Monthly Matrix Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" id="deptKpiTable">
          <thead>
            <tr class="kpi-crimson-header-table">
              <th class="text-center" style="width: 50px;">ลำดับ</th>
              <th style="min-width: 250px;">DIVISION / DEPARTMENT</th>
              @foreach($monthly['months'] as $m)
                <th class="text-center" style="width: 48px;">{{ $m }}</th>
              @endforeach
              <th style="min-width: 170px;">REMARK</th>
              <th class="text-center" style="width: 65px;">ที่ส่ง</th>
              <th class="text-center" style="width: 85px;">คิดเป็น</th>
            </tr>
          </thead>
          <tbody>
            @foreach($deptTrack['departments'] as $dept)
              <tr class="kpi-dept-row {{ $dept['is_completed'] ? 'row-completed' : 'row-pending' }}">
                <td class="text-center text-muted font-monospace fw-semibold" style="font-size: 0.82rem;">{{ $dept['no'] }}</td>
                <td class="fw-semibold text-dark dept-name-cell" style="font-size: 0.88rem;">
                  <div class="d-flex align-items-center gap-1.5 flex-wrap">
                    <span class="badge bg-label-secondary font-monospace" style="font-size: 0.70rem;">{{ $dept['code'] }}</span>
                    <span>{{ $dept['name'] }}</span>
                    @if($dept['is_completed'])
                      <span class="badge bg-label-success ms-1" style="font-size: 0.68rem; font-weight: 600;"><i class="ti tabler-check"></i> ดำเนินการสม่ำเสมอ</span>
                    @endif
                  </div>
                  @if(!empty($dept['name_th']) && $dept['name_th'] !== $dept['name'])
                    <div class="text-muted small fw-normal mt-0.5" style="font-size: 0.73rem;">{{ $dept['name_th'] }}</div>
                  @endif
                </td>
                @foreach($dept['months'] as $mIdx => $isSent)
                  <td class="text-center p-1">
                    @if($isSent)
                      <span class="kpi-check-icon checked" title="{{ $monthly['months'][$mIdx] }}: ส่งแล้ว">
                        <i class="ti tabler-check"></i>
                      </span>
                    @else
                      <span class="kpi-check-icon empty" title="{{ $monthly['months'][$mIdx] }}: ยังไม่ได้ส่ง"></span>
                    @endif
                  </td>
                @endforeach
                <td class="small">
                  @if($dept['remark'])
                    <span class="kpi-remark-pill">
                      <i class="ti tabler-info-circle me-1"></i>{{ $dept['remark'] }}
                    </span>
                  @else
                    <span class="text-muted opacity-25">-</span>
                  @endif
                </td>
                <td class="text-center font-monospace fw-bold text-dark fs-6">{{ $dept['sent_count'] }}</td>
                <td class="text-center font-monospace">
                  @php
                    $rateBadge = 'bg-light text-muted border';
                    if ($dept['sent_count'] >= 9) {
                      $rateBadge = 'bg-success text-white shadow-xs';
                    } elseif ($dept['sent_count'] >= 6) {
                      $rateBadge = 'bg-label-primary fw-bold';
                    } elseif ($dept['sent_count'] > 0) {
                      $rateBadge = 'bg-label-warning fw-semibold';
                    }
                  @endphp
                  <span class="badge {{ $rateBadge }} px-2 py-1" style="font-size: 0.76rem;">
                    {{ $dept['rate_percent'] }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Summary Box & Monthly Breakdown Table (Crimson Header) -->
      <div class="p-4 bg-white border-top">
        <div class="row g-4 align-items-center">
          
          <!-- Left: Summary Metrics -->
          <div class="col-xl-3 col-lg-4 col-12">
            <div class="kpi-summary-box h-100">
              <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-1.5 fs-6">
                <i class="ti tabler-calculator text-primary"></i>สรุปภาพรวมการส่ง (Summary)
              </h6>
              <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <span class="text-muted small">จำนวนแผนกทั้งหมด</span>
                <strong class="text-dark font-monospace fs-6">{{ $summary['total_departments'] }}</strong>
              </div>
              <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <span class="text-muted small">จำนวนการส่งทั้งหมด</span>
                <strong class="text-success font-monospace fs-6">{{ $summary['total_submissions'] }}</strong>
              </div>
              <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <span class="text-muted small">จำนวนไม่ได้ส่งทั้งหมด</span>
                <strong class="text-danger font-monospace fs-6">{{ $summary['total_unsubmitted'] }}</strong>
              </div>
              <div class="d-flex justify-content-between align-items-center pt-2.5">
                <span class="fw-bold text-dark small">อัตราการส่งรวม</span>
                <strong class="text-primary font-monospace fs-5">{{ $summary['overall_rate'] }}</strong>
              </div>
            </div>
          </div>

          <!-- Right: Monthly Breakdown Table (Crimson Header) -->
          <div class="col-xl-9 col-lg-8 col-12">
            <div class="table-responsive rounded-3 border overflow-hidden shadow-xs">
              <table class="table table-bordered align-middle mb-0 text-center text-nowrap">
                <thead>
                  <tr class="kpi-crimson-header-table">
                    @foreach($monthly['months'] as $m)
                      <th style="min-width: 55px;">{{ $m }}</th>
                    @endforeach
                  </tr>
                </thead>
                <tbody>
                  <tr style="background: #ffffff;">
                    @foreach($monthly['sent'] as $sentVal)
                      <td class="font-monospace fw-bold text-dark fs-6">{{ $sentVal }}</td>
                    @endforeach
                  </tr>
                  <tr style="background: #f8fafc;">
                    @foreach($monthly['unsent'] as $unsentVal)
                      <td class="font-monospace text-muted">{{ $unsentVal }}</td>
                    @endforeach
                  </tr>
                  <tr style="background: #f0fdf4;">
                    @foreach($monthly['rates'] as $rateVal)
                      <td class="font-monospace small fw-bold text-success">{{ $rateVal }}</td>
                    @endforeach
                  </tr>
                </tbody>
                <tfoot>
                  <tr class="small text-muted bg-white border-top">
                    <td colspan="12" class="text-start px-3 py-2" style="font-size: 0.74rem;">
                      <span class="me-3"><strong class="text-dark">แถวที่ 1:</strong> ส่งแล้ว</span>
                      <span class="me-3"><strong class="text-dark">แถวที่ 2:</strong> ยังไม่ได้ส่ง</span>
                      <span><strong class="text-dark">แถวที่ 3:</strong> อัตราการส่งต่อเดือน (%)</span>
                    </td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>

        </div>
      </div>
    </div>
  @endif

  <!-- ========================================================
       SECTION 2: QUARTERLY PERFORMANCE TABLE (ตรงตามตารางในรูปที่ 1)
       ======================================================== -->
  <div class="card border-0 shadow-sm rounded-3 mb-4 overflow-hidden">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-label-primary p-2 rounded">
          <i class="ti tabler-table fs-5"></i>
        </span>
        <div>
          <h5 class="card-title mb-0 fw-bold text-dark fs-6">
            {{ __('สรุปผลตัวชี้วัดรายไตรมาส (Quarterly Performance Tracking)') }}
          </h5>
          <small class="text-muted">เปรียบเทียบผลการดำเนินงานจริงเทียบกับเป้าหมายตลอดทั้ง 4 ไตรมาส ประจำปี {{ $kpi['year_th'] }}</small>
        </div>
      </div>
      <span class="badge bg-light text-dark border px-3 py-1.5 font-monospace fw-semibold">
        Fiscal Year {{ $kpi['year'] }}
      </span>
    </div>

    <div class="table-responsive">
      <table class="table table-hover kpi-table align-middle mb-0">
        <thead>
          <tr>
            <th style="min-width: 280px;">ตัวชี้วัด (KPI METRICS)</th>
            <th class="text-center" style="width: 140px;">เป้าหมาย (TARGET)</th>
            <th class="text-center" style="width: 120px;">Q1/{{ $kpi['year_th'] }}</th>
            <th class="text-center" style="width: 120px;">Q2/{{ $kpi['year_th'] }}</th>
            <th class="text-center" style="width: 120px;">Q3/{{ $kpi['year_th'] }}</th>
            <th class="text-center" style="width: 120px;">Q4/{{ $kpi['year_th'] }}</th>
            <th class="text-center" style="width: 140px;">สถานะภาพรวม</th>
          </tr>
        </thead>
        <tbody>
          @foreach($kpi['quarterly'] as $k => $row)
            @php
              $overallBadge = 'bg-secondary';
              $overallText = 'ไม่มีข้อมูล';
              if ($row['pass'] === true) {
                $overallBadge = 'bg-success';
                $overallText = 'ผ่านเกณฑ์';
              } elseif ($row['pass'] === false) {
                $overallBadge = 'bg-danger';
                $overallText = 'ต้องปรับปรุง';
              }
              if ($k === 'volume') {
                $overallBadge = 'bg-label-primary text-primary';
                $overallText = 'รวม ' . ($kpi['dar']['total'] ?? 0) . ' รายการ';
              }
            @endphp
            <tr>
              <td class="fw-bold text-dark">
                <span class="badge bg-label-secondary font-monospace me-1.5">{{ $loop->iteration }}</span>
                {{ $row['label'] }}
              </td>
              <td class="text-center text-muted fw-semibold font-monospace">{{ $row['target'] }}</td>
              @for($qi = 1; $qi <= 4; $qi++)
                @php $val = $row['q'][$qi] ?? null; @endphp
                <td class="text-center font-monospace">
                  @if($val !== null)
                    <strong class="{{ $k === 'cycle' ? ($val <= 7 ? 'text-success' : 'text-danger') : ($row['dir'] === 'gte' ? ($val >= $row['goal'] ? 'text-success' : 'text-danger') : 'text-dark') }}">
                      {{ $val }}{{ $row['unit'] }}
                    </strong>
                  @else
                    <span class="text-muted opacity-50">-</span>
                  @endif
                </td>
              @endfor
              <td class="text-center">
                <span class="badge {{ $overallBadge }} px-2.5 py-1 fw-semibold" style="font-size: 0.78rem;">
                  {{ $overallText }}
                </span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- ========================================================
       SECTION 3: 2-COLUMN DEEP-DIVE ANALYTICS
       ======================================================== -->
  <div class="row g-4 mb-4">
    
    <!-- LEFT COLUMN: Monthly Volume + Backlog / Aging Table -->
    <div class="col-lg-7">

      <!-- Monthly Throughput Chart Card -->
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
          <div>
            <h6 class="fw-bold mb-0 text-dark fs-6">
              <i class="ti tabler-chart-bar me-1.5 text-primary"></i>ปริมาณคำขอและอัตราการปิดงานรายเดือน
            </h6>
            <small class="text-muted">เปรียบเทียบคำขอยื่นใหม่ (สีฟ้า) กับคำขอที่ขึ้นทะเบียนเสร็จสิ้น (สีเขียว)</small>
          </div>
          <div class="d-flex align-items-center gap-3">
            <span class="d-inline-flex align-items-center gap-1 small text-muted">
              <span style="width: 10px; height: 10px; background: #38bdf8; border-radius: 2px;"></span> ยื่นคำขอ
            </span>
            <span class="d-inline-flex align-items-center gap-1 small text-muted">
              <span style="width: 10px; height: 10px; background: #22c55e; border-radius: 2px;"></span> เสร็จสิ้น
            </span>
          </div>
        </div>
        <div class="card-body p-4">
          @php
            $maxMonthly = max(array_merge($kpi['monthly']['submitted'], $kpi['monthly']['completed'])) ?: 1;
          @endphp
          <div class="d-flex justify-content-between align-items-end" style="height: 160px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
            @for($m = 0; $m < 12; $m++)
              @php
                $subH = round(($kpi['monthly']['submitted'][$m] / $maxMonthly) * 140);
                $comH = round(($kpi['monthly']['completed'][$m] / $maxMonthly) * 140);
              @endphp
              <div class="monthly-bar-col">
                <div class="monthly-bar-track">
                  <div class="monthly-bar-item" style="height: {{ max(4, $subH) }}px; background: #38bdf8;" 
                       title="{{ $kpi['monthly']['labels'][$m] }}: ยื่น {{ $kpi['monthly']['submitted'][$m] }} รายการ"></div>
                  <div class="monthly-bar-item" style="height: max(4, {{ $comH }}px); background: #22c55e;"
                       title="{{ $kpi['monthly']['labels'][$m] }}: เสร็จสิ้น {{ $kpi['monthly']['completed'][$m] }} รายการ"></div>
                </div>
                <span class="text-muted" style="font-size: 0.72rem; margin-top: 6px;">{{ $kpi['monthly']['labels'][$m] }}</span>
              </div>
            @endfor
          </div>
          
          <div class="row g-2 mt-3 pt-2 text-center">
            <div class="col-4">
              <div class="p-2 bg-light rounded">
                <span class="text-muted d-block small">คำขอทั้งหมดปีนี้</span>
                <strong class="text-dark fs-5 font-monospace">{{ $kpi['dar']['total'] }}</strong> รายการ
              </div>
            </div>
            <div class="col-4">
              <div class="p-2 bg-light rounded">
                <span class="text-muted d-block small">อนุมัติเสร็จสิ้น</span>
                <strong class="text-success fs-5 font-monospace">{{ $kpi['dar']['completed'] }}</strong> รายการ
              </div>
            </div>
            <div class="col-4">
              <div class="p-2 bg-light rounded">
                <span class="text-muted d-block small">เฉลี่ยเวลาดำเนินการ</span>
                <strong class="text-primary fs-5 font-monospace">{{ $kpi['dar']['avg_cycle'] ?? '-' }}</strong> วัน
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- DAR Backlog & Aging Table -->
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div>
            <h6 class="fw-bold mb-0 text-dark fs-6">
              <i class="ti tabler-hourglass-high me-1.5 text-warning"></i>รายการคำขอที่อยู่ระหว่างดำเนินการ (Active Backlog)
            </h6>
            <small class="text-muted">ตรวจสอบคำขอที่ค้างในกระบวนการ พร้อมระบุจำนวนวัน Aging เพื่อป้องกันการล่าช้า</small>
          </div>
          <span class="badge {{ $kpi['backlog']['overdue'] > 0 ? 'bg-danger' : 'bg-success' }} px-2.5 py-1">
            ค้างรวม {{ $kpi['backlog']['total'] }} รายการ (เกิน SLA: {{ $kpi['backlog']['overdue'] }})
          </span>
        </div>

        <div class="table-responsive" style="max-height: 380px;">
          <table class="table table-hover kpi-table align-middle mb-0">
            <thead class="sticky-top">
              <tr>
                <th>เลขที่คำขอ</th>
                <th>ชื่อเอกสาร / แผนก</th>
                <th class="text-center">ขั้นตอนปัจจุบัน</th>
                <th class="text-center">Aging (วัน)</th>
                <th class="text-center">การดำเนินการ</th>
              </tr>
            </thead>
            <tbody>
              @forelse($kpi['backlog']['rows'] as $r)
                <tr class="{{ $r['overdue'] ? 'table-warning bg-opacity-25' : '' }}">
                  <td>
                    <strong class="text-warning font-monospace">{{ $r['dar_no'] }}</strong>
                    <div class="text-muted small font-monospace">{{ $r['doc_code'] ?: '-' }}</div>
                  </td>
                  <td>
                    <div class="fw-semibold text-dark text-truncate" style="max-width: 220px;" title="{{ $r['doc_name'] }}">
                      {{ $r['doc_name'] }}
                    </div>
                    <span class="badge bg-label-secondary" style="font-size: 0.70rem;">แผนก: {{ $r['department'] }}</span>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-label-info text-info font-monospace px-2 py-1" style="font-size: 0.74rem;">
                      {{ $r['step_label'] }}
                    </span>
                  </td>
                  <td class="text-center">
                    <span class="badge {{ $r['overdue'] ? 'bg-danger' : 'bg-label-primary' }} rounded-pill px-2.5 py-1 font-monospace">
                      {{ $r['aging_days'] }} วัน
                    </span>
                  </td>
                  <td class="text-center">
                    <a href="{{ route('front-dar-detail', ['id' => str_replace('/', '-', $r['dar_no'])]) }}" 
                       class="btn btn-xs btn-outline-primary px-2 py-1" title="ดูรายละเอียดคำขอ">
                      <i class="ti tabler-arrow-right"></i>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">
                    <i class="ti tabler-circle-check fs-2 text-success d-block mb-1"></i>
                    ไม่มีคำขอค้างในระบบ ทุกรายการได้รับการดำเนินการเสร็จสิ้น
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN: Department Acknowledgment + Calibration Alerts + Master Breakdown -->
    <div class="col-lg-5">

      <!-- 1. Department Acknowledgment Breakdown -->
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
          <div>
            <h6 class="fw-bold mb-0 text-dark fs-6">
              <i class="ti tabler-building-community me-1.5 text-primary"></i>การรับทราบเอกสารรายแผนก
            </h6>
            <small class="text-muted">ติดตามอัตราการกดรับทราบเอกสารแจกจ่าย (เรียงจากน้อยไปมาก)</small>
          </div>
          <span class="badge bg-label-primary font-monospace">{{ count($kpi['ack']['by_dept']) }} แผนก</span>
        </div>
        <div class="card-body p-3" style="max-height: 280px; overflow-y: auto;">
          @forelse(array_slice($kpi['ack']['by_dept'], 0, 7) as $d)
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold text-dark small">{{ $d['dept'] }}</span>
                <span class="small font-monospace {{ $d['rate'] >= 90 ? 'text-success fw-bold' : ($d['rate'] >= 50 ? 'text-warning fw-bold' : 'text-danger fw-bold') }}">
                  {{ $d['acked'] }}/{{ $d['total'] }} ({{ $d['rate'] }}%)
                </span>
              </div>
              <div class="progress" style="height: 6px;">
                <div class="progress-bar {{ $d['rate'] >= 90 ? 'bg-success' : ($d['rate'] >= 50 ? 'bg-warning' : 'bg-danger') }}"
                     role="progressbar" style="width: {{ $d['rate'] }}%;" aria-valuenow="{{ $d['rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          @empty
            <div class="text-center text-muted py-3">ยังไม่มีข้อมูลการแจกจ่ายในปีนี้</div>
          @endforelse
          <div class="text-center mt-2 pt-2 border-top">
            <a href="{{ route('front-document-distribution') }}" class="small text-primary text-decoration-none fw-semibold">
              <i class="ti tabler-external-link me-1"></i>เปิดระบบติดตามการแจกจ่ายฉบับเต็ม
            </a>
          </div>
        </div>
      </div>

      <!-- 2. Calibration Alerts & Maintenance Status -->
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
          <div>
            <h6 class="fw-bold mb-0 text-dark fs-6">
              <i class="ti tabler-tool me-1.5 text-warning"></i>แจ้งเตือนเครื่องมือวัด (Calibration Alert)
            </h6>
            <small class="text-muted">เครื่องมือที่เกินกำหนด / ใกล้ครบกำหนดสอบเทียบ</small>
          </div>
          <span class="badge {{ $kpi['calibration']['overdue'] > 0 ? 'bg-danger' : 'bg-success' }}">
            Overdue: {{ $kpi['calibration']['overdue'] }}
          </span>
        </div>
        <div class="card-body p-3">
          @if(!empty($kpi['calibration']['list']))
            <ul class="list-group list-group-flush">
              @foreach(array_slice($kpi['calibration']['list'], 0, 4) as $item)
                <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                  <div>
                    <div class="fw-semibold text-dark small">{{ $item['name'] }}</div>
                    <span class="text-muted" style="font-size: 0.72rem;">S/N: {{ $item['serial'] ?: '-' }} &bull; แผนก: {{ $item['dept'] }}</span>
                  </div>
                  <div>
                    @if($item['state'] === 'overdue')
                      <span class="badge bg-danger">เกิน {{ abs($item['days_left']) }} วัน</span>
                    @elseif($item['state'] === 'due_soon')
                      <span class="badge bg-warning text-dark">อีก {{ $item['days_left'] }} วัน</span>
                    @elseif($item['state'] === 'repair')
                      <span class="badge bg-secondary">ส่งซ่อม</span>
                    @endif
                  </div>
                </li>
              @endforeach
            </ul>
          @else
            <div class="text-center text-success py-3">
              <i class="ti tabler-circle-check fs-2 d-block mb-1"></i>
              เครื่องมือวัดทุกรายการอยู่ในอายุการสอบเทียบสมบูรณ์
            </div>
          @endif
          <div class="text-center mt-2 pt-2 border-top">
            <a href="{{ route('front-calibration-calendar') }}" class="small text-primary text-decoration-none fw-semibold">
              <i class="ti tabler-calendar-event me-1"></i>เปิดปฏิทินแผนสอบเทียบประจำปี
            </a>
          </div>
        </div>
      </div>

      <!-- 3. Document Master List by Type Structure -->
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
          <div>
            <h6 class="fw-bold mb-0 text-dark fs-6">
              <i class="ti tabler-folders me-1.5 text-primary"></i>สัดส่วนเอกสารควบคุม (Master List Breakdown)
            </h6>
            <small class="text-muted">จำนวนเอกสารที่มีผลบังคับใช้ แยกตามประเภทเอกสาร</small>
          </div>
          <span class="badge bg-success font-monospace">{{ $kpi['documents']['active'] }} ฉบับ</span>
        </div>
        <div class="card-body p-3">
          <div class="row g-2">
            @foreach($kpi['documents']['by_type'] as $t)
              <div class="col-6">
                <div class="p-2.5 border rounded-2 bg-light d-flex justify-content-between align-items-center">
                  <div>
                    <strong class="text-dark d-block small font-monospace">{{ $t['code'] }}</strong>
                    <span class="text-muted" style="font-size: 0.70rem;">{{ $t['name'] }}</span>
                  </div>
                  <span class="badge bg-white text-dark border font-monospace fw-bold">{{ $t['count'] }}</span>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ========================================================
       SECTION 4: QUICK LINKS & DASHBOARD BANNER
       ======================================================== -->
  <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md bg-label-primary rounded-3 d-flex align-items-center justify-content-center">
          <i class="ti tabler-layout-dashboard fs-3 text-primary"></i>
        </div>
        <div>
          <h6 class="fw-bold mb-0 text-dark">ต้องการดูสถิติเชิงลึกหรือข้อมูลการตรวจประเมินฉบับเต็ม?</h6>
          <small class="text-muted">สามารถเข้าสู่ระบบ Dashboard ผู้บริหารและผู้ดูแลระบบเพื่อดูรายงานฉบับสมบูรณ์ กราฟเปรียบเทียบ และ Audit Trail</small>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route('front-registered-documents') }}" class="btn btn-sm btn-outline-secondary px-3">
          <i class="ti tabler-list me-1"></i>คลังเอกสาร Master List
        </a>
        <a href="{{ route('front-dar-tracking') }}" class="btn btn-sm btn-outline-warning text-dark px-3">
          <i class="ti tabler-timeline me-1"></i>ติดตามสถานะคำขอ
        </a>
        <a href="{{ url('/dashboard') }}" class="btn btn-sm btn-primary px-3 shadow-xs">
          <i class="ti tabler-external-link me-1"></i>เข้าสู่ Dashboard ผู้บริหาร
        </a>
      </div>
    </div>
  </div>

</div>

@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const filterInput = document.getElementById('deptFilterInput');
  const filterButtons = document.querySelectorAll('.dept-filter-btn');
  const tableRows = document.querySelectorAll('#deptKpiTable tbody tr.kpi-dept-row');

  let currentFilter = 'all';

  function applyFilters() {
    const query = (filterInput ? filterInput.value : '').trim().toLowerCase();

    tableRows.forEach(row => {
      const nameCell = row.querySelector('.dept-name-cell');
      const name = nameCell ? nameCell.textContent.toLowerCase() : '';
      const isCompleted = row.classList.contains('row-completed');

      // Check text search
      const matchesSearch = !query || name.includes(query);

      // Check category filter
      let matchesCategory = true;
      if (currentFilter === 'completed') {
        matchesCategory = isCompleted;
      } else if (currentFilter === 'pending') {
        matchesCategory = !isCompleted;
      }

      if (matchesSearch && matchesCategory) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  if (filterInput) {
    filterInput.addEventListener('input', applyFilters);
  }

  filterButtons.forEach(btn => {
    btn.addEventListener('click', function () {
      filterButtons.forEach(b => {
        b.classList.remove('btn-primary', 'btn-success', 'btn-danger', 'active', 'text-white');
        if (b.dataset.filter === 'completed') {
          b.className = 'btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn btn-outline-success border-0 text-success';
        } else if (b.dataset.filter === 'pending') {
          b.className = 'btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn btn-outline-danger border-0 text-danger';
        } else {
          b.className = 'btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn btn-outline-primary border-0 text-primary';
        }
      });

      this.classList.add('active', 'text-white');
      if (this.dataset.filter === 'completed') {
        this.className = 'btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn btn-success active text-white shadow-xs';
      } else if (this.dataset.filter === 'pending') {
        this.className = 'btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn btn-danger active text-white shadow-xs';
      } else {
        this.className = 'btn btn-xs rounded-pill px-3 fw-semibold dept-filter-btn btn-primary active text-white shadow-xs';
      }

      currentFilter = this.dataset.filter;
      applyFilters();
    });
  });
});
</script>
@endsection
