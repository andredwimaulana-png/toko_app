<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog - Andzzvg Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .floating-cart {
            position: fixed; right: 20px; bottom: 20px; z-index: 1030;
            width: 64px; height: 64px; border-radius: 50%;
            box-shadow: 0 6px 16px rgba(0,0,0,.25);
        }
        .floating-cart .badge { position: absolute; top: -4px; right: -4px; }
        .card-buku { border: 0; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary sticky-top">
    <div class="dropdown">
    <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
        <i class="bi bi-person-circle me-1"></i>
        {{ auth()->user()->username ?: auth()->user()->name }}
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
        <li>
            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                <i class="bi bi-person me-2"></i>Profil Saya
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </button>
            </form>
        </li>
    </ul>
</div>
    </div>
</nav>

<div class="container py-4">

    @if (session('status'))
        <div class="alert alert-success py-2">{{ session('status') }}</div>
    @endif

    <h4 class="fw-bold mb-3">Katalog Buku</h4>

    <!-- Kolom scan barcode (satu kali saja) -->
    <div class="input-group mb-3" style="max-width:420px">
        <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
        <input id="input-scan" type="text" class="form-control"
               placeholder="Scan barcode (atau ketik kode lalu Enter)" autocomplete="off">
    </div>

    <div class="row g-3">
        @forelse ($products as $p)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-buku h-100">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary align-self-start mb-2">{{ $p->kategori }}</span>
                        <h6 class="fw-bold">{{ $p->judul }}</h6>
                        <small class="text-muted">{{ $p->penulis }}</small>
                        <div class="mt-2 fw-bold text-primary">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                        <small class="text-muted mb-3">Stok: <span id="stok-{{ $p->id }}">{{ $p->stok }}</span></small>
                        <button id="btn-{{ $p->id }}" class="btn btn-primary btn-sm mt-auto"
                                onclick="tambah({{ $p->id }})">
                            <i class="bi bi-cart-plus"></i> Tambah
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada buku.</div></div>
        @endforelse
    </div>
</div>

<!-- Tombol keranjang melayang -->
<button class="btn btn-success floating-cart" data-bs-toggle="modal" data-bs-target="#modalKeranjang">
    <i class="bi bi-cart3 fs-4"></i>
    <span id="badge-cart" class="badge rounded-pill bg-danger">0</span>
</button>

<!-- Modal keranjang -->
<div class="modal fade" id="modalKeranjang" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-cart3 me-2"></i>Keranjang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="cart-list"></div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span><span id="cart-total">Rp 0</span>
                </div>

                <!-- Metode pembayaran -->
                <div class="fw-bold mt-3 mb-2">Metode pembayaran</div>

                <div class="form-check border rounded p-2 ps-5 mb-2">
                    <input class="form-check-input" type="radio" name="metode" id="metode-saldo"
                           value="saldo" checked onchange="refresh()">
                    <label class="form-check-label w-100" for="metode-saldo">
                        <i class="bi bi-wallet2 me-1"></i>Tabungan (Saldo)
                        <div class="small text-muted">Saldo kamu: <span id="cart-saldo">Rp 0</span></div>
                    </label>
                </div>

                <div class="form-check border rounded p-2 ps-5">
                    <input class="form-check-input" type="radio" name="metode" id="metode-qris"
                           value="qris" onchange="refresh()">
                    <label class="form-check-label w-100" for="metode-qris">
                        <i class="bi bi-qr-code me-1"></i>QRIS
                        <div class="small text-muted">Dikonfirmasi oleh petugas setelah bayar</div>
                    </label>
                </div>

                <div id="warn-saldo" class="alert alert-danger py-2 mt-3 d-none mb-0">
                    Saldo tidak cukup. Pilih QRIS atau top up dulu.
                </div>
            </div>
            <div class="modal-footer">
                <button id="btn-checkout" class="btn btn-success btn-lg fw-bold w-100" onclick="checkout()" disabled>
                    Bayar Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const products = Object.fromEntries(@json($products).map(p => [p.id, p]));
    const saldo = {{ (int) auth()->user()->saldo }};
    let cart = {};   // { idProduk: qty }

    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const sisaStok = id => products[id].stok - (cart[id] || 0);
    const metode = () => document.querySelector('input[name="metode"]:checked').value;

    function tambah(id) {
        if (sisaStok(id) <= 0) return alert('Stok habis.');
        cart[id] = (cart[id] || 0) + 1;
        refresh();
    }
    function kurang(id) {
        if (!cart[id]) return;
        cart[id]--;
        if (cart[id] <= 0) delete cart[id];
        refresh();
    }
    function hapus(id) {
        delete cart[id];
        refresh();
    }

    function refresh() {
        // Stok & tombol di katalog
        Object.keys(products).forEach(id => {
            document.getElementById('stok-' + id).textContent = sisaStok(id);
            document.getElementById('btn-' + id).disabled = sisaStok(id) <= 0;
        });

        // Isi keranjang
        let total = 0, jumlah = 0, html = '';
        Object.entries(cart).forEach(([id, qty]) => {
            const p = products[id];
            const sub = p.harga * qty;
            total += sub; jumlah += qty;
            html += `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="me-2">
                        <div class="fw-bold">${esc(p.judul)}</div>
                        <small class="text-muted">${rupiah(p.harga)} x ${qty} = ${rupiah(sub)}</small>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary" onclick="kurang(${id})">-</button>
                        <button class="btn btn-outline-secondary" disabled>${qty}</button>
                        <button class="btn btn-outline-secondary" onclick="tambah(${id})">+</button>
                        <button class="btn btn-outline-danger" onclick="hapus(${id})"><i class="bi bi-trash"></i></button>
                    </div>
                </div>`;
        });
        document.getElementById('cart-list').innerHTML = html || '<p class="text-muted text-center my-4">Keranjang kosong.</p>';
        document.getElementById('cart-total').textContent = rupiah(total);
        document.getElementById('cart-saldo').textContent = rupiah(saldo);
        document.getElementById('badge-cart').textContent = jumlah;

        // Saldo hanya dicek kalau metode = saldo
        const kurangSaldo = metode() === 'saldo' && total > saldo;
        document.getElementById('warn-saldo').classList.toggle('d-none', !kurangSaldo);

        const btn = document.getElementById('btn-checkout');
        btn.disabled = jumlah === 0 || kurangSaldo;
        btn.textContent = metode() === 'qris' ? 'Lanjut Bayar dengan QRIS' : 'Bayar Sekarang';
    }

    async function checkout() {
        document.activeElement.blur();
        const btn = document.getElementById('btn-checkout');
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        const items = Object.entries(cart).map(([id, qty]) => ({ id: Number(id), qty }));

        try {
            const res = await fetch("{{ route('checkout.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ items, payment_method: metode() })
            });
            const data = await res.json();

            if (!res.ok) {
                alert(data.message ?? 'Checkout gagal.');
                location.reload();
                return;
            }
            window.location.href = data.redirect;   // ke nota (saldo) atau halaman QRIS
        } catch (e) {
            alert('Terjadi kesalahan jaringan.');
            refresh();
        }
    }

    // Hindari warning aria-hidden saat modal ditutup
    document.getElementById('modalKeranjang').addEventListener('hide.bs.modal', () => {
        if (document.activeElement) document.activeElement.blur();
    });

    // ===== SCAN BARCODE =====
    const byBarcode = {};
    Object.values(products).forEach(p => {
        if (p.barcode) byBarcode[String(p.barcode).toLowerCase()] = p.id;
    });

    function beep(ok) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const o = ctx.createOscillator(), g = ctx.createGain();
            o.connect(g); g.connect(ctx.destination);
            o.frequency.value = ok ? 1000 : 300;
            g.gain.value = 0.1;
            o.start();
            o.stop(ctx.currentTime + (ok ? 0.08 : 0.25));
        } catch (e) {}
    }

    function toast(pesan, tipe) {
        document.querySelectorAll('.toast-scan').forEach(e => e.remove());
        const el = document.createElement('div');
        el.className = 'toast-scan alert alert-' + tipe + ' shadow position-fixed top-0 start-50 translate-middle-x mt-3 py-2 px-3';
        el.style.zIndex = 2000;
        el.textContent = pesan;
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 1800);
    }

    function prosesBarcode(kode) {
        kode = kode.trim();
        if (!kode) return;

        const id = byBarcode[kode.toLowerCase()];
        if (!id) { beep(false); return toast('Barcode ' + kode + ' tidak terdaftar', 'danger'); }
        if (sisaStok(id) <= 0) { beep(false); return toast(products[id].judul + ' stok habis', 'warning'); }

        tambah(id);
        beep(true);
        toast(products[id].judul + ' masuk keranjang', 'success');
    }

    // Kolom scan manual (ketik kode lalu Enter)
    document.getElementById('input-scan').addEventListener('keydown', e => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        prosesBarcode(e.target.value);
        e.target.value = '';
    });

    // Scanner di mana saja di halaman (tidak perlu klik kolom dulu)
    let buffer = '', lastKey = 0;
    document.addEventListener('keydown', e => {
        const t = e.target;
        if (t.tagName === 'INPUT' || t.tagName === 'TEXTAREA') return;

        const now = Date.now();
        if (now - lastKey > 100) buffer = '';   // ketikan manusia lebih lambat dari scanner
        lastKey = now;

        if (e.key === 'Enter') {
            if (buffer.length >= 3) {
                e.preventDefault();             // cegah Enter menekan tombol yang sedang fokus
                prosesBarcode(buffer);
            }
            buffer = '';
            return;
        }
        if (e.key.length === 1) buffer += e.key;
    });

    refresh();
</script>
</body>
</html>