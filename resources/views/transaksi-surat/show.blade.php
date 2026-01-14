@extends('layouts.app')

@section('title', 'Detail Surat - E-MAA V.3.0')

@section('page-title', 'Detail Surat')

@section('content')
<style>
    .page-header {
        margin-bottom: 30px;
    }

    .page-title-section h2 {
        font-size: 1.6rem;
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

    .detail-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .card-header-custom {
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header-custom h5 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-body-custom {
        padding: 30px 25px;
    }

    .detail-row {
        display: flex;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
        align-items: flex-start;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        width: 200px;
        font-weight: 600;
        color: #666;
        flex-shrink: 0;
        padding-top: 2px;
    }

    .detail-value {
        flex: 1;
        color: #333;
        line-height: 1.6;
    }

    .badge-modern {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .badge-id {
        background: linear-gradient(135deg, #0053C5 0%, #0066FF 100%);
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 700;
    }

    .btn-group-custom {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-custom {
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #0053C5 0%, #00b060 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 83, 197, 0.3);
        color: white;
    }

    .btn-warning {
        background: #FECE00;
        color: #333;
    }

    .btn-warning:hover {
        background: #e5ba00;
        transform: translateY(-2px);
        color: #333;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
        color: white;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background: #c82333;
        transform: translateY(-2px);
        color: white;
    }

    /* Info Box */
    .info-box {
        background: #f8f9fa;
        border-left: 4px solid #0053C5;
        padding: 15px 20px;
        border-radius: 8px;
        margin: 20px 0;
    }

    .info-box-title {
        font-weight: 700;
        color: #0053C5;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-box-content {
        color: #666;
        line-height: 1.6;
    }

    /* Disposisi Card */
    .disposisi-card {
        background: linear-gradient(135deg, #fff9e6 0%, #fffcf0 100%);
        border: 2px solid #FECE00;
        border-radius: 12px;
        padding: 20px;
        margin-top: 10px;
    }

    .disposisi-card h6 {
        color: #333;
        font-weight: 700;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .disposisi-text {
        color: #666;
        background: white;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #e9ecef;
        line-height: 1.6;
        font-style: italic;
    }

    /* Form Update Disposisi */
    .update-form {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 12px;
        border: 2px dashed #dee2e6;
    }

    .form-group {
        margin-bottom: 20px;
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
        width: 100%;
    }

    .form-control-modern:focus,
    .form-select-modern:focus {
        border-color: #0053C5;
        box-shadow: 0 0 0 3px rgba(0, 83, 197, 0.1);
        outline: none;
    }

    textarea.form-control-modern {
        min-height: 120px;
        resize: vertical;
    }

    /* Timeline Status */
    .status-timeline {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 15px 0;
    }

    .status-step {
        flex: 1;
        text-align: center;
        position: relative;
    }

    .status-step::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 2px;
        background: #e0e0e0;
        z-index: 0;
    }

    .status-step:first-child::before {
        left: 50%;
    }

    .status-step:last-child::before {
        right: 50%;
    }

    .status-step.active::before {
        background: #0053C5;
    }

    .status-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e0e0e0;
        margin: 0 auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 1;
        color: white;
        font-weight: 600;
    }

    .status-step.active .status-circle {
        background: linear-gradient(135deg, #0053C5 0%, #00b060 100%);
        box-shadow: 0 4px 15px rgba(0, 83, 197, 0.3);
    }

    .status-label {
        font-size: 0.85rem;
        color: #999;
        font-weight: 600;
    }

    .status-step.active .status-label {
        color: #0053C5;
    }

    @media (max-width: 768px) {
        .detail-row {
            flex-direction: column;
        }

        .detail-label {
            width: 100%;
            margin-bottom: 5px;
        }

        .btn-group-custom {
            flex-direction: column;
        }

        .btn-custom {
            width: 100%;
            justify-content: center;
        }

        .status-timeline {
            flex-direction: column;
            gap: 20px;
        }

        .status-step::before {
            display: none;
        }
    }
</style>

<div class="page-header">
    <div class="page-title-section">
        <h2>
            <i class="fas fa-file-alt"></i>
            Detail Surat
        </h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('surat.index') }}">Transaksi Surat</a></li>
                <li class="breadcrumb-item active">Detail No. {{ $surat->nomor_urut }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Informasi Surat -->
<div class="detail-card">
    <div class="card-header-custom">
        <h5>
            <i class="fas fa-info-circle"></i>
            Informasi Surat
        </h5>
        <div class="btn-group-custom">
            <a href="{{ route('surat.edit', $surat) }}" class="btn-custom btn-warning">
                <i class="fas fa-edit"></i>
                Edit
            </a>
            <form action="{{ route('surat.destroy', $surat) }}"
                method="POST"
                style="display: inline;"
                onsubmit="return confirm('Yakin ingin menghapus surat ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-custom btn-danger">
                    <i class="fas fa-trash"></i>
                    Hapus
                </button>
            </form>
            <a href="{{ route('surat.index') }}" class="btn-custom btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="card-body-custom">
        <div class="detail-row">
            <div class="detail-label">Nomor Urut</div>
            <div class="detail-value">
                <span class="badge-id">
                    <i class="fas fa-hashtag"></i>
                    {{ $surat->nomor_urut }}
                </span>
                <span class="text-muted ms-3" style="font-size: 0.9rem;">
                    (Tahun {{ $surat->tahun }})
                </span>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">No. Surat</div>
            <div class="detail-value">
                <strong style="font-size: 1.1rem; color: #0053C5;">{{ $surat->no_transaksisurat }}</strong>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Tanggal Masuk</div>
            <div class="detail-value">
                <i class="fas fa-calendar-alt text-primary me-2"></i>
                <strong>{{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->format('d F Y') }}</strong>
                <span class="text-muted ms-2">({{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->diffForHumans() }})</span>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Perihal</div>
            <div class="detail-value">
                <strong>{{ $surat->perihal }}</strong>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Dari</div>
            <div class="detail-value">
                <i class="fas fa-user text-primary me-2"></i>
                {{ $surat->suratdari }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Kategori</div>
            <div class="detail-value">
                <span class="badge-modern" style="background: #e9ecef; color: #495057;">
                    <i class="fas fa-tag"></i>
                    {{ $surat->kategori->nama_kategori ?? 'N/A' }}
                </span>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Asal Surat</div>
            <div class="detail-value">
                <span class="badge-modern" style="background: #cfe2ff; color: #084298;">
                    <i class="fas fa-building"></i>
                    {{ $surat->asalSurat->nama_asalsurat ?? 'N/A' }}
                </span>
                @if($surat->asalSurat && $surat->asalSurat->kode_asalsurat)
                <span class="text-muted ms-2">({{ $surat->asalSurat->kode_asalsurat }})</span>
                @endif
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Status Surat</div>
            <div class="detail-value">
                @if($surat->status == '1')
                <span class="badge-modern" style="background: #FECE00; color: #333; font-size: 1rem;">
                    <i class="fas fa-clock"></i>
                    Belum Disposisi
                </span>
                @elseif($surat->status == '2')
                <span class="badge-modern" style="background: #0dcaf0; color: white; font-size: 1rem;">
                    <i class="fas fa-spinner"></i>
                    Sedang Proses
                </span>
                @else
                <span class="badge-modern" style="background: #00b060; color: white; font-size: 1rem;">
                    <i class="fas fa-check-circle"></i>
                    Selesai
                </span>
                @endif

                <!-- Status Timeline -->
                <div class="status-timeline">
                    <div class="status-step {{ $surat->status >= '1' ? 'active' : '' }}">
                        <div class="status-circle">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <div class="status-label">Masuk</div>
                    </div>
                    <div class="status-step {{ $surat->status >= '2' ? 'active' : '' }}">
                        <div class="status-circle">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="status-label">Proses</div>
                    </div>
                    <div class="status-step {{ $surat->status == '3' ? 'active' : '' }}">
                        <div class="status-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="status-label">Selesai</div>
                    </div>
                </div>
            </div>
        </div>

        @if($surat->disposisi)
        <div class="detail-row">
            <div class="detail-label">Disposisi</div>
            <div class="detail-value">
                <div class="disposisi-card">
                    <h6>
                        <i class="fas fa-pen-square"></i>
                        Catatan Disposisi
                    </h6>
                    <div class="disposisi-text">
                        {{ $surat->disposisi }}
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Update Disposisi -->
@if($surat->status != '3')
<div class="detail-card">
    <div class="card-header-custom">
        <h5>
            <i class="fas fa-pen-square"></i>
            Update Disposisi & Status
        </h5>
    </div>
    <div class="card-body-custom">
        <div class="info-box">
            <div class="info-box-title">
                <i class="fas fa-info-circle"></i>
                Informasi
            </div>
            <div class="info-box-content">
                Gunakan form di bawah untuk menambahkan atau mengupdate catatan disposisi dan mengubah status surat.
                Status dapat diubah dari <strong>"Belum Disposisi"</strong> ke <strong>"Sedang Proses"</strong> atau <strong>"Selesai"</strong>.
            </div>
        </div>

        <div class="update-form">
            <form action="{{ route('surat.disposisi', $surat) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">
                        Catatan Disposisi
                        <span class="required">*</span>
                    </label>
                    <textarea name="disposisi"
                        class="form-control-modern @error('disposisi') is-invalid @enderror"
                        placeholder="Masukkan catatan disposisi..."
                        required>{{ old('disposisi', $surat->disposisi) }}</textarea>
                    @error('disposisi')
                    <div class="invalid-feedback" style="display: block; margin-top: 8px; color: #dc3545;">
                        {{ $message }}
                    </div>
                    @enderror
                    <small class="text-muted mt-1 d-block">Catatan ini akan tersimpan sebagai disposisi surat</small>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Status Surat
                        <span class="required">*</span>
                    </label>
                    <select name="status" class="form-select-modern @error('status') is-invalid @enderror" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="2" {{ old('status', $surat->status) == '2' ? 'selected' : '' }}>Sedang Proses</option>
                        <option value="3" {{ old('status', $surat->status) == '3' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback" style="display: block; margin-top: 8px; color: #dc3545;">
                        {{ $message }}
                    </div>
                    @enderror
                    <small class="text-muted mt-1 d-block">Ubah status sesuai progress penanganan surat</small>
                </div>

                <div class="form-group mb-0">
                    <button type="submit" class="btn-custom btn-primary">
                        <i class="fas fa-save"></i>
                        Update Disposisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@else
<div class="detail-card">
    <div class="card-body-custom">
        <div class="info-box" style="border-left-color: #00b060;">
            <div class="info-box-title" style="color: #00b060;">
                <i class="fas fa-check-circle"></i>
                Surat Selesai Diproses
            </div>
            <div class="info-box-content">
                Surat ini sudah selesai diproses dan tidak dapat diubah lagi statusnya.
            </div>
        </div>
    </div>
</div>
@endif

@endsection