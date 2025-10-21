@extends('layouts.travel-planner')

@section('title', 'Create Travel')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-teal-50 via-white to-blue-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-100 rounded-full mb-4">
                <i class="fas fa-plane text-2xl text-teal-600"></i>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">Create New Travel</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Plan your next adventure with friends and family. Create detailed itineraries, track expenses, and collaborate seamlessly.</p>
        </div>

        <!-- Progress Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-center space-x-4">
                <div class="flex items-center progress-step" data-step="1">
                    <div class="w-8 h-8 bg-teal-600 text-white rounded-full flex items-center justify-center text-sm font-medium">1</div>
                    <span class="ml-2 text-sm font-medium text-teal-600">Basic Info</span>
                </div>
                <div class="w-16 h-0.5 bg-gray-300"></div>
                <div class="flex items-center progress-step" data-step="2">
                    <div class="w-8 h-8 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center text-sm font-medium">2</div>
                    <span class="ml-2 text-sm font-medium text-gray-500">Details</span>
                </div>
                <div class="w-16 h-0.5 bg-gray-300"></div>
                <div class="flex items-center progress-step" data-step="3">
                    <div class="w-8 h-8 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center text-sm font-medium">3</div>
                    <span class="ml-2 text-sm font-medium text-gray-500">Collaborators</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-teal-600 to-blue-600 px-8 py-6">
                <h2 class="text-xl font-semibold text-white">Travel Information</h2>
                <p class="text-teal-100 mt-1">Let's start with the basics of your travel plan</p>
            </div>

            <div class="p-8">
        <form action="{{ route('travels.store') }}" method="POST" enctype="multipart/form-data" id="travel-form">
            @csrf

            <!-- Step 1: Basic Information -->
            <div class="form-step active" data-step="1">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Title -->
                        <div class="form-group">
                            <label for="title" class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-map-marked-alt text-teal-600 mr-2"></i>
                                Travel Title
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   value="{{ old('title') }}"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('title') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                   placeholder="e.g., Summer Adventure in Europe"
                                   required>
                            @error('title')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Destination -->
                        <div class="form-group">
                            <label for="destination" class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-globe-americas text-teal-600 mr-2"></i>
                                Destination
                            </label>
                            <input type="text"
                                   id="destination"
                                   name="destination"
                                   value="{{ old('destination') }}"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('destination') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                   placeholder="e.g., Paris, France"
                                   required>
                            @error('destination')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Date Range -->
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-calendar-alt text-teal-600 mr-2"></i>
                                Travel Dates
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="start_date" class="block text-xs font-medium text-gray-600 mb-2">Start Date</label>
                                    <input type="date"
                                           id="start_date"
                                           name="start_date"
                                           value="{{ old('start_date') }}"
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('start_date') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                           required>
                                    @error('start_date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="end_date" class="block text-xs font-medium text-gray-600 mb-2">End Date</label>
                                    <input type="date"
                                           id="end_date"
                                           name="end_date"
                                           value="{{ old('end_date') }}"
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('end_date') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                           required>
                                    @error('end_date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Description -->
                        <div class="form-group">
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-align-left text-teal-600 mr-2"></i>
                                Description
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 resize-none @error('description') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                      placeholder="Tell us about your travel plans, what you're looking forward to, or any special requirements...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Budget -->
                        <div class="form-group">
                            <label for="budget" class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-coins text-teal-600 mr-2"></i>
                                Budget (Optional)
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 text-lg" id="budget-currency-symbol">{{ \App\Helpers\CurrencyHelper::getSymbol(\App\Models\SystemSetting::getDefaultCurrency()) }}</span>
                                </div>
                                <input type="number"
                                       id="budget"
                                       name="budget"
                                       value="{{ old('budget') }}"
                                       min="0"
                                       step="0.01"
                                       class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('budget') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                       placeholder="0.00">
                            </div>
                            <p class="mt-2 text-xs text-gray-500">Set a budget to track your expenses and stay on target</p>
                            @error('budget')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="form-group">
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-flag text-teal-600 mr-2"></i>
                                Status
                            </label>
                            <select id="status"
                                    name="status"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 @error('status') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                    required>
                                <option value="">Select travel status</option>
                                <option value="planning" {{ old('status') === 'planning' ? 'selected' : '' }}>📋 Planning</option>
                                <option value="ongoing" {{ old('status') === 'ongoing' ? 'selected' : '' }}>✈️ Ongoing</option>
                                <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>✅ Completed</option>
                                <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Additional Details -->
            <div class="form-step hidden" data-step="2">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Cover Image Upload -->
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-image text-teal-600 mr-2"></i>
                                Cover Image (Optional)
                            </label>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-teal-400 transition-colors duration-200" id="image-upload-area">
                                <div id="image-upload-content">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                    <p class="text-sm text-gray-600 mb-2">Drag and drop an image here, or click to browse</p>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                </div>
                                <div id="image-preview" class="hidden">
                                    <img id="preview-img" class="max-h-48 mx-auto rounded-lg shadow-md">
                                    <button type="button" id="remove-image" class="mt-2 text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash mr-1"></i>Remove Image
                                    </button>
                                </div>
                                <input type="file"
                                       id="cover_image"
                                       name="cover_image"
                                       accept="image/*"
                                       class="hidden"
                                       @error('cover_image') data-error="true" @enderror>
                                @error('cover_image')
                                    <p class="mt-2 text-sm text-red-600 flex items-center justify-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Public/Private Toggle -->
                        <div class="form-group">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-globe text-teal-600 mr-2"></i>
                                Visibility
                            </label>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-medium text-gray-900">Public Travel</h4>
                                        <p class="text-sm text-gray-600">Others can discover and join this travel</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox"
                                               id="is_public"
                                               name="is_public"
                                               value="1"
                                               {{ old('is_public') ? 'checked' : '' }}
                                               class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-teal-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-teal-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Travel Tips -->
                        <div class="bg-gradient-to-br from-blue-50 to-teal-50 rounded-xl p-6 border border-blue-100">
                            <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                                Travel Planning Tips
                            </h3>
                            <ul class="space-y-2 text-sm text-gray-700">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs"></i>
                                    <span>Set a realistic budget to track expenses effectively</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs"></i>
                                    <span>Add collaborators to plan together</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs"></i>
                                    <span>Upload a cover image to make your travel stand out</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs"></i>
                                    <span>Use detailed descriptions for better planning</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Quick Stats Preview -->
                        <div class="bg-white border border-gray-200 rounded-xl p-6">
                            <h3 class="font-semibold text-gray-900 mb-4">Travel Preview</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Duration</span>
                                    <span class="text-sm font-medium text-gray-900" id="duration-preview">-</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Budget</span>
                                    <span class="text-sm font-medium text-gray-900" id="budget-preview">Not set</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Status</span>
                                    <span class="text-sm font-medium text-gray-900" id="status-preview">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Collaborators -->
            <div class="form-step hidden" data-step="3">
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                        <i class="fas fa-users text-purple-600 mr-2"></i>
                        Add Collaborators (Optional)
                    </h3>
                    <p class="text-sm text-gray-600 mb-6">Invite friends and family to collaborate on this travel plan. They can help with planning, add expenses, and share the journey.</p>

                    <div id="collaborators-container" class="space-y-4">
                        <!-- Collaborator inputs will be added here -->
                    </div>

                    <button type="button" id="add-collaborator-btn"
                            class="mt-4 inline-flex items-center px-6 py-3 border-2 border-dashed border-purple-300 rounded-xl text-sm font-medium text-purple-700 bg-white hover:bg-purple-50 hover:border-purple-400 transition-all duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Add Collaborator
                    </button>

                    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <h4 class="font-medium text-blue-900 mb-2 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            Collaboration Roles
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-blue-800">Editor:</span>
                                <span class="text-blue-700"> Can edit travel details, add expenses, and invite others</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">Viewer:</span>
                                <span class="text-blue-700"> Can view travel details and add expenses only</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Navigation -->
            <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                <button type="button" id="prev-step" class="hidden px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Previous
                </button>

                <div class="flex-1"></div>

                <div class="flex space-x-3">
                    <button type="button" id="next-step" class="px-6 py-3 bg-teal-600 text-white rounded-xl hover:bg-teal-700 transition-colors font-medium">
                        Next
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>

                    <button type="submit" id="submit-form" class="hidden px-8 py-3 bg-gradient-to-r from-teal-600 to-blue-600 text-white rounded-xl hover:from-teal-700 hover:to-blue-700 transition-all duration-200 font-medium shadow-lg">
                        <i class="fas fa-rocket mr-2"></i>
                        Create Travel
                    </button>
                </div>
            </div>

            <!-- Cancel Button -->
            <div class="text-center mt-4">
                <a href="{{ route('travels.index') }}" class="text-gray-500 hover:text-gray-700 text-sm transition-colors">
                    <i class="fas fa-times mr-1"></i>
                    Cancel and return to travels
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.form-step {
    display: none;
}
.form-step.active {
    display: block;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing form...');
    // Multi-step form functionality
    let currentStep = 1;
    const totalSteps = 3;

    const formSteps = document.querySelectorAll('.form-step');
    const nextBtn = document.getElementById('next-step');
    const prevBtn = document.getElementById('prev-step');
    const submitBtn = document.getElementById('submit-form');
    const progressIndicators = document.querySelectorAll('.progress-step');

    // Collaborator functionality
    const collaboratorsContainer = document.getElementById('collaborators-container');
    const addCollaboratorBtn = document.getElementById('add-collaborator-btn');
    let collaboratorCount = 0;

    // Image upload functionality
    const imageUploadArea = document.getElementById('image-upload-area');
    const imageUploadContent = document.getElementById('image-upload-content');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const removeImageBtn = document.getElementById('remove-image');
    const coverImageInput = document.getElementById('cover_image');

    // Initialize form
    console.log('Found form steps:', formSteps.length);
    console.log('Next button:', nextBtn);
    console.log('Prev button:', prevBtn);

    // Ensure first step is visible
    formSteps.forEach((step, index) => {
        if (index === 0) {
            step.classList.add('active');
            step.style.display = 'block';
        } else {
            step.classList.remove('active');
            step.style.display = 'none';
        }
    });

    updateFormDisplay();
    updateProgressIndicator();
    setupImageUpload();
    setupFormValidation();

    // Navigation buttons
    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Next button clicked!');
            nextStep();
        });
    } else {
        console.error('Next button not found!');
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Prev button clicked!');
            prevStep();
        });
    }

    if (addCollaboratorBtn) {
        addCollaboratorBtn.addEventListener('click', addCollaboratorField);
    }

    function nextStep() {
        console.log('Next button clicked, current step:', currentStep);
        if (validateCurrentStep()) {
            console.log('Validation passed, moving to next step');
            if (currentStep < totalSteps) {
                currentStep++;
                updateFormDisplay();
                updateProgressIndicator();
                console.log('Moved to step:', currentStep);
            }
        } else {
            console.log('Validation failed');
        }
    }

    function prevStep() {
        if (currentStep > 1) {
            currentStep--;
            updateFormDisplay();
            updateProgressIndicator();
        }
    }

    function updateFormDisplay() {
        formSteps.forEach((step, index) => {
            if (index + 1 === currentStep) {
                step.style.display = 'block';
                step.classList.add('active');
            } else {
                step.style.display = 'none';
                step.classList.remove('active');
            }
        });

        // Update navigation buttons
        prevBtn.classList.toggle('hidden', currentStep === 1);
        nextBtn.classList.toggle('hidden', currentStep === totalSteps);
        submitBtn.classList.toggle('hidden', currentStep !== totalSteps);
    }

    function updateProgressIndicator() {
        console.log('Updating progress indicator, found indicators:', progressIndicators.length);
        progressIndicators.forEach((indicator, index) => {
            if (!indicator) {
                console.log('Indicator is null at index:', index);
                return;
            }

            const circle = indicator.querySelector('div');
            const text = indicator.querySelector('span');

            if (!circle || !text) {
                console.log('Circle or text not found in indicator:', index);
                return;
            }

            if (index + 1 <= currentStep) {
                circle.classList.remove('bg-gray-300', 'text-gray-500');
                circle.classList.add('bg-teal-600', 'text-white');
                text.classList.remove('text-gray-500');
                text.classList.add('text-teal-600');
            } else {
                circle.classList.add('bg-gray-300', 'text-gray-500');
                circle.classList.remove('bg-teal-600', 'text-white');
                text.classList.add('text-gray-500');
                text.classList.remove('text-teal-600');
            }
        });
    }

    function validateCurrentStep() {
        console.log('Validating step:', currentStep);

        // For step 1, validate required fields
        if (currentStep === 1) {
            const title = document.getElementById('title');
            const destination = document.getElementById('destination');
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');
            const status = document.getElementById('status');

            let isValid = true;

            if (!title || !title.value.trim()) {
                if (title) title.classList.add('border-red-400');
                isValid = false;
            }

            if (!destination || !destination.value.trim()) {
                if (destination) destination.classList.add('border-red-400');
                isValid = false;
            }

            if (!startDate || !startDate.value) {
                if (startDate) startDate.classList.add('border-red-400');
                isValid = false;
            }

            if (!endDate || !endDate.value) {
                if (endDate) endDate.classList.add('border-red-400');
                isValid = false;
            }

            if (!status || !status.value) {
                if (status) status.classList.add('border-red-400');
                isValid = false;
            }

            console.log('Step 1 validation result:', isValid);
            return isValid;
        }

        // For other steps, no validation required
        return true;
    }

    function setupImageUpload() {
        // Click to upload
        imageUploadArea.addEventListener('click', () => {
            coverImageInput.click();
        });

        // Drag and drop
        imageUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            imageUploadArea.classList.add('border-teal-400', 'bg-teal-50');
        });

        imageUploadArea.addEventListener('dragleave', (e) => {
            e.preventDefault();
            imageUploadArea.classList.remove('border-teal-400', 'bg-teal-50');
        });

        imageUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            imageUploadArea.classList.remove('border-teal-400', 'bg-teal-50');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleImageFile(files[0]);
            }
        });

        // File input change
        coverImageInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleImageFile(e.target.files[0]);
            }
        });

        // Remove image
        removeImageBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            removeImage();
        });
    }

    function handleImageFile(file) {
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            return;
        }

        // Validate file size (2MB limit)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB.');
            return;
        }

        // Show preview
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImg.src = e.target.result;
            imageUploadContent.classList.add('hidden');
            imagePreview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function removeImage() {
        coverImageInput.value = '';
        imageUploadContent.classList.remove('hidden');
        imagePreview.classList.add('hidden');
    }

    function setupFormValidation() {
        // Real-time validation
        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', () => {
                if (input.hasAttribute('required') && !input.value.trim()) {
                    input.classList.add('border-red-400');
                } else {
                    input.classList.remove('border-red-400');
                }
            });

            input.addEventListener('input', () => {
                input.classList.remove('border-red-400');
                updatePreview();
            });
        });
    }

    function updatePreview() {
        // Update duration preview
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            document.getElementById('duration-preview').textContent = `${diffDays} day${diffDays > 1 ? 's' : ''}`;
        }

        // Update budget preview
        const budget = document.getElementById('budget').value;
        if (budget) {
            document.getElementById('budget-preview').textContent = `{{ \App\Helpers\CurrencyHelper::getSymbol(\App\Models\SystemSetting::getDefaultCurrency()) }}${parseFloat(budget).toLocaleString()}`;
        } else {
            document.getElementById('budget-preview').textContent = 'Not set';
        }

        // Update status preview
        const status = document.getElementById('status').value;
        if (status) {
            const statusText = document.querySelector(`option[value="${status}"]`).textContent;
            document.getElementById('status-preview').textContent = statusText;
        } else {
            document.getElementById('status-preview').textContent = '-';
        }
    }

    function addCollaboratorField() {
        collaboratorCount++;
        const collaboratorDiv = document.createElement('div');
        collaboratorDiv.className = 'collaborator-field bg-white rounded-xl p-4 border border-purple-200 shadow-sm';
        collaboratorDiv.innerHTML = `
            <div class="flex items-center gap-4">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Email Address</label>
                    <input type="email"
                           name="collaborators[${collaboratorCount}][email]"
                           placeholder="friend@example.com"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                           required>
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Role</label>
                    <select name="collaborators[${collaboratorCount}][role]"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="editor">Editor</option>
                        <option value="viewer" selected>Viewer</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="button" class="remove-collaborator text-red-600 hover:text-red-800 p-2 hover:bg-red-50 rounded-lg transition-colors">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;

        collaboratorsContainer.appendChild(collaboratorDiv);

        // Add remove functionality
        const removeBtn = collaboratorDiv.querySelector('.remove-collaborator');
        removeBtn.addEventListener('click', function() {
            collaboratorDiv.remove();
        });
    }
});
</script>
@endpush
