@extends('layouts.app')

@section('title', 'Riwayat Penjualan Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Riwayat Penjualan Produk</h2>
        <small class="text-secondary">Data penjualan makanan/minuman tanpa main PS</small>
    </div>

    <a href="/dashboard" class="btn btn-success">
        Kembali ke Dashboard
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form method="GET" action="/penjualan-produk" class="mb-4">
    <div class="row">
        <div class="col-md-3">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tanggalMulai }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tanggalSelesai }}">
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">
                Tampilkan
            </button>
        </div>
    </div>
</form>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="content-card">
            <small class="text-secondary">Jumlah Pesanan Lunas</small>
            <h4 class="mt-2">{{ $jumlahPesanan }}</h4>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="content-card">
            <small class="text-secondary">Total Penjualan Produk</small>
            <h4 class="mt-2">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="content-card">
            <small class="text-secondary">Produk Dibatalkan</small>
            <h4 class="mt-2">{{ $jumlahPesananBatal ?? 0 }}</h4>
            <small class="text-secondary">
                Rp{{ number_format($totalPesananBatal ?? 0, 0, ',', '.') }}
            </small>
        </div>
    </div>
</div>

<div class="content-card">
    <table class="table table-hover align-middle">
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
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pesanan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['id_pesanan'] ?? '-' }}</td>
                    <td>{{ $item['tanggal'] ?? '-' }}</td>
                    <td>{{ $item['jam'] ?? '-' }}</td>
                    <td>{{ $item['detail_pesanan'] ?? '-' }}</td>
                    <td>Rp{{ number_format((int) ($item['total_pesanan'] ?? 0), 0, ',', '.') }}</td>
                    <td>{{ $item['metode_bayar'] ?? '-' }}</td>
                    <td>
                        <span class="badge bg-success">
                            {{ $item['status_bayar'] ?? 'Lunas' }}
                        </span>
                    </td>
                    <td>{{ $item['kasir'] ?? '-' }}</td>
                    <td>
                        <form method="POST" action="/penjualan-produk/batal">
                            @csrf

                            <input type="hidden" name="id_pesanan" value="{{ $item['id_pesanan'] ?? '' }}">
                            <input type="hidden" name="alasan" value="Salah input">

                            <button type="submit"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin batalkan penjualan produk ini? Stok akan dikembalikan.')">
                                Batalkan
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-secondary py-4">
                        Belum ada penjualan produk pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="content-card mt-4">
    <h5 class="mb-3">Riwayat Penjualan Produk Batal</h5>

    <table class="table table-hover align-middle">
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
            @forelse (($pesananBatal ?? []) as $index => $item)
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
                    <td colspan="9" class="text-center text-secondary py-4">
                        Belum ada penjualan produk yang dibatalkan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
