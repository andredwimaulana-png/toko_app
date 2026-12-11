<?php

namespace App\Console\Commands;

use App\Services\DuitkuService;
use Illuminate\Console\Command;

class DuitkuMetode extends Command
{
    protected $signature = 'duitku:metode {nominal=10000 : Nominal contoh untuk daftar metode}';

    protected $description = 'Tes kunci Duitku dan tampilkan metode pembayaran yang aktif';

    public function handle(DuitkuService $duitku): int
    {
        if (! $duitku->terkonfigurasi()) {
            $this->error('DUITKU_MERCHANT_CODE atau DUITKU_API_KEY di .env masih kosong.');
            $this->line('Setelah mengisi .env, jalankan: php artisan optimize:clear');

            return self::FAILURE;
        }

        $this->line('Lingkungan : ' . config('duitku.env'));
        $this->line('Kode proyek: ' . $duitku->merchantCode());

        try {
            $metode = $duitku->daftarMetode((int) $this->argument('nominal'));
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            $this->line('Periksa: kode proyek, API key, dan DUITKU_ENV harus berasal dari lingkungan yang sama (sandbox atau production).');

            return self::FAILURE;
        }

        $qris = ['SP', 'NQ', 'GQ', 'SQ'];

        $baris = collect($metode)->map(fn ($m) => [
            $m['paymentMethod'] ?? '-',
            $m['paymentName'] ?? '-',
            $m['totalFee'] ?? '0',
            in_array($m['paymentMethod'] ?? '', $qris, true) ? 'QRIS' : '',
        ])->all();

        $this->table(['Kode', 'Nama', 'Biaya', 'Jenis'], $baris);

        $aktif = collect($metode)->pluck('paymentMethod')->all();

        if (! array_intersect($qris, $aktif)) {
            $this->warn('Belum ada channel QRIS yang aktif di proyek ini. Aktifkan lewat portal Duitku atau hubungi Duitku.');
        } else {
            $this->info('Kunci valid. Isi DUITKU_QRIS_METHOD di .env dengan salah satu kode QRIS di atas.');
        }

        return self::SUCCESS;
    }
}