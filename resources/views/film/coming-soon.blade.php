@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6 text-center text-red-600 animate-fade-in">
        🎬 Film yang Akan Datang
    </h1>

    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('film.search') }}" class="mb-8 flex justify-center">
        <input type="text"
               name="q"
               placeholder="Cari film..."
               value="{{ request('q') }}"
               class="border border-gray-300 p-2 w-1/2 rounded-l-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 transition">
        <button type="submit"
                class="bg-red-600 text-white px-5 rounded-r-lg hover:bg-red-700 transition duration-300 transform hover:scale-105">
            🔍 Cari
        </button>
    </form>

    @if(!isset($films) || empty($films))
        <p class="text-center text-gray-500 text-lg animate-fade-in">Belum ada film yang akan datang.</p>
    @else
        <div id="filmGrid" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 opacity-0 animate-fade-up">
            @foreach($films as $film)
                @php
                    $title = $film['title'] ?? 'Tanpa Judul';
                    $poster = $film['poster_path'] ?? null;
                    $posterUrl = $poster
                        ? 'https://image.tmdb.org/t/p/w500'.$poster
                        : 'https://via.placeholder.com/300x450?text=No+Image';
                    $releaseDate = $film['release_date'] ?? 'Segera Hadir';
                    $rating = $film['vote_average'] ?? null;
                @endphp
                <div class="relative group cursor-pointer rounded-xl overflow-hidden shadow-lg transform transition duration-300 hover:scale-105">
                    <img src="{{ $posterUrl }}" alt="{{ $title }}" class="w-full h-72 object-cover rounded-xl brightness-75 group-hover:brightness-100 transition">

                    <div class="absolute inset-0 flex flex-col justify-end p-4 opacity-0 group-hover:opacity-100 transition">
                        <h2 class="text-white font-bold text-lg line-clamp-2">{{ $title }}</h2>
                        @if($rating)
                        <span class="inline-block bg-yellow-400 text-black font-semibold text-sm px-2 py-1 rounded mt-1">⭐ {{ $rating }}</span>
                        @endif
                        <span class="inline-block bg-red-600 text-white font-semibold text-sm px-2 py-1 rounded mt-1">📅 {{ $releaseDate }}</span>
                        <a href="{{ route('film.detail', $film['id']) }}"
                           class="mt-2 bg-gradient-to-r from-red-500 to-red-700 text-white py-2 text-center rounded-lg font-medium hover:from-blue-600 hover:to-blue-800 transition duration-300 block">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
@keyframes fadeIn { from {opacity:0;transform:translateY(10px);} to {opacity:1;transform:translateY(0);} }
@keyframes fadeUp { from {opacity:0;transform:translateY(20px);} to {opacity:1;transform:translateY(0);} }
.animate-fade-in { animation: fadeIn 0.8s ease forwards; }
.animate-fade-up { animation: fadeUp 0.8s ease forwards; }

/* line-clamp untuk judul panjang */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
@endsection
