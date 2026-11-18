@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')

@section('title', 'สมุดประวัติเครื่องมือวัด (QF-QA-04 History Card)')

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
  .btn-print-form {
    border: 1px solid #dbdade;
    color: #5d596c;
    background: #ffffff;
    font-weight: 500;
    font-size: 0.83rem;
    padding: 0.5rem 1.1rem;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    transition: all 0.15s ease;
    cursor: pointer;
  }
  .btn-print-form:hover {
    background: #f8f7fa;
    color: #2f2b3d;
  }
  .spec-label {
    font-size: 0.76rem;
    color: #82868b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 0.2rem;
  }
  .spec-value {
    font-size: 0.92rem;
    font-weight: 600;
    color: #2f2b3d;
  }
  .history-table th {
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    background-color: #f8f9fa;
  }

  /* Printable ISO QF-QA-04 Document Styling */
  @media print {
    body * {
      visibility: hidden;
    }
    #printSectionQFQA04, #printSectionQFQA04 * {
      visibility: visible;
    }
    #printSectionQFQA04 {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      margin: 0;
      padding: 20px;
      background: white !important;
      color: black !important;
    }
    .no-print {
      display: none !important;
    }
    .print-only {
      display: block !important;
    }
    .card {
      border: 1px solid #333 !important;
      box-shadow: none !important;
    }
    .table-bordered th, .table-bordered td {
      border: 1px solid #333 !important;
    }
  }

  .print-only {
    display: none;
  }
</style>
@endsection

@section('content')

