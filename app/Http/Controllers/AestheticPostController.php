<?php

namespace App\Http\Controllers;

use App\Models\AestheticPost;
use App\Models\AestheticLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AestheticPostController extends Controller
{
    public function index()
    {
        $posts = AestheticPost::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('aesthetic.index', compact('posts'));
    }

    public function create()
    {
        return view('aesthetic.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|max:5120',
            'caption' => 'nullable|string|max:500',
        ]);

        $validated['image'] = $request->file('image')->store('aesthetic', 'public');
        $validated['user_id'] = auth()->id();

        AestheticPost::create($validated);

        return redirect()->route('aesthetic.index')
            ->with('success', '🌸 Your aesthetic post is shared!');
    }

    public function like(AestheticPost $post)
    {
        $userId = auth()->id();
        
        $like = AestheticLike::where('user_id', $userId)
            ->where('aesthetic_post_id', $post->id)
            ->first();

        if ($like) {
            $like->delete();
            $post->decrement('likes');
            $liked = false;
        } else {
            AestheticLike::create([
                'user_id' => $userId,
                'aesthetic_post_id' => $post->id,
            ]);
            $post->increment('likes');
            $liked = true;
        }

        return response()->json([
            'likes' => $post->likes,
            'liked' => $liked,
        ]);
    }

    public function destroy(AestheticPost $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();

        return redirect()->route('aesthetic.index')
            ->with('success', 'Post deleted.');
    }
}