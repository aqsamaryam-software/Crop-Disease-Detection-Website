<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CropDoctor - Crop Disease Checks and Crop Suggestions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/voice-assistant.js') }}" defer></script>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-green-700 text-white px-6 py-4 flex flex-wrap justify-between items-center gap-3 shadow">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold">🌿 CropDoctor</a>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('scan.create') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-green-800 shadow-sm transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-700">+ New Scan</a>
            <a href="{{ route('crop-recommendation.index') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-green-800 shadow-sm transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-700">Crop Recommendations (فصلوں کی تجاویز)</a>
            <a href="{{ route('scan.history') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-green-800 shadow-sm transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-700">History (تاریخ)</a>
            <a href="{{ route('about') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-green-800 shadow-sm transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-700" aria-label="About Aqsa Maryam">{{ Auth::user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-green-800 shadow-sm transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-700">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

</body>
</html>
