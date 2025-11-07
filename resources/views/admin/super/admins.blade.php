@extends('layouts.admin')

@section('title', 'Manage Admins - SuperAdmin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Manage Admins</h1>
    <p class="text-gray-600">Manage administrator roles and permissions</p>
</div>

<!-- Current Admins -->
<div class="bg-white rounded-lg shadow mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium">Current Administrators</h3>
    </div>
    <div class="p-6">
        @if($admins->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Email</th>
                            <th class="px-4 py-2 text-left">Role</th>
                            <th class="px-4 py-2 text-left">Joined</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                        <tr class="border-b">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                            {{ substr($admin->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium">{{ $admin->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $admin->email }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $admin->isSuperAdmin() ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $admin->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $admin->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3">
                                @if($admin->id !== auth()->id())
                                    <!-- FIX: Ganti route dari admin.super.admins.demote jadi admin.admins.demote -->
                                    <form action="{{ route('admin.admins.demote', $admin) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-900 text-sm"
                                                onclick="return confirm('Are you sure you want to demote {{ $admin->name }}?')">
                                            Demote to User
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-sm">Current User</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No administrators found</p>
        @endif
    </div>
</div>

<!-- Promote Users -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium">Promote Users to Admin</h3>
    </div>
    <div class="p-6">
        @if($regularUsers->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Email</th>
                            <th class="px-4 py-2 text-left">Role</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($regularUsers as $user)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded-full">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <!-- FIX: Ganti route dari admin.super.admins.promote jadi admin.admins.promote -->
                                <form action="{{ route('admin.admins.promote', $user) }}" method="POST" class="inline">
                                    @csrf
                                    <select name="role" class="text-sm border rounded px-2 py-1 mr-2">
                                        <option value="admin">Admin</option>
                                        <option value="superadmin">SuperAdmin</option>
                                    </select>
                                    <button type="submit" 
                                            class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                        Promote
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No regular users found</p>
        @endif
    </div>
</div>
@endsection