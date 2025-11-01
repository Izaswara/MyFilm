<?php

// app/Http/Controllers/FavoriteController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function index() {
        $favorites = Favorite::where('user_id', Auth::id())->latest()->get();
        return view('favorite.index', compact('favorites'));
    }

    public function toggle(Request $request) {
        $userId = Auth::id();
        $filmId = $request->film_id;

        $fav = Favorite::where('user_id', $userId)->where('film_id', $filmId)->first();

        if ($fav) {
            $fav->delete();
            return response()->json(['status'=>'removed']);
        } else {
            Favorite::create(['user_id'=>$userId, 'film_id'=>$filmId]);
            return response()->json(['status'=>'added']);
        }
    }
}
