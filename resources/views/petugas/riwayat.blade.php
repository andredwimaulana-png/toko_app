@extends('layouts.petugas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Riwayat Belanja Anggota</h3>
        <a href="/petugas" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body bg-light border-bottom d-flex align-items-center">
            <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 50px; height: 50px; font-size: 20px;">A</div>
            <div>
                <h5 class="mb-0 fw-bold">Andi Saputra</h5>
                <small class="text-muted">andi@gmail.com</small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>ID Transaksi</th>
                            <th>Total Belanja</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>12 Nov 2026</td>
                            <td>TRX-0012</td>
                            <td class="fw-bold text-danger">- Rp 85.000</td>
                            <td><span class="badge bg-success">Berhasil</span></td>
                        </tr>
                        <tr>
                            <td>10 Nov 2026</td>
                            <td>TRX-0008</td>
                            <td class="fw-bold text-danger">- Rp 176.000</td>
                            <td><span class="badge bg-success">Berhasil</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection