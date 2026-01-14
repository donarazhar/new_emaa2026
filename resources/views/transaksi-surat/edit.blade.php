@extends('layouts.app')

@section('title', 'Edit Surat - E-MAA V.3.0')

@section('page-title', 'Edit Surat')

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

    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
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

    .badge-id {
        background: linear-gradient(135deg, #0053C5 0%, #0066FF 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 700;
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
        display: block;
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

    .form-text {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 5px;
        display: block;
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

    /* Info Alert */
    .alert-info-custom {
        background: linear-gradient(135deg, #e7f3ff 0%, #f0f8ff 100%);
        border-left: 4px solid #0053C5;
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 25px;
        display: flex;
        align-items: start;
        gap: 12px;
    }

    .alert-info-custom i {
        color: #0053C5;
        font-size: 1.2rem;
        margin-top: 2px;
    }

    .alert-info-custom .alert-content {
        flex: 1;
    }

    .alert-info-custom .alert-title {
        font-weight: 700;
        color: #0053C5;
        margin-bottom: 5px;
    }

    .alert-info-custom .alert-text {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    /* Input Icons */
    .input-group-icon {
        position: relative;
    }

    .input-group-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        pointer-events: none;
    }

    .input-group-icon .form-control-modern,
    .input-group-icon .form-select-modern {
        padding-left: 45px;
    }

    /* Status Badge Preview */
    .status-preview {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
        padding: 10px 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .status-preview-label {
        font-size: 0.85rem;
        color: #666;
        font-weight: 600;
    }

    .badge-preview {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    @media (max-width: 768px) {
        .form-footer {
            flex-direction: column;
        }

        .btn-submit,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="page-header">
    <div class="page-title-section">
        <h2>
            <i class="fas fa-edit"></i>
            Edit Surat
        </h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('surat.index') }}">Transaksi Surat</a></li>
                <li class="breadcrumb-item active">Edit No. {{ $surat->nomor_urut }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Alert Info -->
<div class="alert-info-custom">
    <i class="fas fa-info-circle"></i>
    <div class="alert-content">
        <div class="alert-title">Informasi</div>
        <div class="alert-text">
            Anda sedang mengedit surat nomor <strong>{{ $surat->nomor_urut }}</strong> tahun <strong>{{ $surat->tahun }}</strong>.
            Pastikan semua data yang diubah sudah benar sebelum menyimpan.
        </div>
    </div>
</div>

<div class="form-card">
    <div class="card-header-custom">
        <h5>
            <i class="fas fa-edit"></i>
            Form Edit Surat
        </h5>
        <span class="badge-id">
            <i class="fas fa-hashtag"></i>
            {{ $surat->nomor_urut }}
        </span>
    </div>
    <div class="card-body-custom">
        <form action="{{ route('surat.update', $surat) }}" method="POST" id="editForm">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            No. Surat
                            <span class="required">*</span>
                        </label>
                        <div class="input-group-icon">
                            <i class="fas fa-file-alt"></i>
                            <input type="text"
                                name="no_transaksisurat"
                                class="form-control-modern @error('no_transaksisurat') is-invalid @enderror"
                                value="{{ old('no_transaksisurat', $surat->no_transaksisurat) }}"
                                placeholder="Contoh: 001/MAA/I/2026"
                                required>
                        </div>
                        @error('no_transaksisurat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text">Nomor surat unik sesuai format yang berlaku</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Tanggal Masuk
                            <span class="required">*</span>
                        </label>
                        <div class="input-group-icon">
                            <i class="fas fa-calendar-alt"></i>
                            <input type="date"
                                name="tgl_masuksurat"
                                class="form-control-modern @error('tgl_masuksurat') is-invalid @enderror"
                                value="{{ old('tgl_masuksurat', $surat->tgl_masuksurat) }}"
                                required>
                        </div>
                        @error('tgl_masuksurat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text">Tanggal surat diterima/masuk</small>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Perihal
                    <span class="required">*</span>
                </label>
                <div class="input-group-icon">
                    <i class="fas fa-align-left"></i>
                    <input type="text"
                        name="perihal"
                        class="form-control-modern @error('perihal') is-invalid @enderror"
                        value="{{ old('perihal', $surat->perihal) }}"
                        placeholder="Masukkan perihal surat"
                        required>
                </div>
                @error('perihal')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text">Ringkasan isi/tujuan surat (maksimal 100 karakter)</small>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Dari
                    <span class="required">*</span>
                </label>
                <div class="input-group-icon">
                    <i class="fas fa-user"></i>
                    <input type="text"
                        name="suratdari"
                        class="form-control-modern @error('suratdari') is-invalid @enderror"
                        value="{{ old('suratdari', $surat->suratdari) }}"
                        placeholder="Nama pengirim/instansi"
                        required>
                </div>
                @error('suratdari')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text">Nama pengirim atau instansi pengirim surat</small>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Kategori
                            <span class="required">*</span>
                        </label>
                        <div class="input-group-icon">
                            <i class="fas fa-tag"></i>
                            <select name="id_kategori"
                                class="form-select-modern @error('id_kategori') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id_kategori }}"
                                    {{ old('id_kategori', $surat->id_kategori) == $kategori->id_kategori ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @error('id_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text">Klasifikasi jenis surat</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            Asal Surat
                            <span class="required">*</span>
                        </label>
                        <div class="input-group-icon">
                            <i class="fas fa-building"></i>
                            <select name="id_asalsurat"
                                class="form-select-modern @error('id_asalsurat') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Asal Surat --</option>
                                @foreach($asalSurats as $asal)
                                <option value="{{ $asal->id_asalsurat }}"
                                    {{ old('id_asalsurat', $surat->id_asalsurat) == $asal->id_asalsurat ? 'selected' : '' }}>
                                    {{ $asal->nama_asalsurat }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @error('id_asalsurat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text">Sumber/asal surat (Internal/Eksternal)</small>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Status
                    <span class="required">*</span>
                </label>
                <div class="input-group-icon">
                    <i class="fas fa-tasks"></i>
                    <select name="status"
                        class="form-select-modern @error('status') is-invalid @enderror"
                        id="statusSelect"
                        required>
                        <option value="">-- Pilih Status --</option>
                        <option value="1" {{ old('status', $surat->status) == '1' ? 'selected' : '' }}>
                            Belum Disposisi
                        </option>
                        <option value="2" {{ old('status', $surat->status) == '2' ? 'selected' : '' }}>
                            Sedang Proses
                        </option>
                        <option value="3" {{ old('status', $surat->status) == '3' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                </div>
                @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text">Status penanganan/disposisi surat</small>

                <!-- Status Preview -->
                <div class="status-preview" id="statusPreview" style="display: none;">
                    <span class="status-preview-label">Preview:</span>
                    <span class="badge-preview" id="badgePreview"></span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Disposisi</label>
                <div class="input-group-icon">
                    <i class="fas fa-pen-square" style="top: 20px;"></i>
                    <textarea name="disposisi"
                        class="form-control-modern @error('disposisi') is-invalid @enderror"
                        placeholder="Catatan disposisi (opsional)">{{ old('disposisi', $surat->disposisi) }}</textarea>
                </div>
                @error('disposisi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text">Catatan atau instruksi terkait surat (maksimal 255 karakter)</small>
            </div>

            <div class="form-footer">
                <a href="{{ route('surat.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Update Surat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Status preview
    const statusSelect = document.getElementById('statusSelect');
    const statusPreview = document.getElementById('statusPreview');
    const badgePreview = document.getElementById('badgePreview');

    const statusConfig = {
        '1': {
            text: 'Belum Disposisi',
            icon: 'fa-clock',
            color: '#FECE00',
            textColor: '#333'
        },
        '2': {
            text: 'Sedang Proses',
            icon: 'fa-spinner',
            color: '#0dcaf0',
            textColor: 'white'
        },
        '3': {
            text: 'Selesai',
            icon: 'fa-check-circle',
            color: '#00b060',
            textColor: 'white'
        }
    };

    function updateStatusPreview() {
        const value = statusSelect.value;

        if (value && statusConfig[value]) {
            const config = statusConfig[value];

            badgePreview.style.background = config.color;
            badgePreview.style.color = config.textColor;
            badgePreview.innerHTML = `<i class="fas ${config.icon}"></i> ${config.text}`;

            statusPreview.style.display = 'inline-flex';
        } else {
            statusPreview.style.display = 'none';
        }
    }

    statusSelect.addEventListener('change', updateStatusPreview);

    // Initialize preview on load
    updateStatusPreview();

    // Form validation
    document.getElementById('editForm').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi (*)');
        }
    });
</script>
@endsection