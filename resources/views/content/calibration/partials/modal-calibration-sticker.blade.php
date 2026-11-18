{{--
    resources/views/content/calibration/partials/modal-calibration-sticker.blade.php

    Bootstrap 5 Modal: พิมพ์สติกเกอร์สอบเทียบ (Calibration Label) & ดาวน์โหลด QR Code ประจำเครื่องมือวัด
    มาตรฐาน ISO 9001:2026 ข้อ 7.1.5 การควบคุมและการสอบเทียบเครื่องมือวัด
    รองรับ Responsive 100%: มือถือ (Smartphones ทุกขนาด), iPad / แท็บเล็ต, โน้ตบุ๊ก (Laptop จอมาตรฐาน 1366x768), และจอคอมพิวเตอร์ Desktop/Monitor ทุกขนาด
--}}

<div class="modal fade" id="modalCalibrationSticker" tabindex="-1" aria-labelledby="modalCalibrationStickerLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-calibration-sticker-dialog">
    <div class="modal-content border-0 shadow-lg sticker-modal-content">
      
      {{-- Modal Header --}}
      <div class="modal-header bg-white border-bottom sticker-modal-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center flex-grow-1 min-w-0 me-2">
          <div class="sticker-header-icon d-flex align-items-center justify-content-center text-white rounded-3 flex-shrink-0 me-2.5 me-sm-3">
            <i class="ti tabler-tag"></i>
          </div>
          <div class="min-w-0 flex-grow-1">
            <h5 class="modal-title fw-bold text-dark mb-0 sticker-title text-truncate" id="modalCalibrationStickerLabel">
              สติกเกอร์สอบเทียบ &amp; QR Code
            </h5>
            <small class="text-muted d-block text-truncate sticker-subtitle">พิมพ์ติดตัวเครื่องมือวัดจริง และสแกน QR ดูประวัติ/แจ้งซ่อม</small>
          </div>
        </div>
        <button type="button" class="btn-close flex-shrink-0" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      {{-- Modal Body: Sticker Preview --}}
      <div class="modal-body bg-light sticker-modal-body">

        {{-- Printable Sticker Container (Exact Label Layout for standard 80x50mm Label Sticker) --}}
        <div id="calibrationStickerPrintArea" class="mx-auto shadow-sm">
          
          {{-- Sticker Top Banner --}}
          <div class="d-flex justify-content-between align-items-center text-white sticker-header-banner">
            <div class="d-flex align-items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="sticker-shield-icon flex-shrink-0" style="width: 24px !important; height: 24px !important; min-width: 24px !important; max-width: 24px !important; display: inline-block;">
                <path d="M12 3a12 12 0 0 0 8.5 3A12 12 0 0 1 12 21 12 12 0 0 1 3.5 6 12 12 0 0 0 12 3"></path>
                <path d="m9 12 2 2 4-4"></path>
              </svg>
              <strong class="sticker-banner-title">CALIBRATION PASSED</strong>
            </div>
            <span class="badge bg-white text-success fw-bold iso-badge flex-shrink-0 ms-2">
              ISO 9001:2026
            </span>
          </div>

          {{-- Sticker Content Grid --}}
          <div class="sticker-content-body">
            <div class="row align-items-center g-2 g-md-3 m-0 sticker-grid-row">
              
              {{-- Left Column: Equipment Details --}}
              <div class="col-7 col-sm-8 p-0 pe-1.5 pe-sm-2 sticker-info-col">
                <table class="table table-borderless table-sm mb-0 sticker-table">
                  <tbody>
                    <tr>
                      <td class="stk-label">รหัสเครื่อง (ID):</td>
                      <td class="stk-value"><strong class="font-monospace stk-id-text" id="stk_equipment_id">EQ-QC-001</strong></td>
                    </tr>
                    <tr>
                      <td class="stk-label">ชื่อเครื่องมือ:</td>
                      <td class="stk-value stk-name-text" id="stk_equipment_name">Vernier Caliper 0-150mm</td>
                    </tr>
                    <tr>
                      <td class="stk-label">Serial No:</td>
                      <td class="stk-value font-monospace stk-sn-text" id="stk_serial_number">SN-7849120</td>
                    </tr>
                    <tr>
                      <td class="stk-label">วันที่สอบเทียบ:</td>
                      <td class="stk-value stk-date-text" id="stk_cal_date">15 พ.ย. 2025</td>
                    </tr>
                    <tr>
                      <td class="stk-label text-danger stk-due-label">หมดอายุ (Due):</td>
                      <td class="stk-value"><strong class="text-danger fw-bold stk-due-text" id="stk_due_date">15 พ.ย. 2026</strong></td>
                    </tr>
                    <tr>
                      <td class="stk-label">ผู้สอบเทียบ:</td>
                      <td class="stk-value stk-calby-text" id="stk_cal_by">สถาบันมาตรวิทยา (NIMT)</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              {{-- Right Column: QR Code Box --}}
              <div class="col-5 col-sm-4 text-center border-start p-0 ps-1.5 ps-sm-3 sticker-qr-col">
                <div class="sticker-qr-wrapper p-1 bg-white border rounded d-inline-block shadow-xs mb-1">
                  <img id="stk_qr_img" crossorigin="anonymous" src="" alt="QR Code" class="sticker-qr-img img-fluid">
                </div>
                <div class="fw-bold sticker-qr-subtext">
                  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="sticker-qr-scan-icon" style="width: 15px !important; height: 15px !important; min-width: 15px !important; max-width: 15px !important; display: inline-block; vertical-align: -2px;">
                    <path d="M4 7V4h3"></path>
                    <path d="M20 7V4h-3"></path>
                    <path d="M4 17v3h3"></path>
                    <path d="M20 17v3h-3"></path>
                  </svg> <span class="d-inline">สแกนแจ้งซ่อม<br class="d-none d-sm-inline"> หรือดูประวัติ</span>
                </div>
              </div>

            </div>
          </div>

          {{-- Sticker Footer --}}
          <div class="bg-light border-top d-flex justify-content-between align-items-center sticker-footer-bar">
            <div class="sticker-footer-dept text-truncate me-2">
              <span>แผนก: </span><strong class="text-dark fw-bold" id="stk_department">QC Production</strong>
            </div>
            <span class="fw-bold sticker-footer-brand flex-shrink-0">QMES Intranet</span>
          </div>

        </div>

        {{-- Direct URL info --}}
        <div class="mt-2.5 p-2 px-3 rounded-3 bg-white border text-center sticker-url-box">
          <div class="text-muted mb-0.5 sticker-url-label">ลิงก์ตรงเมื่อพนักงานใช้มือถือสแกน QR Code:</div>
          <code class="text-primary fw-medium sticker-url-code" id="stk_scan_url">-</code>
        </div>

      </div>

      {{-- Modal Footer: ปรับปุ่มให้ใช้งานง่าย สวยงาม ไม่ทับหรือล้นขอบจอทุกขนาด --}}
      <div class="modal-footer bg-white border-top sticker-modal-footer">
        <div class="w-100 d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2">
          <button type="button" class="btn btn-outline-secondary order-last order-md-first sticker-footer-btn" data-bs-dismiss="modal">
            <i class="ti tabler-x me-1"></i> ปิด
          </button>
          <div class="d-flex flex-wrap align-items-center gap-2 sticker-action-btns">
            <a href="javascript:void(0)" id="btnSimulateScan" target="_blank" class="btn btn-outline-warning sticker-footer-btn flex-grow-1 flex-md-grow-0" title="ทดสอบเสมือนสแกนเพื่อแจ้งซ่อม">
              <i class="ti tabler-scan me-1"></i> ทดสอบสแกนแจ้งซ่อม
            </a>
            <button type="button" class="btn btn-info text-white sticker-footer-btn flex-grow-1 flex-md-grow-0" onclick="downloadQRCodeImage()">
              <i class="ti tabler-download me-1"></i> ดาวน์โหลด QR Code (PNG)
            </button>
            <button type="button" class="btn btn-success shadow-sm fw-bold sticker-footer-btn flex-grow-1 flex-md-grow-0" onclick="printCalibrationSticker()">
              <i class="ti tabler-printer me-1"></i> พิมพ์สติกเกอร์ (Print)
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

