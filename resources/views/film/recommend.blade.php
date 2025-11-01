<h4 class="section-title">🎯 Rekomendasi Berdasarkan Genre</h4>
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-5">
@foreach($films as $film)
    <a href="{{ route('film.detail', $film['id']) }}">
        <img src="https://image.tmdb.org/t/p/w300{{ $film['poster_path'] ?? '' }}" class="rounded shadow hover:scale-105 transition">
        <p>{{ $film['title'] }}</p>
    </a>
@endforeach
</div>
