<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stats Cards -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-lg">
                <i class="fas fa-quote-right text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Quotes</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_quotes'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-lg">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Pending Quotes</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending_quotes'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-lg">
                <i class="fas fa-users text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Users</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_users'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-lg">
                <i class="fas fa-book text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Sources</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_sources'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Pending Quotes -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium">Recent Pending Quotes</h3>
        </div>
        <div class="p-6">
            @if($recentPendingQuotes->count() > 0)
                @foreach($recentPendingQuotes as $quote)
                <div class="border-b border-gray-200 py-3 last:border-b-0">
                    <p class="text-gray-800">{{ Str::limit($quote->content, 100) }}</p>
                    <div class="flex justify-between items-center mt-2 text-sm text-gray-600">
                        <span>By: {{ $quote->user->name }}</span>
                        <span>{{ $quote->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="mt-2">
                        <a href="{{ route('admin.quotes.pending') }}" 
                           class="text-blue-600 hover:text-blue-900 text-sm">Review →</a>
                    </div>
                </div>
                @endforeach
            @else
                <p class="text-gray-500 text-center py-4">No pending quotes</p>
            @endif
        </div>
    </div>

    <!-- Recent Users -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium">Recent Users</h3>
        </div>
        <div class="p-6">
            @if($recentUsers->count() > 0)
                @foreach($recentUsers as $user)
                <div class="flex items-center justify-between py-3 border-b border-gray-200 last:border-b-0">
                    <div>
                        <p class="font-medium">{{ $user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                    </div>
                    <span class="text-sm text-gray-500">{{ $user->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            @else
                <p class="text-gray-500 text-center py-4">No users yet</p>
            @endif
        </div>
    </div>
</div>
@endsection