<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bayar dengan QRIS - Andzzvg Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold"><i class="bi bi-qr-code me-2"></i>Bayar dengan QRIS</span>
    </div>
</nav>

<div class="container py-4" style="max-width: 480px">

    @if (session('error'))
        <div class="alert alert-danger py-2">{{ session('error') }}</div>
    @endif

    @if ($transaction->status === 'cancelled')

        <div class="card shadow-sm text-center">
            <div class="card-body py-5">
                <i class="bi bi-x-circle text-danger" style="font-size: 3rem"></i>
                <h5 class="fw-bold mt-3">Pesanan dibatalkan</h5>
                <p class="text-muted">Pesanan ini sudah dibatalkan dan stok dikembalikan.</p>
                <a href="{{ route('user.katalog') }}" class="btn btn-primary">Kembali ke Katalog</a>
            </div>
        </div>

    @elseif ($galat)

        <div class="card shadow-sm text-center">
            <div class="card-body py-4">
                <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem"></i>
                <h5 class="fw-bold mt-3">QR belum tersedia</h5>
                <p class="text-muted">{{ $galat }}</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('qris.show', $transaction) }}" class="btn btn-primary">Coba lagi</a>
                    <form method="POST" action="{{ route('qris.batal', $transaction) }}"
                          onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Batalkan pesanan</button>
                    </form>
                </div>
            </div>
        </div>

    @else

        <div class="card shadow-sm">
            <div class="card-body text-center">
                <div class="text-muted">Total yang harus dibayar</div>
                <div class="fs-2 fw-bold text-primary mb-1">
                    Rp {{ number_format($transaction->total_belanja, 0, ',', '.') }}
                </div>

                <div class="alert alert-info py-2 small">
                    Scan QR dengan aplikasi e-wallet atau m-banking yang mendukung QRIS.
                    Nominal sudah terisi otomatis, <strong>jangan diubah</strong>.
                </div>

                <x-qris-dinamis :payload="$payload" />

                @if ($transaction->duitku_expired_at)
                    <div class="small text-muted mb-3">
                        QR berlaku sampai pukul {{ $transaction->duitku_expired_at->format('H:i') }}
                    </div>
                @endif

                <div id="status-box" class="alert alert-secondary py-2 mb-3">
                    <span class="spinner-border spinner-border-sm me-2"></span>
                    Menunggu pembayaran... (terdeteksi otomatis)
                </div>

                <hr>
                <div class="text-start small">
                    <div class="fw-bold mb-1">Pesanan kamu</div>
                    @foreach ($transaction->details as $d)
                        <div class="d-flex justify-content-between">
                            <span>{{ $d->qty }}x {{ $d->product->judul ?? '-' }}</span>
                            <span>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                @if ($bolehSimulasi)
                    <form method="POST" action="{{ route('qris.simulasi', $transaction) }}" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn-outline-success btn-sm">
                            Simulasikan pembayaran (hanya uji lokal)
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('qris.batal', $transaction) }}" class="mt-3"
                      onsubmit="return confirm('Batalkan pesanan ini? Jangan batalkan kalau kamu sudah membayar.')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan pesanan</button>
                </form>
            </div>
        </div>

    @endif
</div>

@if ($transaction->status === 'pending' && ! $galat)
<script>
    const statusUrl = "{{ route('qris.status', $transaction) }}";

    async function cekStatus() {
        try {
            const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            if (data.status === 'success' && data.redirect) {
                const box = document.getElementById('status-box');
                box.className = 'alert alert-success py-2 mb-3';
                box.textContent = 'Pembayaran diterima! Mengalihkan ke nota...';
                window.location.href = data.redirect;
            } else if (data.status === 'cancelled' || data.kedaluwarsa) {
                location.reload();   // QR kedaluwarsa -> halaman membuat QR baru
            }
        } catch (e) { /* abaikan, coba lagi di putaran berikutnya */ }
    }

    setInterval(cekStatus, 5000);
</script>
@endif
</body>
</html>