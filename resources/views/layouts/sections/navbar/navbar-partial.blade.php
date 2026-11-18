@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
@endphp

<!-- Brand demo (display only for navbar-full and hide on below xl) -->
@if (isset($navbarFull))
<div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4 ms-0">
  <a href="{{ url('/') }}" class="app-brand-link">
    <span class="app-brand-logo demo">@include('_partials.macros')</span>
    <span class="app-brand-text demo menu-text fw-bold">{{ config('variables.templateName') }}</span>
  </a>

  <!-- Display menu close icon only for horizontal-menu with navbar-full -->
  @if (isset($menuHorizontal))
  <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
    <i class="icon-base ti tabler-x icon-sm d-flex align-items-center justify-content-center"></i>
  </a>
  @endif
</div>
@endif

<!-- Toggle menu button for responsive/mobile views -->
@if (!isset($navbarHideToggle))
<div
  class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0{{ isset($menuHorizontal) ? ' d-xl-none ' : '' }} {{ isset($contentNavbar) ? ' d-xl-none ' : '' }}">
  <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
    <i class="icon-base ti tabler-menu-2 icon-md"></i>
  </a>
</div>
@endif

<div class="navbar-nav-right d-flex align-items-center justify-content-between w-100" id="navbar-collapse">
  <!-- Left Side Shortcuts: Mail, Chat, Checkbox, Calendar, Star -->
  <ul class="navbar-nav flex-row align-items-center me-auto">
    <li class="nav-item me-1">
      <a class="nav-link px-2 d-flex align-items-center" href="javascript:void(0);" title="Mail">
        <i class="icon-base ti tabler-mail icon-md text-secondary"></i>
      </a>
    </li>
    <li class="nav-item me-1">
      <a class="nav-link px-2 d-flex align-items-center" href="javascript:void(0);" title="Chat">
        <i class="icon-base ti tabler-message-dots icon-md text-secondary"></i>
      </a>
    </li>
    <li class="nav-item me-1">
      <a class="nav-link px-2 d-flex align-items-center" href="javascript:void(0);" title="Tasks">
        <i class="icon-base ti tabler-checkbox icon-md text-secondary"></i>
      </a>
    </li>
    <li class="nav-item me-1">
      <a class="nav-link px-2 d-flex align-items-center" href="javascript:void(0);" title="Calendar">
        <i class="icon-base ti tabler-calendar icon-md text-secondary"></i>
      </a>
    </li>
    <li class="nav-item me-1">
      <a class="nav-link px-2 d-flex align-items-center" href="javascript:void(0);" title="Bookmarks">
        <i class="icon-base ti tabler-star icon-md text-warning"></i>
      </a>
    </li>
  </ul>
  <!-- / Left Side Shortcuts -->

  <!-- Right Side Actions -->
  <ul class="navbar-nav flex-row align-items-center ms-auto">
    <!-- Language Selector: Flag + English/Thai text -->
    @php
      $currentLoc = app()->getLocale();
    @endphp
    <li class="nav-item dropdown me-2 me-xl-1">
      <a class="nav-link dropdown-toggle hide-arrow d-flex align-items-center py-1 px-2" href="javascript:void(0);" data-bs-toggle="dropdown">
        @if ($currentLoc === 'th')
          <svg class="rounded-1 me-2 shadow-xs" width="22" height="16" viewBox="0 0 640 480" style="vertical-align: middle;">
            <g fill-rule="evenodd">
              <path fill="#f4f5f8" d="M0 0h640v480H0z"/>
              <path fill="#2d2a4a" d="M0 162.5h640v160H0z"/>
              <path fill="#a51931" d="M0 0h640v82.5H0zm0 400h640v80H0z"/>
            </g>
          </svg>
          <span class="align-middle fw-medium">ไทย</span>
        @else
          <svg class="rounded-1 me-2 shadow-xs" width="22" height="16" viewBox="0 0 640 480" style="vertical-align: middle;">
            <path fill="#bd3d44" d="M0 0h640v480H0"/>
            <path stroke="#fff" stroke-width="37" d="M0 55.3h640M0 129h640M0 203h640M0 277h640M0 351h640M0 425h640"/>
            <path fill="#192f5d" d="M0 0h364.8v258.5H0"/>
            <marker id="us-star" markerHeight="30" markerWidth="30">
              <path fill="#fff" d="m14 0 9 27L0 10h28L5 27z"/>
            </marker>
            <path fill="none" marker-mid="url(#us-star)" d="m0 0 16 11h61 61 61 61 60L47 37h61 61 60 61L16 63h61 61 61 61 60L47 89h61 61 60 61L16 115h61 61 61 61 60L47 141h61 61 60 61L16 166h61 61 61 61 60L47 192h61 61 60 61L16 218h61 61 61 61 60z"/>
          </svg>
          <span class="align-middle fw-medium">English</span>
        @endif
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li>
          <a class="dropdown-item {{ $currentLoc !== 'th' ? 'active' : '' }} d-flex align-items-center" href="{{ url('lang/en') }}">
            <svg class="rounded-1 me-2" width="20" height="15" viewBox="0 0 640 480">
              <path fill="#bd3d44" d="M0 0h640v480H0"/>
              <path stroke="#fff" stroke-width="37" d="M0 55.3h640M0 129h640M0 203h640M0 277h640M0 351h640M0 425h640"/>
              <path fill="#192f5d" d="M0 0h364.8v258.5H0"/>
            </svg>
            <span>English</span>
          </a>
        </li>
        <li>
          <a class="dropdown-item {{ $currentLoc === 'th' ? 'active' : '' }} d-flex align-items-center" href="{{ url('lang/th') }}">
            <svg class="rounded-1 me-2" width="20" height="15" viewBox="0 0 640 480">
              <g fill-rule="evenodd">
                <path fill="#f4f5f8" d="M0 0h640v480H0z"/>
                <path fill="#2d2a4a" d="M0 162.5h640v160H0z"/>
                <path fill="#a51931" d="M0 0h640v82.5H0zm0 400h640v80H0z"/>
              </g>
            </svg>
            <span>ภาษาไทย (Thai)</span>
          </a>
        </li>
      </ul>
    </li>

    <!-- Theme Switcher (Moon / Sun Icon) -->
    <li class="nav-item dropdown me-2 me-xl-1">
      <a class="nav-link dropdown-toggle hide-arrow px-2" id="nav-theme" href="javascript:void(0);" data-bs-toggle="dropdown" title="Toggle Theme">
        <i class="icon-base ti tabler-sun icon-md theme-icon-active text-secondary"></i>
        <span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">
        <li>
          <button type="button" class="dropdown-item align-items-center active" data-bs-theme-value="light" aria-pressed="true">
            <span><i class="icon-base ti tabler-sun icon-md me-2" data-icon="sun"></i>Light</span>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item align-items-center" data-bs-theme-value="dark" aria-pressed="false">
            <span><i class="icon-base ti tabler-moon icon-md me-2" data-icon="moon"></i>Dark</span>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item align-items-center" data-bs-theme-value="system" aria-pressed="false">
            <span><i class="icon-base ti tabler-device-desktop icon-md me-2" data-icon="device-desktop"></i>System</span>
          </button>
        </li>
      </ul>
    </li>

    <!-- Search Icon -->
    <li class="nav-item me-2 me-xl-1">
      <a class="nav-link px-2 d-flex align-items-center" href="javascript:void(0);" title="Search (Ctrl + /)">
        <i class="icon-base ti tabler-search icon-md text-secondary"></i>
      </a>
    </li>

    <!-- Cart Icon with Purple Badge (5) -->
    <li class="nav-item me-2 me-xl-1">
      <a class="nav-link px-2 position-relative d-flex align-items-center" href="javascript:void(0);" title="Cart">
        <i class="icon-base ti tabler-shopping-cart icon-md text-secondary"></i>
        <span class="badge rounded-pill text-white position-absolute translate-middle"
              style="top: 8px; right: -2px; font-size: 0.65rem; min-width: 17px; height: 17px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: #7367f0 !important;">
          5
        </span>
      </a>
    </li>

    <!-- Notifications Bell with Red Badge -->
    @php
      $darServiceHelper = app(\App\Modules\DAR\Services\DarService::class);
      $sysNotifications = $darServiceHelper->getNotifications();
      $unreadNotifCount = $darServiceHelper->getUnreadNotificationCount();
      if ($unreadNotifCount === 0 && count($sysNotifications) > 0) {
          $unreadNotifCount = count(array_filter($sysNotifications, fn($n) => empty($n['is_read']))) ?: count($sysNotifications);
      }
    @endphp
    <li class="nav-item dropdown me-3 me-xl-2">
      <a class="nav-link dropdown-toggle hide-arrow px-2 position-relative d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="dropdown" title="Notifications">
        <i class="icon-base ti tabler-bell icon-md text-secondary"></i>
        @if ($unreadNotifCount > 0)
          <span class="badge rounded-pill text-white position-absolute translate-middle"
                style="top: 8px; right: -2px; font-size: 0.65rem; min-width: 17px; height: 17px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: #ea5455 !important;">
            {{ $unreadNotifCount }}
          </span>
        @endif
      </a>
      <ul class="dropdown-menu dropdown-menu-end py-0 shadow-lg" style="min-width: 360px;">
        <li class="dropdown-menu-header border-bottom p-3 bg-light">
          <div class="d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold"><i class="ti tabler-bell me-1 text-primary"></i>การแจ้งเตือน (Notifications)</h6>
            @if ($unreadNotifCount > 0)
              <span class="badge bg-label-danger rounded-pill">{{ $unreadNotifCount }} ใหม่</span>
            @endif
          </div>
        </li>
        <li class="dropdown-notifications-list scrollable-container p-2" style="max-height: 380px; overflow-y: auto;">
          <div class="list-group list-group-flush">
            @forelse (array_slice($sysNotifications, 0, 8) as $notif)
              <a href="{{ $notif['link'] ?? route('dar-pending') }}" class="list-group-item list-group-item-action d-flex align-items-start p-2 rounded mb-1 {{ empty($notif['is_read']) ? 'bg-light' : '' }}">
                <div class="avatar avatar-sm me-2 bg-label-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-1">
                  <i class="ti tabler-file-plus fs-5 text-warning"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="small mb-0 fw-bold text-dark">{{ $notif['title'] }}</h6>
                    <small class="text-muted" style="font-size: 0.7rem;">{{ $notif['time_ago'] ?? $notif['timestamp'] }}</small>
                  </div>
                  <small class="text-secondary d-block line-clamp-2" style="font-size: 0.78rem;">{{ $notif['message'] }}</small>
                </div>
              </a>
            @empty
              <div class="text-center py-4 text-muted small">
                <i class="ti tabler-bell-off fs-3 mb-1 d-block opacity-50"></i>
                ไม่มีการแจ้งเตือนใหม่ในขณะนี้
              </div>
            @endforelse
          </div>
        </li>
        <li class="border-top p-2 text-center bg-light">
          <a href="{{ route('dar-pending') }}" class="small fw-semibold text-primary d-inline-flex align-items-center">
            <i class="ti tabler-table me-1"></i>ดูตารางเก็บข้อมูลการขึ้นทะเบียนทั้งหมด
          </a>
        </li>
      </ul>
    </li>

    <!-- User Profile: Name & Role on Left + Avatar on Right with Online Dot -->
    <li class="nav-item navbar-dropdown dropdown-user dropdown">
      <a class="nav-link dropdown-toggle hide-arrow p-0 d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="dropdown">
        <div class="text-end me-2 d-none d-sm-block" style="line-height: 1.15;">
          <span class="fw-bold d-block text-heading" style="font-size: 0.9375rem; letter-spacing: -0.2px;">
            @if (Auth::check())
              {{ Auth::user()->name }}
            @else
              John Doe
            @endif
          </span>
          <small class="text-muted" style="font-size: 0.75rem;">Admin</small>
        </div>
        <div class="avatar avatar-online">
          <img src="{{ (Auth::check() && Auth::user()->profile_photo_url) ? Auth::user()->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt="{{ Auth::user()->name ?? 'user avatar' }}" class="rounded-circle" onerror="this.onerror=null; this.src='{{ asset('assets/img/avatars/1.png') }}';" />
        </div>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li>
          <a class="dropdown-item mt-0" href="javascript:void(0);">
            <div class="d-flex align-items-center">
              <div class="flex-shrink-0 me-2">
                <div class="avatar avatar-online">
                  <img src="{{ (Auth::check() && Auth::user()->profile_photo_url) ? Auth::user()->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt="{{ Auth::user()->name ?? 'user avatar' }}" class="rounded-circle" onerror="this.onerror=null; this.src='{{ asset('assets/img/avatars/1.png') }}';" />
                </div>
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-0">
                  @if (Auth::check())
                    {{ Auth::user()->name }}
                  @else
                    John Doe
                  @endif
                </h6>
                <small class="text-body-secondary">Admin (DCC Manager)</small>
              </div>
            </div>
          </a>
        </li>
        <li><div class="dropdown-divider my-1 mx-n2"></div></li>
        <li>
          <a class="dropdown-item" href="{{ route('document-center-my') }}">
            <i class="icon-base ti tabler-files me-3 icon-md"></i><span class="align-middle">เอกสารของฉัน</span>
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="{{ route('dar-my') }}">
            <i class="icon-base ti tabler-file-pencil me-3 icon-md"></i><span class="align-middle">DAR ของฉัน</span>
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="{{ route('front-reviewer-approval') }}">
            <i class="icon-base ti tabler-checkup-list me-3 icon-md"></i><span class="align-middle">รายการรออนุมัติ</span>
            <span class="badge bg-danger rounded-pill ms-auto">35</span>
          </a>
        </li>
        <li><div class="dropdown-divider my-1 mx-n2"></div></li>
        <li>
          <a class="dropdown-item" href="{{ route('admin-users') }}">
            <i class="icon-base ti tabler-users me-3 icon-md"></i><span class="align-middle">จัดการผู้ใช้</span>
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="{{ route('admin-audit-log') }}">
            <i class="icon-base ti tabler-history me-3 icon-md"></i><span class="align-middle">Audit Log</span>
          </a>
        </li>
        <li><div class="dropdown-divider my-1 mx-n2"></div></li>
        @if (Auth::check())
        <li>
          <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="icon-base ti tabler-logout me-3 icon-md"></i><span class="align-middle">Logout</span>
          </a>
        </li>
        <form method="POST" id="logout-form" action="{{ route('logout') }}">
          @csrf
        </form>
        @else
        <li>
          <a class="dropdown-item text-danger" href="{{ url('auth/login-basic') }}">
            <i class="icon-base ti tabler-logout me-3 icon-md"></i><span class="align-middle">Logout</span>
          </a>
        </li>
        @endif
      </ul>
    </li>
    <!--/ User Profile -->
  </ul>
</div>
