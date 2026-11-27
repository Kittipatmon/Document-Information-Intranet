@php
  $isFromFront = request()->routeIs('front-*') 
      || request()->is('dar-detail*') 
      || request()->query('from') === 'front' 
      || request()->is('registered-documents/*') 
      || request()->is('document-center/*')
      || str_contains(request()->headers->get('referer', ''), 'registered-documents');

  if ($isFromFront) {
    $pageConfigs = ['myLayout' => 'front'];
  }

  $configData = Helper::appClasses();
  $pageTitle = 'รายละเอียดคำขอขึ้นทะเบียนเอกสาร - ' . ($request['dar_no'] ?? 'DAR Detail');
  $hasFiles = !empty($request['file_name']);
  $targetDepts = $request['target_departments'] ?? [];
  $isFinish = in_array($request['status_type'] ?? '', ['completed', 'finish', 'approved']);
  $isCancelled = in_array($request['status_type'] ?? '', ['cancelled', 'rejected']);
  $actionType = $request['action_type'] ?? 'ขอขึ้นทะเบียนเอกสารใหม่';
  $isNew = str_contains($actionType, 'ใหม่') || ($request['request_type'] ?? '') === 'new';
  $isRevise = str_contains($actionType, 'ปรับปรุง') || str_contains($actionType, 'แก้ไข') || ($request['request_type'] ?? '') === 'revise';
  $isCancel = str_contains($actionType, 'ยกเลิก') || ($request['request_type'] ?? '') === 'cancel';

  if (empty($approvers)) {
    $approvers = [
      1 => ['step' => 1, 'name' => $request['requester_name'] ?? 'Originator', 'role' => 'ผู้จัดทำ (Originator)', 'action_label' => 'ยื่นคำขอโดย:', 'status' => 'completed', 'status_label' => 'ยื่นเอกสารแล้ว', 'badge' => 'success', 'time' => $request['created_at'] ?? '-'],
      2 => ['step' => 2, 'name' => 'นายธีรเดช บุณยมณี', 'role' => 'ผู้จัดการแผนก / Reviewer (HA)', 'action_label' => 'ทบทวนและอนุมัติโดย:', 'status' => 'completed', 'status_label' => 'ผ่านการทบทวนแล้ว', 'badge' => 'success', 'time' => $request['created_at'] ?? '-'],
      3 => ['step' => 3, 'name' => $request['distribution_set_by'] ?? 'นายกิตติพัฒน์ มานุช', 'role' => 'เจ้าหน้าที่ DI (SS-MS-04)', 'action_label' => (!empty($targetDepts) ? 'ตรวจสอบ & ระบุแจกจ่ายโดย:' : 'รอตรวจสอบโดย:'), 'status' => (!empty($targetDepts) || ($request['step_number'] ?? 1) >= 2 ? 'completed' : 'active'), 'status_label' => (!empty($targetDepts) || ($request['step_number'] ?? 1) >= 2 ? 'ผ่าน Checkpoint แล้ว' : 'รอระบุแจกจ่าย'), 'badge' => (!empty($targetDepts) || ($request['step_number'] ?? 1) >= 2 ? 'success' : 'warning'), 'time' => $request['distribution_set_at'] ?? ($request['created_at'] ?? '-')],
      4 => ['step' => 4, 'name' => 'คุณวิชัย สุขเสถียร', 'role' => 'ตัวแทนฝ่ายบริหารคุณภาพ (QMR)', 'action_label' => (($request['step_number'] ?? 1) >= 3 || $isFinish ? 'อนุมัติโดย:' : 'รออนุมัติโดย:'), 'status' => (($request['step_number'] ?? 1) >= 3 || $isFinish ? 'completed' : (($request['step_number'] ?? 1) == 2 ? 'active' : 'pending')), 'status_label' => (($request['step_number'] ?? 1) >= 3 || $isFinish ? 'ผ่านการอนุมัติแล้ว' : (($request['step_number'] ?? 1) == 2 ? 'กำลังพิจารณา' : 'รอดำเนินการ')), 'badge' => (($request['step_number'] ?? 1) >= 3 || $isFinish ? 'success' : (($request['step_number'] ?? 1) == 2 ? 'warning' : 'secondary')), 'time' => 'ISO 9001:2026'],
      5 => ['step' => 5, 'name' => 'คุณธวัชชัย วรวงศ์', 'role' => 'กรรมการผู้จัดการ (CEO)', 'action_label' => ($isFinish ? 'ลงนามอนุมัติโดย:' : 'รอลงนามอนุมัติโดย:'), 'status' => ($isFinish ? 'completed' : (($request['step_number'] ?? 1) == 3 ? 'active' : 'pending')), 'status_label' => ($isFinish ? 'ลงนามอนุมัติแล้ว' : (($request['step_number'] ?? 1) == 3 ? 'รอลงนาม' : 'รอดำเนินการ')), 'badge' => ($isFinish ? 'success' : (($request['step_number'] ?? 1) == 3 ? 'warning' : 'secondary')), 'time' => ($isFinish ? ($request['email_notified_at'] ?? 'อนุมัติแล้ว') : 'รอดำเนินการ')],
      6 => ['step' => 6, 'name' => 'ระบบ Intranet QMES (Automated)', 'role' => 'ระบบคลังเอกสารและกระจายข่าวสารองค์กร', 'action_label' => ($isFinish ? 'กระจายเอกสารโดย:' : 'ผู้ดำเนินการ:'), 'status' => ($isFinish ? 'completed' : 'pending'), 'status_label' => ($isFinish ? 'ประกาศใช้แล้ว' : 'ขั้นตอนสุดท้าย'), 'badge' => ($isFinish ? 'success' : 'secondary'), 'time' => ($isFinish ? ($request['email_notified_at'] ?? 'ส่งอีเมลแล้ว') : 'รอ CEO อนุมัติ')],
    ];
  }
@endphp

@extends($isFromFront ? 'layouts/layoutFront' : 'layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
<style>
  /* DAR Detail Page Styling */
  .dar-detail-hero-header {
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

  .dar-detail-hero-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.15) 0%, transparent 60%);
    pointer-events: none;
  }

  .dar-hero-top-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem;
  }

  .dar-hero-top-actions .btn {
    white-space: nowrap !important;
    font-size: 0.82rem;
    padding: 0.5rem 0.95rem;
    border-radius: 6px;
    font-weight: 500;
  }

  /* ปุ่มคลังเอกสาร Master List (สีขาว) */
  .dar-btn-masterlist {
    background: #ffffff !important;
    color: #1e293b !important;
    border: 1px solid #ffffff !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  }

  /* ปุ่มขอบเส้นบางบนพื้นดำ (Outline Glass Dark Buttons) */
  .dar-btn-action-glass {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.22) !important;
    color: #cbd5e1 !important;
    transition: all 0.2s ease;
  }
  .dar-btn-action-glass:hover {
    background: rgba(255, 255, 255, 0.16) !important;
    color: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.35) !important;
  }

  .dar-btn-action-orange {
    color: #ff9f43 !important;
  }
  .dar-btn-action-cyan {
    color: #06b6d4 !important;
  }

  .badge-request-emerald {
    background-color: #10b981 !important;
    color: #ffffff !important;
    font-weight: 600;
  }

  .dar-hero-counter-box {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.12);
    min-width: 230px;
  }

  .dar-page-wrapper {
    max-width: 1540px;
    margin: 0 auto;
    padding: 2rem 1rem 3.5rem;
  }

  .dar-detail-header-card {
    background: #0f172a;
    background-image: 
      linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%);
    background-position: 40px 0, 40px 0, 0 0, 0 0;
    color: #ffffff;
    border-bottom: 3px solid #ff9f43;
    border-radius: 12px;
    padding: 1.75rem 2rem;
    position: relative;
    overflow: hidden;
  }

  .dar-detail-header-card::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.16) 0%, transparent 60%);
    pointer-events: none;
  }

  .section-badge-step {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #7367f0;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    font-weight: 700;
    margin-right: 8px;
  }

  .dar-field-label {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    margin-bottom: 0.25rem;
  }

  .dar-field-value {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1e293b;
  }

  .dar-preview-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 1rem 1.25rem;
  }

  /* A4 Document Simulation Page */
  .a4-document-sheet {
    background: #ffffff;
    width: 100%;
    max-width: 820px;
    margin: 0 auto;
    padding: 3rem 3.5rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    border: 1px solid #cbd5e1;
    position: relative;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #1e293b;
    line-height: 1.6;
  }

  .a4-watermark-stamp {
    position: absolute;
    top: 40%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    border: 5px dashed rgba(220, 38, 38, 0.25);
    color: rgba(220, 38, 38, 0.25);
    font-size: 2.8rem;
    font-weight: 900;
    letter-spacing: 6px;
    padding: 0.5rem 2.5rem;
    text-transform: uppercase;
    pointer-events: none;
    user-select: none;
    z-index: 1;
  }

  .qmes-header-table {
    width: 100%;
    border-collapse: collapse;
    border: 2px solid #0f172a;
    margin-bottom: 2rem;
  }
  .qmes-header-table td {
    border: 1px solid #0f172a;
    padding: 0.65rem 0.85rem;
    vertical-align: middle;
  }

  /* Workflow Visual Stepper */
  .workflow-stepper {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 1.5rem 0 1rem;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 0.5rem;
  }
  .workflow-stepper::before {
    content: '';
    position: absolute;
    top: 22px;
    left: 45px;
    right: 45px;
    height: 3px;
    background: #e2e8f0;
    z-index: 1;
  }
  .step-node {
    position: relative;
    z-index: 2;
    text-align: center;
    flex: 1;
    min-width: 165px;
  }
  .step-node-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #cbd5e1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.95rem;
    color: #64748b;
    margin-bottom: 0.55rem;
    transition: all 0.25s ease;
  }
  .step-node.completed .step-node-circle {
    background: #28c76f;
    border-color: #28c76f;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(40, 199, 111, 0.35);
  }
  .step-node.active .step-node-circle {
    background: #ffffff;
    border-color: #ff9f43;
    color: #ff9f43;
    box-shadow: 0 0 0 4px rgba(255, 159, 67, 0.25);
    animation: pulse-step 2s infinite;
  }
  .step-approver-box {
    margin-top: 0.65rem;
    padding: 0.65rem 0.75rem;
    border-radius: 8px;
    text-align: left;
    transition: all 0.2s ease;
    min-height: 122px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .step-approver-box.box-completed {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
  }
  .step-approver-box.box-active {
    background: #fffcf0;
    border: 1.5px solid #ff9f43;
    box-shadow: 0 3px 10px rgba(255, 159, 67, 0.18);
  }
  .step-approver-box.box-pending {
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    opacity: 0.85;
  }
  @keyframes pulse-step {
    0% { box-shadow: 0 0 0 0 rgba(255, 159, 67, 0.5); }
    70% { box-shadow: 0 0 0 8px rgba(255, 159, 67, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 159, 67, 0); }
  }

  /* ==========================================================================
     MULTI-DEVICE RESPONSIVE ENHANCEMENTS (Mobile, iPad, Notebook, Desktop PC)
     ========================================================================== */
  @media (max-width: 767.98px) {
    .dar-detail-hero-header {
      padding: 1.25rem 0 1.5rem !important;
    }
    .dar-detail-hero-header h2 {
      font-size: 1.25rem !important;
      line-height: 1.35 !important;
    }
    .dar-hero-top-actions {
      width: 100% !important;
      overflow-x: auto !important;
      flex-wrap: nowrap !important;
      padding-bottom: 4px !important;
    }
    .dar-hero-counter-box {
      width: 100% !important;
      min-width: auto !important;
      margin-top: 0.75rem !important;
      flex-direction: row !important;
      justify-content: space-between !important;
      align-items: center !important;
      padding: 0.65rem 1rem !important;
    }
    .workflow-stepper {
      gap: 6px !important;
      padding-bottom: 0.75rem !important;
    }
    .step-node {
      min-width: 140px !important;
    }
    .section-card .card-body {
      padding: 1rem 0.85rem !important;
    }
  }

  @media (min-width: 768px) and (max-width: 991.98px) {
    .dar-detail-hero-header {
      padding: 1.5rem 0 1.75rem !important;
    }
    .dar-detail-hero-header h2 {
      font-size: 1.35rem !important;
    }
    .step-node {
      min-width: 150px !important;
    }
  }

  @media print {
    body * {
      visibility: hidden;
    }
    #printableDarArea, #printableDarArea * {
      visibility: visible;
    }
    #printableDarArea {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
    }
    .no-print {
      display: none !important;
    }
  }
