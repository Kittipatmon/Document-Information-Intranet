@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')

@section('title', 'จัดการใบรับรองเครื่องมือวัด (Master Register & Calibration Certificates)')

@section('vendor-style')
  <style>
    .header-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 1.25rem 1.5rem;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
    }

    .page-main-title {
      font-size: 1.2rem;
      font-weight: 700;
      color: #2f2b3d;
      letter-spacing: -0.2px;
    }

    .page-sub-title {
      font-size: 0.82rem;
      color: #64748b;
      line-height: 1.45;
    }

    .stat-card-clean {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 0.9rem 1.1rem;
      transition: all 0.2s ease;
    }

    .stat-card-clean:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      transform: translateY(-1px);
    }

    .btn-add-cert {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      border: none;
      color: #ffffff;
      font-weight: 600;
      font-size: 0.85rem;
      padding: 0.55rem 1.2rem;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      box-shadow: 0 2px 6px rgba(16, 185, 129, 0.25);
      transition: all 0.2s ease;
    }

    .btn-add-cert:hover {
      background: linear-gradient(135deg, #059669 0%, #047857 100%);
      color: #ffffff;
      box-shadow: 0 4px 10px rgba(16, 185, 129, 0.35);
      transform: translateY(-1px);
    }

    .equipment-id-badge {
      font-family: 'Courier New', Courier, monospace;
      font-size: 0.92rem;
      font-weight: 700;
      letter-spacing: 0.3px;
      color: #0284c7;
      background: #f0f9ff;
      padding: 0.2rem 0.55rem;
      border-radius: 6px;
      border: 1px solid #bae6fd;
      display: inline-block;
    }

    .dept-badge {
      font-size: 0.78rem;
      font-weight: 600;
      padding: 0.25rem 0.6rem;
      border-radius: 6px;
      background: #f1f5f9;
      color: #475569;
      border: 1px solid #cbd5e1;
      display: inline-block;
    }

    .action-btn-group .btn {
      border-radius: 6px;
      padding: 0.35rem 0.5rem;
      transition: all 0.15s ease;
    }

    .action-btn-group .btn:hover {
      transform: translateY(-1px);
    }
  </style>
@endsection

@section('content')
  {{-- Breadcrumb Navigation --}}
  @include('content.calibration.partials.breadcrumb', [
      'active' => 'จัดการใบรับรองเครื่องมือวัด',
  ])

  {{-- Header & Purpose Card --}}
  <div class="header-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h4 class="mb-1 d-flex align-items-center gap-2 page-main-title">
          <span
            class="avatar avatar-sm bg-label-primary rounded p-1 text-primary d-inline-flex align-items-center justify-content-center">
            <i class="ti tabler-file-certificate fs-4"></i>
          </span>
          จัดการใบรับรองเครื่องมือวัด
        </h4>
        <div class="page-sub-title ps-1 mt-1">
          <strong>วัตถุประสงค์ของหน้านี้ :</strong> หน้านี้ทำหน้าที่เป็น <strong>"Master Register"</strong>
          (ศูนย์รวมทะเบียนเครื่องมือวัดหลัก) ที่มีสถานะใช้งานอยู่ (Active) หรืออยู่ระหว่างส่งซ่อม/สอบเทียบ
          เพื่อให้เจ้าหน้าที่ควบคุมเครื่องมือวัดสามารถติดตาม จัดการเอกสารใบรับรอง (Certificate)
          พิมพ์สติกเกอร์ติดเครื่องมือ และอัปเดตข้อมูลสอบเทียบรอบใหม่ได้อย่างเป็นระบบ
        </div>
      </div>
      <div>
        <button type="button" class="btn btn-add-cert" data-bs-toggle="modal" data-bs-target="#addCertificateModal">
          <i class="ti tabler-plus fs-5"></i>
          <span>+ เพิ่มข้อมูลใหม่</span>
        </button>
      </div>
    </div>

    {{-- Summary Counter Cards --}}
    <div class="row g-3 mt-2 pt-2 border-top">
      <div class="col-6 col-md-3">
        <div class="stat-card-clean d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small fw-medium">เครื่องมือทั้งหมด</div>
            <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($stats['total'] ?? 0) }}</div>
          </div>
          <div class="avatar bg-label-primary rounded p-2">
            <i class="ti tabler-tools fs-4"></i>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card-clean d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small fw-medium">พร้อมใช้งาน (ปกติ)</div>
            <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['active'] ?? 0) }}</div>
          </div>
          <div class="avatar bg-label-success rounded p-2">
            <i class="ti tabler-circle-check fs-4"></i>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card-clean d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small fw-medium">ใกล้ครบกำหนด (≤ 30 วัน)</div>
            <div class="fs-4 fw-bold text-warning mt-1">{{ number_format($stats['due_soon'] ?? 0) }}</div>
          </div>
          <div class="avatar bg-label-warning rounded p-2">
            <i class="ti tabler-clock fs-4"></i>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card-clean d-flex align-items-center justify-content-between">
          <div>
            <div class="text-muted small fw-medium">อยู่ระหว่างส่งซ่อม</div>
            <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($stats['repair'] ?? 0) }}</div>
          </div>
          <div class="avatar bg-label-danger rounded p-2">
            <i class="ti tabler-tool fs-4"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Notification Messages --}}
  @if (session('success'))
    <div class="alert alert-success alert-dismissible d-flex align-items-center mb-4" role="alert">
      <i class="ti tabler-check me-2 fs-4"></i>
      <div class="flex-grow-1">{{ session('success') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  {{-- ส่วนที่ 1: แถบค้นหาและการจัดการส่วนบน (Header & Search Bar) --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
      <form method="GET" action="{{ route('calibration-certificates') }}" id="searchFilterForm">
        <div class="row g-2 align-items-center">
          {{-- Search Box: พิมพ์ค้นหาได้ด้วย รหัสอุปกรณ์ (ID), แผนก, หรือ Serial Number (S/N) อัตโนมัติ --}}
          <div class="col-12 col-md-5">
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="ti tabler-search"></i>
              </span>
              <input type="text" name="search" id="liveSearchInput" class="form-control border-start-0 ps-0"
                placeholder="พิมพ์ค้นหา: รหัสอุปกรณ์ (ID), แผนก, Serial Number (S/N)..." value="{{ $search ?? '' }}">
            </div>
          </div>

          {{-- ตัวกรองแผนก --}}
          <div class="col-6 col-md-3">
            <select name="department" class="form-select" onchange="document.getElementById('searchFilterForm').submit()">
              <option value="">-- ทุกแผนก (All Dept) --</option>
              @if (isset($qmsDepartments) && count($qmsDepartments) > 0)
                @foreach ($qmsDepartments as $dept)
                  <option value="{{ $dept->code }}" {{ ($department ?? '') === $dept->code ? 'selected' : '' }}>
                    {{ $dept->code }} - {{ $dept->name }}
                  </option>
                @endforeach
              @else
                @foreach (['GR', 'LG', 'LPS', 'GM', 'MP', 'QA', 'QC', 'RD'] as $d)
                  <option value="{{ $d }}" {{ ($department ?? '') === $d ? 'selected' : '' }}>
                    {{ $d }}</option>
                @endforeach
              @endif
            </select>
          </div>

          {{-- ตัวกรองสถานะ --}}
          <div class="col-6 col-md-2">
            <select name="status" class="form-select" onchange="document.getElementById('searchFilterForm').submit()">
              <option value="">-- ทุกสถานะ --</option>
              <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>ปกติ [สีเขียว]</option>
              <option value="due_soon" {{ ($status ?? '') === 'due_soon' ? 'selected' : '' }}>ใกล้ครบกำหนด</option>
              <option value="repair" {{ ($status ?? '') === 'repair' ? 'selected' : '' }}>ส่งซ่อม</option>
              <option value="overdue" {{ ($status ?? '') === 'overdue' ? 'selected' : '' }}>เกินกำหนด</option>
            </select>
          </div>

          {{-- ปุ่มล้างตัวกรอง & รีเฟรช --}}
          <div class="col-12 col-md-2 text-md-end">
            <a href="{{ route('calibration-certificates') }}" class="btn btn-outline-secondary w-100"
              title="รีเซ็ตการค้นหา">
              <i class="ti tabler-rotate me-1"></i> ล้างตัวกรอง
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  {{-- ส่วนที่ 2: ตารางแสดงรายการอุปกรณ์ (Equipment Table) --}}
  <div class="card border-0 shadow-sm mb-5">
    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
      <h5 class="card-title mb-0 fs-6 fw-bold text-dark d-flex align-items-center gap-2">
        <i class="ti tabler-list-details text-primary"></i>
        ตารางแสดงรายการอุปกรณ์และใบรับรองการสอบเทียบ
      </h5>
      <span class="text-muted small">
        แสดงผล <span class="fw-bold text-dark" id="displayRowCount">{{ count($certificates) }}</span> รายการ
      </span>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" id="equipmentCertificateTable">
        <thead class="table-light text-nowrap">
          <tr>
            <th style="min-width: 200px;">1. อุปกรณ์ / ข้อมูล</th>
            <th style="min-width: 100px;">2. แผนก</th>
            <th style="min-width: 190px;">3. วันที่สอบเทียบ</th>
            <th style="min-width: 120px;" class="text-center">4. สถานะ</th>
            <th style="min-width: 140px;" class="text-center">5. สติกเกอร์ / QR Code</th>
            <th style="min-width: 130px;" class="text-center">6. จัดการ (Actions)</th>
          </tr>
        </thead>
        <tbody>
          @forelse($certificates as $cert)
            @php
              $certJson = json_encode(
                  [
                      'id' => $cert->id,
                      'equipment_id' => $cert->equipment_id,
                      'equipment_name' => $cert->equipment_name,
                      'department' => $cert->department,
                      'serial_number' => $cert->serial_number,
                      'certificate_no' => $cert->certificate_no,
                      'calibration_date' => $cert->calibration_date ? $cert->calibration_date->format('Y-m-d') : '',
                      'due_date' => $cert->due_date ? $cert->due_date->format('Y-m-d') : '',
                      'certificate_file' => $cert->certificate_file ? asset('storage/' . $cert->certificate_file) : '',
                      'attachment_path' => $cert->attachment_path ? asset($cert->attachment_path) : '',
                      'effective_file' => $cert->effective_file ? asset($cert->effective_file) : ($cert->attachment_path ? asset($cert->attachment_path) : ''),
                      'status' => $cert->status,
                      'recorded_by' => $cert->recorded_by ?? 'QA Lab',
                      'notes' => $cert->notes,
                  ],
                  JSON_HEX_APOS | JSON_HEX_QUOT,
              );

              $stickerData = json_encode(
                  [
                      'equipment_id' => $cert->equipment_id,
                      'equipment_name' => $cert->equipment_name ?: $cert->equipment_id,
                      'brand' => 'S/N: ' . $cert->serial_number,
                      'serial_number' => $cert->serial_number,
                      'department' => $cert->department,
                      'cal_date' => $cert->calibration_date ? $cert->calibration_date->format('d M Y') : '-',
                      'due_date' => $cert->due_date ? $cert->due_date->format('d M Y') : '-',
                      'approved_by' => $cert->recorded_by ?: 'QA Lab',
                  ],
                  JSON_HEX_APOS | JSON_HEX_QUOT,
              );
            @endphp
            <tr class="cert-table-row">
              {{-- 1. อุปกรณ์ / ข้อมูล: รหัสอุปกรณ์ (ID), Serial Number (S/N) และ เลขที่ใบรับรอง (Certificate No.) --}}
              <td>
                <div class="d-flex flex-column gap-1">
                  <div class="d-flex align-items-center gap-2">
                    <span class="equipment-id-badge">{{ $cert->equipment_id }}</span>
                    @if ($cert->equipment_name)
                      <span class="fw-semibold text-dark small text-truncate" style="max-width: 220px;"
                        title="{{ $cert->equipment_name }}">
                        {{ $cert->equipment_name }}
                      </span>
                    @endif
                  </div>
                  <div class="small text-muted d-flex align-items-center gap-3 mt-0.5">
                    <span><i class="ti tabler-barcode me-1"></i>S/N: <strong
                        class="text-dark">{{ $cert->serial_number }}</strong></span>
                  </div>
                  <div class="small text-muted">
                    <i class="ti tabler-certificate me-1 text-primary"></i>Cert No: <strong
                      class="text-primary">{{ $cert->certificate_no }}</strong>
                  </div>
                </div>
              </td>

              {{-- 2. แผนก: แสดงสังกัดแผนกที่ครอบครองอุปกรณ์ --}}
              <td>
                <span class="dept-badge">{{ $cert->department }}</span>
              </td>

              {{-- 3. วันที่สอบเทียบ: วันที่สอบเทียบล่าสุด, วันที่ครบกำหนด (Due Date) และชื่อผู้บันทึกข้อมูล --}}
              <td>
                <div class="d-flex flex-column gap-1 small">
                  <div>
                    <span class="text-muted">สอบเทียบล่าสุด:</span>
                    <span class="fw-medium text-dark ms-1">
                      {{ $cert->calibration_date ? $cert->calibration_date->format('d M Y') : '-' }}
                    </span>
                  </div>
                  <div>
                    <span class="text-muted">ครบกำหนดรอบถัดไป:</span>
                    <span
                      class="fw-bold ms-1 {{ $cert->due_date && $cert->due_date->isPast() ? 'text-danger' : 'text-success' }}">
                      {{ $cert->due_date ? $cert->due_date->format('d M Y') : '-' }}
                    </span>
                  </div>
                  <div class="text-muted">
                    <i class="ti tabler-user me-1 text-secondary"></i>ผู้บันทึก:
                    <span>{{ $cert->recorded_by ?: 'ผู้ดูแลระบบ' }}</span>
                  </div>
                </div>
              </td>

              {{-- 4. สถานะ: ปกติ [สีเขียว], ส่งซ่อม [สีส้ม], ใกล้ครบกำหนด --}}
              <td class="text-center">
                {!! $cert->status_badge !!}
              </td>

              {{-- 5. สติกเกอร์ / QR Code: รวมเป็นปุ่มเดียว (สติกเกอร์พร้อม QR Code ในตัว) --}}
              <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1.5 px-2.5 py-1.5 rounded-2 shadow-2xs"
                  onclick="openCalibrationStickerModal({{ $stickerData }})"
                  title="พิมพ์ / ดูสติกเกอร์สอบเทียบพร้อม QR Code ประจำเครื่องมือวัด">
                  <i class="ti tabler-qrcode fs-5"></i>
                  <span class="fw-medium">สติกเกอร์ / QR Code</span>
                </button>
              </td>

              {{-- 6. จัดการ (Actions): ปุ่มดูเอกสาร (PDF/รูปภาพแนบ), ปุ่มแก้ไข (ดินสอ), ปุ่มลบ (ถังขยะ) --}}
              <td class="text-center">
                <div class="d-inline-flex gap-1 action-btn-group">
                  {{-- ปุ่มดูเอกสาร / ใบรับรอง (Icon PDF / File Certificate) --}}
                  @php
                    $displayFileUrl = $cert->certificate_file ? asset('storage/' . $cert->certificate_file) : ($cert->attachment_path ? asset($cert->attachment_path) : null);
                  @endphp
                  @if ($displayFileUrl)
                    <button type="button" class="btn btn-sm btn-icon btn-label-danger"
                      onclick="viewMockCertificate({{ $certJson }})" title="เปิดดูใบรับรองและไฟล์แนบจากคำขอขึ้นทะเบียน (Attachment QF-QA-02)">
                      <i class="ti tabler-file-type-pdf fs-5"></i>
                    </button>
                    <a href="{{ $displayFileUrl }}" target="_blank"
                      class="btn btn-sm btn-icon btn-outline-primary" title="เปิดดูไฟล์ต้นฉบับในแท็บใหม่ (Full View)">
                      <i class="ti tabler-external-link fs-5"></i>
                    </a>
                  @else
                    <button type="button" class="btn btn-sm btn-icon btn-label-secondary"
                      onclick="viewMockCertificate({{ $certJson }})" title="ดูข้อมูลใบรับรองการสอบเทียบ">
                      <i class="ti tabler-file-certificate fs-5 text-primary"></i>
                    </button>
                  @endif

                  {{-- ปุ่มแก้ไข (Icon ดินสอ) --}}
                  <button type="button" class="btn btn-sm btn-icon btn-label-primary"
                    onclick="openEditCertificateModal({{ $certJson }})" title="แก้ไขรายละเอียดเครื่องมือและใบรับรอง">
                    <i class="ti tabler-edit fs-5"></i>
                  </button>

                  {{-- ปุ่มลบ (Icon ถังขยะ) --}}
                  <button type="button" class="btn btn-sm btn-icon btn-label-danger"
                    onclick="confirmDeleteCertificate({{ $cert->id }}, '{{ $cert->equipment_id }}')"
                    title="ลบรายการข้อมูล">
                    <i class="ti tabler-trash fs-5"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                <i class="ti tabler-file-search fs-1 mb-2 d-block text-secondary"></i>
                <div class="fw-semibold">ไม่พบรายการข้อมูลใบรับรองเครื่องมือวัด</div>
                <small class="text-muted">สามารถกดปุ่ม "+ เพิ่มข้อมูลใหม่" ด้านบนเพื่อลงทะเบียนเครื่องมือได้ทันที</small>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- =========================================================================
     ตารางฟอร์มปุ่มเพิ่มข้อมูลใหม่ (+ เพิ่มข้อมูลใหม่) POP-UP MODAL
     (ตามตารางฟอร์มที่ระบุในรูปภาพเป๊ะทุกฟิลด์ โดยไม่มีปุ่มกากบาท X ที่หัว Modal)
   ========================================================================= --}}
  <div class="modal fade" id="addCertificateModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22) !important;">
        {{-- Modal Header (No 'X' close button!) --}}
        <div class="modal-header px-4 py-3.5 d-flex justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #064e3b 0%, #065f46 60%, #047857 100%); border-bottom: 3px solid #34d399;">
          <div class="d-flex align-items-center gap-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm"
                 style="width: 44px; height: 44px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4); flex-shrink: 0;">
              <i class="ti tabler-plus fs-4"></i>
            </div>
            <div>
              <h5 class="modal-title mb-0 fw-bold text-white fs-5">ลงทะเบียนผลการสอบเทียบรอบใหม่ (+ เพิ่มข้อมูลใหม่)</h5>
              <small style="color: #d1fae5; font-size: 0.82rem;">กรอกข้อมูลและอัปโหลดไฟล์ใบรับรองตามตาราง Master Register</small>
            </div>
          </div>
          <div class="d-none d-sm-block">
            <span class="badge px-3 py-1.5 rounded-pill"
                  style="background: rgba(255, 255, 255, 0.15); color: #ecfdf5; border: 1px solid rgba(255, 255, 255, 0.25); font-size: 0.74rem; font-weight: 500;">
              <i class="ti tabler-sparkles me-1 text-warning"></i>NEW RECORD
            </span>
          </div>
        </div>

        {{-- Modal Form --}}
        <form action="{{ route('calibration-certificates-store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body p-4">
            <div class="row g-3">
              {{-- 1. equipment_id: รหัสอุปกรณ์ (ID) | ข้อความสั้น | จำเป็น | ช่องพิมพ์รหัสเครื่องมือ (เช่น ICM-29) --}}
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">
                  รหัสอุปกรณ์ (ID) <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="ti tabler-barcode"></i></span>
                  <input type="text" name="equipment_id" class="form-control" placeholder="เช่น ICM-29 หรือ ICG-68"
                    required>
                </div>
                <small class="text-muted">รหัสควบคุมเครื่องมือวัดตามทะเบียน</small>
              </div>

              {{-- 2. department: แผนก (Department) | ข้อความสั้น / รายการเลือก | จำเป็น | ช่องพิมพ์หรือเลือกแผนก (เช่น MP, QA) --}}
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">
                  แผนก (Department) <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="ti tabler-building"></i></span>
                  <input type="text" name="department" list="departmentList" class="form-control"
                    placeholder="เลือกหรือพิมพ์รหัส เช่น MP, QA, GR, LG" required>
                  <datalist id="departmentList">
                    @if (isset($qmsDepartments) && count($qmsDepartments) > 0)
                      @foreach ($qmsDepartments as $dept)
                        <option value="{{ $dept->code }}">{{ $dept->code }} - {{ $dept->name }}</option>
                      @endforeach
                    @else
                      <option value="GR">GR</option>
                      <option value="LG">LG</option>
                      <option value="LPS">LPS</option>
                      <option value="GM">GM</option>
                      <option value="MP">MP</option>
                      <option value="QA">QA</option>
                      <option value="QC">QC</option>
                      <option value="RD">RD</option>
                    @endif
                  </datalist>
                </div>
                <small class="text-muted">สังกัดแผนกที่ครอบครองอุปกรณ์</small>
              </div>

              {{-- equipment_name (Optional helper): ชื่อเครื่องมือวัด --}}
              <div class="col-12">
                <label class="form-label fw-semibold text-secondary">
                  ชื่อเครื่องมือ / ยี่ห้อ / รุ่น (Equipment Name)
                </label>
                <input type="text" name="equipment_name" class="form-control"
                  placeholder="เช่น Vernier Caliper 0-150mm (Mitutoyo 530-104)">
              </div>

              {{-- 3. serial_number: Serial Number (S/N) | ข้อความสั้น | จำเป็น | ช่องพิมพ์หมายเลขเครื่องจากผู้ผลิต (เช่น 10017812) --}}
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">
                  Serial Number (S/N) <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="ti tabler-hash"></i></span>
                  <input type="text" name="serial_number" class="form-control"
                    placeholder="เช่น 10017812 หรือ SN-2024-8891" required>
                </div>
                <small class="text-muted">หมายเลขเครื่องจากโรงงานผู้ผลิต</small>
              </div>

              {{-- 4. certificate_no: Certificate No. | ข้อความสั้น | จำเป็น | ช่องพิมพ์เลขที่ใบรับรองผลสอบเทียบ (เช่น SPR26090297-1) --}}
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">
                  Certificate No. <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="ti tabler-certificate"></i></span>
                  <input type="text" name="certificate_no" class="form-control"
                    placeholder="เช่น SPR26090297-1 หรือ CER-2026-0419" required>
                </div>
                <small class="text-muted">เลขที่รายงานผลการสอบเทียบจาก Lab</small>
              </div>

              {{-- 5. calibration_date: วันที่สอบเทียบ (Cer.Date) | วันที่ (Date Picker) | จำเป็น | เลือกวันที่นำเครื่องมือไปสอบเทียบ --}}
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">
                  วันที่สอบเทียบ (Cer.Date) <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="ti tabler-calendar"></i></span>
                  <input type="date" name="calibration_date" class="form-control" value="{{ date('Y-m-d') }}"
                    required>
                </div>
                <small class="text-muted">วันที่ส่งตรวจหรือลงวันที่ใน Certificate</small>
              </div>

              {{-- 6. due_date: วันครบกำหนด (Due.Date) | วันที่ (Date Picker) | จำเป็น | เลือกวันที่ครบกำหนดสอบเทียบรอบถัดไป --}}
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">
                  วันครบกำหนด (Due.Date) <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="ti tabler-calendar-due"></i></span>
                  <input type="date" name="due_date" class="form-control"
                    value="{{ date('Y-m-d', strtotime('+1 year')) }}" required>
                </div>
                <small class="text-muted">วันครบกำหนดการสอบเทียบรอบถัดไป</small>
              </div>

              {{-- สถานะเครื่องมือ --}}
              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold text-secondary">สถานะเริ่มต้น</label>
                <select name="status" class="form-select">
                  <option value="active" selected>ปกติ [สีเขียว] (พร้อมใช้งาน)</option>
                  <option value="repair">ส่งซ่อม [สีส้ม]</option>
                  <option value="due_soon">ใกล้ครบกำหนด</option>
                </select>
              </div>

              {{-- หมายเหตุ --}}
              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold text-secondary">หมายเหตุเพิ่มเติม</label>
                <input type="text" name="notes" class="form-control"
                  placeholder="เช่น สอบเทียบโดยสถาบันมาตรวิทยา (NIMT)">
              </div>

              {{-- 7. certificate_file: อัปโหลดไฟล์ใบรับรอง (PDF/Image) | ไฟล์แนบ (PDF/รูปภาพ) | จำเป็น | ปุ่มกดเลือกไฟล์ใบรับรองเข้ามาเก็บในระบบ --}}
              <div class="col-12">
                <label class="form-label fw-bold text-dark">
                  อัปโหลดไฟล์ใบรับรอง (PDF/Image) <span class="text-muted fw-normal">(รองรับ PDF, JPG, PNG ขนาดไม่เกิน
                    10MB)</span>
                </label>
                <div class="input-group">
                  <input type="file" name="certificate_file" class="form-control" accept=".pdf,image/*">
                  <span class="input-group-text bg-light"><i class="ti tabler-upload"></i></span>
                </div>
                <small class="text-muted">ปุ่มกดเลือกไฟล์ใบรับรองการสอบเทียบเข้ามาเก็บในระบบ</small>
              </div>
            </div>
          </div>

          {{-- Modal Footer --}}
          <div class="modal-footer border-top d-flex justify-content-end align-items-center"
               style="background: #f8fafc; padding: 1.25rem 2rem 1.5rem 2rem !important; gap: 12px !important; border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
            <button type="button" class="btn btn-outline-secondary px-3.5 py-2 fw-medium d-inline-flex align-items-center gap-1.5 shadow-2xs rounded-3" data-bs-dismiss="modal" style="font-size: 0.88rem; min-height: 42px; border-color: #cbd5e1; background: #ffffff; color: #475569;">
              <i class="ti tabler-x fs-5"></i>
              <span>ยกเลิก</span>
            </button>
            <button type="submit" class="btn btn-success px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm rounded-3" style="font-size: 0.88rem; min-height: 42px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35) !important;">
              <i class="ti tabler-device-floppy fs-5"></i>
              <span>บันทึกลงทะเบียน</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- =========================================================================
     MODAL แก้ไขข้อมูลเครื่องมือวัด (EDIT MODAL)
     (ไม่มีปุ่มกากบาท X ที่หัว Modal)
   ========================================================================= --}}
  <div class="modal fade" id="editCertificateModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22) !important;">
        <div class="modal-header px-4 py-3.5 d-flex justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%); border-bottom: 3px solid #818cf8;">
          <div class="d-flex align-items-center gap-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm"
                 style="width: 44px; height: 44px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4); flex-shrink: 0;">
              <i class="ti tabler-edit fs-4"></i>
            </div>
            <div>
              <h5 class="modal-title mb-0 fw-bold text-white fs-5">แก้ไขรายละเอียดเครื่องมือวัดและใบรับรอง</h5>
              <small style="color: #cbd5e1; font-size: 0.82rem;">ปรับปรุงข้อมูลผลสอบเทียบและไฟล์แนบ</small>
            </div>
          </div>
          <div class="d-none d-sm-block">
            <span class="badge px-3 py-1.5 rounded-pill"
                  style="background: rgba(255, 255, 255, 0.12); color: #e0e7ff; border: 1px solid rgba(255, 255, 255, 0.22); font-size: 0.74rem; font-weight: 500;">
              <i class="ti tabler-adjustments me-1 text-warning"></i>EDIT MODE
            </span>
          </div>
        </div>

        <form id="editCertificateForm" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body p-4">
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">รหัสอุปกรณ์ (ID) <span class="text-danger">*</span></label>
                <input type="text" name="equipment_id" id="edit_equipment_id" class="form-control" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">แผนก (Department) <span class="text-danger">*</span></label>
                <input type="text" name="department" id="edit_department" list="departmentList"
                  class="form-control" required>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold text-secondary">ชื่อเครื่องมือ / ยี่ห้อ / รุ่น</label>
                <input type="text" name="equipment_name" id="edit_equipment_name" class="form-control">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">Serial Number (S/N) <span
                    class="text-danger">*</span></label>
                <input type="text" name="serial_number" id="edit_serial_number" class="form-control" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">Certificate No. <span class="text-danger">*</span></label>
                <input type="text" name="certificate_no" id="edit_certificate_no" class="form-control" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">วันที่สอบเทียบ (Cer.Date) <span
                    class="text-danger">*</span></label>
                <input type="date" name="calibration_date" id="edit_calibration_date" class="form-control"
                  required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-bold text-dark">วันครบกำหนด (Due.Date) <span
                    class="text-danger">*</span></label>
                <input type="date" name="due_date" id="edit_due_date" class="form-control" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold text-secondary">สถานะ</label>
                <select name="status" id="edit_status" class="form-select">
                  <option value="active">ปกติ [สีเขียว]</option>
                  <option value="due_soon">ใกล้ครบกำหนด</option>
                  <option value="repair">ส่งซ่อม</option>
                  <option value="overdue">เกินกำหนด</option>
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold text-secondary">หมายเหตุเพิ่มเติม</label>
                <input type="text" name="notes" id="edit_notes" class="form-control">
              </div>
              <div class="col-12">
                <label class="form-label fw-bold text-dark">อัปโหลดไฟล์ใบรับรองใหม่ (แทนที่ไฟล์เดิม)</label>
                <input type="file" name="certificate_file" class="form-control" accept=".pdf,image/*">
                <div id="current_file_preview" class="mt-2"></div>
              </div>
            </div>
          </div>

          <div class="modal-footer border-top d-flex justify-content-end align-items-center"
               style="background: #f8fafc; padding: 1.25rem 2rem 1.5rem 2rem !important; gap: 12px !important; border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
            <button type="button" class="btn btn-outline-secondary px-3.5 py-2 fw-medium d-inline-flex align-items-center gap-1.5 shadow-2xs rounded-3" data-bs-dismiss="modal" style="font-size: 0.88rem; min-height: 42px; border-color: #cbd5e1; background: #ffffff; color: #475569;">
              <i class="ti tabler-x fs-5"></i>
              <span>ยกเลิก</span>
            </button>
            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm rounded-3" style="font-size: 0.88rem; min-height: 42px; background: linear-gradient(135deg, #7367f0 0%, #6366f1 100%); border: none; box-shadow: 0 4px 14px rgba(115, 103, 240, 0.4) !important;">
              <i class="ti tabler-device-floppy fs-5"></i>
              <span>บันทึกการแก้ไข</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- =========================================================================
     MODAL ดูรายละเอียดใบรับรอง (PREVIEW CERTIFICATE INFO & ATTACHMENT)
     (ไม่มีปุ่มกากบาท X ที่หัว Modal)
   ========================================================================= --}}
  <div class="modal fade" id="viewCertificateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
        <div class="modal-header text-white px-4 py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #052659 0%, #112A46 100%); border-bottom: 3px solid #f59e0b;">
          <div class="d-flex align-items-center gap-2">
            <span
              class="avatar avatar-sm bg-warning text-dark rounded p-1 d-inline-flex align-items-center justify-content-center">
              <i class="ti tabler-file-certificate fs-5"></i>
            </span>
            <h5 class="modal-title mb-0 fw-bold text-white">ข้อมูลใบรับรองการสอบเทียบและเอกสารแนบ</h5>
          </div>
          <div>
            <span class="badge bg-label-warning text-warning border border-warning" style="font-size: 0.75rem;">QF-QA-02 / ISO 9001:2026 ข้อ 7.1.5</span>
          </div>
        </div>
        <div class="modal-body p-4 bg-light" id="viewCertificateBody" style="max-height: calc(85vh - 120px); overflow-y: auto;">
          {{-- Populated by JavaScript --}}
        </div>
        <div class="modal-footer border-top d-flex justify-content-end"
             style="background: #f8fafc; padding: 1.25rem 2rem 1.5rem 2rem !important; border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
          <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-medium rounded-3" data-bs-dismiss="modal" style="min-height: 40px; border-color: #cbd5e1; background: #ffffff; color: #475569;">
            <i class="ti tabler-x me-1"></i> ปิดหน้าต่าง
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- Include Sticker & QR Code Modal --}}
  @include('content.calibration.partials.modal-calibration-sticker')

  {{-- Form ซ่อนสำหรับ Delete Action --}}
  <form id="deleteCertificateForm" method="POST" style="display: none;">
    @csrf
  </form>

