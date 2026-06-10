<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;

class AdminProdukController extends Controller
{
    public function index(GoogleSheetService $sheet)
    {
        $produks = $sheet->getRows('Data_Produk');

        $stokMenipis = collect($produks)
            ->where('status', 'Aktif')
            ->filter(function ($produk) {
                return (int) ($produk['stok'] ?? 0) <= 5;
            })
            ->values()
            ->toArray();

        return view('admin-produk', compact('produks', 'stokMenipis'));
    }

    public function store(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'id_produk' => 'required',
            'nama_produk' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'status' => 'required',
        ]);

        $sheet->appendRow('Data_Produk', [
            $request->id_produk,
            $request->nama_produk,
            $request->kategori,
            $request->harga,
            $request->stok,
            $request->status,
        ]);

        return redirect('/admin/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, GoogleSheetService $sheet, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'status' => 'required',
        ]);

        $sheet->updateRowByKey('Data_Produk', 'id_produk', $id, [
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'status' => $request->status,
        ]);

        \Illuminate\Support\Facades\Cache::forget('data_produk');

        return redirect('/admin/produk')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function nonaktif(GoogleSheetService $sheet, string $id_produk)
    {
        $produks = $sheet->getRows('Data_Produk');

        $produk = collect($produks)->firstWhere('id_produk', $id_produk);

        if (!$produk) {
            return redirect('/admin/produk')->withErrors('Produk tidak ditemukan.');
        }

        $sheet->updateRowByKey('Data_Produk', 'id_produk', $id_produk, [
            'id_produk' => $produk['id_produk'],
            'nama_produk' => $produk['nama_produk'],
            'kategori' => $produk['kategori'],
            'harga' => $produk['harga'],
            'stok' => $produk['stok'],
            'status' => 'Nonaktif',
        ]);

        return redirect('/admin/produk')->with('success', 'Produk berhasil dinonaktifkan.');
    }
}