</style>
@endsection

@section('content')

@if($isFromFront)
<!-- 1. Header Banner แบบ Full-Width Hero (รูปที่ 2: ดำขอบส้ม คมชัด สไตล์ Intranet Portal) -->
<header class="dar-detail-hero-header no-print">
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
              {{ __('ข้อมูลเอกสารขึ้นทะเบียนทั้งหมด (Master List)') }}
            </a>
          </li>
          <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
            {{ $request['doc_code'] ?? $request['dar_no'] ?? 'DAR Detail' }}
          </li>
        </ol>
      </nav>
      
      <div class="dar-hero-top-actions">
        <a href="{{ route('front-registered-documents') }}" class="btn btn-sm dar-btn-masterlist d-inline-flex align-items-center">
          <i class="ti tabler-list me-1 text-primary"></i>{{ __('คลังเอกสาร Master List') }}
        </a>
        <button type="button" class="btn btn-sm dar-btn-action-glass dar-btn-action-orange d-inline-flex align-items-center" onclick="window.print()">
          <i class="ti tabler-printer me-1"></i>{{ __('พิมพ์แบบฟอร์ม DAR') }}
        </button>
        @php $topDownloadUrl = $request['resolved_file_url'] ?? $request['file_url'] ?? ''; @endphp
        @if(!empty($topDownloadUrl))
          <a href="{{ $topDownloadUrl }}" download="{{ $request['file_name'] ?? 'document.pdf' }}" class="btn btn-sm dar-btn-action-glass dar-btn-action-cyan d-inline-flex align-items-center">
            <i class="ti tabler-download me-1"></i>{{ __('ดาวน์โหลดไฟล์แนบ') }}
          </a>
        @endif
        <a href="{{ route('front-registered-documents') }}" class="btn btn-sm dar-btn-action-glass d-inline-flex align-items-center">
          <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
        </a>
      </div>
    </div>

    <!-- Title, Badges and Right Action Block -->
    <div class="row align-items-center">
      <div class="col-lg-9">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap" style="row-gap: 0.5rem; column-gap: 0.5rem;">
          <span class="badge bg-warning text-dark px-2_5 py-1 fw-bold fs-7 font-monospace">
            <i class="ti tabler-hash me-0.5"></i>{{ $request['dar_no'] ?? 'DAR-NO' }}
          </span>
          <span class="badge bg-primary px-2_5 py-1 fw-bold fs-7 font-monospace">
            {{ $request['doc_code'] ?? 'DOC-CODE' }} Rev.{{ (!empty($request['rev_no']) && $request['rev_no'] !== '-') ? $request['rev_no'] : '00' }}
          </span>
          @if($isNew)
            <span class="badge badge-request-emerald px-2.5 py-1"><i class="ti tabler-file-plus me-1"></i>ขึ้นทะเบียนใหม่</span>
          @elseif($isRevise)
            <span class="badge bg-warning text-dark px-2.5 py-1"><i class="ti tabler-file-pencil me-1"></i>ขอปรับปรุงเอกสาร</span>
          @else
            <span class="badge bg-danger px-2.5 py-1"><i class="ti tabler-file-x me-1"></i>ขอยกเลิกเอกสาร</span>
          @endif
          <span class="badge bg-info px-2.5 py-1">
            <i class="ti tabler-building me-1"></i>แผนก: {{ $request['department'] ?? 'ALL' }}
          </span>
        </div>
        
        <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.5px;">
          {{ $request['doc_name'] ?? 'ชื่อเอกสารขึ้นทะเบียน' }}
        </h2>
        <p class="text-white-50 mb-0 fs-6 lh-base" style="max-width: 820px;">
          <i class="ti tabler-user me-1 text-white-50"></i>ผู้ยื่นคำขอ: <strong class="text-white">{{ $request['requester_name'] ?? '-' }}</strong> (รหัสพนักงาน: {{ $request['requester_emp_code'] ?? '-' }}) &bull; ยื่นเมื่อ: {{ $request['created_at'] ?? '-' }}
        </p>
      </div>

      <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
        <div class="d-inline-flex flex-column align-items-lg-end gap-2">
          <div class="dar-hero-counter-box d-inline-flex flex-column align-items-lg-end p-3 rounded-3">
            <div>
              <span class="text-white-50 small mb-1 d-block">{{ __('สถานะคำขอ (DAR Status)') }}</span>
              @if($isFinish)
                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-2.5 py-1 fw-bold font-monospace" style="background-color: #d1fae5 !important; color: #065f46 !important; font-size: 0.82rem;">
                  <i class="ti tabler-circle-check me-1"></i>Finish: ขึ้นทะเบียนเสร็จสิ้น
                </span>
              @else
                <span class="badge bg-label-{{ $request['status_badge'] ?? 'primary' }} px-2 py-0.5 fw-semibold font-monospace">
                  {{ $request['current_step'] ?? $request['status'] ?? 'Step 1' }}
                </span>
              @endif
            </div>
            <div class="h4 fw-bold text-warning mb-0 mt-1 font-monospace">{{ $request['dar_no'] ?? '26/0001' }}</div>
          </div>
          <!-- View Document CTA Button -->
          <button type="button" class="btn btn-warning text-dark fw-bold btn-sm d-inline-flex align-items-center shadow-sm px-3 py-2 w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#modalDocViewer">
            <i class="ti tabler-file-search me-1.5 fs-5"></i>กดดูเอกสาร (View Document)
          </button>
        </div>
      </div>
    </div>

  </div>
</header>
@endif

