@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'สร้าง DAR Request')

@section('page-style')
  <style>
    /* --- Header & Stepper Progress Styles --- */
    .dar-header-card {
      border-radius: 14px;
      border: 1px solid rgba(0, 0, 0, 0.06);
      background: #ffffff;
      box-shadow: 0 2px 12px rgba(47, 43, 61, 0.06);
    }

    [data-bs-theme="dark"] .dar-header-card,
    [data-bs-theme="dark"] .dar-stepper-card {
      background: #2f3349;
      border-color: rgba(255, 255, 255, 0.08);
    }

    .dar-stepper-card {
      border-radius: 14px;
      border: 1px solid rgba(0, 0, 0, 0.06);
      background: #ffffff;
      box-shadow: 0 2px 12px rgba(47, 43, 61, 0.06);
    }

    .dar-stepper-wrapper {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      overflow-x: auto;
      padding: 0.25rem 0;
      gap: 0.5rem;
    }

    .dar-step-item {
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
      padding: 8px 14px;
      border-radius: 10px;
      transition: all 0.25s ease;
      user-select: none;
      text-decoration: none;
      flex-shrink: 0;
    }

    .dar-step-item:hover {
      background-color: rgba(115, 103, 240, 0.05);
    }

    .dar-step-badge {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.95rem;
      background-color: #f1f2f6;
      color: #6e6b7b;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      flex-shrink: 0;
    }

    .dar-step-item.active .dar-step-badge {
      background: linear-gradient(135deg, #7367f0 0%, #9055fd 100%);
      color: #ffffff;
      box-shadow: 0 4px 14px rgba(115, 103, 240, 0.4);
      transform: scale(1.05);
    }

    .dar-step-title {
      font-weight: 600;
      font-size: 0.92rem;
      color: #4b465c;
      line-height: 1.25;
      margin-bottom: 2px;
    }

    .dar-step-item.active .dar-step-title {
      color: #7367f0;
      font-weight: 700;
    }

    .dar-step-subtitle {
      font-size: 0.76rem;
      color: #8b8897;
    }

    .dar-step-divider {
      color: #b9b9c3;
      font-size: 1.15rem;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    /* --- Option Selectable Cards (Request Types) --- */
    .dar-type-card {
      display: block;
      border: 2px solid #e7e7eb;
      border-radius: 14px;
      padding: 1.25rem 1.25rem 1.1rem;
      cursor: pointer;
      background: #ffffff;
      transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
      position: relative;
      user-select: none;
      height: 100%;
    }

    .dar-type-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 22px rgba(47, 43, 61, 0.1);
    }

    .dar-type-card .icon-box {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.55rem;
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

    /* Checked: New Document (Primary) */
    #typeNew:checked+.dar-type-card {
      border-color: #7367f0 !important;
      background: linear-gradient(180deg, rgba(115, 103, 240, 0.05) 0%, #ffffff 100%);
      box-shadow: 0 6px 20px rgba(115, 103, 240, 0.18);
    }

    #typeNew:checked+.dar-type-card .check-circle {
      background-color: #7367f0;
      border-color: #7367f0;
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(115, 103, 240, 0.4);
    }

    /* Checked: Revise Document (Warning) */
    #typeRevise:checked+.dar-type-card {
      border-color: #ff9f43 !important;
      background: linear-gradient(180deg, rgba(255, 159, 67, 0.06) 0%, #ffffff 100%);
      box-shadow: 0 6px 20px rgba(255, 159, 67, 0.18);
    }

    #typeRevise:checked+.dar-type-card .check-circle {
      background-color: #ff9f43;
      border-color: #ff9f43;
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(255, 159, 67, 0.4);
    }

    /* Checked: Cancel Document (Danger) */
    #typeCancel:checked+.dar-type-card {
      border-color: #ea5455 !important;
      background: linear-gradient(180deg, rgba(234, 84, 85, 0.06) 0%, #ffffff 100%);
      box-shadow: 0 6px 20px rgba(234, 84, 85, 0.18);
    }

    #typeCancel:checked+.dar-type-card .check-circle {
      background-color: #ea5455;
      border-color: #ea5455;
      color: #ffffff;
      box-shadow: 0 2px 6px rgba(234, 84, 85, 0.4);
    }

    /* --- Upload Area --- */
    .dar-dropzone {
      border: 2px dashed #7367f0;
      border-radius: 14px;
      background: rgba(115, 103, 240, 0.02);
      padding: 2.2rem 1.5rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.25s ease;
    }

    .dar-dropzone:hover {
      background: rgba(115, 103, 240, 0.06);
      border-color: #5e50ee;
      transform: translateY(-2px);
    }

    .dar-dropzone .upload-icon-bubble {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: rgba(115, 103, 240, 0.1);
      color: #7367f0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      font-size: 1.9rem;
      transition: all 0.3s ease;
    }

    .dar-dropzone:hover .upload-icon-bubble {
      transform: scale(1.1);
      background: #7367f0;
      color: #ffffff;
    }

    /* --- Section Card Header Badges --- */
    .step-section-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      border-radius: 8px;
      background: rgba(115, 103, 240, 0.12);
      color: #7367f0;
      font-weight: 700;
      font-size: 0.85rem;
      margin-right: 0.6rem;
    }
  </style>
