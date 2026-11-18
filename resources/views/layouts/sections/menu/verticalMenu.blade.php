@php
use Illuminate\Support\Facades\Route;
$configData = Helper::appClasses();
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu" @foreach ($configData['menuAttributes'] as $attribute=>
  $value)
  {{ $attribute }}="{{ $value }}" @endforeach>

  <!-- ! Hide app brand if navbar-full -->
  @if (!isset($navbarFull))
  <div class="app-brand demo py-2">
    <a href="{{ url('/') }}" class="app-brand-link d-flex align-items-center">
      <img src="{{ asset('assets/img/top_logo_2x.webp') }}" alt="Kumwell Logo" style="height: 36px; width: auto; object-fit: contain;">
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto text-primary">
      <i class="icon-base ti menu-toggle-icon d-none d-xl-block" style="background-color: #ea580c !important;"></i>
      <i class="icon-base ti tabler-x d-block d-xl-none"></i>
    </a>
  </div>
  @endif

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner pt-1 pb-5" style="padding-bottom: 3.5rem !important;">
    @foreach ($menuData[0]->menu as $menu)
    {{-- adding active and open class if child is active --}}

    {{-- menu headers --}}
    @if (isset($menu->menuHeader))
    <li class="menu-header small">
      <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
    </li>
    @else
    {{-- active menu method --}}
    @php
    $activeClass = null;
    $currentRouteName = Route::currentRouteName() ?? '';

    if (gettype($menu->slug) === 'array') {
      foreach ($menu->slug as $slug) {
        if ($currentRouteName === $slug || (!empty($currentRouteName) && str_contains($currentRouteName, $slug) && strpos($currentRouteName, $slug) === 0)) {
          $activeClass = isset($menu->submenu) ? 'active open' : 'active';
        }
      }
    } elseif ($currentRouteName === $menu->slug) {
      $activeClass = 'active';
    } elseif (isset($menu->submenu) && !empty($currentRouteName) && is_string($menu->slug)) {
      if (
      str_contains($currentRouteName, $menu->slug) and
      strpos($currentRouteName, $menu->slug) === 0
      ) {
      $activeClass = 'active open';
      }
    }
    @endphp

    {{-- main menu --}}
    <li class="menu-item {{ $activeClass }}">
      <a href="{{ isset($menu->submenu) ? 'javascript:void(0);' : (isset($menu->url) ? url($menu->url) : 'javascript:void(0);') }}"
        class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($menu->target) and
        !empty($menu->target)) target="_blank" @endif>
        @isset($menu->icon)
        <i class="{{ $menu->icon }}"></i>
        @endisset
        <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>
        @isset($menu->badge)
        <div class="badge bg-{{ str_starts_with($menu->badge[0], 'label-') ? $menu->badge[0] : 'label-' . $menu->badge[0] }} rounded-pill ms-auto {{ isset($menu->submenu) ? 'menu-badge-toggle' : '' }}">{{ $menu->badge[1] }}</div>
        @endisset
      </a>

      {{-- submenu --}}
      @isset($menu->submenu)
      @include('layouts.sections.menu.submenu', ['menu' => $menu->submenu])
      @endisset
    </li>
    @endif
    @endforeach

    {{-- Bottom spacing to prevent last menu items from being flush against screen edge --}}
    <li class="menu-item" style="height: 3rem; pointer-events: none; list-style: none;" aria-hidden="true"></li>
  </ul>

</aside>
