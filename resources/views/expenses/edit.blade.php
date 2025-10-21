@extends('layouts.travel-planner')

@section('title', 'Edit Expense')

@section('content')
<div class="w-full max-w-6xl mx-auto">
    <!-- Enhanced Header -->
    <div class="bg-gradient-to-r from-teal-600 via-blue-600 to-indigo-600 rounded-2xl shadow-lg mb-8 overflow-hidden">
        <div class="px-8 py-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center mb-4 sm:mb-0">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Edit Expense</h1>
                        <p class="text-teal-100 mt-1">Update expense details and participants</p>
                    </div>
                </div>
                <a href="{{ route('travels.show', $expense->travel) }}"
                   class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white rounded-xl hover:bg-opacity-30 transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Travel
                </a>
            </div>
        </div>
    </div>

    <!-- Enhanced Form Container -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <form method="POST" action="{{ route('expenses.update', $expense->id) }}" class="space-y-0">
            @csrf
            @method('PUT')

            <!-- Basic Information Section -->
            <div class="border-b border-gray-200">
                <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-8 py-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                    </div>
                </div>

                <div class="p-8 space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-tag text-gray-400 mr-2"></i>Expense Title *
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   value="{{ old('title', $expense->title) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('title') border-red-500 @enderror"
                                   placeholder="e.g., Hotel accommodation, Dinner at restaurant"
                                   required>
                            @error('title')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Amount -->
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-dollar-sign text-gray-400 mr-2"></i>Amount *
                            </label>
                            <div class="relative">
                                <input type="number"
                                       id="amount"
                                       name="amount"
                                       value="{{ old('amount', $expense->amount) }}"
                                       step="0.01"
                                       min="0.01"
                                       class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('amount') border-red-500 @enderror"
                                       placeholder="0.00"
                                       required>
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-coins text-gray-400"></i>
                                </div>
                            </div>
                            @error('amount')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Currency -->
                        <div>
                            <label for="currency" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-coins text-gray-400 mr-2"></i>Currency *
                            </label>
                            <select id="currency"
                                    name="currency"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('currency') border-red-500 @enderror"
                                    required>
                                <option value="">Select currency</option>
                                @php
                                    $systemCurrency = \App\Models\SystemSetting::getDefaultCurrency();
                                    $currencies = \App\Models\CustomCurrency::getAllAvailable();
                                @endphp
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency['code'] }}" {{ old('currency', $expense->currency) == $currency['code'] ? 'selected' : '' }}>
                                        {{ $currency['code'] }} - {{ $currency['name'] }} ({{ $currency['symbol'] }})
                                    </option>
                                @endforeach
                            </select>
                            @error('currency')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left text-gray-400 mr-2"></i>Description
                        </label>
                        <textarea id="description"
                                  name="description"
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('description') border-red-500 @enderror"
                                  placeholder="Additional details about this expense...">{{ old('description', $expense->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Expense Details Section -->
            <div class="border-b border-gray-200">
                <div class="bg-gradient-to-r from-gray-50 to-green-50 px-8 py-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-receipt text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Expense Details</h3>
                    </div>
                </div>

                <div class="p-8 space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Type -->
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-list text-gray-400 mr-2"></i>Type *
                            </label>
                            <select id="type"
                                    name="type"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('type') border-red-500 @enderror"
                                    required>
                                <option value="">Select expense type</option>
                                <option value="accommodation" {{ old('type', $expense->type) == 'accommodation' ? 'selected' : '' }}>Accommodation</option>
                                <option value="transport" {{ old('type', $expense->type) == 'transport' ? 'selected' : '' }}>Transport</option>
                                <option value="food" {{ old('type', $expense->type) == 'food' ? 'selected' : '' }}>Food & Dining</option>
                                <option value="activity" {{ old('type', $expense->type) == 'activity' ? 'selected' : '' }}>Activity</option>
                                <option value="shopping" {{ old('type', $expense->type) == 'shopping' ? 'selected' : '' }}>Shopping</option>
                                <option value="other" {{ old('type', $expense->type) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-tags text-gray-400 mr-2"></i>Category
                            </label>
                            <input type="text"
                                   id="category"
                                   name="category"
                                   value="{{ old('category', $expense->category ?: 'other') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('category') border-red-500 @enderror"
                                   placeholder="e.g., Hotel, Restaurant, Taxi"
                                   required>
                            @error('category')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div>
                            <label for="expense_date" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar text-gray-400 mr-2"></i>Date *
                            </label>
                            <input type="date"
                                   id="expense_date"
                                   name="expense_date"
                                   value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('expense_date') border-red-500 @enderror"
                                   required>
                            @error('expense_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment & Splitting Section -->
            <div class="border-b border-gray-200">
                <div class="bg-gradient-to-r from-gray-50 to-purple-50 px-8 py-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-users text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Payment & Splitting</h3>
                    </div>
                </div>

                <div class="p-8 space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Payer -->
                        <div>
                            <label for="payer_id" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user text-gray-400 mr-2"></i>Paid By *
                            </label>
                            <select id="payer_id"
                                    name="payer_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('payer_id') border-red-500 @enderror"
                                    required>
                                <option value="">Select who paid</option>
                                @foreach($expense->travel->users as $user)
                                    <option value="{{ $user->id }}" {{ old('payer_id', $expense->payer_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                                <option value="{{ $expense->travel->creator->id }}" {{ old('payer_id', $expense->payer_id) == $expense->travel->creator->id ? 'selected' : '' }}>
                                    {{ $expense->travel->creator->name }} (Owner)
                                </option>
                            </select>
                            @error('payer_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Split Type -->
                        <div>
                            <label for="split_type" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-divide text-gray-400 mr-2"></i>Split Type *
                            </label>
                            <select id="split_type"
                                    name="split_type"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('split_type') border-red-500 @enderror"
                                    required>
                                <option value="">Select split type</option>
                                <option value="equal" {{ old('split_type', $expense->split_type) == 'equal' ? 'selected' : '' }}>Equal Split</option>
                                <option value="per_person" {{ old('split_type', $expense->split_type) == 'per_person' ? 'selected' : '' }}>Per Person Amount</option>
                                <option value="custom" {{ old('split_type', $expense->split_type) == 'custom' ? 'selected' : '' }}>Custom Split</option>
                            </select>
                            @error('split_type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Participants -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-users text-gray-400 mr-2"></i>Participants *
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($expense->travel->users as $user)
                                <label class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer">
                                    <input type="checkbox"
                                           name="participants[]"
                                           value="{{ $user->id }}"
                                           {{ in_array($user->id, old('participants', $expense->shares->pluck('user_id')->toArray())) ? 'checked' : '' }}
                                           class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                                    <span class="ml-3 text-sm font-medium text-gray-700">{{ $user->name }}</span>
                                </label>
                            @endforeach
                            <label class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox"
                                       name="participants[]"
                                       value="{{ $expense->travel->creator->id }}"
                                       {{ in_array($expense->travel->creator->id, old('participants', $expense->shares->pluck('user_id')->toArray())) ? 'checked' : '' }}
                                       class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                                <span class="ml-3 text-sm font-medium text-gray-700">{{ $expense->travel->creator->name }} (Owner)</span>
                            </label>
                        </div>
                        @error('participants')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <div>
                <div class="bg-gradient-to-r from-gray-50 to-yellow-50 px-8 py-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-sticky-note text-yellow-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Additional Notes</h3>
                    </div>
                </div>

                <div class="p-8">
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-comment text-gray-400 mr-2"></i>Notes
                        </label>
                        <textarea id="notes"
                                  name="notes"
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors @error('notes') border-red-500 @enderror"
                                  placeholder="Any additional notes about this expense...">{{ old('notes', $expense->notes) }}</textarea>
                        @error('notes')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="bg-gray-50 px-8 py-6">
                <div class="flex flex-col sm:flex-row gap-4 justify-end">
                    <a href="{{ route('travels.show', $expense->travel) }}"
                       class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-teal-600 to-blue-600 text-white rounded-xl hover:from-teal-700 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-save mr-2"></i>
                        Update Expense
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-select all participants when page loads
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('input[name="participants[]"]');
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            checkbox.closest('label').classList.add('bg-teal-50', 'border-teal-200');
        }
    });

    // Add visual feedback when checking participants
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const label = this.closest('label');
            if (this.checked) {
                label.classList.add('bg-teal-50', 'border-teal-200');
            } else {
                label.classList.remove('bg-teal-50', 'border-teal-200');
            }
        });
    });
});
</script>
@endsection
