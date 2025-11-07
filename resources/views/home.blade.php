<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kutip.in - Kumpulan Kutipan Inspiratif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-800">Kutip.in</h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">Admin</a>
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

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-purple-700 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-6">Temukan Kutipan Inspiratif</h1>
            <p class="text-xl mb-8">Kumpulan kutipan dari buku, film, anime, dan tokoh inspiratif</p>
            <a href="{{ route('explore') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
                Jelajahi Kutipan
            </a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-12">
        <!-- Quote of the Day -->
        @if(isset($quoteOfTheDay) && $quoteOfTheDay)
        <div class="bg-white rounded-lg shadow-lg p-8 mb-12 text-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Quote of the Day</h2>
            <blockquote class="text-xl italic text-gray-700 mb-4">
                "{{ $quoteOfTheDay->content }}"
            </blockquote>
            <p class="text-gray-600">— {{ $quoteOfTheDay->source->title }}</p>
        </div>
        @endif

        <!-- Trending Quotes -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Trending Quotes</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($trendingQuotes as $quote)
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-gray-700 mb-4">"{{ Str::limit($quote->content, 120) }}"</p>
                    <div class="flex justify-between items-center text-sm text-gray-600">
                        <span>{{ $quote->source->title }}</span>
                        <span>{{ $quote->likes_count }} likes</span>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-8">
                    <p class="text-gray-500">Belum ada quotes trending</p>
                </div>
                @endforelse
            </div>
        </section>

        <!-- Recent Quotes -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Kutipan Terbaru</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($recentQuotes as $quote)
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-gray-700 mb-4">"{{ Str::limit($quote->content, 150) }}"</p>
                    <div class="flex justify-between items-center text-sm text-gray-600">
                        <span>{{ $quote->source->title }}</span>
                        <span>{{ $quote->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="col-span-2 text-center py-8">
                    <p class="text-gray-500">Belum ada quotes</p>
                </div>
                @endforelse
            </div>
        </section>

        <!-- Popular Categories -->
        <section>
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Kategori Populer</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse($popularCategories as $category)
                <a href="{{ route('explore', ['category' => $category->slug]) }}" 
                   class="bg-white rounded-lg shadow p-4 text-center hover:shadow-lg transition-shadow">
                    <h3 class="font-semibold text-gray-800">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $category->quotes_count }} quotes</p>
                </a>
                @empty
                <div class="col-span-4 text-center py-8">
                    <p class="text-gray-500">Belum ada kategori</p>
                </div>
                @endforelse
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2024 Kutip.in. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>