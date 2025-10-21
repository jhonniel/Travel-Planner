@extends('layouts.travel-planner')

@section('title', 'Travel Invitations')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-md p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Travel Invitations</h1>
                <p class="text-gray-600 mt-1">Accept or decline travel collaboration invitations</p>
            </div>
            <a href="{{ route('notifications.index') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                All Notifications
            </a>
        </div>

        @if($invitations->count() > 0)
            <div class="space-y-6">
                @foreach($invitations as $invitation)
                    @php
                        $travel = \App\Models\Travel::find($invitation->data['travel_id']);
                        $inviter = \App\Models\User::find($invitation->data['inviter_id']);
                    @endphp

                    @if($travel && $inviter)
                    <div class="border border-gray-200 rounded-lg p-6 bg-gradient-to-r from-teal-50 to-blue-50 border-l-4 border-l-teal-500">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="h-12 w-12 bg-teal-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-plane text-teal-600 text-xl"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $invitation->title }}</h3>
                                        <p class="text-sm text-gray-600">From {{ $inviter->name }}</p>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <h4 class="text-lg font-medium text-gray-900 mb-2">{{ $travel->title }}</h4>
                                    <p class="text-gray-600 mb-2">{{ $travel->description }}</p>
                                    <div class="flex items-center text-sm text-gray-500 space-x-4">
                                        <span><i class="fas fa-map-marker-alt mr-1"></i>{{ $travel->destination }}</span>
                                        <span><i class="fas fa-calendar mr-1"></i>{{ $travel->start_date->format('M d') }} - {{ $travel->end_date->format('M d, Y') }}</span>
                                        @if($travel->budget)
                                            <span><i class="fas fa-coins mr-1"></i>{{ \App\Helpers\CurrencyHelper::format($travel->budget) }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($invitation->data['role'] === 'editor') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        <i class="fas fa-user-{{ $invitation->data['role'] === 'editor' ? 'edit' : 'eye' }} mr-1"></i>
                                        {{ ucfirst($invitation->data['role']) }} Access
                                    </span>
                                </div>

                                <div class="flex items-center text-sm text-gray-500 mb-4">
                                    <i class="fas fa-clock mr-1"></i>
                                    Invited {{ $invitation->created_at->diffForHumans() }}
                                </div>

                                <div class="flex space-x-3">
                                    <form method="POST" action="{{ route('notifications.accept', $invitation->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition-colors shadow-sm">
                                            <i class="fas fa-check mr-2"></i>
                                            Accept Invitation
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('notifications.reject', $invitation->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors shadow-sm" onclick="return confirm('Are you sure you want to decline this invitation?')">
                                            <i class="fas fa-times mr-2"></i>
                                            Decline
                                        </button>
                                    </form>
                                    <a href="{{ route('travels.show', $travel->id) }}" class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-eye mr-2"></i>
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-envelope-open text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No pending invitations</h3>
                <p class="text-gray-500">You don't have any travel collaboration invitations at the moment.</p>
            </div>
        @endif
    </div>
</div>
@endsection
