@php
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();
  $docCode = $document['document_code'] ?? ($document['code'] ?? 'DC-PR-001');
  $docTitle = $document['title'] ?? 'Procedure การควบคุมเอกสารสารสนเทศและบันทึกคุณภาพ';
  $docVer = $document['current_version'] ?? ($document['rev'] ?? '3.0');
  $docType = $document['type'] ?? 'Procedure (PR)';
  $docTypeCode = $document['type_code'] ?? 'PR';
  $docStatus = $document['status'] ?? 'Effective';
  $docDate = $document['effective_date'] ?? '01/10/2026';
  $docThaiDate = $document['thai_date'] ?? '01 ต.ค. 2569';
  $docReviewDate = $document['review_date'] ?? '01/10/2027';
  $docOwner = $document['owner'] ?? ($document['author'] ?? 'สมชาย มั่นคง (Document Controller)');
  $docDept = $document['department'] ?? ($document['dept'] ?? 'QA/QC');
  $docFac = $document['factory'] ?? 'Factory 1';
  $docStandard = $document['standard'] ?? 'ISO 9001:2015 & ISO 27001';
  $docConfidentiality = $document['confidentiality'] ?? 'Internal';
  $docPages = $document['pages'] ?? 14;
  $docFileName = $document['file_name'] ?? 'QMS-DC-001_v3.0_Procedure_Document_Control.pdf';
  $docFileSize = $document['file_size'] ?? '3.8 MB';
  $docDesc = $document['description'] ?? 'กำหนดขั้นตอนและแนวทางปฏิบัติในการจัดทำ การขอยื่นคำขอ DAR การทบทวน การอนุมัติ การควบคุมรหัสเอกสาร การแจกจ่าย และการจัดเก็บ ทำลายเอกสารสารสนเทศและบันทึกคุณภาพตามข้อกำหนด ISO 9001:2015 ข้อ 7.5';
@endphp

@extends('layouts/layoutFront')

@section('title', __('รายละเอียดเอกสาร : ') . $docCode . ' - QMES')

@section('page-style')
<style>
  body {
    background-color: #f4f5f7;
    color: #212529;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  /* 1. Hero Header Banner (Corporate Dark Modern) */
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

  /* Card Styles */
  .detail-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    margin-bottom: 1.5rem;
    overflow: hidden;
  }

  .detail-card .card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 1.15rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .detail-card .card-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
  }

  .detail-card .card-body {
    padding: 1.5rem;
  }

  /* Info Grid Labels & Values */
  .info-field-label {
    font-size: 0.8rem;
    color: #64748b;
    font-weight: 500;
    margin-bottom: 0.25rem;
  }

  .info-field-value {
    font-size: 0.95rem;
    color: #1e293b;
    font-weight: 600;
    margin-bottom: 0;
    line-height: 1.4;
  }

  .info-code-highlight {
    font-size: 1.35rem;
    font-weight: 800;
    color: #6366f1;
    letter-spacing: 0.5px;
  }

  /* Callout Remarks Box */
  .remarks-callout {
    background-color: #f8fafc;
    border-left: 4px solid #6366f1;
    border-radius: 6px;
    padding: 1rem 1.25rem;
  }

  /* File Preview Section */
  .file-preview-box {
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 2.5rem 1.5rem;
    text-align: center;
    transition: all 0.25s ease;
  }
  .file-preview-box:hover {
    border-color: #ea580c;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
  }

  .pdf-icon-wrapper {
    width: 76px;
    height: 76px;
    border-radius: 18px;
    background: #fef2f2;
    color: #dc2626;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    margin-bottom: 1rem;
    box-shadow: 0 4px 14px rgba(220, 38, 38, 0.15);
  }

  /* Timeline */
  .workflow-timeline {
    position: relative;
    padding-left: 1.75rem;
    list-style: none;
    margin: 0;
  }
  .workflow-timeline::before {
    content: "";
    position: absolute;
    top: 8px;
    bottom: 8px;
    left: 8px;
    width: 2px;
    background-color: #e2e8f0;
  }
  .workflow-item {
    position: relative;
    padding-bottom: 1.5rem;
  }
  .workflow-item:last-child {
    padding-bottom: 0.25rem;
  }
  .workflow-point {
    position: absolute;
    left: -1.75rem;
    top: 4px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 3px solid #ffffff;
    box-shadow: 0 0 0 2px #cbd5e1;
    background-color: #94a3b8;
  }
  .workflow-point.point-success {
    background-color: #10b981;
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.4);
  }
  .workflow-point.point-current {
    background-color: #ea580c;
    box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.4);
    animation: pointPulse 1.5s infinite;
  }
  @keyframes pointPulse {
    0% { transform: scale(0.95); }
    50% { transform: scale(1.15); }
    100% { transform: scale(0.95); }
  }

  /* Table Style */
  .version-table th {
    background-color: #1e293b;
    color: #ffffff;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 0.85rem 1rem;
    border: none;
  }
  .version-table td {
    vertical-align: middle;
    padding: 0.85rem 1rem;
    font-size: 0.88rem;
    border-bottom: 1px solid #f1f5f9;
  }

  /* Document Watermark in Preview Modal */
  .preview-watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    font-size: 3.5rem;
    font-weight: 900;
    color: rgba(234, 88, 12, 0.08);
    white-space: nowrap;
    pointer-events: none;
    user-select: none;
    z-index: 10;
  }
