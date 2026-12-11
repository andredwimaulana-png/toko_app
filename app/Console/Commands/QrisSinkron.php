<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Services\QrisDuitku;
use Illuminate\Console\Command;

class QrisSinkron extends Command
{
    protected $signature = 'qris:sinkron';

    protected $description = 'Cek pembayaran QRIS Duitku yang masih menunggu: tandai lunas, atau batalkan kalau kedaluwarsa';

    public function handle(QrisDuitku $duitku): int
    {
        if (! $duitku->aktif()) {
            $this->warn('Duitku belum dikonfigurasi di .env.');

            return self::SUCCESS;
        }

        $daftar = Transaction::where('status', 'pending')
            ->where('payment_method', 'qris')
            ->whereNotNull('duitku_order_id')
            ->get();

        foreach ($daftar as $trx) {
            $duitku->sinkronStatus($trx);
        }

        $this->info('Dicek: ' . $daftar->count() . ' transaksi.');

        return self::SUCCESS;
    }
}