<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\DuitkuService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class QrisController extends Controller
{
    /** Pastikan transaksi milik user yang sedang login. */
    private function pastikanMilikSendiri(Transaction $transaction): void
    {
        abort_unless($transaction->user_id === auth()->id(), 403);
    }

    /** Tombol simulasi hanya untuk uji lokal dengan Duitku sandbox. */
    private function bolehSimulasi(): bool
    {
        return app()->environment('local') && config('duitku.env') === 'sandbox';
    }

    public function show(Transaction $transaction, DuitkuService $duitku)
    {
        $this->pastikanMilikSendiri($transaction);

        if ($transaction->payment_method !== 'qris') {
            return redirect()->route('user.katalog');
        }

        // Sudah dibayar -> langsung ke nota
        if ($transaction->status === 'success') {
            return redirect()->route('struk.show', $transaction);
        }

        $payload = null;
        $galat   = null;

        if ($transaction->status === 'pending') {
            try {
                $transaction = $this->siapkanQr($transaction, $duitku);

                // Ternyata sudah terbayar saat dicek ke Duitku
                if ($transaction->status === 'success') {
                    return redirect()->route('struk.show', ['transaction' => $transaction->id, 'print' => 1]);
                }

                $payload = $transaction->qr_string;
            } catch (\Throwable $e) {
                report($e);
                $galat = 'QR pembayaran belum bisa dibuat. Coba lagi beberapa saat, atau batalkan pesanan.';
            }
        }

        $transaction->load('details.product');

        return view('user.qris', [
            'transaction'   => $transaction,
            'payload'       => $payload,
            'galat'         => $galat,
            'bolehSimulasi' => $this->bolehSimulasi(),
        ]);
    }

    /** Dipanggil berkala oleh halaman QRIS untuk mengecek status. */
    public function status(Transaction $transaction, DuitkuService $duitku)
    {
        $this->pastikanMilikSendiri($transaction);

        if ($transaction->status === 'pending' && $transaction->duitku_order_id) {
            try {
                $this->sinkronStatus($transaction, $duitku);
                $transaction->refresh();
            } catch (\Throwable $e) {
                Log::warning('Cek status Duitku gagal: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status'      => $transaction->status,
            'kedaluwarsa' => $transaction->status === 'pending' && $transaction->qrKedaluwarsa(),
            'redirect'    => $transaction->status === 'success'
                ? route('struk.show', ['transaction' => $transaction->id, 'print' => 1])
                : null,
        ]);
    }

    /** Pelanggan membatalkan pesanannya sendiri (selama belum dibayar). */
    public function batal(Transaction $transaction, DuitkuService $duitku)
    {
        $this->pastikanMilikSendiri($transaction);

        // Jangan sampai membatalkan pesanan yang ternyata sudah dibayar
        if ($transaction->status === 'pending' && $transaction->duitku_order_id) {
            try {
                $this->sinkronStatus($transaction, $duitku);
                $transaction->refresh();
            } catch (\Throwable $e) {
                Log::warning('Cek status sebelum batal gagal: ' . $e->getMessage());

                return back()->with('error', 'Status pembayaran belum bisa dipastikan ke Duitku. Coba lagi sebentar lagi.');
            }

            if ($transaction->status === 'success') {
                return redirect()->route('struk.show', ['transaction' => $transaction->id, 'print' => 1]);
            }
        }

        $berhasil = $transaction->cancelPending();

        return redirect()->route('user.katalog')->with(
            'status',
            $berhasil ? 'Pesanan QRIS dibatalkan.' : 'Pesanan ini sudah diproses.'
        );
    }

    /** Simulasi pembayaran (hanya lokal + sandbox). */
    public function simulasi(Transaction $transaction)
    {
        abort_unless($this->bolehSimulasi(), 404);
        $this->pastikanMilikSendiri($transaction);

        if ($transaction->confirmPending(null)) {
            return redirect()->route('struk.show', ['transaction' => $transaction->id, 'print' => 1]);
        }

        return redirect()->route('qris.show', $transaction);
    }

    /**
     * Pastikan transaksi punya QR Duitku yang masih berlaku.
     * Kalau belum ada atau sudah kedaluwarsa, buat yang baru.
     */
    private function siapkanQr(Transaction $trx, DuitkuService $duitku): Transaction
    {
        if (! $duitku->terkonfigurasi()) {
            throw new \RuntimeException('Duitku belum dikonfigurasi (cek DUITKU_MERCHANT_CODE dan DUITKU_API_KEY di .env).');
        }

        // QR yang ada masih berlaku -> pakai lagi
        if ($trx->duitku_order_id && $trx->qr_string && ! $trx->qrKedaluwarsa()) {
            return $trx;
        }

        // QR lama sudah kedaluwarsa: pastikan belum terbayar sebelum membuat yang baru
        if ($trx->duitku_order_id) {
            $this->sinkronStatus($trx, $duitku);
            $trx->refresh();

            if ($trx->status !== 'pending') {
                return $trx;
            }
        }

        $trx->load('user', 'details.product');
        $user = $trx->user;

        // Rincian barang: satu baris per buku, jumlahnya harus sama dengan total
        $items = $trx->details->map(fn ($d) => [
            'name'     => mb_substr($d->qty . 'x ' . ($d->product->judul ?? 'Buku'), 0, 255),
            'price'    => (int) $d->subtotal,
            'quantity' => 1,
        ])->values()->all();

        if (array_sum(array_column($items, 'price')) !== (int) $trx->total_belanja) {
            $items = [];
        }

        $email = (string) $user->email;
        if ($email === '' || strlen($email) > 50) {
            $email = 'pelanggan' . $user->id . '@example.com';
        }

        $expiry  = max(1, (int) config('duitku.expiry_minutes'));
        $orderId = 'TRX' . $trx->id . '-' . Str::upper(Str::random(6));

        $hasil = $duitku->buatTransaksi(
            $orderId,
            (int) $trx->total_belanja,
            (string) config('duitku.qris_method'),
            'Pembelian buku Andzzvg Buku #' . $trx->id,
            $email,
            (string) $user->nama_tampil,
            config('duitku.callback_url') ?: route('duitku.callback'),
            route('qris.show', $trx),
            $items,
            $expiry
        );

        if (empty($hasil['qrString'])) {
            throw new \RuntimeException('Duitku tidak mengirim qrString. Pastikan DUITKU_QRIS_METHOD adalah metode QRIS yang aktif.');
        }

        $trx->update([
            'duitku_order_id'   => $orderId,
            'duitku_reference'  => $hasil['reference'] ?? null,
            'qr_string'         => $hasil['qrString'],
            'duitku_expired_at' => now()->addMinutes($expiry),
        ]);

        return $trx;
    }

    /** Tanyakan status ke Duitku; kalau sudah dibayar (dan nominal cocok), tandai sukses. */
    private function sinkronStatus(Transaction $trx, DuitkuService $duitku): void
    {
        if (! $trx->duitku_order_id) {
            return;
        }

        $hasil = $duitku->cekStatus($trx->duitku_order_id);

        $lunas     = ($hasil['statusCode'] ?? null) === '00';
        $nominalOk = (int) round((float) ($hasil['amount'] ?? 0)) === (int) $trx->total_belanja;

        if ($lunas && $nominalOk) {
            $trx->confirmPending(null);
        }
    }
}