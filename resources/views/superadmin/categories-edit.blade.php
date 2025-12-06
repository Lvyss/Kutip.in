@extends('layouts.superadmin')

@section('title', 'Edit Category')

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <a href="{{ route('superadmin.dashboard') }}" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </li>
                    <li>
                        <a href="{{ route('superadmin.categories') }}" class="text-gray-400 hover:text-gray-500">
                            Categories
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </li>
                    <li class="text-gray-600 font-medium">
                        Edit #{{ $category->id }}
                    </li>
                </ol>
            </nav>
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Edit Category</h1>
                    <p class="text-gray-600 mt-1">Added by {{ $category->addedBy->username ?? 'Unknown' }} • {{ $category->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 rounded-full text-xs font-medium 
                        @if($category->status == 'approved') bg-green-100 text-green-800
                        @elseif($category->status == 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($category->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Edit Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6">
                        <form action="{{ route('superadmin.categories.update', $category->id) }}" method="POST" id="editCategoryForm">
                            @csrf
                            @method('PUT')
                            
                            <!-- Category Name -->
                            <div class="mb-6">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Category Name *
                                </label>
                                <input 
                                    id="name"
                                    type="text" 
                                    name="name" 
                                    value="{{ old('name', $category->name) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
                                    placeholder="e.g., Motivation, Wisdom, Love"
                                    required>
                                <p class="text-xs text-gray-500 mt-1">Slug: {{ $category->slug }}</p>
                            </div>
                            
                            <!-- Status Selection -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Status *
                                </label>
                                <div class="grid grid-cols-3 gap-3">
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out 
                                        {{ $category->status == 'approved' ? 'border-green-300 bg-green-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="approved"
                                            class="sr-only"
                                            {{ old('status', $category->status) == 'approved' ? 'checked' : '' }}
                                            required>
                                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mb-2">
                                            <i class="fas fa-check text-green-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">Approved</span>
                                    </label>
                                    
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out
                                        {{ $category->status == 'pending' ? 'border-yellow-300 bg-yellow-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="pending"
                                            class="sr-only"
                                            {{ old('status', $category->status) == 'pending' ? 'checked' : '' }}>
                                        <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center mb-2">
                                            <i class="fas fa-clock text-yellow-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">Pending</span>
                                    </label>
                                    
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out
                                        {{ $category->status == 'rejected' ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="rejected"
                                            class="sr-only"
                                            {{ old('status', $category->status) == 'rejected' ? 'checked' : '' }}>
                                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mb-2">
                                            <i class="fas fa-times text-red-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">Rejected</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                                <a 
                                    href="{{ route('superadmin.categories') }}" 
                                    class="px-5 py-2.5 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-150 ease-in-out"
                                >
                                    Cancel
                                </a>
                                <button 
                                    type="submit" 
                                    class="px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out flex items-center"
                                >
                                    <i class="fas fa-save mr-2"></i>
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Preview & Actions -->
            <div class="space-y-6">
                <!-- Quick Preview -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5">
                        <h3 class="font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-eye mr-2 text-blue-500"></i>
                            Quick Preview
                        </h3>
                        <div class="space-y-3">
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Slug</div>
                                <div class="font-medium font-mono">{{ $category->slug }}</div>
                            </div>
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Added By</div>
                                <div class="font-medium">{{ $category->addedBy->username ?? 'Unknown' }}</div>
                            </div>
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Created</div>
                                <div class="font-medium">{{ $category->created_at->format('M d, Y') }}</div>
                            </div>
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Quotes Count</div>
                                <div class="font-medium">{{ $category->quotes_count ?? $category->quotes()->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                

                <!-- Quotes Preview -->
                @if($category->quotes()->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5">
                        <h3 class="font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-quote-right mr-2 text-blue-500"></i>
                            Quotes ({{ $category->quotes()->count() }})
                        </h3>
                        <div class="space-y-3">
                            @foreach($category->quotes()->with('postedBy')->latest()->take(3)->get() as $quote)
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <p class="text-gray-700 italic text-sm">"{{ Str::limit($quote->quote_text, 80) }}"</p>
                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $quote->postedBy->username ?? 'Unknown' }}
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $quote->created_at->diffForHumans() }}
                                </div>
                            </div>
                            @endforeach
                            
                            @if($category->quotes()->count() > 3)
                            <div class="text-center pt-2">
                                <a href="{{ route('superadmin.quotes') }}?category={{ $category->id }}" 
                                   class="text-sm text-blue-600 hover:text-blue-800">
                                    View all {{ $category->quotes()->count() }} quotes →
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Delete confirmation
    window.confirmDelete = function() {
        return confirm('Are you sure you want to delete this category?\n\nThis action cannot be undone.');
    };
</script>
@endsection