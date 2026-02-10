<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookShare extends Model
{
    protected $fillable = [
        'book_id',
        'owner_id',
        'recipient_id',
        'status',
        'message',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(BookShareMessage::class);
    }

    public function characters(): HasMany
    {
        return $this->hasMany(BookShareCharacter::class);
    }
}
