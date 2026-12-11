<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class StrukController extends Controller
{
    public function show(Transaction $transaction)
    {
        $viewer = auth()->user();

        // User biasa hanya boleh melihat nota miliknya sendiri
        if ($viewer->role === 'user' && $transaction->user_id !== $viewer->id) {
            abort(403);
        }

        // Nota baru ada setelah pembayaran sukses (QRIS menunggu konfirmasi petugas)
        if ($transaction->status !== 'success') {
            if ($viewer->role === 'user') {
                return redirect()->route('qris.show', $transaction);
            }
            abort(404, 'Nota belum tersedia: pembayaran belum dikonfirmasi.');
        }

        $transaction->load(['user', 'details.product']);

        return view('struk', compact('transaction'));
    }
}