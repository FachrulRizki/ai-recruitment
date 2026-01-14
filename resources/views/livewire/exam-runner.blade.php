<div class="max-w-xl mx-auto p-6 bg-white mt-10 rounded shadow">

    @php $q = $questions[$currentIndex] ?? null; @endphp

    @if($q)
        <h2 class="text-lg font-bold mb-4">
            Soal {{ $currentIndex+1 }} / {{ count($questions) }}
        </h2>

        <p class="mb-4">{{ $q->question_text }}</p>

        @foreach($q->options as $key => $opt)
            <label class="block mb-2">
                <input type="radio"
                       wire:model="currentAnswer"
                       value="{{ $key }}"
                       class="mr-2">
                {{ $opt }}
            </label>
        @endforeach

        <button 
          wire:click="submitAnswer"
          class="mt-4 bg-green-500 text-white px-4 py-2 rounded">
          Next
        </button>
    @else
        <h2 class="text-xl font-bold text-center">
            Tes selesai 🎉
        </h2>
    @endif
</div>
