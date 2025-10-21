@extends('layouts.travel-planner')

@section('title', 'Edit Itinerary')

@section('content')
<div class="w-full max-w-6xl mx-auto">
    <!-- Enhanced Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-edit text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold">Edit Itinerary Item</h1>
                    <p class="text-blue-100 text-sm sm:text-base">Update your activity for {{ $travel->title }}</p>
                </div>
            </div>
            <a href="{{ route('travels.show', $travel->id) }}"
               class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white text-sm font-medium rounded-lg hover:bg-opacity-30 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Travel
            </a>
        </div>
    </div>

    <!-- Enhanced Form Container -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-calendar-edit text-teal-600 text-sm"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900">Itinerary Details</h2>
            </div>
        </div>

        <div class="p-6 sm:p-8">

        <form method="POST" action="{{ route('itineraries.update', $itinerary->id) }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $itinerary->title) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('title') border-red-500 @enderror"
                           placeholder="e.g., Visit Eiffel Tower">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="activity_type" class="block text-sm font-medium text-gray-700 mb-2">Activity Type *</label>
                    <select id="activity_type" name="activity_type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('activity_type') border-red-500 @enderror">
                        <option value="">Select activity type</option>
                        <option value="accommodation" {{ old('activity_type', $itinerary->activity_type) === 'accommodation' ? 'selected' : '' }}>Accommodation</option>
                        <option value="transport" {{ old('activity_type', $itinerary->activity_type) === 'transport' ? 'selected' : '' }}>Transport</option>
                        <option value="food" {{ old('activity_type', $itinerary->activity_type) === 'food' ? 'selected' : '' }}>Food & Dining</option>
                        <option value="activity" {{ old('activity_type', $itinerary->activity_type) === 'activity' ? 'selected' : '' }}>Activity</option>
                        <option value="shopping" {{ old('activity_type', $itinerary->activity_type) === 'shopping' ? 'selected' : '' }}>Shopping</option>
                        <option value="sightseeing" {{ old('activity_type', $itinerary->activity_type) === 'sightseeing' ? 'selected' : '' }}>Sightseeing</option>
                        <option value="other" {{ old('activity_type', $itinerary->activity_type) === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('activity_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('description') border-red-500 @enderror"
                          placeholder="Describe what you'll be doing...">{{ old('description', $itinerary->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                    <input type="date" id="date" name="date" value="{{ old('date', $itinerary->date->format('Y-m-d')) }}" required
                           min="{{ $travel->start_date->format('Y-m-d') }}" max="{{ $travel->end_date->format('Y-m-d') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('date') border-red-500 @enderror">
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Start Time *</label>
                    <input type="time" id="start_time" name="start_time" value="{{ old('start_time', $itinerary->start_time->format('H:i')) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('start_time') border-red-500 @enderror">
                    @error('start_time')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                    <input type="time" id="end_time" name="end_time" value="{{ old('end_time', $itinerary->end_time ? $itinerary->end_time->format('H:i') : '') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('end_time') border-red-500 @enderror">
                    @error('end_time')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $itinerary->location) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('location') border-red-500 @enderror"
                           placeholder="e.g., Paris, France">
                    @error('location')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="estimated_cost" class="block text-sm font-medium text-gray-700 mb-2">Estimated Cost</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm" id="itinerary-currency-symbol">{{ \App\Helpers\CurrencyHelper::getSymbol($itinerary->currency ?? \App\Models\SystemSetting::getDefaultCurrency()) }}</span>
                        </div>
                        <input type="number" id="estimated_cost" name="estimated_cost" value="{{ old('estimated_cost', $itinerary->estimated_cost) }}" step="0.01" min="0"
                               class="w-full pl-7 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('estimated_cost') border-red-500 @enderror"
                               placeholder="0.00">
                    </div>
                    @error('estimated_cost')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('notes') border-red-500 @enderror"
                          placeholder="Any additional notes or reminders...">{{ old('notes', $itinerary->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image Upload Section -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-image mr-2"></i>Reference Image (Optional)
                </label>

                <!-- Current Image Display -->
                @if($itinerary->image)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Current image:</p>
                        <div class="relative inline-block">
                            <img src="{{ asset('storage/' . $itinerary->image) }}" alt="Current image" class="h-32 w-32 object-cover rounded-lg shadow-md">
                            <button type="button" onclick="removeCurrentImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <input type="hidden" name="remove_current_image" id="remove-current-image" value="0">
                    </div>
                @endif

                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-teal-400 transition-colors" id="image-upload-area">
                    <div class="space-y-1 text-center">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400"></i>
                        <div class="flex text-sm text-gray-600">
                            <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-teal-500">
                                <span>Upload an image</span>
                                <input id="image" name="image" type="file" accept="image/*" class="sr-only" onchange="previewImage(this)">
                            </label>
                            <p class="pl-1">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                    </div>
                </div>

                <!-- Image Preview -->
                <div id="image-preview" class="mt-4 hidden">
                    <img id="preview-img" src="" alt="Preview" class="max-w-full h-48 object-cover rounded-lg shadow-md">
                    <button type="button" onclick="removeImage()" class="mt-2 text-sm text-red-600 hover:text-red-800">
                        <i class="fas fa-trash mr-1"></i>Remove Image
                    </button>
                </div>

                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Enhanced Form Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0 pt-8 border-t border-gray-200">
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-2"></i>
                    <span>All fields marked with * are required</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('travels.show', $travel->id) }}"
                       class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit"
                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-teal-600 to-blue-600 text-white font-medium rounded-xl hover:from-teal-700 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-save mr-2"></i>
                        Update Itinerary Item
                    </button>
                </div>
            </div>
        </form>
        </div>
    </div>
</div>

<script>
// Image upload functions
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').classList.remove('hidden');
            document.getElementById('image-upload-area').classList.add('hidden');
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('image-preview').classList.add('hidden');
    document.getElementById('image-upload-area').classList.remove('hidden');
    document.getElementById('preview-img').src = '';
}

function removeCurrentImage() {
    document.getElementById('remove-current-image').value = '1';
    document.querySelector('.mb-4').style.display = 'none';
}

// Drag and drop functionality
const uploadArea = document.getElementById('image-upload-area');
const fileInput = document.getElementById('image');

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.classList.add('border-teal-400', 'bg-teal-50');
});

uploadArea.addEventListener('dragleave', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('border-teal-400', 'bg-teal-50');
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('border-teal-400', 'bg-teal-50');

    const files = e.dataTransfer.files;
    if (files.length > 0) {
        fileInput.files = files;
        previewImage(fileInput);
    }
});
</script>
@endsection
