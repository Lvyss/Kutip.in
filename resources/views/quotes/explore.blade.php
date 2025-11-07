<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Quotes - Kutip.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-800">Kutip.in</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        <a href="{{ route('profile.show') }}" class="text-gray-600 hover:text-gray-900">Profile</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-gray-900">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Search & Filter Section -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Explore Quotes</h1>
            
            <!-- Search Form -->
            <form action="{{ route('explore') }}" method="GET" class="mb-6">
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Search quotes..." 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="w-full md:w-48">
                        <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Source Type Filter -->
                    <div class="w-full md:w-48">
                        <select name="source_type" class="w-full border border-gray-300 rounded-lg px-3 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Sources</option>
                            @foreach($sourceTypes as $type)
                                <option value="{{ $type }}" {{ request('source_type') == $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                        <a href="{{ route('explore') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400">
                            <i class="fas fa-redo mr-2"></i>Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- Active Filters -->
            @if(request()->hasAny(['search', 'category', 'source_type']))
            <div class="flex items-center space-x-2 text-sm">
                <span class="text-gray-600">Active filters:</span>
                @if(request('search'))
                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">Search: "{{ request('search') }}"</span>
                @endif
                @if(request('category'))
                <span class="bg-green-100 text-green-800 px-2 py-1 rounded">Category: {{ $categories->where('slug', request('category'))->first()->name ?? request('category') }}</span>
                @endif
                @if(request('source_type'))
                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded">Source: {{ ucfirst(request('source_type')) }}</span>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Quotes Grid -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        @if($quotes->count() > 0)
            <!-- Results Count -->
            <div class="mb-6">
                <p class="text-gray-600">
                    Found <span class="font-semibold">{{ $quotes->total() }}</span> quotes
                    @if(request()->hasAny(['search', 'category', 'source_type']))
                    matching your criteria
                    @endif
                </p>
            </div>

            <!-- Quotes Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($quotes as $quote)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
                    <div class="p-6">
                        <!-- Quote Content -->
                        <div class="mb-4">
                            <p class="text-gray-800 text-lg leading-relaxed">"{{ $quote->content }}"</p>
                            @if($quote->explanation)
                            <p class="text-sm text-gray-600 mt-2 italic">— {{ $quote->explanation }}</p>
                            @endif
                        </div>

                        <!-- Quote Metadata -->
                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="flex items-center justify-between">
                                <span class="font-medium">{{ $quote->source->title }}</span>
                                <span class="capitalize px-2 py-1 bg-gray-100 rounded text-xs">
                                    {{ $quote->source->type }}
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                    {{ $quote->category->name }}
                                </span>
                                <span>By {{ $quote->user->name }}</span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center space-x-4">
                                @auth
                                <!-- Like Button -->
                                <button type="button" 
                                        class="like-btn flex items-center space-x-1 text-gray-600 hover:text-red-600 transition-colors"
                                        data-quote-id="{{ $quote->id }}"
                                        data-liked="{{ $quote->isLikedBy(auth()->user()) ? 'true' : 'false' }}">
                                    <i class="fas fa-heart {{ $quote->isLikedBy(auth()->user()) ? 'text-red-600' : '' }}"></i>
                                    <span class="like-count">{{ $quote->likes_count }}</span>
                                </button>

                                <!-- Favorite Button -->
                                <button type="button" 
                                        class="favorite-btn flex items-center space-x-1 text-gray-600 hover:text-yellow-600 transition-colors"
                                        data-quote-id="{{ $quote->id }}"
                                        data-favorited="{{ $quote->isFavoritedBy(auth()->user()) ? 'true' : 'false' }}">
                                    <i class="fas fa-star {{ $quote->isFavoritedBy(auth()->user()) ? 'text-yellow-600' : '' }}"></i>
                                </button>
                                @else
                                <div class="flex items-center space-x-1 text-gray-400">
                                    <i class="fas fa-heart"></i>
                                    <span>{{ $quote->likes_count }}</span>
                                </div>
                                <div class="flex items-center space-x-1 text-gray-400">
                                    <i class="fas fa-star"></i>
                                </div>
                                @endauth
                            </div>
                            
                            <span class="text-xs text-gray-500">{{ $quote->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $quotes->links() }}
            </div>
        @else
            <!-- No Results -->
            <div class="text-center py-12">
                <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No quotes found</h3>
                <p class="text-gray-500 mb-6">Try adjusting your search criteria or browse all quotes</p>
                <a href="{{ route('explore') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Browse All Quotes
                </a>
            </div>
        @endif
    </div>

    <!-- Quick Stats -->
    <div class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div>
                    <div class="text-2xl font-bold">{{ \App\Models\Quote::where('status', 'approved')->count() }}</div>
                    <div class="text-gray-300">Total Quotes</div>
                </div>
                <div>
                    <div class="text-2xl font-bold">{{ \App\Models\Source::count() }}</div>
                    <div class="text-gray-300">Sources</div>
                </div>
                <div>
                    <div class="text-2xl font-bold">{{ \App\Models\Category::count() }}</div>
                    <div class="text-gray-300">Categories</div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript untuk Like & Favorite -->
    <script>
        $(document).ready(function() {
            // CSRF Token untuk AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Like Functionality
            $('.like-btn').click(function(e) {
                e.preventDefault();
                
                const button = $(this);
                const quoteId = button.data('quote-id');
                const isLiked = button.data('liked') === 'true';
                const heartIcon = button.find('i');
                const countSpan = button.find('.like-count');
                
                // Tampilkan loading state
                button.prop('disabled', true);
                
                $.ajax({
                    url: '/quotes/' + quoteId + '/like',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Update UI berdasarkan response
                        if (isLiked) {
                            // Unlike
                            heartIcon.removeClass('text-red-600');
                            button.data('liked', 'false');
                        } else {
                            // Like
                            heartIcon.addClass('text-red-600');
                            button.data('liked', 'true');
                        }
                        
                        // Update like count
                        countSpan.text(response.likes_count);
                        
                        // Tampilkan pesan sukses (opsional)
                        console.log(response.message);
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr.responseText);
                        alert('Error processing like action');
                    },
                    complete: function() {
                        button.prop('disabled', false);
                    }
                });
            });

            // Favorite Functionality
            $('.favorite-btn').click(function(e) {
                e.preventDefault();
                
                const button = $(this);
                const quoteId = button.data('quote-id');
                const isFavorited = button.data('favorited') === 'true';
                const starIcon = button.find('i');
                
                // Tampilkan loading state
                button.prop('disabled', true);
                
                $.ajax({
                    url: '/quotes/' + quoteId + '/favorite',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Update UI berdasarkan response
                        if (isFavorited) {
                            // Unfavorite
                            starIcon.removeClass('text-yellow-600');
                            button.data('favorited', 'false');
                        } else {
                            // Favorite
                            starIcon.addClass('text-yellow-600');
                            button.data('favorited', 'true');
                        }
                        
                        // Tampilkan pesan sukses (opsional)
                        console.log(response.message);
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr.responseText);
                        alert('Error processing favorite action');
                    },
                    complete: function() {
                        button.prop('disabled', false);
                    }
                });
            });
        });
    </script>
</body>
</html>