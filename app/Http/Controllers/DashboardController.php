<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Movie;
use App\Models\Playlist;
use App\Models\AestheticPost;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'books_read' => Book::where('user_id', auth()->id())
                ->where('status', 'read')->count(),
            'movies_watched' => Movie::where('user_id', auth()->id())
                ->where('status', 'watched')->count(),
            'playlists' => Playlist::where('user_id', auth()->id())->count(),
            'aesthetic_posts' => AestheticPost::where('user_id', auth()->id())->count(),
            'blog_posts' => BlogPost::where('user_id', auth()->id())->count(),
        ];

        $recentBooks = Book::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        $recentPosts = AestheticPost::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('dashboard', compact('stats', 'recentBooks', 'recentPosts'));
    }
}
