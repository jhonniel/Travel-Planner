<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Travel Planner') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('build/assets/app-DevpDCmt.css') }}">
    <script src="{{ asset('build/assets/app-DTybekOe.js') }}" defer></script>

    <style>
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }

        .feature-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }


        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .stats-counter {
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <!-- Navigation -->
        <nav class="bg-white/90 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-plane text-white text-sm"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Travel Planner</span>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#features" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Features</a>
                        <a href="#how-it-works" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">How It Works</a>
                        <a href="#templates" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Templates</a>
                        <a href="#testimonials" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Reviews</a>
                    </div>

                    <!-- Auth Buttons -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}"
                           class="text-gray-600 hover:text-blue-600 transition-colors font-medium">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Get Started Free
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative overflow-hidden">
            <div class="hero-bg absolute inset-0"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
                <div class="text-center">
                    <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-medium mb-8">
                        <i class="fas fa-star mr-2"></i>
                        Trusted by {{ \App\Models\User::count() }}+ travelers worldwide
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-7xl font-bold text-white mb-6 leading-tight">
                        Plan Your Perfect
                        <span class="block gradient-text">Adventure</span>
                    </h1>

                    <p class="text-xl sm:text-2xl text-white/90 mb-12 max-w-4xl mx-auto leading-relaxed">
                        The ultimate travel planning platform that brings friends together.
                        Collaborate, track expenses, manage itineraries, and create unforgettable memories.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-6 justify-center mb-16">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-8 py-4 bg-white text-blue-600 text-lg font-bold rounded-2xl hover:bg-gray-50 transition-all duration-200 shadow-2xl hover:shadow-3xl transform hover:-translate-y-1">
                            <i class="fas fa-rocket mr-3"></i>
                            Start Planning Free
                        </a>
                        <a href="#features"
                           class="inline-flex items-center px-8 py-4 glass-effect text-white text-lg font-semibold rounded-2xl hover:bg-white/20 transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-star mr-3"></i>
                            Explore Features
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 max-w-3xl mx-auto">
                        <div class="text-center">
                            <div class="text-3xl sm:text-4xl font-bold text-white stats-counter">{{ \App\Models\User::count() }}</div>
                            <div class="text-white/80">Active Users</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl sm:text-4xl font-bold text-white stats-counter">{{ \App\Models\Travel::count() }}</div>
                            <div class="text-white/80">Trips Planned</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl sm:text-4xl font-bold text-white stats-counter">${{ number_format(\App\Models\Expense::sum('amount'), 0) }}</div>
                            <div class="text-white/80">Expenses Tracked</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Floating Elements -->
            <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full"></div>
            <div class="absolute top-40 right-20 w-16 h-16 bg-white/10 rounded-full"></div>
            <div class="absolute bottom-20 left-20 w-12 h-12 bg-white/10 rounded-full"></div>
            <div class="absolute top-60 left-1/4 w-8 h-8 bg-white/10 rounded-full"></div>
            <div class="absolute bottom-40 right-1/3 w-14 h-14 bg-white/10 rounded-full"></div>
            <div class="absolute top-80 right-10 w-6 h-6 bg-white/10 rounded-full"></div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-20 lg:py-32">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-6">
                        Everything You Need for
                        <span class="gradient-text">Perfect Travel Planning</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Powerful features designed to make travel planning effortless, collaborative, and fun.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Collaborative Planning -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-users text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Collaborative Planning</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Invite friends and family to collaborate on your travel plans. Share ideas, vote on activities, and plan together in real-time.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Role-based permissions</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Real-time collaboration</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Invite management</li>
                        </ul>
                    </div>

                    <!-- Smart Expense Tracking -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-calculator text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Smart Expense Tracking</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Track and split expenses effortlessly. Know exactly who owes what and keep your budget on track with automatic calculations.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Automatic expense splitting</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Real-time balance tracking</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Currency support</li>
                        </ul>
                    </div>

                    <!-- Smart Itineraries -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-route text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Smart Itineraries</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Create detailed itineraries with day-by-day planning. Never miss an important activity or reservation.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Time-based scheduling</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Image uploads</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Status tracking</li>
                        </ul>
                    </div>

                    <!-- Real-time Chat -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-comments text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Real-time Chat</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Stay connected with your travel group through integrated chat. Share updates and coordinate in real-time.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Instant messaging</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Message history</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Real-time notifications</li>
                        </ul>
                    </div>

                    <!-- Lending System -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-hand-holding-usd text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Lending & Borrowing</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Track personal loans and debts with friends. Record payments and get confirmation from lenders.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Payment confirmation</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Debt tracking</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Payment history</li>
                        </ul>
                    </div>

                    <!-- E-Wallet System -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-wallet text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">E-Wallet Integration</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Manage your travel finances with our integrated e-wallet system. Top up credits and track all expenses.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Credit management</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Admin approval</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Transaction history</li>
                        </ul>
                    </div>

                    <!-- Notification System -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-red-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-bell text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Smart Notifications</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Stay updated with intelligent notifications for travel updates, payment confirmations, and important reminders.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Real-time alerts</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Payment notifications</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Travel updates</li>
                        </ul>
                    </div>

                    <!-- Admin Dashboard -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-cogs text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Admin Dashboard</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Comprehensive admin panel for system management, user oversight, and platform customization.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>User management</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>System settings</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Custom branding</li>
                        </ul>
                    </div>

                    <!-- Responsive Design -->
                    <div class="feature-card bg-white rounded-3xl p-8 shadow-lg transform hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-cyan-500 to-cyan-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-mobile-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Responsive Design</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Access your travel plans anywhere, anytime. Our responsive design works perfectly on all devices.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Mobile optimized</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Tablet friendly</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Desktop ready</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Us Section -->
        <section class="py-20 lg:py-32 bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-6">
                        Why Choose <span class="gradient-text">Our Platform</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Experience the difference with our comprehensive travel planning solution designed for modern travelers.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-20">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-rocket text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Lightning Fast</h3>
                        <p class="text-gray-600">Quick loading times and instant updates for seamless planning</p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-shield-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Secure & Reliable</h3>
                        <p class="text-gray-600">Your data is protected with enterprise-grade security measures</p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-sync-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Real-time Sync</h3>
                        <p class="text-gray-600">Instant updates across all devices and team members</p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-r from-orange-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-heart text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">User-Friendly</h3>
                        <p class="text-gray-600">Intuitive design that makes travel planning enjoyable and easy</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="how-it-works" class="py-20 lg:py-32 bg-gradient-to-r from-gray-50 to-blue-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-6">
                        How It <span class="gradient-text">Works</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Get started in minutes and plan your perfect trip with friends.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-2xl font-bold text-white">1</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Create Your Trip</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Start by creating a new travel plan. Add destination, dates, and basic details. Upload a cover photo to make it special.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-2xl font-bold text-white">2</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Invite Collaborators</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Invite friends and family to join your trip. Set their roles as viewers or editors. They'll get notifications to join.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-2xl font-bold text-white">3</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Plan & Track</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Add itinerary items, track expenses, chat with your group, and manage everything in one place. Enjoy your trip!
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reviews Section -->
        <section id="testimonials" class="py-20 lg:py-32">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-6">
                        Loved by <span class="gradient-text">Travelers</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        See what our users have to say about their travel planning experience.
                    </p>
                </div>

                @php
                    $featuredReviews = \App\Models\Review::with('user')
                        ->approved()
                        ->featured()
                        ->orderBy('created_at', 'desc')
                        ->take(6)
                        ->get();

                    $averageRating = \App\Models\Review::getAverageRating();
                    $totalReviews = \App\Models\Review::getTotalReviews();
                @endphp

                @if($featuredReviews->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($featuredReviews as $review)
                            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <div class="flex items-center mb-6">
                                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                                        <span class="text-white font-bold">{{ strtoupper(substr($review->user->name, 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $review->user->name }}</h4>
                                        <p class="text-gray-600">{{ $review->created_at->format('M d, Y') }}</p>
                                    </div>
                                </div>
                                <p class="text-gray-600 leading-relaxed mb-4">
                                    "{{ $review->comment ?: 'Great travel planning system!' }}"
                                </p>
                                <div class="flex text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Review Statistics -->
                    <div class="mt-16 text-center">
                        <div class="inline-flex items-center space-x-8 bg-white rounded-2xl p-8 shadow-lg">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-gray-900">{{ number_format($averageRating, 1) }}/5</div>
                                <div class="text-gray-600">Average Rating</div>
                                <div class="flex justify-center mt-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($averageRating))
                                            <i class="fas fa-star text-yellow-400"></i>
                                        @elseif($i - 0.5 <= $averageRating)
                                            <i class="fas fa-star-half-alt text-yellow-400"></i>
                                        @else
                                            <i class="far fa-star text-gray-300"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <div class="w-px h-16 bg-gray-200"></div>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-gray-900">{{ $totalReviews }}</div>
                                <div class="text-gray-600">Total Reviews</div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Fallback static reviews when no reviews exist -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="bg-white rounded-3xl p-8 shadow-lg">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center mr-4">
                                    <span class="text-white font-bold">SJ</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">Sarah Johnson</h4>
                                    <p class="text-gray-600">Travel Blogger</p>
                                </div>
                            </div>
                            <p class="text-gray-600 leading-relaxed mb-4">
                                "This platform made planning our group trip to Europe so much easier. The expense tracking feature saved us hours of calculations!"
                            </p>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>

                        <div class="bg-white rounded-3xl p-8 shadow-lg">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center mr-4">
                                    <span class="text-white font-bold">MC</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">Mike Chen</h4>
                                    <p class="text-gray-600">Adventure Seeker</p>
                                </div>
                            </div>
                            <p class="text-gray-600 leading-relaxed mb-4">
                                "The real-time chat and collaboration features are amazing. We could plan our entire backpacking trip together seamlessly."
                            </p>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>

                        <div class="bg-white rounded-3xl p-8 shadow-lg">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                                    <span class="text-white font-bold">ER</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">Emma Rodriguez</h4>
                                    <p class="text-gray-600">Family Traveler</p>
                                </div>
                            </div>
                            <p class="text-gray-600 leading-relaxed mb-4">
                                "Perfect for family trips! The lending system helped us track who paid for what, and the itinerary feature kept us organized."
                            </p>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Travel Templates Section -->
        <section id="templates" class="py-16 lg:py-24 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                        Ready-Made Travel Templates
                    </h2>
                    <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                        Get inspired by our community's travel experiences. Copy any template to start planning your own adventure!
                    </p>
                </div>

                @php
                    $featuredTemplates = \App\Models\TravelTemplate::with('user')
                        ->public()
                        ->orderBy('is_featured', 'desc')
                        ->orderBy('copy_count', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->take(6)
                        ->get();
                @endphp

                @if($featuredTemplates->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($featuredTemplates as $template)
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                                <!-- Template Image -->
                                <div class="h-48 bg-gray-100 relative overflow-hidden">
                                    @if($template->image_path)
                                        <img src="{{ asset('storage/' . $template->image_path) }}"
                                             alt="{{ $template->title }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="absolute inset-0 flex items-center justify-center bg-gray-100">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </div>
                                    @endif

                                    <!-- Featured Badge -->
                                    <div class="absolute top-3 left-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                            Featured
                                        </span>
                                    </div>

                                    <!-- Copy Count -->
                                    <div class="absolute top-3 right-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-black bg-opacity-75 text-white">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $template->copy_count }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Template Content -->
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                        {{ $template->title }}
                                    </h3>

                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                        {{ $template->description ?: 'No description provided.' }}
                                    </p>

                                    <!-- Template Details -->
                                    <div class="space-y-2 mb-4">
                                        <div class="flex items-center text-sm text-gray-600">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            <span class="truncate">{{ $template->destination }}</span>
                                        </div>

                                        <div class="flex items-center text-sm text-gray-600">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>{{ $template->start_date->format('M d') }} - {{ $template->end_date->format('M d, Y') }}</span>
                                        </div>

                                        <div class="flex items-center text-sm text-gray-600">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span>{{ $template->duration }} {{ Str::plural('day', $template->duration) }}</span>
                                        </div>

                                        <div class="flex items-center text-sm text-gray-600">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                            </svg>
                                            <span>{{ $template->formatted_budget }}</span>
                                        </div>
                                    </div>

                                    <!-- Creator Info -->
                                    <div class="flex items-center mb-4">
                                        <img src="{{ $template->user->profile_image_url }}"
                                             alt="{{ $template->user->name }}"
                                             class="w-6 h-6 rounded-full mr-2">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $template->user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $template->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex space-x-2">
                                        <a href="{{ route('templates.show', $template) }}"
                                           class="flex-1 inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            View
                                        </a>

                                        @auth
                                        <form action="{{ route('templates.copy', $template) }}" method="POST" class="flex-1">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                                </svg>
                                                Copy
                                            </button>
                                        </form>
                                        @else
                                        <a href="{{ route('login') }}"
                                           class="flex-1 inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                            </svg>
                                            Copy
                                        </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- View All Templates Button -->
                    <div class="text-center mt-8">
                        @auth
                            <a href="{{ route('templates.index') }}"
                               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                View My Templates
                            </a>
                        @else
                            <a href="{{ route('templates.discover') }}"
                               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Discover All Templates
                            </a>
                        @endauth
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No templates available yet</h3>
                        <p class="text-gray-600 mb-6">Be the first to create a travel template for the community!</p>
                        @auth
                        <a href="{{ route('templates.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Create First Template
                        </a>
                        @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            Join to Create Templates
                        </a>
                        @endauth
                    </div>
                @endif
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 lg:py-32">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 rounded-3xl p-12 lg:p-16 text-center">
                    <h2 class="text-4xl sm:text-5xl font-bold text-white mb-6">
                        Ready to Plan Your Next Adventure?
                    </h2>
                    <p class="text-xl text-white/90 mb-8 max-w-3xl mx-auto">
                        Join thousands of travelers who are already planning their dream trips with us.
                        Start your journey today and create unforgettable memories.
                    </p>
                    <div class="inline-flex items-center px-6 py-3 bg-white/20 backdrop-blur-sm rounded-full text-white text-lg font-semibold mb-12">
                        <i class="fas fa-gift mr-3"></i>
                        Completely Free - No Hidden Costs!
                    </div>
                    <div class="flex flex-col sm:flex-row gap-6 justify-center">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-8 py-4 bg-white text-blue-600 text-lg font-bold rounded-2xl hover:bg-gray-50 transition-all duration-200 shadow-2xl hover:shadow-3xl transform hover:-translate-y-1">
                            <i class="fas fa-plane mr-3"></i>
                            Get Started Free
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-8 py-4 glass-effect text-white text-lg font-semibold rounded-2xl hover:bg-white/20 transition-all duration-200">
                            <i class="fas fa-sign-in-alt mr-3"></i>
                            Sign In
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-plane text-white"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">Travel Planner</span>
                        </div>
                        <p class="text-gray-400 mb-6 max-w-md">
                            The ultimate travel planning platform that brings friends together.
                            Plan, collaborate, and create unforgettable memories.
                        </p>
                        <div class="flex space-x-4">
                            @php
                                $facebookUrl = \App\Models\SystemSetting::get('social_facebook_url', '');
                                $twitterUrl = \App\Models\SystemSetting::get('social_twitter_url', '');
                                $instagramUrl = \App\Models\SystemSetting::get('social_instagram_url', '');
                                $youtubeUrl = \App\Models\SystemSetting::get('social_youtube_url', '');
                                $linkedinUrl = \App\Models\SystemSetting::get('social_linkedin_url', '');
                                $tiktokUrl = \App\Models\SystemSetting::get('social_tiktok_url', '');
                            @endphp

                            @if($twitterUrl)
                                <a href="{{ $twitterUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-gray-700 transition-colors">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            @endif

                            @if($facebookUrl)
                                <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-gray-700 transition-colors">
                                    <i class="fab fa-facebook"></i>
                                </a>
                            @endif

                            @if($instagramUrl)
                                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-gray-700 transition-colors">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif

                            @if($linkedinUrl)
                                <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-gray-700 transition-colors">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            @endif

                            @if($youtubeUrl)
                                <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-gray-700 transition-colors">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif

                            @if($tiktokUrl)
                                <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-gray-700 transition-colors">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            @endif

                            @if(!$facebookUrl && !$twitterUrl && !$instagramUrl && !$youtubeUrl && !$linkedinUrl && !$tiktokUrl)
                                <p class="text-gray-500 text-sm">No social media links configured</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-white mb-6">Product</h3>
                        <ul class="space-y-3">
                            <li><a href="#features" class="text-gray-400 hover:text-white transition-colors">Features</a></li>
                            <li><a href="#how-it-works" class="text-gray-400 hover:text-white transition-colors">How It Works</a></li>
                            <li><a href="#testimonials" class="text-gray-400 hover:text-white transition-colors">Reviews</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">API</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-white mb-6">Support</h3>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Help Center</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Contact Us</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Status</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Community</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-800 pt-8">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <p class="text-gray-400 text-sm">
                            © {{ date('Y') }} Travel Planner. All rights reserved.
                        </p>
                        <div class="flex space-x-6 mt-4 md:mt-0">
                            <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Privacy Policy</a>
                            <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Terms of Service</a>
                            <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Cookie Policy</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Counter animation
        function animateCounters() {
            const counters = document.querySelectorAll('.stats-counter');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent.replace(/[^\d]/g, ''));
                const increment = target / 100;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }

                    if (counter.textContent.includes('+')) {
                        counter.textContent = Math.floor(current).toLocaleString() + '+';
                    } else if (counter.textContent.includes('$')) {
                        counter.textContent = '$' + Math.floor(current).toLocaleString() + '+';
                    } else {
                        counter.textContent = Math.floor(current).toLocaleString();
                    }
                }, 20);
            });
        }

        // Intersection Observer for counter animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        });

        const statsSection = document.querySelector('.stats-counter');
        if (statsSection) {
            observer.observe(statsSection);
        }
    </script>
</body>
</html>
