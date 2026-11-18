@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')

@section('title', 'ปฏิทินแผนสอบเทียบ (Calibration Schedule Calendar)')

@section('vendor-style')
<style>
  /* Calendar Layout & Styling */
  .cal-header-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.1rem 1.4rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
  }
  .cal-controls-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.9rem 1.25rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
  }
  .cal-container-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
    width: 100% !important;
  }
  .cal-container-card .table-responsive {
    width: 100% !important;
    overflow-x: auto;
  }

  /* Full Width 100% for List View & DataTables */
  #calendarListView,
  #calendarListView .dataTables_wrapper,
  #calendarListView .dataTables_wrapper table.dataTable,
  #calendarListView table#calendarListTable,
  #calendarListTable {
    width: 100% !important;
    min-width: 100% !important;
    margin: 0 !important;
  }
  #calendarListTable th,
  #calendarListTable td {
    padding: 0.85rem 1rem !important;
    vertical-align: middle !important;
  }
  #calendarListTable thead {
    width: 100% !important;
  }
  #calendarListTable thead th {
    background-color: #f8fafc !important;
    color: #334155 !important;
    font-weight: 700 !important;
    font-size: 0.84rem !important;
    border-bottom: 2px solid #e2e8f0 !important;
    white-space: nowrap;
  }
  .dataTables_wrapper .card-header {
    background: #ffffff !important;
    border-bottom: 1px solid #e2e8f0 !important;
    padding: 0.85rem 1.25rem !important;
  }
  .dataTables_wrapper .dataTables_info,
  .dataTables_wrapper .dataTables_paginate {
    padding: 0.75rem 1.25rem !important;
  }
  #calendarYearlyView table {
    width: 100% !important;
    min-width: 100% !important;
  }

  /* Calendar Table Grid */
  .calendar-table {
    width: 100%;
    table-layout: fixed;
    border-collapse: collapse;
    margin-bottom: 0;
  }
  .calendar-table th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.82rem;
    font-weight: 600;
    text-align: center;
    padding: 0.75rem 0.5rem;
    border-bottom: 1px solid #e2e8f0;
    border-right: 1px solid #f1f5f9;
  }
  .calendar-table th.weekend-col {
    color: #dc2626;
    background: #fffafa;
  }
  .calendar-table td {
    height: 110px;
    vertical-align: top;
    padding: 0.45rem;
    border-right: 1px solid #f1f5f9;
    border-bottom: 1px solid #f1f5f9;
    background: #ffffff;
    transition: background-color 0.15s ease;
  }
  .calendar-table td:hover {
    background-color: #f8fafc;
  }
  .calendar-table td.other-month {
    background-color: #fafbfc;
    opacity: 0.45;
  }
  .calendar-table td.today-cell {
    background-color: #fffdf5;
    border: 2px solid #f59e0b;
  }

  /* Date Number Badge */
  .date-number {
    font-size: 0.8rem;
    font-weight: 600;
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    margin-bottom: 0.25rem;
  }
  .today-cell .date-number {
    background: #f59e0b;
    color: #ffffff;
  }
  .sunday-date {
    color: #dc2626;
  }

  /* Event Tags in Calendar Cells */
  .cal-event-tag {
    font-size: 0.72rem;
    font-weight: 600;
    padding: 0.22rem 0.45rem;
    border-radius: 4px;
    margin-bottom: 0.25rem;
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    cursor: pointer;
    transition: all 0.15s ease;
    border-left: 3px solid transparent;
  }
  .cal-event-tag:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
  }

  /* Event Status Color Schemes */
  .event-overdue {
    background: #fee2e2;
    color: #991b1b;
    border-left-color: #dc2626;
  }
  .event-due-soon {
    background: #fef3c7;
    color: #92400e;
    border-left-color: #d97706;
  }
  .event-upcoming {
    background: #e0f2fe;
    color: #0369a1;
    border-left-color: #0284c7;
  }
  .event-completed {
    background: #dcfce7;
    color: #166534;
    border-left-color: #16a34a;
  }

  /* Legend Badges */
  .legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
  }

  /* Print Styles */
  @media print {
    body * {
      visibility: hidden;
    }
    #printableCalendarArea, #printableCalendarArea * {
      visibility: visible;
    }
    #printableCalendarArea {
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
<div class="w-100" id="printableCalendarArea">

  {{-- Breadcrumb Navigation (Screen View) --}}
  @include('content.calibration.partials.breadcrumb', [
    'active' => 'ปฏิทินแผนสอบเทียบ (Calendar)',
    'class' => 'no-print'
  ])

  {{-- Page Header --}}
  <div class="cal-header-card mb-4 no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h4 class="mb-1 fw-bold text-dark d-flex align-items-center gap-2" style="font-size: 1.15rem;">
          <span class="avatar avatar-sm bg-info rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
            <i class="ti tabler-calendar-event fs-5"></i>
          </span>
          ปฏิทินแผนสอบเทียบประจำปี (Calibration Schedule Calendar)
        </h4>
        <p class="text-muted mb-0 small" style="margin-left: 2.35rem; font-size: 0.78rem;">
          ติดตามกำหนดการส่งสอบเทียบประจำเดือน การวางแผนล่วงหน้าเพื่อไม่ให้กระทบกระบวนการผลิต
        </p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3 d-inline-flex align-items-center gap-1" onclick="window.print()">
          <i class="ti tabler-printer"></i>
          <span>พิมพ์แผนงานประจำปี</span>
        </button>
      </div>
    </div>
  </div>

  {{-- Calendar Controls & Month Switcher Bar --}}
  <div class="cal-controls-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
      
      {{-- Month Navigator --}}
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="changeMonth(-1)" title="เดือนก่อนหน้า">
          <i class="ti tabler-chevron-left"></i>
        </button>
        <button type="button" class="btn btn-sm btn-outline-primary fw-bold" onclick="goToToday()">
          วันนี้
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="changeMonth(1)" title="เดือนถัดไป">
          <i class="ti tabler-chevron-right"></i>
        </button>
        <h5 class="mb-0 fw-bold text-dark ms-2" id="currentMonthLabel" style="font-size: 1.05rem;">
          ตุลาคม 2026
        </h5>
      </div>

      {{-- Filters & Legend --}}
      <div class="d-flex flex-wrap align-items-center gap-3">
        {{-- Department Filter --}}
        <div class="d-flex align-items-center gap-1">
          <label class="small text-muted fw-semibold me-1">แผนก:</label>
          <select id="calendarDeptFilter" class="form-select form-select-sm" style="width: 140px; font-size: 0.8rem;" onchange="renderCalendar()">
            <option value="all">ทุกแผนก</option>
            <option value="QC Production">QC Production</option>
            <option value="QA Laboratory">QA Lab</option>
            <option value="Maintenance">Maintenance</option>
            <option value="LPS">LPS</option>
            <option value="Electrical">Electrical</option>
          </select>
        </div>

        {{-- View Switcher Buttons --}}
        <div class="btn-group btn-group-sm">
          <button type="button" class="btn btn-primary" id="btnViewCalendar" onclick="switchView('calendar')">
            <i class="ti tabler-calendar me-1"></i> ปฏิทินรายเดือน
          </button>
          <button type="button" class="btn btn-outline-secondary" id="btnViewYearly" onclick="switchView('yearly')">
            <i class="ti tabler-calendar-time me-1"></i> แผนงานรายปี 12 เดือน (Yearly)
          </button>
          <button type="button" class="btn btn-outline-secondary" id="btnViewList" onclick="switchView('list')">
            <i class="ti tabler-list me-1"></i> รายการ (List)
          </button>
        </div>
      </div>

    </div>

    {{-- Legend Bar --}}
    <div class="d-flex flex-wrap align-items-center gap-3 mt-4 pt-3 pb-1 border-top no-print" style="font-size: 0.82rem; padding-top: 15px !important;">
      <span class="text-muted fw-semibold">สัญลักษณ์:</span>
      <span class="d-inline-flex align-items-center gap-1 text-danger">
        <span class="legend-dot bg-danger"></span> เกินกำหนด (Overdue)
      </span>
      <span class="d-inline-flex align-items-center gap-1 text-warning">
        <span class="legend-dot bg-warning"></span> ครบกำหนดเดือนนี้ (Due Soon)
      </span>
      <span class="d-inline-flex align-items-center gap-1 text-info">
        <span class="legend-dot bg-info"></span> แผนงานล่วงหน้า (Upcoming)
      </span>
      <span class="d-inline-flex align-items-center gap-1 text-success">
        <span class="legend-dot bg-success"></span> สอบเทียบแล้ว (In-Cal)
      </span>
    </div>
  </div>

  {{-- VIEW 1: Interactive Monthly Calendar Grid --}}
  <div class="cal-container-card mb-4" id="calendarGridView">
    <div class="table-responsive">
      <table class="calendar-table">
        <thead>
          <tr>
            <th class="weekend-col">อา. (Sun)</th>
            <th>จ. (Mon)</th>
            <th>อ. (Tue)</th>
            <th>พ. (Wed)</th>
            <th>พฤ. (Thu)</th>
            <th>ศ. (Fri)</th>
            <th>ส. (Sat)</th>
          </tr>
        </thead>
        <tbody id="calendarGridBody">
          {{-- Rendered via Javascript --}}
        </tbody>
      </table>
    </div>
  </div>

  {{-- VIEW 2: Monthly List Table View (Toggleable) --}}
  <div class="cal-container-card mb-4 d-none w-100" id="calendarListView">
    <div class="table-responsive w-100">
      <table class="table table-hover align-middle mb-0 no-datatable w-100" id="calendarListTable" style="width: 100% !important;">
        <thead class="table-light">
          <tr>
            <th style="width: 14%; min-width: 120px; font-size: 0.84rem;">วันครบกำหนด</th>
            <th style="width: 15%; min-width: 130px; font-size: 0.84rem;">รหัสเครื่องมือ (Control No.)</th>
            <th style="width: 25%; min-width: 180px; font-size: 0.84rem;">ชื่อเครื่องมือวัด</th>
            <th style="width: 14%; min-width: 120px; font-size: 0.84rem;">แผนก / สถานที่ใช้งาน</th>
            <th style="width: 16%; min-width: 130px; font-size: 0.84rem;">ประเภทการสอบเทียบ</th>
            <th style="width: 8%; min-width: 85px; font-size: 0.84rem;">สถานะ</th>
            <th class="text-center" style="width: 8%; min-width: 80px; font-size: 0.84rem;">จัดการ</th>
          </tr>
        </thead>
        <tbody id="calendarListBody">
          {{-- Rendered via Javascript --}}
        </tbody>
      </table>
    </div>
  </div>

  {{-- VIEW 3: Yearly Matrix Table View (แผนงานสอบเทียบประจำปี 12 เดือน) --}}
  <div class="cal-container-card mb-4 d-none w-100" id="calendarYearlyView">
    <div class="p-3 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h6 class="fw-bold mb-0 text-dark"><i class="ti tabler-table me-1 text-primary"></i> แผนแม่บทการสอบเทียบเครื่องมือวัดประจำปี (Yearly Calibration Master Plan)</h6>
        <small class="text-muted">ตารางแสดงรอบการสอบเทียบตลอดทั้งปี 12 เดือน เพื่อช่วยให้เจ้าหน้าที่เตรียมส่งเครื่องมือได้ทันเวลา</small>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-label-primary px-3 py-1.5 fw-bold" style="font-size: 0.8rem;">ปี พ.ศ. 2569 (2026)</span>
      </div>
    </div>
    <div class="table-responsive w-100">
      <table class="table table-bordered table-hover align-middle mb-0 text-center no-datatable w-100" style="font-size: 0.8rem; width: 100% !important;">
        <thead class="table-light">
          <tr>
            <th class="align-middle text-start" style="min-width: 130px;">รหัสเครื่องมือ</th>
            <th class="align-middle text-start" style="min-width: 170px;">ชื่อเครื่องมือวัด</th>
            <th class="align-middle" style="min-width: 100px;">แผนก</th>
            <th class="align-middle" style="min-width: 80px;">รอบความถี่</th>
            <th style="min-width: 48px;">ม.ค.</th>
            <th style="min-width: 48px;">ก.พ.</th>
            <th style="min-width: 48px;">มี.ค.</th>
            <th style="min-width: 48px;">เม.ย.</th>
            <th style="min-width: 48px;">พ.ค.</th>
            <th style="min-width: 48px;">มิ.ย.</th>
            <th style="min-width: 48px;">ก.ค.</th>
            <th style="min-width: 48px;">ส.ค.</th>
            <th style="min-width: 48px;">ก.ย.</th>
            <th style="min-width: 48px; background: #fffbeb;">ต.ค.</th>
            <th style="min-width: 48px;">พ.ย.</th>
            <th style="min-width: 48px;">ธ.ค.</th>
          </tr>
        </thead>
        <tbody id="calendarYearlyBody">
          {{-- Rendered via Javascript --}}
        </tbody>
      </table>
    </div>
  </div>

