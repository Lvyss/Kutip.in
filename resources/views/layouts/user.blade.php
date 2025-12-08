<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kutipin.in</title>
    
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Menggunakan Tailwind CSS dari CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Menggunakan Font Awesome untuk ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* APPLY FONT KE SELURUH SITE */
body {
        font-family: 'Open Sans', sans-serif;
        color: #35302D !important; /* Default color baru */
    }
    
    /* Biar heading juga ikut warna default */
    h1, h2, h3, h4, h5, h6 {
        color: #35302D;
    }
    
    /* Override warna hitam Tailwind default */
    .text-black, 
    .text-gray-900, 
    .text-gray-800 {
        color: #35302D !important;
    }
    
    .quote-text {
        font-family: 'Lora', serif;
    }
        
        /* Atau bisa juga dengan class lebih spesifik */
        .font-lora {
            font-family: 'Lora', serif;
        }
        
        .font-opensans {
            font-family: 'Open Sans', sans-serif;
        }
        
        /* Gaya kustom untuk memastikan box-shadow dan warna footer sesuai gambar */
        /* Warna background krem/cokelat muda: #E8E5DF */
        .footer-minimal {
            background-color: #E8E5DF; 
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }
        /* Gaya kustom untuk memastikan box-shadow dan warna footer sesuai gambar */
        /* Warna background krem/cokelat muda: #E8E5DF */
        .footer-minimal {
            background-color: #E8E5DF; 
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }
        
        /* Styling untuk dropdown yang aktif */
        .dropdown-open {
            display: block !important;
        }
        
        /* Modal Login/Register */
        .modal-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 9998;
        }
        .auth-modal {
            display: none;
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 16px;
            z-index: 9999;
            width: 90%;
            max-width: 400px;
            animation: modalSlide 0.3s ease;
        }
        @keyframes modalSlide {
            from { opacity: 0; transform: translate(-50%, -45%); }
            to { opacity: 1; transform: translate(-50%, -50%); }
        }
    </style>
