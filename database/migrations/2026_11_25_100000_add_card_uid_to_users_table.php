<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'card_uid')) {
            Schema::table('users', function (Blueprint $table) {
                // String supaya angka nol di depan (0009411133) tidak hilang
                $table->string('card_uid', 50)->nullable()->unique()->after('saldo');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'card_uid')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['card_uid']);
                $table->dropColumn('card_uid');
            });
        }
    }
};