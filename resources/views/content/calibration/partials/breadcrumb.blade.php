{{-- Breadcrumb Navigation for Calibration System --}}
<nav aria-label="breadcrumb" class="mb-3 {{ $class ?? '' }}">
  <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent; font-size: 0.9rem;">
    <li class="breadcrumb-item">
      <a href="{{ url('/') }}" class="text-primary text-decoration-none d-inline-flex align-items-center fw-medium">
        <i class="ti tabler-home me-1"></i>{{ __('หน้าหลัก') }}
      </a>
    </li>
    @if(isset($parent) && $parent)
      <li class="breadcrumb-item">
        <a href="{{ $parentUrl ?? route('calibration-dashboard') }}" class="text-muted text-decoration-none">
          {{ $parent }}
        </a>
      </li>
    @elseif(!isset($hideParent) || !$hideParent)
      <li class="breadcrumb-item">
        <a href="{{ route('calibration-dashboard') }}" class="text-muted text-decoration-none">
          {{ __('ระบบเครื่องมือวัดและสอบเทียบ') }}
        </a>
      </li>
    @endif
    <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page" style="color: #f59e0b !important;">
      {{ $active ?? '' }}
    </li>
  </ol>
</nav>