</head>
<body class="bg-[#FAF8F6] min-h-screen relative pt-16">

    {{-- AUTH MODAL COMPONENT --}}
    @include('components.auth-modal')

    {{-- NAVBAR DENGAN DUA MODE --}}
    <nav class="bg-white border-b border-gray-200 fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                
                {{-- Logo --}}
                <div class="flex items-center space-x-8">
                    <a href="{{ Auth::check() ? route('user.dashboard') : route('welcome') }}" class="flex items-center">
                        <img src="{{ asset('https://res.cloudinary.com/dq0kdch2r/image/upload/v1765085967/Asset_32x_1-removebg-preview_lwtx2m.png') }}" alt="Kutipin Logo" class="h-10 w-auto mr-2">
                    </a>
                    
                    {{-- Navigasi Desktop (Hanya untuk user yang login) --}}
                    @auth
                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ route('user.dashboard') }}" 
                           class="text-sm font-medium {{ request()->routeIs('user.dashboard') ? 'text-gray-900' : 'text-gray-700 hover:text-[#a2916d]' }}">
                            Quotes
                        </a>
                        <a href="{{ route('user.explore') }}" 
                           class="px-3 py-2 text-sm font-medium {{ request()->routeIs('user.explore') ? 'text-gray-900' : 'text-gray-700 hover:text-[#a2916d]' }}">
                            Explore
                        </a>
                        
                        {{-- Dropdown Submit --}}
                        <div class="relative" id="submit-dropdown-container">
                            <button class="flex items-center text-sm font-medium text-gray-700 hover:text-[#a2916d] focus:outline-none"
                                    id="submit-dropdown-button">
                                Submit
                                <i class="fas fa-chevron-down text-xs ml-1.5 transition-transform" id="submit-dropdown-icon"></i>
                            </button>
                            <div class="absolute right-0 mt-3 w-40 bg-white rounded-md shadow-lg py-1 hidden z-50 border border-gray-100"
                                 id="submit-dropdown-menu">
                                <a href="{{ route('user.submit') }}?tab=quote" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-feather-alt mr-2"></i>New Quote
                                </a>
                                <a href="{{ route('user.submit') }}?tab=source" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-book-open mr-2"></i>New Source
                                </a>
                                <a href="{{ route('user.submit') }}?tab=category" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-tag mr-2"></i>New Category
                                </a>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>

                {{-- Right Side: Login/User Dropdown --}}
                <div class="flex items-center space-x-4">
                    @auth
                        {{-- USER DROPDOWN (Logged in) --}}
                        <div class="relative hidden sm:block" id="profile-dropdown-container">
                            <button class="flex items-center focus:outline-none p-1 rounded-full hover:bg-gray-100 transition-colors"
                                    id="profile-dropdown-button">
                                @if(auth()->user()->avatar_url)
                                    <img src="{{ auth()->user()->avatar_url }}" 
                                         alt="{{ auth()->user()->username }}" 
                                         class="w-9 h-9 rounded-full object-cover border-2 border-white shadow-sm">
                                @else
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center border-2 border-white shadow-sm">
                                        <span class="text-lg font-bold text-indigo-600">
                                            {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                <i class="fas fa-chevron-down text-xs text-gray-500 ml-2 transition-transform" id="profile-dropdown-icon"></i>
                            </button>
                            
                            <div class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 hidden z-50 border border-gray-100"
                                 id="profile-dropdown-menu">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <div class="flex items-center">
                                        @if(auth()->user()->avatar_url)
                                            <img src="{{ auth()->user()->avatar_url }}" 
                                                 alt="{{ auth()->user()->username }}" 
                                                 class="w-10 h-10 rounded-full object-cover mr-3">
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center mr-3">
                                                <span class="text-md font-bold text-indigo-600">
                                                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                                                </span>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->username }}</p>
                                            <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <a href="{{ route('user.profile') }}" 
                                   class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-user-circle mr-3 text-gray-400 w-5 text-center"></i>
                                    My Profile
                                </a>
                                
                                <a href="{{ route('user.profile.edit') }}" 
                                   class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-cog mr-3 text-gray-400 w-5 text-center"></i>
                                    Settings
                                </a>
                                
                                <div class="border-t border-gray-100 my-1"></div>
                                
                                <a href="{{ route('logout') }}" 
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                   class="flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
                                    Logout
                                </a>
                            </div>
                        </div>
                    @else
                        {{-- LOGIN/REGISTER BUTTONS (Guest) --}}
                        <div class="hidden md:flex items-center space-x-4">
                            <button onclick="showAuthModal('login')" 
                                    class="text-sm font-medium text-gray-700 hover:text-[#a2916d]">
                                Login
                            </button>
                            <button onclick="showAuthModal('register')" 
                                    class="px-4 py-2 bg-[#a2916d] text-white text-sm font-medium rounded-lg hover:bg-[#8a7955] transition">
                                Sign Up
                            </button>
                        </div>
                    @endauth
                    
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden p-2 rounded-lg hover:bg-gray-100" id="mobile-menu-button">
                        <i class="fas fa-bars text-gray-600 text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        {{-- Mobile Menu --}}
        <div class="md:hidden hidden bg-gray-50 border-t border-gray-200" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1">
                @auth
                    {{-- MOBILE MENU FOR LOGGED IN USER --}}
                    <div class="px-3 py-2 flex items-center border-b mb-2">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" 
                                 alt="{{ auth()->user()->username }}" 
                                 class="w-10 h-10 rounded-full object-cover border border-gray-200 mr-3">
                        @else
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-[#a2916d]"></i>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ auth()->user()->username }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <a href="{{ route('user.dashboard') }}" 
                       class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                       <i class="fas fa-home mr-3"></i>Quotes
                    </a>
                    <a href="{{ route('user.explore') }}" 
                       class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                       <i class="fas fa-search mr-3"></i>Explore
                    </a>
                    <a href="{{ route('user.submit') }}" 
                       class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                       <i class="fas fa-upload mr-3"></i>Submit Contribution
                    </a>
                    
                    <div class="border-t border-gray-200 my-2"></div>
                    
                    <a href="{{ route('user.profile') }}" 
                       class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                       <i class="fas fa-user-circle mr-3"></i>My Profile
                    </a>
                    <a href="{{ route('user.profile.edit') }}" 
                       class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                       <i class="fas fa-cog mr-3"></i>Settings
                    </a>
                    <a href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="block px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50 hover:text-red-700">
                       <i class="fas fa-sign-out-alt mr-3"></i>Logout
                    </a>
                @else
                    {{-- MOBILE MENU FOR GUEST --}}
                    <div class="px-3 py-4 text-center">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Welcome to Kutipin</h3>
                        <p class="text-sm text-gray-600 mb-4">Login to access all features</p>
                        
                        <div class="space-y-3">
                            <button onclick="showAuthModal('login')"
                                    class="w-full py-3 bg-[#a2916d] text-white font-medium rounded-lg">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login
                            </button>
                            <button onclick="showAuthModal('register')"
                                    class="w-full py-3 border-2 border-[#a2916d] text-[#a2916d] font-medium rounded-lg">
                                <i class="fas fa-user-plus mr-2"></i>Sign Up
                            </button>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-grow">
        {{-- Notifikasi --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md flex items-center">
                <i class="fas fa-check-circle mr-3"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-md flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-md">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Please fix the following errors:</strong>
                </div>
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        
        {{-- Konten utama --}}
        <div class="">
            @yield('content')
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="footer-minimal mt-12 flex-shrink-0">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                {{-- Logo dan Copyright --}}
                <div class="flex items-center space-x-8 mb-4 md:mb-0">
                    <a href="{{ Auth::check() ? route('user.dashboard') : route('welcome') }}" class="flex items-center">
                        <img src="{{ asset('https://res.cloudinary.com/dq0kdch2r/image/upload/v1765085967/Asset_32x_1-removebg-preview_lwtx2m.png') }}" alt="Kutipin Logo" class="h-10 w-auto mr-2">
                    </a>
                </div>
                
                {{-- Copyright --}}
                <div class="mb-4 md:mb-0">
                    <span class="text-gray-500 text-sm font-medium">Kutipin © {{ date('Y') }}. All rights reserved.</span>
                </div>
                
                {{-- Navigasi Footer --}}
                <div class="flex space-x-6">
                    @auth
                        {{-- Footer nav untuk user login --}}
                        <a href="{{ route('user.dashboard') }}" class="text-gray-700 hover:text-gray-900 font-medium">Quotes</a>
                        <a href="{{ route('user.explore') }}" class="text-gray-700 hover:text-gray-900 font-medium">Explore</a>
                        <a href="{{ route('user.submit') }}" class="text-gray-700 hover:text-gray-900 font-medium">Submit</a>
                    @else
                        {{-- Footer nav untuk guest --}}
                        <button onclick="showAuthModal('login')" class="text-gray-700 hover:text-gray-900 font-medium">Login</button>
                        <button onclick="showAuthModal('register')" class="text-gray-700 hover:text-gray-900 font-medium">Sign Up</button>
                       
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Menu Toggle
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
            
            // Auto-hide notifications after 5 seconds
            setTimeout(function() {
                const notifications = document.querySelectorAll('.bg-green-100, .bg-red-100');
                notifications.forEach(notification => {
                    notification.style.transition = 'opacity 0.5s';
                    notification.style.opacity = '0';
                    setTimeout(() => notification.remove(), 500);
                });
            }, 5000);
            
            // Dropdown Toggle Functionality (hanya untuk user login)
            @auth
            function setupDropdown(buttonId, menuId, iconId) {
                const button = document.getElementById(buttonId);
                const menu = document.getElementById(menuId);
                const icon = document.getElementById(iconId);
                
                if (!button || !menu) return;
                
                // Toggle dropdown on button click
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = menu.classList.contains('dropdown-open');
                    
                    // Close all other dropdowns
                    document.querySelectorAll('.dropdown-open').forEach(openMenu => {
                        if (openMenu.id !== menuId) {
                            openMenu.classList.remove('dropdown-open');
                            openMenu.classList.add('hidden');
                        }
                    });
                    
                    // Toggle current dropdown
                    if (isOpen) {
                        menu.classList.remove('dropdown-open');
                        menu.classList.add('hidden');
                        if (icon) icon.style.transform = 'rotate(0deg)';
                    } else {
                        menu.classList.add('dropdown-open');
                        menu.classList.remove('hidden');
                        if (icon) icon.style.transform = 'rotate(180deg)';
                    }
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!button.contains(e.target) && !menu.contains(e.target)) {
                        menu.classList.remove('dropdown-open');
                        menu.classList.add('hidden');
                        if (icon) icon.style.transform = 'rotate(0deg)';
                    }
                });
                
                // Close dropdown when clicking inside dropdown links
                menu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', function() {
                        setTimeout(() => {
                            menu.classList.remove('dropdown-open');
                            menu.classList.add('hidden');
                            if (icon) icon.style.transform = 'rotate(0deg)';
                        }, 300);
                    });
                });
            }
            
            // Setup both dropdowns jika user login
            setupDropdown('submit-dropdown-button', 'submit-dropdown-menu', 'submit-dropdown-icon');
            setupDropdown('profile-dropdown-button', 'profile-dropdown-menu', 'profile-dropdown-icon');
            @endauth
            
            // Close dropdowns on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.dropdown-open').forEach(menu => {
                        menu.classList.remove('dropdown-open');
                        menu.classList.add('hidden');
                    });
                    
                    // Reset icons
                    document.querySelectorAll('.fas.fa-chevron-down').forEach(icon => {
                        icon.style.transform = 'rotate(0deg)';
                    });
                }
            });
            
            // Intercept protected links untuk guest
            @guest
            document.querySelectorAll('a[href*="user."], a[href*="dashboard"], a[href*="profile"], a[href*="submit"], a[href*="explore"]').forEach(link => {
                if (!link.href.includes('logout')) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (window.showAuthModal) {
                            showAuthModal('login');
                        }
                    });
                }
            });
            @endguest
        });
    </script>
    
    @stack('scripts')
</body>
</html>