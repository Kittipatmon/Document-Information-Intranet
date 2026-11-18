@php
  $pageConfigs = ['myLayout' => 'front'];
  $currTab = $tab ?? 'all';
  $filterSearch = request('search', $filters['search'] ?? '');
  $filterType = request('type', $filters['type'] ?? '');
  $filterDept = request('department', $filters['department'] ?? '');
  $filterFac = request('factory', $filters['factory'] ?? '');
@endphp

@extends('layouts/layoutFront')

@section('title', 'ข้อมูลเอกสารขึ้นทะเบียนทั้งหมด (Document Center) - QMES')

@section('page-style')
  <style>
    body {
      background-color: #f4f5f7;
      color: #212529;
      font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    .doc-center-header {
      background-color: #0f172a;
      background-image:
        linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
        linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%);
      background-position: 40px 0, 40px 0, 0 0, 0 0;
      position: relative;
      padding: 2.5rem 0 2rem;
      color: #ffffff;
      border-bottom: 3px solid #ff9f43;
    }

    .doc-center-header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.15) 0%, transparent 60%);
      pointer-events: none;
    }

    /* Tabs Navigation Style */
    .doc-tabs-nav .nav-link {
      font-weight: 600;
      font-size: 0.95rem;
      color: #475569;
      padding: 0.85rem 1.25rem;
      border: none;
      border-bottom: 3px solid transparent;
      transition: all 0.2s ease;
    }

    .doc-tabs-nav .nav-link:hover {
      color: #ff9f43;
      background-color: transparent;
    }

    .doc-tabs-nav .nav-link.active {
      color: #ff9f43;
      border-bottom: 3px solid #ff9f43;
      background-color: transparent;
    }

    /* Table styling */
    .doc-master-table th {
      background-color: #1e293b;
      color: #f8fafc;
      font-size: 0.82rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      vertical-align: middle;
      padding: 1rem 0.85rem;
      border: none;
    }

    .doc-master-table td {
      vertical-align: middle;
      padding: 0.95rem 0.85rem;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.88rem;
    }

    .doc-master-table tbody tr:hover {
      background-color: #f8fafc;
    }
  </style>
@endsection

