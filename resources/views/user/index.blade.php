<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dompet Digital & Katalog - Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; }
        
        /* Kartu E-Wallet */
        .wallet-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; padding: 25px; box-shadow: 0 10px 20px rgba(0,0,0,0.15); position: relative; overflow: hidden; }
        .wallet-card::after { content: '\f555'; font-family: "Font Awesome 6 Free"; font-weight: 900; position: absolute; right: -20px; bottom: -20px; font-size: 120px; opacity: 0.1; }
        .saldo-text { font-size: 2.5rem; font-weight: bold; transition: color 0.3s; }
        
        /* Kartu Buku */
        .card-buku { transition: 0.3s; border-radius: 12px; overflow: hidden; border: 1px solid #eee; }
        .card-buku:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        
        /* State Stok Habis */
        .stok-habis { filter: grayscale(100%); opacity: 0.6; pointer-events: none; }
        .badge-habis { position: absolute; top: 10px; right: 10px; z-index: 10; }

        /* Keranjang Melayang (Floating Cart) */
        .floating-cart { position: fixed; bottom: 30px; right: 30px; z-index: 1050; }
        .btn-cart { width: 65px; height: 65px; border-radius: 50%; font-size: 24px; box-shadow: 0 10px 20px rgba(13, 110, 253, 0.4); position: relative; }
        .cart-badge { position: absolute; top: 0; right: 0; transform: translate(25%, -25%); }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="#"><i class="fas fa-book-open me-2"></i>Toko Buku Cashless</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm fw-bold">Logout</button>
    </form>
  </div>
</nav>

<div class="container">
    <div class="row">
        <!-- KARTU SALDO & TOP UP (KIRI) -->
        <div class="col-lg-4 mb-4">
            <div class="wallet-card mb-4">
                <p class="mb-1 opacity-75">Saldo Anda</p>
                <!-- ID ini digunakan JS untuk mengubah angka saldo -->
                <div class="saldo-text mb-3" id="saldoUser">Rp 350.000</div>
                <div>
                    <small class="d-block opacity-75">Nama Pemilik</small>
                    <span class="fw-bold fs-5">{{ Auth::user()->name }}</span>
                </div>
            </div>
            
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-wallet text-primary me-2"></i>Ajukan Isi Saldo</h6>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Nominal (Rp)</label>
                        <input type="number" class="form-control form-control-lg" placeholder="Contoh: 100000">
                    </div>
                    <button class="btn btn-primary w-100 fw-bold py-2">Ajukan Top-Up</button>
                </div>
            </div>
        </div>

        <!-- KATALOG BUKU (KANAN) -->
        <div class="col-lg-8 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">Katalog Buku</h4>
            </div>
            
            <!-- Alert Notifikasi -->
            <div id="alertNotif" class="alert d-none alert-dismissible fade show" role="alert">
                <span id="alertPesan"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <div class="row g-3">
                <!-- Produk 1 (Stok 5) -->
                <div class="col-6 col-md-4">
                    <div class="card card-buku h-100 shadow-sm">
                        <div class="bg-primary bg-opacity-10 text-primary d-flex justify-content-center align-items-center" style="height: 120px;">
                            <i class="fas fa-book fa-3x"></i>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1 text-truncate" style="font-size: 14px;">Kambing Jantan</h6>
                            <small class="text-muted d-block mb-2" style="font-size: 12px;">Raditya Dika</small>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-success mb-0">Rp 85.000</h6>
                               <span class="badge bg-light text-dark border">Sisa: <span id="stok-1">5</span></span>
                            </div>
                            <!-- Tombol Tambah ke Keranjang -->
                           <button id="btn-beli-1" class="btn btn-primary btn-sm w-100 fw-bold" onclick="tambahKeranjang('1', 'Kambing Jantan', 85000)"><i class="fas fa-cart-plus me-1"></i> Beli</button>
                        </div>
                    </div>
                </div>

                <!-- Produk 2 (Stok 1) -->
                <div class="col-6 col-md-4">
                    <div class="card card-buku h-100 shadow-sm">
                        <div class="bg-primary bg-opacity-10 text-primary d-flex justify-content-center align-items-center" style="height: 120px;">
                            <i class="fas fa-book fa-3x"></i>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1 text-truncate" style="font-size: 14px;">Koala Kumal</h6>
                            <small class="text-muted d-block mb-2" style="font-size: 12px;">Raditya Dika</small>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-success mb-0">Rp 88.000</h6>
                               <span class="badge bg-warning text-dark border">Sisa: <span id="stok-2">1</span></span>
                            </div>
                            <button id="btn-beli-2" class="btn btn-primary btn-sm w-100 fw-bold" onclick="tambahKeranjang('2', 'Koala Kumal', 88000)"><i class="fas fa-cart-plus me-1"></i> Beli</button>
                        </div>
                    </div>
                </div>

                <!-- Produk 3 (Stok Habis) -->
                <div class="col-6 col-md-4">
                    <div class="card card-buku h-100 shadow-sm position-relative stok-habis">
                        <span class="badge bg-danger badge-habis">Habis</span>
                        <div class="bg-secondary bg-opacity-10 text-secondary d-flex justify-content-center align-items-center" style="height: 120px;">
                            <i class="fas fa-book fa-3x"></i>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1 text-muted text-truncate" style="font-size: 14px;">Manusia Setengah Salmon</h6>
                            <small class="text-muted d-block mb-2" style="font-size: 12px;">Raditya Dika</small>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-secondary mb-0">Rp 92.000</h6>
                                <span class="badge bg-danger">Sisa: 0</span>
                            </div>
                            <button class="btn btn-secondary btn-sm w-100 fw-bold" disabled><i class="fas fa-ban me-1"></i> Habis</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TOMBOL KERANJANG MELAYANG (FLOATING CART) -->
<div class="floating-cart">
    <button class="btn btn-primary btn-cart" data-bs-toggle="modal" data-bs-target="#modalKeranjang">
        <i class="fas fa-shopping-cart"></i>
        <!-- Badge Jumlah Item -->
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge" id="cartCount">
            0
        </span>
    </button>
</div>

<!-- MODAL KERANJANG BELANJA -->
<div class="modal fade" id="modalKeranjang" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold"><i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Buku</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelKeranjang">
                    <!-- Data akan diisi oleh JavaScript -->
                    <tr>
                        <td colspan="5" class="text-muted py-4">Keranjang masih kosong.</td>
                    </tr>
                </tbody>
            </table>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between align-items-center bg-light">
        <div>
            <span class="text-muted d-block small">Total Tagihan:</span>
            <h4 class="fw-bold text-success mb-0" id="totalBayar">Rp 0</h4>
        </div>
        <button class="btn btn-success btn-lg fw-bold" onclick="prosesCheckout()"><i class="fas fa-wallet me-2"></i>Bayar via Saldo</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. SIMULASI DATABASE SALDO
    let saldoAwal = 350000; 
    let saldoSekarang = saldoAwal;

    // 2. DATA STOK BUKU (Sesuaikan dengan ID di HTML)
    // Kita gunakan string '1' dan '2' agar cocok dengan ID HTML
    let stokBuku = {
        '1': 5, // Kambing Jantan
        '2': 1, // Koala Kumal
    };

    // 3. ARRAY KERANJANG
    let keranjang = [];

    // Fungsi menambahkan barang ke keranjang & mengurangi stok
    function tambahKeranjang(id, nama, harga) {
        let itemDiKeranjang = keranjang.find(item => item.id === id);
        let qtySekarang = itemDiKeranjang ? itemDiKeranjang.qty : 0;

        // Cek validasi: Apakah stok yang tersisa masih ada?
        if (stokBuku[id] <= 0) {
            tampilkanAlert(`Gagal! Stok <b>${nama}</b> sudah habis.`, 'danger');
            return;
        }

        // KURANGI STOK SAAT INI JUGA
        stokBuku[id]--;

        // Tambahkan ke keranjang
        if (itemDiKeranjang) {
            itemDiKeranjang.qty++;
        } else {
            keranjang.push({ id: id, nama: nama, harga: harga, qty: 1 });
        }

        // Update angka stok di layar HTML
        document.getElementById('stok-' + id).innerText = stokBuku[id];

        // Jika stok jadi 0, kita bisa ubah tombol menjadi disabled (opsional)
        if (stokBuku[id] === 0) {
            let btn = document.getElementById('btn-beli-' + id);
            if(btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-ban me-1"></i> Habis';
                btn.classList.replace('btn-primary', 'btn-secondary');
            }
        }

        renderKeranjang();
        tampilkanAlert(`<b>${nama}</b> berhasil ditambahkan ke keranjang.`, 'success');
    }

    // Fungsi merender tabel keranjang di Modal
    function renderKeranjang() {
        let tbody = document.getElementById('tabelKeranjang');
        let total = 0;
        let totalItem = 0;

        tbody.innerHTML = '';

        if (keranjang.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-muted py-4">Keranjang masih kosong.</td></tr>';
        } else {
            keranjang.forEach((item, index) => {
                let subtotal = item.harga * item.qty;
                total += subtotal;
                totalItem += item.qty;

                tbody.innerHTML += `
                    <tr>
                        <td class="fw-bold">${item.nama}</td>
                        <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
                        <td><span class="badge bg-secondary">${item.qty}</span></td>
                        <td class="fw-bold text-success">Rp ${subtotal.toLocaleString('id-ID')}</td>
                        <td><button class="btn btn-sm btn-danger" onclick="hapusItem(${index})"><i class="fas fa-trash"></i></button></td>
                    </tr>
                `;
            });
        }

        document.getElementById('totalBayar').innerText = `Rp ${total.toLocaleString('id-ID')}`;
        document.getElementById('cartCount').innerText = totalItem;
    }

    // Fungsi hapus item dari keranjang (Stok dikembalikan!)
    function hapusItem(index) {
        let itemDihapus = keranjang[index];
        
        // KEMBALIKAN STOK KE DATABASE SIMULASI
        stokBuku[itemDihapus.id] += itemDihapus.qty;
        
        // Update angka di layar
        document.getElementById('stok-' + itemDihapus.id).innerText = stokBuku[itemDihapus.id];

        // Jika stok kembali tersedia, nyalakan tombol beli
        let btn = document.getElementById('btn-beli-' + itemDihapus.id);
        if(btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-cart-plus me-1"></i> Beli';
            btn.classList.replace('btn-secondary', 'btn-primary');
        }

        // Hapus dari array keranjang
        keranjang.splice(index, 1);
        renderKeranjang();
    }

    // Fungsi Checkout / Pembayaran
    function prosesCheckout() {
        if (keranjang.length === 0) {
            tampilkanAlert('Keranjang Anda masih kosong!', 'warning');
            return;
        }

        let total = keranjang.reduce((sum, item) => sum + (item.harga * item.qty), 0);

        if (saldoSekarang < total) {
            tampilkanAlert(`<b>Saldo Tidak Cukup!</b> Total tagihan Rp ${total.toLocaleString('id-ID')}, sisa saldo Anda Rp ${saldoSekarang.toLocaleString('id-ID')}.`, 'danger');
            return;
        }

        saldoSekarang -= total;
        document.getElementById('saldoUser').innerText = `Rp ${saldoSekarang.toLocaleString('id-ID')}`;
        
        // Reset Keranjang (Stok tidak dikembalikan karena barang sudah dibeli)
        keranjang = [];
        renderKeranjang();

        let modalElement = document.getElementById('modalKeranjang');
        let modalInstance = bootstrap.Modal.getInstance(modalElement);
        modalInstance.hide();

        tampilkanAlert(`<b>Pembayaran Berhasil!</b> Saldo Anda terpotong sebesar Rp ${total.toLocaleString('id-ID')}.`, 'success');
    }

    function tampilkanAlert(pesan, tipe) {
        let alertBox = document.getElementById('alertNotif');
        alertBox.className = `alert alert-${tipe} alert-dismissible fade show`;
        document.getElementById('alertPesan').innerHTML = pesan;
        setTimeout(() => { alertBox.classList.remove('show'); }, 4000);
    }
</script>

</body>
</html>