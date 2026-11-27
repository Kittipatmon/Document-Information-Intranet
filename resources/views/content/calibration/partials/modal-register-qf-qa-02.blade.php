{{--
    resources/views/content/calibration/partials/modal-register-qf-qa-02.blade.php

    Bootstrap 5 Modal: "ใบขอขึ้นทะเบียนเครื่องมือวัดใหม่" (QF-QA-02)
    Usage: @include('content.calibration.partials.modal-register-qf-qa-02')
    Trigger: <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerToolModal">
--}}

<div class="modal fade" id="registerToolModal" tabindex="-1" aria-labelledby="registerToolModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 920px; margin: 1.75rem auto;">
    <form action="{{ route('calibration-store-registration') }}" method="POST" enctype="multipart/form-data" id="formModalRegisterTool" class="modal-content border-0 shadow-lg" style="border-radius: 20px; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; background: #ffffff;">
      @csrf

      {{-- Modal Header (Fixed at top) --}}
      <div class="modal-header-custom bg-white border-bottom pb-3" style="flex-shrink: 0;">
        <div class="d-flex align-items-start justify-content-between w-100">
          <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 48px; height: 48px; background-color: #2563eb; border-radius: 12px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);">
              <i class="ti tabler-clock fs-2"></i>
            </div>
            <div>
              <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <span class="badge" style="background-color: #eff6ff; color: #2563eb; font-weight: 600; font-size: 0.76rem; border-radius: 20px; padding: 0.3rem 0.85rem;">อ้างอิงฟอร์ม QF-QA-02</span>
                <span class="badge" style="background-color: #f1f5f9; color: #64748b; font-weight: 500; font-size: 0.76rem; border-radius: 20px; padding: 0.3rem 0.85rem;">ส่วนที่ 1 • ผู้ขอขึ้นทะเบียน</span>
              </div>
              <h4 class="fw-bold text-dark mb-0" id="registerToolModalLabel" style="font-size: 1.3rem; letter-spacing: -0.2px;">
                ใบขอขึ้นทะเบียนเครื่องมือวัดใหม่
              </h4>
            </div>
          </div>
        </div>

        {{-- Stepper bar --}}
        <div class="d-flex align-items-center gap-3 mt-3 pt-1">
          <div class="d-flex align-items-center gap-2 px-3.5 py-1.5 rounded-pill text-white" style="background-color: #2563eb; font-size: 0.84rem; font-weight: 600; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);">
            <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-white text-primary fw-bold" style="width: 20px; height: 20px; font-size: 0.72rem;">1</span>
            <span>ขั้นตอนที่ 1: พนักงานกรอกคำขอ</span>
          </div>
          <div class="flex-grow-1" style="height: 2px; background-color: #e2e8f0;"></div>
          <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.84rem; font-weight: 500;">
            <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-light text-muted border" style="width: 22px; height: 22px; font-size: 0.72rem;">2</span>
            <span>ขั้นตอนที่ 2: เจ้าหน้าที่ QA ออกรหัส &amp; อนุมัติ</span>
          </div>
        </div>
      </div>

      {{-- Modal Body (Scrollable!) --}}
      <div class="modal-body-custom" style="flex: 1 1 auto; overflow-y: auto; max-height: calc(90vh - 175px); overscroll-behavior: contain;">

          {{-- Info alert --}}
          <div class="p-3 mb-4 rounded-3 d-flex align-items-start gap-3" style="background-color: #f0f6ff; border: 1px solid #d0e1fd;">
            <i class="ti tabler-info-circle fs-5 text-primary mt-0.5 flex-shrink-0"></i>
            <div style="line-height: 1.6; font-size: 0.86rem; color: #334155;">
              เมื่อบันทึกข้อมูลแล้ว เรื่องจะถูกส่งไปยังศูนย์อนุมัติคำขอ (สำหรับเจ้าหน้าที่ควบคุม) เพื่อให้เจ้าหน้าที่ตรวจสอบ ออกรหัสควบคุมเครื่องมือวัด (Control No.) และอนุมัติขึ้นทะเบียนเข้าสู่ระบบ
            </div>
          </div>

          {{-- Section 1: ข้อมูลเครื่องมือวัด (General Information) --}}
          <div class="mb-4 pb-2">
            <div class="d-flex align-items-center gap-2 mb-3">
              <i class="ti tabler-device-desktop text-primary fs-5"></i>
              <span class="qf-sec-title">ข้อมูลเครื่องมือวัด (General Information)</span>
            </div>
            <div class="row g-3 g-md-4">
              <div class="col-12 col-md-6">
                <label class="qf-label">
                  ชื่อเครื่องมือวัด <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control qf-input" name="equipment_name" id="modal_equipment_name"
                  placeholder="Digital Multimeter, Vernier Caliper" required>
              </div>

              <div class="col-12 col-md-6">
                <label class="qf-label">
                  ยี่ห้อ (Brand) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control qf-input" name="brand" id="modal_brand"
                  placeholder="STANLEY, Mitutoyo, Fluke" required>
              </div>

              <div class="col-12 col-md-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="qf-label mb-0">ประเภทเครื่องมือวัด</label>
                  <span class="badge bg-light text-muted border py-0 px-1.5" style="font-size: 0.68rem; font-weight: normal;">ไม่บังคับ</span>
                </div>
                <input type="text" class="form-control qf-input" name="category" id="modal_category"
                  placeholder="Check Dimension, Dimension">
              </div>

              <div class="col-12 col-md-4">
                <label class="qf-label">Serial Number</label>
                <input type="text" class="form-control qf-input font-monospace" name="serial_number" id="modal_serial_number"
                  placeholder="A123456, SN-2026-9912">
                <div class="qf-hint">รหัสเครื่องมือ (ถ้ามี)</div>
              </div>

              <div class="col-12 col-md-4">
                <label class="qf-label">
                  แผนกที่ถือครอง / ใช้งาน <span class="text-danger">*</span>
                </label>
                <select class="form-select qf-input" name="department" id="modal_department" required>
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
            </div>
          </div>

          {{-- Section 2: ข้อมูลสเปกการวัด & ค่าคลาดเคลื่อน (Measurement & Tolerance) --}}
          <div class="mb-4 pb-2">
            <div class="d-flex align-items-center gap-2 mb-3">
              <i class="ti tabler-arrows-left-right text-success fs-5"></i>
              <span class="qf-sec-title">ข้อมูลสเปกการวัด &amp; ค่าคลาดเคลื่อน (Measurement &amp; Tolerance)</span>
            </div>
            <div class="row g-3 g-md-4">
              <div class="col-12 col-md-6">
                <label class="qf-label">
                  ย่านการวัด (Measurement Range) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control qf-input" name="measurement_range" id="modal_measurement_range"
                  placeholder="0-1000V, 0-150 mm, 0-10 bar" required>
                <div class="qf-hint">ระบุช่วงสเปกวัดจริง</div>
              </div>

              <div class="col-12 col-md-6">
                <label class="qf-label">
                  ค่าความคลาดเคลื่อนที่ยอมรับได้ (Acceptable Error) <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control qf-input" name="acceptable_error" id="modal_acceptable_error"
                  placeholder="± 0.05 mm, ± 1% FS, ± 0.001 kg" required>
                <div class="qf-hint">เกณฑ์ MPE ที่ยอมรับ</div>
              </div>
            </div>
          </div>

          {{-- Section 3: ไฟล์รูปภาพ / เอกสารแนบ (Attachment) --}}
          <div class="mb-4 pb-2">
            <label class="qf-label mb-2">
              ไฟล์รูปภาพ / เอกสารแนบ (Attachment) <span class="text-danger">*</span>
            </label>
            <div class="text-center rounded-3 qf-modal-dropzone" id="modalDropzone" onclick="document.getElementById('modal_attachment_path').click()">
              <input type="file" name="attachment_path" id="modal_attachment_path" class="d-none" accept="image/jpeg,image/png,image/jpg,application/pdf" required onchange="handleModalFileSelected(this)">
              
              <div id="modalDropzonePrompt">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 48px; height: 48px; background-color: #eff6ff; color: #2563eb;">
                  <i class="ti tabler-upload fs-3"></i>
                </div>
                <div class="text-dark fw-semibold mb-1" style="font-size: 0.95rem;">
                  คลิกเพื่อเลือกไฟล์รูปภาพ หรือเอกสารแนบ หรือลากไฟล์มาวางที่นี่
                </div>
                <div class="text-muted" style="font-size: 0.82rem;">
                  รองรับไฟล์ JPG, PNG หรือ PDF (ขนาดสูงสุดไม่เกิน 10MB)
                </div>
              </div>

              {{-- File preview --}}
              <div id="modalDropzonePreview" class="d-none">
                <div class="d-inline-flex align-items-center gap-2 py-2 px-4 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-pill">
                  <i class="ti tabler-file-check fs-4 text-primary"></i>
                  <span class="fw-bold text-dark small" id="modalPreviewFileName">filename.jpg</span>
                  <button type="button" class="btn btn-sm btn-outline-danger ms-2 py-0 px-1.5 rounded-circle" onclick="event.stopPropagation(); removeModalSelectedFile();" title="ลบไฟล์">
                    <i class="ti tabler-x" style="font-size: 0.75rem;"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>

          {{-- Section 4: ข้อมูลการยื่นคำขอและสถานะ --}}
          <div class="mb-1">
            <div class="row g-3 g-md-4">
              <div class="col-12 col-md-4">
                @php
                  $regUserName = '';
                  $isLoggedInReg = false;
                  if (auth()->check() && auth()->user()) {
                      $regUserName = auth()->user()->name;
                      $isLoggedInReg = true;
                  } elseif (session()->has('user_name')) {
                      $regUserName = session('user_name');
                      $isLoggedInReg = true;
                  }
                @endphp
                <label class="qf-label">
                  ชื่อผู้ขอขึ้นทะเบียน (Requested By) @if($isLoggedInReg)<span class="text-primary small">(ดึงจาก Login)</span>@endif <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control qf-input" name="requested_by" id="modal_requested_by"
                  value="{{ $regUserName }}" placeholder="ระบุชื่อ-นามสกุล ผู้ขอขึ้นทะเบียน" required>
              </div>

              <div class="col-12 col-md-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="qf-label mb-0">วันเวลาที่ยื่นคำขอ</label>
                  <span class="badge bg-label-success" style="font-size: 0.7rem; padding: 1px 5px;">อัตโนมัติ</span>
                </div>
                <input type="text" class="form-control qf-input text-dark fw-medium bg-light"
                  id="modal_auto_submission_datetime" name="submitted_at"
                  value="{{ now()->format('d/m/Y H:i น.') }}" readonly>
              </div>

              <div class="col-12 col-md-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="qf-label mb-0">สถานะรายการ (Status)</label>
                  <span class="text-muted" style="font-size: 0.74rem;">ระบบจัดการ</span>
                </div>
                <div class="d-flex align-items-center justify-content-center qf-modal-status-box">
                  <span class="qf-modal-status-dot me-2"></span>
                  <span>รอเจ้าหน้าที่อนุมัติ (PENDING)</span>
                </div>
              </div>
            </div>
          </div>

        </div>

        {{-- Modal Footer (Fixed at bottom) --}}
        <div class="modal-footer-custom bg-light border-top d-flex justify-content-end align-items-center gap-3" style="flex-shrink: 0;">
          <button type="button" class="btn btn-outline-secondary px-4 py-2 rounded-2 d-flex align-items-center gap-1.5" data-bs-dismiss="modal" style="border: 1.5px solid #cbd5e1; color: #475569; font-weight: 600; font-size: 0.9rem; height: 44px;">
            <i class="ti tabler-x"></i> ยกเลิก
          </button>
          
          <button type="submit" class="btn btn-primary px-4 py-2 rounded-2 d-flex align-items-center gap-2" id="btnSubmitModalQFQA02" style="background-color: #2563eb; border: none; font-weight: 600; font-size: 0.9rem; height: 44px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);">
            <i class="ti tabler-send"></i> บันทึกและส่งคำขอขึ้นทะเบียน (QF-QA-02)
          </button>
        </div>

      </form>
    </div>
  </div>

