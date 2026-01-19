<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingLog;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class ReadingLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $logs = ReadingLog::query()
            ->where('user_id', $request->user()->id)
            ->with('book')
            ->latest('log_date')
            ->get();

        $stats = $this->buildDelightStats($logs);

        return view('reading-logs.index', compact('logs', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, ?Book $book = null)
    {
        if ($book && $book->user_id !== $request->user()->id) {
            abort(404);
        }

        $books = Book::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('title')
            ->get();

        $selectedBookId = $book?->id ?? $request->query('book');
        $defaultLogDate = $request->query('log_date');
        if ($defaultLogDate && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $defaultLogDate)) {
            $defaultLogDate = null;
        }

        return view('reading-logs.create', compact('books', 'selectedBookId', 'defaultLogDate'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateLog($request);
        $data['user_id'] = $request->user()->id;

        $log = ReadingLog::create($data);

        return redirect()
            ->route('reading-logs.show', $log)
            ->with('status', 'Reading log saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ReadingLog $readingLog)
    {
        $this->ensureOwner($request, $readingLog);

        $readingLog->load('book');

        $stats = $this->buildDelightStats(
            ReadingLog::query()
                ->where('user_id', $request->user()->id)
                ->get(['log_date', 'pages_read', 'minutes_read', 'favorite_quote', 'mood'])
        );

        return view('reading-logs.show', compact('readingLog', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, ReadingLog $readingLog)
    {
        $this->ensureOwner($request, $readingLog);

        $books = Book::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('title')
            ->get();

        return view('reading-logs.edit', compact('readingLog', 'books'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReadingLog $readingLog)
    {
        $this->ensureOwner($request, $readingLog);

        $readingLog->update($this->validateLog($request));

        return redirect()
            ->route('reading-logs.show', $readingLog)
            ->with('status', 'Reading log updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ReadingLog $readingLog)
    {
        $this->ensureOwner($request, $readingLog);

        $readingLog->delete();

        return redirect()
            ->route('reading-logs.index')
            ->with('status', 'Reading log removed.');
    }

    private function ensureOwner(Request $request, ReadingLog $readingLog): void
    {
        if ($readingLog->user_id !== $request->user()->id) {
            abort(404);
        }
    }

    private function validateLog(Request $request): array
    {
        return $request->validate([
            'book_id' => [
                'required',
                Rule::exists('books', 'id')->where('user_id', $request->user()->id),
            ],
            'log_date' => ['required', 'date'],
            'pages_read' => ['nullable', 'integer', 'min:0'],
            'minutes_read' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string'],
            'characters' => ['nullable', 'string'],
            'setting' => ['nullable', 'string'],
            'theme' => ['nullable', 'string'],
            'new_words' => ['nullable', 'string'],
            'favorite_quote' => ['nullable', 'string'],
            'mood' => ['nullable', 'string', 'max:32'],
        ]);
    }

    private function buildDelightStats(Collection $logs): array
    {
        $logDates = $logs->pluck('log_date')
            ->filter()
            ->map(fn ($date) => $date->toDateString())
            ->unique()
            ->values();

        $logDateSet = $logDates->flip();
        $cursor = now()->startOfDay();
        if (! $logDateSet->has($cursor->toDateString())) {
            $cursor->subDay();
        }

        $streak = 0;
        $streakDates = [];
        while ($logDateSet->has($cursor->toDateString())) {
            $streak++;
            $streakDates[] = $cursor->toDateString();
            $cursor->subDay();
        }

        $weekStart = now()->startOfDay()->subDays(6);
        $weeklyLogs = $logs->filter(
            fn ($log) => $log->log_date && $log->log_date->greaterThanOrEqualTo($weekStart)
        );

        $favoriteMood = $logs->whereNotNull('mood')
            ->groupBy('mood')
            ->map->count()
            ->sortDesc()
            ->keys()
            ->first();

        $highlightQuote = $logs->first(fn ($log) => ! empty($log->favorite_quote));

        return [
            'streak' => $streak,
            'streak_dates' => $streakDates,
            'weekly_pages' => $weeklyLogs->sum('pages_read'),
            'weekly_minutes' => $weeklyLogs->sum('minutes_read'),
            'total_pages' => $logs->sum('pages_read'),
            'total_minutes' => $logs->sum('minutes_read'),
            'favorite_mood' => $favoriteMood,
            'highlight_quote' => $highlightQuote?->favorite_quote,
        ];
    }
}
