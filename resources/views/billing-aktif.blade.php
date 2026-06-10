@extends('layouts.app')

@section('title', 'Billing Aktif')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Billing Aktif</h2>
        <small class="text-secondary">Daftar billing yang sedang berjalan dan belum bayar</small>
    </div>

    <a href="/dashboard" class="btn btn-success">
        Kembali ke Dashboard
    </a>
</div>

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
                <th>Total PS</th>
                <th>Makanan</th>
                <th>Total</th>
                <th>Status</th>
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
                    <td>Rp{{ number_format((int) ($billing['total_ps'] ?? 0), 0, ',', '.') }}</td>
                    <td>Rp{{ number_format((int) ($billing['total_makanan'] ?? 0), 0, ',', '.') }}</td>
                    <td>Rp{{ number_format((int) ($billing['total_tagihan'] ?? 0), 0, ',', '.') }}</td>
                    <td>
                        @if (($billing['status'] ?? '') == 'Belum Bayar')
                            <span class="badge bg-danger">Belum Bayar</span>
                        @else
                            <span class="badge bg-primary">Berjalan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-secondary py-4">
                        Belum ada billing aktif.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
