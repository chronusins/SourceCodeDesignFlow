<nav x-data="{ open: false }" style="background: rgba(13, 0, 25, 0.85); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(139, 92, 246, 0.25); position: relative; z-index: 100;">
    <style>
        .admin-nav-link {
            color: #c4b5fd;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: color 0.2s;
            padding: 0.25rem 0;
            position: relative;
        }
        .admin-nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 2px;
            background: #8b5cf6;
            border-radius: 999px;
            transition: width 0.25s ease;
        }
        .admin-nav-link:hover { color: #fff; }
        .admin-nav-link:hover::after { width: 100%; }
        .admin-nav-link.active-link { color: #fff; }
        .admin-nav-link.active-link::after { width: 100%; }
    </style>

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo + Nav Links -->
            <div class="flex items-center gap-10">
                <a href="{{ route('services.index') }}" class="font-black text-xl tracking-tighter text-white">
                    DESIGN<span style="color:#8b5cf6">FLOW</span>
                </a>

                <!-- Desktop Nav Links -->
                <div class="hidden sm:flex items-center space-x-8">
                    @if(Auth::user()->hasRole('Admin'))
                        <a href="{{ route('dashboard') }}"
                           class="admin-nav-link {{ request()->routeIs('dashboard') ? 'active-link' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('services.index') }}"
                           class="admin-nav-link {{ request()->routeIs('services.*') ? 'active-link' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('orders.index') }}"
                           class="admin-nav-link {{ request()->routeIs('orders.*') ? 'active-link' : '' }}">
                            Orders
                        </a>
                        <a href="{{ route('logs.index') }}"
                           class="admin-nav-link {{ request()->routeIs('logs.*') ? 'active-link' : '' }}">
                            Activity Logs
                        </a>
                    @else
                        <a href="{{ route('services.index') }}"
                           class="admin-nav-link {{ request()->routeIs('services.*') ? 'active-link' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('orders.index') }}"
                           class="admin-nav-link {{ request()->routeIs('orders.*') ? 'active-link' : '' }}">
                            My Orders
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right: User Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold text-purple-200 hover:text-white focus:outline-none transition ease-in-out duration-150"
                                style="background: rgba(139,92,246,0.15); border: 1px solid rgba(139,92,246,0.3);">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            👤 {{ __('Profile') }}
                        </x-dropdown-link>

                        <div style="border-top: 1px solid rgba(139,92,246,0.2); margin: 4px 0;"></div>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    style="color: #fca5a5;">
                                🚪 {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-purple-300 hover:text-white hover:bg-purple-900/50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" style="background: rgba(20,0,50,0.97); border-top: 1px solid rgba(139,92,246,0.2);">
        <div class="pt-2 pb-3 space-y-1 px-4">
            @if(Auth::user()->hasRole('Admin'))
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('services.index')" :active="request()->routeIs('services.*')">
                    Home
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                    Orders
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('logs.index')" :active="request()->routeIs('logs.*')">
                    Activity Logs
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('services.index')" :active="request()->routeIs('services.*')">
                    Home
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                    My Orders
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-purple-800/50 px-4">
            <div class="mb-3">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-purple-300">{{ Auth::user()->email }}</div>
            </div>
            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