</style>
@endsection

@section('content')

<!-- 1. Hero Header Banner (ปรับเหมือนรูปที่ 2) -->
<header class="reg-hero-header">
  <div class="container position-relative">
    
    <!-- Top Row: Breadcrumb & Quick Action Buttons -->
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
            {{ $docCode }}
          </li>
        </ol>
      </nav>
      
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('front-dar-registration', ['ref_code' => $docCode]) }}" 
          class="btn btn-sm btn-warning text-dark fw-bold shadow-sm d-inline-flex align-items-center">
          <i class="ti tabler-file-plus me-1"></i>{{ __('ขอดำเนินการขึ้นทะเบียน') }}
        </a>
        <a href="{{ route('front-dar-tracking') }}" 
          class="btn btn-sm bg-white text-dark fw-semibold shadow-sm d-inline-flex align-items-center">
          <i class="ti tabler-timeline me-1 text-primary"></i>{{ __('ติดตามสถานะ') }}
        </a>
        <a href="{{ route('front-registered-documents') }}" 
          class="btn btn-sm text-white-50 d-inline-flex align-items-center" 
          style="background: rgba(255, 255, 255, 0.1);">
          <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
        </a>
      </div>
    </div>

    <!-- Title, Badges & Stats Card -->
    <div class="row align-items-center">
      <div class="col-lg-9">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
          <span class="badge bg-warning text-dark px-2_5 py-1 fw-bold fs-7">
            <i class="ti tabler-certificate me-1"></i>{{ $docType }}
          </span>
          <span class="text-white-50">|</span>
          <span class="badge bg-dark text-light border border-secondary px-2 py-1">
            {{ $docStandard }}
          </span>
          @if($docStatus === 'Effective')
            <span class="badge bg-success px-2 py-1">
              <i class="ti tabler-circle-check me-1"></i>{{ __('ประกาศบังคับใช้ล่าสุด') }}
            </span>
          @elseif($docStatus === 'Cancelled')
            <span class="badge bg-danger bg-opacity-75 text-white px-2 py-1">
              <i class="ti tabler-ban me-1"></i>{{ __('ยกเลิกการใช้งาน') }}
            </span>
          @else
            <span class="badge bg-secondary text-white px-2 py-1">
              <i class="ti tabler-clock me-1"></i>{{ __('รออนุมัติ / รอผล') }}
            </span>
          @endif
        </div>

        <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.5px;">
          {{ $docTitle }}
        </h2>
        <p class="text-white-50 mb-0 fs-6 lh-base" style="max-width: 860px;">
          {{ $docDesc }}
        </p>
      </div>

      <!-- Right Summary Widget -->
      <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
        <div class="d-inline-flex flex-column align-items-lg-end bg-dark bg-opacity-50 p-3 rounded-3 border border-secondary border-opacity-50 text-start text-lg-end" style="min-width: 220px;">
          <span class="text-white-50 small mb-1">{{ __('รหัสเอกสาร / Version') }}</span>
          <div class="display-6 fw-bold text-warning mb-0 font-monospace">
            v{{ $docVer }}
            <span class="fs-6 text-white-50 fw-normal">({{ $docTypeCode }})</span>
          </div>
          <span class="text-success small fw-medium mt-1">
            <i class="ti tabler-shield-check me-1"></i>{{ __('สถานะ: ควบคุมและมีผลบังคับใช้') }}
          </span>
        </div>
      </div>
    </div>

  </div>
