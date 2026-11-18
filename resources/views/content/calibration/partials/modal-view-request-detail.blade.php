{{--
    resources/views/content/calibration/partials/modal-view-request-detail.blade.php
    Modal สำหรับดูรายละเอียดคำขอ (Read-Only Detail Modal)
    - ไม่มีปุ่มกากบาทมุมบนขวาตามมาตรฐานของระบบ
    - แสดงข้อมูลเครื่องมือวัด ผู้ยื่น และประวัติคำขอครบถ้วน
--}}

<div class="modal fade" id="modalViewRequestDetail" tabindex="-1" aria-labelledby="modalViewRequestDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
      
      {{-- Modal Header --}}
      <div class="modal-header text-white px-4 py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #052659 0%, #112A46 100%); border-bottom: 3px solid #f59e0b;">
        <div class="d-flex align-items-center gap-3">
          <div class="d-flex align-items-center justify-content-center text-white rounded-3 p-2 flex-shrink-0" style="background: rgba(255, 255, 255, 0.15); width: 44px; height: 44px;">
            <i class="ti tabler-file-description fs-3 text-warning"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-white mb-0" id="modalViewRequestDetailLabel" style="font-size: 1.15rem;">
              รายละเอียดคำขอ (Request Information Details)
            </h5>
            <small class="text-white-50">
              เลขที่คำขอ: <strong id="vr_req_no" class="text-warning font-monospace fs-6">REQ-XXXX</strong>
            </small>
          </div>
        </div>
        <div>
          <a href="#" id="btnOpenFullEquipmentPageHeader" class="btn btn-sm btn-warning text-dark fw-bold d-inline-flex align-items-center gap-1 shadow-sm">
            <i class="ti tabler-external-link"></i> เปิดหน้าเต็ม
          </a>
        </div>
      </div>

      {{-- Modal Body --}}
      <div class="modal-body p-4 bg-light" style="max-height: calc(85vh - 120px); overflow-y: auto;">
        
        {{-- Status & Meta Overview Card --}}
        <div class="card border-0 shadow-xs rounded-3 p-3 mb-3 bg-white">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span id="vr_type_badge" class="badge bg-label-primary px-3 py-1.5" style="font-size: 0.8rem;">ขอขึ้นทะเบียน (QF-QA-02)</span>
              <span id="vr_status_badge" class="badge bg-warning text-dark px-3 py-1.5" style="font-size: 0.8rem;">รอผู้ควบคุมอนุมัติ</span>
            </div>
            <div class="small text-muted">
              <i class="ti tabler-calendar text-warning me-1"></i>วันที่ยื่นคำขอ: <span id="vr_created_at" class="fw-semibold text-dark">-</span>
            </div>
          </div>
        </div>

        {{-- Reason / Alert Box if present --}}
        <div id="vr_reason_box" class="alert alert-warning py-2 px-3 mb-3 d-none rounded-3">
          <div class="fw-bold small mb-1" id="vr_reason_label">หมายเหตุ / อาการชำรุด:</div>
          <div class="small text-dark" id="vr_reason_content">-</div>
        </div>

        {{-- Equipment Details Card --}}
        <div class="card border-0 shadow-xs rounded-3 p-4 bg-white mb-3">
          <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center gap-2" style="font-size: 0.95rem;">
            <i class="ti tabler-tool text-primary"></i> ข้อมูลเครื่องมือวัด (Equipment Specification)
          </h6>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="text-muted small">ชื่อเครื่องมือวัด:</div>
              <div class="fw-bold text-dark fs-6" id="vr_tool_name">-</div>
            </div>
            <div class="col-md-6">
              <div class="text-muted small">รหัสเครื่องมือ (Control No.):</div>
              <div class="font-monospace fw-bold text-primary fs-6" id="vr_equipment_id">-</div>
            </div>
            <div class="col-md-4">
              <div class="text-muted small">ยี่ห้อ / รุ่น (Brand / Model):</div>
              <div class="fw-semibold text-dark" id="vr_brand">-</div>
            </div>
            <div class="col-md-4">
              <div class="text-muted small">Serial Number (S/N):</div>
              <div class="font-monospace fw-semibold text-dark" id="vr_serial_no">-</div>
            </div>
            <div class="col-md-4">
              <div class="text-muted small">หมวดหมู่เครื่องมือ:</div>
              <div class="fw-semibold text-dark" id="vr_category">-</div>
            </div>
            <div class="col-md-6">
              <div class="text-muted small">ย่านการวัด (Measurement Range):</div>
              <div class="fw-semibold text-dark" id="vr_range">-</div>
            </div>
            <div class="col-md-6">
              <div class="text-muted small">ค่าความคลาดเคลื่อนที่ยอมรับได้ (Tolerance):</div>
              <div class="fw-semibold text-dark" id="vr_tolerance">-</div>
            </div>
            <div class="col-md-6">
              <div class="text-muted small">ความถี่ในการสอบเทียบ:</div>
              <div class="fw-semibold text-dark" id="vr_frequency">-</div>
            </div>
            <div class="col-md-6">
              <div class="text-muted small">สถานที่สอบเทียบ:</div>
              <div class="fw-semibold text-dark" id="vr_location">-</div>
            </div>
          </div>
        </div>

        {{-- Requester & Attachment Card --}}
        <div class="card border-0 shadow-xs rounded-3 p-4 bg-white">
          <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center gap-2" style="font-size: 0.95rem;">
            <i class="ti tabler-user text-primary"></i> ข้อมูลผู้ยื่นคำขอและเอกสารแนบ (Requester &amp; Attachment)
          </h6>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="text-muted small">ผู้ยื่นคำขอ:</div>
              <div class="fw-bold text-dark" id="vr_requested_by">-</div>
            </div>
            <div class="col-md-6">
              <div class="text-muted small">แผนก / ฝ่าย:</div>
              <div class="fw-semibold text-dark" id="vr_department">-</div>
            </div>
            <div class="col-12">
              <div class="text-muted small mb-1">ไฟล์แนบ / รูปภาพประกอบ:</div>
              <div id="vr_attachment_box">
                <span class="text-muted small">- ไม่มีไฟล์แนบ -</span>
              </div>
            </div>
          </div>
        </div>

      </div>

      {{-- Modal Footer --}}
      <div class="modal-footer bg-light px-4 py-3 border-top d-flex justify-content-between align-items-center">
        <a href="#" id="btnOpenFullEquipmentPage" class="btn btn-outline-primary d-inline-flex align-items-center gap-1.5 shadow-xs">
          <i class="ti tabler-external-link"></i> เปิดหน้าดูรายละเอียดแบบเต็ม (Full Page)
        </a>
        <button type="button" class="btn btn-secondary px-4 shadow-sm" data-bs-dismiss="modal">
          ปิดหน้าต่าง
        </button>
      </div>

    </div>
  </div>
</div>
