@extends('layouts.travel-planner')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="w-full px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full mb-6">
                <i class="fas fa-user-circle text-3xl text-white"></i>
            </div>
            <h1 class="text-5xl font-bold text-gray-900 mb-6">
                My Templates
            </h1>
            <p class="text-xl text-gray-600 max-w-4xl mx-auto leading-relaxed mb-8">
                Manage your travel templates and see how many times they've been copied by the community.
            </p>
            <a href="{{ route('templates.create') }}"
               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-2xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-plus mr-3"></i>
                Create New Template
            </a>
        </div>

        <!-- Templates Grid -->
        @if($templates->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-8">
                @foreach($templates as $template)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <!-- Template Image -->
                        <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 relative overflow-hidden">
                            @if($template->image_path)
                                <img src="{{ asset('storage/' . $template->image_path) }}"
                                     alt="{{ $template->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <i class="fas fa-map-marked-alt text-6xl text-white opacity-50"></i>
                                </div>
                            @endif

                            <!-- Status Badges -->
                            <div class="absolute top-4 left-4 flex flex-col space-y-2">
                                @if($template->is_featured)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-400 text-yellow-900">
                                        <i class="fas fa-star mr-1"></i>
                                        Featured
                                    </span>
                                @endif

                                @if($template->is_public)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-400 text-green-900">
                                        <i class="fas fa-globe mr-1"></i>
                                        Public
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-400 text-gray-900">
                                        <i class="fas fa-lock mr-1"></i>
                                        Private
                                    </span>
                                @endif
                            </div>

                            <!-- Copy Count -->
                            <div class="absolute top-4 right-4">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-black bg-opacity-50 text-white">
                                    <i class="fas fa-copy mr-1"></i>
                                    {{ $template->copy_count }}
                                </span>
                            </div>
                        </div>

                        <!-- Template Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">
                                {{ $template->title }}
                            </h3>

                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                {{ $template->description ?: 'No description provided.' }}
                            </p>

                            <!-- Template Details -->
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                                    <span>{{ $template->destination }}</span>
                                </div>

                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-calendar mr-2 text-green-500"></i>
                                    <span>{{ $template->start_date->format('M d') }} - {{ $template->end_date->format('M d, Y') }}</span>
                                </div>

                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-clock mr-2 text-purple-500"></i>
                                    <span>{{ $template->duration }} {{ Str::plural('day', $template->duration) }}</span>
                                </div>

                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-dollar-sign mr-2 text-yellow-500"></i>
                                    <span>{{ $template->formatted_budget }}</span>
                                </div>
                            </div>

                            <!-- Created Date -->
                            <div class="text-xs text-gray-500 mb-4">
                                Created {{ $template->created_at->diffForHumans() }}
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex space-x-2">
                                <a href="{{ route('templates.show', $template) }}"
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors text-sm">
                                    <i class="fas fa-eye mr-1"></i>
                                    View
                                </a>

                                <a href="{{ route('templates.edit', $template) }}"
                                   class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-100 text-blue-700 font-medium rounded-lg hover:bg-blue-200 transition-colors text-sm">
                                    <i class="fas fa-edit mr-1"></i>
                                    Edit
                                </a>

                                <form action="{{ route('templates.destroy', $template) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this template?')" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center px-3 py-2 bg-red-100 text-red-700 font-medium rounded-lg hover:bg-red-200 transition-colors text-sm">
                                        <i class="fas fa-trash mr-1"></i>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $templates->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marked-alt text-4xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No templates created yet</h3>
                <p class="text-gray-600 mb-6">Start sharing your travel experiences by creating your first template!</p>
                <a href="{{ route('templates.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>
                    Create Your First Template
                </a>
            </div>
        @endif
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