{{-- CSS สำหรับ Responsive รองรับ มือถือ, iPad, โน้ตบุ๊ก, จอคอมพิวเตอร์ และการสั่งพิมพ์เฉพาะสติกเกอร์ขนาดจริง --}}
<style>
/* ==========================================================================
   Responsive Calibration Sticker Modal Styles
   รองรับ: มือถือ (<576px), แท็บเล็ต/iPad (576px-991px), โน้ตบุ๊ก (992px-1366px), จอคอมพิวเตอร์ PC (>=1400px)
   ========================================================================== */

/* Modal Dialog & Content */
.modal-calibration-sticker-dialog {
  max-width: 720px;
  margin: 1.75rem auto;
  transition: all 0.25s ease-in-out;
}
.sticker-modal-content {
  border-radius: 18px;
  overflow: hidden;
  background: #ffffff;
}

/* Modal Header */
.sticker-modal-header {
  padding: 1.15rem 1.5rem !important;
}
.sticker-header-icon {
  width: 42px;
  height: 42px;
  font-size: 1.25rem;
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
}
.sticker-title {
  font-size: 1.15rem;
  line-height: 1.35;
}
.sticker-subtitle {
  font-size: 0.84rem;
  line-height: 1.3;
}

/* Modal Body */
.sticker-modal-body {
  padding: 1.5rem !important;
}