</div>

{{-- MODAL: รายละเอียดเครื่องมือวัดในแผนสอบเทียบ --}}
<div class="modal fade" id="modalEventDetail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
      <div class="modal-header text-white py-3 px-4" id="modalDetailHeader" style="background: #172b4d;">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2 mb-0" style="font-size: 1rem;">
          <i class="ti tabler-calendar-event fs-5"></i>
          รายละเอียดแผนการสอบเทียบเครื่องมือวัด
        </h5>
      </div>
      <div class="modal-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
          <div>
            <span class="text-muted small">รหัสควบคุมเครื่องมือ:</span>
            <h5 class="mb-0 fw-bold text-primary" id="detailControlNo">KW-CAL-000</h5>
          </div>
          <div id="detailStatusBadge">
            <span class="badge bg-warning">ครบกำหนด</span>
          </div>
        </div>

        <div class="row g-3" style="font-size: 0.85rem;">
          <div class="col-12">
            <label class="text-muted small">ชื่อเครื่องมือวัด:</label>
            <div class="fw-bold text-dark fs-6" id="detailToolName">-</div>
          </div>
          <div class="col-6">
            <label class="text-muted small">แผนกผู้ถือครอง:</label>
            <div class="fw-semibold text-dark" id="detailDept">-</div>
          </div>
          <div class="col-6">
            <label class="text-muted small">วันครบกำหนดสอบเทียบ:</label>
            <div class="fw-bold text-danger" id="detailDueDate">-</div>
          </div>
          <div class="col-6">
            <label class="text-muted small">รอบการสอบเทียบ:</label>
            <div class="text-dark" id="detailInterval">12 เดือน</div>
          </div>
          <div class="col-6">
            <label class="text-muted small">รูปแบบการสอบเทียบ:</label>
            <div class="text-dark" id="detailCalType">ส่งแล็บภายนอก (ISO/IEC 17025)</div>
          </div>
          <div class="col-12">
            <label class="text-muted small">สถานที่ส่ง / แผนงาน:</label>
            <div class="p-2 bg-light rounded text-muted" id="detailRemark" style="font-size: 0.8rem;">
              วางแผนส่งสอบเทียบกับห้องแล็บภายนอก พร้อมสำรองเครื่องมือทดแทนสำหรับไลน์ผลิต
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light px-4 py-3 d-flex align-items-center justify-content-between">
        <a href="{{ route('calibration-history') }}" class="btn btn-sm px-3 py-2 d-inline-flex align-items-center gap-2 shadow-sm" style="background: #1e3a8a; border: 1px solid #1e3a8a; border-radius: 8px; font-size: 0.85rem; color: #ffffff !important; font-weight: 600;">
          <i class="ti tabler-file-text" style="color: #ffffff !important; font-size: 1rem;"></i>
          <span style="color: #ffffff !important;">ดูประวัติ QF-QA-04</span>
        </a>
        <button type="button" class="btn btn-sm px-3 py-2 d-inline-flex align-items-center gap-1 shadow-sm" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 0.85rem; background: #e2e8f0; border: 1px solid #cbd5e1; color: #1e293b !important; font-weight: 600;">
          <span style="color: #1e293b !important;">ปิดหน้าต่าง</span>
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
// Mock Calibration Schedule Data
const calibrationEvents = [
  {
    id: 1,
    date: '2026-10-01',
    controlNo: 'EQ-MT-008',
    toolName: 'Insulation Tester 1000V',
    brand: 'Hioki IR4056',
    department: 'Maintenance',
    status: 'overdue',
    statusLabel: 'เกินกำหนด',
    calType: 'สอบเทียบภายใน (Internal Cal)',
    remark: 'เกินกำหนดส่งสอบเทียบ กรุณาระงับใช้หรือรีบส่งตรวจสอบทันที'
  },
  {
    id: 2,
    date: '2026-10-08',
    controlNo: 'KW-CAL-042',
    toolName: 'Digital Caliper 150mm',
    brand: 'Mitutoyo 500-196-30',
    department: 'QC Production',
    status: 'completed',
    statusLabel: 'สอบเทียบแล้ว',
    calType: 'ส่งแล็บภายนอก (NIMT)',
    remark: 'ดำเนินการสอบเทียบและออกใบรับรองเรียบร้อยแล้ว'
  },
  {
    id: 3,
    date: '2026-10-14',
    controlNo: 'KW-CAL-073',
    toolName: 'Thickness Gauge 0-10mm',
    brand: 'Peacock G-1M',
    department: 'LPS',
    status: 'due-soon',
    statusLabel: 'ครบกำหนด',
    calType: 'สอบเทียบภายใน (Internal Cal)',
    remark: 'นัดหมายส่งเข้าห้องแล็บ QA ประจำโรงงาน'
  },
  {
    id: 4,
    date: '2026-10-25',
    controlNo: 'EQ-QA-015',
    toolName: 'Digital Torque Wrench 20-100 Nm',
    brand: 'Tohnichi CEM100N3',
    department: 'QA Laboratory',
    status: 'due-soon',
    statusLabel: 'ครบกำหนด',
    calType: 'ส่งแล็บภายนอก (ISO 17025)',
    remark: 'ติดต่อรับบริการกับห้องปฏิบัติการภายนอกที่ได้รับการรับรอง'
  },
  {
    id: 5,
    date: '2026-10-28',
    controlNo: 'KW-CAL-104',
    toolName: 'Earth Tester Spike 3-Wire',
    brand: 'Kyoritsu 4105A',
    department: 'Electrical',
    status: 'due-soon',
    statusLabel: 'ครบกำหนด',
    calType: 'ส่งแล็บภายนอก (Third Party)',
    remark: 'เตรียมเอกสารส่งสอบเทียบสเปกงาน Grounding'
  },
  {
    id: 6,
    date: '2026-11-15',
    controlNo: 'EQ-QC-001',
    toolName: 'Vernier Caliper 0-150mm',
    brand: 'Mitutoyo 530-104',
    department: 'QC Production',
    status: 'upcoming',
    statusLabel: 'ล่วงหน้า',
    calType: 'ส่งแล็บภายนอก (NIMT)',
    remark: 'แผนงานสอบเทียบรอบประจำปีถัดไป'
  }
];

