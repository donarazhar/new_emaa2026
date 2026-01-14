@extends('layouts.app')

@section('title', 'Asal Surat - E-MAA V.3.0')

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

    .page-title-section h1 {
        font-size: 1.8rem;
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
        padding: 15px 20px;
        white-space: nowrap;
    }

    .table-modern tbody td {
        padding: 15px 20px;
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
        white-space: nowrap;
    }

    .action-buttons {
        display: flex;
        gap: 5px;
    }

    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.3s;
        cursor: pointer;
    }

    .btn-action.info {
        background: #0dcaf0;
        color: white;
    }

    .btn-action.info:hover {
        background: #0bb5d6;
        transform: translateY(-2px);
    }

    .btn-action.warning {
        background: #FECE00;
        color: #333;
    }

    .btn-action.warning:hover {
        background: #e5ba00;
        transform: translateY(-2px);
    }

    .btn-action.danger {
        background: #dc3545;
        color: white;
    }

    .btn-action.danger:hover {
        background: #c82333;
        transform: translateY(-2px);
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
</style>

<div class="page-header">
    <div class="page-title-section">
        <h1>
            <i class="fas fa-building"></i>
            Asal Surat
        </h1>
    </div>
    <div>
        <a href="{{ route('asal-surat.create') }}" class="btn-primary-custom">
            <i class="fas fa-plus"></i> Tambah Asal Surat
        </a>
    </div>
</div>

<!-- Table Card -->
<div class="content-card">
    <div class="card-header-custom">
        <h5>
            <i class="fas fa-list me-2"></i>
            Daftar Asal Surat
            <span class="badge-modern ms-2" style="background: #e9ecef; color: #495057;">
                {{ $asalSurats->total() }} asal surat
            </span>
        </h5>
    </div>
    <div class="card-body-custom">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th style="width: 120px;">Kode</th>
                        <th>Nama Asal Surat</th>
                        <th>Deskripsi</th>
                        <th style="width: 150px;">Jumlah Surat</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asalSurats as $index => $asal)
                    <tr>
                        <td>{{ $asalSurats->firstItem() + $index }}</td>
                        <td>
                            <span class="badge-modern" style="background: #e9ecef; color: #495057;">
                                {{ $asal->kode_asalsurat }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $asal->nama_asalsurat }}</strong>
                        </td>
                        <td>{{ $asal->deskripsi ?? '-' }}</td>
                        <td>
                            <span class="badge-modern" style="background: #0053C5; color: white;">
                                {{ $asal->transaksi_surat_count }} surat
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('asal-surat.show', $asal) }}"
                                    class="btn-action info"
                                    title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('asal-surat.edit', $asal) }}"
                                    class="btn-action warning"
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('asal-surat.destroy', $asal) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus asal surat ini?')">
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
                            <p class="mb-0">Tidak ada data asal surat</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($asalSurats->hasPages())
        <div class="pagination-wrapper">
            {{ $asalSurats->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
</div>
@endsection