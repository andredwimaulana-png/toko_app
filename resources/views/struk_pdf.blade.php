<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 0; }
        * { margin: 0; padding: 0; }
        body {
            font-family: 'Courier', monospace;
            font-size: 5.5pt;
            font-weight: bold;
            line-height: 1.2;
            color: #000;
        }
        .wrap  { padding: 1.5mm 2mm; }
        .c     { text-align: center; }
        .r     { text-align: right; }
        .title { font-size: 7.5pt; }
        .line  { border-top: 1px dashed #000; margin: 0.8mm 0; height: 0; }
        table  { width: 100%; border-collapse: collapse; }
        td     { padding: 0; vertical-align: top; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="c title">ANDZZVG BUKU</div>
    <div class="c">Jl. Soekarno Hatta</div>
    <div class="line"></div>

    <table>
        <tr>
            <td>No: #{{ $transaction->id }}</td>
            <td class="r">{{ $transaction->created_at->format('d/m/y H:i') }}</td>
        </tr>
    </table>
    <div>Plg  : {{ \Illuminate\Support\Str::limit($transaction->user->name, 28, '..') }}</div>
    <div>Kasir: Andre Dwi Maulana</div>
    <div class="line"></div>

    <table>
        @foreach ($transaction->details as $d)
            <tr>
                <td>{{ $d->qty }}x {{ \Illuminate\Support\Str::limit($d->product->judul, 26, '..') }}</td>
                <td class="r">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>
    <table>
        <tr><td>TOTAL</td><td class="r">Rp {{ number_format($transaction->total_belanja, 0, ',', '.') }}</td></tr>
        <tr><td>Bayar (Saldo)</td><td class="r">Rp {{ number_format($transaction->total_belanja, 0, ',', '.') }}</td></tr>
        <tr><td>Kembali</td><td class="r">Rp 0</td></tr>
    </table>
    <div class="line"></div>

    <div class="c">Terima kasih atas kunjungan Anda!</div>
</div>
</body>
</html>