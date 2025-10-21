<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        <link rel="stylesheet" href="{{ asset('build/assets/app-DevpDCmt.css') }}">
        <script src="{{ asset('build/assets/app-DTybekOe.js') }}" defer></script>
    </head>
    <body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50">
        <div class="flex">
            <!-- Mobile sidebar overlay -->
            <div id="mobile-menu-overlay" class="fixed inset-0 z-40 md:hidden hidden" onclick="toggleMobileMenu()">
                <div class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>
            </div>

            <!-- Left Sidebar -->
            <div id="sidebar" class="hidden md:flex md:w-64 md:flex-col">
                <div class="flex flex-col flex-grow pt-5 bg-gray-800">
                    <!-- Logo -->
                    <div class="flex items-center flex-shrink-0 px-4">
                        <i class="fas fa-plane text-2xl text-teal-400 mr-3"></i>
                        <span class="text-xl font-bold text-white">Travel Planner</span>
                    </div>

                    <!-- Navigation -->
                    <nav class="mt-8 flex-1 px-2 space-y-1">
                        <a href="{{ route('dashboard') }}"
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-home mr-3 flex-shrink-0"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('travels.index') }}"
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('travels.*') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-map-marked-alt mr-3 flex-shrink-0"></i>
                            My Travels
                        </a>

                        <a href="{{ route('travels.create') }}"
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('travels.create') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-plus mr-3 flex-shrink-0"></i>
                            Create Travel
                        </a>


                        <a href="{{ route('profile.edit') }}"
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('profile.*') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-user mr-3 flex-shrink-0"></i>
                            Profile
                        </a>

                        @if(auth()->user()->role === 'admin')
                        <div class="pt-4">
                            <div class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</div>
                            <a href="{{ route('admin.index') }}"
                               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.*') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <i class="fas fa-cog mr-3 flex-shrink-0"></i>
                                Admin Panel
                            </a>
                        </div>
                        @endif
                    </nav>

                    <!-- User Profile -->
                    <div class="flex-shrink-0 flex border-t border-gray-700 p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <img class="h-8 w-8 rounded-full" src="{{ auth()->user()->profile_image_url }}" alt="{{ auth()->user()->name }}">
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Sidebar -->
            <div id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-800 md:hidden hidden">
                <div class="flex flex-col h-full">
                    <!-- Logo -->
                    <div class="flex items-center justify-between flex-shrink-0 px-4 py-5">
                        <div class="flex items-center">
                            <i class="fas fa-plane text-2xl text-teal-400 mr-3"></i>
                            <span class="text-xl font-bold text-white">Travel Planner</span>
                        </div>
                        <button onclick="toggleMobileMenu()" class="text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <!-- Navigation -->
                    <nav class="mt-8 flex-1 px-2 space-y-1">
                        <a href="{{ route('dashboard') }}"
                           onclick="toggleMobileMenu()"
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-home mr-3 flex-shrink-0"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('travels.index') }}"
                           onclick="toggleMobileMenu()"
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('travels.*') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-map-marked-alt mr-3 flex-shrink-0"></i>
                            My Travels
                        </a>

                        <a href="{{ route('travels.create') }}"
                           onclick="toggleMobileMenu()"
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('travels.create') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-plus mr-3 flex-shrink-0"></i>
                            Create Travel
                        </a>


                        <a href="{{ route('profile.edit') }}"
                           onclick="toggleMobileMenu()"
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('profile.*') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-user mr-3 flex-shrink-0"></i>
                            Profile
                        </a>

                        @if(auth()->user()->role === 'admin')
                        <div class="pt-4">
                            <div class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</div>
                            <a href="{{ route('admin.index') }}"
                               onclick="toggleMobileMenu()"
                               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.*') ? 'bg-teal-100 text-teal-900' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <i class="fas fa-cog mr-3 flex-shrink-0"></i>
                                Admin Panel
                            </a>
                        </div>
                        @endif
                    </nav>

                    <!-- User Profile -->
                    <div class="flex-shrink-0 flex border-t border-gray-700 p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <img class="h-8 w-8 rounded-full" src="{{ auth()->user()->profile_image_url }}" alt="{{ auth()->user()->name }}">
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex flex-col flex-1 overflow-hidden">
                <!-- Top Navigation -->
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16">
                            <div class="flex items-center">
                                <button onclick="toggleMobileMenu()" class="md:hidden text-gray-500 hover:text-gray-600 mr-4">
                                    <i class="fas fa-bars text-xl"></i>
                                </button>
                                <h1 class="text-lg sm:text-xl font-semibold text-gray-900 truncate">{{ $pageTitle ?? 'Dashboard' }}</h1>
                            </div>

                                        <div class="flex items-center space-x-2 sm:space-x-4">
                                            <!-- Notifications -->
                                            <div class="relative">
                                                <button onclick="toggleNotificationDropdown()" class="relative p-2 text-gray-600 hover:text-teal-600 transition-colors">
                                                    <i class="fas fa-bell text-xl"></i>
                                                    @if(auth()->user()->unreadNotifications()->count() > 0)
                                                        <span class="absolute -top-1 -right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                                                            {{ auth()->user()->unreadNotifications()->count() }}
                                                        </span>
                                                    @endif
                                                </button>

                                                <!-- Notification Dropdown -->
                                                <div id="notification-dropdown" class="origin-top-right absolute right-0 mt-2 w-80 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50 hidden" role="menu">
                                                    <div class="py-1">
                                                        <div class="px-4 py-2 border-b border-gray-200">
                                                            <h3 class="text-sm font-medium text-gray-900">Notifications</h3>
                                                        </div>
                                                        <div id="notification-list" class="max-h-96 overflow-y-auto">
                                                            @php
                                                                $notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->limit(10)->get();
                                                            @endphp
                                                            @forelse($notifications as $notification)
                                                                <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 {{ $notification->read ? '' : 'bg-blue-50' }}">
                                                                    <div class="flex items-start justify-between">
                                                                        <div class="flex-1">
                                                                            <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                                                                            <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                                                                            <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                                                        </div>
                                                                        @if(!$notification->read)
                                                                            <div class="ml-2">
                                                                                <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    @if($notification->type === 'travel_invitation')
                                                                        <div class="mt-2 flex space-x-2">
                                                                            <form method="POST" action="{{ route('notifications.accept', $notification) }}" class="inline">
                                                                                @csrf
                                                                                <button type="submit" class="text-xs bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700">Accept</button>
                                                                            </form>
                                                                            <form method="POST" action="{{ route('notifications.reject', $notification) }}" class="inline">
                                                                                @csrf
                                                                                <button type="submit" class="text-xs bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">Reject</button>
                                                                            </form>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @empty
                                                                <div class="px-4 py-8 text-center">
                                                                    <i class="fas fa-bell-slash text-2xl text-gray-400 mb-2"></i>
                                                                    <p class="text-sm text-gray-500">No notifications yet</p>
                                                                </div>
                                                            @endforelse
                                                        </div>
                                                        @if(auth()->user()->notifications()->count() > 10)
                                                            <div class="px-4 py-2 border-t border-gray-200">
                                                                <a href="{{ route('notifications.index') }}" class="text-sm text-teal-600 hover:text-teal-700 font-medium">See all notifications</a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Profile dropdown -->
                                            <div class="relative">
                                    <button class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500" onclick="toggleDropdown()">
                                        <span class="sr-only">Open user menu</span>
                                        <img class="h-8 w-8 rounded-full" src="{{ auth()->user()->profile_image_url }}" alt="{{ auth()->user()->name }}">
                                        <span class="hidden sm:block ml-2 text-gray-700">{{ auth()->user()->name }}</span>
                                    </button>

                                    <!-- Dropdown menu -->
                                    <div id="user-dropdown" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50 hidden" role="menu">
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Your Profile</a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Sign out</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

            <!-- Page Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                    <div class="container mx-auto px-4 sm:px-6 py-4 sm:py-8">
                        <!-- Flash Messages -->
                        @if(session('success'))
                        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-400"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-circle text-red-400"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        @yield('content')
                    </div>
            </main>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            const overlay = document.getElementById('mobile-menu-overlay');
            const sidebar = document.getElementById('mobile-sidebar');

            if (sidebar.classList.contains('hidden')) {
                sidebar.classList.remove('hidden');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('hidden');
                overlay.classList.add('hidden');
            }
        }

        function toggleDropdown() {
            const dropdown = document.getElementById('user-dropdown');
            dropdown.classList.toggle('hidden');
        }

        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notification-dropdown');
            dropdown.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const userDropdown = document.getElementById('user-dropdown');
            const notificationDropdown = document.getElementById('notification-dropdown');
            const button = event.target.closest('button');

            // Close user dropdown
            if (!button || !button.onclick || button.onclick.toString().indexOf('toggleDropdown') === -1) {
                userDropdown.classList.add('hidden');
            }

            // Close notification dropdown
            if (!button || !button.onclick || button.onclick.toString().indexOf('toggleNotificationDropdown') === -1) {
                notificationDropdown.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
    </body>
</html>
