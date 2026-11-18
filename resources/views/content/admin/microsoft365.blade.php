@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'ตั้งค่า Microsoft 365 (Azure Entra ID) - Document Information Intranet')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
  <ol class="breadcrumb mb-2 text-muted small">
    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-muted">หน้าหลัก</a></li>
    <li class="breadcrumb-item"><a href="#" class="text-muted">ตั้งค่าระบบ</a></li>
    <li class="breadcrumb-item active text-primary fw-semibold">Microsoft 365 &amp; Azure Entra ID</li>
  </ol>
</nav>

<!-- Page Header Matching Screenshot -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <div class="d-flex align-items-center gap-3">
    <div class="rounded-3 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" 
         style="width: 48px; height: 48px; background: linear-gradient(135deg, #0078d4 0%, #005a9e 100%); color: white;">
      <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 23 23">
        <path fill="#fff" d="M1 1h10v10H1zM12 1h10v10H12zM1 12h10v10H1zM12 12h10v10H12z"/>
      </svg>
    </div>
    <div>
      <h4 class="fw-bold mb-0 text-dark">
        ตั้งค่า Microsoft 365 (Azure Entra ID)
      </h4>
      <p class="text-muted small mb-0">
        จัดการ Application (Client) ID, Client Secret และตรวจสอบวันหมดอายุของ Secret สำหรับส่งอีเมลผ่าน Microsoft Graph API
      </p>
    </div>
  </div>

  <div class="d-flex align-items-center gap-2">
    @if($graphStatus['status'] === 'connected')
      <span class="badge bg-label-success px-3 py-2 fw-semibold d-inline-flex align-items-center">
        <span class="badge badge-dot bg-success me-2"></span>พร้อมใช้งาน (Connect)
      </span>
    @else
      <span class="badge bg-label-warning text-dark px-3 py-2 fw-semibold d-inline-flex align-items-center">
        <span class="badge badge-dot bg-warning me-2"></span>รอกำหนดค่า (Not Connected)
      </span>
    @endif

    <span class="badge bg-label-primary px-3 py-2 fw-semibold d-inline-flex align-items-center">
      <i class="ti tabler-calendar-time me-1.5 fs-5"></i>คงเหลือ {{ $daysRemaining ?? 695 }} วัน
    </span>
  </div>
</div>

