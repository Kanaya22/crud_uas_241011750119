<?php

namespace App\Http\Controllers;

use App\Models\Minuman;
use Barryvdh\DomPDF\Facade\Pdf;


class PDFController extends Controller
{


public function export()
{


$data = Minuman::all();


$pdf = Pdf::loadView(
'pdf.minuman',
compact('data')
);


return $pdf->download(
'laporan-minuman.pdf'
);


}


}