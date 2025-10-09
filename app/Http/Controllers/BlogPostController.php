<?php

use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('blog.index', compact('posts'));
    }

    public function create()
    {
        return view('blog.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:diary,quote,thoughts',
            'is_public' => 'boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['is_public'] = $request->has('is_public');
        
        BlogPost::create($validated);

        return redirect()->route('blog.index')
            ->with('success', '✨ Blog post published!');
    }

    public function show(BlogPost $blog)
    {
        if ($blog->user_id !== auth()->id() && !$blog->is_public) {
            abort(403);
        }
        return view('blog.show', compact('blog'));
    }

    public function edit(BlogPost $blog)
    {
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }
        return view('blog.edit', compact('blog'));
    }

    public function update(Request $request, BlogPost $blog)
    {
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:diary,quote,thoughts',
            'is_public' => 'boolean',
        ]);

        $validated['is_public'] = $request->has('is_public');
        $blog->update($validated);

        return redirect()->route('blog.show', $blog)
            ->with('success', '💖 Blog post updated!');
    }

    public function destroy(BlogPost $blog)
    {
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }
        
        $blog->delete();

        return redirect()->route('blog.index')
            ->with('success', 'Blog post deleted.');
    }
}