{{-- Styles guaranteed to render everywhere without depending on @push('styles') --}}
<style>
  .modal-header-custom {
    padding: 30px 48px 18px 48px;
  }
  .modal-body-custom {
    padding: 28px 48px 34px 48px;
    background: #ffffff;
  }
  .modal-body-custom::-webkit-scrollbar {
    width: 6px;
  }
  .modal-body-custom::-webkit-scrollbar-track {
    background: #f1f5f9;
  }
  .modal-body-custom::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
  }
  .modal-body-custom::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
  }
  .modal-footer-custom {
    padding: 20px 48px;
    background-color: #fafbfc !important;
  }
  @media (max-width: 768px) {
    .modal-header-custom,
    .modal-body-custom,
    .modal-footer-custom {
      padding-left: 20px !important;
      padding-right: 20px !important;
    }
  }

  .btn-close-custom {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    border: none;
    background-color: #f1f5f9;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .btn-close-custom:hover {
    background-color: #e2e8f0;
    color: #1e293b;
  }

  .qf-sec-title {
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    letter-spacing: -0.2px;
  }
  .qf-label {
    font-size: 0.86rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.45rem;
  }
  .qf-hint {
    font-size: 0.76rem;
    color: #64748b;
    margin-top: 0.35rem;
  }

  .qf-input {
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 8px !important;
    height: 44px !important;
    font-size: 0.9rem !important;
    padding: 0.6rem 0.95rem !important;
    color: #1e293b !important;
    background-color: #ffffff;
    transition: all 0.15s ease !important;
  }
  .qf-input:focus {
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.12) !important;
  }
  .qf-input::placeholder {
    color: #94a3b8 !important;
    font-size: 0.88rem;
  }

  .qf-modal-dropzone {
    border: 2px dashed #bfdbfe !important;
    background-color: #fbfdff !important;
    cursor: pointer;
    border-radius: 14px;
    padding: 2.5rem 1.8rem;
    transition: all 0.2s ease;
  }
  .qf-modal-dropzone:hover, .qf-modal-dropzone.dragover {
    background-color: #f0f7ff !important;
    border-color: #2563eb !important;
  }

  .qf-modal-status-box {
    height: 44px;
    background-color: #fffbeb;
    border: 1.5px solid #fef08a;
    border-radius: 8px;
    color: #a16207;
    font-weight: 600;
    font-size: 0.86rem;
  }
  .qf-modal-status-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    background-color: #eab308;
    border-radius: 50%;
  }
