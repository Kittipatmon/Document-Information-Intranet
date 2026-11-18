@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'จัดการข้อมูลโรงงานและสาขา - Document Information Intranet')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <div>
    <h4 class="fw-bold mb-1 d-flex align-items-center">
      <span class="badge bg-label-primary p-2 rounded-2 me-2">
        <i class="ti tabler-building-factory fs-4"></i>
      </span>
      จัดการข้อมูลโรงงานและสาขา (Factory & Branch Management)
    </h4>
    <p class="text-muted mb-0 small ps-1">
      บริหารจัดการสถานที่ตั้งโรงงาน ขอบเขตระบบควบคุมเอกสาร และผู้รับผิดชอบงานควบคุมเอกสาร (DCC) แต่ละสาขา
    </p>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-xs" onclick="window.print()">
      <i class="ti tabler-printer me-1"></i>พิมพ์รายงาน
    </button>
    <button class="btn btn-primary btn-sm d-flex align-items-center fw-medium shadow-sm"
            data-bs-toggle="modal" data-bs-target="#addFactoryModal"
            style="background-color: #7367f0; border-color: #7367f0;">
      <i class="ti tabler-plus me-1"></i>เพิ่มโรงงานใหม่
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
              <i class="ti tabler-building-factory-2 fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-success rounded-pill fw-semibold">Active All Sites</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">3</h3>
        <p class="text-muted mb-0 small fw-medium">โรงงานทั้งหมด (Total Plants)</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-success">
              <i class="ti tabler-certificate fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-success rounded-pill fw-semibold">Certified</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">3 ระบบ</h3>
        <p class="text-muted mb-0 small fw-medium">ISO 9001 / IATF / ISO 14001</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-info">
              <i class="ti tabler-file-text fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-info rounded-pill fw-semibold">100% ควบคุมส่วนกลาง</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">142</h3>
        <p class="text-muted mb-0 small fw-medium">เอกสารที่บังคับใช้ (Active Docs)</p>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-warning">
              <i class="ti tabler-users fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-warning rounded-pill fw-semibold">ผู้ใช้งานทั้ง 3 โรงงาน</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading">128</h3>
        <p class="text-muted mb-0 small fw-medium">พนักงานในระบบ (Total Members)</p>
      </div>
    </div>
  </div>
</div>

<!-- Factory Detailed Cards -->
<div class="row g-4 mb-4">
  @php
    $factories = [
      [
        'code' => 'FAC-01',
        'name' => 'โรงงาน 1 (ฉะเชิงเทรา - สำนักงานใหญ่)',
        'type' => 'Head Office & Plastic Injection Plant',
        'location' => 'นิคมอุตสาหกรรมเกตเวย์ซิตี้ อ.แปลงยาว จ.ฉะเชิงเทรา',
        'manager' => 'คุณสุรศักดิ์ มหาดำรงค์ (Plant Director)',
        'dcc' => 'คุณสุดาพร แสงทอง (Senior DCC Officer)',
        'standards' => ['ISO 9001:2026', 'IATF 16949:2016', 'ISO 14001:2015'],
        'docs_count' => 86,
        'depts_count' => 4,
        'users_count' => 76,
        'color' => 'primary',
        'badge' => 'Main Site'
      ],
      [
        'code' => 'FAC-02',
        'name' => 'โรงงาน 2 (ระยอง - ชิ้นส่วนยานยนต์)',
        'type' => 'Automotive Stamping & Painting Plant',
        'location' => 'นิคมอุตสาหกรรมอีสเทิร์นซีบอร์ด อ.ปลวกแดง จ.ระยอง',
        'manager' => 'คุณประเสริฐ ไชยเดช (Plant Manager)',
        'dcc' => 'คุณวิมลมาศ ศรีจันทร์ (Site DCC Officer)',
        'standards' => ['IATF 16949:2016', 'ISO 14001:2015'],
        'docs_count' => 38,
        'depts_count' => 2,
        'users_count' => 34,
        'color' => 'success',
        'badge' => 'Automotive Site'
      ],
      [
        'code' => 'FAC-03',
        'name' => 'โรงงาน 3 (ชลบุรี - คลังสินค้า & วิจัย)',
        'type' => 'R&D Center & Central Warehouse Logistics',
        'location' => 'นิคมอุตสาหกรรมอมตะซิตี้ อ.เมือง จ.ชลบุรี',
        'manager' => 'คุณกิตติศักดิ์ รัตนวิเชียร (Logistics & R&D Head)',
        'dcc' => 'คุณพรพิมล วงศ์สวัสดิ์ (Site DCC Officer)',
        'standards' => ['ISO 9001:2026', 'ISO 45001:2018'],
        'docs_count' => 18,
        'depts_count' => 2,
        'users_count' => 18,
        'color' => 'info',
        'badge' => 'R&D & Logistics'
      ]
    ];
  @endphp

  @foreach($factories as $fac)
  <div class="col-lg-4 col-md-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
        <div>
          <span class="badge bg-label-{{ $fac['color'] }} fw-bold mb-1">{{ $fac['code'] }}</span>
          <h5 class="fw-bold mb-0 text-heading fs-6">{{ $fac['name'] }}</h5>
        </div>
        <span class="badge bg-{{ $fac['color'] }} text-white small">{{ $fac['badge'] }}</span>
      </div>
      <div class="card-body py-3">
        <p class="small text-muted mb-2">
          <i class="ti tabler-map-pin me-1 text-danger"></i>{{ $fac['location'] }}
        </p>

        <div class="p-2 bg-light rounded mb-3">
          <div class="d-flex justify-content-between small mb-1">
            <span class="text-muted"><i class="ti tabler-user-check me-1 text-primary"></i>ผู้จัดการโรงงาน:</span>
            <span class="fw-semibold text-heading">{{ $fac['manager'] }}</span>
          </div>
          <div class="d-flex justify-content-between small">
            <span class="text-muted"><i class="ti tabler-id-badge me-1 text-info"></i>DCC ประจำสาขา:</span>
            <span class="fw-semibold text-heading">{{ $fac['dcc'] }}</span>
          </div>
        </div>

        <!-- Standards Badges -->
        <div class="mb-3">
          <small class="text-muted d-block mb-1 fw-semibold">มาตรฐานระบบคุณภาพที่ควบคุม:</small>
          <div class="d-flex flex-wrap gap-1">
            @foreach($fac['standards'] as $std)
              <span class="badge bg-label-dark small">{{ $std }}</span>
            @endforeach
          </div>
        </div>

        <!-- Statistics -->
        <div class="row g-2 text-center pt-2 border-top">
          <div class="col-4">
            <span class="fw-bold text-primary fs-5">{{ $fac['docs_count'] }}</span>
            <small class="text-muted d-block text-xs">เอกสาร</small>
          </div>
          <div class="col-4">
            <span class="fw-bold text-heading fs-5">{{ $fac['depts_count'] }}</span>
            <small class="text-muted d-block text-xs">แผนก</small>
          </div>
          <div class="col-4">
            <span class="fw-bold text-success fs-5">{{ $fac['users_count'] }}</span>
            <small class="text-muted d-block text-xs">ผู้ใช้งาน</small>
          </div>
        </div>
      </div>
      <div class="card-footer border-top py-2 d-flex justify-content-between align-items-center">
        <span class="badge bg-label-success small"><i class="ti tabler-circle-check me-1"></i>Active</span>
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="editFactory('{{ $fac['code'] }}', '{{ $fac['name'] }}')">
          <i class="ti tabler-edit me-1"></i>แก้ไขข้อมูล
        </button>
      </div>
    </div>
  </div>
  @endforeach
