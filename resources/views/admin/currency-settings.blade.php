@extends('layouts.travel-planner')

@section('title', 'Currency Settings')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold mb-2">
                        <i class="fas fa-coins mr-3"></i>Currency Settings
                    </h1>
                    <p class="text-blue-100">Manage the default currency used throughout the system</p>
                </div>
                <div class="hidden sm:block">
                    <i class="fas fa-globe text-6xl text-blue-200"></i>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg">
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Currency Settings Form -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-cog mr-2 text-blue-600"></i>Default Currency
                        </h3>

                        <form method="POST" action="{{ route('admin.currency.update') }}" class="space-y-6">
                            @csrf

                            <div>
                                <label for="default_currency" class="block text-sm font-medium text-gray-700 mb-2">
                                    Select Default Currency
                                </label>
                                <select id="default_currency" name="default_currency" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('default_currency') border-red-500 @enderror">
                                    @foreach($availableCurrencies as $code => $name)
                                        <option value="{{ $code }}" {{ $currentCurrency === $code ? 'selected' : '' }}>
                                            {{ $code }} - {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('default_currency')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-info-circle text-blue-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-blue-800">Important Note</h4>
                                        <p class="text-sm text-blue-700 mt-1">
                                            Changing the default currency will affect all new expenses and itinerary items.
                                            Existing data will retain their original currency values.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end space-x-4">
                                <a href="{{ route('admin.index') }}"
                                   class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                    Cancel
                                </a>
                                <button type="submit"
                                        class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-save mr-2"></i>Save Changes
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Custom Currencies Management -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">
                                <i class="fas fa-plus-circle mr-2 text-green-600"></i>Custom Currencies
                            </h3>
                            <button onclick="showAddCurrencyForm()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Add Currency
                            </button>
                        </div>

                        <!-- Add Custom Currency Form (Hidden by default) -->
                        <div id="add-currency-form" class="bg-white rounded-lg p-4 mb-4 hidden">
                            <h4 class="text-md font-semibold text-gray-900 mb-4">Add New Custom Currency</h4>
                            <form method="POST" action="{{ route('admin.custom-currencies.store') }}">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Currency Code *</label>
                                        <input type="text" id="code" name="code" required maxlength="3"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('code') border-red-500 @enderror"
                                               placeholder="e.g., BTC, ETH">
                                        <p class="text-xs text-gray-500 mt-1">3-letter ISO code (e.g., BTC, ETH, XRP)</p>
                                        @error('code')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Currency Name *</label>
                                        <input type="text" id="name" name="name" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('name') border-red-500 @enderror"
                                               placeholder="e.g., Bitcoin, Ethereum">
                                        @error('name')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="symbol" class="block text-sm font-medium text-gray-700 mb-2">Currency Symbol *</label>
                                        <input type="text" id="symbol" name="symbol" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('symbol') border-red-500 @enderror"
                                               placeholder="e.g., ₿, Ξ, ₽">
                                        @error('symbol')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="decimal_places" class="block text-sm font-medium text-gray-700 mb-2">Decimal Places *</label>
                                        <select id="decimal_places" name="decimal_places" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('decimal_places') border-red-500 @enderror">
                                            <option value="0">0 (Whole numbers)</option>
                                            <option value="1">1</option>
                                            <option value="2" selected>2 (Standard)</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                        </select>
                                        @error('decimal_places')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2">
                                        <label for="locale" class="block text-sm font-medium text-gray-700 mb-2">Locale (Optional)</label>
                                        <select id="locale" name="locale"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('locale') border-red-500 @enderror">
                                            <option value="">Select locale...</option>
                                            @foreach($supportedLocales as $code => $name)
                                                <option value="{{ $code }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                        <p class="text-xs text-gray-500 mt-1">Used for PHP Intl formatting (if available)</p>
                                        @error('locale')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2">
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                                        <textarea id="description" name="description" rows="2"
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('description') border-red-500 @enderror"
                                                  placeholder="Brief description of this currency..."></textarea>
                                        @error('description')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-4 flex justify-end space-x-3">
                                    <button type="button" onclick="hideAddCurrencyForm()"
                                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                        <i class="fas fa-save mr-2"></i>Add Currency
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Custom Currencies List -->
                        @if($customCurrencies->count() > 0)
                            <div class="space-y-3">
                                @foreach($customCurrencies as $currency)
                                    <div class="bg-white rounded-lg p-4 border border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex items-center">
                                                    <span class="text-2xl font-bold text-gray-900 mr-2">{{ $currency->symbol }}</span>
                                                    <div>
                                                        <p class="font-medium text-gray-900">{{ $currency->name }}</p>
                                                        <p class="text-sm text-gray-500">{{ $currency->code }} • {{ $currency->decimal_places }} decimal places</p>
                                                        @if($currency->description)
                                                            <p class="text-xs text-gray-400">{{ $currency->description }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex items-center">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $currency->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                        {{ $currency->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                <button onclick="toggleCurrency({{ $currency->id }})"
                                                        class="text-sm px-3 py-1 rounded {{ $currency->is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                                    {{ $currency->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                                <button onclick="deleteCurrency({{ $currency->id }})"
                                                        class="text-sm px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200">
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-coins text-4xl mb-4"></i>
                                <p>No custom currencies added yet.</p>
                                <p class="text-sm">Click "Add Currency" to create your first custom currency.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Information Panel -->
                <div class="space-y-6">
                    <!-- Current Settings -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-info-circle mr-2 text-blue-600"></i>Current Settings
                        </h3>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Default Currency:</span>
                                <span class="font-medium text-gray-900">{{ $currentCurrency }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Currency Symbol:</span>
                                <span class="font-medium text-gray-900">
                                    @switch($currentCurrency)
                                        @case('USD') $ @break
                                        @case('EUR') € @break
                                        @case('GBP') £ @break
                                        @case('JPY') ¥ @break
                                        @case('CAD') C$ @break
                                        @case('AUD') A$ @break
                                        @case('CHF') CHF @break
                                        @case('CNY') ¥ @break
                                        @case('INR') ₹ @break
                                        @case('BRL') R$ @break
                                        @case('MXN') MX$ @break
                                        @case('KRW') ₩ @break
                                        @case('SGD') S$ @break
                                        @case('HKD') HK$ @break
                                        @case('NZD') NZ$ @break
                                        @default $ @break
                                    @endswitch
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Supported Currencies -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-list mr-2 text-blue-600"></i>Supported Currencies
                        </h3>

                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            @foreach($availableCurrencies as $code => $name)
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-600">{{ $code }}</span>
                                    <span class="text-gray-900">{{ $name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-bolt mr-2 text-blue-600"></i>Quick Actions
                        </h3>

                        <div class="space-y-3">
                            <a href="{{ route('admin.index') }}"
                               class="flex items-center text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back to Admin Dashboard
                            </a>

                            <a href="{{ route('admin.users') }}"
                               class="flex items-center text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                <i class="fas fa-users mr-2"></i>
                                Manage Users
                            </a>

                            <a href="{{ route('admin.travels') }}"
                               class="flex items-center text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                <i class="fas fa-map-marked-alt mr-2"></i>
                                Manage Travels
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Custom Currency Management Functions
    function showAddCurrencyForm() {
        document.getElementById('add-currency-form').classList.remove('hidden');
    }

    function hideAddCurrencyForm() {
        document.getElementById('add-currency-form').classList.add('hidden');
        // Reset form
        document.querySelector('#add-currency-form form').reset();
    }

    function toggleCurrency(currencyId) {
        if (confirm('Are you sure you want to toggle this currency status?')) {
            fetch(`/admin/custom-currencies/${currencyId}/toggle`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to toggle currency'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while toggling the currency');
            });
        }
    }

    function deleteCurrency(currencyId) {
        if (confirm('Are you sure you want to delete this currency? This action cannot be undone.')) {
            fetch(`/admin/custom-currencies/${currencyId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete currency'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting the currency');
            });
        }
    }

    // Auto-uppercase currency code
    document.addEventListener('DOMContentLoaded', function() {
        const codeInput = document.getElementById('code');
        if (codeInput) {
            codeInput.addEventListener('input', function() {
                this.value = this.value.toUpperCase();
            });
        }
    });
</script>
@endsection
