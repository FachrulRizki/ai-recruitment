<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\TestSessionsExport;
use Maatwebsite\Excel\Facades\Excel;

class TestSessionExcelController extends Controller
{
    public function download(Request $request)
    {
        return Excel::download(
            new TestSessionsExport(
                $request->test_id,
                $request->start_date,
                $request->end_date
            ),
            'laporan_hasil_tes.xlsx'
        );
    }
}
