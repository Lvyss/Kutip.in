{{-- resources/views/superadmin/dashboard.blade.php --}}
@php
    // Tentukan layout berdasarkan role
    $layout = auth()->user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin';
    $routePrefix = auth()->user()->isSuperAdmin() ? 'superadmin' : 'admin';
@endphp

@extends($layout)

@section('title', 'Dashboard')
@section('subtitle', auth()->user()->isSuperAdmin() ? 'Super Admin Panel' : 'Admin Panel')

@section('content')
<div class="py-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }} Dashboard
        </h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->username }}!</p>

    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Quotes -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-quote-right text-xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['totalQuotes'] }}</h3>
                    <p class="text-gray-600">Total Quotes</p>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $stats['pendingQuotes'] }} pending
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Sources -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-book text-xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['totalSources'] }}</h3>
                    <p class="text-gray-600">Total Sources</p>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $stats['pendingSources'] }} pending
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['totalCategories'] }}</h3>
                    <p class="text-gray-600">Total Categories</p>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $stats['pendingCategories'] }} pending
                    </p>
                </div>
            </div>
        </div>

        <!-- Stats ke-4: Bedakan Super Admin vs Admin -->
        @if(auth()->user()->isSuperAdmin())
        <!-- Total Users (Super Admin Only) -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-red-100 text-red-600 mr-4">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $stats['totalUsers'] }}</h3>
                    <p class="text-gray-600">Total Users</p>
                    <p class="text-sm text-gray-500 mt-1">
                        <span class="text-green-600">{{ $stats['activeUsers'] }} active</span> • 
                        <span class="text-red-600">{{ $stats['bannedUsers'] }} banned</span>
                    </p>
                </div>
            </div>
        </div>
        @else
        <!-- Pending Requests (Admin) -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-inbox text-xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $stats['pendingQuotes'] + $stats['pendingSources'] + $stats['pendingCategories'] }}
                    </h3>
                    <p class="text-gray-600">Pending Requests</p>
                    <p class="text-sm text-gray-500 mt-1">
                        Need your approval
                    </p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Review Requests -->
            <a href="{{ route($routePrefix . '.requests') }}" 
               class="bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 rounded-lg p-4 transition-colors">
                <div class="flex items-center">
                    <i class="fas fa-inbox text-indigo-600 text-xl mr-3"></i>
                    <div>
                        <h4 class="font-medium text-indigo-800">Review Requests</h4>
                        <p class="text-sm text-indigo-600">Approve user submissions</p>
                    </div>
                    @if($stats['pendingQuotes'] + $stats['pendingSources'] + $stats['pendingCategories'] > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                        {{ $stats['pendingQuotes'] + $stats['pendingSources'] + $stats['pendingCategories'] }}
                    </span>
                    @endif
                </div>
            </a>

            <!-- Manage Quotes -->
            <a href="{{ route($routePrefix . '.quotes') }}" 
               class="bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-4 transition-colors">
                <div class="flex items-center">
                    <i class="fas fa-quote-right text-blue-600 text-xl mr-3"></i>
                    <div>
                        <h4 class="font-medium text-blue-800">Manage Quotes</h4>
                        <p class="text-sm text-blue-600">View and edit all quotes</p>
                    </div>
                </div>
            </a>

            <!-- Manage Categories -->
            <a href="{{ route($routePrefix . '.categories') }}" 
               class="bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg p-4 transition-colors">
                <div class="flex items-center">
                    <i class="fas fa-tags text-purple-600 text-xl mr-3"></i>
                    <div>
                        <h4 class="font-medium text-purple-800">Manage Categories</h4>
                        <p class="text-sm text-purple-600">Organize quote categories</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Quotes -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Recent Quotes</h2>
            <div class="space-y-3">
                @php
                    $recentQuotes = \App\Models\Quote::with(['postedBy', 'source'])
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                @foreach($recentQuotes as $quote)
                <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                    <div class="flex-1">
                        <p class="text-gray-800 line-clamp-1">{{ Str::limit($quote->quote_text, 60) }}</p>
                        <div class="flex items-center text-sm text-gray-500 mt-1">
                            <span>{{ $quote->postedBy->username ?? 'Unknown' }}</span>
                            <span class="mx-1">•</span>
                            <span>{{ $quote->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $quote->status == 'approved' ? 'bg-green-100 text-green-800' : 
                           ($quote->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ $quote->status }}
                    </span>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route($routePrefix . '.quotes') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    View all quotes →
                </a>
            </div>
        </div>

        <!-- Recent Users (Super Admin Only) OR Recent Activity (Admin) -->
        @if(auth()->user()->isSuperAdmin())
        <!-- Recent Users untuk Super Admin -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Recent Users</h2>
            <div class="space-y-3">
                @php
                    $recentUsers = \App\Models\User::orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                @foreach($recentUsers as $user)
                <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                            @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="w-10 h-10 rounded-full">
                            @else
                            <i class="fas fa-user text-gray-500"></i>
                            @endif
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">{{ $user->username }}</p>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full 
                            {{ $user->role == 'super_admin' ? 'bg-red-100 text-red-800' : 
                               ($user->role == 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ $user->role }}
                        </span>
                        @if($user->isBanned())
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                            <i class="fas fa-ban mr-1"></i> Banned
                        </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('superadmin.users') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    View all users →
                </a>
            </div>
        </div>
        @else
        <!-- Recent Activity untuk Admin -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h2>
            <div class="space-y-3">
                @php
                    // Get recent approved content
                    $recentApproved = \App\Models\Quote::with(['postedBy', 'source'])
                        ->where('status', 'approved')
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @foreach($recentApproved as $quote)
                <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                    <div class="flex-1">
                        <p class="text-gray-800 line-clamp-1">{{ Str::limit($quote->quote_text, 70) }}</p>
                        <div class="flex items-center text-sm text-gray-500 mt-1">
                            <span class="flex items-center">
                                <i class="fas fa-user mr-1 text-xs"></i>
                                {{ $quote->postedBy->username ?? 'Unknown' }}
                            </span>
                            <span class="mx-2">•</span>
                            <span class="flex items-center">
                                <i class="fas fa-clock mr-1 text-xs"></i>
                                {{ $quote->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if($quote->source)
                        <span class="px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded">
                            {{ $quote->source->type }}
                        </span>
                        @endif
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">
                            Approved
                        </span>
                    </div>
                </div>
                @endforeach
                
                @if($recentApproved->isEmpty())
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-inbox text-3xl mb-2 opacity-50"></i>
                    <p>No recent activity</p>
                    <p class="text-sm mt-1">Approved quotes will appear here</p>
                </div>
                @endif
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route($routePrefix . '.quotes') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    View all quotes →
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection