<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;
use App\Models\History;
use App\Models\Review;

class FilmController extends Controller
{
    private $apiKey = 'd19da0a660c5b2dccd5fc353ff77dfaf';
    private $baseUrl = 'https://api.themoviedb.org/3';

    // ==========================
    // 1. Halaman Utama - Film Populer
    // ==========================
    public function index()
    {
        $response = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/popular", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
            'page' => 1,
        ]);

        $films = $response->json()['results'] ?? [];
        return view('film.index', compact('films'));
    }

    // ==========================
    // 2. Detail Film
    // ==========================
    public function detail($id)
    {
        $film = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/{$id}", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
        ])->json();

        if (!$film || !isset($film['id'])) {
            return redirect()->route('film.index')->with('error', 'Film tidak ditemukan.');
        }

        $credits = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/{$id}/credits", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
        ])->json();

        $cast = $credits['cast'] ?? [];
        $crew = $credits['crew'] ?? [];

        $videos = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/{$id}/videos", [
            'api_key' => $this->apiKey,
            'language' => 'en-US',
        ])->json()['results'] ?? [];

        $trailerKey = collect($videos)->firstWhere('type', 'Trailer')['key'] ?? null;

        $rekomendasi = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/{$id}/similar", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
        ])->json()['results'] ?? [];

        // ==========================
        // History
        // ==========================
        if (Auth::check()) {
        History::updateOrCreate(
        ['user_id' => Auth::id(), 'film_id' => $film['id']],
        ['updated_at' => now()]
            );
        }

        // ==========================
        // Favorite status
        // ==========================
        $isFavorite = false;
        if (Auth::check()) {
            $isFavorite = Favorite::where('user_id', Auth::id())
                ->where('film_id', $film['id'])
                ->exists();
        }

        // ==========================
        // Reviews & Ratings
        // ==========================
        $reviews = Review::where('film_id', $film['id'])
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('film.detail', compact('film', 'cast', 'crew', 'rekomendasi', 'trailerKey', 'isFavorite', 'reviews'));
    }

    // ==========================
    // 3. Streaming Trailer
    // ==========================
    public function stream($id)
    {
        $videos = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/{$id}/videos", [
            'api_key' => $this->apiKey,
            'language' => 'en-US',
        ])->json()['results'] ?? [];

        $trailer = collect($videos)->first(fn($v) => ($v['site'] ?? '') === 'YouTube' && ($v['type'] ?? '') === 'Trailer');
        $trailerKey = $trailer['key'] ?? null;

        $film = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/{$id}", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
        ])->json();

        $rekomendasi = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/{$id}/similar", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
        ])->json()['results'] ?? [];

        if (!$trailerKey) {
            $pesan = "Trailer tidak tersedia untuk film ini.";
            return view('film.stream', compact('film', 'rekomendasi', 'pesan'));
        }

        return view('film.stream', compact('film', 'trailerKey', 'rekomendasi'));
    }

    // ==========================
    // 4. Pencarian Film
    // ==========================
    public function search(Request $request)
    {
        $query = $request->input('q');
        if (!$query) return redirect()->route('film.index')->with('error', 'Masukkan kata kunci pencarian.');

        $results = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/search/movie", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
            'query' => $query,
            'page' => 1,
        ])->json()['results'] ?? [];

        return view('film.search', compact('results', 'query'));
    }

    // ==========================
    // 5. Film Acak
    // ==========================
    public function random()
    {
        $page = rand(1, 50);
        $films = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/popular", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
            'page' => $page,
        ])->json()['results'] ?? [];

        if (empty($films)) return redirect()->route('film.index')->with('error', 'Film acak tidak ditemukan.');

        $film = $films[array_rand($films)];
        return redirect()->route('film.detail', ['id' => $film['id']]);
    }

    // ==========================
    // 6. Trending Minggu Ini
    // ==========================
    public function trending()
    {
        $films = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/trending/movie/week", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
        ])->json()['results'] ?? [];

        return view('film.trending', compact('films'));
    }

    // ==========================
    // 7. Popular Movies
    // ==========================
    public function popular()
    {
        $films = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/popular", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
            'page' => 1,
        ])->json()['results'] ?? [];

        return view('film.popular', compact('films'));
    }

    // ==========================
    // 8. Coming Soon
    // ==========================
    public function upcoming()
    {
        $films = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/upcoming", [
            'api_key' => $this->apiKey,
            'language' => 'id-ID',
            'page' => 1,
        ])->json()['results'] ?? [];

        return view('film.coming-soon', compact('films'));
    }

    // ==========================
    // 9. Providers Streaming
    // ==========================
    public function providers($id)
    {
        $providers = Http::timeout(30)->withoutVerifying()->get("{$this->baseUrl}/movie/{$id}/watch/providers", [
            'api_key' => $this->apiKey,
        ])->json()['results']['ID'] ?? [];

        return view('film.providers', compact('providers', 'id'));
    }
}
