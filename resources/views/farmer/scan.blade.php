@extends('layouts.app')
@section('content')

<div class="max-w-xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Scan Your Crop</h2>
    <p class="text-gray-500 mb-6">Upload a clear photo of the infected crop leaf</p>

    <div class="bg-white rounded-xl p-6 shadow">
        <form method="POST" action="{{ route('scan.diagnose') }}" 
              enctype="multipart/form-data">
            @csrf

            <!-- Crop Type -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Crop Type
                </label>
                <select name="crop_type"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 
                           focus:outline-none focus:ring-2 focus:ring-green-500" 
                    required>
                    <option value="">Select crop type</option>
                    <option value="tomato">Tomato</option>
                    <option value="potato">Potato</option>
                    <option value="corn">Corn</option>
                    <option value="wheat">Wheat</option>
                    <option value="rice">Rice</option>
                    <option value="pepper">Pepper</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <!-- Image Upload -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Crop Photo
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 
                            text-center hover:border-green-500 transition cursor-pointer"
                     onclick="document.getElementById('imageInput').click()">
                    <input type="file" name="image" id="imageInput" 
                           accept="image/*" class="hidden" 
                           onchange="previewImage(event)" required>
                    <div id="uploadText">
                        <p class="text-4xl mb-2">📷</p>
                        <p class="text-gray-500 font-medium">
                            Click here to upload crop photo
                        </p>
                        <p class="text-gray-300 text-xs mt-1">
                            JPG, PNG up to 5MB
                        </p>
                    </div>
                    <img id="preview" 
                         class="mx-auto mt-4 max-h-48 rounded-lg hidden">
                </div>
                @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-lg 
                       font-semibold hover:bg-green-700 text-lg">
                🔍 Diagnose My Crop
            </button>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const uploadText = document.getElementById('uploadText');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.classList.remove('hidden');
    uploadText.classList.add('hidden');
}
</script>

@endsection