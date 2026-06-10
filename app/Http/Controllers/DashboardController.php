<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetService;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(GoogleSheetService $sheet)
    {
        // Data master dicache 10 menit karena jarang berubah
        $tvs = Cache::remember('data_tv', 600, function () use ($sheet) {
            return $sheet->getRows('Data_TV');
        });

        $consoles = Cache::remember('data_console', 600, function () use ($sheet) {
            return $sheet->getRows('Data_Console');
        });

        $pakets = Cache::remember('data_paket', 600, function () use ($sheet) {
            return $sheet->getRows('Data_Paket');
        });

        $produks = Cache::remember('data_produk', 600, function () use ($sheet) {
            return $sheet->getRows('Data_Produk');
        });

        // Data transaksi tetap dibaca langsung
        $billingAktif = $sheet->getRows('Billing_Aktif');
        $billingLunas = $sheet->getRows('Billing_Lunas');
        $pesananLunas = $sheet->getRows('Pesanan_Lunas');

        $hariIni = date('Y-m-d');

        $pendapatanBillingHariIni = collect($billingLunas)
            ->where('tanggal', $hariIni)
            ->sum(function ($item) {
                return (int) ($item['total_tagihan'] ?? 0);
            });

        $pendapatanProdukHariIni = collect($pesananLunas)
            ->where('tanggal', $hariIni)
            ->sum(function ($item) {
                return (int) ($item['total_pesanan'] ?? 0);
            });

        $pendapatanHariIni = $pendapatanBillingHariIni + $pendapatanProdukHariIni;

        $billingBerjalan = collect($billingAktif)
            ->where('status', 'Berjalan')
            ->count();

        $billingBelumBayar = collect($billingAktif)
            ->where('status', 'Belum Bayar')
            ->count();

        $totalTv = count($tvs);
        $tvKosong = $totalTv - $billingBerjalan - $billingBelumBayar;

        $pakets = collect($pakets)
            ->where('status', 'Aktif')
            ->values()
            ->toArray();

        $produks = collect($produks)
            ->where('status', 'Aktif')
            ->values()
            ->toArray();

        $consolesByTv = collect($consoles)
            ->where('status', 'Aktif')
            ->groupBy('id_tv')
            ->toArray();

        $billingByTv = collect($billingAktif)
            ->whereIn('status', ['Berjalan', 'Belum Bayar'])
            ->keyBy('id_tv')
            ->toArray();

        return view('dashboard', compact(
            'tvs',
            'consolesByTv',
            'pakets',
            'produks',
            'billingByTv',
            'pendapatanHariIni',
            'pendapatanBillingHariIni',
            'pendapatanProdukHariIni',
            'totalTv',
            'tvKosong',
            'billingBerjalan',
            'billingBelumBayar'
        ));
    }
}
