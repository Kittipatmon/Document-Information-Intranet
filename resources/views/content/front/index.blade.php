@php
  $pageConfigs = ['myLayout' => 'front'];
  $heroBgImage = !empty($bgSettings['image_url'])
      ? (str_starts_with($bgSettings['image_url'], 'http')
          ? $bgSettings['image_url']
          : asset($bgSettings['image_url']))
      : asset('assets/img/portal/kumwell_dcc_hero_banner.jpg');
  $heroOverlayPct = isset($bgSettings['overlay_opacity']) ? (int) $bgSettings['overlay_opacity'] : 70;
  $heroOverlayMid = $heroOverlayPct / 100;
  $heroOverlayStart = max(0, round($heroOverlayMid - 0.35, 2));
  $heroOverlayEnd = min(1, round($heroOverlayMid + 0.13, 2));
@endphp

@extends('layouts/layoutFront')

@section('title', 'หน้าหลัก - ระบบ QMES')

@section('page-style')
  <style>
    body {
      background-color: #f4f5f7;
      color: #212529;
      font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    /* --- 1. Kumwell Hero Banner Style (Image 4) --- */
    .kumwell-hero-section {
      background-color: {{ $bgSettings['bg_color'] ?? '#031429' }};
      background-image:
        linear-gradient(to right, rgba(2, 18, 41, {{ $heroOverlayStart }}) 0%, rgba(2, 18, 41, {{ $heroOverlayMid }}) 60%, rgba(2, 18, 41, {{ $heroOverlayEnd }}) 100%),
        url('{{ $heroBgImage }}');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      min-height: 420px;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    @media (min-width: 992px) {
      .kumwell-hero-section {
        min-height: 440px;
      }
    }

    @media (max-width: 767.98px) {
      .kumwell-hero-section {
        min-height: auto !important;
        padding: 2.25rem 0 1.75rem !important;
      }

      .kumwell-pill-btn {
        min-width: unset !important;
        width: 100% !important;
        max-width: 320px !important;
        font-size: 0.95rem !important;
        padding: 10px 20px !important;
      }

      .kumwell-cert-card {
        min-width: unset !important;
        width: 100% !important;
        max-width: 320px !important;
      }

      .kumwell-news-strip {
        height: 40px !important;
      }

      .kumwell-news-badge {
        padding: 0 14px !important;
        font-size: 0.78rem !important;
      }

      .kumwell-marquee-track {
        font-size: 0.8rem !important;
      }
    }

    /* 3 Blue Pill Buttons on the Right */
    .kumwell-pill-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(180deg, #0284c7 0%, #0369a1 100%);
      color: #ffffff !important;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: 0.2px;
      padding: 10px 32px;
      border-radius: 9999px;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.35);
      border: 1px solid rgba(255, 255, 255, 0.25);
      transition: all 0.22s ease;
      min-width: 270px;
      text-align: center;
      cursor: pointer;
    }

    .kumwell-pill-btn:hover {
      background: linear-gradient(180deg, #38bdf8 0%, #0284c7 100%);
      color: #ffffff !important;
      transform: translateY(-2px);
      box-shadow: 0 8px 22px rgba(2, 132, 199, 0.55), inset 0 1px 1px rgba(255, 255, 255, 0.6);
    }

    .kumwell-pill-btn:active {
      transform: translateY(1px);
    }

    /* White ISO 9001 Certified Card Box */
    .kumwell-cert-card {
      background: #ffffff;
      border-radius: 6px;
      padding: 8px 18px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.45);
      border: 1px solid #cbd5e1;
      min-width: 270px;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .kumwell-cert-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.6);
    }

    .cert-title {
      font-size: 0.62rem;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: 0.6px;
      line-height: 1;
    }

    .cert-sub {
      font-size: 1.15rem;
      font-weight: 900;
      color: #0f172a;
      letter-spacing: -0.2px;
      line-height: 1.15;
    }

    .cert-agency {
      font-size: 0.56rem;
      color: #64748b;
      font-weight: 600;
      line-height: 1;
    }

    /* UKAS Stamp Box */
    .ukas-box {
      border: 1.5px solid #0f172a;
      padding: 2px 4px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-width: 48px;
      background: #ffffff;
    }

    .ukas-crown {
      font-size: 0.85rem;
      line-height: 1;
      color: #0f172a;
    }

    .ukas-text {
      font-size: 0.62rem;
      font-weight: 900;
      color: #0f172a;
      letter-spacing: 0.5px;
      line-height: 1;
    }

    .ukas-sub {
      font-size: 0.38rem;
      font-weight: 700;
      color: #0f172a;
      text-align: center;
      line-height: 0.9;
    }

    /* --- 2. News Strip Bar (Image 4) --- */
    .kumwell-news-strip {
      background-color: #08090a;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      min-height: 42px;
      overflow: hidden;
    }

    .kumwell-news-badge {
      background-color: #d32f2f;
      color: #ffffff;
      font-weight: 800;
      font-size: 0.88rem;
      letter-spacing: 0.6px;
      padding: 0 22px;
      white-space: nowrap;
      user-select: none;
      flex-shrink: 0;
    }

    .kumwell-news-ticker {
      background-color: #08090a;
      white-space: nowrap;
      position: relative;
      overflow: hidden;
    }

    .kumwell-marquee-track {
      display: inline-block;
      padding-left: 100%;
      animation: kumwellMarquee 32s linear infinite;
      color: #ffffff;
      font-size: 0.88rem;
    }

    .kumwell-marquee-track:hover {
      animation-play-state: paused;
    }

    .kumwell-news-item {
      font-weight: 500;
      color: #f1f5f9;
    }

    .kumwell-news-divider {
      color: #e50914;
      padding: 0 16px;
      font-weight: bold;
    }

    @keyframes kumwellMarquee {
      0% {
        transform: translate3d(0, 0, 0);
      }

      100% {
        transform: translate3d(-100%, 0, 0);
      }
    }

    /* --- 3. DCC ONLINE Section (Image 4) --- */
    .kumwell-dcc-online {
      background-color: #00254f;
      background-image:
        repeating-linear-gradient(135deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.02) 12px, transparent 12px, transparent 24px),
        linear-gradient(180deg, #001f44 0%, #002a5c 100%);
      color: #ffffff;
      border-bottom: 2px solid #03407c;
      padding-top: 1.5rem !important;
      padding-bottom: 2.25rem !important;
    }

    .dcc-title {
      font-size: clamp(1.85rem, 3.2vw, 2.4rem);
      font-weight: 900;
      letter-spacing: 0.4px;
      color: #ffffff;
      line-height: 1.1;
    }

    .dcc-sub1 {
      font-size: 1rem;
      font-weight: 600;
      color: #38bdf8;
      letter-spacing: 0.2px;
    }

    .dcc-sub2 {
      font-size: 0.90rem;
      color: rgba(255, 255, 255, 0.88);
    }

    .dcc-v-divider {
      width: 2px;
      height: 100%;
      min-height: 80px;
      background: linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.25) 30%, rgba(255, 255, 255, 0.25) 70%, transparent 100%);
    }

    /* =========================================================
                                                         DCC ONLINE Quick Actions Grid (Responsive Desktop & Mobile)
                                                         ========================================================= */
    .dcc-cards-grid {
      display: flex;
      flex-wrap: nowrap;
      gap: 12px;
      align-items: flex-start;
      justify-content: flex-start;
      width: 100%;
      margin-top: -6px;
    }

    .dcc-card {
      cursor: pointer;
      transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      flex: 1 1 0;
      min-width: 90px;
      padding: 4px 4px 6px 4px;
      border-radius: 12px;
      text-decoration: none !important;
    }

    .dcc-card:hover {
      transform: translateY(-4px);
    }

    .dcc-card:hover .dcc-card-text {
      color: #38bdf8 !important;
      text-shadow: 0 0 10px rgba(56, 189, 248, 0.4);
    }

    .dcc-card-icon-wrapper {
      width: 80px;
      height: 80px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      margin: 0 auto 3px auto !important;
      filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.38));
      transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.25s ease;
    }

    .dcc-card:hover .dcc-card-icon-wrapper {
      transform: translateY(-3px) scale(1.06);
      filter: drop-shadow(0 12px 24px rgba(0, 0, 0, 0.52));
    }

    .dcc-glossy-svg {
      width: 80px;
      height: 80px;
      display: block;
    }

    .dcc-hero-symbol {
      transform-origin: 40px 40px;
      transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .dcc-card:hover .dcc-hero-symbol {
      transform: scale(1.07);
    }

    .dcc-card-text {
      color: #ffffff;
      font-size: 1.02rem;
      font-weight: 700;
      letter-spacing: 0.15px;
      transition: color 0.2s ease;
      display: block;
      margin-top: 5px;
      line-height: 1.34;
      word-break: normal;
      overflow-wrap: break-word;
      text-align: center;
      overflow: visible;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.75), 0 2px 8px rgba(0, 0, 0, 0.4);
    }

    /* iPad / Tablet Portrait Responsive (768px - 991.98px) */
    @media (min-width: 768px) and (max-width: 991.98px) {
      .dcc-cards-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 16px !important;
      }

      .dcc-card {
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.32);
        border-radius: 14px;
        padding: 16px 14px;
        min-height: 140px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
      }

      .dcc-card-text {
        font-size: 1rem !important;
        line-height: 1.35 !important;
      }
    }

    /* iPad Landscape & Small Laptop (992px - 1199.98px) */
    @media (min-width: 992px) and (max-width: 1199.98px) {
      .dcc-cards-grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 12px !important;
      }

      .dcc-card {
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.32);
        border-radius: 12px;
        padding: 10px 6px;
        min-height: 130px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
      }

      .dcc-card-icon-wrapper,
      .dcc-glossy-svg {
        width: 66px !important;
        height: 66px !important;
      }

      .dcc-card-text {
        font-size: 0.88rem !important;
        line-height: 1.25 !important;
      }
    }

    /* Notebook Responsive (1200px - 1399.98px) */
    @media (min-width: 1200px) and (max-width: 1399.98px) {
      .dcc-cards-grid {
        gap: 8px !important;
      }

      .dcc-card {
        padding: 4px 2px 6px 2px !important;
      }

      .dcc-card-icon-wrapper,
      .dcc-glossy-svg {
        width: 68px !important;
        height: 68px !important;
      }

      .dcc-hero-symbol {
        transform-origin: 34px 34px !important;
      }

      .dcc-card-text {
        font-size: 0.88rem !important;
        line-height: 1.25 !important;
        margin-top: 4px !important;
      }
    }

    /* Mobile Responsive (Below 768px - iPhone 16 @ 393px, Android) */
    @media (max-width: 767.98px) {
      .kumwell-dcc-online {
        padding-top: 1.75rem !important;
        padding-bottom: 2rem !important;
      }

      .dcc-title {
        font-size: 1.85rem !important;
        text-align: center;
        letter-spacing: 0.5px;
      }

      .dcc-sub1 {
        font-size: 0.92rem !important;
        text-align: center;
      }

      .dcc-sub2 {
        font-size: 0.82rem !important;
        text-align: center;
        margin-bottom: 1.25rem !important;
        opacity: 0.9;
      }

      .dcc-cards-grid {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px 10px !important;
        width: 100% !important;
      }

      .dcc-card {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: flex-start !important;
        background: rgba(255, 255, 255, 0.20) !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.35) !important;
        border-radius: 14px !important;
        padding: 14px 8px 12px !important;
        min-height: 132px;
        width: 100% !important;
        box-sizing: border-box !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
      }

      .dcc-card:active {
        transform: scale(0.97) !important;
        background: rgba(255, 255, 255, 0.32) !important;
      }

      .dcc-card-icon-wrapper {
        width: 62px !important;
        height: 62px !important;
        margin-bottom: 6px !important;
      }

      .dcc-glossy-svg {
        width: 62px !important;
        height: 62px !important;
      }

      .dcc-card-text {
        font-size: 0.94rem !important;
        font-weight: 700 !important;
        white-space: normal !important;
        line-height: 1.32 !important;
        margin-top: 5px !important;
        word-break: normal !important;
        overflow-wrap: break-word !important;
        text-align: center !important;
        padding: 0 4px;
        max-width: 100% !important;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.7) !important;
      }

      /* Card 7 (แจ้งเรื่องร้องเรียน): ขยายลงแนวตั้งสมดุลกับแถวบน ให้เต็ม 2 คอลัมน์อย่างสวยงาม */
      .dcc-cards-grid .dcc-card:last-child {
        grid-column: span 2;
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        padding: 16px 12px 14px !important;
        min-height: 132px !important;
        background: linear-gradient(180deg, rgba(234, 88, 12, 0.30) 0%, rgba(255, 255, 255, 0.20) 100%) !important;
        border: 1px solid rgba(234, 88, 12, 0.55) !important;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.35) !important;
        border-radius: 14px !important;
        width: 100% !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
      }

      .dcc-cards-grid .dcc-card:last-child .dcc-card-icon-wrapper {
        width: 62px !important;
        height: 62px !important;
        margin-bottom: 6px !important;
      }

      .dcc-cards-grid .dcc-card:last-child .dcc-glossy-svg {
        width: 62px !important;
        height: 62px !important;
      }

      .dcc-cards-grid .dcc-card:last-child .dcc-card-text {
        text-align: center !important;
        font-size: 1.02rem !important;
        font-weight: 700 !important;
        margin-top: 4px !important;
        color: #fed7aa !important;
      }
    }

    /* --- 4. News Section --- */
    .kmutt-news-container {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 4px;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    }

    .news-photo-box {
      border-radius: 4px;
      overflow: hidden;
      position: relative;
    }

    .news-photo-box img {
      width: 100%;
      height: 280px;
      object-fit: cover;
      display: block;
      transition: transform 0.3s ease;
    }

    @media (max-width: 767.98px) {
      .news-photo-box img {
        height: 210px;
      }
    }

    .news-photo-box:hover img {
      transform: scale(1.03);
    }

    /* --- News Table Styles --- */
    .hover-orange:hover {
      color: #ea580c !important;
    }

    .text-truncate-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .news-filter-btn {
      border-radius: 20px;
      font-size: 0.82rem;
      font-weight: 600;
      padding: 0.35rem 0.85rem;
      transition: all 0.2s ease;
    }

    .news-filter-btn.active {
      background-color: #ea580c !important;
      color: #ffffff !important;
      border-color: #ea580c !important;
      box-shadow: 0 2px 8px rgba(234, 88, 12, 0.35);
    }

    .news-table-hover tbody tr {
      transition: background-color 0.15s ease;
    }

    .news-table-hover tbody tr:hover {
      background-color: #fff9f5;
    }

    /* --- 5. Floating Widgets (Coordinated with Scroll-to-Top to prevent overlap) --- */
    .kmutt-floating-right {
      position: fixed;
      bottom: 80px;
      right: 20px;
      z-index: 1050;
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 10px;
    }

    @media (max-width: 575.98px) {
      .kmutt-floating-right {
        bottom: 74px;
        right: 14px;
      }
    }

    .dcc-3d-floating-btn {
      position: relative;
      display: inline-block;
      cursor: pointer;
      background: none;
      border: none;
      padding: 0;
      outline: none;
      transition: transform 0.22s cubic-bezier(0.175, 0.885, 0.32, 1.275), filter 0.22s ease;
      filter: drop-shadow(0 4px 10px rgba(255, 70, 0, 0.4)) drop-shadow(0 6px 14px rgba(0, 0, 0, 0.3));
      user-select: none;
      line-height: 0;
    }

    .dcc-3d-floating-btn .dcc-3d-svg {
      width: 130px;
      height: auto;
      display: block;
      transition: all 0.22s ease;
    }

    @media (min-width: 768px) {
      .dcc-3d-floating-btn .dcc-3d-svg {
        width: 145px;
      }
    }

    .dcc-3d-floating-btn:hover {
      transform: translateY(-3px) scale(1.04);
      filter: drop-shadow(0 6px 15px rgba(255, 90, 0, 0.55)) drop-shadow(0 10px 20px rgba(0, 0, 0, 0.38));
    }

    .dcc-3d-floating-btn:active {
      transform: translateY(2px) scale(0.97);
      filter: drop-shadow(0 3px 8px rgba(255, 60, 0, 0.3)) drop-shadow(0 4px 10px rgba(0, 0, 0, 0.3));
    }

    @keyframes dccRayPulse {

      0%,
      100% {
        transform: scale(1);
        opacity: 1;
      }

      50% {
        transform: scale(1.15);
        opacity: 0.88;
      }
    }

    .dcc-ray-group {
      transform-origin: 70px 20px;
      animation: dccRayPulse 2s infinite ease-in-out;
    }

    /* Document Registration Styles (ขึ้นทะเบียนเอกสาร - Clean White & Teal Aesthetic) */
    .doc-reg-section-styled {
      background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
      position: relative;
      border-top: 1px solid #e2e8f0;
      border-bottom: 1px solid #e2e8f0;
      overflow: hidden;
      padding-top: 4.75rem;
      padding-bottom: 5.25rem;
    }

    @media (max-width: 767.98px) {
      .doc-reg-section-styled {
        padding-top: 3rem;
        padding-bottom: 3.5rem;
      }
    }

    .doc-reg-watermark {
      position: absolute;
      pointer-events: none;
      user-select: none;
      z-index: 0;
    }

    .doc-reg-watermark-center {
      top: 50%;
      right: 4%;
      transform: translateY(-50%) rotate(-8deg);
      width: 520px;
      height: 520px;
      max-width: 90vw;
      opacity: 0.05;
      color: #0f172a;
    }

    .doc-reg-watermark-left {
      bottom: -40px;
      left: -40px;
      width: 320px;
      height: 320px;
      opacity: 0.035;
      transform: rotate(15deg);
      color: #0f172a;
    }

    .doc-reg-content-layer {
      position: relative;
      z-index: 1;
    }

    .doc-reg-card {
      background: #ffffff;
      border: 1px solid #e2e8f0 !important;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06) !important;
      border-radius: 14px !important;
      overflow: hidden;
    }

    .doc-reg-card-header {
      background: #ffffff;
      border-bottom: 1px solid #e2e8f0;
      padding: 15px 20px;
    }

    .doc-reg-dark-header {
      background: linear-gradient(135deg, #0f2744 0%, #1e3a8a 100%) !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
      color: #ffffff !important;
      padding: 16px 24px !important;
      min-height: 58px;
    }

    .doc-reg-all-btn {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: #ffffff;
      color: #0f2744 !important;
      border: 1px solid #ffffff;
      font-size: 0.78rem;
      font-weight: 700;
      padding: 4px 14px;
      border-radius: 999px;
      text-decoration: none !important;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
      transition: all 0.2s ease;
    }

    .doc-reg-all-btn:hover {
      background: #e0f2fe;
      color: #0284c7 !important;
      border-color: #bae6fd;
      transform: translateX(2px);
    }

    .doc-status-badge-soft {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background-color: #e6f4f1;
      border: 1px solid #cce7e1;
      color: #0f766e;
      font-size: 0.74rem;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 999px;
      white-space: nowrap;
    }

    .doc-count-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background-color: #f1f5f9;
      color: #475569;
      font-size: 0.74rem;
      font-weight: 600;
      padding: 2px 9px;
      border-radius: 999px;
    }

    /* Elevated White A4 Paper Sheet on Soft Gray Backdrop (matching reference sheet look) */
    .doc-pdf-frame {
      position: relative;
      background: #eef0f4;
      border: none;
      border-radius: 0;
      padding: 18px 22px;
      display: block;
      height: 675px;
      overflow-x: hidden;
      overflow-y: auto;
    }

    .doc-pdf-footerbar {
      background: #ffffff;
      border-top: 1px solid #e2e8f0;
      padding: 10px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
    }

    .doc-pdf-corner-badge {
      flex-shrink: 0;
      background-color: #faf6ee;
      border: 1px solid #d6c8b0;
      color: #78350f !important;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.68rem;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 5px;
      letter-spacing: 0.04em;
      text-decoration: none !important;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      transition: background-color 0.15s ease;
    }

    .doc-pdf-corner-badge:hover {
      background-color: #f3ead8;
    }

    .doc-pdf-canvas-render {
      display: block;
      width: 100%;
      height: auto;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.11), 0 1px 4px rgba(15, 23, 42, 0.06);
      cursor: pointer;
    }

    .btn-doc-teal-compact {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      background-color: #13545c;
      border: 1px solid #13545c;
      color: #ffffff !important;
      border-radius: 6px;
      padding: 6px 12px;
      font-size: 0.76rem;
      font-weight: 600;
      text-decoration: none !important;
      white-space: nowrap;
      transition: background-color 0.15s ease;
    }

    .btn-doc-teal-compact:hover {
      background-color: #0f444b;
      border-color: #0f444b;
    }

    .pdf-a4-sheet {
      background: #ffffff;
      width: 100%;
      min-height: 620px;
      padding: 36px 40px;
      border-radius: 2px;
      box-shadow: 0 2px 14px rgba(15, 23, 42, 0.10);
      position: relative;
      color: #334155;
      font-size: 0.92rem;
      line-height: 1.7;
      overflow: hidden;
    }

    .qmes-header-table {
      width: 100%;
      border-collapse: collapse;
      border: 2px solid #0f172a;
      margin-bottom: 24px;
      position: relative;
      z-index: 1;
    }

    .qmes-header-table td {
      border: 1.5px solid #0f172a;
      padding: 12px 14px;
      vertical-align: middle;
    }

    .pdf-a4-watermark {
      position: absolute;
      top: 52%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-22deg);
      font-size: 2.8rem;
      font-weight: 900;
      color: rgba(40, 199, 111, 0.22);
      border: 4px dashed rgba(40, 199, 111, 0.25);
      padding: 10px 28px;
      border-radius: 10px;
      pointer-events: none;
      user-select: none;
      letter-spacing: 5px;
      z-index: 0;
      white-space: nowrap;
    }

    .qmes-section-title {
      font-weight: 700;
      font-size: 0.98rem;
      color: #0f172a;
      border-bottom: 1px solid #e2e8f0;
      padding-bottom: 5px;
      margin-bottom: 10px;
    }

    .pdf-page-btn {
      width: 32px;
      height: 32px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #ffffff;
      color: #334155;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: 0.9rem;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .pdf-page-btn:hover:not(:disabled) {
      background: #f8fafc;
      border-color: #94a3b8;
      color: #0f172a;
    }

    .pdf-page-btn:disabled {
      opacity: 0.45;
      cursor: not-allowed;
    }

    .btn-doc-teal {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      width: 100%;
      background-color: #13545c;
      border: 1px solid #13545c;
      color: #ffffff !important;
      border-radius: 6px;
      padding: 9px 14px;
      font-size: 0.84rem;
      font-weight: 600;
      text-decoration: none !important;
      transition: background-color 0.15s ease;
    }

    .btn-doc-teal:hover {
      background-color: #0f444b;
      border-color: #0f444b;
    }

    /* Document Code / Rev / Type / Download Pills (Style matching Reference Card 2) */
    .doc-code-pill-orange {
      display: inline-block;
      background-color: #ffedd5;
      color: #c2410c;
      border: 1px solid #fed7aa;
      border-radius: 6px;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.73rem;
      font-weight: 700;
      padding: 3px 9px;
      line-height: 1.25;
    }

    .doc-rev-pill-orange {
      display: inline-block;
      background-color: #fff7ed;
      color: #ea580c;
      border: 1px solid #ffedd5;
      border-radius: 6px;
      font-size: 0.72rem;
      font-weight: 600;
      padding: 3px 9px;
      line-height: 1.25;
    }

    .doc-type-pill-cyan {
      display: inline-block;
      background-color: #e0f2fe;
      color: #0369a1;
      border: 1px solid #bae6fd;
      border-radius: 6px;
      padding: 3px 10px;
      font-size: 0.72rem;
      font-weight: 600;
      line-height: 1.25;
    }

    .btn-reg-download-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: #ffffff;
      color: #1e3a8a !important;
      border: 1.5px solid #bfdbfe;
      border-radius: 999px;
      padding: 4px 14px;
      font-size: 0.75rem;
      font-weight: 600;
      text-decoration: none !important;
      white-space: nowrap;
      transition: all 0.15s ease-in-out;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .btn-reg-download-pill:hover {
      background-color: #1e3a8a;
      color: #ffffff !important;
      border-color: #1e3a8a;
      box-shadow: 0 2px 6px rgba(30, 58, 138, 0.25);
    }

    /* Ultra-Crisp Red Announcement Banner - Exact Height Matching User Frame (118px) */
    .doc-reg-announcement-banner {
      width: 100%;
      min-height: 118px;
      position: relative;
      border-radius: 8px;
      margin-bottom: 36px;
      overflow: hidden;
      box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08);
      border: none !important;
      background: #0d284f url('{{ asset('assets/img/portal/kumwell_building_strip_hd.jpg') }}') no-repeat right center;
      background-size: cover;
      display: flex;
      align-items: center;
    }

    .news-announcement-banner {
      width: 100%;
      min-height: 118px;
      position: relative;
      border-radius: 8px;
      margin-bottom: 36px;
      overflow: hidden;
      box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08);
      border: none !important;
      background: #0d284f url('{{ asset('assets/img/portal/doc_reg_announcement_bg_hd.jpg') }}') no-repeat right center;
      background-size: cover;
      display: flex;
      align-items: center;
    }

    .doc-reg-banner-decor-svg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
    }

    .doc-reg-announcement-banner-overlay {
      position: relative;
      z-index: 2;
      width: 100%;
      height: 100%;
      min-height: 118px;
      padding: 16px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: nowrap;
      gap: 16px;
      background: linear-gradient(90deg, #e00b14 0%, #d00912 25%, #9b1328 35%, rgba(13, 40, 79, 0.94) 52%, rgba(13, 40, 79, 0.45) 72%, transparent 100%);
    }

    .doc-reg-banner-left {
      display: flex;
      align-items: center;
      gap: 16px;
      min-width: 0;
      flex: 1 1 auto;
    }

    .doc-reg-banner-brand {
      flex-shrink: 0;
    }

    .doc-reg-banner-icon-svg {
      width: 44px;
      height: 44px;
      flex-shrink: 0;
      color: #ffffff;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.35));
    }

    .doc-reg-banner-title {
      font-size: 1.3rem;
      font-weight: 800;
      letter-spacing: -0.2px;
      line-height: 1.2;
      color: #ffffff;
      margin-bottom: 2px;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
      white-space: nowrap;
    }

    .doc-reg-banner-sub {
      font-size: 0.82rem;
      color: #ffffff;
      letter-spacing: 0.5px;
      font-weight: 600;
      opacity: 0.95;
      line-height: 1;
      white-space: nowrap;
    }

    .doc-reg-banner-divider {
      width: 2px;
      height: 44px;
      background: rgba(255, 255, 255, 0.55);
      margin: 0 18px;
      flex-shrink: 0;
    }

    .doc-reg-banner-center {
      min-width: 0;
      flex: 1 1 auto;
      overflow: hidden;
    }

    .doc-reg-banner-topic {
      font-size: 1.22rem;
      font-weight: 800;
      line-height: 1.25;
      color: #ffffff;
      margin-bottom: 3px;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .doc-reg-banner-desc {
      font-size: 0.86rem;
      color: #ffffff;
      line-height: 1.4;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 100%;
      opacity: 0.95;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.55);
    }

    .doc-reg-banner-right {
      flex-shrink: 0;
      display: flex;
      align-items: center;
    }

    .doc-reg-banner-masterlink {
      background: rgba(255, 255, 255, 0.96);
      color: #dc2626 !important;
      border: 1px solid #fca5a5;
      padding: 8px 18px;
      border-radius: 6px;
      font-size: 0.82rem;
      font-weight: 700;
      text-decoration: none !important;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
      transition: all 0.15s ease;
      white-space: nowrap;
      flex-shrink: 0;
      z-index: 2;
    }

    .doc-reg-banner-masterlink:hover {
      background: #ffffff;
      color: #b91c1c !important;
      border-color: #ef4444;
      box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3);
    }

    /* Responsive adjustments for Notebooks (1200px - 1440px / 1366px screen) */
    @media (max-width: 1399.98px) {
      .doc-reg-announcement-banner-overlay {
        padding: 14px 20px;
        gap: 12px;
      }

      .doc-reg-banner-left {
        gap: 12px;
      }

      .doc-reg-banner-title {
        font-size: 1.18rem;
      }

      .doc-reg-banner-divider {
        margin: 0 12px;
      }

      .doc-reg-banner-topic {
        font-size: 1.1rem;
      }

      .doc-reg-banner-desc {
        font-size: 0.82rem;
      }
    }

    /* Tablet/Mobile screens (< 768px) */
    @media (max-width: 767.98px) {
      .doc-reg-announcement-banner-overlay {
        flex-wrap: wrap;
        min-height: auto;
        padding: 14px 16px;
        gap: 10px;
      }

      .doc-reg-banner-title {
        font-size: 1.1rem;
      }
    }

    /* Left Announcement Paper Card (Style matching Reference Image 2) */
    .doc-announcement-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
      padding: 30px 32px;
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    @media (max-width: 767.98px) {
      .doc-announcement-card {
        padding: 20px 18px;
      }
    }

    .doc-announcement-badge-new {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      color: #ffffff;
      font-size: 0.76rem;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: 999px;
      letter-spacing: 0.3px;
      box-shadow: 0 2px 8px rgba(220, 38, 38, 0.25);
    }

    .doc-announcement-meta {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 6px;
      margin-bottom: 20px;
    }

    .doc-announcement-banner-box {
      position: relative;
      background: linear-gradient(135deg, #f0f7ff 0%, #e6f2fe 100%);
      border-radius: 10px;
      padding: 16px 20px;
      margin-bottom: 20px;
      border: 1px solid #bae6fd;
      border-left: 4px solid #0284c7;
      display: flex;
      align-items: center;
      gap: 16px;
      box-shadow: 0 2px 8px rgba(2, 132, 199, 0.06);
    }

    .doc-announcement-icon-bubble {
      width: 44px;
      height: 44px;
      min-width: 44px;
      background: #ffffff;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 8px rgba(2, 132, 199, 0.12);
      border: 1px solid #bfdbfe;
      flex-shrink: 0;
    }

    .doc-announcement-banner-text {
      font-size: 0.88rem;
      font-weight: 600;
      color: #0f172a;
      line-height: 1.55;
    }

    /* Structured Document Info Cardlets (Clean, Modern, Organized) */
    .doc-info-section-card {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 14px 18px 16px;
      margin-bottom: 16px;
      transition: all 0.2s ease;
    }

    .doc-info-section-card:hover {
      background: #ffffff;
      border-color: #cbd5e1;
      box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
    }

    .doc-info-section-card.section-purpose {
      border-left: 3.5px solid #0284c7;
    }

    .doc-info-section-card.section-scope {
      border-left: 3.5px solid #10b981;
    }

    .doc-info-section-card.section-changes {
      border-left: 3.5px solid #f59e0b;
    }

    .doc-info-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 8px;
    }

    .doc-info-badge {
      width: 24px;
      height: 24px;
      min-width: 24px;
      border-radius: 6px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.74rem;
      font-weight: 800;
      flex-shrink: 0;
    }

    .badge-purpose {
      background: #e0f2fe;
      color: #0284c7;
    }

    .badge-scope {
      background: #dcfce7;
      color: #16a34a;
    }

    .badge-changes {
      background: #fef3c7;
      color: #d97706;
    }

    .doc-info-title {
      font-size: 0.90rem;
      font-weight: 700;
      color: #0f172a;
      letter-spacing: -0.1px;
    }

    .doc-info-body {
      font-size: 0.86rem;
      color: #334155;
      line-height: 1.68;
      padding-left: 34px;
    }

    .doc-announcement-item-row {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 14px;
    }

    .doc-announcement-step-num {
      width: 24px;
      height: 24px;
      border-radius: 6px;
      background: #e0f2fe;
      color: #0284c7;
      font-weight: 700;
      font-size: 0.76rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .doc-announcement-item-title {
      font-size: 0.92rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 4px;
    }

    .doc-announcement-item-body {
      font-size: 0.85rem;
      color: #334155;
      line-height: 1.62;
    }

    .doc-announcement-attachment-box {
      background: #f8fafc;
      border: 1.5px dashed #cbd5e1;
      border-radius: 8px;
      padding: 14px 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-top: 4px;
      margin-bottom: 22px;
    }

    .doc-announcement-attachment-box .btn-icon {
      width: 38px;
      height: 38px;
      min-width: 38px;
      min-height: 38px;
      border-radius: 50% !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0;
      border-width: 1.5px;
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .doc-announcement-attachment-box .btn-icon:hover {
      transform: scale(1.08) translateY(-2px);
      box-shadow: 0 4px 12px rgba(115, 103, 240, 0.3) !important;
    }

    .doc-announcement-footer-actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding-top: 18px;
      border-top: 1px solid #f1f5f9;
    }

    .btn-announcement-ack {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background-color: #1d3884;
      color: #ffffff !important;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      padding: 9px 22px;
      font-size: 0.88rem;
      font-weight: 700;
      letter-spacing: 0.2px;
      box-shadow: 0 4px 14px rgba(29, 56, 132, 0.35);
      transition: all 0.18s ease;
      text-decoration: none !important;
      cursor: pointer;
    }

    .btn-announcement-ack:hover {
      background-color: #162a65;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(29, 56, 132, 0.45);
      color: #ffffff !important;
    }

    .btn-announcement-ack:active {
      transform: translateY(1px);
      box-shadow: 0 2px 8px rgba(29, 56, 132, 0.3);
    }

    .btn-reg-more-info {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      background: #f8fafc;
      color: #475569;
      border: 1px solid #e2e8f0;
      font-size: 0.74rem;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 999px;
      text-decoration: none !important;
      transition: all 0.18s ease;
      cursor: pointer;
      white-space: nowrap;
      flex-shrink: 0;
    }

    .btn-reg-more-info:hover,
    .reg-doc-item:hover .btn-reg-more-info {
      color: #1d3884;
      background: #eef2ff;
      border-color: rgba(29, 56, 132, 0.25);
    }

    /* Left pane still uses joined code-rev group */
    .doc-code-rev-group {
      display: inline-flex;
      align-items: stretch;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      overflow: hidden;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.74rem;
      line-height: 1.25;
      background: #ffffff;
    }

    .doc-code-part {
      background: #ffffff;
      color: #0f172a;
      font-weight: 600;
      padding: 3px 9px;
    }

    .doc-rev-part {
      background: #faf7f0;
      color: #78350f;
      font-weight: 600;
      padding: 3px 9px;
      border-left: 1px solid #cbd5e1;
    }

    .doc-type-pill {
      display: inline-block;
      background-color: #f1f5f9;
      color: #475569;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 3px 10px;
      font-size: 0.72rem;
      font-weight: 600;
      line-height: 1.35;
    }

    /* Interactive Document List Container & Clean Rows */
    .reg-doc-list-body {
      padding: 12px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      background: #fafbfd;
    }

    .reg-doc-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 13px 14px;
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 12px;
      cursor: pointer;
      text-decoration: none !important;
      transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.02);
    }

    .reg-doc-item:hover {
      background-color: #ffffff;
      border-color: #cbd5e1;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
      transform: translateY(-1px);
    }

    .reg-doc-icon-box {
      width: 40px;
      height: 40px;
      min-width: 40px;
      border-radius: 10px;
      background: #fff1f2;
      color: #e11d48;
      border: 1px solid #ffe4e6;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      transition: all 0.18s ease;
      margin-top: 2px;
    }

    .reg-doc-item:hover .reg-doc-icon-box {
      background: #eef2ff;
      color: #1d3884;
      border-color: rgba(29, 56, 132, 0.2);
    }

    .reg-doc-code-text {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.74rem;
      font-weight: 700;
      color: #1d3884;
      background: #eef2ff;
      padding: 2px 8px;
      border-radius: 6px;
      letter-spacing: 0.15px;
    }

    .reg-doc-rev-text {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.71rem;
      font-weight: 600;
      color: #64748b;
      background: #f1f5f9;
      padding: 2px 7px;
      border-radius: 6px;
    }

    .reg-doc-type-text {
      font-size: 0.71rem;
      font-weight: 600;
      color: #475569;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      padding: 1px 7px;
      border-radius: 6px;
    }

    .reg-doc-item-title {
      font-size: 0.9rem;
      font-weight: 600;
      color: #0f172a;
      line-height: 1.45;
      margin: 6px 0 7px 0;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      transition: color 0.18s ease;
    }

    .reg-doc-meta-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
    }

    .reg-doc-meta-info {
      display: inline-flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      font-size: 0.73rem;
      color: #64748b;
    }

    .reg-doc-meta-chip {
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .reg-doc-item:hover .reg-doc-item-title {
      color: #1d3884 !important;
    }

    .reg-doc-item.active-reg-doc {
      background-color: #f4f7ff !important;
      border-color: rgba(29, 56, 132, 0.35) !important;
      box-shadow: 0 4px 14px rgba(29, 56, 132, 0.08), inset 3px 0 0 #1d3884;
    }

    .reg-doc-item.active-reg-doc .reg-doc-icon-box {
      background: #1d3884;
      color: #ffffff;
      border-color: #1d3884;
      box-shadow: 0 3px 8px rgba(29, 56, 132, 0.25);
    }

    .reg-doc-item.active-reg-doc .reg-doc-item-title {
      color: #1d3884 !important;
      font-weight: 700;
    }

    .reg-doc-item.active-reg-doc .btn-reg-more-info {
      background-color: #1d3884 !important;
      border-color: #1d3884 !important;
      color: #ffffff !important;
      box-shadow: 0 2px 6px rgba(29, 56, 132, 0.22);
    }

    .reg-doc-item.active-reg-doc .btn-reg-more-info:hover {
      background-color: #152a64 !important;
      border-color: #152a64 !important;
      color: #ffffff !important;
      transform: translateX(2px);
    }

    .btn-masterlist-footer {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      width: 100%;
      padding: 9px 16px;
      border-radius: 10px;
      background: #f1f5f9;
      color: #1d3884 !important;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none !important;
      border: 1px solid #e2e8f0;
      transition: all 0.18s ease;
    }

    .btn-masterlist-footer:hover {
      background: #1d3884;
      color: #ffffff !important;
      border-color: #1d3884;
      box-shadow: 0 4px 12px rgba(29, 56, 132, 0.2);
    }

    .doc-row-detail-link {
      font-size: 0.76rem;
      font-weight: 500;
      color: #334155;
      text-decoration: underline;
      text-underline-offset: 3px;
      text-decoration-color: #94a3b8;
      white-space: nowrap;
      transition: color 0.15s ease;
    }

    .doc-row-detail-link:hover {
      color: #13545c;
      text-decoration-color: #13545c;
    }

    .doc-masterlist-link {
      font-size: 0.82rem;
      font-weight: 600;
      color: #13545c;
      text-decoration: none;
      transition: color 0.15s ease;
    }

    .doc-masterlist-link:hover {
      color: #0b3a40;
      text-decoration: underline;
    }

    @media (max-width: 575.98px) {
      .reg-doc-item {
        padding: 13px 15px !important;
      }

      .reg-doc-item-title {
        font-size: 0.88rem !important;
      }

      .doc-pdf-frame {
        padding: 12px;
        height: 480px;
      }

      .doc-pdf-canvas-render {
        width: 100%;
        height: auto;
      }
    }

    /* ซ่อนปุ่มฟันเฟือง Theme Customizer ในหน้าหลัก */
    .template-customizer,
    .template-customizer-open-btn {
      display: none !important;
      visibility: hidden !important;
      opacity: 0 !important;
      pointer-events: none !important;
    }

    /* --- 6. Corporate Announcements & Policies (สะอาด คมชัด กรอบเพรียว ไม่ฟุ้ง แยกคนละบรรทัด) --- */
    .corporate-portal-section {
      position: relative;
      background-color: #f8fafc;
      padding: 5rem 0;
      border-top: 1px solid #e2e8f0;
      border-bottom: 1px solid #e2e8f0;
      overflow: hidden;
    }

    .corporate-portal-section::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-image: url('{{ asset('assets/img/portal/corporate_portal_network_bg.jpg') }}');
      background-repeat: no-repeat;
      background-position: center center;
      background-size: cover;
      opacity: 0.55;
      pointer-events: none;
      z-index: 0;
    }

    .corporate-portal-section>.container {
      position: relative;
      z-index: 1;
    }

    @media (max-width: 767.98px) {
      .corporate-portal-section {
        padding: 3rem 0;
      }
    }

    /* Card styling - กรอบมาตรฐาน คมชัด สะอาดตา (ไม่มีสีกรอบ) */
    .corp-panel-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 26px 28px;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .corp-panel-card.card-announcement,
    .corp-panel-card.card-policy {
      border: 1px solid #e2e8f0;
    }

    .corp-panel-card:hover {
      border-color: #cbd5e1;
      box-shadow: 0 6px 22px rgba(15, 23, 42, 0.09);
    }

    /* Interactive list rows inside cards */
    .corp-item-row {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 12px 18px;
      text-decoration: none !important;
      display: flex;
      align-items: center;
      transition: all 0.18s ease;
    }

    .corp-item-row:hover {
      background: #ffffff !important;
      border-color: #cbd5e1 !important;
      transform: translateX(3px);
    }

    .corp-item-row.item-announcement:hover {
      border-color: #cbd5e1 !important;
      background: #ffffff !important;
    }

    .corp-item-row.item-policy:hover {
      border-color: #cbd5e1 !important;
      background: #ffffff !important;
    }

    .corp-item-arrow {
      transition: transform 0.18s ease;
      color: #94a3b8;
    }

    .corp-item-row:hover .corp-item-arrow {
      transform: translateX(3px);
      color: #334155;
    }

    /* Bottom Procedure Bar - 4 Crisp Cards (สะอาด คมชัด ไม่มีสีกรอบ) */
    .crisp-procedure-card {
      background: #ffffff;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      padding: 22px 16px;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
      text-decoration: none !important;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      height: 100%;
    }

    .crisp-procedure-card.card-car,
    .crisp-procedure-card.card-cc,
    .crisp-procedure-card.card-calib,
    .crisp-procedure-card.card-doc {
      border: 1px solid #e2e8f0;
    }

    .crisp-procedure-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.09);
      border-color: #cbd5e1;
    }

    .crisp-icon-box {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 8px;
      transition: transform 0.2s ease;
    }

    .crisp-procedure-card:hover .crisp-icon-box {
      transform: scale(1.08);
    }

    /* --- 7. News Section (Clean Space Top-Bottom) --- */
    .news-section-styled {
      padding: 5rem 0 3.5rem 0;
      margin-bottom: 0 !important;
      border-bottom: none !important;
    }

    @media (max-width: 767.98px) {
      .news-section-styled {
        padding: 3rem 0 2rem 0;
      }
    }
  </style>
