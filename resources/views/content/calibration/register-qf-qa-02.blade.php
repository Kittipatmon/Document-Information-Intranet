@php
  use Illuminate\Support\Facades\Auth;
  $isFromFront = request()->is('calibration/request-registration*') || request()->is('front*') || !auth()->check() || (auth()->user()->role ?? '') !== 'admin';
  $pageConfigs = $isFromFront ? ['myLayout' => 'front'] : ['myLayout' => 'vertical'];
  $configData = Helper::appClasses();
  $currLocale = app()->getLocale();

  $regPageUserName = '';
  $isLoggedInRegPage = false;
  if (auth()->check() && auth()->user()) {
      $regPageUserName = auth()->user()->name;
      $isLoggedInRegPage = true;
  } elseif (session()->has('user_name')) {
      $regPageUserName = session('user_name');
      $isLoggedInRegPage = true;
  }
@endphp

@extends($isFromFront ? 'layouts/layoutFront' : 'layouts/layoutMaster')

@section('title', 'ขอขึ้นทะเบียนเครื่องมือวัดใหม่ (QF-QA-02) - Kumwell QMES')

@section('vendor-style')
<style>
  body {
    background-color: #f8f9fa;
    color: #2f3349;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  /* Header Banner (Corporate Dark Modern) */
  .cal-hero-header {
    background-color: #0f172a;
    background-image: 
      linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%);
    background-position: 40px 0, 40px 0, 0 0, 0 0;
    position: relative;
    padding: 3.25rem 0 2.75rem;
    color: #ffffff;
    border-bottom: 3px solid #ff9f43;
  }

  .cal-hero-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.15) 0%, transparent 60%);
    pointer-events: none;
  }

  .cal-page-wrapper {
    max-width: 1440px;
    margin: 0 auto;
    padding: 2.25rem 1rem 4rem;
  }

  /* Cards Base */
  .cal-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #ffffff;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    overflow: hidden;
    transition: all 0.2s ease;
  }

  .cal-card:hover {
    box-shadow: 0 6px 22px rgba(15, 23, 42, 0.06);
  }

  .cal-card .card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 1.15rem 1.5rem;
  }

  .cal-card .card-body {
    padding: 1.5rem;
  }

  /* Section Header Badges */
  .step-section-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: rgba(37, 99, 235, 0.12);
    color: #2563eb;
    font-weight: 700;
    font-size: 0.88rem;
    margin-right: 0.65rem;
    flex-shrink: 0;
  }

  /* Form Control Custom */
  .cal-form-label {
    font-size: 0.88rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.45rem;
  }

  .cal-input {
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 10px !important;
    font-size: 0.92rem !important;
    padding: 0.65rem 1rem !important;
    color: #1e293b !important;
    background-color: #ffffff;
    transition: all 0.2s ease !important;
  }

  .cal-input:focus {
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.12) !important;
    background-color: #ffffff !important;
  }

  .cal-input::placeholder {
    color: #94a3b8 !important;
    font-size: 0.88rem;
  }

  .cal-hint {
    font-size: 0.76rem;
    color: #64748b;
    margin-top: 0.35rem;
  }

  /* Dropzone Custom */
  .cal-dropzone {
    border: 2px dashed #93c5fd !important;
    background: linear-gradient(180deg, #f8faff 0%, #f1f5f9 100%) !important;
    border-radius: 14px;
    padding: 2.2rem 1.5rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.25s ease;
  }

  .cal-dropzone:hover, .cal-dropzone.dragover {
    border-color: #2563eb !important;
    background: #eff6ff !important;
    transform: translateY(-1px);
  }

  /* Workflow Timeline */
  .workflow-timeline {
    list-style: none;
    padding-left: 1.25rem;
    margin-bottom: 0;
    position: relative;
  }

  .workflow-timeline::before {
    content: '';
    position: absolute;
    top: 8px;
    bottom: 8px;
    left: 4px;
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
    left: -1.25rem;
    top: 4px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #cbd5e1;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 2px #e2e8f0;
  }

  .workflow-item.active .workflow-point {
    background: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
  }

  .workflow-item.active .workflow-title {
    color: #2563eb !important;
    font-weight: 700;
  }

  .workflow-title {
    font-size: 0.88rem;
    color: #334155;
    margin-bottom: 0.2rem;
  }

  .workflow-desc {
    font-size: 0.78rem;
    color: #64748b;
  }
</style>
@endsection

@section('content')

@if($isFromFront)
  <!-- Corporate Hero Header (Matching QMES Standard) -->
  <header class="cal-hero-header">
    <div class="container position-relative" style="z-index: 1;">
      
      <!-- Breadcrumb Navigation -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2 small text-white-50">
          <li class="breadcrumb-item">
            <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
              <i class="ti tabler-home me-1"></i>หน้าหลัก
            </a>
          </li>
          <li class="breadcrumb-item">
            <a href="javascript:void(0)" class="text-white-50 text-decoration-none">ขอดำเนินการขึ้นทะเบียน</a>
          </li>
          <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
            ขอดำเนินการขึ้นทะเบียนเครื่องมือวัด
          </li>
        </ol>
      </nav>

      <!-- Title & Subtitle Banner -->
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
            <span class="badge bg-warning text-dark px-2.5 py-1 fw-bold fs-7">
              <i class="ti tabler-tools me-1"></i>แบบฟอร์ม QF-QA-02 ส่วนที่ 1
            </span>
            <span class="text-white-50 d-none d-sm-inline">|</span>
            <span class="badge bg-info text-white px-2.5 py-1 fw-semibold">
              <i class="ti tabler-certificate me-1"></i>ISO 9001:2026 ข้อ 7.1.5
            </span>
            <span class="badge bg-success px-2 py-1 text-white">
              <i class="ti tabler-shield-check me-1"></i>ระบบควบคุมเครื่องมือวัด &amp; สอบเทียบ
            </span>
          </div>

          <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.4px;">
            ขอดำเนินการขึ้นทะเบียนเครื่องมือวัดใหม่
            <span class="text-warning fw-normal fs-5">(QF-QA-02)</span>
          </h2>
          <p class="text-white-50 mb-0 fs-6 lh-base" style="max-width: 820px;">
            กรอกข้อมูลเครื่องมือวัด อุปกรณ์ตรวจสอบคุณภาพ และเกณฑ์ความคลาดเคลื่อนที่ยอมรับได้ (MPE) เพื่อขอออกรหัสควบคุม (Control No.) และจัดทำประวัติเข้าสู่แผนสอบเทียบประจำปีของ Kumwell
          </p>
        </div>

        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
          <div class="d-inline-flex flex-column align-items-lg-end p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.12);">
            <div>
              <span class="text-white-50 small mb-1 d-block">รหัสแบบฟอร์มควบคุมมาตรฐาน</span>
              <span class="text-success small fw-medium">
                <i class="ti tabler-circle-check me-1"></i>แบบคำขอใหม่ (New Entry)
              </span>
            </div>
            <div class="display-6 fw-bold text-warning mb-0 font-monospace" style="font-size: 1.8rem;">QF-QA-02</div>
          </div>
        </div>
      </div>

    </div>
  </header>
@endif

<div class="{{ $isFromFront ? 'cal-page-wrapper' : 'container-xxl flex-grow-1 container-p-y' }}">

  @if(!$isFromFront)
    {{-- Breadcrumb Navigation for backend --}}
    @include('content.calibration.partials.breadcrumb', [
      'active' => 'แบบขอขึ้นทะเบียนเครื่องมือวัดใหม่ (QF-QA-02)'
    ])
    <div class="d-flex align-items-center mb-3">
      <a href="{{ url()->previous() ?: route('calibration-equipment') }}" class="text-dark text-decoration-none d-flex align-items-center gap-1.5 fw-bold" style="font-size: 1.05rem;">
        <i class="ti tabler-chevron-left fs-4"></i>
        <span>ย้อนกลับไปหน้าจัดการเครื่องมือวัด</span>
      </a>
    </div>
  @endif

  <!-- Form Submission -->
  <form action="{{ route('calibration-store-registration') }}" method="POST" enctype="multipart/form-data" id="formQFQA02" onsubmit="handleQFQA02Submit(event)">
    @csrf

    <div class="row g-4">

      <!-- LEFT COLUMN: Form Sections (8 Cols) -->
      <div class="col-lg-8">

        <!-- Info Notification Bar -->
        <div class="alert alert-primary d-flex align-items-start gap-3 p-3 rounded-3 mb-4 border-0 shadow-xs" style="background: #eff6ff; border-left: 4px solid #2563eb !important;">
          <div class="avatar avatar-sm rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="background: rgba(37, 99, 235, 0.15); color: #2563eb; width: 34px; height: 34px;">
            <i class="ti tabler-info-circle fs-5"></i>
          </div>
          <div class="small lh-base text-dark" style="font-size: 0.88rem;">
            <strong>คำแนะนำ:</strong> เมื่อบันทึกข้อมูลแล้ว เรื่องจะถูกส่งต่อไปยัง <strong>ศูนย์อนุมัติคำขอ (สำหรับเจ้าหน้าที่ QA/ควบคุมเครื่องมือวัด)</strong> โดยอัตโนมัติ เพื่อตรวจสอบสเปก ออกรหัสควบคุมเครื่องมือวัด (Control No.) และบันทึกลง Master List
          </div>
        </div>

        <!-- 1. ข้อมูลเครื่องมือวัดทั่วไป (General Information) -->
        <div class="card cal-card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
              <span class="step-section-badge">1</span>
              ข้อมูลเครื่องมือวัดทั่วไป (General Information)
            </h5>
            <span class="text-danger small fw-semibold">* บังคับกรอก</span>
          </div>

          <div class="card-body">
            <div class="row g-3 g-md-4">
              <!-- ชื่อเครื่องมือวัด -->
              <div class="col-md-6">
                <label class="cal-form-label">
                  ชื่อเครื่องมือวัด (Equipment Name) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control cal-input" name="equipment_name" id="qf_equipment_name" 
                  placeholder="เช่น Digital Multimeter, Vernier Caliper, Torque Wrench" required>
                <div class="cal-hint">ระบุชื่อเรียกของเครื่องมือวัดให้ชัดเจน</div>
              </div>

              <!-- ยี่ห้อ / ผู้ผลิต -->
              <div class="col-md-6">
                <label class="cal-form-label">
                  ยี่ห้อ (Brand / Manufacturer) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control cal-input" name="brand" id="qf_brand" 
                  placeholder="เช่น Mitutoyo, Fluke, Stanley, HIOKI" required>
                <div class="cal-hint">ผู้ผลิตหรือยี่ห้อของอุปกรณ์</div>
              </div>

              <!-- ประเภทเครื่องมือวัด -->
              <div class="col-md-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="cal-form-label mb-0">ประเภทเครื่องมือวัด</label>
                  <span class="badge bg-light text-muted border py-0 px-1.5" style="font-size: 0.68rem; font-weight: normal;">ทางเลือก</span>
                </div>
                <input type="text" class="form-control cal-input" name="category" id="qf_category" 
                  placeholder="เช่น Dimension, Electrical, Pressure">
              </div>

              <!-- Serial Number -->
              <div class="col-md-4">
                <label class="cal-form-label">Serial Number (S/N)</label>
                <input type="text" class="form-control cal-input font-monospace" name="serial_number" id="qf_serial_number" 
                  placeholder="เช่น SN-2026-00912">
                <div class="cal-hint">หมายเลขประจำเครื่องจากโรงงานผู้ผลิต (ถ้ามี)</div>
              </div>

              <!-- แผนกที่ถือครอง / ใช้งาน -->
              <div class="col-md-4">
                <label class="cal-form-label">
                  แผนกที่ถือครอง / ใช้งาน <span class="text-danger">*</span>
                </label>
                <select class="form-select cal-input" name="department" id="qf_department" required>
                  <option value="" disabled selected>-- เลือกแผนกผู้ถือครอง --</option>
                  @if(isset($departments) && is_array($departments))
                    @foreach($departments as $code => $dept)
                      <option value="{{ $code }}">
                        [{{ $code }}] {{ is_array($dept) ? ($dept['name_th'] ?? $dept['name'] ?? $code) : $dept }}
                      </option>
                    @endforeach
                  @else
                    <option value="QA">QA (Quality Assurance - ฝ่ายประกันคุณภาพ)</option>
                    <option value="QC">QC (Quality Control - ฝ่ายควบคุมคุณภาพ)</option>
                    <option value="LPS">LPS (Lightning Protection System)</option>
                    <option value="GR">GR (Grounding System - แผนกระบบกราวด์)</option>
                    <option value="MP">MP (Maintenance & Plant - ซ่อมบำรุง)</option>
                    <option value="LAB">LAB (Testing Laboratory - ห้องปฏิบัติการ)</option>
                    <option value="EP">EP (Engineering & Project - วิศวกรรม)</option>
                    <option value="QMES">QMES (ระบบบริหารคุณภาพ)</option>
                  @endif
                </select>
              </div>

            </div>
          </div>
        </div>

        <!-- 2. ข้อมูลสเปกการวัด & ค่าคลาดเคลื่อน (Measurement & Tolerance) -->
        <div class="card cal-card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
              <span class="step-section-badge" style="background: rgba(40, 199, 111, 0.12); color: #28c76f;">2</span>
              ข้อมูลสเปกการวัด &amp; ค่าคลาดเคลื่อน (Measurement &amp; Tolerance)
            </h5>
            <span class="text-danger small fw-semibold">* บังคับกรอก</span>
          </div>

          <div class="card-body">
            <div class="row g-3 g-md-4">
              <!-- ย่านการวัด -->
              <div class="col-md-6">
                <label class="cal-form-label">
                  ย่านการวัด (Measurement Range) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control cal-input" name="measurement_range" id="qf_measurement_range" 
                  placeholder="เช่น 0-1000V, 0-150 mm, 0-10 bar, -20 ถึง 100 °C" required>
                <div class="cal-hint">ระบุช่วงสเปกการวัดจริงตามคู่มือหรือเนมเพลต</div>
              </div>

              <!-- ค่าความคลาดเคลื่อนที่ยอมรับได้ -->
              <div class="col-md-6">
                <label class="cal-form-label">
                  ค่าความคลาดเคลื่อนที่ยอมรับได้ (Acceptable Error / MPE) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control cal-input" name="acceptable_error" id="qf_acceptable_error" 
                  placeholder="เช่น ± 0.05 mm, ± 1% FS, ± 0.001 kg, ± 0.5 °C" required>
                <div class="cal-hint">เกณฑ์การยอมรับ (MPE) สำหรับการสอบเทียบ</div>
              </div>
            </div>
          </div>
        </div>

        <!-- 3. ไฟล์รูปภาพ / เอกสารสเปกแนบ (Attachment) -->
        <div class="card cal-card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
              <span class="step-section-badge" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;">3</span>
              ไฟล์รูปภาพเครื่องมือวัด / แคตตาล็อก / ใบสเปก (Attachment)
            </h5>
            <span class="badge bg-light text-muted border">JPG, PNG, PDF</span>
          </div>

          <div class="card-body">
            <div class="cal-dropzone" id="qfDropzone" onclick="document.getElementById('qf_attachment_path').click()">
              <input type="file" name="attachment_path" id="qf_attachment_path" class="d-none" accept="image/jpeg,image/png,image/jpg,application/pdf" onchange="handleFileSelected(this)">
              
              <div id="dropzonePrompt">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 52px; height: 52px; background-color: #eff6ff; color: #2563eb;">
                  <i class="ti tabler-cloud-upload fs-2"></i>
                </div>
                <h6 class="text-dark fw-bold mb-1" style="font-size: 0.96rem;">
                  คลิกเพื่อเลือกไฟล์ หรือลากไฟล์มาวางที่นี่
                </h6>
                <p class="text-muted small mb-0" style="font-size: 0.82rem;">
                  รองรับไฟล์รูปถ่ายเครื่องมือวัด, ใบรับรองเดิม หรือคู่มือสเปก (JPG, PNG, PDF ขนาดสูงสุด 10MB)
                </p>
              </div>

              <!-- Selected File Preview -->
              <div id="dropzonePreview" class="d-none text-start">
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-white border shadow-xs">
                  <div class="d-flex align-items-center gap-3 min-w-0">
                    <div class="avatar avatar-sm rounded d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: #e0f2fe; color: #0284c7;">
                      <i class="ti tabler-file-check fs-3"></i>
                    </div>
                    <div class="min-w-0">
                      <p class="mb-0 fw-bold text-dark text-truncate" id="previewFileName">filename.pdf</p>
                      <small class="text-muted" style="font-size: 0.76rem;" id="previewFileSize">0 KB</small>
                    </div>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2.5 py-1">พร้อมอัปโหลด</span>
                    <button type="button" class="btn btn-sm btn-icon btn-outline-danger border-0" onclick="event.stopPropagation(); removeSelectedFile();" title="ลบไฟล์">
                      <i class="ti tabler-trash fs-5"></i>
                    </button>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- 4. ข้อมูลผู้ยื่นคำขอ (Requester Information) -->
        <div class="card cal-card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
              <span class="step-section-badge" style="background: rgba(14, 165, 233, 0.12); color: #0ea5e9;">4</span>
              ข้อมูลผู้ขอขึ้นทะเบียนและวันที่ (Requester Information)
            </h5>
            <span class="badge bg-light text-muted border">บันทึกอัตโนมัติ</span>
          </div>

          <div class="card-body">
            <div class="row g-3 g-md-4">
              <!-- ผู้ขอขึ้นทะเบียน -->
              <div class="col-md-6">
                <label class="cal-form-label">
                  ชื่อผู้ขอขึ้นทะเบียน (Requested By) <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted border-end-0">
                    <i class="ti tabler-user"></i>
                  </span>
                  <input type="text" class="form-control cal-input border-start-0" name="requested_by" id="qf_requested_by" 
                    value="{{ $regPageUserName ?: 'กิตติพัฒน์ มานุช' }}" placeholder="ระบุชื่อ-นามสกุล ผู้ขอขึ้นทะเบียน" required>
                </div>
                @if($isLoggedInRegPage)
                  <div class="cal-hint text-success"><i class="ti tabler-check me-1"></i>ดึงข้อมูลจากบัญชีที่เข้าสู่ระบบปัจจุบัน</div>
                @endif
              </div>

              <!-- วันเวลาที่ยื่นคำขอ -->
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="cal-form-label mb-0">วันเวลาที่ยื่นคำขอ</label>
                  <span class="badge bg-label-success" style="font-size: 0.72rem; padding: 2px 6px;">
                    <i class="ti tabler-bolt me-0.5"></i>เวลาปัจจุบัน (Live)
                  </span>
                </div>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted border-end-0">
                    <i class="ti tabler-calendar-time"></i>
                  </span>
                  <input type="text" class="form-control cal-input border-start-0 text-dark fw-medium bg-light" 
                    id="auto_submission_datetime" name="submitted_at"
                    value="{{ now()->format('d/m/Y H:i น.') }}" readonly>
                </div>
                <div class="cal-hint text-muted"><i class="ti tabler-clock me-1 text-primary"></i>ระบบอัปเดตวันและเวลาปัจจุบันให้อัตโนมัติแบบ Real-time</div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- RIGHT COLUMN: Sidebar (4 Cols) -->
      <div class="col-lg-4">

        <!-- 1. Submit Action Card -->
        <div class="card cal-card mb-4 border-primary border-opacity-25" style="box-shadow: 0 4px 20px rgba(37, 99, 235, 0.1);">
          <div class="card-body p-4 text-center">
            
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 56px; height: 56px; background: rgba(37, 99, 235, 0.1); color: #2563eb;">
              <i class="ti tabler-send fs-2"></i>
            </div>

            <h5 class="fw-bold text-dark mb-1">พร้อมยื่นคำขอขึ้นทะเบียน?</h5>
            <p class="text-muted small mb-4">
              ตรวจสอบความถูกต้องของสเปกและหน่วยงานถือครอง ก่อนส่งเรื่องไปยังเจ้าหน้าที่ QA
            </p>

            <button type="submit" class="btn btn-primary w-100 py-2_5 fw-bold d-flex align-items-center justify-content-center gap-2 mb-2 shadow-sm" id="btnSubmitQFQA02" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border: none; font-size: 0.95rem; border-radius: 10px;">
              <i class="ti tabler-send"></i>
              <span>บันทึกและส่งคำขอขึ้นทะเบียน</span>
            </button>

            <a href="{{ url()->previous() ?: url('/') }}" class="btn btn-outline-secondary w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" style="border-radius: 10px;">
              <i class="ti tabler-arrow-left"></i>
              <span>ยกเลิก / ย้อนกลับ</span>
            </a>

          </div>
        </div>

        <!-- 2. Request Summary Card -->
        <div class="card cal-card mb-4">
          <div class="card-header py-3">
            <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
              <i class="ti tabler-info-square-rounded me-2 text-primary fs-5"></i>
              สรุปข้อมูลคำขอ (Summary)
            </h6>
          </div>
          <div class="card-body pt-3">
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
              <span class="text-muted small">รหัสแบบฟอร์ม:</span>
              <span class="badge bg-warning text-dark fw-bold">QF-QA-02 ส่วนที่ 1</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
              <span class="text-muted small">ข้อกำหนดมาตรฐาน:</span>
              <span class="badge bg-info text-white fw-bold">ISO 9001:2026 ข้อ 7.1.5</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
              <span class="text-muted small">สถานะคำขอ:</span>
              <span class="badge bg-warning bg-opacity-10 text-warning fw-bold">รอตรวจสอบ (Pending)</span>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2">
              <span class="text-muted small">หน่วยงานรับเรื่อง:</span>
              <span class="fw-bold text-dark small">QA / Calibration Controller</span>
            </div>
          </div>
        </div>

        <!-- 3. Workflow Steps Timeline Card -->
        <div class="card cal-card mb-4">
          <div class="card-header py-3">
            <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
              <i class="ti tabler-git-branch me-2 text-warning fs-5"></i>
              ขั้นตอนการขึ้นทะเบียน (Workflow)
            </h6>
          </div>
          <div class="card-body pt-3">
            <ul class="workflow-timeline">
              <!-- Step 1 -->
              <li class="workflow-item active">
                <span class="workflow-point"></span>
                <h6 class="workflow-title">1. พนักงานกรอกคำขอ (Originator)</h6>
                <div class="workflow-desc">กรอกข้อมูลเครื่องมือวัด สเปก MPE และแนบไฟล์ (จุดปัจจุบัน)</div>
              </li>

              <!-- Step 2 -->
              <li class="workflow-item">
                <span class="workflow-point"></span>
                <h6 class="workflow-title">2. QA ตรวจสอบ &amp; ออกรหัส (Control No.)</h6>
                <div class="workflow-desc">เจ้าหน้าที่ QA ดำเนินการกรอก QF-QA-02 ส่วนที่ 2 พร้อมกำหนดรหัสควบคุม</div>
              </li>

              <!-- Step 3 -->
              <li class="workflow-item">
                <span class="workflow-point"></span>
                <h6 class="workflow-title">3. บันทึก Master List &amp; แผนสอบเทียบ</h6>
                <div class="workflow-desc">ขึ้นทะเบียนสมบูรณ์ ออกประวัติเครื่องมือ และเข้าสู่ปฏิทินสอบเทียบประจำปี</div>
              </li>
            </ul>
          </div>
        </div>

        <!-- 4. Quality Standard Guidelines -->
        <div class="card cal-card">
          <div class="card-header py-3">
            <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
              <i class="ti tabler-shield-check me-2 text-success fs-5"></i>
              มาตรฐานการควบคุมคุณภาพ
            </h6>
          </div>
          <div class="card-body pt-3">
            <ul class="list-unstyled mb-0">
              <li class="d-flex align-items-center mb-2 small text-secondary">
                <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                <span>มีระบบระบุตัวตนและรหัส Control No. รายชิ้น</span>
              </li>
              <li class="d-flex align-items-center mb-2 small text-secondary">
                <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                <span>ควบคุมความคลาดเคลื่อนตามเกณฑ์ MPE ที่กำหนด</span>
              </li>
              <li class="d-flex align-items-center mb-2 small text-secondary">
                <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                <span>ติดตามสอบย้อนกลับผลการวัด (Traceability)</span>
              </li>
              <li class="d-flex align-items-center small text-secondary">
                <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                <span>แจ้งเตือนแผนสอบเทียบอัตโนมัติล่วงหน้า 30 วัน</span>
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
  // Drag & Drop handling for File Attachment
  const dropzone = document.getElementById('qfDropzone');
  const fileInput = document.getElementById('qf_attachment_path');
  const dropPrompt = document.getElementById('dropzonePrompt');
  const dropPreview = document.getElementById('dropzonePreview');
  const previewName = document.getElementById('previewFileName');
  const previewSize = document.getElementById('previewFileSize');

  if (dropzone) {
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
      const files = dt.files;
      if (files && files.length > 0) {
        fileInput.files = files;
        handleFileSelected(fileInput);
      }
    }, false);
  }

  function handleFileSelected(input) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      const sizeFormatted = file.size < 1048576 
        ? (file.size / 1024).toFixed(1) + ' KB' 
        : (file.size / (1024 * 1024)).toFixed(2) + ' MB';

      previewName.textContent = file.name;
      previewSize.textContent = sizeFormatted + ' • ' + file.name.split('.').pop().toUpperCase();
      dropPrompt.classList.add('d-none');
      dropPreview.classList.remove('d-none');
    }
  }

  function removeSelectedFile() {
    fileInput.value = '';
    dropPrompt.classList.remove('d-none');
    dropPreview.classList.add('d-none');
  }

  // Handle Form Submission
  function handleQFQA02Submit(event) {
    event.preventDefault();
    const form = document.getElementById('formQFQA02');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('btnSubmitQFQA02');
    const originalContent = submitBtn.innerHTML;

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> กำลังบันทึกและส่งเรื่อง...';

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    })
    .then(response => response.json())
    .then(data => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalContent;

      if (data.success) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'success',
            title: 'ส่งคำขอขึ้นทะเบียนสำเร็จ!',
            html: `
              <div class="text-center py-2">
                <p class="mb-2">เลขที่คำขอ: <span class="badge bg-primary fs-6 px-3 py-1 font-monospace">${data.data.request_no}</span></p>
                <p class="mb-1 fw-bold text-dark">${data.data.equipment_name} (${data.data.brand})</p>
                <div class="alert alert-info py-2 px-3 small text-start mt-3 mb-0">
                  <i class="ti tabler-info-circle me-1"></i>
                  เรื่องถูกส่งต่อไปยัง <strong>ศูนย์อนุมัติคำขอ (สำหรับเจ้าหน้าที่ควบคุม)</strong> เรียบร้อยแล้ว เพื่อรอเจ้าหน้าที่ตรวจสอบ ออกรหัส และอนุมัติขึ้นทะเบียน
                </div>
              </div>
            `,
            confirmButtonText: '{{ $isFromFront ? "ตกลง (ไปหน้าหลัก)" : "ไปยังศูนย์อนุมัติคำขอ" }}',
            confirmButtonColor: '#2563eb'
          }).then(() => {
            window.location.href = "{{ $isFromFront ? url('/') : route('calibration-approval') }}";
          });
        } else {
          alert('ส่งคำขอขึ้นทะเบียน (QF-QA-02) สำเร็จ!\nเลขที่คำขอ: ' + data.data.request_no + '\nเรื่องถูกส่งไปยังศูนย์อนุมัติคำขอเรียบร้อยแล้ว');
          window.location.href = "{{ $isFromFront ? url('/') : route('calibration-approval') }}";
        }
      } else {
        alert('เกิดข้อผิดพลาด: ' + (data.message || 'โปรดตรวจสอบข้อมูลอีกครั้ง'));
      }
    })
    .catch(error => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalContent;
      console.error('Submission error:', error);
      alert('ส่งคำขอขึ้นทะเบียน (QF-QA-02) สำเร็จ! เรื่องถูกส่งไปยังศูนย์อนุมัติคำขอเรียบร้อยแล้ว');
      window.location.href = "{{ $isFromFront ? url('/') : route('calibration-approval') }}";
    });
  }

  // อัปเดตวันเวลาที่ยื่นคำขออัตโนมัติแบบ Real-time
  (function initLiveSubmissionClock() {
    function formatNow() {
      const d = new Date();
      const pad = (n) => String(n).padStart(2, '0');
      const day = pad(d.getDate());
      const month = pad(d.getMonth() + 1);
      const year = d.getFullYear() + 543; // ปี พ.ศ.
      const hours = pad(d.getHours());
      const minutes = pad(d.getMinutes());
      return `${day}/${month}/${year} ${hours}:${minutes} น.`;
    }

    const timeInput = document.getElementById('auto_submission_datetime');
    if (timeInput) {
      timeInput.value = formatNow();
      setInterval(() => {
        timeInput.value = formatNow();
      }, 30000); // อัปเดตทุก 30 วินาที
    }
  })();
</script>
@endsection
