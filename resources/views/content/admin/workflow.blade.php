@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'ตั้งค่าสายการอนุมัติ - Document Information Intranet')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <div>
    <h4 class="fw-bold mb-1 d-flex align-items-center">
      <span class="badge bg-label-primary p-2 rounded-2 me-2">
        <i class="ti tabler-git-branch fs-4"></i>
      </span>
      ตั้งค่าสายการอนุมัติ (Workflow Configuration)
    </h4>
    <p class="text-muted mb-0 small ps-1">
      กำหนดขั้นตอนสายการพิจารณาและอนุมัติคำขอ DAR ตามระดับเอกสาร พร้อมเงื่อนไข SLA และการแจ้งเตือนอัตโนมัติ
    </p>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-xs" onclick="window.print()">
      <i class="ti tabler-printer me-1"></i>พิมพ์รายงาน
    </button>
    <button class="btn btn-primary btn-sm d-flex align-items-center fw-medium shadow-sm"
            data-bs-toggle="modal" data-bs-target="#addWorkflowModal"
            style="background-color: #7367f0; border-color: #7367f0;">
      <i class="ti tabler-plus me-1"></i>เพิ่มสายอนุมัติใหม่
    </button>
  </div>
</div>

<!-- 4 Top Summary Cards -->
<div class="row g-4 mb-4">
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-primary">
              <i class="ti tabler-git-branch fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-success rounded-pill fw-semibold">Active</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">4</h3>
        <p class="text-muted mb-0 small fw-medium">สายอนุมัติที่เปิดใช้งาน (Workflows)</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-info">
              <i class="ti tabler-clock-hour-4 fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-info rounded-pill fw-semibold">Target: 5 วัน</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">3.2 วัน</h3>
        <p class="text-muted mb-0 small fw-medium">SLA เวลาเฉลี่ยในการอนุมัติ</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-warning">
              <i class="ti tabler-file-diff fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-warning rounded-pill fw-semibold">ในกระบวนการ</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">11</h3>
        <p class="text-muted mb-0 small fw-medium">คำขอ DAR รออนุมัติ (In Queue)</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-success">
              <i class="ti tabler-circle-check fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-success rounded-pill fw-semibold">+2.4% vs last month</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">95.4%</h3>
        <p class="text-muted mb-0 small fw-medium">อัตราอนุมัติตามกรอบ SLA</p>
      </div>
    </div>
  </div>
</div>

