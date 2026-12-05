@extends('layouts.app')

@section('title', 'Direktori UMKM Warga — NexaNest')

@section('content')
@php
    // Helper lokal untuk menentukan ikon & gradasi fallback kategori UMKM
    $resolveCategoryMeta = function (?string $kategori): array {
        $cat = strtolower(trim($kategori ?? ''));
        if (str_contains($cat, 'kuliner') || str_contains($cat, 'makan') || str_contains($cat, 'minum')) {
            return [
                'icon' => 'fa-utensils',
                'gradient' => 'linear-gradient(135deg, #F97316 0%, #EA580C 100%)',
                'tint' => 'rgba(249, 115, 22, 0.14)',
                'color' => '#EA580C',
            ];
        }
        if (str_contains($cat, 'jasa') || str_contains($cat, 'service') || str_contains($cat, 'laundry')) {
            return [
                'icon' => 'fa-screwdriver-wrench',
                'gradient' => 'linear-gradient(135deg, #0EA5E9 0%, #0284C7 100%)',
                'tint' => 'rgba(14, 165, 233, 0.14)',
                'color' => '#0284C7',
            ];
        }
        if (str_contains($cat, 'kerajinan') || str_contains($cat, 'fashion')) {
            return [
                'icon' => 'fa-palette',
                'gradient' => 'linear-gradient(135deg, #8B5CF6 0%, #6D28D9 100%)',
                'tint' => 'rgba(139, 92, 246, 0.14)',
                'color' => '#7C3AED',
            ];
        }
        if (str_contains($cat, 'dagang') || str_contains($cat, 'sembako') || str_contains($cat, 'harian')) {
            return [
                'icon' => 'fa-bag-shopping',
                'gradient' => 'linear-gradient(135deg, #10B981 0%, #059669 100%)',
                'tint' => 'rgba(16, 185, 129, 0.14)',
                'color' => '#059669',
            ];
        }
        return [
            'icon' => 'fa-store',
            'gradient' => 'linear-gradient(135deg, #285943 0%, #1E4633 100%)',
            'tint' => 'rgba(40, 89, 67, 0.14)',
            'color' => '#285943',
        ];
    };

    // Helper lokal untuk mengecek status Buka/Tutup dari jam operasional (WIB)
    $resolveOpenStatus = function (?string $jamOperasional): bool {
        $text = trim((string) $jamOperasional);
        if (empty($text)) {
            return true;
        }
        if (preg_match('/(\d{1,2})[:.](\d{2})\s*[-–]\s*(\d{1,2})[:.](\d{2})/', $text, $m)) {
            $now = \Carbon\Carbon::now('Asia/Jakarta');
            $currentMins = ($now->hour * 60) + $now->minute;
            $openMins = ((int) $m[1] * 60) + (int) $m[2];
            $closeMins = ((int) $m[3] * 60) + (int) $m[4];
            if ($closeMins < $openMins) {
                return $currentMins >= $openMins || $currentMins <= $closeMins;
            }
            return $currentMins >= $openMins && $currentMins <= $closeMins;
        }
        return true;
    };

    // Helper lokal untuk resolve URL foto cover (null jika belum upload agar tampil fallback gradasi estetik)
    $resolveUploadedCover = function (?string $coverImage): ?string {
        if (empty($coverImage)) {
            return null;
        }
        if (preg_match('/^https?:\/\//', $coverImage)) {
            return $coverImage;
        }
        return asset('storage/' . $coverImage);
    };

    // Helper payload JSON aman untuk Modal Detail UMKM
    $buildUmkmPayload = function ($item) use ($resolveCategoryMeta, $resolveOpenStatus, $resolveUploadedCover): array {
        $meta = $resolveCategoryMeta($item->kategori);
        $isOpen = $resolveOpenStatus($item->jam_operasional);
        $cover = $resolveUploadedCover($item->cover_image);
        $minPrice = $item->produks->where('harga', '>', 0)->min('harga');
        $hasPhone = !empty(preg_replace('/[^0-9]/', '', $item->telepon ?? ''));

        return [
            'id' => $item->id,
            'nama' => $item->nama,
            'pemilik' => $item->pemilik ?: 'Warga RW 018',
            'kategori' => $item->kategori ?: 'UMKM Warga',
            'rt_number' => $item->rt_number ?: '-',
            'alamat' => $item->alamat ?: 'Lingkungan RW 018',
            'jam_operasional' => $item->jam_operasional ?: '08:00 - 20:00 WIB',
            'deskripsi' => $item->deskripsi ?: 'Produk dan layanan berkualitas karya warga lingkungan RW 018.',
            'cover' => $cover,
            'gradient' => $meta['gradient'],
            'icon' => $meta['icon'],
            'is_open' => $isOpen,
            'is_verified' => $item->status_verifikasi === 'terverifikasi',
            'rating_avg' => number_format((float) $item->rating_avg, 1),
            'rating_count' => (int) $item->rating_count,
            'min_price_text' => $minPrice ? 'Mulai Rp ' . number_format((float) $minPrice, 0, ',', '.') : 'Harga Terjangkau',
            'has_phone' => $hasPhone,
            'whatsapp_url' => $item->whatsapp_url,
            'show_url' => route('umkm.show', $item->id),
            'produks' => $item->produks->take(8)->map(function ($p) {
                return [
                    'nama' => $p->nama_produk,
                    'harga' => $p->harga_formatted,
                    'deskripsi' => \Illuminate\Support\Str::limit($p->deskripsi ?? '', 70),
                ];
            })->values()->all(),
        ];
    };
