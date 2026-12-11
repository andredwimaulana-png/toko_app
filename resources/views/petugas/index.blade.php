@extends('layouts.petugas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Daftar Anggota Terdaftar</h3>
        <button class="btn btn-success shadow-sm"><i class="fas fa-user-plus me-1"></i> Daftar Anggota Baru</button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-success text-white">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Anggota</th>
                            <th>Email / Kontak</th>
                            <th>Saldo Tabungan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center fw-bold">1</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 40px; height: 40px;">A</div>
                                    <span class="fw-bold">Andi Saputra</span>
                                </div>
                            </td>
                            <td>andi@gmail.com</td>
                            <td class="fw-bold text-success">Rp 350.000</td>
                            <td>
                                <a href="/petugas/riwayat" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> Lihat Riwayat</a>
                                <a href="/petugas/topup" class="btn btn-sm btn-success"><i class="fas fa-plus"></i> Isi Saldo</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center fw-bold">2</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-info text-white rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 40px; height: 40px;">B</div>
                                    <span class="fw-bold">Budi Santoso</span>
                                </div>
                            </td>
                            <td>budi.s@yahoo.com</td>
                            <td class="fw-bold text-danger">Rp 0</td>
                            <td>
                                <a href="/petugas/riwayat" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> Lihat Riwayat</a>
                                <a href="/petugas/topup" class="btn btn-sm btn-success"><i class="fas fa-plus"></i> Isi Saldo</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection