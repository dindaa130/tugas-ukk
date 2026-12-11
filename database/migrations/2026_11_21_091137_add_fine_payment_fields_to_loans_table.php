<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan tanggal jatuh tempo, nominal denda, dan waktu pelunasannya.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->timestamp('due_date')->nullable()->after('borrowed_at');
            $table->unsignedInteger('fine_amount')->default(0)->after('due_date');
            $table->timestamp('fine_paid_at')->nullable()->after('fine_amount');
        });
    }

    /**
     * Menghapus kolom jatuh tempo dan pembayaran denda.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['due_date', 'fine_amount', 'fine_paid_at']);
        });
    }
};
