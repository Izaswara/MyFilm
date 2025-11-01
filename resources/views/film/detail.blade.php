@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- DETAIL FILM --}}
    <div class="flex flex-col md:flex-row md:gap-8 gap-6 mb-10 animate-fadeIn">
        <img src="https://image.tmdb.org/t/p/w500{{ $film['poster_path'] ?? '' }}"
             alt="{{ $film['title'] ?? 'Poster' }}"
             class="w-full md:w-80 rounded-lg shadow-lg object-cover hover:scale-105 transition-transform duration-300">

        <div class="flex-1 min-w-0 animate-slideIn">
            <h2 class="text-3xl md:text-4xl font-extrabold text-red-600 mb-4">
                {{ $film['title'] ?? 'Tanpa Judul' }}
            </h2>

            <p class="text-gray-300 mb-1"><strong>Tanggal Rilis:</strong> {{ $film['release_date'] ?? '-' }}</p>
            <p class="text-gray-300 mb-1"><strong>Rating:</strong> ⭐ {{ $film['vote_average'] ?? '-' }}</p>
            <p class="text-gray-300 mb-1"><strong>Durasi:</strong> {{ $film['runtime'] ?? '-' }} menit</p>
            <p class="text-gray-300 mb-1"><strong>Genre:</strong>
                @if(!empty($film['genres']))
                    {{ implode(', ', array_column($film['genres'], 'name')) }}
                @else
                    -
                @endif
            </p>
            <p class="text-gray-300 mt-2"><strong>Deskripsi:</strong><br>{{ $film['overview'] ?? 'Tidak ada deskripsi.' }}</p>

            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('film.stream', $film['id']) }}"
                   class="bg-gradient-to-r from-red-600 to-red-800 text-white px-4 py-2 rounded-md font-semibold transition transform hover:scale-105 hover:from-red-500 hover:to-red-700">
                   ▶️ Tonton Trailer
                </a>
                <a href="{{ route('film.index') }}"
                   class="bg-gray-700 text-white px-4 py-2 rounded-md font-medium transition hover:bg-gray-600">
                   ⬅️ Kembali
                </a>
                <a href="{{ route('film.providers', $film['id']) }}"
                   class="bg-yellow-400 text-black px-4 py-2 rounded-md font-semibold transition hover:bg-yellow-300">
                   📺 Tonton / Streaming
                </a>
                @auth
                    @php
                        $isFav = \App\Models\Favorite::where('user_id', auth()->id())
                                  ->where('film_id', $film['id'])->exists();
                    @endphp
                    <button id="btn-favorite" data-film-id="{{ $film['id'] }}"
                        class="bg-yellow-400 text-black px-4 py-2 rounded-md font-semibold transition hover:bg-yellow-300">
                        {{ $isFav ? '⭐ Hapus dari Favorit' : '⭐ Tambahkan ke Favorit' }}
                    </button>
                @endauth
            </div>
        </div>
    </div>

    @auth
        @php
            \App\Models\History::updateOrCreate(
                ['user_id' => auth()->id(), 'film_id' => $film['id']],
                ['updated_at' => now()]
            );
        @endphp
    @endauth

    {{-- TIM PRODUKSI --}}
    @php
        $sutradara = collect($crew ?? [])->where('job','Director')->pluck('name')->unique()->implode(', ');
        $penulis = collect($crew ?? [])->where('job','Writer')->pluck('name')->unique()->implode(', ');
    @endphp
    <h4 class="text-xl font-bold text-white border-l-4 border-red-600 pl-3 mt-12 mb-4 animate-fadeIn">🎬 Tim Produksi</h4>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-300 mb-6">
        <p><strong>Sutradara:</strong> {{ $sutradara ?: 'Tidak diketahui' }}</p>
        <p><strong>Penulis Naskah:</strong> {{ $penulis ?: 'Tidak diketahui' }}</p>
    </div>

    {{-- PEMERAN --}}
    <h4 class="text-xl font-bold text-white border-l-4 border-red-600 pl-3 mt-8 mb-4 animate-fadeIn">👥 Pemeran Utama</h4>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        @forelse ($cast ?? [] as $actor)
            @if($loop->index < 12)
                <div class="bg-gray-900 rounded-lg overflow-hidden shadow-md hover:scale-105 transition transform">
                    <img src="https://image.tmdb.org/t/p/w300{{ $actor['profile_path'] ?? '' }}"
                         alt="{{ $actor['name'] }}"
                         class="w-full h-52 object-cover">
                    <div class="p-2 text-center">
                        <h6 class="text-white font-semibold text-sm truncate">{{ $actor['name'] }}</h6>
                        <p class="text-gray-400 text-xs">{{ $actor['character'] ?? '' }}</p>
                    </div>
                </div>
            @endif
        @empty
            <p class="text-gray-400">Tidak ada data pemeran.</p>
        @endforelse
    </div>

    {{-- REKOMENDASI --}}
    <h4 class="text-xl font-bold text-white border-l-4 border-red-600 pl-3 mt-12 mb-4 animate-fadeIn">🎞️ Rekomendasi Film Serupa</h4>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        @forelse ($rekomendasi ?? [] as $item)
            <a href="{{ route('film.detail', $item['id']) }}" class="block transform hover:scale-105 transition">
                <div class="bg-gray-900 rounded-lg overflow-hidden shadow-md">
                    <img src="https://image.tmdb.org/t/p/w300{{ $item['poster_path'] ?? '' }}"
                         alt="{{ $item['title'] }}" class="w-full h-52 object-cover">
                    <h6 class="text-white font-semibold text-sm text-center truncate p-1">
                        {{ \Illuminate\Support\Str::limit($item['title'],25) }}
                    </h6>
                </div>
            </a>
        @empty
            <p class="text-gray-400">Tidak ada rekomendasi film.</p>
        @endforelse
    </div>

    {{-- REVIEW --}}
    <h4 class="text-xl font-bold text-white border-l-4 border-red-600 pl-3 mt-12 mb-4 animate-fadeIn">📝 Ulasan</h4>
    @auth
    <form action="{{ route('reviews.store') }}" method="POST" class="mb-4 flex flex-col gap-2">
        @csrf
        <input type="hidden" name="film_id" value="{{ $film['id'] }}">
        <label>Rating:</label>
        <select name="rating" class="p-2 rounded-md text-black w-24">
            @for($i=1;$i<=5;$i++)
                <option value="{{ $i }}">{{ $i }} ⭐</option>
            @endfor
        </select>
        <textarea name="comment" placeholder="Tulis komentar..." class="p-2 rounded-md text-black w-full"></textarea>
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-red-700 transition w-fit">Kirim</button>
    </form>
    @endauth

    @forelse ($reviews ?? [] as $rev)
        <div class="mb-3 p-3 bg-gray-800 rounded-md text-gray-200">
            <strong>{{ $rev->user->name ?? 'Anonim' }}</strong> - {{ $rev->rating }} ⭐
            <p>{{ $rev->comment }}</p>
        </div>
    @empty
        <p class="text-gray-400">Belum ada ulasan.</p>
    @endforelse

</div>

@auth
<script>
document.getElementById('btn-favorite')?.addEventListener('click', function(){
    const filmId = this.dataset.filmId;
    fetch('{{ route("favorite.toggle") }}', {
        method:'POST',
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json'},
        body: JSON.stringify({film_id: filmId})
    }).then(res=>res.json()).then(data=>{
        this.innerText = data.status === 'added' ? '⭐ Hapus dari Favorit' : '⭐ Tambahkan ke Favorit';
        alert(data.status === 'added' ? 'Ditambahkan ke favorit!' : 'Dihapus dari favorit!');
    });
});
</script>
@endauth

{{-- Tailwind Animations --}}
<style>
@keyframes fadeIn { 0% {opacity:0; transform:translateY(10px);} 100% {opacity:1; transform:translateY(0);} }
@keyframes slideIn { 0% {opacity:0; transform:translateX(40px);} 100% {opacity:1; transform:translateX(0);} }
.animate-fadeIn { animation: fadeIn 0.8s ease forwards; }
.animate-slideIn { animation: slideIn 0.8s ease forwards; }
</style>
@endsection
