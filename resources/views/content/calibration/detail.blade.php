@php
  use Illuminate\Support\Facades\Auth;
  $isFromFront = request()->is('front*') || !auth()->check() || (auth()->user()->role ?? '') !== 'admin';
  $pageConfigs = $isFromFront ? ['myLayout' => 'front'] : ['myLayout' => 'vertical'];
  $configData = Helper::appClasses();
  $currLocale = app()->getLocale();

  $eqId = $equipment['equipment_id'] ?? ($equipment['request_no'] ?? '-');
  $rawStatus = strtoupper($equipment['status'] ?? 'PENDING');
  $isPending = in_array($rawStatus, ['PENDING', 'PENDING_APPROVAL', 'WAITING']);
  $isRepair = in_array($rawStatus, ['REPAIR', 'UNDER_REPAIR']);
  $isScrapped = in_array($rawStatus, ['CANCELLED', 'DECOMMISSIONED', 'SCRAP']);
@endphp

@extends($isFromFront ? 'layouts/layoutFront' : 'layouts/layoutMaster')

@section('title', 'รายละเอียดเครื่องมือวัด: ' . ($equipment['equipment_name'] ?? $eqId) . ' - QMES')

@section('vendor-style')
<style>
  body {
    background-color: #f8f9fa;
    color: #2f3349;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  /* Header Banner (Corporate Dark Modern) */
  .cal-detail-header {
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

  .cal-detail-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.15) 0%, transparent 60%);
    pointer-events: none;
  }

  .cal-detail-wrapper {
    max-width: 1480px;
    margin: 0 auto;
    padding: 2.25rem 1rem 4.5rem;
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

  .detail-label {
    font-size: 0.82rem;
    color: #64748b;
    margin-bottom: 0.25rem;
    font-weight: 500;
  }

  .detail-value {
    font-size: 0.96rem;
    color: #1e293b;
    font-weight: 600;
  }

  /* Calibration Sticker Preview Widget */
  .cal-sticker-widget {
    background: #ffffff;
    border: 2px solid #22c55e;
    border-radius: 12px;
    padding: 1.25rem;
    position: relative;
    box-shadow: 0 4px 14px rgba(34, 197, 94, 0.12);
  }

  .cal-sticker-header {
    background: #22c55e;
    color: #ffffff;
    font-weight: 700;
    font-size: 0.88rem;
    text-align: center;
    padding: 0.35rem 0.5rem;
    border-radius: 6px;
    letter-spacing: 0.5px;
    margin-bottom: 0.85rem;
  }

  @media print {
    .cal-detail-header, .no-print, .btn, .navbar, .footer {
      display: none !important;
    }
    .cal-detail-wrapper {
      max-width: 100% !important;
      padding: 0 !important;
    }
    .cal-card {
      box-shadow: none !important;
      border: 1px solid #000000 !important;
    }
  }
</style>
@endsection

@section('content')

<!-- Header Banner (Corporate Dark Modern) -->
<header class="cal-detail-header">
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
          <a href="{{ route('calibration-approval') }}" class="text-white-50 text-decoration-none">
            ระบบเครื่องมือวัดและสอบเทียบ
          </a>
        </li>
        <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
          รายละเอียดเครื่องมือวัด
        </li>
      </ol>
    </nav>

    <!-- Title & Subtitle Banner -->
    <div class="row align-items-center">
      <div class="col-lg-8">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
          <span class="badge bg-warning text-dark px-2.5 py-1 fw-bold fs-7">
            <i class="ti tabler-tools me-1"></i>สมุดประวัติเครื่องมือวัด (QF-QA-04)
          </span>
          <span class="text-white-50 d-none d-sm-inline">|</span>
          <span class="badge bg-info text-white px-2.5 py-1 fw-semibold">
            <i class="ti tabler-certificate me-1"></i>ISO 9001:2026 ข้อ 7.1.5
          </span>
          @if($isPending)
            <span class="badge bg-warning text-dark px-2.5 py-1 fw-bold">
              <i class="ti tabler-clock-hour-4 me-1"></i>รออนุมัติขึ้นทะเบียน (Pending)
            </span>
          @elseif($isRepair)
            <span class="badge bg-danger text-white px-2.5 py-1 fw-bold">
              <i class="ti tabler-wrench me-1"></i>ส่งซ่อม (Under Repair)
            </span>
          @elseif($isScrapped)
            <span class="badge bg-secondary text-white px-2.5 py-1 fw-bold">
              <i class="ti tabler-archive me-1"></i>ยกเลิกใช้งานแล้ว (Scrapped)
            </span>
          @else
            <span class="badge bg-success text-white px-2.5 py-1 fw-bold">
              <i class="ti tabler-check me-1"></i>ใช้งานปกติ (Active &bull; In-Cal)
            </span>
          @endif
        </div>

        <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.4px;">
          {{ $equipment['equipment_name'] ?? 'เครื่องมือวัด' }}
          @if(!empty($equipment['brand']))
            <span class="text-white-50 fw-normal fs-5">({{ $equipment['brand'] }})</span>
          @endif
        </h2>
        <p class="text-white-50 mb-0 fs-6 lh-base" style="max-width: 820px;">
          ข้อมูลสเปกเครื่องมือวัด เกณฑ์ค่าความคลาดเคลื่อนที่ยอมรับได้ (MPE) และประวัติการสอบเทียบย้อนหลังตามระบบบริหารคุณภาพ Kumwell QMES
        </p>
      </div>

      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <div class="d-inline-flex flex-column align-items-lg-end p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.12);">
          <div>
            <span class="text-white-50 small mb-1 d-block">รหัสเครื่องมือควบคุม (Control No.)</span>
            <span class="text-warning small fw-medium">
              <i class="ti tabler-tag me-1"></i>{{ $equipment['department'] ?? 'QA' }}
            </span>
          </div>
          <div class="display-6 fw-bold text-warning mb-0 font-monospace" style="font-size: 1.8rem;">
            {{ $eqId }}
          </div>
        </div>
      </div>
    </div>

  </div>
</header>

<div class="cal-detail-wrapper">

  <!-- Top Action Button Bar -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 no-print">
    <div class="d-flex align-items-center gap-2">
      <a href="{{ url()->previous() ?: route('calibration-approval') }}" class="btn btn-outline-secondary d-flex align-items-center gap-1.5 shadow-xs">
        <i class="ti tabler-arrow-left"></i> ย้อนกลับ
      </a>
      <a href="{{ route('calibration-approval') }}" class="btn btn-outline-primary d-flex align-items-center gap-1.5 shadow-xs">
        <i class="ti tabler-list-check"></i> ศูนย์อนุมัติคำขอ
      </a>
      <a href="{{ route('calibration-calendar') }}" class="btn btn-outline-info d-flex align-items-center gap-1.5 shadow-xs">
        <i class="ti tabler-calendar-event"></i> แผนสอบเทียบประจำปี
      </a>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" class="btn btn-primary d-flex align-items-center gap-1.5 shadow-xs" onclick="window.print()">
        <i class="ti tabler-printer"></i> พิมพ์ใบประวัติ (QF-QA-04)
      </button>
      @if(!empty($equipment['attachment_path']))
        <a href="{{ (str_starts_with($equipment['attachment_path'], 'http') || str_starts_with($equipment['attachment_path'], '/')) ? $equipment['attachment_path'] : ('/' . $equipment['attachment_path']) }}" target="_blank" class="btn btn-success d-flex align-items-center gap-1.5 shadow-xs">
          <i class="ti tabler-file-download"></i> ดาวน์โหลดเอกสารแนบ
        </a>
      @endif
    </div>
  </div>

  <div class="row g-4">

    <!-- LEFT COLUMN: Main Detail Cards (8 Cols) -->
    <div class="col-lg-8">

      <!-- 1. ข้อมูลทั่วไปของเครื่องมือวัด (General Information) -->
      <div class="card cal-card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
            <span class="badge bg-primary bg-opacity-10 text-primary me-2 p-1.5 rounded-2">
              <i class="ti tabler-info-circle fs-5"></i>
            </span>
            ข้อมูลเครื่องมือวัดทั่วไป (General Information)
          </h5>
          <span class="badge bg-light text-dark font-monospace border px-2.5 py-1">
            {{ $eqId }}
          </span>
        </div>

        <div class="card-body">
          <div class="row g-3 g-md-4">
            
            <div class="col-md-6">
              <div class="detail-label">ชื่อเครื่องมือวัด (Equipment Name)</div>
              <div class="detail-value text-primary fs-5">{{ $equipment['equipment_name'] ?? '-' }}</div>
            </div>

            <div class="col-md-6">
              <div class="detail-label">ยี่ห้อ / รุ่น (Brand / Model)</div>
              <div class="detail-value">{{ $equipment['brand'] ?? '-' }}</div>
            </div>

            <div class="col-md-4">
              <div class="detail-label">Serial Number (S/N)</div>
              <div class="detail-value font-monospace text-dark">{{ $equipment['serial_number'] ?? '-' }}</div>
            </div>

            <div class="col-md-4">
              <div class="detail-label">หมวดหมู่เครื่องมือ (Category)</div>
              <div class="detail-value">
                <span class="badge bg-info bg-opacity-10 text-info fw-bold">
                  {{ $equipment['category'] ?? 'General Tool' }}
                </span>
              </div>
            </div>

            <div class="col-md-4">
              <div class="detail-label">แผนกที่ถือครอง / ใช้งาน</div>
              <div class="detail-value">
                <span class="badge bg-secondary bg-opacity-10 text-dark fw-bold">
                  {{ $equipment['department'] ?? '-' }}
                </span>
              </div>
            </div>

            <div class="col-md-6">
              <div class="detail-label">ผู้ถือครอง / ผู้รับผิดชอบ (Custodian)</div>
              <div class="detail-value text-dark d-flex align-items-center gap-1.5">
                <i class="ti tabler-user text-muted"></i>
                <span>{{ $equipment['custodian'] ?? ($equipment['requested_by'] ?? 'เจ้าหน้าที่ประจำแผนก') }}</span>
              </div>
            </div>

            <div class="col-md-6">
              <div class="detail-label">จุดติดตั้ง / สถานที่จัดเก็บ (Storage Location)</div>
              <div class="detail-value text-dark d-flex align-items-center gap-1.5">
                <i class="ti tabler-map-pin text-danger"></i>
                <span>{{ $equipment['location'] ?? ($equipment['calibration_location'] ?? 'ห้องปฏิบัติการ / จุดตรวจสอบประจำไลน์') }}</span>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- 2. ข้อมูลสเปกการวัด & ค่าคลาดเคลื่อน (Measurement & Tolerance) -->
      <div class="card cal-card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
            <span class="badge bg-success bg-opacity-10 text-success me-2 p-1.5 rounded-2">
              <i class="ti tabler-arrows-left-right fs-5"></i>
            </span>
            ข้อมูลสเปกการวัด &amp; ค่าคลาดเคลื่อนที่ยอมรับได้ (Measurement &amp; Tolerance Specs)
          </h5>
          <span class="badge bg-success bg-opacity-10 text-success fw-bold">MPE Specification</span>
        </div>

        <div class="card-body">
          <div class="row g-3 g-md-4">
            
            <div class="col-md-6">
              <div class="p-3 rounded-3 bg-light border">
                <div class="detail-label text-muted">ย่านการวัดใช้งาน (Measurement Range)</div>
                <div class="detail-value fs-5 text-dark fw-bold">
                  <i class="ti tabler-ruler-2 text-primary me-1"></i>
                  {{ $equipment['measurement_range'] ?? '-' }}
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 rounded-3 bg-light border">
                <div class="detail-label text-muted">ค่าความคลาดเคลื่อนที่ยอมรับได้ (Acceptable Error / MPE)</div>
                <div class="detail-value fs-5 text-danger fw-bold">
                  <i class="ti tabler-alert-circle text-danger me-1"></i>
                  {{ $equipment['acceptable_error'] ?? '-' }}
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="detail-label">รอบความถี่ในการสอบเทียบ</div>
              <div class="detail-value text-dark">
                <i class="ti tabler-clock text-warning me-1"></i>
                {{ $equipment['calibration_frequency'] ?? '1 ปี (12 เดือน)' }}
              </div>
            </div>

            <div class="col-md-4">
              <div class="detail-label">สถานที่สอบเทียบ (Cal Location)</div>
              <div class="detail-value text-dark">
                {{ $equipment['calibration_location'] ?? 'สอบเทียบภายนอก (External)' }}
              </div>
            </div>

            <div class="col-md-4">
              <div class="detail-label">สถาบัน / ห้องปฏิบัติการสอบเทียบ</div>
              <div class="detail-value text-primary fw-bold">
                {{ $equipment['external_institute'] ?? 'NIMT / Lab ISO 17025' }}
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- 3. ประวัติการสอบเทียบและการบำรุงรักษา (Calibration History Trail - QF-QA-04) -->
      <div class="card cal-card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
            <span class="badge bg-warning bg-opacity-10 text-warning me-2 p-1.5 rounded-2">
              <i class="ti tabler-history fs-5"></i>
            </span>
            บันทึกประวัติการสอบเทียบ (Calibration Records Log - QF-QA-04)
          </h5>
          <span class="badge bg-primary px-2.5 py-1 text-white">
            ประวัติย้อนหลัง ({{ count($equipment['history_records'] ?? []) }} ครั้ง)
          </span>
        </div>

        <div class="card-body p-0">
          @if(!empty($equipment['history_records']) && count($equipment['history_records']) > 0)
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr class="text-nowrap small text-muted">
                    <th class="ps-4">วันที่สอบเทียบ</th>
                    <th>ประเภท</th>
                    <th>สถาบัน / ผู้สอบเทียบ</th>
                    <th>เลขที่ใบรับรอง (Cert No.)</th>
                    <th>ค่าความคลาดเคลื่อนจริง</th>
                    <th>ผลการสอบเทียบ</th>
                    <th class="pe-4">ผู้ตรวจสอบ</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($equipment['history_records'] as $rec)
                    <tr>
                      <td class="ps-4 fw-bold font-monospace small">
                        <i class="ti tabler-calendar text-primary me-1"></i>
                        {{ $rec['date'] ?? '-' }}
                      </td>
                      <td>
                        <span class="badge {{ $rec['badge_class'] ?? 'bg-label-info' }} small">
                          {{ $rec['type_label'] ?? ($rec['type'] ?? 'External') }}
                        </span>
                      </td>
                      <td class="small">{{ $rec['institute'] ?? ($equipment['external_institute'] ?? '-') }}</td>
                      <td class="font-monospace fw-bold text-primary small">
                        {{ $rec['cert_no'] ?? '-' }}
                      </td>
                      <td class="font-monospace small text-dark">{{ $rec['error_value'] ?? '-' }}</td>
                      <td>
                        @if(($rec['result'] ?? '') === 'Passed')
                          <span class="badge bg-success px-2 py-1"><i class="ti tabler-check me-1"></i>ผ่านเกณฑ์</span>
                        @else
                          <span class="badge bg-danger px-2 py-1"><i class="ti tabler-x me-1"></i>ไม่ผ่านเกณฑ์</span>
                        @endif
                      </td>
                      <td class="pe-4 small text-muted">{{ $rec['inspector'] ?? 'QA Lead' }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div class="text-center py-5 text-muted">
              <div class="avatar avatar-lg rounded-circle mx-auto mb-3 bg-light d-flex align-items-center justify-content-center text-muted" style="width: 56px; height: 56px;">
                <i class="ti tabler-clipboard-text fs-2"></i>
              </div>
              <h6 class="fw-bold text-dark mb-1">ยังไม่มีประวัติการสอบเทียบย้อนหลัง</h6>
              <p class="small text-muted mb-0">เครื่องมือวัดนี้เพิ่งขึ้นทะเบียนใหม่ หรืออยู่ในขั้นตอนรอรอบการสอบเทียบครั้งแรก</p>
            </div>
          @endif
        </div>
      </div>

      <!-- 4. แฟ้มเอกสารและใบรับรองแนบ (Certificates & Attachments) -->
      <div class="card cal-card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
            <span class="badge bg-info bg-opacity-10 text-info me-2 p-1.5 rounded-2">
              <i class="ti tabler-paperclip fs-5"></i>
            </span>
            เอกสารแนบและใบรับรองการสอบเทียบ (Certificates &amp; Attachments)
          </h5>
          <span class="badge bg-light text-muted border">Digital Assets</span>
        </div>

        <div class="card-body">
          @if(!empty($equipment['attachment_path']))
            @php
              $fileUrl = (str_starts_with($equipment['attachment_path'], 'http') || str_starts_with($equipment['attachment_path'], '/')) 
                ? $equipment['attachment_path'] 
                : ('/' . $equipment['attachment_path']);
              $ext = strtolower(pathinfo($equipment['attachment_path'], PATHINFO_EXTENSION));
            @endphp

            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light border mb-3">
              <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="avatar avatar-md rounded d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: #e0f2fe; color: #0284c7;">
                  <i class="ti tabler-file-certificate fs-2"></i>
                </div>
                <div class="min-w-0">
                  <div class="fw-bold text-dark text-truncate">{{ basename($equipment['attachment_path']) }}</div>
                  <div class="small text-muted">ไฟล์เอกสารแนบ / ใบรับรองผลสอบเทียบ • พร้อมเปิดใช้งาน</div>
                </div>
              </div>
              <div class="d-flex align-items-center gap-2">
                <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-primary d-flex align-items-center gap-1 shadow-xs">
                  <i class="ti tabler-external-link"></i> เปิดดูไฟล์
                </a>
                <a href="{{ $fileUrl }}" download class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1 shadow-xs">
                  <i class="ti tabler-download"></i> ดาวน์โหลด
                </a>
              </div>
            </div>

            @if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
              <div class="text-center p-3 border rounded-3 bg-white mt-3">
                <img src="{{ $fileUrl }}" alt="ภาพเครื่องมือวัด" class="img-fluid rounded shadow-sm" style="max-height: 380px;">
                <div class="small text-muted mt-2">ภาพถ่ายเครื่องมือวัดจริง / Nameplate ประจำเครื่อง</div>
              </div>
            @endif
          @else
            <div class="p-3 text-center text-muted border rounded-3 bg-light bg-opacity-50">
              <i class="ti tabler-paperclip me-1 text-secondary"></i>ไม่มีไฟล์แนบที่ผูกไว้กับรายการนี้
            </div>
          @endif
        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN: Sidebar Summary & Widget (4 Cols) -->
    <div class="col-lg-4">

      <!-- 1. Calibration Health & Sticker Preview -->
      <div class="card cal-card mb-4 border-success border-opacity-25" style="box-shadow: 0 4px 20px rgba(34, 197, 94, 0.1);">
        <div class="card-header py-3 bg-white">
          <h6 class="card-title mb-0 d-flex align-items-center text-success fw-bold" style="font-size: 0.94rem;">
            <i class="ti tabler-badge-check me-2 fs-5"></i>
            สติกเกอร์และสถานะความพร้อมสอบเทียบ
          </h6>
        </div>
        <div class="card-body p-4">
          
          <!-- Sticker Mock Widget -->
          <div class="cal-sticker-widget mb-3">
            <div class="cal-sticker-header">
              <i class="ti tabler-shield-check me-1"></i> CALIBRATION PASSED
            </div>
            <div class="small d-flex justify-content-between py-1 border-bottom">
              <span class="text-muted">Control No:</span>
              <span class="font-monospace fw-bold text-dark">{{ $eqId }}</span>
            </div>
            <div class="small d-flex justify-content-between py-1 border-bottom">
              <span class="text-muted">Cal Date:</span>
              <span class="font-monospace text-dark fw-bold">{{ $equipment['cal_date'] ?? now()->format('d/m/Y') }}</span>
            </div>
            <div class="small d-flex justify-content-between py-1 border-bottom">
              <span class="text-muted">Next Due:</span>
              <span class="font-monospace text-danger fw-bold">{{ $equipment['due_date'] ?? now()->addYear()->format('d/m/Y') }}</span>
            </div>
            <div class="small d-flex justify-content-between py-1">
              <span class="text-muted">Cal By:</span>
              <span class="text-dark fw-semibold">{{ $equipment['external_institute'] ?? 'NIMT / QA Lab' }}</span>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted small">สถานะปัจจุบัน:</span>
            <span class="badge bg-success text-white fw-bold">พร้อมใช้งาน (ACTIVE)</span>
          </div>

          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted small">รอบสอบเทียบล่าสุด:</span>
            <span class="fw-bold text-dark small">{{ $equipment['cal_date'] ?? '-' }}</span>
          </div>

          <div class="d-flex justify-content-between align-items-center py-2">
            <span class="text-muted small">กำหนดสอบเทียบถัดไป:</span>
            <span class="fw-bold text-danger small">{{ $equipment['due_date'] ?? '-' }}</span>
          </div>

        </div>
      </div>

      <!-- 2. Request & Ownership Meta Card -->
      <div class="card cal-card mb-4">
        <div class="card-header py-3">
          <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
            <i class="ti tabler-certificate me-2 text-primary fs-5"></i>
            ข้อมูลคำขอ &amp; สายการอนุมัติ (Governance)
          </h6>
        </div>
        <div class="card-body pt-3">
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted small">เลขที่คำขอ (Request No.):</span>
            <span class="font-monospace fw-bold text-primary small">
              {{ $equipment['request_no'] ?? ($matchedRequest['request_no'] ?? 'REQ-REG-2026-001') }}
            </span>
          </div>

          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted small">ผู้ยื่นคำขอขึ้นทะเบียน:</span>
            <span class="fw-bold text-dark small">{{ $equipment['requested_by'] ?? ($equipment['custodian'] ?? '-') }}</span>
          </div>

          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted small">แผนกผู้ยื่นคำขอ:</span>
            <span class="badge bg-light text-dark border">{{ $equipment['department'] ?? '-' }}</span>
          </div>

          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted small">วันที่ยื่นเรื่อง:</span>
            <span class="fw-semibold text-secondary small">{{ $equipment['created_at'] ?? now()->format('d/m/Y') }}</span>
          </div>

          <div class="d-flex justify-content-between align-items-center py-2">
            <span class="text-muted small">ผู้อนุมัติขึ้นทะเบียน (QA):</span>
            <span class="fw-bold text-success small">{{ $equipment['approved_by'] ?? 'วิชัย สุขสันต์ (QA Lead)' }}</span>
          </div>
        </div>
      </div>

      <!-- 3. Quick Actions Menu -->
      <div class="card cal-card mb-4">
        <div class="card-header py-3">
          <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
            <i class="ti tabler-bolt me-2 text-warning fs-5"></i>
            การดำเนินการด่วน (Quick Actions)
          </h6>
        </div>
        <div class="card-body pt-3 d-flex flex-column gap-2">
          
          <a href="{{ route('calibration-history') }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-between py-2 text-start">
            <span class="d-flex align-items-center gap-2">
              <i class="ti tabler-notebook fs-5 text-primary"></i>
              <span>ดูสมุดประวัติทั้งหมด (Master List)</span>
            </span>
            <i class="ti tabler-chevron-right text-muted"></i>
          </a>

          <a href="{{ route('calibration-approval') }}" class="btn btn-outline-warning w-100 d-flex align-items-center justify-content-between py-2 text-start">
            <span class="d-flex align-items-center gap-2">
              <i class="ti tabler-checklist fs-5 text-warning"></i>
              <span>กลับสู่ศูนย์อนุมัติคำขอ (Approval Center)</span>
            </span>
            <i class="ti tabler-chevron-right text-muted"></i>
          </a>

          <a href="{{ route('calibration-calendar') }}" class="btn btn-outline-info w-100 d-flex align-items-center justify-content-between py-2 text-start">
            <span class="d-flex align-items-center gap-2">
              <i class="ti tabler-calendar fs-5 text-info"></i>
              <span>ตรวจแผนสอบเทียบประจำปี (Calendar)</span>
            </span>
            <i class="ti tabler-chevron-right text-muted"></i>
          </a>

          <a href="{{ route('calibration-create-registration') }}" class="btn btn-outline-success w-100 d-flex align-items-center justify-content-between py-2 text-start">
            <span class="d-flex align-items-center gap-2">
              <i class="ti tabler-plus fs-5 text-success"></i>
              <span>ยื่นขอขึ้นทะเบียนเครื่องมือวัดใหม่</span>
            </span>
            <i class="ti tabler-chevron-right text-muted"></i>
          </a>

        </div>
      </div>

    </div>

  </div>

</div>

@endsection
