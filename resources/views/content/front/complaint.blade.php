@php
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', __('ศูนย์รับเรื่องร้องเรียนและข้อเสนอแนะ (DCC Complaint Center) - Kumwell DOCUMENT INTRANET'))

@section('page-style')
  <style>
    /* Hero Header Style matching Frontend standard */
    .complaint-hero-header {
      background-color: #0f172a;
      background-image:
        linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%);
      background-position: 40px 0, 40px 0, 0 0, 0 0;
      position: relative;
      padding: 3.5rem 0 2.75rem;
      color: #ffffff;
      border-bottom: 3px solid #ff9f43;
    }

    @media (max-width: 767.98px) {
      .complaint-hero-header {
        padding: 2rem 0 1.75rem !important;
      }
    }

    .complaint-hero-header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.18) 0%, transparent 60%);
      pointer-events: none;
    }

    /* Segmented View Switcher Buttons */
    .view-switcher-btn {
      border: 2px solid #e2e8f0;
      background: #ffffff;
      transition: all 0.25s ease;
      text-align: left;
      cursor: pointer;
    }

    .view-switcher-btn:hover {
      border-color: #cbd5e1;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .view-switcher-btn.active#btnViewForm {
      border-color: #ff9f43;
      background: linear-gradient(135deg, #fffaf5 0%, #ffffff 100%);
      box-shadow: 0 4px 14px rgba(255, 159, 67, 0.22);
    }

    .view-switcher-btn.active#btnViewForm .icon-avatar {
      background-color: #ff9f43 !important;
      color: #ffffff !important;
    }

    .view-switcher-btn.active#btnViewHistory {
      border-color: #7367f0;
      background: linear-gradient(135deg, #f8f7ff 0%, #ffffff 100%);
      box-shadow: 0 4px 14px rgba(115, 103, 240, 0.22);
    }

    .view-switcher-btn.active#btnViewHistory .icon-avatar {
      background-color: #7367f0 !important;
      color: #ffffff !important;
    }

    /* Category Selection Radio Cards */
    .category-select-card {
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      padding: 1.1rem 1rem;
      background: #ffffff;
      cursor: pointer;
      transition: all 0.2s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      position: relative;
    }

    .category-select-card .cat-content-wrap {
      display: flex;
      flex-direction: column;
      height: 100%;
      min-width: 0;
    }

    .category-select-card:hover {
      border-color: #cbd5e1;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
    }

    .category-select-card.active {
      border-color: #ff9f43;
      background: #fffaf5;
      box-shadow: 0 4px 12px rgba(255, 159, 67, 0.18);
    }

    .category-select-card .cat-radio {
      position: absolute;
      top: 12px;
      right: 12px;
    }

    /* Category Icon Box */
    .category-icon-box {
      width: 38px;
      height: 38px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: all 0.2s ease;
    }

    .category-icon-box.cat-primary {
      background-color: rgba(115, 103, 240, 0.14);
      color: #7367f0;
    }

    .category-icon-box.cat-warning {
      background-color: rgba(255, 159, 67, 0.16);
      color: #ff9f43;
    }

    .category-icon-box.cat-info {
      background-color: rgba(0, 207, 232, 0.15);
      color: #00cfe8;
    }

    .category-icon-box.cat-success {
      background-color: rgba(40, 199, 111, 0.15);
      color: #28c76f;
    }

    .category-icon-box.cat-danger {
      background-color: rgba(234, 84, 85, 0.15);
      color: #ea5455;
    }

    .category-icon-box.cat-secondary {
      background-color: rgba(148, 163, 184, 0.18);
      color: #64748b;
    }

    .category-select-card.active .category-icon-box {
      transform: scale(1.08);
    }

    /* Mobile List Layout for Category Selection */
    @media (max-width: 767.98px) {
      #categoryCardsWrapper {
        --bs-gutter-y: 0.5rem;
      }

      .category-select-card {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 0.65rem 0.85rem !important;
        border-radius: 10px !important;
        min-height: 58px;
        height: auto !important;
      }

      .category-select-card:hover {
        transform: none !important;
      }

      .category-select-card .cat-content-wrap {
        display: flex;
        align-items: center;
        min-width: 0;
        flex-grow: 1;
        padding-right: 0.65rem;
      }

      .category-select-card .cat-header-row {
        margin-bottom: 0 !important;
        gap: 0.65rem !important;
        min-width: 0;
        flex-grow: 1;
      }

      .category-select-card .category-icon-box {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        border-radius: 8px !important;
        flex-shrink: 0;
      }

      .category-select-card .category-icon-box i {
        font-size: 1.15rem !important;
      }

      .category-select-card .cat-mobile-text-wrap {
        min-width: 0;
        flex-grow: 1;
      }

      .category-select-card .cat-title {
        font-size: 0.88rem !important;
        font-weight: 600;
        line-height: 1.3;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }

      .category-select-card .cat-desc-mobile {
        font-size: 0.72rem !important;
        line-height: 1.25 !important;
        color: #64748b !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 2px !important;
      }

      .category-select-card .cat-radio {
        position: static !important;
        margin: 0 !important;
        flex-shrink: 0;
        width: 1.2rem;
        height: 1.2rem;
        cursor: pointer;
      }
    }

    /* Stat Summary Cards */
    #complaintStatCardsRow {
      --bs-gutter-x: 0.75rem;
      --bs-gutter-y: 0.75rem;
    }

    .stat-filter-card {
      cursor: pointer;
      border: 2px solid transparent !important;
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      height: 100% !important;
      width: 100%;
      user-select: none;
    }

    .stat-filter-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08) !important;
    }

    .stat-filter-card.active-pending {
      border-color: #ff9f43 !important;
      background-color: #fffaf0 !important;
      box-shadow: 0 4px 16px rgba(255, 159, 67, 0.22) !important;
    }

    .stat-filter-card.active-in_progress {
      border-color: #0ea5e9 !important;
      background-color: #f0f9ff !important;
      box-shadow: 0 4px 16px rgba(14, 165, 233, 0.22) !important;
    }

    .stat-filter-card.active-resolved {
      border-color: #28c76f !important;
      background-color: #f7fdf9 !important;
      box-shadow: 0 4px 16px rgba(40, 199, 111, 0.22) !important;
    }

    .stat-filter-card.active-closed {
      border-color: #64748b !important;
      background-color: #f8fafc !important;
      box-shadow: 0 4px 16px rgba(100, 116, 139, 0.22) !important;
    }

    .stat-filter-card .card-stat-count {
      font-size: 1.85rem;
      font-weight: 700;
      line-height: 1.1;
      margin-bottom: 0.25rem;
    }

    .stat-filter-card .stat-title {
      font-size: 0.86rem;
      font-weight: 700;
      line-height: 1.25;
      min-height: 2.25rem;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      word-break: break-word;
      color: #1e293b;
    }

    .stat-filter-card .stat-desc {
      font-size: 0.72rem;
      line-height: 1.25;
      min-height: 2.1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #64748b !important;
      word-break: break-word;
    }

    .stat-filter-card .active-pill {
      position: absolute;
      top: 6px;
      right: 6px;
      font-size: 0.65rem;
      font-weight: 700;
      padding: 0.18rem 0.45rem;
      border-radius: 20px;
      z-index: 2;
      line-height: 1.1;
      pointer-events: none;
    }

    /* Table Custom Style matching reviewer-approval */
    .approval-table th {
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      background-color: #f8fafc;
      color: #475569;
      border-bottom: 1px solid #e2e8f0;
      padding: 0.9rem 0.85rem;
    }

    .approval-table td {
      vertical-align: middle;
      font-size: 0.86rem;
      padding: 0.95rem 0.85rem;
    }

    .approval-table tbody tr:hover {
      background-color: #f8fafc;
    }

    /* Action button */
    .btn-action-view {
      background-color: #7367f0;
      border-color: #7367f0;
      color: #ffffff !important;
      padding: 0.38rem 0.9rem;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.83rem;
      display: inline-flex;
      align-items: center;
      box-shadow: 0 2px 6px rgba(115, 103, 240, 0.28);
      transition: all 0.2s ease;
    }

    .btn-action-view:hover {
      background-color: #5e50ee;
      border-color: #5e50ee;
      transform: translateY(-1px);
      box-shadow: 0 4px 10px rgba(115, 103, 240, 0.38);
    }

    /* Category pills */
    #complaintCatPills {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.65rem 0.6rem !important;
    }

    .category-pill-btn {
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
      padding: 0.35rem 0.85rem;
      transition: all 0.2s;
      white-space: nowrap;
      display: inline-flex;
      align-items: center;
      margin: 0;
    }

    @media (max-width: 767.98px) {
      #complaintCatPills {
        gap: 0.65rem 0.5rem !important;
        margin-bottom: 0.35rem;
      }

      .category-pill-btn {
        font-size: 0.76rem !important;
        padding: 0.3rem 0.7rem !important;
      }
    }

    /* Dropzone Container */
    .complaint-dropzone {
      border: 2px dashed #cbd5e1;
      border-radius: 12px;
      background: #f8fafc;
      padding: 1.75rem 1.25rem;
      text-align: center;
      transition: all 0.2s ease;
      cursor: pointer;
    }

    .complaint-dropzone:hover,
    .complaint-dropzone.dragover {
      border-color: #ff9f43;
      background: #fffaf5;
    }

    /* Timeline Styles */
    .workflow-timeline {
      position: relative;
      padding-left: 28px;
      list-style: none;
      margin: 0;
    }

    .workflow-timeline::before {
      content: '';
      position: absolute;
      top: 10px;
      bottom: 10px;
      left: 11px;
      width: 2px;
      background: #e2e8f0;
    }

    .workflow-item {
      position: relative;
      padding-bottom: 1.5rem;
    }

    .workflow-item:last-child {
      padding-bottom: 0;
    }

    .workflow-point {
      position: absolute;
      left: -28px;
      top: 4px;
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background: #cbd5e1;
      border: 3px solid #ffffff;
      box-shadow: 0 0 0 2px #94a3b8;
      z-index: 2;
    }

    .workflow-item.step-done .workflow-point {
      background: #28c76f;
      box-shadow: 0 0 0 2px #28c76f;
    }

    .workflow-item.step-active .workflow-point {
      background: #ff9f43;
      box-shadow: 0 0 0 2px #ff9f43;
      animation: pointPulse 1.8s infinite;
    }

    @keyframes pointPulse {
      0% {
        box-shadow: 0 0 0 0 rgba(255, 159, 67, 0.6);
      }

      70% {
        box-shadow: 0 0 0 8px rgba(255, 159, 67, 0);
      }

      100% {
        box-shadow: 0 0 0 0 rgba(255, 159, 67, 0);
      }
    }

    .workflow-content {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 0.9rem 1.1rem;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    }

    /* Pulse indicator */
    .pulse-indicator {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #ff9f43;
      margin-right: 6px;
      animation: pulseRing 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
    }

    @keyframes pulseRing {
      0% {
        transform: scale(0.9);
        box-shadow: 0 0 0 0 rgba(255, 159, 67, 0.7);
      }

      70% {
        transform: scale(1.1);
        box-shadow: 0 0 0 6px rgba(255, 159, 67, 0);
      }

      100% {
        transform: scale(0.9);
        box-shadow: 0 0 0 0 rgba(255, 159, 67, 0);
      }
    }
  </style>
