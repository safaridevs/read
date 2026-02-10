<x-app-layout>
    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="kid-section-title">My Books</h1>
                    <p class="kid-subtitle">Track each story and start new adventures.</p>
                </div>
                <a class="kid-button" href="{{ route('books.create') }}">Add Book</a>
            </div>

            @if (session('status'))
                <div class="kid-card-soft fair-soft p-4 text-sm font-semibold text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($books as $book)
                    <div class="kid-card fair-card p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                @if ($book->cover_path)
                                    <img class="h-20 w-16 object-cover rounded-xl border-2 border-amber-200" src="{{ asset('storage/' . $book->cover_path) }}" alt="Cover for {{ $book->title }}">
                                @endif
                                <div>
                                <h2 class="text-xl font-bold text-gray-900">{{ $book->title }}</h2>
                                <p class="text-sm text-gray-500">by {{ $book->author }}</p>
                                </div>
                            </div>
                            @if ($book->cover_color)
                                <span class="kid-badge fair-pill">{{ $book->cover_color }}</span>
                            @endif
                        </div>
                        <p class="mt-4 text-sm text-gray-600">{{ $book->summary ?: 'Add a short summary for this book.' }}</p>
                        <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
                            <span>{{ $book->reading_logs_count }} logs</span>
                            <span>{{ $book->pages_total ? $book->pages_total . ' pages' : 'Pages unknown' }}</span>
                        </div>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a class="kid-button kid-button-secondary" href="{{ route('books.show', $book) }}">View</a>
                            <a class="kid-button kid-button-secondary" href="{{ route('books.logs.create', $book) }}">Add Log</a>
                            <a class="kid-button kid-button-secondary" href="{{ route('shares.create', $book) }}">Share</a>
                        </div>
                    </div>
                @empty
                    <div class="kid-card fair-card p-6">
                        <p class="text-sm text-gray-600">No books yet. Add your first book to start tracking reading.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
