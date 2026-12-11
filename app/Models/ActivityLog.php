<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'activity', 'description', 'occurred_at'];

    /**
     * Membuat catatan aktivitas dengan pengguna dan waktu saat ini sebagai nilai bawaan.
     */
    public static function record(string $activity, ?string $description = null, ?User $user = null): void
    {
        static::create([
            'user_id' => $user?->id ?? auth()->id(),
            'activity' => $activity,
            'description' => $description,
            'occurred_at' => now(),
        ]);
    }

    protected function casts(): array
    {
        return ['occurred_at' => 'datetime'];
    }

    /**
     * Menghubungkan catatan aktivitas dengan akun yang melakukannya.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
