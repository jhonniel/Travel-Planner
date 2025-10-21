@extends('layouts.travel-planner')

@section('title', 'Manage Users')

@section('content')
<div class="w-full px-2 sm:px-4 lg:px-6 xl:px-8 py-4 sm:py-6 lg:py-8">
    <!-- Enhanced Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8 text-white mb-4 sm:mb-6 lg:mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3 sm:mr-4">
                    <i class="fas fa-users text-white text-lg sm:text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold">Manage Users</h1>
                    <p class="text-blue-100 text-xs sm:text-sm lg:text-base">View and manage all system users</p>
                </div>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-3">
                <a href="{{ route('admin.index') }}"
                   class="inline-flex items-center px-3 sm:px-4 py-2 bg-white bg-opacity-20 text-white text-xs sm:text-sm font-medium rounded-lg hover:bg-opacity-30 transition-colors">
                    <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>
                    <span class="hidden sm:inline">Back to Dashboard</span>
                    <span class="sm:hidden">Back</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-4 sm:mb-6 lg:mb-8">
        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-blue-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Total Users</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-blue-600 mb-1">
                    {{ $users->total() }}
                </div>
                <p class="text-xs text-gray-600">Registered users</p>
            </div>
        </div>

        <!-- Admin Users -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-user-shield text-purple-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Admins</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-purple-600 mb-1">
                    {{ $users->where('role', 'admin')->count() }}
                </div>
                <p class="text-xs text-gray-600">Admin users</p>
            </div>
        </div>

        <!-- Regular Users -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-user text-green-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Users</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-green-600 mb-1">
                    {{ $users->where('role', 'user')->count() }}
                </div>
                <p class="text-xs text-gray-600">Regular users</p>
            </div>
        </div>

        <!-- Active Users -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="bg-gradient-to-r from-orange-50 to-red-50 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-user-check text-orange-600 text-sm"></i>
                    </div>
                    <div class="text-right">
                        <h4 class="text-sm font-semibold text-gray-900">Active</h4>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="text-xl sm:text-2xl font-bold text-orange-600 mb-1">
                    {{ $users->where('created_at', '>=', now()->subDays(30))->count() }}
                </div>
                <p class="text-xs text-gray-600">Last 30 days</p>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-4 sm:px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-2 sm:space-y-0">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-list text-blue-600 text-sm"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">All Users</h3>
                </div>
                <div class="text-xs sm:text-sm text-gray-600">
                    {{ $users->total() }} total users
                </div>
            </div>
        </div>

        @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Travels</th>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                            <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 sm:w-10 sm:h-10 flex-shrink-0">
                                            <img class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-gray-200" src="{{ $user->profile_image_url }}" alt="{{ $user->name }}">
                                        </div>
                                        <div class="ml-3 sm:ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500 truncate max-w-32 sm:max-w-48">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($user->role === 'admin') bg-purple-100 text-purple-800
                                        @else bg-green-100 text-green-800 @endif">
                                        <i class="fas {{ $user->role === 'admin' ? 'fa-user-shield' : 'fa-user' }} mr-1"></i>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{ $user->created_travels_count }} created</span>
                                        <span class="text-xs text-gray-500">{{ $user->travels_count }} joined</span>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $user->created_at->format('M j, Y') }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Active
                                    </span>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <!-- Role Change Dropdown -->
                                        <div class="relative">
                                            <button onclick="toggleRoleDropdown({{ $user->id }})" class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-md transition-colors">
                                                <i class="fas fa-edit mr-1"></i>
                                                <span class="hidden sm:inline">Role</span>
                                            </button>
                                            <div id="role-dropdown-{{ $user->id }}" class="absolute right-0 mt-2 w-32 bg-white rounded-md shadow-lg border border-gray-200 hidden z-10">
                                                <form method="POST" action="{{ route('admin.users.update-role', $user) }}" class="p-1">
                                                    @csrf
                                                    <button type="submit" name="role" value="admin" class="w-full text-left px-3 py-2 text-xs text-purple-600 hover:bg-purple-50 rounded-md transition-colors">
                                                        <i class="fas fa-user-shield mr-2"></i>Make Admin
                                                    </button>
                                                    <button type="submit" name="role" value="user" class="w-full text-left px-3 py-2 text-xs text-green-600 hover:bg-green-50 rounded-md transition-colors">
                                                        <i class="fas fa-user mr-2"></i>Make User
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Delete Button -->
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.delete', $user) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 hover:text-red-800 hover:bg-red-50 rounded-md transition-colors">
                                                    <i class="fas fa-trash mr-1"></i>
                                                    <span class="hidden sm:inline">Delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="bg-gray-50 px-4 sm:px-6 py-4 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-8 sm:py-12">
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6">
                    <i class="fas fa-users text-2xl sm:text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No Users Found</h3>
                <p class="text-sm sm:text-base text-gray-600">There are no users in the system yet.</p>
            </div>
        @endif
    </div>
</div>

<script>
function toggleRoleDropdown(userId) {
    // Close all other dropdowns
    document.querySelectorAll('[id^="role-dropdown-"]').forEach(dropdown => {
        if (dropdown.id !== `role-dropdown-${userId}`) {
            dropdown.classList.add('hidden');
        }
    });

    // Toggle current dropdown
    const dropdown = document.getElementById(`role-dropdown-${userId}`);
    dropdown.classList.toggle('hidden');
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('[onclick^="toggleRoleDropdown"]') && !e.target.closest('[id^="role-dropdown-"]')) {
        document.querySelectorAll('[id^="role-dropdown-"]').forEach(dropdown => {
            dropdown.classList.add('hidden');
        });
    }
});
</script>
@endsection
