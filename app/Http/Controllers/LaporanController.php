<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['customer', 'service'])->get();

        return view('laporan.index', compact('transaksis'));
    }
    public function cetakPdf()
{
    $transaksis = Transaksi::with(['customer', 'service'])->get();

    $pdf = Pdf::loadView('laporan.pdf', compact('transaksis'))
              ->setPaper('a4', 'landscape');

    return $pdf->stream('laporan-data-laporan.pdf');
}
}