@section('content')

  <!-- Header Banner (Frontend Style) -->
  <header class="doc-center-header">
    <div class="container position-relative">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent;">
            <li class="breadcrumb-item">
              <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
                <i class="ti tabler-home me-1"></i>{{ __('หน้าหลัก') }}
              </a>
            </li>
            <li class="breadcrumb-item text-white-50">Document Center</li>
            <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
              {{ __('ข้อมูลเอกสารขึ้นทะเบียนทั้งหมด') }}
            </li>
          </ol>
        </nav>

        <div class="d-flex align-items-center gap-2">
          <a href="{{ url('/') }}" class="btn btn-sm btn-outline-light">
            <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
          </a>
        </div>
      </div>

      <div class="row align-items-center">
        <div class="col-lg-9">
          <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
            <span class="badge bg-warning text-dark px-2_5 py-1 fw-bold fs-7">
              <i class="ti tabler-certificate me-1"></i>{{ __('Document Center') }}
            </span>
            <span class="text-white-50">|</span>
            <span class="badge bg-dark border border-secondary text-light px-2 py-1">ISO 9001:2015 &amp; ISO 27001</span>
            <span class="badge bg-success bg-opacity-75 text-white px-2 py-1">
              <i class="ti tabler-circle-check me-1"></i>{{ __('คลังเอกสารควบคุมสารสนเทศ') }}
            </span>
          </div>
          <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.5px;">
            {{ __('ข้อมูลเอกสารขึ้นทะเบียนทั้งหมด') }}
            <span class="text-warning fw-normal fs-4"> (Document Master List)</span>
          </h2>
          <p class="text-white-50 mb-0 fs-6 lh-base" style="max-width: 820px;">
            {{ __('รวบรวมระเบียบปฏิบัติ (Procedure), วิธีการปฏิบัติงาน (Work Instruction), นโยบาย (Policy) และแบบฟอร์ม (Form) ที่ผ่านการอนุมัติและประกาศบังคับใช้ทั้งหมดในระบบ QMES') }}
          </p>
        </div>

        <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
          <div
            class="d-inline-flex flex-column align-items-lg-end bg-dark bg-opacity-50 p-3 rounded-3 border border-secondary border-opacity-50">
            <span class="text-white-50 small mb-1">{{ __('จำนวนเอกสารในระบบ') }}</span>
            <div class="display-6 fw-bold text-warning mb-0">{{ count($documents) }} <span
                class="fs-6 text-white-50 fw-normal">รายการ</span></div>
            <span class="text-success small fw-medium mt-1">
              <i class="ti tabler-shield-check me-1"></i>{{ __('สถานะ: ควบคุมและประกาศใช้') }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="container py-4">

    {{-- Tab Navigation --}}
    <div class="card mb-4 border shadow-sm rounded-3 overflow-hidden bg-white">
      <div class="card-body p-0">
        <ul class="nav doc-tabs-nav border-bottom px-3" role="tablist">
          <li class="nav-item">
            <a class="nav-link {{ $currTab === 'all' ? 'active' : '' }}" href="{{ url('/document-center/all') }}">
              <i class="ti tabler-files me-1"></i>{{ __('เอกสารทั้งหมด') }}
              <span class="badge bg-primary ms-1">12</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ $currTab === 'effective' ? 'active' : '' }}"
              href="{{ url('/document-center/effective') }}">
              <i class="ti tabler-check me-1"></i>{{ __('ที่ใช้งาน (Effective)') }}
              <span class="badge bg-success ms-1">11</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ $currTab === 'latest' ? 'active' : '' }}" href="{{ url('/document-center/latest') }}">
              <i class="ti tabler-clock me-1"></i>{{ __('ล่าสุด') }}
              <span class="badge bg-info ms-1">5</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ $currTab === 'cancelled' ? 'active' : '' }}"
              href="{{ url('/document-center/cancelled') }}">
              <i class="ti tabler-ban me-1"></i>{{ __('ที่ยกเลิก') }}
              <span class="badge bg-danger ms-1">1</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ $currTab === 'my-documents' ? 'active' : '' }}"
              href="{{ url('/document-center/my-documents') }}">
              <i class="ti tabler-user me-1"></i>{{ __('ของฉัน') }}
            </a>
          </li>
        </ul>
      </div>
    </div>

    {{-- Search & Filter --}}
    <div class="card mb-4 border shadow-sm rounded-3 bg-white">
      <div class="card-body p-4">
        <form method="GET" action="{{ url()->current() }}">
          <div class="row g-3 align-items-end">
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-muted">{{ __('ค้นหา') }}</label>
              <div class="input-group">
                <span class="input-group-text bg-light text-muted"><i class="ti tabler-search"></i></span>
                <input type="text" name="search" class="form-control"
                  placeholder="{{ __('QMS Code, ชื่อเอกสาร, คำสำคัญ...') }}" value="{{ $filterSearch }}">
              </div>
            </div>

            <div class="col-md-2">
              <label class="form-label small fw-semibold text-muted">{{ __('ประเภทเอกสาร') }}</label>
              <select name="type" class="form-select" onchange="this.form.submit()">
                <option value="">{{ __('ทั้งหมด') }}</option>
                <option value="Procedure" {{ $filterType === 'Procedure' ? 'selected' : '' }}>Procedure (PR)</option>
                <option value="Work Instruction" {{ $filterType === 'Work Instruction' ? 'selected' : '' }}>Work
                  Instruction (WI)</option>
                <option value="Form" {{ $filterType === 'Form' ? 'selected' : '' }}>Form (FM)</option>
                <option value="Policy" {{ $filterType === 'Policy' ? 'selected' : '' }}>Policy (PO)</option>
                <option value="Quality Manual" {{ $filterType === 'Quality Manual' ? 'selected' : '' }}>Quality Manual
                  (QM)</option>
              </select>
            </div>

            <div class="col-md-2">
              <label class="form-label small fw-semibold text-muted">{{ __('แผนก') }}</label>
              <select name="department" class="form-select" onchange="this.form.submit()">
                <option value="">{{ __('ทั้งหมด') }}</option>
                <option value="QA/QC" {{ $filterDept === 'QA/QC' ? 'selected' : '' }}>QA / QC</option>
                <option value="Production" {{ $filterDept === 'Production' ? 'selected' : '' }}>Production</option>
                <option value="Engineering" {{ $filterDept === 'Engineering' ? 'selected' : '' }}>Engineering</option>
                <option value="HR" {{ $filterDept === 'HR' ? 'selected' : '' }}>HR</option>
                <option value="Purchasing" {{ $filterDept === 'Purchasing' ? 'selected' : '' }}>Purchasing</option>
                <option value="IT" {{ $filterDept === 'IT' ? 'selected' : '' }}>IT</option>
                <option value="Safety" {{ $filterDept === 'Safety' ? 'selected' : '' }}>Safety & Environment</option>
                <option value="QMS" {{ $filterDept === 'QMS' ? 'selected' : '' }}>QMS / DCC</option>
              </select>
            </div>

            <div class="col-md-2">
              <label class="form-label small fw-semibold text-muted">{{ __('โรงงาน') }}</label>
              <select name="factory" class="form-select" onchange="this.form.submit()">
                <option value="">{{ __('ทั้งหมด') }}</option>
                <option value="Factory 1" {{ $filterFac === 'Factory 1' ? 'selected' : '' }}>Factory 1</option>
                <option value="Factory 2" {{ $filterFac === 'Factory 2' ? 'selected' : '' }}>Factory 2</option>
                <option value="สำนักงานใหญ่" {{ $filterFac === 'สำนักงานใหญ่' ? 'selected' : '' }}>สำนักงานใหญ่</option>
                <option value="All" {{ $filterFac === 'All' ? 'selected' : '' }}>ทุกโรงงาน (All)</option>
              </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
              <button type="submit" class="btn btn-primary flex-grow-1">
                <i class="ti tabler-search me-1"></i>{{ __('ค้นหา') }}
              </button>
              @if (!empty($filterSearch) || !empty($filterType) || !empty($filterDept) || !empty($filterFac))
                <a href="{{ url()->current() }}" class="btn btn-outline-secondary" title="{{ __('ล้างตัวกรอง') }}">
                  <i class="ti tabler-rotate-clockwise"></i>
                </a>
              @endif
            </div>
          </div>
        </form>
      </div>
    </div>

    {{-- Document Table Card --}}
    <div class="card border shadow-sm rounded-3 overflow-hidden bg-white mb-4">
      <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-dark">
          <i class="ti tabler-list-check me-2 text-primary"></i>{{ __('พบ') }} {{ count($documents) }}
          {{ __('รายการที่ขึ้นทะเบียน') }}
        </h6>
        <div class="d-flex gap-2">
          <button class="btn btn-sm btn-outline-secondary"
            onclick="alert('Export รายการเอกสาร Master List ออกเป็นไฟล์ Excel')">
            <i class="ti tabler-download me-1"></i>Export
          </button>
          <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
            <i class="ti tabler-printer me-1"></i>Print
          </button>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table doc-master-table mb-0 align-middle">
          <thead>
            <tr>
              <th style="width: 140px;">QMS Code</th>
              <th>{{ __('ชื่อเอกสาร') }}</th>
              <th style="width: 130px;">{{ __('ประเภท') }}</th>
              <th style="width: 90px;" class="text-center">Rev / Ver</th>
              <th style="width: 110px;">{{ __('สถานะ') }}</th>
              <th style="width: 150px;">Effective Date</th>
              <th style="width: 120px;">{{ __('แผนก') }}</th>
              <th style="width: 120px;">{{ __('โรงงาน') }}</th>
              <th style="width: 110px;" class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($documents as $doc)
              @php
                $code = $doc['document_code'] ?? ($doc['code'] ?? '-');
                $ver = $doc['current_version'] ?? ($doc['rev'] ?? '1.0');
                $status = $doc['status'] ?? 'Effective';
                $badge =
                    $doc['status_badge'] ??
                    ($status === 'Effective' ? 'success' : ($status === 'Pending' ? 'warning' : 'danger'));
              @endphp
              <tr>
                <td>
                  <a href="javascript:void(0)" class="fw-bold text-primary font-monospace"
                    onclick="showDocModal({{ json_encode($doc) }})">
                    {{ $code }}
                  </a>
                </td>
                <td>
                  <div class="fw-bold text-dark mb-1">
                    <a href="javascript:void(0)" class="text-dark text-decoration-none hover-primary"
                      onclick="showDocModal({{ json_encode($doc) }})">
                      {{ $doc['title'] ?? '-' }}
                    </a>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width: 380px;">
                    {{ $doc['description'] ?? '' }}
                  </div>
                  <div class="mt-1 d-flex align-items-center gap-2 small text-secondary">
                    <span><i
                        class="ti tabler-user me-1 opacity-75"></i>{{ $doc['owner'] ?? ($doc['author'] ?? '-') }}</span>
                    @if (!empty($doc['standard']))
                      <span>&bull;</span>
                      <span class="text-success"><i
                          class="ti tabler-shield-check me-1"></i>{{ $doc['standard'] }}</span>
                    @endif
                  </div>
                </td>
                <td>
                  <span class="badge bg-light text-dark border">{{ $doc['type'] ?? 'Procedure' }}</span>
                </td>
                <td class="text-center">
                  <span class="badge bg-label-dark font-monospace">v{{ $ver }}</span>
                </td>
                <td>
                  @if ($status === 'Effective')
                    <span class="badge bg-success"><i class="ti tabler-check me-1"></i>Effective</span>
                  @elseif($status === 'Cancelled')
                    <span class="badge bg-danger"><i class="ti tabler-ban me-1"></i>Cancelled</span>
                  @else
                    <span class="badge bg-warning"><i class="ti tabler-clock me-1"></i>Pending</span>
                  @endif
                </td>
                <td>
                  <div class="text-nowrap fw-semibold text-dark">{{ $doc['effective_date'] ?? '-' }}</div>
                  @if (!empty($doc['thai_date']))
                    <div class="text-muted small">({{ $doc['thai_date'] }})</div>
                  @endif
                </td>
                <td><span class="fw-medium text-dark">{{ $doc['department'] ?? ($doc['dept'] ?? '-') }}</span></td>
                <td><span class="text-secondary small">{{ $doc['factory'] ?? '-' }}</span></td>
                <td class="text-center">
                  <div class="d-flex gap-1 justify-content-center">
                    <button type="button" class="btn btn-sm btn-icon btn-outline-primary"
                      title="{{ __('ดูรายละเอียด') }}" onclick="showDocModal({{ json_encode($doc) }})">
                      <i class="ti tabler-eye"></i>
                    </button>
                    <a href="{{ url('/document-center/detail/' . ($doc['id'] ?? 1)) }}"
                      class="btn btn-sm btn-icon btn-outline-info" title="{{ __('หน้ารายละเอียดเต็ม') }}">
                      <i class="ti tabler-external-link"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-icon btn-outline-success"
                      title="{{ __('Download') }}"
                      onclick="alert('ดาวน์โหลดไฟล์ {{ $doc['file_name'] ?? $code . '.pdf' }}')">
                      <i class="ti tabler-download"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center py-5">
                  <div class="py-4 text-center">
                    <i class="ti tabler-file-search fs-1 text-muted opacity-50 mb-3 d-block"></i>
                    <h5 class="fw-bold text-secondary">{{ __('ไม่พบเอกสารที่ตรงกับเงื่อนไขการค้นหา') }}</h5>
                    <p class="text-muted small mb-3">
                      {{ __('โปรดลองเปลี่ยนคำค้นหา หรือล้างตัวกรองเพื่อดูเอกสารทั้งหมด') }}</p>
                    <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-primary">
                      <i class="ti tabler-rotate-clockwise me-1"></i>{{ __('ล้างค่าตัวกรองทั้งหมด') }}
                    </a>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="card-footer bg-white border-top p-3 d-flex justify-content-between align-items-center">
        <span class="text-muted small">{{ __('แสดงทั้งหมด') }} {{ count($documents) }} {{ __('รายการ') }}</span>
        <nav>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link" href="#">«</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item disabled"><a class="page-link" href="#">»</a></li>
          </ul>
        </nav>
      </div>
    </div>

  </div>

  <!-- Document Detail Modal -->
  <div class="modal fade" id="docDetailModal" tabindex="-1" aria-labelledby="docDetailModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

        <div class="modal-header text-white p-3" style="background-color: #1f2228; border-bottom: 3px solid #ff9f43;">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-file-certificate fs-4 text-warning"></i>
            <h5 class="modal-title fw-bold text-white mb-0" id="docDetailModalLabel">
              {{ __('รายละเอียดเอกสารขึ้นทะเบียน (Document Specifications)') }}
            </h5>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>

        <div class="modal-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="badge bg-primary fs-6 font-monospace" id="modalCode">DC-PR-001</span>
              <span class="badge bg-label-dark font-monospace" id="modalRev">v3.0</span>
              <span class="badge bg-label-info" id="modalType">Procedure</span>
            </div>
            <span class="badge bg-success bg-opacity-90 px-2_5 py-1_5" id="modalStatus">
              <i class="ti tabler-circle-check me-1"></i>{{ __('ขึ้นทะเบียนแล้ว') }}
            </span>
          </div>

          <h4 class="fw-bold text-dark mb-3 lh-base" id="modalTitle">
            Procedure การควบคุมเอกสารสารสนเทศและบันทึกคุณภาพ
          </h4>

          <div class="p-3 rounded-2 mb-3 border border-warning border-opacity-50" style="background-color: #fffbeb;">
            <div class="d-flex align-items-center">
              <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3"
                style="width: 44px; height: 44px; min-width: 44px;">
                <i class="ti tabler-calendar-event fs-4"></i>
              </div>
              <div>
                <div class="text-muted small fw-medium">{{ __('ลงวันที่ประกาศบังคับใช้ (Effective Date)') }}</div>
                <div class="fw-bold text-dark fs-5" id="modalDate">
                  01/10/2026
                </div>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="text-muted small fw-semibold text-uppercase d-block mb-1">
              <i class="ti tabler-align-left me-1"></i>{{ __('รายละเอียดและวัตถุประสงค์เบื้องต้น') }}
            </label>
            <div class="p-3 bg-light rounded-2 border text-secondary small lh-base" id="modalDesc">
              -
            </div>
          </div>

          <div class="row g-2 mb-3 small">
            <div class="col-sm-6">
              <div class="p-2 border rounded bg-light">
                <span class="text-muted d-block"
                  style="font-size: 0.75rem;">{{ __('แผนก / หน่วยงานรับผิดชอบ') }}</span>
                <strong class="text-dark" id="modalDept">QA/QC</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-2 border rounded bg-light">
                <span class="text-muted d-block" style="font-size: 0.75rem;">{{ __('โรงงาน / สถานที่') }}</span>
                <strong class="text-dark" id="modalFactory">Factory 1</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-2 border rounded bg-light">
                <span class="text-muted d-block"
                  style="font-size: 0.75rem;">{{ __('ผู้จัดทำ / เจ้าของเอกสาร') }}</span>
                <strong class="text-dark" id="modalOwner">-</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-2 border rounded bg-light">
                <span class="text-muted d-block" style="font-size: 0.75rem;">{{ __('มาตรฐานที่เกี่ยวข้อง') }}</span>
                <strong class="text-success" id="modalStandard">ISO 9001:2015</strong>
              </div>
            </div>
          </div>

          <div class="p-3 rounded-2 border bg-light d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
              <div class="bg-danger text-white rounded p-2 d-flex align-items-center justify-content-center"
                style="width: 40px; height: 40px;">
                <i class="ti tabler-file-type-pdf fs-4"></i>
              </div>
              <div>
                <div class="fw-bold text-dark small" id="modalFileName">document.pdf</div>
                <div class="text-muted" style="font-size: 0.75rem;" id="modalFileSize">3.8 MB</div>
              </div>
            </div>
            <a href="javascript:void(0)" class="btn btn-sm btn-outline-danger"
              onclick="alert('ดาวน์โหลดไฟล์เอกสารฉบับสมบูรณ์')">
              <i class="ti tabler-download me-1"></i>{{ __('ดาวน์โหลด PDF') }}
            </a>
          </div>
        </div>

        <div class="modal-footer bg-light p-3 d-flex justify-content-between">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            {{ __('ปิด') }}
          </button>
          <div class="d-flex gap-2">
            <a href="{{ url('/dar/create') }}" class="btn btn-outline-warning text-dark">
              <i class="ti tabler-edit me-1"></i>{{ __('ขอแก้ไข (DAR)') }}
            </a>
            <a href="#" id="modalDetailBtn" class="btn btn-primary">
              <i class="ti tabler-external-link me-1"></i>{{ __('ดูหน้ารายละเอียด') }}
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>

