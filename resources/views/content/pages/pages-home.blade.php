@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')

@section('title', 'Dashboard - Document Information Intranet')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/apex-charts/apex-charts.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('page-script')
@vite(['resources/assets/js/dashboards-analytics.js'])
@endsection

@section('content')
<div class="row g-4 mb-4">
  {{-- Header Greeting --}}
  <div class="col-12">
    <div class="card border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
      <div class="card-body p-4">
        <div class="row align-items-center">
          <div class="col">
            <h4 class="text-white mb-1 fw-bold">
              <i class="ti tabler-building-factory me-2"></i>
              ระบบควบคุมเอกสารสารสนเทศ
            </h4>
            <p class="text-white mb-0" style="color: rgba(255, 255, 255, 0.92) !important; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);">Document Information Intranet &mdash; ยินดีต้อนรับ, <strong class="text-white fw-bold">สมชาย มั่นคง</strong> | HA / Document Controller</p>
          </div>
          <div class="col-auto d-none d-md-block">
            <span class="badge bg-white text-primary fs-6 px-3 py-2">
              <i class="ti tabler-calendar me-1"></i>
              {{ now()->locale('th')->isoFormat('D MMMM YYYY') }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- KPI Cards --}}
<div class="row g-4 mb-4">
  <div class="col-6 col-md-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1 small">เอกสารทั้งหมด</p>
            <h3 class="fw-bold mb-0">1,250</h3>
            <small class="text-success"><i class="ti tabler-trending-up me-1"></i>+42 เดือนนี้</small>
          </div>
          <div class="avatar avatar-sm">
            <span class="avatar-initial rounded-circle bg-label-primary">
              <i class="ti tabler-files icon-md"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1 small">รออนุมัติ</p>
            <h3 class="fw-bold mb-0 text-warning">35</h3>
            <small class="text-danger"><i class="ti tabler-alert-triangle me-1"></i>5 เกินกำหนด</small>
          </div>
          <div class="avatar avatar-sm">
            <span class="avatar-initial rounded-circle bg-label-warning">
              <i class="ti tabler-clock icon-md"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1 small">รอรับทราบ</p>
            <h3 class="fw-bold mb-0 text-info">15</h3>
            <small class="text-muted">3 โรงงาน</small>
          </div>
          <div class="avatar avatar-sm">
            <span class="avatar-initial rounded-circle bg-label-info">
              <i class="ti tabler-bell icon-md"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1 small">DAR ใหม่</p>
            <h3 class="fw-bold mb-0 text-success">5</h3>
            <small class="text-muted">วันนี้</small>
          </div>
          <div class="avatar avatar-sm">
            <span class="avatar-initial rounded-circle bg-label-success">
              <i class="ti tabler-file-plus icon-md"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Website Analytics & Active Monitoring Widget (การตรวจสอบการใช้งานเว็บไซต์) --}}
