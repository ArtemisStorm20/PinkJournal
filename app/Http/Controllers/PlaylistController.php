<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::where('user_id', auth()->id())
            ->withCount('songs')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('playlists.index', compact('playlists'));
    }

    public function create()
    {
        return view('playlists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mood' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('playlists', 'public');
        }

        $validated['user_id'] = auth()->id();
        Playlist::create($validated);

        return redirect()->route('playlists.index')
            ->with('success', '🎶 Playlist created!');
    }

    public function show(Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }
        $playlist->load('songs');
        return view('playlists.show', compact('playlist'));
    }

    public function edit(Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }
        return view('playlists.edit', compact('playlist'));
    }

    public function update(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mood' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($playlist->cover_image) {
                Storage::disk('public')->delete($playlist->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('playlists', 'public');
        }

        $playlist->update($validated);

        return redirect()->route('playlists.show', $playlist)
            ->with('success', '💖 Playlist updated!');
    }

    public function destroy(Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($playlist->cover_image) {
            Storage::disk('public')->delete($playlist->cover_image);
        }
        
        $playlist->delete();

        return redirect()->route('playlists.index')
            ->with('success', 'Playlist deleted.');
    }

    public function addSong(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
            'spotify_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
        ]);

        $playlist->songs()->create($validated);

        return back()->with('success', '✨ Song added to playlist!');
    }
}
