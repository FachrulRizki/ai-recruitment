<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Test;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $test = Test::first();

        if (! $test) {
            $this->command->error('TEST TABLE EMPTY — TestSeeder not running!');
            return;
        }

        Question::create([
            'test_id' => $test->id,
            'question_text' => '2 + 2 = ?',
            'options' => ['3', '4', '5'],
            'correct_answer' => '4',
            'order' => 1,
        ]);

        Question::create([
            'test_id' => $test->id,
            'question_text' => '5 + 3 = ?',
            'options' => ['6', '7', '8'],
            'correct_answer' => '8',
            'order' => 2,
        ]);
    }
}
