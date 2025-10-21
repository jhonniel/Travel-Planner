@extends('layouts.travel-planner')

@section('title', 'User Wallets')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Enhanced Header -->
        <div class="bg-gradient-to-r from-green-600 to-emerald-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">User Wallets</h1>
                        <p class="text-green-100 text-sm sm:text-base">Manage user wallet accounts and balances</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.wallet.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white text-sm font-medium rounded-lg hover:bg-opacity-30 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Users</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                               id="search"
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               placeholder="Search by name, email...">
                    </div>
                </div>

                <!-- Balance Range -->
                <div>
                    <label for="balance-filter" class="block text-sm font-medium text-gray-700 mb-2">Balance Range</label>
                    <select id="balance-filter" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="">All Balances</option>
                        <option value="0">₱0</option>
                        <option value="1-100">₱1 - ₱100</option>
                        <option value="100-1000">₱100 - ₱1,000</option>
                        <option value="1000+">₱1,000+</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status-filter" class="block text-sm font-medium text-gray-700 mb-2">Wallet Status</label>
                    <select id="status-filter" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Users List -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-gray-50 to-green-50 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">All User Wallets</h3>
                    <div class="text-sm text-gray-600">
                        {{ $users->total() }} total users
                    </div>
                </div>
            </div>

            @if($users->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($users as $user)
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <!-- User Avatar -->
                                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                        <span class="text-white font-semibold text-lg">{{ substr($user->name, 0, 1) }}</span>
                                    </div>

                                    <!-- User Details -->
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <h4 class="text-lg font-semibold text-gray-900">{{ $user->name }}</h4>
                                            @if($user->wallet && $user->wallet->is_active)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <i class="fas fa-check-circle mr-1"></i>
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    <i class="fas fa-times-circle mr-1"></i>
                                                    Inactive
                                                </span>
                                            @endif
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                            <div>
                                                <p class="text-sm text-gray-600">
                                                    <span class="font-medium">Email:</span> {{ $user->email }}
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <span class="font-medium">Role:</span> {{ ucfirst($user->role) }}
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600">
                                                    <span class="font-medium">Joined:</span> {{ $user->created_at->format('M j, Y') }}
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    <span class="font-medium">Last Activity:</span>
                                                    @if($user->wallet && $user->wallet->last_activity_at)
                                                        {{ $user->wallet->last_activity_at->format('M j, Y g:i A') }}
                                                    @else
                                                        Never
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Wallet Stats -->
                                        @if($user->wallet)
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                                <div class="bg-gray-50 rounded-lg p-3">
                                                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Transactions</p>
                                                    <p class="text-lg font-semibold text-gray-900">{{ $user->wallet->transactions()->count() }}</p>
                                                </div>
                                                <div class="bg-gray-50 rounded-lg p-3">
                                                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Successful</p>
                                                    <p class="text-lg font-semibold text-green-600">{{ $user->wallet->transactions()->where('status', 'approved')->count() }}</p>
                                                </div>
                                                <div class="bg-gray-50 rounded-lg p-3">
                                                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Failed</p>
                                                    <p class="text-lg font-semibold text-red-600">{{ $user->wallet->transactions()->where('status', 'rejected')->count() }}</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Balance and Actions -->
                                <div class="flex flex-col items-end space-y-4">
                                    <div class="text-right">
                                        <div class="text-3xl font-bold text-green-600 mb-1">
                                            {{ $user->wallet ? $user->wallet->formatted_balance : '₱0.00' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $user->wallet ? $user->wallet->currency : 'PHP' }}
                                        </div>
                                    </div>

                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.wallet.transaction.show', $user->wallet->transactions()->latest()->first()->id ?? 0) }}"
                                           class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                            <i class="fas fa-eye mr-1"></i>
                                            View
                                        </a>
                                        @if($user->wallet)
                                            <button onclick="toggleWalletStatus({{ $user->wallet->id }}, {{ $user->wallet->is_active ? 'false' : 'true' }})"
                                                    class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors
                                                    {{ $user->wallet->is_active ? 'text-red-600 bg-red-50 hover:bg-red-100' : 'text-green-600 bg-green-50 hover:bg-green-100' }}">
                                                <i class="fas {{ $user->wallet->is_active ? 'fa-pause' : 'fa-play' }} mr-1"></i>
                                                {{ $user->wallet->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($users->hasPages())
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                        {{ $users->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">No Users Found</h3>
                    <p class="text-gray-600 mb-6">There are no users in the system yet.</p>
                    <a href="{{ route('admin.wallet.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Dashboard
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleWalletStatus(walletId, newStatus) {
    const action = newStatus === 'true' ? 'activate' : 'deactivate';
    const confirmMessage = `Are you sure you want to ${action} this wallet?`;

    if (!confirm(confirmMessage)) {
        return;
    }

    fetch(`/admin/wallet/wallets/${walletId}/toggle-status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            is_active: newStatus === 'true'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(`Wallet ${action}d successfully!`, 'success');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showToast(data.message || `Failed to ${action} wallet`, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred. Please try again.', 'error');
    });
}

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

// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const balanceFilter = document.getElementById('balance-filter');
    const statusFilter = document.getElementById('status-filter');

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedBalance = balanceFilter.value;
        const selectedStatus = statusFilter.value;

        // This is a basic client-side filter
        // For better performance, implement server-side filtering
        const users = document.querySelectorAll('.user-item');

        users.forEach(user => {
            const text = user.textContent.toLowerCase();
            const balance = user.dataset.balance;
            const status = user.dataset.status;

            const matchesSearch = !searchTerm || text.includes(searchTerm);
            const matchesBalance = !selectedBalance || checkBalanceRange(balance, selectedBalance);
            const matchesStatus = !selectedStatus || status === selectedStatus;

            if (matchesSearch && matchesBalance && matchesStatus) {
                user.style.display = 'block';
            } else {
                user.style.display = 'none';
            }
        });
    }

    function checkBalanceRange(balance, range) {
        const amount = parseFloat(balance) || 0;
        switch(range) {
            case '0': return amount === 0;
            case '1-100': return amount >= 1 && amount <= 100;
            case '100-1000': return amount >= 100 && amount <= 1000;
            case '1000+': return amount >= 1000;
            default: return true;
        }
    }

    // Add event listeners
    searchInput.addEventListener('input', applyFilters);
    balanceFilter.addEventListener('change', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
});
</script>
@endsection
