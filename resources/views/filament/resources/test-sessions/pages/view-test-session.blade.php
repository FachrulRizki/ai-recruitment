<x-filament::page>
    <h2 class="text-xl font-bold mb-6">
        Hasil Tes: {{ $record->candidate_name }}
    </h2>

    <div class="space-y-6">
        @foreach($record->answers as $answer)
            <div class="p-4 border rounded-lg">
                <p class="font-semibold">
                    {{ $answer->question->question_text }}
                </p>

                <p class="mt-2">
                    Jawaban Kandidat:
                    <span class="font-bold">
                        {{ $answer->answer }}
                    </span>
                </p>

                <p class="mt-1">
                    Jawaban Benar:
                    <span class="font-bold text-green-600">
                        {{ $answer->question->correct_answer }}
                    </span>
                </p>

                @if($answer->answer === $answer->question->correct_answer)
                    <span class="text-sm text-green-600 font-semibold">✔ Benar</span>
                @else
                    <span class="text-sm text-red-600 font-semibold">✘ Salah</span>
                @endif
            </div>
        @endforeach
    </div>
</x-filament::page>
