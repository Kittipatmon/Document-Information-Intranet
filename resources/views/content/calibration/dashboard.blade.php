@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')

@section('title', 'ภาพรวมระบบเครื่องมือวัด (Dashboard) - KUMWELL Calibration System')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/apex-charts/apex-charts.scss'])
<style>
  /* Custom Status Cards Styling according to wireframe */
  .status-card-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 1rem;
  }
  @media (max-width: 1200px) {
    .status-card-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }
  @media (max-width: 768px) {
    .status-card-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  @media (max-width: 480px) {
    .status-card-grid {
      grid-template-columns: 1fr;
    }
  }

  .stat-card {
    border-radius: 12px;
    padding: 1.1rem 1rem;
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 105px;
  }
  .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.14);
  }
  .stat-card-title {
    font-size: 0.88rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
    text-align: center;
    letter-spacing: 0.2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .stat-card-value-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
  }
  .stat-card-value {
    font-size: 2.2rem;
    font-weight: 700;
    line-height: 1;
  }
  .stat-card-icon {
    font-size: 2rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  /* Specific Card Theme Colors matching the design */
  .card-total {
    background: #172b4d;
  }
  .card-normal {
    background: #198754;
  }
  .card-expiring {
    background: #f59e0b;
  }
  .card-expired {
    background: #b91c1c;
  }
  .card-repair {
    background: #c2410c;
  }

  /* Action Buttons Bar */
  .action-bar-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 0.85rem 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    border: 1px solid #e2e8f0;
  }
  .action-btn-register {
    border: 2px solid #172b4d !important;
    color: #172b4d !important;
    background: #ffffff;
    font-weight: 600;
    font-size: 1.05rem;
    border-radius: 10px;
    padding: 0.55rem 1.75rem;
    transition: all 0.2s ease;
  }
  .action-btn-register:hover {
    background: #172b4d !important;
    color: #ffffff !important;
  }
  .action-btn-repair {
    border: 2px solid #c2410c !important;
    color: #9a3412 !important;
    background: #ffffff;
    font-weight: 600;
    font-size: 1.05rem;
    border-radius: 10px;
    padding: 0.55rem 1.75rem;
    transition: all 0.2s ease;
  }
  .action-btn-repair:hover {
    background: #c2410c !important;
    color: #ffffff !important;
  }

  /* Due Soon Card Alert Box */
  .due-alert-box {
    background: #fffbeb;
    border: 1px solid #fef3c7;
    border-radius: 10px;
    padding: 1rem;
    color: #92400e;
    font-size: 0.92rem;
  }
  .btn-calendar-view {
    background: #172b4d;
    color: #ffffff;
    border-radius: 8px;
    font-weight: 600;
    padding: 0.6rem 1.5rem;
    border: none;
    transition: all 0.2s;
  }
  .btn-calendar-view:hover {
    background: #0f172a;
    color: #ffffff;
  }

  /* Department Mini Cards */
  .dept-badge-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.6rem 0.8rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: transform 0.15s ease, border-color 0.15s ease;
  }
  .dept-badge-card:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
  }
  .dept-name {
    font-weight: 600;
    font-size: 0.9rem;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 0.4rem;
  }
  .dept-pill {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
    color: #ffffff;
  }

  /* Fallback for tabler-wrench if referenced */
  .tabler-wrench {
    --svg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='24' height='24'%3E%3Cpath fill='none' stroke='black' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M7 10h3V7L6.5 3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1-3 3l-6-6a6 6 0 0 1-8-8z'/%3E%3C/svg%3E");
  }
