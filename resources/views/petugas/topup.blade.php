@extends('layouts.petugas')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-wallet me-2"></i>Form Isi Saldo (Top-Up)</h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info border-info">
                        <i class="fas fa-info-circle me-2"></i> Petugas memasukkan uang tunai/transfer dari anggota, lalu menginputkannya ke sistem.
                    </div>

                    <form>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Cari Anggota (Nama / ID)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control form-control-lg" placeholder="Ketik nama anggota..." value="Andi Saputra">
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded mb-4 border">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 fw-bold">Andi Saputra</h6>
                                    <small class="text-muted">andi@gmail.com</small>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">Saldo Saat Ini</small>
                                    <h5 class="mb-0 fw-bold text-success">Rp 350.000</h5>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Nominal Isi Saldo (Rp)</label>
                            <input type="number" class="form-control form-control-lg fw-bold text-success" placeholder="Contoh: 100000">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success btn-lg fw-bold"><i class="fas fa-check-circle me-2"></i>Proses Isi Saldo</button>
                            <a href="/petugas" class="btn btn-light border">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection