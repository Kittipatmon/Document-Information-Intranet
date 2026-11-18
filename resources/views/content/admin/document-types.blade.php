@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'จัดการประเภทเอกสาร - Document Information Intranet')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <div>
    <h4 class="fw-bold mb-1 d-flex align-items-center">
      <span class="badge bg-label-primary p-2 rounded-2 me-2">
        <i class="ti tabler-files fs-4"></i>
      </span>
      จัดการประเภทเอกสาร (Document Type Management)
    </h4>
    <p class="text-muted mb-0 small ps-1">
      กำหนดโครงสร้างเอกสารสารสนเทศ 4 ระดับ (QM, SOP, WI, Form/Spec) ตามระบบบริหารคุณภาพ ISO 9001:2026 & IATF 16949
    </p>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-xs" onclick="window.print()">
      <i class="ti tabler-printer me-1"></i>พิมพ์รายงาน
    </button>
    <button class="btn btn-primary btn-sm d-flex align-items-center fw-medium shadow-sm"
            data-bs-toggle="modal" data-bs-target="#addDocTypeModal"
            style="background-color: #7367f0; border-color: #7367f0;">
      <i class="ti tabler-plus me-1"></i>เพิ่มประเภทเอกสาร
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
              <i class="ti tabler-folders fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-primary rounded-pill fw-semibold">4 ระดับชั้น QMES</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">6</h3>
        <p class="text-muted mb-0 small fw-medium">ประเภทเอกสารทั้งหมด (Categories)</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-success">
              <i class="ti tabler-file-check fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-success rounded-pill fw-semibold">Active & Effective</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">142</h3>
        <p class="text-muted mb-0 small fw-medium">เอกสารในระบบ (Effective Docs)</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-info">
              <i class="ti tabler-file-spreadsheet fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-info rounded-pill fw-semibold">แบบฟอร์มบันทึก</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">54</h3>
        <p class="text-muted mb-0 small fw-medium">แบบฟอร์มมาตรฐาน (Forms & Templates)</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-warning">
              <i class="ti tabler-refresh fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-warning rounded-pill fw-semibold">ทบทวนประจำปี</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">1 ปี</h3>
        <p class="text-muted mb-0 small fw-medium">รอบทบทวนเฉลี่ย (Review Cycle)</p>
      </div>
    </div>
  </div>
</div>

<!-- Document Types Table Card -->
<div class="card border-0 shadow-sm">
  <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h6 class="mb-0 fw-bold">
        <i class="ti tabler-list-details me-1 text-primary"></i>ลำดับชั้นและประเภทเอกสารระบบคุณภาพ (QMES Document Hierarchy)
      </h6>
      <small class="text-muted">กำหนดตัวย่อ รหัสรูปแบบอัตโนมัติ และผู้อนุมัติขั้นสุดท้ายตามระดับเอกสาร</small>
    </div>
    <span class="badge bg-label-primary px-3 py-1">ISO 9001 / IATF 16949 Standard</span>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead style="background-color: #f8f7fa;">
        <tr class="text-muted text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.8px;">
          <th class="ps-4 py-3" style="width: 14%;">ระดับชั้น (Level)</th>
          <th class="py-3" style="width: 12%;">รหัสย่อ</th>
          <th class="py-3" style="width: 26%;">ชื่อประเภทเอกสาร (Document Type)</th>
          <th class="py-3" style="width: 18%;">รูปแบบรหัสเอกสาร</th>
          <th class="py-3" style="width: 14%;">รอบทบทวน</th>
          <th class="text-center py-3" style="width: 8%;">จำนวน</th>
          <th class="text-center pe-4 py-3" style="width: 8%;">จัดการ</th>
        </tr>
      </thead>
      <tbody>
        @php
          $docTypes = [
            [
              'level' => 'Level 1',
              'level_badge' => 'bg-label-danger text-danger',
              'code' => 'QM',
              'name_th' => 'คู่มือคุณภาพ (Quality Manual)',
              'name_en' => 'Quality Management Manual',
              'format' => 'QM-XXX',
              'cycle' => 'ทุก 1 ปี',
              'approver' => 'MD (กรรมการผู้จัดการ)',
              'count' => 2,
              'status' => 'active'
            ],
            [
              'level' => 'Level 2',
              'level_badge' => 'bg-label-primary text-primary',
              'code' => 'SOP',
              'name_th' => 'ระเบียบปฏิบัติการ (Standard Procedure)',
              'name_en' => 'Standard Operating Procedure',
              'format' => 'SOP-[DEPT]-XXX',
              'cycle' => 'ทุก 1 ปี',
              'approver' => 'QMR / Dept Head',
              'count' => 28,
              'status' => 'active'
            ],
            [
              'level' => 'Level 3',
              'level_badge' => 'bg-label-info text-info',
              'code' => 'WI',
              'name_th' => 'วิธีการปฏิบัติงาน (Work Instruction)',
              'name_en' => 'Work Instruction & Inspection',
              'format' => 'WI-[DEPT]-XXX',
              'cycle' => 'ทุก 1 ปี',
              'approver' => 'Dept Head / Section Head',
              'count' => 44,
              'status' => 'active'
            ],
            [
              'level' => 'Level 4',
              'level_badge' => 'bg-label-warning text-warning',
              'code' => 'SD',
              'name_th' => 'เอกสารมาตรฐานและสเปก (Standard/Spec)',
              'name_en' => 'Standard Document & Engineering Spec',
              'format' => 'SD-[DEPT]-XXX',
              'cycle' => 'ทุก 2 ปี',
              'approver' => 'Engineering / QC Head',
              'count' => 14,
              'status' => 'active'
            ],
            [
              'level' => 'Level 4',
              'level_badge' => 'bg-label-success text-success',
              'code' => 'FM',
              'name_th' => 'แบบฟอร์มบันทึก (Form Template)',
              'name_en' => 'Form & Record Template',
              'format' => 'FM-[DEPT]-XXX',
              'cycle' => 'ตาม SOP/WI',
              'approver' => 'Dept Head',
              'count' => 54,
              'status' => 'active'
            ],
            [
              'level' => 'External',
              'level_badge' => 'bg-label-secondary text-secondary',
              'code' => 'EXT',
              'name_th' => 'เอกสารภายนอก (External Document)',
              'name_en' => 'Customer Standards & Legal Regulations',
              'format' => 'EXT-[DEPT]-XXX',
              'cycle' => 'ติดตามไตรมาส',
              'approver' => 'DCC / Legal',
              'count' => 0,
              'status' => 'active'
            ]
          ];
        @endphp

        @foreach($docTypes as $type)
        <tr>
          <td class="ps-4">
            <span class="badge {{ $type['level_badge'] }} rounded-pill px-2.5 py-1 fw-bold text-xs">
              {{ $type['level'] }}
            </span>
          </td>
          <td>
            <span class="badge bg-label-dark font-monospace fw-bold fs-6">
              {{ $type['code'] }}
            </span>
          </td>
          <td>
            <span class="fw-semibold text-heading d-block">{{ $type['name_th'] }}</span>
            <small class="text-muted">{{ $type['name_en'] }}</small>
          </td>
          <td>
            <code class="bg-light px-2 py-1 rounded text-primary fw-semibold font-monospace small">
              {{ $type['format'] }}
            </code>
          </td>
          <td>
            <span class="badge bg-label-secondary rounded-pill px-2.5 py-1 small">
              <i class="ti tabler-calendar-time me-1"></i>{{ $type['cycle'] }}
            </span>
          </td>
          <td class="text-center">
            <span class="fw-bold text-primary fs-6">{{ $type['count'] }}</span>
            <small class="text-muted d-block text-xs">ฉบับ</small>
          </td>
          <td class="text-center pe-4">
            <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill" title="แก้ไข"
                    onclick="editDocType('{{ $type['code'] }}', '{{ $type['name_th'] }}')">
              <i class="ti tabler-edit fs-5"></i>
            </button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Modal: Add Document Type -->