@endsection

@section('content')
  <!-- Breadcrumb Navigation -->
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent; font-size: 0.9rem;">
      <li class="breadcrumb-item">
        <a href="{{ url('/') }}" class="text-primary text-decoration-none d-inline-flex align-items-center fw-medium">
          <i class="ti tabler-home me-1"></i>หน้าหลัก
        </a>
      </li>
      <li class="breadcrumb-item">
        <a href="{{ url('/dar/my-requests') }}" class="text-muted text-decoration-none">DAR</a>
      </li>
      <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page" style="color: #f59e0b !important;">
        สร้างคำขอใหม่
      </li>
    </ol>
  </nav>

  <!-- Page Header Card (ใส่กรอบหัวข้อ) -->
  <div class="card dar-header-card mb-4">
    <div class="card-body py-3 px-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <h4 class="fw-bold mb-0 d-flex align-items-center">
            <span
              class="avatar avatar-sm bg-label-primary rounded p-2 me-2 d-inline-flex align-items-center justify-content-center">
              <i class="ti tabler-file-plus fs-4"></i>
            </span>
            สร้าง DAR Request
          </h4>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-label-info px-3 py-2 fs-7 fw-medium">
            <i class="ti tabler-clock-record me-1"></i>สถานะ: แบบร่าง (Draft)
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Modern Stepper Navigation Bar -->
  <div class="card dar-stepper-card mb-4">
    <div class="card-body py-3 px-4">
      <div class="dar-stepper-wrapper">
        <!-- Step 1 -->
        <a href="#section-step-1" class="dar-step-item active" data-step="1">
          <div class="dar-step-badge">01</div>
          <div>
            <div class="dar-step-title">ประเภทคำขอ</div>
            <div class="dar-step-subtitle">เลือกรูปแบบ DAR</div>
          </div>
        </a>

        <div class="dar-step-divider">
          <i class="ti tabler-chevron-right"></i>
        </div>

        <!-- Step 2 -->
        <a href="#section-step-2" class="dar-step-item" data-step="2">
          <div class="dar-step-badge">02</div>
          <div>
            <div class="dar-step-title">ข้อมูลเอกสาร</div>
            <div class="dar-step-subtitle">รายละเอียด & ขอบเขต</div>
          </div>
        </a>

        <div class="dar-step-divider">
          <i class="ti tabler-chevron-right"></i>
        </div>

        <!-- Step 3 -->
        <a href="#section-step-3" class="dar-step-item" data-step="3">
          <div class="dar-step-badge">03</div>
          <div>
            <div class="dar-step-title">Upload ไฟล์</div>
            <div class="dar-step-subtitle">แนบไฟล์ร่างเอกสาร</div>
          </div>
        </a>

        <div class="dar-step-divider">
          <i class="ti tabler-chevron-right"></i>
        </div>

        <!-- Step 4 -->
        <a href="#section-step-4" class="dar-step-item" data-step="4">
          <div class="dar-step-badge">04</div>
          <div>
            <div class="dar-step-title">Submit คำขอ</div>
            <div class="dar-step-subtitle">ส่งเข้าสู่สายอนุมัติ</div>
          </div>
        </a>
      </div>
    </div>
  </div>

  <!-- Form & Sidebar Content -->
  <form id="darCreateForm" action="{{ url('/dar/my-requests') }}" method="GET">
    <div class="row g-4">
      <div class="col-lg-8">

        <!-- Step 1: Request Type Selection -->
        <div class="card mb-4" id="section-step-1">
          <div class="card-header border-bottom py-3 d-flex align-items-center justify-content-between">
            <h5 class="card-title mb-0 d-flex align-items-center">
              <span class="step-section-badge">1</span>
              ประเภทคำขอ (Request Type)
            </h5>
            <span class="text-danger small fw-semibold">* จำเป็นต้องเลือก</span>
          </div>
          <div class="card-body pt-4">
            <div class="row g-3">
              <!-- Option 1: New Document -->
              <div class="col-md-4">
                <input class="d-none" type="radio" name="requestType" id="typeNew" value="new" checked>
                <label class="dar-type-card" for="typeNew">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box bg-label-primary">
                      <i class="ti tabler-file-plus text-primary"></i>
                    </div>
                    <div class="check-circle">
                      <i class="ti tabler-check"></i>
                    </div>
                  </div>
                  <h5 class="fw-bold text-heading mb-1">New Document</h5>
                  <span class="badge bg-label-primary mb-2">ขึ้นทะเบียนใหม่</span>
                  <p class="text-muted small mb-0">สำหรับเอกสารฉบับใหม่ที่ยังไม่เคยมีรหัสในระบบ QMES</p>
                </label>
              </div>

              <!-- Option 2: Revise Document -->
              <div class="col-md-4">
                <input class="d-none" type="radio" name="requestType" id="typeRevise" value="revise">
                <label class="dar-type-card" for="typeRevise">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box bg-label-warning">
                      <i class="ti tabler-file-pencil text-warning"></i>
                    </div>
                    <div class="check-circle">
                      <i class="ti tabler-check"></i>
                    </div>
                  </div>
                  <h5 class="fw-bold text-heading mb-1">Revise Document</h5>
                  <span class="badge bg-label-warning mb-2">แก้ไข / ปรับปรุง</span>
                  <p class="text-muted small mb-0">มีเอกสารเดิมในระบบ ต้องการปรับแก้เนื้อหาหรือออก Rev. ใหม่</p>
                </label>
              </div>

              <!-- Option 3: Cancel Document -->
              <div class="col-md-4">
                <input class="d-none" type="radio" name="requestType" id="typeCancel" value="cancel">
                <label class="dar-type-card" for="typeCancel">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box bg-label-danger">
                      <i class="ti tabler-file-x text-danger"></i>
                    </div>
                    <div class="check-circle">
                      <i class="ti tabler-check"></i>
                    </div>
                  </div>
                  <h5 class="fw-bold text-heading mb-1">Cancel Document</h5>
                  <span class="badge bg-label-danger mb-2">ขอยกเลิกใช้งาน</span>
                  <p class="text-muted small mb-0">ขอยกเลิกเอกสารเดิมที่ล้าสมัย หรือยุติกระบวนการใช้งานแล้ว</p>
                </label>
              </div>
            </div>

            <!-- Dynamic Field: Select Existing Document (Shows when Revise or Cancel is selected) -->
            <div id="existingDocSection" class="mt-4 p-3 rounded-3 bg-light border border-dashed"
              style="display: none;">
              <div class="d-flex align-items-center mb-2">
                <i class="ti tabler-file-search text-primary me-2 fs-5"></i>
                <label class="form-label fw-bold mb-0 text-heading">
                  เลือกเอกสารเดิมที่ต้องการดำเนินการ <span class="text-danger">*</span>
                </label>
              </div>
              <div class="row g-3">
                <div class="col-md-8">
                  <select class="form-select" id="existingDocSelect">
                    <option value="">-- ค้นหารหัสเอกสารหรือชื่อเอกสารเดิมที่มีผลบังคับใช้ --</option>
                    <option value="DC-PR-001">DC-PR-001 : ขั้นตอนการควบคุมเอกสารสารสนเทศ (Rev.02 - มีผลบังคับใช้)
                    </option>
                    <option value="QA-WI-015">QA-WI-015 : วิธีปฏิบัติงานการตรวจสอบคุณภาพสินค้า (Rev.01 - มีผลบังคับใช้)
                    </option>
                    <option value="PR-POL-003">PR-POL-003 : นโยบายการจัดซื้อจัดจ้าง (Rev.00 - มีผลบังคับใช้)</option>
                    <option value="IT-SOP-002">IT-SOP-002 : มาตรการความปลอดภัยสารสนเทศ ISO 27001 (Rev.03 - มีผลบังคับใช้)
                    </option>
                  </select>
                </div>
                <div class="col-md-4">
                  <div class="input-group">
                    <span class="input-group-text bg-white text-muted">Rev. ปัจจุบัน</span>
                    <input type="text" class="form-control bg-white" id="currentRevDisplay" value="-"
                      readonly>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 2: Document Info -->
        <div class="card mb-4" id="section-step-2">
          <div class="card-header border-bottom py-3">
            <h5 class="card-title mb-0 d-flex align-items-center">
              <span class="step-section-badge">2</span>
              ข้อมูลเอกสาร (Document Information)
            </h5>
          </div>
          <div class="card-body pt-4">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-semibold">ชื่อเอกสาร (Document Name) <span
                    class="text-danger">*</span></label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-file-description"></i></span>
                  <input type="text" id="docNameInput" class="form-control"
                    placeholder="กรอกชื่อเอกสาร เช่น Procedure การควบคุมเอกสารสารสนเทศ" required>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">ประเภทเอกสาร (Type) <span class="text-danger">*</span></label>
                <select class="form-select" id="docTypeSelect" required>
                  <option value="">-- เลือกประเภทเอกสาร --</option>
                  <option value="DC">Document Control (DC)</option>
                  <option value="PR">Procedure (PR)</option>
                  <option value="WI">Work Instruction (WI)</option>
                  <option value="FM">Form (FM)</option>
                  <option value="PO">Policy (PO)</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">เจ้าของเอกสาร (Document Owner) <span
                    class="text-danger">*</span></label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-user"></i></span>
                  <input type="text" class="form-control" value="สมชาย มั่นคง" readonly>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">
                  <i class="ti tabler-building text-primary me-1"></i>แผนก / หน่วยงาน (Department) <span class="text-danger">*</span>
                </label>
                <select class="form-select select2" name="department" required>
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

              <div class="col-md-6">
                <label class="form-label fw-semibold">วันที่ต้องการให้มีผล (Target Effective Date)</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-calendar"></i></span>
                  <input type="date" class="form-control" value="{{ date('Y-m-d', strtotime('+7 days')) }}">
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">เอกสารที่เกี่ยวข้อง (Related QMES Code)</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-link"></i></span>
                  <input type="text" class="form-control" placeholder="เช่น QM-001, DC-WI-004">
                </div>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">เหตุผลและความจำเป็น (Reason for Request) <span
                    class="text-danger">*</span></label>
                <textarea class="form-control" rows="3"
                  placeholder="ระบุเหตุผลในการขอขึ้นทะเบียน/แก้ไข/ยกเลิก เช่น ปรับปรุงให้สอดคล้องกับมาตรฐาน ISO 9001:2026 ข้อกำหนด 7.5"
                  required></textarea>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">รายละเอียดการเปลี่ยนแปลง (Change Description)</label>
                <textarea class="form-control" rows="2" placeholder="ระบุจุดแก้ไขหรือเนื้อหาที่เพิ่ม/ตัดทอนโดยสังเขป (ถ้ามี)"></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 3: File Upload -->
        <div class="card mb-4" id="section-step-3">
          <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 d-flex align-items-center">
              <span class="step-section-badge">3</span>
              Upload ไฟล์เอกสาร (File Attachments)
            </h5>
            <span class="badge bg-label-primary">รองรับ PDF, DOCX, XLSX</span>
          </div>
          <div class="card-body pt-4">
            <!-- Dropzone Area -->
            <input type="file" id="darFileInput" class="d-none" multiple
              accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg">
            <div class="dar-dropzone" id="darDropzone" onclick="document.getElementById('darFileInput').click()">
              <div class="upload-icon-bubble">
                <i class="ti tabler-cloud-upload"></i>
              </div>
              <h6 class="fw-bold mb-1 text-heading">ลากและวางไฟล์เอกสารที่นี่ หรือ <span
                  class="text-primary text-decoration-underline">คลิกเพื่อเลือกไฟล์</span></h6>
              <p class="text-muted small mb-2">รองรับไฟล์: <strong>PDF, DOCX, XLSX, JPG, PNG</strong></p>
              <span class="badge bg-label-secondary px-3 py-1">ขนาดสูงสุด 20 MB ต่อไฟล์</span>
            </div>

            <!-- Uploaded Files Preview List -->
            <div class="mt-3" id="fileListContainer">
              <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light border mb-2">
                <div class="d-flex align-items-center gap-3">
                  <div class="avatar avatar-sm bg-label-danger rounded d-flex align-items-center justify-content-center">
                    <i class="ti tabler-file-type-pdf fs-4"></i>
                  </div>
                  <div>
                    <p class="mb-0 small fw-bold text-heading">Procedure_Document_Control_v3.pdf</p>
                    <small class="text-muted">ขนาด 2.4 MB &bull; พร้อมอัปโหลด</small>
                  </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <span class="badge bg-label-success small"><i class="ti tabler-check me-1"></i>พร้อมส่ง</span>
                  <button type="button" class="btn btn-sm btn-icon btn-label-danger"
                    onclick="this.closest('.d-flex').remove()"><i class="ti tabler-trash"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 4: Action Buttons / Submit -->
        <div class="card mb-4" id="section-step-4">
          <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <button type="button" class="btn btn-label-secondary">
              <i class="ti tabler-device-floppy me-1"></i>บันทึก Draft ชั่วคราว
            </button>
            <div class="d-flex gap-2">
              <a href="{{ url('/dar/my-requests') }}" class="btn btn-outline-danger">
                <i class="ti tabler-x me-1"></i>ยกเลิก
              </a>
              <button type="submit" class="btn btn-primary px-4 shadow">
                <i class="ti tabler-send me-1"></i>ส่งคำขอ DAR (Submit)
              </button>
            </div>
          </div>
        </div>

      </div>

      <!-- Right Sidebar: Info & Workflow -->
      <div class="col-lg-4">

        <!-- Guideline Card -->
        <div class="card mb-4">
          <div class="card-header border-bottom py-3">
            <h6 class="card-title mb-0 d-flex align-items-center text-heading fw-bold">
              <i class="ti tabler-info-circle me-2 text-info fs-5"></i>
              ข้อมูลและเงื่อนไขการส่งคำขอ
            </h6>
          </div>
          <div class="card-body pt-3">
            <div class="alert alert-primary mb-3 p-3 d-flex align-items-start gap-2">
              <i class="ti tabler-info-circle fs-4 mt-1"></i>
              <div class="small">
                <strong>DAR Number</strong> จะถูกสร้างและรันเลขอัตโนมัติทันทีหลังท่านกด <strong>Submit</strong>
              </div>
            </div>
            <ul class="list-unstyled mb-0">
              <li class="d-flex align-items-center mb-2 small">
                <i class="ti tabler-circle-check text-success me-2 fs-5"></i>
                ระบบจะส่งแจ้งเตือน Notification ให้ผู้ตรวจทานทันที
              </li>
              <li class="d-flex align-items-center mb-2 small">
                <i class="ti tabler-circle-check text-success me-2 fs-5"></i>
                ติดตามขั้นตอนและประวัติการอนุมัติได้แบบ Real-time
              </li>
              <li class="d-flex align-items-center mb-2 small">
                <i class="ti tabler-circle-check text-success me-2 fs-5"></i>
                บันทึก Audit Trail ทุกการเปลี่ยนแปลงตามมาตรฐาน ISO
              </li>
              <li class="d-flex align-items-center small">
                <i class="ti tabler-circle-check text-success me-2 fs-5"></i>
                QMES Code จะถูกออกให้อัตโนมัติหลัง CEO อนุมัติ
              </li>
            </ul>
          </div>
        </div>

        <!-- Workflow Timeline Card -->
        <div class="card">
          <div class="card-header border-bottom py-3">
            <h6 class="card-title mb-0 d-flex align-items-center text-heading fw-bold">
              <i class="ti tabler-git-branch me-2 text-primary fs-5"></i>
              ขั้นตอนการอนุมัติ (Workflow)
            </h6>
          </div>
          <div class="card-body pt-3">
            <ul class="timeline timeline-outline mb-0">

              <!-- Step 1 Originator (Current) -->
              <li class="timeline-item timeline-item-transparent pb-3">
                <span class="timeline-point timeline-point-primary"></span>
                <div class="timeline-event">
                  <div class="d-flex justify-content-between align-items-center">
                    <h6 class="small fw-bold mb-0 text-primary">1. Originator (ผู้ขอ)</h6>
                    <span class="badge bg-primary text-white" style="font-size: 0.65rem;">กำลังทำรายการ</span>
                  </div>
                  <small class="text-muted">กรอกข้อมูลและแนบไฟล์เพื่อส่งคำขอ</small>
                </div>
              </li>

              <!-- Step 2 HA Review -->
              <li class="timeline-item timeline-item-transparent pb-3">
                <span class="timeline-point timeline-point-secondary"></span>
                <div class="timeline-event">
                  <h6 class="small fw-semibold mb-0 text-heading">2. HA Review</h6>
                  <small class="text-muted">ตรวจสอบความถูกต้องและรูปแบบเอกสาร</small>
                </div>
              </li>

              <!-- Step 3 QMR Approval -->
              <li class="timeline-item timeline-item-transparent pb-3">
                <span class="timeline-point timeline-point-secondary"></span>
                <div class="timeline-event">
                  <h6 class="small fw-semibold mb-0 text-heading">3. QMR Approval</h6>
                  <small class="text-muted">พิจารณาอนุมัติตามระบบบริหารคุณภาพ</small>
                </div>
              </li>

              <!-- Step 4 CEO Approval -->
              <li class="timeline-item timeline-item-transparent pb-3">
                <span class="timeline-point timeline-point-secondary"></span>
                <div class="timeline-event">
                  <h6 class="small fw-semibold mb-0 text-heading">4. CEO Approval</h6>
                  <small class="text-muted">อนุมัติขั้นสุดท้ายสำหรับการบังคับใช้</small>
                </div>
              </li>

              <!-- Step 5 QMES Code & Publish -->
              <li class="timeline-item timeline-item-transparent pb-3">
                <span class="timeline-point timeline-point-secondary"></span>
                <div class="timeline-event">
                  <h6 class="small fw-semibold mb-0 text-heading">5. QMES Code & Publish</h6>
                  <small class="text-muted">สร้างรหัสเอกสารอัตโนมัติและเผยแพร่</small>
                </div>
              </li>

              <!-- Step 6 Distribution -->
              <li class="timeline-item timeline-item-transparent">
                <span class="timeline-point timeline-point-secondary"></span>
                <div class="timeline-event">
                  <h6 class="small fw-semibold mb-0 text-heading">6. แจกจ่าย & รับทราบ</h6>
                  <small class="text-muted">ส่งมอบให้แผนกที่เกี่ยวข้องลงนามรับทราบ</small>
                </div>
              </li>

            </ul>
          </div>
        </div>

      </div>
    </div>
  </form>
