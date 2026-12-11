@extends('layouts.app')
@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">
        Welcome back, {{ Auth::user()->name }}!
    </h2>
    <p class="text-gray-500">Diagnose your crop diseases instantly with AI</p>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow text-center">
        <p class="text-3xl font-bold text-green-600">{{ $totalScans }}</p>
        <p class="text-gray-500 mt-1">Total Scans</p>
    </div>
    <div class="bg-green-600 rounded-xl p-5 shadow text-center text-white">
        <p class="text-3xl font-bold">AI</p>
        <p class="mt-1">Powered Detection</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow text-center">
        <p class="text-3xl font-bold text-green-600">38</p>
        <p class="text-gray-500 mt-1">Diseases Detected</p>
    </div>
</div>

<!-- Scan Button -->
<div class="bg-white rounded-xl p-8 shadow mb-6 text-center">
    <p class="text-gray-600 mb-2 text-lg font-medium">
        Ready to diagnose your crop?
    </p>
    <p class="text-gray-400 mb-6">
        Upload a clear photo of the infected crop leaf
    </p>
    <a href="{{ route('scan.create') }}"
        class="bg-green-600 text-white px-10 py-4 rounded-lg font-semibold 
               hover:bg-green-700 inline-block text-lg">
        🔍 Scan My Crop
    </a>
</div>

<div class="mb-6 rounded-xl bg-green-50 p-6 shadow">
    <h3 class="text-lg font-semibold text-green-900">Choose crops for your soil</h3>
    <p class="mt-2 mb-4 text-green-800">Get general crop suggestions based on your soil, season, and water availability.</p>
    <a href="{{ route('crop-recommendation.index') }}" class="inline-block rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800">
        Soil-Based Crop Recommendation
    </a>
</div>

<!-- Recent Scans -->
@if($recentScans->count() > 0)
<div class="bg-white rounded-xl p-6 shadow">
    <h3 class="font-semibold text-gray-700 mb-4">Recent Scans</h3>
    <div class="space-y-3">
        @foreach($recentScans as $scan)
        <div class="flex items-center justify-between border-b pb-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('storage/' . $scan->image_path) }}"
                    class="w-12 h-12 rounded-lg object-cover">
                <div>
                    <p class="font-medium text-gray-800">{{ $scan->disease_name }}</p>
                    <p class="text-xs text-gray-400">
                        {{ $scan->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
            <span class="text-xs px-3 py-1 rounded-full
                {{ $scan->status === 'completed' 
                    ? 'bg-green-100 text-green-700' 
                    : 'bg-red-100 text-red-700' }}">
                {{ $scan->status }}
            </span>
        </div>
        @endforeach
    </div>
    <a href="{{ route('scan.history') }}" 
       class="text-green-600 text-sm mt-4 inline-block">
        View all history →
    </a>
</div>
@else
<div class="bg-white rounded-xl p-6 shadow text-center">
    <p class="text-gray-400 text-lg mb-2">No scans yet!</p>
    <p class="text-gray-300 text-sm">
        Upload your first crop photo to get started
    </p>
</div>
@endif

@endsection