/* Sticker Card Base (Standard Ratio 80x50mm preview) */
#calibrationStickerPrintArea {
  width: 100%;
  max-width: 620px;
  background: #ffffff;
  border: 2.5px solid #059669;
  border-radius: 14px;
  overflow: hidden;
  font-family: 'Segoe UI', Tahoma, sans-serif;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
  transition: all 0.2s ease;
}

/* Sticker Top Banner */
.sticker-header-banner {
  padding: 14px 24px !important;
  background: linear-gradient(135deg, #059669 0%, #047857 100%);
  background-color: #059669 !important;
  -webkit-print-color-adjust: exact !important;
  print-color-adjust: exact !important;
}
.sticker-shield-icon {
  width: 24px;
  height: 24px;
}
.sticker-banner-title {
  font-size: 1.28rem;
  letter-spacing: 0.8px;
  font-weight: 900;
}
.iso-badge {
  font-size: 0.95rem;
  font-weight: 800;
  padding: 5px 14px;
  border-radius: 8px;
  background-color: #ffffff !important;
  color: #059669 !important;
  -webkit-print-color-adjust: exact !important;
  print-color-adjust: exact !important;
}

/* Sticker Body Content - ขยายช่องว่างแนวตั้งให้กว้างโปร่งสวยงาม */
.sticker-content-body {
  padding: 22px 24px !important;
}
.sticker-table {
  line-height: 1.75;
}
.stk-label {
  padding: 0 0 10px 0 !important;
  font-weight: 700;
  width: 135px;
  min-width: 135px;
  white-space: nowrap;
  font-size: 1.05rem;
  color: #334155;
  vertical-align: top;
}
.stk-value {
  padding: 0 0 10px 0 !important;
  color: #1e293b;
  font-weight: 600;
  font-size: 1.05rem;
  word-break: break-word;
  vertical-align: top;
}
.stk-id-text {
  font-size: 1.45rem;
  font-weight: 900;
  color: #1d4ed8 !important;
  letter-spacing: 0.5px;
}
.stk-name-text {
  font-size: 1.15rem;
  font-weight: 700;
  color: #0f172a !important;
  line-height: 1.4;
}
.stk-sn-text, .stk-date-text, .stk-calby-text {
  font-size: 1.05rem;
}
.stk-due-label {
  color: #dc2626 !important;
  font-size: 1.08rem;
}
.stk-due-text {
  font-size: 1.35rem;
  font-weight: 900;
  color: #dc2626 !important;
  letter-spacing: 0.3px;
}

/* QR Code Section - ขยายให้สอดคล้องกับความสูงของข้อมูล */
.sticker-qr-wrapper {
  border: 1.5px solid #cbd5e1 !important;
  background-color: #ffffff !important;
  padding: 5px !important;
  border-radius: 10px !important;
  margin-bottom: 6px !important;
}
.sticker-qr-img {
  width: 135px;
  height: 135px;
  display: block;
  object-fit: contain;
  margin: 0 auto;
}
.sticker-qr-subtext {
  font-size: 0.88rem;
  line-height: 1.35;
  color: #334155;
  margin-top: 6px;
}
.sticker-qr-scan-icon {
  width: 15px;
  height: 15px;
  vertical-align: -2px;
}

/* Sticker Footer Bar */
.sticker-footer-bar {
  padding: 12px 24px !important;
  font-size: 0.95rem;
  color: #475569;
  background-color: #f8fafc !important;
  -webkit-print-color-adjust: exact !important;
  print-color-adjust: exact !important;
}

/* Direct URL Box */
.sticker-url-box {
  background-color: #ffffff;
}
.sticker-url-label {
  font-size: 0.78rem;
}
.sticker-url-code {
  word-break: break-all;
  font-size: 0.82rem;
  user-select: all;
}

/* Modal Footer Buttons */
.sticker-modal-footer {
  padding: 0.85rem 1.5rem !important;
}
.sticker-footer-btn {
  font-size: 0.88rem;
  padding: 0.45rem 0.9rem;
  border-radius: 8px;
}

/* ==========================================================================
   Breakpoints: Tablet & iPad (576px - 991px)
   ========================================================================== */
@media (min-width: 576px) and (max-width: 991.98px) {
  .modal-calibration-sticker-dialog {
    max-width: 640px;
    margin: 1.25rem auto;
    width: calc(100% - 2rem);
  }
  .sticker-modal-body {
    padding: 1.15rem !important;
  }
  .sticker-content-body {
    padding: 14px 18px !important;
  }
  .stk-label {
    width: 110px;
    min-width: 110px;
    font-size: 0.92rem;
  }
  .stk-value {
    font-size: 0.92rem;
  }
  .stk-id-text {
    font-size: 1.2rem;
  }
  .stk-due-text {
    font-size: 1.12rem;
  }
  .sticker-qr-img {
    width: 105px;
    height: 105px;
  }
}

/* ==========================================================================
   Breakpoints: Mobile Phones (< 576px)
   ========================================================================== */
@media (max-width: 575.98px) {
  .modal-calibration-sticker-dialog {
    max-width: 100%;
    margin: 0.45rem;
    width: calc(100% - 0.9rem);
  }
  .sticker-modal-content {
    border-radius: 14px;
  }
  .sticker-modal-header {
    padding: 0.75rem 0.85rem !important;
  }
  .sticker-header-icon {
    width: 34px;
    height: 34px;
    font-size: 1rem;
  }
  .sticker-title {
    font-size: 0.95rem;
  }
  .sticker-subtitle {
    font-size: 0.72rem;
  }
  .sticker-modal-body {
    padding: 0.55rem !important;
  }
  #calibrationStickerPrintArea {
    border-width: 2px;
    border-radius: 10px;
  }
  .sticker-header-banner {
    padding: 7px 10px !important;
  }
  .sticker-shield-icon {
    width: 17px;
    height: 17px;
  }
  .sticker-banner-title {
    font-size: 0.88rem;
    letter-spacing: 0.3px;
  }
  .iso-badge {
    font-size: 0.7rem;
    padding: 2.5px 7px;
    border-radius: 6px;
  }
  .sticker-content-body {
    padding: 8px 10px !important;
  }
  .sticker-table {
    line-height: 1.36;
  }
  .stk-label {
    width: 78px;
    min-width: 78px;
    font-size: 0.74rem;
    padding-bottom: 3.5px !important;
  }
  .stk-value {
    font-size: 0.75rem;
    padding-bottom: 3.5px !important;
  }
  .stk-id-text {
    font-size: 0.95rem;
    letter-spacing: 0.2px;
  }
  .stk-name-text {
    font-size: 0.75rem;
    line-height: 1.3;
  }
  .stk-sn-text, .stk-date-text, .stk-calby-text {
    font-size: 0.74rem;
  }
  .stk-due-label {
    font-size: 0.75rem;
  }
  .stk-due-text {
    font-size: 0.88rem;
    letter-spacing: 0.2px;
  }
  .sticker-qr-wrapper {
    padding: 3px !important;
  }
  .sticker-qr-img {
    width: 78px;
    height: 78px;
  }
  .sticker-qr-subtext {
    font-size: 0.68rem;
    line-height: 1.22;
    margin-top: 2px;
  }
  .sticker-qr-scan-icon {
    width: 13px;
    height: 13px;
    vertical-align: -1px;
  }
  .sticker-footer-bar {
    padding: 6px 10px !important;
    font-size: 0.72rem;
  }
  .sticker-footer-dept strong {
    font-size: 0.74rem !important;
  }
  .sticker-footer-brand {
    font-size: 0.72rem !important;
  }
  .sticker-url-box {
    padding: 6px 8px !important;
    margin-top: 0.5rem !important;
  }
  .sticker-url-label {
    font-size: 0.68rem;
  }
  .sticker-url-code {
    font-size: 0.7rem;
  }
  .sticker-modal-footer {
    padding: 0.65rem 0.75rem !important;
  }
  .sticker-footer-btn {
    font-size: 0.8rem;
    padding: 0.45rem 0.65rem;
  }
  .sticker-action-btns {
    width: 100%;
  }
  .sticker-action-btns > * {
    flex: 1 1 calc(50% - 0.5rem);
    text-align: center;
  }
  .sticker-action-btns > a#btnSimulateScan {
    flex: 1 1 100%;
  }
}

