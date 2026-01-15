<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\TestSession;
use App\Models\Answer;
use Illuminate\Support\Facades\Auth;

class ExamRunner extends Component
{
    /** @var TestSession */
    public TestSession $session;

    public $questions;
    public $currentIndex = 0;
    public $currentAnswer;

    public function mount($token)
    {
        // ambil session berdasarkan token
        $this->session = TestSession::where('token', $token)->firstOrFail();

        // ambil semua soal sesuai urutan
        $this->questions = $this->session
            ->test
            ->questions()
            ->orderBy('order')
            ->get();

        // tandai tes mulai kalau status pending
        if ($this->session->status === 'pending') {
            $this->session->update([
                'status' => 'running',
                'started_at' => now(),
            ]);
        }
    }

    public function submitAnswer()
    {
        // ambil soal saat ini
        $question = $this->questions[$this->currentIndex];

        // simpan jawaban user
        Answer::updateOrCreate(
            [
                'test_session_id' => $this->session->id,
                'question_id' => $question->id,
            ],
            [
                'answer' => $this->currentAnswer
            ]
        );

        // tambah skor sementara jika jawaban benar
        if ($this->currentAnswer === $question->correct_answer) {
            $this->session->increment('score');
        }

        // reset jawaban
        $this->currentAnswer = null;

        // pindah ke soal berikutnya
        $this->currentIndex++;

        // kalau sudah soal terakhir, finish exam
        if ($this->currentIndex >= $this->questions->count()) {
            $this->finishExam();
        }
    }

    public function finishExam()
    {
        // simpan final score dan user_id
        $this->session->update([
            'status' => 'finished',
            'finished_at' => now(),
            'user_id' => Auth::id(), // null kalau guest
        ]);

        // redirect ke halaman hasil
        return redirect()->route('exam.finished', ['token' => $this->session->token]);
    }

    public function render()
    {
        return view('livewire.exam-runner', [
            'currentIndex' => $this->currentIndex,
            'questions' => $this->questions,
        ]);
    }
}
