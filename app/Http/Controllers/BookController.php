<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'review' => 'nullable|string',
            'rating' => 'nullable|integer|min:0|max:5',
            'status' => 'required|in:read,reading,wishlist',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('books', 'public');
        }

        $validated['user_id'] = auth()->id();
        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', '✨ Book added to your collection!');
    }

    public function show(Book $book)
    {
        if ($book->user_id !== auth()->id()) {
            abort(403);
        }
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        if ($book->user_id !== auth()->id()) {
            abort(403);
        }
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        if ($book->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'review' => 'nullable|string',
            'rating' => 'nullable|integer|min:0|max:5',
            'status' => 'required|in:read,reading,wishlist',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('books', 'public');
        }

        $book->update($validated);

        return redirect()->route('books.show', $book)
            ->with('success', '💖 Book updated!');
    }

    public function destroy(Book $book)
    {
        if ($book->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}