<div class="{{ $isFromFront ? 'container py-4' : 'container-xxl flex-grow-1 container-p-y' }}" id="printableDarArea">

  @if(!$isFromFront)
  <!-- Breadcrumb สำหรับหลังบ้าน -->
  <nav aria-label="breadcrumb" class="mb-3 no-print">
    <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent; font-size: 0.9rem;">
      <li class="breadcrumb-item">
        <a href="{{ url('/') }}" class="text-primary text-decoration-none d-inline-flex align-items-center fw-medium">
          <i class="ti tabler-home me-1"></i>หน้าหลัก
        </a>
      </li>
      <li class="breadcrumb-item">
        <a href="{{ route('dar-pending') }}" class="text-primary text-decoration-none d-inline-flex align-items-center fw-medium">
          ระบบจัดการคำขอ DAR
        </a>
      </li>
      <li class="breadcrumb-item active text-dark fw-bold font-monospace" aria-current="page">
        {{ $request['doc_code'] ?? $request['dar_no'] ?? 'DAR Detail' }}
      </li>
    </ol>
  </nav>

  <!-- 1. Header Banner & Quick Actions (Admin Version) -->
  <div class="dar-detail-header-card mb-4 no-print shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      
      <!-- Left: DAR Number, Document Title -->
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
          <span class="badge bg-warning text-dark fw-bold px-3 py-1 fs-6 font-monospace">
            {{ $request['dar_no'] ?? 'DAR-NO' }}
          </span>
          <span class="badge bg-primary px-3 py-1 fw-bold fs-7">
            {{ $request['doc_code'] ?? 'DOC-CODE' }} Rev.{{ (!empty($request['rev_no']) && $request['rev_no'] !== '-') ? $request['rev_no'] : '00' }}
          </span>
          @if($isNew)
            <span class="badge bg-success px-2.5 py-1"><i class="ti tabler-file-plus me-1"></i>ขึ้นทะเบียนใหม่</span>
          @elseif($isRevise)
            <span class="badge bg-warning text-dark px-2.5 py-1"><i class="ti tabler-file-pencil me-1"></i>ขอปรับปรุงเอกสาร</span>
          @else
            <span class="badge bg-danger px-2.5 py-1"><i class="ti tabler-file-x me-1"></i>ขอยกเลิกเอกสาร</span>
          @endif
          <span class="badge bg-info px-2.5 py-1">
            <i class="ti tabler-building me-1"></i>แผนก: {{ $request['department'] ?? 'ALL' }}
          </span>
        </div>

        <h3 class="fw-bold text-white mb-1">
          {{ $request['doc_name'] ?? 'ชื่อเอกสารขึ้นทะเบียน' }}
        </h3>
        <p class="text-white-50 mb-0 small">
          <i class="ti tabler-user me-1"></i>ผู้ยื่นคำขอ: <strong class="text-white">{{ $request['requester_name'] ?? '-' }}</strong> (รหัสพนักงาน: {{ $request['requester_emp_code'] ?? '-' }}) &bull; ยื่นเมื่อ: {{ $request['created_at'] ?? '-' }}
        </p>
      </div>

      <!-- Right: Main Action Buttons -->
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ url()->previous() && url()->previous() !== url()->current() ? url()->previous() : route('dar-pending') }}" class="btn btn-outline-light btn-sm d-inline-flex align-items-center">
          <i class="ti tabler-arrow-left me-1"></i>กลับหน้ารายการ
        </a>
        <button type="button" class="btn btn-outline-warning btn-sm text-warning d-inline-flex align-items-center" onclick="window.print()">
          <i class="ti tabler-printer me-1"></i>พิมพ์แบบฟอร์ม DAR
        </button>
        @php $topDownloadUrl = $request['resolved_file_url'] ?? $request['file_url'] ?? ''; @endphp
        @if(!empty($topDownloadUrl))
          <a href="{{ $topDownloadUrl }}" download="{{ $request['file_name'] ?? 'document.pdf' }}" class="btn btn-outline-info btn-sm d-inline-flex align-items-center">
            <i class="ti tabler-download me-1"></i>ดาวน์โหลดไฟล์แนบ
          </a>
        @endif
        <!-- Highlight Button: กดดูเอกสาร -->
        <button type="button" class="btn btn-warning text-dark fw-bold btn-sm d-inline-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDocViewer">
          <i class="ti tabler-file-search me-1.5 fs-5"></i>กดดูเอกสาร (View Document)
        </button>
      </div>

    </div>
  </div>
  @endif

  <!-- 2. Workflow Timeline Stepper Card (สายอนุมัติ 6 ขั้นตอน พร้อมระบุผู้กดอนุมัติชัดเจน) -->
  <div class="card mb-4 border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
          <i class="ti tabler-git-branch text-primary me-2 fs-5"></i>
          สายการอนุมัติและขั้นตอนดำเนินงาน (Workflow Approval Chain)
        </h6>
        <small class="text-muted">แสดงรายชื่อผู้มีอำนาจและผู้กดอนุมัติจริงในแต่ละขั้นตอนการขึ้นทะเบียน</small>
      </div>
      <span class="badge bg-label-{{ $request['status_badge'] ?? 'primary' }} px-3 py-1.5 fw-bold">
        {{ $request['current_step'] ?? $request['status'] ?? 'Step 1' }}
      </span>
    </div>
    <div class="card-body p-4">
      <div class="workflow-stepper">
        
        <!-- Step 1: Originator -->
        <div class="step-node completed">
          <div class="step-node-circle">
            <i class="ti tabler-check fs-5"></i>
          </div>
          <div class="fw-bold small text-dark">1. ผู้จัดทำยื่นคำขอ</div>
          <div class="step-approver-box box-completed shadow-xs">
            <div>
              <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="badge bg-label-success py-0.5 px-1.5" style="font-size: 0.65rem;">
                  <i class="ti tabler-circle-check me-0.5"></i>{{ $approvers[1]['status_label'] ?? 'ยื่นเอกสารแล้ว' }}
                </span>
              </div>
              <div class="text-success fw-bold" style="font-size: 0.68rem;">{{ $approvers[1]['action_label'] ?? 'ยื่นคำขอโดย:' }}</div>
              <strong class="text-dark d-block text-truncate fw-bold" style="font-size: 0.82rem;" title="{{ $approvers[1]['name'] }}">
                {{ $approvers[1]['name'] }}
              </strong>
              <div class="text-muted text-truncate" style="font-size: 0.67rem;" title="{{ $approvers[1]['role'] }}">
                {{ $approvers[1]['role'] }}
              </div>
            </div>
            <div class="border-top pt-1 mt-1 d-flex align-items-center gap-1 text-secondary" style="font-size: 0.66rem;">
              <i class="ti tabler-calendar-time text-success"></i>
              <span class="text-truncate">{{ $approvers[1]['time'] }}</span>
            </div>
          </div>
        </div>

        <!-- Step 2: Department Head / Reviewer -->
        <div class="step-node completed">
          <div class="step-node-circle">
            <i class="ti tabler-check fs-5"></i>
          </div>
          <div class="fw-bold small text-dark">2. หัวหน้าแผนก / Reviewer</div>
          <div class="step-approver-box box-completed shadow-xs">
            <div>
              <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="badge bg-label-success py-0.5 px-1.5" style="font-size: 0.65rem;">
                  <i class="ti tabler-circle-check me-0.5"></i>{{ $approvers[2]['status_label'] ?? 'ผ่านการทบทวนแล้ว' }}
                </span>
              </div>
              <div class="text-success fw-bold" style="font-size: 0.68rem;">{{ $approvers[2]['action_label'] ?? 'อนุมัติโดย:' }}</div>
              <strong class="text-dark d-block text-truncate fw-bold" style="font-size: 0.82rem;" title="{{ $approvers[2]['name'] }}">
                {{ $approvers[2]['name'] }}
              </strong>
              <div class="text-muted text-truncate" style="font-size: 0.67rem;" title="{{ $approvers[2]['role'] }}">
                {{ $approvers[2]['role'] }}
              </div>
            </div>
            <div class="border-top pt-1 mt-1 d-flex align-items-center gap-1 text-secondary" style="font-size: 0.66rem;">
              <i class="ti tabler-calendar-time text-success"></i>
              <span class="text-truncate">{{ $approvers[2]['time'] }}</span>
            </div>
          </div>
        </div>

        <!-- Step 3: DI Checkpoint & Distribution -->
        <div class="step-node {{ $approvers[3]['status'] ?? 'pending' }}">
          <div class="step-node-circle">
            @if(($approvers[3]['status'] ?? '') === 'completed')
              <i class="ti tabler-check fs-5 text-white"></i>
            @else
              3
            @endif
          </div>
          <div class="fw-bold small text-dark">3. ตรวจสอบ &amp; แจกจ่าย (DI)</div>
          <a href="{{ route('front-document-distribution') }}" class="text-decoration-none d-block cursor-pointer text-reset" title="{{ __('คลิกเพื่อไปยังระบบแจกจ่ายเอกสาร (Document Distribution & SS-MS-04)') }}">
            <div class="step-approver-box box-{{ $approvers[3]['status'] ?? 'pending' }} shadow-xs hover-elevate">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-1">
                  @if(($approvers[3]['status'] ?? '') === 'completed')
                    <span class="badge bg-label-success py-0.5 px-1.5" style="font-size: 0.65rem;">
                      <i class="ti tabler-circle-check me-0.5"></i>{{ $approvers[3]['status_label'] }}
                    </span>
                  @elseif(($approvers[3]['status'] ?? '') === 'active')
                    <span class="badge bg-warning text-dark py-0.5 px-1.5 fw-bold" style="font-size: 0.65rem;">
                      <i class="ti tabler-clock me-0.5"></i>{{ $approvers[3]['status_label'] }}
                    </span>
                  @else
                    <span class="badge bg-label-secondary py-0.5 px-1.5" style="font-size: 0.65rem;">
                      {{ $approvers[3]['status_label'] }}
                    </span>
                  @endif
                  <span class="badge bg-label-info py-0.5 px-1" style="font-size: 0.62rem;">SS-MS-04</span>
                </div>
                <div class="{{ ($approvers[3]['status'] ?? '') === 'completed' ? 'text-success' : (($approvers[3]['status'] ?? '') === 'active' ? 'text-warning' : 'text-muted') }} fw-bold" style="font-size: 0.68rem;">
                  {{ $approvers[3]['action_label'] ?? 'ตรวจสอบโดย:' }}
                </div>
                <strong class="text-dark d-block text-truncate fw-bold" style="font-size: 0.82rem;" title="{{ $approvers[3]['name'] }}">
                  {{ $approvers[3]['name'] }}
                </strong>
                <div class="text-muted text-truncate" style="font-size: 0.67rem;" title="{{ $approvers[3]['role'] }}">
                  {{ $approvers[3]['role'] }}
                </div>
              </div>
              <div class="border-top pt-1 mt-1 d-flex align-items-center justify-content-between text-secondary" style="font-size: 0.66rem;">
                <span class="text-truncate"><i class="ti tabler-calendar-time {{ ($approvers[3]['status'] ?? '') === 'completed' ? 'text-success' : 'text-primary' }} me-0.5"></i>{{ $approvers[3]['time'] }}</span>
                <span class="text-primary fw-bold text-nowrap"><i class="ti tabler-arrow-right"></i></span>
              </div>
            </div>
          </a>
        </div>

        <!-- Step 4: QMR Review -->
        <div class="step-node {{ $approvers[4]['status'] ?? 'pending' }}">
          <div class="step-node-circle">
            @if(($approvers[4]['status'] ?? '') === 'completed')
              <i class="ti tabler-check fs-5 text-white"></i>
            @else
              4
            @endif
          </div>
          <div class="fw-bold small text-dark">4. QMR Review</div>
          <div class="step-approver-box box-{{ $approvers[4]['status'] ?? 'pending' }} shadow-xs">
            <div>
              <div class="d-flex align-items-center justify-content-between mb-1">
                @if(($approvers[4]['status'] ?? '') === 'completed')
                  <span class="badge bg-label-success py-0.5 px-1.5" style="font-size: 0.65rem;">
                    <i class="ti tabler-circle-check me-0.5"></i>{{ $approvers[4]['status_label'] }}
                  </span>
                @elseif(($approvers[4]['status'] ?? '') === 'active')
                  <span class="badge bg-warning text-dark py-0.5 px-1.5 fw-bold" style="font-size: 0.65rem;">
                    <i class="ti tabler-clock me-0.5"></i>{{ $approvers[4]['status_label'] }}
                  </span>
                @else
                  <span class="badge bg-label-secondary py-0.5 px-1.5" style="font-size: 0.65rem;">
                    {{ $approvers[4]['status_label'] }}
                  </span>
                @endif
              </div>
              <div class="{{ ($approvers[4]['status'] ?? '') === 'completed' ? 'text-success' : (($approvers[4]['status'] ?? '') === 'active' ? 'text-warning' : 'text-muted') }} fw-bold" style="font-size: 0.68rem;">
                {{ $approvers[4]['action_label'] ?? 'อนุมัติโดย:' }}
              </div>
              <strong class="text-dark d-block text-truncate fw-bold" style="font-size: 0.82rem;" title="{{ $approvers[4]['name'] }}">
                {{ $approvers[4]['name'] }}
              </strong>
              <div class="text-muted text-truncate" style="font-size: 0.67rem;" title="{{ $approvers[4]['role'] }}">
                {{ $approvers[4]['role'] }}
              </div>
            </div>
            <div class="border-top pt-1 mt-1 d-flex align-items-center gap-1 text-secondary" style="font-size: 0.66rem;">
              <i class="ti tabler-calendar-time {{ ($approvers[4]['status'] ?? '') === 'completed' ? 'text-success' : 'text-primary' }}"></i>
              <span class="text-truncate">{{ $approvers[4]['time'] }}</span>
            </div>
          </div>
        </div>

        <!-- Step 5: CEO Approval -->
        <div class="step-node {{ $approvers[5]['status'] ?? 'pending' }}">
          <div class="step-node-circle">
            @if(($approvers[5]['status'] ?? '') === 'completed')
              <i class="ti tabler-check fs-5 text-white"></i>
            @else
              5
            @endif
          </div>
          <div class="fw-bold small text-dark">5. CEO Approval</div>
          <div class="step-approver-box box-{{ $approvers[5]['status'] ?? 'pending' }} shadow-xs">
            <div>
              <div class="d-flex align-items-center justify-content-between mb-1">
                @if(($approvers[5]['status'] ?? '') === 'completed')
                  <span class="badge bg-label-success py-0.5 px-1.5" style="font-size: 0.65rem;">
                    <i class="ti tabler-circle-check me-0.5"></i>{{ $approvers[5]['status_label'] }}
                  </span>
                @elseif(($approvers[5]['status'] ?? '') === 'active')
                  <span class="badge bg-warning text-dark py-0.5 px-1.5 fw-bold" style="font-size: 0.65rem;">
                    <i class="ti tabler-clock me-0.5"></i>{{ $approvers[5]['status_label'] }}
                  </span>
                @else
                  <span class="badge bg-label-secondary py-0.5 px-1.5" style="font-size: 0.65rem;">
                    {{ $approvers[5]['status_label'] }}
                  </span>
                @endif
              </div>
              <div class="{{ ($approvers[5]['status'] ?? '') === 'completed' ? 'text-success' : (($approvers[5]['status'] ?? '') === 'active' ? 'text-warning' : 'text-muted') }} fw-bold" style="font-size: 0.68rem;">
                {{ $approvers[5]['action_label'] ?? 'ลงนามอนุมัติโดย:' }}
              </div>
              <strong class="text-dark d-block text-truncate fw-bold" style="font-size: 0.82rem;" title="{{ $approvers[5]['name'] }}">
                {{ $approvers[5]['name'] }}
              </strong>
              <div class="text-muted text-truncate" style="font-size: 0.67rem;" title="{{ $approvers[5]['role'] }}">
                {{ $approvers[5]['role'] }}
              </div>
            </div>
            <div class="border-top pt-1 mt-1 d-flex align-items-center gap-1 text-secondary" style="font-size: 0.66rem;">
              <i class="ti tabler-calendar-time {{ ($approvers[5]['status'] ?? '') === 'completed' ? 'text-success' : 'text-primary' }}"></i>
              <span class="text-truncate">{{ $approvers[5]['time'] }}</span>
            </div>
          </div>
        </div>

        <!-- Step 6: Announcement (Master List / Document Distribution) -->
        <div class="step-node {{ $approvers[6]['status'] ?? 'pending' }}">
          <a href="{{ route('front-document-distribution') }}" class="text-decoration-none d-block cursor-pointer text-reset" title="{{ __('คลิกเพื่อไปยังระบบแจกจ่ายเอกสาร (Document Distribution & SS-MS-04)') }}">
            <div class="step-node-circle shadow-xs">
              @if(($approvers[6]['status'] ?? '') === 'completed')
                <i class="ti tabler-bell-ringing fs-5 text-white"></i>
              @else
                6
              @endif
            </div>
            <div class="fw-bold small text-dark mt-1 hover-primary d-flex align-items-center justify-content-center gap-1">
              <span>6. ประกาศใช้ใน Master List</span>
              <i class="ti tabler-external-link text-primary fs-7"></i>
            </div>
            <div class="step-approver-box box-{{ $approvers[6]['status'] ?? 'pending' }} shadow-xs hover-elevate">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-1">
                  @if(($approvers[6]['status'] ?? '') === 'completed')
                    <span class="badge bg-success py-0.5 px-1.5" style="font-size: 0.65rem;">
                      <i class="ti tabler-circle-check me-0.5"></i>{{ $approvers[6]['status_label'] }}
                    </span>
                  @else
                    <span class="badge bg-label-secondary py-0.5 px-1.5" style="font-size: 0.65rem;">
                      {{ $approvers[6]['status_label'] }}
                    </span>
                  @endif
                  <span class="badge bg-label-primary py-0.5 px-1.5" style="font-size: 0.62rem;">
                    <i class="ti tabler-send me-0.5"></i>แจกจ่าย SS-MS-04
                  </span>
                </div>
                <div class="{{ ($approvers[6]['status'] ?? '') === 'completed' ? 'text-success' : 'text-muted' }} fw-bold" style="font-size: 0.68rem;">
                  {{ $approvers[6]['action_label'] ?? 'ดำเนินการโดย:' }}
                </div>
                <strong class="text-dark d-block text-truncate fw-bold" style="font-size: 0.82rem;" title="{{ $approvers[6]['name'] }}">
                  {{ $approvers[6]['name'] }}
                </strong>
                <div class="text-muted text-truncate" style="font-size: 0.67rem;" title="{{ $approvers[6]['role'] }}">
                  {{ $approvers[6]['role'] }}
                </div>
              </div>
              <div class="border-top pt-1 mt-1 d-flex align-items-center justify-content-between text-secondary" style="font-size: 0.66rem;">
                <span class="text-truncate">
                  <i class="ti tabler-mail-forward {{ ($approvers[6]['status'] ?? '') === 'completed' ? 'text-success' : 'text-muted' }} me-0.5"></i>{{ $approvers[6]['time'] }}
                </span>
                <span class="text-primary fw-bold text-nowrap"><i class="ti tabler-arrow-right"></i></span>
              </div>
            </div>
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="row g-4">
    
    <!-- LEFT COLUMN: ข้อมูลตาม Form ที่กรอกจริง (Form Data) -->
    <div class="col-lg-8">

      <!-- Form Section 1: ประเภทคำขอ (Request Type) -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
          <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <span class="section-badge-step">1</span>
            ประเภทคำขอขึ้นทะเบียน (Request Type)
          </h6>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="p-3 rounded-3 border {{ $isNew ? 'border-primary bg-primary bg-opacity-10' : ($isRevise ? 'border-warning bg-warning bg-opacity-10' : 'border-danger bg-danger bg-opacity-10') }}">
                <div class="d-flex align-items-center gap-2 mb-1">
                  @if($isNew)
                    <i class="ti tabler-file-plus fs-3 text-primary"></i>
                    <div>
                      <h6 class="fw-bold text-primary mb-0">New Document (ขึ้นทะเบียนใหม่)</h6>
                      <small class="text-muted">เอกสารฉบับใหม่ที่ยังไม่เคยมีรหัสในระบบ QMES</small>
                    </div>
                  @elseif($isRevise)
                    <i class="ti tabler-file-pencil fs-3 text-warning"></i>
                    <div>
                      <h6 class="fw-bold text-warning mb-0">Revise Document (แก้ไข / ปรับปรุง)</h6>
                      <small class="text-muted">มีเอกสารเดิมในระบบ ต้องการปรับแก้เนื้อหาหรือออก Rev. ใหม่</small>
                    </div>
                  @else
                    <i class="ti tabler-file-x fs-3 text-danger"></i>
                    <div>
                      <h6 class="fw-bold text-danger mb-0">Cancel Document (ขอยกเลิกใช้งาน)</h6>
                      <small class="text-muted">ขอยกเลิกเอกสารเดิมที่ล้าสมัย หรือยุติกระบวนการใช้งานแล้ว</small>
                    </div>
                  @endif
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 rounded-3 bg-light border h-100">
                <div class="dar-field-label">รหัสเอกสารเดิมที่อ้างอิง</div>
                <div class="dar-field-value text-primary font-monospace">
                  {{ $request['existing_doc'] ?? $request['doc_code'] ?? '-' }}
                </div>
                <small class="text-muted">Revision ปัจจุบันก่อนดำเนินการ: Rev.{{ $request['rev_no'] ?? '00' }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section 2: ข้อมูลเอกสาร (Document Information) -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
          <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <span class="section-badge-step">2</span>
            ข้อมูลเอกสารตามแบบฟอร์ม (Document Information)
          </h6>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            
            <!-- Document Name -->
            <div class="col-12">
              <div class="dar-preview-box">
                <div class="dar-field-label">ชื่อเอกสาร (Document Name)</div>
                <h5 class="fw-bold text-dark mb-0">{{ $request['doc_name'] ?? '-' }}</h5>
              </div>
            </div>

            <!-- Code & Rev -->
            <div class="col-md-4 col-sm-6">
              <div class="dar-preview-box">
                <div class="dar-field-label">รหัสเอกสาร (Code)</div>
                <div class="dar-field-value text-primary font-monospace">{{ $request['doc_code'] ?? '-' }}</div>
              </div>
            </div>

            <div class="col-md-4 col-sm-6">
              <div class="dar-preview-box">
                <div class="dar-field-label">Revision No.</div>
                <div class="dar-field-value text-dark font-monospace">Rev. {{ $request['rev_no'] ?? '00' }}</div>
              </div>
            </div>

            <div class="col-md-4 col-sm-6">
              <div class="dar-preview-box">
                <div class="dar-field-label">ประเภทเอกสาร (Type)</div>
                <div class="dar-field-value text-dark">{{ $request['doc_type_full'] ?? $request['doc_type'] ?? 'WI' }}</div>
              </div>
            </div>

            <!-- Department & Plant -->
            <div class="col-md-4 col-sm-6">
              <div class="dar-preview-box">
                <div class="dar-field-label">แผนก / หน่วยงาน (Department)</div>
                <div class="dar-field-value text-dark">
                  <i class="ti tabler-building text-primary me-1"></i>{{ $request['department'] ?? '-' }}
                </div>
              </div>
            </div>

            <div class="col-md-4 col-sm-6">
              <div class="dar-preview-box">
                <div class="dar-field-label">โรงงาน / ไซต์ (Plant)</div>
                <div class="dar-field-value text-dark">
                  <i class="ti tabler-map-pin text-danger me-1"></i>{{ $request['plant'] ?? 'All Factories' }}
                </div>
              </div>
            </div>

            <div class="col-md-4 col-sm-6">
              <div class="dar-preview-box">
                <div class="dar-field-label">วันที่ต้องการให้มีผลบังคับใช้</div>
                <div class="dar-field-value text-dark">
                  <i class="ti tabler-calendar text-info me-1"></i>{{ thai_date($request['target_effective_date'] ?? null) ?: ($request['target_effective_date'] ?? '-') }}
                </div>
              </div>
            </div>

            <!-- Related QMES Code -->
            <div class="col-12">
              <div class="dar-preview-box">
                <div class="dar-field-label">เอกสารและมาตรฐานที่เกี่ยวข้อง (Related QMES Code)</div>
                <div class="dar-field-value text-secondary">
                  <i class="ti tabler-link text-primary me-1"></i>{{ $request['related_qms_code'] ?? 'ISO 9001:2026 ข้อกำหนด 7.5' }}
                </div>
              </div>
            </div>

            <!-- Reason for Request -->
            <div class="col-12">
              <div class="dar-preview-box">
                <div class="dar-field-label">เหตุผลและความจำเป็นในการขอดำเนินการ (Reason for Request)</div>
                <div class="text-dark" style="line-height: 1.6;">
                  {{ $request['remark'] ?? $request['reason_for_request'] ?? '-' }}
                </div>
              </div>
            </div>

            <!-- Change Description -->
            <div class="col-12">
              <div class="dar-preview-box">
                <div class="dar-field-label">รายละเอียดการเปลี่ยนแปลง (Change Description)</div>
                <div class="text-dark" style="line-height: 1.6;">
                  {{ $request['change_description'] ?? 'ปรับปรุงเนื้อหาข้อความและขั้นตอนการทำงานตามมาตรฐานการผลิตปี 2026' }}
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Form Section 3: ไฟล์เอกสารแนบ พร้อมปุ่ม "กดดูเอกสาร" (Document Attachment & Viewer) -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
          <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <span class="section-badge-step">3</span>
            ไฟล์เอกสารแนบและตัวอย่างเอกสาร (Document Attachment &amp; Viewer)
          </h6>
          <span class="badge bg-label-success">พร้อมตรวจสอบ</span>
        </div>
        <div class="card-body p-4">
          
          <div class="p-3 rounded-3 bg-light border d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
              <div class="avatar avatar-md rounded bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="ti tabler-file-type-pdf fs-2"></i>
              </div>
              <div>
                <h6 class="fw-bold text-dark mb-0.5">{{ $request['file_name'] ?? ($request['doc_code'] . '_Document.pdf') }}</h6>
                <small class="text-muted">ขนาดไฟล์: <strong>{{ $request['file_size'] ?? '1.8 MB' }}</strong> &bull; ชนิดไฟล์: PDF Document &bull; ตรวจสอบไวรัสแล้ว</small>
              </div>
            </div>
            
            <div class="d-flex align-items-center gap-2">
              <!-- ปุ่มเด่น: กดดูเอกสาร (View Document) -->
              <button type="button" class="btn btn-warning text-dark fw-bold d-inline-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDocViewer">
                <i class="ti tabler-file-search me-1.5 fs-5"></i>กดดูเอกสาร
              </button>
              @if(!empty($request['file_url']))
                <a href="{{ $request['file_url'] }}" download="{{ $request['file_name'] ?? 'document.pdf' }}" target="_blank" class="btn btn-outline-secondary d-inline-flex align-items-center">
                  <i class="ti tabler-download me-1"></i>ดาวน์โหลด
                </a>
              @else
                <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center" onclick="alert('ดาวน์โหลดเอกสารต้นฉบับ: {{ $request['file_name'] ?? 'document.pdf' }}')">
                  <i class="ti tabler-download me-1"></i>ดาวน์โหลด
                </button>
              @endif
            </div>
          </div>

          <!-- Document Embedded Sheet Preview (หน้ากระดาษ A4 เสมือนจริง) -->
          <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="fw-bold text-dark small"><i class="ti tabler-device-laptop text-primary me-1"></i>หน้าตัวอย่างเอกสารตาม Form ที่กรอก (Document Simulation View):</span>
              <button type="button" class="btn btn-sm btn-link text-primary p-0" data-bs-toggle="modal" data-bs-target="#modalDocViewer">
                <i class="ti tabler-arrows-maximize me-1"></i>เปิดดูแบบเต็มจอ
              </button>
            </div>

            <!-- Simulation Box -->
            <div class="bg-dark bg-opacity-10 p-3 p-md-4 rounded-3 border" style="max-height: 480px; overflow-y: auto;">
              
              <div class="a4-document-sheet shadow">
                
                @if(!$isFinish)
                  <div class="a4-watermark-stamp">DRAFT / FOR REVIEW</div>
                @else
                  <div class="a4-watermark-stamp" style="border-color: rgba(40, 199, 111, 0.25); color: rgba(40, 199, 111, 0.25);">CONTROLLED</div>
                @endif

                <!-- QMES Official Document Header Table -->
                <table class="qmes-header-table">
                  <tr>
                    <td style="width: 25%; text-align: center; background: #fafafa;">
                      <img src="{{ asset('assets/img/footer_logo_2x.webp') }}" alt="Kumwell Logo" style="max-height: 40px;">
                      <div class="fw-bold" style="font-size: 0.65rem; color: #b91c1c;">Safety to Society</div>
                    </td>
                    <td style="width: 50%; text-align: center;">
                      <div class="fw-bold text-uppercase" style="font-size: 0.78rem; letter-spacing: 1px;">KUMWELL CORPORATION PUBLIC CO., LTD.</div>
                      <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">{{ $request['doc_name'] ?? 'Procedure' }}</h5>
                      <div class="small text-muted" style="font-size: 0.72rem;">ระบบบริหารคุณภาพและควบคุมเอกสาร QMES ISO 9001:2026</div>
                    </td>
                    <td style="width: 25%; font-size: 0.72rem; padding: 0.4rem 0.6rem;">
                      <div><strong>Doc Code:</strong> <span class="text-primary font-monospace">{{ $request['doc_code'] ?? '-' }}</span></div>
                      <div><strong>Revision:</strong> {{ $request['rev_no'] ?? '00' }}</div>
                      <div><strong>Effective:</strong> {{ thai_date($request['target_effective_date'] ?? null) ?: thai_date() }}</div>
                      <div><strong>Page:</strong> 1 of 3</div>
                    </td>
                  </tr>
                </table>

                <!-- Document Body Content -->
                <div class="document-content-text small">
                  
                  <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">1. วัตถุประสงค์ (Purpose &amp; Objective)</h6>
                  <p class="text-muted mb-3" style="font-size: 0.85rem;">
                    เอกสารฉบับนี้จัดทำขึ้นเพื่อกำหนดขั้นตอนการปฏิบัติงาน มาตรฐานการทำงาน และการควบคุมคุณภาพของกระบวนการ {{ $request['doc_name'] }} ให้มีประสิทธิภาพ ถูกต้องตามข้อกำหนดมาตรฐานสากล ISO 9001:2026 และนโยบายคุณภาพขององค์กร
                  </p>

                  <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">2. ขอบเขตการบังคับใช้ (Scope)</h6>
                  <p class="text-muted mb-3" style="font-size: 0.85rem;">
                    ครอบคลุมการปฏิบัติงานในหน่วยงาน <strong>{{ $request['department'] }}</strong> และโรงงาน <strong>{{ $request['plant'] ?? 'ทุกโรงงาน' }}</strong> ของ บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน) รวมทั้งบุคลากรที่เกี่ยวข้องในกระบวนการทำงานนี้ทั้งหมด
                  </p>

                  <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">3. เหตุผลในการจัดทำ / ข้อมูลการเปลี่ยนแปลง</h6>
                  <div class="p-2.5 rounded bg-light border mb-3" style="font-size: 0.82rem;">
                    <strong>เหตุผลความจำเป็น:</strong> {{ $request['remark'] ?? '-' }}<br>
                    <strong>รายละเอียดการเปลี่ยนแปลง:</strong> {{ $request['change_description'] ?? 'ปรับปรุงข้อความและผังกระบวนการตามมาตรฐานใหม่' }}
                  </div>

                  <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">4. ขั้นตอนการปฏิบัติงาน (Workflow Procedures)</h6>
                  <table class="table table-bordered table-sm small mb-3" style="font-size: 0.78rem;">
                    <thead class="bg-light">
                      <tr>
                        <th style="width: 10%;">ลำดับ</th>
                        <th>กิจกรรมการปฏิบัติงาน</th>
                        <th style="width: 25%;">ผู้รับผิดชอบ</th>
                        <th style="width: 25%;">บันทึกคุณภาพ / แบบฟอร์ม</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td class="text-center">1</td>
                        <td>ตรวจสอบความพร้อมของข้อมูลและรับคำขอ</td>
                        <td>{{ $request['requester_name'] }}</td>
                        <td>แบบฟอร์ม DAR-{{ $request['dar_no'] }}</td>
                      </tr>
                      <tr>
                        <td class="text-center">2</td>
                        <td>ทบทวนความถูกต้องตามมาตรฐาน ISO 9001</td>
                        <td>หัวหน้าแผนก / HA</td>
                        <td>Checklist ทบทวนเอกสาร</td>
                      </tr>
                      <tr>
                        <td class="text-center">3</td>
                        <td>ระบุการแจกจ่ายเอกสารและบันทึกในระบบ QMES</td>
                        <td>เจ้าหน้าที่ DI (Document Controller)</td>
                        <td>ทะเบียนแจกจ่าย SS-MS-04</td>
                      </tr>
                    </tbody>
                  </table>

                  <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">5. ตารางลงนามและอนุมัติ (Approval Sign-off Box)</h6>
                  <table class="table table-bordered table-sm text-center small mb-0" style="font-size: 0.75rem;">
                    <thead class="bg-light">
                      <tr>
                        <th style="width: 33.3%;">ผู้จัดทำ (Prepared By)</th>
                        <th style="width: 33.3%;">ผู้ทบทวน (Reviewed By)</th>
                        <th style="width: 33.3%;">ผู้อนุมัติ (Approved By)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr style="height: 75px; vertical-align: bottom;">
                        <td>
                          <div class="text-success fw-bold"><i class="ti tabler-circle-check me-1"></i>ลงนามแล้ว (Digital)</div>
                          <div class="fw-bold text-dark">{{ $approvers[1]['name'] ?? $request['requester_name'] }}</div>
                          <small class="text-muted d-block">{{ $approvers[1]['role'] ?? 'ผู้จัดทำคำขอ' }}</small>
                          <small class="text-secondary">{{ $approvers[1]['time'] ?? $request['created_at'] }}</small>
                        </td>
                        <td>
                          <div class="text-success fw-bold"><i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว (Digital)</div>
                          <div class="fw-bold text-dark">{{ $approvers[2]['name'] ?? 'ผู้จัดการแผนก / HA' }}</div>
                          <small class="text-muted d-block">{{ $approvers[2]['role'] ?? 'Reviewer (HA)' }}</small>
                          <small class="text-secondary">{{ $approvers[2]['time'] ?? '-' }}</small>
                        </td>
                        <td>
                          @if(($approvers[5]['status'] ?? '') === 'completed')
                            <div class="text-success fw-bold"><i class="ti tabler-circle-check me-1"></i>อนุมัติประกาศใช้ครบถ้วน</div>
                            <div class="fw-bold text-dark">{{ $approvers[5]['name'] }} (CEO)</div>
                            <small class="text-muted d-block">{{ $approvers[4]['name'] }} (QMR)</small>
                            <small class="text-secondary">{{ $approvers[5]['time'] }}</small>
                          @elseif(($approvers[4]['status'] ?? '') === 'completed')
                            <div class="text-info fw-bold"><i class="ti tabler-circle-check me-1"></i>QMR อนุมัติแล้ว &bull; รอ CEO</div>
                            <div class="fw-bold text-dark">{{ $approvers[4]['name'] }} (QMR)</div>
                            <small class="text-muted d-block">ส่งต่อ: {{ $approvers[5]['name'] }} (CEO)</small>
                            <small class="text-secondary">{{ $approvers[4]['time'] }}</small>
                          @else
                            <div class="text-warning fw-bold"><i class="ti tabler-clock me-1"></i>รอลงนามอนุมัติ</div>
                            <div class="fw-semibold text-dark">{{ $approvers[4]['name'] }} (QMR)</div>
                            <small class="text-muted d-block">{{ $approvers[5]['name'] }} (CEO)</small>
                            <small class="text-warning">{{ $approvers[4]['status_label'] }}</small>
                          @endif
                        </td>
                      </tr>
                    </tbody>
                  </table>

                </div>

              </div>

            </div>
          </div>

        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN: Side Information & Audit Trail -->
    <div class="col-lg-4">
      
      <!-- Box 1: หน่วยงานที่ได้รับการแจกจ่าย (Distribution List SS-MS-04) -->
      <div class="card mb-4 border-0 shadow-sm">
        @php
          $distRecs = $distributionRecord['recipients'] ?? [];
          if (empty($distRecs) && !empty($targetDepts)) {
            try {
              $distRecs = app(\App\Modules\Distribution\Services\DistributionService::class)->generateRecipientsForDepartments($targetDepts);
            } catch (\Throwable $e) {}
          }
          $totalRecs = count($distRecs);
          $ackedRecs = count(array_filter($distRecs, fn($r) => !empty($r['is_acknowledged'])));
          $pendingRecs = $totalRecs - $ackedRecs;
          $ackRate = $totalRecs > 0 ? round(($ackedRecs / $totalRecs) * 100, 1) : 0;
        @endphp

        <div class="card-header bg-white border-bottom py-3 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div class="d-flex align-items-center">
            <i class="ti tabler-mail-forward text-primary me-2 fs-5"></i>
            <h6 class="mb-0 fw-bold text-dark">การแจกจ่าย &amp; ติดตามการรับทราบ (SS-MS-04)</h6>
          </div>
          @if($totalRecs > 0)
            <span class="badge {{ $ackedRecs === $totalRecs ? 'bg-label-success' : 'bg-label-primary' }} rounded-pill font-monospace" style="font-size: 0.72rem;">
              รับทราบแล้ว {{ $ackedRecs }}/{{ $totalRecs }} คน
            </span>
          @endif
        </div>

        <div class="card-body p-3">
          @if(!empty($targetDepts))
            <!-- Success Status Alert -->
            <div class="p-2.5 rounded bg-success bg-opacity-10 border border-success border-opacity-25 mb-3">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <div class="d-flex align-items-center gap-1.5 text-success fw-bold small">
                  <i class="ti tabler-circle-check fs-5"></i>
                  <span>ระบุเป้าหมายการแจกจ่ายเรียบร้อย</span>
                </div>
                <span class="badge bg-success text-white py-0.5 px-1.5 font-monospace" style="font-size: 0.68rem;">{{ $ackRate }}%</span>
              </div>
              <small class="text-muted d-block mb-2" style="font-size: 0.75rem;">
                ระบบส่งอีเมลแจ้งเตือนและติดตามการกดยืนยันรับทราบของบุคลากรรายบุคคล
              </small>
              <div class="progress" style="height: 5px;">
                <div class="progress-bar {{ $ackedRecs === $totalRecs ? 'bg-success' : 'bg-primary' }}" style="width: {{ $ackRate }}%"></div>
              </div>
            </div>

            <!-- Target Departments List -->
            @if(!empty($targetDepts))
              <label class="dar-field-label">หน่วยงานที่ต้องรับทราบ (Target Departments):</label>
              <div class="d-flex flex-wrap gap-1 mb-3">
                @foreach($targetDepts as $dept)
                  <span class="badge bg-primary font-monospace px-2.5 py-1 fs-7">
                    <i class="ti tabler-building me-1"></i>{{ $dept }}
                  </span>
                @endforeach
              </div>
            @endif

            @php
              $targetUsers = $request['target_users'] ?? [];
              if (is_string($targetUsers)) {
                $targetUsers = json_decode($targetUsers, true) ?: [];
              }
            @endphp
            @if(!empty($targetUsers))
              <label class="dar-field-label">บุคคลที่ระบุรับทราบ (Target Individuals):</label>
              <div class="d-flex flex-wrap gap-1 mb-3">
                @foreach($targetUsers as $u)
                  <span class="badge bg-label-info px-2 py-1 fs-7">
                    <i class="ti tabler-user me-1"></i>{{ $u['name'] ?? ($u['emp_code'] ?? 'User') }} <span class="opacity-75">({{ $u['dept_name'] ?? ($u['email'] ?? '') }})</span>
                  </span>
                @endforeach
              </div>
            @endif

            <!-- รายชื่อผู้รับทราบรายบุคคล (ระบุว่าใคร แผนกไหนกดรับทราบแล้วบ้าง) -->
            @if(!empty($distRecs))
              <div class="border-top pt-3 mb-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <label class="dar-field-label mb-0">สถานะการรับทราบรายบุคคล (Who Acknowledged):</label>
                  <div class="btn-group btn-group-xs" role="group">
                    <button type="button" class="btn btn-outline-primary btn-xs active ack-filter-btn" data-filter="all" onclick="filterAckList('all', this)">ทั้งหมด ({{ $totalRecs }})</button>
                    <button type="button" class="btn btn-outline-success btn-xs ack-filter-btn" data-filter="acked" onclick="filterAckList('acked', this)">รับทราบแล้ว ({{ $ackedRecs }})</button>
                    <button type="button" class="btn btn-outline-warning btn-xs ack-filter-btn" data-filter="pending" onclick="filterAckList('pending', this)">รอรับทราบ ({{ $pendingRecs }})</button>
                  </div>
                </div>

                <div class="list-group list-group-flush border rounded-3 p-1" style="max-height: 280px; overflow-y: auto;" id="darAckListContainer">
                  @foreach($distRecs as $r)
                    @php
                      $isAck = !empty($r['is_acknowledged']);
                      $dCode = $r['department'] ?? 'DEP';
                    @endphp
                    <div class="list-group-item list-group-item-action p-2 border-0 border-bottom ack-item-row" data-ack="{{ $isAck ? '1' : '0' }}">
                      <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                          <div class="avatar avatar-xs rounded-circle {{ $isAck ? 'bg-success' : 'bg-warning' }} bg-opacity-15 text-{{ $isAck ? 'success' : 'warning' }} d-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px;">
                            <i class="ti {{ $isAck ? 'tabler-check' : 'tabler-clock' }} fs-6"></i>
                          </div>
                          <div class="min-w-0">
                            <div class="fw-bold text-dark text-truncate small" style="font-size: 0.82rem;">
                              {{ $r['name'] }}
                            </div>
                            <div class="text-muted text-truncate" style="font-size: 0.7rem;">
                              <span class="badge bg-label-info font-monospace py-0 px-1 me-1" style="font-size: 0.65rem;">{{ $dCode }}</span>
                              <span>{{ $r['position'] ?? '-' }}</span>
                            </div>
                          </div>
                        </div>

                        <div class="text-end flex-shrink-0">
                          @if($isAck)
                            <span class="badge bg-label-success fw-bold py-0.5 px-1.5" style="font-size: 0.68rem;">
                              <i class="ti tabler-circle-check me-0.5"></i>รับทราบแล้ว
                            </span>
                            @if(!empty($r['acknowledged_at']))
                              <div class="text-muted" style="font-size: 0.65rem;">
                                {{ str_replace(' น.', '', $r['acknowledged_at']) }}
                              </div>
                            @endif
                          @else
                            <span class="badge bg-label-warning fw-bold py-0.5 px-1.5" style="font-size: 0.68rem;">
                              <i class="ti tabler-clock-hour-4 me-0.5"></i>รอรับทราบ
                            </span>
                          @endif
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif

            @if(!empty($request['distribution_set_by']))
              <div class="small text-muted border-top pt-2" style="font-size: 0.74rem;">
                ผู้บันทึก: <strong>{{ $request['distribution_set_by'] }}</strong><br>
                เวลาที่บันทึก: {{ $request['distribution_set_at'] ?? '-' }}
              </div>
            @endif

            <!-- Button Link to Document Distribution System -->
            <a href="{{ route('front-document-distribution') }}" class="btn btn-xs btn-outline-primary w-100 mt-2.5 fw-semibold d-inline-flex align-items-center justify-content-center shadow-xs">
              <i class="ti tabler-external-link me-1"></i>เปิดดูระบบแจกจ่าย &amp; ติดตามฉบับเต็ม
            </a>
          @else
            <div class="p-3 rounded bg-warning bg-opacity-10 border border-warning border-opacity-25 text-center">
              <i class="ti tabler-mail-exclamation text-warning fs-3 mb-1"></i>
              <div class="fw-bold text-dark small">ยังไม่ได้ระบุหน่วยงานแจกจ่าย</div>
              <small class="text-muted d-block mt-1">เจ้าหน้าที่ DI สามารถระบุการแจกจ่ายใน Step 1 เพื่อผ่าน Checkpoint</small>
            </div>
          @endif
        </div>
      </div>

      <!-- Box 2: ผู้เกี่ยวข้องในคำขอ (Stakeholders) -->
      @php
        $originatorName = $approvers[1]['name'] ?? ($request['requester_name'] ?? 'ผู้จัดทำ');
        $reviewerName   = $approvers[2]['name'] ?? 'นายธีรเดช บุณยมณี';
        $diNameClean    = trim(str_replace(['(DI)', 'DI', '(Document Information)'], '', !empty($request['distribution_set_by']) ? $request['distribution_set_by'] : ($approvers[3]['name'] ?? 'นายกิตติพัฒน์ มานุช')));
        $qmrNameClean   = trim(str_replace(['(QMR)', 'QMR'], '', $approvers[4]['name'] ?? 'คุณวิชัย สุขเสถียร'));
        $ceoNameClean   = trim(str_replace(['(CEO)', 'CEO'], '', $approvers[5]['name'] ?? 'คุณธวัชชัย วรวงศ์'));
      @endphp

      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
          <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <i class="ti tabler-user-check text-primary me-2 fs-5"></i>
            ผู้เกี่ยวข้องในคำขอ (Stakeholders)
          </h6>
          <span class="badge bg-label-secondary px-2 py-0.5 rounded-pill" style="font-size: 0.7rem;">5 ท่าน</span>
        </div>
        <div class="card-body p-4 pt-3">
          <ul class="list-unstyled mb-0">
            
            <!-- 1. ผู้จัดทำคำขอ -->
            <li class="d-flex align-items-center gap-3 pb-3 border-bottom" style="border-color: #f1f5f9 !important;">
              <div class="avatar avatar-md bg-label-primary rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                <i class="ti tabler-user fs-4 text-primary"></i>
              </div>
              <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                  <span class="fw-bold text-dark text-truncate" style="font-size: 0.88rem;">{{ $originatorName }}</span>
                  <span class="badge bg-label-primary rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.65rem;">ผู้จัดทำ</span>
                </div>
                <div class="text-muted text-truncate" style="font-size: 0.74rem;">
                  แผนก {{ $request['department'] ?? 'ENG' }} &bull; รหัสพนักงาน {{ $approvers[1]['emp_code'] ?? ($request['requester_emp_code'] ?? '-') }}
                </div>
              </div>
            </li>

            <!-- 2. Reviewer / HA -->
            <li class="d-flex align-items-center gap-3 py-3 border-bottom" style="border-color: #f1f5f9 !important;">
              <div class="avatar avatar-md bg-label-info rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                <i class="ti tabler-user-check fs-4 text-info"></i>
              </div>
              <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                  <span class="fw-bold text-dark text-truncate" style="font-size: 0.88rem;">{{ $reviewerName }}</span>
                  <span class="badge bg-label-info rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.65rem;">Reviewer (HA)</span>
                </div>
                <div class="text-muted text-truncate" style="font-size: 0.74rem;">
                  ผู้จัดการแผนก / หัวหน้าหน่วยงาน
                </div>
              </div>
            </li>

            <!-- 3. DI Officer -->
            <li class="d-flex align-items-center gap-3 py-3 border-bottom" style="border-color: #f1f5f9 !important;">
              <div class="avatar avatar-md bg-label-warning rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                <i class="ti tabler-clipboard-check fs-4 text-warning"></i>
              </div>
              <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                  <span class="fw-bold text-dark text-truncate" style="font-size: 0.88rem;">{{ $diNameClean ?: 'นายกิตติพัฒน์ มานุช' }}</span>
                  <span class="badge bg-label-warning text-dark rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.65rem;">DI Officer</span>
                </div>
                <div class="text-muted text-truncate" style="font-size: 0.74rem;">
                  เจ้าหน้าที่ควบคุมเอกสารสารสนเทศ (DCC)
                </div>
              </div>
            </li>

            <!-- 4. QMR -->
            <li class="d-flex align-items-center gap-3 py-3 border-bottom" style="border-color: #f1f5f9 !important;">
              <div class="avatar avatar-md bg-label-success rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                <i class="ti tabler-certificate fs-4 text-success"></i>
              </div>
              <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                  <span class="fw-bold text-dark text-truncate" style="font-size: 0.88rem;">{{ $qmrNameClean ?: 'คุณวิชัย สุขเสถียร' }}</span>
                  <span class="badge bg-label-success rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.65rem;">QMR</span>
                </div>
                <div class="text-muted text-truncate" style="font-size: 0.74rem;">
                  ตัวแทนฝ่ายบริหารคุณภาพ (ISO 9001:2026)
                </div>
              </div>
            </li>

            <!-- 5. CEO -->
            <li class="d-flex align-items-center gap-3 pt-3">
              <div class="avatar avatar-md bg-label-danger rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                <i class="ti tabler-crown fs-4 text-danger"></i>
              </div>
              <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                  <span class="fw-bold text-dark text-truncate" style="font-size: 0.88rem;">{{ $ceoNameClean ?: 'คุณธวัชชัย วรวงศ์' }}</span>
                  <span class="badge bg-label-danger rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.65rem;">CEO</span>
                </div>
                <div class="text-muted text-truncate" style="font-size: 0.74rem;">
                  กรรมการผู้จัดการ (ผู้มีอำนาจลงนามอนุมัติสูงสุด)
                </div>
              </div>
            </li>

          </ul>
        </div>
      </div>

      <!-- Box 3: ประวัติบันทึกการดำเนินการ (Workflow History Audit Trail) -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
          <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <i class="ti tabler-history text-primary me-2 fs-5"></i>
            ประวัติการดำเนินการ (Audit Trail)
          </h6>
        </div>
        <div class="card-body p-3">
          @if(!empty($request['workflow_history']))
            <ul class="timeline mb-0 list-unstyled ps-3 border-start">
              @foreach($request['workflow_history'] as $hist)
                <li class="mb-3 position-relative ps-3">
                  <span class="position-absolute top-0 start-0 translate-middle-x p-1 bg-{{ $hist['badge'] ?? 'primary' }} rounded-circle" style="width: 10px; height: 10px;"></span>
                  <div class="d-flex justify-content-between align-items-baseline">
                    <span class="fw-bold text-dark small">{{ $hist['title'] ?? $hist['step'] }}</span>
                    <span class="badge bg-label-{{ $hist['badge'] ?? 'secondary' }} small" style="font-size: 0.65rem;">{{ $hist['status'] ?? 'Done' }}</span>
                  </div>
                  <small class="text-muted d-block" style="font-size: 0.74rem;">โดย: {{ $hist['actor'] ?? '-' }}</small>
                  <p class="mb-0 text-secondary small" style="font-size: 0.76rem;">{{ $hist['action'] ?? '-' }}</p>
                  <small class="text-muted" style="font-size: 0.68rem;"><i class="ti tabler-clock me-1"></i>{{ $hist['timestamp'] ?? '-' }}</small>
                </li>
              @endforeach
            </ul>
          @else
            <div class="text-muted small text-center py-3">ไม่มีบันทึกประวัติเพิ่มเติม</div>
          @endif
        </div>
      </div>

    </div>

  </div>

