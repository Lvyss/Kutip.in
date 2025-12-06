@extends('layouts.user')

@section('title', $pageTitle . ' - Kutip.in')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

{{-- ------------------------------------------------------------- --}}
{{-- START: HEADER SECTION (Type or Category Filter) --}}
{{-- ------------------------------------------------------------- --}}

@if($filterType == 'type')
    <div class="relative overflow-hidden rounded-2xl mb-12 h-64 shadow-xl">
        {{-- KUNCI: BACKGROUND IMAGE DENGAN OVERLAY SEMI-TRANSPARENT --}}
        <div class="absolute inset-0 bg-cover bg-center" 
             style="background-image: url('/storage/type/{{ $filterValue }}.png');">
            {{-- Overlay Gelap Kustom --}}
            <div class="absolute inset-0 bg-black/60"></div> 
        </div>
        
        <div class="relative h-full flex flex-col justify-center px-8 md:px-12">
            <div class="max-w-3xl">
                
                {{-- KUNCI: JUDUL UTAMA (Type Label) --}}
                <h1 class="text-4xl font-bold text-white mb-2">{{ $filterLabel }}</h1>
                
                {{-- KUNCI: DESCRIPTION --}}
                <p class="text-white/80 text-lg mb-4 max-w-2xl">
                    @if($filterValue == 'book')
                    Books are portals to new worlds. Explore ancient history, dive into thrilling adventures, or 
                    unlock the secrest of science and philosophy with every page.
                    @elseif($filterValue == 'movie')
                    Movies capture life's moments in frames of emotion. Experience epic stories, heartfelt dramas, 
                    and cinematic masterpieces that stay with you forever.
                    @elseif($filterValue == 'series')
                    Series unfold stories across seasons, building characters and worlds that feel like home. 
                    Binge-worthy narratives that keep you coming back for more.
                    @elseif($filterValue == 'anime')
                    Anime and manga blend art with storytelling. Enter worlds of fantasy, action, romance, 
                    and adventure through beautifully illustrated panels.
                    @elseif($filterValue == 'figure')
                    Historical and influential figures share wisdom through their words. Learn from leaders, 
                    thinkers, and innovators who shaped our world.
                    @elseif($filterValue == 'game')
                    Games are interactive stories where choices matter. Explore virtual worlds, solve puzzles, 
                    and experience narratives that put you in the driver's seat.
                    @endif
                </p>
                
                <span class="inline-flex items-center px-3 py-1 bg-white/10 backdrop-blur-sm rounded-full text-white text-sm mt-3">
                    <i class="fas fa-quote-left mr-2 text-xs"></i>
                    Total: {{ $quotes->total() }} quotes
                </span>
            </div>
        </div>
    </div>
@else
    @php
        // Palet Warna Kustom untuk Random
        $colorPalette = [
            'bg-[#D67B6A]', 'bg-[#CFA146]', 'bg-[#A37B5C]', 'bg-[#A389C9]', 'bg-[#E6A068]', 
            'bg-[#A39977]', 'bg-[#6F8FAF]', 'bg-[#D67584]', 'bg-indigo-500', 'bg-emerald-600',
        ];
        // Pilih warna acak untuk category header
        $randomColor = $colorPalette[array_rand($colorPalette)];
    @endphp

    <div class="mb-8">
        <a href="{{ route('user.explore') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 mb-3">
            <i class="fas fa-arrow-left mr-2 text-xs"></i> Back to Explore
        </a>
        
        <div class="flex items-center justify-between mb-6">
            <div>
                <div class="flex items-center">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center mr-4 {{ $randomColor }} shadow-lg">
                        <i class="fas fa-tag text-2xl text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $filterLabel }} Quotes</h1>
                        <p class="text-gray-600 mt-1">{{ $quotes->total() }} quotes in this category</p>
                    </div>
                </div>
            </div>
            
            <div class="hidden md:block">
                <a href="{{ route('user.explore') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    <i class="fas fa-compass mr-2"></i> Browse Categories
                </a>
            </div>
        </div>
        
        <div class="bg-gray-50 rounded-xl p-6 mb-6 border border-gray-200">
            <p class="text-gray-700">
                @if($filterValue == 'inspiration')
                Quotes that spark creativity, ignite passion, and motivate you to pursue your dreams. 
                Find the inspiration you need to start something new.
                @elseif($filterValue == 'motivation')
                Powerful words to push you forward when challenges arise. Stay motivated and keep 
                moving toward your goals with these energizing quotes.
                @else
                A collection of thoughtfully curated quotes in the {{ $filterLabel }} category. 
                Discover wisdom, inspiration, and perspectives from various sources.
                @endif
            </p>
        </div>
    </div>
@endif

{{-- ------------------------------------------------------------- --}}
{{-- END: HEADER SECTION --}}
{{-- ------------------------------------------------------------- --}}


{{-- Judul untuk Type Page --}}
@if($filterType == 'type')
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Explore quotes</h2>
@endif

