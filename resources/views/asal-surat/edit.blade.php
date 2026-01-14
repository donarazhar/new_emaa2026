@extends('layouts.app')

@section('title', 'Edit Asal Surat - E-MAA V.3.0')

@section('content')
<style>
    .page-header {
        margin-bottom: 30px;
    }

    .page-title h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .breadcrumb-custom {
        background: none;
        padding: 0;
        margin: 10px 0 0 0;
    }

    .breadcrumb-custom .breadcrumb-item {
        font-size: 0.9rem;
    }

    .breadcrumb-custom .breadcrumb-item a {
        color: #0053C5;
        text-decoration: none;
    }

    .breadcrumb-custom .breadcrumb-item.active {
        color: #666;
    }

    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        max-width: 800px;
    }

    .card-header-custom {
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        background: #fafafa;
    }

    .card-header-custom h5 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
    }

    .card-body-custom {
        padding: 30px 25px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .required {
        color: #dc3545;
        margin-left: 3px;
    }

    .form-control-modern {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-control-modern:focus {
        border-color: #0053C5;
        box-shadow: 0 0 0 3px rgba(0, 83, 197, 0.1);
        outline: none;
    }

    .form-control-modern.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        display: block;
        margin-top: 8px;
        font-size: 0.85rem;
        color: #dc3545;
    }

    textarea.form-control-modern {
        min-height: 100px;
        resize: vertical;
    }

    .form-footer {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-submit {
        padding: 12px 30px;
        background: linear-gradient(135deg, #0053C5 0%, #00b060 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 83, 197, 0.3);
    }

    .btn-cancel {
        padding: 12px 30px;
        background: #6c757d;
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-cancel:hover {
        background: #5a6268;
        color: white;
        transform: translateY(-2px);
    }
</style>

<div class="page-header">
    <div class="page-title">
        <h1>
            <i class="fas fa-edit"></i>
            Edit Asal Surat
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('asal-surat.index') }}">Asal Surat</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
</div>

<div class="form-card">
    <div class="card-header-custom">
        <h5><i class="fas fa-edit me-2"></i> Form Edit Asal Surat</h5>
    </div>
    <div class="card-body-custom">
        <form action="{{ route('asal-surat.update', $asalSurat) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">
                    Kode Asal Surat
                    <span class="required">*</span>
                </label>
                <input type="text"
                    name="kode_asalsurat"
                    class="form-control form-control-modern @error('kode_asalsurat') is-invalid @enderror"
                    value="{{ old('kode_asalsurat', $asalSurat->kode_asalsurat) }}"
                    placeholder="Contoh: MAA1"
                    required
                    autofocus>
                @error('kode_asalsurat')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted mt-1 d-block">Kode unik untuk asal surat (maksimal 50 karakter)</small>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Nama Asal Surat
                    <span class="required">*</span>
                </label>
                <input type="text"
                    name="nama_asalsurat"
                    class="form-control form-control-modern @error('nama_asalsurat') is-invalid @enderror"
                    value="{{ old('nama_asalsurat', $asalSurat->nama_asalsurat) }}"
                    placeholder="Contoh: Surat Internal"
                    required>
                @error('nama_asalsurat')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted mt-1 d-block">Nama asal surat (maksimal 100 karakter)</small>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                    class="form-control form-control-modern @error('deskripsi') is-invalid @enderror"
                    placeholder="Deskripsi asal surat (opsional)">{{ old('deskripsi', $asalSurat->deskripsi) }}</textarea>
                @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted mt-1 d-block">Deskripsi singkat (maksimal 100 karakter)</small>
            </div>

            <div class="form-footer">
                <a href="{{ route('asal-surat.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection