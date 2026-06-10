<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetService;

class BillingAktifController extends Controller
{
    public function index(GoogleSheetService $sheet)
    {
        $billings = $sheet->getRows('Billing_Aktif');

        $billings = collect($billings)
            ->whereIn('status', ['Berjalan', 'Belum Bayar'])
            ->values()
            ->toArray();

        return view('billing-aktif', compact('billings'));
    }
}