/* Extra small mobile (< 360px เช่น iPhone SE 1st gen / Galaxy Fold front) */
@media (max-width: 359.98px) {
  .modal-calibration-sticker-dialog {
    margin: 0.25rem;
    width: calc(100% - 0.5rem);
  }
  .sticker-header-banner {
    padding: 6px 8px !important;
  }
  .sticker-banner-title {
    font-size: 0.78rem;
  }
  .iso-badge {
    font-size: 0.65rem;
    padding: 2px 5px;
  }
  .sticker-content-body {
    padding: 6px 8px !important;
  }
  .stk-label {
    width: 68px;
    min-width: 68px;
    font-size: 0.68rem;
  }
  .stk-value {
    font-size: 0.68rem;
  }
  .stk-id-text {
    font-size: 0.85rem;
  }
  .sticker-qr-img {
    width: 66px;
    height: 66px;
  }
  .sticker-qr-subtext {
    font-size: 0.6rem;
  }
}

/* ==========================================================================
   Notebook & Low-Height Screens (1366x768 / Mobile Landscape)
   ========================================================================== */
@media (max-height: 720px) {
  .modal-calibration-sticker-dialog {
    margin: 0.5rem auto !important;
  }
  .sticker-modal-header {
    padding: 0.65rem 1rem !important;
  }
  .sticker-modal-body {
    padding: 0.75rem !important;
  }
  .sticker-content-body {
    padding: 10px 16px !important;
  }
  .stk-label, .stk-value {
    padding-bottom: 3px !important;
  }
  .sticker-modal-footer {
    padding: 0.5rem 1rem !important;
  }
}

