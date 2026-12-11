<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel penghubung buku favorit dengan pasangan pengguna-buku unik.
     */
    public function up(): void
    {
        Schema::create('book_user_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'book_id']);
        });
    }

    /**
     * Menghapus tabel penghubung buku favorit.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_user_favorites');
    }
};
