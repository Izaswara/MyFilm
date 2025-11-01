@extends('layouts.app')

@section('content')
<style>
    body { background-color: #0d0d0d; color: #fff; }
    .section-title { font-size:1.4rem; font-weight:700;color:#fff;margin:50px 0 25px;border-left:5px solid #e50914;padding-left:12px; }
    .provider-card { background:#1a1a1a; border-radius:12px; overflow:hidden; text-align:center; padding:20px; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor:pointer; }
    .provider-card:hover { transform:scale(1.05); box-shadow:0 6px 20px rgba(229,9,20,0.3); }
    .provider-card img { max-width:120px; margin-bottom:10px; }
    .provider-card h4 { font-size:1rem; color:#fff; margin-bottom:8px; }
    .btn-stream { display:inline-block; padding:8px 16px; background:#e50914; color:#fff; border-radius:6px; font-weight:600; text-decoration:none; transition:0.3s; }
    .btn-stream:hover { background:#ff1a2a; transform:scale(1.05); }
</style>

<div class="container py-5">

    <h2 class="section-title">📺 Platform Streaming Film</h2>

    @if(!empty($providers['flatrate']))
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($providers['flatrate'] as $provider)
                <div class="provider-card">
                    <img src="https://image.tmdb.org/t/p/original{{ $provider['logo_path'] ?? '' }}" alt="{{ $provider['provider_name'] }}">
                    <h4>{{ $provider['provider_name'] }}</h4>
                    @if(!empty($provider['url']))
                        <a href="{{ $provider['url'] }}" target="_blank" class="btn-stream">Tonton di {{ $provider['provider_name'] }}</a>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-400">Maaf, film ini tidak tersedia di platform streaming saat ini.</p>
    @endif

    <div class="mt-6">
        <a href="{{ route('film.detail', $id) }}" class="btn-watch" style="background:linear-gradient(90deg,#e50914,#b0060f); color:#fff;">
            ⬅️ Kembali ke Detail Film
        </a>
    </div>

</div>
@endsection
