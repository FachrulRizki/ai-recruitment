<div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 text-center space-y-6">
        <!-- Judul -->
        <h1 class="text-4xl font-extrabold text-green-600 animate-bounce">
            Tes Selesai 🎉
        </h1>

        <!-- Nama Kandidat -->
        <div>
            <p class="text-gray-500 text-sm uppercase tracking-wide">Nama Kandidat</p>
            <h2 class="text-2xl font-semibold text-gray-800">{{ $session->candidate_name }}</h2>
        </div>

        <!-- Nama Tes -->
        <div>
            <p class="text-gray-500 text-sm uppercase tracking-wide">Tes</p>
            <span class="text-lg font-medium text-gray-700">{{ $session->test->name }}</span>
        </div>

        <!-- Skor -->
        <div class="mt-4">
            <p class="text-gray-500 text-sm uppercase tracking-wide">Skor Anda</p>
            <div class="mt-2 inline-block bg-blue-50 text-blue-600 font-bold text-4xl px-8 py-4 rounded-2xl shadow-md">
                {{ $session->score }} / {{ $session->test->questions->count() }}
            </div>
        </div>

        <!-- Terima kasih -->
        <p class="text-gray-600 mt-4">Terima kasih telah mengikuti tes.</p>

        <!-- Tombol Kembali -->
        <a href="{{ route('dashboard') }}"
           class="inline-block mt-6 w-full bg-gray-800 hover:bg-gray-900 text-white font-semibold px-6 py-3 rounded-xl transition transform hover:scale-105">
            Kembali ke Dashboard
        </a>
    </div>
</div>