@endsection

@section('content')

  <!-- ==========================================
                                                               1. KUMWELL DCC HERO BANNER (ตามรูปที่ 4)
                                                               ========================================== -->
  <section class="kumwell-hero-section position-relative py-5">
    <div class="container-fluid px-3 px-xl-5 h-100">
      <div class="row align-items-center justify-content-between h-100 g-4">

        @php
          $showHeroButtons = $bgSettings['show_buttons'] ?? true;
          $showBtnCert = $showHeroButtons && ($bgSettings['show_btn_cert'] ?? true);
          $showBtnManual = $showHeroButtons && ($bgSettings['show_btn_manual'] ?? true);
          $showBtnStatus = $showHeroButtons && ($bgSettings['show_btn_status'] ?? true);
          $showIsoBadge = $showHeroButtons && ($bgSettings['show_iso_badge'] ?? true);
          $hasAnyHeroRightItem = $showBtnCert || $showBtnManual || $showBtnStatus || $showIsoBadge;
        @endphp

        <!-- Left: Background Visual Area (Collaborative Team & Futuristic QMS Hologram) -->
        <div
          class="{{ $hasAnyHeroRightItem ? 'col-lg-7' : 'col-12' }} col-12 d-flex flex-column justify-content-center text-white">
          <!-- Hologram graphical elements are in the background image -->
        </div>

        @if ($hasAnyHeroRightItem)
          <!-- Right: 3 Blue Pill Buttons + ISO 9001 Certified Box (ตามรูปที่ 4) -->
          <div class="col-lg-5 col-12 d-flex flex-column align-items-center align-items-lg-end justify-content-center">

            @if ($showBtnCert)
              <!-- Button 1: Certificate ISO 9001:2026 -->
              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#isoCertModal"
                class="kumwell-pill-btn text-decoration-none mb-3">
                {{ __('Certificate ISO 9001:2026') }}
              </a>
            @endif

            @if ($showBtnManual)
              <!-- Button 2: คู่มืออำนาจดำเนินการ -->
              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#authorityManualModal"
                class="kumwell-pill-btn text-decoration-none mb-3">
                {{ __('คู่มืออำนาจดำเนินการ') }}
              </a>
            @endif

            @if ($showBtnStatus)
              <!-- Button 3: สถานะขึ้นทะเบียนเอกสาร -->
              <a href="{{ route('front-registered-documents') }}" class="kumwell-pill-btn text-decoration-none mb-4">
                {{ __('สถานะขึ้นทะเบียนเอกสาร') }}
              </a>
            @endif

            @if ($showIsoBadge)
              <!-- ISO Certified 9001 Card Box (ตามรูปที่ 4) -->
              <div class="kumwell-cert-card shadow" data-bs-toggle="modal" data-bs-target="#isoCertModal" role="button"
                title="ดูรายละเอียดใบรับรอง ISO 9001:2026">
                <div class="d-flex align-items-center justify-content-between gap-3">
                  <div class="d-flex flex-column text-start">
                    <span class="cert-title">CERTIFIED</span>
                    <span class="cert-sub">ISO 9001</span>
                    <span class="cert-agency">Bureau Veritas Certification</span>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <!-- BV Shield Logo -->
                    <div class="bv-badge">
                      <svg width="32" height="38" viewBox="0 0 34 42" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 1L33 6V20C33 30 25 38 17 41C9 38 1 30 1 20V6L17 1Z" fill="#b91c1c" stroke="#ffffff"
                          stroke-width="1.5" />
                        <path d="M9 19L15 25L25 13" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"
                          stroke-linejoin="round" />
                      </svg>
                    </div>
                    <!-- UKAS Stamp Box -->
                    <div class="ukas-box">
                      <span class="ukas-crown">♚</span>
                      <span class="ukas-text">UKAS</span>
                      <span class="ukas-sub">MANAGEMENT<br>SYSTEMS</span>
                    </div>
                  </div>
                </div>
              </div>
            @endif

          </div>
        @endif

      </div>
    </div>
  </section>

  <!-- ==========================================
                                                               2. NEWS TICKER STRIP (ตามรูปที่ 4)
                                                               ========================================== -->
  <div class="kumwell-news-strip d-flex align-items-stretch">
    <!-- Red Badge -->
    <div class="kumwell-news-badge d-flex align-items-center justify-content-center">
      NEWS
    </div>
    <!-- Scrolling Text / Marquee -->
    <div class="kumwell-news-ticker flex-grow-1 overflow-hidden d-flex align-items-center px-3">
      <div class="kumwell-marquee-track">
        <span class="kumwell-news-item">
          - ข่าวประชาสัมพันธ์ : ประกาศเริ่มใช้งาน Procedure การควบคุมข้อมูลสารสนเทศและเอกสารอิเล็กทรอนิกส์ (Rev.03)
          สอดคล้องตามมาตรฐาน ISO 9001:2026
        </span>
        <span class="kumwell-news-divider">&bull;</span>
        <span class="kumwell-news-item">
          แจ้งกำหนดการ Internal Quality Audit ประจำไตรมาส 4/2026 วันที่ 20 - 24 ตุลาคม 2026
        </span>
        <span class="kumwell-news-divider">&bull;</span>
        <span class="kumwell-news-item">
          เปิดรับสมัครอบรมหลักสูตร "การร่างและจัดทำ Work Instruction อย่างมีมาตรฐาน" ผ่านระบบออนไลน์
        </span>
        <span class="kumwell-news-divider">&bull;</span>
        <span class="kumwell-news-item">
          ยกเลิกแบบฟอร์มเดิม FM-QA-012 และเปลี่ยนมาใช้แบบฟอร์มบันทึกออนไลน์ FM-QA-015
        </span>
      </div>
    </div>
  </div>

  <!-- ==========================================
                                                               3. DCC ONLINE SECTION (ตามรูปที่ 4)
                                                               ========================================== -->
  <section class="kumwell-dcc-online py-4 py-lg-5">
    <div class="container-fluid px-3 px-xl-5">
      <div class="row align-items-center">

        <!-- Left Column: Title & Description -->
        <div class="col-xl-auto col-lg-auto col-md-12 mb-3 mb-lg-0 pe-lg-4">
          <h2 class="dcc-title mb-1">DCC ONLINE</h2>
          <div class="dcc-sub1 mb-1">Document Control Center Link To Data</div>
          <div class="dcc-sub2">Link ต่างๆ สำหรับการใช้งาน ระบบงาน ของ QMES</div>
        </div>

        <!-- Center Divider Line -->
        <div class="col-auto d-none d-lg-flex justify-content-center px-0 align-self-stretch">
          <div class="dcc-v-divider"></div>
        </div>

        <!-- Right Column: Quick Action Cards (7 Cards: ขึ้นทะเบียน, Master แจกจ่าย, KPI Tracking, แจ้งส่งซ่อม, แจ้งยกเลิก, ปฏิทินสอบเทียบ, แจ้งเรื่องร้องเรียน) -->
        <div class="col-xl col-lg col-md-12 ps-lg-4">
          <div class="dcc-cards-grid">

            <!-- Card 1: การขึ้นทะเบียนเอกสาร -->
            <a href="{{ route('front-registered-documents') }}"
              class="dcc-card text-decoration-none d-flex flex-column align-items-center text-center">
              <div class="dcc-card-icon-wrapper mb-1">
                <svg class="dcc-glossy-svg" viewBox="0 0 80 80" width="80" height="80"
                  xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <filter id="tileShadow1" x="-20%" y="-20%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#0284c7"
                        flood-opacity="0.4" />
                      <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <filter id="heroShadow1" x="-25%" y="-25%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <linearGradient id="tileGrad1" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#38bdf8" />
                      <stop offset="50%" stop-color="#0284c7" />
                      <stop offset="100%" stop-color="#0369a1" />
                    </linearGradient>
                    <linearGradient id="tileGloss" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#ffffff" stop-opacity="0.6" />
                      <stop offset="50%" stop-color="#ffffff" stop-opacity="0.12" />
                      <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
                    </linearGradient>
                  </defs>

                  <!-- 3D Glossy Tile Base -->
                  <rect x="5" y="5" width="70" height="70" rx="20" fill="url(#tileGrad1)"
                    filter="url(#tileShadow1)" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" />
                  <!-- Top Specular Glass Reflection -->
                  <path d="M 7 24 C 7 13 13 7 24 7 L 56 7 C 67 7 73 13 73 24 C 58 36 22 36 7 24 Z"
                    fill="url(#tileGloss)" />

                  <!-- Hero Symbol: 3D Clean White Folder with Documents -->
                  <g class="dcc-hero-symbol" filter="url(#heroShadow1)">
                    <!-- Back Tab -->
                    <path
                      d="M 19 28 L 19 24 C 19 22 20.5 20.5 22.5 20.5 L 34 20.5 C 36 20.5 37.5 21.5 38.5 23 L 40 25 L 57.5 25 C 59.5 25 61 26.5 61 28.5 L 61 34 L 19 34 Z"
                      fill="#bae6fd" />
                    <!-- Clean White Emerging Document Sheet -->
                    <rect x="24" y="16" width="32" height="28" rx="3.5" fill="#ffffff" />
                    <rect x="28" y="20" width="14" height="2.5" rx="1" fill="#0284c7" />
                    <rect x="28" y="25" width="24" height="2" rx="1" fill="#94a3b8" />
                    <rect x="28" y="29" width="18" height="2" rx="1" fill="#94a3b8" />
                    <!-- Front Folder Flap in Bright White / Ice Blue -->
                    <rect x="17" y="30" width="46" height="32" rx="6" fill="#ffffff" />
                    <!-- Folder Accent Seal: Official Blue Badge with Checkmark -->
                    <circle cx="40" cy="46" r="9" fill="#0284c7" />
                    <path d="M 36.5 46 L 39 48.5 L 44 43.5" fill="none" stroke="#ffffff" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round" />
                  </g>
                </svg>
              </div>
              <span class="dcc-card-text">การขึ้นทะเบียน<br>เอกสาร</span>
            </a>

            <!-- Card 3: Master การแจกจ่ายเอกสาร -->
            <a href="{{ route('front-document-distribution') }}"
              class="dcc-card text-decoration-none d-flex flex-column align-items-center text-center"
              title="{{ __('เปิดระบบแจกจ่ายและติดตามการรับทราบเอกสาร (SS-MS-04)') }}">
              <div class="dcc-card-icon-wrapper mb-1">
                <svg class="dcc-glossy-svg" viewBox="0 0 80 80" width="80" height="80"
                  xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <filter id="tileShadow3" x="-20%" y="-20%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#6366f1"
                        flood-opacity="0.4" />
                      <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <filter id="heroShadow3" x="-25%" y="-25%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <linearGradient id="tileGrad3" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#818cf8" />
                      <stop offset="50%" stop-color="#6366f1" />
                      <stop offset="100%" stop-color="#4338ca" />
                    </linearGradient>
                  </defs>

                  <!-- 3D Glossy Tile Base -->
                  <rect x="5" y="5" width="70" height="70" rx="20" fill="url(#tileGrad3)"
                    filter="url(#tileShadow3)" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" />
                  <path d="M 7 24 C 7 13 13 7 24 7 L 56 7 C 67 7 73 13 73 24 C 58 36 22 36 7 24 Z"
                    fill="url(#tileGloss)" />

                  <!-- Hero Symbol: 3D Document Dispatch & Soaring Paper Plane -->
                  <g class="dcc-hero-symbol" filter="url(#heroShadow3)">
                    <!-- Clean White Dispatch Dossier -->
                    <rect x="18" y="24" width="44" height="36" rx="6" fill="#ffffff" />
                    <!-- Document Inset Header -->
                    <rect x="23" y="29" width="16" height="3" rx="1" fill="#6366f1" />
                    <rect x="23" y="35" width="22" height="2" rx="1" fill="#cbd5e1" />
                    <rect x="23" y="39" width="16" height="2" rx="1" fill="#cbd5e1" />

                    <!-- Dynamic Soaring 3D Origami Plane in Bright White/Cyan -->
                    <g transform="translate(10, -2)">
                      <path d="M 18 48 L 52 18 L 36 50 L 34 38 Z" fill="#ffffff" />
                      <path d="M 52 18 L 34 38 L 18 48 Z" fill="#e0e7ff" />
                      <!-- Motion Trail -->
                      <path d="M 14 55 A 16 16 0 0 1 24 45" fill="none" stroke="#ffffff" stroke-width="2"
                        stroke-linecap="round" opacity="0.8" />
                    </g>
                  </g>
                </svg>
              </div>
              <span class="dcc-card-text">Master การแจกจ่าย<br>เอกสาร</span>
            </a>

            <!-- Card 4: KPI Tracking -->
            <a href="{{ route('front-kpi') }}"
              class="dcc-card text-decoration-none d-flex flex-column align-items-center text-center">
              <div class="dcc-card-icon-wrapper mb-1">
                <svg class="dcc-glossy-svg" viewBox="0 0 80 80" width="80" height="80"
                  xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <filter id="tileShadow4" x="-20%" y="-20%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#0284c7"
                        flood-opacity="0.4" />
                      <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <filter id="heroShadow4" x="-25%" y="-25%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <linearGradient id="tileGrad4" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#0284c7" />
                      <stop offset="50%" stop-color="#0369a1" />
                      <stop offset="100%" stop-color="#0c4a6e" />
                    </linearGradient>
                  </defs>

                  <!-- 3D Glossy Tile Base -->
                  <rect x="5" y="5" width="70" height="70" rx="20" fill="url(#tileGrad4)"
                    filter="url(#tileShadow4)" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" />
                  <path d="M 7 24 C 7 13 13 7 24 7 L 56 7 C 67 7 73 13 73 24 C 58 36 22 36 7 24 Z"
                    fill="url(#tileGloss)" />

                  <!-- Hero Symbol: 3D Multi-Bar Chart with Bold White Ascending Trend Arrow -->
                  <g class="dcc-hero-symbol" filter="url(#heroShadow4)">
                    <!-- Bar 1 (Cyan) -->
                    <rect x="19" y="42" width="10" height="19" rx="3.5" fill="#38bdf8" />
                    <!-- Bar 2 (Gold) -->
                    <rect x="33" y="32" width="10" height="29" rx="3.5" fill="#fde047" />
                    <!-- Bar 3 (Emerald Green) -->
                    <rect x="47" y="21" width="10" height="40" rx="3.5" fill="#4ade80" />

                    <!-- Bold White Ascending Growth Arrow -->
                    <path d="M 21 38 L 35 28 L 51 16" fill="none" stroke="#ffffff" stroke-width="3.5"
                      stroke-linecap="round" stroke-linejoin="round" />
                    <polygon points="56,14 47,14 53,20" fill="#ffffff" />
                  </g>
                </svg>
              </div>
              <span class="dcc-card-text">{{ __('KPI Tracking') }}</span>
            </a>

            <!-- Card 5: แจ้งส่งซ่อมเครื่องมือวัด -->
            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalFrontRepairRequest"
              class="dcc-card text-decoration-none d-flex flex-column align-items-center text-center"
              title="แจ้งส่งซ่อมบำรุงเครื่องมือวัด">
              <div class="dcc-card-icon-wrapper mb-1">
                <svg class="dcc-glossy-svg" viewBox="0 0 80 80" width="80" height="80"
                  xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <filter id="tileShadow5" x="-20%" y="-20%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#f59e0b"
                        flood-opacity="0.45" />
                      <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <filter id="heroShadow5" x="-25%" y="-25%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <linearGradient id="tileGrad5" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#fbbf24" />
                      <stop offset="50%" stop-color="#f59e0b" />
                      <stop offset="100%" stop-color="#d97706" />
                    </linearGradient>
                  </defs>

                  <!-- 3D Glossy Tile Base -->
                  <rect x="5" y="5" width="70" height="70" rx="20" fill="url(#tileGrad5)"
                    filter="url(#tileShadow5)" stroke="rgba(255,255,255,0.45)" stroke-width="1.5" />
                  <path d="M 7 24 C 7 13 13 7 24 7 L 56 7 C 67 7 73 13 73 24 C 58 36 22 36 7 24 Z"
                    fill="url(#tileGloss)" />

                  <!-- Hero Symbol: 3D High-Contrast Pure White Wrench & Gear -->
                  <g class="dcc-hero-symbol" filter="url(#heroShadow5)">
                    <!-- Golden/White Precision Gear in Background -->
                    <g fill="#ffffff" opacity="0.35" transform="translate(40, 40) scale(0.9)">
                      <circle cx="0" cy="0" r="17" />
                      <circle cx="0" cy="0" r="9" fill="url(#tileGrad5)" />
                    </g>

                    <!-- Bold 3D White & Steel Spanner Wrench (High Contrast) -->
                    <g transform="translate(40, 40) rotate(-45)">
                      <rect x="-4.5" y="2" width="9" height="26" rx="4.5" fill="#ffffff" />
                      <rect x="-2" y="8" width="4" height="12" rx="2" fill="#e2e8f0" />
                      <path
                        d="M -11 -6 C -11 -13, -6 -18, 0 -18 C 6 -18, 11 -13, 11 -6 C 11 -2, 8 2, 4.5 2 L -4.5 2 C -8 2, -11 -2, -11 -6 Z"
                        fill="#ffffff" />
                      <polygon points="-5,-18 -5,-8 5,-8 5,-18" fill="url(#tileGrad5)" />
                    </g>
                  </g>
                </svg>
              </div>
              <span class="dcc-card-text" style="color: #fde68a;">แจ้งส่งซ่อม<br>เครื่องมือวัด</span>
            </a>

            <!-- Card 6: แจ้งยกเลิกเครื่องมือวัด -->
            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalFrontCancellationRequest"
              class="dcc-card text-decoration-none d-flex flex-column align-items-center text-center"
              title="แจ้งขอยกเลิกใช้งาน/ปลดระวางเครื่องมือวัด">
              <div class="dcc-card-icon-wrapper mb-1">
                <svg class="dcc-glossy-svg" viewBox="0 0 80 80" width="80" height="80"
                  xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <filter id="tileShadow6" x="-20%" y="-20%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#ef4444"
                        flood-opacity="0.45" />
                      <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <filter id="heroShadow6" x="-25%" y="-25%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <linearGradient id="tileGrad6" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#f87171" />
                      <stop offset="50%" stop-color="#ef4444" />
                      <stop offset="100%" stop-color="#b91c1c" />
                    </linearGradient>
                  </defs>

                  <!-- 3D Glossy Tile Base -->
                  <rect x="5" y="5" width="70" height="70" rx="20" fill="url(#tileGrad6)"
                    filter="url(#tileShadow6)" stroke="rgba(255,255,255,0.45)" stroke-width="1.5" />
                  <path d="M 7 24 C 7 13 13 7 24 7 L 56 7 C 67 7 73 13 73 24 C 58 36 22 36 7 24 Z"
                    fill="url(#tileGloss)" />

                  <!-- Hero Symbol: 3D Bold White Cancel / Decommission Cross -->
                  <g class="dcc-hero-symbol" filter="url(#heroShadow6)">
                    <circle cx="40" cy="40" r="18" fill="none" stroke="#ffffff" stroke-width="2"
                      stroke-dasharray="3 3" opacity="0.4" />

                    <!-- Bold 3D Pure White Decommission Cross (High Contrast) -->
                    <g transform="translate(40, 40)">
                      <rect x="-17" y="-5" width="34" height="10" rx="4" transform="rotate(45)"
                        fill="#ffffff" />
                      <rect x="-17" y="-5" width="34" height="10" rx="4" transform="rotate(-45)"
                        fill="#ffffff" />
                      <circle cx="0" cy="0" r="3.5" fill="#ef4444" />
                    </g>
                  </g>
                </svg>
              </div>
              <span class="dcc-card-text" style="color: #fca5a5;">แจ้งยกเลิก<br>เครื่องมือวัด</span>
            </a>

            <!-- Card 7: ปฏิทินแผนสอบเทียบประจำปี (Calibration Schedule Calendar) -->
            <a href="{{ route('front-calibration-calendar') }}"
              class="dcc-card text-decoration-none d-flex flex-column align-items-center text-center"
              title="ดูปฏิทินแผนสอบเทียบประจำปี">
              <div class="dcc-card-icon-wrapper mb-1">
                <svg class="dcc-glossy-svg" viewBox="0 0 80 80" width="80" height="80"
                  xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <filter id="tileShadow7" x="-20%" y="-20%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#0284c7"
                        flood-opacity="0.45" />
                      <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <filter id="heroShadow7" x="-25%" y="-25%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <linearGradient id="tileGrad7" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#38bdf8" />
                      <stop offset="50%" stop-color="#0284c7" />
                      <stop offset="100%" stop-color="#0f766e" />
                    </linearGradient>
                  </defs>

                  <!-- 3D Glossy Tile Base -->
                  <rect x="5" y="5" width="70" height="70" rx="20" fill="url(#tileGrad7)"
                    filter="url(#tileShadow7)" stroke="rgba(255,255,255,0.45)" stroke-width="1.5" />
                  <path d="M 7 24 C 7 13 13 7 24 7 L 56 7 C 67 7 73 13 73 24 C 58 36 22 36 7 24 Z"
                    fill="url(#tileGloss)" />

                  <!-- Hero Symbol: 3D Calendar Grid with Checkmark -->
                  <g class="dcc-hero-symbol" filter="url(#heroShadow7)">
                    <!-- Calendar Back Body -->
                    <rect x="18" y="19" width="44" height="42" rx="7" fill="#ffffff" />
                    <!-- Calendar Header Blue Strip -->
                    <rect x="18" y="19" width="44" height="13" rx="7" fill="#0284c7" />
                    <rect x="18" y="26" width="44" height="6" fill="#0284c7" />
                    <!-- Calendar Binder Rings -->
                    <rect x="27" y="14" width="4" height="9" rx="2" fill="#cbd5e1" stroke="#64748b"
                      stroke-width="0.7" />
                    <rect x="49" y="14" width="4" height="9" rx="2" fill="#cbd5e1" stroke="#64748b"
                      stroke-width="0.7" />
                    <!-- Mini Calendar Dates / Grid -->
                    <circle cx="27" cy="38" r="2.5" fill="#94a3b8" />
                    <circle cx="36" cy="38" r="2.5" fill="#94a3b8" />
                    <circle cx="45" cy="38" r="2.5" fill="#94a3b8" />
                    <circle cx="53" cy="38" r="2.5" fill="#94a3b8" />
                    <circle cx="27" cy="47" r="2.5" fill="#94a3b8" />
                    <!-- Highlight Date with Green Verified Shield -->
                    <circle cx="40" cy="49" r="8" fill="#10b981" />
                    <path d="M 36.5 49 L 39 51.5 L 44 46.5" fill="none" stroke="#ffffff" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round" />
                  </g>
                </svg>
              </div>
              <span class="dcc-card-text" style="color: #bae6fd;">{{ __('ปฏิทินแผนสอบเทียบ') }}</span>
            </a>

            <!-- Card 8: แจ้งเรื่องร้องเรียน (DCC Complaint & Feedback) -->
            <a href="{{ route('front-complaint') }}"
              class="dcc-card text-decoration-none d-flex flex-column align-items-center text-center"
              title="แจ้งเรื่องร้องเรียนและข้อเสนอแนะ DCC Online">
              <div class="dcc-card-icon-wrapper mb-1">
                <svg class="dcc-glossy-svg" viewBox="0 0 80 80" width="80" height="80"
                  xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <filter id="tileShadow8" x="-20%" y="-20%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#ea580c"
                        flood-opacity="0.45" />
                      <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <filter id="heroShadow8" x="-25%" y="-25%" width="150%" height="150%">
                      <feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#000000"
                        flood-opacity="0.35" />
                    </filter>
                    <linearGradient id="tileGrad8" x1="0%" y1="0%" x2="0%" y2="100%">
                      <stop offset="0%" stop-color="#fb923c" />
                      <stop offset="50%" stop-color="#f97316" />
                      <stop offset="100%" stop-color="#c2410c" />
                    </linearGradient>
                  </defs>

                  <!-- 3D Glossy Tile Base -->
                  <rect x="5" y="5" width="70" height="70" rx="20" fill="url(#tileGrad8)"
                    filter="url(#tileShadow8)" stroke="rgba(255,255,255,0.45)" stroke-width="1.5" />
                  <path d="M 7 24 C 7 13 13 7 24 7 L 56 7 C 67 7 73 13 73 24 C 58 36 22 36 7 24 Z"
                    fill="url(#tileGloss)" />

                  <!-- Hero Symbol: 3D Chat Speech Bubble with Attention/Exclamation Badge -->
                  <g class="dcc-hero-symbol" filter="url(#heroShadow8)">
                    <!-- Secondary Accent Bubble in Background -->
                    <path d="M 52 17 C 57 17 61 21 61 26 C 61 29 59.5 31.5 57 33" fill="none" stroke="#fed7aa"
                      stroke-width="2.5" stroke-linecap="round" opacity="0.6" />

                    <!-- Main Clean Pure White Speech Bubble Body -->
                    <rect x="18" y="18" width="44" height="34" rx="8" fill="#ffffff" />
                    <!-- Speech Tail at Bottom-Left -->
                    <polygon points="26,50 20,60 36,50" fill="#ffffff" />

                    <!-- Inner Chat Lines -->
                    <rect x="25" y="25" width="16" height="3" rx="1.5" fill="#fdba74" />
                    <rect x="25" y="31" width="13" height="2.5" rx="1.25" fill="#cbd5e1" />
                    <rect x="25" y="36.5" width="18" height="2" rx="1" fill="#e2e8f0" />

                    <!-- Official Circular Alert / Warning Badge -->
                    <circle cx="48" cy="35" r="9" fill="#ea580c" stroke="#ffffff" stroke-width="1.5" />
                    <rect x="46.75" y="29.5" width="2.5" height="6.5" rx="1.25" fill="#ffffff" />
                    <circle cx="48" cy="39" r="1.3" fill="#ffffff" />
                  </g>
                </svg>
              </div>
              <span class="dcc-card-text" style="color: #fed7aa;">{{ __('แจ้งเรื่องร้องเรียน') }}</span>
            </a>

          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
                                                               4. DOCUMENT REGISTRATION (ขึ้นทะเบียนเอกสาร พร้อมรายละเอียดเบื้องต้นด้านซ้ายและลงวันที่)
                                                               ========================================== -->
  <section class="doc-reg-section-styled" id="document-registration">

    {{-- Original Section SVG Watermarks (พื้นหลังเดิมคงไว้) --}}
    <div class="doc-reg-watermark doc-reg-watermark-center" aria-hidden="true">
      <svg viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-100 h-100">
        <circle cx="120" cy="120" r="108" stroke="currentColor" stroke-width="4"
          stroke-dasharray="10 6" />
        <circle cx="120" cy="120" r="88" stroke="currentColor" stroke-width="2" />
        <text x="120" y="96" text-anchor="middle" fill="currentColor" font-size="16" font-weight="800"
          letter-spacing="2">ISO 9001:2026</text>
        <text x="120" y="124" text-anchor="middle" fill="currentColor" font-size="22" font-weight="900"
          letter-spacing="3">CERTIFIED</text>
        <text x="120" y="148" text-anchor="middle" fill="currentColor" font-size="13" font-weight="700"
          letter-spacing="1.5">QMES DOCUMENT</text>
      </svg>
    </div>

    <div class="doc-reg-watermark doc-reg-watermark-left" aria-hidden="true">
      <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-100 h-100">
        <rect x="20" y="12" width="80" height="96" rx="8" stroke="currentColor" stroke-width="5" />
        <path d="M38 42H82M38 60H82M38 78H64" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
      </svg>
    </div>

    <div class="container doc-reg-content-layer">

      @php
        $featuredDoc = $latestDocs[0] ?? null;
      @endphp

      <!-- Top Red Announcement Header Bar (Exact Match to Reference 1 - Ultra HD Native Resolution) -->
      <div class="doc-reg-announcement-banner">
        <!-- Smooth Vector Light Lines & Diagonal Facet Decor -->
        <svg class="doc-reg-banner-decor-svg" viewBox="0 0 1200 118" preserveAspectRatio="none"
          xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="facetBeam" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.25" />
              <stop offset="40%" stop-color="#ffffff" stop-opacity="0.08" />
              <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
            <linearGradient id="slashLine" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.45" />
              <stop offset="45%" stop-color="#ffffff" stop-opacity="0.22" />
              <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
            <linearGradient id="waveLine1" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.0" />
              <stop offset="16%" stop-color="#ffffff" stop-opacity="0.40" />
              <stop offset="46%" stop-color="#38bdf8" stop-opacity="0.55" />
              <stop offset="80%" stop-color="#60a5fa" stop-opacity="0.20" />
              <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
            <linearGradient id="waveLine2" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.0" />
              <stop offset="20%" stop-color="#ff858d" stop-opacity="0.35" />
              <stop offset="52%" stop-color="#818cf8" stop-opacity="0.40" />
              <stop offset="85%" stop-color="#38bdf8" stop-opacity="0.15" />
              <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
            <linearGradient id="waveLine3" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.0" />
              <stop offset="14%" stop-color="#ffffff" stop-opacity="0.25" />
              <stop offset="42%" stop-color="#38bdf8" stop-opacity="0.32" />
              <stop offset="76%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
          </defs>

          <!-- 1. Diagonal Facet in Red Section (Exact match to reference) -->
          <polygon points="0,0 260,0 340,118 0,118" fill="url(#facetBeam)" />
          <line x1="260" y1="0" x2="340" y2="118" stroke="url(#slashLine)"
            stroke-width="2" />
          <line x1="235" y1="0" x2="315" y2="118" stroke="url(#slashLine)"
            stroke-width="1" stroke-dasharray="4 4" opacity="0.6" />

          <!-- 2. Smooth Flowing Wave Lines Across Red to Blue -->
          <path d="M90,118 C250,105 360,25 540,42 C710,58 830,110 1010,40 C1090,10 1150,20 1200,30" fill="none"
            stroke="url(#waveLine1)" stroke-width="2" />
          <path d="M130,118 C280,112 390,40 570,56 C740,72 860,120 1040,55 C1110,30 1160,35 1200,45" fill="none"
            stroke="url(#waveLine2)" stroke-width="1.6" />
          <path d="M180,118 C320,118 430,55 610,70 C780,85 890,130 1070,70 C1130,48 1170,50 1200,60" fill="none"
            stroke="url(#waveLine3)" stroke-width="1.2" />

          <!-- 3. Subtle Glowing Tech Accent Dots -->
          <circle cx="540" cy="42" r="3" fill="#ffffff" opacity="0.7" />
          <circle cx="710" cy="58" r="2.5" fill="#38bdf8" opacity="0.6" />
          <circle cx="830" cy="110" r="2" fill="#ffffff" opacity="0.5" />
          <circle cx="1010" cy="40" r="3" fill="#60a5fa" opacity="0.7" />
        </svg>

        <div class="doc-reg-announcement-banner-overlay">
          <div class="doc-reg-banner-left min-w-0">
            <!-- Exact Megaphone Icon from Reference 1 -->
            <svg class="doc-reg-banner-icon-svg" viewBox="0 0 48 48" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M12 28V20C12 18.8954 12.8954 18 14 18H18L30 10V38L18 30H14C12.8954 30 12 29.1046 12 28Z"
                stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M16 30V37C16 38.1046 16.8954 39 18 39H20C21.1046 39 22 38.1046 22 37V29" stroke="#ffffff"
                stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M35 17C37.5 19.5 39 21.5 39 24C39 26.5 37.5 28.5 35 31" stroke="#ffffff" stroke-width="3"
                stroke-linecap="round" />
              <path d="M38 13C41.5 16.5 43.5 20 43.5 24C43.5 28 41.5 31.5 38 35" stroke="#ffffff" stroke-width="3"
                stroke-linecap="round" />
            </svg>
            <div class="doc-reg-banner-brand">
              <div class="doc-reg-banner-title">{{ __('ประกาศประชาสัมพันธ์') }}</div>
              <div class="doc-reg-banner-sub">Announcement</div>
            </div>
            <div class="doc-reg-banner-divider d-none d-md-block"></div>
            <div class="doc-reg-banner-center d-none d-md-block">
              <div class="doc-reg-banner-topic">{{ __('ขึ้นทะเบียนเอกสารสารสนเทศ (Document Registration)') }}</div>
              <div class="doc-reg-banner-desc">{{ __('จัดการเอกสารตามแผนและจัดทำบัญชีเอกสารทะเบียนเอกสาร') }}</div>
            </div>
          </div>
          <div class="doc-reg-banner-right ms-auto">
            <a href="{{ route('front-registered-documents') }}" class="doc-reg-banner-masterlink"
              title="ดูคลังเอกสารทั้งหมด">
              <i class="ti tabler-files fs-6"></i>
              <span>{{ __('คลังเอกสารทั้งหมด') }}</span>
            </a>
          </div>
        </div>
      </div>

      <div class="row g-4 align-items-stretch">

        <!-- ด้านซ้าย: การ์ดประกาศรายละเอียดเอกสาร (ตรงตามรูปที่ 2) -->
        <div class="col-lg-7">
          <div class="doc-announcement-card">

            <!-- Top Row: Badge 'ประกาศใหม่' + วันที่ประกาศ -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
              <span class="doc-announcement-badge-new">
                <i class="ti tabler-speakerphone fs-6"></i>
                <span>{{ __('ประกาศใหม่') }}</span>
              </span>
              <div
                class="badge bg-label-secondary text-muted fw-normal d-inline-flex align-items-center gap-1 px-3 py-2 rounded-pill"
                style="font-size: 0.80rem;">
                <i class="ti tabler-calendar fs-6 opacity-75"></i>
                <span>ประกาศเมื่อ:</span>
                <span id="reg-detail-date"
                  class="fw-bold text-dark">{{ $featuredDoc['thai_date'] ?: $featuredDoc['effective_date'] ?? '25 ก.ย. 2568' }}</span>
              </div>
            </div>

            <!-- Title -->
            <h4 class="fw-bold text-dark mb-2 lh-base" id="reg-detail-title"
              style="font-size: 1.25rem; letter-spacing: -0.2px;">
              {{ $featuredDoc['title'] ?? 'ขึ้นทะเบียนเอกสารสารสนเทศ (Document Registration)' }}
            </h4>

            <!-- Meta: Department, Category, Document Code & Rev Badges -->
            <div class="doc-announcement-meta">
              <span
                class="badge bg-label-secondary text-secondary d-inline-flex align-items-center gap-1 px-3 py-2 rounded-pill"
                style="font-size: 0.78rem;">
                <i class="ti tabler-building fs-6 opacity-75"></i>
                <span>โดย:</span>
                <strong class="text-dark" id="reg-detail-dept">{{ $featuredDoc['dept'] ?? 'QA Department' }}</strong>
              </span>
              <span class="badge bg-label-info text-info d-inline-flex align-items-center gap-1 px-3 py-2 rounded-pill"
                style="font-size: 0.78rem;">
                <i class="ti tabler-folder fs-6 opacity-75"></i>
                <span id="reg-detail-type">เอกสารระบบคุณภาพ ({{ $featuredDoc['type'] ?? 'Procedure' }})</span>
              </span>
              <span
                class="badge bg-label-primary text-primary font-monospace fw-bold d-inline-flex align-items-center gap-1 px-3 py-2 rounded-pill"
                style="font-size: 0.78rem;">
                <i class="ti tabler-file-code fs-6"></i>
                <span id="reg-detail-code">{{ $featuredDoc['code'] ?? 'QA-PR-002' }}</span>
                <span class="opacity-50 mx-1">&bull;</span>
                <span
                  id="reg-detail-rev">Rev.{{ !empty($featuredDoc['rev']) && $featuredDoc['rev'] !== '-' ? $featuredDoc['rev'] : '00' }}</span>
              </span>
            </div>

            @php
              $initFileUrl = $featuredDoc['file_url'] ?? '';
              if (empty($initFileUrl) && !empty($featuredDoc['file_name'])) {
                  $initFileUrl = asset('assets/pdf/' . $featuredDoc['file_name']);
              }
              if (empty($initFileUrl)) {
                  $initFileUrl = asset('assets/pdf/QA-PR-002-Rev03.pdf');
              }
              $initFileExt = strtolower(
                  $featuredDoc['file_ext'] ?? pathinfo($initFileUrl, PATHINFO_EXTENSION) ?: 'pdf',
              );
              $isInitImg = in_array($initFileExt, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
            @endphp

            <!-- Live Document Viewer Container (แสดงเอกสารจริง ไม่ใช้ข้อมูลจำลอง) -->
            <div class="mt-2 mb-3">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <span class="fw-bold text-dark small d-inline-flex align-items-center gap-1 text-nowrap">
                  <i class="ti tabler-file-analytics text-primary fs-5"></i>
                  <span>ตัวอย่างไฟล์เอกสารจริง (Live Document Viewer)</span>
                </span>
                <div class="d-flex align-items-center gap-2 min-w-0 ms-auto" style="max-width: 100%;">
                  <span class="badge bg-label-primary font-monospace text-truncate" style="max-width: 220px;"
                    title="{{ $featuredDoc['file_name'] ?? $featuredDoc['code'] . '.pdf' }}"
                    id="reg-detail-badge-filename">{{ $featuredDoc['file_name'] ?? $featuredDoc['code'] . '.pdf' }}</span>
                  <a href="{{ $initFileUrl }}" target="_blank" id="reg-detail-open-tab-btn"
                    class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 text-nowrap flex-shrink-0 py-1 px-2"
                    style="font-size: 0.78rem;" title="เปิดดูแท็บใหม่">
                    <i class="ti tabler-external-link fs-6"></i>
                    <span>เปิดแท็บใหม่</span>
                  </a>
                </div>
              </div>

              <!-- Real Document Viewer Stage -->
              <div class="rounded-3 border shadow-sm overflow-hidden bg-dark position-relative" style="height: 520px;">
                <iframe id="reg-detail-pdf-iframe" src="{{ $initFileUrl }}#toolbar=1&navpanes=0"
                  class="w-100 h-100 border-0 {{ $isInitImg ? 'd-none' : '' }}" title="Live PDF Document Viewer">
                  <div class="p-4 text-center text-white">
                    เบราว์เซอร์ไม่รองรับการแสดงตัวอย่าง PDF ในตัว
                    <a href="{{ $initFileUrl }}" target="_blank"
                      class="btn btn-warning btn-sm ms-2">คลิกที่นี่เพื่อเปิดดูเอกสาร</a>
                  </div>
                </iframe>
                <div id="reg-detail-img-container"
                  class="{{ $isInitImg ? '' : 'd-none' }} w-100 h-100 d-flex align-items-center justify-content-center p-3 bg-dark bg-opacity-25"
                  style="overflow-y: auto;">
                  <img id="reg-detail-img" src="{{ $isInitImg ? $initFileUrl : '' }}" alt="Document"
                    class="img-fluid rounded shadow bg-white p-2" style="max-height: 480px; object-fit: contain;">
                </div>
              </div>
            </div>

            <!-- Attachment & Action Box (เอกสารแนบต้นฉบับจริง) -->
            <div class="doc-announcement-attachment-box mb-3">
              <div class="d-flex align-items-center gap-3 min-w-0">
                <div
                  class="avatar avatar-sm bg-label-danger rounded-2 d-flex align-items-center justify-content-center flex-shrink-0">
                  <i class="ti tabler-file-type-pdf fs-4 text-danger"></i>
                </div>
                <div class="min-w-0">
                  <div class="text-muted" style="font-size: 0.72rem; font-weight: 600; text-transform: uppercase;">
                    {{ __('เอกสารแนบต้นฉบับ') }}</div>
                  <div class="fw-bold text-dark text-truncate" id="reg-detail-filename" style="font-size: 0.85rem;"
                    title="{{ $featuredDoc['file_name'] ?? $featuredDoc['code'] . '.pdf' }}">
                    {{ $featuredDoc['file_name'] ?? $featuredDoc['code'] . '.pdf' }}
                  </div>
                  <div class="text-muted small" style="font-size: 0.74rem;">
                    <span id="reg-detail-filesize">{{ $featuredDoc['file_size'] ?? '3.4 MB' }}</span> &bull;
                    <span class="text-success fw-semibold"><i class="ti tabler-shield-check me-0.5"></i>เอกสารจริงในระบบ
                      (Verified PDF)</span>
                  </div>
                </div>
              </div>

              <a href="{{ $initFileUrl }}" id="reg-detail-download-btn"
                download="{{ $featuredDoc['file_name'] ?? 'document.pdf' }}" target="_blank"
                class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1.5 rounded-pill px-3 py-1.5 shadow-xs flex-shrink-0"
                title="{{ __('ดาวน์โหลดเอกสารจริง') }}" aria-label="{{ __('ดาวน์โหลดเอกสารจริง') }}">
                <i class="ti tabler-download fs-5"></i>
                <span>{{ __('ดาวน์โหลดเอกสารจริง') }}</span>
              </a>
            </div>

            <!-- Footer Action Buttons: กลับไปหน้าหลัก, ดูข้อมูลฉบับเต็ม & ยืนยันรับทราบประกาศ -->
            <div class="doc-announcement-footer-actions">
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ url('/') }}"
                  class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 px-3 py-1.5 rounded-pill">
                  <i class="ti tabler-arrow-left fs-6"></i>
                  <span>{{ __('กลับไปหน้าหลัก') }}</span>
                </a>

                <a href="{{ url('/document-center/detail/' . ($featuredDoc['id'] ?? 1)) }}"
                  id="reg-detail-view-more-btn"
                  class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 px-3 py-1.5 rounded-pill"
                  title="{{ __('ดูรายละเอียดเอกสารฉบับเต็ม') }}">
                  <i class="ti tabler-file-description fs-6"></i>
                  <span>{{ __('ดูข้อมูลฉบับเต็ม') }}</span>
                </a>
              </div>

              <button type="button" class="btn-announcement-ack" onclick="handleAnnouncementAck(this)"
                title="ยืนยันรับทราบประกาศ">
                <i class="ti tabler-circle-check fs-5"></i>
                <span>{{ __('ยืนยันรับทราบประกาศ') }}</span>
              </button>
            </div>

          </div>
        </div>

        <!-- ด้านขวา: รายการเอกสารที่ขึ้นทะเบียนในระบบ -->
        <div class="col-lg-5">
          <div class="card h-100 doc-reg-card d-flex flex-column overflow-hidden">

            <!-- Navy Gradient Header -->
            <div class="doc-reg-card-header doc-reg-dark-header d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-2.5">
                <span
                  style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; background: rgba(255, 255, 255, 0.16); border-radius: 9px; color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.24);">
                  <i class="ti tabler-files fs-5"></i>
                </span>
                <div>
                  <h6 class="fw-bold mb-0 text-white" style="font-size: 0.96rem; letter-spacing: 0.2px;">
                    {{ __('เอกสารที่เกี่ยวข้อง') }}</h6>
                  <div class="text-white opacity-75" style="font-size: 0.72rem;">คลิกเพื่อดูตัวอย่างเอกสารด้านซ้าย</div>
                </div>
              </div>
              <span class="badge rounded-pill px-2.5 py-1 fw-semibold"
                style="background: rgba(255, 255, 255, 0.16); color: #ffffff; font-size: 0.72rem; border: 1px solid rgba(255, 255, 255, 0.2);">
                {{ count($latestDocs) }} รายการล่าสุด
              </span>
            </div>

            <!-- Clean Interactive Document List -->
            <div class="flex-grow-1 reg-doc-list-body">
              @foreach ($latestDocs as $index => $doc)
                @php
                  $safeRev = !empty($doc['rev']) && $doc['rev'] !== '-' ? $doc['rev'] : '00';
                @endphp
                <div role="button" tabindex="0" class="reg-doc-item {{ $index === 0 ? 'active-reg-doc' : '' }}"
                  data-id="{{ $doc['id'] }}" data-code="{{ $doc['code'] }}" data-rev="{{ $doc['rev'] }}"
                  data-type="{{ $doc['type'] }}" data-title="{{ $doc['title'] }}"
                  data-date="{{ $doc['thai_date'] ?: $doc['effective_date'] }}"
                  data-effective="{{ $doc['effective_date'] }}" data-dept="{{ $doc['dept'] }}"
                  data-author="{{ $doc['author'] }}"
                  data-approver="{{ $doc['approver'] ?? 'QMR & CEO (อนุมัติแล้ว)' }}"
                  data-standard="{{ $doc['standard'] ?? 'ISO 9001:2026' }}" data-desc="{{ $doc['description'] }}"
                  data-status="{{ $doc['status'] }}" data-pages="{{ max(1, (int) ($doc['pages'] ?? 1)) }}"
                  data-filename="{{ $doc['file_name'] ?? $doc['code'] . '.pdf' }}"
                  data-fileurl="{{ $doc['file_url'] ?? '' }}" data-fileext="{{ $doc['file_ext'] ?? 'pdf' }}"
                  data-hasrealpdf="{{ !empty($doc['has_real_pdf']) ? '1' : '0' }}"
                  data-hasuploaded="{{ !empty($doc['has_uploaded_file']) ? '1' : '0' }}" onclick="selectRegDoc(this)"
                  onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectRegDoc(this);}">

                  {{-- Left: Clean File Type Icon --}}
                  <div class="reg-doc-icon-box" aria-hidden="true">
                    <i class="ti tabler-file-type-pdf"></i>
                  </div>

                  {{-- Right: Structured Content --}}
                  <div class="flex-grow-1 min-w-0">
                    {{-- Top Line: Code + Rev + Type --}}
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                      <div class="d-flex align-items-center gap-1.5 flex-wrap">
                        <span class="reg-doc-code-text">{{ $doc['code'] }}</span>
                        <span class="reg-doc-rev-text">Rev.{{ $safeRev }}</span>
                        <span class="reg-doc-type-text">{{ $doc['type'] }}</span>
                      </div>
                      <span class="text-muted d-inline-flex align-items-center gap-1 text-nowrap"
                        style="font-size: 0.72rem;">
                        <i class="ti tabler-calendar opacity-75"></i>
                        {{ $doc['thai_date'] ?: $doc['effective_date'] }}
                      </span>
                    </div>

                    {{-- Middle Line: Clear Document Title --}}
                    <h6 class="reg-doc-item-title" title="{{ $doc['title'] }}">
                      {{ $doc['title'] }}
                    </h6>

                    {{-- Bottom Line: Dept & File Size (Left) | Clean Detail Pill (Right) --}}
                    <div class="reg-doc-meta-row">
                      <div class="reg-doc-meta-info">
                        <span class="reg-doc-meta-chip">
                          <i class="ti tabler-building opacity-75"></i>
                          <span class="text-truncate" style="max-width: 140px;">{{ $doc['dept'] }}</span>
                        </span>
                        <span class="opacity-50">&bull;</span>
                        <span class="reg-doc-meta-chip">
                          <i class="ti tabler-file-description opacity-75"></i>
                          <span>PDF {{ $doc['file_size'] ?? '120 KB' }}</span>
                        </span>
                      </div>

                      <a href="{{ url('/document-center/detail/' . ($doc['id'] ?? 1)) }}" class="btn-reg-more-info"
                        title="{{ __('คลิกเพื่อดูรายละเอียดเอกสารฉบับเต็ม') }}" onclick="event.stopPropagation();">
                        <span>{{ __('ดูข้อมูล') }}</span>
                        <i class="ti tabler-arrow-right" style="font-size: 0.85rem;"></i>
                      </a>
                    </div>
                  </div>

                </div>
              @endforeach
            </div>

            <!-- Clean Bottom Footer Bar -->
            <div class="p-3 border-top bg-white" style="border-color: #eef2f6 !important;">
              <a href="{{ route('front-registered-documents') }}" class="btn-masterlist-footer">
                <i class="ti tabler-books fs-5"></i>
                <span>{{ __('ดูคลังเอกสารที่ขึ้นทะเบียนทั้งหมด (Master List)') }}</span>
                <i class="ti tabler-arrow-right fs-6 ms-1"></i>
              </a>
            </div>

          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- ==========================================
                                                               5. CORPORATE ANNOUNCEMENTS & POLICIES (แยกคนละบรรทัด กรอบเพรียว คมชัด ไม่ฟุ้ง)
                                                               & BOTTOM PROCEDURE BAR (ส่วนที่ 4: แถบขั้นตอนการปฏิบัติงาน 4 ช่อง)
                                                               ========================================== -->
  <section class="corporate-portal-section">
    <div class="container">

      <!-- ส่วนที่ 3: โซนรายการ 2 คอลัมน์ แยกซ้าย - ขวา -->
      <div class="row g-4 mb-5">

        <!-- คอลัมน์ซ้าย: ประกาศของบริษัท (Company Announcements) -->
        <div class="col-lg-6">
          <div class="corp-panel-card card-announcement h-100 mb-0">
            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom border-light-subtle">
              <div class="d-flex align-items-center gap-3">
                <span class="badge rounded-3 p-2 d-flex align-items-center justify-content-center flex-shrink-0"
                  style="width: 42px; height: 42px; background: #fee2e2; color: #ef4444;">
                  <i class="ti tabler-speakerphone fs-3"></i>
                </span>
                <div>
                  <h5 class="fw-bold text-dark mb-0">ประกาศของบริษัท</h5>
                  <small class="text-muted">Company Announcements & Executive Orders</small>
                </div>
              </div>
              <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill small fw-semibold">
                5 ประกาศล่าสุด
              </span>
            </div>

            <!-- รายการประกาศ 5 ข้อ -->
            <div class="d-flex flex-column gap-2">
              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#announcementModalExecutive"
                class="corp-item-row item-announcement">
                <i class="ti tabler-point-filled text-danger me-2 fs-5"></i>
                <span class="corp-item-text flex-grow-1 text-dark fw-semibold small">ประกาศผู้ดำรงตำแหน่ง
                  และโครงสร้างอำนาจหน้าที่ประจำปี 2569</span>
                <span class="text-muted small me-2 font-monospace d-none d-xl-inline">KW-ANN-2026/001</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>

              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#announcementModalQuality"
                class="corp-item-row item-announcement">
                <i class="ti tabler-point-filled text-danger me-2 fs-5"></i>
                <span
                  class="corp-item-text flex-grow-1 text-dark fw-semibold small">ประกาศเป้าหมายคุณภาพและวัตถุประสงค์ประจำปี
                  (Quality Objectives 2026)</span>
                <span class="badge bg-label-danger me-2 d-none d-xl-inline">KPI 2026</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>

              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#announcementModalIATF"
                class="corp-item-row item-announcement">
                <i class="ti tabler-point-filled text-danger me-2 fs-5"></i>
                <span class="corp-item-text flex-grow-1 text-dark fw-semibold small">ประกาศแต่งตั้งตัวแทนฝ่ายบริหาร
                  (QMR)
                  และทีมคณะทำงาน IATF 16949</span>
                <span class="text-muted small me-2 font-monospace d-none d-xl-inline">IATF 16949</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>

              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#announcementModalPaperless"
                class="corp-item-row item-announcement">
                <i class="ti tabler-point-filled text-danger me-2 fs-5"></i>
                <span class="corp-item-text flex-grow-1 text-dark fw-semibold small">ประกาศนโยบายการทำงานแบบไร้กระดาษ
                  (Paperless Intranet Transition)</span>
                <span class="badge bg-label-success me-2 d-none d-xl-inline">Paperless</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>

              <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#announcementModalHSE"
                class="corp-item-row item-announcement">
                <i class="ti tabler-point-filled text-danger me-2 fs-5"></i>
                <span class="corp-item-text flex-grow-1 text-dark fw-semibold small">ประกาศนโยบายความปลอดภัย อาชีวอนามัย
                  และสิ่งแวดล้อม (HSE Policy)</span>
                <span class="badge bg-label-warning text-dark me-2 d-none d-xl-inline">ISO 45001</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- คอลัมน์ขวา: ระเบียบและนโยบาย (Regulations & Policies) -->
        <div class="col-lg-6">
          <div class="corp-panel-card card-policy h-100 mb-0">
            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom border-light-subtle">
              <div class="d-flex align-items-center gap-3">
                <span class="badge rounded-3 p-2 d-flex align-items-center justify-content-center flex-shrink-0"
                  style="width: 42px; height: 42px; background: #e0f2fe; color: #0284c7;">
                  <i class="ti tabler-book fs-3"></i>
                </span>
                <div>
                  <h5 class="fw-bold text-dark mb-0">ระเบียบและนโยบาย</h5>
                  <small class="text-muted">Standard Operating Procedures & Quality Policies</small>
                </div>
              </div>
              <a href="{{ url('/document-center/all') }}"
                class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1">
                <i class="ti tabler-external-link me-1"></i>ดูทั้งหมด
              </a>
            </div>

            <!-- รายการระเบียบ 5 ข้อ พร้อมป้าย Rev -->
            <div class="d-flex flex-column gap-2">
              <a href="{{ url('/document-center/all?type=PR') }}" class="corp-item-row item-policy">
                <i class="ti tabler-point-filled text-primary me-2 fs-5"></i>
                <span
                  class="corp-item-text flex-grow-1 text-dark fw-semibold small">ระเบียบปฏิบัติการควบคุมเอกสารสารสนเทศ
                  (DC-PR-001)</span>
                <span class="badge bg-warning text-dark me-2 font-monospace px-2 py-1 fw-bold"
                  style="color: #212529 !important;">Rev.03</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>

              <a href="{{ url('/document-center/all?type=PO') }}" class="corp-item-row item-policy">
                <i class="ti tabler-point-filled text-primary me-2 fs-5"></i>
                <span class="corp-item-text flex-grow-1 text-dark fw-semibold small">นโยบายความมั่นคงปลอดภัยสารสนเทศ
                  ISO/IEC 27001 (IT-POL-002)</span>
                <span class="badge bg-info text-white me-2 font-monospace px-2 py-1 fw-bold"
                  style="color: #ffffff !important;">Rev.02</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>

              <a href="{{ url('/document-center/all?type=PR') }}" class="corp-item-row item-policy">
                <i class="ti tabler-point-filled text-primary me-2 fs-5"></i>
                <span class="corp-item-text flex-grow-1 text-dark fw-semibold small">ระเบียบการตรวจประเมินคุณภาพภายใน
                  Internal Audit (QA-PR-003)</span>
                <span class="badge bg-success text-white me-2 font-monospace px-2 py-1 fw-bold"
                  style="color: #ffffff !important;">Rev.04</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>

              <a href="{{ url('/document-center/all?type=PR') }}" class="corp-item-row item-policy">
                <i class="ti tabler-point-filled text-primary me-2 fs-5"></i>
                <span class="corp-item-text flex-grow-1 text-dark fw-semibold small">ระเบียบการจัดซื้อ จัดจ้าง
                  และประเมินผู้ขาย (PU-PR-002)</span>
                <span class="badge bg-primary text-white me-2 font-monospace px-2 py-1 fw-bold"
                  style="color: #ffffff !important;">Rev.01</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>

              <a href="{{ url('/document-center/all?type=PO') }}" class="corp-item-row item-policy">
                <i class="ti tabler-point-filled text-primary me-2 fs-5"></i>
                <span
                  class="corp-item-text flex-grow-1 text-dark fw-semibold small">นโยบายและระเบียบวินัยการทำงานของพนักงาน
                  (HR-POL-005)</span>
                <span class="badge bg-secondary text-white me-2 font-monospace px-2 py-1 fw-bold"
                  style="color: #ffffff !important;">Rev.02</span>
                <i class="ti tabler-chevron-right corp-item-arrow fs-6"></i>
              </a>
            </div>
          </div>
        </div>

      </div>

      <!-- ส่วนที่ 4: แถบขั้นตอนการปฏิบัติงาน 4 ช่อง (Bottom Procedure Bar) สดใส คมชัด ไม่ฟุ้ง -->
      <div class="row g-3 g-lg-4">
        <!-- ช่อง 1: CAR -->
        <div class="col-lg-3 col-sm-6">
          <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#procedureModalCAR"
            class="crisp-procedure-card card-car">
            <div class="crisp-icon-box" style="background: #fff7ed; color: #ea580c;">
              <i class="ti tabler-file-check fs-2"></i>
            </div>
            <span class="fw-bold text-dark mb-1 fs-6">ขั้นตอนการออกเอกสาร</span>
            <span class="small fw-semibold text-danger">Corective Action Request (CAR)</span>
          </a>
        </div>

        <!-- ช่อง 2: Customer Complaint -->
        <div class="col-lg-3 col-sm-6">
          <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#procedureModalCC"
            class="crisp-procedure-card card-cc">
            <div class="crisp-icon-box" style="background: #f0fdfa; color: #0d9488;">
              <i class="ti tabler-message-report fs-2"></i>
            </div>
            <span class="fw-bold text-dark mb-1 fs-6">ขั้นตอนการแจ้งปัญหา</span>
            <span class="small fw-semibold" style="color: #0f766e;">Customer Complaint</span>
          </a>
        </div>

        <!-- ช่อง 3: Calibration -->
        <div class="col-lg-3 col-sm-6">
          <div class="crisp-procedure-card card-calib position-relative d-flex flex-column justify-content-between p-3"
            style="min-height: 180px;">
            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#procedureModalCalibration"
              class="text-decoration-none d-flex flex-column align-items-center w-100">
              <div class="crisp-icon-box mb-2" style="background: #f0f9ff; color: #0284c7;">
                <i class="ti tabler-gauge fs-2"></i>
              </div>
              <span class="fw-bold text-dark mb-1 fs-6">ขั้นตอนการขึ้นทะเบียน</span>
              <span class="small fw-semibold text-primary">เครื่องมือวัด (Calibration)</span>
            </a>
            <div class="mt-2 pt-2 border-top w-100 text-center d-flex flex-column gap-1">
              <a href="{{ route('front-calibration-calendar') }}"
                class="btn btn-sm btn-info text-white px-2.5 py-1 rounded-pill w-100 fw-bold"
                style="font-size: 0.74rem;">
                <i class="ti tabler-calendar-event me-1"></i> ดูปฏิทินแผนสอบเทียบประจำปี
              </a>
              <button type="button" class="btn btn-sm btn-outline-primary px-2.5 py-1 rounded-pill w-100 fw-bold"
                onclick="openFrontRegisterModal()" style="font-size: 0.74rem;">
                <i class="ti tabler-plus me-1"></i> ยื่นขอขึ้นทะเบียน (QF-QA-02)
              </button>
            </div>
          </div>
        </div>

        <!-- ช่อง 4: Document DCC -->
        <div class="col-lg-3 col-sm-6">
          <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#procedureModalDoc"
            class="crisp-procedure-card card-doc">
            <div class="crisp-icon-box" style="background: #eef2ff; color: #6366f1;">
              <i class="ti tabler-file-certificate fs-2"></i>
            </div>
            <span class="fw-bold text-dark mb-1 fs-6">ขั้นตอนการขึ้นทะเบียน</span>
            <span class="small fw-semibold" style="color: #6366f1;">เอกสารสารสนเทศ (DCC)</span>
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- ==========================================
                                                               6. NEWS & ACTIVITIES (ข่าวและกิจกรรม พร้อมรูปภาพข่าวที่สร้างขึ้น)
                                                               ========================================== -->
  <section class="news-section-styled bg-white border-top" id="news-section">
    <div class="container">

      <!-- News Announcement Header Banner (ตรงตามที่ระบุในรูปภาพ) -->
      <div class="news-announcement-banner">
        <!-- Smooth Vector Light Lines & Diagonal Facet Decor -->
        <svg class="doc-reg-banner-decor-svg" viewBox="0 0 1200 118" preserveAspectRatio="none"
          xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="facetBeamNews" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.25" />
              <stop offset="40%" stop-color="#ffffff" stop-opacity="0.08" />
              <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
            <linearGradient id="slashLineNews" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.45" />
              <stop offset="45%" stop-color="#ffffff" stop-opacity="0.22" />
              <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
            <linearGradient id="waveLineNews1" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.0" />
              <stop offset="16%" stop-color="#ffffff" stop-opacity="0.40" />
              <stop offset="46%" stop-color="#38bdf8" stop-opacity="0.55" />
              <stop offset="80%" stop-color="#60a5fa" stop-opacity="0.20" />
              <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
            <linearGradient id="waveLineNews2" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.0" />
              <stop offset="20%" stop-color="#ff858d" stop-opacity="0.35" />
              <stop offset="52%" stop-color="#818cf8" stop-opacity="0.40" />
              <stop offset="85%" stop-color="#38bdf8" stop-opacity="0.15" />
              <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
            <linearGradient id="waveLineNews3" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.0" />
              <stop offset="14%" stop-color="#ffffff" stop-opacity="0.25" />
              <stop offset="42%" stop-color="#38bdf8" stop-opacity="0.32" />
              <stop offset="76%" stop-color="#ffffff" stop-opacity="0.0" />
            </linearGradient>
          </defs>

          <!-- 1. Diagonal Facet in Red Section -->
          <polygon points="0,0 260,0 340,118 0,118" fill="url(#facetBeamNews)" />
          <line x1="260" y1="0" x2="340" y2="118" stroke="url(#slashLineNews)"
            stroke-width="2" />
          <line x1="235" y1="0" x2="315" y2="118" stroke="url(#slashLineNews)"
            stroke-width="1" stroke-dasharray="4 4" opacity="0.6" />

          <!-- 2. Smooth Flowing Wave Lines Across Red to Blue -->
          <path d="M90,118 C250,105 360,25 540,42 C710,58 830,110 1010,40 C1090,10 1150,20 1200,30" fill="none"
            stroke="url(#waveLineNews1)" stroke-width="2" />
          <path d="M130,118 C280,112 390,40 570,56 C740,72 860,120 1040,55 C1110,30 1160,35 1200,45" fill="none"
            stroke="url(#waveLineNews2)" stroke-width="1.6" />
          <path d="M180,118 C320,118 430,55 610,70 C780,85 890,130 1070,70 C1130,48 1170,50 1200,60" fill="none"
            stroke="url(#waveLineNews3)" stroke-width="1.2" />

          <!-- 3. Subtle Glowing Tech Accent Dots -->
          <circle cx="540" cy="42" r="3" fill="#ffffff" opacity="0.7" />
          <circle cx="710" cy="58" r="2.5" fill="#38bdf8" opacity="0.6" />
          <circle cx="830" cy="110" r="2" fill="#ffffff" opacity="0.5" />
          <circle cx="1010" cy="40" r="3" fill="#60a5fa" opacity="0.7" />
        </svg>

        <div class="doc-reg-announcement-banner-overlay">
          <div class="doc-reg-banner-left min-w-0">
            <!-- Exact Megaphone Icon from Reference -->
            <svg class="doc-reg-banner-icon-svg" viewBox="0 0 48 48" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M12 28V20C12 18.8954 12.8954 18 14 18H18L30 10V38L18 30H14C12.8954 30 12 29.1046 12 28Z"
                stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M16 30V37C16 38.1046 16.8954 39 18 39H20C21.1046 39 22 38.1046 22 37V29" stroke="#ffffff"
                stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M35 17C37.5 19.5 39 21.5 39 24C39 26.5 37.5 28.5 35 31" stroke="#ffffff" stroke-width="3"
                stroke-linecap="round" />
              <path d="M38 13C41.5 16.5 43.5 20 43.5 24C43.5 28 41.5 31.5 38 35" stroke="#ffffff" stroke-width="3"
                stroke-linecap="round" />
            </svg>
            <div class="doc-reg-banner-brand">
              <div class="doc-reg-banner-title">{{ __('ประกาศประชาสัมพันธ์') }}</div>
              <div class="doc-reg-banner-sub">Announcement</div>
            </div>
            <div class="doc-reg-banner-divider d-none d-md-block"></div>
            <div class="doc-reg-banner-center d-none d-md-block">
              <div class="doc-reg-banner-topic">{{ __('ข่าวและกิจกรรม (News & Events)') }}</div>
              <div class="doc-reg-banner-desc">
                {{ __('ข่าวสารประชาสัมพันธ์ ความเคลื่อนไหว และประกาศของระบบควบคุมเอกสาร บริษัท Kumwell') }}</div>
            </div>
          </div>
          <div class="doc-reg-banner-right ms-auto">
            <a href="{{ route('front-news') }}" class="doc-reg-banner-masterlink" title="ดูข่าวทั้งหมด">
              <i class="ti tabler-news fs-6"></i>
              <span>{{ __('ข่าวทั้งหมด') }}</span>
            </a>
          </div>
        </div>
      </div>

      @php
        $featuredNews =
            array_values(array_filter($newsList, fn($n) => !empty($n['featured'])))[0] ?? ($newsList[0] ?? null);
        $secondaryNews = array_values(
            array_filter($newsList, fn($n) => empty($featuredNews) || $n['id'] != $featuredNews['id']),
        );
        $secondaryNews = array_slice($secondaryNews, 0, 3);
      @endphp

      <div class="row g-4">

        <!-- Lead News with Generated Photo (รูปข่าวที่สร้างขึ้น) -->
        @if ($featuredNews)
          <div class="col-lg-7">
            <div class="kmutt-news-container p-3 h-100">

              <div class="news-photo-box mb-3">
                <a href="{{ route('front-news-detail', $featuredNews['id']) }}" class="d-block">
                  <img src="{{ asset('assets/img/portal/news.jpg') }}" alt="{{ $featuredNews['title'] }}" />
                </a>
                <span
                  class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 fw-bold">ข่าวกิจกรรมเด่น</span>
              </div>

              <small class="text-muted d-block mb-1">
                <i class="ti tabler-calendar me-1"></i>{{ $featuredNews['date'] ?? '6 ตุลาคม 2026' }} &bull; โดย
                {{ $featuredNews['author'] ?? 'ฝ่ายควบคุมเอกสาร (DCC)' }}
              </small>

              <h5 class="fw-bold text-dark mb-2">
                <a href="{{ route('front-news-detail', $featuredNews['id']) }}"
                  class="text-decoration-none text-dark hover-orange">
                  {{ $featuredNews['title'] }}
                </a>
              </h5>

              <p class="text-secondary small mb-3" style="line-height: 1.7;">
                {{ $featuredNews['excerpt'] }}
              </p>

              <a href="{{ route('front-news-detail', $featuredNews['id']) }}" class="btn btn-sm btn-danger px-3">
                อ่านรายละเอียดข่าว &rarr;
              </a>

            </div>
          </div>
        @endif

        <!-- Secondary News List -->
        <div class="col-lg-5">
          <div class="d-flex flex-column gap-3 h-100">

            @foreach ($secondaryNews as $sec)
              @php
                $badgeBg = match ($sec['category'] ?? '') {
                    'effective' => 'background-color: #f97316; color: #ffffff;',
                    'training' => 'background-color: #06b6d4; color: #ffffff;',
                    'form' => 'background-color: #10b981; color: #ffffff;',
                    'audit' => 'background-color: #eab308; color: #ffffff;',
                    default => 'background-color: #6366f1; color: #ffffff;',
                };
              @endphp
              <div class="kmutt-news-container p-3">
                <span class="badge mb-2 px-2 py-1"
                  style="{{ $badgeBg }}; font-size: 0.75rem; border-radius: 4px;">
                  {{ $sec['category_label'] ?? $sec['category'] }}
                </span>
                <h6 class="fw-bold text-dark mb-2">
                  <a href="{{ route('front-news-detail', $sec['id']) }}"
                    class="text-decoration-none text-dark hover-orange">
                    {{ $sec['title'] }}
                  </a>
                </h6>
                <p class="text-muted small mb-2">
                  {{ $sec['excerpt'] }}
                </p>
                <div class="d-flex justify-content-between align-items-center">
                  <small class="text-secondary"><i class="ti tabler-clock me-1"></i>{{ $sec['date'] }}</small>
                </div>
              </div>
            @endforeach

          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Modal Contact DCC -->
  <!-- ==========================================
                                                               MODALS FOR KUMWELL DCC HERO & ACTIONS
                                                               ========================================== -->

  <!-- 1. ISO 9001:2026 Certificate Modal -->
  <div class="modal fade" id="isoCertModal" tabindex="-1" aria-labelledby="isoCertModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #02234e 0%, #0369a1 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-certificate fs-3 text-warning"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="isoCertModalLabel">
                Certificate ISO 9001:2026
              </h5>
              <small class="text-white-50">ใบรับรองระบบบริหารงานคุณภาพมาตรฐานสากล</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 p-md-5 bg-white">

          <div
            class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3 gap-md-4 mb-4 pb-2 text-center text-sm-start">
            <!-- Bureau Veritas Shield -->
            <div class="flex-shrink-0">
              <svg width="52" height="62" viewBox="0 0 34 42" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path d="M17 1L33 6V20C33 30 25 38 17 41C9 38 1 30 1 20V6L17 1Z" fill="#b91c1c" stroke="#991b1b"
                  stroke-width="1.5" />
                <path d="M9 19L15 25L25 13" stroke="#ffffff" stroke-width="3" stroke-linecap="round"
                  stroke-linejoin="round" />
              </svg>
            </div>
            <div>
              <h4 class="fw-bold text-dark mb-1">Kumwell Corporation Public Company Limited</h4>
              <span class="badge bg-success bg-opacity-90 text-white px-3 py-1 mt-1">
                <i class="ti tabler-circle-check me-1"></i>สถานะการรับรอง: ผ่านการรับรอง (Certified & Active)
              </span>
            </div>
          </div>

          <div class="table-responsive rounded-3 border border-light-subtle shadow-xs">
            <table class="table table-bordered mb-0 align-middle">
              <tbody>
                <tr>
                  <th class="bg-light text-secondary fw-semibold px-4 py-3" style="width: 32%;">มาตรฐานรับรอง</th>
                  <td class="fw-bold text-primary px-4 py-3">ISO 9001:2026 (Quality Management System)</td>
                </tr>
                <tr>
                  <th class="bg-light text-secondary fw-semibold px-4 py-3">หน่วยตรวจรับรอง</th>
                  <td class="px-4 py-3 text-dark">Bureau Veritas Certification (Holding) SAS - UK Branch</td>
                </tr>
                <tr>
                  <th class="bg-light text-secondary fw-semibold px-4 py-3">หน่วยงานรับรองระบบ (ACCREDITATION)</th>
                  <td class="px-4 py-3 text-dark">UKAS Management Systems (Accreditation No. 0008)</td>
                </tr>
                <tr>
                  <th class="bg-light text-secondary fw-semibold px-4 py-3">เลขที่ใบรับรอง</th>
                  <td class="fw-bold text-dark px-4 py-3">TH014890 / Rev.03</td>
                </tr>
                <tr>
                  <th class="bg-light text-secondary fw-semibold px-4 py-3">ขอบเขตการรับรอง (SCOPE)</th>
                  <td class="px-4 py-3 text-dark" style="line-height: 1.6;">Research, Design, Manufacturing and
                    Distribution of Grounding Systems, Lightning Protection
                    Systems and Surge Protection Devices (SPD)</td>
                </tr>
                <tr>
                  <th class="bg-light text-secondary fw-semibold px-4 py-3">วันที่มีผลบังคับใช้รอบปัจจุบัน</th>
                  <td class="px-4 py-3 text-dark">12 พฤศจิกายน 2024 - 11 พฤศจิกายน 2027</td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
        <div class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top">
          <a href="{{ asset('assets/img/portal/poster.jpg') }}" target="_blank"
            class="btn btn-outline-primary px-3">
            <i class="ti tabler-file-download me-1"></i>ดาวน์โหลดสำเนาใบรับรอง (PDF)
          </a>
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. คู่มืออำนาจดำเนินการ Modal -->
  <div class="modal fade" id="authorityManualModal" tabindex="-1" aria-labelledby="authorityManualModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #00254f 0%, #0284c7 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-gavel fs-3 text-warning"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="authorityManualModalLabel">
                คู่มืออำนาจดำเนินการ (Delegation of Authority Matrix)
              </h5>
              <small class="text-white-50">ตารางอำนาจการจัดทำ ทบทวน และอนุมัติเอกสารในระบบ QMES</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 p-md-5 bg-white">
          <div class="table-responsive rounded-3 border border-light-subtle shadow-xs">
            <table class="table table-hover table-striped align-middle mb-0">
              <thead class="table-dark">
                <tr>
                  <th class="px-3 py-3">ระดับเอกสาร</th>
                  <th class="px-3 py-3">ผู้จัดทำ (Originator)</th>
                  <th class="px-3 py-3">ผู้ทบทวน (Reviewer)</th>
                  <th class="px-3 py-3">ผู้อนุมัติ (Approver)</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="px-3 py-3"><strong>คู่มือคุณภาพ (QM)</strong></td>
                  <td class="px-3 py-3">ผู้แทนฝ่ายบริหารคุณภาพ (QMR)</td>
                  <td class="px-3 py-3">รองกรรมการผู้จัดการ</td>
                  <td class="px-3 py-3"><span class="badge bg-danger">ประธานเจ้าหน้าที่บริหาร (CEO)</span></td>
                </tr>
                <tr>
                  <td class="px-3 py-3"><strong>ระเบียบปฏิบัติ (QP)</strong></td>
                  <td class="px-3 py-3">หัวหน้าแผนก / เจ้าของกระบวนการ</td>
                  <td class="px-3 py-3">ผู้จัดการฝ่าย QA / DCC</td>
                  <td class="px-3 py-3"><span class="badge bg-primary">ผู้แทนฝ่ายบริหาร (QMR)</span></td>
                </tr>
                <tr>
                  <td class="px-3 py-3"><strong>วิธีปฏิบัติงาน (WI)</strong></td>
                  <td class="px-3 py-3">วิศวกร / หัวหน้างาน (Supervisor)</td>
                  <td class="px-3 py-3">ผู้ช่วยผู้จัดการแผนก</td>
                  <td class="px-3 py-3"><span class="badge bg-info text-dark">ผู้จัดการฝ่าย (HOD)</span></td>
                </tr>
                <tr>
                  <td class="px-3 py-3"><strong>แบบฟอร์ม (QF)</strong></td>
                  <td class="px-3 py-3">พนักงานผู้ปฏิบัติการ / Originator</td>
                  <td class="px-3 py-3">เจ้าหน้าที่ DCC</td>
                  <td class="px-3 py-3"><span class="badge bg-secondary">หัวหน้าส่วนงาน / HOD</span></td>
                </tr>
                <tr>
                  <td class="px-3 py-3"><strong>คำขอ DAR</strong></td>
                  <td class="px-3 py-3">ผู้ร้องขอทุกตำแหน่ง</td>
                  <td class="px-3 py-3">หัวหน้างานต้นสังกัด</td>
                  <td class="px-3 py-3"><span class="badge bg-success">ผู้มีอำนาจตามประเภทเอกสาร</span></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="mt-4 p-3 bg-light rounded-3 border border-light-subtle text-muted small">
            <i class="ti tabler-info-circle text-primary me-1"></i>
            <strong>หมายเหตุ:</strong> เอกสารทุกฉบับที่มีการขอขึ้นทะเบียน แก้ไข หรือยกเลิก
            จะต้องผ่านการตรวจสอบรูปแบบและรหัสเอกสารโดยฝ่ายควบคุมเอกสาร (DCC) ก่อนประกาศบังคับใช้เสมอ
          </div>
        </div>
        <div class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top">
          <a href="{{ url('/document-center/all?type=PR') }}" class="btn btn-outline-primary px-3">
            <i class="ti tabler-books me-1"></i>ดู Procedure อำนาจดำเนินการ
          </a>
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 3. แบบทดสอบ QMS Quiz Modal -->
  <div class="modal fade" id="qmsQuizModal" tabindex="-1" aria-labelledby="qmsQuizModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-clipboard-check fs-3 text-warning"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="qmsQuizModalLabel">
                แบบทดสอบความรู้ระบบบริหารงานคุณภาพ (QMES Knowledge Test)
              </h5>
              <small class="text-white-50">แบบทดสอบประเมินความเข้าใจมาตรฐาน ISO 9001:2026 ประจำรอบปี</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 p-md-5 bg-white">
          <form id="qmsQuizForm">

            <!-- ข้อ 1 -->
            <div class="card border border-light-subtle rounded-3 shadow-none p-4 mb-3 bg-light bg-opacity-25">
              <h6 class="fw-bold text-dark mb-3">1. ข้อใดคือวัตถุประสงค์หลักของระบบบริหารงานคุณภาพ ISO 9001:2026?</h6>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="q1" id="q1_a" value="correct">
                <label class="form-check-label" for="q1_a">
                  ก. เพื่อมุ่งเน้นสร้างความพึงพอใจให้แก่ลูกค้า และปรับปรุงประสิทธิผลของระบบอย่างต่อเนื่อง
                </label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="q1" id="q1_b" value="wrong">
                <label class="form-check-label" for="q1_b">
                  ข. เพื่อเน้นการเพิ่มปริมาณเอกสารและการเก็บแบบฟอร์มให้มากที่สุด
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="q1" id="q1_c" value="wrong">
                <label class="form-check-label" for="q1_c">
                  ค. เพื่อใช้แทนที่ระเบียบข้อบังคับและกฎหมายแรงงาน
                </label>
              </div>
            </div>

            <!-- ข้อ 2 -->
            <div class="card border border-light-subtle rounded-3 shadow-none p-4 mb-3 bg-light bg-opacity-25">
              <h6 class="fw-bold text-dark mb-3">2. เมื่อต้องการแก้ไขหรือขึ้นทะเบียนเอกสาร Procedure (QP)
                ต้องดำเนินการอย่างไร?</h6>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="q2" id="q2_a" value="wrong">
                <label class="form-check-label" for="q2_a">
                  ก. แก้ไขไฟล์ในคอมพิวเตอร์ส่วนตัวแล้วพิมพ์แจกจ่ายทันที
                </label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="q2" id="q2_b" value="correct">
                <label class="form-check-label" for="q2_b">
                  ข. ยื่นคำขอ DAR (Document Action Request) ผ่านระบบควบคุมเอกสาร DCC เพื่อขอทบทวนและอนุมัติ
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="q2" id="q2_c" value="wrong">
                <label class="form-check-label" for="q2_c">
                  ค. เขียนแก้ไขด้วยปากกาสีแดงลงบนเอกสารฉบับจริง
                </label>
              </div>
            </div>

            <!-- ข้อ 3 -->
            <div class="card border border-light-subtle rounded-3 shadow-none p-4 mb-3 bg-light bg-opacity-25">
              <h6 class="fw-bold text-dark mb-3">3. ในข้อกำหนด ISO 9001:2026 ข้อใดว่าด้วยการควบคุมข้อมูลสารสนเทศ
                (Documented Information)?</h6>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="q3" id="q3_a" value="wrong">
                <label class="form-check-label" for="q3_a">
                  ก. ข้อกำหนด 4.1 บริบทขององค์กร
                </label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="q3" id="q3_b" value="correct">
                <label class="form-check-label" for="q3_b">
                  ข. ข้อกำหนด 7.5 ข้อมูลสารสนเทศที่มีการจัดทำเป็นเอกสาร (Documented Information)
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="q3" id="q3_c" value="wrong">
                <label class="form-check-label" for="q3_c">
                  ค. ข้อกำหนด 10.3 การปรับปรุงอย่างต่อเนื่อง
                </label>
              </div>
            </div>

            <div id="quizResultBox" class="d-none alert alert-success mt-3 text-center">
              <h5 class="fw-bold mb-1" id="quizScoreText">ยินดีด้วย! คุณทำได้ 3 / 3 คะแนน</h5>
              <p class="small mb-0">คุณผ่านเกณฑ์การทดสอบความรู้ระบบบริหารงานคุณภาพ QMES เรียบร้อยแล้ว</p>
            </div>

          </form>
        </div>
        <div class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top">
          <button type="button" class="btn btn-success px-3" onclick="submitQmsQuiz()">
            <i class="ti tabler-check me-1"></i>ส่งคำตอบและตรวจผล
          </button>
          <button type="button" class="btn btn-outline-secondary px-3" onclick="resetQmsQuiz()">
            ทำแบบทดสอบใหม่
          </button>
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิด</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 4. Master การแจกจ่ายเอกสาร Modal -->
  <div class="modal fade" id="masterDistributionModal" tabindex="-1"
    aria-labelledby="masterDistributionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #112A46 0%, #052659 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-send fs-3 text-white"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="masterDistributionModalLabel">
                Master การแจกจ่ายเอกสาร (Document Distribution Master List)
              </h5>
              <small class="text-white-50">ทะเบียนควบคุมและประวัติการแจกจ่ายเอกสารสารสนเทศ QMES ตามมาตรฐาน ISO
                9001:2026</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 p-md-5 bg-white">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
              <h6 class="fw-bold mb-0 text-dark">
                <i class="ti tabler-list-check me-1" style="color: #052659;"></i>รายการแจกจ่ายเอกสารควบคุมล่าสุด
                (Active Distribution Records)
              </h6>
              <small class="text-muted">บันทึกประวัติการแจกจ่ายฉบับจริงพร้อมสถานะการลงนามรับทราบ
                (Acknowledgment)</small>
            </div>
            <div class="d-flex gap-2">
              <span class="badge bg-light text-dark border px-3 py-2 small font-monospace">
                รวมทั้งหมด: 5 รายการหลัก
              </span>
            </div>
          </div>

          <div class="table-responsive rounded-3 border border-light-subtle shadow-xs mb-4">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width: 140px;">รหัสเอกสาร</th>
                  <th>ชื่อเอกสาร</th>
                  <th style="width: 80px;" class="text-center">Rev.</th>
                  <th>หน่วยงานผู้ถือครอง / แผนกที่ได้รับ</th>
                  <th style="width: 130px;" class="text-center">วันที่แจกจ่าย</th>
                  <th style="width: 150px;" class="text-center">สถานะการรับทราบ</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><span class="badge bg-light text-dark border font-monospace">DC-PR-001</span></td>
                  <td class="fw-semibold text-dark">ระเบียบปฏิบัติการควบคุมเอกสารสารสนเทศ</td>
                  <td class="text-center"><span class="badge bg-light text-dark border font-monospace">03</span></td>
                  <td><span class="text-secondary small">ทุกฝ่าย / ผู้บริหาร / DCC</span></td>
                  <td class="text-center text-muted small">12 ก.พ. 2569</td>
                  <td class="text-center"><span
                      class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i
                        class="ti tabler-circle-check me-1"></i>รับทราบ 100%</span></td>
                </tr>
                <tr>
                  <td><span class="badge bg-light text-dark border font-monospace">IT-POL-002</span></td>
                  <td class="fw-semibold text-dark">นโยบายความมั่นคงปลอดภัยสารสนเทศ ISO/IEC 27001</td>
                  <td class="text-center"><span class="badge bg-light text-dark border font-monospace">02</span></td>
                  <td><span class="text-secondary small">ฝ่ายสารสนเทศ, ทรัพยากรบุคคล, ผู้จัดการทุกแผนก</span></td>
                  <td class="text-center text-muted small">28 ม.ค. 2569</td>
                  <td class="text-center"><span
                      class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i
                        class="ti tabler-circle-check me-1"></i>รับทราบ 100%</span></td>
                </tr>
                <tr>
                  <td><span class="badge bg-light text-dark border font-monospace">QA-PR-003</span></td>
                  <td class="fw-semibold text-dark">ระเบียบการตรวจประเมินคุณภาพภายใน Internal Audit</td>
                  <td class="text-center"><span class="badge bg-light text-dark border font-monospace">04</span></td>
                  <td><span class="text-secondary small">ฝ่ายประกันคุณภาพ (QA), ผู้ตรวจประเมินภายใน</span></td>
                  <td class="text-center text-muted small">15 ม.ค. 2569</td>
                  <td class="text-center"><span
                      class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i
                        class="ti tabler-circle-check me-1"></i>รับทราบ 100%</span></td>
                </tr>
                <tr>
                  <td><span class="badge bg-light text-dark border font-monospace">PU-PR-002</span></td>
                  <td class="fw-semibold text-dark">ระเบียบการจัดซื้อ จัดจ้าง และประเมินผู้ขาย</td>
                  <td class="text-center"><span class="badge bg-light text-dark border font-monospace">01</span></td>
                  <td><span class="text-secondary small">ฝ่ายจัดซื้อ, คลังสินค้า, ฝ่ายบัญชี</span></td>
                  <td class="text-center text-muted small">05 ม.ค. 2569</td>
                  <td class="text-center"><span
                      class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2 py-1"><i
                        class="ti tabler-clock me-1"></i>รับทราบ 98%</span></td>
                </tr>
                <tr>
                  <td><span class="badge bg-light text-dark border font-monospace">HR-POL-005</span></td>
                  <td class="fw-semibold text-dark">นโยบายและระเบียบวินัยการทำงานของพนักงาน</td>
                  <td class="text-center"><span class="badge bg-light text-dark border font-monospace">02</span></td>
                  <td><span class="text-secondary small">พนักงานประจำทุกท่านทั่วทั้งองค์กร</span></td>
                  <td class="text-center text-muted small">02 ม.ค. 2569</td>
                  <td class="text-center"><span
                      class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i
                        class="ti tabler-circle-check me-1"></i>รับทราบ 99%</span></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="p-3 bg-light rounded-3 border d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <i class="ti tabler-info-circle fs-4" style="color: #052659;"></i>
              <span class="small text-muted">ต้องการดูประวัติการแจกจ่ายย้อนหลังหรือรายการเอกสารรอรับทราบของตนเอง
                กรุณาเปิดระบบแจกจ่ายฉบับเต็ม</span>
            </div>
            <a href="{{ route('front-document-distribution') }}" class="btn btn-sm text-white px-3"
              style="background-color: #052659;">
              <i class="ti tabler-external-link me-1"></i>เปิดระบบแจกจ่ายฉบับเต็ม
            </a>
          </div>
        </div>
        <div class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top">
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 5. KPI Tracking Modal -->
  <div class="modal fade" id="kpiTrackingModal" tabindex="-1" aria-labelledby="kpiTrackingModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #052659 0%, #112A46 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-chart-arrows fs-3 text-white"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="kpiTrackingModalLabel">
                ระบบติดตามตัวชี้วัดคุณภาพ (KPI Tracking Dashboard)
              </h5>
              <small class="text-white-50">สรุปผลการดำเนินงานและสถิติกระบวนการควบคุมเอกสาร QMES ประจำปี 2569</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 p-md-5 bg-white">

          <!-- 4 Summary KPI Metric Cards -->
          <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
              <div class="card h-100 border shadow-xs p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="text-dark small fw-bold">ระยะเวลาอนุมัติ DAR</span>
                  <span class="badge"
                    style="background-color: #16a34a !important; color: #ffffff !important; font-weight: 700 !important; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">▼
                    เร็วกว่าเป้า</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #052659;">1.8 วัน</h3>
                <small class="text-muted">เป้าหมาย: &le; 3.0 วันทำการ</small>
              </div>
            </div>

            <div class="col-md-3 col-sm-6">
              <div class="card h-100 border shadow-xs p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="text-dark small fw-bold">ทบทวนเอกสารตามกำหนด</span>
                  <span class="badge"
                    style="background-color: #16a34a !important; color: #ffffff !important; font-weight: 700 !important; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">บรรลุเป้า</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #052659;">98.4%</h3>
                <small class="text-muted">เป้าหมาย: &ge; 95.0%</small>
              </div>
            </div>

            <div class="col-md-3 col-sm-6">
              <div class="card h-100 border shadow-xs p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="text-dark small fw-bold">การรับทราบเอกสารแจกจ่าย</span>
                  <span class="badge"
                    style="background-color: #16a34a !important; color: #ffffff !important; font-weight: 700 !important; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">บรรลุเป้า</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #052659;">99.1%</h3>
                <small class="text-muted">เป้าหมาย: &ge; 98.0%</small>
              </div>
            </div>

            <div class="col-md-3 col-sm-6">
              <div class="card h-100 border shadow-xs p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="text-dark small fw-bold">ข้อบกพร่อง Audit (Major NC)</span>
                  <span class="badge"
                    style="background-color: #16a34a !important; color: #ffffff !important; font-weight: 700 !important; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">0
                    รายการ</span>
                </div>
                <h3 class="fw-bold mb-1" style="color: #10b981;">0 รายการ</h3>
                <small class="text-muted">เป้าหมาย: 0 ข้อบกพร่อง</small>
              </div>
            </div>
          </div>

          <!-- Progress Comparison Table -->
          <div class="card border rounded-3 mb-4 shadow-none">
            <div class="card-header bg-light py-2 px-3 border-bottom d-flex justify-content-between align-items-center">
              <span class="fw-bold text-dark small"><i class="ti tabler-chart-bar me-1"></i>สรุปผลตัวชี้วัดรายไตรมาส
                (Quarterly Performance Tracking)</span>
              <span class="badge bg-white text-secondary border small font-monospace">Year 2026</span>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered mb-0 align-middle">
                <thead class="table-light">
                  <tr>
                    <th>ตัวชี้วัด (KPI Metrics)</th>
                    <th style="width: 120px;" class="text-center">เป้าหมาย (Target)</th>
                    <th style="width: 120px;" class="text-center">Q1/2569</th>
                    <th style="width: 120px;" class="text-center">Q2/2569</th>
                    <th style="width: 120px;" class="text-center">Q3/2569</th>
                    <th style="width: 140px;" class="text-center">สถานะภาพรวม</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="fw-semibold">1. อัตราการดำเนินงานคำขอ DAR สำเร็จตาม SLA</td>
                    <td class="text-center text-muted">&ge; 90%</td>
                    <td class="text-center fw-bold text-success">94.2%</td>
                    <td class="text-center fw-bold text-success">96.8%</td>
                    <td class="text-center fw-bold text-success">95.5%</td>
                    <td class="text-center"><span class="badge px-2.5 py-1"
                        style="background-color: #16a34a !important; color: #ffffff !important; font-weight: 600;">ผ่านเกณฑ์</span>
                    </td>
                  </tr>
                  <tr>
                    <td class="fw-semibold">2. การลงนามรับทราบเอกสารฉบับปรับปรุงใหม่ภายใน 7 วัน</td>
                    <td class="text-center text-muted">&ge; 95%</td>
                    <td class="text-center fw-bold text-success">98.5%</td>
                    <td class="text-center fw-bold text-success">99.1%</td>
                    <td class="text-center fw-bold text-success">98.8%</td>
                    <td class="text-center"><span class="badge px-2.5 py-1"
                        style="background-color: #16a34a !important; color: #ffffff !important; font-weight: 600;">ผ่านเกณฑ์</span>
                    </td>
                  </tr>
                  <tr>
                    <td class="fw-semibold">3. ร้อยละความครบถ้วนสมบูรณ์ของ Master List เอกสารควบคุม</td>
                    <td class="text-center text-muted">100%</td>
                    <td class="text-center fw-bold text-primary">100%</td>
                    <td class="text-center fw-bold text-primary">100%</td>
                    <td class="text-center fw-bold text-primary">100%</td>
                    <td class="text-center"><span class="badge px-2.5 py-1"
                        style="background-color: #0284c7 !important; color: #ffffff !important; font-weight: 600;">สมบูรณ์</span>
                    </td>
                  </tr>
                  <tr>
                    <td class="fw-semibold">4. อัตราการเปลี่ยนผ่านเป็นเอกสารดิจิทัลไร้กระดาษ (Paperless Rate)</td>
                    <td class="text-center text-muted">&ge; 80%</td>
                    <td class="text-center fw-bold text-success">85.0%</td>
                    <td class="text-center fw-bold text-success">89.4%</td>
                    <td class="text-center fw-bold text-success">92.0%</td>
                    <td class="text-center"><span class="badge px-2.5 py-1"
                        style="background-color: #16a34a !important; color: #ffffff !important; font-weight: 600;">เกินเป้าหมาย</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="p-3 bg-light rounded-3 border d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <i class="ti tabler-dashboard fs-4" style="color: #052659;"></i>
              <span class="small text-muted">สามารถดูสถิติภาพรวม กราฟวิเคราะห์แนวโน้ม
                และรายงานการตรวจประเมินฉบับเต็มได้ที่หน้าระบบ KPI หรือ Dashboard</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <a href="{{ route('front-kpi') }}" class="btn btn-sm btn-warning text-dark fw-bold px-3">
                <i class="ti tabler-chart-arrows me-1"></i>ดูรายงาน KPI ฉบับเต็ม (Full Page)
              </a>
              <a href="{{ url('/dashboard') }}" class="btn btn-sm text-white px-3"
                style="background-color: #052659;">
                <i class="ti tabler-external-link me-1"></i>ดู Dashboard สถิติเชิงลึก
              </a>
            </div>
          </div>

        </div>
        <div class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top">
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="kmuttContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header text-white" style="background: linear-gradient(135deg, #112A46 0%, #052659 100%);">
          <h5 class="modal-title fw-bold text-white d-flex align-items-center">
            <i class="ti tabler-headset me-2"></i>
            ฝ่ายควบคุมเอกสารสารสนเทศ (DCC)
          </h5>
        </div>
        <div class="modal-body p-4">
          <p class="text-muted small mb-3">
            อาคารบริหาร ชั้น 2 แผนก Quality Assurance (DCC)<br>
            ยินดีให้คำปรึกษาการร่าง Procedure, Work Instruction และแบบฟอร์มคำขอ DAR
          </p>
          <ul class="list-unstyled mb-0 small text-secondary">
            <li class="mb-2"><i class="ti tabler-phone text-danger me-2"></i>เบอร์โทรภายใน: <strong>ต่อ 1102,
                1105</strong></li>
            <li class="mb-2"><i class="ti tabler-mail text-danger me-2"></i>อีเมล:
              <strong>dcc@company.internal</strong>
            </li>
            <li><i class="ti tabler-clock text-danger me-2"></i>เวลาทำการ: จันทร์ - ศุกร์ 08:00 - 17:00 น.</li>
          </ul>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ========================================================
                                                               MODALS FOR SECTION 3 (ANNOUNCEMENTS) & SECTION 4 (PROCEDURES)
                                                               ======================================================== -->

  <!-- Modal 1: ขั้นตอนการออกเอกสาร (CAR - Corrective Action Request) -->
  <div class="modal fade" id="procedureModalCAR" tabindex="-1" aria-labelledby="procedureModalCARLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-file-check fs-3 text-warning"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="procedureModalCARLabel">
                ขั้นตอนการออกเอกสาร Corrective Action Request (CAR)
              </h5>
              <small class="text-white-50">ระเบียบปฏิบัติการจัดการสิ่งที่ไม่เป็นไปตามข้อกำหนดและการปฏิบัติการแก้ไข (ISO
                9001:2015 ข้อ 10.2)</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 bg-white">
          <div
            class="alert alert-primary bg-primary bg-opacity-10 border-primary border-opacity-25 rounded-3 p-3 mb-4 d-flex align-items-center gap-3">
            <i class="ti tabler-info-circle text-primary fs-3 flex-shrink-0"></i>
            <div class="small">
              <strong>วัตถุประสงค์:</strong> เพื่อกำหนดแนวทางปฏิบัติเมื่อพบข้อบกพร่อง ความผิดพลาดในกระบวนการผลิต
              การตรวจประเมินภายใน หรือข้อร้องเรียน เพื่อวิเคราะห์หาสาเหตุที่แท้จริงและป้องกันไม่ให้เกิดซ้ำ
            </div>
          </div>

          <div class="timeline-procedure">
            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge bg-primary text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">1</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">1. ตรวจพบข้อบกพร่อง (Finding Non-Conformity)</h6>
                <p class="text-muted small mb-0">พบปัญหาจาก Internal Audit, ลูกค้า
                  หรือกระบวนการผลิตที่ผิดพลาดเกินเกณฑ์มาตรฐานที่ยอมรับได้</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge bg-primary text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">2</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">2. ออกใบแจ้ง CAR (Issue CAR Form QA-CAR-01)</h6>
                <p class="text-muted small mb-0">เจ้าหน้าที่ QA / ผู้ตรวจประเมิน จัดทำใบ CAR
                  พร้อมระบุระดับความรุนแรงและส่งให้หน่วยงานที่รับผิดชอบ</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge bg-primary text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">3</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">3. วิเคราะห์หาสาเหตุที่แท้จริง (Root Cause Analysis)</h6>
                <p class="text-muted small mb-0">หน่วยงานที่รับผิดชอบวิเคราะห์สาเหตุด้วยเทคนิค 5-Why Analysis หรือ
                  Fishbone Diagram</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge bg-primary text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">4</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">4. กำหนดมาตรการแก้ไขและป้องกัน (Corrective Action Plan)</h6>
                <p class="text-muted small mb-0">กำหนดผู้รับผิดชอบ กำหนดวันแล้วเสร็จ (ภายใน 15 วันทำการ) และส่งคืนแผนให้
                  QA พิจารณา</p>
              </div>
            </div>

            <div class="d-flex gap-3">
              <span
                class="badge bg-success text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">5</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">5. ติดตามประสิทธิผลและปิด CAR (Verification & Closure)</h6>
                <p class="text-muted small mb-0">QA ติดตามผลหลังดำเนินการ 30 วัน หากไม่พบปัญหาซ้ำจึงลงนามปิดใบ CAR
                  อย่างเป็นทางการ</p>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top">
          <a href="{{ url('/document-center/all?type=PR') }}" class="btn btn-primary px-3">
            <i class="ti tabler-file-download me-1"></i>ดูแบบฟอร์ม CAR & ระเบียบปฏิบัติ
          </a>
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2: ขั้นตอนการแจ้งปัญหา (Customer Complaint) -->
  <div class="modal fade" id="procedureModalCC" tabindex="-1" aria-labelledby="procedureModalCCLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-message-report fs-3 text-warning"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="procedureModalCCLabel">
                ขั้นตอนการแจ้งปัญหาและจัดการ Customer Complaint
              </h5>
              <small class="text-white-50">แนวทางการรับเรื่องและแก้ไขข้อร้องเรียนจากลูกค้าเพื่อความพึงพอใจสูงสุด</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 bg-white">
          <div
            class="alert alert-info bg-info bg-opacity-10 border-info border-opacity-25 rounded-3 p-3 mb-4 d-flex align-items-center gap-3">
            <i class="ti tabler-shield-check text-info fs-3 flex-shrink-0"></i>
            <div class="small">
              <strong>เป้าหมายการบริการ:</strong> รับแจ้งและตอบสนองข้อร้องเรียนเบื้องต้น (Initial Response) ภายใน
              <strong>24 ชั่วโมง</strong> และจัดส่งรายงาน 8D Report ฉบับสมบูรณ์ภายใน <strong>7-14 วันทำการ</strong>
            </div>
          </div>

          <div class="timeline-procedure">
            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="background-color: #0f766e; width: 36px; height: 36px; font-size: 1rem;">1</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">1. รับเรื่องร้องเรียน (Receive & Log Complaint)</h6>
                <p class="text-muted small mb-0">ฝ่ายขาย / บริการลูกค้า รับข้อมูลปัญหาและบันทึกลงระบบทันที พร้อมแจ้ง QA
                  ภายใน 24 ชม.</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="background-color: #0f766e; width: 36px; height: 36px; font-size: 1rem;">2</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">2. มาตรการกักกันสินค้าเร่งด่วน (Immediate Containment Action)</h6>
                <p class="text-muted small mb-0">ตรวจสอบสต็อกสินค้า ล็อตการผลิตที่เกี่ยวข้อง
                  และระงับการจัดส่งสินค้าที่ต้องสงสัยทันที</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="background-color: #0f766e; width: 36px; height: 36px; font-size: 1rem;">3</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">3. สอบสวนหาสาเหตุด้วย 8D Report (8D Investigation)</h6>
                <p class="text-muted small mb-0">ทีม Cross-Functional (QA, R&D, Production) ร่วมกันหาสาเหตุที่รากเหง้า
                  (Root Cause)</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="background-color: #0f766e; width: 36px; height: 36px; font-size: 1rem;">4</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">4. ส่งมอบแนวทางแก้ไขแก่ลูกค้า (Customer Action Plan)</h6>
                <p class="text-muted small mb-0">ส่งรายงานชี้แจงสาเหตุ มาตรการแก้ไข และการเปลี่ยนทดแทนสินค้าให้แก่ลูกค้า
                </p>
              </div>
            </div>

            <div class="d-flex gap-3">
              <span
                class="badge bg-success text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">5</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">5. ติดตามประสิทธิผลความพึงพอใจ (Sign-off & Closure)</h6>
                <p class="text-muted small mb-0">สอบถามผลตอบรับจากลูกค้าในรอบ 30 วัน และลงนามปิดเรื่องร้องเรียน</p>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top">
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 3: ขั้นตอนการขึ้นทะเบียน (เครื่องมือวัด - Calibration) -->
  <div class="modal fade" id="procedureModalCalibration" tabindex="-1" aria-labelledby="procedureModalCalibLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #0284c7 0%, #1e40af 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-gauge fs-3 text-warning"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="procedureModalCalibLabel">
                ขั้นตอนการขึ้นทะเบียนเครื่องมือวัด (Calibration Measuring)
              </h5>
              <small class="text-white-50">ระบบควบคุมและสอบเทียบเครื่องมือวัดตามข้อกำหนด ISO 9001:2026 ข้อ 7.1.5</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 bg-white">
          <div
            class="alert alert-primary bg-primary bg-opacity-10 border-primary border-opacity-25 rounded-3 p-3 mb-4 d-flex align-items-center gap-3">
            <i class="ti tabler-adjustments-alt text-primary fs-3 flex-shrink-0"></i>
            <div class="small">
              เครื่องมือวัดทุกชิ้นที่ใช้ในกระบวนการผลิตและควบคุมคุณภาพ ต้องได้รับการขึ้นทะเบียน ติดรหัสกำกับ
              และผ่านการสอบเทียบตามรอบความถี่ที่กำหนดก่อนนำไปใช้งาน
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <div class="card border border-light-subtle p-3 h-100 bg-light bg-opacity-25">
                <span class="badge bg-primary mb-2 w-auto align-self-start">ขั้นตอนที่ 1 - 2</span>
                <h6 class="fw-bold text-dark mb-1">1. จัดหา & กำหนดรหัส Tool ID</h6>
                <p class="text-muted small mb-0">ส่งมอบเครื่องมือวัดใหม่ให้เจ้าหน้าที่สอบเทียบเพื่อกำหนดรหัสประจำเครื่อง
                  ติดสติกเกอร์รหัส และบันทึกรายละเอียดสเปก</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card border border-light-subtle p-3 h-100 bg-light bg-opacity-25">
                <span class="badge bg-primary mb-2 w-auto align-self-start">ขั้นตอนที่ 3 - 4</span>
                <h6 class="fw-bold text-dark mb-1">2. จัดทำ Master Plan & สอบเทียบ</h6>
                <p class="text-muted small mb-0">กำหนดรอบความถี่การสอบเทียบ (เช่น ทุก 6 เดือน หรือ 1 ปี)
                  และส่งสอบเทียบกับห้องปฏิบัติการที่ได้รับการรับรอง ISO/IEC 17025</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card border border-light-subtle p-3 h-100 bg-light bg-opacity-25">
                <span class="badge bg-success mb-2 w-auto align-self-start">ขั้นตอนที่ 5</span>
                <h6 class="fw-bold text-dark mb-1">3. ติดป้ายรับรอง Calibration Pass</h6>
                <p class="text-muted small mb-0">เมื่อผลสอบเทียบอยู่ในเกณฑ์ยอมรับ ให้ติดสติกเกอร์ Calibrated
                  พร้อมระบุวันที่สอบเทียบครั้งถัดไป</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card border border-light-subtle p-3 h-100 bg-light bg-opacity-25">
                <span class="badge bg-dark mb-2 w-auto align-self-start">ระบบสารสนเทศ</span>
                <h6 class="fw-bold text-dark mb-1">4. ควบคุมผ่าน Intranet Dashboard</h6>
                <p class="text-muted small mb-0">ติดตามสถานะเครื่องมือวัด แจ้งเตือนก่อนหมดอายุล่วงหน้า 30 วัน ผ่านระบบ
                  Calibration Dashboard</p>
              </div>
            </div>
          </div>
        </div>
        <div
          class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top d-flex justify-content-between align-items-center">
          <button type="button" class="btn btn-warning text-dark px-3 fw-bold shadow-sm" data-bs-dismiss="modal"
            onclick="openFrontRegisterModal()">
            <i class="ti tabler-plus me-1"></i> ยื่นขอขึ้นทะเบียนเครื่องมือใหม่ (QF-QA-02)
          </button>
          <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/calibration/dashboard') }}" class="btn btn-primary px-3">
              <i class="ti tabler-gauge me-1"></i> ไปที่ Calibration Dashboard
            </a>
            <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 4: ขั้นตอนการขึ้นทะเบียน (เอกสาร - DCC) -->
  <div class="modal fade" id="procedureModalDoc" tabindex="-1" aria-labelledby="procedureModalDocLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="modal-header px-4 py-3 text-white"
          style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
          <div class="d-flex align-items-center gap-2">
            <i class="ti tabler-file-certificate fs-3 text-warning"></i>
            <div>
              <h5 class="modal-title fw-bold text-white mb-0" id="procedureModalDocLabel">
                ขั้นตอนการขึ้นทะเบียนเอกสารสารสนเทศ (Document Action Request)
              </h5>
              <small class="text-white-50">ระเบียบปฏิบัติการควบคุมเอกสาร (DC-PR-001) ตามมาตรฐาน ISO 9001:2026 ข้อ
                7.5</small>
            </div>
          </div>
        </div>
        <div class="modal-body p-4 bg-white">
          <div
            class="alert alert-secondary bg-secondary bg-opacity-10 border-secondary border-opacity-25 rounded-3 p-3 mb-4 d-flex align-items-center gap-3">
            <i class="ti tabler-files text-dark fs-3 flex-shrink-0"></i>
            <div class="small text-dark">
              ครอบคลุมเอกสารทุกระดับ: <strong>QM</strong> (คู่มือคุณภาพ), <strong>QP</strong> (ระเบียบปฏิบัติงาน),
              <strong>WI</strong> (วิธีปฏิบัติงาน), <strong>QF</strong> (แบบฟอร์มบันทึก) และเอกสารภายนอก
            </div>
          </div>

          <div class="timeline-procedure">
            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge bg-secondary text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">1</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">1. ยื่นคำขอ DAR (Create DAR Request)</h6>
                <p class="text-muted small mb-0">ผู้ร้องขอกรอกแบบฟอร์มคำขอขึ้นทะเบียน / แก้ไข / ขอยกเลิก
                  พร้อมแนบร่างเอกสารไฟล์ Word/Excel</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge bg-secondary text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">2</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">2. DCC ตรวจสอบรูปแบบและรหัสเอกสาร (DCC Format Check)</h6>
                <p class="text-muted small mb-0">DCC ตรวจสอบโครงสร้าง รหัสเอกสาร การจัดวางหัวกระดาษ และประวัติการแก้ไข
                </p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-light-subtle">
              <span
                class="badge bg-secondary text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">3</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">3. ทบทวนและอนุมัติ (Review & Approval)</h6>
                <p class="text-muted small mb-0">ส่งให้ผู้มีอำนาจตาม Authority Matrix
                  พิจารณาทบทวนและลงนามอนุมัติผ่านระบบอิเล็กทรอนิกส์</p>
              </div>
            </div>

            <div class="d-flex gap-3">
              <span
                class="badge bg-success text-white rounded-pill px-3 py-2 flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; font-size: 1rem;">4</span>
              <div>
                <h6 class="fw-bold text-dark mb-1">4. ประกาศบังคับใช้และแจกจ่ายออนไลน์ (Distribution & Effectivity)</h6>
                <p class="text-muted small mb-0">DCC ประทับตรารับรอง ประกาศสถานะ Effective
                  และส่งการแจ้งเตือนแจกจ่ายไปยังผู้ถือครองเอกสาร</p>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3 bg-light bg-opacity-50 border-top">
          <a href="{{ route('front-registered-documents') }}" class="btn btn-dark px-3">
            <i class="ti tabler-list-check me-1"></i>ดูทะเบียนเอกสาร Master List
          </a>
          <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Announcement Modals for Section 3 -->
  <div class="modal fade" id="announcementModalExecutive" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header text-white" style="background: linear-gradient(135deg, #02234e 0%, #0369a1 100%);">
          <h5 class="modal-title fw-bold text-white d-flex align-items-center">
            <i class="ti tabler-speakerphone me-2 text-warning"></i>
            ประกาศผู้ดำรงตำแหน่ง และโครงสร้างอำนาจหน้าที่
          </h5>
        </div>
        <div class="modal-body p-4">
          <div class="badge bg-label-primary mb-2">เลขที่ประกาศ: KW-ANN-2026/001</div>
          <h6 class="fw-bold text-dark mb-2">การแต่งตั้งโครงสร้างคณะกรรมการคุณภาพและผู้รับผิดชอบงานระบบ ประจำปี 2569
          </h6>
          <p class="text-muted small mb-3">
            เพื่อให้การบริหารจัดการระบบคุณภาพ ISO 9001:2026 และ IATF 16949 เป็นไปด้วยความเรียบร้อยและมีประสิทธิภาพ
            บริษัทจึงขอประกาศแต่งตั้งคณะกรรมการบริหารระบบคุณภาพ (Quality Management Committee)
            และทีมผู้ตรวจติดตามคุณภาพภายใน (Internal Auditors) ชุดประจำปี 2569
          </p>
          <ul class="list-group list-group-flush small mb-3">
            <li class="list-group-item px-0 d-flex justify-content-between">
              <span class="text-muted">วันที่มีผลบังคับใช้:</span>
              <strong class="text-dark">1 มกราคม 2569 เป็นต้นไป</strong>
            </li>
            <li class="list-group-item px-0 d-flex justify-content-between">
              <span class="text-muted">หน่วยงานที่ออกประกาศ:</span>
              <strong class="text-dark">สำนักประธานเจ้าหน้าที่บริหาร & DCC</strong>
            </li>
          </ul>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="announcementModalQuality" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header text-white" style="background: linear-gradient(135deg, #02234e 0%, #0369a1 100%);">
          <h5 class="modal-title fw-bold text-white d-flex align-items-center">
            <i class="ti tabler-target me-2 text-warning"></i>
            ประกาศเป้าหมายคุณภาพและวัตถุประสงค์ (KPI 2026)
          </h5>
        </div>
        <div class="modal-body p-4">
          <div class="badge bg-label-success mb-2">Quality Objectives 2026</div>
          <h6 class="fw-bold text-dark mb-2">เป้าหมายด้านคุณภาพประจำปีสำหรับทุกฝ่ายงาน</h6>
          <div class="list-group list-group-flush small">
            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <span>ความพึงพอใจของลูกค้า (Customer Satisfaction):</span>
              <span class="badge bg-success">&ge; 92%</span>
            </div>
            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <span>การส่งมอบสินค้าตรงเวลา (On-Time Delivery):</span>
              <span class="badge bg-success">&ge; 98.5%</span>
            </div>
            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <span>อัตราของเสียในกระบวนการผลิต (Scrap Rate):</span>
              <span class="badge bg-warning text-dark">&le; 0.45%</span>
            </div>
            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <span>การปิดข้อบกพร่อง CAR ภายในเวลาที่กำหนด:</span>
              <span class="badge bg-info">100%</span>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="announcementModalIATF" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header text-white" style="background: linear-gradient(135deg, #02234e 0%, #0369a1 100%);">
          <h5 class="modal-title fw-bold text-white d-flex align-items-center">
            <i class="ti tabler-certificate me-2 text-warning"></i>
            ประกาศคณะทำงานยกระดับมาตรฐาน IATF 16949
          </h5>
        </div>
        <div class="modal-body p-4">
          <div class="badge bg-label-info mb-2">Automotive Quality Standard</div>
          <h6 class="fw-bold text-dark mb-2">เตรียมความพร้อมการรับรองมาตรฐานสากลอุตสาหกรรมยานยนต์</h6>
          <p class="text-muted small mb-0">
            ประกาศนโยบายและการเตรียมความพร้อมของสายการผลิตสำหรับการตรวจประเมินรับรองมาตรฐานระบบบริหารคุณภาพอุตสาหกรรมยานยนต์
            IATF 16949:2016 โดยกำหนดให้ทุกหน่วยงานปฏิบัติตาม Core Tools (APQP, FMEA, MSA, SPC, PPAP) อย่างเคร่งครัด
          </p>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="announcementModalPaperless" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header text-white" style="background: linear-gradient(135deg, #02234e 0%, #0369a1 100%);">
          <h5 class="modal-title fw-bold text-white d-flex align-items-center">
            <i class="ti tabler-leaf me-2 text-success"></i>
            ประกาศนโยบายการทำงานแบบไร้กระดาษ (Paperless)
          </h5>
        </div>
        <div class="modal-body p-4">
          <div class="badge bg-label-success mb-2">Paperless Intranet Transition</div>
          <h6 class="fw-bold text-dark mb-2">แนวทางการใช้งานเอกสารสารสนเทศผ่านระบบดิจิทัล 100%</h6>
          <p class="text-muted small mb-0">
            ขอความร่วมมือพนักงานทุกท่านในการเรียกดูเอกสาร Procedure, Work Instruction และแบบฟอร์มต่างๆ ผ่านระบบเว็บ
            Intranet DCC Online แทนการพิมพ์เป็นเอกสารกระดาษ เพื่อความถูกต้องของฉบับล่าสุดและการอนุรักษ์สิ่งแวดล้อม
          </p>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="announcementModalHSE" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-3">
        <div class="modal-header text-white" style="background: linear-gradient(135deg, #02234e 0%, #0369a1 100%);">
          <h5 class="modal-title fw-bold text-white d-flex align-items-center">
            <i class="ti tabler-heart-rate-monitor me-2 text-danger"></i>
            ประกาศนโยบายความปลอดภัย อาชีวอนามัย และสิ่งแวดล้อม
          </h5>
        </div>
        <div class="modal-body p-4">
          <div class="badge bg-label-danger mb-2">HSE Policy (ISO 14001 & ISO 45001)</div>
          <h6 class="fw-bold text-dark mb-2">ความปลอดภัยและสุขอนามัยในการทำงานคือความสำคัญสูงสุด</h6>
          <p class="text-muted small mb-0">
            พนักงานทุกคนต้องสวมใส่อุปกรณ์คุ้มครองความปลอดภัยส่วนบุคคล (PPE) ในเขตพื้นที่การผลิตและคลังสินค้า
            พร้อมรายงานอุบัติการณ์และความเสี่ยง (Near Miss) ต่อคณะกรรมการ จป. โดยทันที
          </p>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิดหน้าต่าง</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Front-end Calibration Modals for Repair, Cancellation and Registration Requests --}}
  @include('content.calibration.partials.modal-repair-request')
  @include('content.calibration.partials.modal-cancellation-request')
  @include('content.calibration.partials.modal-register-qf-qa-02')

@endsection

@section('page-script')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const tabs = document.querySelectorAll('.kmutt-audience-tab');
      tabs.forEach(tab => {
        tab.addEventListener('click', function() {
          tabs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
        });
      });

      // รองรับการสแกน QR Code จากสติกเกอร์ติดเครื่องมือวัด (Scan-to-Repair / Action)
      const urlParams = new URLSearchParams(window.location.search);
      const scanId = urlParams.get('scan') || urlParams.get('equipment_id');
      const action = urlParams.get('action') || (urlParams.has('scan') ? 'repair' : null);

      if (scanId) {
        setTimeout(function() {
          if (action === 'cancel') {
            const canInput = document.getElementById('cancel_equipment_id');
            if (canInput) {
              canInput.value = scanId;
              if (typeof autoFillCancelEquipmentInfo === 'function') autoFillCancelEquipmentInfo(scanId);
            }
            openFrontCancelModal();
          } else {
            const repInput = document.getElementById('repair_equipment_id');
            if (repInput) {
              repInput.value = scanId;
              if (typeof autoFillEquipmentInfo === 'function') autoFillEquipmentInfo(scanId);
            }
            openFrontRepairModal();
          }
        }, 400);
      }
    });

    let regPdfState = {
      doc: null,
      pdfDoc: null,
      currentPage: 1,
      totalPages: 1,
      renderTask: null,
      renderToken: 0
    };

    function escapePdfHtml(str) {
      if (!str) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function updatePdfToolbarState() {
      const curEl = document.getElementById('pdf-current-page');
      const totEl = document.getElementById('pdf-total-pages');
      const prevBtn = document.getElementById('pdf-prev-btn');
      const nextBtn = document.getElementById('pdf-next-btn');

      if (curEl) curEl.textContent = regPdfState.currentPage;
      if (totEl) totEl.textContent = regPdfState.totalPages;
      if (prevBtn) prevBtn.disabled = regPdfState.currentPage <= 1;
      if (nextBtn) nextBtn.disabled = regPdfState.currentPage >= regPdfState.totalPages;
    }

    function renderControlledPdfSheet(doc, pageNum, totalPages) {
      const sheet = document.getElementById('reg-pdf-sheet');
      const canvas = document.getElementById('reg-pdf-canvas');
      const imageEl = document.getElementById('reg-pdf-image');
      const iframe = document.getElementById('reg-pdf-iframe');
      if (canvas) canvas.classList.add('d-none');
      if (imageEl) imageEl.classList.add('d-none');
      if (iframe) iframe.classList.add('d-none');
      if (!sheet) return;
      sheet.classList.remove('d-none');

      const code = escapePdfHtml(doc.code);
      const rev = escapePdfHtml(doc.rev);
      const title = escapePdfHtml(doc.title);
      const dept = escapePdfHtml(doc.dept);
      const author = escapePdfHtml(doc.author);
      const approver = escapePdfHtml(doc.approver || 'QMR & CEO (อนุมัติแล้ว)');
      const standard = escapePdfHtml(doc.standard || 'ISO 9001:2026');
      const effDate = escapePdfHtml(doc.effective || doc.date);
      const desc = escapePdfHtml(doc.desc || 'กำหนดขั้นตอนการปฏิบัติงานและการควบคุมคุณภาพตามมาตรฐานสากล');
      const fileName = escapePdfHtml(doc.filename);

      let bodyHtml = '';
      if (pageNum === 1) {
        bodyHtml = `
          <div class="qmes-section-title">
            1. วัตถุประสงค์ (Purpose &amp; Objective)
          </div>
          <p style="margin-bottom: 18px; color: #334155; font-size: 0.9rem; line-height: 1.7;">
            เอกสารฉบับนี้จัดทำขึ้นเพื่อกำหนดขั้นตอนการปฏิบัติงาน มาตรฐานการทำงาน และการควบคุมคุณภาพของกระบวนการ
            <strong>${title}</strong> ให้มีประสิทธิภาพ ถูกต้องตามข้อกำหนดมาตรฐานสากล ${standard} และนโยบายคุณภาพขององค์กร
          </p>

          <div class="qmes-section-title">
            2. ขอบเขตการบังคับใช้ (Scope)
          </div>
          <p style="margin-bottom: 18px; color: #334155; font-size: 0.9rem; line-height: 1.7;">
            ครอบคลุมการปฏิบัติงานในหน่วยงาน <strong>${dept}</strong> และโรงงาน <strong>All Factories (ทุกโรงงาน/สำนักงานใหญ่)</strong>
            ของ บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน) รวมทั้งบุคลากรที่เกี่ยวข้องในกระบวนการทำงานนี้ทั้งหมด
          </p>

          <div class="qmes-section-title">
            3. เหตุผลในการจัดทำ / ข้อมูลการเปลี่ยนแปลง
          </div>
          <p style="margin-bottom: 14px; color: #334155; font-size: 0.9rem; line-height: 1.7;">
            ${desc}
          </p>
          <div style="background: #f8fafc; border-left: 3px solid #13545c; padding: 10px 14px; font-size: 0.8rem; color: #475569; border-radius: 0 4px 4px 0;">
            <strong>ผู้จัดทำ:</strong> ${author} &nbsp;&middot;&nbsp; <strong>ผู้อนุมัติ:</strong> ${approver} &nbsp;&middot;&nbsp; <strong>ไฟล์ควบคุม:</strong> <span class="font-monospace">${fileName}</span>
          </div>
        `;
      } else if (pageNum === 2) {
        bodyHtml = `
          <div class="qmes-section-title">
            4. หน้าที่และความรับผิดชอบ (Responsibilities)
          </div>
          <ul style="padding-left: 20px; margin-bottom: 18px; color: #334155; font-size: 0.9rem; line-height: 1.75;">
            <li style="margin-bottom: 6px;"><strong>เจ้าของกระบวนงาน (${dept}):</strong> จัดทำ ทบทวนความถูกต้อง และปรับปรุงเนื้อหาให้ทันสมัย</li>
            <li style="margin-bottom: 6px;"><strong>หัวหน้าหน่วยงาน (Reviewer):</strong> ตรวจสอบความสอดคล้องของขั้นตอนปฏิบัติงาน</li>
            <li style="margin-bottom: 6px;"><strong>เจ้าหน้าที่ควบคุมเอกสาร (DCC):</strong> ควบคุมรหัส ${code} และจัดเก็บสำเนาควบคุม</li>
            <li><strong>QMR / ผู้บริหารสูงสุด (Approver):</strong> พิจารณาอนุมัติประกาศใช้ตามระบบ ${standard}</li>
          </ul>
          <div style="background: #f8fafc; border-left: 3px solid #13545c; padding: 10px 14px; font-size: 0.82rem; color: #475569; border-radius: 0 4px 4px 0;">
            <strong>Control Note:</strong> เอกสารควบคุมฉบับนี้เป็นสมบัติของ บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน) ห้ามทำซ้ำหรือเผยแพร่โดยไม่ได้รับอนุญาต
          </div>
        `;
      } else if (pageNum === totalPages && totalPages >= 3) {
        bodyHtml = `
          <div class="qmes-section-title">
            ประวัติการแก้ไขและการอนุมัติ (Revision History)
          </div>
          <table style="width: 100%; border-collapse: collapse; font-size: 0.84rem; margin-bottom: 20px;">
            <thead>
              <tr style="background: #f8fafc; color: #0f172a;">
                <th style="border: 1px solid #cbd5e1; padding: 8px; text-align: center;">Rev.</th>
                <th style="border: 1px solid #cbd5e1; padding: 8px; text-align: center;">วันที่มีผล</th>
                <th style="border: 1px solid #cbd5e1; padding: 8px;">รายละเอียด</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="border: 1px solid #cbd5e1; padding: 8px; text-align: center; font-weight: 600;">${rev}</td>
                <td style="border: 1px solid #cbd5e1; padding: 8px; text-align: center;">${effDate}</td>
                <td style="border: 1px solid #cbd5e1; padding: 8px;">ขึ้นทะเบียนประกาศใช้ฉบับปัจจุบัน (${fileName})</td>
              </tr>
            </tbody>
          </table>
          <div style="display: flex; justify-content: space-between; gap: 16px; margin-top: 24px; text-align: center; font-size: 0.84rem; color: #475569;">
            <div style="flex: 1; border-top: 1px dashed #cbd5e1; padding-top: 8px;">
              <strong>ผู้จัดทำ</strong><br>${author}
            </div>
            <div style="flex: 1; border-top: 1px dashed #cbd5e1; padding-top: 8px;">
              <strong>ผู้อนุมัติ</strong><br>${approver}
            </div>
          </div>
        `;
      } else {
        bodyHtml = `
          <div class="qmes-section-title">
            ${pageNum + 2}. ขั้นตอนการปฏิบัติงาน (หน้า ${pageNum} / ${totalPages})
          </div>
          <p style="margin-bottom: 12px; color: #334155; font-size: 0.9rem; line-height: 1.7;">
            รายละเอียดการดำเนินงานสำหรับเอกสาร <strong>${code} (Rev.${rev})</strong> เรื่อง "${title}" ส่วนที่ ${pageNum - 1}:
          </p>
          <ol style="padding-left: 20px; margin-bottom: 16px; color: #334155; font-size: 0.88rem; line-height: 1.75;">
            <li style="margin-bottom: 6px;">ตรวจสอบความพร้อมของข้อมูล เอกสารอ้างอิง และบันทึกคุณภาพหน่วยงาน ${dept}</li>
            <li style="margin-bottom: 6px;">ดำเนินการตามข้อกำหนดมาตรฐาน ${standard} และบันทึกหลักฐานลงระบบ QMES</li>
            <li style="margin-bottom: 6px;">รายงานผลการตรวจสอบต่อหัวหน้าหน่วยงานเพื่อทวนสอบความถูกต้อง</li>
          </ol>
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 12px; font-size: 0.8rem; color: #64748b;">
            ไฟล์แนบควบคุม: <span class="font-monospace">${fileName}</span> (หน้าที่ ${pageNum})
          </div>
        `;
      }

      sheet.innerHTML = `
        <div class="pdf-a4-watermark">CONTROLLED</div>
        <table class="qmes-header-table">
          <tr>
            <td style="width: 24%; text-align: center;">
              <img src="{{ asset('assets/img/footer_logo_2x.webp') }}" alt="Kumwell" style="max-height: 36px; margin: 0 auto 4px; display: block;">
              <div style="font-size: 0.68rem; font-weight: 700; color: #b91c1c; letter-spacing: 0.4px;">Safety to Society</div>
            </td>
            <td style="width: 50%; text-align: center;">
              <div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.8px; color: #0f172a; margin-bottom: 3px;">KUMWELL CORPORATION PUBLIC CO., LTD.</div>
              <div style="font-size: 1.05rem; font-weight: 700; color: #0f172a; line-height: 1.35;">${title}</div>
              <div style="font-size: 0.78rem; color: #475569; margin-top: 3px;">ระบบบริหารคุณภาพและควบคุมเอกสาร QMES ${standard}</div>
            </td>
            <td style="width: 26%; font-size: 0.75rem; line-height: 1.65; color: #0f172a;">
              <div><strong>Doc Code:</strong> <span class="font-monospace" style="color: #6366f1; font-weight: 600;">${code}</span></div>
              <div><strong>Revision:</strong> ${rev}</div>
              <div><strong>Effective:</strong> ${effDate}</div>
              <div><strong>Page:</strong> ${pageNum} of ${totalPages}</div>
            </td>
          </tr>
        </table>
        <div style="position: relative; z-index: 1;">
          ${bodyHtml}
        </div>
      `;
    }

    async function renderPdfPageView(pageNum) {
      const stage = document.getElementById('pdf-viewer-stage');
      if (stage) stage.scrollTop = 0;

      regPdfState.currentPage = pageNum;
      updatePdfToolbarState();

      const canvas = document.getElementById('reg-pdf-canvas');
      const imageEl = document.getElementById('reg-pdf-image');
      const iframe = document.getElementById('reg-pdf-iframe');
      const sheet = document.getElementById('reg-pdf-sheet');

      const docExt = (regPdfState.doc && regPdfState.doc.fileext ? regPdfState.doc.fileext : 'pdf').toLowerCase();
      const isImageFile = ['png', 'jpg', 'jpeg', 'webp', 'gif'].includes(docExt);
      const isUploadedAttachment = regPdfState.doc && regPdfState.doc.hasuploaded === '1' && regPdfState.doc.fileurl;

      if (isUploadedAttachment && isImageFile && imageEl) {
        if (sheet) sheet.classList.add('d-none');
        if (canvas) canvas.classList.add('d-none');
        if (iframe) iframe.classList.add('d-none');
        imageEl.src = regPdfState.doc.fileurl;
        imageEl.alt = regPdfState.doc.filename || 'Attached Document';
        imageEl.classList.remove('d-none');
        return;
      }

      if (isUploadedAttachment && regPdfState.pdfDoc && canvas) {
        try {
          if (sheet) sheet.classList.add('d-none');
          if (imageEl) imageEl.classList.add('d-none');
          if (iframe) iframe.classList.add('d-none');
          canvas.classList.remove('d-none');

          const renderToken = ++regPdfState.renderToken;
          if (regPdfState.renderTask && typeof regPdfState.renderTask.cancel === 'function') {
            try {
              regPdfState.renderTask.cancel();
            } catch (e) {}
            regPdfState.renderTask = null;
          }

          const page = await regPdfState.pdfDoc.getPage(pageNum);
          if (renderToken !== regPdfState.renderToken) return;

          const containerWidth = Math.max(540, stage ? stage.clientWidth - 44 : 700);
          const unscaledViewport = page.getViewport({
            scale: 1
          });
          const outputScale = Math.max(2.5, Math.min(window.devicePixelRatio || 1, 3.5));
          const scale = (containerWidth / unscaledViewport.width) * outputScale;
          const viewport = page.getViewport({
            scale: scale
          });

          const context = canvas.getContext('2d', {
            alpha: false
          });
          canvas.height = Math.floor(viewport.height);
          canvas.width = Math.floor(viewport.width);
          context.imageSmoothingEnabled = true;
          context.imageSmoothingQuality = 'high';

          const task = page.render({
            canvasContext: context,
            viewport: viewport,
            intent: 'display'
          });
          regPdfState.renderTask = task;
          await task.promise;
          if (renderToken === regPdfState.renderToken) {
            regPdfState.renderTask = null;
          }
          return;
        } catch (err) {
          if (err && err.name === 'RenderingCancelledException') return;
          console.warn('PDF.js render error, falling back:', err);
        }
      }

      if (isUploadedAttachment && docExt === 'pdf' && iframe) {
        if (canvas) canvas.classList.add('d-none');
        if (imageEl) imageEl.classList.add('d-none');
        if (sheet) sheet.classList.add('d-none');
        iframe.classList.remove('d-none');
        iframe.src = regPdfState.doc.fileurl + '#page=' + pageNum + '&toolbar=0&view=FitH';
        return;
      }

      if (regPdfState.doc) {
        renderControlledPdfSheet(regPdfState.doc, pageNum, regPdfState.totalPages);
      }
    }

    function changePdfPage(delta) {
      const next = regPdfState.currentPage + delta;
      if (next < 1 || next > regPdfState.totalPages) return;
      renderPdfPageView(next);
    }

    async function selectRegDoc(element) {
      if (!element) return;
      document.querySelectorAll('.reg-doc-item').forEach(el => el.classList.remove('active-reg-doc'));
      element.classList.add('active-reg-doc');

      const docData = {
        id: element.getAttribute('data-id'),
        code: element.getAttribute('data-code'),
        rev: element.getAttribute('data-rev'),
        type: element.getAttribute('data-type'),
        title: element.getAttribute('data-title'),
        date: element.getAttribute('data-date'),
        effective: element.getAttribute('data-effective'),
        dept: element.getAttribute('data-dept'),
        author: element.getAttribute('data-author'),
        approver: element.getAttribute('data-approver'),
        standard: element.getAttribute('data-standard'),
        desc: element.getAttribute('data-desc'),
        status: element.getAttribute('data-status'),
        pages: Math.max(1, parseInt(element.getAttribute('data-pages') || '1', 10)),
        filename: element.getAttribute('data-filename') || (element.getAttribute('data-code') + '.pdf'),
        fileurl: element.getAttribute('data-fileurl') || '',
        fileext: (element.getAttribute('data-fileext') || 'pdf').toLowerCase(),
        hasrealpdf: element.getAttribute('data-hasrealpdf') || '0',
        hasuploaded: element.getAttribute('data-hasuploaded') || '0'
      };

      const codeEl = document.getElementById('reg-preview-code');
      const revEl = document.getElementById('reg-preview-rev');
      const typeEl = document.getElementById('reg-preview-type');
      const titleEl = document.getElementById('reg-preview-title');
      const dateEl = document.getElementById('reg-preview-date');
      const deptEl = document.getElementById('reg-preview-dept');
      const filenameEl = document.getElementById('reg-preview-filename');
      const extEl = document.getElementById('reg-preview-ext');
      const statusEl = document.getElementById('reg-preview-status');
      const linkEl = document.getElementById('reg-preview-link');
      const openPdfBtn = document.getElementById('reg-preview-open-pdf');

      const safeRev = (docData.rev && docData.rev !== '-') ? docData.rev : '00';
      if (codeEl) codeEl.textContent = docData.code;
      if (revEl) revEl.textContent = 'Rev.' + safeRev;
      if (typeEl) typeEl.textContent = docData.type;
      if (titleEl) {
        titleEl.textContent = docData.title;
        titleEl.title = docData.title;
      }
      if (dateEl) dateEl.textContent = docData.date;
      if (deptEl) deptEl.textContent = docData.dept;
      if (filenameEl) {
        filenameEl.textContent = docData.filename;
        if (filenameEl.parentElement) filenameEl.parentElement.title = docData.filename;
      }
      if (extEl) extEl.textContent = (docData.fileext || 'PDF').toUpperCase();
      if (statusEl) statusEl.innerHTML = '<i class="ti tabler-shield-check"></i><span>' + escapePdfHtml(docData
        .status || 'มีผลบังคับใช้') + '</span>';

      const detailUrl = '{{ url('/document-center/detail') }}/' + docData.id;
      if (linkEl) linkEl.href = detailUrl;
      const viewMoreBtn = document.getElementById('reg-detail-view-more-btn');
      if (viewMoreBtn) viewMoreBtn.href = detailUrl;
      if (openPdfBtn) {
        openPdfBtn.href = (docData.hasrealpdf === '1' && docData.fileurl) ? docData.fileurl : detailUrl;
      }

      // Sync data to Left Announcement Card (Matching Reference Image 2)
      const bannerTopic = document.getElementById('reg-banner-topic');
      const bannerDesc = document.getElementById('reg-banner-desc');
      const detailDate = document.getElementById('reg-detail-date');
      const detailTitle = document.getElementById('reg-detail-title');
      const detailDept = document.getElementById('reg-detail-dept');
      const detailType = document.getElementById('reg-detail-type');
      const detailCode = document.getElementById('reg-detail-code');
      const detailRev = document.getElementById('reg-detail-rev');
      const detailHighlight = document.getElementById('reg-detail-highlight');
      const detailPurpose = document.getElementById('reg-detail-purpose');
      const detailScope = document.getElementById('reg-detail-scope');
      const detailScopeDept = document.getElementById('reg-detail-scope-dept');
      const detailDesc = document.getElementById('reg-detail-desc');
      const detailFilename = document.getElementById('reg-detail-filename');
      const detailDownloadBtn = document.getElementById('reg-detail-download-btn');

      if (bannerTopic) bannerTopic.textContent = docData.title;
      if (bannerDesc) bannerDesc.textContent = docData.desc || ('จัดการเอกสารตามแผนและจัดทำบัญชีเอกสารทะเบียนเอกสาร ' +
        docData.code);
      if (detailDate) detailDate.textContent = docData.date || docData.effective;
      if (detailTitle) detailTitle.textContent = docData.title;
      if (detailDept) detailDept.textContent = docData.dept;
      if (detailType) detailType.textContent = 'เอกสารระบบคุณภาพ (' + docData.type + ')';
      if (detailCode) detailCode.textContent = docData.code;
      if (detailRev) detailRev.textContent = 'Rev.' + safeRev;
      if (detailHighlight) detailHighlight.textContent =
        'จัดการเอกสารตามแผนและจัดทำบัญชีเอกสารทะเบียนเอกสารที่ได้รับมอบหมาย เพื่อให้การควบคุมเอกสาร ' + docData.code +
        ' เป็นไปอย่างมีประสิทธิภาพ';
      if (detailPurpose) detailPurpose.innerHTML =
        'เอกสารนี้มีวัตถุประสงค์เพื่อกำหนดขั้นตอนการปฏิบัติงาน มาตรฐานการทำงาน และการควบคุมคุณภาพของกระบวนการ <strong>' +
        escapePdfHtml(docData.title) + '</strong> ให้มีประสิทธิภาพ ถูกต้องตามข้อกำหนดมาตรฐาน ' + escapePdfHtml(docData
          .standard) + ' และนโยบายคุณภาพขององค์กร';
      if (detailScope) detailScope.innerHTML =
        'ครอบคลุมการปฏิบัติตามข้อกำหนดของหน่วยงาน <strong id="reg-detail-scope-dept">' + escapePdfHtml(docData.dept) +
        '</strong> และโรงงาน <strong>All Factories (ทุกโรงงาน/สำนักงานใหญ่)</strong> สำหรับงานที่เกี่ยวข้อง';
      if (detailScopeDept) detailScopeDept.textContent = docData.dept;
      if (detailDesc) detailDesc.textContent = docData.desc ||
        'กำหนดแนวทางการปฏิบัติงานที่ชัดเจน เพื่อให้เกิดความสอดคล้องกับมาตรฐานการจัดการ (Root Cause Analysis) รวมทั้งเพื่อป้องกันการเกิดซ้ำและปรับปรุงให้ดียิ่งขึ้น';
      if (detailFilename) {
        detailFilename.textContent = docData.filename;
        detailFilename.title = docData.filename;
      }

      // Sync Real Document Viewer (Live Preview)
      let realFileUrl = docData.fileurl || '';
      if (realFileUrl) {
        if (realFileUrl.includes('trycloudflare.com') || realFileUrl.includes('localhost') || realFileUrl.includes(
            '127.0.0.1')) {
          try {
            const parsed = new URL(realFileUrl, window.location.origin);
            realFileUrl = parsed.pathname;
          } catch (e) {}
        }
      } else if (docData.filename) {
        realFileUrl = '{{ asset('assets/pdf') }}/' + docData.filename;
      }
      if (!realFileUrl) {
        realFileUrl = '{{ asset('assets/pdf/QA-PR-002-Rev03.pdf') }}';
      }

      const pdfIframe = document.getElementById('reg-detail-pdf-iframe');
      const imgContainer = document.getElementById('reg-detail-img-container');
      const imgEl = document.getElementById('reg-detail-img');
      const badgeFilename = document.getElementById('reg-detail-badge-filename');
      const openTabBtn = document.getElementById('reg-detail-open-tab-btn');
      const detailFilesize = document.getElementById('reg-detail-filesize');

      if (badgeFilename) badgeFilename.textContent = docData.filename;
      if (openTabBtn) openTabBtn.href = realFileUrl;
      if (detailFilesize) {
        const sizeBadge = element.querySelector('.badge.bg-label-danger');
        if (sizeBadge) {
          detailFilesize.textContent = sizeBadge.textContent.trim();
        }
      }

      const isImg = ['jpg', 'jpeg', 'png', 'webp', 'gif'].includes((docData.fileext || '').toLowerCase());
      if (isImg) {
        if (pdfIframe) pdfIframe.classList.add('d-none');
        if (imgContainer) {
          imgContainer.classList.remove('d-none');
          if (imgEl) imgEl.src = realFileUrl;
        }
      } else {
        if (imgContainer) imgContainer.classList.add('d-none');
        if (pdfIframe) {
          pdfIframe.classList.remove('d-none');
          pdfIframe.src = realFileUrl + '#toolbar=1&navpanes=0';
        }
      }

      if (detailDownloadBtn) {
        detailDownloadBtn.href = realFileUrl;
        detailDownloadBtn.setAttribute('download', docData.filename);
      }

      // Sync Acknowledge button state based on selected document
      const ackBtn = document.querySelector('.btn-announcement-ack');
      if (ackBtn) {
        const isDocAck = localStorage.getItem('doc_ack_' + docData.code) === 'acknowledged';
        if (isDocAck) {
          ackBtn.innerHTML = '<i class="ti tabler-circle-check fs-5"></i><span>{{ __('รับทราบประกาศแล้ว') }}</span>';
          ackBtn.style.background = '#15803d';
        } else {
          ackBtn.innerHTML =
            '<i class="ti tabler-circle-check fs-5"></i><span>{{ __('ยืนยันรับทราบประกาศ') }}</span>';
          ackBtn.style.background = '#1d3884';
        }
      }

      regPdfState.doc = docData;
      regPdfState.pdfDoc = null;
      regPdfState.currentPage = 1;
      regPdfState.totalPages = docData.pages;

      if (docData.hasuploaded === '1' && docData.fileurl && docData.fileext === 'pdf' && typeof pdfjsLib !==
        'undefined') {
        try {
          if (pdfjsLib.GlobalWorkerOptions && !pdfjsLib.GlobalWorkerOptions.workerSrc) {
            pdfjsLib.GlobalWorkerOptions.workerSrc =
              'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
          }
          const loadedPdf = await pdfjsLib.getDocument({
            url: docData.fileurl,
            cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/cmaps/',
            cMapPacked: true
          }).promise;
          regPdfState.pdfDoc = loadedPdf;
          regPdfState.totalPages = loadedPdf.numPages;
        } catch (err) {
          console.warn('Could not load PDF via PDF.js, using fallback view:', err);
          regPdfState.pdfDoc = null;
        }
      }

      renderPdfPageView(1);
    }

    function handleAnnouncementAck(btn) {
      if (!btn) return;
      const docCode = (regPdfState.doc && regPdfState.doc.code) ? regPdfState.doc.code : '';
      const docId = (regPdfState.doc && regPdfState.doc.id) ? regPdfState.doc.id : '';

      // ตรวจสอบสถานะการรับทราบจาก Local Storage หรือ Session
      const ackKey = 'doc_ack_' + (docCode || docId);
      const isAlreadyAck = localStorage.getItem(ackKey) === 'acknowledged';

      if (!isAlreadyAck) {
        // หากผู้มีสิทธิ์อีเมลยังไม่กดรับทราบประกาศ -> พาไปยังหน้า document-distribution แท็บ 'เอกสารที่ฉันต้องรับทราบ' (my-pending)
        const targetUrl = "{{ route('front-document-distribution', ['tab' => 'my-pending']) }}" +
          (docCode ? ('&search=' + encodeURIComponent(docCode)) : '');
        window.location.href = targetUrl;
        return;
      }

      // หากกดยืนยันรับทราบแล้ว
      alert('คุณได้รับทราบประกาศสำหรับเอกสาร ' + (docCode || 'นี้') + ' เรียบร้อยแล้ว');
    }

    function acknowledgeAnnouncement(btn) {
      handleAnnouncementAck(btn);
    }

    function submitQmsQuiz() {
      const q1 = document.querySelector('input[name="q1"]:checked');
      const q2 = document.querySelector('input[name="q2"]:checked');
      const q3 = document.querySelector('input[name="q3"]:checked');

      if (!q1 || !q2 || !q3) {
        alert('กรุณาตอบคำถามให้ครบทุกข้อก่อนส่งคำตอบครับ');
        return;
      }

      let score = 0;
      if (q1.value === 'correct') score++;
      if (q2.value === 'correct') score++;
      if (q3.value === 'correct') score++;

      const resultBox = document.getElementById('quizResultBox');
      const scoreText = document.getElementById('quizScoreText');
      resultBox.classList.remove('d-none', 'alert-success', 'alert-warning', 'alert-danger');

      if (score === 3) {
        resultBox.classList.add('alert-success');
        scoreText.innerHTML =
          '<i class="ti tabler-trophy text-warning me-1"></i> ยอดเยี่ยมมาก! คุณได้คะแนนเต็ม 3 / 3 คะแนน';
      } else if (score >= 2) {
        resultBox.classList.add('alert-warning');
        scoreText.innerHTML = '<i class="ti tabler-circle-check text-success me-1"></i> ผ่านเกณฑ์! คุณได้ ' + score +
          ' / 3 คะแนน';
      } else {
        resultBox.classList.add('alert-danger');
        scoreText.innerHTML = '<i class="ti tabler-alert-circle text-danger me-1"></i> ยังไม่ผ่านเกณฑ์ ได้ ' + score +
          ' / 3 คะแนน (โปรดทบทวนและทำใหม่อีกครั้ง)';
      }
    }

    function resetQmsQuiz() {
      document.getElementById('qmsQuizForm').reset();
      document.getElementById('quizResultBox').classList.add('d-none');
    }

    function syncLoggedInUserToModals() {
      const topNameEl = document.querySelector('.kmutt-user-dropdown-menu .fw-bold') || document.querySelector(
        '.kmutt-utility-nav [data-bs-toggle="dropdown"] span');
      const loggedName = topNameEl ? topNameEl.textContent.trim() : '';
      if (loggedName) {
        const rep = document.getElementById('repair_requested_by');
        if (rep && !rep.value) rep.value = loggedName;
        const can = document.getElementById('cancel_requested_by');
        if (can && !can.value) can.value = loggedName;
        const reg = document.getElementById('reg_requested_by');
        if (reg && !reg.value) reg.value = loggedName;
      }
    }

    const IS_USER_LOGGED_IN = @json(auth()->check() || session()->has('user_name') || session()->has('emp_code'));

    function checkAuthOrPromptLogin(actionTitle) {
      if (!IS_USER_LOGGED_IN) {
        window.location.href = "{{ route('login') }}";
        return false;
      }
      return true;
    }

    function openFrontRepairModal() {
      syncLoggedInUserToModals();
      const el = document.getElementById('modalFrontRepairRequest');
      if (el) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          const modal = bootstrap.Modal.getOrCreateInstance(el);
          modal.show();
        } else if (window.$ && typeof $.fn.modal !== 'undefined') {
          $('#modalFrontRepairRequest').modal('show');
        }
      }
    }

    function openFrontCancelModal() {
      syncLoggedInUserToModals();
      const el = document.getElementById('modalFrontCancellationRequest');
      if (el) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          const modal = bootstrap.Modal.getOrCreateInstance(el);
          modal.show();
        } else if (window.$ && typeof $.fn.modal !== 'undefined') {
          $('#modalFrontCancellationRequest').modal('show');
        }
      }
    }

    function openFrontRegisterModal() {
      syncLoggedInUserToModals();
      const el = document.getElementById('registerToolModal');
      if (el) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          const modal = bootstrap.Modal.getOrCreateInstance(el);
          modal.show();
        } else if (window.$ && typeof $.fn.modal !== 'undefined') {
          $('#registerToolModal').modal('show');
        }
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const repEl = document.getElementById('modalFrontRepairRequest');
      if (repEl) repEl.addEventListener('show.bs.modal', syncLoggedInUserToModals);
      const canEl = document.getElementById('modalFrontCancellationRequest');
      if (canEl) canEl.addEventListener('show.bs.modal', syncLoggedInUserToModals);
      const regEl = document.getElementById('registerToolModal');
      if (regEl) regEl.addEventListener('show.bs.modal', syncLoggedInUserToModals);

      const firstRegDoc = document.querySelector('.reg-doc-item.active-reg-doc') || document.querySelector(
        '.reg-doc-item');
      if (firstRegDoc) {
        selectRegDoc(firstRegDoc);
      }
    });
  </script>
@endsection