const thaiMonthNames = [
  'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
  'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
];

let currentYear = 2026;
let currentMonth = 9; // 0-indexed: 9 = October

function renderCalendar() {
  const deptFilter = document.getElementById('calendarDeptFilter').value;
  const monthLabel = document.getElementById('currentMonthLabel');
  monthLabel.textContent = `${thaiMonthNames[currentMonth]} ${currentYear}`;

  const firstDay = new Date(currentYear, currentMonth, 1).getDay(); // 0 = Sunday
  const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
  const prevMonthDays = new Date(currentYear, currentMonth, 0).getDate();

  const gridBody = document.getElementById('calendarGridBody');
  gridBody.innerHTML = '';

  let dateCounter = 1;
  let nextMonthCounter = 1;
  let rowHtml = '<tr>';

  // Total cells to display: 35 or 42 (5 or 6 weeks)
  const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;

  for (let i = 0; i < totalCells; i++) {
    const isSunday = (i % 7 === 0);

    if (i < firstDay) {
      // Days from previous month
      const prevDate = prevMonthDays - firstDay + i + 1;
      rowHtml += `<td class="other-month ${isSunday ? 'sunday-date' : ''}">
        <span class="date-number">${prevDate}</span>
      </td>`;
    } else if (dateCounter <= daysInMonth) {
      // Current month days
      const formattedDate = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(dateCounter).padStart(2, '0')}`;
      const isToday = (currentYear === 2026 && currentMonth === 9 && dateCounter === 14);

      // Find events matching this date & department
      const dayEvents = calibrationEvents.filter(ev => {
        const matchDept = (deptFilter === 'all') || (ev.department === deptFilter);
        return ev.date === formattedDate && matchDept;
      });

      let eventsHtml = '';
      dayEvents.forEach(ev => {
        let tagClass = 'event-due-soon';
        if (ev.status === 'overdue') tagClass = 'event-overdue';
        else if (ev.status === 'upcoming') tagClass = 'event-upcoming';
        else if (ev.status === 'completed') tagClass = 'event-completed';

        eventsHtml += `
          <div class="cal-event-tag ${tagClass}" onclick="openEventDetail(${ev.id})" title="${ev.controlNo}: ${ev.toolName} (${ev.department})">
            <strong>${ev.controlNo}</strong>: ${ev.toolName}
          </div>
        `;
      });

      rowHtml += `<td class="${isToday ? 'today-cell' : ''}">
        <div class="d-flex justify-content-between align-items-center">
          <span class="date-number ${isSunday ? 'sunday-date' : ''}">${dateCounter}</span>
          ${isToday ? '<span class="badge bg-warning text-dark p-0 px-1" style="font-size: 0.65rem;">วันนี้</span>' : ''}
        </div>
        ${eventsHtml}
      </td>`;

      dateCounter++;
    } else {
      // Next month days
      rowHtml += `<td class="other-month">
        <span class="date-number">${nextMonthCounter}</span>
      </td>`;
      nextMonthCounter++;
    }

    if ((i + 1) % 7 === 0) {
      rowHtml += '</tr>';
      if (i + 1 < totalCells) {
        rowHtml += '<tr>';
      }
    }
  }

  gridBody.innerHTML = rowHtml;

  // Also render list view
  renderListView();
}

let calendarDataTable = null;

function initOrUpdateListDataTable() {
  if (typeof $.fn.DataTable === 'undefined') return;

  if ($.fn.DataTable.isDataTable('#calendarListTable')) {
    $('#calendarListTable').DataTable().destroy();
  }

  calendarDataTable = $('#calendarListTable').DataTable({
    autoWidth: false,
    responsive: false,
    pageLength: 10,
    order: [],
    columnDefs: [
      { targets: -1, orderable: false, searchable: false }
    ],
    language: {
      search: "",
      searchPlaceholder: "ค้นหาข้อมูล...",
      lengthMenu: "แสดง _MENU_",
      info: "แสดง _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
      infoEmpty: "แสดง 0 ถึง 0 จากทั้งหมด 0 รายการ",
      infoFiltered: "(กรองจากทั้งหมด _MAX_ รายการ)",
      zeroRecords: "ไม่พบข้อมูลที่ค้นหา",
      emptyTable: "ไม่มีข้อมูลในตาราง",
      paginate: {
        first: '<i class="ti tabler-chevrons-left"></i>',
        previous: '<i class="ti tabler-chevron-left"></i>',
        next: '<i class="ti tabler-chevron-right"></i>',
        last: '<i class="ti tabler-chevrons-right"></i>'
      }
    },
    dom: '<"card-header flex-column flex-md-row d-flex justify-content-between align-items-center py-2 px-3 gap-2"<"d-flex align-items-center gap-2"l><"d-flex align-items-center gap-2"f>>t<"row mx-2 my-2 align-items-center"<"col-sm-12 col-md-6 text-muted small"i><"col-sm-12 col-md-6 d-flex justify-content-md-end"p>>'
  });

  // Ensure table fills 100% width
  $('#calendarListTable').css('width', '100%');
  setTimeout(function() {
    if (calendarDataTable) {
      calendarDataTable.columns.adjust();
      $('#calendarListTable').css('width', '100%');
    }
  }, 50);
}

function renderListView() {
  const deptFilter = document.getElementById('calendarDeptFilter').value;
  const listBody = document.getElementById('calendarListBody');
  if (!listBody) return;

  if (typeof $.fn.DataTable !== 'undefined' && $.fn.DataTable.isDataTable('#calendarListTable')) {
    $('#calendarListTable').DataTable().destroy();
  }

  listBody.innerHTML = '';

  const filteredEvents = calibrationEvents.filter(ev => {
    const evDate = new Date(ev.date);
    const matchMonth = (evDate.getFullYear() === currentYear && evDate.getMonth() === currentMonth);
    const matchDept = (deptFilter === 'all') || (ev.department === deptFilter);
    return matchMonth && matchDept;
  });

  if (filteredEvents.length === 0) {
    listBody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted small">ไม่มีแผนการสอบเทียบสำหรับแผนกและเดือนที่เลือก</td></tr>`;
  } else {
    filteredEvents.forEach(ev => {
      let statusBadge = '<span class="badge bg-warning text-dark">ครบกำหนด</span>';
      if (ev.status === 'overdue') statusBadge = '<span class="badge bg-danger">เกินกำหนด</span>';
      else if (ev.status === 'upcoming') statusBadge = '<span class="badge bg-info">ล่วงหน้า</span>';
      else if (ev.status === 'completed') statusBadge = '<span class="badge bg-success">สอบเทียบแล้ว</span>';

      const [y, m, d] = ev.date.split('-');
      const formattedThaiDate = `${parseInt(d)} ${thaiMonthNames[parseInt(m) - 1]} ${y}`;

      listBody.innerHTML += `
        <tr>
          <td><strong class="text-dark">${formattedThaiDate}</strong></td>
          <td><span class="text-primary fw-bold font-monospace">${ev.controlNo}</span></td>
          <td>
            <div class="fw-bold text-dark">${ev.toolName}</div>
            <small class="text-muted">${ev.brand}</small>
          </td>
          <td><span class="badge bg-label-secondary">${ev.department}</span></td>
          <td><span class="small text-dark">${ev.calType}</span></td>
          <td>${statusBadge}</td>
          <td class="text-center">
            <button class="btn btn-sm btn-outline-primary py-1 px-2.5 d-inline-flex align-items-center gap-1" onclick="openEventDetail(${ev.id})">
              <i class="ti tabler-eye"></i> ดูสเปก
            </button>
          </td>
        </tr>
      `;
    });
  }

  initOrUpdateListDataTable();
}