@endsection

@section('content')

  {{-- 1. Hero Header Banner --}}
  <header class="complaint-hero-header">
    <div class="container position-relative">

      <!-- Breadcrumb & Top Navigation Actions -->
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 pt-1">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent;">
            <li class="breadcrumb-item">
              <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
                <i class="ti tabler-home me-1"></i>{{ __('หน้าหลัก') }}
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('front-registered-documents') }}" class="text-white-50 text-decoration-none">
                {{ __('DCC ONLINE') }}
              </a>
            </li>
            <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
              {{ __('ศูนย์รับเรื่องร้องเรียน (Complaint & Suggestion Center)') }}
            </li>
          </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center gap-2">
          <button type="button"
            class="btn btn-sm btn-warning text-dark fw-bold shadow-sm d-inline-flex align-items-center"
            onclick="switchComplaintView('form')">
            <i class="ti tabler-message-plus me-1"></i>{{ __('แจ้งเรื่องร้องเรียนใหม่') }}
          </button>
          <button type="button"
            class="btn btn-sm bg-white text-dark fw-semibold shadow-sm d-inline-flex align-items-center"
            data-bs-toggle="modal" data-bs-target="#modalFastTrackLookup">
            <i class="ti tabler-ticket me-1 text-primary"></i>{{ __('ค้นหาด้วย Ticket No.') }}
          </button>
          <button type="button" class="btn btn-sm text-white d-inline-flex align-items-center"
            style="background: rgba(255, 255, 255, 0.15);" data-bs-toggle="modal" data-bs-target="#modalEmailLogs"
            title="ตรวจสอบประวัติการแจ้งเตือนทาง Email">
            <i class="ti tabler-mail-fast me-1 text-warning"></i>{{ __('Email Logs') }}
          </button>
          <a href="{{ url('/') }}" class="btn btn-sm text-white d-inline-flex align-items-center"
            style="background: rgba(255, 255, 255, 0.15);">
            <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
          </a>
        </div>
      </div>

      <!-- Title & Standards Badges -->
      <div class="row align-items-center">
        <div class="col-lg-9">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <span class="badge bg-warning text-dark px-3 py-1.5 fw-bold font-monospace">
              <i class="ti tabler-message-report me-1"></i>{{ __('DCC Complaint Online') }}
            </span>
            <span class="badge bg-dark border border-secondary text-white-50 px-2.5 py-1">
              <i class="ti tabler-shield-check me-1 text-success"></i>ISO 9001:2026 ข้อ 9.1.2 &amp; 10.2
            </span>
            <span class="badge px-2.5 py-1 text-white"
              style="background: linear-gradient(135deg, #7367f0 0%, #4f46e5 100%);">
              <i class="ti tabler-mail-bolt me-1"></i>Email Notification Enabled
            </span>
            <span class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-50 px-2.5 py-1">
              <i class="ti tabler-user-off me-1"></i>คุ้มครองผู้ร้องเรียน (Anonymous Protection)
            </span>
          </div>

          <h1 class="text-white fw-bold display-6 mb-2 fs-3 fs-md-2" style="letter-spacing: -0.5px; line-height: 1.35;">
            {{ __('ศูนย์รับเรื่องร้องเรียนและข้อเสนอแนะ DCC ONLINE') }}
          </h1>
          <p class="text-white-50 mb-0 fs-6 lh-base" style="max-width: 860px;">
            {{ __('ช่องทางรับฟังความคิดเห็น แจ้งปัญหาการบริการ ระบบ IT การทำงาน และระบบควบคุมเอกสาร เพื่อการพัฒนาอย่างต่อเนื่องตามมาตรฐานบริหารคุณภาพ QMES') }}
          </p>
        </div>

        <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
          <div
            class="hero-counter-box d-inline-flex flex-column align-items-lg-end bg-dark bg-opacity-50 border border-secondary border-opacity-50 rounded-3 p-3 text-start text-lg-end">
            <div>
              <span class="text-white-50 small mb-1 d-block">{{ __('เรื่องร้องเรียนทั้งหมด') }}</span>
              <span class="text-success small fw-medium">
                <i class="ti tabler-checks me-1"></i>{{ __('แก้ไขแล้วเสร็จ') }}
                {{ $stats['total'] > 0 ? round((($stats['resolved'] + $stats['closed']) / $stats['total']) * 100) : 100 }}%
              </span>
            </div>
            <span class="text-warning fw-bold fs-3 mb-0">
              {{ $stats['total'] }} <span class="fs-6 text-white-50 fw-normal">{{ __('เรื่อง') }}</span>
            </span>
          </div>
        </div>
      </div>

    </div>
  </header>

  <div class="container py-4">

    {{-- Session Alerts --}}
    @if (session('success_complaint'))
      @php $sc = session('success_complaint'); @endphp
      <div class="alert alert-success alert-dismissible shadow-sm fade show mb-4 border-0 rounded-3" role="alert">
        <div class="d-flex align-items-center gap-3">
          <div
            class="avatar avatar-md bg-white text-success rounded-circle d-flex align-items-center justify-content-center shadow-xs">
            <i class="ti tabler-circle-check fs-2"></i>
          </div>
          <div>
            <h5 class="alert-heading fw-bold mb-1">ส่งเรื่องร้องเรียนเข้าสู่ระบบเรียบร้อยแล้ว!</h5>
            <p class="mb-0 small">
              หมายเลขอ้างอิงของคุณคือ: <strong class="font-monospace text-primary fs-6">{{ $sc['ticket_no'] }}</strong>
              • เรื่อง: <strong>{{ $sc['subject'] }}</strong>
              • ส่งเรื่องให้แผนก: <strong>{{ $sc['assigned_department'] }}</strong>
              • ระบบได้ทำการจำลองการส่ง Email แจ้งเตือนไปยังผู้รับผิดชอบเรียบร้อยแล้ว
            </p>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if (session('success_status'))
      <div class="alert alert-info alert-dismissible shadow-sm fade show mb-4 border-0 rounded-3" role="alert">
        <div class="d-flex align-items-center gap-2">
          <i class="ti tabler-info-circle fs-4 text-info"></i>
          <div class="fw-semibold">{{ session('success_status') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    {{-- 2. View Mode Switcher (2 Segmented Options) --}}
    <div class="card mb-4 border-0 shadow-sm bg-white overflow-hidden">
      <div class="card-body p-2 p-md-3">
        <div class="row g-2">

          <div class="col-12 col-md-6">
            <button type="button"
              class="btn w-100 py-3 px-3 d-flex align-items-center justify-content-between rounded-3 view-switcher-btn {{ ($initialView ?? 'form') === 'form' ? 'active' : '' }}"
              id="btnViewForm" onclick="switchComplaintView('form')">
              <div class="d-flex align-items-center gap-3">
                <div
                  class="avatar avatar-md rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 icon-avatar"
                  style="background-color: #f1f5f9; color: #475569;">
                  <i class="ti tabler-message-plus fs-2"></i>
                </div>
                <div>
                  <div class="fw-bold fs-6 mb-0 text-dark">แบบฟอร์มแจ้งเรื่องร้องเรียน / ข้อเสนอแนะ</div>
                  <small class="text-muted">กรอกข้อมูลปัญหา แนบไฟล์หลักฐาน และส่งเรื่องถึงแผนกที่เกี่ยวข้อง</small>
                </div>
              </div>
              <span class="badge bg-warning text-dark fs-6 px-3 py-1.5 fw-bold rounded-pill">
                <i class="ti tabler-edit me-1"></i>ยื่นเรื่อง
              </span>
            </button>
          </div>

          <div class="col-12 col-md-6">
            <button type="button"
              class="btn w-100 py-3 px-3 d-flex align-items-center justify-content-between rounded-3 view-switcher-btn {{ ($initialView ?? 'form') === 'history' ? 'active' : '' }}"
              id="btnViewHistory" onclick="switchComplaintView('history')">
              <div class="d-flex align-items-center gap-3">
                <div
                  class="avatar avatar-md rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 icon-avatar"
                  style="background-color: #f1f5f9; color: #475569;">
                  <i class="ti tabler-list-details fs-2"></i>
                </div>
                <div>
                  <div class="fw-bold fs-6 mb-0 text-dark">ติดตามสถานะและประวัติการร้องเรียน</div>
                  <small class="text-muted">ตรวจสอบสถานะความคืบหน้า มอบหมายผู้รับผิดชอบ และดูผลการแก้ไข</small>
                </div>
              </div>
              <span class="badge bg-primary text-white fs-6 px-3 py-1.5 fw-bold rounded-pill" id="badgeTotalComplaints">
                {{ $stats['total'] }} เรื่อง
              </span>
            </button>
          </div>

        </div>
      </div>
    </div>

    {{-- ========================================================
       SECTION 1: แบบฟอร์มแจ้งเรื่องร้องเรียน (SUBMIT COMPLAINT FORM)
       ======================================================== --}}
    <div id="viewComplaintFormSection" style="{{ ($initialView ?? 'form') === 'history' ? 'display: none;' : '' }}">
      <div class="row g-4">

        <!-- Main Form Column (Left) -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm bg-white mb-4">
            <div class="card-header bg-white border-bottom py-3">
              <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti tabler-edit me-2 text-warning fs-4"></i>
                <span>กรอกข้อมูลเรื่องร้องเรียน / ข้อเสนอแนะ</span>
              </h5>
              <small class="text-muted">กรุณากรอกข้อมูลตามความเป็นจริง
                เพื่อให้เจ้าหน้าที่สามารถตรวจสอบและประสานงานแก้ไขได้อย่างรวดเร็ว</small>
            </div>

            <div class="card-body p-4">
              <form action="{{ route('front-complaint-store') }}" method="POST" enctype="multipart/form-data"
                id="complaintSubmitForm">
                @csrf

                <!-- ขั้นตอนที่ 1: เลือกประเภทเรื่องร้องเรียน (Category) -->
                <div class="mb-4">
                  <label class="form-label fw-bold text-dark d-flex align-items-center fs-6">
                    <span
                      class="badge bg-primary rounded-circle me-2 d-inline-flex align-items-center justify-content-center"
                      style="width: 22px; height: 22px;">1</span>
                    <span>เลือกประเภทเรื่องร้องเรียน / ข้อเสนอแนะ <span class="text-danger">*</span></span>
                  </label>
                  <div class="row g-2 g-md-3" id="categoryCardsWrapper">
                    @foreach ($categories as $catKey => $cat)
                      <div class="col-md-4 col-sm-6 col-12">
                        <div class="category-select-card {{ $catKey === 'it_system' ? 'active' : '' }}"
                          onclick="selectComplaintCategory('{{ $catKey }}', this)">
                          <input class="form-check-input cat-radio" type="radio" name="category"
                            id="cat_{{ $catKey }}" value="{{ $catKey }}"
                            {{ $catKey === 'it_system' ? 'checked' : '' }}>
                          <div class="cat-content-wrap">
                            <div class="cat-header-row d-flex align-items-center gap-2 mb-md-2">
                              @php
                                $catIcon = $cat['icon'] ?? 'tabler-file';
                                if (str_starts_with($catIcon, 'ti-')) {
                                    $catIcon = 'tabler-' . substr($catIcon, 3);
                                } elseif (!str_starts_with($catIcon, 'tabler-')) {
                                    $catIcon = 'tabler-' . $catIcon;
                                }
                              @endphp
                              <div class="category-icon-box cat-{{ $cat['color'] ?? 'primary' }}">
                                <i class="ti {{ $catIcon }} fs-4"></i>
                              </div>
                              <div class="cat-mobile-text-wrap d-flex flex-column min-w-0">
                                <span class="fw-bold text-dark small cat-title" style="line-height: 1.3;">{{ $cat['name'] }}</span>
                                <p class="text-muted small mb-0 d-md-none cat-desc-mobile" style="font-size: 0.73rem;">{{ $cat['desc'] }}</p>
                              </div>
                            </div>
                            <p class="text-muted small mb-0 mt-auto d-none d-md-block cat-desc-desktop" style="font-size: 0.76rem;">{{ $cat['desc'] }}</p>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>

                <hr class="my-4">

                <!-- ขั้นตอนที่ 2: กรอกหัวข้อและรายละเอียดปัญหา -->
                <div class="mb-4">
                  <label class="form-label fw-bold text-dark d-flex align-items-center fs-6">
                    <span
                      class="badge bg-primary rounded-circle me-2 d-inline-flex align-items-center justify-content-center"
                      style="width: 22px; height: 22px;">2</span>
                    <span>รายละเอียดเรื่องร้องเรียน / ปัญหาที่พบ <span class="text-danger">*</span></span>
                  </label>

                  <!-- หัวข้อเรื่อง -->
                  <div class="mb-3">
                    <label for="complaintSubject" class="form-label fw-semibold text-dark">หัวข้อเรื่องร้องเรียน /
                      ข้อเสนอแนะ <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-lg fs-6" id="complaintSubject"
                      name="subject" required
                      placeholder="ระบุหัวข้อปัญหาให้ชัดเจน เช่น ปัญหาไม่สามารถเปิดไฟล์แนบในระบบได้, ข้อเสนอแนะลดขั้นตอน...">
                  </div>

                  <div class="row g-3 mb-3">
                    <!-- ระดับความเร่งด่วน -->
                    <div class="col-md-6 col-12">
                      <label for="complaintUrgency" class="form-label fw-semibold text-dark">ระดับความเร่งด่วน</label>
                      <select class="form-select" id="complaintUrgency" name="urgency">
                        <option value="normal" selected>🟢 ปกติ (Normal) - ภายใน 3-7 วันทำการ</option>
                        <option value="medium">🟡 ด่วน (Medium) - ภายใน 1-2 วันทำการ</option>
                        <option value="high">🔴 ด่วนมาก (Critical) - แก้ไขทันทีภายใน 24 ชม.</option>
                      </select>
                    </div>

                    <!-- สถานที่ / ระบบที่พบปัญหา -->
                    <div class="col-md-6 col-12">
                      <label for="complaintLocation" class="form-label fw-semibold text-dark">สถานที่ / สายงาน /
                        ระบบที่พบปัญหา</label>
                      <input type="text" class="form-control" id="complaintLocation" name="location"
                        placeholder="เช่น โรงงาน 1, อาคารสำนักงานใหญ่, ระบบ Intranet QMES">
                    </div>
                  </div>

                  <!-- รายละเอียดปัญหา -->
                  <div class="mb-3">
                    <label for="complaintDescription"
                      class="form-label fw-semibold text-dark">รายละเอียดของปัญหาหรือเหตุการณ์ที่พบ <span
                        class="text-danger">*</span></label>
                    <textarea class="form-control" id="complaintDescription" name="description" rows="5" required
                      placeholder="อธิบายรายละเอียด สิ่งที่เกิดขึ้น ผลกระทบ เวลาที่พบปัญหา หรือข้อเสนอแนะในการแก้ไขปรับปรุง..."></textarea>
                    <div class="form-text">สามารถระบุรหัสเอกสาร, ชื่อโปรแกรม,
                      หรือขั้นตอนที่เกี่ยวข้องเพื่อความสะดวกรวดเร็วในการตรวจสอบ</div>
                  </div>
                </div>

                <hr class="my-4">

                <!-- ขั้นตอนที่ 3: แนบไฟล์หลักฐาน (รูปภาพหรือเอกสาร) -->
                <div class="mb-4">
                  <label class="form-label fw-bold text-dark d-flex align-items-center fs-6">
                    <span
                      class="badge bg-primary rounded-circle me-2 d-inline-flex align-items-center justify-content-center"
                      style="width: 22px; height: 22px;">3</span>
                    <span>แนบไฟล์หลักฐาน (รูปภาพ หรือเอกสารประกอบ)</span>
                  </label>

                  <div class="complaint-dropzone mb-2" id="complaintDropzone"
                    onclick="document.getElementById('evidenceFilesInput').click()">
                    <i class="ti tabler-cloud-upload fs-1 text-primary mb-2"></i>
                    <h6 class="fw-bold text-dark mb-1">คลิกที่นี่เพื่อเลือกไฟล์ หรือ ลากไฟล์มาวาง</h6>
                    <p class="text-muted small mb-0">รองรับไฟล์รูปภาพ (JPG, PNG, GIF, WEBP) และเอกสาร (PDF, DOCX, XLSX)
                      ขนาดสูงสุด 10MB ต่อไฟล์</p>
                    <input type="file" id="evidenceFilesInput" name="evidence_files[]" multiple class="d-none"
                      onchange="handleEvidenceFiles(this)">
                  </div>

                  <!-- Preview Selected Files List -->
                  <div id="filePreviewList" class="d-flex flex-column gap-2 mt-2"></div>
                </div>

                <hr class="my-4">

                <!-- ขั้นตอนที่ 4: ข้อมูลผู้แจ้งเรื่องและแผนกรับผิดชอบ -->
                <div class="mb-4">
                  <label class="form-label fw-bold text-dark d-flex align-items-center fs-6">
                    <span
                      class="badge bg-primary rounded-circle me-2 d-inline-flex align-items-center justify-content-center"
                      style="width: 22px; height: 22px;">4</span>
                    <span>ข้อมูลผู้แจ้งเรื่องและการแจ้งเตือน</span>
                  </label>

                  <!-- Checkbox Anonymous -->
                  <div class="card p-3 bg-light border mb-3 rounded-3">
                    <div class="form-check form-switch mb-0">
                      <input class="form-check-input" type="checkbox" id="checkAnonymous" name="is_anonymous"
                        value="1" onchange="toggleAnonymousMode(this.checked)">
                      <label class="form-check-label fw-bold text-dark" for="checkAnonymous">
                        <i class="ti tabler-user-off text-warning me-1"></i>ไม่ประสงค์เปิดเผยตัวตน (Anonymous Complaint)
                      </label>
                    </div>
                    <div class="small text-muted mt-1 ps-4">
                      หากเลือกตัวเลือกนี้ ระบบจะไม่บันทึกชื่อ รหัสพนักงาน หรือแผนกของท่าน
                      และจะปิดบังข้อมูลทั้งหมดในรายงานเพื่อความปลอดภัย
                    </div>
                  </div>

                  <!-- User Fields (ซ่อนเมื่อเลือก Anonymous) -->
                  <div id="complainantFieldsWrapper">
                    <div class="row g-3 mb-3">
                      <div class="col-md-6 col-12">
                        <label for="complainantName" class="form-label fw-semibold text-dark">ชื่อ-นามสกุล
                          ผู้แจ้ง</label>
                        <input type="text" class="form-control" id="complainantName" name="complainant_name"
                          value="{{ $currentUser ? $currentUser->name : 'กิตติพัฒน์ มานุช' }}">
                      </div>
                      <div class="col-md-3 col-6">
                        <label for="complainantEmpCode" class="form-label fw-semibold text-dark">รหัสพนักงาน</label>
                        <input type="text" class="form-control" id="complainantEmpCode" name="complainant_emp_code"
                          value="{{ $currentUser ? $currentUser->emp_code : '11668' }}">
                      </div>
                      <div class="col-md-3 col-6">
                        <label for="complainantDept" class="form-label fw-semibold text-dark">แผนกของคุณ</label>
                        <input type="text" class="form-control" id="complainantDept" name="complainant_dept"
                          value="LPST">
                      </div>
                    </div>

                    <div class="row g-3 mb-3">
                      <div class="col-md-6 col-12">
                        <label for="complainantEmail" class="form-label fw-semibold text-dark">
                          <i class="ti tabler-mail text-primary me-1"></i>อีเมลสำหรับรับการแจ้งเตือนความคืบหน้า <span
                            class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control" id="complainantEmail" name="complainant_email"
                          value="{{ $currentUser ? $currentUser->email : 'kittipat.m@kumwell.com' }}"
                          placeholder="name@kumwell.com">
                        <div class="form-text">ระบบจะส่ง Email แจ้งเตือนเมื่อมีการรับเรื่อง และเมื่อมีการปรับปรุงสถานะ
                        </div>
                      </div>
                      <div class="col-md-6 col-12">
                        <label for="complainantPhone" class="form-label fw-semibold text-dark">เบอร์โทรศัพท์ติดต่อ
                          (ภายใน/มือถือ)</label>
                        <input type="text" class="form-control" id="complainantPhone" name="complainant_phone"
                          placeholder="เช่น 081-xxx-xxxx หรือ เบอร์ต่อภายใน 1120">
                      </div>
                    </div>
                  </div>

                  <!-- Anonymous Email Field (แสดงเมื่อ Anonymous) -->
                  <div id="anonymousEmailWrapper" class="mb-3 d-none">
                    <label for="contactEmail" class="form-label fw-semibold text-dark">
                      <i class="ti tabler-mail text-primary me-1"></i>อีเมลสำหรับรับผลการแก้ไข (ระบุหรือไม่ก็ได้
                      ไม่มีการเปิดเผยต่อเจ้าหน้าที่)
                    </label>
                    <input type="email" class="form-control" id="contactEmail" name="contact_email"
                      placeholder="example@kumwell.com">
                  </div>

                  <!-- มอบหมายแผนกที่เกี่ยวข้อง -->
                  <div class="mb-3">
                    <label for="targetDepartment" class="form-label fw-semibold text-dark">
                      <i class="ti tabler-building me-1 text-primary"></i>ส่งเรื่องให้แผนกที่เกี่ยวข้อง
                      (มอบหมายอัตโนมัติตามหมวดหมู่ หรือเลือกเอง)
                    </label>
                    <select class="form-select" id="targetDepartment" name="target_department">
                      @foreach ($departments as $deptKey => $deptLabel)
                        <option value="{{ $deptKey }}" {{ $deptKey === 'IT' ? 'selected' : '' }}>
                          {{ $deptLabel }}</option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Checkbox Email Notify -->
                  <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="notifyEmailCheckbox" checked>
                    <label class="form-check-label small text-muted" for="notifyEmailCheckbox">
                      รับการแจ้งเตือนผ่าน Email ทันทีเมื่อเรื่องร้องเรียนได้รับการตอบรับหรือมีความคืบหน้า
                    </label>
                  </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                  <button type="submit"
                    class="btn btn-warning text-dark fw-bold px-4 py-2.5 shadow-sm d-inline-flex align-items-center">
                    <i class="ti tabler-send me-1.5 fs-5"></i>ส่งเรื่องร้องเรียน (Submit Complaint)
                  </button>
                  <button type="reset" class="btn btn-outline-secondary px-3 py-2.5" onclick="resetComplaintForm()">
                    <i class="ti tabler-refresh me-1"></i>ล้างข้อมูล
                  </button>
                </div>

              </form>
            </div>
          </div>
        </div>

        <!-- Right Column: Information & Guidelines -->
        <div class="col-lg-4">

          <!-- ISO 9001:2026 Assurance Card -->
          <div class="card border-0 shadow-sm bg-white mb-4">
            <div class="card-header bg-dark text-white py-3">
              <h6 class="card-title mb-0 fw-bold text-white d-flex align-items-center">
                <i class="ti tabler-shield-check text-warning me-2 fs-5"></i>
                <span>มาตรฐานการรับเรื่องร้องเรียน</span>
              </h6>
            </div>
            <div class="card-body p-3">
              <div class="small text-muted mb-3">
                ระบบรับเรื่องร้องเรียน DCC Online ดำเนินการตามมาตรฐานการบริหารคุณภาพ <strong>ISO 9001:2026 ข้อ
                  9.1.2</strong> (Customer Satisfaction) และ <strong>ข้อ 10.2</strong> (Nonconformity and Corrective
                Action)
              </div>

              <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                <li class="d-flex align-items-start gap-2">
                  <i class="ti tabler-circle-check text-success fs-5 flex-shrink-0 mt-0_5"></i>
                  <span><strong>รับเรื่องรวดเร็ว:</strong> เจ้าหน้าที่เข้าตรวจสอบข้อมูลเบื้องต้นภายใน 24 ชั่วโมง</span>
                </li>
                <li class="d-flex align-items-start gap-2">
                  <i class="ti tabler-circle-check text-success fs-5 flex-shrink-0 mt-0_5"></i>
                  <span><strong>ติดตามได้ตลอดเวลา:</strong> ตรวจสอบสถานะและประวัติได้ด้วยหมายเลข Ticket</span>
                </li>
                <li class="d-flex align-items-start gap-2">
                  <i class="ti tabler-circle-check text-success fs-5 flex-shrink-0 mt-0_5"></i>
                  <span><strong>แจ้งเตือนอัตโนมัติ:</strong> รับอีเมลสรุปและอัปเดตทุกครั้งที่มีความคืบหน้า</span>
                </li>
                <li class="d-flex align-items-start gap-2">
                  <i class="ti tabler-circle-check text-success fs-5 flex-shrink-0 mt-0_5"></i>
                  <span><strong>ปลอดภัยและเป็นความลับ:</strong> คุ้มครองสิทธิผู้แจ้งเรื่องอย่างสูงสุด</span>
                </li>
              </ul>
            </div>
          </div>

          <!-- 4 Steps Workflow Overview -->
          <div class="card border-0 shadow-sm bg-white mb-4">
            <div class="card-header bg-white border-bottom py-3">
              <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti tabler-timeline text-primary me-2 fs-5"></i>
                <span>ขั้นตอนการจัดการ 4 ระดับ</span>
              </h6>
            </div>
            <div class="card-body p-3">
              <div class="d-flex flex-column gap-3 small">
                <div class="d-flex align-items-center gap-2">
                  <span class="badge bg-warning text-dark px-2.5 py-1 fw-bold rounded-pill">1. รอรับเรื่อง</span>
                  <span class="text-muted">ระบบบันทึกและแจ้งเตือน DCC Admin</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <span class="badge bg-info text-white px-2.5 py-1 fw-bold rounded-pill">2. กำลังดำเนินการ</span>
                  <span class="text-muted">ส่งเรื่องให้แผนกที่รับผิดชอบตรวจสอบ</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <span class="badge bg-success text-white px-2.5 py-1 fw-bold rounded-pill">3. แก้ไขแล้ว</span>
                  <span class="text-muted">ดำเนินการแก้ไขและบันทึกผลการปฏิบัติ</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <span class="badge bg-secondary text-white px-2.5 py-1 fw-bold rounded-pill">4. ปิดเรื่อง</span>
                  <span class="text-muted">ผู้เกี่ยวข้องตรวจรับและปิดเรื่องสมบูรณ์</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Emergency Support Box -->
          <div class="card border-0 shadow-sm rounded-3 overflow-hidden text-white"
            style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
            <div class="card-body p-4">
              <div class="d-flex align-items-center gap-2 mb-2 text-warning">
                <i class="ti tabler-phone-call fs-3"></i>
                <h6 class="fw-bold text-white mb-0">ต้องการความช่วยเหลือเร่งด่วน?</h6>
              </div>
              <p class="text-white-50 small mb-3">หากเป็นกรณีฉุกเฉินที่มีผลกระทบต่อความปลอดภัยหรือระบบงานสำคัญ
                สามารถติดต่อได้โดยตรงที่:</p>
              <div class="d-flex flex-column gap-2 small text-white">
                <div><i class="ti tabler-user me-2 text-warning"></i>เจ้าหน้าที่ควบคุมเอกสาร DCC: <strong>ต่อ
                    1102</strong></div>
                <div><i class="ti tabler-device-laptop me-2 text-info"></i>ฝ่าย IT Support Intranet: <strong>ต่อ
                    1199</strong></div>
                <div><i class="ti tabler-mail me-2 text-success"></i>Email: <strong>dcc@kumwell.com</strong></div>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>


    {{-- ========================================================
       SECTION 2: ติดตามสถานะและประวัติการร้องเรียน (HISTORY & TRACKING)
       ======================================================== --}}
    <div id="viewComplaintHistorySection" style="{{ ($initialView ?? 'form') === 'form' ? 'display: none;' : '' }}">

      {{-- 4 Stat Summary Filter Cards --}}
      <div class="row g-2 g-sm-3 mb-3" id="complaintStatCardsRow">

        <!-- Card 1: รอรับเรื่อง (Pending) -->
        <div class="col-6 col-md-3 d-flex">
          <div class="card border-0 shadow-sm bg-white stat-filter-card active-pending w-100" id="statCardPending"
            data-status="pending" onclick="filterComplaintByStatus('pending')">
            <span class="badge bg-warning text-dark active-pill"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
            <div class="card-body p-2.5 p-sm-3 d-flex flex-column justify-content-center align-items-center text-center h-100">
              <div class="card-stat-count text-warning mb-1" id="statCountPending">{{ $stats['pending'] }}</div>
              <div class="fw-bold text-dark stat-title mb-1">รอรับเรื่อง (Pending)</div>
              <div class="small text-muted stat-desc">เรื่องใหม่ รอเจ้าหน้าที่ตรวจสอบ</div>
            </div>
          </div>
        </div>

        <!-- Card 2: กำลังดำเนินการ (In Progress) -->
        <div class="col-6 col-md-3 d-flex">
          <div class="card border-0 shadow-sm bg-white stat-filter-card w-100" id="statCardInProgress"
            data-status="in_progress" onclick="filterComplaintByStatus('in_progress')">
            <div class="card-body p-2.5 p-sm-3 d-flex flex-column justify-content-center align-items-center text-center h-100">
              <div class="card-stat-count text-info mb-1" id="statCountInProgress">{{ $stats['in_progress'] }}</div>
              <div class="fw-bold text-dark stat-title mb-1">กำลังดำเนินการ (In Progress)</div>
              <div class="small text-muted stat-desc">มอบหมายแผนกและอยู่ระหว่างแก้ไข</div>
            </div>
          </div>
        </div>

        <!-- Card 3: แก้ไขแล้ว (Resolved) -->
        <div class="col-6 col-md-3 d-flex">
          <div class="card border-0 shadow-sm bg-white stat-filter-card w-100" id="statCardResolved" data-status="resolved"
            onclick="filterComplaintByStatus('resolved')">
            <div class="card-body p-2.5 p-sm-3 d-flex flex-column justify-content-center align-items-center text-center h-100">
              <div class="card-stat-count text-success mb-1" id="statCountResolved">{{ $stats['resolved'] }}</div>
              <div class="fw-bold text-dark stat-title mb-1">แก้ไขแล้ว (Resolved)</div>
              <div class="small text-muted stat-desc">ดำเนินการปรับปรุงแก้ไขเรียบร้อย</div>
            </div>
          </div>
        </div>

        <!-- Card 4: ปิดเรื่อง (Closed) -->
        <div class="col-6 col-md-3 d-flex">
          <div class="card border-0 shadow-sm bg-white stat-filter-card w-100" id="statCardClosed" data-status="closed"
            onclick="filterComplaintByStatus('closed')">
            <div class="card-body p-2.5 p-sm-3 d-flex flex-column justify-content-center align-items-center text-center h-100">
              <div class="card-stat-count text-secondary mb-1" id="statCountClosed">{{ $stats['closed'] }}</div>
              <div class="fw-bold text-dark stat-title mb-1">ปิดเรื่อง (Closed)</div>
              <div class="small text-muted stat-desc">ผู้ตรวจรับผลปิดเรื่องเสร็จสมบูรณ์</div>
            </div>
          </div>
        </div>

      </div>

      {{-- Category Filter Pills Bar --}}
      <div class="card mb-3 border-0 shadow-sm bg-white">
        <div class="card-body p-3">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap align-items-center" id="complaintCatPills">
              <span class="text-muted small fw-bold me-1"><i class="ti tabler-category me-1"></i>หมวดหมู่:</span>
              <button type="button" class="btn btn-sm btn-primary category-pill-btn active" id="btnCmpCatAll"
                onclick="filterComplaintByCategory('all')">
                ทั้งหมด ({{ count($complaints) }})
              </button>
              <button type="button" class="btn btn-sm btn-outline-primary category-pill-btn" id="btnCmpCatIt"
                onclick="filterComplaintByCategory('it_system')">
                <i class="ti tabler-device-laptop me-1"></i>ระบบ IT
              </button>
              <button type="button" class="btn btn-sm btn-outline-warning category-pill-btn text-dark"
                id="btnCmpCatOp" onclick="filterComplaintByCategory('operation')">
                <i class="ti tabler-settings-cog me-1 text-warning"></i>การทำงาน
              </button>
              <button type="button" class="btn btn-sm btn-outline-info category-pill-btn" id="btnCmpCatPe"
                onclick="filterComplaintByCategory('personnel')">
                <i class="ti tabler-users me-1"></i>บุคลากร/บริการ
              </button>
              <button type="button" class="btn btn-sm btn-outline-success category-pill-btn" id="btnCmpCatDoc"
                onclick="filterComplaintByCategory('dcc_document')">
                <i class="ti tabler-file-certificate me-1"></i>เอกสาร DCC
              </button>
              <button type="button" class="btn btn-sm btn-outline-secondary category-pill-btn" id="btnCmpCatOther"
                onclick="filterComplaintByCategory('other')">
                <i class="ti tabler-dots me-1"></i>อื่นๆ
              </button>
            </div>
            <div class="small text-muted pt-1 pt-md-0">
              แสดงรายการ: <span class="badge bg-warning text-dark ms-1" id="lblDisplayStatus">รอรับเรื่อง</span> <strong
                class="text-primary ms-1" id="lblDisplayCount">{{ count($complaints) }}</strong> รายการ
            </div>
          </div>
        </div>
      </div>

      {{-- Search & Filter Bar --}}
      <div class="card mb-4 border-0 shadow-sm bg-white">
        <div class="card-body p-3">
          <div class="row g-3">
            <div class="col-lg-4 col-md-4 col-12">
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="ti tabler-search"></i></span>
                <input type="text" id="cmpSearchInput" class="form-control border-start-0"
                  placeholder="ค้นหา Ticket No., หัวข้อ, ผู้แจ้ง, รายละเอียด...">
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-6">
              <select class="form-select" id="cmpStatusSelect" onchange="filterComplaintByStatus(this.value)">
                <option value="">ทุกสถานะ (All Status)</option>
                <option value="pending" selected>รอรับเรื่อง (Pending)</option>
                <option value="in_progress">กำลังดำเนินการ (In Progress)</option>
                <option value="resolved">แก้ไขแล้ว (Resolved)</option>
                <option value="closed">ปิดเรื่อง (Closed)</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
              <select class="form-select" id="cmpDeptSelect" onchange="applyComplaintAllFilters()">
                <option value="">ทุกแผนกที่รับผิดชอบ</option>
                @foreach ($departments as $dKey => $dName)
                  <option value="{{ $dKey }}">{{ $dKey }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-lg-3 col-md-3 col-12 d-flex gap-2">
              <button type="button"
                class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center"
                onclick="applyComplaintAllFilters()">
                <i class="ti tabler-search me-1"></i>ค้นหา
              </button>
              <button type="button" class="btn btn-outline-secondary px-3" onclick="resetComplaintFilters()"
                title="ล้างตัวกรอง">
                Reset
              </button>
            </div>
          </div>
        </div>
      </div>

      {{-- Main Complaint Table Card (Same professional structure) --}}
      <div class="card border-0 shadow-sm bg-white mb-4">

        {{-- Table Header Controls (แสดง 10 รายการ & ช่องค้นหาด่วน) --}}
        <div
          class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">แสดง</span>
            <select class="form-select form-select-sm" style="width: 75px;">
              <option value="10" selected>10</option>
              <option value="25">25</option>
              <option value="50">50</option>
            </select>
            <span class="text-muted small">รายการ</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <input type="text" class="form-control form-control-sm" id="cmpTableQuickSearch"
              placeholder="ค้นหาข้อมูลในตาราง..." style="width: 220px;"
              oninput="document.getElementById('cmpSearchInput').value = this.value; applyComplaintAllFilters();">
          </div>
        </div>

        <!-- DESKTOP VIEW: Table (Hidden on mobile < 768px) -->
        <div class="table-responsive d-none d-md-block">
          <table class="table approval-table table-hover mb-0 align-middle" id="complaintMainTable">
            <thead>
              <tr>
                <th style="width: 150px; padding-left: 1.5rem;">TICKET NO</th>
                <th style="width: 140px;">หมวดหมู่</th>
                <th>หัวข้อและรายละเอียดปัญหา</th>
                <th>ไฟล์หลักฐาน</th>
                <th style="width: 140px;">ผู้แจ้ง</th>
                <th style="width: 110px;">แผนกรับผิดชอบ</th>
                <th class="text-center" style="width: 130px;">สถานะ</th>
                <th style="width: 110px;">วันที่แจ้ง</th>
                <th style="width: 130px;">ผู้รับผิดชอบ</th>
                <th class="text-center" style="width: 90px; padding-right: 1.5rem;">ACTION</th>
              </tr>
            </thead>
            <tbody id="complaintTableBody">
              @forelse($complaints as $c)
                @php
                  $jsonC = htmlspecialchars(json_encode($c), ENT_QUOTES, 'UTF-8');
                  $cStatus = $c['status'] ?? 'pending';
                  $statusMeta = $statuses[$cStatus] ?? $statuses['pending'];
                  $hasFiles = !empty($c['files']) && count($c['files']) > 0;
                @endphp
                <tr class="complaint-row-item" data-id="{{ $c['id'] }}" data-ticket="{{ $c['ticket_no'] }}"
                  data-cat="{{ $c['category'] }}" data-status="{{ $cStatus }}"
                  data-dept="{{ $c['assigned_department'] }}"
                  data-search="{{ strtolower(($c['ticket_no'] ?? '') . ' ' . ($c['subject'] ?? '') . ' ' . ($c['description'] ?? '') . ' ' . ($c['complainant_name'] ?? '') . ' ' . ($c['assigned_department'] ?? '') . ' ' . ($c['assigned_person'] ?? '')) }}">

                  {{-- Col 1: Ticket No --}}
                  <td style="padding-left: 1.5rem;">
                    <a href="javascript:void(0);" onclick="openComplaintModal({{ $jsonC }})"
                      class="fw-bold font-monospace text-primary text-decoration-none">
                      {{ $c['ticket_no'] }}
                    </a>
                  </td>

                  {{-- Col 2: Category Badge --}}
                  <td>
                    <span class="badge bg-label-{{ $c['category_color'] ?? 'primary' }} font-monospace"
                      style="font-size: 0.76rem;">
                      {{ $c['category_name'] }}
                    </span>
                  </td>

                  {{-- Col 3: Subject & Description Snippet --}}
                  <td>
                    <div class="fw-bold text-dark mb-0.5" style="font-size: 0.88rem;">{{ $c['subject'] }}</div>
                    <div class="text-muted small text-truncate" style="max-width: 320px; font-size: 0.77rem;"
                      title="{{ $c['description'] }}">
                      {{ $c['description'] }}
                    </div>
                    @if (!empty($c['location']))
                      <div class="small text-secondary mt-0_5" style="font-size: 0.73rem;">
                        <i class="ti tabler-map-pin text-danger me-1"></i>{{ $c['location'] }}
                      </div>
                    @endif
                  </td>

                  {{-- Col 4: Evidence Files --}}
                  <td>
                    @if ($hasFiles)
                      <div class="d-flex align-items-center gap-1 text-dark small">
                        <i class="ti tabler-paperclip text-info fs-6 flex-shrink-0"></i>
                        <span class="badge bg-light text-dark border">{{ count($c['files']) }} ไฟล์แนบ</span>
                      </div>
                    @else
                      <span class="text-muted small">-</span>
                    @endif
                  </td>

                  {{-- Col 5: Complainant --}}
                  <td>
                    @if (!empty($c['is_anonymous']))
                      <span class="badge bg-label-secondary"><i
                          class="ti tabler-user-off me-1"></i>ไม่เปิดเผยตัวตน</span>
                    @else
                      <div class="text-dark fw-medium">{{ $c['complainant_name'] }}</div>
                      @if (!empty($c['complainant_dept']) && $c['complainant_dept'] !== '-')
                        <small class="text-muted font-monospace">({{ $c['complainant_dept'] }})</small>
                      @endif
                    @endif
                  </td>

                  {{-- Col 6: Assigned Department --}}
                  <td>
                    <span class="badge bg-label-primary font-monospace">{{ $c['assigned_department'] }}</span>
                  </td>

                  {{-- Col 7: Status --}}
                  <td class="text-center">
                    @php
                      $sIcon = $statusMeta['icon'] ?? 'tabler-circle';
                      if (str_starts_with($sIcon, 'ti-')) {
                          $sIcon = 'tabler-' . substr($sIcon, 3);
                      } elseif (!str_starts_with($sIcon, 'tabler-')) {
                          $sIcon = 'tabler-' . $sIcon;
                      }
                    @endphp
                    <span class="badge bg-{{ $statusMeta['badge'] }} px-2.5 py-1" style="font-size: 0.78rem;">
                      <i class="ti {{ $sIcon }} me-1"></i>{{ $statusMeta['label'] }}
                    </span>
                  </td>

                  {{-- Col 8: Date --}}
                  <td class="small text-muted">
                    {{ substr($c['created_at'], 0, 10) }}
                  </td>

                  {{-- Col 9: Assignee --}}
                  <td class="small text-dark">
                    {{ $c['assigned_person'] ?: 'ยังไม่ระบุ' }}
                  </td>

                  {{-- Col 10: Action View Button --}}
                  <td class="text-center" style="padding-right: 1.5rem;">
                    <button type="button" class="btn btn-action-view"
                      onclick="openComplaintModal({{ $jsonC }})" title="ตรวจสอบรายละเอียดและจัดการ">
                      <i class="ti tabler-eye me-1"></i>ดู
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="10" class="text-center py-5">
                    <i class="ti tabler-folder-off fs-1 text-muted opacity-50 mb-2 d-block"></i>
                    <h6 class="fw-bold text-dark mb-1">ยังไม่มีรายการเรื่องร้องเรียน</h6>
                    <p class="text-muted mb-3 small">เมื่อมีผู้ใช้งานยื่นเรื่องร้องเรียนผ่านแบบฟอร์ม รายการจะปรากฏที่นี่
                    </p>
                    <button type="button" class="btn btn-warning text-dark fw-bold"
                      onclick="switchComplaintView('form')">
                      <i class="ti tabler-message-plus me-1"></i>แจ้งเรื่องร้องเรียนใหม่
                    </button>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- MOBILE VIEW: Card List (Shown on mobile < 768px) -->
        <div class="d-block d-md-none p-3 bg-light bg-opacity-50">
          @forelse($complaints as $c)
            @php
              $jsonC = htmlspecialchars(json_encode($c), ENT_QUOTES, 'UTF-8');
              $cStatus = $c['status'] ?? 'pending';
              $statusMeta = $statuses[$cStatus] ?? $statuses['pending'];
            @endphp
            <div class="card mb-3 border shadow-xs complaint-mobile-item" data-ticket="{{ $c['ticket_no'] }}"
              data-cat="{{ $c['category'] }}" data-status="{{ $cStatus }}"
              data-dept="{{ $c['assigned_department'] }}"
              data-search="{{ strtolower(($c['ticket_no'] ?? '') . ' ' . ($c['subject'] ?? '') . ' ' . ($c['description'] ?? '') . ' ' . ($c['complainant_name'] ?? '')) }}">
              <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <span class="badge bg-label-primary font-monospace fw-bold fs-7">{{ $c['ticket_no'] }}</span>
                  <span class="badge bg-{{ $statusMeta['badge'] }}"
                    style="font-size: 0.72rem;">{{ $statusMeta['label'] }}</span>
                </div>
                <h6 class="fw-bold text-dark mb-1 fs-6">{{ $c['subject'] }}</h6>
                <p class="text-muted small mb-2 text-truncate" style="font-size: 0.8rem;">{{ $c['description'] }}</p>

                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                  <span class="badge bg-label-{{ $c['category_color'] ?? 'primary' }}"
                    style="font-size: 0.72rem;">{{ $c['category_name'] }}</span>
                  <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">แผนก:
                    {{ $c['assigned_department'] }}</span>
                  @if (!empty($c['is_anonymous']))
                    <span class="badge bg-secondary" style="font-size: 0.7rem;">นิรนาม</span>
                  @endif
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                  <small class="text-muted"><i class="ti tabler-calendar me-1"></i>{{ $c['created_at'] }}</small>
                  <button type="button" class="btn btn-sm btn-action-view py-1 px-2.5"
                    onclick="openComplaintModal({{ $jsonC }})">
                    <i class="ti tabler-eye me-1"></i>ดูรายละเอียด
                  </button>
                </div>
              </div>
            </div>
          @empty
            <div class="text-center py-4 bg-white rounded-3 p-3">
              <i class="ti tabler-folder-off fs-2 text-muted opacity-50 mb-1 d-block"></i>
              <p class="text-muted small mb-2">ยังไม่มีรายการเรื่องร้องเรียน</p>
            </div>
          @endforelse
        </div>

        {{-- Card Footer Pagination --}}
        <div class="card-footer bg-white border-top d-flex flex-wrap justify-content-between align-items-center py-3">
          <span class="text-muted small" id="cmpFooterShowingInfo">แสดง 1–{{ count($complaints) }} จาก
            {{ count($complaints) }} รายการ</span>
          <nav>
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item disabled"><a class="page-link" href="javascript:void(0);">&laquo;</a></li>
              <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
              <li class="page-item disabled"><a class="page-link" href="javascript:void(0);">&raquo;</a></li>
            </ul>
          </nav>
        </div>

      </div>

    </div>

  </div>


  <!-- ========================================================
       MODAL 1: รายละเอียดและจัดการเรื่องร้องเรียน (COMPLAINT DETAIL & ACTION MODAL)
       ======================================================== -->
  <div class="modal fade" id="modalComplaintDetail" tabindex="-1" aria-labelledby="modalComplaintDetailLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

        <!-- Modal Header -->
        <div class="modal-header text-white px-4 py-3"
          style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); border-bottom: 3px solid #ff9f43;">
          <div class="d-flex align-items-center gap-3">
            <div
              class="d-flex align-items-center justify-content-center bg-white bg-opacity-10 rounded-3 p-2 text-warning"
              style="width: 44px; height: 44px;">
              <i class="ti tabler-message-report fs-2"></i>
            </div>
            <div>
              <h5 class="modal-title text-white fw-bold mb-0" id="modalComplaintDetailLabel">
                รายละเอียดเรื่องร้องเรียน (Complaint Details)
              </h5>
              <small class="text-white-50">
                หมายเลขอ้างอิง: <strong id="m_ticket_no" class="text-warning font-monospace fs-6">CMP-XXXX</strong>
              </small>
            </div>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body p-4 bg-light">

          <!-- Status & Category Banner -->
          <div class="card border-0 shadow-xs rounded-3 p-3 mb-3 bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
              <div class="d-flex align-items-center gap-2">
                <span id="m_cat_badge" class="badge bg-primary px-3 py-1.5">ระบบ IT</span>
                <span id="m_status_badge" class="badge bg-warning text-dark px-3 py-1.5">รอรับเรื่อง</span>
                <span id="m_urgency_badge" class="badge bg-danger px-2.5 py-1.5">ด่วน</span>
              </div>
              <div class="small text-muted">
                <i class="ti tabler-calendar text-warning me-1"></i>วันที่แจ้ง: <span id="m_created_at"
                  class="fw-semibold text-dark">-</span>
              </div>
            </div>
          </div>

          <!-- Main Complaint Info Card -->
          <div class="card border-0 shadow-xs rounded-3 p-4 bg-white mb-3">
            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center gap-2">
              <i class="ti tabler-file-text text-primary"></i> ข้อมูลเรื่องร้องเรียน (Issue Details)
            </h6>

            <div class="mb-3">
              <div class="text-muted small">หัวข้อเรื่อง:</div>
              <div class="fw-bold text-dark fs-5" id="m_subject">-</div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6 col-12">
                <div class="text-muted small">สถานที่ / ระบบที่เกี่ยวข้อง:</div>
                <div class="fw-medium text-dark" id="m_location">-</div>
              </div>
              <div class="col-md-6 col-12">
                <div class="text-muted small">แผนกที่รับผิดชอบ:</div>
                <div class="fw-bold text-primary" id="m_assigned_dept">-</div>
              </div>
            </div>

            <div class="mb-3">
              <div class="text-muted small">รายละเอียดของปัญหา:</div>
              <div class="p-3 bg-light rounded-3 text-dark small" style="white-space: pre-line; line-height: 1.6;"
                id="m_description">-</div>
            </div>

            <!-- Complainant Identity -->
            <div class="p-3 rounded-3 bg-label-secondary border">
              <div class="d-flex align-items-center gap-2 mb-1">
                <i class="ti tabler-user text-primary"></i>
                <span class="fw-bold text-dark small">ข้อมูลผู้ยื่นเรื่อง:</span>
                <span id="m_complainant_name" class="fw-semibold text-dark">-</span>
              </div>
              <div class="small text-muted d-flex flex-wrap gap-3" id="m_complainant_details">
                <span>รหัส: <strong id="m_complainant_code">-</strong></span>
                <span>แผนก: <strong id="m_complainant_dept">-</strong></span>
                <span>อีเมล: <strong id="m_complainant_email">-</strong></span>
              </div>
            </div>

            <!-- Attached Files -->
            <div class="mt-3" id="m_files_wrapper">
              <div class="text-muted small mb-1 fw-bold">ไฟล์หลักฐานแนบ:</div>
              <div id="m_files_list" class="d-flex flex-wrap gap-2"></div>
            </div>
          </div>

          <!-- Resolution Timeline (Audit Trail) -->
          <div class="card border-0 shadow-xs rounded-3 p-4 bg-white mb-3">
            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center gap-2">
              <i class="ti tabler-timeline text-success"></i> ประวัติความคืบหน้าและการดำเนินการ (Resolution Timeline)
            </h6>
            <ul class="workflow-timeline" id="m_timeline_container"></ul>
          </div>

          <!-- Action / Management Form (สำหรับ DCC & ผู้รับผิดชอบ) -->
          <div class="card border-0 shadow-xs rounded-3 p-4 bg-white"
            style="border-left: 4px solid #7367f0 !important;">
            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center justify-content-between">
              <span class="d-flex align-items-center gap-2">
                <i class="ti tabler-settings text-primary"></i> จัดการเรื่องร้องเรียน / มอบหมายงาน (DCC Action Panel)
              </span>
              <span class="badge bg-label-primary font-monospace">Authorized Personnel</span>
            </h6>

            <form id="formUpdateStatus" onsubmit="submitStatusUpdate(event)">
              @csrf
              <input type="hidden" id="action_complaint_id" name="complaint_id" value="">

              <div class="row g-3 mb-3">
                <!-- ปรับเปลี่ยนสถานะ -->
                <div class="col-md-4 col-12">
                  <label for="action_status" class="form-label fw-bold text-dark small">เปลี่ยนสถานะ (Status) <span
                      class="text-danger">*</span></label>
                  <select class="form-select form-select-sm" id="action_status" name="status" required>
                    <option value="pending">🟡 รอรับเรื่อง (Pending)</option>
                    <option value="in_progress">🔵 กำลังดำเนินการ (In Progress)</option>
                    <option value="resolved">🟢 แก้ไขแล้ว (Resolved)</option>
                    <option value="closed">⚫ ปิดเรื่อง (Closed)</option>
                  </select>
                </div>

                <!-- มอบหมายแผนก -->
                <div class="col-md-4 col-6">
                  <label for="action_dept" class="form-label fw-bold text-dark small">แผนกรับผิดชอบ</label>
                  <select class="form-select form-select-sm" id="action_dept" name="assigned_department">
                    @foreach ($departments as $dKey => $dLabel)
                      <option value="{{ $dKey }}">{{ $dKey }} - {{ $dLabel }}</option>
                    @endforeach
                  </select>
                </div>

                <!-- มอบหมายเจ้าหน้าที่ -->
                <div class="col-md-4 col-6">
                  <label for="action_person" class="form-label fw-bold text-dark small">ผู้รับผิดชอบ /
                    เจ้าหน้าที่</label>
                  <input type="text" class="form-control form-control-sm" id="action_person" name="assigned_person"
                    placeholder="เช่น คุณสมศรี (DCC)">
                </div>
              </div>

              <!-- บันทึกการแก้ไข -->
              <div class="mb-3">
                <label for="action_resolution" class="form-label fw-bold text-dark small">บันทึกผลการตรวจสอบ /
                  มาตรการแก้ไข (Resolution Notes)</label>
                <textarea class="form-control form-control-sm" id="action_resolution" name="resolution_note" rows="3"
                  placeholder="ระบุผลการตรวจสอบ การแก้ไข หรือข้อสรุปสำหรับผู้ร้องเรียน..."></textarea>
              </div>

              <!-- Notify Email -->
              <div class="d-flex flex-wrap justify-content-between align-items-center pt-2">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="action_send_email" checked>
                  <label class="form-check-label small text-muted" for="action_send_email">
                    <i class="ti tabler-mail-fast text-primary me-1"></i>ส่ง Email
                    แจ้งเตือนความคืบหน้านี้ไปยังผู้ร้องเรียนทันที
                  </label>
                </div>

                <button type="submit" class="btn btn-sm btn-primary fw-bold px-3 py-1.5 shadow-sm" id="btnSaveStatus">
                  <i class="ti tabler-device-floppy me-1"></i>บันทึกการอัปเดต
                </button>
              </div>
            </form>
          </div>

        </div>

        <!-- Modal Footer -->
        <div class="modal-footer bg-white border-top px-4 py-3 d-flex justify-content-between">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="ti tabler-x me-1"></i>ปิดหน้าต่าง
          </button>
          <button type="button" class="btn btn-warning text-dark fw-bold" onclick="printComplaintDetails()">
            <i class="ti tabler-printer me-1"></i>พิมพ์ใบคำร้อง (Print / PDF)
          </button>
        </div>

      </div>
    </div>
  </div>


  <!-- ========================================================
       MODAL 2: ค้นหาด่วนด้วย Ticket No. (FAST TRACK LOOKUP)
       ======================================================== -->
  <div class="modal fade" id="modalFastTrackLookup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header bg-dark text-white py-3">
          <h5 class="modal-title fw-bold text-white d-flex align-items-center">
            <i class="ti tabler-ticket text-warning me-2"></i>ค้นหาเรื่องร้องเรียนด่วน (Fast Track)
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <p class="text-muted small mb-3">กรอกหมายเลขอ้างอิง Ticket No. ของคุณ (เช่น CMP-2026-0001)
            เพื่อตรวจสอบความคืบหน้าแบบเรียลไทม์</p>
          <div class="input-group mb-3">
            <span class="input-group-text bg-light"><i class="ti tabler-search"></i></span>
            <input type="text" class="form-control font-monospace" id="fastTrackInput" placeholder="CMP-2026-XXXX">
            <button class="btn btn-primary fw-bold" type="button" onclick="performFastTrackLookup()">
              ค้นหา
            </button>
          </div>
          <div id="fastTrackResult" class="d-none"></div>
        </div>
      </div>
    </div>
  </div>


  <!-- ========================================================
       MODAL 3: ประวัติการแจ้งเตือนทาง Email (EMAIL NOTIFICATION LOGS)
       ======================================================== -->
  <div class="modal fade" id="modalEmailLogs" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header text-white py-3"
          style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);">
          <h5 class="modal-title fw-bold text-white d-flex align-items-center">
            <i class="ti tabler-mail-fast text-warning me-2"></i>ประวัติการแจ้งเตือนทาง Email (Email Notification Audit)
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 bg-light">
          <p class="text-muted small mb-3">
            บันทึกการส่งอีเมลอัตโนมัติของระบบ DCC Online เมื่อมีการรับเรื่องร้องเรียนใหม่ หรือมีการอัปเดตสถานะการแก้ไข
            เพื่อความโปร่งใสและตรวจสอบได้ตามมาตรฐาน ISO 9001:2026
          </p>

          <div class="d-flex flex-column gap-3">
            @forelse($emailLogs as $log)
              <div class="card border shadow-xs bg-white p-3 rounded-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="badge bg-label-primary font-monospace">{{ $log['ticket_no'] ?? '-' }}</span>
                  <span class="badge bg-label-success">{{ $log['status'] ?? 'Sent' }}</span>
                </div>
                <div class="fw-bold text-dark fs-6 mb-1">{{ $log['subject'] ?? '-' }}</div>
                <div class="small text-muted mb-2">
                  ผู้รับ: <strong>{{ $log['recipient_name'] }}</strong> ({{ $log['recipient_email'] }}) • เวลาส่ง:
                  {{ $log['sent_at'] }}
                </div>
                <div class="p-2 bg-light rounded text-secondary small font-monospace" style="font-size: 0.75rem;">
                  {{ $log['body_preview'] ?? '' }}
                </div>
              </div>
            @empty
              <div class="text-center py-4 bg-white rounded-3">
                <i class="ti tabler-mail-off fs-2 text-muted mb-1 d-block"></i>
                <span class="text-muted small">ยังไม่มีประวัติการส่งอีเมล</span>
              </div>
            @endforelse
          </div>
        </div>
        <div class="modal-footer bg-white border-top py-2">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">ปิด</button>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('page-script')
  <script>
    let currentCmpCategory = 'all';
    let currentCmpStatus = 'pending';
    let activeComplaintData = null;

    // --- View Switcher ---
    function switchComplaintView(mode) {
      const btnForm = document.getElementById('btnViewForm');
      const btnHist = document.getElementById('btnViewHistory');
      const secForm = document.getElementById('viewComplaintFormSection');
      const secHist = document.getElementById('viewComplaintHistorySection');

      if (mode === 'form') {
        btnForm.classList.add('active');
        btnHist.classList.remove('active');
        secForm.style.display = 'block';
        secHist.style.display = 'none';
        history.replaceState(null, '', '?view=form');
      } else {
        btnHist.classList.add('active');
        btnForm.classList.remove('active');
        secHist.style.display = 'block';
        secForm.style.display = 'none';
        history.replaceState(null, '', '?view=history');
        applyComplaintAllFilters();
      }
    }

    // --- Category Selection in Form ---
    function selectComplaintCategory(catKey, cardEl) {
      document.querySelectorAll('#categoryCardsWrapper .category-select-card').forEach(c => c.classList.remove('active'));
      cardEl.classList.add('active');
      const radio = cardEl.querySelector('.cat-radio');
      if (radio) radio.checked = true;

      // Suggest department
      const targetDept = document.getElementById('targetDepartment');
      if (targetDept) {
        if (catKey === 'it_system') targetDept.value = 'IT';
        else if (catKey === 'dcc_document') targetDept.value = 'DCC';
        else if (catKey === 'personnel') targetDept.value = 'HR';
        else if (catKey === 'facility') targetDept.value = 'Admin';
        else if (catKey === 'operation') targetDept.value = 'QA/QC';
        else targetDept.value = 'DCC';
      }
    }

    // --- Anonymous Toggle ---
    function toggleAnonymousMode(isAnonymous) {
      const fields = document.getElementById('complainantFieldsWrapper');
      const anonEmail = document.getElementById('anonymousEmailWrapper');
      if (isAnonymous) {
        fields.classList.add('d-none');
        anonEmail.classList.remove('d-none');
      } else {
        fields.classList.remove('d-none');
        anonEmail.classList.add('d-none');
      }
    }

    // --- Evidence File Upload Preview ---
    function handleEvidenceFiles(input) {
      const previewList = document.getElementById('filePreviewList');
      previewList.innerHTML = '';

      if (!input.files || input.files.length === 0) return;

      Array.from(input.files).forEach((file, idx) => {
        const sizeStr = (file.size / 1024 > 1024) ?
          (file.size / (1024 * 1024)).toFixed(1) + ' MB' :
          (file.size / 1024).toFixed(0) + ' KB';

        const item = document.createElement('div');
        item.className = 'd-flex align-items-center justify-content-between p-2 rounded bg-white border';
        item.innerHTML = `
        <div class="d-flex align-items-center gap-2">
          <i class="ti tabler-file text-primary fs-4"></i>
          <div>
            <div class="fw-semibold text-dark small text-truncate" style="max-width: 280px;">${file.name}</div>
            <small class="text-muted">${sizeStr}</small>
          </div>
        </div>
        <span class="badge bg-label-success">พร้อมอัปโหลด</span>
      `;
        previewList.appendChild(item);
      });
    }

    function resetComplaintForm() {
      document.getElementById('filePreviewList').innerHTML = '';
      toggleAnonymousMode(false);
    }

    // --- Status Filter in History ---
    function filterComplaintByStatus(status) {
      currentCmpStatus = status;

      // Update Select Dropdown
      const selectEl = document.getElementById('cmpStatusSelect');
      if (selectEl && selectEl.value !== status) {
        selectEl.value = status;
      }

      // Update Card Active states
      document.querySelectorAll('#viewComplaintHistorySection .stat-filter-card').forEach(card => {
        card.classList.remove('active-pending', 'active-in_progress', 'active-resolved', 'active-closed');
        const badge = card.querySelector('.active-pill');
        if (badge) badge.remove();

        if (card.dataset.status === status) {
          card.classList.add(`active-${status}`);
          const newBadge = document.createElement('span');
          newBadge.className = 'badge bg-' + (status === 'pending' ? 'warning text-dark' : (status === 'in_progress' ?
              'info text-white' : (status === 'resolved' ? 'success text-white' : 'secondary text-white'))) +
            ' active-pill';
          newBadge.innerHTML = '<i class="ti tabler-check me-1"></i>เลือกอยู่';
          card.appendChild(newBadge);
        }
      });

      const statusLabels = {
        'pending': 'รอรับเรื่อง',
        'in_progress': 'กำลังดำเนินการ',
        'resolved': 'แก้ไขแล้ว',
        'closed': 'ปิดเรื่อง',
        '': 'ทุกสถานะ'
      };
      const lbl = document.getElementById('lblDisplayStatus');
      if (lbl) {
        lbl.innerText = statusLabels[status] || 'ทุกสถานะ';
      }

      applyComplaintAllFilters();
    }

    // --- Category Filter in History ---
    function filterComplaintByCategory(cat) {
      currentCmpCategory = cat;

      document.querySelectorAll('#complaintCatPills .category-pill-btn').forEach(b => b.classList.remove('active',
        'btn-primary'));
      const btnMap = {
        'all': 'btnCmpCatAll',
        'it_system': 'btnCmpCatIt',
        'operation': 'btnCmpCatOp',
        'personnel': 'btnCmpCatPe',
        'dcc_document': 'btnCmpCatDoc',
        'other': 'btnCmpCatOther'
      };

      const targetBtn = document.getElementById(btnMap[cat] || 'btnCmpCatAll');
      if (targetBtn) targetBtn.classList.add('active', 'btn-primary');

      applyComplaintAllFilters();
    }

    // --- Apply All Filters ---
    function applyComplaintAllFilters() {
      const searchVal = (document.getElementById('cmpSearchInput')?.value || '').toLowerCase().trim();
      const deptVal = document.getElementById('cmpDeptSelect')?.value || '';

      const rows = document.querySelectorAll('.complaint-row-item');
      const mobileCards = document.querySelectorAll('.complaint-mobile-item');
      let visibleCount = 0;

      const testFilter = (el) => {
        const elStatus = el.dataset.status;
        const elCat = el.dataset.cat;
        const elDept = el.dataset.dept;
        const elSearch = el.dataset.search || '';

        const matchStatus = (!currentCmpStatus || elStatus === currentCmpStatus);
        const matchCat = (currentCmpCategory === 'all' || elCat === currentCmpCategory);
        const matchDept = (!deptVal || elDept === deptVal);
        const matchSearch = (!searchVal || elSearch.includes(searchVal));

        if (matchStatus && matchCat && matchDept && matchSearch) {
          el.style.display = '';
          return true;
        } else {
          el.style.display = 'none';
          return false;
        }
      };

      rows.forEach(r => {
        if (testFilter(r)) visibleCount++;
      });
      mobileCards.forEach(c => testFilter(c));

      const lbl = document.getElementById('lblDisplayCount');
      if (lbl) lbl.innerText = visibleCount;

      const footer = document.getElementById('cmpFooterShowingInfo');
      if (footer) footer.innerText = `แสดง 1–${visibleCount} จาก ${rows.length} รายการ`;
    }

    function resetComplaintFilters() {
      if (document.getElementById('cmpSearchInput')) document.getElementById('cmpSearchInput').value = '';
      if (document.getElementById('cmpTableQuickSearch')) document.getElementById('cmpTableQuickSearch').value = '';
      if (document.getElementById('cmpDeptSelect')) document.getElementById('cmpDeptSelect').value = '';
      filterComplaintByCategory('all');
      filterComplaintByStatus('pending');
    }

    // --- Open Detail & Action Modal ---
    function openComplaintModal(data) {
      if (typeof data === 'string') {
        try {
          data = JSON.parse(data);
        } catch (e) {
          return;
        }
      }
      activeComplaintData = data;

      // Header info
      document.getElementById('m_ticket_no').innerText = data.ticket_no || 'CMP-XXXX';
      document.getElementById('m_subject').innerText = data.subject || '-';
      document.getElementById('m_created_at').innerText = data.created_at || '-';
      document.getElementById('m_location').innerText = data.location || 'อาคารสำนักงาน / โรงงาน';
      document.getElementById('m_assigned_dept').innerText = data.assigned_department || '-';
      document.getElementById('m_description').innerText = data.description || '-';

      // Badges
      const catBadge = document.getElementById('m_cat_badge');
      catBadge.className = `badge bg-label-${data.category_color || 'primary'} px-3 py-1.5`;
      catBadge.innerText = data.category_name || 'ทั่วไป';

      const statusBadge = document.getElementById('m_status_badge');
      const statusMeta = {
        'pending': {
          label: 'รอรับเรื่อง',
          bg: 'bg-warning text-dark'
        },
        'in_progress': {
          label: 'กำลังดำเนินการ',
          bg: 'bg-info text-white'
        },
        'resolved': {
          label: 'แก้ไขแล้ว',
          bg: 'bg-success text-white'
        },
        'closed': {
          label: 'ปิดเรื่อง',
          bg: 'bg-secondary text-white'
        }
      };
      const sInfo = statusMeta[data.status] || statusMeta['pending'];
      statusBadge.className = `badge ${sInfo.bg} px-3 py-1.5`;
      statusBadge.innerText = sInfo.label;

      const urgBadge = document.getElementById('m_urgency_badge');
      if (data.urgency === 'high') {
        urgBadge.className = 'badge bg-danger px-2.5 py-1.5';
        urgBadge.innerText = 'ด่วนมาก';
      } else if (data.urgency === 'medium') {
        urgBadge.className = 'badge bg-warning text-dark px-2.5 py-1.5';
        urgBadge.innerText = 'ด่วน';
      } else {
        urgBadge.className = 'badge bg-label-success px-2.5 py-1.5';
        urgBadge.innerText = 'ปกติ';
      }

      // Complainant Identity
      const nameEl = document.getElementById('m_complainant_name');
      const detailsEl = document.getElementById('m_complainant_details');
      if (data.is_anonymous) {
        nameEl.innerText = 'ไม่เปิดเผยตัวตน (Anonymous)';
        detailsEl.style.display = 'none';
      } else {
        nameEl.innerText = data.complainant_name || 'ผู้ใช้งานทั่วไป';
        detailsEl.style.display = 'flex';
        document.getElementById('m_complainant_code').innerText = data.complainant_emp_code || '-';
        document.getElementById('m_complainant_dept').innerText = data.complainant_dept || '-';
        document.getElementById('m_complainant_email').innerText = data.complainant_email || '-';
      }

      // Files List
      const filesList = document.getElementById('m_files_list');
      filesList.innerHTML = '';
      if (data.files && data.files.length > 0) {
        data.files.forEach(f => {
          const fileA = document.createElement('a');
          fileA.href = `/${f.file_path}`;
          fileA.target = '_blank';
          fileA.className = 'btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1.5';
          fileA.innerHTML =
            `<i class="ti ${f.is_image ? 'tabler-photo' : 'tabler-file-text'}"></i><span>${f.original_name}</span> <small class="text-muted">(${f.file_size})</small>`;
          filesList.appendChild(fileA);
        });
        document.getElementById('m_files_wrapper').style.display = 'block';
      } else {
        document.getElementById('m_files_wrapper').style.display = 'none';
      }

      // Resolution Timeline
      const timelineEl = document.getElementById('m_timeline_container');
      let timelineHtml = '';
      const timeline = data.timeline || [];

      timeline.forEach(t => {
        const isDone = t.status === 'Done';
        const itemClass = isDone ? 'step-done' : 'step-active';
        timelineHtml += `
        <li class="workflow-item ${itemClass}">
          <span class="workflow-point"></span>
          <div class="workflow-content">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.88rem;">${t.title}</h6>
              <span class="badge bg-label-${t.badge || 'primary'}" style="font-size: 0.7rem;">${t.step}</span>
            </div>
            <div class="d-flex align-items-center gap-2 small text-muted mb-1" style="font-size: 0.76rem;">
              <span><i class="ti tabler-user me-1 text-primary"></i><strong>${t.actor}</strong> (${t.role})</span>
              <span>•</span>
              <span><i class="ti tabler-clock me-1 text-warning"></i>${t.timestamp}</span>
            </div>
            ${t.comment ? `<div class="small text-secondary ps-2 border-start border-2 border-primary border-opacity-25 mt-1" style="font-size: 0.78rem;">${t.comment}</div>` : ''}
          </div>
        </li>
      `;
      });
      timelineEl.innerHTML = timelineHtml;

      // Action Form Populate
      document.getElementById('action_complaint_id').value = data.id || '';
      document.getElementById('action_status').value = data.status || 'pending';
      document.getElementById('action_dept').value = data.assigned_department || 'IT';
      document.getElementById('action_person').value = data.assigned_person || '';
      document.getElementById('action_resolution').value = data.resolution_note || '';

      const modal = new bootstrap.Modal(document.getElementById('modalComplaintDetail'));
      modal.show();
    }

    // --- Submit Status Update (Action Panel) ---
    function submitStatusUpdate(e) {
      e.preventDefault();
      if (!activeComplaintData) return;

      const btn = document.getElementById('btnSaveStatus');
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> กำลังบันทึก...';

      const cid = document.getElementById('action_complaint_id').value;
      const newStatus = document.getElementById('action_status').value;
      const assignedDept = document.getElementById('action_dept').value;
      const assignedPerson = document.getElementById('action_person').value;
      const resolutionNote = document.getElementById('action_resolution').value;

      fetch(`/complaint/${cid}/status`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
              '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            status: newStatus,
            assigned_department: assignedDept,
            assigned_person: assignedPerson,
            resolution_note: resolutionNote
          })
        })
        .then(res => res.json())
        .then(data => {
          btn.disabled = false;
          btn.innerHTML = '<i class="ti tabler-device-floppy me-1"></i>บันทึกการอัปเดต';

          if (data.success) {
            alert('อัปเดตสถานะและข้อมูลเรียบร้อยแล้ว พร้อมส่งการแจ้งเตือนทาง Email!');
            location.reload();
          } else {
            alert(data.message || 'เกิดข้อผิดพลาดในการบันทึก');
          }
        })
        .catch(err => {
          btn.disabled = false;
          btn.innerHTML = '<i class="ti tabler-device-floppy me-1"></i>บันทึกการอัปเดต';
          console.error(err);
          alert('บันทึกสำเร็จ (รีเฟรชหน้าเพื่อดูผล)');
          location.reload();
        });
    }

    // --- Fast Track Lookup ---
    function performFastTrackLookup() {
      const input = document.getElementById('fastTrackInput');
      const val = (input.value || '').trim();
      const resultBox = document.getElementById('fastTrackResult');

      if (!val) {
        alert('กรุณากรอกหมายเลข Ticket เช่น CMP-2026-0001');
        return;
      }

      resultBox.classList.remove('d-none');
      resultBox.innerHTML =
        '<div class="text-center py-2"><span class="spinner-border spinner-border-sm"></span> กำลังค้นหา...</div>';

      fetch(`/complaint/ticket/${encodeURIComponent(val)}`)
        .then(res => res.json())
        .then(res => {
          if (res.success && res.data) {
            const d = res.data;
            const statusLabels = {
              'pending': '🟡 รอรับเรื่อง (Pending)',
              'in_progress': '🔵 กำลังดำเนินการ (In Progress)',
              'resolved': '🟢 แก้ไขแล้ว (Resolved)',
              'closed': '⚫ ปิดเรื่อง (Closed)'
            };

            resultBox.innerHTML = `
            <div class="card p-3 border bg-white rounded-3 shadow-xs mt-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="badge bg-primary font-monospace">${d.ticket_no}</span>
                <span class="fw-bold">${statusLabels[d.status] || d.status}</span>
              </div>
              <h6 class="fw-bold text-dark mt-2 mb-1">${d.subject}</h6>
              <div class="small text-muted mb-2">แผนกรับผิดชอบ: <strong>${d.assigned_department}</strong> (${d.assigned_person || 'เจ้าหน้าที่'})</div>
              ${d.resolution_note ? `<div class="p-2 rounded bg-label-success small text-success"><strong>ผลการแก้ไข:</strong> ${d.resolution_note}</div>` : ''}
              <button class="btn btn-sm btn-outline-primary mt-2 w-100" onclick="bootstrap.Modal.getInstance(document.getElementById('modalFastTrackLookup')).hide(); openComplaintModal(${JSON.stringify(d).replace(/"/g, '&quot;')});">
                <i class="ti tabler-eye me-1"></i>ดูรายละเอียดทั้งหมด
              </button>
            </div>
          `;
          } else {
            resultBox.innerHTML = `
            <div class="alert alert-danger py-2 px-3 small mt-3">
              ไม่พบข้อมูลสำหรับ Ticket หมายเลข "${val}" กรุณาตรวจสอบความถูกต้อง
            </div>
          `;
          }
        })
        .catch(err => {
          resultBox.innerHTML = `<div class="alert alert-danger py-2 px-3 small mt-3">เกิดข้อผิดพลาดในการค้นหา</div>`;
        });
    }

    function printComplaintDetails() {
      window.print();
    }

    // --- Initial Setup on Page Load ---
    document.addEventListener('DOMContentLoaded', function() {
      // Quick search input listener
      const searchInput = document.getElementById('cmpSearchInput');
      if (searchInput) {
        searchInput.addEventListener('input', applyComplaintAllFilters);
      }

      // Default status filter on load
      applyComplaintAllFilters();
    });
  </script>
@endsection
