@php
  $customizerHidden = 'customizer-hide';
@endphp

@extends('layouts/layoutMaster')

@section('title', 'เข้าสู่ระบบ (Login) - Kumwell QMES')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection

@section('page-script')
  @vite(['resources/assets/js/pages-auth.js'])
@endsection

@section('content')
  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner py-6">
        <!-- Login -->
        <div class="card shadow-sm border-0">
          <div class="card-body p-4 p-sm-5">
            <!-- Logo -->
            <div class="app-brand justify-content-center mb-4">
              <a href="{{ url('/') }}" class="app-brand-link d-flex align-items-center justify-content-center">
                <img src="{{ asset('assets/img/top_logo_2x.webp') }}" alt="Kumwell Logo"
                  style="height: 52px; width: auto; object-fit: contain;">
              </a>
            </div>
            <!-- /Logo -->
            <h4 class="mb-1 text-center fw-bold text-heading">Welcome to Kumwell QMES! 👋</h4>
            <p class="mb-4 text-center text-muted small">Please sign-in to your account and start the adventure</p>

            @php
              $roleParam = request('role');
              $roleData = match ($roleParam) {
                  'staff' => [
                      'label' => 'พนักงานทั่วไป (General Staff)',
                      'badge' => 'primary',
                      'icon' => 'tabler-user',
                  ],
                  'originator' => [
                      'label' => 'ผู้จัดทำเอกสาร (Originator)',
                      'badge' => 'warning',
                      'icon' => 'tabler-file-plus',
                  ],
                  'approver' => [
                      'label' => 'ผู้ทบทวนและอนุมัติ (Reviewer & Approver)',
                      'badge' => 'info',
                      'icon' => 'tabler-checkup-list',
                  ],
                  'auditor' => [
                      'label' => 'ผู้ตรวจประเมิน (Quality Auditor)',
                      'badge' => 'success',
                      'icon' => 'tabler-clipboard-check',
                  ],
                  default => null,
              };
            @endphp

            @if ($roleData)
              <div
                class="alert alert-{{ $roleData['badge'] }} d-flex align-items-center gap-2 py-2 px-3 mb-4 rounded-3 border-0 shadow-xs">
                <i class="ti {{ $roleData['icon'] }} fs-5"></i>
                <div class="small">
                  เข้าสู่ระบบสำหรับ: <strong>{{ $roleData['label'] }}</strong>
                </div>
              </div>
            @endif

            @if (session('success'))
              <div
                class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 mb-4 rounded-3 border-0 shadow-xs">
                <i class="ti tabler-circle-check fs-5"></i>
                <div class="small">{{ session('success') }}</div>
              </div>
            @endif

            @if ($errors->any())
              <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mb-4 rounded-3 border-0 shadow-xs">
                <i class="ti tabler-alert-circle fs-5 flex-shrink-0"></i>
                <div class="small">
                  {{ $errors->first() }}
                </div>
              </div>
            @endif

            <form id="formAuthentication" class="mb-4" action="{{ route('auth-login-basic-post') }}" method="POST">
              @csrf
              @if ($roleParam)
                <input type="hidden" name="role" value="{{ $roleParam }}">
              @endif

              <div class="mb-6 form-control-validation">
                <label for="emp_code" class="form-label fw-semibold">รหัสพนักงาน (Employee Code)</label>
                <input type="text" class="form-control @error('emp_code') is-invalid @enderror" id="emp_code"
                  name="emp_code" value="{{ old('emp_code') }}" placeholder="กรอกรหัสพนักงาน เช่น 10004 หรือ SYS-001"
                  autofocus required />
                @error('emp_code')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-6 form-password-toggle form-control-validation">
                <label class="form-label fw-semibold" for="password">Password</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password" required />
                  <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                </div>
                @error('password')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="my-6">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="form-check mb-0 ms-1">
                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember-me" />
                    <label class="form-check-label small" for="remember-me"> Remember Me </label>
                  </div>
                  <a href="javascript:void(0);" class="text-decoration-none">
                    <span class="small text-warning">Forgot Password?</span>
                  </a>
                </div>
              </div>

              <div class="mb-3">
                <button class="btn btn-warning text-white fw-bold d-grid w-100 py-2"
                  style="background-color: #ff9f43; border-color: #ff9f43;" type="submit">Login</button>
              </div>

              <div class="divider my-4">
                <div class="divider-text text-muted small">หรือเข้าสู่ระบบด้วย</div>
              </div>

              <div class="d-grid mb-3">
                <a href="{{ route('auth-microsoft-redirect') }}"
                  class="btn btn-outline-dark d-flex align-items-center justify-content-center py-2">
                  <svg class="me-2" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                    viewBox="0 0 23 23">
                    <path fill="#f35325" d="M1 1h10v10H1z" />
                    <path fill="#81bc06" d="M12 1h10v10H12z" />
                    <path fill="#05a6f0" d="M1 12h10v10H1z" />
                    <path fill="#ffba08" d="M12 12h10v10H12z" />
                  </svg>
                  <span class="fw-semibold">Sign in with Microsoft 365</span>
                </a>
              </div>

              <div class="mb-0">
                <a href="{{ url('/') }}" class="btn btn-label-secondary d-grid w-100 py-2">
                  <span class="d-flex align-items-center justify-content-center">
                    <i class="ti tabler-arrow-left me-1"></i> ย้อนกลับ
                  </span>
                </a>
              </div>
            </form>

          </div>
        </div>
        <!-- /Login -->
      </div>
    </div>
  </div>
@endsection
