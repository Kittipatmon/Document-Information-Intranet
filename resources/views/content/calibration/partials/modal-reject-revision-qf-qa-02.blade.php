{{--
    resources/views/content/calibration/partials/modal-reject-revision-qf-qa-02.blade.php

    Bootstrap 5 Modal: ตีกลับ / ปฏิเสธคำขอ (REJECTED FOR REVISION)
    - บังคับระบุเหตุผล (Remark Mandatory)
    - เปลี่ยนสถานะเป็น REJECTED_FOR_REVISION
    - เปิดสิทธิ์ให้ผู้ขอแก้ไขและส่งใหม่ (Resubmit)
--}}

<div class="modal fade" id="modalRejectRevision" tabindex="-1" aria-labelledby="modalRejectRevisionLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 600px; margin: 1.75rem auto;">
    <form action="{{ route('calibration-reject-request') }}" method="POST" id="formRejectRevision" class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
      @csrf
      <input type="hidden" name="request_no" id="reject_request_no">

      {{-- Header --}}
      <div class="modal-header bg-danger text-white py-3 px-4" style="background-color: #dc2626 !important;">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2 mb-0" id="modalRejectRevisionLabel" style="font-size: 1.05rem;">
          <i class="ti tabler-arrow-back-up fs-4"></i>
          ตีกลับคำขอให้แก้ไข (REJECTED FOR REVISION)
        </h5>
      </div>

      {{-- Body --}}
      <div class="modal-body p-4">
        {{-- Alert Instruction --}}
        <div class="alert alert-danger py-2.5 px-3 small mb-3 rounded-3 d-flex align-items-start gap-2" style="font-size: 0.83rem; background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b;">
          <i class="ti tabler-alert-circle fs-5 mt-0.5 flex-shrink-0"></i>
          <div>
            ในกรณีเอกสารและข้อมูลแนบไม่ครบถ้วน เมื่อกดปุ่มส่งกลับ/ตีกลับเอกสาร <strong>ต้องระบุเหตุผล (Remark Mandatory)</strong> เพื่อแจ้งให้ผู้ยื่นคำขอนำไปแก้ไข
          </div>
        </div>

        {{-- Request Info --}}
        <div class="p-3 mb-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="text-muted small">เลขที่คำขอ:</span>
            <span class="font-monospace fw-bold text-dark" id="reject_display_req_no">REQ-REG-XXXX</span>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="text-muted small">เครื่องมือวัด:</span>
            <span class="fw-bold text-dark" id="reject_display_tool_name">-</span>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted small">ผู้ยื่นคำขอ:</span>
            <span class="text-secondary" id="reject_display_requester">-</span>
          </div>
        </div>

        {{-- Reject Reason (Mandatory) --}}
        <div class="mb-3">
          <label class="form-label text-dark fw-bold small mb-1" style="font-size: 0.86rem;">
            เหตุผล / ข้อคิดเห็นที่ตีกลับเอกสาร <span class="text-danger">* (จำเป็นต้องระบุ)</span>
          </label>
          <textarea class="form-control" name="reject_reason" id="reject_reason_text" rows="4" required
            placeholder="เช่น 'เอกสารใบกำกับภาษีไม่ชัดเจน' หรือ 'รูปถ่ายตัวเครื่องมองไม่เห็น Serial Number' หรือ 'สเปกย่านการวัดไม่สอดคล้องกับเอกสารคู่มือ'"
            style="border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; padding: 0.65rem 0.85rem;"></textarea>
          <div class="text-muted small mt-1" style="font-size: 0.74rem;">
            * ข้อความนี้จะถูกส่งแจ้งเตือนไปยังผู้ขอ พร้อมเปิดสิทธิ์ให้เข้ามากดแก้ไขข้อมูล (Edit Mode)
          </div>
        </div>

        {{-- Next step info --}}
        <div class="p-2.5 rounded-3 bg-light text-muted small" style="font-size: 0.76rem; line-height: 1.5;">
          <i class="ti tabler-info-circle me-1 text-primary"></i>
          <strong>กระบวนการหลังตีกลับ:</strong> สถานะจะเปลี่ยนเป็น <code>REJECTED_FOR_REVISION</code> ผู้ขอจะได้รับการแจ้งเตือน และสามารถกด <strong>"ส่งคำขออีกครั้ง (Resubmit)"</strong> หลังแก้ไขเพื่อส่งกลับเข้าคิวตรวจของท่าน
        </div>
      </div>

      {{-- Footer --}}
      <div class="modal-footer bg-light px-4 py-2.5 d-flex justify-content-end gap-2 border-top">
        <button type="button" class="btn btn-outline-secondary px-3.5 py-2" data-bs-dismiss="modal" style="font-size: 0.85rem; font-weight: 500;">
          <i class="ti tabler-x me-1"></i> ยกเลิก
        </button>
        <button type="submit" class="btn btn-danger px-4 py-2 d-inline-flex align-items-center gap-1.5 shadow-sm" style="font-size: 0.85rem; font-weight: 600; background-color: #dc2626; border-color: #dc2626;">
          <i class="ti tabler-arrow-back-up"></i> ยืนยันตีกลับคำขอ (REJECTED)
        </button>
      </div>

    </form>
  </div>
</div>
