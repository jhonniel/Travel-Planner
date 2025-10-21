@extends('layouts.travel-planner')

@section('title', 'Create Itinerary')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-plus text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">Add Itinerary Item</h1>
                        <p class="text-blue-100 text-lg sm:text-xl">Plan your activities for <span class="font-semibold text-white">{{ $travel->title }}</span></p>
                        <div class="flex items-center mt-3 text-blue-200">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span class="text-sm">{{ $travel->start_date->format('M d, Y') }} - {{ $travel->end_date->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('travels.show', $travel->id) }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Travel
                    </a>
                    <div class="flex items-center text-white text-sm">
                        <i class="fas fa-info-circle mr-2 text-blue-200"></i>
                        <span>Fill in the details below to add your itinerary item</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Professional Form Container -->
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 mt-8 relative z-10">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-4 sm:px-6 lg:px-8 py-6 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-teal-500 to-blue-500 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-calendar-plus text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Itinerary Details</h2>
                            <p class="text-gray-600 text-sm">Complete the form below to add your itinerary item</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <i class="fas fa-clock"></i>
                        <span class="hidden sm:inline">Estimated time: 2-3 minutes</span>
                        <span class="sm:hidden">2-3 min</span>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-4 sm:p-6 lg:p-8 xl:p-12">

        <form method="POST" action="{{ route('travels.itineraries.store', $travel->id) }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Basic Information Section -->
            <div class="space-y-8">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-info text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Basic Information</h3>
                        <p class="text-gray-600 text-sm">Tell us about your activity</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label for="title" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-tag text-teal-600 mr-2"></i>Title *
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                               class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('title') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                               placeholder="e.g., Visit Eiffel Tower">
                        @error('title')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="activity_type" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-list text-teal-600 mr-2"></i>Activity Type *
                        </label>
                        <select id="activity_type" name="activity_type" required
                                class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('activity_type') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                            <option value="">Select activity type</option>
                            <option value="accommodation" {{ old('activity_type') === 'accommodation' ? 'selected' : '' }}>🏨 Accommodation</option>
                            <option value="transport" {{ old('activity_type') === 'transport' ? 'selected' : '' }}>🚗 Transport</option>
                            <option value="food" {{ old('activity_type') === 'food' ? 'selected' : '' }}>🍽️ Food & Dining</option>
                            <option value="activity" {{ old('activity_type') === 'activity' ? 'selected' : '' }}>🎯 Activity</option>
                            <option value="shopping" {{ old('activity_type') === 'shopping' ? 'selected' : '' }}>🛍️ Shopping</option>
                            <option value="sightseeing" {{ old('activity_type') === 'sightseeing' ? 'selected' : '' }}>👀 Sightseeing</option>
                            <option value="other" {{ old('activity_type') === 'other' ? 'selected' : '' }}>📝 Other</option>
                        </select>
                        @error('activity_type')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="description" class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-align-left text-teal-600 mr-2"></i>Description
                    </label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('description') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                              placeholder="Describe what you'll be doing...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Date & Time Section -->
            <div class="space-y-8">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-clock text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Date & Time</h3>
                        <p class="text-gray-600 text-sm">When will this activity take place?</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label for="date" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-calendar text-teal-600 mr-2"></i>Date *
                        </label>
                        <input type="date" id="date" name="date" value="{{ old('date') }}" required
                               min="{{ $travel->start_date->format('Y-m-d') }}" max="{{ $travel->end_date->format('Y-m-d') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('date') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                        @error('date')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="start_time" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-play text-teal-600 mr-2"></i>Start Time *
                        </label>
                        <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('start_time') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                        @error('start_time')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="end_time" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-stop text-teal-600 mr-2"></i>End Time
                        </label>
                        <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('end_time') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                        @error('end_time')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Location & Cost Section -->
            <div class="space-y-8">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-map-marker-alt text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Location & Cost</h3>
                        <p class="text-gray-600 text-sm">Where and how much will it cost?</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label for="location" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-map-marker-alt text-teal-600 mr-2"></i>Location *
                        </label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('location') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                               placeholder="e.g., Paris, France">
                        @error('location')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="estimated_cost" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-coins text-teal-600 mr-2"></i>Estimated Cost
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-medium" id="itinerary-currency-symbol">{{ \App\Helpers\CurrencyHelper::getSymbol(\App\Models\SystemSetting::getDefaultCurrency()) }}</span>
                            </div>
                            <input type="number" id="estimated_cost" name="estimated_cost" value="{{ old('estimated_cost') }}" step="0.01" min="0"
                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('estimated_cost') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                   placeholder="0.00">
                        </div>
                        @error('estimated_cost')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <div class="space-y-8">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-10 h-10 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-sticky-note text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Additional Notes</h3>
                        <p class="text-gray-600 text-sm">Any extra information or reminders</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="notes" class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-edit text-teal-600 mr-2"></i>Notes
                    </label>
                    <textarea id="notes" name="notes" rows="3"
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('notes') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                              placeholder="Any additional notes or reminders...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Enhanced Image Upload Section -->
            <div class="space-y-8">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-image text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Reference Image</h3>
                        <p class="text-gray-600 text-sm">Upload a photo related to this activity <span class="text-gray-500">(Optional)</span></p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="image" class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-camera text-teal-600 mr-2"></i>Upload Image
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl hover:border-teal-400 hover:bg-teal-50 transition-all duration-200" id="image-upload-area">
                        <div class="space-y-3 text-center">
                            <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto">
                                <i class="fas fa-cloud-upload-alt text-2xl text-teal-600"></i>
                            </div>
                            <div class="space-y-1">
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-teal-500">
                                        <span>Upload an image</span>
                                        <input id="image" name="image" type="file" accept="image/*" class="sr-only" onchange="previewImage(this)">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Image Preview -->
                    <div id="image-preview" class="mt-4 hidden">
                        <div class="relative">
                            <img id="preview-img" src="" alt="Preview" class="w-full h-64 object-cover rounded-xl shadow-lg">
                            <button type="button" onclick="removeImage()"
                                    class="absolute top-3 right-3 bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition-colors shadow-lg">
                                <i class="fas fa-times text-sm"></i>
                            </button>
                        </div>
                    </div>

                    @error('image')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Professional Form Actions -->
            <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-4 sm:p-6 lg:p-8 mt-8 sm:mt-12 border border-gray-200">
                <div class="flex flex-col lg:flex-row items-center justify-between space-y-6 lg:space-y-0">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-info-circle text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Ready to add your itinerary item?</p>
                            <p class="text-xs text-gray-500">All fields marked with * are required</p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row items-center space-y-3 sm:space-y-0 sm:space-x-4 w-full lg:w-auto">
                        <a href="{{ route('travels.show', $travel->id) }}"
                           class="inline-flex items-center justify-center w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-2xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-200">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-teal-600 via-blue-600 to-indigo-600 text-white font-semibold rounded-2xl hover:from-teal-700 hover:via-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                            <i class="fas fa-plus mr-2"></i>
                            Add Itinerary Item
                        </button>
                    </div>
                </div>
            </div>
        </form>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-set end time when start time changes
document.getElementById('start_time').addEventListener('change', function() {
    const startTime = this.value;
    const endTimeInput = document.getElementById('end_time');

    if (startTime && !endTimeInput.value) {
        // Add 1 hour to start time as default end time
        const [hours, minutes] = startTime.split(':');
        const endTime = new Date();
        endTime.setHours(parseInt(hours) + 1, parseInt(minutes));
        endTimeInput.value = endTime.toTimeString().slice(0, 5);
    }
});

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
