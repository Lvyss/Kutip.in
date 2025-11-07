<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Kutip.in</title>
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
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Profile Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex items-center space-x-6">
                <div class="h-24 w-24 bg-blue-500 rounded-full flex items-center justify-center">
                    <span class="text-3xl font-bold text-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="text-gray-600">{{ $user->email }}</p>
                    @if($user->bio)
                    <p class="text-gray-700 mt-2">{{ $user->bio }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $stats['total_quotes'] }}</div>
                <div class="text-gray-600">Total Quotes</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $stats['approved_quotes'] }}</div>
                <div class="text-gray-600">Approved</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending_quotes'] }}</div>
                <div class="text-gray-600">Pending</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $stats['favorite_quotes'] }}</div>
                <div class="text-gray-600">Favorites</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Approved Quotes -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium">My Approved Quotes</h3>
                </div>
                <div class="p-6">
                    @if($approvedQuotes->count() > 0)
                        @foreach($approvedQuotes as $quote)
                        <div class="border-b border-gray-200 py-4 last:border-b-0">
                            <p class="text-gray-800">"{{ $quote->content }}"</p>
                            <div class="flex justify-between items-center mt-2 text-sm text-gray-600">
                                <span>{{ $quote->source->title }} • {{ $quote->category->name }}</span>
                                <span>{{ $quote->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-gray-500 text-center py-4">No approved quotes yet</p>
                    @endif
                </div>
            </div>

            <!-- Pending Quotes -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium">Pending Approval</h3>
                </div>
                <div class="p-6">
                    @if($pendingQuotes->count() > 0)
                        @foreach($pendingQuotes as $quote)
                        <div class="border-b border-gray-200 py-4 last:border-b-0">
                            <p class="text-gray-800">"{{ $quote->content }}"</p>
                            <div class="flex justify-between items-center mt-2 text-sm text-gray-600">
                                <span>{{ $quote->source->title }} • {{ $quote->category->name }}</span>
                                <span class="text-yellow-600">Pending Review</span>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-gray-500 text-center py-4">No pending quotes</p>
                    @endif
                </div>
            </div>

            <!-- Favorite Quotes -->
            <div class="bg-white rounded-lg shadow lg:col-span-2">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium">My Favorite Quotes</h3>
                </div>
                <div class="p-6">
                    @if($favoriteQuotes->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($favoriteQuotes as $favorite)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <p class="text-gray-800">"{{ $favorite->quote->content }}"</p>
                                <div class="flex justify-between items-center mt-2 text-sm text-gray-600">
                                    <span>{{ $favorite->quote->source->title }}</span>
                                    <span>By {{ $favorite->quote->user->name }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No favorite quotes yet</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>