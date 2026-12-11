<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyimpan nama peminjam pada transaksi dan mengisi data lama dari akun pengguna.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->string('borrower_name')->nullable()->after('user_id');
            $table->foreignId('user_id')->nullable()->change();
        });

        DB::table('loans')->whereNull('borrower_name')->eachById(function (object $loan): void {
            $name = DB::table('users')->where('id', $loan->user_id)->value('name');

            if ($name !== null) {
                DB::table('loans')->where('id', $loan->id)->update(['borrower_name' => $name]);
            }
        });
    }

    /**
     * Menghapus nama peminjam dan mengembalikan relasi pengguna menjadi wajib.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->dropColumn('borrower_name');
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