<!-- Visual Flow Cards for Major Approval Chains -->
<div class="card border-0 shadow-sm mb-4">
  <div class="card-header border-bottom py-3">
    <h6 class="mb-0 fw-bold">
      <i class="ti tabler-arrows-split-2 me-1 text-primary"></i> แผนภาพจำลองสายการอนุมัติเอกสาร (Approval Flow Pipeline)
    </h6>
    <small class="text-muted">ลำดับขั้นตอนการพิจารณาตามมาตรฐาน ISO 9001 / IATF 16949</small>
  </div>
  <div class="card-body py-4">
    <!-- Flow 1: SOP (Standard Procedure) -->
    <div class="mb-4 pb-3 border-bottom">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
          <span class="badge bg-label-primary font-monospace fw-bold me-2">WF-SOP-01</span>
          <h6 class="fw-bold mb-0 text-heading">สายอนุมัติระเบียบปฏิบัติการ (Procedure SOP Flow) - 3 ขั้นตอน</h6>
        </div>
        <span class="badge bg-label-info">SLA รวม: ไม่เกิน 5 วันทำการ</span>
      </div>

      <div class="row g-2 align-items-center text-center">
        <!-- Step 1 -->
        <div class="col-md-3">
          <div class="p-3 bg-light rounded border text-start">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="badge bg-primary text-white text-xs">Step 1</span>
              <small class="text-muted"><i class="ti tabler-clock me-1"></i>1 วัน</small>
            </div>
            <strong class="text-heading d-block small">ผู้จัดทำยื่นคำขอ (Requester)</strong>
            <small class="text-muted">Editor / ผู้จัดทำเอกสาร</small>
          </div>
        </div>
        <div class="col-md-1 d-none d-md-block text-muted">
          <i class="ti tabler-arrow-right fs-4"></i>
        </div>
        <!-- Step 2 -->
        <div class="col-md-3">
          <div class="p-3 bg-light rounded border text-start">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="badge bg-info text-white text-xs">Step 2</span>
              <small class="text-muted"><i class="ti tabler-clock me-1"></i>2 วัน</small>
            </div>
            <strong class="text-heading d-block small">ตรวจสอบรูปแบบ (DCC Check)</strong>
            <small class="text-muted">DCC Officer / เจ้าหน้าที่ควบคุม</small>
          </div>
        </div>
        <div class="col-md-1 d-none d-md-block text-muted">
          <i class="ti tabler-arrow-right fs-4"></i>
        </div>
        <!-- Step 3 -->
        <div class="col-md-4">
          <div class="p-3 bg-light rounded border border-primary text-start bg-label-primary">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="badge bg-success text-white text-xs">Final Step</span>
              <small class="text-muted"><i class="ti tabler-clock me-1"></i>2 วัน</small>
            </div>
            <strong class="text-primary d-block small">อนุมัติบังคับใช้ (QMR / Dept Head)</strong>
            <small class="text-muted">ตัวแทนฝ่ายบริหาร / ผจก.ฝ่าย</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Flow 2: WI & Forms -->
    <div>
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
          <span class="badge bg-label-info font-monospace fw-bold me-2">WF-WI-02</span>
          <h6 class="fw-bold mb-0 text-heading">สายอนุมัติวิธีปฏิบัติงานและแบบฟอร์ม (WI & Form Flow) - 2 ขั้นตอน</h6>
        </div>
        <span class="badge bg-label-info">SLA รวม: ไม่เกิน 3 วันทำการ</span>
      </div>

      <div class="row g-2 align-items-center text-center">
        <!-- Step 1 -->
        <div class="col-md-5">
          <div class="p-3 bg-light rounded border text-start">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="badge bg-primary text-white text-xs">Step 1</span>
              <small class="text-muted"><i class="ti tabler-clock me-1"></i>1 วัน</small>
            </div>
            <strong class="text-heading d-block small">ผู้จัดทำและตรวจทาน (Requester & Section Head)</strong>
            <small class="text-muted">หัวหน้าส่วนงาน / วิศวกรผู้จัดทำ</small>
          </div>
        </div>
        <div class="col-md-2 d-none d-md-block text-muted">
          <i class="ti tabler-arrow-right fs-4"></i>
        </div>
        <!-- Step 2 -->
        <div class="col-md-5">
          <div class="p-3 bg-light rounded border border-success text-start bg-label-success">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="badge bg-success text-white text-xs">Final Step</span>
              <small class="text-muted"><i class="ti tabler-clock me-1"></i>2 วัน</small>
            </div>
            <strong class="text-success d-block small">อนุมัติบังคับใช้ (Department Head)</strong>
            <small class="text-muted">ผู้จัดการฝ่ายเจ้าของเอกสาร</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Workflow Configurations Table -->
