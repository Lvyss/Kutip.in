{{-- resources/views/admin/sources.blade.php --}}
@php
    $layout = auth()->user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin';
    $routePrefix = auth()->user()->isSuperAdmin() ? 'superadmin' : 'admin';
@endphp

@extends($layout)

@section('title', 'Manage Sources')
@section('subtitle', auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin')

@section('content')
<div class="py-4">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manage Sources</h1>
            <p class="text-gray-600">Total: {{ $sources->total() }} sources</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <button onclick="toggleAddForm()" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Add Source
            </button>
        </div>
    </div>

    <!-- Add Form (Collapsible) -->
    <div id="addForm" class="hidden mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">Add New Source</h2>
                <button onclick="toggleAddForm()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk form action -->
            <form action="{{ route($routePrefix . '.sources.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                    <input type="text" name="title" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        placeholder="e.g., The Alchemist, Elon Musk, Avengers"
                        required>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                            <option value="">Select Type</option>
                            <option value="book">Book</option>
                            <option value="movie">Movie</option>
                            <option value="series">Series</option>
                            <option value="anime">Anime</option>
                            <option value="figure">Figure</option>
                            <option value="game">Game</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="approved" selected>Approved</option>
                            <option value="pending">Pending</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                    <textarea name="description" rows="2" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        placeholder="Brief description of this source"></textarea>
                </div>
                
                <!-- Cover Image Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cover Image (Optional)</label>
                    <div class="mt-1 flex items-center">
                        <label for="cover_image" class="cursor-pointer">
                            <div id="imagePreview" class="h-32 w-32 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 hover:bg-gray-100 transition">
                                <div class="text-center">
                                    <i class="fas fa-image text-gray-400 text-2xl mb-1"></i>
                                    <p class="text-xs text-gray-500">Click to upload</p>
                                    <p class="text-xs text-gray-400">JPG, PNG, GIF (max 2MB)</p>
                                </div>
                            </div>
                            <input type="file" id="cover_image" name="cover_image" accept="image/*" class="hidden" onchange="previewImage(this)">
                        </label>
                        
                        <div class="ml-4 flex-1">
                            <p class="text-sm text-gray-600">Or use URL instead:</p>
                            <input type="url" name="cover_image_url" 
                                class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-lg"
                                placeholder="https://example.com/image.jpg">
                            <p class="text-xs text-gray-500 mt-1">Leave empty if uploading file</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Added By</label>
                    <select name="added_by" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="{{ auth()->id() }}">Myself (Admin)</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->username }}</option>
                        @endforeach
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
                            Add Source
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-4 gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-lg p-4">
            <div class="text-2xl font-bold text-gray-800">{{ $totalSources }}</div>
            <div class="text-sm text-gray-600">All Sources</div>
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

    <!-- Type Stats -->
    <div class="grid grid-cols-6 gap-2 mb-6">
        @foreach($typeCounts as $type => $count)
        <div class="bg-white border border-gray-200 rounded-lg p-3 text-center">
            <div class="text-lg font-bold 
                {{ $type == 'book' ? 'text-blue-600' : 
                   ($type == 'movie' ? 'text-purple-600' :
                   ($type == 'series' ? 'text-green-600' :
                   ($type == 'anime' ? 'text-red-600' :
                   ($type == 'figure' ? 'text-yellow-600' : 'text-gray-600')))) }}">
                {{ $count }}
            </div>
            <div class="text-xs text-gray-600 capitalize">{{ $type }}</div>
        </div>
        @endforeach
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
        <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk form action -->
        <form action="{{ route($routePrefix . '.sources') }}" method="GET" class="space-y-4">
            <input type="hidden" name="per_page" value="{{ $perPage }}">
            
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search sources..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <!-- Filters -->
                <div class="flex flex-wrap gap-2">
                    <select name="type" class="px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">All Types</option>
                        <option value="book" {{ request('type') == 'book' ? 'selected' : '' }}>Book</option>
                        <option value="movie" {{ request('type') == 'movie' ? 'selected' : '' }}>Movie</option>
                        <option value="series" {{ request('type') == 'series' ? 'selected' : '' }}>Series</option>
                        <option value="anime" {{ request('type') == 'anime' ? 'selected' : '' }}>Anime</option>
                        <option value="figure" {{ request('type') == 'figure' ? 'selected' : '' }}>Figure</option>
                        <option value="game" {{ request('type') == 'game' ? 'selected' : '' }}>Game</option>
                    </select>
                    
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
                    <a href="{{ route($routePrefix . '.sources') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Sources List -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        @if($sources->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Added By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($sources as $source)
                    <tr class="hover:bg-gray-50">
                        <!-- Source -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($source->cover_image_url)
                                <div class="flex-shrink-0 h-10 w-10 mr-3">
                                    <img class="h-10 w-10 rounded-lg object-cover" 
                                         src="{{ $source->cover_image_url }}" 
                                         alt="{{ $source->title }}">
                                </div>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">{{ $source->title }}</div>
                                    @if($source->description)
                                    <div class="text-sm text-gray-500 truncate max-w-xs">
                                        {{ Str::limit($source->description, 60) }}
                                    </div>
                                    @endif
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $source->created_at->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Type -->
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $source->type == 'book' ? 'bg-blue-100 text-blue-800' : 
                                   ($source->type == 'movie' ? 'bg-purple-100 text-purple-800' :
                                   ($source->type == 'series' ? 'bg-green-100 text-green-800' :
                                   ($source->type == 'anime' ? 'bg-red-100 text-red-800' :
                                   ($source->type == 'figure' ? 'bg-yellow-100 text-yellow-800' : 'bg-indigo-100 text-indigo-800')))) }}">
                                {{ ucfirst($source->type) }}
                            </span>
                        </td>
                        
                        <!-- Added By -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $source->addedBy->username ?? 'Unknown' }}</div>
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="px-3 py-1 text-xs rounded-full 
                                    {{ $source->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($source->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($source->status) }}
                                </span>
                                
                                <!-- Quick status buttons -->
                                <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk form action -->
                                <div class="ml-2 flex space-x-1">
                                    <form action="{{ route($routePrefix . '.sources.update', $source->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="title" value="{{ $source->title }}">
                                        <input type="hidden" name="type" value="{{ $source->type }}">
                                        <button type="submit" name="status" value="approved" 
                                                class="text-green-600 hover:text-green-800 text-sm" 
                                                title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route($routePrefix . '.sources.update', $source->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="title" value="{{ $source->title }}">
                                        <input type="hidden" name="type" value="{{ $source->type }}">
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
                                <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk edit link -->
                                <a href="{{ route($routePrefix . '.sources.edit', $source->id) }}" 
                                   class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Delete -->
                                <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk delete form -->
                                <form action="{{ route($routePrefix . '.sources.delete', $source->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Delete this source?')"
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
                    Showing {{ $sources->firstItem() }} to {{ $sources->lastItem() }} of {{ $sources->total() }} sources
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
                        {{ $sources->appends(['per_page' => $perPage])->links() }}
                    </div>
                </div>
            </div>
        </div>
        
        @else
        <!-- Empty State -->
        <div class="p-8 text-center">
            <div class="mb-4">
                <i class="fas fa-book text-4xl text-gray-300"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No sources found</h3>
            <p class="text-gray-600 mb-6">Try changing your filters or add a new source</p>
            <button onclick="toggleAddForm()" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Add Your First Source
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
        // Auto focus on title input
        const input = form.querySelector('input[name="title"]');
        if (input) input.focus();
    }
}

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" class="h-full w-full object-cover rounded-lg">
                <div class="absolute top-1 right-1">
                    <button type="button" onclick="removeImage()" class="bg-red-500 text-white rounded-full p-1 text-xs">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            preview.classList.remove('border-dashed');
            preview.classList.add('relative');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    const preview = document.getElementById('imagePreview');
    const fileInput = document.getElementById('cover_image');
    
    preview.innerHTML = `
        <div class="text-center">
            <i class="fas fa-image text-gray-400 text-2xl mb-1"></i>
            <p class="text-xs text-gray-500">Click to upload</p>
            <p class="text-xs text-gray-400">JPG, PNG, GIF (max 2MB)</p>
        </div>
    `;
    preview.classList.add('border-dashed');
    preview.classList.remove('relative');
    
    fileInput.value = '';
}

function changePerPage(value) {
    // Get current URL
    const url = new URL(window.location.href);
    
    // Update per_page parameter
    url.searchParams.set('per_page', value);
    
    // Keep existing search and filter parameters
    const search = document.querySelector('input[name="search"]')?.value || '';
    const type = document.querySelector('select[name="type"]')?.value || '';
    const status = document.querySelector('select[name="status"]')?.value || '';
    
    if (search) url.searchParams.set('search', search);
    if (type) url.searchParams.set('type', type);
    if (status) url.searchParams.set('status', status);
    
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