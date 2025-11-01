<?php

// app/Http/Controllers/HistoryController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\History;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class HistoryController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $histories = History::where('user_id', $userId)->latest()->get();

        $films = [];
        foreach($histories as $history) {
            $response = Http::withOptions(['verify' => false])->get("https://api.themoviedb.org/3/movie/{$history->film_id}", [
            'api_key' => 'd19da0a660c5b2dccd5fc353ff77dfaf',
            'language' => 'id-ID',
            ]);

            if ($response->successful()) {
                $films[] = $response->json();
            }
        }

        return view('history.index', compact('films'));
    }
}

