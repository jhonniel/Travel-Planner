@extends('layouts.travel-planner')

@section('title', 'Admin Transaction Details')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="{{ $transaction->type_icon }} text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">Transaction Details</h1>
                        <p class="text-blue-100 text-sm sm:text-base">Reference: {{ $transaction->reference_number }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.wallet.history') }}"
                       class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white text-sm font-medium rounded-lg hover:bg-opacity-30 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to History
                    </a>
                </div>
            </div>
        </div>

        <!-- Transaction Details Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
            <!-- Transaction Header -->
            <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center
                            @if($transaction->type === 'topup') bg-green-100 text-green-600
                            @elseif($transaction->type === 'expense') bg-red-100 text-red-600
                            @elseif($transaction->type === 'refund') bg-blue-100 text-blue-600
                            @elseif($transaction->type === 'bonus') bg-purple-100 text-purple-600
                            @elseif($transaction->type === 'penalty') bg-orange-100 text-orange-600
                            @else bg-gray-100 text-gray-600 @endif">
                            <i class="{{ $transaction->type_icon }} text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $transaction->type_label }}</h2>
                            <p class="text-gray-600">{{ $transaction->created_at->format('l, F j, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold
                            @if($transaction->type === 'topup') text-green-600
                            @elseif($transaction->type === 'expense') text-red-600
                            @else text-gray-600 @endif">
                            {{ $transaction->formatted_amount }}
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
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
                </div>
            </div>

            <!-- Transaction Information -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Basic Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Transaction Information</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Reference Number</span>
                                    <span class="text-sm text-gray-900 font-mono">{{ $transaction->reference_number }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Type</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->type_label }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Amount</span>
                                    <span class="text-sm text-gray-900 font-semibold">{{ $transaction->formatted_amount }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Currency</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->currency }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Status</span>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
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
                            </div>
                        </div>

                        <!-- User Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">User Information</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Name</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->user->name }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Email</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->user->email }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Role</span>
                                    <span class="text-sm text-gray-900">{{ ucfirst($transaction->user->role) }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Member Since</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->user->created_at->format('M j, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        @if($transaction->description)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Description</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-gray-700">{{ $transaction->description }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Timestamps -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Timeline</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Created</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->created_at->format('M j, Y g:i A') }}</span>
                                </div>
                                @if($transaction->updated_at && $transaction->updated_at != $transaction->created_at)
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Last Updated</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->updated_at->format('M j, Y g:i A') }}</span>
                                </div>
                                @endif
                                @if($transaction->approved_at)
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Approved At</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->approved_at->format('M j, Y g:i A') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Approval Information -->
                        @if($transaction->approved_by)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Approval Information</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Approved By</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->approver->name }}</span>
                                </div>
                                @if($transaction->approved_at)
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Approved At</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->approved_at->format('M j, Y g:i A') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Wallet Information -->
                        @if($transaction->wallet)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Wallet Information</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Current Balance</span>
                                    <span class="text-sm text-gray-900 font-semibold">{{ $transaction->wallet->formatted_balance }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Wallet Status</span>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        {{ $transaction->wallet->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        <i class="fas {{ $transaction->wallet->is_active ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                        {{ $transaction->wallet->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                @if($transaction->wallet->last_activity_at)
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-sm font-medium text-gray-600">Last Activity</span>
                                    <span class="text-sm text-gray-900">{{ $transaction->wallet->last_activity_at->format('M j, Y g:i A') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Admin Notes -->
                @if($transaction->admin_notes)
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Admin Notes</h3>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <i class="fas fa-sticky-note text-yellow-600 mt-0.5 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-yellow-800 mb-1">Administrator Comment</p>
                                <p class="text-sm text-yellow-700">{{ $transaction->admin_notes }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Metadata -->
                @if($transaction->metadata && count($transaction->metadata) > 0)
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Additional Information</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($transaction->metadata, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4">
            <a href="{{ route('admin.wallet.history') }}"
               class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 bg-white rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to History
            </a>
            <a href="{{ route('admin.wallet.index') }}"
               class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-wallet mr-2"></i>
                Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
