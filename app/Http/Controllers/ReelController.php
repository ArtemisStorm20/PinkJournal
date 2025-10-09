<?php

namespace App\Http\Controllers;

use App\Models\Reel;
use Illuminate\Http\Request;

class ReelController extends Controller
{
    public function index()
    {
        $reels = Reel::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $categories = Reel::where('user_id', auth()->id())
            ->distinct()
            ->pluck('category');
        
        return view('reels.index', compact('reels', 'categories'));
    }

    public function create()
    {
        return view('reels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url',
            'platform' => 'required|in:tiktok,instagram',
            'category' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        Reel::create($validated);

        return redirect()->route('reels.index')
            ->with('success', '🎬 Reel saved!');
    }

    public function show(Reel $reel)
    {
        if ($reel->user_id !== auth()->id()) {
            abort(403);
        }
        return view('reels.show', compact('reel'));
    }

    public function edit(Reel $reel)
    {
        if ($reel->user_id !== auth()->id()) {
            abort(403);
        }
        return view('reels.edit', compact('reel'));
    }

    public function update(Request $request, Reel $reel)
    {
        if ($reel->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'url' => 'required|url',
            'platform' => 'required|in:tiktok,instagram',
            'category' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $reel->update($validated);

        return redirect()->route('reels.show', $reel)
            ->with('success', '💖 Reel updated!');
    }

    public function destroy(Reel $reel)
    {
        if ($reel->user_id !== auth()->id()) {
            abort(403);
        }
        
        $reel->delete();

        return redirect()->route('reels.index')
            ->with('success', 'Reel deleted.');
    }
}