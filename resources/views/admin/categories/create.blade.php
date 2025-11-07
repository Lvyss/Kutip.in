@extends('layouts.admin')

@section('title', 'Add New Category - Admin')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Add New Category</h1>
            <p class="text-gray-600">Create a new category for organizing quotes</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Back to Categories
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium">Category Information</h3>
    </div>
    
    <div class="p-6">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Category Name *
                    </label>
                    <input type="text" name="name" id="name" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           value="{{ old('name') }}"
                           placeholder="Enter category name (e.g., Motivation, Love, Life)">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Slug will be generated automatically from the name</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.categories.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Create Category
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Popular Category Names -->
<div class="bg-blue-50 rounded-lg p-6 mt-6">
    <h3 class="text-lg font-semibold text-blue-800 mb-3">Popular Category Ideas</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
        @php
            $popularCategories = ['Motivation', 'Love', 'Life', 'Wisdom', 'Success', 'Friendship', 'Happiness', 'Philosophy'];
        @endphp
        @foreach($popularCategories as $cat)
            <span class="bg-white text-blue-700 px-3 py-1 rounded text-sm text-center border border-blue-200">
                {{ $cat }}
            </span>
        @endforeach
    </div>
</div>
@endsection