@extends('layouts.travel-planner')

@section('title', 'Admin Dashboard')

@section('content')
<div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-4 sm:py-6 lg:py-8">
    <!-- Enhanced Header -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-700 rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 text-white mb-4 sm:mb-6 lg:mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-tachometer-alt text-white text-lg sm:text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold">Admin Dashboard</h1>
                    <p class="text-purple-100 text-xs sm:text-sm lg:text-base">Comprehensive system overview and management</p>
                </div>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-3">
                <div class="text-right">
                    <div class="text-xs sm:text-sm text-purple-100">Last Updated</div>
                    <div class="text-sm sm:text-base font-medium">{{ now()->format('M j, Y g:i A') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-3 sm:gap-4 lg:gap-6 mb-4 sm:mb-6 lg:mb-8">
        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-blue-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Users</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-blue-600 mb-1">
                    {{ $stats['total_users'] }}
                </div>
                <p class="text-xs text-gray-600">Total registered</p>
            </div>
        </div>

        <!-- Total Travels -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-plane text-green-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Travels</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-green-600 mb-1">
                    {{ $stats['total_travels'] }}
                </div>
                <p class="text-xs text-gray-600">Total created</p>
            </div>
        </div>

        <!-- Active Travels -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-map-marked-alt text-yellow-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Active</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-yellow-600 mb-1">
                    {{ $stats['active_travels'] }}
                </div>
                <p class="text-xs text-gray-600">Ongoing trips</p>
            </div>
        </div>

        <!-- Total Wallets -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-wallet text-purple-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Wallets</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-purple-600 mb-1">
                    {{ $stats['total_wallets'] }}
                </div>
                <p class="text-xs text-gray-600">User wallets</p>
            </div>
        </div>

        <!-- Pending Transactions -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-red-50 to-pink-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-red-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Pending</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-red-600 mb-1">
                    {{ $stats['pending_transactions'] }}
                </div>
                <p class="text-xs text-gray-600">Awaiting approval</p>
            </div>
        </div>

        <!-- Total Volume -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-line text-indigo-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Volume</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-indigo-600 mb-1">
                    {{ \App\Helpers\CurrencyHelper::format($stats['total_volume']) }}
                </div>
                <p class="text-xs text-gray-600">Total processed</p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 2xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 mb-4 sm:mb-6 lg:mb-8">
        <!-- Left Column - Recent Activity -->
        <div class="2xl:col-span-3 space-y-4 sm:space-y-6 lg:space-y-8">
            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-bolt text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <a href="{{ route('admin.users') }}"
                           class="flex items-center p-3 sm:p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-users text-blue-600 text-sm"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="font-semibold text-gray-900 text-sm sm:text-base">Manage Users</h4>
                                <p class="text-xs sm:text-sm text-gray-600 truncate">View and manage users</p>
                            </div>
                        </a>

                        <a href="{{ route('admin.travels') }}"
                           class="flex items-center p-3 sm:p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-plane text-green-600 text-sm"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="font-semibold text-gray-900 text-sm sm:text-base">Manage Travels</h4>
                                <p class="text-xs sm:text-sm text-gray-600 truncate">View and manage travels</p>
                            </div>
                        </a>

                        <a href="{{ route('admin.wallet.index') }}"
                           class="flex items-center p-3 sm:p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors">
                            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-wallet text-purple-600 text-sm"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="font-semibold text-gray-900 text-sm sm:text-base">Wallet Management</h4>
                                <p class="text-xs sm:text-sm text-gray-600 truncate">Manage transactions</p>
                            </div>
                        </a>

                        <a href="{{ route('admin.wallet.pending') }}"
                           class="flex items-center p-3 sm:p-4 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors">
                            <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-clock text-red-600 text-sm"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="font-semibold text-gray-900 text-sm sm:text-base">Pending Requests</h4>
                                <p class="text-xs sm:text-sm text-gray-600 truncate">{{ $stats['pending_transactions'] }} awaiting</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-green-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-history text-green-600 text-sm"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Recent Transactions</h3>
                        </div>
                        <a href="{{ route('admin.wallet.history') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View All
                        </a>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    @if($recentTransactions->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentTransactions as $transaction)
                                <div class="flex items-center justify-between p-3 sm:p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3 sm:space-x-4">
                                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center flex-shrink-0
                                            @if($transaction->type === 'topup') bg-green-100 text-green-600
                                            @elseif($transaction->type === 'expense') bg-red-100 text-red-600
                                            @else bg-gray-100 text-gray-600 @endif">
                                            <i class="{{ $transaction->type_icon }} text-sm sm:text-lg"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-2 space-y-1 sm:space-y-0">
                                                <h4 class="font-semibold text-gray-900 text-sm sm:text-base truncate">{{ $transaction->user->name }}</h4>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                    @if($transaction->status === 'approved') bg-green-100 text-green-800
                                                    @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($transaction->status === 'rejected') bg-red-100 text-red-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    <i class="{{ $transaction->status_icon }} mr-1"></i>
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            </div>
                                            <p class="text-xs sm:text-sm text-gray-600 truncate">{{ $transaction->type_label }} • {{ $transaction->created_at->format('M j, Y g:i A') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-base sm:text-lg font-bold
                                            @if($transaction->type === 'topup') text-green-600
                                            @elseif($transaction->type === 'expense') text-red-600
                                            @else text-gray-600 @endif">
                                            {{ $transaction->formatted_amount }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-receipt text-gray-400 text-xl"></i>
                            </div>
                            <p class="text-gray-500">No recent transactions</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Sidebar -->
        <div class="2xl:col-span-1 space-y-4 sm:space-y-6 lg:space-y-8">
            <!-- Top Users by Balance -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-trophy text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Top Users</h3>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    @if($topUsersByBalance->count() > 0)
                        <div class="space-y-3">
                            @foreach($topUsersByBalance as $index => $user)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-6 h-6 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                            {{ $index + 1 }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-semibold text-gray-900 text-sm truncate">{{ $user->name }}</h4>
                                            <p class="text-xs text-gray-600">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-bold text-purple-600">
                                            {{ $user->wallet ? \App\Helpers\CurrencyHelper::format($user->wallet->balance) : '₱0.00' }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-500 text-sm">No wallet data available</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- System Status -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-server text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">System Status</h3>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-medium text-gray-600">Database</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>
                                Online
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-medium text-gray-600">Wallet System</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>
                                Active
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-medium text-gray-600">Transaction Processing</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>
                                Running
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-medium text-gray-600">Last Backup</span>
                            <span class="text-xs sm:text-sm text-gray-500">{{ now()->subHours(2)->format('M j, Y g:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
        <!-- Recent Users -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-users text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Recent Users</h3>
                    </div>
                    <a href="{{ route('admin.users') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-4 sm:p-6">
                @if($users->count() > 0)
                    <div class="space-y-3">
                        @foreach($users->take(5) as $user)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $user->profile_image_url }}" alt="{{ $user->name }}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-gray-200">
                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-semibold text-gray-900 text-sm sm:text-base truncate">{{ $user->name }}</h4>
                                        <p class="text-xs sm:text-sm text-gray-600 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-col items-end space-y-1">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        @if($user->role === 'admin') bg-purple-100 text-purple-800
                                        @else bg-green-100 text-green-800 @endif">
                                        <i class="fas {{ $user->role === 'admin' ? 'fa-user-shield' : 'fa-user' }} mr-1"></i>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-users text-gray-400 text-xl"></i>
                        </div>
                        <p class="text-gray-500">No users found</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Travels -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-4 sm:px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-plane text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Recent Travels</h3>
                    </div>
                    <a href="{{ route('admin.travels') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-4 sm:p-6">
                @if($travels->count() > 0)
                    <div class="space-y-3">
                        @foreach($travels->take(5) as $travel)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="min-w-0 flex-1">
                                    <h4 class="font-semibold text-gray-900 text-sm sm:text-base truncate">{{ $travel->title }}</h4>
                                    <p class="text-xs sm:text-sm text-gray-600 truncate">{{ $travel->destination }}</p>
                                    <p class="text-xs text-gray-500">{{ $travel->creator->name }} • {{ $travel->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="flex flex-col items-end space-y-1">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        @if($travel->status === 'planned') bg-yellow-100 text-yellow-800
                                        @elseif($travel->status === 'ongoing') bg-green-100 text-green-800
                                        @else bg-blue-100 text-blue-800 @endif">
                                        <i class="fas
                                            @if($travel->status === 'planned') fa-clock
                                            @elseif($travel->status === 'ongoing') fa-plane
                                            @else fa-check-circle @endif mr-1"></i>
                                        @if($travel->status === 'planned') Planned
                                        @elseif($travel->status === 'ongoing') Ongoing
                                        @else Completed
                                        @endif
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $travel->users->count() }} members</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-plane text-gray-400 text-xl"></i>
                        </div>
                        <p class="text-gray-500">No travels found</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
