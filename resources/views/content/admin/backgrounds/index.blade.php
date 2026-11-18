@php
  $configData = Helper::appClasses();
  $newsBg = $settings['news_hero'] ?? [];
  $portalBg = $settings['portal_hero'] ?? [];
  $activeTab = $activeTab ?? 'portal';

  $defaultPortalImg = asset('assets/img/portal/kumwell_dcc_hero_banner.jpg');
  $currentPortalImg = !empty($portalBg['image_url']) 
    ? (str_starts_with($portalBg['image_url'], 'http') ? $portalBg['image_url'] : asset($portalBg['image_url']))
    : $defaultPortalImg;

  $portalOverlay = (int)($portalBg['overlay_opacity'] ?? 70);
  $portalOverlayMid = $portalOverlay / 100;
  $portalOverlayStart = max(0, round($portalOverlayMid - 0.35, 2));
  $portalOverlayEnd = min(1, round($portalOverlayMid + 0.13, 2));
@endphp

@extends('layouts/layoutMaster')
@section('title', 'เปลี่ยนรูปภาพพื้นหลังแบนเนอร์หน้าแรก - Kumwell Intranet')

@section('page-style')
<style>
  /* Preset Selection Card */
  .preset-choice-card {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    background: #ffffff;
    padding: 10px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    text-align: left;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .preset-choice-card:hover {
    border-color: #0284c7;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(2, 132, 199, 0.12);
  }
  .preset-choice-card.active {
    border-color: #0284c7 !important;
    background-color: #f0f9ff !important;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.2), 0 8px 20px rgba(2, 132, 199, 0.15) !important;
  }
  .preset-choice-card .check-circle {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    color: transparent;
    transition: all 0.2s ease;
    z-index: 2;
  }
  .preset-choice-card.active .check-circle {
    background: #0284c7;
    border-color: #0284c7;
    color: #ffffff;
    transform: scale(1.08);
  }

  /* Upload Dropzone Box */
  .simple-upload-box {
    border: 2px dashed #93c5fd;
    background: #f8fbff;
    border-radius: 12px;
    padding: 24px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .simple-upload-box:hover {
    border-color: #0284c7;
    background: #f0f7ff;
  }

  /* Preview Frame matching Image 2 */
  .portal-mockup-frame {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 8px 28px rgba(15, 23, 42, 0.12);
    border: 1px solid #cbd5e1;
    background: #031429;
  }

  .portal-mockup-navbar {
    background: #000000;
    color: #ffffff;
    padding: 8px 18px;
    font-size: 0.78rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 2px solid #ef4444;
  }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-1 d-flex align-items-center text-dark">
      <span class="badge bg-label-primary p-2 rounded-2 me-2">
        <i class="ti tabler-photo-edit fs-3"></i>
      </span>
      เปลี่ยนรูปภาพพื้นหลังแบนเนอร์หน้าแรก
    </h4>
    <p class="text-muted mb-0 small">
      เลือกรูปภาพที่ต้องการ หรืออัปโหลดภาพใหม่จากคอมพิวเตอร์ แล้วกด <strong>"บันทึกรูปภาพพื้นหลัง"</strong>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm shadow-xs fw-semibold">
      <i class="ti tabler-external-link me-1"></i>ดูหน้าแรกจริง (รูปที่ 2)
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible d-flex align-items-center mb-3 shadow-xs" role="alert">
    <i class="ti tabler-circle-check fs-4 me-2"></i>
    <div class="flex-grow-1 fw-bold">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Tabs Pill (Simple Switch) -->
<ul class="nav nav-pills mb-3 gap-2" role="tablist">
  <li class="nav-item">
    <button class="nav-link {{ $activeTab === 'portal' ? 'active' : '' }} fw-semibold px-4 py-2" id="tab-portal-link" data-bs-toggle="pill" data-bs-target="#tab-portal" type="button" role="tab">
      <i class="ti tabler-home me-1.5 fs-5"></i>1. แบนเนอร์หน้าแรกพอร์ทัล (รูปที่ 2)
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link {{ $activeTab === 'news' ? 'active' : '' }} fw-semibold px-3 py-2 text-muted" id="tab-news-link" data-bs-toggle="pill" data-bs-target="#tab-news" type="button" role="tab">
      <i class="ti tabler-news me-1.5 fs-5"></i>2. แบนเนอร์หน้าข่าวสาร (/news)
    </button>
  </li>
</ul>

<div class="tab-content p-0 bg-transparent border-0 shadow-none">

  <!-- ==========================================
       TAB 1: PORTAL HERO (แบนเนอร์หน้าแรก - ตรงตามรูปที่ 2)
       ========================================== -->
  <div class="tab-pane fade {{ $activeTab === 'portal' ? 'show active' : '' }}" id="tab-portal" role="tabpanel">
    
    <!-- 1. LIVE PREVIEW: จำลองหน้าแรกตรงตามรูปที่ 2 ชัดเจน ไม่ซับซ้อน -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-bottom py-2 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-primary px-2.5 py-1 small fw-bold">
            <i class="ti tabler-eye me-1"></i>ตัวอย่างแบนเนอร์จริง (Live Preview)
          </span>
          <span class="text-muted small">ระบบแสดงภาพตัวอย่างตามรูปที่เลือกทันที (เหมือนหน้าแรกจริง)</span>
        </div>
        <span class="badge bg-label-info font-monospace" style="font-size: 0.75rem;">URL: / (หน้าหลักพอร์ทัล)</span>
      </div>

      <div class="card-body p-3">
        <!-- Mockup Frame (จำลองแถบและแบนเนอร์ตามรูปที่ 2) -->
        <div class="portal-mockup-frame">
          
          <!-- Mockup Top Navbar (ตรงตามรูปที่ 2) -->
          <div class="portal-mockup-navbar">
            <div class="d-flex align-items-center gap-2">
              <span class="fw-bold text-danger fs-6" style="letter-spacing: -0.5px;">Kumwell</span>
              <span class="text-white-50 opacity-75">|</span>
              <span class="fw-bold text-white small">DOCUMENT INTRANET</span>
              <span class="text-white-50 d-none d-md-inline" style="font-size: 0.7rem;">ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ QMES</span>
            </div>
            <div class="d-none d-lg-flex align-items-center gap-3 text-white-50" style="font-size: 0.72rem;">
              <span>พนักงานทั่วไป</span>
              <span>ผู้จัดทำเอกสาร</span>
              <span class="badge bg-danger text-white rounded-pill px-2 py-0.5">35</span>
              <span>TH / EN</span>
              <span><i class="ti tabler-user me-1"></i>Login</span>
            </div>
          </div>

          <!-- Hero Banner Surface (ตรงตามรูปที่ 2) -->
          <div id="livePortalPreview" class="position-relative text-white p-4 p-md-5"
               style="background-color: #031429; background-image: linear-gradient(to right, rgba(2, 18, 41, {{ $portalOverlayStart }}) 0%, rgba(2, 18, 41, {{ $portalOverlayMid }}) 60%, rgba(2, 18, 41, {{ $portalOverlayEnd }}) 100%), url('{{ $currentPortalImg }}'); background-size: cover; background-position: center; min-height: 320px; display: flex; align-items: center; transition: background-image 0.25s ease;">
            
            <div class="container-fluid px-2 px-md-4 position-relative" style="z-index: 2;">
              <div class="row align-items-center justify-content-between g-4">
                
                <!-- Left Space: ให้เห็นภาพพื้นหลังด้านซ้ายอย่างชัดเจน (ไม่ใส่ตัวหนังสือซ้อนทับภาพ) -->
                <div class="col-lg-7 col-12 text-white">
                  <!-- ปล่อยโล่งสะอาดเพื่อให้เห็นภาพทีมงาน / โฮโลแกรม / รูปภาพที่เลือกเต็มตาเหมือนรูปที่ 2 -->
                </div>

                <!-- Right Side: ปุ่มสีฟ้า 3 ปุ่ม + กล่อง ISO Certified 9001 (ตรงตามรูปที่ 2) -->
                @php
                  $portalShowButtons = $portalBg['show_buttons'] ?? true;
                  $portalShowBtnCert = $portalShowButtons && ($portalBg['show_btn_cert'] ?? true);
                  $portalShowBtnManual = $portalShowButtons && ($portalBg['show_btn_manual'] ?? true);
                  $portalShowBtnStatus = $portalShowButtons && ($portalBg['show_btn_status'] ?? true);
                  $portalShowIsoBadge = $portalShowButtons && ($portalBg['show_iso_badge'] ?? true);
                  $portalHasAnyBtn = $portalShowBtnCert || $portalShowBtnManual || $portalShowBtnStatus || $portalShowIsoBadge;
                @endphp
                <div id="previewButtonsCol" class="col-lg-5 col-12 d-flex flex-column align-items-center align-items-lg-end justify-content-center" style="{{ $portalHasAnyBtn ? '' : 'display: none !important;' }}">
                  <div class="d-flex flex-column gap-2.5 w-100" style="max-width: 320px;">
                    
                    <!-- Pill Button 1 -->
                    <div id="previewBtnCert" class="text-center text-white fw-bold py-2 px-3 rounded-pill text-truncate shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 1.5px solid rgba(255,255,255,0.45); font-size: 0.85rem; {{ $portalShowBtnCert ? '' : 'display: none !important;' }}">
                      Certificate ISO 9001:2026
                    </div>
                    
                    <!-- Pill Button 2 -->
                    <div id="previewBtnManual" class="text-center text-white fw-bold py-2 px-3 rounded-pill text-truncate shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 1.5px solid rgba(255,255,255,0.45); font-size: 0.85rem; {{ $portalShowBtnManual ? '' : 'display: none !important;' }}">
                      คู่มืออำนาจดำเนินการ
                    </div>
                    
                    <!-- Pill Button 3 -->
                    <div id="previewBtnStatus" class="text-center text-white fw-bold py-2 px-3 rounded-pill text-truncate mb-1 shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 1.5px solid rgba(255,255,255,0.45); font-size: 0.85rem; {{ $portalShowBtnStatus ? '' : 'display: none !important;' }}">
                      สถานะขึ้นทะเบียนเอกสาร
                    </div>

                    <!-- ISO Certified 9001 Card Box -->
                    <div id="previewIsoBadge" class="bg-white rounded-3 p-2.5 shadow text-dark d-flex align-items-center justify-content-between gap-3" style="{{ $portalShowIsoBadge ? '' : 'display: none !important;' }}">
                      <div class="d-flex flex-column text-start">
                        <span class="fw-bold" style="font-size: 0.72rem; letter-spacing: 0.6px; color: #0f172a;">CERTIFIED</span>
                        <span class="fw-bolder" style="font-size: 1.05rem; color: #0f172a; line-height: 1.1;">ISO 9001</span>
                        <span class="text-muted" style="font-size: 0.65rem;">Bureau Veritas Certification</span>
                      </div>
                      <div class="d-flex align-items-center gap-2">
                        <div class="badge bg-danger p-1 rounded d-flex align-items-center justify-content-center" style="width: 30px; height: 34px;">
                          <i class="ti tabler-shield-check text-white fs-4"></i>
                        </div>
                        <div class="border border-dark rounded px-1.5 py-0.5 text-center" style="font-size: 0.62rem; line-height: 1.1;">
                          <span class="fw-bold d-block">UKAS</span>
                          <span style="font-size: 0.52rem; color: #64748b;">SYSTEMS</span>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- 2. MAIN FORM: เลือกรูปภาพ + กดบันทึก (เข้าใจง่าย ไม่ซับซ้อน) -->
    <form method="POST" action="{{ route('admin-backgrounds-update') }}" id="portalBgForm" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="tab" value="portal">
      <input type="hidden" name="portal_form_submitted" value="1">
      <input type="hidden" name="clear_portal_image" id="inputClearPortalImage" value="0">
      <input type="hidden" name="portal_preset_image" id="inputPortalPresetImage" value="">
      <input type="hidden" name="portal_bg_color" value="#031429">
      <input type="hidden" name="portal_title" value="DOCUMENT INFORMATION INTRANET">
      <input type="hidden" name="portal_subtitle" value="ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ QMES">

      <!-- STEP 1: เลือกรูปภาพ (Presets & Upload) -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div>
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
              <span class="badge bg-primary rounded-circle p-1 me-2" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem;">1</span>
              เลือกรูปภาพที่ต้องการใช้งาน
            </h5>
            <small class="text-muted">คลิกเลือกภาพตัวอย่างด้านล่าง หรืออัปโหลดไฟล์ภาพของคุณเอง</small>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetPortalStandard">
            <i class="ti tabler-rotate-clockwise me-1"></i>คืนค่าเป็นภาพมาตรฐานเดิม (รูปที่ 2)
          </button>
        </div>

        <div class="card-body p-4">
          
          <!-- Presets Grid -->
          <div class="row g-3 mb-4">
            
            <!-- Preset 1: Kumwell DCC Standard (รูปที่ 2) -->
            <div class="col-xl-3 col-md-6 col-12">
              <div class="preset-choice-card active" data-img="{{ asset('assets/img/portal/kumwell_dcc_hero_banner.jpg') }}">
                <div class="check-circle"><i class="ti tabler-check fs-6"></i></div>
                <img src="{{ asset('assets/img/portal/kumwell_dcc_hero_banner.jpg') }}" class="rounded w-100 mb-2 border" style="height: 100px; object-fit: cover;">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-success" style="font-size: 0.72rem;">ภาพมาตรฐาน (รูปที่ 2)</span>
                </div>
                <div class="fw-bold text-dark fs-6">Kumwell DCC Standard</div>
                <div class="text-muted small" style="font-size: 0.78rem;">ทีมงาน + โฮโลแกรม QMS ดั้งเดิม</div>
              </div>
            </div>

            <!-- Preset 2: Plexus Network Constellations -->
            <div class="col-xl-3 col-md-6 col-12">
              <div class="preset-choice-card" data-img="{{ asset('assets/img/portal/corporate_portal_network_bg.jpg') }}">
                <div class="check-circle"><i class="ti tabler-check fs-6"></i></div>
                <img src="{{ asset('assets/img/portal/corporate_portal_network_bg.jpg') }}" class="rounded w-100 mb-2 border" style="height: 100px; object-fit: cover;">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-info" style="font-size: 0.72rem;">เทคโนโลยีใหม่ 2.5K</span>
                </div>
                <div class="fw-bold text-dark fs-6">Plexus Network</div>
                <div class="text-muted small" style="font-size: 0.78rem;">โครงข่ายดิจิทัลสีฟ้าคมชัดสูง</div>
              </div>
            </div>

            <!-- Preset 3: สำนักงานใหญ่ Kumwell -->
            <div class="col-xl-3 col-md-6 col-12">
              <div class="preset-choice-card" data-img="{{ asset('assets/img/portal/kumwell_building_strip_hd.jpg') }}">
                <div class="check-circle"><i class="ti tabler-check fs-6"></i></div>
                <img src="{{ asset('assets/img/portal/kumwell_building_strip_hd.jpg') }}" class="rounded w-100 mb-2 border" style="height: 100px; object-fit: cover;">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-secondary" style="font-size: 0.72rem;">อาคารองค์กร</span>
                </div>
                <div class="fw-bold text-dark fs-6">สำนักงานใหญ่ Kumwell</div>
                <div class="text-muted small" style="font-size: 0.78rem;">อาคาร Kumwell Headquarters</div>
              </div>
            </div>

            <!-- Preset 4: การประชุมฝ่ายบริหาร -->
            <div class="col-xl-3 col-md-6 col-12">
              <div class="preset-choice-card" data-img="{{ asset('assets/img/portal/news.jpg') }}">
                <div class="check-circle"><i class="ti tabler-check fs-6"></i></div>
                <img src="{{ asset('assets/img/portal/news.jpg') }}" class="rounded w-100 mb-2 border" style="height: 100px; object-fit: cover;">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-secondary" style="font-size: 0.72rem;">การทำงานร่วมกัน</span>
                </div>
                <div class="fw-bold text-dark fs-6">การประชุมฝ่ายบริหาร</div>
                <div class="text-muted small" style="font-size: 0.78rem;">ทีมงานในห้องประชุมบริหาร</div>
              </div>
            </div>

          </div>

          <div class="text-center text-muted small my-3 d-flex align-items-center gap-3">
            <hr class="flex-grow-1">
            <span class="fw-bold text-uppercase" style="letter-spacing: 1px;">หรือ อัปโหลดรูปภาพใหม่จากคอมพิวเตอร์</span>
            <hr class="flex-grow-1">
          </div>

          <!-- Upload Dropzone Box -->
          <div class="simple-upload-box" onclick="document.getElementById('inputPortalFile').click();">
            <input type="file" name="portal_image_file" id="inputPortalFile" class="d-none" accept="image/*">
            <div class="avatar avatar-md bg-white rounded-circle shadow-xs mx-auto mb-2 d-flex align-items-center justify-content-center">
              <i class="ti tabler-upload fs-3 text-primary"></i>
            </div>
            <div class="fw-bold text-dark fs-6 mb-1" id="uploadStatusText">
              คลิกที่นี่เพื่อเลือกไฟล์ภาพจากคอมพิวเตอร์ (JPG, PNG, WEBP)
            </div>
            <div class="text-muted small" id="uploadFilenameText">
              ขนาดภาพที่แนะนำ: 1920 × 600 หรือ 2560 × 1080 พิกเซล (ระบบจะแสดงตัวอย่างสดทันทีที่เลือกไฟล์)
            </div>
          </div>

          <!-- Optional Direct URL input (Simple collapsed or compact) -->
          <div class="mt-3">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-light text-muted"><i class="ti tabler-link me-1"></i>URL รูปภาพ</span>
              <input type="text" name="portal_image_url" id="inputPortalImageUrl" class="form-control" 
                     value="{{ $portalBg['image_url'] ?? '' }}" placeholder="หรือวางลิงก์รูปภาพ เช่น https://example.com/banner.jpg">
            </div>
          </div>

        </div>
      </div>

      <!-- STEP 2: ตั้งค่าการแสดงปุ่มและตราสัญลักษณ์บนแบนเนอร์ (ปุ่มแสดงด้านขวา) -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2 bg-white">
          <div>
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
              <span class="badge bg-primary rounded-circle p-1 me-2" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem;">2</span>
              ตั้งค่าการแสดงปุ่มลัดและตราสัญลักษณ์ (ปุ่มแสดงด้านขวาของแบนเนอร์)
            </h5>
            <small class="text-muted">กำหนดให้มีหรือไม่มีปุ่มกดและตราสัญลักษณ์ ISO บนแบนเนอร์ได้ตามต้องการ</small>
          </div>
          <!-- Master Switch Toggle -->
          <div class="form-check form-switch m-0 d-flex align-items-center gap-2">
            <input class="form-check-input" type="checkbox" name="portal_show_buttons" id="togglePortalShowButtons" value="1" {{ ($portalBg['show_buttons'] ?? true) ? 'checked' : '' }} style="width: 2.8rem; height: 1.4rem; cursor: pointer;">
            <label class="form-check-label fw-bold text-heading cursor-pointer mb-0" for="togglePortalShowButtons" id="lblMasterToggle">
              {{ ($portalBg['show_buttons'] ?? true) ? 'เปิดแสดงปุ่มทั้งหมด' : 'ปิดการแสดงปุ่ม (ซ่อนทั้งหมด)' }}
            </label>
          </div>
        </div>

        <div class="card-body p-4" id="buttonsConfigBody" style="{{ ($portalBg['show_buttons'] ?? true) ? '' : 'opacity: 0.55; pointer-events: none;' }}">
          <div class="row g-3">
            
            <!-- Item 1: Certificate ISO 9001:2026 -->
            <div class="col-md-6 col-12">
              <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between h-100">
                <div class="d-flex align-items-center gap-2.5">
                  <span class="badge bg-label-info p-2 rounded-2"><i class="ti tabler-certificate fs-5"></i></span>
                  <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">ปุ่ม 1: Certificate ISO 9001:2026</span>
                    <small class="text-muted">เปิดป๊อปอัปใบรับรองมาตรฐาน ISO 9001</small>
                  </div>
                </div>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input sub-btn-toggle" type="checkbox" name="portal_show_btn_cert" id="toggleBtnCert" value="1" {{ ($portalBg['show_btn_cert'] ?? true) ? 'checked' : '' }}>
                </div>
              </div>
            </div>

            <!-- Item 2: คู่มืออำนาจดำเนินการ -->
            <div class="col-md-6 col-12">
              <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between h-100">
                <div class="d-flex align-items-center gap-2.5">
                  <span class="badge bg-label-primary p-2 rounded-2"><i class="ti tabler-book fs-5"></i></span>
                  <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">ปุ่ม 2: คู่มืออำนาจดำเนินการ</span>
                    <small class="text-muted">เปิดตารางอำนาจดำเนินการบริหารจัดการ</small>
                  </div>
                </div>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input sub-btn-toggle" type="checkbox" name="portal_show_btn_manual" id="toggleBtnManual" value="1" {{ ($portalBg['show_btn_manual'] ?? true) ? 'checked' : '' }}>
                </div>
              </div>
            </div>

            <!-- Item 3: สถานะขึ้นทะเบียนเอกสาร -->
            <div class="col-md-6 col-12">
              <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between h-100">
                <div class="d-flex align-items-center gap-2.5">
                  <span class="badge bg-label-success p-2 rounded-2"><i class="ti tabler-file-analytics fs-5"></i></span>
                  <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">ปุ่ม 3: สถานะขึ้นทะเบียนเอกสาร</span>
                    <small class="text-muted">ลิงก์เปิดหน้าตรวจสอบสถานะขึ้นทะเบียนเอกสาร</small>
                  </div>
                </div>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input sub-btn-toggle" type="checkbox" name="portal_show_btn_status" id="toggleBtnStatus" value="1" {{ ($portalBg['show_btn_status'] ?? true) ? 'checked' : '' }}>
                </div>
              </div>
            </div>

            <!-- Item 4: ตราสัญลักษณ์ CERTIFIED ISO 9001 -->
            <div class="col-md-6 col-12">
              <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between h-100">
                <div class="d-flex align-items-center gap-2.5">
                  <span class="badge bg-label-danger p-2 rounded-2"><i class="ti tabler-shield-check fs-5"></i></span>
                  <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">กล่องตราสัญลักษณ์ CERTIFIED ISO 9001</span>
                    <small class="text-muted">Bureau Veritas & UKAS Systems</small>
                  </div>
                </div>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input sub-btn-toggle" type="checkbox" name="portal_show_iso_badge" id="toggleIsoBadge" value="1" {{ ($portalBg['show_iso_badge'] ?? true) ? 'checked' : '' }}>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- STEP 3: ปรับความมืดของภาพ & บันทึก (Simple Slider & Save) -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-bottom py-3">
          <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
            <span class="badge bg-primary rounded-circle p-1 me-2" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem;">3</span>
            ปรับแสงเงา & บันทึกการเปลี่ยนแปลง
          </h5>
        </div>

        <div class="card-body p-4">
          <div class="row align-items-center g-4">
            
            <!-- Left: Dark Overlay Slider with Quick Buttons -->
            <div class="col-lg-7">
              <div class="p-3 bg-light rounded-3 border">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="form-label fw-bold text-dark mb-0 d-flex align-items-center gap-1.5">
                    <i class="ti tabler-sun-moon text-primary fs-5"></i>
                    ความเข้มม่านดำซ้อนทับ (Dark Overlay)
                  </label>
                  <span class="badge bg-dark font-monospace fs-6 px-2.5 py-1" id="lblPortalOverlay">{{ $portalOverlay }}%</span>
                </div>
                <input type="range" class="form-range" name="portal_overlay_opacity" id="inputPortalOverlay" min="10" max="95" step="5" value="{{ $portalOverlay }}">
                <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                  <span>สว่าง (เห็นภาพชัดเจน)</span>
                  <span>มาตรฐาน (70%)</span>
                  <span>มืดเข้ม (อ่านปุ่มชัดเจน)</span>
                </div>
              </div>
            </div>

            <!-- Right: Big Prominent Save Button -->
            <div class="col-lg-5">
              <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold shadow d-flex align-items-center justify-content-center gap-2">
                <i class="ti tabler-device-floppy fs-3"></i>
                <span class="fs-5">บันทึกรูปภาพพื้นหลัง</span>
              </button>
              <div class="text-center text-muted small mt-2">
                <i class="ti tabler-check text-success me-1"></i>บันทึกแล้ว หน้าแรก (รูปที่ 2) จะเปลี่ยนทันที
              </div>
            </div>

          </div>
        </div>
      </div>

    </form>
  </div>

  <!-- ==========================================
       TAB 2: NEWS HERO (หน้าศูนย์รวมข่าวสาร)
       ========================================== -->
  <div class="tab-pane fade {{ $activeTab === 'news' ? 'show active' : '' }}" id="tab-news" role="tabpanel">
    <div class="card border-0 shadow-sm p-4 text-center">
      <div class="avatar avatar-lg bg-label-info rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
        <i class="ti tabler-news fs-2"></i>
      </div>
      <h5 class="fw-bold mb-1">การตั้งค่าพื้นหลังหน้าศูนย์รวมข่าวสาร (/news)</h5>
      <p class="text-muted small mb-3">คุณสามารถปรับแต่งหน้าข่าวสารและกิจกรรมได้จากเมนูข่าวสาร</p>
      <div>
        <a href="{{ url('/news') }}" target="_blank" class="btn btn-outline-primary btn-sm">
          <i class="ti tabler-external-link me-1"></i>เปิดดูหน้าศูนย์รวมข่าวสาร
        </a>
      </div>
    </div>
  </div>

</div>
@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    
    // Live Preview Box
    const livePortalBox = document.getElementById('livePortalPreview');
    const inputPortalFile = document.getElementById('inputPortalFile');
    const inputPortalImageUrl = document.getElementById('inputPortalImageUrl');
    const inputPortalOverlay = document.getElementById('inputPortalOverlay');
    const lblPortalOverlay = document.getElementById('lblPortalOverlay');
    const inputPortalPresetImage = document.getElementById('inputPortalPresetImage');
    const btnResetPortalStandard = document.getElementById('btnResetPortalStandard');
    const uploadStatusText = document.getElementById('uploadStatusText');
    const uploadFilenameText = document.getElementById('uploadFilenameText');

    const DEFAULT_PORTAL_IMG = '{{ asset("assets/img/portal/kumwell_dcc_hero_banner.jpg") }}';
    let currentPortalImg = <?php echo json_encode($currentPortalImg); ?>;

    // Function to re-render the preview smoothly
    function updatePortalPreview() {
      const overlayPct = inputPortalOverlay ? parseInt(inputPortalOverlay.value, 10) : 70;
      const overlayMid = overlayPct / 100;
      const overlayStart = Math.max(0, Math.round((overlayMid - 0.35) * 100) / 100);
      const overlayEnd = Math.min(1, Math.round((overlayMid + 0.13) * 100) / 100);

      if (livePortalBox) {
        livePortalBox.style.backgroundImage = `linear-gradient(to right, rgba(2, 18, 41, ${overlayStart}) 0%, rgba(2, 18, 41, ${overlayMid}) 60%, rgba(2, 18, 41, ${overlayEnd}) 100%), url('${currentPortalImg}')`;
        livePortalBox.style.backgroundSize = 'cover';
        livePortalBox.style.backgroundPosition = 'center';
      }

      if (lblPortalOverlay) {
        lblPortalOverlay.textContent = `${overlayPct}%`;
      }
    }

    // 1. Preset Choice Card Click
    document.querySelectorAll('.preset-choice-card').forEach(card => {
      card.addEventListener('click', function () {
        const img = this.dataset.img;
        currentPortalImg = img;
        if (inputPortalImageUrl) inputPortalImageUrl.value = img;
        if (inputPortalPresetImage) inputPortalPresetImage.value = img;
        if (inputPortalFile) inputPortalFile.value = '';

        // Update active card styling
        document.querySelectorAll('.preset-choice-card').forEach(c => c.classList.remove('active'));
        this.classList.add('active');

        // Reset upload status text
        if (uploadStatusText) uploadStatusText.textContent = 'คลิกที่นี่เพื่อเลือกไฟล์ภาพจากคอมพิวเตอร์ (JPG, PNG, WEBP)';
        if (uploadFilenameText) uploadFilenameText.textContent = 'ขนาดภาพที่แนะนำ: 1920 × 600 หรือ 2560 × 1080 พิกเซล';

        updatePortalPreview();
      });
    });

    // 2. File Upload Change (Instant Local Preview)
    if (inputPortalFile) {
      inputPortalFile.addEventListener('change', function () {
        if (this.files && this.files[0]) {
          const file = this.files[0];
          const reader = new FileReader();
          reader.onload = function (e) {
            currentPortalImg = e.target.result;
            if (inputPortalImageUrl) inputPortalImageUrl.value = '';
            if (inputPortalPresetImage) inputPortalPresetImage.value = '';

            // Deactivate presets
            document.querySelectorAll('.preset-choice-card').forEach(c => c.classList.remove('active'));

            // Show selected filename
            if (uploadStatusText) uploadStatusText.innerHTML = `<span class="text-success"><i class="ti tabler-circle-check me-1"></i>เลือกไฟล์: ${file.name}</span>`;
            if (uploadFilenameText) uploadFilenameText.textContent = `ขนาดไฟล์: ${(file.size / 1024).toFixed(1)} KB (พร้อมแสดงตัวอย่างด้านบนแล้ว)`;

            updatePortalPreview();
          };
          reader.readAsDataURL(file);
        }
      });
    }

    // 3. Direct URL Input
    if (inputPortalImageUrl) {
      inputPortalImageUrl.addEventListener('input', function () {
        const val = this.value.trim();
        if (val) {
          currentPortalImg = val;
          if (inputPortalPresetImage) inputPortalPresetImage.value = '';
          document.querySelectorAll('.preset-choice-card').forEach(c => c.classList.remove('active'));
          updatePortalPreview();
        }
      });
    }

    // 4. Dark Overlay Slider Change
    if (inputPortalOverlay) {
      inputPortalOverlay.addEventListener('input', updatePortalPreview);
    }

    // 5. Reset to Standard Kumwell DCC Button
    if (btnResetPortalStandard) {
      btnResetPortalStandard.addEventListener('click', function () {
        currentPortalImg = DEFAULT_PORTAL_IMG;
        if (inputPortalImageUrl) inputPortalImageUrl.value = DEFAULT_PORTAL_IMG;
        if (inputPortalPresetImage) inputPortalPresetImage.value = DEFAULT_PORTAL_IMG;
        if (inputPortalFile) inputPortalFile.value = '';

        // Select the first preset card
        document.querySelectorAll('.preset-choice-card').forEach((c, idx) => {
          if (idx === 0) c.classList.add('active');
          else c.classList.remove('active');
        });

        if (uploadStatusText) uploadStatusText.textContent = 'คลิกที่นี่เพื่อเลือกไฟล์ภาพจากคอมพิวเตอร์ (JPG, PNG, WEBP)';
        if (uploadFilenameText) uploadFilenameText.textContent = 'ขนาดภาพที่แนะนำ: 1920 × 600 หรือ 2560 × 1080 พิกเซล';

        updatePortalPreview();
      });
    }

    // Initialize first preview
    updatePortalPreview();

    // 6. Action Buttons & Badges Toggle Live Preview
    const togglePortalShowButtons = document.getElementById('togglePortalShowButtons');
    const lblMasterToggle = document.getElementById('lblMasterToggle');
    const buttonsConfigBody = document.getElementById('buttonsConfigBody');
    const previewButtonsCol = document.getElementById('previewButtonsCol');

    const toggleBtnCert = document.getElementById('toggleBtnCert');
    const toggleBtnManual = document.getElementById('toggleBtnManual');
    const toggleBtnStatus = document.getElementById('toggleBtnStatus');
    const toggleIsoBadge = document.getElementById('toggleIsoBadge');

    const previewBtnCert = document.getElementById('previewBtnCert');
    const previewBtnManual = document.getElementById('previewBtnManual');
    const previewBtnStatus = document.getElementById('previewBtnStatus');
    const previewIsoBadge = document.getElementById('previewIsoBadge');

    function updateButtonsPreview() {
      const isMasterOn = togglePortalShowButtons ? togglePortalShowButtons.checked : true;

      if (lblMasterToggle) {
        lblMasterToggle.textContent = isMasterOn ? 'เปิดแสดงปุ่มทั้งหมด' : 'ปิดการแสดงปุ่ม (ซ่อนทั้งหมด)';
      }
      if (buttonsConfigBody) {
        buttonsConfigBody.style.opacity = isMasterOn ? '1' : '0.55';
        buttonsConfigBody.style.pointerEvents = isMasterOn ? 'auto' : 'none';
      }

      if (!isMasterOn) {
        if (previewButtonsCol) previewButtonsCol.style.setProperty('display', 'none', 'important');
        return;
      }

      const showCert = toggleBtnCert ? toggleBtnCert.checked : true;
      const showManual = toggleBtnManual ? toggleBtnManual.checked : true;
      const showStatus = toggleBtnStatus ? toggleBtnStatus.checked : true;
      const showBadge = toggleIsoBadge ? toggleIsoBadge.checked : true;

      if (previewBtnCert) previewBtnCert.style.setProperty('display', showCert ? 'block' : 'none', 'important');
      if (previewBtnManual) previewBtnManual.style.setProperty('display', showManual ? 'block' : 'none', 'important');
      if (previewBtnStatus) previewBtnStatus.style.setProperty('display', showStatus ? 'block' : 'none', 'important');
      if (previewIsoBadge) previewIsoBadge.style.setProperty('display', showBadge ? 'flex' : 'none', 'important');

      const hasAny = showCert || showManual || showStatus || showBadge;
      if (previewButtonsCol) {
        previewButtonsCol.style.setProperty('display', hasAny ? 'flex' : 'none', 'important');
      }
    }

    if (togglePortalShowButtons) {
      togglePortalShowButtons.addEventListener('change', updateButtonsPreview);
    }
    document.querySelectorAll('.sub-btn-toggle').forEach(el => {
      el.addEventListener('change', updateButtonsPreview);
    });

    // Initial buttons preview state
    updateButtonsPreview();

  });
</script>
@endsection
