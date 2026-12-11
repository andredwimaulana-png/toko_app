<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Petugas - Andzzvg Buku</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
        h1 { font-size: 15px; margin: 0; }
        .alamat { font-size: 9px; color: #555; margin: 2px 0 8px; }
        .judul { font-size: 12px; font-weight: bold; margin: 10px 0 2px; }
        .periode { margin-bottom: 8px; color: #333; }
        .ringkasan { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .ringkasan td { border: 1px solid #ccc; padding: 6px 8px; width: 25%; }
        .ringkasan.tiga td { width: 33%; }
        .ringkasan .label { font-size: 9px; color: #555; }
        .ringkasan .nilai { font-size: 12px; font-weight: bold; }
        .ringkasan .ket { font-size: 8px; color: #666; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #999; padding: 4px 5px; vertical-align: top; }
        table.data th { background: #e9ecef; text-align: left; }
        .kanan { text-align: right; }
        .tengah { text-align: center; }
        .kosong { text-align: center; padding: 14px; color: #666; }
        .ttd { margin-top: 24px; width: 100%; }
        .ttd td { width: 50%; text-align: center; }
    </style>
</head>
<body>

    <h1>ANDZZVG BUKU</h1>
    <div class="alamat">Jl. Soekarno Hatta, Kertosari, Babadan, Ponorogo</div>
    <hr>

    <div class="judul">
        {{ $tab === 'transaksi' ? 'LAPORAN RIWAYAT TRANSAKSI' : 'LAPORAN RIWAYAT TOP UP' }}
    </div>
    <div class="periode">
        Periode: {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}
        @if ($tab === 'transaksi' && $metode !== '') | Metode bayar: {{ $metode === 'qris' ? 'QRIS' : 'Saldo' }} @endif
        <br>Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>

    @if ($tab === 'transaksi')

        <table class="ringkasan">
            <tr>
                <td>
                    <div class="label">Total Masuk</div>
                    <div class="nilai">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                    <div class="ket">{{ $jumlahTransaksi }} transaksi, {{ $totalBukuTerjual }} buku</div>
                </td>
                <td>
                    <div class="label">Lewat Saldo</div>
                    <div class="nilai">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
                    <div class="ket">{{ $jumlahSaldo }} transaksi</div>
                </td>
                <td>
                    <div class="label">Lewat QRIS</div>
                    <div class="nilai">Rp {{ number_format($totalQris, 0, ',', '.') }}</div>
                    <div class="ket">{{ $jumlahQris }} transaksi</div>
                </td>
            </tr>
        </table>

        <table class="data">
            <thead>
                <tr>
                    <th class="tengah" style="width:28px">No</th>
                    <th style="width:78px">Tanggal</th>
                    <th style="width:90px">Pelanggan</th>
                    <th>Detail Buku</th>
                    <th style="width:50px">Metode</th>
                    <th class="kanan" style="width:75px">Total</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->user->nama_tampil ?? '-' }}</td>
                    <td>{{ $t->details->map(fn ($d) => $d->qty . 'x ' . ($d->product->judul ?? '-'))->implode(', ') }}</td>
                    <td>{{ $t->payment_method === 'qris' ? 'QRIS' : 'Saldo' }}</td>
                    <td class="kanan">Rp {{ number_format($t->total_belanja, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="kosong">Belum ada transaksi di periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>

    @else

        <table class="ringkasan tiga">
            <tr>
                <td><div class="label">Total Top Up Berhasil</div><div class="nilai">Rp {{ number_format($totalTopupBerhasil, 0, ',', '.') }}</div></td>
                <td><div class="label">Jumlah Top Up Berhasil</div><div class="nilai">{{ $jumlahTopupBerhasil }}</div></td>
                <td><div class="label">Menunggu Persetujuan</div><div class="nilai">{{ $jumlahTopupPending }}</div></td>
            </tr>
        </table>

        <table class="data">
            <thead>
                <tr>
                    <th class="tengah" style="width:28px">No</th>
                    <th style="width:80px">Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="kanan" style="width:80px">Nominal</th>
                    <th style="width:60px">Status</th>
                    <th style="width:90px">Diproses oleh</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($topups as $t)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->user->nama_tampil ?? '-' }}</td>
                    <td class="kanan">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                    <td>{{ $t->status === 'success' ? 'Berhasil' : 'Menunggu' }}</td>
                    <td>{{ $t->petugas->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="kosong">Belum ada top up di periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>

    @endif

    <table class="ttd">
        <tr>
            <td></td>
            <td>
                Ponorogo, {{ now()->format('d/m/Y') }}<br>Petugas<br><br><br><br>
                ( {{ auth()->user()->name ?? '................' }} )
            </td>
        </tr>
    </table>

</body>
</html>