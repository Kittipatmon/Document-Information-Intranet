@php
  use Illuminate\Support\Facades\Route;
  use Illuminate\Support\Facades\Auth;
@endphp

<!-- Frontend Header / Navigation (Original 2-Tier Bar with Kumwell DCC Content & Appearance) -->
<header class="kmutt-portal-header">

  <!-- 1. Top Utility Bar (แถบด้านบนแบบเดิม) -->
  <div class="kmutt-topbar py-2 py-md-3">
    <div class="container-fluid kmutt-header-container d-flex flex-wrap flex-lg-nowrap justify-content-between align-items-center">

      <!-- Brand Logo on Left: Kumwell Logo + DOCUMENT INTRANET -->
      <a href="{{ url('/') }}"
        class="kmutt-brand-container d-flex align-items-center text-white text-decoration-none">
        <div
          class="kmutt-logo-wrapper d-inline-flex align-items-center justify-content-center me-2 me-md-3">
          <img src="{{ asset('assets/img/footer_logo_2x.webp') }}" alt="Kumwell Logo" class="kmutt-logo-img">
        </div>
        <div class="lh-sm border-start border-secondary border-opacity-50 ps-2 ps-md-3">
          <div class="kmutt-brand-title">
            DOCUMENT INTRANET
          </div>
          <div class="kmutt-brand-subtitle">
            {{ __('ศูนย์ควบคุมเอกสารสารสนเทศและระบบบริหารคุณภาพ QMES') }}
          </div>
        </div>
      </a>

      <!-- Right Utility Links (พนักงานทั่วไป | ผู้จัดทำเอกสาร | ... | Login) -->
      @php
        $currLocale = app()->getLocale();
      @endphp
      <div class="kmutt-utility-nav d-flex align-items-center ms-auto text-white-50">
        <a href="{{ url('/auth/login-basic?role=staff') }}"
          class="kmutt-role-link text-decoration-none">{{ __('พนักงานทั่วไป') }}</a>
        <span class="text-secondary opacity-50">|</span>
        <a href="{{ url('/auth/login-basic?role=originator') }}"
          class="kmutt-role-link text-decoration-none">{{ __('ผู้จัดทำเอกสาร (Originator)') }}</a>
        <span class="text-secondary opacity-50">|</span>
        <a href="{{ route('front-reviewer-approval') }}"
          class="kmutt-role-link text-decoration-none d-inline-flex align-items-center">
          <span>{{ __('ผู้ทบทวนและอนุมัติ') }}</span>
          <span
            class="badge rounded-circle bg-danger text-white ms-2 d-inline-flex align-items-center justify-content-center p-0"
            style="width: 20px; height: 20px; min-width: 20px; font-size: 0.65rem; font-weight: 700; line-height: 1;">{{ $countPending ?? ($navbarReviewerPendingCount ?? 11) }}</span>
        </a>
        <span class="text-secondary opacity-50">|</span>
        <a href="{{ url('/auth/login-basic?role=auditor') }}"
          class="kmutt-role-link text-decoration-none">{{ __('ผู้ตรวจประเมิน') }}</a>
        <span class="text-secondary opacity-50">|</span>

        <!-- Search Icon Trigger -->
        <a href="{{ route('front-registered-documents') }}" class="text-warning text-decoration-none hover-white"
          title="{{ __('ค้นหาเอกสาร') }}">
          <i class="ti tabler-search fs-5"></i>
        </a>

        <span class="text-secondary opacity-50">|</span>

        <!-- Language Switcher (TH / EN) -->
        <div class="d-flex align-items-center gap-1 kmutt-lang-switcher">
          @if ($currLocale === 'th')
            <span class="fw-bold text-white px-1">TH</span>
            <span class="text-secondary opacity-50">/</span>
            <a href="{{ url('lang/en') }}" class="text-warning text-decoration-none hover-white px-1"
              title="Switch to English">EN</a>
          @else
            <a href="{{ url('lang/th') }}" class="text-warning text-decoration-none hover-white px-1"
              title="เปลี่ยนเป็นภาษาไทย">TH</a>
            <span class="text-secondary opacity-50">/</span>
            <span class="fw-bold text-white px-1">EN</span>
          @endif
        </div>

        <span class="text-secondary opacity-50">|</span>

        <!-- User Login / Profile Button -->
        @if (Auth::check())
          <div class="dropdown d-flex align-items-center">
            <a href="javascript:void(0);"
              class="text-white text-decoration-none hover-white d-inline-flex align-items-center gap-1 px-2 py-1 rounded border border-warning border-opacity-75 bg-dark bg-opacity-25 dropdown-toggle hide-arrow"
              data-bs-toggle="dropdown" aria-expanded="false" title="{{ Auth::user()->name }}">
              <i class="ti tabler-user-check fs-5 text-warning"></i>
              <span class="fw-medium text-white small text-truncate" style="max-width: 140px;">
                {{ Auth::user()->name }}
              </span>
              @if (Auth::user()->emp_code)
                <span class="badge bg-warning text-dark px-1 py-0 rounded-pill ms-1" style="font-size: 0.65rem;">
                  {{ Auth::user()->emp_code }}
                </span>
              @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end kmutt-user-dropdown-menu shadow-lg py-2 mt-2"
              style="min-width: 220px;">
              <li class="px-3 py-2 border-bottom">
                <div class="fw-bold text-dark text-truncate">{{ Auth::user()->name }}</div>
                <div class="text-muted small">รหัสพนักงาน: <span
                    class="text-warning fw-semibold">{{ Auth::user()->emp_code }}</span></div>
                @if (Auth::user()->email)
                  <div class="text-muted small text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}
                  </div>
                @endif
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center py-2" href="{{ url('/dashboard') }}">
                  <i class="ti tabler-layout-dashboard me-2 text-warning fs-5"></i>
                  <span>ระบบจัดการ Dashboard</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('document-center-my') }}">
                  <i class="ti tabler-files me-2 text-primary fs-5"></i>
                  <span>เอกสารของฉัน</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('dar-my') }}">
                  <i class="ti tabler-file-pencil me-2 text-info fs-5"></i>
                  <span>คำขอ DAR ของฉัน</span>
                </a>
              </li>
              <li>
                <hr class="dropdown-divider my-1">
              </li>
              <li>
                <a class="dropdown-item text-danger d-flex align-items-center py-2" href="{{ route('logout') }}"
                  onclick="event.preventDefault(); document.getElementById('front-logout-form').submit();">
                  <i class="ti tabler-logout me-2 fs-5"></i>
                  <span>ออกจากระบบ (Logout)</span>
                </a>
                <form id="front-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                  @csrf
                </form>
              </li>
            </ul>
          </div>
        @else
          <div class="d-flex align-items-center">
            <a href="{{ url('/auth/login-basic') }}"
              class="text-white text-decoration-none hover-white d-inline-flex align-items-center gap-1 px-2 py-1 rounded border border-secondary border-opacity-50 hover-border-warning"
              title="เข้าสู่ระบบ">
              <i class="ti tabler-user fs-5 text-warning"></i>
              <span class="fw-medium text-white small">Login</span>
            </a>
          </div>
        @endif
      </div>

    </div>
  </div>
