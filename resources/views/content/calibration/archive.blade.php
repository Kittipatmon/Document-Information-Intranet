@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')

@section('title', 'แฟ้มประวัติยกเลิกใช้งาน (Cancelled Equipment Archive)')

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
  .archive-badge {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
    font-size: 0.8rem;
    font-weight: 500;
    padding: 0.45rem 1rem;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
  }
</style>
@endsection

@section('content')
{{-- Breadcrumb Navigation --}}
@include('content.calibration.partials.breadcrumb', [
  'active' => 'แฟ้มประวัติยกเลิกใช้งาน (Archive)'
])

{{-- Header Card --}}
<div class="header-card mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title">
        <span class="avatar avatar-sm bg-danger rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="ti tabler-archive fs-5"></i>
        </span>
        แฟ้มประวัติยกเลิกใช้งาน (Cancelled Equipment Archive)
      </h4>
      <div class="page-sub-title">
        คลังจัดเก็บข้อมูลและประวัติเครื่องมือวัดที่ผ่านการอนุมัติปลดระวาง ชำรุด หรือยกเลิกการใช้งานแล้ว
      </div>
    </div>
    <div>
      <span class="archive-badge">
        <i class="ti tabler-archive fs-6"></i>
        <span>ปลดระวางแล้ว 1 รายการ</span>
      </span>
    </div>
  </div>
</div>

{{-- Archived Equipment Table --}}
<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>รหัสเครื่องมือเดิม</th>
          <th>ชื่อเครื่องมือ / ยี่ห้อ / รุ่น</th>
          <th>Serial No.</th>
          <th>แผนกเดิมที่ถือครอง</th>
          <th>วันที่ปลดระวาง/ยกเลิก</th>
          <th>สาเหตุการยกเลิก</th>
          <th>ผู้อนุมัติยกเลิก</th>
          <th class="text-center">ประวัติย้อนหลัง</th>
        </tr>
      </thead>
      <tbody>
        @if(!empty($archivedItems))
          @foreach($archivedItems as $arc)
            <tr>
              <td><span class="fw-bold text-danger">{{ $arc['equipment_id'] }}</span></td>
              <td>
                <div class="fw-bold">{{ $arc['equipment_name'] }}</div>
                <small class="text-muted">{{ $arc['brand'] ?? '-' }}</small>
              </td>
              <td><code>{{ $arc['serial_number'] ?? '-' }}</code></td>
              <td>{{ $arc['department'] ?? '-' }}</td>
              <td>{{ $arc['decommission_date'] ?? '-' }}</td>
              <td><span class="text-danger fw-semibold">{{ $arc['cancel_reason'] }}</span></td>
              <td>{{ $arc['approved_by'] }}</td>
              <td class="text-center">
                <a href="{{ route('calibration-history') }}" class="btn btn-sm btn-outline-secondary">
                  <i class="ti tabler-book-2 me-1"></i> ดูประวัติเดิม
                </a>
              </td>
            </tr>
          @endforeach
        @endif
        <tr>
          <td><span class="fw-bold text-danger">EQ-QC-014</span></td>
          <td>
            <div class="fw-bold">Micrometer 0-25mm</div>
            <small class="text-muted">Mitutoyo 103-137</small>
          </td>
          <td><code>SN-MC-04918</code></td>
          <td>Tooling Dept</td>
          <td>12 ต.ค. 2026</td>
          <td><span class="text-danger">แกนหมุนคดงอ ชำรุดไม่คุ้มค่าซ่อมแซม</span></td>
          <td>ผู้จัดการฝ่ายควบคุมคุณภาพ (QA Manager)</td>
          <td class="text-center">
            <a href="{{ route('calibration-history') }}" class="btn btn-sm btn-outline-secondary">
              <i class="ti tabler-book-2 me-1"></i> ดูประวัติเดิม
            </a>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
