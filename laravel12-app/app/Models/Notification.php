<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model notifikasi in‑app.
 *
 * @property int         $id
 * @property int         $user_id
 * @property string      $type
 * @property string      $title
 * @property string      $body
 * @property array|null  $data
 * @property \Carbon\Carbon|null $read_at
 */
class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'body',
        'data',
        'read_at',
    ];

    protected $casts = [
        'data'    => 'array',
        'read_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    /** Hanya notifikasi yang belum dibaca. */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    // ─── Static Factory ──────────────────────────────────────────

    /**
     * Shortcut untuk membuat notifikasi dari controller lain.
     *
     * @param int    $userId  ID penerima
     * @param string $type    Tipe notifikasi (new_message, offer_received, …)
     * @param string $title   Judul singkat
     * @param string $body    Isi teks
     * @param array  $data    Data payload untuk deep‑link (opsional)
     */
    public static function send(
        int    $userId,
        string $type,
        string $title,
        string $body,
        array  $data = []
    ): self {
        return static::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'body'    => $body,
            'data'    => empty($data) ? null : $data,
        ]);
    }
}
