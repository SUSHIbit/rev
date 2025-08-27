<nav class="bg-white border-b border-slate-200 sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo and Search -->
            <div class="flex items-center flex-1">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-slate-900 hover:text-slate-700 transition-colors">
                        ☕ CafeReview
                    </a>
                </div>

                <!-- Desktop Search Bar -->
                <div class="hidden sm:block ml-8 flex-1 max-w-lg">
                    <x-search-bar />
                </div>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">
                @auth
                    <!-- Authenticated User Menu -->
                    <a href="{{ route('dashboard') }}" 
                       class="text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors">
                        Dashboard
                    </a>
                    
                    <a href="{{ route('cafes.index') }}" 
                       class="text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors">
                        Discover Cafes
                    </a>

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen" 
                                class="flex items-center text-sm font-medium text-slate-700 hover:text-slate-900 focus:outline-none transition-colors">
                            <div class="w-8 h-8 bg-slate-200 rounded-full flex items-center justify-center mr-2">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span>{{ auth()->user()->name }}</span>
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>

                        <div x-show="userMenuOpen" 
                             @click.away="userMenuOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-1 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-1 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50">
                            
                            <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    My Profile
                                </div>
                            </a>
                            
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Settings
                                </div>
                            </a>
                            
                            <hr class="my-1">
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Sign Out
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Guest Navigation -->
                    <a href="{{ route('cafes.index') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors">
                        Discover Cafes
                    </a>
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 text-sm font-medium transition-colors">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary btn-sm">
                        Sign Up
                    </a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="sm:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-600 hover:text-slate-900 p-2">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Search Bar -->
        <div class="sm:hidden pb-4">
            <x-search-bar />
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-1 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="transform opacity-1 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="sm:hidden bg-white border-t border-slate-200 shadow-sm">
        <div class="px-4 pt-2 pb-3 space-y-1">
            @auth
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-slate-700 hover:text-slate-900 font-medium">
                    Dashboard
                </a>
                <a href="{{ route('cafes.index') }}" class="block px-3 py-2 text-slate-700 hover:text-slate-900 font-medium">
                    Discover Cafes
                </a>
                <a href="#" class="block px-3 py-2 text-slate-700 hover:text-slate-900 font-medium">
                    My Profile
                </a>
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-slate-700 hover:text-slate-900 font-medium">
                    Settings
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 text-red-600 hover:text-red-800 font-medium">
                        Sign Out
                    </button>
                </form>
            @else
                <a href="{{ route('cafes.index') }}" class="block px-3 py-2 text-slate-700 hover:text-slate-900 font-medium">
                    Discover Cafes
                </a>
                <a href="{{ route('login') }}" class="block px-3 py-2 text-slate-700 hover:text-slate-900 font-medium">
                    Login
                </a>
                <a href="{{ route('register') }}" class="block px-3 py-2 text-slate-700 hover:text-slate-900 font-medium">
                    Sign Up
                </a>
            @endauth
        </div>
    </div>
</nav>