@if(isset($analytics))
<div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #f8faff 0%, #ffffff 100%); border-left: 4px solid #7367f0 !important;">
  <div class="card-body p-4">
    <div class="row align-items-center g-4">
      <!-- Left: Key Active Usage Stats -->
      <div class="col-lg-5 border-lg-end">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="d-flex align-items-center gap-2">
            <div class="avatar avatar-sm rounded-circle bg-label-primary d-flex align-items-center justify-content-center">
              <i class="ti tabler-chart-pie text-primary fs-4"></i>
            </div>
            <div>
              <h5 class="fw-bold mb-0 text-dark">สถิติการใช้งานเว็บไซต์ (Website Analytics)</h5>
              <small class="text-muted">รอบเดือน {{ $analytics['current_month_label'] }}</small>
            </div>
          </div>
          <span class="badge bg-label-success small fw-bold">
            <span class="d-inline-block rounded-circle bg-success me-1" style="width:7px; height:7px;"></span>
            Online {{ $analytics['online_now_count'] }} คน
          </span>
        </div>

        <div class="row g-3">
          <div class="col-6">
            <div class="p-3 bg-white rounded-3 border">
              <span class="text-muted small d-block">อัตราการใช้งานประจำเดือน</span>
              <h3 class="fw-bold text-primary mb-0 mt-1">{{ $analytics['monthly_active_rate'] }}%</h3>
              <small class="text-success"><i class="ti tabler-trending-up me-1"></i>Active {{ $analytics['monthly_active_users'] }} / {{ $analytics['total_registered_users'] }} คน</small>
            </div>
          </div>
          <div class="col-6">
            <div class="p-3 bg-white rounded-3 border">
              <span class="text-muted small d-block">ยอดเปิดดูหน้ารวมเดือนนี้</span>
              <h3 class="fw-bold text-dark mb-0 mt-1">{{ number_format($analytics['monthly_total_views']) }}</h3>
              <small class="text-muted">เฉลี่ย {{ $analytics['monthly_active_users'] > 0 ? round($analytics['monthly_total_views'] / $analytics['monthly_active_users'], 1) : 0 }} หน้า/คน</small>
            </div>
          </div>
        </div>

        <div class="mt-3 text-start">
          <a href="{{ route('admin-analytics') }}" class="btn btn-sm btn-primary">
            <i class="ti tabler-chart-bar me-1"></i>ดูรายงานการวิเคราะห์ฉบับเต็ม &rarr;
          </a>
        </div>
      </div>

      <!-- Right: Top 3 Most Visited Pages -->
      <div class="col-lg-7">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="fw-bold text-dark small text-uppercase">
            <i class="ti tabler-flame text-danger me-1"></i>หน้าที่ใช้งานมากที่สุด (Top Visited Pages)
          </span>
          <a href="{{ route('admin-analytics') }}" class="small text-primary text-decoration-none">
            ดูทั้งหมด ({{ count($analytics['top_pages']) }})
          </a>
        </div>

        <div class="d-flex flex-column gap-2.5">
          @foreach($analytics['top_5_pages'] as $idx => $p)
            @php
              $rNum = $idx + 1;
              $badgeCls = match($rNum) {
                1 => 'bg-warning text-dark',
                2 => 'bg-secondary text-white',
                3 => 'bg-danger text-white',
                default => 'bg-light text-muted'
              };
            @endphp
            <div class="p-2.5 bg-white rounded-3 border d-flex align-items-center justify-content-between gap-3">
              <div class="d-flex align-items-center gap-2.5 min-w-0">
                <span class="badge rounded-circle p-1 {{ $badgeCls }}" style="width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.72rem;">
                  {{ $rNum }}
                </span>
                <div class="min-w-0">
                  <div class="fw-semibold text-dark text-truncate small" title="{{ $p['title'] }}">{{ $p['title'] }}</div>
                  <small class="text-muted font-monospace" style="font-size: 0.7rem;">{{ $p['path'] }}</small>
                </div>
              </div>

              <div class="d-flex align-items-center gap-3 flex-shrink-0 text-end">
                <div>
                  <span class="fw-bold text-dark font-monospace small">{{ number_format($p['total_views']) }}</span>
                  <small class="text-muted d-block" style="font-size: 0.68rem;">views</small>
                </div>
                <div style="width: 80px;">
                  <div class="d-flex justify-content-between small text-muted" style="font-size: 0.68rem;">
                    <span>{{ $p['share_percent'] }}%</span>
                  </div>
                  <div class="progress" style="height: 5px;">
                    <div class="progress-bar bg-primary" style="width: {{ $p['share_percent'] }}%;"></div>
                  </div>
                </div>
                <a href="{{ url($p['path']) }}" target="_blank" class="text-muted hover-primary" title="เปิดหน้าเว็บ">
                  <i class="ti tabler-external-link"></i>
                </a>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
@endif

