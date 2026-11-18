@php $configData = Helper::appClasses(); @endphp
@extends('layouts/layoutMaster')
@section('title', 'จัดการข้อมูลผู้ใช้และกำหนดสิทธิ์ (User & Role Management) - Database: appkml_qms')

@section('vendor-style')
<!-- DataTables Bootstrap 5 CDN CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" />
@endsection

@section('page-style')
<style>
  .summary-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .summary-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.25rem 1rem rgba(115, 103, 240, 0.12) !important;
  }
  .user-name-link {
    color: #5d596c;
    transition: color 0.15s ease;
  }
  .user-name-link:hover {
    color: #7367f0 !important;
    text-decoration: underline !important;
  }
  .cursor-pointer {
    cursor: pointer;
  }
  .select-none {
    user-select: none;
  }
  .transition-icon {
    transition: transform 0.25s ease-in-out;
  }
  .rotate-180 {
    transform: rotate(180deg);
  }
  .action-dot-btn:hover {
    background-color: #f1f0f4 !important;
  }
  .active-role {
    background-color: #f5f4fe !important;
    font-weight: 600;
  }
  .role-item {
    border-radius: 6px;
    margin: 0 4px;
    cursor: pointer;
  }
  .role-item:hover {
    background-color: #f8f7fa;
  }
  .shadow-xs {
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
  }
  .users-table th {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    background-color: #1e293b !important;
    color: #f8fafc !important;
    border: none !important;
    padding: 0.85rem 0.85rem !important;
    vertical-align: middle;
  }
  .users-table td {
    vertical-align: middle;
    font-size: 0.88rem;
    padding: 0.85rem 0.85rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .users-table tbody tr:hover {
    background-color: #f8fafc;
  }

  /* DataTables Controls styling */
  .dataTables_wrapper .dataTables_length select,
  .dataTables_wrapper .dataTables_filter input {
    border: 1px solid #dbdade;
    border-radius: 6px;
    padding: 0.35rem 0.65rem;
    font-size: 0.875rem;
  }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <div>
    <h4 class="fw-bold mb-1 d-flex align-items-center gap-2">
      <span class="badge bg-label-primary p-2 rounded-2">
        <i class="ti tabler-users fs-3"></i>
      </span>
      <span>จัดการข้อมูลผู้ใช้ (User Management)</span>
    </h4>
    <p class="text-muted mb-0 small ps-1">
      ดึงข้อมูลผู้ใช้จาก <strong class="text-primary"><i class="ti tabler-database me-1"></i>appkum_user (employees)</strong> 
      &bull; กำหนดสิทธิ์ผู้ใช้งานผ่านตาราง <strong class="text-success"><i class="ti tabler-shield-lock me-1"></i>roles (appkml_qms)</strong>
    </p>
  </div>
  <div class="d-flex gap-2">
    <button type="button" class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-xs" onclick="window.print()">
      <i class="ti tabler-printer me-1"></i>พิมพ์รายงาน
    </button>
    <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center shadow-xs" onclick="exportUserData()">
      <i class="ti tabler-download me-1"></i>ส่งออก CSV
    </button>
    <a href="{{ route('admin-approvers') }}" class="btn btn-warning text-dark btn-sm d-flex align-items-center shadow-xs fw-semibold">
      <i class="ti tabler-shield-check me-1"></i>กำหนดสิทธิ์ผู้อนุมัติ (Approvers)
    </a>
    <a href="{{ route('admin-roles') }}" class="btn btn-primary btn-sm d-flex align-items-center shadow-xs" style="background-color: #7367f0; border-color: #7367f0;">
      <i class="ti tabler-shield-lock me-1"></i>กำหนดสิทธิ์ Role &amp; Matrix
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible d-flex align-items-center mb-4 shadow-xs" role="alert">
    <i class="ti tabler-check fs-4 me-2"></i>
    <div class="fw-medium">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- 4 Top Summary Cards -->
<div class="row g-4 mb-4">
  <!-- Card 1: Total Users -->
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 summary-card bg-white">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-primary">
              <i class="ti tabler-users fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-primary rounded-pill fw-semibold">appkum_user</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading" id="totalUsersCount">{{ $totalUsers }}</h3>
        <p class="text-muted mb-0 small fw-medium">ผู้ใช้งานทั้งหมด (Total Users)</p>
      </div>
    </div>
  </div>

  <!-- Card 2: Active Users -->
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 summary-card bg-white">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-success">
              <i class="ti tabler-user-check fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-success rounded-pill fw-semibold">สถานะปกติ</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading text-success">{{ $activeUsers }}</h3>
        <p class="text-muted mb-0 small fw-medium">ใช้งานปกติ (Active Users)</p>
      </div>
    </div>
  </div>

  <!-- Card 3: Pending Users -->
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 summary-card bg-white">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-warning">
              <i class="ti tabler-user-exclamation fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-warning rounded-pill fw-semibold">รอยืนยัน</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading text-warning">{{ $pendingUsers }}</h3>
        <p class="text-muted mb-0 small fw-medium">รอดำเนินการ (Pending Users)</p>
      </div>
    </div>
  </div>

  <!-- Card 4: Inactive Users -->
  <div class="col-xl-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 summary-card bg-white">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="avatar avatar-md">
            <span class="avatar-initial rounded-3 bg-label-secondary">
              <i class="ti tabler-user-x fs-3"></i>
            </span>
          </div>
          <span class="badge bg-label-secondary rounded-pill fw-semibold">ลาออก/ระงับ</span>
        </div>
        <h3 class="mb-1 fw-bold text-heading text-secondary">{{ $inactiveUsers }}</h3>
        <p class="text-muted mb-0 small fw-medium">ระงับการใช้งาน (Inactive Users)</p>
      </div>
    </div>
  </div>
</div>

<!-- Toggleable Filter Card (กล่องตัวกรองข้อมูลขั้นสูง) -->
<div class="card mb-4 border-0 shadow-sm bg-white">
  <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center cursor-pointer select-none filter-card-header"
       data-bs-toggle="collapse" data-bs-target="#userFilterCollapse" aria-expanded="true" aria-controls="userFilterCollapse"
       style="background-color: transparent;">
    <div class="d-flex align-items-center">
      <span class="badge bg-label-primary p-2 rounded-2 me-2">
        <i class="ti tabler-adjustments-horizontal fs-5"></i>
      </span>
      <div>
        <h6 class="mb-0 fw-bold">ตัวกรองข้อมูลขั้นสูง (Filter Options)</h6>
        <small class="text-muted">คลิกเพื่อเปิด/ปิดกล่องตัวกรอง ค้นหาตามสิทธิ์ Role (appkml_qms), แผนก, หรือสถานะ</small>
      </div>
      <span id="activeFilterBadge" class="badge bg-primary ms-3 d-none">0 ตัวกรอง</span>
    </div>
    <div class="d-flex align-items-center gap-2">
      <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill" title="Toggle Filter">
        <i class="ti tabler-chevron-down fs-4 transition-icon" id="filterChevron"></i>
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Form Content -->
  <div class="collapse show" id="userFilterCollapse">
    <div class="card-body py-3 border-bottom bg-light-subtle">
      <div class="row g-3 align-items-end">
        
        <!-- Role Filter (ดึงจาก appkml_qms.roles) -->
        <div class="col-md-3 col-sm-6">
          <label class="form-label small fw-semibold text-muted mb-1 d-flex align-items-center">
            <i class="ti tabler-shield-lock text-primary me-1 fs-6"></i>สิทธิ์การใช้งาน (Role)
          </label>
          <select id="filterRole" class="form-select form-select-sm">
            <option value="">ทุกสิทธิ์ (All Roles)</option>
            @foreach($roles as $r)
              <option value="{{ $r->slug }}">{{ $r->name }}</option>
            @endforeach
          </select>
        </div>

        <!-- Department / Plan Filter (ดึงจาก appkum_user.departments) -->
        <div class="col-md-3 col-sm-6">
          <label class="form-label small fw-semibold text-muted mb-1 d-flex align-items-center">
            <i class="ti tabler-building text-info me-1 fs-6"></i>แผนก/แผนงาน (Department)
          </label>
          <select id="filterPlan" class="form-select form-select-sm">
            <option value="">ทุกแผนก (All Departments)</option>
            @foreach($deptMap as $dId => $dName)
              <option value="{{ $dName }}">{{ $dName }}</option>
            @endforeach
          </select>
        </div>

        <!-- Status Filter -->
        <div class="col-md-3 col-sm-6">
          <label class="form-label small fw-semibold text-muted mb-1 d-flex align-items-center">
            <i class="ti tabler-circle-check text-success me-1 fs-6"></i>สถานะบัญชี (Status)
          </label>
          <select id="filterStatus" class="form-select form-select-sm">
            <option value="">ทุกสถานะ (All Status)</option>
            <option value="active">Active (ใช้งานปกติ)</option>
            <option value="pending">Pending (รอดำเนินการ)</option>
            <option value="inactive">Inactive / Resign (ระงับการใช้งาน)</option>
          </select>
        </div>

        <!-- Reset Button -->
        <div class="col-md-3 col-sm-6">
          <button type="button" class="btn btn-outline-secondary btn-sm w-100 d-flex align-items-center justify-content-center shadow-xs"
                  onclick="resetFilters()" style="height: 34px;">
            <i class="ti tabler-refresh me-1"></i>ล้างตัวกรอง (Reset Filter)
          </button>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Main DataTable Card (DataTables CDN) -->
<div class="card border-0 shadow-sm bg-white">
  <!-- Table Header Bar -->
  <div class="card-header border-bottom py-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-label-info px-2.5 py-1">
          <i class="ti tabler-database me-1"></i>User: appkum_user
        </span>
        <span class="text-muted">&bull;</span>
        <span class="badge bg-label-success px-2.5 py-1">
          <i class="ti tabler-shield-lock me-1"></i>Role: appkml_qms
        </span>
      </div>

      <!-- Action buttons & Search on right -->
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="input-group input-group-merge" style="width: 280px;">
          <span class="input-group-text bg-transparent border-end-0 text-muted ps-2 pe-1">
            <i class="ti tabler-search fs-6"></i>
          </span>
          <input type="search" id="userSearchInput" class="form-control form-control-sm border-start-0 ps-1"
                 placeholder="ค้นหาชื่อ, รหัส, อีเมล..." style="height: 36px; border-color: #dbdade;">
        </div>

        <button class="btn btn-outline-secondary btn-sm px-3 d-flex align-items-center shadow-xs"
                type="button" data-bs-toggle="collapse" data-bs-target="#userFilterCollapse"
                style="height: 36px; border-radius: 6px;">
          <i class="ti tabler-adjustments-horizontal me-1"></i>ตัวกรอง
        </button>
      </div>
    </div>
  </div>

  <!-- Users DataTable -->
  <div class="table-responsive p-3">
    <table class="table users-table table-hover align-middle mb-0" id="usersTable" style="width: 100%;">
      <thead>
        <tr>
          <th style="width: 22%;">ผู้ใช้งาน (USER)</th>
          <th style="width: 17%;">อีเมล (EMAIL)</th>
          <th style="width: 14%;">สิทธิ์ระบบ (SYSTEM ROLE)</th>
          <th style="width: 14%;">แผนก (DEPARTMENT)</th>
          <th style="width: 18%;">สิทธิ์การอนุมัติ (APPROVAL)</th>
          <th class="text-center" style="width: 8%;">สถานะ</th>
          <th class="text-center no-print" style="width: 7%;">จัดการ</th>
        </tr>
      </thead>
      <tbody class="border-top-0">
        @foreach($users as $user)
          @php
            $assignedRole = $userRoles[$user->id] ?? null;
            $currentRoleSlug = $assignedRole ? $assignedRole->role->slug : ($user->role === 'admin' ? 'admin' : 'viewer');
            $currentRoleName = $assignedRole ? $assignedRole->role->name : ($user->role === 'admin' ? 'Admin (ผู้ดูแลระบบ)' : 'Viewer (ผู้เข้าชม/อ่าน)');
            $currentRoleColor = $assignedRole ? $assignedRole->role->color : ($user->role === 'admin' ? 'danger' : 'success');
            $currentRoleIcon = $assignedRole ? $assignedRole->role->icon : ($user->role === 'admin' ? 'ti tabler-shield-lock' : 'ti tabler-eye');
            
            $deptName = $deptMap[$user->dept_id] ?? 'ทั่วไป (General)';
            
            $userStatus = strtolower($user->status ?? 'active');
            if ($userStatus === 'resign') {
              $statusBadge = 'bg-label-secondary';
              $statusDot = 'text-secondary';
              $statusLabel = 'Inactive';
            } elseif ($userStatus === 'active') {
              $statusBadge = 'bg-label-success';
              $statusDot = 'text-success';
              $statusLabel = 'Active';
            } else {
              $statusBadge = 'bg-label-warning';
              $statusDot = 'text-warning';
              $statusLabel = 'Pending';
            }

            // Initials avatar
            $initials = mb_substr($user->firstname ?? 'U', 0, 1) . mb_substr($user->lastname ?? 'K', 0, 1);
            $initialsColors = ['primary', 'success', 'warning', 'info', 'danger', 'dark'];
            $colorIdx = ($user->id) % count($initialsColors);
            $initialsColor = $initialsColors[$colorIdx];
          @endphp

          <tr class="user-row" id="user-row-{{ $user->id }}" style="height: 62px;"
              data-id="{{ $user->id }}"
              data-role="{{ strtolower($currentRoleSlug) }}"
              data-plan="{{ strtolower($deptName) }}"
              data-status="{{ strtolower($statusLabel) }}">
            
            <!-- Col 1: User info -->
            <td>
              <div class="d-flex align-items-center">
                @if(!empty($user->profile_pic) && file_exists(public_path($user->profile_pic)))
                  <img src="{{ asset($user->profile_pic) }}" alt="Avatar" class="rounded-circle me-3 flex-shrink-0 shadow-xs"
                       style="width: 38px; height: 38px; object-fit: cover;">
                @else
                  <div class="avatar avatar-sm me-3 flex-shrink-0">
                    <span class="avatar-initial rounded-circle fw-semibold bg-label-{{ $initialsColor }} text-{{ $initialsColor }}"
                          style="width: 38px; height: 38px; font-size: 0.85rem; display: flex; align-items: center; justify-content: center;">
                      {{ strtoupper($initials) }}
                    </span>
                  </div>
                @endif
                <div class="d-flex flex-column lh-sm">
                  <a href="javascript:void(0);" class="fw-semibold text-heading mb-0 user-name-link"
                     style="font-size: 0.9rem; text-decoration: none;">
                    {{ $user->name }}
                  </a>
                  <small class="text-muted user-handle" style="font-size: 0.8rem;">
                    @if($user->emp_code)
                      <span class="badge bg-label-secondary font-monospace px-1 py-0" style="font-size: 0.7rem;">{{ $user->emp_code }}</span>
                    @endif
                    @if($user->username)
                      <span class="ms-1">@ {{ $user->username }}</span>
                    @endif
                  </small>
                </div>
              </div>
            </td>

            <!-- Col 2: Email -->
            <td>
              <span class="text-body user-email fw-normal" style="font-size: 0.875rem;">
                {{ $user->email }}
              </span>
            </td>

            <!-- Col 3: Role Badge (จาก Database: appkml_qms) -->
            <td>
              <div class="user-role-container" id="role-container-{{ $user->id }}">
                <span class="badge bg-label-{{ $currentRoleColor }} rounded-pill px-3 py-1.5 d-inline-flex align-items-center">
                  <i class="{{ $currentRoleIcon }} me-1 fs-6"></i>
                  <span class="user-role fw-semibold">{{ $currentRoleName }}</span>
                </span>
              </div>
            </td>

            <!-- Col 4: Plan / Department (จาก appkum_user) -->
            <td>
              <span class="fw-semibold text-heading user-plan text-truncate d-inline-block" style="font-size: 0.875rem; max-width: 180px;" title="{{ $deptName }}">
                {{ $deptName }}
              </span>
            </td>

            <!-- Col 5: สิทธิ์การอนุมัติ (Approval Authority จาก approval_authorities) -->
            <td>
              @php
                $userApprovals = $approvalAuthoritiesMap[$user->id] ?? collect();
              @endphp
              @if($userApprovals->isNotEmpty())
                <div class="d-flex flex-column gap-1">
                  @foreach($userApprovals as $authItem)
                    <span class="badge {{ $authItem->step_config['badge_class'] }} px-2 py-0.5 d-inline-flex align-items-center gap-1 font-monospace" style="font-size: 0.7rem;" title="{{ $authItem->step_config['desc'] }} (ขอบเขต: {{ $authItem->department_scope_display }})">
                      <i class="{{ $authItem->step_config['icon'] }}"></i>
                      <span>{{ $authItem->step_config['name'] }}</span>
                    </span>
                  @endforeach
                </div>
              @else
                <span class="text-muted small opacity-75" style="font-size: 0.74rem;">- ไม่มีสิทธิ์อนุมัติ -</span>
              @endif
            </td>

            <!-- Col 6: Status -->
            <td class="text-center">
              <span class="badge {{ $statusBadge }} rounded-pill px-2.5 py-1 text-capitalize d-inline-flex align-items-center"
                    style="font-size: 0.75rem; font-weight: 500;">
                <i class="ti tabler-circle-filled me-1 {{ $statusDot }}" style="font-size: 6px;"></i>{{ $statusLabel }}
              </span>
            </td>

            <!-- Col 7: Actions: กำหนดสิทธิ์ Role (appkml_qms) -->
            <td class="text-center no-print">
              <div class="dropdown">
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow action-dot-btn"
                        data-bs-toggle="dropdown" aria-expanded="false" title="กำหนดสิทธิ์ (Assign Role)"
                        style="width: 32px; height: 32px;">
                  <i class="ti tabler-dots-vertical fs-5 text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 user-role-dropdown" 
                    id="dropdown-menu-{{ $user->id }}"
                    style="min-width: 240px; border-radius: 8px;">
                  
                  <li class="dropdown-header text-uppercase small text-muted py-1 px-3 fw-bold d-flex justify-content-between align-items-center" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <span><i class="ti tabler-shield-lock me-1 text-primary"></i>สิทธิ์ระบบ (SYSTEM ROLE)</span>
                    <span class="badge bg-label-dark font-monospace" style="font-size: 0.65rem;">appkml_qms</span>
                  </li>
                  
                  @foreach($roles as $roleItem)
                    @php
                      $isActive = ($currentRoleSlug === $roleItem->slug);
                    @endphp
                    <li>
                      <a class="dropdown-item py-2 px-3 d-flex align-items-center justify-content-between role-item {{ $isActive ? 'active-role' : '' }}"
                         href="javascript:void(0);" 
                         data-user-id="{{ $user->id }}"
                         data-role-id="{{ $roleItem->id }}"
                         data-role-slug="{{ $roleItem->slug }}"
                         data-role-name="{{ $roleItem->name }}"
                         data-role-color="{{ $roleItem->color }}"
                         data-role-icon="{{ $roleItem->icon }}"
                         onclick="assignRoleAjax({{ $user->id }}, {{ $roleItem->id }}, '{{ $roleItem->name }}', '{{ $roleItem->slug }}', '{{ $roleItem->color }}', '{{ $roleItem->icon }}', this)">
                        
                        <span class="d-flex align-items-center">
                          <span class="badge bg-label-{{ $roleItem->color }} p-1 rounded-circle me-2">
                            <i class="{{ $roleItem->icon }} fs-6"></i>
                          </span>
                          <span class="fw-medium small">{{ $roleItem->name }}</span>
                        </span>

                        <i class="ti tabler-check text-primary role-check {{ $isActive ? '' : 'd-none' }}"></i>
                      </a>
                    </li>
                  @endforeach

                  <li class="dropdown-divider my-1"></li>
                  <li>
                    <a class="dropdown-item py-2 px-3 text-warning fw-semibold d-flex align-items-center justify-content-between"
                       href="{{ route('admin-approvers') }}?q={{ urlencode($user->emp_code ?? $user->name) }}">
                      <span class="d-flex align-items-center">
                        <i class="ti tabler-shield-check me-2 fs-5"></i>
                        <span>จัดการสิทธิ์อนุมัติ (Approval)</span>
                      </span>
                      <i class="ti tabler-arrow-right fs-6"></i>
                    </a>
                  </li>

                </ul>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection

@section('vendor-script')
<!-- DataTables Bootstrap 5 CDN JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
@endsection

@section('page-script')
<script>
let usersTableInstance = null;

$(document).ready(function() {
  // Destroy previous DataTable instance if auto-initialized by layout
  if ($.fn.DataTable && $.fn.DataTable.isDataTable('#usersTable')) {
    $('#usersTable').DataTable().destroy();
  }

  // Initialize DataTable on #usersTable via CDN
  usersTableInstance = $('#usersTable').DataTable({
    responsive: true,
    pageLength: 25,
    lengthMenu: [
      [10, 25, 50, 100, -1],
      ['10 รายการ', '25 รายการ', '50 รายการ', '100 รายการ', 'แสดงทั้งหมด']
    ],
    order: [[0, 'asc']],
    columnDefs: [
      { targets: 0, width: '26%' },
      { targets: 1, width: '22%' },
      { targets: 2, width: '18%' },
      { targets: 3, width: '16%' },
      { targets: 4, width: '10%', className: 'text-center' },
      { targets: 5, width: '8%', className: 'text-center no-print', orderable: false, searchable: false }
    ],
    language: {
      search: "ค้นหาด่วน:",
      searchPlaceholder: "พิมพ์ชื่อ, รหัส, อีเมล...",
      lengthMenu: "แสดง _MENU_",
      info: "แสดงลำดับที่ _START_ ถึง _END_ จากทั้งหมด _TOTAL_ ผู้ใช้งาน (appkum_user)",
      infoEmpty: "ไม่มีข้อมูลผู้ใช้งาน",
      infoFiltered: "(กรองจากทั้งหมด _MAX_ ผู้ใช้งาน)",
      zeroRecords: "ไม่พบข้อมูลผู้ใช้ที่ตรงกับเงื่อนไข",
      emptyTable: "ไม่มีข้อมูลในตาราง",
      paginate: {
        first: '<i class="ti tabler-chevrons-left"></i>',
        previous: '<i class="ti tabler-chevron-left"></i>',
        next: '<i class="ti tabler-chevron-right"></i>',
        last: '<i class="ti tabler-chevrons-right"></i>'
      }
    },
    dom: '<"row mx-2 my-2 align-items-center"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-md-end"f>>t<"row mx-2 my-2 align-items-center"<"col-sm-12 col-md-6 text-muted small"i><"col-sm-12 col-md-6 d-flex justify-content-md-end"p>>'
  });

  // Custom DataTables Filter: Role (appkml_qms), Plan (appkum_user), Status
  $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
    if (settings.nTable.id !== 'usersTable') return true;

    var roleFilter = ($('#filterRole').val() || '').toLowerCase().trim();
    var planFilter = ($('#filterPlan').val() || '').toLowerCase().trim();
    var statusFilter = ($('#filterStatus').val() || '').toLowerCase().trim();

    var rowNode = usersTableInstance.row(dataIndex).node();
    if (!rowNode) return true;

    var row = $(rowNode);
    var rowRole = (row.attr('data-role') || '').toLowerCase();
    var rowPlan = (row.attr('data-plan') || '').toLowerCase();
    var rowStatus = (row.attr('data-status') || '').toLowerCase();

    var matchRole = (!roleFilter || rowRole === roleFilter);
    var matchPlan = (!planFilter || rowPlan.includes(planFilter));
    var matchStatus = (!statusFilter || rowStatus === statusFilter);

    return matchRole && matchPlan && matchStatus;
  });

  // Connect Custom Search Input to DataTables
  $('#userSearchInput').on('keyup input', function() {
    usersTableInstance.search(this.value).draw();
  });

  // Dropdown filter changes trigger DataTables redraw & update badge
  $('#filterRole, #filterPlan, #filterStatus').on('change', function() {
    updateFilterBadge();
    usersTableInstance.draw();
  });

  // Filter collapse chevron rotation
  const filterCollapseEl = document.getElementById('userFilterCollapse');
  const filterChevron = document.getElementById('filterChevron');
  if (filterCollapseEl && filterChevron) {
    filterCollapseEl.addEventListener('show.bs.collapse', function () {
      filterChevron.classList.remove('rotate-180');
    });
    filterCollapseEl.addEventListener('hide.bs.collapse', function () {
      filterChevron.classList.add('rotate-180');
    });
  }
});

