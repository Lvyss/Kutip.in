@extends('layouts.admin')

@section('title', 'Edit Quote - Admin')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Edit Quote</h1>
            <p class="text-gray-600">Update quote information and status</p>
        </div>
        <a href="{{ route('admin.quotes.pending') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Back to Quotes
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium">Quote Information</h3>
    </div>
    
    <div class="p-6">
        <form action="{{ route('admin.quotes.update', $quote) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quote Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Quote Content -->
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Quote Content *
                        </label>
                        <textarea name="content" id="content" rows="6" required
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Enter the quote text...">{{ old('content', $quote->content) }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Explanation -->
                    <div>
                        <label for="explanation" class="block text-sm font-medium text-gray-700 mb-2">
                            Explanation (Optional)
                        </label>
                        <textarea name="explanation" id="explanation" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Additional context or thoughts about the quote...">{{ old('explanation', $quote->explanation) }}</textarea>
                        @error('explanation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Source Selection -->
                    <div>
                        <label for="source_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Source *
                        </label>
                        <select name="source_id" id="source_id" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Source</option>
                            @foreach($sources as $source)
                                <option value="{{ $source->id }}" {{ old('source_id', $quote->source_id) == $source->id ? 'selected' : '' }}>
                                    {{ $source->title }} ({{ ucfirst($source->type) }})
                                </option>
                            @endforeach
                        </select>
                        @error('source_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category Selection -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Category *
                        </label>
                        <select name="category_id" id="category_id" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $quote->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Sidebar - Status & Info -->
                <div class="space-y-6">
                    <!-- Status -->
                  <div class="bg-green-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-green-800 mb-2">
                            <i class="fas fa-info-circle mr-2"></i>Quick Status
                        </h3>
                        <p class="text-sm text-green-700">
                            Use the status radio buttons above to approve, reject, or keep this quote as pending. 
                            All changes will be saved when you click "Update Quote".
                        </p>
                    </div>

                    <!-- Quote Info -->
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-blue-800 mb-3">Quote Information</h3>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-blue-700">Submitted by:</span>
                                <span class="font-medium">{{ $quote->user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-700">Email:</span>
                                <span class="font-medium">{{ $quote->user->email }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-700">Submitted on:</span>
                                <span class="font-medium">{{ $quote->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-700">Likes:</span>
                                <span class="font-medium">{{ $quote->likes_count }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-blue-700">Current Status:</span>
                                <span class="font-medium px-2 py-1 rounded-full text-xs 
                                    {{ $quote->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($quote->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($quote->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Note -->
                    <div class="bg-green-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-green-800 mb-2">
                            <i class="fas fa-info-circle mr-2"></i>Quick Actions
                        </h3>
                        <p class="text-sm text-green-700">
                            Use the status radio buttons above to approve, reject, or keep this quote as pending. 
                            All changes will be saved when you click "Update Quote".
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.quotes.pending') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Update Quote
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Current Quote Preview -->
<div class="bg-white rounded-lg shadow mt-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium">Current Quote Preview</h3>
    </div>
    <div class="p-6">
        <div class="bg-gray-50 rounded-lg p-6">
            <blockquote class="text-lg text-gray-800 italic mb-4">
                "{{ $quote->content }}"
            </blockquote>
            
            @if($quote->explanation)
            <p class="text-gray-600 mb-4">
                <strong>Explanation:</strong> {{ $quote->explanation }}
            </p>
            @endif

            <div class="flex items-center justify-between text-sm text-gray-500">
                <div>
                    <span class="font-medium">{{ $quote->source->title }}</span>
                    <span class="mx-2">•</span>
                    <span class="capitalize">{{ $quote->source->type }}</span>
                    <span class="mx-2">•</span>
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                        {{ $quote->category->name }}
                    </span>
                </div>
                <div>
                    <span class="px-2 py-1 rounded-full text-xs 
                        {{ $quote->status === 'approved' ? 'bg-green-100 text-green-800' : 
                           ($quote->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($quote->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection