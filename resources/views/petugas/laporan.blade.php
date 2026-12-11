<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Petugas - Andzzvg Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold"><i class="bi bi-journal-text me-2"></i>Laporan Petugas</span>
        <a href="/petugas" class="btn btn-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container py-4">

    @if (session('status'))
        <div class="alert alert-success py-2">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger py-2">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger py-2">
            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    @php
        // Tanggal untuk tombol cepat
        $hariIni        = now()->toDateString();
        $awalBulan      = now()->startOfMonth()->toDateString();
        $awalBulanLalu  = now()->subMonthNoOverflow()->startOfMonth()->toDateString();
        $akhirBulanLalu = now()->subMonthNoOverflow()->endOfMonth()->toDateString();
        $cepat = fn ($d, $s) => route('petugas.laporan', ['tab' => $tab, 'dari' => $d, 'sampai' => $s, 'metode' => $metode]);
    @endphp

    <!-- Filter -->
    <form method="GET" action="{{ route('petugas.laporan') }}" class="card card-body shadow-sm mb-3">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label mb-1">Dari tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}" class="form-control">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label mb-1">Sampai tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
            </div>
            @if ($tab === 'transaksi')
                <div class="col-12 col-md-3">
                    <label class="form-label mb-1">Metode bayar</label>
                    <select name="metode" class="form-select">
                        <option value="">Semua</option>
                        <option value="saldo" @selected($metode === 'saldo')>Saldo</option>
                        <option value="qris" @selected($metode === 'qris')>QRIS</option>
                    </select>
                </div>
            @endif
            <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Tampilkan</button>
                <a href="{{ route('petugas.laporan', ['tab' => $tab]) }}" class="btn btn-outline-secondary">Reset</a>

                <span class="vr mx-1 d-none d-md-block"></span>
                <a href="{{ $cepat($hariIni, $hariIni) }}" class="btn btn-outline-primary btn-sm">Hari ini</a>
                <a href="{{ $cepat($awalBulan, $hariIni) }}" class="btn btn-outline-primary btn-sm">Bulan ini</a>
                <a href="{{ $cepat($awalBulanLalu, $akhirBulanLalu) }}" class="btn btn-outline-primary btn-sm">Bulan lalu</a>

                <a href="{{ route('petugas.laporan.pdf', ['dari' => $dari, 'sampai' => $sampai, 'metode' => $metode, 'tab' => $tab]) }}"
                   class="btn btn-danger ms-md-auto">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Ekspor Laporan PDF
                </a>
            </div>
        </div>
    </form>

    <!-- Tab -->
    @php $qs = request()->except('tab'); @endphp
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'transaksi' ? 'active' : '' }}"
               href="{{ route('petugas.laporan', $qs + ['tab' => 'transaksi']) }}">
                <i class="bi bi-receipt me-1"></i>Riwayat Transaksi
                <span class="badge bg-secondary">{{ $transactions->count() }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'topup' ? 'active' : '' }}"
               href="{{ route('petugas.laporan', $qs + ['tab' => 'topup']) }}">
                <i class="bi bi-wallet2 me-1"></i>Riwayat Top Up
                <span class="badge bg-secondary">{{ $topups->count() }}</span>
            </a>
        </li>
    </ul>

    @if ($tab === 'transaksi')

        @if ($jumlahPending > 0)
            <div class="alert alert-warning py-2">
                <i class="bi bi-hourglass-split me-1"></i>
                Ada <strong>{{ $jumlahPending }}</strong> pesanan QRIS yang menunggu pembayaran.
                Pembayaran lewat Duitku terkonfirmasi otomatis.
            </div>
        @endif

        <!-- Ringkasan pemasukan periode (selalu menghitung Saldo dan QRIS) -->
        <div class="row g-3 mb-3">
            <div class="col-6 col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted">Total Masuk</div>
                <div class="fs-4 fw-bold text-primary">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $jumlahTransaksi }} transaksi, {{ $totalBukuTerjual }} buku</small>
            </div></div></div>
            <div class="col-6 col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted"><i class="bi bi-wallet2 me-1"></i>Lewat Saldo</div>
                <div class="fs-4 fw-bold text-success">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $jumlahSaldo }} transaksi</small>
            </div></div></div>
            <div class="col-6 col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted"><i class="bi bi-qr-code me-1"></i>Lewat QRIS</div>
                <div class="fs-4 fw-bold text-info">Rp {{ number_format($totalQris, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $jumlahQris }} transaksi</small>
            </div></div></div>
            <div class="col-6 col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted">Periode</div>
                <div class="fw-bold">{{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }}</div>
                <div class="fw-bold">s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</div>
            </div></div></div>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Detail Buku</th>
                            <th>Metode Bayar</th>
                            <th class="text-end">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($transactions as $t)
                        <tr class="{{ $t->status === 'pending' ? 'table-warning' : '' }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $t->user->nama_tampil ?? '-' }}</td>
                            <td>{{ $t->details->map(fn ($d) => $d->qty . 'x ' . ($d->product->judul ?? '-'))->implode(', ') }}</td>
                            <td>
                                @if ($t->payment_method === 'qris')
                                    <span class="badge bg-info text-dark"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                                @else
                                    <span class="badge bg-success"><i class="bi bi-wallet2 me-1"></i>Saldo</span>
                                @endif
                                @if ($t->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu bayar</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold">Rp {{ number_format($t->total_belanja, 0, ',', '.') }}</td>
                            <td class="text-end text-nowrap">
                                @if ($t->status === 'pending')

                                    @if ($t->lewatGateway())
                                        {{-- Pembayaran lewat Duitku: terkonfirmasi otomatis --}}
                                        @if ($t->qrKedaluwarsa())
                                            <span class="small text-muted me-1">QR kedaluwarsa</span>
                                            <form method="POST" action="{{ route('petugas.transaksi.batal', $t) }}" class="d-inline"
                                                  onsubmit="return confirm('Batalkan transaksi ini? Stok buku akan dikembalikan.')">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-x-lg"></i> Batal
                                                </button>
                                            </form>
                                        @else
                                            <span class="small text-muted">Otomatis (Duitku)</span>
                                        @endif
                                    @else
                                        {{-- Transaksi QRIS lama (manual) --}}
                                        <form method="POST" action="{{ route('petugas.transaksi.konfirmasi', $t) }}" class="d-inline"
                                              onsubmit="return confirm('Pastikan dana QRIS Rp {{ number_format($t->total_belanja, 0, ',', '.') }} sudah masuk. Konfirmasi pembayaran?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-check-lg"></i> Konfirmasi
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('petugas.transaksi.batal', $t) }}" class="d-inline"
                                              onsubmit="return confirm('Batalkan transaksi ini? Stok buku akan dikembalikan.')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-x-lg"></i> Batal
                                            </button>
                                        </form>
                                    @endif

                                @else
                                    <a href="{{ route('struk.show', $t->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-printer"></i> Nota
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi di periode ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else

        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Total Top Up Berhasil</div>
                <div class="fs-4 fw-bold text-success">Rp {{ number_format($totalTopupBerhasil, 0, ',', '.') }}</div>
            </div></div></div>
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Jumlah Top Up Berhasil</div>
                <div class="fs-4 fw-bold">{{ $jumlahTopupBerhasil }}</div>
            </div></div></div>
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Menunggu Persetujuan</div>
                <div class="fs-4 fw-bold text-warning">{{ $jumlahTopupPending }}</div>
            </div></div></div>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th class="text-end">Nominal</th>
                            <th>Status</th>
                            <th>Diproses oleh</th>
                            <th>Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($topups as $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $t->user->nama_tampil ?? '-' }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                            <td>
                                @if ($t->status === 'success')
                                    <span class="badge bg-success">Berhasil</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @endif
                            </td>
                            <td>{{ $t->petugas->name ?? '-' }}</td>
                            <td>
                                @if ($t->bukti_transfer)
                                    <a href="{{ asset('storage/' . $t->bukti_transfer) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada top up di periode ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @endif
</div>
</body>
</html>