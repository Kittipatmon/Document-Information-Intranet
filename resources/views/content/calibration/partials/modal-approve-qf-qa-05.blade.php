{{--
    resources/views/content/calibration/partials/modal-approve-qf-qa-05.blade.php

    Bootstrap 5 Modal: อ้างอิงแบบฟอร์ม QF-QA-05 แจ้งส่งซ่อม/แจ้งยกเลิกเครื่องมือวัด
    - ออกแบบ Modern Clean Minimalist (ไร้กรอบซ้อนกรอบ จัดระเบียบโปร่งสบายตา สไตล์ Enterprise QMS)
    - ส่วนที่ 1: แสดงข้อมูลคำขอจากผู้ใช้งาน (Read-Only)
    - ส่วนที่ 2: เจ้าหน้าที่ควบคุมเครื่องมือพิจารณา (Controller)
    - ส่วนที่ 3: หัวหน้าแผนก / ผู้จัดการอนุมัติ (Manager)
--}}

<style>
  #modalApproveQFQA05 .qf05-section-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1e293b;
    letter-spacing: -0.2px;
  }
  #modalApproveQFQA05 .qf05-section-badge {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
  }
  #modalApproveQFQA05 .qf05-meta-label {
    font-size: 0.74rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 2px;
  }
  #modalApproveQFQA05 .qf05-meta-value {
    font-size: 0.9rem;
    font-weight: 600;
    color: #0f172a;
  }
  #modalApproveQFQA05 .qf05-pill-group {
    display: flex;
    flex-wrap: nowrap;
    gap: 10px;
    align-items: center;
    overflow-x: auto;
    padding: 2px 0 4px 0;
  }
  #modalApproveQFQA05 .qf05-decision-pill {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 16px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1.5px solid #cbd5e1;
    cursor: pointer;
    transition: all 0.15s ease-in-out;
    user-select: none;
    font-size: 0.82rem;
    font-weight: 500;
    color: #475569;
    margin: 0;
    white-space: nowrap;
    flex-shrink: 0;
  }
  #modalApproveQFQA05 .qf05-decision-pill:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    color: #1e293b;
  }
  #modalApproveQFQA05 .qf05-decision-pill input[type="radio"] {
    margin: 0;
    cursor: pointer;
    width: 15px;
    height: 15px;
    accent-color: #ffffff;
  }
  #modalApproveQFQA05 .qf05-decision-pill i {
    font-size: 0.95rem;
  }

  /* แท็กสีเข้ม ชัดเจน มองเห็นง่าย (High-Contrast Bold Tags) */
  #modalApproveQFQA05 .qf05-decision-pill.active-blue:has(input:checked) {
    background: #1d4ed8 !important;
    border-color: #1e40af !important;
    color: #ffffff !important;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(29, 78, 216, 0.35);
  }
  #modalApproveQFQA05 .qf05-decision-pill.active-blue:has(input:checked) i {
    color: #ffffff !important;
  }

  #modalApproveQFQA05 .qf05-decision-pill.active-green:has(input:checked) {
    background: #16a34a !important;
    border-color: #15803d !important;
    color: #ffffff !important;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(22, 163, 74, 0.35);
  }
  #modalApproveQFQA05 .qf05-decision-pill.active-green:has(input:checked) i {
    color: #ffffff !important;
  }

  #modalApproveQFQA05 .qf05-decision-pill.active-red:has(input:checked) {
    background: #dc2626 !important;
    border-color: #b91c1c !important;
    color: #ffffff !important;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(220, 38, 38, 0.35);
  }
  #modalApproveQFQA05 .qf05-decision-pill.active-red:has(input:checked) i {
    color: #ffffff !important;
  }

  #modalApproveQFQA05 .qf05-decision-pill.active-orange:has(input:checked) {
    background: #d97706 !important;
    border-color: #b45309 !important;
    color: #ffffff !important;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(217, 119, 6, 0.35);
  }
  #modalApproveQFQA05 .qf05-decision-pill.active-orange:has(input:checked) i {
    color: #ffffff !important;
  }

  /* ปรับแต่งปุ่ม Radio ในแท็กสีเข้ม */
  #modalApproveQFQA05 .qf05-decision-pill:has(input:checked) input[type="radio"] {
    background-color: #ffffff;
    border-color: #ffffff;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='2.5' fill='%231e293b'/%3e%3c/svg%3e");
  }
  #modalApproveQFQA05 .qf05-seg-wrap {
    display: inline-flex;
    background: #f1f5f9;
    padding: 3px;
    border-radius: 10px;
    width: 100%;
    gap: 3px;
  }
  #modalApproveQFQA05 .qf05-seg-btn {
    flex: 1;
    text-align: center;
    padding: 7px 12px;
    font-size: 0.82rem;
    font-weight: 500;
    border-radius: 8px;
    border: none;
    color: #64748b;
    background: transparent;
    cursor: pointer;
    transition: all 0.15s ease;
    margin: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  #modalApproveQFQA05 .qf05-seg-btn:hover {
    color: #0f172a;
  }
  #modalApproveQFQA05 .btn-check:checked + .qf05-seg-btn-pending {
    background: #ffffff;
    color: #475569;
    font-weight: 600;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  }
  #modalApproveQFQA05 .btn-check:checked + .qf05-seg-btn-pass {
    background: #10b981;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
  }
  #modalApproveQFQA05 .btn-check:checked + .qf05-seg-btn-fail {
    background: #ef4444;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
  }
  #modalApproveQFQA05 .form-control {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.86rem;
    color: #1e293b;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  #modalApproveQFQA05 .form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
  }
