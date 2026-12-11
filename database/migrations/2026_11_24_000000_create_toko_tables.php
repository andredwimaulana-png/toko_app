<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Produk (Buku)
        if (!Schema::hasTable('tbl_produk')) {
            Schema::create('tbl_produk', function (Blueprint $table) {
                $table->id('id_produk');
                $table->string('judul_buku', 150);
                $table->string('penulis', 100);
                $table->string('kategori', 50)->default('Komedi');
                $table->decimal('harga', 12, 2);
                $table->integer('stok')->default(0);
                $table->timestamps();
            });
        }

        // 2. Tabel Detail Transaksi (Untuk Kasir)
        if (!Schema::hasTable('tbl_detail_transaksi')) {
            Schema::create('tbl_detail_transaksi', function (Blueprint $table) {
                $table->id('id_detail');
                $table->unsignedBigInteger('id_transaksi');
                $table->unsignedBigInteger('id_produk');
                $table->integer('qty');
                $table->decimal('subtotal', 12, 2);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_detail_transaksi');
        Schema::dropIfExists('tbl_produk');
    }
};