</style>
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('content')
<div class="container-fluid px-0">

  {{-- Breadcrumb Navigation --}}
  @include('content.calibration.partials.breadcrumb', [
    'active' => 'ภาพรวมระบบเครื่องมือวัด (Dashboard)',
    'hideParent' => true
  ])

  {{-- 1. Status Cards (5 แถบสีตามแบบ) --}}
  <div class="status-card-grid mb-4">
    {{-- Card 1: อุปกรณ์ทั้งหมดในระบบ --}}
    <div class="stat-card card-total">
      <div class="stat-card-title">อุปกรณ์ทั้งหมดในระบบ</div>
      <div class="stat-card-value-wrap">
        <span class="stat-card-icon"><i class="ti tabler-clock"></i></span>
        <span class="stat-card-value" id="stat-total">185</span>
      </div>
    </div>

    {{-- Card 2: ปกติ (พร้อมใช้งาน) --}}
    <div class="stat-card card-normal">
      <div class="stat-card-title">ปกติ(พร้อมใช้งาน)</div>
      <div class="stat-card-value-wrap">
        <span class="stat-card-icon"><i class="ti tabler-circle-check"></i></span>
        <span class="stat-card-value" id="stat-normal">175</span>
      </div>
    </div>

    {{-- Card 3: ใกล้หมดอายุ (< 30 วัน) --}}
    <div class="stat-card card-expiring">
      <div class="stat-card-title">ใกล้หมดอายุ(<30วัน)</div>
      <div class="stat-card-value-wrap">
        <span class="stat-card-icon"><i class="ti tabler-alert-triangle"></i></span>
        <span class="stat-card-value" id="stat-expiring">6</span>
      </div>
    </div>

    {{-- Card 4: หมดอายุแล้ว --}}
    <div class="stat-card card-expired">
      <div class="stat-card-title">หมดอายุแล้ว</div>
      <div class="stat-card-value-wrap">
        <span class="stat-card-icon"><i class="ti tabler-circle-x"></i></span>
        <span class="stat-card-value" id="stat-expired">4</span>
      </div>
    </div>

    {{-- Card 5: ส่งซ่อม (REPAIR) --}}
    <div class="stat-card card-repair">
      <div class="stat-card-title">ส่งซ่อม (REPAIR)</div>
      <div class="stat-card-value-wrap">
        <span class="stat-card-icon"><i class="ti tabler-tools"></i></span>
        <span class="stat-card-value" id="stat-repair">1</span>
      </div>
    </div>
  </div>

  {{-- 2. แถบปุ่มดำเนินการ (Action Bar) --}}
  <div class="action-bar-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
      <div class="d-flex align-items-center">
        <h5 class="mb-0 fw-bold text-dark me-4">ปุ่มดำเนินการ</h5>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-3">
        {{-- ปุ่มขอขึ้นทะเบียนใหม่ (อ้างอิงฟอร์ม QF-QA-02) --}}
        <button type="button" class="btn action-btn-register d-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#registerToolModal">
          <i class="ti tabler-plus fs-4 me-2"></i> ขอขึ้นทะเบียนใหม่ (อ้างอิงฟอร์ม QF-QA-02)
        </button>

        {{-- ปุ่มแจ้งส่งซ่อม / ผิดปกติ --}}
        <button type="button" class="btn action-btn-repair d-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#modalFrontRepairRequest">
          <i class="ti tabler-tool fs-4 me-2"></i> แจ้งส่งซ่อม / ผิดปกติ
        </button>
      </div>
    </div>
  </div>

  {{-- 3. ส่วนแสดงผลหลัก 2 คอลัมน์ (ซ้าย และ ขวา) --}}
  <div class="row g-4">

    {{-- ฝั่งซ้าย (Left Column) --}}
    <div class="col-12 col-lg-5">

      {{-- การ์ดที่ 1: สถานะใกล้ถึงกำหนดส่งสอบเทียบภายในเดือนนี้ --}}
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
          <h5 class="fw-bold text-dark mb-3">
            ใกล้ถึงกำหนดส่งสอบเทียบภายในเดือนนี้ : <span class="text-primary fw-bolder">2</span> รายการ
          </h5>

          <div class="due-alert-box mb-3 d-flex align-items-start gap-2">
            <i class="ti tabler-bell-ringing fs-4 text-warning flex-shrink-0 mt-1"></i>
            <div class="flex-grow-1">
              <strong>สถานะเครื่องมือ :</strong> มีเครื่องมือวัดใกล้ถึงกำหนดส่งสอบเทียบภายในเดือนนี้ <strong>2 รายการ</strong>
            </div>
          </div>

          <div class="text-center mt-2">
            <a href="{{ route('calibration-calendar') }}" class="btn btn-calendar-view w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
              <span>ดูปฏิทินสอบเทียบ</span>
              <i class="ti tabler-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      {{-- การ์ดที่ 2: สัดส่วนสถานะเครื่องมือวัดทั้งหมด (Donut Chart) --}}
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h5 class="fw-bold text-dark mb-0">
              สัดส่วนสถานะเครื่องมือวัดทั้งหมด <small class="text-muted fs-6 fw-normal">(Donut Chart)</small>
            </h5>
            <span class="badge bg-label-info">ยอดรวม 185 รายการ</span>
          </div>

          {{-- Donut Chart Container --}}
          <div id="equipmentStatusDonutChart" style="min-height: 250px;"></div>

          {{-- Custom Legend Matching Design --}}
          <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mt-3 pt-2 border-top">
            <span class="d-flex align-items-center gap-1 small text-muted">
              <span class="badge bg-success p-1 rounded-circle" style="width: 10px; height: 10px;"></span>
              <strong>Active (ปกติ)</strong>: 175
            </span>
            <span class="d-flex align-items-center gap-1 small text-muted">
              <span class="badge bg-warning p-1 rounded-circle" style="width: 10px; height: 10px;"></span>
              <strong>Repair (ส่งซ่อม)</strong>: 1
            </span>
            <span class="d-flex align-items-center gap-1 small text-muted">
              <span class="badge bg-danger p-1 rounded-circle" style="width: 10px; height: 10px;"></span>
              <strong>Retired (ยกเลิก)</strong>: 9
            </span>
          </div>
        </div>
      </div>

    </div>

    {{-- ฝั่งขวา (Right Column) --}}
    <div class="col-12 col-lg-7">

      {{-- การ์ดที่ 1: กราฟแท่งแนวนอน จำนวนเครื่องมือแยกตามแต่ละแผนก --}}
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold text-dark mb-0">
              จำนวนเครื่องมือแยกตามแต่ละแผนก
            </h5>
            <span class="text-muted small">หน่วย: รายการ</span>
          </div>

          {{-- Horizontal Bar Chart --}}
          <div id="departmentBarChart" style="min-height: 230px;"></div>
        </div>
      </div>

      {{-- การ์ดที่ 2: การ์ดสรุปจำนวนเครื่องมือวัดแยกตามแผนก (Department Summary Cards) --}}
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
          <h5 class="fw-bold text-dark mb-3">
            จำนวนเครื่องมือวัดแยกตามแผนก <small class="text-muted fs-6 fw-normal">(Department Summary Cards)</small>
          </h5>

          <div class="row g-2">
            {{-- LPS --}}
            <div class="col-6 col-sm-4 col-md-3">
              <div class="dept-badge-card">
                <div class="dept-name">
                  <i class="ti tabler-building text-info"></i> LPS
                </div>
                <span class="dept-pill bg-info">42</span>
              </div>
            </div>

            {{-- QA --}}
            <div class="col-6 col-sm-4 col-md-3">
              <div class="dept-badge-card">
                <div class="dept-name">
                  <i class="ti tabler-clipboard-check text-success"></i> QA
                </div>
                <span class="dept-pill bg-success">28</span>
              </div>
            </div>

            {{-- GR --}}
            <div class="col-6 col-sm-4 col-md-3">
              <div class="dept-badge-card">
                <div class="dept-name">
                  <i class="ti tabler-tool text-warning"></i> GR
                </div>
                <span class="dept-pill bg-warning">1</span>
              </div>
            </div>

            {{-- MP --}}
            <div class="col-6 col-sm-4 col-md-3">
              <div class="dept-badge-card">
                <div class="dept-name">
                  <i class="ti tabler-cpu text-primary"></i> MP
                </div>
                <span class="dept-pill bg-primary">1</span>
              </div>
            </div>

            {{-- LG --}}
            <div class="col-6 col-sm-4 col-md-3">
              <div class="dept-badge-card">
                <div class="dept-name">
                  <i class="ti tabler-truck-delivery text-secondary"></i> LG
                </div>
                <span class="dept-pill bg-secondary">0</span>
              </div>
            </div>

            {{-- QMES --}}
            <div class="col-6 col-sm-4 col-md-3">
              <div class="dept-badge-card">
                <div class="dept-name">
                  <i class="ti tabler-shield-check text-danger"></i> QMES
                </div>
                <span class="dept-pill bg-danger">0</span>
              </div>
            </div>

            {{-- GM --}}
            <div class="col-6 col-sm-4 col-md-3">
              <div class="dept-badge-card">
                <div class="dept-name">
                  <i class="ti tabler-user-cog text-dark"></i> GM
                </div>
                <span class="dept-pill bg-dark">1</span>
              </div>
            </div>

            {{-- EP --}}
            <div class="col-6 col-sm-4 col-md-3">
              <div class="dept-badge-card">
                <div class="dept-name">
                  <i class="ti tabler-bolt text-warning"></i> EP
                </div>
                <span class="dept-pill bg-warning">1</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  {{-- รายการเครื่องมือวัดที่ใกล้ถึงกำหนดสอบเทียบ (Upcoming Calibration List) --}}
  <div class="row g-4 mt-1">
    <div class="col-12">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h5 class="card-title mb-0 fw-bold text-dark">
              <i class="ti tabler-calendar-time text-warning me-2"></i>
              รายการเครื่องมือวัดใกล้ถึงกำหนดส่งสอบเทียบภายใน 30 วัน
            </h5>
            <small class="text-muted">ตรวจสอบความพร้อมและวางแผนส่งแล็บสอบเทียบภายใน/ภายนอก</small>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('calibration-calendar') }}" class="btn btn-sm btn-outline-primary">
              <i class="ti tabler-calendar me-1"></i> ปฏิทินแผนสอบเทียบ
            </a>
            <a href="{{ route('calibration-equipment') }}" class="btn btn-sm btn-outline-secondary">
              <i class="ti tabler-search me-1"></i> ดูทั้งหมด
            </a>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>รหัสควบคุม (Control No.)</th>
                <th>ชื่อเครื่องมือวัด</th>
                <th>แผนก / ผู้ถือครอง</th>
                <th>รอบสอบเทียบ</th>
                <th>วันครบกำหนดสอบเทียบ</th>
                <th>คงเหลือ (วัน)</th>
                <th>สถานะ</th>
                <th class="text-center">จัดการ</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong class="text-primary">KW-CAL-042</strong></td>
                <td>
                  <span class="fw-semibold">Digital Vernier Caliper 0-150mm</span>
                  <div class="text-muted small">Mitutoyo 500-196-30</div>
                </td>
                <td><span class="badge bg-label-info">LPS (สายผลิต 1)</span></td>
                <td>12 เดือน</td>
                <td><span class="text-dark fw-bold">{{ date('d/m/Y', strtotime('+8 days')) }}</span></td>
                <td><span class="badge bg-warning text-dark"><i class="ti tabler-clock me-1"></i>อีก 8 วัน</span></td>
                <td><span class="badge bg-label-warning">ใกล้หมดอายุ</span></td>
                <td class="text-center">
                  <a href="{{ route('calibration-history') }}" class="btn btn-sm btn-icon btn-outline-primary" title="ดูสมุดประวัติ QF-QA-04">
                    <i class="ti tabler-file-text"></i>
                  </a>
                  <button type="button" class="btn btn-sm btn-icon btn-outline-warning" title="แจ้งส่งซ่อม / ผิดปกติ" data-bs-toggle="modal" data-bs-target="#modalFrontRepairRequest">
                    <i class="ti tabler-tool"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td><strong class="text-primary">KW-CAL-089</strong></td>
                <td>
                  <span class="fw-semibold">Digital Multimeter True RMS</span>
                  <div class="text-muted small">Fluke 179</div>
                </td>
                <td><span class="badge bg-label-success">QA (ห้องปฏิบัติการ)</span></td>
                <td>12 เดือน</td>
                <td><span class="text-dark fw-bold">{{ date('d/m/Y', strtotime('+16 days')) }}</span></td>
                <td><span class="badge bg-warning text-dark"><i class="ti tabler-clock me-1"></i>อีก 16 วัน</span></td>
                <td><span class="badge bg-label-warning">ใกล้หมดอายุ</span></td>
                <td class="text-center">
                  <a href="{{ route('calibration-history') }}" class="btn btn-sm btn-icon btn-outline-primary" title="ดูสมุดประวัติ QF-QA-04">
                    <i class="ti tabler-file-text"></i>
                  </a>
                  <button type="button" class="btn btn-sm btn-icon btn-outline-warning" title="แจ้งส่งซ่อม / ผิดปกติ" data-bs-toggle="modal" data-bs-target="#modalFrontRepairRequest">
                    <i class="ti tabler-tool"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>

