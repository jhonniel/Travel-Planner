@extends('layouts.travel-planner')

@section('title', $itinerary->title)

@section('content')
<div class="min-h-screen bg-gray-50 py-4 sm:py-6 lg:py-8">
    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 xl:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 sm:mb-8">
            <ol class="flex flex-wrap items-center space-x-1 sm:space-x-2 text-xs sm:text-sm text-gray-500">
                <li><a href="{{ route('dashboard') }}" class="hover:text-teal-600 transition-colors">Dashboard</a></li>
                <li><i class="fas fa-chevron-right text-xs"></i></li>
                <li><a href="{{ route('travels.show', $travel->id) }}" class="hover:text-teal-600 transition-colors truncate max-w-32 sm:max-w-none">{{ $travel->title }}</a></li>
                <li><i class="fas fa-chevron-right text-xs"></i></li>
                <li class="text-gray-900 font-medium truncate max-w-32 sm:max-w-none">{{ $itinerary->title }}</li>
            </ol>
        </nav>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
            <!-- Enhanced Header -->
            <div class="relative bg-gradient-to-br from-teal-500 via-blue-600 to-purple-700 px-4 sm:px-6 lg:px-8 py-8 sm:py-10 lg:py-12 text-white">
                <div class="absolute inset-0 bg-black bg-opacity-10"></div>
                <div class="relative">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex flex-col sm:flex-row sm:items-center mb-4">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4 mb-3 sm:mb-0">
                                    <i class="fas fa-{{ $itinerary->activity_type === 'accommodation' ? 'bed' : ($itinerary->activity_type === 'transport' ? 'car' : ($itinerary->activity_type === 'food' ? 'utensils' : ($itinerary->activity_type === 'activity' ? 'gamepad' : ($itinerary->activity_type === 'shopping' ? 'shopping-bag' : ($itinerary->activity_type === 'sightseeing' ? 'camera' : 'star'))))) }} text-xl sm:text-2xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-2">{{ $itinerary->title }}</h1>
                                    <div class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-4 lg:space-x-6 text-teal-100">
                                        <span class="inline-flex items-center px-3 sm:px-4 py-1 sm:py-2 rounded-full text-xs sm:text-sm font-medium bg-white bg-opacity-20 backdrop-blur-sm">
                                            <i class="fas fa-{{ $itinerary->activity_type === 'accommodation' ? 'bed' : ($itinerary->activity_type === 'transport' ? 'car' : ($itinerary->activity_type === 'food' ? 'utensils' : ($itinerary->activity_type === 'activity' ? 'gamepad' : ($itinerary->activity_type === 'shopping' ? 'shopping-bag' : ($itinerary->activity_type === 'sightseeing' ? 'camera' : 'star'))))) }} mr-2"></i>
                                            {{ ucfirst(str_replace('_', ' ', $itinerary->activity_type)) }}
                                        </span>
                                        <span class="inline-flex items-center text-sm sm:text-base lg:text-lg">
                                            <i class="fas fa-calendar mr-2"></i>
                                            {{ $itinerary->date->format('M j, Y') }}
                                        </span>
                                        <span class="inline-flex items-center text-sm sm:text-base lg:text-lg">
                                            <i class="fas fa-clock mr-2"></i>
                                            {{ $itinerary->start_time->format('g:i A') }}
                                            @if($itinerary->end_time)
                                                - {{ $itinerary->end_time->format('g:i A') }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-2 sm:space-y-0 sm:space-x-3 mt-6 lg:mt-0">
                            <a href="{{ route('travels.show', $travel->id) }}"
                               class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl transition-all duration-200 flex items-center justify-center space-x-2" title="Back to Travel">
                                <i class="fas fa-arrow-left"></i>
                                <span class="hidden sm:inline">Back to Travel</span>
                            </a>
                            <a href="{{ route('itineraries.edit', $itinerary->id) }}"
                               class="bg-white text-teal-600 hover:bg-teal-50 px-4 sm:px-6 py-2 sm:py-3 rounded-xl transition-all duration-200 flex items-center justify-center space-x-2 font-medium" title="Edit">
                                <i class="fas fa-edit"></i>
                                <span>Edit Itinerary</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-4 sm:p-6 lg:p-8">
                <!-- Top Row: Actions and Quick Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
                    <!-- Actions Section - Now at the top -->
                    <div class="md:col-span-1 lg:col-span-1 order-1">
                        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm lg:sticky lg:top-8 h-full flex flex-col">
                            <div class="flex items-center mb-6">
                                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-cogs text-indigo-600 text-lg"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900">Actions</h3>
                            </div>

                            <div class="space-y-4 flex-1 flex flex-col">
                                <!-- Status Update -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-3">Update Status</label>
                                    <div class="relative">
                                        <button onclick="toggleStatusDropdown({{ $itinerary->id }})"
                                                class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-left transition-all duration-200
                                                    @if($itinerary->status === 'planned') text-blue-600 border-blue-200
                                                    @elseif($itinerary->status === 'completed') text-green-600 border-green-200
                                                    @elseif($itinerary->status === 'skipped') text-yellow-600 border-yellow-200
                                                    @elseif($itinerary->status === 'missed') text-red-600 border-red-200
                                                    @else text-gray-600 @endif">
                                            <i class="{{ $itinerary->status_icon }} mr-3"></i>{{ $itinerary->status_label }}
                                            <i class="fas fa-chevron-down float-right mt-1"></i>
                                        </button>

                                        <!-- Hidden Status Dropdown -->
                                        <div id="status-dropdown-{{ $itinerary->id }}" class="hidden absolute top-full left-0 right-0 mt-2 bg-white border-2 border-gray-200 rounded-xl shadow-xl z-10">
                                            <div class="py-2">
                                                <button onclick="updateItineraryStatus({{ $itinerary->id }}, 'planned')"
                                                        class="w-full text-left px-4 py-3 text-sm hover:bg-blue-50 text-blue-600 {{ $itinerary->status === 'planned' ? 'bg-blue-50 font-medium' : '' }} transition-colors">
                                                    <i class="fas fa-clock mr-3"></i>Planned
                                                </button>
                                                <button onclick="updateItineraryStatus({{ $itinerary->id }}, 'completed')"
                                                        class="w-full text-left px-4 py-3 text-sm hover:bg-green-50 text-green-600 {{ $itinerary->status === 'completed' ? 'bg-green-50 font-medium' : '' }} transition-colors">
                                                    <i class="fas fa-check-circle mr-3"></i>Completed
                                                </button>
                                                <button onclick="updateItineraryStatus({{ $itinerary->id }}, 'skipped')"
                                                        class="w-full text-left px-4 py-3 text-sm hover:bg-yellow-50 text-yellow-600 {{ $itinerary->status === 'skipped' ? 'bg-yellow-50 font-medium' : '' }} transition-colors">
                                                    <i class="fas fa-forward mr-3"></i>Skipped
                                                </button>
                                                <button onclick="updateItineraryStatus({{ $itinerary->id }}, 'missed')"
                                                        class="w-full text-left px-4 py-3 text-sm hover:bg-red-50 text-red-600 {{ $itinerary->status === 'missed' ? 'bg-red-50 font-medium' : '' }} transition-colors">
                                                    <i class="fas fa-times-circle mr-3"></i>Missed
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex-1 flex flex-col justify-end space-y-4">
                                    <a href="{{ route('itineraries.edit', $itinerary->id) }}"
                                       class="w-full bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-xl transition-all duration-200 flex items-center justify-center font-medium shadow-sm hover:shadow-md">
                                        <i class="fas fa-edit mr-3"></i>Edit Itinerary
                                    </a>

                                    <a href="{{ route('travels.show', $travel->id) }}"
                                       class="w-full bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white px-6 py-3 rounded-xl transition-all duration-200 flex items-center justify-center font-medium shadow-sm hover:shadow-md">
                                        <i class="fas fa-arrow-left mr-3"></i>Back to Travel
                                    </a>

                                    @if($itinerary->estimated_cost > 0 && !$itinerary->imported_as_expense)
                                        <form method="POST" action="{{ route('travels.expenses.import-from-itinerary', $travel->id) }}" class="w-full">
                                            @csrf
                                            <input type="hidden" name="itinerary_ids[]" value="{{ $itinerary->id }}">
                                            <button type="submit"
                                                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-xl transition-all duration-200 flex items-center justify-center font-medium shadow-sm hover:shadow-md"
                                                    onclick="return confirm('Convert this itinerary item to an expense?')">
                                                <i class="fas fa-calculator mr-3"></i>Add as Expense
                                            </button>
                                        </form>
                                    @elseif($itinerary->imported_as_expense)
                                        <div class="w-full bg-green-50 border-2 border-green-200 text-green-800 px-6 py-3 rounded-xl flex items-center justify-center mb-4">
                                            <i class="fas fa-check-circle mr-3"></i>Already Imported as Expense
                                        </div>
                                        <form method="POST" action="{{ route('travels.itineraries.unlink-expense', [$travel->id, $itinerary->id]) }}" class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-6 py-3 rounded-xl transition-all duration-200 flex items-center justify-center font-medium shadow-sm hover:shadow-md"
                                                    onclick="return confirm('Are you sure you want to unlink this itinerary from its expense? This will delete the expense and allow you to re-import it.')">
                                                <i class="fas fa-unlink mr-3"></i>Unlink from Expense
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Details - Compact view -->
                    <div class="md:col-span-1 lg:col-span-1 order-2">
                        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm h-full flex flex-col">
                            <div class="flex items-center mb-6">
                                <div class="w-10 h-10 bg-teal-100 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-info-circle text-teal-600 text-lg"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900">Quick Details</h3>
                            </div>

                            <div class="space-y-4 flex-1 flex flex-col justify-center">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-gray-900 mb-1">{{ $itinerary->date->format('M j') }}</div>
                                    <div class="text-sm text-gray-600">{{ $itinerary->date->format('Y') }}</div>
                                </div>

                                <div class="text-center py-3 border-y border-gray-100">
                                    <div class="text-lg font-semibold text-gray-900">
                                        {{ $itinerary->start_time->format('g:i A') }}
                                        @if($itinerary->end_time)
                                            - {{ $itinerary->end_time->format('g:i A') }}
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-600">Duration</div>
                                </div>

                                <div class="text-center">
                                    <span class="status-badge inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($itinerary->status === 'planned') bg-blue-100 text-blue-800
                                        @elseif($itinerary->status === 'completed') bg-green-100 text-green-800
                                        @elseif($itinerary->status === 'skipped') bg-yellow-100 text-yellow-800
                                        @elseif($itinerary->status === 'missed') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        <i class="{{ $itinerary->status_icon }} mr-2"></i>{{ $itinerary->status_label }}
                                    </span>
                                </div>

                                @if($itinerary->estimated_cost)
                                    <div class="text-center py-3 border-t border-gray-100">
                                        <div class="text-xl font-bold text-gray-900">{{ \App\Helpers\CurrencyHelper::format($itinerary->estimated_cost, $itinerary->currency ?? \App\Models\SystemSetting::getDefaultCurrency()) }}</div>
                                        <div class="text-sm text-gray-600">Estimated Cost</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Image Section -->
                    @if($itinerary->image)
                        <div class="md:col-span-2 lg:col-span-2 order-3">
                            <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm h-full flex flex-col">
                                <div class="flex items-center mb-4">
                                    <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                                        <i class="fas fa-image text-purple-600 text-lg"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-900">Reference Image</h3>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-3 sm:p-4 flex-1 flex items-center justify-center">
                                    <div class="relative w-full h-full max-h-64 sm:max-h-80 overflow-hidden rounded-xl">
                                        <img src="{{ asset('storage/' . $itinerary->image) }}"
                                             alt="{{ $itinerary->title }}"
                                             class="absolute inset-0 w-full h-full object-cover rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer"
                                             onclick="openImageModal('{{ asset('storage/' . $itinerary->image) }}', '{{ $itinerary->title }}')">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Main Content Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                    <!-- Left Column: Description and Location -->
                    <div class="space-y-4 sm:space-y-6 lg:space-y-8">
                        <!-- Description -->
                        @if($itinerary->description)
                            <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm">
                                <div class="flex items-center mb-4">
                                    <div class="w-10 h-10 bg-teal-100 rounded-xl flex items-center justify-center mr-4">
                                        <i class="fas fa-align-left text-teal-600 text-lg"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-900">Description</h3>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-6">
                                    <p class="text-gray-700 leading-relaxed text-lg">{{ $itinerary->description }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Location -->
                        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-map-marker-alt text-blue-600 text-lg"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900">Location</h3>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-6">
                                <p class="text-gray-900 text-xl font-medium">{{ $itinerary->location }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Notes and Additional Info -->
                    <div class="space-y-4 sm:space-y-6 lg:space-y-8">
                        <!-- Notes -->
                        @if($itinerary->notes)
                            <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm">
                                <div class="flex items-center mb-4">
                                    <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center mr-4">
                                        <i class="fas fa-sticky-note text-yellow-600 text-lg"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-900">Notes</h3>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-6">
                                    <p class="text-gray-700 leading-relaxed text-lg">{{ $itinerary->notes }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Additional Details -->
                        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm">
                            <div class="flex items-center mb-6">
                                <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-list text-gray-600 text-lg"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900">Additional Information</h3>
                            </div>

                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                    <span class="text-gray-600 font-medium">Activity Type:</span>
                                    <span class="font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $itinerary->activity_type)) }}</span>
                                </div>

                                <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                    <span class="text-gray-600 font-medium">Created:</span>
                                    <span class="font-semibold text-gray-900">{{ $itinerary->created_at->format('M j, Y') }}</span>
                                </div>

                                <div class="flex justify-between items-center py-3">
                                    <span class="text-gray-600 font-medium">Last Updated:</span>
                                    <span class="font-semibold text-gray-900">{{ $itinerary->updated_at->format('M j, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openImageModal(imageSrc, title) {
    // Create modal if it doesn't exist
    let modal = document.getElementById('image-modal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'image-modal';
        modal.className = 'fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-50 hidden backdrop-blur-sm';
        modal.innerHTML = `
            <div class="relative max-w-6xl max-h-full p-8">
                <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300 z-10 bg-black bg-opacity-50 rounded-full w-12 h-12 flex items-center justify-center transition-all duration-200 hover:bg-opacity-70">
                    <i class="fas fa-times"></i>
                </button>
                <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">
                    <img id="modal-image" src="" alt="" class="max-w-full max-h-[80vh] object-contain">
                    <div class="p-6 bg-gray-50">
                        <p id="modal-title" class="text-gray-900 text-center text-xl font-semibold"></p>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    // Set image and title
    document.getElementById('modal-image').src = imageSrc;
    document.getElementById('modal-title').textContent = title;

    // Show modal with animation
    modal.classList.remove('hidden');
    modal.style.opacity = '0';
    modal.style.transform = 'scale(0.9)';

    setTimeout(() => {
        modal.style.transition = 'all 0.3s ease-out';
        modal.style.opacity = '1';
        modal.style.transform = 'scale(1)';
    }, 10);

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
        modal.style.transition = 'all 0.2s ease-in';
        modal.style.opacity = '0';
        modal.style.transform = 'scale(0.9)';

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }
}

function toggleStatusDropdown(itineraryId) {
    // Close all other dropdowns first
    document.querySelectorAll('[id^="status-dropdown-"]').forEach(dropdown => {
        if (dropdown.id !== `status-dropdown-${itineraryId}`) {
            dropdown.classList.add('hidden');
        }
    });

    // Toggle the current dropdown
    const dropdown = document.getElementById(`status-dropdown-${itineraryId}`);
    dropdown.classList.toggle('hidden');
}

function updateItineraryStatus(itineraryId, status) {
    // Hide the dropdown
    const dropdown = document.getElementById(`status-dropdown-${itineraryId}`);
    dropdown.classList.add('hidden');

    // Show loading state on the button
    const button = dropdown.previousElementSibling;
    const originalContent = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';

    // Make AJAX request to update status
    fetch(`/travels/{{ $travel->id }}/itineraries/${itineraryId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the status badge in the details section
            const statusBadge = document.querySelector('.status-badge');
            if (statusBadge) {
                statusBadge.className = `status-badge inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${getStatusBadgeClass(status)}`;
                statusBadge.innerHTML = `<i class="${data.status_icon} mr-1"></i>${data.status_label}`;
            }

            // Update the button content
            button.innerHTML = `<i class="${data.status_icon} mr-2"></i>${data.status_label}<i class="fas fa-chevron-down float-right mt-0.5"></i>`;
            button.className = `w-full border border-gray-300 rounded-lg px-3 py-2 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 text-left ${getStatusTextClass(status)}`;

            // Show success message
            showToast('Status updated successfully!', 'success');
        } else {
            // Revert the button content
            button.innerHTML = originalContent;
            showToast('Failed to update status', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // Revert the button content
        button.innerHTML = originalContent;
        showToast('Failed to update status', 'error');
    })
    .finally(() => {
        button.disabled = false;
    });
}

function getStatusBadgeClass(status) {
    switch(status) {
        case 'planned': return 'bg-blue-100 text-blue-800';
        case 'completed': return 'bg-green-100 text-green-800';
        case 'skipped': return 'bg-yellow-100 text-yellow-800';
        case 'missed': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

function getStatusTextClass(status) {
    switch(status) {
        case 'planned': return 'text-blue-600';
        case 'completed': return 'text-green-600';
        case 'skipped': return 'text-yellow-600';
        case 'missed': return 'text-red-600';
        default: return 'text-gray-600';
    }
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

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('[id^="status-dropdown-"]') && !event.target.closest('button[onclick^="toggleStatusDropdown"]')) {
        document.querySelectorAll('[id^="status-dropdown-"]').forEach(dropdown => {
            dropdown.classList.add('hidden');
        });
    }
});
</script>
@endsection
