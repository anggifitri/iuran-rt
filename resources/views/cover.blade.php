@extends('layouts.app')

@section('title', 'NexaNest — Smart & Green Community')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Kalam:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --nx-forest: #285943;
        --nx-forest-hover: #1e4633;
        --nx-sage: #A8C9B5;
        --nx-pastel-blue: #A9C9E8;
        --nx-sky-blue: #709BC4;
        --nx-mint: #DCEBDD;
        --nx-mint-soft: #EAF4EB;
        --nx-powder: #DCEAF5;
        --nx-powder-soft: #EBF4FB;
        --nx-natural-white: #F8FAF9;
        --nx-white: #FFFFFF;
        --nx-dark-text: #0F172A;
        --nx-secondary-text: #334155;
        --nx-muted-label: #475569;
        --nx-border: #E2E8F0;
        --nx-navy-card: #0F172A;
    }

    html {
        scroll-behavior: smooth;
        overflow-x: clip !important;
    }

    body {
        background: var(--nx-natural-white) !important;
        color: var(--nx-dark-text) !important;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        overflow-x: clip !important;
        margin: 0;
        padding: 0;
    }

    .nexa-dashboard-root {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100%;
        overflow: visible !important;
    }

    .nx-landing {
        min-height: 100vh;
        position: relative;
        overflow-x: clip !important;
        background: var(--nx-natural-white);
    }

    section[id] {
        scroll-margin-top: 85px;
    }

    /* 1. NAVBAR STICKY + GLASSMORPHISM */
    .nx-navbar-wrap {
        position: sticky;
        top: 0;
        z-index: 1000;
        padding: 13px 0;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        transition: background-color 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .nx-navbar-wrap.scrolled {
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        border-bottom-color: rgba(15, 23, 42, 0.1);
    }

    .nx-navbar-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .nx-navbar-wrap .nx-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        border-bottom: none !important;
        padding: 0 !important;
        margin-bottom: 0 !important;
    }

    .nx-brand-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: linear-gradient(135deg, #DCEBDD 0%, #C2DFCA 100%);
        border: 1px solid rgba(40, 89, 67, 0.16);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(40, 89, 67, 0.12);
        flex-shrink: 0;
    }

    .nx-brand-icon svg {
        width: 28px;
        height: 28px;
        display: block;
    }

    .nx-brand-name {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--nx-forest);
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin: 0;
    }

    .nx-brand-tagline {
        font-size: 0.72rem;
        font-weight: 600;
        color: #547263;
        margin: 0;
    }

    .nx-nav-pill-bar {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(168, 201, 181, 0.45);
        border-radius: 999px;
        padding: 4px 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: 0 4px 18px rgba(38, 52, 73, 0.04);
    }

    .nx-nav-item-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--nx-dark-text);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .nx-nav-item-link:hover, .nx-nav-item-link.active {
        background: var(--nx-mint-soft);
        color: var(--nx-forest);
    }

    .nx-nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .nx-btn-login {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 18px;
        border-radius: 999px;
        background: var(--nx-forest);
        color: #FFFFFF !important;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(40, 89, 67, 0.22);
    }

    .nx-btn-login:hover {
        background: var(--nx-forest-hover);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(40, 89, 67, 0.3);
    }

    /* 2. HERO SECTION */
    .nx-hero-section {
        position: relative;
        overflow: hidden;
        padding: 58px 0 136px;
        min-height: 510px;
        display: flex;
        align-items: center;
        background-color: #F1F7F3;
        background-image: linear-gradient(90deg, rgba(240, 249, 255, 0.98) 0%, rgba(240, 249, 255, 0.90) 45%, rgba(240, 249, 255, 0.34) 72%, rgba(240, 249, 255, 0) 100%), url("{{ asset('images/hero-community.jpg') }}");
        background-size: cover;
        background-position: right center;
        background-repeat: no-repeat;
    }

    .nx-hero-section > .container {
        position: relative;
        z-index: 2;
    }

    .nx-hero-wave {
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        line-height: 0;
        pointer-events: none;
        z-index: 1;
    }

    .nx-hero-wave svg {
        display: block;
        width: 100%;
        height: 68px;
    }

    .nx-hero-wave-path {
        fill: var(--nx-natural-white);
        transition: fill 0.25s ease;
    }

    /* Tagline Tulisan Tangan Pojok Kanan Atas Hero */
    .nx-kalam-floating {
        position: absolute;
        top: 36px;
        right: 48px;
        z-index: 3;
        text-align: center;
        transform: rotate(-3deg);
        pointer-events: none;
        user-select: none;
    }

    .nx-kalam-line {
        font-family: 'Kalam', cursive;
        font-weight: 700;
        font-size: 1.62rem;
        line-height: 1.2;
        color: #14532D;
        letter-spacing: -0.01em;
    }

    .nx-kalam-curve {
        display: block;
        margin: 2px auto 0;
    }

    .nx-kalam-curve path {
        stroke: #14532D;
        transition: stroke 0.25s ease;
    }

    .nx-welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 999px;
        background: #E8F5E9;
        color: #1B5E20;
        font-size: 0.78rem;
        font-weight: 700;
        margin-bottom: 16px;
        border: 1px solid #C8E6C9;
    }

    .nx-hero-heading {
        font-size: clamp(2.2rem, 4.4vw, 3.6rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin-bottom: 16px;
    }

    .nx-hero-heading .line-green {
        color: var(--nx-forest);
        display: block;
    }

    .nx-hero-heading .line-blue {
        color: var(--nx-sky-blue);
        display: inline-block;
        position: relative;
    }

    .nx-hero-desc {
        font-size: 1rem;
        line-height: 1.65;
        color: #334155;
        text-shadow: 0 1px 10px rgba(255, 255, 255, 0.85);
        max-width: 500px;
        margin-bottom: 24px;
    }

    .nx-hero-cta {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .nx-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 999px;
        background: var(--nx-forest);
        color: #FFFFFF !important;
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(40, 89, 67, 0.25);
    }

    .nx-btn-primary:hover {
        background: var(--nx-forest-hover);
        transform: translateY(-2px);
    }

    .nx-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.9);
        color: var(--nx-forest) !important;
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        border: 1.5px solid var(--nx-forest);
        transition: all 0.2s ease;
    }

    .nx-btn-outline:hover {
        background: var(--nx-mint-soft);
        transform: translateY(-2px);
    }

    /* 3. FLOATING HIGHLIGHT BAR (TANPA JUMLAH POPULASI) */
    .nx-highlight-section {
        margin-top: -14px;
        position: relative;
        z-index: 10;
        margin-bottom: 48px;
    }

    .nx-highlight-card {
        background: #FFFFFF;
        border-radius: 18px;
        border: 1px solid var(--nx-border);
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .nx-highlight-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
    }

    .nx-highlight-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--nx-mint-soft);
        color: var(--nx-forest);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .nx-highlight-title {
        font-size: 0.92rem;
        font-weight: 800;
        color: var(--nx-dark-text);
        margin: 0;
        line-height: 1.2;
    }

    .nx-highlight-sub {
        font-size: 0.74rem;
        color: var(--nx-muted-label);
        margin: 2px 0 0;
        line-height: 1.35;
    }

    /* 4. FITUR UNGGULAN (GRID 3x2) */
    .nx-section-header {
        text-align: center;
        margin-bottom: 36px;
    }

    .nx-section-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 999px;
        background: var(--nx-mint-soft);
        color: var(--nx-forest);
        font-size: 0.75rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .nx-section-title {
        font-size: clamp(1.6rem, 3.2vw, 2.2rem);
        font-weight: 800;
        color: var(--nx-dark-text);
        letter-spacing: -0.02em;
        margin-bottom: 8px;
    }

    .nx-section-subtitle {
        font-size: 0.92rem;
        color: var(--nx-secondary-text);
        max-width: 580px;
        margin: 0 auto;
    }

    .nx-card-feature {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1px solid var(--nx-border);
        padding: 22px;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none;
        color: inherit;
    }

    .nx-card-feature:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.07);
        color: inherit;
    }

    .nx-feat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        margin-bottom: 16px;
        flex-shrink: 0;
    }

    .nx-feat-icon-box.green { background: #ECFDF5; color: #059669; }
    .nx-feat-icon-box.blue { background: #EFF6FF; color: #2563EB; }
    .nx-feat-icon-box.amber { background: #FFFBEB; color: #D97706; }
    .nx-feat-icon-box.purple { background: #FAF5FF; color: #7C3AED; }
    .nx-feat-icon-box.rose { background: #FFF1F2; color: #E11D48; }
    .nx-feat-icon-box.cyan { background: #ECFEFF; color: #0891B2; }

    .nx-feat-body {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .nx-card-feature h4 {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--nx-dark-text);
        margin-bottom: 8px;
    }

    .nx-card-feature p {
        font-size: 0.82rem;
        line-height: 1.55;
        color: var(--nx-secondary-text);
        margin: 0;
        flex-grow: 1;
    }

    .nx-feat-arrow {
        margin-top: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--nx-forest);
    }

    /* 5. SPOTLIGHT: KEAMANAN CERDAS (DARK NAVY) */
    .nx-spotlight-card {
        background: linear-gradient(135deg, #0B132B 0%, #172554 100%);
        border-radius: 28px;
        padding: 40px;
        color: #FFFFFF;
        box-shadow: 0 20px 40px rgba(11, 19, 43, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .nx-spotlight-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 20px;
    }

    .nx-spotlight-item:last-child {
        margin-bottom: 0;
    }

    .nx-spotlight-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(56, 189, 248, 0.15);
        color: #38BDF8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .nx-spotlight-title {
        font-size: 0.95rem;
        font-weight: 800;
        color: #F8FAFC;
        margin: 0;
    }

    .nx-spotlight-desc {
        font-size: 0.82rem;
        color: #CBD5E1;
        margin: 3px 0 0;
        line-height: 1.55;
    }

    /* Preview Gerbang Kanan */
    .nx-gate-preview-box {
        background: rgba(15, 23, 42, 0.75);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 20px;
        padding: 24px;
        backdrop-filter: blur(12px);
    }

    .nx-gate-anim-frame {
        background: #090E1A;
        border-radius: 14px;
        height: 140px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px dashed rgba(255, 255, 255, 0.15);
        margin: 14px 0;
    }

    /* 6. LANGKAH PENDAFTARAN */
    .nx-step-card {
        background: #FFFFFF;
        border: 1px solid var(--nx-border);
        border-radius: 20px;
        padding: 24px 20px;
        text-align: center;
        position: relative;
        height: 100%;
    }

    .nx-step-badge {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--nx-mint-soft);
        color: var(--nx-forest);
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        margin-bottom: 12px;
    }

    .nx-step-desc {
        font-size: 0.85rem;
        line-height: 1.6;
        color: var(--nx-secondary-text);
        margin: 0;
    }

    /* 7. FAQ ACCORDION */
    .nx-faq-item {
        background: #FFFFFF;
        border: 1px solid var(--nx-border);
        border-radius: 16px;
        margin-bottom: 12px;
        overflow: hidden;
    }

    .nx-faq-btn {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        padding: 16px 20px;
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--nx-dark-text);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .nx-faq-btn i {
        transition: transform 0.2s ease;
        color: var(--nx-forest);
    }

    .nx-faq-btn:not(.collapsed) i {
        transform: rotate(180deg);
    }

    .nx-faq-body {
        padding: 0 20px 16px;
        font-size: 0.84rem;
        line-height: 1.6;
        color: var(--nx-secondary-text);
    }

    /* 8. FOOTER (3 KOLOM MODERN DAY & NIGHT MODE) */
    .nx-footer {
        background: #F1F5F9;
        border-top: 1px solid var(--nx-border);
        padding: 56px 0 28px;
        margin-top: 64px;
    }

    .nx-footer-brand-wrap {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        margin-bottom: 14px;
    }

    .nx-footer-brand-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: linear-gradient(135deg, #DCEBDD 0%, #C2DFCA 100%);
        border: 1px solid rgba(40, 89, 67, 0.16);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(40, 89, 67, 0.1);
    }

    .nx-footer-brand-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--nx-forest);
        line-height: 1.1;
        letter-spacing: -0.02em;
        margin: 0;
    }

    .nx-footer-brand-sub {
        font-size: 0.74rem;
        font-weight: 600;
        color: #547263;
        margin: 2px 0 0;
        line-height: 1.2;
    }

    .nx-footer-desc {
        font-size: 0.84rem;
        line-height: 1.62;
        color: var(--nx-secondary-text);
        margin-bottom: 18px;
    }

    .nx-footer-domain {
        color: var(--nx-forest);
        font-weight: 700;
    }

    .nx-footer-portal-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 999px;
        background: var(--nx-forest);
        color: #FFFFFF !important;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(40, 89, 67, 0.2);
    }

    .nx-footer-portal-btn:hover {
        background: var(--nx-forest-hover);
        transform: translateY(-1px);
        color: #FFFFFF !important;
        box-shadow: 0 6px 16px rgba(40, 89, 67, 0.28);
    }

    .nx-footer-col h5 {
        font-size: 0.92rem;
        font-weight: 800;
        color: var(--nx-dark-text);
        margin-bottom: 16px;
        letter-spacing: -0.01em;
    }

    .nx-footer-info-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .nx-footer-info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 0.83rem;
        line-height: 1.55;
        color: var(--nx-secondary-text);
    }

    .nx-footer-info-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: var(--nx-mint-soft);
        color: var(--nx-forest);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .nx-footer-info-item strong {
        color: var(--nx-dark-text);
        font-weight: 700;
    }

    .nx-footer-support-intro {
        font-size: 0.82rem;
        line-height: 1.5;
        color: var(--nx-secondary-text);
        margin-bottom: 14px;
    }

    .nx-footer-mini-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .nx-footer-mini-card {
        background: #FFFFFF;
        border: 1px solid var(--nx-border);
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        transition: border-color 0.2s ease, transform 0.2s ease;
    }

    .nx-footer-mini-card:hover {
        border-color: rgba(40, 89, 67, 0.35);
    }

    .nx-footer-mini-info {
        min-width: 0;
        flex: 1 1 auto;
    }

    .nx-footer-mini-title {
        font-size: 0.81rem;
        font-weight: 700;
        color: var(--nx-dark-text);
        line-height: 1.3;
        margin-bottom: 3px;
    }

    .nx-footer-mini-sub {
        font-size: 0.74rem;
        color: var(--nx-muted-label);
        line-height: 1.4;
        word-break: break-word;
    }

    .nx-footer-badge-112 {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #DC2626;
        color: #FFFFFF !important;
        font-size: 0.78rem;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: 0 3px 10px rgba(220, 38, 38, 0.28);
        transition: background 0.18s ease, transform 0.18s ease;
    }

    .nx-footer-badge-112:hover {
        background: #B91C1C;
        transform: translateY(-1px);
        color: #FFFFFF !important;
    }

    .nx-footer-badge-portal {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 999px;
        background: var(--nx-mint-soft);
        color: var(--nx-forest) !important;
        border: 1px solid rgba(40, 89, 67, 0.25);
        font-size: 0.76rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }

    .nx-footer-badge-portal:hover {
        background: var(--nx-forest);
        color: #FFFFFF !important;
        border-color: var(--nx-forest);
    }

    .nx-footer-bottom {
        margin-top: 32px;
        padding-top: 20px;
        border-top: 1px solid rgba(100, 116, 139, 0.16);
        text-align: center;
        font-size: 0.76rem;
        color: var(--nx-muted-label);
        line-height: 1.6;
    }

    /* ==========================================================================
       RESPONSIVE MOBILE BREAKPOINTS (@media max-width: 768px)
       ========================================================================== */
    @media (max-width: 768px) {
        /* Pastikan sticky navbar tetap bekerja di mobile (override overflow-x: hidden global) */
        html, body, .nexa-dashboard-root, .nx-landing {
            overflow-x: clip !important;
        }

        section[id] {
            scroll-margin-top: 68px;
        }

        /* Container Breathing Room: 18px-20px padding */
        .container, .container-fluid {
            padding-left: 18px !important;
            padding-right: 18px !important;
        }

        .nx-navbar-wrap {
            padding: 9px 0;
            min-height: 58px;
            display: flex;
            align-items: center;
        }

        .nx-brand {
            gap: 9px;
        }

        .nx-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
        }

        .nx-brand-icon svg {
            width: 24px;
            height: 24px;
        }

        .nx-brand-name {
            font-size: 1.08rem;
        }

        .nx-brand-tagline {
            font-size: 0.66rem;
        }

        .nx-nav-pill-bar, .nx-search-box {
            display: none !important;
        }

        /* Hero Mobile Proporsional */
        .nx-hero-section {
            padding: 28px 0 72px;
            min-height: auto;
            display: block;
            background-position: 72% center;
            text-align: center;
        }

        .nx-hero-wave svg {
            height: 36px;
        }

        .nx-kalam-floating {
            display: none !important;
        }

        .nx-hero-heading {
            font-size: 1.85rem !important;
            line-height: 1.15;
            margin-bottom: 12px;
        }

        .nx-hero-desc {
            font-size: 0.85rem !important;
            line-height: 1.5;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 18px;
        }

        .nx-hero-cta {
            justify-content: center;
            gap: 8px;
        }

        .nx-btn-primary, .nx-btn-outline {
            padding: 9px 16px;
            font-size: 0.82rem;
            width: 100%;
            justify-content: center;
        }

        /* Floating Highlight Bar: Grid 2x2 */
        .nx-highlight-section {
            margin-top: -10px;
            margin-bottom: 32px;
        }

        .nx-highlight-card {
            padding: 12px 10px;
            gap: 10px;
            border-radius: 14px;
        }

        .nx-highlight-icon {
            width: 36px;
            height: 36px;
            font-size: 1rem;
            border-radius: 10px;
        }

        .nx-highlight-title {
            font-size: 0.80rem;
        }

        .nx-highlight-sub {
            font-size: 0.68rem;
        }

        /* Section Headings Mobile Proporsional */
        .nx-section-header {
            margin-bottom: 22px;
        }

        .nx-section-title {
            font-size: 1.5rem !important;
            margin-bottom: 6px;
        }

        .nx-section-subtitle {
            font-size: 0.85rem !important;
            line-height: 1.5;
        }

        /* Fitur Unggulan Mobile (Grid 2 Kolom Sejajar 2x3 Kompak) */
        .nx-features-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .nx-features-grid > [class*="col-"] {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            min-width: 0 !important;
        }

        .nx-card-feature {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: flex-start;
            gap: 8px;
            padding: 14px 12px;
            height: 100%;
            border-radius: 15px;
            min-width: 0;
            overflow: hidden;
        }

        .nx-feat-top {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .nx-feat-icon-box {
            width: 36px;
            height: 36px;
            font-size: 0.98rem;
            margin-bottom: 0;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .nx-feat-mobile-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            color: var(--nx-forest);
            opacity: 0.85;
            flex-shrink: 0;
        }

        .nx-feat-body {
            width: 100%;
            min-width: 0;
            flex: 1 1 auto;
        }

        .nx-card-feature h4 {
            font-size: 0.86rem;
            line-height: 1.25;
            font-weight: 700;
            margin-top: 2px;
            margin-bottom: 4px;
            word-break: break-word;
        }

        .nx-card-feature p {
            font-size: 0.74rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .nx-feat-arrow {
            display: none !important;
        }

        /* Spotlight Dark Navy Mobile */
        .nx-spotlight-card {
            padding: 20px 16px;
            border-radius: 20px;
            margin: 0 2px;
        }

        .nx-spotlight-item {
            margin-bottom: 12px;
            gap: 12px;
        }

        .nx-spotlight-icon {
            width: 34px;
            height: 34px;
            font-size: 0.92rem;
        }

        .nx-gate-preview-box {
            margin-top: 16px;
            padding: 14px;
        }

        .nx-gate-anim-frame {
            height: 106px;
            margin: 12px 0;
        }

        .nx-spotlight-title {
            font-size: 0.88rem;
        }

        .nx-spotlight-desc {
            font-size: 0.76rem;
            line-height: 1.4;
        }

        /* Steps Mobile (Timeline Horizontal Ringkas) */
        .nx-steps-grid {
            --bs-gutter-y: 10px;
        }

        .nx-step-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            text-align: left;
            padding: 14px 16px;
            margin-bottom: 0;
            border-radius: 16px;
        }

        .nx-step-badge {
            width: 32px;
            height: 32px;
            font-size: 0.85rem;
            margin-bottom: 0;
            flex-shrink: 0;
        }

        .nx-step-body {
            min-width: 0;
            flex: 1 1 auto;
        }

        .nx-step-body h4 {
            font-size: 0.95rem !important;
            margin-bottom: 4px !important;
        }

        .nx-step-body p {
            font-size: 0.82rem !important;
            line-height: 1.45;
        }

        /* FAQ Mobile */
        .nx-faq-btn {
            padding: 14px 16px;
            font-size: 0.88rem;
        }

        .nx-faq-body {
            padding: 0 16px 14px;
            font-size: 0.84rem;
            line-height: 1.55;
        }

        /* Footer Mobile */
        .nx-footer {
            padding: 36px 0 24px;
            margin-top: 44px;
        }

        .nx-footer > .container {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }

        .nx-footer-mini-card {
            padding: 12px;
            gap: 10px;
        }

        .nx-footer-mini-sub {
            font-size: 0.76rem;
        }

        .nx-footer-bottom {
            margin-top: 24px;
            padding-top: 16px;
            font-size: 0.72rem;
        }
    }

    /* ==========================================================================
       DARK MODE HARMONIZATION
       ========================================================================== */
    html.dark body, html.dark .nx-landing {
        background: #0A0F1E !important;
        color: #F1F5F9 !important;
    }

    html.dark .nx-navbar-wrap {
        background: rgba(11, 17, 32, 0.85) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    }

    html.dark .nx-navbar-wrap.scrolled {
        background: rgba(11, 17, 32, 0.92) !important;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.42) !important;
        border-bottom-color: rgba(255, 255, 255, 0.1) !important;
    }

    html.dark .nx-navbar-wrap .nx-brand {
        border-bottom: none !important;
        padding: 0 !important;
        margin-bottom: 0 !important;
    }

    html.dark .nx-brand-icon {
        background: rgba(56, 189, 248, 0.12) !important;
        border-color: rgba(56, 189, 248, 0.28) !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark .nx-brand-icon .nx-logo-house {
        stroke: #38BDF8 !important;
    }

    html.dark .nx-brand-icon .nx-logo-leaf-1 {
        fill: #10B981 !important;
        stroke: #059669 !important;
    }

    html.dark .nx-brand-icon .nx-logo-leaf-2 {
        fill: #34D399 !important;
        stroke: #10B981 !important;
    }

    html.dark .nx-brand-icon .nx-logo-leaf-vein {
        stroke: #D1FAE5 !important;
    }

    html.dark .nx-brand-name { color: #38BDF8 !important; }
    html.dark .nx-brand-tagline { color: #94A3B8 !important; }

    html.dark .nx-nav-pill-bar {
        background: #131B2E;
        border-color: #1E2D4A;
    }

    html.dark .nx-nav-item-link {
        color: #94A3B8;
    }

    html.dark .nx-nav-item-link:hover, html.dark .nx-nav-item-link.active {
        background: #172554;
        color: #38BDF8;
    }

    html.dark .nx-hero-section {
        background-color: #0A0F1E !important;
        background-image:
            linear-gradient(180deg, rgba(10, 15, 30, 1) 0%, rgba(10, 15, 30, 0.65) 9%, rgba(10, 15, 30, 0) 22%),
            linear-gradient(90deg, rgba(10, 15, 30, 0.97) 0%, rgba(10, 15, 30, 0.88) 40%, rgba(13, 24, 52, 0.58) 68%, rgba(15, 28, 62, 0.44) 100%),
            url("{{ asset('images/hero-community.jpg') }}") !important;
    }

    html.dark .nx-hero-wave-path {
        fill: #0A0F1E !important;
    }

    html.dark .nx-kalam-line {
        color: #F1F5F9 !important;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
    }

    html.dark .nx-kalam-curve path {
        stroke: #38BDF8 !important;
        filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.45));
    }

    html.dark .nx-hero-heading .line-green { color: #F8FAFC !important; }
    html.dark .nx-hero-heading .line-blue { color: #38BDF8 !important; }
    html.dark .nx-hero-desc {
        color: #CBD5E1 !important;
        text-shadow: none !important;
    }

    html.dark .nx-btn-outline {
        background: rgba(255, 255, 255, 0.06) !important;
        border: 1.5px solid rgba(56, 189, 248, 0.65) !important;
        color: #E0F2FE !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    html.dark .nx-btn-outline:hover {
        background: rgba(56, 189, 248, 0.14) !important;
        border-color: #38BDF8 !important;
        color: #FFFFFF !important;
    }

    html.dark .nx-highlight-card, 
    html.dark .nx-card-feature,
    html.dark .nx-step-card,
    html.dark .nx-faq-item {
        background: #131B2E !important;
        border-color: #1E2D4A !important;
        color: #F1F5F9 !important;
    }

    /* Soft translucent icon tints in Night Mode */
    html.dark .nx-feat-icon-box.green { background: rgba(16, 185, 129, 0.14) !important; color: #34D399 !important; }
    html.dark .nx-feat-icon-box.blue { background: rgba(56, 189, 248, 0.14) !important; color: #38BDF8 !important; }
    html.dark .nx-feat-icon-box.rose { background: rgba(244, 63, 94, 0.14) !important; color: #FB7185 !important; }
    html.dark .nx-feat-icon-box.cyan { background: rgba(6, 182, 212, 0.14) !important; color: #22D3EE !important; }
    html.dark .nx-feat-icon-box.amber { background: rgba(245, 158, 11, 0.14) !important; color: #FBBF24 !important; }
    html.dark .nx-feat-icon-box.purple { background: rgba(168, 85, 247, 0.14) !important; color: #C084FC !important; }

    html.dark .nx-feat-arrow,
    html.dark .nx-feat-mobile-arrow {
        color: #38BDF8 !important;
    }

    html.dark .nx-step-badge {
        background: rgba(56, 189, 248, 0.14) !important;
        color: #38BDF8 !important;
    }

    html.dark .nx-highlight-title,
    html.dark .nx-section-title,
    html.dark .nx-card-feature h4,
    html.dark .nx-step-body h4,
    html.dark .nx-faq-btn,
    html.dark .nx-footer-col h5 {
        color: #F8FAFC !important;
    }

    html.dark .nx-section-subtitle,
    html.dark .nx-card-feature p,
    html.dark .nx-step-desc,
    html.dark .nx-faq-body,
    html.dark .nx-footer-desc,
    html.dark .nx-footer-info-item,
    html.dark .nx-footer-support-intro {
        color: #CBD5E1 !important;
    }

    html.dark .nx-highlight-sub,
    html.dark .nx-footer-links a,
    html.dark .nx-footer-mini-sub,
    html.dark .nx-footer-bottom {
        color: #94A3B8 !important;
    }

    html.dark .nx-footer {
        background: #080D1A !important;
        border-top-color: rgba(148, 163, 184, 0.14) !important;
    }

    html.dark .nx-footer-brand-icon {
        background: rgba(56, 189, 248, 0.12) !important;
        border-color: rgba(56, 189, 248, 0.28) !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3) !important;
    }

    html.dark .nx-footer-brand-icon .nx-logo-house {
        stroke: #38BDF8 !important;
    }

    html.dark .nx-footer-brand-icon .nx-logo-leaf-1 {
        fill: #10B981 !important;
        stroke: #059669 !important;
    }

    html.dark .nx-footer-brand-icon .nx-logo-leaf-2 {
        fill: #34D399 !important;
        stroke: #10B981 !important;
    }

    html.dark .nx-footer-brand-icon .nx-logo-leaf-vein {
        stroke: #D1FAE5 !important;
    }

    html.dark .nx-footer-brand-title {
        color: #F8FAFC !important;
    }

    html.dark .nx-footer-brand-sub {
        color: #94A3B8 !important;
    }

    html.dark .nx-footer-domain {
        color: #38BDF8 !important;
    }

    html.dark .nx-footer-info-item strong,
    html.dark .nx-footer-mini-title {
        color: #F8FAFC !important;
    }

    html.dark .nx-footer-info-icon {
        background: rgba(56, 189, 248, 0.14) !important;
        color: #38BDF8 !important;
    }

    html.dark .nx-footer-portal-btn {
        background: linear-gradient(135deg, #0EA5E9 0%, #0284C7 100%) !important;
        box-shadow: 0 4px 14px rgba(14, 165, 233, 0.3) !important;
    }

    html.dark .nx-footer-portal-btn:hover {
        background: linear-gradient(135deg, #38BDF8 0%, #0EA5E9 100%) !important;
    }

    html.dark .nx-footer-mini-card {
        background: #131B2E !important;
        border-color: #1E2D4A !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25) !important;
    }

    html.dark .nx-footer-mini-card:hover {
        border-color: rgba(56, 189, 248, 0.35) !important;
    }

    html.dark .nx-footer-badge-portal {
        background: rgba(56, 189, 248, 0.14) !important;
        color: #38BDF8 !important;
        border-color: rgba(56, 189, 248, 0.32) !important;
    }

    html.dark .nx-footer-badge-portal:hover {
        background: #0284C7 !important;
        color: #FFFFFF !important;
        border-color: #0284C7 !important;
    }

    html.dark .nx-footer-bottom {
        border-top-color: rgba(148, 163, 184, 0.14) !important;
    }
</style>

<div class="nx-landing">
    <!-- 1. NAVBAR STICKY -->
    <header class="nx-navbar-wrap">
        <div class="container">
            <div class="nx-navbar-inner">
                <!-- Brand -->
                <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="nx-brand">
                    <span class="nx-brand-icon" aria-hidden="true">
                        <!-- Ikon Rumah Asli NexaNest (Sama dengan Footer) -->
                        <svg width="28" height="28" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path class="nx-logo-house" d="M29 11.5V7C29 6.44772 29.4477 6 30 6H33C33.5523 6 34 6.44772 34 7V16" stroke="#1B4332" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path class="nx-logo-house" d="M7 21L22 8L37 21V36C37 37.1046 36.1046 38 35 38H11C9.89543 38 9 37.1046 9 36V22.5" stroke="#1B4332" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path class="nx-logo-house" d="M19 38V29C19 27.3431 20.3431 26 22 26C23.6569 26 25 27.3431 25 29V38" stroke="#1B4332" stroke-width="2.8" stroke-linecap="round"/>
                            <path class="nx-logo-leaf-1" d="M10 38C10 38 4 33 3 23C8.2 23 13 28 10 38Z" fill="#40916C" stroke="#1B4332" stroke-width="1.8" stroke-linejoin="round"/>
                            <path class="nx-logo-leaf-vein" d="M10 38C7.5 32 6 27 3 23" stroke="#DCEBDD" stroke-width="1.2" stroke-linecap="round"/>
                            <path class="nx-logo-leaf-2" d="M9 37C9 37 3 35.2 1 30.5C5.5 29 9 32.5 9 37Z" fill="#52B788" stroke="#1B4332" stroke-width="1.5" stroke-linejoin="round"/>
                            <path class="nx-logo-leaf-vein" d="M9 37C6.5 34 4 32.5 1 30.5" stroke="#DCEBDD" stroke-width="1" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <h1 class="nx-brand-name">NexaNest</h1>
                        <p class="nx-brand-tagline">Smart &amp; Green Community RW 018</p>
                    </div>
                </a>

                <!-- Desktop Pill Navigation -->
                <nav class="nx-nav-pill-bar d-none d-lg-inline-flex" aria-label="Navigasi Utama">
                    <a href="#beranda" class="nx-nav-item-link active"><i class="fas fa-home"></i> Beranda</a>
                    <a href="#fiturUnggulan" class="nx-nav-item-link"><i class="fas fa-layer-group"></i> Fitur</a>
                    <a href="#keamanan" class="nx-nav-item-link"><i class="fas fa-shield-halved"></i> Keamanan IoT</a>
                    <a href="#faq" class="nx-nav-item-link"><i class="fas fa-circle-question"></i> FAQ</a>
                </nav>

                <!-- Actions: Theme Toggle + Login / Dashboard -->
                <div class="nx-nav-actions">
                    <button type="button" class="nx-theme-toggle-btn" id="nxThemeToggleBtnLanding" title="Beralih Tema (Dark/Light)">
                        <i class="far fa-moon dark-icon-moon"></i>
                        <i class="far fa-sun dark-icon-sun"></i>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="nx-btn-login">
                            <i class="fas fa-gauge-high"></i> <span>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nx-btn-login">
                            <i class="fas fa-arrow-right-to-bracket"></i> <span>Login</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION -->
    <section class="nx-hero-section" id="beranda">
        <!-- Tagline Tulisan Tangan Pojok Kanan Atas (Desktop) -->
        <div class="nx-kalam-floating d-none d-md-block" aria-hidden="true">
            <div class="nx-kalam-line">Bersama Jaga</div>
            <div class="nx-kalam-line">Lingkungan Kita</div>
            <svg class="nx-kalam-curve" width="150" height="14" viewBox="0 0 150 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 10C48 3 102 3 146 9" stroke="#14532D" stroke-width="2.6" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="nx-welcome-badge">
                        <i class="fas fa-leaf"></i> Selamat Datang di Ekosistem Digital RW 018
                    </div>

                    <h2 class="nx-hero-heading">
                        <span class="line-green">Smart Living</span>
                        <span class="line-blue">
                            Starts Here
                            <svg width="34" height="30" viewBox="0 0 34 30" fill="none" style="margin-left: 6px; vertical-align: middle;">
                                <path d="M4 22C10 8 24 4 30 6C28 16 18 24 4 22Z" fill="#8BB89A"/>
                                <path d="M14 27C20 20 27 18 32 20C29 26 21 29 14 27Z" fill="#A8C9B5"/>
                            </svg>
                        </span>
                    </h2>

                    <p class="nx-hero-desc">
                        Wujudkan lingkungan yang lebih baik bersama warga melalui layanan digital yang mudah, transparan, terintegrasi IoT, dan aman terpercaya.
                    </p>

                    <div class="nx-hero-cta">
                        @auth
                            <a href="{{ route('dashboard') }}" class="nx-btn-primary">
                                Masuk ke Dashboard <i class="fas fa-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="nx-btn-primary">
                                Daftar Sekarang <i class="fas fa-arrow-right"></i>
                            </a>
                        @endauth

                        <a href="#fiturUnggulan" class="nx-btn-outline">
                            <i class="fas fa-circle-play"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 d-none d-lg-block">
                    <!-- Spasi visual untuk ilustrasi jalan hijau hero -->
                </div>
            </div>
        </div>

        <!-- Wave Divider Lengkung Halus di Dasar Hero -->
        <div class="nx-hero-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path class="nx-hero-wave-path" d="M0,24 C320,82 740,86 1120,42 C1260,26 1365,24 1440,34 L1440,90 L0,90 Z"></path>
            </svg>
        </div>
    </section>

    <!-- 3. FLOATING HIGHLIGHT BAR (4 POIN RINGKAS TANPA POPULASI) -->
    <section class="nx-highlight-section">
        <div class="container">
            <div class="row g-2 g-md-3">
                <div class="col-6 col-md-3">
                    <div class="nx-highlight-card">
                        <div class="nx-highlight-icon">
                            <i class="fas fa-location-dot"></i>
                        </div>
                        <div>
                            <h3 class="nx-highlight-title">RW 018 Aktif</h3>
                            <p class="nx-highlight-sub">Wilayah Operasional</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="nx-highlight-card">
                        <div class="nx-highlight-icon" style="background: #EFF6FF; color: #2563EB;">
                            <i class="fas fa-building-user"></i>
                        </div>
                        <div>
                            <h3 class="nx-highlight-title">5 RT Terintegrasi</h3>
                            <p class="nx-highlight-sub">RT 006 – RT 010</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="nx-highlight-card">
                        <div class="nx-highlight-icon" style="background: #FFFBEB; color: #D97706;">
                            <i class="fas fa-torii-gate"></i>
                        </div>
                        <div>
                            <h3 class="nx-highlight-title">24/7 Smart Gate</h3>
                            <p class="nx-highlight-sub">Sistem RFID &amp; GPS</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="nx-highlight-card">
                        <div class="nx-highlight-icon" style="background: #FAF5FF; color: #7C3AED;">
                            <i class="fas fa-shield-halved"></i>
                        </div>
                        <div>
                            <h3 class="nx-highlight-title">Layanan Terpadu</h3>
                            <p class="nx-highlight-sub">Administrasi &amp; Keamanan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SECTION JELAJAHI FITUR UNGGULAN (6 KARTU KURASI INTI) -->
    <section class="py-4 py-md-5" id="fiturUnggulan">
        <div class="container">
            <div class="nx-section-header">
                <span class="nx-section-pill"><i class="fas fa-sparkles"></i> Ekosistem Lengkap</span>
                <h3 class="nx-section-title">Jelajahi Fitur Unggulan</h3>
                <p class="nx-section-subtitle">
                    Inovasi tata kelola lingkungan terpadu untuk memberikan kenyamanan dan transparansi maksimal bagi seluruh warga.
                </p>
            </div>

            <div class="row g-3 g-md-4 nx-features-grid">
                <!-- 1. Keuangan & Iuran -->
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ auth()->check() ? (Route::has('laporan.iuran') ? route('laporan.iuran') : url('/laporan/iuran')) : route('login') }}" class="nx-card-feature">
                        <div class="nx-feat-top">
                            <div class="nx-feat-icon-box green">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <span class="nx-feat-mobile-arrow d-md-none" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </div>
                        <div class="nx-feat-body">
                            <h4>Keuangan &amp; Iuran</h4>
                            <p>Kelola iuran, kas, dan laporan keuangan warga secara transparan dan akuntabel.</p>
                        </div>
                        <span class="nx-feat-arrow"><span class="nx-feat-arrow-text">Buka Modul</span> <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>

                <!-- 2. Surat Pengantar Online -->
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ auth()->check() ? (Route::has('surat.index') ? route('surat.index') : url('/surat')) : route('login') }}" class="nx-card-feature">
                        <div class="nx-feat-top">
                            <div class="nx-feat-icon-box blue">
                                <i class="fas fa-file-signature"></i>
                            </div>
                            <span class="nx-feat-mobile-arrow d-md-none" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </div>
                        <div class="nx-feat-body">
                            <h4>Surat Pengantar Online</h4>
                            <p>Pengajuan surat pengantar RT/RW secara digital tanpa perlu antre dengan verifikasi cepat.</p>
                        </div>
                        <span class="nx-feat-arrow"><span class="nx-feat-arrow-text">Ajukan Surat</span> <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>

                <!-- 3. Lapor QR & Pengaduan -->
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ auth()->check() ? (Route::has('pengaduan.create') ? route('pengaduan.create', ['scan' => 1]) : url('/pengaduan/create')) : route('login') }}" class="nx-card-feature">
                        <div class="nx-feat-top">
                            <div class="nx-feat-icon-box rose">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <span class="nx-feat-mobile-arrow d-md-none" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </div>
                        <div class="nx-feat-body">
                            <h4>Lapor QR &amp; Pengaduan</h4>
                            <p>Laporkan masalah fasilitas atau lampu jalan via scan QR code &amp; pengaduan cepat.</p>
                        </div>
                        <span class="nx-feat-arrow"><span class="nx-feat-arrow-text">Lapor Cepat</span> <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>

                <!-- 4. Peminjaman Fasilitas -->
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ auth()->check() ? (Route::has('fasilitas.index') ? route('fasilitas.index') : url('/fasilitas')) : route('login') }}" class="nx-card-feature">
                        <div class="nx-feat-top">
                            <div class="nx-feat-icon-box cyan">
                                <i class="fas fa-building"></i>
                            </div>
                            <span class="nx-feat-mobile-arrow d-md-none" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </div>
                        <div class="nx-feat-body">
                            <h4>Peminjaman Fasilitas</h4>
                            <p>Pesan dan pinjam fasilitas umum warga (lapangan, balai warga, tenda) dengan mudah.</p>
                        </div>
                        <span class="nx-feat-arrow"><span class="nx-feat-arrow-text">Cek Jadwal</span> <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>

                <!-- 5. Bank Sampah & Posyandu -->
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ auth()->check() ? (Route::has('bank_sampah.index') ? route('bank_sampah.index') : url('/bank-sampah')) : route('login') }}" class="nx-card-feature">
                        <div class="nx-feat-top">
                            <div class="nx-feat-icon-box amber">
                                <i class="fas fa-recycle"></i>
                            </div>
                            <span class="nx-feat-mobile-arrow d-md-none" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </div>
                        <div class="nx-feat-body">
                            <h4>Bank Sampah &amp; Posyandu</h4>
                            <p>Program lingkungan berkelanjutan serta pantauan jadwal kesehatan dan imunisasi keluarga.</p>
                        </div>
                        <span class="nx-feat-arrow"><span class="nx-feat-arrow-text">Lihat Program</span> <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>

                <!-- 6. UMKM & Agenda Warga -->
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ auth()->check() ? (Route::has('umkm.index') ? route('umkm.index') : url('/umkm')) : route('login') }}" class="nx-card-feature">
                        <div class="nx-feat-top">
                            <div class="nx-feat-icon-box purple">
                                <i class="fas fa-store"></i>
                            </div>
                            <span class="nx-feat-mobile-arrow d-md-none" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </div>
                        <div class="nx-feat-body">
                            <h4>UMKM &amp; Agenda Warga</h4>
                            <p>Dukung usaha warga sekitar dan pantau jadwal agenda kegiatan gotong royong RT/RW.</p>
                        </div>
                        <span class="nx-feat-arrow"><span class="nx-feat-arrow-text">Jelajahi UMKM</span> <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SECTION SPOTLIGHT: KEAMANAN CERDAS & PROTEKSI DATA (DARK NAVY) -->
    <section class="py-4 py-md-5" id="keamanan">
        <div class="container">
            <div class="nx-spotlight-card">
                <div class="row align-items-center g-4">
                    <!-- Kolom Kiri: 4 Poin Keamanan -->
                    <div class="col-lg-7">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(56, 189, 248, 0.15); color: #38BDF8; font-size: 0.76rem; font-weight: 700;">
                            <i class="fas fa-shield-halved"></i> IoT &amp; Cybersecurity Architecture
                        </div>
                        <h3 class="fw-bold mb-3" style="font-size: clamp(1.4rem, 2.8vw, 1.9rem); color: #F8FAFC;">
                            Keamanan Cerdas &amp; Proteksi Data Warga
                        </h3>
                        <p class="small mb-4" style="color: #CBD5E1; line-height: 1.6; max-width: 520px;">
                            Infrastruktur otomatisasi gerbang terpadu mikrokontroler ESP32 + RC522 yang dirancang kokoh dengan standar keamanan data tingkat lanjut.
                        </p>

                        <!-- 4 Poin Ikon Bersih -->
                        <div class="nx-spotlight-item">
                            <div class="nx-spotlight-icon"><i class="fas fa-id-card"></i></div>
                            <div>
                                <h5 class="nx-spotlight-title">Smart Gate IoT &amp; e-KTP RFID</h5>
                                <p class="nx-spotlight-desc">Akses gerbang otomatis terhubung mikrokontroler ESP32 &amp; pembaca RFID RC522 terenkripsi.</p>
                            </div>
                        </div>

                        <div class="nx-spotlight-item">
                            <div class="nx-spotlight-icon"><i class="fas fa-location-crosshairs"></i></div>
                            <div>
                                <h5 class="nx-spotlight-title">Buka Portal Darurat GPS 20m</h5>
                                <p class="nx-spotlight-desc">Verifikasi geofencing lokasi real-time radius 5-20 meter khusus warga terdaftar saat kartu tertinggal.</p>
                            </div>
                        </div>

                        <div class="nx-spotlight-item">
                            <div class="nx-spotlight-icon"><i class="fas fa-users-gear"></i></div>
                            <div>
                                <h5 class="nx-spotlight-title">Validasi NIK &amp; Akses Multi-Role</h5>
                                <p class="nx-spotlight-desc">Pemisahan hak akses ketat antara Super Admin, Pengurus RW, Ketua RT, dan Warga.</p>
                            </div>
                        </div>

                        <div class="nx-spotlight-item">
                            <div class="nx-spotlight-icon"><i class="fas fa-lock"></i></div>
                            <div>
                                <h5 class="nx-spotlight-title">Enkripsi &amp; Log Audit</h5>
                                <p class="nx-spotlight-desc">Pencatatan aktivitas tap kartu dan audit trail menyeluruh tanpa menyimpan data sensitif terbuka.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Preview Minimalis Gerbang Utama -->
                    <div class="col-lg-5">
                        <div class="nx-gate-preview-box">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <div style="min-width: 0;">
                                    <strong class="text-white small d-block text-truncate">Gerbang Utama RW 018</strong>
                                    <small class="d-block font-monospace" style="font-size: 0.72rem; color: #94A3B8;">ESP32-GATE-01</small>
                                </div>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill text-nowrap flex-shrink-0" style="font-size: 0.72rem;">
                                    <i class="fas fa-signal me-1"></i> ONLINE
                                </span>
                            </div>

                            <!-- Ilustrasi Palang Gerbang -->
                            <div class="nx-gate-anim-frame">
                                <div class="text-center">
                                    <i class="fas fa-torii-gate fa-2x mb-2" style="color: #38BDF8;"></i>
                                    <div class="small fw-bold text-white font-monospace">STATUS: STANDBY</div>
                                    <div style="font-size: 0.74rem; color: #94A3B8;">Tertutup &bull; Menunggu Tap e-KTP</div>
                                </div>
                            </div>

                            <div class="p-2.5 rounded-3 border d-flex align-items-center justify-content-between" style="background: rgba(255, 255, 255, 0.05); border-color: rgba(255, 255, 255, 0.1) !important;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-shield-check text-info"></i>
                                    <small class="text-light" style="font-size: 0.75rem;">Geofencing Geolocation</small>
                                </div>
                                <span class="badge bg-primary-subtle text-primary font-monospace" style="font-size: 0.70rem;">Aktif 20m</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. SECTION: MULAI DALAM 3 LANGKAH MUDAH -->
    <section class="py-4 py-md-5">
        <div class="container">
            <div class="nx-section-header">
                <span class="nx-section-pill"><i class="fas fa-route"></i> Alur Praktis</span>
                <h3 class="nx-section-title">Mulai dalam 3 Langkah Mudah</h3>
                <p class="nx-section-subtitle">Akses seluruh fasilitas lingkungan dan gerbang otomatis hanya dalam hitungan menit.</p>
            </div>

            <div class="row g-3 g-md-4 nx-steps-grid">
                <div class="col-12 col-md-4">
                    <div class="nx-step-card">
                        <div class="nx-step-badge">1</div>
                        <div class="nx-step-body">
                            <h4 class="fw-bold mb-2" style="font-size: 1.05rem;">Daftar &amp; Verifikasi NIK</h4>
                            <p class="nx-step-desc">
                                Registrasi akun warga sesuai nomor RT (006–010) dan data 16 digit NIK resmi untuk verifikasi pengurus.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="nx-step-card">
                        <div class="nx-step-badge">2</div>
                        <div class="nx-step-body">
                            <h4 class="fw-bold mb-2" style="font-size: 1.05rem;">Rekam e-KTP / Aktivasi</h4>
                            <p class="nx-step-desc">
                                Tautkan chip RFID e-KTP Anda melalui perangkat perekam pengurus RT/RW untuk aktivasi akses kartu.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="nx-step-card">
                        <div class="nx-step-badge">3</div>
                        <div class="nx-step-body">
                            <h4 class="fw-bold mb-2" style="font-size: 1.05rem;">Akses Layanan &amp; Gerbang</h4>
                            <p class="nx-step-desc">
                                Nikmati kemudahan tap e-KTP di gerbang otomatis, bayar iuran transparan, dan buat surat secara digital.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. SECTION FAQ ACCORDION -->
    <section class="py-4 py-md-5" id="faq">
        <div class="container" style="max-width: 820px;">
            <div class="nx-section-header">
                <span class="nx-section-pill"><i class="fas fa-circle-question"></i> Pusat Informasi</span>
                <h3 class="nx-section-title">Pertanyaan Umum (FAQ)</h3>
                <p class="nx-section-subtitle">Jawaban atas pertanyaan seputar penggunaan platform dan Smart Gate NexaNest.</p>
            </div>

            <div class="accordion" id="accordionFaq">
                <!-- FAQ 1 -->
                <div class="nx-faq-item">
                    <button class="nx-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true">
                        <span>Bagaimana cara merekam e-KTP untuk Smart Gate?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div id="faqCollapse1" class="collapse show" data-bs-parent="#accordionFaq">
                        <div class="nx-faq-body">
                            Warga yang telah memiliki akun terverifikasi cukup menemui pengurus RT atau Admin RW. Pengurus akan membuka modal Rekam e-KTP pada sistem, lalu Anda cukup menempelkan kartu e-KTP ke sensor RFID RC522 sekali saja untuk ditautkan secara permanen.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="nx-faq-item">
                    <button class="nx-faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false">
                        <span>Apakah data NIK dan data pribadi warga aman?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div id="faqCollapse2" class="collapse" data-bs-parent="#accordionFaq">
                        <div class="nx-faq-body">
                            Sangat aman. Sistem NexaNest membatasi akses data melalui kontrol peran berlapis (RBAC). Nomor identitas dan data sensitif dilindungi, hanya digunakan untuk validasi internal kependudukan warga RW 018, dan tidak pernah dibagikan kepada pihak ketiga.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="nx-faq-item">
                    <button class="nx-faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false">
                        <span>Bagaimana jika kartu e-KTP tertinggal saat di depan gerbang?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div id="faqCollapse3" class="collapse" data-bs-parent="#accordionFaq">
                        <div class="nx-faq-body">
                            Anda tetap dapat membuka gerbang menggunakan menu <strong>Smart Gate</strong> di smartphone Anda. Tekan tombol <em>Buka Gerbang Darurat via GPS</em> saat berada dalam radius izin gerbang (maksimal 20 meter). Sistem akan memverifikasi koordinat GPS perangkat Anda dan membuka palang secara instan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. FOOTER 3 KOLOM MODERN & KONTAK TERSENSOR (PRIVASI) -->
    @php
        $alamatBalaiRw = 'Balai Warga RW 018, Jl. Braga, Kota Bandung, Jawa Barat';
        try {
            $rwProfile = \App\Models\WilayahRw::where('rw_number', '018')->first();
            if ($rwProfile && !empty(trim((string) $rwProfile->alamat_sekretariat))) {
                $rawAlamat = trim((string) $rwProfile->alamat_sekretariat);
                $alamatBalaiRw = stripos($rawAlamat, 'balai warga') === 0
                    ? $rawAlamat
                    : 'Balai Warga RW 018, ' . $rawAlamat;
            }
        } catch (\Throwable $e) {
            // Gunakan fallback default jika tabel belum tersedia
        }
        $loginUrl = Route::has('login') ? route('login') : url('/login');
    @endphp
    <footer class="nx-footer">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <!-- KOLOM 1 (KIRI): Identitas & Akses Cepat -->
                <div class="col-12 col-lg-4">
                    <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="nx-footer-brand-wrap">
                        <span class="nx-footer-brand-icon" aria-hidden="true">
                            <!-- Ikon Rumah Asli NexaNest (Atap Pelana + Cerobong + Pintu Lengkung + 2 Daun) -->
                            <svg width="30" height="30" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path class="nx-logo-house" d="M29 11.5V7C29 6.44772 29.4477 6 30 6H33C33.5523 6 34 6.44772 34 7V16" stroke="#1B4332" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                                <path class="nx-logo-house" d="M7 21L22 8L37 21V36C37 37.1046 36.1046 38 35 38H11C9.89543 38 9 37.1046 9 36V22.5" stroke="#1B4332" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <path class="nx-logo-house" d="M19 38V29C19 27.3431 20.3431 26 22 26C23.6569 26 25 27.3431 25 29V38" stroke="#1B4332" stroke-width="2.8" stroke-linecap="round"/>
                                <path class="nx-logo-leaf-1" d="M10 38C10 38 4 33 3 23C8.2 23 13 28 10 38Z" fill="#40916C" stroke="#1B4332" stroke-width="1.8" stroke-linejoin="round"/>
                                <path class="nx-logo-leaf-vein" d="M10 38C7.5 32 6 27 3 23" stroke="#DCEBDD" stroke-width="1.2" stroke-linecap="round"/>
                                <path class="nx-logo-leaf-2" d="M9 37C9 37 3 35.2 1 30.5C5.5 29 9 32.5 9 37Z" fill="#52B788" stroke="#1B4332" stroke-width="1.5" stroke-linejoin="round"/>
                                <path class="nx-logo-leaf-vein" d="M9 37C6.5 34 4 32.5 1 30.5" stroke="#DCEBDD" stroke-width="1" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <div>
                            <div class="nx-footer-brand-title">NexaNest</div>
                            <div class="nx-footer-brand-sub">Smart &amp; Green Community</div>
                        </div>
                    </a>

                    <p class="nx-footer-desc">
                        NexaNest — Sistem Tata Kelola &amp; Pelayanan Warga Terpadu RW 018. Menghadirkan lingkungan rukun warga yang modern, transparan, aman, dan berdaya saing di <span class="nx-footer-domain">mynexanest.mehape.com</span>.
                    </p>

                    <a href="{{ $loginUrl }}" class="nx-footer-portal-btn">
                        <i class="fas fa-lock"></i>
                        <span>Portal Masuk Warga</span>
                    </a>
                </div>

                <!-- KOLOM 2 (TENGAH): Sekretariat & Balai RW -->
                <div class="col-12 col-lg-4 nx-footer-col">
                    <h5>Sekretariat &amp; Balai RW</h5>
                    <div class="nx-footer-info-list">
                        <div class="nx-footer-info-item">
                            <span class="nx-footer-info-icon" aria-hidden="true">
                                <i class="fas fa-location-dot"></i>
                            </span>
                            <div>{{ $alamatBalaiRw }}</div>
                        </div>

                        <div class="nx-footer-info-item">
                            <span class="nx-footer-info-icon" aria-hidden="true">
                                <i class="fas fa-clock"></i>
                            </span>
                            <div>
                                <strong class="d-block mb-1">Pelayanan Pengurus:</strong>
                                <div>Senin – Jumat: 08.00 – 16.00 WIB</div>
                                <div>Sabtu: 08.00 – 12.00 WIB (Minggu Libur)</div>
                            </div>
                        </div>

                        <div class="nx-footer-info-item">
                            <span class="nx-footer-info-icon" aria-hidden="true">
                                <i class="fas fa-building"></i>
                            </span>
                            <div>Menaungi 5 Rukun Tetangga (RT 006 – RT 010)</div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM 3 (KANAN): Kontak Darurat & Dukungan -->
                <div class="col-12 col-lg-4 nx-footer-col">
                    <h5>Kontak Darurat &amp; Dukungan</h5>
                    <p class="nx-footer-support-intro">
                        Hubungi layanan darurat atau akses kanal pengaduan resmi pengurus wilayah:
                    </p>

                    <div class="nx-footer-mini-stack">
                        <!-- Kartu 1: Layanan Darurat 112 -->
                        <div class="nx-footer-mini-card">
                            <div class="nx-footer-mini-info">
                                <div class="nx-footer-mini-title">Layanan Darurat (112) (Polisi / Medis / Damkar)</div>
                                <div class="nx-footer-mini-sub">Layanan Panggilan Darurat Bebas Pulsa 24 Jam.</div>
                            </div>
                            <a href="tel:112" class="nx-footer-badge-112" aria-label="Panggil Layanan Darurat 112">
                                <i class="fas fa-phone-alt"></i>
                                <span>112</span>
                            </a>
                        </div>

                        <!-- Kartu 2: Pengaduan Pengurus (Telegram Tersensor) -->
                        <div class="nx-footer-mini-card">
                            <div class="nx-footer-mini-info">
                                <div class="nx-footer-mini-title">Pengaduan Pengurus (Telegram)</div>
                                <div class="nx-footer-mini-sub">
                                    <span class="font-monospace">t.me/n••••••</span> &bull; Aktif setelah login.
                                </div>
                            </div>
                            <a href="{{ $loginUrl }}" class="nx-footer-badge-portal">
                                <i class="fas fa-right-to-bracket"></i>
                                <span>Masuk</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BARIS BAWAH (COPYRIGHT) -->
            <div class="nx-footer-bottom">
                &copy; {{ date('Y') }} NexaNest &bull; Smart &amp; Green Community &bull; mynexanest.mehape.com &bull; Wilayah Operasional RW 018 (RT 006 – RT 010). Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toggle subtle shadow on sticky navbar when scrolling
    const navbar = document.querySelector('.nx-navbar-wrap');
    if (navbar) {
        const updateNavbarScroll = () => {
            if (window.scrollY > 12) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        updateNavbarScroll();
        window.addEventListener('scroll', updateNavbarScroll, { passive: true });
    }

    // Smooth scroll internal anchor links (menghormati scroll-margin-top)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId && targetId !== '#') {
                const targetEl = document.querySelector(targetId);
                if (targetEl) {
                    e.preventDefault();
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });
});
</script>
@endpush
@endsection
