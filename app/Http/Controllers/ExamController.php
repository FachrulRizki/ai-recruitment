<?php

namespace App\Http\Controllers;

use App\Models\TestSession;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index($token)
    {
        $session = TestSession::where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        return view('exam.start', compact('session'));
    }

    public function begin(Request $request, $token)
    {
        $session = TestSession::where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        $session->update([
            'status' => 'running',
            'started_at' => now(),
        ]);

        return redirect()->route('exam.run', $session->token);
    }
}
