<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\DuitkuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DuitkuCallbackController extends Controller
{
    /** Callback dari Duitku (server ke server, tanpa login dan tanpa token CSRF). */
    public function handle(Request $request, DuitkuService $duitku)
    {
        $kodeToko    = (string) $request->input('merchantCode');
        $jumlah      = $request->input('amount');
        $orderId     = $request->input('merchantOrderId');
        $hasilKode   = (string) $request->input('resultCode');
        $tandaTangan = $request->input('signature');

        // 1. Pastikan benar-benar dari Duitku (tanda tangan cocok)
        $valid = $kodeToko === $duitku->merchantCode()
            && $duitku->signatureCallbackValid(
                $jumlah === null ? null : (string) $jumlah,
                $orderId === null ? null : (string) $orderId,
                $tandaTangan === null ? null : (string) $tandaTangan
            );

        if (! $valid) {
            Log::warning('Callback Duitku ditolak: tanda tangan tidak valid', ['order' => $orderId]);

            return response('Bad Signature', 400);
        }

        // 2. Cari transaksinya
        $trx = Transaction::where('duitku_order_id', $orderId)->first();

        if (! $trx) {
            Log::warning('Callback Duitku: transaksi tidak ditemukan', ['order' => $orderId]);

            return response('Not Found', 404);
        }

        // 3. Hanya hasil "00" (berhasil) yang kita proses
        if ($hasilKode !== '00') {
            return response('OK', 200);
        }

        // 4. Nominal harus sama dengan total belanja
        if ((int) round((float) $jumlah) !== (int) $trx->total_belanja) {
            Log::error('Callback Duitku: nominal tidak cocok', [
                'order'  => $orderId,
                'diterima' => $jumlah,
                'total'  => $trx->total_belanja,
            ]);

            return response('Amount Mismatch', 400);
        }

        // 5. Tanya balik ke Duitku untuk memastikan (kalau Duitku sedang tidak bisa dihubungi,
        //    kita percaya callback yang tanda tangannya sudah valid)
        try {
            $cek = $duitku->cekStatus($orderId);

            if (($cek['statusCode'] ?? null) !== '00') {
                Log::warning('Callback Duitku: status di Duitku belum sukses', ['order' => $orderId]);

                return response('OK', 200);
            }
        } catch (\Throwable $e) {
            Log::warning('Verifikasi status Duitku gagal, memakai callback bertanda tangan: ' . $e->getMessage());
        }

        // 6. Tandai lunas
        if ($trx->status === 'pending') {
            $trx->confirmPending(null);
            Log::info('Callback Duitku: pembayaran diterima', ['order' => $orderId]);
        } elseif ($trx->status === 'cancelled') {
            // Uang masuk tapi pesanan sudah dibatalkan: perlu ditangani manual (refund)
            Log::warning('Callback Duitku: PEMBAYARAN MASUK UNTUK PESANAN YANG SUDAH DIBATALKAN, perlu refund manual', [
                'order'       => $orderId,
                'transaction' => $trx->id,
            ]);
        }

        return response('OK', 200);
    }
}