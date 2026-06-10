<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Billing PS Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: #e5e7eb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #020617;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
            z-index: 1000;
        }

        .sidebar h3 {
            color: #22c55e;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1e293b;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 24px;
        }

        .summary-card,
        .content-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 18px;
            padding: 20px;
        }

        .tv-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 18px;
            padding: 18px;
            min-height: 220px;
            transition: 0.2s;
        }

        .tv-card:hover {
            transform: translateY(-2px);
            border-color: #22c55e;
        }

        .status-badge {
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-kosong {
            background: #14532d;
            color: #bbf7d0;
        }

        .status-berjalan {
            background: #1d4ed8;
            color: #dbeafe;
        }

        .status-belum {
            background: #7f1d1d;
            color: #fecaca;
        }

        .timer {
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .btn-action {
            border-radius: 10px;
            font-size: 13px;
        }

        .modal-content {
            background: #1e293b;
            color: #e5e7eb;
            border: 1px solid #334155;
        }

        .form-control,
        .form-select {
            background: #0f172a;
            color: white;
            border: 1px solid #475569;
        }

        .form-control:focus,
        .form-select:focus {
            background: #0f172a;
            color: white;
            border-color: #22c55e;
            box-shadow: none;
        }

        /* Responsive HP Dashboard */
        @media (max-width: 768px) {
            html,
            body {
                width: 100%;
                max-width: 100%;
                overflow-x: hidden;
            }

            body {
                font-size: 14px;
            }

            .sidebar {
                position: sticky;
                top: 0;
                width: 100%;
                min-height: auto;
                padding: 12px;
                overflow-x: auto;
                white-space: nowrap;
                border-bottom: 1px solid #334155;
            }

            .sidebar h3 {
                margin-bottom: 10px;
                font-size: 22px;
                text-align: center;
            }

            .sidebar a {
                display: inline-block;
                margin: 4px;
                padding: 9px 12px;
                font-size: 13px;
                border-radius: 999px;
                background: #0f172a;
                white-space: nowrap;
            }

            .sidebar a.active {
                background: #22c55e;
                color: #020617;
                font-weight: bold;
            }

            .main-content {
                margin-left: 0;
                padding: 14px;
            }

            .main-content > .d-flex.justify-content-between {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 12px;
            }

            .main-content > .d-flex.justify-content-between .text-end {
                width: 100%;
                text-align: left !important;
            }

            .main-content > .d-flex.justify-content-between .text-end .btn {
                width: 100%;
            }

            .summary-card,
            .content-card,
            .tv-card {
                border-radius: 14px;
                padding: 14px;
            }

            .tv-card {
                min-height: auto;
            }

            .tv-card:hover {
                transform: none;
            }

            .timer {
                font-size: 24px;
            }

            .btn-action {
                font-size: 12px;
                padding: 8px 10px;
            }

            .modal-dialog {
                margin: 10px;
            }

            .modal-content {
                border-radius: 16px;
            }

            .modal-footer {
                gap: 8px;
            }

            .modal-footer .btn {
                flex: 1 1 auto;
            }

            .content-card {
                overflow-x: auto;
            }

            .table {
                font-size: 12px;
                min-width: 680px;
            }

            .row {
                margin-left: -6px;
                margin-right: -6px;
            }

            .row > * {
                padding-left: 6px;
                padding-right: 6px;
            }

            h2 {
                font-size: 22px;
            }

            h3 {
                font-size: 20px;
            }

            h4 {
                font-size: 20px;
            }

            small {
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .sidebar a {
                font-size: 12px;
                padding: 8px 10px;
            }

            .main-content {
                padding: 10px;
            }

            .summary-card,
            .content-card,
            .tv-card {
                padding: 12px;
            }

            .timer {
                font-size: 22px;
            }

            .status-badge {
                font-size: 11px;
                padding: 5px 8px;
            }

            .modal-footer {
                flex-direction: column;
            }

            .modal-footer .btn {
                width: 100%;
            }
        }

    </style>
</head>

<body>

<div class="sidebar">
    <h3>GAME OVER</h3>

    <a href="/dashboard" class="active">Dashboard</a>
    <a href="/billing-aktif">Billing Aktif</a>
    <a href="/belum-bayar">Belum Bayar</a>
    <a href="/laporan">Laporan</a>
    <a href="/penjualan-produk">Penjualan Produk</a>
    <a href="/admin/paket">Admin Paket</a>
    <a href="/admin/produk">Admin Produk</a>
    <a href="#">Logout</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Dashboard Billing PS</h2>
            <small class="text-secondary">Kelola TV, paket PS, makanan/minuman, dan pembayaran</small>
        </div>

        <div class="text-end">
            <div>{{ date('d M Y') }}</div>
            <small class="text-secondary">Kasir: Admin</small>

            <div class="mt-2">
                <button class="btn btn-primary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#penjualanProdukModal">
                    Penjualan Produk
                </button>
            </div>
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="summary-card">
                <small class="text-secondary">Pendapatan Hari Ini</small>
                <h4 class="mt-2">Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }}</h4>

                <div class="mt-2 small text-secondary">
                    PS: Rp{{ number_format($pendapatanBillingHariIni, 0, ',', '.') }}<br>
                    Produk: Rp{{ number_format($pendapatanProdukHariIni, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="summary-card">
                <small class="text-secondary">TV Kosong</small>
                <h4 class="mt-2">{{ $tvKosong }}</h4>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="summary-card">
                <small class="text-secondary">Sedang Berjalan</small>
                <h4 class="mt-2">{{ $billingBerjalan }}</h4>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="summary-card">
                <small class="text-secondary">Belum Bayar</small>
                <h4 class="mt-2">{{ $billingBelumBayar }}</h4>
            </div>
        </div>
    </div>

    <!-- Grid TV -->
    <div class="row">
        @foreach ($tvs as $tv)
            @php
                $idTv = $tv['id_tv'];
                $namaTv = $tv['nama_tv'];
                $tvConsoles = $consolesByTv[$idTv] ?? [];
                $consoleNames = collect($tvConsoles)->pluck('jenis_console')->implode(' / ');
            @endphp

            <div class="col-md-4 mb-4">
                <div class="tv-card" id="card-{{ $idTv }}">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 class="mb-1">{{ $namaTv }}</h4>
                            <small class="text-secondary" id="console-label-{{ $idTv }}">
                                Console: {{ $consoleNames ?: '-' }}
                            </small>
                        </div>

                        <span class="status-badge status-kosong" id="status-{{ $idTv }}">Kosong</span>
                    </div>

                    <div class="mb-3">
                        <small class="text-secondary" id="mode-label-{{ $idTv }}">Status Billing</small>
                        <div class="timer" id="timer-{{ $idTv }}">--:--:--</div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Billing PS</span>
                            <strong id="total-ps-{{ $idTv }}">Rp0</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Makanan</span>
                            <strong id="total-makanan-{{ $idTv }}">Rp0</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Total</span>
                            <strong id="total-tagihan-{{ $idTv }}">Rp0</strong>
                        </div>
                    </div>

                    <div id="actions-{{ $idTv }}">
                        <button
                            class="btn btn-success w-100 btn-action"
                            data-bs-toggle="modal"
                            data-bs-target="#mulaiBillingModal"
                            onclick='setTv(
                                @json($idTv),
                                @json($namaTv),
                                @json($tvConsoles)
                            )'>
                            Mulai Billing
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Mulai Billing -->
<div class="modal fade" id="mulaiBillingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title">Mulai Billing</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">TV</label>
                        <input type="text" id="tvLabel" class="form-control" readonly>
                        <input type="hidden" id="idTv">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Console</label>
                        <select class="form-select" id="consoleSelect">
                            <option value="PS4">PS4</option>
                            <option value="PS5">PS5</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Billing</label>
                        <select class="form-select" id="jenisBilling" onchange="togglePaket()">
                            <option value="Paket">Paket</option>
                            <option value="Personal">Personal</option>
                        </select>
                    </div>

                    <div class="mb-3" id="paketWrapper">
                        <label class="form-label">Paket</label>
                        <select class="form-select" id="paketSelect">
                            @foreach ($pakets as $paket)
                                @if (($paket['tipe'] ?? '') == 'Paket')
                                    <option
                                        value="{{ $paket['id_paket'] }}"
                                        data-nama="{{ $paket['nama_paket'] }}"
                                        data-durasi="{{ $paket['durasi_menit'] }}"
                                        data-harga-ps4="{{ $paket['harga_ps4'] }}"
                                        data-harga-ps5="{{ $paket['harga_ps5'] }}">
                                        {{ $paket['nama_paket'] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control" placeholder="Opsional">
                    </div>

                    <div class="alert alert-info">
                        Jika disimpan, billing akan masuk ke sheet Billing_Aktif.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" onclick="mulaiBilling()">
                        Mulai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Pesanan -->
<div class="modal fade" id="tambahPesananModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pesanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="pesananIdTv">

                    <div class="mb-3">
                        <label class="form-label">TV</label>
                        <input type="text" id="pesananTvLabel" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Produk</label>
                        <select class="form-select" id="produkSelect">
                            @foreach ($produks as $produk)
                                @php
                                    $stok = (int) ($produk['stok'] ?? 0);
                                @endphp

                                <option
                                    value="{{ $produk['id_produk'] }}"
                                    data-nama="{{ $produk['nama_produk'] }}"
                                    data-harga="{{ $produk['harga'] }}"
                                    data-stok="{{ $stok }}"
                                    {{ $stok <= 0 ? 'disabled' : '' }}>
                                    {{ $produk['nama_produk'] }} - Rp{{ number_format((int) $produk['harga'], 0, ',', '.') }}
                                    | Stok: {{ $stok }}
                                    {{ $stok <= 0 ? '(Habis)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" id="qtyProduk" class="form-control" value="1" min="1">
                    </div>

                    <div class="alert alert-info mb-0">
                        Pesanan akan masuk ke Billing_Aktif dan stok produk otomatis berkurang.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" onclick="simpanPesanan()">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bayar Semua -->
<div class="modal fade" id="bayarModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="bayarIdTv">

                <div class="mb-3">
                    <label class="form-label">TV</label>
                    <input type="text" id="bayarTvLabel" class="form-control" readonly>
                </div>

                <div class="mb-2 d-flex justify-content-between">
                    <span>Billing PS</span>
                    <strong id="bayarTotalPs">Rp0</strong>
                </div>

                <div class="mb-2 d-flex justify-content-between">
                    <span>Makanan/Minuman</span>
                    <strong id="bayarTotalMakanan">Rp0</strong>
                </div>

                <hr>

                <div class="mb-3 d-flex justify-content-between">
                    <span>Total Tagihan</span>
                    <strong id="bayarTotalTagihan">Rp0</strong>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Bayar</label>
                    <select id="metodeBayar" class="form-select">
                        <option value="Cash">Cash</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer">Transfer</option>
                    </select>
                </div>

                <div class="alert alert-success mb-0">
                    Jika dikonfirmasi, data nanti akan masuk ke Billing_Lunas dan TV kembali kosong.
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                <button class="btn btn-success" onclick="prosesBayar()">
                    Konfirmasi Lunas
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Akhiri Billing -->
<div class="modal fade" id="akhiriModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Akhiri Billing</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="akhiriIdTv">

                <div class="mb-3">
                    <label class="form-label">TV</label>
                    <input type="text" id="akhiriTvLabel" class="form-control" readonly>
                </div>

                <div class="mb-2 d-flex justify-content-between">
                    <span>Mode</span>
                    <strong id="akhiriMode">-</strong>
                </div>

                <div class="mb-2 d-flex justify-content-between">
                    <span>Total PS</span>
                    <strong id="akhiriTotalPs">Rp0</strong>
                </div>

                <div class="mb-2 d-flex justify-content-between">
                    <span>Makanan/Minuman</span>
                    <strong id="akhiriTotalMakanan">Rp0</strong>
                </div>

                <hr>

                <div class="mb-3 d-flex justify-content-between">
                    <span>Total Tagihan</span>
                    <strong id="akhiriTotalTagihan">Rp0</strong>
                </div>

                <div class="alert alert-warning mb-0">
                    Jika belum dibayar, status TV akan menjadi Belum Bayar.
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>

                <button class="btn btn-warning" onclick="prosesAkhiriBelumBayar()">
                    Akhiri Belum Bayar
                </button>

                <button class="btn btn-success" onclick="prosesAkhiriLunas()">
                    Akhiri & Lunas
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Batal Transaksi -->
<div class="modal fade" id="batalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Batal Transaksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="batalIdTv">

                <div class="mb-3">
                    <label class="form-label">TV</label>
                    <input type="text" id="batalTvLabel" class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alasan Batal</label>
                    <select id="alasanBatal" class="form-select">
                        <option value="Mati lampu">Mati lampu</option>
                        <option value="Salah input">Salah input</option>
                        <option value="Pelanggan batal">Pelanggan batal</option>
                        <option value="TV/PS error">TV/PS error</option>
                        <option value="Pindah TV">Pindah TV</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea id="catatanBatal" class="form-control" rows="3" placeholder="Opsional"></textarea>
                </div>

                <div class="alert alert-danger mb-0">
                    Data batal tidak masuk pendapatan, tetapi nanti akan dicatat ke Billing_Batal.
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                <button class="btn btn-danger" onclick="prosesBatal()">
                    Ya, Batalkan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Penjualan Produk Langsung -->
<div class="modal fade" id="penjualanProdukModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title">Penjualan Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label">Produk</label>
                            <select class="form-select" id="produkLangsungSelect">
                                @foreach ($produks as $produk)
                                    @php
                                        $stok = (int) ($produk['stok'] ?? 0);
                                    @endphp

                                    <option
                                        value="{{ $produk['id_produk'] }}"
                                        data-nama="{{ $produk['nama_produk'] }}"
                                        data-harga="{{ $produk['harga'] }}"
                                        data-stok="{{ $stok }}"
                                        {{ $stok <= 0 ? 'disabled' : '' }}>
                                        {{ $produk['nama_produk'] }} - Rp{{ number_format((int) $produk['harga'], 0, ',', '.') }}
                                        | Stok: {{ $stok }}
                                        {{ $stok <= 0 ? '(Habis)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number"
                                id="qtyProdukLangsung"
                                class="form-control"
                                value="1"
                                min="1">
                        </div>

                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="button" class="btn btn-primary w-100" onclick="tambahKeranjangProduk()">
                                Tambah
                            </button>
                        </div>
                    </div>

                    <div class="content-card mb-3">
                        <h6 class="mb-3">Keranjang</h6>

                        <table class="table table-sm table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="keranjangProdukBody">
                                <tr>
                                    <td colspan="5" class="text-center text-secondary">
                                        Belum ada produk.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metode Bayar</label>
                        <select id="metodeBayarProdukLangsung" class="form-select">
                            <option value="Cash">Cash</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>

                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between">
                            <span>Total Penjualan</span>
                            <strong id="totalProdukLangsung">Rp0</strong>
                        </div>
                    </div>

                    <div class="alert alert-warning mb-0">
                        Fitur ini untuk pelanggan yang hanya membeli makanan/minuman tanpa bermain PS.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="button" class="btn btn-success" onclick="simpanPenjualanProduk()">
                        Simpan Penjualan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let selectedTv = null;
    let selectedNomorTv = null;

    let billingData = {};
    let timers = {};


    const billingAktifFromSheet = @json($billingByTv ?? []);

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }

    function formatTime(totalSeconds) {
        totalSeconds = Math.max(0, totalSeconds);

        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;

        return [
            hours.toString().padStart(2, '0'),
            minutes.toString().padStart(2, '0'),
            seconds.toString().padStart(2, '0')
        ].join(':');
    }

    function parseDateTime(tanggal, jam) {
        if (!tanggal || !jam) {
            return new Date();
        }

        jam = jam.toString().replaceAll('.', ':').trim();

        const parts = jam.split(':');

        const hour = (parts[0] || '00').padStart(2, '0');
        const minute = (parts[1] || '00').padStart(2, '0');
        const second = (parts[2] || '00').padStart(2, '0');

        const fixedJam = `${hour}:${minute}:${second}`;

        const hasil = new Date(`${tanggal}T${fixedJam}`);

        if (isNaN(hasil.getTime())) {
            console.log('Format waktu gagal dibaca:', tanggal, jam, fixedJam);
            return new Date();
        }

        return hasil;
    }

    function loadBillingAktifFromSheet() {
        Object.keys(billingAktifFromSheet).forEach(idTv => {
            const item = billingAktifFromSheet[idTv];

            const startTime = parseDateTime(item.tanggal, item.jam_mulai);
            let endTime = null;

            if (item.jam_selesai_rencana) {
                endTime = parseDateTime(item.tanggal, item.jam_selesai_rencana);
            }

            billingData[idTv] = {
                idBilling: item.id_billing,
                idTv: item.id_tv,
                consoleType: item.id_console,
                jenisBilling: item.jenis_billing,
                idPaket: item.id_paket,
                namaPaket: item.nama_paket,
                durasiMenit: parseInt(item.durasi_menit || 0),
                startTime,
                endTime,
                totalPs: parseInt(item.total_ps || 0),
                detailPesanan: item.detail_pesanan || '',
                totalMakanan: parseInt(item.total_makanan || 0),
                totalTagihan: parseInt(item.total_tagihan || 0),
                status: item.status
            };

            updateCard(idTv);

            if (item.status === 'Belum Bayar') {
                const statusEl = document.getElementById(`status-${idTv}`);
                statusEl.innerText = 'Belum Bayar';
                statusEl.className = 'status-badge status-belum';
                document.getElementById(`timer-${idTv}`).innerText = '00:00:00';
            } else {
                startTimer(idTv, false);
            }
        });

        updateSummary();
    }

    function setTv(idTv, namaTv, consoles) {
        selectedTv = idTv;
        selectedNomorTv = namaTv;

        document.getElementById('idTv').value = idTv;
        document.getElementById('tvLabel').value = namaTv;

        const consoleSelect = document.getElementById('consoleSelect');
        consoleSelect.innerHTML = '';

        consoles.forEach(item => {
            consoleSelect.innerHTML += `
                <option value="${item.jenis_console}">
                    ${item.jenis_console}
                </option>
            `;
        });
    }

    function togglePaket() {
        const jenis = document.getElementById('jenisBilling').value;
        const paketWrapper = document.getElementById('paketWrapper');

        if (jenis === 'Personal') {
            paketWrapper.style.display = 'none';
        } else {
            paketWrapper.style.display = 'block';
        }
    }

    function getHarga(consoleType, jenisBilling, durasiMenit) {
        if (jenisBilling === 'Personal') {
            return consoleType === 'PS5' ? 13000 : 10000;
        }

        const paketSelect = document.getElementById('paketSelect');
        const selectedOption = paketSelect.options[paketSelect.selectedIndex];

        if (consoleType === 'PS5') {
            return parseInt(selectedOption.dataset.hargaPs5 || 0);
        }

        return parseInt(selectedOption.dataset.hargaPs4 || 0);
    }

    function mulaiBilling() {
        const idTv = document.getElementById('idTv').value;
        const consoleType = document.getElementById('consoleSelect').value;
        const jenisBilling = document.getElementById('jenisBilling').value;

        const paketSelect = document.getElementById('paketSelect');
        const selectedPaket = paketSelect.options[paketSelect.selectedIndex];

        let idPaket = 'PRS01';
        let namaPaket = 'Personal';
        let durasiMenit = 0;
        let totalPs = 0;
        let endTime = null;

        const startTime = new Date();

        if (jenisBilling === 'Paket') {
            idPaket = selectedPaket.value;
            namaPaket = selectedPaket.dataset.nama || selectedPaket.textContent.trim();
            durasiMenit = parseInt(selectedPaket.dataset.durasi || 0);

            if (consoleType === 'PS5') {
                totalPs = parseInt(selectedPaket.dataset.hargaPs5 || 0);
            } else {
                totalPs = parseInt(selectedPaket.dataset.hargaPs4 || 0);
            }

            endTime = new Date(startTime.getTime() + durasiMenit * 60 * 1000);
        } else {
            durasiMenit = 0;
            totalPs = 0;
            endTime = null;
        }

        fetch('/billing/mulai', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                id_tv: idTv,
                id_console: consoleType,
                jenis_billing: jenisBilling,
                id_paket: idPaket,
                nama_paket: namaPaket,
                durasi_menit: durasiMenit,
                tarif_per_jam: consoleType === 'PS5' ? 13000 : 10000,
                total_ps: totalPs
            })
        })
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                alert('Gagal menyimpan billing ke Google Sheets.');
                return;
            }

            billingData[idTv] = {
                idBilling: result.id_billing,
                idTv,
                consoleType,
                jenisBilling,
                idPaket,
                namaPaket,
                durasiMenit,
                startTime,
                endTime,
                totalPs,
                totalMakanan: 0,
                totalTagihan: totalPs,
                status: 'Berjalan'
            };

            closeAllModals();
            updateCard(idTv);
            startTimer(idTv);
            updateSummary();
        })
        .catch(error => {
            console.error(error);
            alert('Terjadi error saat menyimpan billing.');
        });
    }

    function updateCard(idTv) {
        const data = billingData[idTv];

        document.getElementById(`console-label-${idTv}`).innerText = `Console: ${data.consoleType}`;
        document.getElementById(`mode-label-${idTv}`).innerText = `Mode: ${data.jenisBilling}`;

        const statusEl = document.getElementById(`status-${idTv}`);
        statusEl.innerText = data.status;

        if (data.status === 'Belum Bayar') {
            statusEl.className = 'status-badge status-belum';
        } else {
            statusEl.className = 'status-badge status-berjalan';
        }

        document.getElementById(`total-ps-${idTv}`).innerText = formatRupiah(data.totalPs);
        document.getElementById(`total-makanan-${idTv}`).innerText = formatRupiah(data.totalMakanan);
        document.getElementById(`total-tagihan-${idTv}`).innerText = formatRupiah(data.totalTagihan);

        document.getElementById(`actions-${idTv}`).innerHTML = `
            <div class="d-grid gap-2">
                <button class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#tambahPesananModal" onclick="openPesanan('${idTv}')">
                    Tambah Pesanan
                </button>

                <button class="btn btn-success btn-action" data-bs-toggle="modal" data-bs-target="#bayarModal" onclick="openBayar('${idTv}')">
                    Bayar Semua
                </button>

                <button class="btn btn-warning btn-action" data-bs-toggle="modal" data-bs-target="#akhiriModal" onclick="openAkhiri('${idTv}')">
                    Akhiri
                </button>

                <button class="btn btn-danger btn-action" data-bs-toggle="modal" data-bs-target="#batalModal" onclick="openBatal('${idTv}')">
                    Batal Transaksi
                </button>
            </div>
        `;
    }

    function startTimer(idTv, showAlert = true) {
        if (timers[idTv]) {
            clearInterval(timers[idTv]);
        }

        timers[idTv] = setInterval(() => {
            const data = billingData[idTv];

            if (!data) {
                clearInterval(timers[idTv]);
                return;
            }

            if (data.jenisBilling === 'Paket') {
                const now = new Date();
                const remainingSeconds = Math.floor((data.endTime - now) / 1000);

                document.getElementById(`timer-${idTv}`).innerText = formatTime(remainingSeconds);

                if (remainingSeconds <= 0) {
                    clearInterval(timers[idTv]);
                    data.status = 'Belum Bayar';

                    const statusEl = document.getElementById(`status-${idTv}`);
                    statusEl.innerText = 'Belum Bayar';
                    statusEl.className = 'status-badge status-belum';

                    document.getElementById(`timer-${idTv}`).innerText = '00:00:00';

                    updateSummary();

                    if (showAlert) {
                        alert(`Waktu ${idTv} sudah habis. Apakah sudah bayar? Klik Bayar Semua jika sudah lunas.`);
                    }
                }
            } else {
                const now = new Date();
                const elapsedSeconds = Math.floor((now - data.startTime) / 1000);
                const elapsedMinutes = Math.ceil(elapsedSeconds / 60);
                const hargaPerJam = data.consoleType === 'PS5' ? 13000 : 10000;

                const estimasi = Math.ceil(((elapsedMinutes / 60) * hargaPerJam) / 1000) * 1000;

                data.totalPs = estimasi;
                data.totalTagihan = data.totalPs + data.totalMakanan;

                document.getElementById(`timer-${idTv}`).innerText = formatTime(elapsedSeconds);
                document.getElementById(`total-ps-${idTv}`).innerText = formatRupiah(data.totalPs);
                document.getElementById(`total-tagihan-${idTv}`).innerText = formatRupiah(data.totalTagihan);
            }
        }, 1000);
    }

    function openPesanan(idTv) {
        document.getElementById('pesananIdTv').value = idTv;
        document.getElementById('pesananTvLabel').value = idTv.replace('TV', 'TV ');
    }

    function simpanPesanan() {
        const idTv = document.getElementById('pesananIdTv').value;
        const produkSelect = document.getElementById('produkSelect');
        const selectedProduk = produkSelect.options[produkSelect.selectedIndex];

        const idProduk = selectedProduk.value;
        const namaProduk = selectedProduk.dataset.nama;
        const harga = parseInt(selectedProduk.dataset.harga || 0);
        const stok = parseInt(selectedProduk.dataset.stok || 0);
        const qty = parseInt(document.getElementById('qtyProduk').value || 1);

        if (stok <= 0) {
            alert('Stok produk ini sudah habis.');
            return;
        }

        if (qty > stok) {
            alert(`Stok tidak cukup. Stok tersedia hanya ${stok}.`);
            return;
        }

        const subtotal = harga * qty;

        const data = billingData[idTv];

        if (!data) {
            alert('Billing belum aktif.');
            return;
        }

        const detailBaru = `${namaProduk} x${qty} = ${formatRupiah(subtotal)}`;

        if (data.detailPesanan && data.detailPesanan.trim() !== '') {
            data.detailPesanan += `; ${detailBaru}`;
        } else {
            data.detailPesanan = detailBaru;
        }

        data.totalMakanan += subtotal;
        data.totalTagihan = data.totalPs + data.totalMakanan;

        fetch('/billing/tambah-pesanan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                id_billing: data.idBilling,
                id_tv: data.idTv,
                id_console: data.consoleType,
                jenis_billing: data.jenisBilling,
                id_paket: data.idPaket,
                nama_paket: data.namaPaket,
                jam_mulai: data.startTime.toLocaleTimeString('id-ID', { hour12: false }),
                durasi_menit: data.durasiMenit,
                tarif_per_jam: data.consoleType === 'PS5' ? 13000 : 10000,
                total_ps: data.totalPs,
                detail_pesanan: data.detailPesanan,
                total_makanan: data.totalMakanan,
                total_tagihan: data.totalTagihan,
                status: data.status,
                pesanan_items: [
                    {
                        id_produk: idProduk,
                        jumlah: qty
                    }
                ]
            })
        })
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                alert('Gagal menyimpan pesanan ke Google Sheets.');
                return;
            }

            document.getElementById(`total-makanan-${idTv}`).innerText = formatRupiah(data.totalMakanan);
            document.getElementById(`total-tagihan-${idTv}`).innerText = formatRupiah(data.totalTagihan);

            const stokBaru = stok - qty;
            selectedProduk.dataset.stok = stokBaru;
            selectedProduk.textContent = `${namaProduk} - ${formatRupiah(harga)} | Stok: ${stokBaru}`;

            if (stokBaru <= 0) {
                selectedProduk.disabled = true;
                selectedProduk.textContent = `${namaProduk} - ${formatRupiah(harga)} | Stok: 0 (Habis)`;
            }

            closeAllModals();

            alert('Pesanan berhasil ditambahkan dan stok produk diperbarui.');
        })
        .catch(error => {
            console.error(error);
            alert('Terjadi error saat menyimpan pesanan.');
        });
    }

    function openBayar(idTv) {
    const data = billingData[idTv];
    if (!data) return;

    document.getElementById('bayarIdTv').value = idTv;
    document.getElementById('bayarTvLabel').value = idTv.replace('TV', 'TV ');
    document.getElementById('bayarTotalPs').innerText = formatRupiah(data.totalPs);
    document.getElementById('bayarTotalMakanan').innerText = formatRupiah(data.totalMakanan);
    document.getElementById('bayarTotalTagihan').innerText = formatRupiah(data.totalTagihan);
}

    function prosesBayar() {
        const idTv = document.getElementById('bayarIdTv').value;
        const metodeBayar = document.getElementById('metodeBayar').value;
        const data = billingData[idTv];

        if (!data) return;

        fetch('/billing/bayar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                id_billing: data.idBilling,
                id_tv: data.idTv,
                id_console: data.consoleType,
                jenis_billing: data.jenisBilling,
                id_paket: data.idPaket,
                nama_paket: data.namaPaket,
                jam_mulai: data.startTime.toLocaleTimeString('id-ID', { hour12: false }),
                durasi_menit: data.durasiMenit,
                tarif_per_jam: data.consoleType === 'PS5' ? 13000 : 10000,
                total_ps: data.totalPs,
                detail_pesanan: data.detailPesanan || '',
                total_makanan: data.totalMakanan,
                total_tagihan: data.totalTagihan,
                metode_bayar: metodeBayar
            })
        })
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                alert('Gagal melunaskan billing.');
                return;
            }

            clearInterval(timers[idTv]);
            closeAllModals();
            resetCard(idTv);
            delete billingData[idTv];
            updateSummary();

            alert(`${idTv} berhasil dilunaskan.`);
        })
        .catch(error => {
            console.error(error);
            alert('Terjadi error saat melunaskan billing.');
        });
    }

    function openAkhiri(idTv) {
        const data = billingData[idTv];
        if (!data) return;

        document.getElementById('akhiriIdTv').value = idTv;
        document.getElementById('akhiriTvLabel').value = idTv.replace('TV', 'TV ');
        document.getElementById('akhiriMode').innerText = data.jenisBilling;
        document.getElementById('akhiriTotalPs').innerText = formatRupiah(data.totalPs);
        document.getElementById('akhiriTotalMakanan').innerText = formatRupiah(data.totalMakanan);
        document.getElementById('akhiriTotalTagihan').innerText = formatRupiah(data.totalTagihan);
    }

    function prosesAkhiriBelumBayar() {
        const idTv = document.getElementById('akhiriIdTv').value;
        const data = billingData[idTv];

        if (!data) return;

        fetch('/billing/akhiri-belum-bayar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                id_billing: data.idBilling,
                id_tv: data.idTv,
                id_console: data.consoleType,
                jenis_billing: data.jenisBilling,
                id_paket: data.idPaket,
                nama_paket: data.namaPaket,
                jam_mulai: data.startTime.toLocaleTimeString('id-ID', { hour12: false }),
                durasi_menit: data.durasiMenit,
                tarif_per_jam: data.consoleType === 'PS5' ? 13000 : 10000,
                total_ps: data.totalPs,
                detail_pesanan: data.detailPesanan || '',
                total_makanan: data.totalMakanan,
                total_tagihan: data.totalTagihan
            })
        })
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                alert('Gagal mengakhiri billing sebagai belum bayar.');
                return;
            }

            clearInterval(timers[idTv]);

            data.status = 'Belum Bayar';

            const statusEl = document.getElementById(`status-${idTv}`);
            statusEl.innerText = 'Belum Bayar';
            statusEl.className = 'status-badge status-belum';

            document.getElementById(`timer-${idTv}`).innerText = '00:00:00';

            closeAllModals();
            updateSummary();

            alert(`${idTv} diakhiri sebagai Belum Bayar.`);
        })
        .catch(error => {
            console.error(error);
            alert('Terjadi error saat mengakhiri billing.');
        });
    }

    function prosesAkhiriLunas() {
        const idTv = document.getElementById('akhiriIdTv').value;

        if (!billingData[idTv]) {
            return;
        }

        document.getElementById('bayarIdTv').value = idTv;

        closeAllModals();

        setTimeout(() => {
            prosesBayar();
        }, 200);
    }

    function openBatal(idTv) {
        const data = billingData[idTv];
        if (!data) return;

        document.getElementById('batalIdTv').value = idTv;
        document.getElementById('batalTvLabel').value = idTv.replace('TV', 'TV ');
        document.getElementById('catatanBatal').value = '';
    }

    function prosesBatal() {
        const idTv = document.getElementById('batalIdTv').value;
        const alasan = document.getElementById('alasanBatal').value;
        const catatan = document.getElementById('catatanBatal').value;
        const data = billingData[idTv];

        if (!data) return;

        fetch('/billing/batal', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                id_billing: data.idBilling,
                id_tv: data.idTv,
                id_console: data.consoleType,
                jenis_billing: data.jenisBilling,
                nama_paket: data.namaPaket,
                jam_mulai: data.startTime.toLocaleTimeString('id-ID', { hour12: false }),
                total_ps: data.totalPs,
                total_makanan: data.totalMakanan,
                alasan: alasan,
                catatan: catatan
            })
        })
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                alert('Gagal membatalkan billing.');
                return;
            }

            clearInterval(timers[idTv]);
            closeAllModals();
            resetCard(idTv);
            delete billingData[idTv];
            updateSummary();

            alert(`${idTv} berhasil dibatalkan.`);
        })
        .catch(error => {
            console.error(error);
            alert('Terjadi error saat membatalkan billing.');
        });
    }

    function resetCard(idTv) {
        const statusEl = document.getElementById(`status-${idTv}`);
        statusEl.innerText = 'Kosong';
        statusEl.className = 'status-badge status-kosong';

        document.getElementById(`mode-label-${idTv}`).innerText = 'Status Billing';
        document.getElementById(`timer-${idTv}`).innerText = '--:--:--';
        document.getElementById(`total-ps-${idTv}`).innerText = 'Rp0';
        document.getElementById(`total-makanan-${idTv}`).innerText = 'Rp0';
        document.getElementById(`total-tagihan-${idTv}`).innerText = 'Rp0';

        closeAllModals();

        setTimeout(() => {
            location.reload();
        }, 300);
    }

    function updateSummary() {
        const totalTv = {{ $totalTv }};
        let berjalan = 0;
        let belumBayar = 0;

        Object.values(billingData).forEach(item => {
            if (item.status === 'Berjalan') berjalan++;
            if (item.status === 'Belum Bayar') belumBayar++;
        });

        const kosong = totalTv - berjalan - belumBayar;

        document.querySelectorAll('.summary-card h4')[1].innerText = kosong;
        document.querySelectorAll('.summary-card h4')[2].innerText = berjalan;
        document.querySelectorAll('.summary-card h4')[3].innerText = belumBayar;
    }

    function closeAllModals() {
        document.querySelectorAll('.modal.show').forEach(modalEl => {
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) {
                modal.hide();
            }
        });

        document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
            backdrop.remove();
        });

        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    }

    let keranjangProduk = [];

    function renderKeranjangProduk() {
        const tbody = document.getElementById('keranjangProdukBody');
        const totalEl = document.getElementById('totalProdukLangsung');

        if (!tbody || !totalEl) return;

        if (keranjangProduk.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-secondary">
                        Belum ada produk.
                    </td>
                </tr>
            `;

            totalEl.innerText = formatRupiah(0);
            return;
        }

        let total = 0;

        tbody.innerHTML = keranjangProduk.map((item, index) => {
            total += item.subtotal;

            return `
                <tr>
                    <td>${item.nama_produk}</td>
                    <td>${formatRupiah(item.harga)}</td>
                    <td>${item.jumlah}</td>
                    <td>${formatRupiah(item.subtotal)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger" onclick="hapusItemKeranjang(${index})">
                            Hapus
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        totalEl.innerText = formatRupiah(total);
    }

    function tambahKeranjangProduk() {
        const produkSelect = document.getElementById('produkLangsungSelect');

        if (!produkSelect || produkSelect.selectedIndex < 0) {
            alert('Produk belum tersedia.');
            return;
        }

        const selectedProduk = produkSelect.options[produkSelect.selectedIndex];

        const idProduk = selectedProduk.value;
        const namaProduk = selectedProduk.dataset.nama;
        const harga = parseInt(selectedProduk.dataset.harga || 0);
        const stok = parseInt(selectedProduk.dataset.stok || 0);
        const qty = parseInt(document.getElementById('qtyProdukLangsung').value || 1);

        if (stok <= 0) {
            alert('Stok produk ini sudah habis.');
            return;
        }

        if (qty <= 0) {
            alert('Jumlah produk tidak valid.');
            return;
        }

        const itemSudahAda = keranjangProduk.find(item => item.id_produk === idProduk);
        const qtyDalamKeranjang = itemSudahAda ? itemSudahAda.jumlah : 0;
        const totalQtyDiminta = qtyDalamKeranjang + qty;

        if (totalQtyDiminta > stok) {
            alert(`Stok tidak cukup. Stok tersedia hanya ${stok}.`);
            return;
        }

        if (itemSudahAda) {
            itemSudahAda.jumlah += qty;
            itemSudahAda.subtotal = itemSudahAda.harga * itemSudahAda.jumlah;
        } else {
            keranjangProduk.push({
                id_produk: idProduk,
                nama_produk: namaProduk,
                harga: harga,
                jumlah: qty,
                subtotal: harga * qty
            });
        }

        document.getElementById('qtyProdukLangsung').value = 1;
        renderKeranjangProduk();
    }

    function hapusItemKeranjang(index) {
        keranjangProduk.splice(index, 1);
        renderKeranjangProduk();
    }

    function simpanPenjualanProduk() {
        if (keranjangProduk.length === 0) {
            alert('Keranjang masih kosong.');
            return;
        }

        const metodeBayar = document.getElementById('metodeBayarProdukLangsung').value;

        fetch('/penjualan-produk', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                items: keranjangProduk.map(item => ({
                    id_produk: item.id_produk,
                    nama_produk: item.nama_produk,
                    harga: item.harga,
                    jumlah: item.jumlah
                })),
                metode_bayar: metodeBayar
            })
        })
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                alert(result.message || 'Gagal menyimpan penjualan produk.');
                return;
            }

            if (result.stok_update) {
                result.stok_update.forEach(update => {
                    const option = document.querySelector(`#produkLangsungSelect option[value="${update.id_produk}"]`);

                    if (option) {
                        const namaProduk = option.dataset.nama;
                        const harga = parseInt(option.dataset.harga || 0);

                        option.dataset.stok = update.stok_baru;
                        option.textContent = `${namaProduk} - ${formatRupiah(harga)} | Stok: ${update.stok_baru}`;

                        if (update.stok_baru <= 0) {
                            option.disabled = true;
                            option.textContent = `${namaProduk} - ${formatRupiah(harga)} | Stok: 0 (Habis)`;
                        }
                    }
                });
            }

            keranjangProduk = [];
            renderKeranjangProduk();

            closeAllModals();

            alert('Penjualan produk berhasil disimpan.');
        })
        .catch(error => {
            console.error(error);
            alert('Terjadi error saat menyimpan penjualan produk.');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadBillingAktifFromSheet();
        renderKeranjangProduk();
    });

</script>

</body>
</html>
