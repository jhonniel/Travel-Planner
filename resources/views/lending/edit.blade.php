@extends('layouts.travel-planner')

@section('title', 'Edit Loan')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-green-600 via-emerald-600 to-teal-700 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-edit text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">Edit Lent</h1>
                        <p class="text-green-100 text-lg sm:text-xl">Update your lent details</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('lending.show', $lent) }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Loan
                    </a>
                    <div class="flex items-center text-white text-sm">
                        <i class="fas fa-info-circle mr-2 text-green-200"></i>
                        <span>Update your loan information</span>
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
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-hand-holding-usd text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Lent Details</h2>
                            <p class="text-gray-600 text-sm">Update your lent information</p>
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
                <form method="POST" action="{{ route('lending.update', $lent) }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <!-- Basic Information Section -->
                    <div class="space-y-8">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-info text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Basic Information</h3>
                                <p class="text-gray-600 text-sm">Who did you lend money to and how much?</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                            <div class="space-y-2">
                                <label for="borrower_id" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-user text-green-600 mr-2"></i>Borrower *
                                </label>
                                <select id="borrower_id" name="borrower_id" required
                                        class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition-all duration-200 text-sm sm:text-base @error('borrower_id') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                                    <option value="">Select who you lent money to</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('borrower_id', $lent->borrower_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('borrower_id')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="amount" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-coins text-green-600 mr-2"></i>Amount *
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-gray-500 font-medium" id="currency-symbol">{{ \App\Helpers\CurrencyHelper::getSymbol($lent->currency) }}</span>
                                    </div>
                                    <input type="number" id="amount" name="amount" value="{{ old('amount', $lent->amount) }}" step="0.01" min="0.01" required
                                           class="w-full pl-10 pr-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition-all duration-200 text-sm sm:text-base @error('amount') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                           placeholder="0.00">
                                </div>
                                @error('amount')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="description" class="block text-sm font-semibold text-gray-700">
                                <i class="fas fa-align-left text-green-600 mr-2"></i>Description
                            </label>
                            <textarea id="description" name="description" rows="3"
                                      class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition-all duration-200 text-sm sm:text-base @error('description') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                      placeholder="What was this loan for? (e.g., emergency fund, travel expenses, etc.)">{{ old('description', $lent->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Date & Purpose Section -->
                    <div class="space-y-8">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-calendar text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Date & Purpose</h3>
                                <p class="text-gray-600 text-sm">When did you lend the money and what was it for?</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                            <div class="space-y-2">
                                <label for="loan_date" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>Lent Date *
                                </label>
                                <input type="date" id="loan_date" name="loan_date" value="{{ old('loan_date', $lent->loan_date->format('Y-m-d')) }}" required
                                       class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition-all duration-200 text-sm sm:text-base @error('loan_date') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                                @error('loan_date')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="due_date" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-calendar-check text-green-600 mr-2"></i>Due Date
                                </label>
                                <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $lent->due_date ? $lent->due_date->format('Y-m-d') : '') }}"
                                       class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition-all duration-200 text-sm sm:text-base @error('due_date') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                                @error('due_date')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="purpose" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-tag text-green-600 mr-2"></i>Purpose
                                </label>
                                <select id="purpose" name="purpose"
                                        class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition-all duration-200 text-sm sm:text-base @error('purpose') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                                    <option value="">Select purpose</option>
                                    <option value="emergency" {{ old('purpose', $lent->purpose) === 'emergency' ? 'selected' : '' }}>🚨 Emergency</option>
                                    <option value="travel" {{ old('purpose', $lent->purpose) === 'travel' ? 'selected' : '' }}>✈️ Travel</option>
                                    <option value="education" {{ old('purpose', $lent->purpose) === 'education' ? 'selected' : '' }}>🎓 Education</option>
                                    <option value="medical" {{ old('purpose', $lent->purpose) === 'medical' ? 'selected' : '' }}>🏥 Medical</option>
                                    <option value="business" {{ old('purpose', $lent->purpose) === 'business' ? 'selected' : '' }}>💼 Business</option>
                                    <option value="personal" {{ old('purpose', $lent->purpose) === 'personal' ? 'selected' : '' }}>👤 Personal</option>
                                    <option value="other" {{ old('purpose', $lent->purpose) === 'other' ? 'selected' : '' }}>📝 Other</option>
                                </select>
                                @error('purpose')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Additional Notes Section -->
                    <div class="space-y-8">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-sticky-note text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Additional Notes</h3>
                                <p class="text-gray-600 text-sm">Any extra information or reminders</p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="notes" class="block text-sm font-semibold text-gray-700">
                                <i class="fas fa-edit text-green-600 mr-2"></i>Notes
                            </label>
                            <textarea id="notes" name="notes" rows="3"
                                      class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition-all duration-200 text-sm sm:text-base @error('notes') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                      placeholder="Any additional notes, terms, or reminders about this loan...">{{ old('notes', $lent->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Hidden currency field -->
                    <input type="hidden" name="currency" value="{{ $lent->currency }}">

                    <!-- Professional Form Actions -->
                    <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-4 sm:p-6 lg:p-8 mt-8 sm:mt-12 border border-gray-200">
                        <div class="flex flex-col lg:flex-row items-center justify-between space-y-6 lg:space-y-0">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-info-circle text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Ready to update your lent amount?</p>
                                    <p class="text-xs text-gray-500">All fields marked with * are required</p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center space-y-3 sm:space-y-0 sm:space-x-4 w-full lg:w-auto">
                                <a href="{{ route('lending.show', $lent) }}"
                                   class="inline-flex items-center justify-center w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-2xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-200">
                                    <i class="fas fa-times mr-2"></i>
                                    Cancel
                                </a>
                                <button type="submit"
                                        class="inline-flex items-center justify-center w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 text-white font-semibold rounded-2xl hover:from-green-700 hover:via-emerald-700 hover:to-teal-700 transition-all duration-200 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                                    <i class="fas fa-save mr-2"></i>
                                        Update Lent
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
