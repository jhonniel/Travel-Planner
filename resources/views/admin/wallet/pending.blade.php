@extends('layouts.travel-planner')

@section('title', 'Pending Wallet Requests')

@section('content')
<div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-4 sm:py-6 lg:py-8">
    <!-- Enhanced Header -->
    <div class="bg-gradient-to-r from-yellow-600 to-orange-700 rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 text-white mb-4 sm:mb-6 lg:mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-clock text-white text-lg sm:text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold">Pending Requests</h1>
                    <p class="text-yellow-100 text-xs sm:text-sm lg:text-base">Review and approve credit top-up requests</p>
                </div>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-3">
                <a href="{{ route('admin.wallet.index') }}"
                   class="inline-flex items-center px-3 sm:px-4 py-2 bg-white bg-opacity-20 text-white text-xs sm:text-sm font-medium rounded-lg hover:bg-opacity-30 transition-colors">
                    <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Back to Dashboard</span>
                    <span class="sm:hidden">Back</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6 lg:mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4">
            <!-- Search -->
            <div>
                <label for="search" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Search Users</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text"
                           id="search"
                           class="block w-full pl-10 pr-3 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-sm sm:text-base"
                           placeholder="Search by name, email...">
                </div>
            </div>

            <!-- Amount Range -->
            <div>
                <label for="amount-filter" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Amount Range</label>
                <select id="amount-filter" class="block w-full px-3 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-sm sm:text-base">
                    <option value="">All Amounts</option>
                    <option value="0-100">₱0 - ₱100</option>
                    <option value="100-500">₱100 - ₱500</option>
                    <option value="500-1000">₱500 - ₱1,000</option>
                    <option value="1000+">₱1,000+</option>
                </select>
            </div>

            <!-- Date Filter -->
            <div>
                <label for="date-filter" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Date Range</label>
                <select id="date-filter" class="block w-full px-3 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-sm sm:text-base">
                    <option value="">All Dates</option>
                    <option value="today">Today</option>
                    <option value="yesterday">Yesterday</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
            </div>
        </div>

    <!-- Pending Requests List -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 px-4 sm:px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-2 sm:space-y-0">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-clock text-yellow-600 text-sm"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Pending Credit Requests</h3>
                </div>
                <div class="text-xs sm:text-sm text-gray-600">
                    {{ $pendingTransactions->total() }} total requests
                </div>
            </div>
        </div>

        @if($pendingTransactions->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($pendingTransactions as $transaction)
                    <div class="p-4 sm:p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between space-y-4 lg:space-y-0">
                            <div class="flex items-start space-x-3 sm:space-x-4 flex-1">
                                <!-- User Avatar -->
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-white font-semibold text-sm sm:text-lg">{{ substr($transaction->user->name, 0, 1) }}</span>
                                </div>

                                <!-- Transaction Details -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-2 space-y-1 sm:space-y-0 mb-2">
                                        <h4 class="text-base sm:text-lg font-semibold text-gray-900 truncate">{{ $transaction->user->name }}</h4>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 w-fit">
                                            <i class="fas fa-clock mr-1"></i>
                                            Pending
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-4">
                                        <div>
                                            <p class="text-xs sm:text-sm text-gray-600">
                                                <span class="font-medium">Email:</span>
                                                <span class="truncate block sm:inline">{{ $transaction->user->email }}</span>
                                            </p>
                                            <p class="text-xs sm:text-sm text-gray-600">
                                                <span class="font-medium">Request Date:</span> {{ $transaction->created_at->format('M j, Y g:i A') }}
                                            </p>
                                        </div>
                                        <div>
                                            <p class="text-xs sm:text-sm text-gray-600">
                                                <span class="font-medium">Reference:</span> {{ $transaction->reference_number }}
                                            </p>
                                            <p class="text-xs sm:text-sm text-gray-600">
                                                <span class="font-medium">Type:</span> {{ $transaction->type_label }}
                                            </p>
                                        </div>
                                    </div>

                                    @if($transaction->description)
                                        <div class="bg-gray-50 rounded-lg p-3 mb-4">
                                            <p class="text-xs sm:text-sm text-gray-700">
                                                <span class="font-medium">Description:</span> {{ $transaction->description }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Amount and Actions -->
                            <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end space-y-3 sm:space-y-0 sm:space-x-4 lg:space-x-0 lg:space-y-4 lg:min-w-0 lg:w-48">
                                <div class="text-left sm:text-center lg:text-right">
                                    <div class="text-2xl sm:text-3xl font-bold text-green-600 mb-1">
                                        {{ $transaction->formatted_amount }}
                                    </div>
                                    <div class="text-xs sm:text-sm text-gray-500">{{ $transaction->currency }}</div>
                                </div>

                                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full sm:w-auto">
                                    <button onclick="approveTransaction({{ $transaction->id }})"
                                            class="inline-flex items-center justify-center px-3 sm:px-4 py-2 bg-green-600 text-white text-xs sm:text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                                        <i class="fas fa-check mr-1 sm:mr-2"></i>
                                        Approve
                                    </button>
                                    <button onclick="rejectTransaction({{ $transaction->id }})"
                                            class="inline-flex items-center justify-center px-3 sm:px-4 py-2 bg-red-600 text-white text-xs sm:text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                                        <i class="fas fa-times mr-1 sm:mr-2"></i>
                                        Reject
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($pendingTransactions->hasPages())
                <div class="bg-gray-50 px-4 sm:px-6 py-4 border-t border-gray-200">
                    {{ $pendingTransactions->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-8 sm:py-12">
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6">
                    <i class="fas fa-check-circle text-2xl sm:text-3xl text-green-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">All Caught Up!</h3>
                <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6">There are no pending credit requests at the moment.</p>
                <a href="{{ route('admin.wallet.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors text-sm sm:text-base">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Dashboard
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Approval Modal -->
<div id="approval-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 sm:top-20 mx-auto p-4 sm:p-5 border w-11/12 sm:w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                <i class="fas fa-check text-green-600 text-xl"></i>
            </div>
            <div class="mt-2 px-4 sm:px-7 py-3">
                <h3 class="text-base sm:text-lg font-medium text-gray-900 text-center">Approve Transaction</h3>
                <div class="mt-2 px-2 sm:px-7 py-3">
                    <p class="text-xs sm:text-sm text-gray-500 text-center">Are you sure you want to approve this credit request?</p>
                </div>
            </div>
            <div class="items-center px-3 sm:px-4 py-3">
                <div class="mb-4">
                    <label for="approval-notes" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                    <textarea id="approval-notes"
                              rows="3"
                              class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm"
                              placeholder="Add any notes about this approval..."></textarea>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <button id="confirm-approve"
                            class="w-full bg-green-600 text-white font-medium py-2 px-4 rounded-lg hover:bg-green-700 transition-colors text-sm">
                        Approve
                    </button>
                    <button onclick="closeModal()"
                            class="w-full bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-gray-400 transition-colors text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rejection Modal -->
<div id="rejection-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 sm:top-20 mx-auto p-4 sm:p-5 border w-11/12 sm:w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <i class="fas fa-times text-red-600 text-xl"></i>
            </div>
            <div class="mt-2 px-4 sm:px-7 py-3">
                <h3 class="text-base sm:text-lg font-medium text-gray-900 text-center">Reject Transaction</h3>
                <div class="mt-2 px-2 sm:px-7 py-3">
                    <p class="text-xs sm:text-sm text-gray-500 text-center">Are you sure you want to reject this credit request?</p>
                </div>
            </div>
            <div class="items-center px-3 sm:px-4 py-3">
                <div class="mb-4">
                    <label for="rejection-notes" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Rejection Reason (Required)</label>
                    <textarea id="rejection-notes"
                              rows="3"
                              class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm"
                              placeholder="Please provide a reason for rejection..." required></textarea>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <button id="confirm-reject"
                            class="w-full bg-red-600 text-white font-medium py-2 px-4 rounded-lg hover:bg-red-700 transition-colors text-sm">
                        Reject
                    </button>
                    <button onclick="closeModal()"
                            class="w-full bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-gray-400 transition-colors text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentTransactionId = null;

function approveTransaction(transactionId) {
    currentTransactionId = transactionId;
    document.getElementById('approval-modal').classList.remove('hidden');
    document.getElementById('approval-notes').value = '';
}

function rejectTransaction(transactionId) {
    currentTransactionId = transactionId;
    document.getElementById('rejection-modal').classList.remove('hidden');
    document.getElementById('rejection-notes').value = '';
}

function closeModal() {
    document.getElementById('approval-modal').classList.add('hidden');
    document.getElementById('rejection-modal').classList.add('hidden');
    currentTransactionId = null;
}

document.getElementById('confirm-approve').addEventListener('click', function() {
    if (!currentTransactionId) return;

    const notes = document.getElementById('approval-notes').value;
    const button = this;
    const originalText = button.innerHTML;

    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
    button.disabled = true;

    fetch(`/admin/wallet/transactions/${currentTransactionId}/approve`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            admin_notes: notes
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Transaction approved successfully!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showToast(data.message || 'Failed to approve transaction', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        button.innerHTML = originalText;
        button.disabled = false;
        closeModal();
    });
});

document.getElementById('confirm-reject').addEventListener('click', function() {
    if (!currentTransactionId) return;

    const notes = document.getElementById('rejection-notes').value;
    if (!notes.trim()) {
        showToast('Please provide a rejection reason', 'error');
        return;
    }

    const button = this;
    const originalText = button.innerHTML;

    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
    button.disabled = true;

    fetch(`/admin/wallet/transactions/${currentTransactionId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            admin_notes: notes
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Transaction rejected successfully!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showToast(data.message || 'Failed to reject transaction', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        button.innerHTML = originalText;
        button.disabled = false;
        closeModal();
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

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('bg-opacity-50')) {
        closeModal();
    }
});
</script>
@endsection
