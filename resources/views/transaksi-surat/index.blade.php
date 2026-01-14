@extends('layouts.app')

@section('title', 'Transaksi Surat - E-MAA V.3.0')

@section('page-title', 'Transaksi Persuratan')

@section('content')
<style>
    .page-header {
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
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

    .btn-primary-custom {
        background: linear-gradient(135deg, #0053C5 0%, #00b060 100%);
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 83, 197, 0.3);
        color: white;
    }

    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }

    .form-control,
    .form-select {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.3s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0053C5;
        box-shadow: 0 0 0 3px rgba(0, 83, 197, 0.1);
    }

    .btn-filter {
        background: linear-gradient(135deg, #0053C5 0%, #00b060 100%);
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 3px 10px rgba(0, 83, 197, 0.3);
        color: white;
    }

    .btn-reset {
        background: #6c757d;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-reset:hover {
        background: #5a6268;
        transform: translateY(-2px);
        color: white;
    }

    .content-card {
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
        padding: 0;
    }

    .table-modern {
        margin: 0;
    }

    .table-modern thead th {
        background: #f8f9fa;
        color: #666;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        padding: 15px 12px;
        white-space: nowrap;
    }

    .table-modern tbody td {
        padding: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    .table-modern tbody tr:hover {
        background: #f8f9fa;
    }

    /* Compact Table Styles */
    .surat-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .surat-number {
        font-weight: 700;
        color: #0053C5;
        font-size: 0.95rem;
    }

    .surat-date {
        font-size: 0.8rem;
        color: #666;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .surat-content {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .surat-perihal {
        font-weight: 600;
        color: #333;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .surat-from {
        font-size: 0.8rem;
        color: #666;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .label-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .badge-modern {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .action-buttons {
        display: flex;
        gap: 4px;
        justify-content: center;
        align-items: center;
    }

    .btn-action {
        width: 28px;
        height: 28px;
        border-radius: 5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
        cursor: pointer;
        font-size: 0.75rem;
        padding: 0;
    }

    .btn-action.info {
        background: #0dcaf0;
        color: white;
    }

    .btn-action.info:hover {
        background: #0bb5d6;
        transform: scale(1.1);
    }

    .btn-action.warning {
        background: #FECE00;
        color: #333;
    }

    .btn-action.warning:hover {
        background: #e5ba00;
        transform: scale(1.1);
    }

    .btn-action.danger {
        background: #dc3545;
        color: white;
    }

    .btn-action.danger:hover {
        background: #c82333;
        transform: scale(1.1);
    }

    .pagination {
        padding: 20px;
        justify-content: center;
    }

    .page-link {
        border: 1px solid #e0e0e0;
        color: #0053C5;
        padding: 8px 15px;
        border-radius: 6px;
        margin: 0 3px;
    }

    .page-link:hover {
        background: #0053C5;
        color: white;
        border-color: #0053C5;
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #0053C5 0%, #00b060 100%);
        border-color: #0053C5;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .table-modern {
            font-size: 0.85rem;
        }

        .table-modern thead th,
        .table-modern tbody td {
            padding: 8px 6px;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="page-header">
    <div class="page-title-section">
        <h2>
            <i class="fas fa-envelope-open-text"></i>
            Data Transaksi Surat
        </h2>
    </div>
    <div>
        <a href="{{ route('surat.create') }}" class="btn-primary-custom">
            <i class="fas fa-plus"></i> Tambah Surat
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="filter-card">
    <form method="GET" action="{{ route('surat.index') }}">
        <input type="hidden" name="sort" value="{{ request('sort') }}">
        <input type="hidden" name="order" value="{{ request('order') }}">

        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold mb-2">
                    <i class="fas fa-search me-2"></i>Pencarian
                </label>
                <input
                    type="text"
                    class="form-control"
                    name="search"
                    placeholder="🔍 Cari no surat, perihal, atau pengirim..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold mb-2">
                    <i class="fas fa-calendar-alt me-2"></i>Filter Tahun
                </label>
                <select class="form-select" name="tahun">
                    <option value="">Semua Tahun</option>
                    @php
                    $currentYear = date('Y');
                    $years = range($currentYear, $currentYear - 5); // 5 tahun terakhir
                    @endphp
                    @foreach($years as $year)
                    <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                        {{ $year }}
                        @if($year == $currentYear) (Tahun Ini) @endif
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold mb-2">
                    <i class="fas fa-sort-amount-down me-2"></i>Urutkan
                </label>
                <select class="form-select" name="sort_by" id="sortBySelect">
                    <option value="">Default</option>
                    <option value="nomor_urut_desc" {{ request('sort_by') == 'nomor_urut_desc' ? 'selected' : '' }}>
                        Terbaru
                    </option>
                    <option value="nomor_urut_asc" {{ request('sort_by') == 'nomor_urut_asc' ? 'selected' : '' }}>
                        Terlama
                    </option>
                    <option value="no_surat" {{ request('sort_by') == 'no_surat' ? 'selected' : '' }}>
                        No. Surat
                    </option>
                    <option value="perihal" {{ request('sort_by') == 'perihal' ? 'selected' : '' }}>
                        Perihal
                    </option>
                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-filter w-100 mb-1">
                    <i class="fas fa-filter"></i> Terapkan Filter
                </button>
                <a href="{{ route('surat.index') }}" class="btn btn-reset w-100" style="font-size: 0.9rem; padding: 8px;">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Summary Info -->
<div class="alert" style="background: linear-gradient(135deg, #e7f3ff 0%, #f0f8ff 100%); border-left: 4px solid #0053C5; border-radius: 8px; padding: 15px 20px; margin-bottom: 20px;">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <i class="fas fa-info-circle" style="color: #0053C5; font-size: 1.5rem;"></i>
            <div>
                <strong style="color: #0053C5;">
                    Menampilkan {{ $transaksiSurat->total() }} surat
                </strong>
                @if(request('tahun'))
                <span class="text-muted"> dari tahun <strong>{{ request('tahun') }}</strong></span>
                @endif
                @if(request('search'))
                <span class="text-muted"> dengan pencarian "<strong>{{ request('search') }}</strong>"</span>
                @endif
            </div>
        </div>

        @if(request('tahun') || request('search'))
        <a href="{{ route('surat.index') }}" class="btn btn-sm" style="background: #0053C5; color: white; border-radius: 6px;">
            <i class="fas fa-times me-1"></i> Hapus Filter
        </a>
        @endif
    </div>
</div>

<!-- Table Card -->
<div class="content-card">
    <div class="card-header-custom">
        <h5>
            <i class="fas fa-list me-2"></i>
            Daftar Surat
            <span class="badge-modern ms-2" style="background: #e9ecef; color: #495057;">
                {{ $transaksiSurat->total() }} surat
            </span>
        </h5>
    </div>
    <div class="card-body-custom">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 60px;">No.</th>
                        <th style="width: 180px;">No. Surat & Tanggal</th>
                        <th>Perihal & Dari</th>
                        <th style="width: 180px;">Label</th>
                        <th style="width: 120px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiSurat as $index => $surat)
                    <tr>
                        <td style="text-align: center;">
                            <strong class="text-primary" style="font-size: 1rem;">
                                {{ $surat->nomor_urut }}
                            </strong>
                        </td>
                        <td>
                            <div class="surat-info">
                                <div class="surat-number">{{ $surat->no_transaksisurat }}</div>
                                <div class="surat-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->format('d M Y') }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="surat-content">
                                <div class="surat-perihal">{{ Str::limit($surat->perihal, 60) }}</div>
                                <div class="surat-from">
                                    <i class="fas fa-user"></i>
                                    {{ Str::limit($surat->suratdari, 40) }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="label-tags">
                                <span class="badge-modern" style="background: #e9ecef; color: #495057;">
                                    <i class="fas fa-tag"></i>
                                    {{ $surat->kategori->nama_kategori ?? 'N/A' }}
                                </span>
                                <span class="badge-modern" style="background: #cfe2ff; color: #084298;">
                                    <i class="fas fa-building"></i>
                                    {{ $surat->asalSurat->nama_asalsurat ?? 'N/A' }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('surat.show', $surat) }}"
                                    class="btn-action info"
                                    title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('surat.edit', $surat) }}"
                                    class="btn-action warning"
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('surat.destroy', $surat) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus surat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn-action danger"
                                        title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-4x mb-3 d-block" style="opacity: 0.3;"></i>
                            <p class="mb-0">Tidak ada data surat</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($transaksiSurat->hasPages())
        <div class="pagination-wrapper">
            {{ $transaksiSurat->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
</div>

@endsection