{{--
    resources/views/content/calibration/partials/modal-repair-request.blade.php

    Bootstrap 5 Modal: แบบฟอร์มแจ้งส่งซ่อมเครื่องมือวัด (Calibration Repair Request)
    สำหรับผู้ใช้งานทั่วไปในหน้า Front End / Portal
--}}

<div class="modal fade" id="modalFrontRepairRequest" tabindex="-1" aria-labelledby="modalFrontRepairRequestLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-repair-dialog">
    <form action="{{ route('front-calibration-store-repair') }}" method="POST" enctype="multipart/form-data"
      id="formFrontRepairRequest" class="modal-content border-0 shadow-lg modal-repair-content">
      @csrf

      {{-- Header --}}
      <div class="modal-header-custom bg-white border-bottom pb-3">
        <div class="d-flex align-items-start justify-content-between w-100">
          <div class="d-flex align-items-center gap-2 gap-sm-3">
            <div class="d-flex align-items-center justify-content-center text-white flex-shrink-0 modal-header-icon"
              style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);">
              <i class="ti tabler-tool"></i>
            </div>
            <div>
              <div class="d-flex align-items-center gap-1.5 gap-sm-2 mb-1 flex-wrap">
                <span class="badge"
                  style="background-color: #fffbeb; color: #b45309; font-weight: 600; font-size: 0.74rem; border-radius: 20px; padding: 0.25rem 0.75rem; border: 1px solid #fde68a;">ระบบเครื่องมือวัด
                  (Calibration)</span>
                <span class="badge"
                  style="background-color: #fef3c7; color: #92400e; font-weight: 600; font-size: 0.74rem; border-radius: 20px; padding: 0.25rem 0.75rem;">แจ้งส่งซ่อมบำรุง</span>
              </div>
              <h4 class="fw-bold text-dark mb-0 modal-header-title" id="modalFrontRepairRequestLabel">
                แบบฟอร์มแจ้งส่งซ่อมเครื่องมือวัด (Repair Request)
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
          style="background-color: #fffbeb; border: 1px solid #fef3c7;">
          <i class="ti tabler-info-circle text-warning fs-4 mt-0.5 flex-shrink-0"></i>
          <div class="text-dark small" style="font-size: 0.83rem; line-height: 1.55;">
            เมื่อพนักงานยื่นคำขอแจ้งส่งซ่อม ข้อมูลจะถูกส่งตรงไปยัง <strong>ศูนย์อนุมัติคำขอ
              (สำหรับเจ้าหน้าที่ควบคุมเครื่องมือ)</strong> เพื่อพิจารณาอนุมัติส่งซ่อมภายใน
            หรือส่งต่อห้องปฏิบัติการภายนอกทันที
          </div>
        </div>

        <div class="row g-3">
          {{-- 1. equipment_id with autocomplete list --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              รหัสเครื่องมือวัด (Equipment ID / Control No.) <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control font-monospace fw-bold" name="equipment_id"
              id="repair_equipment_id" list="equipmentListOptions" placeholder="เช่น EQ-QC-088, KW-CAL-089, ICM-29"
              required onchange="autoFillEquipmentInfo(this.value)">
            <datalist id="equipmentListOptions">
              <option value="EQ-MT-008">Dial Indicator 0-10mm (QA Lab)</option>
              <option value="EQ-QC-088">Dial Indicator 0-10mm (QA Lab)</option>
              <option value="KW-CAL-089">Digital Multimeter Fluke 179 (Electrical)</option>
              <option value="EQ-QC-001">Vernier Caliper 0-150mm (QC Production)</option>
              <option value="EQ-QA-015">Digital Torque Wrench 20-100 Nm (QA Lab)</option>
              <option value="ICM-29">Digital Caliper 150mm Mitutoyo (QC Production)</option>
              <option value="KW-CAL-149">Torque Wrench 10-50 N.m Tohnichi (Maintenance)</option>
            </datalist>
            <div class="text-muted small mt-1" style="font-size: 0.74rem;">เลือกรหัสเครื่องมือจากระบบ
              หรือพิมพ์รหัสประจำเครื่อง</div>
          </div>

          {{-- 2. equipment_name --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              ชื่อเครื่องมือวัด <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" name="equipment_name" id="repair_equipment_name"
              placeholder="เช่น Dial Indicator 0-10mm" required>
          </div>

          {{-- 3. brand --}}
          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">ยี่ห้อ / รุ่น (Brand /
              Model)</label>
            <input type="text" class="form-control" name="brand" id="repair_brand"
              placeholder="เช่น Mitutoyo, Fluke 179">
          </div>

          {{-- 4. serial_number --}}
          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">Serial Number (S/N)</label>
            <input type="text" class="form-control font-monospace" name="serial_number" id="repair_serial_number"
              placeholder="เช่น SN-7849120">
          </div>

          {{-- 5. department --}}
          <div class="col-12 col-md-4">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              แผนกผู้ใช้งาน / ผู้ส่งซ่อม <span class="text-danger">*</span>
            </label>
            <select class="form-select" name="department" id="repair_department" required>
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

          {{-- 6. urgency_level --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">ระดับความเร่งด่วน</label>
            <div class="d-flex align-items-center gap-3 pt-1">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="urgency_level" id="urgencyNormal"
                  value="ปกติ" checked>
                <label class="form-check-label text-dark small" for="urgencyNormal">ปกติ (Standard)</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="urgency_level" id="urgencyUrgent"
                  value="ด่วน">
                <label class="form-check-label text-warning fw-semibold small" for="urgencyUrgent">ด่วน
                  (Urgent)</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="urgency_level" id="urgencyImmediate"
                  value="ด่วนที่สุด">
                <label class="form-check-label text-danger fw-bold small" for="urgencyImmediate">ด่วนที่สุด
                  (Emergency)</label>
              </div>
            </div>
          </div>

          {{-- 7. contact_tel --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">เบอร์ติดต่อภายใน /
              เบอร์โทร</label>
            <input type="text" class="form-control" name="contact_tel"
              placeholder="เช่น ต่อ 104 หรือ 081-xxx-xxxx">
          </div>

          {{-- 8. damage_symptom --}}
          <div class="col-12">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              อาการชำรุด / ปัญหาที่ตรวจพบ <span class="text-danger">*</span>
            </label>
            <textarea class="form-control" name="damage_symptom" rows="3" required
              placeholder="ระบุอาการชำรุด เช่น เข็มฝืด ติดขัดระหว่างวัด, ตัวเลขหน้าจอดิจิทัลไม่ขึ้น, ฟิวส์ขาด, ตกกระแทกปากวัดบิ่น ฯลฯ"
              style="border-radius: 8px;"></textarea>
          </div>

          {{-- 9. attachment_path (รองรับทั้งเลือกไฟล์ และกดถ่ายรูปทันทีด้วยกล้อง) --}}
          <div class="col-12">
            <div class="d-flex align-items-center justify-content-between mb-1.5 flex-wrap gap-1">
              <label class="form-label text-dark fw-semibold mb-0" style="font-size: 0.86rem;">
                แนบรูปถ่ายสภาพเครื่องหรือจุดชำรุด (Photo Attachment)
              </label>
              <span class="text-muted small" style="font-size: 0.75rem;">รองรับ JPG, PNG, PDF (สูงสุด 10MB)</span>
            </div>

            {{-- Hidden Native File Inputs --}}
            <input type="file" class="d-none" name="attachment_path" id="repair_attachment_file"
              accept=".jpg,.jpeg,.png,.pdf" onchange="handleRepairFileChange(this)">

            {{-- Hidden Camera Capture Input (Opens native camera app on mobile devices) --}}
            <input type="file" class="d-none" id="repair_camera_capture_input"
              accept="image/*" capture="environment" onchange="handleRepairCameraInputChange(this)">

            {{-- Live Webcam Box (Desktop / Web Camera) --}}
            <div id="repair_webcam_box" class="border rounded-3 p-3 mb-2 bg-dark text-white text-center d-none" style="position: relative;">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small text-white-50"><i class="ti tabler-camera me-1"></i> กล้องบันทึกภาพสด (Webcam)</span>
                <button type="button" class="btn-close btn-close-white btn-sm" onclick="stopRepairWebcam()" aria-label="Close"></button>
              </div>
              <div class="position-relative d-inline-block w-100 overflow-hidden rounded-2 bg-black" style="max-height: 280px;">
                <video id="repair_webcam_video" autoplay playsinline class="w-100" style="max-height: 280px; object-fit: contain;"></video>
                <canvas id="repair_webcam_canvas" class="d-none"></canvas>
              </div>
              <div class="mt-2.5 d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-warning btn-sm text-dark fw-bold px-3 shadow-sm d-inline-flex align-items-center gap-1" onclick="snapRepairWebcam()">
                  <i class="ti tabler-camera"></i> กดถ่ายรูปนี้ (Snap Photo)
                </button>
                <button type="button" class="btn btn-outline-light btn-sm px-3" onclick="stopRepairWebcam()">
                  ยกเลิก
                </button>
              </div>
            </div>

            {{-- State 1: ยังไม่มีรูปถ่าย (Empty State) --}}
            <div id="repair_photo_empty_box" class="border border-2 border-dashed rounded-3 p-3 text-center bg-light"
              style="border-color: #cbd5e1 !important;">
              <div class="mb-2">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning mb-1.5"
                  style="width: 48px; height: 48px;">
                  <i class="ti tabler-camera fs-2"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size: 0.88rem;">ยังไม่มีรูปถ่ายสภาพเครื่องหรือจุดชำรุด</div>
                <div class="text-muted small" style="font-size: 0.77rem;">
                  สามารถกดถ่ายรูปจากกล้องได้ทันที หรือเลือกไฟล์รูปภาพ/PDF จากอุปกรณ์
                </div>
              </div>

              <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                <button type="button" class="btn btn-warning btn-sm text-dark fw-bold px-3 py-1.5 shadow-sm d-inline-flex align-items-center gap-1.5"
                  onclick="openRepairCamera()">
                  <i class="ti tabler-camera fs-6"></i> กดถ่ายรูปได้เลย (Take Photo)
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-1.5 d-inline-flex align-items-center gap-1.5"
                  onclick="document.getElementById('repair_attachment_file').click()">
                  <i class="ti tabler-photo-up fs-6"></i> เลือกไฟล์จากเครื่อง
                </button>
              </div>
            </div>

            {{-- State 2: มีรูปถ่ายแล้ว (Preview State) --}}
            <div id="repair_photo_preview_box" class="border rounded-3 p-2.5 bg-white shadow-sm d-none"
              style="border-color: #e2e8f0 !important;">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2.5">
                  <div class="position-relative">
                    <img id="repair_preview_image" src="" alt="Repair Preview" class="rounded border object-fit-cover"
                      style="width: 68px; height: 68px; display: none;">
                    <div id="repair_preview_pdf_icon" class="rounded border bg-light d-flex align-items-center justify-content-center text-danger"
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
                    <div id="repair_preview_filename" class="fw-bold text-dark text-truncate" style="max-width: 250px; font-size: 0.84rem;">
                      image.jpg
                    </div>
                    <div id="repair_preview_filesize" class="text-muted small" style="font-size: 0.74rem;">0 KB</div>
                  </div>
                </div>

                <div class="d-flex align-items-center gap-1.5 ms-auto">
                  <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-semibold d-inline-flex align-items-center gap-1"
                    onclick="openRepairCamera()" title="ถ่ายภาพใหม่">
                    <i class="ti tabler-camera-rotate"></i> ถ่ายใหม่
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-danger fw-semibold d-inline-flex align-items-center gap-1"
                    onclick="clearRepairAttachment()" title="ลบรูป">
                    <i class="ti tabler-trash"></i> ลบรูป
                  </button>
                </div>
              </div>
            </div>
          </div>

          @php
            $currentRepairUserName = '';
            $isLoggedInRepair = false;
            if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()) {
                $currentRepairUserName = \Illuminate\Support\Facades\Auth::user()->name;
                $isLoggedInRepair = true;
            } elseif (session()->has('user_name')) {
                $currentRepairUserName = session('user_name');
                $isLoggedInRepair = true;
            } elseif (session()->has('emp_code')) {
                $foundUser = \App\Models\User::where('emp_code', session('emp_code'))->first();
                if ($foundUser) {
                    $currentRepairUserName = $foundUser->name;
                    $isLoggedInRepair = true;
                }
            }
          @endphp

          {{-- 10. requested_by --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">
              ชื่อผู้แจ้งส่งซ่อม @if ($isLoggedInRepair)
                <span class="text-primary">(ดึงจากระบบ Login)</span>
              @endif <span class="text-danger">*</span>
            </label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted"><i class="ti tabler-user"></i></span>
              <input type="text" class="form-control fw-semibold" name="requested_by" id="repair_requested_by"
                value="{{ $currentRepairUserName }}" placeholder="ระบุชื่อ-นามสกุล ผู้แจ้ง" required>
            </div>
            @if ($isLoggedInRepair)
              <div class="text-muted small mt-1" style="font-size: 0.74rem;">
                ดึงชื่อจากบัญชีพนักงานที่เข้าสู่ระบบโดยอัตโนมัติ</div>
            @else
              <div class="text-muted small mt-1" style="font-size: 0.74rem;">กรุณาระบุชื่อ-นามสกุลของผู้แจ้ง
                หรือเข้าสู่ระบบเพื่อให้ระบบกรอกอัตโนมัติ</div>
            @endif
          </div>

          {{-- 11. request_date --}}
          <div class="col-12 col-md-6">
            <label class="form-label text-dark fw-semibold mb-1" style="font-size: 0.86rem;">วันที่แจ้ง</label>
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
          class="btn btn-warning text-dark px-4 py-2 d-inline-flex align-items-center justify-content-center gap-1.5 shadow-sm fw-bold modal-submit-btn"
          style="background-color: #f59e0b; border-color: #f59e0b;">
          <i class="ti tabler-send"></i> ส่งเรื่องแจ้งซ่อม (Submit Repair Request)
        </button>
      </div>

    </form>
  </div>
</div>

<style>
/* Responsive Styles for Repair Request Modal */
.modal-repair-dialog {
  max-width: 860px;
  margin: 1.75rem auto;
  transition: all 0.25s ease;
}
.modal-repair-content {
  border-radius: 20px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  background: #ffffff;
}
.modal-repair-content .modal-header-custom {
  flex-shrink: 0;
  padding: 24px 38px 16px 38px;
}
.modal-repair-content .modal-header-icon {
  width: 48px;
  height: 48px;
  font-size: 1.5rem;
}
.modal-repair-content .modal-header-title {
  font-size: 1.25rem;
}
.modal-repair-content .modal-body-custom {
  padding: 24px 38px;
}
.modal-repair-content .modal-footer-custom {
  flex-shrink: 0;
  padding: 16px 38px;
}
.modal-repair-content .modal-cancel-btn,
.modal-repair-content .modal-submit-btn {
  font-size: 0.88rem;
}

@media (min-width: 576px) and (max-width: 991.98px) {
  .modal-repair-dialog {
    max-width: 720px;
    margin: 1.25rem auto;
    width: calc(100% - 2rem);
  }
  .modal-repair-content .modal-header-custom {
    padding: 18px 24px 14px 24px;
  }
  .modal-repair-content .modal-body-custom {
    padding: 20px 24px;
  }
  .modal-repair-content .modal-footer-custom {
    padding: 14px 24px;
  }
}

@media (max-width: 575.98px) {
  .modal-repair-dialog {
    max-width: 100%;
    margin: 0.5rem;
    width: calc(100% - 1rem);
  }
  .modal-repair-content {
    border-radius: 14px;
    max-height: 94vh;
  }
  .modal-repair-content .modal-header-custom {
    padding: 12px 14px;
  }
  .modal-repair-content .modal-header-icon {
    width: 36px;
    height: 36px;
    font-size: 1.15rem;
    border-radius: 8px !important;
  }
  .modal-repair-content .modal-header-title {
    font-size: 0.98rem;
  }
  .modal-repair-content .modal-body-custom {
    padding: 14px 12px;
    max-height: calc(94vh - 135px) !important;
  }
  .modal-repair-content .modal-footer-custom {
    padding: 10px 12px;
    flex-direction: column-reverse;
    gap: 8px !important;
  }
  .modal-repair-content .modal-cancel-btn,
  .modal-repair-content .modal-submit-btn {
    width: 100%;
    font-size: 0.84rem;
    padding: 8px 12px;
  }
}
</style>

<script>
  function autoFillEquipmentInfo(val) {
    val = (val || '').trim();
    const dataMap = {
      'EQ-MT-008': {
        name: 'Dial Indicator 0-10mm',
        brand: 'Mitutoyo 2046S',
        sn: 'SN-7849120',
        dept: 'QA Lab'
      },
      'EQ-QC-088': {
        name: 'Dial Indicator 0-10mm',
        brand: 'Mitutoyo 2046S',
        sn: 'SN-QC-088-A',
        dept: 'QA Lab'
      },
      'KW-CAL-089': {
        name: 'Digital Multimeter',
        brand: 'Fluke 179 True RMS',
        sn: 'FLK-88912',
        dept: 'Electrical'
      },
      'EQ-QC-001': {
        name: 'Vernier Caliper 0-150mm',
        brand: 'Mitutoyo 530-104',
        sn: 'SN-7849120',
        dept: 'QC Production'
      },
      'EQ-QA-015': {
        name: 'Digital Torque Wrench 20-100 Nm',
        brand: 'Tohnichi CEM100N3X15D',
        sn: 'SN-TQ-99412',
        dept: 'QA Lab'
      },
      'ICM-29': {
        name: 'Digital Caliper 150mm',
        brand: 'Mitutoyo 500-196-30',
        sn: 'MT-2026-8891',
        dept: 'QC Production'
      },
      'KW-CAL-149': {
        name: 'Torque Wrench 10-50 N.m',
        brand: 'Tohnichi DB50N-S',
        sn: 'TN-44910',
        dept: 'Maintenance'
      },
    };
    if (dataMap[val]) {
      const item = dataMap[val];
      document.getElementById('repair_equipment_name').value = item.name;
      document.getElementById('repair_brand').value = item.brand;
      document.getElementById('repair_serial_number').value = item.sn;
      if (item.dept) document.getElementById('repair_department').value = item.dept;
    }
  }

  /* --- Camera & Photo Attachment Handling for Repair Request --- */
  let repairWebcamStream = null;

  function isRepairMobileDevice() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || (window.innerWidth <= 768);
  }

  function openRepairCamera() {
    // Mobile: open native device camera app directly
    if (isRepairMobileDevice()) {
      const cameraInput = document.getElementById('repair_camera_capture_input');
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
        repairWebcamStream = stream;
        const video = document.getElementById('repair_webcam_video');
        const box = document.getElementById('repair_webcam_box');
        if (video && box) {
          video.srcObject = stream;
          video.play();
          box.classList.remove('d-none');
          box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      })
      .catch(function(err) {
        console.warn('Webcam stream not accessible or permission denied, using camera/file dialog:', err);
        const cameraInput = document.getElementById('repair_camera_capture_input');
        if (cameraInput) cameraInput.click();
        else document.getElementById('repair_attachment_file').click();
      });
    } else {
      const cameraInput = document.getElementById('repair_camera_capture_input');
      if (cameraInput) cameraInput.click();
      else document.getElementById('repair_attachment_file').click();
    }
  }

  function stopRepairWebcam() {
    if (repairWebcamStream) {
      repairWebcamStream.getTracks().forEach(track => track.stop());
      repairWebcamStream = null;
    }
    const box = document.getElementById('repair_webcam_box');
    if (box) box.classList.add('d-none');
  }

  function snapRepairWebcam() {
    const video = document.getElementById('repair_webcam_video');
    const canvas = document.getElementById('repair_webcam_canvas');
    if (!video || !canvas) return;

    canvas.width = video.videoWidth || 1280;
    canvas.height = video.videoHeight || 720;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    canvas.toBlob(function(blob) {
      if (!blob) return;
      const fileName = 'repair_snap_' + new Date().toISOString().slice(0, 10) + '_' + Math.floor(Math.random() * 1000) + '.jpg';
      const file = new File([blob], fileName, { type: 'image/jpeg' });

      // Put into native input via DataTransfer
      if (window.DataTransfer) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('repair_attachment_file').files = dt.files;
      }

      renderRepairFilePreview(file);
      stopRepairWebcam();
    }, 'image/jpeg', 0.92);
  }

  function handleRepairCameraInputChange(input) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      if (window.DataTransfer) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('repair_attachment_file').files = dt.files;
      }
      renderRepairFilePreview(file);
    }
  }

  function handleRepairFileChange(input) {
    if (input.files && input.files[0]) {
      renderRepairFilePreview(input.files[0]);
    }
  }

  function renderRepairFilePreview(file) {
    const emptyBox = document.getElementById('repair_photo_empty_box');
    const previewBox = document.getElementById('repair_photo_preview_box');
    const previewImg = document.getElementById('repair_preview_image');
    const previewPdf = document.getElementById('repair_preview_pdf_icon');
    const nameEl = document.getElementById('repair_preview_filename');
    const sizeEl = document.getElementById('repair_preview_filesize');

    if (!previewBox) return;

    if (emptyBox) emptyBox.classList.add('d-none');
    previewBox.classList.remove('d-none');

    nameEl.textContent = file.name;
    sizeEl.textContent = formatRepairFileSize(file.size);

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

  function clearRepairAttachment() {
    stopRepairWebcam();
    const fileInput = document.getElementById('repair_attachment_file');
    const camInput = document.getElementById('repair_camera_capture_input');
    if (fileInput) fileInput.value = '';
    if (camInput) camInput.value = '';

    const emptyBox = document.getElementById('repair_photo_empty_box');
    const previewBox = document.getElementById('repair_photo_preview_box');
    const previewImg = document.getElementById('repair_preview_image');

    if (previewImg) previewImg.src = '';
    if (previewBox) previewBox.classList.add('d-none');
    if (emptyBox) emptyBox.classList.remove('d-none');
  }

  function formatRepairFileSize(bytes) {
    if (!bytes || bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
  }

  // Auto clean webcam stream when modal is closed
  document.addEventListener('DOMContentLoaded', function() {
    const repModalEl = document.getElementById('modalFrontRepairRequest');
    if (repModalEl) {
      repModalEl.addEventListener('hidden.bs.modal', function() {
        stopRepairWebcam();
      });
    }
  });
</script>
