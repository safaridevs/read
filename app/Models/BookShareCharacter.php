<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookShareCharacter extends Model
{
    protected $fillable = [
        'book_share_id',
        'user_id',
        'name',
        'description',
    ];

    public function share(): BelongsTo
    {
        return $this->belongsTo(BookShare::class, 'book_share_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
