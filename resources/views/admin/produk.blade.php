@extends('layouts.admin')

@section('content')
    @php
        $modal   = session('modal');                 // 'tambah' / 'edit' kalau validasi gagal
        $editId  = session('edit_id');
        $editUrl = $editId ? route('admin.produk.update', $editId) : null;
    @endphp

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <h1 class="h2 fw-bold text-dark">Katalog Buku</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-1"></i> Tambah Buku
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger py-2">{{ session('error') }}</div>
    @endif

    <!-- Pencarian -->
    <form method="GET" action="{{ route('admin.produk.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input type="text" name="q" value="{{ $q }}" class="form-control"
                   placeholder="Cari judul, penulis, atau barcode...">
        </div>
        <div class="col-12 col-md-auto d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
            @if ($q !== '')
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <!-- Card Berisi Tabel Produk -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Judul Buku & Penulis</th>
                            <th>Kategori</th>
                            <th>Barcode</th>
                            <th>Harga (Rp)</th>
                            <th>Stok</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($products as $p)
                        <tr>
                            <td class="text-center fw-bold">{{ $products->firstItem() + $loop->index }}</td>
                            <td>
                                <h6 class="mb-1 fw-bold">{{ $p->judul }}</h6>
                                <small class="text-muted">{{ $p->penulis }}</small>
                            </td>
                            <td><span class="badge bg-info text-dark">{{ $p->kategori }}</span></td>
                            <td>{{ $p->barcode ?: '-' }}</td>
                            <td class="fw-bold text-success">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($p->stok <= 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif ($p->stok <= 5)
                                    <span class="badge bg-warning text-dark">{{ $p->stok }}</span>
                                @else
                                    {{ $p->stok }}
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning text-white" title="Edit"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit"
                                        data-url="{{ route('admin.produk.update', $p) }}"
                                        data-judul="{{ $p->judul }}"
                                        data-penulis="{{ $p->penulis }}"
                                        data-kategori="{{ $p->kategori }}"
                                        data-harga="{{ (int) $p->harga }}"
                                        data-stok="{{ $p->stok }}"
                                        data-barcode="{{ $p->barcode }}">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" class="d-inline"
                                      data-judul="{{ $p->judul }}" onsubmit="return konfirmasiHapus(this)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                {{ $q !== '' ? 'Tidak ada buku yang cocok dengan pencarian.' : 'Belum ada buku. Klik "Tambah Buku" untuk mulai.' }}
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Tabel -->
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">
                Menampilkan {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} buku
            </small>
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <datalist id="daftar-kategori">
        @foreach ($kategori as $k)
            <option value="{{ $k }}">
        @endforeach
    </datalist>

    <!-- Modal Tambah Buku -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.produk.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && $modal === 'tambah')
                        <div class="alert alert-danger py-2">
                            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" value="{{ $modal === 'tambah' ? old('judul') : '' }}" class="form-control" maxlength="150" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="penulis" value="{{ $modal === 'tambah' ? old('penulis') : '' }}" class="form-control" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" value="{{ $modal === 'tambah' ? old('kategori') : '' }}" list="daftar-kategori" class="form-control" maxlength="50" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" value="{{ $modal === 'tambah' ? old('harga') : '' }}" class="form-control" min="0" step="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" value="{{ $modal === 'tambah' ? old('stok', 0) : 0 }}" class="form-control" min="0" step="1" required>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Barcode <span class="text-muted">(boleh dikosongkan)</span></label>
                        <input type="text" name="barcode" value="{{ $modal === 'tambah' ? old('barcode') : '' }}" class="form-control" maxlength="50" autocomplete="off">
                        <div class="form-text">Bisa juga diatur nanti lewat menu Barcode.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="#" id="form-edit" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && $modal === 'edit')
                        <div class="alert alert-danger py-2">
                            @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" id="edit-judul" class="form-control" maxlength="150" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="penulis" id="edit-penulis" class="form-control" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" id="edit-kategori" list="daftar-kategori" class="form-control" maxlength="50" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" id="edit-harga" class="form-control" min="0" step="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" id="edit-stok" class="form-control" min="0" step="1" required>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Barcode <span class="text-muted">(boleh dikosongkan)</span></label>
                        <input type="text" name="barcode" id="edit-barcode" class="form-control" maxlength="50" autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var modalEdit = document.getElementById('modalEdit');
            var formEdit  = document.getElementById('form-edit');

            function isiEdit(d) {
                formEdit.action = d.url;
                document.getElementById('edit-judul').value    = d.judul    || '';
                document.getElementById('edit-penulis').value  = d.penulis  || '';
                document.getElementById('edit-kategori').value = d.kategori || '';
                document.getElementById('edit-harga').value    = d.harga    || '';
                document.getElementById('edit-stok').value     = (d.stok === undefined || d.stok === null) ? '' : d.stok;
                document.getElementById('edit-barcode').value  = d.barcode  || '';
            }

            // Saat tombol Edit diklik: isi form dengan data buku itu
            modalEdit.addEventListener('show.bs.modal', function (e) {
                var b = e.relatedTarget;
                if (!b) return;   // dibuka otomatis setelah validasi gagal (diisi di bawah)
                isiEdit({
                    url: b.dataset.url, judul: b.dataset.judul, penulis: b.dataset.penulis,
                    kategori: b.dataset.kategori, harga: b.dataset.harga,
                    stok: b.dataset.stok, barcode: b.dataset.barcode
                });
            });

            window.konfirmasiHapus = function (form) {
                return confirm('Hapus buku "' + form.dataset.judul + '"? Tindakan ini tidak bisa dibatalkan.');
            };

            // Kalau validasi gagal, buka lagi jendela yang tadi dipakai
            var buka     = @json($modal);
            var editUrl  = @json($editUrl);
            var dataLama = @json(collect(old())->except(['_token', '_method']));

            window.addEventListener('load', function () {
                if (buka === 'tambah') {
                    new bootstrap.Modal(document.getElementById('modalTambah')).show();
                } else if (buka === 'edit' && editUrl) {
                    isiEdit({
                        url: editUrl, judul: dataLama.judul, penulis: dataLama.penulis,
                        kategori: dataLama.kategori, harga: dataLama.harga,
                        stok: dataLama.stok, barcode: dataLama.barcode
                    });
                    new bootstrap.Modal(modalEdit).show();
                }
            });
        })();
    </script>
@endsection