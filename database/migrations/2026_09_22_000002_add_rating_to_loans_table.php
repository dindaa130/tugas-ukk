<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom rating bintang yang boleh kosong.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->unsignedTinyInteger('rating')->nullable()->after('review');
        });
    }

    /**
     * Menghapus kolom rating dari transaksi peminjaman.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->dropColumn('rating');
        });
    }
};
