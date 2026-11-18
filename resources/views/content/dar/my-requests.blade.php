@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'DAR ของฉัน')

@section('content')
  <!-- Breadcrumb Navigation -->
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent; font-size: 0.9rem;">
      <li class="breadcrumb-item">
        <a href="{{ url('/') }}" class="text-primary text-decoration-none d-inline-flex align-items-center fw-medium">
          <i class="ti tabler-home me-1"></i>หน้าหลัก
        </a>
      </li>
      <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page" style="color: #f59e0b !important;">
        คำขอของฉัน
      </li>
    </ol>
  </nav>

  <!-- Header Card (ใส่กรอบหัวข้อ) -->
  <div class="card mb-4">
    <div class="card-body py-3 px-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <h4 class="fw-bold mb-0 d-flex align-items-center">
            <span
              class="avatar avatar-sm bg-label-primary rounded p-2 me-2 d-inline-flex align-items-center justify-content-center">
              <i class="ti tabler-file-description fs-4"></i>
            </span>
            DAR ของฉัน
          </h4>
        </div>
        <a href="{{ url('/dar/create') }}" class="btn btn-primary d-inline-flex align-items-center">
          <i class="ti tabler-plus me-1"></i>สร้าง DAR ใหม่
        </a>
      </div>
    </div>
  </div>

  {{-- Summary Badges --}}
  <div class="row g-4 mb-4">
    @php
      $summary = [
          ['Draft', 'secondary', 2],
          ['Submitted', 'primary', 1],
          ['HA Review', 'info', 1],
          ['QMR Review', 'warning', 1],
          ['CEO Review', 'warning', 1],
          ['Approved', 'success', 3],
          ['Rejected', 'danger', 0],
          ['Completed', 'success', 8],
      ];
    @endphp
    @foreach ($summary as $s)
      <div class="col-6 col-md-3 col-lg-auto">
        <div class="card text-center px-3 py-2">
          <p class="mb-0 small text-muted">{{ $s[0] }}</p>
          <h4 class="fw-bold text-{{ $s[1] }} mb-0">{{ $s[2] }}</h4>
        </div>
      </div>
    @endforeach
  </div>

  {{-- DAR List Table --}}
  <div class="card">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>DAR Number</th>
            <th>ชื่อเอกสาร</th>
            <th>ประเภท</th>
            <th class="text-center">Step ปัจจุบัน</th>
            <th>สถานะ</th>
            <th>วันที่สร้าง</th>
            <th>Aging</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          @php
            $dars = [
                [
                    'DAR-2026-00125',
                    'Procedure การควบคุมเอกสาร',
                    'New',
                    'QMR Approval',
                    'Pending QMR',
                    '01/10/2026',
                    '4 วัน',
                    'warning',
                ],
                [
                    'DAR-2026-00120',
                    'Work Instruction ตรวจวัตถุดิบ',
                    'Revise',
                    'Completed',
                    'Completed',
                    '20/09/2026',
                    '—',
                    'success',
                ],
                [
                    'DAR-2026-00118',
                    'Form รายงานการตรวจสอบ',
                    'New',
                    'HA Review',
                    'Returned',
                    '15/09/2026',
                    '18 วัน',
                    'danger',
                ],
                [
                    'DAR-2026-00115',
                    'Policy IT Security',
                    'New',
                    'CEO Approval',
                    'Pending CEO',
                    '10/09/2026',
                    '23 วัน',
                    'warning',
                ],
                [
                    'DAR-2026-00110',
                    'WI การบรรจุสินค้า',
                    'Revise',
                    'Completed',
                    'Completed',
                    '01/09/2026',
                    '—',
                    'success',
                ],
                [
                    'DAR-2026-00105',
                    'Procedure จัดการร้องเรียน',
                    'Cancel',
                    'Completed',
                    'Completed',
                    '15/08/2026',
                    '—',
                    'success',
                ],
            ];
          @endphp
          @foreach ($dars as $d)
            <tr>
              <td><a href="{{ url('/dar/detail/1') }}" class="fw-bold text-primary">{{ $d[0] }}</a></td>
              <td>{{ $d[1] }}</td>
              <td>
                @if ($d[2] == 'New')
                  <span class="badge bg-label-info">New</span>
                @elseif($d[2] == 'Revise')
                  <span class="badge bg-label-warning">Revise</span>
                @else
                  <span class="badge bg-label-danger">Cancel</span>
                @endif
              </td>
              <td class="text-center"><small class="text-muted">{{ $d[3] }}</small></td>
              <td>
                @if ($d[4] == 'Completed')
                  <span class="badge bg-success">Completed</span>
                @elseif(str_contains($d[4], 'Pending'))
                  <span class="badge bg-warning">{{ $d[4] }}</span>
                @elseif($d[4] == 'Returned')
                  <span class="badge bg-danger">Returned</span>
                @else
                  <span class="badge bg-secondary">{{ $d[4] }}</span>
                @endif
              </td>
              <td>{{ $d[5] }}</td>
              <td><span class="badge bg-label-{{ $d[7] }} small">{{ $d[6] }}</span></td>
              <td class="text-center">
                <a href="{{ url('/dar/detail/1') }}" class="btn btn-sm btn-icon btn-outline-primary"><i
                    class="ti tabler-eye"></i></a>
                @if ($d[4] == 'Returned')
                  <a href="{{ url('/dar/create') }}" class="btn btn-sm btn-icon btn-outline-warning ms-1"
                    title="แก้ไขและส่งใหม่"><i class="ti tabler-edit"></i></a>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