<div class="card border-0 shadow-sm">
  <div class="card-header border-bottom py-3">
    <h6 class="mb-0 fw-bold">
      <i class="ti tabler-list me-1 text-primary"></i> ตารางกำหนดค่าสายอนุมัติทั้งหมด (Active Workflow Rules)
    </h6>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead style="background-color: #f8f7fa;">
        <tr class="text-muted text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.8px;">
          <th class="ps-4 py-3" style="width: 14%;">รหัส Workflow</th>
          <th class="py-3" style="width: 24%;">ชื่อสายการอนุมัติ</th>
          <th class="py-3" style="width: 18%;">ประเภทเอกสารที่ใช้</th>
          <th class="py-3" style="width: 14%;">จำนวนขั้นตอน</th>
          <th class="py-3" style="width: 12%;">SLA รวม</th>
          <th class="text-center py-3" style="width: 10%;">สถานะ</th>
          <th class="text-center pe-4 py-3" style="width: 8%;">จัดการ</th>
        </tr>
      </thead>
      <tbody>
        @php
          $workflows = [
            [
              'code' => 'WF-QM-01',
              'name' => 'สายอนุมัติคู่มือคุณภาพ (Quality Manual)',
              'types' => ['QM'],
              'steps' => '4 ขั้นตอน (DCC -> Dept Head -> QMR -> MD)',
              'sla' => '7 วันทำการ',
              'status' => 'active'
            ],
            [
              'code' => 'WF-SOP-01',
              'name' => 'สายอนุมัติระเบียบปฏิบัติการ (Procedure SOP)',
              'types' => ['SOP'],
              'steps' => '3 ขั้นตอน (DCC -> Reviewer -> QMR)',
              'sla' => '5 วันทำการ',
              'status' => 'active'
            ],
            [
              'code' => 'WF-WI-01',
              'name' => 'สายอนุมัติวิธีปฏิบัติงาน (Work Instruction)',
              'types' => ['WI', 'SD'],
              'steps' => '2 ขั้นตอน (DCC -> Dept Head)',
              'sla' => '3 วันทำการ',
              'status' => 'active'
            ],
            [
              'code' => 'WF-FM-01',
              'name' => 'สายอนุมัติแบบฟอร์มบันทึก (Form Template)',
              'types' => ['FM'],
              'steps' => '2 ขั้นตอน (DCC -> Dept Head)',
              'sla' => '2 วันทำการ',
              'status' => 'active'
            ]
          ];
        @endphp

        @foreach($workflows as $wf)
        <tr>
          <td class="ps-4">
            <span class="badge bg-label-dark font-monospace fw-bold fs-6">
              {{ $wf['code'] }}
            </span>
          </td>
          <td>
            <span class="fw-semibold text-heading d-block">{{ $wf['name'] }}</span>
            <small class="text-muted">{{ $wf['steps'] }}</small>
          </td>
          <td>
            <div class="d-flex flex-wrap gap-1">
              @foreach($wf['types'] as $t)
                <span class="badge bg-label-primary">{{ $t }}</span>
              @endforeach
            </div>
          </td>
          <td>
            <span class="badge bg-light text-dark border">
              <i class="ti tabler-git-commit me-1"></i>{{ count($wf['types']) + 1 }} ผู้อนุมัติ
            </span>
          </td>
          <td>
            <span class="badge bg-label-info">
              <i class="ti tabler-clock me-1"></i>{{ $wf['sla'] }}
            </span>
          </td>
          <td class="text-center">
            <span class="badge bg-label-success rounded-pill px-2.5 py-1">
              <i class="ti tabler-circle-check me-1"></i>Active
            </span>
          </td>
          <td class="text-center pe-4">
            <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill" title="แก้ไขสายอนุมัติ"
                    onclick="editWorkflow('{{ $wf['code'] }}', '{{ $wf['name'] }}')">
              <i class="ti tabler-edit fs-5"></i>
            </button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Modal: Add Workflow -->
<div class="modal fade" id="addWorkflowModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold d-flex align-items-center">
          <span class="badge bg-label-primary p-2 rounded-2 me-2">
            <i class="ti tabler-git-branch fs-5"></i>
          </span>
          เพิ่มสายการอนุมัติใหม่ (Add Workflow)
        </h5>
      </div>
      <form onsubmit="event.preventDefault(); saveNewWorkflow();">
        <div class="modal-body py-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">รหัสสายอนุมัติ <span class="text-danger">*</span></label>
            <input type="text" id="newWfCode" class="form-control text-uppercase" placeholder="เช่น WF-SPEC-01" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">ชื่อสายการอนุมัติ <span class="text-danger">*</span></label>
            <input type="text" id="newWfName" class="form-control" placeholder="เช่น สายอนุมัติเอกสารสเปกวิศวกรรม" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-sm-6">
              <label class="form-label fw-semibold small text-muted">ประเภทเอกสาร</label>
              <select id="newWfType" class="form-select">
                <option value="SOP">SOP (ระเบียบปฏิบัติ)</option>
                <option value="WI">WI (วิธีปฏิบัติงาน)</option>
                <option value="FM">FM (แบบฟอร์ม)</option>
                <option value="SD">SD (สเปกมาตรฐาน)</option>
              </select>
            </div>
            <div class="col-sm-6">
              <label class="form-label fw-semibold small text-muted">กรอบเวลา SLA รวม</label>
              <select id="newWfSla" class="form-select">
                <option value="3 วัน">3 วันทำการ</option>
                <option value="5 วัน" selected>5 วันทำการ</option>
                <option value="7 วัน">7 วันทำการ</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top py-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-primary btn-sm px-4" style="background-color: #7367f0;">
            <i class="ti tabler-check me-1"></i>บันทึกสายอนุมัติ
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
function editWorkflow(code, name) {
  alert(`เปิดแบบฟอร์มแก้ไขสายอนุมัติ: ${code} - ${name}`);
}

function saveNewWorkflow() {
  const code = document.getElementById('newWfCode').value.toUpperCase();
  const name = document.getElementById('newWfName').value;

  const modal = bootstrap.Modal.getInstance(document.getElementById('addWorkflowModal'));
  if (modal) modal.hide();

  alert(`บันทึกสายการอนุมัติใหม่ ${code} - ${name} สำเร็จ`);
  location.reload();
}
</script>
@endsection
