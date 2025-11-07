@extends('layouts.admin')

@section('title', 'Rejected Quotes - Admin')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Rejected Quotes</h1>
            <p class="text-gray-600">Quotes that have been rejected</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.quotes.pending') }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                Pending Quotes
            </a>
            <a href="{{ route('admin.quotes.approved') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Approved Quotes
            </a>
        </div>
    </div>
</div>

@if($quotes->count() > 0)
<div class="bg-white rounded-lg shadow">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quote</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rejected</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($quotes as $quote)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="max-w-md">
                            <p class="text-sm font-medium text-gray-900">"{{ Str::limit($quote->content, 80) }}"</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $quote->user->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $quote->source->title }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                            {{ $quote->category->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $quote->updated_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
<!-- Ganti form approve dengan: -->
<form action="{{ route('admin.quotes.approve', $quote) }}" method="POST" class="inline">
    @csrf
    @method('PUT')
    <button type="submit" class="text-green-600 hover:text-green-900 bg-green-50 px-3 py-1 rounded text-sm">
        <i class="fas fa-check mr-1"></i>Approve
    </button>
</form>
                            <form action="{{ route('admin.quotes.destroy', $quote) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" 
                                        onclick="return confirm('Are you sure you want to permanently delete this quote?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $quotes->links() }}
    </div>
</div>
@else
<div class="bg-white rounded-lg shadow text-center py-12">
    <i class="fas fa-ban text-gray-400 text-5xl mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Rejected Quotes</h3>
    <p class="text-gray-500">No quotes have been rejected</p>
</div>
@endif
@endsection