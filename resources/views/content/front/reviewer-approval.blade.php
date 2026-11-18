@php
  $pageConfigs = ['myLayout' => 'front'];
  $currLocale = app()->getLocale();

  // 1. ดึงและจัดรูปแบบรายการคำขอจริงจากตาราง dar_requests (MySQL)
  $realDarMapped = [];
  if (!empty($allDarRecords) && is_array($allDarRecords)) {
    foreach ($allDarRecords as $dar) {
      $stepNum = $dar['step_number'] ?? 1;
      $stepText = 'Step 1: เจ้าหน้าที่ DI';
      $stepBadgeClass = 'bg-warning text-dark';
      if ($stepNum == 2 || str_contains($dar['current_step'] ?? '', 'Step 2')) {
        $stepText = 'QMR Approval';
        $stepBadgeClass = 'bg-info text-white';
      } elseif ($stepNum == 3 || str_contains($dar['current_step'] ?? '', 'Step 3')) {
        $stepText = 'CEO Approval';
        $stepBadgeClass = 'bg-primary text-white';
      } elseif ($stepNum >= 4 || ($dar['status_type'] ?? '') === 'completed') {
        $stepText = 'อนุมัติแล้ว';
        $stepBadgeClass = 'bg-success text-white';
      }

      $statusVal = 'pending';
      if (($dar['status_type'] ?? '') === 'completed') {
        $statusVal = 'approved';
      } elseif (($dar['status_type'] ?? '') === 'cancelled') {
        $statusVal = 'rejected';
      } elseif (($dar['status_type'] ?? '') === 'returned') {
        $statusVal = 'returned';
      }

      $realDarMapped[] = [
        'backend_id' => $dar['id'],
        'id' => $dar['dar_no'] ?? ('DAR-' . $dar['id']),
        'category' => 'dar',
        'category_label' => ($dar['action_type'] ?? 'ขอขึ้นทะเบียนเอกสารใหม่'),
        'category_badge' => 'primary',
        'title' => ($dar['doc_name'] ?? 'เอกสารขึ้นทะเบียน'),
        'sub_title' => 'รหัส: ' . ($dar['doc_code'] ?? '-') . ' (Rev.' . ($dar['rev_no'] ?? '00') . ') | ' . ($dar['remark'] ?? ''),
        'related_docs' => ($dar['file_name'] ?? 'แบบฟอร์ม DAR และเอกสารแนบ'),
        'requester' => ($dar['requester_name'] ?? 'ผู้ยื่นคำขอ'),
        'dept' => ($dar['department'] ?? 'DCC'),
        'step' => $stepText,
        'step_number' => $stepNum,
        'step_badge' => $stepBadgeClass,
        'date' => ($dar['created_at'] ? (is_string($dar['created_at']) ? $dar['created_at'] : date('d/m/Y', strtotime($dar['created_at']))) : date('d/m/Y')),
        'aging' => 1,
        'aging_color' => 'bg-warning',
        'status' => $statusVal,
        'detail_text' => ($dar['remark'] ?? 'คำขอขึ้นทะเบียนเอกสารตามระบบ'),
        'target_departments' => ($dar['target_departments'] ?? []),
        'doc_code' => ($dar['doc_code'] ?? ''),
        'workflow_history' => ($dar['workflow_history'] ?? []),
      ];
    }
  }

  // 2. ดึงและจัดรูปแบบรายการเครื่องมือวัดจริงจากตาราง calibration_certificates (MySQL)
  $realCalMapped = [];
  if (!empty($allCalibrationRecords) && is_array($allCalibrationRecords)) {
    foreach ($allCalibrationRecords as $cal) {
      $calStatus = $cal['status'] ?? 'active';
      $statusVal = ($calStatus === 'repair' || $calStatus === 'due_soon') ? 'pending' : ($calStatus === 'rejected' ? 'rejected' : 'approved');
      $catLabel = ($calStatus === 'repair' ? 'แจ้งส่งซ่อม' : ($calStatus === 'due_soon' ? 'รอต่ออายุใบรับรอง' : 'ใบรับรองสอบเทียบ'));
      $catBadge = ($calStatus === 'repair' ? 'danger' : ($calStatus === 'due_soon' ? 'warning' : 'info'));
      $stepText = ($calStatus === 'repair' ? 'รออนุมัติส่งซ่อม' : ($calStatus === 'due_soon' ? 'รอทบทวนแผนสอบเทียบ' : 'สอบเทียบแล้ว'));
      $stepBadgeClass = ($calStatus === 'repair' ? 'bg-danger text-white' : ($calStatus === 'due_soon' ? 'bg-warning text-dark' : 'bg-success text-white'));

      $realCalMapped[] = [
        'backend_id' => $cal['id'],
        'id' => $cal['certificate_no'] ?: ('CAL-' . $cal['id']),
        'category' => 'calibration',
        'category_label' => $catLabel,
        'category_badge' => $catBadge,
        'title' => $cal['equipment_name'] ?: 'เครื่องมือวัด',
        'sub_title' => 'รหัส: ' . ($cal['equipment_id'] ?? '-') . ' | S/N: ' . ($cal['serial_number'] ?? '-') . ' | วันหมดอายุ: ' . ($cal['due_date'] ?? '-'),
        'related_docs' => $cal['certificate_file'] ?: (($cal['certificate_no'] ?? 'cert') . '.pdf'),
        'requester' => $cal['recorded_by'] ?: 'เจ้าหน้าที่มาตรวิทยา',
        'dept' => $cal['department'] ?: 'QA',
        'step' => $stepText,
        'step_number' => ($calStatus === 'repair' ? 1 : 2),
        'step_badge' => $stepBadgeClass,
        'date' => !empty($cal['calibration_date']) ? date('d/m/Y', strtotime($cal['calibration_date'])) : date('d/m/Y'),
        'aging' => 1,
        'aging_color' => 'bg-info',
        'status' => $statusVal,
        'detail_text' => $cal['notes'] ?: 'ข้อมูลเครื่องมือวัดและใบรับรองผลการสอบเทียบ',
        'doc_code' => $cal['equipment_id'] ?? '',
      ];
    }
  }

  // 3. ดึงและจัดรูปแบบรายการเอกสารจริงจากตาราง documents (MySQL)
  $realDocMapped = [];
  if (!empty($allDocuments) && is_array($allDocuments)) {
    foreach ($allDocuments as $doc) {
      $docStatus = $doc['status'] ?? 'ขึ้นทะเบียนแล้ว';
      $statusVal = ($docStatus === 'รอประกาศใช้' ? 'pending' : (str_contains($docStatus, 'ยกเลิก') ? 'rejected' : 'approved'));
      $catLabel = ($docStatus === 'รอประกาศใช้' ? 'รอประกาศใช้' : (str_contains($docStatus, 'ยกเลิก') ? 'ยกเลิกแล้ว' : 'เอกสารควบคุม'));
      $catBadge = ($docStatus === 'รอประกาศใช้' ? 'warning' : (str_contains($docStatus, 'ยกเลิก') ? 'danger' : 'success'));
      $stepText = ($docStatus === 'รอประกาศใช้' ? 'QMR Approval' : (str_contains($docStatus, 'ยกเลิก') ? 'ยกเลิกแล้ว' : 'ประกาศบังคับใช้'));
      $stepBadgeClass = ($docStatus === 'รอประกาศใช้' ? 'bg-warning text-dark' : (str_contains($docStatus, 'ยกเลิก') ? 'bg-danger text-white' : 'bg-success text-white'));

      $realDocMapped[] = [
        'backend_id' => $doc['id'],
        'id' => $doc['document_code'] ?: ($doc['code'] ?? ('DOC-' . $doc['id'])),
        'category' => 'related',
        'category_label' => $catLabel,
        'category_badge' => $catBadge,
        'title' => $doc['title'] ?? 'เอกสารควบคุม',
        'sub_title' => 'รหัส: ' . ($doc['code'] ?? '-') . ' (Rev.' . ($doc['rev'] ?? '00') . ') | มาตรฐาน: ' . ($doc['standard'] ?? 'ISO 9001:2026'),
        'related_docs' => $doc['file_name'] ?: (($doc['code'] ?? 'doc') . '.pdf'),
        'requester' => $doc['author'] ?: 'DCC Admin',
        'dept' => $doc['department'] ?: ($doc['dept'] ?: 'DCC'),
        'step' => $stepText,
        'step_number' => ($docStatus === 'รอประกาศใช้' ? 2 : 4),
        'step_badge' => $stepBadgeClass,
        'date' => !empty($doc['effective_date']) ? (is_string($doc['effective_date']) ? $doc['effective_date'] : date('d/m/Y')) : date('d/m/Y'),
        'aging' => 1,
        'aging_color' => 'bg-secondary',
        'status' => $statusVal,
        'detail_text' => $doc['description'] ?: 'เอกสารสารสนเทศและระบบบริหารคุณภาพ',
        'doc_code' => $doc['code'] ?? '',
      ];
    }
  }

  // ผสานข้อมูลจริงทั้งหมดจากฐานข้อมูล MySQL โดยตรง (ไม่มีข้อมูล Mockup ใดๆ ทั้งสิ้น)
  $requestsList = array_merge($realDarMapped, $realCalMapped, $realDocMapped);

  // คำนวณยอดสถิติแบบ Real-time จากฐานข้อมูลจริง
  $countTotal = count($requestsList);
  $countDar = count(array_filter($requestsList, fn($r) => $r['category'] === 'dar'));
  $countCal = count(array_filter($requestsList, fn($r) => $r['category'] === 'calibration'));
  $countRel = count(array_filter($requestsList, fn($r) => $r['category'] === 'related'));

  $countPending = count(array_filter($requestsList, fn($r) => $r['status'] === 'pending'));
  $countApproved = count(array_filter($requestsList, fn($r) => $r['status'] === 'approved'));
  $countReturned = count(array_filter($requestsList, fn($r) => $r['status'] === 'returned'));
  $countRejected = count(array_filter($requestsList, fn($r) => $r['status'] === 'rejected'));
@endphp

@extends('layouts/layoutFront')

@section('title', __('ผู้ทบทวนและอนุมัติ (Reviewer & Approver Center) - QMES'))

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

  body {
    background-color: #f4f5f7;
    color: #212529;
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  /* Header Banner (Corporate Dark Modern) */
  .review-hero-header {
    background-color: #0f172a;
    background-image: 
      linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%);
    background-position: 40px 0, 40px 0, 0 0, 0 0;
    position: relative;
    padding: 2.75rem 0 2.25rem;
    color: #ffffff;
    border-bottom: 3px solid #ff9f43;
  }

  .review-hero-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 85% 20%, rgba(255, 159, 67, 0.18) 0%, transparent 60%);
    pointer-events: none;
  }

  .card-stat-count {
    font-size: 2.15rem;
    font-weight: 700;
    line-height: 1.1;
  }

  /* Stat Summary Filter Cards (Clickable) */
  .stat-filter-card {
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    border: 2px solid transparent !important;
    user-select: none;
    position: relative;
    border-radius: 12px;
  }
  .stat-filter-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(47, 43, 61, 0.12) !important;
  }
  .stat-filter-card:active {
    transform: translateY(-1px);
  }
  .stat-filter-card.active-pending {
    border-color: #ff9f43 !important;
    background-color: #fffaf0 !important;
    box-shadow: 0 4px 18px rgba(255, 159, 67, 0.25) !important;
  }
  .stat-filter-card.active-approved {
    border-color: #28c76f !important;
    background-color: #f7fdf9 !important;
    box-shadow: 0 4px 18px rgba(40, 199, 111, 0.25) !important;
  }
  .stat-filter-card.active-returned {
    border-color: #00cfe8 !important;
    background-color: #f6fdfe !important;
    box-shadow: 0 4px 18px rgba(0, 207, 232, 0.25) !important;
  }
  .stat-filter-card.active-rejected {
    border-color: #ea5455 !important;
    background-color: #fff8f8 !important;
    box-shadow: 0 4px 18px rgba(234, 84, 85, 0.25) !important;
  }
  .stat-filter-card .badge-active-indicator {
    position: absolute;
    top: 8px;
    right: 8px;
    font-size: 0.65rem;
    font-weight: 700;
    display: none;
    padding: 0.2rem 0.45rem;
    border-radius: 20px;
  }
  .stat-filter-card.active-pending .badge-active-indicator,
  .stat-filter-card.active-approved .badge-active-indicator,
  .stat-filter-card.active-returned .badge-active-indicator,
  .stat-filter-card.active-rejected .badge-active-indicator {
    display: inline-flex;
    align-items: center;
  }

  /* Status Tabs */
  .approval-tabs .nav-link {
    font-size: 0.95rem;
    font-weight: 600;
    color: #64748b;
    padding: 0.85rem 1.4rem;
    border: none;
    border-bottom: 3px solid transparent;
    transition: all 0.2s ease;
  }
  .approval-tabs .nav-link:hover {
    color: #0f172a;
    border-bottom-color: #cbd5e1;
  }
  .approval-tabs .nav-link.active {
    color: #7367f0 !important;
    font-weight: 700;
    border-bottom: 3px solid #7367f0;
    background: transparent;
  }

  /* View Switcher Segmented Control */
  .view-switcher-btn {
    background-color: #f8fafc;
    border: 2px solid #e2e8f0 !important;
    transition: all 0.2s ease-in-out;
    text-align: left;
    cursor: pointer;
  }
  .view-switcher-btn .icon-avatar {
    background-color: #e2e8f0;
    color: #64748b;
    width: 44px;
    height: 44px;
    transition: all 0.2s ease;
  }
  .view-switcher-btn:hover {
    background-color: #f1f5f9;
    border-color: #cbd5e1 !important;
    transform: translateY(-2px);
  }
  .view-switcher-btn.active#btnViewApprovals {
    background-color: #fffaf0 !important;
    border-color: #ff9f43 !important;
    box-shadow: 0 4px 16px rgba(255, 159, 67, 0.2) !important;
  }
  .view-switcher-btn.active#btnViewApprovals .icon-avatar {
    background-color: rgba(255, 159, 67, 0.15);
    color: #ff9f43;
  }
  .view-switcher-btn.active#btnViewMyRequests {
    background-color: #f8f7ff !important;
    border-color: #7367f0 !important;
    box-shadow: 0 4px 16px rgba(115, 103, 240, 0.2) !important;
  }
  .view-switcher-btn.active#btnViewMyRequests .icon-avatar {
    background-color: rgba(115, 103, 240, 0.15);
    color: #7367f0;
  }

  /* Workflow & Type Card Styles for Modal */
  .dar-type-card {
    display: block;
    border: 2px solid #e7e7eb;
    border-radius: 12px;
    padding: 1.15rem 1.15rem 1rem;
    background: #ffffff;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    user-select: none;
    height: 100%;
  }
  .dar-type-card .icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
  }
  .dar-type-card .check-circle {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 2px solid #dbdade;
    display: flex;
    align-items: center;
    justify-content: center;
    color: transparent;
    font-size: 0.75rem;
    font-weight: bold;
    transition: all 0.2s ease;
  }
  .dar-type-card.card-selected-new {
    border-color: #7367f0 !important;
    background: linear-gradient(180deg, rgba(115, 103, 240, 0.03) 0%, #ffffff 100%);
    box-shadow: 0 4px 18px rgba(115, 103, 240, 0.14);
  }
  .dar-type-card.card-selected-new .check-circle {
    background-color: #7367f0;
    border-color: #7367f0;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(115, 103, 240, 0.4);
  }
  .dar-type-card.card-selected-revise {
    border-color: #ff9f43 !important;
    background: linear-gradient(180deg, rgba(255, 159, 67, 0.04) 0%, #ffffff 100%);
    box-shadow: 0 4px 18px rgba(255, 159, 67, 0.14);
  }
  .dar-type-card.card-selected-revise .check-circle {
    background-color: #ff9f43;
    border-color: #ff9f43;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(255, 159, 67, 0.4);
  }
  .dar-type-card.card-selected-cancel {
    border-color: #ea5455 !important;
    background: linear-gradient(180deg, rgba(234, 84, 85, 0.04) 0%, #ffffff 100%);
    box-shadow: 0 4px 18px rgba(234, 84, 85, 0.14);
  }
  .dar-type-card.card-selected-cancel .check-circle {
    background-color: #ea5455;
    border-color: #ea5455;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(234, 84, 85, 0.4);
  }

  /* Workflow Timeline Styles */
  .workflow-timeline {
    position: relative;
    padding-left: 1.5rem;
    list-style: none;
    margin: 0;
  }
  .workflow-timeline::before {
    content: "";
    position: absolute;
    top: 6px;
    bottom: 6px;
    left: 7px;
    width: 2px;
    background-color: #e7e7eb;
  }
  .workflow-item {
    position: relative;
    padding-bottom: 1.6rem;
  }
  .workflow-item:last-child {
    padding-bottom: 0.5rem;
  }
  .workflow-point {
    position: absolute;
    left: -1.5rem;
    top: 4px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background-color: #ffffff;
    border: 3px solid #b9b9c3;
    z-index: 2;
  }
  .workflow-item.step-done .workflow-point {
    border-color: #28c76f;
    background-color: #28c76f;
    box-shadow: 0 0 0 3px rgba(40, 199, 111, 0.2);
  }
  .workflow-item.step-active .workflow-point {
    border-color: #ff9f43;
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(255, 159, 67, 0.3);
  }
  .workflow-content h6 {
    font-size: 0.88rem;
    margin-bottom: 0.2rem;
  }
  .workflow-content small {
    font-size: 0.78rem;
    color: #a5a3ae;
    display: block;
    line-height: 1.35;
  }

  .step-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 600;
  }
  .step-pill.step-1 { background-color: #fff3e0; color: #e65100; border: 1px solid #ffe0b2; }
  .step-pill.step-2 { background-color: #e3f2fd; color: #0d47a1; border: 1px solid #bbdefb; }
  .step-pill.step-3 { background-color: #f3e5f5; color: #4a148c; border: 1px solid #e1bee7; }
  .step-pill.step-finish { background-color: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; }

  .pulse-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #f59e0b;
    display: inline-block;
    margin-right: 6px;
    box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
    animation: pulse-orange 1.5s infinite;
  }
  @keyframes pulse-orange {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
  }

  /* Category Filter Pills */
  .category-pill-btn {
    border-radius: 20px;
    padding: 0.4rem 1.05rem;
    font-size: 0.83rem;
    font-weight: 600;
    transition: all 0.15s ease-in-out;
  }

  /* Aging Badge */
  .aging-badge {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.78rem;
    border-radius: 50%;
  }

  /* View Action Button */
  .btn-action-view {
    background-color: #7367f0;
    border-color: #7367f0;
    color: #ffffff !important;
    padding: 0.38rem 0.9rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.83rem;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 2px 6px rgba(115, 103, 240, 0.28);
    transition: all 0.2s ease;
  }
  .btn-action-view:hover {
    background-color: #5e50ee;
    border-color: #5e50ee;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(115, 103, 240, 0.38);
  }

  /* Table Custom Style */
  .approval-table th {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background-color: #f8fafc;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
    padding: 0.85rem 0.75rem;
    white-space: nowrap;
  }
  .approval-table td {
    vertical-align: middle;
    font-size: 0.86rem;
    padding: 0.85rem 0.75rem;
  }
  .approval-table tbody tr:hover {
    background-color: #f8fafc;
  }
  .approval-table th:first-child,
  .approval-table td:first-child {
    padding-left: 1.25rem !important;
  }
  .approval-table th:last-child,
  .approval-table td:last-child {
    padding-right: 1.25rem !important;
  }

  /* Sticky Action Column so it is ALWAYS visible without horizontal scrolling */
  .approval-table th.col-sticky-action,
  .approval-table td.col-sticky-action {
    position: sticky;
    right: 0;
    z-index: 5;
    background-color: #ffffff;
    box-shadow: -4px 0 10px rgba(0, 0, 0, 0.05);
  }
  .approval-table th.col-sticky-action {
    background-color: #f8fafc;
    z-index: 6;
  }
  .approval-table tbody tr:hover td.col-sticky-action {
    background-color: #f8fafc;
  }

  /* Sleek Scrollbar for Responsive Table */
  .table-responsive::-webkit-scrollbar {
    height: 6px;
  }
  .table-responsive::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
  }
  .table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
  }
  .table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }

  /* Hero Header Buttons Responsive */
  .hero-top-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem;
  }

  .hero-top-actions .btn {
    white-space: nowrap !important;
    font-size: 0.82rem;
    padding: 0.45rem 0.85rem;
    border-radius: 6px;
  }

  /* Mobile Enhancements (< 768px & < 576px) */
  @media (max-width: 767.98px) {
    .review-hero-header {
      padding: 1.5rem 0 1.25rem !important;
    }

    .hero-top-actions {
      margin-bottom: 1.25rem;
    }

    .hero-title-main {
      font-size: 1.35rem !important;
      line-height: 1.35 !important;
    }

    .hero-counter-box {
      width: 100% !important;
      display: flex !important;
      flex-direction: row !important;
      justify-content: space-between !important;
      align-items: center !important;
      padding: 0.75rem 1rem !important;
      margin-top: 1rem !important;
      background: rgba(15, 23, 42, 0.8) !important;
    }
  }

  @media (max-width: 575.98px) {
    .hero-top-actions {
      width: 100%;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.5rem;
      margin-top: 0.75rem;
      margin-bottom: 1.5rem !important;
    }

    .hero-top-actions .btn-main-action {
      grid-column: 1 / -1;
      padding: 0.6rem 1rem !important;
      font-size: 0.88rem !important;
      justify-content: center;
    }

    .hero-top-actions .btn-sub-action {
      justify-content: center;
      padding: 0.45rem 0.5rem !important;
      font-size: 0.78rem !important;
    }

    .hero-title-main {
      font-size: 1.25rem !important;
    }
  }

  .review-hero-header .badge {
    white-space: normal !important;
    max-width: 100%;
    line-height: 1.35;
    word-break: break-word;
    text-align: left;
  }
