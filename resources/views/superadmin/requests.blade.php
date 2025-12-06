{{-- resources/views/superadmin/requests.blade.php --}}
@php
    $layout = auth()->user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin';
    $routePrefix = auth()->user()->isSuperAdmin() ? 'superadmin' : 'admin';
@endphp

@extends($layout)

@section('title', 'Pending Requests')
@section('subtitle', auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin')

@section('content')
<!-- Header with Stats -->
<div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-200">
    <div class="flex flex-col md:flex-row items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Pending Requests</h1>
            <p class="text-gray-600">Review and approve submissions from users</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $quotes->count() }}</div>
                <div class="text-sm text-gray-600">Quotes</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $sources->count() }}</div>
                <div class="text-sm text-gray-600">Sources</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $categories->count() }}</div>
                <div class="text-sm text-gray-600">Categories</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="mb-8">
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8" aria-label="Tabs">
            <a href="#quotes" 
               class="tab-button border-b-2 px-1 py-4 text-sm font-medium transition-all duration-200"
               data-tab="quotes">
                <span class="flex items-center">
                    <i class="fas fa-quote-right mr-2"></i>
                    Quotes
                    @if($quotes->count() > 0)
                    <span class="ml-2 bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">
                        {{ $quotes->count() }}
                    </span>
                    @endif
                </span>
            </a>
            
            <a href="#sources" 
               class="tab-button border-b-2 px-1 py-4 text-sm font-medium transition-all duration-200"
               data-tab="sources">
                <span class="flex items-center">
                    <i class="fas fa-book mr-2"></i>
                    Sources
                    @if($sources->count() > 0)
                    <span class="ml-2 bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">
                        {{ $sources->count() }}
                    </span>
                    @endif
                </span>
            </a>
            
            <a href="#categories" 
               class="tab-button border-b-2 px-1 py-4 text-sm font-medium transition-all duration-200"
               data-tab="categories">
                <span class="flex items-center">
                    <i class="fas fa-tags mr-2"></i>
                    Categories
                    @if($categories->count() > 0)
                    <span class="ml-2 bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded-full">
                        {{ $categories->count() }}
                    </span>
                    @endif
                </span>
            </a>
        </nav>
    </div>
</div>

