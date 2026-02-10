<x-app-layout>
    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div>
                <h1 class="kid-section-title">Edit Reading Log</h1>
                <p class="kid-subtitle">Update today's notes and story details.</p>
            </div>

            <form class="kid-card fair-card p-6" method="POST" action="{{ route('reading-logs.update', $readingLog) }}">
                @csrf
                @method('PUT')
                @include('reading-logs._form', ['readingLog' => $readingLog, 'selectedBookId' => null])
                <div class="mt-6 flex flex-wrap gap-3">
                    <button class="kid-button" type="submit">Update Log</button>
                    <a class="kid-button kid-button-secondary" href="{{ route('reading-logs.show', $readingLog) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
