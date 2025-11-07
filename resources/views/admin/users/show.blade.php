@extends('layouts.admin')

@section('title', 'User Details - ' . $user->name)

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">User Details</h1>
            <p class="text-gray-600">Detailed information about {{ $user->name }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Back to Users
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- User Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium mb-4">Profile Information</h3>
        
        <div class="flex items-center mb-4">
            <div class="h-16 w-16 rounded-full bg-gray-300 flex items-center justify-center">
                <span class="text-xl font-medium text-gray-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
            </div>
            <div class="ml-4">
                <h4 class="text-xl font-semibold">{{ $user->name }}</h4>
                <p class="text-gray-600">{{ $user->email }}</p>
            </div>
        </div>

        <div class="space-y-3">
            <div>
                <label class="text-sm font-medium text-gray-500">Role</label>
                <p>
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $user->role === 'superadmin' ? 'bg-purple-100 text-purple-800' : 
                           ($user->role === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ $user->role }}
                    </span>
                </p>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-500">Joined</label>
                <p class="text-gray-900">{{ $user->created_at->format('F d, Y') }}</p>
            </div>
            
            @if($user->bio)
            <div>
                <label class="text-sm font-medium text-gray-500">Bio</label>
                <p class="text-gray-900">{{ $user->bio }}</p>
            </div>
            @endif
        </div>

        @if(auth()->user()->isSuperAdmin() && $user->id !== auth()->id())
        <div class="mt-6 pt-4 border-t border-gray-200">
            <form action="{{ route('admin.users.role', $user) }}" method="POST">
                @csrf
                @method('PUT')
                <label class="block text-sm font-medium text-gray-700 mb-2">Change Role</label>
                <div class="flex space-x-2">
                    <select name="role" class="flex-1 border border-gray-300 rounded px-3 py-2">
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="superadmin" {{ $user->role === 'superadmin' ? 'selected' : '' }}>SuperAdmin</option>
                    </select>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>

    <!-- User Stats -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium mb-4">Statistics</h3>
        
        <div class="space-y-4">
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                <span class="text-gray-600">Total Quotes</span>
                <span class="font-semibold">{{ $user->quotes_count }}</span>
            </div>
            
            <div class="flex justify-between items-center p-3 bg-green-50 rounded">
                <span class="text-gray-600">Approved Quotes</span>
                <span class="font-semibold">{{ $user->approved_quotes_count }}</span>
            </div>
            
            <div class="flex justify-between items-center p-3 bg-blue-50 rounded">
                <span class="text-gray-600">Pending Quotes</span>
                <span class="font-semibold">{{ $user->quotes_count - $user->approved_quotes_count }}</span>
            </div>
        </div>
    </div>

    <!-- User Quotes -->
    <div class="bg-white rounded-lg shadow p-6 lg:col-span-3">
        <h3 class="text-lg font-medium mb-4">User Quotes</h3>
        
        @if($quotes->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quote</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Source</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($quotes as $quote)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-900">{{ Str::limit($quote->content, 80) }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-600">{{ $quote->source->title }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $quote->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($quote->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $quote->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $quote->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $quotes->links() }}
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-quote-right text-gray-300 text-4xl mb-4"></i>
                <p class="text-gray-500">No quotes submitted yet</p>
            </div>
        @endif
    </div>
</div>
@endsection