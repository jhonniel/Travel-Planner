@extends('layouts.travel-planner')

@section('title', 'Loan Details')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-green-600 via-emerald-600 to-teal-700 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-hand-holding-usd text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">Lent Details</h1>
                        <p class="text-green-100 text-lg sm:text-xl">
                            @if($lent->lender_id === auth()->id())
                                Money you lent to {{ $lent->borrower->name }}
                            @else
                                Money you borrowed from {{ $lent->lender->name }}
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('lending.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Lending
                    </a>
                    @if($lent->lender_id === auth()->id())
                    <a href="{{ route('lending.edit', $lent) }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Lent
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Professional Content Container -->
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 mt-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Loan Overview Card -->
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-6 py-6 border-b border-gray-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-hand-holding-usd text-white text-lg"></i>
                            </div>
                            <div>
                            <h2 class="text-xl font-bold text-gray-900">Lent Overview</h2>
                            <p class="text-gray-600 text-sm">Complete details about this lent amount</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Amount</label>
                                    <p class="text-2xl font-bold text-green-600">{{ $lent->formatted_amount }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Paid Amount</label>
                                    <p class="text-lg font-semibold text-blue-600">{{ $lent->formatted_paid_amount }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Remaining</label>
                                    <p class="text-lg font-semibold {{ $lent->remaining_amount > 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $lent->formatted_remaining_amount }}
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Status</label>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($lent->status === 'active') bg-green-100 text-green-800
                                        @elseif($lent->status === 'paid') bg-blue-100 text-blue-800
                                        @elseif($lent->status === 'cancelled') bg-gray-100 text-gray-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        <i class="fas
                                            @if($lent->status === 'active') fa-clock
                                            @elseif($lent->status === 'paid') fa-check
                                            @elseif($lent->status === 'cancelled') fa-times
                                            @else fa-exclamation-triangle
                                            @endif mr-1"></i>
                                        {{ ucfirst($lent->status) }}
                                        @if($lent->is_overdue) (Overdue) @endif
                                    </span>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Progress</label>
                                    <div class="flex items-center space-x-2">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $lent->progress_percentage }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-600">{{ number_format($lent->progress_percentage, 1) }}%</span>
                                    </div>
                                </div>
                                @if($lent->purpose)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Purpose</label>
                                    <p class="text-sm text-gray-700">{{ ucfirst($lent->purpose) }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loan Details Card -->
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-6 py-6 border-b border-gray-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-info text-white text-lg"></i>
                            </div>
                            <div>
                            <h2 class="text-xl font-bold text-gray-900">Lent Information</h2>
                            <p class="text-gray-600 text-sm">Detailed information about this lent amount</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Lender</label>
                                    <div class="flex items-center space-x-3 mt-1">
                                        <img src="{{ $lent->lender->profile_image_url }}" alt="{{ $lent->lender->name }}" class="w-8 h-8 rounded-full">
                                        <span class="text-sm font-medium text-gray-900">{{ $lent->lender->name }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Borrower</label>
                                    <div class="flex items-center space-x-3 mt-1">
                                        <img src="{{ $lent->borrower->profile_image_url }}" alt="{{ $lent->borrower->name }}" class="w-8 h-8 rounded-full">
                                        <span class="text-sm font-medium text-gray-900">{{ $lent->borrower->name }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Lent Date</label>
                                    <p class="text-sm text-gray-700">{{ $lent->loan_date->format('M d, Y') }}</p>
                                </div>
                                @if($lent->due_date)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Due Date</label>
                                    <p class="text-sm {{ $lent->is_overdue ? 'text-red-600 font-medium' : 'text-gray-700' }}">
                                        {{ $lent->due_date->format('M d, Y') }}
                                        @if($lent->is_overdue) (Overdue) @endif
                                    </p>
                                </div>
                                @endif
                            </div>
                            <div class="space-y-4">
                                @if($lent->description)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Description</label>
                                    <p class="text-sm text-gray-700 mt-1">{{ $lent->description }}</p>
                                </div>
                                @endif
                                @if($lent->notes)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Notes</label>
                                    <p class="text-sm text-gray-700 mt-1">{{ $lent->notes }}</p>
                                </div>
                                @endif
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Created</label>
                                    <p class="text-sm text-gray-700">{{ $lent->created_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Last Updated</label>
                                    <p class="text-sm text-gray-700">{{ $lent->updated_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment History Card -->
                @if($lent->payment_history && count($lent->payment_history) > 0)
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-6 py-6 border-b border-gray-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-history text-white text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">Payment History</h2>
                                <p class="text-gray-600 text-sm">Record of all payments made</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach(array_reverse($lent->payment_history) as $payment)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-check text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ \App\Helpers\CurrencyHelper::format($payment['amount'], $lent->currency) }}</p>
                                        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($payment['date'])->format('M d, Y') }}</p>
                                    </div>
                                </div>
                                @if(isset($payment['notes']) && $payment['notes'])
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">{{ $payment['notes'] }}</p>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Quick Actions Card -->
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-6 py-6 border-b border-gray-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-bolt text-white text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">Quick Actions</h2>
                                <p class="text-gray-600 text-sm">Manage this loan</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        @if($lent->status === 'active' && $lent->remaining_amount > 0)
                        <!-- Add Payment Form -->
                        <form method="POST" action="{{ route('lending.add-payment', $lent) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="payment_amount" class="block text-sm font-medium text-gray-700 mb-2">Add Payment</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 font-medium">{{ \App\Helpers\CurrencyHelper::getSymbol($lent->currency) }}</span>
                                    </div>
                                    <input type="number" id="payment_amount" name="amount" step="0.01" min="0.01" max="{{ $lent->remaining_amount }}" required
                                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           placeholder="0.00">
                                </div>
                            </div>
                            <div>
                                <label for="payment_notes" class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                                <textarea id="payment_notes" name="notes" rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                          placeholder="Payment notes..."></textarea>
                            </div>
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Record Payment
                            </button>
                        </form>
                        @endif

                        @if($lent->lender_id === auth()->id())
                        <div class="space-y-2">
                            @if($lent->status === 'active')
                            <form method="POST" action="{{ route('lending.mark-paid', $lent) }}" class="w-full">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-check mr-2"></i>
                                    Mark as Paid
                                </button>
                            </form>
                            <form method="POST" action="{{ route('lending.cancel', $lent) }}" class="w-full">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
                                    <i class="fas fa-times mr-2"></i>
                                    Cancel Lent
                                </button>
                            </form>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Loan Summary Card -->
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-6 py-6 border-b border-gray-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-chart-pie text-white text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">Summary</h2>
                                <p class="text-gray-600 text-sm">Lent overview</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-500">Total Amount</span>
                            <span class="text-lg font-bold text-gray-900">{{ $lent->formatted_amount }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-500">Paid</span>
                            <span class="text-lg font-semibold text-green-600">{{ $lent->formatted_paid_amount }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-500">Remaining</span>
                            <span class="text-lg font-semibold {{ $lent->remaining_amount > 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $lent->formatted_remaining_amount }}
                            </span>
                        </div>
                        <div class="pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-500">Progress</span>
                                <span class="text-sm font-medium text-gray-600">{{ number_format($lent->progress_percentage, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $lent->progress_percentage }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
