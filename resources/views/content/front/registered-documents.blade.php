@php
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', __('ข้อมูลเอกสารขึ้นทะเบียนทั้งหมด (Master List of Registered Documents) - QMES'))

@section('page-style')
<style>
  body {
    background-color: #f4f5f7;
    color: #212529;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  /* Header Banner (Corporate Dark Modern) */
  .reg-hero-header {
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
    border-bottom: 3px solid #ff9f43;
  }

  .reg-hero-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.15) 0%, transparent 60%);
    pointer-events: none;
  }

  /* KPI Summary Card */
  .kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 1.25rem;
    transition: all 0.2s ease;
  }
  .kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    border-color: #cbd5e1;
  }

  /* Filter Card */
  .filter-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
  }

  /* Master List Table */
  .master-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
  }

  .master-table th {
    background-color: #1e293b;
    color: #f8fafc;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    vertical-align: middle;
    padding: 1rem 0.85rem;
    border: none;
  }

  .master-table td {
    vertical-align: middle;
    padding: 1rem 0.85rem;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.88rem;
  }

  .master-table th:first-child,
  .master-table td:first-child {
    padding-left: 1.5rem !important;
  }
  .master-table th:last-child,
  .master-table td:last-child {
    padding-right: 1.5rem !important;
  }

  .master-table tbody tr:hover {
    background-color: #f8fafc;
  }

  .hover-elevate {
    transition: all 0.2s ease;
  }
  .hover-elevate:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12) !important;
  }

  /* Card Grid Mode */
  .reg-doc-grid-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    transition: all 0.25s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .reg-doc-grid-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    border-color: #f97316;
  }

  .effective-date-pill {
    background: #fffbeb;
    border: 1px solid rgba(245, 158, 11, 0.35);
    border-radius: 6px;
    padding: 0.45rem 0.75rem;
  }

  .tab-type-btn {
    border-radius: 8px;
    padding: 0.55rem 1rem;
    font-size: 0.875rem;
    font-weight: 600;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
  }
  .tab-type-btn.active {
    background-color: #ea580c;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);
  }
  .tab-type-btn:not(.active) {
    background-color: #f1f5f9;
    color: #475569;
  }
  .tab-type-btn:not(.active):hover {
    background-color: #e2e8f0;
    color: #0f172a;
  }

  /* Print Master List Styles */
  @media print {
    body * {
      visibility: hidden !important;
    }
    #printableMasterListArea,
    #printableMasterListArea * {
      visibility: visible !important;
    }
    #printableMasterListArea {
      position: absolute !important;
      left: 0 !important;
      top: 0 !important;
      width: 100% !important;
      display: block !important;
      background: #ffffff !important;
      color: #000000 !important;
      padding: 0 !important;
      margin: 0 !important;
    }
    .print-table {
      width: 100% !important;
      border-collapse: collapse !important;
    }
    .print-table th, .print-table td {
      border: 1px solid #475569 !important;
      padding: 6px 8px !important;
      color: #000000 !important;
    }
    .print-table th {
      background-color: #f1f5f9 !important;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
    @page {
      size: A4 landscape;
      margin: 8mm 10mm;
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
    .reg-hero-header {
      padding: 1.5rem 0 1.25rem !important;
    }

    .hero-title-main {
      font-size: 1.35rem !important;
      line-height: 1.35 !important;
    }

    .hero-title-sub {
      font-size: 1.05rem !important;
      display: block;
      margin-top: 0.25rem;
    }

    .hero-desc {
      font-size: 0.82rem !important;
      line-height: 1.4 !important;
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

    .hero-top-actions {
      margin-bottom: 1.25rem;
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

  .reg-hero-header .badge {
    white-space: normal !important;
    max-width: 100%;
    line-height: 1.35;
    word-break: break-word;
    text-align: left;
  }
</style>
@endsection

@section('content')

<!-- 1. Hero Header Banner -->
<header class="reg-hero-header">
  <div class="container position-relative">
    
    <!-- Breadcrumb & Top Links -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent;">
          <li class="breadcrumb-item">
            <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
              <i class="ti tabler-home me-1"></i>{{ __('หน้าหลัก') }}
            </a>
          </li>
          <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
            {{ __('ข้อมูลเอกสารขึ้นทะเบียนทั้งหมด (Master List)') }}
          </li>
        </ol>
      </nav>
      
      <div class="hero-top-actions">
        <a href="{{ route('front-dar-registration') }}" class="btn btn-sm btn-warning text-dark fw-bold shadow-sm d-inline-flex align-items-center btn-main-action">
          <i class="ti tabler-file-plus me-1"></i>{{ __('ขอดำเนินการขึ้นทะเบียน') }}
        </a>
        <a href="{{ route('front-dar-tracking') }}" class="btn btn-sm bg-white text-dark fw-semibold shadow-sm d-inline-flex align-items-center btn-sub-action">
          <i class="ti tabler-timeline me-1 text-primary"></i>{{ __('ติดตามสถานะ') }}
        </a>
        <a href="{{ url('/') }}" class="btn btn-sm text-white d-inline-flex align-items-center btn-sub-action" style="background: rgba(255, 255, 255, 0.15);">
          <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
        </a>
      </div>
    </div>

    <!-- Title and Subtitle -->
    <div class="row align-items-center">
      <div class="col-lg-9">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap mt-2 mt-md-0" style="row-gap: 0.5rem; column-gap: 0.5rem;">
          <span class="badge bg-warning text-dark px-2_5 py-1 fw-bold fs-7">
            <i class="ti tabler-certificate me-1"></i>{{ __('ขึ้นทะเบียนเอกสาร') }}
          </span>
          <span class="text-white-50 d-none d-sm-inline">|</span>
          <span class="badge bg-dark text-light border border-secondary px-2 py-1">ISO 9001:2026 &amp; ISO 27001</span>
          <span class="badge bg-success px-2 py-1">
            <i class="ti tabler-circle-check me-1"></i>{{ __('ประกาศบังคับใช้ล่าสุด') }}
          </span>
        </div>
        <h2 class="fw-bold text-white mb-2 hero-title-main" style="letter-spacing: -0.5px;">
          {{ __('ข้อมูลเอกสารขึ้นทะเบียนทั้งหมด') }}
          <span class="text-warning fw-normal hero-title-sub"> (Document Master List)</span>
        </h2>
        <p class="text-white-50 mb-0 fs-6 lh-base hero-desc" style="max-width: 820px;">
          {{ __('ระบบคลังเอกสารควบคุมสารสนเทศ ระเบียบปฏิบัติ (Procedure), วิธีการปฏิบัติงาน (Work Instruction), นโยบาย (Policy) และแบบฟอร์ม (Form) ที่ผ่านการอนุมัติและขึ้นทะเบียนประกาศบังคับใช้อย่างเป็นทางการทั้งหมดในระบบ QMES') }}
        </p>
      </div>

      <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
        <div class="hero-counter-box d-inline-flex flex-column align-items-lg-end p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);">
          <div>
            <span class="text-white-50 small mb-1 d-block">{{ __('เอกสารขึ้นทะเบียนทั้งระบบ') }}</span>
            <span class="text-success small fw-medium">
              <i class="ti tabler-shield-check me-1"></i>{{ __('ควบคุมและมีผลบังคับใช้') }}
            </span>
          </div>
          <div class="display-6 fw-bold text-warning mb-0">{{ $allCount }} <span class="fs-6 text-white-50 fw-normal">รายการ</span></div>
        </div>
      </div>
    </div>

  </div>
</header>

<!-- Main Container -->
<div class="container py-4">


  <!-- 3. Type Category Filter Pills (Desktop Pills & Mobile Dropdown) -->
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    
    <!-- Desktop Tabs (>= 768px) -->
    <div class="d-none d-md-flex flex-wrap gap-2">
      <a href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'all', 'page' => 1])) }}" 
         class="tab-type-btn {{ $currentType === 'all' ? 'active' : '' }}">
        <i class="ti tabler-layout-grid"></i> {{ __('ทั้งหมด') }} ({{ $allCount }})
      </a>
      <a href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'PR', 'page' => 1])) }}" 
         class="tab-type-btn {{ $currentType === 'PR' ? 'active' : '' }}">
        <i class="ti tabler-file-certificate"></i> {{ __('Procedure (PR/SOP)') }} ({{ $typeCounts['PR'] }})
      </a>
      <a href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'WI', 'page' => 1])) }}" 
         class="tab-type-btn {{ $currentType === 'WI' ? 'active' : '' }}">
        <i class="ti tabler-tool"></i> {{ __('Work Instruction (WI)') }} ({{ $typeCounts['WI'] }})
      </a>
      <a href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'PO', 'page' => 1])) }}" 
         class="tab-type-btn {{ $currentType === 'PO' ? 'active' : '' }}">
        <i class="ti tabler-shield-lock"></i> {{ __('Policy & Manual (PO/QM)') }} ({{ $typeCounts['PO'] }})
      </a>
      <a href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'FM', 'page' => 1])) }}" 
         class="tab-type-btn {{ $currentType === 'FM' ? 'active' : '' }}">
        <i class="ti tabler-forms"></i> {{ __('แบบฟอร์ม (Form/FM)') }} ({{ $typeCounts['FM'] }})
      </a>
    </div>

    <!-- Mobile Dropdown Selector (< 768px) - กดเป็นลิสต์ลงมา -->
    <div class="d-block d-md-none w-100">
      <div class="dropdown w-100">
        <button class="btn w-100 d-flex justify-content-between align-items-center py-2 px-3 fw-bold shadow-xs dropdown-toggle" 
                type="button" id="mobileDocTypeDropdown" data-bs-toggle="dropdown" aria-expanded="false" 
                style="background-color: #ea580c; color: #ffffff; border: none; border-radius: 8px;">
          <span class="d-flex align-items-center gap-2">
            @if($currentType === 'PR')
              <i class="ti tabler-file-certificate fs-5"></i> Procedure (PR/SOP)
            @elseif($currentType === 'WI')
              <i class="ti tabler-tool fs-5"></i> Work Instruction (WI)
            @elseif($currentType === 'PO')
              <i class="ti tabler-shield-lock fs-5"></i> Policy & Manual (PO/QM)
            @elseif($currentType === 'FM')
              <i class="ti tabler-forms fs-5"></i> แบบฟอร์ม (Form/FM)
            @else
              <i class="ti tabler-layout-grid fs-5"></i> ทั้งหมด (All Types)
            @endif
          </span>
          <span class="badge bg-white text-dark ms-2 rounded-pill px-2">
            @if($currentType === 'PR')
              {{ $typeCounts['PR'] }}
            @elseif($currentType === 'WI')
              {{ $typeCounts['WI'] }}
            @elseif($currentType === 'PO')
              {{ $typeCounts['PO'] }}
            @elseif($currentType === 'FM')
              {{ $typeCounts['FM'] }}
            @else
              {{ $allCount }}
            @endif
          </span>
        </button>
        <ul class="dropdown-menu w-100 shadow-lg border-0 py-2 mt-1" aria-labelledby="mobileDocTypeDropdown" style="border-radius: 10px;">
          <li>
            <a class="dropdown-item d-flex justify-content-between align-items-center py-2 px-3 {{ $currentType === 'all' ? 'active fw-bold' : '' }}" 
               href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'all', 'page' => 1])) }}">
              <span><i class="ti tabler-layout-grid me-2 text-warning"></i>{{ __('ทั้งหมด (All Types)') }}</span>
              <span class="badge bg-light text-dark border">{{ $allCount }}</span>
            </a>
          </li>
          <li><hr class="dropdown-divider my-1"></li>
          <li>
            <a class="dropdown-item d-flex justify-content-between align-items-center py-2 px-3 {{ $currentType === 'PR' ? 'active fw-bold' : '' }}" 
               href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'PR', 'page' => 1])) }}">
              <span><i class="ti tabler-file-certificate me-2 text-primary"></i>Procedure (PR/SOP)</span>
              <span class="badge bg-light text-dark border">{{ $typeCounts['PR'] }}</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item d-flex justify-content-between align-items-center py-2 px-3 {{ $currentType === 'WI' ? 'active fw-bold' : '' }}" 
               href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'WI', 'page' => 1])) }}">
              <span><i class="ti tabler-tool me-2 text-info"></i>Work Instruction (WI)</span>
              <span class="badge bg-light text-dark border">{{ $typeCounts['WI'] }}</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item d-flex justify-content-between align-items-center py-2 px-3 {{ $currentType === 'PO' ? 'active fw-bold' : '' }}" 
               href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'PO', 'page' => 1])) }}">
              <span><i class="ti tabler-shield-lock me-2 text-danger"></i>Policy & Manual (PO/QM)</span>
              <span class="badge bg-light text-dark border">{{ $typeCounts['PO'] }}</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item d-flex justify-content-between align-items-center py-2 px-3 {{ $currentType === 'FM' ? 'active fw-bold' : '' }}" 
               href="{{ route('front-registered-documents', array_merge(request()->query(), ['type' => 'FM', 'page' => 1])) }}">
              <span><i class="ti tabler-forms me-2 text-success"></i>แบบฟอร์ม (Form/FM)</span>
              <span class="badge bg-light text-dark border">{{ $typeCounts['FM'] }}</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- View Mode Switcher -->
    <div class="btn-group btn-group-sm ms-auto" role="group">
      <button type="button" class="btn btn-outline-secondary {{ $viewMode === 'table' ? 'active' : '' }}" id="btnViewTable" onclick="switchView('table')">
        <i class="ti tabler-table me-1"></i>{{ __('ตาราง Master List') }}
      </button>
      <button type="button" class="btn btn-outline-secondary {{ $viewMode === 'grid' ? 'active' : '' }}" id="btnViewGrid" onclick="switchView('grid')">
        <i class="ti tabler-layout-grid me-1"></i>{{ __('การ์ดแสดงผล') }}
      </button>
    </div>
  </div>

  <!-- 4. Search & Filter Bar -->
  <div class="filter-panel p-3 mb-4 shadow-xs">
    <form method="GET" action="{{ route('front-registered-documents') }}" id="filterForm">
      <input type="hidden" name="type" value="{{ $currentType }}">
      <input type="hidden" name="view" id="viewInput" value="{{ $viewMode }}">

      <div class="row g-2 align-items-center">
        <!-- Search Keyword -->
        <div class="col-lg-3 col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted">
              <i class="ti tabler-search"></i>
            </span>
            <input type="text" name="q" class="form-control border-start-0" 
                   placeholder="{{ __('ค้นหารหัสเอกสาร เช่น DC-PR, ชื่อเอกสาร, หรือชื่อผู้จัดทำ...') }}"
                   value="{{ $searchQuery }}">
          </div>
        </div>

        <!-- Filter Status (เลือกสถานะ) -->
        <div class="col-lg-2 col-md-3">
          <select name="status" class="form-select text-secondary" onchange="this.form.submit()">
            <option value="all" {{ ($currentStatus ?? 'all') === 'all' ? 'selected' : '' }}>{{ __('ทุกสถานะ') }}</option>
            <option value="effective" {{ ($currentStatus ?? '') === 'effective' ? 'selected' : '' }}>{{ __('ขึ้นทะเบียนแล้ว (Effective)') }}</option>
            <option value="pending" {{ ($currentStatus ?? '') === 'pending' ? 'selected' : '' }}>{{ __('รอประกาศใช้ (Pending)') }}</option>
            <option value="cancelled" {{ in_array(($currentStatus ?? ''), ['cancelled', 'obsolete', 'superseded']) ? 'selected' : '' }}>{{ __('ยกเลิก/ล้าสมัย (Obsolete / Superseded)') }}</option>
          </select>
        </div>

        <!-- Filter Department -->
        <div class="col-lg-2 col-md-3">
          <select name="dept" class="form-select text-secondary" onchange="this.form.submit()">
            <option value="all" {{ $currentDept === 'all' ? 'selected' : '' }}>{{ __('ทุกหน่วยงานรับผิดชอบ') }}</option>
            @foreach ($departments as $key => $name)
              @if ($key !== 'all')
                <option value="{{ $key }}" {{ $currentDept === $key ? 'selected' : '' }}>{{ $name }}</option>
              @endif
            @endforeach
          </select>
        </div>

        <!-- Filter Standard -->
        <div class="col-lg-2 col-md-3">
          <select name="standard" class="form-select text-secondary" onchange="this.form.submit()">
            <option value="all" {{ $currentStandard === 'all' ? 'selected' : '' }}>{{ __('ทุกมาตรฐานสากล') }}</option>
            <option value="ISO 9001" {{ $currentStandard === 'ISO 9001' ? 'selected' : '' }}>ISO 9001:2026</option>
            <option value="ISO 27001" {{ $currentStandard === 'ISO 27001' ? 'selected' : '' }}>ISO/IEC 27001</option>
            <option value="ISO 14001" {{ $currentStandard === 'ISO 14001' ? 'selected' : '' }}>ISO 14001</option>
            <option value="ISO 45001" {{ $currentStandard === 'ISO 45001' ? 'selected' : '' }}>ISO 45001</option>
            <option value="IATF" {{ $currentStandard === 'IATF' ? 'selected' : '' }}>IATF 16949</option>
          </select>
        </div>

        <!-- Sort -->
        <div class="col-lg-2 col-md-6">
          <select name="sort" class="form-select text-secondary" onchange="this.form.submit()">
            <option value="newest" {{ $currentSort === 'newest' ? 'selected' : '' }}>{{ __('วันที่ประกาศล่าสุด') }}</option>
            <option value="code_asc" {{ $currentSort === 'code_asc' ? 'selected' : '' }}>{{ __('รหัสเอกสาร (A-Z)') }}</option>
            <option value="rev_desc" {{ $currentSort === 'rev_desc' ? 'selected' : '' }}>{{ __('ฉบับแก้ไข (Rev สูงสุด)') }}</option>
            <option value="title_asc" {{ $currentSort === 'title_asc' ? 'selected' : '' }}>{{ __('ชื่อเอกสาร (ก-ฮ / A-Z)') }}</option>
          </select>
        </div>

        <!-- Buttons -->
        <div class="col-lg-1 col-md-6 d-flex gap-1">
          <button type="submit" class="btn btn-primary w-100 px-2" title="{{ __('ค้นหา') }}">
            <i class="ti tabler-search"></i>
          </button>
          @if (!empty($searchQuery) || $currentType !== 'all' || ($currentStatus ?? 'all') !== 'all' || $currentDept !== 'all' || $currentStandard !== 'all')
            <a href="{{ route('front-registered-documents') }}" class="btn btn-outline-secondary px-2" title="{{ __('ล้างตัวกรอง') }}">
              <i class="ti tabler-rotate-clockwise"></i>
            </a>
          @endif
        </div>
      </div>
    </form>
  </div>

  <!-- Search Filter Result Info -->
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="small text-muted">
      {{ __('แสดงผล') }} <strong class="text-dark">{{ $documents->firstItem() ?? 0 }} - {{ $documents->lastItem() ?? 0 }}</strong> 
      {{ __('จากทั้งหมด') }} <strong class="text-dark">{{ $filteredCount }}</strong> {{ __('รายการที่ขึ้นทะเบียน') }}
      @if (!empty($searchQuery))
        <span class="ms-1">({{ __('คำค้นหา:') }} "<span class="text-primary">{{ $searchQuery }}</span>")</span>
      @endif
    </div>

    <div>
      <button type="button" class="btn btn-sm btn-outline-secondary shadow-xs d-inline-flex align-items-center" onclick="openPrintModal()">
        <i class="ti tabler-printer me-1"></i>{{ __('พิมพ์ Master List') }}
      </button>
    </div>
  </div>

  <!-- 5. VIEW MODE: Table Master List -->
  <div id="tableViewWrapper" class="{{ $viewMode === 'grid' ? 'd-none' : '' }}">
    <div class="master-table-card shadow-sm mb-4">
      <div class="table-responsive">
        <table class="table master-table mb-0 align-middle">
          <thead>
            <tr>
              <th style="width: 125px;">{{ __('รหัสเอกสาร') }}</th>
              <th style="width: 65px;" class="text-center">Rev.</th>
              <th style="width: 155px;">{{ __('ประเภท / แผนก') }}</th>
              <th>{{ __('ชื่อเอกสารและขอบเขต') }}</th>
              <th style="width: 145px;">{{ __('ลงวันที่บังคับใช้') }}</th>
              <th style="width: 120px;" class="text-center">{{ __('สถานะ') }}</th>
              <th style="width: 115px;" class="text-center">{{ __('รายละเอียด') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($documents as $doc)
              <tr>
                <!-- Code -->
                <td>
                  <span class="badge bg-{{ $doc['badge'] ?? 'primary' }} py-1 px-2 fw-semibold fs-7 font-monospace">
                    {{ $doc['code'] }}
                  </span>
                  @if (!empty($doc['dar_no']))
                    <div class="mt-1">
                      <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.7rem;" title="เลขที่คำขอ DAR: {{ $doc['dar_no'] }}">
                        <i class="ti tabler-file-certificate me-0.5 text-warning"></i>{{ $doc['dar_no'] }}
                      </span>
                    </div>
                  @endif
                </td>

                <!-- Rev -->
                <td class="text-center">
                  <span class="badge bg-label-dark font-monospace">
                    {{ $doc['rev'] }}
                  </span>
                </td>

                <!-- Type / Department Combined -->
                <td>
                  <div class="d-flex align-items-center gap-1 mb-1 flex-wrap">
                    <span class="badge bg-light text-primary border border-primary-subtle font-monospace px-2 py-0.5 fw-bold" title="{{ $doc['type'] }}">
                      {{ $doc['type_code'] ?? $doc['type'] }}
                    </span>
                    <span class="badge bg-light text-dark border font-monospace px-2 py-0.5 fw-semibold" title="{{ $doc['dept'] }}">
                      {{ strtoupper($doc['dept_code'] ?? $doc['dept']) }}
                    </span>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width: 145px; font-size: 0.78rem;" title="{{ $doc['dept'] }}">
                    <i class="ti tabler-building me-1 opacity-75"></i>{{ $doc['dept'] }}
                  </div>
                </td>

                <!-- Title & Description -->
                <td>
                  <div class="fw-bold text-dark mb-1">
                    <a href="javascript:void(0)" class="text-dark text-decoration-none hover-primary doc-preview-trigger"
                       onclick="showDocModal({{ json_encode($doc) }})">
                      {{ $doc['title'] }}
                    </a>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width: 450px;">
                    {{ $doc['description'] }}
                  </div>
                  <div class="mt-1 d-flex align-items-center gap-2 small text-secondary">
                    <span><i class="ti tabler-user me-1 opacity-75"></i>{{ $doc['author'] }}</span>
                    @if (!empty($doc['standard']))
                      <span>&bull;</span>
                      <span class="text-success"><i class="ti tabler-shield-check me-1"></i>{{ $doc['standard'] }}</span>
                    @endif
                  </div>
                </td>

                <!-- Effective Date -->
                <td>
                  <div class="text-nowrap fw-semibold text-dark">
                    <i class="ti tabler-calendar text-warning me-1"></i>{{ $doc['thai_date'] }}
                  </div>
                  <div class="text-muted small">({{ $doc['effective_date'] }})</div>
                </td>

                <!-- Status & Revision Control -->
                <td class="text-center">
                  @php
                    $st = $doc['status'] ?? 'ขึ้นทะเบียนแล้ว';
                    $badgeCls = 'bg-success';
                    $iconCls = 'tabler-circle-check';
                    $isObsolete = str_contains($st, 'ยกเลิก') || ($doc['status_key'] ?? '') === 'cancelled' || ($doc['is_current_version'] ?? 1) == 0;
                    if ($isObsolete) {
                      $badgeCls = 'bg-danger';
                      $iconCls = 'tabler-archive';
                    } elseif (str_contains($st, 'รอ') || ($doc['status_key'] ?? '') === 'pending') {
                      $badgeCls = 'bg-warning text-dark';
                      $iconCls = 'tabler-clock';
                    }
                  @endphp
                  <span class="badge {{ $badgeCls }} bg-opacity-90 px-2 py-1">
                    <i class="ti {{ $iconCls }} me-1"></i>{{ $st }}
                  </span>
                  @if (!empty($doc['superseded_by_rev']))
                    <div class="small text-danger fw-bold mt-1" style="font-size: 0.72rem;">
                      <i class="ti tabler-arrow-forward me-0.5"></i>แทนที่โดย Rev.{{ $doc['superseded_by_rev'] }}
                    </div>
                  @elseif (!empty($doc['cancellation_reason']))
                    <div class="small text-muted mt-1" style="font-size: 0.7rem;" title="{{ $doc['cancellation_reason'] }}">
                      <i class="ti tabler-info-circle me-0.5"></i>{{ \Illuminate\Support\Str::limit($doc['cancellation_reason'], 24) }}
                    </div>
                  @endif
                </td>

                <!-- Details (ดูขั้นตอน >) -->
                <td class="text-center">
                  <a href="{{ route('front-dar-detail', $doc['code']) }}" 
                     class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 py-1 px-2.5 shadow-xs text-nowrap rounded-pill hover-elevate"
                     title="{{ __('ดูสายการอนุมัติและขั้นตอนดำเนินงาน (Workflow Approval Chain)') }}">
                    <span class="fw-semibold" style="font-size: 0.8rem;">{{ __('ดูขั้นตอน') }}</span>
                    <i class="ti tabler-chevron-right fs-6"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5">
                  <div class="py-4 text-center">
                    <i class="ti tabler-file-search fs-1 text-muted opacity-50 mb-3 d-block mx-auto"></i>
                    <h5 class="fw-bold text-secondary">{{ __('ไม่พบเอกสารที่ตรงกับเงื่อนไขการค้นหา') }}</h5>
                    <p class="text-muted small mb-3">{{ __('โปรดลองเปลี่ยนคำค้นหา หรือล้างตัวกรองเพื่อดูเอกสารทั้งหมด') }}</p>
                    <a href="{{ route('front-registered-documents') }}" class="btn btn-sm btn-outline-primary">
                      <i class="ti tabler-rotate-clockwise me-1"></i>{{ __('ล้างค่าตัวกรองทั้งหมด') }}
                    </a>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- 6. VIEW MODE: Card Grid -->
  <div id="gridViewWrapper" class="{{ $viewMode === 'grid' ? '' : 'd-none' }}">
    <div class="row g-4 mb-4">
      @forelse ($documents as $doc)
        <div class="col-md-6 col-lg-4">
          <div class="reg-doc-grid-card shadow-sm p-3">
            
            <!-- Top Badges -->
            <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
              <div class="d-flex align-items-center gap-1 flex-wrap">
                <span class="badge bg-{{ $doc['badge'] ?? 'primary' }} font-monospace py-1 px-2">{{ $doc['code'] }}</span>
                <span class="badge bg-label-dark font-monospace">Rev. {{ $doc['rev'] }}</span>
                <span class="badge bg-light text-dark border">{{ $doc['type'] }}</span>
                @if (!empty($doc['dar_no']))
                  <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.68rem;" title="เลขที่คำขอ DAR: {{ $doc['dar_no'] }}">
                    <i class="ti tabler-file-certificate me-0.5 text-warning"></i>{{ $doc['dar_no'] }}
                  </span>
                @endif
              </div>
              @php
                $st = $doc['status'] ?? 'ขึ้นทะเบียนแล้ว';
                $badgeCls = 'bg-success';
                $iconCls = 'tabler-circle-check';
                $isObsolete = str_contains($st, 'ยกเลิก') || ($doc['status_key'] ?? '') === 'cancelled' || ($doc['is_current_version'] ?? 1) == 0;
                if ($isObsolete) {
                  $badgeCls = 'bg-danger';
                  $iconCls = 'tabler-archive';
                } elseif (str_contains($st, 'รอ') || ($doc['status_key'] ?? '') === 'pending') {
                  $badgeCls = 'bg-warning text-dark';
                  $iconCls = 'tabler-clock';
                }
              @endphp
              <div class="d-flex flex-column align-items-end gap-1">
                <span class="badge {{ $badgeCls }} bg-opacity-90 px-2 py-1 small">
                  <i class="ti {{ $iconCls }} me-1"></i>{{ $st }}
                </span>
                @if (!empty($doc['superseded_by_rev']))
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.68rem;">
                    แทนที่โดย Rev.{{ $doc['superseded_by_rev'] }}
                  </span>
                @endif
              </div>
            </div>

            <!-- Title -->
            <h6 class="fw-bold text-dark mb-2 lh-base flex-grow-1" style="min-height: 48px;">
              <a href="javascript:void(0)" class="text-dark text-decoration-none hover-primary"
                 onclick="showDocModal({{ json_encode($doc) }})">
                {{ $doc['title'] }}
              </a>
            </h6>

            <!-- Date Box -->
            <div class="effective-date-pill mb-3 d-flex align-items-center gap-2">
              <i class="ti tabler-calendar-event fs-5 text-warning"></i>
              <div>
                <div class="text-muted" style="font-size: 0.72rem;">{{ __('ลงวันที่ประกาศบังคับใช้') }}</div>
                <div class="fw-bold text-dark small">{{ $doc['thai_date'] }} ({{ $doc['effective_date'] }})</div>
              </div>
            </div>

            <!-- Description -->
            <p class="text-secondary small mb-3 text-truncate-3" style="font-size: 0.82rem; height: 58px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
              {{ $doc['description'] }}
            </p>

            <!-- Metadata info -->
            <div class="border-top pt-2 mb-3 small text-muted d-flex justify-content-between align-items-center">
              <span><i class="ti tabler-building me-1 opacity-75"></i>{{ $doc['dept'] }}</span>
              <span class="text-success"><i class="ti tabler-shield-check me-1"></i>{{ $doc['standard'] ?? 'ISO 9001' }}</span>
            </div>

            <!-- Action button (Read-only View) -->
            <button type="button" class="btn btn-sm btn-outline-primary w-100" onclick="showDocModal({{ json_encode($doc) }})">
              <i class="ti tabler-file-text me-1"></i>{{ __('ดูรายละเอียดเอกสาร') }}
            </button>

          </div>
        </div>
      @empty
        <div class="col-12 text-center py-5">
          <div class="py-4 text-center">
            <i class="ti tabler-file-search fs-1 text-muted opacity-50 mb-3 d-block mx-auto"></i>
            <h5 class="fw-bold text-secondary">{{ __('ไม่พบเอกสารที่ตรงกับเงื่อนไขการค้นหา') }}</h5>
            <p class="text-muted small mb-3">{{ __('โปรดลองเปลี่ยนคำค้นหา หรือล้างตัวกรองเพื่อดูเอกสารทั้งหมด') }}</p>
            <a href="{{ route('front-registered-documents') }}" class="btn btn-sm btn-outline-primary">
              <i class="ti tabler-rotate-clockwise me-1"></i>{{ __('ล้างค่าตัวกรองทั้งหมด') }}
            </a>
          </div>
        </div>
      @endforelse
    </div>
  </div>

  <!-- 7. Pagination -->
  @if ($documents->hasPages())
    <div class="d-flex justify-content-center mt-3">
      {{ $documents->links('pagination::bootstrap-5') }}
    </div>
  @endif

</div>

<!-- 8. Document Detail Modal -->
<div class="modal fade" id="docDetailModal" tabindex="-1" aria-labelledby="docDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Modal Header -->
      <div class="modal-header text-white p-3" style="background-color: #1f2228; border-bottom: 3px solid #ff9f43;">
        <div class="d-flex align-items-center gap-2">
          <i class="ti tabler-file-certificate fs-4 text-warning"></i>
          <h5 class="modal-title fw-bold text-white mb-0" id="docDetailModalLabel">
            {{ __('รายละเอียดเอกสารและขั้นตอนการปฏิบัติงาน (Document Details & Workflow Steps)') }}
          </h5>
        </div>
      </div>

      <!-- Modal Body -->
      <div class="modal-body p-4">
        
        <!-- Obsolete / Superseded Alert Banner -->
        <div id="modalObsoleteAlert" class="alert alert-danger d-flex align-items-start gap-2 mb-3 d-none">
          <i class="ti tabler-alert-triangle fs-3 mt-0.5 flex-shrink-0 text-danger"></i>
          <div>
            <div class="fw-bold" style="font-size: 0.95rem;">
              เอกสารฉบับนี้เป็นฉบับยกเลิก / ล้าสมัย (Obsolete / Superseded)
            </div>
            <div id="modalObsoleteReason" class="small mt-1 text-dark opacity-90">
              ถูกแทนที่โดยเอกสารฉบับแก้ไขใหม่เรียบร้อยแล้ว
            </div>
          </div>
        </div>

        <!-- Badges & Status -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-primary fs-6 font-monospace" id="modalCode">DC-PR-001</span>
            <span class="badge bg-label-dark font-monospace" id="modalRev">Rev. 03</span>
            <span class="badge bg-label-info" id="modalType">Procedure</span>
            <span class="badge bg-light text-dark border font-monospace" id="modalDarNo"><i class="ti tabler-file-certificate me-1 text-warning"></i>DAR: -</span>
          </div>
          <span class="badge bg-success bg-opacity-90 px-2_5 py-1_5" id="modalStatus">
            <i class="ti tabler-circle-check me-1"></i>{{ __('ขึ้นทะเบียนแล้ว') }}
          </span>
        </div>

        <!-- Document Title -->
        <h4 class="fw-bold text-dark mb-3 lh-base" id="modalTitle">
          Procedure การควบคุมเอกสารสารสนเทศและบันทึกคุณภาพ
        </h4>

        <!-- Effective Date Box -->
        <div class="p-3 rounded-2 mb-3 border border-warning border-opacity-50" style="background-color: #fffbeb;">
          <div class="d-flex align-items-center">
            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px; min-width: 44px;">
              <i class="ti tabler-calendar-event fs-4"></i>
            </div>
            <div>
              <div class="text-muted small fw-medium">{{ __('ลงวันที่ประกาศบังคับใช้ (Effective Date)') }}</div>
              <div class="fw-bold text-dark fs-5" id="modalDate">
                01 ต.ค. 2569 (01/10/2026)
              </div>
            </div>
          </div>
        </div>

        <!-- Description Box -->
        <div class="mb-3">
          <label class="text-muted small fw-semibold text-uppercase d-block mb-1">
            <i class="ti tabler-align-left me-1"></i>{{ __('รายละเอียดและวัตถุประสงค์เบื้องต้น') }}
          </label>
          <div class="p-3 bg-light rounded-2 border text-secondary small lh-base" id="modalDesc">
            รายละเอียดข้อกำหนด...
          </div>
        </div>

        <!-- Metadata Grid -->
        <div class="row g-2 mb-3 small">
          <div class="col-sm-6">
            <div class="p-2 border rounded bg-light">
              <span class="text-muted d-block" style="font-size: 0.75rem;">{{ __('หน่วยงานรับผิดชอบ') }}</span>
              <strong class="text-dark" id="modalDept">DCC / HA</strong>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-2 border rounded bg-light">
              <span class="text-muted d-block" style="font-size: 0.75rem;">{{ __('มาตรฐานที่สอดคล้อง') }}</span>
              <strong class="text-success" id="modalStandard">ISO 9001:2026</strong>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-2 border rounded bg-light">
              <span class="text-muted d-block" style="font-size: 0.75rem;">{{ __('ผู้จัดทำ (Originator)') }}</span>
              <strong class="text-dark" id="modalAuthor">สมชาย มั่นคง</strong>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-2 border rounded bg-light">
              <span class="text-muted d-block" style="font-size: 0.75rem;">{{ __('ผู้อนุมัติ (Approver)') }}</span>
              <strong class="text-dark" id="modalApprover">กิตติศักดิ์ อภิบาล</strong>
            </div>
          </div>
        </div>

        <!-- Workflow Steps Stepper (ขั้นตอนกระบวนการเอกสาร SS-MS-01 & SS-MS-04) -->
        <div class="mb-3 p-3 bg-light rounded-3 border">
          <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-1">
            <label class="text-muted small fw-bold text-uppercase mb-0">
              <i class="ti tabler-route me-1 text-primary"></i>{{ __('ขั้นตอนกระบวนการเอกสาร (Document Workflow Steps)') }}
            </label>
            <span class="badge bg-success bg-opacity-15 text-success border border-success-subtle fs-7">
              <i class="ti tabler-circle-check me-1"></i>{{ __('ผ่านขั้นตอนอนุมัติ & ขึ้นทะเบียนแล้ว') }}
            </span>
          </div>
          
          <div class="row g-2 text-center pt-1 mb-2">
            <!-- Step 1 -->
            <div class="col-6 col-sm-4 col-md">
              <div class="p-2 rounded bg-white border border-success-subtle h-100 shadow-2xs">
                <span class="badge bg-success rounded-pill px-2 py-0.5 mb-1" style="font-size: 0.68rem;">STEP 1</span>
                <div class="fw-bold text-dark text-truncate" style="font-size: 0.76rem;">ยื่นคำขอ DAR</div>
                <small class="text-muted d-block text-truncate" style="font-size: 0.68rem;">ผู้จัดทำยื่นคำขอ</small>
                <div class="text-success mt-1" style="font-size: 0.72rem;"><i class="ti tabler-check"></i> สำเร็จ</div>
              </div>
            </div>
            <!-- Step 2 -->
            <div class="col-6 col-sm-4 col-md">
              <div class="p-2 rounded bg-white border border-success-subtle h-100 shadow-2xs">
                <span class="badge bg-success rounded-pill px-2 py-0.5 mb-1" style="font-size: 0.68rem;">STEP 2</span>
                <div class="fw-bold text-dark text-truncate" style="font-size: 0.76rem;">ทบทวนเอกสาร</div>
                <small class="text-muted d-block text-truncate" style="font-size: 0.68rem;">Reviewer ตรวจสอบ</small>
                <div class="text-success mt-1" style="font-size: 0.72rem;"><i class="ti tabler-check"></i> ผ่านแล้ว</div>
              </div>
            </div>
            <!-- Step 3 -->
            <div class="col-6 col-sm-4 col-md">
              <div class="p-2 rounded bg-white border border-success-subtle h-100 shadow-2xs">
                <span class="badge bg-success rounded-pill px-2 py-0.5 mb-1" style="font-size: 0.68rem;">STEP 3</span>
                <div class="fw-bold text-dark text-truncate" style="font-size: 0.76rem;">CEO อนุมัติ</div>
                <small class="text-muted d-block text-truncate" style="font-size: 0.68rem;">ผู้บริหารลงนาม</small>
                <div class="text-success mt-1" style="font-size: 0.72rem;"><i class="ti tabler-check"></i> อนุมัติแล้ว</div>
              </div>
            </div>
            <!-- Step 4 -->
            <div class="col-6 col-sm-6 col-md">
              <div class="p-2 rounded bg-white border border-primary-subtle h-100 shadow-2xs">
                <span class="badge bg-primary rounded-pill px-2 py-0.5 mb-1" style="font-size: 0.68rem;">STEP 4</span>
                <div class="fw-bold text-dark text-truncate" style="font-size: 0.76rem;">แจกจ่าย/รับทราบ</div>
                <small class="text-muted d-block text-truncate" style="font-size: 0.68rem;">SS-MS-04 ยืนยัน</small>
                <div class="text-primary mt-1" style="font-size: 0.72rem;"><i class="ti tabler-bell-ringing"></i> ติดตามรายคน</div>
              </div>
            </div>
            <!-- Step 5 -->
            <div class="col-12 col-sm-6 col-md">
              <a href="{{ route('front-document-distribution') }}" class="text-decoration-none d-block h-100" title="{{ __('คลิกเพื่อไปยังระบบแจกจ่ายเอกสาร (SS-MS-04)') }}">
                <div class="p-2 rounded bg-white border border-success-subtle h-100 shadow-2xs hover-elevate cursor-pointer">
                  <span class="badge bg-success rounded-pill px-2 py-0.5 mb-1" style="font-size: 0.68rem;">STEP 5</span>
                  <div class="fw-bold text-dark text-truncate" style="font-size: 0.76rem;">Master List</div>
                  <small class="text-muted d-block text-truncate" style="font-size: 0.68rem;">SS-MS-01 จัดเก็บ</small>
                  <div class="text-primary mt-1" style="font-size: 0.72rem;"><i class="ti tabler-send"></i> ไปยังระบบแจกจ่าย &rarr;</div>
                </div>
              </a>
            </div>
          </div>
          
          <div class="d-flex justify-content-between align-items-center pt-2 border-top">
            <small class="text-muted" style="font-size: 0.75rem;">
              <i class="ti tabler-folder me-1 text-warning"></i>โฟลเดอร์จัดเก็บ: <code>Document System / [<span id="modalFolderType">Type</span>] / [<span id="modalFolderDept">Dept</span>]</code>
            </small>
            <a href="{{ route('front-document-distribution') }}" class="btn btn-xs btn-outline-primary py-0.5 px-2" style="font-size: 0.75rem;">
              <i class="ti tabler-send me-1"></i>{{ __('ดูข้อมูลการแจกจ่าย & รับทราบ') }} &rarr;
            </a>
          </div>
        </div>

        <!-- File Attachment Box -->
        <div class="p-3 rounded-2 border bg-light d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="bg-danger text-white rounded p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
              <i class="ti tabler-file-type-pdf fs-4"></i>
            </div>
            <div>
              <div class="fw-bold text-dark small" id="modalFileName">DC-PR-001-Rev03.pdf</div>
              <div class="text-muted" style="font-size: 0.75rem;" id="modalFileSize">3.8 MB &bull; 14 หน้า</div>
            </div>
          </div>
          <a href="javascript:void(0)" class="btn btn-sm btn-outline-danger" onclick="alert('ดาวน์โหลดไฟล์เอกสารควบคุมฉบับสมบูรณ์ (Watermarked PDF)')">
            <i class="ti tabler-download me-1"></i>{{ __('ดาวน์โหลด PDF') }}
          </a>
        </div>

      </div>

      <!-- Modal Footer -->
      <div class="modal-footer bg-light p-3 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
          {{ __('ปิดหน้าต่าง') }}
        </button>
        <div class="d-flex gap-2">
          <a href="#" id="modalDetailLink" class="btn btn-outline-primary">
            <i class="ti tabler-route me-1"></i>{{ __('ดูสายการอนุมัติ & ขั้นตอน (Workflow)') }}
          </a>
          <button type="button" class="btn btn-primary" onclick="alert('เปิดเอกสารสำหรับอ่านผ่านเบราว์เซอร์ออนไลน์ (Read-only Viewer)')">
            <i class="ti tabler-file-search me-1"></i>{{ __('เปิดอ่านออนไลน์') }}
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- ========================================================
     MODAL: เลือกรายการสำหรับพิมพ์ MASTER LIST (PRINT PREVIEW LIST)
     ======================================================== -->
<div class="modal fade" id="printMasterListModal" tabindex="-1" aria-labelledby="printMasterListModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-3">
      
      <!-- Modal Header (ไม่มีปุ่มกากบาทมุมบนขวาตามมาตรฐาน) -->
      <div class="modal-header text-white p-3" style="background: linear-gradient(135deg, #1f2228 0%, #2c3038 100%); border-bottom: 3px solid #ff9f43;">
        <div class="d-flex align-items-center gap-2">
          <div class="avatar avatar-sm bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center">
            <i class="ti tabler-printer fs-4"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-white mb-0" id="printMasterListModalLabel">
              {{ __('เลือกรายการสำหรับพิมพ์ Master List (Print Document Master List)') }}
            </h5>
            <small class="text-white-50">
              {{ __('เลือกรายการเอกสารที่ต้องการรวมในรายงาน Master List (เลือกแล้ว') }} <strong id="printSelectedCountBadge" class="text-warning">0</strong> {{ __('รายการ)') }}
            </small>
          </div>
        </div>
      </div>

      <!-- Modal Body -->
      <div class="modal-body p-4 bg-light">
        <!-- Control & Search Bar -->
        <div class="bg-white p-3 rounded-3 border mb-3 shadow-xs">
          <div class="row g-2 align-items-center">
            <!-- Search Input Box -->
            <div class="col-lg-6 col-md-6 col-12">
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                  <i class="ti tabler-search"></i>
                </span>
                <input type="text" id="modalPrintSearchInput" class="form-control bg-light border-start-0 border-end-0 ps-1" 
                       placeholder="{{ __('พิมพ์ค้นหารหัส, ชื่อเอกสาร, หน่วยงาน, หรือคำสำคัญ...') }}" 
                       oninput="filterModalPrintTable(this.value)">
                <button class="btn btn-outline-secondary border-start-0 bg-light text-muted d-none" type="button" id="btnClearModalPrintSearch" onclick="clearModalPrintSearch()" title="{{ __('ล้างคำค้นหา') }}">
                  <i class="ti tabler-x fs-6"></i>
                </button>
              </div>
            </div>

            <!-- Selection Quick Controls -->
            <div class="col-lg-6 col-md-6 col-12 d-flex flex-wrap justify-content-md-end justify-content-between align-items-center gap-2">
              <div class="form-check form-check-inline mb-0">
                <input class="form-check-input" type="checkbox" id="selectAllPrintCheckbox" checked onchange="toggleSelectAllPrint(this.checked)">
                <label class="form-check-label fw-bold text-dark cursor-pointer" for="selectAllPrintCheckbox">
                  {{ __('เลือกทั้งหมด') }} (<span id="printTotalItemsCount">{{ count($allFilteredDocs ?? []) }}</span> {{ __('รายการ') }})
                </label>
              </div>
              <div class="vr d-none d-sm-block"></div>
              <div class="d-flex align-items-center gap-1">
                <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5" onclick="toggleSelectAllPrint(true)">
                  <i class="ti tabler-checks me-1"></i>{{ __('เลือกทั้งหมด') }}
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2.5" onclick="toggleSelectAllPrint(false)">
                  <i class="ti tabler-square me-1"></i>{{ __('ล้างการเลือก') }}
                </button>
              </div>
            </div>
          </div>

          <!-- Filter Info & Visible Rows Counter -->
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 pt-2 border-top small">
            <div class="d-flex align-items-center gap-2">
              <span class="text-muted"><i class="ti tabler-filter me-1 text-warning"></i>{{ __('เงื่อนไขตัวกรองหน้าหลัก:') }}</span>
              <span class="badge bg-label-primary font-monospace">
                {{ $currentType !== 'all' ? $currentType : 'ทุกประเภท' }} &bull; {{ ($currentStatus ?? 'all') !== 'all' ? $currentStatus : 'ทุกสถานะ' }}
              </span>
            </div>
            <div class="text-muted">
              {{ __('แสดงผลในตาราง:') }} <strong class="text-primary" id="printVisibleRowsCount">{{ count($allFilteredDocs ?? []) }}</strong> / <strong>{{ count($allFilteredDocs ?? []) }}</strong> {{ __('รายการ') }}
            </div>
          </div>
        </div>

        <!-- Table of Items to Print -->
        <div class="table-responsive bg-white rounded-3 border shadow-xs" style="max-height: 480px;">
          <table class="table table-hover align-middle mb-0" id="printSelectionTable" style="font-size: 0.88rem;">
            <thead class="table-light sticky-top">
              <tr>
                <th style="width: 45px;" class="text-center">#</th>
                <th style="width: 130px;">{{ __('รหัสเอกสาร') }}</th>
                <th style="width: 65px;" class="text-center">Rev.</th>
                <th style="width: 130px;">{{ __('ประเภท') }}</th>
                <th>{{ __('ชื่อเอกสารและขอบเขต') }}</th>
                <th style="width: 110px;">{{ __('หน่วยงาน') }}</th>
                <th style="width: 140px;">{{ __('วันที่มีผลบังคับใช้') }}</th>
                <th style="width: 110px;">{{ __('สถานะ') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($allFilteredDocs ?? [] as $index => $doc)
                <tr id="printRow_{{ $doc['id'] }}" class="print-item-row" style="cursor: pointer;" onclick="toggleRowCheckbox(event, '{{ $doc['id'] }}')">
                  <td class="text-center" onclick="event.stopPropagation()">
                    <input class="form-check-input print-item-checkbox" type="checkbox" value="{{ $doc['id'] }}" 
                           id="check_print_{{ $doc['id'] }}" checked
                           data-id="{{ $doc['id'] }}"
                           data-code="{{ $doc['code'] }}"
                           data-rev="{{ $doc['rev'] }}"
                           data-type="{{ $doc['type'] }}"
                           data-title="{{ $doc['title'] }}"
                           data-dept="{{ $doc['dept'] }}"
                           data-date="{{ $doc['thai_date'] ?? $doc['effective_date'] }}"
                           data-standard="{{ $doc['standard'] ?? '-' }}"
                           data-status="{{ $doc['status'] ?? 'ขึ้นทะเบียนแล้ว' }}"
                           onchange="updatePrintSelectedCount()">
                  </td>
                  <td>
                    <span class="badge bg-{{ $doc['badge'] ?? 'primary' }} py-1 px-2 font-monospace">
                      {{ $doc['code'] }}
                    </span>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-label-dark font-monospace">{{ $doc['rev'] }}</span>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border">{{ $doc['type'] }}</span>
                  </td>
                  <td>
                    <div class="fw-bold text-dark">{{ $doc['title'] }}</div>
                    @if (!empty($doc['standard']))
                      <small class="text-muted"><i class="ti tabler-shield-check text-success me-1"></i>{{ $doc['standard'] }}</small>
                    @endif
                  </td>
                  <td>
                    <span class="text-secondary">{{ $doc['dept'] }}</span>
                  </td>
                  <td>
                    <span class="text-nowrap small text-dark"><i class="ti tabler-calendar text-warning me-1"></i>{{ $doc['thai_date'] }}</span>
                  </td>
                  <td>
                    @php
                      $st = $doc['status'] ?? 'ขึ้นทะเบียนแล้ว';
                      $stBadge = 'bg-success';
                      if (str_contains($st, 'รอ')) $stBadge = 'bg-warning text-dark';
                      elseif (str_contains($st, 'ยกเลิก')) $stBadge = 'bg-danger';
                    @endphp
                    <span class="badge {{ $stBadge }}">{{ $st }}</span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center py-4 text-muted">
                    <i class="ti tabler-file-off fs-2 d-block mx-auto mb-2"></i>
                    {{ __('ไม่พบรายการเอกสารตามเงื่อนไขที่เลือก') }}
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

      </div>

      <!-- Modal Footer (เฉพาะปุ่มด้านล่าง ไม่มีกากบาทบนขวา) -->
      <div class="modal-footer bg-light p-3 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">
          {{ __('ยกเลิก') }}
        </button>
        <div class="d-flex align-items-center gap-2">
          <span class="text-muted small d-none d-sm-inline">
            {{ __('พร้อมพิมพ์:') }} <strong id="footerPrintCount">0</strong> {{ __('รายการ') }}
          </span>
          <button type="button" id="btnExecutePrint" class="btn btn-warning text-dark fw-bold px-4 shadow-sm" onclick="executePrintMasterList()">
            <i class="ti tabler-printer me-1"></i>{{ __('พิมพ์รายการที่เลือก (Print Report)') }}
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- ========================================================
     PRINTABLE REPORT CONTAINER (DISPLAY ONLY ON PRINT)
     ======================================================== -->
<div id="printableMasterListArea" class="d-none">
  <div style="font-family: 'Sarabun', 'Segoe UI', Tahoma, sans-serif; color: #000; padding: 10px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 12px; margin-bottom: 14px; border-bottom: 2.5px solid #000;">
      <div>
        <div style="font-size: 14pt; font-weight: bold; margin-bottom: 2px;">บริษัท กรีนเทค รับเบอร์ จำกัด (มหาชน)</div>
        <div style="font-size: 13pt; font-weight: bold; color: #0f172a; margin-bottom: 4px;">ทะเบียนควบคุมเอกสารคุณภาพแม่แบบ (DOCUMENT MASTER LIST)</div>
        <div style="font-size: 9pt; color: #475569;">ระบบบริหารงานคุณภาพ ISO 9001:2026 &amp; IATF 16949 | ฝ่ายควบคุมเอกสารและสารสนเทศ (DCC)</div>
      </div>
      <div style="text-align: right;">
        <table style="border-collapse: collapse; font-size: 8.5pt; text-align: left; border: 1px solid #334155;">
          <tr>
            <td style="padding: 3px 8px; background: #f1f5f9; font-weight: bold; border: 1px solid #334155;">รหัสแบบฟอร์ม:</td>
            <td style="padding: 3px 8px; font-family: monospace; border: 1px solid #334155;">QF-DCC-001</td>
          </tr>
          <tr>
            <td style="padding: 3px 8px; background: #f1f5f9; font-weight: bold; border: 1px solid #334155;">แก้ไขครั้งที่:</td>
            <td style="padding: 3px 8px; font-family: monospace; border: 1px solid #334155;">Rev. 04</td>
          </tr>
          <tr>
            <td style="padding: 3px 8px; background: #f1f5f9; font-weight: bold; border: 1px solid #334155;">วันที่พิมพ์:</td>
            <td style="padding: 3px 8px; border: 1px solid #334155;" id="printReportDate">-</td>
          </tr>
        </table>
      </div>
    </div>

    <!-- Filter Meta info -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; font-size: 9pt;">
      <div><strong>เงื่อนไขการพิมพ์:</strong> <span id="printReportFilterInfo">-</span></div>
      <div><strong>จำนวนเอกสารที่พิมพ์:</strong> <strong id="printReportTotalCount">0</strong> รายการ</div>
    </div>

    <!-- Table of Selected Items -->
    <table class="print-table" style="width: 100%; border-collapse: collapse; font-size: 8.5pt;">
      <thead>
        <tr style="background-color: #f1f5f9; text-align: center;">
          <th style="padding: 6px 4px; width: 35px; border: 1px solid #334155;">#</th>
          <th style="padding: 6px 8px; width: 105px; border: 1px solid #334155;">รหัสเอกสาร</th>
          <th style="padding: 6px 4px; width: 45px; border: 1px solid #334155;">Rev.</th>
          <th style="padding: 6px 8px; width: 95px; border: 1px solid #334155;">ประเภท</th>
          <th style="padding: 6px 8px; text-align: left; border: 1px solid #334155;">ชื่อเอกสาร</th>
          <th style="padding: 6px 8px; width: 85px; border: 1px solid #334155;">หน่วยงาน</th>
          <th style="padding: 6px 8px; width: 95px; border: 1px solid #334155;">วันบังคับใช้</th>
          <th style="padding: 6px 8px; width: 85px; border: 1px solid #334155;">มาตรฐาน</th>
          <th style="padding: 6px 8px; width: 85px; border: 1px solid #334155;">สถานะ</th>
        </tr>
      </thead>
      <tbody id="printableTableBody">
        <!-- Rendered dynamically -->
      </tbody>
    </table>

    <!-- ISO Audit Signatures Footer -->
    <div style="margin-top: 25px; page-break-inside: avoid;">
      <table style="width: 100%; border-collapse: collapse; text-align: center; font-size: 8pt; border: 1px solid #64748b;">
        <thead>
          <tr style="background: #f8fafc;">
            <th style="border: 1px solid #64748b; padding: 5px; width: 33.33%;">ผู้จัดทำรายงาน (Prepared By)</th>
            <th style="border: 1px solid #64748b; padding: 5px; width: 33.33%;">ผู้ตรวจสอบความถูกต้อง (Checked By)</th>
            <th style="border: 1px solid #64748b; padding: 5px; width: 33.33%;">ผู้อนุมัติทะเบียนเอกสาร (Approved By)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="border: 1px solid #64748b; height: 55px; vertical-align: bottom; padding: 6px; line-height: 1.5;">
              ลงชื่อ: ....................................................<br>
              ( เจ้าหน้าที่ DCC / Administrator )<br>
              วันที่: ...... / ...... / ............
            </td>
            <td style="border: 1px solid #64748b; height: 55px; vertical-align: bottom; padding: 6px; line-height: 1.5;">
              ลงชื่อ: ....................................................<br>
              ( หัวหน้าส่วนงานควบคุมเอกสาร QMES )<br>
              วันที่: ...... / ...... / ............
            </td>
            <td style="border: 1px solid #64748b; height: 55px; vertical-align: bottom; padding: 6px; line-height: 1.5;">
              ลงชื่อ: ....................................................<br>
              ( ตัวแทนฝ่ายบริหาร / QMR )<br>
              วันที่: ...... / ...... / ............
            </td>
          </tr>
        </tbody>
      </table>
      <div style="display: flex; justify-content: space-between; margin-top: 8px; font-size: 7.5pt; color: #64748b;">
        <span>* เอกสารฉบับนี้เป็นเอกสารควบคุมภายในระบบสารสนเทศ Intranet DCC ตามมาตรฐาน ISO 9001:2026</span>
        <span>ระบบ QMES - หน้า 1 จาก 1</span>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
  function switchView(mode) {
    const tableWrap = document.getElementById('tableViewWrapper');
    const gridWrap = document.getElementById('gridViewWrapper');
    const btnTable = document.getElementById('btnViewTable');
    const btnGrid = document.getElementById('btnViewGrid');
    const viewInput = document.getElementById('viewInput');

    if (mode === 'grid') {
      tableWrap.classList.add('d-none');
      gridWrap.classList.remove('d-none');
      btnGrid.classList.add('active');
      btnTable.classList.remove('active');
      if (viewInput) viewInput.value = 'grid';
    } else {
      tableWrap.classList.remove('d-none');
      gridWrap.classList.add('d-none');
      btnTable.classList.add('active');
      btnGrid.classList.remove('active');
      if (viewInput) viewInput.value = 'table';
    }
  }

  function showDocModal(doc) {
    if (!doc) return;

    document.getElementById('modalCode').innerText = doc.code || '-';
    document.getElementById('modalRev').innerText = 'Rev. ' + (doc.rev || '00');
    document.getElementById('modalType').innerText = doc.type || '-';
    const darEl = document.getElementById('modalDarNo');
    if (darEl) {
      if (doc.dar_no) {
        darEl.style.display = 'inline-block';
        darEl.innerHTML = '<i class="ti tabler-file-certificate me-1 text-warning"></i>DAR: ' + doc.dar_no;
      } else {
        darEl.style.display = 'none';
      }
    }
    document.getElementById('modalTitle').innerText = doc.title || '-';
    document.getElementById('modalDate').innerText = (doc.thai_date || '') + ' (' + (doc.effective_date || '') + ')';
    document.getElementById('modalDesc').innerText = doc.description || '-';
    document.getElementById('modalDept').innerText = doc.dept || '-';
    document.getElementById('modalAuthor').innerText = doc.author || '-';
    document.getElementById('modalApprover').innerText = doc.approver || 'QMR / ฝ่ายบริหาร';
    document.getElementById('modalStandard').innerText = doc.standard || 'ISO 9001:2026';
    document.getElementById('modalFileName').innerText = doc.file_name || (doc.code + '.pdf');
    document.getElementById('modalFileSize').innerText = (doc.file_size || '2.5 MB') + ' • ' + (doc.pages || '8') + ' หน้า';

    // Obsolete / Superseded Alert & Status handling
    const isObsolete = (doc.is_current_version === 0 || doc.is_current_version === '0') || (doc.status && doc.status.includes('ยกเลิก'));
    const obsAlert = document.getElementById('modalObsoleteAlert');
    const obsReason = document.getElementById('modalObsoleteReason');
    const statusEl = document.getElementById('modalStatus');

    if (obsAlert) {
      if (isObsolete) {
        obsAlert.classList.remove('d-none');
        let reasonText = doc.cancellation_reason || 'เอกสารฉบับนี้ถูกยกเลิกการใช้งานแล้วตามระบบควบคุมเอกสาร';
        if (doc.superseded_by_rev) {
          reasonText = 'ถูกแทนที่โดยเอกสารฉบับแก้ไขใหม่ Rev.' + doc.superseded_by_rev + (doc.superseded_by_dar ? ' (ตามคำขอ DAR: ' + doc.superseded_by_dar + ')' : '');
          if (doc.obsolete_date) reasonText += ' • มีผลยกเลิกเมื่อ: ' + doc.obsolete_date;
        }
        if (obsReason) obsReason.innerText = reasonText;
      } else {
        obsAlert.classList.add('d-none');
      }
    }

    if (statusEl) {
      if (isObsolete) {
        statusEl.className = 'badge bg-danger bg-opacity-90 px-2_5 py-1_5';
        statusEl.innerHTML = '<i class="ti tabler-archive me-1"></i>' + (doc.status || 'ยกเลิกแล้ว');
      } else if (doc.status && doc.status.includes('รอ')) {
        statusEl.className = 'badge bg-warning text-dark bg-opacity-90 px-2_5 py-1_5';
        statusEl.innerHTML = '<i class="ti tabler-clock me-1"></i>' + doc.status;
      } else {
        statusEl.className = 'badge bg-success bg-opacity-90 px-2_5 py-1_5';
        statusEl.innerHTML = '<i class="ti tabler-circle-check me-1"></i>' + (doc.status || 'ขึ้นทะเบียนแล้ว');
      }
    }

    const folderType = document.getElementById('modalFolderType');
    if (folderType) folderType.innerText = doc.type_code || doc.type || 'DOC';
    const folderDept = document.getElementById('modalFolderDept');
    if (folderDept) folderDept.innerText = (doc.dept_code ? doc.dept_code.toUpperCase() : doc.dept) || 'ALL';

    const detailLink = document.getElementById('modalDetailLink');
    if (detailLink) {
      detailLink.href = "{{ url('/dar-detail') }}/" + encodeURIComponent(doc.code || doc.id);
    }

    const modalEl = document.getElementById('docDetailModal');
    if (modalEl) {
      const modal = new bootstrap.Modal(modalEl);
      modal.show();
    }
  }

  /* ========================================================
     PRINT MASTER LIST FUNCTIONS
     ======================================================== */
  let printModalInstance = null;

  function openPrintModal() {
    const searchInput = document.getElementById('modalPrintSearchInput');
    if (searchInput) {
      searchInput.value = '';
      filterModalPrintTable('');
    }
    updatePrintSelectedCount();
    const modalEl = document.getElementById('printMasterListModal');
    if (modalEl) {
      if (!printModalInstance) {
        printModalInstance = new bootstrap.Modal(modalEl);
      }
      printModalInstance.show();
      setTimeout(() => {
        if (searchInput) searchInput.focus();
      }, 400);
    }
  }

  function filterModalPrintTable(query) {
    const q = (query || '').toLowerCase().trim();
    const rows = document.querySelectorAll('.print-item-row');
    const clearBtn = document.getElementById('btnClearModalPrintSearch');
    if (clearBtn) {
      if (q.length > 0) {
        clearBtn.classList.remove('d-none');
      } else {
        clearBtn.classList.add('d-none');
      }
    }

    let visibleCount = 0;
    rows.forEach(row => {
      const cb = row.querySelector('.print-item-checkbox');
      const textToSearch = [
        cb ? cb.dataset.code : '',
        cb ? cb.dataset.rev : '',
        cb ? cb.dataset.type : '',
        cb ? cb.dataset.title : '',
        cb ? cb.dataset.dept : '',
        cb ? cb.dataset.standard : '',
        cb ? cb.dataset.status : '',
        row.textContent
      ].join(' ').toLowerCase();

      if (!q || textToSearch.includes(q)) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    const visibleCountEl = document.getElementById('printVisibleRowsCount');
    if (visibleCountEl) visibleCountEl.innerText = visibleCount;

    // Handle "no search results" row
    let noMatchRow = document.getElementById('printModalNoMatchRow');
    if (visibleCount === 0 && rows.length > 0) {
      if (!noMatchRow) {
        const tbody = document.querySelector('#printSelectionTable tbody');
        if (tbody) {
          noMatchRow = document.createElement('tr');
          noMatchRow.id = 'printModalNoMatchRow';
          noMatchRow.innerHTML = `
            <td colspan="8" class="text-center py-5 text-muted">
              <i class="ti tabler-search-off fs-1 d-block mx-auto mb-2 text-warning opacity-75"></i>
              <h6 class="fw-bold mb-1">ไม่พบรายการเอกสารที่ตรงกับคำค้นหา "${query}"</h6>
              <small class="text-muted">ลองตรวจสอบการสะกดหรือค้นหาด้วยคำสำคัญอื่น หรือกดปุ่มกากบาทเพื่อล้างคำค้นหา</small>
            </td>
          `;
          tbody.appendChild(noMatchRow);
        }
      } else {
        noMatchRow.style.display = '';
        const h6 = noMatchRow.querySelector('h6');
        if (h6) h6.innerText = `ไม่พบรายการเอกสารที่ตรงกับคำค้นหา "${query}"`;
      }
    } else if (noMatchRow) {
      noMatchRow.style.display = 'none';
    }

    updatePrintSelectedCount();
  }

  function clearModalPrintSearch() {
    const searchInput = document.getElementById('modalPrintSearchInput');
    if (searchInput) {
      searchInput.value = '';
      filterModalPrintTable('');
      searchInput.focus();
    }
  }

  function toggleSelectAllPrint(checked) {
    const rows = document.querySelectorAll('.print-item-row');
    rows.forEach(row => {
      if (row.style.display !== 'none') {
        const cb = row.querySelector('.print-item-checkbox');
        if (cb) cb.checked = checked;
      }
    });
    const mainCb = document.getElementById('selectAllPrintCheckbox');
    if (mainCb) mainCb.checked = checked;
    updatePrintSelectedCount();
  }

  function toggleRowCheckbox(event, id) {
    if (event.target.tagName.toLowerCase() === 'input') return;
    const cb = document.getElementById('check_print_' + id);
    if (cb) {
      cb.checked = !cb.checked;
      updatePrintSelectedCount();
    }
  }

  function updatePrintSelectedCount() {
    const allVisibleCheckboxes = Array.from(document.querySelectorAll('.print-item-row'))
      .filter(r => r.style.display !== 'none')
      .map(r => r.querySelector('.print-item-checkbox'))
      .filter(cb => cb !== null);

    const checkedBoxes = document.querySelectorAll('.print-item-checkbox:checked');
    const count = checkedBoxes.length;

    const visibleCheckedBoxes = allVisibleCheckboxes.filter(cb => cb.checked);
    const visibleCount = allVisibleCheckboxes.length;

    const badge = document.getElementById('printSelectedCountBadge');
    if (badge) badge.innerText = count;

    const footerCount = document.getElementById('footerPrintCount');
    if (footerCount) footerCount.innerText = count;

    const mainCb = document.getElementById('selectAllPrintCheckbox');
    if (mainCb) {
      mainCb.checked = (visibleCheckedBoxes.length === visibleCount && visibleCount > 0);
      mainCb.indeterminate = (visibleCheckedBoxes.length > 0 && visibleCheckedBoxes.length < visibleCount);
    }

    const printBtn = document.getElementById('btnExecutePrint');
    if (printBtn) {
      printBtn.disabled = (count === 0);
    }
  }

  function executePrintMasterList() {
    const checkedBoxes = document.querySelectorAll('.print-item-checkbox:checked');
    if (checkedBoxes.length === 0) {
      alert('กรุณาเลือกรายการเอกสารอย่างน้อย 1 รายการเพื่อพิมพ์');
      return;
    }

    // Populate printable table
    const tbody = document.getElementById('printableTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';
    let rowNum = 1;

    checkedBoxes.forEach(cb => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td style="text-align: center; padding: 5px 4px; border: 1px solid #334155;">${rowNum++}</td>
        <td style="font-family: monospace; font-weight: bold; padding: 5px 8px; border: 1px solid #334155;">${cb.dataset.code || '-'}</td>
        <td style="text-align: center; font-family: monospace; padding: 5px 4px; border: 1px solid #334155;">${cb.dataset.rev || '00'}</td>
        <td style="padding: 5px 8px; border: 1px solid #334155;">${cb.dataset.type || '-'}</td>
        <td style="font-weight: 500; padding: 5px 8px; border: 1px solid #334155;">${cb.dataset.title || '-'}</td>
        <td style="padding: 5px 8px; border: 1px solid #334155;">${cb.dataset.dept || '-'}</td>
        <td style="text-align: center; white-space: nowrap; padding: 5px 8px; border: 1px solid #334155;">${cb.dataset.date || '-'}</td>
        <td style="padding: 5px 8px; font-size: 8pt; border: 1px solid #334155;">${cb.dataset.standard || '-'}</td>
        <td style="text-align: center; padding: 5px 8px; border: 1px solid #334155;">${cb.dataset.status || 'ขึ้นทะเบียนแล้ว'}</td>
      `;
      tbody.appendChild(tr);
    });

    // Update Date & Meta info
    const now = new Date();
    const thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    const thaiYear = now.getFullYear() + 543;
    const timeStr = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0') + ' น.';
    const dateFormatted = `${now.getDate()} ${thaiMonths[now.getMonth()]} ${thaiYear} (${timeStr})`;

    const reportDateEl = document.getElementById('printReportDate');
    if (reportDateEl) reportDateEl.innerText = dateFormatted;

    const reportTotalEl = document.getElementById('printReportTotalCount');
    if (reportTotalEl) reportTotalEl.innerText = checkedBoxes.length;

    const reportFilterEl = document.getElementById('printReportFilterInfo');
    if (reportFilterEl) {
      reportFilterEl.innerText = "{{ $currentType !== 'all' ? $currentType : 'ทุกประเภท' }} | แผนก: {{ $currentDept !== 'all' ? $departments[$currentDept] ?? $currentDept : 'ทุกหน่วยงาน' }} | สถานะ: {{ ($currentStatus ?? 'all') !== 'all' ? $currentStatus : 'ทุกสถานะ' }}";
    }

    const printArea = document.getElementById('printableMasterListArea');
    if (printArea) {
      printArea.classList.remove('d-none');
    }

    // Trigger Print
    setTimeout(() => {
      window.print();
    }, 250);
  }

  // Cleanup after printing
  window.addEventListener('afterprint', () => {
    const printArea = document.getElementById('printableMasterListArea');
    if (printArea) {
      printArea.classList.add('d-none');
    }
  });
</script>
@endsection
