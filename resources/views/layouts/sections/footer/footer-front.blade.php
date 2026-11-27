<!-- Frontend Footer: CMU-Style Dark Twilight Scenic Footer with Kumwell Logo -->
<footer class="cmu-style-footer text-white pt-5 pb-4 pb-lg-5 position-relative">

  <!-- Scenic Background with Twilight Gradient Overlay -->
  <div class="cmu-footer-bg"></div>

  <div class="container-fluid px-4 px-xl-5 position-relative cmu-footer-container" style="z-index: 2;">

    <!-- Top Row: Logo Brand (Left-Aligned with Shimmer Effect) -->
    <div class="row mb-3 pb-2 align-items-center">
      <div class="col-12 d-flex align-items-center">
        <a href="{{ url('/') }}" class="cmu-footer-logo-link d-inline-block">
          <div class="logo-shimmer">
            <img src="{{ asset('assets/img/footer_logo_2x.webp') }}" alt="Kumwell Logo"
              style="height: 52px; width: auto; object-fit: contain;">
          </div>
        </a>
      </div>
    </div>

    <!-- 4 Columns Grid: Balanced Symmetrical 4-Column Layout (3 - 3 - 3 - 3 = 100%) -->
    <div class="row g-4 mb-3 align-items-start">

      <!-- Column 1 (25%): ติดต่อบริษัท / DCC -->
      <div class="col-xl-3 col-lg-3 col-md-6 cmu-footer-col">
        <h6 class="cmu-col-title">{{ __('ติดต่อบริษัท / DCC') }}</h6>

        <!-- ข้อมูลบริษัท & ที่อยู่ -->
        <div class="mb-3">
          <div class="d-flex align-items-center mb-1 text-white fw-semibold">
            <i class="ti tabler-circle-dot fs-6 me-2 text-warning"></i>
            <span>{{ __('บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)') }}</span>
          </div>
          <div class="text-white-50 small ps-4 mb-2 lh-base">
            {{ __('100/3-4 หมู่ 6 ซอยปิ่นนคร 3 ถ.บรมราชชนนี แขวงตลิ่งชัน เขตตลิ่งชัน กรุงเทพฯ 10170') }}
          </div>
          <div class="text-white-50 small ps-4 d-flex flex-column gap-1">
            <div><i class="ti tabler-phone me-2 opacity-75"></i>{{ __('โทรศัพท์ : +66 2880 7700') }}</div>
            <div><i class="ti tabler-printer me-2 opacity-75"></i>{{ __('โทรสาร : +66 2880 7719') }}</div>
            <div><i class="ti tabler-mail me-2 opacity-75"></i>{{ __('อีเมล : dcc@kumwell.com') }}</div>
          </div>
        </div>

        <!-- ช่องทางการร้องเรียน -->
        <div class="mt-2 pt-1">
          <div class="d-flex align-items-center mb-1 text-white fw-semibold">
            <i class="ti tabler-circle-dot fs-6 me-2 text-warning"></i>
            <span>{{ __('ช่องทางการร้องเรียน') }}</span>
          </div>
          <div class="ps-4 small d-flex flex-column gap-1">
            <a href="{{ url('/dar/create') }}" class="cmu-sub-link">
              <i
                class="ti tabler-message-circle me-1 opacity-75"></i>{{ __('ช่องทางการแจ้งเรื่องร้องเรียน ระบบบริหารงานคุณภาพ QMES') }}
            </a>
            <a href="{{ url('/dar/create') }}" class="cmu-sub-link">
              <i
                class="ti tabler-message-circle me-1 opacity-75"></i>{{ __('ช่องทางเสนอแนะและแจ้งประเด็น CAR / PAR Online') }}
            </a>
          </div>
        </div>
      </div>

      <!-- Column 2 (25%): บริการสำคัญ (8 Items - Balanced Height) -->
      <div class="col-xl-3 col-lg-3 col-md-6 cmu-footer-col">
        <h6 class="cmu-col-title">{{ __('บริการสำคัญ') }}</h6>
        <ul class="list-unstyled cmu-nav-links mb-0 small">
          <li><a href="tel:028807700"><span class="cmu-arrow">&raquo;</span> {{ __('เบอร์โทรศัพท์ภายใน DCC') }}</a>
          </li>
          <li><a href="{{ url('/document-center/all') }}"><span class="cmu-arrow">&raquo;</span>
              {{ __('แผนผังกระบวนการ QMES') }}</a></li>
          <li><a href="#qms-overview"><span class="cmu-arrow">&raquo;</span> {{ __('การฝึกอบรมและข้อกำหนด ISO') }}</a>
          </li>
          <li><a href="#qms-overview"><span class="cmu-arrow">&raquo;</span>
              {{ __('คู่มือคุณภาพและมาตรฐานการทำงาน') }}</a></li>
          <li><a href="https://mail.kumwell.com" target="_blank"><span class="cmu-arrow">&raquo;</span>
              {{ __('KUMWELL MAIL (ระบบอีเมล)') }}</a></li>
          <li><a href="https://erp.kumwell.com" target="_blank"><span class="cmu-arrow">&raquo;</span>
              {{ __('KUMWELL MIS / ERP Intranet') }}</a></li>
          <li><a href="{{ url('/dashboard') }}"><span class="cmu-arrow">&raquo;</span>
              {{ __('สำหรับเจ้าหน้าที่และ Auditor') }}</a></li>
          <li><a href="{{ url('/distribution/list') }}"><span class="cmu-arrow">&raquo;</span>
              {{ __('ระบบติดตามเอกสารรอทบทวน') }}</a></li>
        </ul>
      </div>

      <!-- Column 3 (25%): Site Map (8 Items - Balanced Height) -->
      <div class="col-xl-3 col-lg-3 col-md-6 cmu-footer-col">
        <h6 class="cmu-col-title">{{ __('Site Map') }}</h6>
        <ul class="list-unstyled cmu-nav-links mb-0 small">
          <li><a href="{{ url('/document-center/all?type=PR') }}"><span class="cmu-arrow">&raquo;</span>
              {{ __('หมวดระเบียบปฏิบัติ (SOP)') }}</a></li>
          <li><a href="{{ url('/document-center/all?type=WI') }}"><span class="cmu-arrow">&raquo;</span>
              {{ __('วิธีปฏิบัติงาน (WI)') }}</a></li>
          <li><a href="{{ url('/document-center/all?type=FM') }}"><span class="cmu-arrow">&raquo;</span>
              {{ __('แบบฟอร์มมาตรฐาน (Forms)') }}</a></li>
          <li><a href="{{ route('front-news') }}"><span class="cmu-arrow">&raquo;</span>
              {{ __('ข่าวสารและประกาศ DCC') }}</a></li>
          <li><a href="#qms-overview"><span class="cmu-arrow">&raquo;</span>
              {{ __('ข้อมูลมาตรฐาน ISO 9001:2026') }}</a></li>
          <li><a href="#qms-overview"><span class="cmu-arrow">&raquo;</span>
              {{ __('นโยบายความมั่นคงปลอดภัย ISO 27001') }}</a></li>
          <li><a href="#dcc-contact"><span class="cmu-arrow">&raquo;</span> {{ __('ติดต่อศูนย์ควบคุมเอกสาร') }}</a>
          </li>
          <li><a href="{{ url('/document-center/all') }}"><span class="cmu-arrow">&raquo;</span>
              {{ __('Site Map คลังเอกสารทั้งหมด') }}</a></li>
        </ul>
      </div>

      <!-- Column 4 (25%): เยี่ยมชม / ช่องทางสื่อสาร (Balanced Layout & Proportions) -->
      <div class="col-xl-3 col-lg-3 col-md-6 cmu-footer-col">

        <!-- เยี่ยมชมระบบ -->
        <div class="mb-2">
          <h6 class="cmu-col-title mb-2">{{ __('เยี่ยมชมระบบสารสนเทศ') }}</h6>
          <ul class="list-unstyled cmu-nav-links mb-0 small">
            <li><a href="javascript:void(0)"><span class="cmu-arrow">&raquo;</span>
                {{ __('Kumwell QMES 360 องศา (Virtual DCC)') }}</a></li>
            <li><a href="javascript:void(0)"><span class="cmu-arrow">&raquo;</span>
                {{ __('วิดีทัศน์แนะนำระบบควบคุมเอกสาร') }}</a></li>
          </ul>
        </div>

        <!-- ช่องทางสื่อสาร -->
        <div class="mb-3">
          <h6 class="cmu-col-title mb-1">{{ __('ช่องทางสื่อสาร') }}</h6>
          <div class="text-white-50 small">
            Website : <a href="https://www.kumwell.com" target="_blank"
              class="text-white text-decoration-none hover-underline">https://www.kumwell.com</a>
          </div>
        </div>

        <!-- Social Media Icons (6 Circular White Buttons) -->
        <div class="d-flex align-items-center gap-2 mb-3">
          <a href="https://www.facebook.com/KumwellSafetyToSociety" target="_blank" class="cmu-social-icon"
            title="Facebook">
            <i class="ti tabler-brand-facebook"></i>
          </a>
          <a href="https://www.youtube.com/@kumwellofficial" target="_blank" class="cmu-social-icon" title="YouTube">
            <i class="ti tabler-brand-youtube"></i>
          </a>
          <a href="https://twitter.com/kumwell" target="_blank" class="cmu-social-icon" title="X (Twitter)">
            <i class="ti tabler-brand-x"></i>
          </a>
          <a href="https://www.tiktok.com/@kumwell" target="_blank" class="cmu-social-icon" title="TikTok">
            <i class="ti tabler-brand-tiktok"></i>
          </a>
          <a href="https://www.instagram.com/kumwell" target="_blank" class="cmu-social-icon" title="Instagram">
            <i class="ti tabler-brand-instagram"></i>
          </a>
          <a href="https://line.me" target="_blank" class="cmu-social-icon" title="LINE Official">
            <i class="ti tabler-brand-line"></i>
          </a>
        </div>

        <!-- Voice of Customer (Pill Speech Bubble with Tail) -->
        <a href="{{ url('/dar/create') }}"
          class="cmu-voc-bubble d-inline-block text-decoration-none text-white w-100 text-center"
          style="max-width: 260px;">
          <div class="cmu-voc-sub">{{ __('ช่องทางการให้ข้อเสนอแนะ/ร้องเรียน') }}</div>
          <div class="cmu-voc-main">{{ __('Voice of Customer') }}</div>
        </a>

      </div>

    </div>

    <!-- Bottom Copyright Bar (Centered) -->
    <div class="pt-4 pb-2 border-top border-white border-opacity-10 text-center">
      <p class="text-white-50 small mb-0" style="letter-spacing: 0.3px;">
        Copyright &copy; {{ date('Y') }} Kumwell Corporation Public Co., Ltd. All rights reserved.
      </p>
    </div>

  </div>

  <!-- Scroll to Top Button (Matches Bottom Right Floating in Reference) -->
  <button type="button" class="cmu-scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
    title="กลับสู่ด้านบน">
    <i class="ti tabler-chevron-up fs-5"></i>
  </button>
