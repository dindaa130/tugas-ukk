<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan NISN unik dan informasi kelas untuk akun peminjam siswa.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nisn', 10)->nullable()->unique()->after('email');
            $table->string('class', 50)->nullable()->after('nisn');
        });
    }

    /**
     * Menghapus kolom NISN dan kelas.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nisn']);
            $table->dropColumn(['nisn', 'class']);
        });
    }
};
