<nav x-data="{ open: false }" class="bg-white/70 backdrop-blur-sm dark:bg-gray-900/60 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center h-16 justify-between">
            <!-- Left: Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex items-center">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    <span class="ms-2 font-semibold text-lg text-gray-800 dark:text-gray-200">{{ config('app.name') }}</span>
                </a>
            </div>

            <!-- Center: Navigation links -->
                <div class="hidden lg:flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="text-gray-700 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white">Destinations</a>
                <a href="{{ route('events.index') }}" class="text-gray-700 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white">Events</a>
                <a href="#" class="text-gray-700 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white">Stories</a>
            </div>

            <!-- Right: tools & auth -->
            <div class="flex items-center gap-3">
                <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800">
                    <!-- Search Icon -->
                    <svg class="w-5 h-5 text-gray-700 dark:text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18.5a7.5 7.5 0 006.15-3.85z" />
                    </svg>
                </button>

                <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800">
                    <!-- Theme / Moon Icon -->
                    <svg class="w-5 h-5 text-gray-700 dark:text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                    </svg>
                </button>

                @guest
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-200 hidden md:inline">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-block px-4 py-1.5 bg-blue-600 text-white rounded-md text-sm">Sign Up</a>
                    @endif
                @else
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-900 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.dashboard')">{{ __('Profile') }}</x-dropdown-link>

                                <button type="button" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" onclick="document.getElementById('logout-modal').classList.remove('hidden')">{{ __('Log Out') }}</button>
                        </x-slot>
                    </x-dropdown>
                @endguest

                <!-- Mobile hamburger -->
                <div class="-me-2 flex items-center lg:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('partials.logout-modal')
    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
        @csrf
    </form>

    <!-- Responsive Navigation Menu (unchanged) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('events.index')" :active="request()->routeIs('events.*')">{{ __('Events') }}</x-responsive-nav-link>
            @auth
            <x-responsive-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.*')">{{ __('Bookings') }}</x-responsive-nav-link>
            @endauth
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                @auth
                    <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                @else
                    <div class="font-medium text-base text-gray-800 dark:text-gray-200">Guest</div>
                    <div class="font-medium text-sm text-gray-500">
                        <a href="{{ route('login') }}" class="underline">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 underline">Register</a>
                        @endif
                    </div>
                @endauth
            </div>

            <div class="mt-3 space-y-1">
                @auth
                    <x-responsive-nav-link :href="route('profile.dashboard')">{{ __('Profile') }}</x-responsive-nav-link>
                    <button class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" onclick="document.getElementById('logout-modal').classList.remove('hidden')">{{ __('Log Out') }}</button>
                @else
                    <x-responsive-nav-link :href="route('login')">{{ __('Log in') }}</x-responsive-nav-link>
                    @if (Route::has('register'))
                        <x-responsive-nav-link :href="route('register')">{{ __('Register') }}</x-responsive-nav-link>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>
