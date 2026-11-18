@php
  $configData = Helper::appClasses();
  $currLocale = app()->getLocale();
@endphp

@extends('layouts/layoutFront')

@section('title', __('ข่าวและกิจกรรม (News & Activities) - Document Information Intranet'))

@section('page-style')
<style>
  /* ========================================================
     DGA / CORPORATE PUBLIC HEARINGS & ACTIVITIES THEME
     Matches reference layout & 3D wireframe mesh background
     ======================================================== */

  /* Main Page Background & Container */
  .news-portal-wrapper {
    position: relative;
    background-color: #ffffff;
    min-height: 100vh;
    padding-top: 2rem;
    padding-bottom: 5rem;
    overflow-x: hidden;
  }

  /* 3D Perspective Honeycomb Hexagonal Wireframe Background */
  .news-wireframe-mesh-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    pointer-events: none;
    z-index: 0;
    background-image: url('{{ !empty($bgSettings['image_url']) ? asset($bgSettings['image_url']) : asset("assets/img/backgrounds/dga_honeycomb_bg.jpg") }}');
    background-repeat: no-repeat;
    background-position: center bottom;
    background-size: cover;
    opacity: 0.18;
    filter: brightness(1.04) contrast(0.80);
    -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.15) 30%, rgba(0,0,0,0.7) 65%, rgba(0,0,0,1) 100%);
    mask-image: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.15) 30%, rgba(0,0,0,0.7) 65%, rgba(0,0,0,1) 100%);
  }

  .news-content-layer {
    position: relative;
    z-index: 1;
    max-width: 1280px;
    margin: 0 auto;
  }

  /* Header Typography */
  .news-top-eyebrow {
    color: #e03e1a;
    font-size: 0.95rem;
    font-weight: 700;
    letter-spacing: 0.3px;
    margin-bottom: 0.35rem;
  }

  .news-page-title {
    color: #111827;
    font-size: 2.15rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    line-height: 1.25;
    margin-bottom: 0.35rem;
  }

  .news-page-subtitle {
    color: #64748b;
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    margin-bottom: 0.35rem;
  }

  .news-total-count {
    color: #475569;
    font-size: 0.9rem;
    font-weight: 500;
  }

  /* Control & Filter Toolbar */
  .news-toolbar-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.5rem 0.85rem;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    margin-bottom: 2rem;
  }

  /* View Mode Switcher Buttons (Card vs List) */
  .news-view-toggle {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
  }

  .btn-view-mode {
    border: none;
    background: transparent;
    color: #475569;
    font-size: 0.875rem;
    font-weight: 600;
    padding: 0.45rem 1rem;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .btn-view-mode:hover {
    background: #f1f5f9;
    color: #1e293b;
  }

  .btn-view-mode.active {
    background-color: #1d4ed8;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(29, 78, 216, 0.25);
  }

  /* Search Input Field */
  .news-search-wrap {
    position: relative;
    width: 100%;
    max-width: 320px;
  }

  .news-search-input {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 0.85rem;
    padding: 0.45rem 2.25rem 0.45rem 0.85rem;
    color: #1e293b;
    width: 100%;
    height: 38px;
    transition: all 0.2s ease;
  }

  .news-search-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    outline: none;
  }

  .news-search-btn {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #94a3b8;
    padding: 0.25rem 0.5rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }

  .news-search-btn:hover {
    color: #1d4ed8;
  }

  /* Filter Select Dropdowns */
  .news-select-label {
    font-size: 0.825rem;
    color: #475569;
    font-weight: 500;
    white-space: nowrap;
    margin-bottom: 0;
  }

  .news-filter-select {
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 0.825rem;
    color: #1e293b;
    font-weight: 500;
    padding: 0.38rem 2rem 0.38rem 0.75rem;
    background-color: #ffffff;
    height: 38px;
    cursor: pointer;
    min-width: 110px;
  }

  .news-filter-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    outline: none;
  }

  /* ========================================================
     CARD VIEW (3-COLUMNS DESKTOP)
     ======================================================== */
  .news-card-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
  }

  .news-card-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
    border-color: #cbd5e1;
  }

  /* Card Image Banner */
  .news-card-img-wrap {
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background: #f1f5f9;
    position: relative;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
  }

  .news-card-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
  }

  .news-card-item:hover .news-card-img-wrap img {
    transform: scale(1.04);
  }

  /* Card Body */
  .news-card-body {
    padding: 1.15rem 1.25rem;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }

  /* Meta: Date & Views */
  .news-card-meta {
    font-size: 0.78rem;
    color: #94a3b8;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
  }

  /* Title (Clamped 2 lines) */
  .news-card-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.45;
    margin-bottom: 0.75rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.75rem;
  }

  .news-card-title a {
    color: #1e293b;
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .news-card-title a:hover {
    color: #e03e1a;
  }

  /* Links & Reference Pills */
  .news-doc-links {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    margin-bottom: 1.25rem;
  }

  .news-doc-pill {
    font-size: 0.76rem;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .news-doc-pill:hover {
    color: #e03e1a;
  }

  .news-doc-pill i {
    font-size: 0.9rem;
    flex-shrink: 0;
  }

  /* Red-Orange Action Button (อ่านต่อ ->) */
  .btn-read-more {
    background: linear-gradient(135deg, #e03e1a 0%, #c43212 100%);
    color: #ffffff !important;
    font-size: 0.85rem;
    font-weight: 600;
    padding: 0.4rem 1.15rem;
    border-radius: 6px;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    text-decoration: none;
    box-shadow: 0 2px 6px rgba(224, 62, 26, 0.25);
    transition: all 0.2s ease;
    margin-left: auto;
  }

  .btn-read-more:hover {
    background: linear-gradient(135deg, #ea4a24 0%, #d83b18 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(224, 62, 26, 0.35);
  }

  /* ========================================================
     LIST VIEW (HORIZONTAL ROWS)
     ======================================================== */
  .news-list-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 1.15rem;
    display: flex;
    gap: 1.25rem;
    align-items: center;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    transition: all 0.25s ease;
  }

  .news-list-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
    border-color: #cbd5e1;
  }

  .news-list-thumb {
    width: 220px;
    height: 135px;
    flex-shrink: 0;
    border-radius: 6px;
    overflow: hidden;
    background: #f1f5f9;
  }

  .news-list-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .news-list-content {
    flex-grow: 1;
    min-width: 0;
  }

  /* Category Filter Ribbon */
  .category-pill-wrap {
    display: flex;
    gap: 0.5rem;
    overflow-x: auto;
    padding-bottom: 0.75rem;
    margin-bottom: 1.5rem;
  }

  .category-pill-btn {
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    font-size: 0.8rem;
    font-weight: 500;
    padding: 0.35rem 0.85rem;
    border-radius: 50rem;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.15s ease;
  }

  .category-pill-btn:hover {
    background: #f8fafc;
    color: #e03e1a;
    border-color: #cbd5e1;
  }

  .category-pill-btn.active {
    background: #1d4ed8;
    color: #ffffff;
    border-color: #1d4ed8;
    font-weight: 600;
  }

  /* Responsive Adjustments */
  @media (max-width: 768px) {
    .news-page-title {
      font-size: 1.75rem;
    }
    .news-toolbar-card {
      padding: 0.75rem;
    }
    .news-search-wrap {
      max-width: 100%;
    }
    .news-list-item {
      flex-direction: column;
      align-items: flex-start;
    }
    .news-list-thumb {
      width: 100%;
      height: 180px;
    }
  }
</style>
@endsection

@section('content')
<div class="news-portal-wrapper">
  <!-- 3D Perspective Polygonal Wireframe Mesh Background -->
  <div class="news-wireframe-mesh-bg" aria-hidden="true"></div>

  <div class="container news-content-layer">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb mb-0 py-1 px-0" style="background: transparent; font-size: 0.88rem;">
        <li class="breadcrumb-item">
          <a href="{{ url('/') }}" class="text-decoration-none fw-semibold" style="color: #4f46e5;">
            <i class="ti tabler-home me-1"></i>หน้าหลัก
          </a>
        </li>
        <li class="breadcrumb-item active fw-bold" style="color: #ea580c;" aria-current="page">
          ข่าวและกิจกรรม
        </li>
      </ol>
    </nav>

    <!-- ==========================================
         1. PAGE HEADER (TITLE, SUBTITLE, TOTAL COUNT)
         ========================================== -->
    <div class="news-header-section mb-4">
      <div class="news-top-eyebrow">
        {{ !empty($bgSettings['eyebrow']) && $bgSettings['eyebrow'] !== 'DGA Public hearings and activities' ? $bgSettings['eyebrow'] : 'News & Activities' }}
      </div>
      <h1 class="news-page-title">
        {{ !empty($bgSettings['title']) && $bgSettings['title'] !== 'ประชาพิจารณ์และกิจกรรม' ? $bgSettings['title'] : 'ข่าวและกิจกรรม' }}
      </h1>
      @if(!empty($bgSettings['subtitle']) && $bgSettings['subtitle'] !== 'DIGITAL GOVERNMENT DEVELOPMENT AGENCY')
        <div class="news-page-subtitle">
          {{ $bgSettings['subtitle'] }}
        </div>
      @endif
      <div class="news-total-count">
        พบทั้งหมด <span class="fw-bold text-dark">{{ $totalCount ?? count($newsList) }}</span> รายการ
      </div>
    </div>

    <!-- Category Filter Quick Pills (Optional Navigation) -->
    <div class="category-pill-wrap">
      @foreach($categories as $catKey => $cat)
        <a href="{{ route('front-news', ['category' => $catKey, 'year' => $currentYear ?? 'all', 'sort' => $currentSort ?? 'latest', 'q' => $searchQuery]) }}" 
           class="category-pill-btn {{ ($currentCategory ?? 'all') === $catKey ? 'active' : '' }}">
          <i class="ti {{ $cat['icon'] }}"></i>
          <span>{{ $cat['name'] }}</span>
          <span class="badge bg-light text-dark rounded-pill py-0 px-1 ms-1" style="font-size: 0.68rem;">{{ $cat['count'] }}</span>
        </a>
      @endforeach
    </div>

    <!-- ==========================================
         2. CONTROL & FILTER TOOLBAR
         ========================================== -->
    <div class="news-toolbar-card">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        
        <!-- Left: View Mode Switcher (Card vs List) -->
        <div class="news-view-toggle">
          <button type="button" class="btn-view-mode active" id="btnModeCard" onclick="switchNewsView('card')" title="แสดงแบบการ์ด (Card View)">
            <i class="ti tabler-layout-grid fs-5"></i>
            <span>การ์ด</span>
          </button>
          <button type="button" class="btn-view-mode" id="btnModeList" onclick="switchNewsView('list')" title="แสดงแบบรายการ (List View)">
            <i class="ti tabler-list fs-5"></i>
            <span>รายการ</span>
          </button>
        </div>

        <!-- Center: Search Input Field -->
        <div class="news-search-wrap">
          <form action="{{ route('front-news') }}" method="GET" class="position-relative m-0" id="filterForm">
            <input type="hidden" name="category" value="{{ $currentCategory ?? 'all' }}">
            <input type="hidden" name="year" id="inputYear" value="{{ $currentYear ?? 'all' }}">
            <input type="hidden" name="sort" id="inputSort" value="{{ $currentSort ?? 'latest' }}">
            
            <input type="text" name="q" value="{{ $searchQuery }}" class="news-search-input" placeholder="ค้นหาเอกสาร..." aria-label="ค้นหาเอกสาร" autocomplete="off">
            <button type="submit" class="news-search-btn" title="ค้นหา">
              <i class="ti tabler-search fs-5"></i>
            </button>
          </form>
        </div>

        <!-- Right: Filter Dropdowns (Year & Sort) -->
        <div class="d-flex align-items-center gap-3 ms-auto flex-wrap">
          
          <!-- Year Filter -->
          <div class="d-flex align-items-center gap-2">
            <label for="selectYear" class="news-select-label">ปีที่เผยแพร่:</label>
            <select id="selectYear" class="form-select news-filter-select" onchange="updateNewsFilter('year', this.value)">
              <option value="all" {{ ($currentYear ?? 'all') === 'all' ? 'selected' : '' }}>ทั้งหมด</option>
              <option value="2569" {{ ($currentYear ?? '') === '2569' ? 'selected' : '' }}>2569</option>
              <option value="2568" {{ ($currentYear ?? '') === '2568' ? 'selected' : '' }}>2568</option>
              <option value="2567" {{ ($currentYear ?? '') === '2567' ? 'selected' : '' }}>2567</option>
            </select>
          </div>

          <!-- Sort Filter -->
          <div class="d-flex align-items-center gap-2">
            <label for="selectSort" class="news-select-label">เรียงตาม:</label>
            <select id="selectSort" class="form-select news-filter-select" onchange="updateNewsFilter('sort', this.value)">
              <option value="latest" {{ ($currentSort ?? 'latest') === 'latest' ? 'selected' : '' }}>ล่าสุด</option>
              <option value="views" {{ ($currentSort ?? '') === 'views' ? 'selected' : '' }}>ยอดนิยม</option>
              <option value="oldest" {{ ($currentSort ?? '') === 'oldest' ? 'selected' : '' }}>เก่าสุด</option>
            </select>
          </div>

        </div>

      </div>
    </div>

    <!-- Active Search Filter Alert (If search applied) -->
    @if(!empty($searchQuery))
      <div class="alert alert-light border d-flex justify-content-between align-items-center mb-4 py-2 px-3 rounded shadow-xs" role="alert">
        <div class="small text-secondary">
          <i class="ti tabler-search me-1 text-primary"></i>ผลการค้นหาคำว่า: <strong class="text-dark">"{{ $searchQuery }}"</strong> พบ {{ count($newsList) }} รายการ
        </div>
        <a href="{{ route('front-news', ['category' => $currentCategory ?? 'all']) }}" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.78rem;">
          <i class="ti tabler-x me-1"></i>ล้างการค้นหา
        </a>
      </div>
    @endif

    <!-- ==========================================
         3. NEWS GRID VIEW (3 COLUMNS)
         ========================================== -->
    <div id="viewModeCardWrap">
      @if(count($newsList) > 0)
        <div class="row g-4">
          @foreach($newsList as $item)
            @php
              $views = (int)($item['views'] ?? 0);
              $viewFormatted = $views >= 1000 ? (round($views / 1000, 1) . 'K') : $views;
              
              // Dynamic graphics fallback if no image provided
              $bannerGradients = [
                'linear-gradient(135deg, #0284c7 0%, #0369a1 100%)',
                'linear-gradient(135deg, #1e293b 0%, #0f172a 100%)',
                'linear-gradient(135deg, #ea580c 0%, #c2410c 100%)',
                'linear-gradient(135deg, #0d9488 0%, #115e59 100%)',
                'linear-gradient(135deg, #4f46e5 0%, #3730a3 100%)',
                'linear-gradient(135deg, #0284c7 0%, #1e3a8a 100%)'
              ];
              $grad = $bannerGradients[$loop->index % count($bannerGradients)];
            @endphp
            <div class="col-lg-4 col-md-6 mb-2">
              <div class="news-card-item">
                
                <!-- Card Image Banner -->
                <div class="news-card-img-wrap" style="background: {{ $grad }};">
                  @if(!empty($item['image']) && file_exists(public_path('assets/img/portal/' . $item['image'])))
                    <img src="{{ asset('assets/img/portal/' . $item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" />
                  @elseif(!empty($item['image']) && file_exists(public_path($item['image'])))
                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" />
                  @else
                    <!-- High-tech corporate banner fallback -->
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-white p-3 text-center position-relative">
                      <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 16px 16px;"></div>
                      <div class="rounded-circle bg-white bg-opacity-20 p-2 mb-2 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ti {{ $item['icon'] ?? 'tabler-file-text' }} fs-2"></i>
                      </div>
                      <div class="fw-bold fs-7 text-uppercase" style="letter-spacing: 0.6px;">{{ $item['category_label'] ?? 'PUBLIC ACTIVITIES' }}</div>
                    </div>
                  @endif
                </div>

                <!-- Card Body -->
                <div class="news-card-body">
                  <!-- Meta: Date & Views -->
                  <div class="news-card-meta">
                    <span>{{ $item['date'] }}</span>
                    <span>•</span>
                    <span>{{ $viewFormatted }} ครั้ง</span>
                  </div>

                  <!-- Title Clamped to 2 lines -->
                  <h6 class="news-card-title">
                    <a href="{{ route('front-news-detail', $item['id']) }}" title="{{ $item['title'] }}">
                      {{ $item['title'] }}
                    </a>
                  </h6>

                  <!-- Links & Document Attachment Badges -->
                  <div class="news-doc-links">
                    <a href="{{ route('front-news-detail', $item['id']) }}" class="news-doc-pill text-truncate" title="เอกสารและสิ่งที่เกี่ยวข้อง">
                      <i class="ti tabler-file-text text-primary"></i>
                      <span>{{ !empty($item['ref_doc']) ? $item['ref_doc'] : 'เอกสารและสิ่งที่เกี่ยวข้อง' }}</span>
                    </a>
                    <a href="{{ route('front-news-detail', $item['id']) }}" class="news-doc-pill text-truncate" title="ลิงก์สำหรับเข้าร่วมงานประชาพิจารณ์">
                      <i class="ti tabler-link text-info"></i>
                      <span>ลิงก์สำหรับเข้าร่วมงานประชาพิจารณ์</span>
                    </a>
                  </div>

                  <!-- Card Action: Orange-Red Read More Button -->
                  <div class="mt-auto d-flex justify-content-end pt-1">
                    <a href="{{ route('front-news-detail', $item['id']) }}" class="btn-read-more">
                      อ่านต่อ <i class="ti tabler-arrow-right"></i>
                    </a>
                  </div>

                </div>

              </div>
            </div>
          @endforeach
        </div>
      @else
        <!-- No Items Found State -->
        <div class="text-center py-5 bg-white rounded border my-4">
          <i class="ti tabler-file-search display-3 text-muted mb-3 d-block"></i>
          <h5 class="fw-bold text-dark">ไม่พบข้อมูลข่าวสารหรือประชาพิจารณ์ที่ค้นหา</h5>
          <p class="text-muted small">โปรดลองค้นหาด้วยคำสำคัญอื่น หรือเลือกตัวกรองเป็น "ทั้งหมด"</p>
          <a href="{{ route('front-news') }}" class="btn btn-sm btn-primary">ดูข่าวสารทั้งหมด</a>
        </div>
      @endif
    </div>

    <!-- ==========================================
         4. NEWS LIST VIEW (HORIZONTAL ROWS)
         ========================================== -->
    <div id="viewModeListWrap" class="d-none">
      @if(count($newsList) > 0)
        <div class="d-flex flex-column gap-3">
          @foreach($newsList as $item)
            @php
              $views = (int)($item['views'] ?? 0);
              $viewFormatted = $views >= 1000 ? (round($views / 1000, 1) . 'K') : $views;
            @endphp
            <div class="news-list-item">
              <!-- Thumbnail -->
              <div class="news-list-thumb">
                @if(!empty($item['image']) && file_exists(public_path('assets/img/portal/' . $item['image'])))
                  <img src="{{ asset('assets/img/portal/' . $item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" />
                @else
                  <div class="d-flex flex-column align-items-center justify-content-center h-100 bg-dark text-white p-2 text-center">
                    <i class="ti {{ $item['icon'] ?? 'tabler-file-text' }} fs-2 text-warning mb-1"></i>
                    <small style="font-size: 0.65rem;">PUBLIC ACTIVITY</small>
                  </div>
                @endif
              </div>

              <!-- Content -->
              <div class="news-list-content">
                <div class="news-card-meta mb-1">
                  <span>{{ $item['date'] }}</span>
                  <span>•</span>
                  <span>{{ $viewFormatted }} ครั้ง</span>
                  <span>•</span>
                  <span class="badge bg-light text-secondary border py-0 px-2">{{ $item['category_label'] }}</span>
                </div>
                
                <h5 class="fw-bold mb-2">
                  <a href="{{ route('front-news-detail', $item['id']) }}" class="text-dark text-decoration-none">
                    {{ $item['title'] }}
                  </a>
                </h5>

                <p class="text-muted small mb-2 line-clamp-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                  {{ $item['excerpt'] }}
                </p>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 pt-2 border-top">
                  <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary small">
                      <i class="ti tabler-file-text me-1 text-primary"></i>{{ $item['ref_doc'] ?? 'เอกสารและสิ่งที่เกี่ยวข้อง' }}
                    </span>
                    <span class="text-secondary small">
                      <i class="ti tabler-link me-1 text-info"></i>ลิงก์สำหรับเข้าร่วมงานประชาพิจารณ์
                    </span>
                  </div>

                  <a href="{{ route('front-news-detail', $item['id']) }}" class="btn-read-more">
                    อ่านต่อ <i class="ti tabler-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>

    <!-- ==========================================
         5. PAGINATION CONTROLS
         ========================================== -->
    @if($newsList->hasPages())
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center mt-4 pt-3 border-top gap-3">
        <div class="text-muted small">
          แสดงหน้า <span class="fw-bold text-dark">{{ $newsList->currentPage() }}</span> จาก <span class="fw-bold text-dark">{{ $newsList->lastPage() }}</span> หน้า 
          (ทั้งหมด <span class="fw-bold text-dark">{{ $newsList->total() }}</span> รายการ)
        </div>
        <nav aria-label="News page navigation">
          <ul class="pagination pagination-sm mb-0 align-items-center gap-1">
            <!-- Previous Link -->
            @if ($newsList->onFirstPage())
              <li class="page-item disabled">
                <span class="page-link rounded-pill px-3 py-1 text-muted border-0 bg-light">
                  <i class="ti tabler-chevron-left me-1"></i>ก่อนหน้า
                </span>
              </li>
            @else
              <li class="page-item">
                <a class="page-link rounded-pill px-3 py-1 border text-dark" href="{{ $newsList->previousPageUrl() }}" rel="prev">
                  <i class="ti tabler-chevron-left me-1"></i>ก่อนหน้า
                </a>
              </li>
            @endif

            <!-- Numbered Pages -->
            @for ($p = 1; $p <= $newsList->lastPage(); $p++)
              @if ($p == $newsList->currentPage())
                <li class="page-item active" aria-current="page">
                  <span class="page-link rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; background: #1d4ed8; border-color: #1d4ed8; color: #fff;">
                    {{ $p }}
                  </span>
                </li>
              @else
                <li class="page-item">
                  <a class="page-link rounded-circle d-inline-flex align-items-center justify-content-center text-dark border" style="width: 32px; height: 32px;" href="{{ $newsList->url($p) }}">
                    {{ $p }}
                  </a>
                </li>
              @endif
            @endfor

            <!-- Next Link -->
            @if ($newsList->hasMorePages())
              <li class="page-item">
                <a class="page-link rounded-pill px-3 py-1 border text-dark" href="{{ $newsList->nextPageUrl() }}" rel="next">
                  ถัดไป<i class="ti tabler-chevron-right ms-1"></i>
                </a>
              </li>
            @else
              <li class="page-item disabled">
                <span class="page-link rounded-pill px-3 py-1 text-muted border-0 bg-light">
                  ถัดไป<i class="ti tabler-chevron-right ms-1"></i>
                </span>
              </li>
            @endif
          </ul>
        </nav>
      </div>
    @endif

  </div>
</div>
@endsection

@section('page-script')
<script>
  // View Switcher logic (Card vs List mode)
  function switchNewsView(mode) {
    const cardWrap = document.getElementById('viewModeCardWrap');
    const listWrap = document.getElementById('viewModeListWrap');
    const btnCard = document.getElementById('btnModeCard');
    const btnList = document.getElementById('btnModeList');

    if (mode === 'list') {
      cardWrap.classList.add('d-none');
      listWrap.classList.remove('d-none');
      btnCard.classList.remove('active');
      btnList.classList.add('active');
      localStorage.setItem('dga_news_view_mode', 'list');
    } else {
      listWrap.classList.add('d-none');
      cardWrap.classList.remove('d-none');
      btnList.classList.remove('active');
      btnCard.classList.add('active');
      localStorage.setItem('dga_news_view_mode', 'card');
    }
  }

  // Filter dropdown update & submit
  function updateNewsFilter(filterName, filterValue) {
    if (filterName === 'year') {
      document.getElementById('inputYear').value = filterValue;
    } else if (filterName === 'sort') {
      document.getElementById('inputSort').value = filterValue;
    }
    document.getElementById('filterForm').submit();
  }

  // Restore user's preferred view mode on page load
  document.addEventListener('DOMContentLoaded', function() {
    const savedMode = localStorage.getItem('dga_news_view_mode');
    if (savedMode === 'list') {
      switchNewsView('list');
    }
  });
</script>
@endsection
