@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'ประวัติการ Login ย้อนหลัง - Document Information Intranet')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
  <ol class="breadcrumb mb-2 text-muted small">
    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-muted">หน้าหลัก</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin-microsoft365') }}" class="text-muted">จัดการ Microsoft 365</a></li>
    <li class="breadcrumb-item active text-primary fw-semibold">ประวัติการ Login ย้อนหลัง</li>
  </ol>
</nav>

<!-- Header Card matching Calibration Archive design -->
<div class="header-card mb-4" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.1rem 1.4rem; box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title" style="font-size: 1.15rem; font-weight: 700; color: #2f2b3d; letter-spacing: -0.2px;">
        <span class="avatar avatar-sm bg-primary rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="ti tabler-history fs-5"></i>
        </span>
        <span>ประวัติการ Login ย้อนหลัง (Login Audit Trail &amp; Access Log)</span>
      </h4>
      <div class="page-sub-title text-muted" style="font-size: 0.78rem; color: #82868b; margin-left: 2.35rem;">
        บันทึกประวัติและตรวจสอบกิจกรรมการเข้าสู่ระบบทั้งหมด ทั้งผ่าน Microsoft 365 และรหัสผ่านภายในองค์กร
      </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span class="header-badge" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 0.8rem; font-weight: 500; padding: 0.45rem 1rem; border-radius: 20px; display: inline-flex; align-items: center; gap: 0.35rem;">
        <i class="ti tabler-login fs-6"></i>
        <span>วันนี้ {{ number_format($loginStats['today_total'] ?? 0) }} ครั้ง</span>
      </span>

      <a href="{{ route('admin-microsoft365-export-logins', request()->query()) }}" class="btn btn-outline-secondary btn-sm">
        <i class="ti tabler-file-download me-1.5"></i>ส่งออก CSV
      </a>
      <a href="{{ route('admin-microsoft365') }}" class="btn btn-primary btn-sm">
        <i class="ti tabler-settings me-1.5"></i>ตั้งค่า M365
      </a>
    </div>
  </div>
</div>

<!-- KPI Summary Cards -->
<div class="row g-3 mb-4">
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md rounded-3 bg-label-primary d-flex align-items-center justify-content-center p-2 flex-shrink-0">
          <i class="ti tabler-login text-primary fs-3"></i>
        </div>
        <div class="flex-grow-1 overflow-hidden">
          <span class="text-muted small fw-semibold d-block mb-0 text-truncate">เข้าสู่ระบบวันนี้</span>
          <h4 class="mb-0 fw-bold text-dark text-truncate">{{ number_format($loginStats['today_total'] ?? 0) }} <small class="text-muted fs-6 fw-normal">ครั้ง</small></h4>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md rounded-3 bg-label-info d-flex align-items-center justify-content-center p-2 flex-shrink-0">
          <i class="ti tabler-brand-windows text-info fs-3"></i>
        </div>
        <div class="flex-grow-1 overflow-hidden">
          <span class="text-muted small fw-semibold d-block mb-0 text-truncate">ผ่าน Microsoft 365</span>
          <h4 class="mb-0 fw-bold text-info text-truncate">{{ number_format($loginStats['m365_count'] ?? 0) }} <small class="text-muted fs-6 fw-normal">ครั้ง</small></h4>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md rounded-3 bg-label-success d-flex align-items-center justify-content-center p-2 flex-shrink-0">
          <i class="ti tabler-circle-check text-success fs-3"></i>
        </div>
        <div class="flex-grow-1 overflow-hidden">
          <span class="text-muted small fw-semibold d-block mb-0 text-truncate">เข้าสู่ระบบสำเร็จ</span>
          <h4 class="mb-0 fw-bold text-success text-truncate">{{ number_format($loginStats['success_count'] ?? count($loginLogs)) }} <small class="text-muted fs-6 fw-normal">ครั้ง</small></h4>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md rounded-3 bg-label-danger d-flex align-items-center justify-content-center p-2 flex-shrink-0">
          <i class="ti tabler-shield-x text-danger fs-3"></i>
        </div>
        <div class="flex-grow-1 overflow-hidden">
          <span class="text-muted small fw-semibold d-block mb-0 text-truncate">ล้มเหลว / ผิดพลาด</span>
          <h4 class="mb-0 fw-bold text-danger text-truncate">{{ number_format($loginStats['failed_count'] ?? 0) }} <small class="text-muted fs-6 fw-normal">ครั้ง</small></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Search & Filter Toolbar -->
