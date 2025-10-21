@extends('layouts.travel-planner')

@section('title', 'System Settings')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Full-Width Professional Header -->
    <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 shadow-2xl">
        <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-8 sm:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-6 lg:space-y-0">
                <div class="flex items-center space-x-6">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-cog text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-2">System Settings</h1>
                        <p class="text-blue-100 text-lg sm:text-xl">Customize your system branding and preferences</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('admin.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 text-white text-sm font-medium rounded-xl hover:bg-opacity-30 transition-all duration-200 backdrop-blur-sm border border-white border-opacity-30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Dashboard
                    </a>
                    <div class="flex items-center text-white text-sm">
                        <i class="fas fa-info-circle mr-2 text-blue-200"></i>
                        <span>Manage system-wide settings</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full-Width Professional Settings Container -->
    <div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 mt-8 relative z-10">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <!-- Settings Header -->
            <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 px-4 sm:px-6 lg:px-8 py-6 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-teal-500 to-blue-500 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-sliders-h text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">System Configuration</h2>
                            <p class="text-gray-600 text-sm">Customize your system appearance and behavior</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <i class="fas fa-shield-alt"></i>
                        <span class="hidden sm:inline">Admin Only</span>
                        <span class="sm:hidden">Admin</span>
                    </div>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="admin-settings p-4 sm:p-6 lg:p-8 xl:p-12">
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
                    <!-- System Branding Section -->
                    <div class="space-y-8">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-palette text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">System Branding</h3>
                                <p class="text-gray-600 text-sm">Customize your system's appearance</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.settings.branding') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf

                            <!-- System Name -->
                            <div class="space-y-2">
                                <label for="system_name" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-tag text-teal-600 mr-2"></i>System Name *
                                </label>
                                <input type="text" id="system_name" name="system_name" value="{{ $branding['name'] }}" required
                                       class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('system_name') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror"
                                       placeholder="Enter system name">
                                @error('system_name')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Current Logo Display -->
                            @if($branding['logo'])
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-image text-teal-600 mr-2"></i>Current Logo
                                </label>
                                <div class="flex items-center space-x-4">
                                    <img src="{{ $branding['logo'] }}" alt="Current Logo" class="h-16 w-auto object-contain rounded-lg border border-gray-200">
                                    <div class="text-sm text-gray-600">
                                        <p class="font-medium">Current logo</p>
                                        <p class="text-xs">Upload a new logo to replace this one</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Logo Upload -->
                            <div class="space-y-2">
                                <label for="system_logo" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-upload text-teal-600 mr-2"></i>System Logo
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl hover:border-teal-400 hover:bg-teal-50 transition-all duration-200" id="logo-upload-area">
                                    <div class="space-y-3 text-center">
                                        <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto">
                                            <i class="fas fa-cloud-upload-alt text-2xl text-teal-600"></i>
                                        </div>
                                        <div class="space-y-1">
                                            <div class="flex text-sm text-gray-600 justify-center">
                                                <label for="system_logo" class="relative cursor-pointer bg-white rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-teal-500">
                                                    <span>Upload logo</span>
                                                    <input id="system_logo" name="system_logo" type="file" accept="image/*" class="sr-only" onchange="previewLogo(this)">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                        </div>
                                    </div>
                                </div>
                                @error('system_logo')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Current Icon Display -->
                            @if($branding['icon'])
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-favicon text-teal-600 mr-2"></i>Current Icon
                                </label>
                                <div class="flex items-center space-x-4">
                                    <img src="{{ $branding['icon'] }}" alt="Current Icon" class="h-12 w-12 object-contain rounded-lg border border-gray-200">
                                    <div class="text-sm text-gray-600">
                                        <p class="font-medium">Current favicon</p>
                                        <p class="text-xs">Upload a new icon to replace this one</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Icon Upload -->
                            <div class="space-y-2">
                                <label for="system_icon" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-upload text-teal-600 mr-2"></i>System Icon (Favicon)
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl hover:border-teal-400 hover:bg-teal-50 transition-all duration-200" id="icon-upload-area">
                                    <div class="space-y-3 text-center">
                                        <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto">
                                            <i class="fas fa-cloud-upload-alt text-2xl text-teal-600"></i>
                                        </div>
                                        <div class="space-y-1">
                                            <div class="flex text-sm text-gray-600 justify-center">
                                                <label for="system_icon" class="relative cursor-pointer bg-white rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-teal-500">
                                                    <span>Upload icon</span>
                                                    <input id="system_icon" name="system_icon" type="file" accept="image/*" class="sr-only" onchange="previewIcon(this)">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 1MB (Recommended: 32x32px)</p>
                                        </div>
                                    </div>
                                </div>
                                @error('system_icon')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Branding Form Actions -->
                            <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-4 sm:p-6 border border-gray-200">
                                <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-palette text-blue-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Update Branding</p>
                                            <p class="text-xs text-gray-500">Changes will apply system-wide</p>
                                        </div>
                                    </div>
                                    <button type="submit"
                                            class="branding-button inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                                            style="background: linear-gradient(135deg, #9333ea 0%, #ec4899 100%); color: white; border: none; cursor: pointer;">
                                        <i class="fas fa-save mr-2"></i>
                                        Update Branding
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Currency Settings Section -->
                    <div class="space-y-8">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-coins text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Currency Settings</h3>
                                <p class="text-gray-600 text-sm">Manage system currency preferences</p>
                            </div>
                        </div>

                        <!-- Default Currency -->
                        <form method="POST" action="{{ route('admin.settings.currency') }}" class="space-y-6">
                            @csrf

                            <div class="space-y-2">
                                <label for="default_currency" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-flag text-teal-600 mr-2"></i>Default Currency *
                                </label>
                                <select id="default_currency" name="default_currency" required
                                        class="w-full px-4 py-3 sm:py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm sm:text-base @error('default_currency') border-red-400 focus:ring-red-100 focus:border-red-500 @enderror">
                                    <option value="USD" {{ \App\Models\SystemSetting::getDefaultCurrency() === 'USD' ? 'selected' : '' }}>🇺🇸 USD - US Dollar</option>
                                    <option value="EUR" {{ \App\Models\SystemSetting::getDefaultCurrency() === 'EUR' ? 'selected' : '' }}>🇪🇺 EUR - Euro</option>
                                    <option value="GBP" {{ \App\Models\SystemSetting::getDefaultCurrency() === 'GBP' ? 'selected' : '' }}>🇬🇧 GBP - British Pound</option>
                                    <option value="JPY" {{ \App\Models\SystemSetting::getDefaultCurrency() === 'JPY' ? 'selected' : '' }}>🇯🇵 JPY - Japanese Yen</option>
                                    <option value="PHP" {{ \App\Models\SystemSetting::getDefaultCurrency() === 'PHP' ? 'selected' : '' }}>🇵🇭 PHP - Philippine Peso</option>
                                    <option value="CAD" {{ \App\Models\SystemSetting::getDefaultCurrency() === 'CAD' ? 'selected' : '' }}>🇨🇦 CAD - Canadian Dollar</option>
                                    <option value="AUD" {{ \App\Models\SystemSetting::getDefaultCurrency() === 'AUD' ? 'selected' : '' }}>🇦🇺 AUD - Australian Dollar</option>
                                </select>
                                @error('default_currency')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-4 sm:p-6 border border-gray-200">
                                <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-coins text-green-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Update Currency</p>
                                            <p class="text-xs text-gray-500">Affects all monetary displays</p>
                                        </div>
                                    </div>
                                    <button type="submit"
                                            class="currency-button inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                                            style="background: linear-gradient(135deg, #16a34a 0%, #059669 100%); color: white; border: none; cursor: pointer;">
                                        <i class="fas fa-save mr-2"></i>
                                        Update Currency
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Custom Currencies -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <h4 class="text-lg font-semibold text-gray-900">Custom Currencies</h4>
                                <button type="button" onclick="toggleCustomCurrencyForm()"
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i>
                                    Add Currency
                                </button>
                            </div>

                            <!-- Add Custom Currency Form (Hidden by default) -->
                            <div id="custom-currency-form" class="hidden bg-gray-50 rounded-xl p-6 border border-gray-200">
                                <form method="POST" action="{{ route('admin.settings.currency.add') }}" class="space-y-4">
                                    @csrf
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <label for="currency_code" class="block text-sm font-semibold text-gray-700 mb-1">Currency Code</label>
                                            <input type="text" id="currency_code" name="currency_code" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                   placeholder="e.g., BTC">
                                        </div>
                                        <div>
                                            <label for="currency_name" class="block text-sm font-semibold text-gray-700 mb-1">Currency Name</label>
                                            <input type="text" id="currency_name" name="currency_name" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                   placeholder="e.g., Bitcoin">
                                        </div>
                                        <div>
                                            <label for="currency_symbol" class="block text-sm font-semibold text-gray-700 mb-1">Symbol</label>
                                            <input type="text" id="currency_symbol" name="currency_symbol" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                   placeholder="e.g., ₿">
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <button type="submit"
                                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                                            <i class="fas fa-plus mr-2"></i>
                                            Add Currency
                                        </button>
                                        <button type="button" onclick="toggleCustomCurrencyForm()"
                                                class="inline-flex items-center px-4 py-2 bg-gray-500 text-white text-sm font-medium rounded-lg hover:bg-gray-600 transition-colors">
                                            <i class="fas fa-times mr-2"></i>
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Custom Currencies List -->
                            <div class="space-y-3">
                                @forelse($customCurrencies as $currency)
                                <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-200 shadow-sm">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <span class="text-blue-600 font-bold text-sm">{{ $currency['symbol'] }}</span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $currency['name'] }}</p>
                                            <p class="text-sm text-gray-500">{{ $currency['code'] }}</p>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('admin.settings.currency.remove', $currency['code']) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 p-2 hover:bg-red-50 rounded-lg transition-colors"
                                                onclick="return confirm('Are you sure you want to remove this currency?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                @empty
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-coins text-4xl mb-4"></i>
                                    <p>No custom currencies added yet</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Authentication Pages Customization Section -->
                    <div class="space-y-8">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-sign-in-alt text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Authentication Pages</h3>
                                <p class="text-gray-600 text-sm">Customize login and register page backgrounds</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.settings.auth-pages') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf

                            <!-- Login Page Background -->
                            <div class="space-y-2">
                                <label for="login_background" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-image text-teal-600 mr-2"></i>Login Page Background
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl hover:border-teal-400 hover:bg-teal-50 transition-all duration-200" id="login-bg-upload-area">
                                    <div class="space-y-3 text-center">
                                        <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto">
                                            <i class="fas fa-cloud-upload-alt text-2xl text-teal-600"></i>
                                        </div>
                                        <div class="space-y-1">
                                            <div class="flex text-sm text-gray-600 justify-center">
                                                <label for="login_background" class="relative cursor-pointer bg-white rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-teal-500">
                                                    <span>Upload background</span>
                                                    <input id="login_background" name="login_background" type="file" accept="image/*" class="sr-only" onchange="previewAuthBackground(this, 'login')">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 5MB</p>
                                        </div>
                                    </div>
                                </div>
                                @error('login_background')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Register Page Background -->
                            <div class="space-y-2">
                                <label for="register_background" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-image text-teal-600 mr-2"></i>Register Page Background
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-xl hover:border-teal-400 hover:bg-teal-50 transition-all duration-200" id="register-bg-upload-area">
                                    <div class="space-y-3 text-center">
                                        <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto">
                                            <i class="fas fa-cloud-upload-alt text-2xl text-teal-600"></i>
                                        </div>
                                        <div class="space-y-1">
                                            <div class="flex text-sm text-gray-600 justify-center">
                                                <label for="register_background" class="relative cursor-pointer bg-white rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-teal-500">
                                                    <span>Upload background</span>
                                                    <input id="register_background" name="register_background" type="file" accept="image/*" class="sr-only" onchange="previewAuthBackground(this, 'register')">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 5MB</p>
                                        </div>
                                    </div>
                                </div>
                                @error('register_background')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Welcome Text Customization -->
                            <div class="space-y-4">
                                <h4 class="text-lg font-semibold text-gray-900">Welcome Text Customization</h4>

                                <!-- Login Page Welcome Text -->
                                <div class="space-y-2">
                                    <label for="login_welcome_title" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-heading text-teal-600 mr-2"></i>Login Page Title
                                    </label>
                                    <input type="text" id="login_welcome_title" name="login_welcome_title"
                                           value="{{ \App\Models\SystemSetting::get('auth_login_title', 'Welcome to') }}"
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm"
                                           placeholder="e.g., Welcome to">
                                </div>

                                <div class="space-y-2">
                                    <label for="login_welcome_subtitle" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-heading text-teal-600 mr-2"></i>Login Page Subtitle
                                    </label>
                                    <input type="text" id="login_welcome_subtitle" name="login_welcome_subtitle"
                                           value="{{ \App\Models\SystemSetting::get('auth_login_subtitle', 'Travel Planner') }}"
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm"
                                           placeholder="e.g., Travel Planner">
                                </div>

                                <div class="space-y-2">
                                    <label for="login_welcome_description" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-align-left text-teal-600 mr-2"></i>Login Page Description
                                    </label>
                                    <textarea id="login_welcome_description" name="login_welcome_description" rows="3"
                                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 resize-none text-sm"
                                              placeholder="e.g., Plan your perfect journey with friends and family">{{ \App\Models\SystemSetting::get('auth_login_description', 'Plan your perfect journey with friends and family. Create unforgettable memories together.') }}</textarea>
                                </div>

                                <!-- Register Page Welcome Text -->
                                <div class="space-y-2">
                                    <label for="register_welcome_title" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-heading text-teal-600 mr-2"></i>Register Page Title
                                    </label>
                                    <input type="text" id="register_welcome_title" name="register_welcome_title"
                                           value="{{ \App\Models\SystemSetting::get('auth_register_title', 'Join Our') }}"
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm"
                                           placeholder="e.g., Join Our">
                                </div>

                                <div class="space-y-2">
                                    <label for="register_welcome_subtitle" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-heading text-teal-600 mr-2"></i>Register Page Subtitle
                                    </label>
                                    <input type="text" id="register_welcome_subtitle" name="register_welcome_subtitle"
                                           value="{{ \App\Models\SystemSetting::get('auth_register_subtitle', 'Travel Community') }}"
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm"
                                           placeholder="e.g., Travel Community">
                                </div>

                                <div class="space-y-2">
                                    <label for="register_welcome_description" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-align-left text-teal-600 mr-2"></i>Register Page Description
                                    </label>
                                    <textarea id="register_welcome_description" name="register_welcome_description" rows="3"
                                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 resize-none text-sm"
                                              placeholder="e.g., Start planning amazing adventures with friends and family">{{ \App\Models\SystemSetting::get('auth_register_description', 'Start planning amazing adventures with friends and family. Create unforgettable memories together.') }}</textarea>
                                </div>
                            </div>

                            <!-- Auth Pages Form Actions -->
                            <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-4 sm:p-6 border border-gray-200">
                                <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-sign-in-alt text-indigo-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Update Auth Pages</p>
                                            <p class="text-xs text-gray-500">Customize login and register appearance</p>
                                        </div>
                                    </div>
                                    <button type="submit"
                                            class="auth-button inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                                            style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; border: none; cursor: pointer;">
                                        <i class="fas fa-save mr-2"></i>
                                        Update Auth Pages
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Admin Notifications Section -->
                    <div class="space-y-8">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-red-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-bell text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Send Notifications</h3>
                                <p class="text-gray-600 text-sm">Send system announcements to users</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.settings.send-notification') }}" class="space-y-6">
                            @csrf

                            <!-- Notification Type -->
                            <div class="space-y-2">
                                <label for="notification_type" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-tag text-teal-600 mr-2"></i>Notification Type *
                                </label>
                                <select id="notification_type" name="notification_type" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm">
                                    <option value="">Select notification type</option>
                                    <option value="system_maintenance">🔧 System Maintenance</option>
                                    <option value="system_update">🔄 System Update</option>
                                    <option value="new_feature">✨ New Feature</option>
                                    <option value="announcement">📢 General Announcement</option>
                                    <option value="important">⚠️ Important Notice</option>
                                </select>
                            </div>

                            <!-- Recipients -->
                            <div class="space-y-2">
                                <label for="recipients" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-users text-teal-600 mr-2"></i>Recipients *
                                </label>
                                <select id="recipients" name="recipients" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm"
                                        onchange="toggleUserSelection()">
                                    <option value="">Select recipients</option>
                                    <option value="all">👥 All Users</option>
                                    <option value="specific">🎯 Specific Users</option>
                                </select>
                            </div>

                            <!-- Specific Users Selection (Hidden by default) -->
                            <div id="specific-users-section" class="space-y-2 hidden">
                                <label for="selected_users" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-user-check text-teal-600 mr-2"></i>Select Users
                                </label>
                                <div class="max-h-48 overflow-y-auto border-2 border-gray-200 rounded-xl p-4 space-y-2">
                                    @foreach(\App\Models\User::where('role', 'user')->orderBy('name')->get() as $user)
                                    <label class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded-lg cursor-pointer">
                                        <input type="checkbox" name="selected_users[]" value="{{ $user->id }}"
                                               class="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500">
                                        <div class="flex items-center space-x-3">
                                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                                 class="w-8 h-8 rounded-full object-cover">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                                <p class="text-xs text-gray-500">Select specific users to receive this notification</p>
                            </div>

                            <!-- Notification Title -->
                            <div class="space-y-2">
                                <label for="notification_title" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-heading text-teal-600 mr-2"></i>Notification Title *
                                </label>
                                <input type="text" id="notification_title" name="notification_title" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm"
                                       placeholder="e.g., System Maintenance Scheduled">
                            </div>

                            <!-- Notification Message -->
                            <div class="space-y-2">
                                <label for="notification_message" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-align-left text-teal-600 mr-2"></i>Notification Message *
                                </label>
                                <textarea id="notification_message" name="notification_message" rows="4" required
                                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 resize-none text-sm"
                                          placeholder="Enter the notification message..."></textarea>
                            </div>

                            <!-- Priority Level -->
                            <div class="space-y-2">
                                <label for="priority" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-exclamation-triangle text-teal-600 mr-2"></i>Priority Level
                                </label>
                                <select id="priority" name="priority"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-teal-100 focus:border-teal-500 transition-all duration-200 text-sm">
                                    <option value="normal">📋 Normal</option>
                                    <option value="high">⚠️ High</option>
                                    <option value="urgent">🚨 Urgent</option>
                                </select>
                            </div>

                            <!-- Send Notification Form Actions -->
                            <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-4 sm:p-6 border border-gray-200">
                                <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-bell text-orange-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Send Notification</p>
                                            <p class="text-xs text-gray-500">Broadcast message to selected users</p>
                                        </div>
                                    </div>
                                    <button type="submit"
                                            class="notification-button inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white font-semibold rounded-xl hover:from-orange-700 hover:to-red-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                                            style="background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%); color: white; border: none; cursor: pointer;"
                                            onclick="return confirm('Are you sure you want to send this notification?')">
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Send Notification
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Social Media Management Section -->
                    <div class="space-y-8">
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-share-alt text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Social Media Links</h3>
                                <p class="text-gray-600 text-sm">Manage social media links displayed on the landing page</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.settings.social-media') }}" class="space-y-6">
                            @csrf

                            <!-- Social Media Links -->
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Facebook -->
                                    <div class="space-y-2">
                                        <label for="facebook_url" class="block text-sm font-semibold text-gray-700">
                                            <i class="fab fa-facebook text-blue-600 mr-2"></i>Facebook URL
                                        </label>
                                        <input type="url" id="facebook_url" name="facebook_url"
                                               value="{{ \App\Models\SystemSetting::get('social_facebook_url', '') }}"
                                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-200 text-sm"
                                               placeholder="https://facebook.com/yourpage">
                                    </div>

                                    <!-- Twitter -->
                                    <div class="space-y-2">
                                        <label for="twitter_url" class="block text-sm font-semibold text-gray-700">
                                            <i class="fab fa-twitter text-blue-400 mr-2"></i>Twitter URL
                                        </label>
                                        <input type="url" id="twitter_url" name="twitter_url"
                                               value="{{ \App\Models\SystemSetting::get('social_twitter_url', '') }}"
                                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-200 text-sm"
                                               placeholder="https://twitter.com/yourhandle">
                                    </div>

                                    <!-- Instagram -->
                                    <div class="space-y-2">
                                        <label for="instagram_url" class="block text-sm font-semibold text-gray-700">
                                            <i class="fab fa-instagram text-pink-600 mr-2"></i>Instagram URL
                                        </label>
                                        <input type="url" id="instagram_url" name="instagram_url"
                                               value="{{ \App\Models\SystemSetting::get('social_instagram_url', '') }}"
                                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-pink-100 focus:border-pink-500 transition-all duration-200 text-sm"
                                               placeholder="https://instagram.com/yourhandle">
                                    </div>

                                    <!-- YouTube -->
                                    <div class="space-y-2">
                                        <label for="youtube_url" class="block text-sm font-semibold text-gray-700">
                                            <i class="fab fa-youtube text-red-600 mr-2"></i>YouTube URL
                                        </label>
                                        <input type="url" id="youtube_url" name="youtube_url"
                                               value="{{ \App\Models\SystemSetting::get('social_youtube_url', '') }}"
                                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-red-100 focus:border-red-500 transition-all duration-200 text-sm"
                                               placeholder="https://youtube.com/yourchannel">
                                    </div>

                                    <!-- LinkedIn -->
                                    <div class="space-y-2">
                                        <label for="linkedin_url" class="block text-sm font-semibold text-gray-700">
                                            <i class="fab fa-linkedin text-blue-700 mr-2"></i>LinkedIn URL
                                        </label>
                                        <input type="url" id="linkedin_url" name="linkedin_url"
                                               value="{{ \App\Models\SystemSetting::get('social_linkedin_url', '') }}"
                                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-200 text-sm"
                                               placeholder="https://linkedin.com/company/yourcompany">
                                    </div>

                                    <!-- TikTok -->
                                    <div class="space-y-2">
                                        <label for="tiktok_url" class="block text-sm font-semibold text-gray-700">
                                            <i class="fab fa-tiktok text-black mr-2"></i>TikTok URL
                                        </label>
                                        <input type="url" id="tiktok_url" name="tiktok_url"
                                               value="{{ \App\Models\SystemSetting::get('social_tiktok_url', '') }}"
                                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-gray-100 focus:border-gray-500 transition-all duration-200 text-sm"
                                               placeholder="https://tiktok.com/@yourhandle">
                                    </div>
                                </div>
                            </div>

                            <!-- Social Media Preview -->
                            <div class="space-y-4">
                                <h4 class="text-lg font-semibold text-gray-900">Preview</h4>
                                <div class="bg-gray-50 rounded-xl p-6">
                                    <div class="flex space-x-4">
                                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                            <i class="fab fa-facebook text-xl"></i>
                                        </a>
                                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                            <i class="fab fa-twitter text-xl"></i>
                                        </a>
                                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                            <i class="fab fa-instagram text-xl"></i>
                                        </a>
                                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                            <i class="fab fa-youtube text-xl"></i>
                                        </a>
                                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                            <i class="fab fa-linkedin text-xl"></i>
                                        </a>
                                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                            <i class="fab fa-tiktok text-xl"></i>
                                        </a>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-2">This is how the social media links will appear on the landing page footer</p>
                                </div>
                            </div>

                            <!-- Social Media Form Actions -->
                            <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-4 sm:p-6 border border-gray-200">
                                <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-share-alt text-pink-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Update Social Media</p>
                                            <p class="text-xs text-gray-500">Links will appear on the landing page</p>
                                        </div>
                                    </div>
                                    <button type="submit"
                                            class="social-media-button inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-600 to-rose-600 text-white font-semibold rounded-xl hover:from-pink-700 hover:to-rose-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                                            style="background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%); color: white; border: none; cursor: pointer;">
                                        <i class="fas fa-save mr-2"></i>
                                        Update Social Media
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleCustomCurrencyForm() {
    const form = document.getElementById('custom-currency-form');
    form.classList.toggle('hidden');
}

