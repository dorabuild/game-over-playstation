<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;
use Illuminate\Support\Facades\Cache;

class PenjualanProdukController extends Controller
{
    public function index(Request $request, GoogleSheetService $sheet)
    {
        $tanggalMulai = $request->get('tanggal_mulai', date('Y-m-d'));
        $tanggalSelesai = $request->get('tanggal_selesai', date('Y-m-d'));

        $pesanan = $sheet->getRows('Pesanan_Lunas');
        $pesananBatal = $sheet->getRows('Pesanan_Batal');

        $pesanan = collect($pesanan)
            ->filter(function ($item) use ($tanggalMulai, $tanggalSelesai) {
                $tanggalItem = $item['tanggal'] ?? null;

                return $tanggalItem >= $tanggalMulai && $tanggalItem <= $tanggalSelesai;
            })
            ->values()
            ->toArray();

        $jumlahPesanan = count($pesanan);

        $totalPenjualan = collect($pesanan)->sum(function ($item) {
            return (int) ($item['total_pesanan'] ?? 0);
        });

        $pesananBatal = collect($pesananBatal)
            ->filter(function ($item) use ($tanggalMulai, $tanggalSelesai) {
                $tanggalItem = $item['tanggal'] ?? null;

                return $tanggalItem >= $tanggalMulai && $tanggalItem <= $tanggalSelesai;
            })
            ->values()
            ->toArray();

        $jumlahPesananBatal = count($pesananBatal);

        $totalPesananBatal = collect($pesananBatal)->sum(function ($item) {
            return (int) ($item['total_pesanan'] ?? 0);
        });

        return view('penjualan-produk', compact(
            'tanggalMulai',
            'tanggalSelesai',
            'pesanan',
            'jumlahPesanan',
            'totalPenjualan',
            'pesananBatal',
            'jumlahPesananBatal',
            'totalPesananBatal'
        ));
    }

    public function store(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id_produk' => 'required',
            'items.*.nama_produk' => 'required',
            'items.*.harga' => 'required|numeric',
            'items.*.jumlah' => 'required|numeric|min:1',
            'metode_bayar' => 'required',
        ]);

        $items = $request->items;
        $produkList = $sheet->getRows('Data_Produk');

        $detailList = [];
        $totalPesanan = 0;
        $stokUpdate = [];

        foreach ($items as $item) {
            $idProduk = $item['id_produk'];
            $namaProduk = $item['nama_produk'];
            $harga = (int) $item['harga'];
            $jumlah = (int) $item['jumlah'];
            $subtotal = $harga * $jumlah;

            $produk = collect($produkList)->firstWhere('id_produk', $idProduk);

            if (!$produk) {
                return response()->json([
                    'success' => false,
                    'message' => "Produk {$namaProduk} tidak ditemukan.",
                ]);
            }

            if (($produk['status'] ?? '') !== 'Aktif') {
                return response()->json([
                    'success' => false,
                    'message' => "Produk {$namaProduk} tidak aktif.",
                ]);
            }

            $stokLama = (int) ($produk['stok'] ?? 0);

            if ($stokLama <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok {$namaProduk} sudah habis.",
                ]);
            }

            if ($jumlah > $stokLama) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok {$namaProduk} tidak cukup. Stok tersedia hanya {$stokLama}.",
                ]);
            }

            $stokUpdate[] = [
                'id_produk' => $idProduk,
                'stok_baru' => $stokLama - $jumlah,
            ];

            $detailList[] = $namaProduk . ' x' . $jumlah . ' = Rp' . number_format($subtotal, 0, ',', '.');
            $totalPesanan += $subtotal;
        }

        $idPesanan = 'PSN' . date('YmdHis');

        $sheet->appendRow('Pesanan_Lunas', [
            $idPesanan,
            date('Y-m-d'),
            date('H:i:s'),
            implode('; ', $detailList),
            $totalPesanan,
            $request->metode_bayar,
            'Lunas',
            'Admin',
        ]);

        foreach ($stokUpdate as $stok) {
            $sheet->updateRowByKey('Data_Produk', 'id_produk', $stok['id_produk'], [
                'stok' => $stok['stok_baru'],
            ]);
        }

        Cache::forget('data_produk');

        return response()->json([
            'success' => true,
            'message' => 'Penjualan produk berhasil disimpan.',
            'id_pesanan' => $idPesanan,
            'total_pesanan' => $totalPesanan,
            'stok_update' => $stokUpdate,
        ]);
    }

    public function batal(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'id_pesanan' => 'required',
            'alasan' => 'required',
        ]);

        $idPesanan = $request->id_pesanan;

        $pesananList = $sheet->getRows('Pesanan_Lunas');

        $pesanan = collect($pesananList)->firstWhere('id_pesanan', $idPesanan);

        if (!$pesanan) {
            return redirect('/penjualan-produk')
                ->with('error', 'Data pesanan tidak ditemukan.');
        }

        $idBatal = 'PBTL' . date('YmdHis');

        $sheet->appendRow('Pesanan_Batal', [
            $idBatal,
            $pesanan['id_pesanan'] ?? '',
            date('Y-m-d'),
            date('H:i:s'),
            $pesanan['detail_pesanan'] ?? '',
            $pesanan['total_pesanan'] ?? 0,
            $request->alasan,
            'Admin',
        ]);



        // Kembalikan stok berdasarkan detail pesanan
        $detailPesanan = $pesanan['detail_pesanan'] ?? '';
        $produkList = $sheet->getRows('Data_Produk');

        $items = explode(';', $detailPesanan);

        foreach ($items as $item) {
            $item = trim($item);

            if (!preg_match('/^(.*?) x(\d+)/', $item, $matches)) {
                continue;
            }

            $namaProduk = trim($matches[1]);
            $jumlah = (int) $matches[2];

            $produk = collect($produkList)->firstWhere('nama_produk', $namaProduk);

            if (!$produk) {
                continue;
            }

            $stokLama = (int) ($produk['stok'] ?? 0);
            $stokBaru = $stokLama + $jumlah;

            $sheet->updateRowByKey('Data_Produk', 'id_produk', $produk['id_produk'], [
                'stok' => $stokBaru,
            ]);
        }

        $sheet->deleteRowByKey('Pesanan_Lunas', 'id_pesanan', $idPesanan);

        Cache::forget('data_produk');

        return redirect('/penjualan-produk')
            ->with('success', 'Penjualan produk berhasil dibatalkan dan stok dikembalikan.');
    }
}
