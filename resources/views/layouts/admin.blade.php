<!-- resources/views/layouts/admin.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kutip.in</title>
    
    <!-- TAILWIND CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- INTER FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div class="flex">
        <div class="w-64 bg-gray-800 text-white min-h-screen">
            <div class="p-4">
                <h1 class="text-2xl font-bold">Kutip.in</h1>
                <p class="text-gray-400 text-sm">Admin Panel</p>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" 
                   class="block py-2 px-4 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="{{ route('admin.quotes.pending') }}" 
                   class="block py-2 px-4 {{ request()->routeIs('admin.quotes.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-quote-right mr-2"></i>Manage Quotes
                </a>
                <a href="{{ route('admin.sources.index') }}" 
                   class="block py-2 px-4 {{ request()->routeIs('admin.sources.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-book mr-2"></i>Manage Sources
                </a>
                <a href="{{ route('admin.categories.index') }}" 
   class="block py-2 px-4 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">
    <i class="fas fa-tags mr-2"></i>Manage Categories
</a>
                <a href="{{ route('admin.users.index') }}" 
                   class="block py-2 px-4 {{ request()->routeIs('admin.users.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-users mr-2"></i>Manage Users
                </a>
                
                <!-- SUPERADMIN ONLY MENU -->
                @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.admins') }}" 
                   class="block py-2 px-4 {{ request()->routeIs('admin.admins') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-shield-alt mr-2"></i>Manage Admins
                </a>
                @endif
                
                <a href="{{ route('dashboard') }}" class="block py-2 px-4 hover:bg-gray-700 mt-4 border-t border-gray-700 pt-4">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Site
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Header -->
            <header class="bg-white shadow">
                <div class="flex justify-between items-center px-6 py-4">
                    <h2 class="text-xl font-semibold">@yield('title', 'Admin Dashboard')</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700">Hello, {{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-gray-900">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>