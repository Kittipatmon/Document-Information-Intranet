@php
  $configData = Helper::appClasses();
  $isFront = true;
  $customizerHidden = 'customizer-hide';
@endphp

@extends('layouts/commonMaster')

@section('layoutContent')
  <style>
    /* ซ่อนปุ่ม Theme / Template Customizer (ไอคอนฟันเฟืองสีม่วง) ในหน้าหลัก / หน้า Front */
    .template-customizer,
    .template-customizer-open-btn,
    .customizer-hide .template-customizer,
    .customizer-hide .template-customizer-open-btn {
      display: none !important;
      visibility: hidden !important;
      opacity: 0 !important;
      pointer-events: none !important;
    }
  </style>

  {{-- Header: Start --}}
  @include('layouts/sections/navbar/navbar-front')
  {{-- Header: End --}}

  {{-- Main Content: Start --}}
  <main class="front-main-content">
    @yield('content')
  </main>
  {{-- Main Content: End --}}

  {{-- Footer: Start --}}
  @include('layouts/sections/footer/footer-front')
  {{-- Footer: End --}}
@endsection
