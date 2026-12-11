<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #000; }
        h2 { text-align: center; margin: 0; }
        .sub { text-align: center; margin: 2px 0 12px; }
        .ringkas { margin-bottom: 10px; }
        .ringkas td { padding: 2px 8px 2px 0; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #444; padding: 4px 5px; vertical-align: top; }
        table.data th { background: #e9ecef; }
        .r { text-align: right; }
        .total td { font-weight: bold; background: #f5f5f5; }
    </style>
</head>
<body>
    @php
        $namaPetugas = 'Semua';
        if ($petugas === 'none') {
            $namaPetugas = 'Tanpa petugas';
        } elseif (ctype_digit($petugas)) {
            $namaPetugas = optional($daftarPetugas->firstWhere('id', (int) $petugas))->name ?? ('Petugas #' . $petugas);
        }
    @endphp

    <h2>LAPORAN PENJUALAN</h2>
    <div class="sub">ANDZZVG BUKU &mdash; Jl. Soekarno Hatta, Kertosari, Babadan, Ponorogo</div>

    <table class="ringkas">
        <tr><td>Periode</td><td>: {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</td></tr>
        <tr><td>Metode bayar (tabel)</td><td>: {{ $metode === 'qris' ? 'QRIS' : ($metode === 'saldo' ? 'Saldo' : 'Semua') }}</td></tr>
        <tr><td>Petugas</td><td>: {{ $namaPetugas }}</td></tr>
        <tr><td>Jumlah transaksi (tabel)</td><td>: {{ $transactions->count() }}</td></tr>
        <tr><td>Buku terjual (tabel)</td><td>: {{ $transactions->sum(fn ($t) => $t->details->sum('qty')) }}</td></tr>
        <tr><td>Dicetak</td><td>: {{ now()->format('d/m/Y H:i') }}</td></tr>
    </table>

    <table class="ringkas">
        <tr><td colspan="2"><strong>Ringkasan pemasukan periode (semua metode)</strong></td></tr>
        <tr><td>Total pendapatan</td><td>: Rp {{ number_format($totalPendapatan, 0, ',', '.') }} ({{ $jumlahTransaksi }} transaksi)</td></tr>
        <tr><td>Lewat Saldo</td><td>: Rp {{ number_format($totalSaldo, 0, ',', '.') }} ({{ $jumlahSaldo }} transaksi)</td></tr>
        <tr><td>Lewat QRIS</td><td>: Rp {{ number_format($totalQris, 0, ',', '.') }} ({{ $jumlahQris }} transaksi)</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Detail Buku</th>
                <th>Metode</th>
                <th>Petugas</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($transactions as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $t->user->nama_tampil ?? '-' }}</td>
                <td>{{ $t->details->map(fn ($d) => $d->qty . 'x ' . ($d->product->judul ?? '-'))->implode(', ') }}</td>
                <td>{{ $t->payment_method === 'qris' ? 'QRIS' : 'Saldo' }}</td>
                <td>{{ $t->petugas?->name ?? '-' }}</td>
                <td class="r">{{ number_format($t->total_belanja, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align:center">Tidak ada transaksi.</td></tr>
        @endforelse
            <tr class="total">
                <td colspan="6" class="r">TOTAL {{ $metode === '' ? 'PENDAPATAN' : 'METODE ' . strtoupper($metode) }}</td>
                <td class="r">{{ number_format($transactions->sum('total_belanja'), 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>