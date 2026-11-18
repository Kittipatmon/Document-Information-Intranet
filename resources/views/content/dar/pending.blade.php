@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'ระบบอนุมัติเอกสาร Workflow (Approvals & DAR Review) - Document Information Intranet')

@section('page-style')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    /* SweetAlert2 Center Dialog Styling */
    .swal2-popup {
      font-family: inherit !important;
      border-radius: 16px !important;
      padding: 1.8rem 1.6rem !important;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.18) !important;
    }
    .swal2-title {
      font-size: 1.3rem !important;
      font-weight: 700 !important;
      color: #1e293b !important;
    }
    .swal2-html-container {
      font-size: 0.95rem !important;
      line-height: 1.6 !important;
      color: #475569 !important;
    }
    .swal2-actions {
      gap: 0.75rem !important;
      margin-top: 1.5rem !important;
    }

    /* Workflow Header Card (No border/frame) */
    .workflow-header-card {
      border-radius: 12px;
      border: none !important;
      background: #ffffff;
      box-shadow: 0 2px 12px rgba(15, 23, 42, 0.05);
    }

    [data-bs-theme="dark"] .workflow-header-card {
      background: #2b2c40 !important;
      border: none !important;
    }

    /* Workflow Filter Pills */
    .step-filter-btn {
      font-weight: 600;
      font-size: 0.82rem;
      padding: 0.4rem 0.95rem;
      border-radius: 8px;
      transition: all 0.2s ease;
    }
    .step-filter-btn.active {
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
    }

    /* Table Header - High Contrast Crisp Styling */
    .table-workflow thead th,
    .table-workflow th,
    table.table-workflow thead th,
    table.table-workflow th {
      background-color: #1e293b !important;
      color: #ffffff !important;
      font-size: 0.83rem !important;
      font-weight: 700 !important;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      vertical-align: middle;
      padding: 0.95rem 0.75rem !important;
      border-bottom: 2px solid #334155 !important;
    }

    .table-workflow thead th * {
      color: #ffffff !important;
    }

    .table-workflow td {
      vertical-align: middle;
      padding: 0.85rem 0.75rem;
      font-size: 0.88rem;
    }

    /* Distribute Button Custom Color (matches mockup in Image 1) */
    .btn-distribute {
      background-color: #5e50ee !important;
      border-color: #5e50ee !important;
      color: #ffffff !important;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(94, 80, 238, 0.25);
    }
    .btn-distribute:hover {
      background-color: #4b3dcf !important;
      border-color: #4b3dcf !important;
      color: #ffffff !important;
      transform: translateY(-1px);
    }

    /* Department Tile in Distribute Modal */
    .dept-checkbox-tile {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 0.55rem 0.75rem;
      transition: all 0.15s ease-in-out;
      background: #ffffff;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }
    .dept-checkbox-tile:hover {
      background-color: #f8fafc;
      border-color: #cbd5e1;
    }
    .dept-checkbox-tile input[type="checkbox"]:checked ~ .dept-label {
      font-weight: 700;
      color: #5e50ee;
    }
    .dept-checkbox-tile.is-checked {
      background-color: #f5f3ff;
      border-color: #c4b5fd;
    }
  </style>
@endsection

@section('content')

  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent; font-size: 0.9rem;">
      <li class="breadcrumb-item">
        <a href="{{ url('/') }}" class="text-primary text-decoration-none d-inline-flex align-items-center fw-medium">
          <i class="ti tabler-home me-1"></i>Home
        </a>
      </li>
      <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">
        ระบบอนุมัติ Workflow
      </li>
    </ol>
  </nav>

  <!-- Alert messages -->
  @if (session('success'))
    <div class="alert alert-success alert-dismissible d-flex align-items-center mb-4 shadow-sm" role="alert">
      <i class="ti tabler-circle-check me-2 fs-4"></i>
      <div>{{ session('success') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if (session('error'))
    <div class="alert alert-danger alert-dismissible d-flex align-items-center mb-4 shadow-sm" role="alert">
      <i class="ti tabler-alert-circle me-2 fs-4"></i>
      <div>{{ session('error') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Header Card (Matching User Mockup - No border frame) -->
  <div class="card workflow-header-card mb-4 border-0 shadow-sm">
    <div class="card-body py-3 px-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <span class="text-warning fw-bold small text-uppercase" style="letter-spacing: 0.8px; font-size: 0.76rem;">
            WORKFLOW APPROVAL CENTER
          </span>
          <h4 class="fw-bold mb-1 text-heading d-flex align-items-center mt-1">
            ระบบอนุมัติเอกสาร Workflow (Approvals &amp; DAR Review)
          </h4>
          <p class="text-muted small mb-0">
            พิจารณาและตรวจสอบคำขอตามขั้นตอน Step 1 ถึง Step 4 อย่างเป็นระบบ
          </p>
        </div>

        <!-- Filter Step Buttons (Matching User Mockup) -->
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <button type="button" class="btn btn-sm btn-outline-secondary step-filter-btn active" id="btnFilterAll" onclick="filterByStep('all')">
            ทั้งหมด
          </button>
          <button type="button" class="btn btn-sm btn-warning step-filter-btn text-dark fw-bold" id="btnFilterStep1" onclick="filterByStep('1')">
            Step 1 (DI)
          </button>
          <button type="button" class="btn btn-sm btn-outline-info step-filter-btn" id="btnFilterStep2" onclick="filterByStep('2')">
            Step 2 (QMR)
          </button>
          <button type="button" class="btn btn-sm btn-outline-primary step-filter-btn" id="btnFilterStep3" onclick="filterByStep('3')">
            Step 3 (CEO)
          </button>
          <button type="button" class="btn btn-sm btn-outline-success step-filter-btn" id="btnFilterFinish" onclick="filterByStep('4')">
            <i class="ti tabler-circle-check me-1"></i>เสร็จสิ้น (Finish)
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary step-filter-btn" data-bs-toggle="modal" data-bs-target="#emailLogsModal" title="ดูประวัติการส่งอีเมล">
            <i class="ti tabler-mail me-1"></i>ประวัติอีเมล
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Summary Stats Row -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border border-warning shadow-xs p-3 h-100 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="text-muted small fw-bold">DAR NEW (STEP 1: DI)</span>
          <span class="badge bg-label-warning">เจ้าหน้าที่ DI ตรวจสอบ</span>
        </div>
        <h3 class="fw-bold text-warning mb-0">{{ $stats['new'] ?? 0 }}</h3>
        <small class="text-muted">ตรวจสอบความถูกต้อง &amp; ระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล)</small>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border border-info shadow-xs p-3 h-100 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="text-muted small fw-bold">DAR PROCESS (STEP 2: QMR)</span>
          <span class="badge bg-label-info">QMR ตรวจสอบ</span>
        </div>
        <h3 class="fw-bold text-info mb-0">{{ $stats['process'] ?? 0 }}</h3>
        <small class="text-muted">ตรวจสอบก่อนส่ง STEP 3 (CEO) หรือสามารถกดยกเลิกได้</small>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border border-success shadow-xs p-3 h-100 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="text-muted small fw-bold">DAR COMPLETED (STEP 3: CEO)</span>
          <span class="badge bg-label-success">CEO อนุมัติ &amp; แจ้งเตือนเมล</span>
        </div>
        <h3 class="fw-bold text-success mb-0">{{ $stats['completed'] ?? 0 }}</h3>
        <small class="text-muted">CEO อนุมัติแล้ว ระบบจะส่งอีเมลแจ้งเตือนทุกหน่วยงานอัตโนมัติ</small>
      </div>
    </div>
  </div>

  <!-- Main Workflow Table Card -->
  <div class="card shadow-sm mb-4 border-0">
    <div class="table-responsive">
      <table class="table table-workflow table-hover align-middle mb-0" id="workflowTable">
        <thead>
          <tr>
            <th style="width: 140px;">DAR NO. / วันที่</th>
            <th style="min-width: 240px;">รหัส / ชื่อเอกสาร</th>
            <th style="width: 130px;">ประเภท / แผนก</th>
            <th style="width: 140px;">การขอดำเนินการ</th>
            <th style="width: 160px;">สถานะ / ขั้นตอน</th>
            <th style="width: 260px;" class="text-center">ดำเนินการ WORKFLOW</th>
          </tr>
        </thead>
        <tbody>
          @forelse($requests as $r)
            @php
              $stepNum = $r['step_number'] ?? (str_contains($r['current_step'] ?? '', 'Step 1') ? 1 : (str_contains($r['current_step'] ?? '', 'Step 2') ? 2 : (str_contains($r['current_step'] ?? '', 'Step 3') ? 3 : 4)));
              $isStep1 = ($stepNum == 1);
              $isStep2 = ($stepNum == 2);
              $isStep3 = ($stepNum == 3);
              $isFinish = ($stepNum >= 4 || ($r['status_type'] ?? '') === 'completed');
              $isCancelled = (($r['status_type'] ?? '') === 'cancelled');
              $targetDepts = $r['target_departments'] ?? [];
              $hasDistribution = !empty($r['distribution_checkpoint_passed']) && !empty($targetDepts);
            @endphp
            <tr class="workflow-row" data-step="{{ $stepNum }}" data-status="{{ $r['status_type'] ?? '' }}">
              <!-- 1. DAR NO. / วันที่ -->
              <td>
                <div class="fw-bold font-monospace fs-7">
                  <a href="{{ route('dar-detail', $r['id']) }}" class="text-primary text-decoration-none hover-underline" title="คลิกเพื่อดูหน้า Detail และเอกสาร">
                    {{ $r['dar_no'] }}
                  </a>
                </div>
                <small class="text-muted d-block" style="font-size: 0.74rem;">
                  <i class="ti tabler-calendar me-1"></i>{{ $r['created_at'] }}
                </small>
              </td>

              <!-- 2. รหัส / ชื่อเอกสาร -->
              <td>
                <div class="fw-bold font-monospace text-dark mb-0">
                  <a href="{{ route('dar-detail', $r['id']) }}" class="text-primary hover-underline text-decoration-none" title="คลิกเพื่อดูหน้า Detail และเอกสาร">
                    {{ $r['doc_code'] }}
                  </a>
                </div>
                <div class="text-secondary small line-clamp-1" title="{{ $r['doc_name'] }}">
                  {{ $r['doc_name'] }}
                </div>
              </td>

              <!-- 3. ประเภท / แผนก -->
              <td>
                <span class="fw-semibold text-dark">
                  {{ $r['doc_type'] ?? 'WI' }} ({{ $r['department'] }})
                </span>
              </td>

              <!-- 4. การขอดำเนินการ -->
              <td>
                @if(str_contains($r['action_type'] ?? '', 'ยกเลิก'))
                  <span class="badge bg-label-info">{{ $r['action_type'] }}</span>
                @elseif(str_contains($r['action_type'] ?? '', 'ปรับปรุง'))
                  <span class="badge bg-label-warning">{{ $r['action_type'] }}</span>
                @else
                  <span class="badge bg-label-primary">{{ $r['action_type'] ?? 'ขอขึ้นทะเบียนเอกสารใหม่' }}</span>
                @endif
              </td>

              <!-- 5. สถานะ / ขั้นตอน -->
              <td>
                <div class="d-flex align-items-center flex-wrap gap-1">
                  @if($isStep1)
                    <span class="badge bg-warning text-dark py-1 px-2 fw-bold">Step1</span>
                  @elseif($isStep2)
                    <span class="badge bg-info text-white py-1 px-2 fw-bold">Step2</span>
                  @elseif($isStep3)
                    <span class="badge bg-primary text-white py-1 px-2 fw-bold">Step3</span>
                  @elseif($isFinish)
                    <span class="badge bg-success text-white py-1 px-2 fw-bold">Finish</span>
                  @elseif($isCancelled)
                    <span class="badge bg-secondary text-white py-1 px-2 fw-bold">Cancelled</span>
                  @endif
                </div>

                <!-- การแสดงผล Checkpoint SS-MS-04 สำหรับเจ้าหน้าที่ DI -->
                @if($isStep1)
                  @if($hasDistribution)
                    <div class="mt-1">
                      <span class="badge bg-label-success small cursor-pointer" onclick="openDistributeModal({{ json_encode($r) }})" style="cursor: pointer; font-size: 0.71rem;" title="ผ่าน Checkpoint แล้ว - คลิกเพื่อดูหรือแก้ไขการระบุแจกจ่าย: {{ implode(', ', $targetDepts) }}">
                        <i class="ti tabler-shield-check me-1"></i>แชร์แล้ว: {{ implode(', ', array_slice($targetDepts, 0, 3)) }}{{ count($targetDepts) > 3 ? '...' : '' }}
                      </span>
                    </div>
                  @else
                    <div class="mt-1">
                      <span class="badge bg-label-warning text-dark small cursor-pointer border border-warning" onclick="openDistributeModal({{ json_encode($r) }})" style="cursor: pointer; font-size: 0.71rem;" title="เจ้าหน้าที่ DI ต้องตรวจสอบและระบุการแจกจ่ายเพื่อผ่าน Checkpoint ก่อนส่ง STEP 2">
                        <i class="ti tabler-shield-exclamation me-1"></i>รอ DI Checkpoint
                      </span>
                    </div>
                  @endif
                @elseif($hasDistribution)
                  <div class="mt-1">
                    <span class="badge bg-label-success small cursor-pointer" onclick="openDistributeModal({{ json_encode($r) }})" style="cursor: pointer; font-size: 0.71rem;" title="คลิกเพื่อดูรายละเอียดการระบุแจกจ่าย: {{ implode(', ', $targetDepts) }}">
                      <i class="ti tabler-mail-forward me-1"></i>แชร์แล้ว: {{ implode(', ', array_slice($targetDepts, 0, 3)) }}{{ count($targetDepts) > 3 ? '...' : '' }}
                    </span>
                  </div>
                @endif
              </td>

              <!-- 6. ดำเนินการ WORKFLOW -->
              <td class="text-center">
                <div class="d-inline-flex align-items-center gap-1 flex-wrap justify-content-center">

                  <!-- [ Eye ] View Details -->
                  <a href="{{ route('dar-detail', $r['id']) }}" class="btn btn-sm btn-icon btn-outline-info" title="ดูรายละเอียดคำขอและกดดูเอกสารตามฟอร์ม">
                    <i class="ti tabler-eye"></i>
                  </a>

                  @if(!$isFinish && !$isCancelled)
                    <!-- [ ยกเลิก ] Red Cancel Button -->
                    <button type="button" class="btn btn-sm btn-danger px-2 text-white"
                      onclick="openCancelModal({{ $r['id'] }}, '{{ $r['dar_no'] }}', '{{ $r['doc_code'] }}')"
                      title="ยกเลิกคำขอ">
                      <i class="ti tabler-x me-1"></i>ยกเลิก
                    </button>

                    <!-- STEP 1: เงื่อนไข Checkpoint เจ้าหน้าที่ DI ตรวจสอบและระบุการแจกจ่ายก่อนส่ง STEP 2 -->
                    @if($isStep1 && !$hasDistribution)
                      <!-- ยังไม่กดแจกจ่าย: ซ่อนปุ่มไปต่อ (อนุมัติ) ไว้ก่อน แสดงเฉพาะปุ่มระบุการแจกจ่าย Checkpoint -->
                      <button type="button" class="btn btn-sm btn-primary px-3 text-white shadow-xs fw-semibold"
                        onclick="openDistributeModal({{ json_encode($r) }})"
                        title="เจ้าหน้าที่ DI ต้องระบุการแจกจ่ายเป็น Checkpoint ก่อนเพื่อปลดล็อกปุ่มไปต่อ">
                        <i class="ti tabler-mail-forward me-1"></i>ระบุการแจกจ่าย (Checkpoint)
                      </button>
                    @else
                      <!-- เมื่อระบุแจกจ่ายผ่าน Checkpoint แล้ว (หรือ Step 2, Step 3): แสดงปุ่มไปต่อ (อนุมัติ) -->
                      <button type="button" class="btn btn-sm btn-success px-2.5 text-white shadow-xs fw-semibold"
                        onclick="triggerApprove({{ json_encode($r) }})"
                        title="{{ $isStep1 ? 'ผ่าน Checkpoint แล้ว - อนุมัติส่งต่อ STEP 2 (QMR)' : 'อนุมัติและส่งต่อไปยังขั้นตอนถัดไป' }}">
                        <i class="ti tabler-check me-1"></i>{{ $isStep1 ? 'อนุมัติส่ง Step 2' : 'อนุมัติ' }}
                      </button>

                      <!-- [ ระบุการแจกจ่าย ] Button สำหรับดู/แก้ไขการแจกจ่าย -->
                      <button type="button" class="btn btn-sm btn-icon {{ $hasDistribution ? 'btn-outline-success text-success' : 'btn-outline-secondary' }}"
                        onclick="openDistributeModal({{ json_encode($r) }})"
                        title="{{ $hasDistribution ? 'ดูหรือแก้ไขการระบุแจกจ่าย (แจ้งเตือนเมล)' : 'ระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล)' }}">
                        <i class="ti tabler-mail-forward"></i>
                      </button>
                    @endif
                  @else
                    @if($isFinish)
                      <span class="badge bg-label-success py-1 px-2"><i class="ti tabler-check me-1"></i>เสร็จสิ้นแล้ว</span>
                    @else
                      <span class="badge bg-label-secondary py-1 px-2">ยกเลิกแล้ว</span>
                    @endif
                  @endif

                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                <i class="ti tabler-database-off fs-1 opacity-50 mb-2 d-block"></i>
                <p class="mb-0">ไม่พบรายการคำขอขึ้นทะเบียนในระบบ</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- ========================================== -->
  <!-- MODAL: ระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) -->
  <!-- ========================================== -->
  <div class="modal fade" id="distributeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden" id="distributeModalContent">
        
        <form id="distributeForm" method="POST" action="" onsubmit="return validateDistributeForm()">
          @csrf
          
          <!-- Modal Header -->
          <div class="modal-header border-bottom py-3 px-4 bg-light d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
              <span id="distributeHeaderAvatar" class="avatar avatar-sm bg-label-warning rounded p-1 d-inline-flex align-items-center justify-content-center">
                <i id="distributeHeaderIcon" class="ti tabler-shield-check text-warning fs-4"></i>
              </span>
              <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <h5 class="modal-title fw-bold text-dark mb-0" id="distributeModalTitle">เจ้าหน้าที่ DI ตรวจสอบความถูกต้อง &amp; ระบุการแจกจ่าย (Checkpoint)</h5>
                  <span id="distributeStepBadge" class="badge bg-warning text-dark fw-bold">Step 1: DI</span>
                </div>
                <small class="text-muted" id="distributeModalSubtitle" style="font-size: 0.74rem;">ระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) ให้หน่วยงานรับทราบ เพื่อกำหนดเป็น Checkpoint ก่อนกดส่งข้อมูลใน STEP 2</small>
              </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body p-4">
            
            <!-- Checkpoint Rule Notice (DI Duty) -->
            <div id="distributeCheckpointNotice" class="alert alert-warning border border-warning bg-warning bg-opacity-10 p-3 rounded-2 mb-3">
              <div class="d-flex align-items-start gap-2">
                <i id="distributeNoticeIcon" class="ti tabler-shield-check text-warning fs-3 flex-shrink-0 mt-0.5"></i>
                <div>
                  <div class="fw-bold text-dark mb-0.5" id="distributeNoticeTitle">
                    Checkpoint ของเจ้าหน้าที่ DI ก่อนส่งข้อมูลใน STEP 2
                  </div>
                  <div class="text-secondary small" id="distributeNoticeText" style="line-height: 1.5;">
                    เจ้าหน้าที่ DI ทำการตรวจสอบความถูกต้องของเอกสาร และระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) ให้หน่วยงานนั้นๆ รับทราบ โดยระบบจะกำหนดเป็นรูปแบบ <strong>Checkpoint บังคับ</strong> ก่อนกดส่งข้อมูลใน <strong>STEP 2 (QMR ตรวจสอบ)</strong>
                  </div>
                  <div class="mt-2 pt-2 border-top border-warning border-opacity-25" id="distributeNoticeCheckWrap">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="chkDiVerifiedAccuracy" checked required>
                      <label class="form-check-label small fw-bold text-dark" id="distributeNoticeCheckLabel" for="chkDiVerifiedAccuracy">
                        <i class="ti tabler-check text-success me-1"></i>เจ้าหน้าที่ DI ได้ตรวจสอบความถูกต้องของรหัสเอกสาร, ฉบับแก้ไข และเอกสารแนบเรียบร้อยแล้ว
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Document Info Box -->
            <div class="bg-light p-3 rounded-2 border mb-3">
              <div class="text-muted small fw-bold">รหัส / ชื่อเอกสาร:</div>
              <div class="fw-bold fs-5 text-dark mt-1" id="distributeDocTitle">
                QF-LPS-99 : ใบตรวจสอบคุณภาพ จุดสุดท้าย
              </div>
              <div class="small text-muted mt-1">
                เลขที่คำขอ: <span class="font-monospace fw-semibold text-primary" id="distributeDarNo">26/0004</span> | 
                ประเภท: <span class="fw-semibold text-dark" id="distributeDocType">QF</span> | 
                แผนกเจ้าของเอกสาร: <span class="fw-semibold text-dark" id="distributeDept">LPST</span>
              </div>
            </div>

            <!-- Email Notification Banner & Switch -->
            <div id="distributeEmailBanner" class="alert d-flex align-items-center justify-content-between p-3 rounded-2 mb-3 border">
              <div class="d-flex align-items-center gap-2">
                <i id="distributeEmailIcon" class="ti tabler-mail-check fs-3 flex-shrink-0"></i>
                <div>
                  <div class="fw-bold" id="distributeEmailTitle">ระบบการแจ้งเตือนผ่านอีเมล (Email Notification)</div>
                  <small class="text-muted d-block">
                    ผู้ส่ง: <strong>{{ auth()->check() ? auth()->user()->name : 'ผู้ใช้งาน' }}</strong> ({{ auth()->check() ? (auth()->user()->email ?? 'บัญชีส่วนตัว') : '-' }}) — ส่งผ่านบัญชีส่วนบุคคลโดยตรง (ไม่มีบัญชีกลาง)
                  </small>
                </div>
              </div>
              <div class="form-check form-switch mb-0 flex-shrink-0 ms-2">
                <input class="form-check-input" type="checkbox" name="notify_email" value="1" id="notifyEmailSwitch" checked>
                <label class="form-check-label small fw-bold text-dark ms-1" for="notifyEmailSwitch">เปิดแจ้งเตือนเมล</label>
              </div>
            </div>

            <!-- Target Department Checkbox Section (SS-MS-04) -->
            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
              <label class="fw-bold text-dark mb-0 fs-6">
                เลือกแผนกเป้าหมายสำหรับรับทราบเอกสาร <span class="text-danger">*</span>
              </label>
              <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-outline-secondary btn-xs" id="btnSelectAllDepts" onclick="toggleSelectAllDepts(true)">
                  <i class="ti tabler-checks me-1"></i>เลือกทั้งหมด
                </button>
                <button type="button" class="btn btn-outline-secondary btn-xs" onclick="toggleSelectAllDepts(false)">
                  <i class="ti tabler-eraser me-1"></i>ล้างค่า
                </button>
              </div>
            </div>

            <!-- Department Grid (3 Columns) -->
            <div class="row g-2 mb-3" id="deptCheckboxGrid">
              @foreach($ssms04Depts as $dCode => $dLabel)
                <div class="col-md-4 col-sm-6">
                  <label class="dept-checkbox-tile w-100" id="tile_{{ $dCode }}">
                    <input type="checkbox" name="target_departments[]" value="{{ $dCode }}" class="form-check-input dept-chk mt-0" id="chk_{{ $dCode }}" onchange="updateTileStyle(this); updateEmailRecipientsPreview();">
                    <span class="dept-label small">{{ $dLabel }}</span>
                  </label>
                </div>
              @endforeach
            </div>

            <!-- Real-time Email Preview Box -->
            <div class="bg-light border rounded p-3 mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold text-dark d-flex align-items-center">
                  <i class="ti tabler-at me-1 theme-email-icon"></i>รายชื่ออีเมลผู้รับที่จะได้รับการแจ้งเตือนอัตโนมัติ:
                </span>
                <span class="badge rounded-pill fw-bold" id="emailRecipientCount">0 แผนก</span>
              </div>
              <div id="emailRecipientBadges" class="d-flex flex-wrap gap-1 mt-2">
                <em class="text-muted small">ยังไม่ได้เลือกแผนก</em>
              </div>
            </div>

            <!-- Additional Custom Emails -->
            <div class="mb-3">
              <label class="form-label small fw-bold text-dark">ระบุอีเมลผู้รับเพิ่มเติม (ถ้ามี คั่นด้วยจุลภาค , ):</label>
              <input type="text" name="additional_emails" id="distributeAddEmails" class="form-control form-control-sm"
                placeholder="เช่น manager@kumwell.com, supervisor@kumwell.com">
              <small class="text-muted" style="font-size: 0.72rem;">ระบุอีเมลส่วนบุคคลหรือภายนอกที่ต้องการให้ได้รับอีเมลแจ้งเตือนร่วมด้วย</small>
            </div>

            <!-- Additional Notes for Email Notification -->
            <div class="mb-2">
              <label class="form-label small fw-bold text-dark">บันทึกข้อความเพิ่มเติม (แนบส่งในเนื้อหาอีเมลแจ้งเตือน):</label>
              <input type="text" name="distribution_notes" id="distributeNotesInput" class="form-control form-control-sm"
                placeholder="เช่น ขอให้ทุกหน่วยงานที่เกี่ยวข้องศึกษาและปฏิบัติตามมาตรฐานใหม่">
            </div>

          </div>

          <!-- Modal Footer (Only ONE Button: บันทึกการแจกจ่าย) -->
          <div class="modal-footer border-top py-3 px-4 bg-light d-flex justify-content-between align-items-center">
            <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">
              ยกเลิก
            </button>
            <button type="submit" name="action_after" value="save_only" id="btnSaveOnly" class="btn btn-primary px-4 fw-bold shadow-xs">
              <i class="ti tabler-device-floppy me-1"></i><span id="btnSaveOnlyText">บันทึกการแจกจ่าย</span>
            </button>
          </div>

        </form>

      </div>
    </div>
  </div>

  <!-- ========================================== -->
  <!-- MODAL: View Admin Document Details -->
  <!-- ========================================== -->
  <div class="modal fade" id="adminDocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

        <div class="modal-header bg-dark text-white p-3 border-bottom border-primary border-3">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-file-check fs-4 text-warning"></i>
            <h5 class="modal-title text-white mb-0 fw-bold">
              รายละเอียดคำขอขึ้นทะเบียน : <span id="adminModalDarNo" class="text-warning font-monospace">26/0001</span>
            </h5>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3 mb-3">
            <div class="col-md-8">
              <label class="text-muted small fw-bold">ชื่อเอกสาร (Document Name)</label>
              <h5 class="fw-bold text-dark mb-0" id="adminModalDocName">-</h5>
            </div>
            <div class="col-md-4">
              <label class="text-muted small fw-bold">รหัสเอกสาร (Code &amp; Rev)</label>
              <div><span class="badge bg-primary font-monospace fs-6" id="adminModalDocCode">-</span></div>
            </div>
            <div class="col-md-4">
              <label class="text-muted small fw-bold">ประเภทเอกสาร (SS-MS-01)</label>
              <div class="fw-semibold text-dark" id="adminModalDocType">-</div>
            </div>
            <div class="col-md-4">
              <label class="text-muted small fw-bold">แผนก (SS-MS-04)</label>
              <div class="fw-semibold text-dark" id="adminModalDept">-</div>
            </div>
            <div class="col-md-4">
              <label class="text-muted small fw-bold">การขอดำเนินการ</label>
              <div class="fw-semibold text-dark" id="adminModalActionType">-</div>
            </div>
            <div class="col-md-6">
              <label class="text-muted small fw-bold">ผู้ยื่นคำขอ (Originator)</label>
              <div class="text-dark" id="adminModalRequester">-</div>
            </div>
            <div class="col-md-6">
              <label class="text-muted small fw-bold">วันที่ยื่นคำขอ</label>
              <div class="text-dark" id="adminModalCreatedAt">-</div>
            </div>
            <div class="col-12">
              <label class="text-muted small fw-bold">เหตุผลความจำเป็นในการขอดำเนินการ</label>
              <div class="p-2 bg-light rounded text-dark small" id="adminModalRemark">-</div>
            </div>
            <div class="col-12" id="adminModalDistributionBox" style="display: none;">
              <label class="text-muted small fw-bold">หน่วยงานที่ระบุแจกจ่าย (แจ้งเตือนผ่านเมล SS-MS-04)</label>
              <div class="p-2 bg-light rounded text-dark small" id="adminModalTargetDepts">-</div>
            </div>
          </div>
        </div>

        <div class="modal-footer bg-light p-3 d-flex justify-content-between">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
          <a href="#" id="adminModalDetailBtn" class="btn btn-primary d-inline-flex align-items-center">
            <i class="ti tabler-file-search me-1"></i>เปิดหน้า Detail &amp; กดดูเอกสาร
          </a>
        </div>

      </div>
    </div>
  </div>

  <!-- ========================================== -->
  <!-- MODAL: Cancel Confirmation -->
  <!-- ========================================== -->
  <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <form id="cancelForm" method="POST" action="">
          @csrf
          <input type="hidden" name="action" value="cancel">
          
          <div class="modal-header border-bottom py-3 bg-light">
            <h5 class="modal-title text-danger fw-bold mb-0 d-flex align-items-center">
              <i class="ti tabler-alert-triangle me-2"></i>ยืนยันการยกเลิกคำขอ
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          
          <div class="modal-body p-4">
            <p class="mb-3 text-dark">
              คุณต้องการยกเลิกคำขอ <strong id="cancelModalDarNo" class="text-primary font-monospace"></strong> (<span id="cancelModalDocCode"></span>) ใช่หรือไม่?
            </p>
            <div>
              <label class="form-label small fw-bold">ระบุเหตุผลในการยกเลิกคำขอ:</label>
              <textarea name="comment" class="form-control form-control-sm" rows="3" placeholder="ระบุเหตุผลในการยกเลิกคำขอขึ้นทะเบียน..." required></textarea>
            </div>
          </div>

          <div class="modal-footer border-top py-2 px-3 bg-light">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">ไม่ยกเลิก</button>
            <button type="submit" class="btn btn-danger btn-sm">ยืนยันยกเลิกคำขอ</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ========================================== -->
  <!-- MODAL: Email Notification Logs -->
  <!-- ========================================== -->
  <div class="modal fade" id="emailLogsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header bg-dark text-white p-3">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-mail-check fs-4 text-warning"></i>
            <h5 class="modal-title text-white mb-0 fw-bold">ประวัติการส่งอีเมลแจ้งเตือนการแจกจ่ายเอกสาร</h5>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-3">
          <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle">
              <thead class="table-light">
                <tr>
                  <th style="width: 140px;">วัน-เวลาที่ส่ง</th>
                  <th style="width: 110px;">DAR No.</th>
                  <th>รหัส / ชื่อเอกสาร</th>
                  <th>หน่วยงานเป้าหมาย</th>
                  <th style="width: 90px;" class="text-center">สถานะ</th>
                </tr>
              </thead>
              <tbody>
                @forelse(($emailLogs ?? []) as $log)
                  <tr>
                    <td class="small">{{ $log['sent_at'] ?? '-' }}</td>
                    <td class="font-monospace fw-bold text-primary small">{{ $log['dar_no'] ?? '-' }}</td>
                    <td class="small">
                      <div class="fw-bold">{{ $log['doc_code'] ?? '-' }}</div>
                      <div class="text-muted">{{ $log['doc_name'] ?? '-' }}</div>
                    </td>
                    <td class="small">
                      @foreach($log['target_departments'] ?? [] as $td)
                        <span class="badge bg-label-info font-monospace py-0 px-1">{{ $td }}</span>
                      @endforeach
                    </td>
                    <td class="text-center">
                      <span class="badge bg-success py-1">Sent (Mail)</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted small">
                      ยังไม่มีประวัติการส่งอีเมลแจ้งเตือน
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer bg-light p-2">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิด</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Hidden Form for Approve Action -->
  <form id="approveForm" method="POST" action="" style="display: none;">
    @csrf
    <input type="hidden" name="action" value="approve">
  </form>

@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // Filter table rows by workflow step
  function filterByStep(step) {
    const rows = document.querySelectorAll('.workflow-row');
    const buttons = document.querySelectorAll('.step-filter-btn');
    
    buttons.forEach(btn => btn.classList.remove('active'));

    if (step === 'all') {
      document.getElementById('btnFilterAll').classList.add('active');
      rows.forEach(r => r.style.display = '');
    } else {
      if (step === '1') document.getElementById('btnFilterStep1').classList.add('active');
      if (step === '2') document.getElementById('btnFilterStep2').classList.add('active');
      if (step === '3') document.getElementById('btnFilterStep3').classList.add('active');
      if (step === '4' && document.getElementById('btnFilterFinish')) document.getElementById('btnFilterFinish').classList.add('active');

      rows.forEach(r => {
        if (r.getAttribute('data-step') === String(step)) {
          r.style.display = '';
        } else {
          r.style.display = 'none';
        }
      });
    }
  }

  // Validate before submitting distribute form
  function validateDistributeForm() {
    const checked = document.querySelectorAll('.dept-chk:checked');
    if (checked.length === 0) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'ยังไม่ได้เลือกแผนกเป้าหมาย',
          text: 'กรุณาเลือกแผนกเป้าหมายสำหรับรับทราบเอกสารอย่างน้อย 1 แผนก ก่อนบันทึกการแจกจ่าย',
          confirmButtonText: 'ตกลง',
          customClass: {
            confirmButton: 'btn btn-primary px-4 fw-bold'
          },
          buttonsStyling: false
        });
      } else {
        alert('⚠️ กรุณาเลือกแผนกเป้าหมายสำหรับรับทราบเอกสารอย่างน้อย 1 แผนก');
      }
      return false;
    }
    return true;
  }

  // Helper alert for attachments
  function showAttachmentAlert(fileName, fileSize) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: 'info',
        title: 'ไฟล์เอกสารแนบ',
        html: `<div class="mb-2">เปิดดู/ดาวน์โหลดไฟล์เอกสารแนบ:</div><div class="font-monospace fw-bold text-primary p-2 bg-light rounded mb-2">${fileName}</div><small class="text-muted">ขนาดไฟล์: ${fileSize || 'PDF'}</small>`,
        confirmButtonText: 'ตกลง',
        customClass: {
          confirmButton: 'btn btn-primary px-4'
        },
        buttonsStyling: false
      });
    } else {
      alert('ดาวน์โหลดไฟล์เอกสารแนบ: ' + fileName + ' (' + (fileSize || 'PDF') + ')');
    }
  }

  // Open Distribute Modal
  function openDistributeModal(item) {
    const modalEl = document.getElementById('distributeModal');
    const form = document.getElementById('distributeForm');
    
    // Set form action
    form.action = "{{ url('/dar') }}/" + item.id + "/distribute";

    // Set doc header info
    document.getElementById('distributeDocTitle').textContent = item.doc_code + " : " + item.doc_name;
    document.getElementById('distributeDarNo').textContent = item.dar_no || '-';
    document.getElementById('distributeDocType').textContent = item.doc_type || '-';
    document.getElementById('distributeDept').textContent = item.department || '-';
    document.getElementById('distributeNotesInput').value = item.distribution_notes || '';
    document.getElementById('distributeAddEmails').value = item.additional_emails || '';

    // Determine item step & status
    let currentStepKey = 'step1';
    let stepNum = 1;
    const isFinish = (item.status === 'Completed' || (item.current_step && item.current_step.includes('Finish')));

    if (isFinish) {
      currentStepKey = 'finish';
      stepNum = 4;
    } else if (item.step_number) {
      stepNum = parseInt(item.step_number);
      currentStepKey = 'step' + stepNum;
    } else if (item.current_step) {
      if (item.current_step.includes('Step 1')) { stepNum = 1; currentStepKey = 'step1'; }
      else if (item.current_step.includes('Step 2')) { stepNum = 2; currentStepKey = 'step2'; }
      else if (item.current_step.includes('Step 3')) { stepNum = 3; currentStepKey = 'step3'; }
      else if (item.current_step.includes('Finish')) { stepNum = 4; currentStepKey = 'finish'; }
    }

    // Store active step theme on modal element
    modalEl.dataset.activeTheme = currentStepKey;

    // Reset modal classes and apply active step theme
    modalEl.classList.remove('modal-theme-step1', 'modal-theme-step2', 'modal-theme-step3', 'modal-theme-finish');
    modalEl.classList.add('modal-theme-' + currentStepKey);

    // Dynamic Step Customizations
    const icon = document.getElementById('distributeHeaderIcon');
    const title = document.getElementById('distributeModalTitle');
    const badge = document.getElementById('distributeStepBadge');
    const subtitle = document.getElementById('distributeModalSubtitle');
    const notice = document.getElementById('distributeCheckpointNotice');
    const noticeIcon = document.getElementById('distributeNoticeIcon');
    const noticeTitle = document.getElementById('distributeNoticeTitle');
    const noticeText = document.getElementById('distributeNoticeText');
    const noticeCheckWrap = document.getElementById('distributeNoticeCheckWrap');
    const noticeCheckLabel = document.getElementById('distributeNoticeCheckLabel');
    const emailTitle = document.getElementById('distributeEmailTitle');
    const btnSaveOnlyText = document.getElementById('btnSaveOnlyText');

    if (btnSaveOnlyText) btnSaveOnlyText.textContent = "บันทึกการแจกจ่าย";

    if (currentStepKey === 'step1') {
      // Step 1: Warning / Orange (DI Checkpoint)
      if (icon) icon.className = "ti tabler-shield-check text-warning fs-4";
      if (badge) { badge.textContent = "Step 1: เจ้าหน้าที่ DI"; badge.className = "badge bg-warning text-dark fw-bold"; }
      if (title) title.textContent = "เจ้าหน้าที่ DI ตรวจสอบความถูกต้อง & ระบุการแจกจ่าย (Checkpoint)";
      if (subtitle) subtitle.textContent = "ระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) ให้หน่วยงานรับทราบ เพื่อกำหนดเป็น Checkpoint ก่อนกดส่งข้อมูลใน STEP 2";
      
      if (notice) notice.className = "alert alert-warning border border-warning bg-warning bg-opacity-10 p-3 rounded-2 mb-3";
      if (noticeIcon) noticeIcon.className = "ti tabler-shield-check text-warning fs-3 flex-shrink-0 mt-0.5";
      if (noticeTitle) noticeTitle.textContent = "Checkpoint ของเจ้าหน้าที่ DI ก่อนส่งข้อมูลใน STEP 2";
      if (noticeText) noticeText.innerHTML = "เจ้าหน้าที่ DI ทำการตรวจสอบความถูกต้องของเอกสาร และระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) ให้หน่วยงานนั้นๆ รับทราบ โดยระบบจะกำหนดเป็นรูปแบบ <strong>Checkpoint บังคับ</strong> ก่อนกดส่งข้อมูลใน <strong>STEP 2 (QMR ตรวจสอบ)</strong>";
      if (noticeCheckWrap) noticeCheckWrap.style.display = "block";
      if (noticeCheckLabel) noticeCheckLabel.innerHTML = '<i class="ti tabler-check text-success me-1"></i>เจ้าหน้าที่ DI ได้ตรวจสอบความถูกต้องของรหัสเอกสาร, ฉบับแก้ไข และเอกสารแนบเรียบร้อยแล้ว';
      if (emailTitle) emailTitle.textContent = "ระบบการแจ้งเตือนผ่านอีเมล (Email Notification - Step 1 DI Checkpoint)";
    } else if (currentStepKey === 'step2') {
      // Step 2: Info / Cyan (QMR Review)
      if (icon) icon.className = "ti tabler-user-check text-info fs-4";
      if (badge) { badge.textContent = "Step 2: QMR ตรวจสอบ"; badge.className = "badge bg-info text-white fw-bold"; }
      if (title) title.textContent = "การตรวจสอบและทบทวนการแจกจ่าย (QMR Review)";
      if (subtitle) subtitle.textContent = "QMR ตรวจสอบความครบถ้วนของเอกสารและหน่วยงานที่แจกจ่าย ก่อนส่งต่อให้ CEO อนุมัติใน STEP 3";

      if (notice) notice.className = "alert alert-info border border-info bg-info bg-opacity-10 p-3 rounded-2 mb-3";
      if (noticeIcon) noticeIcon.className = "ti tabler-clipboard-check text-info fs-3 flex-shrink-0 mt-0.5";
      if (noticeTitle) noticeTitle.textContent = "ขั้นตอนการทบทวนของ QMR (Quality Management Representative)";
      if (noticeText) noticeText.innerHTML = "ตัวแทนฝ่ายบริหารคุณภาพ (QMR) ทบทวนเนื้อหาและยืนยันหน่วยงานที่ต้องได้รับเอกสาร สามารถปรับปรุงแผนกเป้าหมายได้ก่อนส่งอนุมัติขั้นสุดท้าย";
      if (noticeCheckWrap) noticeCheckWrap.style.display = "block";
      if (noticeCheckLabel) noticeCheckLabel.innerHTML = '<i class="ti tabler-check text-info me-1"></i>QMR ได้ทบทวนความถูกต้องและรายชื่อหน่วยงานรับทราบเรียบร้อยแล้ว';
      if (emailTitle) emailTitle.textContent = "ระบบการแจ้งเตือนผ่านอีเมล (Email Notification - Step 2 QMR Review)";
    } else if (currentStepKey === 'step3') {
      // Step 3: Primary / Blue (CEO Approval)
      if (icon) icon.className = "ti tabler-crown text-primary fs-4";
      if (badge) { badge.textContent = "Step 3: CEO อนุมัติ"; badge.className = "badge bg-primary text-white fw-bold"; }
      if (title) title.textContent = "การพิจารณาอนุมัติประกาศใช้เอกสาร & ส่งเมลแจ้งเตือน (CEO Approval)";
      if (subtitle) subtitle.textContent = "CEO อนุมัติขั้นสุดท้าย เมื่อกดอนุมัติ ระบบจะจัดส่งอีเมลแจ้งเตือนไปยังทุกแผนกที่ระบุโดยอัตโนมัติ";

      if (notice) notice.className = "alert alert-primary border border-primary bg-primary bg-opacity-10 p-3 rounded-2 mb-3";
      if (noticeIcon) noticeIcon.className = "ti tabler-bell-ringing text-primary fs-3 flex-shrink-0 mt-0.5";
      if (noticeTitle) noticeTitle.textContent = "การส่งอีเมลแจ้งเตือนทุกหน่วยงานเมื่อ CEO อนุมัติ";
      if (noticeText) noticeText.innerHTML = "ในขั้นตอนนี้ เมื่อ CEO ลงนามอนุมัติเสร็จสิ้น ระบบจะทำการส่งอีเมลแจ้งเตือนการประกาศใช้เอกสารไปยังหน่วยงานเป้าหมายทั้งหมดทันที";
      if (noticeCheckWrap) noticeCheckWrap.style.display = "block";
      if (noticeCheckLabel) noticeCheckLabel.innerHTML = '<i class="ti tabler-check text-primary me-1"></i>ยืนยันความพร้อมในการประกาศใช้และจัดส่งอีเมลแจ้งเตือนอัตโนมัติ';
      if (emailTitle) emailTitle.textContent = "ระบบการแจ้งเตือนผ่านอีเมล (Email Notification - Step 3 CEO Approval)";
    } else {
      // Finish: Success / Green (Completed)
      if (icon) icon.className = "ti tabler-circle-check text-success fs-4";
      if (badge) { badge.textContent = "Finish: ประกาศใช้แล้ว"; badge.className = "badge bg-success text-white fw-bold"; }
      if (title) title.textContent = "สรุปรายการแจกจ่ายเอกสารที่ประกาศใช้แล้ว (Distributed)";
      if (subtitle) subtitle.textContent = "เอกสารนี้ผ่านการอนุมัติสมบูรณ์แล้ว และได้จัดส่งอีเมลแจ้งเตือนไปยังหน่วยงานเป้าหมายเรียบร้อยแล้ว";

      if (notice) notice.className = "alert alert-success border border-success bg-success bg-opacity-10 p-3 rounded-2 mb-3";
      if (noticeIcon) noticeIcon.className = "ti tabler-circle-check text-success fs-3 flex-shrink-0 mt-0.5";
      if (noticeTitle) noticeTitle.textContent = "เอกสารได้รับการอนุมัติประกาศใช้ในระบบแล้ว";
      if (noticeText) noticeText.innerHTML = "หน่วยงานเป้าหมายที่ระบุได้รับอีเมลแจ้งเตือนการประกาศใช้เอกสารแล้ว สามารถดูหรือปรับปรุงรายชื่อแผนกเพิ่มเติมได้ตลอดเวลา";
      if (noticeCheckWrap) noticeCheckWrap.style.display = "none";
      if (emailTitle) emailTitle.textContent = "ระบบการแจ้งเตือนผ่านอีเมล (Email Notification - Completed)";
    }

    // Clear all checkboxes first
    document.querySelectorAll('.dept-chk').forEach(chk => {
      chk.checked = false;
      const tile = document.getElementById('tile_' + chk.value);
      if (tile) tile.classList.remove('is-checked');
    });

    // Pre-check previously saved departments
    const savedDepts = item.target_departments || [];
    savedDepts.forEach(deptCode => {
      const chk = document.getElementById('chk_' + deptCode);
      if (chk) {
        chk.checked = true;
        const tile = document.getElementById('tile_' + deptCode);
        if (tile) tile.classList.add('is-checked');
      }
    });

    updateEmailRecipientsPreview();

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
  }

  // Toggle select all departments
  function toggleSelectAllDepts(select) {
    document.querySelectorAll('.dept-chk').forEach(chk => {
      chk.checked = select;
      const tile = document.getElementById('tile_' + chk.value);
      if (tile) {
        if (select) tile.classList.add('is-checked');
        else tile.classList.remove('is-checked');
      }
    });
    updateEmailRecipientsPreview();
  }

  // Update tile style when checkbox changes
  function updateTileStyle(chk) {
    const tile = document.getElementById('tile_' + chk.value);
    if (tile) {
      if (chk.checked) tile.classList.add('is-checked');
      else tile.classList.remove('is-checked');
    }
  }

  // Update live preview of recipient emails
  function updateEmailRecipientsPreview() {
    const modalEl = document.getElementById('distributeModal');
    const checked = Array.from(document.querySelectorAll('.dept-chk:checked')).map(c => c.value);
    const container = document.getElementById('emailRecipientBadges');
    const countBadge = document.getElementById('emailRecipientCount');
    const activeTheme = (modalEl && modalEl.dataset.activeTheme) ? modalEl.dataset.activeTheme : 'step1';
    
    countBadge.textContent = checked.length + ' แผนก';

    if (checked.length === 0) {
      container.innerHTML = '<em class="text-muted small">ยังไม่ได้เลือกแผนก</em>';
      return;
    }

    let badgeClass = 'bg-label-warning text-dark border border-warning border-opacity-25';
    if (activeTheme === 'step2') badgeClass = 'bg-label-info text-info border border-info border-opacity-25';
    else if (activeTheme === 'step3') badgeClass = 'bg-label-primary text-primary border border-primary border-opacity-25';
    else if (activeTheme === 'finish') badgeClass = 'bg-label-success text-success border border-success border-opacity-25';

    container.innerHTML = checked.map(code => {
      const email = code.toLowerCase() + '@kumwell.com';
      return `<span class="badge ${badgeClass} font-monospace py-1 px-2" style="font-size: 0.74rem;"><i class="ti tabler-mail me-1"></i>${email}</span>`;
    }).join(' ');
  }

  // Handle Approve button click (Enforce Rule 1 Checkpoint!)
  function triggerApprove(item) {
    const step = item.step_number || (item.current_step && item.current_step.includes('Step 1') ? 1 : (item.current_step && item.current_step.includes('Step 2') ? 2 : 3));
    
    // RULE 1: If Step 1, must have specified target departments before forwarding to Step 2
    if (step == 1) {
      const hasDist = item.distribution_checkpoint_passed && item.target_departments && item.target_departments.length > 0;
      if (!hasDist) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'warning',
            title: 'Checkpoint ของเจ้าหน้าที่ DI',
            text: 'เจ้าหน้าที่ DI ต้องทำการตรวจสอบความถูกต้องและระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) ให้หน่วยงานรับทราบ เพื่อกำหนดเป็น Checkpoint ก่อนกดส่งข้อมูลใน STEP 2',
            confirmButtonText: '<i class="ti tabler-shield-check me-1"></i>ไประบุการแจกจ่าย (Checkpoint)',
            customClass: {
              confirmButton: 'btn btn-warning text-dark px-4 fw-bold'
            },
            buttonsStyling: false
          }).then(() => {
            openDistributeModal(item);
          });
        } else {
          alert("⚠️ เจ้าหน้าที่ DI ต้องทำการตรวจสอบความถูกต้องและระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) ให้หน่วยงานรับทราบ เพื่อกำหนดเป็น Checkpoint ก่อนกดส่งข้อมูลใน STEP 2");
          openDistributeModal(item);
        }
        return;
      }
    }

    // RULE 3: If Step 3 (CEO), confirm email notification dispatch
    if (step == 3) {
      const deptList = (item.target_departments && item.target_departments.length > 0) ? item.target_departments.join(', ') : 'ทุกหน่วยงาน';
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'question',
          title: 'ยืนยันการอนุมัติประกาศใช้เอกสาร',
          html: `<div class="mb-2">คุณต้องการให้ <strong>CEO อนุมัติประกาศใช้เอกสาร</strong></div>
                 <div class="p-2 bg-light rounded text-dark font-monospace fw-bold mb-3 fs-5 text-primary">${item.dar_no} (${item.doc_code})</div>
                 <div class="alert alert-info p-2 small mb-0 text-start">
                   <i class="ti tabler-mail me-1"></i>ระบบจะจัดส่งอีเมลแจ้งเตือนการประกาศใช้ไปยังแผนกเป้าหมาย (<strong>${deptList}</strong>) โดยอัตโนมัติ
                 </div>`,
          showCancelButton: true,
          confirmButtonText: '<i class="ti tabler-check me-1"></i>ยืนยันอนุมัติ &amp; ส่งเมล',
          cancelButtonText: 'ยกเลิก',
          customClass: {
            confirmButton: 'btn btn-success px-4 fw-bold me-2',
            cancelButton: 'btn btn-outline-secondary px-3'
          },
          buttonsStyling: false
        }).then((result) => {
          if (result.isConfirmed) {
            submitApproveForm(item.id);
          }
        });
      } else {
        if (confirm("ยืนยันให้ CEO อนุมัติประกาศใช้เอกสาร " + item.dar_no + " (" + item.doc_code + ") อย่างเป็นทางการ?\n\nเมื่ออนุมัติ ระบบจะส่งอีเมลแจ้งเตือนการประกาศใช้ไปยังแผนกเป้าหมาย (" + deptList + ") โดยอัตโนมัติ")) {
          submitApproveForm(item.id);
        }
      }
      return;
    }

    // Normal Step 1 -> Step 2, or Step 2 -> Step 3
    const nextStepName = (step == 1) ? 'STEP 2 (QMR ตรวจสอบ)' : 'STEP 3 (CEO อนุมัติ)';
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: 'question',
        title: 'ยืนยันการอนุมัติคำขอ',
        html: `<div class="mb-2">ยืนยันการอนุมัติคำขอเลขที่ <strong class="text-primary font-monospace fs-5">${item.dar_no}</strong></div>
               <div class="text-muted small mb-3">${item.doc_code} : ${item.doc_name}</div>
               <div class="p-2 bg-light rounded small text-dark border">
                 <i class="ti tabler-arrow-right text-success me-1"></i>ส่งต่อไปยังขั้นตอน: <strong class="text-success">${nextStepName}</strong>
               </div>`,
        showCancelButton: true,
        confirmButtonText: '<i class="ti tabler-check me-1"></i>ยืนยันอนุมัติ',
        cancelButtonText: 'ยกเลิก',
        customClass: {
          confirmButton: 'btn btn-success px-4 fw-bold me-2',
          cancelButton: 'btn btn-outline-secondary px-3'
        },
        buttonsStyling: false
      }).then((result) => {
        if (result.isConfirmed) {
          submitApproveForm(item.id);
        }
      });
    } else {
      if (confirm("ยืนยันการอนุมัติคำขอ " + item.dar_no + " เพื่อส่งต่อไปยังขั้นตอนถัดไป?")) {
        submitApproveForm(item.id);
      }
    }
  }

  // Submit approve action
  function submitApproveForm(id) {
    const form = document.getElementById('approveForm');
    form.action = "{{ url('/dar') }}/" + id + "/action";
    form.submit();
  }

  // Open Cancel Modal
  function openCancelModal(id, darNo, docCode) {
    const modalEl = document.getElementById('cancelModal');
    const form = document.getElementById('cancelForm');
    form.action = "{{ url('/dar') }}/" + id + "/action";

    document.getElementById('cancelModalDarNo').textContent = darNo;
    document.getElementById('cancelModalDocCode').textContent = docCode;

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
  }

  // Show Document Details Modal
  function showAdminDocModal(item) {
    document.getElementById('adminModalDarNo').textContent = item.dar_no || '-';
    document.getElementById('adminModalDocName').textContent = item.doc_name || '-';
    document.getElementById('adminModalDocCode').textContent = (item.doc_code || '-') + ' Rev.' + (item.rev_no ?? '00');
    document.getElementById('adminModalDocType').textContent = item.doc_type || '-';
    document.getElementById('adminModalDept').textContent = item.department || '-';
    document.getElementById('adminModalActionType').textContent = item.action_type || '-';
    document.getElementById('adminModalRequester').textContent = (item.requester_name || '-') + ' (' + (item.requester_emp_code || 'EMP') + ')';
    document.getElementById('adminModalCreatedAt').textContent = item.created_at || '-';
    document.getElementById('adminModalRemark').textContent = item.remark || '-';

    const distBox = document.getElementById('adminModalDistributionBox');
    if (item.target_departments && item.target_departments.length > 0) {
      distBox.style.display = 'block';
      document.getElementById('adminModalTargetDepts').innerHTML = item.target_departments.map(d => '<span class="badge bg-primary font-monospace me-1">' + d + '</span>').join(' ');
    } else {
      distBox.style.display = 'none';
    }

    const detailBtn = document.getElementById('adminModalDetailBtn');
    if (detailBtn) {
      detailBtn.href = '/dar/detail/' + (item.id || item.dar_no);
    }

    const modal = new bootstrap.Modal(document.getElementById('adminDocModal'));
    modal.show();
  }

  // Auto-open distribute modal if flashed from controller
  @if(session('open_distribute_id'))
    document.addEventListener('DOMContentLoaded', function() {
      const openId = "{{ session('open_distribute_id') }}";
      const requests = @json($requests);
      const targetItem = requests.find(r => r.id == openId || r.dar_no == openId);
      if (targetItem) {
        openDistributeModal(targetItem);
      }
    });
  @endif
</script>
@endsection
