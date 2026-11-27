{{--
    resources/views/content/calibration/partials/modal-attach-certificate.blade.php

    Bootstrap 5 Modal: "แนบใบรับรองเครื่องมือวัด" (Calibration Certificate Attachment)
    Usage: @include('content.calibration.partials.modal-attach-certificate')
    Trigger: <button type="button" class="btn btn-attach-cert" onclick="openAttachCertModal()">
--}}

<div class="modal fade" id="attachCertModal" tabindex="-1" aria-labelledby="attachCertModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 860px; margin: 1.75rem auto;">
    <form action="{{ route('calibration-certificates-store') }}" method="POST" enctype="multipart/form-data" id="formAttachCert" class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; background: #ffffff;">
      @csrf
      <input type="hidden" name="redirect_to" value="equipment">

      {{-- Modal Header --}}
      <div class="modal-header px-4 py-3 border-bottom d-flex align-items-center justify-content-between"
           style="background: linear-gradient(135deg, #064e3b 0%, #065f46 60%, #047857 100%); border-bottom: 3px solid #34d399;">
        <div class="d-flex align-items-center gap-3">
          <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm"
               style="width: 44px; height: 44px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4); flex-shrink: 0;">
            <i class="ti tabler-paperclip fs-4"></i>
          </div>
          <div>
            <div class="d-flex align-items-center gap-2 mb-0.5">
              <h5 class="modal-title mb-0 fw-bold text-white fs-5" id="attachCertModalLabel">
                แนบใบรับรองเครื่องมือวัด (Calibration Certificate)
              </h5>
              <span class="badge px-2.5 py-1 rounded-pill"
                    style="background: rgba(255, 255, 255, 0.18); color: #ecfdf5; border: 1px solid rgba(255, 255, 255, 0.25); font-size: 0.72rem; font-weight: 600;">
                <i class="ti tabler-certificate me-1 text-warning"></i>ISO/IEC 17025
              </span>
            </div>
            <small style="color: #d1fae5; font-size: 0.80rem;">อัปโหลดไฟล์ใบรับรองผลการสอบเทียบ และบันทึกข้อมูลรอบการสอบเทียบเข้าสู่ระบบ</small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      {{-- Modal Body --}}
      <div class="modal-body p-4" style="max-height: calc(85vh - 140px); overflow-y: auto;">

        {{-- Info Alert --}}
        <div class="p-3 mb-3 rounded-3 d-flex align-items-start gap-2.5" style="background-color: #ecfdf5; border: 1px solid #a7f3d0;">
          <i class="ti tabler-info-circle fs-5 text-success mt-0.5 flex-shrink-0"></i>
          <div style="line-height: 1.5; font-size: 0.83rem; color: #065f46;">
            ท่านสามารถแนบไฟล์ใบรับรองผลการสอบเทียบ (Certificate) ในรูปแบบ <strong>PDF หรือรูปภาพ</strong> เพื่อผูกเข้ากับเครื่องมือวัดในทะเบียน Master List ได้ทันที โดยระบบจะอัปเดตสถานะและวันครบกำหนดให้อัตโนมัติ
          </div>
        </div>

        {{-- Section 1: ข้อมูลเครื่องมือวัด --}}
        <div class="mb-3">
          <div class="d-flex align-items-center gap-2 mb-2 pb-1 border-bottom">
            <i class="ti tabler-device-desktop text-success fs-5"></i>
            <span class="fw-bold text-dark" style="font-size: 0.95rem;">1. ระบุเครื่องมือวัด (Equipment Details)</span>
          </div>

          <div class="row g-3">
            {{-- Equipment ID --}}
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold text-dark small mb-1">
                รหัสเครื่องมือ (Control No. / ID) <span class="text-danger">*</span>
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="ti tabler-barcode"></i></span>
                <input type="text" name="equipment_id" id="attach_equipment_id" class="form-control text-uppercase font-monospace fw-bold"
                  placeholder="เช่น EQ-QC-001 หรือ EQ-MT-008" list="equipDatalist" required onchange="onEquipmentIdChanged(this.value)">
                <datalist id="equipDatalist">
                  <option value="EQ-QC-001">EQ-QC-001 - Vernier Caliper 0-150mm (Mitutoyo)</option>
                  <option value="EQ-QA-015">EQ-QA-015 - Digital Torque Wrench 20-100 Nm (Tohnichi)</option>
                  <option value="EQ-MT-008">EQ-MT-008 - Insulation Tester 1000V (Kyoritsu)</option>
                  @if(!empty($historyItems))
                    @foreach($historyItems as $h)
                      <option value="{{ $h['equipment_id'] }}">{{ $h['equipment_id'] }} - {{ $h['equipment_name'] ?? '' }} ({{ $h['department'] ?? '' }})</option>
                    @endforeach
                  @endif
                </datalist>
              </div>
              <small class="text-muted" style="font-size: 0.72rem;">เลือกรหัสเครื่องมือจากทะเบียน หรือพิมพ์รหัสใหม่</small>
            </div>

            {{-- Department --}}
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold text-dark small mb-1">
                แผนกที่ถือครอง / รับผิดชอบ <span class="text-danger">*</span>
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="ti tabler-building"></i></span>
                <input type="text" name="department" id="attach_department" list="deptDatalist" class="form-control text-uppercase fw-semibold"
                  placeholder="เช่น QA, QC, Maintenance, MP, GR" required>
                <datalist id="deptDatalist">
                  <option value="QA Laboratory">QA Laboratory</option>
                  <option value="QC Production 1">QC Production 1</option>
                  <option value="Maintenance">Maintenance</option>
                  <option value="R&D Engineering">R&D Engineering</option>
                  <option value="MP">MP</option>
                  <option value="GR">GR</option>
                  <option value="GM">GM</option>
                  <option value="LPS">LPS</option>
                </datalist>
              </div>
              <small class="text-muted" style="font-size: 0.72rem;">ระบุฝ่ายหรือแผนกที่ดูแลเครื่องมือวัดชิ้นนี้</small>
            </div>

            {{-- Equipment Name --}}
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold text-dark small mb-1">
                ชื่อเครื่องมือ / ยี่ห้อ / รุ่น (Equipment Name)
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="ti tabler-tool"></i></span>
                <input type="text" name="equipment_name" id="attach_equipment_name" class="form-control"
                  placeholder="เช่น Vernier Caliper 0-150mm (Mitutoyo 530-104)">
              </div>
            </div>

            {{-- Serial Number --}}
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold text-dark small mb-1">
                Serial Number (S/N) <span class="text-danger">*</span>
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="ti tabler-hash"></i></span>
                <input type="text" name="serial_number" id="attach_serial_number" class="form-control font-monospace"
                  placeholder="เช่น SN-7849120 หรือ SN-KY-10294" required>
              </div>
            </div>
          </div>
        </div>

        {{-- Section 2: ข้อมูลใบรับรองและรอบการสอบเทียบ --}}
        <div class="mb-3">
          <div class="d-flex align-items-center gap-2 mb-2 pb-1 border-bottom">
            <i class="ti tabler-certificate text-success fs-5"></i>
            <span class="fw-bold text-dark" style="font-size: 0.95rem;">2. รายละเอียดใบรับรอง (Certificate Details)</span>
          </div>

          <div class="row g-3">
            {{-- Certificate No --}}
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold text-dark small mb-1">
                เลขที่ใบรับรอง (Certificate No.) <span class="text-danger">*</span>
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="ti tabler-file-certificate"></i></span>
                <input type="text" name="certificate_no" id="attach_certificate_no" class="form-control font-monospace fw-bold"
                  placeholder="เช่น CER-2026-0419 หรือ SPR26090297-1" required>
              </div>
              <small class="text-muted" style="font-size: 0.72rem;">ระบุเลขที่รายงานผลการสอบเทียบจาก Lab</small>
            </div>

            {{-- Calibrated By / Notes --}}
            <div class="col-12 col-md-6">
              <label class="form-label fw-bold text-dark small mb-1">
                ห้องปฏิบัติการที่สอบเทียบ / หมายเหตุ (Calibrated By)
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="ti tabler-flask"></i></span>
                <input type="text" name="notes" id="attach_notes" class="form-control"
                  placeholder="เช่น สถาบันมาตรวิทยาแห่งชาติ (NIMT) หรือ External Lab">
              </div>
            </div>

            {{-- Calibration Date --}}
            <div class="col-12 col-md-4">
              <label class="form-label fw-bold text-dark small mb-1">
                วันที่สอบเทียบ (Cer.Date) <span class="text-danger">*</span>
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="ti tabler-calendar"></i></span>
                <input type="date" name="calibration_date" id="attach_calibration_date" class="form-control"
                  value="{{ date('Y-m-d') }}" required onchange="autoCalculateDueDate(this.value)">
              </div>
            </div>

            {{-- Due Date --}}
            <div class="col-12 col-md-4">
              <label class="form-label fw-bold text-dark small mb-1">
                วันครบกำหนด (Due.Date) <span class="text-danger">*</span>
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="ti tabler-calendar-due"></i></span>
                <input type="date" name="due_date" id="attach_due_date" class="form-control"
                  value="{{ date('Y-m-d', strtotime('+1 year')) }}" required>
              </div>
            </div>

            {{-- Status --}}
            <div class="col-12 col-md-4">
              <label class="form-label fw-bold text-dark small mb-1">
                สถานะผลสอบเทียบ
              </label>
              <select name="status" id="attach_status" class="form-select form-select-sm">
                <option value="active" selected>พร้อมใช้งาน (Pass / In-Cal)</option>
                <option value="due_soon">ใกล้ครบกำหนด (Due Soon)</option>
                <option value="overdue">เกินกำหนด (Overdue)</option>
                <option value="repair">ส่งซ่อมบำรุง (Under Repair)</option>
              </select>
            </div>
          </div>
        </div>

        {{-- Section 3: อัปโหลดไฟล์ใบรับรอง (PDF/Image) --}}
        <div>
          <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
            <div class="d-flex align-items-center gap-2">
              <i class="ti tabler-upload text-success fs-5"></i>
              <span class="fw-bold text-dark" style="font-size: 0.95rem;">3. อัปโหลดไฟล์ใบรับรอง (Certificate File)</span>
            </div>
            <span class="badge bg-label-success small" style="font-size: 0.70rem;">รองรับ PDF / JPG / PNG สูงสุด 20MB</span>
          </div>

          {{-- Dropzone Area --}}
          <div class="border border-2 border-dashed rounded-3 p-4 text-center cursor-pointer position-relative"
               id="attachDropzone" onclick="document.getElementById('attach_certificate_file').click()"
               style="background-color: #f8fafc; border-color: #cbd5e1; transition: all 0.2s ease;">
            
            <input type="file" name="certificate_file" id="attach_certificate_file" class="d-none"
                   accept=".pdf,image/png,image/jpeg,image/jpg" onchange="handleAttachFileSelected(this)">
            
            <div id="attachDropzonePrompt">
              <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                   style="width: 48px; height: 48px; background-color: #ecfdf5; color: #059669;">
                <i class="ti tabler-cloud-upload fs-2"></i>
              </div>
              <div class="fw-bold text-dark mb-1" style="font-size: 0.92rem;">
                คลิกเลือกไฟล์ใบรับรอง หรือลากไฟล์มาวางที่นี่
              </div>
              <div class="text-muted small" style="font-size: 0.78rem;">
                ไฟล์เอกสารสแกนจากสถาบันสอบเทียบ (เช่น SPR26090297.pdf)
              </div>
            </div>

            {{-- File Selected Preview --}}
            <div id="attachDropzonePreview" class="d-none py-1">
              <div class="d-inline-flex align-items-center gap-2 py-2 px-3 bg-white border border-success border-opacity-50 rounded-pill shadow-xs">
                <i class="ti tabler-file-check fs-4 text-success"></i>
                <span class="fw-bold text-dark small" id="attachPreviewFileName">certificate.pdf</span>
                <span class="badge bg-light text-muted font-monospace" style="font-size: 0.70rem;" id="attachPreviewFileSize">0 KB</span>
                <button type="button" class="btn btn-sm btn-outline-danger p-0 rounded-circle ms-1 d-inline-flex align-items-center justify-content-center"
                        style="width: 22px; height: 22px;" onclick="event.stopPropagation(); removeAttachSelectedFile();" title="นำไฟล์ออก">
                  <i class="ti tabler-x" style="font-size: 0.75rem;"></i>
                </button>
              </div>
            </div>

          </div>
        </div>

      </div>

      {{-- Modal Footer --}}
      <div class="modal-footer px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
        <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">
          ยกเลิก
        </button>
        <button type="submit" class="btn btn-success px-4 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5" style="background: #10b981; border-color: #10b981;">
          <i class="ti tabler-check fs-5"></i>
          <span>บันทึกและแนบใบรับรอง</span>
        </button>
      </div>

    </form>
  </div>
