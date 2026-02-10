<x-app-layout>
    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="kid-card fair-card p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="kid-section-title">Share "{{ $book->title }}"</h1>
                        <p class="kid-subtitle">Invite another reader to discuss this book together.</p>
                    </div>
                    <a class="kid-button kid-button-secondary" href="{{ route('books.show', $book) }}">Back to Book</a>
                </div>
            </section>

            @if ($errors->any())
                <div class="kid-card-soft fair-soft p-4">
                    <p class="font-semibold text-rose-600">Please fix the fields below.</p>
                    <ul class="mt-2 text-sm text-rose-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="kid-card fair-card p-6" method="POST" action="{{ route('shares.store', $book) }}">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700">Reader Email</label>
                        <input class="kid-input mt-2" name="email" type="email" value="{{ old('email') }}" placeholder="reader@example.com" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700">Message (optional)</label>
                        <textarea class="kid-textarea mt-2" name="message" rows="3" placeholder="Tell them why you want to read together.">{{ old('message') }}</textarea>
                    </div>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <button class="kid-button" type="submit">Send Invite</button>
                    <a class="kid-button kid-button-secondary" href="{{ route('shares.index') }}">View Shares</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
