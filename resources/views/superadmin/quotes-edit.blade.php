{{-- resources/views/admin/edit-quote.blade.php --}}
@php
    $layout = auth()->user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin';
    $routePrefix = auth()->user()->isSuperAdmin() ? 'superadmin' : 'admin';
@endphp

@extends($layout)

@section('title', 'Edit Quote')
@section('subtitle', 'Update quote details')

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header with breadcrumb -->
        <div class="mb-6">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <a href="{{ route($routePrefix . '.dashboard') }}" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </li>
                    <li>
                        <a href="{{ route($routePrefix . '.quotes') }}" class="text-gray-400 hover:text-gray-500">
                            Quotes
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </li>
                    <li class="text-gray-600 font-medium">
                        Edit #{{ $quote->id }}
                    </li>
                </ol>
            </nav>
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Edit Quote</h1>
                    <p class="text-gray-600 mt-1">Created by {{ $quote->postedBy->username ?? 'Unknown' }} • {{ $quote->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 rounded-full text-xs font-medium 
                        @if($quote->status == 'approved') bg-green-100 text-green-800
                        @elseif($quote->status == 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($quote->status) }}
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
                        <form action="{{ route($routePrefix . '.quotes.update', $quote->id) }}" method="POST" id="editQuoteForm">
                            @csrf
                            @method('PUT')
                            
                            <!-- Quote Text -->
                            <div class="mb-6">
                                <label for="quote_text" class="block text-sm font-medium text-gray-700 mb-2">
                                    Quote Text *
                                </label>
                                <div class="relative">
                                    <textarea 
                                        id="quote_text"
                                        name="quote_text" 
                                        rows="5"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out resize-none"
                                        placeholder="Enter quote text..."
                                        required
                                        data-autosize>{{ old('quote_text', $quote->quote_text) }}</textarea>
                                    <div class="absolute bottom-2 right-2 text-xs text-gray-400">
                                        <span id="charCount">{{ strlen(old('quote_text', $quote->quote_text)) }}</span>/500
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Source Selection -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Source
                                </label>
                                <div class="relative">
                                    <select 
                                        name="source_id" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none bg-white cursor-pointer"
                                    >
                                        <option value="">Select source</option>
                                        @foreach($sources as $source)
                                        <option value="{{ $source->id }}" 
                                            {{ old('source_id', $quote->source_id) == $source->id ? 'selected' : '' }}
                                            data-type="{{ $source->type }}">
                                            {{ $source->title }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                                @if($quote->source)
                                <div class="mt-2 text-sm text-gray-500">
                                    Current: <span class="font-medium">{{ $quote->source->title }}</span>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Category Selection -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Category
                                </label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                    @foreach($categories as $category)
                                    <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition duration-150 ease-in-out">
                                        <input 
                                            type="radio" 
                                            name="category_id" 
                                            value="{{ $category->id }}"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500"
                                            {{ old('category_id', $quote->category_id) == $category->id ? 'checked' : '' }}
                                        >
                                        <span class="ml-3 text-sm text-gray-700">{{ $category->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @if($quote->category)
                                <div class="mt-2 text-sm text-gray-500">
                                    Current: <span class="font-medium">{{ $quote->category->name }}</span>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Status Selection -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Status
                                </label>
                                <div class="grid grid-cols-3 gap-3">
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out 
                                        {{ $quote->status == 'approved' ? 'border-green-300 bg-green-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="approved"
                                            class="sr-only"
                                            {{ old('status', $quote->status) == 'approved' ? 'checked' : '' }}
                                        >
                                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mb-2">
                                            <i class="fas fa-check text-green-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">Approved</span>
                                    </label>
                                    
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out
                                        {{ $quote->status == 'pending' ? 'border-yellow-300 bg-yellow-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="pending"
                                            class="sr-only"
                                            {{ old('status', $quote->status) == 'pending' ? 'checked' : '' }}
                                        >
                                        <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center mb-2">
                                            <i class="fas fa-clock text-yellow-600"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">Pending</span>
                                    </label>
                                    
                                    <label class="relative flex flex-col items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition duration-150 ease-in-out
                                        {{ $quote->status == 'rejected' ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                                        <input 
                                            type="radio" 
                                            name="status" 
                                            value="rejected"
                                            class="sr-only"
                                            {{ old('status', $quote->status) == 'rejected' ? 'checked' : '' }}
                                        >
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
                                    href="{{ route($routePrefix . '.quotes') }}" 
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
                                <div class="text-gray-500 mb-1">Current Status</div>
                                <div class="font-medium">{{ ucfirst($quote->status) }}</div>
                            </div>
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Author</div>
                                <div class="font-medium">{{ $quote->postedBy->username ?? 'Unknown' }}</div>
                            </div>
                            <div class="text-sm">
                                <div class="text-gray-500 mb-1">Created</div>
                                <div class="font-medium">{{ $quote->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                

            </div>
        </div>
    </div>
</div>

<style>
    /* Custom styles for better UX */
    textarea[data-autosize] {
        min-height: 120px;
        transition: height 0.2s ease;
    }
    
    input[type="radio"]:checked + div {
        border-color: currentColor;
    }
    
    select option:disabled {
        color: #9ca3af;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-resize textarea
    const textarea = document.querySelector('textarea[data-autosize]');
    if (textarea) {
        function autoResize() {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }
        
        autoResize();
        textarea.addEventListener('input', autoResize);
        
        // Character counter
        const charCount = document.getElementById('charCount');
        if (charCount) {
            textarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });
        }
    }
    
    // Form validation
    const form = document.getElementById('editQuoteForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const quoteText = textarea.value.trim();
            
            if (!quoteText) {
                e.preventDefault();
                showNotification('Quote text is required', 'error');
                textarea.focus();
                return false;
            }
            
            if (quoteText.length > 500) {
                e.preventDefault();
                showNotification('Quote text must be less than 500 characters', 'error');
                textarea.focus();
                return false;
            }
            
            return true;
        });
    }
    
    // Delete confirmation
    window.confirmDelete = function() {
        return confirm('Are you sure you want to delete this quote?\n\nThis action cannot be undone.');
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