@endsection

@section('page-script')
  <script>
    // Real-time Search Box filter in client-side table
    document.addEventListener('DOMContentLoaded', function() {
      const searchInput = document.getElementById('liveSearchInput');
      const table = document.getElementById('equipmentCertificateTable');
      if (!searchInput || !table) return;

      searchInput.addEventListener('input', function() {
        const keyword = this.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr.cert-table-row');
        let visibleCount = 0;

        rows.forEach(function(row) {
          const text = row.innerText.toLowerCase();
          if (text.includes(keyword)) {
            row.style.display = '';
            visibleCount++;
          } else {
            row.style.display = 'none';
          }
        });

        const displayCountEl = document.getElementById('displayRowCount');
        if (displayCountEl) {
          displayCountEl.textContent = visibleCount;
        }
      });
    });

    // Open Edit Modal
    function openEditCertificateModal(data) {
      const form = document.getElementById('editCertificateForm');
      form.action = '/calibration/certificates/' + data.id + '/update';

      document.getElementById('edit_equipment_id').value = data.equipment_id || '';
      document.getElementById('edit_equipment_name').value = data.equipment_name || '';
      document.getElementById('edit_department').value = data.department || '';
      document.getElementById('edit_serial_number').value = data.serial_number || '';
      document.getElementById('edit_certificate_no').value = data.certificate_no || '';
      document.getElementById('edit_calibration_date').value = data.calibration_date || '';
      document.getElementById('edit_due_date').value = data.due_date || '';
      document.getElementById('edit_status').value = data.status || 'active';
      document.getElementById('edit_notes').value = data.notes || '';

      const previewDiv = document.getElementById('current_file_preview');
      const activeFile = data.certificate_file || data.attachment_path || data.effective_file;
      
      if (activeFile) {
        const fileUrl = (activeFile.startsWith('http') || activeFile.startsWith('/')) ? activeFile : ('/' + activeFile);
        const fileName = fileUrl.split('/').pop();
        const isFromQF02 = !data.certificate_file && (!!data.attachment_path || !!data.effective_file);
        const sourceLabel = isFromQF02 ? 'ไฟล์แนบจากใบขอขึ้นทะเบียนใหม่ (QF-QA-02)' : 'ไฟล์ใบรับรองเดิมในระบบ';
        const badgeColor = isFromQF02 ? 'bg-label-info' : 'bg-label-success';
        
        previewDiv.innerHTML = `
          <div class="mt-2 p-3 border rounded-3 d-flex align-items-center justify-content-between" style="background: #f8fafc; border-color: #cbd5e1 !important; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <div class="d-flex align-items-center gap-3 text-truncate me-3">
              <div class="rounded-3 d-inline-flex align-items-center justify-content-center text-primary shadow-2xs" style="width: 38px; height: 38px; background: rgba(115, 103, 240, 0.12); flex-shrink: 0;">
                <i class="ti tabler-paperclip fs-4"></i>
              </div>
              <div class="text-truncate">
                <div class="mb-1"><span class="badge ${badgeColor}" style="font-size: 0.72rem; font-weight: 500;">${sourceLabel}</span></div>
                <a href="${fileUrl}" target="_blank" class="text-primary fw-medium small text-truncate d-block" title="${fileName}">
                  <i class="ti tabler-file-check me-1"></i>${fileName}
                </a>
              </div>
            </div>
            <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-primary px-3 py-1.5 flex-shrink-0 d-inline-flex align-items-center gap-1.5 shadow-2xs rounded-2">
              <i class="ti tabler-eye"></i><span>เปิดดูไฟล์แนบ</span>
            </a>
          </div>
        `;
      } else {
        previewDiv.innerHTML =
          '<div class="mt-2 p-2.5 border border-dashed rounded-3 text-muted text-center small" style="background: #f8fafc; border-color: #cbd5e1;"><i class="ti tabler-info-circle me-1"></i>ยังไม่มีไฟล์แนบในระบบ</div>';
      }

      const editModal = new bootstrap.Modal(document.getElementById('editCertificateModal'));
      editModal.show();
    }

    // View Mock Certificate details with Attachment Preview
    function viewMockCertificate(data) {
      const body = document.getElementById('viewCertificateBody');
      const activeFile = data.certificate_file || data.attachment_path || data.effective_file;
      let fileSectionHtml = '';

      if (activeFile) {
        const fileUrl = (activeFile.startsWith('http') || activeFile.startsWith('/')) ? activeFile : ('/' + activeFile);
        const fileName = fileUrl.split('/').pop();
        const isImage = fileUrl.match(/\.(jpeg|jpg|png|gif|svg|webp)($|\?)/i);
        const isFromQF02 = !data.certificate_file && (!!data.attachment_path || !!data.effective_file);
        const sourceLabel = isFromQF02 ? 'ไฟล์แนบ / รูปภาพจากใบขอขึ้นทะเบียนใหม่ (QF-QA-02)' : 'ไฟล์ใบรับรองการสอบเทียบ (Calibration Certificate)';
        const badgeColor = isFromQF02 ? 'bg-label-info' : 'bg-label-success';

        fileSectionHtml = `
          <div class="mt-3 p-3 rounded-3 border bg-white shadow-xs">
            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
              <div class="d-flex align-items-center gap-2">
                <i class="ti tabler-paperclip text-primary fs-4"></i>
                <div>
                  <span class="badge ${badgeColor}" style="font-size: 0.76rem;">${sourceLabel}</span>
                  <div class="small text-muted font-monospace mt-0.5 text-truncate" style="max-width: 320px;">${fileName}</div>
                </div>
              </div>
              <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 shadow-xs">
                <i class="ti tabler-external-link"></i> เปิดดูไฟล์ขนาดเต็ม
              </a>
            </div>
            ${isImage ? `
              <div class="text-center p-2 bg-light rounded-3 border mt-2">
                <a href="${fileUrl}" target="_blank" title="คลิกเพื่อขยายภาพขนาดเต็ม">
                  <img src="${fileUrl}" alt="Certificate Preview" class="img-fluid rounded shadow-xs" style="max-height: 420px; object-fit: contain; cursor: zoom-in;">
                </a>
              </div>
            ` : `
              <div class="p-3 bg-light rounded-3 border mt-2 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                  <i class="ti tabler-file-type-pdf text-danger fs-1"></i>
                  <div>
                    <div class="fw-bold text-dark">${fileName}</div>
                    <small class="text-muted">เอกสาร PDF แนบจากใบคำขอขึ้นทะเบียน</small>
                  </div>
                </div>
                <a href="${fileUrl}" target="_blank" class="btn btn-danger btn-sm">
                  <i class="ti tabler-file-search me-1"></i>เปิดดู PDF
                </a>
              </div>
            `}
          </div>
        `;
      } else {
        fileSectionHtml = `
          <div class="mt-3 p-3 rounded-3 border bg-white text-center text-muted small">
            <i class="ti tabler-info-circle me-1"></i>ไม่มีไฟล์แนบในคำขอขึ้นทะเบียน
          </div>
        `;
      }

      body.innerHTML = `
      <div class="card border-0 shadow-xs rounded-3 p-3 mb-3 bg-white text-center">
        <span class="equipment-id-badge fs-5 mb-1">${data.equipment_id}</span>
        <div class="fw-bold fs-6 text-dark">${data.equipment_name || '-'}</div>
      </div>
      <div class="card border-0 shadow-xs rounded-3 p-3 bg-white">
        <table class="table table-bordered table-sm mb-0">
          <tr>
            <th class="bg-light" style="width: 40%;">สังกัดแผนก</th>
            <td><strong>${data.department}</strong></td>
          </tr>
          <tr>
            <th class="bg-light">Serial Number (S/N)</th>
            <td><code>${data.serial_number}</code></td>
          </tr>
          <tr>
            <th class="bg-light">เลขที่ Certificate</th>
            <td><strong class="text-primary font-monospace">${data.certificate_no}</strong></td>
          </tr>
          <tr>
            <th class="bg-light">วันที่สอบเทียบ</th>
            <td>${data.calibration_date || '-'}</td>
          </tr>
          <tr>
            <th class="bg-light">วันครบกำหนด (Due Date)</th>
            <td><strong class="text-success">${data.due_date || '-'}</strong></td>
          </tr>
          <tr>
            <th class="bg-light">ผู้บันทึกข้อมูล</th>
            <td>${data.recorded_by || '-'}</td>
          </tr>
          <tr>
            <th class="bg-light">หมายเหตุ</th>
            <td>${data.notes || '-'}</td>
          </tr>
        </table>
      </div>
      ${fileSectionHtml}
    `;
      const viewModal = new bootstrap.Modal(document.getElementById('viewCertificateBody').closest('.modal'));
      viewModal.show();
    }

    // Confirm and Delete Certificate
    function confirmDeleteCertificate(id, equipmentId) {
      if (confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายการเครื่องมือวัด ' + equipmentId +
          ' ออกจากระบบ? การดำเนินการนี้ไม่สามารถย้อนกลับได้')) {
        const form = document.getElementById('deleteCertificateForm');
        form.action = '/calibration/certificates/' + id + '/delete';
        form.submit();
      }
    }
  </script>
@endsection
