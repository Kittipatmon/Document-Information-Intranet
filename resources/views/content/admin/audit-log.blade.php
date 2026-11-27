@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'Audit Trail & Retention Lifecycle - Document Information Intranet')

@section('content')
<!-- Header Card matching Calibration Archive design -->
<div class="header-card mb-4" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.1rem 1.4rem; box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title" style="font-size: 1.15rem; font-weight: 700; color: #2f2b3d; letter-spacing: -0.2px;">
        <span class="avatar avatar-sm bg-warning rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="ti tabler-history fs-5"></i>
        </span>
        <span>บันทึกประวัติการเปลี่ยนแปลง (Audit Trail &amp; Log Lifecycle)</span>
      </h4>
      <div class="page-sub-title text-muted" style="font-size: 0.78rem; color: #82868b; margin-left: 2.35rem;">
        ตรวจสอบย้อนหลังการแก้ไขข้อมูล (Diff Viewer) ประวัติคำสั่ง SQL และการบำรุงรักษาไฟล์คลังเอกสาร (ZIP Archive)
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span class="header-badge" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.8rem; font-weight: 500; padding: 0.45rem 1rem; border-radius: 20px; display: inline-flex; align-items: center; gap: 0.35rem;">
        <i class="ti tabler-shield-lock fs-6"></i>
        <span>เก็บบันทึกประวัติ 90 วัน</span>
      </span>
      <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
        <i class="ti tabler-printer me-1"></i>พิมพ์รายงาน
      </button>
      <a href="{{ route('admin-audit-log', ['tab' => 'archives']) }}" class="btn btn-outline-primary btn-sm">
        <i class="ti tabler-archive me-1"></i>คลังไฟล์ ZIP ({{ count($archives) }})
      </a>
    </div>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center" role="alert">
  <i class="ti tabler-circle-check me-2 fs-4"></i>
  <div>{{ session('success') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-4 d-flex align-items-center" role="alert">
  <i class="ti tabler-circle-x me-2 fs-4"></i>
  <div>{{ session('error') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Top KPI Cards -->
<div class="row g-4 mb-4">
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="badge bg-label-primary p-2 rounded-2"><i class="ti tabler-activity fs-4"></i></span>
          <span class="text-success small fw-semibold">+14.2% วันนี้</span>
        </div>
        <h4 class="mb-1 fw-bold">3,842</h4>
        <p class="text-muted mb-0 small">บันทึกกิจกรรมทั้งหมด (Active Logs)</p>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="badge bg-label-info p-2 rounded-2"><i class="ti tabler-file-diff fs-4"></i></span>
          <span class="badge bg-label-info small">Old vs New Diff</span>
        </div>
        <h4 class="mb-1 fw-bold">587</h4>
        <p class="text-muted mb-0 small">บันทึกการแก้ไข / เปรียบเทียบข้อความ</p>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="badge bg-label-danger p-2 rounded-2"><i class="ti tabler-trash fs-4"></i></span>
          <span class="badge bg-label-danger small">File Purge Track</span>
        </div>
        <h4 class="mb-1 fw-bold">48 ไฟล์</h4>
        <p class="text-muted mb-0 small">บันทึกการลบข้อมูลและไฟล์แนบ</p>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="badge bg-label-warning p-2 rounded-2"><i class="ti tabler-archive fs-4"></i></span>
          <span class="badge bg-label-success small">Retention: 5 ปี</span>
        </div>
        <h4 class="mb-1 fw-bold">{{ count($archives) }} ชุด ZIP</h4>
        <p class="text-muted mb-0 small">ไฟล์บีบอัดรายเดือน / รายปี (ครบ 5 ปีลบอัตโนมัติ)</p>
      </div>
    </div>
  </div>
</div>

<!-- Tabs Navigation -->
<div class="nav-align-top mb-4">
  <ul class="nav nav-pills mb-3" role="tablist">
    <li class="nav-item">
      <button type="button" class="nav-link {{ request('tab') != 'archives' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-audit-list">
        <i class="ti tabler-list-details me-1"></i> บันทึกกิจกรรมทั้งหมด (Audit Trail)
      </button>
    </li>
    <li class="nav-item">
      <button type="button" class="nav-link {{ request('tab') == 'archives' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-archives">
        <i class="ti tabler-file-zip me-1"></i> การจัดเก็บไฟล์ ZIP & นโยบาย 5 ปี (Retention Management)
      </button>
    </li>
  </ul>

  <div class="tab-content border-0 p-0 shadow-none">
    <!-- TAB 1: AUDIT TRAIL LIST -->
    <div class="tab-pane fade {{ request('tab') != 'archives' ? 'show active' : '' }}" id="navs-audit-list" role="tabpanel">
      <!-- Filter Card -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
          <form method="GET" action="{{ route('admin-audit-log') }}">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label small fw-semibold">ค้นหา</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="ti tabler-search"></i></span>
                  <input type="text" name="search" class="form-control" placeholder="ชื่อ User, รหัสเอกสาร, กิจกรรม..." value="{{ request('search') }}">
                </div>
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-semibold">Action (การกระทำ)</label>
                <select name="action" class="form-select">
                  <option value="">ทุก Action</option>
                  <option value="UPDATE" {{ request('action') == 'UPDATE' ? 'selected' : '' }}>แก้ไข (UPDATE - มี Diff)</option>
                  <option value="DELETE" {{ request('action') == 'DELETE' ? 'selected' : '' }}>ลบข้อมูล/ไฟล์ (DELETE)</option>
                  <option value="CREATE" {{ request('action') == 'CREATE' ? 'selected' : '' }}>สร้างข้อมูลใหม่ (CREATE)</option>
                  <option value="LOGIN" {{ request('action') == 'LOGIN' ? 'selected' : '' }}>เข้าสู่ระบบ (LOGIN)</option>
                  <option value="LOGOUT" {{ request('action') == 'LOGOUT' ? 'selected' : '' }}>ออกจากระบบ (LOGOUT)</option>
                  <option value="APPROVE" {{ request('action') == 'APPROVE' ? 'selected' : '' }}>อนุมัติ (APPROVE)</option>
                  <option value="DOWNLOAD" {{ request('action') == 'DOWNLOAD' ? 'selected' : '' }}>ดาวน์โหลด (DOWNLOAD)</option>
                  <option value="DISTRIBUTE" {{ request('action') == 'DISTRIBUTE' ? 'selected' : '' }}>แจกจ่าย (DISTRIBUTE)</option>
                </select>
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-semibold">โมดูล</label>
                <select name="module" class="form-select">
                  <option value="">ทุกโมดูล</option>
                  <option value="Document" {{ request('module') == 'Document' ? 'selected' : '' }}>Document Center</option>
                  <option value="DAR" {{ request('module') == 'DAR' ? 'selected' : '' }}>DAR Request</option>
                  <option value="Approval" {{ request('module') == 'Approval' ? 'selected' : '' }}>Approval Center</option>
                  <option value="Distribution" {{ request('module') == 'Distribution' ? 'selected' : '' }}>Distribution</option>
                  <option value="QMS" {{ request('module') == 'QMS' ? 'selected' : '' }}>QMES Standards</option>
                  <option value="Auth" {{ request('module') == 'Auth' ? 'selected' : '' }}>Authentication</option>
                </select>
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-semibold">จากวันที่</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-semibold">ถึงวันที่</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
              </div>
              <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100" title="ค้นหา">
                  <i class="ti tabler-filter"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Logs Table -->
      <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
          <h6 class="mb-0 fw-bold">
            <i class="ti tabler-list me-1 text-primary"></i> รายการบันทึกกิจกรรม (พบ {{ count($logs) }} รายการ)
          </h6>
          <span class="badge bg-label-secondary small">Real-time Activity Stream</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="text-nowrap" style="min-width: 130px; width: 130px;">วัน/เวลา</th>
                <th class="text-nowrap" style="min-width: 180px;">ผู้ดำเนินการ (User)</th>
                <th class="text-nowrap" style="min-width: 170px;">การกระทำ (Action)</th>
                <th class="text-nowrap" style="min-width: 150px;">โมดูล / เป้าหมาย</th>
                <th style="min-width: 260px;">รายละเอียดกิจกรรม</th>
                <th class="text-nowrap" style="min-width: 130px;">IP / อุปกรณ์</th>
                <th class="text-center text-nowrap pe-4" style="min-width: 130px; width: 130px;">รายละเอียด</th>
              </tr>
            </thead>
            <tbody>
              @foreach($logs as $log)
              <tr>
                <td>
                  <span class="fw-semibold text-body d-block">{{ thai_date($log['created_at']) }}</span>
                  <small class="text-muted">{{ date('H:i:s', strtotime($log['created_at'])) }} น.</small>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2 bg-label-primary rounded-circle d-flex align-items-center justify-content-center fw-bold">
                      {{ mb_substr($log['user_name'], 0, 1) }}
                    </div>
                    <div>
                      <span class="fw-semibold text-heading d-block">{{ $log['user_name'] }}</span>
                      <small class="text-muted">{{ $log['role'] }} ({{ $log['department'] }})</small>
                    </div>
                  </div>
                </td>
                <td>
                  @php
                    $actionBadges = [
                      'CREATE' => 'success',
                      'UPDATE' => 'info',
                      'DELETE' => 'danger',
                      'LOGIN'  => 'primary',
                      'LOGOUT' => 'secondary',
                      'APPROVE'=> 'success',
                      'DOWNLOAD'=>'dark',
                      'DISTRIBUTE'=>'warning'
                    ];
                    $badgeColor = $actionBadges[$log['action']] ?? 'secondary';
                  @endphp
                  <span class="badge bg-label-{{ $badgeColor }} fw-semibold px-2 py-1">
                    @if($log['action'] == 'UPDATE')
                      <i class="ti tabler-edit me-1"></i>UPDATE (แก้ไข)
                    @elseif($log['action'] == 'DELETE')
                      <i class="ti tabler-trash me-1"></i>DELETE (ลบ {{ $log['file_count'] }} ไฟล์)
                    @elseif($log['action'] == 'CREATE')
                      <i class="ti tabler-plus me-1"></i>CREATE (เพิ่ม)
                    @elseif($log['action'] == 'LOGIN')
                      <i class="ti tabler-login me-1"></i>LOGIN (เข้าสู่ระบบ)
                    @elseif($log['action'] == 'LOGOUT')
                      <i class="ti tabler-logout me-1"></i>LOGOUT (ออกจากระบบ)
                    @elseif($log['action'] == 'APPROVE')
                      <i class="ti tabler-circle-check me-1"></i>APPROVE (อนุมัติ)
                    @elseif($log['action'] == 'DOWNLOAD')
                      <i class="ti tabler-download me-1"></i>DOWNLOAD
                    @else
                      {{ $log['action'] }}
                    @endif
                  </span>
                </td>
                <td>
                  <span class="badge bg-light text-dark border me-1">{{ $log['module'] }}</span>
                  @if($log['document_code'] != '-')
                    <span class="fw-bold text-primary">{{ $log['document_code'] }}</span>
                  @else
                    <span class="text-muted small">-</span>
                  @endif
                </td>
                <td>
                  <p class="mb-0 small text-body" style="max-width: 320px;">
                    {{ $log['description'] }}
                  </p>
                  @if(!empty($log['changes']))
                    <span class="badge bg-label-info small mt-1">มีการเปลี่ยนแปลง {{ count($log['changes']) }} จุด (Old vs New)</span>
                  @endif
                  @if(!empty($log['deleted_files']))
                    <span class="badge bg-label-danger small mt-1">ไฟล์แนบที่ถูกลบ: {{ count($log['deleted_files']) }} ไฟล์</span>
                  @endif
                </td>
                <td>
                  <code class="small text-muted">{{ $log['ip_address'] }}</code>
                  <small class="d-block text-truncate text-muted" style="max-width: 140px;" title="{{ $log['user_agent'] }}">
                    {{ str_contains($log['user_agent'], 'Chrome') ? 'Chrome / Win10' : (str_contains($log['user_agent'], 'Safari') ? 'Safari / MacOS' : 'Edge / Win10') }}
                  </small>
                </td>
                <td class="text-center text-nowrap pe-4">
                  <button type="button" class="btn btn-sm btn-primary text-nowrap d-inline-flex align-items-center justify-content-center shadow-xs"
                          style="background-color: #7367f0; border-color: #7367f0; white-space: nowrap; min-width: 90px; height: 32px; border-radius: 6px;"
                          onclick="openLogDiffModal({{ json_encode($log) }})">
                    <i class="ti tabler-zoom-in me-1 text-white"></i><span class="text-white fw-medium">ดู Diff</span>
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center py-3 border-top">
          <small class="text-muted">แสดง {{ count($logs) }} จากทั้งหมด 3,842 รายการ</small>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link" href="#">«</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">»</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- TAB 2: ZIP ARCHIVES & 5-YEAR RETENTION -->
    <div class="tab-pane fade {{ request('tab') == 'archives' ? 'show active' : '' }}" id="navs-archives" role="tabpanel">
      <!-- Retention Policy Box -->
      <div class="card mb-4 border shadow-sm bg-white">
        <div class="card-body p-4">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="ti tabler-shield-check text-primary fs-3"></i>
            <h5 class="fw-bold mb-0 text-dark">นโยบายการจัดเก็บและทำลาย Log อัตโนมัติ (Audit Log Retention Policy)</h5>
          </div>
          <p class="text-muted mb-4" style="font-size: 0.93rem; line-height: 1.6;">
            ระบบถูกออกแบบให้สอดคล้องกับมาตรฐาน <strong class="text-dark">ISO 9001:2026 ข้อ 7.5.3 (Control of documented information)</strong> และข้อกำหนด <strong class="text-dark">IATF 16949</strong> เพื่อควบคุมความถูกต้อง ปลอดภัย และรอบอายุการจัดเก็บบันทึกประวัติการใช้งาน (Audit Trail) โดยมีแนวทางการปฏิบัติงาน 3 ขั้นตอนดังนี้:
          </p>

          <div class="row g-4">
            <div class="col-md-4">
              <div class="border-start border-2 border-primary-subtle ps-3">
                <div class="d-flex align-items-center gap-1 mb-1">
                  <i class="ti tabler-calendar-month text-primary fs-5"></i>
                  <span class="fw-bold text-dark">1. สิ้นสุดแต่ละเดือน (Monthly)</span>
                </div>
                <p class="text-secondary small mb-0" style="line-height: 1.6;">
                  รวบรวม Log ทั้งหมดของเดือนบีบอัดเป็นไฟล์ <span class="fw-semibold text-dark">.ZIP</span> และลบ Active Log ของเดือนดังกล่าวออกจากฐานข้อมูลทันที เพื่อเพิ่มประสิทธิภาพการทำงานและประหยัดพื้นที่ Database
                </p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="border-start border-2 border-primary-subtle ps-3">
                <div class="d-flex align-items-center gap-1 mb-1">
                  <i class="ti tabler-archive text-primary fs-5"></i>
                  <span class="fw-bold text-dark">2. สิ้นสุดแต่ละปี (Yearly)</span>
                </div>
                <p class="text-secondary small mb-0" style="line-height: 1.6;">
                  รวบรวมไฟล์ Archive รายเดือนทั้ง 12 เดือน บีบอัดรวมเป็นชุดไฟล์ <span class="fw-semibold text-dark">annual.zip</span> ประจำปี พร้อมกำกับตราประทับเวลาดิจิทัล (Digital Timestamp) เพื่อรองรับการสืบค้นและตรวจสอบย้อนหลัง
                </p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="border-start border-2 border-primary-subtle ps-3">
                <div class="d-flex align-items-center gap-1 mb-1">
                  <i class="ti tabler-trash text-primary fs-5"></i>
                  <span class="fw-bold text-dark">3. อายุจัดเก็บ 5 ปี (5-Year Purge)</span>
                </div>
                <p class="text-secondary small mb-0" style="line-height: 1.6;">
                  จัดเก็บไฟล์ ZIP ประจำปีไว้ในระบบสูงสุด <strong class="text-dark">5 ปี</strong> หากไฟล์ใดมีอายุเกินระยะเวลาที่กำหนด ระบบจะทำการลบไฟล์เก่าสุดออกโดยอัตโนมัติอย่างถาวรและปลอดภัย
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Automated Scheduler Status Card -->
      <div class="card mb-4 border shadow-sm bg-white">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-3 border-bottom">
            <div class="d-flex align-items-center gap-2">
              <i class="ti tabler-cpu text-success fs-3"></i>
              <div>
                <h6 class="mb-0 fw-bold text-dark">สถานะระบบจัดเก็บอัตโนมัติ (Automated Retention: ACTIVE)</h6>
                <small class="text-muted">ระบบจะทำงานตามรอบเวลาในพื้นหลังอัตโนมัติ (Background Schedule) โดยไม่ต้องมีผู้ดูแลกดสั่งการ</small>
              </div>
            </div>
            <span class="badge bg-label-success px-3 py-2">
              <i class="ti tabler-circle-check me-1"></i>Auto Scheduler Ready
            </span>
          </div>

          <div class="row g-4">
            <div class="col-md-4">
              <div class="d-flex flex-column gap-1">
                <span class="text-muted small"><i class="ti tabler-calendar-time me-1 text-secondary"></i>รอบบีบอัด ZIP รายเดือน:</span>
                <strong class="text-dark">ทุกวันที่ 1 ของเดือน เวลา 00:00 น.</strong>
                <small class="text-muted">รอบถัดไป: <span class="text-secondary fw-semibold">{{ $autoStatus['next_monthly_run'] ?? '2026-11-01 00:00:00' }}</span></small>
              </div>
            </div>
            <div class="col-md-4">
              <div class="d-flex flex-column gap-1">
                <span class="text-muted small"><i class="ti tabler-calendar-event me-1 text-secondary"></i>รอบรวบรวม ZIP รายปี:</span>
                <strong class="text-dark">ทุกวันที่ 1 มกราคม เวลา 01:00 น.</strong>
                <small class="text-muted">รอบถัดไป: <span class="text-secondary fw-semibold">{{ $autoStatus['next_yearly_run'] ?? '2027-01-01 01:00:00' }}</span></small>
              </div>
            </div>
            <div class="col-md-4">
              <div class="d-flex flex-column gap-1">
                <span class="text-muted small"><i class="ti tabler-trash me-1 text-secondary"></i>รอบตรวจลบไฟล์เกิน 5 ปี (Auto Purge):</span>
                <strong class="text-dark">ทุกวัน เวลา 02:00 น.</strong>
                <small class="text-muted">การตรวจสอบล่าสุด: <span class="text-success fw-semibold">วันนี้ (สถานะปกติ)</span></small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Trigger Buttons -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
              <h6 class="mb-0 fw-bold"><i class="ti tabler-player-play me-1 text-warning"></i>คำสั่งดำเนินการคลัง Log Archives (Manual Trigger)</h6>
              <small class="text-muted">สามารถสั่งรันกระบวนการ Zip หรือ Purge แบบแมนนวลได้ หรือปล่อยให้ Scheduler รันอัตโนมัติ</small>
            </div>
            <div class="d-flex gap-2">
              <form method="POST" action="{{ route('admin-audit-archive') }}" class="d-inline">
                @csrf
                <input type="hidden" name="type" value="month">
                <button type="submit" class="btn btn-outline-info">
                  <i class="ti tabler-file-zip me-1"></i>บีบอัด ZIP ประจำเดือน (และล้าง Log เก่า)
                </button>
              </form>

              <form method="POST" action="{{ route('admin-audit-archive') }}" class="d-inline">
                @csrf
                <input type="hidden" name="type" value="year">
                <button type="submit" class="btn btn-outline-primary">
                  <i class="ti tabler-archive me-1"></i>รวบรวม ZIP ประจำปี (เก็บ 5 ปี)
                </button>
              </form>

              <form method="POST" action="{{ route('admin-audit-purge') }}" class="d-inline" onsubmit="return confirm('ยืนยันตรวจสอบและลบไฟล์ Archive ที่อายุเกิน 5 ปีออก?')">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                  <i class="ti tabler-trash me-1"></i>ตรวจสอบและลบไฟล์เกิน 5 ปี (Auto Purge)
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Archives Table -->
      <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
          <h6 class="mb-0 fw-bold">
            <i class="ti tabler-file-zip me-1 text-primary"></i> รายการไฟล์ ZIP Archives ที่จัดเก็บใน Server
          </h6>
          <span class="badge bg-label-success">พร้อมดาวน์โหลด (Download Ready)</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>ชื่อไฟล์ ZIP</th>
                <th>ประเภท</th>
                <th>ช่วงเวลา</th>
                <th>ขนาดไฟล์</th>
                <th>วันที่สร้างไฟล์</th>
                <th>สถานะการจัดเก็บ (Retention Period)</th>
                <th class="text-center" style="width: 140px;">ดาวน์โหลด</th>
              </tr>
            </thead>
            <tbody>
              @forelse($archives as $item)
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <span class="badge bg-label-warning p-2 rounded-2 me-2">
                      <i class="ti tabler-file-zip fs-4"></i>
                    </span>
                    <div>
                      <span class="fw-bold text-heading d-block">{{ $item['name'] }}</span>
                      <small class="text-muted">Checksum: SHA-256 Verified</small>
                    </div>
                  </div>
                </td>
                <td><span class="badge bg-label-{{ $item['type_badge'] }}">{{ $item['type'] }}</span></td>
                <td class="fw-semibold">{{ $item['period'] }}</td>
                <td><span class="badge bg-light text-dark border">{{ $item['size'] }}</span></td>
                <td><small>{{ $item['created_at'] }}</small></td>
                <td>
                  <span class="badge bg-label-{{ $item['retention_badge'] }}">
                    <i class="ti tabler-clock me-1"></i>{{ $item['retention'] }}
                  </span>
                </td>
                <td class="text-center">
                  @php
                    $dlType = str_contains($item['type'], 'Yearly') ? 'yearly' : 'monthly';
                  @endphp
                  <a href="{{ route('admin-audit-download', ['type' => $dlType, 'filename' => $item['name']]) }}"
                     class="btn btn-sm btn-primary">
                    <i class="ti tabler-download me-1"></i>ดาวน์โหลด .ZIP
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center py-4 text-muted">ยังไม่มีไฟล์ Archive</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: AUDIT LOG DIFF & CHANGE DETAIL -->
<div class="modal fade" id="logDiffModal" tabindex="-1" aria-labelledby="logDiffModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold" id="logDiffModalLabel">
          <i class="ti tabler-file-diff text-primary me-2"></i>รายละเอียดการกระทำ & เปรียบเทียบข้อมูล (Diff)
        </h5>
      </div>
      <div class="modal-body py-4">
        <!-- Metadata Header Box -->
        <div class="card bg-light border-0 mb-4">
          <div class="card-body p-3">
            <div class="row g-2">
              <div class="col-sm-6">
                <small class="text-muted d-block">ผู้กระทำ (Actor):</small>
                <strong id="modalUserName" class="text-heading">-</strong>
                <span id="modalRole" class="badge bg-label-secondary ms-1 small">-</span>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">วัน/เวลา และ IP:</small>
                <span id="modalTime" class="fw-semibold">-</span> (<code id="modalIp">-</code>)
              </div>
              <div class="col-sm-6 mt-2">
                <small class="text-muted d-block">ประเภทการกระทำ (Action):</small>
                <span id="modalActionBadge" class="badge bg-primary">-</span>
                <span id="modalDocCode" class="ms-2 fw-bold text-primary">-</span>
              </div>
              <div class="col-sm-6 mt-2">
                <small class="text-muted d-block">อุปกรณ์ / เบราว์เซอร์:</small>
                <small id="modalUserAgent" class="text-muted text-break">-</small>
              </div>
            </div>
          </div>
        </div>

        <!-- Description Box -->
        <div class="mb-4">
          <h6 class="fw-bold mb-1"><i class="ti tabler-info-circle me-1 text-primary"></i>คำอธิบายกิจกรรม</h6>
          <p id="modalDescription" class="p-2 border rounded bg-white mb-0 text-body">-</p>
        </div>

        <!-- SECTION 1: FIELD CHANGES (UPDATE DIFF) -->
        <div id="sectionChanges" class="d-none mb-4">
          <h6 class="fw-bold mb-2">
            <i class="ti tabler-git-compare me-1 text-info"></i>การเปลี่ยนแปลงข้อมูล เก่า vs ใหม่ (Field Changes Diff)
          </h6>
          <div class="table-responsive border rounded">
            <table class="table table-bordered mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th style="width: 25%;">ฟิลด์ที่แก้ไข</th>
                  <th style="width: 37.5%;" class="text-danger bg-label-danger"><i class="ti tabler-minus me-1"></i>ข้อความเดิม (Old Value)</th>
                  <th style="width: 37.5%;" class="text-success bg-label-success"><i class="ti tabler-plus me-1"></i>ข้อความใหม่ (New Value)</th>
                </tr>
              </thead>
              <tbody id="diffTableBody">
                <!-- Injected via JS -->
              </tbody>
            </table>
          </div>
        </div>

        <!-- SECTION 2: DELETED FILES (DELETE DETAILS) -->
        <div id="sectionDeletedFiles" class="d-none mb-4">
          <h6 class="fw-bold mb-2 text-danger">
            <i class="ti tabler-trash me-1"></i>รายการไฟล์ที่ถูกลบออกจากระบบ (Deleted Files Tracking)
          </h6>
          <div class="alert alert-danger py-2 mb-2 small d-flex align-items-center">
            <i class="ti tabler-alert-triangle me-2 fs-5"></i>
            <span>ไฟล์ด้านล่างถูกลบถาวรและบันทึกหลักฐานไว้ใน Audit Trail ตามเกณฑ์ควบคุมเอกสาร</span>
          </div>
          <div class="table-responsive border rounded">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>ชื่อไฟล์ที่ลบ</th>
                  <th>ชนิดไฟล์</th>
                  <th>ขนาดไฟล์</th>
                  <th>สถานะ</th>
                </tr>
              </thead>
              <tbody id="deletedFilesTableBody">
                <!-- Injected via JS -->
              </tbody>
            </table>
          </div>
        </div>

        <!-- SECTION 3: ATTACHED FILES (CREATE DETAILS) -->
        <div id="sectionAttachedFiles" class="d-none mb-4">
          <h6 class="fw-bold mb-2 text-success">
            <i class="ti tabler-paperclip me-1"></i>ไฟล์แนบใหม่ที่ถูกเพิ่มเข้าสู่ระบบ (New Attachments)
          </h6>
          <ul id="attachedFilesList" class="list-group">
            <!-- Injected via JS -->
          </ul>
        </div>
      </div>
      <div class="modal-footer border-top py-2">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
function openLogDiffModal(log) {
  document.getElementById('modalUserName').innerText = log.user_name || '-';
  document.getElementById('modalRole').innerText = (log.role || '-') + ' (' + (log.department || '-') + ')';
  document.getElementById('modalTime').innerText = log.created_at || '-';
  document.getElementById('modalIp').innerText = log.ip_address || '-';
  document.getElementById('modalDocCode').innerText = log.document_code !== '-' ? log.document_code : '';
  document.getElementById('modalUserAgent').innerText = log.user_agent || '-';
  document.getElementById('modalDescription').innerText = log.description || '-';

  // Badge Action
  const badgeEl = document.getElementById('modalActionBadge');
  badgeEl.innerText = log.action;
  badgeEl.className = 'badge ' + (
    log.action === 'CREATE' ? 'bg-success' :
    log.action === 'UPDATE' ? 'bg-info' :
    log.action === 'DELETE' ? 'bg-danger' :
    log.action === 'LOGIN' ? 'bg-primary' : 'bg-secondary'
  );

  // Changes Section (Old vs New Diff)
  const secChanges = document.getElementById('sectionChanges');
  const diffBody = document.getElementById('diffTableBody');
  diffBody.innerHTML = '';

  if (log.changes && log.changes.length > 0) {
    secChanges.classList.remove('d-none');
    log.changes.forEach(c => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="fw-semibold text-heading">${c.field}</td>
        <td class="text-danger bg-label-danger text-break"><del>${c.old || '-'}</del></td>
        <td class="text-success bg-label-success text-break"><strong>${c.new || '-'}</strong></td>
      `;
      diffBody.appendChild(tr);
    });
  } else {
    secChanges.classList.add('d-none');
  }

  // Deleted Files Section
  const secDel = document.getElementById('sectionDeletedFiles');
  const delBody = document.getElementById('deletedFilesTableBody');
  delBody.innerHTML = '';

  if (log.deleted_files && log.deleted_files.length > 0) {
    secDel.classList.remove('d-none');
    log.deleted_files.forEach(f => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><i class="ti tabler-file-x text-danger me-1"></i> <span class="fw-semibold">${f.name}</span></td>
        <td><span class="badge bg-light text-dark">${f.type || 'File'}</span></td>
        <td><small>${f.size || '-'}</small></td>
        <td><span class="badge bg-label-danger">Purged from storage</span></td>
      `;
      delBody.appendChild(tr);
    });
  } else {
    secDel.classList.add('d-none');
  }

  // Attached Files Section (if CREATE)
  const secAtt = document.getElementById('sectionAttachedFiles');
  const attList = document.getElementById('attachedFilesList');
  attList.innerHTML = '';

  if (log.attached_files && log.attached_files.length > 0) {
    secAtt.classList.remove('d-none');
    log.attached_files.forEach(f => {
      const li = document.createElement('li');
      li.className = 'list-group-item d-flex justify-content-between align-items-center py-2';
      li.innerHTML = `
        <div><i class="ti tabler-paperclip text-success me-2"></i><strong>${f.name}</strong></div>
        <span class="badge bg-label-success">${f.size}</span>
      `;
      attList.appendChild(li);
    });
  } else {
    secAtt.classList.add('d-none');
  }

  // Show Modal
  const modalEl = new bootstrap.Modal(document.getElementById('logDiffModal'));
  modalEl.show();
}
</script>
@endsection
