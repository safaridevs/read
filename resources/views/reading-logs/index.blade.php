<x-app-layout>
    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="kid-section-title">Reading Logs</h1>
                    <p class="kid-subtitle">Capture the story moments from every reading day.</p>
                </div>
                <a class="kid-button" href="{{ route('reading-logs.create') }}">New Reading Log</a>
            </div>

            @if (session('status'))
                <div class="kid-card-soft fair-soft p-4 text-sm font-semibold text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-3">
                <div class="kid-card-soft fair-soft p-5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Current streak</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['streak'] }} day{{ $stats['streak'] === 1 ? '' : 's' }}</p>
                    <p class="mt-1 text-sm text-gray-600">Keep it going with a log today.</p>
                </div>
                <div class="kid-card-soft fair-soft p-5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">This week</p>
                    <p class="mt-2 text-xl font-bold text-gray-900">
                        {{ $stats['weekly_pages'] ?: 0 }} pages
                        <span class="text-sm text-gray-500">/ {{ $stats['weekly_minutes'] ?: 0 }} minutes</span>
                    </p>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $stats['favorite_mood'] ? 'Mood of the week: ' . $stats['favorite_mood'] : 'Add a mood to personalize your stats.' }}
                    </p>
                </div>
                <div class="kid-card-soft fair-soft p-5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">All time</p>
                    <p class="mt-2 text-xl font-bold text-gray-900">
                        {{ $stats['total_pages'] ?: 0 }} pages
                        <span class="text-sm text-gray-500">/ {{ $stats['total_minutes'] ?: 0 }} minutes</span>
                    </p>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $stats['highlight_quote'] ? 'Favorite quote: "' . $stats['highlight_quote'] . '"' : 'Capture a favorite quote next time.' }}
                    </p>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($logs as $log)
                    <div class="kid-card fair-card p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-gray-500">{{ $log->log_date?->format('M d, Y') }}</p>
                                <h2 class="text-lg font-bold text-gray-900">{{ $log->book?->title }}</h2>
                                <p class="text-sm text-gray-500">by {{ $log->book?->author }}</p>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                @if (in_array($log->log_date?->toDateString(), $stats['streak_dates'] ?? [], true))
                                    <span class="kid-badge fair-pill">Streak day</span>
                                @endif
                                @if ($log->mood)
                                    <span class="kid-badge fair-pill">{{ $log->mood }}</span>
                                @endif
                            </div>
                        </div>
                        <p class="mt-3 text-sm text-gray-600">{{ $log->summary ?: 'Add a quick summary of today.' }}</p>
                        <div class="mt-4 text-sm text-gray-500">
                            {{ $log->pages_read ? $log->pages_read . ' pages' : 'Pages not tracked' }}
                            {{ $log->minutes_read ? ' - ' . $log->minutes_read . ' minutes' : '' }}
                        </div>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a class="kid-button kid-button-secondary" href="{{ route('reading-logs.show', $log) }}">Open</a>
                            <a class="kid-button kid-button-secondary" href="{{ route('reading-logs.edit', $log) }}">Edit</a>
                        </div>
                    </div>
                @empty
                    <div class="kid-card fair-card p-6">
                        <p class="text-sm text-gray-600">No logs yet. Start your first daily reading log.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
