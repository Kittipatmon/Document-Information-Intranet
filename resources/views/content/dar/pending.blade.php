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

    /* Collapsible Filter Bar */
    .filter-card {
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      background: #ffffff;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
      transition: all 0.2s ease-in-out;
    }
    .filter-card .card-header {
      background: #ffffff;
      border-bottom: 1px solid #f1f5f9;
    }
    .filter-panel-body {
      background: #f8fafc;
      border-bottom: 1px solid #e2e8f0;
    }
    [data-bs-theme="dark"] .filter-card {
      background: #2b2c40 !important;
      border-color: #3b3c54 !important;
    }
    [data-bs-theme="dark"] .filter-card .card-header {
      background: #2b2c40 !important;
      border-color: #3b3c54 !important;
    }
    [data-bs-theme="dark"] .filter-panel-body {
      background: #252638 !important;
      border-color: #3b3c54 !important;
    }
    .transition-transform {
      transition: transform 0.25s ease-in-out;
    }
    .rotate-180 {
      transform: rotate(180deg);
    }

    /* Compact Stat KPI Cards */
    .stat-kpi-card {
      border-radius: 10px;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .stat-kpi-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08) !important;
    }
    [data-bs-theme="dark"] .stat-kpi-card {
      background: #2b2c40 !important;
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
    .user-select-tile {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 6px 10px;
      background: #ffffff;
      transition: all 0.15s ease-in-out;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      height: 100%;
    }
    .user-select-tile:hover {
      background-color: #f8fafc;
      border-color: #cbd5e1;
    }
    .user-select-tile.is-checked {
      background-color: #eff6ff;
      border-color: #93c5fd;
    }
    .user-select-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      object-fit: cover;
      background-color: #e2e8f0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.76rem;
      color: #3b82f6;
      flex-shrink: 0;
    }
    .user-chip {
      background: #f1f5f9;
      color: #1e293b;
      border: 1px solid #cbd5e1;
      border-radius: 14px;
      padding: 2px 8px;
      font-size: 0.72rem;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }
    .user-chip .btn-remove {
      cursor: pointer;
      color: #64748b;
      font-size: 0.85rem;
      font-weight: bold;
      line-height: 1;
      display: inline-flex;
      align-items: center;
    }
    .user-chip .btn-remove:hover {
      color: #ef4444;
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
          @php
            $wfStepsList = $workflowSteps ?? [];
            $totalWfStepsCount = count($wfStepsList);
          @endphp
          <p class="text-muted small mb-0">
            พิจารณาและตรวจสอบคำขอตามขั้นตอน Step 1 ถึง Step {{ $totalWfStepsCount }} อย่างเป็นระบบ
            <a href="{{ route('admin-workflow') }}" class="text-primary text-decoration-none fw-semibold ms-2" title="เพิ่ม/ลด/ปรับลำดับขั้นตอนการอนุมัติ">
              <i class="ti tabler-settings-2 me-0.5"></i>ตั้งค่าขั้นตอน
            </a>
          </p>
        </div>

        <!-- Filter Step Buttons (Dynamic from Backend workflow_steps) -->
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <button type="button" class="btn btn-sm btn-secondary text-white fw-bold step-filter-btn active" id="btnFilterAll" data-filter-step="all" data-btn-color="secondary" onclick="filterByStep('all')">
            ทั้งหมด ({{ count($requests) }})
          </button>
          @foreach($wfStepsList as $ws)
            @php
              $wsColor = $ws['color'] ?? 'primary';
              $wsOutlineText = $wsColor === 'warning' ? 'text-dark' : '';
              $wsCount = $stats['steps'][$ws['step_no']] ?? 0;
            @endphp
            <button type="button"
                    class="btn btn-sm btn-outline-{{ $wsColor }} {{ $wsOutlineText }} fw-medium step-filter-btn"
                    id="btnFilterStep{{ $ws['step_no'] }}"
                    data-filter-step="{{ $ws['step_no'] }}"
                    data-btn-color="{{ $wsColor }}"
                    onclick="filterByStep('{{ $ws['step_no'] }}')">
              @if(!empty($ws['is_distribution_step']))
                <i class="ti tabler-mail-forward me-1"></i>{{ $ws['short_name'] }} ({{ $wsCount }})
              @else
                Step {{ $ws['step_no'] }} ({{ \Illuminate\Support\Str::limit($ws['short_name'], 18) }}) ({{ $wsCount }})
              @endif
            </button>
          @endforeach
          <button type="button" class="btn btn-sm btn-outline-success fw-medium step-filter-btn" id="btnFilterFinish" data-filter-step="finish" data-btn-color="success" onclick="filterByStep('finish')">
            <i class="ti tabler-circle-check me-1"></i>เสร็จสิ้น (Finish) ({{ $stats['completed'] ?? 0 }})
          </button>
          <button type="button" class="btn btn-sm btn-outline-danger fw-medium step-filter-btn" id="btnFilterCancelled" data-filter-step="cancelled" data-btn-color="danger" onclick="filterByStep('cancelled')">
            <i class="ti tabler-circle-x me-1"></i>ยกเลิก (Cancelled) ({{ $stats['rejected'] ?? 0 }})
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary step-filter-btn" data-bs-toggle="modal" data-bs-target="#emailLogsModal" title="ดูประวัติการส่งอีเมล">
            <i class="ti tabler-mail me-1"></i>ประวัติอีเมล
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Collapsible Search & Filter Card -->
  <div class="card filter-card mb-4 border-0 shadow-sm">
    <div class="card-header py-2.5 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-label-primary p-2 rounded-2">
          <i class="ti tabler-adjustments-horizontal fs-5"></i>
        </span>
        <div>
          <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
            ตัวกรองและค้นหาข้อมูล (Search &amp; Filters)
            <span class="badge bg-primary rounded-pill d-none" id="filterActiveBadge" style="font-size: 0.72rem;">0</span>
          </h6>
          <small class="text-muted" id="filterResultCountText">แสดงทั้งหมด {{ count($requests) }} รายการ</small>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <!-- Quick Clear Button (hidden when no filter) -->
        <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="btnClearQuickFilter" onclick="resetAllFilters()">
          <i class="ti tabler-rotate me-1"></i>ล้างตัวกรอง
        </button>

        <!-- Toggle Button (Open / Close) -->
        <button type="button" class="btn btn-sm btn-outline-primary fw-semibold d-inline-flex align-items-center gap-1 shadow-xs" 
                data-bs-toggle="collapse" 
                data-bs-target="#workflowFilterPanel" 
                aria-expanded="false" 
                aria-controls="workflowFilterPanel"
                id="btnToggleFilterCollapse">
          <i class="ti tabler-filter" id="filterToggleIcon"></i>
          <span id="filterToggleLabel">เปิดตัวกรองค้นหา</span>
          <i class="ti tabler-chevron-down transition-transform" id="filterChevronIcon"></i>
        </button>
      </div>
    </div>

    <!-- Collapsible Body -->
    <div class="collapse" id="workflowFilterPanel">
      <div class="card-body filter-panel-body p-3">
        <div class="row g-2 align-items-end">
          <!-- 1. ค้นหาคำสำคัญ -->
          <div class="col-12 col-md-4 col-lg-3">
            <label class="form-label small fw-bold mb-1 text-dark">
              <i class="ti tabler-search me-1 text-primary"></i>คำค้นหา (Keyword)
            </label>
            <div class="input-group input-group-merge">
              <span class="input-group-text bg-white"><i class="ti tabler-search text-muted"></i></span>
              <input type="text" class="form-control" id="filterKeyword" placeholder="DAR No, รหัส, ชื่อเอกสาร..." onkeyup="handleFilterKeyup(event)">
            </div>
          </div>

          <!-- 2. ขั้นตอน Workflow -->
          <div class="col-6 col-md-4 col-lg-2">
            <label class="form-label small fw-bold mb-1 text-dark">
              <i class="ti tabler-git-branch me-1 text-info"></i>ขั้นตอน Workflow
            </label>
            <select class="form-select" id="filterStep" onchange="applyWorkflowFilter(true)">
              <option value="all">-- ทุกขั้นตอน (ทั้งหมด) --</option>
              @foreach(($workflowSteps ?? []) as $ws)
                <option value="{{ $ws['step_no'] }}">Step {{ $ws['step_no'] }}: {{ $ws['short_name'] }}</option>
              @endforeach
              <option value="finish">เสร็จสิ้น (Finish)</option>
              <option value="cancelled">ยกเลิก (Cancelled)</option>
            </select>
          </div>

          <!-- 3. ประเภทเอกสาร -->
          <div class="col-6 col-md-4 col-lg-2">
            <label class="form-label small fw-bold mb-1 text-dark">
              <i class="ti tabler-file-text me-1 text-warning"></i>ประเภทเอกสาร
            </label>
            <select class="form-select" id="filterDocType" onchange="applyWorkflowFilter(true)">
              <option value="">-- ทุกประเภทเอกสาร --</option>
              @foreach($docTypes as $code => $desc)
                <option value="{{ $code }}">{{ $code }} - {{ $desc }}</option>
              @endforeach
            </select>
          </div>

          <!-- 4. แผนก -->
          <div class="col-6 col-md-4 col-lg-2">
            <label class="form-label small fw-bold mb-1 text-dark">
              <i class="ti tabler-building me-1 text-success"></i>แผนกเจ้าของเอกสาร
            </label>
            <select class="form-select" id="filterDept" onchange="applyWorkflowFilter(true)">
              <option value="">-- ทุกแผนก --</option>
              @foreach($departments as $code => $name)
                <option value="{{ $code }}">{{ $code }} - {{ $name }}</option>
              @endforeach
            </select>
          </div>

          <!-- 5. การขอดำเนินการ -->
          <div class="col-6 col-md-4 col-lg-3">
            <label class="form-label small fw-bold mb-1 text-dark">
              <i class="ti tabler-settings me-1 text-secondary"></i>การขอดำเนินการ
            </label>
            <select class="form-select" id="filterActionType" onchange="applyWorkflowFilter(true)">
              <option value="">-- ทุกการดำเนินการ --</option>
              <option value="ขอขึ้นทะเบียนเอกสารใหม่">ขอขึ้นทะเบียนเอกสารใหม่</option>
              <option value="ขอปรับปรุงเอกสาร">ขอปรับปรุงเอกสาร</option>
              <option value="ขอยกเลิกเอกสาร">ขอยกเลิกเอกสาร</option>
            </select>
          </div>

          <!-- 6. วันที่เริ่มต้น - สิ้นสุด -->
          <div class="col-6 col-md-3 col-lg-2">
            <label class="form-label small fw-bold mb-1 text-dark">
              <i class="ti tabler-calendar-event me-1 text-primary"></i>ตั้งแต่วันที่
            </label>
            <input type="date" class="form-control" id="filterDateFrom" onchange="applyWorkflowFilter(true)">
          </div>

          <div class="col-6 col-md-3 col-lg-2">
            <label class="form-label small fw-bold mb-1 text-dark">
              <i class="ti tabler-calendar-time me-1 text-primary"></i>ถึงวันที่
            </label>
            <input type="date" class="form-control" id="filterDateTo" onchange="applyWorkflowFilter(true)">
          </div>

          <!-- Action Buttons -->
          <div class="col-12 col-md-6 col-lg-4 ms-auto d-flex gap-2 justify-content-end pt-2">
            <button type="button" class="btn btn-outline-secondary px-3" onclick="resetAllFilters()">
              <i class="ti tabler-rotate me-1"></i>ล้างค่า
            </button>
            <button type="button" class="btn btn-primary px-3 fw-bold shadow-xs" onclick="applyWorkflowFilter(true)">
              <i class="ti tabler-search me-1"></i>ค้นหา / กรองข้อมูล
            </button>
            <button type="button" class="btn btn-light border px-2" onclick="closeFilterPanel()" title="ปิดแถบตัวกรอง">
              <i class="ti tabler-chevron-up"></i>
            </button>
          </div>
        </div>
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
              $wfSteps = $workflowSteps ?? [];
              $totalWfSteps = max(1, count($wfSteps));
              $rawStepStr = (string)($r['current_step'] ?? '');
              $stepNum = isset($r['step_number']) ? (int)$r['step_number'] : (
                preg_match('/Step\s*(\d+)/i', $rawStepStr, $m) ? (int)$m[1]
                : (str_contains($rawStepStr, 'แจกจ่าย') ? $totalWfSteps
                : ((str_contains($rawStepStr, 'Finish') || str_contains($rawStepStr, 'เสร็จ')) ? ($totalWfSteps + 1) : 1))
              );
              $isCancelled = (($r['status_type'] ?? '') === 'cancelled' || ($r['status_type'] ?? '') === 'rejected');
              $isFinish = (!$isCancelled && ($stepNum > $totalWfSteps || ($r['status_type'] ?? '') === 'completed' || str_contains($rawStepStr, 'Finish') || str_contains($rawStepStr, 'เสร็จสิ้น') || str_contains($r['status'] ?? '', 'เสร็จสิ้น')));
              $clampedStepNum = max(1, min($totalWfSteps, $stepNum));
              $currentWfStep = (!$isFinish && !$isCancelled) ? ($wfSteps[$clampedStepNum - 1] ?? null) : null;
              $nextWfStep = (!$isFinish && !$isCancelled && $clampedStepNum < $totalWfSteps) ? ($wfSteps[$clampedStepNum] ?? null) : null;
              $isDiStep = $currentWfStep && !empty($currentWfStep['is_di_checkpoint']);
              $isDistStep = $currentWfStep && !empty($currentWfStep['is_distribution_step']);
              $targetDepts = $r['target_departments'] ?? [];
              $rawTargetUsers = $r['target_users'] ?? [];
              $targetUsers = is_string($rawTargetUsers) ? (json_decode($rawTargetUsers, true) ?: []) : (array)$rawTargetUsers;
              $hasDistribution = !empty($r['distribution_checkpoint_passed']) && (!empty($targetDepts) || !empty($targetUsers));
              $distSummaryParts = [];
              if (!empty($targetDepts)) $distSummaryParts[] = implode(', ', array_slice($targetDepts, 0, 2)) . (count($targetDepts) > 2 ? '...' : '');
              if (!empty($targetUsers)) $distSummaryParts[] = count($targetUsers) . ' คน';
              $distSummaryText = !empty($distSummaryParts) ? implode(' + ', $distSummaryParts) : '';
            @endphp
            <tr class="workflow-row" 
                data-step="{{ $isFinish ? 'finish' : ($isCancelled ? 'cancelled' : $clampedStepNum) }}" 
                data-status="{{ $r['status_type'] ?? '' }}"
                data-dar="{{ strtolower($r['dar_no'] ?? '') }}"
                data-code="{{ strtolower($r['doc_code'] ?? '') }}"
                data-name="{{ strtolower($r['doc_name'] ?? '') }}"
                data-type="{{ strtoupper($r['doc_type'] ?? '') }}"
                data-dept="{{ strtoupper($r['department'] ?? '') }}"
                data-action="{{ $r['action_type'] ?? '' }}"
                data-date="{{ substr($r['date_raw'] ?? ($r['created_at'] ?? ''), 0, 10) }}">
              <!-- 1. DAR NO. / วันที่ -->
              <td>
                <div class="fw-bold font-monospace fs-7">
                  <a href="{{ route('dar-detail', $r['id']) }}" class="text-primary text-decoration-none hover-underline" title="คลิกเพื่อดูหน้า Detail และเอกสาร">
                    {{ $r['dar_no'] }}
                  </a>
                </div>
                <small class="text-muted d-block" style="font-size: 0.74rem;">
                  <i class="ti tabler-calendar me-1"></i>{{ thai_datetime($r['created_at'] ?? ($r['date_raw'] ?? '')) }}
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
                  <span class="badge bg-label-danger">{{ $r['action_type'] }}</span>
                @elseif(str_contains($r['action_type'] ?? '', 'ปรับปรุง'))
                  <span class="badge bg-label-warning">{{ $r['action_type'] }}</span>
                @else
                  <span class="badge bg-label-primary">{{ $r['action_type'] ?? 'ขอขึ้นทะเบียนเอกสารใหม่' }}</span>
                @endif
              </td>

              <!-- 5. สถานะ / ขั้นตอน -->
              <td>
                <div class="d-flex align-items-center flex-wrap gap-1">
                  @if($isFinish)
                    <span class="badge bg-success text-white py-1 px-2 fw-bold" title="เอกสารได้รับการอนุมัติและประกาศใช้เสร็จสิ้นสมบูรณ์">
                      <i class="ti tabler-circle-check me-1"></i>เสร็จสิ้นแล้ว
                    </span>
                  @elseif($isCancelled)
                    <span class="badge bg-danger text-white py-1 px-2 fw-bold" title="คำขอนี้ถูกยกเลิกแล้ว">
                      <i class="ti tabler-circle-x me-1"></i>ยกเลิกแล้ว
                    </span>
                  @elseif($currentWfStep)
                    @php
                      $curColor = $currentWfStep['color'] ?? 'primary';
                      $curTextCls = $curColor === 'warning' ? 'text-dark' : 'text-white';
                    @endphp
                    <span class="badge bg-{{ $curColor }} {{ $curTextCls }} py-1 px-2 fw-bold" title="{{ $currentWfStep['name'] }}">
                      @if($isDistStep)
                        <i class="ti tabler-mail-forward me-1"></i>{{ $currentWfStep['short_name'] }}
                      @else
                        Step {{ $clampedStepNum }}: {{ \Illuminate\Support\Str::limit($currentWfStep['short_name'], 16) }}
                      @endif
                    </span>
                  @endif
                </div>

                <!-- การแสดงผล Checkpoint SS-MS-04 สำหรับเจ้าหน้าที่ DI -->
                @if($isDiStep)
                  @if($hasDistribution)
                    <div class="mt-1">
                      <span class="badge bg-label-success small cursor-pointer" onclick="openDistributeModal({{ json_encode($r) }})" style="cursor: pointer; font-size: 0.71rem;" title="ผ่าน Checkpoint แล้ว - คลิกเพื่อดูหรือแก้ไขการระบุแจกจ่าย: {{ $distSummaryText }}">
                        <i class="ti tabler-shield-check me-1"></i>แชร์แล้ว: {{ $distSummaryText }}
                      </span>
                    </div>
                  @else
                    <div class="mt-1">
                      <span class="badge bg-label-warning text-dark small cursor-pointer border border-warning" onclick="openDistributeModal({{ json_encode($r) }})" style="cursor: pointer; font-size: 0.71rem;" title="เจ้าหน้าที่ DI ต้องตรวจสอบและระบุการแจกจ่ายเพื่อผ่าน Checkpoint ก่อนส่งขั้นถัดไป">
                        <i class="ti tabler-shield-exclamation me-1"></i>รอ DI Checkpoint
                      </span>
                    </div>
                  @endif
                @elseif($hasDistribution)
                  <div class="mt-1">
                    <span class="badge bg-label-success small cursor-pointer" onclick="openDistributeModal({{ json_encode($r) }})" style="cursor: pointer; font-size: 0.71rem;" title="คลิกเพื่อดูรายละเอียดการระบุแจกจ่าย: {{ $distSummaryText }}">
                      <i class="ti tabler-mail-forward me-1"></i>แชร์แล้ว: {{ $distSummaryText }}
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

                  @if(!$isFinish && !$isCancelled && $currentWfStep)
                    @if(!empty($currentWfStep['can_reject']))
                      <!-- [ ยกเลิก ] Red Cancel Button -->
                      <button type="button" class="btn btn-sm btn-danger px-2 text-white"
                        onclick="openCancelModal({{ $r['id'] }}, '{{ $r['dar_no'] }}', '{{ $r['doc_code'] }}')"
                        title="ยกเลิกคำขอ">
                        <i class="ti tabler-x me-1"></i>ยกเลิก
                      </button>
                    @endif

                    @if($isDistStep)
                      <!-- ขั้นตอนแจกจ่ายเอกสาร -->
                      <button type="button" class="btn btn-sm btn-primary px-3 text-white shadow-xs fw-bold"
                        onclick="openDistributeModal({{ json_encode($r) }})"
                        title="คลิกเพื่อเลือกแผนกแจกจ่ายและประกาศใช้เสร็จสิ้น">
                        <i class="ti tabler-mail-forward me-1"></i>เลือกแจกจ่ายเอกสาร
                      </button>
                    @elseif($isDiStep && !$hasDistribution)
                      <!-- DI Checkpoint: ยังไม่ระบุแจกจ่าย -->
                      <button type="button" class="btn btn-sm btn-primary px-3 text-white shadow-xs fw-semibold"
                        onclick="openDistributeModal({{ json_encode($r) }})"
                        title="เจ้าหน้าที่ DI ต้องระบุการแจกจ่ายเป็น Checkpoint ก่อนเพื่อปลดล็อกปุ่มไปต่อ">
                        <i class="ti tabler-mail-forward me-1"></i>ระบุการแจกจ่าย (Checkpoint)
                      </button>
                    @else
                      @php
                        $btnLabel = $nextWfStep
                          ? "อนุมัติส่ง Step {$nextWfStep['step_no']}"
                          : "อนุมัติประกาศใช้";
                        $btnColor = $nextWfStep ? ($clampedStepNum === 2 ? 'info' : 'success') : 'success';
                        $btnTitle = $nextWfStep
                          ? "อนุมัติและส่งต่อไปยัง Step {$nextWfStep['step_no']}: {$nextWfStep['short_name']}"
                          : "อนุมัติขั้นตอนสุดท้ายและประกาศบังคับใช้เอกสาร";
                      @endphp
                      <button type="button" class="btn btn-sm btn-{{ $btnColor }} px-2.5 text-white shadow-xs fw-semibold"
                        onclick="triggerApprove({{ json_encode($r) }})"
                        title="{{ $btnTitle }}">
                        <i class="ti tabler-check me-1"></i>{{ $btnLabel }}
                      </button>
                      @if($isDiStep)
                        <button type="button" class="btn btn-sm btn-icon btn-outline-success text-success"
                          onclick="openDistributeModal({{ json_encode($r) }})"
                          title="ดูหรือแก้ไขการระบุแจกจ่าย (แจ้งเตือนเมล)">
                          <i class="ti tabler-mail-forward"></i>
                        </button>
                      @endif
                    @endif
                  @else
                    @if($isFinish)
                      <button type="button" class="btn btn-sm btn-icon btn-outline-success text-success"
                        onclick="openDistributeModal({{ json_encode($r) }})"
                        title="ดูรายการแจกจ่ายเอกสารที่ประกาศใช้แล้ว">
                        <i class="ti tabler-mail-check"></i>
                      </button>
                    @else
                      <span class="badge bg-label-danger text-danger py-1 px-2 fw-semibold">
                        <i class="ti tabler-x me-1"></i>ยกเลิกแล้ว
                      </span>
                    @endif
                  @endif

                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td>-</td>
              <td>ไม่พบรายการคำขอขึ้นทะเบียนในระบบ</td>
              <td>-</td>
              <td>-</td>
              <td>-</td>
              <td>-</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      <div id="workflowNoFilterResults" class="d-none text-center py-5 text-muted border-top">
        <i class="ti tabler-filter-off fs-1 opacity-50 mb-2 d-block text-secondary"></i>
        <h6 class="fw-bold mb-1">ไม่พบข้อมูลที่ตรงกับเงื่อนไขการค้นหา</h6>
        <p class="small text-muted mb-2">ลองปรับเปลี่ยนคำค้นหา หรือกดปุ่มล้างค่าตัวกรองเพื่อดูรายการทั้งหมด</p>
        <button type="button" class="btn btn-sm btn-outline-primary" onclick="resetAllFilters()">
          <i class="ti tabler-rotate me-1"></i>ล้างตัวกรองทั้งหมด
        </button>
      </div>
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

            <!-- Hidden Input for Target Users (appkum_user) -->
            <input type="hidden" name="target_users" id="targetUsersInput" value="[]">

            <!-- Selection Mode Tabs: ระบุตามแผนก (SS-MS-04) vs ระบุรายบุคคล (appkum_user) -->
            <div class="mb-3">
              <ul class="nav nav-pills nav-fill bg-light p-1 rounded-2 border mb-3" id="distributeRecipientTabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" id="tab-dept-btn" data-bs-toggle="pill" data-bs-target="#tab-depts-pane" type="button" role="tab" aria-selected="true">
                    <i class="ti tabler-building fs-5"></i>
                    <span>ระบุตามแผนก (SS-MS-04)</span>
                    <span class="badge bg-secondary rounded-pill ms-1" id="tabBadgeDepts">0</span>
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" id="tab-users-btn" data-bs-toggle="pill" data-bs-target="#tab-users-pane" type="button" role="tab" aria-selected="false">
                    <i class="ti tabler-user-check fs-5"></i>
                    <span>ระบุรายบุคคล (appkum_user)</span>
                    <span class="badge bg-secondary rounded-pill ms-1" id="tabBadgeUsers">0</span>
                  </button>
                </li>
              </ul>

              <div class="tab-content border-0 p-0" id="distributeTabsContent">
                <!-- TAB 1: ตามแผนก (SS-MS-04) -->
                <div class="tab-pane fade show active" id="tab-depts-pane" role="tabpanel" aria-labelledby="tab-dept-btn">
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
                  <div class="row g-2 mb-2" id="deptCheckboxGrid">
                    @foreach($ssms04Depts as $dCode => $dLabel)
                      <div class="col-md-4 col-sm-6">
                        <label class="dept-checkbox-tile w-100" id="tile_{{ $dCode }}">
                          <input type="checkbox" name="target_departments[]" value="{{ $dCode }}" class="form-check-input dept-chk mt-0" id="chk_{{ $dCode }}" onchange="updateTileStyle(this); updateEmailRecipientsPreview();">
                          <span class="dept-label small">{{ $dLabel }}</span>
                        </label>
                      </div>
                    @endforeach
                  </div>
                </div>

                <!-- TAB 2: รายบุคคล (appkum_user) -->
                <div class="tab-pane fade" id="tab-users-pane" role="tabpanel" aria-labelledby="tab-users-btn">
                  <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <label class="fw-bold text-dark mb-0 fs-6">
                      ค้นหาและเลือกบุคคลผู้รับเอกสาร (จากฐานข้อมูลพนักงาน Kumwell)
                    </label>
                    <div class="btn-group btn-group-sm">
                      <button type="button" class="btn btn-outline-secondary btn-xs" onclick="clearSelectedUsers()">
                        <i class="ti tabler-eraser me-1"></i>ล้างการเลือกบุคคล
                      </button>
                    </div>
                  </div>

                  <!-- Search & Filter Controls -->
                  <div class="row g-2 mb-2">
                    <div class="col-md-7 col-12">
                      <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="ti tabler-search text-muted"></i></span>
                        <input type="text" id="userSearchInput" class="form-control form-control-sm border-start-0" placeholder="พิมพ์ชื่อ, รหัสพนักงาน หรืออีเมล..." oninput="filterUserList()">
                      </div>
                    </div>
                    <div class="col-md-5 col-12">
                      <select id="userDeptFilter" class="form-select form-select-sm" onchange="filterUserList()">
                        <option value="">-- แผนกทั้งหมด (ทุกฝ่าย) --</option>
                      </select>
                    </div>
                  </div>

                  <!-- Selected User Badges Bar -->
                  <div id="selectedUsersChipsWrap" class="p-2 bg-light rounded-2 border mb-2" style="display: none;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                      <small class="fw-bold text-dark">บุคคลที่เลือกแล้ว (<span id="selectedUsersCountLabel">0</span> ท่าน):</small>
                    </div>
                    <div id="selectedUsersChips" class="d-flex flex-wrap gap-1"></div>
                  </div>

                  <!-- User Selection List (Scrollable Card Grid) -->
                  <div class="border rounded p-2 bg-white" style="max-height: 240px; overflow-y: auto;" id="userScrollContainer">
                    <div class="row g-2" id="userCardsGrid">
                      <!-- Rendered by JavaScript -->
                    </div>
                    <div id="userEmptyMsg" class="text-center py-4 text-muted small d-none">
                      <i class="ti tabler-user-off fs-3 d-block mb-1"></i>ไม่พบข้อมูลพนักงานที่ตรงกับเงื่อนไขการค้นหา
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Real-time Email Preview Box -->
            <div class="bg-light border rounded p-3 mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
                <span class="small fw-bold text-dark d-flex align-items-center">
                  <i class="ti tabler-at me-1 theme-email-icon"></i>รายชื่ออีเมลผู้รับที่จะได้รับการแจ้งเตือนอัตโนมัติ:
                </span>
                <span class="badge rounded-pill fw-bold" id="emailRecipientCount">0 แผนก / 0 บุคคล</span>
              </div>
              <div id="emailRecipientBadges" class="d-flex flex-wrap gap-1 mt-2">
                <em class="text-muted small">ยังไม่ได้เลือกแผนกหรือบุคคล</em>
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

          <!-- Modal Footer: ปรับตามขั้นตอน (Step 3: มีตัวเลือกแจกจ่ายแผนกที่เลือก หรืออนุมัติยังไม่ส่งเมล) -->
          <div class="modal-footer border-top py-3 px-4 bg-light d-flex justify-content-between align-items-center">
            <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">
              ยกเลิก
            </button>
            
            <!-- Footer Buttons for Step 4: รอแจกจ่าย (CEO อนุมัติแล้ว -> เลือกแจกจ่ายก่อนเสร็จสิ้น) -->
            <div id="distributeFooterStep3" class="d-none align-items-center gap-2 flex-wrap">
              <button type="submit" name="action_after" value="approve_no_email" class="btn btn-outline-primary px-3 fw-bold" title="บันทึกการแจกจ่ายและประกาศใช้เอกสารโดยยังไม่ส่งอีเมล">
                <i class="ti tabler-check me-1"></i>เสร็จสิ้น (ยังไม่ส่งเมล)
              </button>
              <button type="submit" name="action_after" value="approve_and_distribute" class="btn btn-success px-4 fw-bold shadow-xs" title="แจกจ่ายเอกสารไปยังแผนกที่เลือกและประกาศใช้เสร็จสิ้น">
                <i class="ti tabler-mail-forward me-1"></i>แจกจ่ายแผนกที่เลือก &amp; เสร็จสิ้น
              </button>
            </div>

            <!-- Footer Buttons for Step 1, Step 2, and Finished documents -->
            <div id="distributeFooterDefault" class="d-flex align-items-center gap-2">
              <button type="submit" name="action_after" value="save_only" id="btnSaveOnly" class="btn btn-primary px-4 fw-bold shadow-xs">
                <i class="ti tabler-device-floppy me-1"></i><span id="btnSaveOnlyText">บันทึกการแจกจ่าย</span>
              </button>
            </div>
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
    <input type="hidden" name="send_email" id="approveFormSendEmail" value="0">
  </form>

@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // ==========================================
  // ADVANCED WORKFLOW FILTER & SEARCH LOGIC
  // ==========================================
  let currentStepFilter = 'all';
  const workflowFilterState = {
    keyword: '',
    step: 'all',
    docType: '',
    department: '',
    actionType: '',
    dateFrom: '',
    dateTo: ''
  };

  function matchWorkflowRow(row) {
    if (!row) return true;

    const rowStep = row.getAttribute('data-step') || '';
    const rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
    const rowDar = (row.getAttribute('data-dar') || '').toLowerCase();
    const rowCode = (row.getAttribute('data-code') || '').toLowerCase();
    const rowName = (row.getAttribute('data-name') || '').toLowerCase();
    const rowType = (row.getAttribute('data-type') || '').toUpperCase();
    const rowDept = (row.getAttribute('data-dept') || '').toUpperCase();
    const rowAction = (row.getAttribute('data-action') || '').toLowerCase();
    const rowDate = (row.getAttribute('data-date') || '');

    // 1. Step / Status filter
    if (workflowFilterState.step && workflowFilterState.step !== 'all') {
      if (workflowFilterState.step === 'finish') {
        if (!(rowStep === 'finish' || rowStatus === 'completed')) return false;
      } else if (workflowFilterState.step === 'cancelled') {
        if (!(rowStep === 'cancelled' || rowStatus === 'cancelled' || rowStatus === 'rejected')) return false;
      } else {
        if (String(rowStep) !== String(workflowFilterState.step)) return false;
      }
    }

    // 2. Keyword filter (searches DAR no, doc code, doc name, department)
    if (workflowFilterState.keyword) {
      const kw = workflowFilterState.keyword.toLowerCase().trim();
      const textMatch = rowDar.includes(kw) || rowCode.includes(kw) || rowName.includes(kw) || rowDept.toLowerCase().includes(kw);
      if (!textMatch) return false;
    }

    // 3. Document Type filter
    if (workflowFilterState.docType) {
      if (rowType !== workflowFilterState.docType.toUpperCase()) return false;
    }

    // 4. Department filter
    if (workflowFilterState.department) {
      if (!rowDept.includes(workflowFilterState.department.toUpperCase())) return false;
    }

    // 5. Action Type filter
    if (workflowFilterState.actionType) {
      if (!rowAction.includes(workflowFilterState.actionType.toLowerCase())) return false;
    }

    // 6. Date From filter
    if (workflowFilterState.dateFrom && rowDate) {
      if (rowDate < workflowFilterState.dateFrom) return false;
    }

    // 7. Date To filter
    if (workflowFilterState.dateTo && rowDate) {
      if (rowDate > workflowFilterState.dateTo) return false;
    }

    return true;
  }

  // Attach DataTables custom filter when jQuery & DataTables are loaded
  if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.dataTable) {
    jQuery.fn.dataTable.ext.errMode = 'none'; // Suppress browser alert popups for DataTables
    jQuery.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
      if (!settings.nTable || settings.nTable.id !== 'workflowTable') return true;

      const row = settings.aoData[dataIndex] ? settings.aoData[dataIndex].nTr : null;
      if (!row) return true;

      return matchWorkflowRow(row);
    });
  }

  // Filter table rows by workflow step (syncs with top pill buttons & stats cards)
  function filterByStep(step) {
    const stepVal = String(step);
    currentStepFilter = stepVal;
    workflowFilterState.step = stepVal;

    const stepSelect = document.getElementById('filterStep');
    if (stepSelect) {
      stepSelect.value = stepVal;
    }

    updateStepPillsUI(stepVal);
    applyWorkflowFilter(false); // don't overwrite step from select
  }

  // Update visual state of top step pill buttons (Dynamic)
  function updateStepPillsUI(step) {
    const stepVal = String(step);
    document.querySelectorAll('.step-filter-btn[data-filter-step]').forEach(btn => {
      const btnStep = btn.getAttribute('data-filter-step');
      const color = btn.getAttribute('data-btn-color') || 'primary';
      const isWarning = color === 'warning';
      if (btnStep === stepVal) {
        btn.className = `btn btn-sm btn-${color} ${isWarning ? 'text-dark' : 'text-white'} fw-bold step-filter-btn active`;
      } else {
        btn.className = `btn btn-sm btn-outline-${color} ${isWarning ? 'text-dark' : ''} fw-medium step-filter-btn`;
      }
    });
  }

  // Main filter function triggered on changes or search button
  function applyWorkflowFilter(syncStepFromSelect = true) {
    if (syncStepFromSelect) {
      const stepSelect = document.getElementById('filterStep');
      const stepVal = stepSelect ? stepSelect.value : 'all';
      currentStepFilter = stepVal;
      workflowFilterState.step = stepVal;
      updateStepPillsUI(stepVal);
    }

    workflowFilterState.keyword = (document.getElementById('filterKeyword')?.value || '').trim();
    workflowFilterState.docType = document.getElementById('filterDocType')?.value || '';
    workflowFilterState.department = document.getElementById('filterDept')?.value || '';
    workflowFilterState.actionType = document.getElementById('filterActionType')?.value || '';
    workflowFilterState.dateFrom = document.getElementById('filterDateFrom')?.value || '';
    workflowFilterState.dateTo = document.getElementById('filterDateTo')?.value || '';

    // Calculate active filter count (excluding default 'all')
    let activeCount = 0;
    if (workflowFilterState.keyword) activeCount++;
    if (workflowFilterState.step && workflowFilterState.step !== 'all') activeCount++;
    if (workflowFilterState.docType) activeCount++;
    if (workflowFilterState.department) activeCount++;
    if (workflowFilterState.actionType) activeCount++;
    if (workflowFilterState.dateFrom) activeCount++;
    if (workflowFilterState.dateTo) activeCount++;

    const badge = document.getElementById('filterActiveBadge');
    const quickClear = document.getElementById('btnClearQuickFilter');

    if (badge) {
      if (activeCount > 0) {
        badge.textContent = `กรองอยู่ ${activeCount} เงื่อนไข`;
        badge.classList.remove('d-none');
      } else {
        badge.classList.add('d-none');
      }
    }

    if (quickClear) {
      if (activeCount > 0) {
        quickClear.classList.remove('d-none');
      } else {
        quickClear.classList.add('d-none');
      }
    }

    // Apply filtering to DataTable or DOM fallback
    let visibleCount = 0;
    const allRows = document.querySelectorAll('.workflow-row');
    const totalCount = allRows.length;

    if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable('#workflowTable')) {
      $('#workflowTable').DataTable().draw();
      visibleCount = $('#workflowTable').DataTable().rows({ filter: 'applied' }).count();
    } else {
      allRows.forEach(r => {
        const isMatch = matchWorkflowRow(r);
        r.style.display = isMatch ? '' : 'none';
        if (isMatch) visibleCount++;
      });
    }

    // Update result count label
    const countEl = document.getElementById('filterResultCountText');
    if (countEl) {
      countEl.innerHTML = `แสดง <strong class="text-primary">${visibleCount}</strong> จากทั้งหมด ${totalCount} รายการ`;
    }

    // Show/hide empty state message if zero results
    const noResultMsg = document.getElementById('workflowNoFilterResults');
    if (noResultMsg) {
      if (visibleCount === 0 && totalCount > 0) {
        noResultMsg.classList.remove('d-none');
      } else {
        noResultMsg.classList.add('d-none');
      }
    }
  }

  // Reset all filter inputs
  function resetAllFilters() {
    const kw = document.getElementById('filterKeyword');
    const step = document.getElementById('filterStep');
    const type = document.getElementById('filterDocType');
    const dept = document.getElementById('filterDept');
    const action = document.getElementById('filterActionType');
    const dFrom = document.getElementById('filterDateFrom');
    const dTo = document.getElementById('filterDateTo');

    if (kw) kw.value = '';
    if (step) step.value = 'all';
    if (type) type.value = '';
    if (dept) dept.value = '';
    if (action) action.value = '';
    if (dFrom) dFrom.value = '';
    if (dTo) dTo.value = '';

    applyWorkflowFilter(true);
  }

  // Debounced typing for keyword
  let filterKeywordTimeout = null;
  function handleFilterKeyup(e) {
    if (e.key === 'Enter') {
      applyWorkflowFilter(true);
      return;
    }
    clearTimeout(filterKeywordTimeout);
    filterKeywordTimeout = setTimeout(() => {
      applyWorkflowFilter(true);
    }, 250);
  }

  // Close filter panel helper
  function closeFilterPanel() {
    const filterCollapseEl = document.getElementById('workflowFilterPanel');
    if (filterCollapseEl && typeof bootstrap !== 'undefined') {
      const bsCollapse = bootstrap.Collapse.getInstance(filterCollapseEl) || new bootstrap.Collapse(filterCollapseEl, { toggle: false });
      bsCollapse.hide();
    }
  }

  // Initialize filter state on page load
  document.addEventListener('DOMContentLoaded', function() {
    // Setup Collapse button listener for Open/Close toggle
    const filterCollapseEl = document.getElementById('workflowFilterPanel');
    if (filterCollapseEl) {
      filterCollapseEl.addEventListener('show.bs.collapse', function () {
        const label = document.getElementById('filterToggleLabel');
        const icon = document.getElementById('filterChevronIcon');
        const btn = document.getElementById('btnToggleFilterCollapse');
        if (label) label.textContent = 'ปิดตัวกรอง';
        if (icon) icon.classList.add('rotate-180');
        if (btn) {
          btn.classList.remove('btn-outline-primary');
          btn.classList.add('btn-primary');
        }
      });
      filterCollapseEl.addEventListener('hide.bs.collapse', function () {
        const label = document.getElementById('filterToggleLabel');
        const icon = document.getElementById('filterChevronIcon');
        const btn = document.getElementById('btnToggleFilterCollapse');
        if (label) label.textContent = 'เปิดตัวกรอง';
        if (icon) icon.classList.remove('rotate-180');
        if (btn) {
          btn.classList.remove('btn-primary');
          btn.classList.add('btn-outline-primary');
        }
      });
    }

    const urlParams = new URLSearchParams(window.location.search);
    const stepParam = urlParams.get('step');
    if (stepParam) {
      setTimeout(() => filterByStep(stepParam), 150);
    } else {
      filterByStep('all');
    }
  });

  // ==========================================
  // APPKUM_USER EMPLOYEE SELECTION LOGIC
  // ==========================================
  const allAppUsers = @json($appUsers ?? []);
  let selectedUsersMap = new Map(); // key: userId (int), value: user object

  function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, function(m) {
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];
    });
  }

  // Populate department filter dropdown
  function initUserDeptFilter() {
    const deptSelect = document.getElementById('userDeptFilter');
    if (!deptSelect) return;
    
    const depts = new Set();
    allAppUsers.forEach(u => {
      if (u.dept_name) depts.add(u.dept_name);
    });

    const sortedDepts = Array.from(depts).sort();
    let optionsHtml = '<option value="">-- แผนกทั้งหมด (ทุกฝ่าย) --</option>';
    sortedDepts.forEach(d => {
      optionsHtml += `<option value="${escapeHtml(d)}">${escapeHtml(d)}</option>`;
    });
    deptSelect.innerHTML = optionsHtml;
  }

  // Render user cards in scrollable container
  function renderUserCards(users) {
    const grid = document.getElementById('userCardsGrid');
    const emptyMsg = document.getElementById('userEmptyMsg');
    if (!grid) return;

    if (!users || users.length === 0) {
      grid.innerHTML = '';
      if (emptyMsg) emptyMsg.classList.remove('d-none');
      return;
    }

    if (emptyMsg) emptyMsg.classList.add('d-none');

    grid.innerHTML = users.map(u => {
      const isSelected = selectedUsersMap.has(Number(u.id));
      const initials = (u.name || 'U').substring(0, 2).toUpperCase();
      const avatarHtml = u.profile_pic 
        ? `<img src="${escapeHtml(u.profile_pic)}" class="user-select-avatar" alt="${escapeHtml(u.name)}">`
        : `<span class="user-select-avatar">${escapeHtml(initials)}</span>`;

      return `
        <div class="col-md-6 col-12 user-card-col" id="userCardCol_${u.id}">
          <div class="user-select-tile ${isSelected ? 'is-checked' : ''}" id="userTile_${u.id}" onclick="toggleUserCard(${u.id}, event)">
            <div class="form-check m-0 flex-shrink-0">
              <input class="form-check-input user-chk" type="checkbox" id="userChk_${u.id}" value="${u.id}" ${isSelected ? 'checked' : ''} onclick="event.stopPropagation(); toggleUserSelection(${u.id}, this.checked);">
            </div>
            ${avatarHtml}
            <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
              <div class="d-flex align-items-center gap-1">
                <span class="fw-bold text-dark small text-truncate" title="${escapeHtml(u.name)}">${escapeHtml(u.name)}</span>
                <span class="badge bg-label-secondary font-monospace flex-shrink-0" style="font-size: 0.65rem;">${escapeHtml(u.emp_code)}</span>
              </div>
              <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 0.70rem;">
                <span class="text-truncate" title="${escapeHtml(u.dept_name)}">${escapeHtml(u.dept_name)}</span>
                <span class="text-truncate ms-1" title="${escapeHtml(u.email || '-')}">${escapeHtml(u.email || '-')}</span>
              </div>
            </div>
          </div>
        </div>
      `;
    }).join('');
  }

  // Filter user cards by search input and department select
  function filterUserList() {
    const searchVal = (document.getElementById('userSearchInput')?.value || '').toLowerCase().trim();
    const deptVal = (document.getElementById('userDeptFilter')?.value || '').trim();

    const filtered = allAppUsers.filter(u => {
      const matchDept = !deptVal || u.dept_name === deptVal;
      const matchSearch = !searchVal || 
        (u.name && u.name.toLowerCase().includes(searchVal)) ||
        (u.emp_code && u.emp_code.toLowerCase().includes(searchVal)) ||
        (u.email && u.email.toLowerCase().includes(searchVal)) ||
        (u.dept_name && u.dept_name.toLowerCase().includes(searchVal));

      return matchDept && matchSearch;
    });

    renderUserCards(filtered);
  }

  // Toggle user card selection when clicking on tile
  function toggleUserCard(userId, event) {
    const chk = document.getElementById('userChk_' + userId);
    if (!chk) return;
    chk.checked = !chk.checked;
    toggleUserSelection(userId, chk.checked);
  }

  // Toggle user selection state
  function toggleUserSelection(userId, isChecked) {
    const numId = Number(userId);
    const tile = document.getElementById('userTile_' + userId);
    const chk = document.getElementById('userChk_' + userId);

    if (isChecked) {
      const userObj = allAppUsers.find(u => Number(u.id) === numId);
      if (userObj) {
        selectedUsersMap.set(numId, userObj);
      }
      if (tile) tile.classList.add('is-checked');
      if (chk) chk.checked = true;
    } else {
      selectedUsersMap.delete(numId);
      if (tile) tile.classList.remove('is-checked');
      if (chk) chk.checked = false;
    }

    updateSelectedUsersUI();
    updateEmailRecipientsPreview();
  }

  // Clear all selected individual users
  function clearSelectedUsers() {
    selectedUsersMap.clear();
    document.querySelectorAll('.user-chk').forEach(chk => { chk.checked = false; });
    document.querySelectorAll('.user-select-tile').forEach(tile => { tile.classList.remove('is-checked'); });
    updateSelectedUsersUI();
    updateEmailRecipientsPreview();
  }

  // Remove individual user from selected chips
  function removeSelectedUser(userId) {
    toggleUserSelection(userId, false);
  }

  // Update selected users chip list, badge counters, and hidden input
  function updateSelectedUsersUI() {
    const chipsWrap = document.getElementById('selectedUsersChipsWrap');
    const chipsContainer = document.getElementById('selectedUsersChips');
    const countLabel = document.getElementById('selectedUsersCountLabel');
    const tabBadge = document.getElementById('tabBadgeUsers');
    const hiddenInput = document.getElementById('targetUsersInput');

    const usersArr = Array.from(selectedUsersMap.values());
    const count = usersArr.length;

    if (tabBadge) tabBadge.textContent = count;
    if (countLabel) countLabel.textContent = count;
    if (hiddenInput) hiddenInput.value = JSON.stringify(usersArr);

    if (count === 0) {
      if (chipsWrap) chipsWrap.style.display = 'none';
      if (chipsContainer) chipsContainer.innerHTML = '';
      return;
    }

    if (chipsWrap) chipsWrap.style.display = 'block';
    if (chipsContainer) {
      chipsContainer.innerHTML = usersArr.map(u => `
        <span class="user-chip">
          <i class="ti tabler-user" style="font-size: 0.8rem;"></i>
          <strong>${escapeHtml(u.name)}</strong> (${escapeHtml(u.emp_code)})
          <span class="btn-remove" onclick="removeSelectedUser(${u.id})" title="ลบออก">&times;</span>
        </span>
      `).join('');
    }
  }

  // Validate before submitting distribute form (must select at least 1 dept or 1 user)
  function validateDistributeForm() {
    const checkedDepts = document.querySelectorAll('.dept-chk:checked');
    const userCount = selectedUsersMap.size;

    if (checkedDepts.length === 0 && userCount === 0) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'warning',
          title: 'ยังไม่ได้เลือกผู้รับเอกสาร',
          text: 'กรุณาเลือกแผนกเป้าหมาย หรือระบุบุคคลผู้รับอย่างน้อย 1 รายการ ก่อนบันทึกการแจกจ่าย',
          confirmButtonText: 'ตกลง',
          customClass: {
            confirmButton: 'btn btn-primary px-4 fw-bold'
          },
          buttonsStyling: false
        });
      } else {
        alert('⚠️ กรุณาเลือกแผนกเป้าหมาย หรือระบุบุคคลผู้รับอย่างน้อย 1 รายการ ก่อนบันทึกการแจกจ่าย');
      }
      return false;
    }

    // Ensure hidden input is updated
    const hiddenInput = document.getElementById('targetUsersInput');
    if (hiddenInput) {
      hiddenInput.value = JSON.stringify(Array.from(selectedUsersMap.values()));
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
      stepNum = 5;
    } else if (item.step_number) {
      stepNum = parseInt(item.step_number);
      currentStepKey = 'step' + stepNum;
    } else if (item.current_step) {
      if (item.current_step.includes('Step 1')) { stepNum = 1; currentStepKey = 'step1'; }
      else if (item.current_step.includes('Step 2')) { stepNum = 2; currentStepKey = 'step2'; }
      else if (item.current_step.includes('Step 3')) { stepNum = 3; currentStepKey = 'step3'; }
      else if (item.current_step.includes('Step 4') || item.current_step.includes('แจกจ่าย')) { stepNum = 4; currentStepKey = 'step4'; }
      else if (item.current_step.includes('Finish')) { stepNum = 5; currentStepKey = 'finish'; }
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
    } else if (currentStepKey === 'step4' || currentStepKey === 'step3') {
      // Step 4: Primary / Blue (Distribution - CEO Approved)
      if (icon) icon.className = "ti tabler-mail-forward text-primary fs-4";
      if (badge) { badge.textContent = "Step 4: รอแจกจ่าย (CEO อนุมัติแล้ว)"; badge.className = "badge bg-primary text-white fw-bold"; }
      if (title) title.textContent = "ระบุการแจกจ่ายเอกสารและประกาศใช้ (Distribution)";
      if (subtitle) subtitle.textContent = "CEO ได้ลงนามอนุมัติเอกสารแล้ว กรุณาเลือกแผนกเป้าหมายเพื่อแจกจ่ายและประกาศใช้ให้เสร็จสิ้นสมบูรณ์";

      if (notice) notice.className = "alert alert-primary border border-primary bg-primary bg-opacity-10 p-3 rounded-2 mb-3";
      if (noticeIcon) noticeIcon.className = "ti tabler-adjustments-alt text-primary fs-3 flex-shrink-0 mt-0.5";
      if (noticeTitle) noticeTitle.textContent = "CEO อนุมัติแล้ว: กรุณาเลือกแผนกเป้าหมายสำหรับแจกจ่าย";
      if (noticeText) noticeText.innerHTML = "ท่านสามารถเลือกติ๊กเฉพาะแผนกที่เกี่ยวข้องได้ตามจริง แล้วกด <strong>'แจกจ่ายแผนกที่เลือก & เสร็จสิ้น'</strong> หรือเลือก <strong>'เสร็จสิ้น (ยังไม่ส่งเมล)'</strong> เพื่อประกาศใช้เอกสารเสร็จสิ้นโดยไม่ส่งเมลแจ้งเวียน";
      if (noticeCheckWrap) noticeCheckWrap.style.display = "none";
      if (emailTitle) emailTitle.textContent = "ระบบการแจ้งเตือนผ่านอีเมล (Email Notification - Step 4 Distribution)";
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

    // Toggle footer buttons based on step
    const footerStep3 = document.getElementById('distributeFooterStep3');
    const footerDefault = document.getElementById('distributeFooterDefault');
    if (footerStep3 && footerDefault) {
      if (currentStepKey === 'step3' || currentStepKey === 'step4') {
        footerStep3.classList.remove('d-none');
        footerStep3.classList.add('d-flex');
        footerDefault.classList.add('d-none');
        footerDefault.classList.remove('d-flex');
      } else {
        footerStep3.classList.add('d-none');
        footerStep3.classList.remove('d-flex');
        footerDefault.classList.remove('d-none');
        footerDefault.classList.add('d-flex');
      }
    }

    // Clear all department checkboxes first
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

    // Initialize Employee Users (appkum_user)
    initUserDeptFilter();
    const searchInput = document.getElementById('userSearchInput');
    if (searchInput) searchInput.value = '';
    const deptFilter = document.getElementById('userDeptFilter');
    if (deptFilter) deptFilter.value = '';

    // Clear and restore previously saved individual users
    selectedUsersMap.clear();
    let savedUsers = item.target_users || [];
    if (typeof savedUsers === 'string') {
      try { savedUsers = JSON.parse(savedUsers); } catch(e) { savedUsers = []; }
    }
    if (Array.isArray(savedUsers)) {
      savedUsers.forEach(u => {
        if (u && (u.id || u.emp_code)) {
          const numId = Number(u.id);
          selectedUsersMap.set(numId, u);
        }
      });
    }

    renderUserCards(allAppUsers);
    updateSelectedUsersUI();

    // Default to first tab (ระบุตามแผนก)
    const tabDeptBtn = document.getElementById('tab-dept-btn');
    if (tabDeptBtn && typeof bootstrap !== 'undefined' && bootstrap.Tab) {
      bootstrap.Tab.getOrCreateInstance(tabDeptBtn).show();
    }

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

  // Update live preview of recipient emails (Departments + Individual Users)
  function updateEmailRecipientsPreview() {
    const modalEl = document.getElementById('distributeModal');
    const checkedDepts = Array.from(document.querySelectorAll('.dept-chk:checked')).map(c => c.value);
    const selectedUsers = Array.from(selectedUsersMap.values());
    const container = document.getElementById('emailRecipientBadges');
    const countBadge = document.getElementById('emailRecipientCount');
    const tabBadgeDepts = document.getElementById('tabBadgeDepts');
    const tabBadgeUsers = document.getElementById('tabBadgeUsers');
    const activeTheme = (modalEl && modalEl.dataset.activeTheme) ? modalEl.dataset.activeTheme : 'step1';
    
    if (tabBadgeDepts) tabBadgeDepts.textContent = checkedDepts.length;
    if (tabBadgeUsers) tabBadgeUsers.textContent = selectedUsers.length;

    const countParts = [];
    if (checkedDepts.length > 0) countParts.push(checkedDepts.length + ' แผนก');
    if (selectedUsers.length > 0) countParts.push(selectedUsers.length + ' บุคคล');
    countBadge.textContent = countParts.length > 0 ? countParts.join(' + ') : '0 รายการ';

    if (checkedDepts.length === 0 && selectedUsers.length === 0) {
      container.innerHTML = '<em class="text-muted small">ยังไม่ได้เลือกแผนกหรือบุคคล</em>';
      return;
    }

    let badgeClass = 'bg-label-warning text-dark border border-warning border-opacity-25';
    if (activeTheme === 'step2') badgeClass = 'bg-label-info text-info border border-info border-opacity-25';
    else if (activeTheme === 'step3' || activeTheme === 'step4') badgeClass = 'bg-label-primary text-primary border border-primary border-opacity-25';
    else if (activeTheme === 'finish') badgeClass = 'bg-label-success text-success border border-success border-opacity-25';

    let badgesHtml = '';

    // Department recipient badges
    checkedDepts.forEach(code => {
      const email = code.toLowerCase() + '@kumwell.com';
      badgesHtml += `<span class="badge ${badgeClass} font-monospace py-1 px-2" style="font-size: 0.74rem;"><i class="ti tabler-building me-1"></i>${email}</span> `;
    });

    // Individual user recipient badges
    selectedUsers.forEach(u => {
      const email = u.email ? u.email : (u.emp_code ? u.emp_code + '@kumwell.com' : '-');
      badgesHtml += `<span class="badge ${badgeClass} py-1 px-2" style="font-size: 0.74rem;"><i class="ti tabler-user me-1"></i>${escapeHtml(u.name)} (${escapeHtml(email)})</span> `;
    });

    container.innerHTML = badgesHtml;
  }

  // Dynamic workflow steps from backend (workflow_steps table)
  const WORKFLOW_STEPS = @json($workflowSteps ?? []);

  // Handle Approve button click (Dynamic according to Backend workflow_steps)
  function triggerApprove(item) {
    const totalSteps = WORKFLOW_STEPS.length || 4;
    let step = parseInt(item.step_number, 10);
    if (!step || isNaN(step)) {
      const m = String(item.current_step || '').match(/Step\s*(\d+)/i);
      step = m ? parseInt(m[1], 10) : 1;
    }
    const clampedStep = Math.max(1, Math.min(totalSteps, step));
    const curStepObj = WORKFLOW_STEPS[clampedStep - 1] || { step_no: clampedStep, short_name: `Step ${clampedStep}` };
    const nextStepObj = clampedStep < totalSteps ? WORKFLOW_STEPS[clampedStep] : null;

    // DI Checkpoint Rule (if current step is DI checkpoint)
    if (curStepObj.is_di_checkpoint) {
      const hasDepts = item.target_departments && item.target_departments.length > 0;
      let hasUsers = false;
      if (item.target_users) {
        if (Array.isArray(item.target_users)) hasUsers = item.target_users.length > 0;
        else if (typeof item.target_users === 'string') {
          try { hasUsers = JSON.parse(item.target_users).length > 0; } catch(e) { hasUsers = false; }
        }
      }
      const hasDist = item.distribution_checkpoint_passed && (hasDepts || hasUsers);
      if (!hasDist) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'warning',
            title: 'Checkpoint ของเจ้าหน้าที่ DI',
            text: 'เจ้าหน้าที่ DI ต้องทำการตรวจสอบความถูกต้องและระบุการแจกจ่าย (เป็นการแจ้งเตือนผ่านเมล) ให้หน่วยงานหรือบุคคลรับทราบ เพื่อกำหนดเป็น Checkpoint ก่อนส่งต่อขั้นตอนถัดไป',
            confirmButtonText: '<i class="ti tabler-shield-check me-1"></i>ไประบุการแจกจ่าย (Checkpoint)',
            customClass: {
              confirmButton: 'btn btn-warning text-dark px-4 fw-bold'
            },
            buttonsStyling: false
          }).then(() => {
            openDistributeModal(item);
          });
        } else {
          alert("⚠️ เจ้าหน้าที่ DI ต้องระบุการแจกจ่ายเป็น Checkpoint ก่อนส่งต่อขั้นตอนถัดไป");
          openDistributeModal(item);
        }
        return;
      }
    }

    // If current step is a distribution step -> open Distribute Modal directly
    if (curStepObj.is_distribution_step) {
      openDistributeModal(item);
      return;
    }

    const nextStepText = nextStepObj
      ? `Step ${nextStepObj.step_no}: ${nextStepObj.short_name}`
      : 'เสร็จสิ้นสมบูรณ์ (ประกาศบังคับใช้เอกสาร)';

    const extraInfo = nextStepObj && nextStepObj.is_distribution_step
      ? `<div class="alert alert-info bg-info bg-opacity-10 border border-info p-2.5 small text-start mt-3 mb-0 rounded-2">
           <i class="ti tabler-info-circle me-1 text-info"></i>เมื่ออนุมัติแล้ว คำขอจะเข้าสู่ขั้นตอน <strong>"${nextStepObj.short_name}"</strong> เพื่อให้เลือกแผนกแจกจ่ายก่อนประกาศใช้
         </div>`
      : '';

    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: 'question',
        title: nextStepObj ? `ยืนยันอนุมัติ (${curStepObj.short_name})` : 'ยืนยันอนุมัติขั้นตอนสุดท้าย',
        html: `<div class="mb-2">ยืนยันการอนุมัติคำขอเลขที่ <strong class="text-primary font-monospace fs-5">${item.dar_no}</strong></div>
               <div class="text-muted small mb-3">${item.doc_code || '-'} : ${item.doc_name || ''}</div>
               <div class="p-2 bg-light rounded small text-dark border">
                 <i class="ti tabler-arrow-right text-success me-1"></i>ขั้นตอนถัดไป: <strong class="text-success">${nextStepText}</strong>
               </div>${extraInfo}`,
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
          submitApproveForm(item.id, false);
        }
      });
    } else {
      if (confirm(`ยืนยันการอนุมัติคำขอ ${item.dar_no} เพื่อส่งต่อไปยัง ${nextStepText}?`)) {
        submitApproveForm(item.id, false);
      }
    }
  }

  // Submit approve action
  function submitApproveForm(id, sendEmail = false) {
    const form = document.getElementById('approveForm');
    form.action = "{{ url('/dar') }}/" + id + "/action";
    let emailInput = document.getElementById('approveFormSendEmail');
    if (!emailInput) {
      emailInput = document.createElement('input');
      emailInput.type = 'hidden';
      emailInput.name = 'send_email';
      emailInput.id = 'approveFormSendEmail';
      form.appendChild(emailInput);
    }
    emailInput.value = sendEmail ? '1' : '0';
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
    const hasDepts = item.target_departments && item.target_departments.length > 0;
    let uList = [];
    if (item.target_users) {
      if (Array.isArray(item.target_users)) uList = item.target_users;
      else if (typeof item.target_users === 'string') {
        try { uList = JSON.parse(item.target_users); } catch(e) { uList = []; }
      }
    }
    const hasUsers = uList && uList.length > 0;

    if (hasDepts || hasUsers) {
      distBox.style.display = 'block';
      let html = '';
      if (hasDepts) {
        html += '<div class="mb-1"><span class="fw-semibold small text-dark me-1">แผนกเป้าหมาย:</span>' +
          item.target_departments.map(d => '<span class="badge bg-primary font-monospace me-1">' + d + '</span>').join(' ') +
          '</div>';
      }
      if (hasUsers) {
        html += '<div><span class="fw-semibold small text-dark me-1">บุคคลผู้รับ (' + uList.length + ' ท่าน):</span>' +
          uList.map(u => '<span class="badge bg-label-info me-1 mt-1"><i class="ti tabler-user me-1"></i>' + escapeHtml(u.name || u.emp_code) + '</span>').join(' ') +
          '</div>';
      }
      document.getElementById('adminModalTargetDepts').innerHTML = html;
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