@endphp

<style>
    /* ==========================================================================
       KATALOG UMKM WARGA ALA GOFOOD — DAY MODE & NIGHT MODE (DARK NAVY)
       ========================================================================== */
    .umkm-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .umkm-header-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--nx-text, #0F172A);
        letter-spacing: -0.02em;
        margin: 0;
        line-height: 1.2;
    }

    .umkm-header-sub {
        font-size: 0.84rem;
        color: var(--nx-muted, #64748B);
        margin: 4px 0 0;
    }

    .umkm-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* Search Pill & Category Chips */
    .umkm-search-panel {
        background: var(--nx-white, #FFFFFF);
        border: 1px solid var(--nx-border, #E2E8F0);
        border-radius: 18px;
        padding: 16px;
        margin-bottom: 22px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .umkm-search-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .umkm-pill-search {
        flex: 1 1 280px;
        position: relative;
        display: flex;
        align-items: center;
    }

    .umkm-pill-search i {
        position: absolute;
        left: 16px;
        color: #64748B;
        font-size: 0.92rem;
        pointer-events: none;
    }

    .umkm-pill-search input {
        width: 100%;
        height: 44px;
        padding: 0 42px 0 42px;
        border-radius: 999px !important;
        border: 1.5px solid var(--nx-border, #E2E8F0);
        background: var(--nx-bg, #F8FAF9);
        color: var(--nx-text, #0F172A);
        font-size: 0.88rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .umkm-pill-search input:focus {
        outline: none;
        border-color: var(--nx-forest, #285943);
        background: var(--nx-white, #FFFFFF);
        box-shadow: 0 0 0 3px rgba(40, 89, 67, 0.12);
    }

    .umkm-search-clear {
        position: absolute;
        right: 12px;
        background: transparent;
        border: none;
        color: #94A3B8;
        cursor: pointer;
        padding: 4px 6px;
        display: none;
    }

    .umkm-mini-select {
        height: 42px;
        border-radius: 999px !important;
        border: 1px solid var(--nx-border, #E2E8F0);
        background: var(--nx-bg, #F8FAF9);
        color: var(--nx-text, #0F172A);
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0 32px 0 14px;
        min-width: 128px;
    }

    /* Horizontal Scrollable Category Chips */
    .umkm-chips-scroll {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
        -ms-overflow-style: none;
        -webkit-overflow-scrolling: touch;
        margin-top: 12px;
        padding-bottom: 2px;
    }

    .umkm-chips-scroll::-webkit-scrollbar {
        display: none;
    }

    .umkm-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        background: var(--nx-bg, #F4F7FA);
        color: #334155;
        border: 1px solid var(--nx-border, #E2E8F0);
        flex-shrink: 0;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .umkm-chip:hover {
        border-color: var(--nx-forest, #285943);
        color: var(--nx-forest, #285943);
    }

    .umkm-chip.active {
        background: var(--nx-forest, #285943);
        color: #FFFFFF !important;
        border-color: var(--nx-forest, #285943);
        box-shadow: 0 4px 12px rgba(40, 89, 67, 0.22);
    }

    /* Section Headings */
    .umkm-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }

    .umkm-section-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--nx-text, #0F172A);
        margin: 0;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .umkm-count-pill {
        font-size: 0.74rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(40, 89, 67, 0.1);
        color: var(--nx-forest, #285943);
    }

    /* 2. REKOMENDASI HORIZONTAL CAROUSEL (ALA GOFOOD) */
    .umkm-carousel-track {
        display: flex;
        overflow-x: auto;
        gap: 14px;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 2px 2px 10px;
        margin-bottom: 20px;
    }

    .umkm-carousel-track::-webkit-scrollbar {
        display: none;
    }

    .umkm-rec-card {
        flex: 0 0 285px;
        scroll-snap-align: start;
        background: var(--nx-white, #FFFFFF);
        border: 1px solid var(--nx-border, #E2E8F0);
        border-radius: 16px;
        overflow: hidden;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s ease;
    }

    .umkm-rec-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }

    .umkm-rec-media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
    }

    .umkm-rec-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .umkm-fallback-art {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        gap: 4px;
    }

    .umkm-fallback-art i {
        font-size: 1.75rem;
        opacity: 0.92;
    }

    .umkm-rec-body {
        padding: 12px 14px;
    }

    .umkm-rec-name {
        font-size: 0.94rem;
        font-weight: 800;
        color: var(--nx-text, #0F172A);
        margin: 0 0 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .umkm-rec-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.76rem;
        color: #64748B;
    }

    .umkm-price-tag {
        font-weight: 800;
        color: var(--nx-forest, #285943);
        font-size: 0.78rem;
    }

    /* 3. KATALOG UTAMA: DESKTOP 3-COL GRID (> 768px) */
    .umkm-catalog-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .umkm-card {
        background: var(--nx-white, #FFFFFF);
        border: 1px solid var(--nx-border, #E2E8F0);
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s ease, border-color 0.2s ease;
        height: 100%;
    }

    .umkm-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
        border-color: rgba(40, 89, 67, 0.3);
    }

    .umkm-card-thumb {
        position: relative;
        width: 100%;
        height: 160px;
        flex-shrink: 0;
        overflow: hidden;
    }

    .umkm-card-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .umkm-card:hover .umkm-card-thumb img {
        transform: scale(1.04);
    }

    .umkm-thumb-overlay-top {
        position: absolute;
        top: 10px;
        left: 10px;
        right: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        pointer-events: none;
    }

    .umkm-thumb-overlay-top > * {
        pointer-events: auto;
    }

    .umkm-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 800;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .umkm-status-pill.open {
        background: rgba(16, 185, 129, 0.16);
        color: #047857;
    }

    .umkm-status-pill.closed {
        background: rgba(239, 68, 68, 0.14);
        color: #B91C1C;
    }

    .umkm-card-thumb .umkm-status-pill.open {
        background: rgba(16, 185, 129, 0.92);
        color: #FFFFFF;
    }

    .umkm-card-thumb .umkm-status-pill.closed {
        background: rgba(239, 68, 68, 0.92);
        color: #FFFFFF;
    }

    .umkm-fav-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.92);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        cursor: pointer;
    }

    .umkm-card-content {
        padding: 14px 16px 16px;
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-width: 0;
    }

    .umkm-card-row1 {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 4px;
    }

    .umkm-card-name {
        font-size: 1rem;
        font-weight: 800;
        color: var(--nx-text, #0F172A);
        margin: 0;
        line-height: 1.3;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .umkm-card-meta {
        font-size: 0.76rem;
        color: #64748B;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .umkm-card-desc {
        font-size: 0.8rem;
        line-height: 1.45;
        color: #475569;
        margin: 0 0 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .umkm-card-price-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: auto;
        margin-bottom: 10px;
    }

    .umkm-card-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid var(--nx-border, #E2E8F0);
    }

    .umkm-btn-detail {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 10px;
        border-radius: 10px;
        font-size: 0.76rem;
        font-weight: 700;
        background: var(--nx-bg, #F1F5F9);
        color: var(--nx-text, #0F172A);
        border: 1px solid var(--nx-border, #E2E8F0);
        text-decoration: none;
        cursor: pointer;
    }

    .umkm-btn-wa {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 10px;
        border-radius: 10px;
        font-size: 0.76rem;
        font-weight: 700;
        background: #16A34A;
        color: #FFFFFF !important;
        border: none;
        text-decoration: none;
    }

    .umkm-btn-wa:hover {
        background: #15803D;
        color: #FFFFFF !important;
    }

    .umkm-mobile-only-badge {
        display: none;
    }

    /* ==========================================================================
       MOBILE GOFOOD HORIZONTAL LIST CARD (@media max-width: 768px)
       ========================================================================== */
    @media (max-width: 768px) {
        .umkm-header-title {
            font-size: 1.25rem;
        }

        .umkm-header-sub {
            font-size: 0.78rem;
        }

        .umkm-search-panel {
            padding: 12px;
            border-radius: 16px;
            margin-bottom: 16px;
        }

        .umkm-pill-search input {
            font-size: 16px !important;
            height: 44px;
        }

        .umkm-filter-selects {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            width: 100%;
        }

        .umkm-mini-select {
            width: 100%;
            min-width: 0;
            font-size: 14px !important;
            height: 40px;
        }

        .umkm-rec-card {
            flex: 0 0 240px;
        }

        /* Katalog Utama: GoFood Horizontal List Card */
        .umkm-catalog-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .umkm-card {
            flex-direction: row;
            align-items: flex-start;
            gap: 14px;
            padding: 12px;
            border-radius: 16px;
        }

        .umkm-card:hover {
            transform: none;
        }

        .umkm-card-thumb {
            width: 96px;
            height: 96px;
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .umkm-card-thumb .umkm-thumb-overlay-top {
            display: none;
        }

        .umkm-fallback-art i {
            font-size: 1.5rem;
        }

        .umkm-mobile-only-badge {
            display: inline-flex;
        }

        .umkm-card-content {
            padding: 0;
            min-width: 0;
        }

        .umkm-card-name {
            font-size: 0.95rem;
            font-weight: 700;
        }

        .umkm-card-meta {
            font-size: 0.74rem;
            margin-bottom: 4px;
        }

        .umkm-card-desc {
            font-size: 0.76rem;
            line-height: 1.38;
            margin-bottom: 6px;
        }

        .umkm-card-price-row {
            margin-bottom: 8px;
        }

        .umkm-card-actions {
            padding-top: 0;
            border-top: none;
            gap: 6px;
        }

        .umkm-btn-detail,
        .umkm-btn-wa {
            padding: 6px 10px;
            font-size: 0.74rem;
            min-height: 32px;
            border-radius: 9px;
        }
    }

    /* ==========================================================================
       NIGHT MODE (DARK NAVY) HARMONIZATION
       ========================================================================== */
    html.dark .umkm-header-title,
    html.dark .umkm-section-title,
    html.dark .umkm-rec-name,
    html.dark .umkm-card-name {
        color: #F8FAFC !important;
    }

    html.dark .umkm-header-sub,
    html.dark .umkm-rec-meta,
    html.dark .umkm-card-meta {
        color: #94A3B8 !important;
    }

    html.dark .umkm-card-desc {
        color: #CBD5E1 !important;
    }

    html.dark .umkm-search-panel,
    html.dark .umkm-rec-card,
    html.dark .umkm-card {
        background: #11192E !important;
        border-color: rgba(255, 255, 255, 0.07) !important;
    }

    html.dark .umkm-pill-search input,
    html.dark .umkm-mini-select {
        background: #090E1A !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #F8FAFC !important;
    }

    html.dark .umkm-pill-search input::placeholder {
        color: #64748B !important;
    }

    html.dark .umkm-chip {
        background: #090E1A !important;
        color: #CBD5E1 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    html.dark .umkm-chip.active {
        background: #0284C7 !important;
        border-color: #0284C7 !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.32) !important;
    }

    html.dark .umkm-count-pill {
        background: rgba(56, 189, 248, 0.14) !important;
        color: #38BDF8 !important;
    }

    html.dark .umkm-price-tag {
        color: #38BDF8 !important;
    }

    html.dark .umkm-status-pill.open {
        background: rgba(16, 185, 129, 0.18) !important;
        color: #34D399 !important;
    }

    html.dark .umkm-status-pill.closed {
        background: rgba(244, 63, 94, 0.18) !important;
        color: #FB7185 !important;
    }

    html.dark .umkm-card-actions {
        border-top-color: rgba(255, 255, 255, 0.07) !important;
    }

    html.dark .umkm-btn-detail {
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #E2E8F0 !important;
    }

    html.dark .umkm-fav-btn {
        background: rgba(15, 23, 42, 0.85) !important;
    }
</style>

<!-- 1. HEADER & AKSI CEPAT -->
<div class="umkm-header-bar">
    <div>
        <h1 class="umkm-header-title">Direktori UMKM Warga</h1>
        <p class="umkm-header-sub">
            Dukung kuliner, sembako, &amp; jasa karya warga RW 018 ({{ $totalUsaha }} usaha terdaftar)
        </p>
    </div>
    <div class="umkm-header-actions">
        @if(Auth::check())
            <a href="{{ route('umkm.index', ['favorit' => request('favorit') ? null : 1]) }}"
               class="btn btn-sm {{ request('favorit') ? 'btn-danger text-white' : 'btn-outline-danger' }} fw-bold px-3"
               style="border-radius: 999px; height: 38px; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-heart"></i>
                <span>Favorit</span>
            </a>
        @endif
        @if(Route::has('umkm.create'))
            <a href="{{ route('umkm.create') }}"
               class="btn btn-sm btn-primary fw-bold px-3 shadow-xs"
               style="border-radius: 999px; height: 38px; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-plus"></i>
                <span>Daftarkan UMKM</span>
            </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3 border-0 shadow-xs" role="alert" style="border-radius: 12px;">
        <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3 border-0 shadow-xs" role="alert" style="border-radius: 12px;">
        <i class="fas fa-circle-exclamation me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- SEARCH BAR PILL & FILTER CHIPS KATEGORI HORIZONTAL -->
<div class="umkm-search-panel">
    <form method="GET" action="{{ route('umkm.index') }}" id="filterUmkmForm">
        @if(request('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif
        @if(request('favorit'))
            <input type="hidden" name="favorit" value="{{ request('favorit') }}">
        @endif

        <div class="umkm-search-row">
            <div class="umkm-pill-search">
                <i class="fas fa-search"></i>
                <input type="text"
                       name="q"
                       id="umkmInstantSearch"
                       value="{{ request('q') }}"
                       placeholder="Cari kuliner, laundry, sembako, atau nama pemilik..."
                       autocomplete="off">
                <button type="button" class="umkm-search-clear" id="btnClearUmkmSearch" aria-label="Bersihkan pencarian">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>

            <div class="umkm-filter-selects d-flex align-items-center gap-2">
                <select name="rt_number" class="form-select umkm-mini-select" onchange="this.form.submit()" aria-label="Filter Wilayah RT">
                    <option value="">Semua RT</option>
                    @foreach($rtList as $rt)
                        <option value="{{ $rt }}" {{ request('rt_number') == $rt ? 'selected' : '' }}>RT {{ $rt }}</option>
                    @endforeach
                </select>

                <select name="sort" class="form-select umkm-mini-select" onchange="this.form.submit()" aria-label="Urutkan UMKM">
                    <option value="terbaru" {{ request('sort', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                    <option value="nama" {{ request('sort') == 'nama' ? 'selected' : '' }}>Nama A–Z</option>
                </select>
            </div>
        </div>
    </form>

    <!-- Baris Filter Kategori Horizontal Scroll -->
    <div class="umkm-chips-scroll" role="navigation" aria-label="Filter Kategori UMKM">
        <a href="{{ route('umkm.index', array_filter(['q' => request('q'), 'rt_number' => request('rt_number'), 'sort' => request('sort')])) }}"
           class="umkm-chip {{ empty(request('kategori')) ? 'active' : '' }}">
            <i class="fas fa-border-all"></i>
            <span>Semua</span>
        </a>
        @foreach($categories as $category)
            @php $chipMeta = $resolveCategoryMeta($category); @endphp
            <a href="{{ route('umkm.index', array_filter(['kategori' => $category, 'q' => request('q'), 'rt_number' => request('rt_number'), 'sort' => request('sort')])) }}"
               class="umkm-chip {{ request('kategori') === $category ? 'active' : '' }}">
                <i class="fas {{ $chipMeta['icon'] }}"></i>
                <span>{{ $category }}</span>
            </a>
        @endforeach
    </div>
</div>

<!-- 2. SECTION REKOMENDASI UMKM WARGA (HORIZONTAL CAROUSEL) -->
@if($featuredItems->isNotEmpty() && !request()->anyFilled(['q', 'kategori', 'rt_number', 'status_verifikasi', 'favorit']))
    <div class="umkm-section-head">
        <h2 class="umkm-section-title">
            <i class="fas fa-fire text-warning"></i>
            <span>Rekomendasi UMKM Warga</span>
        </h2>
        <span class="umkm-count-pill">Pilihan RW 018</span>
    </div>

    <div class="umkm-carousel-track" aria-label="Carousel Rekomendasi UMKM">
        @foreach($featuredItems as $item)
            @php
                $recPayload = $buildUmkmPayload($item);
            @endphp
            <article class="umkm-rec-card" onclick="openUmkmDetail(this)" data-umkm='@json($recPayload)'>
                <div class="umkm-rec-media" style="background: {{ $recPayload['gradient'] }};">
                    @if($recPayload['cover'])
                        <img src="{{ $recPayload['cover'] }}"
                             alt="{{ $recPayload['nama'] }}"
                             loading="lazy"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="umkm-fallback-art" style="display: none; background: {{ $recPayload['gradient'] }};">
                            <i class="fas {{ $recPayload['icon'] }}"></i>
                        </div>
                    @else
                        <div class="umkm-fallback-art" style="background: {{ $recPayload['gradient'] }};">
                            <i class="fas {{ $recPayload['icon'] }}"></i>
                        </div>
                    @endif

                    <div class="umkm-thumb-overlay-top">
                        <span class="badge rounded-pill px-2.5 py-1" style="background: rgba(15, 23, 42, 0.78); color: #FFFFFF; font-size: 0.68rem; backdrop-filter: blur(6px);">
                            {{ $recPayload['kategori'] }}
                        </span>
                        <span class="badge rounded-pill px-2 py-1" style="background: rgba(255, 255, 255, 0.92); color: #0F172A; font-size: 0.68rem; font-weight: 800;">
                            <i class="fas fa-star text-warning me-1"></i>{{ $recPayload['rating_avg'] }}
                        </span>
                    </div>
                </div>
                <div class="umkm-rec-body">
                    <h3 class="umkm-rec-name">{{ $recPayload['nama'] }}</h3>
                    <div class="umkm-rec-meta">
                        <span><i class="fas fa-location-dot text-danger me-1"></i>RT {{ $recPayload['rt_number'] }}</span>
                        <span class="umkm-price-tag">{{ $recPayload['min_price_text'] }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif

<!-- 3. KATALOG UTAMA UMKM (MOBILE GOFOOD LIST & DESKTOP 3-COL GRID) -->
<div class="umkm-section-head">
    <h2 class="umkm-section-title">
        <i class="fas fa-store text-success"></i>
        <span>{{ request('kategori') ? 'Kategori: ' . request('kategori') : 'Semua Katalog UMKM' }}</span>
    </h2>
    <span class="umkm-count-pill" id="umkmVisibleCount">{{ $usahas->total() }} Usaha</span>
</div>

<div class="umkm-catalog-grid" id="umkmCatalogGrid">
    @forelse($usahas as $usaha)
        @php
            $payload = $buildUmkmPayload($usaha);
            $searchHaystack = strtolower(
                $usaha->nama . ' ' .
                $usaha->pemilik . ' ' .
                $usaha->kategori . ' ' .
                $usaha->alamat . ' ' .
                $usaha->deskripsi . ' ' .
                $usaha->produks->pluck('nama_produk')->implode(' ')
            );
        @endphp
        <article class="umkm-card umkm-filter-item"
                 data-search="{{ $searchHaystack }}"
                 data-umkm='@json($payload)'
                 onclick="openUmkmDetail(this)">

            <!-- Thumbnail Kiri (Mobile 96x96) / Header Foto (Desktop 160px) -->
            <div class="umkm-card-thumb" style="background: {{ $payload['gradient'] }};">
                @if($payload['cover'])
                    <img src="{{ $payload['cover'] }}"
                         alt="{{ $payload['nama'] }}"
                         loading="lazy"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="umkm-fallback-art" style="display: none; background: {{ $payload['gradient'] }};">
                        <i class="fas {{ $payload['icon'] }}"></i>
                    </div>
                @else
                    <div class="umkm-fallback-art" style="background: {{ $payload['gradient'] }};">
                        <i class="fas {{ $payload['icon'] }}"></i>
                    </div>
                @endif

                <!-- Overlay Desktop: Status Buka/Tutup & Favorit -->
                <div class="umkm-thumb-overlay-top">
                    <span class="umkm-status-pill {{ $payload['is_open'] ? 'open' : 'closed' }}">
                        <i class="fas fa-circle" style="font-size: 0.45rem;"></i>
                        {{ $payload['is_open'] ? 'Buka' : 'Tutup' }}
                    </span>

                    @if(Auth::check())
                        <form action="{{ route('umkm.toggle_favorit', $usaha->id) }}" method="POST" class="d-inline" onclick="event.stopPropagation();">
                            @csrf
                            <button type="submit" class="umkm-fav-btn" title="{{ $usaha->is_favorited ? 'Hapus Favorit' : 'Tambah Favorit' }}">
                                <i class="fas fa-heart {{ $usaha->is_favorited ? 'text-danger' : 'text-secondary' }}" style="font-size: 0.78rem;"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Konten Kanan (Mobile) / Body (Desktop) -->
            <div class="umkm-card-content">
                <!-- Baris 1: Nama Usaha + Badge Buka/Tutup Mobile -->
                <div class="umkm-card-row1">
                    <h3 class="umkm-card-name" title="{{ $payload['nama'] }}">{{ $payload['nama'] }}</h3>
                    <span class="umkm-status-pill umkm-mobile-only-badge {{ $payload['is_open'] ? 'open' : 'closed' }}">
                        {{ $payload['is_open'] ? 'Buka' : 'Tutup' }}
                    </span>
                </div>

                <!-- Baris 2: Kategori & Lokasi Warga -->
                <div class="umkm-card-meta">
                    <span>{{ $payload['kategori'] }}</span>
                    <span>&bull;</span>
                    <span>RT {{ $payload['rt_number'] }}</span>
                    @if($payload['rating_count'] > 0)
                        <span>&bull;</span>
                        <span><i class="fas fa-star text-warning"></i> {{ $payload['rating_avg'] }}</span>
                    @endif
                </div>

                <!-- Baris 3: Deskripsi Singkat (Max 2 Baris) & Harga Mulai -->
                <p class="umkm-card-desc">{{ $payload['deskripsi'] }}</p>

                <div class="umkm-card-price-row">
                    <span class="umkm-price-tag">{{ $payload['min_price_text'] }}</span>
                    <small class="text-muted text-truncate" style="font-size: 0.7rem; max-width: 50%;">
                        <i class="fas fa-user me-1"></i>{{ $payload['pemilik'] }}
                    </small>
                </div>

                <!-- Baris 4: Tombol Aksi Cepat -->
                <div class="umkm-card-actions" onclick="event.stopPropagation();">
                    <button type="button"
                            class="umkm-btn-detail"
                            onclick="openUmkmDetail(this.closest('.umkm-card'))">
                        <i class="fas fa-eye"></i>
                        <span>Lihat Detail</span>
                    </button>

                    @if($payload['has_phone'])
                        <a href="{{ $payload['whatsapp_url'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="umkm-btn-wa">
                            <i class="fab fa-whatsapp"></i>
                            <span>Pesan WA</span>
                        </a>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="card p-5 text-center" style="grid-column: 1 / -1; border-radius: 16px;">
            <div class="mb-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 68px; height: 68px; background: rgba(40,89,67,0.12); color: var(--nx-forest);">
                    <i class="fas fa-store-slash fa-2x"></i>
                </span>
            </div>
            <h5 class="fw-bold mb-1">Tidak Ada UMKM Ditemukan</h5>
            <p class="small text-muted mb-3" style="max-width: 420px; margin: 0 auto;">
                Coba ubah kata kunci pencarian atau pilih kategori lain untuk menemukan usaha warga RW 018.
            </p>
            <div>
                <a href="{{ route('umkm.index') }}" class="btn btn-outline-secondary btn-sm px-3 me-2" style="border-radius: 999px;">
                    <i class="fas fa-rotate-left me-1"></i>Reset Filter
                </a>
                @if(Route::has('umkm.create'))
                    <a href="{{ route('umkm.create') }}" class="btn btn-primary btn-sm px-3" style="border-radius: 999px;">
                        <i class="fas fa-plus me-1"></i>Daftarkan UMKM
                    </a>
                @endif
            </div>
        </div>
    @endforelse
</div>

<!-- Empty State Pencarian Instan JS -->
<div id="umkmInstantEmpty" class="card p-4 text-center mt-3 d-none" style="border-radius: 16px;">
    <i class="fas fa-magnifying-glass fa-2x text-muted mb-2"></i>
    <h6 class="fw-bold mb-1">Usaha tidak ditemukan di halaman ini</h6>
    <p class="small text-muted mb-2">Tekan Enter untuk mencari di seluruh database UMKM RW 018.</p>
    <div>
        <button type="button" class="btn btn-sm btn-primary px-3" style="border-radius: 999px;" onclick="document.getElementById('filterUmkmForm').submit();">
            Cari di Semua Halaman
        </button>
    </div>
</div>

<!-- PAGINASI -->
@if($usahas->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $usahas->links() }}
    </div>
@endif

<!-- 4. MODAL DETAIL UMKM (OTOMATIS BOTTOM SHEET DI MOBILE <= 768px) -->
<div class="modal fade" id="umkmDetailModal" tabindex="-1" aria-labelledby="umkmModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                    <span class="badge rounded-pill px-2.5 py-1" id="umkmModalKategori" style="background: rgba(40,89,67,0.14); color: var(--nx-forest); font-size: 0.72rem;"></span>
                    <span class="umkm-status-pill open" id="umkmModalStatus">Buka</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <!-- Cover Besar -->
                <div id="umkmModalMedia" class="rounded-4 overflow-hidden mb-3 position-relative" style="height: 200px;">
                    <img id="umkmModalImg" src="" alt="" class="w-100 h-100" style="object-fit: cover; display: none;">
                    <div id="umkmModalFallback" class="umkm-fallback-art" style="display: none;">
                        <i id="umkmModalFallbackIcon" class="fas fa-store fa-3x"></i>
                    </div>
                </div>

                <!-- Judul & Rating -->
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <h4 class="fw-bold mb-0" id="umkmModalTitle" style="font-size: 1.2rem;"></h4>
                    <span class="badge bg-warning-subtle text-dark fw-bold px-2.5 py-1 rounded-pill text-nowrap" id="umkmModalRating"></span>
                </div>

                <!-- Info Pemilik, Lokasi & Jam Operasional -->
                <div class="p-3 rounded-3 mb-3 border" style="background: var(--nx-bg, #F8FAF9); border-color: var(--nx-border) !important;">
                    <div class="d-flex flex-column gap-1.5 small">
                        <div><i class="fas fa-user-tie text-success me-2" style="width: 16px;"></i><strong>Pemilik:</strong> <span id="umkmModalPemilik"></span></div>
                        <div><i class="fas fa-location-dot text-danger me-2" style="width: 16px;"></i><strong>Lokasi:</strong> <span id="umkmModalAlamat"></span></div>
                        <div><i class="fas fa-clock text-primary me-2" style="width: 16px;"></i><strong>Jam Buka:</strong> <span id="umkmModalJam"></span></div>
                    </div>
                </div>

                <!-- Deskripsi Lengkap -->
                <div class="mb-3">
                    <h6 class="fw-bold small text-uppercase text-muted mb-1">Tentang Usaha</h6>
                    <p class="small mb-0" id="umkmModalDesc" style="line-height: 1.6;"></p>
                </div>

                <!-- Daftar Menu / Produk -->
                <div id="umkmModalProdukWrap" class="mb-2 d-none">
                    <h6 class="fw-bold small text-uppercase text-muted mb-2">Daftar Menu &amp; Layanan</h6>
                    <div id="umkmModalProdukList" class="d-flex flex-column gap-2"></div>
                </div>
            </div>

            <div class="modal-footer border-top d-flex flex-wrap gap-2 justify-content-between">
                <a href="#" id="umkmModalShowLink" class="btn btn-outline-secondary btn-sm px-3 fw-semibold" style="border-radius: 10px; min-height: 40px; display: inline-flex; align-items: center;">
                    <i class="fas fa-up-right-from-square me-1.5"></i>Halaman Toko
                </a>
                <a href="#" id="umkmModalWaLink" target="_blank" rel="noopener noreferrer" class="btn btn-success flex-grow-1 flex-sm-grow-0 px-4 fw-bold" style="border-radius: 10px; min-height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fab fa-whatsapp me-2 fa-lg"></i>Hubungi / Pesan via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Instant Real-Time Search Filter + Enter for Full Server Search
    const searchInput = document.getElementById('umkmInstantSearch');
    const clearBtn = document.getElementById('btnClearUmkmSearch');
    const cards = document.querySelectorAll('.umkm-filter-item');
    const emptyState = document.getElementById('umkmInstantEmpty');
    const countPill = document.getElementById('umkmVisibleCount');

    const applyInstantFilter = () => {
        if (!searchInput) return;
        const q = searchInput.value.toLowerCase().trim();
        if (clearBtn) clearBtn.style.display = q.length > 0 ? 'block' : 'none';

        let visible = 0;
        cards.forEach(card => {
            const hay = card.dataset.search || '';
            const match = q === '' || hay.includes(q);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        if (countPill && cards.length > 0) {
            countPill.textContent = visible + ' Usaha';
        }
        if (emptyState && cards.length > 0) {
            emptyState.classList.toggle('d-none', visible > 0);
        }
    };

    if (searchInput) {
        searchInput.addEventListener('input', applyInstantFilter);
        if (searchInput.value.trim().length > 0 && clearBtn) {
            clearBtn.style.display = 'block';
        }
    }

    if (clearBtn && searchInput) {
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            applyInstantFilter();
            searchInput.focus();
        });
    }

    // 1b. Auto-Slide Carousel "Rekomendasi UMKM Warga" (Vanilla JS, Pause on Hover/Touch)
    const recCarousel = document.querySelector('.umkm-carousel-track');
    if (recCarousel) {
        let autoSlideTimer = null;
        let touchResumeTimer = null;
        let isHovered = false;
        let isTouching = false;

        const getCardStep = () => {
            const firstCard = recCarousel.querySelector('.umkm-rec-card');
            if (!firstCard) return 299;
            const style = window.getComputedStyle(recCarousel);
            const gap = parseFloat(style.columnGap || style.gap) || 14;
            return Math.round(firstCard.getBoundingClientRect().width + gap);
        };

        const stopAutoSlide = () => {
            if (autoSlideTimer) {
                clearInterval(autoSlideTimer);
                autoSlideTimer = null;
            }
        };

        const startAutoSlide = () => {
            stopAutoSlide();
            if (isHovered || isTouching || document.hidden) return;
            autoSlideTimer = setInterval(() => {
                if (recCarousel.scrollWidth <= recCarousel.clientWidth + 4) return;
                if (recCarousel.scrollLeft + recCarousel.clientWidth >= recCarousel.scrollWidth - 10) {
                    recCarousel.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    recCarousel.scrollBy({ left: getCardStep(), behavior: 'smooth' });
                }
            }, 3500);
        };

        recCarousel.addEventListener('mouseenter', () => {
            isHovered = true;
            stopAutoSlide();
        });

        recCarousel.addEventListener('mouseleave', () => {
            isHovered = false;
            startAutoSlide();
        });

        recCarousel.addEventListener('touchstart', () => {
            isTouching = true;
            stopAutoSlide();
            if (touchResumeTimer) {
                clearTimeout(touchResumeTimer);
                touchResumeTimer = null;
            }
        }, { passive: true });

        const handleTouchEnd = () => {
            isTouching = false;
            if (touchResumeTimer) clearTimeout(touchResumeTimer);
            touchResumeTimer = setTimeout(() => {
                startAutoSlide();
            }, 4000);
        };

        recCarousel.addEventListener('touchend', handleTouchEnd, { passive: true });
        recCarousel.addEventListener('touchcancel', handleTouchEnd, { passive: true });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoSlide();
            } else {
                startAutoSlide();
            }
        });

        startAutoSlide();
    }
});

// 2. Buka Modal Detail UMKM (Bottom Sheet di Mobile)
window.openUmkmDetail = function (el) {
    if (!el || !el.dataset.umkm) return;
    let data;
    try {
        data = JSON.parse(el.dataset.umkm);
    } catch (e) {
        return;
    }

    const modalEl = document.getElementById('umkmDetailModal');
    if (!modalEl) return;

    document.getElementById('umkmModalTitle').textContent = data.nama || '';
    document.getElementById('umkmModalKategori').textContent = data.kategori || 'UMKM';

    const statusEl = document.getElementById('umkmModalStatus');
    statusEl.textContent = data.is_open ? 'Buka' : 'Tutup';
    statusEl.className = 'umkm-status-pill ' + (data.is_open ? 'open' : 'closed');

    document.getElementById('umkmModalRating').innerHTML =
        '<i class="fas fa-star text-warning me-1"></i>' + data.rating_avg + ' (' + data.rating_count + ')';

    document.getElementById('umkmModalPemilik').textContent = data.pemilik;
    document.getElementById('umkmModalAlamat').textContent = 'RT ' + data.rt_number + ' • ' + data.alamat;
    document.getElementById('umkmModalJam').textContent = data.jam_operasional;
    document.getElementById('umkmModalDesc').textContent = data.deskripsi;

    // Cover / Fallback Gradient
    const mediaBox = document.getElementById('umkmModalMedia');
    const imgEl = document.getElementById('umkmModalImg');
    const fallbackEl = document.getElementById('umkmModalFallback');
    const fallbackIcon = document.getElementById('umkmModalFallbackIcon');

    mediaBox.style.background = data.gradient;
    fallbackEl.style.background = data.gradient;
    fallbackIcon.className = 'fas ' + data.icon + ' fa-3x';

    if (data.cover) {
        imgEl.src = data.cover;
        imgEl.alt = data.nama;
        imgEl.style.display = 'block';
        fallbackEl.style.display = 'none';
        imgEl.onerror = function () {
            imgEl.style.display = 'none';
            fallbackEl.style.display = 'flex';
        };
    } else {
        imgEl.style.display = 'none';
        fallbackEl.style.display = 'flex';
    }

    // Daftar Produk / Menu
    const produkWrap = document.getElementById('umkmModalProdukWrap');
    const produkList = document.getElementById('umkmModalProdukList');
    produkList.innerHTML = '';

    if (Array.isArray(data.produks) && data.produks.length > 0) {
        produkWrap.classList.remove('d-none');
        data.produks.forEach(p => {
            const row = document.createElement('div');
            row.className = 'd-flex justify-content-between align-items-center p-2.5 rounded-3 border';
            row.style.borderColor = 'var(--nx-border)';
            row.innerHTML =
                '<div style="min-width:0; padding-right:10px;">' +
                    '<div class="fw-bold small">' + escapeHtml(p.nama) + '</div>' +
                    (p.deskripsi ? '<div class="text-muted" style="font-size:0.74rem;">' + escapeHtml(p.deskripsi) + '</div>' : '') +
                '</div>' +
                '<span class="umkm-price-tag text-nowrap">' + escapeHtml(p.harga) + '</span>';
            produkList.appendChild(row);
        });
    } else {
        produkWrap.classList.add('d-none');
    }

    // Links
    document.getElementById('umkmModalShowLink').href = data.show_url;
    const waLink = document.getElementById('umkmModalWaLink');
    waLink.href = data.whatsapp_url;
    waLink.classList.toggle('d-none', !data.has_phone);

    const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
    modalInstance.show();
};

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
</script>
@endpush
@endsection
