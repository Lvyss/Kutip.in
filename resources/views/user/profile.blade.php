@extends('layouts.user')

@section('title', 'My Profile - Kutipin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    
    {{-- PROFILE HEADER BARU (Lebih Bersih dan Profesional) --}}
    <div class="bg-[#f7f1e8] rounded-2xl shadow-md border border-gray-300 mb-10 p-8">
        <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-10">
            
            {{-- Avatar/Gambar Profil --}}
            <div class="flex-shrink-0">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="Avatar" class="w-32 h-32 rounded-full object-cover shadow-lg border-4 border-[#efebe3] ring-2 ring-[#a2916d]">
                @else
                    <div class="w-32 h-32 rounded-full bg-[#f9f8f5] flex items-center justify-center border-4 border-[#efebe3] shadow-lg">
                        <i class="fas fa-user text-5xl text-[#a2916d]"></i>
                    </div>
                @endif
            </div>
            
            {{-- Info dan Statistik --}}
            <div class="flex-1 flex flex-col items-center md:items-start text-center md:text-left">
                
                {{-- Username dan Email --}}
                <h1 class="text-3xl font-bold text-gray-900 mb-1">{{ $user->username }}</h1>
                <p class="text-gray-500 text-md">{{ $user->email }}</p>
                
                {{-- Statistik (Dibuat seperti Counter IG/FB, mengacu pada C965BE23-A8AA-4C5B-870E-7E55F1F86E4.png) --}}
                <div class="flex space-x-6 mt-5 pt-3 border-t border-gray-100">
                    
                    {{-- Total Quotes --}}
                    <div class="flex flex-col items-center md:items-start">
                        <span class="text-xl font-extrabold text-gray-700">{{ $my_quotes->total() }}</span>
                        <span class="text-sm font-medium text-gray-500">Submissions</span>
                    </div>
                    
                    {{-- Approved Quotes --}}
                    <div class="flex flex-col items-center md:items-start">
                        <span class="text-xl font-extrabold text-green-600">{{ $user->quotes()->where('status', 'approved')->count() }}</span>
                        <span class="text-sm font-medium text-gray-500">Approved</span>
                    </div>
                    
                    {{-- Joined Date --}}
                    <div class="flex flex-col items-center md:items-start">
                        <span class="text-xl font-extrabold text-gray-700">{{ $user->created_at->format('M Y') }}</span>
                        <span class="text-sm font-medium text-gray-500">Joined</span>
                    </div>
                </div>
                
                {{-- Tombol Aksi Utama (Sesuai C965BE23-A8AA-4C5B-870E-7E55F1F86E4.png) --}}
                <div class="flex flex-wrap gap-3 mt-6">
                    <a href="{{ route('user.profile.edit') }}" 
                        class="inline-flex items-center px-6 py-2 bg-[#a2916d] text-white rounded-lg font-semibold shadow-md hover:bg-[#8c7c5b] transition duration-200 ease-in-out">
                        <i class="fas fa-edit mr-2"></i>Edit Profile
                    </a>
                    <a href="{{ route('user.submit') }}" 
                        class="inline-flex items-center px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-150 ease-in-out">
                        <i class="fas fa-plus mr-2"></i>Submit Quote
                    </a>
                </div>
                
            </div>
        </div>
        
        {{-- Bio (Dibuat lebih menonjol di bawah, seperti C965BE23-A8AA-4C5B-870E-7E55F1F86E4.png) --}}
        <div class="mt-8 pt-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Bio</h3>
            @if($user->bio)
            <p class="text-gray-700 max-w-4xl leading-relaxed">{{ $user->bio }}</p>
            @else
            <p class="text-gray-500 italic">No bio yet. <a href="{{ route('user.profile.edit') }}" class="text-[#a2916d] hover:text-[#8c7c5b] font-medium">Add one now!</a></p>
            @endif
        </div>
        
    </div>

    {{-- ALERT MESSAGE --}}
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
    @endif

    {{-- TAB NAVIGATION --}}
    <div class="mb-8 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <h2 class="text-2xl font-serif font-semibold text-gray-800 mb-4 md:mb-0">My Submitted Quotes</h2>
            
            {{-- Status Filter Tabs --}}
            <nav class="flex flex-wrap gap-1 bg-gray-100 rounded-lg p-1">
                <a href="?status=all" 
                   class="px-4 py-2 text-sm font-medium rounded-md transition-colors 
                   {{ !request('status') || request('status') == 'all' ? 'bg-white text-[#a2916d] shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50' }}">
                    All ({{ $my_quotes->total() }})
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
        </div>

        {{-- Keterangan Status --}}
        @if(request('status'))
        <p class="text-gray-500 text-sm mt-3 pb-2">
            Showing {{ strtolower(request('status')) }} quotes 
            @if(request('status') == 'all')
                &mdash; All your submitted quotes
            @elseif(request('status') == 'approved')
                &mdash; Published and visible to everyone
            @elseif(request('status') == 'pending')
                &mdash; Awaiting admin review
            @else
                &mdash; Not approved for publishing
            @endif
        </p>
        @endif
    </div>

    {{-- KONTEN QUOTES (DESAIN BARU seperti dashboard) --}}
    @if($my_quotes->count() > 0)
    <div class="masonry-grid mb-10">
        @foreach($my_quotes as $quote)
        <div class="mb-6 break-inside-avoid relative"> 
            <div class="bg-white p-4 border border-gray-200 rounded-lg transition-all duration-200 hover:shadow-md">
                
                {{-- Status Badge (dalam card) --}}
                <div class="absolute top-3 right-3">
                    <span class="status-badge status-{{ $quote->status }} text-xs font-semibold px-2 py-1 rounded-full">
                        {{ ucfirst($quote->status) }}
                    </span>
                </div>
                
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
                        
                        {{-- Quote Text (mengikuti style dashboard) --}}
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
                
                {{-- Bottom Section: Tags + Actions (INLINE seperti dashboard) --}}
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
                            
                            {{-- Action Buttons (hanya untuk pending) --}}
                            @if($quote->status == 'pending')
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('user.quote.edit', $quote->id) }}" 
                                    class="text-xs text-gray-600 hover:text-yellow-600 transition-colors" 
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('user.quote.delete', $quote->id) }}" method="POST" 
                                        onsubmit="return confirm('Hapus kutipan ini? Tindakan ini tidak dapat diurungkan.')" class="inline">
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
    @if($my_quotes->hasPages())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-10">
        <div class="flex justify-center">
            {{ $my_quotes->onEachSide(1)->links('vendor.pagination.tailwind') }}
        </div>
    </div>
    @endif

    @else
    {{-- Empty State --}}
    <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
        <div class="w-24 h-24 rounded-full bg-gradient-to-r from-[#f9f8f5] to-gray-100 flex items-center justify-center mx-auto mb-6 border border-gray-200">
            <i class="fas fa-feather text-[#a2916d] text-3xl"></i>
        </div>
        
        @if(request('status') && request('status') != 'all')
        <h3 class="text-2xl font-bold text-gray-800 mb-3">No {{ request('status') }} Quotes</h3>
        <p class="text-gray-600 max-w-md mx-auto mb-8">
            @if(request('status') == 'approved')
            You don't have any approved quotes yet. Keep submitting!
            @elseif(request('status') == 'pending')
            No pending quotes. Your submissions will appear here while waiting for review.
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
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('user.profile') }}" 
                class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                <i class="fas fa-redo-alt mr-2"></i>View All Quotes
            </a>
            <a href="{{ route('user.submit') }}" 
                class="inline-flex items-center justify-center px-6 py-3 bg-[#a2916d] text-white rounded-lg font-semibold hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                <i class="fas fa-seedling mr-2"></i>Submit Your First Quote
            </a>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    /* Masonry Grid Styling - SAMA DENGAN DASHBOARD */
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