@php
  $configData = Helper::appClasses();
  $documents = $news['documents'] ?? [];
  if (empty($documents) && ($news['id'] == 101 || $news['id'] == 10)) {
    $documents = [
      [
        'title' => '1. ร่าง มสพร. ว่าด้วยแนวปฏิบัติกระบวนการทางดิจิทัลภาครัฐ – ส่วนที่ 8 เรื่อง เอกสารใบอนุญาตอิเล็กทรอนิกส์ภาครัฐในรูปแบบเอกสารรับรองดิจิทัลและเอกสารสำแดงดิจิทัล เวอร์ชัน 1.0',
        'date' => '15/05/2569',
        'types' => ['pdf'],
        'url' => '#'
      ],
      [
        'title' => '2. ร่าง มสพร. ว่าด้วยมาตรฐานการเชื่อมโยงและแลกเปลี่ยนข้อมูลภาครัฐ แนวปฏิบัติและหลักการพื้นฐานในการออกแบบมาตรฐานการเชื่อมโยงและแลกเปลี่ยนข้อมูลภาครัฐ ด้านความหมายข้อมูล กรณีเอกสารรับรองและเอกสารสำแดงอิเล็กทรอนิกส์ภาครัฐ เวอร์ชัน 1.0',
        'date' => '15/05/2569',
        'types' => ['pdf'],
        'url' => '#'
      ],
      [
        'title' => '3. แบบสำรวจความคิดเห็นฯ (ออนไลน์)',
        'date' => '15/05/2569',
        'types' => ['link'],
        'url' => '#'
      ],
      [
        'title' => '4. แบบสำรวจความคิดเห็นฯ (ออฟไลน์)',
        'date' => '15/05/2569',
        'types' => ['pdf', 'doc'],
        'url' => '#'
      ],
      [
        'title' => '5. คำชี้แจงการสำรวจความคิดเห็นและการคุ้มครองข้อมูลส่วนบุคคล',
        'date' => '15/05/2569',
        'types' => ['pdf'],
        'url' => '#'
      ],
      [
        'title' => '6. กำหนดการงานประชาพิจารณ์',
        'date' => '15/05/2569',
        'types' => ['pdf'],
        'url' => '#'
      ]
    ];
  }

  $currentImg = $news['image'] ?? 'hearing_hero_banner.png';
  $imgSrc = '';
  if (!empty($currentImg) && (str_starts_with($currentImg, 'http://') || str_starts_with($currentImg, 'https://'))) {
    $imgSrc = $currentImg;
  } elseif (!empty($currentImg) && file_exists(public_path('assets/img/portal/' . $currentImg))) {
    $imgSrc = asset('assets/img/portal/' . $currentImg);
  } elseif (!empty($currentImg) && file_exists(public_path($currentImg))) {
    $imgSrc = asset($currentImg);
  } else {
    $imgSrc = asset('assets/img/portal/hearing_hero_banner.png');
  }
@endphp

@extends('layouts/layoutMaster')
@section('title', 'แก้ไขข่าวสารและประกาศ #' . $news['id'] . ' - Document Information Intranet')

