<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MyFilm') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- TailwindCSS & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Vite Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            scroll-behavior: smooth;
            background-color: #0d0d0d;
            color: #fff;
        }
        a { text-decoration: none; }
        main { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.8s ease forwards; }
    </style>
</head>

<body class="font-sans antialiased overflow-x-hidden">
<div class="min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-gray-900 px-4 sm:px-6 lg:px-8 py-4 shadow-md flex items-center justify-between relative z-50">
        {{-- Brand --}}
        <a href="{{ route('film.index') }}" class="text-2xl font-bold text-red-600 animate-fade-in">{{ config('app.name', 'MyFilm') }}</a>

        {{-- Hamburger Mobile --}}
        <div class="sm:hidden">
            <button id="menu-btn" class="text-gray-300 focus:outline-none">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>

        {{-- Navbar Desktop --}}
        <ul class="hidden sm:flex space-x-6 items-center">
            <li><a href="{{ route('film.index') }}" class="nav-link {{ request()->routeIs('film.index') ? 'active text-red-500' : 'text-gray-300' }}">Home</a></li>
            <li><a href="{{ route('film.trending') }}" class="nav-link {{ request()->routeIs('film.trending') ? 'active text-red-500' : 'text-gray-300' }}">Trending</a></li>
            <li><a href="{{ route('film.popular') }}" class="nav-link {{ request()->routeIs('film.popular') ? 'active text-red-500' : 'text-gray-300' }}">Popular</a></li>
            <li><a href="{{ route('film.upcoming') }}" class="nav-link {{ request()->routeIs('film.upcoming') ? 'active text-red-500' : 'text-gray-300' }}">Coming Soon</a></li>
            @auth
                <li><a href="{{ route('history.index') }}" class="nav-link {{ request()->routeIs('history.index') ? 'active text-red-500' : 'text-gray-300' }}">History</a></li>
                <li><a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active text-red-500' : 'text-gray-300' }}">Profile</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 px-3 py-1 rounded hover:bg-red-700 transition text-white">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}" class="nav-link text-gray-300 hover:text-red-500 transition">Login</a></li>
                <li><a href="{{ route('register') }}" class="nav-link text-gray-300 hover:text-red-500 transition">Register</a></li>
            @endauth
        </ul>
    </nav>

    {{-- Sidebar Mobile --}}
    <div id="mobile-menu" class="fixed top-0 right-0 h-full w-64 bg-gray-900 shadow-lg transform translate-x-full transition-transform duration-300 z-50 flex flex-col p-6 space-y-6 sm:hidden">
        <button id="close-btn" class="self-end text-gray-300 mb-4 focus:outline-none"><i class="fa-solid fa-xmark text-2xl"></i></button>

        <a href="{{ route('film.index') }}" class="nav-link {{ request()->routeIs('film.index') ? 'text-red-500' : 'text-gray-300' }}">Home</a>
        <a href="{{ route('film.trending') }}" class="nav-link {{ request()->routeIs('film.trending') ? 'text-red-500' : 'text-gray-300' }}">Trending</a>
        <a href="{{ route('film.popular') }}" class="nav-link {{ request()->routeIs('film.popular') ? 'text-red-500' : 'text-gray-300' }}">Popular</a>
        <a href="{{ route('film.upcoming') }}" class="nav-link {{ request()->routeIs('film.upcoming') ? 'text-red-500' : 'text-gray-300' }}">Coming Soon</a>
        @auth
            <a href="{{ route('history.index') }}" class="nav-link {{ request()->routeIs('history.index') ? 'text-red-500' : 'text-gray-300' }}">History</a>
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'text-red-500' : 'text-gray-300' }}">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-600 w-full py-2 rounded hover:bg-red-700 transition text-white flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="nav-link text-gray-300">Login</a>
            <a href="{{ route('register') }}" class="nav-link text-gray-300">Register</a>
        @endauth
    </div>

    {{-- Page Heading --}}
    @hasSection('header')
        <header class="bg-gray-900 shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 animate-fade-in">
                @yield('header')
            </div>
        </header>
    @elseif (isset($header))
        <header class="bg-gray-900 shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 animate-fade-in">
                {{ $header }}
            </div>
        </header>
    @endif

    {{-- Page Content --}}
    <main class="flex-grow py-8 px-4 sm:px-6 lg:px-8">
        @isset($slot)
            {{ $slot }}
        @endisset
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-400 py-6 mt-auto text-center">
        &copy; {{ date('Y') }} {{ config('app.name', 'MyFilm') }}. All rights reserved.
    </footer>

</div>

{{-- Script Sidebar --}}
<script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeBtn = document.getElementById('close-btn');

    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.remove('translate-x-full');
        mobileMenu.classList.add('translate-x-0');
    });

    closeBtn.addEventListener('click', () => {
        mobileMenu.classList.remove('translate-x-0');
        mobileMenu.classList.add('translate-x-full');
    });
</script>
</body>
</html>
