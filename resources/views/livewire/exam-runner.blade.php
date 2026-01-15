<div class="max-w-2xl mx-auto p-6 bg-white mt-10 rounded-xl shadow-lg">
    @php $q = $questions[$currentIndex] ?? null; @endphp

    @if ($q)
        <!-- Progress Bar -->
        <div class="mb-4">
            <div class="bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ (($currentIndex+1)/count($questions))*100 }}%"></div>
            </div>
            <p class="text-right text-sm text-gray-500 mt-1">
                Soal {{ $currentIndex + 1 }} / {{ count($questions) }}
            </p>
        </div>

        <h2 class="text-xl font-bold mb-4">{{ $q->question_text }}</h2>

        <div class="space-y-3">
            @foreach ($q->options as $opt)
                <label class="flex items-center bg-gray-100 p-3 rounded-lg hover:bg-blue-50 cursor-pointer transition">
                    <input type="radio" wire:model="currentAnswer" value="{{ $opt }}" class="mr-3">
                    <span>{{ $opt }}</span>
                </label>
            @endforeach
        </div>

        <button wire:click="submitAnswer"
                class="mt-6 w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
            Next
        </button>

    @else
        <h2 class="text-2xl font-bold text-center">Tes selesai 🎉</h2>
    @endif
</div>
