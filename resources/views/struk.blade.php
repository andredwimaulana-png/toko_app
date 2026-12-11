<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota #{{ $transaction->id }} | ANDZZVG BUKU</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #ddd;
            color: #000;
            font-family: "Courier New", Courier, monospace;
            line-height: 1.3;
        }

        .toolbar {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            font-family: Arial, sans-serif;
        }
        .toolbar button, .toolbar a {
            padding: 8px 14px;
            border: 1px solid #222;
            border-radius: 5px;
            background: #fff;
            color: #222;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }
        .toolbar button { background: #222; color: #fff; }

        /* Semua ukuran di dalam nota memakai "em", jadi ikut membesar/mengecil bersama font-size */
        .struk {
            background: #fff;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        /* Layar: nota besar di tengah */
        @media screen {
            .struk {
                width: 440px;
                font-size: 22px;
                margin: 0 auto 24px;
                padding: .4em .6em;
                box-shadow: 0 2px 8px rgba(0,0,0,.25);
            }
        }

        /* Cetak: nota memenuhi lebar kertas, huruf besar */
        @page { margin: 0; }
        @media print {
            html, body {
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff;
            }
            .toolbar { display: none !important; }
            .struk {
                width: 100%;
                font-size: 5vw;      /* BESAR-KECIL NOTA: ubah angka ini */
                padding: .4em .6em;
                margin: 0;
                box-shadow: none;
            }
        }

        .tengah { text-align: center; }
        .nama-toko { font-size: 1.6em; letter-spacing: .05em; }
        .subjudul { font-size: .9em; }
        .mini { font-size: .85em; }
        .blok { margin-top: .3em; }

        .garis { border-top: .08em dashed #000; margin: .35em 0; }
        .garis-tebal { border-top: .12em solid #000; margin: .25em 0; }

        .baris {
            display: flex;
            justify-content: space-between;
            gap: .5em;
        }
        .baris span:last-child { text-align: right; }

        .item { margin-top: .35em; break-inside: avoid; }
        .item-harga { padding-left: .5em; }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: .35em;
        }
        .total-angka { font-size: 1.4em; }

        .footer { margin-top: .5em; font-size: .9em; }
        .footer-title { font-size: 1.3em; }
    </style>
</head>
<body>

<div class="toolbar">
    <button type="button" onclick="window.print()">Cetak Nota</button>
    <a href="{{ url()->previous() }}">Kembali</a>
</div>

<div class="struk">
    <div class="tengah">
        <div class="nama-toko">ANDZZVG BUKU</div>
        <div class="subjudul">TOKO BUKU</div>
        <div class="garis-tebal"></div>
        <div class="mini">Jl. Soekarno Hatta</div>
        <div class="mini">Kertosari, Babadan, Ponorogo</div>
        <div class="mini">Telp: 0857-0857-8056</div>
    </div>

    <div class="garis"></div>
    <div class="tengah">NOTA PEMBELIAN</div>

    <div class="blok">
        <div class="baris"><span>No</span><span>#{{ $transaction->id }}</span></div>
        <div class="baris"><span>Tanggal</span><span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="baris"><span>Pelanggan</span><span>{{ \Illuminate\Support\Str::limit($transaction->user->name, 16, '..') }}</span></div>
        <div class="baris"><span>Kasir</span><span>Andre Dwi Maulana</span></div>
    </div>

    <div class="garis"></div>
    <div class="tengah">DETAIL PEMBELIAN</div>

    <div class="blok">
        @forelse ($transaction->details as $d)
            <div class="item">
                <div>{{ $d->product->judul }}</div>
                <div class="baris item-harga">
                    <span>{{ $d->qty }} x {{ number_format($d->subtotal / max($d->qty, 1), 0, ',', '.') }}</span>
                    <span>{{ number_format($d->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        @empty
            <div class="tengah mini">Tidak ada item</div>
        @endforelse
    </div>

    <div class="garis"></div>

    <div class="total">
        <span>TOTAL</span>
        <span class="total-angka">Rp {{ number_format($transaction->total_belanja, 0, ',', '.') }}</span>
    </div>

    <div class="blok">
        <div class="baris"><span>Bayar (Saldo)</span><span>Rp {{ number_format($transaction->total_belanja, 0, ',', '.') }}</span></div>
        <div class="baris"><span>Kembali</span><span>Rp 0</span></div>
    </div>

    <div class="garis"></div>

    <div class="footer tengah">
        <div class="footer-title">TERIMA KASIH!</div>
        <div class="blok">Sudah berbelanja di</div>
        <div>ANDZZVG BUKU</div>
        <div class="garis"></div>
        <div>BARANG YANG SUDAH DIBELI</div>
        <div>TIDAK DAPAT DIKEMBALIKAN</div>
        <div class="blok">Simpan nota ini sebagai bukti transaksi.</div>
        <div class="garis-tebal"></div>
        <div class="mini">Dicetak: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
</div>

@if (request('print'))
<script>window.addEventListener('load', () => setTimeout(() => window.print(), 500));</script>
@endif
</body>
</html>