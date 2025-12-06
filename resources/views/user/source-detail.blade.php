@extends('layouts.user')

@section('title', $source->title . ' - Kutipin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

{{-- --- HERO SECTION (HEADER) --- --}}
<div class="mb-12 bg-white p-0 md:p-6 rounded-xl">
    <div class="flex flex-col md:flex-row items-start gap-8">
        
        {{-- Left Column: Image and Stats --}}
        <div class="w-full md:w-1/4 flex flex-col items-start space-y-4">
            
            {{-- Cover Image/Placeholder --}}
            <div class="w-full md:w-auto md:max-w-xs max-w-sm mx-auto rounded-lg overflow-hidden border border-gray-200 shadow-md">
                @if($source->cover_image_url)
                {{-- Cropped image to 3:4 aspect ratio for classic book/figure look --}}
                <img src="{{ asset($source->cover_image_url) }}" 
                     alt="{{ $source->title }}"
                     class="w-full object-cover aspect-[3/4]"> 
                @else
                <div class="w-full h-64 bg-gray-100 flex items-center justify-center aspect-[3/4]">
                    <div class="text-center p-4">
                        @php
                            $iconClass = match($source->type) {
                                'book' => 'fa-book',
                                'movie' => 'fa-film',
                                'series' => 'fa-tv',
                                'manga' => 'fa-glasses',
                                'figure' => 'fa-user',
                                'game' => 'fa-gamepad',
                                default => 'fa-book-open',
                            };
                        @endphp
                        <i class="fas {{ $iconClass }} text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500 text-sm capitalize">No Cover</p>
                    </div>
                </div>
                @endif
            </div>

            {{-- Quick Stats REVISI: Label diganti --}}
            <div class="w-full text-sm text-gray-700 space-y-2 mt-4 border-t border-gray-200 pt-4">
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-600">Number of Quotes:</span>
                    <span class="font-bold text-[#a2916d]">{{ $source->quotes->count() }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-600">Unique Users:</span>
                    <span class="font-bold text-[#a2916d]">
                        @php
                            $uniqueAuthors = $source->quotes->pluck('posted_by')->unique()->count();
                        @endphp
                        {{ $uniqueAuthors }}
                    </span>
                </div>
            </div>
            
        </div>
        
        {{-- Right Column: Title, Metadata, Description & CTA --}}
        <div class="md:w-3/4 w-full">
            
            {{-- Title & Type --}}
            <h1 class="text-4xl font-serif font-bold text-gray-900 mb-1 tracking-tight">{{ $source->title }}</h1>
            
            @php
                $typeClass = match($source->type) {
                    'book' => 'text-blue-600',
                    'movie' => 'text-purple-600',
                    'series' => 'text-indigo-600',
                    'manga' => 'text-pink-600',
                    'figure' => 'text-green-600',
                    'game' => 'text-amber-600',
                    default => 'text-gray-600',
                };
            @endphp
            <div class="text-base text-gray-600 mb-4 flex items-center">
                <span class="font-medium">Source Type:</span> 
                <span class="font-semibold ml-2 {{ $typeClass }}">{{ ucfirst($source->type) }}</span>
            </div>
            
            {{-- Added By & Since --}}
            <div class="text-sm text-gray-700 space-y-2 mb-8">
                <div class="flex">
                    <span class="w-32 font-medium text-gray-600">Planted Since:</span>
                    <span class="text-gray-800">{{ $source->created_at->format('d M Y') }}</span>
                </div>
            </div>
            
            {{-- CTA: Add Echo (Primary Action) - Warna custom --}}
            <div class="mb-8">
                <a href="{{ route('user.submit') }}?source_id={{ $source->id }}" 
                   class="inline-flex items-center px-6 py-3 bg-[#534d40] text-white font-bold rounded-lg hover:bg-[#ab9364] transition-colors shadow-lg hover:shadow-xl">
                    <i class="fas fa-plus-circle mr-3"></i>
                    Add Echo from This Source
                </a>
            </div>
            
            {{-- Description with Show More/Less --}}
            @if($source->description)
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-4">The Story / Synopsis</h3>
                
                {{-- Container for description text --}}
                <div id="description-text" class="text-gray-700 leading-relaxed text-base overflow-hidden relative" style="max-height: 120px;">
                    <p>{{ $source->description }}</p>
                    {{-- Gradient overlay for hidden text (optional, but nice touch) --}}
                    <div id="description-fade" class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-white to-transparent"></div>
                </div>
                
                {{-- Toggle Button --}}
                <button id="description-toggle" 
                        class="mt-2 text-sm font-semibold text-[#a2916d] hover:text-[#836e42] transition-colors">
                    Show More <i class="fas fa-chevron-down ml-1 text-xs"></i>
                </button>
            </div>
            @endif
            
        </div>
    </div>
</div>



@push('scripts')
<script>
    // --- Deskripsi Show More/Show Less Logic ---
    document.addEventListener('DOMContentLoaded', function() {
        const descriptionText = document.getElementById('description-text');
        const descriptionToggle = document.getElementById('description-toggle');
        const descriptionFade = document.getElementById('description-fade');
        const initialMaxHeight = 120; // Must match style="max-height: 120px;"

        if (descriptionText && descriptionToggle) {
            // Check if content is actually taller than the initial max-height
            const isOverflowing = descriptionText.scrollHeight > initialMaxHeight;

            if (isOverflowing) {
                // Initialize state
                let isExpanded = false;

                descriptionText.style.transition = 'max-height 0.3s ease-in-out';

                descriptionToggle.addEventListener('click', function() {
                    if (isExpanded) {
                        // Collapse
                        descriptionText.style.maxHeight = initialMaxHeight + 'px';
                        descriptionToggle.innerHTML = 'Show More <i class="fas fa-chevron-down ml-1 text-xs"></i>';
                        descriptionFade.classList.remove('hidden');
                    } else {
                        // Expand
                        descriptionText.style.maxHeight = descriptionText.scrollHeight + 'px'; // Expand to full height
                        descriptionToggle.innerHTML = 'Show Less <i class="fas fa-chevron-up ml-1 text-xs"></i>';
                        descriptionFade.classList.add('hidden');
                    }
                    isExpanded = !isExpanded;
                });
            } else {
                // If content is short, hide the toggle button and the fade overlay
                descriptionToggle.classList.add('hidden');
                if (descriptionFade) {
                    descriptionFade.classList.add('hidden');
                }
                descriptionText.style.maxHeight = 'none'; // Ensure all is visible
            }
        }
    });

    // --- Copy To Clipboard Logic ---
    function copyToClipboard(text) {
        const cleanText = text.replace(/\\'/g, "'"); 
        
        navigator.clipboard.writeText(cleanText).then(() => {
            // Create floating notification
            const notification = document.createElement('div');
            notification.className = 'fixed top-6 right-6 bg-indigo-600 text-white px-6 py-3 rounded-lg shadow-xl z-50 transition-all duration-300 ease-out transform translate-x-full opacity-0';
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-copy mr-3 text-lg"></i>
                    <div>
                        <div class="font-medium">Wisdom captured!</div>
                        <div class="text-sm opacity-90">Quote copied to clipboard</div>
                    </div>
                </div>
            `;
            document.body.appendChild(notification);
            
            // Animation In
            setTimeout(() => {
                notification.classList.remove('translate-x-full', 'opacity-0');
                notification.classList.add('translate-x-0', 'opacity-100');
            }, 50);

            // Animation Out
            setTimeout(() => {
                notification.classList.remove('translate-x-0', 'opacity-100');
                notification.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => notification.remove(), 400);
            }, 3000);
        });
    }
</script>
<style>
/* Utility for line clamping */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Masonry Grid Styling (re-added for Echoes section) */
.masonry-grid {
    column-gap: 1.5rem;
    columns: 1;
}

@media (min-width: 768px) {
    .masonry-grid {
        columns: 2;
    }
}

@media (min-width: 1024px) {
    .masonry-grid {
        columns: 3;
    }
}

.break-inside-avoid {
    break-inside: avoid;
}

.masonry-grid > div:last-child {
    margin-bottom: 0 !important; 
}
</style>
@endpush
@endsection