</div>

<!-- Modal: Add Factory -->
<div class="modal fade" id="addFactoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold d-flex align-items-center">
          <span class="badge bg-label-primary p-2 rounded-2 me-2">
            <i class="ti tabler-building-factory-2 fs-5"></i>
          </span>
          เพิ่มข้อมูลโรงงาน / สาขาใหม่
        </h5>
      </div>
      <form onsubmit="event.preventDefault(); saveNewFactory();">
        <div class="modal-body py-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">รหัสโรงงาน (Plant Code) <span class="text-danger">*</span></label>
            <input type="text" id="newFacCode" class="form-control text-uppercase" placeholder="เช่น FAC-04" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">ชื่อโรงงาน / สาขา <span class="text-danger">*</span></label>
            <input type="text" id="newFacName" class="form-control" placeholder="เช่น โรงงาน 4 (ปราจีนบุรี)" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small text-muted">ที่ตั้ง / นิคมอุตสาหกรรม</label>
            <textarea id="newFacLocation" class="form-control" rows="2" placeholder="ที่อยู่และรายละเอียดที่ตั้งโรงงาน"></textarea>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-sm-6">
              <label class="form-label fw-semibold small text-muted">ผู้จัดการโรงงาน (Plant Manager)</label>
              <input type="text" id="newFacManager" class="form-control" placeholder="ชื่อ-นามสกุล">
            </div>
            <div class="col-sm-6">
              <label class="form-label fw-semibold small text-muted">เจ้าหน้าที่ DCC ประจำสาขา</label>
              <input type="text" id="newFacDcc" class="form-control" placeholder="ชื่อ-นามสกุล">
            </div>
          </div>
        </div>
        <div class="modal-footer border-top py-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">ยกเลิก</button>
          <button type="submit" class="btn btn-primary btn-sm px-4" style="background-color: #7367f0;">
            <i class="ti tabler-check me-1"></i>บันทึกโรงงาน
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
function editFactory(code, name) {
  alert(`เปิดแบบฟอร์มแก้ไขข้อมูลโรงงาน: ${code} - ${name}`);
}

function saveNewFactory() {
  const code = document.getElementById('newFacCode').value.toUpperCase();
  const name = document.getElementById('newFacName').value;

  const modal = bootstrap.Modal.getInstance(document.getElementById('addFactoryModal'));
  if (modal) modal.hide();

  alert(`บันทึกข้อมูลโรงงาน ${code} - ${name} สำเร็จ`);
  location.reload();
}
</script>
@endsection