</header>

<!-- 2. Main Content Container -->
<div class="container py-4">

  <!-- Action Bar: ย้อนกลับ, ดาวน์โหลด, พิมพ์ -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
      <h4 class="fw-bold mb-1 text-dark d-flex align-items-center">
        <i class="ti tabler-file-description me-2 text-primary fs-3"></i>{{ __('รายละเอียดเอกสาร') }}
      </h4>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
          <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-muted text-decoration-none">{{ __('หน้าหลัก') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('front-registered-documents') }}" class="text-muted text-decoration-none">Document Center</a></li>
          <li class="breadcrumb-item active text-primary fw-semibold">{{ $docCode }}</li>
        </ol>
      </nav>
    </div>
    
    <div class="d-flex gap-2">
      <a href="{{ route('front-registered-documents') }}" class="btn btn-outline-secondary d-inline-flex align-items-center">
        <i class="ti tabler-arrow-left me-1"></i>{{ __('ย้อนกลับ') }}
      </a>
      <button class="btn btn-outline-success d-inline-flex align-items-center" onclick="alert('ดาวน์โหลดไฟล์เอกสาร {{ $docCode }} (v{{ $docVer }})')">
        <i class="ti tabler-download me-1"></i>Download
      </button>
      <button class="btn btn-outline-secondary d-inline-flex align-items-center" onclick="window.print()">
        <i class="ti tabler-printer me-1"></i>Print
      </button>
    </div>
  </div>

  <div class="row g-4">
    
    <!-- Left Column (8 Cols): ข้อมูลเอกสาร, ไฟล์เอกสาร, ประวัติ Version -->
    <div class="col-lg-8">
      
      <!-- Card 1: ข้อมูลเอกสาร (Layout ตามรูปที่ 1) -->
      <div class="detail-card">
        <div class="card-header">
          <h5 class="card-title">
            <i class="ti tabler-info-circle me-2 text-primary"></i>{{ __('ข้อมูลเอกสาร') }}
          </h5>
          <span class="badge bg-light text-secondary border font-monospace">{{ $docCode }}</span>
        </div>
        <div class="card-body">
          <div class="row g-4">
            
            <!-- Row 1: QMS Code & ชื่อเอกสาร -->
            <div class="col-md-4">
              <div class="info-field-label">QMS Code</div>
              <div class="info-code-highlight font-monospace">{{ $docCode }}</div>
            </div>
            <div class="col-md-8">
              <div class="info-field-label">ชื่อเอกสาร</div>
              <div class="info-field-value text-dark fs-6">{{ $docTitle }}</div>
            </div>

            <!-- Row 2: ประเภทเอกสาร, Version ปัจจุบัน, สถานะ -->
            <div class="col-md-4">
              <div class="info-field-label">ประเภทเอกสาร</div>
              <div>
                <span class="badge bg-label-secondary px-3 py-1 fs-7 fw-semibold rounded-pill" style="background-color: #f1f5f9; color: #475569;">
                  {{ $docType }}
                </span>
              </div>
            </div>
            <div class="col-md-4">
              <div class="info-field-label">Version ปัจจุบัน</div>
              <div>
                <span class="badge bg-label-dark px-3 py-1 fs-7 fw-semibold font-monospace rounded-pill" style="background-color: #e2e8f0; color: #1e293b;">
                  v{{ $docVer }}
                </span>
              </div>
            </div>
            <div class="col-md-4">
              <div class="info-field-label">สถานะ</div>
              <div>
                @if($docStatus === 'Effective')
                  <span class="badge bg-success px-3 py-1 fs-7 fw-semibold rounded-pill">
                    <i class="ti tabler-check me-1"></i>Effective
                  </span>
                @elseif($docStatus === 'Cancelled')
                  <span class="badge bg-danger px-3 py-1 fs-7 fw-semibold rounded-pill">
                    <i class="ti tabler-ban me-1"></i>Cancelled
                  </span>
                @else
                  <span class="badge bg-warning text-dark px-3 py-1 fs-7 fw-semibold rounded-pill">
                    Pending
                  </span>
                @endif
              </div>
            </div>

            <!-- Row 3: Effective Date, เจ้าของเอกสาร, แผนก -->
            <div class="col-md-4">
              <div class="info-field-label">Effective Date</div>
              <div class="info-field-value fw-semibold text-dark">
                <i class="ti tabler-calendar me-1 text-primary"></i>{{ $docDate }}
              </div>
            </div>
            <div class="col-md-4">
              <div class="info-field-label">เจ้าของเอกสาร</div>
              <div class="info-field-value text-dark">
                <i class="ti tabler-user me-1 text-muted"></i>{{ $docOwner }}
              </div>
            </div>
            <div class="col-md-4">
              <div class="info-field-label">แผนก</div>
              <div class="info-field-value text-dark">
                <i class="ti tabler-building me-1 text-muted"></i>{{ $docDept }}
              </div>
            </div>

            <!-- Row 4: โรงงาน -->
            <div class="col-md-4">
              <div class="info-field-label">โรงงาน</div>
              <div class="info-field-value text-dark">
                <i class="ti tabler-map-pin me-1 text-danger"></i>{{ $docFac }}
              </div>
            </div>
            <div class="col-md-4">
              <div class="info-field-label">มาตรฐานที่อ้างอิง</div>
              <div class="info-field-value text-dark">{{ $docStandard }}</div>
            </div>
            <div class="col-md-4">
              <div class="info-field-label">ระดับชั้นความลับ</div>
              <div class="info-field-value text-dark">
                <span class="badge bg-label-info" style="background-color: #e0f2fe; color: #0284c7;">{{ $docConfidentiality }}</span>
              </div>
            </div>

            <!-- Row 5: เหตุผล/หมายเหตุ -->
            <div class="col-12">
              <div class="info-field-label">เหตุผล/หมายเหตุ</div>
              <div class="remarks-callout mt-1">
                <p class="mb-0 text-secondary lh-base fs-7">
                  {{ $docDesc }}
                </p>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Card 2: ไฟล์เอกสาร (Layout ตามรูปที่ 1) -->
      <div class="detail-card">
        <div class="card-header">
          <h5 class="card-title text-danger">
            <i class="ti tabler-file-type-pdf me-2"></i>{{ __('ไฟล์เอกสาร') }}
          </h5>
          <button class="btn btn-sm btn-outline-success d-inline-flex align-items-center" onclick="alert('กำลังดาวน์โหลด {{ $docFileName }}')">
            <i class="ti tabler-download me-1"></i>Download v{{ $docVer }}
          </button>
        </div>
        <div class="card-body">
          <div class="file-preview-box">
            <div class="pdf-icon-wrapper">
              <i class="ti tabler-file-type-pdf"></i>
            </div>
            <h6 class="fw-bold text-dark mb-1 font-monospace fs-6">{{ $docFileName }}</h6>
            <p class="text-muted small mb-3">
              ขนาดไฟล์: <span class="fw-semibold text-dark">{{ $docFileSize }}</span> | 
              จำนวนหน้า: <span class="fw-semibold text-dark">{{ $docPages }} หน้า</span> | 
              ประเภท: <span class="fw-semibold text-dark">Adobe Acrobat PDF (.pdf)</span>
            </p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
              <button class="btn btn-primary d-inline-flex align-items-center px-3" data-bs-toggle="modal" data-bs-target="#previewModal">
                <i class="ti tabler-eye me-1"></i>Preview เอกสาร
              </button>
              <button class="btn btn-outline-success d-inline-flex align-items-center px-3" onclick="alert('กำลังดาวน์โหลด {{ $docFileName }}')">
                <i class="ti tabler-download me-1"></i>ดาวน์โหลดฉบับเต็ม
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3: ประวัติ Version (Version History) -->
      <div class="detail-card">
        <div class="card-header">
          <h5 class="card-title">
            <i class="ti tabler-history me-2 text-info"></i>{{ __('ประวัติ Version') }}
          </h5>
          <span class="badge bg-light text-muted border">ทั้งหมด 4 ฉบับ</span>
        </div>
        <div class="table-responsive">
          <table class="table version-table table-hover mb-0">
            <thead>
              <tr>
                <th>Version</th>
                <th>DAR Number</th>
                <th>วันที่มีผล</th>
                <th>สถานะ</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr class="table-success table-opacity-10">
                <td>
                  <strong class="font-monospace text-success fs-6">v3.0</strong>
                  <span class="badge bg-success ms-1 small">Current</span>
                </td>
                <td class="font-monospace fw-semibold">DAR-2026-00100</td>
                <td>01/10/2026</td>
                <td><span class="badge bg-success">Effective</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-success" title="Download v3.0" onclick="alert('ดาวน์โหลด v3.0')">
                    <i class="ti tabler-download"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="font-monospace fw-semibold text-dark">v2.0</span></td>
                <td class="font-monospace text-muted">DAR-2025-00080</td>
                <td>01/01/2026</td>
                <td><span class="badge bg-secondary">Superseded</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-secondary" title="Download v2.0" onclick="alert('ดาวน์โหลด v2.0')">
                    <i class="ti tabler-download"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="font-monospace fw-semibold text-dark">v1.1</span></td>
                <td class="font-monospace text-muted">DAR-2024-00055</td>
                <td>01/07/2025</td>
                <td><span class="badge bg-secondary">Superseded</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-secondary" title="Download v1.1" onclick="alert('ดาวน์โหลด v1.1')">
                    <i class="ti tabler-download"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="font-monospace fw-semibold text-dark">v1.0</span></td>
                <td class="font-monospace text-muted">DAR-2023-00012</td>
                <td>01/01/2024</td>
                <td><span class="badge bg-secondary">Superseded</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-secondary" title="Download v1.0" onclick="alert('ดาวน์โหลด v1.0')">
                    <i class="ti tabler-download"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <!-- Right Column (4 Cols): Approval Timeline, Distribution, Audit Trail -->
    <div class="col-lg-4">
      
      <!-- Side Card 1: Approval Timeline -->
      <div class="detail-card">
        <div class="card-header">
          <h5 class="card-title fs-6">
            <i class="ti tabler-timeline me-2 text-primary"></i>Approval Timeline (สายอนุมัติ)
          </h5>
        </div>
        <div class="card-body">
          <ul class="workflow-timeline">
            
            <!-- Step 1 -->
            <li class="workflow-item">
              <span class="workflow-point point-success"></span>
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold text-dark small">1. สร้างคำขอ DAR</span>
                <span class="badge bg-light text-muted small" style="font-size: 0.7rem;">03/10/2026 08:30</span>
              </div>
              <p class="text-muted mb-0 small">สมชาย มั่นคง (Originator / DCC)</p>
            </li>

            <!-- Step 2 -->
            <li class="workflow-item">
              <span class="workflow-point point-success"></span>
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold text-dark small">2. HA Approved</span>
                <span class="badge bg-light text-muted small" style="font-size: 0.7rem;">03/10/2026 10:15</span>
              </div>
              <p class="text-muted mb-0 small">นภา สุขใจ (Head of Area)</p>
            </li>

            <!-- Step 3 -->
            <li class="workflow-item">
              <span class="workflow-point point-success"></span>
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold text-dark small">3. QMR Approved</span>
                <span class="badge bg-light text-muted small" style="font-size: 0.7rem;">04/10/2026 09:00</span>
              </div>
              <p class="text-muted mb-0 small">วิชัย พงษ์ดี (QMR Representative)</p>
            </li>

            <!-- Step 4 -->
            <li class="workflow-item">
              <span class="workflow-point point-success"></span>
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold text-dark small">4. CEO Approved</span>
                <span class="badge bg-light text-muted small" style="font-size: 0.7rem;">04/10/2026 14:20</span>
              </div>
              <p class="text-muted mb-0 small">สมศักดิ์ ชัยชนะ (Chief Executive)</p>
            </li>

            <!-- Step 5 -->
            <li class="workflow-item">
              <span class="workflow-point point-success"></span>
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold text-success small">5. ประกาศใช้งาน (Published)</span>
                <span class="badge bg-success bg-opacity-10 text-success small" style="font-size: 0.7rem;">01/10/2026 08:00</span>
              </div>
              <p class="text-muted mb-0 small">ระบบ Auto-Publish Master List</p>
            </li>

          </ul>
        </div>
      </div>

      <!-- Side Card 2: Distribution & Acknowledgment -->
      <div class="detail-card">
        <div class="card-header">
          <h5 class="card-title fs-6">
            <i class="ti tabler-send me-2 text-info"></i>Distribution &amp; Acknowledgment
          </h5>
          <span class="badge bg-success bg-opacity-10 text-success fw-bold small">88% เฉลี่ย</span>
        </div>
        <div class="card-body p-0">
          <div class="list-group list-group-flush">
            
            <div class="list-group-item p-3 border-0 border-bottom">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold text-dark small">QC – Factory 1 (โรงงานหลัก)</span>
                <span class="badge bg-success rounded-pill">100%</span>
              </div>
              <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-success" style="width: 100%"></div>
              </div>
              <div class="d-flex justify-content-between mt-1 text-muted" style="font-size: 0.75rem;">
                <span class="text-success"><i class="ti tabler-check me-1"></i>รับทราบครบถ้วน</span>
                <span>8 / 8 คน</span>
              </div>
            </div>

            <div class="list-group-item p-3 border-0 border-bottom">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold text-dark small">QC – Factory 2</span>
                <span class="badge bg-warning rounded-pill">83%</span>
              </div>
              <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-warning" style="width: 83%"></div>
              </div>
              <div class="d-flex justify-content-between mt-1 text-muted" style="font-size: 0.75rem;">
                <span class="text-warning"><i class="ti tabler-clock me-1"></i>รอรับทราบ 1 คน</span>
                <span>5 / 6 คน</span>
              </div>
            </div>

            <div class="list-group-item p-3 border-0">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold text-dark small">QC – Factory 3</span>
                <span class="badge bg-danger rounded-pill">60%</span>
              </div>
              <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-danger" style="width: 60%"></div>
              </div>
              <div class="d-flex justify-content-between mt-1 text-muted" style="font-size: 0.75rem;">
                <span class="text-danger"><i class="ti tabler-alert-circle me-1"></i>ยังไม่ได้รับทราบ 2 คน</span>
                <span>3 / 5 คน</span>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Side Card 3: Quick Action Menu -->
      <div class="detail-card">
        <div class="card-header">
          <h5 class="card-title fs-6">
            <i class="ti tabler-bolt me-2 text-warning"></i>เมนูดำเนินการด่วน
          </h5>
        </div>
        <div class="card-body">
          <div class="d-grid gap-2">
            <a href="{{ route('front-dar-registration', ['ref_code' => $docCode]) }}" 
              class="btn btn-warning text-dark fw-bold d-flex align-items-center justify-content-center">
              <i class="ti tabler-file-pencil me-1 fs-5"></i>ขอยื่นคำขอแก้ไขเอกสาร (DAR)
            </a>
            <a href="{{ route('front-registered-documents') }}" 
              class="btn btn-outline-secondary d-flex align-items-center justify-content-center">
              <i class="ti tabler-list me-1"></i>กลับไปยัง Master List
            </a>
          </div>
        </div>
      </div>

    </div>

  </div>

