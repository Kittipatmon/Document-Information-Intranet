@php
  use Illuminate\Support\Facades\Auth;
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', __('ขอดำเนินการด้านเอกสาร (DAR Request) - QMES'))

@section('page-style')
<style>
  body {
    background-color: #f8f9fa;
    color: #2f3349;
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
    padding: 2.75rem 0 2.25rem;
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

  .dar-page-wrapper {
    max-width: 1540px;
    margin: 0 auto;
    padding: 2rem 1rem 3.5rem;
  }

  /* Cards Base */
  .dar-card {
    border: 1px solid #e7e7eb;
    border-radius: 12px;
    background: #ffffff;
    box-shadow: 0 2px 8px rgba(47, 43, 61, 0.04);
  }

  .dar-card .card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #f1f2f6;
  }

  /* Section Header Badges */
  .step-section-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 7px;
    background: rgba(115, 103, 240, 0.12);
    color: #7367f0;
    font-weight: 700;
    font-size: 0.85rem;
    margin-right: 0.6rem;
  }

  /* --- Option Selectable Cards (Request Types) --- */
  .dar-type-card {
    display: block;
    border: 2px solid #e7e7eb;
    border-radius: 12px;
    padding: 1.15rem 1.15rem 1rem;
    cursor: pointer;
    background: #ffffff;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    user-select: none;
    height: 100%;
  }

  .dar-type-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(47, 43, 61, 0.08);
  }

  .dar-type-card .icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    transition: all 0.2s ease;
  }

  .dar-type-card .check-circle {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 2px solid #dbdade;
    display: flex;
    align-items: center;
    justify-content: center;
    color: transparent;
    font-size: 0.75rem;
    font-weight: bold;
    transition: all 0.2s ease;
  }

  /* Checked: New Document (Primary / Indigo) */
  #typeNew:checked + .dar-type-card {
    border-color: #7367f0 !important;
    background: linear-gradient(180deg, rgba(115, 103, 240, 0.03) 0%, #ffffff 100%);
    box-shadow: 0 4px 18px rgba(115, 103, 240, 0.14);
  }

  #typeNew:checked + .dar-type-card .check-circle {
    background-color: #7367f0;
    border-color: #7367f0;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(115, 103, 240, 0.4);
  }

  /* Checked: Revise Document (Warning / Orange) */
  #typeRevise:checked + .dar-type-card {
    border-color: #ff9f43 !important;
    background: linear-gradient(180deg, rgba(255, 159, 67, 0.04) 0%, #ffffff 100%);
    box-shadow: 0 4px 18px rgba(255, 159, 67, 0.14);
  }

  #typeRevise:checked + .dar-type-card .check-circle {
    background-color: #ff9f43;
    border-color: #ff9f43;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(255, 159, 67, 0.4);
  }

  /* Checked: Cancel Document (Danger / Red) */
  #typeCancel:checked + .dar-type-card {
    border-color: #ea5455 !important;
    background: linear-gradient(180deg, rgba(234, 84, 85, 0.04) 0%, #ffffff 100%);
    box-shadow: 0 4px 18px rgba(234, 84, 85, 0.14);
  }

  #typeCancel:checked + .dar-type-card .check-circle {
    background-color: #ea5455;
    border-color: #ea5455;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(234, 84, 85, 0.4);
  }

  /* --- Modern Upload Area --- */
  .dar-dropzone {
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    background: linear-gradient(180deg, #fafbfd 0%, #f1f5f9 100%);
    padding: 2.2rem 1.5rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.25s ease-in-out;
    position: relative;
  }

  .dar-dropzone:hover, .dar-dropzone.dragover {
    border-color: #6366f1;
    background: linear-gradient(180deg, #f5f7ff 0%, #eef2ff 100%);
    box-shadow: 0 8px 24px -4px rgba(99, 102, 241, 0.12);
  }

  .dar-dropzone.has-files {
    padding: 1.15rem 1.15rem 0.85rem;
    background: #f8fafc;
    cursor: default;
  }

  .dar-dropzone .upload-icon-bubble {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    background: #ffffff;
    color: #4f46e5;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.9rem;
    font-size: 1.85rem;
    box-shadow: 0 4px 14px rgba(79, 70, 229, 0.12);
    border: 1px solid #e0e7ff;
    transition: all 0.25s ease;
  }

  .dar-dropzone:hover .upload-icon-bubble, .dar-dropzone.dragover .upload-icon-bubble {
    transform: translateY(-2px) scale(1.06);
    background: #4f46e5;
    color: #ffffff;
    box-shadow: 0 6px 18px rgba(79, 70, 229, 0.3);
  }

  /* File item card */
  .dar-file-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.85rem 1rem;
    transition: all 0.2s ease;
  }
  .dar-file-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    transform: translateY(-1px);
  }
  .dar-file-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  /* Form Labels & Controls */
  .form-label {
    font-size: 0.85rem;
    color: #5d596c;
    margin-bottom: 0.35rem;
  }

  .input-group-text {
    background-color: #f8f9fa;
    border-color: #dbdade;
    color: #6f6b7d;
  }

  .form-control, .form-select {
    border-color: #dbdade;
    font-size: 0.9rem;
  }

  .form-control:focus, .form-select:focus {
    border-color: #7367f0;
    box-shadow: 0 0 0 0.2rem rgba(115, 103, 240, 0.15);
  }

  /* Workflow Timeline Styles */
  .workflow-timeline {
    position: relative;
    padding-left: 1.5rem;
    list-style: none;
    margin: 0;
  }

  .workflow-timeline::before {
    content: "";
    position: absolute;
    top: 6px;
    bottom: 6px;
    left: 7px;
    width: 2px;
    background-color: #e7e7eb;
  }

  .workflow-item {
    position: relative;
    padding-bottom: 1.25rem;
  }

  .workflow-item:last-child {
    padding-bottom: 0;
  }

  .workflow-point {
    position: absolute;
    left: -1.5rem;
    top: 4px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background-color: #ffffff;
    border: 3px solid #b9b9c3;
    z-index: 2;
  }

  .workflow-item.active .workflow-point {
    border-color: #ff9f43;
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(255, 159, 67, 0.2);
  }

  .workflow-content h6 {
    font-size: 0.88rem;
    margin-bottom: 0.2rem;
  }

  .workflow-content small {
    font-size: 0.78rem;
    color: #a5a3ae;
    display: block;
    line-height: 1.35;
  }

  .btn-submit-dar {
    background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
    border: none;
    color: #ffffff !important;
    font-weight: 600;
    padding: 0.6rem 1.5rem;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);
    transition: all 0.2s ease;
  }

  .btn-submit-dar:hover {
    background: linear-gradient(135deg, #d97706 0%, #c2410c 100%);
    box-shadow: 0 6px 16px rgba(234, 88, 12, 0.35);
    transform: translateY(-1px);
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

    .dar-page-wrapper {
      padding: 1rem 0.5rem 3rem !important;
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

    .dar-card .card-body {
      padding: 1rem 0.85rem !important;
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

<!-- 1. Hero Header Banner (เหมือนหน้ารวมคลังเอกสาร) -->
<header class="reg-hero-header">
  <div class="container-xxl position-relative px-3 px-lg-4">
    
    <!-- Breadcrumb & Top Links -->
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
            {{ __('ขอดำเนินการขึ้นทะเบียน (DAR Request)') }}
          </li>
        </ol>
      </nav>
      
      <div class="hero-top-actions">
        <a href="{{ route('front-dar-tracking') }}" class="btn btn-sm btn-warning text-dark fw-bold shadow-sm d-inline-flex align-items-center btn-main-action">
          <i class="ti tabler-timeline me-1"></i>{{ __('ติดตามสถานะ') }}
        </a>
        <a href="{{ route('front-registered-documents') }}" class="btn btn-sm bg-white text-dark fw-semibold shadow-sm d-inline-flex align-items-center btn-sub-action">
          <i class="ti tabler-list me-1 text-primary"></i>{{ __('คลังเอกสาร Master List') }}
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
            <i class="ti tabler-file-plus me-1"></i>{{ __('ขึ้นทะเบียนเอกสาร') }}
          </span>
          <span class="text-white-50 d-none d-sm-inline">|</span>
          <span class="badge bg-dark text-light border border-secondary px-2 py-1">ISO 9001:2026 &amp; ISO 27001</span>
          <span class="badge bg-success px-2 py-1">
            <i class="ti tabler-bolt me-1"></i>{{ __('รันเลขคำขออัตโนมัติ') }}
          </span>
        </div>
        <h2 class="fw-bold text-white mb-2 hero-title-main" style="letter-spacing: -0.5px;">
          {{ __('ขอดำเนินการขึ้นทะเบียนเอกสาร') }}
          <span class="text-warning fw-normal hero-title-sub"> (DAR Registration)</span>
        </h2>
        <p class="text-white-50 mb-0 fs-6 lh-base hero-desc" style="max-width: 820px;">
          {{ __('แบบฟอร์มขอดำเนินการด้านเอกสารสารสนเทศ คำขอขึ้นทะเบียนใหม่ ขอแก้ไขปรับปรุง หรือขอยกเลิกเอกสารในระบบบริหารคุณภาพ QMES พร้อมส่งเข้าสู่กระบวนการพิจารณาอนุมัติตามสายงาน') }}
        </p>
      </div>

      <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
        <div class="hero-counter-box d-inline-flex flex-column align-items-lg-end p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);">
          <div>
            <span class="text-white-50 small mb-1 d-block">{{ __('รหัสคำขอถัดไป (DAR Number)') }}</span>
            <span class="text-success small fw-medium">
              <i class="ti tabler-clock-record me-1"></i>{{ __('ร่างคำขอ (Draft)') }}
            </span>
          </div>
          <div class="display-6 fw-bold text-warning mb-0 font-monospace">{{ $nextDarNo ?? '26/0001' }}</div>
        </div>
      </div>
    </div>

  </div>
</header>

<div class="dar-page-wrapper">

  <form id="frontDarForm" action="{{ route('front-dar-registration-store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">

      <!-- LEFT COLUMN (Form Sections) -->
      <div class="col-lg-8">

        <!-- 1. ประเภทคำขอ (Request Type) -->
        <div class="card dar-card mb-4" id="section-step-1">
          <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
              <span class="step-section-badge">1</span>
              ประเภทคำขอ (Request Type)
            </h5>
            <span class="text-danger small fw-semibold">* จำเป็นต้องเลือก</span>
          </div>
          <div class="card-body pt-3">
            <div class="row g-3">
              
              <!-- Option 1: New Document -->
              <div class="col-md-4">
                <input class="d-none" type="radio" name="requestType" id="typeNew" value="new" checked>
                <label class="dar-type-card" for="typeNew">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;">
                      <i class="ti tabler-file-plus"></i>
                    </div>
                    <div class="check-circle">
                      <i class="ti tabler-check"></i>
                    </div>
                  </div>
                  <h6 class="fw-bold text-dark mb-1">New Document</h6>
                  <span class="badge mb-2" style="background-color: rgba(255, 159, 67, 0.15); color: #d97706; font-weight: 600; font-size: 0.72rem;">ขึ้นทะเบียนใหม่</span>
                  <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">สำหรับเอกสารฉบับใหม่ที่ยังไม่เคยมีรหัสในระบบ QMES</p>
                </label>
              </div>

              <!-- Option 2: Revise Document -->
              <div class="col-md-4">
                <input class="d-none" type="radio" name="requestType" id="typeRevise" value="revise">
                <label class="dar-type-card" for="typeRevise">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;">
                      <i class="ti tabler-file-pencil"></i>
                    </div>
                    <div class="check-circle">
                      <i class="ti tabler-check"></i>
                    </div>
                  </div>
                  <h6 class="fw-bold text-dark mb-1">Revise Document</h6>
                  <span class="badge mb-2" style="background-color: rgba(255, 159, 67, 0.15); color: #d97706; font-weight: 600; font-size: 0.72rem;">แก้ไข / ปรับปรุง</span>
                  <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">มีเอกสารเดิมในระบบ ต้องการปรับแก้เนื้อหาหรือออก Rev. ใหม่</p>
                </label>
              </div>

              <!-- Option 3: Cancel Document -->
              <div class="col-md-4">
                <input class="d-none" type="radio" name="requestType" id="typeCancel" value="cancel">
                <label class="dar-type-card" for="typeCancel">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box" style="background: rgba(234, 84, 85, 0.12); color: #ea5455;">
                      <i class="ti tabler-file-x"></i>
                    </div>
                    <div class="check-circle">
                      <i class="ti tabler-check"></i>
                    </div>
                  </div>
                  <h6 class="fw-bold text-dark mb-1">Cancel Document</h6>
                  <span class="badge mb-2" style="background-color: rgba(234, 84, 85, 0.15); color: #ea5455; font-weight: 600; font-size: 0.72rem;">ขอยกเลิกใช้งาน</span>
                  <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">ขอยกเลิกเอกสารเดิมที่ล้าสมัย หรือยุติกระบวนการใช้งานแล้ว</p>
                </label>
              </div>

            </div>

            <!-- Dynamic Field: Select Existing Document (Shows when Revise or Cancel is selected) -->
            <div id="existingDocSection" class="mt-3 p-3 rounded-3 bg-light border border-dashed" style="display: none;">
              <div class="d-flex align-items-center mb-2">
                <i class="ti tabler-file-search text-warning me-2 fs-5"></i>
                <label class="form-label fw-bold mb-0 text-dark">
                  เลือกเอกสารเดิมที่ต้องการดำเนินการ <span class="text-danger">*</span>
                </label>
              </div>
              <div class="row g-3">
                <div class="col-md-8">
                  <select class="form-select select2" id="existingDocSelect" name="existing_doc">
                    <option value="">-- ค้นหารหัสเอกสารหรือชื่อเอกสารเดิมที่มีผลบังคับใช้ --</option>
                    @if(!empty($registeredDocs))
                      @foreach($registeredDocs as $rd)
                        <option value="{{ $rd['code'] }}" data-rev="{{ $rd['rev'] }}" data-name="{{ $rd['title'] }}">
                          {{ $rd['code'] }} : {{ $rd['title'] }} ({{ $rd['rev'] }} - {{ $rd['status'] }})
                        </option>
                      @endforeach
                    @else
                      <option value="DC-PR-001" data-rev="Rev. 02" data-name="ขั้นตอนการควบคุมเอกสารสารสนเทศ">DC-PR-001 : ขั้นตอนการควบคุมเอกสารสารสนเทศ (Rev.02 - มีผลบังคับใช้)</option>
                      <option value="QA-WI-015" data-rev="Rev. 01" data-name="วิธีปฏิบัติงานการตรวจสอบคุณภาพสินค้า">QA-WI-015 : วิธีปฏิบัติงานการตรวจสอบคุณภาพสินค้า (Rev.01 - มีผลบังคับใช้)</option>
                      <option value="PR-POL-003" data-rev="Rev. 00" data-name="นโยบายการจัดซื้อจัดจ้าง">PR-POL-003 : นโยบายการจัดซื้อจัดจ้าง (Rev.00 - มีผลบังคับใช้)</option>
                      <option value="IT-SOP-002" data-rev="Rev. 03" data-name="มาตรการความปลอดภัยสารสนเทศ ISO 27001">IT-SOP-002 : มาตรการความปลอดภัยสารสนเทศ ISO 27001 (Rev.03 - มีผลบังคับใช้)</option>
                    @endif
                  </select>
                </div>
                <div class="col-md-4">
                  <div class="input-group">
                    <span class="input-group-text bg-white text-muted">Rev. ปัจจุบัน</span>
                    <input type="text" class="form-control bg-white" id="currentRevDisplay" name="rev_no" value="-" readonly>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- 2. ข้อมูลเอกสาร (Document Information) -->
        <div class="card dar-card mb-4" id="section-step-2">
          <div class="card-header py-3">
            <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
              <span class="step-section-badge">2</span>
              ข้อมูลเอกสาร (Document Information)
            </h5>
          </div>
          <div class="card-body pt-3">
            <div class="row g-3">

              <!-- Document Name -->
              <div class="col-12">
                <label class="form-label fw-semibold">ชื่อเอกสาร (Document Name) <span class="text-danger">*</span></label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-file-description"></i></span>
                  <input type="text" id="docNameInput" name="doc_name" class="form-control"
                    placeholder="กรอกชื่อเอกสาร เช่น Procedure การควบคุมเอกสารสารสนเทศ" required>
                </div>
              </div>

              <!-- Document Type & Owner -->
              <div class="col-md-6">
                <label class="form-label fw-semibold">ประเภทเอกสาร (Type) <span class="text-danger">*</span></label>
                <select class="form-select" id="docTypeSelect" name="doc_type" required>
                  <option value="">-- เลือกประเภทเอกสาร --</option>
                  <option value="DC">Document Control (DC)</option>
                  <option value="PR">Procedure (PR)</option>
                  <option value="WI">Work Instruction (WI)</option>
                  <option value="FM">Form (FM)</option>
                  <option value="PO">Policy (PO)</option>
                  <option value="QM">Quality Manual (QM)</option>
                  <option value="SD">Standard Drawing (SD)</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">เจ้าของเอกสาร (Document Owner) <span class="text-danger">*</span></label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-user"></i></span>
                  <input type="text" class="form-control bg-light" name="owner" value="{{ auth()->check() ? auth()->user()->name : 'กิตติพัฒน์ มานุช' }}" readonly>
                </div>
              </div>

              <!-- Department & Plant -->
              <div class="col-md-6">
                <label class="form-label fw-semibold">
                  <i class="ti tabler-building text-primary me-1"></i>แผนก / หน่วยงาน (Department) <span class="text-danger">*</span>
                </label>
                <select class="form-select select2" name="department" id="departmentSelect" required>
                  <option value="">-- เลือกรหัสและชื่อหน่วยงาน (Database: appkml_qms) --</option>
                  @if(isset($qmsDepartments) && $qmsDepartments->isNotEmpty())
                    @php
                      $mainDepts = $qmsDepartments->where('is_main', true);
                      $subDepts = $qmsDepartments->where('is_main', false);
                    @endphp
                    <optgroup label="🏢 หน่วยงานหลัก (Main Departments - 27 แผนกมาตรฐาน)">
                      @foreach($mainDepts as $d)
                        <option value="{{ $d->code }}">
                          [{{ $d->code }}] {{ $d->name }} @if(!empty($d->name_th))({{ $d->name_th }})@endif
                        </option>
                      @endforeach
                    </optgroup>
                    @if($subDepts->isNotEmpty())
                      <optgroup label="📂 ส่วนงานย่อย / ฝ่ายสนับสนุน (Sub-sections)">
                        @foreach($subDepts as $d)
                          <option value="{{ $d->code }}">
                            [{{ $d->code }}] {{ $d->name }} @if(!empty($d->name_th))({{ $d->name_th }})@endif
                          </option>
                        @endforeach
                      </optgroup>
                    @endif
                  @elseif(isset($departments))
                    @foreach($departments as $code => $label)
                      <option value="{{ $code }}">{{ $label }}</option>
                    @endforeach
                  @endif
                </select>
                <small class="text-muted" style="font-size: 0.75rem;">อ้างอิงตารางแสดงชื่อแผนกและรหัสย่อ (appkml_qms)</small>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">โรงงาน / ไซต์ (Plant) <span class="text-danger">*</span></label>
                <select class="form-select" name="plant" required>
                  <option value="">-- เลือกโรงงาน / สาขา --</option>
                  <option selected value="สำนักงานใหญ่">สำนักงานใหญ่</option>
                  <option value="สาขาบางเลน">สาขาบางเลน</option>
                  <option value="สาขาบางใหญ่">สาขาบางใหญ่</option>
                  <option value="ทุกสาขา (สำนักงานใหญ่ / บางเลน / บางใหญ่)">ทุกสาขา (สำนักงานใหญ่ / บางเลน / บางใหญ่)</option>
                </select>
              </div>

              <!-- Target Effective Date & Related QMS Code -->
              <div class="col-md-6">
                <label class="form-label fw-semibold">วันที่ต้องการให้มีผล (Target Effective Date)</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-calendar"></i></span>
                  <input type="date" class="form-control" name="target_effective_date" value="{{ date('Y-m-d', strtotime('+7 days')) }}">
                </div>
              </div>

              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
                  <label class="form-label fw-semibold mb-0">เอกสารที่เกี่ยวข้อง (Related QMES Code)</label>
                  <div class="d-flex align-items-center gap-1">
                    <button type="button" id="btnAutoSortCodes" class="btn btn-xs btn-outline-secondary py-0 px-2 rounded-pill shadow-none" title="คลิกเพื่อจัดเรียงรหัส A-Z อัตโนมัติ (กรณีระบุหลายรหัส)" style="font-size: 0.72rem; line-height: 1.6;">
                      <i class="ti tabler-arrows-sort me-1"></i>เรียงรหัส A-Z
                    </button>
                    <button type="button" id="btnAutoGenerateCode" class="btn btn-xs btn-outline-primary py-0 px-2 rounded-pill shadow-none opacity-50" title="ดึงรหัสและรันลำดับถัดไปอัตโนมัติตามแผนกและประเภทเอกสาร" style="font-size: 0.72rem; line-height: 1.6;" disabled>
                      <i class="ti tabler-sparkles me-1"></i>รันเลขอัตโนมัติ
                    </button>
                    <span id="codeCheckStatusBadge" class="badge bg-label-secondary small d-none" style="font-size: 0.72rem;">ตรวจสอบเรียลไทม์</span>
                  </div>
                </div>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-link"></i></span>
                  <input type="text" id="relatedQmsCodeInput" class="form-control" name="related_qms_code" placeholder="กรุณาเลือกประเภทเอกสาร และแผนกด้านบนให้ครบก่อน เพื่อออกรหัส" autocomplete="off" disabled>
                  <span class="input-group-text d-none" id="codeCheckSpinner">
                    <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                  </span>
                </div>
                <div id="qmsCodeFeedback" class="mt-1" style="min-height: 20px;">
                  <div class="text-muted small mt-1 d-flex align-items-center gap-1" style="font-size: 0.8rem;">
                    <i class="ti tabler-info-circle text-warning fs-6"></i>
                    <span>กรุณาเลือก <strong>ประเภทเอกสาร</strong> และ <strong>แผนก/หน่วยงาน</strong> ด้านบนให้ครบถ้วน เพื่อให้ระบบออกรหัสเอกสาร</span>
                  </div>
                </div>
              </div>

              <!-- Reason for Request -->
              <div class="col-12">
                <label class="form-label fw-semibold">เหตุผลและความจำเป็น (Reason for Request) <span class="text-danger">*</span></label>
                <textarea class="form-control" name="reason_for_request" rows="3"
                  placeholder="ระบุเหตุผลในการขอขึ้นทะเบียน/แก้ไข/ยกเลิก เช่น ปรับปรุงให้สอดคล้องกับมาตรฐาน ISO 9001:2026 ข้อกำหนด 7.5"
                  required></textarea>
              </div>

              <!-- Change Description -->
              <div class="col-12">
                <label class="form-label fw-semibold">รายละเอียดการเปลี่ยนแปลง (Change Description)</label>
                <textarea class="form-control" name="change_description" rows="2"
                  placeholder="ระบุจุดแก้ไขหรือเนื้อหาที่เพิ่ม/ตัดทอนโดยสังเขป (ถ้ามี)"></textarea>
              </div>

            </div>
          </div>
        </div>

        <!-- 3. Upload ไฟล์เอกสาร (File Attachments) -->
        <div class="card dar-card mb-4" id="section-step-3">
          <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
              <span class="step-section-badge">3</span>
              Upload ไฟล์เอกสาร (File Attachments)
            </h5>
            <span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-weight: 600; font-size: 0.75rem;">รองรับ PDF, DOCX, XLSX, รูปภาพ</span>
          </div>
          <div class="card-body pt-3">
            <!-- Hidden File Input -->
            <input type="file" id="darFileInput" name="attachments[]" class="d-none" multiple
              accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg">

            <!-- Unified Dropzone Frame (รวมพื้นที่อัปโหลดและแสดงไฟล์ไว้ในกรอบเดียวกัน) -->
            <div class="dar-dropzone text-center" id="darDropzone">
              <!-- สถานะ 1: ยังไม่มีไฟล์แนบ (Prompt) -->
              <div id="dropzoneEmptyPrompt" role="button" onclick="document.getElementById('darFileInput').click()">
                <div class="upload-icon-bubble">
                  <i class="ti tabler-cloud-upload"></i>
                </div>
                <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;">
                  ลากและวางไฟล์เอกสารที่นี่ หรือ 
                  <span class="btn btn-sm btn-outline-primary py-0.5 px-2.5 rounded-pill ms-1 shadow-none" style="font-size: 0.78rem; font-weight: 500;">
                    <i class="ti tabler-folder-open me-1"></i>คลิกเลือกไฟล์
                  </span>
                </h6>
                <div class="d-flex align-items-center justify-content-center gap-1 flex-wrap mt-2">
                  <span class="badge bg-white text-secondary border px-2 py-0.5" style="font-size: 0.7rem; font-weight: 500;">PDF</span>
                  <span class="badge bg-white text-secondary border px-2 py-0.5" style="font-size: 0.7rem; font-weight: 500;">DOCX</span>
                  <span class="badge bg-white text-secondary border px-2 py-0.5" style="font-size: 0.7rem; font-weight: 500;">XLSX</span>
                  <span class="badge bg-white text-secondary border px-2 py-0.5" style="font-size: 0.7rem; font-weight: 500;">JPG / PNG</span>
                  <span class="text-muted ms-1 small" style="font-size: 0.72rem;">&bull; ขนาดสูงสุด 20 MB ต่อไฟล์</span>
                </div>
              </div>

              <!-- สถานะ 2: แสดงรายการไฟล์ภายในกรอบนี้ (Inside the frame) -->
              <div id="fileListContainer" class="d-none text-start"></div>
            </div>
          </div>
        </div>

        <!-- 4. Action Buttons Bar -->
        <div class="card dar-card mb-4" id="section-step-4">
          <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <button type="button" class="btn btn-label-secondary w-100 w-sm-auto mb-2 mb-sm-0" style="background-color: #f1f2f4; color: #5d596c; border: 1px solid #dbdade; font-size: 0.88rem;">
              <i class="ti tabler-device-floppy me-1"></i>บันทึก Draft ชั่วคราว
            </button>
            <div class="d-flex gap-2 w-100 w-sm-auto justify-content-end">
              <a href="{{ route('front-dar-tracking') }}" class="btn btn-outline-danger px-3 flex-grow-1 flex-sm-grow-0" style="font-size: 0.88rem;">
                <i class="ti tabler-x me-1"></i>ยกเลิก
              </a>
              <button type="submit" id="btnSubmitDar" class="btn btn-submit-dar d-inline-flex align-items-center justify-content-center flex-grow-1 flex-sm-grow-0">
                <i class="ti tabler-send me-1"></i>ส่งคำขอ DAR (Submit)
              </button>
            </div>
          </div>
        </div>

      </div>

      <!-- RIGHT COLUMN (Sidebar Guidelines & Workflow) -->
      <div class="col-lg-4">

        <!-- Guideline Card: ข้อมูลและเงื่อนไขการส่งคำขอ -->
        <div class="card dar-card mb-4">
          <div class="card-header py-3">
            <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
              <i class="ti tabler-info-circle me-2 text-info fs-5"></i>
              ข้อมูลและเงื่อนไขการส่งคำขอ
            </h6>
          </div>
          <div class="card-body pt-3">
            <!-- DAR Auto-Run Alert (Yellow) -->
            <div class="alert mb-3 p-3 d-flex align-items-start gap-2" style="background-color: #fff9db; border: 1px solid #ffe066; color: #856404; border-radius: 8px;">
              <i class="ti tabler-clock-record fs-4 mt-1 text-warning"></i>
              <div class="small lh-base">
                <strong>DAR Number</strong> จะถูกสร้างและรันเลขอัตโนมัติทันทีหลังท่านกด <strong>Submit</strong>
              </div>
            </div>

            <!-- Bullet List with Green Checkmarks -->
            <ul class="list-unstyled mb-0">
              <li class="d-flex align-items-center mb-2 small text-secondary">
                <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                <span>ระบบจะส่งแจ้งเตือน Notification ให้ผู้ตรวจทานทันที</span>
              </li>
              <li class="d-flex align-items-center mb-2 small text-secondary">
                <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                <span>ติดตามขั้นตอนและประวัติการอนุมัติได้แบบ Real-time</span>
              </li>
              <li class="d-flex align-items-center mb-2 small text-secondary">
                <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                <span>บันทึก Audit Trail ทุกการเปลี่ยนแปลงตามมาตรฐาน ISO</span>
              </li>
              <li class="d-flex align-items-center small text-secondary">
                <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                <span>QMES Code จะถูกออกให้อัตโนมัติหลัง CEO อนุมัติ</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Workflow Card: ขั้นตอนการอนุมัติ (Workflow) -->
        <div class="card dar-card">
          <div class="card-header py-3">
            <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
              <i class="ti tabler-git-branch me-2 text-warning fs-5"></i>
              ขั้นตอนการอนุมัติ (Workflow)
            </h6>
          </div>
          <div class="card-body pt-3">
            <ul class="workflow-timeline">

              <!-- Step 1 Originator (Current) -->
              <li class="workflow-item active">
                <span class="workflow-point"></span>
                <div class="workflow-content">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="fw-bold mb-0 text-warning" style="color: #ea580c !important;">1. Originator (ผู้ขอ)</h6>
                    <span class="badge" style="background-color: #f59e0b; color: #ffffff; font-size: 0.65rem; padding: 0.25rem 0.5rem;">กำลังทำรายการ</span>
                  </div>
                  <small>กรอกข้อมูลและแนบไฟล์เพื่อส่งคำขอ</small>
                </div>
              </li>

              @php
                $wfSteps = collect();
                try { $wfSteps = \App\Models\WorkflowStep::getActiveSteps('dar_workflow'); } catch (\Throwable $e) {}
                $wfNo = 1;
              @endphp
              @foreach($wfSteps as $ws)
              <li class="workflow-item">
                <span class="workflow-point"></span>
                <div class="workflow-content">
                  <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-semibold mb-0 text-dark">{{ ++$wfNo }}. {{ preg_replace('/^Step\s*\d+\s*:\s*/i', '', $ws->name) }}</h6>
                    <span class="badge bg-label-info" style="font-size: 0.62rem;">SLA {{ $ws->sla_days }} วัน</span>
                  </div>
                  <small>{{ $ws->description }}</small>
                </div>
              </li>
              @endforeach

              <!-- ขั้นตอนสุดท้าย: แจกจ่าย & รับทราบ -->
              <li class="workflow-item">
                <span class="workflow-point"></span>
                <div class="workflow-content">
                  <h6 class="fw-semibold mb-0 text-dark">{{ ++$wfNo }}. แจกจ่าย &amp; รับทราบ</h6>
                  <small>ส่งมอบให้แผนกที่เกี่ยวข้องลงนามรับทราบ</small>
                </div>
              </li>

            </ul>
          </div>
        </div>

      </div>

    </div>

  </form>

</div>
@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const radioInputs = document.querySelectorAll('input[name="requestType"]');
    const existingDocSection = document.getElementById('existingDocSection');
    const existingDocSelect = document.getElementById('existingDocSelect');
    const currentRevDisplay = document.getElementById('currentRevDisplay');
    const docNameInput = document.getElementById('docNameInput');
    const form = document.getElementById('frontDarForm');
    const fileInput = document.getElementById('darFileInput');
    const fileListContainer = document.getElementById('fileListContainer');
    const dropzone = document.getElementById('darDropzone');

    // Dynamic Request Type logic
    function handleRequestTypeChange() {
      const selected = document.querySelector('input[name="requestType"]:checked')?.value;
      if (selected === 'revise' || selected === 'cancel') {
        existingDocSection.style.display = 'block';
      } else {
        existingDocSection.style.display = 'none';
      }
    }

    radioInputs.forEach(radio => {
      radio.addEventListener('change', handleRequestTypeChange);
    });

    // Populate data when selecting existing document
    if (existingDocSelect) {
      existingDocSelect.addEventListener('change', function () {
        const selectedOpt = this.options[this.selectedIndex];
        if (selectedOpt && selectedOpt.value) {
          const rev = selectedOpt.getAttribute('data-rev') || 'Rev. 01';
          const name = selectedOpt.getAttribute('data-name') || '';
          currentRevDisplay.value = rev;
          if (name && (!docNameInput.value || docNameInput.value.trim() === '')) {
            docNameInput.value = name;
          }
          if (relatedCodeInput) {
            relatedCodeInput.value = selectedOpt.value;
            checkRelatedCodeRealTime();
          }
        } else {
          currentRevDisplay.value = '-';
        }
      });
    }

    // --- REAL FILE ATTACHMENTS MANAGER ---
    let dtStorage = new DataTransfer();

    function formatFileSize(bytes) {
      if (!bytes || bytes === 0) return '0 KB';
      if (bytes < 1048576) {
        return (bytes / 1024).toFixed(1) + ' KB';
      }
      return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function getFileIcon(filename) {
      const ext = filename.split('.').pop().toLowerCase();
      if (ext === 'pdf') {
        return { icon: 'ti tabler-file-type-pdf', bg: '#fee2e2', color: '#dc2626' };
      } else if (['doc', 'docx'].includes(ext)) {
        return { icon: 'ti tabler-file-type-doc', bg: '#e0f2fe', color: '#0284c7' };
      } else if (['xls', 'xlsx'].includes(ext)) {
        return { icon: 'ti tabler-file-spreadsheet', bg: '#dcfce7', color: '#16a34a' };
      } else if (['png', 'jpg', 'jpeg'].includes(ext)) {
        return { icon: 'ti tabler-photo', bg: '#f3e8ff', color: '#7c3aed' };
      }
      return { icon: 'ti tabler-file', bg: '#f1f5f9', color: '#475569' };
    }

    const dropzoneEmptyPrompt = document.getElementById('dropzoneEmptyPrompt');

    function renderFileList() {
      if (!fileListContainer || !dropzone) return;
      fileListContainer.innerHTML = '';

      if (dtStorage.files.length === 0) {
        dropzone.classList.remove('has-files');
        if (dropzoneEmptyPrompt) dropzoneEmptyPrompt.classList.remove('d-none');
        fileListContainer.classList.add('d-none');
        return;
      }

      // เมื่อมีไฟล์ ให้แสดงรายการไฟล์ไว้ในกรอบเดียวกัน
      dropzone.classList.add('has-files');
      if (dropzoneEmptyPrompt) dropzoneEmptyPrompt.classList.add('d-none');
      fileListContainer.classList.remove('d-none');

      // ส่วนหัวรายการไฟล์ในกรอบ
      const headerDiv = document.createElement('div');
      headerDiv.className = 'd-flex justify-content-between align-items-center mb-2.5 px-1';
      headerDiv.innerHTML = `
        <div class="d-flex align-items-center gap-2">
          <div class="avatar avatar-xs rounded bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
            <i class="ti tabler-files fs-5"></i>
          </div>
          <div>
            <span class="small fw-bold text-dark d-block lh-1">ไฟล์เอกสารที่แนบ (${dtStorage.files.length} รายการ)</span>
            <span class="text-muted" style="font-size: 0.72rem;">พร้อมส่งคำขอขึ้นทะเบียน</span>
          </div>
        </div>
        <button type="button" class="btn btn-xs btn-outline-primary rounded-pill py-1 px-2.5 shadow-none" onclick="event.stopPropagation(); document.getElementById('darFileInput').click();">
          <i class="ti tabler-plus me-1"></i>เพิ่มไฟล์อีก
        </button>
      `;
      fileListContainer.appendChild(headerDiv);

      // การ์ดไฟล์แต่ละรายการ
      Array.from(dtStorage.files).forEach((file, idx) => {
        const fileStyle = getFileIcon(file.name);
        const sizeFormatted = formatFileSize(file.size);
        const fileExt = file.name.split('.').pop().toUpperCase();

        const div = document.createElement('div');
        div.className = 'dar-file-card d-flex align-items-center justify-content-between mb-2 shadow-xs';
        div.onclick = function(e) { e.stopPropagation(); };
        div.innerHTML = `
          <div class="d-flex align-items-center gap-3 min-w-0">
            <div class="dar-file-icon-box shadow-xs" style="background-color: ${fileStyle.bg}; color: ${fileStyle.color};">
              <i class="${fileStyle.icon} fs-3"></i>
            </div>
            <div class="min-w-0">
              <p class="mb-0 small fw-bold text-dark text-truncate" style="font-size: 0.88rem;" title="${file.name}">${file.name}</p>
              <div class="d-flex align-items-center gap-2 mt-0.5 flex-wrap">
                <span class="badge bg-light text-secondary border px-1.5 py-0.5" style="font-size: 0.68rem; font-weight: 600;">${fileExt}</span>
                <span class="text-muted small" style="font-size: 0.75rem;">${sizeFormatted}</span>
                <span class="text-success small d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                  <span class="d-inline-block rounded-circle bg-success" style="width: 6px; height: 6px;"></span> พร้อมอัปโหลด
                </span>
              </div>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-2">
            <span class="badge rounded-pill small d-flex align-items-center" style="background-color: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 0.74rem; font-weight: 600; padding: 0.35rem 0.65rem;">
              <i class="ti tabler-check me-1 fs-6"></i>พร้อมส่ง
            </span>
            <button type="button" class="btn btn-sm btn-icon rounded-circle border-0" onclick="event.stopPropagation(); removeAttachedFile(${idx});" title="ลบไฟล์นี้" style="width: 32px; height: 32px; background-color: #fff1f2; color: #e11d48; transition: all 0.2s ease;">
              <i class="ti tabler-trash fs-5"></i>
            </button>
          </div>
        `;
        fileListContainer.appendChild(div);
      });

      // แถบท้ายในกรอบ สำหรับคลิกหรือลากไฟล์มาใส่เพิ่ม
      const footerDiv = document.createElement('div');
      footerDiv.className = 'text-center pt-2 mt-1 border-top border-dashed';
      footerDiv.style.borderColor = '#e2e8f0';
      footerDiv.style.cursor = 'pointer';
      footerDiv.onclick = function(e) {
        e.stopPropagation();
        document.getElementById('darFileInput').click();
      };
      footerDiv.innerHTML = `
        <span class="text-muted small d-inline-flex align-items-center gap-1" style="font-size: 0.76rem;">
          <i class="ti tabler-cloud-upload text-primary fs-6"></i>
          <span>ลากไฟล์มาวางเพิ่มในกรอบนี้ หรือ <span class="text-primary fw-semibold text-decoration-underline">คลิกเลือกไฟล์เพิ่ม</span> (สูงสุด 20 MB ต่อไฟล์)</span>
        </span>
      `;
      fileListContainer.appendChild(footerDiv);
    }

    window.removeAttachedFile = function(indexToRemove) {
      const newDt = new DataTransfer();
      Array.from(dtStorage.files).forEach((file, idx) => {
        if (idx !== indexToRemove) {
          newDt.items.add(file);
        }
      });
      dtStorage = newDt;
      if (fileInput) fileInput.files = dtStorage.files;
      renderFileList();
    };

    function handleNewFiles(newFiles) {
      if (!newFiles || newFiles.length === 0) return;
      Array.from(newFiles).forEach(file => {
        const alreadyExists = Array.from(dtStorage.files).some(f => f.name === file.name && f.size === file.size);
        if (!alreadyExists) {
          dtStorage.items.add(file);
        }
      });
      if (fileInput) fileInput.files = dtStorage.files;
      renderFileList();
    }

    // Dropzone Drag and Drop
    if (dropzone && fileInput) {
      ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          e.stopPropagation();
          dropzone.classList.add('dragover');
        }, false);
      });

      ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          e.stopPropagation();
          dropzone.classList.remove('dragover');
        }, false);
      });

      dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        if (dt && dt.files && dt.files.length > 0) {
          handleNewFiles(dt.files);
        }
      });

      fileInput.addEventListener('change', function () {
        if (this.files && this.files.length > 0) {
          handleNewFiles(this.files);
        }
      });
    }

    // Initialize clean file list
    renderFileList();

    // Real-time Check, Auto-sequence & Auto-sort for Related QMS Code
    const relatedCodeInput = document.getElementById('relatedQmsCodeInput');
    const codeFeedback = document.getElementById('qmsCodeFeedback');
    const codeSpinner = document.getElementById('codeCheckSpinner');
    const codeBadge = document.getElementById('codeCheckStatusBadge');
    const submitBtn = document.getElementById('btnSubmitDar');
    const docTypeSelect = document.getElementById('docTypeSelect');
    const departmentSelect = document.getElementById('departmentSelect');
    const btnAutoGenerateCode = document.getElementById('btnAutoGenerateCode');
    const btnAutoSortCodes = document.getElementById('btnAutoSortCodes');

    let codeCheckTimeout = null;
    let isCodeDuplicate = false;
    let isAutoGenerated = false;

    function getCurrentRequestType() {
      const checkedRadio = document.querySelector('input[name="requestType"]:checked');
      return checkedRadio ? checkedRadio.value : 'new';
    }

    // ฟังก์ชันรันลำดับรหัสเอกสารอัตโนมัติ (Next Sequence QMES Code)
    function fetchNextDocCode(force = false) {
      if (!relatedCodeInput) return;
      const reqType = getCurrentRequestType();
      if (reqType !== 'new' && !force) return;

      const deptVal = departmentSelect ? departmentSelect.value.trim() : '';
      const typeVal = docTypeSelect ? docTypeSelect.value.trim() : '';

      // ตรวจสอบว่าเลือกประเภทเอกสารและแผนกแล้วหรือยัง
      if (!deptVal || !typeVal) {
        if (force) {
          alert('กรุณาเลือกประเภทเอกสาร (Type) และแผนก / หน่วยงาน (Department) ด้านบนให้ครบถ้วนก่อน เพื่อออกรหัสเอกสาร');
          if (!typeVal && docTypeSelect) docTypeSelect.focus();
          else if (!deptVal && departmentSelect) departmentSelect.focus();
        }
        return;
      }

      if (codeSpinner) codeSpinner.classList.remove('d-none');
      if (codeBadge) {
        codeBadge.classList.remove('d-none', 'bg-label-danger', 'bg-label-success', 'bg-label-info');
        codeBadge.classList.add('bg-label-secondary');
        codeBadge.innerText = 'กำลังรันเลขอัตโนมัติ...';
      }

      const url = `{{ route('front-dar-next-code') }}?department=${encodeURIComponent(deptVal)}&type=${encodeURIComponent(typeVal)}`;

      fetch(url)
        .then(res => res.json())
        .then(data => {
          if (codeSpinner) codeSpinner.classList.add('d-none');
          if (data && data.success && data.next_code) {
            relatedCodeInput.disabled = false;
            relatedCodeInput.value = data.next_code;
            isAutoGenerated = true;

            // Mark as valid directly
            relatedCodeInput.classList.remove('is-invalid');
            relatedCodeInput.classList.add('is-valid');
            isCodeDuplicate = false;

            if (codeBadge) {
              codeBadge.classList.remove('d-none', 'bg-label-secondary', 'bg-label-danger', 'bg-label-info');
              codeBadge.classList.add('bg-label-success');
              codeBadge.innerHTML = '<i class="ti tabler-sparkles me-1"></i>รันเลข: ' + data.next_code;
            }

            if (codeFeedback) {
              codeFeedback.innerHTML = `
                <div class="alert alert-success py-1.5 px-2 mb-0 small d-flex align-items-center gap-2 rounded-2 mt-1 shadow-xs" style="font-size: 0.8rem; background-color: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a;">
                  <i class="ti tabler-sparkles text-success fs-5"></i>
                  <div>
                    <strong class="d-block text-success">เรียงลำดับรหัสถัดไปอัตโนมัติ: ${data.next_code}</strong>
                    <span class="text-muted" style="font-size: 0.75rem;">ลำดับก่อนหน้าสูงสุด: ${data.current_max} &bull; รหัสนี้พร้อมใช้งาน (ไม่ซ้ำในระบบ)</span>
                  </div>
                </div>
              `;
            }

            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.removeAttribute('title');
            }
          } else if (data && !data.success) {
            if (force) alert(data.message || 'ไม่สามารถออกรหัสได้');
          }
        })
        .catch(err => {
          if (codeSpinner) codeSpinner.classList.add('d-none');
          console.error('Next code error:', err);
        });
    }

    // ควบคุมการเปิด-ปิดการออกรหัสเอกสารตามความครบถ้วนของข้อมูลเอกสาร
    function updateRelatedCodeAvailability() {
      if (!relatedCodeInput) return;
      const reqType = getCurrentRequestType();

      if (reqType === 'new') {
        const deptVal = departmentSelect ? departmentSelect.value.trim() : '';
        const typeVal = docTypeSelect ? docTypeSelect.value.trim() : '';

        // ถ้ายังไม่ได้เลือกประเภทเอกสาร หรือยังไม่ได้เลือกแผนก
        if (!deptVal || !typeVal) {
          relatedCodeInput.disabled = true;
          relatedCodeInput.value = '';
          relatedCodeInput.classList.remove('is-valid', 'is-invalid');
          relatedCodeInput.placeholder = 'กรุณาเลือกประเภทเอกสาร และแผนกด้านบนให้ครบก่อน เพื่อออกรหัส';
          if (btnAutoGenerateCode) {
            btnAutoGenerateCode.disabled = true;
            btnAutoGenerateCode.classList.add('opacity-50');
          }
          if (codeBadge) codeBadge.classList.add('d-none');
          if (codeFeedback) {
            codeFeedback.innerHTML = `
              <div class="text-muted small mt-1 d-flex align-items-center gap-1" style="font-size: 0.8rem;">
                <i class="ti tabler-info-circle text-warning fs-6"></i>
                <span>กรุณาเลือก <strong>ประเภทเอกสาร</strong> และ <strong>แผนก/หน่วยงาน</strong> ด้านบนให้ครบถ้วน เพื่อให้ระบบออกรหัสเอกสาร</span>
              </div>
            `;
          }
          return false;
        } else {
          // เลือกครบแล้ว -> ปลดล็อคช่องและปุ่ม
          relatedCodeInput.disabled = false;
          relatedCodeInput.placeholder = 'เช่น ICT-WI-008 หรือ QM-001, DC-WI-004 (ระบบรันเลขอัตโนมัติ)';
          if (btnAutoGenerateCode) {
            btnAutoGenerateCode.disabled = false;
            btnAutoGenerateCode.classList.remove('opacity-50');
          }

          // ถ้ารหัสยังว่างอยู่ หรือเคยเป็นรหัสที่ auto-generated มาก่อน ให้ดึงรหัสถัดไปทันที
          if (!relatedCodeInput.value || isAutoGenerated) {
            fetchNextDocCode();
          }
          return true;
        }
      } else {
        // กรณี Revise หรือ Cancel -> ปลดล็อคตามปกติ
        relatedCodeInput.disabled = false;
        relatedCodeInput.placeholder = 'รหัสเอกสารเดิมที่ต้องการดำเนินการ';
        if (btnAutoGenerateCode) {
          btnAutoGenerateCode.disabled = true;
          btnAutoGenerateCode.classList.add('opacity-50');
        }
        return true;
      }
    }

    // ฟังก์ชันจัดเรียงรหัสเอกสารตามลำดับ A-Z และตัวเลข (Natural Sort)
    function sortRelatedCodes() {
      if (!relatedCodeInput) return;
      const raw = relatedCodeInput.value.trim();
      if (!raw) return;

      // แยกตามเครื่องหมายจุลภาค (,), อัฒภาค (;), ช่องว่างบรรทัดใหม่
      const tokens = raw.split(/[,;\n\r]+/).map(s => s.trim()).filter(Boolean);
      if (tokens.length <= 1) return;

      // กรองค่าซ้ำและจัดเรียงแบบ Natural Sort (เช่น 001, 002, 010)
      const uniqueTokens = [...new Set(tokens)];
      uniqueTokens.sort((a, b) => a.localeCompare(b, undefined, { numeric: true, sensitivity: 'base' }));

      relatedCodeInput.value = uniqueTokens.join(', ');

      if (codeFeedback) {
        codeFeedback.innerHTML = `
          <div class="text-primary small d-flex align-items-center gap-1 mt-1" style="font-size: 0.8rem; font-weight: 500;">
            <i class="ti tabler-arrows-sort fs-6"></i> จัดเรียงรหัสเอกสารตามลำดับเรียบร้อย (${uniqueTokens.length} รหัส)
          </div>
        `;
      }
      checkRelatedCodeRealTime(true);
    }

    // ตรวจสอบรหัสเอกสารซ้ำแบบเรียลไทม์
    function checkRelatedCodeRealTime(isImmediate = false) {
      if (!relatedCodeInput) return;
      const code = relatedCodeInput.value.trim();
      const reqType = getCurrentRequestType();

      // Clear previous timer
      if (codeCheckTimeout) clearTimeout(codeCheckTimeout);

      if (!code) {
        relatedCodeInput.classList.remove('is-invalid', 'is-valid');
        if (codeFeedback) codeFeedback.innerHTML = '';
        if (codeSpinner) codeSpinner.classList.add('d-none');
        if (codeBadge) codeBadge.classList.add('d-none');
        isCodeDuplicate = false;
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.removeAttribute('title');
        }
        return;
      }

      // Show spinner & badge
      if (codeSpinner) codeSpinner.classList.remove('d-none');
      if (codeBadge) {
        codeBadge.classList.remove('d-none', 'bg-label-danger', 'bg-label-success', 'bg-label-info');
        codeBadge.classList.add('bg-label-secondary');
        codeBadge.innerHTML = '<span class="spinner-border spinner-border-sm me-1" style="width:0.75rem;height:0.75rem;"></span>กำลังตรวจสอบ...';
      }

      const doFetch = () => {
        fetch(`{{ route('front-dar-check-code') }}?code=${encodeURIComponent(code)}&request_type=${encodeURIComponent(reqType)}`)
          .then(res => res.json())
          .then(data => {
            if (codeSpinner) codeSpinner.classList.add('d-none');

            if (data.exists) {
              isCodeDuplicate = true;
              relatedCodeInput.classList.add('is-invalid');
              relatedCodeInput.classList.remove('is-valid');
              
              if (codeBadge) {
                codeBadge.classList.remove('bg-label-secondary', 'bg-label-success', 'bg-label-info');
                codeBadge.classList.add('bg-label-danger');
                codeBadge.innerHTML = '<i class="ti tabler-alert-circle me-1"></i>พบรหัสซ้ำในระบบ';
              }

              if (codeFeedback) {
                codeFeedback.innerHTML = `
                  <div class="alert alert-danger py-2 px-3 mb-0 small d-flex align-items-center gap-2 rounded-2 mt-1 shadow-xs" style="font-size: 0.8rem; background-color: #fff1f2; border: 1px solid #fecdd3; color: #b91c1c;">
                    <i class="ti tabler-alert-triangle fs-4 flex-shrink-0 text-danger"></i>
                    <div>
                      <strong class="d-block text-danger">ไม่สามารถใช้รหัสนี้ได้: ${data.message}</strong>
                      <span class="text-muted" style="font-size: 0.75rem;">สถานะ: ${data.status} &bull; ระบบไม่อนุญาตให้ใช้รหัสซ้ำในการขึ้นทะเบียนใหม่</span>
                    </div>
                  </div>
                `;
              }

              // Disable Submit Button Real-time
              if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.setAttribute('title', 'ไม่สามารถส่งคำขอได้ เนื่องจากรหัสเอกสารซ้ำในระบบ');
              }
            } else {
              isCodeDuplicate = false;
              relatedCodeInput.classList.remove('is-invalid');
              relatedCodeInput.classList.add('is-valid');

              if (reqType === 'new') {
                if (codeBadge) {
                  codeBadge.classList.remove('bg-label-secondary', 'bg-label-danger', 'bg-label-info');
                  codeBadge.classList.add('bg-label-success');
                  codeBadge.innerHTML = '<i class="ti tabler-check me-1"></i>รหัสสามารถใช้งานได้ (ไม่ซ้ำ)';
                }

                if (codeFeedback) {
                  codeFeedback.innerHTML = `
                    <div class="alert alert-success py-1.5 px-2 mb-0 small d-flex align-items-center gap-2 rounded-2 mt-1 shadow-xs" style="font-size: 0.8rem; background-color: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a;">
                      <i class="ti tabler-circle-check fs-5 flex-shrink-0 text-success"></i>
                      <div>
                        <strong class="d-block text-success">รหัสเอกสาร "${code}" สามารถใช้งานได้</strong>
                        <span class="text-muted" style="font-size: 0.75rem;">ผ่านการตรวจสอบเรียบร้อย &bull; ไม่พบข้อมูลซ้ำในระบบ</span>
                      </div>
                    </div>
                  `;
                }
              } else {
                // Revise / Cancel
                if (data.is_reference_found) {
                  if (codeBadge) {
                    codeBadge.classList.remove('bg-label-secondary', 'bg-label-danger');
                    codeBadge.classList.add('bg-label-info');
                    codeBadge.innerHTML = '<i class="ti tabler-info-circle me-1"></i>พบเอกสารเดิมในระบบ';
                  }
                  if (codeFeedback) {
                    codeFeedback.innerHTML = `
                      <div class="alert alert-info py-1.5 px-2 mb-0 small d-flex align-items-center gap-2 rounded-2 mt-1 shadow-xs" style="font-size: 0.8rem; background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8;">
                        <i class="ti tabler-info-circle fs-5 flex-shrink-0 text-primary"></i>
                        <div>
                          <strong class="d-block text-primary">${data.message}</strong>
                          <span class="text-muted" style="font-size: 0.75rem;">สถานะ: ${data.status} &bull; อ้างอิงเอกสารเดิมสำเร็จ</span>
                        </div>
                      </div>
                    `;
                  }
                } else {
                  if (codeBadge) {
                    codeBadge.classList.remove('bg-label-secondary', 'bg-label-success');
                    codeBadge.classList.add('bg-label-warning');
                    codeBadge.innerHTML = '<i class="ti tabler-alert-triangle me-1"></i>ไม่พบรหัสในระบบ';
                  }
                  if (codeFeedback) {
                    codeFeedback.innerHTML = `
                      <div class="alert alert-warning py-1.5 px-2 mb-0 small d-flex align-items-center gap-2 rounded-2 mt-1 shadow-xs" style="font-size: 0.8rem; background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309;">
                        <i class="ti tabler-alert-triangle fs-5 flex-shrink-0 text-warning"></i>
                        <div>
                          <strong class="d-block text-warning">${data.message}</strong>
                          <span class="text-muted" style="font-size: 0.75rem;">โปรดตรวจสอบรหัสเอกสารเดิมที่ต้องการขอแก้ไขหรือยกเลิก</span>
                        </div>
                      </div>
                    `;
                  }
                }
              }

              // Enable Submit Button
              if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.removeAttribute('title');
              }
            }
          })
          .catch(err => {
            if (codeSpinner) codeSpinner.classList.add('d-none');
            console.error('Code check error:', err);
          });
      };

      if (isImmediate) {
        doFetch();
      } else {
        codeCheckTimeout = setTimeout(doFetch, 200);
      }
    }

    if (relatedCodeInput) {
      // ตรวจสอบทันทีอัตโนมัติเมื่อพิมพ์ กรอก วาง หรือเปลี่ยนค่าในช่อง
      relatedCodeInput.addEventListener('input', function () {
        isAutoGenerated = false;
        checkRelatedCodeRealTime(false);
      });
      relatedCodeInput.addEventListener('keyup', function (e) {
        if (e.key === 'Enter') {
          checkRelatedCodeRealTime(true);
        } else {
          isAutoGenerated = false;
          checkRelatedCodeRealTime(false);
        }
      });
      relatedCodeInput.addEventListener('paste', function () {
        isAutoGenerated = false;
        setTimeout(() => checkRelatedCodeRealTime(true), 50);
      });
      relatedCodeInput.addEventListener('change', function () {
        checkRelatedCodeRealTime(true);
      });
      relatedCodeInput.addEventListener('blur', function () {
        if (this.value.includes(',') || this.value.includes(';')) {
          sortRelatedCodes();
        } else {
          checkRelatedCodeRealTime(true);
        }
      });
    }

    // ปุ่มกดรันเลขอัตโนมัติ (Button Click)
    if (btnAutoGenerateCode) {
      btnAutoGenerateCode.addEventListener('click', function (e) {
        e.preventDefault();
        fetchNextDocCode(true);
      });
    }

    // ปุ่มกดจัดเรียงรหัส A-Z (Button Click)
    if (btnAutoSortCodes) {
      btnAutoSortCodes.addEventListener('click', function (e) {
        e.preventDefault();
        sortRelatedCodes();
      });
    }

    // เมื่อเปลี่ยนประเภทเอกสารหรือแผนก -> ตรวจสอบความพร้อมและออกรหัส
    if (docTypeSelect) {
      docTypeSelect.addEventListener('change', function () {
        updateRelatedCodeAvailability();
      });
    }

    if (departmentSelect) {
      departmentSelect.addEventListener('change', function () {
        updateRelatedCodeAvailability();
      });
      if (window.jQuery) {
        $(departmentSelect).on('change', function () {
          updateRelatedCodeAvailability();
        });
      }
    }

    // เมื่อเปลี่ยนประเภทคำขอ (Request Type)
    radioInputs.forEach(radio => {
      radio.addEventListener('change', function() {
        checkRelatedCodeRealTime();
        updateRelatedCodeAvailability();
      });
    });

    // ตรวจสอบสถานะความพร้อมของข้อมูลเอกสารเมื่อเปิดหน้าครั้งแรก
    updateRelatedCodeAvailability();

    // Submit handler & validation
    if (form) {
      form.addEventListener('submit', function (e) {
        if (isCodeDuplicate && getCurrentRequestType() === 'new') {
          e.preventDefault();
          alert('ไม่สามารถส่งคำขอได้ เนื่องจากรหัสเอกสารที่เกี่ยวข้องซ้ำกับในระบบ กรุณาตรวจสอบหรือเปลี่ยนรหัสเอกสาร');
          if (relatedCodeInput) relatedCodeInput.focus();
          return false;
        }

        const btn = submitBtn || form.querySelector('button[type="submit"]');
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>กำลังส่งคำขอ DAR...';
        }
      });
    }
  });
</script>
@endsection
