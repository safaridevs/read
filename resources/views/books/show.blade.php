<x-app-layout>
    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="kid-card-soft fair-soft p-4 text-sm font-semibold text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <section class="kid-card fair-card p-6">
                <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
                    <div class="space-y-5 min-w-0">
                        <p class="kid-badge fair-pill">{{ $book->genre ?: 'New Adventure' }}</p>
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start min-w-0">
                            @if ($book->cover_path)
                                <img class="h-48 w-32 sm:h-56 sm:w-40 object-cover rounded-2xl border-2 border-amber-200 shadow-sm shrink-0" src="{{ asset('storage/' . $book->cover_path) }}" alt="Cover for {{ $book->title }}">
                            @endif
                            <div class="space-y-2 min-w-0">
                                <h1 class="kid-section-title break-words">{{ $book->title }}</h1>
                                <p class="kid-subtitle">by {{ $book->author }}</p>
                                @if ($book->illustrator)
                                    <p class="text-sm text-gray-500">Illustrated by {{ $book->illustrator }}</p>
                                @endif
                                <div class="text-sm text-gray-600 space-y-1 pt-2">
                                    <p>{{ $book->pages_total ? $book->pages_total . ' pages' : 'Pages unknown' }}</p>
                                    <p>{{ $book->cover_color ? 'Cover color: ' . $book->cover_color : 'Pick a cover color to remember it.' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="kid-card-soft fair-soft p-4">
                            <h2 class="text-lg font-semibold text-gray-800">Story Summary</h2>
                            <p class="mt-2 text-sm text-gray-600">{{ $book->summary ?: 'Add a summary to remember what this story is about.' }}</p>
                        </div>
                    </div>
                    <div class="kid-card-soft fair-soft p-4 flex flex-col gap-3 h-fit min-w-0">
                        <a class="kid-button w-full justify-center" href="{{ route('books.logs.create', $book) }}">Add Reading Log</a>
                        <a class="kid-button kid-button-secondary w-full justify-center" href="{{ route('books.edit', $book) }}">Edit Book</a>
                        <a class="kid-button kid-button-secondary w-full justify-center" href="{{ route('shares.create', $book) }}">Share Book</a>
                        @php
                            $shareWarning = $book->shares_count
                                ? "This book is shared. Deleting it will remove all shared discussions and messages too. Continue?"
                                : "Are you sure you want to delete this book?";
                        @endphp
                        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('{{ $shareWarning }}')">
                            @csrf
                            @method('DELETE')
                            <button class="kid-button kid-button-secondary w-full justify-center" type="submit">Delete</button>
                        </form>
                    </div>
                </div>
            </section>

            <section class="kid-card fair-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="kid-section-title">Reading Logs</h2>
                    <a class="text-sm font-semibold fair-link" href="{{ route('reading-logs.index') }}">View all logs</a>
                </div>
                <div class="mt-4 space-y-4">
                    @forelse ($book->readingLogs as $log)
                        <div class="kid-card-soft fair-soft p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $log->log_date?->format('M d, Y') }}</p>
                                    <p class="text-sm text-gray-500">
                                        {{ $log->pages_read ? $log->pages_read . ' pages' : 'Pages not tracked' }}
                                        {{ $log->minutes_read ? ' - ' . $log->minutes_read . ' minutes' : '' }}
                                    </p>
                                </div>
                                <a class="text-sm font-semibold fair-link" href="{{ route('reading-logs.show', $log) }}">Open</a>
                            </div>
                            @if ($log->summary)
                                <p class="mt-3 text-sm text-gray-600">{{ $log->summary }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No logs yet. Add your first reading log.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
