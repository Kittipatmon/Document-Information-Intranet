@php
  $configData = Helper::appClasses();
  $isFront = true;
  $customizerHidden = 'customizer-hide';
@endphp

@extends('layouts/commonMaster')

@section('layoutContent')
  <style>
    /* ซ่อนปุ่ม Theme / Template Customizer (ไอคอนฟันเฟืองสีม่วง) ในหน้าหลัก / หน้า Front */
    .template-customizer,
    .template-customizer-open-btn,
    .customizer-hide .template-customizer,
    .customizer-hide .template-customizer-open-btn {
      display: none !important;
      visibility: hidden !important;
      opacity: 0 !important;
      pointer-events: none !important;
    }

    /* แนบ Footer เข้ากับเนื้อหาด้านบนให้สนิท ไม่มีช่องว่างหรือกรอบ */
    .front-main-content {
      margin-bottom: 0 !important;
      padding-bottom: 0 !important;
    }

    /* Drag-to-Scroll สำหรับตารางข้อมูลทุกหน้า (กดค้างแล้วเลื่อนได้ ทั้งเมาส์และมือถือ) */
    .table-responsive {
      cursor: grab;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      touch-action: pan-x pan-y !important;
      scrollbar-width: thin;
      position: relative;
    }

    .table-responsive:active {
      cursor: grabbing;
    }

    .table-responsive.is-dragging {
      cursor: grabbing !important;
      user-select: none !important;
      -webkit-user-select: none !important;
    }

    .table-responsive.is-dragging * {
      cursor: grabbing !important;
      user-select: none !important;
      -webkit-user-select: none !important;
      pointer-events: none !important;
    }

    @media (max-width: 991.98px) {
      .table-responsive table {
        -webkit-touch-callout: none !important;
        -webkit-user-select: none !important;
        user-select: none !important;
      }
    }

    /* ==========================================================================
         ENTERPRISE MULTI-DEVICE RESPONSIVE SYSTEM
         (Mobile, iPad / Tablet, Laptop / Notebook, Desktop PC Standard & Ultrawide)
         ========================================================================== */

    /* --------------------------------------------------------------------------
         1. MOBILE DEVICES (< 768px: iPhone, Android, Small & Large Phones)
         -------------------------------------------------------------------------- */
    @media (max-width: 767.98px) {

      /* Page Wrappers */
      .dar-page-wrapper,
      .dist-page-wrapper,
      .complaint-page-wrapper,
      .kpi-page-wrapper,
      .portal-page-wrapper {
        padding: 1rem 0.65rem 2.5rem !important;
        max-width: 100% !important;
      }

      /* Hero Headers */
      .reg-hero-header,
      .review-hero-header,
      .cal-hero-header,
      .complaint-hero-header,
      .dist-hero-header,
      .kpi-hero-header,
      .dar-detail-hero-header {
        padding: 1.25rem 0.5rem 1.5rem !important;
      }

      .hero-title-main,
      .dar-detail-hero-header h2 {
        font-size: 1.25rem !important;
        line-height: 1.35 !important;
      }

      .hero-title-sub {
        font-size: 0.95rem !important;
        display: block !important;
        margin-top: 0.25rem !important;
      }

      .hero-desc,
      .dar-detail-hero-header p {
        font-size: 0.8rem !important;
        line-height: 1.4 !important;
      }

      .hero-top-actions,
      .dar-hero-top-actions {
        width: 100% !important;
        overflow-x: auto !important;
        flex-wrap: nowrap !important;
        padding-bottom: 4px !important;
        margin-bottom: 0.75rem !important;
        -webkit-overflow-scrolling: touch;
      }

      .hero-top-actions .btn,
      .dar-hero-top-actions .btn {
        font-size: 0.75rem !important;
        padding: 0.35rem 0.65rem !important;
        white-space: nowrap !important;
      }

      .hero-counter-box,
      .dar-hero-counter-box {
        width: 100% !important;
        min-width: auto !important;
        margin-top: 0.75rem !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 0.65rem 1rem !important;
      }

      .hero-counter-box .display-6,
      .dar-hero-counter-box .h4 {
        font-size: 1.4rem !important;
      }

      /* Mobile Modals: Clean full width & touch scrollable */
      .modal-dialog {
        max-width: calc(100vw - 16px) !important;
        width: calc(100vw - 16px) !important;
        margin: 8px auto !important;
      }

      .modal-content {
        border-radius: 12px !important;
      }

      .review-modal-header {
        padding: 0.75rem 0.9rem !important;
      }

      .review-modal-icon-box {
        width: 36px !important;
        height: 36px !important;
        border-radius: 8px !important;
      }

      .review-modal-icon-box i {
        font-size: 1.2rem !important;
      }

      .review-modal-title {
        font-size: 0.95rem !important;
      }

      .review-modal-meta-pill {
        font-size: 0.68rem !important;
        padding: 2px 6px !important;
      }

      .review-modal-body {
        padding: 1rem 0.85rem !important;
        max-height: calc(100vh - 170px) !important;
        overflow-y: auto !important;
      }

      .review-modal-footer {
        padding: 0.75rem 0.85rem !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
      }

      .review-modal-footer .btn {
        flex: 1 1 auto !important;
        min-height: 40px !important;
        font-size: 0.82rem !important;
      }

      /* Tables on Mobile: Remove sticky action so it doesn't block viewport */
      .approval-table th.col-sticky-action,
      .approval-table td.col-sticky-action {
        position: static !important;
        box-shadow: none !important;
      }

      .table th,
      .table td {
        padding: 0.65rem 0.5rem !important;
        font-size: 0.82rem !important;
      }
    }

    /* --------------------------------------------------------------------------
         2. IPAD / TABLET PORTRAIT (768px - 991.98px: iPad 10.2", iPad Air, iPad Mini)
         -------------------------------------------------------------------------- */
    @media (min-width: 768px) and (max-width: 991.98px) {

      /* Page Wrappers */
      .dar-page-wrapper,
      .dist-page-wrapper,
      .complaint-page-wrapper,
      .kpi-page-wrapper,
      .portal-page-wrapper {
        padding: 1.25rem 1rem 2.5rem !important;
        max-width: 100% !important;
      }

      /* Hero Headers */
      .reg-hero-header,
      .review-hero-header,
      .cal-hero-header,
      .complaint-hero-header,
      .dist-hero-header,
      .kpi-hero-header,
      .dar-detail-hero-header {
        padding: 1.5rem 0 1.75rem !important;
      }

      .hero-title-main {
        font-size: 1.35rem !important;
      }

      .hero-title-sub {
        font-size: 1rem !important;
      }

      .hero-desc {
        font-size: 0.84rem !important;
      }

      .hero-counter-box,
      .dar-hero-counter-box {
        min-width: 175px !important;
        padding: 0.55rem 0.85rem !important;
      }

      /* Modals on iPad */
      .modal-dialog.modal-xl,
      .modal-dialog.modal-lg {
        max-width: min(94vw, 880px) !important;
        margin: 1.25rem auto !important;
      }

      .review-modal-header {
        padding: 0.85rem 1.25rem !important;
      }

      .review-modal-body {
        padding: 1.25rem 1.25rem !important;
        max-height: calc(100vh - 190px) !important;
        overflow-y: auto !important;
      }

      .review-modal-footer {
        padding: 0.75rem 1.25rem !important;
      }

      /* Tables on iPad */
      .approval-table th,
      .approval-table td {
        padding: 0.75rem 0.6rem !important;
        font-size: 0.84rem !important;
      }

      .approval-table th.col-sticky-action,
      .approval-table td.col-sticky-action {
        width: 195px !important;
        min-width: 180px !important;
      }
    }

    /* --------------------------------------------------------------------------
         3. LAPTOP / NOTEBOOK (992px - 1399.98px: 1280px, 1366px, 1440px & Scaled)
         -------------------------------------------------------------------------- */
    @media (min-width: 992px) and (max-width: 1399.98px) {

      /* Page wrappers and outer containers */
      .dar-page-wrapper,
      .dist-page-wrapper,
      .complaint-page-wrapper,
      .kpi-page-wrapper,
      .portal-page-wrapper {
        padding: 1.5rem 1.25rem 2.5rem !important;
        max-width: 100% !important;
      }

      /* Hero Headers Height & Spacing (fit vertically in notebook viewport) */
      .reg-hero-header,
      .review-hero-header,
      .cal-hero-header,
      .complaint-hero-header,
      .dist-hero-header,
      .kpi-hero-header,
      .dar-detail-hero-header {
        padding: 1.5rem 0 2rem !important;
      }

      .hero-title-main,
      .dar-detail-hero-header h2 {
        font-size: 1.45rem !important;
        line-height: 1.3 !important;
      }

      .hero-title-sub {
        font-size: 1.05rem !important;
      }

      .hero-desc,
      .dar-detail-hero-header p {
        font-size: 0.86rem !important;
        line-height: 1.45 !important;
      }

      /* Top Action Buttons in Hero Header */
      .hero-top-actions .btn,
      .dar-hero-top-actions .btn {
        font-size: 0.78rem !important;
        padding: 0.4rem 0.75rem !important;
      }

      /* Counter / Stat Badge in Hero Header */
      .hero-counter-box,
      .dar-hero-counter-box {
        min-width: 190px !important;
        padding: 0.65rem 0.85rem !important;
      }

      .hero-counter-box .display-6,
      .dar-hero-counter-box .h4 {
        font-size: 1.5rem !important;
      }

      /* Modals on Notebook Displays: body scrollable with visible footer */
      .modal-dialog.modal-xl {
        max-width: min(1360px, 96vw) !important;
        margin: 0.85rem auto !important;
      }

      .review-modal-header {
        padding: 0.95rem 1.75rem !important;
      }

      .review-modal-title {
        font-size: 1.05rem !important;
      }

      .review-modal-icon-box {
        width: 42px !important;
        height: 42px !important;
        border-radius: 10px !important;
      }

      .review-modal-icon-box i {
        font-size: 1.35rem !important;
      }

      .review-modal-meta-pill {
        font-size: 0.75rem !important;
        padding: 0.2rem 0.55rem !important;
      }

      .review-modal-body {
        padding: 1.25rem 1.75rem !important;
        max-height: calc(100vh - 200px) !important;
        overflow-y: auto !important;
      }

      .review-modal-footer {
        padding: 0.85rem 1.75rem !important;
      }

      /* Filter / Stat cards on notebook */
      .stat-filter-card .card-body {
        padding: 1rem 0.85rem !important;
      }

      .card-stat-count {
        font-size: 1.75rem !important;
      }

      /* Table padding on notebook */
      .approval-table th,
      .approval-table td {
        padding: 0.75rem 0.65rem !important;
        font-size: 0.84rem !important;
      }
    }

    /* --------------------------------------------------------------------------
         4. DESKTOP PC STANDARD & LARGE SCREENS (>= 1400px: 1920x1080 Full HD, etc.)
         -------------------------------------------------------------------------- */
    @media (min-width: 1400px) {

      .dar-page-wrapper,
      .dist-page-wrapper,
      .complaint-page-wrapper,
      .kpi-page-wrapper,
      .portal-page-wrapper {
        padding: 2rem 1.5rem 3rem !important;
        max-width: 1520px !important;
        margin-left: auto !important;
        margin-right: auto !important;
      }

      .reg-hero-header,
      .review-hero-header,
      .cal-hero-header,
      .complaint-hero-header,
      .dist-hero-header,
      .kpi-hero-header,
      .dar-detail-hero-header {
        padding: 2.25rem 0 2.5rem !important;
      }

      .hero-title-main,
      .dar-detail-hero-header h2 {
        font-size: 1.75rem !important;
      }

      .hero-title-sub {
        font-size: 1.2rem !important;
      }

      .modal-dialog.modal-xl {
        max-width: 1380px !important;
        margin: 1.75rem auto !important;
      }

      .review-modal-header {
        padding: 1.25rem 2.25rem !important;
      }

      .review-modal-body {
        padding: 1.75rem 2.25rem !important;
        max-height: calc(100vh - 220px) !important;
        overflow-y: auto !important;
      }

      .review-modal-footer {
        padding: 1rem 2.25rem !important;
      }

      .approval-table th,
      .approval-table td {
        padding: 0.85rem 0.85rem !important;
        font-size: 0.88rem !important;
      }
    }

    /* --------------------------------------------------------------------------
         5. ULTRAWIDE & 4K MONITORS (>= 1920px: 2K, 4K, 3840px)
         -------------------------------------------------------------------------- */
    @media (min-width: 1920px) {
      .container-xxl {
        max-width: 1560px !important;
      }

      .dar-page-wrapper,
      .dist-page-wrapper,
      .complaint-page-wrapper,
      .kpi-page-wrapper,
      .portal-page-wrapper {
        max-width: 1560px !important;
      }
    }
  </style>

  {{-- Header: Start --}}
  @include('layouts/sections/navbar/navbar-front')
  {{-- Header: End --}}

  {{-- Main Content: Start --}}
  <main class="front-main-content">
    @yield('content')
  </main>
  {{-- Main Content: End --}}

  {{-- Footer: Start --}}
  @include('layouts/sections/footer/footer-front')
  {{-- Footer: End --}}

  <script>
    (function() {
      function setupGlobalDragScroll(container) {
        if (!container || container.dataset.dragScrollInit) return;
        container.dataset.dragScrollInit = 'true';

        let isMouseDown = false,
          startX = 0,
          scrollLeftStart = 0,
          isDragging = false,
          suppressClick = false;
        let lastClientX = 0,
          lastTime = 0,
          velocity = 0,
          rafId = null;

        // Mouse Drag (Desktop)
        container.addEventListener('mousedown', function(e) {
          if (e.button !== 0) return;
          const tag = (e.target.tagName || '').toLowerCase();
          if (tag === 'input' || tag === 'select' || tag === 'textarea') return;

          if (rafId) cancelAnimationFrame(rafId);
          isMouseDown = true;
          isDragging = false;
          suppressClick = false;
          startX = e.clientX;
          scrollLeftStart = container.scrollLeft;
          lastClientX = e.clientX;
          lastTime = Date.now();
          velocity = 0;
        });

        window.addEventListener('mousemove', function(e) {
          if (!isMouseDown) return;
          const dx = e.clientX - startX;
          if (!isDragging && Math.abs(dx) > 4) {
            isDragging = true;
            container.classList.add('is-dragging');
          }
          if (isDragging) {
            e.preventDefault();
            container.scrollLeft = scrollLeftStart - dx;
            const now = Date.now();
            const dt = now - lastTime;
            if (dt > 0) velocity = (e.clientX - lastClientX) / dt;
            lastClientX = e.clientX;
            lastTime = now;
          }
        }, {
          passive: false
        });

        window.addEventListener('mouseup', function(e) {
          if (!isMouseDown) return;
          isMouseDown = false;
          container.classList.remove('is-dragging');
          if (isDragging) {
            suppressClick = true;
            setTimeout(() => {
              suppressClick = false;
            }, 80);
            if (Math.abs(velocity) > 0.15) {
              let speed = velocity * 140;

              function glide() {
                if (Math.abs(speed) < 0.5) return;
                container.scrollLeft -= speed * 0.08;
                speed *= 0.90;
                rafId = requestAnimationFrame(glide);
              }
              rafId = requestAnimationFrame(glide);
            }
          }
        });

        container.addEventListener('click', function(e) {
          if (suppressClick || isDragging) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            return false;
          }
        }, true);

        // Touch Drag (Mobile)
        let touchStartX = 0,
          touchStartY = 0,
          touchScrollLeft = 0,
          isTouching = false,
          isTouchDragging = false;
        let touchVelocity = 0,
          touchLastX = 0,
          touchLastTime = 0;

        container.addEventListener('touchstart', function(e) {
          if (e.touches.length !== 1) return;
          if (rafId) cancelAnimationFrame(rafId);
          const touch = e.touches[0];
          touchStartX = touch.clientX;
          touchStartY = touch.clientY;
          touchScrollLeft = container.scrollLeft;
          touchLastX = touch.clientX;
          touchLastTime = Date.now();
          isTouching = true;
          isTouchDragging = false;
          touchVelocity = 0;
        }, {
          passive: true
        });

        container.addEventListener('touchmove', function(e) {
          if (!isTouching || e.touches.length !== 1) return;
          const touch = e.touches[0];
          const dx = touch.clientX - touchStartX;
          const dy = touch.clientY - touchStartY;

          if (!isTouchDragging) {
            if (Math.abs(dx) > 6 && Math.abs(dx) > Math.abs(dy)) {
              isTouchDragging = true;
              container.classList.add('is-dragging');
            }
          }

          if (isTouchDragging) {
            container.scrollLeft = touchScrollLeft - dx;
            const now = Date.now();
            const dt = now - touchLastTime;
            if (dt > 0) touchVelocity = (touch.clientX - touchLastX) / dt;
            touchLastX = touch.clientX;
            touchLastTime = now;
            if (e.cancelable) e.preventDefault();
          }
        }, {
          passive: false
        });

        container.addEventListener('touchend', function(e) {
          if (!isTouching) return;
          isTouching = false;
          if (isTouchDragging) {
            container.classList.remove('is-dragging');
            suppressClick = true;
            setTimeout(() => {
              suppressClick = false;
            }, 80);
            if (Math.abs(touchVelocity) > 0.15) {
              let speed = touchVelocity * 140;

              function touchGlide() {
                if (Math.abs(speed) < 0.5) return;
                container.scrollLeft -= speed * 0.08;
                speed *= 0.90;
                requestAnimationFrame(touchGlide);
              }
              rafId = requestAnimationFrame(touchGlide);
            }
          }
          isTouchDragging = false;
        }, {
          passive: true
        });

        container.addEventListener('touchcancel', function() {
          isTouching = false;
          isTouchDragging = false;
          container.classList.remove('is-dragging');
        }, {
          passive: true
        });
      }

      function initGlobalTables() {
        document.querySelectorAll('.table-responsive').forEach(setupGlobalDragScroll);
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGlobalTables);
      } else {
        initGlobalTables();
      }

      const observer = new MutationObserver(initGlobalTables);
      observer.observe(document.body, {
        childList: true,
        subtree: true
      });
    })();
  </script>
@endsection
