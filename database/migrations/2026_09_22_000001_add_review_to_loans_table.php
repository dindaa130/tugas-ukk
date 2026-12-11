<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom ulasan opsional pada transaksi peminjaman.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->text('review')->nullable()->after('status');
        });
    }

    /**
     * Menghapus kolom ulasan dari transaksi peminjaman.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->dropColumn('review');
        });
    }
};