</footer>

<style>
  .cmu-style-footer {
    background-color: #12101a;
    overflow: hidden;
    color: #ffffff;
    font-size: 0.875rem;
    position: relative;
    margin-top: 0 !important;
    border-top: none !important;
    box-shadow: none !important;
  }

  .cmu-footer-container {
    max-width: 1540px;
    margin: 0 auto;
  }

  /* Scenic Background: Twilight Dusk Silhouette */
  .cmu-footer-bg {
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(to bottom,
        rgba(20, 18, 28, 0.90) 0%,
        rgba(15, 13, 22, 0.84) 40%,
        rgba(10, 8, 15, 0.88) 75%,
        rgba(6, 5, 10, 0.96) 100%),
      url('{{ asset('assets/img/portal/footer_bg.jpg') }}');
    background-size: cover;
    background-position: center bottom;
    background-repeat: no-repeat;
    opacity: 0.98;
    z-index: 1;
  }

  /* Logo link transition & Shimmer effect (ไม่เด้ง ไม่ขยาย แค่เลื่อมตัวอักษร) */
  .cmu-footer-logo-link {
    transition: opacity 0.2s ease;
    display: inline-block;
  }

  .cmu-footer-logo-link:hover {
    opacity: 1;
  }

  /* Logo Glistening Shimmer Effect on Hover (ประกายแสงเลื่อมพาดผ่านตัวอักษร) */
  .logo-shimmer {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    cursor: pointer;
  }

  .logo-shimmer img {
    display: block;
    transition: filter 0.2s ease;
  }

  .logo-shimmer::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -150%;
    width: 60%;
    height: 200%;
    background: linear-gradient(115deg,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.25) 25%,
        rgba(255, 255, 255, 0.95) 50%,
        rgba(255, 255, 255, 0.25) 75%,
        rgba(255, 255, 255, 0) 100%);
    transform: rotate(25deg);
    pointer-events: none;
    opacity: 0;
    mix-blend-mode: screen;
  }

  .cmu-footer-logo-link:hover .logo-shimmer::after,
  .logo-shimmer:hover::after {
    opacity: 1;
    animation: shimmerSweep 0.85s cubic-bezier(0.25, 1, 0.5, 1) forwards;
  }

  .cmu-footer-logo-link:hover .logo-shimmer img,
  .logo-shimmer:hover img {
    filter: brightness(1.12);
  }

  @keyframes shimmerSweep {
    0% {
      left: -150%;
    }

    100% {
      left: 200%;
    }
  }

  /* Headings */
  .cmu-col-title {
    color: #ffffff;
    font-weight: 700;
    font-size: 1.05rem;
    margin-bottom: 1.15rem;
    letter-spacing: 0.2px;
  }

  /* Links with Arrow & Sublinks */
  .cmu-arrow {
    color: rgba(255, 255, 255, 0.6);
    font-size: 1rem;
    margin-right: 6px;
    transition: margin-right 0.15s ease, color 0.15s ease;
  }

  .cmu-nav-links li {
    margin-bottom: 0.45rem;
  }

  .cmu-nav-links a {
    color: rgba(255, 255, 255, 0.82) !important;
    text-decoration: none !important;
    display: inline-block;
    transition: color 0.15s ease, transform 0.15s ease;
  }

  .cmu-nav-links a:hover {
    color: #ffffff !important;
    transform: translateX(4px);
  }

  .cmu-nav-links a:hover .cmu-arrow {
    color: #ffffff;
    margin-right: 8px;
  }

  .cmu-sub-link {
    color: rgba(255, 255, 255, 0.75) !important;
    text-decoration: none !important;
    transition: color 0.15s ease;
    line-height: 1.45;
  }

  .cmu-sub-link:hover {
    color: #ffffff !important;
    text-decoration: underline !important;
  }

  /* Circular White Social Buttons */
  .cmu-social-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background-color: #ffffff;
    color: #1a1a24 !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.05rem;
    transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
  }

  .cmu-social-icon:hover {
    transform: translateY(-3px);
    background-color: #ea580c;
    color: #ffffff !important;
  }

  /* Voice of Customer Pill Bubble with Tail */
  .cmu-voc-bubble {
    position: relative;
    border: 1.5px solid rgba(255, 255, 255, 0.9);
    border-radius: 30px;
    padding: 7px 20px 8px 20px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(6px);
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .cmu-voc-bubble::after {
    content: '';
    position: absolute;
    bottom: -9px;
    left: 42px;
    border-width: 9px 8px 0 0;
    border-style: solid;
    border-color: rgba(255, 255, 255, 0.9) transparent transparent transparent;
    display: block;
    width: 0;
  }

  .cmu-voc-bubble:hover {
    border-color: #ffffff;
    background: rgba(255, 255, 255, 0.15);
    transform: translateY(-2px);
  }

  .cmu-voc-bubble:hover::after {
    border-top-color: #ffffff;
  }

  .cmu-voc-sub {
    font-size: 0.7rem;
    color: rgba(255, 255, 255, 0.85);
    line-height: 1.2;
    text-align: center;
  }

  .cmu-voc-main {
    font-size: 1.05rem;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: 0.3px;
    text-align: center;
    line-height: 1.2;
  }

  /* Floating Scroll to Top Button */
  .cmu-scroll-top {
    position: absolute;
    bottom: 120px;
    right: 24px;
    width: 38px;
    height: 38px;
    background: #343741;
    color: #ffffff;
    border: none;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    transition: background 0.2s ease, transform 0.2s ease;
    cursor: pointer;
  }

  .cmu-scroll-top:hover {
    background: #ea580c;
    transform: translateY(-2px);
  }

  .hover-underline:hover {
    text-decoration: underline !important;
  }

  @media (max-width: 991.98px) {
    .cmu-footer-col {
      margin-bottom: 1.5rem;
    }
  }

  @media (max-width: 575.98px) {
    .cmu-scroll-top {
      right: 14px;
      bottom: 60px;
      width: 34px;
      height: 34px;
    }

    .cmu-col-title {
      font-size: 0.95rem;
      margin-bottom: 0.75rem;
    }

    .cmu-voc-bubble {
      max-width: 100% !important;
    }
  }
</style>
