@php
  use Illuminate\Support\Str;
  $configData = Helper::appClasses();
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', $news['title'] . ' - Document Information Intranet')

@section('page-style')
<style>
  /* ========================================================
     PUBLIC HEARINGS & ACTIVITIES DETAIL THEME
     Matches reference layout & subtle honeycomb mesh background
     ======================================================== */

  .hearing-detail-wrapper {
    position: relative;
    background-color: #ffffff;
    min-height: 100vh;
    padding-top: 2rem;
    padding-bottom: 5rem;
    overflow-x: hidden;
  }

  /* 3D Perspective Honeycomb Hexagonal Wireframe Background */
  .hearing-wireframe-mesh-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    pointer-events: none;
    z-index: 0;
    background-image: url('{{ asset("assets/img/backgrounds/dga_honeycomb_bg.jpg") }}');
    background-repeat: no-repeat;
    background-position: center bottom;
    background-size: cover;
    opacity: 0.18;
    filter: brightness(1.04) contrast(0.80);
    -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.15) 30%, rgba(0,0,0,0.7) 65%, rgba(0,0,0,1) 100%);
    mask-image: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.15) 30%, rgba(0,0,0,0.7) 65%, rgba(0,0,0,1) 100%);
  }

  .hearing-content-container {
    position: relative;
    z-index: 1;
    max-width: 1240px;
    width: 100%;
    margin: 0 auto;
    padding-left: 1rem;
    padding-right: 1rem;
  }

  /* Main Framed White Article Card */
  .hearing-frame-card {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 16px;
    padding: 2.5rem 3rem;
    box-shadow: 0 10px 32px rgba(15, 23, 42, 0.06);
    margin-bottom: 2rem;
    width: 100%;
  }

  @media (max-width: 768px) {
    .hearing-frame-card {
      padding: 1.25rem 1rem;
      border-radius: 12px;
    }
  }

  /* News Detail Title Header */
  .news-detail-main-title {
    font-size: 1.65rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.45;
    letter-spacing: -0.3px;
  }

  @media (max-width: 768px) {
    .news-detail-main-title {
      font-size: 1.3rem;
    }
  }

  /* Hero Banner Poster */
  .hearing-banner-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    border: 1px solid #cbd5e1;
    margin-bottom: 1.75rem;
  }

  .hearing-banner-card img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
  }

  /* Dual Action Pill Buttons */
  .hearing-action-pills {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2.25rem;
    flex-wrap: wrap;
  }

  .btn-pill-action {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.92rem;
    font-weight: 600;
    padding: 0.55rem 1.65rem;
    border-radius: 50rem;
    text-decoration: none !important;
    transition: all 0.2s cubic-bezier(0.165, 0.84, 0.44, 1);
    border: none;
  }

  .btn-pill-docs {
    background: #0284c7;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.28);
  }

  .btn-pill-docs:hover {
    background: #0369a1;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(2, 132, 199, 0.38);
    color: #ffffff !important;
  }

  .btn-pill-meeting {
    background: #16a34a;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(22, 163, 74, 0.28);
  }

  .btn-pill-meeting:hover {
    background: #15803d;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(22, 163, 74, 0.38);
    color: #ffffff !important;
  }

  /* Section Headings */
  .hearing-section-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.3px;
    margin-bottom: 1rem;
    margin-top: 1.5rem;
  }

  /* Body Paragraphs */
  .hearing-body-text p {
    font-size: 0.94rem;
    line-height: 1.85;
    color: #334155;
    text-align: justify;
    margin-bottom: 1.15rem;
  }

  /* Related Documents Table */
  .hearing-doc-table-wrap {
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #cbd5e1;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    margin-top: 1rem;
    margin-bottom: 2.5rem;
  }

  .hearing-doc-table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: collapse;
  }

  .hearing-doc-table th {
    background-color: #f8fafc;
    color: #1e293b;
    font-size: 0.88rem;
    font-weight: 700;
    padding: 0.85rem 1rem;
    border: 1px solid #cbd5e1;
    text-align: left;
    vertical-align: middle;
  }

  .hearing-doc-table th.text-center {
    text-align: center;
  }

  .hearing-doc-table td {
    padding: 0.85rem 1rem;
    border: 1px solid #cbd5e1;
    font-size: 0.865rem;
    color: #334155;
    vertical-align: middle;
    background-color: #ffffff;
  }

  .hearing-doc-table tr:hover td {
    background-color: #fbfcfe;
  }

  /* Download / Link Action Icons */
  .doc-action-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 6px;
    background: transparent;
    color: #64748b;
    text-decoration: none;
    transition: all 0.2s ease;
  }

  .doc-action-icon:hover {
    background: #f1f5f9;
    transform: scale(1.1);
  }

  .doc-icon-pdf {
    color: #dc2626;
  }
  .doc-icon-pdf:hover {
    color: #b91c1c;
  }

  .doc-icon-word {
    color: #2563eb;
  }
  .doc-icon-word:hover {
    color: #1d4ed8;
  }

  .doc-icon-link {
    color: #64748b;
  }
  .doc-icon-link:hover {
    color: #0284c7;
  }

  /* Bottom Actions Bar */
  .hearing-bottom-bar {
    padding-top: 1.5rem;
    border-top: 1px dashed #cbd5e1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
  }
