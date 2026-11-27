@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')

@section('title', 'ทะเบียนเครื่องมือวัด (Master List) & ใบรับรอง')

@section('vendor-style')
<style>
  .header-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.1rem 1.4rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
  }
  .page-main-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #2f2b3d;
    letter-spacing: -0.2px;
  }
  .page-sub-title {
    font-size: 0.78rem;
    color: #82868b;
    margin-left: 2.35rem;
  }
  .btn-cert-nav {
    border: 1px solid #f59e0b;
    color: #f59e0b;
    background: #ffffff;
    font-weight: 600;
    font-size: 0.83rem;
    padding: 0.5rem 1.1rem;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    transition: all 0.15s ease;
  }
  .btn-cert-nav:hover {
    background: #fffbeb;
    color: #d97706;
    border-color: #d97706;
  }
  .btn-req-reg {
    background: #f59e0b;
    border: 1px solid #f59e0b;
    color: #ffffff;
    font-weight: 600;
    font-size: 0.83rem;
    padding: 0.5rem 1.1rem;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);
    transition: all 0.15s ease;
    cursor: pointer;
  }
  .btn-req-reg:hover {
    background: #d97706;
    border-color: #d97706;
    color: #ffffff;
  }
  .btn-attach-cert {
    background: #10b981;
    border: 1px solid #10b981;
    color: #ffffff;
    font-weight: 600;
    font-size: 0.83rem;
    padding: 0.5rem 1.1rem;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    transition: all 0.15s ease;
    cursor: pointer;
  }
  .btn-attach-cert:hover {
    background: #059669;
    border-color: #059669;
    color: #ffffff;
  }
</style>
@endsection

@section('content')
{{-- Breadcrumb Navigation --}}
@include('content.calibration.partials.breadcrumb', [
  'active' => 'ทะเบียนเครื่องมือวัด (Master List)'
])

