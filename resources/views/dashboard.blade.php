@extends('layouts.app')

@section('title', 'Dashboard')

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between">
        <div>
            <h1 class="m-0">Dashboard</h1>
            <p class="kopim-subtitle mb-0">Ringkasan operasional Koperasi Konsumen Insan Mandiri Jaya</p>
        </div>
        <span class="badge badge-light border px-3 py-2 text-muted mt-2 mt-sm-0">
            <i class="far fa-calendar-alt mr-1 text-teal"></i>
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </span>
    </div>
@endsection

@section('content_body')
    @php
        $s = $stats ?? [
            'trx_anggota' => 0,
            'trx_umum' => 0,
            'trx_total' => 0,
            'trx_count' => 0,
            'po_open' => 0,
            'anggota_aktif' => 0,
            'master_item' => 0,
        ];
    @endphp

    <div class="kopim-hero">
        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <div>
                <span class="badge badge-light px-2 py-1 mb-2" style="color:#0f766e;">
                    <i class="fas fa-user-shield mr-1"></i> {{ Auth::user()->role ?? 'User' }}
                </span>
                <h2 class="font-weight-bold mb-1" style="font-size:1.55rem;">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h2>
                <p class="mb-0" style="opacity:0.9; font-size:0.95rem;">
                    Kelola transaksi belanja anggota, pengadaan, stok barang, dan data keanggotaan dalam satu panel.
                </p>
            </div>
            @can('menu-trx')
                <a href="{{ route('transaksi.form') }}" class="btn btn-light font-weight-bold mt-3 mt-md-0 px-4"
                    style="color:#0f766e;">
                    <i class="fas fa-cash-register mr-1"></i> Mulai Transaksi
                </a>
            @endcan
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-sm-6 mb-3">
            <div class="kopim-stat-card">
                <div class="kopim-stat-icon" style="background:#ccfbf1; color:#0f766e;">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <div class="kopim-stat-label">Total Transaksi Hari Ini </div>
                    <div class="kopim-stat-value">Rp {{ number_format($s['trx_total'], 0, ',', '.') }}</div>
                    <small class="text-muted">{{ $s['trx_count'] }} transaksi tercatat</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-3">
            <div class="kopim-stat-card">
                <div class="kopim-stat-icon" style="background:#dcfce7; color:#15803d;">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="kopim-stat-label">Anggota Aktif</div>
                    <div class="kopim-stat-value">{{ number_format($s['anggota_aktif'], 0, ',', '.') }}</div>
                    <small class="text-muted">Belanja hari ini: Rp {{ number_format($s['trx_anggota'], 0, ',', '.') }}</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-3">
            <div class="kopim-stat-card">
                <div class="kopim-stat-icon" style="background:#fef3c7; color:#b45309;">
                    <i class="fas fa-truck-loading"></i>
                </div>
                <div>
                    <div class="kopim-stat-label">PO Open</div>
                    <div class="kopim-stat-value">{{ number_format($s['po_open'], 0, ',', '.') }}</div>
                    <small class="text-muted">Menunggu pengiriman</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 mb-3">
            <div class="kopim-stat-card">
                <div class="kopim-stat-icon" style="background:#e0f2fe; color:#0369a1;">
                    <i class="fas fa-boxes"></i>
                </div>
                <div>
                    <div class="kopim-stat-label">Master Item</div>
                    <div class="kopim-stat-value">{{ number_format($s['master_item'], 0, ',', '.') }}</div>
                    <small class="text-muted">Total item terdaftar</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-bolt text-warning mr-2"></i>Akses Cepat</h3>
        </div>
        <div class="card-body">
            <div class="row">
                @can('menu-trx')
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('transaksi.form') }}" class="kopim-quick-link">
                            <div class="kopim-stat-icon" style="background:#ccfbf1; color:#0f766e; width:44px; height:44px; font-size:1.1rem;">
                                <i class="fas fa-cash-register"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Form Transaksi</div>
                                <small class="text-muted">Input transaksi &amp; rekap harian</small>
                            </div>
                        </a>
                    </div>
                @endcan

                @can('menu-b2b')
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('b2b.master_item') }}" class="kopim-quick-link">
                            <div class="kopim-stat-icon" style="background:#e0f2fe; color:#0369a1; width:44px; height:44px; font-size:1.1rem;">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Master Item</div>
                                <small class="text-muted">Kelola katalog &amp; harga item</small>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('b2b.purchase_order') }}" class="kopim-quick-link">
                            <div class="kopim-stat-icon" style="background:#ede9fe; color:#6d28d9; width:44px; height:44px; font-size:1.1rem;">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Purchase Order</div>
                                <small class="text-muted">Buat dan pantau PO baru</small>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('b2b.po_open') }}" class="kopim-quick-link">
                            <div class="kopim-stat-icon" style="background:#fef3c7; color:#b45309; width:44px; height:44px; font-size:1.1rem;">
                                <i class="fas fa-truck-loading"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">PO Open / Delivery</div>
                                <small class="text-muted">Proses pengiriman &amp; Telegram</small>
                            </div>
                        </a>
                    </div>
                @endcan

                @can('menu-content-b2b')
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('b2b.inv_sj') }}" class="kopim-quick-link">
                            <div class="kopim-stat-icon" style="background:#fee2e2; color:#b91c1c; width:44px; height:44px; font-size:1.1rem;">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Invoice &amp; Surat Jalan</div>
                                <small class="text-muted">Cetak ulang dokumen PDF</small>
                            </div>
                        </a>
                    </div>
                @endcan

                @can('menu-report')
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('report.stock_barang') }}" class="kopim-quick-link">
                            <div class="kopim-stat-icon" style="background:#f1f5f9; color:#334155; width:44px; height:44px; font-size:1.1rem;">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Stock Barang</div>
                                <small class="text-muted">Pantau &amp; sesuaikan stok barang</small>
                            </div>
                        </a>
                    </div>
                @endcan

                @can('menu-anggota')
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('anggota.list') }}" class="kopim-quick-link">
                            <div class="kopim-stat-icon" style="background:#dcfce7; color:#15803d; width:44px; height:44px; font-size:1.1rem;">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Data Anggota &amp; QR</div>
                                <small class="text-muted">Kelola anggota &amp; cetak kartu QR</small>
                            </div>
                        </a>
                    </div>
                @endcan
            </div>
        </div>
    </div>
@endsection
