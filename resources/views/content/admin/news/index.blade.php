@php
  use Illuminate\Support\Str;
  $configData = Helper::appClasses();
@endphp
@extends('layouts/layoutMaster')
@section('title', 'จัดการข้อมูลข่าวสารและประกาศ - Document Information Intranet')

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('content')
  <!-- Page Header in Box/Card -->
  <div class="card border shadow-sm mb-4 bg-white">
    <div class="card-body p-3 p-md-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
          <h4 class="fw-bold mb-1 d-flex align-items-center text-dark">
            <span class="badge bg-label-primary p-2 rounded-2 me-2">
              <i class="ti tabler-news fs-4"></i>
            </span>
            จัดการข้อมูลข่าวสารและประกาศ (News & Announcements)
          </h4>
          <p class="text-muted mb-0 small ps-1">
            สร้าง แก้ไข จัดหมวดหมู่ และเผยแพร่ข่าวสารระบบคุณภาพ ISO ประกาศเริ่มใช้งานเอกสาร และกิจกรรมอบรม
          </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
          <button type="button" class="btn btn-outline-info btn-sm d-flex align-items-center shadow-xs"
            data-bs-toggle="modal" data-bs-target="#newsAnalyticsModal">
            <i class="ti tabler-chart-bar me-1"></i>สถิติภาพรวมความสนใจ
          </button>
          <a href="{{ url('/news') }}" target="_blank"
            class="btn btn-outline-secondary btn-sm d-flex align-items-center shadow-xs">
            <i class="ti tabler-external-link me-1"></i>ดูหน้าเว็บข่าวสารจริง
          </a>
          <a href="{{ route('admin-backgrounds-index') }}"
            class="btn btn-outline-primary btn-sm d-flex align-items-center shadow-xs">
            <i class="ti tabler-photo-cog me-1"></i>จัดการพื้นหลัง & แบนเนอร์
          </a>
          <a href="{{ route('admin-news-create') }}"
            class="btn btn-primary btn-sm d-flex align-items-center fw-medium shadow-sm">
            <i class="ti tabler-plus me-1"></i>เขียนข่าวสารใหม่
          </a>
        </div>
      </div>
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible d-flex align-items-center mb-4" role="alert">
      <i class="ti tabler-circle-check fs-4 me-2"></i>
      <div class="flex-grow-1">{{ session('success') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if (session('error'))
    <div class="alert alert-danger alert-dismissible d-flex align-items-center mb-4" role="alert">
      <i class="ti tabler-alert-circle fs-4 me-2"></i>
      <div class="flex-grow-1">{{ session('error') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- 4 Top Summary Cards -->
  <div class="row g-4 mb-4">
    <div class="col-xl-3 col-sm-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="avatar avatar-md">
              <span class="avatar-initial rounded-3 bg-label-primary">
                <i class="ti tabler-news fs-3"></i>
              </span>
            </div>
            <span class="badge bg-label-primary rounded-pill fw-semibold">ข้อมูลทั้งหมด</span>
          </div>
          <h3 class="mb-1 fw-bold text-heading">{{ $stats['total'] }}</h3>
          <p class="text-muted mb-0 small fw-medium">ข่าวสารและประกาศในระบบ</p>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="avatar avatar-md">
              <span class="avatar-initial rounded-3 bg-label-warning">
                <i class="ti tabler-file-certificate fs-3"></i>
              </span>
            </div>
            <span class="badge bg-label-warning rounded-pill fw-semibold">เอกสารบังคับใช้</span>
          </div>
          <h3 class="mb-1 fw-bold text-heading">{{ $stats['effective'] }}</h3>
          <p class="text-muted mb-0 small fw-medium">ประกาศเริ่มใช้เอกสาร (Effective)</p>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="avatar avatar-md">
              <span class="avatar-initial rounded-3 bg-label-danger">
                <i class="ti tabler-pin fs-3"></i>
              </span>
            </div>
            <span class="badge bg-label-danger rounded-pill fw-semibold">ข่าวเด่นหน้าแรก</span>
          </div>
          <h3 class="mb-1 fw-bold text-heading">{{ $stats['featured'] }}</h3>
          <p class="text-muted mb-0 small fw-medium">ปักหมุดข่าวเด่น (Featured Banner)</p>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card border-0 shadow-sm h-100" style="cursor: pointer;"
        data-bs-toggle="modal" data-bs-target="#newsAnalyticsModal" title="คลิกเพื่อดูสถิติภาพรวมความสนใจ">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="avatar avatar-md">
              <span class="avatar-initial rounded-3 bg-label-info">
                <i class="ti tabler-eye fs-3"></i>
              </span>
            </div>
            <span class="badge bg-label-info rounded-pill fw-semibold">
              <i class="ti tabler-chart-pie me-1"></i>ดูสถิติความสนใจ
            </span>
          </div>
          <h3 class="mb-1 fw-bold text-heading">{{ number_format($stats['views']) }}</h3>
          <p class="text-muted mb-0 small fw-medium">ยอดการเข้าชมทั้งหมด (คลิกดูสถิติ)</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Table Card -->
  <div class="card border-0 shadow-sm">
    <div class="card-header border-bottom bg-transparent py-3">
      <form method="GET" action="{{ route('admin-news-index') }}" class="row g-3 align-items-center">
        <div class="col-md-5">
          <div class="input-group input-group-merge shadow-none">
            <span class="input-group-text"><i class="ti tabler-search"></i></span>
            <input type="text" name="q" value="{{ $search }}" class="form-control"
              placeholder="ค้นหาตามหัวข้อข่าว, ผู้เขียน, รหัสเอกสาร...">
            @if ($search)
              <a href="{{ route('admin-news-index', ['category' => $category, 'status' => $status]) }}"
                class="btn btn-outline-secondary btn-sm">ล้าง</a>
            @endif
          </div>
        </div>

        <div class="col-md-3 col-6">
          <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="all" {{ $category === 'all' ? 'selected' : '' }}>-- ทุกหมวดหมู่ (All) --</option>
            <option value="hearing" {{ $category === 'hearing' ? 'selected' : '' }}>📢 ประชาพิจารณ์ (Hearing)</option>
            <option value="effective" {{ $category === 'effective' ? 'selected' : '' }}>ประกาศบังคับใช้เอกสาร</option>
            <option value="training" {{ $category === 'training' ? 'selected' : '' }}>การอบรมพัฒนา (Training)</option>
            <option value="form" {{ $category === 'form' ? 'selected' : '' }}>แบบฟอร์มใหม่ (Forms)</option>
            <option value="audit" {{ $category === 'audit' ? 'selected' : '' }}>ตรวจประเมินคุณภาพ (Audit)</option>
            <option value="executive" {{ $category === 'executive' ? 'selected' : '' }}>ข่าวกิจกรรมฝ่ายบริหาร</option>
            <option value="policy" {{ $category === 'policy' ? 'selected' : '' }}>นโยบายและกิจกรรม</option>
          </select>
        </div>

        <div class="col-md-2 col-6">
          <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>สถานะทั้งหมด</option>
            <option value="published" {{ $status === 'published' ? 'selected' : '' }}>เผยแพร่แล้ว</option>
            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>ฉบับร่าง (Draft)</option>
          </select>
        </div>

        <div class="col-md-2 d-flex justify-content-md-end">
          <button type="submit" class="btn btn-secondary w-100">
            <i class="ti tabler-filter me-1"></i>กรองข้อมูล
          </button>
        </div>
      </form>
    </div>

    <div class="table-responsive text-nowrap">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width: 50px;">ID</th>
            <th>หัวข้อข่าวสาร & สาระสำคัญ</th>
            <th>หมวดหมู่</th>
            <th>ผู้ประกาศ / วันที่</th>
            <th>เอกสารอ้างอิง</th>
            <th class="text-center">ยอดชม</th>
            <th class="text-center">สถานะ</th>
            <th class="text-center" style="width: 80px;">จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($newsList as $item)
            <tr>
              <td>
                <span class="fw-semibold text-muted">#{{ $item['id'] }}</span>
              </td>
              <td>
                <div class="d-flex align-items-start gap-2" style="max-width: 480px;">
                  <div class="avatar avatar-sm flex-shrink-0 mt-1">
                    <span class="avatar-initial rounded bg-label-{{ $item['category_badge'] ?? 'primary' }}">
                      <i class="ti {{ $item['icon'] ?? 'tabler-news' }}"></i>
                    </span>
                  </div>
                  <div>
                    <div class="fw-bold text-heading text-wrap line-clamp-2">
                      @if (!empty($item['featured']))
                        <span class="badge bg-danger rounded-pill px-2 py-1 me-1 font-monospace"
                          style="font-size: 0.7rem;">
                          <i class="ti tabler-pin me-1"></i>เด่น
                        </span>
                      @endif
                      <a href="{{ route('front-news-detail', $item['id']) }}" target="_blank"
                        class="text-heading text-decoration-none hover-primary">
                        {{ $item['title'] }}
                      </a>
                    </div>
                    <small class="text-muted text-wrap d-block mt-1" style="font-size: 0.78rem; line-height: 1.35;">
                      {{ Str::limit($item['excerpt'] ?? '', 85) }}
                    </small>
                  </div>
                </div>
              </td>
              <td>
                <span class="badge bg-label-{{ $item['category_badge'] ?? 'primary' }} rounded-pill">
                  {{ $item['category_label'] ?? $item['category'] }}
                </span>
              </td>
              <td>
                <div class="small fw-semibold text-heading">{{ $item['author'] ?? '-' }}</div>
                <small class="text-muted"><i class="ti tabler-calendar me-1"></i>{{ $item['date'] ?? '-' }}</small>
              </td>
              <td>
                @if (!empty($item['ref_doc']))
                  <span class="badge bg-label-secondary border text-dark font-monospace" style="font-size: 0.72rem;">
                    <i class="ti tabler-file-text me-1"></i>{{ $item['ref_doc'] }}
                  </span>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
              <td class="text-center">
                <span class="badge bg-label-info font-monospace">
                  <i class="ti tabler-eye me-1"></i>{{ number_format($item['views'] ?? 0) }}
                </span>
              </td>
              <td class="text-center">
                @if (($item['status'] ?? 'published') === 'published')
                  <span
                    class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2">
                    <i class="ti tabler-circle-check fs-6 me-1"></i>เผยแพร่
                  </span>
                @else
                  <span
                    class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2">
                    <i class="ti tabler-clock fs-6 me-1"></i>ร่าง
                  </span>
                @endif
              </td>
              <td class="text-center">
                <div class="dropdown">
                  <button type="button"
                    class="btn btn-sm btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow shadow-none"
                    data-bs-toggle="dropdown" aria-expanded="false" title="จัดการ">
                    <i class="ti tabler-dots-vertical fs-5 text-muted"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-end shadow border-0 py-1" style="min-width: 175px;">
                    <!-- ดูตัวอย่าง Modal -->
                    <a class="dropdown-item d-flex align-items-center py-2" href="javascript:void(0);"
                      data-bs-toggle="modal" data-bs-target="#previewModal{{ $item['id'] }}">
                      <i class="ti tabler-eye me-2 text-info fs-5"></i>
                      <span>ดูตัวอย่าง</span>
                    </a>

                    <!-- เปิดหน้าเว็บจริง -->
                    <a class="dropdown-item d-flex align-items-center py-2"
                      href="{{ route('front-news-detail', $item['id']) }}" target="_blank">
                      <i class="ti tabler-external-link me-2 text-primary fs-5"></i>
                      <span>เปิดดูหน้าเว็บ</span>
                    </a>

                    <!-- แก้ไขข่าวสาร -->
                    <a class="dropdown-item d-flex align-items-center py-2"
                      href="{{ route('admin-news-edit', $item['id']) }}">
                      <i class="ti tabler-edit me-2 text-warning fs-5"></i>
                      <span>แก้ไขข่าวสาร</span>
                    </a>

                    <!-- ปักหมุดข่าวเด่น / ยกเลิกปักหมุด -->
                    <form method="POST" action="{{ route('admin-news-toggle-featured', $item['id']) }}"
                      class="m-0">
                      @csrf
                      <button type="submit"
                        class="dropdown-item d-flex align-items-center py-2 border-0 bg-transparent w-100 text-start">
                        @if (!empty($item['featured']))
                          <i class="ti tabler-pinned-off me-2 text-secondary fs-5"></i>
                          <span>ยกเลิกปักหมุด</span>
                        @else
                          <i class="ti tabler-pin me-2 text-danger fs-5"></i>
                          <span>ปักหมุดข่าวเด่น</span>
                        @endif
                      </button>
                    </form>

                    <div class="dropdown-divider my-1"></div>

                    <!-- ลบข่าวสาร -->
                    <form method="POST" action="{{ route('admin-news-delete', $item['id']) }}"
                      onsubmit="return confirm('ยืนยันการลบข่าวสาร: {{ addslashes($item['title']) }} ?');"
                      class="m-0">
                      @csrf
                      <button type="submit"
                        class="dropdown-item d-flex align-items-center py-2 text-danger border-0 bg-transparent w-100 text-start">
                        <i class="ti tabler-trash me-2 fs-5"></i>
                        <span>ลบข่าวสาร</span>
                      </button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center py-5">
                <div class="text-muted mb-2">
                  <i class="ti tabler-news-off fs-1 text-secondary opacity-50"></i>
                </div>
                <h6 class="fw-bold text-heading">ไม่พบข้อมูลข่าวสาร</h6>
                <p class="text-muted small mb-3">ลองปรับเปลี่ยนคำค้นหาหรือตัวกรองหมวดหมู่</p>
                <a href="{{ route('admin-news-create') }}" class="btn btn-primary btn-sm">
                  <i class="ti tabler-plus me-1"></i>เพิ่มข่าวสารใหม่ทันที
                </a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div
      class="card-footer bg-transparent border-top py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
      <small class="text-muted">
        แสดงทั้งหมด <strong>{{ count($newsList) }}</strong> จาก <strong>{{ $allCount }}</strong> รายการ
      </small>
      <a href="{{ route('admin-news-create') }}" class="btn btn-sm btn-label-primary">
        <i class="ti tabler-plus me-1"></i>เพิ่มข่าวสาร
      </a>
    </div>
  </div>

  <!-- Preview Modals (วางนอกตารางและ table-responsive เพื่อไม่ให้ติด text-nowrap และหลุดกรอบการ์ด) -->
  @foreach ($newsList as $item)
    <div class="modal fade" id="previewModal{{ $item['id'] }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content text-wrap" style="white-space: normal;">
          <div class="modal-header border-bottom">
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-label-{{ $item['category_badge'] ?? 'primary' }}">
                {{ $item['category_label'] ?? $item['category'] }}
              </span>
              <span class="text-muted small"><i class="ti tabler-calendar me-1"></i>{{ $item['date'] }}</span>
            </div>
          </div>
          <div class="modal-body p-4 text-wrap" style="white-space: normal;">
            @if (!empty($item['image']))
              <div class="mb-3 rounded-3 overflow-hidden border">
                @if(str_starts_with($item['image'], 'http://') || str_starts_with($item['image'], 'https://'))
                  <img src="{{ $item['image'] }}" class="w-100" style="max-height: 240px; object-fit: cover;" />
                @elseif(file_exists(public_path('assets/img/portal/' . $item['image'])))
                  <img src="{{ asset('assets/img/portal/' . $item['image']) }}" class="w-100" style="max-height: 240px; object-fit: cover;" />
                @elseif(file_exists(public_path($item['image'])))
                  <img src="{{ asset($item['image']) }}" class="w-100" style="max-height: 240px; object-fit: cover;" />
                @endif
              </div>
            @endif

            <h4 class="fw-bold text-heading mb-3 text-wrap" style="line-height: 1.4; word-break: break-word;">
              {{ $item['title'] }}</h4>

            @if (!empty($item['excerpt']))
              <div class="p-3 bg-light rounded-3 mb-3 border-start border-4 border-warning text-wrap"
                style="white-space: normal;">
                <p class="mb-0 text-muted fst-italic text-wrap" style="word-break: break-word; line-height: 1.6;">
                  {{ $item['excerpt'] }}</p>
              </div>
            @endif

            <div class="news-content-body text-dark text-wrap"
              style="line-height: 1.8; word-break: break-word; white-space: normal;">
              {!! nl2br(e($item['content'] ?? $item['excerpt'])) !!}
            </div>

            @if (!empty($item['ref_doc']))
              <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                <span class="small text-muted text-wrap">
                  <i class="ti tabler-file-certificate me-1 text-primary"></i>เอกสารอ้างอิง: <strong
                    class="text-break">{{ $item['ref_doc'] }}</strong>
                </span>
                @if (!empty($item['ref_link']))
                  <a href="{{ url($item['ref_link']) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    เปิดดูเอกสาร <i class="ti tabler-arrow-up-right ms-1"></i>
                  </a>
                @endif
              </div>
            @endif
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
            <a href="{{ route('admin-news-edit', $item['id']) }}" class="btn btn-primary btn-sm">
              <i class="ti tabler-edit me-1"></i>แก้ไขข่าวนี้
            </a>
          </div>
        </div>
      </div>
    </div>
  @endforeach

  <!-- News Engagement & Click Analytics Modal -->
  <div class="modal fade" id="newsAnalyticsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header border-bottom py-3">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-label-primary p-2 rounded-2">
              <i class="ti tabler-chart-pie fs-3 text-primary"></i>
            </span>
            <div>
              <h5 class="modal-title fw-bold text-dark mb-0">
                สถิติภาพรวมการเข้าดูรายละเอียดและความสนใจเนื้อหาข่าวสาร
              </h5>
              <small class="text-muted">
                วิเคราะห์ความสนใจของผู้อ่านตามจริง (นับเฉพาะการกดคลิกเข้าอ่าน • คัดกรองการรีโหลดหน้าออก)
              </small>
            </div>
          </div>
        </div>

        <div class="modal-body p-4">
          <!-- Real Count Validation Notice Banner -->
          <div class="alert alert-primary d-flex align-items-center mb-4 py-2 px-3 rounded-3" role="alert">
            <i class="ti tabler-info-circle fs-4 me-2 text-primary flex-shrink-0"></i>
            <div class="small">
              <strong>เกณฑ์การบันทึกข้อมูลตามจริง:</strong> ระบบนับสถิติเฉพาะการกดคลิกเข้าอ่านเนื้อหาข่าวจากหน้าเว็บหลัก (Unique Session Click) โดยหากผู้ใช้อยู่ในหน้ารายละเอียดข่าวแล้วกดรีโหลดหน้า (Page Reload / F5) ระบบจะ<strong>ไม่นับยอดเพิ่ม</strong> เพื่อให้ตัวเลขสะท้อนความสนใจของผู้อ่านตามจริง
            </div>
          </div>

          <!-- Top Analytics KPI Metric Cards -->
          <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
              <div class="card border shadow-none bg-light-subtle h-100">
                <div class="card-body p-3">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small fw-medium">ยอดคลิกเข้าชมจริงรวม</span>
                    <span class="badge bg-label-primary p-1 rounded"><i class="ti tabler-eye fs-5"></i></span>
                  </div>
                  <h4 class="fw-bold mb-0 text-dark">{{ number_format($analytics['total_views'] ?? 0) }} <span class="fs-6 fw-normal text-muted">ครั้ง</span></h4>
                  <small class="text-muted">จากข่าวสารทั้งหมด {{ $analytics['total_news'] ?? 0 }} เรื่อง</small>
                </div>
              </div>
            </div>

            <div class="col-md-3 col-sm-6">
              <div class="card border shadow-none bg-light-subtle h-100">
                <div class="card-body p-3">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small fw-medium">ข่าวที่ได้รับความสนใจสูงสุด</span>
                    <span class="badge bg-label-danger p-1 rounded"><i class="ti tabler-flame fs-5"></i></span>
                  </div>
                  <h5 class="fw-bold mb-0 text-truncate text-dark" title="{{ $analytics['top_news']['title'] ?? '-' }}">
                    {{ Str::limit($analytics['top_news']['title'] ?? '-', 24) }}
                  </h5>
                  <small class="text-danger fw-semibold">
                    <i class="ti tabler-point-filled"></i> {{ number_format($analytics['top_news']['views'] ?? 0) }} ครั้ง ({{ $analytics['top_news']['percentage'] ?? 0 }}%)
                  </small>
                </div>
              </div>
            </div>

            <div class="col-md-3 col-sm-6">
              <div class="card border shadow-none bg-light-subtle h-100">
                <div class="card-body p-3">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small fw-medium">หมวดหมู่ยอดนิยมอันดับ 1</span>
                    <span class="badge bg-label-warning p-1 rounded"><i class="ti tabler-trophy fs-5"></i></span>
                  </div>
                  <h5 class="fw-bold mb-0 text-dark text-truncate">
                    {{ $analytics['top_category']['label'] ?? '-' }}
                  </h5>
                  <small class="text-warning fw-semibold">
                    ยอดคลิกรวม {{ number_format($analytics['top_category']['views'] ?? 0) }} ครั้ง ({{ $analytics['top_category']['percentage'] ?? 0 }}%)
                  </small>
                </div>
              </div>
            </div>

            <div class="col-md-3 col-sm-6">
              <div class="card border shadow-none bg-light-subtle h-100">
                <div class="card-body p-3">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="text-muted small fw-medium">เฉลี่ยการเข้าชมต่อเรื่อง</span>
                    <span class="badge bg-label-info p-1 rounded"><i class="ti tabler-calculator fs-5"></i></span>
                  </div>
                  <h4 class="fw-bold mb-0 text-dark">{{ $analytics['avg_views'] ?? 0 }} <span class="fs-6 fw-normal text-muted">ครั้ง/ข่าว</span></h4>
                  <small class="text-muted">ความสนใจกระจายครอบคลุมทุกหมวด</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Monthly Engagement Trend Chart Card -->
          <div class="card border shadow-none bg-white mb-4">
            <div class="card-body p-3 p-md-4">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                  <span class="badge bg-label-info p-2 rounded-2">
                    <i class="ti tabler-chart-line fs-3 text-info"></i>
                  </span>
                  <div>
                    <h6 class="fw-bold mb-0 text-dark">สถิติแนวโน้มการเข้าดูรายละเอียดและความสนใจรายเดือน (Monthly Trends)</h6>
                    <small class="text-muted">เปรียบเทียบยอดการเข้าชมและจำนวนข่าวสารที่ประกาศในแต่ละเดือน (นับเฉพาะ Unique Clicks)</small>
                  </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="badge bg-label-success px-3 py-2">
                    <i class="ti tabler-trending-up me-1"></i>เดือนที่สนใจสูงสุด: {{ $analytics['monthly_stats']['peak_month'] ?? '-' }}
                  </span>
                  <span class="badge bg-label-primary px-3 py-2">
                    เดือนปัจจุบัน: {{ $analytics['monthly_stats']['current_month'] ?? '-' }}
                  </span>
                </div>
              </div>

              <!-- ApexCharts Monthly Container -->
              <div id="monthlyNewsEngagementChart" style="min-height: 270px;"></div>

              <!-- Monthly Metric Breakdown Cards -->
              <div class="row g-2 pt-3 border-top text-center mt-2">
                @foreach ($analytics['monthly_stats']['list'] as $mItem)
                  <div class="col-4 col-md-2">
                    <div class="p-2 rounded bg-light-subtle border">
                      <span class="text-muted small d-block">{{ $mItem['full_month'] }}</span>
                      <strong class="text-dark d-block fs-6 my-1">{{ number_format($mItem['views']) }} <span class="text-muted small fw-normal">ครั้ง</span></strong>
                      <span class="badge bg-label-secondary font-monospace" style="font-size: 0.72rem;">{{ $mItem['news_count'] }} ข่าว</span>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>

          <!-- Nav Tabs for Analytics View Modes -->
          <ul class="nav nav-tabs nav-fill mb-3" role="tablist">
            <li class="nav-item">
              <button type="button" class="nav-link active fw-semibold" role="tab" data-bs-toggle="tab"
                data-bs-target="#tab-ranked-news">
                <i class="ti tabler-list-numbers me-1"></i>อันดับความสนใจรายข่าว (Rankings)
              </button>
            </li>
            <li class="nav-item">
              <button type="button" class="nav-link fw-semibold" role="tab" data-bs-toggle="tab"
                data-bs-target="#tab-categories">
                <i class="ti tabler-category me-1"></i>สัดส่วนตามหมวดหมู่ (Categories)
              </button>
            </li>
            <li class="nav-item">
              <button type="button" class="nav-link fw-semibold" role="tab" data-bs-toggle="tab"
                data-bs-target="#tab-click-logs">
                <i class="ti tabler-history me-1"></i>บันทึกการคลิกอ่านจริง (Click Audit Trail)
              </button>
            </li>
          </ul>

          <div class="tab-content p-0">
            <!-- TAB 1: RANKED NEWS LIST -->
            <div class="tab-pane fade show active" id="tab-ranked-news" role="tabpanel">
              <div class="table-responsive text-nowrap border rounded-3">
                <table class="table table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 70px;" class="text-center">อันดับ</th>
                      <th>หัวข้อข่าวสาร & สาระสำคัญ</th>
                      <th>หมวดหมู่</th>
                      <th class="text-center" style="width: 120px;">ยอดคลิกอ่านจริง</th>
                      <th style="width: 170px;">สัดส่วนความสนใจ</th>
                      <th class="text-center" style="width: 120px;">ระดับความสนใจ</th>
                      <th class="text-center" style="width: 90px;">เปิดดู</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($analytics['ranked_news'] as $idx => $rNews)
                      <tr>
                        <td class="text-center">
                          @if ($idx === 0)
                            <span class="badge bg-warning rounded-pill px-2 py-1 fs-6">🥇 1</span>
                          @elseif ($idx === 1)
                            <span class="badge bg-secondary rounded-pill px-2 py-1 fs-6">🥈 2</span>
                          @elseif ($idx === 2)
                            <span class="badge bg-danger rounded-pill px-2 py-1 fs-6">🥉 3</span>
                          @else
                            <span class="fw-bold text-muted">#{{ $idx + 1 }}</span>
                          @endif
                        </td>
                        <td>
                          <div class="d-flex align-items-center gap-2" style="max-width: 440px;">
                            <div class="avatar avatar-xs flex-shrink-0">
                              <span class="avatar-initial rounded bg-label-{{ $rNews['category_badge'] ?? 'primary' }}">
                                <i class="ti {{ $rNews['icon'] ?? 'tabler-news' }} fs-6"></i>
                              </span>
                            </div>
                            <div class="text-truncate">
                              <span class="fw-bold text-dark d-block text-truncate" title="{{ $rNews['title'] }}">
                                {{ $rNews['title'] }}
                              </span>
                              <small class="text-muted d-block text-truncate">{{ Str::limit($rNews['excerpt'], 55) }}</small>
                            </div>
                          </div>
                        </td>
                        <td>
                          <span class="badge bg-label-{{ $rNews['category_badge'] ?? 'primary' }}">
                            {{ $rNews['category_label'] ?? $rNews['category'] }}
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="fw-bold text-dark fs-6">{{ number_format($rNews['views']) }}</span>
                          <small class="text-muted d-block">ครั้ง</small>
                        </td>
                        <td>
                          <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 8px;">
                              <div class="progress-bar bg-{{ $rNews['interest_badge'] }}" role="progressbar"
                                style="width: {{ min(100, $rNews['percentage'] * 4) }}%"
                                aria-valuenow="{{ $rNews['percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                              </div>
                            </div>
                            <span class="fw-semibold small text-dark" style="min-width: 42px;">{{ $rNews['percentage'] }}%</span>
                          </div>
                        </td>
                        <td class="text-center">
                          <span class="badge bg-label-{{ $rNews['interest_badge'] }} px-2 py-1">
                            <i class="ti {{ $rNews['interest_icon'] }} me-1"></i>{{ $rNews['interest_tier'] }}
                          </span>
                        </td>
                        <td class="text-center">
                          <a href="{{ route('front-news-detail', $rNews['id']) }}" target="_blank"
                            class="btn btn-sm btn-icon btn-outline-primary" title="เปิดหน้าอ่านข่าวจริง">
                            <i class="ti tabler-external-link"></i>
                          </a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>

            <!-- TAB 2: CATEGORY SHARE -->
            <div class="tab-pane fade" id="tab-categories" role="tabpanel">
              <div class="row g-3">
                @foreach ($analytics['category_stats'] as $cStat)
                  <div class="col-md-6">
                    <div class="card border shadow-none p-3 h-100">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                          <span class="badge bg-label-{{ $cStat['badge'] }} px-2 py-1">
                            {{ $cStat['label'] }}
                          </span>
                          <span class="text-muted small">({{ $cStat['count'] }} ข่าว)</span>
                        </div>
                        <div class="text-end">
                          <span class="fw-bold text-dark fs-6">{{ number_format($cStat['views']) }}</span>
                          <span class="text-muted small">คลิก ({{ $cStat['percentage'] }}%)</span>
                        </div>
                      </div>
                      <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-{{ $cStat['badge'] }}" role="progressbar"
                          style="width: {{ $cStat['percentage'] }}%"
                          aria-valuenow="{{ $cStat['percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>

            <!-- TAB 3: CLICK AUDIT LOGS -->
            <div class="tab-pane fade" id="tab-click-logs" role="tabpanel">
              @if (!empty($analytics['recent_clicks']) && count($analytics['recent_clicks']) > 0)
                <div class="table-responsive text-nowrap border rounded-3">
                  <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th style="width: 160px;">เวลาที่กดคลิกอ่าน</th>
                        <th>หัวข้อข่าวสารที่สนใจ</th>
                        <th>หมวดหมู่</th>
                        <th>IP Address</th>
                        <th class="text-center">การนับยอด</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($analytics['recent_clicks'] as $log)
                        <tr>
                          <td class="text-muted small">
                            <i class="ti tabler-clock me-1 text-secondary"></i>{{ $log['clicked_at'] ?? '-' }}
                          </td>
                          <td class="fw-semibold text-dark text-truncate" style="max-width: 420px;">
                            {{ $log['title'] ?? '-' }}
                          </td>
                          <td>
                            <span class="badge bg-label-primary">{{ $log['category_label'] ?? $log['category'] ?? '-' }}</span>
                          </td>
                          <td><span class="badge bg-light text-dark border font-monospace">{{ $log['ip'] ?? '127.0.0.1' }}</span></td>
                          <td class="text-center">
                            <span class="badge bg-label-success">
                              <i class="ti tabler-circle-check me-1"></i>Unique Click (นับจริง)
                            </span>
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @else
                <div class="text-center py-5 border rounded-3 bg-light-subtle">
                  <i class="ti tabler-mouse fs-1 text-secondary opacity-50 mb-2 d-block"></i>
                  <h6 class="fw-bold text-dark mb-1">ยังไม่มีประวัติการคลิกใหม่ในเซสชันนี้</h6>
                  <p class="text-muted small mb-3">เมื่อผู้ใช้กดคลิกเข้าอ่านรายละเอียดข่าวสารจากหน้าพอร์ทัล ระบบจะบันทึกประวัติการคลิกแบบ Real-time ที่นี่ (โดยไม่นับตอนกดรีโหลดหน้า)</p>
                  <a href="{{ url('/news') }}" target="_blank" class="btn btn-primary btn-sm">
                    <i class="ti tabler-external-link me-1"></i>ทดลองคลิกอ่านข่าวที่หน้าเว็บ
                  </a>
                </div>
              @endif
            </div>
          </div>
        </div>

        <div class="modal-footer border-top py-2">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
          <a href="{{ url('/news') }}" target="_blank" class="btn btn-outline-primary btn-sm">
            <i class="ti tabler-external-link me-1"></i>เปิดดูหน้าเว็บข่าวสารจริง
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    let monthlyChart = null;

    function renderMonthlyNewsChart() {
      const chartEl = document.querySelector('#monthlyNewsEngagementChart');
      if (!chartEl) return;

      // Ensure ApexCharts library is loaded (with CDN fallback if needed)
      if (typeof ApexCharts === 'undefined') {
        if (!document.getElementById('apexcharts-cdn-script')) {
          const s = document.createElement('script');
          s.id = 'apexcharts-cdn-script';
          s.src = 'https://cdn.jsdelivr.net/npm/apexcharts';
          s.onload = function () { renderMonthlyNewsChart(); };
          document.head.appendChild(s);
        }
        return;
      }

      if (monthlyChart) {
        monthlyChart.destroy();
      }

      const options = {
        chart: {
          height: 270,
          type: 'area',
          toolbar: { show: false },
          parentHeightOffset: 0,
          fontFamily: 'inherit'
        },
        dataLabels: { enabled: false },
        stroke: {
          curve: 'smooth',
          width: [3, 2]
        },
        colors: ['#7367f0', '#28c76f'],
        fill: {
          type: 'gradient',
          gradient: {
            shadeIntensity: 0.8,
            opacityFrom: 0.5,
            opacityTo: 0.05,
            stops: [0, 95, 100]
          }
        },
        series: [
          {
            name: 'ยอดคลิกเข้าอ่านรายละเอียด (Views)',
            data: @json($analytics['monthly_stats']['series_views'] ?? [])
          },
          {
            name: 'จำนวนข่าวที่ประกาศ (News)',
            data: @json($analytics['monthly_stats']['series_news'] ?? [])
          }
        ],
        xaxis: {
          categories: @json($analytics['monthly_stats']['categories'] ?? []),
          axisBorder: { show: false },
          axisTicks: { show: false },
          labels: {
            style: {
              colors: '#6e6b7b',
              fontSize: '12px',
              fontWeight: 500
            }
          }
        },
        yaxis: [
          {
            title: { text: 'ยอดเข้าชม (ครั้ง)', style: { color: '#7367f0', fontSize: '11px', fontWeight: 600 } },
            labels: {
              formatter: function (val) { return Math.round(val); },
              style: { colors: '#6e6b7b' }
            }
          },
          {
            opposite: true,
            title: { text: 'จำนวนข่าว (เรื่อง)', style: { color: '#28c76f', fontSize: '11px', fontWeight: 600 } },
            labels: {
              formatter: function (val) { return Math.round(val); },
              style: { colors: '#6e6b7b' }
            }
          }
        ],
        tooltip: {
          shared: true,
          intersect: false,
          theme: 'light',
          y: {
            formatter: function (y, { seriesIndex }) {
              if (typeof y !== "undefined") {
                return seriesIndex === 0 ? y + " ครั้ง" : y + " เรื่อง";
              }
              return y;
            }
          }
        },
        legend: {
          position: 'top',
          horizontalAlign: 'right',
          fontSize: '12px',
          markers: { radius: 12 }
        },
        grid: {
          borderColor: '#ebe9f1',
          strokeDashArray: 4,
          padding: { top: -10, bottom: -5 }
        }
      };

      monthlyChart = new ApexCharts(chartEl, options);
      monthlyChart.render();
    }

    // Modal shown trigger so ApexCharts has correct width and dimensions
    const modalEl = document.getElementById('newsAnalyticsModal');
    if (modalEl) {
      modalEl.addEventListener('shown.bs.modal', function () {
        setTimeout(renderMonthlyNewsChart, 120);
      });
    }
  });
</script>
@endsection
