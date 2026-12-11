<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * File migrasi ini tidak mengubah skema; kolom denda dibuat oleh migrasi berikutnya.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            //
        });
    }

    /**
     * Tidak ada perubahan skema yang perlu dibatalkan oleh file ini.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            //
        });
    }
};
