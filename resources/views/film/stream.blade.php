@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-white">

    <!-- Bagian Atas -->
    <div class="flex flex-col md:flex-row gap-8 animate-fadeIn">
        <!-- Poster -->
        <div class="md:w-1/3">
            <img src="https://image.tmdb.org/t/p/w500{{ $film['poster_path'] ?? '' }}"
                 alt="{{ $film['title'] ?? 'Poster' }}"
                 class="rounded-xl shadow-xl w-full transition-transform duration-300 hover:scale-105 hover:shadow-2xl">
        </div>

        <!-- Info Film -->
        <div class="md:w-2/3 space-y-2">
            <h1 class="text-4xl font-bold mb-2 text-red-500">{{ $film['title'] ?? 'Tanpa Judul' }}</h1>
            <p class="text-gray-400">📅 {{ $film['release_date'] ?? '-' }} | ⭐ {{ $film['vote_average'] ?? '-' }}/10</p>

            <p class="text-gray-300 text-justify">{{ $film['overview'] ?? 'Deskripsi tidak tersedia.' }}</p>

            <!-- Genre -->
            @if (!empty($film['genres']))
                <div class="mb-3">
                    <strong>Genre:</strong>
                    @foreach ($film['genres'] as $genre)
                        <span class="inline-block bg-blue-600 text-white text-xs px-2 py-1 rounded-full mr-1 mt-1">
                            {{ $genre['name'] }}
                        </span>
                    @endforeach
                </div>
            @endif

            <a href="{{ route('film.detail', $film['id']) }}"
               class="inline-block mt-4 px-5 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg text-white transition duration-300 transform hover:scale-105">
                ← Kembali ke Detail
            </a>
        </div>
    </div>

    <!-- Trailer -->
    <div class="mt-12 animate-slideUp">
        <h2 class="text-2xl font-semibold mb-4">🎬 Trailer</h2>
        @if (!empty($trailerKey))
            <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-gray-700 group">
                <iframe width="100%" height="500"
                        src="https://www.youtube.com/embed/{{ $trailerKey }}?autoplay=1&mute=0"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        class="transition-transform duration-300 group-hover:scale-[1.02]">
                </iframe>
            </div>
        @else
            <p class="text-gray-400 italic">Trailer tidak tersedia untuk film ini.</p>
        @endif
    </div>

    <!-- Rekomendasi -->
    @if (!empty($rekomendasi))
        <div class="mt-12 animate-fadeInSlow">
            <h2 class="text-2xl font-semibold mb-4">🎞️ Film Serupa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-5">
                @foreach ($rekomendasi as $rec)
                    @php
                        $poster = $rec['poster_path']
                            ? 'https://image.tmdb.org/t/p/w500'.$rec['poster_path']
                            : 'https://via.placeholder.com/300x450?text=No+Image';
                    @endphp
                    <div class="bg-gray-800 rounded-lg overflow-hidden shadow hover:scale-105 hover:shadow-xl transition-all duration-300">
                        <a href="{{ route('film.stream', $rec['id']) }}">
                            <img src="{{ $poster }}" alt="{{ $rec['title'] ?? 'Film' }}" class="w-full h-72 object-cover">
                            <div class="p-2 text-center">
                                <h3 class="text-sm font-semibold truncate">{{ $rec['title'] ?? 'Tanpa Judul' }}</h3>
                                <p class="text-xs text-gray-400 mt-1">⭐ {{ $rec['vote_average'] ?? '-' }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn { animation: fadeIn 0.8s ease-out forwards; }
.animate-slideUp { animation: slideUp 1s ease-out forwards; }
.animate-fadeInSlow { animation: fadeIn 1.5s ease-out forwards; }
</style>
@endsection