{{-- Flash Alert Messages --}}
@if (session('success'))
  <div class="alert alert-success alert-dismissible d-flex align-items-center mb-3 shadow-xs" role="alert">
    <i class="ti tabler-circle-check fs-4 me-2"></i>
    <div class="flex-grow-1">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if (session('error'))
  <div class="alert alert-danger alert-dismissible d-flex align-items-center mb-3 shadow-xs" role="alert">
    <i class="ti tabler-alert-circle fs-4 me-2"></i>
    <div class="flex-grow-1">{{ session('error') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

{{-- Header Card --}}
<div class="header-card mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title">
        <span class="avatar avatar-sm bg-warning rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="ti tabler-certificate fs-5"></i>
        </span>
        ทะเบียนเครื่องมือวัด (Equipment Master List)
      </h4>
      <div class="page-sub-title">
        บัญชีรายชื่อเครื่องมือวัดที่ขึ้นทะเบียน ข้อมูลสเปก ผู้ถือครอง และสถานะการสอบเทียบ
      </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a href="{{ route('calibration-certificates') }}" class="btn-cert-nav">
        <i class="ti tabler-file-certificate fs-6"></i>
        <span>จัดการใบรับรอง (Certificates)</span>
      </a>
      <button type="button" class="btn-attach-cert" onclick="openAttachCertModal()">
        <i class="ti tabler-paperclip fs-6"></i>
        <span>แนบใบรับรองเครื่องมือวัด</span>
      </button>
      <button type="button" class="btn-req-reg" data-bs-toggle="modal" data-bs-target="#registerToolModal">
        <i class="ti tabler-plus fs-6"></i>
        <span>ขอขึ้นทะเบียนใหม่ (QF-QA-02)</span>
      </button>
    </div>
  </div>
</div>

{{-- Search & Filter --}}
<div class="card border-0 shadow-sm mb-4">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-12 col-md-4">
        <div class="input-group">
          <span class="input-group-text"><i class="ti tabler-search"></i></span>
          <input type="text" class="form-control" placeholder="ค้นหารหัส, ชื่อเครื่องมือ, Serial No...">
        </div>
      </div>
      <div class="col-6 col-md-3">
        <select class="form-select">
          <option value="">แผนกทั้งหมด</option>
          <option>QC Production</option>
          <option>QA Laboratory</option>
          <option>R&D Engineering</option>
          <option>Maintenance</option>
        </select>
      </div>
      <div class="col-6 col-md-3">
        <select class="form-select">
          <option value="">สถานะเครื่องมือทั้งหมด</option>
          <option>พร้อมใช้งาน (In-Cal)</option>
          <option>ใกล้ครบกำหนด (Due Soon)</option>
          <option>เกินกำหนด (Overdue)</option>
          <option>ส่งซ่อมบำรุง (Under Repair)</option>
        </select>
      </div>
      <div class="col-12 col-md-2">
        <button class="btn btn-secondary w-100"><i class="ti tabler-filter me-1"></i> กรองข้อมูล</button>
      </div>
    </div>
  </div>
</div>

{{-- Equipment Master List Table --}}
<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>รหัสเครื่องมือ (Control No.)</th>
          <th>ชื่อเครื่องมือ / ยี่ห้อ / รุ่น</th>
          <th>Serial No.</th>
          <th>แผนก / ผู้รับผิดชอบ</th>
          <th>รอบการสอบเทียบ</th>
          <th>วันครบกำหนดสอบเทียบ</th>
          <th>สถานะ</th>
          <th class="text-center" style="min-width: 170px;">จัดการ &amp; สติกเกอร์ QR</th>
        </tr>
      </thead>
      <tbody>
        {{-- Dynamic Equipment from History / Master storage --}}
        @if(!empty($historyItems))
          @foreach($historyItems as $item)
            @php
              $isArchived = ($item['status'] ?? '') === 'DECOMMISSIONED';
              $isRepair = ($item['status'] ?? '') === 'REPAIR';
              $jsonSticker = json_encode([
                'equipment_id' => $item['equipment_id'] ?? 'EQ-QC-001',
                'equipment_name' => $item['equipment_name'] ?? '-',
                'brand' => $item['brand'] ?? '-',
                'serial_number' => $item['serial_number'] ?? '-',
                'department' => $item['department'] ?? '-',
                'approved_at' => $item['approved_at'] ?? null,
                'cal_date' => date('d M Y', strtotime($item['created_at'] ?? now())),
                'due_date' => date('d M Y', strtotime('+1 year', strtotime($item['created_at'] ?? now()))),
                'approved_by' => $item['approved_by'] ?? 'QA Lab'
              ], JSON_HEX_APOS | JSON_HEX_QUOT);
            @endphp
            @if(!$isArchived)
              <tr>
                <td><span class="fw-bold text-primary">{{ $item['equipment_id'] }}</span></td>
                <td>
                  <div class="fw-bold">{{ $item['equipment_name'] }}</div>
                  <small class="text-muted">{{ $item['brand'] ?? '-' }}</small>
                </td>
                <td><code>{{ $item['serial_number'] ?? '-' }}</code></td>
                <td>
                  <div>{{ $item['department'] ?? '-' }}</div>
                  <small class="text-muted">{{ $item['approved_by'] ?? '-' }}</small>
                </td>
                <td>{{ $item['calibration_frequency'] ?? '1 ปี' }}</td>
                <td><span class="text-success fw-bold">{{ date('d M Y', strtotime('+1 year', strtotime($item['created_at'] ?? now()))) }}</span></td>
                <td>
                  @if($isRepair)
                    <span class="badge bg-label-warning"><i class="ti tabler-tool me-1"></i>ส่งซ่อม (REPAIR)</span>
                  @else
                    <span class="badge bg-label-success"><i class="ti tabler-check me-1"></i>พร้อมใช้งาน</span>
                  @endif
                </td>
                @php
                  $jsonAttach = json_encode([
                    'equipment_id' => $item['equipment_id'] ?? '',
                    'equipment_name' => $item['equipment_name'] ?? '',
                    'serial_number' => $item['serial_number'] ?? '',
                    'department' => $item['department'] ?? '',
                  ], JSON_HEX_APOS | JSON_HEX_QUOT);
                @endphp
                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <button type="button" class="btn btn-sm btn-icon btn-outline-warning" onclick="openAttachCertModal({{ $jsonAttach }})" title="แนบใบรับรองผลการสอบเทียบ (Attach Certificate)">
                      <i class="ti tabler-paperclip"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-icon btn-outline-success" onclick="openCalibrationStickerModal({{ $jsonSticker }})" title="พิมพ์สติกเกอร์ติดเครื่องมือวัด (Calibration Label)">
                      <i class="ti tabler-tag"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-icon btn-outline-info" onclick="openCalibrationStickerModal({{ $jsonSticker }})" title="ดาวน์โหลด QR Code ประจำเครื่อง">
                      <i class="ti tabler-qrcode"></i>
                    </button>
                    <a href="{{ route('calibration-history', ['equipment_id' => $item['equipment_id']]) }}" class="btn btn-sm btn-icon btn-outline-primary" title="ดูสมุดประวัติ QF-QA-04">
                      <i class="ti tabler-book-2"></i>
                    </a>
                    @php
                      $certFileUrl = $item['effective_certificate_url'] ?? ($item['attachment_path'] ? asset($item['attachment_path']) : null);
                    @endphp
                    @if($certFileUrl)
                      <a href="{{ $certFileUrl }}" target="_blank" class="btn btn-sm btn-icon btn-outline-danger" title="เปิดดูใบรับรอง / ไฟล์แนบจากคำขอขึ้นทะเบียน (Attachment QF-QA-02)">
                        <i class="ti tabler-file-type-pdf text-danger"></i>
                      </a>
                    @else
                      <a href="{{ route('calibration-certificates', ['search' => $item['equipment_id']]) }}" class="btn btn-sm btn-icon btn-outline-secondary" title="ดูใบรับรอง Certificate">
                        <i class="ti tabler-certificate"></i>
                      </a>
                    @endif
                  </div>
                </td>
              </tr>
            @endif
          @endforeach
        @endif

        {{-- Row 1: EQ-QC-001 --}}
        @php
          $stk1 = json_encode([
            'equipment_id' => 'EQ-QC-001',
            'equipment_name' => 'Vernier Caliper 0-150mm',
            'brand' => 'Mitutoyo 530-104',
            'serial_number' => 'SN-7849120',
            'department' => 'QC Production 1',
            'cal_date' => '15 พ.ย. 2025',
            'due_date' => '15 พ.ย. 2026',
            'approved_by' => 'สถาบันมาตรวิทยา (NIMT)'
          ], JSON_HEX_APOS | JSON_HEX_QUOT);
          $att1 = json_encode([
            'equipment_id' => 'EQ-QC-001',
            'equipment_name' => 'Vernier Caliper 0-150mm (Mitutoyo 530-104)',
            'serial_number' => 'SN-7849120',
            'department' => 'QC Production 1'
          ], JSON_HEX_APOS | JSON_HEX_QUOT);
        @endphp
        <tr>
          <td><span class="fw-bold text-primary">EQ-QC-001</span></td>
          <td>
            <div class="fw-bold">Vernier Caliper 0-150mm</div>
            <small class="text-muted">Mitutoyo 530-104</small>
          </td>
          <td><code>SN-7849120</code></td>
          <td>
            <div>QC Production 1</div>
            <small class="text-muted">วิชัย สุขสันต์</small>
          </td>
          <td>1 ปี (External Lab)</td>
          <td><span class="text-success fw-bold">15 พ.ย. 2026</span></td>
          <td><span class="badge bg-label-success">พร้อมใช้งาน</span></td>
          <td class="text-center">
            <div class="d-inline-flex gap-1">
              <button type="button" class="btn btn-sm btn-icon btn-outline-warning" onclick="openAttachCertModal({{ $att1 }})" title="แนบใบรับรองผลการสอบเทียบ (Attach Certificate)">
                <i class="ti tabler-paperclip"></i>
              </button>
              <button type="button" class="btn btn-sm btn-icon btn-outline-success" onclick="openCalibrationStickerModal({{ $stk1 }})" title="พิมพ์สติกเกอร์ติดเครื่องมือวัด (Calibration Label)">
                <i class="ti tabler-tag"></i>
              </button>
              <button type="button" class="btn btn-sm btn-icon btn-outline-info" onclick="openCalibrationStickerModal({{ $stk1 }})" title="ดาวน์โหลด QR Code ประจำเครื่อง">
                <i class="ti tabler-qrcode"></i>
              </button>
              <a href="{{ route('calibration-history', ['equipment_id' => 'EQ-QC-001']) }}" class="btn btn-sm btn-icon btn-outline-primary" title="ดูสมุดประวัติ QF-QA-04">
                <i class="ti tabler-book-2"></i>
              </a>
              <a href="{{ asset('uploads/calibration/sample_certificate_mitutoyo.svg') }}" target="_blank" class="btn btn-sm btn-icon btn-outline-danger" title="เปิดดูใบรับรอง / ไฟล์แนบจากคำขอขึ้นทะเบียน (Attachment QF-QA-02)">
                <i class="ti tabler-file-type-pdf text-danger"></i>
              </a>
            </div>
          </td>
        </tr>

        {{-- Row 2: EQ-QA-015 --}}
        @php
          $stk2 = json_encode([
            'equipment_id' => 'EQ-QA-015',
            'equipment_name' => 'Digital Torque Wrench 20-100 Nm',
            'brand' => 'Tohnichi CEM100N3X15D',
            'serial_number' => 'SN-TQ-99412',
            'department' => 'QA Laboratory',
            'cal_date' => '25 เม.ย. 2026',
            'due_date' => '25 ต.ค. 2026',
            'approved_by' => 'Tohnichi Calibration Center'
          ], JSON_HEX_APOS | JSON_HEX_QUOT);
          $att2 = json_encode([
            'equipment_id' => 'EQ-QA-015',
            'equipment_name' => 'Digital Torque Wrench 20-100 Nm (Tohnichi CEM100N3X15D)',
            'serial_number' => 'SN-TQ-99412',
            'department' => 'QA Laboratory'
          ], JSON_HEX_APOS | JSON_HEX_QUOT);
        @endphp
        <tr>
          <td><span class="fw-bold text-primary">EQ-QA-015</span></td>
          <td>
            <div class="fw-bold">Digital Torque Wrench 20-100 Nm</div>
            <small class="text-muted">Tohnichi CEM100N3X15D</small>
          </td>
          <td><code>SN-TQ-99412</code></td>
          <td>
            <div>QA Laboratory</div>
            <small class="text-muted">ธนาวัฒน์ เจริญสุข</small>
          </td>
          <td>6 เดือน (External Lab)</td>
          <td><span class="text-warning fw-bold">25 ต.ค. 2026</span></td>
          <td><span class="badge bg-label-warning">ใกล้ครบกำหนด (11 วัน)</span></td>
          <td class="text-center">
            <div class="d-inline-flex gap-1">
              <button type="button" class="btn btn-sm btn-icon btn-outline-warning" onclick="openAttachCertModal({{ $att2 }})" title="แนบใบรับรองผลการสอบเทียบ (Attach Certificate)">
                <i class="ti tabler-paperclip"></i>
              </button>
              <button type="button" class="btn btn-sm btn-icon btn-outline-success" onclick="openCalibrationStickerModal({{ $stk2 }})" title="พิมพ์สติกเกอร์ติดเครื่องมือวัด (Calibration Label)">
                <i class="ti tabler-tag"></i>
              </button>
              <button type="button" class="btn btn-sm btn-icon btn-outline-info" onclick="openCalibrationStickerModal({{ $stk2 }})" title="ดาวน์โหลด QR Code ประจำเครื่อง">
                <i class="ti tabler-qrcode"></i>
              </button>
              <a href="{{ route('calibration-history', ['equipment_id' => 'EQ-QA-015']) }}" class="btn btn-sm btn-icon btn-outline-primary" title="ดูสมุดประวัติ QF-QA-04">
                <i class="ti tabler-book-2"></i>
              </a>
              <a href="{{ asset('uploads/calibration/sample_certificate_mitutoyo.svg') }}" target="_blank" class="btn btn-sm btn-icon btn-outline-danger" title="เปิดดูใบรับรอง / ไฟล์แนบจากคำขอขึ้นทะเบียน (Attachment QF-QA-02)">
                <i class="ti tabler-file-type-pdf text-danger"></i>
              </a>
            </div>
          </td>
        </tr>

        {{-- Row 3: EQ-MT-008 --}}
        @php
          $stk3 = json_encode([
            'equipment_id' => 'EQ-MT-008',
            'equipment_name' => 'Insulation Tester 1000V',
            'brand' => 'Kyoritsu 3005A',
            'serial_number' => 'SN-KY-10294',
            'department' => 'Maintenance',
            'cal_date' => '01 ต.ค. 2025',
            'due_date' => '01 ต.ค. 2026',
            'approved_by' => 'Internal Cal (Maintenance)'
          ], JSON_HEX_APOS | JSON_HEX_QUOT);
          $att3 = json_encode([
            'equipment_id' => 'EQ-MT-008',
            'equipment_name' => 'Insulation Tester 1000V (Kyoritsu 3005A)',
            'serial_number' => 'SN-KY-10294',
            'department' => 'Maintenance'
          ], JSON_HEX_APOS | JSON_HEX_QUOT);
        @endphp
        <tr>
          <td><span class="fw-bold text-primary">EQ-MT-008</span></td>
          <td>
            <div class="fw-bold">Insulation Tester 1000V</div>
            <small class="text-muted">Kyoritsu 3005A</small>
          </td>
          <td><code>SN-KY-10294</code></td>
          <td>
            <div>Maintenance</div>
            <small class="text-muted">สมคิด นิ่มนวล</small>
          </td>
          <td>1 ปี (Internal Cal)</td>
          <td><span class="text-danger fw-bold">01 ต.ค. 2026</span></td>
          <td><span class="badge bg-label-danger">เกินกำหนด (Overdue)</span></td>
          <td class="text-center">
            <div class="d-inline-flex gap-1">
              <button type="button" class="btn btn-sm btn-icon btn-outline-warning" onclick="openAttachCertModal({{ $att3 }})" title="แนบใบรับรองผลการสอบเทียบ (Attach Certificate)">
                <i class="ti tabler-paperclip"></i>
              </button>
              <button type="button" class="btn btn-sm btn-icon btn-outline-success" onclick="openCalibrationStickerModal({{ $stk3 }})" title="พิมพ์สติกเกอร์ติดเครื่องมือวัด (Calibration Label)">
                <i class="ti tabler-tag"></i>
              </button>
              <button type="button" class="btn btn-sm btn-icon btn-outline-info" onclick="openCalibrationStickerModal({{ $stk3 }})" title="ดาวน์โหลด QR Code ประจำเครื่อง">
                <i class="ti tabler-qrcode"></i>
              </button>
              <a href="{{ route('calibration-history', ['equipment_id' => 'EQ-MT-008']) }}" class="btn btn-sm btn-icon btn-outline-primary" title="ดูสมุดประวัติ QF-QA-04">
                <i class="ti tabler-book-2"></i>
              </a>
              <a href="{{ asset('uploads/calibration/sample_certificate_mitutoyo.svg') }}" target="_blank" class="btn btn-sm btn-icon btn-outline-danger" title="เปิดดูใบรับรอง / ไฟล์แนบจากคำขอขึ้นทะเบียน (Attachment QF-QA-02)">
                <i class="ti tabler-file-type-pdf text-danger"></i>
              </a>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

@include('content.calibration.partials.modal-register-qf-qa-02')
@include('content.calibration.partials.modal-calibration-sticker')
@include('content.calibration.partials.modal-attach-certificate')
@endsection
