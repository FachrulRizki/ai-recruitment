<?php

namespace App\Http\Controllers;

use App\Models\TestSession;

class ExamResultController extends Controller
{
    public function show(TestSession $session)
    {
        return view('exam.finished', compact('session'));
    }
}