function changeMonth(delta) {
  currentMonth += delta;
  if (currentMonth < 0) {
    currentMonth = 11;
    currentYear--;
  } else if (currentMonth > 11) {
    currentMonth = 0;
    currentYear++;
  }
  renderCalendar();
}

function goToToday() {
  currentYear = 2026;
  currentMonth = 9; // October 2026
  renderCalendar();
}

function switchView(viewType) {
  const gridView = document.getElementById('calendarGridView');
  const listView = document.getElementById('calendarListView');
  const yearlyView = document.getElementById('calendarYearlyView');
  const btnCal = document.getElementById('btnViewCalendar');
  const btnYearly = document.getElementById('btnViewYearly');
  const btnList = document.getElementById('btnViewList');

  if (viewType === 'calendar') {
    if (gridView) gridView.classList.remove('d-none');
    if (listView) listView.classList.add('d-none');
    if (yearlyView) yearlyView.classList.add('d-none');
    btnCal.className = 'btn btn-primary';
    btnYearly.className = 'btn btn-outline-secondary';
    btnList.className = 'btn btn-outline-secondary';
  } else if (viewType === 'yearly') {
    if (gridView) gridView.classList.add('d-none');
    if (listView) listView.classList.add('d-none');
    if (yearlyView) yearlyView.classList.remove('d-none');
    btnCal.className = 'btn btn-outline-secondary';
    btnYearly.className = 'btn btn-primary';
    btnList.className = 'btn btn-outline-secondary';
    renderYearlyView();
  } else {
    if (gridView) gridView.classList.add('d-none');
    if (listView) listView.classList.remove('d-none');
    if (yearlyView) yearlyView.classList.add('d-none');
    btnCal.className = 'btn btn-outline-secondary';
    btnYearly.className = 'btn btn-outline-secondary';
    btnList.className = 'btn btn-primary';

    // Force DataTables and table to recalculate and expand to 100% full width
    $('#calendarListTable').css('width', '100%');
    setTimeout(function() {
      if (typeof $.fn.DataTable !== 'undefined' && $.fn.DataTable.isDataTable('#calendarListTable')) {
        const dt = $('#calendarListTable').DataTable();
        dt.columns.adjust();
        if (dt.responsive) dt.responsive.recalc();
        $('#calendarListTable').css('width', '100%');
      }
    }, 50);
  }
}

