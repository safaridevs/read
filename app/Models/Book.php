<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'author',
        'illustrator',
        'genre',
        'pages_total',
        'cover_color',
        'cover_path',
        'summary',
    ];

    protected $casts = [
        'pages_total' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function readingLogs(): HasMany
    {
        return $this->hasMany(ReadingLog::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(BookShare::class);
    }
}
