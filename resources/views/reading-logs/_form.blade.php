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
        <label class="block text-sm font-semibold text-gray-700">Book</label>
        <select class="kid-select mt-2" name="book_id" required>
            <option value="">Select a book</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}" @selected(old('book_id', $readingLog->book_id ?? $selectedBookId ?? '') == $book->id)>
                    {{ $book->title }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Log Date</label>
        <input class="kid-input mt-2" type="date" name="log_date" value="{{ old('log_date', ($readingLog->log_date ?? null)?->format('Y-m-d') ?? ($defaultLogDate ?? '')) }}" required>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Pages Read</label>
        <input class="kid-input mt-2" type="number" min="0" name="pages_read" value="{{ old('pages_read', $readingLog->pages_read ?? '') }}">
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Minutes Read</label>
        <input class="kid-input mt-2" type="number" min="0" name="minutes_read" value="{{ old('minutes_read', $readingLog->minutes_read ?? '') }}">
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Mood</label>
        <input class="kid-input mt-2" id="mood-input" name="mood" value="{{ old('mood', $readingLog->mood ?? '') }}" placeholder="Happy, curious, brave">
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach (['Happy', 'Curious', 'Brave', 'Calm', 'Excited', 'Thoughtful'] as $moodOption)
                <button class="kid-button kid-button-secondary text-xs px-3 py-1" type="button" data-mood="{{ $moodOption }}">
                    {{ $moodOption }}
                </button>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-4">
    <label class="block text-sm font-semibold text-gray-700">Summary</label>
    <textarea class="kid-textarea mt-2" name="summary" rows="3">{{ old('summary', $readingLog->summary ?? '') }}</textarea>
</div>

<div class="mt-4 grid gap-4 md:grid-cols-2">
    <div>
        <label class="block text-sm font-semibold text-gray-700">Characters</label>
        <textarea class="kid-textarea mt-2" name="characters" rows="3">{{ old('characters', $readingLog->characters ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Setting</label>
        <textarea class="kid-textarea mt-2" name="setting" rows="3">{{ old('setting', $readingLog->setting ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">Theme</label>
        <textarea class="kid-textarea mt-2" name="theme" rows="3">{{ old('theme', $readingLog->theme ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700">New Words</label>
        <textarea class="kid-textarea mt-2" name="new_words" rows="3">{{ old('new_words', $readingLog->new_words ?? '') }}</textarea>
    </div>
</div>

<div class="mt-4">
    <label class="block text-sm font-semibold text-gray-700">Favorite Quote</label>
    <textarea class="kid-textarea mt-2" name="favorite_quote" rows="2">{{ old('favorite_quote', $readingLog->favorite_quote ?? '') }}</textarea>
</div>

<script>
    const moodInput = document.getElementById('mood-input');
    if (moodInput) {
        document.querySelectorAll('[data-mood]').forEach((button) => {
            button.addEventListener('click', () => {
                moodInput.value = button.dataset.mood || '';
                moodInput.focus();
            });
        });
    }
</script>
