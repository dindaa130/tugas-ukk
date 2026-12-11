<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel koleksi buku beserta informasi stok dan sampulnya.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author');
            $table->string('category');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('stock')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel buku beserta seluruh datanya.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