/* ==========================================================================
   Print Styles (Always 100% standard 620px physical label size)
   ========================================================================== */
@media print {
  body * {
    visibility: hidden;
  }
  #calibrationStickerPrintArea, #calibrationStickerPrintArea * {
    visibility: visible !important;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
    color-adjust: exact !important;
  }
  #calibrationStickerPrintArea {
    position: fixed;
    left: 50%;
    top: 30px;
    transform: translateX(-50%);
    width: 620px !important;
    max-width: 620px !important;
    background: #ffffff !important;
    border: 3px solid #059669 !important;
    border-radius: 14px !important;
    overflow: hidden !important;
    box-shadow: none !important;
  }
  .sticker-header-banner {
    padding: 14px 24px !important;
    background: #059669 !important;
    background-color: #059669 !important;
    color: #ffffff !important;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
  }
  .sticker-shield-icon {
    width: 24px !important;
    height: 24px !important;
    min-width: 24px !important;
    max-width: 24px !important;
    display: inline-block !important;
    vertical-align: middle !important;
    flex-shrink: 0 !important;
  }
  .sticker-banner-title {
    font-size: 1.28rem !important;
    font-weight: 900 !important;
    color: #ffffff !important;
    white-space: nowrap !important;
  }
  .iso-badge {
    background-color: #ffffff !important;
    color: #059669 !important;
    font-size: 0.95rem !important;
    padding: 5px 14px !important;
    border-radius: 8px !important;
    white-space: nowrap !important;
  }
  .sticker-content-body {
    padding: 22px 24px !important;
  }
  .sticker-grid-row {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
  }
  .sticker-info-col {
    width: 65% !important;
    flex: 0 0 65% !important;
    max-width: 65% !important;
  }
  .sticker-qr-col {
    width: 35% !important;
    flex: 0 0 35% !important;
    max-width: 35% !important;
    text-align: center !important;
    border-left: 1.5px solid #e2e8f0 !important;
  }
  .sticker-table {
    line-height: 1.75 !important;
  }
  .stk-label {
    width: 135px !important;
    min-width: 135px !important;
    font-size: 1.05rem !important;
    padding-bottom: 10px !important;
  }
  .stk-value {
    font-size: 1.05rem !important;
    padding-bottom: 10px !important;
  }
  .stk-id-text {
    font-size: 1.45rem !important;
  }
  .stk-name-text {
    font-size: 1.15rem !important;
    line-height: 1.4 !important;
  }
  .stk-sn-text, .stk-date-text, .stk-calby-text {
    font-size: 1.05rem !important;
  }
  .stk-due-label, .stk-due-text {
    font-size: 1.35rem !important;
  }
  .sticker-qr-wrapper {
    padding: 5px !important;
    border-radius: 10px !important;
    margin-bottom: 6px !important;
  }
  .sticker-qr-img {
    width: 135px !important;
    height: 135px !important;
    display: block !important;
    margin: 0 auto !important;
  }
  .sticker-qr-subtext {
    font-size: 0.88rem !important;
    margin-top: 6px !important;
  }
  .sticker-qr-scan-icon {
    width: 15px !important;
    height: 15px !important;
    min-width: 15px !important;
    max-width: 15px !important;
    display: inline-block !important;
    vertical-align: -2px !important;
  }
  .sticker-footer-bar {
    padding: 12px 24px !important;
    background-color: #f8fafc !important;
    border-top: 1px solid #e2e8f0 !important;
    font-size: 0.95rem !important;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
  }
}
</style>

