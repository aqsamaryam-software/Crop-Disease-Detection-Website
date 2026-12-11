@extends('layouts.app')
@section('content')

<section class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-green-800 via-green-700 to-emerald-600 px-6 py-10 text-white shadow-xl md:px-10 md:py-12">
    <div class="pointer-events-none absolute -right-12 -top-16 h-64 w-64 rounded-full border-[28px] border-white/10"></div>
    <div class="pointer-events-none absolute -bottom-28 right-40 h-56 w-56 rounded-full bg-lime-300/10"></div>
    <div class="relative max-w-3xl">
        <p class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-sm font-semibold text-green-50 ring-1 ring-white/20">
            <span aria-hidden="true">🌱</span> Your farm companion
        </p>
        <h1 class="text-3xl font-bold tracking-tight md:text-4xl">Welcome back, {{ Auth::user()->name }}!</h1>
        <p class="mt-3 max-w-2xl text-base leading-7 text-green-50 md:text-lg">Check crop photos and explore general crop suggestions for your soil, season, and water availability.</p>
        <a href="{{ route('scan.create') }}" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 font-bold text-green-800 shadow-lg transition hover:-translate-y-0.5 hover:bg-green-50 focus:outline-none focus:ring-4 focus:ring-white/40">
            <span aria-hidden="true">🔍</span> Scan My Crop
        </a>
    </div>
</section>

<section class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-3" aria-label="Your farmer tools">
    <article class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">Your activity</p>
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-green-50 text-xl" aria-hidden="true">📷</span>
        </div>
        <p class="mt-3 text-4xl font-bold text-green-700">{{ $totalScans }}</p>
        <p class="mt-1 text-gray-600">Total crop checks</p>
    </article>
    <article class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">Easy to use</p>
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-50 text-xl" aria-hidden="true">🎙️</span>
        </div>
        <p class="mt-3 text-2xl font-bold text-blue-800">Voice support</p>
        <p class="mt-1 text-gray-600">English and Urdu</p>
    </article>
    <article class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">Made for farmers</p>
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-50 text-xl" aria-hidden="true">🌾</span>
        </div>
        <p class="mt-3 text-4xl font-bold text-amber-700">2</p>
        <p class="mt-1 text-gray-600">Helpful crop tools</p>
    </article>
</section>

<a href="{{ route('crop-recommendation.index') }}" class="group mb-8 flex flex-col gap-5 rounded-2xl border border-green-100 bg-gradient-to-r from-lime-50 to-emerald-50 p-6 shadow-sm transition hover:border-green-200 hover:shadow-md sm:flex-row sm:items-center sm:justify-between md:p-8">
    <div class="flex items-start gap-4">
        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-2xl shadow-sm" aria-hidden="true">🌿</span>
        <div>
            <h2 class="text-xl font-bold text-green-950">Choose crops for your soil</h2>
            <p class="mt-2 max-w-2xl leading-6 text-green-800">Get general crop suggestions based on your soil, season, and water availability.</p>
        </div>
    </div>
    <span class="inline-flex shrink-0 items-center justify-center rounded-xl bg-green-700 px-5 py-3 text-center font-bold text-white transition group-hover:bg-green-800">Explore recommendations <span class="ml-2" aria-hidden="true">→</span></span>
</a>

<section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-5 md:px-7">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Recent crop checks</h2>
            <p class="mt-1 text-sm text-gray-500">A quick look at your latest activity</p>
        </div>
        @if($recentScans->count() > 0)
            <a href="{{ route('scan.history') }}" class="rounded-lg px-3 py-2 text-sm font-bold text-green-800 transition hover:bg-green-50">View all history <span aria-hidden="true">→</span></a>
        @endif
    </div>

    @if($recentScans->count() > 0)
        <div class="divide-y divide-gray-100 px-6 md:px-7">
            @foreach($recentScans as $scan)
                <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Scanned crop" class="h-14 w-14 shrink-0 rounded-xl object-cover ring-1 ring-gray-200">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-gray-900">{{ $scan->disease_name }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ ucfirst($scan->crop_type) }} <span aria-hidden="true">·</span> {{ $scan->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full px-3 py-1 text-xs font-bold {{ $scan->status === 'completed' ? 'bg-green-50 text-green-800' : ($scan->status === 'pending' ? 'bg-amber-50 text-amber-800' : 'bg-red-50 text-red-800') }}">
                        <span class="h-2 w-2 rounded-full {{ $scan->status === 'completed' ? 'bg-green-500' : ($scan->status === 'pending' ? 'bg-amber-500' : 'bg-red-500') }}" aria-hidden="true"></span>
                        {{ ucfirst($scan->status) }}
                    </span>
                </div>
            @endforeach
        </div>
    @else
        <div class="px-6 py-10 text-center md:px-7">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-green-50 text-2xl" aria-hidden="true">🌱</span>
            <h3 class="mt-4 font-bold text-gray-900">No crop checks yet</h3>
            <p class="mt-1 text-sm text-gray-500">Upload your first crop photo to get started.</p>
            <a href="{{ route('scan.create') }}" class="mt-4 inline-flex rounded-lg bg-green-700 px-4 py-2 font-semibold text-white transition hover:bg-green-800">Start your first scan</a>
        </div>
    @endif
</section>

@endsection