{{-- ======================================================== --}}
{{-- MODAL 1: ขอขึ้นทะเบียนเครื่องมือวัดใหม่ (QF-QA-02) --}}
{{-- ======================================================== --}}
@include('content.calibration.partials.modal-register-qf-qa-02')

{{-- MODAL แจ้งส่งซ่อม และ แจ้งยกเลิกเครื่องมือวัด (QF-QA-05) --}}
@include('content.calibration.partials.modal-repair-request')
@include('content.calibration.partials.modal-cancellation-request')

{{-- ======================================================== --}}
{{-- MODAL 2: แจ้งส่งซ่อม / ผิดปกติ / ขอยกเลิก --}}
{{-- ======================================================== --}}
<div class="modal fade" id="modalReportIssue" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background: #c2410c;">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2">
          <i class="ti tabler-tool"></i>
          แบบฟอร์มแจ้งส่งซ่อมบำรุง / เครื่องมือผิดปกติ / ขอยกเลิกใช้งาน
        </h5>
      </div>
      <form id="formReportIssue" onsubmit="handleReportSubmit(event)">
        <div class="modal-body p-4">
          <div class="alert alert-warning py-2 px-3 small d-flex align-items-center gap-2 mb-3">
            <i class="ti tabler-alert-triangle fs-5"></i>
            เมื่อแจ้งแล้ว เครื่องมือวัดจะถูกปรับสถานะเป็น "ส่งซ่อม (REPAIR)" หรือรอการพิจารณายกเลิกจากผู้ควบคุมระบบทันที
          </div>

          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">ประเภทการแจ้ง <span class="text-danger">*</span></label>
              <select class="form-select" name="action_type" required>
                <option value="repair" selected>แจ้งส่งซ่อมบำรุง (Under Repair)</option>
                <option value="defect">แจ้งเครื่องมือชำรุด / อ่านค่าผิดปกติ (Defective)</option>
                <option value="cancel">ขอยกเลิกการใช้งาน / ปลดระวาง (Retire / Scrap)</option>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">เลือกเครื่องมือวัด <span class="text-danger">*</span></label>
              <select class="form-select" name="tool_id" required>
                <option value="">-- ค้นหาและเลือกรหัสเครื่องมือ --</option>
                <option value="KW-CAL-042">KW-CAL-042 : Digital Vernier Caliper (Mitutoyo)</option>
                <option value="KW-CAL-089">KW-CAL-089 : Digital Multimeter (Fluke 179)</option>
                <option value="KW-CAL-102">KW-CAL-102 : Torque Wrench 10-50 N.m (Tohnichi)</option>
                <option value="KW-CAL-115">KW-CAL-115 : Insulation Tester (Hioki)</option>
              </select>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">ผู้แจ้งเรื่อง <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="reporter_name" value="สมชาย มั่นคง" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">แผนกผู้แจ้ง</label>
              <input type="text" class="form-control" name="reporter_dept" value="LPS" readonly>
            </div>

            <div class="col-12">
              <label class="form-label fw-bold">อาการที่พบ / สาเหตุความผิดปกติ <span class="text-danger">*</span></label>
              <textarea class="form-control" name="issue_description" rows="3" placeholder="ระบุรายละเอียด เช่น หน้าจอแสดงผลไม่ติด, ปากวัดหลวม, ค่าคลาดเคลื่อนเกินเกณฑ์ยอมรับ, ตกหล่นกระแทก ฯลฯ" required></textarea>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">ระดับความเร่งด่วน</label>
              <select class="form-select" name="urgency">
                <option value="normal" selected>ปกติ (ตามรอบงาน)</option>
                <option value="high">ด่วน (มีผลกระทบต่อไลน์ผลิต)</option>
                <option value="urgent">ด่วนที่สุด (หยุดไลน์การผลิต)</option>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold">แนบรูปถ่ายความชำรุด (ถ้ามี)</label>
              <input type="file" class="form-control" accept="image/*,.pdf">
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-warning" style="background: #c2410c; border-color: #c2410c; color: #fff;">
            <i class="ti tabler-send me-1"></i> ยืนยันการแจ้งเรื่อง
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // 1. Initialize Donut Chart (สัดส่วนสถานะเครื่องมือวัดทั้งหมด)
  const donutChartEl = document.querySelector('#equipmentStatusDonutChart');
  if (donutChartEl && typeof ApexCharts !== 'undefined') {
    const donutChartConfig = {
      chart: {
        height: 250,
        type: 'donut',
        parentHeightOffset: 0
      },
      labels: ['Active (ปกติ)', 'Repair (ส่งซ่อม)', 'Retired (ยกเลิก)'],
      series: [175, 1, 9],
      colors: ['#10b981', '#f59e0b', '#dc2626'],
      stroke: {
        width: 3,
        colors: ['#ffffff']
      },
      dataLabels: {
        enabled: false
      },
      legend: {
        show: false
      },
      plotOptions: {
        pie: {
          donut: {
            size: '72%',
            labels: {
              show: true,
              value: {
                fontSize: '1.5rem',
                fontFamily: 'Public Sans',
                color: '#1e293b',
                fontWeight: '700',
                offsetY: -15,
                formatter: function (val) {
                  return parseInt(val) + ' รายการ';
                }
              },
              name: {
                offsetY: 20,
                fontFamily: 'Public Sans',
                fontSize: '0.85rem',
                color: '#64748b'
              },
              total: {
                show: true,
                showAlways: true,
                label: 'ยอดรวมทั้งหมด',
                fontSize: '0.85rem',
                fontFamily: 'Public Sans',
                color: '#64748b',
                formatter: function (w) {
                  return '185 รายการ';
                }
              }
            }
          }
        }
      },
      tooltip: {
        theme: 'light',
        y: {
          formatter: function (val) {
            return val + ' รายการ';
          }
        }
      }
    };
    const donutChart = new ApexCharts(donutChartEl, donutChartConfig);
    donutChart.render();
  }

  // 2. Initialize Horizontal Bar Chart (จำนวนเครื่องมือแยกตามแต่ละแผนก)
  const barChartEl = document.querySelector('#departmentBarChart');
  if (barChartEl && typeof ApexCharts !== 'undefined') {
    const barChartConfig = {
      chart: {
        type: 'bar',
        height: 230,
        toolbar: { show: false },
        parentHeightOffset: 0
      },
      plotOptions: {
        bar: {
          horizontal: true,
          barHeight: '55%',
          distributed: true,
          borderRadius: 6,
          dataLabels: {
            position: 'top'
          }
        }
      },
      colors: [
        '#0284c7', // LPS - ฟ้า
        '#059669', // QA - เขียว
        '#ea580c', // Production - ส้ม
        '#dc2626'  // Electrical - แดง
      ],
      dataLabels: {
        enabled: true,
        textAnchor: 'start',
        style: {
          colors: ['#1e293b'],
          fontSize: '12px',
          fontFamily: 'Public Sans',
          fontWeight: '700'
        },
        formatter: function (val, opt) {
          return val;
        },
        offsetX: 10
      },
      series: [
        {
          name: 'จำนวนเครื่องมือ',
          data: [42, 28, 45, 35]
        }
      ],
      xaxis: {
        categories: ['LPS', 'QA', 'Production', 'Electrical'],
        axisBorder: { show: false },
        axisTicks: { show: false },
        labels: {
          style: {
            colors: '#64748b',
            fontSize: '11px',
            fontFamily: 'Public Sans'
          }
        }
      },
      yaxis: {
        labels: {
          style: {
            colors: '#1e293b',
            fontSize: '13px',
            fontFamily: 'Public Sans',
            fontWeight: 600
          }
        }
      },
      grid: {
        borderColor: '#f1f5f9',
        xaxis: {
          lines: { show: true }
        },
        yaxis: {
          lines: { show: false }
        },
        padding: {
          top: -10,
          bottom: -10,
          right: 30
        }
      },
      legend: {
        show: false
      },
      tooltip: {
        theme: 'light',
        y: {
          formatter: function (val) {
            return val + ' รายการ';
          }
        }
      }
    };
    const barChart = new ApexCharts(barChartEl, barChartConfig);
    barChart.render();
  }
});

// Handler for Modal 1: Register New
function handleRegisterSubmit(e) {
  e.preventDefault();
  const modalEl = document.getElementById('modalRegisterNew');
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();

  alert('ส่งคำขอขึ้นทะเบียนเครื่องมือวัด (QF-QA-02) สำเร็จ! เรื่องถูกส่งไปยังศูนย์อนุมัติเรียบร้อยแล้ว');
  // Update count in UI
  const totalEl = document.getElementById('stat-total');
  if (totalEl) totalEl.innerText = parseInt(totalEl.innerText) + 1;
}

// Handler for Modal 2: Report Issue
function handleReportSubmit(e) {
  e.preventDefault();
  const modalEl = document.getElementById('modalReportIssue');
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();

  alert('บันทึกการแจ้งส่งซ่อม / ผิดปกติเรียบร้อยแล้ว! สถานะเครื่องมือถูกปรับเป็น "ส่งซ่อม (REPAIR)"');
  // Update count in UI
  const repairEl = document.getElementById('stat-repair');
  if (repairEl) repairEl.innerText = parseInt(repairEl.innerText) + 1;
}
</script>
@include('content.calibration.partials.modal-register-qf-qa-02')
@endsection