<script>
let currentStickerData = {};

/**
 * เปิด Modal สติกเกอร์สอบเทียบและสร้าง QR Code
 */
function openCalibrationStickerModal(data) {
  if (typeof data === 'string') {
    try { data = JSON.parse(data); } catch(e) { data = { equipment_id: data }; }
  }
  currentStickerData = data;

  const eqId = data.equipment_id || 'EQ-QC-001';
  const eqName = data.equipment_name || '-';
  const sn = data.serial_number || '-';
  const dept = data.department || '-';
  const calDate = data.approved_at ? new Date(data.approved_at).toLocaleDateString('th-TH', { day: 'numeric', month: 'short', year: 'numeric' }) : (data.cal_date || '15 พ.ย. 2025');
  const dueDate = data.due_date || '15 พ.ย. 2026';
  const calBy = data.approved_by || data.cal_by || 'สถาบันมาตรวิทยา / QA Lab';

  document.getElementById('stk_equipment_id').textContent = eqId;
  document.getElementById('stk_equipment_name').textContent = eqName;
  document.getElementById('stk_serial_number').textContent = sn;
  document.getElementById('stk_department').textContent = dept;
  document.getElementById('stk_cal_date').textContent = calDate;
  document.getElementById('stk_due_date').textContent = dueDate;
  document.getElementById('stk_cal_by').textContent = calBy;

  // สร้าง QR Code URL ให้สแกนแล้วเด้งไปหน้าแจ้งซ่อมทันที
  const baseUrl = window.location.origin + window.location.pathname.replace(/\/calibration.*$/, '');
  const scanTargetUrl = baseUrl + '/?scan=' + encodeURIComponent(eqId);
  document.getElementById('stk_scan_url').textContent = scanTargetUrl;

  const btnSim = document.getElementById('btnSimulateScan');
  if (btnSim) btnSim.href = scanTargetUrl;

  // ใช้ QR Code Generator Service API ฟรีที่ปลอดภัยและรองรับทุกอุปกรณ์
  const qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&margin=4&data=' + encodeURIComponent(scanTargetUrl);
  const qrImg = document.getElementById('stk_qr_img');
  qrImg.src = qrApiUrl;

  const modal = new bootstrap.Modal(document.getElementById('modalCalibrationSticker'));
  modal.show();
}

