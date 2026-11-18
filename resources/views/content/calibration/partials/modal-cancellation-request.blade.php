{{--
    resources/views/content/calibration/partials/modal-cancellation-request.blade.php

    Bootstrap 5 Modal: แบบฟอร์มขออนุมัติยกเลิกใช้งาน / ปลดระวางเครื่องมือวัด (Calibration Cancellation & Scrap Request)
    สำหรับผู้ใช้งานทั่วไปในหน้า Front End / Portal
--}}

<div class="modal fade" id="modalFrontCancellationRequest" tabindex="-1"
  aria-labelledby="modalFrontCancellationRequestLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-cancel-dialog">
    <form action="{{ route('front-calibration-store-cancellation') }}" method="POST" enctype="multipart/form-data"
      id="formFrontCancellationRequest" class="modal-content border-0 shadow-lg modal-cancel-content">
      @csrf

      {{-- Header --}}
      <div class="modal-header-custom bg-white border-bottom pb-3">
        <div class="d-flex align-items-start justify-content-between w-100">
          <div class="d-flex align-items-center gap-2 gap-sm-3">
            <div class="d-flex align-items-center justify-content-center text-white flex-shrink-0 modal-header-icon"
              style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); border-radius: 12px; box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);">
              <i class="ti tabler-trash-x"></i>
            </div>
            <div>
              <div class="d-flex align-items-center gap-1.5 gap-sm-2 mb-1 flex-wrap">
                <span class="badge"
                  style="background-color: #fef2f2; color: #dc2626; font-weight: 600; font-size: 0.74rem; border-radius: 20px; padding: 0.25rem 0.75rem; border: 1px solid #fecaca;">ระบบเครื่องมือวัด
                  (Calibration)</span>
                <span class="badge"
                  style="background-color: #fee2e2; color: #991b1b; font-weight: 600; font-size: 0.74rem; border-radius: 20px; padding: 0.25rem 0.75rem;">ปลดระวาง
                  / ยกเลิกใช้งาน</span>
              </div>
              <h4 class="fw-bold text-dark mb-0 modal-header-title" id="modalFrontCancellationRequestLabel">
                แบบฟอร์มขออนุมัติยกเลิกใช้งานเครื่องมือวัด (Scrap Request)
              </h4>
            </div>
          </div>
          <button type="button" class="btn-close ms-2 flex-shrink-0" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>

      {{-- Body --}}
      <div class="modal-body-custom"
        style="flex: 1 1 auto; overflow-y: auto; max-height: calc(90vh - 165px); background: #ffffff;">


        {{-- Info Alert --}}
        <div class="p-3 mb-4 rounded-3 d-flex align-items-start gap-2.5"
          style="background-color: #fef2f2; border: 1px solid #fecaca;">
          <i class="ti tabler-alert-triangle text-danger fs-4 mt-0.5 flex-shrink-0"></i>
          <div class="text-dark small" style="font-size: 0.83rem; line-height: 1.55;">
            คำขอยกเลิกใช้งานหรือปลดระวาง จะถูกส่งไปยัง <strong>ศูนย์อนุมัติคำขอ (กลุ่มที่ 3:
              รายการขออนุมัติยกเลิกใช้งาน)</strong> เพื่อให้เจ้าหน้าที่ควบคุมพิจารณาตัดจำหน่ายออกจากทะเบียน
            และย้ายเข้าสู่แฟ้มประวัติยกเลิก
          </div>
        </div>

        <div class="row g-3">
          {{-- 1. equipment_id with autocomplete list --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              รหัสเครื่องมือวัดที่ต้องการยกเลิก <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control font-monospace fw-bold" name="equipment_id"
              id="cancel_equipment_id" list="equipmentCancelListOptions" placeholder="เช่น EQ-QC-014, EQ-QC-032"
              required onchange="autoFillCancelEquipmentInfo(this.value)">
            <datalist id="equipmentCancelListOptions">
              <option value="EQ-QC-014">Micrometer 0-25mm (Tooling Dept - แกนคด ชำรุด)</option>
              <option value="EQ-QC-032">Pin Gauge Set 1-10mm (QC Production)</option>
              <option value="EQ-QC-088">Dial Indicator 0-10mm (QA Lab)</option>
              <option value="EQ-QC-001">Vernier Caliper 0-150mm (QC Production)</option>
              <option value="KW-CAL-089">Digital Multimeter Fluke 179 (Electrical)</option>
              <option value="ICM-29">Digital Caliper 150mm Mitutoyo (QC Production)</option>
            </datalist>
            <div class="text-muted small mt-1" style="font-size: 0.74rem;">เลือกรหัสเครื่องมือจากระบบ
              หรือพิมพ์รหัสประจำเครื่อง</div>
          </div>

          {{-- 2. equipment_name --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              ชื่อเครื่องมือวัด <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" name="equipment_name" id="cancel_equipment_name"
              placeholder="เช่น Micrometer 0-25mm" required>
          </div>

          {{-- 3. brand --}}
          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">ยี่ห้อ / รุ่น (Brand /
              Model)</label>
            <input type="text" class="form-control" name="brand" id="cancel_brand" placeholder="เช่น Mitutoyo">
          </div>

          {{-- 4. serial_number --}}
          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">Serial Number (S/N)</label>
            <input type="text" class="form-control font-monospace" name="serial_number" id="cancel_serial_number"
              placeholder="เช่น SN-MC-9081">
          </div>

          {{-- 5. department --}}
          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              แผนกที่ถือครอง / ผู้ขอยกเลิก <span class="text-danger">*</span>
            </label>
            <select class="form-select" name="department" id="cancel_department" required>
              <option value="" disabled selected>-- เลือกแผนก (รหัสและชื่อหน่วยงาน appkml_qms) --</option>
              @if (isset($qmsDepartments) && $qmsDepartments->isNotEmpty())
                @foreach ($qmsDepartments as $d)
                  <option value="{{ $d->code }}">[{{ $d->code }}] {{ $d->name }} @if (!empty($d->name_th))
                      ({{ $d->name_th }})
                    @endif
                  </option>
                @endforeach
              @else
                <option value="QC Production">QC Production</option>
                <option value="QA Lab">QA Lab</option>
                <option value="Electrical">Electrical</option>
                <option value="Maintenance">Maintenance</option>
              @endif
            </select>
          </div>

          {{-- 6. cancel_reason --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              สาเหตุหลักในการขอยกเลิกใช้งาน <span class="text-danger">*</span>
            </label>
            <select class="form-select" name="cancel_reason" required>
              <option value="" disabled selected>-- เลือกสาเหตุ --</option>
              <option value="ชำรุดเสียหายหนัก ไม่คุ้มค่าซ่อมแซม">ชำรุดเสียหายหนัก ไม่คุ้มค่าซ่อมแซม</option>
              <option value="ค่าความคลาดเคลื่อนเกินเกณฑ์ยอมรับ (ไม่สามารถ Calibrate ชดเชยได้)">
                ค่าความคลาดเคลื่อนเกินเกณฑ์ยอมรับ (ไม่สามารถ Calibrate ชดเชยได้)</option>
              <option value="ตกรุ่น เลิกผลิต ไม่มีอะไหล่ทดแทน">ตกรุ่น เลิกผลิต ไม่มีอะไหล่ทดแทน</option>
              <option value="หมดอายุการใช้งานตามเกณฑ์มาตรฐาน (End of Life)">หมดอายุการใช้งานตามเกณฑ์มาตรฐาน (End of
                Life)</option>
              <option value="สูญหายระหว่างการปฏิบัติงาน">สูญหายระหว่างการปฏิบัติงาน</option>
              <option value="อื่นๆ (ระบุในรายละเอียด)">อื่นๆ (ระบุในรายละเอียดเพิ่มเติม)</option>
            </select>
          </div>

          @php
            $currentCancelUserName = '';
            $isLoggedInCancel = false;
            if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()) {
                $currentCancelUserName = \Illuminate\Support\Facades\Auth::user()->name;
                $isLoggedInCancel = true;
            } elseif (session()->has('user_name')) {
                $currentCancelUserName = session('user_name');
                $isLoggedInCancel = true;
            } elseif (session()->has('emp_code')) {
                $foundUser = \App\Models\User::where('emp_code', session('emp_code'))->first();
                if ($foundUser) {
                    $currentCancelUserName = $foundUser->name;
                    $isLoggedInCancel = true;
                }
            }
          @endphp

          {{-- 7. requested_by --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              ชื่อผู้ขอยกเลิกใช้งาน @if ($isLoggedInCancel)
                <span class="text-primary">(ดึงจากระบบ Login)</span>
              @endif <span class="text-danger">*</span>
            </label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted"><i class="ti tabler-user"></i></span>
              <input type="text" class="form-control fw-semibold" name="requested_by" id="cancel_requested_by"
                value="{{ $currentCancelUserName }}" placeholder="ระบุชื่อ-นามสกุล ผู้ขอ" required>
            </div>
            @if ($isLoggedInCancel)
              <div class="text-muted small mt-1" style="font-size: 0.74rem;">
                ดึงชื่อจากบัญชีพนักงานที่เข้าสู่ระบบโดยอัตโนมัติ</div>
            @else
              <div class="text-muted small mt-1" style="font-size: 0.74rem;">กรุณาระบุชื่อ-นามสกุลของผู้ขอ
                หรือเข้าสู่ระบบเพื่อให้ระบบกรอกอัตโนมัติ</div>
            @endif
          </div>

          {{-- 8. reason_detail --}}
          <div class="col-12">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              รายละเอียดเพิ่มเติม / ผลการประเมินสภาพเครื่องมือ <span class="text-muted fw-normal">(Optional)</span>
            </label>
            <textarea class="form-control" name="reason_detail" rows="3"
              placeholder="ระบุสภาพปัจจุบัน เช่น แกนวัดคดงอ, สเกลหลุดหาย, หน้าจอแตก, ผลสอบเทียบล่าสุด Fail เกินค่าพิกัด ฯลฯ"
              style="border-radius: 8px;"></textarea>
          </div>

          {{-- 9. attachment_path (รองรับทั้งเลือกไฟล์ และกดถ่ายรูปทันทีด้วยกล้อง) --}}
          <div class="col-12">
            <div class="d-flex align-items-center justify-content-between mb-1.5 flex-wrap gap-1">
              <label class="form-label text-dark fw-semibold mb-0" style="font-size: 0.86rem;">
                แนบรูปถ่ายสภาพเครื่องหรือใบรายงานสภาพ (Photo/Doc Attachment)
              </label>
              <span class="text-muted small" style="font-size: 0.75rem;">รองรับ JPG, PNG, PDF (สูงสุด 10MB)</span>
            </div>

            {{-- Hidden Native File Inputs --}}
            <input type="file" class="d-none" name="attachment_path" id="cancel_attachment_file"
              accept=".jpg,.jpeg,.png,.pdf" onchange="handleCancelFileChange(this)">

            {{-- Hidden Camera Capture Input (Mobile friendly) --}}
            <input type="file" class="d-none" id="cancel_camera_capture_input"
              accept="image/*" capture="environment" onchange="handleCancelCameraInputChange(this)">

            {{-- Live Webcam Box (Desktop / Web Camera) --}}
            <div id="cancel_webcam_box" class="border rounded-3 p-3 mb-2 bg-dark text-white text-center d-none" style="position: relative;">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small text-white-50"><i class="ti tabler-camera me-1"></i> กล้องบันทึกภาพสด (Webcam)</span>
                <button type="button" class="btn-close btn-close-white btn-sm" onclick="stopCancelWebcam()" aria-label="Close"></button>
              </div>
              <div class="position-relative d-inline-block w-100 overflow-hidden rounded-2 bg-black" style="max-height: 280px;">
                <video id="cancel_webcam_video" autoplay playsinline class="w-100" style="max-height: 280px; object-fit: contain;"></video>
                <canvas id="cancel_webcam_canvas" class="d-none"></canvas>
              </div>
              <div class="mt-2.5 d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-danger btn-sm text-white fw-bold px-3 shadow-sm d-inline-flex align-items-center gap-1" onclick="snapCancelWebcam()">
                  <i class="ti tabler-camera"></i> กดถ่ายรูปนี้ (Snap Photo)
                </button>
                <button type="button" class="btn btn-outline-light btn-sm px-3" onclick="stopCancelWebcam()">
                  ยกเลิก
                </button>
              </div>
            </div>

            {{-- State 1: ยังไม่มีรูปถ่าย (Empty State) --}}
            <div id="cancel_photo_empty_box" class="border border-2 border-dashed rounded-3 p-3 text-center bg-light"
              style="border-color: #cbd5e1 !important;">
              <div class="mb-2">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-1.5"
                  style="width: 48px; height: 48px;">
                  <i class="ti tabler-camera fs-2"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size: 0.88rem;">ยังไม่มีรูปถ่ายสภาพเครื่องหรือใบรายงานสภาพ</div>
                <div class="text-muted small" style="font-size: 0.77rem;">
                  สามารถกดถ่ายรูปจากกล้องได้ทันที หรือเลือกไฟล์รูปภาพ/PDF จากอุปกรณ์
                </div>
              </div>

              <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                <button type="button" class="btn btn-danger btn-sm text-white fw-bold px-3 py-1.5 shadow-sm d-inline-flex align-items-center gap-1.5"
                  onclick="openCancelCamera()">
                  <i class="ti tabler-camera fs-6"></i> กดถ่ายรูปได้เลย (Take Photo)
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-1.5 d-inline-flex align-items-center gap-1.5"
                  onclick="document.getElementById('cancel_attachment_file').click()">
                  <i class="ti tabler-photo-up fs-6"></i> เลือกไฟล์จากเครื่อง
                </button>
              </div>
            </div>

            {{-- State 2: มีรูปถ่ายแล้ว (Preview State) --}}
            <div id="cancel_photo_preview_box" class="border rounded-3 p-2.5 bg-white shadow-sm d-none"
              style="border-color: #e2e8f0 !important;">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2.5">
                  <div class="position-relative">
                    <img id="cancel_preview_image" src="" alt="Cancel Preview" class="rounded border object-fit-cover"
                      style="width: 68px; height: 68px; display: none;">
                    <div id="cancel_preview_pdf_icon" class="rounded border bg-light d-flex align-items-center justify-content-center text-danger"
                      style="width: 68px; height: 68px; display: none;">
                      <i class="ti tabler-file-type-pdf fs-1"></i>
                    </div>
                  </div>
                  <div>
                    <div class="d-flex align-items-center gap-1 mb-1">
                      <span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold" style="font-size: 0.72rem;">
                        <i class="ti tabler-check me-0.5"></i> แนบรูปเรียบร้อยแล้ว
                      </span>
                    </div>
                    <div id="cancel_preview_filename" class="fw-bold text-dark text-truncate" style="max-width: 250px; font-size: 0.84rem;">
                      image.jpg
                    </div>
                    <div id="cancel_preview_filesize" class="text-muted small" style="font-size: 0.74rem;">0 KB</div>
                  </div>
                </div>

                <div class="d-flex align-items-center gap-1.5 ms-auto">
                  <button type="button" class="btn btn-sm btn-outline-danger text-danger fw-semibold d-inline-flex align-items-center gap-1"
                    onclick="openCancelCamera()" title="ถ่ายภาพใหม่">
                    <i class="ti tabler-camera-rotate"></i> ถ่ายใหม่
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-danger fw-semibold d-inline-flex align-items-center gap-1"
                    onclick="clearCancelAttachment()" title="ลบรูป">
                    <i class="ti tabler-trash"></i> ลบรูป
                  </button>
                </div>
              </div>
            </div>
          </div>

          {{-- 10. request_date --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">วันที่ยื่นคำขอ</label>
            <input type="text" class="form-control bg-light text-muted" value="{{ now()->format('d/m/Y') }}"
              readonly>
          </div>
        </div>

      </div>

      {{-- Footer --}}
      <div class="modal-footer-custom bg-light border-top d-flex justify-content-end align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary px-3.5 py-2 modal-cancel-btn" data-bs-dismiss="modal">
          <i class="ti tabler-x me-1"></i> ยกเลิก
        </button>
        <button type="submit"
          class="btn btn-danger px-4 py-2 d-inline-flex align-items-center justify-content-center gap-1.5 shadow-sm fw-bold modal-submit-btn"
          style="background-color: #dc2626; border-color: #dc2626;">
          <i class="ti tabler-trash-x"></i> ส่งเรื่องขอยกเลิกใช้งาน (Submit Scrap Request)
        </button>
      </div>

    </form>
  </div>
</div>

<style>
/* Responsive Styles for Cancellation Request Modal */
.modal-cancel-dialog {
  max-width: 860px;
  margin: 1.75rem auto;
  transition: all 0.25s ease;
}
.modal-cancel-content {
  border-radius: 20px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  background: #ffffff;
}
.modal-cancel-content .modal-header-custom {
  flex-shrink: 0;
  padding: 24px 38px 16px 38px;
}
.modal-cancel-content .modal-header-icon {
  width: 48px;
  height: 48px;
  font-size: 1.5rem;
}
.modal-cancel-content .modal-header-title {
  font-size: 1.25rem;
}
.modal-cancel-content .modal-body-custom {
  padding: 24px 38px;
}
.modal-cancel-content .modal-footer-custom {
  flex-shrink: 0;
  padding: 16px 38px;
}
.modal-cancel-content .modal-cancel-btn,
.modal-cancel-content .modal-submit-btn {
  font-size: 0.88rem;
}

@media (min-width: 576px) and (max-width: 991.98px) {
  .modal-cancel-dialog {
    max-width: 720px;
    margin: 1.25rem auto;
    width: calc(100% - 2rem);
  }
  .modal-cancel-content .modal-header-custom {
    padding: 18px 24px 14px 24px;
  }
  .modal-cancel-content .modal-body-custom {
    padding: 20px 24px;
  }
  .modal-cancel-content .modal-footer-custom {
    padding: 14px 24px;
  }
}

@media (max-width: 575.98px) {
  .modal-cancel-dialog {
    max-width: 100%;
    margin: 0.5rem;
    width: calc(100% - 1rem);
  }
  .modal-cancel-content {
    border-radius: 14px;
    max-height: 94vh;
  }
  .modal-cancel-content .modal-header-custom {
    padding: 12px 14px;
  }
  .modal-cancel-content .modal-header-icon {
    width: 36px;
    height: 36px;
    font-size: 1.15rem;
    border-radius: 8px !important;
  }
  .modal-cancel-content .modal-header-title {
    font-size: 0.98rem;
  }
  .modal-cancel-content .modal-body-custom {
    padding: 14px 12px;
    max-height: calc(94vh - 135px) !important;
  }
  .modal-cancel-content .modal-footer-custom {
    padding: 10px 12px;
    flex-direction: column-reverse;
    gap: 8px !important;
  }
  .modal-cancel-content .modal-cancel-btn,
  .modal-cancel-content .modal-submit-btn {
    width: 100%;
    font-size: 0.84rem;
    padding: 8px 12px;
  }
}
</style>

<script>
  function autoFillCancelEquipmentInfo(val) {
    val = (val || '').trim();
    const dataMap = {
      'EQ-QC-014': {
        name: 'Micrometer 0-25mm',
        brand: 'Mitutoyo 103-137',
        sn: 'SN-MC-9081',
        dept: 'Tooling Dept'
      },
      'EQ-QC-032': {
        name: 'Pin Gauge Set 1-10mm',
        brand: 'EISEN Series E',
        sn: 'PG-032-99',
        dept: 'QC Production'
      },
      'EQ-QC-088': {
        name: 'Dial Indicator 0-10mm',
        brand: 'Mitutoyo 2046S',
        sn: 'SN-QC-088-A',
        dept: 'QA Lab'
      },
      'EQ-QC-001': {
        name: 'Vernier Caliper 0-150mm',
        brand: 'Mitutoyo 530-104',
        sn: 'SN-7849120',
        dept: 'QC Production'
      },
      'KW-CAL-089': {
        name: 'Digital Multimeter',
        brand: 'Fluke 179 True RMS',
        sn: 'FLK-88912',
        dept: 'Electrical'
      },
      'ICM-29': {
        name: 'Digital Caliper 150mm',
        brand: 'Mitutoyo 500-196-30',
        sn: 'MT-2026-8891',
        dept: 'QC Production'
      },
    };
    if (dataMap[val]) {
      const item = dataMap[val];
      document.getElementById('cancel_equipment_name').value = item.name;
      document.getElementById('cancel_brand').value = item.brand;
      document.getElementById('cancel_serial_number').value = item.sn;
      if (item.dept) document.getElementById('cancel_department').value = item.dept;
    }
  }

  /* --- Camera & Photo Attachment Handling for Cancellation Request --- */
  let cancelWebcamStream = null;

  function isCancelMobileDevice() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || (window.innerWidth <= 768);
  }

  function openCancelCamera() {
    // Mobile: open native device camera app directly
    if (isCancelMobileDevice()) {
      const cameraInput = document.getElementById('cancel_camera_capture_input');
      if (cameraInput) {
        cameraInput.click();
        return;
      }
    }

    // Desktop/Laptop: try live webcam stream first
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
      navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 720 } }
      })
      .then(function(stream) {
        cancelWebcamStream = stream;
        const video = document.getElementById('cancel_webcam_video');
        const box = document.getElementById('cancel_webcam_box');
        if (video && box) {
          video.srcObject = stream;
          video.play();
          box.classList.remove('d-none');
          box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      })
      .catch(function(err) {
        console.warn('Webcam stream not accessible or permission denied, using camera/file dialog:', err);
        const cameraInput = document.getElementById('cancel_camera_capture_input');
        if (cameraInput) cameraInput.click();
        else document.getElementById('cancel_attachment_file').click();
      });
    } else {
      const cameraInput = document.getElementById('cancel_camera_capture_input');
      if (cameraInput) cameraInput.click();
      else document.getElementById('cancel_attachment_file').click();
    }
  }

  function stopCancelWebcam() {
    if (cancelWebcamStream) {
      cancelWebcamStream.getTracks().forEach(track => track.stop());
      cancelWebcamStream = null;
    }
    const box = document.getElementById('cancel_webcam_box');
    if (box) box.classList.add('d-none');
  }

  function snapCancelWebcam() {
    const video = document.getElementById('cancel_webcam_video');
    const canvas = document.getElementById('cancel_webcam_canvas');
    if (!video || !canvas) return;

    canvas.width = video.videoWidth || 1280;
    canvas.height = video.videoHeight || 720;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    canvas.toBlob(function(blob) {
      if (!blob) return;
      const fileName = 'cancel_snap_' + new Date().toISOString().slice(0, 10) + '_' + Math.floor(Math.random() * 1000) + '.jpg';
      const file = new File([blob], fileName, { type: 'image/jpeg' });

      // Put into native input via DataTransfer
      if (window.DataTransfer) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('cancel_attachment_file').files = dt.files;
      }

      renderCancelFilePreview(file);
      stopCancelWebcam();
    }, 'image/jpeg', 0.92);
  }

  function handleCancelCameraInputChange(input) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      if (window.DataTransfer) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('cancel_attachment_file').files = dt.files;
      }
      renderCancelFilePreview(file);
    }
  }

  function handleCancelFileChange(input) {
    if (input.files && input.files[0]) {
      renderCancelFilePreview(input.files[0]);
    }
  }

  function renderCancelFilePreview(file) {
    const emptyBox = document.getElementById('cancel_photo_empty_box');
    const previewBox = document.getElementById('cancel_photo_preview_box');
    const previewImg = document.getElementById('cancel_preview_image');
    const previewPdf = document.getElementById('cancel_preview_pdf_icon');
    const nameEl = document.getElementById('cancel_preview_filename');
    const sizeEl = document.getElementById('cancel_preview_filesize');

    if (!previewBox) return;

    if (emptyBox) emptyBox.classList.add('d-none');
    previewBox.classList.remove('d-none');

    nameEl.textContent = file.name;
    sizeEl.textContent = formatCancelFileSize(file.size);

    if (file.type && file.type.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = function(e) {
        previewImg.src = e.target.result;
        previewImg.style.display = 'block';
        previewPdf.style.display = 'none';
      };
      reader.readAsDataURL(file);
    } else {
      previewImg.style.display = 'none';
      previewPdf.style.display = 'flex';
    }
  }

  function clearCancelAttachment() {
    stopCancelWebcam();
    const fileInput = document.getElementById('cancel_attachment_file');
    const camInput = document.getElementById('cancel_camera_capture_input');
    if (fileInput) fileInput.value = '';
    if (camInput) camInput.value = '';

    const emptyBox = document.getElementById('cancel_photo_empty_box');
    const previewBox = document.getElementById('cancel_photo_preview_box');
    const previewImg = document.getElementById('cancel_preview_image');

    if (previewImg) previewImg.src = '';
    if (previewBox) previewBox.classList.add('d-none');
    if (emptyBox) emptyBox.classList.remove('d-none');
  }

  function formatCancelFileSize(bytes) {
    if (!bytes || bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
  }

  // Auto clean webcam stream when modal is closed
  document.addEventListener('DOMContentLoaded', function() {
    const cancelModalEl = document.getElementById('modalFrontCancellationRequest');
    if (cancelModalEl) {
      cancelModalEl.addEventListener('hidden.bs.modal', function() {
        stopCancelWebcam();
      });
    }
  });
</script>
