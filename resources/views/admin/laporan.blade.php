<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan - Andzzvg Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Penjualan</span>
        <a href="/admin" class="btn btn-light btn-sm">Kembali ke Admin</a>
    </div>
</nav>

<div class="container py-4">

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
        $cepat = fn ($d, $s) => route('admin.laporan', ['dari' => $d, 'sampai' => $s, 'metode' => $metode, 'petugas' => $petugas]);
    @endphp

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.laporan') }}" class="card card-body shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label mb-1">Dari tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}" class="form-control">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label mb-1">Sampai tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label mb-1">Metode bayar</label>
                <select name="metode" class="form-select">
                    <option value="">Semua</option>
                    <option value="saldo" @selected($metode === 'saldo')>Saldo</option>
                    <option value="qris" @selected($metode === 'qris')>QRIS</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label mb-1">Petugas</label>
                <select name="petugas" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($daftarPetugas as $p)
                        <option value="{{ $p->id }}" @selected((string) $petugas === (string) $p->id)>{{ $p->name }}</option>
                    @endforeach
                    <option value="none" @selected($petugas === 'none')>Tanpa petugas</option>
                </select>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Tampilkan</button>
                <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary">Reset</a>

                <span class="vr mx-1 d-none d-md-block"></span>
                <a href="{{ $cepat($hariIni, $hariIni) }}" class="btn btn-outline-primary btn-sm">Hari ini</a>
                <a href="{{ $cepat($awalBulan, $hariIni) }}" class="btn btn-outline-primary btn-sm">Bulan ini</a>
                <a href="{{ $cepat($awalBulanLalu, $akhirBulanLalu) }}" class="btn btn-outline-primary btn-sm">Bulan lalu</a>

                <div class="ms-md-auto d-flex gap-2">
                    <a href="{{ route('admin.laporan.pdf', ['dari' => $dari, 'sampai' => $sampai, 'metode' => $metode, 'petugas' => $petugas]) }}" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Ekspor PDF
                    </a>
                    <a href="{{ route('admin.laporan.excel', ['dari' => $dari, 'sampai' => $sampai, 'metode' => $metode, 'petugas' => $petugas]) }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Ekspor Excel
                    </a>
                </div>
            </div>
        </div>
    </form>

    <!-- Ringkasan pemasukan periode (selalu menghitung Saldo dan QRIS) -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted">Total Pendapatan</div>
                <div class="fs-4 fw-bold text-primary">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $jumlahTransaksi }} transaksi, {{ $totalBuku }} buku</small>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted"><i class="bi bi-wallet2 me-1"></i>Lewat Saldo</div>
                <div class="fs-4 fw-bold text-success">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $jumlahSaldo }} transaksi</small>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted"><i class="bi bi-qr-code me-1"></i>Lewat QRIS</div>
                <div class="fs-4 fw-bold text-info">Rp {{ number_format($totalQris, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $jumlahQris }} transaksi</small>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted">Periode</div>
                <div class="fw-bold">{{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }}</div>
                <div class="fw-bold">s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</div>
            </div></div>
        </div>
    </div>

    <!-- Tabel -->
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
                        <th>Petugas</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($transactions as $t)
                    <tr>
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
                        </td>
                        <td>{{ $t->petugas?->name ?? '-' }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($t->total_belanja, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi di periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>