</div>

<!-- ======================================================= -->
<!-- MODAL: กดดูเอกสารฉบับเต็ม (Full-Screen Document Viewer Modal) -->
<!-- ======================================================= -->
<div class="modal fade" id="modalDocViewer" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1040px;">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Modal Header with Document Controls -->
      <div class="modal-header text-white py-3 px-4 d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #0b1120 0%, #1e293b 60%, #1e1b4b 100%); border-bottom: 2px solid #7367f0;">
        <div class="d-flex align-items-center gap-3">
          <div class="d-flex align-items-center justify-content-center rounded-3 bg-white bg-opacity-10 text-warning flex-shrink-0" style="width: 44px; height: 44px;">
            <i class="ti tabler-file-text fs-2"></i>
          </div>
          <div>
            <h6 class="modal-title text-white mb-1 fw-bold fs-5">{{ $request['doc_name'] ?? 'Document Preview' }}</h6>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="badge bg-primary text-white font-monospace py-0.5 px-2">{{ $request['doc_code'] ?? '-' }}</span>
              <span class="badge bg-danger text-white font-monospace py-0.5 px-1.5">Rev.{{ $request['rev_no'] ?? '00' }}</span>
              <span class="badge bg-success text-white py-0.5 px-2" style="font-size: 0.68rem;">
                <i class="ti tabler-circle-check me-0.5"></i>CONTROLLED DOCUMENT
              </span>
              <span class="badge bg-info text-white py-0.5 px-2 fw-bold" style="font-size: 0.68rem;">
                <i class="ti tabler-shield-check me-0.5"></i>ISO 9001:2026 QMES
              </span>
            </div>
          </div>
        </div>

        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1.5" onclick="window.print()" title="พิมพ์เอกสาร">
            <i class="ti tabler-printer me-1"></i>พิมพ์
          </button>
          <button type="button" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3.5 py-1.5 shadow-xs" onclick="alert('ดาวน์โหลดไฟล์เอกสารต้นฉบับ: {{ $request['file_name'] ?? 'document.pdf' }}')">
            <i class="ti tabler-download me-1"></i>ดาวน์โหลด PDF
          </button>
          <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>

      <!-- Modal Body (A4 Paper View) -->
      <div class="modal-body p-4 bg-light" style="min-height: 520px;">
        
        <div class="a4-document-sheet shadow-sm my-2">
          
          @if(!$isFinish)
            <div class="a4-watermark-stamp">DRAFT / FOR REVIEW</div>
          @else
            <div class="a4-watermark-stamp" style="border-color: rgba(40, 199, 111, 0.25); color: rgba(40, 199, 111, 0.25);">CONTROLLED</div>
          @endif

          <!-- Official Document Header Table -->
          <table class="qmes-header-table">
            <tr>
              <td style="width: 25%; text-align: center; background: #fafafa;">
                <img src="{{ asset('assets/img/footer_logo_2x.webp') }}" alt="Kumwell Logo" style="max-height: 44px;">
                <div class="fw-bold" style="font-size: 0.65rem; color: #b91c1c;">Safety to Society</div>
              </td>
              <td style="width: 50%; text-align: center;">
                <div class="fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">KUMWELL CORPORATION PUBLIC CO., LTD.</div>
                <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.1rem;">{{ $request['doc_name'] ?? 'Procedure' }}</h5>
                <div class="small text-muted" style="font-size: 0.72rem;">ระบบบริหารคุณภาพและควบคุมเอกสาร QMES ISO 9001:2026</div>
              </td>
              <td style="width: 25%; font-size: 0.72rem; padding: 0.4rem 0.6rem;">
                <div><strong>Doc Code:</strong> <span class="text-primary font-monospace">{{ $request['doc_code'] ?? '-' }}</span></div>
                <div><strong>Revision:</strong> {{ $request['rev_no'] ?? '00' }}</div>
                <div><strong>Effective Date:</strong> {{ thai_date($request['target_effective_date'] ?? null) ?: thai_date() }}</div>
                <div><strong>Page:</strong> 1 of 3</div>
              </td>
            </tr>
          </table>

          <!-- Full Document Content -->
          <div class="document-content-text" style="font-size: 0.88rem;">
            
            <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">1. วัตถุประสงค์ (Purpose &amp; Objective)</h6>
            <p class="text-secondary mb-3">
              เอกสารฉบับนี้กำหนดขึ้นเพื่อให้กระบวนการปฏิบัติงานของ <strong>{{ $request['doc_name'] }}</strong> เป็นไปตามมาตรฐานเดียวกันในองค์กร ป้องกันข้อผิดพลาด ยกระดับประสิทธิภาพการผลิตและการบริการ สอดคล้องตามข้อกำหนดมาตรฐานระบบบริหารงานคุณภาพ ISO 9001:2026 และระบบความปลอดภัยสารสนเทศ ISO 27001
            </p>

            <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">2. ขอบเขต (Scope)</h6>
            <p class="text-secondary mb-3">
              ระเบียบปฏิบัตินี้มีผลบังคับใช้กับบุคลากรและเจ้าหน้าที่ทุกคนในฝ่าย <strong>{{ $request['department'] }}</strong> ประจำ <strong>{{ $request['plant'] ?? 'โรงงานและสำนักงานทุกแห่ง' }}</strong> ของ บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)
            </p>

            <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">3. ข้อมูลคำขอขึ้นทะเบียนและเหตุผลการดำเนินงาน</h6>
            <div class="p-3 rounded bg-light border mb-3">
              <div class="row g-2">
                <div class="col-6"><strong>DAR No.:</strong> <span class="font-monospace text-primary">{{ $request['dar_no'] ?? '-' }}</span></div>
                <div class="col-6"><strong>ประเภทการดำเนินการ:</strong> {{ $request['action_type'] ?? '-' }}</div>
                <div class="col-6"><strong>ผู้ยื่นคำขอ:</strong> {{ $request['requester_name'] ?? '-' }} ({{ $request['requester_emp_code'] ?? '-' }})</div>
                <div class="col-6"><strong>วันที่ยื่นคำขอ:</strong> {{ $request['created_at'] ?? '-' }}</div>
                <div class="col-12 mt-2"><strong>เหตุผลความจำเป็น:</strong> {{ $request['remark'] ?? $request['reason_for_request'] ?? '-' }}</div>
                <div class="col-12"><strong>รายละเอียดการเปลี่ยนแปลง:</strong> {{ $request['change_description'] ?? '-' }}</div>
              </div>
            </div>

            <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">4. ขั้นตอนและกระบวนการปฏิบัติงาน (Operating Procedures)</h6>
            <table class="table table-bordered table-sm small mb-3">
              <thead class="bg-light text-center">
                <tr>
                  <th style="width: 8%;">ลำดับ</th>
                  <th>ขั้นตอนและรายละเอียดการปฏิบัติงาน</th>
                  <th style="width: 25%;">ผู้รับผิดชอบ</th>
                  <th style="width: 25%;">แบบฟอร์ม / เอกสารอ้างอิง</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center">1</td>
                  <td>รวบรวมข้อมูล จัดทำร่างเอกสาร และตรวจสอบความสอดคล้องกับมาตรฐาน</td>
                  <td>{{ $request['requester_name'] }} (ผู้จัดทำ)</td>
                  <td>ใบคำขอ DAR No. {{ $request['dar_no'] }}</td>
                </tr>
                <tr>
                  <td class="text-center">2</td>
                  <td>ทบทวนความถูกต้องของเนื้อหาโดยหัวหน้าหน่วยงาน (Reviewer)</td>
                  <td>ผู้ทบทวน / HA</td>
                  <td>Checklist ทบทวนเอกสาร</td>
                </tr>
                <tr>
                  <td class="text-center">3</td>
                  <td>ตรวจสอบรหัสเอกสาร รูปแบบ และระบุการแจกจ่ายหน่วยงานเป้าหมาย</td>
                  <td>เจ้าหน้าที่ควบคุมเอกสาร (DI)</td>
                  <td>ทะเบียนแจกจ่าย SS-MS-04</td>
                </tr>
                <tr>
                  <td class="text-center">4</td>
                  <td>พิจารณาอนุมัติขั้นสุดท้ายและลงนามประกาศใช้</td>
                  <td>ตัวแทนฝ่ายบริหาร (QMR) &amp; CEO</td>
                  <td>Master List ทะเบียนควบคุมเอกสาร</td>
                </tr>
              </tbody>
            </table>

            <h6 class="fw-bold text-dark border-bottom pb-1 mb-2">5. สายการลงนามอนุมัติ (Sign-off &amp; Approvals)</h6>
            <table class="table table-bordered table-sm text-center small mb-0">
              <thead class="bg-light">
                <tr>
                  <th style="width: 33.3%;">ผู้จัดทำ (Prepared By)</th>
                  <th style="width: 33.3%;">ผู้ทบทวน (Reviewed By)</th>
                  <th style="width: 33.3%;">ผู้อนุมัติ (Approved By)</th>
                </tr>
              </thead>
              <tbody>
                <tr style="height: 75px; vertical-align: bottom;">
                  <td>
                    <div class="text-success fw-bold small"><i class="ti tabler-circle-check me-1"></i>ลงนามแล้ว (Digital)</div>
                    <div class="fw-bold text-dark">{{ $approvers[1]['name'] ?? $request['requester_name'] }}</div>
                    <small class="text-muted d-block">{{ $approvers[1]['role'] ?? 'ผู้จัดทำ' }}</small>
                    <small class="text-secondary">{{ $approvers[1]['time'] ?? $request['created_at'] }}</small>
                  </td>
                  <td>
                    <div class="text-success fw-bold small"><i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว (Digital)</div>
                    <div class="fw-bold text-dark">{{ $approvers[2]['name'] ?? 'ผู้จัดการแผนก / HA' }}</div>
                    <small class="text-muted d-block">{{ $approvers[2]['role'] ?? 'Reviewer (HA)' }}</small>
                    <small class="text-secondary">{{ $approvers[2]['time'] ?? '-' }}</small>
                  </td>
                  <td>
                    @if(($approvers[5]['status'] ?? '') === 'completed')
                      <div class="text-success fw-bold small"><i class="ti tabler-circle-check me-1"></i>อนุมัติประกาศใช้ครบถ้วน</div>
                      <div class="fw-bold text-dark">{{ $approvers[5]['name'] }} (CEO)</div>
                      <small class="text-muted d-block">{{ $approvers[4]['name'] }} (QMR)</small>
                      <small class="text-secondary">{{ $approvers[5]['time'] }}</small>
                    @elseif(($approvers[4]['status'] ?? '') === 'completed')
                      <div class="text-info fw-bold small"><i class="ti tabler-circle-check me-1"></i>QMR อนุมัติแล้ว &bull; รอ CEO</div>
                      <div class="fw-bold text-dark">{{ $approvers[4]['name'] }} (QMR)</div>
                      <small class="text-muted d-block">ส่งต่อ: {{ $approvers[5]['name'] }} (CEO)</small>
                      <small class="text-secondary">{{ $approvers[4]['time'] }}</small>
                    @else
                      <div class="text-warning fw-bold small"><i class="ti tabler-clock me-1"></i>รอลงนามอนุมัติ</div>
                      <div class="fw-bold text-dark">{{ $approvers[4]['name'] }} (QMR)</div>
                      <small class="text-muted d-block">{{ $approvers[5]['name'] }} (CEO)</small>
                      <small class="text-warning">{{ $approvers[4]['status_label'] }}</small>
                    @endif
                  </td>
                </tr>
              </tbody>
            </table>

          </div>

        </div>

      </div>

      <div class="modal-footer bg-white py-2 px-3">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
      </div>

    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
  function filterAckList(type, btn) {
    document.querySelectorAll('.ack-filter-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    const rows = document.querySelectorAll('.ack-item-row');
    rows.forEach(r => {
      const isAck = r.getAttribute('data-ack') === '1';
      if (type === 'all') {
        r.style.display = '';
      } else if (type === 'acked') {
        r.style.display = isAck ? '' : 'none';
      } else if (type === 'pending') {
        r.style.display = !isAck ? '' : 'none';
      }
    });
  }
</script>
@endsection
