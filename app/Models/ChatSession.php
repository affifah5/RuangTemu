<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'title'])]
class ChatSession extends Model
{
    /**
     * Pemilik percakapan (mahasiswa).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Semua pesan di dalam percakapan ini.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }
}