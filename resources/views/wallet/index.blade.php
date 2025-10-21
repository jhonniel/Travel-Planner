@extends('layouts.travel-planner')

@section('title', 'My Wallet')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100">
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-4 sm:py-6 lg:py-8">
        <!-- Enhanced Header -->
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-wallet text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">My Wallet</h1>
                        <p class="text-emerald-100 text-sm sm:text-base">Manage your credits and view transaction history</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('wallet.history') }}"
                       class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white text-sm font-medium rounded-lg hover:bg-opacity-30 transition-colors">
                        <i class="fas fa-history mr-2"></i>
                        Transaction History
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 2xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
            <!-- Left Column - Overview Cards -->
            <div class="2xl:col-span-3 space-y-4 sm:space-y-6 lg:space-y-8">
                <!-- Wallet Overview Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4 lg:gap-6">
                    <!-- Current Balance -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-coins text-emerald-600 text-sm"></i>
                                </div>
                                <div class="text-right">
                                    <h4 class="text-sm font-semibold text-gray-900">Balance</h4>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="text-xl sm:text-2xl font-bold text-emerald-600 mb-1">
                                {{ $wallet->formatted_balance }}
                            </div>
                            <p class="text-xs text-gray-600">Available credits</p>
                        </div>
                    </div>

                    <!-- Total Top-ups -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-plus-circle text-blue-600 text-sm"></i>
                                </div>
                                <div class="text-right">
                                    <h4 class="text-sm font-semibold text-gray-900">Top-ups</h4>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="text-xl sm:text-2xl font-bold text-blue-600 mb-1" id="total-topups">
                                {{ \App\Helpers\CurrencyHelper::format($wallet->transactions()->where('type', 'topup')->where('status', 'approved')->sum('amount'), $wallet->currency) }}
                            </div>
                            <p class="text-xs text-gray-600">All-time received</p>
                        </div>
                    </div>

                    <!-- Pending Requests -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-yellow-600 text-sm"></i>
                                </div>
                                <div class="text-right">
                                    <h4 class="text-sm font-semibold text-gray-900">Pending</h4>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="text-xl sm:text-2xl font-bold text-yellow-600 mb-1" id="pending-count">
                                {{ $wallet->transactions()->where('status', 'pending')->count() }}
                            </div>
                            <p class="text-xs text-gray-600">Awaiting approval</p>
                        </div>
                    </div>

                    <!-- This Month -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-calendar text-purple-600 text-sm"></i>
                                </div>
                                <div class="text-right">
                                    <h4 class="text-sm font-semibold text-gray-900">This Month</h4>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="text-xl sm:text-2xl font-bold text-purple-600 mb-1" id="monthly-topups">
                                {{ \App\Helpers\CurrencyHelper::format($wallet->transactions()->where('type', 'topup')->where('status', 'approved')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount'), $wallet->currency) }}
                            </div>
                            <p class="text-xs text-gray-600">Top-ups received</p>
                        </div>
                    </div>

                    <!-- Travel Debts -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="bg-gradient-to-r from-red-50 to-orange-50 px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                                </div>
                                <div class="text-right">
                                    <h4 class="text-sm font-semibold text-gray-900">Debts</h4>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="text-xl sm:text-2xl font-bold text-red-600 mb-1">
                                {{ $debtSummary['formatted_total_debt'] }}
                            </div>
                            <p class="text-xs text-gray-600">
                                @if($debtSummary['travel_count'] > 0)
                                    {{ $debtSummary['travel_count'] }} trip{{ $debtSummary['travel_count'] !== 1 ? 's' : '' }}
                                @else
                                    All caught up!
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-chart-line text-indigo-600 text-sm"></i>
                                </div>
                                <div class="text-right">
                                    <h4 class="text-sm font-semibold text-gray-900">Stats</h4>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-600">Total</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $wallet->transactions()->count() }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-600">Success</span>
                                    <span class="text-sm font-semibold text-green-600">{{ $wallet->transactions()->where('status', 'approved')->count() }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-600">Failed</span>
                                    <span class="text-sm font-semibold text-red-600">{{ $wallet->transactions()->where('status', 'rejected')->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Travel Debt Section -->
                @if($debtSummary['total_debt'] > 0)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-red-50 to-orange-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Outstanding Debts</h3>
                                    <p class="text-sm text-gray-600">Amounts you owe across all trips</p>
                                </div>
                            </div>
                            <div class="text-left sm:text-right">
                                <div class="text-xl sm:text-2xl font-bold text-red-600">
                                    {{ $debtSummary['formatted_total_debt'] }}
                                </div>
                                <p class="text-sm text-gray-600">{{ $debtSummary['travel_count'] }} trip{{ $debtSummary['travel_count'] !== 1 ? 's' : '' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6">
                        <div class="space-y-3 sm:space-y-4">
                            @foreach($debtSummary['breakdown'] as $debt)
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-3 sm:p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-2 sm:space-y-0">
                                    <div class="flex items-center">
                                        @if($debt['type'] === 'travel')
                                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-3 sm:mr-4">
                                                <i class="fas fa-plane text-white text-xs sm:text-sm"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <h4 class="font-semibold text-gray-900 text-sm sm:text-base truncate">{{ $debt['travel']->title }}</h4>
                                                <p class="text-xs sm:text-sm text-gray-600 truncate">
                                                    {{ $debt['travel']->destination }} •
                                                    {{ \Carbon\Carbon::parse($debt['travel']->start_date)->format('M j, Y') }}
                                                </p>
                                            </div>
                                        @else
                                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center mr-3 sm:mr-4">
                                                <i class="fas fa-hand-holding-usd text-white text-xs sm:text-sm"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <h4 class="font-semibold text-gray-900 text-sm sm:text-base truncate">Lent from {{ $debt['lent']->lender->name }}</h4>
                                                <p class="text-xs sm:text-sm text-gray-600 truncate">
                                                    {{ $debt['lent']->description ?: 'Personal lent amount' }} •
                                                    {{ $debt['lent']->loan_date->format('M j, Y') }}
                                                    @if($debt['lent']->is_overdue)
                                                        <span class="text-red-600 font-medium">(Overdue)</span>
                                                    @endif
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between sm:block sm:text-right">
                                        <div class="text-base sm:text-lg font-bold text-red-600">
                                            {{ $debt['formatted_debt'] }}
                                        </div>
                                        @if($debt['type'] === 'travel')
                                            <a href="{{ route('travels.show', $debt['travel']->id) }}"
                                               class="text-xs sm:text-sm text-blue-600 hover:text-blue-800 ml-2 sm:ml-0">
                                                View Trip <i class="fas fa-arrow-right ml-1"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('lending.show', $debt['lent']->id) }}"
                                               class="text-xs sm:text-sm text-green-600 hover:text-green-800 ml-2 sm:ml-0">
                                                View Lent <i class="fas fa-arrow-right ml-1"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 p-4 bg-yellow-50 rounded-xl border border-yellow-200">
                            <div class="flex items-start">
                                <div class="w-5 h-5 bg-yellow-100 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                    <i class="fas fa-info text-yellow-600 text-xs"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-yellow-800">Payment Reminder</h4>
                                    <p class="text-sm text-yellow-700 mt-1">
                                        You have outstanding debts from your trips. Consider settling these amounts to maintain good relationships with your travel companions.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- No Debts Message -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                    <div class="p-8 text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">All Caught Up!</h3>
                        <p class="text-gray-600">You don't owe any money on your trips. Great job staying on top of your expenses!</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column - Top-up Form and Recent Transactions -->
            <div class="2xl:col-span-1 space-y-4 sm:space-y-6 lg:space-y-8">
                <!-- Top-up Form -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-plus-circle text-emerald-600 text-sm"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Request Top-up</h3>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6">
                        <form id="topup-form" method="POST" action="{{ route('wallet.topup') }}">
                            @csrf

                            <!-- Amount Input -->
                            <div class="mb-4 sm:mb-6">
                                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-coins text-gray-400"></i>
                                    </div>
                                    <input type="number"
                                           id="amount"
                                           name="amount"
                                           step="0.01"
                                           min="1"
                                           max="100000"
                                           class="block w-full pl-10 pr-3 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-base sm:text-lg"
                                           placeholder="0.00"
                                           required>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Minimum: ₱1.00 | Maximum: ₱100,000.00</p>
                            </div>

                            <!-- Quick Amount Buttons -->
                            <div class="mb-4 sm:mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Quick Amounts</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" class="quick-amount-btn px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 transition-colors" data-amount="100">₱100</button>
                                    <button type="button" class="quick-amount-btn px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 transition-colors" data-amount="500">₱500</button>
                                    <button type="button" class="quick-amount-btn px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 transition-colors" data-amount="1000">₱1,000</button>
                                    <button type="button" class="quick-amount-btn px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 transition-colors" data-amount="5000">₱5,000</button>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4 sm:mb-6">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                                <textarea id="description"
                                          name="description"
                                          rows="2"
                                          class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm"
                                          placeholder="Add a note about this top-up request..."></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                    class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold py-2 sm:py-3 px-4 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition-all duration-200 flex items-center justify-center text-sm sm:text-base">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Request Top-up
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-history text-blue-600 text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Recent Transactions</h3>
                            </div>
                            <a href="{{ route('wallet.history') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                View All
                            </a>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6">
                        @if($transactions->count() > 0)
                            <div class="space-y-3">
                                @foreach($transactions->take(5) as $transaction)
                                    <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 rounded-lg">
                                        <div class="flex items-center min-w-0 flex-1">
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full flex items-center justify-center mr-2 sm:mr-3 flex-shrink-0
                                                @if($transaction->type === 'topup') bg-green-100 text-green-600
                                                @elseif($transaction->type === 'expense') bg-red-100 text-red-600
                                                @else bg-gray-100 text-gray-600 @endif">
                                                <i class="{{ $transaction->type_icon }} text-xs sm:text-sm"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs sm:text-sm font-medium text-gray-900 truncate">{{ $transaction->type_label }}</p>
                                                <p class="text-xs text-gray-500">{{ $transaction->created_at->format('M j, Y g:i A') }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right flex-shrink-0 ml-2">
                                            <p class="text-xs sm:text-sm font-semibold
                                                @if($transaction->type === 'topup') text-green-600
                                                @elseif($transaction->type === 'expense') text-red-600
                                                @else text-gray-600 @endif">
                                                {{ $transaction->formatted_amount }}
                                            </p>
                                            <span class="inline-flex items-center px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-full text-xs font-medium
                                                @if($transaction->status === 'approved') bg-green-100 text-green-800
                                                @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($transaction->status === 'rejected') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($transaction->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-receipt text-gray-400 text-xl"></i>
                                </div>
                                <p class="text-gray-500">No transactions yet</p>
                                <p class="text-sm text-gray-400 mt-1">Your transaction history will appear here</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const topupForm = document.getElementById('topup-form');
    const amountInput = document.getElementById('amount');
    const quickAmountBtns = document.querySelectorAll('.quick-amount-btn');

    // Quick amount buttons
    quickAmountBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const amount = this.getAttribute('data-amount');
            amountInput.value = amount;

            // Remove active class from all buttons
            quickAmountBtns.forEach(b => b.classList.remove('border-emerald-500', 'bg-emerald-50'));

            // Add active class to clicked button
            this.classList.add('border-emerald-500', 'bg-emerald-50');
        });
    });

    // Form submission
    topupForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
        submitBtn.disabled = true;

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Top-up request submitted successfully!', 'success');
                this.reset();
                quickAmountBtns.forEach(b => b.classList.remove('border-emerald-500', 'bg-emerald-50'));
            } else {
                showToast(data.message || 'Failed to submit top-up request', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });

    // Toast notification function
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-medium transition-all duration-300 transform translate-x-full ${
            type === 'success' ? 'bg-green-500' :
            type === 'error' ? 'bg-red-500' :
            'bg-blue-500'
        }`;
        toast.textContent = message;

        document.body.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-x-full');
        }, 100);

        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }
});
</script>
@endsection