</div>

<script>
  // Lookup data from history items
  const registeredEquipmentsMap = {
    'EQ-QC-001': { name: 'Vernier Caliper 0-150mm (Mitutoyo 530-104)', serial: 'SN-7849120', dept: 'QC Production 1' },
    'EQ-QA-015': { name: 'Digital Torque Wrench 20-100 Nm (Tohnichi CEM100N3X15D)', serial: 'SN-TQ-99412', dept: 'QA Laboratory' },
    'EQ-MT-008': { name: 'Insulation Tester 1000V (Kyoritsu 3005A)', serial: 'SN-KY-10294', dept: 'Maintenance' },
    @if(!empty($historyItems))
      @foreach($historyItems as $h)
        '{{ strtoupper(trim($h['equipment_id'])) }}': {
          name: '{{ addslashes($h['equipment_name'] ?? '') }}',
          serial: '{{ addslashes($h['serial_number'] ?? '') }}',
          dept: '{{ addslashes($h['department'] ?? '') }}'
        },
      @endforeach
    @endif
  };

  // Open Attach Certificate Modal (with optional prefilled equipment)
  function openAttachCertModal(item = null) {
    const modalEl = document.getElementById('attachCertModal');
    if (!modalEl) return;

    // Reset dropzone
    removeAttachSelectedFile();

    if (item) {
      if (document.getElementById('attach_equipment_id')) document.getElementById('attach_equipment_id').value = item.equipment_id || '';
      if (document.getElementById('attach_equipment_name')) document.getElementById('attach_equipment_name').value = item.equipment_name || '';
      if (document.getElementById('attach_serial_number')) document.getElementById('attach_serial_number').value = item.serial_number || '';
      if (document.getElementById('attach_department')) document.getElementById('attach_department').value = item.department || '';
    } else {
      if (document.getElementById('attach_equipment_id')) document.getElementById('attach_equipment_id').value = '';
      if (document.getElementById('attach_equipment_name')) document.getElementById('attach_equipment_name').value = '';
      if (document.getElementById('attach_serial_number')) document.getElementById('attach_serial_number').value = '';
      if (document.getElementById('attach_department')) document.getElementById('attach_department').value = '';
    }

    if (document.getElementById('attach_certificate_no')) document.getElementById('attach_certificate_no').value = '';
    if (document.getElementById('attach_notes')) document.getElementById('attach_notes').value = '';
    
    // Auto-calculate dates
    const today = new Date().toISOString().split('T')[0];
    if (document.getElementById('attach_calibration_date')) document.getElementById('attach_calibration_date').value = today;
    autoCalculateDueDate(today);

    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
  }

  // Auto-fill equipment info when equipment_id is selected/changed
  function onEquipmentIdChanged(val) {
    const key = (val || '').trim().toUpperCase();
    if (registeredEquipmentsMap[key]) {
      const match = registeredEquipmentsMap[key];
      if (match.name && document.getElementById('attach_equipment_name')) {
        document.getElementById('attach_equipment_name').value = match.name;
      }
      if (match.serial && document.getElementById('attach_serial_number')) {
        document.getElementById('attach_serial_number').value = match.serial;
      }
      if (match.dept && document.getElementById('attach_department')) {
        document.getElementById('attach_department').value = match.dept;
      }
    }
  }

  // Calculate Due Date (+1 Year from Cal Date)
  function autoCalculateDueDate(calDateStr) {
    if (!calDateStr) return;
    try {
      const d = new Date(calDateStr);
      d.setFullYear(d.getFullYear() + 1);
      const dueStr = d.toISOString().split('T')[0];
      const dueInput = document.getElementById('attach_due_date');
      if (dueInput) dueInput.value = dueStr;
    } catch(e) {}
  }

  // File selection preview
  function handleAttachFileSelected(input) {
    const prompt = document.getElementById('attachDropzonePrompt');
    const preview = document.getElementById('attachDropzonePreview');
    const nameEl = document.getElementById('attachPreviewFileName');
    const sizeEl = document.getElementById('attachPreviewFileSize');
    const dropzone = document.getElementById('attachDropzone');

    if (input.files && input.files[0]) {
      const file = input.files[0];
      if (nameEl) nameEl.textContent = file.name;
      if (sizeEl) {
        const sizeKb = Math.round(file.size / 1024);
        sizeEl.textContent = sizeKb > 1024 ? (sizeKb / 1024).toFixed(1) + ' MB' : sizeKb + ' KB';
      }
      if (prompt) prompt.classList.add('d-none');
      if (preview) preview.classList.remove('d-none');
      if (dropzone) {
        dropzone.style.backgroundColor = '#ecfdf5';
        dropzone.style.borderColor = '#10b981';
      }
    }
  }

  // Remove selected file
  function removeAttachSelectedFile() {
    const input = document.getElementById('attach_certificate_file');
    const prompt = document.getElementById('attachDropzonePrompt');
    const preview = document.getElementById('attachDropzonePreview');
    const dropzone = document.getElementById('attachDropzone');

    if (input) input.value = '';
    if (prompt) prompt.classList.remove('d-none');
    if (preview) preview.classList.add('d-none');
    if (dropzone) {
      dropzone.style.backgroundColor = '#f8fafc';
      dropzone.style.borderColor = '#cbd5e1';
    }
  }
</script>
