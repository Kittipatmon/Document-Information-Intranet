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
        'dar_no' => $dar['dar_no'] ?? ('DAR-' . $dar['id']),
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
        'action_type' => ($dar['action_type'] ?? 'ขอขึ้นทะเบียนเอกสารใหม่'),
        'doc_name' => ($dar['doc_name'] ?? ($dar['title'] ?? '')),
        'doc_type' => ($dar['doc_type'] ?? 'DC'),
        'doc_type_full' => ($dar['doc_type_full'] ?? ($dar['doc_type'] ?? 'DC')),
        'plant' => ($dar['plant'] ?? 'สำนักงานใหญ่'),
        'target_effective_date' => ($dar['target_effective_date'] ?? ''),
        'change_description' => ($dar['change_description'] ?? ''),
        'rev_no' => ($dar['rev_no'] ?? '-'),
        'remark' => ($dar['remark'] ?? ''),
        'file_name' => ($dar['file_name'] ?? null),
        'file_url' => ($dar['file_url'] ?? null),
        'file_size' => ($dar['file_size'] ?? '91.4 KB'),
      ];
    }
  }

  // 2. ดึงและจัดรูปแบบรายการเครื่องมือวัดจริงจากตาราง calibration_requests และ calibration_certificates (MySQL)
  $realCalMapped = [];

  // 2.1 รายการคำขอขึ้นทะเบียน/ส่งซ่อม/ขอยกเลิกเครื่องมือวัด (calibration_requests)
  if (!empty($allCalibrationRequests) && is_array($allCalibrationRequests)) {
    foreach ($allCalibrationRequests as $req) {
      $reqType = $req['type'] ?? 'registration';
      $reqStatus = strtolower($req['status'] ?? 'pending');
      $isPending = in_array($reqStatus, ['pending', 'pending_approval', 'รอดำเนินการ']);
      $isApproved = in_array($reqStatus, ['approved', 'อนุมัติแล้ว', 'completed']);
      $isRejected = in_array($reqStatus, ['rejected', 'ไม่อนุมัติ', 'cancelled']);

      $statusVal = $isPending ? 'pending' : ($isRejected ? 'rejected' : 'approved');

      $catLabel = 'ขอขึ้นทะเบียนเครื่องมือวัด (QF-QA-02)';
      $catBadge = 'primary';
      if ($reqType === 'repair') {
        $catLabel = 'แจ้งส่งซ่อมเครื่องมือวัด';
        $catBadge = 'danger';
      } elseif ($reqType === 'cancellation') {
        $catLabel = 'ขอยกเลิกเครื่องมือวัด';
        $catBadge = 'warning';
      }

      $stepText = $isPending ? 'รอผู้ควบคุมตรวจสอบ (Part 2)' : ($isApproved ? 'อนุมัติขึ้นทะเบียนแล้ว' : 'ปฏิเสธคำขอ');
      $stepBadgeClass = $isPending ? 'bg-warning text-dark' : ($isApproved ? 'bg-success text-white' : 'bg-danger text-white');

      $subTitle = 'ยี่ห้อ: ' . ($req['brand'] ?? '-') . ' | S/N: ' . ($req['serial_number'] ?? '-') . ' | ย่านวัด: ' . ($req['measurement_range'] ?? '-');
      if ($reqType === 'cancellation') {
        $subTitle = 'รหัส: ' . ($req['equipment_id'] ?? '-') . ' | สาเหตุ: ' . ($req['cancel_reason'] ?? '-');
      } elseif ($reqType === 'repair') {
        $subTitle = 'รหัส: ' . ($req['equipment_id'] ?? '-') . ' | อาการเสีย: ' . ($req['damage_symptom'] ?? '-');
      }

      $realCalMapped[] = [
        'backend_id' => $req['id'],
        'id' => $req['request_no'] ?: ('REQ-CAL-' . $req['id']),
        'category' => 'calibration',
        'category_label' => $catLabel,
        'category_badge' => $catBadge,
        'title' => $req['equipment_name'] ?: 'คำขอขึ้นทะเบียนเครื่องมือวัด',
        'sub_title' => $subTitle,
        'related_docs' => !empty($req['attachment_path']) ? basename($req['attachment_path']) : 'QF-QA-02.pdf',
        'file_url' => !empty($req['attachment_path']) ? asset($req['attachment_path']) : null,
        'requester' => $req['requested_by'] ?: 'ผู้ยื่นคำขอ',
        'dept' => $req['department'] ?: 'QA',
        'step' => $stepText,
        'step_number' => $isPending ? 1 : 2,
        'step_badge' => $stepBadgeClass,
        'date' => !empty($req['created_at']) ? date('d/m/Y', strtotime($req['created_at'])) : date('d/m/Y'),
        'aging' => 1,
        'aging_color' => 'bg-warning',
        'status' => $statusVal,
        'detail_text' => $req['reason_detail'] ?? ($req['damage_symptom'] ?? ($req['cancel_reason'] ?? ($req['status_label'] ?? 'คำขอเกี่ยวกับระบบเครื่องมือวัดและการสอบเทียบ'))),
        'doc_code' => $req['equipment_id'] ?? ($req['serial_number'] ?? ''),
        'action_type' => $catLabel,
        'cal_type' => $reqType,
        'equipment_name' => $req['equipment_name'] ?? '',
        'brand' => $req['brand'] ?? '',
        'category_type' => $req['category'] ?? '',
        'serial_number' => $req['serial_number'] ?? '',
        'measurement_range' => $req['measurement_range'] ?? '',
        'acceptable_error' => $req['acceptable_error'] ?? '',
        'damage_symptom' => $req['damage_symptom'] ?? '',
        'cancel_reason' => $req['cancel_reason'] ?? '',
        'reason_detail' => $req['reason_detail'] ?? '',
        'calibration_frequency' => $req['calibration_frequency'] ?? '1 ปี',
        'calibration_location' => $req['calibration_location'] ?? 'สอบเทียบภายนอก',
      ];
    }
  }

  // 2.2 ดึงและจัดรูปแบบรายการเครื่องมือวัดจริงจากตาราง calibration_certificates (MySQL)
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
        'file_url' => !empty($cal['certificate_file']) ? asset('uploads/calibration/' . $cal['certificate_file']) : null,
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

      $rawDocUrl = $doc['file_url'] ?? '';
      $resolvedDocUrl = null;
      if (!empty($rawDocUrl)) {
        $pPath = ltrim(parse_url($rawDocUrl, PHP_URL_PATH) ?: $rawDocUrl, '/');
        $resolvedDocUrl = asset($pPath);
      } elseif (!empty($doc['file_name'])) {
        $resolvedDocUrl = asset('assets/pdf/' . $doc['file_name']);
      }

      $realDocMapped[] = [
        'backend_id' => $doc['id'],
        'id' => $doc['document_code'] ?: ($doc['code'] ?? ('DOC-' . $doc['id'])),
        'category' => 'related',
        'category_label' => $catLabel,
        'category_badge' => $catBadge,
        'title' => $doc['title'] ?? 'เอกสารควบคุม',
        'sub_title' => 'รหัส: ' . ($doc['code'] ?? '-') . ' (Rev.' . ($doc['rev'] ?? '00') . ') | มาตรฐาน: ' . ($doc['standard'] ?? 'ISO 9001:2026'),
        'related_docs' => $doc['file_name'] ?: (($doc['code'] ?? 'doc') . '.pdf'),
        'file_url' => $resolvedDocUrl,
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

  // คำขอของฉัน (My Requests) รวบรวมข้อมูลจริงครบทั้ง 3 หมวดหมู่: DAR, เครื่องมือวัด (Calibration), และเอกสารที่เกี่ยวข้อง
  $userFilterName = $filterUserName ?? 'กิตติพัฒน์ มานุช';
  $userFilterEmp = $filterEmpCode ?? '11668';

  $myAllRequests = [];
  foreach ($requestsList as $item) {
    $reqName = $item['requester'] ?? '';
    if (mb_stripos($reqName, $userFilterName) !== false || mb_stripos($userFilterName, $reqName) !== false) {
      $itemCopy = $item;
      // map status to in-progress / completed / returned / rejected for my requests consistency
      if ($itemCopy['status'] === 'pending') {
        $itemCopy['status'] = 'in-progress';
      } elseif ($itemCopy['status'] === 'approved') {
        $itemCopy['status'] = 'completed';
      }
      $myAllRequests[] = $itemCopy;
    }
  }

  $myCountTotal = count($myAllRequests);
  $myCountDar = count(array_filter($myAllRequests, fn($r) => $r['category'] === 'dar'));
  $myCountCal = count(array_filter($myAllRequests, fn($r) => $r['category'] === 'calibration'));
  $myCountRel = count(array_filter($myAllRequests, fn($r) => $r['category'] === 'related'));

  $myCountPending = count(array_filter($myAllRequests, fn($r) => $r['status'] === 'in-progress'));
  $myCountCompleted = count(array_filter($myAllRequests, fn($r) => $r['status'] === 'completed'));
  $myCountReturned = count(array_filter($myAllRequests, fn($r) => $r['status'] === 'returned'));
  $myCountRejected = count(array_filter($myAllRequests, fn($r) => $r['status'] === 'rejected'));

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
    padding: 1.25rem 0 3.25rem;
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

  /* Category Filter Pills & Responsive Container (Mobile-First: แสดงครบทุกปุ่ม ไม่ต้องเลื่อน) */
  .category-pills-row {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
    width: 100%;
  }
  .category-pills-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    flex-wrap: wrap;
    gap: 0.5rem;
  }
  .category-pills-header > span {
    white-space: nowrap !important;
  }
  .category-filter-scroll-wrapper {
    display: flex;
    flex-wrap: wrap !important;
    overflow: visible !important;
    gap: 6px 8px !important;
    padding: 0;
    width: 100%;
  }
  .category-pill-btn {
    border-radius: 20px !important;
    padding: 0.38rem 0.85rem !important;
    font-size: 0.82rem !important;
    font-weight: 600;
    white-space: nowrap !important;
    display: inline-flex !important;
    align-items: center;
    line-height: 1.3;
    transition: all 0.15s ease-in-out;
  }
  @media (min-width: 992px) {
    .category-pills-row {
      flex-direction: row;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
    }
    .category-pills-header {
      width: auto;
    }
    .category-filter-scroll-wrapper {
      width: auto;
      overflow: visible !important;
      flex-wrap: wrap !important;
      padding: 0;
    }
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

  /* Drag-to-Scroll (กดค้างแล้วเลื่อนได้ ทั้งเมาส์และมือถือ) */
  .table-responsive {
    cursor: grab;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    touch-action: pan-x pan-y !important;
    scrollbar-width: thin;
    position: relative;
  }
  .table-responsive:active {
    cursor: grabbing;
  }
  .table-responsive.is-dragging {
    cursor: grabbing !important;
    user-select: none !important;
    -webkit-user-select: none !important;
  }
  .table-responsive.is-dragging * {
    cursor: grabbing !important;
    user-select: none !important;
    -webkit-user-select: none !important;
    pointer-events: none !important;
  }

  /* Sleek Scrollbar for Responsive Table */
  .table-responsive::-webkit-scrollbar {
    height: 7px;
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

  /* Mobile Enhancements for Approvals & Cards (< 768px) */
  @media (max-width: 767.98px) {
    .card-stat-count {
      font-size: 1.65rem !important;
    }
    .stat-filter-card .card-body {
      padding: 0.85rem 0.5rem !important;
    }
    .stat-filter-card p {
      font-size: 0.82rem !important;
    }
    .stat-filter-card small {
      font-size: 0.68rem !important;
    }

    /* If table is shown on mobile, remove sticky so it doesn't block content */
    .approval-table th.col-sticky-action,
    .approval-table td.col-sticky-action {
      position: static !important;
      box-shadow: none !important;
    }

    /* Mobile Approval Cards Touch-Friendly & Easy to Read (ดูง่าย กดง่าย) */
    .approval-mobile-item {
      border-radius: 12px !important;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .approval-mobile-item:active {
      transform: scale(0.99);
    }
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
      padding: 1.25rem 0 2rem !important;
    }

    .hero-top-actions {
      margin-bottom: 1.25rem;
    }

    .hero-title-main {
      font-size: 1.35rem !important;
      line-height: 1.35 !important;
    }

    .hero-desc {
      font-size: 0.82rem !important;
      line-height: 1.4 !important;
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

  /* ========================================================
     MODAL HEADER (REVIEW & APPROVE CENTER - EXECUTIVE DARK)
     ======================================================== */
  .review-modal-header {
    background-color: #0f172a !important;
    background-image: 
      linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(225deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
      linear-gradient(315deg, rgba(255, 255, 255, 0.03) 25%, #0b1120 25%) !important;
    background-position: 40px 0, 40px 0, 0 0, 0 0 !important;
    position: relative !important;
    padding: 1.15rem 1.75rem !important;
    color: #ffffff !important;
    border-bottom: 3px solid #ff9f43 !important;
    overflow: hidden;
  }

  .review-modal-header::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 90% 20%, rgba(255, 159, 67, 0.16) 0%, transparent 60%);
    pointer-events: none;
  }

  .review-modal-header > * {
    position: relative;
    z-index: 2;
  }

  .review-modal-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: linear-gradient(135deg, #ff9f43 0%, #f76707 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(255, 159, 67, 0.38);
    flex-shrink: 0;
  }

  .review-modal-meta-pill {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.13);
    padding: 0.25rem 0.65rem;
    border-radius: 6px;
    font-size: 0.8rem;
    color: #e2e8f0;
    gap: 0.35rem;
    line-height: 1.35;
    transition: background 0.2s ease;
  }

  .review-modal-meta-pill:hover {
    background: rgba(255, 255, 255, 0.12);
  }

  .review-modal-close-btn {
    background-color: rgba(255, 255, 255, 0.12) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 50% !important;
    padding: 0.65rem !important;
    background-size: 11px !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    opacity: 0.85 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
  }

  .review-modal-close-btn:hover {
    background-color: rgba(255, 255, 255, 0.28) !important;
    opacity: 1 !important;
    transform: scale(1.08) rotate(90deg);
    border-color: rgba(255, 255, 255, 0.4) !important;
  }
  /* Modal inner spacing (keep content away from left/right edges) */
  .review-modal-body { padding: 1rem !important; }
  .review-modal-footer { padding: 0.85rem 1rem !important; }
  @media (min-width: 768px) {
    .review-modal-body { padding: 1.25rem 1.75rem !important; }
    .review-modal-footer { padding: 0.85rem 1.75rem !important; }
    .review-modal-header { padding-left: 1.75rem !important; padding-right: 1.75rem !important; }
  }
  @media (min-width: 1400px) {
    .review-modal-body { padding: 1.75rem 2.75rem !important; }
    .review-modal-footer { padding: 1rem 2.75rem !important; }
    .review-modal-header { padding-left: 2.75rem !important; padding-right: 2.75rem !important; }
  }
</style>
@endsection

@section('content')

<!-- 1. Hero Header Banner (Frontend Style) -->
<header class="review-hero-header">
  <div class="container-xxl px-3 px-md-4 position-relative">
    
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
        <p class="text-white-50 mb-0 fs-6 lh-base hero-desc" id="heroMainDesc" style="max-width: 820px;">
          {{ __('ระบบศูนย์กลางสำหรับติดตามคำขอขึ้นทะเบียนเอกสาร (DAR Tracking) และศูนย์พิจารณาทบทวนลงนามอนุมัติ (Reviewer & Approver Center) ครบวงจร') }}
        </p>
      </div>

      <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
        <div class="hero-counter-box d-inline-flex flex-column align-items-lg-end p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);">
          <div>
            <span class="text-white-50 small mb-1 d-block" id="heroCounterLabel">{{ __('รายการรอการพิจารณาทั้งหมด') }}</span>
            <span class="text-success small fw-medium"><i class="ti tabler-shield-check me-1"></i><span id="heroCounterSub">{{ __('พร้อมให้ตรวจสอบ') }}</span></span>
          </div>
          <div class="display-6 fw-bold text-warning mb-0 font-monospace" id="heroCounterNumber">{{ $countPending }} <span class="fs-6 text-white-50 fw-normal">{{ __('รายการ') }}</span></div>
        </div>
      </div>
    </div>

  </div>
</header>

<div class="container-xxl px-3 px-md-4 py-4">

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
            <span class="badge bg-primary text-white fs-6 px-3 py-1.5 fw-bold rounded-pill" id="badgeViewMyRequests">{{ $myCountTotal }}</span>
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
    <div class="card-body py-2.5 px-3">
      <div class="category-pills-row">
        <!-- Header row on mobile / Left title on desktop -->
        <div class="category-pills-header">
          <span class="text-muted small fw-bold"><i class="ti tabler-category me-1 text-primary"></i>หมวดหมู่คำขอ:</span>
          <div class="small text-muted d-block d-lg-none">
            แสดง <span id="lblDisplayStatusMobile" class="badge bg-warning text-dark ms-1">รออนุมัติ</span>: <strong class="text-primary ms-1" id="lblDisplayCountMobile">{{ $countPending }}</strong> รายการ
          </div>
        </div>

        <!-- Horizontal scrollable pills (เลื่อนซ้ายขวาได้ ไม่บีบ ไม่ตัดข้อความ) -->
        <div class="category-filter-scroll-wrapper">
          <button type="button" class="btn btn-sm btn-primary category-pill-btn active" id="btnCatAll" onclick="filterByCategory('all')">
            <i class="ti tabler-layers-intersect me-1"></i>ทั้งหมด (<span id="countCatAll">{{ $countPending }}</span>)
          </button>
          <button type="button" class="btn btn-sm btn-outline-primary category-pill-btn" id="btnCatDar" onclick="filterByCategory('dar')">
            <i class="ti tabler-file-certificate me-1"></i>การขึ้นทะเบียนเอกสาร (DAR) (<span id="countCatDar">{{ count(array_filter($requestsList, fn($r) => $r['category'] === 'dar' && $r['status'] === 'pending')) }}</span>)
          </button>
          <button type="button" class="btn btn-sm btn-outline-warning category-pill-btn text-dark" id="btnCatCal" onclick="filterByCategory('calibration')">
            <i class="ti tabler-tool me-1 text-warning"></i>ข้อมูลเครื่องมือวัด (<span id="countCatCal">{{ count(array_filter($requestsList, fn($r) => $r['category'] === 'calibration' && $r['status'] === 'pending')) }}</span>)
          </button>
          <button type="button" class="btn btn-sm btn-outline-info category-pill-btn" id="btnCatRel" onclick="filterByCategory('related')">
            <i class="ti tabler-paperclip me-1"></i>เอกสารที่เกี่ยวข้อง (<span id="countCatRel">{{ count(array_filter($requestsList, fn($r) => $r['category'] === 'related' && $r['status'] === 'pending')) }}</span>)
          </button>
        </div>

        <!-- Desktop Counter Info (แสดงเฉพาะจอใหญ่) -->
        <div class="small text-muted d-none d-lg-block flex-shrink-0">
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
    
    {{-- Table Header Controls (แสดง 10 รายการ) --}}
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
    </div>

    <!-- DESKTOP VIEW: Table (Hidden on mobile < 768px) -->
    <div class="table-responsive d-none d-md-block">
      <table class="table approval-table table-hover mb-0 align-middle" id="approvalMainTable">
        <thead>
          <tr>
            <th style="width: 125px; min-width: 115px; padding-left: 1.25rem;">DAR / REQUEST NO</th>
            <th style="width: 115px; min-width: 100px;">หมวดหมู่</th>
            <th style="min-width: 200px;">ชื่อเอกสาร / รายการเครื่องมือวัด</th>
            <th style="min-width: 150px; max-width: 200px;">เอกสารที่เกี่ยวข้อง (Related Ref.)</th>
            <th style="width: 115px; min-width: 100px;">ผู้ขอ</th>
            <th style="width: 75px; min-width: 70px;" class="text-center">แผนก</th>
            <th class="text-center" style="width: 130px; min-width: 120px;">STEP ปัจจุบัน</th>
            <th class="text-center" style="width: 90px; min-width: 85px;">วันที่ขอ</th>
            <th class="text-center" style="width: 75px; min-width: 70px;">AGING (วัน)</th>
            <th class="text-center" style="width: 115px; min-width: 105px;">สถานะ</th>
            <th class="text-center col-sticky-action" style="width: 220px; min-width: 200px; padding-right: 1.25rem;">ACTION</th>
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
                <a href="javascript:void(0);" onclick="openApprovalModal('{{ $row['id'] }}')" class="fw-bold font-monospace text-primary text-decoration-none">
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

              {{-- Col 7: Current Step (ขั้นตอนปัจจุบัน) --}}
              <td class="text-center">
                @if($row['status'] === 'approved')
                  <span class="badge bg-label-secondary px-2 py-1 font-monospace" style="font-size: 0.76rem;">
                    <i class="ti tabler-checks me-1"></i>ครบทุกขั้นตอน
                  </span>
                @else
                  <span class="badge {{ $row['step_badge'] }} px-2 py-1 font-monospace" style="font-size: 0.76rem;">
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

              {{-- Col 10: Status (สถานะคำขอ แยกคอลัมน์ชัดเจน) --}}
              <td class="text-center">
                @if($row['status'] === 'approved')
                  <span class="badge bg-label-success px-2.5 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว
                  </span>
                @elseif($row['status'] === 'returned')
                  <span class="badge bg-label-warning px-2.5 py-1 text-dark" style="font-size: 0.78rem;">
                    <i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข
                  </span>
                @elseif($row['status'] === 'rejected')
                  <span class="badge bg-label-danger px-2.5 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-x me-1"></i>Reject ปฏิเสธ
                  </span>
                @else
                  <span class="badge bg-label-primary px-2.5 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-clock me-1"></i>รอพิจารณา
                  </span>
                @endif
              </td>

              {{-- Col 11: Action (ปุ่มดำเนินการเท่านั้น ไม่มีป้ายสถานะปน) --}}
              @php
                $stepLower = strtolower($row['step'] ?? '');
                $isStep2 = str_contains($stepLower, 'qmr') || str_contains($stepLower, 'step 2') || str_contains($stepLower, 'step2') || (($row['step_number'] ?? null) == 2);
                $isStep3 = str_contains($stepLower, 'ceo') || str_contains($stepLower, 'step 3') || str_contains($stepLower, 'step3') || (($row['step_number'] ?? null) == 3);
              @endphp
              <td class="text-center col-sticky-action" style="width: 220px; min-width: 200px; padding-right: 1.25rem;">
                <div class="d-inline-flex align-items-center flex-nowrap justify-content-center text-nowrap" style="gap: 6px !important;">
                  <!-- Eye Button: View Details Modal -->
                  <button type="button" class="btn btn-sm btn-icon btn-outline-secondary rounded-2 shadow-2xs" onclick="openApprovalModal('{{ $row['id'] }}')" title="ตรวจสอบรายละเอียด" style="width: 32px; height: 32px; padding: 0;">
                    <i class="ti tabler-eye fs-6"></i>
                  </button>

                  @if($row['status'] === 'pending')
                    <!-- Cancel / Reject Button -->
                    <button type="button" class="btn btn-sm btn-danger px-2 py-1 text-white shadow-2xs rounded-2 fw-medium text-nowrap d-inline-flex align-items-center gap-1" 
                      onclick="quickReject('{{ $row['id'] }}')" 
                      title="ยกเลิก / ปฏิเสธคำขอ" style="font-size: 0.78rem;">
                      <i class="ti tabler-x" style="font-size: 0.8rem;"></i>
                      <span>ยกเลิก</span>
                    </button>

                    @if($isStep2)
                      <!-- STEP 2: QMR ตรวจสอบก่อนส่งข้อมูลใน STEP 3 หรือกดยกเลิกได้ -->
                      <button type="button" class="btn btn-sm btn-info px-2 py-1 text-white shadow-2xs rounded-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1" 
                        onclick="quickApprove('{{ $row['id'] }}', 'step2')" 
                        title="เจ้าหน้าที่ QMR ตรวจสอบความถูกต้องและอนุมัติส่ง STEP 3" style="font-size: 0.78rem;">
                        <i class="ti tabler-check" style="font-size: 0.8rem;"></i>
                        <span>อนุมัติส่ง Step 3</span>
                      </button>
                    @elseif($isStep3)
                      <!-- STEP 3: CEO ทำการกดอนุมัติเอกสาร (เลือกแจกจ่ายได้ ยังไม่ออโต้ส่งทั้งหมด) -->
                      <button type="button" class="btn btn-sm btn-success px-2 py-1 text-white shadow-2xs rounded-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1" 
                        onclick="quickApprove('{{ $row['id'] }}', 'step3')" 
                        title="CEO ลงนามอนุมัติเอกสาร" style="font-size: 0.78rem;">
                        <i class="ti tabler-circle-check" style="font-size: 0.8rem;"></i>
                        <span>CEO อนุมัติ</span>
                      </button>
                    @else
                      <!-- General Approve -->
                      <button type="button" class="btn btn-sm btn-success px-2.5 py-1 text-white shadow-2xs rounded-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1" 
                        onclick="quickApprove('{{ $row['id'] }}', 'general')" 
                        title="อนุมัติและส่งต่อไปยังขั้นตอนถัดไป" style="font-size: 0.78rem;">
                        <i class="ti tabler-check" style="font-size: 0.8rem;"></i>
                        <span>อนุมัติ</span>
                      </button>
                    @endif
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

    <!-- MOBILE VIEW: Cards (Shown on mobile < 768px - ดูง่าย กดง่าย) -->
    <div class="d-block d-md-none p-2 p-sm-3 bg-light bg-opacity-50" id="approvalMobileList">
      @forelse($requestsList as $row)
        @php
          $jsonRow = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
          $stepLower = strtolower($row['step'] ?? '');
          $isStep2 = str_contains($stepLower, 'qmr') || str_contains($stepLower, 'step 2') || str_contains($stepLower, 'step2') || (($row['step_number'] ?? null) == 2);
          $isStep3 = str_contains($stepLower, 'ceo') || str_contains($stepLower, 'step 3') || str_contains($stepLower, 'step3') || (($row['step_number'] ?? null) == 3);
        @endphp
        <div class="card border shadow-xs mb-3 bg-white approval-mobile-item"
             data-id="{{ $row['id'] }}"
             data-cat="{{ $row['category'] }}"
             data-step="{{ $row['step'] }}"
             data-dept="{{ $row['dept'] }}"
             data-status="{{ $row['status'] }}"
             data-search="{{ strtolower($row['id'] . ' ' . $row['title'] . ' ' . $row['sub_title'] . ' ' . $row['related_docs'] . ' ' . $row['requester'] . ' ' . $row['dept'] . ' ' . $row['step']) }}">
          <div class="card-body p-3">
            <!-- Top Bar: DAR Number + Category + Status/Aging -->
            <div class="d-flex justify-content-between align-items-start mb-2">
              <div class="d-flex flex-column gap-1">
                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                  <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 font-monospace fw-bold" style="font-size: 0.88rem; padding: 0.35rem 0.6rem;">
                    <i class="ti tabler-file-analytics me-1"></i>{{ $row['id'] }}
                  </span>
                </div>
                <div>
                  <span class="badge bg-label-{{ $row['category_badge'] }} font-monospace text-wrap" style="font-size: 0.76rem; line-height: 1.3;">
                    {{ $row['category_label'] }}
                  </span>
                </div>
              </div>
              <div class="card-status-badge flex-shrink-0 ms-2 text-end">
                @if($row['status'] === 'approved')
                  <span class="badge bg-label-success px-2.5 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว
                  </span>
                @elseif($row['status'] === 'returned')
                  <span class="badge bg-label-info px-2.5 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข
                  </span>
                @elseif($row['status'] === 'rejected')
                  <span class="badge bg-label-danger px-2.5 py-1" style="font-size: 0.78rem;">
                    <i class="ti tabler-x me-1"></i>Reject ปฏิเสธ
                  </span>
                @else
                  <span class="badge bg-warning text-dark shadow-xs rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.76rem;">
                    <i class="ti tabler-clock me-1"></i>Aging {{ $row['aging'] }} วัน
                  </span>
                @endif
              </div>
            </div>

            <!-- Document Title & Subtitle -->
            <div class="mb-2.5">
              <div class="fw-bold text-dark fs-6" style="line-height: 1.4;">
                {{ $row['title'] }}
              </div>
              @if(!empty($row['sub_title']))
                <div class="text-muted small mt-1" style="font-size: 0.8rem; line-height: 1.35;">
                  {{ $row['sub_title'] }}
                </div>
              @endif
            </div>

            <!-- Metadata Section (Requester, Dept, Step, Date, Related Files) -->
            <div class="p-2.5 rounded-3 bg-light bg-opacity-75 mb-3 border border-light" style="font-size: 0.82rem;">
              <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light">
                <span class="text-muted"><i class="ti tabler-user me-1 text-secondary"></i>ผู้ขอ / แผนก:</span>
                <span class="fw-medium text-dark text-end">
                  {{ $row['requester'] }}
                  <span class="badge bg-light text-dark border font-monospace ms-1 px-2 py-0.5 fw-bold" style="font-size: 0.76rem;">{{ $row['dept'] }}</span>
                </span>
              </div>
              <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light">
                <span class="text-muted"><i class="ti tabler-git-branch me-1 text-primary"></i>ขั้นตอนปัจจุบัน:</span>
                <span>
                  <span class="badge {{ $row['step_badge'] }} px-2 py-0.5 card-step-badge" style="font-size: 0.76rem;">
                    {{ $row['step'] }}
                  </span>
                </span>
              </div>
              <div class="d-flex justify-content-between align-items-center py-1">
                <span class="text-muted"><i class="ti tabler-calendar me-1 text-muted"></i>วันที่ยื่นคำขอ:</span>
                <span class="text-dark fw-medium">{{ $row['date'] }}</span>
              </div>
              @if(!empty($row['related_docs']) && $row['related_docs'] !== '-')
                <div class="pt-1.5 border-top border-light">
                  <div class="d-flex align-items-start gap-1">
                    <span class="text-muted flex-shrink-0"><i class="ti tabler-paperclip me-1 text-info"></i>เอกสารแนบ:</span>
                    <a href="javascript:void(0);" onclick="openApprovalModal('{{ $row['id'] }}')" class="fw-semibold text-info text-decoration-none ms-1 text-break" style="line-height: 1.35;" title="{{ $row['related_docs'] }}">
                      {{ $row['related_docs'] }}
                    </a>
                  </div>
                </div>
              @endif
            </div>

            <!-- Thumb-Friendly Action Bar (กดง่าย) -->
            <div class="card-action-bar d-flex align-items-center gap-2 pt-1 border-top">
              <!-- Button: View Full Details -->
              <button type="button" class="btn btn-outline-secondary py-2 px-3 rounded-2 fw-medium d-inline-flex align-items-center justify-content-center"
                      onclick="openApprovalModal('{{ $row['id'] }}')" title="ตรวจสอบรายละเอียดทั้งหมด" style="min-height: 44px; font-size: 0.88rem; flex: 1 1 0;">
                <i class="ti tabler-eye me-1.5 fs-5"></i>
                <span>ดูข้อมูล</span>
              </button>

              @if($row['status'] === 'pending')
                <!-- Button: Reject / Cancel -->
                <button type="button" class="btn btn-danger text-white py-2 px-3 rounded-2 fw-medium d-inline-flex align-items-center justify-content-center"
                        onclick="quickReject('{{ $row['id'] }}')" title="ยกเลิก / ปฏิเสธคำขอ" style="min-height: 44px; font-size: 0.88rem;">
                  <i class="ti tabler-x me-1 fs-5"></i>
                  <span>ยกเลิก</span>
                </button>

                <!-- Button: Approve -->
                @if($isStep2)
                  <button type="button" class="btn btn-info text-white py-2 px-3 rounded-2 fw-semibold d-inline-flex align-items-center justify-content-center"
                          onclick="quickApprove('{{ $row['id'] }}', 'step2')" title="อนุมัติส่ง STEP 3 (CEO)" style="min-height: 44px; font-size: 0.88rem; flex: 1.2 1 0;">
                    <i class="ti tabler-check me-1 fs-5"></i>
                    <span>อนุมัติส่ง Step 3</span>
                  </button>
                @elseif($isStep3)
                  <button type="button" class="btn btn-success text-white py-2 px-3 rounded-2 fw-semibold d-inline-flex align-items-center justify-content-center"
                          onclick="quickApprove('{{ $row['id'] }}', 'step3')" title="CEO ลงนามอนุมัติเอกสาร" style="min-height: 44px; font-size: 0.88rem; flex: 1.3 1 0;">
                    <i class="ti tabler-circle-check me-1 fs-5"></i>
                    <span>CEO อนุมัติ</span>
                  </button>
                @else
                  <button type="button" class="btn btn-success text-white py-2 px-3 rounded-2 fw-semibold d-inline-flex align-items-center justify-content-center"
                          onclick="quickApprove('{{ $row['id'] }}', 'general')" title="อนุมัติคำขอ" style="min-height: 44px; font-size: 0.88rem; flex: 1.2 1 0;">
                    <i class="ti tabler-check me-1 fs-5"></i>
                    <span>อนุมัติ</span>
                  </button>
                @endif
              @endif
            </div>

          </div>
        </div>
      @empty
        <div class="text-center py-4 bg-white rounded-3 p-3">
          <i class="ti tabler-folder-off fs-2 text-muted opacity-50 mb-1 d-block"></i>
          <p class="text-muted small mb-0">ไม่มีรายการคำขอรอพิจารณาในขณะนี้</p>
        </div>
      @endforelse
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
        <div class="card stat-filter-card h-100 shadow-sm bg-white" 
             data-my-status="in-progress" 
             onclick="selectMyStatus('in-progress')" 
             role="button" 
             tabindex="0" 
             title="คลิกเพื่อดูคำขอที่กำลังดำเนินการ">
          <span class="badge bg-warning text-dark badge-active-indicator"><i class="ti tabler-check me-1"></i>เลือกอยู่</span>
          <div class="card-body text-center py-4">
            <div class="card-stat-count text-warning mb-1">{{ $myCountPending }}</div>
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
            <div class="card-stat-count text-info mb-1">{{ $myCountReturned }}</div>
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
            <div class="card-stat-count text-success mb-1">{{ $myCountCompleted }}</div>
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
            <div class="card-stat-count text-danger mb-1">{{ $myCountRejected }}</div>
            <p class="text-dark mb-0 fw-bold" style="font-size: 0.92rem;">Reject (ปฏิเสธ)</p>
            <small class="text-muted" style="font-size: 0.74rem;">ไม่อนุมัติ / ยกเลิกคำขอ</small>
          </div>
        </div>
      </div>
    </div>

    {{-- 2. Category Filter Pills for My Requests (หมวดหมู่คำขอ: ทั้งหมด, DAR, เครื่องมือวัด, เอกสารที่เกี่ยวข้อง ตามรูปที่ 1) --}}
    <div class="card mb-3 border-0 shadow-sm bg-white">
      <div class="card-body py-2.5 px-3">
        <div class="category-pills-row">
          <!-- Header row on mobile / Left title on desktop -->
          <div class="category-pills-header">
            <span class="text-muted small fw-bold"><i class="ti tabler-category me-1 text-primary"></i>หมวดหมู่คำขอ:</span>
            <div class="small text-muted d-block d-lg-none">
              แสดงคำขอ: <strong class="text-primary ms-1" id="lblMyDisplayCountMobile">{{ $myCountTotal }}</strong> รายการ
            </div>
          </div>

          <!-- Horizontal scrollable pills (สไตล์สีเข้ม คมชัด เหมือนรูปที่ 1) -->
          <div class="category-filter-scroll-wrapper">
            <button type="button" class="btn btn-sm btn-primary category-pill-btn active text-white" id="btnMyCatAll" onclick="filterMyCategory('all')">
              <i class="ti tabler-layers-intersect me-1"></i>ทั้งหมด ({{ $myCountTotal }})
            </button>
            <button type="button" class="btn btn-sm btn-outline-primary category-pill-btn" id="btnMyCatDar" onclick="filterMyCategory('dar')">
              <i class="ti tabler-file-certificate me-1"></i>การขึ้นทะเบียนเอกสาร (DAR) ({{ $myCountDar }})
            </button>
            <button type="button" class="btn btn-sm btn-outline-warning category-pill-btn text-dark" id="btnMyCatCal" onclick="filterMyCategory('calibration')">
              <i class="ti tabler-tool me-1 text-warning"></i>ข้อมูลเครื่องมือวัด ({{ $myCountCal }})
            </button>
            <button type="button" class="btn btn-sm btn-outline-info category-pill-btn" id="btnMyCatRel" onclick="filterMyCategory('related')">
              <i class="ti tabler-paperclip me-1"></i>เอกสารที่เกี่ยวข้อง ({{ $myCountRel }})
            </button>
          </div>

          <!-- Desktop Counter Info -->
          <div class="small text-muted d-none d-lg-block flex-shrink-0">
            แสดงคำขอของคุณ: <strong class="text-primary" id="lblMyDisplayCount">{{ $myCountTotal }}</strong> รายการ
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
      
      {{-- Table Header Controls (แสดง 10 รายการ) --}}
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
      </div>

      <!-- DESKTOP VIEW: Table (Hidden on mobile < 768px) -->
      <div class="table-responsive d-none d-md-block">
        <table class="table approval-table table-hover mb-0 align-middle" id="myRequestsTable">
          <thead>
            <tr>
              <th style="width: 140px; padding-left: 1.5rem;">DAR / REQUEST NO</th>
              <th style="width: 120px;">หมวดหมู่</th>
              <th>ชื่อเอกสาร / รายการคำขอ</th>
              <th>เอกสารที่เกี่ยวข้อง (RELATED REF.)</th>
              <th style="width: 120px;">ผู้ขอ</th>
              <th style="width: 80px;" class="text-center">แผนก</th>
              <th class="text-center" style="width: 130px;">STEP ปัจจุบัน</th>
              <th style="width: 95px;">วันที่ขอ</th>
              <th class="text-center" style="width: 80px;">AGING (วัน)</th>
              <th class="text-center" style="width: 125px;">สถานะ</th>
              <th class="text-center" style="width: 90px; padding-right: 1.5rem;">ACTION</th>
            </tr>
          </thead>
          <tbody id="myRequestsTableBody">
            @forelse($myAllRequests ?? [] as $r)
              @php
                $jsonR = htmlspecialchars(json_encode($r), ENT_QUOTES, 'UTF-8');
                $myStatus = $r['status'] ?? 'in-progress';
                $myCat = $r['category'] ?? 'dar';
                $myType = $r['type'] ?? 'new';
                $myTypeBadge = ($myType === 'revise') ? 'warning' : (($myType === 'cancel') ? 'danger' : 'primary');
                $relatedStr = $r['related_docs'] ?? '-';
                $dateStr = $r['date'] ?? date('Y-m-d');
                $daysOld = $r['aging'] ?? 0;
              @endphp
              <tr class="my-request-row-item" 
                  data-dar="{{ $r['id'] }}"
                  data-cat="{{ $myCat }}"
                  data-status="{{ $myStatus }}"
                  data-type="{{ $myType }}"
                  data-step="{{ $r['step'] ?? 'Step 1' }}"
                  data-dept="{{ $r['dept'] ?? '' }}"
                  data-search="{{ strtolower(($r['id'] ?? '') . ' ' . ($r['doc_code'] ?? '') . ' ' . ($r['title'] ?? '') . ' ' . ($r['dept'] ?? '') . ' ' . ($r['action_type'] ?? '')) }}">
                
                {{-- Col 1: DAR / Request No --}}
                <td style="padding-left: 1.5rem;">
                  @if($myCat === 'dar')
                    <a href="javascript:void(0);" onclick="showFrontWorkflowModal('{{ $r['id'] }}')" class="fw-bold font-monospace text-primary text-decoration-none">
                      {{ $r['id'] }}
                    </a>
                  @else
                    <a href="javascript:void(0);" onclick="openApprovalModal('{{ $r['id'] }}')" class="fw-bold font-monospace text-primary text-decoration-none">
                      {{ $r['id'] }}
                    </a>
                  @endif
                </td>

                {{-- Col 2: Category Badge --}}
                <td>
                  <span class="badge bg-label-{{ $r['category_badge'] ?? 'primary' }} font-monospace" style="font-size: 0.76rem;">
                    {{ $r['action_type'] ?? ($r['category_label'] ?? 'ขึ้นทะเบียนเอกสาร') }}
                  </span>
                </td>

                {{-- Col 3: Title & Code --}}
                <td>
                  <div class="fw-bold text-dark mb-0.5" style="font-size: 0.88rem;">{{ $r['title'] }}</div>
                  <div class="text-muted small" style="font-size: 0.77rem;">
                    {{ $r['sub_title'] }}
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
                  <span class="text-dark fw-medium">{{ $r['requester'] ?? ($filterUserName ?? 'กิตติพัฒน์ มานุช') }}</span>
                </td>

                {{-- Col 6: Dept --}}
                <td>
                  <span class="text-secondary small">{{ $r['dept'] }}</span>
                </td>

                {{-- Col 7: Current Step --}}
                <td class="text-center">
                  @if($myStatus === 'completed' || $myStatus === 'approved')
                    <span class="badge bg-label-secondary px-2 py-1 font-monospace" style="font-size: 0.76rem;">
                      <i class="ti tabler-checks me-1"></i>ครบทุกขั้นตอน
                    </span>
                  @else
                    <span class="badge bg-warning text-dark px-2 py-1 font-monospace" style="font-size: 0.78rem;">
                      <span class="pulse-indicator me-1"></span>{{ $r['step'] ?? 'Step 1: เจ้าหน้าที่ DI' }}
                    </span>
                  @endif
                </td>

                {{-- Col 8: Date --}}
                <td class="small text-muted">
                  {{ $dateStr }}
                </td>

                {{-- Col 9: Aging --}}
                <td class="text-center">
                  @if($myStatus === 'completed' || $myStatus === 'approved' || str_contains($r['step'] ?? '', 'เสร็จ') || str_contains($r['status'] ?? '', 'เสร็จ') || str_contains($r['step'] ?? '', 'อนุมัติ'))
                    <span class="badge bg-label-success" style="font-size: 0.74rem;">เสร็จสิ้น</span>
                  @elseif($myStatus === 'rejected')
                    <span class="badge bg-label-secondary" style="font-size: 0.74rem;">สิ้นสุด</span>
                  @else
                    <span class="aging-badge bg-warning text-white shadow-xs">
                      {{ $daysOld }}
                    </span>
                  @endif
                </td>

                {{-- Col 10: Status (สถานะคำขอ แยกคอลัมน์ชัดเจน) --}}
                <td class="text-center">
                  @if($myStatus === 'completed' || $myStatus === 'approved' || str_contains($r['step'] ?? '', 'เสร็จ') || str_contains($r['status'] ?? '', 'เสร็จ'))
                    <span class="badge bg-label-success px-2.5 py-1" style="font-size: 0.78rem;">
                      <i class="ti tabler-circle-check me-1"></i>ขึ้นทะเบียนเสร็จสิ้น
                    </span>
                  @elseif($myStatus === 'returned')
                    <span class="badge bg-label-info px-2.5 py-1" style="font-size: 0.78rem;">
                      <i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข
                    </span>
                  @elseif($myStatus === 'rejected')
                    <span class="badge bg-label-danger px-2.5 py-1" style="font-size: 0.78rem;">
                      <i class="ti tabler-x me-1"></i>Reject (ปฏิเสธ)
                    </span>
                  @else
                    <span class="badge bg-label-warning px-2.5 py-1" style="font-size: 0.78rem;">
                      <i class="ti tabler-clock me-1"></i>รอพิจารณา
                    </span>
                  @endif
                </td>

                {{-- Col 11: Action (ปุ่มดูข้อมูลเท่านั้น) --}}
                <td class="text-center" style="padding-right: 1.5rem;">
                  @if($myCat === 'dar')
                    <button type="button" class="btn btn-action-view" onclick="showFrontWorkflowModal('{{ $r['id'] }}')" title="ตรวจสอบรายละเอียดและสายอนุมัติ">
                      <i class="ti tabler-eye me-1"></i>ดู
                    </button>
                  @else
                    <button type="button" class="btn btn-action-view" onclick="openApprovalModal('{{ $r['id'] }}')" title="ตรวจสอบรายละเอียด">
                      <i class="ti tabler-eye me-1"></i>ดู
                    </button>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="11" class="text-center py-5">
                  <i class="ti tabler-folder-off fs-1 text-muted opacity-50 mb-2 d-block"></i>
                  <h6 class="fw-bold text-dark mb-1">ยังไม่มีรายการคำขอของคุณ</h6>
                  <p class="text-muted mb-3 small">เมื่อคุณยื่นคำขอขึ้นทะเบียนเอกสาร หรือเครื่องมือวัด รายการคำขอจะปรากฏที่นี่โดยอัตโนมัติ</p>
                  <a href="{{ route('front-dar-registration') }}" class="btn btn-warning text-dark fw-bold">
                    <i class="ti tabler-file-plus me-1"></i>ขอดำเนินการขึ้นทะเบียนใหม่
                  </a>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>

        {{-- Empty Filter State for My Requests (เมื่อกรองแล้วไม่พบรายการ) --}}
        <div id="myTableNoDataState" class="text-center py-5 d-none">
          <div class="avatar avatar-lg bg-label-secondary mx-auto mb-2 rounded-circle p-2 d-flex align-items-center justify-content-center">
            <i class="ti tabler-search-off fs-2 text-muted"></i>
          </div>
          <h6 class="fw-bold text-dark mb-1">ไม่พบรายการที่ตรงกับเงื่อนไขการค้นหา</h6>
          <p class="text-muted small mb-3">ลองปรับคำค้นหา หรือเลือกประเภทคำขออื่นเพื่อดูรายการคำขอของคุณ</p>
          <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="resetMyFilters()">
            <i class="ti tabler-refresh me-1"></i>รีเซ็ตตัวกรองทั้งหมด
          </button>
        </div>
      </div>

      <!-- MOBILE VIEW: Card List (Shown on mobile < 768px) -->
      <div class="d-block d-md-none p-3 bg-light bg-opacity-50">
        @forelse($myAllRequests ?? [] as $r)
          @php
            $jsonR = htmlspecialchars(json_encode($r), ENT_QUOTES, 'UTF-8');
            $myStatus = $r['status'] ?? 'in-progress';
            $myCat = $r['category'] ?? 'dar';
            $myType = $r['type'] ?? 'new';
          @endphp
          <div class="card border shadow-xs mb-3 bg-white my-request-mobile-item"
               data-dar="{{ $r['id'] }}"
               data-cat="{{ $myCat }}"
               data-status="{{ $myStatus }}"
               data-type="{{ $myType }}"
               data-search="{{ strtolower(($r['id'] ?? '') . ' ' . ($r['doc_code'] ?? '') . ' ' . ($r['title'] ?? '') . ' ' . ($r['dept'] ?? '')) }}">
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 font-monospace fw-bold fs-7">
                  <i class="ti tabler-file-analytics me-1"></i>{{ $r['id'] }}
                </span>
                @if($myStatus === 'completed' || $myStatus === 'approved' || str_contains($r['step'] ?? '', 'เสร็จ') || str_contains($r['status'] ?? '', 'เสร็จ') || str_contains($r['step'] ?? '', 'อนุมัติ'))
                  <span class="badge bg-success text-white">
                    <i class="ti tabler-circle-check me-1"></i>ขึ้นทะเบียนเสร็จสิ้น
                  </span>
                @elseif($myStatus === 'returned')
                  <span class="badge bg-info text-white">
                    <i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข
                  </span>
                @elseif($myStatus === 'rejected')
                  <span class="badge bg-danger text-white">
                    <i class="ti tabler-x me-1"></i>Reject (ปฏิเสธ)
                  </span>
                @else
                  <span class="badge bg-warning text-dark">
                    {{ $r['step'] ?? 'กำลังดำเนินการ' }}
                  </span>
                @endif
              </div>
              <div class="mb-2">
                <div class="d-flex align-items-center gap-1">
                  <span class="fw-bold font-monospace text-dark fs-6">{{ $r['doc_code'] ?: $r['id'] }}</span>
                  <span class="badge bg-label-{{ $r['category_badge'] ?? 'primary' }}" style="font-size: 0.72rem;">{{ $r['category_label'] ?? 'DAR' }}</span>
                </div>
                <div class="fw-semibold text-dark mt-1" style="font-size: 0.92rem; line-height: 1.35;">
                  {{ $r['title'] }}
                </div>
              </div>
              <div class="d-flex flex-wrap gap-1 mb-2">
                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">{{ $r['action_type'] ?? 'คำขอ' }}</span>
                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">{{ $r['dept'] }}</span>
              </div>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                <small class="text-muted"><i class="ti tabler-calendar me-1"></i>{{ $r['date'] }}</small>
                @if($myCat === 'dar')
                  <button type="button" class="btn btn-sm btn-action-view py-1 px-2.5" onclick="showFrontWorkflowModal('{{ $r['id'] }}')">
                    <i class="ti tabler-eye me-1"></i>ดู
                  </button>
                @else
                  <button type="button" class="btn btn-sm btn-action-view py-1 px-2.5" onclick="openApprovalModal('{{ $r['id'] }}')">
                    <i class="ti tabler-eye me-1"></i>ดู
                  </button>
                @endif
              </div>
            </div>
          </div>
        @empty
          <div class="text-center py-4 bg-white rounded-3 p-3">
            <i class="ti tabler-folder-off fs-2 text-muted opacity-50 mb-1 d-block"></i>
            <p class="text-muted small mb-2">ยังไม่มีคำขอของคุณ</p>
            <a href="{{ route('front-dar-registration') }}" class="btn btn-sm btn-warning text-dark fw-bold">ขอดำเนินการขึ้นทะเบียน</a>
          </div>
        @endforelse

        {{-- Empty Filter State for My Requests (Mobile) --}}
        <div id="myMobileNoDataState" class="text-center py-4 d-none bg-white rounded-3 p-3">
          <div class="avatar avatar-md bg-label-secondary mx-auto mb-2 rounded-circle d-flex align-items-center justify-content-center">
            <i class="ti tabler-search-off fs-3 text-muted"></i>
          </div>
          <h6 class="fw-bold text-dark mb-1 fs-6">ไม่พบรายการที่ตรงกับเงื่อนไขการค้นหา</h6>
          <p class="text-muted small mb-3">ลองปรับคำค้นหา หรือรีเซ็ตตัวกรองเพื่อดูคำขอทั้งหมด</p>
          <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="resetMyFilters()">
            <i class="ti tabler-refresh me-1"></i>รีเซ็ตตัวกรองทั้งหมด
          </button>
        </div>
      </div>

      {{-- Card Footer Pagination (เหมือน Approvals) --}}
      <div class="card-footer bg-white border-top d-flex flex-wrap justify-content-between align-items-center py-3">
        <span class="text-muted small" id="myFooterShowingInfo">แสดง 1–{{ $myCountTotal }} จาก {{ $myCountTotal }} รายการ</span>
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
     * ปรับดีไซน์เต็มหน้าจอ modal-xl (1440px) 2 คอลัมน์ ให้เหมือนกับ my-requests
     ======================================================== -->
<div class="modal fade" id="modalReviewApproval" tabindex="-1" aria-labelledby="modalReviewApprovalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1440px;">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Modal Header (Dark Theme with Orange Bottom Border) -->
      <div class="modal-header review-modal-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
          <div class="review-modal-icon-box flex-shrink-0">
            <i class="ti tabler-clipboard-check fs-2"></i>
          </div>
          <div>
            <h5 class="modal-title text-white mb-1 fw-bold fs-5 d-flex align-items-center gap-2" id="modalReviewApprovalLabel">
              <span>พิจารณาทบทวนและอนุมัติคำขอ (Review &amp; Approve Center)</span>
            </h5>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1 pt-0.5">
              <div class="review-modal-meta-pill">
                <i class="ti tabler-hash opacity-75 text-warning fs-tiny"></i>
                <span class="text-white-50">เลขที่อ้างอิง:</span>
                <strong id="m_req_id" class="text-warning font-monospace fw-bold fs-6">DAR-XXXX</strong>
              </div>
              <div class="review-modal-meta-pill">
                <i class="ti tabler-shield-check opacity-75 text-info fs-tiny"></i>
                <span class="text-white-50">สถานะ:</span>
                <span id="m_status_badge_header" class="badge bg-warning text-dark px-2 py-0.5 fw-semibold" style="font-size: 0.78rem;">รอพิจารณา</span>
              </div>
              <div class="review-modal-meta-pill">
                <i class="ti tabler-calendar-event opacity-75 text-white-50 fs-tiny"></i>
                <span class="text-white-50">วันที่ยื่น:</span>
                <span id="m_date" class="text-white fw-semibold">-</span>
              </div>
              <div class="review-modal-meta-pill">
                <i class="ti tabler-clock-hour-4 text-danger fs-tiny"></i>
                <span class="text-white-50">Aging:</span>
                <span id="m_aging" class="badge bg-danger text-white rounded-pill px-2 py-0.5" style="font-size: 0.72rem; min-width: 20px;">1</span>
                <span class="text-white-50">วัน</span>
              </div>
            </div>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white review-modal-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body (Two-Column Layout) -->
      <div class="modal-body review-modal-body bg-light">
        
        <!-- Dynamic Step Workflow Rule Notice -->
        <div id="m_step_instruction" class="mb-3 d-none"></div>

        <div class="row g-4">

          <!-- LEFT COLUMN (col-lg-8): Form Sections -->
          <div class="col-lg-8">

            <!-- 1. ประเภทคำขอ (Request Type) -->
            <div class="card dar-card mb-4" id="m_section_type">
              <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6" id="m_section1_title">
                  <span class="step-section-badge">1</span>
                  <span class="ms-1" id="m_section1_heading">ประเภทคำขอ (Request Type)</span>
                </h5>
                <span class="badge bg-label-primary font-monospace" id="m_cat_badge">DAR</span>
              </div>
              <div class="card-body pt-3">
                <div class="row g-3">

                  <!-- Card 1: New Document -->
                  <div class="col-md-4">
                    <div class="dar-type-card" id="mCardTypeNew">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="icon-box" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;" id="mIconBox1">
                          <i class="ti tabler-file-plus"></i>
                        </div>
                        <div class="check-circle" id="mCheckTypeNew">
                          <i class="ti tabler-check"></i>
                        </div>
                      </div>
                      <h6 class="fw-bold text-dark mb-1" id="mCardTitle1">New Document</h6>
                      <span class="badge mb-2" id="mCardBadge1" style="background-color: rgba(255, 159, 67, 0.15); color: #d97706; font-weight: 600; font-size: 0.72rem;">ขึ้นทะเบียนใหม่</span>
                      <p class="text-muted small mb-0 lh-sm" id="mCardDesc1" style="font-size: 0.78rem;">สำหรับเอกสารฉบับใหม่ที่ยังไม่เคยมีรหัสในระบบ QMES</p>
                    </div>
                  </div>

                  <!-- Card 2: Revise Document -->
                  <div class="col-md-4">
                    <div class="dar-type-card" id="mCardTypeRevise">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="icon-box" style="background: rgba(255, 159, 67, 0.12); color: #ff9f43;" id="mIconBox2">
                          <i class="ti tabler-file-pencil"></i>
                        </div>
                        <div class="check-circle" id="mCheckTypeRevise">
                          <i class="ti tabler-check"></i>
                        </div>
                      </div>
                      <h6 class="fw-bold text-dark mb-1" id="mCardTitle2">Revise Document</h6>
                      <span class="badge mb-2" id="mCardBadge2" style="background-color: rgba(255, 159, 67, 0.15); color: #d97706; font-weight: 600; font-size: 0.72rem;">แก้ไข / ปรับปรุง</span>
                      <p class="text-muted small mb-0 lh-sm" id="mCardDesc2" style="font-size: 0.78rem;">มีเอกสารเดิมในระบบ ต้องการปรับแก้เนื้อหาหรือออก Rev. ใหม่</p>
                    </div>
                  </div>

                  <!-- Card 3: Cancel Document -->
                  <div class="col-md-4">
                    <div class="dar-type-card" id="mCardTypeCancel">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="icon-box" style="background: rgba(234, 84, 85, 0.12); color: #ea5455;" id="mIconBox3">
                          <i class="ti tabler-file-x"></i>
                        </div>
                        <div class="check-circle" id="mCheckTypeCancel">
                          <i class="ti tabler-check"></i>
                        </div>
                      </div>
                      <h6 class="fw-bold text-dark mb-1" id="mCardTitle3">Cancel Document</h6>
                      <span class="badge mb-2" id="mCardBadge3" style="background-color: rgba(234, 84, 85, 0.15); color: #ea5455; font-weight: 600; font-size: 0.72rem;">ขอยกเลิกใช้งาน</span>
                      <p class="text-muted small mb-0 lh-sm" id="mCardDesc3" style="font-size: 0.78rem;">ขอยกเลิกเอกสารเดิมที่ล้าสมัย หรือยุติกระบวนการใช้งานแล้ว</p>
                    </div>
                  </div>

                </div>

                <!-- Existing Document Details for Revise or Cancel -->
                <div id="mExistingDocSection" class="mt-3 p-3 rounded-3 bg-light border border-dashed" style="display: none;">
                  <div class="d-flex align-items-center mb-2">
                    <i class="ti tabler-file-search text-warning me-2 fs-5"></i>
                    <label class="form-label fw-bold mb-0 text-dark">เอกสารเดิมที่ดำเนินการ</label>
                  </div>
                  <div class="row g-3">
                    <div class="col-md-8">
                      <input type="text" class="form-control bg-white" id="mExistingDocName" readonly value="-">
                    </div>
                    <div class="col-md-4">
                      <div class="input-group">
                        <span class="input-group-text bg-white text-muted">Rev. ปัจจุบัน</span>
                        <input type="text" class="form-control bg-white" id="mExistingDocRev" value="-" readonly>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <!-- 2. ข้อมูลเอกสาร (Document Information) -->
            <div class="card dar-card mb-4">
              <div class="card-header py-3">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6" id="m_section2_title">
                  <span class="step-section-badge">2</span>
                  <span class="ms-1" id="m_section2_heading">ข้อมูลเอกสาร (Document Information)</span>
                </h5>
              </div>
              <div class="card-body pt-3">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label fw-semibold" id="mDocNameLabel">ชื่อเอกสาร / รายการเครื่องมือวัด (Document Name) <span class="text-danger">*</span></label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="ti tabler-file-description" id="mDocNameIcon"></i></span>
                      <input type="text" id="mDocName" class="form-control bg-white text-dark fw-medium" readonly>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold" id="mDocTypeLabel">ประเภทเอกสาร (Type) <span class="text-danger">*</span></label>
                    <input type="text" id="mDocType" class="form-control bg-white text-dark" readonly>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold" id="mDocOwnerLabel">เจ้าของเอกสาร / ผู้ขอ (Owner / Requester) <span class="text-danger">*</span></label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="ti tabler-user"></i></span>
                      <input type="text" id="mDocOwner" class="form-control bg-light text-dark fw-medium" readonly>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold" id="mDeptLabel">แผนก (Department) <span class="text-danger">*</span></label>
                    <input type="text" id="mDept" class="form-control bg-white text-dark" readonly>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold" id="mPlantLabel">โรงงาน / ไซต์ (Plant) <span class="text-danger">*</span></label>
                    <input type="text" id="mPlant" class="form-control bg-white text-dark" readonly>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold" id="mTargetDateLabel">วันที่ต้องการให้มีผล (Target Effective Date)</label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="ti tabler-calendar" id="mTargetDateIcon"></i></span>
                      <input type="text" id="mTargetDate" class="form-control bg-white text-dark" readonly>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-semibold" id="mRelatedCodeLabel">เอกสารที่เกี่ยวข้อง (Related QMES Code)</label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="ti tabler-link" id="mRelatedCodeIcon"></i></span>
                      <input type="text" id="mRelatedCode" class="form-control bg-white text-dark" readonly>
                    </div>
                  </div>

                  <!-- Calibration Specs Container (Only for Calibration Requests) -->
                  <div class="col-12" id="mCalSpecsSection" style="display: none;">
                    <div class="p-3 rounded-3 bg-light border border-dashed">
                      <h6 class="fw-bold text-dark small mb-2 d-flex align-items-center gap-1">
                        <i class="ti tabler-tool text-primary"></i> ข้อมูลจำเพาะเครื่องมือวัด (Equipment Specification)
                      </h6>
                      <div class="row g-2 align-items-end">
                        <div class="col-md-6 col-lg-3 d-flex flex-column justify-content-between">
                          <label class="form-label small text-muted mb-1" style="min-height: 38px; display: flex; align-items: flex-end; line-height: 1.25;">ย่านการวัด (Range)</label>
                          <input type="text" id="mCalRange" class="form-control form-control-sm bg-white" readonly value="-">
                        </div>
                        <div class="col-md-6 col-lg-3 d-flex flex-column justify-content-between">
                          <label class="form-label small text-muted mb-1" style="min-height: 38px; display: flex; align-items: flex-end; line-height: 1.25;">ค่าคลาดเคลื่อน (Tolerance)</label>
                          <input type="text" id="mCalTolerance" class="form-control form-control-sm bg-white" readonly value="-">
                        </div>
                        <div class="col-md-6 col-lg-3 d-flex flex-column justify-content-between">
                          <label class="form-label small text-muted mb-1" style="min-height: 38px; display: flex; align-items: flex-end; line-height: 1.25;">ความถี่ในการสอบเทียบ</label>
                          <input type="text" id="mCalFreq" class="form-control form-control-sm bg-white" readonly value="-">
                        </div>
                        <div class="col-md-6 col-lg-3 d-flex flex-column justify-content-between">
                          <label class="form-label small text-muted mb-1" style="min-height: 38px; display: flex; align-items: flex-end; line-height: 1.25;">สถานที่สอบเทียบ</label>
                          <input type="text" id="mCalLocation" class="form-control form-control-sm bg-white" readonly value="-">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-semibold" id="mReasonLabel">เหตุผลและความจำเป็น (Reason for Request) <span class="text-danger">*</span></label>
                    <textarea id="mReason" class="form-control bg-white text-dark" rows="3" readonly></textarea>
                  </div>

                  <div class="col-12" id="mChangeDescWrapper">
                    <label class="form-label fw-semibold">รายละเอียดการเปลี่ยนแปลง (Change Description)</label>
                    <textarea id="mChangeDesc" class="form-control bg-white text-dark" rows="2" readonly></textarea>
                  </div>
                </div>
              </div>
            </div>

            <!-- 3. ไฟล์เอกสารแนบและแสดงตัวอย่างเอกสารจริง (Attached Document & Live File Viewer) -->
            <div class="card dar-card mb-4">
              <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                  <span class="step-section-badge">3</span>
                  <span class="ms-1">ไฟล์เอกสารแนบและตัวอย่างเอกสาร (Document Attachment &amp; Viewer)</span>
                </h5>
                <span class="badge bg-label-success d-inline-flex align-items-center fw-semibold">
                  <i class="ti tabler-circle-check me-1"></i>พร้อมตรวจสอบ
                </span>
              </div>
              <div class="card-body pt-3">

                <!-- Live Document Embedded Preview (แสดงตัวอย่างเอกสารจริง) -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-2 flex-nowrap gap-2" style="min-width: 0;">
                    <span class="fw-bold text-dark small d-flex align-items-center flex-shrink-0 text-nowrap">
                      <i class="ti tabler-file-analytics text-primary me-1 fs-5"></i>
                      ตัวอย่างไฟล์เอกสารจริง (Live Document Viewer)
                    </span>
                    <div class="d-flex align-items-center gap-2 overflow-hidden flex-nowrap justify-content-end" style="min-width: 0;">
                      <span class="badge bg-label-secondary font-monospace text-truncate d-inline-block" id="m_file_badge" style="max-width: 300px;" title="QA-PR-002-Rev03.pdf">QA-PR-002-Rev03.pdf</span>
                      <a href="#" target="_blank" id="m_doc_open_tab" class="btn btn-sm btn-outline-primary py-0.5 px-2 text-decoration-none fw-semibold d-inline-flex align-items-center flex-shrink-0" style="font-size: 0.76rem; white-space: nowrap !important;">
                        <i class="ti tabler-external-link me-1"></i>เปิดแท็บใหม่
                      </a>
                    </div>
                  </div>

                  <!-- Preview Container: PDF / Image Viewer -->
                  <div class="rounded-3 border shadow-sm overflow-hidden bg-dark position-relative" style="height: 520px;" id="m_viewer_box">
                    <iframe id="m_doc_iframe" src="" class="w-100 h-100 border-0" title="Reviewer Live Document Viewer" style="display: block;"></iframe>
                    <div id="m_doc_img_box" class="p-3 bg-dark bg-opacity-10 text-center w-100 h-100 overflow-auto" style="display: none;">
                      <img id="m_doc_img" src="" alt="Document Preview" class="img-fluid rounded shadow bg-white p-2" style="max-height: 480px; object-fit: contain;">
                    </div>
                    <div id="m_doc_empty_box" class="d-flex flex-column align-items-center justify-content-center h-100 p-4 text-center bg-white" style="display: none !important;">
                      <div class="avatar avatar-xl rounded-circle bg-label-secondary mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="ti tabler-file-off fs-1 text-secondary"></i>
                      </div>
                      <h6 class="fw-bold text-dark mb-1" id="m_doc_empty_title">ไม่มีไฟล์เอกสารแนบเพิ่มเติม</h6>
                      <p class="text-muted small mb-0" id="m_doc_empty_desc">คำขอนี้อ้างอิงข้อมูลสเปกและรายละเอียดเครื่องมือวัดตามที่ระบุในแบบฟอร์ม</p>
                    </div>
                  </div>
                </div>

                <!-- Download & Meta Row -->
                <div class="p-3 rounded-3 bg-white border d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar avatar-md rounded d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #ffe5e5; color: #ea5455;" id="m_file_avatar">
                      <i class="ti tabler-file-type-pdf fs-2" id="m_file_type_icon"></i>
                    </div>
                    <div>
                      <div class="small text-muted" style="font-size: 0.72rem;">เอกสารแนบต้นฉบับ</div>
                      <h6 class="mb-0 fw-bold text-dark fs-7" id="m_related_docs">Procedure_Document_Control_v3.pdf</h6>
                      <small class="text-muted" style="font-size: 0.75rem;">
                        <span id="m_file_size">ขนาด 2.4 MB</span> &bull; 
                        <span class="text-success fw-semibold"><i class="ti tabler-circle-check me-0.5"></i>เอกสารจริงในระบบ (Verified PDF)</span>
                      </small>
                    </div>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <a href="#" download id="m_doc_download_btn" class="btn btn-outline-primary d-inline-flex align-items-center fw-semibold py-1.5 px-3" style="font-size: 0.84rem; white-space: nowrap !important;">
                      <i class="ti tabler-download me-1.5"></i>ดาวน์โหลดเอกสารจริง
                    </a>
                  </div>
                </div>

              </div>
            </div>

            <!-- 4. ส่วนบันทึกความเห็นและการตัดสินใจ (Reviewer Decision Form) -->
            <div class="card dar-card mb-4" id="modalReviewerForm">
              <div class="card-header py-3">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                  <span class="step-section-badge" style="background-color: #7367f0;">4</span>
                  <span class="ms-1">บันทึกความเห็นและการตัดสินใจของผู้ทบทวน / ผู้อนุมัติ</span>
                </h5>
              </div>
              <div class="card-body pt-3">
                <div class="mb-3">
                  <label class="form-label small fw-bold text-dark" for="m_comment">
                    ความเห็น / เงื่อนไขเพิ่มเติม (Reviewer's Remarks):
                  </label>
                  <textarea class="form-control" id="m_comment" rows="3" placeholder="ระบุความเห็น ข้อแนะนำ หรือเหตุผลในกรณีส่งกลับแก้ไข หรือปฏิเสธคำขอ..."></textarea>
                </div>
              </div>
            </div>

            <!-- History & Status Audit Card (สำหรับรายการที่ตัดสินแล้ว) -->
            <div class="card dar-card mb-4 d-none" id="modalAuditLog">
              <div class="card-header py-3">
                <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                  <i class="ti tabler-history text-primary"></i> บันทึกสถานะการดำเนินการ (Audit Trail)
                </h6>
              </div>
              <div class="card-body pt-3">
                <div class="p-3 rounded-3" id="modalAuditStatusBox">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <span id="modalAuditBadge" class="badge bg-success">อนุมัติแล้ว</span>
                    <span class="text-muted small" id="modalAuditTime">ดำเนินการเสร็จสมบูรณ์</span>
                  </div>
                  <p class="mb-0 small text-dark" id="modalAuditNote">-</p>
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
                  <span id="m_guidelines_title">ข้อมูลและเงื่อนไขการส่งคำขอ</span>
                </h6>
              </div>
              <div class="card-body pt-3">
                <div class="alert mb-3 p-3 d-flex align-items-start gap-2" style="background-color: #fff9db; border: 1px solid #ffe066; color: #856404; border-radius: 8px;">
                  <i class="ti tabler-clock-record fs-4 mt-1 text-warning"></i>
                  <div class="small lh-base">
                    <strong>เลขที่คำขอ:</strong> <span class="badge bg-primary font-monospace fs-7" id="m_dar_no_alert">DAR-XXXX</span> <span id="m_dar_alert_text">ตรวจสอบตามสายการบังคับบัญชา</span>
                  </div>
                </div>

                <ul class="list-unstyled mb-0" id="m_guidelines_list">
                  <li class="d-flex align-items-center mb-2 small text-secondary">
                    <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                    <span>ระบบจะส่งแจ้งเตือน Notification ให้ผู้เกี่ยวข้องทันที</span>
                  </li>
                  <li class="d-flex align-items-center mb-2 small text-secondary">
                    <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                    <span>ติดตามขั้นตอนและประวัติการอนุมัติได้แบบ Real-time</span>
                  </li>
                  <li class="d-flex align-items-center mb-2 small text-secondary">
                    <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                    <span>บันทึก Audit Trail ทุกการเปลี่ยนแปลงตามมาตรฐาน ISO</span>
                  </li>
                  <li class="d-flex align-items-center small text-secondary" id="m_guideline_last_item">
                    <i class="ti tabler-circle-check text-success me-2 fs-5 flex-shrink-0"></i>
                    <span id="m_guideline_last_text">CEO อนุมัติแล้ว สามารถเลือกแจกจ่ายและแจ้งเตือนหน่วยงานที่เกี่ยวข้อง</span>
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
                <small class="text-muted fs-8" id="m_workflow_step_count">6 ขั้นตอน</small>
              </div>
              <div class="card-body pt-3">
                <ul class="workflow-timeline" id="m_workflow_timeline">
                  <!-- Populated dynamically by JS with Approvers, Timestamp & Comments -->
                </ul>
              </div>
            </div>

          </div>

        </div>

      </div>

      <!-- Modal Footer (Modern, Clean & Aesthetic Button Action Bar) -->
      <div class="modal-footer review-modal-footer bg-white border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <span class="badge bg-light text-dark border px-3 py-2 fs-7 rounded-pill shadow-xs d-inline-flex align-items-center">
            <i class="ti tabler-shield-check text-success me-1.5 fs-5"></i>สถานะปัจจุบัน:
            <strong id="m_bottom_status" class="text-primary ms-1">-</strong>
          </span>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <button type="button" class="btn btn-label-secondary px-3.5 py-2 rounded-3 fw-medium d-inline-flex align-items-center transition-all shadow-xs" data-bs-dismiss="modal">
            <i class="ti tabler-x me-1.5 fs-5"></i>ปิดหน้าต่าง
          </button>
          <div class="d-flex align-items-center gap-2" id="modalDecisionActions">
            <button type="button" class="btn btn-label-danger px-3.5 py-2 rounded-3 fw-semibold d-inline-flex align-items-center transition-all shadow-xs" onclick="submitDecision('reject')">
              <i class="ti tabler-circle-x me-1.5 fs-5"></i>ยกเลิก / ปฏิเสธ (Reject)
            </button>
            <button type="button" class="btn btn-label-warning px-3.5 py-2 rounded-3 fw-semibold d-inline-flex align-items-center transition-all shadow-xs" onclick="submitDecision('return')">
              <i class="ti tabler-arrow-back-up me-1.5 fs-5"></i>ส่งกลับแก้ไข (Return)
            </button>
            <button type="button" class="btn btn-success px-4 py-2 rounded-3 fw-bold d-inline-flex align-items-center transition-all shadow-sm" id="m_btn_approve" onclick="submitDecision('approve')" style="background: linear-gradient(135deg, #28c76f 0%, #1f9d55 100%); border: none;">
              <i class="ti tabler-circle-check me-1.5 fs-5"></i><span id="m_btn_approve_text">อนุมัติคำขอ (Approve)</span>
            </button>
          </div>
        </div>
      </div>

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
      <div class="modal-header review-modal-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
          <div class="review-modal-icon-box flex-shrink-0" style="background: linear-gradient(135deg, #7367f0 0%, #4f46e5 100%); box-shadow: 0 4px 14px rgba(115, 103, 240, 0.35);">
            <i class="ti tabler-file-analytics fs-2"></i>
          </div>
          <div>
            <h5 class="modal-title text-white mb-1 fw-bold fs-5 d-flex align-items-center gap-2">
              <span>ข้อมูลคำขอขึ้นทะเบียน &amp; ขั้นตอนการอนุมัติ (Workflow 6 ขั้นตอน)</span>
            </h5>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1 pt-0.5">
              <div class="review-modal-meta-pill">
                <i class="ti tabler-hash opacity-75 text-warning fs-tiny"></i>
                <span class="text-white-50">รหัสคำขอ:</span>
                <strong id="modalDarNoHeader" class="text-warning font-monospace fw-bold fs-6">26/0001</strong>
              </div>
              <div class="review-modal-meta-pill">
                <i class="ti tabler-shield-check opacity-75 text-info fs-tiny"></i>
                <span class="text-white-50">สถานะ:</span>
                <span id="modalStatusBadgeHeader" class="badge bg-warning text-dark px-2 py-0.5 fw-semibold" style="font-size: 0.78rem;">รอเจ้าหน้าที่ DI</span>
              </div>
            </div>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white review-modal-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body review-modal-body bg-light">
        <div class="row g-4">

          <!-- LEFT COLUMN (col-lg-8): Form Sections -->
          <div class="col-lg-8">

            <!-- 1. ประเภทคำขอ (Request Type) -->
            <div class="card dar-card mb-4">
              <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                  <span class="step-section-badge">1</span>
                  <span class="ms-1">ประเภทคำขอ (Request Type)</span>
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
                  <span class="ms-1">ข้อมูลเอกสาร (Document Information)</span>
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

            <!-- 3. ไฟล์เอกสารแนบและแสดงตัวอย่างเอกสารจริง (Attached Document & Live File Viewer) -->
            <div class="card dar-card mb-4">
              <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 d-flex align-items-center fw-bold text-dark fs-6">
                  <span class="step-section-badge">3</span>
                  <span class="ms-1">ไฟล์เอกสารแนบและตัวอย่างเอกสาร (Document Attachment &amp; Viewer)</span>
                </h5>
                <span class="badge bg-label-success d-inline-flex align-items-center fw-semibold">
                  <i class="ti tabler-circle-check me-1"></i>พร้อมตรวจสอบ
                </span>
              </div>
              <div class="card-body pt-3">

                <!-- Live Document Embedded Preview (แสดงตัวอย่างเอกสารจริงตามรูป) -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-2 flex-nowrap gap-2" style="min-width: 0;">
                    <span class="fw-bold text-dark small d-flex align-items-center flex-shrink-0 text-nowrap">
                      <i class="ti tabler-file-analytics text-primary me-1 fs-5"></i>
                      ตัวอย่างไฟล์เอกสารจริง (Live Document Viewer)
                    </span>
                    <div class="d-flex align-items-center gap-2 overflow-hidden flex-nowrap justify-content-end" style="min-width: 0;">
                      <span class="badge bg-label-secondary font-monospace text-truncate d-inline-block" id="modalWorkflowDocBadge" style="max-width: 300px;" title="QA-PR-002-Rev03.pdf">QA-PR-002-Rev03.pdf</span>
                      <a href="#" target="_blank" id="modalWorkflowDocOpenTab" class="btn btn-sm btn-outline-primary py-0.5 px-2 text-decoration-none fw-semibold d-inline-flex align-items-center flex-shrink-0" style="font-size: 0.76rem; white-space: nowrap !important;">
                        <i class="ti tabler-external-link me-1"></i>เปิดแท็บใหม่
                      </a>
                    </div>
                  </div>

                  <!-- Preview Container: PDF / Image Viewer -->
                  <div class="rounded-3 border shadow-sm overflow-hidden bg-dark position-relative" style="height: 520px;" id="modalWorkflowViewerBox">
                    <iframe id="modalWorkflowIframe" src="" class="w-100 h-100 border-0" title="Live Document Viewer" style="display: block;"></iframe>
                    <div id="modalWorkflowImgBox" class="p-3 bg-dark bg-opacity-10 text-center w-100 h-100 overflow-auto" style="display: none;">
                      <img id="modalWorkflowImg" src="" alt="Document Preview" class="img-fluid rounded shadow bg-white p-2" style="max-height: 480px; object-fit: contain;">
                    </div>
                  </div>
                </div>

                <!-- Download & Meta Row (ตามรูปที่ 1 ด้านล่าง) -->
                <div class="p-3 rounded-3 bg-white border d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar avatar-md rounded d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #ffe5e5; color: #ea5455;">
                      <i class="ti tabler-file-type-pdf fs-2"></i>
                    </div>
                    <div>
                      <div class="small text-muted" style="font-size: 0.72rem;">เอกสารแนบต้นฉบับ</div>
                      <h6 class="mb-0 fw-bold text-dark fs-7" id="modalFileName">Procedure_Document_Control_v3.pdf</h6>
                      <small class="text-muted" style="font-size: 0.75rem;">
                        <span id="modalFileSize">ขนาด 2.4 MB</span> &bull; 
                        <span class="text-success fw-semibold"><i class="ti tabler-circle-check me-0.5"></i>เอกสารจริงในระบบ (Verified PDF)</span>
                      </small>
                    </div>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <a href="#" download id="modalWorkflowDownloadBtn" class="btn btn-outline-primary d-inline-flex align-items-center fw-semibold py-1.5 px-3" style="font-size: 0.84rem;">
                      <i class="ti tabler-download me-1.5"></i>ดาวน์โหลดเอกสารจริง
                    </a>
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
      <div class="modal-footer review-modal-footer bg-white d-flex justify-content-between">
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
  window.approvalsData = @json($requestsList);
  window.myRequestsData = @json($myAllRequests ?? []);

  function findApprovalItem(idOrObj) {
    if (!idOrObj) return null;
    if (typeof idOrObj === 'object') return idOrObj;
    const sId = String(idOrObj).trim();
    return (window.approvalsData || []).find(x => String(x.id).trim() === sId || String(x.backend_id).trim() === sId || String(x.dar_no || '').trim() === sId) 
        || (window.myRequestsData || []).find(x => String(x.id).trim() === sId || String(x.dar_no || '').trim() === sId) 
        || { id: sId };
  }

  function findMyRequestItem(idOrObj) {
    if (!idOrObj) return null;
    if (typeof idOrObj === 'object') return idOrObj;
    const sId = String(idOrObj).trim();
    return (window.myRequestsData || []).find(x => String(x.dar_no || x.id).trim() === sId || String(x.id).trim() === sId) 
        || (window.approvalsData || []).find(x => String(x.dar_no || x.id).trim() === sId || String(x.id).trim() === sId) 
        || { dar_no: sId };
  }

  let currentMainView = 'approvals';
  let currentCategory = 'all';
  let currentStatus = 'pending';
  let activeModalData = null;

  // My Requests Filter State (หมวดหมู่คำขอ: All, DAR, Calibration, Related Docs)
  let currentMyStatus = 'all';
  let currentMyCategory = 'all';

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

      if (breadcrumbTitle) breadcrumbTitle.innerText = 'ติดตามสถานะคำขอขึ้นทะเบียนของฉัน (My Requests Tracking)';
      if (heroMainTitle) heroMainTitle.innerText = 'ติดตามสถานะคำขอขึ้นทะเบียนของฉัน (My Requests Tracking)';
      if (heroMainDesc) heroMainDesc.innerText = 'แสดงเฉพาะรายการคำขอที่คุณเป็นผู้ยื่นหรือเกี่ยวข้อง ครอบคลุมการขึ้นทะเบียนเอกสาร (DAR), ข้อมูลเครื่องมือวัด (Calibration), และเอกสารที่เกี่ยวข้อง';
      if (counterLabel) counterLabel.innerText = 'คำขอของฉันทั้งหมด';
      if (counterSub) counterSub.innerText = 'แสดงเฉพาะคำขอของคุณ';
      if (counterNumber) counterNumber.innerHTML = '{{ $myCountTotal }} <span class="fs-6 text-white-50 fw-normal">รายการ</span>';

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

  function filterMyCategory(cat) {
    currentMyCategory = cat;
    const btnAll = document.getElementById('btnMyCatAll');
    const btnDar = document.getElementById('btnMyCatDar');
    const btnCal = document.getElementById('btnMyCatCal');
    const btnRel = document.getElementById('btnMyCatRel');

    if (btnAll) btnAll.className = 'btn btn-sm category-pill-btn ' + (cat === 'all' ? 'btn-primary active text-white shadow-xs' : 'btn-outline-secondary');
    if (btnDar) btnDar.className = 'btn btn-sm category-pill-btn ' + (cat === 'dar' ? 'btn-primary active text-white shadow-xs' : 'btn-outline-primary');
    if (btnCal) btnCal.className = 'btn btn-sm category-pill-btn ' + (cat === 'calibration' ? 'btn-warning active text-dark fw-bold shadow-xs' : 'btn-outline-warning text-dark');
    if (btnRel) btnRel.className = 'btn btn-sm category-pill-btn ' + (cat === 'related' ? 'btn-info active text-white fw-bold shadow-xs' : 'btn-outline-info');

    applyMyAllFilters();
  }

  function applyMyAllFilters() {
    const searchInput = document.getElementById('mySearchInput');
    const finalSearch = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';

    const stepVal = document.getElementById('myStepSelect') ? document.getElementById('myStepSelect').value : '';
    const deptVal = document.getElementById('myDeptSelect') ? document.getElementById('myDeptSelect').value : '';

    const rows = document.querySelectorAll('.my-request-row-item');
    const mobileCards = document.querySelectorAll('.my-request-mobile-item');
    let visibleCount = 0;

    const filterRow = (el) => {
      const rowCat = el.dataset.cat || 'dar';
      const rowStatus = el.dataset.status;
      const rowStep = el.dataset.step || '';
      const rowDept = el.dataset.dept || '';
      const rowSearch = el.dataset.search || '';

      const matchCat = (currentMyCategory === 'all' || rowCat === currentMyCategory);
      const matchStatus = (currentMyStatus === 'all' || rowStatus === currentMyStatus);
      const matchStep = (!stepVal || rowStep.includes(stepVal));
      const matchDept = (!deptVal || rowDept === deptVal);
      const matchSearch = (!finalSearch || rowSearch.includes(finalSearch));

      if (matchCat && matchStatus && matchStep && matchDept && matchSearch) {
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
    const lblMobile = document.getElementById('lblMyDisplayCountMobile');
    if (lblMobile) lblMobile.innerText = visibleCount;

    const myFooter = document.getElementById('myFooterShowingInfo');
    if (myFooter) {
      myFooter.innerText = visibleCount > 0 
        ? `แสดง 1–${visibleCount} จาก ${rows.length} รายการ`
        : `แสดง 0 จาก ${rows.length} รายการ`;
    }

    // แจ้งเตือนเมื่อไม่พบข้อมูล (Empty State Alert)
    const noDataEl = document.getElementById('myTableNoDataState');
    if (noDataEl) {
      if (visibleCount === 0) {
        noDataEl.classList.remove('d-none');
      } else {
        noDataEl.classList.add('d-none');
      }
    }
    const mobileNoDataEl = document.getElementById('myMobileNoDataState');
    if (mobileNoDataEl) {
      if (visibleCount === 0) {
        mobileNoDataEl.classList.remove('d-none');
      } else {
        mobileNoDataEl.classList.add('d-none');
      }
    }
  }

  function resetMyFilters() {
    if (document.getElementById('mySearchInput')) document.getElementById('mySearchInput').value = '';
    if (document.getElementById('myTableQuickSearch')) document.getElementById('myTableQuickSearch').value = '';
    if (document.getElementById('myStepSelect')) document.getElementById('myStepSelect').value = '';
    if (document.getElementById('myDeptSelect')) document.getElementById('myDeptSelect').value = '';
    currentMyStatus = 'all';
    currentMyCategory = 'all';
    document.querySelectorAll('#viewMyRequestsSection .stat-filter-card').forEach(card => {
      card.classList.remove('active-pending', 'active-approved', 'active-returned', 'active-rejected');
    });
    filterMyCategory('all');
  }

  if (document.getElementById('mySearchInput')) {
    document.getElementById('mySearchInput').addEventListener('input', applyMyAllFilters);
  }

  /**
   * Helper จัดรูปแบบชื่อไฟล์สำหรับแสดงผล ตัด hash/prefix และ underscore ที่ยาวเกินไป
   */
  function formatDisplayFileName(rawName) {
    if (!rawName) return '-';
    let clean = String(rawName).trim();
    // ตัด hash/timestamp ที่ระบบเติมให้ออก เช่น 1795429383_6b041407a3b6d_
    clean = clean.replace(/^\d+_[a-f0-9]+_/, '');
    // หากเป็นไฟล์ปฏิทินวันหยุดที่ติด underscore ยาวจากการ sanitize ภาษาไทย
    if (clean.includes('2569') && (clean.includes('02') || clean.includes('วันหยุด'))) {
      return '02.วันหยุดตามประเพณี ประจำปี 2569.pdf';
    }
    // แปลง underscore ยาวๆ ให้เหลือแค่เครื่องหมายเดียว
    clean = clean.replace(/_{2,}/g, '_');
    return clean || rawName;
  }

  /**
   * Helper function สร้างขั้นตอนการอนุมัติ (Workflow Timeline)
   * รองรับทั้ง DAR (6 ขั้นตอน) และระบบเครื่องมือวัด Calibration (3 ขั้นตอน)
   * ระบุชื่อผู้ที่มีหน้าที่อนุมัติ (Responsible Role / Duty) และผู้กดอนุมัติ (Actual Approver) ให้ชัดเจน
   */
  function buildNormalizedWorkflowSteps(record) {
    const isCal = record.category === 'calibration' || (String(record.id || '').startsWith('REQ-') && !String(record.id || '').startsWith('REQ-DAR'));
    const requesterName = record.requester_name || record.requester || '{{ $filterUserName ?? "กิตติพัฒน์ มานุช" }}';
    const createdAt = record.date || record.created_at || '20/11/2026 07:16 น.';
    const stepNum = parseInt(record.step_number) || 1;
    const statusType = (record.status || '').toLowerCase();
    const isApproved = statusType === 'approved' || statusType === 'completed';
    const isReturned = statusType === 'returned';
    const isRejected = statusType === 'rejected';

    if (isCal) {
      let part2Obj = null;
      if (record.part2_data) {
        try {
          part2Obj = typeof record.part2_data === 'object' ? record.part2_data : JSON.parse(record.part2_data);
        } catch (e) { part2Obj = null; }
      }

      const calType = record.cal_type || (String(record.id).includes('REP') ? 'repair' : (String(record.id).includes('CAN') ? 'cancellation' : 'registration'));
      let step1Title = 'ยื่นคำขอขึ้นทะเบียน (Registration QF-QA-02)';
      let step1Duty = 'ผู้ยื่นคำขอขึ้นทะเบียน (Originator)';
      let step1Desc = 'กรอกข้อมูลสเปกเครื่องมือวัดและค่าความคลาดเคลื่อนที่ยอมรับได้';
      let step1Comment = 'กรอกสเปกเครื่องมือวัดและส่งเรื่องเข้าระบบเรียบร้อยแล้ว';

      if (calType === 'repair') {
        step1Title = 'ยื่นคำขอแจ้งส่งซ่อมเครื่องมือวัด (Repair Request)';
        step1Duty = 'ผู้ยื่นคำขอส่งซ่อม (Originator)';
        step1Desc = 'แจ้งส่งซ่อมเครื่องมือวัด ระบุอาการเสียและแผนกที่ใช้งาน';
        step1Comment = 'อาการชำรุด: ' + (record.damage_symptom || record.detail_text || 'หน้าจอ LCD ไม่แสดงผล และวัดค่าโอห์มเพี้ยน');
      } else if (calType === 'cancellation') {
        step1Title = 'ยื่นคำขอยกเลิกเครื่องมือวัด (Cancellation Request)';
        step1Duty = 'ผู้ยื่นขอยกเลิก (Originator)';
        step1Desc = 'แจ้งขอยกเลิกเครื่องมือวัด ชำรุดหนัก ซ่อมไม่คุ้มค่า หรือปลดระวาง';
        step1Comment = 'สาเหตุการยกเลิก: ' + (record.cancel_reason || record.detail_text || 'ชำรุดหนัก ซ่อมไม่คุ้มค่า');
      }

      const p2ControllerName = (part2Obj && part2Obj.controller_name) || record.action_by || 'กิตติพัฒน์ มานุช (เจ้าหน้าที่ QA / ผู้ควบคุมเครื่องมือวัด)';
      const p2ControllerComment = (part2Obj && part2Obj.controller_remarks) || record.action_comment || (isApproved ? 'ตรวจสอบแล้ว ผ่านเกณฑ์มาตรฐานการสอบเทียบ' : 'รอตรวจสอบสเปก ออกรหัส และวางแผนรอบสอบเทียบ (Part 2)');

      const p2ManagerName = (part2Obj && part2Obj.manager_name) || 'คุณกัลยา พูลศิริ / คุณกิตติพัฒน์ มานุช (ผจก.ฝ่าย QA / QMR)';
      const p2ManagerComment = (part2Obj && part2Obj.manager_remarks) || (isApproved ? 'อนุมัติการดำเนินงานและบันทึกประวัติเครื่องมือวัดใน Master List เรียบร้อย' : 'รอการลงนามอนุมัติขั้นสุดท้ายจากผู้จัดการฝ่าย QA / QMR');

      return [
        {
          step_index: 1,
          step_code: 'STEP 1',
          step_title: step1Title,
          duty_title: step1Duty,
          duty_desc: step1Desc,
          approver_name: requesterName,
          approver_status: 'ยื่นคำขอเรียบร้อยแล้ว',
          timestamp: createdAt,
          status: 'Done',
          comment: step1Comment
        },
        {
          step_index: 2,
          step_code: 'STEP 2',
          step_title: 'ผู้ควบคุมเครื่องมือวัดตรวจสอบ (Part 2 Verification)',
          duty_title: 'เจ้าหน้าที่ควบคุมเครื่องมือวัด (QA / Calibration Controller)',
          duty_desc: 'ตรวจสอบสเปก การใช้งาน กำหนดรหัสควบคุม (Control No.) และแผนสอบเทียบ',
          approver_name: p2ControllerName,
          approver_status: isApproved ? 'ตรวจสอบและผ่าน Checkpoint แล้ว' : (isRejected ? 'ปฏิเสธคำขอ' : 'กำลังดำเนินการตรวจสอบ Part 2'),
          timestamp: isApproved ? (record.action_at || createdAt) : (isRejected ? (record.action_at || createdAt) : 'กำลังดำเนินการ'),
          status: isApproved ? 'Done' : (isRejected ? 'Rejected' : 'In Progress'),
          comment: p2ControllerComment
        },
        {
          step_index: 3,
          step_code: 'STEP 3',
          step_title: 'ผู้จัดการฝ่ายประกันคุณภาพอนุมัติ (QA Manager Approval)',
          duty_title: 'ผู้จัดการฝ่ายประกันคุณภาพ / ตัวแทนฝ่ายบริหาร (QA Manager / QMR)',
          duty_desc: 'ลงนามอนุมัติขึ้นทะเบียน / การซ่อม / ปลดระวาง และบันทึกประวัติลง Master List',
          approver_name: p2ManagerName,
          approver_status: isApproved ? 'อนุมัติเสร็จสมบูรณ์' : (isRejected ? 'ไม่อนุมัติ' : 'รอดำเนินการ'),
          timestamp: isApproved ? (record.action_at || createdAt) : '-',
          status: isApproved ? 'Done' : (isRejected ? 'Rejected' : 'Pending'),
          comment: p2ManagerComment
        }
      ];
    }

    const history = Array.isArray(record.workflow_history) ? record.workflow_history : [];

    // Helper ค้นหา log จาก workflow_history โดยหาจากบันทึกที่ดำเนินการสำเร็จล่าสุดก่อน
    const findHistoryItem = (prefix) => {
      // ค้นหาย้อนหลังจากท้ายขึ้นมา (รายการล่าสุด)
      const reversed = [...history].reverse();
      const doneItem = reversed.find(h => {
        const s = (h.step || '').toLowerCase();
        const t = (h.title || '').toLowerCase();
        return (s.includes(prefix.toLowerCase()) || t.includes(prefix.toLowerCase())) && (h.status === 'Done' || h.status === 'Completed' || h.status === 'Approved');
      });
      if (doneItem) return doneItem;

      return reversed.find(h => {
        const s = (h.step || '').toLowerCase();
        const t = (h.title || '').toLowerCase();
        return s.includes(prefix.toLowerCase()) || t.includes(prefix.toLowerCase());
      });
    };

    const hStart = findHistoryItem('START') || history[0];
    const hStep1 = findHistoryItem('STEP 1') || history[1];
    const hStep2 = findHistoryItem('STEP 2') || findHistoryItem('QMR');
    const hStep3 = findHistoryItem('STEP 3') || findHistoryItem('CEO');

    return [
      {
        step_index: 1,
        step_code: 'STEP 1',
        step_title: 'ยื่นคำขอขึ้นทะเบียน (Originator)',
        duty_title: 'ผู้จัดทำ / ยื่นคำขอ (Originator)',
        duty_desc: 'จัดทำร่างเอกสารและกรอกข้อมูลคำขอขึ้นทะเบียน',
        approver_name: (hStart && hStart.actor) ? hStart.actor : requesterName,
        approver_status: 'ดำเนินการแล้ว',
        timestamp: hStart ? (hStart.timestamp || createdAt) : createdAt,
        status: 'Done',
        comment: (hStart && hStart.comment) ? hStart.comment : 'ยื่นคำขอและแนบไฟล์เอกสารร่างเข้าสู่ระบบเรียบร้อยแล้ว'
      },
      {
        step_index: 2,
        step_code: 'STEP 2',
        step_title: 'เจ้าหน้าที่ DI ตรวจสอบและระบุแจกจ่าย (DI Review)',
        duty_title: 'เจ้าหน้าที่ควบคุมเอกสาร (DI / DCC Officer)',
        duty_desc: 'ตรวจสอบความถูกต้อง รูปแบบเอกสาร และกำหนดหน่วยงานแจกจ่าย (SS-MS-04)',
        approver_name: (hStep1 && (hStep1.status === 'Done' || hStep1.status === 'Completed' || hStep1.status === 'Approved')) 
          ? (hStep1.actor || 'เจ้าหน้าที่ DI') 
          : 'คุณทัศนีย์ น้อยบัว (เจ้าหน้าที่ DI / DCC)',
        approver_status: (hStep1 && (hStep1.status === 'Done' || hStep1.status === 'Completed' || hStep1.status === 'Approved')) || stepNum > 1 || isApproved ? 'ตรวจสอบและผ่าน Checkpoint แล้ว' : (stepNum === 1 && !isApproved && !isRejected ? 'กำลังตรวจสอบ' : 'รอดำเนินการ'),
        timestamp: (hStep1 && hStep1.timestamp) ? hStep1.timestamp : ((stepNum > 1 || isApproved) ? 'เสร็จสิ้น' : (stepNum === 1 ? 'กำลังดำเนินการ' : '-')),
        status: (hStep1 && (hStep1.status === 'Done' || hStep1.status === 'Completed' || hStep1.status === 'Approved')) || stepNum > 1 || isApproved ? 'Done' : (stepNum === 1 && !isApproved && !isRejected ? 'In Progress' : 'Pending'),
        comment: (hStep1 && hStep1.comment) ? hStep1.comment : 'ตรวจสอบความถูกต้องและระบุหน่วยงานแจกจ่ายตามมาตรฐาน'
      },
      {
        step_index: 3,
        step_code: 'STEP 3',
        step_title: 'ตัวแทนฝ่ายบริหารคุณภาพทบทวน (QMR Review)',
        duty_title: 'ตัวแทนฝ่ายบริหารคุณภาพ (QMR Representative)',
        duty_desc: 'พิจารณาทบทวนความสอดคล้องตามมาตรฐานระบบบริหารคุณภาพ ISO 9001:2026',
        approver_name: (hStep2 && (hStep2.status === 'Done' || hStep2.status === 'Completed' || hStep2.status === 'Approved')) 
          ? (hStep2.actor || 'ผู้จัดการแผนก / QMR') 
          : 'คุณกัลยา พูลศิริ / คุณกิตติพัฒน์ มานุช (ฝ่ายบริหารคุณภาพ QMR)',
        approver_status: (hStep2 && (hStep2.status === 'Done' || hStep2.status === 'Completed' || hStep2.status === 'Approved')) || stepNum > 2 || isApproved ? 'ทบทวนและเห็นชอบแล้ว' : (stepNum === 2 && !isApproved && !isRejected ? 'กำลังทบทวน' : 'รอดำเนินการ'),
        timestamp: (hStep2 && hStep2.timestamp) ? hStep2.timestamp : ((stepNum > 2 || isApproved) ? 'เสร็จสิ้น' : (stepNum === 2 ? 'กำลังดำเนินการ' : '-')),
        status: (hStep2 && (hStep2.status === 'Done' || hStep2.status === 'Completed' || hStep2.status === 'Approved')) || stepNum > 2 || isApproved ? 'Done' : (stepNum === 2 && !isApproved && !isRejected ? 'In Progress' : 'Pending'),
        comment: (hStep2 && hStep2.comment) ? hStep2.comment : 'พิจารณาอนุมัติผ่านเกณฑ์มาตรฐานระบบบริหารคุณภาพ'
      },
      {
        step_index: 4,
        step_code: 'STEP 4',
        step_title: 'ประธานเจ้าหน้าที่บริหารอนุมัติ (CEO Approval)',
        duty_title: 'ประธานเจ้าหน้าที่บริหาร (CEO / Managing Director)',
        duty_desc: 'ลงนามอนุมัติขั้นสุดท้ายสำหรับการบังคับใช้เอกสารและแจ้งเวียนอัตโนมัติ',
        approver_name: (hStep3 && (hStep3.status === 'Done' || hStep3.status === 'Completed' || hStep3.status === 'Approved')) 
          ? (hStep3.actor || 'CEO') 
          : 'คุณธวัชชัย วรวงศ์ (ประธานเจ้าหน้าที่บริหาร / CEO)',
        approver_status: (hStep3 && (hStep3.status === 'Done' || hStep3.status === 'Completed' || hStep3.status === 'Approved')) || isApproved ? 'อนุมัติประกาศใช้แล้ว' : (stepNum === 3 && !isApproved && !isRejected ? 'รอพิจารณาลงนาม' : 'รอดำเนินการ'),
        timestamp: (hStep3 && hStep3.timestamp) ? hStep3.timestamp : (isApproved ? 'อนุมัติเรียบร้อย' : (stepNum === 3 ? 'กำลังดำเนินการ' : '-')),
        status: (hStep3 && (hStep3.status === 'Done' || hStep3.status === 'Completed' || hStep3.status === 'Approved')) || isApproved ? 'Done' : (stepNum === 3 && !isApproved && !isRejected ? 'In Progress' : 'Pending'),
        comment: (hStep3 && hStep3.comment) ? hStep3.comment : 'อนุมัติประกาศใช้เป็นมาตรฐานและส่งอีเมลแจ้งเวียนอัตโนมัติ'
      },
      {
        step_index: 5,
        step_code: 'STEP 5',
        step_title: 'ออกรหัสเอกสารและประกาศใช้ (QMES Code & Publish)',
        duty_title: 'ระบบควบคุมเอกสารกลาง QMES / เจ้าหน้าที่ DCC',
        duty_desc: 'สร้างรหัสเอกสารทางการ จัดเก็บเข้า Master List และขึ้นทะเบียนในระบบ',
        approver_name: 'ระบบควบคุมเอกสาร QMES (ระบบอัตโนมัติ)',
        approver_status: isApproved ? 'ขึ้นทะเบียนประกาศใช้แล้ว' : 'รอดำเนินการ',
        timestamp: isApproved ? 'เสร็จสิ้น' : '-',
        status: isApproved ? 'Done' : 'Pending',
        comment: isApproved ? 'ออกรหัสเอกสารและนำเข้าสู่ทะเบียนเอกสารควบคุมเรียบร้อยแล้ว' : 'จะออกรหัสและประกาศใช้อัตโนมัติหลัง CEO อนุมัติ'
      },
      {
        step_index: 6,
        step_code: 'STEP 6',
        step_title: 'แจกจ่ายและลงนามรับทราบ (Distribution & Acknowledgment)',
        duty_title: 'หัวหน้าแผนกและผู้ถือครองเอกสาร (Custodian / Department Head)',
        duty_desc: 'รับการแจ้งเตือนทางอีเมล เข้าสู่ระบบเพื่อลงนามรับทราบและนำไปปฏิบัติงาน',
        approver_name: 'หัวหน้าแผนกและผู้เกี่ยวข้องตาม Checkpoint SS-MS-04',
        approver_status: isApproved ? 'ส่งอีเมลแจ้งเวียนแล้ว' : 'รอดำเนินการ',
        timestamp: isApproved ? 'ส่งอีเมลเรียบร้อย' : '-',
        status: isApproved ? 'Done' : 'Pending',
        comment: isApproved ? 'ระบบส่งลิงก์เอกสารให้หน่วยงานที่เกี่ยวข้องลงนามรับทราบแล้ว' : 'รอดำเนินการแจกจ่ายเมื่อเอกสารถูกประกาศใช้'
      }
    ];
  }

  /**
   * Helper เรนเดอร์ Workflow Timeline HTML:
   * ดีไซน์สไตล์ Timeline คลีนๆ (ไม่มีกรอบสี่เหลี่ยมครอบ) พอดีกับพื้นที่แนวตั้ง
   * แสดงครบถ้วนทั้งหน้าที่อนุมัติ, ผู้กดอนุมัติ, วันที่เวลา และสถานะ
   */
  function renderWorkflowTimelineHtml(steps) {
    let timelineHtml = '';
    steps.forEach((step, idx) => {
      let itemClass = '';
      let badgeHtml = '';

      if (step.status === 'Done') {
        itemClass = 'step-done';
        badgeHtml = '<span class="badge" style="background-color: #28c76f; color: #fff; font-size: 0.68rem; font-weight: 600;"><i class="ti tabler-circle-check me-0.5"></i>อนุมัติแล้ว</span>';
      } else if (step.status === 'In Progress') {
        itemClass = 'step-active';
        badgeHtml = '<span class="badge" style="background-color: #ff9f43; color: #fff; font-size: 0.68rem; font-weight: 600;"><i class="ti tabler-clock me-0.5"></i>กำลังทำรายการ</span>';
      } else {
        badgeHtml = '<span class="badge" style="background-color: #f1f5f9; color: #64748b; font-size: 0.68rem; border: 1px solid #e2e8f0;">รอดำเนินการ</span>';
      }

      const isLast = idx === steps.length - 1;

      timelineHtml += `
      <li class="workflow-item ${itemClass}" style="${isLast ? 'padding-bottom: 0.5rem;' : 'padding-bottom: 1.4rem;'}">
        <span class="workflow-point"></span>
        <div class="workflow-content">
          <div class="d-flex justify-content-between align-items-baseline gap-2 mb-1">
            <h6 class="fw-bold mb-0 text-truncate" style="font-size: 0.88rem; color: ${step.status === 'In Progress' ? '#d97706' : (step.status === 'Done' ? '#15803d' : '#1e293b')};" title="${step.step_title}">
              ${step.step_title}
            </h6>
            <div class="flex-shrink-0">${badgeHtml}</div>
          </div>

          <div class="lh-sm" style="font-size: 0.77rem;">
            <!-- หน้าที่อนุมัติ -->
            <div class="text-secondary mb-1 d-flex align-items-baseline">
              <i class="ti tabler-briefcase me-1 text-muted flex-shrink-0" style="font-size: 0.85rem;"></i>
              <span><strong>หน้าที่อนุมัติ:</strong> <span class="text-dark">${step.duty_title}</span></span>
            </div>

            <!-- ผู้กดอนุมัติ -->
            <div class="mb-1 d-flex align-items-baseline">
              <i class="ti tabler-user me-1 text-primary flex-shrink-0" style="font-size: 0.85rem;"></i>
              <span>
                <strong class="text-primary">ผู้กดอนุมัติ:</strong> 
                <span class="fw-bold text-dark">${step.approver_name}</span> 
                <span class="text-muted" style="font-size: 0.72rem;">(${step.approver_status})</span>
              </span>
            </div>

            <!-- เมื่อ / เวลา -->
            <div class="text-muted mb-1 d-flex align-items-center">
              <i class="ti tabler-calendar-time me-1 text-warning flex-shrink-0" style="font-size: 0.85rem;"></i>
              <span><strong>เมื่อ:</strong> <span class="text-dark">${step.timestamp}</span></span>
            </div>

            <!-- หมายเหตุหรือคำอธิบาย -->
            ${step.comment ? `
              <div class="text-muted mt-1 ps-2 border-start border-2 border-info text-break" style="font-size: 0.74rem; line-height: 1.35;">
                ${step.comment}
              </div>
            ` : ''}
          </div>
        </div>
      </li>
      `;
    });
    return timelineHtml;
  }

  // --- Show Front Workflow 6 Steps Modal ---
  function showFrontWorkflowModal(record) {
    if (!record) return;
    record = findMyRequestItem(record);
    if (!record) return;

    try {
      const setElemText = (id, text) => {
        const el = document.getElementById(id);
        if (el) el.innerText = (text !== undefined && text !== null) ? text : '-';
      };
      const setElemValue = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.value = (val !== undefined && val !== null) ? val : '-';
      };

      // Header info
      setElemText('modalDarNoHeader', record.dar_no || '-');
      setElemText('modalDarNoAlert', record.dar_no || '-');

      const statusText = record.status_label || record.status || 'รอเจ้าหน้าที่ DI ตรวจสอบ';
      const badgeHeader = document.getElementById('modalStatusBadgeHeader');
      if (badgeHeader) {
        badgeHeader.innerText = statusText;
        badgeHeader.className = 'badge bg-' + (record.status_badge || 'warning') + ' text-dark';
      }
      setElemText('modalBottomStatus', statusText);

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
        setElemValue('modalExistingDocName', (record.doc_code || '') + ' : ' + (record.doc_name || ''));
        setElemValue('modalExistingDocRev', 'Rev.' + (record.rev_no || '01'));
      } else if (actionType.includes('cancel') || actionType.includes('ยกเลิก') || actionType.includes('ทำลาย')) {
        if (cardCancel) cardCancel.className = 'dar-type-card card-selected-cancel';
        if (existingDocSection) existingDocSection.style.display = 'block';
        setElemValue('modalExistingDocName', (record.doc_code || '') + ' : ' + (record.doc_name || ''));
        setElemValue('modalExistingDocRev', 'Rev.' + (record.rev_no || '00'));
      } else {
        if (cardNew) cardNew.className = 'dar-type-card card-selected-new';
        if (existingDocSection) existingDocSection.style.display = 'none';
      }

      // 2. Document Information Fields
      setElemValue('modalDocName', record.doc_name || '-');
      setElemValue('modalDocType', record.doc_type || '-');
      setElemValue('modalDocOwner', record.requester_name || '{{ $filterUserName ?? "กิตติพัฒน์ มานุช" }}');
      setElemValue('modalDept', record.department || '-');
      setElemValue('modalPlant', record.plant || 'All Factories (ทุกโรงงาน)');
      setElemValue('modalTargetDate', record.target_effective_date || '-');
      setElemValue('modalRelatedCode', record.doc_code || '-');
      setElemValue('modalReason', record.remark || 'ไม่มีการระบุ');

      const changeDesc = record.change_description;
      const changeWrapper = document.getElementById('modalChangeDescWrapper');
      if (changeDesc && changeDesc.trim() !== '') {
        if (changeWrapper) changeWrapper.style.display = 'block';
        setElemValue('modalChangeDesc', changeDesc);
      } else {
        if (changeWrapper) changeWrapper.style.display = 'none';
      }

      // 3. File Attachments & Live Document Viewer
      const fileName = record.file_name || record.related_docs || 'QA-PR-002-Rev03.pdf';
      const fileSize = record.file_size || '91.4 KB';
      let fileUrl = record.file_url || record.resolved_file_url || '';

      // Fix hardcoded localhost or 127.0.0.1 in fileUrl if running via tunnel or different domain
      if (fileUrl && (fileUrl.includes('127.0.0.1:8000') || fileUrl.includes('localhost:8000') || fileUrl.includes('localhost/'))) {
        const uMatch = fileUrl.match(/\/(uploads\/dar_files\/[^\/\s]+)$/);
        if (uMatch) {
          fileUrl = '{{ asset("") }}' + uMatch[1];
        }
      }

      if (!fileUrl) {
        if (fileName && fileName.endsWith('.pdf')) {
          fileUrl = '{{ asset("assets/pdf") }}/' + fileName;
        } else {
          fileUrl = '{{ asset("uploads/dar_files") }}/' + fileName;
        }
      }

      const displayFileName = formatDisplayFileName(fileName);
      setElemText('modalFileName', displayFileName);
      setElemText('modalFileSize', 'ขนาด ' + fileSize);
      setElemText('modalWorkflowDocBadge', displayFileName);
      const wfBadge = document.getElementById('modalWorkflowDocBadge');
      if (wfBadge) wfBadge.title = fileName;

      const openTabBtn = document.getElementById('modalWorkflowDocOpenTab');
      if (openTabBtn) {
        openTabBtn.href = fileUrl;
      }
      const downloadBtn = document.getElementById('modalWorkflowDownloadBtn');
      if (downloadBtn) {
        downloadBtn.href = fileUrl;
        downloadBtn.setAttribute('download', fileName);
      }

      const iframeEl = document.getElementById('modalWorkflowIframe');
      const imgBox = document.getElementById('modalWorkflowImgBox');
      const imgEl = document.getElementById('modalWorkflowImg');
      const ext = (fileName.split('.').pop() || '').toLowerCase();

      if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext)) {
        if (iframeEl) iframeEl.style.display = 'none';
        if (imgBox) imgBox.style.display = 'block';
        if (imgEl) imgEl.src = fileUrl;
      } else {
        if (imgBox) imgBox.style.display = 'none';
        if (iframeEl) {
          iframeEl.style.display = 'block';
          iframeEl.src = fileUrl + '#toolbar=1&navpanes=0';
        }
      }

      // 4. Workflow Timeline (6 ขั้นตอน) - ระบุหน้าที่อนุมัติ และผู้กดอนุมัติชัดเจน
      const timelineContainer = document.getElementById('modalWorkflowTimeline');
      if (timelineContainer) {
        const steps = buildNormalizedWorkflowSteps(record);
        timelineContainer.innerHTML = renderWorkflowTimelineHtml(steps);
      }
    } catch(err) {
      console.error('Error populating workflow modal:', err);
    }

    const modalEl = document.getElementById('frontWorkflowModal');
    if (modalEl) {
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
    }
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
    const lblStatusElMobile = document.getElementById('lblDisplayStatusMobile');
    if (lblStatusElMobile) {
      lblStatusElMobile.className = `badge bg-${meta.color} ${meta.color === 'warning' ? 'text-dark' : 'text-white'} ms-1`;
      lblStatusElMobile.innerText = meta.label;
    }

    // 3. Update category counts dynamically according to current status
    updateCategoryPillsCount();

    applyAllFilters();
  }

  function updateCategoryPillsCount() {
    const rows = document.querySelectorAll('.approval-row-item');
    let countAll = 0;
    let countDar = 0;
    let countCal = 0;
    let countRel = 0;

    rows.forEach(r => {
      const rStatus = r.dataset.status || 'pending';
      if (!currentStatus || rStatus === currentStatus) {
        countAll++;
        const cat = r.dataset.cat;
        if (cat === 'dar') countDar++;
        else if (cat === 'calibration') countCal++;
        else if (cat === 'related') countRel++;
      }
    });

    const elAll = document.getElementById('countCatAll');
    const elDar = document.getElementById('countCatDar');
    const elCal = document.getElementById('countCatCal');
    const elRel = document.getElementById('countCatRel');

    if (elAll) elAll.innerText = countAll;
    if (elDar) elDar.innerText = countDar;
    if (elCal) elCal.innerText = countCal;
    if (elRel) elRel.innerText = countRel;
  }

  function filterByStatus(status, el) {
    selectStatus(status);
  }

  function filterByCategory(cat) {
    currentCategory = cat;
    
    // Update button styling cleanly
    const btnAll = document.getElementById('btnCatAll');
    const btnDar = document.getElementById('btnCatDar');
    const btnCal = document.getElementById('btnCatCal');
    const btnRel = document.getElementById('btnCatRel');

    if (btnAll) btnAll.className = 'btn btn-sm category-pill-btn ' + (cat === 'all' ? 'btn-primary active' : 'btn-outline-secondary');
    if (btnDar) btnDar.className = 'btn btn-sm category-pill-btn ' + (cat === 'dar' ? 'btn-primary active' : 'btn-outline-primary');
    if (btnCal) btnCal.className = 'btn btn-sm category-pill-btn ' + (cat === 'calibration' ? 'btn-warning active text-dark' : 'btn-outline-warning text-dark');
    if (btnRel) btnRel.className = 'btn btn-sm category-pill-btn ' + (cat === 'related' ? 'btn-info active text-white' : 'btn-outline-info');

    applyAllFilters();
  }

  function applyAllFilters() {
    const searchInput = document.getElementById('searchInput');
    const searchVal = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';
    const stepVal = document.getElementById('stepSelect') ? document.getElementById('stepSelect').value : '';
    const deptVal = document.getElementById('deptSelect') ? document.getElementById('deptSelect').value : '';

    const rows = document.querySelectorAll('.approval-row-item');
    const mobileCards = document.querySelectorAll('.approval-mobile-item');
    let visibleCount = 0;

    const filterItem = (el) => {
      const rowCat = el.dataset.cat;
      const rowStep = el.dataset.step;
      const rowDept = el.dataset.dept;
      const rowSearch = el.dataset.search || '';
      const rowStatus = el.dataset.status || 'pending';

      const matchStatus = (!currentStatus || rowStatus === currentStatus);
      const matchCat = (currentCategory === 'all' || rowCat === currentCategory);
      const matchStep = (!stepVal || rowStep === stepVal);
      const matchDept = (!deptVal || rowDept === deptVal);
      const matchSearch = (!searchVal || rowSearch.includes(searchVal));

      if (matchStatus && matchCat && matchStep && matchDept && matchSearch) {
        el.style.display = '';
        return true;
      } else {
        el.style.display = 'none';
        return false;
      }
    };

    rows.forEach(row => {
      if (filterItem(row)) visibleCount++;
    });

    mobileCards.forEach(card => {
      filterItem(card);
    });

    const meta = statusMeta[currentStatus] || statusMeta['pending'];
    const lblCount = document.getElementById('lblDisplayCount');
    if (lblCount) lblCount.innerText = visibleCount;
    const lblCountMobile = document.getElementById('lblDisplayCountMobile');
    if (lblCountMobile) lblCountMobile.innerText = visibleCount;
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
    if (!data) return;
    data = findApprovalItem(data);
    if (!data) return;
    activeModalData = data;

    try {
      const setElemText = (id, text) => {
        const el = document.getElementById(id);
        if (el) el.innerText = (text !== undefined && text !== null && String(text).trim() !== '') ? text : '-';
      };
      const setElemValue = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.value = (val !== undefined && val !== null) ? val : '';
      };

      const isCal = data.category === 'calibration' || (String(data.id || '').startsWith('REQ-') && !String(data.id || '').startsWith('REQ-DAR'));

      // Header info
      setElemText('m_req_id', data.id || data.dar_no);
      setElemText('m_date', data.date || '-');
      setElemText('m_aging', data.aging !== undefined ? data.aging : '1');
      setElemValue('m_comment', '');

      // Status badge in header & footer
      const statusBadgeHeader = document.getElementById('m_status_badge_header');
      const bottomStatusEl = document.getElementById('m_bottom_status');
      const stepStr = (data.step || '').toLowerCase();
      let statusThai = data.step || 'รอตรวจสอบ';
      let headerBadgeClass = 'badge bg-warning text-dark';

      if (data.status === 'approved') {
        statusThai = isCal ? 'อนุมัติขึ้นทะเบียนแล้ว' : 'อนุมัติเรียบร้อยแล้ว';
        headerBadgeClass = 'badge bg-success text-white';
      } else if (data.status === 'returned') {
        statusThai = 'ส่งกลับแก้ไข';
        headerBadgeClass = 'badge bg-warning text-dark';
      } else if (data.status === 'rejected') {
        statusThai = 'ยกเลิก / ปฏิเสธ';
        headerBadgeClass = 'badge bg-danger text-white';
      }

      if (statusBadgeHeader) {
        statusBadgeHeader.className = headerBadgeClass;
        statusBadgeHeader.innerText = statusThai;
      }
      if (bottomStatusEl) {
        bottomStatusEl.innerText = statusThai;
      }

      // 1. Request Type Cards highlight
      const rawActionType = (data.action_type || data.category_label || '').toLowerCase();
      const cardNew = document.getElementById('mCardTypeNew');
      const cardRevise = document.getElementById('mCardTypeRevise');
      const cardCancel = document.getElementById('mCardTypeCancel');
      const existSection = document.getElementById('mExistingDocSection');
      const catBadge = document.getElementById('m_cat_badge');
      const modalTitleLabel = document.getElementById('modalReviewApprovalLabel');
      const cardTitle1 = document.getElementById('mCardTitle1');
      const cardBadge1 = document.getElementById('mCardBadge1');
      const cardDesc1 = document.getElementById('mCardDesc1');
      const cardTitle2 = document.getElementById('mCardTitle2');
      const cardBadge2 = document.getElementById('mCardBadge2');
      const cardDesc2 = document.getElementById('mCardDesc2');
      const cardTitle3 = document.getElementById('mCardTitle3');
      const cardBadge3 = document.getElementById('mCardBadge3');
      const cardDesc3 = document.getElementById('mCardDesc3');

      [cardNew, cardRevise, cardCancel].forEach(c => { 
        if (c) {
          c.classList.remove('active', 'card-selected-new', 'card-selected-revise', 'card-selected-cancel'); 
        }
      });

      if (isCal) {
        if (catBadge) {
          catBadge.innerText = 'CALIBRATION';
          catBadge.className = 'badge bg-label-warning font-monospace';
        }
        if (modalTitleLabel) {
          modalTitleLabel.innerHTML = '<span>พิจารณาทบทวนและอนุมัติคำขอเครื่องมือวัด (Calibration Review &amp; Approve)</span>';
        }
        if (cardTitle1) cardTitle1.innerText = 'New Equipment';
        if (cardBadge1) { cardBadge1.innerText = 'ขอขึ้นทะเบียน (QF-QA-02)'; cardBadge1.style.color = '#7367f0'; cardBadge1.style.backgroundColor = 'rgba(115, 103, 240, 0.15)'; }
        if (cardDesc1) cardDesc1.innerText = 'ขอขึ้นทะเบียนเครื่องมือวัดใหม่ จัดทำประวัติและกำหนดแผนรอบสอบเทียบ';

        if (cardTitle2) cardTitle2.innerText = 'Repair Request';
        if (cardBadge2) { cardBadge2.innerText = 'แจ้งส่งซ่อมเครื่องมือ'; cardBadge2.style.color = '#ff9f43'; cardBadge2.style.backgroundColor = 'rgba(255, 159, 67, 0.15)'; }
        if (cardDesc2) cardDesc2.innerText = 'เครื่องมือวัดชำรุดเสียหาย หน้าจอแสดงผลผิดปกติ หรือค่าคลาดเคลื่อน';

        if (cardTitle3) cardTitle3.innerText = 'Decommission';
        if (cardBadge3) { cardBadge3.innerText = 'ขอยกเลิกใช้งาน'; cardBadge3.style.color = '#ea5455'; cardBadge3.style.backgroundColor = 'rgba(234, 84, 85, 0.15)'; }
        if (cardDesc3) cardDesc3.innerText = 'เครื่องมือวัดชำรุดหนัก ซ่อมไม่คุ้มค่า หรือสูญหาย ปลดระวาง';

        const calType = data.cal_type || (String(data.id).includes('REP') ? 'repair' : (String(data.id).includes('CAN') ? 'cancellation' : 'registration'));
        if (calType === 'repair') {
          if (cardRevise) cardRevise.classList.add('active', 'card-selected-revise');
          if (existSection) existSection.style.display = 'block';
          const existLabel = existSection.querySelector('label');
          if (existLabel) existLabel.innerText = 'เครื่องมือวัดที่แจ้งซ่อม';
          setElemValue('mExistingDocName', (data.doc_code ? '[' + data.doc_code + '] ' : '') + (data.equipment_name || data.title || '-'));
          setElemValue('mExistingDocRev', data.brand ? ('ยี่ห้อ: ' + data.brand) : 'S/N: ' + (data.serial_number || '-'));
        } else if (calType === 'cancellation') {
          if (cardCancel) cardCancel.classList.add('active', 'card-selected-cancel');
          if (existSection) existSection.style.display = 'block';
          const existLabel = existSection.querySelector('label');
          if (existLabel) existLabel.innerText = 'เครื่องมือวัดที่ขอยกเลิก';
          setElemValue('mExistingDocName', (data.doc_code ? '[' + data.doc_code + '] ' : '') + (data.equipment_name || data.title || '-'));
          setElemValue('mExistingDocRev', data.brand ? ('ยี่ห้อ: ' + data.brand) : 'S/N: ' + (data.serial_number || '-'));
        } else {
          if (cardNew) cardNew.classList.add('active', 'card-selected-new');
          if (existSection) existSection.style.display = 'none';
        }
      } else {
        if (catBadge) {
          catBadge.innerText = 'DAR';
          catBadge.className = 'badge bg-label-primary font-monospace';
        }
        if (modalTitleLabel) {
          modalTitleLabel.innerHTML = '<span>พิจารณาทบทวนและอนุมัติคำขอ (Review &amp; Approve Center)</span>';
        }
        if (cardTitle1) cardTitle1.innerText = 'New Document';
        if (cardBadge1) { cardBadge1.innerText = 'ขึ้นทะเบียนใหม่'; cardBadge1.style.color = '#d97706'; cardBadge1.style.backgroundColor = 'rgba(255, 159, 67, 0.15)'; }
        if (cardDesc1) cardDesc1.innerText = 'สำหรับเอกสารฉบับใหม่ที่ยังไม่เคยมีรหัสในระบบ QMES';

        if (cardTitle2) cardTitle2.innerText = 'Revise Document';
        if (cardBadge2) { cardBadge2.innerText = 'แก้ไข / ปรับปรุง'; cardBadge2.style.color = '#d97706'; cardBadge2.style.backgroundColor = 'rgba(255, 159, 67, 0.15)'; }
        if (cardDesc2) cardDesc2.innerText = 'มีเอกสารเดิมในระบบ ต้องการปรับแก้เนื้อหาหรือออก Rev. ใหม่';

        if (cardTitle3) cardTitle3.innerText = 'Cancel Document';
        if (cardBadge3) { cardBadge3.innerText = 'ขอยกเลิกใช้งาน'; cardBadge3.style.color = '#ea5455'; cardBadge3.style.backgroundColor = 'rgba(234, 84, 85, 0.15)'; }
        if (cardDesc3) cardDesc3.innerText = 'ขอยกเลิกเอกสารเดิมที่ล้าสมัย หรือยุติกระบวนการใช้งานแล้ว';

        const existLabel = existSection ? existSection.querySelector('label') : null;
        if (existLabel) existLabel.innerText = 'เอกสารเดิมที่ดำเนินการ';

        if (rawActionType.includes('revise') || rawActionType.includes('แก้ไข') || rawActionType.includes('ปรับปรุง')) {
          if (cardRevise) cardRevise.classList.add('active', 'card-selected-revise');
          if (existSection) existSection.style.display = 'block';
          setElemValue('mExistingDocName', data.title || data.doc_name || '-');
          setElemValue('mExistingDocRev', (data.rev_no && data.rev_no !== '-') ? ('Rev.' + data.rev_no) : 'Rev.00');
        } else if (rawActionType.includes('cancel') || rawActionType.includes('ยกเลิก')) {
          if (cardCancel) cardCancel.classList.add('active', 'card-selected-cancel');
          if (existSection) existSection.style.display = 'block';
          setElemValue('mExistingDocName', data.title || data.doc_name || '-');
          setElemValue('mExistingDocRev', (data.rev_no && data.rev_no !== '-') ? ('Rev.' + data.rev_no) : 'Rev.00');
        } else {
          if (cardNew) cardNew.classList.add('active', 'card-selected-new');
          if (existSection) existSection.style.display = 'none';
        }
      }

      // 2. Document / Equipment Information Form
      const sec2Heading = document.getElementById('m_section2_heading');
      const docNameLabel = document.getElementById('mDocNameLabel');
      const docTypeLabel = document.getElementById('mDocTypeLabel');
      const plantLabel = document.getElementById('mPlantLabel');
      const targetDateLabel = document.getElementById('mTargetDateLabel');
      const relatedCodeLabel = document.getElementById('mRelatedCodeLabel');
      const reasonLabel = document.getElementById('mReasonLabel');
      const calSpecsSection = document.getElementById('mCalSpecsSection');
      const changeDescWrapper = document.getElementById('mChangeDescWrapper');

      if (isCal) {
        if (sec2Heading) sec2Heading.innerText = 'ข้อมูลเครื่องมือวัดและสเปก (Equipment Specification)';
        if (docNameLabel) docNameLabel.innerHTML = 'ชื่อเครื่องมือวัด (Equipment Name) <span class="text-danger">*</span>';
        if (docTypeLabel) docTypeLabel.innerHTML = 'ประเภทคำขอ (Request Type) <span class="text-danger">*</span>';
        if (plantLabel) plantLabel.innerHTML = 'ยี่ห้อ / ผู้ผลิต (Brand / Manufacturer) <span class="text-danger">*</span>';
        if (targetDateLabel) targetDateLabel.innerHTML = 'หมายเลขเครื่อง (Serial Number / S/N)';
        if (relatedCodeLabel) relatedCodeLabel.innerHTML = 'รหัสเครื่องมือ (Control No.)';
        if (calSpecsSection) calSpecsSection.style.display = 'block';

        setElemValue('mDocName', data.equipment_name || data.title || '-');
        setElemValue('mDocType', data.action_type || data.category_label || (data.cal_type === 'repair' ? 'แจ้งส่งซ่อมเครื่องมือวัด' : 'ขอขึ้นทะเบียนเครื่องมือวัด (QF-QA-02)'));
        setElemValue('mDocOwner', data.requester || data.requested_by || '-');
        setElemValue('mDept', data.dept || data.department || '-');
        setElemValue('mPlant', data.brand || '-');
        setElemValue('mTargetDate', data.serial_number || '-');
        setElemValue('mRelatedCode', data.doc_code || 'ยังไม่กำหนดรหัส (รอ Part 2)');

        // Calibration Specs row
        setElemValue('mCalRange', data.measurement_range || '-');
        setElemValue('mCalTolerance', data.acceptable_error || '-');
        setElemValue('mCalFreq', data.calibration_frequency || '1 ปี');
        setElemValue('mCalLocation', data.calibration_location || 'สอบเทียบภายนอก');

        // Reason / Damage symptom
        if (data.cal_type === 'repair' || String(data.id).includes('REP')) {
          if (reasonLabel) reasonLabel.innerHTML = 'อาการชำรุด / ปัญหาที่พบ (Damage Symptom) <span class="text-danger">*</span>';
          setElemValue('mReason', data.damage_symptom || data.detail_text || '-');
        } else if (data.cal_type === 'cancellation' || String(data.id).includes('CAN')) {
          if (reasonLabel) reasonLabel.innerHTML = 'สาเหตุการยกเลิก / ปลดระวาง (Cancellation Reason) <span class="text-danger">*</span>';
          setElemValue('mReason', (data.cancel_reason ? (data.cancel_reason + (data.reason_detail ? ' (' + data.reason_detail + ')' : '')) : data.detail_text) || '-');
        } else {
          if (reasonLabel) reasonLabel.innerHTML = 'วัตถุประสงค์ / ความจำเป็น (Justification) <span class="text-danger">*</span>';
          setElemValue('mReason', data.reason_detail || data.detail_text || 'ขอขึ้นทะเบียนเครื่องมือวัดใหม่เพื่อควบคุมตามระบบมาตรฐาน');
        }

        if (changeDescWrapper) changeDescWrapper.style.display = 'none';
      } else {
        if (sec2Heading) sec2Heading.innerText = 'ข้อมูลเอกสาร (Document Information)';
        if (docNameLabel) docNameLabel.innerHTML = 'ชื่อเอกสาร / รายการเครื่องมือวัด (Document Name) <span class="text-danger">*</span>';
        if (docTypeLabel) docTypeLabel.innerHTML = 'ประเภทเอกสาร (Type) <span class="text-danger">*</span>';
        if (plantLabel) plantLabel.innerHTML = 'โรงงาน / ไซต์ (Plant) <span class="text-danger">*</span>';
        if (targetDateLabel) targetDateLabel.innerHTML = 'วันที่ต้องการให้มีผล (Target Effective Date)';
        if (relatedCodeLabel) relatedCodeLabel.innerHTML = 'เอกสารที่เกี่ยวข้อง (Related QMES Code)';
        if (reasonLabel) reasonLabel.innerHTML = 'เหตุผลและความจำเป็น (Reason for Request) <span class="text-danger">*</span>';
        if (calSpecsSection) calSpecsSection.style.display = 'none';

        setElemValue('mDocName', data.title || data.doc_name || '-');
        setElemValue('mDocType', data.doc_type_full || data.doc_type || 'DC');
        setElemValue('mDocOwner', data.requester || data.requester_name || '-');
        setElemValue('mDept', data.dept || data.department || '-');
        setElemValue('mPlant', data.plant || 'สำนักงานใหญ่');
        setElemValue('mTargetDate', data.target_effective_date || data.date || '-');
        setElemValue('mRelatedCode', data.doc_code || data.sub_title || '-');
        setElemValue('mReason', data.detail_text || data.remark || 'เพื่อปฏิบัติตามมาตรฐานระบบบริหารคุณภาพ');

        if (rawActionType.includes('revise') || rawActionType.includes('แก้ไข') || data.change_description) {
          if (changeDescWrapper) changeDescWrapper.style.display = 'block';
          setElemValue('mChangeDesc', data.change_description || data.detail_text || '-');
        } else {
          if (changeDescWrapper) changeDescWrapper.style.display = 'none';
        }
      }

      // 3. Document Attachment and Live File Viewer
      const appFileName = data.related_docs || data.file_name || (data.id + '.pdf');
      let appFileUrl = data.file_url || '';
      const hasAttachment = Boolean(data.file_url) || (data.attachment_path && data.attachment_path !== '');
      
      const appIframeEl = document.getElementById('m_doc_iframe');
      const appImgBox = document.getElementById('m_doc_img_box');
      const appImgEl = document.getElementById('m_doc_img');
      const emptyBox = document.getElementById('m_doc_empty_box');
      const appOpenTabBtn = document.getElementById('m_doc_open_tab');
      const appDownloadBtn = document.getElementById('m_doc_download_btn');

      if (isCal && !hasAttachment) {
        if (appIframeEl) appIframeEl.style.display = 'none';
        if (appImgBox) appImgBox.style.display = 'none';
        if (emptyBox) emptyBox.style.setProperty('display', 'flex', 'important');
        setElemText('m_file_badge', 'ไม่มีไฟล์แนบ');
        setElemText('m_related_docs', 'ไม่มีไฟล์เอกสารแนบเพิ่มเติม');
        setElemText('m_file_size', 'อ้างอิงสเปกในระบบ');
        if (appOpenTabBtn) appOpenTabBtn.style.display = 'none';
        if (appDownloadBtn) appDownloadBtn.style.display = 'none';
      } else {
        if (emptyBox) emptyBox.style.setProperty('display', 'none', 'important');
        if (appOpenTabBtn) appOpenTabBtn.style.display = 'inline-flex';
        if (appDownloadBtn) appDownloadBtn.style.display = 'inline-flex';

        if (appFileUrl && (appFileUrl.includes('trycloudflare.com') || appFileUrl.includes('localhost') || appFileUrl.includes('127.0.0.1'))) {
          try {
            const parsed = new URL(appFileUrl, window.location.origin);
            appFileUrl = parsed.pathname;
          } catch(e) {}
        }

        // Auto-fallback mapping
        if (!appFileUrl) {
          if (appFileName && (appFileName.includes('วันหยุด') || appFileName.includes('2569'))) {
            appFileUrl = '{{ asset("uploads/dar_files/1795158961_6afff3b190f3a_02___________________________________________________________________________2569.pdf") }}';
          } else if (appFileName && appFileName.endsWith('.pdf')) {
            appFileUrl = isCal ? ('{{ asset("uploads/calibration") }}/' + appFileName) : ('{{ asset("assets/pdf") }}/' + appFileName);
          } else {
            appFileUrl = isCal ? ('{{ asset("uploads/calibration") }}/' + appFileName) : ('{{ asset("uploads/dar_files") }}/' + appFileName);
          }
        }

        const displayFileName = formatDisplayFileName(appFileName);
        setElemText('m_file_badge', displayFileName);
        const badgeEl = document.getElementById('m_file_badge');
        if (badgeEl) badgeEl.title = appFileName;
        setElemText('m_related_docs', displayFileName);
        const relDocEl = document.getElementById('m_related_docs');
        if (relDocEl) relDocEl.title = appFileName;
        setElemText('m_file_size', data.file_size ? ('ขนาด ' + data.file_size) : 'ขนาด 2.4 MB');

        if (appOpenTabBtn) appOpenTabBtn.href = appFileUrl;
        if (appDownloadBtn) {
          appDownloadBtn.href = appFileUrl;
          appDownloadBtn.setAttribute('download', appFileName);
        }

        const appExt = (appFileName.split('.').pop() || '').toLowerCase();
        if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(appExt)) {
          if (appIframeEl) appIframeEl.style.display = 'none';
          if (appImgBox) appImgBox.style.display = 'block';
          if (appImgEl) appImgEl.src = appFileUrl;
        } else {
          if (appImgBox) appImgBox.style.display = 'none';
          if (appIframeEl) {
            appIframeEl.style.display = 'block';
            appIframeEl.src = appFileUrl + '#toolbar=1&navpanes=0';
          }
        }
      }

      // 4. Workflow Timeline
      const timelineContainer = document.getElementById('m_workflow_timeline');
      if (timelineContainer) {
        const steps = buildNormalizedWorkflowSteps(data);
        timelineContainer.innerHTML = renderWorkflowTimelineHtml(steps);
      }

      // Right Column Guidelines & Step count
      const stepCountEl = document.getElementById('m_workflow_step_count');
      const alertDarEl = document.getElementById('m_dar_no_alert');
      const alertDarText = document.getElementById('m_dar_alert_text');
      const guidelineLastText = document.getElementById('m_guideline_last_text');

      if (isCal) {
        if (stepCountEl) stepCountEl.innerText = '3 ขั้นตอน';
        if (alertDarEl) alertDarEl.innerText = data.id;
        if (alertDarText) alertDarText.innerText = 'มาตรฐาน ISO 9001:2026 ข้อ 7.1.5';
        if (guidelineLastText) guidelineLastText.innerText = 'ผู้จัดการฝ่าย QA อนุมัติแล้ว ข้อมูลจะถูกบันทึกเข้าสู่ Master List ทันที';
      } else {
        if (stepCountEl) stepCountEl.innerText = '6 ขั้นตอน';
        if (alertDarEl) alertDarEl.innerText = data.id || data.dar_no || 'DAR-XXXX';
        if (alertDarText) alertDarText.innerText = 'ตรวจสอบตามสายการบังคับบัญชา';
        if (guidelineLastText) guidelineLastText.innerText = 'CEO อนุมัติแล้ว ระบบจะส่งอีเมลแจ้งเวียนอัตโนมัติ';
      }

      const isStep2 = stepStr.includes('qmr') || stepStr.includes('step 2') || stepStr.includes('step2') || data.step_number === 2;
      const isStep3 = stepStr.includes('ceo') || stepStr.includes('step 3') || stepStr.includes('step3') || data.step_number === 3;

      // Dynamic Step Banner & Button Styling
      const instructEl = document.getElementById('m_step_instruction');
      const approveBtn = document.getElementById('m_btn_approve');
      const approveBtnText = document.getElementById('m_btn_approve_text');

      if (instructEl) {
        if (isCal) {
          instructEl.className = 'alert alert-info d-flex align-items-center gap-3 p-3 mb-3 border border-info rounded-3 shadow-xs';
          instructEl.innerHTML = `
            <div class="d-flex align-items-center justify-content-center bg-info text-white rounded-circle flex-shrink-0" style="width: 38px; height: 38px;">
              <i class="ti tabler-tool fs-4"></i>
            </div>
            <div>
              <div class="fw-bold text-dark mb-0.5">เงื่อนไขการพิจารณาคำขอเครื่องมือวัด (Calibration Workflow)</div>
              <div class="small text-muted">เจ้าหน้าที่ควบคุมเครื่องมือวัด (QA) ตรวจสอบสเปกและออกรหัส (Part 2) จากนั้นส่งให้ผู้จัดการฝ่ายประกันคุณภาพ (QA Manager / QMR) อนุมัติขั้นสุดท้าย</div>
            </div>
          `;
        } else if (isStep2) {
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
              <i class="ti tabler-certificate fs-4"></i>
            </div>
            <div>
              <div class="fw-bold text-dark mb-0.5">เงื่อนไข STEP 3: CEO พิจารณาอนุมัติเอกสาร</div>
              <div class="small text-muted">CEO ลงนามอนุมัติประกาศใช้เอกสาร ท่านสามารถเลือกส่งอีเมลแจ้งเตือนหน่วยงานที่เกี่ยวข้อง หรืออนุมัติประกาศใช้โดยยังไม่ส่งเมลได้</div>
            </div>
          `;
        } else {
          instructEl.className = 'mb-3 d-none';
          instructEl.innerHTML = '';
        }
      }

      if (approveBtn && approveBtnText) {
        if (isCal) {
          approveBtn.className = 'btn btn-success px-4 py-2 rounded-3 fw-bold d-inline-flex align-items-center transition-all shadow-sm text-white';
          approveBtn.style.background = 'linear-gradient(135deg, #28c76f 0%, #1f9d55 100%)';
          approveBtn.style.border = 'none';
          approveBtnText.innerText = 'อนุมัติคำขอเครื่องมือวัด (Approve)';
        } else if (isStep2) {
          approveBtn.className = 'btn btn-info px-4 py-2 rounded-3 fw-bold d-inline-flex align-items-center transition-all shadow-sm text-white';
          approveBtn.style.background = 'linear-gradient(135deg, #00cfe8 0%, #0097a7 100%)';
          approveBtn.style.border = 'none';
          approveBtnText.innerText = 'QMR อนุมัติส่ง STEP 3';
        } else if (isStep3) {
          approveBtn.className = 'btn btn-success px-4 py-2 rounded-3 fw-bold d-inline-flex align-items-center transition-all shadow-sm text-white';
          approveBtn.style.background = 'linear-gradient(135deg, #28c76f 0%, #1f9d55 100%)';
          approveBtn.style.border = 'none';
          approveBtnText.innerText = 'CEO อนุมัติคำขอ';
        } else {
          approveBtn.className = 'btn btn-success px-4 py-2 rounded-3 fw-bold d-inline-flex align-items-center transition-all shadow-sm text-white';
          approveBtn.style.background = 'linear-gradient(135deg, #28c76f 0%, #1f9d55 100%)';
          approveBtn.style.border = 'none';
          approveBtnText.innerText = 'อนุมัติคำขอ (Approve)';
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

        if (auditBadge && auditBox && auditNote) {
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
      }
    } catch (err) {
      console.error('Error populating approval modal:', err);
    }

    const modalEl = document.getElementById('modalReviewApproval');
    if (modalEl) {
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
    }
  }

  // Direct Approve from Table or Modal
  function quickApprove(item, type) {
    item = findApprovalItem(item);
    if (!item) return;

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
      title = 'CEO พิจารณาลงนามอนุมัติเอกสาร';
      confirmBtnText = '✓ CEO ลงนามอนุมัติ';
      confirmBtnColor = '#28c76f';
      placeholder = 'อนุมัติให้ประกาศใช้เอกสารอย่างเป็นทางการ';
      instructionHtml = `
        <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 mb-2 small text-start">
          <i class="ti tabler-circle-check fs-4 flex-shrink-0"></i>
          <div><strong>STEP 3 (CEO):</strong> CEO พิจารณาลงนามอนุมัติคำขอตามขั้นตอน Workflow</div>
        </div>
        <div class="p-2.5 bg-light rounded-3 border mb-3 text-start small">
          <div class="text-secondary"><i class="ti tabler-info-circle me-1 text-primary"></i>เมื่อ CEO ลงนามอนุมัติแล้ว คำขอจะส่งต่อไปยังขั้นตอน <strong>"รอแจกจ่าย"</strong> โดยปุ่มแจกจ่ายจะแสดงขึ้นมาเพื่อให้กดเลือกแผนกก่อนจะเสร็จสิ้น</div>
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
    item = findApprovalItem(item);
    if (!item) return;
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
    item = findApprovalItem(item);
    if (!item) return;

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
  function executeDecision(item, action, comment, isStep3 = false, targetDepts = null, sendEmail = false) {
    Swal.fire({
      title: 'กำลังประมวลผล...',
      text: 'กรุณารอสักครู่ ระบบกำลังบันทึกข้อมูลขั้นตอน Workflow',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    // ตรวจสอบกรณีเป็นรายการเครื่องมือวัด (Calibration Requests)
    if (item.category === 'calibration') {
      const isRepairOrCancel = item.cal_type === 'repair' || item.cal_type === 'cancellation' || String(item.id).includes('REP') || String(item.id).includes('CAN');
      const endpoint = (action === 'approve')
        ? (isRepairOrCancel ? '/calibration/approval/approve-qf-qa-05' : '/calibration/approval/approve-part2')
        : '/calibration/approval/reject-request';

      const payload = (action === 'approve') ? (
        isRepairOrCancel ? {
          request_no: item.id,
          request_type: item.cal_type || (String(item.id).includes('REP') ? 'repair' : 'cancellation'),
          equipment_id: item.doc_code || ('EQ-' + item.id),
          controller_decision: 'อนุมัติการดำเนินงาน',
          controller_name: '{{ $filterUserName ?? "กิตติพัฒน์ มานุช" }}',
          controller_remarks: comment || 'ตรวจสอบและอนุมัติการดำเนินงานเรียบร้อย',
          manager_decision: 'อนุมัติ',
          manager_name: 'ผู้จัดการฝ่าย QA / QMR',
          repair_method: 'ซ่อมแซมเอง (Internal)',
          external_institute: '-'
        } : {
          request_no: item.id,
          equipment_id: item.doc_code || ('EQ-' + item.id),
          calibration_frequency: item.calibration_frequency || '1 ปี',
          calibration_location: item.calibration_location || 'สอบเทียบภายนอก',
          external_institute: item.external_institute || '-',
          approved_by: '{{ $filterUserName ?? "กิตติพัฒน์ มานุช" }}'
        }
      ) : {
        request_no: item.id,
        reject_reason: comment || 'ไม่อนุมัติคำขอ',
        rejected_by: '{{ $filterUserName ?? "กิตติพัฒน์ มานุช" }}'
      };

      fetch(endpoint, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
      })
      .then(async res => {
        const data = await res.json().catch(() => ({}));
        if (res.status === 401 || data.require_login) {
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
              window.location.href = '{{ url('/auth/login-basic?role=approver') }}';
            }
          });
          return;
        }
        if (res.ok && data.success) {
          showSuccessAndRefresh(item, action, data.message || (action === 'approve' ? 'อนุมัติคำขอเครื่องมือวัดเรียบร้อยแล้ว' : 'ปฏิเสธ/ยกเลิกคำขอเครื่องมือวัดเรียบร้อยแล้ว'), true);
        } else {
          Swal.fire({
            icon: 'error',
            title: 'ไม่สามารถดำเนินการได้',
            text: data.message || 'เกิดข้อผิดพลาดในการประมวลผลคำขอเครื่องมือวัด',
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
      return;
    }

    const backendId = item.backend_id || item.dar_no || item.id;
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
          comment: comment || '',
          actor_name: '{{ $filterUserName ?? "กิตติพัฒน์ มานุช" }}',
          actor_emp_code: '{{ $filterEmpCode ?? "11668" }}',
          send_email: sendEmail ? 1 : 0,
          target_departments: targetDepts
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
              window.location.href = '{{ url('/auth/login-basic?role=approver') }}';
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
        const stepCol = targetRow.cells[6];
        const statusCol = targetRow.cells[9];
        const actionCol = targetRow.cells[10];

        if (action === 'approve') {
          if (isStep3) {
            targetRow.setAttribute('data-status', 'approved');
            if (stepCol) stepCol.innerHTML = '<span class="badge bg-label-secondary px-2 py-1 font-monospace" style="font-size: 0.76rem;"><i class="ti tabler-checks me-1"></i>ครบทุกขั้นตอน</span>';
            if (statusCol) statusCol.innerHTML = '<span class="badge bg-label-success px-2.5 py-1" style="font-size: 0.78rem;"><i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว</span>';
            if (actionCol) {
              actionCol.className = 'text-center col-sticky-action';
              actionCol.innerHTML = `
                <div class="d-inline-flex align-items-center flex-nowrap justify-content-center text-nowrap">
                  <button type="button" class="btn btn-sm btn-icon btn-outline-secondary rounded-2 shadow-2xs" onclick="openApprovalModal('${item.id}')" title="ตรวจสอบรายละเอียด" style="width: 32px; height: 32px; padding: 0;">
                    <i class="ti tabler-eye fs-6"></i>
                  </button>
                </div>
              `;
            }
          } else {
            item.step = 'CEO Approval';
            item.step_number = 3;
            targetRow.setAttribute('data-step', 'CEO Approval');
            if (stepCol) stepCol.innerHTML = '<span class="badge bg-primary px-2 py-1 text-white" style="font-size: 0.78rem;">CEO Approval</span>';
            if (statusCol) statusCol.innerHTML = '<span class="badge bg-label-warning px-2.5 py-1" style="font-size: 0.78rem;"><i class="ti tabler-clock me-1"></i>รออนุมัติ</span>';
            if (actionCol) {
              actionCol.className = 'text-center col-sticky-action';
              actionCol.style.width = '220px';
              actionCol.style.minWidth = '200px';
              actionCol.style.paddingRight = '1.25rem';
              actionCol.innerHTML = `
                <div class="d-inline-flex align-items-center flex-nowrap justify-content-center text-nowrap" style="gap: 6px !important;">
                  <button type="button" class="btn btn-sm btn-icon btn-outline-secondary rounded-2 shadow-2xs" onclick="openApprovalModal('${item.id}')" title="ตรวจสอบรายละเอียด" style="width: 32px; height: 32px; padding: 0;">
                    <i class="ti tabler-eye fs-6"></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-danger px-2 py-1 text-white shadow-2xs rounded-2 fw-medium text-nowrap d-inline-flex align-items-center gap-1" onclick="quickReject('${item.id}')" title="ยกเลิก / ปฏิเสธคำขอ" style="font-size: 0.78rem;">
                    <i class="ti tabler-x" style="font-size: 0.8rem;"></i><span>ยกเลิก</span>
                  </button>
                  <button type="button" class="btn btn-sm btn-success px-2 py-1 text-white shadow-2xs rounded-2 fw-semibold text-nowrap d-inline-flex align-items-center gap-1" onclick="quickApprove('${item.id}', 'step3')" title="CEO ลงนามอนุมัติเอกสาร &amp; ส่งอีเมลแจ้งเตือนหน่วยงาน" style="font-size: 0.78rem;">
                    <i class="ti tabler-circle-check" style="font-size: 0.8rem;"></i><span>CEO อนุมัติ &amp; ส่งเมล</span>
                  </button>
                </div>
              `;
            }
          }
        } else if (action === 'return') {
          targetRow.setAttribute('data-status', 'returned');
          if (stepCol) stepCol.innerHTML = '<span class="badge bg-label-warning px-2 py-1" style="font-size: 0.78rem;"><i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข</span>';
          if (statusCol) statusCol.innerHTML = '<span class="badge bg-label-info px-2.5 py-1" style="font-size: 0.78rem;"><i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข</span>';
          if (actionCol) {
            actionCol.className = 'text-center col-sticky-action';
            actionCol.innerHTML = `
              <div class="d-inline-flex align-items-center flex-nowrap justify-content-center text-nowrap">
                <button type="button" class="btn btn-sm btn-icon btn-outline-secondary rounded-2 shadow-2xs" onclick="openApprovalModal('${item.id}')" title="ตรวจสอบรายละเอียด" style="width: 32px; height: 32px; padding: 0;">
                  <i class="ti tabler-eye fs-6"></i>
                </button>
              </div>
            `;
          }
        } else {
          targetRow.setAttribute('data-status', 'rejected');
          if (stepCol) stepCol.innerHTML = '<span class="badge bg-label-danger px-2 py-1" style="font-size: 0.78rem;"><i class="ti tabler-x me-1"></i>Reject ปฏิเสธ</span>';
          if (statusCol) statusCol.innerHTML = '<span class="badge bg-label-danger px-2.5 py-1" style="font-size: 0.78rem;"><i class="ti tabler-x me-1"></i>ยกเลิกแล้ว</span>';
          if (actionCol) {
            actionCol.className = 'text-center col-sticky-action';
            actionCol.innerHTML = `
              <div class="d-inline-flex align-items-center flex-nowrap justify-content-center text-nowrap">
                <button type="button" class="btn btn-sm btn-icon btn-outline-secondary rounded-2 shadow-2xs" onclick="openApprovalModal('${item.id}')" title="ตรวจสอบรายละเอียด" style="width: 32px; height: 32px; padding: 0;">
                  <i class="ti tabler-eye fs-6"></i>
                </button>
              </div>
            `;
          }
        }
      }

      // Sync Mobile Approval Card
      const targetCard = document.querySelector(`.approval-mobile-item[data-id="${item.id}"]`);
      if (targetCard) {
        if (action === 'approve') {
          if (isStep3) {
            targetCard.setAttribute('data-status', 'approved');
            const statusBadge = targetCard.querySelector('.card-status-badge');
            if (statusBadge) statusBadge.innerHTML = '<span class="badge bg-label-success px-2.5 py-1" style="font-size: 0.78rem;"><i class="ti tabler-circle-check me-1"></i>อนุมัติแล้ว</span>';
            const actionContainer = targetCard.querySelector('.card-action-bar');
            if (actionContainer) actionContainer.innerHTML = '<button type="button" class="btn btn-outline-secondary py-2 px-3 rounded-2 fw-medium d-inline-flex align-items-center justify-content-center w-100" onclick="openApprovalModal(\'' + item.id + '\')" title="ตรวจสอบรายละเอียดทั้งหมด" style="min-height: 44px; font-size: 0.88rem;"><i class="ti tabler-eye me-1.5 fs-5"></i><span>ดูข้อมูล</span></button>';
          } else {
            targetCard.setAttribute('data-step', 'CEO Approval');
            const stepBadge = targetCard.querySelector('.card-step-badge');
            if (stepBadge) {
              stepBadge.className = 'badge bg-primary px-2 py-0.5 card-step-badge';
              stepBadge.innerText = 'CEO Approval';
            }
          }
        } else if (action === 'return') {
          targetCard.setAttribute('data-status', 'returned');
          const statusBadge = targetCard.querySelector('.card-status-badge');
          if (statusBadge) statusBadge.innerHTML = '<span class="badge bg-label-info px-2.5 py-1" style="font-size: 0.78rem;"><i class="ti tabler-arrow-back-up me-1"></i>ส่งกลับแก้ไข</span>';
          const actionContainer = targetCard.querySelector('.card-action-bar');
          if (actionContainer) actionContainer.innerHTML = '<button type="button" class="btn btn-outline-secondary py-2 px-3 rounded-2 fw-medium d-inline-flex align-items-center justify-content-center w-100" onclick="openApprovalModal(\'' + item.id + '\')" title="ตรวจสอบรายละเอียดทั้งหมด" style="min-height: 44px; font-size: 0.88rem;"><i class="ti tabler-eye me-1.5 fs-5"></i><span>ดูข้อมูล</span></button>';
        } else {
          targetCard.setAttribute('data-status', 'rejected');
          const statusBadge = targetCard.querySelector('.card-status-badge');
          if (statusBadge) statusBadge.innerHTML = '<span class="badge bg-label-danger px-2.5 py-1" style="font-size: 0.78rem;"><i class="ti tabler-x me-1"></i>Reject ปฏิเสธ</span>';
          const actionContainer = targetCard.querySelector('.card-action-bar');
          if (actionContainer) actionContainer.innerHTML = '<button type="button" class="btn btn-outline-secondary py-2 px-3 rounded-2 fw-medium d-inline-flex align-items-center justify-content-center w-100" onclick="openApprovalModal(\'' + item.id + '\')" title="ตรวจสอบรายละเอียดทั้งหมด" style="min-height: 44px; font-size: 0.88rem;"><i class="ti tabler-eye me-1.5 fs-5"></i><span>ดูข้อมูล</span></button>';
        }
      }
      setTimeout(() => {
        window.location.reload();
      }, 500);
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

    if (isStep3 && action === 'approve') {
      Swal.fire({
        title: 'CEO ลงนามอนุมัติเอกสาร',
        html: `
          <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 mb-3 small text-start">
            <i class="ti tabler-circle-check fs-4 flex-shrink-0 text-success"></i>
            <div>ยืนยันให้ CEO ลงนามอนุมัติคำขอ <strong>${activeModalData.id}</strong></div>
          </div>
          <div class="p-3 bg-light rounded-3 border text-start small mb-2">
            <div class="text-secondary"><i class="ti tabler-info-circle me-1 text-primary"></i>เมื่อ CEO ลงนามอนุมัติแล้ว คำขอจะส่งต่อไปยังขั้นตอน <strong>"รอแจกจ่าย"</strong> โดยปุ่มแจกจ่ายจะแสดงขึ้นมาเพื่อให้กดเลือกแผนกก่อนจะเสร็จสิ้น</div>
          </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '✓ ยืนยัน CEO อนุมัติ',
        cancelButtonText: 'ยกเลิก',
        confirmButtonColor: '#28c76f',
        cancelButtonColor: '#82868b',
        customClass: { popup: 'rounded-4 shadow-lg border-0' }
      }).then((res) => {
        if (res.isConfirmed) {
          executeDecision(activeModalData, action, comment, isStep3);
        }
      });
      return;
    }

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

    // เปิดใช้งาน Drag-to-Scroll กดค้างแล้วเลื่อนได้ทันที ทั้งเมาส์และมือถือ
    initAllDragScroll();

    // ติดตาม DOM หากมีการสลับแท็บหรือเปิด Modal เพิ่มเติม
    const dragObserver = new MutationObserver(function() {
      initAllDragScroll();
    });
    dragObserver.observe(document.body, { childList: true, subtree: true });
  });

  /**
   * Drag-to-Scroll: กดค้างแล้วเลื่อนได้ ทั้งเมาส์ (Desktop) และมือถือ (Mobile/Touch)
   */
  function initDragToScroll(container) {
    if (!container || container.dataset.dragScrollInit) return;
    container.dataset.dragScrollInit = 'true';

    let isMouseDown = false, startX = 0, scrollLeftStart = 0, isDragging = false, suppressClick = false;
    let lastClientX = 0, lastTime = 0, velocity = 0, rafId = null;

    container.addEventListener('mousedown', function(e) {
      if (e.button !== 0) return;
      const tag = (e.target.tagName || '').toLowerCase();
      if (tag === 'input' || tag === 'select' || tag === 'textarea') return;

      if (rafId) cancelAnimationFrame(rafId);
      isMouseDown = true;
      isDragging = false;
      suppressClick = false;
      startX = e.clientX;
      scrollLeftStart = container.scrollLeft;
      lastClientX = e.clientX;
      lastTime = Date.now();
      velocity = 0;
    });

    window.addEventListener('mousemove', function(e) {
      if (!isMouseDown) return;
      const dx = e.clientX - startX;
      if (!isDragging && Math.abs(dx) > 4) {
        isDragging = true;
        container.classList.add('is-dragging');
      }
      if (isDragging) {
        e.preventDefault();
        container.scrollLeft = scrollLeftStart - dx;
        const now = Date.now();
        const dt = now - lastTime;
        if (dt > 0) velocity = (e.clientX - lastClientX) / dt;
        lastClientX = e.clientX;
        lastTime = now;
      }
    }, { passive: false });

    window.addEventListener('mouseup', function(e) {
      if (!isMouseDown) return;
      isMouseDown = false;
      container.classList.remove('is-dragging');
      if (isDragging) {
        suppressClick = true;
        setTimeout(() => { suppressClick = false; }, 80);
        if (Math.abs(velocity) > 0.15) {
          let speed = velocity * 140;
          function glide() {
            if (Math.abs(speed) < 0.5) return;
            container.scrollLeft -= speed * 0.08;
            speed *= 0.90;
            rafId = requestAnimationFrame(glide);
          }
          rafId = requestAnimationFrame(glide);
        }
      }
    });

    container.addEventListener('click', function(e) {
      if (suppressClick || isDragging) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        return false;
      }
    }, true);

    let touchStartX = 0, touchStartY = 0, touchScrollLeft = 0, isTouching = false, isTouchDragging = false;
    let touchVelocity = 0, touchLastX = 0, touchLastTime = 0;

    container.addEventListener('touchstart', function(e) {
      if (e.touches.length !== 1) return;
      if (rafId) cancelAnimationFrame(rafId);
      const touch = e.touches[0];
      touchStartX = touch.clientX;
      touchStartY = touch.clientY;
      touchScrollLeft = container.scrollLeft;
      touchLastX = touch.clientX;
      touchLastTime = Date.now();
      isTouching = true;
      isTouchDragging = false;
      touchVelocity = 0;
    }, { passive: true });

    container.addEventListener('touchmove', function(e) {
      if (!isTouching || e.touches.length !== 1) return;
      const touch = e.touches[0];
      const dx = touch.clientX - touchStartX;
      const dy = touch.clientY - touchStartY;

      if (!isTouchDragging) {
        if (Math.abs(dx) > 6 && Math.abs(dx) > Math.abs(dy)) {
          isTouchDragging = true;
          container.classList.add('is-dragging');
        }
      }

      if (isTouchDragging) {
        container.scrollLeft = touchScrollLeft - dx;
        const now = Date.now();
        const dt = now - touchLastTime;
        if (dt > 0) touchVelocity = (touch.clientX - touchLastX) / dt;
        touchLastX = touch.clientX;
        touchLastTime = now;
        if (e.cancelable) e.preventDefault();
      }
    }, { passive: false });

    container.addEventListener('touchend', function(e) {
      if (!isTouching) return;
      isTouching = false;
      if (isTouchDragging) {
        container.classList.remove('is-dragging');
        suppressClick = true;
        setTimeout(() => { suppressClick = false; }, 80);
        if (Math.abs(touchVelocity) > 0.15) {
          let speed = touchVelocity * 140;
          function touchGlide() {
            if (Math.abs(speed) < 0.5) return;
            container.scrollLeft -= speed * 0.08;
            speed *= 0.90;
            rafId = requestAnimationFrame(touchGlide);
          }
          rafId = requestAnimationFrame(touchGlide);
        }
      }
      isTouchDragging = false;
    }, { passive: true });

    container.addEventListener('touchcancel', function() {
      isTouching = false;
      isTouchDragging = false;
      container.classList.remove('is-dragging');
    }, { passive: true });
  }

  function initAllDragScroll() {
    document.querySelectorAll('.table-responsive').forEach(function(el) {
      initDragToScroll(el);
    });
  }
</script>
@endsection
