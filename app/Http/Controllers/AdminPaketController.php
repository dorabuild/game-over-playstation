<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;

class AdminPaketController extends Controller
{
    public function index(GoogleSheetService $sheet)
    {
        $pakets = $sheet->getRows('Data_Paket');

        return view('admin-paket', compact('pakets'));
    }

    public function store(Request $request, GoogleSheetService $sheet)
    {
        $request->validate([
            'id_paket' => 'required',
            'nama_paket' => 'required',
            'tipe' => 'required',
            'durasi_menit' => 'required|numeric',
            'harga_ps4' => 'required|numeric',
            'harga_ps5' => 'required|numeric',
            'status' => 'required',
        ]);

        $sheet->appendRow('Data_Paket', [
            $request->id_paket,
            $request->nama_paket,
            $request->tipe,
            $request->durasi_menit,
            $request->harga_ps4,
            $request->harga_ps5,
            $request->status,
        ]);

        return redirect('/admin/paket')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function update(Request $request, GoogleSheetService $sheet, string $id_paket)
    {
        $request->validate([
            'nama_paket' => 'required',
            'tipe' => 'required',
            'durasi_menit' => 'required|numeric',
            'harga_ps4' => 'required|numeric',
            'harga_ps5' => 'required|numeric',
            'status' => 'required',
        ]);

        $sheet->updateRowByKey('Data_Paket', 'id_paket', $id_paket, [
            'id_paket' => $id_paket,
            'nama_paket' => $request->nama_paket,
            'tipe' => $request->tipe,
            'durasi_menit' => $request->durasi_menit,
            'harga_ps4' => $request->harga_ps4,
            'harga_ps5' => $request->harga_ps5,
            'status' => $request->status,
        ]);

        return redirect('/admin/paket')->with('success', 'Paket berhasil diperbarui.');
    }

    public function nonaktif(GoogleSheetService $sheet, string $id_paket)
    {
        $pakets = $sheet->getRows('Data_Paket');

        $paket = collect($pakets)->firstWhere('id_paket', $id_paket);

        if (!$paket) {
            return redirect('/admin/paket')->withErrors('Paket tidak ditemukan.');
        }

        $sheet->updateRowByKey('Data_Paket', 'id_paket', $id_paket, [
            'id_paket' => $paket['id_paket'],
            'nama_paket' => $paket['nama_paket'],
            'tipe' => $paket['tipe'],
            'durasi_menit' => $paket['durasi_menit'],
            'harga_ps4' => $paket['harga_ps4'],
            'harga_ps5' => $paket['harga_ps5'],
            'status' => 'Nonaktif',
        ]);

        return redirect('/admin/paket')->with('success', 'Paket berhasil dinonaktifkan.');
    }
}