function renderYearlyView() {
  const deptFilter = document.getElementById('calendarDeptFilter').value;
  const yearlyBody = document.getElementById('calendarYearlyBody');
  if (!yearlyBody) return;
  yearlyBody.innerHTML = '';

  const toolsMap = [
    { controlNo: 'EQ-QC-001', name: 'Vernier Caliper 0-150mm', brand: 'Mitutoyo 530-104', dept: 'QC Production', interval: '1 ปี', dueMonth: 10, status: 'upcoming' },
    { controlNo: 'EQ-QA-015', name: 'Digital Torque Wrench 20-100 Nm', brand: 'Tohnichi CEM100N3X15D', dept: 'QA Laboratory', interval: '6 เดือน', dueMonth: 9, status: 'due_soon' },
    { controlNo: 'EQ-MT-008', name: 'Insulation Tester 1000V', brand: 'Kyoritsu 3005A', dept: 'Maintenance', interval: '1 ปี', dueMonth: 9, status: 'overdue' },
    { controlNo: 'ICM-29', name: 'Digital Caliper 150mm', brand: 'Mitutoyo 500-196-30', dept: 'QC Production', interval: '1 ปี', dueMonth: 7, status: 'completed' },
    { controlNo: 'KW-CAL-089', name: 'Digital Multimeter Fluke 179', brand: 'Fluke True RMS', dept: 'Electrical', interval: '1 ปี', dueMonth: 2, status: 'completed' },
    { controlNo: 'KW-CAL-149', name: 'Torque Wrench 10-50 N.m', brand: 'Tohnichi DB50N-S', dept: 'Maintenance', interval: '1 ปี', dueMonth: 9, status: 'due_soon' },
    { controlNo: 'EQ-QC-088', name: 'Dial Indicator 0-10mm', brand: 'Mitutoyo 2046S', dept: 'QA Laboratory', interval: '1 ปี', dueMonth: 9, status: 'repair' },
  ];

  const filtered = toolsMap.filter(t => (deptFilter === 'all') || (t.dept === deptFilter));

  filtered.forEach(t => {
    let monthsHtml = '';
    for (let m = 0; m < 12; m++) {
      let isDue = (t.dueMonth === m);
      let content = '<span class="text-muted" style="opacity:0.3;">-</span>';
      if (isDue) {
        if (t.status === 'overdue') {
          content = '<span class="badge bg-danger p-1" style="font-size:0.68rem;" title="เกินกำหนด">Overdue</span>';
        } else if (t.status === 'completed') {
          content = '<span class="badge bg-success p-1" style="font-size:0.68rem;" title="สอบเทียบแล้ว">Passed</span>';
        } else if (t.status === 'repair') {
          content = '<span class="badge bg-warning text-dark p-1" style="font-size:0.68rem;" title="ส่งซ่อม">Repair</span>';
        } else {
          content = '<span class="badge bg-primary p-1" style="font-size:0.68rem;" title="ตามแผนงาน">Plan</span>';
        }
      }
      monthsHtml += `<td class="${m === 9 ? 'bg-light' : ''}">${content}</td>`;
    }

    yearlyBody.innerHTML += `
      <tr>
        <td class="text-start"><strong class="text-primary font-monospace">${t.controlNo}</strong></td>
        <td class="text-start">
          <div class="fw-bold">${t.name}</div>
          <small class="text-muted">${t.brand}</small>
        </td>
        <td><span class="badge bg-label-secondary">${t.dept}</span></td>
        <td><small>${t.interval}</small></td>
        ${monthsHtml}
      </tr>
    `;
  });
}

