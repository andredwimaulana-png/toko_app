@extends('layouts.admin')

@section('content')
    <!-- Header Sambutan -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <h1 class="h2 fw-bold text-dark">Ringkasan Toko</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-outline-primary shadow-sm">
                <i class="fas fa-download me-1"></i> Unduh Laporan
            </button>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="row mb-4">
        <!-- Card 1 -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-2 font-monospace" style="font-size: 0.8rem; opacity: 0.8;">Total Penjualan</h6>
                            <h2 class="mb-0 fw-bold">Rp 15.5M</h2>
                        </div>
                        <i class="fas fa-wallet fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3">
                    <small><i class="fas fa-arrow-up me-1"></i> +15% dari bulan lalu</small>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-2 font-monospace" style="font-size: 0.8rem; opacity: 0.8;">Total Transaksi</h6>
                            <h2 class="mb-0 fw-bold">120</h2>
                        </div>
                        <i class="fas fa-receipt fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3">
                    <small><i class="fas fa-arrow-up me-1"></i> +5% dari bulan lalu</small>
                </div>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-2 font-monospace" style="font-size: 0.8rem; opacity: 0.9;">Pelanggan Baru</h6>
                            <h2 class="mb-0 fw-bold">10</h2>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3">
                    <small><i class="fas fa-minus me-1"></i> Stabil dari bulan lalu</small>
                </div>
            </div>
        </div>
        <!-- Card 4 -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-2 font-monospace" style="font-size: 0.8rem; opacity: 0.8;">Stok Menipis</h6>
                            <h2 class="mb-0 fw-bold">5 Produk</h2>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3">
                    <small>Segera lakukan restock!</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Grafik Penjualan -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary"><i class="fas fa-chart-line me-2"></i>Grafik Penjualan (7 Hari Terakhir)</h6>
                </div>
                <div class="card-body">
                    <!-- Canvas untuk Chart.js -->
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabel Transaksi Terakhir -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary"><i class="fas fa-clock me-2"></i>Transaksi Terbaru</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless table-hover mb-0">
                            <tbody>
                                <tr>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">Andi</h6>
                                                <small class="text-muted">TRX-001</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle text-end fw-bold text-success">Rp 250.000</td>
                                </tr>
                                <tr>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">Budi</h6>
                                                <small class="text-muted">TRX-002</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle text-end fw-bold text-success">Rp 350.000</td>
                                </tr>
                                <tr>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning text-dark rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                                <i class="fas fa-spinner"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">Citra</h6>
                                                <small class="text-muted">TRX-003</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle text-end fw-bold text-warning">Rp 500.000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="#" class="text-decoration-none small fw-bold">Lihat Semua Transaksi <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
                 <style>/* Menambahkan efek melengkung pada card */
            .card {
                border-radius: 12px;
                transition: transform 0.2s;
            }
                    .card:hover {
                    transform: translateY(-5px);
                }
                    .table-responsive {
                        border-radius: 0 0 12px 12px;
                    }
        </style>
    <!-- Script untuk Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var ctx = document.getElementById('salesChart').getContext('2d');
            var salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                    datasets: [{
                        label: 'Penjualan (Rp)',
                        data: [1500000, 2300000, 1800000, 3200000, 2500000, 4000000, 3500000],
                        backgroundColor: 'rgba(102, 126, 234, 0.2)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: 'rgba(102, 126, 234, 1)',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        tension: 0.4 // Membuat garis melengkung (smooth)
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
@endsection