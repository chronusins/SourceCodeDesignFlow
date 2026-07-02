<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'DesignFlow') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,600,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(135deg, #0d0019 0%, #1e0040 55%, #2d0060 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }
        .nav-glass {
            background: rgba(13, 0, 25, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(139, 92, 246, 0.25);
            position: relative;
            z-index: 100;
        }
        .nav-link {
            color: #c4b5fd;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: color 0.2s;
            padding: 0.25rem 0;
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #8b5cf6;
            border-radius: 999px;
            transition: width 0.25s ease;
        }
        .nav-link:hover { color: #fff; }
        .nav-link:hover::after { width: 100%; }
        .nav-link.active { color: #fff; }
        .nav-link.active::after { width: 100%; }
        .card-glass {
            background: rgba(45, 27, 105, 0.45);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 92, 246, 0.35);
        }
        .btn-primary {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            transition: all 0.2s ease;
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.4);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            box-shadow: 0 0 30px rgba(139, 92, 246, 0.6);
            transform: translateY(-1px);
        }
        .service-card {
            background: rgba(45, 27, 105, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(139, 92, 246, 0.3);
            transition: all 0.3s ease;
        }
        .service-card:hover {
            border-color: rgba(139, 92, 246, 0.7);
            transform: translateY(-6px);
            box-shadow: 0 20px 60px rgba(124, 58, 237, 0.3);
        }
        .price-badge {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
        }
        .hero-accent { color: #8b5cf6; }
        .text-muted { color: #c4b5fd; }
        .divider { background: rgba(139,92,246,0.35); }

        /* Mobile nav */
        .mobile-menu { display: none; }
        .mobile-menu.open { display: block; }
    </style>
</head>
<body class="antialiased text-white">

    <!-- Navigation -->
    <nav class="nav-glass" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <!-- Logo -->
                <a href="{{ route('services.index') }}" class="font-black text-2xl tracking-tighter">
                    DESIGN<span class="hero-accent">FLOW</span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden sm:flex items-center space-x-8">
                    <a href="{{ route('services.index') }}"
                       class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                        Home
                    </a>

                    @auth
                        @if(Auth::user()->hasRole('Admin'))
                            {{-- Admin: go to dashboard (orders) --}}
                            <a href="{{ route('dashboard') }}"
                               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                Dashboard
                            </a>
                        @else
                            {{-- User --}}
                            <a href="{{ route('orders.index') }}"
                               class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                                My Orders
                            </a>
                        @endif

                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold text-purple-200 hover:text-white transition"
                                    style="background: rgba(139,92,246,0.15); border: 1px solid rgba(139,92,246,0.3);">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-48 rounded-xl shadow-2xl overflow-hidden z-[200]"
                                 style="background: rgba(30,0,64,0.97); border: 1px solid rgba(139,92,246,0.4);"
                                 @click="open = false"
                                 style="display:none;">
                                <a href="{{ route('profile.edit') }}"
                                   class="block px-4 py-3 text-sm font-semibold text-purple-200 hover:text-white hover:bg-purple-900/40 transition">
                                    👤 Profile
                                </a>
                                <div style="border-top: 1px solid rgba(139,92,246,0.2);"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left px-4 py-3 text-sm font-semibold text-red-300 hover:text-red-200 hover:bg-red-900/20 transition">
                                        🚪 Log Out
                                    </button>
                                </form>
                            </div>
                        </div>

                    @else
                        <!-- Guest -->
                        <a href="{{ route('login') }}" class="nav-link">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="btn-primary px-5 py-2 rounded-full text-sm font-bold uppercase tracking-wider">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Mobile Hamburger -->
                <button @click="open = !open"
                        class="sm:hidden p-2 rounded-lg text-purple-300 hover:text-white transition"
                        style="background: rgba(139,92,246,0.1);">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="sm:hidden px-4 pb-4 pt-2 space-y-1"
             style="background: rgba(20,0,50,0.97); border-top: 1px solid rgba(139,92,246,0.2);"
             style="display:none;">

            <a href="{{ route('services.index') }}" class="block py-2 px-3 rounded-lg font-semibold text-purple-200 hover:text-white hover:bg-purple-900/30 transition">Home</a>

            @auth
                @if(Auth::user()->hasRole('Admin'))
                    <a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded-lg font-semibold text-purple-200 hover:text-white hover:bg-purple-900/30 transition">Dashboard</a>
                @else
                    <a href="{{ route('orders.index') }}" class="block py-2 px-3 rounded-lg font-semibold text-purple-200 hover:text-white hover:bg-purple-900/30 transition">My Orders</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="block py-2 px-3 rounded-lg font-semibold text-purple-200 hover:text-white hover:bg-purple-900/30 transition">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left py-2 px-3 rounded-lg font-semibold text-red-300 hover:text-red-200 hover:bg-red-900/20 transition">Log Out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block py-2 px-3 rounded-lg font-semibold text-purple-200 hover:text-white hover:bg-purple-900/30 transition">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="block py-2 px-3 rounded-lg font-bold text-white transition" style="background: linear-gradient(135deg,#7c3aed,#6d28d9);">Register</a>
                @endif
            @endauth
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <footer style="background: rgba(13,0,25,0.9); border-top: 1px solid rgba(139,92,246,0.2);" class="text-purple-300 py-10 mt-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="font-black text-2xl tracking-tighter text-white mb-2">
                DESIGN<span class="hero-accent">FLOW</span>
            </div>
            <p class="text-sm text-purple-400 mb-1">Premium Graphic Design Services At Your Fingertips</p>
            <p class="text-xs text-purple-600 mt-4">&copy; {{ date('Y') }} DesignFlow. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
