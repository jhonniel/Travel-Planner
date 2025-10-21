<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Travel Planner') }} - Plan Your Perfect Adventure</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('build/assets/app-DevpDCmt.css') }}">
    <script src="{{ asset('build/assets/app-DTybekOe.js') }}" defer></script>

    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .parallax-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-plane text-2xl text-blue-600 mr-3"></i>
                    <span class="text-xl font-bold text-gray-900">Travel Planner</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-blue-600 transition-colors">Home</a>
                    <a href="#features" class="text-gray-700 hover:text-blue-600 transition-colors">Features</a>
                    <a href="#gallery" class="text-gray-700 hover:text-blue-600 transition-colors">Gallery</a>
                    <a href="#suggestions" class="text-gray-700 hover:text-blue-600 transition-colors">Destinations</a>
                    <a href="#contact" class="text-gray-700 hover:text-blue-600 transition-colors">Contact</a>
                </div>

                <div class="flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Sign Up</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Dashboard</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        @if($heroImages->count() > 0)
            <div class="absolute inset-0 parallax-bg" style="background-image: url('{{ $heroImages->first()->image_url }}');"></div>
        @else
            <div class="absolute inset-0 hero-gradient"></div>
        @endif

        <div class="absolute inset-0 bg-black/40"></div>

        <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-bold mb-6 text-shadow">
                Plan Your Perfect
                <span class="text-yellow-400">Adventure</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-shadow">
                Create, collaborate, and track your travel experiences with our comprehensive travel planning platform
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @guest
                    <a href="{{ route('register') }}" class="bg-yellow-500 text-black px-8 py-4 rounded-lg text-lg font-semibold hover:bg-yellow-400 transition-colors hover-scale">
                        <i class="fas fa-rocket mr-2"></i>
                        Start Planning Now
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="bg-yellow-500 text-black px-8 py-4 rounded-lg text-lg font-semibold hover:bg-yellow-400 transition-colors hover-scale">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Go to Dashboard
                    </a>
                @endguest
                <a href="#features" class="glass-effect text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white/20 transition-colors hover-scale">
                    <i class="fas fa-play mr-2"></i>
                    Learn More
                </a>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce">
            <i class="fas fa-chevron-down text-2xl"></i>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose Travel Planner?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Everything you need to plan, organize, and enjoy your perfect trip in one place
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-lg hover-scale">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-route text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Smart Itinerary Planning</h3>
                    <p class="text-gray-600">Create detailed day-by-day itineraries with activities, locations, and timing all organized perfectly.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg hover-scale">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-users text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Team Collaboration</h3>
                    <p class="text-gray-600">Invite friends and family to collaborate on your travel plans with real-time updates and group chat.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg hover-scale">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-dollar-sign text-2xl text-yellow-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Expense Tracking</h3>
                    <p class="text-gray-600">Track individual and group expenses with automatic budget calculations and sharing features.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg hover-scale">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-camera text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Photo Memories</h3>
                    <p class="text-gray-600">Upload and organize your travel photos with captions and location tags for lasting memories.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg hover-scale">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Budget Management</h3>
                    <p class="text-gray-600">Set budgets, track spending, and get insights on your travel expenses with visual analytics.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg hover-scale">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-2xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Mobile Friendly</h3>
                    <p class="text-gray-600">Access your travel plans anywhere with our responsive design that works on all devices.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Travel Gallery</h2>
                <p class="text-xl text-gray-600">Discover amazing destinations and get inspired for your next adventure</p>
            </div>

            @if($galleryImages->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($galleryImages as $image)
                        <div class="group relative overflow-hidden rounded-xl shadow-lg hover-scale">
                            <img src="{{ $image->image_url }}" alt="{{ $image->title }}" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="absolute bottom-4 left-4 right-4 text-white">
                                    <h3 class="font-semibold text-lg">{{ $image->title }}</h3>
                                    @if($image->destination)
                                        <p class="text-sm opacity-90">{{ $image->destination }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-images text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600">Gallery coming soon</h3>
                    <p class="text-gray-500">Amazing travel photos will be displayed here</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Destination Suggestions Section -->
    <section id="suggestions" class="py-20 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Popular Destinations</h2>
                <p class="text-xl text-blue-100">Get inspired by these amazing travel destinations</p>
            </div>

            @if($suggestionImages->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($suggestionImages as $image)
                        <div class="bg-white rounded-xl shadow-xl overflow-hidden hover-scale">
                            <div class="relative">
                                <img src="{{ $image->image_url }}" alt="{{ $image->title }}" class="w-full h-48 object-cover">
                                @if($image->price)
                                    <div class="absolute top-4 right-4 bg-yellow-500 text-black px-3 py-1 rounded-full text-sm font-semibold">
                                        From {{ $image->formatted_price }}
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $image->title }}</h3>
                                @if($image->destination)
                                    <p class="text-gray-600 mb-3">{{ $image->destination }}</p>
                                @endif
                                @if($image->description)
                                    <p class="text-gray-500 text-sm mb-4">{{ Str::limit($image->description, 100) }}</p>
                                @endif
                                <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i>
                                    Add to My Travels
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-map-marked-alt text-6xl text-blue-200 mb-4"></i>
                    <h3 class="text-xl font-semibold text-white">Destinations coming soon</h3>
                    <p class="text-blue-100">Amazing destination suggestions will be displayed here</p>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-white mb-6">Ready to Start Your Adventure?</h2>
            <p class="text-xl text-gray-300 mb-8">
                Join thousands of travelers who are already planning their perfect trips with Travel Planner
            </p>
            @guest
                <a href="{{ route('register') }}" class="bg-yellow-500 text-black px-8 py-4 rounded-lg text-lg font-semibold hover:bg-yellow-400 transition-colors hover-scale inline-block">
                    <i class="fas fa-rocket mr-2"></i>
                    Get Started Free
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="bg-yellow-500 text-black px-8 py-4 rounded-lg text-lg font-semibold hover:bg-yellow-400 transition-colors hover-scale inline-block">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Go to Dashboard
                </a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-plane text-2xl text-blue-400 mr-3"></i>
                        <span class="text-xl font-bold">Travel Planner</span>
                    </div>
                    <p class="text-gray-400">Plan your perfect adventure with our comprehensive travel planning platform.</p>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Features</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Itinerary Planning</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Expense Tracking</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Team Collaboration</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Photo Gallery</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Support</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Connect</h3>
                    <div class="flex space-x-4">
                        @php
                            $facebookUrl = \App\Models\SystemSetting::get('social_facebook_url', '');
                            $twitterUrl = \App\Models\SystemSetting::get('social_twitter_url', '');
                            $instagramUrl = \App\Models\SystemSetting::get('social_instagram_url', '');
                            $youtubeUrl = \App\Models\SystemSetting::get('social_youtube_url', '');
                            $linkedinUrl = \App\Models\SystemSetting::get('social_linkedin_url', '');
                            $tiktokUrl = \App\Models\SystemSetting::get('social_tiktok_url', '');
                        @endphp

                        @if($facebookUrl)
                            <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors">
                                <i class="fab fa-facebook text-xl"></i>
                            </a>
                        @endif

                        @if($twitterUrl)
                            <a href="{{ $twitterUrl }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors">
                                <i class="fab fa-twitter text-xl"></i>
                            </a>
                        @endif

                        @if($instagramUrl)
                            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors">
                                <i class="fab fa-instagram text-xl"></i>
                            </a>
                        @endif

                        @if($youtubeUrl)
                            <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors">
                                <i class="fab fa-youtube text-xl"></i>
                            </a>
                        @endif

                        @if($linkedinUrl)
                            <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors">
                                <i class="fab fa-linkedin text-xl"></i>
                            </a>
                        @endif

                        @if($tiktokUrl)
                            <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors">
                                <i class="fab fa-tiktok text-xl"></i>
                            </a>
                        @endif

                        @if(!$facebookUrl && !$twitterUrl && !$instagramUrl && !$youtubeUrl && !$linkedinUrl && !$tiktokUrl)
                            <p class="text-gray-500 text-sm">No social media links configured</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Travel Planner. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Smooth scrolling script -->
    <script>
        // Smooth scrolling for navigation links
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

        // Parallax effect for hero background
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.parallax-bg');
            if (parallax) {
                const speed = scrolled * 0.5;
                parallax.style.transform = `translateY(${speed}px)`;
            }
        });
    </script>
</body>
</html>
