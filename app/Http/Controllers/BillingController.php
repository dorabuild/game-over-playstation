<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;
use Illuminate\Support\Facades\Cache;

class BillingController extends Controller
{
    public function store(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'id_tv' => 'required',
            'id_console' => 'required',
            'jenis_billing' => 'required',
            'id_paket' => 'required',
            'nama_paket' => 'required',
            'durasi_menit' => 'required|numeric',
            'tarif_per_jam' => 'required|numeric',
            'total_ps' => 'required|numeric',
        ]);

        $idBilling = 'BIL' . date('YmdHis');

        $tanggal = date('Y-m-d');
        $jamMulai = date('H:i:s');

        $jamSelesaiRencana = '';

        if ($request->jenis_billing === 'Paket') {
            $jamSelesaiRencana = date('H:i:s', strtotime("+{$request->durasi_menit} minutes"));
        }

        $sheet->appendRow('Billing_Aktif', [
            $idBilling,
            $tanggal,
            $request->id_tv,
            $request->id_console,
            $request->jenis_billing,
            $request->id_paket,
            $request->nama_paket,
            $jamMulai,
            $jamSelesaiRencana,
            '',
            $request->durasi_menit,
            $request->tarif_per_jam,
            $request->total_ps,
            '',
            0,
            $request->total_ps,
            'Berjalan',
            '',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Billing berhasil dimulai.',
            'id_billing' => $idBilling,
            'jam_mulai' => $jamMulai,
            'jam_selesai_rencana' => $jamSelesaiRencana,
        ]);
    }

    public function bayar(Request $request, GoogleSheetService $sheet)
{
    $request->validate([
        'id_billing' => 'required',
        'id_tv' => 'required',
        'id_console' => 'required',
        'jenis_billing' => 'required',
        'id_paket' => 'required',
        'nama_paket' => 'required',
        'jam_mulai' => 'required',
        'durasi_menit' => 'required|numeric',
        'tarif_per_jam' => 'required|numeric',
        'total_ps' => 'required|numeric',
        'detail_pesanan' => 'nullable',
        'total_makanan' => 'required|numeric',
        'total_tagihan' => 'required|numeric',
        'metode_bayar' => 'required',
    ]);

    $tanggal = date('Y-m-d');
    $jamSelesai = date('H:i:s');

    $sheet->appendRow('Billing_Lunas', [
        $request->id_billing,
        $tanggal,
        $request->id_tv,
        $request->id_console,
        $request->jenis_billing,
        $request->id_paket,
        $request->nama_paket,
        $request->jam_mulai,
        $jamSelesai,
        $request->durasi_menit,
        $request->tarif_per_jam,
        $request->total_ps,
        $request->detail_pesanan ?? '',
        $request->total_makanan,
        $request->total_tagihan,
        'Lunas',
        $request->metode_bayar,
        'Admin',
    ]);

    $sheet->deleteRowByKey('Billing_Aktif', 'id_billing', $request->id_billing);

    return response()->json([
        'success' => true,
        'message' => 'Billing berhasil dilunaskan.',
    ]);
}

    public function batal(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'id_billing' => 'required',
            'id_tv' => 'required',
            'id_console' => 'required',
            'jenis_billing' => 'required',
            'nama_paket' => 'required',
            'jam_mulai' => 'required',
            'total_ps' => 'required|numeric',
            'total_makanan' => 'required|numeric',
            'alasan' => 'required',
            'catatan' => 'nullable',
        ]);

        $tanggal = date('Y-m-d');
        $jamBatal = date('H:i:s');

        $idBatal = 'BTL' . date('YmdHis');

        $sheet->appendRow('Billing_Batal', [
            $idBatal,
            $request->id_billing,
            $tanggal,
            $request->id_tv,
            $request->id_console,
            $request->jenis_billing,
            $request->nama_paket,
            $request->jam_mulai,
            $jamBatal,
            $request->total_ps,
            $request->total_makanan,
            $request->alasan,
            $request->catatan ?? '',
            'Admin',
        ]);

        $sheet->deleteRowByKey('Billing_Aktif', 'id_billing', $request->id_billing);

        return response()->json([
            'success' => true,
            'message' => 'Billing berhasil dibatalkan.',
        ]);
    }

    public function akhiriBelumBayar(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'id_billing' => 'required',
            'id_tv' => 'required',
            'id_console' => 'required',
            'jenis_billing' => 'required',
            'id_paket' => 'required',
            'nama_paket' => 'required',
            'jam_mulai' => 'required',
            'durasi_menit' => 'required|numeric',
            'tarif_per_jam' => 'required|numeric',
            'total_ps' => 'required|numeric',
            'detail_pesanan' => 'nullable',
            'total_makanan' => 'required|numeric',
            'total_tagihan' => 'required|numeric',
        ]);

        $tanggal = date('Y-m-d');
        $jamSelesaiAktual = date('H:i:s');

        $jamSelesaiRencana = '';

        if ($request->jenis_billing === 'Paket') {
            $jamSelesaiRencana = date('H:i:s', strtotime($request->jam_mulai . " +{$request->durasi_menit} minutes"));
        }

        $sheet->updateRowByKey('Billing_Aktif', 'id_billing', $request->id_billing, [
            'id_billing' => $request->id_billing,
            'tanggal' => $tanggal,
            'id_tv' => $request->id_tv,
            'id_console' => $request->id_console,
            'jenis_billing' => $request->jenis_billing,
            'id_paket' => $request->id_paket,
            'nama_paket' => $request->nama_paket,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai_rencana' => $jamSelesaiRencana,
            'jam_selesai_aktual' => $jamSelesaiAktual,
            'durasi_menit' => $request->durasi_menit,
            'tarif_per_jam' => $request->tarif_per_jam,
            'total_ps' => $request->total_ps,
            'detail_pesanan' => $request->detail_pesanan ?? '',
            'total_makanan' => $request->total_makanan,
            'total_tagihan' => $request->total_tagihan,
            'status' => 'Belum Bayar',
            'catatan' => 'Diakhiri belum bayar',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Billing berhasil diakhiri sebagai belum bayar.',
        ]);
    }

    public function tambahPesanan(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'id_billing' => 'required',
            'id_tv' => 'required',
            'id_console' => 'required',
            'jenis_billing' => 'required',
            'id_paket' => 'required',
            'nama_paket' => 'required',
            'jam_mulai' => 'required',
            'durasi_menit' => 'required|numeric',
            'tarif_per_jam' => 'required|numeric',
            'total_ps' => 'required|numeric',
            'detail_pesanan' => 'nullable',
            'total_makanan' => 'required|numeric',
            'total_tagihan' => 'required|numeric',
            'status' => 'required',
            'pesanan_items' => 'nullable',
        ]);

        $tanggal = date('Y-m-d');

        $jamSelesaiRencana = '';

        if ($request->jenis_billing === 'Paket') {
            $jamSelesaiRencana = date('H:i:s', strtotime($request->jam_mulai . " +{$request->durasi_menit} minutes"));
        }

        // Update data billing aktif
        $sheet->updateRowByKey('Billing_Aktif', 'id_billing', $request->id_billing, [
            'id_billing' => $request->id_billing,
            'tanggal' => $tanggal,
            'id_tv' => $request->id_tv,
            'id_console' => $request->id_console,
            'jenis_billing' => $request->jenis_billing,
            'id_paket' => $request->id_paket,
            'nama_paket' => $request->nama_paket,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai_rencana' => $jamSelesaiRencana,
            'jam_selesai_aktual' => '',
            'durasi_menit' => $request->durasi_menit,
            'tarif_per_jam' => $request->tarif_per_jam,
            'total_ps' => $request->total_ps,
            'detail_pesanan' => $request->detail_pesanan ?? '',
            'total_makanan' => $request->total_makanan,
            'total_tagihan' => $request->total_tagihan,
            'status' => $request->status,
            'catatan' => '',
        ]);

        // Kurangi stok produk
        $pesananItems = $request->input('pesanan_items', []);

        if (is_string($pesananItems)) {
            $pesananItems = json_decode($pesananItems, true) ?? [];
        }

        $produkList = $sheet->getRows('Data_Produk');

        foreach ($pesananItems as $item) {
            $idProduk = $item['id_produk'] ?? null;
            $jumlahBeli = (int) ($item['jumlah'] ?? 0);

            if (!$idProduk || $jumlahBeli <= 0) {
                continue;
            }

            $produk = collect($produkList)->firstWhere('id_produk', $idProduk);

            if (!$produk) {
                continue;
            }

            $stokLama = (int) ($produk['stok'] ?? 0);
            $stokBaru = max(0, $stokLama - $jumlahBeli);

            $sheet->updateRowByKey('Data_Produk', 'id_produk', $idProduk, [
                'stok' => $stokBaru,
            ]);
        }

        Cache::forget('data_produk');

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil ditambahkan dan stok produk diperbarui.',
        ]);
    }
}