function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add preview functionality here if needed
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewIcon(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add preview functionality here if needed
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewAuthBackground(input, type) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add preview functionality here if needed
            console.log(`${type} background preview loaded`);
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function toggleUserSelection() {
    const recipients = document.getElementById('recipients').value;
    const specificUsersSection = document.getElementById('specific-users-section');

    if (recipients === 'specific') {
        specificUsersSection.classList.remove('hidden');
    } else {
        specificUsersSection.classList.add('hidden');
        // Uncheck all user checkboxes when hiding the section
        const checkboxes = specificUsersSection.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(checkbox => checkbox.checked = false);
    }
}
</script>
@endsection

<style>
/* Ensure buttons are visible with high contrast */
.admin-settings button[type="submit"] {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;
    color: white !important;
    border: none !important;
    cursor: pointer !important;
    font-weight: 600 !important;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1) !important;
}

.admin-settings button[type="submit"]:hover {
    background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

/* Specific button styles */
.admin-settings .branding-button {
    background: linear-gradient(135deg, #9333ea 0%, #ec4899 100%) !important;
}

.admin-settings .branding-button:hover {
    background: linear-gradient(135deg, #7c2d12 0%, #be185d 100%) !important;
}

.admin-settings .currency-button {
    background: linear-gradient(135deg, #16a34a 0%, #059669 100%) !important;
}

.admin-settings .currency-button:hover {
    background: linear-gradient(135deg, #15803d 0%, #047857 100%) !important;
}

.admin-settings .auth-button {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;
}

.admin-settings .auth-button:hover {
    background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%) !important;
}

.admin-settings .notification-button {
    background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%) !important;
}

.admin-settings .notification-button:hover {
    background: linear-gradient(135deg, #c2410c 0%, #b91c1c 100%) !important;
}

.admin-settings .social-media-button {
    background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%) !important;
}

.admin-settings .social-media-button:hover {
    background: linear-gradient(135deg, #db2777 0%, #e11d48 100%) !important;
}
</style>