@endsection

@section('page-script')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const radioInputs = document.querySelectorAll('input[name="requestType"]');
      const existingDocSection = document.getElementById('existingDocSection');
      const existingDocSelect = document.getElementById('existingDocSelect');
      const currentRevDisplay = document.getElementById('currentRevDisplay');
      const docNameInput = document.getElementById('docNameInput');

      // Handle Request Type changes
      function updateRequestTypeView() {
        const selectedValue = document.querySelector('input[name="requestType"]:checked')?.value;
        if (selectedValue === 'revise' || selectedValue === 'cancel') {
          existingDocSection.style.display = 'block';
        } else {
          existingDocSection.style.display = 'none';
        }
      }

      radioInputs.forEach(radio => {
        radio.addEventListener('change', updateRequestTypeView);
      });

      // Populate Rev and title when existing doc is picked
      if (existingDocSelect) {
        existingDocSelect.addEventListener('change', function() {
          if (this.value === 'DC-PR-001') {
            currentRevDisplay.value = 'Rev. 02';
            if (!docNameInput.value) docNameInput.value = 'ขั้นตอนการควบคุมเอกสารสารสนเทศ';
          } else if (this.value === 'QA-WI-015') {
            currentRevDisplay.value = 'Rev. 01';
            if (!docNameInput.value) docNameInput.value = 'วิธีปฏิบัติงานการตรวจสอบคุณภาพสินค้า';
          } else if (this.value === 'PR-POL-003') {
            currentRevDisplay.value = 'Rev. 00';
            if (!docNameInput.value) docNameInput.value = 'นโยบายการจัดซื้อจัดจ้าง';
          } else if (this.value === 'IT-SOP-002') {
            currentRevDisplay.value = 'Rev. 03';
            if (!docNameInput.value) docNameInput.value = 'มาตรการความปลอดภัยสารสนเทศ ISO 27001';
          } else {
            currentRevDisplay.value = '-';
          }
        });
      }

      // Stepper click to smooth scroll & update active state
      const stepperItems = document.querySelectorAll('.dar-step-item');
      stepperItems.forEach(item => {
        item.addEventListener('click', function(e) {
          stepperItems.forEach(i => i.classList.remove('active'));
          this.classList.add('active');
        });
      });

      // File Input Drag & Drop listener
      const fileInput = document.getElementById('darFileInput');
      const fileListContainer = document.getElementById('fileListContainer');
      if (fileInput) {
        fileInput.addEventListener('change', function() {
          if (this.files && this.files.length > 0) {
            for (let i = 0; i < this.files.length; i++) {
              const file = this.files[i];
              const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
              let iconClass = 'ti-file text-primary';
              if (file.name.endsWith('.pdf')) iconClass = 'ti-file-type-pdf text-danger';
              else if (file.name.endsWith('.doc') || file.name.endsWith('.docx')) iconClass =
                'ti-file-type-doc text-info';
              else if (file.name.endsWith('.xls') || file.name.endsWith('.xlsx')) iconClass =
                'ti-file-type-xls text-success';

              const itemHtml = `
              <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light border mb-2">
                <div class="d-flex align-items-center gap-3">
                  <div class="avatar avatar-sm bg-label-secondary rounded d-flex align-items-center justify-content-center">
                    <i class="ti ${iconClass} fs-4"></i>
                  </div>
                  <div>
                    <p class="mb-0 small fw-bold text-heading">${file.name}</p>
                    <small class="text-muted">ขนาด ${sizeMB} MB &bull; พร้อมอัปโหลด</small>
                  </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <span class="badge bg-label-success small"><i class="ti tabler-check me-1"></i>พร้อมส่ง</span>
                  <button type="button" class="btn btn-sm btn-icon btn-label-danger" onclick="this.closest('.d-flex').remove()"><i class="ti tabler-trash"></i></button>
                </div>
              </div>
            `;
              fileListContainer.insertAdjacentHTML('beforeend', itemHtml);
            }
          }
        });
      }
    });
  </script>
@endsection
