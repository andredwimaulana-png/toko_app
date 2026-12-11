<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\Transaction;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private function ambilData(Request $request): array
    {
        $request->validate([
            'dari'    => ['nullable', 'date'],
            'sampai'  => ['nullable', 'date', 'after_or_equal:dari'],
            'metode'  => ['nullable', 'in:saldo,qris'],
            'petugas' => ['nullable', 'regex:/^(none|\d+)$/'],
        ]);

        $dari    = $request->input('dari')   ?: now()->startOfMonth()->toDateString();
        $sampai  = $request->input('sampai') ?: now()->toDateString();
        $metode  = (string) $request->input('metode', '');
        $petugas = (string) $request->input('petugas', '');

        // Semua transaksi sukses pada periode (QRIS yang belum dikonfirmasi tidak ikut)
        $semua = Transaction::with([
                'user:id,name,username',
                'petugas:id,name',
                'details.product:id,judul',
            ])
            ->where('status', 'success')
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->when($petugas === 'none', fn ($q) => $q->whereNull('petugas_id'))
            ->when(ctype_digit($petugas), fn ($q) => $q->where('petugas_id', (int) $petugas))
            ->orderByDesc('created_at')
            ->get();

        // Ringkasan pemasukan: selalu menghitung kedua metode
        $qris  = $semua->where('payment_method', 'qris');
        $saldo = $semua->filter(fn ($t) => $t->payment_method !== 'qris');

        // Tabel mengikuti pilihan metode bayar
        $transactions = match ($metode) {
            'qris'  => $qris->values(),
            'saldo' => $saldo->values(),
            default => $semua,
        };

        return [
            'dari'          => $dari,
            'sampai'        => $sampai,
            'metode'        => $metode,
            'petugas'       => $petugas,
            'daftarPetugas' => User::where('role', 'petugas')->orderBy('name')->get(['id', 'name']),
            'transactions'  => $transactions,

            'totalPendapatan' => (int) $semua->sum('total_belanja'),
            'jumlahTransaksi' => $semua->count(),
            'totalBuku'       => (int) $semua->sum(fn ($t) => $t->details->sum('qty')),

            'totalSaldo'  => (int) $saldo->sum('total_belanja'),
            'jumlahSaldo' => $saldo->count(),
            'totalQris'   => (int) $qris->sum('total_belanja'),
            'jumlahQris'  => $qris->count(),
        ];
    }

    public function index(Request $request)
    {
        return view('admin.laporan', $this->ambilData($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->ambilData($request);

        return Pdf::loadView('admin.laporan_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download('laporan-penjualan-' . $data['dari'] . '_sd_' . $data['sampai'] . '.pdf');
    }

    public function excel(Request $request)
    {
        $data = $this->ambilData($request);

        return Excel::download(
            new LaporanExport($data['transactions'], [
                'totalSaldo'  => $data['totalSaldo'],
                'jumlahSaldo' => $data['jumlahSaldo'],
                'totalQris'   => $data['totalQris'],
                'jumlahQris'  => $data['jumlahQris'],
            ]),
            'laporan-penjualan-' . $data['dari'] . '_sd_' . $data['sampai'] . '.xlsx'
        );
    }
}