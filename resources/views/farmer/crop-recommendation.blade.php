@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Soil-Based Crop Recommendation</h1>
    <p class="mt-1 text-gray-600">Choose your soil, growing season, and available water to see general crop suggestions.</p>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('crop-recommendation.recommend') }}" class="rounded-xl bg-white p-6 shadow">
        @csrf

        <label for="soil_type" class="mb-2 block font-medium text-gray-700">Soil type</label>
        <select id="soil_type" name="soil_type" required class="mb-1 w-full rounded-lg border border-gray-300 p-3">
            <option value="">Select soil type</option>
            @foreach($soils as $value => $label)
                <option value="{{ $value }}" @selected(old('soil_type', $inputs['soil_type'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('soil_type')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <label for="season" class="mb-2 mt-4 block font-medium text-gray-700">Growing season</label>
        <select id="season" name="season" required class="mb-1 w-full rounded-lg border border-gray-300 p-3">
            <option value="">Select season</option>
            @foreach($seasons as $value => $label)
                <option value="{{ $value }}" @selected(old('season', $inputs['season'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('season')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <label for="water_availability" class="mb-2 mt-4 block font-medium text-gray-700">Water availability</label>
        <select id="water_availability" name="water_availability" required class="mb-1 w-full rounded-lg border border-gray-300 p-3">
            <option value="">Select water availability</option>
            @foreach($waterLevels as $value => $label)
                <option value="{{ $value }}" @selected(old('water_availability', $inputs['water_availability'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('water_availability')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <button type="submit" class="mt-5 w-full rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800">
            Find suitable crops
        </button>
    </form>

    <section class="rounded-xl border border-amber-200 bg-amber-50 p-6">
        <h2 class="font-semibold text-amber-900">Important</h2>
        <p class="mt-2 text-sm leading-6 text-amber-900">
            These are general educational suggestions, not a guarantee of yield. Soil test results (including pH), local climate, variety, planting dates, and local farming advice can change what is suitable. Check with your local agriculture extension office before planting.
        </p>
    </section>
</div>

@if(isset($recommendations))
    <section class="mt-8">
        <h2 class="mb-4 text-xl font-bold text-gray-800">Suggested crops</h2>

        @if($recommendations->isEmpty())
            <div class="rounded-xl bg-white p-6 text-gray-700 shadow">
                No crop in this starter guide matches the selected soil. Try checking your soil type or ask a local agriculture expert for advice.
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach($recommendations as $crop)
                    <article class="rounded-xl bg-white p-6 shadow">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-lg font-bold text-green-800">{{ $crop['name'] }}</h3>
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">{{ $crop['match'] }}</span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-gray-700">{{ $crop['note'] }}</p>
                        <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-gray-600">
                            @foreach($crop['reasons'] as $reason)
                                <li>{{ $reason }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endif
@endsection
