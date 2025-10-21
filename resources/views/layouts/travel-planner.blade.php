<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {!! \App\Helpers\ThemeHelper::getThemeDataAttribute() !!} class="{{ \App\Helpers\ThemeHelper::getThemeClasses() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Permissions-Policy" content="unload=*">
    <meta http-equiv="Feature-Policy" content="unload 'self' 'unsafe-inline' 'unsafe-eval' *">

    <!-- Suppress Permissions Policy violations -->
    <script>
        // Suppress unload permission violations
        const originalConsoleWarn = console.warn;
        console.warn = function(...args) {
            const message = args.join(' ');
            if (message.includes('Permissions policy violation') && message.includes('unload')) {
                return; // Suppress this specific warning
            }
            originalConsoleWarn.apply(console, args);
        };
    </script>

    <title>{{ \App\Models\SystemSetting::getSystemName() }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Dynamic Favicon -->
    @if(\App\Models\SystemSetting::getSystemIcon())
    <link rel="icon" type="image/x-icon" href="{{ \App\Models\SystemSetting::getSystemIcon() }}">
    @endif

    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('build/assets/app-DevpDCmt.css') }}">
    <script src="{{ asset('build/assets/app-DTybekOe.js') }}" defer></script>

    <!-- Theme CSS Variables -->
    <style>
        :root {
            /* Light Theme Variables */
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-tertiary: #f1f5f9;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-primary: #e2e8f0;
            --border-secondary: #cbd5e1;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --accent-primary: #0ea5e9;
            --accent-secondary: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --error: #ef4444;
        }

        [data-theme="dark"] {
            /* Dark Theme Variables */
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-tertiary: #334155;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --border-primary: #334155;
            --border-secondary: #475569;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.3);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.4), 0 2px 4px -2px rgb(0 0 0 / 0.4);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.4), 0 4px 6px -4px rgb(0 0 0 / 0.4);
            --accent-primary: #38bdf8;
            --accent-secondary: #22d3ee;
            --success: #34d399;
            --warning: #fbbf24;
            --error: #f87171;
        }

        /* Theme-aware utility classes */
        .theme-bg-primary { background-color: var(--bg-primary); }
        .theme-bg-secondary { background-color: var(--bg-secondary); }
        .theme-bg-tertiary { background-color: var(--bg-tertiary); }
        .theme-text-primary { color: var(--text-primary); }
        .theme-text-secondary { color: var(--text-secondary); }
        .theme-text-muted { color: var(--text-muted); }
        .theme-border-primary { border-color: var(--border-primary); }
        .theme-border-secondary { border-color: var(--border-secondary); }
        .theme-shadow-sm { box-shadow: var(--shadow-sm); }
        .theme-shadow-md { box-shadow: var(--shadow-md); }
        .theme-shadow-lg { box-shadow: var(--shadow-lg); }

        /* Smooth theme transitions */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }

        /* Mobile-friendly dropdown positioning */
        @media (max-width: 640px) {
            #theme-dropdown {
                right: -0.5rem;
                width: 10rem;
            }

            #notification-dropdown {
                right: 0;
                width: calc(100vw - 2rem);
                max-width: 20rem;
            }
        }

        /* Navigation bar full width utilization */
        .nav-container {
            width: 100%;
            max-width: none;
        }

        /* Responsive navigation spacing */
        @media (max-width: 640px) {
            .nav-container {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
        }

        @media (min-width: 641px) and (max-width: 1024px) {
            .nav-container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        @media (min-width: 1025px) {
            .nav-container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        /* Ensure full width utilization */
        .nav-header {
            width: 100vw;
            margin-left: calc(-50vw + 50%);
        }

                /* Better spacing for navigation elements */
                .nav-left {
                    flex: 1;
                    display: flex;
                    align-items: center;
                    min-width: 0;
                }

                .nav-right {
                    flex-shrink: 0;
                    display: flex;
                    align-items: center;
                }

        /* Touch-friendly button sizing */
        @media (max-width: 640px) {
            #theme-toggle-button,
            #notification-button {
                min-height: 2.5rem;
                min-width: 2.5rem;
            }
        }

        /* Ensure dropdowns don't get cut off on small screens */
        .relative {
            position: relative;
        }

        /* Mobile dropdown positioning */
        @media (max-width: 480px) {
            #theme-dropdown {
                right: -1rem;
                left: auto;
            }

            #notification-dropdown {
                right: -0.5rem;
                left: auto;
            }
        }

        /* Collapsible Sidebar Styles */
        .sidebar-collapsed {
            width: 4rem !important;
        }

        .sidebar-collapsed .sidebar-text {
            opacity: 0;
            transform: translateX(-10px);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .sidebar-text {
            opacity: 1;
            transform: translateX(0);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .sidebar-collapsed .sidebar-toggle-icon {
            transform: rotate(180deg);
        }

        /* Hide collapse button when sidebar is collapsed */
        .sidebar-collapsed #sidebar-collapse {
            display: none !important;
        }

        /* Hide expand button by default */
        #sidebar-toggle {
            display: none !important;
        }

        /* Show expand button only when sidebar is collapsed */
        .sidebar-collapsed #sidebar-toggle {
            display: flex !important;
        }

        .sidebar-collapsed #sidebar-toggle i {
            margin-right: 0 !important;
            font-size: 1.25rem;
            color: white;
        }

        /* Add a subtle border to indicate the collapsed sidebar is interactive */
        .sidebar-collapsed {
            border-right: 2px solid rgba(59, 130, 246, 0.2);
            cursor: pointer;
        }

        .sidebar-collapsed:hover {
            border-right-color: rgba(59, 130, 246, 0.4);
            background-color: rgba(59, 130, 246, 0.02);
        }

        /* Keep original background for collapsed sidebar */
        .sidebar-collapsed .sidebar-bg {
            background: inherit !important;
        }

        /* Hide logo text and center logo icon when collapsed */
        .sidebar-collapsed .sidebar-text {
            display: none !important;
        }

        .sidebar-collapsed .flex.items-center.justify-between {
            justify-content: center !important;
        }

        .sidebar-collapsed .flex.items-center.justify-between > div:first-child {
            justify-content: center !important;
        }

        /* Ensure logo icon is visible and centered when collapsed */
        .sidebar-collapsed .flex.items-center.justify-between > div:first-child i {
            margin-right: 0 !important;
            color: #3b82f6 !important;
            font-size: 1.5rem !important;
        }

        .sidebar-collapsed .flex.items-center.justify-between > div:first-child img {
            margin-right: 0 !important;
        }

        /* Tooltip for collapsed sidebar */
        .sidebar-collapsed .nav-item {
            position: relative;
            justify-content: center;
            padding: 0.75rem 0.5rem;
            margin: 0.25rem 0.5rem;
            border-radius: 0.5rem;
            background-color: transparent;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-collapsed .nav-item:hover {
            background-color: rgba(59, 130, 246, 0.1);
        }

        .sidebar-collapsed .nav-item:hover i {
            color: #6b7280;
        }

        /* Profile section responsive styles for collapsed sidebar */
        .sidebar-collapsed .flex-shrink-0 {
            padding: 0.5rem;
        }

        .sidebar-collapsed .flex-shrink-0 .flex {
            justify-content: center;
        }

        .sidebar-collapsed .flex-shrink-0 .ml-3 {
            display: none;
        }

        .sidebar-collapsed .flex-shrink-0 .fa-chevron-down {
            display: none;
        }

        .sidebar-collapsed .flex-shrink-0 img {
            width: 2rem;
            height: 2rem;
            margin: 0 auto;
        }

        .sidebar-collapsed .flex-shrink-0 button {
            width: 100%;
            justify-content: center;
            padding: 0.5rem;
        }

        .sidebar-collapsed .flex-shrink-0 button:hover {
            background-color: rgba(59, 130, 246, 0.1);
        }

        /* Profile tooltip for collapsed state */
        .sidebar-collapsed .flex-shrink-0 button::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            margin-left: 0.5rem;
            padding: 0.5rem 0.75rem;
            background-color: #1f2937;
            color: white;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s, visibility 0.2s;
            z-index: 1000;
            pointer-events: none;
        }

        .sidebar-collapsed .flex-shrink-0 button:hover::after {
            opacity: 1;
            visibility: visible;
        }

        /* Fix dropdown positioning for collapsed sidebar */
        .sidebar-collapsed .flex-shrink-0 .absolute {
            left: 100%;
            right: auto;
            bottom: auto;
            top: 0;
            margin-left: 0.5rem;
            margin-bottom: 0;
            min-width: 200px;
        }

        .sidebar-collapsed .flex-shrink-0 .absolute::before {
            content: '';
            position: absolute;
            left: -0.5rem;
            top: 1rem;
            width: 0;
            height: 0;
            border-top: 0.5rem solid transparent;
            border-bottom: 0.5rem solid transparent;
            border-right: 0.5rem solid #ffffff;
            z-index: 1001;
        }

        .sidebar-collapsed .flex-shrink-0 .absolute.dark\\:bg-gray-800::before {
            border-right-color: #1f2937;
        }

        /* Ensure dropdown is visible and properly styled */
        .sidebar-collapsed .flex-shrink-0 .absolute {
            z-index: 9999 !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 1px solid #e5e7eb;
        }

        .sidebar-collapsed .flex-shrink-0 .absolute.dark\\:bg-gray-800 {
            border-color: #374151;
        }

        .sidebar-collapsed .nav-item i {
            margin-right: 0 !important;
            font-size: 1.25rem;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Adjust navigation container for collapsed state */
        .sidebar-collapsed nav {
            margin-top: 0;
            padding: 0.5rem 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sidebar-collapsed .nav-item:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: #1f2937;
            color: white;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            white-space: nowrap;
            z-index: 50;
            margin-left: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Responsive improvements */
        @media (max-width: 1024px) {
            #desktop-sidebar {
                display: none !important;
            }
        }

        /* Ensure mobile menu button is hidden on desktop */
        @media (min-width: 1024px) {
            #mobile-menu-button {
                display: none !important;
                visibility: hidden !important;
            }
        }

        /* Ensure mobile menu button is visible on mobile/tablet */
        @media (max-width: 1023px) {
            #mobile-menu-button {
                display: block !important;
                visibility: visible !important;
            }
        }

        /* Better mobile navigation */
        @media (max-width: 640px) {
            .nav-container {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            .nav-left {
                flex: 1;
                min-width: 0;
            }

            .nav-right {
                flex-shrink: 0;
            }
        }
    </style>

    <style>
        .sidebar-gradient {
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
        }
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .card-shadow-lg {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .nav-item {
            transition: all 0.2s ease-in-out;
        }
        .nav-item:hover {
            transform: translateX(4px);
        }
        .status-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
        }
        .metric-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .metric-card-green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        .metric-card-orange {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .metric-card-blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .hover-lift {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Professional Table Styling */
        .table-row-hover:hover {
            background-color: #f9fafb;
        }

        /* Notification Badge */
        .notification-badge {
            background-color: #ef4444;
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.125rem 0.375rem;
            border-radius: 9999px;
            min-width: 1.25rem;
            text-align: center;
        }

        /* Professional Button Styles */
        .btn-primary {
            background-color: #3b82f6;
            color: white;
            transition: all 0.2s ease-in-out;
        }
        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-success {
            background-color: #10b981;
            color: white;
            transition: all 0.2s ease-in-out;
        }
        .btn-success:hover {
            background-color: #059669;
        }

        .btn-warning {
            background-color: #f59e0b;
            color: white;
            transition: all 0.2s ease-in-out;
        }
        .btn-warning:hover {
            background-color: #d97706;
        }

        /* Sidebar Active State */
        .sidebar-active {
            background-color: #fbbf24;
            color: #1f2937;
        }

        /* Professional Input Styles */
        .input-professional {
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            transition: all 0.2s ease-in-out;
        }
        .input-professional:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Chat specific styles */
        .message-item {
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Professional UI Enhancements */
        .line-clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
        }

        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .line-clamp-3 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }

        /* Enhanced Card Hover Effects */
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Professional Gradient Backgrounds */
        .gradient-bg-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .gradient-bg-secondary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .gradient-bg-success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        /* Enhanced Button Styles */
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Professional Spacing */
        .section-spacing {
            margin-bottom: 2rem;
        }

        @media (min-width: 768px) {
            .section-spacing {
                margin-bottom: 3rem;
            }
        }

        @media (min-width: 1024px) {
            .section-spacing {
                margin-bottom: 4rem;
            }
        }

        /* Enhanced Typography */
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Professional Shadows */
        .shadow-professional {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .shadow-professional-lg {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .shadow-professional-xl {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .chat-container {
            scrollbar-width: thin;
            scrollbar-color: #c1c1c1 #f1f1f1;
        }

        .chat-container::-webkit-scrollbar {
            width: 6px;
        }

        .chat-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .chat-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .chat-container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">
    <div class="flex h-screen">
        @auth
        <!-- Mobile Sidebar Overlay -->
        <div class="fixed inset-0 z-40 lg:hidden hidden" id="mobile-sidebar-overlay">
            <div class="fixed inset-0 bg-gray-600 bg-opacity-75" id="mobile-sidebar-backdrop"></div>

            <!-- Mobile Sidebar -->
            <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 shadow-xl transform -translate-x-full transition-transform duration-300 ease-in-out" id="mobile-sidebar">
                <div class="flex flex-col h-full">
                    <!-- Mobile Sidebar Header -->
                    <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            @if(\App\Models\SystemSetting::getSystemLogo())
                                <img src="{{ \App\Models\SystemSetting::getSystemLogo() }}" alt="{{ \App\Models\SystemSetting::getSystemName() }}" class="h-8 w-auto mr-3">
                            @else
                                <i class="fas fa-plane text-2xl text-blue-600 mr-3"></i>
                            @endif
                            <span class="text-xl font-bold text-gray-900 dark:text-white">{{ \App\Models\SystemSetting::getSystemName() }}</span>
                        </div>
                        <button class="p-2 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700" id="mobile-sidebar-close">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <!-- Mobile Navigation -->
                    <nav class="flex-1 px-2 py-4 space-y-1">
                        @auth
                            <a href="{{ route('dashboard') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-home mr-3 flex-shrink-0"></i>
                                Dashboard
                            </a>

                            <a href="{{ route('travels.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('travels.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-map-marked-alt mr-3 flex-shrink-0"></i>
                                My Travels
                            </a>

                            <a href="{{ route('templates.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('templates.index') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-copy mr-3 flex-shrink-0"></i>
                                My Templates
                            </a>

                            <a href="{{ route('templates.redeem') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('templates.redeem') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-gift mr-3 flex-shrink-0"></i>
                                Redeem Template
                            </a>

                            <a href="{{ route('wallet.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('wallet.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-wallet mr-3 flex-shrink-0"></i>
                                My Wallet
                            </a>

                            <a href="{{ route('lending.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('lending.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-hand-holding-usd mr-3 flex-shrink-0"></i>
                                Lending & Borrowing
                            </a>
                        @endauth

                        <!-- Public navigation items -->
                        <a href="{{ route('templates.discover') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('templates.discover') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                            <i class="fas fa-compass mr-3 flex-shrink-0"></i>
                            Discover Templates
                        </a>

                        @guest
                            <a href="{{ route('login') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white">
                                <i class="fas fa-sign-in-alt mr-3 flex-shrink-0"></i>
                                Sign In
                            </a>

                            <a href="{{ route('register') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white">
                                <i class="fas fa-user-plus mr-3 flex-shrink-0"></i>
                                Create Account
                            </a>
                        @endguest

                        @if(auth()->check() && auth()->user()->isAdmin())
                        <div class="pt-4">
                            <div class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</div>
                            <a href="{{ route('admin.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.index') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-tachometer-alt mr-3 flex-shrink-0"></i>
                                Admin Dashboard
                            </a>
                            <a href="{{ route('admin.users') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.users') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-users mr-3 flex-shrink-0"></i>
                                Manage Users
                            </a>
                            <a href="{{ route('admin.travels') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.travels') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-map-marked-alt mr-3 flex-shrink-0"></i>
                                Manage Travels
                            </a>
                            <a href="{{ route('admin.currency.settings') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.currency.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-coins mr-3 flex-shrink-0"></i>
                                Currency Settings
                            </a>
                            <a href="{{ route('admin.wallet.index') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.wallet.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-wallet mr-3 flex-shrink-0"></i>
                                Wallet Management
                            </a>
                            <a href="{{ route('admin.settings') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.settings*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                <i class="fas fa-cog mr-3 flex-shrink-0"></i>
                                System Settings
                            </a>
                        </div>
                        @endif
                    </nav>

                    @if(auth()->check())
                    <!-- Mobile Profile Section -->
                    <div class="flex-shrink-0 border-t border-gray-200 dark:border-gray-700 p-4">
                        <div class="relative">
                            <!-- Profile Button -->
                            <button class="w-full flex items-center justify-between p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" id="mobile-sidebar-user-menu-button" aria-expanded="false" aria-haspopup="true">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <img class="h-8 w-8 rounded-full" src="{{ auth()->user()->profile_image_url }}" alt="{{ auth()->user()->name }}">
                                    </div>
                                    <div class="ml-3 text-left">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform" id="mobile-sidebar-chevron"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div class="absolute bottom-full left-0 right-0 mb-2 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 py-1 hidden z-50" id="mobile-sidebar-user-menu" role="menu" aria-orientation="vertical" aria-labelledby="mobile-sidebar-user-menu-button">
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" role="menuitem">
                                    <i class="fas fa-user mr-3 text-gray-400"></i>
                                    Edit Profile
                                </a>
                                <div class="border-t border-gray-100 dark:border-gray-700"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" role="menuitem">
                                        <i class="fas fa-sign-out-alt mr-3 text-gray-400"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endauth

        @auth
        <!-- Left Sidebar -->
        <div class="hidden lg:flex lg:flex-col transition-all duration-300 ease-in-out" id="desktop-sidebar" style="width: 16rem;">
            <div class="flex flex-col flex-grow pt-5 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 sidebar-bg">
                <!-- Logo -->
                <div class="flex items-center justify-between flex-shrink-0 px-4">
                    <div class="flex items-center">
                        @if(\App\Models\SystemSetting::getSystemLogo())
                            <img src="{{ \App\Models\SystemSetting::getSystemLogo() }}" alt="{{ \App\Models\SystemSetting::getSystemName() }}" class="h-8 w-auto mr-3">
                        @else
                            <i class="fas fa-plane text-2xl text-blue-600 mr-3"></i>
                        @endif
                        <span class="text-xl font-bold text-gray-900 dark:text-white sidebar-text">{{ \App\Models\SystemSetting::getSystemName() }}</span>
                    </div>
                    <button class="p-1.5 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" id="sidebar-collapse" title="Collapse sidebar">
                        <i class="fas fa-chevron-left text-sm transition-transform duration-300"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="mt-8 flex-1 px-2 space-y-1">
                    <!-- Expand Button (only visible when collapsed) -->
                    <button class="nav-item group items-center px-2 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white hidden" id="sidebar-toggle" title="Expand sidebar" data-tooltip="Expand sidebar">
                        <i class="fas fa-chevron-right mr-3 flex-shrink-0"></i>
                        <span class="sidebar-text">Expand</span>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Dashboard">
                            <i class="fas fa-home mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Dashboard</span>
                        </a>

                        <a href="{{ route('travels.index') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('travels.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="My Travels">
                            <i class="fas fa-map-marked-alt mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">My Travels</span>
                        </a>

                        <a href="{{ route('templates.index') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('templates.index') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="My Templates">
                            <i class="fas fa-copy mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">My Templates</span>
                        </a>

                        <a href="{{ route('wallet.index') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('wallet.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="My Wallet">
                            <i class="fas fa-wallet mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">My Wallet</span>
                        </a>

                        <a href="{{ route('lending.index') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('lending.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Lending & Borrowing">
                            <i class="fas fa-hand-holding-usd mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Lending & Borrowing</span>
                        </a>
                    @endauth

                    <!-- Public navigation items -->
                    <a href="{{ route('templates.discover') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('templates.discover') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Discover Templates">
                        <i class="fas fa-compass mr-3 flex-shrink-0"></i>
                        <span class="sidebar-text">Discover Templates</span>
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white" data-tooltip="Sign In">
                            <i class="fas fa-sign-in-alt mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Sign In</span>
                        </a>

                        <a href="{{ route('register') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white" data-tooltip="Create Account">
                            <i class="fas fa-user-plus mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Create Account</span>
                        </a>
                    @endguest

                    @if(auth()->check() && auth()->user()->isAdmin())
                    <div class="pt-4">
                        <div class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</div>
                        <a href="{{ route('admin.index') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.index') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Admin Dashboard">
                            <i class="fas fa-tachometer-alt mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Admin Dashboard</span>
                        </a>
                        <a href="{{ route('admin.users') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.users') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Manage Users">
                            <i class="fas fa-users mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Manage Users</span>
                        </a>
                        <a href="{{ route('admin.travels') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.travels') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Manage Travels">
                            <i class="fas fa-map-marked-alt mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Manage Travels</span>
                        </a>
                        <a href="{{ route('admin.currency.settings') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.currency.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Currency Settings">
                            <i class="fas fa-coins mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Currency Settings</span>
                        </a>
                        <a href="{{ route('admin.wallet.index') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.wallet.*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Wallet Management">
                            <i class="fas fa-wallet mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Wallet Management</span>
                        </a>
                        <a href="{{ route('admin.reviews.index') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.reviews*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="Manage Reviews">
                            <i class="fas fa-star mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">Manage Reviews</span>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="nav-item group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.settings*') ? 'bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}" data-tooltip="System Settings">
                            <i class="fas fa-cog mr-3 flex-shrink-0"></i>
                            <span class="sidebar-text">System Settings</span>
                        </a>
                    </div>
                    @endif
                </nav>

                @if(auth()->check())
                <!-- User Profile -->
                <div class="flex-shrink-0 border-t border-gray-200 dark:border-gray-700 p-4">
                    <div class="relative">
                        <!-- Profile Button -->
                        <button class="w-full flex items-center justify-between p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" id="sidebar-user-menu-button" aria-expanded="false" aria-haspopup="true" data-tooltip="{{ auth()->user()->name }}">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <img class="h-8 w-8 rounded-full" src="{{ auth()->user()->profile_image_url }}" alt="{{ auth()->user()->name }}">
                                </div>
                                <div class="ml-3 text-left">
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-200 sidebar-text">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 sidebar-text">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform" id="sidebar-chevron"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="absolute bottom-full left-0 right-0 mb-2 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 py-1 hidden z-50" id="sidebar-user-menu" role="menu" aria-orientation="vertical" aria-labelledby="sidebar-user-menu-button">
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" role="menuitem">
                                <i class="fas fa-user mr-3 text-gray-400"></i>
                                Edit Profile
                            </a>
                            <div class="border-t border-gray-100 dark:border-gray-700"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" role="menuitem">
                                    <i class="fas fa-sign-out-alt mr-3 text-gray-400"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endauth

        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden {{ auth()->check() ? '' : 'w-full' }}">
            <!-- Top Navigation -->
            @guest
            <!-- Landing Page Style Navigation for Guests -->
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
                            <a href="{{ route('welcome') }}#features" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Features</a>
                            <a href="{{ route('welcome') }}#how-it-works" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">How It Works</a>
                            <a href="{{ route('templates.discover') }}" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Templates</a>
                            <a href="{{ route('welcome') }}#testimonials" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Reviews</a>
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
            @else
            <!-- Authenticated User Navigation -->
            <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
                <div class="nav-container w-full">
                    <div class="flex items-center justify-between h-12 sm:h-14 lg:h-16 w-full">
                        <!-- Left Section: Mobile Menu + Dynamic Page Title -->
                        <div class="nav-left flex items-center min-w-0 flex-1">
                            <button class="text-gray-500 hover:text-gray-600 mr-2 sm:mr-3 p-1.5 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" id="mobile-menu-button" aria-label="Open mobile menu">
                                <i class="fas fa-bars text-base sm:text-lg lg:text-xl"></i>
                            </button>
                            <!-- Dynamic Page Title -->
                            <h1 class="text-sm sm:text-base lg:text-lg xl:text-xl font-semibold text-gray-900 dark:text-white truncate">
                                @if(request()->routeIs('dashboard'))
                                    <i class="fas fa-home mr-2"></i>Dashboard
                                @elseif(request()->routeIs('travels.index'))
                                    <i class="fas fa-plane mr-2"></i>My Travels
                                @elseif(request()->routeIs('templates.my'))
                                    <i class="fas fa-copy mr-2"></i>My Templates
                                @elseif(request()->routeIs('templates.index'))
                                    <i class="fas fa-copy mr-2"></i>My Templates
                                @elseif(request()->routeIs('templates.discover'))
                                    <i class="fas fa-compass mr-2"></i>Discover Templates
                                @elseif(request()->routeIs('templates.create'))
                                    <i class="fas fa-plus mr-2"></i>Create Template
                                @elseif(request()->routeIs('templates.show'))
                                    <i class="fas fa-eye mr-2"></i>View Template
                                @elseif(request()->routeIs('templates.edit'))
                                    <i class="fas fa-edit mr-2"></i>Edit Template
                                @elseif(request()->routeIs('templates.redeem'))
                                    <i class="fas fa-gift mr-2"></i>Redeem Template
                                @elseif(request()->routeIs('travels.create'))
                                    <i class="fas fa-plus mr-2"></i>Create Travel
                                @elseif(request()->routeIs('travels.show'))
                                    <i class="fas fa-eye mr-2"></i>Travel Details
                                @elseif(request()->routeIs('travels.edit'))
                                    <i class="fas fa-edit mr-2"></i>Edit Travel
                                @elseif(request()->routeIs('itineraries.*'))
                                    <i class="fas fa-route mr-2"></i>Itinerary
                                @elseif(request()->routeIs('expenses.*'))
                                    <i class="fas fa-receipt mr-2"></i>Expenses
                                @elseif(request()->routeIs('wallet.index'))
                                    <i class="fas fa-wallet mr-2"></i>My Wallet
                                @elseif(request()->routeIs('wallet.history'))
                                    <i class="fas fa-history mr-2"></i>Transaction History
                                @elseif(request()->routeIs('lending.index'))
                                    <i class="fas fa-hand-holding-usd mr-2"></i>Lending & Borrowing
                                @elseif(request()->routeIs('lending.create'))
                                    <i class="fas fa-plus mr-2"></i>Record New Loan
                                @elseif(request()->routeIs('reviews.create'))
                                    <i class="fas fa-plus mr-2"></i>Write Review
                                @elseif(request()->routeIs('reviews.show'))
                                    <i class="fas fa-star mr-2"></i>My Review
                                @elseif(request()->routeIs('reviews.edit'))
                                    <i class="fas fa-edit mr-2"></i>Edit Review
                                @elseif(request()->routeIs('lending.show'))
                                    <i class="fas fa-eye mr-2"></i>Loan Details
                                @elseif(request()->routeIs('lending.edit'))
                                    <i class="fas fa-edit mr-2"></i>Edit Loan
                                @elseif(request()->routeIs('profile.edit'))
                                    <i class="fas fa-user-edit mr-2"></i>Edit Profile
                                @elseif(request()->routeIs('admin.index'))
                                    <i class="fas fa-cog mr-2"></i>Admin Dashboard
                                @elseif(request()->routeIs('admin.users'))
                                    <i class="fas fa-users mr-2"></i>Manage Users
                                @elseif(request()->routeIs('admin.travels'))
                                    <i class="fas fa-plane mr-2"></i>Manage Travels
                                @elseif(request()->routeIs('admin.wallet.*'))
                                    <i class="fas fa-wallet mr-2"></i>Wallet Management
                                @elseif(request()->routeIs('notifications.*'))
                                    <i class="fas fa-bell mr-2"></i>Notifications
                                @else
                                    @yield('page-title', \App\Models\SystemSetting::getSystemName())
                                @endif
                            </h1>
                        </div>

                        <!-- Right Section: Actions -->
                        <div class="nav-right space-x-1 sm:space-x-2 lg:space-x-3">
                            <!-- Theme Toggle -->
                            <div class="relative">
                                <button class="p-1.5 sm:p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" id="theme-toggle-button" title="Toggle Theme" aria-label="Toggle theme">
                                    <i class="fas fa-sun text-yellow-500 dark:hidden text-sm sm:text-base" id="light-icon"></i>
                                    <i class="fas fa-moon text-blue-400 hidden dark:block text-sm sm:text-base" id="dark-icon"></i>
                                </button>

                                <!-- Theme Dropdown -->
                                <div class="absolute right-0 top-full mt-2 w-44 sm:w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 py-1 hidden z-50" id="theme-dropdown">
                                    <button class="flex items-center w-full px-3 sm:px-4 py-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" data-theme="light">
                                        <i class="fas fa-sun mr-2 sm:mr-3 text-yellow-500 text-xs sm:text-sm"></i>
                                        <span class="truncate">Light Mode</span>
                                    </button>
                                    <button class="flex items-center w-full px-3 sm:px-4 py-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" data-theme="dark">
                                        <i class="fas fa-moon mr-2 sm:mr-3 text-blue-400 text-xs sm:text-sm"></i>
                                        <span class="truncate">Dark Mode</span>
                                    </button>
                                    <button class="flex items-center w-full px-3 sm:px-4 py-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" data-theme="system">
                                        <i class="fas fa-desktop mr-2 sm:mr-3 text-gray-500 text-xs sm:text-sm"></i>
                                        <span class="truncate">System</span>
                                    </button>
                                </div>
                            </div>
                            <!-- Notifications -->
                            <div class="relative">
                                <button class="relative p-1.5 sm:p-2 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-full transition-colors" id="notification-button" aria-expanded="false" aria-haspopup="true" title="Notifications" aria-label="View notifications">
                                    <i class="fas fa-bell text-sm sm:text-base lg:text-lg"></i>
                                    @php
                                        $unreadCount = auth()->user()->unreadNotifications()->count();
                                        $totalNotifications = auth()->user()->notifications()->count();
                                    @endphp
                                    @if($unreadCount > 0)
                                        <span class="absolute -top-0.5 -right-0.5 sm:-top-1 sm:-right-1 h-3 w-3 sm:h-4 sm:w-4 lg:h-5 lg:w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center animate-pulse font-medium">
                                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                        </span>
                                    @endif
                                </button>

                            <!-- Notification Dropdown -->
                            <div class="absolute right-0 mt-2 w-80 sm:w-96 lg:w-[28rem] xl:w-[32rem] bg-white rounded-lg shadow-lg border border-gray-200 hidden z-50" id="notification-dropdown" role="menu" aria-orientation="vertical" aria-labelledby="notification-button">
                                    <div class="p-3 sm:p-4 border-b border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Notifications</h3>
                                            <div class="flex items-center space-x-2">
                                                @if($unreadCount > 0)
                                                    <span class="text-xs text-gray-500">{{ $unreadCount }} unread</span>
                                                @endif
                                                <form method="POST" action="{{ route('notifications.read-all') }}?v={{ time() }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-md transition-colors">
                                                        <i class="fas fa-check-double mr-1"></i>
                                                        <span class="hidden sm:inline">Mark all as read</span>
                                                        <span class="sm:hidden">Mark all</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="max-h-80 sm:max-h-96 overflow-y-auto">
                                        @php
                                            $notifications = auth()->user()->notifications()->latest()->take(10)->get();
                                        @endphp
                                        @if($notifications->count() > 0)
                                            @foreach($notifications as $notification)
                                                <div class="p-3 sm:p-4 border-b border-gray-100 hover:bg-gray-50 {{ $notification->read ? '' : 'bg-blue-50' }}">
                                                    <div class="flex items-start space-x-2 sm:space-x-3">
                                                        <div class="flex-shrink-0 mt-1">
                                                            @if($notification->read)
                                                                <i class="fas fa-circle text-gray-300 text-xs"></i>
                                                            @else
                                                                <i class="fas fa-circle text-blue-500 text-xs"></i>
                                                            @endif
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-xs sm:text-sm text-gray-900 leading-relaxed">{{ $notification->message ?? 'New notification' }}</p>
                                                            <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            @if(!$notification->read)
                                                                <form method="POST" action="{{ route('notifications.read', $notification) }}" class="inline">
                                                                    @csrf
                                                                    <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 transition-colors">
                                                                        <span class="hidden sm:inline">Mark as read</span>
                                                                        <span class="sm:hidden">Read</span>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="p-6 sm:p-8 text-center text-gray-500">
                                                <i class="fas fa-bell-slash text-2xl sm:text-3xl mb-2"></i>
                                                <p class="text-sm sm:text-base">No notifications yet</p>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-3 sm:p-4 border-t border-gray-200 bg-gray-50">
                                        <div class="flex items-center justify-between">
                                            <a href="{{ route('notifications.index') }}" class="inline-flex items-center text-xs sm:text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                                <i class="fas fa-list mr-1 sm:mr-2"></i>
                                                <span class="hidden sm:inline">View all notifications</span>
                                                <span class="sm:hidden">View all</span>
                                            </a>
                                            @if($unreadCount > 0)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $unreadCount }} unread
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <!-- User Profile Section -->
                        <div class="flex items-center space-x-2">
                            <img class="h-7 w-7 sm:h-8 sm:w-8 lg:h-9 lg:w-9 rounded-full border-2 border-gray-200 dark:border-gray-600 shadow-sm" src="{{ auth()->user()->profile_image_url }}" alt="{{ auth()->user()->name }}">
                            <span class="text-gray-700 dark:text-gray-300 font-medium text-sm sm:text-base lg:text-lg hidden sm:block truncate max-w-32 lg:max-w-48 xl:max-w-none">{{ auth()->user()->name }}</span>
                        </div>
                        </div>
                    </div>
                </div>
            </header>
            @endguest

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
                <div class="min-h-full bg-white">
                    <!-- Enhanced Flash Messages -->
                    <div class="px-2 sm:px-4 lg:px-6 xl:px-8 pt-4">
                        @if(session('success'))
                            <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check-circle text-green-600 text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-exclamation-circle text-red-600 text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(session('warning'))
                            <div class="mb-6 bg-gradient-to-r from-yellow-50 to-amber-50 border-l-4 border-yellow-500 p-4 rounded-r-lg shadow-sm">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-exclamation-triangle text-yellow-600 text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-yellow-800">{{ session('warning') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(session('info'))
                            <div class="mb-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 p-4 rounded-r-lg shadow-sm">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-blue-800">{{ session('info') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Main Content Area - Full Width Utilization -->
                    <div class="px-2 sm:px-4 lg:px-6 xl:px-8 pb-8">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    @guest
    <!-- Footer - Only visible to unauthenticated users -->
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
                        <li><a href="{{ route('welcome') }}#features" class="text-gray-400 hover:text-white transition-colors">Features</a></li>
                        <li><a href="{{ route('welcome') }}#how-it-works" class="text-gray-400 hover:text-white transition-colors">How It Works</a></li>
                        <li><a href="{{ route('welcome') }}#testimonials" class="text-gray-400 hover:text-white transition-colors">Reviews</a></li>
                        <li><a href="{{ route('templates.discover') }}" class="text-gray-400 hover:text-white transition-colors">Templates</a></li>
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
    @endguest

    @stack('scripts')

    <!-- Laravel Echo for real-time chat with Reverb -->
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    <script>
        // Initialize Laravel Echo with Reverb
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: '{{ env('REVERB_APP_KEY', 'local') }}',
            wsHost: '{{ env('REVERB_HOST', '127.0.0.1') }}',
            wsPort: {{ env('REVERB_PORT', 8080) }},
            wssPort: {{ env('REVERB_PORT', 8080) }},
            forceTLS: false,
            enabledTransports: ['ws', 'wss'],
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }
        });
    </script>

    <script>
        // Mobile sidebar functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileSidebarOverlay = document.getElementById('mobile-sidebar-overlay');
            const mobileSidebar = document.getElementById('mobile-sidebar');
            const mobileSidebarClose = document.getElementById('mobile-sidebar-close');
            const mobileSidebarBackdrop = document.getElementById('mobile-sidebar-backdrop');

            // Open mobile sidebar
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileSidebarOverlay.classList.remove('hidden');
                    setTimeout(() => {
                        mobileSidebar.classList.remove('-translate-x-full');
                    }, 10);
                });
            }

            // Close mobile sidebar
            function closeMobileSidebar() {
                mobileSidebar.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileSidebarOverlay.classList.add('hidden');
                }, 300);
            }

            if (mobileSidebarClose) {
                mobileSidebarClose.addEventListener('click', closeMobileSidebar);
            }

            if (mobileSidebarBackdrop) {
                mobileSidebarBackdrop.addEventListener('click', closeMobileSidebar);
            }

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !mobileSidebarOverlay.classList.contains('hidden')) {
                    closeMobileSidebar();
                }
            });

            // Mobile sidebar profile dropdown functionality
            const mobileSidebarUserMenuButton = document.getElementById('mobile-sidebar-user-menu-button');
            const mobileSidebarUserMenu = document.getElementById('mobile-sidebar-user-menu');
            const mobileSidebarChevron = document.getElementById('mobile-sidebar-chevron');

            if (mobileSidebarUserMenuButton && mobileSidebarUserMenu) {
                mobileSidebarUserMenuButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    // Toggle dropdown
                    const isHidden = mobileSidebarUserMenu.classList.contains('hidden');

                    // Close all other dropdowns
                    document.querySelectorAll('[role="menu"]').forEach(menu => {
                        menu.classList.add('hidden');
                    });

                    // Reset all chevrons
                    document.querySelectorAll('.fa-chevron-down').forEach(chevron => {
                        chevron.style.transform = 'rotate(0deg)';
                    });

                    // Toggle current dropdown
                    if (isHidden) {
                        mobileSidebarUserMenu.classList.remove('hidden');
                        mobileSidebarUserMenuButton.setAttribute('aria-expanded', 'true');
                        mobileSidebarChevron.style.transform = 'rotate(180deg)';
                    } else {
                        mobileSidebarUserMenu.classList.add('hidden');
                        mobileSidebarUserMenuButton.setAttribute('aria-expanded', 'false');
                        mobileSidebarChevron.style.transform = 'rotate(0deg)';
                    }
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!mobileSidebarUserMenuButton.contains(e.target) && !mobileSidebarUserMenu.contains(e.target)) {
                        mobileSidebarUserMenu.classList.add('hidden');
                        mobileSidebarUserMenuButton.setAttribute('aria-expanded', 'false');
                        mobileSidebarChevron.style.transform = 'rotate(0deg)';
                    }
                });

                // Close dropdown on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        mobileSidebarUserMenu.classList.add('hidden');
                        mobileSidebarUserMenuButton.setAttribute('aria-expanded', 'false');
                        mobileSidebarChevron.style.transform = 'rotate(0deg)';
                    }
                });
            }
        });

        // Sidebar profile dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarUserMenuButton = document.getElementById('sidebar-user-menu-button');
            const sidebarUserMenu = document.getElementById('sidebar-user-menu');
            const sidebarChevron = document.getElementById('sidebar-chevron');

            if (sidebarUserMenuButton && sidebarUserMenu) {
                sidebarUserMenuButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    // Toggle dropdown
                    const isHidden = sidebarUserMenu.classList.contains('hidden');

                    // Close all other dropdowns
                    document.querySelectorAll('[role="menu"]').forEach(menu => {
                        menu.classList.add('hidden');
                    });

                    // Reset all chevrons
                    document.querySelectorAll('.fa-chevron-down').forEach(chevron => {
                        chevron.style.transform = 'rotate(0deg)';
                    });

                    // Toggle current dropdown
                    if (isHidden) {
                        sidebarUserMenu.classList.remove('hidden');
                        sidebarUserMenuButton.setAttribute('aria-expanded', 'true');
                        sidebarChevron.style.transform = 'rotate(180deg)';
                    } else {
                        sidebarUserMenu.classList.add('hidden');
                        sidebarUserMenuButton.setAttribute('aria-expanded', 'false');
                        sidebarChevron.style.transform = 'rotate(0deg)';
                    }
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!sidebarUserMenuButton.contains(e.target) && !sidebarUserMenu.contains(e.target)) {
                        sidebarUserMenu.classList.add('hidden');
                        sidebarUserMenuButton.setAttribute('aria-expanded', 'false');
                        sidebarChevron.style.transform = 'rotate(0deg)';
                    }
                });

                // Close dropdown on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        sidebarUserMenu.classList.add('hidden');
                        sidebarUserMenuButton.setAttribute('aria-expanded', 'false');
                        sidebarChevron.style.transform = 'rotate(0deg)';
                    }
                });
            }
        });

        // Notification dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            const notificationButton = document.getElementById('notification-button');
            const notificationDropdown = document.getElementById('notification-dropdown');

            if (notificationButton && notificationDropdown) {
                notificationButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    // Toggle dropdown
                    const isHidden = notificationDropdown.classList.contains('hidden');

                    // Close all other dropdowns
                    document.querySelectorAll('[role="menu"]').forEach(menu => {
                        menu.classList.add('hidden');
                    });

                    // Toggle current dropdown
                    if (isHidden) {
                        notificationDropdown.classList.remove('hidden');
                        notificationButton.setAttribute('aria-expanded', 'true');
                    } else {
                        notificationDropdown.classList.add('hidden');
                        notificationButton.setAttribute('aria-expanded', 'false');
                    }
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!notificationButton.contains(e.target) && !notificationDropdown.contains(e.target)) {
                        notificationDropdown.classList.add('hidden');
                        notificationButton.setAttribute('aria-expanded', 'false');
                    }
                });

                // Close dropdown on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        notificationDropdown.classList.add('hidden');
                        notificationButton.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    </script>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2">
        <!-- Toast notifications will be added here dynamically -->
    </div>

    <!-- Toast Notification Template -->
    <template id="toast-template">
        <div class="toast-notification bg-white border-l-4 border-green-500 shadow-lg rounded-lg p-4 max-w-sm w-full transform transition-all duration-300 ease-in-out translate-x-full opacity-0">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-900 toast-message">Success!</p>
                </div>
                <div class="ml-auto pl-3">
                    <button class="toast-close text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- Toast Notification JavaScript -->
    <script>
        // Toast notification system
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const template = document.getElementById('toast-template');
            const toast = template.content.cloneNode(true);

            const toastElement = toast.querySelector('.toast-notification');
            const messageElement = toast.querySelector('.toast-message');
            const closeButton = toast.querySelector('.toast-close');

            // Set message
            messageElement.textContent = message;

            // Set type-specific styling
            if (type === 'success') {
                toastElement.classList.remove('border-green-500');
                toastElement.classList.add('border-green-500');
                toastElement.querySelector('i').className = 'fas fa-check-circle text-green-500';
            } else if (type === 'error') {
                toastElement.classList.remove('border-green-500');
                toastElement.classList.add('border-red-500');
                toastElement.querySelector('i').className = 'fas fa-exclamation-circle text-red-500';
            } else if (type === 'info') {
                toastElement.classList.remove('border-green-500');
                toastElement.classList.add('border-blue-500');
                toastElement.querySelector('i').className = 'fas fa-info-circle text-blue-500';
            }

            // Add to container
            container.appendChild(toast);

            // Animate in
            setTimeout(() => {
                toastElement.classList.remove('translate-x-full', 'opacity-0');
                toastElement.classList.add('translate-x-0', 'opacity-100');
            }, 100);

            // Auto remove after 5 seconds
            setTimeout(() => {
                removeToast(toastElement);
            }, 5000);

            // Close button functionality
            closeButton.addEventListener('click', () => {
                removeToast(toastElement);
            });
        }

        function removeToast(toastElement) {
            toastElement.classList.remove('translate-x-0', 'opacity-100');
            toastElement.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => {
                if (toastElement.parentNode) {
                    toastElement.parentNode.removeChild(toastElement);
                }
            }, 300);
        }

        // Handle form submissions with toast notifications
        document.addEventListener('DOMContentLoaded', function() {
            // Handle mark all as read form
            const markAllForm = document.querySelector('form[action*="notifications/read-all"]');
            if (markAllForm) {
                markAllForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const url = this.action;

                    fetch(url, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message || 'All notifications marked as read', 'success');

                            // Update unread count
                            const unreadCountSpan = document.getElementById('unread-notification-count');
                            if (unreadCountSpan) {
                                unreadCountSpan.textContent = '0';
                                unreadCountSpan.classList.add('hidden');
                            }

                            // Hide the mark all as read button
                            const markAllButton = this.querySelector('button');
                            if (markAllButton) {
                                markAllButton.closest('form').style.display = 'none';
                            }

                            // Mark all notifications as read in the UI
                            document.querySelectorAll('.notification-item').forEach(item => {
                                item.classList.remove('bg-blue-50');
                                const markAsReadBtn = item.querySelector('.mark-as-read');
                                if (markAsReadBtn) {
                                    markAsReadBtn.remove();
                                }
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Failed to mark notifications as read', 'error');
                    });
                });
            }
        });

        // Mobile menu button visibility control
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');

            function updateMobileMenuVisibility() {
                if (window.innerWidth < 1024) {
                    mobileMenuButton.classList.remove('hidden');
                    mobileMenuButton.classList.add('block');
                } else {
                    mobileMenuButton.classList.remove('block');
                    mobileMenuButton.classList.add('hidden');
                }
            }

            // Set initial state
            updateMobileMenuVisibility();

            // Update on window resize
            window.addEventListener('resize', updateMobileMenuVisibility);
        });

        // Desktop sidebar collapse functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarCollapse = document.getElementById('sidebar-collapse');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const desktopSidebar = document.getElementById('desktop-sidebar');

            if (sidebarCollapse && sidebarToggle && desktopSidebar) {
                // Check for saved sidebar state
                const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';

                if (isCollapsed) {
                    desktopSidebar.classList.add('sidebar-collapsed');
                }

                // Function to toggle sidebar
                function toggleSidebar() {
                    desktopSidebar.classList.toggle('sidebar-collapsed');

                    // Save state to localStorage
                    const isNowCollapsed = desktopSidebar.classList.contains('sidebar-collapsed');
                    localStorage.setItem('sidebar-collapsed', isNowCollapsed.toString());
                }

                // Collapse button click handler
                sidebarCollapse.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleSidebar();
                });

                // Expand button click handler
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleSidebar();
                });

                // Allow clicking anywhere on the collapsed sidebar to expand it
                desktopSidebar.addEventListener('click', function(e) {
                    if (desktopSidebar.classList.contains('sidebar-collapsed') && !sidebarToggle.contains(e.target)) {
                        toggleSidebar();
                    }
                });
            }
        });

        // Theme functionality
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggleButton = document.getElementById('theme-toggle-button');
            const themeDropdown = document.getElementById('theme-dropdown');
            const lightIcon = document.getElementById('light-icon');
            const darkIcon = document.getElementById('dark-icon');
            const html = document.documentElement;

            // Get current theme from user preference or system
            function getCurrentTheme() {
                const savedTheme = localStorage.getItem('theme');
                if (savedTheme) {
                    return savedTheme;
                }

                // Check system preference
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    return 'dark';
                }

                return 'light';
            }

            // Apply theme
            function applyTheme(theme) {
                if (theme === 'system') {
                    const systemTheme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    html.setAttribute('data-theme', systemTheme);
                    html.classList.toggle('dark', systemTheme === 'dark');
                } else {
                    html.setAttribute('data-theme', theme);
                    html.classList.toggle('dark', theme === 'dark');
                }

                // Update icons
                if (theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    lightIcon.classList.add('hidden');
                    darkIcon.classList.remove('hidden');
                } else {
                    lightIcon.classList.remove('hidden');
                    darkIcon.classList.add('hidden');
                }
            }

            // Save theme preference to server
            function saveThemePreference(theme) {
                fetch('{{ route("profile.theme") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ theme: theme })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        localStorage.setItem('theme', theme);
                        showToast('Theme preference saved', 'success');
                    }
                })
                .catch(error => {
                    console.error('Error saving theme preference:', error);
                    showToast('Failed to save theme preference', 'error');
                });
            }

            // Initialize theme
            const currentTheme = getCurrentTheme();
            applyTheme(currentTheme);

            // Theme toggle button click
            themeToggleButton.addEventListener('click', function(e) {
                e.stopPropagation();
                themeDropdown.classList.toggle('hidden');
            });

            // Theme dropdown options
            themeDropdown.addEventListener('click', function(e) {
                if (e.target.tagName === 'BUTTON') {
                    const selectedTheme = e.target.getAttribute('data-theme');
                    applyTheme(selectedTheme);
                    saveThemePreference(selectedTheme);
                    themeDropdown.classList.add('hidden');
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!themeToggleButton.contains(e.target) && !themeDropdown.contains(e.target)) {
                    themeDropdown.classList.add('hidden');
                }
            });

            // Listen for system theme changes
            if (window.matchMedia) {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
                    const currentTheme = localStorage.getItem('theme');
                    if (currentTheme === 'system' || !currentTheme) {
                        applyTheme('system');
                    }
                });
            }
        });
    </script>
</body>
</html>