<div class="modal fade" id="addDocTypeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold d-flex align-items-center">
          <span class="badge bg-label-primary p-2 rounded-2 me-2">
            <i class="ti tabler-file-plus fs-5"></i>
          </span>
          เพิ่มประเภทเอกสารใหม่
        </h5>
      </div>
      <form onsubmit="event.preventDefault(); saveNewDocType();">
        <div class="modal-body py-4">
          <div class="row g-2 mb-3">
            <div class="col-sm-6">
              <label class="form-label fw-semibold small text-muted">รหัสย่อ (Prefix Code) <span class="text-danger">*</span></label>
              <input type="text" id="newTypeCode" class="form-control text-uppercase" placeholder="เช่น SPEC, POL" required>
            </div>
            <div class="col-sm-6">
              <label class="form-label fw-semibold small text-muted">ระดับเอกสาร (Level)</label>
              <select id="newTypeLevel" class="form-select">
                <option value="Level 1">Level 1 (คู่มือ)</option>
                <option value="Level 2">Level 2 (ระเบียบปฏิบัติ)</option>
                <option value="Level 3" selected>Level 3 (วิธีปฏิบัติงาน)</option>
                <option value="Level 4">Level 4 (แบบฟอร์ม/มาตรฐาน)</option>
                <option value="External">External (ภายนอก)</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">ชื่อประเภทเอกสารภาษาไทย <span class="text-danger">*</span></label>
            <input type="text" id="newTypeNameTh" class="form-control" placeholder="เช่น เอกสารข้อกำหนดทางเทคนิค" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">รูปแบบรหัสเอกสาร (Numbering Format)</label>
            <input type="text" id="newTypeFormat" class="form-control" placeholder="เช่น SPEC-[DEPT]-XXX">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">รอบทบทวนเอกสาร</label>
            <select id="newTypeCycle" class="form-select">
              <option value="ทุก 1 ปี">ทุก 1 ปี (ตามข้อกำหนด IATF 16949)</option>
              <option value="ทุก 2 ปี">ทุก 2 ปี</option>
              <option value="ทุก 3 ปี">ทุก 3 ปี</option>
              <option value="เมื่อมีการปรับปรุง">เมื่อมีการปรับปรุง (Forms)</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-top py-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-primary btn-sm px-4" style="background-color: #7367f0;">
            <i class="ti tabler-check me-1"></i>บันทึกประเภทเอกสาร
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
function editDocType(code, name) {
  alert(`แก้ไขประเภทเอกสาร: ${code} - ${name}`);
}

function saveNewDocType() {
  const code = document.getElementById('newTypeCode').value.toUpperCase();
  const name = document.getElementById('newTypeNameTh').value;

  const modal = bootstrap.Modal.getInstance(document.getElementById('addDocTypeModal'));
  if (modal) modal.hide();

  alert(`บันทึกประเภทเอกสารใหม่ ${code} - ${name} สำเร็จ`);
  location.reload();
}
</script>
@endsection
