@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Judul Halaman --}}
    <h1 class="text-4xl md:text-5xl font-extrabold text-red-600 text-center mb-8 animate-fade-in">
        🔥 Film Populer Minggu Ini
    </h1>

    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('film.search') }}" class="mb-8 flex flex-col sm:flex-row justify-center items-center gap-2 w-full px-2 md:px-0">
        <input type="text"
               name="q"
               placeholder="Cari film populer..."
               value="{{ request('q') }}"
               class="w-full sm:w-80 md:w-1/2 lg:w-1/2 p-3 rounded-l-lg border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition duration-300">

        <button type="submit"
                class="w-full sm:w-auto mt-2 sm:mt-0 bg-red-600 text-white px-6 py-3 rounded-r-lg font-semibold hover:bg-red-700 transition transform hover:scale-105 duration-300">
            🔍 Cari
        </button>
    </form>

    {{-- Grid Film --}}
    @if(count($films) === 0)
        <p class="text-center text-gray-500 text-lg animate-fade-in">Tidak ada film populer saat ini.</p>
    @else
        <div id="filmGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($films as $film)
                @php
                    $title = $film['title'] ?? 'No Title';
                    $poster = $film['poster_path'] ?? null;
                    $posterUrl = $poster ? 'https://image.tmdb.org/t/p/w500'.$poster : 'https://via.placeholder.com/300x450?text=No+Image';
                @endphp

                <div class="group relative bg-gray-900 rounded-xl shadow-lg overflow-hidden cursor-pointer transform transition duration-500 hover:scale-105 hover:shadow-2xl">
                    <img src="{{ $posterUrl }}" alt="{{ $title }}"
                         class="w-full h-72 md:h-80 object-cover rounded-t-xl transition-transform duration-500 group-hover:scale-110">

                    {{-- Overlay info --}}
                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition duration-500 flex flex-col justify-end p-4">
                        <h2 class="text-white font-bold text-lg md:text-xl line-clamp-1 mb-1">{{ $title }}</h2>
                        <p class="text-yellow-400 font-semibold mb-3">⭐ {{ $film['vote_average'] ?? '-' }}</p>
                        <a href="{{ route('film.detail', $film['id']) }}"
                           class="bg-gradient-to-r from-red-500 to-red-700 text-white py-2 text-center rounded-lg font-medium hover:from-red-600 hover:to-red-800 transition transform hover:scale-105">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Tailwind Animations --}}
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fadeIn 0.8s ease forwards;
}
</style>

{{-- Lazy fade-in saat scroll --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('#filmGrid > div');
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(card => observer.observe(card));
});
</script>
@endsection
