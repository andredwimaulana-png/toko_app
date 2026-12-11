<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teller Dashboard - Toko App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f4f6f9; overflow-x: hidden; }
        .sidebar { height: 100vh; width: 250px; position: fixed; top: 0; left: 0; background-color: #198754; padding-top: 20px; color: white; transition: 0.3s; }
        .sidebar a { padding: 15px 20px; text-decoration: none; font-size: 15px; color: #d1e7dd; display: block; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: #146c43; border-left: 4px solid #ffc107; }
        .sidebar .brand { font-size: 20px; font-weight: bold; color: white; text-align: center; margin-bottom: 30px; display: block; letter-spacing: 1px; }
        
        .main-content { margin-left: 250px; padding: 20px; transition: 0.3s; }
        
        /* Responsif untuk Mobile */
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .main-content { margin-left: 0; }
            .sidebar.show { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR PETUGAS -->
    <div class="sidebar" id="sidebar">
        <a href="/petugas" class="brand"><i class="fas fa-cash-register me-2"></i> Teller Toko</a>
        <a href="/petugas" class="{{ request()->is('petugas') ? 'active' : '' }}"><i class="fas fa-users me-2"></i> Daftar Anggota</a>
        <a href="/petugas/topup"><i class="fas fa-wallet me-2"></i> Isi Saldo (Top-Up)</a>
        <a href="/petugas/riwayat"><i class="fas fa-history me-2"></i> Riwayat Transaksi</a>
        <a href="{{ route('petugas.laporan') }}" class="nav-link {{ request()->is('petugas/laporan*') ? 'active' : '' }}">
    <i class="bi bi-journal-text me-2"></i> Laporan
</a>
        <hr class="mx-3 text-white">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-decoration-none w-100 text-start" style="color: #d1e7dd; padding: 15px 20px; border-left: 4px solid transparent;">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- Topbar Mobile -->
        <nav class="navbar navbar-light bg-white rounded shadow-sm mb-4 px-3 d-md-none">
            <button class="navbar-toggler" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <span class="navbar-toggler-icon"></span>
            </button>
            <span class="navbar-brand mb-0 h1">Teller Panel</span>
        </nav>

        <!-- Topbar Desktop -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm mb-4 px-3 d-none d-md-flex">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">Teller Overview</span>
                <div class="d-flex align-items-center">
                    <span class="me-3 fw-bold"><i class="fas fa-user-tie me-1"></i> {{ Auth::user()->name }}</span>
                </div>
            </div>
        </nav>

        <!-- ISI KONTEN DINAMIS -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>