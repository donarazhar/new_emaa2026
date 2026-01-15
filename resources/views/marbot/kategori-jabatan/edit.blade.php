@extends('layouts.app')

@section('title', 'Edit Kategori Jabatan')
@section('page-title', 'Edit Kategori Jabatan')

@section('content')
<div class="row">
    <div class="col-lg-8 col-md-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Form Edit Kategori Jabatan
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('marbot.kategori-jabatan.update', $kategoriJabatan->id_katjabatan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="namajabatan" class="form-label">
                            Nama Kategori Jabatan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                            class="form-control @error('namajabatan') is-invalid @enderror"
                            id="namajabatan"
                            name="namajabatan"
                            value="{{ old('namajabatan', $kategoriJabatan->namajabatan) }}"
                            placeholder="Masukkan nama kategori jabatan"
                            maxlength="30"
                            required>
                        @error('namajabatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Contoh: Struktural, Fungsional, Honorer, dll. (Maksimal 30 karakter)</small>
                    </div>

                    <div class="border-top pt-3 mt-4">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('marbot.kategori-jabatan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection