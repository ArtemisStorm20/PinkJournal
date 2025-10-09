<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('movies.index', compact('movies'));
    }

    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:movie,series',
            'review' => 'nullable|string',
            'rating' => 'nullable|integer|min:0|max:5',
            'status' => 'required|in:watched,watching,wishlist',
            'poster_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster_image')) {
            $validated['poster_image'] = $request->file('poster_image')->store('movies', 'public');
        }

        $validated['user_id'] = auth()->id();
        Movie::create($validated);

        return redirect()->route('movies.index')
            ->with('success', '🎬 Movie/Series added!');
    }

    public function show(Movie $movie)
    {
        if ($movie->user_id !== auth()->id()) {
            abort(403);
        }
        return view('movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        if ($movie->user_id !== auth()->id()) {
            abort(403);
        }
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        if ($movie->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:movie,series',
            'review' => 'nullable|string',
            'rating' => 'nullable|integer|min:0|max:5',
            'status' => 'required|in:watched,watching,wishlist',
            'poster_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster_image')) {
            if ($movie->poster_image) {
                Storage::disk('public')->delete($movie->poster_image);
            }
            $validated['poster_image'] = $request->file('poster_image')->store('movies', 'public');
        }

        $movie->update($validated);

        return redirect()->route('movies.show', $movie)
            ->with('success', '💖 Movie updated!');
    }

    public function destroy(Movie $movie)
    {
        if ($movie->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($movie->poster_image) {
            Storage::disk('public')->delete($movie->poster_image);
        }
        
        $movie->delete();

        return redirect()->route('movies.index')
            ->with('success', 'Movie deleted.');
    }
}