</style>
@endsection

@section('content')

<!-- 1. Hero Header Banner (Frontend Style) -->
<header class="review-hero-header">
  <div class="container-fluid px-3 px-md-4 px-xl-5 position-relative">
    
    <!-- Breadcrumb & Navigation Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent;">
          <li class="breadcrumb-item">
            <a href="{{ url('/') }}" class="text-white-50 text-decoration-none">
              <i class="ti tabler-home me-1"></i>{{ __('หน้าหลัก') }}
            </a>
          </li>
          <li class="breadcrumb-item active text-warning fw-semibold" id="heroBreadcrumbTitle" aria-current="page">
            {{ __('ศูนย์คำขอและอนุมัติ (Request & Approval Center)') }}
          </li>
        </ol>
      </nav>
      
      <div class="hero-top-actions">
        <a href="{{ route('front-dar-registration') }}" class="btn btn-sm btn-warning text-dark fw-bold shadow-sm d-inline-flex align-items-center btn-main-action">
          <i class="ti tabler-file-plus me-1"></i>{{ __('ขอดำเนินการขึ้นทะเบียน') }}
        </a>
        <a href="{{ route('front-registered-documents') }}" class="btn btn-sm bg-white text-dark fw-semibold shadow-sm d-inline-flex align-items-center btn-sub-action">
          <i class="ti tabler-list me-1 text-primary"></i>{{ __('คลังเอกสาร Master List') }}
        </a>
        <a href="{{ url('/') }}" class="btn btn-sm text-white d-inline-flex align-items-center btn-sub-action" style="background: rgba(255, 255, 255, 0.15);">
          <i class="ti tabler-arrow-left me-1"></i>{{ __('กลับหน้าหลัก') }}
        </a>
      </div>
    </div>

    <!-- Header Title & Badges -->
    <div class="row align-items-center">
      <div class="col-lg-9">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap mt-2 mt-md-0" style="row-gap: 0.5rem; column-gap: 0.5rem;">
          <span class="badge bg-warning text-dark px-2_5 py-1 fw-bold fs-7">
            <i class="ti tabler-layers-intersect me-1"></i>{{ __('Request & Approval Center') }}
          </span>
          <span class="text-white-50 d-none d-sm-inline">|</span>
          <span class="badge bg-dark text-light border border-secondary px-2 py-1">ISO 9001:2026 &amp; ISO 27001</span>
          <span class="badge bg-primary px-2 py-1 text-wrap d-inline-flex align-items-center" style="max-width: 100%;">
            <i class="ti tabler-shield-check me-1 flex-shrink-0"></i>
            <span>
              <span class="d-none d-sm-inline">{{ __('ระบบงานสารสนเทศและบริหารคุณภาพ QMES') }}</span>
              <span class="d-inline d-sm-none">{{ __('ระบบควบคุม QMES') }}</span>
            </span>
          </span>
        </div>
        <h2 class="fw-bold text-white mb-2 hero-title-main" id="heroMainTitle" style="letter-spacing: -0.5px;">
          {{ __('ศูนย์คำขอและอนุมัติเอกสาร (Request & Approval Center)') }}
        </h2>
        <p class="text-white-50 mb-0 fs-6" id="heroMainDesc">
          {{ __('ระบบศูนย์กลางสำหรับติดตามคำขอขึ้นทะเบียนเอกสาร (DAR Tracking) และศูนย์พิจารณาทบทวนลงนามอนุมัติ (Reviewer & Approver Center) ครบวงจร') }}
        </p>
      </div>

      <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
        <div class="hero-counter-box d-inline-flex flex-column align-items-lg-end bg-dark bg-opacity-50 border border-secondary border-opacity-50 rounded-3 p-3 text-start text-lg-end">
          <div>
            <span class="text-white-50 small mb-1 d-block" id="heroCounterLabel">{{ __('รายการรอการพิจารณาทั้งหมด') }}</span>
            <span class="text-success small fw-medium"><i class="ti tabler-shield-check me-1"></i><span id="heroCounterSub">{{ __('พร้อมให้ตรวจสอบ') }}</span></span>
          </div>
          <span class="text-warning fw-bold fs-3 mb-0" id="heroCounterNumber">{{ $countPending }} <span class="fs-6 text-white-50 fw-normal">{{ __('รายการ') }}</span></span>
        </div>
      </div>
    </div>

  </div>
</header>