<div class="row g-4 mb-4">
  {{-- Quick Menu --}}
  <div class="col-12 col-md-4">
    <div class="card h-100">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="ti tabler-layout-grid me-2 text-primary"></i>Quick Menu</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-6">
            <a href="{{ url('/dar/create') }}" class="d-block text-center p-3 rounded-3 border border-dashed text-decoration-none hover-bg" style="transition:.2s">
              <i class="ti tabler-file-plus text-primary mb-2" style="font-size:2rem"></i>
              <p class="mb-0 small fw-semibold text-body">สร้าง DAR</p>
            </a>
          </div>
          <div class="col-6">
            <a href="{{ url('/document-center/all') }}" class="d-block text-center p-3 rounded-3 border border-dashed text-decoration-none">
              <i class="ti tabler-search text-success mb-2" style="font-size:2rem"></i>
              <p class="mb-0 small fw-semibold text-body">ค้นหาเอกสาร</p>
            </a>
          </div>
          <div class="col-6">
            <a href="{{ route('front-reviewer-approval') }}" class="d-block text-center p-3 rounded-3 border border-dashed text-decoration-none">
              <i class="ti tabler-circle-check text-warning mb-2" style="font-size:2rem"></i>
              <p class="mb-0 small fw-semibold text-body">รออนุมัติ</p>
            </a>
          </div>
          <div class="col-6">
            <a href="{{ url('/distribution/pending-ack') }}" class="d-block text-center p-3 rounded-3 border border-dashed text-decoration-none">
              <i class="ti tabler-bell text-info mb-2" style="font-size:2rem"></i>
              <p class="mb-0 small fw-semibold text-body">รอรับทราบ</p>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Approval Summary --}}
  <div class="col-12 col-md-4">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="ti tabler-circle-check me-2 text-warning"></i>Approval Queue</h5>
        <a href="{{ route('front-reviewer-approval') }}" class="btn btn-sm btn-outline-primary">ดูทั้งหมด</a>
      </div>
      <div class="card-body p-0">
        <ul class="list-group list-group-flush">
          <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
            <div>
              <p class="mb-0 fw-semibold">รอ CEO อนุมัติ</p>
              <small class="text-muted">DAR-2026-00123 | Procedure</small>
            </div>
            <span class="badge bg-label-danger rounded-pill">5 รายการ</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
            <div>
              <p class="mb-0 fw-semibold">รอ QMR อนุมัติ</p>
              <small class="text-muted">Work Instruction / Procedure</small>
            </div>
            <span class="badge bg-label-warning rounded-pill">12 รายการ</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
            <div>
              <p class="mb-0 fw-semibold">รอ HA ตรวจสอบ</p>
              <small class="text-muted">DAR ใหม่ / แก้ไข</small>
            </div>
            <span class="badge bg-label-info rounded-pill">18 รายการ</span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  {{-- Acknowledgment --}}
  <div class="col-12 col-md-4">
    <div class="card h-100">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="ti tabler-chart-donut me-2 text-info"></i>Acknowledgment</h5>
      </div>
      <div class="card-body">
        <div class="text-center mb-3">
          <div class="position-relative d-inline-block">
            <svg viewBox="0 0 36 36" style="width:120px;height:120px;transform:rotate(-90deg)">
              <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#e9ecef" stroke-width="3"/>
              <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#0d6efd" stroke-width="3"
                stroke-dasharray="87.5 12.5" stroke-linecap="round"/>
            </svg>
            <div class="position-absolute top-50 start-50 translate-middle text-center">
              <h4 class="mb-0 fw-bold">87.5%</h4>
            </div>
          </div>
        </div>
        <div class="row text-center g-2">
          <div class="col-4">
            <div class="p-2 rounded-3 bg-label-success">
              <h5 class="mb-0 fw-bold text-success">105</h5>
              <small class="text-muted">รับทราบ</small>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 rounded-3 bg-label-warning">
              <h5 class="mb-0 fw-bold text-warning">15</h5>
              <small class="text-muted">รอ</small>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 rounded-3 bg-label-danger">
              <h5 class="mb-0 fw-bold text-danger">3</h5>
              <small class="text-muted">เกิน</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  {{-- Recent DAR --}}
  <div class="col-12 col-md-7">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="ti tabler-file-description me-2 text-primary"></i>DAR ล่าสุด</h5>
        <a href="{{ url('/dar/my-requests') }}" class="btn btn-sm btn-outline-primary">ดูทั้งหมด</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>DAR Number</th>
              <th>ชื่อเอกสาร</th>
              <th>ประเภท</th>
              <th>สถานะ</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><a href="{{ url('/dar/detail/1') }}" class="fw-semibold text-primary">DAR-2026-00125</a></td>
              <td>Procedure การควบคุมเอกสาร</td>
              <td><span class="badge bg-label-info">New</span></td>
              <td><span class="badge bg-warning">Pending QMR</span></td>
            </tr>
            <tr>
              <td><a href="{{ url('/dar/detail/2') }}" class="fw-semibold text-primary">DAR-2026-00124</a></td>
              <td>Work Instruction การตรวจสอบวัตถุดิบ</td>
              <td><span class="badge bg-label-warning">Revise</span></td>
              <td><span class="badge bg-success">Approved</span></td>
            </tr>
            <tr>
              <td><a href="{{ url('/dar/detail/3') }}" class="fw-semibold text-primary">DAR-2026-00123</a></td>
              <td>Form รายงานผลการตรวจสอบ</td>
              <td><span class="badge bg-label-danger">Cancel</span></td>
              <td><span class="badge bg-danger">Rejected</span></td>
            </tr>
            <tr>
              <td><a href="{{ url('/dar/detail/4') }}" class="fw-semibold text-primary">DAR-2026-00122</a></td>
              <td>Policy ความปลอดภัยสารสนเทศ</td>
              <td><span class="badge bg-label-info">New</span></td>
              <td><span class="badge bg-secondary">HA Review</span></td>
            </tr>
            <tr>
              <td><a href="{{ url('/dar/detail/5') }}" class="fw-semibold text-primary">DAR-2026-00121</a></td>
              <td>Procedure ควบคุมบันทึกคุณภาพ</td>
              <td><span class="badge bg-label-info">New</span></td>
              <td><span class="badge bg-primary">Pending CEO</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Notifications --}}
  <div class="col-12 col-md-5">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="ti tabler-bell me-2 text-warning"></i>การแจ้งเตือน</h5>
        <span class="badge bg-danger rounded-pill">8</span>
      </div>
      <div class="card-body p-0">
        <ul class="list-group list-group-flush">
          <li class="list-group-item px-4 py-3 border-start border-4 border-warning">
            <div class="d-flex align-items-start gap-2">
              <span class="badge bg-warning p-2 mt-1"><i class="ti tabler-clock"></i></span>
              <div>
                <p class="mb-0 fw-semibold small">มีเอกสารรออนุมัติ</p>
                <p class="mb-0 small text-muted">DAR-2026-00125 | Procedure การควบคุมเอกสาร</p>
                <small class="text-muted">10 นาทีที่แล้ว</small>
              </div>
            </div>
          </li>
          <li class="list-group-item px-4 py-3 border-start border-4 border-info">
            <div class="d-flex align-items-start gap-2">
              <span class="badge bg-info p-2 mt-1"><i class="ti tabler-send"></i></span>
              <div>
                <p class="mb-0 fw-semibold small">มีเอกสารรอรับทราบ</p>
                <p class="mb-0 small text-muted">QMES-DC-001 v2.0 | แจกจ่ายให้แผนก QC</p>
                <small class="text-muted">1 ชั่วโมงที่แล้ว</small>
              </div>
            </div>
          </li>
          <li class="list-group-item px-4 py-3 border-start border-4 border-success">
            <div class="d-flex align-items-start gap-2">
              <span class="badge bg-success p-2 mt-1"><i class="ti tabler-check"></i></span>
              <div>
                <p class="mb-0 fw-semibold small">CEO อนุมัติเอกสารแล้ว</p>
                <p class="mb-0 small text-muted">DAR-2026-00120 ผ่านการอนุมัติ</p>
                <small class="text-muted">3 ชั่วโมงที่แล้ว</small>
              </div>
            </div>
          </li>
          <li class="list-group-item px-4 py-3 border-start border-4 border-danger">
            <div class="d-flex align-items-start gap-2">
              <span class="badge bg-danger p-2 mt-1"><i class="ti tabler-arrow-back-up"></i></span>
              <div>
                <p class="mb-0 fw-semibold small">เอกสารถูกส่งกลับแก้ไข</p>
                <p class="mb-0 small text-muted">DAR-2026-00118 | QMR ขอให้แก้ไขเพิ่มเติม</p>
                <small class="text-muted">เมื่อวาน</small>
              </div>
            </div>
          </li>
          <li class="list-group-item px-4 py-3 border-start border-4 border-primary">
            <div class="d-flex align-items-start gap-2">
              <span class="badge bg-primary p-2 mt-1"><i class="ti tabler-file-upload"></i></span>
              <div>
                <p class="mb-0 fw-semibold small">เอกสาร Version ใหม่</p>
                <p class="mb-0 small text-muted">QMES-WI-005 v3.0 มีผลบังคับใช้แล้ว</p>
                <small class="text-muted">เมื่อวาน</small>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