</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      
      <div class="modal-header bg-dark text-white py-3">
        <div class="d-flex align-items-center gap-2">
          <i class="ti tabler-file-type-pdf text-danger fs-3"></i>
          <div>
            <h6 class="modal-title fw-bold text-white mb-0" id="previewModalLabel">
              Preview เอกสาร: <span class="text-warning font-monospace">{{ $docCode }}</span> - {{ $docTitle }}
            </h6>
            <span class="badge bg-dark border border-secondary text-white-50" style="font-size: 0.72rem;">
              Version {{ $docVer }} | {{ $docStatus }} | {{ $docDate }}
            </span>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-sm btn-outline-light" onclick="window.print()"><i class="ti tabler-printer me-1"></i>พิมพ์</button>
          <button class="btn btn-sm btn-success" onclick="alert('ดาวน์โหลดไฟล์เอกสาร {{ $docFileName }}')"><i class="ti tabler-download me-1"></i>ดาวน์โหลด</button>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>

      <div class="modal-body p-4 position-relative bg-light" style="min-height: 540px;">
        <!-- Watermark -->
        <div class="preview-watermark">
          CONTROLLED COPY - KUMWELL QMS
        </div>

        <!-- Simulated PDF Document Page -->
        <div class="bg-white shadow p-5 mx-auto rounded border" style="max-width: 820px; position: relative; z-index: 20;">
          
          <!-- Document Header Table -->
          <div class="border border-dark mb-4">
            <div class="row g-0 text-center">
              <div class="col-3 p-3 border-end border-dark d-flex align-items-center justify-content-center">
                <img src="{{ asset('assets/img/footer_logo_2x.webp') }}" alt="Kumwell Logo" style="height: 36px; max-width: 100%;">
              </div>
              <div class="col-6 p-3 border-end border-dark">
                <div class="fw-bold small text-muted">KUMWELL CORPORATION PUBLIC COMPANY LIMITED</div>
                <div class="fw-bold fs-6 text-dark mt-1">{{ $docTitle }}</div>
                <div class="small text-muted font-monospace mt-1">QMS ISO 9001:2015 &amp; ISO 27001</div>
              </div>
              <div class="col-3 p-2 text-start small font-monospace">
                <div><strong>DOC:</strong> {{ $docCode }}</div>
                <div><strong>REV:</strong> {{ $docVer }}</div>
                <div><strong>DATE:</strong> {{ $docDate }}</div>
                <div><strong>PAGE:</strong> 1 of {{ $docPages }}</div>
              </div>
            </div>
          </div>

          <!-- Document Body Content Preview -->
          <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">1. วัตถุประสงค์ (Objective)</h5>
          <p class="text-secondary small lh-base mb-4">
            ระเบียบปฏิบัตินี้จัดทำขึ้นเพื่อกำหนดแนวทางการควบคุมเอกสารสารสนเทศและบันทึกคุณภาพในระบบบริหารงานคุณภาพ (QMS) ของบริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน) ให้มีความถูกต้อง เป็นปัจจุบัน สอดคล้องตามข้อกำหนด ISO 9001:2015 ข้อ 7.5
          </p>

          <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">2. ขอบเขต (Scope)</h5>
          <p class="text-secondary small lh-base mb-4">
            ครอบคลุมทุกฝ่ายและทุกแผนกภายใน {{ $docFac }} และศูนย์ปฏิบัติการที่เกี่ยวข้องกับการจัดทำ ทบทวน อนุมัติ ประกาศใช้ แจกจ่าย และทำลายเอกสาร
          </p>

          <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">3. รายละเอียดและขั้นตอนการปฏิบัติงาน</h5>
          <div class="p-3 bg-light rounded mb-4 text-muted small">
            <ul class="mb-0 ps-3">
              <li class="mb-1"><strong>ผู้จัดทำ (Originator):</strong> ยื่นคำขอ DAR ผ่านระบบ Document Intranet พร้อมแนบไฟล์ร่างเอกสาร</li>
              <li class="mb-1"><strong>หัวหน้าแผนก (HA):</strong> ตรวจสอบความถูกต้องและลงนามอนุมัติผ่านระบบภายใน 3 วันทำการ</li>
              <li class="mb-1"><strong>ตัวแทนฝ่ายบริหาร (QMR):</strong> ตรวจสอบความสอดคล้องตามข้อกำหนดมาตรฐานสากล</li>
              <li class="mb-1"><strong>ผู้มีอำนาจลงนาม (CEO):</strong> อนุมัติประกาศบังคับใช้อย่างเป็นทางการ</li>
              <li><strong>เจ้าหน้าที่ควบคุมเอกสาร (DCC):</strong> ขึ้นทะเบียนใน Master List และแจ้งเวียนผู้เกี่ยวข้อง</li>
            </ul>
          </div>

          <div class="text-center pt-3 border-top text-muted small">
            --- จบหน้าตัวอย่างเอกสารฉบับทางการ (Page 1) ---
          </div>

        </div>

      </div>

      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="alert('กำลังเปิดดูเอกสารฉบับสมบูรณ์')">
          <i class="ti tabler-external-link me-1"></i>เปิดในแท็บใหม่
        </button>
      </div>

    </div>
  </div>
</div>

@endsection
