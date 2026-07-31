<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Patient;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as Pdf;
use Illuminate\Http\Response;

class PatientExportController extends Controller
{
    public function __invoke(Patient $patient): Response
    {
        $patient->loadMissing([
            'appointments.doctor',
            'sessions.doctor',
            'sessions.procedures.procType',
            'sessions.procedures.tooth',
            'teeth.tooth',
            'transactions',
            'prescriptions.doctor',
        ]);

        $pdf = Pdf::loadView('pdf.patient-report', ['patient' => $patient], [], [
            'mode'       => 'utf-8',
            'format'     => 'A4',
            'autoArabic' => true,
        ]);
        
        return $pdf->download('patient-' . $patient->id . '-report.pdf');
    }
}