{{-- KPI Before/After --}}
<div class="row g-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="ti tabler-chart-bar me-2 text-success"></i>KPI เปรียบเทียบ Before / After การใช้ระบบ</h5>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead class="table-dark">
            <tr>
              <th>กระบวนการ</th>
              <th class="text-center text-danger">Before (เดิม)</th>
              <th class="text-center text-success">Target After (ระบบใหม่)</th>
              <th class="text-center">การลดลง</th>
            </tr>
          </thead>
          <tbody>
            @php
              $kpis = [
                ['DAR Process',            '1–3 วัน',   'Digital / ทันที', '99%'],
                ['ส่งเอกสารระหว่างโรงงาน', '1–5 วัน',   'Online ทันที',    '99%'],
                ['Approval',               '15–60 วัน', '7–10 วัน',        '85%'],
                ['Tracking สถานะ',         '1–2 วัน',   '< 1 นาที',        '99%'],
                ['ออก QMES Code',          '1–5 วัน',   '1–2 นาที',        '99%'],
                ['Distribution',           '1–2 วัน',   '2–3 นาที',        '99%'],
                ['Version Control',        '1–7 วัน',   '< 1 นาที',        '99%'],
                ['Audit Search',           '1–2 วัน',   '< 1 นาที',        '99%'],
              ];
            @endphp
            @foreach ($kpis as $kpi)
            <tr>
              <td class="fw-semibold">{{ $kpi[0] }}</td>
              <td class="text-center text-danger">{{ $kpi[1] }}</td>
              <td class="text-center text-success fw-semibold">{{ $kpi[2] }}</td>
              <td class="text-center">
                <span class="badge bg-success rounded-pill">▼ {{ $kpi[3] }}</span>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
