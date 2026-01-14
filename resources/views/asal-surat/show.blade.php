@extends('layouts.app')

@section('title', 'Detail Asal Surat - E-MAA V.3.0')

@section('page-title', 'Detail Asal Surat')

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
        background: #fafafa;
        display: flex;
        justify-content: space-between;
        align-items: center;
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

    .detail-row {
        display: flex;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        width: 200px;
        font-weight: 600;
        color: #666;
        flex-shrink: 0;
    }

    .detail-value {
        flex: 1;
        color: #333;
    }

    .badge-modern {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }

    .btn-group-custom {
        display: flex;
        gap: 10px;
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
        padding: 15px;
    }

    .table-modern tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .table-modern tbody tr:hover {
        background: #f8f9fa;
    }

    .pagination {
        padding: 20px 0;
        justify-content: center;
    }
</style>

<div class="page-header">
    <div class="page-title-section">
        <h2>
            <i class="fas fa-info-circle"></i>
            Detail Asal Surat
        </h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('asal-surat.index') }}">Asal Surat</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Informasi Asal Surat -->
<div class="detail-card">
    <div class="card-header-custom">
        <h5><i class="fas fa-building me-2"></i> Informasi Asal Surat</h5>
        <div class="btn-group-custom">
            <a href="{{ route('asal-surat.edit', $asalSurat) }}" class="btn-custom btn-warning">
                <i class="fas fa-edit"></i>
                Edit
            </a>
            <a href="{{ route('asal-surat.index') }}" class="btn-custom btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="card-body-custom">
        <div class="detail-row">
            <div class="detail-label">ID Asal Surat</div>
            <div class="detail-value">
                <strong>#{{ $asalSurat->id_asalsurat }}</strong>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Kode Asal Surat</div>
            <div class="detail-value">
                <span class="badge-modern" style="background: #e9ecef; color: #495057;">
                    {{ $asalSurat->kode_asalsurat }}
                </span>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Nama Asal Surat</div>
            <div class="detail-value">
                <strong>{{ $asalSurat->nama_asalsurat }}</strong>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Deskripsi</div>
            <div class="detail-value">
                {{ $asalSurat->deskripsi ?? '-' }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Jumlah Surat</div>
            <div class="detail-value">
                <span class="badge-modern" style="background: #0053C5; color: white;">
                    {{ $asalSurat->transaksi_surat_count }} surat
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Surat -->
@if($asalSurat->transaksi_surat_count > 0)
<div class="detail-card">
    <div class="card-header-custom">
        <h5><i class="fas fa-list me-2"></i> Daftar Surat dari {{ $asalSurat->nama_asalsurat }}</h5>
    </div>
    <div class="card-body-custom" style="padding: 0;">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Surat</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($surats as $index => $surat)
                    <tr>
                        <td>{{ $surats->firstItem() + $index }}</td>
                        <td><strong>{{ $surat->no_transaksisurat }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->format('d M Y') }}</td>
                        <td>{{ Str::limit($surat->perihal, 50) }}</td>
                        <td>
                            <span class="badge-modern" style="background: #e9ecef; color: #495057; font-size: 0.75rem;">
                                {{ $surat->kategori->nama_kategori ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            @if($surat->status == '1')
                            <span class="badge-modern" style="background: #FECE00; color: #333; font-size: 0.75rem;">
                                Belum Disposisi
                            </span>
                            @elseif($surat->status == '2')
                            <span class="badge-modern" style="background: #0dcaf0; color: white; font-size: 0.75rem;">
                                Sedang Proses
                            </span>
                            @else
                            <span class="badge-modern" style="background: #00b060; color: white; font-size: 0.75rem;">
                                Selesai
                            </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('surat.show', $surat) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($surats->hasPages())
        <div class="pagination-wrapper">
            {{ $surats->links() }}
        </div>
        @endif
    </div>
</div>
@endif

@endsection