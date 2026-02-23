<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreRequest;
use App\Http\Requests\UpdateRequest;
class movieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = \App\Models\Movie::paginate(15);
        return view('index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $movies = \App\Models\Movie::all();
        return view('create', compact('movies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();
        \App\Models\Movie::create($validated);
        return redirect()->route('movies.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $movie = \App\Models\Movie::findOrFail($id);
        return view('show', compact('movie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $movie = \App\Models\Movie::findOrFail($id);
        return view('edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $movie = \App\Models\Movie::findOrFail($id);
        $movie->update($request->validated());
        return redirect()->route('movies.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $movie = \App\Models\Movie::findOrFail($id);
        $movie->delete();
        return redirect()->route('movies.index');
    }
    public function perfil()
    {
        $user = auth()->user();
        $movies = $user->movies;
        return view('profile.perfil', compact('user', 'movies'));
    }

}
