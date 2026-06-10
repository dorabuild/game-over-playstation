<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;

class BelumBayarController extends Controller
{
    public function index(GoogleSheetService $sheet)
    {
        $billings = $sheet->getRows('Billing_Aktif');

        $billings = collect($billings)
            ->where('status', 'Belum Bayar')
            ->values()
            ->toArray();

        return view('belum-bayar', compact('billings'));
    }

    public function lunasi(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'id_billing' => 'required',
            'metode_bayar' => 'required',
        ]);

        $idBilling = $request->id_billing;
        $metodeBayar = $request->metode_bayar;

        $billings = $sheet->getRows('Billing_Aktif');

        $billing = collect($billings)
            ->firstWhere('id_billing', $idBilling);

        if (!$billing) {
            return redirect('/belum-bayar')
                ->with('error', 'Data billing tidak ditemukan.');
        }

        if (($billing['status'] ?? '') !== 'Belum Bayar') {
            return redirect('/belum-bayar')
                ->with('error', 'Transaksi ini bukan status belum bayar.');
        }

        $sheet->appendRow('Billing_Lunas', [
            $billing['id_billing'] ?? '',
            $billing['tanggal'] ?? date('Y-m-d'),
            $billing['id_tv'] ?? '',
            $billing['id_console'] ?? '',
            $billing['jenis_billing'] ?? '',
            $billing['id_paket'] ?? '',
            $billing['nama_paket'] ?? '',
            $billing['jam_mulai'] ?? '',
            $billing['jam_selesai_aktual'] ?? ($billing['jam_selesai_rencana'] ?? ''),
            $billing['durasi_menit'] ?? '',
            $billing['tarif_per_jam'] ?? '',
            $billing['total_ps'] ?? 0,
            $billing['detail_pesanan'] ?? '',
            $billing['total_makanan'] ?? 0,
            $billing['total_tagihan'] ?? 0,
            'Lunas',
            $metodeBayar,
            'Admin',
        ]);

        $sheet->deleteRowByKey('Billing_Aktif', 'id_billing', $idBilling);

        return redirect('/belum-bayar')
            ->with('success', 'Transaksi berhasil dilunasi.');
    }
}