<div class="container-fluid px-3 px-md-4 px-xl-5 py-4">

  {{-- 1. View Mode Switcher (สลับ 2 โหมด: รอฉันอนุมัติ vs คำขอของฉัน) --}}
  <div class="card mb-4 border-0 shadow-sm bg-white overflow-hidden">
    <div class="card-body p-2 p-md-3">
      <div class="row g-2">
        <div class="col-12 col-md-6">
          <button type="button" 
                  class="btn w-100 py-3 px-3 d-flex align-items-center justify-content-between rounded-3 view-switcher-btn active" 
                  id="btnViewApprovals" 
                  onclick="switchMainView('approvals')">
            <div class="d-flex align-items-center gap-3">
              <div class="avatar avatar-md rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 icon-avatar">
                <i class="ti tabler-clipboard-check fs-2"></i>
              </div>
              <div>
                <div class="fw-bold fs-6 mb-0 text-dark">รายการรอฉันพิจารณา / อนุมัติ</div>
                <small class="text-muted">สำหรับ Reviewer &amp; Approver พิจารณาและลงนามอนุมัติ</small>
              </div>
            </div>
            <span class="badge bg-warning text-dark fs-6 px-3 py-1.5 fw-bold rounded-pill" id="badgeViewApprovals">{{ $countPending }}</span>
          </button>
        </div>
        <div class="col-12 col-md-6">
          <button type="button" 
                  class="btn w-100 py-3 px-3 d-flex align-items-center justify-content-between rounded-3 view-switcher-btn" 
                  id="btnViewMyRequests" 
                  onclick="switchMainView('my-requests')">
            <div class="d-flex align-items-center gap-3">
              <div class="avatar avatar-md rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 icon-avatar">
                <i class="ti tabler-user-check fs-2"></i>
              </div>
              <div>
                <div class="fw-bold fs-6 mb-0 text-dark">ติดตามคำขอของฉัน (My Requests)</div>
                <small class="text-muted">แสดงเฉพาะคำขอที่คุณเป็นผู้ยื่น ({{ $filterUserName ?? 'กิตติพัฒน์ มานุช' }})</small>
              </div>
            </div>
            <span class="badge bg-primary text-white fs-6 px-3 py-1.5 fw-bold rounded-pill">{{ count($myRequests ?? []) }}</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- ======================================================== --}}
  {{-- SECTION 1: รายการรอฉันพิจารณา / อนุมัติ (Approvals Mode)  --}}
  {{-- ======================================================== --}}
  <div id="viewApprovalsSection">

  {{-- 1. Summary Cards (คลิกเพื่อดูและกรองข้อมูลได้ทันที) --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="card stat-filter-card active-pending h-100 shadow-sm bg-white" 
           data-status="pending" 
           onclick="selectStatus('pending')" 
           onkeydown="if(event.key==='Enter'||event.key===' ') selectStatus('pending')"
           role="button" 
           tabindex="0" 
           title="คลิกเพื่อดูรายการรออนุมัติ (Pending)">
        <span class="badge bg-warning text-dark badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
        <div class="card-body text-center py-4">
          <div class="card-stat-count text-warning mb-1" id="statCountPending">{{ $countPending }}</div>
          <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">รออนุมัติ (Pending)</p>
          <small class="text-muted" style="font-size: 0.74rem;">DAR, เครื่องมือวัด &amp; เอกสารที่เกี่ยวข้อง</small>
        </div>
      </div>
    </div>
    {{-- 1.2 ส่งกลับแก้ไข (Returned) --}}
    <div class="col-6 col-md-3">
      <div class="card stat-filter-card h-100 shadow-sm bg-white" 
           data-status="returned" 
           onclick="selectStatus('returned')" 
           onkeydown="if(event.key==='Enter'||event.key===' ') selectStatus('returned')"
           role="button" 
           tabindex="0" 
           title="คลิกเพื่อดูรายการส่งกลับแก้ไข (Returned)">
        <span class="badge bg-info text-white badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
        <div class="card-body text-center py-4">
          <div class="card-stat-count text-info mb-1" id="statCountReturned">{{ $countReturned }}</div>
          <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">ส่งกลับแก้ไข (Returned)</p>
          <small class="text-muted" style="font-size: 0.74rem;">อยู่ระหว่างรอผู้ขอนำกลับไปแก้ไข</small>
        </div>
      </div>
    </div>
    {{-- 1.3 อนุมัติแล้ว (Approved) --}}
    <div class="col-6 col-md-3">
      <div class="card stat-filter-card h-100 shadow-sm bg-white" 
           data-status="approved" 
           onclick="selectStatus('approved')" 
           onkeydown="if(event.key==='Enter'||event.key===' ') selectStatus('approved')"
           role="button" 
           tabindex="0" 
           title="คลิกเพื่อดูรายการอนุมัติแล้ว (Approved)">
        <span class="badge bg-success text-white badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
        <div class="card-body text-center py-4">
          <div class="card-stat-count text-success mb-1" id="statCountApproved">{{ $countApproved }}</div>
          <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">อนุมัติแล้ว (Approved)</p>
          <small class="text-muted" style="font-size: 0.74rem;">ผ่านการอนุมัติและประกาศใช้แล้ว</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-filter-card h-100 shadow-sm bg-white" 
           data-status="rejected" 
           onclick="selectStatus('rejected')" 
           onkeydown="if(event.key==='Enter'||event.key===' ') selectStatus('rejected')"
           role="button" 
           tabindex="0" 
           title="คลิกเพื่อดูรายการ Reject (ปฏิเสธ)">
        <span class="badge bg-danger text-white badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
        <div class="card-body text-center py-4">
          <div class="card-stat-count text-danger mb-1" id="statCountRejected">{{ $countRejected }}</div>
          <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">Reject (ปฏิเสธ)</p>
          <small class="text-muted" style="font-size: 0.74rem;">ไม่อนุมัติ / ยกเลิกคำขอ</small>
        </div>
      </div>
    </div>
  </div>


  {{-- 3. Category Filter Buttons: รวม 3 กลุ่มข้อมูลตามความต้องการของผู้ใช้ --}}
  <div class="card mb-3 border-0 shadow-sm bg-white">
    <div class="card-body py-2 px-3">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <span class="text-muted small fw-bold me-1"><i class="ti tabler-category me-1"></i>หมวดหมู่คำขอ:</span>
          <button type="button" class="btn btn-sm btn-primary category-pill-btn active" id="btnCatAll" onclick="filterByCategory('all')">
            <i class="ti tabler-layers-intersect me-1"></i>ทั้งหมด ({{ $countTotal }})
          </button>
          <button type="button" class="btn btn-sm btn-outline-primary category-pill-btn" id="btnCatDar" onclick="filterByCategory('dar')">
            <i class="ti tabler-file-certificate me-1"></i>การขึ้นทะเบียนเอกสาร (DAR) ({{ $countDar }})
          </button>
          <button type="button" class="btn btn-sm btn-outline-warning category-pill-btn text-dark" id="btnCatCal" onclick="filterByCategory('calibration')">
            <i class="ti tabler-tool me-1 text-warning"></i>ข้อมูลเครื่องมือวัด ({{ $countCal }})
          </button>
          <button type="button" class="btn btn-sm btn-outline-info category-pill-btn" id="btnCatRel" onclick="filterByCategory('related')">
            <i class="ti tabler-paperclip me-1"></i>เอกสารที่เกี่ยวข้อง ({{ $countRel }})
          </button>
        </div>
        <div class="small text-muted">
          แสดงรายการ <span id="lblDisplayStatus" class="badge bg-warning text-dark ms-1">รออนุมัติ</span>: <strong class="text-primary ms-1" id="lblDisplayCount">{{ $countPending }}</strong> รายการ
        </div>
      </div>
    </div>
  </div>

  {{-- 4. Search & Filter Bar (ตามรูปที่ 2) --}}
  <div class="card mb-4 border-0 shadow-sm bg-white">
    <div class="card-body p-3">
      <div class="row g-3">
        <div class="col-lg-4 col-md-4 col-12">
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="ti tabler-search"></i></span>
            <input type="text" id="searchInput" class="form-control border-start-0" placeholder="ค้นหา DAR Number, เลขที่คำขอ, ชื่อเอกสาร/เครื่องมือวัด...">
          </div>
        </div>
        <div class="col-lg-3 col-md-3 col-6">
          <select class="form-select" id="stepSelect" onchange="applyAllFilters()">
            <option value="">ทุก Workflow Step</option>
            <option value="HA Review">HA Review</option>
            <option value="QMR Approval">QMR Approval</option>
            <option value="CEO Approval">CEO Approval</option>
            <option value="Controller Review">Controller Review (ผู้ควบคุม)</option>
          </select>
        </div>
        <div class="col-lg-2 col-md-2 col-6">
          <select class="form-select" id="deptSelect" onchange="applyAllFilters()">
            <option value="">ทุกแผนก</option>
            <option value="QA/QC">QA/QC</option>
            <option value="QC Production">QC Production</option>
            <option value="Production">Production</option>
            <option value="Engineering">Engineering</option>
            <option value="Maintenance">Maintenance</option>
            <option value="Electrical">Electrical</option>
            <option value="Tooling">Tooling</option>
            <option value="IT">IT</option>
            <option value="LPS">LPS</option>
          </select>
        </div>
        <div class="col-lg-3 col-md-3 col-12 d-flex gap-2">
          <button type="button" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center" onclick="applyAllFilters()">
            <i class="ti tabler-search me-1"></i>ค้นหา
          </button>
          <button type="button" class="btn btn-outline-secondary px-3" onclick="resetAllFilters()" title="ล้างตัวกรอง">
            Reset
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- 5. Approval List Table (ตามรูปที่ 2 พร้อมข้อมูล 3 ชุด: DAR, เครื่องมือวัด, เอกสารที่เกี่ยวข้อง) --}}
  <div class="card border-0 shadow-sm bg-white">
    
    {{-- Table Header Controls (แสดง 10 รายการ & ช่องค้นหาด่วนตามรูปที่ 2) --}}
    <div class="card-header bg-white border-bottom px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <span class="text-muted small">แสดง</span>
        <select class="form-select form-select-sm" style="width: 75px;">
          <option value="10" selected>10</option>
          <option value="25">25</option>
          <option value="50">50</option>
        </select>
        <span class="text-muted small">รายการ</span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <input type="text" class="form-control form-control-sm" id="tableQuickSearch" placeholder="ค้นหาข้อมูลในตาราง..." style="width: 220px;" oninput="document.getElementById('searchInput').value = this.value; applyAllFilters();">
      </div>
    </div>

    <div class="table-responsive">
      <table class="table approval-table table-hover mb-0 align-middle" id="approvalMainTable">
        <thead>
          <tr>
            <th style="width: 125px; min-width: 115px; padding-left: 1.25rem;">DAR / REQUEST NO</th>
            <th style="width: 115px; min-width: 100px;">หมวดหมู่</th>
            <th style="min-width: 220px;">ชื่อเอกสาร / รายการเครื่องมือวัด</th>
            <th style="min-width: 160px; max-width: 210px;">เอกสารที่เกี่ยวข้อง (Related Ref.)</th>
            <th style="width: 115px; min-width: 100px;">ผู้ขอ</th>
            <th style="width: 75px; min-width: 70px;" class="text-center">แผนก</th>
            <th class="text-center" style="width: 125px; min-width: 115px;">STEP ปัจจุบัน</th>
            <th class="text-center" style="width: 90px; min-width: 85px;">วันที่ขอ</th>
            <th class="text-center" style="width: 75px; min-width: 70px;">AGING (วัน)</th>
            <th class="text-center col-sticky-action" style="width: 260px; min-width: 250px; padding-right: 1.25rem;">ACTION</th>
          </tr>
        </thead>
        <tbody id="approvalTableBody">

          @foreach($requestsList as $row)
            @php
              $jsonRow = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
            @endphp
            <tr class="approval-row-item" 
                data-id="{{ $row['id'] }}" 
                data-cat="{{ $row['category'] }}" 
                data-step="{{ $row['step'] }}" 
                data-dept="{{ $row['dept'] }}" 
                data-status="{{ $row['status'] }}"
                data-search="{{ strtolower($row['id'] . ' ' . $row['title'] . ' ' . $row['sub_title'] . ' ' . $row['related_docs'] . ' ' . $row['requester'] . ' ' . $row['dept'] . ' ' . $row['step']) }}">
              
              {{-- Col 1: DAR / Request No --}}
              <td style="padding-left: 1.25rem;">
                <a href="javascript:void(0);" onclick="openApprovalModal({{ $jsonRow }})" class="fw-bold font-monospace text-primary text-decoration-none">
                  {{ $row['id'] }}
                </a>
              </td>

              {{-- Col 2: Category Badge --}}
              <td>
                <span class="badge bg-label-{{ $row['category_badge'] }} font-monospace" style="font-size: 0.76rem;">
                  {{ $row['category_label'] }}
                </span>
              </td>

              {{-- Col 3: Title & Specs --}}
              <td>
                <div class="fw-bold text-dark mb-0.5" style="font-size: 0.88rem;">{{ $row['title'] }}</div>
                <div class="text-muted small" style="font-size: 0.77rem;">{{ $row['sub_title'] }}</div>
              </td>

              {{-- Col 4: Related Docs --}}
              <td>
                <div class="d-flex align-items-center gap-1 text-dark small">
                  <i class="ti tabler-paperclip text-info fs-6 flex-shrink-0"></i>
                  <span class="text-truncate" style="max-width: 200px;" title="{{ $row['related_docs'] }}">{{ $row['related_docs'] }}</span>
                </div>
              </td>

              {{-- Col 5: Requester --}}
              <td>
                <span class="text-dark fw-medium">{{ $row['requester'] }}</span>
              </td>

              {{-- Col 6: Dept --}}
              <td class="text-center">
                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.74rem;">{{ $row['dept'] }}</span>
              </td>

              {{-- Col 7: Current Step --}}
              <td class="text-center">
                @if($row['status'] === 'approved')
                  <span class="badge bg-label-success px-2 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว
                  </span>
                @elseif($row['status'] === 'returned')
                  <span class="badge bg-label-info px-2 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข
                  </span>
                @elseif($row['status'] === 'rejected')
                  <span class="badge bg-label-danger px-2 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-x me-1"></i>Reject ปฏิเสธ
                  </span>
                @else
                  <span class="badge {{ $row['step_badge'] }} px-2 py-1" style="font-size: 0.78rem;">
                    {{ $row['step'] }}
                  </span>
                @endif
              </td>

              {{-- Col 8: Date --}}
              <td class="text-center small text-muted">
                {{ $row['date'] }}
              </td>

              {{-- Col 9: Aging --}}
              <td class="text-center">
                @if($row['status'] === 'approved')
                  <span class="badge bg-label-success" style="font-size: 0.74rem;">เสร็จสิ้น</span>
                @elseif($row['status'] === 'rejected')
                  <span class="badge bg-label-secondary" style="font-size: 0.74rem;">สิ้นสุด</span>
                @else
                  <span class="aging-badge {{ $row['aging_color'] }} text-white shadow-xs">
                    {{ $row['aging'] }}
                  </span>
                @endif
              </td>

              {{-- Col 10: Action (อนุมัติ, ยกเลิก และดูรายละเอียด แบบ Sticky Always Visible) --}}
              @php
                $stepLower = strtolower($row['step'] ?? '');
                $isStep2 = str_contains($stepLower, 'qmr') || str_contains($stepLower, 'step 2') || str_contains($stepLower, 'step2') || (($row['step_number'] ?? null) == 2);
                $isStep3 = str_contains($stepLower, 'ceo') || str_contains($stepLower, 'step 3') || str_contains($stepLower, 'step3') || (($row['step_number'] ?? null) == 3);
              @endphp
              <td class="text-center col-sticky-action" style="width: 260px; min-width: 250px; padding-right: 1.25rem;">
                <div class="d-inline-flex align-items-center flex-nowrap justify-content-center text-nowrap" style="gap: 6px !important;">
                  <!-- Eye Button: View Details Modal -->
                  <button type="button" class="btn btn-sm btn-icon btn-outline-secondary rounded-2 shadow-2xs" onclick="openApprovalModal({{ $jsonRow }})" title="ตรวจสอบรายละเอียด" style="width: 30px; height: 30px; padding: 0;">
                    <i class="ti tabler-eye fs-6"></i>
                  </button>

                  @if($row['status'] === 'pending')
                    <!-- Cancel / Reject Button -->
                    <button type="button" class="btn btn-sm btn-danger px-2 py-1 text-white shadow-2xs rounded-2 fw-medium text-nowrap d-inline-flex align-items-center gap-1" 
                      onclick="quickReject({{ $jsonRow }})" 
                      title="ยกเลิก / ปฏิเสธคำขอ" style="font-size: 0.78rem;">
                      <i class="ti tabler-x" style="font-size: 0.8rem;"></i>
                      <span>ยกเลิก</span>
                    </button>

                    @if($isStep2)
                      <!-- STEP 2: QMR ตรวจสอบก่อนส่งข้อมูลใน STEP 3 หรือกดยกเลิกได้ -->
                      <button type="button" class="btn btn-sm btn-info px-2 py-1 text-white shadow-2xs rounded-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1" 
                        onclick="quickApprove({{ $jsonRow }}, 'step2')" 
                        title="เจ้าหน้าที่ QMR ตรวจสอบความถูกต้องและอนุมัติส่ง STEP 3" style="font-size: 0.78rem;">
                        <i class="ti tabler-check" style="font-size: 0.8rem;"></i>
                        <span>อนุมัติส่ง Step 3</span>
                      </button>
                    @elseif($isStep3)
                      <!-- STEP 3: CEO ทำการกดอนุมัติเอกสาร และส่งอีเมลแจ้งเตือนทุกหน่วยงาน -->
                      <button type="button" class="btn btn-sm btn-success px-2 py-1 text-white shadow-2xs rounded-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1" 
                        onclick="quickApprove({{ $jsonRow }}, 'step3')" 
                        title="CEO ลงนามอนุมัติเอกสาร &amp; ส่งอีเมลแจ้งเตือนหน่วยงาน" style="font-size: 0.78rem;">
                        <i class="ti tabler-circle-check" style="font-size: 0.8rem;"></i>
                        <span>CEO อนุมัติ &amp; ส่งเมล</span>
                      </button>
                    @else
                      <!-- General Approve -->
                      <button type="button" class="btn btn-sm btn-success px-2.5 py-1 text-white shadow-2xs rounded-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1" 
                        onclick="quickApprove({{ $jsonRow }}, 'general')" 
                        title="อนุมัติและส่งต่อไปยังขั้นตอนถัดไป" style="font-size: 0.78rem;">
                        <i class="ti tabler-check" style="font-size: 0.8rem;"></i>
                        <span>อนุมัติ</span>
                      </button>
                    @endif
                  @elseif($row['status'] === 'approved')
                    <span class="badge bg-label-success py-1 px-2.5" style="font-size: 0.76rem;"><i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว</span>
                  @elseif($row['status'] === 'returned')
                    <span class="badge bg-label-warning py-1 px-2.5" style="font-size: 0.76rem;"><i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข</span>
                  @elseif($row['status'] === 'rejected')
                    <span class="badge bg-label-danger py-1 px-2.5" style="font-size: 0.76rem;"><i class="ti tabler-x me-1"></i>ยกเลิกแล้ว</span>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach

        </tbody>
      </table>

      {{-- Empty State --}}
      <div id="tableNoDataState" class="text-center py-5 d-none">
        <div class="avatar avatar-lg bg-label-secondary mx-auto mb-2 rounded-circle p-2">
          <i class="ti tabler-search-off fs-2 text-muted"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">ไม่พบรายการที่ตรงกับเงื่อนไขการค้นหา</h6>
        <p class="text-muted small mb-3">ลองปรับคำค้นหา หรือเลือกหมวดหมู่อื่นเพื่อดูรายการรออนุมัติ</p>
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="resetAllFilters()">
          <i class="ti tabler-refresh me-1"></i>รีเซ็ตตัวกรองทั้งหมด
        </button>
      </div>

    </div>

    {{-- Card Footer Pagination (ตามรูปที่ 2) --}}
    <div class="card-footer bg-white border-top px-4 d-flex flex-wrap justify-content-between align-items-center py-3">
      <span class="text-muted small" id="footerShowingInfo">แสดง 1–{{ $countPending }} จาก {{ $countTotal }} รายการ</span>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <li class="page-item disabled"><a class="page-link" href="javascript:void(0);">«</a></li>
          <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
          <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
          <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
          <li class="page-item"><a class="page-link" href="javascript:void(0);">»</a></li>
        </ul>
      </nav>
    </div>
  </div>
  </div> <!-- /#viewApprovalsSection -->

  {{-- ======================================================== --}}
  {{-- SECTION 2: ติดตามคำขอของฉัน (My DAR Tracking Mode)      --}}
  {{-- ======================================================== --}}
  <div id="viewMyRequestsSection" style="display: none;">

    {{-- 1. Summary Cards for My Requests (สไตล์การ์ด 4 ใบสวยงามเหมือนกัน) --}}
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="card stat-filter-card active-pending h-100 shadow-sm bg-white" 
             data-my-status="in-progress" 
             onclick="selectMyStatus('in-progress')" 
             role="button" 
             tabindex="0" 
             title="คลิกเพื่อดูคำขอที่กำลังดำเนินการ">
          <span class="badge bg-warning text-dark badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
          <div class="card-body text-center py-4">
            <div class="card-stat-count text-warning mb-1">{{ $myStats['new'] ?? 1 }}</div>
            <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">รอพิจารณา / กำลังทำ</p>
            <small class="text-muted" style="font-size: 0.74rem;">อยู่ระหว่างตรวจสอบและพิจารณา</small>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-filter-card h-100 shadow-sm bg-white" 
             data-my-status="returned" 
             onclick="selectMyStatus('returned')" 
             role="button" 
             tabindex="0" 
             title="คลิกเพื่อดูคำขอที่ส่งกลับแก้ไข">
          <span class="badge bg-info text-white badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
          <div class="card-body text-center py-4">
            <div class="card-stat-count text-info mb-1">0</div>
            <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">ส่งกลับแก้ไข (Returned)</p>
            <small class="text-muted" style="font-size: 0.74rem;">รอนำกลับไปแก้ไขเพิ่มเติม</small>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-filter-card h-100 shadow-sm bg-white" 
             data-my-status="completed" 
             onclick="selectMyStatus('completed')" 
             role="button" 
             tabindex="0" 
             title="คลิกเพื่อดูคำขอที่อนุมัติแล้ว">
          <span class="badge bg-success text-white badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
          <div class="card-body text-center py-4">
            <div class="card-stat-count text-success mb-1">{{ $myStats['completed'] ?? 1 }}</div>
            <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">อนุมัติแล้วเสร็จ (Completed)</p>
            <small class="text-muted" style="font-size: 0.74rem;">ประกาศใช้ใน Master List เรียบร้อย</small>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-filter-card h-100 shadow-sm bg-white" 
             data-my-status="rejected" 
             onclick="selectMyStatus('rejected')" 
             role="button" 
             tabindex="0" 
             title="คลิกเพื่อดูคำขอที่ปฏิเสธ">
          <span class="badge bg-danger text-white badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
          <div class="card-body text-center py-4">
            <div class="card-stat-count text-danger mb-1">0</div>
            <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">Reject (ปฏิเสธ)</p>
            <small class="text-muted" style="font-size: 0.74rem;">ไม่อนุมัติ / ยกเลิกคำขอ</small>
          </div>
        </div>
      </div>
    </div>

    {{-- 2. Category Filter Pills for My Requests --}}
    <div class="card mb-3 border-0 shadow-sm bg-white">
      <div class="card-body py-2 px-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="text-muted small fw-bold me-1"><i class="ti tabler-category me-1"></i>ประเภทคำขอ:</span>
            <button type="button" class="btn btn-sm btn-primary category-pill-btn active" id="btnMyTypeAll" onclick="filterMyType('all')">
              <i class="ti tabler-layers-intersect me-1"></i>ทั้งหมด ({{ count($myRequests ?? []) }})
            </button>
            <button type="button" class="btn btn-sm btn-outline-primary category-pill-btn" id="btnMyTypeNew" onclick="filterMyType('new')">
              <i class="ti tabler-file-plus me-1"></i>ขึ้นทะเบียนใหม่ (New)
            </button>
            <button type="button" class="btn btn-sm btn-outline-warning category-pill-btn text-dark" id="btnMyTypeRevise" onclick="filterMyType('revise')">
              <i class="ti tabler-file-pencil me-1 text-warning"></i>ขอแก้ไข (Revise)
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger category-pill-btn" id="btnMyTypeCancel" onclick="filterMyType('cancel')">
              <i class="ti tabler-file-x me-1"></i>ขอยกเลิก (Cancel)
            </button>
          </div>
          <div class="small text-muted">
            แสดงคำขอของคุณ: <strong class="text-primary" id="lblMyDisplayCount">{{ count($myRequests ?? []) }}</strong> รายการ
          </div>
        </div>
      </div>
    </div>

    {{-- 3. Search & Filter Bar for My Requests (โครงสร้างเหมือน Approvals Section) --}}
    <div class="card mb-4 border-0 shadow-sm bg-white">
      <div class="card-body p-3">
        <div class="row g-3">
          <div class="col-lg-4 col-md-4 col-12">
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0 text-muted"><i class="ti tabler-search"></i></span>
              <input type="text" id="mySearchInput" class="form-control border-start-0" placeholder="ค้นหา DAR Number, รหัสเอกสาร, ชื่อเอกสาร...">
            </div>
          </div>
          <div class="col-lg-3 col-md-3 col-6">
            <select class="form-select" id="myStepSelect" onchange="applyMyAllFilters()">
              <option value="">ทุก Workflow Step</option>
              <option value="Step 1">Step 1: เจ้าหน้าที่ DI</option>
              <option value="Step 2">Step 2: QMR</option>
              <option value="Step 3">Step 3: CEO</option>
              <option value="เสร็จสิ้น">ขึ้นทะเบียนเสร็จสิ้น</option>
            </select>
          </div>
          <div class="col-lg-2 col-md-2 col-6">
            <select class="form-select" id="myDeptSelect" onchange="applyMyAllFilters()">
              <option value="">ทุกแผนก</option>
              <option value="LPST">LPST</option>
              <option value="ICT">ICT</option>
              <option value="QA/QC">QA/QC</option>
              <option value="Production">Production</option>
              <option value="Engineering">Engineering</option>
              <option value="Maintenance">Maintenance</option>
              <option value="Electrical">Electrical</option>
            </select>
          </div>
          <div class="col-lg-3 col-md-3 col-12 d-flex gap-2">
            <button type="button" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center" onclick="applyMyAllFilters()">
              <i class="ti tabler-search me-1"></i>ค้นหา
            </button>
            <button type="button" class="btn btn-outline-secondary px-3" onclick="resetMyFilters()" title="ล้างตัวกรอง">
              Reset
            </button>
          </div>
        </div>
      </div>
    </div>

    {{-- 4. Table & Cards for My Requests (ดีไซน์และโครงสร้างเหมือน Approvals Table ทุกประการ) --}}
    <div class="card border-0 shadow-sm bg-white mb-4">
      
      {{-- Table Header Controls (แสดง 10 รายการ & ช่องค้นหาด่วน เหมือน Approvals) --}}
      <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
          <span class="text-muted small">แสดง</span>
          <select class="form-select form-select-sm" style="width: 75px;">
            <option value="10" selected>10</option>
            <option value="25">25</option>
            <option value="50">50</option>
          </select>
          <span class="text-muted small">รายการ</span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <input type="text" class="form-control form-control-sm" id="myTableQuickSearch" placeholder="ค้นหาข้อมูลในตาราง..." style="width: 220px;" oninput="document.getElementById('mySearchInput').value = this.value; applyMyAllFilters();">
        </div>
      </div>

      <!-- DESKTOP VIEW: Table (Hidden on mobile < 768px) -->
      <div class="table-responsive d-none d-md-block">
        <table class="table approval-table table-hover mb-0 align-middle" id="myRequestsTable">
          <thead>
            <tr>
              <th style="width: 150px; padding-left: 1.5rem;">DAR / REQUEST NO</th>
              <th style="width: 130px;">หมวดหมู่</th>
              <th>ชื่อเอกสาร / รายการคำขอ</th>
              <th>เอกสารที่เกี่ยวข้อง (RELATED REF.)</th>
              <th style="width: 130px;">ผู้ขอ</th>
              <th style="width: 110px;">แผนก</th>
              <th class="text-center" style="width: 140px;">STEP ปัจจุบัน</th>
              <th style="width: 100px;">วันที่ขอ</th>
              <th class="text-center" style="width: 85px;">AGING (วัน)</th>
              <th class="text-center" style="width: 90px; padding-right: 1.5rem;">ACTION</th>
            </tr>
          </thead>
          <tbody id="myRequestsTableBody">
            @forelse($myRequests ?? [] as $r)
              @php
                $jsonR = htmlspecialchars(json_encode($r), ENT_QUOTES, 'UTF-8');
                $myStatus = 'pending';
                if (str_contains($r['status_type'] ?? '', 'comp') || str_contains($r['current_step'] ?? '', 'เสร็จ') || ($r['step_number'] ?? 1) >= 6) {
                  $myStatus = 'approved';
                } elseif (str_contains($r['status_type'] ?? '', 'ret') || str_contains($r['status'] ?? '', 'ส่งกลับ')) {
                  $myStatus = 'returned';
                } elseif (str_contains($r['status_type'] ?? '', 'rej') || str_contains($r['status'] ?? '', 'ปฏิเสธ')) {
                  $myStatus = 'rejected';
                }

                $myType = 'new';
                $myTypeBadge = 'primary';
                $actType = strtolower($r['action_type'] ?? '');
                if (str_contains($actType, 'revise') || str_contains($actType, 'แก้ไข')) {
                  $myType = 'revise';
                  $myTypeBadge = 'warning';
                } elseif (str_contains($actType, 'cancel') || str_contains($actType, 'ยกเลิก')) {
                  $myType = 'cancel';
                  $myTypeBadge = 'danger';
                }

                $relatedStr = !empty($r['target_departments']) ? implode(', ', $r['target_departments']) : ($r['file_name'] ?? '-');
                $dateStr = substr($r['created_at'] ?? '', 0, 10);
                if (empty($dateStr)) $dateStr = date('d/m/Y');

                $daysOld = 1;
                if (!empty($r['date_raw'])) {
                  $daysOld = max(0, (int)((time() - strtotime($r['date_raw'])) / 86400));
                }
              @endphp
              <tr class="my-request-row-item" 
                  data-dar="{{ $r['dar_no'] }}"
                  data-status="{{ $myStatus }}"
                  data-type="{{ $myType }}"
                  data-step="{{ $r['current_step'] ?? 'Step 1' }}"
                  data-dept="{{ $r['department'] ?? '' }}"
                  data-search="{{ strtolower(($r['dar_no'] ?? '') . ' ' . ($r['doc_code'] ?? '') . ' ' . ($r['doc_name'] ?? '') . ' ' . ($r['department'] ?? '') . ' ' . ($r['action_type'] ?? '')) }}">
                
                {{-- Col 1: DAR / Request No --}}
                <td style="padding-left: 1.5rem;">
                  <a href="javascript:void(0);" onclick="showFrontWorkflowModal({{ $jsonR }})" class="fw-bold font-monospace text-primary text-decoration-none">
                    {{ $r['dar_no'] }}
                  </a>
                </td>

                {{-- Col 2: Category Badge --}}
                <td>
                  <span class="badge bg-label-{{ $myTypeBadge }} font-monospace" style="font-size: 0.76rem;">
                    {{ $r['action_type'] ?? 'ขึ้นทะเบียนเอกสาร' }}
                  </span>
                </td>

                {{-- Col 3: Title & Code --}}
                <td>
                  <div class="fw-bold text-dark mb-0.5" style="font-size: 0.88rem;">{{ $r['doc_name'] }}</div>
                  <div class="text-muted small" style="font-size: 0.77rem;">
                    รหัส: {{ $r['doc_code'] }} (Rev.{{ $r['rev_no'] }}) | {{ $r['remark'] ?? ($r['doc_type_full'] ?? 'ขึ้นทะเบียนเอกสารใหม่') }}
                  </div>
                </td>

                {{-- Col 4: Related Docs / Attachments --}}
                <td>
                  <div class="d-flex align-items-center gap-1 text-dark small">
                    <i class="ti tabler-paperclip text-info fs-6 flex-shrink-0"></i>
                    <span class="text-truncate" style="max-width: 200px;" title="{{ $relatedStr }}">{{ $relatedStr }}</span>
                  </div>
                </td>

                {{-- Col 5: Requester --}}
                <td>
                  <span class="text-dark fw-medium">{{ $r['requester_name'] ?? ($filterUserName ?? 'กิตติพัฒน์ มานุช') }}</span>
                </td>

                {{-- Col 6: Dept --}}
                <td>
                  <span class="text-secondary small">{{ $r['department'] }}</span>
                </td>

                {{-- Col 7: Current Step --}}
                <td class="text-center">
                  @if($myStatus === 'approved')
                    <span class="badge bg-label-success px-2 py-1" style="font-size: 0.78rem;">
                      <i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว
                    </span>
                  @elseif($myStatus === 'returned')
                    <span class="badge bg-label-info px-2 py-1" style="font-size: 0.78rem;">
                      <i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข
                    </span>
                  @elseif($myStatus === 'rejected')
                    <span class="badge bg-label-danger px-2 py-1" style="font-size: 0.78rem;">
                      <i class="ti tabler-x me-1"></i>Reject ปฏิเสธ
                    </span>
                  @else
                    <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.78rem;">
                      <span class="pulse-indicator me-1"></span>{{ $r['current_step'] ?? 'Step 1: เจ้าหน้าที่ DI' }}
                    </span>
                  @endif
                </td>

                {{-- Col 8: Date --}}
                <td class="small text-muted">
                  {{ $dateStr }}
                </td>

                {{-- Col 9: Aging --}}
                <td class="text-center">
                  @if($myStatus === 'approved')
                    <span class="badge bg-label-success" style="font-size: 0.74rem;">เสร็จสิ้น</span>
                  @elseif($myStatus === 'rejected')
                    <span class="badge bg-label-secondary" style="font-size: 0.74rem;">สิ้นสุด</span>
                  @else
                    <span class="aging-badge bg-warning text-white shadow-xs">
                      {{ $daysOld }}
                    </span>
                  @endif
                </td>

                {{-- Col 10: Action (ปุ่มดูสีม่วงตามรูปเป๊ะๆ) --}}
                <td class="text-center" style="padding-right: 1.5rem;">
                  <button type="button" class="btn btn-action-view" onclick="showFrontWorkflowModal({{ $jsonR }})" title="ตรวจสอบรายละเอียดและสายอนุมัติ">
                    <i class="ti tabler-eye me-1"></i>ดู
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="text-center py-5">
                  <i class="ti tabler-folder-off fs-1 text-muted opacity-50 mb-2 d-block"></i>
                  <h6 class="fw-bold text-dark mb-1">ยังไม่มีรายการคำขอขึ้นทะเบียนของคุณ</h6>
                  <p class="text-muted mb-3 small">เมื่อคุณยื่นคำขอขึ้นทะเบียนผ่านหน้าแบบฟอร์ม รายการคำขอจะปรากฏที่นี่โดยอัตโนมัติ</p>
                  <a href="{{ route('front-dar-registration') }}" class="btn btn-warning text-dark fw-bold">
                    <i class="ti tabler-file-plus me-1"></i>ขอดำเนินการขึ้นทะเบียนใหม่
                  </a>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- MOBILE VIEW: Card List (Shown on mobile < 768px) -->
      <div class="d-block d-md-none p-3 bg-light bg-opacity-50">
        @forelse($myRequests ?? [] as $r)
          @php
            $jsonR = htmlspecialchars(json_encode($r), ENT_QUOTES, 'UTF-8');
            $myStatus = 'in-progress';
            if (str_contains($r['status_type'] ?? '', 'comp') || str_contains($r['current_step'] ?? '', 'เสร็จ') || ($r['step_number'] ?? 1) >= 6) {
              $myStatus = 'completed';
            } elseif (str_contains($r['status_type'] ?? '', 'ret') || str_contains($r['status'] ?? '', 'ส่งกลับ')) {
              $myStatus = 'returned';
            } elseif (str_contains($r['status_type'] ?? '', 'rej') || str_contains($r['status'] ?? '', 'ปฏิเสธ')) {
              $myStatus = 'rejected';
            }

            $myType = 'new';
            $actType = strtolower($r['action_type'] ?? '');
            if (str_contains($actType, 'revise') || str_contains($actType, 'แก้ไข')) {
              $myType = 'revise';
            } elseif (str_contains($actType, 'cancel') || str_contains($actType, 'ยกเลิก')) {
              $myType = 'cancel';
            }
          @endphp
          <div class="card border shadow-xs mb-3 bg-white my-request-mobile-item"
               data-status="{{ $myStatus }}"
               data-type="{{ $myType }}"
               data-search="{{ strtolower(($r['dar_no'] ?? '') . ' ' . ($r['doc_code'] ?? '') . ' ' . ($r['doc_name'] ?? '') . ' ' . ($r['department'] ?? '')) }}">
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 font-monospace fw-bold fs-7">
                  <i class="ti tabler-file-analytics me-1"></i>{{ $r['dar_no'] }}
                </span>
                <span class="badge bg-{{ $r['status_badge'] ?? 'secondary' }} text-white">
                  {{ $r['status_label'] ?? $r['status'] }}
                </span>
              </div>
              <div class="mb-2">
                <div class="d-flex align-items-center gap-1">
                  <span class="fw-bold font-monospace text-dark fs-6">{{ $r['doc_code'] }}</span>
                  <span class="badge bg-light text-muted border font-monospace">Rev.{{ $r['rev_no'] }}</span>
                </div>
                <div class="fw-semibold text-dark mt-1" style="font-size: 0.92rem; line-height: 1.35;">
                  {{ $r['doc_name'] }}
                </div>
              </div>
              <div class="d-flex flex-wrap gap-1 mb-2">
                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">{{ $r['doc_type'] }}</span>
                <span class="badge bg-label-secondary" style="font-size: 0.72rem;">{{ $r['action_type'] }}</span>
                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">{{ $r['department'] }}</span>
              </div>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                <small class="text-muted"><i class="ti tabler-calendar me-1"></i>{{ $r['created_at'] }}</small>
                <button type="button" class="btn btn-sm btn-action-view py-1 px-2.5" onclick="showFrontWorkflowModal({{ $jsonR }})">
                  <i class="ti tabler-eye me-1"></i>ดู
                </button>
              </div>
            </div>
          </div>
        @empty
          <div class="text-center py-4 bg-white rounded-3 p-3">
            <i class="ti tabler-folder-off fs-2 text-muted opacity-50 mb-1 d-block"></i>
            <p class="text-muted small mb-2">ยังไม่มีคำขอขึ้นทะเบียนของคุณ</p>
            <a href="{{ route('front-dar-registration') }}" class="btn btn-sm btn-warning text-dark fw-bold">ขอดำเนินการขึ้นทะเบียน</a>
          </div>
        @endforelse
      </div>

      {{-- Card Footer Pagination (เหมือน Approvals) --}}
      <div class="card-footer bg-white border-top d-flex flex-wrap justify-content-between align-items-center py-3">
        <span class="text-muted small" id="myFooterShowingInfo">แสดง 1–{{ count($myRequests ?? []) }} จาก {{ count($myRequests ?? []) }} รายการ</span>
        <nav>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link" href="javascript:void(0);">&laquo;</a></li>
            <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
            <li class="page-item disabled"><a class="page-link" href="javascript:void(0);">&raquo;</a></li>
          </ul>
        </nav>
      </div>

    </div>

  </div> <!-- /#viewMyRequestsSection -->

