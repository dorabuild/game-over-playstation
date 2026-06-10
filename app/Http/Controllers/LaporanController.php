<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;

class LaporanController extends Controller
{
    public function index(Request $request, GoogleSheetService $sheet)
    {
        $tanggalMulai = $request->get('tanggal_mulai', date('Y-m-d'));
        $tanggalSelesai = $request->get('tanggal_selesai', date('Y-m-d'));

        // Ambil transaksi lunas billing PS
        $transaksi = $sheet->getRows('Billing_Lunas');

        $transaksi = collect($transaksi)
            ->filter(function ($item) use ($tanggalMulai, $tanggalSelesai) {
                $tanggalItem = $item['tanggal'] ?? null;

                return $tanggalItem >= $tanggalMulai && $tanggalItem <= $tanggalSelesai;
            })
            ->values()
            ->toArray();

        $totalPs = collect($transaksi)->sum(function ($item) {
            return (int) ($item['total_ps'] ?? 0);
        });

        $totalMakanan = collect($transaksi)->sum(function ($item) {
            return (int) ($item['total_makanan'] ?? 0);
        });

        $totalPendapatan = collect($transaksi)->sum(function ($item) {
            return (int) ($item['total_tagihan'] ?? 0);
        });

        $jumlahTransaksi = count($transaksi);

        $totalCash = collect($transaksi)
            ->where('metode_bayar', 'Cash')
            ->sum(function ($item) {
                return (int) ($item['total_tagihan'] ?? 0);
            });

        $totalQris = collect($transaksi)
            ->where('metode_bayar', 'QRIS')
            ->sum(function ($item) {
                return (int) ($item['total_tagihan'] ?? 0);
            });

        $totalTransfer = collect($transaksi)
            ->where('metode_bayar', 'Transfer')
            ->sum(function ($item) {
                return (int) ($item['total_tagihan'] ?? 0);
            });

        // Ambil penjualan produk langsung
        $pesananLangsung = $sheet->getRows('Pesanan_Lunas');

        $pesananLangsung = collect($pesananLangsung)
            ->filter(function ($item) use ($tanggalMulai, $tanggalSelesai) {
                $tanggalItem = $item['tanggal'] ?? null;

                return $tanggalItem >= $tanggalMulai && $tanggalItem <= $tanggalSelesai;
            })
            ->values()
            ->toArray();

        $jumlahPesananLangsung = count($pesananLangsung);

        $totalPesananLangsung = collect($pesananLangsung)->sum(function ($item) {
            return (int) ($item['total_pesanan'] ?? 0);
        });

        $totalCashProduk = collect($pesananLangsung)
            ->where('metode_bayar', 'Cash')
            ->sum(function ($item) {
                return (int) ($item['total_pesanan'] ?? 0);
            });

        $totalQrisProduk = collect($pesananLangsung)
            ->where('metode_bayar', 'QRIS')
            ->sum(function ($item) {
                return (int) ($item['total_pesanan'] ?? 0);
            });

        $totalTransferProduk = collect($pesananLangsung)
            ->where('metode_bayar', 'Transfer')
            ->sum(function ($item) {
                return (int) ($item['total_pesanan'] ?? 0);
            });

        // Total keseluruhan usaha
        $totalPendapatanKeseluruhan = $totalPendapatan + $totalPesananLangsung;

        // Gabungkan metode pembayaran billing PS + produk langsung
        $totalCashKeseluruhan = $totalCash + $totalCashProduk;
        $totalQrisKeseluruhan = $totalQris + $totalQrisProduk;
        $totalTransferKeseluruhan = $totalTransfer + $totalTransferProduk;

        // Ambil transaksi batal
        $batal = $sheet->getRows('Billing_Batal');

        $batal = collect($batal)
            ->filter(function ($item) use ($tanggalMulai, $tanggalSelesai) {
                $tanggalItem = $item['tanggal'] ?? null;

                return $tanggalItem >= $tanggalMulai && $tanggalItem <= $tanggalSelesai;
            })
            ->values()
            ->toArray();

        $jumlahBatal = count($batal);

        $totalBatalPs = collect($batal)->sum(function ($item) {
            return (int) ($item['total_ps'] ?? 0);
        });

        $totalBatalMakanan = collect($batal)->sum(function ($item) {
            return (int) ($item['total_makanan'] ?? 0);
        });

        $totalPotensiBatal = $totalBatalPs + $totalBatalMakanan;

        // Ambil transaksi belum bayar
        $belumBayar = $sheet->getRows('Billing_Aktif');

        $belumBayar = collect($belumBayar)
            ->filter(function ($item) use ($tanggalMulai, $tanggalSelesai) {
                $tanggalItem = $item['tanggal'] ?? null;

                return $tanggalItem >= $tanggalMulai && $tanggalItem <= $tanggalSelesai;
            })
            ->where('status', 'Belum Bayar')
            ->values()
            ->toArray();

        $jumlahBelumBayar = count($belumBayar);

        $totalBelumBayar = collect($belumBayar)->sum(function ($item) {
            return (int) ($item['total_tagihan'] ?? 0);
        });

        // Ambil penjualan produk yang dibatalkan
        $pesananBatal = $sheet->getRows('Pesanan_Batal');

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

        return view('laporan', compact(
            'tanggalMulai',
            'tanggalSelesai',
            'transaksi',
            'totalPs',
            'totalMakanan',
            'totalPendapatan',
            'jumlahTransaksi',
            'totalCash',
            'totalQris',
            'totalTransfer',
            'pesananLangsung',
            'jumlahPesananLangsung',
            'totalPesananLangsung',
            'totalCashProduk',
            'totalQrisProduk',
            'totalTransferProduk',
            'totalPendapatanKeseluruhan',
            'totalCashKeseluruhan',
            'totalQrisKeseluruhan',
            'totalTransferKeseluruhan',
            'batal',
            'jumlahBatal',
            'totalBatalPs',
            'totalBatalMakanan',
            'totalPotensiBatal',
            'belumBayar',
            'jumlahBelumBayar',
            'totalBelumBayar',
            'pesananBatal',
            'jumlahPesananBatal',
            'totalPesananBatal'
        ));
    }
}
