<x-app-layout>
    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div>
                <h1 class="kid-section-title">New Reading Log</h1>
                <p class="kid-subtitle">Capture today's characters, setting, and themes.</p>
            </div>

            @if ($books->isEmpty())
                <div class="kid-card p-6">
                    <p class="text-sm text-gray-600">Add a book first so you can attach a reading log.</p>
                    <div class="mt-4">
                        <a class="kid-button" href="{{ route('books.create') }}">Add a Book</a>
                    </div>
                </div>
            @else
                <div class="kid-card-soft fair-soft p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Quick log today</p>
                            <p class="text-sm text-gray-600">Start with today's date and jump right in.</p>
                        </div>
                        <a class="kid-button kid-button-secondary" href="{{ route('reading-logs.create', array_filter(['book' => $selectedBookId, 'log_date' => now()->toDateString()])) }}">
                            Prefill Today's Date
                        </a>
                    </div>
                </div>
                <form class="kid-card fair-card p-6" method="POST" action="{{ route('reading-logs.store') }}">
                    @csrf
                    @include('reading-logs._form', [
                        'readingLog' => null,
                        'selectedBookId' => $selectedBookId ?? null,
                        'defaultLogDate' => $defaultLogDate ?? null,
                    ])
                    <div class="mt-6 flex flex-wrap gap-3">
                        <button class="kid-button" type="submit">Save Log</button>
                        <a class="kid-button kid-button-secondary" href="{{ route('reading-logs.index') }}">Cancel</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
