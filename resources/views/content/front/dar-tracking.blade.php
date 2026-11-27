@php
  use Illuminate\Support\Facades\Auth;
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', __('ติดตามสถานะคำขอขึ้นทะเบียน (DAR Tracking) - QMES'))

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
      padding: 2.75rem 0 2.25rem;
      color: #ffffff;
      border-bottom: 3px solid #ff9f43;
    }

    .reg-hero-header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.15) 0%, transparent 60%);
      pointer-events: none;
    }

    .step-pill {
      display: inline-flex;
      align-items: center;
      padding: 0.35rem 0.75rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .step-1 {
      background-color: #fff7ed;
      color: #c2410c;
      border: 1px solid #ffedd5;
    }

    .step-2 {
      background-color: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #dbeafe;
    }

    .step-3 {
      background-color: #f5f3ff;
      color: #6d28d9;
      border: 1px solid #ede9fe;
    }

    .step-finish {
      background-color: #f0fdf4;
      color: #15803d;
      border: 1px solid #dcfce7;
    }

    .pulse-indicator {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #ea580c;
      margin-right: 6px;
      animation: pulseGlow 1.5s infinite;
    }

    @keyframes pulseGlow {
      0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(234, 88, 12, 0.7);
      }

      70% {
        transform: scale(1.1);
        box-shadow: 0 0 0 6px rgba(234, 88, 12, 0);
      }

      100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(234, 88, 12, 0);
      }
    }

    .table-tracking th {
      background-color: #1e293b;
      color: #ffffff;
      font-size: 0.82rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      vertical-align: middle;
      padding: 0.9rem 0.8rem;
    }

    .table-tracking td {
      vertical-align: middle;
      padding: 0.85rem 0.8rem;
      font-size: 0.88rem;
    }

    /* --- Form Styles Matching Picture 1 (DAR Registration Layout) --- */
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

    .dar-type-card {
      display: block;
      border: 2px solid #e7e7eb;
      border-radius: 12px;
      padding: 1.15rem 1.15rem 1rem;
      background: #ffffff;
      transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
      position: relative;
      user-select: none;
      height: 100%;
    }

    .dar-type-card .icon-box {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.45rem;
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

    /* Selected States in Modal */
    .dar-type-card.card-selected-new {
      border-color: #7367f0 !important;
      background: linear-gradient(180deg, rgba(115, 103, 240, 0.03) 0%, #ffffff 100%);
      box-shadow: 0 4px 18px rgba(115, 103, 240, 0.14);
    }

    .dar-type-card.card-selected-new .check-circle {
      background-color: #7367f0;
      border-color: #7367f0;
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(115, 103, 240, 0.4);
    }

    .dar-type-card.card-selected-revise {
      border-color: #ff9f43 !important;
      background: linear-gradient(180deg, rgba(255, 159, 67, 0.04) 0%, #ffffff 100%);
      box-shadow: 0 4px 18px rgba(255, 159, 67, 0.14);
    }

    .dar-type-card.card-selected-revise .check-circle {
      background-color: #ff9f43;
      border-color: #ff9f43;
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(255, 159, 67, 0.4);
    }

    .dar-type-card.card-selected-cancel {
      border-color: #ea5455 !important;
      background: linear-gradient(180deg, rgba(234, 84, 85, 0.04) 0%, #ffffff 100%);
      box-shadow: 0 4px 18px rgba(234, 84, 85, 0.14);
    }

    .dar-type-card.card-selected-cancel .check-circle {
      background-color: #ea5455;
      border-color: #ea5455;
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(234, 84, 85, 0.4);
    }

    /* Workflow Timeline Styles (Matching Picture 1) */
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
      padding-bottom: 1.6rem;
    }

    .workflow-item:last-child {
      padding-bottom: 0.5rem;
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

    .workflow-item.step-done .workflow-point {
      border-color: #28c76f;
      background-color: #28c76f;
      box-shadow: 0 0 0 3px rgba(40, 199, 111, 0.2);
    }

    .workflow-item.step-active .workflow-point {
      border-color: #ff9f43;
      background-color: #ffffff;
      box-shadow: 0 0 0 3px rgba(255, 159, 67, 0.3);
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

    .btn-view-details {
      background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
      border: none;
      color: #ffffff !important;
      font-weight: 600;
      font-size: 0.82rem;
      padding: 0.45rem 1rem;
      border-radius: 6px;
      box-shadow: 0 2px 6px rgba(234, 88, 12, 0.2);
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .btn-view-details:hover {
      background: linear-gradient(135deg, #d97706 0%, #c2410c 100%);
      box-shadow: 0 4px 10px rgba(234, 88, 12, 0.35);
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

      .dar-mobile-card {
        border-radius: 12px;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
      }

      .dar-mobile-card:active {
        transform: scale(0.99);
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

    /* Modal Top Header Executive Dark */
    .review-modal-header {
      background-color: #0f172a !important;
      background-image: 
        linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%) !important;
      background-position: 40px 0, 40px 0, 0 0, 0 0 !important;
      position: relative !important;
      padding: 1.15rem 1.75rem !important;
      color: #ffffff !important;
      border-bottom: 3px solid #ff9f43 !important;
      overflow: hidden;
    }

    .review-modal-header::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: radial-gradient(circle at 90% 20%, rgba(255, 159, 67, 0.16) 0%, transparent 60%);
      pointer-events: none;
    }

    .review-modal-header > * {
      position: relative;
      z-index: 2;
    }

    .review-modal-icon-box {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: linear-gradient(135deg, #7367f0 0%, #4f46e5 100%);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 14px rgba(115, 103, 240, 0.35);
      flex-shrink: 0;
    }

    .review-modal-meta-pill {
      display: inline-flex;
      align-items: center;
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 255, 255, 0.13);
      padding: 0.25rem 0.65rem;
      border-radius: 6px;
      font-size: 0.8rem;
      color: #e2e8f0;
      gap: 0.35rem;
      line-height: 1.35;
      transition: background 0.2s ease;
    }

    .review-modal-meta-pill:hover {
      background: rgba(255, 255, 255, 0.12);
    }

    .review-modal-close-btn {
      background-color: rgba(255, 255, 255, 0.12) !important;
      border: 1px solid rgba(255, 255, 255, 0.2) !important;
      border-radius: 50% !important;
      padding: 0.65rem !important;
      background-size: 11px !important;
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
      opacity: 0.85 !important;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }

    .review-modal-close-btn:hover {
      background-color: rgba(255, 255, 255, 0.28) !important;
      opacity: 1 !important;
      transform: scale(1.08) rotate(90deg);
      border-color: rgba(255, 255, 255, 0.4) !important;
    }
    /* Modal inner spacing (keep content away from left/right edges) */
    .review-modal-body { padding: 1rem !important; }
    .review-modal-footer { padding: 0.85rem 1rem !important; }
    @media (min-width: 768px) {
      .review-modal-body { padding: 1.25rem 1.75rem !important; }
      .review-modal-footer { padding: 0.85rem 1.75rem !important; }
      .review-modal-header { padding-left: 1.75rem !important; padding-right: 1.75rem !important; }
    }
    @media (min-width: 1400px) {
      .review-modal-body { padding: 1.75rem 2.75rem !important; }
      .review-modal-footer { padding: 1rem 2.75rem !important; }
      .review-modal-header { padding-left: 2.75rem !important; padding-right: 2.75rem !important; }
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
            <li class="breadcrumb-item">
              <a href="{{ route('front-registered-documents') }}" class="text-white-50 text-decoration-none">
                {{ __('คลังเอกสาร') }}
              </a>
            </li>
            <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
              {{ __('ติดตามสถานะคำขอของฉัน') }}
            </li>
          </ol>
        </nav>

        <div class="hero-top-actions">
          <a href="{{ route('front-dar-registration') }}"
            class="btn btn-sm btn-warning text-dark fw-bold shadow-sm d-inline-flex align-items-center btn-main-action">
            <i class="ti tabler-file-plus me-1"></i>{{ __('ขอดำเนินการขึ้นทะเบียนใหม่') }}
          </a>
          <a href="{{ route('front-registered-documents') }}"
            class="btn btn-sm bg-white text-dark fw-semibold shadow-sm d-inline-flex align-items-center btn-sub-action">
            <i class="ti tabler-list me-1 text-primary"></i>{{ __('คลังเอกสาร Master List') }}
          </a>
          <a href="{{ url('/') }}"
            class="btn btn-sm text-white d-inline-flex align-items-center btn-sub-action" style="background: rgba(255, 255, 255, 0.15);">
            <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
          </a>
        </div>
      </div>

      <!-- Title and Subtitle -->
      <div class="row align-items-center">
        <div class="col-lg-9">
          <div class="d-flex align-items-center gap-2 mb-2 flex-wrap mt-2 mt-md-0" style="row-gap: 0.5rem; column-gap: 0.5rem;">
            <span class="badge bg-warning text-dark px-2_5 py-1 fw-bold fs-7">
              <i class="ti tabler-user-circle me-1"></i>{{ __('คำขอของฉัน (My Requests)') }}
            </span>
            <span class="text-white-50 d-none d-sm-inline">|</span>
            <span class="badge bg-dark text-light border border-secondary px-2 py-1">
              <i class="ti tabler-id me-1"></i>ผู้ส่ง: {{ $filterUserName }} ({{ $filterEmpCode }})
            </span>
            <span class="badge bg-success px-2 py-1">
              <i class="ti tabler-shield-check me-1"></i>Real-time Workflow
            </span>
          </div>
          <h2 class="fw-bold text-white mb-2 hero-title-main" style="letter-spacing: -0.5px;">
            {{ __('ติดตามสถานะคำขอขึ้นทะเบียนของฉัน') }}
            <span class="text-warning fw-normal hero-title-sub"> (My DAR Tracking)</span>
          </h2>
          <p class="text-white-50 mb-0 fs-6 lh-base hero-desc" style="max-width: 860px;">
            {{ __('แสดงเฉพาะรายการคำขอที่คุณเป็นผู้ยื่นคำขอขึ้นทะเบียน ท่านสามารถกดปุ่ม "ดูข้อมูล" เพื่อเปิดดูแบบฟอร์มข้อมูลคำขอและสายอนุมัติ Workflow 6 ขั้นตอนว่าใครอนุมัติและอนุมัติเมื่อไหร่ได้ทันที') }}
          </p>
        </div>

        <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
          <div
            class="hero-counter-box d-inline-flex flex-column align-items-lg-end bg-dark bg-opacity-50 p-3 rounded-3 border border-secondary border-opacity-50">
            <div>
              <span class="text-white-50 small mb-1 d-block">{{ __('คำขอของฉันทั้งหมด') }}</span>
              <span class="text-success small fw-medium">
                <i class="ti tabler-circle-check me-1"></i>{{ __('แสดงเฉพาะคำขอของคุณ') }}
              </span>
            </div>
            <div class="display-6 fw-bold text-warning mb-0">
              {{ count($requests) }} <span class="fs-6 text-white-50 fw-normal">รายการ</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </header>

  <div class="container py-3 py-md-4 pb-5 mb-5">

    <!-- Flash Notification from submission -->
    @if (session('success_dar'))
      <div class="alert alert-success alert-dismissible shadow-sm border-0 d-flex align-items-center mb-4 p-3 rounded-3"
        role="alert" style="background-color: #ecfdf5; border-left: 5px solid #10b981 !important;">
        <div
          class="avatar avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0">
          <i class="ti tabler-circle-check fs-4"></i>
        </div>
        <div class="flex-grow-1 text-dark">
          <h5 class="alert-heading fw-bold mb-1 text-success">
            <i class="ti tabler-send me-1"></i>ส่งคำขอขึ้นทะเบียนสำเร็จ!
          </h5>
          <p class="mb-1 small">
            {{ session('success_dar')['message'] ?? 'บันทึกข้อมูลเรียบร้อยแล้ว' }}
          </p>
          <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
            <span class="badge bg-primary font-monospace fs-7">DAR No: {{ session('success_dar')['dar_no'] }}</span>
            <span class="badge bg-label-dark">{{ session('success_dar')['doc_code'] }}</span>
            <span class="badge bg-warning text-dark"><i class="ti tabler-bell me-1"></i>ส่งแจ้งเตือนไปยังเจ้าหน้าที่ DI
              เรียบร้อยแล้ว</span>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <!-- 2. KPI Summary Boxes (Responsive 3-Col Compact on Mobile) -->
    <div class="row g-2 g-md-3 mb-3 mb-md-4">
      <div class="col-4 col-md-4">
        <div class="card border border-warning shadow-xs p-2 p-md-3 h-100">
          <div class="d-none d-md-flex justify-content-between align-items-center mb-1">
            <span class="text-muted small fw-bold">DAR NEW (STEP 1)</span>
            <span class="badge bg-label-warning">รอเจ้าหน้าที่ DI</span>
          </div>
          <div class="d-md-none text-muted fw-bold mb-1" style="font-size: 0.72rem;">STEP 1 (รอ DI)</div>
          <div class="d-flex align-items-baseline justify-content-between">
            <h3 class="fw-bold text-warning mb-0 fs-3 fs-md-2">{{ $stats['new'] ?? 0 }}</h3>
            <span class="badge bg-warning bg-opacity-15 text-warning d-md-none" style="font-size: 0.65rem;">รอตรวจ</span>
          </div>
          <small class="text-muted d-none d-md-block mt-1">คำขอของคุณที่เพิ่งยื่น รอการตรวจสอบความถูกต้อง</small>
        </div>
      </div>
      <div class="col-4 col-md-4">
        <div class="card border border-primary shadow-xs p-2 p-md-3 h-100">
          <div class="d-none d-md-flex justify-content-between align-items-center mb-1">
            <span class="text-muted small fw-bold">DAR PROCESS</span>
            <span class="badge bg-label-primary">Step 2 - Step 3</span>
          </div>
          <div class="d-md-none text-muted fw-bold mb-1" style="font-size: 0.72rem;">PROCESS (อนุมัติ)</div>
          <div class="d-flex align-items-baseline justify-content-between">
            <h3 class="fw-bold text-primary mb-0 fs-3 fs-md-2">{{ $stats['process'] ?? 0 }}</h3>
            <span class="badge bg-primary bg-opacity-15 text-primary d-md-none" style="font-size: 0.65rem;">กำลังทำ</span>
          </div>
          <small class="text-muted d-none d-md-block mt-1">อยู่ระหว่างพิจารณาโดย QMR และ CEO</small>
        </div>
      </div>
      <div class="col-4 col-md-4">
        <div class="card border border-success shadow-xs p-2 p-md-3 h-100">
          <div class="d-none d-md-flex justify-content-between align-items-center mb-1">
            <span class="text-muted small fw-bold">DAR COMPLETED</span>
            <span class="badge bg-label-success">ขึ้นทะเบียนเสร็จสิ้น</span>
          </div>
          <div class="d-md-none text-muted fw-bold mb-1" style="font-size: 0.72rem;">COMPLETED</div>
          <div class="d-flex align-items-baseline justify-content-between">
            <h3 class="fw-bold text-success mb-0 fs-3 fs-md-2">{{ $stats['completed'] ?? 0 }}</h3>
            <span class="badge bg-success bg-opacity-15 text-success d-md-none" style="font-size: 0.65rem;">เสร็จสิ้น</span>
          </div>
          <small class="text-muted d-none d-md-block mt-1">อนุมัติและประกาศใช้ใน Master List เรียบร้อยแล้ว</small>
        </div>
      </div>
    </div>

    <!-- 3. Search Bar -->
    <div class="card shadow-sm border mb-3 mb-md-4 p-2 p-md-3 bg-white">
      <form method="GET" action="{{ route('front-dar-tracking') }}">
        <div class="row g-2 align-items-center">
          <div class="col-12 col-md-10">
            <div class="input-group">
              <span class="input-group-text bg-light text-muted border-end-0">
                <i class="ti tabler-search"></i>
              </span>
              <input type="text" name="q" class="form-control border-start-0"
                placeholder="ค้นหาด้วยรหัส DAR No. (เช่น 26/0001), รหัสเอกสาร, ชื่อเอกสาร..."
                value="{{ $searchQuery ?? '' }}">
            </div>
          </div>
          <div class="col-12 col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100">
              <i class="ti tabler-search me-1"></i>ค้นหา
            </button>
            @if (!empty($searchQuery))
              <a href="{{ route('front-dar-tracking') }}" class="btn btn-outline-secondary" title="ล้างค่าค้นหา">
                <i class="ti tabler-rotate-clockwise"></i>
              </a>
            @endif
          </div>
        </div>
      </form>
    </div>

    <!-- 4. Table & Cards of My DAR Requests -->
    <div class="card shadow-sm border mb-4">
      <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center bg-light">
        <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center fs-6 fs-md-5">
          <i class="ti tabler-user-check me-2 text-primary fs-4"></i>
          <span>รายการคำขอขึ้นทะเบียนของฉัน</span>
          <span class="d-none d-md-inline ms-1 text-muted fw-normal">(My Submitted Requests)</span>
        </h5>
        <span class="badge bg-label-primary fs-7">พบ {{ count($requests) }} รายการ</span>
      </div>

      <!-- DESKTOP VIEW: Table (Hidden on mobile < 768px) -->
      <div class="table-responsive d-none d-md-block">
        <table class="table table-tracking table-hover align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 110px;">รหัส DAR NO.</th>
              <th style="width: 140px;">รหัสเอกสาร (CODE)</th>
              <th>ชื่อเอกสารและประเภท</th>
              <th style="width: 110px;">แผนก</th>
              <th style="width: 180px;">ขั้นตอนปัจจุบัน</th>
              <th style="width: 150px;">สถานะ</th>
              <th style="width: 130px;">วันที่ยื่น</th>
              <th style="width: 130px;" class="text-center">ดูข้อมูล</th>
            </tr>
          </thead>
          <tbody>
            @forelse($requests as $r)
              <tr>
                <!-- DAR No. -->
                <td>
                  <span
                    class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 font-monospace fw-bold fs-7">
                    {{ $r['dar_no'] }}
                  </span>
                </td>

                <!-- Code & Rev -->
                <td>
                  <span class="fw-bold font-monospace text-dark">{{ $r['doc_code'] }}</span>
                  <span class="badge bg-light text-muted border font-monospace ms-1">Rev.{{ $r['rev_no'] }}</span>
                </td>

                <!-- Title & Type -->
                <td>
                  <div class="fw-bold text-dark mb-1">{{ $r['doc_name'] }}</div>
                  <div class="d-flex align-items-center gap-2 small">
                    <span class="badge bg-light text-dark border">{{ $r['doc_type'] }}</span>
                    <span class="badge bg-label-secondary">{{ $r['action_type'] }}</span>
                  </div>
                </td>

                <!-- Dept -->
                <td>
                  <span class="badge bg-light text-dark border">{{ $r['department'] }}</span>
                </td>

                <!-- Current Step -->
                <td>
                  @if (($r['step_number'] ?? 1) == 1)
                    <span class="step-pill step-1">
                      <span class="pulse-indicator"></span>Step 1: เจ้าหน้าที่ DI
                    </span>
                  @elseif(($r['step_number'] ?? 1) == 2)
                    <span class="step-pill step-2">
                      <i class="ti tabler-shield-check me-1"></i>Step 2: QMR
                    </span>
                  @elseif(($r['step_number'] ?? 1) == 3)
                    <span class="step-pill step-3">
                      <i class="ti tabler-award me-1"></i>Step 3: CEO
                    </span>
                  @else
                    <span class="step-pill step-finish">
                      <i class="ti tabler-circle-check me-1"></i>ขึ้นทะเบียนเสร็จสิ้น
                    </span>
                  @endif
                </td>

                <!-- Status Label -->
                <td>
                  <span class="badge bg-{{ $r['status_badge'] ?? 'secondary' }} py-1 px-2">
                    {{ $r['status_label'] ?? $r['status'] }}
                  </span>
                </td>

                <!-- Created At -->
                <td>
                  <small class="text-muted"><i class="ti tabler-calendar me-1"></i>{{ $r['created_at'] }}</small>
                </td>

                <!-- Action Buttons: ดูข้อมูล -->
                <td class="text-center">
                  <button type="button" class="btn btn-view-details d-inline-flex align-items-center gap-1"
                    onclick="showFrontWorkflowModal({{ json_encode($r) }})" title="คลิกเพื่อดูข้อมูล">
                    <i class="ti tabler-eye fs-6"></i>
                    <span>ดูข้อมูล</span>
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-5">
                  <i class="ti tabler-folder-off fs-1 text-muted opacity-50 mb-2 d-block"></i>
                  <h6 class="fw-bold text-dark mb-1">ยังไม่มีรายการคำขอขึ้นทะเบียนของคุณ</h6>
                  <p class="text-muted mb-3 small">เมื่อคุณยื่นคำขอขึ้นทะเบียนผ่านหน้าแบบฟอร์ม
                    รายการคำขอจะปรากฏที่หน้านี้โดยอัตโนมัติ</p>
                  <a href="{{ route('front-dar-registration') }}" class="btn btn-warning text-dark fw-bold">
                    <i class="ti tabler-file-plus me-1"></i>ขอดำเนินการขึ้นทะเบียนเดี๋ยวนี้
                  </a>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- MOBILE VIEW: Card List (Shown on mobile < 768px) -->
      <div class="d-block d-md-none p-2 p-sm-3 bg-light bg-opacity-50">
        @forelse($requests as $r)
          <div class="card dar-mobile-card border shadow-xs mb-3 bg-white">
            <div class="card-body p-3">
              <!-- Top Row: DAR No & Status -->
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 font-monospace fw-bold fs-7">
                  <i class="ti tabler-file-analytics me-1"></i>{{ $r['dar_no'] }}
                </span>
                @if (str_contains($r['status_type'] ?? '', 'comp') || str_contains($r['current_step'] ?? '', 'เสร็จ') || ($r['step_number'] ?? 1) >= 6)
                  <span class="badge bg-success text-white">เสร็จสิ้น</span>
                @elseif(($r['step_number'] ?? 1) == 1)
                  <span class="badge bg-warning text-dark"><span class="pulse-indicator"></span>รอ DI ตรวจ</span>
                @elseif(($r['step_number'] ?? 1) == 2)
                  <span class="badge bg-info text-white">รอ QMR</span>
                @elseif(($r['step_number'] ?? 1) == 3)
                  <span class="badge bg-purple text-white" style="background-color: #6d28d9;">รอ CEO</span>
                @else
                  <span class="badge bg-secondary text-white">{{ $r['status_label'] ?? 'กำลังดำเนินการ' }}</span>
                @endif
              </div>

              <!-- Doc Code & Name -->
              <div class="mb-2">
                <div class="d-flex align-items-center gap-1">
                  <span class="fw-bold font-monospace text-dark fs-6">{{ $r['doc_code'] }}</span>
                  <span class="badge bg-light text-muted border font-monospace">Rev.{{ $r['rev_no'] }}</span>
                </div>
                <div class="fw-semibold text-dark mt-1" style="font-size: 0.92rem; line-height: 1.35;">
                  {{ $r['doc_name'] }}
                </div>
              </div>

              <!-- Badges row -->
              <div class="d-flex flex-wrap gap-1 mb-2">
                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">{{ $r['doc_type'] }}</span>
                <span class="badge bg-label-secondary" style="font-size: 0.72rem;">{{ $r['action_type'] }}</span>
                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">{{ $r['department'] }}</span>
              </div>

              <!-- Step & Date info bar -->
              <div class="p-2 rounded bg-light border border-light d-flex justify-content-between align-items-center mb-3">
                <div>
                  <small class="text-muted d-block" style="font-size: 0.7rem;">ขั้นตอนปัจจุบัน</small>
                  <span class="fw-bold text-dark" style="font-size: 0.8rem;">
                    @if (($r['step_number'] ?? 1) == 1)
                      Step 1: เจ้าหน้าที่ DI
                    @elseif(($r['step_number'] ?? 1) == 2)
                      Step 2: QMR
                    @elseif(($r['step_number'] ?? 1) == 3)
                      Step 3: CEO
                    @elseif(($r['step_number'] ?? 1) == 4)
                      Step 4: ออกรหัสเอกสาร
                    @elseif(($r['step_number'] ?? 1) == 5)
                      Step 5: แจกจ่าย
                    @else
                      {{ $r['current_step'] }}
                    @endif
                  </span>
                </div>
                <div class="text-end">
                  <small class="text-muted d-block" style="font-size: 0.7rem;">วันที่ยื่น</small>
                  <span class="font-monospace text-secondary" style="font-size: 0.78rem;">{{ $r['created_at_display'] ?? '' }}</span>
                </div>
              </div>

              <!-- Action Button -->
              <button type="button" class="btn btn-view-details w-100 py-2 d-flex align-items-center justify-content-center gap-1 shadow-sm"
                onclick="showFrontWorkflowModal({{ json_encode($r) }})">
                <i class="ti tabler-eye fs-5"></i>
                <span class="fw-bold">ดูข้อมูลคำขอและสายอนุมัติ (Workflow)</span>
              </button>
            </div>
          </div>
        @empty
          <div class="text-center py-4 bg-white rounded border">
            <i class="ti tabler-folder-off fs-1 text-muted opacity-50 mb-2 d-block"></i>
            <h6 class="fw-bold text-dark mb-1">ยังไม่มีรายการคำขอของคุณ</h6>
            <p class="text-muted mb-3 small">เมื่อคุณยื่นคำขอขึ้นทะเบียน รายการจะปรากฏที่นี่</p>
            <a href="{{ route('front-dar-registration') }}" class="btn btn-warning text-dark fw-bold btn-sm">
              <i class="ti tabler-file-plus me-1"></i>ขอดำเนินการขึ้นทะเบียนเดี๋ยวนี้
            </a>
          </div>
        @endforelse
      </div>

      <!-- Table Card Footer -->
      <div
        class="card-footer bg-white border-top py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="text-muted small">
          <i class="ti tabler-list-check me-1 text-primary"></i>แสดง {{ count($requests) }} รายการคำขอขึ้นทะเบียนของคุณ
        </span>
        <span class="text-muted small d-none d-sm-inline">
          <i class="ti tabler-shield-check text-success me-1"></i>ระบบติดตามสถานะแบบ Real-time
        </span>
      </div>
    </div>

    <!-- Bottom Spacing Spacer before Footer -->
    <div class="mb-5 pb-5"></div>

  </div>

  <!-- Modal Form View (EXACT Layout from Picture 1 - DAR Registration Layout) -->
  <div class="modal fade" id="frontWorkflowModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-centered modal-dialog-scrollable"
      style="max-width: 1440px;">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

        <!-- Modal Top Header -->
        <div class="modal-header review-modal-header d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="review-modal-icon-box flex-shrink-0">
              <i class="ti tabler-file-analytics fs-2"></i>
            </div>
            <div>
              <h5 class="modal-title text-white mb-1 fw-bold fs-5 d-flex align-items-center gap-2">
                <span>ข้อมูลคำขอขึ้นทะเบียน &amp; ขั้นตอนการอนุมัติ</span>
              </h5>
              <div class="d-flex flex-wrap align-items-center gap-2 mt-1 pt-0.5">
                <div class="review-modal-meta-pill">
                  <i class="ti tabler-hash opacity-75 text-warning fs-tiny"></i>
                  <span class="text-white-50">รหัสคำขอ:</span>
                  <strong id="modalDarNoHeader" class="text-warning font-monospace fw-bold fs-6">26/0001</strong>
                </div>
                <div class="review-modal-meta-pill">
                  <i class="ti tabler-shield-check opacity-75 text-info fs-tiny"></i>
                  <span class="text-white-50">สถานะ:</span>
                  <span id="modalStatusBadgeHeader" class="badge bg-warning text-dark px-2 py-0.5 fw-semibold" style="font-size: 0.78rem;">รอเจ้าหน้าที่ DI</span>
                </div>
              </div>
            </div>
          </div>
          <button type="button" class="btn-close btn-close-white review-modal-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Modal Body (The Exact 2-Column Layout of Picture 1) -->
        <div class="modal-body review-modal-body bg-light">

          <div class="row g-4">

            <!-- LEFT COLUMN (col-lg-8): Form Sections -->
            <div class="col-lg-8">

              <!-- 1. ประเภทคำขอ (Request Type) -->
              <div class="card dar-card mb-4">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                  <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                    <span class="step-section-badge">1</span>
                    ประเภทคำขอ (Request Type)
                  </h5>
                  <span class="text-danger small fw-semibold">* จำเป็นต้องเลือก</span>
                </div>
                <div class="card-body pt-3">
                  <div class="row g-3">

                    <!-- Card 1: New Document -->
                    <div class="col-md-4">
                      <div class="dar-type-card" id="modalCardTypeNew">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                          <div class="icon-box" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;">
                            <i class="ti tabler-file-plus"></i>
                          </div>
                          <div class="check-circle" id="modalCheckTypeNew">
                            <i class="ti tabler-check"></i>
                          </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">New Document</h6>
                        <span class="badge mb-2"
                          style="background-color: rgba(255, 159, 67, 0.15); color: #d97706; font-weight: 600; font-size: 0.72rem;">ขึ้นทะเบียนใหม่</span>
                        <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">
                          สำหรับเอกสารฉบับใหม่ที่ยังไม่เคยมีรหัสในระบบ QMES</p>
                      </div>
                    </div>

                    <!-- Card 2: Revise Document -->
                    <div class="col-md-4">
                      <div class="dar-type-card" id="modalCardTypeRevise">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                          <div class="icon-box" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;">
                            <i class="ti tabler-file-pencil"></i>
                          </div>
                          <div class="check-circle" id="modalCheckTypeRevise">
                            <i class="ti tabler-check"></i>
                          </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Revise Document</h6>
                        <span class="badge mb-2"
                          style="background-color: rgba(255, 159, 67, 0.15); color: #d97706; font-weight: 600; font-size: 0.72rem;">แก้ไข
                          / ปรับปรุง</span>
                        <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">มีเอกสารเดิมในระบบ
                          ต้องการปรับแก้เนื้อหาหรือออก Rev. ใหม่</p>
                      </div>
                    </div>

                    <!-- Card 3: Cancel Document -->
                    <div class="col-md-4">
                      <div class="dar-type-card" id="modalCardTypeCancel">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                          <div class="icon-box" style="background: rgba(234, 84, 85, 0.12); color: #ea5455;">
                            <i class="ti tabler-file-x"></i>
                          </div>
                          <div class="check-circle" id="modalCheckTypeCancel">
                            <i class="ti tabler-check"></i>
                          </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Cancel Document</h6>
                        <span class="badge mb-2"
                          style="background-color: rgba(234, 84, 85, 0.15); color: #ea5455; font-weight: 600; font-size: 0.72rem;">ขอยกเลิกใช้งาน</span>
                        <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">ขอยกเลิกเอกสารเดิมที่ล้าสมัย
                          หรือยุติกระบวนการใช้งานแล้ว</p>
                      </div>
                    </div>

                  </div>

                  <!-- Existing Document Details for Revise or Cancel -->
                  <div id="modalExistingDocSection" class="mt-3 p-3 rounded-3 bg-light border border-dashed"
                    style="display: none;">
                    <div class="d-flex align-items-center mb-2">
                      <i class="ti tabler-file-search text-warning me-2 fs-5"></i>
                      <label class="form-label fw-bold mb-0 text-dark">
                        เอกสารเดิมที่ดำเนินการ
                      </label>
                    </div>
                    <div class="row g-3">
                      <div class="col-md-8">
                        <input type="text" class="form-control bg-white" id="modalExistingDocName" readonly
                          value="-">
                      </div>
                      <div class="col-md-4">
                        <div class="input-group">
                          <span class="input-group-text bg-white text-muted">Rev. ปัจจุบัน</span>
                          <input type="text" class="form-control bg-white" id="modalExistingDocRev" value="-"
                            readonly>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>

              <!-- 2. ข้อมูลเอกสาร (Document Information) -->
              <div class="card dar-card mb-4">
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
                      <label class="form-label fw-semibold">ชื่อเอกสาร (Document Name) <span
                          class="text-danger">*</span></label>
                      <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="ti tabler-file-description"></i></span>
                        <input type="text" id="modalDocName" class="form-control bg-white text-dark fw-medium"
                          readonly>
                      </div>
                    </div>

                    <!-- Document Type & Owner -->
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">ประเภทเอกสาร (Type) <span
                          class="text-danger">*</span></label>
                      <input type="text" id="modalDocType" class="form-control bg-white text-dark" readonly>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label fw-semibold">เจ้าของเอกสาร (Document Owner) <span
                          class="text-danger">*</span></label>
                      <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="ti tabler-user"></i></span>
                        <input type="text" id="modalDocOwner" class="form-control bg-light text-dark fw-medium"
                          readonly>
                      </div>
                    </div>

                    <!-- Department & Plant -->
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">แผนก (Department) <span class="text-danger">*</span></label>
                      <input type="text" id="modalDept" class="form-control bg-white text-dark" readonly>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label fw-semibold">โรงงาน / ไซต์ (Plant) <span
                          class="text-danger">*</span></label>
                      <input type="text" id="modalPlant" class="form-control bg-white text-dark" readonly>
                    </div>

                    <!-- Target Effective Date & Related QMS Code -->
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">วันที่ต้องการให้มีผล (Target Effective Date)</label>
                      <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="ti tabler-calendar"></i></span>
                        <input type="text" id="modalTargetDate" class="form-control bg-white text-dark" readonly>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label fw-semibold">เอกสารที่เกี่ยวข้อง (Related QMES Code)</label>
                      <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="ti tabler-link"></i></span>
                        <input type="text" id="modalRelatedCode" class="form-control bg-white text-dark" readonly>
                      </div>
                    </div>

                    <!-- Reason for Request -->
                    <div class="col-12">
                      <label class="form-label fw-semibold">เหตุผลและความจำเป็น (Reason for Request) <span
                          class="text-danger">*</span></label>
                      <textarea id="modalReason" class="form-control bg-white text-dark" rows="3" readonly></textarea>
                    </div>

                    <!-- Change Description -->
                    <div class="col-12" id="modalChangeDescWrapper">
                      <label class="form-label fw-semibold">รายละเอียดการเปลี่ยนแปลง (Change Description)</label>
                      <textarea id="modalChangeDesc" class="form-control bg-white text-dark" rows="2" readonly></textarea>
                    </div>

                  </div>
                </div>
              </div>

              <!-- 3. Upload ไฟล์เอกสาร (File Attachments) -->
              <div class="card dar-card mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                  <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                    <span class="step-section-badge">3</span>
                    Upload ไฟล์เอกสาร (File Attachments)
                  </h5>
                  <span class="badge"
                    style="background-color: #fff3e0; color: #ea580c; border: 1px solid #fed7aa; font-weight: 600; font-size: 0.75rem;">รองรับ
                    PDF, DOCX, XLSX</span>
                </div>
                <div class="card-body pt-3">
                  <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-white border">
                    <div class="d-flex align-items-center gap-3">
                      <div
                        class="avatar avatar-sm bg-label-danger rounded d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px; background-color: #ffe5e5; color: #ea5455;">
                        <i class="ti tabler-file-type-pdf fs-3"></i>
                      </div>
                      <div>
                        <h6 class="mb-0 fw-bold text-dark fs-7" id="modalFileName">Procedure_Document_Control_v3.pdf
                        </h6>
                        <small class="text-muted" id="modalFileSize">ขนาด 2.4 MB &bull; พร้อมอัปโหลด</small>
                      </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <span class="badge" style="background-color: #e8fadf; color: #28c76f; font-weight: 600;"><i
                          class="ti tabler-check me-1"></i>แนบไฟล์สมบูรณ์</span>
                    </div>
                  </div>
                </div>
              </div>

            </div>

            <!-- RIGHT COLUMN (col-lg-4): Guidelines & Workflow Timeline -->
            <div class="col-lg-4">

              <!-- Card 1: ข้อมูลและเงื่อนไขการส่งคำขอ -->
              <div class="card dar-card mb-4">
                <div class="card-header py-3">
                  <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
                    <i class="ti tabler-info-circle me-2 text-info fs-5"></i>
                    ข้อมูลและเงื่อนไขการส่งคำขอ
                  </h6>
                </div>
                <div class="card-body pt-3">
                  <!-- DAR Auto-Run Alert (Yellow) -->
                  <div class="alert mb-3 p-3 d-flex align-items-start gap-2"
                    style="background-color: #fff9db; border: 1px solid #ffe066; color: #856404; border-radius: 8px;">
                    <i class="ti tabler-clock-record fs-4 mt-1 text-warning"></i>
                    <div class="small lh-base">
                      <strong>DAR Number:</strong> <span class="badge bg-primary font-monospace fs-7"
                        id="modalDarNoAlert">26/0004</span> ได้รับการรันเลขอัตโนมัติและบันทึกในระบบเรียบร้อยแล้ว
                    </div>
                  </div>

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

              <!-- Card 2: ขั้นตอนการอนุมัติ (Workflow 6 ขั้นตอน) -->
              <div class="card dar-card">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                  <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
                    <i class="ti tabler-git-branch me-2 text-warning fs-5"></i>
                    ขั้นตอนการอนุมัติ (Workflow)
                  </h6>
                  <small class="text-muted fs-8">6 ขั้นตอน</small>
                </div>
                <div class="card-body pt-3">
                  <ul class="workflow-timeline" id="modalWorkflowTimeline">
                    <!-- Populated dynamically by JS with Approvers, Timestamp & Comments -->
                  </ul>
                </div>
              </div>

            </div>

          </div>

        </div>

        <!-- Modal Footer -->
        <div class="modal-footer review-modal-footer bg-white d-flex justify-content-between">
          <div>
            <span class="badge bg-light text-dark border p-2 fs-7">
              <i class="ti tabler-shield-check text-success me-1"></i>สถานะปัจจุบัน:
              <strong id="modalBottomStatus" class="text-primary">-</strong>
            </span>
          </div>
          <button type="button" class="btn btn-outline-danger px-4" data-bs-dismiss="modal">
            <i class="ti tabler-x me-1"></i>ปิดหน้าต่าง
          </button>
        </div>

      </div>
    </div>
  </div>

@endsection

@section('page-script')
  <script>
    function showFrontWorkflowModal(record) {
      if (!record) return;

      // Header info
      document.getElementById('modalDarNoHeader').innerText = record.dar_no || '-';
      document.getElementById('modalDarNoAlert').innerText = record.dar_no || '-';

      const statusText = record.status_label || record.status || 'รอเจ้าหน้าที่ DI ตรวจสอบ';
      document.getElementById('modalStatusBadgeHeader').innerText = statusText;
      document.getElementById('modalStatusBadgeHeader').className = 'badge bg-' + (record.status_badge || 'warning') +
        ' text-dark';
      document.getElementById('modalBottomStatus').innerText = statusText;

      // 1. Highlight Request Type (New, Revise, Cancel)
      const cardNew = document.getElementById('modalCardTypeNew');
      const cardRevise = document.getElementById('modalCardTypeRevise');
      const cardCancel = document.getElementById('modalCardTypeCancel');
      const existingDocSection = document.getElementById('modalExistingDocSection');

      // Reset styles
      [cardNew, cardRevise, cardCancel].forEach(card => {
        card.className = 'dar-type-card';
      });

      const actionType = (record.action_type || '').toLowerCase();
      if (actionType.includes('revise') || actionType.includes('แก้ไข') || actionType.includes('เปลี่ยนแปลง')) {
        cardRevise.className = 'dar-type-card card-selected-revise';
        existingDocSection.style.display = 'block';
        document.getElementById('modalExistingDocName').value = (record.doc_code || '') + ' : ' + (record.doc_name || '');
        document.getElementById('modalExistingDocRev').value = 'Rev.' + (record.rev_no || '01');
      } else if (actionType.includes('cancel') || actionType.includes('ยกเลิก') || actionType.includes('ทำลาย')) {
        cardCancel.className = 'dar-type-card card-selected-cancel';
        existingDocSection.style.display = 'block';
        document.getElementById('modalExistingDocName').value = (record.doc_code || '') + ' : ' + (record.doc_name || '');
        document.getElementById('modalExistingDocRev').value = 'Rev.' + (record.rev_no || '00');
      } else {
        // Default: New Document
        cardNew.className = 'dar-type-card card-selected-new';
        existingDocSection.style.display = 'none';
      }

      // 2. Document Information Fields
      document.getElementById('modalDocName').value = record.doc_name || '-';
      document.getElementById('modalDocType').value = record.doc_type || '-';
      document.getElementById('modalDocOwner').value = record.requester_name || 'กิตติพัฒน์ มานุช';
      document.getElementById('modalDept').value = record.department || '-';
      document.getElementById('modalPlant').value = record.plant || 'All Factories (ทุกโรงงาน)';
      document.getElementById('modalTargetDate').value = record.target_effective_date || '-';
      document.getElementById('modalRelatedCode').value = record.doc_code || '-';
      document.getElementById('modalReason').value = record.remark || 'ไม่มีการระบุ';

      // Change Description
      const changeDesc = record.change_description;
      const changeWrapper = document.getElementById('modalChangeDescWrapper');
      if (changeDesc && changeDesc.trim() !== '') {
        changeWrapper.style.display = 'block';
        document.getElementById('modalChangeDesc').value = changeDesc;
      } else {
        changeWrapper.style.display = 'none';
      }

      // 3. File Attachments
      document.getElementById('modalFileName').innerText = record.file_name || 'document_attachment.pdf';
      document.getElementById('modalFileSize').innerText = 'ขนาด ' + (record.file_size || '1.8 MB') + ' • พร้อมอัปโหลด';

      // 4. Workflow Timeline (6 Steps with Approver & Timestamp)
      const timelineContainer = document.getElementById('modalWorkflowTimeline');
      const history = record.workflow_history || [];

      // Fallback 6 steps if not present
      let stepsToRender = history;
      if (!stepsToRender || stepsToRender.length === 0) {
        stepsToRender = [{
            step_name: '1. Originator (ผู้ขอ)',
            title: 'ผู้ยื่นคำขอขึ้นทะเบียน',
            approver_name: record.requester_name || 'กิตติพัฒน์ มานุช',
            approver_role: 'ผู้จัดทำเอกสาร (Originator)',
            timestamp: (record.created_at || '21/10/2026') + ' น.',
            status: 'Done',
            comment: 'กรอกข้อมูลและแนบไฟล์เพื่อส่งคำขอ'
          },
          {
            step_name: '2. HA Review',
            title: 'เจ้าหน้าที่ควบคุมเอกสาร (DI / DCC)',
            approver_name: 'คุณทัศนีย์ น้อยบัว',
            approver_role: 'Document Controller (DCC / DI)',
            timestamp: 'กำลังดำเนินการ',
            status: 'In Progress',
            comment: 'ตรวจสอบความถูกต้องและรูปแบบเอกสาร'
          },
          {
            step_name: '3. QMR Approval',
            title: 'ตัวแทนฝ่ายบริหารคุณภาพ (QMR)',
            approver_name: 'คุณกัลยา พูลศิริ / คุณกิตติพัฒน์ มานุช',
            approver_role: 'Quality Management Representative (QMR)',
            timestamp: '-',
            status: 'Pending',
            comment: 'พิจารณาอนุมัติตามระบบบริหารคุณภาพ'
          },
          {
            step_name: '4. CEO Approval',
            title: 'ประธานเจ้าหน้าที่บริหาร (CEO)',
            approver_name: 'คุณธวัชชัย วรวงศ์',
            approver_role: 'Chief Executive Officer (CEO)',
            timestamp: '-',
            status: 'Pending',
            comment: 'อนุมัติขั้นสุดท้ายสำหรับการบังคับใช้'
          },
          {
            step_name: '5. QMES Code & Publish',
            title: 'ออกรหัสเอกสารและเผยแพร่',
            approver_name: 'ระบบควบคุมเอกสาร QMES',
            approver_role: 'Document Center System',
            timestamp: '-',
            status: 'Pending',
            comment: 'สร้างรหัสเอกสารอัตโนมัติและเผยแพร่'
          },
          {
            step_name: '6. แจกจ่าย & รับทราบ',
            title: 'แจกจ่ายและลงนามรับทราบ',
            approver_name: 'หัวหน้าแผนกและผู้เกี่ยวข้อง',
            approver_role: 'Department Head / Custodian',
            timestamp: '-',
            status: 'Pending',
            comment: 'ส่งมอบให้แผนกที่เกี่ยวข้องลงนามรับทราบ'
          }
        ];
      }

      let timelineHtml = '';

      stepsToRender.forEach((step, idx) => {
        let itemClass = '';
        let badgeHtml = '';

        if (step.status === 'Done') {
          itemClass = 'step-done';
          badgeHtml =
            '<span class="badge" style="background-color: #28c76f; color: #fff; font-size: 0.65rem;">อนุมัติแล้ว</span>';
        } else if (step.status === 'In Progress') {
          itemClass = 'step-active';
          badgeHtml =
            '<span class="badge" style="background-color: #f59e0b; color: #fff; font-size: 0.65rem;">กำลังทำรายการ</span>';
        } else {
          badgeHtml =
            '<span class="badge" style="background-color: #e2e8f0; color: #64748b; font-size: 0.65rem;">รอดำเนินการ</span>';
        }

        const stepTitle = step.step_name || (step.step + ': ' + step.title);
        const approverName = step.approver_name || step.actor || 'รอการมอบหมาย';
        const approverRole = step.approver_role || '';
        const timestamp = step.timestamp || '-';
        const comment = step.comment || step.action || '';

        timelineHtml += `
        <li class="workflow-item ${itemClass}">
          <span class="workflow-point"></span>
          <div class="workflow-content">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <h6 class="fw-bold mb-0 ${step.status === 'In Progress' ? 'text-warning' : (step.status === 'Done' ? 'text-success' : 'text-dark')}">
                ${stepTitle}
              </h6>
              ${badgeHtml}
            </div>

            <!-- ใครอนุมัติ & เมื่อไหร่ -->
            <div class="mt-1 small" style="font-size: 0.78rem;">
              <div class="d-flex align-items-center text-dark">
                <i class="ti tabler-user me-1 text-primary"></i>
                <span><strong>ผู้อนุมัติ:</strong> ${approverName} ${approverRole ? '<span class="text-muted">(' + approverRole + ')</span>' : ''}</span>
              </div>
              <div class="d-flex align-items-center text-muted mt-0_5">
                <i class="ti tabler-calendar-time me-1 text-warning"></i>
                <span><strong>เมื่อ:</strong> ${timestamp}</span>
              </div>
              ${comment ? `
                  <div class="text-secondary mt-1 ps-2 border-start border-2 border-secondary border-opacity-50" style="font-size: 0.75rem;">
                    ${comment}
                  </div>
                ` : ''}
            </div>
          </div>
        </li>
      `;
      });

      timelineContainer.innerHTML = timelineHtml;

      const modal = new bootstrap.Modal(document.getElementById('frontWorkflowModal'));
      modal.show();
    }
  </script>
@endsection
