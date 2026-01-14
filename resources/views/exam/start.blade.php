<!doctype html>
<html>
<head>
    <title>Start Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded shadow text-center">
    <h1 class="text-2xl font-bold mb-4">Selamat Datang</h1>

    <p class="mb-2">Nama Kandidat:</p>
    <h2 class="text-xl font-semibold">{{ $session->candidate_name }}</h2>

    <p class="mt-4">Tes: {{ $session->test->name }}</p>

    <form method="POST" action="{{ route('exam.begin', $session->token) }}">
        @csrf
        <button class="mt-6 bg-blue-600 text-white px-6 py-2 rounded">
            Mulai Tes
        </button>
    </form>
</div>

</body>
</html>
