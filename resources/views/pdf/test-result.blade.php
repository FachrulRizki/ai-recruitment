<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Tes</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; }
        h1 { text-align:center; }
        .box { border:1px solid #ddd; padding:10px; margin-bottom:10px; }
        .correct { color: green; font-weight:bold; }
        .wrong { color: red; font-weight:bold; }
    </style>
</head>
<body>

<h1>HASIL TES</h1>

<p><strong>Nama Kandidat:</strong> {{ $session->candidate_name }}</p>
<p><strong>Nama Tes:</strong> {{ $session->test->name }}</p>
<p><strong>Skor:</strong> {{ $session->score }} / {{ $session->test->questions->count() }}</p>

<hr>

@foreach($session->answers as $answer)
    <div class="box">
        <p><strong>Soal:</strong> {{ $answer->question->question_text }}</p>
        <p>Jawaban Kandidat: {{ $answer->answer }}</p>
        <p>Jawaban Benar: {{ $answer->question->correct_answer }}</p>

        @if($answer->answer === $answer->question->correct_answer)
            <p class="correct">BENAR</p>
        @else
            <p class="wrong">SALAH</p>
        @endif
    </div>
@endforeach

</body>
</html>
