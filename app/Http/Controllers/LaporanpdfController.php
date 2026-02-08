<?php

namespace App\Http\Controllers;
use App\Models\Penerimaan;
use Illuminate\Http\Request;

class LaporanpdfController extends Controller
{
    public function downloadPdf($id)
{
    $data = Penerimaan::with('detailBarang')->findOrFail($id);

    $pdf = \PDF::loadView('penerimaan.pdf', compact('data'))
               ->setPaper('A4', 'portrait');

    return $pdf->download('laporan-penerimaan-'.$data->id.'.pdf');
}

}
