{{--
    resources/views/content/calibration/partials/modal-approve-part2-qf-qa-02.blade.php

    Bootstrap 5 Modal: อ้างอิง QF-QA-02 ส่วนที่ 2 (ส่วนของเจ้าหน้าที่ควบคุมเครื่องมือ)
    - ดึงข้อมูลส่วนที่ 1 มาแสดงแบบ Read-Only
    - กรอกข้อมูลส่วนที่ 2 ครบทุกฟิลด์ตามข้อกำหนด
--}}

<div class="modal fade" id="modalApprovePart2" tabindex="-1" aria-labelledby="modalApprovePart2Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 940px; margin: 1.75rem auto;">
    <form action="{{ route('calibration-approve-part2') }}" method="POST" id="formApprovePart2" class="modal-content border-0 shadow-lg" style="border-radius: 20px; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; background: #ffffff;">
      @csrf
      <input type="hidden" name="request_no" id="part2_request_no">

      {{-- Header (Fixed) --}}
      <div class="modal-header-custom bg-white border-bottom pb-3" style="flex-shrink: 0; padding: 28px 48px 18px 48px;">
        <div class="d-flex align-items-start justify-content-between w-100">
          <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 48px; height: 48px; background-color: #16a34a; border-radius: 12px; box-shadow: 0 4px 14px rgba(22, 163, 74, 0.25);">
              <i class="ti tabler-clipboard-check fs-2"></i>
            </div>
            <div>
              <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <span class="badge" style="background-color: #f0fdf4; color: #16a34a; font-weight: 600; font-size: 0.76rem; border-radius: 20px; padding: 0.3rem 0.85rem; border: 1px solid #bbf7d0;">อ้างอิงฟอร์ม QF-QA-02</span>
                <span class="badge" style="background-color: #eff6ff; color: #2563eb; font-weight: 600; font-size: 0.76rem; border-radius: 20px; padding: 0.3rem 0.85rem;">ส่วนที่ 2 • เจ้าหน้าที่ควบคุมเครื่องมือ</span>
              </div>
              <h4 class="fw-bold text-dark mb-0" id="modalApprovePart2Label" style="font-size: 1.3rem; letter-spacing: -0.2px;">
                พิจารณาอนุมัติคำขอขึ้นทะเบียนเครื่องมือวัด (QF-QA-02)
              </h4>
            </div>
          </div>
        </div>

        {{-- Stepper bar: Step 1 Done, Step 2 Active --}}
        <div class="d-flex align-items-center gap-3 mt-3 pt-1">
          <div class="d-flex align-items-center gap-2 px-3 py-1.5 rounded-pill text-white" style="background-color: #10b981; font-size: 0.84rem; font-weight: 600;">
            <i class="ti tabler-check" style="font-size: 0.95rem;"></i>
            <span>ขั้นตอนที่ 1: ผู้ขอขึ้นทะเบียน (เสร็จแล้ว)</span>
          </div>
          <div class="flex-grow-1" style="height: 2px; background-color: #10b981;"></div>
          <div class="d-flex align-items-center gap-2 px-3.5 py-1.5 rounded-pill text-white" style="background-color: #2563eb; font-size: 0.84rem; font-weight: 600; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);">
            <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-white text-primary fw-bold" style="width: 20px; height: 20px; font-size: 0.72rem;">2</span>
            <span>ขั้นตอนที่ 2: เจ้าหน้าที่ควบคุมออกรหัส &amp; อนุมัติ</span>
          </div>
        </div>
      </div>

      {{-- Body (Scrollable) --}}
      <div class="modal-body-custom" style="flex: 1 1 auto; overflow-y: auto; max-height: calc(90vh - 175px); overscroll-behavior: contain; padding: 28px 48px 34px 48px; background: #ffffff;">

        {{-- Part 1: Read-Only Section --}}
        <div class="p-4 mb-4 rounded-3 border" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
          <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <div class="d-flex align-items-center gap-2">
              <i class="ti tabler-file-text text-primary fs-5"></i>
              <span class="fw-bold text-dark" style="font-size: 0.95rem;">ข้อมูลส่วนที่ 1: ผู้ขอขึ้นทะเบียน (Read-Only ตรวจสอบข้อมูล)</span>
            </div>
            <span class="badge bg-label-info font-monospace px-2.5 py-1" id="part1_badge_req_no">REQ-REG-XXXX</span>
          </div>

          <div class="row g-3">
            <div class="col-12 col-md-6">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">ชื่อเครื่องมือวัด:</div>
              <div class="fw-bold text-dark" id="part1_tool_name" style="font-size: 0.92rem;">-</div>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">ยี่ห้อ (Brand):</div>
              <div class="fw-bold text-dark" id="part1_brand" style="font-size: 0.92rem;">-</div>
            </div>
            <div class="col-12 col-md-4">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">ประเภทเครื่องมือ:</div>
              <div class="fw-semibold text-secondary" id="part1_category" style="font-size: 0.88rem;">-</div>
            </div>
            <div class="col-12 col-md-4">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">Serial Number (S/N):</div>
              <div class="font-monospace fw-semibold text-dark" id="part1_serial_no" style="font-size: 0.88rem;">-</div>
            </div>
            <div class="col-12 col-md-4">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">แผนกที่ถือครอง:</div>
              <div class="fw-semibold text-dark" id="part1_department" style="font-size: 0.88rem;">-</div>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">ย่านการวัด (Measurement Range):</div>
              <div class="fw-semibold text-dark" id="part1_range" style="font-size: 0.88rem;">-</div>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">ค่าความคลาดเคลื่อนที่ยอมรับได้ (Acceptable Error):</div>
              <div class="fw-semibold text-dark" id="part1_tolerance" style="font-size: 0.88rem;">-</div>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">ผู้ยื่นคำขอ (Requested By):</div>
              <div class="fw-semibold text-dark" id="part1_requested_by" style="font-size: 0.88rem;">-</div>
            </div>
            <div class="col-12 col-md-6">
              <div class="text-muted small mb-0.5" style="font-size: 0.78rem;">ไฟล์แนบ / รูปภาพ:</div>
              <div id="part1_attachment_container">
                <span class="text-muted small">- ไม่มีไฟล์แนบ -</span>
              </div>
            </div>
          </div>
        </div>

        {{-- Part 2 Form: เจ้าหน้าที่ควบคุมเครื่องมือ (Form Fields Strictly Matching Specification Table) --}}
        <div>
          <div class="d-flex align-items-center gap-2 mb-3">
            <i class="ti tabler-id text-success fs-5"></i>
            <span class="fw-bold text-dark" style="font-size: 1rem;">แบบฟอร์ม อ้างอิง QF-QA-02 ส่วนที่ 2 (สำหรับเจ้าหน้าที่ควบคุมเครื่องมือ)</span>
          </div>

          <div class="row g-4">
            {{-- 1. equipment_id --}}
            <div class="col-12 col-md-6">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
                กำหนดรหัสอุปกรณ์ (Equipment ID) <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control qf-input font-monospace fw-bold" name="equipment_id" id="part2_equipment_id" placeholder="เช่น ICM-29, KW-CAL-150" required>
              <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;">ช่องพิมพ์รหัสอุปกรณ์หลัก (เช่น ICM-29, KW-CAL-150)</div>
            </div>

            {{-- 2. calibration_frequency --}}
            <div class="col-12 col-md-6">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
                ความถี่ในการสอบเทียบ (Frequency) <span class="text-danger">*</span>
              </label>
              <select class="form-select qf-input" name="calibration_frequency" id="part2_calibration_frequency" required>
                <option value="" disabled selected>-- เลือกความถี่ --</option>
                <option value="ทุกๆ 6 เดือน">ทุกๆ 6 เดือน (Every 6 Months)</option>
                <option value="ทุกๆ 1 ปี">ทุกๆ 1 ปี (Every 1 Year)</option>
                <option value="ทุกๆ 2 ปี">ทุกๆ 2 ปี (Every 2 Years)</option>
                <option value="ทุกๆ 3 ปี">ทุกๆ 3 ปี (Every 3 Years)</option>
              </select>
              <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;">รายการให้เลือกความถี่ (เช่น ทุกๆ 1 ปี, ทุกๆ 6 เดือน, ทุกๆ 2 ปี)</div>
            </div>

            {{-- 3. calibration_location --}}
            <div class="col-12 col-md-6">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
                สถานที่สอบเทียบ <span class="text-danger">*</span>
              </label>
              <select class="form-select qf-input" name="calibration_location" id="part2_calibration_location" required onchange="toggleExternalInstitute(this.value)">
                <option value="" disabled selected>-- เลือกสถานที่ --</option>
                <option value="สอบเทียบภายใน (Internal Lab)">สอบเทียบภายใน (Internal Lab)</option>
                <option value="สอบเทียบภายนอก (External Lab)">สอบเทียบภายนอก (External Lab)</option>
              </select>
              <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;">รายการให้เลือกสถานที่ (เช่น สอบเทียบภายใน, สอบเทียบภายนอก)</div>
            </div>

            {{-- 4. external_institute --}}
            <div class="col-12 col-md-6" id="external_institute_wrapper">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
                สถาบันภายนอก <span class="text-muted fw-normal">(เปิดกรอกเมื่อเลือกสอบเทียบภายนอก)</span>
              </label>
              <input type="text" class="form-control qf-input" name="external_institute" id="part2_external_institute" placeholder="เช่น SP METROLOGY SYSTEM, NIMT" disabled>
              <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;">ช่องพิมพ์ชื่อสถาบันสอบเทียบภายนอก (เปิดกรอกเมื่อเลือกสอบเทียบภายนอก)</div>
            </div>

            {{-- 5. approved_by --}}
            <div class="col-12 col-md-4">
              <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
                เจ้าหน้าที่ผู้อนุมัติ <span class="text-danger">*</span>
              </label>
              <input type="text" class="form-control qf-input" name="approved_by" id="part2_approved_by" value="{{ auth()->check() ? auth()->user()->name : '' }}" placeholder="ระบุชื่อเจ้าหน้าที่ผู้อนุมัติ" required>
              <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;">ช่องพิมพ์หรือดึงชื่อผู้ใช้งานผู้อนุมัติอัตโนมัติ</div>
            </div>

            {{-- 6. approved_at --}}
            <div class="col-12 col-md-4">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label text-dark fw-semibold mb-0" style="font-size: 0.86rem;">วันเวลาที่อนุมัติ</label>
                <span class="text-muted" style="font-size: 0.72rem;">ระบบบันทึกอัตโนมัติ</span>
              </div>
              <input type="text" class="form-control qf-input text-secondary bg-light" value="{{ now()->format('d/m/Y H:i น.') }}" readonly>
              <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;">บันทึกวันและเวลาปัจจุบันที่กดปุ่มอนุมัติ</div>
            </div>

            {{-- 7. approval_status --}}
            <div class="col-12 col-md-4">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label text-dark fw-semibold mb-0" style="font-size: 0.86rem;">สถานะการอนุมัติ</label>
                <span class="text-muted" style="font-size: 0.72rem;">ระบบจัดการให้</span>
              </div>
              <div class="d-flex align-items-center justify-content-center" style="height: 44px; background-color: #f0fdf4; border: 1.5px solid #bbf7d0; border-radius: 8px; color: #15803d; font-weight: 700; font-size: 0.86rem;">
                <span class="d-inline-block rounded-circle me-1.5" style="width: 8px; height: 8px; background-color: #16a34a;"></span>
                <span>APPROVED (อนุมัติขึ้นทะเบียน)</span>
              </div>
              <div class="text-muted" style="font-size: 0.75rem; margin-top: 4px;">บันทึกสถานะการอนุมัติ (APPROVED เมื่อกดปุ่มอนุมัติ)</div>
            </div>
          </div>
        </div>

        {{-- Note box about automatic QF-QA-04 history creation --}}
        <div class="mt-4 p-3 rounded-3 d-flex align-items-center gap-2.5" style="background-color: #f0fdf4; border: 1px dashed #86efac;">
          <i class="ti tabler-sparkles text-success fs-4 flex-shrink-0"></i>
          <div class="text-dark small" style="font-size: 0.82rem; line-height: 1.5;">
            <strong>ผลลัพธ์หลังอนุมัติ:</strong> เมื่อกดอนุมัติขึ้นทะเบียน ระบบจะบันทึกข้อมูลและสร้าง <strong>สมุดประวัติเริ่มต้น</strong> ในหน้าแท็บบันทึกประวัติเครื่องมือวัด (อ้างอิงฟอร์ม QF-QA-04) ให้อัตโนมัติทันที
          </div>
        </div>

      </div>

      {{-- Footer (Fixed) --}}
      <div class="modal-footer-custom bg-light border-top d-flex justify-content-end align-items-center gap-3" style="flex-shrink: 0; padding: 20px 48px;">
        <button type="button" class="btn btn-outline-secondary px-4 py-2 rounded-2 d-flex align-items-center gap-1.5" data-bs-dismiss="modal" style="border: 1.5px solid #cbd5e1; color: #475569; font-weight: 600; font-size: 0.9rem; height: 44px;">
          <i class="ti tabler-x"></i> ยกเลิก
        </button>
        
        <button type="submit" class="btn btn-success px-4 py-2 rounded-2 d-flex align-items-center gap-2" id="btnSubmitPart2" style="background-color: #16a34a; border: none; font-weight: 600; font-size: 0.9rem; height: 44px; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);">
          <i class="ti tabler-check"></i> อนุมัติและบันทึกขึ้นทะเบียน (QF-QA-02)
        </button>
      </div>

    </form>
  </div>
</div>

<script>
  function toggleExternalInstitute(val) {
    const input = document.getElementById('part2_external_institute');
    if (!input) return;
    if (val && val.includes('สอบเทียบภายนอก')) {
      input.disabled = false;
      input.required = true;
      input.placeholder = 'ระบุชื่อสถาบัน เช่น SP METROLOGY SYSTEM';
      input.focus();
    } else {
      input.disabled = true;
      input.required = false;
      input.value = '';
      input.placeholder = 'เปิดกรอกเมื่อเลือกสอบเทียบภายนอก';
    }
  }
</script>
