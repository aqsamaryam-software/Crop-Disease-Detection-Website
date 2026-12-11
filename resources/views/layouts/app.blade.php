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
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('scan.create') }}" class="bg-white text-green-700 px-4 py-1 rounded text-sm font-medium">+ New Scan</a>
            <a href="{{ route('crop-recommendation.index') }}" class="text-white text-sm">Crop Recommendations (فصلوں کی تجاویز)</a>
            <a href="{{ route('scan.history') }}" class="text-white text-sm">History</a>
            <a href="{{ route('about') }}" class="text-white text-sm underline underline-offset-4" aria-label="About Aqsa Maryam">{{ Auth::user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-green-900 text-white px-4 py-1 rounded text-sm">Logout</button>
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
