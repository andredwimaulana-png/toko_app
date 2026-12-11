<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'total_belanja',
        'status',
        'payment_method',
        'petugas_id',
        'duitku_order_id',
        'duitku_reference',
        'qr_string',
        'duitku_expired_at',
    ];

    protected function casts(): array
    {
        return [
            'duitku_expired_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /** Apakah transaksi ini dibayar lewat Duitku (bukan konfirmasi manual)? */
    public function lewatGateway(): bool
    {
        return ! empty($this->duitku_order_id);
    }

    /** Apakah QR Duitku sudah tidak berlaku? */
    public function qrKedaluwarsa(): bool
    {
        return $this->duitku_expired_at !== null && $this->duitku_expired_at->isPast();
    }

    /**
     * Konfirmasi pembayaran: pending -> success.
     * Status dan petugas_id ditulis dalam satu update
     * ($petugasId kosong kalau dikonfirmasi otomatis oleh Duitku).
     * Mengembalikan false kalau transaksi sudah diproses sebelumnya.
     */
    public function confirmPending(?int $petugasId = null): bool
    {
        return DB::transaction(function () use ($petugasId) {
            $trx = static::whereKey($this->id)->lockForUpdate()->first();

            if (! $trx || $trx->status !== 'pending') {
                return false;
            }

            $trx->update([
                'status'     => 'success',
                'petugas_id' => $petugasId,
            ]);

            return true;
        });
    }

    /**
     * Batalkan transaksi pending: stok dikembalikan, status -> cancelled.
     * $petugasId diisi kalau yang membatalkan petugas (kosong kalau user sendiri).
     * Mengembalikan false kalau transaksi sudah diproses sebelumnya.
     */
    public function cancelPending(?int $petugasId = null): bool
    {
        return DB::transaction(function () use ($petugasId) {
            $trx = static::whereKey($this->id)->lockForUpdate()->first();

            if (! $trx || $trx->status !== 'pending') {
                return false;
            }

            foreach ($trx->details as $d) {
                Product::whereKey($d->product_id)->increment('stok', $d->qty);
            }

            $trx->update([
                'status'     => 'cancelled',
                'petugas_id' => $petugasId,
            ]);

            return true;
        });
    }
}