@endsection

@section('page-script')
  <script>
    function showDocModal(doc) {
      if (!doc) return;

      const code = doc.document_code || doc.code || '-';
      document.getElementById('modalCode').innerText = code;
      document.getElementById('modalRev').innerText = 'v' + (doc.current_version || doc.rev || '1.0');
      document.getElementById('modalType').innerText = doc.type || '-';
      document.getElementById('modalTitle').innerText = doc.title || '-';
      document.getElementById('modalDate').innerText = (doc.effective_date || '-') + (doc.thai_date ? ' (' + doc
        .thai_date + ')' : '');
      document.getElementById('modalDesc').innerText = doc.description || 'ไม่มีข้อมูลรายละเอียดเพิ่มเติม';
      document.getElementById('modalDept').innerText = doc.department || doc.dept || '-';
      document.getElementById('modalFactory').innerText = doc.factory || 'สำนักงานใหญ่';
      document.getElementById('modalOwner').innerText = doc.owner || doc.author || '-';
      document.getElementById('modalStandard').innerText = doc.standard || 'ISO 9001:2015';
      document.getElementById('modalFileName').innerText = doc.file_name || (code + '.pdf');
      document.getElementById('modalFileSize').innerText = doc.file_size || '2.5 MB';

      const detailBtn = document.getElementById('modalDetailBtn');
      if (detailBtn && doc.id) {
        detailBtn.href = "{{ url('/document-center/detail') }}/" + doc.id;
      }

      const modalEl = document.getElementById('docDetailModal');
      if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
      }
    }
  </script>
@endsection
