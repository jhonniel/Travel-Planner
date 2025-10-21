@extends('layouts.travel-planner')

@section('title', 'Transaction History')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Enhanced Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-history text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">Transaction History</h1>
                        <p class="text-blue-100 text-sm sm:text-base">View all your wallet transactions and activities</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('wallet.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white text-sm font-medium rounded-lg hover:bg-opacity-30 transition-colors">
                        <i class="fas fa-wallet mr-2"></i>
                        Back to Wallet
                    </a>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Transactions</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                               id="search"
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Search by description, reference number...">
                    </div>
                </div>

                <!-- Type Filter -->
                <div>
                    <label for="type-filter" class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select id="type-filter" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Types</option>
                        <option value="topup">Top-up</option>
                        <option value="expense">Expense</option>
                        <option value="refund">Refund</option>
                        <option value="bonus">Bonus</option>
                        <option value="penalty">Penalty</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status-filter" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="status-filter" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="completed">Completed</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Transactions List -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">All Transactions</h3>
                    <div class="text-sm text-gray-600">
                        {{ $transactions->total() }} total transactions
                    </div>
                </div>
            </div>

            @if($transactions->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($transactions as $transaction)
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <!-- Transaction Icon -->
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center
                                        @if($transaction->type === 'topup') bg-green-100 text-green-600
                                        @elseif($transaction->type === 'expense') bg-red-100 text-red-600
                                        @elseif($transaction->type === 'refund') bg-blue-100 text-blue-600
                                        @elseif($transaction->type === 'bonus') bg-purple-100 text-purple-600
                                        @elseif($transaction->type === 'penalty') bg-orange-100 text-orange-600
                                        @else bg-gray-100 text-gray-600 @endif">
                                        <i class="{{ $transaction->type_icon }} text-lg"></i>
                                    </div>

                                    <!-- Transaction Details -->
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2">
                                            <h4 class="text-lg font-semibold text-gray-900">{{ $transaction->type_label }}</h4>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($transaction->status === 'approved') bg-green-100 text-green-800
                                                @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($transaction->status === 'rejected') bg-red-100 text-red-800
                                                @elseif($transaction->status === 'completed') bg-blue-100 text-blue-800
                                                @elseif($transaction->status === 'failed') bg-gray-100 text-gray-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                <i class="{{ $transaction->status_icon }} mr-1"></i>
                                                {{ ucfirst($transaction->status) }}
                                            </span>
                                        </div>

                                        @if($transaction->description)
                                            <p class="text-sm text-gray-600 mt-1">{{ $transaction->description }}</p>
                                        @endif

                                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                            <span class="flex items-center">
                                                <i class="fas fa-hashtag mr-1"></i>
                                                {{ $transaction->reference_number }}
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ $transaction->created_at->format('M j, Y g:i A') }}
                                            </span>
                                            @if($transaction->approved_by)
                                                <span class="flex items-center">
                                                    <i class="fas fa-user-check mr-1"></i>
                                                    Approved by {{ $transaction->approver->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Amount and Actions -->
                                <div class="flex items-center space-x-4">
                                    <div class="text-right">
                                        <div class="text-xl font-bold
                                            @if($transaction->type === 'topup') text-green-600
                                            @elseif($transaction->type === 'expense') text-red-600
                                            @else text-gray-600 @endif">
                                            {{ $transaction->formatted_amount }}
                                        </div>
                                        <div class="text-sm text-gray-500">{{ $transaction->currency }}</div>
                                    </div>

                                    <a href="{{ route('wallet.transaction.show', $transaction->id) }}"
                                       class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                        <i class="fas fa-eye mr-1"></i>
                                        View Details
                                    </a>
                                </div>
                            </div>

                            @if($transaction->admin_notes)
                                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <div class="flex items-start">
                                        <i class="fas fa-sticky-note text-yellow-600 mt-0.5 mr-2"></i>
                                        <div>
                                            <p class="text-sm font-medium text-yellow-800">Admin Notes</p>
                                            <p class="text-sm text-yellow-700 mt-1">{{ $transaction->admin_notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($transactions->hasPages())
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                        {{ $transactions->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-receipt text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">No Transactions Found</h3>
                    <p class="text-gray-600 mb-6">You haven't made any transactions yet.</p>
                    <a href="{{ route('wallet.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        Request Top-up
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const typeFilter = document.getElementById('type-filter');
    const statusFilter = document.getElementById('status-filter');

    // Filter functionality (you can implement AJAX filtering here)
    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedType = typeFilter.value;
        const selectedStatus = statusFilter.value;

        // This is a basic client-side filter
        // For better performance, implement server-side filtering
        const transactions = document.querySelectorAll('.transaction-item');

        transactions.forEach(transaction => {
            const text = transaction.textContent.toLowerCase();
            const type = transaction.dataset.type;
            const status = transaction.dataset.status;

            const matchesSearch = !searchTerm || text.includes(searchTerm);
            const matchesType = !selectedType || type === selectedType;
            const matchesStatus = !selectedStatus || status === selectedStatus;

            if (matchesSearch && matchesType && matchesStatus) {
                transaction.style.display = 'block';
            } else {
                transaction.style.display = 'none';
            }
        });
    }

    // Add event listeners
    searchInput.addEventListener('input', applyFilters);
    typeFilter.addEventListener('change', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
});
</script>
@endsection
