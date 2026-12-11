<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Loan extends Model
{
    use HasFactory;

    /** Lama peminjaman standar yang dipakai untuk menghitung jatuh tempo. */
    public const LOAN_PERIOD_DAYS = 3;

    /** Besaran denda untuk setiap hari keterlambatan, dalam rupiah. */
    public const FINE_PER_DAY = 2000;

    protected $fillable = ['user_id', 'borrower_name', 'book_id', 'borrowed_at', 'due_date', 'returned_at', 'status', 'review', 'rating', 'fine_amount', 'fine_paid_at'];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'due_date' => 'datetime',
            'returned_at' => 'datetime',
            'fine_paid_at' => 'datetime',
            'fine_amount' => 'integer',
        ];
    }

    /**
     * Menghitung denda sampai waktu yang diberikan, atau sampai waktu sekarang.
     */
    public function calculateFine(?Carbon $at = null): int
    {
        $dueDate = $this->due_date ?? ($this->borrowed_at?->copy()->addDays(self::LOAN_PERIOD_DAYS));

        if (! $dueDate) {
            return 0;
        }

        $returnDate = $at ?? Carbon::now();
        $overdueDays = $dueDate->copy()->startOfDay()->diffInDays($returnDate->copy()->startOfDay(), false);

        return max(0, $overdueDays) * self::FINE_PER_DAY;
    }

    /**
     * Memeriksa apakah denda pinjaman pada waktu yang diberikan lebih dari nol.
     */
    public function isOverdue(?Carbon $at = null): bool
    {
        return $this->calculateFine($at) > 0;
    }

    /**
     * Mengambil akun peminjam, bila peminjaman terkait dengan akun terdaftar.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mengambil buku yang tercatat pada peminjaman ini.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
