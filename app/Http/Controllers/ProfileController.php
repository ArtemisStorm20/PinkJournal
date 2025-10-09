<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        $publicBlogPosts = $user->blogPosts()
            ->where('is_public', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $aestheticPosts = $user->aestheticPosts()
            ->orderBy('created_at', 'desc')
            ->take(12)
            ->get();

        $stats = [
            'books' => $user->books()->count(),
            'movies' => $user->movies()->count(),
            'playlists' => $user->playlists()->count(),
            'posts' => $user->aestheticPosts()->count(),
        ];

        return view('profile.public', compact('user', 'publicBlogPosts', 'aestheticPosts', 'stats'));
    }
}