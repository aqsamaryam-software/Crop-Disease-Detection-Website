@extends('layouts.app')
@section('content')

<div class="max-w-xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Diagnosis Result</h2>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <!-- Crop Image -->
        <img src="{{ asset('storage/' . $scan->image_path) }}"
            class="w-full h-56 object-cover">

        <div class="p-6">
            @if($scan->status === 'completed')

                <!-- Disease Name -->
                <div class="mb-4 p-4 bg-red-50 rounded-lg">
                    <p class="text-xs text-gray-400 uppercase mb-1">
                        Detected Disease
                    </p>
                    <p class="text-xl font-bold text-red-600">
                        {{ $scan->disease_name }}
                    </p>
                </div>

                <!-- Confidence -->
                <div class="mb-4">
                    <p class="text-xs text-gray-400 uppercase mb-2">
                        AI Confidence
                    </p>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="bg-green-500 h-4 rounded-full text-center"
                            style="width: {{ $scan->confidence }}%">
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $scan->confidence }}% confident
                    </p>
                </div>

                <!-- Crop Type -->
                <div class="mb-4">
                    <p class="text-xs text-gray-400 uppercase mb-1">Crop Type</p>
                    <p class="text-gray-700 capitalize font-medium">
                        {{ $scan->crop_type }}
                    </p>
                </div>

                <!-- Solution -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <p class="text-xs text-gray-400 uppercase mb-2">
                        ✅ Recommended Solution
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $scan->solution }}
                    </p>
                </div>

            @elseif($scan->status === 'pending')

                <div class="text-center py-6">
                    <p class="text-4xl mb-3">⏳</p>
                    <p class="text-yellow-600 font-medium text-lg">
                        Still analyzing your crop...
                    </p>
                    <p class="text-gray-400 text-sm mt-2">
                        Please refresh the page in a few seconds
                    </p>
                </div>

            @else

                <div class="text-center py-6">
                    <p class="text-4xl mb-3">❌</p>
                    <p class="text-red-500 font-medium text-lg">
                        Diagnosis failed
                    </p>
                    <p class="text-gray-400 text-sm mt-2">
Please make sure your  API key is set correctly in your env file and try again.
                    </p>
                </div>

            @endif

            <!-- Action Buttons -->
            <div class="flex gap-3 mt-6">
                <a href="{{ route('scan.create') }}"
                    class="flex-1 bg-green-600 text-white py-3 rounded-lg 
                           text-center font-medium hover:bg-green-700">
                    🔍 Scan Again
                </a>
                <a href="{{ route('scan.history') }}"
                    class="flex-1 border border-gray-300 text-gray-600 py-3 
                           rounded-lg text-center font-medium hover:bg-gray-50">
                    📋 View History
                </a>
            </div>

            <!-- Back to Dashboard -->
            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" 
                   class="text-green-600 text-sm hover:underline">
                    ← Back to Dashboard
                </a>
            </div>