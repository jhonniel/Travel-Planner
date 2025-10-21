@extends('layouts.travel-planner')

@section('title', 'My Travels')

@section('content')
<div class="w-full space-y-6 lg:space-y-8">
    <!-- Enhanced Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center space-y-4 lg:space-y-0">
            <div class="flex-1">
                <h1 class="text-3xl sm:text-4xl font-bold mb-2">My Travels 🗺️</h1>
                <p class="text-blue-100 text-lg">Manage and view all your travel plans and adventures</p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                        <span class="text-sm font-medium">{{ $travels->count() }} Total Travels</span>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                        <span class="text-sm font-medium">{{ $travels->where('status', 'ongoing')->count() }} Ongoing</span>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                        <span class="text-sm font-medium">{{ $travels->where('status', 'planning')->count() }} Planning</span>
                    </div>
                </div>
            </div>
            <div class="mt-6 lg:mt-0 lg:ml-8">
                <a href="{{ route('travels.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-white text-blue-600 text-sm font-semibold rounded-xl hover:bg-blue-50 transition-all duration-200 shadow-lg">
                    <i class="fas fa-plus mr-2"></i>
                    Create New Travel
                </a>
            </div>
        </div>
    </div>

    <!-- Enhanced Travels Grid -->
    @if($travels->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 sm:gap-6 lg:gap-8">
        @foreach($travels as $travel)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            @if($travel->cover_image)
            <div class="h-56 bg-cover bg-center relative" style="background-image: url('{{ asset('storage/' . $travel->cover_image) }}')">
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
            @else
            <div class="h-56 bg-gradient-to-br from-teal-500 to-blue-600 flex items-center justify-center relative">
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                <i class="fas fa-map-marked-alt text-white text-5xl relative z-10"></i>
            @endif
                <div class="absolute top-4 right-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                        @if($travel->status === 'planning') bg-yellow-100 text-yellow-800
                        @elseif($travel->status === 'ongoing') bg-green-100 text-green-800
                        @elseif($travel->status === 'completed') bg-blue-100 text-blue-800
                        @else bg-red-100 text-red-800
                        @endif">
                        @if($travel->status === 'planning')
                            <i class="fas fa-clock mr-1"></i>Planning
                        @elseif($travel->status === 'ongoing')
                            <i class="fas fa-play mr-1"></i>Ongoing
                        @elseif($travel->status === 'completed')
                            <i class="fas fa-check mr-1"></i>Completed
                        @else
                            <i class="fas fa-times mr-1"></i>Cancelled
                        @endif
                    </span>
                </div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-1">{{ $travel->title }}</h3>
                <p class="text-gray-600 mb-4 flex items-center">
                    <i class="fas fa-map-marker-alt text-teal-600 mr-2"></i>
                    {{ $travel->destination }}
                </p>
                <div class="space-y-3 mb-6">
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center text-gray-500">
                            <i class="fas fa-calendar-alt mr-2 text-teal-600"></i>
                            Start Date
                        </span>
                        <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($travel->start_date)->format('M j, Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center text-gray-500">
                            <i class="fas fa-calendar-check mr-2 text-teal-600"></i>
                            End Date
                        </span>
                        <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($travel->end_date)->format('M j, Y') }}</span>
                    </div>
                    @if($travel->budget)
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center text-gray-500">
                            <i class="fas fa-coins mr-2 text-teal-600"></i>
                            Budget
                        </span>
                        <span class="font-medium text-gray-900">{{ \App\Helpers\CurrencyHelper::format($travel->budget) }}</span>
                    </div>
                    @endif
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-users mr-1"></i>
                        {{ $travel->users->count() + 1 }} member{{ ($travel->users->count() + 1) !== 1 ? 's' : '' }}
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('travels.show', $travel->id) }}"
                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-teal-600 hover:bg-teal-700 rounded-md transition-colors">
                            <span class="hidden sm:inline">View Details</span>
                            <span class="sm:hidden">View</span>
                            <i class="fas fa-arrow-right ml-1.5 text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <!-- Empty State -->
    <div class="text-center py-12">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-map-marked-alt text-2xl text-gray-400"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No travels yet</h3>
        <p class="text-gray-500 mb-6">Start planning your first adventure!</p>
        <a href="{{ route('travels.create') }}"
           class="inline-flex items-center px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Create Travel Plan
        </a>
    </div>
    @endif
</div>
@endsection
