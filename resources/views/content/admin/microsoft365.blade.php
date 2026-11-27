@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'ตั้งค่า Microsoft 365 (Azure Entra ID) - Document Information Intranet')

@section('page-style')
<style>
  /* Page Header Card */
  .m365-header-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.25rem 1.5rem;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
  }

  /* Metric KPI Cards */
  .m365-stat-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #ffffff;
    padding: 1rem 1.15rem;
    transition: all 0.2s ease;
    height: 100%;
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .m365-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
  }
  .m365-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
  }

  /* Modern Tab Navigation */
  .m365-nav-pills .nav-link {
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.88rem;
    padding: 8px 18px;
    color: #475569;
    transition: all 0.2s ease;
  }
  .m365-nav-pills .nav-link:hover {
    background: #f1f5f9;
    color: #1e293b;
  }
  .m365-nav-pills .nav-link.active {
    background: #0284c7;
    color: #ffffff;
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.28);
  }

  /* Form Elements */
  .form-group-card {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
    background: #f8fafc;
    margin-bottom: 14px;
    transition: all 0.2s ease;
  }
  .form-group-card:focus-within {
    background: #ffffff;
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
  }
  .form-group-card label {
    font-size: 0.82rem;
    font-weight: 600;
    color: #475569;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  /* Integrated Copy Button */
  .btn-input-copy {
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    font-size: 0.78rem;
    padding: 5px 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .btn-input-copy:hover {
    background: #f1f5f9;
    color: #0284c7;
    border-color: #0284c7;
  }

  /* Quick Reason Chip */
  .quick-reason-chip {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 3px 10px;
    border-radius: 20px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .quick-reason-chip:hover {
    background: #f0f9ff;
    border-color: #0284c7;
    color: #0284c7;
  }

  /* Step Badge */
  .guide-step-badge {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #0284c7;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.8rem;
    flex-shrink: 0;
  }
</style>
@endsection

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
  <ol class="breadcrumb mb-2 text-muted small">
    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-muted">หน้าหลัก</a></li>
    <li class="breadcrumb-item"><a href="#" class="text-muted">ตั้งค่าระบบ</a></li>
    <li class="breadcrumb-item active text-primary fw-semibold">Microsoft 365 &amp; Azure Entra ID</li>
  </ol>
</nav>

<!-- Header Card -->
<div class="m365-header-card mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title" style="font-size: 1.2rem; font-weight: 700; color: #1e293b;">
        <span class="avatar avatar-sm rounded p-1 text-white d-inline-flex align-items-center justify-content-center" style="background: #0078d4;">
          <i class="ti tabler-brand-windows fs-5"></i>
        </span>
        <span>ตั้งค่า Microsoft 365 &amp; Azure Entra ID</span>
      </h4>
      <div class="text-muted" style="font-size: 0.82rem; margin-left: 2.35rem;">
        จัดการ Application (Client) ID, Client Secret, ตรวจสอบอายุ Secret และระบบส่งอีเมล Microsoft Graph API
      </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
      @if($graphStatus['status'] === 'connected')
        <span class="badge px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 20px; font-size: 0.8rem;">
          <span class="badge badge-dot bg-success"></span>
          <span>พร้อมใช้งาน (Connected)</span>
        </span>
      @else
        <span class="badge px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; border-radius: 20px; font-size: 0.8rem;">
          <span class="badge badge-dot bg-warning"></span>
          <span>รอกำหนดค่า (Not Connected)</span>
        </span>
      @endif

      <span class="badge px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 20px; font-size: 0.8rem;">
        <i class="ti tabler-calendar-time fs-6"></i>
        <span>Secret คงเหลือ {{ $daysRemaining ?? 695 }} วัน</span>
      </span>

      <!-- Action Button 1: Test Connection -->
      <button type="button" class="btn btn-primary btn-sm px-3 py-1.5 fw-semibold shadow-xs" id="btnTestGraphToken">
        <i class="ti tabler-bolt me-1"></i>ทดสอบการเชื่อมต่อ Azure
      </button>

      <!-- Action Button 2: Login History -->
      <a href="{{ route('admin-microsoft365-logins') }}" class="btn btn-outline-secondary btn-sm px-3 py-1.5 fw-semibold">
        <i class="ti tabler-history me-1"></i>ประวัติการ Login
      </a>
    </div>
  </div>
</div>

<!-- Flash Alerts -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center shadow-xs" role="alert" style="border-radius: 10px;">
  <i class="ti tabler-circle-check me-2 fs-4"></i>
  <div class="fw-semibold">{{ session('success') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-4 d-flex align-items-center shadow-xs" role="alert" style="border-radius: 10px;">
  <i class="ti tabler-alert-circle me-2 fs-4"></i>
  <div class="fw-semibold">{{ session('error') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Live Test Result Banner (AJAX) -->
<div id="tokenTestResult" class="mb-4 d-none" style="border-radius: 10px;"></div>

<!-- Top 4 Summary Cards (KPI Metrics) -->
<div class="row g-3 mb-4">
  <!-- Card 1: สถานะการเชื่อมต่อ -->
  <div class="col-xl-3 col-sm-6">
    <div class="m365-stat-card">
      <div class="m365-stat-icon" style="background: #f0fdf4; color: #16a34a;">
        <i class="ti tabler-cloud-check"></i>
      </div>
      <div class="flex-grow-1 overflow-hidden">
        <span class="text-muted small fw-semibold d-block text-truncate">สถานะ Microsoft Entra ID</span>
        <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1.05rem;">
          @if($graphStatus['status'] === 'connected')
            <span class="text-success">เชื่อมต่อพร้อมใช้งาน</span>
          @else
            <span class="text-warning">ยังไม่ได้เชื่อมต่อ</span>
          @endif
        </h5>
      </div>
    </div>
  </div>

  <!-- Card 2: บัญชีที่เชื่อมต่อแล้ว -->
  <div class="col-xl-3 col-sm-6">
    <div class="m365-stat-card">
      <div class="m365-stat-icon" style="background: #eff6ff; color: #2563eb;">
        <i class="ti tabler-users"></i>
      </div>
      <div class="flex-grow-1 overflow-hidden">
        <span class="text-muted small fw-semibold d-block text-truncate">บัญชีพนักงานที่เชื่อมต่อ</span>
        <h5 class="mb-0 fw-bold text-primary text-truncate" style="font-size: 1.05rem;">
          {{ count($m365Users) }} บัญชีพร้อมส่งเมล
        </h5>
      </div>
    </div>
  </div>

  <!-- Card 3: วันหมดอายุ Secret -->
  <div class="col-xl-3 col-sm-6">
    <div class="m365-stat-card">
      <div class="m365-stat-icon" style="background: #ecfeff; color: #0891b2;">
        <i class="ti tabler-calendar-event"></i>
      </div>
      <div class="flex-grow-1 overflow-hidden">
        <span class="text-muted small fw-semibold d-block text-truncate">วันหมดอายุ Client Secret</span>
        <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1.05rem;">
          {{ !empty($m365Config['secret_expires_at']) ? date('d/m/Y', strtotime($m365Config['secret_expires_at'])) : '23/09/2028' }}
          <span class="badge bg-label-info py-0.5 px-1.5 ms-1" style="font-size: 0.72rem;">เหลือ {{ $daysRemaining ?? 695 }} วัน</span>
        </h5>
      </div>
    </div>
  </div>

  <!-- Card 4: ช่องทางการส่ง -->
  <div class="col-xl-3 col-sm-6">
    <div class="m365-stat-card">
      <div class="m365-stat-icon" style="background: #fdf4ff; color: #a855f7;">
        <i class="ti tabler-mail-fast"></i>
      </div>
      <div class="flex-grow-1 overflow-hidden">
        <span class="text-muted small fw-semibold d-block text-truncate">โปรโตคอลการส่งอีเมล</span>
        <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1.05rem;">
          Microsoft Graph API
        </h5>
      </div>
    </div>
  </div>
</div>

<!-- Modern Tab Navigation (ทำให้ใช้ง่าย ไม่รก) -->
<ul class="nav nav-pills m365-nav-pills mb-4 gap-2" role="tablist">
  <li class="nav-item">
    <button class="nav-link active" id="tab-credentials-link" data-bs-toggle="pill" data-bs-target="#tab-credentials" type="button" role="tab">
      <i class="ti tabler-key me-1.5"></i>1. กำหนดค่า Azure App (Credentials)
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link" id="tab-users-link" data-bs-toggle="pill" data-bs-target="#tab-users" type="button" role="tab">
      <i class="ti tabler-users me-1.5"></i>2. บัญชีเจ้าหน้าที่ที่เชื่อมต่อ
      <span class="badge bg-light text-dark ms-1.5 px-2 py-0.5 rounded-pill">{{ count($m365Users) }}</span>
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link" id="tab-guide-link" data-bs-toggle="pill" data-bs-target="#tab-guide" type="button" role="tab">
      <i class="ti tabler-book me-1.5"></i>3. คำแนะนำ &amp; สิทธิ์ API
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link" id="tab-audit-link" data-bs-toggle="pill" data-bs-target="#tab-audit" type="button" role="tab">
      <i class="ti tabler-history me-1.5"></i>4. ประวัติการแก้ไข
      <span class="badge bg-light text-dark ms-1.5 px-2 py-0.5 rounded-pill">{{ count($changeLogs) }}</span>
    </button>
  </li>
</ul>

<!-- Tabs Content -->
<div class="tab-content p-0 bg-transparent border-0 shadow-none">

  <!-- ==========================================
       TAB 1: CREDENTIALS SETTINGS (ฟอร์มหลัก - สวย สะอาดตา)
       ========================================== -->
  <div class="tab-pane fade show active" id="tab-credentials" role="tabpanel">
    <div class="row g-4">
      
      <!-- Left Column: Form -->
      <div class="col-lg-7 col-xl-8">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
          <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
              <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center" style="font-size: 1rem;">
                <i class="ti tabler-key text-primary me-2"></i>ข้อมูลการกำหนดค่า Azure App Credentials
              </h5>
              <small class="text-muted">แก้ไขค่าและบันทึกจะมีผลต่อระบบ Single Sign-On และการส่งอีเมลทันที</small>
            </div>
            <span class="badge bg-label-primary px-2.5 py-1" style="font-size: 0.75rem;">
              <i class="ti tabler-shield-lock me-1"></i>เก็บบันทึกใน .env
            </span>
          </div>

          <div class="card-body p-4">
            <form action="{{ route('admin-microsoft365-config-update') }}" method="POST">
              @csrf

              <!-- 1. Application (Client) ID -->
              <div class="form-group-card">
                <label>
                  <span>Application (Client) ID <span class="text-danger">*</span></span>
                  <button type="button" class="btn-input-copy copy-btn" data-target="m365_client_id">
                    <i class="ti tabler-copy me-1"></i>คัดลอก ID
                  </button>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-white"><i class="ti tabler-fingerprint text-primary"></i></span>
                  <input type="text" name="microsoft_365_client_id" id="m365_client_id" class="form-control font-monospace" 
                         value="{{ $m365Config['client_id'] }}" placeholder="เช่น 975f2f3-b559-4c7a-9fc3-34c099766f3b" required>
                </div>
                <div class="text-muted small mt-1.5" style="font-size: 0.78rem;">
                  <i class="ti tabler-info-circle me-1"></i>คัดลอกมาจาก: <code>Azure Portal &gt; Microsoft Entra ID &gt; App registrations &gt; Overview</code>
                </div>
              </div>

              <!-- 2. Client Secret (Value) -->
              <div class="form-group-card">
                <label>
                  <span class="d-flex align-items-center gap-1.5">
                    <span>Client Secret (Value) <span class="text-danger">*</span></span>
                    <span class="badge bg-label-success py-0.5 px-1.5" style="font-size: 0.7rem;">รหัสลับ</span>
                  </span>
                  <div class="d-flex gap-1.5">
                    <button type="button" class="btn-input-copy" onclick="toggleSecretVisibility('m365_client_secret')">
                      <i class="ti tabler-eye" id="m365_client_secret_icon"></i> ซ่อน/แสดง
                    </button>
                    <button type="button" class="btn-input-copy copy-btn" data-target="m365_client_secret">
                      <i class="ti tabler-copy me-1"></i>คัดลอก
                    </button>
                  </div>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-white"><i class="ti tabler-lock text-primary"></i></span>
                  <input type="password" name="microsoft_365_client_secret" id="m365_client_secret" class="form-control font-monospace" 
                         value="{{ $m365Config['client_secret'] ? '••••••••••••••••••••••••••••••••••••••••' : '' }}" 
                         placeholder="กรอก Client Secret Value ใหม่เมื่อต้องการเปลี่ยนรหัส">
                </div>
                <div class="p-2 rounded bg-light border mt-2 small text-dark d-flex align-items-center gap-2" style="font-size: 0.78rem;">
                  <i class="ti tabler-alert-circle text-warning fs-5 flex-shrink-0"></i>
                  <span>นำมาจากคอลัมน์ <strong>Value</strong> เท่านั้น (ไม่ใช่ Secret ID) ในแท็บ Certificates &amp; secrets ของ Azure</span>
                </div>
              </div>

              <!-- 3. Directory (Tenant) ID -->
              <div class="form-group-card">
                <label>
                  <span>Directory (Tenant) ID <span class="text-danger">*</span></span>
                  <div class="d-flex gap-1.5">
                    <button type="button" class="btn-input-copy" onclick="document.getElementById('m365_tenant_id').value='common'">
                      ใช้ 'common'
                    </button>
                    <button type="button" class="btn-input-copy copy-btn" data-target="m365_tenant_id">
                      <i class="ti tabler-copy me-1"></i>คัดลอก
                    </button>
                  </div>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-white"><i class="ti tabler-building text-primary"></i></span>
                  <input type="text" name="microsoft_365_tenant_id" id="m365_tenant_id" class="form-control font-monospace" 
                         value="{{ $m365Config['tenant_id'] }}" placeholder="เช่น aed5dd7a-beec-4ce4-b204-a5bbc71b2748" required>
                </div>
                <div class="text-muted small mt-1.5" style="font-size: 0.78rem;">
                  <i class="ti tabler-info-circle me-1"></i>ระบุ Tenant ID เฉพาะของ Kumwell หรือใส่ <code>common</code> สำหรับ Multi-Tenant
                </div>
              </div>

              <!-- 4. Redirect URI (Callback URL) -->
              <div class="form-group-card">
                <label>
                  <span class="d-flex align-items-center gap-1.5">
                    <span>Redirect URI (Callback URL) <span class="text-danger">*</span></span>
                    <span class="badge bg-label-info py-0.5 px-1.5" style="font-size: 0.7rem;">อัตโนมัติ</span>
                  </span>
                  <div class="d-flex gap-1.5">
                    <button type="button" class="btn-input-copy" id="btnEditRedirectUri">
                      <i class="ti tabler-edit me-1"></i>แก้ไข
                    </button>
                    <button type="button" class="btn-input-copy copy-btn" data-target="m365_redirect_uri">
                      <i class="ti tabler-copy me-1"></i>คัดลอก URL
                    </button>
                  </div>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-white"><i class="ti tabler-link text-primary"></i></span>
                  <input type="text" name="microsoft_365_redirect_uri" id="m365_redirect_uri" class="form-control font-monospace bg-light" 
                         value="{{ $m365Config['redirect_uri'] }}" readonly required>
                </div>
                <div class="text-muted small mt-1.5" style="font-size: 0.78rem;">
                  <i class="ti tabler-info-circle me-1"></i>นำ URL นี้ไปใส่ในช่อง <strong>Web Redirect URIs</strong> ที่ Azure Portal &gt; Authentication
                </div>
              </div>

              <!-- 5. วันหมดอายุของ Client Secret & สาเหตุการบันทึก -->
              <div class="row g-3 mb-4">
                <div class="col-md-5 col-12">
                  <div class="form-group-card mb-0 h-100">
                    <label>
                      <span>วันหมดอายุ Client Secret</span>
                    </label>
                    <div class="input-group">
                      <span class="input-group-text bg-white"><i class="ti tabler-calendar"></i></span>
                      <input type="date" name="microsoft_365_secret_expires_at" id="m365_secret_expires_at" class="form-control font-monospace" 
                             value="{{ $m365Config['secret_expires_at'] ?? '2028-09-23' }}">
                    </div>
                    <div class="text-muted small mt-1" style="font-size: 0.75rem;">ระบบจะแจ้งเตือนล่วงหน้า 30 วันก่อนหมดอายุ</div>
                  </div>
                </div>

                <div class="col-md-7 col-12">
                  <div class="form-group-card mb-0 h-100">
                    <label>
                      <span>สาเหตุการบันทึก (Change Reason) <span class="text-danger">*</span></span>
                    </label>
                    <input type="text" name="change_reason" id="change_reason" class="form-control mb-2" 
                           placeholder="เช่น ต่ออายุ Secret ชุดใหม่ 24 เดือน, อัปเดต Redirect URI ฯลฯ">
                    <div class="d-flex gap-1.5 flex-wrap">
                      <button type="button" class="quick-reason-chip quick-reason" data-text="เรียกดูและตรวจสอบความพร้อมประจำปี">เรียกดู</button>
                      <button type="button" class="quick-reason-chip quick-reason" data-text="ต่ออายุ Client Secret ชุดใหม่ 24 เดือน">ต่ออายุรหัส</button>
                      <button type="button" class="quick-reason-chip quick-reason" data-text="เปลี่ยน Client Secret ใหม่">เปลี่ยนรหัส</button>
                      <button type="button" class="quick-reason-chip quick-reason" data-text="อัปเดตการตั้งค่า Redirect URI และสิทธิ์ API">อัปเดตสิทธิ์</button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Action Bar -->
              <div class="d-flex justify-content-between align-items-center pt-3 border-top flex-wrap gap-2">
                <div class="text-muted small">
                  <i class="ti tabler-check text-success me-1"></i>ระบบจะบันทึกค่าลง <code>.env</code> และล้างแคชให้อัตโนมัติทันที
                </div>
                <button type="submit" class="btn btn-primary px-4 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" style="border-radius: 8px;">
                  <i class="ti tabler-device-floppy fs-5"></i>
                  <span>บันทึกการตั้งค่า Azure Credentials</span>
                </button>
              </div>

            </form>
          </div>
        </div>
      </div>

      <!-- Right Column: Quick Setup Guide -->
      <div class="col-lg-5 col-xl-4">
        <!-- Card 1: 4 Steps Guide -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
          <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h6 class="card-title mb-0 fw-bold d-flex align-items-center" style="font-size: 0.95rem;">
              <i class="ti tabler-book text-primary me-2"></i>ขั้นตอนสร้าง / ต่ออายุ Secret ใน 4 ขั้นตอน
            </h6>
          </div>
          <div class="card-body p-3.5">
            <div class="d-flex flex-column gap-3 mb-3">
              <!-- Step 1 -->
              <div class="d-flex align-items-start gap-2.5">
                <span class="guide-step-badge">1</span>
                <div>
                  <strong class="text-dark d-block" style="font-size: 0.85rem;">เข้าสู่ Azure Portal</strong>
                  <div class="text-muted small">เข้า portal.azure.com &gt; Microsoft Entra ID &gt; App registrations</div>
                </div>
              </div>
              <!-- Step 2 -->
              <div class="d-flex align-items-start gap-2.5">
                <span class="guide-step-badge">2</span>
                <div>
                  <strong class="text-dark d-block" style="font-size: 0.85rem;">เลือก Certificates &amp; secrets</strong>
                  <div class="text-muted small">คลิกชื่อแอปของ Kumwell แล้วเลือกเมนู Certificates &amp; secrets</div>
                </div>
              </div>
              <!-- Step 3 -->
              <div class="d-flex align-items-start gap-2.5">
                <span class="guide-step-badge">3</span>
                <div>
                  <strong class="text-dark d-block" style="font-size: 0.85rem;">กด + New client secret</strong>
                  <div class="text-muted small">ตั้งชื่อคำอธิบาย และเลือกอายุสูงสุด เช่น 24 months แล้วกด Add</div>
                </div>
              </div>
              <!-- Step 4 -->
              <div class="d-flex align-items-start gap-2.5">
                <span class="guide-step-badge">4</span>
                <div>
                  <strong class="text-dark d-block" style="font-size: 0.85rem;">คัดลอก Value มาวางในหน้านี้</strong>
                  <div class="text-muted small">คัดลอกค่าจากคอลัมน์ Value (ไม่ใช่ Secret ID) มาวางในช่องด้านซ้าย</div>
                </div>
              </div>
            </div>

            <a href="https://portal.azure.com/#view/Microsoft_AAD_IAM/ActiveDirectoryMenuBlade/~/RegisteredApps" target="_blank" class="btn btn-outline-primary btn-sm w-100 fw-semibold py-2">
              <i class="ti tabler-external-link me-1"></i>เปิด Azure Portal ในแท็บใหม่
            </a>
          </div>
        </div>

        <!-- Card 2: Required Permissions Summary -->
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
          <div class="card-header bg-white py-3 border-bottom">
            <h6 class="card-title mb-0 fw-bold d-flex align-items-center" style="font-size: 0.95rem;">
              <i class="ti tabler-shield-check text-success me-2"></i>สิทธิ์ API Permissions ที่จำเป็น
            </h6>
          </div>
          <div class="card-body p-3.5">
            <div class="d-flex flex-column gap-2">
              <div class="p-2.5 rounded bg-light border d-flex align-items-center justify-content-between">
                <div>
                  <span class="badge bg-primary font-monospace">Mail.Send</span>
                  <small class="text-muted d-block mt-0.5" style="font-size: 0.75rem;">สำหรับส่งอีเมลแจ้งเตือนของระบบ</small>
                </div>
                <span class="badge bg-label-danger py-0.5 px-1.5" style="font-size: 0.7rem;">จำเป็น</span>
              </div>
              <div class="p-2.5 rounded bg-light border d-flex align-items-center justify-content-between">
                <div>
                  <span class="badge bg-secondary font-monospace">User.Read</span>
                  <small class="text-muted d-block mt-0.5" style="font-size: 0.75rem;">อ่านข้อมูลโปรไฟล์ผู้ใช้งานที่ Login</small>
                </div>
                <span class="badge bg-label-secondary py-0.5 px-1.5" style="font-size: 0.7rem;">พื้นฐาน</span>
              </div>
              <div class="p-2.5 rounded bg-light border d-flex align-items-center justify-content-between">
                <div>
                  <span class="badge bg-secondary font-monospace">offline_access</span>
                  <small class="text-muted d-block mt-0.5" style="font-size: 0.75rem;">ขอ Refresh Token ส่งเมลได้ต่อเนื่อง</small>
                </div>
                <span class="badge bg-label-secondary py-0.5 px-1.5" style="font-size: 0.7rem;">ต่อเนื่อง</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ==========================================
       TAB 2: CONNECTED USERS TABLE (แยกตารางออกมาเป็นระเบียบ)
       ========================================== -->
  <div class="tab-pane fade" id="tab-users" role="tabpanel">
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
      <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
          <h5 class="card-title mb-0 fw-bold d-flex align-items-center" style="font-size: 1rem;">
            <i class="ti tabler-users text-primary me-2"></i>บัญชีเจ้าหน้าที่ที่เชื่อมต่อ Microsoft 365 อยู่ในระบบ
          </h5>
          <small class="text-muted">เจ้าหน้าที่ที่เข้าสู่ระบบด้วย Microsoft 365 และได้รับอนุญาตให้ส่งอีเมลแจ้งเตือนผ่าน Microsoft Graph API ได้ทันที</small>
        </div>
        <form action="{{ route('admin-microsoft365-disconnect-all') }}" method="POST" onsubmit="return confirm('ยืนยันยกเลิกการเชื่อมต่อบัญชี Microsoft 365 ของพนักงานทุกคนหรือไม่?');">
          @csrf
          <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
            <i class="ti tabler-unlink me-1"></i>ยกเลิกทุกการเชื่อมต่อ
          </button>
        </form>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 w-100">
          <thead class="table-light">
            <tr>
              <th style="width: 25%;">เจ้าหน้าที่</th>
              <th style="width: 32%;">อีเมล MICROSOFT 365</th>
              <th style="width: 18%;">เชื่อมต่อล่าสุด</th>
              <th style="width: 12%;">สถานะ</th>
              <th style="width: 13%;" class="text-end">จัดการ (ADMIN)</th>
            </tr>
          </thead>
          <tbody>
            @forelse($m365Users as $u)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div class="avatar avatar-sm rounded-circle bg-label-primary d-flex align-items-center justify-content-center fw-bold">
                    {{ mb_substr($u['name'] ?? 'U', 0, 1) }}
                  </div>
                  <div>
                    <span class="fw-bold text-dark d-block">{{ $u['name'] ?? '-' }}</span>
                    @if(($u['emp_code'] ?? '') == (auth()->check() ? auth()->user()->emp_code : ''))
                      <span class="badge bg-label-primary py-0.5 px-1.5" style="font-size: 0.7rem;">คุณ (กำลังใช้งาน)</span>
                    @endif
                  </div>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <svg class="me-2 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 23 23">
                    <path fill="#f35325" d="M1 1h10v10H1z"/>
                    <path fill="#81bc06" d="M12 1h10v10H12z"/>
                    <path fill="#05a6f0" d="M1 12h10v10H1z"/>
                    <path fill="#ffba08" d="M12 12h10v10H12z"/>
                  </svg>
                  <span class="font-monospace fw-semibold text-dark">{{ $u['email'] ?? '-' }}</span>
                </div>
              </td>
              <td>
                <span class="text-muted small">{{ $u['connected_at'] ?? '1 weeks ago' }}</span>
              </td>
              <td>
                <span class="badge bg-label-success d-inline-flex align-items-center py-1 px-2.5">
                  <span class="badge badge-dot bg-success me-1"></span>Active
                </span>
              </td>
              <td class="text-end">
                <form action="{{ route('admin-microsoft365-disconnect-user', $u['emp_code']) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('ต้องการยกเลิกการเชื่อมต่อบัญชี {{ $u['email'] }} หรือไม่?');">
                  @csrf
                  <button type="submit" class="btn btn-xs btn-outline-danger fw-semibold">
                    ยกเลิกการเชื่อมต่อ
                  </button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-4 text-muted">
                ยังไม่มีบัญชีเจ้าหน้าที่เชื่อมต่อ Microsoft 365 ในระบบ
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ==========================================
       TAB 3: SETUP GUIDE & PERMISSIONS
       ========================================== -->
  <div class="tab-pane fade" id="tab-guide" role="tabpanel">
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
          <div class="card-header bg-white py-3 border-bottom">
            <h5 class="card-title mb-0 fw-bold d-flex align-items-center" style="font-size: 1rem;">
              <i class="ti tabler-book-2 text-primary me-2"></i>คู่มือการสร้าง Client Secret ใน Azure Portal
            </h5>
          </div>
          <div class="card-body p-4">
            <div class="d-flex flex-column gap-3.5">
              <div class="p-3 rounded border bg-light">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="guide-step-badge">1</span>
                  <strong class="text-dark">เข้าสู่ Azure Portal</strong>
                </div>
                <p class="text-muted small mb-0 ps-4">
                  ไปที่เว็บไซต์ <a href="https://portal.azure.com" target="_blank" class="fw-semibold">portal.azure.com</a> แล้วล็อกอินด้วยบัญชี Global Admin จากนั้นเลือกเมนู <code>Microsoft Entra ID &gt; App registrations</code>
                </p>
              </div>

              <div class="p-3 rounded border bg-light">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="guide-step-badge">2</span>
                  <strong class="text-dark">เลือกแอปพลิเคชัน Kumwell</strong>
                </div>
                <p class="text-muted small mb-0 ps-4">
                  คลิกที่ชื่อแอปพลิเคชันที่สร้างไว้สำหรับระบบ Document Intranet แล้วคลิกแท็บ <code>Certificates &amp; secrets</code> ที่แถบเมนูด้านซ้าย
                </p>
              </div>

              <div class="p-3 rounded border bg-light">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="guide-step-badge">3</span>
                  <strong class="text-dark">สร้าง Client Secret ใหม่</strong>
                </div>
                <p class="text-muted small mb-0 ps-4">
                  คลิกปุ่ม <code>+ New client secret</code> กรอก Description เช่น <code>Kumwell-M365-2026</code> เลือกอายุการใช้งาน เช่น <code>24 months</code> แล้วกด <code>Add</code>
                </p>
              </div>

              <div class="p-3 rounded border bg-light">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="guide-step-badge">4</span>
                  <strong class="text-dark">คัดลอกค่า Value มาใส่ในระบบ</strong>
                </div>
                <p class="text-muted small mb-0 ps-4">
                  คัดลอกข้อความในคอลัมน์ <strong>Value</strong> ทันที (ไม่ใช่ Secret ID) นำมาวางลงในช่อง <code>Client Secret</code> แล้วกดปุ่มบันทึก
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
          <div class="card-header bg-white py-3 border-bottom">
            <h5 class="card-title mb-0 fw-bold d-flex align-items-center" style="font-size: 1rem;">
              <i class="ti tabler-shield-lock text-success me-2"></i>รายละเอียดสิทธิ์ Microsoft Graph API ที่จำเป็น
            </h5>
          </div>
          <div class="card-body p-4">
            <div class="d-flex flex-column gap-3">
              <div class="p-3 rounded border bg-light">
                <div class="d-flex align-items-center justify-content-between mb-1.5">
                  <span class="badge bg-primary font-monospace fs-6">Mail.Send</span>
                  <span class="badge bg-label-danger py-0.5 px-2">จำเป็นสูงสุด (Mandatory)</span>
                </div>
                <div class="fw-semibold text-dark mb-1">อนุญาตให้แอปพลิเคชันส่งอีเมลในนามผู้ใช้งาน</div>
                <p class="text-muted small mb-0">ใช้สำหรับส่งอีเมลแจ้งเตือนการขึ้นทะเบียนเอกสาร (DAR), การแจกจ่ายเอกสาร และการแจ้งเตือนงานสอบเทียบเครื่องมือวัด</p>
              </div>

              <div class="p-3 rounded border bg-light">
                <div class="d-flex align-items-center justify-content-between mb-1.5">
                  <span class="badge bg-secondary font-monospace fs-6">User.Read</span>
                  <span class="badge bg-label-info py-0.5 px-2">สิทธิ์ทั่วไป (Basic)</span>
                </div>
                <div class="fw-semibold text-dark mb-1">อนุญาตให้อ่านโปรไฟล์และชื่อผู้ใช้งาน</div>
                <p class="text-muted small mb-0">ใช้สำหรับดึงชื่อ, อีเมล, แผนก และรูปโปรไฟล์ของพนักงานที่ Login ผ่านระบบ Single Sign-On</p>
              </div>

              <div class="p-3 rounded border bg-light">
                <div class="d-flex align-items-center justify-content-between mb-1.5">
                  <span class="badge bg-secondary font-monospace fs-6">offline_access</span>
                  <span class="badge bg-label-success py-0.5 px-2">ความต่อเนื่อง (Refresh Token)</span>
                </div>
                <div class="fw-semibold text-dark mb-1">อนุญาตให้ขอ Refresh Token อัตโนมัติ</div>
                <p class="text-muted small mb-0">ช่วยให้ระบบสามารถต่ออายุ Token และส่งอีเมลได้ต่อเนื่องตลอด 24 ชั่วโมง โดยไม่ต้องให้ผู้ใช้ล็อกอินใหม่ทุกครั้ง</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==========================================
       TAB 4: AUDIT LOGS TIMELINE
       ========================================== -->
  <div class="tab-pane fade" id="tab-audit" role="tabpanel">
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
      <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
        <div>
          <h5 class="card-title mb-0 fw-bold d-flex align-items-center" style="font-size: 1rem;">
            <i class="ti tabler-history text-primary me-2"></i>ประวัติการแก้ไขและต่ออายุ Client Secret
          </h5>
          <small class="text-muted">บันทึกประวัติการเปลี่ยนแปลงการตั้งค่า Azure Credentials ย้อนหลัง</small>
        </div>
        <span class="badge bg-label-primary font-monospace">{{ count($changeLogs) }} รายการ</span>
      </div>

      <div class="card-body p-4">
        <div class="row g-3">
          @forelse($changeLogs as $log)
          <div class="col-md-6 col-12">
            <div class="p-3 rounded-3 border bg-white shadow-xs h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                  <div class="avatar avatar-xs">
                    <span class="avatar-initial rounded-circle bg-label-primary fw-bold" style="font-size: 0.72rem;">
                      {{ mb_substr($log['user_name'] ?? 'U', 0, 1) }}
                    </span>
                  </div>
                  <span class="fw-bold text-dark small">{{ $log['user_name'] ?? 'ผู้ดูแลระบบ' }}</span>
                </div>
                <small class="text-muted" style="font-size: 0.75rem;">{{ $log['time_ago'] ?? 'เมื่อสักครู่' }}</small>
              </div>
              
              <div class="text-dark small mb-2 fw-semibold">
                {{ $log['action'] ?? '-' }}
              </div>

              <div class="mb-2">
                <span class="badge bg-label-primary py-1 px-2 font-monospace" style="font-size: 0.75rem;">
                  <i class="ti tabler-calendar-event me-1"></i>{{ $log['badge'] ?? '-' }}
                </span>
              </div>

              <div class="d-flex align-items-center justify-content-between pt-2 border-top text-muted" style="font-size: 0.74rem;">
                <span><i class="ti tabler-clock me-1"></i>{{ $log['date'] ?? '-' }}</span>
                <span><i class="ti tabler-shield-check text-success me-1"></i>บันทึก Log แล้ว</span>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-4 text-muted small">
            ยังไม่มีประวัติการแก้ไขการตั้งค่า
          </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

</div>

@endsection

@section('page-script')
<script>
function toggleSecretVisibility(inputId) {
  const input = document.getElementById(inputId);
  const icon = document.getElementById(inputId + '_icon');
  if (input.type === 'password') {
    input.type = 'text';
    if (icon) {
      icon.classList.remove('tabler-eye');
      icon.classList.add('tabler-eye-off');
    }
  } else {
    input.type = 'password';
    if (icon) {
      icon.classList.remove('tabler-eye-off');
      icon.classList.add('tabler-eye');
    }
  }
}

document.addEventListener('DOMContentLoaded', function() {
  // Quick reason chips filler
  document.querySelectorAll('.quick-reason').forEach(btn => {
    btn.addEventListener('click', function() {
      const text = this.getAttribute('data-text');
      const input = document.getElementById('change_reason');
      if (input) {
        input.value = text;
        input.focus();
      }
    });
  });

  // Copy Buttons
  document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const targetId = this.getAttribute('data-target');
      const targetInput = document.getElementById(targetId);
      if (targetInput) {
        let val = targetInput.value;
        if (targetInput.type === 'password' && val.includes('••••')) {
          alert('ไม่สามารถคัดลอกรหัสผ่านที่ถูกปิดบังได้ กรุณากรอกรหัสใหม่หากต้องการเปลี่ยน');
          return;
        }
        navigator.clipboard.writeText(val).then(() => {
          const originalHtml = this.innerHTML;
          this.innerHTML = '<i class="ti tabler-check me-1 text-success"></i>คัดลอกแล้ว';
          setTimeout(() => {
            this.innerHTML = originalHtml;
          }, 2000);
        });
      }
    });
  });

  // Edit Redirect URI Toggle
  const btnEditRedirect = document.getElementById('btnEditRedirectUri');
  const inputRedirect = document.getElementById('m365_redirect_uri');
  if (btnEditRedirect && inputRedirect) {
    btnEditRedirect.addEventListener('click', function() {
      if (inputRedirect.hasAttribute('readonly')) {
        inputRedirect.removeAttribute('readonly');
        inputRedirect.classList.remove('bg-light');
        inputRedirect.focus();
        btnEditRedirect.innerHTML = '<i class="ti tabler-lock me-1"></i>ล็อก URL';
      } else {
        inputRedirect.setAttribute('readonly', 'readonly');
        inputRedirect.classList.add('bg-light');
        btnEditRedirect.innerHTML = '<i class="ti tabler-edit me-1"></i>แก้ไข';
      }
    });
  }

  // Test Token AJAX
  const btnTestToken = document.getElementById('btnTestGraphToken');
  const resultDiv = document.getElementById('tokenTestResult');

  if (btnTestToken && resultDiv) {
    btnTestToken.addEventListener('click', function() {
      btnTestToken.disabled = true;
      btnTestToken.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>กำลังทดสอบ...';
      resultDiv.className = 'alert alert-info d-flex align-items-center mb-4';
      resultDiv.innerHTML = '<i class="ti tabler-loader me-2"></i>กำลังตรวจสอบการเชื่อมต่อกับ Microsoft Entra ID...';
      resultDiv.classList.remove('d-none');

      fetch('{{ route("admin-microsoft365-test-token") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(res => res.json())
      .then(data => {
        btnTestToken.disabled = false;
        btnTestToken.innerHTML = '<i class="ti tabler-bolt me-1"></i>ทดสอบการเชื่อมต่อ Azure';
        if (data.success) {
          resultDiv.className = 'alert alert-success d-flex align-items-center mb-4';
          resultDiv.innerHTML = '<i class="ti tabler-circle-check me-2 fs-4"></i><div><strong>สำเร็จ:</strong> ' + data.message + '</div>';
        } else {
          resultDiv.className = 'alert alert-danger d-flex align-items-center mb-4';
          resultDiv.innerHTML = '<i class="ti tabler-alert-circle me-2 fs-4"></i><div><strong>ข้อผิดพลาด:</strong> ' + data.message + '</div>';
        }
      })
      .catch(err => {
        btnTestToken.disabled = false;
        btnTestToken.innerHTML = '<i class="ti tabler-bolt me-1"></i>ทดสอบการเชื่อมต่อ Azure';
        resultDiv.className = 'alert alert-danger d-flex align-items-center mb-4';
        resultDiv.innerHTML = '<i class="ti tabler-alert-circle me-2 fs-4"></i><div>เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์</div>';
      });
    });
  }
});
</script>
@endsection
