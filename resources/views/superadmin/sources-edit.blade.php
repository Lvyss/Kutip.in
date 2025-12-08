{{-- resources/views/admin/edit-source.blade.php --}}
@php
    $layout = auth()->user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin';
    $routePrefix = auth()->user()->isSuperAdmin() ? 'superadmin' : 'admin';
@endphp

@extends($layout)

@section('title', 'Edit Source')
@section('subtitle', 'Update source details')

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk dashboard link -->
                        <a href="{{ route($routePrefix . '.dashboard') }}" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </li>
                    <li>
                        <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk sources link -->
                        <a href="{{ route($routePrefix . '.sources') }}" class="text-gray-400 hover:text-gray-500">
                            Sources
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </li>
                    <li class="text-gray-600 font-medium">
                        Edit #{{ $source->id }}
                    </li>
                </ol>
            </nav>
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Edit Source</h1>
                    <p class="text-gray-600 mt-1">Added by {{ $source->addedBy->username ?? 'Unknown' }} • {{ $source->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 rounded-full text-xs font-medium 
                        @if($source->status == 'approved') bg-green-100 text-green-800
                        @elseif($source->status == 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($source->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Edit Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6">
                        <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk form action -->
                        <form action="{{ route($routePrefix . '.sources.update', $source->id) }}" method="POST" enctype="multipart/form-data" id="editSourceForm">
                            @csrf
                            @method('PUT')
                            
                            <!-- Title -->
                            <div class="mb-6">
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                    Title *
                                </label>
                                <input 
                                    id="title"
                                    type="text" 
                                    name="title" 
                                    value="{{ old('title', $source->title) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
                                    placeholder="e.g., The Alchemist, Elon Musk, Avengers"
                                    required>
                            </div>
                            
                            <!-- Type Selection -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Type *
                                </label>
                                <div class="grid grid-cols-3 gap-2">
                                    @php
                                        $types = [
                                            'book' => ['📚 Book', 'bg-blue-100 text-blue-800', 'border-blue-300'],
                                            'movie' => ['🎬 Movie', 'bg-purple-100 text-purple-800', 'border-purple-300'],
                                            'series' => ['📺 Series', 'bg-green-100 text-green-800', 'border-green-300'],
                                            'anime' => ['🇯🇵 Anime', 'bg-red-100 text-red-800', 'border-red-300'],
                                            'figure' => ['👤 Figure', 'bg-yellow-100 text-yellow-800', 'border-yellow-300'],
                                            'game' => ['🎮 Game', 'bg-indigo-100 text-indigo-800', 'border-indigo-300'],
                                        ];
                                    @endphp
                                    
                                    @foreach($types as $typeValue => $typeInfo)
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out
                                        {{ $source->type == $typeValue ? $typeInfo[2] . ' bg-opacity-20' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="type" 
                                            value="{{ $typeValue }}"
                                            class="sr-only"
                                            {{ old('type', $source->type) == $typeValue ? 'checked' : '' }}
                                            required>
                                        <div class="w-10 h-10 rounded-full {{ $typeInfo[1] }} flex items-center justify-center mb-2">
                                            {{ substr($typeInfo[0], 0, 2) }}
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ str_replace(['📚 ', '🎬 ', '📺 ', '🇯🇵 ', '👤 ', '🎮 '], '', $typeInfo[0]) }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Description -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Description (Optional)
                                </label>
                                <textarea 
                                    name="description" 
                                    rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
                                    placeholder="Brief description of this source">{{ old('description', $source->description) }}</textarea>
                            </div>
                            
                            <!-- Cover Image -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Cover Image (Optional)
                                </label>
                                <div class="flex flex-col md:flex-row gap-4">
                                    <!-- Current Image -->
                                    @if($source->cover_image_url)
                                    <div class="md:w-1/3">
                                        <p class="text-sm text-gray-600 mb-2">Current Image:</p>
                                        <div class="relative">
                                            <img src="{{ $source->cover_image_url }}" 
                                                 alt="{{ $source->title }}"
                                                 class="w-full h-48 object-cover rounded-lg border border-gray-300">
                                            <div class="absolute top-2 right-2">
                                                <label class="cursor-pointer bg-white rounded-full p-1 shadow-sm hover:bg-gray-100">
                                                    <input type="checkbox" name="remove_image" value="1" class="sr-only">
                                                    <i class="fas fa-times text-red-500"></i>
                                                </label>
                                            </div>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">Click × to remove</p>
                                    </div>
                                    @endif
                                    
                                    <!-- Upload New -->
                                    <div class="{{ $source->cover_image_url ? 'md:w-2/3' : 'w-full' }}">
                                        <div class="flex items-center space-x-4">
                                            <label for="cover_image" class="cursor-pointer">
                                                <div id="imagePreview" class="h-32 w-32 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 hover:bg-gray-100 transition">
                                                    <div class="text-center">
                                                        <i class="fas fa-image text-gray-400 text-2xl mb-1"></i>
                                                        <p class="text-xs text-gray-500">Upload</p>
                                                        <p class="text-xs text-gray-400">JPG, PNG, GIF</p>
                                                    </div>
                                                </div>
                                                <input type="file" id="cover_image" name="cover_image" accept="image/*" class="hidden" onchange="previewImage(this)">
                                            </label>
                                            
                                            <div class="flex-1">
                                                <p class="text-sm text-gray-600">Or use URL instead:</p>
                                                <input type="text" name="cover_image_url" 
                                                    value="{{ old('cover_image_url', $source->cover_image_url) }}"
                                                    class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-lg"
                                                    placeholder="https://example.com/image.jpg">
                                                <p class="text-xs text-gray-500 mt-1">Leave empty if uploading file</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status Selection -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Status *
                                </label>
                                <div class="grid grid-cols-3 gap-3">
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out 
                                        {{ $source->status == 'approved' ? 'border-green-300 bg-green-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="approved"
                                            class="sr-only"
                                            {{ old('status', $source->status) == 'approved' ? 'checked' : '' }}
                                            required>
                                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mb-2">
                                            <i class="fas fa-check text-green-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">Approved</span>
                                    </label>
                                    
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out
                                        {{ $source->status == 'pending' ? 'border-yellow-300 bg-yellow-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="pending"
                                            class="sr-only"
                                            {{ old('status', $source->status) == 'pending' ? 'checked' : '' }}>
                                        <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center mb-2">
                                            <i class="fas fa-clock text-yellow-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">Pending</span>
                                    </label>
                                    
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out
                                        {{ $source->status == 'rejected' ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="rejected"
                                            class="sr-only"
                                            {{ old('status', $source->status) == 'rejected' ? 'checked' : '' }}>
                                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mb-2">
                                            <i class="fas fa-times text-red-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">Rejected</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                                <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk cancel link -->
                                <a 
                                    href="{{ route($routePrefix . '.sources') }}" 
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
                                <div class="text-gray-500 mb-1">Current Type</div>
                                <div class="font-medium capitalize">{{ $source->type }}</div>
                            </div>
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Added By</div>
                                <div class="font-medium">{{ $source->addedBy->username ?? 'Unknown' }}</div>
                            </div>
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Created</div>
                                <div class="font-medium">{{ $source->created_at->format('M d, Y') }}</div>
                            </div>
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Quotes Count</div>
                                <div class="font-medium">{{ $source->quotes_count ?? $source->quotes()->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                

                
                <!-- Quotes Preview -->
                @if($source->quotes()->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5">
                        <h3 class="font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-quote-right mr-2 text-blue-500"></i>
                            Quotes ({{ $source->quotes()->count() }})
                        </h3>
                        <div class="space-y-3">
                            @foreach($source->quotes()->with('postedBy')->latest()->take(3)->get() as $quote)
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
                            
                            @if($source->quotes()->count() > 3)
                            <div class="text-center pt-2">
                                <!-- PERBAIKAN DI SINI: Gunakan $routePrefix untuk quotes link -->
                                <a href="{{ route($routePrefix . '.quotes') }}?source={{ $source->id }}" 
                                   class="text-sm text-blue-600 hover:text-blue-800">
                                    View all {{ $source->quotes()->count() }} quotes →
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

<style>
    /* Custom styles for better UX */
    textarea {
        min-height: 80px;
        transition: height 0.2s ease;
    }
    
    input[type="radio"]:checked + div {
        border-color: currentColor;
    }
    
    #imagePreview img {
        object-fit: cover;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview function
    window.previewImage = function(input) {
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
    
    window.removeImage = function() {
        const preview = document.getElementById('imagePreview');
        const fileInput = document.getElementById('cover_image');
        
        preview.innerHTML = `
            <div class="text-center">
                <i class="fas fa-image text-gray-400 text-2xl mb-1"></i>
                <p class="text-xs text-gray-500">Upload</p>
                <p class="text-xs text-gray-400">JPG, PNG, GIF</p>
            </div>
        `;
        preview.classList.add('border-dashed');
        preview.classList.remove('relative');
        
        fileInput.value = '';
    }
    
    // Form validation
    const form = document.getElementById('editSourceForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const title = document.querySelector('input[name="title"]').value.trim();
            const typeSelected = document.querySelector('input[name="type"]:checked');
            const statusSelected = document.querySelector('input[name="status"]:checked');
            
            if (!title) {
                e.preventDefault();
                showNotification('Title is required', 'error');
                document.querySelector('input[name="title"]').focus();
                return false;
            }
            
            if (!typeSelected) {
                e.preventDefault();
                showNotification('Please select a type', 'error');
                return false;
            }
            
            if (!statusSelected) {
                e.preventDefault();
                showNotification('Please select a status', 'error');
                return false;
            }
            
            return true;
        });
    }
    
    // Remove image checkbox functionality
    const removeCheckbox = document.querySelector('input[name="remove_image"]');
    if (removeCheckbox) {
        removeCheckbox.addEventListener('change', function() {
            const currentImage = this.closest('.relative');
            if (this.checked) {
                currentImage.style.opacity = '0.5';
                currentImage.querySelector('.text-xs').textContent = 'Will be removed';
            } else {
                currentImage.style.opacity = '1';
                currentImage.querySelector('.text-xs').textContent = 'Click × to remove';
            }
        });
    }
    
    // Delete confirmation
    window.confirmDeleteSource = function() {
        const quoteCount = {{ $source->quotes()->count() }};
        let message = 'Are you sure you want to delete this source?';
        
        if (quoteCount > 0) {
            message += `\n\n⚠️ WARNING: This will also delete ${quoteCount} associated quote${quoteCount > 1 ? 's' : ''}.`;
        }
        
        message += '\n\nThis action cannot be undone.';
        
        return confirm(message);
    };
    
    // Notification function
    function showNotification(message, type = 'info') {
        // Remove existing notification
        const existing = document.querySelector('.notification-toast');
        if (existing) existing.remove();
        
        // Create notification
        const notification = document.createElement('div');
        notification.className = `notification-toast fixed top-4 right-4 px-4 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-y-0 opacity-100 ${
            type === 'error' ? 'bg-red-500 text-white' : 'bg-blue-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'info-circle'} mr-2"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 5000);
    }
    
    // Add subtle hover effects to form controls
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-blue-100');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-blue-100');
        });
    });
});
</script>
@endsection