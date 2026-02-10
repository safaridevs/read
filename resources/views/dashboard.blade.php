<x-app-layout>
    <style>
        .fair-shell {
            --scarlet: #e21c2a;
            --sun: #f4c21b;
            --cream: #fff6e3;
            --paper: #fffaf0;
            --ink: #1f1f1f;
            background: radial-gradient(circle at top, #fffbe9, var(--cream) 55%, #ffe7c2 100%);
        }

        .fair-shell .kid-button {
            background: var(--scarlet);
            color: #fff;
            box-shadow: 0 12px 20px rgba(226, 28, 42, 0.25);
        }

        .fair-shell .kid-button-secondary {
            background: #fff;
            color: var(--ink);
            border: 2px solid var(--ink);
            box-shadow: none;
        }

        .fair-card {
            border: 2px solid var(--ink);
            border-radius: 20px;
            background: var(--paper);
            box-shadow: 10px 10px 0 rgba(0, 0, 0, 0.08);
        }

        .fair-soft {
            background: #fff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .fair-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--sun);
            color: var(--ink);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 0.75rem;
        }
    </style>

    <div class="py-10 fair-shell">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <section class="kid-card fair-card p-8">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="fair-pill">Welcome back</p>
                        <h1 class="kid-section-title mt-3">Reading Quest Dashboard</h1>
                        <p class="kid-subtitle mt-2">Track books, capture daily adventures, and celebrate progress.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a class="kid-button" href="{{ route('books.create') }}">Add a Book</a>
                        <a class="kid-button kid-button-secondary" href="{{ route('reading-logs.create') }}">New Reading Log</a>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 md:grid-cols-4">
                <div class="kid-card fair-card p-5">
                    <p class="text-sm text-gray-500">Books</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['books'] ?? 0 }}</p>
                </div>
                <div class="kid-card fair-card p-5">
                    <p class="text-sm text-gray-500">Reading Logs</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['logs'] ?? 0 }}</p>
                </div>
                <div class="kid-card fair-card p-5">
                    <p class="text-sm text-gray-500">Minutes Read</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['minutes'] ?? 0 }}</p>
                </div>
                <div class="kid-card fair-card p-5">
                    <p class="text-sm text-gray-500">Pages Read</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['pages'] ?? 0 }}</p>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="kid-card fair-card p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="kid-section-title">Recent Logs</h2>
                        <a class="text-sm font-semibold text-slate-700" href="{{ route('reading-logs.index') }}">See all</a>
                    </div>
                    <div class="mt-4 space-y-4">
                        @forelse ($recentLogs as $log)
                            <div class="kid-card-soft fair-soft p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $log->book?->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $log->log_date?->format('M d, Y') }}</p>
                                    </div>
                                    <a class="text-sm font-semibold text-slate-700" href="{{ route('reading-logs.show', $log) }}">Open</a>
                                </div>
                                @if ($log->summary)
                                    <p class="mt-3 text-sm text-gray-600">{{ $log->summary }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No logs yet. Start with your first reading adventure.</p>
                        @endforelse
                    </div>
                </div>
                <div class="kid-card fair-card p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="kid-section-title">Books To Read</h2>
                        <a class="text-sm font-semibold text-slate-700" href="{{ route('books.index') }}">Browse</a>
                    </div>
                    <div class="mt-4 space-y-4">
                        @forelse ($books as $book)
                            <div class="kid-card-soft fair-soft p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $book->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $book->author }}</p>
                                    </div>
                                    <span class="kid-badge">{{ $book->reading_logs_count }} logs</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Add a book to get started.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
