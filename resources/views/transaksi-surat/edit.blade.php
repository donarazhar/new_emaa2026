@extends('layouts.app')

@section('title', 'Edit Surat - E-MAA V.3.0')

@section('page-title', 'Edit Surat')

@push('styles')
<style>
    /* ===== BREADCRUMB ===== */
    .page-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        font-size: 0.8125rem;
    }

    .breadcrumb-link {
        color: var(--gray-500);
        text-decoration: none;
        transition: var(--transition);
    }

    .breadcrumb-link:hover {
        color: var(--primary-600);
    }

    .breadcrumb-separator {
        color: var(--gray-400);
    }

    .breadcrumb-current {
        color: var(--gray-700);
        font-weight: 600;
    }

    /* ===== FORM CARD ===== */
    .form-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        animation: slideUp 0.3s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, var(--gray-50) 0%, white 100%);
    }

    .form-card-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0;
    }

    .form-card-title .icon-wrapper {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .form-card-body {
        padding: 24px;
    }

    /* ===== INFO BANNER ===== */
    .info-banner {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 20px;
        background: linear-gradient(135deg, #fef3c7 0%, #fffbeb 100%);
        border-radius: var(--radius-md);
        border-left: 4px solid #f59e0b;
        margin-bottom: 24px;
    }

    .info-banner-icon {
        width: 44px;
        height: 44px;
        background: white;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d97706;
        font-size: 1.125rem;
        box-shadow: var(--shadow-sm);
        flex-shrink: 0;
    }

    .info-banner-content {
        flex: 1;
    }

    .info-banner-title {
        font-size: 0.8125rem;
        font-weight: 600;
        color: #92400e;
        margin-bottom: 2px;
    }

    .info-banner-text {
        font-size: 0.9375rem;
        font-weight: 700;
        color: var(--gray-900);
    }

    .info-banner-badge {
        padding: 6px 12px;
        background: white;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 700;
        color: #d97706;
        border: 1px solid #fbbf24;
    }

    /* ===== CHANGE INDICATOR ===== */
    .change-indicator {
        display: none;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: #fef3c7;
        border-radius: var(--radius);
        font-size: 0.8125rem;
        font-weight: 500;
        color: #92400e;
        margin-bottom: 16px;
    }

    .change-indicator.show {
        display: flex;
    }

    .change-indicator i {
        color: #f59e0b;
    }

    /* ===== SECTION STYLES ===== */
    .form-section {
        margin-bottom: 28px;
    }

    .form-section:last-child {
        margin-bottom: 0;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--gray-100);
    }

    .section-icon {
        width: 32px;
        height: 32px;
        background: var(--primary-50);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-600);
        font-size: 0.875rem;
    }

    .section-title {
        font-size: 0.9375rem;
        font-weight: 700;
        color: var(--gray-800);
        margin: 0;
    }

    /* ===== FORM CONTROLS ===== */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 8px;
    }

    .form-label .required {
        color: var(--danger-500);
        font-weight: 700;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 10px 14px;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--gray-800);
        background: white;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius);
        transition: var(--transition);
    }

    .form-control:hover,
    .form-select:hover {
        border-color: var(--gray-300);
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--primary-500);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .form-control::placeholder {
        color: var(--gray-400);
        font-weight: 400;
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: var(--danger-500);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .form-control.is-changed,
    .form-select.is-changed {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }

    .invalid-feedback {
        display: block;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--danger-500);
        margin-top: 6px;
    }

    .form-hint {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        color: var(--gray-500);
        margin-top: 6px;
    }

    .form-hint i {
        font-size: 0.625rem;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    /* ===== INPUT WITH ICON ===== */
    .input-with-icon {
        position: relative;
    }

    .input-with-icon .form-control,
    .input-with-icon .form-select {
        padding-left: 42px;
    }

    .input-with-icon .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        font-size: 0.875rem;
        pointer-events: none;
    }

    .input-with-icon.textarea-icon .input-icon {
        top: 20px;
        transform: none;
    }

    /* ===== CUSTOM SELECT ===== */
    .form-select {
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 12px center;
        background-repeat: no-repeat;
        background-size: 16px;
        padding-right: 40px;
    }

    /* ===== STATUS CARDS ===== */
    .status-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 8px;
    }

    .status-option {
        position: relative;
    }

    .status-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .status-option label {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 16px 12px;
        background: var(--gray-50);
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-md);
        cursor: pointer;
        transition: var(--transition);
        text-align: center;
    }

    .status-option label:hover {
        border-color: var(--gray-300);
        background: white;
    }

    .status-option input[type="radio"]:checked+label {
        border-color: var(--primary-500);
        background: var(--primary-50);
    }

    .status-option .status-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .status-option.pending .status-icon {
        background: #fef3c7;
        color: #d97706;
    }

    .status-option.process .status-icon {
        background: #e0f2fe;
        color: #0284c7;
    }

    .status-option.done .status-icon {
        background: #dcfce7;
        color: #16a34a;
    }

    .status-option .status-text {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--gray-700);
    }

    /* ===== FORM ACTIONS ===== */
    .form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 24px;
        border-top: 1px solid var(--gray-100);
        margin-top: 8px;
    }

    .form-actions-left {
        display: flex;
        align-items: center;
    }

    .form-actions-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: var(--radius);
        border: none;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-secondary {
        background: var(--gray-100);
        color: var(--gray-700);
        border: 1px solid var(--gray-200);
    }

    .btn-secondary:hover {
        background: var(--gray-200);
        color: var(--gray-800);
        transform: translateY(-1px);
    }

    .btn-warning {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: white;
        box-shadow: 0 2px 4px rgba(245, 158, 11, 0.3);
    }

    .btn-warning:hover {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        transform: translateY(-1px);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        color: white;
        box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        transform: translateY(-1px);
    }

    .btn-back {
        background: transparent;
        color: var(--gray-600);
        padding: 8px 16px;
        font-size: 0.8125rem;
    }

    .btn-back:hover {
        background: var(--gray-100);
        color: var(--gray-800);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .form-card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .info-banner {
            flex-direction: column;
            text-align: center;
        }

        .status-options {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
            gap: 16px;
        }

        .form-actions-left,
        .form-actions-right {
            width: 100%;
        }

        .form-actions-right {
            justify-content: flex-end;
        }

        .form-actions .btn {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')
{{-- Breadcrumb --}}
<div class="page-breadcrumb">
    <a href="{{ route('dashboard') }}" class="breadcrumb-link">
        <i class="fas fa-home"></i>
    </a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('surat.index') }}" class="breadcrumb-link">Transaksi Surat</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('surat.show', $surat) }}" class="breadcrumb-link">Detail</a>
    <span class="breadcrumb-separator">/</span>
    <span class="breadcrumb-current">Edit</span>
