@extends('layouts.travel-planner')

@section('title', 'Lending & Borrowing')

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
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">Lending & Borrowing</h1>
                        <p class="text-green-100 text-lg sm:text-xl">Track your lent amounts and debts with friends and family</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('lending.create') }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-plus mr-2"></i>
                        Record New Lent
                    </a>
                    <div class="flex items-center text-white text-sm">
                        <i class="fas fa-info-circle mr-2 text-green-200"></i>
                        <span>Manage your personal lending</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Professional Content Container -->
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 mt-8 relative z-10">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Lent -->
            <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Lent</p>
                        <p class="text-2xl font-bold text-green-600">{{ \App\Helpers\CurrencyHelper::format($totalLent) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-arrow-up text-green-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Total Borrowed -->
            <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Borrowed</p>
                        <p class="text-2xl font-bold text-blue-600">{{ \App\Helpers\CurrencyHelper::format($totalBorrowed) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-arrow-down text-blue-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Total Debt -->
            <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Debt</p>
                        <p class="text-2xl font-bold text-red-600">{{ \App\Helpers\CurrencyHelper::format($totalDebt) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Total to Receive -->
            <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">To Receive</p>
                        <p class="text-2xl font-bold text-purple-600">{{ \App\Helpers\CurrencyHelper::format($totalToReceive) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hand-holding-usd text-purple-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overdue Lents Alert -->
        @if($overdueLents->count() > 0)
        <div class="bg-red-50 border border-red-200 rounded-2xl p-6 mb-8">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-red-800">Overdue Lents</h3>
                    <p class="text-red-600">You have {{ $overdueLents->count() }} overdue lent amount(s) that need attention.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Tabs -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <!-- Tab Navigation -->
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    <button onclick="showTab('lent')" id="lent-tab" class="tab-button active py-4 px-1 border-b-2 border-green-500 font-medium text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-2"></i>
                        Money I Lent ({{ $lentsLent->count() }})
                    </button>
                    <button onclick="showTab('borrowed')" id="borrowed-tab" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        <i class="fas fa-arrow-down mr-2"></i>
                        Money I Borrowed ({{ $lentsBorrowed->count() }})
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                <!-- Lents Lent Tab -->
                <div id="lent-content" class="tab-content">
                    @if($lentsLent->count() > 0)
                        <div class="space-y-4">
                            @foreach($lentsLent as $lent)
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-all duration-200">
                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                                <i class="fas fa-user text-green-600"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900">Lent to {{ $lent->borrower->name }}</h3>
                                                <p class="text-gray-600">{{ $lent->description ?: 'No description provided' }}</p>
                                                @if($lent->has_pending_payment)
                                                    <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                                        <div class="flex items-center space-x-2">
                                                            <i class="fas fa-clock text-yellow-600"></i>
                                                            <span class="text-sm font-medium text-yellow-800">Payment Pending Confirmation</span>
                                                        </div>
                                                        <p class="text-sm text-yellow-700 mt-1">
                                                            {{ $lent->borrower->name }} recorded a payment of {{ $lent->formatted_pending_payment_amount }}
                                                            @if($lent->pending_payment_notes)
                                                                - {{ $lent->pending_payment_notes }}
                                                            @endif
                                                        </p>
                                                        <p class="text-xs text-yellow-600 mt-1">
                                                            Recorded on {{ $lent->pending_payment_date->format('M j, Y g:i A') }}
                                                        </p>
                                                        <div class="flex space-x-2 mt-3">
                                                            <form method="POST" action="{{ route('lending.confirm-payment', $lent) }}" class="inline">
                                                                @csrf
                                                                <button type="submit"
                                                                        class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 text-xs font-medium rounded-lg hover:bg-green-200 transition-colors">
                                                                    <i class="fas fa-check mr-1"></i>Confirm Payment
                                                                </button>
                                                            </form>
                                                            <form method="POST" action="{{ route('lending.reject-payment', $lent) }}" class="inline">
                                                                @csrf
                                                                <button type="submit"
                                                                        class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 text-xs font-medium rounded-lg hover:bg-red-200 transition-colors"
                                                                        onclick="return confirm('Are you sure you want to reject this payment?')">
                                                                    <i class="fas fa-times mr-1"></i>Reject Payment
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                                    <span><i class="fas fa-calendar mr-1"></i>{{ $lent->loan_date->format('M d, Y') }}</span>
                                                    @if($lent->due_date)
                                                    <span><i class="fas fa-clock mr-1"></i>Due: {{ $lent->due_date->format('M d, Y') }}</span>
                                                    @endif
                                                    @if($lent->purpose)
                                                    <span><i class="fas fa-tag mr-1"></i>{{ ucfirst($lent->purpose) }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col lg:flex-row items-start lg:items-center space-y-3 lg:space-y-0 lg:space-x-4">
                                        <div class="text-right">
                                            <p class="text-2xl font-bold text-green-600">{{ $lent->formatted_amount }}</p>
                                            <p class="text-sm text-gray-500">Remaining: {{ $lent->formatted_remaining_amount }}</p>
                                            <div class="w-32 bg-gray-200 rounded-full h-2 mt-2">
                                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $lent->progress_percentage }}%"></div>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="{{ route('lending.show', $lent) }}"
                                               class="inline-flex items-center px-3 py-2 bg-blue-100 text-blue-700 text-sm font-medium rounded-lg hover:bg-blue-200 transition-colors">
                                                <i class="fas fa-eye mr-1"></i>View
                                            </a>
                                            <a href="{{ route('lending.edit', $lent) }}"
                                               class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-hand-holding-usd text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No lent amounts recorded yet</h3>
                            <p class="text-gray-500 mb-6">Start tracking your lending by recording your first lent amount.</p>
                            <a href="{{ route('lending.create') }}"
                               class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-medium rounded-xl hover:bg-green-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Record New Lent
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Lents Borrowed Tab -->
                <div id="borrowed-content" class="tab-content hidden">
                    @if($lentsBorrowed->count() > 0)
                        <div class="space-y-4">
                            @foreach($lentsBorrowed as $lent)
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-all duration-200 {{ $lent->is_overdue ? 'border-red-300 bg-red-50' : '' }}">
                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-12 h-12 {{ $lent->is_overdue ? 'bg-red-100' : 'bg-blue-100' }} rounded-xl flex items-center justify-center">
                                                <i class="fas fa-user {{ $lent->is_overdue ? 'text-red-600' : 'text-blue-600' }}"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900">Borrowed from {{ $lent->lender->name }}</h3>
                                                <p class="text-gray-600">{{ $lent->description ?: 'No description provided' }}</p>
                                                @if($lent->has_pending_payment)
                                                    <div class="mt-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                                        <div class="flex items-center space-x-2">
                                                            <i class="fas fa-clock text-blue-600"></i>
                                                            <span class="text-sm font-medium text-blue-800">Payment Awaiting Confirmation</span>
                                                        </div>
                                                        <p class="text-sm text-blue-700 mt-1">
                                                            You recorded a payment of {{ $lent->formatted_pending_payment_amount }}
                                                            @if($lent->pending_payment_notes)
                                                                - {{ $lent->pending_payment_notes }}
                                                            @endif
                                                        </p>
                                                        <p class="text-xs text-blue-600 mt-1">
                                                            Waiting for {{ $lent->lender->name }} to confirm your payment
                                                        </p>
                                                    </div>
                                                @endif
                                                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                                    <span><i class="fas fa-calendar mr-1"></i>{{ $lent->loan_date->format('M d, Y') }}</span>
                                                    @if($lent->due_date)
                                                    <span class="{{ $lent->is_overdue ? 'text-red-600 font-medium' : '' }}">
                                                        <i class="fas fa-clock mr-1"></i>Due: {{ $lent->due_date->format('M d, Y') }}
                                                        @if($lent->is_overdue) (Overdue) @endif
                                                    </span>
                                                    @endif
                                                    @if($lent->purpose)
                                                    <span><i class="fas fa-tag mr-1"></i>{{ ucfirst($lent->purpose) }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col lg:flex-row items-start lg:items-center space-y-3 lg:space-y-0 lg:space-x-4">
                                        <div class="text-right">
                                            <p class="text-2xl font-bold {{ $lent->is_overdue ? 'text-red-600' : 'text-blue-600' }}">{{ $lent->formatted_amount }}</p>
                                            <p class="text-sm text-gray-500">Remaining: {{ $lent->formatted_remaining_amount }}</p>
                                            <div class="w-32 bg-gray-200 rounded-full h-2 mt-2">
                                                <div class="{{ $lent->is_overdue ? 'bg-red-500' : 'bg-blue-500' }} h-2 rounded-full" style="width: {{ $lent->progress_percentage }}%"></div>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="{{ route('lending.show', $lent) }}"
                                               class="inline-flex items-center px-3 py-2 bg-blue-100 text-blue-700 text-sm font-medium rounded-lg hover:bg-blue-200 transition-colors">
                                                <i class="fas fa-eye mr-1"></i>View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-credit-card text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No borrowed money recorded</h3>
                            <p class="text-gray-500">You haven't borrowed any money yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });

    // Remove active class from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active', 'border-green-500', 'text-green-600');
        button.classList.add('border-transparent', 'text-gray-500');
    });

    // Show selected tab content
    document.getElementById(tabName + '-content').classList.remove('hidden');

    // Add active class to selected tab
    const activeTab = document.getElementById(tabName + '-tab');
    activeTab.classList.add('active', 'border-green-500', 'text-green-600');
    activeTab.classList.remove('border-transparent', 'text-gray-500');
}
</script>
@endsection
