{{--
    resources/views/content/calibration/partials/modal-resubmit-qf-qa-02.blade.php

    Bootstrap 5 Modal: ปลดล็อกให้ผู้ขอแก้ไขและส่งคำขออีกครั้ง (Edit & Resubmit)
--}}

<div class="modal fade" id="modalResubmitRequest" tabindex="-1" aria-labelledby="modalResubmitRequestLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 900px; margin: 1.75rem auto;">
    <form action="{{ route('calibration-resubmit-request') }}" method="POST" enctype="multipart/form-data" id="formResubmitRequest" class="modal-content border-0 shadow-lg" style="border-radius: 20px; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; background: #ffffff;">
      @csrf
      <input type="hidden" name="request_no" id="resubmit_request_no">

      {{-- Header --}}
      <div class="modal-header-custom bg-white border-bottom pb-3" style="flex-shrink: 0; padding: 26px 44px 18px 44px;">
        <div class="d-flex align-items-start justify-content-between w-100">
          <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 46px; height: 46px; background-color: #7c3aed; border-radius: 12px; box-shadow: 0 4px 14px rgba(124, 58, 237, 0.25);">
              <i class="ti tabler-edit fs-2"></i>
            </div>
            <div>
              <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <span class="badge" style="background-color: #f5f3ff; color: #7c3aed; font-weight: 600; font-size: 0.76rem; border-radius: 20px; padding: 0.3rem 0.85rem; border: 1px solid #ddd6fe;">ปลดล็อกให้แก้ไขคำขอ (Edit Mode)</span>
                <span class="badge font-monospace" style="background-color: #eff6ff; color: #2563eb; font-weight: 600; font-size: 0.76rem; border-radius: 20px; padding: 0.3rem 0.85rem;" id="resubmit_badge_req_no">REQ-REG-XXXX</span>
              </div>
              <h4 class="fw-bold text-dark mb-0" id="modalResubmitRequestLabel" style="font-size: 1.25rem;">
                แก้ไขข้อมูลคำขอขึ้นทะเบียนและส่งใหม่ (Resubmit)
              </h4>
            </div>
          </div>
        </div>
      </div>

      {{-- Body --}}
      <div class="modal-body-custom" style="flex: 1 1 auto; overflow-y: auto; max-height: calc(90vh - 170px); padding: 26px 44px; background: #ffffff;">

        {{-- Reason for rejection alert --}}
        <div class="p-3 mb-4 rounded-3 d-flex align-items-start gap-3" style="background-color: #fff1f2; border: 1.5px solid #fecdd3;">
          <i class="ti tabler-alert-triangle fs-4 text-danger mt-0.5 flex-shrink-0"></i>
          <div>
            <div class="fw-bold text-danger mb-0.5" style="font-size: 0.88rem;">ข้อคิดเห็น / เหตุผลที่เจ้าหน้าที่ตีกลับเอกสาร:</div>
            <div class="text-dark small" id="resubmit_reject_reason" style="font-size: 0.85rem; line-height: 1.5;">-</div>
          </div>
        </div>

        {{-- Editable form fields --}}
        <div class="row g-4 mb-3">
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              ชื่อเครื่องมือวัด <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control qf-input" name="equipment_name" id="resubmit_equipment_name" required>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              ยี่ห้อ (Brand) <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control qf-input" name="brand" id="resubmit_brand" required>
          </div>

          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">ประเภทเครื่องมือวัด</label>
            <input type="text" class="form-control qf-input" name="category" id="resubmit_category">
          </div>

          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">Serial Number</label>
            <input type="text" class="form-control qf-input font-monospace" name="serial_number" id="resubmit_serial_number">
          </div>

          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              แผนกที่ถือครอง / ใช้งาน <span class="text-danger">*</span>
            </label>
            <select class="form-select qf-input" name="department" id="resubmit_department" required>
              <option value="" disabled selected>-- เลือกแผนก (รหัสและชื่อหน่วยงาน appkml_qms) --</option>
              @if(isset($qmsDepartments) && $qmsDepartments->isNotEmpty())
                @foreach($qmsDepartments as $d)
                  <option value="{{ $d->code }}">[{{ $d->code }}] {{ $d->name }} @if(!empty($d->name_th))({{ $d->name_th }})@endif</option>
                @endforeach
              @else
                <option value="LPS">LPS (Lightning Protection System)</option>
                <option value="GM">GM (General Management)</option>
                <option value="MP">MP (Maintenance & Plant)</option>
                <option value="GR">GR (Grounding System)</option>
                <option value="EP">EP (Engineering & Project)</option>
                <option value="LG">LG (Logistics)</option>
                <option value="QMES">QMES (Quality Management & Engineering System)</option>
              @endif
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              ย่านการวัด (Measurement Range) <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control qf-input" name="measurement_range" id="resubmit_measurement_range" required>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              ค่าความคลาดเคลื่อนที่ยอมรับได้ (Acceptable Error) <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control qf-input" name="acceptable_error" id="resubmit_acceptable_error" required>
          </div>

          <div class="col-12">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              แนบไฟล์รูปภาพ หรือเอกสารเพิ่มเติม (Attachment)
            </label>
            <input type="file" class="form-control qf-input" name="attachment_path" accept=".jpg,.jpeg,.png,.pdf">
            <div class="text-muted small mt-1" style="font-size: 0.74rem;">รองรับไฟล์ JPG, PNG หรือ PDF (ขนาดไม่เกิน 10MB) หากไม่ต้องการเปลี่ยนไฟล์เดิมสามารถเว้นว่างไว้ได้</div>
          </div>
        </div>

      </div>

      {{-- Footer --}}
      <div class="modal-footer-custom bg-light border-top d-flex justify-content-end align-items-center gap-3" style="flex-shrink: 0; padding: 18px 44px;">
        <button type="button" class="btn btn-outline-secondary px-3.5 py-2 rounded-2" data-bs-dismiss="modal" style="font-size: 0.88rem;">
          <i class="ti tabler-x me-1"></i> ยกเลิก
        </button>
        <button type="submit" class="btn btn-primary px-4 py-2 rounded-2 d-flex align-items-center gap-2" style="background-color: #2563eb; font-weight: 600; font-size: 0.88rem; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);">
          <i class="ti tabler-send"></i> ส่งคำขออีกครั้ง (Resubmit)
        </button>
      </div>

    </form>
  </div>
</div>
