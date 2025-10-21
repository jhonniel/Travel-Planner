@extends('layouts.travel-planner')

@section('title', $travel->title)

@section('content')
<div class="w-full space-y-6 lg:space-y-8">
    <!-- Enhanced Travel Header -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        @if($travel->cover_image)
        <div class="h-48 sm:h-64 bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $travel->cover_image) }}')"></div>
        @else
        <div class="h-48 sm:h-64 bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center">
            <i class="fas fa-map-marked-alt text-white text-4xl sm:text-6xl"></i>
        </div>
        @endif

        <div class="p-4 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start space-y-4 lg:space-y-0">
                <div class="flex-1">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-2">{{ $travel->title }}</h1>
                    <p class="text-base sm:text-lg text-gray-600 mb-2">{{ $travel->destination }}</p>
                    <div class="flex flex-col sm:flex-row sm:items-center text-sm text-gray-500 mb-4 space-y-1 sm:space-y-0 sm:space-x-4">
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2"></i>
                            <span class="hidden sm:inline">{{ $travel->start_date->format('M j, Y') }} - {{ $travel->end_date->format('M j, Y') }}</span>
                            <span class="sm:hidden">{{ $travel->start_date->format('M j') }} - {{ $travel->end_date->format('M j, Y') }}</span>
                        </div>
                        @if($travel->budget)
                        <div class="flex items-center">
                            <i class="fas fa-coins mr-2"></i>
                            <span class="hidden sm:inline">Budget: {{ \App\Helpers\CurrencyHelper::format($travel->budget) }}</span>
                            <span class="sm:hidden">{{ \App\Helpers\CurrencyHelper::format($travel->budget) }}</span>
                        </div>
                        @endif
                        <div class="flex items-center">
                            <i class="fas
                                @if($travel->getUserRole(auth()->id()) === 'owner') fa-crown
                                @elseif($travel->getUserRole(auth()->id()) === 'editor') fa-edit
                                @else fa-eye
                                @endif mr-2"></i>
                            <span class="hidden sm:inline">Your Role: {{ ucfirst($travel->getUserRole(auth()->id())) }}</span>
                            <span class="sm:hidden">{{ ucfirst($travel->getUserRole(auth()->id())) }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium
                        @if($travel->status === 'planning') bg-yellow-100 text-yellow-800
                        @elseif($travel->status === 'ongoing') bg-green-100 text-green-800
                        @elseif($travel->status === 'completed') bg-blue-100 text-blue-800
                        @else bg-red-100 text-red-800
                        @endif">
                        @if($travel->status === 'planning') Planning
                        @elseif($travel->status === 'ongoing') Ongoing
                        @elseif($travel->status === 'completed') Completed
                        @else Cancelled
                        @endif
                    </span>

                    @if($travel->canUserEdit(auth()->id()))
                    <a href="{{ route('travels.edit', $travel->id) }}"
                       class="inline-flex items-center justify-center px-3 py-2 bg-teal-600 text-white text-xs font-medium rounded-lg hover:bg-teal-700 transition-colors">
                        <i class="fas fa-edit mr-1.5 text-xs"></i>
                        <span class="hidden sm:inline">Edit Travel</span>
                        <span class="sm:hidden">Edit</span>
                    </a>
                    @endif

                    @if($travel->isOwner(auth()->id()))
                    <form action="{{ route('travels.destroy', $travel->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center justify-center px-3 py-2 bg-red-600 text-white text-xs font-medium rounded-lg hover:bg-red-700 transition-colors"
                                onclick="return confirm('Are you sure you want to delete this travel plan? This action cannot be undone and will remove all associated data (itinerary, expenses, messages, etc.).')">
                            <i class="fas fa-trash mr-1.5 text-xs"></i>
                            <span class="hidden sm:inline">Delete Travel</span>
                            <span class="sm:hidden">Delete</span>
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            @if($travel->description)
            <div class="mt-4">
                <p class="text-gray-700">{{ $travel->description }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="bg-white rounded-2xl shadow-md">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-2 sm:space-x-4 lg:space-x-8 px-2 sm:px-4 lg:px-6 overflow-x-auto" aria-label="Tabs">
                <button onclick="showTab('overview')"
                        id="tab-overview"
                        class="tab-button py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap">
                    <i class="fas fa-info-circle mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Overview</span>
                    <span class="sm:hidden">Info</span>
                </button>
                <button onclick="showTab('itinerary')"
                        id="tab-itinerary"
                        class="tab-button py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap">
                    <i class="fas fa-route mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Itinerary</span>
                    <span class="sm:hidden">Plan</span>
                </button>
                <button onclick="showTab('expenses')"
                        id="tab-expenses"
                        class="tab-button py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap">
                    <i class="fas fa-calculator mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Expenses</span>
                    <span class="sm:hidden">Costs</span>
                </button>
                <button onclick="showTab('balances')"
                        id="tab-balances"
                        class="tab-button py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap">
                    <i class="fas fa-balance-scale mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Balances</span>
                    <span class="sm:hidden">Split</span>
                </button>
                <button onclick="showTab('chat')"
                        id="tab-chat"
                        class="tab-button py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap">
                    <i class="fas fa-comments mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Chat</span>
                    <span class="sm:hidden">Talk</span>
                </button>
                <button onclick="showTab('members')"
                        id="tab-members"
                        class="tab-button py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap">
                    <i class="fas fa-users mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Members</span>
                    <span class="sm:hidden">Team</span>
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-4 sm:p-6">
            <!-- Enhanced Overview Tab -->
            <div id="content-overview" class="tab-content hidden">
                <!-- Overview Header -->
                <div class="mb-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Travel Overview</h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Travel Details Card -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-map-marked-alt text-blue-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Travel Details</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600 flex items-center">
                                        <i class="fas fa-map-marker-alt text-teal-600 mr-2"></i>
                                        Destination
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ $travel->destination }}</span>
                                </div>
                                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600 flex items-center">
                                        <i class="fas fa-calendar-alt text-teal-600 mr-2"></i>
                                        Duration
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ $travel->start_date->diffInDays($travel->end_date) + 1 }} days</span>
                                </div>
                                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600 flex items-center">
                                        <i class="fas fa-flag text-teal-600 mr-2"></i>
                                        Status
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                        @if($travel->status === 'planning') bg-yellow-100 text-yellow-800
                                        @elseif($travel->status === 'ongoing') bg-green-100 text-green-800
                                        @elseif($travel->status === 'completed') bg-blue-100 text-blue-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($travel->status) }}
                                    </span>
                                </div>
                                @if($travel->budget)
                                <div class="flex items-center justify-between py-3">
                                    <span class="text-gray-600 flex items-center">
                                        <i class="fas fa-coins text-teal-600 mr-2"></i>
                                        Budget
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ \App\Helpers\CurrencyHelper::format($travel->budget) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Team Members Card -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-green-50 to-teal-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-users text-green-600 text-sm"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-900">Team Members</h4>
                                </div>
                                <div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    {{ $travel->users->count() + 1 }} members
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <!-- Owner -->
                                <div class="flex items-center p-3 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl border border-purple-200">
                                    <img class="h-10 w-10 rounded-full mr-3 border-2 border-purple-200 shadow-sm" src="{{ $travel->creator->profile_image_url }}" alt="{{ $travel->creator->name }}">
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">{{ $travel->creator->name }}</p>
                                        <p class="text-xs text-purple-600 flex items-center font-medium">
                                            <i class="fas fa-crown text-yellow-500 mr-1"></i>
                                            Owner
                                        </p>
                                    </div>
                                </div>
                                <!-- Collaborators -->
                                @foreach($travel->users as $user)
                                <div class="flex items-center p-3 bg-gradient-to-r from-blue-50 to-teal-50 rounded-xl border border-blue-200">
                                    <img class="h-10 w-10 rounded-full mr-3 border-2 border-blue-200 shadow-sm" src="{{ $user->profile_image_url }}" alt="{{ $user->name }}">
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                        <p class="text-xs text-blue-600 flex items-center font-medium">
                                            <i class="fas fa-user text-blue-500 mr-1"></i>
                                            {{ ucfirst($user->pivot->role) }}
                                        </p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Card -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-chart-bar text-purple-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Statistics</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600 flex items-center">
                                        <i class="fas fa-route text-teal-600 mr-2"></i>
                                        Itinerary Items
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ $travel->itineraries->count() }}</span>
                                </div>
                                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600 flex items-center">
                                        <i class="fas fa-receipt text-teal-600 mr-2"></i>
                                        Expenses
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ $travel->expenses->count() }}</span>
                                </div>
                                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600 flex items-center">
                                        <i class="fas fa-comments text-teal-600 mr-2"></i>
                                        Messages
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ $travel->messages->count() }}</span>
                                </div>
                                <div class="flex items-center justify-between py-3">
                                    <span class="text-gray-600 flex items-center">
                                        <i class="fas fa-coins text-teal-600 mr-2"></i>
                                        Total Spent
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ \App\Helpers\CurrencyHelper::format($travel->expenses->sum('amount')) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Itinerary Tab -->
            <div id="content-itinerary" class="tab-content hidden">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0 mb-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-route text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Travel Itinerary</h3>
                    </div>
                    @if($travel->canUserAdd(auth()->id()))
                    <a href="{{ route('travels.itineraries.create', $travel->id) }}"
                       class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-teal-600 to-blue-600 text-white text-sm font-medium rounded-xl hover:from-teal-700 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-plus mr-2"></i>
                        Add Itinerary Item
                    </a>
                    @endif
                </div>

                @if($travel->itineraries->count() > 0)
                    <div class="space-y-6">
                        @php
                            $groupedItineraries = $travel->itineraries->sortBy('start_time')->groupBy(function($itinerary) {
                                return $itinerary->date->format('Y-m-d');
                            });
                        @endphp

                        @foreach($groupedItineraries as $date => $itineraries)
                            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                                <!-- Date Header -->
                                <div class="bg-gradient-to-r from-teal-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-calendar-day text-teal-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-lg font-semibold text-gray-900">
                                                    {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                                                </h4>
                                                <p class="text-sm text-gray-600">
                                                    {{ $itineraries->count() }} {{ $itineraries->count() === 1 ? 'item' : 'items' }} scheduled
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-medium text-gray-900">
                                                Total: {{ \App\Helpers\CurrencyHelper::format($itineraries->sum('estimated_cost')) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Table Header -->
                                <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-3 border-b border-gray-200">
                                    <div class="grid grid-cols-10 gap-4 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="col-span-2">City</div>
                                        <div class="col-span-1">Time</div>
                                        <div class="col-span-2">Service Type</div>
                                        <div class="col-span-3">Service</div>
                                        <div class="col-span-1">Cost</div>
                                        <div class="col-span-1">Actions</div>
                                    </div>
                                </div>

                                <!-- Table Body -->
                                <div class="divide-y divide-gray-100">
                                    @foreach($itineraries as $itinerary)
                                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mx-4 my-3 hover:shadow-md transition-shadow duration-200">
                                    <div class="grid grid-cols-10 gap-4 p-4 items-center">
                                        <!-- City -->
                                        <div class="col-span-2">
                                            <span class="text-sm font-medium text-gray-900">{{ $travel->destination ?? 'N/A' }}</span>
                                        </div>

                                        <!-- Time -->
                                        <div class="col-span-1">
                                            <span class="text-sm text-gray-600">
                                                @if($itinerary->start_time)
                                                    {{ $itinerary->start_time->format('g:i A') }}
                                                    @if($itinerary->end_time)
                                                        - {{ $itinerary->end_time->format('g:i A') }}
                                                    @endif
                                                @else
                                                    --
                                                @endif
                                            </span>
                                        </div>

                                        <!-- Service Type -->
                                        <div class="col-span-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($itinerary->activity_type === 'accommodation') bg-blue-100 text-blue-800
                                                @elseif($itinerary->activity_type === 'transport') bg-green-100 text-green-800
                                                @elseif($itinerary->activity_type === 'food') bg-yellow-100 text-yellow-800
                                                @elseif($itinerary->activity_type === 'activity') bg-purple-100 text-purple-800
                                                @elseif($itinerary->activity_type === 'shopping') bg-pink-100 text-pink-800
                                                @elseif($itinerary->activity_type === 'sightseeing') bg-indigo-100 text-indigo-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ strtoupper(str_replace('_', ' ', $itinerary->activity_type)) }}
                                            </span>
                                        </div>

                                        <!-- Service with Image -->
                                        <div class="col-span-3">
                                            <div class="flex items-start space-x-3">
                                                <!-- Image -->
                                                @if($itinerary->image)
                                                <div class="flex-shrink-0">
                                                    <img src="{{ asset('storage/' . $itinerary->image) }}"
                                                         alt="{{ $itinerary->title }}"
                                                         class="w-16 h-16 object-cover rounded-lg shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer border border-gray-200"
                                                         onclick="openImageModal('{{ asset('storage/' . $itinerary->image) }}', '{{ $itinerary->title }}')">
                                                </div>
                                                @endif

                                                <!-- Service Details -->
                                                <div class="flex-1 min-w-0">
                                                    <div class="text-sm text-gray-900">
                                                        <div class="font-medium flex items-center flex-wrap gap-2">
                                                            {{ $itinerary->title }}

                                                            <!-- Status Badge -->
                                                            <span class="status-badge inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                @if($itinerary->status === 'planned') bg-blue-100 text-blue-800
                                                                @elseif($itinerary->status === 'completed') bg-green-100 text-green-800
                                                                @elseif($itinerary->status === 'skipped') bg-yellow-100 text-yellow-800
                                                                @elseif($itinerary->status === 'missed') bg-red-100 text-red-800
                                                                @else bg-gray-100 text-gray-800 @endif"
                                                                data-itinerary-id="{{ $itinerary->id }}">
                                                                <i class="{{ $itinerary->status_icon }} mr-1"></i>{{ $itinerary->status_label }}
                                                            </span>

                                                        </div>
                                                        @if($itinerary->description)
                                                            <div class="text-gray-600 mt-1 line-clamp-2">{{ $itinerary->description }}</div>
                                                        @endif
                                                        @if($itinerary->location)
                                                            <div class="text-gray-500 text-xs mt-1">
                                                                <i class="fas fa-map-marker-alt mr-1"></i>{{ $itinerary->location }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Cost -->
                                        <div class="col-span-1">
                                            <span class="text-sm font-medium text-gray-900">
                                                @if($itinerary->estimated_cost)
                                                    {{ \App\Helpers\CurrencyHelper::format($itinerary->estimated_cost) }}
                                                @else
                                                    --
                                                @endif
                                            </span>
                                        </div>

                                        <!-- Actions -->
                                        <div class="col-span-1">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('itineraries.show', $itinerary->id) }}"
                                                   class="text-blue-600 hover:text-blue-800 p-1.5 rounded hover:bg-blue-50 transition-colors"
                                                   title="View">
                                                    <i class="fas fa-eye text-sm"></i>
                                                </a>
                                                @if($travel->canUserEdit(auth()->id()))
                                                <a href="{{ route('itineraries.edit', $itinerary->id) }}"
                                                   class="text-teal-600 hover:text-teal-800 p-1.5 rounded hover:bg-teal-50 transition-colors"
                                                   title="Edit">
                                                    <i class="fas fa-edit text-sm"></i>
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-route text-3xl text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No itinerary items yet</h3>
                        <p class="text-gray-600 mb-6">Start planning your trip by adding activities, meals, and other experiences.</p>
                        @if($travel->canUserAdd(auth()->id()))
                        <a href="{{ route('travels.itineraries.create', $travel->id) }}"
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-teal-600 to-blue-600 text-white font-medium rounded-xl hover:from-teal-700 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-plus mr-2"></i>
                            Add Your First Itinerary Item
                        </a>
                        @else
                        <p class="text-gray-500 text-sm">Only owners and editors can add itinerary items.</p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Enhanced Expenses Tab -->
            <div id="content-expenses" class="tab-content hidden mb-8">
                <!-- Expenses Header -->
                <div class="mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-calculator text-teal-600 text-sm"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">Expense Management</h3>
                        </div>
                        @if($travel->canUserAdd(auth()->id()))
                        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                            <button onclick="showAddExpenseForm()"
                                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-teal-600 to-blue-600 text-white text-sm font-medium rounded-xl hover:from-teal-700 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <i class="fas fa-plus mr-2"></i>
                                Add Expense
                            </button>
                            <button onclick="showImportFromItinerary()"
                                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-medium rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <i class="fas fa-download mr-2"></i>
                                Import from Itinerary
                            </button>
                        </div>
                        @endif
                        </div>

                <!-- Enhanced Expense Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-teal-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-calculator text-teal-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Total Expenses</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="text-center">
                                <p class="text-3xl font-bold text-gray-900 mb-2">{{ \App\Helpers\CurrencyHelper::format($travel->expenses->sum('amount')) }}</p>
                                <p class="text-sm text-gray-600">{{ $travel->expenses->count() }} transactions</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-credit-card text-blue-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Budget Used</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="text-center">
                                <p class="text-3xl font-bold text-gray-900 mb-2">
                                    @if($travel->budget)
                                        {{ number_format(($travel->expenses->sum('amount') / $travel->budget) * 100, 1) }}%
                                    @else
                                        N/A
                                    @endif
                                </p>
                                <p class="text-sm text-gray-600">of total budget</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-wallet text-green-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Remaining Budget</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="text-center">
                                <p class="text-3xl font-bold text-gray-900 mb-2">
                                    @if($travel->budget)
                                        {{ \App\Helpers\CurrencyHelper::format($travel->budget - $travel->expenses->sum('amount')) }}
                                    @else
                                        N/A
                                    @endif
                                </p>
                                <p class="text-sm text-gray-600">available to spend</p>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Add Expense Form (Hidden by default) -->
                    <div id="add-expense-form" class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hidden">
                        <div class="bg-gradient-to-r from-teal-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-plus text-teal-600 text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Add New Expense</h3>
                            </div>
                        </div>
                        <div class="p-6">
                        <form method="POST" action="{{ route('travels.expenses.store', $travel->id) }}">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                                    <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                                    <div class="flex">
                                        <select name="currency" class="px-3 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-teal-500 bg-gray-50" onchange="updateCurrencySymbol(this)">
                                            @foreach(\App\Helpers\CurrencyHelper::getAvailableCurrencies() as $code => $name)
                                                <option value="{{ $code }}" {{ $code === \App\Models\SystemSetting::getDefaultCurrency() ? 'selected' : '' }}>
                                                    {{ $code }} - {{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="flex-1 relative">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 text-sm" id="currency-symbol">{{ \App\Helpers\CurrencyHelper::getSymbol(\App\Models\SystemSetting::getDefaultCurrency()) }}</span>
                                            </div>
                                            <input type="number" name="amount" step="0.01" min="0.01" required class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-r-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                                    <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                                        <option value="accommodation">Accommodation</option>
                                        <option value="transport">Transport</option>
                                        <option value="food">Food</option>
                                        <option value="activity">Activity</option>
                                        <option value="shopping">Shopping</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                    <input type="text" name="category" value="other" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="e.g., Hotel, Restaurant, Taxi">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Paid By</label>
                                    <select name="payer_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                                        <option value="{{ $travel->creator->id }}">{{ $travel->creator->name }} (Owner)</option>
                                        @foreach($travel->users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                                    <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Split Type</label>
                                    <select name="split_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500">
                                        <option value="equal">Equal Split</option>
                                        <option value="per_person">Per Person</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
                            </div>

                            <!-- Participants Section -->
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-users mr-2"></i>Who Benefits From This Expense?
                                </label>
                                <p class="text-sm text-gray-600 mb-3">Select all participants who should share this expense:</p>

                                <div class="space-y-2">
                                    <!-- Owner -->
                                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                        <input type="checkbox" name="participants[]" value="{{ $travel->creator->id }}" checked class="mr-3 h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                                        <div class="flex items-center">
                                            <img class="h-8 w-8 rounded-full mr-3" src="{{ $travel->creator->profile_image_url }}" alt="{{ $travel->creator->name }}">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $travel->creator->name }}</p>
                                                <p class="text-sm text-gray-500">Travel Owner</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Collaborators -->
                                    @foreach($travel->users as $user)
                                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                            <input type="checkbox" name="participants[]" value="{{ $user->id }}" checked class="mr-3 h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                                            <div class="flex items-center">
                                                <img class="h-8 w-8 rounded-full mr-3" src="{{ $user->profile_image_url }}" alt="{{ $user->name }}">
                                                <div>
                                                    <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                                    <p class="text-sm text-gray-500">Collaborator</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-3 flex items-center justify-between">
                                    <button type="button" onclick="selectAllParticipants()" class="text-sm text-teal-600 hover:text-teal-800">
                                        <i class="fas fa-check-square mr-1"></i>Select All
                                    </button>
                                    <button type="button" onclick="deselectAllParticipants()" class="text-sm text-gray-600 hover:text-gray-800">
                                        <i class="fas fa-square mr-1"></i>Deselect All
                                    </button>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                                <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea>
                            </div>

                            <div class="mt-6 flex justify-end space-x-3">
                                <button type="button" onclick="hideAddExpenseForm()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700">
                                    Add Expense
                                </button>
                            </div>
                        </form>
                        </div>
                    </div>

                    <!-- Import from Itinerary Form (Hidden by default) -->
                    <div id="import-itinerary-form" class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-download text-blue-600 text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Import Expenses from Itinerary</h3>
                            </div>
                        </div>
                        <div class="p-6">
                        <p class="text-sm text-gray-600 mb-4">Select itinerary items with estimated costs to convert to expenses.</p>

                        @php
                            $availableItineraries = $travel->itineraries->where('estimated_cost', '>', 0)->where('imported_as_expense', false);
                        @endphp
                        @if($availableItineraries->count() > 0)
                            <form method="POST" action="{{ route('travels.expenses.import-from-itinerary', $travel->id) }}">
                                @csrf
                                <div class="space-y-3">
                                    @foreach($availableItineraries as $itinerary)
                                        <div class="flex items-center p-3 border border-gray-200 rounded-lg">
                                            <input type="checkbox" name="itinerary_ids[]" value="{{ $itinerary->id }}" class="mr-3">
                                            <div class="flex-1">
                                                <p class="font-medium text-gray-900">{{ $itinerary->title }}</p>
                                                <p class="text-sm text-gray-600">{{ $itinerary->date->format('M j, Y') }} - {{ $itinerary->location }}</p>
                                                <p class="text-sm text-teal-600 font-medium">{{ \App\Helpers\CurrencyHelper::format($itinerary->estimated_cost, $itinerary->currency ?? \App\Models\SystemSetting::getDefaultCurrency()) }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-6 flex justify-end space-x-3">
                                    <button type="button" onclick="hideImportFromItinerary()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                        Cancel
                                    </button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                        Import Selected
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-check-circle text-4xl text-green-400 mb-4"></i>
                                <p class="text-gray-500">All itinerary items with estimated costs have already been imported as expenses.</p>
                                <p class="text-sm text-gray-400 mt-2">No items available for import.</p>
                            </div>
                        @endif
                        </div>
                    </div>

                    <!-- Expenses List -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-list text-gray-600 text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Expenses</h3>
                            </div>
                        </div>

                        @if($travel->expenses->count() > 0)
                            <div class="p-6 space-y-4">
                                @foreach($travel->expenses->sortByDesc('created_at') as $expense)
                                    <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-3">
                                                    <h4 class="text-lg font-medium text-gray-900">{{ $expense->title }}</h4>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        {{ ucfirst($expense->type) }}
                                                    </span>
                                                </div>

                                                @if($expense->description)
                                                    <p class="text-sm text-gray-600 mt-1">{{ $expense->description }}</p>
                                                @endif

                                                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                                    <span><i class="fas fa-coins mr-1"></i>{{ \App\Helpers\CurrencyHelper::format($expense->amount, $expense->currency) }}</span>
                                                    <span><i class="fas fa-user mr-1"></i>Paid by {{ $expense->payer->name }}</span>
                                                    <span><i class="fas fa-calendar mr-1"></i>{{ $expense->expense_date->format('M j, Y') }}</span>
                                                    <span><i class="fas fa-share-alt mr-1"></i>{{ ucfirst($expense->split_type) }} split</span>
                                                </div>

                                                <!-- Participants Section -->
                                                @if($expense->shares->count() > 0)
                                                    <div class="mt-3">
                                                        <div class="flex items-center mb-2">
                                                            <i class="fas fa-users text-sm text-gray-500 mr-2"></i>
                                                            <span class="text-sm font-medium text-gray-700">Shared with:</span>
                                                        </div>
                                                        <div class="flex flex-wrap gap-2">
                                                            @foreach($expense->shares as $share)
                                                                <div class="flex items-center bg-blue-50 rounded-full px-3 py-1">
                                                                    <img class="h-5 w-5 rounded-full mr-2" src="{{ $share->user->profile_image_url }}" alt="{{ $share->user->name }}">
                                                                    <span class="text-sm text-blue-800">{{ $share->user->name }}</span>
                                                                    <span class="text-xs text-blue-600 ml-2">{{ \App\Helpers\CurrencyHelper::format($share->share_amount, $expense->currency) }}</span>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($expense->notes)
                                                    <p class="text-sm text-gray-600 mt-2 italic">{{ $expense->notes }}</p>
                                                @endif
                                            </div>

                                            @if($travel->canUserEdit(auth()->id()))
                                            <div class="flex items-center space-x-2">
                                                <button onclick="editExpense({{ $expense->id }})" class="text-teal-600 hover:text-teal-800" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" action="{{ route('expenses.destroy', $expense->id) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete" onclick="return confirm('Are you sure you want to delete this expense?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-6">
                                <div class="text-center py-12">
                                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                        <i class="fas fa-calculator text-3xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">No expenses yet</h3>
                                    <p class="text-gray-500 mb-4">Start tracking expenses by adding them manually or importing from your itinerary.</p>
                                    @if($travel->canUserAdd(auth()->id()))
                                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                        <button onclick="showAddExpenseForm()"
                                                class="inline-flex items-center px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded-xl hover:bg-teal-700 transition-colors">
                                            <i class="fas fa-plus mr-2"></i>
                                            Add Expense
                                        </button>
                                        <button onclick="showImportFromItinerary()"
                                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-download mr-2"></i>
                                            Import from Itinerary
                                        </button>
                                    </div>
                                    @else
                                    <p class="text-gray-500 text-sm">Only owners and editors can add expenses.</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Enhanced Balances Tab -->
            <div id="content-balances" class="tab-content hidden">
                <!-- Balances Header -->
                <div class="mb-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-calculator text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Balance Management</h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- User's Personal Balance -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-teal-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-teal-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Your Balance</h4>
                            </div>
                        </div>

                        <div class="p-6">
                            @if($userBalance)
                                <div class="text-center">
                                    <div class="w-20 h-20 mx-auto mb-4 rounded-full flex items-center justify-center
                                        @if($userBalance['status'] === 'owed') bg-green-100
                                        @elseif($userBalance['status'] === 'owes') bg-red-100
                                        @else bg-gray-100
                                        @endif">
                                        <i class="fas
                                            @if($userBalance['status'] === 'owed') fa-arrow-up text-green-600
                                            @elseif($userBalance['status'] === 'owes') fa-arrow-down text-red-600
                                            @else fa-check-circle text-gray-600
                                            @endif text-2xl"></i>
                                    </div>

                                    <h5 class="text-xl font-bold mb-2
                                        @if($userBalance['status'] === 'owed') text-green-700
                                        @elseif($userBalance['status'] === 'owes') text-red-700
                                        @else text-gray-700
                                        @endif">
                                        {{ $userBalance['message'] }}
                                    </h5>

                                    @if($userBalance['status'] !== 'settled')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                                            <div class="bg-gray-50 rounded-lg p-4">
                                                <div class="flex items-center justify-center mb-2">
                                                    <i class="fas fa-credit-card text-blue-600 mr-2"></i>
                                                    <span class="text-sm font-medium text-gray-600">Total Paid</span>
                                                </div>
                                                <p class="text-lg font-bold text-gray-900 text-center">
                                                    {{ \App\Helpers\CurrencyHelper::format($userBalance['total_paid'] ?? 0, $userBalance['currency']) }}
                                                </p>
                                            </div>
                                            <div class="bg-gray-50 rounded-lg p-4">
                                                <div class="flex items-center justify-center mb-2">
                                                    <i class="fas fa-receipt text-orange-600 mr-2"></i>
                                                    <span class="text-sm font-medium text-gray-600">Total Owed</span>
                                                </div>
                                                <p class="text-lg font-bold text-gray-900 text-center">
                                                    {{ \App\Helpers\CurrencyHelper::format($userBalance['total_owed'] ?? 0, $userBalance['currency']) }}
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-info-circle text-2xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500">No balance information available</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($isOwner)
                    <!-- Owner's View: All Balances -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-users text-blue-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">All Members' Balances</h4>
                            </div>
                        </div>

                        <div class="p-6">
                            @if($expenseSummary['expense_count'] > 0)
                                <div class="mb-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-200">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                                        <div class="mb-2 sm:mb-0">
                                            <h5 class="font-semibold text-blue-900 mb-1">Total Expenses</h5>
                                            <p class="text-2xl font-bold text-blue-700">{{ $expenseSummary['formatted_total'] }}</p>
                                        </div>
                                        <div class="text-center sm:text-right">
                                            <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-receipt mr-1"></i>
                                                {{ $expenseSummary['expense_count'] }} expenses
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="space-y-4">
                                @foreach($balances as $userId => $balance)
                                    <div class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md transition-shadow duration-200
                                        @if($balance['balance'] > 0) border-l-4 border-l-green-400
                                        @elseif($balance['balance'] < 0) border-l-4 border-l-red-400
                                        @else border-l-4 border-l-gray-400
                                        @endif">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                                            <div class="flex items-center mb-3 sm:mb-0">
                                                <div class="relative">
                                                    <img class="h-12 w-12 rounded-full mr-4 border-2 border-white shadow-sm"
                                                         src="{{ $balance['user']->profile_image_url }}"
                                                         alt="{{ $balance['user']->name }}">
                                                    @if($balance['balance'] > 0)
                                                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white flex items-center justify-center">
                                                            <i class="fas fa-arrow-up text-white text-xs"></i>
                                                        </div>
                                                    @elseif($balance['balance'] < 0)
                                                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full border-2 border-white flex items-center justify-center">
                                                            <i class="fas fa-arrow-down text-white text-xs"></i>
                                                        </div>
                                                    @else
                                                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-gray-500 rounded-full border-2 border-white flex items-center justify-center">
                                                            <i class="fas fa-check text-white text-xs"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h5 class="font-semibold text-gray-900">{{ $balance['user']->name }}</h5>
                                                    <div class="flex flex-col sm:flex-row sm:space-x-4 text-sm text-gray-600">
                                                        <span class="flex items-center">
                                                            <i class="fas fa-credit-card text-blue-500 mr-1"></i>
                                                            Paid: {{ \App\Helpers\CurrencyHelper::format($balance['total_paid'], $balance['currency']) }}
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-receipt text-orange-500 mr-1"></i>
                                                            Owed: {{ \App\Helpers\CurrencyHelper::format($balance['total_owed'], $balance['currency']) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-center sm:text-right">
                                                @if($balance['balance'] > 0)
                                                    <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-arrow-up mr-1"></i>
                                                        +{{ \App\Helpers\CurrencyHelper::format($balance['balance'], $balance['currency']) }}
                                                    </div>
                                                    <p class="text-xs text-green-600 mt-1">Owed to them</p>
                                                @elseif($balance['balance'] < 0)
                                                    <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                                        <i class="fas fa-arrow-down mr-1"></i>
                                                        {{ \App\Helpers\CurrencyHelper::format($balance['balance'], $balance['currency']) }}
                                                    </div>
                                                    <p class="text-xs text-red-600 mt-1">They owe</p>
                                                @else
                                                    <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                                        <i class="fas fa-check mr-1"></i>
                                                        {{ \App\Helpers\CurrencyHelper::format(0, $balance['currency']) }}
                                                    </div>
                                                    <p class="text-xs text-gray-600 mt-1">Settled</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if($expenseSummary['expense_count'] === 0)
                                <div class="text-center py-8">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-calculator text-2xl text-gray-400"></i>
                                    </div>
                                    <h5 class="text-lg font-medium text-gray-900 mb-2">No expenses yet</h5>
                                    <p class="text-gray-500">Add some expenses to see balances.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    @else
                    <!-- Non-owner's View: Limited Information -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-info-circle text-gray-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Balance Information</h4>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-lock text-2xl text-gray-400"></i>
                                </div>
                                <h5 class="text-lg font-medium text-gray-900 mb-2">Access Restricted</h5>
                                <p class="text-gray-500 mb-4">Only the travel owner can view all members' balances.</p>
                                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                                    <p class="text-sm text-blue-800">
                                        <i class="fas fa-user mr-2"></i>
                                        Contact <strong>{{ $travel->creator->name }}</strong> for detailed balance information.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Chat Tab -->
            <div id="content-chat" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 h-[500px] sm:h-[600px] lg:h-[70vh] flex flex-col">
                    <!-- Chat Header -->
                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 rounded-t-lg">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">
                                <i class="fas fa-comments mr-2 text-blue-600"></i>
                                Travel Chat
                            </h3>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-users mr-1"></i>
                                <span id="online-count">{{ $travel->users->count() + 1 }} members</span>
                            </div>
                        </div>
                    </div>

                <!-- Messages Container -->
                <div id="messages-container" class="flex-1 overflow-y-auto p-6 space-y-4 chat-container min-h-0">
                        <div id="messages-loading" class="text-center py-4">
                            <i class="fas fa-spinner fa-spin text-gray-400"></i>
                            <p class="text-sm text-gray-500 mt-2">Loading messages...</p>
                        </div>
                        <div id="messages-list" class="space-y-4 hidden">
                            <!-- Messages will be loaded here -->
                        </div>
                        <div id="no-messages" class="text-center py-8 hidden">
                            <i class="fas fa-comments text-4xl text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No messages yet</h3>
                            <p class="text-gray-500">Start a conversation with your travel companions!</p>
                        </div>
                    </div>

                <!-- Message Input -->
                <div class="border-t border-gray-200 p-6">
                    <form id="message-form" class="flex space-x-4">
                        @csrf
                        <div class="flex-1">
                            <textarea id="message-input"
                                      name="body"
                                      rows="3"
                                      placeholder="Type your message..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none text-base"
                                      maxlength="1000"></textarea>
                        </div>
                        <button type="submit"
                                id="send-button"
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                            <i class="fas fa-paper-plane text-lg"></i>
                        </button>
                    </form>
                    <div class="flex justify-between items-center mt-3 text-sm text-gray-500">
                        <span id="char-count">0/1000</span>
                        <span>Press Enter to send, Shift+Enter for new line</span>
                    </div>
                </div>
                </div>
            </div>

            <!-- Enhanced Members Tab -->
            <div id="content-members" class="tab-content hidden">
                <!-- Members Header -->
                <div class="mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-users text-teal-600 text-sm"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">Team Members</h3>
                        </div>
                        @if($travel->isOwner(auth()->id()) || $travel->users()->where('user_id', auth()->id())->where('travel_user.role', 'editor')->exists())
                        <button onclick="openAddCollaboratorModal()"
                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-medium rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-user-plus mr-2"></i>
                            Add Collaborator
                        </button>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Owner Card -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-crown text-purple-600 text-sm"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900">Travel Owner</h4>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="flex items-center space-x-4">
                                <div class="relative">
                                    <img class="h-16 w-16 rounded-full border-4 border-purple-200 shadow-lg"
                                         src="{{ $travel->creator->profile_image_url }}"
                                         alt="{{ $travel->creator->name }}">
                                    <div class="absolute -top-1 -right-1 w-6 h-6 bg-purple-500 rounded-full border-2 border-white flex items-center justify-center">
                                        <i class="fas fa-crown text-white text-xs"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h5 class="text-lg font-semibold text-gray-900 mb-1">{{ $travel->creator->name }}</h5>
                                    <p class="text-sm text-gray-600 mb-2">{{ $travel->creator->email }}</p>
                                    <div class="flex items-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                            <i class="fas fa-crown mr-1"></i>
                                            Owner
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Collaborators Card -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-teal-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-user-friends text-blue-600 text-sm"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-900">Collaborators</h4>
                                </div>
                                <div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $travel->users->count() }} members
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            @if($travel->users->count() > 0)
                                <div class="space-y-4">
                                    @foreach($travel->users as $user)
                                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200 hover:shadow-md transition-shadow duration-200">
                                            <div class="flex items-center space-x-4">
                                                <div class="relative">
                                                    <img class="h-12 w-12 rounded-full border-2 border-white shadow-sm"
                                                         src="{{ $user->profile_image_url }}"
                                                         alt="{{ $user->name }}">
                                                    @if($user->pivot->role === 'editor')
                                                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-blue-500 rounded-full border-2 border-white"></div>
                                                    @else
                                                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-gray-500 rounded-full border-2 border-white"></div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="font-semibold text-gray-900">{{ $user->name }}</h6>
                                                    <p class="text-sm text-gray-600">{{ $user->email }}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-3">
                                                @if($travel->isOwner(auth()->id()))
                                                <!-- Role Update Dropdown -->
                                                <div class="relative">
                                                    <form method="POST" action="{{ route('travels.update-collaborator-role', [$travel, $user]) }}" class="inline" id="role-form-{{ $user->id }}">
                                                        @csrf
                                                        <select name="role" onchange="updateRole({{ $user->id }})"
                                                                class="text-xs font-medium px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200
                                                                @if($user->pivot->role === 'editor') bg-blue-50 text-blue-800 border-blue-300
                                                                @else bg-gray-50 text-gray-800 border-gray-300
                                                                @endif">
                                                            <option value="viewer" {{ $user->pivot->role === 'viewer' ? 'selected' : '' }}>
                                                                👁️ Viewer
                                                            </option>
                                                            <option value="editor" {{ $user->pivot->role === 'editor' ? 'selected' : '' }}>
                                                                ✏️ Editor
                                                            </option>
                                                        </select>
                                                    </form>
                                                </div>
                                                @else
                                                <!-- Read-only role display for non-owners -->
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    @if($user->pivot->role === 'editor') bg-blue-100 text-blue-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif">
                                                    <i class="fas
                                                        @if($user->pivot->role === 'editor') fa-edit
                                                        @else fa-eye
                                                        @endif mr-1"></i>
                                                    {{ ucfirst($user->pivot->role) }}
                                                </span>
                                                @endif

                                                @if($travel->isOwner(auth()->id()))
                                                <button class="text-red-600 hover:text-red-800 p-1.5 rounded hover:bg-red-50 transition-colors"
                                                        title="Remove member">
                                                    <i class="fas fa-times text-sm"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-user-friends text-2xl text-gray-400"></i>
                                    </div>
                                    <h5 class="text-lg font-medium text-gray-900 mb-2">No collaborators yet</h5>
                                    <p class="text-gray-500">Add team members to collaborate on this travel plan.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Team Statistics -->
                <div class="mt-6 bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-teal-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-chart-bar text-teal-600 text-sm"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900">Team Statistics</h4>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-crown text-purple-600 text-lg"></i>
                                </div>
                                <h5 class="text-2xl font-bold text-gray-900">1</h5>
                                <p class="text-sm text-gray-600">Owner</p>
                            </div>
                            <div class="text-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-user-friends text-blue-600 text-lg"></i>
                                </div>
                                <h5 class="text-2xl font-bold text-gray-900">{{ $travel->users->count() }}</h5>
                                <p class="text-sm text-gray-600">Collaborators</p>
                            </div>
                            <div class="text-center">
                                <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-users text-teal-600 text-lg"></i>
                                </div>
                                <h5 class="text-2xl font-bold text-gray-900">{{ $travel->users->count() + 1 }}</h5>
                                <p class="text-sm text-gray-600">Total Members</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateRole(userId) {
    // Submit the form when role is changed
    document.getElementById('role-form-' + userId).submit();
}

function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });

    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('border-teal-500', 'text-teal-600');
        button.classList.add('border-transparent', 'text-gray-500');
    });

    // Show selected tab content
    document.getElementById('content-' + tabName).classList.remove('hidden');

    // Add active class to selected tab button
    const activeButton = document.getElementById('tab-' + tabName);
    activeButton.classList.remove('border-transparent', 'text-gray-500');
    activeButton.classList.add('border-teal-500', 'text-teal-600');

    // Save the active tab to localStorage
    localStorage.setItem('activeTab_travel_{{ $travel->id }}', tabName);
}