<!-- Tab Contents -->
<div class="space-y-8">
    <!-- Quotes Tab -->
    <div id="quotes-tab" class="tab-content">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-blue-50">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-quote-right mr-3 text-blue-600"></i>
                    Pending Quotes
                    <span class="ml-auto text-sm font-normal text-blue-700">
                        {{ $quotes->count() }} waiting approval
                    </span>
                </h2>
            </div>
            
            @if($quotes->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($quotes as $quote)
                <div class="p-6 hover:bg-gray-50">
                    <div class="flex items-start">
                        <div class="mr-4">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-quote-left text-blue-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-800 mb-3 italic">"{{ $quote->quote_text }}"</p>
                            
                            <div class="flex items-center text-sm text-gray-500 mb-4">
                                <span class="flex items-center mr-4">
                                    <i class="fas fa-user mr-2"></i>
                                    {{ $quote->postedBy->username ?? 'Anonymous' }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-clock mr-2"></i>
                                    {{ $quote->created_at->diffForHumans() }}
                                </span>
                            </div>
                            
                            <div class="flex space-x-3">
                                <form action="{{ route('superadmin.requests.approve', ['quote', $quote->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                        <i class="fas fa-check mr-2"></i>
                                        Approve
                                    </button>
                                </form>
                                
                                <form action="{{ route('superadmin.requests.reject', ['quote', $quote->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors"
                                            onclick="return confirm('Reject this quote?')">
                                        <i class="fas fa-times mr-2"></i>
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-check-circle text-3xl mb-3 text-green-500 opacity-50"></i>
                <p class="text-lg">No pending quotes</p>
                <p class="text-sm mt-1">All quotes have been reviewed</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Sources Tab -->
    <div id="sources-tab" class="tab-content hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-green-50">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-book mr-3 text-green-600"></i>
                    Pending Sources
                    <span class="ml-auto text-sm font-normal text-green-700">
                        {{ $sources->count() }} waiting approval
                    </span>
                </h2>
            </div>
            
            @if($sources->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($sources as $source)
                <div class="p-6 hover:bg-gray-50">
                    <div class="flex items-start">
                        <div class="mr-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-book text-green-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800 mb-2">{{ $source->title }}</h3>
                            
                            <div class="flex items-center space-x-3 text-sm text-gray-500 mb-4">
                                <span class="flex items-center">
                                    <i class="fas fa-tag mr-2"></i>
                                    {{ ucfirst($source->type) }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-user mr-2"></i>
                                    {{ $source->addedBy->username ?? 'Unknown' }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-clock mr-2"></i>
                                    {{ $source->created_at->diffForHumans() }}
                                </span>
                            </div>
                            
                            @if($source->description)
                            <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($source->description, 150) }}</p>
                            @endif
                            
                            <div class="flex space-x-3">
                                <form action="{{ route('superadmin.requests.approve', ['source', $source->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                        <i class="fas fa-check mr-2"></i>
                                        Approve
                                    </button>
                                </form>
                                
                                <form action="{{ route('superadmin.requests.reject', ['source', $source->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors"
                                            onclick="return confirm('Reject this source?')">
                                        <i class="fas fa-times mr-2"></i>
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-check-circle text-3xl mb-3 text-green-500 opacity-50"></i>
                <p class="text-lg">No pending sources</p>
                <p class="text-sm mt-1">All sources have been reviewed</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Categories Tab -->
    <div id="categories-tab" class="tab-content hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-purple-50">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-tags mr-3 text-purple-600"></i>
                    Pending Categories
                    <span class="ml-auto text-sm font-normal text-purple-700">
                        {{ $categories->count() }} waiting approval
                    </span>
                </h2>
            </div>
            
            @if($categories->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($categories as $category)
                <div class="p-6 hover:bg-gray-50">
                    <div class="flex items-start">
                        <div class="mr-4">
                            <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                                <i class="fas fa-tag text-purple-600"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-bold text-gray-800">{{ $category->name }}</h3>
                                <span class="text-sm text-gray-500">/{{ $category->slug }}</span>
                            </div>
                            
                            <div class="flex items-center space-x-3 text-sm text-gray-500 mb-4">
                                <span class="flex items-center">
                                    <i class="fas fa-user mr-2"></i>
                                    {{ $category->addedBy->username ?? 'Unknown' }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-clock mr-2"></i>
                                    {{ $category->created_at->diffForHumans() }}
                                </span>
                            </div>
                            
                            <div class="flex space-x-3">
                                <form action="{{ route('superadmin.requests.approve', ['category', $category->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                        <i class="fas fa-check mr-2"></i>
                                        Approve
                                    </button>
                                </form>
                                
                                <form action="{{ route('superadmin.requests.reject', ['category', $category->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors"
                                            onclick="return confirm('Reject this category?')">
                                        <i class="fas fa-times mr-2"></i>
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-check-circle text-3xl mb-3 text-green-500 opacity-50"></i>
                <p class="text-lg">No pending categories</p>
                <p class="text-sm mt-1">All categories have been reviewed</p>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Active tab styling */
    .tab-button.active {
        border-bottom-color: #3b82f6;
        color: #1f2937;
    }
    
    .tab-button.active i {
        color: #3b82f6;
    }
    
    /* Default state */
    .tab-button {
        border-bottom-color: transparent;
        color: #6b7280;
    }
    
    .tab-button:hover {
        color: #374151;
        border-bottom-color: #d1d5db;
    }
</style>

<script>
    // Tab functionality
    function activateTab(tabName) {
        // Update tab buttons
        document.querySelectorAll('.tab-button').forEach(btn => {
            if (btn.getAttribute('data-tab') === tabName) {
                btn.classList.add('active', 'border-blue-500', 'text-gray-900');
                btn.classList.remove('border-transparent', 'text-gray-500');
            } else {
                btn.classList.remove('active', 'border-blue-500', 'text-gray-900');
                btn.classList.add('border-transparent', 'text-gray-500');
            }
        });
        
        // Show/hide content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        const tabContent = document.getElementById(tabName + '-tab');
        if (tabContent) {
            tabContent.classList.remove('hidden');
        }
        
        // Update URL hash (optional)
        history.pushState({}, '', '#' + tabName);
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Get initial tab from URL hash or default to quotes
        const hash = window.location.hash.substring(1);
        const initialTab = ['quotes', 'sources', 'categories'].includes(hash) ? hash : 'quotes';
        
        activateTab(initialTab);
        
        // Set up tab click handlers
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const tabName = this.getAttribute('data-tab');
                activateTab(tabName);
            });
        });
        
        // Handle browser back/forward
        window.addEventListener('hashchange', function() {
            const hash = window.location.hash.substring(1);
            if (['quotes', 'sources', 'categories'].includes(hash)) {
                activateTab(hash);
            }
        });
    });
</script>
@endsection