<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Toko App</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome untuk Ikon -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f4f6f9; overflow-x: hidden; }
        
        /* Sidebar Styling */
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #212529; /* Dark theme */
            padding-top: 20px;
            color: white;
        }
        .sidebar a {
            padding: 15px 20px;
            text-decoration: none;
            font-size: 15px;
            color: #adb5bd;
            display: block;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active {
            color: white;
            background-color: #343a40;
            border-left: 4px solid #0d6efd;
        }
        .sidebar .brand {
            font-size: 20px;
            font-weight: bold;
            color: white;
            text-align: center;
            margin-bottom: 30px;
            display: block;
            letter-spacing: 1px;
        }
        
        /* Main Content Styling */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: 0.3s;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="/admin" class="brand"><i class="fas fa-store me-2"></i> Toko Admin</a>
        <a href="/admin" class="active"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="/admin/produk"><i class="fas fa-box me-2"></i> Data Produk</a>
        <a href="/admin/pelanggan"><i class="fas fa-users me-2"></i> Data Pelanggan</a>
        <a href="/admin/laporan"><i class="fas fa-file-invoice-dollar me-2"></i> Laporan</a>
       <a href="/admin/barcode">Barcode</a>
</a>
        <hr class="mx-3 text-secondary">
       <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-link text-decoration-none w-100 text-start" style="color: #adb5bd; padding: 15px 20px; border-left: 4px solid transparent;">
        <i class="fas fa-sign-out-alt me-2"></i> Logout
    </button>
</form>
</div>

    <!-- MAIN CONTENT -->
    <div class="main-content"> 
        <!-- Topbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm mb-4 px-3">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">Dashboard Overview</span>
                <div class="d-flex align-items-center">
                    <span class="me-3 fw-bold"><i class="fas fa-user-circle me-1"></i> Admin Utama</span>
                </div>
            </div>
        </nav>

        <!-- ISI KONTEN DINAMIS -->
        @yield('content')
        
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>