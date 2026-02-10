@if ($errors->any())
    <div class="kid-card-soft fair-soft p-4 mb-6">
        <p class="font-semibold text-rose-600">Please fix the fields below.</p>
        <ul class="mt-2 text-sm text-rose-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="block text-sm font-semibold text-gray-700">Book Title</label>
        <input class="kid-input mt-2" name="title" value="{{ old('title', $book->title ?? '') }}" required>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Author</label>
        <input class="kid-input mt-2" name="author" value="{{ old('author', $book->author ?? '') }}" required>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Illustrator</label>
        <input class="kid-input mt-2" name="illustrator" value="{{ old('illustrator', $book->illustrator ?? '') }}">
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Genre</label>
        <input class="kid-input mt-2" name="genre" value="{{ old('genre', $book->genre ?? '') }}">
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Total Pages</label>
        <input class="kid-input mt-2" type="number" min="1" name="pages_total" value="{{ old('pages_total', $book->pages_total ?? '') }}">
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Cover Color</label>
        <select class="kid-select mt-2" name="cover_color">
            @php
                $colors = ['Sunshine', 'Ocean', 'Mint', 'Berry', 'Lavender', 'Midnight'];
                $selected = old('cover_color', $book->cover_color ?? '');
            @endphp
            <option value="">Pick a color</option>
            @foreach ($colors as $color)
                <option value="{{ $color }}" @selected($selected === $color)>{{ $color }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-gray-700">Cover Photo</label>
        <input class="kid-input mt-2" type="file" name="cover" accept="image/*" capture="environment">
        <p class="mt-2 text-xs text-gray-500">You can take a photo with the camera or pick one from the device.</p>
        @if (!empty($book?->cover_path))
            <div class="mt-3">
                <img class="h-40 w-32 object-cover rounded-2xl border-2 border-amber-200" src="{{ asset('storage/' . $book->cover_path) }}" alt="Book cover">
            </div>
        @endif
    </div>
</div>

<div class="mt-4">
    <label class="block text-sm font-semibold text-gray-700">Book Summary</label>
    <textarea class="kid-textarea mt-2" name="summary" rows="4">{{ old('summary', $book->summary ?? '') }}</textarea>
</div>
