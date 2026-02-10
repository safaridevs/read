<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookShare;
use App\Models\BookShareCharacter;
use App\Models\BookShareMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookShareController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $incoming = BookShare::query()
            ->where('recipient_id', $userId)
            ->with(['book', 'owner'])
            ->latest()
            ->get();

        $sent = BookShare::query()
            ->where('owner_id', $userId)
            ->with(['book', 'recipient'])
            ->latest()
            ->get();

        return view('book-shares.index', compact('incoming', 'sent'));
    }

    public function create(Request $request, Book $book)
    {
        $this->ensureOwner($request, $book);

        return view('book-shares.create', compact('book'));
    }

    public function store(Request $request, Book $book)
    {
        $this->ensureOwner($request, $book);

        $data = $request->validate([
            'email' => ['required', 'email', Rule::exists('users', 'email')],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $recipient = User::where('email', $data['email'])->firstOrFail();
        if ($recipient->id === $request->user()->id) {
            return back()->withErrors(['email' => 'You cannot share a book with yourself.'])->withInput();
        }

        $existingShare = BookShare::where('book_id', $book->id)
            ->where('recipient_id', $recipient->id)
            ->first();

        if ($existingShare) {
            return back()->withErrors(['email' => 'This book is already shared with that reader.'])->withInput();
        }

        $share = BookShare::create([
            'book_id' => $book->id,
            'owner_id' => $request->user()->id,
            'recipient_id' => $recipient->id,
            'status' => 'pending',
            'message' => $data['message'] ?? null,
        ]);

        return redirect()
            ->route('shares.show', $share)
            ->with('status', 'Invite sent! Waiting for them to accept.');
    }

    public function show(Request $request, BookShare $bookShare)
    {
        $this->ensureParticipant($request, $bookShare);

        $bookShare->load([
            'book',
            'owner',
            'recipient',
            'messages.user',
            'characters.user',
        ]);

        return view('book-shares.show', compact('bookShare'));
    }

    public function accept(Request $request, BookShare $bookShare)
    {
        $this->ensureRecipient($request, $bookShare);

        $bookShare->update(['status' => 'accepted']);

        return redirect()
            ->route('shares.show', $bookShare)
            ->with('status', 'Invite accepted. Start the discussion!');
    }

    public function decline(Request $request, BookShare $bookShare)
    {
        $this->ensureRecipient($request, $bookShare);

        $bookShare->update(['status' => 'declined']);

        return redirect()
            ->route('shares.index')
            ->with('status', 'Invite declined.');
    }

    public function storeMessage(Request $request, BookShare $bookShare)
    {
        $this->ensureParticipant($request, $bookShare);

        if ($bookShare->status !== 'accepted') {
            return back()->withErrors(['content' => 'Accept the invite before posting.']);
        }

        $data = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        BookShareMessage::create([
            'book_share_id' => $bookShare->id,
            'user_id' => $request->user()->id,
            'content' => $data['content'],
        ]);

        return redirect()
            ->route('shares.show', $bookShare)
            ->with('status', 'Message sent!');
    }

    public function storeCharacter(Request $request, BookShare $bookShare)
    {
        $this->ensureParticipant($request, $bookShare);

        if ($bookShare->status !== 'accepted') {
            return back()->withErrors(['character_name' => 'Accept the invite before adding characters.']);
        }

        $data = $request->validate([
            'character_name' => ['required', 'string', 'max:120'],
            'character_description' => ['nullable', 'string', 'max:1000'],
        ]);

        BookShareCharacter::create([
            'book_share_id' => $bookShare->id,
            'user_id' => $request->user()->id,
            'name' => $data['character_name'],
            'description' => $data['character_description'] ?? null,
        ]);

        return redirect()
            ->route('shares.show', $bookShare)
            ->with('status', 'Character added!');
    }

    private function ensureOwner(Request $request, Book $book): void
    {
        if ($book->user_id !== $request->user()->id) {
            abort(404);
        }
    }

    private function ensureParticipant(Request $request, BookShare $bookShare): void
    {
        $userId = $request->user()->id;

        if ($bookShare->owner_id !== $userId && $bookShare->recipient_id !== $userId) {
            abort(404);
        }
    }

    private function ensureRecipient(Request $request, BookShare $bookShare): void
    {
        if ($bookShare->recipient_id !== $request->user()->id) {
            abort(404);
        }
    }
}