</header>

<!-- Sticky Navigation Bar (แถบเมนูหลักเลื่อนตามหน้าจอเมื่อ Scroll ลง) -->
<div class="kmutt-navbar-wrapper sticky-top">
  <!-- Orange Line Separator (เส้นคั่นสีส้มเอกลักษณ์เดิม) -->
  <div class="kmutt-accent-line"></div>

  <!-- 2. Main Navigation Bar (แถบสีกรมท่าเข้มเดิม พร้อมเนื้อหาและรูปลักษณ์ Dropdown ตามรูปที่ 1-5) -->
  <nav class="kmutt-navbar navbar navbar-expand-lg py-0">
    <div class="container-fluid kmutt-header-container">

      <!-- Mobile Hamburger Toggler -->
      <button class="navbar-toggler border-0 text-white py-2 px-2 d-lg-none d-flex align-items-center gap-2"
        type="button" data-bs-toggle="collapse" data-bs-target="#kumwellNavMenu" aria-controls="kumwellNavMenu"
        aria-expanded="false" aria-label="Toggle navigation">
        <i class="ti tabler-menu-2 fs-3 text-warning"></i>
        <span class="fs-6 fw-semibold text-white">{{ __('เมนูหลัก / Menu') }}</span>
      </button>

      <div class="collapse navbar-collapse" id="kumwellNavMenu">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">

          <!-- ขอดำเนินการขึ้นทะเบียน (DAR) -->
          <li class="nav-item dropdown kumwell-dropdown">
            <a class="nav-link kumwell-nav-link dropdown-toggle text-white px-3 py-3" href="javascript:void(0)"
              role="button" data-bs-toggle="dropdown" aria-expanded="false">
              {{ __('ขอดำเนินการขึ้นทะเบียน') }}
            </a>
            <ul class="dropdown-menu kumwell-menu shadow-lg">
              <li>
                <a class="dropdown-item" href="{{ route('front-dar-registration') }}">
                  {{ __('ขอดำเนินการขึ้นทะเบียนเอกสาร') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('calibration-create-registration') }}">
                  {{ __('ขอดำเนินการขึ้นทะเบียนเครื่องมือวัด') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item dropdown-item-muted" href="{{ url('/dar/pending') }}">
                  {{ __('ผู้ดูแลระบบ : ตารางเก็บข้อมูลการขึ้นทะเบียน (Backend)') }}
                </a>
              </li>
            </ul>
          </li>

          <!-- 1. เอกสารคุณภาพ (เนื้อหาและรูปลักษณ์ตามรูปที่ 4) -->
          <li class="nav-item dropdown kumwell-dropdown">
            <a class="nav-link kumwell-nav-link dropdown-toggle text-white px-3 py-3" href="javascript:void(0)"
              role="button" data-bs-toggle="dropdown" aria-expanded="false">
              {{ __('เอกสารคุณภาพ') }}
            </a>
            <ul class="dropdown-menu kumwell-menu shadow-lg">
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?type=PO') }}">
                  {{ __('นโยบายและประกาศ') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?type=PR') }}">
                  {{ __('ระเบียบบริษัท') }}
                </a>
              </li>

              <!-- Organization Chart -->
              <li class="dropdown-submenu">
                <a class="dropdown-item d-flex justify-content-between align-items-center"
                  href="{{ url('/document-center/all?category=org') }}">
                  <span>{{ __('Organization Chart') }}</span>
                  <span class="kumwell-chevron">&#8250;</span>
                </a>
                <ul class="dropdown-menu kumwell-submenu shadow-lg">
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?category=org_main') }}">{{ __('โครงสร้างองค์กรหลัก (Company Organization)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?category=org_qms') }}">{{ __('โครงสร้างสายบริหาร QMES (QMES Organization)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?category=org_dept') }}">{{ __('ผังโครงสร้างรายฝ่าย / แผนก') }}</a>
                  </li>
                </ul>
              </li>

              <!-- คู่มือกระบวนการปฏิบัติงาน (QP) -->
              <li class="dropdown-submenu">
                <a class="dropdown-item d-flex justify-content-between align-items-center"
                  href="{{ url('/document-center/all?type=PR') }}">
                  <span>{{ __('คู่มือกระบวนการปฏิบัติงาน (QP)') }}</span>
                  <span class="kumwell-chevron">&#8250;</span>
                </a>
                <ul class="dropdown-menu kumwell-submenu shadow-lg">
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=PR&dept=QA') }}">{{ __('QP ฝ่ายบริหารและประกันคุณภาพ (QA/QMR)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=PR&dept=Production') }}">{{ __('QP ฝ่ายวิศวกรรมและการผลิต (Production)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=PR&dept=Sales') }}">{{ __('QP ฝ่ายขายและการตลาด (Sales & Mkt)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=PR&dept=Purchasing') }}">{{ __('QP ฝ่ายจัดซื้อและคลังสินค้า (Supply Chain)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=PR') }}">{{ __('ดูคู่มือกระบวนการปฏิบัติงาน (QP) ทั้งหมด') }}</a>
                  </li>
                </ul>
              </li>

              <!-- วิธีการปฏิบัติงาน (WI) -->
              <li class="dropdown-submenu">
                <a class="dropdown-item d-flex justify-content-between align-items-center"
                  href="{{ url('/document-center/all?type=WI') }}">
                  <span>{{ __('วิธีการปฏิบัติงาน (WI)') }}</span>
                  <span class="kumwell-chevron">&#8250;</span>
                </a>
                <ul class="dropdown-menu kumwell-submenu shadow-lg">
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=WI&cat=qa') }}">{{ __('WI งานตรวจสอบและทดสอบคุณภาพ (QA/QC)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=WI&cat=prod') }}">{{ __('WI งานผลิตและการประกอบอุปกรณ์') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=WI&cat=install') }}">{{ __('WI งานติดตั้งระบบป้องกันฟ้าผ่าและกราวด์') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=WI&cat=it') }}">{{ __('WI ความปลอดภัยสารสนเทศ IT & Security') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=WI') }}">{{ __('ดูวิธีการปฏิบัติงาน (WI) ทั้งหมด') }}</a>
                  </li>
                </ul>
              </li>

              <!-- Job Description -->
              <li class="dropdown-submenu">
                <a class="dropdown-item d-flex justify-content-between align-items-center"
                  href="{{ url('/document-center/all?type=JD') }}">
                  <span>{{ __('Job Description') }}</span>
                  <span class="kumwell-chevron">&#8250;</span>
                </a>
                <ul class="dropdown-menu kumwell-submenu shadow-lg">
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=JD&level=mgmt') }}">{{ __('JD ระดับผู้บริหารและหัวหน้าแผนก') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=JD&level=eng') }}">{{ __('JD ระดับวิศวกรและผู้ชำนาญการ') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=JD&level=staff') }}">{{ __('JD ระดับพนักงานและผู้ปฏิบัติการ') }}</a>
                  </li>
                </ul>
              </li>

              <!-- แบบฟอร์ม (QF) -->
              <li class="dropdown-submenu">
                <a class="dropdown-item d-flex justify-content-between align-items-center"
                  href="{{ url('/document-center/all?type=FM') }}">
                  <span>{{ __('แบบฟอร์ม (QF)') }}</span>
                  <span class="kumwell-chevron">&#8250;</span>
                </a>
                <ul class="dropdown-menu kumwell-submenu shadow-lg">
                  <li><a class="dropdown-item"
                      href="{{ url('/dar/create') }}">{{ __('แบบฟอร์มขอขึ้นทะเบียนและแก้ไข (DAR Form)') }}</a></li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=FM&cat=audit') }}">{{ __('แบบฟอร์ม Audit Checklist & Report') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=FM&cat=car') }}">{{ __('แบบฟอร์มรายงานข้อบกพร่อง CAR / PAR') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=FM&cat=dist') }}">{{ __('แบบฟอร์มบันทึกการแจกจ่ายเอกสาร') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?type=FM') }}">{{ __('ดูแบบฟอร์ม (QF) ทั้งหมด') }}</a></li>
                </ul>
              </li>
            </ul>
          </li>

          <!-- 2. ข้อมูลผลิตภัณฑ์ (เนื้อหาและรูปลักษณ์ตามรูปที่ 5) -->
          <li class="nav-item dropdown kumwell-dropdown">
            <a class="nav-link kumwell-nav-link dropdown-toggle text-white px-3 py-3" href="javascript:void(0)"
              role="button" data-bs-toggle="dropdown" aria-expanded="false">
              {{ __('ข้อมูลผลิตภัณฑ์') }}
            </a>
            <ul class="dropdown-menu kumwell-menu shadow-lg">
              <li class="dropdown-submenu">
                <a class="dropdown-item d-flex justify-content-between align-items-center"
                  href="{{ url('/document-center/all?cat=product') }}">
                  <span>Kumwell</span>
                  <span class="kumwell-chevron">&#8250;</span>
                </a>
                <ul class="dropdown-menu kumwell-submenu shadow-lg">
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?product=grounding') }}">{{ __('ระบบต่อลงดิน (Grounding System)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?product=lightning') }}">{{ __('ระบบป้องกันฟ้าผ่า (Lightning Protection)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?product=surge') }}">{{ __('ระบบป้องกันเสิร์จ (Surge Protection Device)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?product=warning') }}">{{ __('ระบบเตือนภัยฟ้าผ่า (Lightning Warning System)') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?cat=product') }}">{{ __('แคตตาล็อกผลิตภัณฑ์ Kumwell ทั้งหมด') }}</a>
                  </li>
                </ul>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?category=comparison') }}">
                  {{ __('คู่เทียบ') }}
                </a>
              </li>
            </ul>
          </li>

          <!-- 3. มาตรฐานที่เกี่ยวข้อง (เนื้อหาและรูปลักษณ์ตามรูปที่ 3) -->
          <li class="nav-item dropdown kumwell-dropdown">
            <a class="nav-link kumwell-nav-link dropdown-toggle text-white px-3 py-3" href="javascript:void(0)"
              role="button" data-bs-toggle="dropdown" aria-expanded="false">
              {{ __('มาตรฐานที่เกี่ยวข้อง') }}
            </a>
            <ul class="dropdown-menu kumwell-menu shadow-lg">
              <!-- มาตรฐานผลิตภัณฑ์ (เมื่อชี้เปิด Submenu ด้านขวา และแถบเป็นสีขาวตัวอักษรเข้ม) -->
              <li class="dropdown-submenu">
                <a class="dropdown-item d-flex justify-content-between align-items-center" href="javascript:void(0)">
                  <span>{{ __('มาตรฐานผลิตภัณฑ์') }}</span>
                  <span class="kumwell-chevron">&#8250;</span>
                </a>
                <ul class="dropdown-menu kumwell-submenu shadow-lg">
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?standard=iec') }}">{{ __('มาตรฐาน IEC') }}</a></li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?standard=tis') }}">{{ __('มาตรฐาน มอก.') }}</a></li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?standard=ul') }}">{{ __('มาตรฐาน UL') }}</a></li>
                </ul>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?standard=design') }}">
                  {{ __('มาตรฐานการออกแบบ') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?standard=installation') }}">
                  {{ __('มาตรฐานการติดตั้ง') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?standard=testing') }}">
                  {{ __('มาตรฐานการทดสอบ') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?standard=law') }}">
                  {{ __('ระเบียบข้อบังคับกฎหมาย') }}
                </a>
              </li>
            </ul>
          </li>

          <!-- 4. ข้อมูลองค์กร (เนื้อหาและรูปลักษณ์ตามรูปที่ 2) -->
          <li class="nav-item dropdown kumwell-dropdown">
            <a class="nav-link kumwell-nav-link dropdown-toggle text-white px-3 py-3" href="javascript:void(0)"
              role="button" data-bs-toggle="dropdown" aria-expanded="false">
              {{ __('ข้อมูลองค์กร') }}
            </a>
            <ul class="dropdown-menu kumwell-menu shadow-lg">
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?type=profile') }}">
                  {{ __('Company Profile') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?type=catalog') }}">
                  {{ __('Catalog') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/all?type=pricelist') }}">
                  {{ __('Price List') }}
                </a>
              </li>
              <!-- Information Tools (เปิด Submenu ด้านขวา) -->
              <li class="dropdown-submenu">
                <a class="dropdown-item d-flex justify-content-between align-items-center" href="javascript:void(0)">
                  <span>{{ __('Information Tools') }}</span>
                  <span class="kumwell-chevron">&#8250;</span>
                </a>
                <ul class="dropdown-menu kumwell-submenu shadow-lg">
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?tools=presentation') }}">{{ __('Presentation / VDO') }}</a>
                  </li>
                  <li><a class="dropdown-item"
                      href="{{ url('/document-center/all?tools=media') }}">{{ __('Media') }}</a></li>
                </ul>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/my-documents') }}">
                  {{ __('Internal Document') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/document-center/effective') }}">
                  {{ __('เอกสารสำคัญ') }}
                </a>
              </li>
            </ul>
          </li>

          <!-- 5. QMES (เนื้อหาและรูปลักษณ์ตามรูปที่ 1) -->
          <li class="nav-item dropdown kumwell-dropdown">
            <a class="nav-link kumwell-nav-link dropdown-toggle text-white px-3 py-3" href="javascript:void(0)"
              role="button" data-bs-toggle="dropdown" aria-expanded="false">
              {{ __('QMES') }}
            </a>
            <ul class="dropdown-menu kumwell-menu shadow-lg">
              <li>
                <a class="dropdown-item" href="{{ url('/reports/audit') }}">
                  {{ __('รายงานการตรวจสอบ') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/reports/audit?tab=plan') }}">
                  {{ __('Internal Audit Plan') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ url('/reports/audit?tab=complaint') }}">
                  {{ __('Customer Complaint') }}
                </a>
              </li>
              <li>
                <hr class="dropdown-divider my-1">
              </li>
              <li>
                <a class="dropdown-item fw-semibold text-warning" href="{{ route('front-kpi') }}">
                  <i class="ti tabler-chart-arrows me-1"></i>{{ __('ระบบติดตามตัวชี้วัดคุณภาพ (KPI Tracking)') }}
                </a>
              </li>
            </ul>
          </li>

          <!-- คลังเอกสาร (Direct Link) -->
          <li class="nav-item">
            <a class="nav-link kumwell-nav-link text-white px-3 py-3"
              href="{{ route('front-registered-documents') }}">
              {{ __('คลังเอกสาร') }}
            </a>
          </li>

          <!-- ผู้ทบทวนและอนุมัติ (Reviewer & Approver) -->
          <li class="nav-item">
            <a class="nav-link kumwell-nav-link text-white px-3 py-3 d-inline-flex align-items-center"
              href="{{ route('front-reviewer-approval') }}">
              <span>{{ __('ผู้ทบทวนและอนุมัติ') }}</span>
              <span
                class="badge rounded-circle bg-danger text-white ms-2 d-inline-flex align-items-center justify-content-center p-0"
                style="width: 22px; height: 22px; min-width: 22px; font-size: 0.68rem; font-weight: 700; line-height: 1;">{{ $countPending ?? ($navbarReviewerPendingCount ?? 11) }}</span>
            </a>
          </li>

        </ul>
      </div>

    </div>
  </nav>
</div>

<style>
  /* Global reset & layout safety */
  html,
  body {
    overflow-x: clip !important;
    max-width: 100vw !important;
  }

  .kmutt-portal-header {
    font-family: inherit;
    position: relative;
    z-index: 1055;
  }

  .kmutt-user-dropdown-menu {
    z-index: 1070 !important;
    border: 1px solid rgba(0, 0, 0, 0.12);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35) !important;
  }

  /* Responsive Container */
  .kmutt-header-container {
    width: 100% !important;
    max-width: 1680px;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 1rem !important;
    padding-right: 1rem !important;
  }

  @media (min-width: 768px) {
    .kmutt-header-container {
      padding-left: 1.25rem !important;
      padding-right: 1.25rem !important;
    }
  }

  @media (min-width: 992px) {
    .kmutt-header-container {
      flex-wrap: nowrap !important;
      padding-left: clamp(1rem, 1.8vw, 2.5rem) !important;
      padding-right: clamp(1rem, 1.8vw, 2.5rem) !important;
    }
  }

  /* 1. Topbar Styling */
  .kmutt-topbar {
    background-color: #17191d !important;
    font-size: 0.8125rem;
    min-height: auto;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  }

  @media (min-width: 768px) {
    .kmutt-topbar {
      min-height: 74px;
    }
  }

  .kmutt-brand-container {
    padding: 2px 0;
    margin-left: 0;
    margin-right: 0.5rem;
    transition: opacity 0.2s ease;
    flex-shrink: 0 !important;
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
  }

  .kmutt-logo-wrapper {
    flex-shrink: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
  }

  .kmutt-logo-wrapper::after,
  .kmutt-brand-container .logo-shimmer::after {
    display: none !important;
    content: none !important;
    opacity: 0 !important;
    animation: none !important;
  }

  @media (min-width: 992px) {
    .kmutt-brand-container {
      margin-right: clamp(0.75rem, 1.5vw, 1.75rem) !important;
      padding: 4px 0;
    }
  }

  .kmutt-logo-img {
    height: 38px;
    width: auto !important;
    max-width: none !important;
    object-fit: contain;
    display: block;
    flex-shrink: 0 !important;
  }

  @media (min-width: 768px) {
    .kmutt-logo-img {
      height: 48px;
    }
  }

  .kmutt-brand-title {
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: 0.4px;
    color: #ffffff;
    line-height: 1.15;
  }

  @media (min-width: 576px) {
    .kmutt-brand-title {
      font-size: 1.1rem;
    }
  }

  @media (min-width: 768px) {
    .kmutt-brand-title {
      font-size: 1.35rem;
    }
  }

  .kmutt-brand-subtitle {
    font-size: 0.65rem;
    color: rgba(255, 255, 255, 0.65);
    margin-top: 1px;
    letter-spacing: 0.1px;
    line-height: 1.15;
    white-space: nowrap;
  }

  @media (min-width: 768px) {
    .kmutt-brand-subtitle {
      font-size: clamp(0.68rem, 0.72vw, 0.78rem);
    }
  }

  /* Utility links on the right */
  .kmutt-utility-nav {
    display: flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    gap: 0.45rem;
    font-size: 0.78rem;
  }

  @media (min-width: 1200px) {
    .kmutt-utility-nav {
      gap: clamp(0.45rem, 0.65vw, 0.85rem) !important;
      font-size: clamp(0.78rem, 0.8vw, 0.82rem);
    }
  }

  @media (min-width: 1440px) {
    .kmutt-utility-nav {
      gap: 0.9rem !important;
      font-size: 0.8125rem;
    }
  }

  .kmutt-role-link {
    color: #ff9f43 !important;
    font-weight: 600;
    white-space: nowrap;
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .kmutt-role-link:hover {
    color: #ffffff !important;
  }

  .hover-white:hover {
    color: #ffffff !important;
  }

  .hover-border-warning:hover {
    border-color: #94a3b8 !important;
  }

  /* 2. Accent Line */
  .kmutt-accent-line {
    height: 3px;
    background: #ff9f43;
    width: 100%;
  }

  /* 3. Sticky Main Navigation Bar */
  .kmutt-navbar-wrapper {
    position: -webkit-sticky !important;
    position: sticky !important;
    top: 0 !important;
    z-index: 1040 !important;
    background-color: #272a30;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.4);
    width: 100%;
  }

  .kmutt-navbar {
    background-color: #272a30 !important;
  }

  .kumwell-nav-link {
    color: #ffffff !important;
    font-weight: 500;
    padding: 0.85rem 1rem !important;
    white-space: nowrap;
    transition: color 0.15s ease, background-color 0.15s ease;
    text-decoration: none;
  }

  /* เมื่อ Hover หรือคลิกเปิดเมนู */
  .kumwell-nav-link:hover,
  .kumwell-nav-link:focus,
  .kumwell-dropdown:hover>.kumwell-nav-link,
  .kumwell-dropdown.show>.kumwell-nav-link {
    color: #e50914 !important;
    font-weight: 700;
    background-color: #1c1e22 !important;
  }

  /* ========================================================
     รูปลักษณ์ Dropdown Menu & Submenu
     ======================================================== */
  .kumwell-menu {
    background-color: #001738 !important;
    border: none !important;
    border-radius: 0 !important;
    padding: 0 !important;
    margin-top: 0 !important;
    min-width: 250px;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.65) !important;
    z-index: 1050;
  }

  /* แต่ละรายการใน Dropdown มีเส้นประบางคั่น */
  .kumwell-menu .dropdown-item,
  .kumwell-submenu .dropdown-item {
    color: #ffffff !important;
    font-size: 0.92rem;
    font-weight: 600;
    padding: 11px 18px !important;
    border-bottom: 1px dotted rgba(255, 255, 255, 0.38);
    transition: all 0.12s ease-in-out;
    background-color: transparent;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    text-align: left;
    white-space: nowrap;
    text-decoration: none;
  }

  /* รายการที่มี Submenu ให้จัดวางข้อความกับลูกศรแยกหัว-ท้าย */
  .kumwell-menu .dropdown-submenu>.dropdown-item,
  .kumwell-submenu .dropdown-submenu>.dropdown-item {
    justify-content: space-between !important;
  }

  /* ลบเส้นประที่รายการสุดท้าย */
  .kumwell-menu>li:last-child>.dropdown-item,
  .kumwell-submenu>li:last-child>.dropdown-item {
    border-bottom: none !important;
  }

  /* รายการลิงก์พิเศษ/ผู้ดูแลระบบด้านล่าง (สีเทาอ่อน สบายตา ไม่แย่งสายตา) */
  .kumwell-menu .dropdown-item-muted,
  .kumwell-submenu .dropdown-item-muted {
    color: #94a3b8 !important;
    background-color: rgba(255, 255, 255, 0.04) !important;
    font-weight: 500 !important;
    font-size: 0.88rem !important;
  }

  .kumwell-menu .dropdown-item-muted:hover,
  .kumwell-menu .dropdown-item-muted:focus,
  .kumwell-submenu .dropdown-item-muted:hover,
  .kumwell-submenu .dropdown-item-muted:focus {
    background-color: #f1f5f9 !important;
    color: #334155 !important;
    font-weight: 600 !important;
  }

  /* เมื่อ Hover บนรายการ: พื้นหลังสีขาว ตัวอักษรสีกรมท่า */
  .kumwell-menu .dropdown-item:hover,
  .kumwell-menu .dropdown-item:focus,
  .kumwell-submenu .dropdown-item:hover,
  .kumwell-submenu .dropdown-item:focus,
  .dropdown-submenu:hover>.dropdown-item {
    background-color: #ffffff !important;
    color: #001738 !important;
    font-weight: 700 !important;
  }

  .kumwell-chevron {
    font-size: 1.15rem;
    line-height: 1;
    margin-left: 14px;
    font-weight: bold;
    color: inherit;
  }

  /* Submenu เปิดเยื้องไปทางขวา */
  .dropdown-submenu {
    position: relative;
  }

  .kumwell-submenu {
    display: none;
    position: absolute;
    top: 0;
    left: 100%;
    margin-top: 0;
    min-width: 260px;
    background-color: #001738 !important;
    border: none !important;
    border-radius: 0 !important;
    padding: 0 !important;
    box-shadow: 4px 12px 36px rgba(0, 0, 0, 0.7) !important;
    z-index: 1060;
  }

  /* Desktop Hover เปิดเมนูและ Submenu ทันที */
  @media (min-width: 992px) {
    .dropdown-submenu:hover>.kumwell-submenu {
      display: block !important;
      animation: kumwellFadeIn 0.12s ease forwards;
    }

    .kumwell-dropdown:hover>.kumwell-menu {
      display: block !important;
      animation: kumwellFadeIn 0.12s ease forwards;
    }
  }

  /* Notebook / Laptop Navigation Optimization (992px - 1399.98px) */
  @media (min-width: 992px) and (max-width: 1399.98px) {
    .kmutt-topbar {
      min-height: 60px !important;
    }
    .kmutt-brand-title {
      font-size: 1.05rem !important;
    }
    .kmutt-brand-subtitle {
      font-size: 0.65rem !important;
      max-width: 280px;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .kmutt-utility-nav {
      gap: 0.38rem !important;
      font-size: 0.74rem !important;
    }
    .kumwell-nav-link {
      padding: 0.65rem 0.62rem !important;
      font-size: 0.84rem !important;
    }
  }

  @media (min-width: 992px) and (max-width: 1199.98px) {
    .kmutt-brand-subtitle {
      display: none !important;
    }
    .kumwell-nav-link {
      padding: 0.65rem 0.42rem !important;
      font-size: 0.79rem !important;
    }
  }

  @keyframes kumwellFadeIn {
    from {
      opacity: 0;
      transform: translateY(-2px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Responsive Mobile (< 992px) */
  @media (max-width: 991.98px) {
    .kmutt-topbar .kmutt-header-container {
      flex-direction: column;
      align-items: flex-start !important;
      gap: 0.5rem;
    }

    .kmutt-utility-nav {
      width: 100%;
      overflow-x: auto;
      white-space: nowrap;
      padding-bottom: 0.25rem;
      margin-top: 0.25rem !important;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
    }

    .kmutt-utility-nav::-webkit-scrollbar {
      display: none;
    }

    #kumwellNavMenu {
      background-color: #191c21;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      padding: 0.75rem 0.5rem 1.25rem;
      max-height: 80vh;
      overflow-y: auto;
    }

    .kumwell-menu {
      position: static !important;
      box-shadow: none !important;
      background-color: #0d1b2a !important;
      margin-left: 0.75rem;
      border-left: 3px solid #ff9f43 !important;
    }

    .kumwell-submenu {
      position: static !important;
      box-shadow: none !important;
      background-color: #0a1128 !important;
      margin-left: 1rem;
      border-left: 3px solid #38bdf8 !important;
    }
  }

  @media (max-width: 575.98px) {
    .kmutt-brand-container {
      margin-left: 8px !important;
      max-width: 100% !important;
    }

    .kmutt-logo-wrapper {
      flex-shrink: 0 !important;
      overflow: visible !important;
    }

    .kmutt-logo-img {
      height: 32px !important;
      max-height: 32px !important;
      width: auto !important;
      max-width: none !important;
      flex-shrink: 0 !important;
    }

    .kmutt-brand-title {
      font-size: 0.95rem !important;
      letter-spacing: 0.3px;
      white-space: nowrap;
    }

    .kmutt-brand-subtitle {
      font-size: 0.65rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 220px;
    }
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Desktop hover handling
    const dropdowns = document.querySelectorAll('.kumwell-dropdown');

    dropdowns.forEach(function(dd) {
      const toggle = dd.querySelector('.dropdown-toggle');
      if (toggle) {
        toggle.addEventListener('click', function(e) {
          if (window.innerWidth >= 992) {
            e.preventDefault();
          }
        });
      }

      dd.addEventListener('mouseleave', function() {
        if (window.innerWidth >= 992) {
          dd.classList.remove('show');
          const menu = dd.querySelector('.kumwell-menu');
          if (menu) menu.classList.remove('show');
        }
      });
    });

    // Submenu mobile toggle
    const subToggles = document.querySelectorAll('.dropdown-submenu > a');
    subToggles.forEach(function(st) {
      st.addEventListener('click', function(e) {
        if (window.innerWidth < 992) {
          e.preventDefault();
          e.stopPropagation();
          const subMenu = this.nextElementSibling;
          if (subMenu) {
            subMenu.style.display = (subMenu.style.display === 'block') ? 'none' : 'block';
          }
        }
      });
    });
  });
</script>
