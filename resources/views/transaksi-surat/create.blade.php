@extends('layouts.app')

@section('title', 'Tambah Surat - E-MAA V.3.0')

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

    .form-control-modern,
    .form-select-modern {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-control-modern:focus,
    .form-select-modern:focus {
        border-color: #0053C5;
        box-shadow: 0 0 0 3px rgba(0, 83, 197, 0.1);
        outline: none;
    }

    .form-control-modern.is-invalid,
    .form-select-modern.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        display: block;
        margin-top: 8px;
        font-size: 0.85rem;
        color: #dc3545;
    }

    textarea.form-control-modern {
        min-height: 120px;
        resize: vertical;
    }

    .form-footer {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
        margin-top: 10px;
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
            <i class="fas fa-plus-circle"></i>
            Tambah Surat
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('surat.index') }}">Transaksi Surat</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>
</div>

<div class="form-card">
    <div class="card-header-custom">
        <h5><i class="fas fa-edit me-2"></i> Form Tambah Surat</h5>
    </div>
    <div class="card-body-custom">
        <form action="{{ route('surat.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            No. Surat
                            <span class="required">*</span>
                        </label>
                        <input type="text"
                            name="no_transaksisurat"
                            class="form-control form-control-modern @error('no_transaksisurat') is-invalid @enderror"
                            value="{{ old('no_transaksisurat') }}"
                            placeholder="Contoh: 001/MAA/I/2026"
                            required>
                        @error('no_transaksisurat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Tanggal Masuk
                            <span class="required">*</span>
                        </label>
                        <input type="date"
                            name="tgl_masuksurat"
                            class="form-control form-control-modern @error('tgl_masuksurat') is-invalid @enderror"
                            value="{{ old('tgl_masuksurat', date('Y-m-d')) }}"
                            required>
                        @error('tgl_masuksurat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Perihal
                    <span class="required">*</span>
                </label>
                <input type="text"
                    name="perihal"
                    class="form-control form-control-modern @error('perihal') is-invalid @enderror"
                    value="{{ old('perihal') }}"
                    placeholder="Masukkan perihal surat"
                    required>
                @error('perihal')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">
                    Dari
                    <span class="required">*</span>
                </label>
                <input type="text"
                    name="suratdari"
                    class="form-control form-control-modern @error('suratdari') is-invalid @enderror"
                    value="{{ old('suratdari') }}"
                    placeholder="Nama pengirim/instansi"
                    required>
                @error('suratdari')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Kategori
                            <span class="required">*</span>
                        </label>
                        <select name="id_kategori"
                            class="form-select form-select-modern @error('id_kategori') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}"
                                {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Asal Surat
                            <span class="required">*</span>
                        </label>
                        <select name="id_asalsurat"
                            class="form-select form-select-modern @error('id_asalsurat') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Asal Surat --</option>
                            @foreach($asalSurats as $asal)
                            <option value="{{ $asal->id_asalsurat }}"
                                {{ old('id_asalsurat') == $asal->id_asalsurat ? 'selected' : '' }}>
                                {{ $asal->nama_asalsurat }}
                            </option>
                            @endforeach
                        </select>
                        @error('id_asalsurat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Status
                    <span class="required">*</span>
                </label>
                <select name="status"
                    class="form-select form-select-modern @error('status') is-invalid @enderror"
                    required>
                    <option value="">-- Pilih Status --</option>
                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Belum Disposisi</option>
                    <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Sedang Proses</option>
                    <option value="3" {{ old('status') == '3' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Disposisi</label>
                <textarea name="disposisi"
                    class="form-control form-control-modern @error('disposisi') is-invalid @enderror"
                    placeholder="Catatan disposisi (opsional)">{{ old('disposisi') }}</textarea>
                @error('disposisi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-footer">
                <a href="{{ route('surat.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection