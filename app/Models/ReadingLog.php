<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingLog extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'log_date',
        'pages_read',
        'minutes_read',
        'summary',
        'characters',
        'setting',
        'theme',
        'new_words',
        'favorite_quote',
        'mood',
    ];

    protected $casts = [
        'log_date' => 'date',
        'pages_read' => 'integer',
        'minutes_read' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
