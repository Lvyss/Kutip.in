@extends('layouts.user')

@section('title', $user->username . ' - Kutipin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    
    {{-- PROFILE HEADER (Previous Style) --}}
    <div class="bg-[#f7f1e8] rounded-2xl shadow-md border border-gray-300 mb-10 p-8">
        <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-10">
            
            {{-- Avatar/Profile Image --}}
            <div class="flex-shrink-0 relative">
                @if($user->avatar_url)
                    <img src="{{ asset($user->avatar_url) }}" 
                         alt="{{ $user->username }}" 
                         class="w-32 h-32 rounded-full object-cover shadow-lg border-4 border-[#efebe3] ring-2 ring-[#a2916d]">
                @else
                    <div class="w-32 h-32 rounded-full bg-gradient-to-br from-[#f9f8f5] to-gray-200 flex items-center justify-center border-4 border-[#efebe3] shadow-lg ring-2 ring-[#a2916d]/30">
                        <span class="text-4xl font-extrabold text-[#a2916d]">{{ substr($user->username, 0, 1) }}</span>
                    </div>
                @endif
                
                {{-- Online Status --}}
                @if($user->last_seen && $user->last_seen > now()->subMinutes(5))
                <div class="absolute bottom-3 right-3 w-5 h-5 bg-green-500 rounded-full border-3 border-white shadow-lg"></div>
                @endif
            </div>
            
            {{-- Info and Stats --}}
            <div class="flex-1 flex flex-col items-center md:items-start text-center md:text-left">
                
                {{-- Username and Badge --}}
                <div class="flex flex-col md:flex-row md:items-center md:space-x-4 mb-2">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $user->username }}</h1>
                    @if($user->id === auth()->id())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#a2916d]/10 text-[#a2916d] mt-2 md:mt-0">
                        <i class="fas fa-user-circle mr-1.5"></i> Your Profile
                    </span>
                    @endif
                </div>
                
                <p class="text-gray-500 text-md mb-3">{{ $user->email }}</p>
                
                {{-- Stats --}}
                <div class="flex space-x-6 mt-4 pt-3 border-t border-gray-100">
                    
                    {{-- Total Quotes --}}
                    <div class="flex flex-col items-center md:items-start">
                        <span class="text-xl font-extrabold text-gray-700">{{ $quotes->total() }}</span>
                        <span class="text-sm font-medium text-gray-500">Quotes</span>
                    </div>
                    
                    
                    {{-- Joined Date --}}
                    <div class="flex flex-col items-center md:items-start">
                        <span class="text-xl font-extrabold text-gray-700">{{ $user->created_at->format('M Y') }}</span>
                        <span class="text-sm font-medium text-gray-500">Joined</span>
                    </div>
                </div>
                
                {{-- Primary Action Buttons --}}
                <div class="flex flex-wrap gap-3 mt-6">
                    @if($user->id === auth()->id())
                    <a href="{{ route('user.profile.edit') }}" 
                        class="inline-flex items-center px-6 py-2 bg-[#a2916d] text-white rounded-lg font-semibold shadow-md hover:bg-[#8c7c5b] transition duration-200 ease-in-out">
                        <i class="fas fa-edit mr-2"></i>Edit Profile
                    </a>
                    <a href="{{ route('user.submit') }}" 
                        class="inline-flex items-center px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-150 ease-in-out">
                        <i class="fas fa-plus mr-2"></i>Submit Quote
                    </a>
                    @else

                    @endif
                </div>
                
            </div>
        </div>
        
        {{-- Bio and Additional Info --}}
        <div class="mt-8 pt-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Bio</h3>
            @if($user->bio)
            <p class="text-gray-700 max-w-4xl leading-relaxed mb-4">{{ $user->bio }}</p>
            @else
            <p class="text-gray-500 italic mb-4">
                @if($user->id === auth()->id())
                You haven't filled in your bio yet. <a href="{{ route('user.profile.edit') }}" class="text-[#a2916d] hover:text-[#8c7c5b] font-medium">Add it now!</a>
                @else
                {{ $user->username }} has not filled in their bio yet.
                @endif
            </p>
            @endif
            
            {{-- Detail Info --}}
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-gray-600 text-sm">
                @if($user->location)
                <div class="flex items-center">
                    <i class="fas fa-map-marker-alt mr-2 text-[#a2916d]"></i>
                    <span>{{ $user->location }}</span>
                </div>
                @endif
                
                @if($user->website)
                <div class="flex items-center">
                    <i class="fas fa-link mr-2 text-[#a2916d]"></i>
                    <a href="{{ $user->website }}" target="_blank" class="text-[#a2916d] hover:text-[#5f533a] transition truncate max-w-xs">
                        {{ parse_url($user->website, PHP_URL_HOST) }}
                    </a>
                </div>
                @endif
                
                @if($user->last_seen)
                <div class="flex items-center">
                    <i class="fas fa-circle text-xs mr-2 {{ $user->last_seen > now()->subMinutes(5) ? 'text-green-500' : 'text-gray-400' }}"></i>
                    <span>Last seen {{ $user->last_seen->diffForHumans() }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- TAB NAVIGATION --}}
    <div class="mb-8 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <h2 class="text-2xl font-serif font-semibold text-gray-800 mb-4 md:mb-0">{{ $user->id === auth()->id() ? 'Your' : $user->username . "'s" }} Quotes</h2>
            
            {{-- Status Filter Tabs --}}
            @if($user->id === auth()->id())
            <nav class="flex flex-wrap gap-1 bg-gray-100 rounded-lg p-1">
                <a href="?status=all" 
                   class="px-4 py-2 text-sm font-medium rounded-md transition-colors 
                   {{ !request('status') || request('status') == 'all' ? 'bg-white text-[#a2916d] shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50' }}">
                    All ({{ $quotes->total() }})
                </a>
                <a href="?status=approved" 
                   class="px-4 py-2 text-sm font-medium rounded-md transition-colors 
                   {{ request('status') == 'approved' ? 'bg-white text-green-600 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50' }}">
                    Approved ({{ $user->quotes()->where('status', 'approved')->count() }})
                </a>
                <a href="?status=pending" 
                   class="px-4 py-2 text-sm font-medium rounded-md transition-colors 
                   {{ request('status') == 'pending' ? 'bg-white text-yellow-600 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50' }}">
                    Pending ({{ $user->quotes()->where('status', 'pending')->count() }})
                </a>
                <a href="?status=rejected" 
                   class="px-4 py-2 text-sm font-medium rounded-md transition-colors 
                   {{ request('status') == 'rejected' ? 'bg-white text-red-600 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50' }}">
                    Rejected ({{ $user->quotes()->where('status', 'rejected')->count() }})
                </a>
            </nav>
            @endif
        </div>

        {{-- Status Description --}}
        @if(request('status') && $user->id === auth()->id())
        <p class="text-gray-500 text-sm mt-3 pb-2">
            Showing {{ strtolower(request('status')) }} quotes 
            @if(request('status') == 'all')
                &mdash; All your quotes
            @elseif(request('status') == 'approved')
                &mdash; Published and visible to everyone
            @elseif(request('status') == 'pending')
                &mdash; Awaiting admin review
            @else
                &mdash; Not approved for publication
            @endif
        </p>
        @endif
    </div>

    {{-- QUOTES CONTENT (Dashboard-like design) --}}
    @if($quotes->count() > 0)
    <div class="masonry-grid mb-10">
        @foreach($quotes as $quote)
        <div class="mb-6 break-inside-avoid relative"> 
            <div class="bg-white p-4 border border-gray-200 rounded-lg transition-all duration-200 hover:shadow-md">
                
                {{-- Status Badge (only for owner) --}}
                @if($user->id === auth()->id())
                <div class="absolute top-3 right-3">
                    <span class="status-badge status-{{ $quote->status }} text-xs font-semibold px-2 py-1 rounded-full">
                        {{ ucfirst($quote->status) }}
                    </span>
                </div>
                @endif
                
                <div class="flex space-x-4">
                    {{-- Source Image --}}
                    <a href="{{ route('user.source.detail', $quote->source_id) }}" 
                       class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200 hover:bg-gray-200 transition-colors">
                        @if($quote->source->cover_image_url ?? false)
                        <img src="{{ asset($quote->source->cover_image_url) }}" alt="{{ $quote->source->title }}" class="w-full h-full object-cover rounded-full">
                        @else
                        <i class="fas fa-{{ $quote->source->type == 'book' ? 'book' : 
                                             ($quote->source->type == 'movie' ? 'film' : 
                                             ($quote->source->type == 'figure' ? 'user-circle' : 'quote-right')) }} 
                          text-gray-400"></i>
                        @endif
                    </a>
                    
                    {{-- Content Section --}}
                    <div class="flex-grow min-w-0 pr-8">
                        
                        {{-- Quote Text --}}
                        <p class="text-sm font-medium text-gray-700 leading-relaxed mb-1.5">
                            "{{ $quote->quote_text }}"
                        </p>
                        
                        {{-- Source/Author --}}
                        <p class="text-xs text-gray-900 font-semibold mb-2">
                            <a href="{{ route('user.source.detail', $quote->source_id) }}" class="hover:text-[#a2916d] transition-colors">
                                &mdash; {{ $quote->source->title ?? 'Unknown Source' }}
                            </a>
                        </p>
                    </div>
                </div>
                
                {{-- Bottom Section: Tags + Actions --}}
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        
                        {{-- Tags --}}
                        <div class="flex items-center gap-1 text-xs">
                            <span class="text-gray-500 mr-1">tags:</span>
                            
                            @php
                                $sourceType = strtolower($quote->source->type ?? 'unknown');
                                $typeDisplayNames = [
                                    'book' => 'book',
                                    'movie' => 'movie',
                                    'series' => 'series',
                                    'anime' => 'anime',
                                    'figure' => 'person',
                                    'game' => 'game',
                                    'other' => 'media'
                                ];
                                $typeTag = $typeDisplayNames[$sourceType] ?? $sourceType;
                                $categoryName = strtolower($quote->category->name ?? 'uncategorized');
                                $categorySlug = $quote->category->slug ?? Str::slug($categoryName);
                            @endphp
                            
                            {{-- Source Type Tag --}}
                            <a href="{{ route('user.dashboard', ['source_type' => $sourceType]) }}" 
                               class="text-[#a2916d] hover:text-[#5f533a] transition-colors capitalize">
                                {{ $typeTag }}
                            </a>
                            
                            {{-- Category Tag --}}
                            @if($quote->category)
                                <span class="text-gray-400">,</span>
                                <a href="{{ route('user.dashboard', ['category' => $categorySlug]) }}" 
                                   class="text-[#a2916d] hover:text-[#5f533a] transition-colors capitalize">
                                    {{ $categoryName }}
                                </a>
                            @endif
                        </div>
                        
                        {{-- Actions + Time --}}
                        <div class="flex items-center space-x-3">
                            
                            {{-- Action Buttons (only for owner and pending status) --}}
                            @if($user->id === auth()->id() && $quote->status == 'pending')
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('user.quote.edit', $quote->id) }}" 
                                    class="text-xs text-gray-600 hover:text-yellow-600 transition-colors" 
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('user.quote.delete', $quote->id) }}" method="POST" 
                                        onsubmit="return confirm('Delete this quote? This action cannot be undone.')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-gray-600 hover:text-red-600 transition-colors" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            @endif
                            
                            {{-- Timestamp --}}
                            <div class="text-xs text-gray-400">
                                {{ $quote->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($quotes->hasPages())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-10">
        <div class="flex justify-center">
            {{ $quotes->onEachSide(1)->links('vendor.pagination.tailwind') }}
        </div>
    </div>
    @endif

    @else
    {{-- Empty State --}}
    <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
        <div class="w-24 h-24 rounded-full bg-gradient-to-r from-[#f9f8f5] to-gray-100 flex items-center justify-center mx-auto mb-6 border border-gray-200">
            <i class="fas fa-feather text-[#a2916d] text-3xl"></i>
        </div>
        
        @if($user->id === auth()->id())
            @if(request('status') && request('status') != 'all')
            <h3 class="text-2xl font-bold text-gray-800 mb-3">No {{ ucfirst(request('status')) }} Quotes</h3>
            <p class="text-gray-600 max-w-md mx-auto mb-8">
                @if(request('status') == 'approved')
                You don't have any approved quotes yet. Keep sending them in!
                @elseif(request('status') == 'pending')
                No pending quotes. Your submissions will appear here while awaiting review.
                @else
                No rejected quotes. That's a good sign!
                @endif
            </p>
            @else
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Your Quote Garden is Empty</h3>
            <p class="text-gray-600 max-w-md mx-auto mb-8">
                Start sharing your favorite quotes and contribute to the community!
            </p>
            @endif
        @else
            <h3 class="text-2xl font-bold text-gray-800 mb-3">{{ $user->username }} Has No Quotes Yet</h3>
            <p class="text-gray-600 max-w-md mx-auto mb-8">
                This user has not shared any quotes.
            </p>
        @endif
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @if($user->id === auth()->id())
            <a href="{{ route('user.profile') }}" 
                class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                <i class="fas fa-redo-alt mr-2"></i>View All Quotes
            </a>
            <a href="{{ route('user.submit') }}" 
                class="inline-flex items-center justify-center px-6 py-3 bg-[#a2916d] text-white rounded-lg font-semibold hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                <i class="fas fa-seedling mr-2"></i>Submit Your First Quote
            </a>
            @else
            <a href="{{ route('user.dashboard') }}" 
                class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
            <a href="{{ route('user.submit') }}" 
                class="inline-flex items-center justify-center px-6 py-3 bg-[#a2916d] text-white rounded-lg font-semibold hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                <i class="fas fa-plus mr-2"></i>Submit Your Quote
            </a>
            @endif
        </div>
    </div>
    @endif
</div>

@push('styles')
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
    
    /* Status Badge Styling */
    .status-badge {
        @apply text-xs font-semibold px-2 py-1 rounded-full;
    }
    .status-approved {
        @apply bg-green-100 text-green-800;
    }
    .status-pending {
        @apply bg-yellow-100 text-yellow-800;
    }
    .status-rejected {
        @apply bg-red-100 text-red-800;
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