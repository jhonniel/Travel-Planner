@extends('layouts.travel-planner')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-purple-500 via-pink-500 to-red-500 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-star text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">User Reviews</h1>
                        <p class="text-purple-100 text-lg sm:text-xl">See what our users say about our system</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Dashboard
                    </a>
                    @if(auth()->check() && \App\Models\Review::canUserReview(auth()->id()))
                        <a href="{{ route('reviews.create') }}"
                           class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                            <i class="fas fa-plus mr-2"></i>
                            Write Review
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Professional Content Container -->
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 mt-8 relative z-10">
        <!-- Statistics Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Average Rating -->
            <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-star text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ number_format($averageRating, 1) }}/5</h3>
                        <p class="text-gray-600 text-sm">Average Rating</p>
                    </div>
                </div>
            </div>

            <!-- Total Reviews -->
            <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-comments text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $totalReviews }}</h3>
                        <p class="text-gray-600 text-sm">Total Reviews</p>
                    </div>
                </div>
            </div>

            <!-- Rating Distribution -->
            <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-chart-bar text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $ratingDistribution[5] ?? 0 }}</h3>
                        <p class="text-gray-600 text-sm">5-Star Reviews</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rating Distribution Chart -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-900 mb-6">
                <i class="fas fa-chart-pie text-purple-600 mr-2"></i>Rating Distribution
            </h3>
            <div class="space-y-3">
                @for($i = 5; $i >= 1; $i--)
                    @php
                        $count = $ratingDistribution[$i] ?? 0;
                        $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                    @endphp
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-1 w-16">
                            <span class="text-sm font-medium text-gray-700">{{ $i }}</span>
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                        </div>
                        <div class="flex-1 bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-yellow-400 to-orange-500 h-3 rounded-full transition-all duration-500"
                                 style="width: {{ $percentage }}%"></div>
                        </div>
                        <div class="w-12 text-right">
                            <span class="text-sm font-medium text-gray-700">{{ $count }}</span>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Reviews List -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-list text-purple-600 mr-2"></i>All Reviews
                </h3>
            </div>

            @if($reviews->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($reviews as $review)
                        <div class="p-6 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex flex-col lg:flex-row lg:items-start space-y-4 lg:space-y-0 lg:space-x-6">
                                <!-- User Info -->
                                <div class="flex items-center space-x-4 lg:w-64">
                                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center shadow-lg">
                                        <span class="text-white font-bold text-lg">
                                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900">{{ $review->user->name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $review->created_at->format('M d, Y') }}</p>
                                    </div>
                                </div>

                                <!-- Review Content -->
                                <div class="flex-1">
                                    <!-- Rating -->
                                    <div class="flex items-center space-x-1 mb-3">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="fas fa-star text-yellow-400"></i>
                                            @else
                                                <i class="far fa-star text-gray-300"></i>
                                            @endif
                                        @endfor
                                        <span class="ml-2 text-sm font-medium text-gray-700">
                                            @switch($review->rating)
                                                @case(1) Poor @break
                                                @case(2) Fair @break
                                                @case(3) Good @break
                                                @case(4) Very Good @break
                                                @case(5) Excellent @break
                                            @endswitch
                                        </span>
                                        @if($review->is_featured)
                                            <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                <i class="fas fa-star mr-1"></i>
                                                Featured
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Comment -->
                                    @if($review->comment)
                                        <p class="text-gray-700 leading-relaxed">{{ $review->comment }}</p>
                                    @else
                                        <p class="text-gray-500 italic">No comment provided</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $reviews->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <i class="fas fa-star text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Reviews Yet</h3>
                    <p class="text-gray-600 mb-6">Be the first to share your experience!</p>
                    @if(auth()->check() && \App\Models\Review::canUserReview(auth()->id()))
                        <a href="{{ route('reviews.create') }}"
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-semibold rounded-xl hover:from-purple-600 hover:to-pink-600 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-plus mr-2"></i>
                            Write First Review
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