@section('page-style')
<style>
  .preview-banner-box {
    width: 100%;
    min-height: 220px;
    max-height: 380px;
    border-radius: 12px;
    border: 2px dashed #cbd5e1;
    overflow: hidden;
    position: relative;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .preview-banner-box img {
    width: 100%;
    height: auto;
    object-fit: cover;
    display: block;
  }
  /* Table styling to make Related Documents form fit perfectly */
  .doc-table-manager {
    width: 100% !important;
    margin-bottom: 0 !important;
    border-collapse: separate;
    border-spacing: 0;
  }
  .doc-table-manager thead th {
    background-color: #f1f5f9 !important;
    color: #1e293b !important;
    font-size: 0.84rem;
    font-weight: 700;
    text-transform: none;
    letter-spacing: 0;
    padding: 0.75rem 0.85rem !important;
    border-bottom: 2px solid #cbd5e1 !important;
    border-top: none !important;
    white-space: nowrap;
  }
  .doc-table-manager tbody td {
    padding: 0.65rem 0.75rem !important;
    vertical-align: middle !important;
    border-bottom: 1px solid #e2e8f0 !important;
    background-color: #ffffff;
  }
  .doc-table-manager tbody tr:hover td {
    background-color: #f8fafc;
  }
  .doc-input-title {
    resize: vertical;
    min-height: 48px;
    font-size: 0.86rem;
    line-height: 1.45;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
  }
  .doc-input-date {
    min-width: 125px;
    max-width: 135px;
    font-size: 0.85rem;
    font-weight: 600;
    text-align: center;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    margin: 0 auto;
  }
  .doc-type-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 0.76rem;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
    margin: 0;
  }
  .doc-type-pill input {
    cursor: pointer;
    margin: 0;
  }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <div>
    <h4 class="fw-bold mb-1 d-flex align-items-center">
      <a href="{{ route('admin-news-index') }}" class="text-secondary text-decoration-none me-2" title="กลับไปหน้ารวมข่าว">
        <i class="ti tabler-arrow-left fs-4"></i>
      </a>
      <span class="badge bg-label-primary p-2 rounded-2 me-2">
        <i class="ti tabler-edit fs-4"></i>
      </span>
      แก้ไขข่าวสารและประกาศ #{{ $news['id'] }}
    </h4>
    <p class="text-muted mb-0 small ps-1">
      จัดการข้อมูลเนื้อหา โปสเตอร์หลัก ปุ่มการกระทำ และตารางเอกสารแนบ ให้ตรงกับหน้าแสดงผลจริง (Frontend Detail Alignment)
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('front-news-detail', $news['id']) }}" target="_blank" class="btn btn-outline-info btn-sm shadow-xs">
      <i class="ti tabler-external-link me-1"></i>ดูหน้าข่าวจริง (Frontend Preview)
    </a>
    <button type="submit" form="newsEditForm" class="btn btn-primary btn-sm shadow-xs">
      <i class="ti tabler-device-floppy me-1"></i>บันทึกการแก้ไข
    </button>
    <a href="{{ route('admin-news-index') }}" class="btn btn-outline-secondary btn-sm">
      <i class="ti tabler-x me-1"></i>ยกเลิก
    </a>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-center mb-4" role="alert">
  <i class="ti tabler-circle-check fs-4 me-2"></i>
  <div>{{ session('success') }}</div>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<form method="POST" action="{{ route('admin-news-update', $news['id']) }}" id="newsEditForm" enctype="multipart/form-data">
  @csrf
  <div class="row g-4">
    <!-- Left Column: Form Fields & Details -->
    <div class="col-lg-8">
      
      <!-- ==========================================
           CARD 1: ข้อมูลเนื้อหาข่าวสาร (Main Content)
           ========================================== -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-bottom py-3 bg-white">
          <div class="d-flex justify-content-between align-items-center">
            <h6 class="card-title mb-0 fw-bold text-heading">
              <i class="ti tabler-file-text me-2 text-primary"></i>1. ข้อมูลหัวข้อและเนื้อหาข่าว (Title & Content)
            </h6>
            <span class="badge bg-label-info font-monospace small">Frontend: Headline & Body</span>
          </div>
        </div>
        <div class="card-body p-4">
          <!-- Title -->
          <div class="mb-3">
            <label class="form-label fw-bold">หัวข้อข่าวสารและประกาศ <span class="text-danger">*</span></label>
            <input type="text" name="title" id="inputTitle" class="form-control form-control-lg fw-semibold" required
                   value="{{ old('title', $news['title'] ?? '') }}"
                   placeholder="ระบุหัวข้อข่าวสาร เช่น การรับฟังความคิดเห็นต่อ (ร่าง) มาตรฐานระบบควบคุมเอกสารสารสนเทศ...">
          </div>

          <!-- Excerpt -->
          <div class="mb-3">
            <label class="form-label fw-bold">บทสรุป / สาระสำคัญย่อ (Excerpt) <span class="text-danger">*</span></label>
            <textarea name="excerpt" id="inputExcerpt" rows="3" class="form-control" required
                      placeholder="สรุปสาระสำคัญสั้นๆ สำหรับแสดงผลในการ์ดหน้าแรกและบทนำ...">{{ old('excerpt', $news['excerpt'] ?? '') }}</textarea>
            <small class="text-muted">ข้อความนี้จะแสดงในการ์ดหน้าแรก และบทนำเกริ่นหัวข้อข่าว</small>
          </div>

          <!-- Full Content / Section: ความเป็นมาและวัตถุประสงค์ -->
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label fw-bold mb-0">รายละเอียดเนื้อหาข่าวฉบับเต็ม / ความเป็นมาและวัตถุประสงค์</label>
              <small class="text-muted"><i class="ti tabler-info-circle me-1"></i>ขึ้นย่อหน้าใหม่ด้วยการกด Enter เว้น 1 บรรทัด</small>
            </div>
            <textarea name="content" id="inputContent" rows="8" class="form-control"
                      placeholder="พิมพ์รายละเอียดเนื้อหา ความเป็นมา และวัตถุประสงค์ฉบับเต็ม...">{{ old('content', $news['content'] ?? $news['excerpt'] ?? '') }}</textarea>
          </div>

          <!-- Reference Document & Meeting Link -->
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold">รหัสเอกสารอ้างอิง (Ref. Document)</label>
              <div class="input-group">
                <span class="input-group-text bg-light"><i class="ti tabler-file-certificate"></i></span>
                <input type="text" name="ref_doc" id="inputRefDoc" class="form-control" 
                       value="{{ old('ref_doc', $news['ref_doc'] ?? '') }}" placeholder="เช่น ร่างมาตรฐาน มสพร. 2569">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">ลิงก์เปิดเอกสาร (Ref. Link URL)</label>
              <div class="input-group">
                <span class="input-group-text bg-light"><i class="ti tabler-link"></i></span>
                <input type="text" name="ref_link" class="form-control" 
                       value="{{ old('ref_link', $news['ref_link'] ?? '') }}" placeholder="เช่น /news/detail/10">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">ลิงก์เข้าร่วมงาน / ประชุม (Meeting Link)</label>
              <div class="input-group">
                <span class="input-group-text bg-light text-success"><i class="ti tabler-video"></i></span>
                <input type="text" name="meeting_link" class="form-control font-monospace" 
                       value="{{ old('meeting_link', $news['meeting_link'] ?? '') }}" placeholder="https://teams.microsoft.com/...">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ==========================================
           CARD 2: รูปภาพโปสเตอร์ / แบนเนอร์หัวข่าว (Hero Poster Banner)
           ========================================== -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-bottom py-3 bg-white">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="card-title mb-0 fw-bold text-heading">
              <i class="ti tabler-photo me-2 text-primary"></i>2. โปสเตอร์และแบนเนอร์หัวข่าว (Hero Poster Banner)
            </h6>
            <span class="badge bg-label-success" id="activeImageBadge">
              <i class="ti tabler-circle-check me-1"></i>รูปภาพที่ใช้งานอยู่: <span id="activeImageName">{{ $currentImg }}</span>
            </span>
          </div>
        </div>
        <div class="card-body p-4">
          <!-- Preview Box -->
          <div class="preview-banner-box mb-3 shadow-xs" id="bannerPreviewContainer">
            <img src="{{ $imgSrc }}" id="bannerPreviewImg" alt="Poster Preview" />
          </div>

          <!-- Upload Box -->
          <div class="p-3 border rounded-3 bg-light">
            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
              <div>
                <span class="fw-bold text-heading d-block">
                  <i class="ti tabler-upload me-1 text-primary"></i>อัปโหลดไฟล์รูปภาพโปสเตอร์ใหม่ (Upload Image)
                </span>
                <small class="text-muted">เลือกรูปภาพจากเครื่องคอมพิวเตอร์ของคุณเพื่อใช้เป็นรูปโปสเตอร์หลัก (JPG, PNG, WEBP)</small>
              </div>
              <span class="badge bg-label-info font-monospace">สัดส่วน 16:9 แนวนอน</span>
            </div>
            <div class="input-group">
              <input type="file" name="image_file" id="imageFileInput" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
              <button class="btn btn-outline-secondary" type="button" onclick="resetImageSelection()" title="ยกเลิกไฟล์ที่เลือก">
                <i class="ti tabler-x"></i>
              </button>
            </div>
            <input type="hidden" name="image" id="imageUrlInput" value="{{ old('image', $news['image'] ?? 'hearing_hero_banner.png') }}">
            <div id="fileSelectedNotice" class="mt-2 text-success small fw-semibold" style="display: none;">
              <i class="ti tabler-circle-check me-1"></i>เลือกไฟล์ใหม่แล้ว: <span id="selectedFileName"></span> (แสดงตัวอย่างทันที)
            </div>
          </div>
        </div>
      </div>

      <!-- ==========================================
           CARD 3: ตารางเอกสารและสิ่งที่เกี่ยวข้อง (Related Documents Manager)
           ========================================== -->
      <div class="card border-0 shadow-sm mb-4" id="relatedDocsCard">
        <div class="card-header border-bottom py-3 bg-white">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
              <h6 class="card-title mb-0 fw-bold text-heading">
                <i class="ti tabler-paperclip me-2 text-primary"></i>3. เอกสารและสิ่งที่เกี่ยวข้อง (Related Documents Table)
              </h6>
              <small class="text-muted">ตารางแสดงรายการเอกสารดาวน์โหลดและลิงก์แนบ สอดคล้องกับตารางหน้าบ้านเป๊ะๆ</small>
            </div>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="addDocRow()">
                <i class="ti tabler-plus me-1"></i>เพิ่มเอกสารแนบ
              </button>
              <button type="button" class="btn btn-sm btn-outline-secondary" onclick="loadDefaultDocsTemplate()" title="โหลดตัวอย่างเอกสาร 6 รายการ">
                <i class="ti tabler-restore me-1"></i>โหลดแม่แบบ 6 รายการ
              </button>
            </div>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0 doc-table-manager no-datatable" id="docsTable">
              <thead>
                <tr>
                  <th style="width: 5%;" class="text-center">#</th>
                  <th style="width: 41%;">รายการ (ชื่อเอกสาร / คำอธิบาย)</th>
                  <th style="width: 15%;" class="text-center">วันที่นำเข้า</th>
                  <th style="width: 17%;">ประเภทไอคอน</th>
                  <th style="width: 17%;">ลิงก์ / URL ไฟล์</th>
                  <th style="width: 5%;" class="text-center">ลบ</th>
                </tr>
              </thead>
              <tbody id="docsTableBody">
                @forelse($documents as $idx => $doc)
                <tr class="doc-row" id="doc_row_{{ $idx }}">
                  <td class="text-center">
                    <span class="badge bg-label-secondary font-monospace doc-row-num">{{ $loop->iteration }}</span>
                  </td>
                  <td>
                    <textarea name="doc_title[]" class="form-control form-control-sm doc-input-title" rows="2" required placeholder="เช่น 1. ร่าง มสพร. ว่าด้วยแนวปฏิบัติ...">{{ $doc['title'] ?? '' }}</textarea>
                  </td>
                  <td class="text-center">
                    <input type="text" name="doc_date[]" class="form-control form-control-sm doc-input-date font-monospace" value="{{ $doc['date'] ?? date('d/m/Y') }}" placeholder="15/05/2569">
                  </td>
                  <td>
                    @php
                      $types = is_array($doc['types'] ?? null) ? $doc['types'] : ['pdf'];
                    @endphp
                    <div class="d-flex flex-column gap-1">
                      <label class="doc-type-pill text-danger bg-label-danger">
                        <input class="form-check-input" type="checkbox" name="doc_type_pdf[{{ $idx }}]" value="1" {{ in_array('pdf', $types) ? 'checked' : '' }}>
                        <i class="ti tabler-file-type-pdf fs-6"></i> PDF
                      </label>
                      <label class="doc-type-pill text-primary bg-label-primary">
                        <input class="form-check-input" type="checkbox" name="doc_type_doc[{{ $idx }}]" value="1" {{ (in_array('doc', $types) || in_array('docx', $types)) ? 'checked' : '' }}>
                        <i class="ti tabler-file-type-doc fs-6"></i> Word
                      </label>
                      <label class="doc-type-pill text-secondary bg-label-secondary">
                        <input class="form-check-input" type="checkbox" name="doc_type_link[{{ $idx }}]" value="1" {{ in_array('link', $types) ? 'checked' : '' }}>
                        <i class="ti tabler-link fs-6"></i> Link
                      </label>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex flex-column gap-1">
                      <div class="input-group input-group-sm">
                        <span class="input-group-text px-2 bg-light text-muted"><i class="ti tabler-link"></i></span>
                        <input type="text" name="doc_url[]" class="form-control form-control-sm font-monospace" value="{{ $doc['url'] ?? '#' }}" placeholder="URL หรือ #">
                      </div>
                      <input type="file" name="doc_file[{{ $idx }}]" class="form-control form-control-sm" style="font-size: 0.72rem; padding: 0.25rem 0.4rem;" title="อัปโหลดไฟล์จากเครื่อง (ถ้ามี)">
                    </div>
                  </td>
                  <td class="text-center">
                    <button type="button" class="btn btn-sm btn-icon btn-label-danger rounded-circle shadow-xs" onclick="removeDocRow(this)" title="ลบรายการนี้">
                      <i class="ti tabler-trash fs-5"></i>
                    </button>
                  </td>
                </tr>
                @empty
                <tr id="emptyDocRow">
                  <td colspan="6" class="text-center py-4 text-muted">
                    <i class="ti tabler-file-off display-6 d-block mb-2 text-secondary"></i>
                    ยังไม่มีเอกสารแนบ คลิกปุ่ม "เพิ่มเอกสารแนบ" หรือ "โหลดแม่แบบ 6 รายการ" เพื่อเริ่มต้น
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer bg-light py-2 px-3 border-top d-flex justify-content-between align-items-center">
          <small class="text-muted"><i class="ti tabler-info-circle me-1"></i>ติ๊กเลือกประเภทไอคอนเพื่อแสดงสัญลักษณ์ในหน้าเว็บจริง (สามารถเลือกพร้อมกันได้ เช่น PDF + Word)</small>
          <button type="button" class="btn btn-sm btn-primary" onclick="addDocRow()">
            <i class="ti tabler-plus me-1"></i>เพิ่มแถวใหม่
          </button>
        </div>
      </div>

    </div>

    <!-- Right Column: Settings & Frontend Alignment Guide -->
    <div class="col-lg-4">

      <!-- ==========================================
           CARD 4: การเผยแพร่ & คุณสมบัติข่าว
           ========================================== -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-bottom py-3 bg-white">
          <h6 class="card-title mb-0 fw-bold text-heading">
            <i class="ti tabler-settings me-2 text-primary"></i>4. การเผยแพร่ & สถานะ
          </h6>
        </div>
        <div class="card-body p-4">
          <!-- Category -->
          <div class="mb-3">
            <label class="form-label fw-semibold">หมวดหมู่ข่าวสาร <span class="text-danger">*</span></label>
            <select name="category" id="inputCategory" class="form-select" required>
              <option value="hearing" {{ ($news['category'] ?? '') === 'hearing' ? 'selected' : '' }}>📢 ประชาพิจารณ์ (Public Hearing)</option>
              <option value="policy" {{ ($news['category'] ?? '') === 'policy' ? 'selected' : '' }}>🏛️ นโยบายและกิจกรรม (Policy)</option>
              <option value="effective" {{ ($news['category'] ?? '') === 'effective' ? 'selected' : '' }}>📄 ประกาศบังคับใช้เอกสาร (Effective)</option>
              <option value="training" {{ ($news['category'] ?? '') === 'training' ? 'selected' : '' }}>🎓 การอบรมพัฒนา (Training)</option>
              <option value="form" {{ ($news['category'] ?? '') === 'form' ? 'selected' : '' }}>📝 แบบฟอร์มใหม่ (Forms)</option>
              <option value="audit" {{ ($news['category'] ?? '') === 'audit' ? 'selected' : '' }}>📋 ตรวจประเมินคุณภาพ (Audit)</option>
              <option value="executive" {{ ($news['category'] ?? '') === 'executive' ? 'selected' : '' }}>👥 ข่าวกิจกรรมฝ่ายบริหาร (Executive)</option>
            </select>
          </div>

          <!-- Author -->
          <div class="mb-3">
            <label class="form-label fw-semibold">ผู้ประกาศ / หน่วยงาน <span class="text-danger">*</span></label>
            <input type="text" name="author" id="inputAuthor" class="form-control" required
                   value="{{ old('author', $news['author'] ?? 'ฝ่ายมาตรฐานดิจิทัล บริษัท Kumwell') }}">
          </div>

          <!-- Date -->
          <div class="mb-3">
            <label class="form-label fw-semibold">วันที่ประกาศ</label>
            <input type="text" name="date" class="form-control" value="{{ old('date', $news['date'] ?? date('d M Y')) }}">
          </div>

          <!-- Views Statistics -->
          <div class="mb-3 p-3 border rounded-3 bg-light d-flex justify-content-between align-items-center">
            <div>
              <span class="text-muted small d-block">ยอดการเข้าชม (Views)</span>
              <h5 class="mb-0 fw-bold text-heading">
                <i class="ti tabler-eye text-primary me-1"></i>{{ number_format($news['views'] ?? 0) }} ครั้ง
              </h5>
            </div>
            <span class="badge bg-label-info">สถิติจริง</span>
          </div>

          <!-- Icon Picker -->
          <div class="mb-3">
            <label class="form-label fw-semibold">ไอคอนประจำข่าว</label>
            <select name="icon" id="inputIcon" class="form-select">
              <option value="tabler-speakerphone" {{ ($news['icon'] ?? '') === 'tabler-speakerphone' ? 'selected' : '' }}>📢 ประชาพิจารณ์ (Speakerphone)</option>
              <option value="tabler-shield-check" {{ ($news['icon'] ?? '') === 'tabler-shield-check' ? 'selected' : '' }}>🛡️ มาตรฐานดิจิทัล (Shield Check)</option>
              <option value="tabler-file-certificate" {{ ($news['icon'] ?? '') === 'tabler-file-certificate' ? 'selected' : '' }}>📄 ประกาศเอกสาร (Certificate)</option>
              <option value="tabler-school" {{ ($news['icon'] ?? '') === 'tabler-school' ? 'selected' : '' }}>🎓 การอบรม (School / Training)</option>
              <option value="tabler-file-text" {{ ($news['icon'] ?? '') === 'tabler-file-text' ? 'selected' : '' }}>📝 แบบฟอร์ม (Form / File Text)</option>
              <option value="tabler-clipboard-check" {{ ($news['icon'] ?? '') === 'tabler-clipboard-check' ? 'selected' : '' }}>📋 ตรวจประเมิน (Audit Checklist)</option>
              <option value="tabler-users" {{ ($news['icon'] ?? '') === 'tabler-users' ? 'selected' : '' }}>👥 ฝ่ายบริหาร (Users / Executive)</option>
              <option value="tabler-shield-lock" {{ ($news['icon'] ?? '') === 'tabler-shield-lock' ? 'selected' : '' }}>🔒 นโยบายความปลอดภัย (Security / Policy)</option>
              <option value="tabler-award" {{ ($news['icon'] ?? '') === 'tabler-award' ? 'selected' : '' }}>🏆 รางวัล / มาตรฐาน (Award / Cert)</option>
            </select>
          </div>

          <!-- Status -->
          <div class="mb-3">
            <label class="form-label fw-semibold">สถานะการเผยแพร่</label>
            <div class="d-flex gap-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="status" id="statusPub" value="published"
                       {{ ($news['status'] ?? 'published') === 'published' ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold text-success" for="statusPub">
                  <i class="ti tabler-circle-check me-1"></i>เผยแพร่
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="status" id="statusDraft" value="draft"
                       {{ ($news['status'] ?? 'published') === 'draft' ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold text-secondary" for="statusDraft">
                  <i class="ti tabler-clock me-1"></i>ฉบับร่าง
                </label>
              </div>
            </div>
          </div>

          <!-- Featured Checkbox -->
          <div class="form-check form-switch mb-3 p-3 bg-light rounded-3">
            <input class="form-check-input ms-0 me-2" type="checkbox" name="featured" id="inputFeatured" value="1"
                   {{ !empty($news['featured']) ? 'checked' : '' }}>
            <label class="form-check-label fw-bold text-heading" for="inputFeatured">
              ปักหมุดเป็น "ข่าวเด่น" (Featured Hero)
            </label>
            <small class="text-muted d-block mt-1">แสดงเป็นแบนเนอร์ใหญ่ในหน้าหลักและหน้าศูนย์รวมข่าวสาร</small>
          </div>

          <!-- Submit Buttons -->
          <div class="d-grid gap-2 pt-2">
            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
              <i class="ti tabler-device-floppy me-1"></i>บันทึกการแก้ไขทั้งหมด
            </button>
            <a href="{{ route('admin-news-index') }}" class="btn btn-label-secondary">ยกเลิกและย้อนกลับ</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</form>
@endsection

@section('page-script')
<script>
  let docIndexCounter = {{ count($documents) }};
  const originalImgSrc = '{{ $imgSrc }}';
  const originalImgName = '{{ $currentImg }}';

  function resetImageSelection() {
    const fileInput = document.getElementById('imageFileInput');
    if (fileInput) fileInput.value = '';
    document.getElementById('bannerPreviewImg').src = originalImgSrc;
    const activeName = document.getElementById('activeImageName');
    if (activeName) activeName.textContent = originalImgName;
    document.getElementById('imageUrlInput').value = originalImgName;
    const notice = document.getElementById('fileSelectedNotice');
    if (notice) notice.style.display = 'none';
  }

  document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('imageFileInput');
    const urlInput = document.getElementById('imageUrlInput');
    const previewImg = document.getElementById('bannerPreviewImg');

    if (fileInput) {
      fileInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
          const file = this.files[0];
          const reader = new FileReader();
          reader.onload = function (e) {
            previewImg.src = e.target.result;
          };
          reader.readAsDataURL(file);

          const notice = document.getElementById('fileSelectedNotice');
          const nameSpan = document.getElementById('selectedFileName');
          if (notice && nameSpan) {
            nameSpan.textContent = file.name;
            notice.style.display = 'block';
          }
          const activeName = document.getElementById('activeImageName');
          if (activeName) {
            activeName.textContent = file.name + ' (เลือกใหม่)';
          }
        }
      });
    }

    if (urlInput) {
      urlInput.addEventListener('input', function () {
        const val = this.value.trim();
        if (val.startsWith('http://') || val.startsWith('https://')) {
          previewImg.src = val;
        } else if (val) {
          previewImg.src = '{{ asset("assets/img/portal") }}/' + val;
        }
      });
    }
  });

  function reindexDocRows() {
    const rows = document.querySelectorAll('#docsTableBody tr.doc-row');
    rows.forEach((row, idx) => {
      const numSpan = row.querySelector('.doc-row-num');
      if (numSpan) {
        numSpan.textContent = idx + 1;
      }
    });
  }

  function addDocRow(title = '', date = '{{ date("d/m/Y") }}', types = ['pdf'], url = '#') {
    const emptyRow = document.getElementById('emptyDocRow');
    if (emptyRow) {
      emptyRow.remove();
    }

    const tbody = document.getElementById('docsTableBody');
    const newIdx = docIndexCounter++;
    const isPdf = types.includes('pdf') ? 'checked' : '';
    const isDoc = (types.includes('doc') || types.includes('docx')) ? 'checked' : '';
    const isLink = types.includes('link') ? 'checked' : '';

    const tr = document.createElement('tr');
    tr.className = 'doc-row';
    tr.id = 'doc_row_' + newIdx;
    tr.innerHTML = `
      <td class="text-center">
        <span class="badge bg-label-secondary font-monospace doc-row-num">1</span>
      </td>
      <td>
        <textarea name="doc_title[]" class="form-control form-control-sm doc-input-title" rows="2" required placeholder="ชื่อเอกสารหรือรายการ...">${title}</textarea>
      </td>
      <td class="text-center">
        <input type="text" name="doc_date[]" class="form-control form-control-sm doc-input-date font-monospace" value="${date}" placeholder="15/05/2569">
      </td>
      <td>
        <div class="d-flex flex-column gap-1">
          <label class="doc-type-pill text-danger bg-label-danger">
            <input class="form-check-input" type="checkbox" name="doc_type_pdf[${newIdx}]" value="1" ${isPdf}>
            <i class="ti tabler-file-type-pdf fs-6"></i> PDF
          </label>
          <label class="doc-type-pill text-primary bg-label-primary">
            <input class="form-check-input" type="checkbox" name="doc_type_doc[${newIdx}]" value="1" ${isDoc}>
            <i class="ti tabler-file-type-doc fs-6"></i> Word
          </label>
          <label class="doc-type-pill text-secondary bg-label-secondary">
            <input class="form-check-input" type="checkbox" name="doc_type_link[${newIdx}]" value="1" ${isLink}>
            <i class="ti tabler-link fs-6"></i> Link
          </label>
        </div>
      </td>
      <td>
        <div class="d-flex flex-column gap-1">
          <div class="input-group input-group-sm">
            <span class="input-group-text px-2 bg-light text-muted"><i class="ti tabler-link"></i></span>
            <input type="text" name="doc_url[]" class="form-control form-control-sm font-monospace" value="${url}" placeholder="URL หรือ #">
          </div>
          <input type="file" name="doc_file[${newIdx}]" class="form-control form-control-sm" style="font-size: 0.72rem; padding: 0.25rem 0.4rem;" title="อัปโหลดไฟล์">
        </div>
      </td>
      <td class="text-center">
        <button type="button" class="btn btn-sm btn-icon btn-label-danger rounded-circle shadow-xs" onclick="removeDocRow(this)" title="ลบรายการนี้">
          <i class="ti tabler-trash fs-5"></i>
        </button>
      </td>
    `;
    tbody.appendChild(tr);
    reindexDocRows();
  }

  function removeDocRow(btn) {
    const row = btn.closest('tr');
    if (row) {
      row.remove();
    }
    reindexDocRows();
    const tbody = document.getElementById('docsTableBody');
    if (tbody.children.length === 0) {
      tbody.innerHTML = `
        <tr id="emptyDocRow">
          <td colspan="6" class="text-center py-4 text-muted">
            <i class="ti tabler-file-off display-6 d-block mb-2 text-secondary"></i>
            ยังไม่มีเอกสารแนบ คลิกปุ่ม "เพิ่มเอกสารแนบ" หรือ "โหลดแม่แบบ 6 รายการ" เพื่อเริ่มต้น
          </td>
        </tr>
      `;
    }
  }

  function loadDefaultDocsTemplate() {
    if (!confirm('ต้องการโหลดรายการเอกสารมาตรฐาน 6 รายการจากประชาพิจารณ์หรือไม่? (รายการเดิมจะถูกแทนที่)')) {
      return;
    }
    const tbody = document.getElementById('docsTableBody');
    tbody.innerHTML = '';
    docIndexCounter = 0;

    const templates = [
      {
        title: '1. ร่าง มสพร. ว่าด้วยแนวปฏิบัติกระบวนการทางดิจิทัลภาครัฐ – ส่วนที่ 8 เรื่อง เอกสารใบอนุญาตอิเล็กทรอนิกส์ภาครัฐในรูปแบบเอกสารรับรองดิจิทัลและเอกสารสำแดงดิจิทัล เวอร์ชัน 1.0',
        date: '15/05/2569',
        types: ['pdf'],
        url: '#'
      },
      {
        title: '2. ร่าง มสพร. ว่าด้วยมาตรฐานการเชื่อมโยงและแลกเปลี่ยนข้อมูลภาครัฐ แนวปฏิบัติและหลักการพื้นฐานในการออกแบบมาตรฐานการเชื่อมโยงและแลกเปลี่ยนข้อมูลภาครัฐ ด้านความหมายข้อมูล กรณีเอกสารรับรองและเอกสารสำแดงอิเล็กทรอนิกส์ภาครัฐ เวอร์ชัน 1.0',
        date: '15/05/2569',
        types: ['pdf'],
        url: '#'
      },
      {
        title: '3. แบบสำรวจความคิดเห็นฯ (ออนไลน์)',
        date: '15/05/2569',
        types: ['link'],
        url: '#'
      },
      {
        title: '4. แบบสำรวจความคิดเห็นฯ (ออฟไลน์)',
        date: '15/05/2569',
        types: ['pdf', 'doc'],
        url: '#'
      },
      {
        title: '5. คำชี้แจงการสำรวจความคิดเห็นและการคุ้มครองข้อมูลส่วนบุคคล',
        date: '15/05/2569',
        types: ['pdf'],
        url: '#'
      },
      {
        title: '6. กำหนดการงานประชาพิจารณ์',
        date: '15/05/2569',
        types: ['pdf'],
        url: '#'
      }
    ];

    templates.forEach(item => {
      addDocRow(item.title, item.date, item.types, item.url);
    });
  }
</script>
@endsection
