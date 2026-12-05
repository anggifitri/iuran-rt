@extends('layouts.app')

@section('title', 'Iuran Warga Saya — NexaNest')

@section('content')
@php
    $user = Auth::user();
    $rtNumberDisplay = $warga->rt_number ?? ($user->rt_number ?? '000');
    $qrisMerchantName = 'KAS RT ' . $rtNumberDisplay . ' RW 018 - NEXANEST';
    $qrisCustomFile = public_path('images/qris-rt-' . $rtNumberDisplay . '.png');
    $qrisCustomUrl = file_exists($qrisCustomFile) ? asset('images/qris-rt-' . $rtNumberDisplay . '.png') : null;
    $bulanTahunIndo = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->locale('id')->translatedFormat('F Y');
@endphp

<style>
    /* Info Banner Tipis 1 Baris */
    .nx-iuran-hint-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 16px;
        border-radius: 12px;
        background: linear-gradient(135deg, #F4F9F6 0%, #EAF4EE 100%);
        border: 1px solid rgba(40, 89, 67, 0.18);
        color: #1E4633;
        font-size: 0.82rem;
        margin-bottom: 20px;
    }

    html.dark .nx-iuran-hint-bar {
        background: rgba(56, 189, 248, 0.1) !important;
        border-color: rgba(56, 189, 248, 0.24) !important;
        color: #CBD5E1 !important;
    }

    /* Checkout Modal: Ringkasan Tagihan */
    .nx-checkout-summary {
        padding: 14px 16px;
        border-radius: 14px;
        background: var(--nx-bg, #F8FAF9);
        border: 1px solid var(--nx-border, #E2E8F0);
        margin-bottom: 16px;
    }

    html.dark .nx-checkout-summary {
        background: rgba(15, 23, 42, 0.7) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    /* Metode Pembayaran Tabs (3 Opsi) */
    .nx-method-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 16px;
    }

    .nx-method-tab {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 10px 8px;
        border-radius: 12px;
        border: 1.5px solid var(--nx-border, #E2E8F0);
        background: var(--nx-white, #FFFFFF);
        color: #475569;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nx-method-tab i {
        font-size: 1.1rem;
    }

    .nx-method-tab:hover {
        border-color: rgba(40, 89, 67, 0.45);
        color: var(--nx-forest, #285943);
    }

    .nx-method-tab.active {
        background: rgba(40, 89, 67, 0.1);
        border-color: var(--nx-forest, #285943);
        color: var(--nx-forest, #285943);
        box-shadow: 0 3px 10px rgba(40, 89, 67, 0.14);
    }

    html.dark .nx-method-tab {
        background: #0F172A !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #94A3B8 !important;
    }

    html.dark .nx-method-tab.active {
        background: rgba(56, 189, 248, 0.16) !important;
        border-color: #38BDF8 !important;
        color: #F8FAFC !important;
        box-shadow: 0 4px 12px rgba(56, 189, 248, 0.2) !important;
    }

    /* Kartu QRIS Putih Bersih (#FFFFFF di Day & Night Mode agar Kamera Mudah Scan) */
    .nx-qris-sheet-card {
        background: #FFFFFF !important;
        color: #0F172A !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 16px !important;
        padding: 16px !important;
        text-align: center;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06) !important;
    }

    .nx-qris-sheet-card * {
        color: #0F172A;
    }

    .nx-qris-qr-frame {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        background: #FFFFFF !important;
        border: 2px solid #E2E8F0 !important;
        border-radius: 14px;
        margin: 10px auto;
        min-width: 212px;
        min-height: 212px;
    }

    .nx-qris-qr-frame canvas,
    .nx-qris-qr-frame img {
        display: block;
        width: 192px !important;
        height: 192px !important;
    }

    /* Kartu Transfer Bank BCA */
    .nx-bca-panel {
        padding: 16px;
        border-radius: 14px;
        background: var(--nx-bg, #F8FAF9);
        border: 1px solid var(--nx-border, #E2E8F0);
    }

    html.dark .nx-bca-panel {
        background: #0F172A !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    .nx-copy-rek-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        border: 1px solid rgba(40, 89, 67, 0.3);
        background: #FFFFFF;
        color: var(--nx-forest, #285943);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .nx-copy-rek-btn:hover {
        background: var(--nx-forest, #285943);
        color: #FFFFFF;
    }

    .nx-copy-rek-btn.copied {
        background: #10B981 !important;
        color: #FFFFFF !important;
        border-color: #10B981 !important;
    }

    html.dark .nx-copy-rek-btn {
        background: rgba(56, 189, 248, 0.14) !important;
        color: #38BDF8 !important;
        border-color: rgba(56, 189, 248, 0.35) !important;
    }

    /* Area Drag / Tap Upload Bukti Pembayaran */
    .nx-upload-dropzone {
        position: relative;
        border: 1.5px dashed rgba(40, 89, 67, 0.35);
        border-radius: 14px;
        padding: 16px;
        text-align: center;
        background: var(--nx-bg, #F8FAF9);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .nx-upload-dropzone:hover,
    .nx-upload-dropzone.dragover {
        border-color: var(--nx-forest, #285943);
        background: var(--nx-mint-soft, #EAF4EB);
    }

    html.dark .nx-upload-dropzone {
        background: #0F172A !important;
        border-color: rgba(56, 189, 248, 0.35) !important;
    }

    html.dark .nx-upload-dropzone:hover,
    html.dark .nx-upload-dropzone.dragover {
        background: rgba(56, 189, 248, 0.1) !important;
        border-color: #38BDF8 !important;
    }

    .nx-upload-dropzone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .nx-upload-preview-row {
        display: none;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 12px;
        border: 1px solid var(--nx-border, #E2E8F0);
        background: var(--nx-white, #FFFFFF);
        margin-top: 10px;
    }

    html.dark .nx-upload-preview-row {
        background: #131B2E !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    .nx-upload-thumb {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid rgba(15, 23, 42, 0.1);
    }
</style>

<!-- HEADER HALAMAN (RINGKAS TANPA TOMBOL DUPLIKAT) -->
<div class="nx-page-header">
    <div>
        <span class="badge rounded-pill mb-2 px-3 py-1" style="background: rgba(40,89,67,0.12); color: var(--nx-forest); font-weight: 700;">
            <i class="fas fa-file-invoice-dollar me-1"></i> Kartu Iuran Digital Keluarga
        </span>
        <h1 class="nx-page-title">Iuran Warga Saya</h1>
        <p class="nx-page-subtitle">Informasi status kewajiban iuran lingkungan, tagihan berjalan, dan riwayat pembayaran keluarga Anda di RT {{ $rtNumberDisplay }}.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="fas fa-chart-line"></i>
            <span>Transparansi Kas Lingkungan</span>
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: var(--nx-mint-soft); border-color: var(--nx-sage); color: var(--nx-forest);">
        <i class="fas fa-check-circle me-2 fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
        <i class="fas fa-exclamation-circle me-2 fs-5"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <strong class="d-block mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Gagal mengirim konfirmasi pembayaran:</strong>
        <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- 1. STATUS RINGKASAN TAGIHAN -->
<div class="row g-3 mb-3">
    <!-- Status Bulan Ini -->
    <div class="col-lg-4 col-md-6">
        <div class="card p-3.5 h-100 {{ $statusTagihan === 'Lunas' ? 'border-success' : 'border-warning' }}" style="background: {{ $statusTagihan === 'Lunas' ? 'var(--nx-mint-soft)' : '#FFFBEB' }};">
            <span class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Status Iuran {{ $bulanTahunIndo }}</span>
            <div class="d-flex align-items-center justify-content-between my-2">
                @if($statusTagihan === 'Lunas')
                    <h3 class="fw-bold mb-0 text-success">
                        <i class="fas fa-check-circle me-1"></i> LUNAS
                    </h3>
                @elseif($statusTagihan === 'Menunggu Konfirmasi')
                    <h3 class="fw-bold mb-0 text-warning">
                        <i class="fas fa-clock me-1"></i> MENUNGGU
                    </h3>
                @else
                    <h3 class="fw-bold mb-0 text-danger">
                        <i class="fas fa-hourglass-half me-1"></i> BELUM BAYAR
                    </h3>
                @endif
                <span class="badge rounded-circle p-2 {{ $statusTagihan === 'Lunas' ? 'bg-success' : 'bg-warning' }} text-white">
                    <i class="fas {{ $statusTagihan === 'Lunas' ? 'fa-shield-check' : 'fa-bell' }} fa-lg"></i>
                </span>
            </div>
            <small class="text-muted">
                {{ $statusTagihan === 'Lunas' ? 'Terima kasih atas partisipasi aktif Anda.' : 'Klik tombol Bayar pada periode tagihan di bawah untuk melunasi via QRIS, BCA, atau Tunai.' }}
            </small>
        </div>
    </div>

    <!-- Total Tunggakan -->
    <div class="col-lg-4 col-md-6">
        <div class="card p-3.5 h-100" style="border-top: 3px solid {{ $totalTunggakan > 0 ? 'var(--nx-danger)' : 'var(--nx-forest)' }};">
            <span class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Akumulasi Tunggakan (6 Bln Terakhir)</span>
            <h3 class="fw-bold my-2" style="color: {{ $totalTunggakan > 0 ? 'var(--nx-danger)' : 'var(--nx-forest)' }};">
                Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
            </h3>
            <small class="text-muted">{{ $totalTunggakan > 0 ? 'Terdapat tagihan yang belum terselesaikan' : 'Semua kewajiban iuran Anda berstatus lunas' }}</small>
        </div>
    </div>

    <!-- Tarif Bulanan -->
    <div class="col-lg-4 col-md-12">
        <div class="card p-3.5 h-100">
            <span class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Tarif Iuran Wajib Lingkungan</span>
            <h3 class="fw-bold my-2" style="color: var(--nx-forest);">
                Rp {{ number_format($standardNominal, 0, ',', '.') }}
                <small class="text-muted fw-normal" style="font-size: 0.85rem;">/ KK / Bulan</small>
            </h3>
            <small class="text-muted">Mencakup kebersihan lingkungan, keamanan 24 jam, dan pemeliharaan fasum.</small>
        </div>
    </div>
</div>

<!-- INFO BANNER RINGKAS 1 BARIS -->
<div class="nx-iuran-hint-bar">
    <i class="fas fa-circle-info flex-shrink-0"></i>
    <span>Pilih periode tagihan di tabel bawah lalu klik <strong>Bayar</strong> untuk melihat <strong>QRIS Kas RT {{ $rtNumberDisplay }}</strong>, <strong>Rekening BCA</strong>, atau konfirmasi pembayaran tunai.</span>
</div>

<!-- 2. TABEL HISTORI 6 BULAN TERAKHIR (SATU PINTU TOMBOL BAYAR) -->
<div class="card overflow-hidden mb-4">
    <div class="card-header p-3.5 bg-white border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="font-size: 1rem;">
                <i class="fas fa-calendar-check text-primary me-2"></i>Status Tagihan 6 Bulan Terakhir
            </h5>
            <small class="text-muted">Riwayat penagihan dan status pembayaran keluarga Anda</small>
        </div>
        <span class="badge rounded-pill px-3 py-1" style="background: var(--nx-mint-soft); color: var(--nx-forest);">
            Rekap 6 Periode
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 25%;">Periode Tagihan</th>
                    <th style="width: 20%;">Nominal Kewajiban</th>
                    <th style="width: 20%;">Status Pembayaran</th>
                    <th style="width: 20%;">Tanggal Pembayaran</th>
                    <th class="pe-4 text-end" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tagihanBulanan as $tb)
                    @php
                        $periodeIndo = \Carbon\Carbon::createFromDate((int) $tb->tahun, (int) $tb->bulan, 1)->locale('id')->translatedFormat('F Y');
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <strong style="color: var(--nx-text);">{{ $periodeIndo }}</strong>
                        </td>
                        <td>
                            <span class="fw-semibold">Rp {{ number_format($tb->nominal, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            @if($tb->status === 'Lunas')
                                <span class="badge rounded-pill px-2.5 py-1" style="background: var(--nx-mint); color: var(--nx-forest); font-size: 0.75rem;">
                                    <i class="fas fa-check-circle me-1"></i>Lunas
                                </span>
                            @elseif($tb->status === 'Menunggu Konfirmasi')
                                <span class="badge rounded-pill px-2.5 py-1 bg-warning text-dark" style="font-size: 0.75rem;">
                                    <i class="fas fa-clock me-1"></i>Menunggu Verifikasi
                                </span>
                            @else
                                <span class="badge rounded-pill px-2.5 py-1" style="background: var(--nx-soft-red); color: var(--nx-danger); font-size: 0.75rem;">
                                    <i class="fas fa-times-circle me-1"></i>Belum Bayar
                                </span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ $tb->tanggal_bayar ? \Carbon\Carbon::parse($tb->tanggal_bayar)->locale('id')->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td class="pe-4 text-end">
                            @if($tb->status === 'Lunas' && $tb->pembayaran_id)
                                <a href="{{ route('iuran.kuitansi', $tb->pembayaran_id) }}" target="_blank" class="btn btn-sm btn-outline-success px-2.5 py-1 d-inline-flex align-items-center gap-1.5">
                                    <i class="fas fa-receipt"></i>
                                    <span>Kuitansi</span>
                                </a>
                            @elseif($tb->status !== 'Lunas')
                                <button type="button"
                                        class="btn btn-sm btn-primary px-3 py-1 fw-bold d-inline-flex align-items-center gap-1.5"
                                        onclick='openCheckoutIuran({{ (int) $tb->bulan }}, {{ (int) $tb->tahun }}, {{ (int) $tb->nominal }}, @json($periodeIndo))'>
                                    <i class="fas fa-wallet"></i>
                                    <span>Bayar</span>
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- 3. RIWAYAT PEMBAYARAN TERCATAT -->
<div class="card overflow-hidden">
    <div class="card-header p-3.5 bg-white border-bottom">
        <h5 class="fw-bold mb-0" style="font-size: 1rem;">
            <i class="fas fa-history text-primary me-2"></i>Histori Pembayaran Terverifikasi di Kas Lingkungan
        </h5>
        <small class="text-muted">Catatan transaksi pembayaran keluarga yang telah disahkan dan masuk kas</small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Uraian / Keterangan</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th class="pe-4 text-end">Kuitansi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayatPembayaran as $rp)
                    <tr>
                        <td class="ps-4 font-monospace small fw-bold text-muted">
                            {{ $rp->nomor_transaksi_formatted }}
                        </td>
                        <td class="small fw-semibold text-muted">
                            {{ $rp->tanggal ? $rp->tanggal->locale('id')->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td>
                            <strong class="d-block" style="color: var(--nx-text); font-size: 0.88rem;">{{ $rp->keterangan }}</strong>
                            <small class="text-muted">{{ $rp->kategori }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $rp->metode_pembayaran ?: 'Tunai' }}</span>
                        </td>
                        <td>
                            <strong class="text-success">Rp {{ number_format($rp->jumlah, 0, ',', '.') }}</strong>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('iuran.kuitansi', $rp->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary px-2.5 py-1 d-inline-flex align-items-center gap-1.5">
                                <i class="fas fa-print"></i>
                                <span>Cetak</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted small">
                            Belum ada riwayat transaksi pembayaran terverifikasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- CHECKOUT MODAL SATU PINTU (OTOMATIS BOTTOM SHEET DI MOBILE <= 768px) -->
<div class="modal fade" id="modalCheckoutIuran" tabindex="-1" aria-labelledby="checkoutModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" action="{{ route('iuran.bayar') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" id="formCheckoutIuran">
            @csrf
            <input type="hidden" name="warga_id" value="{{ $warga->id ?? '' }}">
            <input type="hidden" name="bulan" id="checkoutBulan" value="{{ $bulan }}">
            <input type="hidden" name="tahun" id="checkoutTahun" value="{{ $tahun }}">
            <input type="hidden" name="amount_paid" id="checkoutAmount" value="{{ (int) $standardNominal }}">
            <input type="hidden" name="payment_method" id="checkoutMethod" value="QRIS">
            <input type="hidden" name="payment_date" value="{{ date('Y-m-d') }}">

            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold d-inline-flex align-items-center gap-2" id="checkoutModalTitle" style="font-size: 1.02rem;">
                    <i class="fas fa-shield-check text-success"></i>
                    <span>Pembayaran Iuran Warga</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <!-- 1. RINGKASAN TAGIHAN TERKUNCI -->
                <div class="nx-checkout-summary">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 pb-2 border-bottom" style="border-color: var(--nx-border) !important;">
                        <div>
                            <small class="text-muted d-block" style="font-size: 0.7rem; text-transform: uppercase; font-weight: 700;">Periode Tagihan</small>
                            <strong class="fs-6" id="checkoutPeriodeLabel" style="color: var(--nx-text);">{{ $bulanTahunIndo }}</strong>
                        </div>
                        <div class="text-end">
                            <small class="text-muted d-block" style="font-size: 0.7rem; text-transform: uppercase; font-weight: 700;">Total Bayar</small>
                            <strong class="fs-5" id="checkoutNominalLabel" style="color: var(--nx-forest);">Rp {{ number_format($standardNominal, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between gap-2 small text-muted" style="font-size: 0.76rem;">
                        <span><i class="fas fa-user me-1"></i>{{ $warga->nama ?? $user->name }}</span>
                        <span><i class="fas fa-location-dot me-1"></i>RT {{ $rtNumberDisplay }} &bull; Blok {{ $warga->blok_rumah ?? '-' }}</span>
                    </div>
                </div>

                <!-- 2. PILIH METODE PEMBAYARAN -->
                <label class="form-label small fw-bold mb-2">Pilih Metode Pembayaran</label>
                <div class="nx-method-grid" role="tablist" aria-label="Pilih Metode Pembayaran">
                    <button type="button" class="nx-method-tab active" data-method="QRIS" onclick="selectCheckoutMethod('QRIS')">
                        <i class="fas fa-qrcode"></i>
                        <span>QRIS</span>
                    </button>
                    <button type="button" class="nx-method-tab" data-method="Transfer Bank" onclick="selectCheckoutMethod('Transfer Bank')">
                        <i class="fas fa-building-columns"></i>
                        <span>Transfer BCA</span>
                    </button>
                    <button type="button" class="nx-method-tab" data-method="Tunai" onclick="selectCheckoutMethod('Tunai')">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Tunai RT</span>
                    </button>
                </div>

                <!-- PANEL OPSI A: QRIS -->
                <div id="panelMethodQris" class="mb-3">
                    <div class="nx-qris-sheet-card">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2" style="border-color: #E2E8F0 !important;">
                            <div class="text-start">
                                <div class="fw-black d-inline-flex align-items-center gap-1.5" style="font-size: 1.05rem; letter-spacing: 0.05em; color: #0F172A !important;">
                                    <span style="display: inline-block; width: 9px; height: 9px; border-radius: 3px; background: #DC2626;"></span>
                                    <span>QRIS</span>
                                </div>
                                <div style="font-size: 0.65rem; color: #475569 !important; font-weight: 600;">Standar Pembayaran Nasional</div>
                            </div>
                            <span class="badge rounded-pill px-2.5 py-1" style="background: #EAF4EB !important; color: #1E4633 !important; font-size: 0.68rem; font-weight: 700;">
                                RW 018 Resmi
                            </span>
                        </div>

                        <div class="fw-bold" style="font-size: 0.9rem; color: #0F172A !important;">{{ $qrisMerchantName }}</div>
                        <div class="font-monospace" style="font-size: 0.68rem; color: #64748B !important;">
                            NMID: ID1026018{{ str_pad(preg_replace('/[^0-9]/', '', $rtNumberDisplay), 3, '0', STR_PAD_LEFT) }}8820
                        </div>

                        <div class="nx-qris-qr-frame" id="qrisQrContainer">
                            @if($qrisCustomUrl)
                                <img src="{{ $qrisCustomUrl }}" alt="QRIS {{ $qrisMerchantName }}" id="qrisStaticImg">
                            @endif
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top" style="border-color: #E2E8F0 !important;">
                            <span style="font-size: 0.72rem; color: #475569 !important;">Scan via GoPay, OVO, DANA, ShopeePay, m-Banking</span>
                            <button type="button" class="btn btn-sm btn-outline-dark fw-bold d-inline-flex align-items-center gap-1.5 px-3 py-1" style="border-radius: 999px; font-size: 0.74rem;" onclick="downloadQrisPng()">
                                <i class="fas fa-download"></i>
                                <span>Unduh QRIS</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PANEL OPSI B: TRANSFER BANK BCA -->
                <div id="panelMethodBca" class="mb-3 d-none">
                    <div class="nx-bca-panel">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="badge bg-primary-subtle text-primary fw-bold px-2.5 py-1 rounded-pill" style="font-size: 0.72rem;">
                                BCA &bull; Bank Central Asia
                            </span>
                            <span class="small text-muted" style="font-size: 0.72rem;">Rekening Resmi RT {{ $rtNumberDisplay }}</span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 my-2">
                            <div class="font-monospace fw-bold fs-5" style="color: var(--nx-forest); letter-spacing: 0.04em;">
                                8820-1928-4491
                            </div>
                            <button type="button" class="nx-copy-rek-btn" id="btnCopyRekening" onclick="copyRekeningRt()">
                                <i class="far fa-copy"></i>
                                <span>Salin</span>
                            </button>
                        </div>
                        <div class="small text-muted" style="font-size: 0.78rem;">
                            Atas Nama: <strong style="color: var(--nx-text);">Bendahara Kas RT {{ $rtNumberDisplay }} (RW 018)</strong><br>
                            Cantumkan No. Rumah &amp; Periode Bulan pada berita transfer.
                        </div>
                    </div>
                </div>

                <!-- PANEL OPSI C: TUNAI KE BENDAHARA -->
                <div id="panelMethodTunai" class="mb-3 d-none">
                    <div class="nx-bca-panel">
                        <div class="d-flex align-items-start gap-2.5">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width: 38px; height: 38px; background: rgba(16, 185, 129, 0.14); color: #059669;">
                                <i class="fas fa-hand-holding-dollar"></i>
                            </span>
                            <div class="small" style="line-height: 1.55;">
                                <strong class="d-block mb-1" style="color: var(--nx-text);">Pembayaran Tunai ke Bendahara RT {{ $rtNumberDisplay }}</strong>
                                <span class="text-muted">
                                    Serahkan uang tunai sesuai nominal tagihan langsung kepada Bendahara RT {{ $rtNumberDisplay }}. Klik tombol konfirmasi di bawah agar tercatat sebagai antrean, dan status akan diperbarui menjadi <strong>Lunas</strong> setelah diterima Bendahara.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. AREA UPLOAD BUKTI TERINTEGRASI (WAJIB UNTUK QRIS & TRANSFER, OPSIONAL/SEMBUNYI UNTUK TUNAI) -->
                <div id="checkoutProofWrap" class="mb-3">
                    <label class="form-label small fw-bold mb-1.5">
                        Upload Bukti Pembayaran <span class="text-danger">*</span>
                    </label>
                    <div class="nx-upload-dropzone" id="checkoutDropzone">
                        <input type="file" name="proof_image" id="checkoutProofInput" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
                        <i class="fas fa-cloud-arrow-up fa-lg mb-1" style="color: var(--nx-forest);"></i>
                        <div class="fw-bold small" style="color: var(--nx-text);">Ketuk atau seret bukti transfer / screenshot QRIS</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Format JPG, PNG, atau PDF (maks. 4 MB)</div>
                    </div>

                    <!-- Preview File Terpilih -->
                    <div class="nx-upload-preview-row" id="checkoutProofPreview">
                        <img src="" alt="Preview bukti" class="nx-upload-thumb d-none" id="checkoutPreviewImg">
                        <span class="d-none align-items-center justify-content-center rounded-2 flex-shrink-0" id="checkoutPreviewPdfIcon" style="width: 48px; height: 48px; background: rgba(239, 68, 68, 0.12); color: #DC2626;">
                            <i class="fas fa-file-pdf fa-lg"></i>
                        </span>
                        <div style="min-width: 0; flex: 1;">
                            <div class="fw-bold small text-truncate" id="checkoutPreviewName"></div>
                            <small class="text-muted" id="checkoutPreviewSize" style="font-size: 0.72rem;"></small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1" style="font-size: 0.72rem;" onclick="clearCheckoutFile()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <!-- 4. CATATAN OPSIONAL -->
                <div class="mb-1">
                    <label class="form-label small fw-bold mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" id="checkoutNotes" class="form-control form-control-sm" placeholder="Contoh: Bayar via GoPay / m-BCA a.n {{ $warga->nama ?? $user->name }}">
                </div>
            </div>

            <div class="modal-footer border-top d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-secondary px-3 fw-semibold" style="border-radius: 10px;" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4 fw-bold d-inline-flex align-items-center gap-2" style="border-radius: 10px;">
                    <i class="fas fa-paper-plane"></i>
                    <span>Kirim Konfirmasi Pembayaran</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
const NEXA_MERCHANT_NAME = @json($qrisMerchantName);
const NEXA_RT_DISPLAY = @json($rtNumberDisplay);
const NEXA_WARGA_NAME = @json($warga->nama ?? $user->name);

let currentCheckoutState = {
    bulan: {{ (int) $bulan }},
    tahun: {{ (int) $tahun }},
    nominal: {{ (int) $standardNominal }},
    periode: @json($bulanTahunIndo),
};

// 1. Buka Checkout Modal Satu Pintu dari Tombol "Bayar" di Tabel Tagihan
function openCheckoutIuran(bulan, tahun, nominal, periodeLabel) {
    currentCheckoutState = { bulan, tahun, nominal, periode: periodeLabel };

    document.getElementById('checkoutBulan').value = bulan;
    document.getElementById('checkoutTahun').value = tahun;
    document.getElementById('checkoutAmount').value = nominal;
    document.getElementById('checkoutPeriodeLabel').textContent = periodeLabel;
    document.getElementById('checkoutNominalLabel').textContent = 'Rp ' + Number(nominal).toLocaleString('id-ID');

    clearCheckoutFile();
    selectCheckoutMethod('QRIS');
    renderCheckoutQris();

    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCheckoutIuran')).show();
}

// 2. Pilih Metode Pembayaran (QRIS / Transfer Bank / Tunai)
function selectCheckoutMethod(method) {
    document.getElementById('checkoutMethod').value = method;

    document.querySelectorAll('.nx-method-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.method === method);
    });

    document.getElementById('panelMethodQris').classList.toggle('d-none', method !== 'QRIS');
    document.getElementById('panelMethodBca').classList.toggle('d-none', method !== 'Transfer Bank');
    document.getElementById('panelMethodTunai').classList.toggle('d-none', method !== 'Tunai');

    const proofWrap = document.getElementById('checkoutProofWrap');
    const proofInput = document.getElementById('checkoutProofInput');

    if (method === 'Tunai') {
        proofWrap.classList.add('d-none');
        proofInput.required = false;
    } else {
        proofWrap.classList.remove('d-none');
        proofInput.required = true;
    }
}

// 3. Generate QR Code Tajam Dinamis Sesuai Periode & Nominal
function renderCheckoutQris() {
    const container = document.getElementById('qrisQrContainer');
    if (!container || document.getElementById('qrisStaticImg')) return;

    const { bulan, tahun, nominal } = currentCheckoutState;
    const payload = `NEXANEST-QRIS|MERCHANT:${NEXA_MERCHANT_NAME}|NOMINAL:${nominal}|PERIODE:${String(bulan).padStart(2, '0')}-${tahun}|REK:882019284491|WARGA:${NEXA_WARGA_NAME}`;

    container.innerHTML = '';

    if (typeof QRCode !== 'undefined') {
        new QRCode(container, {
            text: payload,
            width: 192,
            height: 192,
            colorDark: '#0F172A',
            colorLight: '#FFFFFF',
            correctLevel: QRCode.CorrectLevel.H
        });
    } else {
        const c = document.createElement('canvas');
        c.width = 192;
        c.height = 192;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, 192, 192);
        ctx.fillStyle = '#0F172A';
        ctx.font = 'bold 13px monospace';
        ctx.textAlign = 'center';
        ctx.fillText('QRIS KAS RT', 96, 88);
        ctx.font = '12px monospace';
        ctx.fillText('8820-1928-4491', 96, 110);
        container.appendChild(c);
    }
}

// 4. Unduh QRIS sebagai PNG Tajam
function downloadQrisPng() {
    const container = document.getElementById('qrisQrContainer');
    if (!container) return;
    const sourceEl = container.querySelector('canvas') || container.querySelector('img');
    if (!sourceEl) return;

    const out = document.createElement('canvas');
    out.width = 600;
    out.height = 760;
    const ctx = out.getContext('2d');

    ctx.fillStyle = '#FFFFFF';
    ctx.fillRect(0, 0, out.width, out.height);

    ctx.fillStyle = '#1E4633';
    ctx.fillRect(0, 0, out.width, 112);

    ctx.fillStyle = '#FFFFFF';
    ctx.font = 'bold 34px sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('QRIS • NEXANEST RW 018', 300, 56);

    ctx.fillStyle = '#DCEBDD';
    ctx.font = '600 18px sans-serif';
    ctx.fillText('Standar Pembayaran Nasional', 300, 88);

    ctx.fillStyle = '#0F172A';
    ctx.font = 'bold 24px sans-serif';
    ctx.fillText(NEXA_MERCHANT_NAME, 300, 162);

    ctx.fillStyle = '#475569';
    ctx.font = '600 18px sans-serif';
    ctx.fillText('Periode: ' + currentCheckoutState.periode, 300, 192);

    ctx.strokeStyle = '#CBD5E1';
    ctx.lineWidth = 3;
    ctx.strokeRect(125, 214, 350, 350);
    ctx.drawImage(sourceEl, 145, 234, 310, 310);

    ctx.fillStyle = '#1E4633';
    ctx.font = 'bold 28px sans-serif';
    ctx.fillText('Rp ' + Number(currentCheckoutState.nominal).toLocaleString('id-ID'), 300, 622);

    ctx.fillStyle = '#475569';
    ctx.font = '18px sans-serif';
    ctx.fillText('Scan via GoPay, OVO, DANA, ShopeePay, atau Mobile Banking', 300, 666);

    ctx.fillStyle = '#64748B';
    ctx.font = '15px monospace';
    ctx.fillText('Rek. BCA 8820-1928-4491 • Bendahara Kas RT ' + NEXA_RT_DISPLAY, 300, 706);

    const link = document.createElement('a');
    link.download = `QRIS-Kas-RT-${NEXA_RT_DISPLAY}-${currentCheckoutState.periode.replace(/\s+/g, '-')}.png`;
    link.href = out.toDataURL('image/png');
    link.click();
}

// 5. Salin Nomor Rekening BCA
function copyRekeningRt() {
    const rawRek = '882019284491';
    const btn = document.getElementById('btnCopyRekening');
    const feedback = () => {
        if (!btn) return;
        btn.classList.add('copied');
        btn.innerHTML = '<i class="fas fa-check"></i><span>Tersalin!</span>';
        setTimeout(() => {
            btn.classList.remove('copied');
            btn.innerHTML = '<i class="far fa-copy"></i><span>Salin</span>';
        }, 2000);
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(rawRek).then(feedback).catch(() => fallbackCopy(rawRek, feedback));
    } else {
        fallbackCopy(rawRek, feedback);
    }
}

function fallbackCopy(text, onDone) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    document.body.removeChild(ta);
    if (typeof onDone === 'function') onDone();
}

// 6. Preview File Upload Bukti Pembayaran
function clearCheckoutFile() {
    const input = document.getElementById('checkoutProofInput');
    const previewRow = document.getElementById('checkoutProofPreview');
    const img = document.getElementById('checkoutPreviewImg');
    const pdfIcon = document.getElementById('checkoutPreviewPdfIcon');

    if (input) input.value = '';
    if (previewRow) previewRow.style.display = 'none';
    if (img) { img.src = ''; img.classList.add('d-none'); }
    if (pdfIcon) pdfIcon.classList.add('d-none');
}

document.addEventListener('DOMContentLoaded', function () {
    const proofInput = document.getElementById('checkoutProofInput');
    const dropzone = document.getElementById('checkoutDropzone');
    const previewRow = document.getElementById('checkoutProofPreview');
    const previewImg = document.getElementById('checkoutPreviewImg');
    const previewPdf = document.getElementById('checkoutPreviewPdfIcon');
    const previewName = document.getElementById('checkoutPreviewName');
    const previewSize = document.getElementById('checkoutPreviewSize');

    if (proofInput) {
        proofInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) {
                clearCheckoutFile();
                return;
            }
            previewName.textContent = file.name;
            previewSize.textContent = (file.size / 1024).toFixed(0) + ' KB';
            previewRow.style.display = 'flex';

            if (file.type && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('d-none');
                    previewPdf.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                previewImg.classList.add('d-none');
                previewPdf.classList.remove('d-none');
                previewPdf.style.display = 'inline-flex';
            }
        });
    }

    if (dropzone) {
        ['dragenter', 'dragover'].forEach(ev => {
            dropzone.addEventListener(ev, () => dropzone.classList.add('dragover'));
        });
        ['dragleave', 'drop'].forEach(ev => {
            dropzone.addEventListener(ev, () => dropzone.classList.remove('dragover'));
        });
    }
});
</script>
@endpush
