<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class AdminReportController extends Controller
{
    public function merchants(): Response
    {
        $merchants = Merchant::withCount('menuItems')->orderBy('name')->get();
        $pdf = Pdf::loadView('admin.reports.merchants', [
            'merchants' => $merchants,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-merchant-'.now()->format('Ymd-His').'.pdf');
    }
}
