<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('transactions', 'petugas_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                // Petugas yang mengonfirmasi / membatalkan transaksi (kosong untuk transaksi saldo)
                $table->foreignId('petugas_id')
                    ->nullable()
                    ->after('payment_method')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('transactions', 'petugas_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropConstrainedForeignId('petugas_id');
            });
        }
    }
};