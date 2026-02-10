<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BookShareController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReadingLogController;
use App\Models\Book;
use App\Models\ReadingLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Request $request) {
    $userId = $request->user()->id;

    $recentLogs = ReadingLog::query()
        ->where('user_id', $userId)
        ->with('book')
        ->latest('log_date')
        ->take(5)
        ->get();

    $books = Book::query()
        ->where('user_id', $userId)
        ->withCount('readingLogs')
        ->latest()
        ->take(4)
        ->get();

    $stats = [
        'books' => Book::where('user_id', $userId)->count(),
        'logs' => ReadingLog::where('user_id', $userId)->count(),
        'minutes' => ReadingLog::where('user_id', $userId)->sum('minutes_read'),
        'pages' => ReadingLog::where('user_id', $userId)->sum('pages_read'),
    ];

    return view('dashboard', compact('recentLogs', 'books', 'stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('books', BookController::class);
    Route::resource('reading-logs', ReadingLogController::class);
    Route::get('books/{book}/logs/create', [ReadingLogController::class, 'create'])->name('books.logs.create');
    Route::get('shares', [BookShareController::class, 'index'])->name('shares.index');
    Route::get('books/{book}/share', [BookShareController::class, 'create'])->name('shares.create');
    Route::post('books/{book}/share', [BookShareController::class, 'store'])->name('shares.store');
    Route::get('shares/{bookShare}', [BookShareController::class, 'show'])->name('shares.show');
    Route::post('shares/{bookShare}/accept', [BookShareController::class, 'accept'])->name('shares.accept');
    Route::post('shares/{bookShare}/decline', [BookShareController::class, 'decline'])->name('shares.decline');
    Route::post('shares/{bookShare}/messages', [BookShareController::class, 'storeMessage'])->name('shares.messages.store');
    Route::post('shares/{bookShare}/characters', [BookShareController::class, 'storeCharacter'])->name('shares.characters.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
