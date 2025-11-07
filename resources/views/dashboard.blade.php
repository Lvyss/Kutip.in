<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kutip.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
                    <a href="{{ route('explore') }}" class="text-gray-600 hover:text-gray-900">Explore</a>
                    <a href="{{ route('profile.show') }}" class="text-gray-600 hover:text-gray-900">My Profile</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm">Admin Panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-700 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold mb-4">Welcome back, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-xl opacity-90">Ready to discover more inspiring quotes?</p>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ auth()->user()->getApprovedQuotesCount() }}</div>
                <div class="text-gray-600">Approved Quotes</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ auth()->user()->quotes()->where('status', 'pending')->count() }}</div>
                <div class="text-gray-600">Pending Quotes</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-purple-600">{{ auth()->user()->favorites()->count() }}</div>
                <div class="text-gray-600">Favorite Quotes</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-green-600">{{ auth()->user()->likes()->count() }}</div>
                <div class="text-gray-600">Likes Given</div>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Submit Quote Card -->
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-plus text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Submit New Quote</h3>
                    <p class="text-gray-600 mb-4">Share your favorite quote with the community</p>
                    <a href="{{ route('quotes.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 inline-block">
                        Submit Quote
                    </a>
                </div>
            </div>

            <!-- Explore Quotes Card -->
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-search text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Explore Quotes</h3>
                    <p class="text-gray-600 mb-4">Discover inspiring quotes from various sources</p>
                    <a href="{{ route('explore') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 inline-block">
                        Explore Now
                    </a>
                </div>
            </div>

            <!-- My Profile Card -->
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-user text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">My Profile</h3>
                    <p class="text-gray-600 mb-4">View your quotes, favorites, and statistics</p>
                    <a href="{{ route('profile.show') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 inline-block">
                        View Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Trending Quotes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium">Your Recent Activity</h3>
                </div>
                <div class="p-6">
                    @php
                        $recentQuotes = auth()->user()->quotes()->with('source')->latest()->take(5)->get();
                        $recentFavorites = auth()->user()->favorites()->with('quote.source')->latest()->take(5)->get();
                    @endphp

                    @if($recentQuotes->count() > 0 || $recentFavorites->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentQuotes as $quote)
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-quote-left text-blue-600 text-xs"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">You submitted a quote from <strong>{{ $quote->source->title }}</strong></p>
                                    <p class="text-xs text-gray-500">{{ $quote->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $quote->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($quote->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $quote->status }}
                                </span>
                            </div>
                            @endforeach

                            @foreach($recentFavorites as $favorite)
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-heart text-red-600 text-xs"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">You favorited a quote from <strong>{{ $favorite->quote->source->title }}</strong></p>
                                    <p class="text-xs text-gray-500">{{ $favorite->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-gray-300 text-4xl mb-4"></i>
                            <p class="text-gray-500">No recent activity yet</p>
                            <a href="{{ route('quotes.create') }}" class="text-blue-600 hover:text-blue-800 text-sm">Submit your first quote!</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Links & Tips -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium">Quick Links & Tips</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-lightbulb text-green-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Pro Tip</p>
                                <p class="text-xs text-gray-600">Add explanations to your quotes to share why they're meaningful to you!</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-star text-blue-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Community</p>
                                <p class="text-xs text-gray-600">Like and favorite quotes from other users to build your collection.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-trophy text-purple-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Achievements</p>
                                <p class="text-xs text-gray-600">Submit 10 approved quotes to earn the "Quote Collector" badge!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">Quick Actions</h4>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('quotes.create') }}" class="bg-blue-50 text-blue-700 px-3 py-2 rounded text-sm text-center hover:bg-blue-100">
                                <i class="fas fa-plus mr-1"></i> Add Quote
                            </a>
                            <a href="{{ route('explore') }}" class="bg-green-50 text-green-700 px-3 py-2 rounded text-sm text-center hover:bg-green-100">
                                <i class="fas fa-search mr-1"></i> Explore
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>