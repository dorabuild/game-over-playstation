@extends('layouts.app')

@section('title', 'Belum Bayar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Belum Bayar</h2>
        <small class="text-secondary">Daftar transaksi yang sudah selesai tetapi belum dibayar</small>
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

<div class="content-card">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>ID Billing</th>
                <th>Tanggal</th>
                <th>TV</th>
                <th>Console</th>
                <th>Paket</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Total PS</th>
                <th>Makanan</th>
                <th>Total Tagihan</th>
                <th>Status</th>
                <th>Metode Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($billings as $billing)
                <tr>
                    <td>{{ $billing['id_billing'] ?? '-' }}</td>
                    <td>{{ $billing['tanggal'] ?? '-' }}</td>
                    <td>{{ $billing['id_tv'] ?? '-' }}</td>
                    <td>{{ $billing['id_console'] ?? '-' }}</td>
                    <td>{{ $billing['nama_paket'] ?? '-' }}</td>
                    <td>{{ $billing['jam_mulai'] ?? '-' }}</td>
                    <td>{{ $billing['jam_selesai_aktual'] ?? '-' }}</td>
                    <td>Rp{{ number_format((int) ($billing['total_ps'] ?? 0), 0, ',', '.') }}</td>
                    <td>Rp{{ number_format((int) ($billing['total_makanan'] ?? 0), 0, ',', '.') }}</td>
                    <td>
                        <strong>
                            Rp{{ number_format((int) ($billing['total_tagihan'] ?? 0), 0, ',', '.') }}
                        </strong>
                    </td>
                    <td>
                        <span class="badge bg-danger">Belum Bayar</span>
                    </td>
                    <td>
                        <form method="POST" action="/belum-bayar/lunasi" class="d-flex gap-2">
                            @csrf

                            <input type="hidden" name="id_billing" value="{{ $billing['id_billing'] ?? '' }}">

                            <select name="metode_bayar" class="form-select form-select-sm" required>
                                <option value="Cash">Cash</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Transfer">Transfer</option>
                            </select>
                    </td>
                    <td>
                            <button type="submit"
                                class="btn btn-sm btn-success"
                                onclick="return confirm('Yakin transaksi ini sudah lunas?')">
                                Lunasi
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="text-center text-secondary py-4">
                        Tidak ada transaksi belum bayar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
