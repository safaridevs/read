<x-app-layout>
    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div>
                <h1 class="kid-section-title">Add a New Book</h1>
                <p class="kid-subtitle">Capture the book details before the adventure begins.</p>
            </div>

            <form class="kid-card fair-card p-6" method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
                @csrf
                @include('books._form', ['book' => null])
                <div class="mt-6 flex flex-wrap gap-3">
                    <button class="kid-button" type="submit">Save Book</button>
                    <a class="kid-button kid-button-secondary" href="{{ route('books.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