// Function to restore the last active tab
function restoreActiveTab() {
    const savedTab = localStorage.getItem('activeTab_travel_{{ $travel->id }}');
    if (savedTab && document.getElementById('content-' + savedTab)) {
        showTab(savedTab);
    } else {
        // Default to overview if no saved tab or invalid tab
        showTab('overview');
    }
}

// Initialize the page with the saved tab when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    restoreActiveTab();
});

function showAddExpenseForm() {
    document.getElementById('add-expense-form').classList.remove('hidden');
    document.getElementById('import-itinerary-form').classList.add('hidden');
}

function hideAddExpenseForm() {
    document.getElementById('add-expense-form').classList.add('hidden');
}

function showImportFromItinerary() {
    document.getElementById('import-itinerary-form').classList.remove('hidden');
    document.getElementById('add-expense-form').classList.add('hidden');
}

function hideImportFromItinerary() {
    document.getElementById('import-itinerary-form').classList.add('hidden');
}

function editExpense(expenseId) {
    // Redirect to expense edit form
    window.location.href = `/expenses/${expenseId}/edit`;
}


function showToast(message, type = 'info') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white ${
        type === 'success' ? 'bg-green-500' :
        type === 'error' ? 'bg-red-500' :
        'bg-blue-500'
    }`;
    toast.textContent = message;

    // Add to page
    document.body.appendChild(toast);

    // Remove after 3 seconds
    setTimeout(() => {
        toast.remove();
    }, 3000);
}


function selectAllParticipants() {
    const checkboxes = document.querySelectorAll('input[name="participants[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
}

function deselectAllParticipants() {
    const checkboxes = document.querySelectorAll('input[name="participants[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
}

function openImageModal(imageSrc, title) {
    // Create modal if it doesn't exist
    let modal = document.getElementById('image-modal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'image-modal';
        modal.className = 'fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden';
        modal.innerHTML = `
            <div class="relative max-w-4xl max-h-full p-4">
                <button onclick="closeImageModal()" class="absolute top-2 right-2 text-white text-2xl hover:text-gray-300 z-10">
                    <i class="fas fa-times"></i>
                </button>
                <img id="modal-image" src="" alt="" class="max-w-full max-h-full object-contain rounded-lg">
                <p id="modal-title" class="text-white text-center mt-2 text-lg font-medium"></p>
            </div>
        `;
        document.body.appendChild(modal);
    }

    // Set image and title
    document.getElementById('modal-image').src = imageSrc;
    document.getElementById('modal-title').textContent = title;

    // Show modal
    modal.classList.remove('hidden');

    // Close on background click
    modal.onclick = function(e) {
        if (e.target === modal) {
            closeImageModal();
        }
    };
}

        function closeImageModal() {
            const modal = document.getElementById('image-modal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        function updateCurrencySymbol(selectElement) {
            const currencyCode = selectElement.value;
            const symbolElement = document.getElementById('currency-symbol');

            // Currency symbols mapping
            const symbols = {
                'USD': '$',
                'EUR': '€',
                'GBP': '£',
                'JPY': '¥',
                'CAD': 'C$',
                'AUD': 'A$',
                'CHF': 'CHF',
                'CNY': '¥',
                'INR': '₹',
                'BRL': 'R$',
                'MXN': 'MX$',
                'KRW': '₩',
                'SGD': 'S$',
                'HKD': 'HK$',
                'NZD': 'NZ$',
                'PHP': '₱'
            };

            if (symbolElement) {
                symbolElement.textContent = symbols[currencyCode] || '$';
        }
    }

    // Chat functionality
    let messagesLoaded = false;
    let currentPage = 1;
    let isLoading = false;
    let hasMoreMessages = true;

    // Load messages when chat tab is shown
    document.getElementById('tab-chat').addEventListener('click', function() {
        if (!messagesLoaded) {
            loadMessages();
        }
    });

    // Load messages function
    function loadMessages(page = 1) {
        if (isLoading) return;

        isLoading = true;
        const loadingEl = document.getElementById('messages-loading');
        const messagesListEl = document.getElementById('messages-list');
        const noMessagesEl = document.getElementById('no-messages');

        if (page === 1) {
            loadingEl.classList.remove('hidden');
            messagesListEl.classList.add('hidden');
            noMessagesEl.classList.add('hidden');
        }

        fetch(`/travels/{{ $travel->id }}/messages?page=${page}`)
            .then(response => response.json())
            .then(data => {
                if (page === 1) {
                    messagesListEl.innerHTML = '';
                    messagesLoaded = true;
                }

                if (data.data && data.data.length > 0) {
                    // For initial load, show messages in order (newest at bottom)
                    if (page === 1) {
                        data.data.forEach(message => {
                            addMessageToDOM(message);
                        });
                    } else {
                        // For pagination, prepend older messages to the top
                        data.data.reverse().forEach(message => {
                            addMessageToDOM(message, true); // true = prepend
                        });
                    }
                    messagesListEl.classList.remove('hidden');
                    loadingEl.classList.add('hidden');
                    noMessagesEl.classList.add('hidden');
                } else if (page === 1) {
                    loadingEl.classList.add('hidden');
                    noMessagesEl.classList.remove('hidden');
                }

                hasMoreMessages = data.next_page_url !== null;
                currentPage = page;
                isLoading = false;

                // Scroll to bottom
                scrollToBottom();
            })
            .catch(error => {
                console.error('Error loading messages:', error);
                loadingEl.classList.add('hidden');
                isLoading = false;
            });
    }

        // Add message to DOM
        function addMessageToDOM(message, prepend = false) {
            const messagesListEl = document.getElementById('messages-list');
            const messageEl = document.createElement('div');

            const isCurrentUser = message.user_id === {{ auth()->id() }};
            const messageClass = isCurrentUser ? 'flex justify-end' : 'flex justify-start';

            messageEl.className = `message-item ${messageClass}`;
            messageEl.innerHTML = `
                <div class="max-w-sm lg:max-w-lg xl:max-w-xl px-4 py-3 rounded-lg ${isCurrentUser ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-900'}">
                    ${!isCurrentUser ? `<div class="text-sm font-medium text-gray-600 mb-2">${message.user.name}</div>` : ''}
                    <div class="text-base leading-relaxed">${escapeHtml(message.body)}</div>
                    <div class="text-xs ${isCurrentUser ? 'text-blue-100' : 'text-gray-500'} mt-2">
                        ${formatMessageTime(message.created_at)}
                    </div>
                </div>
            `;

            if (prepend) {
                messagesListEl.insertBefore(messageEl, messagesListEl.firstChild);
            } else {
                messagesListEl.appendChild(messageEl);
            }
        }

    // Send message
    document.getElementById('message-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const messageInput = document.getElementById('message-input');
        const sendButton = document.getElementById('send-button');
        const message = messageInput.value.trim();

        if (!message) return;

        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch(`/travels/{{ $travel->id }}/messages`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                body: message
            })
        })
        .then(response => response.json())
        .then(data => {
            messageInput.value = '';
            updateCharCount();
            addMessageToDOM(data);
            scrollToBottom();
        })
        .catch(error => {
            console.error('Error sending message:', error);
            alert('Failed to send message. Please try again.');
        })
        .finally(() => {
            sendButton.disabled = false;
            sendButton.innerHTML = '<i class="fas fa-paper-plane"></i>';
        });
    });

    // Character count
    document.getElementById('message-input').addEventListener('input', function() {
        updateCharCount();
    });

    function updateCharCount() {
        const input = document.getElementById('message-input');
        const charCount = document.getElementById('char-count');
        const count = input.value.length;
        charCount.textContent = `${count}/1000`;

        if (count > 900) {
            charCount.classList.add('text-red-500');
        } else {
            charCount.classList.remove('text-red-500');
        }
    }

    // Enter to send, Shift+Enter for new line
    document.getElementById('message-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            document.getElementById('message-form').dispatchEvent(new Event('submit'));
        }
    });

    // Scroll to bottom
    function scrollToBottom() {
        const container = document.getElementById('messages-container');
        container.scrollTop = container.scrollHeight;
    }

    // Format message time
    function formatMessageTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;

        if (diff < 60000) { // Less than 1 minute
            return 'Just now';
        } else if (diff < 3600000) { // Less than 1 hour
            const minutes = Math.floor(diff / 60000);
            return `${minutes}m ago`;
        } else if (diff < 86400000) { // Less than 1 day
            const hours = Math.floor(diff / 3600000);
            return `${hours}h ago`;
        } else {
            return date.toLocaleDateString();
        }
    }

    // Escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Load more messages on scroll
    document.getElementById('messages-container').addEventListener('scroll', function() {
        const container = this;
        if (container.scrollTop === 0 && hasMoreMessages && !isLoading) {
            loadMessages(currentPage + 1);
        }
    });

    // Real-time chat with Laravel Echo
    if (typeof Echo !== 'undefined') {
        Echo.private('travel.{{ $travel->id }}')
            .listen('message.created', (e) => {
                // Only add message if it's not from current user (to avoid duplicates)
                if (e.message.user_id !== {{ auth()->id() }}) {
                    addMessageToDOM(e.message);
                    scrollToBottom();
                }
            });
    }

    // Add Collaborator Modal Functions
    function openAddCollaboratorModal() {
        const modal = document.getElementById('addCollaboratorModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeAddCollaboratorModal() {
        const modal = document.getElementById('addCollaboratorModal');
        const form = document.getElementById('addCollaboratorForm');

        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Reset form
        if (form) {
            form.reset();
        }

        // Clear any error messages
        document.querySelectorAll('.error-message').forEach(el => el.remove());
    }

    // Close modal when clicking outside
    const addCollaboratorModal = document.getElementById('addCollaboratorModal');
    if (addCollaboratorModal) {
        addCollaboratorModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddCollaboratorModal();
            }
        });
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && addCollaboratorModal && !addCollaboratorModal.classList.contains('hidden')) {
            closeAddCollaboratorModal();
        }
    });


</script>

<!-- Add Collaborator Modal -->
<div id="addCollaboratorModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-user-plus text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-white">Add Collaborator</h3>
                        <p class="text-blue-100 text-sm">Invite someone to collaborate on this travel</p>
                    </div>
                </div>
                <button onclick="closeAddCollaboratorModal()"
                        class="text-white hover:text-blue-200 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <form id="addCollaboratorForm" action="{{ route('travels.add-collaborator', $travel->id) }}" method="POST" class="space-y-6">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="modal_collaborator_email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope text-blue-600 mr-2"></i>
                        Email Address
                    </label>
                    <input type="email"
                           id="modal_collaborator_email"
                           name="email"
                           placeholder="friend@example.com"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-200 @error('email') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                           required>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 flex items-center error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Role Selection -->
                <div>
                    <label for="modal_collaborator_role" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user-tag text-blue-600 mr-2"></i>
                        Role
                    </label>
                    <select id="modal_collaborator_role"
                            name="role"
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-200 @error('role') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                            required>
                        <option value="viewer" selected>👁️ Viewer - Can view and add expenses</option>
                        <option value="editor">✏️ Editor - Can edit details and add collaborators</option>
                    </select>
                    @error('role')
                        <p class="mt-2 text-sm text-red-600 flex items-center error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Role Information -->
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                    <h4 class="font-semibold text-blue-900 mb-2 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Role Permissions
                    </h4>
                    <div class="space-y-2 text-sm text-blue-800">
                        <div class="flex items-start">
                            <span class="font-medium mr-2">👁️ Viewer:</span>
                            <span>Can view travel details, add expenses, and participate in chat</span>
                        </div>
                        <div class="flex items-start">
                            <span class="font-medium mr-2">✏️ Editor:</span>
                            <span>All viewer permissions plus edit travel details and invite others</span>
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex space-x-3 pt-4">
                    <button type="button"
                            onclick="closeAddCollaboratorModal()"
                            class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </button>
                    <button type="submit"
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Invitation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection


