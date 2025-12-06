@extends('layouts.superadmin')

@section('title', 'Manage Users')
@section('subtitle', 'Manage user roles and accounts')

@section('content')
<div class="py-4">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manage Users</h1>
            <p class="text-gray-600">Total: {{ $users->total() }} users</p>
        </div>

    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-6 gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-gray-800">{{ $totalUsers }}</div>
            <div class="text-sm text-gray-600">All Users</div>
        </div>
        <div class="bg-white border border-green-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-green-600">{{ $activeUsers }}</div>
            <div class="text-sm text-gray-600">Active</div>
        </div>
        <div class="bg-white border border-red-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-red-600">{{ $bannedUsers }}</div>
            <div class="text-sm text-gray-600">Banned</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-blue-600">{{ $regularUsers }}</div>
            <div class="text-sm text-gray-600">Regular Users</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-green-600">{{ $adminUsers }}</div>
            <div class="text-sm text-gray-600">Admins</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-purple-600">{{ $superAdminUsers }}</div>
            <div class="text-sm text-gray-600">Super Admins</div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
        <form action="{{ route('superadmin.users') }}" method="GET" class="space-y-4">
            <input type="hidden" name="per_page" value="{{ $perPage }}">
            
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search by username or email..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <!-- Filters -->
                <div class="flex flex-wrap gap-2">
                    <select name="role" class="px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">All Roles</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    </select>
                    
                    <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="banned" {{ request('status') == 'banned' ? 'selected' : '' }}>Banned</option>
                    </select>
                    
                    <select name="sort" class="px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name A-Z</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name Z-A</option>
                    </select>
                    
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                        Filter
                    </button>
                    
                    <a href="{{ route('superadmin.users') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Users List -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        @if($users->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quotes</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 {{ $user->id == auth()->id() ? 'bg-blue-50' : '' }}">
                        <!-- User -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                    @if($user->avatar_url)
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" 
                                         class="w-10 h-10 rounded-full object-cover">
                                    @else
                                    <i class="fas fa-user text-gray-500"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 flex items-center">
                                        {{ $user->username }}
                                        @if($user->id == auth()->id())
                                        <span class="ml-2 px-2 py-0.5 text-xs bg-blue-100 text-blue-800 rounded">You</span>
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                    @if($user->isBanned())
                                    <div class="text-xs text-red-600 mt-1">
                                        <i class="fas fa-ban mr-1"></i> Banned
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4">
                            @if($user->isBanned())
                            <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-800 flex items-center">
                                <i class="fas fa-ban mr-1"></i> Banned
                                @if($user->ban_reason)
                                <span class="ml-1" title="Reason: {{ $user->ban_reason }}">
                                    <i class="fas fa-info-circle"></i>
                                </span>
                                @endif
                            </span>
                            @else
                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i> Active
                            </span>
                            @endif
                        </td>
                        
                        <!-- Role -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <form action="{{ route('superadmin.users.role', $user->id) }}" method="POST" class="mr-2">
                                    @csrf
                                    <select name="role" onchange="updateRole(this, {{ $user->id }})" 
                                            class="px-2 py-1 text-xs border border-gray-300 rounded bg-white"
                                            {{ $user->isBanned() || $user->id == auth()->id() ? 'disabled' : '' }}>
                                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="super_admin" {{ $user->role == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                    </select>
                                </form>
                                
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $user->role == 'super_admin' ? 'bg-purple-100 text-purple-800' : 
                                       ($user->role == 'admin' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ str_replace('_', ' ', ucfirst($user->role)) }}
                                </span>
                            </div>
                        </td>
                        
                        <!-- Joined Date -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $user->created_at->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</div>
                        </td>
                        
                        <!-- Quotes Count -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $user->quotes_count ?? $user->quotes()->count() }}
                                <span class="text-gray-500 text-xs">quotes</span>
                            </div>
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">

                                
                                <!-- Ban/Unban Actions -->
                                @if($user->id != auth()->id())
                                    @if($user->isBanned())
                                    <!-- Unban Button -->
                                    <form action="{{ route('superadmin.users.unban', $user->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Unban {{ $user->username }}?')"
                                          class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="text-green-600 hover:text-green-800 p-1" 
                                                title="Unban User">
                                            <i class="fas fa-unlock"></i>
                                        </button>
                                    </form>
                                    @else
                                    <!-- Ban Button with Modal -->
                                    <button type="button" 
                                            onclick="showBanModal('{{ $user->id }}', '{{ $user->username }}')"
                                            class="text-red-600 hover:text-red-800 p-1" 
                                            title="Ban User">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination dengan Per Page Selector -->
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <!-- Info -->
                <div class="text-sm text-gray-700">
                    Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Per Page Selector -->
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-600">Show:</span>
                        <select onchange="changePerPage(this.value)" 
                                class="px-2 py-1 border border-gray-300 rounded text-sm bg-white">
                            <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <span class="text-sm text-gray-600">per page</span>
                    </div>
                    
                    <!-- Pagination Links -->
                    <div>
                        {{ $users->appends(['per_page' => $perPage])->links() }}
                    </div>
                </div>
            </div>
        </div>
        
        @else
        <!-- Empty State -->
        <div class="p-8 text-center">
            <div class="mb-4">
                <i class="fas fa-users text-4xl text-gray-300"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No users found</h3>
            <p class="text-gray-600 mb-6">Try changing your filters</p>
        </div>
        @endif
    </div>
</div>

<!-- Ban Modal -->
<div id="banModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Ban User</h3>
                <button onclick="closeBanModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="mb-4">
                <p class="text-sm text-gray-600">
                    Banning user: <span id="banUsername" class="font-bold"></span>
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    Banned users cannot login or access the system.
                </p>
            </div>
            
            <form id="banForm" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="banUserId" name="user_id">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ban Reason (Optional)</label>
                    <textarea name="ban_reason" 
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                              placeholder="Reason for banning this user..."></textarea>
                    <p class="text-xs text-gray-500 mt-1">The user will see this reason when trying to login</p>
                </div>
                
                <div class="pt-4 border-t border-gray-200">
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeBanModal()" 
                                class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            Ban User
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Users specific functions
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    
    // Keep existing search and filter parameters
    const search = document.querySelector('input[name="search"]')?.value || '';
    const role = document.querySelector('select[name="role"]')?.value || '';
    const status = document.querySelector('select[name="status"]')?.value || '';
    const sort = document.querySelector('select[name="sort"]')?.value || '';
    
    if (search) url.searchParams.set('search', search);
    if (role) url.searchParams.set('role', role);
    if (status) url.searchParams.set('status', status);
    if (sort) url.searchParams.set('sort', sort);
    
    window.location.href = url.toString();
}

function updateRole(selectElement, userId) {
    if (userId == {{ auth()->id() }}) {
        alert('You cannot change your own role!');
        selectElement.value = '{{ auth()->user()->role }}';
        return false;
    }
    
    if (confirm('Change user role?')) {
        selectElement.form.submit();
    } else {
        selectElement.form.reset();
    }
}

// Ban Modal Functions
function showBanModal(userId, username) {
    document.getElementById('banModal').classList.remove('hidden');
    document.getElementById('banUsername').textContent = username;
    document.getElementById('banUserId').value = userId;
    
    // Set form action
    const form = document.getElementById('banForm');
    form.action = `/superadmin/users/${userId}/ban`;
}

function closeBanModal() {
    document.getElementById('banModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('banModal').addEventListener('click', function(e) {
    if (e.target.id === 'banModal') {
        closeBanModal();
    }
});

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Per page selector
    const perPageSelect = document.querySelector('select[onchange="changePerPage(this.value)"]');
    const perPageHidden = document.querySelector('input[name="per_page"]');
    
    if (perPageSelect && perPageHidden) {
        perPageHidden.value = perPageSelect.value;
        perPageSelect.addEventListener('change', function() {
            perPageHidden.value = this.value;
        });
    }
});
</script>
@endsection