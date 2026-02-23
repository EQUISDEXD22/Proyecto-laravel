<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['movie_id' => 'required|exists:movies,id',
            'comentario' => 'required|min:5']);

        \App\Models\Review::create([
            'user_id' => auth()->id(),
            'movie_id' => $request->movie_id,
            'comentario' => $request->comentario
        ]);

        return back();
    }
}
