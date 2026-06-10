@extends('layouts.app')

@section('title', 'Admin Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Admin Produk</h2>
        <small class="text-secondary">Tambah dan ubah harga makanan/minuman</small>
    </div>

    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#produkModal">
        Tambah Produk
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

@if (!empty($stokMenipis))
    <div class="alert alert-warning">
        <strong>Peringatan Stok:</strong>
        Ada {{ count($stokMenipis) }} produk yang stoknya habis atau menipis.

        <ul class="mb-0 mt-2">
            @foreach ($stokMenipis as $item)
                <li>
                    {{ $item['nama_produk'] ?? '-' }}
                    —
                    Stok: {{ $item['stok'] ?? 0 }}
                    @if ((int) ($item['stok'] ?? 0) <= 0)
                        <strong>(Habis)</strong>
                    @else
                        <strong>(Menipis)</strong>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif

<div class="content-card">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($produks as $produk)
                <tr>
                    <td>{{ $produk['id_produk'] ?? '-' }}</td>
                    <td>{{ $produk['nama_produk'] ?? '-' }}</td>
                    <td>{{ $produk['kategori'] ?? '-' }}</td>
                    <td>
                        Rp{{ number_format((int) ($produk['harga'] ?? 0), 0, ',', '.') }}
                    </td>
                    <td>
                        @php
                            $stok = (int) ($produk['stok'] ?? 0);
                        @endphp

                        @if ($stok <= 0)
                            <span class="badge bg-danger">Habis</span>
                        @elseif ($stok <= 5)
                            <span class="badge bg-warning text-dark">Menipis: {{ $stok }}</span>
                        @else
                            <span class="badge bg-success">{{ $stok }}</span>
                        @endif
                    </td>
                    <td>
                        @if (($produk['status'] ?? '') == 'Aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">{{ $produk['status'] ?? 'Nonaktif' }}</span>
                        @endif
                    </td>
                    <td>
                        <button
                            class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#editProdukModal{{ $produk['id_produk'] ?? '' }}">
                            Edit
                        </button>

                        <form method="POST" action="/admin/produk/{{ $produk['id_produk'] ?? '' }}/nonaktif" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Nonaktifkan produk ini?')">
                                Nonaktif
                            </button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="editProdukModal{{ $produk['id_produk'] ?? '' }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="/admin/produk/{{ $produk['id_produk'] ?? '' }}/update">
                                @csrf

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Produk</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">ID Produk</label>
                                        <input type="text" class="form-control" value="{{ $produk['id_produk'] ?? '' }}" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nama Produk</label>
                                        <input type="text" name="nama_produk" class="form-control" value="{{ $produk['nama_produk'] ?? '' }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Kategori</label>
                                        <select name="kategori" class="form-select" required>
                                            <option value="Makanan" {{ ($produk['kategori'] ?? '') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                            <option value="Minuman" {{ ($produk['kategori'] ?? '') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                            <option value="Snack" {{ ($produk['kategori'] ?? '') == 'Snack' ? 'selected' : '' }}>Snack</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Harga</label>
                                        <input type="number" name="harga" class="form-control" value="{{ $produk['harga'] ?? 0 }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Stok</label>
                                        <input type="number" name="stok" class="form-control" value="{{ $produk['stok'] ?? 0 }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="Aktif" {{ ($produk['status'] ?? '') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="Nonaktif" {{ ($produk['status'] ?? '') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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
                    <td colspan="7" class="text-center text-secondary py-4">
                        Data produk belum ada atau belum berhasil dibaca dari Google Sheets.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="alert alert-info mt-3 mb-0">
        Data pada tabel ini dibaca dari sheet <strong>Data_Produk</strong>.
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="produkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin/produk">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ID Produk</label>
                        <input type="text" name="id_produk" class="form-control" placeholder="Contoh: PRD005" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Es Teh" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 5000" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" placeholder="Contoh: 20" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="alert alert-info mb-0">
                        Jika disimpan, produk akan masuk ke sheet Data_Produk.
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
