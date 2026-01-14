@extends('layouts.app')

@section('title', 'Dashboard - E-MAA V.3.0')

@section('content')
<style>
    .page-header {
        margin-bottom: 30px;
    }

    .page-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
    }

    .page-subtitle {
        color: #999;
        font-size: 0.95rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .stat-card.primary {
        border-left-color: #0053C5;
    }

    .stat-card.warning {
        border-left-color: #FECE00;
    }

    .stat-card.success {
        border-left-color: #00b060;
    }

    .stat-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stat-info h6 {
        color: #999;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .stat-info h3 {
        color: #333;
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .stat-icon.primary {
        background: linear-gradient(135deg, #0053C5 0%, #00b060 30%);
        color: white;
    }

    .stat-icon.warning {
        background: linear-gradient(135deg, #FECE00 0%, #FFA500 100%);
        color: white;
    }

    .stat-icon.success {
        background: linear-gradient(135deg, #00b060 0%, #28a745 100%);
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
        padding: 25px;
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

    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    .table-modern tbody tr:hover {
        background: #f8f9fa;
    }

    .badge-modern {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .btn-view-all {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: linear-gradient(135deg, #0053C5 0%, #00b060 100%);
        color: white;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-view-all:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 83, 197, 0.3);
        color: white;
    }
</style>

<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Selamat datang, {{ Auth::user()->nama_user }}</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card primary">
            <div class="stat-content">
                <div class="stat-info">
                    <h6>Total Surat</h6>
                    <h3>{{ $totalSurat }}</h3>
                </div>
                <div class="stat-icon primary">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card warning">
            <div class="stat-content">
                <div class="stat-info">
                    <h6>Belum Disposisi</h6>
                    <h3>{{ $suratBelumDisposisi }}</h3>
                </div>
                <div class="stat-icon warning">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card success">
            <div class="stat-content">
                <div class="stat-info">
                    <h6>Sudah Disposisi</h6>
                    <h3>{{ $suratSudahDisposisi }}</h3>
                </div>
                <div class="stat-icon success">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="content-card">
            <div class="card-header-custom">
                <h5><i class="fas fa-chart-bar me-2 text-primary"></i> Surat Per Kategori</h5>
            </div>
            <div class="card-body-custom">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratPerKategori as $item)
                        <tr>
                            <td>{{ $item->kategori->nama_kategori ?? 'N/A' }}</td>
                            <td class="text-end">
                                <span class="badge-modern" style="background: #0053C5; color: white;">
                                    {{ $item->total }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="content-card">
            <div class="card-header-custom">
                <h5><i class="fas fa-chart-pie me-2 text-success"></i> Surat Per Asal</h5>
            </div>
            <div class="card-body-custom">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Asal Surat</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratPerAsal as $item)
                        <tr>
                            <td>{{ $item->asalSurat->nama_asalsurat ?? 'N/A' }}</td>
                            <td class="text-end">
                                <span class="badge-modern" style="background: #00b060; color: white;">
                                    {{ $item->total }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Letters -->
<div class="content-card">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5><i class="fas fa-mail-bulk me-2 text-primary"></i> Surat Terbaru</h5>
        <a href="{{ route('surat.index') }}" class="btn-view-all">
            Lihat Semua <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="card-body-custom">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>No. Surat</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Dari</th>
                        <th>Kategori</th>
                        <th>Asal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suratTerbaru as $surat)
                    <tr>
                        <td>
                            <a href="{{ route('surat.show', $surat) }}" class="text-primary fw-semibold text-decoration-none">
                                {{ $surat->no_transaksisurat }}
                            </a>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->format('d M Y') }}</td>
                        <td>{{ Str::limit($surat->perihal, 40) }}</td>
                        <td>{{ Str::limit($surat->suratdari, 25) }}</td>
                        <td>
                            <span class="badge-modern" style="background: #e9ecef; color: #495057;">
                                {{ $surat->kategori->nama_kategori ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-modern" style="background: #cfe2ff; color: #084298;">
                                {{ $surat->asalSurat->nama_asalsurat ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            @if($surat->status == '1')
                            <span class="badge-modern" style="background: #FECE00; color: #333;">
                                Belum Disposisi
                            </span>
                            @elseif($surat->status == '2')
                            <span class="badge-modern" style="background: #0dcaf0; color: white;">
                                Sedang Proses
                            </span>
                            @else
                            <span class="badge-modern" style="background: #00b060; color: white;">
                                Selesai
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3 d-block" style="opacity: 0.3;"></i>
                            Tidak ada data surat
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection