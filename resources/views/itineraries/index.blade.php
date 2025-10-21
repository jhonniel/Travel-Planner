@extends('layouts.travel-planner')

@section('title', 'Itineraries')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-2xl shadow-md p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Itinerary</h1>
                <p class="text-gray-600 mt-1">{{ $travel->title }} - {{ $travel->destination }}</p>
            </div>
            <a href="{{ route('travels.itineraries.create', $travel->id) }}"
               class="inline-flex items-center px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Add Itinerary Item
            </a>
        </div>

        @if($itineraries->count() > 0)
            <div class="space-y-4">
                @foreach($itineraries->groupBy('date') as $date => $dayItineraries)
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                            </h3>
                        </div>

                        <div class="divide-y divide-gray-200">
                            @foreach($dayItineraries as $itinerary)
                                <div class="p-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-start justify-between mb-3">
                                                <div class="flex-1 min-w-0 pr-4">
                                                    <div class="flex items-center mb-3">
                                                        <h4 class="text-lg font-semibold text-gray-900">{{ $itinerary->title }}</h4>
                                                        <span class="ml-3 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                                            @if($itinerary->activity_type === 'accommodation') bg-blue-100 text-blue-800
                                                            @elseif($itinerary->activity_type === 'transport') bg-green-100 text-green-800
                                                            @elseif($itinerary->activity_type === 'food') bg-yellow-100 text-yellow-800
                                                            @elseif($itinerary->activity_type === 'activity') bg-purple-100 text-purple-800
                                                            @elseif($itinerary->activity_type === 'shopping') bg-pink-100 text-pink-800
                                                            @elseif($itinerary->activity_type === 'sightseeing') bg-indigo-100 text-indigo-800
                                                            @else bg-gray-100 text-gray-800
                                                            @endif">
                                                            {{ ucfirst(str_replace('_', ' ', $itinerary->activity_type)) }}
                                                        </span>
                                                    </div>

                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3 text-sm text-gray-600">
                                                        <div class="flex items-center">
                                                            <i class="fas fa-clock mr-2 text-gray-400 w-4"></i>
                                                            <span>{{ \Carbon\Carbon::parse($itinerary->start_time)->format('g:i A') }}
                                                            @if($itinerary->end_time)
                                                                - {{ \Carbon\Carbon::parse($itinerary->end_time)->format('g:i A') }}
                                                                <span class="ml-2 text-gray-500">({{ $itinerary->formatted_duration }})</span>
                                                            @endif</span>
                                                        </div>

                                                        <div class="flex items-center">
                                                            <i class="fas fa-map-marker-alt mr-2 text-gray-400 w-4"></i>
                                                            <span>{{ $itinerary->location }}</span>
                                                        </div>

                                                        @if($itinerary->estimated_cost)
                                                            <div class="flex items-center">
                                                                <i class="fas fa-coins mr-2 text-gray-400 w-4"></i>
                                                                <span>{{ \App\Helpers\CurrencyHelper::format($itinerary->estimated_cost, $itinerary->currency ?? \App\Models\SystemSetting::getDefaultCurrency()) }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- Image Display - Right Side with Perfect Alignment -->
                                                @if($itinerary->image)
                                                    <div class="flex-shrink-0 ml-4 flex items-start pt-1">
                                                        <img src="{{ asset('storage/' . $itinerary->image) }}"
                                                             alt="{{ $itinerary->title }}"
                                                             class="h-20 w-20 object-cover rounded-lg shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer border-2 border-gray-200 hover:border-gray-300"
                                                             onclick="openImageModal('{{ asset('storage/' . $itinerary->image) }}', '{{ $itinerary->title }}')">
                                                    </div>
                                                @endif
                                            </div>


                                            @if($itinerary->description)
                                                <p class="text-gray-600 text-sm mb-2">{{ $itinerary->description }}</p>
                                            @endif

                                            @if($itinerary->notes)
                                                <p class="text-gray-500 text-sm italic">{{ $itinerary->notes }}</p>
                                            @endif
                                        </div>

                                        <div class="flex items-center space-x-2 ml-4">
                                            <a href="{{ route('travels.itineraries.edit', [$travel->id, $itinerary->id]) }}"
                                               class="text-teal-600 hover:text-teal-800" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form method="POST" action="{{ route('travels.itineraries.destroy', [$travel->id, $itinerary->id]) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" title="Delete" onclick="return confirm('Are you sure you want to delete this itinerary item?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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
                <i class="fas fa-calendar-alt text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No itinerary items yet</h3>
                <p class="text-gray-500 mb-4">Start planning your trip by adding itinerary items.</p>
                <a href="{{ route('travels.itineraries.create', $travel->id) }}"
                   class="inline-flex items-center px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Add First Itinerary Item
                </a>
            </div>
        @endif
    </div>
</div>

<script>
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
</script>
@endsection
