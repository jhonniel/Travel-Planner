@extends('layouts.travel-planner')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-yellow-500 via-orange-500 to-red-500 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-star text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">Rate Our System</h1>
                        <p class="text-yellow-100 text-lg sm:text-xl">Share your experience and help us improve</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Professional Form Container -->
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 mt-8 relative z-10">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-4 sm:px-6 lg:px-8 py-6 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-star text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Your Review</h2>
                            <p class="text-gray-600 text-sm">Tell us about your experience with our travel planning system</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-4 sm:p-6 lg:p-8 xl:p-12">
                <form method="POST" action="{{ route('reviews.store') }}" class="space-y-8">
                    @csrf

                    <!-- Star Rating Section -->
                    <div class="space-y-6">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-star text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Overall Rating</h3>
                                <p class="text-gray-600 text-sm">How would you rate our system?</p>
                            </div>
                        </div>

                        <div class="flex justify-center">
                            <div class="star-rating" data-rating="0">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-4xl text-gray-300 cursor-pointer hover:text-yellow-400 transition-colors duration-200 mx-1"
                                       data-star="{{ $i }}"></i>
                                @endfor
                            </div>
                        </div>

                        <input type="hidden" name="rating" id="rating" value="0" required>
                        <div class="text-center">
                            <p class="text-sm text-gray-500" id="rating-text">Click on a star to rate</p>
                        </div>

                        @error('rating')
                            <p class="mt-2 text-sm text-red-600 flex items-center justify-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Comment Section -->
                    <div class="space-y-6">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-comment text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Your Comments</h3>
                                <p class="text-gray-600 text-sm">Share your thoughts and suggestions (optional)</p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="comment" class="block text-sm font-semibold text-gray-700">
                                <i class="fas fa-edit text-blue-600 mr-2"></i>Review Comment
                            </label>
                            <textarea id="comment"
                                      name="comment"
                                      rows="6"
                                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-200 resize-none text-sm @error('comment') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                      placeholder="Tell us about your experience, what you liked, what could be improved, or any suggestions you have...">{{ old('comment') }}</textarea>
                            <p class="text-xs text-gray-500">Maximum 1000 characters</p>
                            @error('comment')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Review Guidelines -->
                    <div class="bg-blue-50 rounded-xl p-6">
                        <h4 class="text-lg font-semibold text-blue-900 mb-3">
                            <i class="fas fa-info-circle mr-2"></i>Review Guidelines
                        </h4>
                        <ul class="space-y-2 text-sm text-blue-800">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                                Be honest and constructive in your feedback
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                                Focus on your experience with the system features
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                                Your review will be visible to other users once approved
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                                You can only review once unless admin allows you to review again
                            </li>
                        </ul>
                    </div>

                    <!-- Form Actions -->
                    <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-4 sm:p-6 border border-gray-200">
                        <div class="flex flex-col lg:flex-row items-center justify-between space-y-6 lg:space-y-0">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-star text-yellow-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Ready to submit your review?</p>
                                    <p class="text-xs text-gray-500">Your feedback helps us improve</p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center space-y-3 sm:space-y-0 sm:space-x-4 w-full lg:w-auto">
                                <a href="{{ route('dashboard') }}"
                                   class="inline-flex items-center justify-center w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-2xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-200">
                                    <i class="fas fa-times mr-2"></i>
                                    Cancel
                                </a>
                                <button type="submit"
                                        class="inline-flex items-center justify-center w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-yellow-500 via-orange-500 to-red-500 text-white font-semibold rounded-2xl hover:from-yellow-600 hover:via-orange-600 hover:to-red-600 transition-all duration-200 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                                    <i class="fas fa-paper-plane mr-2"></i>
                                    Submit Review
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.star-rating i');
    const ratingInput = document.getElementById('rating');
    const ratingText = document.getElementById('rating-text');

    const ratingTexts = [
        'Click on a star to rate',
        'Poor - 1 star',
        'Fair - 2 stars',
        'Good - 3 stars',
        'Very Good - 4 stars',
        'Excellent - 5 stars'
    ];

    stars.forEach((star, index) => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.star);
            ratingInput.value = rating;
            ratingText.textContent = ratingTexts[rating];

            // Update star display
            stars.forEach((s, i) => {
                if (i < rating) {
                    s.classList.remove('text-gray-300');
                    s.classList.add('text-yellow-400');
                } else {
                    s.classList.remove('text-yellow-400');
                    s.classList.add('text-gray-300');
                }
            });
        });

        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.star);
            stars.forEach((s, i) => {
                if (i < rating) {
                    s.classList.remove('text-gray-300');
                    s.classList.add('text-yellow-400');
                } else {
                    s.classList.remove('text-yellow-400');
                    s.classList.add('text-gray-300');
                }
            });
        });
    });

    // Reset stars on mouse leave
    document.querySelector('.star-rating').addEventListener('mouseleave', function() {
        const currentRating = parseInt(ratingInput.value);
        stars.forEach((s, i) => {
            if (i < currentRating) {
                s.classList.remove('text-gray-300');
                s.classList.add('text-yellow-400');
            } else {
                s.classList.remove('text-yellow-400');
                s.classList.add('text-gray-300');
            }
        });
    });
});
</script>
@endpush
@endsection