/**
 * ดาวน์โหลดรูปภาพ QR Code (ดาวน์โหลดลงเครื่องทันที ไม่เปิดแท็บใหม่)
 */
async function downloadQRCodeImage() {
  const qrImg = document.getElementById('stk_qr_img');
  if (!qrImg || !qrImg.src) return;

  const fileName = (currentStickerData.equipment_id || 'QRCode') + '_QR.png';

  try {
    // 1. ดึงไฟล์รูปภาพเป็น Blob เพื่อให้เป็น Same-Origin URL เบราว์เซอร์จะดาวน์โหลดลงเครื่องทันที
    const response = await fetch(qrImg.src);
    if (!response.ok) throw new Error('Network response was not ok');
    const blob = await response.blob();
    const blobUrl = URL.createObjectURL(blob);

    const link = document.createElement('a');
    link.href = blobUrl;
    link.download = fileName;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    setTimeout(() => URL.revokeObjectURL(blobUrl), 2000);
  } catch (error) {
    // 2. Fallback ด้วย HTML5 Canvas กรณี fetch ติดขัด
    try {
      const canvas = document.createElement('canvas');
      canvas.width = qrImg.naturalWidth || 250;
      canvas.height = qrImg.naturalHeight || 250;
      const ctx = canvas.getContext('2d');
      ctx.drawImage(qrImg, 0, 0);
      const dataUrl = canvas.toDataURL('image/png');

      const link = document.createElement('a');
      link.href = dataUrl;
      link.download = fileName;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    } catch (e) {
      // 3. Fallback สุดท้าย
      const link = document.createElement('a');
      link.href = qrImg.src;
      link.download = fileName;
      link.target = '_blank';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }
  }
}

/**
 * สั่งพิมพ์เฉพาะสติกเกอร์ (ตรงตามขนาดและดีไซน์รูปที่ 2 แบบ 100%)
 */