</style>

<div class="modal fade" id="modalApproveQFQA05" tabindex="-1" aria-labelledby="modalApproveQFQA05Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 960px; margin: 1.75rem auto;">
    <form action="{{ route('calibration-approve-qf-qa-05') }}" method="POST" id="formApproveQFQA05" class="modal-content border-0 shadow-lg" style="border-radius: 18px; max-height: 92vh; display: flex; flex-direction: column; overflow: hidden; background: #ffffff;">
      @csrf
      <input type="hidden" name="request_no" id="qf05_request_no">
      <input type="hidden" name="request_type" id="qf05_request_type" value="repair">
      <input type="hidden" name="equipment_id" id="qf05_equipment_id">

      {{-- Header (Fixed) --}}
      <div class="modal-header-custom bg-white border-bottom pb-3" style="flex-shrink: 0; padding: 22px 34px 16px 34px;">
        <div class="d-flex align-items-start justify-content-between w-100">
          <div class="d-flex align-items-center gap-3">
            <div id="qf05_header_icon_box" class="d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.22);">
              <i class="ti tabler-tool fs-2" id="qf05_header_icon"></i>
            </div>
            <div>
              <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <span class="badge" style="background-color: #fffbeb; color: #b45309; font-weight: 600; font-size: 0.76rem; border-radius: 20px; padding: 0.25rem 0.75rem; border: 1px solid #fde68a;">
                  อ้างอิงฟอร์ม QF-QA-05
                </span>
                <span class="badge bg-label-primary" id="qf05_badge_type" style="font-weight: 600; font-size: 0.76rem; border-radius: 20px; padding: 0.25rem 0.75rem;">
                  แจ้งส่งซ่อมเครื่องมือวัด (ส่วนที่ 2 &amp; 3)
                </span>
              </div>
              <h4 class="fw-bold text-dark mb-0" id="modalApproveQFQA05Label" style="font-size: 1.2rem; letter-spacing: -0.2px;">
                พิจารณาอนุมัติแบบฟอร์มแจ้งส่งซ่อม/แจ้งยกเลิกเครื่องมือวัด (QF-QA-05)
              </h4>
            </div>
          </div>
        </div>

        {{-- Process Stepper indicator --}}
        <div class="d-flex align-items-center gap-2 mt-3 pt-1">
          <div class="d-flex align-items-center gap-1.5 px-3 py-1 rounded-pill text-white" style="background-color: #10b981; font-size: 0.78rem; font-weight: 600;">
            <i class="ti tabler-check" style="font-size: 0.85rem;"></i>
            <span>ส่วนที่ 1: ผู้แจ้งขอเรื่อง (เสร็จแล้ว)</span>
          </div>
          <div class="flex-grow-1" style="height: 2px; background-color: #f59e0b; opacity: 0.6;"></div>
          <div class="d-flex align-items-center gap-1.5 px-3 py-1 rounded-pill text-white" style="background-color: #f59e0b; font-size: 0.78rem; font-weight: 600; box-shadow: 0 2px 6px rgba(245, 158, 11, 0.2);">
            <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-white text-warning fw-bold" style="width: 17px; height: 17px; font-size: 0.68rem;">2</span>
            <span>ส่วนที่ 2: เจ้าหน้าที่ควบคุมพิจารณา</span>
          </div>
          <div class="flex-grow-1" style="height: 2px; background-color: #e2e8f0;"></div>
          <div class="d-flex align-items-center gap-1.5 px-3 py-1 rounded-pill" style="background-color: #f8fafc; color: #64748b; font-size: 0.78rem; font-weight: 600;">
            <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-secondary text-white fw-bold" style="width: 17px; height: 17px; font-size: 0.68rem;">3</span>
            <span>ส่วนที่ 3: หัวหน้าแผนก/ผู้จัดการอนุมัติ</span>
          </div>
        </div>
      </div>

      {{-- Body (Scrollable) --}}
      <div class="modal-body-custom" style="flex: 1 1 auto; overflow-y: auto; max-height: calc(92vh - 170px); overscroll-behavior: contain; padding: 22px 34px 28px 34px; background: #ffffff;">

        {{-- ==================== ส่วนที่ 1: ข้อมูลคำขอ (Read-Only) ==================== --}}
        <div class="p-3 mb-4 rounded-3" style="background-color: #f8fafc;">
          <div class="d-flex align-items-center justify-content-between mb-2.5 pb-2 border-bottom" style="border-color: #e2e8f0 !important;">
            <div class="d-flex align-items-center gap-2">
              <i class="ti tabler-file-description text-primary fs-5"></i>
              <span class="fw-bold text-dark" style="font-size: 0.9rem;">ข้อมูลส่วนที่ 1: รายละเอียดคำขอจากผู้ใช้งาน (Read-Only ตรวจสอบข้อมูล)</span>
            </div>
            <span class="badge bg-label-warning font-monospace px-2.5 py-1" id="qf05_display_req_no" style="font-size: 0.78rem;">REQ-REP-XXXX</span>
          </div>

          <div class="row g-2.5">
            <div class="col-12 col-md-3">
              <div class="qf05-meta-label">รหัสเครื่องมือวัด</div>
              <div class="font-monospace fw-bold text-primary" id="qf05_display_equipment_id" style="font-size: 0.9rem;">-</div>
            </div>
            <div class="col-12 col-md-5">
              <div class="qf05-meta-label">ชื่อเครื่องมือวัด</div>
              <div class="fw-bold text-dark" id="qf05_display_tool_name" style="font-size: 0.9rem;">-</div>
            </div>
            <div class="col-12 col-md-4">
              <div class="qf05-meta-label">Serial Number (S/N)</div>
              <div class="font-monospace fw-semibold text-dark" id="qf05_display_serial_no" style="font-size: 0.86rem;">-</div>
            </div>

            <div class="col-12 col-md-3">
              <div class="qf05-meta-label">แผนกผู้แจ้ง</div>
              <div class="fw-semibold text-secondary" id="qf05_display_department" style="font-size: 0.86rem;">-</div>
            </div>
            <div class="col-12 col-md-5">
              <div class="qf05-meta-label" id="qf05_label_reason">อาการชำรุด / ปัญหา</div>
              <div class="fw-semibold text-danger" id="qf05_display_reason" style="font-size: 0.86rem;">-</div>
            </div>
            <div class="col-12 col-md-4">
              <div class="qf05-meta-label">ผู้แจ้งและวันที่แจ้ง</div>
              <div class="fw-semibold text-dark" id="qf05_display_requester_info" style="font-size: 0.86rem;">-</div>
            </div>

            <div class="col-12" id="qf05_attachment_container">
              {{-- Attachment link will be injected by JavaScript --}}
            </div>
          </div>
        </div>

        {{-- ==================== ส่วนที่ 2: สำหรับเจ้าหน้าที่ควบคุมเครื่องมือ ==================== --}}
        <div class="mb-4 pb-2">
          {{-- Section Header --}}
          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="qf05-section-badge bg-warning text-white"><i class="ti tabler-shield-check"></i></span>
            <span class="qf05-section-title">ส่วนที่ 2: การประเมินและพิจารณาสำหรับเจ้าหน้าที่ควบคุมเครื่องมือ (Controller)</span>
          </div>

          <div class="row g-3">
            {{-- 1. controller_decision --}}
            <div class="col-12">
              <label class="form-label text-dark fw-bold mb-1.5" style="font-size: 0.86rem;">
                1. การพิจารณาเบื้องต้น (Initial Decision) <span class="text-danger">*</span>
              </label>
              <div class="qf05-pill-group">
                <label class="qf05-decision-pill active-blue" for="c_decision_repair">
                  <input class="form-check-input" type="radio" name="controller_decision" id="c_decision_repair" value="ดำเนินการส่งซ่อม/สอบเทียบ" checked onchange="handleControllerDecisionChange(this.value)">
                  <i class="ti tabler-tool text-primary"></i>
                  <span>ดำเนินการส่งซ่อม / สอบเทียบ</span>
                </label>
                <label class="qf05-decision-pill active-red" for="c_decision_cancel">
                  <input class="form-check-input" type="radio" name="controller_decision" id="c_decision_cancel" value="อนุมัติการยกเลิกใช้งาน" onchange="handleControllerDecisionChange(this.value)">
                  <i class="ti tabler-trash-x text-danger"></i>
                  <span>อนุมัติการยกเลิกใช้งาน (Decommission)</span>
                </label>
                <label class="qf05-decision-pill active-orange" for="c_decision_reject">
                  <input class="form-check-input" type="radio" name="controller_decision" id="c_decision_reject" value="ไม่อนุมัติ/ส่งกลับแก้ไข" onchange="handleControllerDecisionChange(this.value)">
                  <i class="ti tabler-arrow-back-up text-warning"></i>
                  <span>ไม่อนุมัติ / ส่งกลับแก้ไข (Rejected)</span>
                </label>
              </div>
            </div>

            {{-- 2. repair_method (Radio) --}}
            <div class="col-12 col-md-6" id="wrapper_repair_method">
              <label class="form-label text-dark fw-semibold mb-1.5" style="font-size: 0.84rem;">
                2. วิธีการดำเนินการส่งซ่อม (Repair Method)
              </label>
              <div class="qf05-pill-group">
                <label class="qf05-decision-pill active-blue" for="method_internal">
                  <input class="form-check-input" type="radio" name="repair_method" id="method_internal" value="ซ่อมแซมเอง (Internal)" checked onchange="toggleExternalInstituteInput(this.value)">
                  <span>ซ่อมแซมเอง (Internal)</span>
                </label>
                <label class="qf05-decision-pill active-blue" for="method_external">
                  <input class="form-check-input" type="radio" name="repair_method" id="method_external" value="ส่งซ่อมภายนอก (External)" onchange="toggleExternalInstituteInput(this.value)">
                  <span>ส่งซ่อมภายนอก (External)</span>
                </label>
              </div>
            </div>

            {{-- 3. external_institute --}}
            <div class="col-12 col-md-6" id="wrapper_external_institute">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.84rem;">
                3. สถาบันภายนอก (External Institute / Vendor)
              </label>
              <input type="text" class="form-control" name="external_institute" id="qf05_external_institute" placeholder="เช่น สถาบันมาตรวิทยา, SUMIPOL, Calibration Lab" disabled>
              <div class="text-muted small mt-1" style="font-size: 0.74rem;">เปิดกรอกอัตโนมัติเมื่อเลือกส่งซ่อมภายนอก</div>
            </div>

            {{-- 4. verification_result (Segmented Pill Control) --}}
            <div class="col-12 col-md-6" id="wrapper_verification_result">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.84rem;">
                4. ผลการทวนสอบ/สอบเทียบหลังซ่อมเสร็จ (Verification Result)
              </label>
              <div class="qf05-seg-wrap" role="group" aria-label="Verification Result">
                <input type="radio" class="btn-check" name="verification_result" id="verify_pending" value="รอการซ่อมเสร็จ" checked>
                <label class="qf05-seg-btn qf05-seg-btn-pending" for="verify_pending">รอซ่อมเสร็จ</label>

                <input type="radio" class="btn-check" name="verification_result" id="verify_pass" value="ผ่าน (Pass)">
                <label class="qf05-seg-btn qf05-seg-btn-pass" for="verify_pass">
                  <i class="ti tabler-check me-1"></i> ผ่าน (Pass)
                </label>

                <input type="radio" class="btn-check" name="verification_result" id="verify_fail" value="ไม่ผ่าน (Fail)">
                <label class="qf05-seg-btn qf05-seg-btn-fail" for="verify_fail">
                  <i class="ti tabler-x me-1"></i> ไม่ผ่าน (Fail)
                </label>
              </div>
              <div class="text-muted small mt-1" style="font-size: 0.74rem;">ใช้บันทึกผลการทดสอบค่าความคลาดเคลื่อนหลังส่งซ่อมเสร็จ</div>
            </div>

            {{-- 5. controller_remarks --}}
            <div class="col-12 col-md-6">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.84rem;" id="qf05_label_controller_remarks">
                5. ข้อคิดเห็น / ข้อเสนอแนะ (Remarks) <span id="qf05_remarks_required_star" class="text-danger d-none">*</span>
              </label>
              <textarea class="form-control" name="controller_remarks" id="qf05_controller_remarks" rows="2" placeholder="ระบุข้อคิดเห็น (หากเลือกไม่อนุมัติ/ส่งกลับแก้ไข ต้องระบุเหตุผลชัดเจน)"></textarea>
            </div>

            {{-- 6. controller_name & approved_at --}}
            <div class="col-12 col-md-6">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.84rem;">
                6. ลายเซ็นผู้ควบคุมเครื่องมือ (ชื่อ-นามสกุล) <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control" name="controller_name" id="qf05_controller_name" value="{{ auth()->check() ? auth()->user()->name : '' }}" placeholder="ระบุชื่อ-นามสกุล เจ้าหน้าที่ควบคุม" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.84rem;">
                วันเวลาที่ผู้ควบคุมอนุมัติ (DATETIME)
              </label>
              <input type="text" class="form-control bg-light" name="controller_approved_at" id="qf05_controller_approved_at" value="{{ now()->format('d/m/Y H:i น.') }}" readonly>
            </div>
          </div>
        </div>

        {{-- Subtle Hairline Divider --}}
        <hr class="my-3" style="border-color: #f1f5f9;">

        {{-- ==================== ส่วนที่ 3: สำหรับหัวหน้าแผนก / ผู้จัดการ ==================== --}}
        <div class="pt-1">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2">
              <span class="qf05-section-badge bg-primary text-white"><i class="ti tabler-user-check"></i></span>
              <span class="qf05-section-title">ส่วนที่ 3: การอนุมัติขั้นสุดท้าย สำหรับหัวหน้าแผนก / ผู้จัดการ (Manager)</span>
            </div>
            <span class="badge bg-label-secondary small font-monospace" style="font-size: 0.74rem;">QF-QA-05 ส่วนที่ 3</span>
          </div>

          <div class="row g-3">
            {{-- 1. manager_decision --}}
            <div class="col-12">
              <label class="form-label text-dark fw-bold mb-1.5" style="font-size: 0.86rem;">
                การอนุมัติขั้นสุดท้าย (Manager Decision) <span class="text-danger">*</span>
              </label>
              <div class="qf05-pill-group">
                <label class="qf05-decision-pill active-green" for="m_decision_approve">
                  <input class="form-check-input" type="radio" name="manager_decision" id="m_decision_approve" value="อนุมัติการซ่อม/สอบเทียบ" checked>
                  <i class="ti tabler-circle-check text-success"></i>
                  <span>อนุมัติการซ่อม / สอบเทียบ</span>
                </label>
                <label class="qf05-decision-pill active-red" for="m_decision_cancel">
                  <input class="form-check-input" type="radio" name="manager_decision" id="m_decision_cancel" value="อนุมัติการยกเลิกใช้งาน">
                  <i class="ti tabler-trash-x text-danger"></i>
                  <span>อนุมัติการยกเลิกใช้งาน</span>
                </label>
                <label class="qf05-decision-pill active-orange" for="m_decision_reject">
                  <input class="form-check-input" type="radio" name="manager_decision" id="m_decision_reject" value="ไม่อนุมัติ/ส่งกลับแก้ไข">
                  <i class="ti tabler-arrow-back-up text-warning"></i>
                  <span>ไม่อนุมัติ / ส่งกลับแก้ไข</span>
                </label>
              </div>
            </div>

            {{-- 2. manager_remarks --}}
            <div class="col-12 col-md-6">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.84rem;">
                ข้อคิดเห็นหัวหน้าแผนก / ผู้จัดการ (Remarks)
              </label>
              <textarea class="form-control" name="manager_remarks" id="qf05_manager_remarks" rows="2" placeholder="ข้อเสนอแนะเพิ่มเติมจากผู้จัดการ"></textarea>
            </div>

            {{-- 3. manager_name & approved_at --}}
            <div class="col-12 col-md-3">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.84rem;">
                ลายเซ็นหัวหน้าแผนก / ผู้จัดการ
              </label>
              <input type="text" class="form-control" name="manager_name" id="qf05_manager_name" value="ประสิทธิ์ ชูใจ (ผู้จัดการแผนก QA)" placeholder="ชื่อหัวหน้าแผนก / ผู้จัดการ">
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.84rem;">
                วันเวลาที่ผู้จัดการอนุมัติ
              </label>
              <input type="text" class="form-control bg-light" name="manager_approved_at" id="qf05_manager_approved_at" value="{{ now()->format('d/m/Y H:i น.') }}" readonly>
            </div>
          </div>
        </div>

      </div>

      {{-- Footer (Fixed) --}}
      <div class="modal-footer-custom bg-white border-top d-flex justify-content-between align-items-center" style="flex-shrink: 0; padding: 16px 34px;">
        <button type="button" class="btn btn-outline-secondary px-3.5" data-bs-dismiss="modal" style="font-size: 0.84rem;">
          <i class="ti tabler-x me-1"></i> ปิดหน้าต่าง
        </button>
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-label-danger px-3" onclick="triggerRejectInQFQA05()" style="font-size: 0.84rem;">
            <i class="ti tabler-arrow-back-up me-1"></i> ตีกลับแก้ไข (Reject)
          </button>
          <button type="submit" class="btn btn-primary px-4 shadow-sm" id="btnSubmitQFQA05" style="font-size: 0.84rem;">
            <i class="ti tabler-device-floppy me-1"></i> บันทึกผลการพิจารณา (QF-QA-05)
          </button>
        </div>
      </div>

    </form>
  </div>
