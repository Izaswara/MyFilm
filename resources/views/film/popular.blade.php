@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-black text-white py-10 px-5">

    {{-- Judul Halaman --}}
    <h1 class="text-4xl md:text-5xl font-extrabold text-center mb-10 text-red-500 tracking-wide animate-fade-down">
        🔥 Film Populer Minggu Ini
    </h1>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('film.search') }}"
          class="mb-10 flex justify-center items-center animate-fade-in">
        <input type="text"
               name="q"
               placeholder="Cari film populer..."
               value="{{ request('q') }}"
               class="w-2/3 md:w-1/3 p-3 rounded-l-full text-gray-900 focus:ring-2 focus:ring-red-500 outline-none transition">
        <button type="submit"
                class="bg-gradient-to-r from-red-600 to-pink-700 text-white px-6 py-3 rounded-r-full font-semibold hover:from-red-700 hover:to-pink-800 transform hover:scale-105 transition">
            🔍 Cari
        </button>
    </form>

    {{-- Daftar Film --}}
    @if(count($films) === 0)
        <p class="text-center text-gray-400 text-lg animate-fade-in">Tidak ada film populer saat ini.</p>
    @else
        <div id="filmGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8 animate-fade-up">
            @foreach($films as $film)
                @php
                    $title = $film['title'] ?? 'No Title';
                    $poster = $film['poster_path'] ?? null;
                    $posterUrl = $poster ? 'https://image.tmdb.org/t/p/w500'.$poster : 'https://via.placeholder.com/300x450?text=No+Image';
                @endphp

                {{-- Card Film --}}
                <div class="group relative bg-gray-900 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
                    <img src="{{ $posterUrl }}" alt="{{ $title }}" class="w-full h-80 object-cover group-hover:opacity-75 transition duration-300">

                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 p-4 flex flex-col justify-end">
                        <h2 class="text-lg font-bold mb-1">{{ $title }}</h2>
                        <p class="text-sm text-gray-300 mb-3">⭐ {{ $film['vote_average'] ?? '-' }}</p>
                        <a href="{{ route('film.detail', $film['id']) }}"
                           class="bg-gradient-to-r from-red-600 to-pink-700 text-white py-2 px-3 rounded-lg text-center font-semibold hover:from-red-700 hover:to-pink-800 transition duration-300">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Animasi CSS --}}
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in { animation: fadeIn 1s ease forwards; }
.animate-fade-down { animation: fadeDown 1s ease forwards; }
.animate-fade-up { animation: fadeIn 1.2s ease forwards; }

/* Hover Glow Effect */
.group:hover {
    box-shadow: 0 0 20px rgba(255, 0, 80, 0.3);
    transition: all 0.4s ease;
}
</style>
@endsection
