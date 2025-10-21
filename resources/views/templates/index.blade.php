@extends('layouts.travel-planner')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <!-- Hero Header Section -->
    <div class="relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 opacity-90"></div>
        <div class="absolute inset-0 bg-black opacity-20"></div>

        <!-- Content -->
        <div class="relative w-full px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="w-full mx-auto">
                <!-- Header Content -->
                <div class="text-center mb-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h1 class="text-4xl lg:text-6xl font-bold text-white mb-4">
                        My Templates
                    </h1>
                    <p class="text-xl lg:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto">
                        Your created templates and copied templates from the community
                    </p>

                    <!-- Statistics -->
                    <div class="flex flex-wrap justify-center gap-6 mb-8">
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl px-6 py-4">
                            <div class="text-3xl font-bold text-white">{{ $templates->total() }}</div>
                            <div class="text-blue-100 text-sm font-medium">Total Templates</div>
                        </div>
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl px-6 py-4">
                            <div class="text-3xl font-bold text-white">{{ $templates->where('is_featured', true)->count() }}</div>
                            <div class="text-blue-100 text-sm font-medium">Featured</div>
                        </div>
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl px-6 py-4">
                            <div class="text-3xl font-bold text-white">{{ $templates->sum('copy_count') }}</div>
                            <div class="text-blue-100 text-sm font-medium">Total Copies</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('templates.create') }}"
                           class="group inline-flex items-center px-8 py-4 bg-white text-blue-600 font-semibold rounded-2xl hover:bg-blue-50 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                            <svg class="w-5 h-5 mr-3 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Create Template
                        </a>
                        <a href="{{ route('templates.discover') }}"
                           class="group inline-flex items-center px-8 py-4 bg-white bg-opacity-20 backdrop-blur-sm text-white font-semibold rounded-2xl hover:bg-opacity-30 transition-all duration-300 border border-white border-opacity-30">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Discover Templates
                        </a>
                        <a href="{{ route('templates.redeem') }}"
                           class="group inline-flex items-center px-8 py-4 bg-green-500 text-white font-semibold rounded-2xl hover:bg-green-600 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                            </svg>
                            Redeem Code
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="w-full px-6 py-12">
        <div class="w-full">

        <!-- Templates Grid -->
        @if($templates->count() > 0)
            <div class="templates-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-8">
                @foreach($templates as $template)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 transform hover:-translate-y-2 group">
                        <!-- Template Header -->
                        <div class="relative h-40 overflow-hidden">
                            @if($template->image_path && !empty(trim($template->image_path)))
                                <img src="{{ asset('storage/' . $template->image_path) }}"
                                     alt="{{ $template->title }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                     onerror="console.log('Image failed to load: {{ $template->image_path }}'); this.style.display='none'; this.nextElementSibling.style.display='block';"
                                     onload="console.log('Image loaded successfully: {{ $template->image_path }}'); this.nextElementSibling.style.display='none';">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                                <!-- Fallback gradient background (hidden by default) -->
                                <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700" style="display: none;">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-16 h-16 bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                                </svg>
                                            </div>
                                            <p class="text-white text-sm font-semibold">Travel Template</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-16 h-16 bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                                </svg>
                                            </div>
                                            <p class="text-white text-sm font-semibold">Travel Template</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Status Badge -->
                            <div class="absolute top-4 right-4 flex flex-col gap-2">
                                @if($template->is_featured)
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-yellow-400 to-orange-500 text-white shadow-lg">
                                        <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                        Featured
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-white bg-opacity-90 text-gray-800 shadow-lg">
                                        <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Template
                                    </span>
                                @endif

                                @auth
                                    @php
                                        $isOwner = $template->user_id == Auth::id();
                                        $isCopied = $template->copies->where('user_id', Auth::id())->isNotEmpty();
                                    @endphp

                                    @if($isOwner)
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow-lg">
                                            <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22A10,10 0 0,1 2,12A10,10 0 0,1 12,2M12,4A8,8 0 0,0 4,12A8,8 0 0,0 12,20A8,8 0 0,0 20,12A8,8 0 0,0 12,4M12,6A6,6 0 0,1 18,12A6,6 0 0,1 12,18A6,6 0 0,1 6,12A6,6 0 0,1 12,6M12,8A4,4 0 0,0 8,12A4,4 0 0,0 12,16A4,4 0 0,0 16,12A4,4 0 0,0 12,8Z"/>
                                            </svg>
                                            Owned
                                        </span>
                                    @elseif($isCopied)
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-lg">
                                            <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                            </svg>
                                            Copied
                                        </span>
                                    @endif
                                @endauth
                            </div>

                            <!-- Copy Count Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-black bg-opacity-60 backdrop-blur-sm text-white shadow-lg">
                                    <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                    </svg>
                                    {{ $template->copy_count }}
                                </span>
                            </div>
                        </div>

                        <!-- Template Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors duration-300">
                                {{ $template->title }}
                            </h3>

                            <p class="text-gray-600 text-sm mb-5 line-clamp-2 leading-relaxed">
                                {{ $template->description ?: 'No description provided.' }}
                            </p>

                            <!-- Template Details -->
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center text-sm text-gray-600">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                        </svg>
                                    </div>
                                    <span class="font-semibold truncate">{{ $template->destination }}</span>
                                </div>

                                <div class="flex items-center text-sm text-gray-600">
                                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <span class="text-xs text-gray-500 block">Start Date</span>
                                        <span class="font-semibold">{{ $template->start_date->format('M d, Y') }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center text-sm text-gray-600">
                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12,20A8,8 0 0,0 20,12A8,8 0 0,0 12,4A8,8 0 0,0 4,12A8,8 0 0,0 12,20M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22C6.47,22 2,17.5 2,12A10,10 0 0,1 12,2M12.5,7V12.25L17,14.92L16.25,16.15L11,13V7H12.5Z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <span class="text-xs text-gray-500 block">Duration</span>
                                        <span class="font-semibold">{{ $template->duration }} {{ Str::plural('day', $template->duration) }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center text-sm text-gray-600">
                                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <svg class="w-4 h-4 text-yellow-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7,15H9C9,16.08 10.37,17 12,17C13.63,17 15,16.08 15,15C15,13.9 13.96,13.5 11.76,12.97C9.64,12.44 7,11.78 7,9C7,7.21 8.79,5.73 11,5.18V3H13V5.18C15.21,5.73 17,7.21 17,9H15C15,7.92 13.63,7 12,7C10.37,7 9,7.92 9,9C9,10.1 10.04,10.5 12.24,11.03C14.36,11.56 17,12.22 17,15C17,16.79 15.21,18.27 13,18.82V21H11V18.82C8.79,18.27 7,16.79 7,15Z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <span class="text-xs text-gray-500 block">Budget</span>
                                        <span class="font-semibold">{{ $template->formatted_budget }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Creator Info -->
                            <div class="flex items-center mb-6 p-3 bg-gray-50 rounded-xl">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-semibold text-sm">{{ substr($template->user->name, 0, 1) }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $template->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $template->created_at->diffForHumans() }}</p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-3">
                                <!-- Primary Action Button -->
                                <a href="{{ route('templates.show', $template) }}"
                                   class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-white bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg hover:from-green-600 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                    <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                    </svg>
                                    <span class="hidden sm:inline">View Details</span>
                                    <span class="sm:hidden">View</span>
                                    <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8.59 16.59L13.17 12L8.59 7.41L10 6l6 6-6 6-1.41-1.41z"/>
                                    </svg>
                                </a>

                                @auth
                                    @php
                                        $isOwner = $template->user_id == Auth::id();
                                        $isCopied = $template->copies->where('user_id', Auth::id())->isNotEmpty();
                                    @endphp

                                    @if($isOwner)
                                        <!-- Owner Actions -->
                                        <div class="grid grid-cols-2 gap-2">
                                            <!-- Import Button -->
                                            <form action="{{ route('templates.import', $template) }}" method="POST" class="w-full">
                                                @csrf
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold text-blue-600 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 hover:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-300">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                                    </svg>
                                                    <span class="hidden sm:inline">Import</span>
                                                    <span class="sm:hidden">Imp</span>
                                                </button>
                                            </form>

                                            <!-- Share Code Button -->
                                            <form action="{{ route('templates.generate-share-code', $template) }}" method="POST" class="w-full">
                                                @csrf
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold text-purple-600 bg-purple-50 border border-purple-200 rounded-md hover:bg-purple-100 hover:border-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all duration-300">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M18,16.08C17.24,16.08 16.56,16.38 16.04,16.85L8.91,12.7C8.96,12.47 9,12.24 9,12S8.96,11.53 8.91,11.3L15.96,7.19C16.5,7.69 17.21,8 18,8A3,3 0 0,0 21,5A3,3 0 0,0 18,2A3,3 0 0,0 15,5C15,5.24 15.04,5.47 15.09,5.7L8.04,9.81C7.5,9.31 6.79,9 6,9A3,3 0 0,0 3,12A3,3 0 0,0 6,15C6.79,15 7.5,14.69 8.04,14.19L15.16,18.34C15.11,18.55 15.08,18.77 15.08,19C15.08,20.61 16.39,21.91 18,21.91C19.61,21.91 20.92,20.61 20.92,19A2.92,2.92 0 0,0 18,16.08Z"/>
                                                    </svg>
                                                    <span class="hidden sm:inline">Share</span>
                                                    <span class="sm:hidden">Sh</span>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Share Code Display -->
                                        @php
                                            $activeShareCode = $template->shareCodes()->where('is_active', true)->first();
                                        @endphp
                                        @if($activeShareCode)
                                            <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-xs font-medium text-gray-700 mb-1">Share Code:</p>
                                                        <p class="text-sm font-mono text-gray-900 bg-white px-2 py-1 rounded border">{{ $activeShareCode->share_code }}</p>
                                                    </div>
                                                    <button onclick="copyShareCode('{{ $activeShareCode->share_code }}')"
                                                            class="ml-2 p-1 text-gray-500 hover:text-gray-700 transition-colors">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @endif
                                    @elseif($isCopied)
                                        <!-- Copied Template Actions -->
                                        <div class="space-y-2">
                                            <!-- Import Button for Copied Template -->
                                            <form action="{{ route('templates.import', $template) }}" method="POST" class="w-full">
                                                @csrf
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-white bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg hover:from-green-600 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                                    <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                                    </svg>
                                                    <span class="hidden sm:inline">Import to Travel Plan</span>
                                                    <span class="sm:hidden">Import</span>
                                                </button>
                                            </form>

                                            <!-- Remove from My Templates Button -->
                                            <form action="{{ route('templates.remove-copied', $template) }}" method="POST" class="w-full">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 hover:border-red-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-300"
                                                        onclick="return confirm('Are you sure you want to remove this template from your collection?')">
                                                    <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/>
                                                    </svg>
                                                    <span class="hidden sm:inline">Remove from My Templates</span>
                                                    <span class="sm:hidden">Remove</span>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <!-- Copy Button for Other Users -->
                                        <form action="{{ route('templates.copy', $template) }}" method="POST" class="w-full">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-white bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg hover:from-blue-600 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                                <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                                </svg>
                                                <span class="hidden sm:inline">Copy Template</span>
                                                <span class="sm:hidden">Copy</span>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-20 flex justify-center">
                <div class="bg-white px-8 py-6 rounded-2xl shadow-xl border border-gray-100 backdrop-blur-sm">
                    {{ $templates->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20">
                <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">No templates available yet</h3>
                <p class="text-lg text-gray-600 mb-8 max-w-md mx-auto">Be the first to create a travel template for the community and inspire others!</p>
                <a href="{{ route('templates.create') }}"
                   class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-2xl hover:from-blue-600 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                    <svg class="w-5 h-5 mr-3 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create First Template
                </a>
            </div>
        @endif
        </div>
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Professional Grid Layout */
.templates-grid {
    display: grid !important;
    gap: 2rem !important;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)) !important;
}

@media (min-width: 640px) {
    .templates-grid {
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)) !important;
    }
}

@media (min-width: 1024px) {
    .templates-grid {
        grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)) !important;
    }
}

@media (min-width: 1280px) {
    .templates-grid {
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)) !important;
    }
}

@media (min-width: 1536px) {
    .templates-grid {
        grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)) !important;
    }
}

/* Custom scrollbar for better UX */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #2563eb, #7c3aed);
}

/* Smooth animations */
* {
    transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

/* Enhanced focus states */
.focus\:ring-2:focus {
    --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
    --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);
    box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000);
}
</style>
@endsection

@push('scripts')
<script>
function copyShareCode(shareCode) {
    navigator.clipboard.writeText(shareCode).then(function() {
        // Show success message
        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
        button.classList.add('text-green-600');

        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('text-green-600');
        }, 2000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        alert('Failed to copy share code');
    });
}
</script>
@endpush
