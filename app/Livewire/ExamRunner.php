<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\TestSession;
use App\Models\Answer;

class ExamRunner extends Component
{
    public $session;
    public $questions;
    public $currentIndex = 0;
    public $currentAnswer = null;

    public function mount($token)
    {
        $this->session = TestSession::where('token', $token)->firstOrFail();

        // load soal
        $this->questions = $this->session->test->questions;

        // tandai mulai
        $this->session->update([
            'started_at' => now(),
            'status' => 'running',
        ]);
    }

    public function submitAnswer()
    {
        $question = $this->questions[$this->currentIndex];

        Answer::updateOrCreate(
            [
                'test_session_id' => $this->session->id,
                'question_id' => $question->id,
            ],
            [
                'answer' => $this->currentAnswer,
            ]
        );

        $this->currentAnswer = null;
        $this->currentIndex++;

        if ($this->currentIndex >= count($this->questions)) {
            return $this->finishExam();
        }
    }

    public function finishExam()
    {
        $this->session->update([
            'status' => 'finished',
            'finished_at' => now(),
        ]);

        return redirect()->route('exam.finished', $this->session->id);
    }

    public function render()
    {
        return view('livewire.exam-runner');
    }
}
