<?php

namespace App\Http\Controllers;

use App\Models\TestSession;
use Barryvdh\DomPDF\Facade\Pdf;

class ExamResultPdfController extends Controller
{
    public function download(TestSession $session)
    {
        $session->load(['test', 'answers.question']);

        $pdf = Pdf::loadView('pdf.test-result', [
            'session' => $session
        ])->setPaper('a4', 'portrait');

        return $pdf->download('hasil_tes_' . $session->candidate_name . '.pdf');
    }
}
