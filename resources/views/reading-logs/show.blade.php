<x-app-layout>
    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="kid-card-soft fair-soft p-4 text-sm font-semibold text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <section class="kid-card fair-card p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="kid-badge fair-pill">{{ $readingLog->log_date?->format('M d, Y') }}</p>
                        <h1 class="kid-section-title mt-3">{{ $readingLog->book?->title }}</h1>
                        <p class="kid-subtitle mt-1">by {{ $readingLog->book?->author }}</p>
                        <p class="text-sm text-gray-500 mt-2">
                            {{ $readingLog->pages_read ? $readingLog->pages_read . ' pages' : 'Pages not tracked' }}
                            {{ $readingLog->minutes_read ? ' - ' . $readingLog->minutes_read . ' minutes' : '' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a class="kid-button" href="{{ route('reading-logs.edit', $readingLog) }}">Edit</a>
                        <form method="POST" action="{{ route('reading-logs.destroy', $readingLog) }}">
                            @csrf
                            @method('DELETE')
                            <button class="kid-button kid-button-secondary" type="submit">Delete</button>
                        </form>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 md:grid-cols-3">
                <div class="kid-card-soft fair-soft p-5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Current streak</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['streak'] }} day{{ $stats['streak'] === 1 ? '' : 's' }}</p>
                    <p class="mt-1 text-sm text-gray-600">Log today to keep the chain alive.</p>
                </div>
                <div class="kid-card-soft fair-soft p-5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">This week</p>
                    <p class="mt-2 text-xl font-bold text-gray-900">
                        {{ $stats['weekly_pages'] ?: 0 }} pages
                        <span class="text-sm text-gray-500">/ {{ $stats['weekly_minutes'] ?: 0 }} minutes</span>
                    </p>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $stats['favorite_mood'] ? 'Mood of the week: ' . $stats['favorite_mood'] : 'Try a mood next time.' }}
                    </p>
                </div>
                <div class="kid-card-soft fair-soft p-5">
                    <p class="text-xs uppercase tracking-wide text-gray-500">All time</p>
                    <p class="mt-2 text-xl font-bold text-gray-900">
                        {{ $stats['total_pages'] ?: 0 }} pages
                        <span class="text-sm text-gray-500">/ {{ $stats['total_minutes'] ?: 0 }} minutes</span>
                    </p>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $stats['highlight_quote'] ? 'Favorite quote: "' . $stats['highlight_quote'] . '"' : 'Save a quote that sparks joy.' }}
                    </p>
                </div>
            </section>

            <section class="kid-card fair-card p-6 space-y-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Summary</h2>
                    <p class="mt-2 text-sm text-gray-600">{{ $readingLog->summary ?: 'No summary yet.' }}</p>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <h3 class="font-semibold text-gray-800">Characters</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $readingLog->characters ?: 'No characters added yet.' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Setting</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $readingLog->setting ?: 'No setting notes yet.' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Theme</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $readingLog->theme ?: 'No themes added yet.' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">New Words</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $readingLog->new_words ?: 'No new words yet.' }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Favorite Quote</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ $readingLog->favorite_quote ?: 'No quote yet.' }}</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Mood</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ $readingLog->mood ?: 'No mood yet.' }}</p>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