<div class="card border-0 shadow-sm mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('admin-microsoft365-logins') }}" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label small fw-semibold">ค้นหาผู้ใช้งาน / รหัสพนักงาน / IP</label>
        <div class="input-group">
          <span class="input-group-text"><i class="ti tabler-search"></i></span>
          <input type="text" name="search" class="form-control" placeholder="ค้นหาชื่อ, รหัสพนักงาน, อีเมล, IP..." 
                 value="{{ $filters['search'] ?? '' }}">
        </div>
      </div>

      <div class="col-md-2">
        <label class="form-label small fw-semibold">สถานะ</label>
        <select name="status" class="form-select">
          <option value="all" {{ ($filters['status'] ?? '') === 'all' ? 'selected' : '' }}>ทั้งหมดทุกสถานะ</option>
          <option value="success" {{ ($filters['status'] ?? '') === 'success' ? 'selected' : '' }}>สำเร็จ (Success)</option>
          <option value="failed" {{ ($filters['status'] ?? '') === 'failed' ? 'selected' : '' }}>ล้มเหลว (Failed)</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label small fw-semibold">ช่องทางการ Login</label>
        <select name="method" class="form-select">
          <option value="all" {{ ($filters['method'] ?? '') === 'all' ? 'selected' : '' }}>ทั้งหมดทุกช่องทาง</option>
          <option value="microsoft_365" {{ ($filters['method'] ?? '') === 'microsoft_365' ? 'selected' : '' }}>Microsoft 365 SSO</option>
          <option value="password" {{ ($filters['method'] ?? '') === 'password' ? 'selected' : '' }}>รหัสผ่านภายใน</option>
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label small fw-semibold">วันที่</label>
        <input type="date" name="date" class="form-control" value="{{ $filters['date'] ?? '' }}">
      </div>

      <div class="col-md-1 d-flex gap-1">
        <button type="submit" class="btn btn-primary w-100" title="ค้นหา">
          <i class="ti tabler-filter"></i>
        </button>
        <a href="{{ route('admin-microsoft365-logins') }}" class="btn btn-outline-secondary" title="ล้างค่า">
          <i class="ti tabler-rotate"></i>
        </a>
      </div>
    </form>
  </div>
</div>

<!-- Table Card -->
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h5 class="card-title mb-0 fw-bold">
        <i class="ti tabler-list-details text-primary me-2"></i>รายการบันทึกการเข้าสู่ระบบ
      </h5>
      <small class="text-muted">แสดงข้อมูลแบบ Real-time พร้อมข้อมูลเบราว์เซอร์, อุปกรณ์ และ IP Address</small>
    </div>
    <span class="badge bg-label-primary py-1.5 px-3 font-monospace fs-6">
      แสดง {{ count($loginLogs) }} รายการ
    </span>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 w-100" id="loginLogsTable">
      <thead class="table-light">
        <tr>
          <th style="width: 17%;">วัน-เวลา (TIMESTAMP)</th>
          <th style="width: 22%;">ผู้ใช้งาน / รหัสพนักงาน</th>
          <th style="width: 22%;">แผนก / อีเมล</th>
          <th style="width: 14%;">ช่องทาง LOGIN</th>
          <th style="width: 13%;">IP ADDRESS</th>
          <th style="width: 12%;">สถานะ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($loginLogs as $log)
        <tr>
          <td>
            <div class="fw-semibold text-dark">{{ $log['datetime_th'] ?? $log['timestamp'] }}</div>
            <small class="text-muted" style="font-size: 0.74rem;">{{ $log['time_ago'] ?? '' }}</small>
          </td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="avatar avatar-sm flex-shrink-0">
                <span class="avatar-initial rounded-circle bg-label-primary fw-bold">
                  {{ mb_substr($log['user_name'] ?? 'U', 0, 1) }}
                </span>
              </div>
              <div class="overflow-hidden">
                <div class="fw-bold text-dark text-truncate">{{ $log['user_name'] ?? '-' }}</div>
                <small class="badge bg-label-secondary font-monospace py-0.5 px-1.5">{{ $log['emp_code'] ?? '-' }}</small>
              </div>
            </div>
          </td>
          <td>
            <div class="small fw-semibold text-dark">{{ $log['department'] ?? 'Kumwell Corp' }}</div>
            <small class="text-muted font-monospace">{{ $log['email'] ?? '-' }}</small>
          </td>
          <td>
            @if(($log['login_method'] ?? '') === 'microsoft_365')
              <span class="badge bg-label-info d-inline-flex align-items-center py-1 px-2">
                <i class="ti tabler-brand-windows me-1"></i>Microsoft 365
              </span>
            @else
              <span class="badge bg-label-secondary d-inline-flex align-items-center py-1 px-2">
                <i class="ti tabler-key me-1"></i>รหัสผ่านภายใน
              </span>
            @endif
          </td>
          <td>
            <span class="font-monospace text-dark small d-block">{{ $log['ip_address'] ?? '127.0.0.1' }}</span>
            <small class="text-muted d-block text-truncate" style="font-size: 0.72rem; max-width: 130px;" title="{{ $log['user_agent'] ?? '' }}">
              {{ $log['device_info'] ?? 'Web Browser' }}
            </small>
          </td>
          <td>
            @if(($log['status'] ?? '') === 'success')
              <span class="badge bg-label-success d-inline-flex align-items-center py-1 px-2">
                <span class="badge badge-dot bg-success me-1"></span>สำเร็จ
              </span>
            @else
              <span class="badge bg-label-danger d-inline-flex align-items-center py-1 px-2" title="{{ $log['failure_reason'] ?? '' }}">
                <span class="badge badge-dot bg-danger me-1"></span>ล้มเหลว
              </span>
              @if(!empty($log['failure_reason']))
                <small class="text-danger d-block text-truncate" style="font-size: 0.72rem; max-width: 100px;">
                  {{ $log['failure_reason'] }}
                </small>
              @endif
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center py-5 text-muted">
            <i class="ti tabler-history-off fs-1 d-block mb-2 text-secondary"></i>
            ไม่พบข้อมูลประวัติการ Login ตามเงื่อนไขที่ค้นหา
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

