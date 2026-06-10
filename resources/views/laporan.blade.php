@extends('layouts.app')

@section('title', 'Laporan Harian')

@section('content')
@php
    $tanggalMulai = $tanggalMulai ?? date('Y-m-d');
    $tanggalSelesai = $tanggalSelesai ?? date('Y-m-d');

    $transaksi = $transaksi ?? [];
    $jumlahTransaksi = $jumlahTransaksi ?? 0;
    $totalPs = $totalPs ?? 0;
    $totalMakanan = $totalMakanan ?? 0;
    $totalPendapatan = $totalPendapatan ?? 0;

    $pesananLangsung = $pesananLangsung ?? [];
    $jumlahPesananLangsung = $jumlahPesananLangsung ?? 0;
    $totalPesananLangsung = $totalPesananLangsung ?? 0;

    $belumBayar = $belumBayar ?? [];
    $jumlahBelumBayar = $jumlahBelumBayar ?? 0;
    $totalBelumBayar = $totalBelumBayar ?? 0;

    $batal = $batal ?? [];
    $jumlahBatal = $jumlahBatal ?? 0;
    $totalBatalPs = $totalBatalPs ?? 0;
    $totalBatalMakanan = $totalBatalMakanan ?? 0;
    $totalPotensiBatal = $totalPotensiBatal ?? 0;

    $pesananBatal = $pesananBatal ?? [];
    $jumlahPesananBatal = $jumlahPesananBatal ?? 0;
    $totalPesananBatal = $totalPesananBatal ?? 0;

    $totalCashKeseluruhan = $totalCashKeseluruhan ?? ($totalCash ?? 0);
    $totalQrisKeseluruhan = $totalQrisKeseluruhan ?? ($totalQris ?? 0);
    $totalTransferKeseluruhan = $totalTransferKeseluruhan ?? ($totalTransfer ?? 0);

    $totalPendapatanKeseluruhan = $totalPendapatanKeseluruhan ?? ($totalPendapatan + $totalPesananLangsung);
    $totalAktivitasBatal = $totalPotensiBatal + $totalPesananBatal;
@endphp

