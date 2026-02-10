<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $books = Book::query()
            ->where('user_id', $request->user()->id)
            ->withCount('readingLogs')
            ->orderBy('title')
            ->get();

        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateBook($request);
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('book-covers', 'public');
        }

        $book = Book::create($data);

        return redirect()
            ->route('books.show', $book)
            ->with('status', 'Book added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Book $book)
    {
        $this->ensureOwner($request, $book);

        $book->load(['readingLogs' => function ($query) {
            $query->latest('log_date');
        }])->loadCount('shares');

        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Book $book)
    {
        $this->ensureOwner($request, $book);

        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $this->ensureOwner($request, $book);

        $data = $this->validateBook($request);

        if ($request->hasFile('cover')) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }

            $data['cover_path'] = $request->file('cover')->store('book-covers', 'public');
        }

        $book->update($data);

        return redirect()
            ->route('books.show', $book)
            ->with('status', 'Book updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Book $book)
    {
        $this->ensureOwner($request, $book);

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('status', 'Book removed.');
    }

    private function ensureOwner(Request $request, Book $book): void
    {
        if ($book->user_id !== $request->user()->id) {
            abort(404);
        }
    }

    private function validateBook(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'illustrator' => ['nullable', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:255'],
            'pages_total' => ['nullable', 'integer', 'min:1'],
            'cover_color' => ['nullable', 'string', 'max:32'],
            'cover' => ['nullable', 'image', 'max:5120'],
            'summary' => ['nullable', 'string'],
        ]);
    }
}
