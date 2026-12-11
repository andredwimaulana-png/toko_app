<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Barcode - Andzzvg Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold"><i class="bi bi-upc-scan me-2"></i>Pengaturan Barcode</span>
        <a href="/admin" class="btn btn-light btn-sm">Kembali ke Admin</a>
    </div>
</nav>

<div class="container py-4">
    <div class="alert alert-info">
        <strong>Cara pakai:</strong> klik kolom <em>Barcode</em> pada baris buku, lalu <strong>scan barcode buku itu</strong>.
        Scanner otomatis menekan Enter dan barcode tersimpan, lalu kursor pindah ke buku berikutnya.
        Tanpa scanner, ketik kodenya lalu tekan Enter.
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger py-2">
            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <input id="cari" type="text" class="form-control mb-3" style="max-width:360px" placeholder="Cari judul buku...">

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Buku</th>
                        <th>Stok</th>
                        <th style="min-width:300px">Barcode</th>
                        <th>Pratinjau</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($products as $p)
                    <tr id="row-{{ $p->id }}" data-judul="{{ strtolower($p->judul) }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-bold">{{ $p->judul }}</div>
                            <small class="text-muted">{{ $p->penulis }}</small>
                        </td>
                        <td>{{ $p->stok }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.barcode.update', $p->id) }}" class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="barcode" value="{{ $p->barcode }}"
                                       class="form-control form-control-sm" placeholder="Scan barcode di sini"
                                       autocomplete="off">
                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                        title="Buat kode otomatis"
                                        onclick="this.form.barcode.value='ANDZ{{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }}'">
                                    Auto
                                </button>
                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                            </form>
                        </td>
                        <td><svg class="bc" data-code="{{ $p->barcode }}"></svg></td>
                        <td>
                            @if ($p->barcode)
                                <span class="badge bg-success">Terpasang</span>
                            @else
                                <span class="badge bg-secondary">Belum diatur</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Pratinjau gambar barcode
    document.querySelectorAll('svg.bc').forEach(s => {
        if (!s.dataset.code) return;
        try {
            JsBarcode(s, s.dataset.code, { format: 'CODE128', height: 34, fontSize: 12, margin: 0 });
        } catch (e) {}
    });

    // Cari judul
    document.getElementById('cari').addEventListener('input', e => {
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('tbody tr').forEach(tr => {
            tr.style.display = tr.dataset.judul.includes(q) ? '' : 'none';
        });
    });

    // Setelah simpan, pindahkan kursor ke baris buku berikutnya
    if (location.hash.startsWith('#row-')) {
        const tr = document.querySelector(location.hash);
        const next = tr && tr.nextElementSibling
            ? tr.nextElementSibling.querySelector('input[name=barcode]')
            : null;
        const target = next || (tr && tr.querySelector('input[name=barcode]'));
        if (target) target.focus();
    }
</script>
</body>
</html>