@php
  $configData = Helper::appClasses();
  $newsBg = $settings['news_hero'] ?? [];
  $portalBg = $settings['portal_hero'] ?? [];
  $activeTab = $activeTab ?? 'portal';

  $defaultPortalImgRel = 'assets/img/portal/kumwell_dcc_hero_banner.jpg';
  $rawPortalImg = $portalBg['image_url'] ?? '';

  if (!empty($rawPortalImg) && preg_match('#assets/img/(portal|backgrounds)/[^"\']+#', $rawPortalImg, $m)) {
      $currentPortalImgRel = $m[0];
      $currentPortalImg = asset($m[0]);
  } elseif (!empty($rawPortalImg)) {
      $currentPortalImgRel = $rawPortalImg;
      $currentPortalImg = str_starts_with($rawPortalImg, 'http') ? $rawPortalImg : asset($rawPortalImg);
  } else {
      $currentPortalImgRel = $defaultPortalImgRel;
      $currentPortalImg = asset($defaultPortalImgRel);
  }

  $portalOverlay = (int)($portalBg['overlay_opacity'] ?? 70);
  $portalOverlayMid = $portalOverlay / 100;
  $portalOverlayStart = max(0, round($portalOverlayMid - 0.35, 2));
  $portalOverlayEnd = min(1, round($portalOverlayMid + 0.13, 2));
@endphp

@extends('layouts/layoutMaster')
@section('title', 'จัดการรูปภาพพื้นหลังแบนเนอร์ - Kumwell Intranet')