</div>

<script>
/**
 * ฟังก์ชันควบคุมการเปิด/ปิด สถาบันภายนอก
 */
function toggleExternalInstituteInput(val) {
  const input = document.getElementById('qf05_external_institute');
  if (!input) return;
  if (val && val.includes('ส่งซ่อมภายนอก')) {
    input.disabled = false;
    input.focus();
  } else {
    input.disabled = true;
    input.value = '';
  }
}

/**
 * ฟังก์ชันตรวจสอบเมื่อเปลี่ยนการพิจารณาเบื้องต้น (controller_decision)
 */
function handleControllerDecisionChange(val) {
  const remarkInput = document.getElementById('qf05_controller_remarks');
  const star = document.getElementById('qf05_remarks_required_star');
  const btnSubmit = document.getElementById('btnSubmitQFQA05');

  if (val === 'ไม่อนุมัติ/ส่งกลับแก้ไข') {
    if (star) star.classList.remove('d-none');
    if (remarkInput) {
      remarkInput.required = true;
      remarkInput.setAttribute('placeholder', 'ระบุเหตุผลบังคับ เช่น ตรวจสอบแล้วไม่สามารถซ่อมได้ แนะนำให้ยื่นเรื่องขอยกเลิกใช้งาน');
      remarkInput.focus();
    }
    if (btnSubmit) {
      btnSubmit.className = 'btn btn-warning px-4 shadow-sm text-dark';
      btnSubmit.innerHTML = '<i class="ti tabler-arrow-back-up me-1"></i> บันทึกส่งกลับแก้ไข (Reject)';
    }
  } else {
    if (star) star.classList.add('d-none');
    if (remarkInput) {
      remarkInput.required = false;
      remarkInput.setAttribute('placeholder', 'ระบุข้อคิดเห็นเพิ่มเติม');
    }
    if (btnSubmit) {
      btnSubmit.className = 'btn btn-primary px-4 shadow-sm';
      btnSubmit.innerHTML = '<i class="ti tabler-device-floppy me-1"></i> บันทึกผลการพิจารณา (QF-QA-05)';
    }
  }
}

/**
 * ปุ่มลัดสำหรับตีกลับ
 */
function triggerRejectInQFQA05() {
  const rdo = document.getElementById('c_decision_reject');
  if (rdo) {
    rdo.checked = true;
    handleControllerDecisionChange('ไม่อนุมัติ/ส่งกลับแก้ไข');
  }
  const mRdo = document.getElementById('m_decision_reject');
  if (mRdo) mRdo.checked = true;
  const remarkInput = document.getElementById('qf05_controller_remarks');
  if (remarkInput) {
    remarkInput.focus();
  }
}
</script>
