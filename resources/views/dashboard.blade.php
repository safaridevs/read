<x-app-layout>
    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <section class="kid-card p-8">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="kid-badge">Welcome back</p>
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
                <div class="kid-card p-5">
                    <p class="text-sm text-gray-500">Books</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['books'] ?? 0 }}</p>
                </div>
                <div class="kid-card p-5">
                    <p class="text-sm text-gray-500">Reading Logs</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['logs'] ?? 0 }}</p>
                </div>
                <div class="kid-card p-5">
                    <p class="text-sm text-gray-500">Minutes Read</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['minutes'] ?? 0 }}</p>
                </div>
                <div class="kid-card p-5">
                    <p class="text-sm text-gray-500">Pages Read</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['pages'] ?? 0 }}</p>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="kid-card p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="kid-section-title">Recent Logs</h2>
                        <a class="text-sm font-semibold text-slate-700" href="{{ route('reading-logs.index') }}">See all</a>
                    </div>
                    <div class="mt-4 space-y-4">
                        @forelse ($recentLogs as $log)
                            <div class="kid-card-soft p-4">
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
                <div class="kid-card p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="kid-section-title">Books To Read</h2>
                        <a class="text-sm font-semibold text-slate-700" href="{{ route('books.index') }}">Browse</a>
                    </div>
                    <div class="mt-4 space-y-4">
                        @forelse ($books as $book)
                            <div class="kid-card-soft p-4">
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