<div class="laporan-page">
    <div class="no-print page-toolbar">
        <div>
            <h2 class="page-title">Laporan Harian</h2>
            <p class="page-subtitle">Rekap transaksi PS, penjualan produk, belum bayar, dan transaksi batal.</p>
        </div>

        <div class="toolbar-actions">
            <button onclick="window.print()" class="btn btn-primary">
                Cetak Laporan
            </button>

            <a href="/dashboard" class="btn btn-success">
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <form method="GET" action="/laporan" class="no-print filter-card">
        <div class="row align-items-end">
            <div class="col-md-3 mb-3 mb-md-0">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tanggalMulai }}">
            </div>

            <div class="col-md-3 mb-3 mb-md-0">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tanggalSelesai }}">
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">
                    Tampilkan
                </button>
            </div>
        </div>
    </form>

    <div class="print-area">
        <div class="report-header">
            <h1>GAME OVER PLAYSTATION</h1>
            <h2>Laporan Transaksi</h2>
            <p>
                Periode:
                {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }}
                -
                {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
            </p>
        </div>

        <div class="section-title first-section">
            <h3>Ringkasan Pendapatan</h3>
            <p>Total pemasukan dihitung dari transaksi PS lunas dan penjualan produk langsung.</p>
        </div>

        <div class="report-summary">
            <div class="summary-box primary">
                <span>Total Pendapatan</span>
                <strong>Rp{{ number_format($totalPendapatanKeseluruhan, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-box">
                <span>Billing PS Lunas</span>
                <strong>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-box">
                <span>Produk Langsung</span>
                <strong>Rp{{ number_format($totalPesananLangsung, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-box danger">
                <span>Total Belum Bayar</span>
                <strong>Rp{{ number_format($totalBelumBayar, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-box warning">
                <span>Potensi Batal</span>
                <strong>Rp{{ number_format($totalAktivitasBatal, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-box">
                <span>Cash</span>
                <strong>Rp{{ number_format($totalCashKeseluruhan, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-box">
                <span>QRIS</span>
                <strong>Rp{{ number_format($totalQrisKeseluruhan, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-box">
                <span>Transfer</span>
                <strong>Rp{{ number_format($totalTransferKeseluruhan, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="mini-summary">
            <div>
                <span>Transaksi PS Lunas</span>
                <strong>{{ $jumlahTransaksi }}</strong>
            </div>
            <div>
                <span>Pesanan Produk</span>
                <strong>{{ $jumlahPesananLangsung }}</strong>
            </div>
            <div>
                <span>Belum Bayar</span>
                <strong>{{ $jumlahBelumBayar }}</strong>
            </div>
            <div>
                <span>Billing Batal</span>
                <strong>{{ $jumlahBatal }}</strong>
            </div>
            <div>
                <span>Produk Batal</span>
                <strong>{{ $jumlahPesananBatal }}</strong>
            </div>
        </div>

        <div class="section-title">
            <h3>Transaksi Lunas PS</h3>
            <p>
                Jumlah transaksi: {{ $jumlahTransaksi }} |
                Total billing PS: Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
            </p>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Billing</th>
                        <th>TV</th>
                        <th>Console</th>
                        <th>Paket</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>PS</th>
                        <th>Makanan</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Kasir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['id_billing'] ?? '-' }}</td>
                            <td>{{ $item['id_tv'] ?? '-' }}</td>
                            <td>{{ $item['id_console'] ?? '-' }}</td>
                            <td>{{ $item['nama_paket'] ?? '-' }}</td>
                            <td>{{ $item['jam_mulai'] ?? '-' }}</td>
                            <td>{{ $item['jam_selesai'] ?? '-' }}</td>
                            <td>Rp{{ number_format((int) ($item['total_ps'] ?? 0), 0, ',', '.') }}</td>
                            <td>Rp{{ number_format((int) ($item['total_makanan'] ?? 0), 0, ',', '.') }}</td>
                            <td>Rp{{ number_format((int) ($item['total_tagihan'] ?? 0), 0, ',', '.') }}</td>
                            <td>{{ $item['metode_bayar'] ?? '-' }}</td>
                            <td>{{ $item['kasir'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="empty-row">
                                Tidak ada transaksi PS lunas pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="7" class="text-end">TOTAL BILLING PS</th>
                        <th>Rp{{ number_format($totalPs, 0, ',', '.') }}</th>
                        <th>Rp{{ number_format($totalMakanan, 0, ',', '.') }}</th>
                        <th>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="section-title">
            <h3>Penjualan Produk Langsung</h3>
            <p>
                Jumlah pesanan: {{ $jumlahPesananLangsung }} |
                Total penjualan produk: Rp{{ number_format($totalPesananLangsung, 0, ',', '.') }}
            </p>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Detail Pesanan</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Kasir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesananLangsung as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['id_pesanan'] ?? '-' }}</td>
                            <td>{{ $item['tanggal'] ?? '-' }}</td>
                            <td>{{ $item['jam'] ?? '-' }}</td>
                            <td>{{ $item['detail_pesanan'] ?? '-' }}</td>
                            <td>Rp{{ number_format((int) ($item['total_pesanan'] ?? 0), 0, ',', '.') }}</td>
                            <td>{{ $item['metode_bayar'] ?? '-' }}</td>
                            <td>
                                <span class="status-pill success">
                                    {{ $item['status_bayar'] ?? 'Lunas' }}
                                </span>
                            </td>
                            <td>{{ $item['kasir'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-row">
                                Tidak ada penjualan produk langsung pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">TOTAL PENJUALAN PRODUK</th>
                        <th>Rp{{ number_format($totalPesananLangsung, 0, ',', '.') }}</th>
                        <th colspan="3"></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="section-title">
            <h3>Transaksi Belum Bayar</h3>
            <p>
                Jumlah belum bayar: {{ $jumlahBelumBayar }} |
                Total tagihan belum bayar: Rp{{ number_format($totalBelumBayar, 0, ',', '.') }}
            </p>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Billing</th>
                        <th>TV</th>
                        <th>Console</th>
                        <th>Paket</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Total PS</th>
                        <th>Makanan</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($belumBayar as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['id_billing'] ?? '-' }}</td>
                            <td>{{ $item['id_tv'] ?? '-' }}</td>
                            <td>{{ $item['id_console'] ?? '-' }}</td>
                            <td>{{ $item['nama_paket'] ?? '-' }}</td>
                            <td>{{ $item['jam_mulai'] ?? '-' }}</td>
                            <td>{{ $item['jam_selesai_aktual'] ?? '-' }}</td>
                            <td>Rp{{ number_format((int) ($item['total_ps'] ?? 0), 0, ',', '.') }}</td>
                            <td>Rp{{ number_format((int) ($item['total_makanan'] ?? 0), 0, ',', '.') }}</td>
                            <td>Rp{{ number_format((int) ($item['total_tagihan'] ?? 0), 0, ',', '.') }}</td>
                            <td>
                                <span class="status-pill danger">
                                    {{ $item['status'] ?? 'Belum Bayar' }}
                                </span>
                            </td>
                            <td>{{ $item['catatan'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="empty-row">
                                Tidak ada transaksi belum bayar pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="9" class="text-end">TOTAL BELUM BAYAR</th>
                        <th>Rp{{ number_format($totalBelumBayar, 0, ',', '.') }}</th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="section-title">
            <h3>Transaksi Billing Batal</h3>
            <p>
                Jumlah billing batal: {{ $jumlahBatal }} |
                Potensi nilai batal: Rp{{ number_format($totalPotensiBatal, 0, ',', '.') }}
            </p>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Batal</th>
                        <th>ID Billing</th>
                        <th>TV</th>
                        <th>Console</th>
                        <th>Paket</th>
                        <th>Jam Mulai</th>
                        <th>Jam Batal</th>
                        <th>Total PS</th>
                        <th>Total Makanan</th>
                        <th>Alasan</th>
                        <th>Kasir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($batal as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['id_batal'] ?? '-' }}</td>
                            <td>{{ $item['id_billing'] ?? '-' }}</td>
                            <td>{{ $item['id_tv'] ?? '-' }}</td>
                            <td>{{ $item['id_console'] ?? '-' }}</td>
                            <td>{{ $item['nama_paket'] ?? '-' }}</td>
                            <td>{{ $item['jam_mulai'] ?? '-' }}</td>
                            <td>{{ $item['jam_batal'] ?? '-' }}</td>
                            <td>Rp{{ number_format((int) ($item['total_ps'] ?? 0), 0, ',', '.') }}</td>
                            <td>Rp{{ number_format((int) ($item['total_makanan'] ?? 0), 0, ',', '.') }}</td>
                            <td>{{ $item['alasan'] ?? '-' }}</td>
                            <td>{{ $item['kasir'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="empty-row">
                                Tidak ada transaksi billing batal pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="8" class="text-end">TOTAL POTENSI BILLING BATAL</th>
                        <th>Rp{{ number_format($totalBatalPs, 0, ',', '.') }}</th>
                        <th>Rp{{ number_format($totalBatalMakanan, 0, ',', '.') }}</th>
                        <th colspan="2">Rp{{ number_format($totalPotensiBatal, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="section-title">
            <h3>Penjualan Produk Batal</h3>
            <p>
                Jumlah produk batal: {{ $jumlahPesananBatal }} |
                Total produk batal: Rp{{ number_format($totalPesananBatal, 0, ',', '.') }}
            </p>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Batal</th>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Jam Batal</th>
                        <th>Detail Pesanan</th>
                        <th>Total</th>
                        <th>Alasan</th>
                        <th>Kasir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesananBatal as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['id_batal'] ?? '-' }}</td>
                            <td>{{ $item['id_pesanan'] ?? '-' }}</td>
                            <td>{{ $item['tanggal'] ?? '-' }}</td>
                            <td>{{ $item['jam_batal'] ?? '-' }}</td>
                            <td>{{ $item['detail_pesanan'] ?? '-' }}</td>
                            <td>Rp{{ number_format((int) ($item['total_pesanan'] ?? 0), 0, ',', '.') }}</td>
                            <td>{{ $item['alasan'] ?? '-' }}</td>
                            <td>{{ $item['kasir'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-row">
                                Tidak ada penjualan produk yang dibatalkan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="6" class="text-end">TOTAL PRODUK BATAL</th>
                        <th>Rp{{ number_format($totalPesananBatal, 0, ',', '.') }}</th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="report-footer">
            <div>
                <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
            </div>

            <div class="signature">
                <p>Kasir</p>
                <br><br>
                <p>Admin</p>
            </div>
        </div>
    </div>
</div>

<style>
.laporan-page {
    color: #e5e7eb;
}

.page-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
}

.page-title {
    margin: 0;
    font-weight: 800;
}

.page-subtitle {
    margin: 4px 0 0 0;
    color: #94a3b8;
}

.toolbar-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.filter-card {
    background: rgba(30, 41, 59, 0.72);
    border: 1px solid rgba(148, 163, 184, 0.18);
    border-radius: 16px;
    padding: 18px;
}

.print-area {
    background: #0f172a;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 18px;
    padding: 24px;
}

.report-header {
    text-align: center;
    margin-bottom: 24px;
    padding-bottom: 18px;
    border-bottom: 1px solid rgba(148, 163, 184, 0.25);
}

.report-header h1 {
    font-size: 28px;
    font-weight: 900;
    margin-bottom: 6px;
    letter-spacing: 1px;
}

.report-header h2 {
    font-size: 20px;
    margin-bottom: 4px;
    color: #bbf7d0;
}

.report-header p {
    color: #94a3b8;
    margin: 0;
}

.section-title {
    margin-top: 30px;
    margin-bottom: 12px;
}

.section-title.first-section {
    margin-top: 0;
}

.section-title h3 {
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 4px;
}

.section-title p {
    color: #94a3b8;
    margin: 0;
    font-size: 13px;
}

.report-summary {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 16px;
}

.summary-box {
    background: rgba(15, 23, 42, 0.95);
    border: 1px solid rgba(148, 163, 184, 0.18);
    border-radius: 16px;
    padding: 16px;
}

.summary-box.primary {
    border-color: rgba(34, 197, 94, 0.5);
    box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.12);
}

.summary-box.warning {
    border-color: rgba(245, 158, 11, 0.45);
}

.summary-box.danger {
    border-color: rgba(239, 68, 68, 0.45);
}

.summary-box span {
    display: block;
    font-size: 13px;
    color: #94a3b8;
    margin-bottom: 8px;
}

.summary-box strong {
    font-size: 21px;
    color: #ffffff;
}

.mini-summary {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 24px;
}

.mini-summary div {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(148, 163, 184, 0.15);
    border-radius: 12px;
    padding: 12px;
}

.mini-summary span {
    display: block;
    color: #94a3b8;
    font-size: 12px;
    margin-bottom: 4px;
}

.mini-summary strong {
    font-size: 18px;
}

.report-table-wrap {
    overflow-x: auto;
    border-radius: 14px;
    border: 1px solid rgba(148, 163, 184, 0.16);
    margin-bottom: 8px;
}

.report-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    margin: 0;
}

.report-table th,
.report-table td {
    border: 1px solid rgba(255,255,255,0.10);
    padding: 10px 8px;
    text-align: left;
    vertical-align: middle;
}

.report-table th {
    background: rgba(34, 197, 94, 0.16);
    color: #ffffff;
    font-weight: 800;
    white-space: nowrap;
}

.report-table td {
    color: #e5e7eb;
}

.report-table tbody tr:nth-child(even) td {
    background: rgba(255,255,255,0.025);
}

.report-table tfoot th {
    background: rgba(255,255,255,0.08);
}

.empty-row {
    text-align: center !important;
    padding: 22px !important;
    color: #94a3b8 !important;
}

.status-pill {
    display: inline-block;
    padding: 4px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 800;
}

.status-pill.success {
    background: rgba(34, 197, 94, 0.18);
    color: #bbf7d0;
}

.status-pill.danger {
    background: rgba(239, 68, 68, 0.18);
    color: #fecaca;
}

.report-footer {
    display: flex;
    justify-content: space-between;
    margin-top: 35px;
    font-size: 13px;
    color: #cbd5e1;
}

.signature {
    text-align: center;
    min-width: 120px;
}

@media (max-width: 1200px) {
    .report-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .mini-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .page-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media print {
    @page {
        size: A4 landscape;
        margin: 8mm;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    body {
        background: #ffffff !important;
        color: #000000 !important;
        margin: 0 !important;
    }

    .sidebar,
    .no-print,
    .btn,
    form {
        display: none !important;
    }

    .main-content {
        margin-left: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    .laporan-page,
    .section-title h3,
    .section-title p {
        color: #000000 !important;
    }

    .print-area {
        background: #ffffff !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 0 !important;
    }

    .report-header {
        margin-bottom: 10px !important;
        padding-bottom: 8px !important;
        border-bottom: 2px solid #000000 !important;
    }

    .report-header h1 {
        font-size: 19px !important;
        color: #000000 !important;
        margin: 0 0 3px 0 !important;
    }

    .report-header h2 {
        font-size: 15px !important;
        color: #000000 !important;
        margin: 0 0 3px 0 !important;
    }

    .report-header p {
        font-size: 11px !important;
        color: #000000 !important;
    }

    .section-title {
        margin-top: 14px !important;
        margin-bottom: 6px !important;
        page-break-after: avoid;
    }

    .section-title h3 {
        font-size: 13px !important;
        margin-bottom: 2px !important;
    }

    .section-title p {
        font-size: 10px !important;
    }

    .report-summary {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 5px !important;
        margin-bottom: 8px !important;
    }

    .summary-box {
        background: #f3f4f6 !important;
        border: 1px solid #000000 !important;
        border-radius: 0 !important;
        padding: 6px !important;
        box-shadow: none !important;
    }

    .summary-box span {
        color: #000000 !important;
        font-size: 9px !important;
        margin-bottom: 3px !important;
    }

    .summary-box strong {
        color: #000000 !important;
        font-size: 12px !important;
    }

    .mini-summary {
        display: grid !important;
        grid-template-columns: repeat(5, 1fr) !important;
        gap: 4px !important;
        margin-bottom: 8px !important;
    }

    .mini-summary div {
        background: #ffffff !important;
        border: 1px solid #000000 !important;
        border-radius: 0 !important;
        padding: 5px !important;
    }

    .mini-summary span,
    .mini-summary strong {
        color: #000000 !important;
        font-size: 9px !important;
    }

    .report-table-wrap {
        overflow: visible !important;
        border: none !important;
        margin-bottom: 4px !important;
        page-break-inside: avoid;
    }

    .report-table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 8px !important;
    }

    .report-table th,
    .report-table td {
        border: 1px solid #000000 !important;
        padding: 3px !important;
        color: #000000 !important;
        background: #ffffff !important;
    }

    .report-table th {
        background: #e5e7eb !important;
        font-weight: bold !important;
    }

    .report-table tfoot th {
        background: #f3f4f6 !important;
    }

    .status-pill {
        color: #000000 !important;
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
        font-size: 8px !important;
    }

    .empty-row {
        color: #000000 !important;
    }

    .report-footer {
        margin-top: 14px !important;
        color: #000000 !important;
        font-size: 10px !important;
    }
}
</style>
@endsection
