@extends('layouts.app')

@section('title', 'Detail Surat - E-MAA V.3.0')

@section('page-title', 'Detail Surat')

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

    /* ===== DETAIL HEADER ===== */
    .detail-header {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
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

    .detail-header-left {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        flex: 1;
    }

    .detail-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .detail-info h1 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 4px 0;
    }

    .detail-info .surat-number {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-600);
        margin-bottom: 8px;
    }

    .detail-meta {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8125rem;
        color: var(--gray-500);
    }

    .meta-item i {
        font-size: 0.75rem;
    }

    .detail-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    /* ===== BUTTONS ===== */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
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
    }

    .btn-warning:hover {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        transform: translateY(-1px);
        color: white;
    }

    .btn-danger {
        background: linear-gradient(135deg, #f87171, #ef4444);
        color: white;
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        transform: translateY(-1px);
        color: white;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
        transform: translateY(-1px);
        color: white;
    }

    /* ===== DETAIL CARD ===== */
    .detail-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        overflow: hidden;
        margin-bottom: 24px;
        animation: slideUp 0.3s ease-out;
    }

    .detail-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--gray-100);
        background: var(--gray-50);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-card-header i {
        color: var(--primary-600);
    }

    .detail-card-header h2 {
        font-size: 0.9375rem;
        font-weight: 700;
        color: var(--gray-800);
        margin: 0;
    }

    .detail-card-body {
        padding: 20px;
    }

    /* ===== DETAIL GRID ===== */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--gray-500);
    }

    .detail-value {
        font-size: 0.9375rem;
        font-weight: 500;
        color: var(--gray-800);
        line-height: 1.5;
    }

    .detail-value.highlight {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--primary-600);
    }

    /* ===== BADGES ===== */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: var(--radius-sm);
        font-size: 0.8125rem;
        font-weight: 600;
    }

    .badge-kategori {
        background: var(--gray-100);
        color: var(--gray-700);
    }

    .badge-asal {
        background: var(--primary-50);
        color: var(--primary-700);
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-process {
        background: #e0f2fe;
        color: #0369a1;
    }

    .badge-done {
        background: #dcfce7;
        color: #166534;
    }

    /* ===== NOMOR URUT BADGE ===== */
    .nomor-urut-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
        color: white;
        border-radius: var(--radius-md);
        font-size: 1rem;
        font-weight: 700;
    }

    .nomor-urut-badge i {
        font-size: 0.875rem;
    }

    /* ===== STATUS TIMELINE ===== */
    .status-timeline {
        display: flex;
        align-items: center;
        gap: 0;
        margin-top: 16px;
        padding: 16px;
        background: var(--gray-50);
        border-radius: var(--radius-md);
    }

    .timeline-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        flex: 1;
        position: relative;
    }

    .timeline-step:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 18px;
        left: calc(50% + 24px);
        width: calc(100% - 48px);
        height: 3px;
        background: var(--gray-200);
    }

    .timeline-step.active:not(:last-child)::after {
        background: var(--success-500);
    }

    .timeline-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--gray-200);
        color: var(--gray-500);
        font-size: 0.875rem;
        position: relative;
        z-index: 1;
        transition: var(--transition);
    }

    .timeline-step.active .timeline-circle {
        background: var(--success-500);
        color: white;
        box-shadow: 0 2px 8px rgba(34, 197, 94, 0.4);
    }

    .timeline-step.current .timeline-circle {
        background: var(--primary-500);
        color: white;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.4);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    .timeline-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--gray-500);
        text-align: center;
    }

    .timeline-step.active .timeline-label {
        color: var(--success-500);
    }

    .timeline-step.current .timeline-label {
        color: var(--primary-600);
    }

    /* ===== DISPOSISI CARD ===== */
    .disposisi-card {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border: 1px solid #fcd34d;
        border-radius: var(--radius-md);
        padding: 16px;
    }

    .disposisi-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: #92400e;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .disposisi-text {
        background: white;
        padding: 12px 16px;
        border-radius: var(--radius);
        border: 1px solid #fde68a;
        font-size: 0.9375rem;
        color: var(--gray-700);
        line-height: 1.6;
        font-style: italic;
    }

    /* ===== UPDATE FORM ===== */
    .update-form-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .update-form-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--gray-100);
        background: linear-gradient(135deg, var(--primary-50) 0%, #e0f2fe 100%);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .update-form-header i {
        color: var(--primary-600);
    }

    .update-form-header h2 {
        font-size: 0.9375rem;
        font-weight: 700;
        color: var(--gray-800);
        margin: 0;
    }

    .update-form-body {
        padding: 20px;
    }

    .info-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        background: var(--primary-50);
        border-radius: var(--radius);
        border-left: 4px solid var(--primary-500);
        margin-bottom: 20px;
    }

    .info-alert i {
        color: var(--primary-600);
        margin-top: 2px;
    }

    .info-alert-content {
        flex: 1;
    }

    .info-alert-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-700);
        margin-bottom: 4px;
    }

    .info-alert-text {
        font-size: 0.8125rem;
        color: var(--gray-600);
        line-height: 1.5;
    }

    .form-group {
        margin-bottom: 16px;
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

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--primary-500);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .form-hint {
        font-size: 0.75rem;
        color: var(--gray-500);
        margin-top: 6px;
    }

    .invalid-feedback {
        display: block;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--danger-500);
        margin-top: 6px;
    }

    /* ===== SUCCESS CARD ===== */
    .success-card {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        border: 1px solid #86efac;
        border-radius: var(--radius-lg);
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .success-icon {
        width: 56px;
        height: 56px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #16a34a;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
    }

    .success-content h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #166534;
        margin: 0 0 4px 0;
    }

    .success-content p {
        font-size: 0.875rem;
        color: #15803d;
        margin: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .detail-header {
            flex-direction: column;
        }

        .detail-header-actions {
            width: 100%;
            justify-content: flex-end;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .status-timeline {
            flex-direction: column;
            gap: 16px;
        }

        .timeline-step:not(:last-child)::after {
            display: none;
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
    <span class="breadcrumb-current">Detail #{{ $surat->nomor_urut }}</span>
</div>

{{-- Detail Header --}}
<div class="detail-header">
    <div class="detail-header-left">
        <div class="detail-icon">
            <i class="fas fa-envelope-open-text"></i>
        </div>
        <div class="detail-info">
            <h1>Detail Surat</h1>
            <div class="surat-number">{{ $surat->no_transaksisurat }}</div>
            <div class="detail-meta">
                <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    {{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->format('d M Y') }}
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    {{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->diffForHumans() }}
                </div>
                <div class="meta-item">
                    @if($surat->status == '1')
                    <span class="badge badge-pending">
                        <i class="fas fa-clock"></i> Belum Disposisi
                    </span>
                    @elseif($surat->status == '2')
                    <span class="badge badge-process">
                        <i class="fas fa-spinner"></i> Sedang Proses
                    </span>
                    @else
                    <span class="badge badge-done">
                        <i class="fas fa-check-circle"></i> Selesai
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="detail-header-actions">
        <a href="{{ route('surat.edit', $surat) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i>
            Edit
        </a>
        <form action="{{ route('surat.destroy', $surat) }}" method="POST" style="display: inline;"
            onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i>
                Hapus
            </button>
        </form>
        <a href="{{ route('surat.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>
</div>

{{-- Detail Card: Informasi Surat --}}
<div class="detail-card">
    <div class="detail-card-header">
        <i class="fas fa-info-circle"></i>
        <h2>Informasi Surat</h2>
    </div>
    <div class="detail-card-body">
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Nomor Urut</span>
                <span class="detail-value">
                    <span class="nomor-urut-badge">
                        <i class="fas fa-hashtag"></i>
                        {{ $surat->nomor_urut }}
                    </span>
                    <span style="margin-left: 8px; font-size: 0.8125rem; color: var(--gray-500);">
                        Tahun {{ $surat->tahun }}
                    </span>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">No. Surat</span>
                <span class="detail-value highlight">{{ $surat->no_transaksisurat }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Masuk</span>
                <span class="detail-value">
                    <i class="fas fa-calendar-alt" style="color: var(--primary-500); margin-right: 6px;"></i>
                    {{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->format('d F Y') }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Dari / Pengirim</span>
                <span class="detail-value">
                    <i class="fas fa-user" style="color: var(--primary-500); margin-right: 6px;"></i>
                    {{ $surat->suratdari }}
                </span>
            </div>

            <div class="detail-item full-width">
                <span class="detail-label">Perihal</span>
                <span class="detail-value" style="font-size: 1rem; font-weight: 600;">{{ $surat->perihal }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Kategori</span>
                <span class="detail-value">
                    <span class="badge badge-kategori">
                        <i class="fas fa-tag"></i>
                        {{ $surat->kategori->nama_kategori ?? 'N/A' }}
                    </span>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Asal Surat</span>
                <span class="detail-value">
                    <span class="badge badge-asal">
                        <i class="fas fa-building"></i>
                        {{ $surat->asalSurat->nama_asalsurat ?? 'N/A' }}
                    </span>
                    @if($surat->asalSurat && $surat->asalSurat->kode_asalsurat)
                    <span style="margin-left: 8px; font-size: 0.8125rem; color: var(--gray-500);">
                        ({{ $surat->asalSurat->kode_asalsurat }})
                    </span>
                    @endif
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Detail Card: Status & Disposisi --}}
<div class="detail-card">
    <div class="detail-card-header">
        <i class="fas fa-tasks"></i>
        <h2>Status & Disposisi</h2>
    </div>
    <div class="detail-card-body">
        <div class="detail-grid">
            <div class="detail-item full-width">
                <span class="detail-label">Status Surat</span>
                <span class="detail-value">
                    @if($surat->status == '1')
                    <span class="badge badge-pending" style="font-size: 0.9375rem; padding: 8px 16px;">
                        <i class="fas fa-clock"></i> Belum Disposisi
                    </span>
                    @elseif($surat->status == '2')
                    <span class="badge badge-process" style="font-size: 0.9375rem; padding: 8px 16px;">
                        <i class="fas fa-spinner"></i> Sedang Proses
                    </span>
                    @else
                    <span class="badge badge-done" style="font-size: 0.9375rem; padding: 8px 16px;">
                        <i class="fas fa-check-circle"></i> Selesai
                    </span>
                    @endif
                </span>

                {{-- Status Timeline --}}
                <div class="status-timeline">
                    <div class="timeline-step {{ $surat->status >= '1' ? 'active' : '' }} {{ $surat->status == '1' ? 'current' : '' }}">
                        <div class="timeline-circle">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <span class="timeline-label">Masuk</span>
                    </div>
                    <div class="timeline-step {{ $surat->status >= '2' ? 'active' : '' }} {{ $surat->status == '2' ? 'current' : '' }}">
                        <div class="timeline-circle">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <span class="timeline-label">Proses</span>
                    </div>
                    <div class="timeline-step {{ $surat->status == '3' ? 'active' : '' }} {{ $surat->status == '3' ? 'current' : '' }}">
                        <div class="timeline-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="timeline-label">Selesai</span>
                    </div>
                </div>
            </div>

            @if($surat->disposisi)
            <div class="detail-item full-width">
                <span class="detail-label">Catatan Disposisi</span>
                <div class="disposisi-card">
                    <div class="disposisi-header">
                        <i class="fas fa-sticky-note"></i>
                        Catatan Disposisi
                    </div>
                    <div class="disposisi-text">
                        "{{ $surat->disposisi }}"
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Update Disposisi Form --}}
@if($surat->status != '3')
<div class="update-form-card">
    <div class="update-form-header">
        <i class="fas fa-pen-square"></i>
        <h2>Update Disposisi & Status</h2>
    </div>
    <div class="update-form-body">
        <div class="info-alert">
            <i class="fas fa-info-circle"></i>
            <div class="info-alert-content">
                <div class="info-alert-title">Informasi</div>
                <div class="info-alert-text">
                    Gunakan form di bawah untuk menambahkan atau mengupdate catatan disposisi dan mengubah status surat.
                    Status dapat diubah dari <strong>"Belum Disposisi"</strong> ke <strong>"Sedang Proses"</strong> atau <strong>"Selesai"</strong>.
                </div>
            </div>
        </div>

        <form action="{{ route('surat.disposisi', $surat) }}" method="POST" id="disposisiForm">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">
                    Catatan Disposisi
                    <span class="required">*</span>
                </label>
                <textarea name="disposisi"
                    class="form-control @error('disposisi') is-invalid @enderror"
                    rows="3"
                    placeholder="Masukkan catatan disposisi..."
                    required>{{ old('disposisi', $surat->disposisi) }}</textarea>
                @error('disposisi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-hint">Catatan ini akan tersimpan sebagai disposisi surat</div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    Status Surat
                    <span class="required">*</span>
                </label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="">Pilih Status</option>
                    <option value="2" {{ old('status', $surat->status) == '2' ? 'selected' : '' }}>
                        Sedang Proses
                    </option>
                    <option value="3" {{ old('status', $surat->status) == '3' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
                @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-hint">Ubah status sesuai progress penanganan surat</div>
            </div>

            <button type="submit" class="btn btn-primary" id="btnDisposisi">
                <i class="fas fa-save"></i>
                Update Disposisi
            </button>
        </form>
    </div>
</div>
@else
{{-- Success Card when completed --}}
<div class="success-card">
    <div class="success-icon">
        <i class="fas fa-check-circle"></i>
    </div>
    <div class="success-content">
        <h3>Surat Telah Selesai Diproses</h3>
        <p>Surat ini sudah selesai diproses dan tidak dapat diubah lagi statusnya.</p>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('disposisiForm');
        const btnDisposisi = document.getElementById('btnDisposisi');

        if (form) {
            form.addEventListener('submit', function(e) {
                const disposisi = form.querySelector('textarea[name="disposisi"]').value;
                const status = form.querySelector('select[name="status"]').value;

                if (!disposisi.trim() || !status) {
                    e.preventDefault();
                    alert('Mohon lengkapi catatan disposisi dan pilih status');
                    return false;
                }

                // Confirm before submit
                if (!confirm('Apakah Anda yakin ingin mengupdate disposisi dan status surat ini?')) {
                    e.preventDefault();
                    return false;
                }

                // Show loading state
                btnDisposisi.disabled = true;
                btnDisposisi.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            });
        }
    });
</script>
@endpush