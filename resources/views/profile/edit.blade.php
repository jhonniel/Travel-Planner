@extends('layouts.travel-planner')

@section('title', 'Edit Profile')

@section('content')
<div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-4 sm:py-6 lg:py-8">
    <!-- Enhanced Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-user-edit text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold">Profile Information</h1>
                    <p class="text-blue-100 text-sm sm:text-base">Update your account's profile information and email address</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white text-sm font-medium rounded-lg hover:bg-opacity-30 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 2xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
        <!-- Left Column - Main Form -->
        <div class="2xl:col-span-3">
            <!-- Enhanced Form Container -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-4 sm:px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-teal-600 text-sm"></i>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-900">Personal Information</h2>
                    </div>
                </div>

                <div class="p-4 sm:p-6 lg:p-8">
                    <!-- Success/Error Messages -->
                    @if (session('status'))
                        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                {{ session('status') }}
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ session('error') }}
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span class="font-semibold">Please fix the following errors:</span>
                            </div>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('patch')

            <!-- Profile Picture Section -->
            <div class="space-y-4 sm:space-y-6">
                <div class="flex items-center mb-4">
                    <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-image text-indigo-600 text-xs"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Profile Picture</h3>
                    <span class="ml-2 text-sm text-gray-500">(Optional)</span>
                </div>

                <!-- Professional Circular Profile Picture Upload -->
                <div class="flex justify-center">
                    <div class="relative">
                        <!-- Profile Picture Container -->
                        <div class="relative w-24 h-24 sm:w-32 sm:h-32 mx-auto">
                            @if($user->avatar)
                                <!-- Current Profile Picture -->
                                <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full overflow-hidden border-4 border-white shadow-lg bg-gray-100">
                                    <img src="{{ asset('storage/' . $user->avatar) }}"
                                         alt="Current profile picture"
                                         class="w-full h-full object-cover">
                                </div>
                                <!-- Overlay for upload -->
                                <div class="absolute inset-0 w-24 h-24 sm:w-32 sm:h-32 rounded-full bg-black bg-opacity-0 hover:bg-opacity-30 transition-all duration-200 flex items-center justify-center cursor-pointer group"
                                     onclick="document.getElementById('avatar').click()">
                                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                        <div class="bg-white bg-opacity-90 rounded-full p-1.5 sm:p-2">
                                            <i class="fas fa-camera text-gray-700 text-xs sm:text-sm"></i>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Default Profile Picture with Upload Area -->
                                <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full border-4 border-dashed border-gray-300 hover:border-teal-400 transition-all duration-200 flex items-center justify-center cursor-pointer bg-gray-50 hover:bg-teal-50 group"
                                     onclick="document.getElementById('avatar').click()">
                                    <div class="text-center">
                                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-1 sm:mb-2 group-hover:bg-teal-200 transition-colors">
                                            <i class="fas fa-camera text-teal-600 text-sm sm:text-lg"></i>
                                        </div>
                                        <p class="text-xs text-gray-500 group-hover:text-teal-600 transition-colors">Upload Photo</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Hidden File Input -->
                            <input id="avatar" name="avatar" type="file" accept="image/*" class="hidden" onchange="previewAvatar(this)">
                        </div>

                        <!-- Upload Instructions -->
                        <div class="text-center mt-4">
                            <p class="text-sm text-gray-600 mb-1">Click to upload a new profile picture</p>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 5MB</p>
                        </div>

                        <!-- Enhanced Avatar Preview -->
                        <div id="avatar-preview" class="mt-4 hidden">
                            <div class="flex justify-center">
                                <div class="relative">
                                    <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full overflow-hidden border-4 border-white shadow-lg bg-gray-100">
                                        <img id="preview-avatar" src="" alt="Preview" class="w-full h-full object-cover">
                                    </div>
                                    <button type="button" onclick="removeAvatar()"
                                            class="absolute -top-1 -right-1 sm:-top-2 sm:-right-2 bg-red-500 text-white p-1 rounded-full hover:bg-red-600 transition-colors shadow-lg">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        @error('avatar')
                            <p class="mt-2 text-sm text-red-600 flex items-center justify-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Basic Information Section -->
            <div class="space-y-6">
                <div class="flex items-center mb-4">
                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-info text-blue-600 text-xs"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-user text-teal-600 mr-2"></i>Full Name *
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('name') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                               placeholder="Enter your full name"
                               required>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-envelope text-teal-600 mr-2"></i>Email Address *
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('email') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                               placeholder="Enter your email address"
                               required>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="bio" class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-align-left text-teal-600 mr-2"></i>Bio
                    </label>
                    <textarea id="bio"
                              name="bio"
                              rows="3"
                              class="w-full px-3 sm:px-4 py-2 sm:py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 resize-none text-sm sm:text-base @error('bio') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                              placeholder="Tell us about yourself, your travel interests, or anything you'd like to share...">{{ old('bio', $user->bio) }}</textarea>
                    <p class="mt-2 text-xs text-gray-500">Share a bit about yourself with other travelers</p>
                    @error('bio')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Theme Preference Section -->
            <div class="space-y-6">
                <div class="flex items-center mb-4">
                    <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-palette text-purple-600 text-xs"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Theme Preference</h3>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-xl p-4 sm:p-6 border border-purple-100">
                    <p class="text-sm text-gray-600 mb-4">Choose your preferred theme for the application interface.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                        @php
                            $themeOptions = \App\Helpers\ThemeHelper::getThemeOptions();
                            $currentTheme = $user->theme_preference ?? 'system';
                        @endphp

                        @foreach($themeOptions as $theme => $option)
                            <label class="relative cursor-pointer">
                                <input type="radio"
                                       name="theme_preference"
                                       value="{{ $theme }}"
                                       {{ $currentTheme === $theme ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="p-3 sm:p-4 bg-white rounded-xl border-2 border-gray-200 peer-checked:border-purple-500 peer-checked:bg-purple-50 transition-all duration-200 hover:border-purple-300 hover:bg-purple-25">
                                    <div class="flex flex-col items-center text-center">
                                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center mb-2 sm:mb-3
                                            @if($theme === 'light') bg-yellow-100 text-yellow-600
                                            @elseif($theme === 'dark') bg-blue-100 text-blue-600
                                            @else bg-gray-100 text-gray-600 @endif">
                                            <i class="{{ $option['icon'] }} text-lg sm:text-xl"></i>
                                        </div>
                                        <h4 class="font-semibold text-gray-900 mb-1 text-sm sm:text-base">{{ $option['label'] }}</h4>
                                        <p class="text-xs text-gray-600">{{ $option['description'] }}</p>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Enhanced Form Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0 pt-6 sm:pt-8 border-t border-gray-200">
                <div class="flex items-center text-xs sm:text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-2"></i>
                    <span>All fields marked with * are required</span>
                </div>
                <div class="flex flex-col sm:flex-row items-center space-y-3 sm:space-y-0 sm:space-x-4 w-full sm:w-auto">
                    <a href="{{ route('dashboard') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-4 sm:px-6 py-2 sm:py-3 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors text-sm sm:text-base">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-4 sm:px-6 py-2 sm:py-3 bg-gradient-to-r from-teal-600 to-blue-600 text-white font-medium rounded-xl hover:from-teal-700 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-sm sm:text-base">
                        <i class="fas fa-save mr-2"></i>
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
        </div>
    </div>
        </div>

        <!-- Right Column - Additional Information -->
        <div class="2xl:col-span-1 space-y-4 sm:space-y-6 lg:space-y-8">
            <!-- Account Information Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Account Info</h3>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Member Since</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $user->created_at->format('M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Last Updated</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $user->updated_at->format('M j, Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Email Verified</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                @if($user->email_verified_at) bg-green-100 text-green-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                <i class="fas {{ $user->email_verified_at ? 'fa-check' : 'fa-clock' }} mr-1"></i>
                                {{ $user->email_verified_at ? 'Verified' : 'Pending' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-bolt text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    <div class="space-y-3">
                        <a href="{{ route('dashboard') }}" class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-home text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Dashboard</p>
                                <p class="text-xs text-gray-500">View your overview</p>
                            </div>
                        </a>
                        <a href="{{ route('travels.index') }}" class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-plane text-purple-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">My Travels</p>
                                <p class="text-xs text-gray-500">Manage your trips</p>
                            </div>
                        </a>
                        <a href="{{ route('wallet.index') }}" class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-wallet text-emerald-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">My Wallet</p>
                                <p class="text-xs text-gray-500">Manage credits</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Delete Account Section -->
    <div class="mt-4 sm:mt-6 lg:mt-8 bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-pink-50">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900">Danger Zone</h2>
            </div>
        </div>

        <div class="p-4 sm:p-6 lg:p-8">
            <div class="bg-gradient-to-r from-red-50 to-pink-50 rounded-xl p-4 sm:p-6 border border-red-200">
                <div class="flex flex-col sm:flex-row sm:items-start space-y-4 sm:space-y-0">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-trash text-red-600"></i>
                        </div>
                    </div>
                    <div class="sm:ml-4 flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Account</h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Once your account is deleted, all of its resources and data will be permanently deleted. This includes all your travel plans, itineraries, expenses, and messages. Before deleting your account, please download any data or information that you wish to retain.
                        </p>
                        <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                            <form method="POST" action="{{ route('profile.destroy') }}" class="inline">
                                @csrf
                                @method('delete')
                                <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors shadow-md hover:shadow-lg"
                                        onclick="return confirm('Are you absolutely sure you want to delete your account? This action cannot be undone and will permanently delete all your data.')">
                                    <i class="fas fa-trash mr-2"></i>
                                    Delete Account
                                </button>
                            </form>
                            <span class="text-xs text-gray-500 text-center sm:text-left">This action cannot be undone</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Enhanced Avatar preview functions for circular upload
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-avatar').src = e.target.result;
            document.getElementById('avatar-preview').classList.remove('hidden');

            // Hide the current avatar or upload area
            const currentAvatar = document.querySelector('.relative.w-24.h-24.sm\\:w-32.sm\\:h-32.mx-auto > div:first-child');
            if (currentAvatar) {
                currentAvatar.style.display = 'none';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeAvatar() {
    document.getElementById('avatar').value = '';
    document.getElementById('avatar-preview').classList.add('hidden');

    // Show the current avatar or upload area again
    const currentAvatar = document.querySelector('.relative.w-24.h-24.sm\\:w-32.sm\\:h-32.mx-auto > div:first-child');
    if (currentAvatar) {
        currentAvatar.style.display = 'block';
    }
}

// Add drag and drop functionality for the circular upload
document.addEventListener('DOMContentLoaded', function() {
    const avatarContainer = document.querySelector('.relative.w-24.h-24.sm\\:w-32.sm\\:h-32.mx-auto');
    const fileInput = document.getElementById('avatar');

    if (avatarContainer && fileInput) {
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            avatarContainer.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            avatarContainer.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            avatarContainer.addEventListener(eventName, unhighlight, false);
        });

        // Handle dropped files
        avatarContainer.addEventListener('drop', handleDrop, false);

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            avatarContainer.classList.add('border-teal-400', 'bg-teal-50');
        }

        function unhighlight(e) {
            avatarContainer.classList.remove('border-teal-400', 'bg-teal-50');
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                fileInput.files = files;
                previewAvatar(fileInput);
            }
        }
    }
});
</script>
@endpush
