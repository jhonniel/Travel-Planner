@extends('layouts.travel-planner')

@section('title', 'Dashboard')

@section('content')
<div class="w-full space-y-6 lg:space-y-8">
    <!-- Enhanced Welcome Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 sm:p-8 lg:p-10 text-white">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="flex-1">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-3">Welcome back, {{ $user->name }}! 👋</h1>
                <p class="text-blue-100 text-lg sm:text-xl mb-4">Here's what's happening with your travel plans today.</p>
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                        <span class="text-sm font-medium">{{ $userTravels->count() }} Total Travels</span>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                        <span class="text-sm font-medium">{{ $userTravels->where('status', 'ongoing')->count() }} Ongoing</span>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                        <span class="text-sm font-medium">{{ $userTravels->where('status', 'planned')->count() }} Planned</span>
                    </div>
                </div>
            </div>
            <div class="mt-6 lg:mt-0 lg:ml-8">
                <div class="w-24 h-24 lg:w-32 lg:h-32 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-plane text-3xl lg:text-4xl text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 sm:gap-6">
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-teal-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Total Travels</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $userTravels->count() }}</p>
                    <p class="text-sm text-gray-500 mt-1">All your adventures</p>
                </div>
                <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-map-marked-alt text-2xl text-teal-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Upcoming</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $userTravels->where('status', 'planning')->count() }}</p>
                    <p class="text-sm text-gray-500 mt-1">Future trips</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-2xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Ongoing</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $userTravels->where('status', 'ongoing')->count() }}</p>
                    <p class="text-sm text-gray-500 mt-1">Active travels</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-plane text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Completed</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $userTravels->where('status', 'completed')->count() }}</p>
                    <p class="text-sm text-gray-500 mt-1">Finished trips</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Total Budget</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Helpers\CurrencyHelper::format($userTravels->sum('budget')) }}</p>
                    <p class="text-sm text-gray-500 mt-1">Allocated funds</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-coins text-2xl text-orange-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Review System Section - Only show if user can review -->
    @if(auth()->check() && \App\Models\Review::canUserReview(auth()->id()))
    <div class="bg-gradient-to-r from-yellow-500 via-orange-500 to-red-500 rounded-2xl shadow-xl p-6 sm:p-8 text-white">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="flex-1">
                <h2 class="text-2xl sm:text-3xl font-bold mb-3">
                    <i class="fas fa-star mr-2"></i>Share Your Experience
                </h2>
                <p class="text-yellow-100 text-lg mb-4">Help us improve by sharing your feedback about our travel planning system.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('reviews.create') }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white font-semibold rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-plus mr-2"></i>
                        Write Review
                    </a>
                </div>
            </div>
            <div class="mt-6 lg:mt-0 lg:ml-8">
                <div class="w-24 h-24 lg:w-32 lg:h-32 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-star text-3xl lg:text-4xl text-white"></i>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Enhanced Recent Travels -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-2 sm:space-y-0">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-map-marked-alt text-teal-600 text-sm"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Recent Travels</h3>
                </div>
                <a href="{{ route('travels.index') }}"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-teal-600 hover:text-teal-700 hover:bg-teal-50 rounded-lg transition-colors">
                    <span>View all</span>
                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($userTravels->take(6) as $travel)
                <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100">
                    @if($travel->cover_image)
                    <div class="h-32 bg-cover bg-center relative" style="background-image: url('{{ asset('storage/' . $travel->cover_image) }}')">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    @else
                    <div class="h-32 bg-gradient-to-br from-teal-500 to-blue-600 flex items-center justify-center relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        <i class="fas fa-map-marked-alt text-white text-3xl relative z-10"></i>
                    @endif
                        <div class="absolute top-3 right-3">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                @if($travel->status === 'planning') bg-yellow-100 text-yellow-800
                                @elseif($travel->status === 'ongoing') bg-green-100 text-green-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                @if($travel->status === 'planning')
                                    <i class="fas fa-clock mr-1"></i>Planning
                                @elseif($travel->status === 'ongoing')
                                    <i class="fas fa-play mr-1"></i>Ongoing
                                @else
                                    <i class="fas fa-check mr-1"></i>Completed
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="text-lg font-semibold text-gray-900 mb-1 line-clamp-1">{{ $travel->title }}</h4>
                        <p class="text-sm text-gray-600 mb-3 flex items-center">
                            <i class="fas fa-map-marker-alt text-teal-600 mr-2"></i>
                            {{ $travel->destination }}
                        </p>
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center justify-between text-xs">
                                <span class="flex items-center text-gray-500">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    Start
                                </span>
                                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($travel->start_date)->format('M j') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="flex items-center text-gray-500">
                                    <i class="fas fa-calendar-check mr-1"></i>
                                    End
                                </span>
                                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($travel->end_date)->format('M j, Y') }}</span>
                            </div>
                            @if($travel->budget)
                            <div class="flex items-center justify-between text-xs">
                                <span class="flex items-center text-gray-500">
                                    <i class="fas fa-coins mr-1"></i>
                                    Budget
                                </span>
                                <span class="font-medium text-gray-900">{{ \App\Helpers\CurrencyHelper::format($travel->budget) }}</span>
                            </div>
                            @endif
                        </div>
                        <a href="{{ route('travels.show', $travel->id) }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 rounded-lg transition-colors">
                            <span>View Details</span>
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>
            @empty
            <div class="p-6 sm:p-12 text-center">
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-teal-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-map-marked-alt text-xl sm:text-2xl text-white"></i>
                </div>
                <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2">No travels yet</h3>
                <p class="text-sm sm:text-base text-gray-500 mb-4 sm:mb-6">Start planning your first adventure!</p>
                <a href="{{ route('travels.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Create Travel Plan
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
