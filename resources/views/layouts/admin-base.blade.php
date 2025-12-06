{{-- resources/views/layouts/admin-base.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* RESET SIDEBAR STYLING */
    #sidebar {
        position: fixed;
        left: 0;
        top: 0;
        height: 100vh;
        width: 256px;
        background-color: #1f2937;
        color: white;
        display: flex;
        flex-direction: column;
        z-index: 40;
        transition: width 0.3s ease;
    }
    
    /* Ketika collapsed */
    #sidebar.collapsed {
        width: 70px;
    }
    
    #sidebar.collapsed .menu-text,
    #sidebar.collapsed .logo-text {
        display: none;
    }
    
    /* Area yang bisa discroll */
    .nav-scroll-area {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
    }
    
    /* Footer tetap di bawah */
    .sidebar-footer {
        flex-shrink: 0;
        padding: 1rem;
        border-top: 1px solid #374151;
        background-color: #1f2937;
    }
    
    /* Main content offset */
    .main-content {
        margin-left: 256px;
        transition: margin-left 0.3s ease;
        width: calc(100% - 256px);
        min-height: 100vh;
    }
    
    #sidebar.collapsed ~ .main-content {
        margin-left: 70px;
        width: calc(100% - 70px);
    }
    
    /* Hide scrollbar for cleaner look */
    .nav-scroll-area::-webkit-scrollbar {
        width: 4px;
    }
    
    .nav-scroll-area::-webkit-scrollbar-thumb {
        background: #6b7280;
        border-radius: 2px;
    }
</style>
</head>
<body class="bg-gray-50">
    @php
        $pendingCount = \App\Models\Quote::where('status', 'pending')->count() + 
                       \App\Models\Source::where('status', 'pending')->count() + 
                       \App\Models\Category::where('status', 'pending')->count();
    @endphp
    
    <div class="flex min-h-screen">
<!-- Sidebar -->
<div id="sidebar" class="sidebar">
    <!-- Logo - TIDAK SCROLL -->
    <div class="p-6 border-b border-gray-800">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full {{ auth()->user()->isSuperAdmin() ? 'bg-red-600' : 'bg-blue-600' }} flex items-center justify-center">
                <i class="fas fa-shield-alt text-white"></i>
            </div>
            <div class="logo-text">
                <h1 class="text-xl font-bold">Kutipin Admin</h1>
                <p class="text-xs text-gray-400">
                    {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }} Panel
                </p>
            </div>
        </div>
    </div>

    <!-- User Info - TIDAK SCROLL -->
    <div class="p-4 border-b border-gray-800">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center">
                @if(auth()->user()->avatar_url)
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->username }}" class="w-10 h-10 rounded-full">
                @else
                    <i class="fas fa-user text-gray-300"></i>
                @endif
            </div>
            <div class="menu-text">
                <p class="font-medium">{{ auth()->user()->username }}</p>
                <span class="text-xs px-2 py-0.5 rounded-full 
                    {{ auth()->user()->isSuperAdmin() ? 'bg-red-500 text-white' : 'bg-blue-500 text-white' }}">
                    {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Navigation Menu AREA - INI YANG BISA SCROLL -->
    <div class="nav-scroll-area">
        <nav class="-space-y-2">
            @yield('sidebar-menu')
        </nav>
    </div>

<!-- Footer Sidebar - HORIZONTAL LAYOUT -->
<div class="sidebar-footer bg-[#333333] p-2 border-t border-gray-800">
    <div class="flex items-center justify-between">
        <!-- Collapse Button -->
        <button onclick="toggleSidebar()" 
                class="flex items-center space-x-2 p-1.5 rounded-lg hover:bg-gray-800 transition-colors"
                title="Toggle Menu">
            <i class="fas fa-chevron-left text-xs w-4 text-center" id="sidebarIcon"></i>
            <span class="menu-text text-xs">Menu</span>
        </button>
        
        <!-- Logout Button -->
        <form action="{{ route('logout') }}" method="POST" id="logout-form" class="hidden">
            @csrf
        </form>
        <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                class="flex items-center space-x-2 p-1.5 rounded-lg hover:bg-red-800 hover:text-red-100 transition-colors"
                title="Logout">
            <i class="fas fa-sign-out-alt text-xs w-4 text-center"></i>
            <span class="menu-text text-xs">Exit</span>
        </button>
    </div>
</div>
</div>

        <!-- Main Content -->
        <div class="main-content flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
                        <p class="text-gray-600">@yield('subtitle', 'Admin Panel')</p>

                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Notification Bell -->
                        <button class="relative p-2 text-gray-600 hover:text-gray-900">
                            <i class="fas fa-bell"></i>
                            @if($pendingCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                                {{ $pendingCount }}
                            </span>
                            @endif
                        </button>
                        
                        <!-- Quick Actions -->
                        <div class="hidden md:flex space-x-2">
                            @yield('quick-actions')
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-6">
                <!-- Notifications -->
                @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-4">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-center">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                <!-- Page Content -->
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 px-6 py-4">
                <div class="flex justify-between items-center text-sm text-gray-600">
                    <div>
                        <span class="font-medium">{{ config('app.name', 'Kutipin') }}</span> 
                        {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }} Panel v1.0
                    </div>
                    <div>
                        <span class="hidden md:inline">Logged in as </span>
                        <span class="font-medium">{{ auth()->user()->username }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ now()->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script>
        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const icon = document.getElementById('sidebarIcon');
            
            sidebar.classList.toggle('collapsed');
            
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.remove('fa-chevron-left');
                icon.classList.add('fa-chevron-right');
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-left');
            }
        }

        // Auto-hide notifications after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.bg-green-50, .bg-red-50');
                alerts.forEach(alert => {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                });
            }, 5000);
        });

        // Mobile responsive
        function checkMobile() {
            if (window.innerWidth < 768) {
                document.getElementById('sidebar').classList.add('collapsed');
                document.getElementById('sidebarIcon').classList.remove('fa-chevron-left');
                document.getElementById('sidebarIcon').classList.add('fa-chevron-right');
            }
        }
        
        window.addEventListener('resize', checkMobile);
        document.addEventListener('DOMContentLoaded', checkMobile);
    </script>
    
    <!-- Additional Scripts -->
    @yield('scripts')
</body>
</html>