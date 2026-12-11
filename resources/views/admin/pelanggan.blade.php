@extends('layouts.admin')

@section('content')
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <h1 class="h2 fw-bold text-dark">Data Pelanggan</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-primary shadow-sm">
                <i class="fas fa-user-plus me-1"></i> Tambah Pelanggan
            </button>
        </div>
    </div>

    <!-- Card Berisi Tabel Pelanggan -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Kota / Alamat</th>
                            <th>No. Telepon</th>
                            <th>Status Member</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Pelanggan 1 -->
                        <tr>
                            <td class="text-center fw-bold">1</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <!-- Avatar Inisial -->
                                    <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 45px; height: 45px; font-size: 18px;">
                                        A
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Andi Saputra</h6>
                                        <small class="text-muted">andi@gmail.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Ponorogo</td>
                            <td>0812-3456-7890</td>
                            <td><span class="badge bg-success">Member Gold</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <!-- Pelanggan 2 -->
                        <tr>
                            <td class="text-center fw-bold">2</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-info text-dark rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 45px; height: 45px; font-size: 18px;">
                                        B
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Budi Santoso</h6>
                                        <small class="text-muted">budi.s@yahoo.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Madiun</td>
                            <td>0857-1122-3344</td>
                            <td><span class="badge bg-secondary">Reguler</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <!-- Pelanggan 3 -->
                        <tr>
                            <td class="text-center fw-bold">3</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-danger text-white rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 45px; height: 45px; font-size: 18px;">
                                        C
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Citra Kirana</h6>
                                        <small class="text-muted">citra.k@gmail.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Surabaya</td>
                            <td>0813-9988-7766</td>
                            <td><span class="badge bg-warning text-dark">Member Silver</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <!-- Pelanggan 4 -->
                        <tr>
                            <td class="text-center fw-bold">4</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 45px; height: 45px; font-size: 18px;">
                                        D
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Dewi Lestari</h6>
                                        <small class="text-muted">dewi.lestari@outlook.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Ponorogo</td>
                            <td>0899-1234-5678</td>
                            <td><span class="badge bg-secondary">Reguler</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <!-- Pelanggan 5 -->
                        <tr>
                            <td class="text-center fw-bold">5</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-dark text-white rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 45px; height: 45px; font-size: 18px;">
                                        E
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Eko Prasetyo</h6>
                                        <small class="text-muted">eko.pras@gmail.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Malang</td>
                            <td>0821-4455-6677</td>
                            <td><span class="badge bg-success">Member Gold</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection