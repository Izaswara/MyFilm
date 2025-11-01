@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight text-center sm:text-left animate-fade-in">
    {{ __('Riwayat Tontonan') }}
</h2>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">

    @if(count($films) === 0)
        <p class="text-center text-gray-400 text-lg mt-10 animate-fade-in">Belum ada riwayat tontonan.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($films as $film)
                @php
                    $posterUrl = $film['poster_path'] ? 'https://image.tmdb.org/t/p/w500'.$film['poster_path'] : 'https://via.placeholder.com/300x450?text=No+Image';
                    $title = $film['title'] ?? 'Tanpa Judul';
                @endphp
                <div class="bg-gray-800 rounded-xl overflow-hidden shadow-lg transform transition duration-300 hover:scale-105 hover:shadow-2xl animate-fade-up">
                    <div class="relative group">
                        <img src="{{ $posterUrl }}" alt="{{ $title }}" class="w-full h-72 object-cover rounded-t-xl transition duration-300 group-hover:opacity-90">
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30 opacity-0 group-hover:opacity-100 transition duration-300">
                            <a href="{{ route('film.detail', $film['id']) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold shadow-lg transition transform hover:scale-105">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-white font-bold text-lg line-clamp-2">{{ $title }}</h3>
                        <p class="text-gray-400 mt-1">{{ $film['release_date'] ?? '-' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Animasi Tailwind Custom --}}
<style>
@keyframes fadeIn { from {opacity:0; transform:translateY(10px);} to {opacity:1; transform:translateY(0);} }
@keyframes fadeUp { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
.animate-fade-in { animation: fadeIn 0.8s ease forwards; }
.animate-fade-up { animation: fadeUp 0.8s ease forwards; }
</style>
@endsection
