<x-app-layout>
    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="kid-card-soft fair-soft p-4 text-sm font-semibold text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <section class="kid-card fair-card p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="fair-pill">{{ ucfirst($bookShare->status) }}</p>
                        <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start">
                            @if ($bookShare->book?->cover_path)
                                <img class="max-h-48 max-w-32 object-cover rounded-2xl border-2 border-amber-200 shadow-sm" src="{{ asset('storage/' . $bookShare->book->cover_path) }}" alt="Cover for {{ $bookShare->book?->title }}">
                            @endif
                            <div>
                                <h1 class="kid-section-title">{{ $bookShare->book?->title }}</h1>
                                <p class="kid-subtitle mt-1">by {{ $bookShare->book?->author }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">
                            Shared by {{ $bookShare->owner?->name }} with {{ $bookShare->recipient?->name }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a class="kid-button kid-button-secondary" href="{{ route('shares.index') }}">Back to Shares</a>
                        @if ($bookShare->owner_id === auth()->id())
                            <a class="kid-button kid-button-secondary" href="{{ route('books.show', $bookShare->book) }}">View Book</a>
                        @endif
                    </div>
                </div>

                @if ($bookShare->message)
                    <div class="kid-card-soft fair-soft p-4 mt-6">
                        <p class="text-sm text-gray-500">Invite message</p>
                        <p class="mt-2 text-sm text-gray-700">{{ $bookShare->message }}</p>
                    </div>
                @endif
            </section>

            @if ($bookShare->status === 'pending' && $bookShare->recipient_id === auth()->id())
                <section class="kid-card fair-card p-6">
                    <h2 class="text-lg font-semibold text-gray-800">Respond to this invite</h2>
                    <p class="text-sm text-gray-600 mt-2">Accept to start discussing this book.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <form method="POST" action="{{ route('shares.accept', $bookShare) }}">
                            @csrf
                            <button class="kid-button" type="submit">Accept</button>
                        </form>
                        <form method="POST" action="{{ route('shares.decline', $bookShare) }}">
                            @csrf
                            <button class="kid-button kid-button-secondary" type="submit">Decline</button>
                        </form>
                    </div>
                </section>
            @endif

            <section class="kid-card fair-card p-6">
                <h2 class="text-lg font-semibold text-gray-800">Discussion</h2>
                @if ($bookShare->status !== 'accepted')
                    <p class="text-sm text-gray-500 mt-2">Accept the invite to begin the discussion.</p>
                @else
                    @if ($errors->any())
                        <div class="kid-card-soft fair-soft p-4 mt-4">
                            <p class="font-semibold text-rose-600">Please fix the fields below.</p>
                            <ul class="mt-2 text-sm text-rose-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="mt-4" method="POST" action="{{ route('shares.messages.store', $bookShare) }}">
                        @csrf
                        <label class="block text-sm font-semibold text-gray-700">Add a note</label>
                        <textarea class="kid-textarea mt-2" name="content" rows="3" placeholder="Share your thoughts about the story.">{{ old('content') }}</textarea>
                        <div class="mt-3">
                            <button class="kid-button" type="submit">Post Message</button>
                        </div>
                    </form>

                    <div class="mt-6 space-y-4">
                        @forelse ($bookShare->messages as $message)
                            <div class="kid-card-soft fair-soft p-4">
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold text-gray-800">{{ $message->user?->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $message->created_at?->format('M d, Y g:i A') }}</p>
                                </div>
                                <p class="mt-2 text-sm text-gray-600">{{ $message->content }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No discussion yet. Start the conversation.</p>
                        @endforelse
                    </div>
                @endif
            </section>

            <section class="kid-card fair-card p-6">
                <h2 class="text-lg font-semibold text-gray-800">Characters</h2>
                @if ($bookShare->status !== 'accepted')
                    <p class="text-sm text-gray-500 mt-2">Accept the invite to add characters.</p>
                @else
                    <form class="mt-4" method="POST" action="{{ route('shares.characters.store', $bookShare) }}">
                        @csrf
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Character Name</label>
                                <input class="kid-input mt-2" name="character_name" value="{{ old('character_name') }}" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700">Description</label>
                                <textarea class="kid-textarea mt-2" name="character_description" rows="3" placeholder="Who are they? What do they do?">{{ old('character_description') }}</textarea>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="kid-button" type="submit">Add Character</button>
                        </div>
                    </form>

                    <div class="mt-6 space-y-4">
                        @forelse ($bookShare->characters as $character)
                            <div class="kid-card-soft fair-soft p-4">
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold text-gray-800">{{ $character->name }}</p>
                                    <p class="text-xs text-gray-400">Added by {{ $character->user?->name ?? 'Unknown' }}</p>
                                </div>
                                <p class="mt-2 text-sm text-gray-600">{{ $character->description ?: 'No description yet.' }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No characters added yet.</p>
                        @endforelse
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