<div id="printSectionQFQA04">

  {{-- Print-Only Formal ISO Header --}}
  <div class="print-only mb-4 border-bottom pb-3">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h4 class="fw-bold mb-0 text-dark">บริษัท อุตสาหกรรมชิ้นส่วนยานยนต์ จำกัด</h4>
        <div class="text-muted small">ระบบบริหารคุณภาพมาตรฐาน ISO 9001:2026 ข้อ 7.1.5 ทรัพยากรในการเฝ้าติดตามและการวัด</div>
      </div>
      <div class="text-end">
        <div class="badge border border-dark text-dark fw-bold px-3 py-1 fs-6">QF-QA-04 (Rev. 02)</div>
        <div class="small text-muted mt-1">สมุดประวัติเครื่องมือวัด (Equipment History Card)</div>
      </div>
    </div>
  </div>

  {{-- Breadcrumb Navigation (Screen View) --}}
  @include('content.calibration.partials.breadcrumb', [
    'active' => 'สมุดประวัติเครื่องมือวัด (QF-QA-04 History Card)',
    'class' => 'no-print'
  ])

  {{-- Header Card (Screen View) --}}
  <div class="header-card mb-4 no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title">
          <span class="avatar avatar-sm bg-warning rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
            <i class="ti tabler-book-2 fs-5"></i>
          </span>
          สมุดประวัติเครื่องมือวัด (QF-QA-04 Equipment History Card)
        </h4>
        <div class="page-sub-title">
          บันทึกประวัติการสอบเทียบ การบำรุงรักษาซ่อมแซม และการตรวจสอบความถูกต้องย้อนหลังตามข้อกำหนด ISO 9001:2026 ข้อ 7.1.5
        </div>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        @php
          $currentStickerData = json_encode([
            'equipment_id' => $selectedEquipment['equipment_id'] ?? 'EQ-QC-001',
            'equipment_name' => $selectedEquipment['equipment_name'] ?? '-',
            'brand' => $selectedEquipment['brand'] ?? '-',
            'serial_number' => $selectedEquipment['serial_number'] ?? '-',
            'department' => $selectedEquipment['department'] ?? '-',
            'cal_date' => $selectedEquipment['cal_date'] ?? date('d M Y'),
            'due_date' => $selectedEquipment['due_date'] ?? date('d M Y', strtotime('+1 year')),
            'approved_by' => $selectedEquipment['approved_by'] ?? 'QA Lab'
          ], JSON_HEX_APOS | JSON_HEX_QUOT);
        @endphp
        <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1" onclick="openCalibrationStickerModal({{ $currentStickerData }})">
          <i class="ti tabler-tag fs-6"></i>
          <span>สติกเกอร์ &amp; QR Code</span>
        </button>
        <button class="btn btn-print-form" onclick="window.print()">
          <i class="ti tabler-printer fs-6"></i>
          <span>พิมพ์ประวัติฟอร์ม QF-QA-04</span>
        </button>
      </div>
    </div>
  </div>

  {{-- Equipment Profile Selector & Spec Card --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
      <div class="row align-items-center g-3">
        <div class="col-12 col-md-5">
          <label class="form-label fw-bold text-dark mb-1">
            <i class="ti tabler-adjustments-horizontal me-1 text-primary"></i>เลือกรหัสเครื่องมือวัดที่ต้องการดูประวัติ:
          </label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="ti tabler-scan"></i></span>
            <select id="historyEquipmentSelector" class="form-select select2 fw-semibold" onchange="switchEquipment(this.value)">
              @foreach($equipmentList as $item)
                <option value="{{ $item['equipment_id'] }}" {{ ($selectedEquipment['equipment_id'] ?? '') === $item['equipment_id'] ? 'selected' : '' }}>
                  {{ $item['equipment_id'] }} : {{ $item['equipment_name'] }} ({{ $item['brand'] ?? '-' }})
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-12 col-md-7 text-md-end no-print">
          <div class="d-flex flex-wrap justify-content-md-end align-items-center gap-2">
            <a href="{{ route('calibration-equipment') }}" class="btn btn-sm btn-outline-secondary">
              <i class="ti tabler-list-check me-1"></i>ดูทะเบียนเครื่องมือทั้งหมด
            </a>
            <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddHistoryRecord">
              <i class="ti tabler-plus me-1"></i>บันทึกประวัติใหม่
            </button>
          </div>
        </div>
      </div>
    </div>

    {{-- Detailed Equipment Specifications --}}
    <div class="card-body p-4 bg-white">
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="spec-label">รหัสเครื่องมือ (Control No.)</div>
          <div class="spec-value text-primary fs-5">{{ $selectedEquipment['equipment_id'] ?? '-' }}</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">ชื่อเครื่องมือวัด</div>
          <div class="spec-value">{{ $selectedEquipment['equipment_name'] ?? '-' }}</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">ยี่ห้อ / รุ่น (Brand / Model)</div>
          <div class="spec-value">{{ $selectedEquipment['brand'] ?? '-' }}</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">หมายเลขเครื่อง (Serial No.)</div>
          <div class="spec-value"><code>{{ $selectedEquipment['serial_number'] ?? '-' }}</code></div>
        </div>

        <div class="col-6 col-md-3">
          <div class="spec-label">แผนก / ผู้รับผิดชอบ</div>
          <div class="spec-value">{{ $selectedEquipment['department'] ?? '-' }} <span class="text-muted small">({{ $selectedEquipment['custodian'] ?? 'เจ้าหน้าที่' }})</span></div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">ย่านการวัด (Range / Res.)</div>
          <div class="spec-value">{{ $selectedEquipment['measurement_range'] ?? '-' }}</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">เกณฑ์ความคลาดเคลื่อนที่ยอมรับได้ (Tolerance)</div>
          <div class="spec-value text-danger">{{ $selectedEquipment['acceptable_error'] ?? '-' }}</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">รอบการสอบเทียบ (Frequency)</div>
          <div class="spec-value">{{ $selectedEquipment['calibration_frequency'] ?? '1 ปี' }} ({{ $selectedEquipment['calibration_location'] ?? 'External' }})</div>
        </div>

        <div class="col-6 col-md-3">
          <div class="spec-label">สถาบัน / ผู้ดำเนินการสอบเทียบ</div>
          <div class="spec-value">{{ $selectedEquipment['external_institute'] ?? 'สถาบันมาตรวิทยา' }}</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">วันสอบเทียบล่าสุด</div>
          <div class="spec-value text-muted">{{ $selectedEquipment['cal_date'] ?? '-' }}</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">วันครบกำหนดสอบเทียบ (Due Date)</div>
          <div class="spec-value text-success fw-bold">{{ $selectedEquipment['due_date'] ?? '-' }}</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="spec-label">สถานะการใช้งานปัจจุบัน</div>
          <div>
            @php
              $status = $selectedEquipment['status'] ?? 'ACTIVE';
            @endphp
            @if($status === 'ACTIVE')
              <span class="badge bg-label-success px-3 py-1.5"><i class="ti tabler-check me-1"></i>พร้อมใช้งาน (In-Cal)</span>
            @elseif($status === 'DUE_SOON')
              <span class="badge bg-label-warning px-3 py-1.5"><i class="ti tabler-clock me-1"></i>ใกล้ครบกำหนด (Due Soon)</span>
            @elseif($status === 'OVERDUE')
              <span class="badge bg-label-danger px-3 py-1.5"><i class="ti tabler-alert-circle me-1"></i>เกินกำหนดสอบเทียบ</span>
            @elseif($status === 'REPAIR')
              <span class="badge bg-label-warning px-3 py-1.5"><i class="ti tabler-tool me-1"></i>ส่งซ่อมบำรุง (Under Repair)</span>
            @elseif($status === 'DECOMMISSIONED')
              <span class="badge bg-label-secondary px-3 py-1.5"><i class="ti tabler-archive me-1"></i>ปลดระวาง/ยกเลิกใช้งาน</span>
            @else
              <span class="badge bg-label-primary px-3 py-1.5">{{ $selectedEquipment['status_label'] ?? $status }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- QF-QA-04 History Record Table --}}
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-light py-3 border-bottom d-flex justify-content-between align-items-center">
      <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
        <i class="ti tabler-history text-primary"></i>
        <span>บันทึกประวัติการสอบเทียบและการบำรุงรักษา (QF-QA-04)</span>
        <span class="badge bg-primary rounded-pill small">{{ count($selectedEquipment['history_records'] ?? []) }} รายการ</span>
      </h6>
      <button class="btn btn-sm btn-primary no-print" data-bs-toggle="modal" data-bs-target="#modalAddHistoryRecord">
        <i class="ti tabler-plus me-1"></i> บันทึกประวัติใหม่
      </button>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle mb-0 history-table">
        <thead class="table-light">
          <tr class="text-center align-middle">
            <th style="width: 130px;">วันที่ดำเนินการ</th>
            <th style="min-width: 170px;">รายการ / กิจกรรม</th>
            <th style="width: 110px;">ผลการตรวจ</th>
            <th style="min-width: 140px;">ค่าคลาดเคลื่อน (Error)</th>
            <th style="min-width: 170px;">ผู้ดำเนินการ / สถาบัน</th>
            <th style="width: 150px;">เลขที่ Certificate / ใบเสร็จ</th>
            <th style="min-width: 140px;">ผู้ตรวจรับรอง</th>
            <th style="min-width: 180px;">หมายเหตุ / ข้อสังเกต</th>
          </tr>
        </thead>
        <tbody id="historyTableBody">
          @if(!empty($selectedEquipment['history_records']) && count($selectedEquipment['history_records']) > 0)
            @foreach($selectedEquipment['history_records'] as $record)
              <tr>
                <td class="text-center fw-semibold">{{ $record['date'] ?? '-' }}</td>
                <td>
                  <span class="badge {{ $record['badge_class'] ?? 'bg-label-info' }}">
                    {{ $record['type_label'] ?? ($record['activity'] ?? 'สอบเทียบ') }}
                  </span>
                </td>
                <td class="text-center">
                  @php
                    $res = strtolower($record['result'] ?? '');
                  @endphp
                  @if($res === 'passed' || $res === 'ผ่านเกณฑ์' || $res === 'pass')
                    <span class="badge bg-success">Passed</span>
                  @elseif($res === 'repaired' || $res === 'ซ่อมแซมแล้ว')
                    <span class="badge bg-warning">Repaired</span>
                  @else
                    <span class="badge bg-danger">{{ $record['result'] ?? 'Failed' }}</span>
                  @endif
                </td>
                <td>
                  <span class="fw-bold">{{ $record['error_value'] ?? '0.00' }}</span>
                  @if(!empty($record['acceptable_range']) && $record['acceptable_range'] !== '-')
                    <div class="text-muted small">เกณฑ์: {{ $record['acceptable_range'] }}</div>
                  @endif
                </td>
                <td>{{ $record['institute'] ?? '-' }}</td>
                <td class="text-center">
                  @if(!empty($record['cert_no']) && $record['cert_no'] !== '-')
                    <code>{{ $record['cert_no'] }}</code>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>{{ $record['inspector'] ?? 'เจ้าหน้าที่ QA' }}</td>
                <td class="small text-muted">{{ $record['remarks'] ?? '-' }}</td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="8" class="text-center py-5 text-muted">
                <i class="ti tabler-notes-off fs-1 text-secondary mb-2 d-block"></i>
                <div class="fw-semibold">ยังไม่มีบันทึกประวัติการสอบเทียบเพิ่มเติมสำหรับเครื่องมือนี้</div>
                <small>สามารถคลิกปุ่ม "บันทึกประวัติใหม่" ด้านบนเพื่อเริ่มบันทึกประวัติการสอบเทียบหรือการซ่อมแซม</small>
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>

    {{-- Formal ISO QF-QA-04 Signature Block (Print Only) --}}
    <div class="print-only p-4 mt-5 border-top">
      <div class="row text-center">
        <div class="col-4">
          <div style="height: 50px;"></div>
          <div class="border-top border-dark pt-1 mx-3">
            <div class="fw-bold">({{ $selectedEquipment['custodian'] ?? 'ผู้ถือครองเครื่องมือ' }})</div>
            <div class="small text-muted">ผู้ถือครอง / ผู้รับผิดชอบเครื่องมือ</div>
            <div class="small text-muted">วันที่: _____/_____/_________</div>
          </div>
        </div>
        <div class="col-4">
          <div style="height: 50px;"></div>
          <div class="border-top border-dark pt-1 mx-3">
            <div class="fw-bold">({{ $selectedEquipment['approved_by'] ?? 'สุวิทย์ ใจดี' }})</div>
            <div class="small text-muted">เจ้าหน้าที่ควบคุมเครื่องมือวัด (QA Lead)</div>
            <div class="small text-muted">วันที่: _____/_____/_________</div>
          </div>
        </div>
        <div class="col-4">
          <div style="height: 50px;"></div>
          <div class="border-top border-dark pt-1 mx-3">
            <div class="fw-bold">(อนันต์ วงศ์สวัสดิ์)</div>
            <div class="small text-muted">ผู้จัดการฝ่ายประกันคุณภาพ (QA Manager)</div>
            <div class="small text-muted">วันที่: _____/_____/_________</div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

{{-- Modal: บันทึกประวัติใหม่ (QF-QA-04 Add History Record) --}}
<div class="modal fade" id="modalAddHistoryRecord" tabindex="-1" aria-labelledby="modalAddHistoryRecordLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 620px;">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
      
      {{-- Modal Header --}}
      <div class="modal-header bg-white border-bottom pb-3 px-4 pt-3.5 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
          <div class="avatar avatar-sm bg-primary rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
            <i class="ti tabler-plus fs-5"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-dark mb-0" id="modalAddHistoryRecordLabel">บันทึกประวัติเครื่องมือวัด (QF-QA-04)</h5>
            <small class="text-muted">รหัสเครื่องมือ: <span class="fw-bold text-primary">{{ $selectedEquipment['equipment_id'] ?? '-' }}</span></small>
          </div>
        </div>
      </div>

      {{-- Modal Form --}}
      <form action="{{ route('calibration-store-history-record') }}" method="POST">
        @csrf
        <input type="hidden" name="equipment_id" value="{{ $selectedEquipment['equipment_id'] ?? 'EQ-QC-001' }}">
        
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">วันที่ดำเนินการ <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="action_date" value="{{ date('d M Y') }}" required placeholder="เช่น 15 พ.ย. 2026">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">ประเภทกิจกรรม <span class="text-danger">*</span></label>
              <select class="form-select" name="activity_type" required>
                <option value="สอบเทียบประจำปี (External)">สอบเทียบประจำปี (External Lab)</option>
                <option value="สอบเทียบประจำปีภายใน (In-house)">สอบเทียบประจำปีภายใน (In-house Lab)</option>
                <option value="ตรวจสอบความถูกต้องรายเดือน (Verification)">ตรวจสอบความถูกต้องรายเดือน (Verification)</option>
                <option value="ซ่อมบำรุงรักษา / ปรับเทียบ (QF-QA-05)">ซ่อมบำรุงรักษา / ปรับเทียบ (QF-QA-05)</option>
                <option value="ขึ้นทะเบียนใหม่และตรวจรับ (QF-QA-02)">ขึ้นทะเบียนใหม่และตรวจรับ (QF-QA-02)</option>
              </select>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">ผลการตรวจรับ / สอบเทียบ <span class="text-danger">*</span></label>
              <select class="form-select" name="result" required>
                <option value="Passed" selected>Passed (ผ่านเกณฑ์มาตรฐาน)</option>
                <option value="Repaired">Repaired (ซ่อมแซมและปรับตั้งแล้ว)</option>
                <option value="Failed">Failed (ไม่ผ่านเกณฑ์มาตรฐาน)</option>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">ค่าความคลาดเคลื่อนที่วัดได้ (Error)</label>
              <input type="text" class="form-control" name="error_value" placeholder="เช่น +0.01 mm, ±0.2% FS" value="0.00">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">สถาบัน / ผู้ดำเนินการ</label>
              <input type="text" class="form-control" name="institute" value="{{ $selectedEquipment['external_institute'] ?? 'สถาบันมาตรวิทยาแห่งชาติ (NIMT)' }}" placeholder="เช่น สถาบันมาตรวิทยา, มิตูโตโย, ช่าง QA">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">เลขที่ใบรับรอง (Certificate No.)</label>
              <input type="text" class="form-control" name="cert_no" placeholder="เช่น CER-2026-XXXX">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">ผู้ตรวจรับรอง (QA Inspector) <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="inspector" value="{{ auth()->check() ? auth()->user()->name : '' }}" placeholder="ระบุชื่อผู้ตรวจรับรอง (QA Lead)" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">รอบครบกำหนดถัดไป</label>
              <input type="text" class="form-control" readonly value="{{ date('d M Y', strtotime('+1 year')) }}">
            </div>

            <div class="col-12">
              <label class="form-label fw-bold">หมายเหตุ / ผลการประเมินความสอดคล้อง</label>
              <textarea class="form-control" name="remarks" rows="2" placeholder="ผลการสอบเทียบอยู่ในเกณฑ์มาตรฐาน ISO 9001:2026 ข้อ 7.1.5 สามารถใช้งานต่อได้"></textarea>
            </div>
          </div>
        </div>

        <div class="modal-footer bg-light px-4 py-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-primary">
            <i class="ti tabler-device-floppy me-1"></i>บันทึกลงสมุดประวัติ
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@include('content.calibration.partials.modal-calibration-sticker')

@endsection

@section('page-script')
<script>
  function switchEquipment(eqId) {
    if (!eqId) return;
    const currentUrl = new URL(window.location.href);
    currentUrl.searchParams.set('equipment_id', eqId);
    window.location.href = currentUrl.toString();
  }

  document.addEventListener('DOMContentLoaded', function () {
    // Check if select2 is initialized
    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
      $('#historyEquipmentSelector').select2({
        width: '100%'
      }).on('change', function () {
        switchEquipment(this.value);
      });
    }
  });
</script>
@endsection
