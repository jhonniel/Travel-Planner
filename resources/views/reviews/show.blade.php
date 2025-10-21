@extends('layouts.travel-planner')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-green-500 via-teal-500 to-blue-500 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-star text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">Your Review</h1>
                        <p class="text-green-100 text-lg sm:text-xl">Thank you for sharing your feedback</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Dashboard
                    </a>
                    @if($review->can_review_again)
                        <a href="{{ route('reviews.edit') }}"
                           class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                            <i class="fas fa-edit mr-2"></i>
                            Edit Review
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Professional Content Container -->
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 mt-8 relative z-10">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <!-- Review Header -->
            <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-4 sm:px-6 lg:px-8 py-6 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-500 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-star text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Your Review Details</h2>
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
                                Pending Approval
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
            <div class="p-4 sm:p-6 lg:p-8 xl:p-12">
                <div class="space-y-8">
                    <!-- Rating Display -->
                    <div class="text-center">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Rating</h3>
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
                                <i class="fas fa-comment text-blue-600 mr-2"></i>Your Comments
                            </h3>
                            <p class="text-gray-700 leading-relaxed">{{ $review->comment }}</p>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-xl p-6 text-center">
                            <i class="fas fa-comment-slash text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-500">No comments provided</p>
                        </div>
                    @endif

                    <!-- Review Status Information -->
                    <div class="bg-blue-50 rounded-xl p-6">
                        <h4 class="text-lg font-semibold text-blue-900 mb-3">
                            <i class="fas fa-info-circle mr-2"></i>Review Status
                        </h4>
                        <div class="space-y-2 text-sm text-blue-800">
                            @if($review->is_approved)
                                <p class="flex items-center">
                                    <i class="fas fa-check-circle mr-2 text-green-600"></i>
                                    Your review has been approved and is visible to other users
                                </p>
                            @else
                                <p class="flex items-center">
                                    <i class="fas fa-clock mr-2 text-yellow-600"></i>
                                    Your review is pending admin approval
                                </p>
                            @endif

                            @if($review->is_featured)
                                <p class="flex items-center">
                                    <i class="fas fa-star mr-2 text-purple-600"></i>
                                    Your review has been featured and appears prominently
                                </p>
                            @endif

                            @if($review->can_review_again)
                                <p class="flex items-center">
                                    <i class="fas fa-edit mr-2 text-blue-600"></i>
                                    You can edit your review by clicking the "Edit Review" button above
                                </p>
                            @else
                                <p class="flex items-center">
                                    <i class="fas fa-lock mr-2 text-gray-600"></i>
                                    You cannot edit your review unless admin allows it. The "Reviews" link has been hidden from your navigation.
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                        @if($review->can_review_again)
                            <a href="{{ route('reviews.edit') }}"
                               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-all duration-200">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Review
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
