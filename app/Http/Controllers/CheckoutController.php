<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'items'          => ['required', 'array', 'min:1'],
            'items.*.id'     => ['required', 'integer', 'exists:products,id'],
            'items.*.qty'    => ['required', 'integer', 'min:1'],
            'payment_method' => ['nullable', 'in:saldo,qris'],
        ]);

        $metode = $data['payment_method'] ?? 'saldo';

        try {
            $transaction = DB::transaction(function () use ($data, $request, $metode) {
                $user = User::lockForUpdate()->findOrFail($request->user()->id);

                $qtyById = collect($data['items'])
                    ->groupBy('id')
                    ->map(fn ($g) => $g->sum('qty'));

                $products = Product::whereIn('id', $qtyById->keys())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                foreach ($qtyById as $id => $qty) {
                    $p = $products[$id];
                    if ($p->stok < $qty) {
                        throw new \RuntimeException("Stok \"{$p->judul}\" tidak cukup (sisa {$p->stok}).");
                    }
                    $total += $p->harga * $qty;
                }

                // Saldo hanya dicek kalau bayar pakai saldo
                if ($metode === 'saldo' && $user->saldo < $total) {
                    throw new \RuntimeException(
                        'Saldo tidak cukup. Total Rp ' . number_format($total, 0, ',', '.') .
                        ', saldo Rp ' . number_format($user->saldo, 0, ',', '.') . '.'
                    );
                }

                $trx = Transaction::create([
                    'user_id'        => $user->id,
                    'total_belanja'  => $total,
                    // Saldo langsung sukses; QRIS menunggu konfirmasi petugas
                    'status'         => $metode === 'qris' ? 'pending' : 'success',
                    'payment_method' => $metode,
                ]);

                foreach ($qtyById as $id => $qty) {
                    $p = $products[$id];

                    $trx->details()->create([
                        'product_id' => $p->id,
                        'qty'        => $qty,
                        'subtotal'   => $p->harga * $qty,
                    ]);

                    // Stok langsung dikurangi (dikembalikan kalau QRIS dibatalkan)
                    $p->decrement('stok', $qty);
                }

                if ($metode === 'saldo') {
                    $user->decrement('saldo', $total);
                }

                return $trx;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if ($transaction->payment_method === 'qris') {
            return response()->json([
                'redirect' => route('qris.show', $transaction),
            ]);
        }

        return response()->json([
            'redirect' => route('struk.show', ['transaction' => $transaction->id, 'print' => 1]),
        ]);
    }
}