function openEventDetail(id) {
  const event = calibrationEvents.find(e => e.id === id);
  if (!event) return;

  document.getElementById('detailControlNo').textContent = event.controlNo;
  document.getElementById('detailToolName').textContent = `${event.toolName} (${event.brand})`;
  document.getElementById('detailDept').textContent = event.department;

  const [y, m, d] = event.date.split('-');
  document.getElementById('detailDueDate').textContent = `${parseInt(d)} ${thaiMonthNames[parseInt(m) - 1]} ${y}`;
  document.getElementById('detailCalType').textContent = event.calType;
  document.getElementById('detailRemark').textContent = event.remark;

  const badgeEl = document.getElementById('detailStatusBadge');
  if (event.status === 'overdue') {
    badgeEl.innerHTML = '<span class="badge bg-danger">เกินกำหนดสอบเทียบ</span>';
  } else if (event.status === 'upcoming') {
    badgeEl.innerHTML = '<span class="badge bg-info">แผนงานล่วงหน้า</span>';
  } else if (event.status === 'completed') {
    badgeEl.innerHTML = '<span class="badge bg-success">สอบเทียบแล้ว</span>';
  } else {
    badgeEl.innerHTML = '<span class="badge bg-warning text-dark">ครบกำหนดเดือนนี้</span>';
  }

  const modal = new bootstrap.Modal(document.getElementById('modalEventDetail'));
  modal.show();
}

// Initial render
document.addEventListener('DOMContentLoaded', function () {
  renderCalendar();
});
</script>
@endsection
