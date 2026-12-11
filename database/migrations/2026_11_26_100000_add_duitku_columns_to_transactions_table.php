<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'duitku_order_id')) {
                // Nomor pesanan yang dikirim ke Duitku (dipakai untuk mencocokkan callback)
                $table->string('duitku_order_id', 50)->nullable()->unique()->after('petugas_id');
            }
            if (! Schema::hasColumn('transactions', 'duitku_reference')) {
                $table->string('duitku_reference', 100)->nullable()->after('duitku_order_id');
            }
            if (! Schema::hasColumn('transactions', 'qr_string')) {
                $table->text('qr_string')->nullable()->after('duitku_reference');
            }
            if (! Schema::hasColumn('transactions', 'duitku_expired_at')) {
                $table->timestamp('duitku_expired_at')->nullable()->after('qr_string');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'duitku_order_id')) {
                $table->dropUnique(['duitku_order_id']);
            }
            foreach (['duitku_expired_at', 'qr_string', 'duitku_reference', 'duitku_order_id'] as $kolom) {
                if (Schema::hasColumn('transactions', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};