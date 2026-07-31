<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Response;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as Pdf;

class PrescriptionPrintController extends Controller
{
    public function __invoke(Prescription $prescription): Response
    {
        $prescription->loadMissing([
            'patient',
            'doctor',
            'session',
        ]);

        $pdf = Pdf::loadView('pdf.prescription', ['prescription' => $prescription], [], [
            'mode'        => 'utf-8',
            'format'      => 'A4',
            'autoArabic'  => true,
            'margin_top'  => 0,
            'margin_left' => 0,
            'margin_right'=> 0,
        ]);

        $filename = sprintf(
            'prescription-%s-%s.pdf',
            str($prescription->patient->full_name)->slug(),
            $prescription->created_at->format('Y-m-d'),
        );

        return $pdf->download($filename);
    }
}
