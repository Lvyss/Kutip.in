@extends('layouts.user')

@section('title', 'Home - Kutipin')

@section('content')
    <header class="bg-white shadow-sm pt-6 pb-4 mb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- FORM --}}
            <form action="{{ route('user.dashboard') }}" method="GET"
                class="flex flex-col md:flex-row space-y-3 md:space-y-0 md:space-x-4 items-stretch">

                {{-- 1. Input Search --}}
                <div class="flex-grow relative">
                    <i class="fas fa-search absolute left-4 top-1/2 text-sm transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" id="mainSearchInput" placeholder="Find quotes by keyword, source..."
                        class="w-full pl-12 pr-4 py-2 border-[1px] bg-[#FAF8F6] border-[#35302d]/15 rounded-lg text-sm focus:ring-[#a2916d] focus:border-[#a2916d] transition-all"
                        value="{{ request('search') }}">
                </div>

                {{-- 2. Filter Dropdown (All Sources) --}}
                <div class="relative w-full md:w-48 flex-shrink-0">
                    <select name="type" class="appearance-none w-full py-2 pl-4 pr-10 border-[1px] bg-[#FAF8F6] border-[#35302d]/15 rounded-lg text-sm text-[#676462] focus:ring-[#a2916d] focus:border-[#a2916d] cursor-pointer">
                        <option value="">All Sources</option>
                        <option value="book" {{ request('type') == 'book' ? 'selected' : '' }}>Book</option>
                        <option value="movie" {{ request('type') == 'movie' ? 'selected' : '' }}>Movie</option>
                        <option value="series" {{ request('type') == 'series' ? 'selected' : '' }}>Series</option>
                        <option value="anime" {{ request('type') == 'anime' ? 'selected' : '' }}>Anime/Manga</option>
                        <option value="figure" {{ request('type') == 'figure' ? 'selected' : '' }}>Figure / Person</option>
                        <option value="game" {{ request('type') == 'game' ? 'selected' : '' }}>Game</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                </div>

                {{-- 3. Filter Dropdown (All Categories) --}}
                <div class="relative w-full md:w-48 flex-shrink-0">
                    <select name="category" class="appearance-none w-full py-2 pl-4 pr-10 border-[1px] bg-[#FAF8F6] border-[#35302d]/15 rounded-lg text-sm text-[#676462] focus:ring-[#a2916d] focus:border-[#a2916d] cursor-pointer">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                </div>

                {{-- 4. Tombol Search --}}
                <button type="submit"
                    class="w-full md:w-auto flex items-center text-sm justify-center px-6 py-2 bg-[#EBE5DA] text-[#676462] rounded-lg hover:bg-[#D5D2CC] transition-colors flex-shrink-0">
                    <i class="fas fa-search mr-2 text-sm"></i> Search
                </button>

                {{-- 5. Tombol Reset --}}
                @if (request('search') || request('type') || request('category'))
                    <a href="{{ route('user.dashboard') }}"
                        class="w-full md:w-auto flex items-center justify-center text-sm px-6 py-2 border-[1px] bg-[#FAF8F6] border-[#35302d]/15 text-[#676462] rounded-lg hover:bg-gray-50 transition-colors flex-shrink-0">
                        <i class="fas fa-redo-alt mr-2 text-sm"></i> Reset
                    </a>
                @endif
            </form>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header berdasarkan search --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    @if (request('search') || request('type') || request('category'))
                        Search Results
                        @if (request('search'))
                            for "{{ request('search') }}"
                        @endif
                    @else
                        Quotes of the Day
                    @endif
                </h2>

                @if (request('search') || request('type') || request('category'))
                    <p class="text-gray-600 mt-1">
                        {{ $quotes->total() }} results found
                        @if (request('type')) <!-- PERBAIKI: source_type jadi type -->
                            • Source: {{ ucfirst(request('type')) }}
                        @endif
                        @if (request('category'))
                            • Category:
                            {{ $categories->where('slug', request('category'))->first()->name ?? ucfirst(request('category')) }}
                        @endif
                    </p>
                @endif
            </div>

            @if (request('search') || request('type') || request('category')) <!-- PERBAIKI: source_type jadi type -->
                <a href="{{ route('user.dashboard') }}"
                    class="text-sm text-gray-600 hover:text-gray-900 flex items-center">
                    <i class="fas fa-times mr-1"></i> Clear All
                </a>
            @endif
        </div>

        @if ($quotes->count() > 0)
            {{-- WRAPPER UNTUK MASONRY GRID --}}
            <div class="masonry-grid mb-10">
                @foreach ($quotes as $quote)
                    <div class="mb-3 break-inside-avoid">
                        <div class="bg-white p-4 border border-gray-200 rounded-lg transition-all duration-200 hover:shadow-md">
                            <div class="flex space-x-4">
                                {{-- Source Image --}}
                                <a href="{{ route('user.source.detail', $quote->source_id) }}"
                                    class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200 hover:bg-gray-200 transition-colors">
                                    @if ($quote->source->cover_image_url ?? false)
                                        <img src="{{ asset($quote->source->cover_image_url) }}"
                                            alt="{{ $quote->source->title }}"
                                            class="w-full h-full object-cover rounded-full">
                                    @else
                                        <i class="fas fa-{{ $quote->source->type == 'book' ? 'book' : ($quote->source->type == 'movie' ? 'film' : ($quote->source->type == 'figure' ? 'user-circle' : 'quote-right')) }} text-gray-400"></i>
                                    @endif
                                </a>

                                {{-- Content Section --}}
                                <div class="flex-grow min-w-0">
                                    {{-- Quote Text --}}
                                    <p class="text-sm quote-text font-medium text-gray-700 leading-relaxed mb-1.5">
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
                                    {{-- Tags --}}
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
                                                'other' => 'media',
                                            ];
                                            $typeTag = $typeDisplayNames[$sourceType] ?? $sourceType;
                                        @endphp

                                        {{-- Source Type Tag --}}
                                        <a href="{{ route('user.dashboard', ['type' => $sourceType]) }}" 
                                            class="text-[#B48740] cursor-pointer hover:text-amber-800">
                                            {{ $typeTag }}
                                        </a>

                                        {{-- Category Tag --}}
                                        @if ($quote->category)
                                            @php
                                                $categorySlug = $quote->category->slug ?? Str::slug($quote->category->name);
                                                $categoryName = strtolower($quote->category->name);
                                            @endphp

                                            <span class="text-gray-400">,</span>
                                            <a href="{{ route('user.dashboard', ['category' => $categorySlug]) }}"
                                                class="text-[#B48740] cursor-pointer hover:text-amber-800">
                                                {{ $categoryName }}
                                            </a>
                                        @endif
                                    </div>

                                    {{-- Posted By --}}
                                    <div class="text-xs text-right">
                                        <a href="{{ route('user.profile.show', $quote->posted_by) }}"
                                            class="text-[#a2916d] hover:text-[#5f533a] hover:underline">
                                            by {{ $quote->postedBy->username ?? 'Guest' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($quotes->hasPages())
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-10">
                    <div class="flex justify-center">
                        {{ $quotes->onEachSide(1)->links('vendor.pagination.tailwind') }}
                    </div>
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-24 h-24 rounded-full bg-gradient-to-r from-indigo-100 to-purple-100 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-feather text-[#a2916d] text-3xl"></i>
                </div>

                @if (request('search') || request('type') || request('category')) <!-- PERBAIKI: source_type jadi type -->
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">No Results Found</h3>
                    <p class="text-gray-600 max-w-md mx-auto mb-8">
                        @if (request('search'))
                            No quotes found for "{{ request('search') }}".
                        @endif
                        @if (request('type')) <!-- PERBAIKI: source_type jadi type -->
                            No {{ request('type') }} sources found.
                        @endif
                        @if (request('category'))
                            No {{ $categories->where('slug', request('category'))->first()->name ?? request('category') }}
                            quotes found.
                        @endif
                        Try different keywords or browse all quotes.
                    </p>
                @else
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">The Garden is Quiet</h3>
                    <p class="text-gray-600 max-w-md mx-auto mb-8">
                        No whispers of wisdom yet. Be the first to plant a seed of inspiration in this garden.
                    </p>
                @endif

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('user.dashboard') }}"
                        class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                        <i class="fas fa-redo-alt mr-2"></i>Reset Filters
                    </a>
                    <a href="{{ route('user.submit') }}"
                        class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-[#a2916d] to-purple-500 text-white rounded-lg font-semibold hover:shadow-lg transition-all transform hover:-translate-y-1">
                        <i class="fas fa-seedling mr-2"></i>Plant Your First Quote
                    </a>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            // HAPUS AUTO-SUBMIT atau UPDATE SELECTOR
            document.addEventListener('DOMContentLoaded', function() {
                // OPTION 1: HAPUS SEMUA AUTO-SUBMIT (REKOMENDASI)
                // Biarkan user click tombol Search manual
                
                // OPTION 2: Jika mau tetap auto-submit, perbaiki selector
                // const sourceTypeSelect = document.querySelector('select[name="type"]'); // selector yang benar
                // const categorySelect = document.querySelector('select[name="category"]');
                // const searchForm = document.querySelector('form');
                
                // if (sourceTypeSelect && searchForm) {
                //     sourceTypeSelect.addEventListener('change', function() {
                //         searchForm.submit();
                //     });
                // }
                
                // if (categorySelect && searchForm) {
                //     categorySelect.addEventListener('change', function() {
                //         searchForm.submit();
                //     });
                // }
                
                // Highlight active filters
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('search') || urlParams.has('type') || urlParams.has('category')) {
                    document.body.classList.add('search-active');
                }
            });
        </script>

        <style>
            /* Masonry Grid Styling */
            .masonry-grid {
                column-gap: 0.7rem;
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