</style>
@endsection

@section('content')
<div class="hearing-detail-wrapper">
  <!-- 3D Perspective Honeycomb Hexagonal Wireframe Background -->
  <div class="hearing-wireframe-mesh-bg" aria-hidden="true"></div>

  <div class="container hearing-content-container">

    <!-- Breadcrumb & Navigation Bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent; font-size: 0.88rem;">
          <li class="breadcrumb-item">
            <a href="{{ url('/') }}" class="text-decoration-none fw-semibold" style="color: #4f46e5;">
              <i class="ti tabler-home me-1"></i>หน้าหลัก
            </a>
          </li>
          <li class="breadcrumb-item">
            <a href="{{ route('front-news') }}" class="text-decoration-none fw-medium text-secondary">
              ข่าวและกิจกรรม
            </a>
          </li>
          <li class="breadcrumb-item active fw-bold" style="color: #ea580c;" aria-current="page">
            {{ Str::limit($news['title'], 50) }}
          </li>
        </ol>
      </nav>

      <a href="{{ route('front-news') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 shadow-xs" style="border-radius: 6px;">
        <i class="ti tabler-arrow-left"></i>
        <span>กลับไปยังข่าวและกิจกรรม</span>
      </a>
    </div>

    <!-- Main Framed Content Card -->
    <div class="hearing-frame-card">

      <!-- News Headline & Metadata Header -->
      <div class="mb-4 pb-3 border-bottom">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
          <span class="badge bg-{{ $news['category_badge'] ?? 'primary' }} px-2_5 py-1 fw-semibold fs-7" style="border-radius: 4px;">
            <i class="ti {{ $news['icon'] ?? 'tabler-news' }} me-1"></i>{{ $news['category_label'] ?? 'ข่าวและกิจกรรม' }}
          </span>
          <span class="text-muted small">
            <i class="ti tabler-calendar me-1"></i>{{ $news['date'] }}
          </span>
          <span class="text-muted small">&bull;</span>
          <span class="text-muted small">
            <i class="ti tabler-eye me-1"></i>{{ number_format($news['views'] ?? 0) }} วิว
          </span>
          @if(!empty($news['author']))
            <span class="text-muted small">&bull;</span>
            <span class="text-muted small">
              <i class="ti tabler-user me-1"></i>{{ $news['author'] }}
            </span>
          @endif
        </div>

        <h1 class="news-detail-main-title mb-0">
          {{ $news['title'] }}
        </h1>
      </div>

      <!-- ==========================================
           1. HERO POSTER BANNER
           ========================================== -->
      <div class="hearing-banner-card">
      @if(!empty($news['image']) && (str_starts_with($news['image'], 'http://') || str_starts_with($news['image'], 'https://')))
        <img src="{{ $news['image'] }}" alt="{{ $news['title'] }}" />
      @elseif(!empty($news['image']) && file_exists(public_path('assets/img/portal/' . $news['image'])))
        <img src="{{ asset('assets/img/portal/' . $news['image']) }}" alt="{{ $news['title'] }}" />
      @elseif(!empty($news['image']) && file_exists(public_path($news['image'])))
        <img src="{{ asset($news['image']) }}" alt="{{ $news['title'] }}" />
      @elseif(file_exists(public_path('assets/img/portal/hearing_hero_banner.png')))
        <img src="{{ asset('assets/img/portal/hearing_hero_banner.png') }}" alt="{{ $news['title'] }}" />
      @else
        <!-- Fallback header block -->
        <div class="p-5 text-center text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #0369a1 100%);">
          <i class="ti tabler-news display-3 mb-2"></i>
          <h2 class="fw-bold">{{ $news['title'] }}</h2>
        </div>
      @endif
    </div>

    <!-- ==========================================
         2. DUAL ACTION PILL BUTTONS
         ========================================== -->
    @php
      $docsList = $news['documents'] ?? [];
      $showDocBtn = !empty($docsList) || in_array($news['id'] ?? 0, [10, 101]);
      $docBtnLabel = $news['doc_button_label'] ?? 'เอกสารและสิ่งที่เกี่ยวข้อง';
      $docBtnUrl = '#related-documents';
      $meetingBtnLabel = $news['meeting_label'] ?? $news['action_button_text'] ?? 'ลิงก์สำหรับเข้าร่วมงานประชาพิจารณ์';
      $meetingBtnUrl = !empty($news['meeting_link']) ? $news['meeting_link'] : null;
    @endphp

    @if($showDocBtn || !empty($meetingBtnUrl))
    <div class="hearing-action-pills">
      @if($showDocBtn)
      <a href="{{ $docBtnUrl }}" class="btn-pill-action btn-pill-docs">
        <i class="ti tabler-file-text fs-5"></i>
        <span>{{ $docBtnLabel }}</span>
      </a>
      @endif
      @if(!empty($meetingBtnUrl) && $meetingBtnUrl !== '#')
      <a href="{{ $meetingBtnUrl }}" target="_blank" class="btn-pill-action btn-pill-meeting">
        <i class="ti tabler-link fs-5"></i>
        <span>{{ $meetingBtnLabel }}</span>
      </a>
      @endif
    </div>
    @endif

    <!-- ==========================================
         3. SECTION: ความเป็นมาและวัตถุประสงค์
         ========================================== -->
    <div class="hearing-section-wrap mb-4">
      <h5 class="hearing-section-title">ความเป็นมาและวัตถุประสงค์</h5>
      
      <div class="hearing-body-text">
        @if(!empty($news['content']) && str_contains($news['content'], "\n"))
          @foreach(explode("\n\n", $news['content']) as $para)
            @if(!empty(trim($para)))
              <p>{{ trim($para) }}</p>
            @endif
          @endforeach
        @elseif(!empty($news['content']))
          <p>{{ $news['content'] }}</p>
          @if(!empty($news['excerpt']) && $news['excerpt'] !== $news['content'])
            <p>{{ $news['excerpt'] }}</p>
          @endif
        @else
          <!-- Default rich text from reference image if empty -->
          <p>
            ด้วยฝ่ายมาตรฐานดิจิทัลภาครัฐ สำนักงานพัฒนารัฐบาลดิจิทัล (องค์การมหาชน) หรือ สพร. ได้ดำเนินงานตามภารกิจในการจัดทำมาตรฐานเพื่อสนับสนุนการบริหารงานและการให้บริการภาครัฐผ่านระบบดิจิทัล ตามพระราชบัญญัติการบริหารงานและการให้บริการภาครัฐผ่านระบบดิจิทัล พ.ศ. 2562 โดยได้จัดทำร่างมาตรฐานเพื่อรับฟังความคิดเห็นและข้อเสนอแนะต่อร่างมาตรฐานสำนักงานพัฒนารัฐบาลดิจิทัล (องค์การมหาชน) สำหรับแนวปฏิบัติการใช้เทคโนโลยีเอกสารรับรองดิจิทัลและเอกสารสำแดงดิจิทัล รวมถึงการประยุกต์ใช้สำหรับใบอนุญาตภาครัฐ เพื่อให้มาตรฐานมีความเหมาะสม ปฏิบัติได้จริง และสอดคล้องกับบริบทการให้บริการภาครัฐของประเทศไทย จำนวน 2 ฉบับ ได้แก่ (ร่าง) มาตรฐานสำนักงานพัฒนารัฐบาลดิจิทัล (องค์การมหาชน) ว่าด้วยแนวปฏิบัติกระบวนการทางดิจิทัลภาครัฐ – ส่วนที่ 8 เรื่อง เอกสารใบอนุญาตอิเล็กทรอนิกส์ภาครัฐในรูปแบบเอกสารรับรองดิจิทัลและเอกสารสำแดงดิจิทัล เวอร์ชัน 1.0 และ (ร่าง) มาตรฐานสำนักงานพัฒนารัฐบาลดิจิทัล (องค์การมหาชน) ว่าด้วยมาตรฐานการเชื่อมโยงและแลกเปลี่ยนข้อมูลภาครัฐ แนวปฏิบัติและหลักการพื้นฐานในการออกแบบมาตรฐานการเชื่อมโยงและแลกเปลี่ยนข้อมูลภาครัฐ ด้านความหมายข้อมูล กรณีเอกสารรับรองและเอกสารสำแดงอิเล็กทรอนิกส์ภาครัฐ เวอร์ชัน 1.0
          </p>
          <p>
            ทั้งนี้ ฝ่ายมาตรฐานดิจิทัลภาครัฐ ได้นำเสนอ (ร่าง) มาตรฐานทั้ง 2 ฉบับ ต่อที่ประชุมคณะทำงานเทคนิคด้านมาตรฐานกระบวนการและการดำเนินงานทางดิจิทัล (TC1) คณะทำงานเทคนิคด้านมาตรฐานการเชื่อมโยงและแลกเปลี่ยนข้อมูลภาครัฐ (TC3) และคณะกรรมการจัดทำร่างมาตรฐาน ข้อกำหนด และหลักเกณฑ์ ภายใต้พระราชบัญญัติการบริหารงานและการให้บริการภาครัฐผ่านระบบดิจิทัล พ.ศ. 2562 เมื่อวันพุธที่ 22 เมษายน พ.ศ. 2569 ซึ่งที่ประชุมมีมติเห็นชอบให้นำร่างมาตรฐานดังกล่าวไปดำเนินการรับฟังความคิดเห็นจากผู้มีส่วนเกี่ยวข้อง ตามขั้นตอนการจัดทำมาตรฐาน
          </p>
          <p>
            ดังนั้น เพื่อให้การจัดทำมาตรฐานเป็นไปตามกระบวนการและวัตถุประสงค์ที่กำหนด ฝ่ายมาตรฐานดิจิทัลภาครัฐจึงดำเนินการจัดประชาพิจารณ์เพื่อรับฟังความคิดเห็นต่อ (ร่าง) มาตรฐานดังกล่าวเพื่อนำมาปรับปรุง และนำเสนอต่อทำงานเทคนิคฯ และคณะกรรมการจัดทำร่างมาตรฐานฯ เห็นชอบก่อนการประกาศใช้มาตรฐาน ผ่านช่องทางประชาสัมพันธ์ของสำนักงานฯ โดยมีรายละเอียดปรากฏตามเอกสารแนบ
          </p>
        @endif
      </div>
    </div>

    <!-- ==========================================
         4. SECTION: เอกสารและสิ่งที่เกี่ยวข้อง (TABLE)
         ========================================== -->
    <div class="hearing-section-wrap mb-4" id="related-documents">
      <h5 class="hearing-section-title">เอกสารและสิ่งที่เกี่ยวข้อง</h5>

      @php
        // Documents list from item data or reference defaults
        $docItems = $news['documents'] ?? [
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
      @endphp

      <div class="hearing-doc-table-wrap">
        <table class="hearing-doc-table">
          <thead>
            <tr>
              <th scope="col" style="width: 68%;">รายการ</th>
              <th scope="col" class="text-center" style="width: 16%;">วันที่นำเข้า</th>
              <th scope="col" class="text-center" style="width: 16%;">ลิงก์ / ดาวน์โหลด</th>
            </tr>
          </thead>
          <tbody>
            @foreach($docItems as $doc)
              <tr>
                <td>{{ $doc['title'] }}</td>
                <td class="text-center text-muted" style="font-size: 0.82rem;">{{ $doc['date'] }}</td>
                <td class="text-center">
                  <div class="d-inline-flex align-items-center justify-content-center gap-2">
                    @foreach($doc['types'] as $t)
                      @if($t === 'pdf')
                        <a href="{{ $doc['url'] }}" class="doc-action-icon doc-icon-pdf" title="ดาวน์โหลดไฟล์ PDF" target="_blank">
                          <i class="ti tabler-file-type-pdf fs-3"></i>
                        </a>
                      @elseif($t === 'doc' || $t === 'docx')
                        <a href="{{ $doc['url'] }}" class="doc-action-icon doc-icon-word" title="ดาวน์โหลดไฟล์ Word (.docx)" target="_blank">
                          <i class="ti tabler-file-type-doc fs-3"></i>
                        </a>
                      @elseif($t === 'link')
                        <a href="{{ $doc['url'] }}" class="doc-action-icon doc-icon-link" title="ลิงก์ภายนอก" target="_blank">
                          <i class="ti tabler-link fs-3"></i>
                        </a>
                      @endif
                    @endforeach
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- ==========================================
         5. BOTTOM ACTION BAR
         ========================================== -->
    <div class="hearing-bottom-bar">
      <a href="{{ route('front-news') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 6px;">
        <i class="ti tabler-arrow-left me-1"></i>กลับไปยังข่าวและกิจกรรม
      </a>
      
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()" style="border-radius: 6px;">
          <i class="ti tabler-printer me-1"></i>พิมพ์หน้านี้
        </button>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="navigator.clipboard.writeText(window.location.href); alert('คัดลอกลิงก์สำเร็จแล้ว!');" style="border-radius: 6px;">
          <i class="ti tabler-share me-1"></i>แชร์ลิงก์
        </button>
      </div>
    </div>

    </div>
    <!-- End hearing-frame-card -->

  </div>
</div>
@endsection
