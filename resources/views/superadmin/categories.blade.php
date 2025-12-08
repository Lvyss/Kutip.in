{{-- resources/views/admin/categories.blade.php --}}
@php
    $layout = auth()->user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin';
    $routePrefix = auth()->user()->isSuperAdmin() ? 'superadmin' : 'admin';
@endphp

@extends($layout)

@section('title', 'Manage Categories')
@section('subtitle', auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin')

@section('content')
<div class="py-4">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manage Categories</h1>
            <p class="text-gray-600">Total: {{ $categories->total() }} categories</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <button onclick="toggleAddForm()" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Add Category
            </button>
        </div>
    </div>

    <!-- Add Form (Collapsible) -->
    <div id="addForm" class="hidden mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">Add New Category</h2>
                <button onclick="toggleAddForm()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk form action -->
            <form action="{{ route($routePrefix . '.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category Name *</label>
                    <input type="text" name="name" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        placeholder="e.g., Motivation, Wisdom, Love, Success"
                        required>
                    <p class="text-xs text-gray-500 mt-1">Slug will be generated automatically</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="approved" selected>Approved</option>
                        <option value="pending">Pending</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                
                <div class="pt-4 border-t border-gray-200">
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="toggleAddForm()" 
                                class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Add Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-4 gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-gray-800">{{ $totalCategories }}</div>
            <div class="text-sm text-gray-600">All Categories</div>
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
        <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk form action -->
        <form action="{{ route($routePrefix . '.categories') }}" method="GET" class="space-y-4">
            <input type="hidden" name="per_page" value="{{ $perPage }}">
            
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search categories..." 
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
                    
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                        Filter
                    </button>
                    
                    <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk clear link -->
                    <a href="{{ route($routePrefix . '.categories') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Categories List -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        @if($categories->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Added By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quotes</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <!-- Category -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-tag text-blue-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $category->name }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Slug -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-500 font-mono">{{ $category->slug }}</div>
                        </td>
                        
                        <!-- Added By -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $category->addedBy->username ?? 'Unknown' }}</div>
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="px-3 py-1 text-xs rounded-full 
                                    {{ $category->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($category->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($category->status) }}
                                </span>
                                
                                <!-- Quick status buttons -->
                                <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk form action -->
                                <div class="ml-2 flex space-x-1">
                                    <form action="{{ route($routePrefix . '.categories.update', $category->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="name" value="{{ $category->name }}">
                                        <button type="submit" name="status" value="approved" 
                                                class="text-green-600 hover:text-green-800 text-sm" 
                                                title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route($routePrefix . '.categories.update', $category->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="name" value="{{ $category->name }}">
                                        <button type="submit" name="status" value="rejected" 
                                                class="text-red-600 hover:text-red-800 text-sm ml-1" 
                                                title="Reject">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Quotes Count -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $category->quotes_count ?? $category->quotes()->count() }}
                                <span class="text-gray-500 text-xs">quotes</span>
                            </div>
                        </td>
                        
                        <!-- Date -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-500">
                                {{ $category->created_at->format('M d, Y') }}
                            </div>
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <!-- Edit -->
                                <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk edit link -->
                                <a href="{{ route($routePrefix . '.categories.edit', $category->id) }}" 
                                   class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Delete -->
                                <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk delete form -->
                                <form action="{{ route($routePrefix . '.categories.delete', $category->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Delete this category?')"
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
                    Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} categories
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
                        {{ $categories->appends(['per_page' => $perPage])->links() }}
                    </div>
                </div>
            </div>
        </div>
        
        @else
        <!-- Empty State -->
        <div class="p-8 text-center">
            <div class="mb-4">
                <i class="fas fa-tag text-4xl text-gray-300"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No categories found</h3>
            <p class="text-gray-600 mb-6">Try changing your filters or add a new category</p>
            <button onclick="toggleAddForm()" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Add Your First Category
            </button>
        </div>
        @endif
    </div>
</div>

<script>
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    
    // Keep existing search and filter parameters
    const search = document.querySelector('input[name="search"]')?.value || '';
    const status = document.querySelector('select[name="status"]')?.value || '';
    
    if (search) url.searchParams.set('search', search);
    if (status) url.searchParams.set('status', status);
    
    window.location.href = url.toString();
}

function toggleAddForm() {
    const form = document.getElementById('addForm');
    form.classList.toggle('hidden');
    
    if (!form.classList.contains('hidden')) {
        const input = form.querySelector('input[name="name"]');
        if (input) input.focus();
    }
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Per page selector
    const perPageSelect = document.querySelector('select[onchange="changePerPage(this.value)"]');
    const perPageHidden = document.querySelector('input[name="per_page"]');
    
    if (perPageSelect && perPageHidden) {
        perPageHidden.value = perPageSelect.value;
        perPageSelect.addEventListener('change', function() {
            perPageHidden.value = this.value;
        });
    }
    
    // Form validation
    const addForm = document.querySelector('#addForm form');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            const name = this.querySelector('input[name="name"]').value.trim();
            
            if (!name) {
                e.preventDefault();
                alert('Category name is required');
                this.querySelector('input[name="name"]').focus();
                return false;
            }
            
            return true;
        });
    }
});
</script>
@endsection