// Update Filter Badge Count
function updateFilterBadge() {
  let activeCount = 0;
  if ($('#filterRole').val()) activeCount++;
  if ($('#filterPlan').val()) activeCount++;
  if ($('#filterStatus').val()) activeCount++;

  const badgeEl = document.getElementById('activeFilterBadge');
  if (badgeEl) {
    if (activeCount > 0) {
      badgeEl.innerText = activeCount + ' ตัวกรอง';
      badgeEl.classList.remove('d-none');
    } else {
      badgeEl.classList.add('d-none');
    }
  }
}

// Reset Filters
function resetFilters() {
  $('#filterRole').val('');
  $('#filterPlan').val('');
  $('#filterStatus').val('');
  $('#userSearchInput').val('');
  updateFilterBadge();
  if (usersTableInstance) {
    usersTableInstance.search('').draw();
  }
}

// Assign Role via AJAX to Database: appkml_qms.user_roles
function assignRoleAjax(userId, roleId, roleName, roleSlug, roleColor, roleIcon, element) {
  const row = $(`#user-row-${userId}`);
  const userName = row.find('.user-name-link').text().trim() || 'ผู้ใช้';

  // CSRF token
  const token = '{{ csrf_token() }}';

  // Send AJAX to /admin/users/{id}/assign-role
  $.ajax({
    url: `{{ url('/admin/users') }}/${userId}/assign-role`,
    type: 'POST',
    data: {
      _token: token,
      role_id: roleId
    },
    dataType: 'json',
    beforeSend: function() {
      // Visual feedback loading
      $(`#role-container-${userId}`).css('opacity', '0.5');
    },
    success: function(response) {
      $(`#role-container-${userId}`).css('opacity', '1');

      // 1. Update data-role attribute on row
      row.attr('data-role', roleSlug.toLowerCase());

      // 2. Update Role badge in row
      $(`#role-container-${userId}`).html(`
        <span class="badge bg-label-${roleColor} rounded-pill px-3 py-1.5 d-inline-flex align-items-center">
          <i class="${roleIcon} me-1 fs-6"></i>
          <span class="user-role fw-semibold">${roleName}</span>
        </span>
      `);

      // 3. Update dropdown checkmark and active state
      const menu = $(`#dropdown-menu-${userId}`);
      menu.find('.role-item').removeClass('active-role');
      menu.find('.role-check').addClass('d-none');

      $(element).addClass('active-role');
      $(element).find('.role-check').removeClass('d-none');

      // 4. Show success toast notification
      showRoleToast(`กำหนดสิทธิ์ใน Database <strong>appkml_qms</strong> ให้คุณ <strong>${userName}</strong> เป็น <strong>${roleName}</strong> เรียบร้อยแล้ว`);

      // 5. Redraw DataTables to maintain active filters
      if (usersTableInstance) {
        usersTableInstance.rows().invalidate().draw(false);
      }
    },
    error: function(xhr) {
      $(`#role-container-${userId}`).css('opacity', '1');
      alert('เกิดข้อผิดพลาดในการบันทึกสิทธิ์ กรุณาลองใหม่อีกครั้ง');
    }
  });
}