function printCalibrationSticker() {
  const stickerArea = document.getElementById('calibrationStickerPrintArea');
  if (!stickerArea) return;

  const printWindow = window.open('', '', 'width=750,height=550');
  printWindow.document.write(`
    <!DOCTYPE html>
    <html lang="th">
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>พิมพ์สติกเกอร์สอบเทียบ - ${currentStickerData.equipment_id || ''}</title>
        <style>
          @page {
            size: auto;
            margin: 10mm;
          }
          * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
            box-sizing: border-box !important;
          }
          body {
            margin: 0;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: flex-start;
          }
          #labelWrapper {
            width: 620px;
            margin: 15px auto;
          }
          #calibrationStickerPrintArea {
            width: 620px !important;
            max-width: 620px !important;
            background: #ffffff !important;
            border: 2.5px solid #059669 !important;
            border-radius: 12px !important;
            overflow: hidden !important;
            box-shadow: none !important;
            box-sizing: border-box !important;
          }
          .sticker-header-banner {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 14px 24px !important;
            background-color: #059669 !important;
            color: #ffffff !important;
            box-sizing: border-box !important;
          }
          .sticker-header-banner > div {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
          }
          .sticker-shield-icon {
            width: 24px !important;
            height: 24px !important;
            min-width: 24px !important;
            max-width: 24px !important;
            display: inline-block !important;
            vertical-align: middle !important;
            stroke: #ffffff !important;
            flex-shrink: 0 !important;
          }
          .sticker-banner-title {
            font-size: 1.28rem !important;
            font-weight: 900 !important;
            color: #ffffff !important;
            letter-spacing: 0.8px !important;
            white-space: nowrap !important;
            margin: 0 !important;
          }
          .iso-badge {
            background-color: #ffffff !important;
            color: #059669 !important;
            font-size: 0.95rem !important;
            font-weight: 800 !important;
            padding: 5px 14px !important;
            border-radius: 8px !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
          }
          .sticker-content-body {
            padding: 22px 24px !important;
            box-sizing: border-box !important;
          }
          .sticker-grid-row {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            margin: 0 !important;
          }
          .sticker-info-col {
            width: 65% !important;
            flex: 0 0 65% !important;
            max-width: 65% !important;
            padding: 0 !important;
            padding-right: 14px !important;
            box-sizing: border-box !important;
          }
          .sticker-qr-col {
            width: 35% !important;
            flex: 0 0 35% !important;
            max-width: 35% !important;
            text-align: center !important;
            border-left: 1.5px solid #e2e8f0 !important;
            padding: 0 !important;
            padding-left: 14px !important;
            box-sizing: border-box !important;
          }
          .sticker-table {
            width: 100% !important;
            border-collapse: collapse !important;
            border: none !important;
            margin: 0 !important;
            line-height: 1.75 !important;
          }
          .stk-label {
            width: 135px !important;
            min-width: 135px !important;
            font-size: 1.05rem !important;
            font-weight: 700 !important;
            color: #334155 !important;
            padding: 0 0 10px 0 !important;
            white-space: nowrap !important;
            border: none !important;
            vertical-align: top !important;
            text-align: left !important;
          }
          .stk-value {
            font-size: 1.05rem !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            padding: 0 0 10px 0 !important;
            word-break: break-word !important;
            border: none !important;
            vertical-align: top !important;
            text-align: left !important;
          }
          .stk-id-text {
            font-size: 1.45rem !important;
            font-weight: 900 !important;
            color: #1d4ed8 !important;
            letter-spacing: 0.5px !important;
            font-family: monospace !important;
          }
          .stk-name-text {
            font-size: 1.15rem !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            line-height: 1.4 !important;
          }
          .stk-sn-text, .stk-date-text, .stk-calby-text {
            font-size: 1.05rem !important;
          }
          .stk-due-label {
            color: #dc2626 !important;
            font-weight: 700 !important;
            font-size: 1.08rem !important;
          }
          .stk-due-text {
            font-size: 1.35rem !important;
            font-weight: 900 !important;
            color: #dc2626 !important;
            letter-spacing: 0.3px !important;
          }
          .sticker-qr-wrapper {
            display: inline-block !important;
            padding: 5px !important;
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 10px !important;
            margin-bottom: 6px !important;
          }
          .sticker-qr-img {
            width: 135px !important;
            height: 135px !important;
            display: block !important;
            object-fit: contain !important;
            margin: 0 auto !important;
          }
          .sticker-qr-subtext {
            font-size: 0.88rem !important;
            font-weight: 700 !important;
            color: #334155 !important;
            line-height: 1.35 !important;
            margin: 0 !important;
            margin-top: 6px !important;
          }
          .sticker-qr-scan-icon {
            width: 15px !important;
            height: 15px !important;
            min-width: 15px !important;
            max-width: 15px !important;
            display: inline-block !important;
            vertical-align: -2px !important;
            stroke: #334155 !important;
          }
          .sticker-footer-bar {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 12px 24px !important;
            background-color: #f8fafc !important;
            border-top: 1px solid #e2e8f0 !important;
            font-size: 0.95rem !important;
            color: #475569 !important;
            box-sizing: border-box !important;
          }
          .sticker-footer-dept {
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
          }
          .sticker-footer-dept strong {
            color: #0f172a !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
          }
          .sticker-footer-brand {
            font-weight: 700 !important;
            color: #475569 !important;
            white-space: nowrap !important;
          }
        </style>
      </head>
      <body>
        <div id="labelWrapper">
          ${stickerArea.outerHTML}
        </div>
        <script>
          function doPrint() {
            var qr = document.getElementById('stk_qr_img');
            if (qr && !qr.complete) {
              qr.onload = function() {
                setTimeout(function() { window.focus(); window.print(); window.close(); }, 250);
              };
              qr.onerror = function() {
                setTimeout(function() { window.focus(); window.print(); window.close(); }, 250);
              };
            } else {
              setTimeout(function() { window.focus(); window.print(); window.close(); }, 350);
            }
          }
          if (document.readyState === 'complete') {
            doPrint();
          } else {
            window.addEventListener('load', doPrint);
          }
        <\/script>
      </body>
    </html>
  `);
  printWindow.document.close();
}
</script>
