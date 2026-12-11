<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('transactions', 'payment_method')) {
            Schema::table('transactions', function (Blueprint $table) {
                // saldo = bayar pakai tabungan, qris = bayar lewat QRIS
                $table->string('payment_method', 20)->default('saldo')->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('transactions', 'payment_method')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropColumn('payment_method');
            });
        }
    }
};