</div>

{{-- Form Card --}}
<div class="form-card">
    {{-- Header --}}
    <div class="form-card-header">
        <h1 class="form-card-title">
            <div class="icon-wrapper">
                <i class="fas fa-edit"></i>
            </div>
            <span>Edit Data Surat</span>
        </h1>
        <a href="{{ route('surat.show', $surat) }}" class="btn btn-back">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Body --}}
    <div class="form-card-body">
        {{-- Info Banner --}}
        <div class="info-banner">
            <div class="info-banner-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="info-banner-content">
                <div class="info-banner-title">Mengedit Surat</div>
                <div class="info-banner-text">{{ $surat->no_transaksisurat }}</div>
            </div>
            <div class="info-banner-badge">
                #{{ $surat->nomor_urut }}
            </div>
        </div>

        {{-- Change Indicator --}}
        <div class="change-indicator" id="changeIndicator">
            <i class="fas fa-exclamation-circle"></i>
            <span>Ada perubahan yang belum disimpan</span>
        </div>

        <form action="{{ route('surat.update', $surat) }}" method="POST" id="formSurat">
            @csrf
            @method('PUT')

            {{-- Section: Informasi Surat --}}
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h2 class="section-title">Informasi Surat</h2>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                No. Surat
                                <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-hashtag input-icon"></i>
                                <input type="text"
                                    name="no_transaksisurat"
                                    class="form-control @error('no_transaksisurat') is-invalid @enderror"
                                    value="{{ old('no_transaksisurat', $surat->no_transaksisurat) }}"
                                    data-original="{{ $surat->no_transaksisurat }}"
                                    placeholder="Contoh: 001/MAA/I/2026"
                                    required>
                            </div>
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
                            <div class="input-with-icon">
                                <i class="fas fa-calendar-alt input-icon"></i>
                                <input type="date"
                                    name="tgl_masuksurat"
                                    class="form-control @error('tgl_masuksurat') is-invalid @enderror"
                                    value="{{ old('tgl_masuksurat', $surat->tgl_masuksurat) }}"
                                    data-original="{{ $surat->tgl_masuksurat }}"
                                    required>
                            </div>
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
                    <div class="input-with-icon">
                        <i class="fas fa-align-left input-icon"></i>
                        <input type="text"
                            name="perihal"
                            class="form-control @error('perihal') is-invalid @enderror"
                            value="{{ old('perihal', $surat->perihal) }}"
                            data-original="{{ $surat->perihal }}"
                            placeholder="Masukkan perihal/tujuan surat"
                            required>
                    </div>
                    @error('perihal')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Dari / Pengirim
                        <span class="required">*</span>
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text"
                            name="suratdari"
                            class="form-control @error('suratdari') is-invalid @enderror"
                            value="{{ old('suratdari', $surat->suratdari) }}"
                            data-original="{{ $surat->suratdari }}"
                            placeholder="Nama pengirim atau instansi"
                            required>
                    </div>
                    @error('suratdari')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Section: Klasifikasi --}}
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h2 class="section-title">Klasifikasi Surat</h2>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Kategori Surat
                                <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-tag input-icon"></i>
                                <select name="id_kategori"
                                    class="form-select @error('id_kategori') is-invalid @enderror"
                                    data-original="{{ $surat->id_kategori }}"
                                    required>
                                    <option value="">Pilih Kategori</option>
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
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Asal Surat
                                <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-building input-icon"></i>
                                <select name="id_asalsurat"
                                    class="form-select @error('id_asalsurat') is-invalid @enderror"
                                    data-original="{{ $surat->id_asalsurat }}"
                                    required>
                                    <option value="">Pilih Asal Surat</option>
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
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section: Status & Disposisi --}}
            <div class="form-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h2 class="section-title">Status & Disposisi</h2>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Status Surat
                        <span class="required">*</span>
                    </label>
                    <div class="status-options">
                        <div class="status-option pending">
                            <input type="radio" name="status" value="1" id="status1"
                                {{ old('status', $surat->status) == '1' ? 'checked' : '' }}
                                data-original="{{ $surat->status }}"
                                required>
                            <label for="status1">
                                <div class="status-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <span class="status-text">Belum Disposisi</span>
                            </label>
                        </div>
                        <div class="status-option process">
                            <input type="radio" name="status" value="2" id="status2"
                                {{ old('status', $surat->status) == '2' ? 'checked' : '' }}>
                            <label for="status2">
                                <div class="status-icon">
                                    <i class="fas fa-spinner"></i>
                                </div>
                                <span class="status-text">Sedang Proses</span>
                            </label>
                        </div>
                        <div class="status-option done">
                            <input type="radio" name="status" value="3" id="status3"
                                {{ old('status', $surat->status) == '3' ? 'checked' : '' }}>
                            <label for="status3">
                                <div class="status-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <span class="status-text">Selesai</span>
                            </label>
                        </div>
                    </div>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Catatan Disposisi
                    </label>
                    <div class="input-with-icon textarea-icon">
                        <i class="fas fa-sticky-note input-icon"></i>
                        <textarea name="disposisi"
                            class="form-control @error('disposisi') is-invalid @enderror"
                            rows="3"
                            data-original="{{ $surat->disposisi }}"
                            placeholder="Catatan atau instruksi disposisi">{{ old('disposisi', $surat->disposisi) }}</textarea>
                    </div>
                    @error('disposisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">
                        <i class="fas fa-info-circle"></i>
                        Catatan ini akan tersimpan sebagai disposisi surat
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="form-actions">
                <div class="form-actions-left">
                    <a href="{{ route('surat.show', $surat) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
                <div class="form-actions-right">
                    <button type="button" class="btn btn-warning" id="btnReset">
                        <i class="fas fa-undo"></i>
                        Reset
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formSurat');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnReset = document.getElementById('btnReset');
        const changeIndicator = document.getElementById('changeIndicator');
        const formInputs = document.querySelectorAll('#formSurat input, #formSurat select, #formSurat textarea');

        let hasChanges = false;

        // Monitor changes
        function checkChanges() {
            hasChanges = false;

            formInputs.forEach(input => {
                if (input.type === 'radio') {
                    const radioGroup = document.querySelectorAll(`input[name="${input.name}"]`);
                    const originalValue = input.dataset.original;
                    radioGroup.forEach(radio => {
                        if (radio.checked && radio.value !== originalValue) {
                            hasChanges = true;
                        }
                    });
                } else {
                    const originalValue = input.dataset.original || '';
                    const currentValue = input.value || '';

                    if (originalValue !== currentValue) {
                        input.classList.add('is-changed');
                        input.classList.remove('is-invalid');
                        hasChanges = true;
                    } else {
                        input.classList.remove('is-changed');
                    }
                }
            });

            if (hasChanges) {
                changeIndicator.classList.add('show');
            } else {
                changeIndicator.classList.remove('show');
            }
        }

        formInputs.forEach(input => {
            input.addEventListener('input', checkChanges);
            input.addEventListener('change', checkChanges);
        });

        // Reset functionality
        btnReset.addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin mengembalikan semua perubahan ke nilai awal?')) {
                formInputs.forEach(input => {
                    if (input.type === 'radio') {
                        const originalValue = document.querySelector(`input[name="${input.name}"][data-original]`)?.dataset.original;
                        if (input.value === originalValue) {
                            input.checked = true;
                        }
                    } else if (input.dataset.original !== undefined) {
                        input.value = input.dataset.original;
                    }
                    input.classList.remove('is-changed');
                });

                changeIndicator.classList.remove('show');
                hasChanges = false;
            }
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (field.type === 'radio') {
                    const radioGroup = document.querySelectorAll(`input[name="${field.name}"]`);
                    const anyChecked = Array.from(radioGroup).some(radio => radio.checked);
                    if (!anyChecked) {
                        isValid = false;
                    }
                } else if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            if (!confirm('Apakah Anda yakin ingin menyimpan perubahan surat ini?')) {
                e.preventDefault();
                return false;
            }

            // Show loading state
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        });

        // Warn before leaving if there are unsaved changes
        window.addEventListener('beforeunload', function(e) {
            if (hasChanges) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    });
</script>
@endpush