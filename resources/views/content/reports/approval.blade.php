@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'รายงานการอนุมัติ')
@section('content')
<div class="mb-4">
  <h4 class="fw-bold mb-1"><i class="ti tabler-chart-bar me-2 text-warning"></i></h4>
  <nav aria-label="breadcrumb"><ol class="breadcrumb breadcrumb-style1 mb-0">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">หน้าหลัก</a></li>
    <li class="breadcrumb-item active"></li>
  </ol></nav>
</div>
<div class="card">
  <div class="card-body text-center py-5">
    <i class="ti tabler-chart-bar text-warning mb-3" style="font-size:4rem"></i>
    <h5 class="fw-semibold"></h5>
    <p class="text-muted">หน้านี้อยู่ระหว่างการพัฒนา (Mockup)</p>
    <a href="{{ url('/') }}" class="btn btn-warning">กลับหน้าหลัก</a>
  </div>
</div>
@endsection