// Show Toast feedback
function showRoleToast(message) {
  let toastContainer = document.getElementById('roleToastContainer');
  if (!toastContainer) {
    toastContainer = document.createElement('div');
    toastContainer.id = 'roleToastContainer';
    toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
    toastContainer.style.zIndex = '1090';
    document.body.appendChild(toastContainer);
  }

  const toastId = 'toast-' + Date.now();
  const toastHtml = `
    <div id="${toastId}" class="toast align-items-center text-white bg-success border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center py-2 px-3">
          <i class="ti tabler-circle-check fs-5 me-2"></i>
          <span>${message}</span>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  `;
  toastContainer.insertAdjacentHTML('beforeend', toastHtml);

  const toastEl = document.getElementById(toastId);
  const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
  toast.show();
  toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

// Export User Data as CSV
function exportUserData() {
  const rows = document.querySelectorAll('#usersTable tbody tr.user-row');
  let csv = 'EmpCode,User,Email,Role_QMES,Department,Status\n';

  rows.forEach(row => {
    if (row.style.display !== 'none') {
      const name = row.querySelector('.user-name-link')?.innerText.trim() || '';
      const empCode = row.querySelector('.user-handle')?.innerText.trim() || '';
      const email = row.querySelector('.user-email')?.innerText.trim() || '';
      const role = row.querySelector('.user-role')?.innerText.trim() || '';
      const plan = row.querySelector('.user-plan')?.innerText.trim() || '';
      const status = row.dataset.status || '';
      csv += `"${empCode}","${name}","${email}","${role}","${plan}","${status}"\n`;
    }
  });

  const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = `user_qmes_list_${new Date().toISOString().slice(0, 10)}.csv`;
  link.click();
  showRoleToast('ส่งออกข้อมูลผู้ใช้เป็นไฟล์ CSV เรียบร้อยแล้ว');
}
</script>
@endsection
