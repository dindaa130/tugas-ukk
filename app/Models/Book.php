<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mewakili data buku dan relasinya dengan peminjaman, ulasan, serta pengguna favorit.
 */
class Book extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi sekaligus, misalnya saat buku disimpan dari form.
     */
    protected $fillable = ['title', 'slug', 'author', 'category', 'image', 'description', 'stock'];

    /**
     * Gunakan slug sebagai pengenal buku pada URL, bukan ID angka.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Mengambil seluruh data peminjaman yang terkait dengan buku ini.
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Mengambil ulasan dari peminjaman yang sudah dikembalikan dan memiliki ulasan.
     */
    public function reviews(): HasMany
    {
        return $this->loans()
            ->where('status', 'returned')
            ->whereNotNull('review')
            ->with('user');
    }

    /**
     * Mengambil pengguna yang menandai buku ini sebagai favorit.
     */
    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'book_user_favorites')->withTimestamps();
    }
}
