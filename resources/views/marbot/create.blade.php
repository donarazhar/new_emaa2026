@extends('layouts.app')

@section('title', 'Tambah Data Karyawan')

@section('page-title', 'Tambah Data Karyawan')

@push('styles')
<style>
    /* ===== FORM CARD STYLES ===== */
    .form-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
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
        background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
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

    /* ===== SECTION STYLES ===== */
    .form-section {
        margin-bottom: 32px;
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
        min-height: 120px;
    }

    /* ===== CUSTOM SELECT STYLING ===== */
    .form-select {
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 12px center;
        background-repeat: no-repeat;
        background-size: 16px;
        padding-right: 40px;
    }

    /* ===== DIVIDER ===== */
    .form-divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--gray-200), transparent);
        margin: 32px 0;
    }

    /* ===== BUTTON STYLES ===== */
    .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        padding-top: 24px;
        border-top: 1px solid var(--gray-100);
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

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .form-card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            width: 100%;
        }
    }

    /* ===== ANIMATION ===== */
    .form-card {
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

    /* ===== INPUT GROUP ===== */
    .input-with-icon {
        position: relative;
    }

    .input-with-icon .form-control {
        padding-left: 42px;
    }

    .input-with-icon .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        font-size: 0.875rem;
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
    <a href="{{ route('marbot.index') }}" class="breadcrumb-link">Data Karyawan</a>
    <span class="breadcrumb-separator">/</span>
    <span class="breadcrumb-current">Tambah Data</span>
</div>

{{-- Form Card --}}
<div class="form-card">
    {{-- Header --}}
    <div class="form-card-header">
        <h1 class="form-card-title">
            <div class="icon-wrapper">
                <i class="fas fa-user-plus"></i>
            </div>
            <div>
                <span>Form Tambah Data Karyawan</span>
            </div>
        </h1>
        <a href="{{ route('marbot.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Body --}}
    <div class="form-card-body">
        <form action="{{ route('marbot.store') }}" method="POST" id="formMarbot">
            @csrf

            <div class="row">
                {{-- Left Column - Informasi Dasar --}}
                <div class="col-lg-6">
                    <div class="form-section">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <h2 class="section-title">Informasi Dasar</h2>
                        </div>

                        {{-- Karyawan --}}
                        <div class="form-group">
                            <label for="id_user" class="form-label">
                                Karyawan
                                <span class="required">*</span>
                            </label>
                            <select class="form-select @error('id_user') is-invalid @enderror"
                                id="id_user"
                                name="id_user"
                                required>
                                <option value="">Pilih Karyawan</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id_user }}" {{ old('id_user') == $user->id_user ? 'selected' : '' }}>
                                    {{ $user->nama_user }} ({{ $user->email ?? $user->nohp }})
                                </option>
                                @endforeach
                            </select>
                            @error('id_user')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                Pilih user yang akan dijadikan data karyawan
                            </div>
                        </div>

                        {{-- NIP --}}
                        <div class="form-group">
                            <label for="nip" class="form-label">
                                NIP
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-id-card input-icon"></i>
                                <input type="text"
                                    class="form-control @error('nip') is-invalid @enderror"
                                    id="nip"
                                    name="nip"
                                    value="{{ old('nip') }}"
                                    placeholder="Masukkan NIP karyawan">
                            </div>
                            @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tempat Lahir --}}
                        <div class="form-group">
                            <label for="tempat_lahir" class="form-label">
                                Tempat Lahir
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-map-marker-alt input-icon"></i>
                                <input type="text"
                                    class="form-control @error('tempat_lahir') is-invalid @enderror"
                                    id="tempat_lahir"
                                    name="tempat_lahir"
                                    value="{{ old('tempat_lahir') }}"
                                    placeholder="Contoh: Jakarta">
                            </div>
                            @error('tempat_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div class="form-group">
                            <label for="tgl_lahir" class="form-label">
                                Tanggal Lahir
                            </label>
                            <input type="date"
                                class="form-control @error('tgl_lahir') is-invalid @enderror"
                                id="tgl_lahir"
                                name="tgl_lahir"
                                value="{{ old('tgl_lahir') }}">
                            @error('tgl_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-hint" id="ageInfo" style="display: none;">
                                <i class="fas fa-birthday-cake"></i>
                                <span id="ageText"></span>
                            </div>
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="form-group">
                            <label for="jenkel" class="form-label">
                                Jenis Kelamin
                            </label>
                            <select class="form-select @error('jenkel') is-invalid @enderror"
                                id="jenkel"
                                name="jenkel">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('jenkel') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan" {{ old('jenkel') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                            @error('jenkel')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Golongan Darah --}}
                        <div class="form-group">
                            <label for="goldar" class="form-label">
                                Golongan Darah
                            </label>
                            <select class="form-select @error('goldar') is-invalid @enderror"
                                id="goldar"
                                name="goldar">
                                <option value="">Pilih Golongan Darah</option>
                                <option value="A" {{ old('goldar') == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ old('goldar') == 'B' ? 'selected' : '' }}>B</option>
                                <option value="AB" {{ old('goldar') == 'AB' ? 'selected' : '' }}>AB</option>
                                <option value="O" {{ old('goldar') == 'O' ? 'selected' : '' }}>O</option>
                            </select>
                            @error('goldar')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Right Column - Informasi Kepegawaian --}}
                <div class="col-lg-6">
                    <div class="form-section">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <h2 class="section-title">Informasi Kepegawaian</h2>
                        </div>

                        {{-- Status Pernikahan --}}
                        <div class="form-group">
                            <label for="status_nikah" class="form-label">
                                Status Pernikahan
                            </label>
                            <select class="form-select @error('status_nikah') is-invalid @enderror"
                                id="status_nikah"
                                name="status_nikah">
                                <option value="">Pilih Status Pernikahan</option>
                                <option value="Belum Menikah" {{ old('status_nikah') == 'Belum Menikah' ? 'selected' : '' }}>
                                    Belum Menikah
                                </option>
                                <option value="Menikah" {{ old('status_nikah') == 'Menikah' ? 'selected' : '' }}>
                                    Menikah
                                </option>
                                <option value="Cerai Hidup" {{ old('status_nikah') == 'Cerai Hidup' ? 'selected' : '' }}>
                                    Cerai Hidup
                                </option>
                                <option value="Cerai Mati" {{ old('status_nikah') == 'Cerai Mati' ? 'selected' : '' }}>
                                    Cerai Mati
                                </option>
                            </select>
                            @error('status_nikah')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status Kepegawaian --}}
                        <div class="form-group">
                            <label for="status_kepeg" class="form-label">
                                Status Kepegawaian
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-user-tie input-icon"></i>
                                <input type="text"
                                    class="form-control @error('status_kepeg') is-invalid @enderror"
                                    id="status_kepeg"
                                    name="status_kepeg"
                                    value="{{ old('status_kepeg') }}"
                                    placeholder="Contoh: PNS, PPPK, Honorer">
                            </div>
                            @error('status_kepeg')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Unit Kerja --}}
                        <div class="form-group">
                            <label for="id_unitkerja" class="form-label">
                                Unit Kerja
                            </label>
                            <select class="form-select @error('id_unitkerja') is-invalid @enderror"
                                id="id_unitkerja"
                                name="id_unitkerja">
                                <option value="">Pilih Unit Kerja</option>
                                @foreach($unitKerja as $uk)
                                <option value="{{ $uk->id_unitkerja }}" {{ old('id_unitkerja') == $uk->id_unitkerja ? 'selected' : '' }}>
                                    {{ $uk->nama_unitkerja }}
                                </option>
                                @endforeach
                            </select>
                            @error('id_unitkerja')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div class="form-group">
                            <label for="alamat" class="form-label">
                                Alamat Lengkap
                            </label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                id="alamat"
                                name="alamat"
                                rows="5"
                                placeholder="Masukkan alamat lengkap termasuk RT/RW, Kelurahan, Kecamatan, Kota">{{ old('alamat') }}</textarea>
                            @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="form-actions">
                <a href="{{ route('marbot.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary" id="btnSubmit">
                    <i class="fas fa-save"></i>
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formMarbot');
        const btnSubmit = document.getElementById('btnSubmit');
        const tglLahir = document.getElementById('tgl_lahir');
        const ageInfo = document.getElementById('ageInfo');
        const ageText = document.getElementById('ageText');

        // Calculate and display age
        function calculateAge(birthDate) {
            const today = new Date();
            const birth = new Date(birthDate);
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }

            return age;
        }

        tglLahir.addEventListener('change', function() {
            if (this.value) {
                const age = calculateAge(this.value);
                ageText.textContent = `Umur: ${age} tahun`;
                ageInfo.style.display = 'flex';

                if (age < 17) {
                    if (!confirm('Umur kurang dari 17 tahun. Apakah Anda yakin data yang dimasukkan sudah benar?')) {
                        this.value = '';
                        ageInfo.style.display = 'none';
                    }
                }
            } else {
                ageInfo.style.display = 'none';
            }
        });

        // Form validation
        form.addEventListener('submit', function(e) {
            const idUser = document.getElementById('id_user').value;

            if (!idUser) {
                e.preventDefault();

                // Show custom alert
                const userSelect = document.getElementById('id_user');
                userSelect.classList.add('is-invalid');
                userSelect.focus();

                // Remove invalid class on change
                userSelect.addEventListener('change', function() {
                    if (this.value) {
                        this.classList.remove('is-invalid');
                    }
                }, {
                    once: true
                });

                return false;
            }

            // Show loading state
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        });

        // Enhanced select interaction
        document.querySelectorAll('.form-select').forEach(select => {
            select.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            select.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    });
</script>
@endpush