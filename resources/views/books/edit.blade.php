<x-app-layout>
    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div>
                <h1 class="kid-section-title">Edit Book</h1>
                <p class="kid-subtitle">Update your book details.</p>
            </div>

            <form class="kid-card fair-card p-6" method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('books._form', ['book' => $book])
                <div class="mt-6 flex flex-wrap gap-3">
                    <button class="kid-button" type="submit">Update Book</button>
                    <a class="kid-button kid-button-secondary" href="{{ route('books.show', $book) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
