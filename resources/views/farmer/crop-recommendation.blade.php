@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Soil-Based Crop Recommendation <span lang="ur" dir="rtl">| زمین کے مطابق فصل کی تجویز</span></h1>
    <p class="mt-1 text-gray-600">Choose your soil, growing season, and available water to see general crop suggestions.</p>
    <p class="mt-1 text-gray-600" lang="ur" dir="rtl">اپنی زمین، موسم اور پانی کی دستیابی منتخب کریں تاکہ فصلوں کی عمومی تجاویز دیکھی جا سکیں۔</p>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('crop-recommendation.recommend') }}" class="rounded-xl bg-white p-6 shadow">
        @csrf

        <label for="soil_type" class="mb-2 block font-medium text-gray-700">Soil type <span lang="ur" dir="rtl">(مٹی کی قسم)</span></label>
        <select id="soil_type" name="soil_type" required class="mb-1 w-full rounded-lg border border-gray-300 p-3">
            <option value="">Select soil type (مٹی کی قسم منتخب کریں)</option>
            @foreach($soils as $value => $label)
                <option value="{{ $value }}" @selected(old('soil_type', $inputs['soil_type'] ?? '') === $value)>{{ $label }} ({{ ['sandy' => 'ریتلی', 'clay' => 'چکنی', 'loamy' => 'میرا', 'silt' => 'گاد والی', 'sandy_loam' => 'ریتلی میرا'][ $value ] }})</option>
            @endforeach
        </select>
        @error('soil_type')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <label for="season" class="mb-2 mt-4 block font-medium text-gray-700">Growing season <span lang="ur" dir="rtl">(فصل کا موسم)</span></label>
        <select id="season" name="season" required class="mb-1 w-full rounded-lg border border-gray-300 p-3">
            <option value="">Select season (موسم منتخب کریں)</option>
            @foreach($seasons as $value => $label)
                <option value="{{ $value }}" @selected(old('season', $inputs['season'] ?? '') === $value)>{{ $label }} ({{ ['cool' => 'سرد موسم', 'warm' => 'گرم موسم', 'rainy' => 'بارش کا موسم'][ $value ] }})</option>
            @endforeach
        </select>
        @error('season')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <label for="water_availability" class="mb-2 mt-4 block font-medium text-gray-700">Water availability <span lang="ur" dir="rtl">(پانی کی دستیابی)</span></label>
        <select id="water_availability" name="water_availability" required class="mb-1 w-full rounded-lg border border-gray-300 p-3">
            <option value="">Select water availability (پانی کی دستیابی منتخب کریں)</option>
            @foreach($waterLevels as $value => $label)
                <option value="{{ $value }}" @selected(old('water_availability', $inputs['water_availability'] ?? '') === $value)>{{ $label }} ({{ ['low' => 'کم', 'medium' => 'درمیانی', 'high' => 'زیادہ'][ $value ] }})</option>
            @endforeach
        </select>
        @error('water_availability')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <button type="submit" class="mt-5 w-full rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800">
            Find suitable crops <span lang="ur" dir="rtl">(موزوں فصلیں تلاش کریں)</span>
        </button>
    </form>

    <section class="rounded-xl border border-amber-200 bg-amber-50 p-6">
        <h2 class="font-semibold text-amber-900">Important <span lang="ur" dir="rtl">(اہم نوٹ)</span></h2>
        <p class="mt-2 text-sm leading-6 text-amber-900">
            These are general educational suggestions, not a guarantee of yield. Soil test results (including pH), local climate, variety, planting dates, and local farming advice can change what is suitable. Check with your local agriculture extension office before planting.
        </p>
        <p class="mt-2 text-sm leading-6 text-amber-900" lang="ur" dir="rtl">
            یہ صرف عمومی تعلیمی تجاویز ہیں، پیداوار کی ضمانت نہیں۔ مٹی کے ٹیسٹ (بشمول پی ایچ)، مقامی آب و ہوا، فصل کی قسم، کاشت کے وقت اور مقامی زرعی مشورے سے موزوں فصل بدل سکتی ہے۔ کاشت سے پہلے اپنے مقامی محکمۂ زراعت سے مشورہ کریں۔
        </p>
    </section>
</div>

@if(isset($recommendations))
    <section class="mt-8">
        <h2 class="mb-4 text-xl font-bold text-gray-800">Suggested crops <span lang="ur" dir="rtl">(تجویز کردہ فصلیں)</span></h2>

        @if($recommendations->isEmpty())
            <div class="rounded-xl bg-white p-6 text-gray-700 shadow">
                <p>No crop in this starter guide matches the selected soil. Try checking your soil type or ask a local agriculture expert for advice.</p>
                <p class="mt-2" lang="ur" dir="rtl">اس ابتدائی رہنما میں منتخب مٹی کے لیے کوئی فصل نہیں ملی۔ مٹی کی قسم دوبارہ چیک کریں یا مقامی زرعی ماہر سے مشورہ کریں۔</p>
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach($recommendations as $crop)
                    <article class="rounded-xl bg-white p-6 shadow">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-green-800">{{ $crop['name'] }}</h3>
                                <p class="text-lg font-bold text-green-800" lang="ur" dir="rtl">{{ $crop['name_ur'] }}</p>
                            </div>
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                {{ $crop['match'] }}<br><span lang="ur" dir="rtl">{{ $crop['match_ur'] }}</span>
                            </span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-gray-700">{{ $crop['note'] }}</p>
                        <p class="mt-2 text-sm leading-6 text-gray-700" lang="ur" dir="rtl">{{ $crop['note_ur'] }}</p>
                        <ul class="mt-3 space-y-2 text-sm text-gray-600">
                            @foreach($crop['reasons'] as $reason)
                                <li><span>{{ $reason['en'] }}</span><br><span lang="ur" dir="rtl">{{ $reason['ur'] }}</span></li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endif
@endsection
