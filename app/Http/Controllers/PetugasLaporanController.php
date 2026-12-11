<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use App\Models\Transaction;
use App\Services\DuitkuService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PetugasLaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('petugas.laporan', $this->ambilData($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->ambilData($request);

        // PDF hanya memuat transaksi yang sudah berhasil
        $data['transactions'] = $data['transactions']->where('status', 'success')->values();

        $namaFile = 'laporan-petugas-' . $data['tab'] . '-' . $data['dari'] . '-sd-' . $data['sampai'] . '.pdf';

        return Pdf::loadView('petugas.laporan_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download($namaFile);
    }

    /** Konfirmasi manual (hanya untuk transaksi QRIS lama yang bukan lewat Duitku). */
    public function konfirmasi(Transaction $transaction)
    {
        if ($transaction->payment_method !== 'qris') {
            return back()->with('error', 'Hanya pembayaran QRIS yang perlu dikonfirmasi.');
        }

        if ($transaction->lewatGateway()) {
            return back()->with('error', 'Pembayaran ini lewat Duitku dan dikonfirmasi otomatis. Tidak bisa dikonfirmasi manual.');
        }

        return $transaction->confirmPending(auth()->id())
            ? back()->with('status', 'Pembayaran QRIS berhasil dikonfirmasi.')
            : back()->with('error', 'Transaksi ini sudah diproses sebelumnya.');
    }

    /** Petugas membatalkan transaksi QRIS (stok dikembalikan). */
    public function batal(Transaction $transaction, DuitkuService $duitku)
    {
        if ($transaction->payment_method !== 'qris') {
            return back()->with('error', 'Hanya transaksi QRIS yang bisa dibatalkan di sini.');
        }

        if ($transaction->lewatGateway()) {
            if (! $transaction->qrKedaluwarsa()) {
                return back()->with('error', 'QR masih berlaku, pelanggan masih bisa membayar. Tunggu sampai QR kedaluwarsa.');
            }

            // Pastikan tidak ada pembayaran yang terlanjur masuk sebelum dibatalkan
            try {
                $cek = $duitku->cekStatus((string) $transaction->duitku_order_id);

                if (($cek['statusCode'] ?? null) === '00') {
                    $transaction->confirmPending(null);

                    return back()->with('status', 'Ternyata pembayaran sudah masuk, transaksi ditandai berhasil.');
                }
            } catch (\Throwable $e) {
                Log::warning('Cek status sebelum batal (petugas) gagal: ' . $e->getMessage());

                return back()->with('error', 'Status pembayaran belum bisa dipastikan ke Duitku. Coba lagi sebentar lagi.');
            }
        }

        return $transaction->cancelPending(auth()->id())
            ? back()->with('status', 'Transaksi dibatalkan dan stok dikembalikan.')
            : back()->with('error', 'Transaksi ini sudah diproses sebelumnya.');
    }

    /**
     * Data dipakai bersama oleh tampilan web dan ekspor PDF
     * supaya hasilnya selalu sama dengan filter yang sedang aktif.
     */
    private function ambilData(Request $request): array
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'metode' => ['nullable', 'in:saldo,qris'],
            'tab'    => ['nullable', 'in:transaksi,topup'],
        ]);

        $dari   = $request->input('dari')   ?: now()->startOfMonth()->toDateString();
        $sampai = $request->input('sampai') ?: now()->toDateString();
        $metode = (string) $request->input('metode', '');
        $tab    = $request->input('tab', 'transaksi');

        // Semua transaksi pada periode (sukses + QRIS yang menunggu pembayaran)
        $semua = Transaction::with(['user:id,name,username', 'details.product:id,judul'])
            ->whereIn('status', ['success', 'pending'])
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->orderByDesc('created_at')
            ->get();

        // Ringkasan pemasukan: selalu menghitung kedua metode
        $sukses      = $semua->where('status', 'success');
        $suksesQris  = $sukses->where('payment_method', 'qris');
        $suksesSaldo = $sukses->filter(fn ($t) => $t->payment_method !== 'qris');

        // Tabel mengikuti pilihan metode bayar
        $transactions = match ($metode) {
            'qris'  => $semua->where('payment_method', 'qris')->values(),
            'saldo' => $semua->filter(fn ($t) => $t->payment_method !== 'qris')->values(),
            default => $semua,
        };

        // Riwayat top up (hanya difilter tanggal)
        $topups = Topup::with(['user:id,name,username', 'petugas:id,name'])
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->orderByDesc('created_at')
            ->get();

        return [
            'dari'   => $dari,
            'sampai' => $sampai,
            'metode' => $metode,
            'tab'    => $tab,

            'transactions'     => $transactions,
            'jumlahPending'    => $semua->where('status', 'pending')->count(),

            'totalPenjualan'   => (int) $sukses->sum('total_belanja'),
            'jumlahTransaksi'  => $sukses->count(),
            'totalBukuTerjual' => (int) $sukses->sum(fn ($t) => $t->details->sum('qty')),

            'totalSaldo'       => (int) $suksesSaldo->sum('total_belanja'),
            'jumlahSaldo'      => $suksesSaldo->count(),
            'totalQris'        => (int) $suksesQris->sum('total_belanja'),
            'jumlahQris'       => $suksesQris->count(),

            'topups'              => $topups,
            'totalTopupBerhasil'  => (int) $topups->where('status', 'success')->sum('nominal'),
            'jumlahTopupBerhasil' => $topups->where('status', 'success')->count(),
            'jumlahTopupPending'  => $topups->where('status', 'pending')->count(),
        ];
    }
}