@extends('layouts.travel-planner')

@section('title', 'Edit Travel')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-edit text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">Edit Travel</h1>
                        <p class="text-blue-100 text-lg sm:text-xl">Update your travel plan details and keep your adventure organized</p>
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
                        <span>Update your travel details below</span>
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
                            <i class="fas fa-plane text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Travel Information</h2>
                            <p class="text-gray-600 text-sm">Update your travel plan details</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <i class="fas fa-clock"></i>
                        <span class="hidden sm:inline">Estimated time: 3-5 minutes</span>
                        <span class="sm:hidden">3-5 min</span>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-4 sm:p-6 lg:p-8 xl:p-12">
        <form action="{{ route('travels.update', $travel->id) }}" method="POST" enctype="multipart/form-data" id="travel-form" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Basic Information Section -->
            <div class="space-y-8">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-info text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Basic Information</h3>
                        <p class="text-gray-600 text-sm">Tell us about your travel</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label for="title" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-tag text-teal-600 mr-2"></i>Travel Title *
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $travel->title) }}"
                               class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('title') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                               placeholder="e.g., Summer Adventure in Europe"
                               required>
                        @error('title')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="destination" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-map-marker-alt text-teal-600 mr-2"></i>Destination *
                        </label>
                        <input type="text"
                               id="destination"
                               name="destination"
                               value="{{ old('destination', $travel->destination) }}"
                               class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('destination') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                               placeholder="e.g., Paris, France"
                               required>
                        @error('destination')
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
                    <textarea id="description"
                              name="description"
                              rows="3"
                              class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 resize-none text-sm sm:text-base @error('description') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                              placeholder="Tell us about your travel plans, what you're looking forward to, or any special requirements...">{{ old('description', $travel->description) }}</textarea>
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
                        <i class="fas fa-calendar text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Travel Dates</h3>
                        <p class="text-gray-600 text-sm">When will this travel take place?</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label for="start_date" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-calendar-alt text-teal-600 mr-2"></i>Start Date *
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ old('start_date', $travel->start_date->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('start_date') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                               required>
                        @error('start_date')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="end_date" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-calendar-check text-teal-600 mr-2"></i>End Date *
                        </label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               value="{{ old('end_date', $travel->end_date->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('end_date') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                               required>
                        @error('end_date')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Budget & Status Section -->
            <div class="space-y-8">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-coins text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Budget & Status</h3>
                        <p class="text-gray-600 text-sm">Set your budget and travel status</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                    <div class="space-y-2">
                        <label for="budget" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-coins text-teal-600 mr-2"></i>Budget (Optional)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-medium" id="budget-currency-symbol">{{ \App\Helpers\CurrencyHelper::getSymbol(\App\Models\SystemSetting::getDefaultCurrency()) }}</span>
                            </div>
                            <input type="number"
                                   id="budget"
                                   name="budget"
                                   value="{{ old('budget', $travel->budget) }}"
                                   min="0"
                                   step="0.01"
                                   class="w-full pl-10 pr-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('budget') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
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

                    <div class="space-y-2">
                        <label for="status" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-flag text-teal-600 mr-2"></i>Status *
                        </label>
                        <select id="status"
                                name="status"
                                class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('status') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                required>
                            <option value="">Select travel status</option>
                            <option value="planning" {{ old('status', $travel->status) === 'planning' ? 'selected' : '' }}>📋 Planning</option>
                            <option value="ongoing" {{ old('status', $travel->status) === 'ongoing' ? 'selected' : '' }}>✈️ Ongoing</option>
                            <option value="completed" {{ old('status', $travel->status) === 'completed' ? 'selected' : '' }}>✅ Completed</option>
                            <option value="cancelled" {{ old('status', $travel->status) === 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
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

            <!-- Enhanced Cover Image Upload Section -->
            <div class="space-y-8">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-image text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Cover Image</h3>
                        <p class="text-gray-600 text-sm">Upload a cover photo for your travel <span class="text-gray-500">(Optional)</span></p>
                    </div>
                </div>

                @if($travel->cover_image)
                <div class="mb-6">
                    <p class="text-sm font-medium text-gray-700 mb-3">Current cover image:</p>
                    <div class="relative inline-block">
                        <img src="{{ asset('storage/' . $travel->cover_image) }}" alt="Current cover" class="h-40 w-64 object-cover rounded-xl shadow-lg">
                        <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-30 transition-all duration-200 rounded-xl flex items-center justify-center">
                            <span class="text-white opacity-0 hover:opacity-100 text-sm font-medium">Current Image</span>
                        </div>
                    </div>
                </div>
                @endif

                <div class="space-y-2">
                    <label for="cover_image" class="block text-sm font-semibold text-gray-700">
                        <i class="fas fa-camera text-teal-600 mr-2"></i>Upload New Cover Image
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl hover:border-teal-400 hover:bg-teal-50 transition-all duration-200" id="image-upload-area">
                        <div class="space-y-3 text-center" id="image-upload-content">
                            <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto">
                                <i class="fas fa-cloud-upload-alt text-2xl text-teal-600"></i>
                            </div>
                            <div class="space-y-1">
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <label for="cover_image" class="relative cursor-pointer bg-white rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-teal-500">
                                        <span>Upload an image</span>
                                        <input id="cover_image" name="cover_image" type="file" accept="image/*" class="sr-only" onchange="previewImage(this)">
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

                    @error('cover_image')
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
                            <p class="text-sm font-medium text-gray-900">Ready to update your travel?</p>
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
                            <i class="fas fa-save mr-2"></i>
                            Update Travel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Visibility Section -->
            <div class="space-y-6">
                <div class="flex items-center mb-4">
                    <div class="w-6 h-6 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-globe text-yellow-600 text-xs"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Visibility Settings</h3>
                </div>

                <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-6 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 mb-1">Public Travel</h4>
                            <p class="text-sm text-gray-600">Allow others to discover and join this travel plan</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox"
                                   id="is_public"
                                   name="is_public"
                                   value="1"
                                   {{ old('is_public', $travel->is_public) ? 'checked' : '' }}
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-teal-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-teal-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Travel Owner Section -->
            <div class="space-y-6">
                <div class="flex items-center mb-4">
                    <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-crown text-purple-600 text-xs"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Travel Owner</h3>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-xl p-6 border border-purple-100">
                    <div class="flex items-center p-4 bg-white rounded-xl border border-purple-200 shadow-sm">
                        <img class="h-12 w-12 rounded-full mr-4 border-2 border-purple-200" src="{{ $travel->creator->profile_image_url }}" alt="{{ $travel->creator->name }}">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900 text-lg">{{ $travel->creator->name }}</p>
                            <p class="text-sm text-gray-500">{{ $travel->creator->email }}</p>
                        </div>
                        <div class="flex items-center">
                            <span class="px-4 py-2 text-sm font-medium rounded-full bg-purple-100 text-purple-800 border border-purple-200">
                                <i class="fas fa-crown mr-2"></i>Owner
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Collaborators Section -->
            <div class="space-y-6">
                <div class="flex items-center mb-4">
                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-users text-blue-600 text-xs"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Current Collaborators</h3>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                    @php
                        $collaborators = $travel->users->where('id', '!=', $travel->created_by);
                    @endphp

                    @if($collaborators->count() > 0)
                        <div class="space-y-4">
                            @foreach($collaborators as $user)
                                <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-blue-200 shadow-sm">
                                    <div class="flex items-center">
                                        <img class="h-10 w-10 rounded-full mr-4" src="{{ $user->profile_image_url }}" alt="{{ $user->name }}">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="px-3 py-1 text-xs font-medium rounded-full
                                            @if($user->pivot->role === 'editor') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($user->pivot->role) }}
                                        </span>
                                        @if($user->pivot->accepted)
                                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1"></i>Accepted
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-clock mr-1"></i>Pending
                                            </span>
                                        @endif
                                        @if($travel->isOwner(auth()->id()))
                                            <form method="POST" action="{{ route('travels.remove-user', ['travel' => $travel->id, 'user' => $user->id]) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 p-2 hover:bg-red-50 rounded-lg transition-colors" onclick="return confirm('Are you sure you want to remove this collaborator?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-user-plus text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-500">No collaborators yet. Add some below!</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Add New Collaborators -->
            <div class="mt-8">
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 flex items-center">
                        <i class="fas fa-user-plus text-purple-600 mr-2"></i>
                        Add New Collaborators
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

            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-teal-600 to-blue-600 text-white py-3 px-6 rounded-xl hover:from-teal-700 hover:to-blue-700 transition-all duration-200 font-medium shadow-lg">
                        <i class="fas fa-save mr-2"></i>
                        Update Travel
                    </button>
                    <a href="{{ route('travels.show', $travel->id) }}"
                       class="flex-1 bg-gray-200 text-gray-800 py-3 px-6 rounded-xl hover:bg-gray-300 transition-colors font-medium text-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Collaborator functionality
    const collaboratorsContainer = document.getElementById('collaborators-container');
    const addCollaboratorBtn = document.getElementById('add-collaborator-btn');
    let collaboratorCount = 0;

    // Image upload functionality
    const imageUploadArea = document.getElementById('image-upload-area');
    const imageUploadContent = document.getElementById('image-upload-content');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const coverImageInput = document.getElementById('cover_image');

    // Initialize
    setupImageUpload();
    setupFormValidation();

    // Event listeners
    addCollaboratorBtn.addEventListener('click', addCollaboratorField);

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
            });
        });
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

// Image preview functions
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').classList.remove('hidden');
            document.getElementById('image-upload-content').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.getElementById('cover_image').value = '';
    document.getElementById('image-preview').classList.add('hidden');
    document.getElementById('image-upload-content').classList.remove('hidden');
}
</script>
@endpush
