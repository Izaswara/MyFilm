<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links Horizontal -->
                <div class="hidden space-x-6 sm:flex ml-10">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('film.index')" :active="request()->routeIs('film.index')">
                        {{ __('Film') }}
                    </x-nav-link>
                    <x-nav-link :href="route('film.popular')" :active="request()->routeIs('film.popular')">
                        {{ __('Populer') }}
                    </x-nav-link>
                    <x-nav-link :href="route('film.random')" :active="request()->routeIs('film.random')">
                        🎲 Film Acak
                    </x-nav-link>
                    <x-nav-link :href="route('film.trending')" :active="request()->routeIs('film.trending')">
                        🔥 Trending
                    </x-nav-link>
                    <x-nav-link :href="route('film.upcoming')" :active="request()->routeIs('film.upcoming')">
                        ⏳ Coming Soon
                    </x-nav-link>

                    @auth
                        <x-nav-link :href="route('favorite.index')" :active="request()->routeIs('favorite.index')">
                            ⭐ Favorit
                        </x-nav-link>
                        <x-nav-link :href="route('history.index')" :active="request()->routeIs('history.index')">
                            🎬 Riwayat Tontonan
                        </x-nav-link>
                    @endauth

                    <!-- Search Form Desktop -->
                    <form action="{{ route('film.search') }}" method="GET" class="ml-6 flex">
                        <input type="text" name="q" placeholder="Cari film..."
                               class="px-2 py-1 rounded-l-md border border-gray-300 focus:outline-none">
                        <button type="submit"
                                class="px-3 py-1 bg-red-600 text-white rounded-r-md hover:bg-red-700">Cari</button>
                    </form>
                </div>
            </div>

            <!-- Auth / Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white me-4">
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}"
                        class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                        {{ __('Register') }}
                    </a>
                @endauth
            </div>

            <!-- Hamburger (mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('film.index')" :active="request()->routeIs('film.index')">
                {{ __('Film') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('film.popular')" :active="request()->routeIs('film.popular')">
                {{ __('Populer') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('film.random')" :active="request()->routeIs('film.random')">
                🎲 Film Acak
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('film.trending')" :active="request()->routeIs('film.trending')">
                🔥 Trending
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('film.upcoming')" :active="request()->routeIs('film.upcoming')">
                ⏳ Coming Soon
            </x-responsive-nav-link>

            <!-- Search Form Mobile -->
            <form action="{{ route('film.search') }}" method="GET" class="px-3 py-2">
                <input type="text" name="q" placeholder="Cari film..."
                       class="w-full px-2 py-1 rounded-l-md border border-gray-300 focus:outline-none">
                <button type="submit" class="w-full mt-1 px-3 py-1 bg-red-600 text-white rounded-r-md hover:bg-red-700">Cari</button>
            </form>

            @auth
                <x-responsive-nav-link :href="route('favorite.index')" :active="request()->routeIs('favorite.index')">
                    ⭐ Favorit
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('history.index')" :active="request()->routeIs('history.index')">
                    🎬 Riwayat Tontonan
                </x-responsive-nav-link>

                <!-- Logout Mobile -->
                <form method="POST" action="{{ route('logout') }}" class="px-3 py-2">
                    @csrf
                    <button type="submit" class="w-full text-left text-red-600 hover:text-red-800">Log Out</button>
                </form>
            @else
                <x-responsive-nav-link :href="route('login')" :active="request()->routeIs('login')">
                    Login
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')" :active="request()->routeIs('register')">
                    Register
                </x-responsive-nav-link>
            @endauth
        </div>
    </div>
</nav>
