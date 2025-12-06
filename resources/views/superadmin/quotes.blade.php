{{-- resources/views/superadmin/quotes.blade.php --}}
@php
    $layout = auth()->user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin';
    $routePrefix = auth()->user()->isSuperAdmin() ? 'superadmin' : 'admin';
@endphp

@extends($layout)

@section('title', 'Manage Quotes')
@section('subtitle', auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin')

@section('content')
<div class="py-4">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manage Quotes</h1>
            <p class="text-gray-600">Total: {{ $quotes->total() }} quotes</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <button onclick="toggleAddForm()" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Add Quote
            </button>
        </div>
    </div>

    <!-- Add Form (Collapsible) -->
    <div id="addForm" class="hidden mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">Add New Quote</h2>
                <button onclick="toggleAddForm()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form action="{{ route('superadmin.quotes.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quote Text *</label>
                    <textarea name="quote_text" rows="3" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        placeholder="Enter quote text..."
                        required></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Source</label>
                        <select name="source_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Select Source</option>
                            @foreach($sources as $source)
                            <option value="{{ $source->id }}">{{ $source->title }} ({{ $source->type }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="approved" selected>Approved</option>
                            <option value="pending">Pending</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Posted By</label>
                        <select name="posted_by" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="{{ auth()->id() }}">Myself (Admin)</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->username }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="pt-4 border-t border-gray-200">
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="toggleAddForm()" 
                                class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Add Quote
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-4 gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-gray-800">{{ $totalQuotes }}</div>
            <div class="text-sm text-gray-600">All Quotes</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-green-600">{{ $approvedCount }}</div>
            <div class="text-sm text-gray-600">Approved</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-yellow-600">{{ $pendingCount }}</div>
            <div class="text-sm text-gray-600">Pending</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-red-600">{{ $rejectedCount }}</div>
            <div class="text-sm text-gray-600">Rejected</div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
        <form action="{{ route('superadmin.quotes') }}" method="GET" class="space-y-4">
            <input type="hidden" name="per_page" value="{{ $perPage }}">
            
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search quotes..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <!-- Filters -->
                <div class="flex flex-wrap gap-2">
                    <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">All Status</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    
                    <select name="category" class="px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                        Filter
                    </button>
                    
                    <a href="{{ route('superadmin.quotes') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Quotes List -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        @if($quotes->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quote</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($quotes as $quote)
                    <tr class="hover:bg-gray-50">
                        <!-- Quote -->
                        <td class="px-6 py-4">
                            <div class="max-w-md">
                                <p class="text-sm text-gray-800 italic mb-1">"{{ Str::limit($quote->quote_text, 100) }}"</p>
                                <div class="flex items-center text-xs text-gray-500 mt-2">
                                    <i class="fas fa-user mr-1"></i>
                                    <span>{{ $quote->postedBy->username ?? 'Unknown' }}</span>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-clock mr-1"></i>
                                    <span>{{ $quote->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Source -->
                        <td class="px-6 py-4">
                            @if($quote->source)
                            <div class="text-sm text-gray-800">{{ $quote->source->title }}</div>
                            <div class="text-xs text-gray-500">{{ $quote->source->type }}</div>
                            @else
                            <span class="text-gray-400 text-sm">No source</span>
                            @endif
                        </td>
                        
                        <!-- Category -->
                        <td class="px-6 py-4">
                            @if($quote->category)
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">
                                {{ $quote->category->name }}
                            </span>
                            @else
                            <span class="text-gray-400 text-sm">Uncategorized</span>
                            @endif
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="px-3 py-1 text-xs rounded-full 
                                    {{ $quote->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($quote->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($quote->status) }}
                                </span>
                                
                                <!-- Quick status buttons -->
                                <div class="ml-2 flex space-x-1">
                                    <form action="{{ route('superadmin.quotes.update', $quote->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="quote_text" value="{{ $quote->quote_text }}">
                                        <input type="hidden" name="source_id" value="{{ $quote->source_id }}">
                                        <input type="hidden" name="category_id" value="{{ $quote->category_id }}">
                                        <button type="submit" name="status" value="approved" 
                                                class="text-green-600 hover:text-green-800 text-sm" 
                                                title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('superadmin.quotes.update', $quote->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="quote_text" value="{{ $quote->quote_text }}">
                                        <input type="hidden" name="source_id" value="{{ $quote->source_id }}">
                                        <input type="hidden" name="category_id" value="{{ $quote->category_id }}">
                                        <button type="submit" name="status" value="rejected" 
                                                class="text-red-600 hover:text-red-800 text-sm ml-1" 
                                                title="Reject">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <!-- Edit -->
                                <a href="{{ route('superadmin.quotes.edit', $quote->id) }}" 
                                   class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                

                                
                                <!-- Delete -->
                                <form action="{{ route('superadmin.quotes.delete', $quote->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Delete this quote?')"
                                      class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination dengan Per Page Selector -->
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <!-- Info -->
                <div class="text-sm text-gray-700">
                    Showing {{ $quotes->firstItem() }} to {{ $quotes->lastItem() }} of {{ $quotes->total() }} quotes
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Per Page Selector -->
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-600">Show:</span>
                        <select onchange="changePerPage(this.value)" 
                                class="px-2 py-1 border border-gray-300 rounded text-sm bg-white">
                            <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <span class="text-sm text-gray-600">per page</span>
                    </div>
                    
                    <!-- Pagination Links -->
                    <div>
                        {{ $quotes->appends(['per_page' => $perPage])->links() }}
                    </div>
                </div>
            </div>
        </div>
        
        @else
        <!-- Empty State -->
        <div class="p-8 text-center">
            <div class="mb-4">
                <i class="fas fa-quote-right text-4xl text-gray-300"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No quotes found</h3>
            <p class="text-gray-600 mb-6">Try changing your filters or add a new quote</p>
            <button onclick="toggleAddForm()" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Add Your First Quote
            </button>
        </div>
        @endif
    </div>
</div>

<script>
function toggleAddForm() {
    const form = document.getElementById('addForm');
    form.classList.toggle('hidden');
    
    if (!form.classList.contains('hidden')) {
        // Auto focus on textarea
        const textarea = form.querySelector('textarea[name="quote_text"]');
        if (textarea) textarea.focus();
    }
}

function changePerPage(value) {
    // Get current URL
    const url = new URL(window.location.href);
    
    // Update per_page parameter
    url.searchParams.set('per_page', value);
    
    // Keep existing search and filter parameters
    const search = document.querySelector('input[name="search"]')?.value || '';
    const status = document.querySelector('select[name="status"]')?.value || '';
    const category = document.querySelector('select[name="category"]')?.value || '';
    
    if (search) url.searchParams.set('search', search);
    if (status) url.searchParams.set('status', status);
    if (category) url.searchParams.set('category', category);
    
    // Reload page with new parameters
    window.location.href = url.toString();
}

// When page loads, update hidden per_page field in filter form
document.addEventListener('DOMContentLoaded', function() {
    const perPageSelect = document.querySelector('select[onchange="changePerPage(this.value)"]');
    const perPageHidden = document.querySelector('input[name="per_page"]');
    
    if (perPageSelect && perPageHidden) {
        // Set initial value
        perPageHidden.value = perPageSelect.value;
        
        // Update when select changes
        perPageSelect.addEventListener('change', function() {
            perPageHidden.value = this.value;
        });
    }
});
</script>
@endsection