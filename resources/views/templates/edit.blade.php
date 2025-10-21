@extends('layouts.travel-planner')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="w-full px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full mb-6">
                <i class="fas fa-edit text-3xl text-white"></i>
            </div>
            <h1 class="text-5xl font-bold text-gray-900 mb-6">
                Edit Template
            </h1>
            <p class="text-xl text-gray-600 max-w-4xl mx-auto leading-relaxed">
                Update your travel template to help others plan their adventures.
            </p>
        </div>

        <!-- Form -->
        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-6">
                    <h2 class="text-2xl font-bold text-white">Edit Template Information</h2>
                    <p class="text-blue-100 mt-2">Update the details below to modify your travel template</p>
                </div>
                <div class="p-8">
                    <form action="{{ route('templates.update', $template) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Basic Information -->
                        <div class="mb-12">
                            <div class="flex items-center mb-8">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Basic Information</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Template Title *</label>
                                    <input type="text" id="title" name="title" value="{{ old('title', $template->title) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="e.g., 5-Day Tokyo Adventure" required>
                                    @error('title')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="destination" class="block text-sm font-medium text-gray-700 mb-2">Destination *</label>
                                    <input type="text" id="destination" name="destination" value="{{ old('destination', $template->destination) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="e.g., Tokyo, Japan" required>
                                    @error('destination')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-6">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea id="description" name="description" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Describe your travel experience and what makes this template special...">{{ old('description', $template->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                                <div>
                                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date *</label>
                                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $template->start_date->format('Y-m-d')) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    @error('start_date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date *</label>
                                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $template->end_date->format('Y-m-d')) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    @error('end_date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="currency" class="block text-sm font-medium text-gray-700 mb-2">Currency *</label>
                                    <select id="currency" name="currency"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                        <option value="PHP" {{ old('currency', $template->currency) == 'PHP' ? 'selected' : '' }}>PHP - Philippine Peso</option>
                                        <option value="USD" {{ old('currency', $template->currency) == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                        <option value="EUR" {{ old('currency', $template->currency) == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                        <option value="JPY" {{ old('currency', $template->currency) == 'JPY' ? 'selected' : '' }}>JPY - Japanese Yen</option>
                                    </select>
                                    @error('currency')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                <div>
                                    <label for="estimated_budget" class="block text-sm font-medium text-gray-700 mb-2">Estimated Budget</label>
                                    <input type="number" id="estimated_budget" name="estimated_budget" value="{{ old('estimated_budget', $template->estimated_budget) }}"
                                           step="0.01" min="0"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="0.00">
                                    @error('estimated_budget')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Template Image</label>
                                    <input type="file" id="image" name="image" accept="image/*"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('image')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    @if($template->image_path)
                                        <p class="mt-2 text-sm text-gray-500">Current image: {{ basename($template->image_path) }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-6">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_public" value="1" {{ old('is_public', $template->is_public) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700">Make this template public (visible to everyone)</span>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex flex-col sm:flex-row gap-6 justify-end pt-8 border-t border-gray-200">
                            <a href="{{ route('templates.show', $template) }}"
                               class="inline-flex items-center justify-center px-8 py-4 bg-gray-600 text-white font-semibold rounded-2xl hover:bg-gray-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                                <i class="fas fa-times mr-3"></i>
                                Cancel
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-2xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <i class="fas fa-save mr-3"></i>
                                Update Template
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
