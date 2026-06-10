@extends('layouts.app')

@section('title', 'Admin Paket PS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Admin Paket PS</h2>
        <small class="text-secondary">Atur harga paket PS4, PS5, dan tarif personal</small>
    </div>

    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paketModal">
        Tambah Paket
    </button>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="content-card">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>ID Paket</th>
                <th>Nama Paket</th>
                <th>Tipe</th>
                <th>Durasi</th>
                <th>Harga PS4</th>
                <th>Harga PS5</th>
                <th>Status</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pakets as $paket)
                <tr>
                    <td>{{ $paket['id_paket'] ?? '-' }}</td>
                    <td>{{ $paket['nama_paket'] ?? '-' }}</td>
                    <td>{{ $paket['tipe'] ?? '-' }}</td>
                    <td>
                        @if (($paket['tipe'] ?? '') == 'Personal')
                            Per jam
                        @else
                            {{ $paket['durasi_menit'] ?? 0 }} menit
                        @endif
                    </td>
                    <td>
                        Rp{{ number_format((int) ($paket['harga_ps4'] ?? 0), 0, ',', '.') }}
                    </td>
                    <td>
                        Rp{{ number_format((int) ($paket['harga_ps5'] ?? 0), 0, ',', '.') }}
                    </td>
                    <td>
                        @if (($paket['status'] ?? '') == 'Aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">{{ $paket['status'] ?? 'Nonaktif' }}</span>
                        @endif
                    </td>
                    <td>
                        <button
                            class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#editPaketModal{{ $paket['id_paket'] ?? '' }}">
                            Edit
                        </button>

                        <form method="POST" action="/admin/paket/{{ $paket['id_paket'] ?? '' }}/nonaktif" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Nonaktifkan paket ini?')">
                                Nonaktif
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Paket -->
                <div class="modal fade" id="editPaketModal{{ $paket['id_paket'] ?? '' }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="/admin/paket/{{ $paket['id_paket'] ?? '' }}/update">
                                @csrf

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Paket PS</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">ID Paket</label>
                                        <input type="text" class="form-control" value="{{ $paket['id_paket'] ?? '' }}" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nama Paket</label>
                                        <input type="text" name="nama_paket" class="form-control" value="{{ $paket['nama_paket'] ?? '' }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tipe</label>
                                        <select name="tipe" class="form-select" required>
                                            <option value="Paket" {{ ($paket['tipe'] ?? '') == 'Paket' ? 'selected' : '' }}>Paket</option>
                                            <option value="Personal" {{ ($paket['tipe'] ?? '') == 'Personal' ? 'selected' : '' }}>Personal</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Durasi Menit</label>
                                        <input type="number" name="durasi_menit" class="form-control" value="{{ $paket['durasi_menit'] ?? 0 }}" required>
                                        <small class="text-secondary">Untuk personal isi 0.</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Harga PS4</label>
                                        <input type="number" name="harga_ps4" class="form-control" value="{{ $paket['harga_ps4'] ?? 0 }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Harga PS5</label>
                                        <input type="number" name="harga_ps5" class="form-control" value="{{ $paket['harga_ps5'] ?? 0 }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="Aktif" {{ ($paket['status'] ?? '') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="Nonaktif" {{ ($paket['status'] ?? '') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-secondary py-4">
                        Data paket belum ada atau belum berhasil dibaca dari Google Sheets.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="alert alert-info mt-3 mb-0">
        Data pada tabel ini dibaca dari sheet <strong>Data_Paket</strong>.
    </div>
</div>

<!-- Modal Tambah Paket -->
<div class="modal fade" id="paketModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin/paket">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Paket PS</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ID Paket</label>
                        <input type="text" name="id_paket" class="form-control" placeholder="Contoh: PKT04" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Paket</label>
                        <input type="text" name="nama_paket" class="form-control" placeholder="Contoh: 4 Jam" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="tipe" class="form-select" required>
                            <option value="Paket">Paket</option>
                            <option value="Personal">Personal</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Durasi Menit</label>
                        <input type="number" name="durasi_menit" class="form-control" placeholder="Contoh: 240" required>
                        <small class="text-secondary">Untuk personal isi 0.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga PS4</label>
                        <input type="number" name="harga_ps4" class="form-control" placeholder="Contoh: 40000" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga PS5</label>
                        <input type="number" name="harga_ps5" class="form-control" placeholder="Contoh: 52000" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="alert alert-info mb-0">
                        Jika disimpan, paket akan masuk ke sheet Data_Paket.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
