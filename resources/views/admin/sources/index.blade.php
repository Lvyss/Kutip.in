@extends('layouts.admin')

@section('title', 'Manage Sources - Admin')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Manage Sources</h1>
            <p class="text-gray-600">Manage books, movies, anime, and other quote sources</p>
        </div>
        <a href="{{ route('admin.sources.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>Add New Source
        </a>
    </div>
</div>

@if($sources->count() > 0)
<div class="bg-white rounded-lg shadow">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author/Creator</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quotes</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Added</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($sources as $source)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @if($source->cover_image)
                            <div class="flex-shrink-0 h-10 w-10">
                                <img class="h-10 w-10 rounded object-cover" src="{{ asset('storage/' . $source->cover_image) }}" alt="{{ $source->title }}">
                            </div>
                            @else
                            <div class="flex-shrink-0 h-10 w-10 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-book text-gray-400"></i>
                            </div>
                            @endif
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $source->title }}</div>
                                @if($source->description)
                                <div class="text-sm text-gray-500">{{ Str::limit($source->description, 50) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full capitalize 
                            {{ $source->type === 'book' ? 'bg-blue-100 text-blue-800' : 
                               ($source->type === 'movie' ? 'bg-purple-100 text-purple-800' :
                               ($source->type === 'anime' ? 'bg-pink-100 text-pink-800' :
                               ($source->type === 'figure' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'))) }}">
                            {{ $source->type }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $source->author ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $source->year ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <span class="font-semibold">{{ $source->quotes_count }}</span> quotes
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $source->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.sources.edit', $source) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                            <form action="{{ route('admin.sources.destroy', $source) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" 
                                        onclick="return confirm('Are you sure you want to delete this source? This will also delete all associated quotes.')">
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
        {{ $sources->links() }}
    </div>
</div>
@else
<div class="bg-white rounded-lg shadow text-center py-12">
    <i class="fas fa-book-open text-gray-400 text-5xl mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Sources Found</h3>
    <p class="text-gray-500 mb-4">Get started by adding your first source</p>
    <a href="{{ route('admin.sources.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
        Add New Source
    </a>
</div>
@endif

<!-- Stats Summary -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-lg">
                <i class="fas fa-book text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Books</p>
                <p class="text-2xl font-semibold text-gray-900">
                    {{ $sources->where('type', 'book')->count() }}
                </p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-lg">
                <i class="fas fa-film text-purple-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Movies</p>
                <p class="text-2xl font-semibold text-gray-900">
                    {{ $sources->where('type', 'movie')->count() }}
                </p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-pink-100 rounded-lg">
                <i class="fas fa-tv text-pink-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Anime</p>
                <p class="text-2xl font-semibold text-gray-900">
                    {{ $sources->where('type', 'anime')->count() }}
                </p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-lg">
                <i class="fas fa-user text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Figures</p>
                <p class="text-2xl font-semibold text-gray-900">
                    {{ $sources->where('type', 'figure')->count() }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection