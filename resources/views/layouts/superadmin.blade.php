{{-- resources/views/layouts/superadmin.blade.php --}}
@extends('layouts.admin-base')

@php
    $routePrefix = 'superadmin';
@endphp

@section('sidebar-menu')
    <!-- Dashboard -->
    <a href="{{ route('superadmin.dashboard') }}" 
       class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('superadmin.dashboard') ? 'active-menu' : '' }}">
        <i class="fas fa-tachometer-alt w-6 text-center"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <!-- Requests -->
    <a href="{{ route('superadmin.requests') }}" 
       class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('superadmin.requests') ? 'active-menu' : '' }}">
        <i class="fas fa-inbox w-6 text-center"></i>
        <span class="menu-text">Requests</span>
        @if($pendingCount > 0)
        <span class="menu-text ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">
            {{ $pendingCount }}
        </span>
        @endif
    </a>

    <!-- Content Management -->
    <div class="pt-4">
        <p class="menu-text text-xs text-gray-400 uppercase font-semibold px-3 pb-2">Content Management</p>
        <a href="{{ route('superadmin.quotes') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('superadmin.quotes') ? 'active-menu' : '' }}">
            <i class="fas fa-quote-right w-6 text-center"></i>
            <span class="menu-text">Quotes</span>
        </a>
        <a href="{{ route('superadmin.sources') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('superadmin.sources') ? 'active-menu' : '' }}">
            <i class="fas fa-book w-6 text-center"></i>
            <span class="menu-text">Sources</span>
        </a>
        <a href="{{ route('superadmin.categories') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('superadmin.categories') ? 'active-menu' : '' }}">
            <i class="fas fa-tags w-6 text-center"></i>
            <span class="menu-text">Categories</span>
        </a>
    </div>

    <!-- User Management (HANYA SUPER ADMIN) -->
    <div class="pt-4">
        <p class="menu-text text-xs text-gray-400 uppercase font-semibold px-3 pb-2">User Management</p>
        <a href="{{ route('superadmin.users') }}" 
           class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('superadmin.users') ? 'active-menu' : '' }}">
            <i class="fas fa-users w-6 text-center"></i>
            <span class="menu-text">Users</span>
        </a>
    </div>
@endsection

@section('quick-actions')
    <a href="{{ route('superadmin.quotes') }}" class="px-3 py-2 bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 text-sm">
        <i class="fas fa-plus mr-1"></i> New Quote
    </a>
    <a href="{{ route('superadmin.users') }}" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm">
        <i class="fas fa-user-plus mr-1"></i> Manage Users
    </a>
@endsection