{{--
  resources/views/content/calibration/partials/modal-login-required.blade.php
  Modal แจ้งเตือนพนักงานให้เข้าสู่ระบบก่อนทำรายการ (Login Required)
  ตามมาตรฐาน ISO 9001:2026 ข้อ 7.1.5 สำหรับระบบเครื่องมือวัด
--}}

<div class="modal fade" id="loginRequiredModal" tabindex="-1" aria-labelledby="loginRequiredModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 460px; margin: 1.75rem auto;">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; background: #ffffff;">
      
      {{-- Modal Top Decoration Bar --}}
      <div style="height: 6px; background: linear-gradient(90deg, #f59e0b 0%, #0284c7 100%);"></div>

      <div class="modal-body p-4 p-md-4 text-center">
        {{-- Animated Icon --}}
        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle shadow-xs" 
             style="width: 76px; height: 76px; background: #fffbeb; color: #d97706; border: 2px solid #fde68a;">
          <i class="ti tabler-lock-square-rounded fs-1"></i>
        </div>

        <h5 class="fw-bold text-dark mb-1" id="loginRequiredModalLabel" style="font-size: 1.25rem;">
          กรุณาเข้าสู่ระบบก่อนทำรายการ
        </h5>
        <div class="text-muted small mb-3">
          <span class="badge bg-label-warning px-2.5 py-1 fw-bold font-monospace" style="font-size: 0.72rem;">
            ISO 9001:2026 ข้อ 7.1.5 Verification Required
          </span>
        </div>

        <div class="alert alert-light border text-start p-3 mb-4 rounded-3" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
          <div class="d-flex align-items-start gap-2">
            <i class="ti tabler-info-circle fs-5 text-primary flex-shrink-0 mt-0.5"></i>
            <div class="small text-secondary" style="line-height: 1.55;">
              การทำรายการ <span id="loginRequiredActionTitle" class="fw-bold text-dark">แจ้งส่งซ่อม/ยกเลิกเครื่องมือวัด</span> จำเป็นต้องระบุตัวตนของผู้ดำเนินการ เพื่อความถูกต้องในการติดตามสถานะและบันทึกประวัติเครื่องมือวัด (History Card QF-QA-04)
            </div>
          </div>
        </div>

        {{-- Action Buttons --}}
        <div class="d-grid gap-2">
          <a href="{{ url('/auth/login-basic') }}" class="btn btn-primary py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2 shadow-sm" 
             style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: none; border-radius: 10px; font-size: 0.95rem;">
            <i class="ti tabler-login fs-5"></i>
            <span>เข้าสู่ระบบด้วยบัญชีพนักงาน (Login)</span>
          </a>
          <button type="button" class="btn btn-outline-secondary py-2" data-bs-dismiss="modal" style="border-radius: 10px; font-size: 0.88rem;">
            ไว้ภายหลัง (ยกเลิก)
          </button>
        </div>
      </div>

      {{-- Modal Footer Helper Note --}}
      <div class="bg-light py-2.5 px-3 border-top text-center">
        <small class="text-muted" style="font-size: 0.74rem;">
          <i class="ti tabler-shield-check text-success me-1"></i>ระบบตรวจสอบสิทธิ์และยืนยันตัวตนอัตโนมัติ QMES Portal
        </small>
      </div>

    </div>
  </div>
</div>
