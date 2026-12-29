<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['chat_session_id', 'role', 'content', 'is_crisis'])]
class ChatMessage extends Model
{
    /**
     * Konversi tipe data kolom.
     */
    protected function casts(): array
    {
        return [
            'is_crisis' => 'boolean',
            'content'   => 'encrypted', // isi chat tersimpan terenkripsi di database
        ];
    }

    /**
     * Percakapan tempat pesan ini berada.
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(ChatSession::class, 'chat_session_id');
    }
}