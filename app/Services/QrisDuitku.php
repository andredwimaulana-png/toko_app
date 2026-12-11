<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class QrisDuitku
{
    public function __construct(private DuitkuService $duitku)
    {
    }

    /** Duitku dipakai hanya kalau kode proyek dan API key sudah diisi di .env. */
    public function aktif(): bool
    {
        return $this->duitku->terkonfigurasi();
    }

    /**
     * Pastikan transaksi punya QR dari Duitku. Dibuat sekali, lalu dipakai ulang
     * (membuka halaman QRIS berkali-kali tidak membuat tagihan baru).
     */
    public function siapkanQr(Transaction $trx): string
    {
        return Cache::lock('duitku-buat-' . $trx->id, 20)->block(5, function () use ($trx) {
            $trx->refresh();

            if ($trx->qr_string && $trx->duitku_order_id) {
                return $trx->qr_string;
            }

            $trx->loadMissing('user');

            $orderId = 'ANDZ-' . $trx->id . '-' . now()->format('ymdHis');
            $expiry  = max(1, (int) config('duitku.expiry_minutes', 10));

            $hasil = $this->duitku->buatTransaksi(
                orderId: $orderId,
                nominal: (int) $trx->total_belanja,
                metode: (string) config('duitku.qris_method', 'SP'),
                deskripsi: 'Pembelian buku Andzzvg Buku #' . $trx->id,
                email: (string) $trx->user->email,
                nama: (string) ($trx->user->username ?: $trx->user->name),
                callbackUrl: config('duitku.callback_url') ?: route('duitku.callback'),
                returnUrl: route('qris.show', $trx),
                expiryMenit: $expiry,
            );

            $qr = (string) ($hasil['qrString'] ?? '');

            if ($qr === '') {
                throw new RuntimeException('Duitku tidak mengembalikan QR. Cek channel QRIS (php artisan duitku:metode).');
            }

            $trx->forceFill([
                'duitku_order_id'   => $orderId,
                'duitku_reference'  => $hasil['reference'] ?? null,
                'qr_string'         => $qr,
                'duitku_expired_at' => now()->addMinutes($expiry),
            ])->save();

            return $qr;
        });
    }

    /**
     * Tanya status ke Duitku lalu perbarui transaksi.
     * 00 = berhasil, 01 = menunggu, 02 = gagal atau kedaluwarsa.
     */
    public function sinkronStatus(Transaction $trx): void
    {
        if ($trx->status !== 'pending' || ! $trx->duitku_order_id) {
            return;
        }

        // Jangan menanyakan ke Duitku lebih dari sekali per 5 detik untuk transaksi yang sama
        if (! Cache::add('duitku-cek-' . $trx->id, 1, 5)) {
            return;
        }

        try {
            $hasil = $this->duitku->cekStatus($trx->duitku_order_id);
        } catch (\Throwable $e) {
            report($e);

            return;   // gangguan jaringan atau Duitku: biarkan pending, dicoba lagi nanti
        }

        $kode = $hasil['statusCode'] ?? null;

        if ($kode === '00') {
            $this->lunasi($trx, $hasil['reference'] ?? null);
        } elseif ($kode === '02') {
            $trx->refresh()->cancelPending();   // batalkan dan kembalikan stok
        }
    }

    /** Tandai lunas. Aman dipanggil berkali-kali (callback dan cek status bersamaan). */
    public function lunasi(Transaction $trx, ?string $reference = null): bool
    {
        return DB::transaction(function () use ($trx, $reference) {
            $t = Transaction::lockForUpdate()->find($trx->id);

            if (! $t || $t->status !== 'pending') {
                return false;
            }

            $t->status = 'success';

            if ($reference) {
                $t->duitku_reference = $reference;
            }

            $t->save();

            return true;
        });
    }
}