@section('page-style')
<style>
  /* Header Card */
  .bg-manager-header {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.25rem 1.5rem;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
  }

  /* Preview Mockup Container */
  .preview-wrapper-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #ffffff;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
    transition: all 0.25s ease;
  }
  .preview-header-bar {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 0.75rem 1.25rem;
  }
  .portal-mockup-frame {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #0f172a;
    background: #031429;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.05);
    transition: max-width 0.3s ease, min-height 0.3s ease;
  }
  .portal-mockup-navbar {
    background: #000000;
    color: #ffffff;
    padding: 10px 20px;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 2px solid #ef4444;
  }

  /* Preset Gallery Cards */
  .preset-choice-card {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    background: #ffffff;
    padding: 10px;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    text-align: left;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .preset-choice-card:hover {
    border-color: #0284c7;
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(2, 132, 199, 0.15);
  }
  .preset-choice-card.active {
    border-color: #0284c7 !important;
    background-color: #f0f9ff !important;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.22), 0 8px 20px rgba(2, 132, 199, 0.15) !important;
  }
  .preset-choice-card .thumb-box {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    height: 105px;
    margin-bottom: 8px;
    background: #0f172a;
  }
  .preset-choice-card .thumb-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
  }
  .preset-choice-card:hover .thumb-box img {
    transform: scale(1.06);
  }
  .preset-choice-card .check-circle {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    border: 1.5px solid #cbd5e1;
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
    transform: scale(1.1);
  }

  /* Upload Dropzone Box */
  .modern-upload-dropzone {
    border: 2px dashed #93c5fd;
    background: #f8fbff;
    border-radius: 14px;
    padding: 26px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
  }
  .modern-upload-dropzone:hover {
    border-color: #0284c7;
    background: #f0f7ff;
    transform: translateY(-1px);
  }

  /* Step Header Numbers */
  .step-badge {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
  }

  /* Switch Toggle Cards */
  .switch-feature-card {
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
    background: #ffffff;
    transition: all 0.2s ease;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .switch-feature-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
  }
  .switch-feature-card.is-on {
    border-color: #bfdbfe;
    background: #f8fafc;
  }

  /* Floating Save Action Bar */
  .save-bar-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 24px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
  }

  /* Overlay Quick Button Pills */
  .btn-overlay-preset {
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .btn-overlay-preset:hover, .btn-overlay-preset.active {
    background: #0284c7;
    border-color: #0284c7;
    color: #ffffff;
  }
</style>
@endsection

@section('content')
<!-- Header Card -->
<div class="bg-manager-header mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title" style="font-size: 1.2rem; font-weight: 700; color: #1e293b;">
        <span class="avatar avatar-sm rounded p-1 text-white d-inline-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
          <i class="ti tabler-photo-edit fs-5"></i>
        </span>
        <span>ปรับแต่งรูปภาพพื้นหลังแบนเนอร์ (Portal &amp; News Backgrounds)</span>
      </h4>
      <div class="text-muted" style="font-size: 0.82rem; margin-left: 2.35rem;">
        เลือกภาพ Presets มาตรฐาน อัปโหลดภาพของคุณเอง หรือปรับแต่งปุ่มลัดและแสงเงาให้สวยงามสมบูรณ์แบบ
      </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <span class="badge px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 0.8rem; border-radius: 20px;">
        <i class="ti tabler-aspect-ratio fs-6"></i>
        <span>ขนาดแนะนำ 1920 × 600 px (16:5 หรือ 21:9)</span>
      </span>
      <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm px-3 py-1.5 fw-bold shadow-xs">
        <i class="ti tabler-external-link me-1"></i>ดูหน้าแรกจริง
      </a>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible d-flex align-items-center mb-4 shadow-xs" role="alert" style="border-radius: 10px;">
    <i class="ti tabler-circle-check fs-4 me-2"></i>
    <div class="flex-grow-1 fw-bold">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Tabs Pill -->
<ul class="nav nav-pills mb-4 gap-2" role="tablist">
  <li class="nav-item">
    <button class="nav-link {{ $activeTab === 'portal' ? 'active' : '' }} fw-bold px-4 py-2" id="tab-portal-link" data-bs-toggle="pill" data-bs-target="#tab-portal" type="button" role="tab" style="border-radius: 8px;">
      <i class="ti tabler-home me-1.5 fs-5"></i>1. แบนเนอร์หน้าแรกพอร์ทัล (Portal Hero Banner)
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link {{ $activeTab === 'news' ? 'active' : '' }} fw-bold px-3 py-2" id="tab-news-link" data-bs-toggle="pill" data-bs-target="#tab-news" type="button" role="tab" style="border-radius: 8px;">
      <i class="ti tabler-news me-1.5 fs-5"></i>2. แบนเนอร์หน้าข่าวสารองค์กร (/News)
    </button>
  </li>
</ul>

<div class="tab-content p-0 bg-transparent border-0 shadow-none">

  <!-- ==========================================
       TAB 1: PORTAL HERO (แบนเนอร์หน้าแรก)
       ========================================== -->
  <div class="tab-pane fade {{ $activeTab === 'portal' ? 'show active' : '' }}" id="tab-portal" role="tabpanel">

    <!-- 1. LIVE PREVIEW CARD -->
    <div class="preview-wrapper-card mb-4">
      <div class="preview-header-bar d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
          <span class="badge px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 20px; font-size: 0.78rem;">
            <i class="ti tabler-live-view fs-6"></i>
            <span>ตัวอย่างสด (Live Preview)</span>
          </span>
          <span class="text-muted small d-none d-md-inline">ระบบแสดงผลตามภาพและการตั้งค่าจริงทันที</span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-secondary active" id="btnPreviewDesktop" title="มุมมองจอคอมพิวเตอร์">
              <i class="ti tabler-device-desktop me-1"></i>จอคอม (Desktop)
            </button>
            <button type="button" class="btn btn-outline-secondary" id="btnPreviewTablet" title="มุมมองแท็บเล็ต / มือถือ">
              <i class="ti tabler-device-tablet me-1"></i>แท็บเล็ต (Tablet)
            </button>
          </div>
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnResetPortalStandard">
            <i class="ti tabler-rotate-clockwise me-1"></i>คืนค่ามาตรฐานเดิม
          </button>
        </div>
      </div>

      <div class="p-3 bg-light d-flex justify-content-center">
        <!-- Mockup Frame -->
        <div class="portal-mockup-frame w-100" id="portalMockupFrame" style="max-width: 100%;">
          
          <!-- Mockup Top Navbar -->
          <div class="portal-mockup-navbar">
            <div class="d-flex align-items-center gap-2">
              <span class="fw-bold text-danger fs-6" style="letter-spacing: -0.5px;">Kumwell</span>
              <span class="text-white-50 opacity-75">|</span>
              <span class="fw-bold text-white small">DOCUMENT INTRANET</span>
              <span class="text-white-50 d-none d-lg-inline" style="font-size: 0.72rem;">ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ QMES</span>
            </div>
            <div class="d-none d-md-flex align-items-center gap-3 text-white-50" style="font-size: 0.72rem;">
              <span>พนักงานทั่วไป</span>
              <span>ผู้จัดทำเอกสาร</span>
              <span class="badge bg-danger text-white rounded-pill px-2 py-0.5">35</span>
              <span>TH / EN</span>
              <span><i class="ti tabler-user me-1"></i>Login</span>
            </div>
          </div>

          <!-- Hero Banner Surface -->
          <div id="livePortalPreview" class="position-relative text-white p-4 p-md-5"
               style="background-color: #031429; background-image: linear-gradient(to right, rgba(2, 18, 41, {{ $portalOverlayStart }}) 0%, rgba(2, 18, 41, {{ $portalOverlayMid }}) 60%, rgba(2, 18, 41, {{ $portalOverlayEnd }}) 100%), url('{{ $currentPortalImg }}'); background-size: cover; background-position: center; min-height: 330px; display: flex; align-items: center; transition: background-image 0.25s ease, min-height 0.25s ease;">
            
            <div class="container-fluid px-2 px-md-4 position-relative" style="z-index: 2;">
              <div class="row align-items-center justify-content-between g-4">
                
                <!-- Left Visual & Branding Context -->
                <div class="col-lg-6 col-12 text-white">
                  <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1 rounded-pill mb-2.5 text-white" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); backdrop-filter: blur(6px); font-size: 0.75rem;">
                    <i class="ti tabler-shield-check text-warning"></i>
                    <span class="fw-semibold">ระบบบริหารเอกสารสารสนเทศ QMES</span>
                  </div>
                  <h3 class="fw-bold text-white mb-1.5" style="font-size: 1.55rem; letter-spacing: -0.3px; text-shadow: 0 2px 8px rgba(0,0,0,0.6);">
                    DOCUMENT INFORMATION INTRANET
                  </h3>
                  <p class="text-white-50 mb-0 small" style="font-size: 0.84rem; text-shadow: 0 1px 4px rgba(0,0,0,0.6); max-width: 480px;">
                    ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ ISO 9001:2026 บริษัท Kumwell
                  </p>
                </div>

                <!-- Right Side: 3 Blue Pill Buttons + ISO 9001 Badge -->
                @php
                  $portalShowButtons = $portalBg['show_buttons'] ?? true;
                  $portalShowBtnCert = $portalShowButtons && ($portalBg['show_btn_cert'] ?? true);
                  $portalShowBtnManual = $portalShowButtons && ($portalBg['show_btn_manual'] ?? true);
                  $portalShowBtnStatus = $portalShowButtons && ($portalBg['show_btn_status'] ?? true);
                  $portalShowIsoBadge = $portalShowButtons && ($portalBg['show_iso_badge'] ?? true);
                  $portalHasAnyBtn = $portalShowBtnCert || $portalShowBtnManual || $portalShowBtnStatus || $portalShowIsoBadge;
                @endphp
                <div id="previewButtonsCol" class="col-lg-5 col-12 d-flex flex-column align-items-center align-items-lg-end justify-content-center" style="{{ $portalHasAnyBtn ? '' : 'display: none !important;' }}">
                  <div class="d-flex flex-column gap-2.5 w-100" style="max-width: 310px;">
                    
                    <!-- Pill Button 1 -->
                    <div id="previewBtnCert" class="text-center text-white fw-bold py-2 px-3 rounded-pill text-truncate shadow" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 1.5px solid rgba(255,255,255,0.45); font-size: 0.85rem; {{ $portalShowBtnCert ? '' : 'display: none !important;' }}">
                      Certificate ISO 9001:2026
                    </div>
                    
                    <!-- Pill Button 2 -->
                    <div id="previewBtnManual" class="text-center text-white fw-bold py-2 px-3 rounded-pill text-truncate shadow" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 1.5px solid rgba(255,255,255,0.45); font-size: 0.85rem; {{ $portalShowBtnManual ? '' : 'display: none !important;' }}">
                      คู่มืออำนาจดำเนินการ
                    </div>
                    
                    <!-- Pill Button 3 -->
                    <div id="previewBtnStatus" class="text-center text-white fw-bold py-2 px-3 rounded-pill text-truncate shadow" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 1.5px solid rgba(255,255,255,0.45); font-size: 0.85rem; {{ $portalShowBtnStatus ? '' : 'display: none !important;' }}">
                      สถานะขึ้นทะเบียนเอกสาร
                    </div>

                    <!-- ISO Certified 9001 Card Box -->
                    <div id="previewIsoBadge" class="bg-white rounded-3 p-2.5 shadow text-dark d-flex align-items-center justify-content-between gap-3 mt-1" style="{{ $portalShowIsoBadge ? '' : 'display: none !important;' }}">
                      <div class="d-flex flex-column text-start">
                        <span class="fw-bold" style="font-size: 0.7rem; letter-spacing: 0.6px; color: #0f172a;">CERTIFIED</span>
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

    <!-- 2. MAIN FORM: CONTROLS & SAVE -->
    <form method="POST" action="{{ route('admin-backgrounds-update') }}" id="portalBgForm" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="tab" value="portal">
      <input type="hidden" name="portal_form_submitted" value="1">
      <input type="hidden" name="clear_portal_image" id="inputClearPortalImage" value="0">
      <input type="hidden" name="portal_preset_image" id="inputPortalPresetImage" value="{{ $currentPortalImgRel }}">
      <input type="hidden" name="portal_bg_color" value="#031429">
      <input type="hidden" name="portal_title" value="DOCUMENT INFORMATION INTRANET">
      <input type="hidden" name="portal_subtitle" value="ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ QMES">

      <!-- STEP 1: เลือกรูปภาพพื้นหลัง -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2 bg-white">
          <div class="d-flex align-items-center gap-2.5">
            <span class="step-badge">1</span>
            <div>
              <h5 class="card-title mb-0 fw-bold text-dark" style="font-size: 1rem;">เลือกรูปภาพพื้นหลังที่ต้องการใช้งาน</h5>
              <small class="text-muted">คลิกเลือกภาพตัวอย่าง Presets หรืออัปโหลดรูปภาพใหม่จากคอมพิวเตอร์ของคุณ</small>
            </div>
          </div>
        </div>

        <div class="card-body p-4">
          <!-- Presets Grid -->
          <div class="row g-3 mb-4">
            
            <!-- Preset 1: Kumwell DCC Standard -->
            @php $isP1 = ($currentPortalImgRel === 'assets/img/portal/kumwell_dcc_hero_banner.jpg'); @endphp
            <div class="col-xl-3 col-md-6 col-12">
              <div class="preset-choice-card {{ $isP1 ? 'active' : '' }}" data-img="assets/img/portal/kumwell_dcc_hero_banner.jpg" data-full="{{ asset('assets/img/portal/kumwell_dcc_hero_banner.jpg') }}">
                <div class="check-circle"><i class="ti tabler-check fs-6"></i></div>
                <div class="thumb-box">
                  <img src="{{ asset('assets/img/portal/kumwell_dcc_hero_banner.jpg') }}" alt="Kumwell DCC Standard">
                </div>
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-success" style="font-size: 0.7rem;">ภาพมาตรฐานองค์กร</span>
                </div>
                <div class="fw-bold text-dark fs-6">Kumwell DCC Standard</div>
                <div class="text-muted small" style="font-size: 0.78rem;">ทีมงาน + โฮโลแกรม QMS ดั้งเดิม</div>
              </div>
            </div>

            <!-- Preset 2: Plexus Network -->
            @php $isP2 = ($currentPortalImgRel === 'assets/img/portal/corporate_portal_network_bg.jpg'); @endphp
            <div class="col-xl-3 col-md-6 col-12">
              <div class="preset-choice-card {{ $isP2 ? 'active' : '' }}" data-img="assets/img/portal/corporate_portal_network_bg.jpg" data-full="{{ asset('assets/img/portal/corporate_portal_network_bg.jpg') }}">
                <div class="check-circle"><i class="ti tabler-check fs-6"></i></div>
                <div class="thumb-box">
                  <img src="{{ asset('assets/img/portal/corporate_portal_network_bg.jpg') }}" alt="Plexus Network">
                </div>
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-info" style="font-size: 0.7rem;">ดิจิทัลเน็ตเวิร์ก 2.5K</span>
                </div>
                <div class="fw-bold text-dark fs-6">Plexus Network</div>
                <div class="text-muted small" style="font-size: 0.78rem;">โครงข่ายดิจิทัลสีฟ้าคมชัดสูง</div>
              </div>
            </div>

            <!-- Preset 3: สำนักงานใหญ่ Kumwell -->
            @php $isP3 = ($currentPortalImgRel === 'assets/img/portal/kumwell_building_strip_hd.jpg'); @endphp
            <div class="col-xl-3 col-md-6 col-12">
              <div class="preset-choice-card {{ $isP3 ? 'active' : '' }}" data-img="assets/img/portal/kumwell_building_strip_hd.jpg" data-full="{{ asset('assets/img/portal/kumwell_building_strip_hd.jpg') }}">
                <div class="check-circle"><i class="ti tabler-check fs-6"></i></div>
                <div class="thumb-box">
                  <img src="{{ asset('assets/img/portal/kumwell_building_strip_hd.jpg') }}" alt="สำนักงานใหญ่ Kumwell">
                </div>
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-secondary" style="font-size: 0.7rem;">อาคารสถานที่</span>
                </div>
                <div class="fw-bold text-dark fs-6">สำนักงานใหญ่ Kumwell</div>
                <div class="text-muted small" style="font-size: 0.78rem;">อาคาร Kumwell Headquarters</div>
              </div>
            </div>

            <!-- Preset 4: การประชุมฝ่ายบริหาร -->
            @php $isP4 = ($currentPortalImgRel === 'assets/img/portal/news.jpg'); @endphp
            <div class="col-xl-3 col-md-6 col-12">
              <div class="preset-choice-card {{ $isP4 ? 'active' : '' }}" data-img="assets/img/portal/news.jpg" data-full="{{ asset('assets/img/portal/news.jpg') }}">
                <div class="check-circle"><i class="ti tabler-check fs-6"></i></div>
                <div class="thumb-box">
                  <img src="{{ asset('assets/img/portal/news.jpg') }}" alt="การประชุมฝ่ายบริหาร">
                </div>
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-secondary" style="font-size: 0.7rem;">การทำงานร่วมกัน</span>
                </div>
                <div class="fw-bold text-dark fs-6">การประชุมฝ่ายบริหาร</div>
                <div class="text-muted small" style="font-size: 0.78rem;">ทีมงานในห้องประชุมผู้บริหาร</div>
              </div>
            </div>

          </div>

          <div class="text-center text-muted small my-3 d-flex align-items-center gap-3">
            <hr class="flex-grow-1">
            <span class="fw-bold text-muted text-uppercase" style="letter-spacing: 0.8px; font-size: 0.76rem;">หรือ อัปโหลดรูปภาพใหม่จากคอมพิวเตอร์</span>
            <hr class="flex-grow-1">
          </div>

          <!-- Upload Dropzone Box -->
          <div class="modern-upload-dropzone" onclick="document.getElementById('inputPortalFile').click();">
            <input type="file" name="portal_image_file" id="inputPortalFile" class="d-none" accept="image/*">
            <div class="avatar avatar-md bg-white rounded-circle shadow-xs mx-auto mb-2 d-flex align-items-center justify-content-center border">
              <i class="ti tabler-cloud-upload fs-3 text-primary"></i>
            </div>
            <div class="fw-bold text-dark fs-6 mb-1" id="uploadStatusText">
              คลิกที่นี่ หรือลากไฟล์รูปภาพมาวาง (JPG, PNG, WEBP)
            </div>
            <div class="text-muted small" id="uploadFilenameText">
              ขนาดไฟล์ไม่เกิน 10 MB (ระบบจะแสดงตัวอย่างสดบนแบนเนอร์ทันทีที่เลือกไฟล์)
            </div>
          </div>

          <!-- Direct URL input -->
          <div class="mt-3">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-light text-muted"><i class="ti tabler-link me-1"></i>URL รูปภาพ</span>
              <input type="text" name="portal_image_url" id="inputPortalImageUrl" class="form-control" 
                     value="{{ $currentPortalImgRel }}" placeholder="หรือวางลิงก์รูปภาพ เช่น assets/img/portal/custom_banner.jpg">
            </div>
          </div>

        </div>
      </div>

      <!-- STEP 2: ตั้งค่าการแสดงปุ่มลัดและตราสัญลักษณ์ -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2 bg-white">
          <div class="d-flex align-items-center gap-2.5">
            <span class="step-badge">2</span>
            <div>
              <h5 class="card-title mb-0 fw-bold text-dark" style="font-size: 1rem;">ตั้งค่าปุ่มลัดและตราสัญลักษณ์ (ปุ่มด้านขวาของแบนเนอร์)</h5>
              <small class="text-muted">เลือกเปิดหรือซ่อนปุ่มลัดและตราสัญลักษณ์รับรอง ISO ได้อย่างอิสระ</small>
            </div>
          </div>
          <!-- Master Switch Toggle -->
          <div class="form-check form-switch m-0 d-flex align-items-center gap-2">
            <input class="form-check-input" type="checkbox" name="portal_show_buttons" id="togglePortalShowButtons" value="1" {{ ($portalBg['show_buttons'] ?? true) ? 'checked' : '' }} style="width: 2.8rem; height: 1.4rem; cursor: pointer;">
            <label class="form-check-label fw-bold text-dark cursor-pointer mb-0" for="togglePortalShowButtons" id="lblMasterToggle" style="font-size: 0.88rem;">
              {{ ($portalBg['show_buttons'] ?? true) ? 'เปิดแสดงปุ่มทั้งหมด' : 'ปิดการแสดงปุ่ม (ซ่อนทั้งหมด)' }}
            </label>
          </div>
        </div>

        <div class="card-body p-4" id="buttonsConfigBody" style="{{ ($portalBg['show_buttons'] ?? true) ? '' : 'opacity: 0.55; pointer-events: none;' }}">
          <div class="row g-3">
            
            <!-- Item 1: Certificate ISO 9001:2026 -->
            <div class="col-md-6 col-12">
              <div class="switch-feature-card {{ ($portalBg['show_btn_cert'] ?? true) ? 'is-on' : '' }}">
                <div class="d-flex align-items-center gap-3">
                  <span class="badge bg-label-info p-2 rounded-2"><i class="ti tabler-certificate fs-4"></i></span>
                  <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">ปุ่ม 1: Certificate ISO 9001:2026</span>
                    <small class="text-muted">เปิดป๊อปอัปใบรับรองมาตรฐาน ISO 9001</small>
                  </div>
                </div>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input sub-btn-toggle" type="checkbox" name="portal_show_btn_cert" id="toggleBtnCert" value="1" {{ ($portalBg['show_btn_cert'] ?? true) ? 'checked' : '' }} style="width: 2.4rem; height: 1.25rem; cursor: pointer;">
                </div>
              </div>
            </div>

            <!-- Item 2: คู่มืออำนาจดำเนินการ -->
            <div class="col-md-6 col-12">
              <div class="switch-feature-card {{ ($portalBg['show_btn_manual'] ?? true) ? 'is-on' : '' }}">
                <div class="d-flex align-items-center gap-3">
                  <span class="badge bg-label-primary p-2 rounded-2"><i class="ti tabler-book fs-4"></i></span>
                  <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">ปุ่ม 2: คู่มืออำนาจดำเนินการ</span>
                    <small class="text-muted">เปิดตารางอำนาจดำเนินการบริหารจัดการ</small>
                  </div>
                </div>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input sub-btn-toggle" type="checkbox" name="portal_show_btn_manual" id="toggleBtnManual" value="1" {{ ($portalBg['show_btn_manual'] ?? true) ? 'checked' : '' }} style="width: 2.4rem; height: 1.25rem; cursor: pointer;">
                </div>
              </div>
            </div>

            <!-- Item 3: สถานะขึ้นทะเบียนเอกสาร -->
            <div class="col-md-6 col-12">
              <div class="switch-feature-card {{ ($portalBg['show_btn_status'] ?? true) ? 'is-on' : '' }}">
                <div class="d-flex align-items-center gap-3">
                  <span class="badge bg-label-success p-2 rounded-2"><i class="ti tabler-file-analytics fs-4"></i></span>
                  <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">ปุ่ม 3: สถานะขึ้นทะเบียนเอกสาร</span>
                    <small class="text-muted">ลิงก์เปิดหน้าตรวจสอบสถานะขึ้นทะเบียนเอกสาร</small>
                  </div>
                </div>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input sub-btn-toggle" type="checkbox" name="portal_show_btn_status" id="toggleBtnStatus" value="1" {{ ($portalBg['show_btn_status'] ?? true) ? 'checked' : '' }} style="width: 2.4rem; height: 1.25rem; cursor: pointer;">
                </div>
              </div>
            </div>

            <!-- Item 4: ตราสัญลักษณ์ CERTIFIED ISO 9001 -->
            <div class="col-md-6 col-12">
              <div class="switch-feature-card {{ ($portalBg['show_iso_badge'] ?? true) ? 'is-on' : '' }}">
                <div class="d-flex align-items-center gap-3">
                  <span class="badge bg-label-danger p-2 rounded-2"><i class="ti tabler-shield-check fs-4"></i></span>
                  <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">กล่องตราสัญลักษณ์ CERTIFIED ISO 9001</span>
                    <small class="text-muted">Bureau Veritas &amp; UKAS Systems</small>
                  </div>
                </div>
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input sub-btn-toggle" type="checkbox" name="portal_show_iso_badge" id="toggleIsoBadge" value="1" {{ ($portalBg['show_iso_badge'] ?? true) ? 'checked' : '' }} style="width: 2.4rem; height: 1.25rem; cursor: pointer;">
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- STEP 3: ปรับแสงเงา & บันทึกการเปลี่ยนแปลง -->
      <div class="save-bar-card mb-4">
        <div class="row align-items-center g-4">
          
          <!-- Left: Overlay Slider with Quick Preset Pills -->
          <div class="col-lg-7 col-12">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label fw-bold text-dark mb-0 d-flex align-items-center gap-1.5" style="font-size: 0.9rem;">
                <span class="step-badge" style="width: 24px; height: 24px; font-size: 0.78rem;">3</span>
                <span>ความเข้มม่านดำซ้อนทับ (Dark Overlay)</span>
              </label>
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-dark font-monospace fs-6 px-2.5 py-1" id="lblPortalOverlay">{{ $portalOverlay }}%</span>
              </div>
            </div>

            <input type="range" class="form-range" name="portal_overlay_opacity" id="inputPortalOverlay" min="10" max="95" step="5" value="{{ $portalOverlay }}">
            
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 pt-1">
              <span class="text-muted small">คลิกเลือกความเข้มสำเร็จรูป:</span>
              <div class="d-flex align-items-center gap-1.5">
                <button type="button" class="btn-overlay-preset" onclick="setOverlayValue(40)">สว่าง (40%)</button>
                <button type="button" class="btn-overlay-preset" onclick="setOverlayValue(60)">สมดุล (60%)</button>
                <button type="button" class="btn-overlay-preset {{ $portalOverlay === 70 ? 'active' : '' }}" onclick="setOverlayValue(70)">มาตรฐาน (70%)</button>
                <button type="button" class="btn-overlay-preset" onclick="setOverlayValue(85)">มืดเข้ม (85%)</button>
              </div>
            </div>
          </div>

          <!-- Right: Big Prominent Save Button -->
          <div class="col-lg-5 col-12">
            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" style="border-radius: 10px; font-size: 1.05rem;">
              <i class="ti tabler-device-floppy fs-3"></i>
              <span>บันทึกการตั้งค่าแบนเนอร์</span>
            </button>
            <div class="text-center text-muted small mt-2">
              <i class="ti tabler-circle-check text-success me-1"></i>เมื่อกดบันทึก หน้าหลักพอร์ทัลจะเปลี่ยนตามทันที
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
    <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 14px;">
      <div class="avatar avatar-lg rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="background: #eff6ff; color: #2563eb; width: 56px; height: 56px;">
        <i class="ti tabler-news fs-2"></i>
      </div>
      <h5 class="fw-bold mb-1 text-dark">การตั้งค่าพื้นหลังหน้าศูนย์รวมข่าวสารและกิจกรรม (/news)</h5>
      <p class="text-muted small mb-3">หน้าข่าวสารปัจจุบันใช้พื้นหลังแบบ DGA Honeycomb คมชัดระดับทางการ</p>
      <div class="d-inline-flex gap-2 justify-content-center">
        <a href="{{ url('/news') }}" target="_blank" class="btn btn-primary btn-sm px-3 py-1.5 fw-semibold shadow-xs">
          <i class="ti tabler-external-link me-1"></i>เปิดดูหน้าศูนย์รวมข่าวสารจริง
        </a>
      </div>
    </div>
  </div>

</div>
@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    
    // Live Preview Elements
    const livePortalBox = document.getElementById('livePortalPreview');
    const inputPortalFile = document.getElementById('inputPortalFile');
    const inputPortalImageUrl = document.getElementById('inputPortalImageUrl');
    const inputPortalOverlay = document.getElementById('inputPortalOverlay');
    const lblPortalOverlay = document.getElementById('lblPortalOverlay');
    const inputPortalPresetImage = document.getElementById('inputPortalPresetImage');
    const btnResetPortalStandard = document.getElementById('btnResetPortalStandard');
    const uploadStatusText = document.getElementById('uploadStatusText');
    const uploadFilenameText = document.getElementById('uploadFilenameText');

    const DEFAULT_PORTAL_IMG_REL = 'assets/img/portal/kumwell_dcc_hero_banner.jpg';
    const DEFAULT_PORTAL_IMG_FULL = '{{ asset("assets/img/portal/kumwell_dcc_hero_banner.jpg") }}';
    
    let currentPortalImgUrl = <?php echo json_encode($currentPortalImg); ?>;

    // Smooth preview re-rendering
    function updatePortalPreview() {
      const overlayPct = inputPortalOverlay ? parseInt(inputPortalOverlay.value, 10) : 70;
      const overlayMid = overlayPct / 100;
      const overlayStart = Math.max(0, Math.round((overlayMid - 0.35) * 100) / 100);
      const overlayEnd = Math.min(1, Math.round((overlayMid + 0.13) * 100) / 100);

      if (livePortalBox) {
        livePortalBox.style.backgroundImage = `linear-gradient(to right, rgba(2, 18, 41, ${overlayStart}) 0%, rgba(2, 18, 41, ${overlayMid}) 60%, rgba(2, 18, 41, ${overlayEnd}) 100%), url('${currentPortalImgUrl}')`;
        livePortalBox.style.backgroundSize = 'cover';
        livePortalBox.style.backgroundPosition = 'center';
      }

      if (lblPortalOverlay) {
        lblPortalOverlay.textContent = `${overlayPct}%`;
      }
    }

    // Quick Overlay Value Setter
    window.setOverlayValue = function(val) {
      if (inputPortalOverlay) {
        inputPortalOverlay.value = val;
        updatePortalPreview();
      }
      document.querySelectorAll('.btn-overlay-preset').forEach(btn => {
        btn.classList.toggle('active', btn.textContent.includes(val + '%'));
      });
    };

    // 1. Preset Choice Card Click
    document.querySelectorAll('.preset-choice-card').forEach(card => {
      card.addEventListener('click', function () {
        const imgRel = this.dataset.img;
        const imgFull = this.dataset.full;

        currentPortalImgUrl = imgFull;
        if (inputPortalImageUrl) inputPortalImageUrl.value = imgRel;
        if (inputPortalPresetImage) inputPortalPresetImage.value = imgRel;
        if (inputPortalFile) inputPortalFile.value = '';

        document.querySelectorAll('.preset-choice-card').forEach(c => c.classList.remove('active'));
        this.classList.add('active');

        if (uploadStatusText) uploadStatusText.textContent = 'คลิกที่นี่ หรือลากไฟล์รูปภาพมาวาง (JPG, PNG, WEBP)';
        if (uploadFilenameText) uploadFilenameText.textContent = 'ขนาดไฟล์ไม่เกิน 10 MB (ระบบจะแสดงตัวอย่างสดบนแบนเนอร์ทันทีที่เลือกไฟล์)';

        updatePortalPreview();
      });
    });

    // 2. File Upload Change
    if (inputPortalFile) {
      inputPortalFile.addEventListener('change', function () {
        if (this.files && this.files[0]) {
          const file = this.files[0];
          const reader = new FileReader();
          reader.onload = function (e) {
            currentPortalImgUrl = e.target.result;
            if (inputPortalImageUrl) inputPortalImageUrl.value = file.name;
            if (inputPortalPresetImage) inputPortalPresetImage.value = '';

            document.querySelectorAll('.preset-choice-card').forEach(c => c.classList.remove('active'));

            if (uploadStatusText) uploadStatusText.innerHTML = `<span class="text-success"><i class="ti tabler-circle-check me-1"></i>เลือกไฟล์: ${file.name}</span>`;
            if (uploadFilenameText) uploadFilenameText.textContent = `ขนาดไฟล์: ${(file.size / 1024).toFixed(1)} KB (แสดงตัวอย่างสดบนแบนเนอร์แล้ว)`;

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
          currentPortalImgUrl = val.startsWith('http') ? val : '{{ asset("") }}' + val.replace(/^\//, '');
          if (inputPortalPresetImage) inputPortalPresetImage.value = val;
          document.querySelectorAll('.preset-choice-card').forEach(c => c.classList.remove('active'));
          updatePortalPreview();
        }
      });
    }

    // 4. Dark Overlay Slider Change
    if (inputPortalOverlay) {
      inputPortalOverlay.addEventListener('input', function() {
        updatePortalPreview();
        document.querySelectorAll('.btn-overlay-preset').forEach(btn => {
          btn.classList.toggle('active', btn.textContent.includes(this.value + '%'));
        });
      });
    }

    // 5. Reset to Standard Kumwell DCC Button
    if (btnResetPortalStandard) {
      btnResetPortalStandard.addEventListener('click', function () {
        currentPortalImgUrl = DEFAULT_PORTAL_IMG_FULL;
        if (inputPortalImageUrl) inputPortalImageUrl.value = DEFAULT_PORTAL_IMG_REL;
        if (inputPortalPresetImage) inputPortalPresetImage.value = DEFAULT_PORTAL_IMG_REL;
        if (inputPortalFile) inputPortalFile.value = '';

        document.querySelectorAll('.preset-choice-card').forEach((c, idx) => {
          c.classList.toggle('active', idx === 0);
        });

        if (uploadStatusText) uploadStatusText.textContent = 'คลิกที่นี่ หรือลากไฟล์รูปภาพมาวาง (JPG, PNG, WEBP)';
        if (uploadFilenameText) uploadFilenameText.textContent = 'ขนาดไฟล์ไม่เกิน 10 MB (ระบบจะแสดงตัวอย่างสดบนแบนเนอร์ทันทีที่เลือกไฟล์)';

        setOverlayValue(70);
        updatePortalPreview();
      });
    }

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

      if (toggleBtnCert) toggleBtnCert.closest('.switch-feature-card').classList.toggle('is-on', showCert);
      if (toggleBtnManual) toggleBtnManual.closest('.switch-feature-card').classList.toggle('is-on', showManual);
      if (toggleBtnStatus) toggleBtnStatus.closest('.switch-feature-card').classList.toggle('is-on', showStatus);
      if (toggleIsoBadge) toggleIsoBadge.closest('.switch-feature-card').classList.toggle('is-on', showBadge);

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

    // 7. Desktop vs Tablet Preview Switcher
    const btnPreviewDesktop = document.getElementById('btnPreviewDesktop');
    const btnPreviewTablet = document.getElementById('btnPreviewTablet');
    const portalMockupFrame = document.getElementById('portalMockupFrame');

    if (btnPreviewDesktop && btnPreviewTablet && portalMockupFrame) {
      btnPreviewDesktop.addEventListener('click', function() {
        this.classList.add('active');
        btnPreviewTablet.classList.remove('active');
        portalMockupFrame.style.maxWidth = '100%';
      });
      btnPreviewTablet.addEventListener('click', function() {
        this.classList.add('active');
        btnPreviewDesktop.classList.remove('active');
        portalMockupFrame.style.maxWidth = '768px';
      });
    }

    // Initial render
    updatePortalPreview();
    updateButtonsPreview();
  });
</script>
@endsection
