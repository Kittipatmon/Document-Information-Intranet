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
  <style>
    html, body {
      height: 100vh;
      overflow: hidden !important;
    }
    .authentication-wrapper.authentication-basic {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding-top: 0 !important;
      padding-bottom: 0 !important;
    }
    .authentication-inner {
      max-width: 440px;
      width: 100%;
      padding-top: 0 !important;
      padding-bottom: 0 !important;
    }
    .card-body-compact {
      padding: 1.5rem 2rem !important;
    }
    @media (max-height: 800px) {
      .card-body-compact {
        padding: 1rem 1.5rem !important;
      }
      .card-body-compact .app-brand {
        margin-bottom: 0.5rem !important;
      }
      .card-body-compact .app-brand img {
        height: 42px !important;
      }
      .card-body-compact .divider {
        margin-top: 0.75rem !important;
        margin-bottom: 0.75rem !important;
      }
      .card-body-compact .form-control-validation,
      .card-body-compact .mb-6 {
        margin-bottom: 0.65rem !important;
      }
      .card-body-compact .my-6 {
        margin-top: 0.5rem !important;
        margin-bottom: 0.5rem !important;
      }
    }
  </style>
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection

@section('page-script')
  @vite(['resources/assets/js/pages-auth.js'])
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const toasts = document.querySelectorAll('.toast-container .toast');
      toasts.forEach(function (toastEl) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
          const bsToast = bootstrap.Toast.getOrCreateInstance(toastEl, {
            autohide: true,
            delay: 7000
          });
          bsToast.show();
        } else {
          // Fallback timer if bootstrap Toast js isn't triggered automatically
          setTimeout(function () {
            toastEl.classList.remove('show');
            setTimeout(() => toastEl.remove(), 500);
          }, 7000);
        }
      });
    });
  </script>
@endsection

@section('content')
  <div class="container-xxl p-0 h-100 d-flex align-items-center justify-content-center">
    <div class="authentication-wrapper authentication-basic w-100">
      <div class="authentication-inner py-2 mx-auto">
        <!-- Login -->
        <div class="card shadow-sm border-0 my-auto">
          <div class="card-body card-body-compact">
            <!-- Logo -->
            <div class="app-brand justify-content-center mb-3">
              <a href="{{ url('/') }}" class="app-brand-link d-flex align-items-center justify-content-center">
                <img src="{{ asset('assets/img/top_logo_2x.webp') }}" alt="Kumwell Logo"
                  style="height: 48px; width: auto; object-fit: contain;">
              </a>
            </div>
            <!-- /Logo -->
            <h5 class="mb-1 text-center fw-bold text-heading">Welcome to Kumwell QMES! 👋</h5>
            <p class="mb-3 text-center text-muted small">Please sign-in to your account and start the adventure</p>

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
                class="alert alert-{{ $roleData['badge'] }} d-flex align-items-center gap-2 py-1.5 px-3 mb-3 rounded-3 border-0 shadow-xs">
                <i class="ti {{ $roleData['icon'] }} fs-5"></i>
                <div class="small">
                  เข้าสู่ระบบสำหรับ: <strong>{{ $roleData['label'] }}</strong>
                </div>
              </div>
            @endif



            @if (session('success'))
              <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
                <div class="toast show align-items-center text-white bg-success border-0 shadow-lg" role="alert"
                  aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="7000">
                  <div class="d-flex">
                    <div class="toast-body d-flex align-items-center py-2.5 px-3">
                      <i class="ti tabler-circle-check fs-5 me-2"></i>
                      <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                      aria-label="Close"></button>
                  </div>
                </div>
              </div>
            @endif

            @if ($errors->any())
              <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
                <div class="toast show align-items-center text-white bg-danger border-0 shadow-lg" role="alert"
                  aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="7000">
                  <div class="d-flex">
                    <div class="toast-body d-flex align-items-center py-2.5 px-3">
                      <i class="ti tabler-alert-circle fs-5 me-2"></i>
                      <span>{{ $errors->first() }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                      aria-label="Close"></button>
                  </div>
                </div>
              </div>
            @endif

            <form id="formAuthentication" class="mb-2" action="{{ route('auth-login-basic-post') }}" method="POST">
              @csrf
              @if ($roleParam)
                <input type="hidden" name="role" value="{{ $roleParam }}">
              @endif

              <div class="mb-3 form-control-validation">
                <label for="emp_code" class="form-label fw-semibold">รหัสพนักงาน (Employee Code)</label>
                <input type="text" class="form-control @error('emp_code') is-invalid @enderror" id="emp_code"
                  name="emp_code" value="{{ old('emp_code') }}" placeholder="กรอกรหัสพนักงาน เช่น 10004 หรือ SYS-001"
                  autofocus required />
              </div>

              <div class="mb-3 form-password-toggle form-control-validation">
                <label class="form-label fw-semibold" for="password">Password</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password" required />
                  <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                </div>
              </div>

              <div class="my-3">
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
