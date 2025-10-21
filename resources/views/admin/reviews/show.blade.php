@extends('layouts.travel-planner')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-star text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">Review Details</h1>
                        <p class="text-indigo-100 text-lg sm:text-xl">View and manage this review</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('admin.reviews.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Reviews
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Professional Content Container -->
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 mt-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Review Details -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <!-- Review Header -->
                    <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-6 py-6 border-b border-gray-200">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-star text-white text-lg"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">Review Information</h2>
                                    <p class="text-gray-600 text-sm">Submitted on {{ $review->created_at->format('F d, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                @if($review->is_approved)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Approved
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>
                                        Pending
                                    </span>
                                @endif

                                @if($review->is_featured)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        <i class="fas fa-star mr-1"></i>
                                        Featured
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Review Content -->
                    <div class="p-6">
                        <div class="space-y-6">
                            <!-- Rating Display -->
                            <div class="text-center">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Rating</h3>
                                <div class="flex justify-center space-x-1 mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="fas fa-star text-4xl text-yellow-400"></i>
                                        @else
                                            <i class="far fa-star text-4xl text-gray-300"></i>
                                        @endif
                                    @endfor
                                </div>
                                <p class="text-lg font-medium text-gray-700">
                                    @switch($review->rating)
                                        @case(1) Poor @break
                                        @case(2) Fair @break
                                        @case(3) Good @break
                                        @case(4) Very Good @break
                                        @case(5) Excellent @break
                                    @endswitch
                                    ({{ $review->rating }}/5 stars)
                                </p>
                            </div>

                            <!-- Comment Display -->
                            @if($review->comment)
                                <div class="bg-gray-50 rounded-xl p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                                        <i class="fas fa-comment text-blue-600 mr-2"></i>User Comment
                                    </h3>
                                    <p class="text-gray-700 leading-relaxed">{{ $review->comment }}</p>
                                </div>
                            @else
                                <div class="bg-gray-50 rounded-xl p-6 text-center">
                                    <i class="fas fa-comment-slash text-4xl text-gray-400 mb-3"></i>
                                    <p class="text-gray-500">No comment provided</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Info & Actions -->
            <div class="space-y-6">
                <!-- User Information -->
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-user text-indigo-600 mr-2"></i>User Information
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full flex items-center justify-center shadow-lg">
                                <span class="text-white font-bold text-lg">
                                    {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                </span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $review->user->name }}</h4>
                                <p class="text-sm text-gray-500">{{ $review->user->email }}</p>
                            </div>
                        </div>

                        <div class="space-y-2 text-sm">
                            <p class="flex items-center text-gray-600">
                                <i class="fas fa-calendar mr-2"></i>
                                Member since: {{ $review->user->created_at->format('M d, Y') }}
                            </p>
                            <p class="flex items-center text-gray-600">
                                <i class="fas fa-star mr-2"></i>
                                Total reviews: {{ $review->user->reviews->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Review Actions -->
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-cogs text-indigo-600 mr-2"></i>Review Actions
                    </h3>
                    <div class="space-y-3">
                        <!-- Approve/Disapprove -->
                        @if($review->is_approved)
                            <form method="POST" action="{{ route('admin.reviews.disapprove', $review) }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                                    <i class="fas fa-times-circle mr-2"></i>
                                    Disapprove Review
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Approve Review
                                </button>
                            </form>
                        @endif

                        <!-- Feature/Unfeature -->
                        @if($review->is_featured)
                            <form method="POST" action="{{ route('admin.reviews.unfeature', $review) }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                                    <i class="far fa-star mr-2"></i>
                                    Unfeature Review
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.reviews.feature', $review) }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                                    <i class="fas fa-star mr-2"></i>
                                    Feature Review
                                </button>
                            </form>
                        @endif

                        <!-- Allow Review Again -->
                        @if(!$review->can_review_again)
                            <form method="POST" action="{{ route('admin.reviews.allow-review-again', $review) }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-edit mr-2"></i>
                                    Allow Review Again
                                </button>
                            </form>
                        @else
                            <div class="w-full flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-800 rounded-lg">
                                <i class="fas fa-edit mr-2"></i>
                                Can Review Again
                            </div>
                        @endif

                        <!-- Delete Review -->
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="w-full" onsubmit="return confirm('Are you sure you want to delete this review? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                <i class="fas fa-trash mr-2"></i>
                                Delete Review
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Review Statistics -->
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-chart-bar text-indigo-600 mr-2"></i>Review Statistics
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Created:</span>
                            <span class="font-medium">{{ $review->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium">{{ $review->updated_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="font-medium {{ $review->is_approved ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $review->is_approved ? 'Approved' : 'Pending' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Featured:</span>
                            <span class="font-medium {{ $review->is_featured ? 'text-purple-600' : 'text-gray-600' }}">
                                {{ $review->is_featured ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Can Review Again:</span>
                            <span class="font-medium {{ $review->can_review_again ? 'text-blue-600' : 'text-gray-600' }}">
                                {{ $review->can_review_again ? 'Yes (Reviews link visible)' : 'No (Reviews link hidden)' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
