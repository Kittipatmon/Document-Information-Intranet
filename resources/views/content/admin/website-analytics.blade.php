@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'สถิติและวิเคราะห์การใช้งานเว็บไซต์ (Website Analytics) - Document Information Intranet')

@section('vendor-style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts/dist/apexcharts.css" />
<style>
  .pulse-online {
    display: inline-block;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #28c76f;
    box-shadow: 0 0 0 0 rgba(40, 199, 111, 0.7);
    animation: pulse-green 1.8s infinite;
  }
  @keyframes pulse-green {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(40, 199, 111, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(40, 199, 111, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(40, 199, 111, 0); }
  }
  .card-hover-shadow {
    transition: all 0.25s ease-in-out;
  }
  .card-hover-shadow:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
  }
  .progress-slim {
    height: 6px;
    border-radius: 3px;
  }
</style>
@endsection

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
  <ol class="breadcrumb mb-2 text-muted small">
    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-muted">หน้าหลัก</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}" class="text-muted">ระบบผู้ดูแล (Admin)</a></li>
    <li class="breadcrumb-item active text-primary fw-semibold">สถิติและวิเคราะห์การใช้งานเว็บไซต์</li>
  </ol>
</nav>

<!-- Header Card matching Calibration Archive design -->
<div class="header-card mb-4" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.1rem 1.4rem; box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title" style="font-size: 1.15rem; font-weight: 700; color: #2f2b3d; letter-spacing: -0.2px;">
        <span class="avatar avatar-sm bg-primary rounded p-1 text-white d-inline-flex align-items-center justify-content-center">
          <i class="ti tabler-chart-pie fs-5"></i>
        </span>
        <span>สถิติและวิเคราะห์การใช้งานเว็บไซต์ (Website Analytics &amp; Active Monitoring)</span>
        <span class="badge bg-label-success rounded-pill px-2.5 py-0.5 small ms-1" style="font-size: 0.72rem;">
          <span class="pulse-online me-1"></span>Realtime Monitoring
        </span>
      </h4>
      <div class="page-sub-title text-muted" style="font-size: 0.78rem; color: #82868b; margin-left: 2.35rem;">
        ตรวจสอบอัตราการเข้าใช้งานเว็บไซต์ต่อเดือน (Active Rate %), ยอดผู้ใช้ออนไลน์, และจัดอันดับหน้าเว็บที่มีการเปิดใช้งานมากที่สุด
      </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
      <!-- Month Selector Form -->
      <form method="GET" action="{{ route('admin-analytics') }}" class="d-flex align-items-center gap-2">
        <div class="input-group input-group-sm shadow-xs">
          <span class="input-group-text bg-white border-end-0 text-muted"><i class="ti tabler-calendar"></i></span>
          <select name="month" class="form-select form-select-sm border-start-0 fw-semibold" onchange="this.form.submit()" style="min-width: 170px;">
            @foreach($availableMonths as $mKey => $mLabel)
              <option value="{{ $mKey }}" {{ $selectedMonth === $mKey ? 'selected' : '' }}>
                รอบเดือน: {{ $mLabel }}
              </option>
            @endforeach
          </select>
        </div>
      </form>

      <a href="{{ route('admin-analytics-export', ['month' => $selectedMonth]) }}" class="btn btn-sm btn-outline-secondary shadow-xs">
        <i class="ti tabler-file-download me-1"></i>ส่งออกรายงาน (CSV)
      </a>

      <a href="{{ route('admin-microsoft365-logins') }}" class="btn btn-sm btn-primary shadow-xs">
        <i class="ti tabler-history me-1"></i>ประวัติการ Login
      </a>
    </div>
  </div>
</div>

<!-- 4 Key Analytics KPI Cards -->
<div class="row g-3 mb-4">
  <!-- 1. Monthly Active User Rate % -->
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3 card-hover-shadow">
      <div class="d-flex align-items-start justify-content-between mb-2">
        <div class="avatar avatar-md rounded-3 bg-label-primary d-flex align-items-center justify-content-center p-2">
          <i class="ti tabler-chart-pie-2 text-primary fs-3"></i>
        </div>
        @if(isset($analytics['mom_badge']))
          <span class="badge bg-label-{{ $analytics['mom_badge']['type'] }} small fw-bold">
            <i class="{{ $analytics['mom_badge']['icon'] }} me-1"></i>{{ $analytics['mom_badge']['text'] }}
          </span>
        @endif
      </div>
      <div class="mb-1">
        <span class="text-muted small fw-semibold">อัตราการใช้งานประจำเดือน (Active Rate)</span>
        <h3 class="mb-0 fw-bold text-primary mt-1">
          {{ $analytics['monthly_active_rate'] }}%
        </h3>
      </div>
      <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
        <span>ใช้งานจริงในเดือนนี้:</span>
        <span class="fw-bold text-dark font-monospace">{{ $analytics['monthly_active_users'] }} / {{ $analytics['total_registered_users'] }} คน</span>
      </div>
    </div>
  </div>

  <!-- 2. Active Now (Online Sessions) -->
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3 card-hover-shadow">
      <div class="d-flex align-items-start justify-content-between mb-2">
        <div class="avatar avatar-md rounded-3 bg-label-success d-flex align-items-center justify-content-center p-2">
          <i class="ti tabler-antenna-bars-5 text-success fs-3"></i>
        </div>
        <span class="badge bg-success text-white small fw-bold d-flex align-items-center">
          <span class="pulse-online me-1.5" style="background: white;"></span>Live
        </span>
      </div>
      <div class="mb-1">
        <span class="text-muted small fw-semibold">ผู้ใช้งานกำลัง Online ขณะนี้</span>
        <h3 class="mb-0 fw-bold text-success mt-1">
          {{ $analytics['online_now_count'] }} <small class="text-muted fs-6 fw-normal">คน</small>
        </h3>
      </div>
      <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
        <span>สถานะการเชื่อมต่อ:</span>
        <span class="text-success fw-semibold"><i class="ti tabler-check me-1"></i>เซสชันทำงานปกติ</span>
      </div>
    </div>
  </div>

  <!-- 3. Total Monthly Page Views -->
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3 card-hover-shadow">
      <div class="d-flex align-items-start justify-content-between mb-2">
        <div class="avatar avatar-md rounded-3 bg-label-info d-flex align-items-center justify-content-center p-2">
          <i class="ti tabler-eye text-info fs-3"></i>
        </div>
        <span class="badge bg-label-info small fw-bold">รอบ {{ $analytics['current_month_label'] }}</span>
      </div>
      <div class="mb-1">
        <span class="text-muted small fw-semibold">ยอดเปิดดูหน้าเว็บรวม (Page Views)</span>
        <h3 class="mb-0 fw-bold text-info mt-1">
          {{ number_format($analytics['monthly_total_views']) }} <small class="text-muted fs-6 fw-normal">ครั้ง</small>
        </h3>
      </div>
      <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
        <span>เฉลี่ยต่อผู้ใช้งาน:</span>
        <span class="fw-bold text-dark font-monospace">
          {{ $analytics['monthly_active_users'] > 0 ? round($analytics['monthly_total_views'] / $analytics['monthly_active_users'], 1) : 0 }} หน้า / คน
        </span>
      </div>
    </div>
  </div>

  <!-- 4. Daily Active Users (DAU) Today -->
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3 card-hover-shadow">
      <div class="d-flex align-items-start justify-content-between mb-2">
        <div class="avatar avatar-md rounded-3 bg-label-warning d-flex align-items-center justify-content-center p-2">
          <i class="ti tabler-calendar-event text-warning fs-3"></i>
        </div>
        <span class="badge bg-label-primary small fw-bold">วันนี้ (DAU)</span>
      </div>
      <div class="mb-1">
        <span class="text-muted small fw-semibold">ผู้ใช้งาน Active ประจำวันนี้</span>
        <h3 class="mb-0 fw-bold text-dark mt-1">
          {{ $analytics['daily_active_users'] }} <small class="text-muted fs-6 fw-normal">คน ({{ $analytics['daily_active_rate'] }}%)</small>
        </h3>
      </div>
      <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
        <span>ความสม่ำเสมอ (DAU/MAU):</span>
        <span class="fw-bold text-success font-monospace">
          {{ $analytics['monthly_active_users'] > 0 ? round(($analytics['daily_active_users'] / $analytics['monthly_active_users']) * 100, 1) : 0 }}%
        </span>
      </div>
    </div>
  </div>
</div>

<!-- Charts Section: Monthly Trend & Peak Usage Hours -->
<div class="row g-4 mb-4">
  <!-- Monthly Trend Chart -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header d-flex justify-content-between align-items-center border-bottom bg-transparent py-3">
        <div>
          <h5 class="card-title fw-bold mb-0 text-dark">
            <i class="ti tabler-chart-line text-primary me-2"></i>แนวโน้มอัตราการใช้งานประจำเดือน (Monthly Active Rate % &amp; Views)
          </h5>
          <small class="text-muted">เปรียบเทียบสัดส่วนผู้ใช้งาน Active (%) และยอดการเข้าชมเว็บ 6 เดือนย้อนหลัง</small>
        </div>
        <span class="badge bg-label-primary font-monospace">รอบ 6 เดือนล่าสุด</span>
      </div>
      <div class="card-body pt-4">
        <div id="monthlyTrendChart" style="min-height: 320px;"></div>
      </div>
    </div>
  </div>

  <!-- Peak Hours Activity Chart -->
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header d-flex justify-content-between align-items-center border-bottom bg-transparent py-3">
        <div>
          <h5 class="card-title fw-bold mb-0 text-dark">
            <i class="ti tabler-clock-hour-4 text-warning me-2"></i>ช่วงเวลาใช้งานหนาแน่น
          </h5>
          <small class="text-muted">แกนด้านล่างแสดงชั่วโมง (00:00 - 23:00 น.) นำเมาส์ชี้ที่แท่งเพื่อดูเวลาและยอดเข้าชม</small>
        </div>
      </div>
      <div class="card-body pt-3">
        <div id="hourlyPeakChart" style="min-height: 240px;"></div>
        <div class="alert alert-primary py-2 px-3 small d-flex align-items-center gap-2 mb-0 mt-2">
          <i class="ti tabler-info-circle fs-4 flex-shrink-0"></i>
          <div><strong>ช่วงเวลาที่ใช้งานสูงสุด:</strong> {{ $analytics['peak_hours_label'] ?? 'ช่วงเวลาทำการ' }}</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Main Table: Most Visited Pages (ใช้งานหน้าไหนส่วนมาก) -->
<div class="card border-0 shadow-sm mb-4">
  <div class="card-header d-flex justify-content-between align-items-center border-bottom bg-transparent py-3 flex-wrap gap-2">
    <div>
      <div class="d-flex align-items-center gap-2">
        <h5 class="card-title fw-bold mb-0 text-dark">
          <i class="ti tabler-flame text-danger me-2"></i>อันดับหน้าเว็บที่มีการใช้งานมากที่สุด (Most Visited Pages Ranking)
        </h5>
        <span class="badge bg-label-danger rounded-pill px-2.5 py-0.5 small">Top Pages</span>
      </div>
      <small class="text-muted">วิเคราะห์ความนิยมของแต่ละหน้าจอ จำนวนครั้งที่เปิดดู (Page Views) และสัดส่วนการเข้าชม (%)</small>
    </div>
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-light text-dark border">
        แสดง {{ count($analytics['top_pages']) }} หน้าที่มีบันทึกการเข้าชม
      </span>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="topPagesTable">
      <thead class="table-light">
        <tr>
          <th style="width: 80px;" class="text-center">อันดับ</th>
          <th style="min-width: 320px;">หน้าจอ / โมดูลระบบ (Page &amp; Module)</th>
          <th style="width: 140px;" class="text-center">หมวดหมู่</th>
          <th style="width: 150px;" class="text-end">ยอดเข้าชม (Views)</th>
          <th style="width: 160px;" class="text-end">ผู้เข้าชมไม่ซ้ำ (Users)</th>
          <th style="width: 220px;">สัดส่วนการเข้าชม (% Share)</th>
          <th style="width: 160px;" class="text-center">เข้าชมล่าสุด</th>
          <th style="width: 90px;" class="text-center">เปิดดู</th>
        </tr>
      </thead>
      <tbody>
        @forelse($analytics['top_pages'] as $index => $page)
          @php
            $rank = $index + 1;
            $rankBadge = match($rank) {
              1 => 'bg-warning text-dark fw-bold shadow-xs',
              2 => 'bg-secondary text-white fw-bold',
              3 => 'bg-danger text-white fw-bold',
              default => 'bg-light text-muted border'
            };
            $share = $page['share_percent'];
            $barColor = match(true) {
              $share >= 25 => 'bg-primary',
              $share >= 15 => 'bg-info',
              $share >= 10 => 'bg-success',
              default => 'bg-secondary'
            };
          @endphp
          <tr>
            <!-- อันดับ -->
            <td class="text-center">
              <span class="badge rounded-circle p-2 {{ $rankBadge }}" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.85rem;">
                {{ $rank }}
              </span>
            </td>

            <!-- ชื่อหน้าและ URL -->
            <td>
              <div class="d-flex align-items-center gap-2.5">
                <div class="avatar avatar-sm rounded bg-light text-primary d-flex align-items-center justify-content-center flex-shrink-0">
                  <i class="{{ $page['icon'] }} fs-4"></i>
                </div>
                <div class="min-w-0">
                  <div class="fw-bold text-dark text-truncate" title="{{ $page['title'] }}">
                    {{ $page['title'] }}
                  </div>
                  <small class="text-muted font-monospace d-block text-truncate" style="font-size: 0.74rem;">
                    {{ $page['path'] }}
                  </small>
                </div>
              </div>
            </td>

            <!-- หมวดหมู่ -->
            <td class="text-center">
              <span class="badge {{ $page['badge'] }} px-2 py-1">
                {{ $page['category'] }}
              </span>
            </td>

            <!-- ยอดเข้าชม -->
            <td class="text-end">
              <span class="fw-bold font-monospace text-dark fs-6">
                {{ number_format($page['total_views']) }}
              </span>
              <small class="text-muted d-block" style="font-size: 0.72rem;">ครั้ง</small>
            </td>

            <!-- ผู้เข้าชมไม่ซ้ำ -->
            <td class="text-end">
              <span class="fw-semibold font-monospace text-primary">
                {{ number_format($page['unique_users']) }}
              </span>
              <small class="text-muted d-block" style="font-size: 0.72rem;">คน</small>
            </td>

            <!-- สัดส่วน % Share -->
            <td>
              <div class="d-flex align-items-center justify-content-between mb-1 small">
                <span class="fw-bold text-dark font-monospace">{{ $share }}%</span>
                <span class="text-muted" style="font-size: 0.72rem;">ของทั้งหมด</span>
              </div>
              <div class="progress progress-slim">
                <div class="progress-bar {{ $barColor }}" role="progressbar" style="width: {{ $share }}%;" aria-valuenow="{{ $share }}" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </td>

            <!-- เข้าชมล่าสุด -->
            <td class="text-center small text-muted">
              <i class="ti tabler-clock me-1 text-secondary"></i>{{ $page['last_visited_at'] }}
            </td>

            <!-- ลิงก์เปิดหน้าเว็บ -->
            <td class="text-center">
              <a href="{{ url($page['path']) }}" target="_blank" class="btn btn-sm btn-icon btn-outline-secondary" title="เปิดดูหน้าเว็บจริง">
                <i class="ti tabler-external-link"></i>
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">
              ยังไม่มีข้อมูลการเข้าชมหน้าเว็บในรอบเดือนนี้
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Secondary Insights: Department Usage & Devices / Browsers -->
<div class="row g-4 mb-4">
  <!-- Department Usage -->
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header border-bottom bg-transparent py-3 d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title fw-bold mb-0 text-dark">
            <i class="ti tabler-building-community text-primary me-2"></i>การใช้งานแยกตามฝ่าย / แผนก (Department Usage)
          </h5>
          <small class="text-muted">หน่วยงานที่มีการเปิดดูและใช้งานระบบ Intranet มากที่สุด</small>
        </div>
      </div>
      <div class="card-body">
        @php
          $maxDeptVisits = !empty($analytics['department_usage']) ? max(array_column($analytics['department_usage'], 'visits')) : 1;
        @endphp
        <div class="d-flex flex-column gap-3">
          @foreach($analytics['department_usage'] as $dept)
            @php
              $deptPct = round(($dept['visits'] / max(1, $maxDeptVisits)) * 100);
            @endphp
            <div>
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold text-dark small">
                  <span class="badge bg-label-primary font-monospace me-1.5">{{ $dept['department'] }}</span>
                  ฝ่าย / แผนก {{ $dept['department'] }}
                </span>
                <span class="fw-bold font-monospace text-primary small">
                  {{ number_format($dept['visits']) }} ครั้ง
                </span>
              </div>
              <div class="progress progress-slim">
                <div class="progress-bar bg-primary" style="width: {{ $deptPct }}%;"></div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <!-- Devices & Browsers -->
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header border-bottom bg-transparent py-3">
        <h5 class="card-title fw-bold mb-0 text-dark">
          <i class="ti tabler-devices text-info me-2"></i>สัดส่วนอุปกรณ์และเบราว์เซอร์ (Devices &amp; Browsers)
        </h5>
        <small class="text-muted">ประเภทอุปกรณ์และระบบปฏิบัติการที่พนักงานใช้เปิดเว็บไซต์</small>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <!-- Devices -->
          <div class="col-sm-6">
            <h6 class="fw-bold text-muted small text-uppercase mb-2">อุปกรณ์ (Devices)</h6>
            <div class="p-3 bg-light rounded-3">
              @foreach($analytics['devices'] as $devName => $devShare)
                <div class="d-flex justify-content-between align-items-center mb-2 small">
                  <span class="text-dark">
                    @if(str_contains($devName, 'Desktop') || str_contains($devName, 'Windows'))
                      <i class="ti tabler-device-desktop text-primary me-1"></i>
                    @elseif(str_contains($devName, 'Mobile') || str_contains($devName, 'Android') || str_contains($devName, 'iOS'))
                      <i class="ti tabler-device-mobile text-success me-1"></i>
                    @else
                      <i class="ti tabler-device-laptop text-info me-1"></i>
                    @endif
                    {{ $devName }}
                  </span>
                  <span class="fw-bold text-dark font-monospace">{{ $devShare }}%</span>
                </div>
              @endforeach
            </div>
          </div>

          <!-- Browsers -->
          <div class="col-sm-6">
            <h6 class="fw-bold text-muted small text-uppercase mb-2">เบราว์เซอร์ (Browsers)</h6>
            <div class="p-3 bg-light rounded-3">
              @foreach($analytics['browsers'] as $brName => $brShare)
                <div class="d-flex justify-content-between align-items-center mb-2 small">
                  <span class="text-dark">
                    @if(str_contains($brName, 'Edge'))
                      <i class="ti tabler-brand-edge text-primary me-1"></i>
                    @elseif(str_contains($brName, 'Chrome'))
                      <i class="ti tabler-brand-chrome text-danger me-1"></i>
                    @elseif(str_contains($brName, 'Safari'))
                      <i class="ti tabler-brand-safari text-info me-1"></i>
                    @else
                      <i class="ti tabler-world text-secondary me-1"></i>
                    @endif
                    {{ $brName }}
                  </span>
                  <span class="fw-bold text-dark font-monospace">{{ $brShare }}%</span>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <div class="mt-3 p-3 rounded-3 border bg-white d-flex align-items-center justify-content-between small">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-shield-check text-success fs-3"></i>
            <div>
              <div class="fw-bold text-dark">รองรับการใช้งานมาตรฐาน Intranet</div>
              <div class="text-muted">แนะนำการใช้งานบน Microsoft Edge หรือ Google Chrome เพื่อความเสถียรสูงสุด</div>
            </div>
          </div>
          <span class="badge bg-label-success">Fully Supported</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Realtime Active Sessions Table (กำลังออนไลน์) -->
<div class="card border-0 shadow-sm mb-4">
  <div class="card-header border-bottom bg-transparent py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <div class="d-flex align-items-center gap-2">
        <h5 class="card-title fw-bold mb-0 text-dark">
          <i class="ti tabler-users text-success me-2"></i>รายชื่อผู้ใช้งานที่กำลังออนไลน์ (Active Online Users)
        </h5>
        <span class="badge bg-label-success rounded-pill px-2.5 py-0.5 small">
          <span class="pulse-online me-1"></span>{{ $analytics['online_now_count'] }} กำลังใช้งาน
        </span>
      </div>
      <small class="text-muted">ตรวจสอบสถานะผู้ใช้งานที่มีการเปิดดูหน้าเว็บในระบบล่าสุด (Real-time Session Watcher)</small>
    </div>
    <div>
      <a href="{{ route('admin-microsoft365') }}" class="btn btn-sm btn-outline-primary">
        <i class="ti tabler-settings me-1"></i>จัดการเซสชันใน M365
      </a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ผู้ใช้งาน</th>
          <th>แผนก</th>
          <th>หน้าที่กำลังเปิดอยู่ (Current Page)</th>
          <th>อุปกรณ์ / เบราว์เซอร์</th>
          <th>IP Address</th>
          <th class="text-center">เข้าใช้งานเมื่อ</th>
          <th class="text-center">สถานะ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($analytics['active_sessions'] as $sess)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2.5">
                <div class="avatar avatar-sm rounded-circle bg-label-primary text-primary fw-bold d-flex align-items-center justify-content-center">
                  {{ mb_substr($sess['user_name'] ?? 'U', 0, 1) }}
                </div>
                <div>
                  <div class="fw-bold text-dark">{{ $sess['user_name'] ?? 'ผู้ใช้งาน' }}</div>
                  <small class="text-muted font-monospace">{{ $sess['emp_code'] ?? '-' }}</small>
                </div>
              </div>
            </td>
            <td>
              <span class="badge bg-label-secondary font-monospace">{{ $sess['department'] ?? 'General' }}</span>
            </td>
            <td>
              <span class="font-monospace text-primary fw-semibold small">
                {{ $sess['current_path'] ?? '/' }}
              </span>
            </td>
            <td class="small text-muted">
              {{ $sess['user_agent'] ?? 'Web Browser' }}
            </td>
            <td class="font-monospace small text-muted">
              {{ $sess['ip_address'] ?? '127.0.0.1' }}
            </td>
            <td class="text-center small text-muted">
              {{ $sess['last_activity_at'] ?? '-' }}
              <div class="text-primary font-monospace" style="font-size: 0.72rem;">{{ $sess['time_ago'] ?? '' }}</div>
            </td>
            <td class="text-center">
              <span class="badge {{ $sess['badge_class'] ?? 'bg-success' }} px-2 py-1 small">
                {{ $sess['status_label'] ?? 'Online' }}
              </span>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">
              ไม่พบผู้ใช้งานที่กำลังออนไลน์ในขณะนี้
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  // 1. Monthly Active Trend Chart
  const trendData = @json($analytics['monthly_trends']);
  const monthLabels = trendData.map(d => d.month_label);
  const activeRates = trendData.map(d => d.active_rate);
  const pageViews = trendData.map(d => d.total_views);

  const trendOptions = {
    series: [
      {
        name: 'อัตราการใช้งาน (% Active Rate)',
        type: 'line',
        data: activeRates
      },
      {
        name: 'ยอดเปิดดูหน้าเว็บรวม (Page Views)',
        type: 'column',
        data: pageViews
      }
    ],
    chart: {
      height: 320,
      type: 'line',
      toolbar: { show: false },
      fontFamily: 'Public Sans, sans-serif'
    },
    stroke: {
      width: [3, 0],
      curve: 'smooth'
    },
    colors: ['#7367f0', '#28c76f'],
    plotOptions: {
      bar: {
        columnWidth: '35%',
        borderRadius: 5
      }
    },
    fill: {
      opacity: [1, 0.45]
    },
    labels: monthLabels,
    yaxis: [
      {
        title: { text: 'อัตราส่วนการใช้งาน (%)' },
        min: 0,
        max: 100,
        labels: {
          formatter: function (val) { return val + '%'; }
        }
      },
      {
        opposite: true,
        title: { text: 'จำนวนครั้งที่เข้าชม (Views)' },
        labels: {
          formatter: function (val) { return Number(val).toLocaleString(); }
        }
      }
    ],
    tooltip: {
      shared: true,
      intersect: false,
      y: {
        formatter: function (y, { seriesIndex }) {
          if (seriesIndex === 0) return y + '% (ของผู้ใช้ทั้งหมด)';
          return Number(y).toLocaleString() + ' ครั้ง';
        }
      }
    },
    legend: {
      position: 'top',
      horizontalAlign: 'right'
    }
  };

  const trendChart = new ApexCharts(document.querySelector("#monthlyTrendChart"), trendOptions);
  trendChart.render();

  // 2. Hourly Peak Chart
  const hourlyData = @json($analytics['hourly_activity']);
  const hourLabels = Array.from({length: 24}, (_, i) => String(i).padStart(2, '0') + ':00');

  const hourlyOptions = {
    series: [{
      name: 'ยอดการเข้าชม (Visits)',
      data: hourlyData
    }],
    chart: {
      type: 'bar',
      height: 230,
      toolbar: { show: false },
      fontFamily: 'Public Sans, sans-serif'
    },
    colors: ['#7367f0'],
    plotOptions: {
      bar: {
        borderRadius: 4,
        columnWidth: '55%',
        distributed: false
      }
    },
    dataLabels: {
      enabled: true,
      formatter: function(val) {
        return val > 0 ? val : '';
      },
      offsetY: -8,
      style: {
        fontSize: '10px',
        fontWeight: 'bold',
        colors: ['#7367f0']
      }
    },
    xaxis: {
      categories: hourLabels,
      labels: {
        show: true,
        rotate: 0,
        rotateAlways: false,
        hideOverlappingLabels: false,
        style: {
          fontSize: '9.5px',
          fontWeight: 600,
          colors: '#6e6b7b'
        },
        formatter: function(val) {
          if (!val) return '';
          const h = parseInt(val, 10);
          // แสดงป้ายเวลาทุก 3 ชั่วโมง เช่น 00:00, 03:00, 06:00, 09:00, 12:00, 15:00, 18:00, 21:00
          return (h % 3 === 0) ? String(h).padStart(2, '0') + ':00' : '';
        }
      },
      axisBorder: { show: true, color: '#dbdade' },
      axisTicks: { show: true, color: '#dbdade' }
    },
    yaxis: {
      show: false
    },
    tooltip: {
      shared: false,
      intersect: true,
      x: {
        show: true,
        formatter: function(val, opts) {
          const cat = (opts && opts.w && opts.w.globals && opts.w.globals.categoryLabels)
            ? opts.w.globals.categoryLabels[opts.dataPointIndex]
            : val;
          const startH = parseInt(cat || val, 10);
          const endH = (startH + 1) % 24;
          const pad = (n) => String(n).padStart(2, '0');
          return '⏰ ช่วงเวลา ' + pad(startH) + ':00 - ' + pad(endH) + ':00 น.';
        }
      },
      y: {
        formatter: function(val) { return val + ' ครั้ง'; }
      }
    }
  };

  const hourlyChart = new ApexCharts(document.querySelector("#hourlyPeakChart"), hourlyOptions);
  hourlyChart.render();
});
</script>
@endsection
