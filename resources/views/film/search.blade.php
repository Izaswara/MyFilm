@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6 text-center text-red-600 animate-fade-in">🔍 Hasil Pencarian: "{{ $query }}"</h1>

    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('film.search') }}" class="mb-8 flex justify-center">
        <input type="text"
               name="q"
               placeholder="Cari film..."
               value="{{ request('q') ?? $query }}"
               class="border border-gray-300 p-2 w-1/2 rounded-l-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 transition">
        <button type="submit"
                class="bg-red-600 text-white px-5 rounded-r-lg hover:bg-red-700 transition duration-300 transform hover:scale-105">
            🔍 Cari
        </button>
    </form>

    @if(count($results) === 0)
        <p class="text-center text-gray-500 text-lg animate-fade-in">Tidak ditemukan film dengan kata kunci "{{ $query }}".</p>
    @else
        <div id="filmGrid" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 opacity-0 animate-fade-up">
            @foreach($results as $film)
                @php
                    $title = $film['title'] ?? 'No Title';
                    $poster = $film['poster_path'] ?? null;
                    $posterUrl = $poster ? 'https://image.tmdb.org/t/p/w500'.$poster : 'https://via.placeholder.com/300x450?text=No+Image';
                @endphp
                <div class="bg-white rounded-xl shadow-md hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 hover:scale-105 overflow-hidden flex flex-col">
                    <img src="{{ $posterUrl }}" alt="{{ $title }}" class="rounded-t-xl h-72 w-full object-cover">
                    <div class="p-4 flex flex-col flex-grow">
                        <h2 class="font-semibold text-lg mb-1 text-gray-800 line-clamp-1">{{ $title }}</h2>
                        <p class="text-sm text-gray-600 mb-3">⭐ {{ $film['vote_average'] ?? '-' }}</p>
                        <a href="{{ route('film.detail', $film['id']) }}"
                           class="mt-auto bg-gradient-to-r from-red-500 to-red-700 text-white py-2 text-center rounded-lg font-medium hover:from-red-600 hover:to-red-800 transition duration-300 transform hover:scale-105">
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
</style>
@endsection