<!-- Flash Alerts -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center" role="alert">
  <i class="ti tabler-circle-check me-2 fs-4"></i>
  <div>{{ session('success') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-4 d-flex align-items-center" role="alert">
  <i class="ti tabler-alert-circle me-2 fs-4"></i>
  <div>{{ session('error') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Top 4 Summary Cards (KPI Cards) -->
<div class="row g-3 mb-4">
  <!-- Card 1: สถานะการเชื่อมต่อ -->
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md rounded-3 bg-label-primary d-flex align-items-center justify-content-center p-2 flex-shrink-0">
          <i class="ti tabler-cloud text-primary fs-3"></i>
        </div>
        <div class="flex-grow-1 overflow-hidden">
          <span class="text-muted small fw-semibold d-block mb-0 text-truncate">สถานะการเชื่อมต่อ</span>
          <h5 class="mb-0 fw-bold text-dark text-truncate">Microsoft Entra ID</h5>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 2: บัญชีที่เชื่อมต่อแล้ว -->
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md rounded-3 bg-label-success d-flex align-items-center justify-content-center p-2 flex-shrink-0">
          <i class="ti tabler-shield-lock text-success fs-3"></i>
        </div>
        <div class="flex-grow-1 overflow-hidden">
          <span class="text-muted small fw-semibold d-block mb-0 text-truncate">บัญชีที่เชื่อมต่อแล้ว</span>
          <h5 class="mb-0 fw-bold text-success text-truncate">{{ count($m365Users) }} บัญชีพนักงาน</h5>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 3: วันหมดอายุ Secret -->
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md rounded-3 bg-label-info d-flex align-items-center justify-content-center p-2 flex-shrink-0">
          <i class="ti tabler-calendar-event text-info fs-3"></i>
        </div>
        <div class="flex-grow-1 overflow-hidden">
          <span class="text-muted small fw-semibold d-block mb-0 text-truncate">วันหมดอายุ Secret</span>
          <h5 class="mb-0 fw-bold text-dark text-truncate">
            {{ !empty($m365Config['secret_expires_at']) ? date('d/m/Y', strtotime($m365Config['secret_expires_at'])) : '23/09/2028' }}
            <small class="text-primary fw-semibold fs-6" style="font-size: 0.78rem !important;">(เหลือ {{ $daysRemaining ?? 695 }} วัน)</small>
          </h5>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 4: ช่องทางการส่ง -->
  <div class="col-xl-3 col-sm-6">
    <div class="card h-100 border-0 shadow-sm bg-white p-3">
      <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-md rounded-3 bg-label-secondary d-flex align-items-center justify-content-center p-2 flex-shrink-0">
          <i class="ti tabler-mail-fast text-secondary fs-3"></i>
        </div>
        <div class="flex-grow-1 overflow-hidden">
          <span class="text-muted small fw-semibold d-block mb-0 text-truncate">ช่องทางการส่ง</span>
          <h5 class="mb-0 fw-bold text-dark text-truncate">Microsoft Graph API</h5>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Main Content Grid -->
<div class="row g-4">
  <!-- ฝั่งซ้าย: ข้อมูลการกำหนดค่า Azure App Credentials + ตารางบัญชีเจ้าหน้าที่ -->
  <div class="col-lg-7">
          <!-- กล่องที่ 1: ข้อมูลการกำหนดค่า Azure App Credentials -->
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white pb-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
              <div>
                <h5 class="card-title mb-0 fw-bold d-flex align-items-center">
                  <i class="ti tabler-key text-primary me-2"></i>ข้อมูลการกำหนดค่า Azure App Credentials
                </h5>
                <small class="text-muted">แก้ไขค่าและบันทึกจะมีผลต่อระบบการเชื่อมต่อทันที</small>
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary" id="btnTestGraphToken">
                <i class="ti tabler-bolt me-1"></i>ทดสอบการเชื่อมต่อ Azure
              </button>
            </div>

            <div class="card-body pt-4">
              <div id="tokenTestResult" class="mb-3 d-none"></div>

              <form action="{{ route('admin-microsoft365-config-update') }}" method="POST">
                @csrf

                <!-- 1. Application (Client) ID -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label fw-semibold mb-0">Application (Client) ID <span class="text-danger">*</span></label>
                    <button type="button" class="btn btn-xs btn-label-secondary copy-btn" data-target="m365_client_id">
                      <i class="ti tabler-copy me-1"></i>คัดลอก
                    </button>
                  </div>
                  <input type="text" name="microsoft_365_client_id" id="m365_client_id" class="form-control font-monospace" 
                         value="{{ $m365Config['client_id'] }}" placeholder="เช่น 975f2f3-b559-4c7a-9fc3-34c099766f3b" required>
                  <div class="form-text small text-muted">ได้มาจาก Azure Portal &gt; Microsoft Entra ID &gt; App registrations &gt; Overview</div>
                </div>

                <!-- 2. Client Secret (Value) -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center gap-1.5">
                      <label class="form-label fw-semibold mb-0">Client Secret (Value) <span class="text-danger">*</span></label>
                      <span class="badge bg-label-success py-0.5 px-1.5" style="font-size: 0.72rem;">สิทธิ์ Admin</span>
                    </div>
                    <div class="d-flex gap-1">
                      <button type="button" class="btn btn-xs btn-label-secondary" onclick="toggleSecretVisibility('m365_client_secret')">
                        <i class="ti tabler-eye" id="m365_client_secret_icon"></i> ซ่อน/แสดง
                      </button>
                      <button type="button" class="btn btn-xs btn-label-secondary copy-btn" data-target="m365_client_secret">
                        <i class="ti tabler-copy me-1"></i>คัดลอก
                      </button>
                    </div>
                  </div>
                  <input type="password" name="microsoft_365_client_secret" id="m365_client_secret" class="form-control font-monospace" 
                         value="{{ $m365Config['client_secret'] ? '••••••••••••••••••••••••••••••••••••••••' : '' }}" 
                         placeholder="กรอก Client Secret Value ใหม่เมื่อต้องการเปลี่ยนแปลง">
                  
                  <div class="alert alert-warning py-2 px-3 small mt-2 mb-0 d-flex align-items-start" style="background-color: #fff9db; border-color: #ffe066;">
                    <i class="ti tabler-alert-triangle text-warning me-2 fs-5 flex-shrink-0 mt-0.5"></i>
                    <div class="text-dark small">
                      <strong>คำเตือน:</strong> นำมาจากคอลัมน์ <strong>Value</strong> เท่านั้น (ไม่ใช่ Secret ID) ระบบจะบันทึกแบบปลอดภัยลง .env ตัวอย่างค่าที่มาจากหน้าแท็บ Certificates &amp; secrets ของ Azure
                    </div>
                  </div>
                </div>

                <!-- 3. Directory (Tenant) ID -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label fw-semibold mb-0">Directory (Tenant) ID <span class="text-danger">*</span></label>
                    <div class="d-flex gap-1">
                      <button type="button" class="btn btn-xs btn-label-info" onclick="document.getElementById('m365_tenant_id').value='common'">
                        ใช้ 'common' (ทุกองค์กร)
                      </button>
                      <button type="button" class="btn btn-xs btn-label-secondary copy-btn" data-target="m365_tenant_id">
                        <i class="ti tabler-copy me-1"></i>คัดลอก
                      </button>
                    </div>
                  </div>
                  <input type="text" name="microsoft_365_tenant_id" id="m365_tenant_id" class="form-control font-monospace" 
                         value="{{ $m365Config['tenant_id'] }}" placeholder="เช่น aed5dd7a-beec-4ce4-b204-a5bbc71b2748" required>
                  <div class="form-text small text-muted">ระบุ Tenant ID เฉพาะขององค์กร Kumwell หรือปล่อยว่างเพื่อใช้ common สำหรับ Multi-Tenant</div>
                </div>

                <!-- 4. Redirect URI (Callback URL) -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center gap-1.5">
                      <label class="form-label fw-semibold mb-0">Redirect URI (Callback URL) <span class="text-danger">*</span></label>
                      <span class="badge bg-label-info py-0.5 px-1.5" style="font-size: 0.72rem;">อัตโนมัติ</span>
                    </div>
                    <div class="d-flex gap-1">
                      <button type="button" class="btn btn-xs btn-label-secondary" id="btnEditRedirectUri">
                        <i class="ti tabler-edit me-1"></i>แก้ไข URL
                      </button>
                      <button type="button" class="btn btn-xs btn-label-secondary copy-btn" data-target="m365_redirect_uri">
                        <i class="ti tabler-copy me-1"></i>คัดลอก URL
                      </button>
                    </div>
                  </div>
                  <input type="text" name="microsoft_365_redirect_uri" id="m365_redirect_uri" class="form-control font-monospace bg-light" 
                         value="{{ $m365Config['redirect_uri'] }}" readonly required>
                  <div class="form-text small text-muted">
                    <i class="ti tabler-info-circle me-1"></i>นำ URL นี้ไปบันทึกไว้ในช่อง "Web Redirect URIs" ที่หน้าแท็บ Azure Portal &gt; Authentication &gt; Redirect URIs (Single-page app หรือ Web)
                  </div>
                </div>

                <!-- 5. วันหมดอายุของ Client Secret -->
                <div class="mb-3">
                  <label class="form-label fw-semibold mb-1">
                    วันหมดอายุของ Client Secret (Secret Expiry Date) <span class="text-muted small fw-normal">(แจ้งเตือนล่วงหน้า)</span>
                  </label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="ti tabler-calendar"></i></span>
                    <input type="date" name="microsoft_365_secret_expires_at" id="m365_secret_expires_at" class="form-control font-monospace" 
                           value="{{ $m365Config['secret_expires_at'] ?? '2028-09-23' }}">
                  </div>
                  <div class="form-text small text-muted">ระบุวันหมดอายุตามที่ระบุใน Azure Portal ระบบจะแจ้งเตือนล่วงหน้าเมื่อใกล้หมดอายุ 30 วัน เพื่อไม่ให้กระทบต่อระบบงาน</div>
                </div>

                <!-- 6. สาเหตุการบันทึก / Change (Reason for Changes) -->
                <div class="mb-4">
                  <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
                    <label class="form-label fw-semibold mb-0">
                      สาเหตุการบันทึก / Change (Reason for Changes) <span class="text-danger">*</span> <span class="text-muted small fw-normal">(ระบุทุกครั้งที่มีการเปลี่ยนค่า)</span>
                    </label>
                    <div class="d-flex gap-1 flex-wrap">
                      <button type="button" class="btn btn-xs btn-label-secondary quick-reason" data-text="เรียกดูและตรวจสอบความพร้อมประจำปี">เรียกดู</button>
                      <button type="button" class="btn btn-xs btn-label-secondary quick-reason" data-text="ต่ออายุ Client Secret ชุดใหม่ 24 เดือน">ต่ออายุรหัส</button>
                      <button type="button" class="btn btn-xs btn-label-secondary quick-reason" data-text="เปลี่ยน Client Secret ใหม่เนื่องจากรหัสเดิมใกล้หมดอายุ">เปลี่ยนรหัสใหม่</button>
                      <button type="button" class="btn btn-xs btn-label-secondary quick-reason" data-text="อัปเดตการตั้งค่า Redirect URI และสิทธิ์ API">อัปเดตการตั้งค่า</button>
                    </div>
                  </div>
                  <input type="text" name="change_reason" id="change_reason" class="form-control" 
                         placeholder="กรุณาระบุหมายเหตุ เช่น ต่ออายุ Client Secret ชุดใหม่ 24 เดือน, ย้าย Redirect URI ฯลฯ">
                  <div class="form-text small text-muted">บันทึกลง Log Audit เพื่อตรวจสอบย้อนหลังและให้ผู้ดูแลระบบท่านอื่นทราบวัตถุประสงค์ในการแก้ไข</div>
                </div>

                <!-- Footer Action -->
                <div class="d-flex justify-content-between align-items-center pt-3 border-top flex-wrap gap-2">
                  <div class="text-muted small">
                    <i class="ti tabler-info-circle me-1"></i>ระบบจะบันทึกค่าลงไฟล์ <code>.env</code> และล้างแคชโดยอัตโนมัติ
                  </div>
                  <button type="submit" class="btn btn-primary px-4 shadow-sm" style="background-color: #5b50e0; border-color: #5b50e0;">
                    <i class="ti tabler-device-floppy me-1.5"></i>บันทึกการตั้งค่า
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- กล่องที่ 2: บัญชีเจ้าหน้าที่เชื่อมต่อ Microsoft 365 อยู่ในระบบ -->
          <div class="card border-0 shadow-sm">
            <div class="card-header bg-white pb-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
              <div>
                <h5 class="card-title mb-0 fw-bold d-flex align-items-center">
                  <i class="ti tabler-users text-primary me-2"></i>บัญชีเจ้าหน้าที่เชื่อมต่อ Microsoft 365 อยู่ในระบบ
                </h5>
                <small class="text-muted">เจ้าหน้าที่เข้าสู่ระบบด้วย Microsoft 365 และได้รับอนุญาตให้ส่งอีเมลผ่าน Microsoft Graph API ได้ทันที</small>
              </div>
              <form action="{{ route('admin-microsoft365-disconnect-all') }}" method="POST" onsubmit="return confirm('ยืนยันยกเลิกการเชื่อมต่อบัญชี Microsoft 365 ของพนักงานทุกคนหรือไม่?');">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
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
                        <span class="fw-bold text-dark fs-6">{{ $u['name'] ?? '-' }}</span>
                        @if(($u['emp_code'] ?? '') == (auth()->check() ? auth()->user()->emp_code : ''))
                          <span class="badge bg-label-primary py-0.5 px-1.5" style="font-size: 0.72rem;">คุณ</span>
                        @endif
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
                      <span class="badge bg-label-success d-inline-flex align-items-center py-1 px-2">
                        <span class="badge badge-dot bg-success me-1"></span>Active
                      </span>
                    </td>
                    <td class="text-end">
                      <form action="{{ route('admin-microsoft365-disconnect-user', $u['emp_code']) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('ต้องการยกเลิกการเชื่อมต่อบัญชี {{ $u['email'] }} หรือไม่?');">
                        @csrf
                        <button type="submit" class="btn btn-xs btn-outline-danger">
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

        <!-- ฝั่งขวา: คำแนะนำการสร้าง Secret + สิทธิ์ Permissions + ประวัติ Audit Log -->
        <div class="col-lg-5">
          <!-- กล่อง R1: ขั้นตอนสร้างและต่ออายุ Client Secret -->
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white pb-3 border-bottom">
              <h6 class="card-title mb-0 fw-bold d-flex align-items-center">
                <i class="ti tabler-book text-primary me-2"></i>ขั้นตอนสร้างและต่ออายุ Client Secret
              </h6>
            </div>
            <div class="card-body pt-3">
              <p class="text-muted small mb-3">
                เมื่อ Client secret หมดอายุการใช้งาน (ปกติทุกๆ 6 เดือน หรือ 1-2 ปี) เจ้าหน้าที่ผู้มีสิทธิ์สามารถสร้างรหัสใหม่ได้ตามขั้นตอนนี้:
              </p>

              <div class="d-flex flex-column gap-3 mb-3">
                <!-- Step 1 -->
                <div class="d-flex align-items-start gap-2.5">
                  <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 24px; height: 24px;">
                    1
                  </div>
                  <div class="small">
                    <strong class="text-dark">เข้าสู่ Azure Portal</strong>
                    <div class="text-muted" style="font-size: 0.78rem;">ไปที่ portal.azure.com &gt; Microsoft Entra ID &gt; App registrations</div>
                  </div>
                </div>

                <!-- Step 2 -->
                <div class="d-flex align-items-start gap-2.5">
                  <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 24px; height: 24px;">
                    2
                  </div>
                  <div class="small">
                    <strong class="text-dark">เลือก Certificates &amp; secrets</strong>
                    <div class="text-muted" style="font-size: 0.78rem;">คลิกที่ชื่อแอปของ Kumwell ที่ใช้ แล้วเลือกเมนู Certificates &amp; secrets ในแถบด้านซ้าย</div>
                  </div>
                </div>

                <!-- Step 3 -->
                <div class="d-flex align-items-start gap-2.5">
                  <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 24px; height: 24px;">
                    3
                  </div>
                  <div class="small">
                    <strong class="text-dark">กด + New client secret</strong>
                    <div class="text-muted" style="font-size: 0.78rem;">ตั้งคำอธิบาย เช่น Kumwell - M365 - 2026 เลือกมีอายุสูงสุด เช่น 24 months แล้วกด Add</div>
                  </div>
                </div>

                <!-- Step 4 -->
                <div class="d-flex align-items-start gap-2.5">
                  <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 24px; height: 24px;">
                    4
                  </div>
                  <div class="small">
                    <strong class="text-dark">คัดลอก Value มาวางในหน้านี้</strong>
                    <div class="text-muted" style="font-size: 0.78rem;">คัดลอกค่าจากคอลัมน์ Value (ไม่ใช่ Secret ID) นำมาวางในช่อง Client Secret ด้านซ้าย แล้วกด บันทึกการตั้งค่า</div>
                  </div>
                </div>
              </div>

              <a href="https://portal.azure.com/#view/Microsoft_AAD_IAM/ActiveDirectoryMenuBlade/~/RegisteredApps" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                <i class="ti tabler-external-link me-1"></i>เปิด Azure Portal ในแท็บใหม่
              </a>
            </div>
          </div>

          <!-- กล่อง R2: สิทธิ์ Delegated Permissions ที่จำเป็น -->
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white pb-3 border-bottom">
              <h6 class="card-title mb-0 fw-bold d-flex align-items-center">
                <i class="ti tabler-shield-check text-success me-2"></i>สิทธิ์ Delegated Permissions ที่จำเป็น
              </h6>
            </div>
            <div class="card-body pt-3">
              <p class="text-muted small mb-3">
                ใน Azure App Registration &gt; API permissions ต้องมีสิทธิ์ Microsoft Graph เหล่านี้:
              </p>

              <div class="d-flex flex-column gap-2.5">
                <div class="p-2.5 rounded bg-light border">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="badge bg-primary font-monospace">Mail.Send</span>
                    <span class="badge bg-label-danger py-0.5 px-1.5" style="font-size: 0.7rem;">จำเป็น</span>
                  </div>
                  <small class="text-muted d-block" style="font-size: 0.78rem;">สำหรับส่งอีเมลแจ้งเตือนของระบบ</small>
                </div>

                <div class="p-2.5 rounded bg-light border">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="badge bg-secondary font-monospace">User.Read</span>
                    <span class="badge bg-label-secondary py-0.5 px-1.5" style="font-size: 0.7rem;">พื้นฐาน</span>
                  </div>
                  <small class="text-muted d-block" style="font-size: 0.78rem;">อ่านโปรไฟล์พื้นฐานและข้อมูลผู้ใช้งานที่ล็อกอิน</small>
                </div>

                <div class="p-2.5 rounded bg-light border">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="badge bg-secondary font-monospace">offline_access</span>
                    <span class="badge bg-label-secondary py-0.5 px-1.5" style="font-size: 0.7rem;">ต่อเนื่อง</span>
                  </div>
                  <small class="text-muted d-block" style="font-size: 0.78rem;">ขอ Refresh Token เพื่อให้ระบบส่งเมลได้ต่อเนื่องโดยไม่ต้อง Login ใหม่ทุกรอบ</small>
                </div>
              </div>
            </div>
          </div>

          <!-- กล่อง R3: ประวัติการแก้ไขและข้อมูลหมดอายุ (Audit Log) -->
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white pb-3 border-bottom d-flex align-items-center justify-content-between">
              <h6 class="card-title mb-0 fw-bold d-flex align-items-center">
                <i class="ti tabler-history text-primary me-2"></i>ประวัติการแก้ไขและข้อมูลหมดอายุ
              </h6>
              <span class="badge bg-label-primary font-monospace">{{ count($changeLogs) }} รายการ</span>
            </div>
            <div class="card-body pt-3">
              <div class="d-flex flex-column gap-3">
                @forelse($changeLogs as $log)
                <div class="p-3 rounded border bg-white shadow-xs">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                      <div class="avatar avatar-xs">
                        <span class="avatar-initial rounded-circle bg-label-primary fw-bold" style="font-size: 0.7rem;">
                          {{ mb_substr($log['user_name'] ?? 'U', 0, 1) }}
                        </span>
                      </div>
                      <span class="fw-bold text-dark small">{{ $log['user_name'] ?? 'ผู้ดูแลระบบ' }}</span>
                    </div>
                    <small class="text-muted" style="font-size: 0.75rem;">{{ $log['time_ago'] ?? 'เมื่อสักครู่' }}</small>
                  </div>
                  
                  <div class="text-dark small mb-2">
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
                @empty
                <div class="text-center py-4 text-muted small">
                  ยังไม่มีประวัติการแก้ไขการตั้งค่า
                </div>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>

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
        btnEditRedirect.innerHTML = '<i class="ti tabler-edit me-1"></i>แก้ไข URL';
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
      resultDiv.className = 'alert alert-info d-flex align-items-center mb-3';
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
          resultDiv.className = 'alert alert-success d-flex align-items-center mb-3';
          resultDiv.innerHTML = '<i class="ti tabler-circle-check me-2 fs-5"></i><div><strong>สำเร็จ:</strong> ' + data.message + '</div>';
        } else {
          resultDiv.className = 'alert alert-danger d-flex align-items-center mb-3';
          resultDiv.innerHTML = '<i class="ti tabler-alert-circle me-2 fs-5"></i><div><strong>ข้อผิดพลาด:</strong> ' + data.message + '</div>';
        }
      })
      .catch(err => {
        btnTestToken.disabled = false;
        btnTestToken.innerHTML = '<i class="ti tabler-bolt me-1"></i>ทดสอบการเชื่อมต่อ Azure';
        resultDiv.className = 'alert alert-danger d-flex align-items-center mb-3';
        resultDiv.innerHTML = '<i class="ti tabler-alert-circle me-2 fs-5"></i><div>เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์</div>';
      });
    });
  }
});
</script>
@endsection
