<!doctype html>
<html>
<head>
    <title>Mulai Tes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md text-center">
    <h1 class="text-3xl font-bold mb-4">Selamat Datang</h1>

    <p class="text-gray-600 mb-2">Nama Kandidat:</p>
    <h2 class="text-xl font-semibold mb-4">{{ $session->candidate_name }}</h2>

    <p class="text-gray-600 mb-4">Tes: <span class="font-medium">{{ $session->test->name }}</span></p>

    <form method="POST" action="{{ route('exam.begin', $session->token) }}">
        @csrf
        <button class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
            Mulai Tes
        </button>
    </form>
</div>

</body>
</html>
