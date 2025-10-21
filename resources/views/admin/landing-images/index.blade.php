@extends('layouts.travel-planner')

@section('title', 'Manage Landing Images')
@section('page-title', 'Manage Landing Images')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Landing Page Images</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage images for the landing page gallery and suggestions</p>
        </div>
        <a href="{{ route('admin.landing-images.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            <i class="fas fa-plus mr-2"></i>
            Add New Image
        </a>
    </div>

    <!-- Images Grid -->
    @if($images->count() > 0)
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($images as $image)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="relative">
                        <img class="w-full h-48 object-cover" src="{{ $image->image_url }}" alt="{{ $image->title }}">
                        <div class="absolute top-2 right-2 flex space-x-1">
                            @if($image->is_featured)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                    <i class="fas fa-star mr-1"></i>
                                    Featured
                                </span>
                            @endif
                            @if($image->is_active)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                    Inactive
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white truncate">{{ $image->title }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 capitalize">{{ $image->category }}</p>
                        @if($image->destination)
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $image->destination }}</p>
                        @endif
                        @if($image->price)
                            <p class="text-sm font-medium text-green-600 dark:text-green-400">{{ $image->formatted_price }}</p>
                        @endif

                        <div class="mt-4 flex justify-between items-center">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.landing-images.show', $image) }}" class="text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.landing-images.edit', $image) }}" class="text-gray-600 hover:text-gray-500 dark:text-gray-400 dark:hover:text-gray-300">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>

                            <form action="{{ route('admin.landing-images.destroy', $image) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-500 dark:text-red-400 dark:hover:text-red-300" onclick="return confirm('Are you sure you want to delete this image?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <i class="fas fa-images text-6xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No images yet</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6">Start by adding images for your landing page.</p>
            <a href="{{ route('admin.landing-images.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-plus mr-2"></i>
                Add First Image
            </a>
        </div>
    @endif
</div>
@endsection
