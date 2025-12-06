@extends('layouts.user')

@section('title', 'Welcome to Kutipin')

@section('content')
    {{-- INCLUDE AUTH MODAL COMPONENT --}}

    <header class="bg-white shadow-sm pt-6 pb-4 mb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- SEARCH BAR --}}
            <form class="flex flex-col md:flex-row space-y-3 md:space-y-0 md:space-x-4 items-stretch">
                
                {{-- Input Search --}}
                <div class="flex-grow relative">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" 
                           placeholder="Find quotes by keyword, source..." 
                           class="w-full pl-12 pr-4 py-3 border-2 bg-white border-gray-200 rounded-lg text-base focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                </div>

                {{-- Filter Sources --}}
                <div class="relative w-full md:w-48 flex-shrink-0">
                    <select class="appearance-none w-full py-3 pl-4 pr-10 border-2 bg-white border-gray-200 rounded-lg text-sm text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer">
                        <option value="">All Sources</option>
                        <option value="figure">Figure / Person</option>
                        <option value="book">Book</option>
                        <option value="movie">Movie</option>
                        <option value="series">Series</option>
                        <option value="manga">Anime/Manga</option>
                        <option value="game">Game</option>
                        <option value="other">Other</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                </div>
                
                {{-- Filter Categories --}}
                <div class="relative w-full md:w-48 flex-shrink-0">
                    <select class="appearance-none w-full py-3 pl-4 pr-10 border-2 bg-white border-gray-200 rounded-lg text-sm text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                </div>

                {{-- Search Button --}}
                <button type="button" 
                        onclick="showAuthModal('login')"
                        class="w-full md:w-auto flex items-center justify-center px-6 py-3 bg-[#E8E5DF] text-gray-800 font-semibold rounded-lg hover:bg-[#D5D2CC] transition-colors flex-shrink-0">
                    <i class="fas fa-search mr-2"></i> Search
                </button>
                
            </form>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    Featured Quotes
                </h2>
                <p class="text-gray-600 mt-1">
                    {{ $quotes->count() }} quotes available • <span class="text-[#a2916d]">Login to see more</span>
                </p>
            </div>
            
            <button onclick="showAuthModal('register')" 
                    class="text-sm text-[#a2916d] hover:text-[#5f533a] flex items-center">
                <i class="fas fa-plus mr-1"></i> Add Quote
            </button>
        </div>

        @if($quotes->count() > 0)
        {{-- MASONRY GRID --}}
        <div class="masonry-grid mb-10">
            @foreach($quotes as $quote)
            <div class="mb-6 break-inside-avoid"> 
                <div class="bg-white p-4 border border-gray-200 rounded-lg transition-all duration-200 hover:shadow-md">
                    
                    <div class="flex space-x-4">
                        {{-- Source Image --}}
                        <div class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200">
                            @if($quote->source->cover_image_url ?? false)
                            <img src="{{ asset($quote->source->cover_image_url) }}" 
                                 alt="{{ $quote->source->title }}" 
                                 class="w-full h-full object-cover rounded-full">
                            @else
                            <i class="fas fa-{{ $quote->source->type == 'book' ? 'book' : 
                                                 ($quote->source->type == 'movie' ? 'film' : 
                                                 ($quote->source->type == 'figure' ? 'user-circle' : 'quote-right')) }} 
                              text-gray-400"></i>
                            @endif
                        </div>
                        
                        {{-- Content --}}
                        <div class="flex-grow min-w-0">
                            <p class="text-sm font-medium text-gray-700 leading-relaxed mb-1.5">
                                "{{ Str::limit($quote->quote_text, 150) }}"
                            </p>
                            <p class="text-xs text-gray-900 font-semibold mb-2">
                                &mdash; {{ $quote->source->title ?? 'Unknown Source' }}
                            </p>
                        </div>
                    </div>
                    
                    {{-- Bottom Section --}}
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            
                            {{-- Tags --}}
                            <div class="flex items-center gap-1 text-xs">
                                <span class="text-gray-500 mr-1">tags:</span>
                                
                                @php
                                    $sourceType = strtolower($quote->source->type ?? 'unknown');
                                    $typeDisplayNames = [
                                        'book' => 'book',
                                        'movie' => 'film',
                                        'series' => 'series',
                                        'manga' => 'anime',
                                        'figure' => 'person',
                                        'game' => 'game',
                                        'other' => 'media'
                                    ];
                                    $typeTag = $typeDisplayNames[$sourceType] ?? $sourceType;
                                @endphp
                                
                                {{-- Source Type --}}
                                <span class="text-amber-600 cursor-pointer hover:text-amber-800"
                                      onclick="showAuthModal('login')">
                                    {{ $typeTag }}
                                </span>
                                
                                {{-- Category --}}
                                @if($quote->category)
                                    <span class="text-gray-400">,</span>
                                    <span class="text-amber-600 cursor-pointer hover:text-amber-800"
                                          onclick="showAuthModal('login')">
                                        {{ strtolower($quote->category->name) }}
                                    </span>
                                @endif
                            </div>
                            
                            {{-- Posted By --}}
                            <div class="text-xs text-right">
                                <span class="text-[#a2916d] cursor-pointer hover:text-[#5f533a] hover:underline"
                                      onclick="showAuthModal('login')">
                                    by {{ $quote->postedBy->username ?? 'Guest' }}
                                </span>
                            </div>
                            
                        </div>
                    </div>
                    
                    {{-- Action Buttons (Overlay for guest) --}}
                    <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                        <div class="flex space-x-3">
                            <button onclick="showAuthModal('login')"
                                    class="flex items-center text-xs text-gray-500 hover:text-[#a2916d] transition-colors">
                                <i class="far fa-heart mr-1"></i> Like
                            </button>
                            <button onclick="showAuthModal('login')"
                                    class="flex items-center text-xs text-gray-500 hover:text-[#a2916d] transition-colors">
                                <i class="far fa-bookmark mr-1"></i> Save
                            </button>
                        </div>
                        <button onclick="showAuthModal('login')"
                                class="text-xs text-gray-500 hover:text-[#a2916d] transition-colors">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        @if($quotes->hasPages())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-10">
            <div class="flex justify-center">
                {{ $quotes->onEachSide(1)->links('vendor.pagination.tailwind') }}
            </div>
        </div>
        @endif

        @else
        {{-- EMPTY STATE --}}
        <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-24 h-24 rounded-full bg-gradient-to-r from-indigo-100 to-purple-100 flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-feather text-indigo-500 text-3xl"></i>
            </div>
            
            <h3 class="text-2xl font-bold text-gray-800 mb-3">The Garden is Quiet</h3>
            <p class="text-gray-600 max-w-md mx-auto mb-8">
                No whispers of wisdom yet. Be the first to plant a seed of inspiration in this garden.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="showAuthModal('login')"
                        class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    <i class="fas fa-sign-in-alt mr-2"></i> Login to Browse
                </button>
                <button onclick="showAuthModal('register')"
                        class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-lg font-semibold hover:shadow-lg transition-all transform hover:-translate-y-1">
                    <i class="fas fa-seedling mr-2"></i> Plant Your First Quote
                </button>
            </div>
        </div>
        @endif
        
        {{-- CTA SECTION --}}
        <div class="mt-16 mb-10 text-center">
            <div class="bg-gradient-to-r from-[#E8E5DF] to-[#FAF8F6] rounded-2xl p-8 border border-gray-200">
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Ready to join our community?</h3>
                <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
                    Login to save your favorite quotes, submit your own content, and connect with other quote lovers.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button onclick="showAuthModal('login')"
                            class="px-8 py-3 bg-[#a2916d] text-white font-semibold rounded-lg hover:bg-[#8a7955] transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login Now
                    </button>
                    <button onclick="showAuthModal('register')"
                            class="px-8 py-3 border-2 border-[#a2916d] text-[#a2916d] font-semibold rounded-lg hover:bg-[#a2916d] hover:text-white transition-colors">
                        <i class="fas fa-user-plus mr-2"></i> Create Account
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Intercept semua link yang memerlukan login
        document.addEventListener('DOMContentLoaded', function() {
            // Daftar class/id yang akan trigger modal login
            const selectors = [
                'a[href*="user."]',
                'a[href*="dashboard"]',
                'a[href*="profile"]',
                'a[href*="submit"]',
                'a[href*="explore"]',
                'a[href*="source.detail"]',
                'a[href*="quote.edit"]',
                'a[href*="logout"]',
                'button[onclick*="submit"]',
                '.login-required'
            ];
            
            // Loop semua selector
            selectors.forEach(selector => {
                document.querySelectorAll(selector).forEach(element => {
                    element.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        // Show auth modal
                        if (window.showAuthModal) {
                            showAuthModal('login');
                        }
                    });
                });
            });
            
            // Form search juga trigger modal
            const searchForm = document.querySelector('form');
            if (searchForm) {
                searchForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    showAuthModal('login');
                });
            }
            
            // Filter select juga trigger modal
            document.querySelectorAll('select').forEach(select => {
                select.addEventListener('change', function(e) {
                    e.preventDefault();
                    showAuthModal('login');
                });
            });
            
        });
    </script>
    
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
    
    /* Style untuk form search */
    select:focus {
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    
    /* Search active indicator */
    body.search-active #mainSearchInput {
        border-color: #8b5cf6;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .masonry-grid {
            column-gap: 1rem;
        }
    }
</style>
    @endpush
@endsection