</style>

<script>
  function handleModalFileSelected(input) {
    const file = input.files[0];
    if (file) {
      document.getElementById('modalDropzonePrompt').classList.add('d-none');
      const preview = document.getElementById('modalDropzonePreview');
      preview.classList.remove('d-none');
      document.getElementById('modalPreviewFileName').textContent = file.name;
    }
  }

  function removeModalSelectedFile() {
    const fileInput = document.getElementById('modal_attachment_path');
    if (fileInput) fileInput.value = '';
    document.getElementById('modalDropzonePreview').classList.add('d-none');
    document.getElementById('modalDropzonePrompt').classList.remove('d-none');
  }

  // Setup Drag and drop for dropzone
  document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('modalDropzone');
    const fileInput = document.getElementById('modal_attachment_path');
    if (dropzone && fileInput) {
      ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          e.stopPropagation();
          dropzone.classList.add('dragover');
        }, false);
      });
      ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
          e.preventDefault();
          e.stopPropagation();
          dropzone.classList.remove('dragover');
        }, false);
      });
      dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
          fileInput.files = files;
          handleModalFileSelected(fileInput);
        }
      }, false);
    }

    // Live Clock for Modal Submission Time
    function formatNow() {
      const d = new Date();
      const pad = (n) => String(n).padStart(2, '0');
      const day = pad(d.getDate());
      const month = pad(d.getMonth() + 1);
      const year = d.getFullYear() + 543;
      const hours = pad(d.getHours());
      const minutes = pad(d.getMinutes());
      return `${day}/${month}/${year} ${hours}:${minutes} น.`;
    }
    const modalTimeInput = document.getElementById('modal_auto_submission_datetime');
    if (modalTimeInput) {
      modalTimeInput.value = formatNow();
      setInterval(() => {
        modalTimeInput.value = formatNow();
      }, 30000);
    }

    // Auto-open modal if URL query string has ?open=register or ?register=1
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('open') === 'register' || urlParams.get('register') === '1') {
      const modalEl = document.getElementById('registerToolModal');
      if (modalEl && typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
      }
    }
  });
</script>