<div id="quotes" class="bg-white rounded-xl shadow-lg p-6 md:p-8">

    {{-- Filter Options untuk Type Page (Disederhanakan) --}}
    @if($filterType == 'type' && !empty($topCategories))
    <div class="flex flex-col md:flex-row md:items-center justify-start mb-6 border-b pb-4">
        <span class="text-md font-semibold text-gray-700 mr-4 mb-3 md:mb-0">Quick Filters:</span>
        <div class="flex flex-wrap gap-2">
            @foreach($topCategories as $cat)
            <a href="{{ route('user.explore.category', $cat->slug) }}" 
                class="inline-flex items-center px-3 py-1.5 rounded-full text-sm bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                <i class="fas fa-tag mr-1.5 text-xs text-gray-400"></i>
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
    </div>
    @endif
    
    @if($quotes->count() > 0)
    {{-- WRAPPER UNTUK MASONRY GRID --}}
    <div class="masonry-grid mb-10">
        @foreach($quotes as $quote)
        <div class="mb-6 break-inside-avoid"> 
            {{-- Card Quote ala Dashboard --}}
            <div class="bg-white p-4 border border-gray-200 rounded-lg transition-all duration-200 hover:shadow-md">
                
                <div class="flex space-x-4">
                    {{-- Source Image/Icon (Dibuat kompatibel dengan logic card sebelumnya) --}}
                    <a href="{{ route('user.source.detail', $quote->source_id) }}" 
                       class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200 hover:bg-gray-200 transition-colors">
                        @if($quote->source->cover_image_url ?? false)
                        <img src="{{ asset($quote->source->cover_image_url) }}" alt="{{ $quote->source->title }}" class="w-full h-full object-cover rounded-full">
                        @else
                        {{-- Menggunakan logic icon dari file explore_filter sebelumnya --}}
                        <i class="text-gray-400 fas fa-{{ 
                            $quote->source->type == 'book' ? 'book' : 
                            ($quote->source->type == 'movie' ? 'film' : 
                            ($quote->source->type == 'series' ? 'tv' :
                            ($quote->source->type == 'manga' ? 'book-open' :
                            ($quote->source->type == 'figure' ? 'user-tie' : 'gamepad')))) 
                        }}"></i>
                        @endif
                    </a>
                    
                    {{-- Content Section --}}
                    <div class="flex-grow min-w-0">
                        
                        {{-- Quote Text --}}
                        <p class="text-sm font-medium text-gray-700 leading-relaxed mb-1.5">
                            "{{ $quote->quote_text }}"
                        </p>
                        
                        {{-- Source/Author --}}
                        <p class="text-xs text-gray-900 font-semibold mb-2">
                            &mdash; {{ $quote->source->title ?? 'Unknown Source' }}
                        </p>
                    </div>
                </div>
                
                {{-- Bottom Section: Tags + Posted By --}}
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        
                        {{-- Tags (Source Type + Category) --}}
                        <div class="flex items-center gap-1 text-xs">
                            <span class="text-gray-500 mr-1">tags:</span>
                            
                            @php
                                $sourceType = strtolower($quote->source->type ?? 'unknown');
                                $typeDisplayNames = [
                                    'book' => 'book',
                                    'movie' => 'film',
                                    'series' => 'series',
                                    'anime' => 'anime',
                                    'figure' => 'person',
                                    'game' => 'game',
                                    'other' => 'media'
                                ];
                                $typeTag = $typeDisplayNames[$sourceType] ?? $sourceType;
                            @endphp
                            
                            {{-- Source Type Tag (Diarahkan ke explore.type) --}}
                            <a href="{{ route('user.explore.type', $sourceType) }}" 
                               class="text-amber-600 hover:text-amber-800 transition-colors">
                                {{ $typeTag }}
                            </a>
                            
                            {{-- Category Tag --}}
                            @if($quote->category)
                                @php
                                    $categorySlug = $quote->category->slug ?? Str::slug($quote->category->name);
                                    $categoryName = strtolower($quote->category->name);
                                @endphp
                                
                                <span class="text-gray-400 ">,</span>
                                {{-- Diarahkan ke explore.category --}}
                                <a href="{{ route('user.explore.category', $categorySlug) }}" 
                                   class="text-amber-600 hover:text-amber-800 transition-colors">
                                    {{ $categoryName }}
                                </a>
                            @endif
                        </div>
                        
                        {{-- Posted By --}}
                        <div class="text-xs text-right">
                            <a href="{{ route('user.profile.show', $quote->posted_by) }}" 
                               class="text-indigo-600 hover:text-indigo-800 hover:underline">
                                by {{ $quote->postedBy->username ?? 'Guest' }}
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    @if($quotes->hasPages())
    <div class="mt-10">
        {{ $quotes->onEachSide(1)->links() }}
    </div>
    @endif
    
    @else
    <div class="bg-white rounded-2xl p-12 text-center border border-gray-200">
        <div class="max-w-md mx-auto">
            <div class="text-6xl text-gray-200 mb-6">
                @if($filterType == 'type')
                <i class="fas fa-film"></i>
                @else
                <i class="fas fa-tag"></i>
                @endif
            </div>
            <h3 class="text-2xl font-medium text-gray-700 mb-3">No quotes yet</h3>
            <p class="text-gray-500 mb-8">
                @if($filterType == 'type')
                No quotes available from {{ strtolower($filterLabel) }} yet. Be the first to add one!
                @else
                No quotes available in {{ $filterLabel }} category yet. Start the collection!
                @endif
            </p>
            <div class="space-x-4">
                <a href="{{ route('user.explore') }}" 
                    class="inline-flex items-center px-5 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Explore
                </a>
                <a href="{{ route('user.submit') }}" 
                    class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors font-medium">
                    <i class="fas fa-plus-circle mr-2"></i> Submit First Quote
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
</div>

@push('scripts')
<style>
    /* Masonry Grid Styling */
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