</div>

<!-- ========================================================
     MODAL: รายละเอียดและพิจารณาอนุมัติ (REVIEW & APPROVE MODAL)
     * ไม่มีปุ่มกากบาท [X] บนขวาตามมาตรฐานที่กำหนด
     ======================================================== -->
<div class="modal fade" id="modalReviewApproval" tabindex="-1" aria-labelledby="modalReviewApprovalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Modal Header (ไม่มีปุ่มกากบาทมุมบนขวา) -->
      <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border-bottom: 3px solid #7367f0;">
        <div class="d-flex align-items-center gap-3">
          <div class="d-flex align-items-center justify-content-center bg-white bg-opacity-10 rounded-3 p-2 text-warning" style="width: 44px; height: 44px;">
            <i class="ti tabler-clipboard-check fs-2"></i>
          </div>
          <div>
            <h5 class="modal-title text-white fw-bold mb-0" id="modalReviewApprovalLabel">
              พิจารณาทบทวนและอนุมัติคำขอ (Review &amp; Approve)
            </h5>
            <small class="text-white-50">
              เลขที่อ้างอิง: <strong id="m_req_id" class="text-warning font-monospace fs-6">DAR-XXXX</strong>
            </small>
          </div>
        </div>
      </div>

      <!-- Modal Body -->
      <div class="modal-body p-4 bg-light">
        
        <!-- Status & Workflow Step Banner -->
        <div class="card border-0 shadow-xs rounded-3 p-3 mb-3 bg-white">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
              <span id="m_cat_badge" class="badge bg-primary px-3 py-1.5">การขึ้นทะเบียนเอกสาร</span>
              <span id="m_step_badge" class="badge bg-info px-3 py-1.5">QMR Approval</span>
            </div>
            <div class="small text-muted">
              <i class="ti tabler-calendar text-warning me-1"></i>วันที่ยื่นคำขอ: <span id="m_date" class="fw-semibold text-dark">-</span>
              <span class="mx-2 text-muted">&bull;</span>
              Aging: <span id="m_aging" class="badge bg-danger rounded-pill">3</span> วัน
            </div>
          </div>
        </div>

        <!-- Dynamic Step Workflow Rule Notice -->
        <div id="m_step_instruction" class="mb-3 d-none"></div>

        <!-- Request Main Information -->
        <div class="card border-0 shadow-xs rounded-3 p-4 bg-white mb-3">
          <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center gap-2">
            <i class="ti tabler-file-description text-primary"></i> ข้อมูลรายการคำขอ (Request Information)
          </h6>
          <div class="row g-3">
            <div class="col-12">
              <div class="text-muted small">ชื่อเอกสาร / รายการเครื่องมือวัด:</div>
              <div class="fw-bold text-dark fs-6" id="m_title">-</div>
              <div class="text-muted small mt-1" id="m_sub_title">-</div>
            </div>

            <div class="col-md-6">
              <div class="text-muted small">ผู้ยื่นคำขอ (Requester):</div>
              <div class="fw-semibold text-dark" id="m_requester">-</div>
            </div>
            <div class="col-md-6">
              <div class="text-muted small">แผนก / ฝ่าย (Department):</div>
              <div class="fw-semibold text-dark" id="m_dept">-</div>
            </div>

            <div class="col-12">
              <div class="text-muted small">เอกสารที่เกี่ยวข้อง / เอกสารแนบ (Related Documents):</div>
              <div class="p-2.5 bg-light rounded-3 d-flex align-items-center gap-2 mt-1" id="m_related_box">
                <i class="ti tabler-paperclip text-info fs-5"></i>
                <span class="fw-semibold text-dark small" id="m_related_docs">-</span>
              </div>
            </div>

            <div class="col-12">
              <div class="text-muted small">วัตถุประสงค์ / รายละเอียดคำขอ:</div>
              <div class="p-3 bg-light rounded-3 text-dark small mt-1 border" id="m_detail_text">
                -
              </div>
            </div>
          </div>
        </div>

        <!-- Reviewer Decision & Comments Form (สำหรับรายการที่ยังรออนุมัติ) -->
        <div class="card border-0 shadow-xs rounded-3 p-4 bg-white" id="modalReviewerForm">
          <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center gap-2">
            <i class="ti tabler-edit text-warning"></i> บันทึกความเห็นและการตัดสินใจของผู้ทบทวน / ผู้อนุมัติ
          </h6>
          <div class="mb-3">
            <label class="form-label small fw-bold text-dark" for="m_comment">
              ความเห็น / เงื่อนไขเพิ่มเติม (Reviewer's Remarks):
            </label>
            <textarea class="form-control" id="m_comment" rows="3" placeholder="ระบุความเห็น ข้อแนะนำ หรือเหตุผลในกรณีส่งกลับแก้ไข..."></textarea>
          </div>
        </div>

        <!-- History & Status Audit Card (สำหรับรายการที่ตัดสินแล้ว) -->
        <div class="card border-0 shadow-xs rounded-3 p-4 bg-white d-none" id="modalAuditLog">
          <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center gap-2">
            <i class="ti tabler-history text-primary"></i> บันทึกสถานะการดำเนินการ (Audit Trail)
          </h6>
          <div class="p-3 rounded-3" id="modalAuditStatusBox">
            <div class="d-flex align-items-center gap-2 mb-1">
              <span id="modalAuditBadge" class="badge bg-success">อนุมัติแล้ว</span>
              <span class="text-muted small" id="modalAuditTime">ดำเนินการเสร็จสมบูรณ์</span>
            </div>
            <p class="mb-0 small text-dark" id="modalAuditNote">-</p>
          </div>
        </div>

      </div>

      <!-- Modal Footer (ไม่มีปุ่มกากบาทมุมบนขวา มีเฉพาะปุ่มตัดสินใจและปิดที่ด้านล่าง) -->
      <div class="modal-footer bg-light px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">
          <i class="ti tabler-x me-1"></i>ปิดหน้าต่าง
        </button>
        <div class="d-flex align-items-center gap-2" id="modalDecisionActions">
          <button type="button" class="btn btn-outline-danger px-3" onclick="submitDecision('reject')">
            <i class="ti tabler-ban me-1"></i>ยกเลิก / ปฏิเสธ (Reject)
          </button>
          <button type="button" class="btn btn-outline-warning text-dark px-3" onclick="submitDecision('return')">
            <i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข (Return)
          </button>
          <button type="button" class="btn btn-success px-4 fw-bold shadow-xs" id="m_btn_approve" onclick="submitDecision('approve')">
            <i class="ti tabler-check me-1"></i><span id="m_btn_approve_text">อนุมัติคำขอ (Approve)</span>
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- ========================================================
     MODAL 2: ข้อมูลคำขอและขั้นตอนการอนุมัติ (MY DAR WORKFLOW MODAL)
     ======================================================== -->
<div class="modal fade" id="frontWorkflowModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1440px;">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

      <!-- Modal Top Header -->
      <div class="modal-header bg-dark text-white p-3 border-bottom border-warning border-3 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2 gap-md-3">
          <div class="avatar avatar-sm bg-warning text-dark rounded d-flex align-items-center justify-content-center flex-shrink-0">
            <i class="ti tabler-file-analytics fs-4"></i>
          </div>
          <div>
            <h5 class="modal-title text-white mb-0 fw-bold d-flex align-items-center gap-2 fs-6 fs-md-5">
              <span>ข้อมูลคำขอขึ้นทะเบียน &amp; ขั้นตอนการอนุมัติ (Workflow 6 ขั้นตอน)</span>
            </h5>
            <small class="text-white-50" style="font-size: 0.78rem;">
              รหัสคำขอ: <strong id="modalDarNoHeader" class="text-warning font-monospace fs-6">26/0001</strong> &bull;
              สถานะ: <span id="modalStatusBadgeHeader" class="badge bg-warning text-dark">รอเจ้าหน้าที่ DI</span>
            </small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body p-2 p-sm-3 p-md-4 bg-light">
        <div class="row g-4">

          <!-- LEFT COLUMN (col-lg-8): Form Sections -->
          <div class="col-lg-8">

            <!-- 1. ประเภทคำขอ (Request Type) -->
            <div class="card dar-card mb-4">
              <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                  <span class="step-section-badge">1</span>
                  ประเภทคำขอ (Request Type)
                </h5>
                <span class="text-danger small fw-semibold">* จำเป็นต้องเลือก</span>
              </div>
              <div class="card-body pt-3">
                <div class="row g-3">

                  <!-- Card 1: New Document -->
                  <div class="col-md-4">
                    <div class="dar-type-card" id="modalCardTypeNew">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="icon-box" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;">
                          <i class="ti tabler-file-plus"></i>
                        </div>
                        <div class="check-circle" id="modalCheckTypeNew">
                          <i class="ti tabler-check"></i>
                        </div>
                      </div>
                      <h6 class="fw-bold text-dark mb-1">New Document</h6>
                      <span class="badge mb-2" style="background-color: rgba(255, 159, 67, 0.15); color: #d97706; font-weight: 600; font-size: 0.72rem;">ขึ้นทะเบียนใหม่</span>
                      <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">สำหรับเอกสารฉบับใหม่ที่ยังไม่เคยมีรหัสในระบบ QMES</p>
                    </div>
                  </div>

                  <!-- Card 2: Revise Document -->
                  <div class="col-md-4">
                    <div class="dar-type-card" id="modalCardTypeRevise">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="icon-box" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;">
                          <i class="ti tabler-file-pencil"></i>
                        </div>
                        <div class="check-circle" id="modalCheckTypeRevise">
                          <i class="ti tabler-check"></i>
                        </div>
                      </div>
                      <h6 class="fw-bold text-dark mb-1">Revise Document</h6>
                      <span class="badge mb-2" style="background-color: rgba(255, 159, 67, 0.15); color: #d97706; font-weight: 600; font-size: 0.72rem;">แก้ไข / ปรับปรุง</span>
                      <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">มีเอกสารเดิมในระบบ ต้องการปรับแก้เนื้อหาหรือออก Rev. ใหม่</p>
                    </div>
                  </div>

                  <!-- Card 3: Cancel Document -->
                  <div class="col-md-4">
                    <div class="dar-type-card" id="modalCardTypeCancel">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="icon-box" style="background: rgba(234, 84, 85, 0.12); color: #ea5455;">
                          <i class="ti tabler-file-x"></i>
                        </div>
                        <div class="check-circle" id="modalCheckTypeCancel">
                          <i class="ti tabler-check"></i>
                        </div>
                      </div>
                      <h6 class="fw-bold text-dark mb-1">Cancel Document</h6>
                      <span class="badge mb-2" style="background-color: rgba(234, 84, 85, 0.15); color: #ea5455; font-weight: 600; font-size: 0.72rem;">ขอยกเลิกใช้งาน</span>
                      <p class="text-muted small mb-0 lh-sm" style="font-size: 0.78rem;">ขอยกเลิกเอกสารเดิมที่ล้าสมัย หรือยุติกระบวนการใช้งานแล้ว</p>
                    </div>
                  </div>

                </div>

                <!-- Existing Document Details for Revise or Cancel -->
                <div id="modalExistingDocSection" class="mt-3 p-3 rounded-3 bg-light border border-dashed" style="display: none;">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti tabler-file-search text-warning me-2 fs-5"></i>
                    <label class="form-label fw-bold mb-0 text-dark">เอกสารเดิมที่ดำเนินการ</label>
                  </div>
                  <div class="row g-3">
                    <div class="col-md-8">
                      <input type="text" class="form-control bg-white" id="modalExistingDocName" readonly value="-">
                    </div>
                    <div class="col-md-4">
                      <div class="input-group">
                        <span class="input-group-text bg-white text-muted">Rev. ปัจจุบัน</span>
                        <input type="text" class="form-control bg-white" id="modalExistingDocRev" value="-" readonly>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <!-- 2. ข้อมูลเอกสาร (Document Information) -->
            <div class="card dar-card mb-4">
              <div class="card-header py-3">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                  <span class="step-section-badge">2</span>
                  ข้อมูลเอกสาร (Document Information)
                </h5>
              </div>
              <div class="card-body pt-3">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label fw-semibold">ชื่อเอกสาร (Document Name) <span class="text-danger">*</span></label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="ti tabler-file-description"></i></span>
                      <input type="text" id="modalDocName" class="form-control bg-white text-dark fw-medium" readonly>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold">ประเภทเอกสาร (Type) <span class="text-danger">*</span></label>
                    <input type="text" id="modalDocType" class="form-control bg-white text-dark" readonly>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold">เจ้าของเอกสาร (Document Owner) <span class="text-danger">*</span></label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="ti tabler-user"></i></span>
                      <input type="text" id="modalDocOwner" class="form-control bg-light text-dark fw-medium" readonly>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold">แผนก (Department) <span class="text-danger">*</span></label>
                    <input type="text" id="modalDept" class="form-control bg-white text-dark" readonly>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold">โรงงาน / ไซต์ (Plant) <span class="text-danger">*</span></label>
                    <input type="text" id="modalPlant" class="form-control bg-white text-dark" readonly>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold">วันที่ต้องการให้มีผล (Target Effective Date)</label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="ti tabler-calendar"></i></span>
                      <input type="text" id="modalTargetDate" class="form-control bg-white text-dark" readonly>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold">เอกสารที่เกี่ยวข้อง (Related QMES Code)</label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="ti tabler-link"></i></span>
                      <input type="text" id="modalRelatedCode" class="form-control bg-white text-dark" readonly>
                    </div>
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-semibold">เหตุผลและความจำเป็น (Reason for Request) <span class="text-danger">*</span></label>
                    <textarea id="modalReason" class="form-control bg-white text-dark" rows="3" readonly></textarea>
                  </div>

                  <div class="col-12" id="modalChangeDescWrapper">
                    <label class="form-label fw-semibold">รายละเอียดการเปลี่ยนแปลง (Change Description)</label>
                    <textarea id="modalChangeDesc" class="form-control bg-white text-dark" rows="2" readonly></textarea>
                  </div>
                </div>
              </div>
            </div>

            <!-- 3. Upload ไฟล์เอกสาร (File Attachments) -->
            <div class="card dar-card mb-4">
              <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                  <span class="step-section-badge">3</span>
                  Upload ไฟล์เอกสาร (File Attachments)
                </h5>
                <span class="badge" style="background-color: #fff3e0; color: #ea580c; border: 1px solid #fed7aa; font-weight: 600; font-size: 0.75rem;">รองรับ PDF, DOCX, XLSX</span>
              </div>
              <div class="card-body pt-3">
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-white border">
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar avatar-sm bg-label-danger rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: #ffe5e5; color: #ea5455;">
                      <i class="ti tabler-file-type-pdf fs-3"></i>
                    </div>
                    <div>
                      <h6 class="mb-0 fw-bold text-dark fs-7" id="modalFileName">Procedure_Document_Control_v3.pdf</h6>
                      <small class="text-muted" id="modalFileSize">ขนาด 2.4 MB &bull; พร้อมอัปโหลด</small>
                    </div>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <span class="badge" style="background-color: #e8fadf; color: #28c76f; font-weight: 600;"><i class="ti tabler-check me-1"></i>แนบไฟล์สมบูรณ์</span>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- RIGHT COLUMN (col-lg-4): Guidelines & Workflow Timeline -->
          <div class="col-lg-4">

            <!-- Card 1: ข้อมูลและเงื่อนไขการส่งคำขอ -->
            <div class="card dar-card mb-4">
              <div class="card-header py-3">
                <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
                  <i class="ti tabler-info-circle me-2 text-info fs-5"></i>
                  ข้อมูลและเงื่อนไขการส่งคำขอ
                </h6>
              </div>
              <div class="card-body pt-3">
                <div class="alert mb-3 p-3 d-flex align-items-start gap-2" style="background-color: #fff9db; border: 1px solid #ffe066; color: #856404; border-radius: 8px;">
                  <i class="ti tabler-clock-record fs-4 mt-1 text-warning"></i>
                  <div class="small lh-base">
                    <strong>DAR Number:</strong> <span class="badge bg-primary font-monospace fs-7" id="modalDarNoAlert">26/0004</span> ได้รับการรันเลขอัตโนมัติและบันทึกในระบบเรียบร้อยแล้ว
                  </div>
                </div>

                <ul class="list-unstyled mb-0">
                  <li class="d-flex align-items-center mb-2 small text-secondary">
                    <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                    <span>ระบบจะส่งแจ้งเตือน Notification ให้ผู้ตรวจทานทันที</span>
                  </li>
                  <li class="d-flex align-items-center mb-2 small text-secondary">
                    <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                    <span>ติดตามขั้นตอนและประวัติการอนุมัติได้แบบ Real-time</span>
                  </li>
                  <li class="d-flex align-items-center mb-2 small text-secondary">
                    <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                    <span>บันทึก Audit Trail ทุกการเปลี่ยนแปลงตามมาตรฐาน ISO</span>
                  </li>
                  <li class="d-flex align-items-center small text-secondary">
                    <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                    <span>QMES Code จะถูกออกให้อัตโนมัติหลัง CEO อนุมัติ</span>
                  </li>
                </ul>
              </div>
            </div>

            <!-- Card 2: ขั้นตอนการอนุมัติ (Workflow 6 ขั้นตอน) -->
            <div class="card dar-card">
              <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0 d-flex align-items-center text-dark fw-bold" style="font-size: 0.92rem;">
                  <i class="ti tabler-git-branch me-2 text-warning fs-5"></i>
                  ขั้นตอนการอนุมัติ (Workflow)
                </h6>
                <small class="text-muted fs-8">6 ขั้นตอน</small>
              </div>
              <div class="card-body pt-3">
                <ul class="workflow-timeline" id="modalWorkflowTimeline">
                  <!-- Populated dynamically by JS with Approvers, Timestamp & Comments -->
                </ul>
              </div>
            </div>

          </div>

        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer bg-white p-3 d-flex justify-content-between">
        <div>
          <span class="badge bg-light text-dark border p-2 fs-7">
            <i class="ti tabler-shield-check text-success me-1"></i>สถานะปัจจุบัน:
            <strong id="modalBottomStatus" class="text-primary">-</strong>
          </span>
        </div>
        <button type="button" class="btn btn-outline-danger px-4" data-bs-dismiss="modal">
          <i class="ti tabler-x me-1"></i>ปิดหน้าต่าง
        </button>
      </div>

    </div>
  </div>
</div>

@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  let currentMainView = 'approvals';
  let currentCategory = 'all';
  let currentStatus = 'pending';
  let activeModalData = null;

  // My Requests Filter State
  let currentMyStatus = 'all';
  let currentMyType = 'all';

  function switchMainView(mode) {
    currentMainView = mode;
    const btnApp = document.getElementById('btnViewApprovals');
    const btnMy = document.getElementById('btnViewMyRequests');
    const secApp = document.getElementById('viewApprovalsSection');
    const secMy = document.getElementById('viewMyRequestsSection');
    const breadcrumbTitle = document.getElementById('heroBreadcrumbTitle');
    const heroMainTitle = document.getElementById('heroMainTitle');
    const heroMainDesc = document.getElementById('heroMainDesc');
    const counterLabel = document.getElementById('heroCounterLabel');
    const counterSub = document.getElementById('heroCounterSub');
    const counterNumber = document.getElementById('heroCounterNumber');

    if (mode === 'my-requests') {
      btnApp.classList.remove('active');
      btnMy.classList.add('active');
      secApp.style.display = 'none';
      secMy.style.display = 'block';

      if (breadcrumbTitle) breadcrumbTitle.innerText = 'ติดตามสถานะคำขอขึ้นทะเบียนของฉัน (My DAR Tracking)';
      if (heroMainTitle) heroMainTitle.innerText = 'ติดตามสถานะคำขอขึ้นทะเบียนของฉัน (My DAR Tracking)';
      if (heroMainDesc) heroMainDesc.innerText = 'แสดงเฉพาะรายการคำขอที่คุณเป็นผู้ยื่นคำขอขึ้นทะเบียน ท่านสามารถกดปุ่ม "สายอนุมัติ" เพื่อเปิดดูแบบฟอร์มข้อมูลและสายอนุมัติ Workflow 6 ขั้นตอนได้ทันที';
      if (counterLabel) counterLabel.innerText = 'คำขอของฉันทั้งหมด';
      if (counterSub) counterSub.innerText = 'แสดงเฉพาะคำขอของคุณ';
      if (counterNumber) counterNumber.innerHTML = '{{ count($myRequests ?? []) }} <span class="fs-6 text-white-50 fw-normal">รายการ</span>';

      try { history.replaceState(null, '', '?view=my-requests'); } catch(e) {}
      applyMyAllFilters();
    } else {
      btnMy.classList.remove('active');
      btnApp.classList.add('active');
      secMy.style.display = 'none';
      secApp.style.display = 'block';

      if (breadcrumbTitle) breadcrumbTitle.innerText = 'ศูนย์ผู้ทบทวนและอนุมัติ (Reviewer & Approver Center)';
      if (heroMainTitle) heroMainTitle.innerText = 'ศูนย์ผู้ทบทวนและอนุมัติ (Reviewer & Approver Center)';
      if (heroMainDesc) heroMainDesc.innerText = 'พิจารณาทบทวน ตรวจสอบ และลงนามอนุมัติคำขอขึ้นทะเบียนเอกสาร (DAR), คำขอระบบเครื่องมือวัด (Calibration), และเอกสารที่เกี่ยวข้องตามลำดับสายการอนุมัติ';
      if (counterLabel) counterLabel.innerText = 'รายการรอการพิจารณาทั้งหมด';
      if (counterSub) counterSub.innerText = 'พร้อมให้ตรวจสอบ';
      if (counterNumber) counterNumber.innerHTML = '{{ $countPending }} <span class="fs-6 text-white-50 fw-normal">รายการ</span>';

      try { history.replaceState(null, '', '?view=approvals'); } catch(e) {}
      applyAllFilters();
    }
  }

  // --- My Requests Filter Functions ---
  function selectMyStatus(st) {
    currentMyStatus = (currentMyStatus === st) ? 'all' : st;
    document.querySelectorAll('#viewMyRequestsSection .stat-filter-card').forEach(card => {
      card.classList.remove('active-pending', 'active-approved', 'active-returned', 'active-rejected');
      if (card.dataset.myStatus === currentMyStatus) {
        card.classList.add(`active-${st === 'in-progress' ? 'pending' : (st === 'completed' ? 'approved' : st)}`);
      }
    });
    applyMyAllFilters();
  }

  function filterMyType(tp) {
    currentMyType = tp;
    document.querySelectorAll('#viewMyRequestsSection .category-pill-btn').forEach(btn => {
      btn.classList.remove('active', 'btn-primary');
      if (!btn.classList.contains('btn-outline-primary') && !btn.classList.contains('btn-outline-warning') && !btn.classList.contains('btn-outline-danger')) {
        btn.classList.add('btn-outline-secondary');
      }
    });

    if (tp === 'all') document.getElementById('btnMyTypeAll').classList.add('active', 'btn-primary');
    else if (tp === 'new') document.getElementById('btnMyTypeNew').classList.add('active', 'btn-primary');
    else if (tp === 'revise') document.getElementById('btnMyTypeRevise').classList.add('active');
    else if (tp === 'cancel') document.getElementById('btnMyTypeCancel').classList.add('active');

    applyMyAllFilters();
  }

  function applyMyAllFilters() {
    const searchInput = document.getElementById('mySearchInput');
    const searchVal = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';
    const quickInput = document.getElementById('myTableQuickSearch');
    const quickVal = quickInput ? (quickInput.value || '').toLowerCase().trim() : '';
    const finalSearch = searchVal || quickVal;

    const stepVal = document.getElementById('myStepSelect') ? document.getElementById('myStepSelect').value : '';
    const deptVal = document.getElementById('myDeptSelect') ? document.getElementById('myDeptSelect').value : '';

    const rows = document.querySelectorAll('.my-request-row-item');
    const mobileCards = document.querySelectorAll('.my-request-mobile-item');
    let visibleCount = 0;

    const filterRow = (el) => {
      const rowStatus = el.dataset.status;
      const rowType = el.dataset.type;
      const rowStep = el.dataset.step || '';
      const rowDept = el.dataset.dept || '';
      const rowSearch = el.dataset.search || '';

      const matchStatus = (currentMyStatus === 'all' || rowStatus === currentMyStatus);
      const matchType = (currentMyType === 'all' || rowType === currentMyType);
      const matchStep = (!stepVal || rowStep.includes(stepVal));
      const matchDept = (!deptVal || rowDept === deptVal);
      const matchSearch = (!finalSearch || rowSearch.includes(finalSearch));

      if (matchStatus && matchType && matchStep && matchDept && matchSearch) {
        el.style.display = '';
        return true;
      } else {
        el.style.display = 'none';
        return false;
      }
    };

    rows.forEach(r => {
      if (filterRow(r)) visibleCount++;
    });
    mobileCards.forEach(c => filterRow(c));

    const lbl = document.getElementById('lblMyDisplayCount');
    if (lbl) lbl.innerText = visibleCount;

    const myFooter = document.getElementById('myFooterShowingInfo');
    if (myFooter) {
      myFooter.innerText = `แสดง 1–${visibleCount} จาก ${rows.length} รายการ`;
    }
  }

  function resetMyFilters() {
    if (document.getElementById('mySearchInput')) document.getElementById('mySearchInput').value = '';
    if (document.getElementById('myTableQuickSearch')) document.getElementById('myTableQuickSearch').value = '';
    if (document.getElementById('myStepSelect')) document.getElementById('myStepSelect').value = '';
    if (document.getElementById('myDeptSelect')) document.getElementById('myDeptSelect').value = '';
    currentMyStatus = 'all';
    currentMyType = 'all';
    document.querySelectorAll('#viewMyRequestsSection .stat-filter-card').forEach(card => {
      card.classList.remove('active-pending', 'active-approved', 'active-returned', 'active-rejected');
    });
    filterMyType('all');
  }

  if (document.getElementById('mySearchInput')) {
    document.getElementById('mySearchInput').addEventListener('input', applyMyAllFilters);
  }

  // --- Show Front Workflow 6 Steps Modal ---
  function showFrontWorkflowModal(record) {
    if (!record) return;

    // Header info
    document.getElementById('modalDarNoHeader').innerText = record.dar_no || '-';
    document.getElementById('modalDarNoAlert').innerText = record.dar_no || '-';

    const statusText = record.status_label || record.status || 'รอเจ้าหน้าที่ DI ตรวจสอบ';
    document.getElementById('modalStatusBadgeHeader').innerText = statusText;
    document.getElementById('modalStatusBadgeHeader').className = 'badge bg-' + (record.status_badge || 'warning') + ' text-dark';
    document.getElementById('modalBottomStatus').innerText = statusText;

    // 1. Highlight Request Type
    const cardNew = document.getElementById('modalCardTypeNew');
    const cardRevise = document.getElementById('modalCardTypeRevise');
    const cardCancel = document.getElementById('modalCardTypeCancel');
    const existingDocSection = document.getElementById('modalExistingDocSection');

    [cardNew, cardRevise, cardCancel].forEach(card => {
      if (card) card.className = 'dar-type-card';
    });

    const actionType = (record.action_type || '').toLowerCase();
    if (actionType.includes('revise') || actionType.includes('แก้ไข') || actionType.includes('เปลี่ยนแปลง')) {
      if (cardRevise) cardRevise.className = 'dar-type-card card-selected-revise';
      if (existingDocSection) existingDocSection.style.display = 'block';
      document.getElementById('modalExistingDocName').value = (record.doc_code || '') + ' : ' + (record.doc_name || '');
      document.getElementById('modalExistingDocRev').value = 'Rev.' + (record.rev_no || '01');
    } else if (actionType.includes('cancel') || actionType.includes('ยกเลิก') || actionType.includes('ทำลาย')) {
      if (cardCancel) cardCancel.className = 'dar-type-card card-selected-cancel';
      if (existingDocSection) existingDocSection.style.display = 'block';
      document.getElementById('modalExistingDocName').value = (record.doc_code || '') + ' : ' + (record.doc_name || '');
      document.getElementById('modalExistingDocRev').value = 'Rev.' + (record.rev_no || '00');
    } else {
      if (cardNew) cardNew.className = 'dar-type-card card-selected-new';
      if (existingDocSection) existingDocSection.style.display = 'none';
    }

    // 2. Document Information Fields
    document.getElementById('modalDocName').value = record.doc_name || '-';
    document.getElementById('modalDocType').value = record.doc_type || '-';
    document.getElementById('modalDocOwner').value = record.requester_name || '{{ $filterUserName ?? "กิตติพัฒน์ มานุช" }}';
    document.getElementById('modalDept').value = record.department || '-';
    document.getElementById('modalPlant').value = record.plant || 'All Factories (ทุกโรงงาน)';
    document.getElementById('modalTargetDate').value = record.target_effective_date || '-';
    document.getElementById('modalRelatedCode').value = record.doc_code || '-';
    document.getElementById('modalReason').value = record.remark || 'ไม่มีการระบุ';

    const changeDesc = record.change_description;
    const changeWrapper = document.getElementById('modalChangeDescWrapper');
    if (changeDesc && changeDesc.trim() !== '') {
      if (changeWrapper) changeWrapper.style.display = 'block';
      document.getElementById('modalChangeDesc').value = changeDesc;
    } else {
      if (changeWrapper) changeWrapper.style.display = 'none';
    }

    // 3. File Attachments
    document.getElementById('modalFileName').innerText = record.file_name || 'document_attachment.pdf';
    document.getElementById('modalFileSize').innerText = 'ขนาด ' + (record.file_size || '1.8 MB') + ' • พร้อมอัปโหลด';

    // 4. Workflow Timeline (6 Steps)
    const timelineContainer = document.getElementById('modalWorkflowTimeline');
    const history = record.workflow_history || [];

    let stepsToRender = history;
    if (!stepsToRender || stepsToRender.length === 0) {
      stepsToRender = [
        {
          step_name: '1. Originator (ผู้ขอ)',
          title: 'ผู้ยื่นคำขอขึ้นทะเบียน',
          approver_name: record.requester_name || '{{ $filterUserName ?? "กิตติพัฒน์ มานุช" }}',
          approver_role: 'ผู้จัดทำเอกสาร (Originator)',
          timestamp: (record.created_at || '21/10/2026') + ' น.',
          status: 'Done',
          comment: 'กรอกข้อมูลและแนบไฟล์เพื่อส่งคำขอ'
        },
        {
          step_name: '2. HA Review',
          title: 'เจ้าหน้าที่ควบคุมเอกสาร (DI / DCC)',
          approver_name: 'คุณสมศรี เจริญสุข',
          approver_role: 'Document Controller (DCC / HA)',
          timestamp: 'กำลังดำเนินการ',
          status: 'In Progress',
          comment: 'ตรวจสอบความถูกต้องและรูปแบบเอกสาร'
        },
        {
          step_name: '3. QMR Approval',
          title: 'ตัวแทนฝ่ายบริหารคุณภาพ (QMR)',
          approver_name: 'คุณพิชัย ธรรมรักษา',
          approver_role: 'Quality Management Representative (QMR)',
          timestamp: '-',
          status: 'Pending',
          comment: 'พิจารณาอนุมัติตามระบบบริหารคุณภาพ'
        },
        {
          step_name: '4. CEO Approval',
          title: 'ประธานเจ้าหน้าที่บริหาร (CEO)',
          approver_name: 'คุณธีระชัย พัฒนกุล',
          approver_role: 'Chief Executive Officer (CEO)',
          timestamp: '-',
          status: 'Pending',
          comment: 'อนุมัติขั้นสุดท้ายสำหรับการบังคับใช้'
        },
        {
          step_name: '5. QMES Code & Publish',
          title: 'ออกรหัสเอกสารและเผยแพร่',
          approver_name: 'ระบบควบคุมเอกสาร QMES',
          approver_role: 'Document Center System',
          timestamp: '-',
          status: 'Pending',
          comment: 'สร้างรหัสเอกสารอัตโนมัติและเผยแพร่'
        },
        {
          step_name: '6. แจกจ่าย & รับทราบ',
          title: 'แจกจ่ายและลงนามรับทราบ',
          approver_name: 'หัวหน้าแผนกและผู้เกี่ยวข้อง',
          approver_role: 'Department Head / Custodian',
          timestamp: '-',
          status: 'Pending',
          comment: 'ส่งมอบให้แผนกที่เกี่ยวข้องลงนามรับทราบ'
        }
      ];
    }

    let timelineHtml = '';
    stepsToRender.forEach((step) => {
      let itemClass = '';
      let badgeHtml = '';

      if (step.status === 'Done') {
        itemClass = 'step-done';
        badgeHtml = '<span class="badge" style="background-color: #28c76f; color: #fff; font-size: 0.65rem;">อนุมัติแล้ว</span>';
      } else if (step.status === 'In Progress') {
        itemClass = 'step-active';
        badgeHtml = '<span class="badge" style="background-color: #f59e0b; color: #fff; font-size: 0.65rem;">กำลังทำรายการ</span>';
      } else {
        badgeHtml = '<span class="badge" style="background-color: #e2e8f0; color: #64748b; font-size: 0.65rem;">รอดำเนินการ</span>';
      }

      const stepTitle = step.step_name || (step.step + ': ' + step.title);
      const approverName = step.approver_name || step.actor || 'รอการมอบหมาย';
      const approverRole = step.approver_role || '';
      const timestamp = step.timestamp || '-';
      const comment = step.comment || step.action || '';

      timelineHtml += `
      <li class="workflow-item ${itemClass}">
        <span class="workflow-point"></span>
        <div class="workflow-content">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <h6 class="fw-bold mb-0 ${step.status === 'In Progress' ? 'text-warning' : (step.status === 'Done' ? 'text-success' : 'text-dark')}">
              ${stepTitle}
            </h6>
            ${badgeHtml}
          </div>
          <div class="mt-1 small" style="font-size: 0.78rem;">
            <div class="d-flex align-items-center text-dark">
              <i class="ti tabler-user me-1 text-primary"></i>
              <span><strong>ผู้อนุมัติ:</strong> ${approverName} ${approverRole ? '<span class="text-muted">(' + approverRole + ')</span>' : ''}</span>
            </div>
            <div class="d-flex align-items-center text-muted mt-0_5">
              <i class="ti tabler-calendar-time me-1 text-warning"></i>
              <span><strong>เมื่อ:</strong> ${timestamp}</span>
            </div>
            ${comment ? `
              <div class="text-secondary mt-1 ps-2 border-start border-2 border-secondary border-opacity-50" style="font-size: 0.75rem;">
                ${comment}
              </div>
            ` : ''}
          </div>
        </div>
      </li>
      `;
    });

    timelineContainer.innerHTML = timelineHtml;

    const modal = new bootstrap.Modal(document.getElementById('frontWorkflowModal'));
    modal.show();
  }

  // --- Approvals Filter Functions ---
  const statusMeta = {
    'pending': { label: 'รออนุมัติ', count: {{ $countPending }}, color: 'warning' },
    'approved': { label: 'อนุมัติแล้ว', count: {{ $countApproved }}, color: 'success' },
    'returned': { label: 'ส่งกลับแก้ไข', count: {{ $countReturned }}, color: 'info' },
    'rejected': { label: 'Reject (ปฏิเสธ/ยกเลิก)', count: {{ $countRejected }}, color: 'danger' }
  };

  function selectStatus(status) {
    currentStatus = status;

    // 1. Update Cards active highlight
    document.querySelectorAll('#viewApprovalsSection .stat-filter-card').forEach(card => {
      card.classList.remove('active-pending', 'active-approved', 'active-returned', 'active-rejected');
      if (card.dataset.status === status) {
        card.classList.add(`active-${status}`);
      }
    });

    // 2. Update status indicator badge next to count
    const meta = statusMeta[status] || statusMeta['pending'];
    const lblStatusEl = document.getElementById('lblDisplayStatus');
    if (lblStatusEl) {
      lblStatusEl.className = `badge bg-${meta.color} ${meta.color === 'warning' ? 'text-dark' : 'text-white'} ms-1`;
      lblStatusEl.innerText = meta.label;
    }

    applyAllFilters();
  }

  function filterByStatus(status, el) {
    selectStatus(status);
  }

  function filterByCategory(cat) {
    currentCategory = cat;
    
    // Update button styling
    document.querySelectorAll('#viewApprovalsSection .category-pill-btn').forEach(btn => {
      btn.classList.remove('active', 'btn-primary');
      if (!btn.classList.contains('btn-outline-primary') && !btn.classList.contains('btn-outline-warning') && !btn.classList.contains('btn-outline-info')) {
        btn.classList.add('btn-outline-secondary');
      }
    });

    if (cat === 'all') {
      document.getElementById('btnCatAll').classList.add('active', 'btn-primary');
    } else if (cat === 'dar') {
      document.getElementById('btnCatDar').classList.add('active', 'btn-primary');
    } else if (cat === 'calibration') {
      document.getElementById('btnCatCal').classList.add('active');
    } else if (cat === 'related') {
      document.getElementById('btnCatRel').classList.add('active');
    }

    applyAllFilters();
  }

  function applyAllFilters() {
    const searchInput = document.getElementById('searchInput');
    const searchVal = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';
    const stepVal = document.getElementById('stepSelect') ? document.getElementById('stepSelect').value : '';
    const deptVal = document.getElementById('deptSelect') ? document.getElementById('deptSelect').value : '';

    const rows = document.querySelectorAll('.approval-row-item');
    let visibleCount = 0;

    rows.forEach(row => {
      const rowCat = row.dataset.cat;
      const rowStep = row.dataset.step;
      const rowDept = row.dataset.dept;
      const rowSearch = row.dataset.search || '';
      const rowStatus = row.dataset.status || 'pending';

      const matchStatus = (!currentStatus || rowStatus === currentStatus);
      const matchCat = (currentCategory === 'all' || rowCat === currentCategory);
      const matchStep = (!stepVal || rowStep === stepVal);
      const matchDept = (!deptVal || rowDept === deptVal);
      const matchSearch = (!searchVal || rowSearch.includes(searchVal));

      if (matchStatus && matchCat && matchStep && matchDept && matchSearch) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    const meta = statusMeta[currentStatus] || statusMeta['pending'];
    const lblCount = document.getElementById('lblDisplayCount');
    if (lblCount) lblCount.innerText = visibleCount;
    const footerInfo = document.getElementById('footerShowingInfo');
    if (footerInfo) footerInfo.innerText = `แสดง 1–${visibleCount} จาก ${meta.count} รายการ (${meta.label})`;

    const noDataEl = document.getElementById('tableNoDataState');
    if (noDataEl) {
      if (visibleCount === 0) {
        noDataEl.classList.remove('d-none');
      } else {
        noDataEl.classList.add('d-none');
      }
    }
  }

  function resetAllFilters() {
    if (document.getElementById('searchInput')) document.getElementById('searchInput').value = '';
    if (document.getElementById('tableQuickSearch')) document.getElementById('tableQuickSearch').value = '';
    if (document.getElementById('stepSelect')) document.getElementById('stepSelect').value = '';
    if (document.getElementById('deptSelect')) document.getElementById('deptSelect').value = '';
    currentCategory = 'all';
    
    document.querySelectorAll('#viewApprovalsSection .category-pill-btn').forEach(btn => btn.classList.remove('active'));
    if (document.getElementById('btnCatAll')) document.getElementById('btnCatAll').classList.add('active');

    selectStatus('pending');
  }

  if (document.getElementById('searchInput')) {
    document.getElementById('searchInput').addEventListener('input', applyAllFilters);
  }

  // --- Modal Approval Decision ---
  function openApprovalModal(data) {
    if (typeof data === 'string') {
      try { data = JSON.parse(data); } catch(e) { data = { id: data }; }
    }
    activeModalData = data;

    document.getElementById('m_req_id').innerText = data.id || '-';
    document.getElementById('m_title').innerText = data.title || '-';
    document.getElementById('m_sub_title').innerText = data.sub_title || '-';
    document.getElementById('m_requester').innerText = data.requester || '-';
    document.getElementById('m_dept').innerText = data.dept || '-';
    document.getElementById('m_related_docs').innerText = data.related_docs || 'ไม่มีเอกสารแนบ';
    document.getElementById('m_detail_text').innerText = data.detail_text || '-';
    document.getElementById('m_date').innerText = data.date || '-';
    document.getElementById('m_aging').innerText = data.aging !== undefined ? data.aging : '-';
    document.getElementById('m_comment').value = '';

    const catBadge = document.getElementById('m_cat_badge');
    catBadge.className = `badge bg-${data.category_badge || 'primary'} px-3 py-1.5`;
    catBadge.innerText = data.category_label || 'คำขอทั่วไป';

    const stepBadge = document.getElementById('m_step_badge');
    stepBadge.className = `badge ${data.step_badge || 'bg-info'} px-3 py-1.5`;
    stepBadge.innerText = data.step || 'รออนุมัติ';

    const stepStr = (data.step || '').toLowerCase();
    const isStep2 = stepStr.includes('qmr') || stepStr.includes('step 2') || stepStr.includes('step2') || data.step_number === 2;
    const isStep3 = stepStr.includes('ceo') || stepStr.includes('step 3') || stepStr.includes('step3') || data.step_number === 3;

    // Dynamic Step Banner & Button Styling
    const instructEl = document.getElementById('m_step_instruction');
    const approveBtn = document.getElementById('m_btn_approve');
    const approveBtnText = document.getElementById('m_btn_approve_text');

    if (instructEl) {
      if (isStep2) {
        instructEl.className = 'alert alert-info d-flex align-items-center gap-3 p-3 mb-3 border border-info rounded-3 shadow-xs';
        instructEl.innerHTML = `
          <div class="d-flex align-items-center justify-content-center bg-info text-white rounded-circle flex-shrink-0" style="width: 38px; height: 38px;">
            <i class="ti tabler-shield-check fs-4"></i>
          </div>
          <div>
            <div class="fw-bold text-dark mb-0.5">เงื่อนไข STEP 2: เจ้าหน้าที่ QMR ตรวจสอบ</div>
            <div class="small text-muted">เจ้าหน้าที่ QMR ทำการตรวจสอบความถูกต้องก่อนกดส่งข้อมูลใน STEP 3 (CEO) หรือสามารถกดยกเลิกได้</div>
          </div>
        `;
      } else if (isStep3) {
        instructEl.className = 'alert alert-success d-flex align-items-center gap-3 p-3 mb-3 border border-success rounded-3 shadow-xs';
        instructEl.innerHTML = `
          <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle flex-shrink-0" style="width: 38px; height: 38px;">
            <i class="ti tabler-mail-forward fs-4"></i>
          </div>
          <div>
            <div class="fw-bold text-dark mb-0.5">เงื่อนไข STEP 3: CEO อนุมัติ &amp; แจ้งเตือนเมลอัตโนมัติ</div>
            <div class="small text-muted">CEO ทำการกดอนุมัติเอกสารหรือสื่อสารสนเทศ เอกสารจะถูกส่งแจ้งเตือนให้กับหน่วยงานที่เกี่ยวข้องรับทราบผ่านอีเมลอัตโนมัติ</div>
          </div>
        `;
      } else {
        instructEl.className = 'mb-3 d-none';
        instructEl.innerHTML = '';
      }
    }

    if (approveBtn && approveBtnText) {
      if (isStep2) {
        approveBtn.className = 'btn btn-info text-white px-4 fw-bold shadow-xs';
        approveBtnText.innerText = '✓ QMR อนุมัติส่ง STEP 3';
      } else if (isStep3) {
        approveBtn.className = 'btn btn-success px-4 fw-bold shadow-xs';
        approveBtnText.innerText = '✓ CEO อนุมัติ & ส่งอีเมลแจ้งเตือน';
      } else {
        approveBtn.className = 'btn btn-success px-4 fw-bold shadow-xs';
        approveBtnText.innerText = '✓ อนุมัติคำขอ (Approve)';
      }
    }

    const formEl = document.getElementById('modalReviewerForm');
    const actionsEl = document.getElementById('modalDecisionActions');
    const auditEl = document.getElementById('modalAuditLog');
    const auditBadge = document.getElementById('modalAuditBadge');
    const auditBox = document.getElementById('modalAuditStatusBox');
    const auditNote = document.getElementById('modalAuditNote');

    if (data.status === 'pending') {
      if (formEl) formEl.classList.remove('d-none');
      if (actionsEl) actionsEl.classList.remove('d-none');
      if (auditEl) auditEl.classList.add('d-none');
    } else {
      if (formEl) formEl.classList.add('d-none');
      if (actionsEl) actionsEl.classList.add('d-none');
      if (auditEl) auditEl.classList.remove('d-none');

      if (data.status === 'approved') {
        auditBadge.className = 'badge bg-success';
        auditBadge.innerText = 'อนุมัติเรียบร้อยแล้ว (Approved)';
        auditBox.className = 'p-3 rounded-3 bg-label-success border border-success';
        auditNote.innerText = data.detail_text || 'คำขอนี้ได้รับการตรวจสอบและลงนามอนุมัติประกาศใช้เป็นที่เรียบร้อย';
      } else if (data.status === 'returned') {
        auditBadge.className = 'badge bg-info';
        auditBadge.innerText = 'ส่งกลับแก้ไข (Returned)';
        auditBox.className = 'p-3 rounded-3 bg-label-info border border-info';
        auditNote.innerText = data.detail_text || 'คำขอนี้ถูกส่งกลับไปยังผู้ยื่นคำขอเพื่อดำเนินการแก้ไขเพิ่มเติม';
      } else if (data.status === 'rejected') {
        auditBadge.className = 'badge bg-danger';
        auditBadge.innerText = 'ปฏิเสธคำขอ (Rejected)';
        auditBox.className = 'p-3 rounded-3 bg-label-danger border border-danger';
        auditNote.innerText = data.detail_text || 'คำขอนี้ไม่ผ่านการอนุมัติหรือถูกยกเลิก';
      }
    }

    const modal = new bootstrap.Modal(document.getElementById('modalReviewApproval'));
    modal.show();
  }

  // Direct Approve from Table or Modal
  function quickApprove(item, type) {
    if (typeof item === 'string') {
      try { item = JSON.parse(item); } catch(e) { item = { id: item }; }
    }

    const stepStr = (item.step || '').toLowerCase();
    const isStep2 = type === 'step2' || stepStr.includes('qmr') || stepStr.includes('step 2') || stepStr.includes('step2') || item.step_number === 2;
    const isStep3 = type === 'step3' || stepStr.includes('ceo') || stepStr.includes('step 3') || stepStr.includes('step3') || item.step_number === 3;

    let title = 'ยืนยันการอนุมัติคำขอ';
    let confirmBtnText = '✓ ยืนยันอนุมัติ';
    let confirmBtnColor = '#28c76f';
    let instructionHtml = '';
    let placeholder = 'ระบุความเห็นเพิ่มเติม...';

    if (isStep2) {
      title = 'QMR ตรวจสอบ & อนุมัติส่ง STEP 3';
      confirmBtnText = '✓ ยืนยัน QMR ส่งต่อ STEP 3';
      confirmBtnColor = '#00cfe8';
      placeholder = 'เจ้าหน้าที่ QMR ตรวจสอบความถูกต้องตามมาตรฐานแล้ว เห็นชอบส่งให้ CEO พิจารณาลงนามอนุมัติ';
      instructionHtml = `
        <div class="alert alert-info d-flex align-items-center gap-2 py-2 px-3 mb-3 small text-start">
          <i class="ti tabler-shield-check fs-4 flex-shrink-0"></i>
          <div><strong>STEP 2 (QMR ตรวจสอบ):</strong> เจ้าหน้าที่ QMR ทำการตรวจสอบความถูกต้องก่อนกดส่งข้อมูลใน STEP 3 (CEO) หรือสามารถกดยกเลิกได้</div>
        </div>
      `;
    } else if (isStep3) {
      title = 'CEO อนุมัติเอกสาร & แจ้งเตือนเมล';
      confirmBtnText = '✓ CEO ลงนามอนุมัติ & ส่งเมล';
      confirmBtnColor = '#28c76f';
      placeholder = 'อนุมัติให้ประกาศใช้เอกสารอย่างเป็นทางการ';
      instructionHtml = `
        <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 mb-3 small text-start">
          <i class="ti tabler-mail-forward fs-4 flex-shrink-0"></i>
          <div><strong>STEP 3 (CEO):</strong> CEO ทำการกดอนุมัติเอกสารหรือสื่อสารสนเทศ เอกสารจะถูกส่งแจ้งเตือนให้กับหน่วยงานที่เกี่ยวข้องรับทราบทางอีเมลอัตโนมัติ</div>
        </div>
      `;
    }

    Swal.fire({
      title: title,
      html: `
        ${instructionHtml}
        <div class="text-start p-3 bg-light rounded-3 mb-3 small border">
          <div><strong class="text-dark">DAR / Request No:</strong> <span class="font-monospace text-primary fw-bold">${item.id}</span></div>
          <div><strong class="text-dark">ชื่อเอกสาร:</strong> ${item.title || '-'}</div>
          <div><strong class="text-dark">ผู้ขอ:</strong> ${item.requester || '-'} (${item.dept || '-'})</div>
        </div>
        <div class="text-start mb-1 small fw-bold text-dark">บันทึกความเห็น / หมายเหตุเพิ่มเติม (ไม่บังคับ):</div>
        <textarea id="swalApproveComment" class="form-control form-control-sm" rows="3" placeholder="${placeholder}"></textarea>
      `,
      icon: isStep3 ? 'success' : 'question',
      showCancelButton: true,
      confirmButtonText: confirmBtnText,
      cancelButtonText: 'ปิด',
      confirmButtonColor: confirmBtnColor,
      cancelButtonColor: '#82868b',
      reverseButtons: true,
      customClass: {
        popup: 'rounded-4 shadow-lg border-0'
      },
      preConfirm: () => {
        const commentInput = document.getElementById('swalApproveComment');
        return commentInput ? commentInput.value.trim() : '';
      }
    }).then((result) => {
      if (result.isConfirmed) {
        executeDecision(item, 'approve', result.value, isStep3);
      }
    });
  }

  // Direct Cancel / Reject
    // Direct Delete from Database
  function deleteItem(item) {
    if (typeof item === 'string') {
      try { item = JSON.parse(item); } catch(e) { item = { id: item }; }
    }
    const id = item.backend_id || item.id;
    const cat = item.category || 'dar';

    Swal.fire({
      title: 'ยืนยันการลบข้อมูล?',
      html: `
        <div class="text-start p-3 bg-light rounded-3 mb-2 small border">
          <div><strong class="text-dark">รหัสรายการ:</strong> <span class="font-monospace text-danger fw-bold">${item.id}</span></div>
          <div><strong class="text-dark">ชื่อรายการ:</strong> ${item.title || '-'}</div>
          <div><strong class="text-dark">หมวดหมู่:</strong> ${item.category_label || '-'}</div>
        </div>
        <p class="text-danger small mb-0 fw-bold"><i class="ti tabler-alert-triangle me-1"></i>คำเตือน: ข้อมูลจะถูกลบออกจากฐานข้อมูล MySQL อย่างถาวร ไม่สามารถกู้คืนได้</p>
      `,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: '✓ ยืนยันลบออกจากฐานข้อมูล',
      cancelButtonText: 'ยกเลิก',
      confirmButtonColor: '#ea5455',
      cancelButtonColor: '#82868b',
      reverseButtons: true,
      customClass: {
        popup: 'rounded-4 shadow-lg border-0'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: 'กำลังลบข้อมูล...',
          text: 'ระบบกำลังนำข้อมูลออกจากฐานข้อมูล MySQL',
          allowOutsideClick: false,
          didOpen: () => Swal.showLoading()
        });

        fetch(`/dar/${encodeURIComponent(id)}/delete`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          }
        })
        .then(async res => {
          const data = await res.json().catch(() => ({}));
          if (res.status === 401) {
            Swal.fire({
              icon: 'warning',
              title: 'ต้องเข้าสู่ระบบก่อนทำรายการ',
              text: data.message || 'กรุณาเข้าสู่ระบบด้วยบัญชีผู้มีสิทธิ์อนุมัติ/จัดการข้อมูลก่อนดำเนินการ',
              showCancelButton: true,
              confirmButtonText: 'ไปหน้าเข้าสู่ระบบ',
              cancelButtonText: 'ปิด',
              confirmButtonColor: '#7367f0',
              customClass: { popup: 'rounded-4 shadow-lg' }
            }).then((loginRes) => {
              if (loginRes.isConfirmed) {
                window.location.href = '{{ url('/auth/login-basic') }}';
              }
            });
            return;
          }
          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: 'ลบข้อมูลสำเร็จ!',
              text: data.message || 'ลบข้อมูลออกจากฐานข้อมูลเรียบร้อยแล้ว',
              timer: 1600,
              showConfirmButton: false,
              customClass: { popup: 'rounded-4 shadow-lg' }
            }).then(() => {
              window.location.reload();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'ไม่สามารถลบข้อมูลได้',
              text: data.message || 'เกิดข้อผิดพลาดในการลบข้อมูล',
              confirmButtonText: 'ตกลง',
              customClass: { popup: 'rounded-4 shadow-lg' }
            });
          }
        })
        .catch(err => {
          Swal.fire({
            icon: 'error',
            title: 'เกิดข้อผิดพลาดในการเชื่อมต่อ',
            text: 'ไม่สามารถติดต่อเซิร์ฟเวอร์ได้ กรุณาลองใหม่อีกครั้ง',
            confirmButtonText: 'ตกลง',
            customClass: { popup: 'rounded-4 shadow-lg' }
          });
        });
      }
    });
  }

  function quickReject(item) {
    if (typeof item === 'string') {
      try { item = JSON.parse(item); } catch(e) { item = { id: item }; }
    }

    Swal.fire({
      title: 'ยกเลิก / ปฏิเสธคำขอ (Cancel / Reject)',
      html: `
        <div class="text-start p-3 bg-light rounded-3 mb-3 small border">
          <div><strong class="text-dark">DAR / Request No:</strong> <span class="font-monospace text-danger fw-bold">${item.id}</span></div>
          <div><strong class="text-dark">ชื่อเอกสาร:</strong> ${item.title || '-'}</div>
          <div><strong class="text-dark">ขั้นตอนปัจจุบัน:</strong> ${item.step || '-'}</div>
        </div>
        <div class="text-start mb-1 small fw-bold text-danger">ระบุเหตุผลในการยกเลิก / ปฏิเสธคำขอ *:</div>
        <textarea id="swalRejectReason" class="form-control form-control-sm" rows="3" placeholder="ระบุเหตุผลความจำเป็นในการยกเลิกหรือปฏิเสธคำขอนี้..."></textarea>
      `,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: '✕ ยืนยันยกเลิกคำขอ',
      cancelButtonText: 'ปิด',
      confirmButtonColor: '#ea5455',
      cancelButtonColor: '#82868b',
      reverseButtons: true,
      customClass: {
        popup: 'rounded-4 shadow-lg border-0'
      },
      preConfirm: () => {
        const reason = document.getElementById('swalRejectReason')?.value.trim();
        if (!reason) {
          Swal.showValidationMessage('กรุณาระบุเหตุผลในการยกเลิกคำขอ');
          return false;
        }
        return reason;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        executeDecision(item, 'cancel', result.value);
      }
    });
  }

  // Execute Action via AJAX or Client-side State
  function executeDecision(item, action, comment, isStep3 = false) {
    Swal.fire({
      title: 'กำลังประมวลผล...',
      text: 'กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูลขั้นตอน Workflow',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    const backendId = item.backend_id || (item.id && !item.id.startsWith('DAR-') && !item.id.startsWith('REQ-') ? item.id : null);
    if (backendId) {
      fetch(`/dar/${encodeURIComponent(backendId)}/action`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          action: action === 'reject' ? 'cancel' : action,
          comment: comment || ''
        })
      })
      .then(async res => {
        const data = await res.json().catch(() => ({}));
        if (res.status === 401) {
          Swal.fire({
            icon: 'warning',
            title: 'ต้องเข้าสู่ระบบก่อนดำเนินการ',
            text: data.message || 'กรุณาเข้าสู่ระบบด้วยบัญชีผู้มีสิทธิ์อนุมัติก่อนทำรายการ',
            showCancelButton: true,
            confirmButtonText: 'ไปหน้าเข้าสู่ระบบ',
            cancelButtonText: 'ปิด',
            confirmButtonColor: '#7367f0',
            customClass: { popup: 'rounded-4 shadow-lg' }
          }).then((loginRes) => {
            if (loginRes.isConfirmed) {
              window.location.href = '{{ url('/auth/login-basic') }}';
            }
          });
          return;
        }
        if (data.success) {
          showSuccessAndRefresh(item, action, data.message || 'ดำเนินการเรียบร้อยแล้ว', isStep3);
        } else {
          Swal.fire({
            icon: 'error',
            title: 'ไม่สามารถดำเนินการได้',
            text: data.message || 'เกิดข้อผิดพลาดในการบันทึกข้อมูล',
            confirmButtonText: 'ตกลง',
            customClass: { popup: 'rounded-4 shadow-lg' }
          });
        }
      })
      .catch(err => {
        Swal.fire({
          icon: 'error',
          title: 'เกิดข้อผิดพลาดในการเชื่อมต่อ',
          text: 'ไม่สามารถติดต่อเซิร์ฟเวอร์ได้ กรุณาลองใหม่อีกครั้ง',
          confirmButtonText: 'ตกลง',
          customClass: { popup: 'rounded-4 shadow-lg' }
        });
      });
    } else {
      setTimeout(() => {
        let msg = '';
        if (action === 'approve') {
          if (isStep3) {
            msg = `CEO ลงนามอนุมัติเอกสาร ${item.id} เรียบร้อยแล้ว! ระบบได้ส่งอีเมลแจ้งเตือนการประกาศใช้ไปยังทุกหน่วยงานตามมาตรฐาน SS-MS-04 เรียบร้อยแล้ว`;
          } else {
            msg = `เจ้าหน้าที่ QMR ตรวจสอบความถูกต้องและอนุมัติส่ง ${item.id} ไปยัง STEP 3 (CEO) เรียบร้อยแล้ว`;
          }
        } else if (action === 'return') {
          msg = `ส่งกลับคำขอ ${item.id} ให้ผู้ยื่นคำขอดำเนินการแก้ไขเรียบร้อยแล้ว`;
        } else {
          msg = `ยกเลิก / ปฏิเสธคำขอ ${item.id} เรียบร้อยแล้ว`;
        }
        showSuccessAndRefresh(item, action, msg, isStep3);
      }, 500);
    }
  }

  function showSuccessAndRefresh(item, action, message, isStep3) {
    Swal.fire({
      icon: 'success',
      title: 'ดำเนินการสำเร็จ!',
      html: `<div class="small text-muted mb-2">${message}</div>`,
      confirmButtonText: 'ตกลง',
      confirmButtonColor: '#28c76f',
      customClass: { popup: 'rounded-4 shadow-lg' }
    }).then(() => {
      const targetRow = document.querySelector(`.approval-row-item[data-id="${item.id}"]`);
      if (targetRow) {
        if (action === 'approve') {
          if (isStep3) {
            targetRow.setAttribute('data-status', 'approved');
            const stepCol = targetRow.cells[6];
            if (stepCol) stepCol.innerHTML = '<span class="badge bg-label-success px-2 py-1" style="font-size: 0.78rem;"><i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว</span>';
            const actionCol = targetRow.cells[9];
            if (actionCol) {
              actionCol.className = 'text-center col-sticky-action';
              actionCol.innerHTML = '<span class="badge bg-label-success py-1 px-2.5" style="font-size: 0.76rem;"><i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว (ส่งเมลสำเร็จ)</span>';
            }
          } else {
            item.step = 'CEO Approval';
            item.step_number = 3;
            targetRow.setAttribute('data-step', 'CEO Approval');
            const stepCol = targetRow.cells[6];
            if (stepCol) stepCol.innerHTML = '<span class="badge bg-primary px-2 py-1 text-white" style="font-size: 0.78rem;">CEO Approval</span>';
            const jsonRow = JSON.stringify(item).replace(/"/g, '&quot;');
            const actionCol = targetRow.cells[9];
            if (actionCol) {
              actionCol.className = 'text-center col-sticky-action';
              actionCol.style.width = '260px';
              actionCol.style.minWidth = '250px';
              actionCol.style.paddingRight = '1.25rem';
              actionCol.innerHTML = `
                <div class="d-inline-flex align-items-center flex-nowrap justify-content-center text-nowrap" style="gap: 6px !important;">
                  <button type="button" class="btn btn-sm btn-icon btn-outline-secondary rounded-2 shadow-2xs" onclick='openApprovalModal(${jsonRow})' title="ตรวจสอบรายละเอียด" style="width: 30px; height: 30px; padding: 0;">
                    <i class="ti tabler-eye fs-6"></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-danger px-2 py-1 text-white shadow-2xs rounded-2 fw-medium text-nowrap d-inline-flex align-items-center gap-1" onclick='quickReject(${jsonRow})' title="ยกเลิก / ปฏิเสธคำขอ" style="font-size: 0.78rem;">
                    <i class="ti tabler-x" style="font-size: 0.8rem;"></i><span>ยกเลิก</span>
                  </button>
                  <button type="button" class="btn btn-sm btn-success px-2 py-1 text-white shadow-2xs rounded-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1" onclick='quickApprove(${jsonRow}, "step3")' title="CEO ลงนามอนุมัติเอกสาร &amp; ส่งอีเมลแจ้งเตือนหน่วยงาน" style="font-size: 0.78rem;">
                    <i class="ti tabler-circle-check" style="font-size: 0.8rem;"></i><span>CEO อนุมัติ &amp; ส่งเมล</span>
                  </button>
                </div>
              `;
            }
          }
        } else if (action === 'return') {
          targetRow.setAttribute('data-status', 'returned');
          const stepCol = targetRow.cells[6];
          if (stepCol) stepCol.innerHTML = '<span class="badge bg-label-warning px-2 py-1" style="font-size: 0.78rem;"><i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข</span>';
          const actionCol = targetRow.cells[9];
          if (actionCol) {
            actionCol.className = 'text-center col-sticky-action';
            actionCol.innerHTML = '<span class="badge bg-label-warning py-1 px-2.5" style="font-size: 0.76rem;"><i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไขแล้ว</span>';
          }
        } else {
          targetRow.setAttribute('data-status', 'rejected');
          const stepCol = targetRow.cells[6];
          if (stepCol) stepCol.innerHTML = '<span class="badge bg-label-danger px-2 py-1" style="font-size: 0.78rem;"><i class="ti tabler-x me-1"></i>Reject ปฏิเสธ</span>';
          const actionCol = targetRow.cells[9];
          if (actionCol) {
            actionCol.className = 'text-center col-sticky-action';
            actionCol.innerHTML = '<span class="badge bg-label-danger py-1 px-2.5" style="font-size: 0.76rem;"><i class="ti tabler-x me-1"></i>ยกเลิกแล้ว</span>';
          }
        }
      }
    });
  }

  function submitDecision(action) {
    if (!activeModalData) return;
    const reqId = activeModalData.id;
    const comment = document.getElementById('m_comment').value.trim();

    if ((action === 'reject' || action === 'cancel') && !comment) {
      Swal.fire({
        icon: 'warning',
        title: 'กรุณาระบุเหตุผล',
        text: 'กรุณาระบุความเห็นหรือเหตุผลในการปฏิเสธ / ยกเลิกคำขอ',
        confirmButtonText: 'ตกลง',
        customClass: { popup: 'rounded-4 shadow-lg' }
      });
      return;
    }
    if (action === 'return' && !comment) {
      Swal.fire({
        icon: 'warning',
        title: 'กรุณาระบุรายละเอียด',
        text: 'กรุณาระบุรายละเอียดที่ต้องการให้ผู้ขอนำกลับไปแก้ไข',
        confirmButtonText: 'ตกลง',
        customClass: { popup: 'rounded-4 shadow-lg' }
      });
      return;
    }

    const modalEl = document.getElementById('modalReviewApproval');
    const modalInstance = bootstrap.Modal.getInstance(modalEl);
    if (modalInstance) modalInstance.hide();

    const stepStr = (activeModalData.step || '').toLowerCase();
    const isStep3 = stepStr.includes('ceo') || stepStr.includes('step 3') || activeModalData.step_number === 3;
    executeDecision(activeModalData, action, comment, isStep3);
  }

  // Initial setup on page load
  document.addEventListener('DOMContentLoaded', function() {
    selectStatus('pending');

    const urlParams = new URLSearchParams(window.location.search);
    const viewParam = urlParams.get('view') || '{{ $initialView ?? "approvals" }}';
    if (viewParam === 'my-requests') {
      switchMainView('my-requests');
    } else {
      switchMainView('approvals');
    }
  });
</script>
@endsection
