<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Ratingcontroler extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'puntuacion' => 'required|integer|min:1|max:5',
        ]);
        $rating = \App\Models\Rating::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'movie_id' => $request->movie_id,
            ],
            ['puntuacion' => $request->puntuacion]
        );

        $movie = \App\Models\Movie::find($request->movie_id);
        $movie->updateAverageRating();
        return back()->with('success', 'Votacion guardada');
    }
}
