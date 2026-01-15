@extends('layouts.app')

@section('title', 'Data Karyawan')
@section('page-title', 'Data Karyawan')

@section('content')
<div class="employee-index">
    {{-- Stats Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $marbout->total() }}</span>
                <span class="stat-label">Total Karyawan</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $totalAktif ?? 0 }}</span>
                <span class="stat-label">Karyawan Aktif</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-mars"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $totalLaki ?? 0 }}</span>
                <span class="stat-label">Laki-laki</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pink">
                <i class="fas fa-venus"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $totalPerempuan ?? 0 }}</span>
                <span class="stat-label">Perempuan</span>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="content-card">
        {{-- Header --}}
        <div class="content-header">
            <div class="header-title">
                <h2>Daftar Karyawan</h2>
                <p>Kelola semua data karyawan YPI Al-Azhar</p>
            </div>
            <a href="{{ route('marbot.create') }}" class="btn-add">
                <i class="fas fa-plus"></i>
                <span>Tambah Karyawan</span>
            </a>
        </div>

        {{-- Filters --}}
        <div class="filters-section">
            <form method="GET" action="{{ route('marbot.index') }}" id="filterForm">
                <div class="filters-grid">
                    {{-- Search Input --}}
                    <div class="filter-group search-group">
                        <div class="search-input-wrapper">
                            <i class="fas fa-search"></i>
                            <input
                                type="text"
                                name="search"
                                class="search-input"
                                placeholder="Cari NIP atau nama karyawan..."
                                value="{{ request('search') }}">
                            @if(request('search'))
                            <button type="button" class="clear-search" onclick="clearSearch()">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif
                        </div>
                    </div>

                    {{-- Gender Filter --}}
                    <div class="filter-group">
                        <select name="jenkel" class="filter-select" onchange="this.form.submit()">
                            <option value="">Semua Gender</option>
                            <option value="Laki-laki" {{ request('jenkel') == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="Perempuan" {{ request('jenkel') == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    {{-- Unit Kerja Filter --}}
                    <div class="filter-group">
                        <select name="id_unitkerja" class="filter-select" onchange="this.form.submit()">
                            <option value="">Semua Unit Kerja</option>
                            @foreach($unitKerja as $unit)
                            <option value="{{ $unit->id_unitkerja }}" {{ request('id_unitkerja') == $unit->id_unitkerja ? 'selected' : '' }}>
                                {{ $unit->nama_unitkerja }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Search Button --}}
                    <div class="filter-group">
                        <button type="submit" class="btn-search">
                            <i class="fas fa-search"></i>
                            <span>Cari</span>
                        </button>
                    </div>
                </div>

                {{-- Active Filters --}}
                @if(request('search') || request('jenkel') || request('id_unitkerja'))
                <div class="active-filters">
                    <span class="filter-label">Filter aktif:</span>
                    @if(request('search'))
                    <span class="filter-tag">
                        <i class="fas fa-search"></i>
                        "{{ request('search') }}"
                        <button type="button" onclick="removeFilter('search')">
                            <i class="fas fa-times"></i>
                        </button>
                    </span>
                    @endif
                    @if(request('jenkel'))
                    <span class="filter-tag">
                        <i class="fas fa-venus-mars"></i>
                        {{ request('jenkel') }}
                        <button type="button" onclick="removeFilter('jenkel')">
                            <i class="fas fa-times"></i>
                        </button>
                    </span>
                    @endif
                    @if(request('id_unitkerja'))
                    <span class="filter-tag">
                        <i class="fas fa-building"></i>
                        {{ $unitKerja->firstWhere('id_unitkerja', request('id_unitkerja'))->nama_unitkerja ?? '' }}
                        <button type="button" onclick="removeFilter('id_unitkerja')">
                            <i class="fas fa-times"></i>
                        </button>
                    </span>
                    @endif
                    <a href="{{ route('marbot.index') }}" class="clear-all-filters">
                        <i class="fas fa-times-circle"></i>
                        Hapus Semua
                    </a>
                </div>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="table-container">
            @if($marbout->count() > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="th-checkbox">
                            <input type="checkbox" id="selectAll" class="checkbox-input">
                        </th>
                        <th>Karyawan</th>
                        <th>NIP</th>
                        <th>Unit Kerja</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th class="th-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($marbout as $item)
                    <tr>
                        <td class="td-checkbox">
                            <input type="checkbox" class="checkbox-input row-checkbox" value="{{ $item->id_marbout }}">
                        </td>
                        <td>
                            <div class="employee-cell">
                                <div class="employee-avatar">
                                    @if($item->user && $item->user->foto_user)
                                    <img src="{{ $item->user->fotoUrl }}" alt="{{ $item->nama_lengkap }}">
                                    @else
                                    <span>{{ strtoupper(substr($item->nama_lengkap, 0, 2)) }}</span>
                                    @endif
                                </div>
                                <div class="employee-info">
                                    <span class="employee-name">{{ $item->nama_lengkap }}</span>
                                    <span class="employee-gender">
                                        @if($item->jenkel == 'Laki-laki')
                                        <i class="fas fa-mars"></i> Laki-laki
                                        @elseif($item->jenkel == 'Perempuan')
                                        <i class="fas fa-venus"></i> Perempuan
                                        @else
                                        -
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="nip-badge">{{ $item->nip ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="unit-text">{{ $item->unitKerja->nama_unitkerja ?? '-' }}</span>
                        </td>
                        <td>
                            @if($item->jabatanAktif)
                            <span class="position-text">{{ $item->jabatanAktif->kategoriJabatan->namajabatan ?? '-' }}</span>
                            @else
                            <span class="no-position">Belum ada jabatan</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status_kepeg)
                            <span class="status-badge active">{{ $item->status_kepeg }}</span>
                            @else
                            <span class="status-badge inactive">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="td-actions">
                            <div class="action-buttons">
                                <a href="{{ route('marbot.show', $item->id_marbout) }}"
                                    class="btn-action view"
                                    title="Lihat Detail"
                                    data-tooltip="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('marbot.edit', $item->id_marbout) }}"
                                    class="btn-action edit"
                                    title="Edit Data"
                                    data-tooltip="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <button type="button"
                                    class="btn-action delete"
                                    onclick="confirmDelete({{ $item->id_marbout }}, '{{ $item->nama_lengkap }}')"
                                    title="Hapus Data"
                                    data-tooltip="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                            <form id="delete-form-{{ $item->id_marbout }}"
                                action="{{ route('marbot.destroy', $item->id_marbout) }}"
                                method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            {{-- Empty State --}}
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-users-slash"></i>
                </div>
                <h3>Tidak Ada Data</h3>
                <p>
                    @if(request('search') || request('jenkel') || request('id_unitkerja'))
                    Tidak ditemukan karyawan dengan filter yang dipilih
                    @else
                    Belum ada data karyawan yang terdaftar
                    @endif
                </p>
                @if(request('search') || request('jenkel') || request('id_unitkerja'))
                <a href="{{ route('marbot.index') }}" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    Hapus Filter
                </a>
                @else
                <a href="{{ route('marbot.create') }}" class="btn-primary">
                    <i class="fas fa-plus"></i>
                    Tambah Karyawan Pertama
                </a>
                @endif
            </div>
            @endif
        </div>

        {{-- Pagination --}}
        @if($marbout->count() > 0)
        <div class="pagination-section">
            <div class="pagination-info">
                Menampilkan <strong>{{ $marbout->firstItem() }}</strong> - <strong>{{ $marbout->lastItem() }}</strong> dari <strong>{{ $marbout->total() }}</strong> karyawan
            </div>
            <div class="pagination-controls">
                @if($marbout->hasPages())
                <nav class="pagination-nav">
                    {{-- Previous --}}
                    @if($marbout->onFirstPage())
                    <span class="page-btn disabled">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                    @else
                    <a href="{{ $marbout->appends(request()->query())->previousPageUrl() }}" class="page-btn">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach($marbout->appends(request()->query())->getUrlRange(1, $marbout->lastPage()) as $page => $url)
                    @if($page == $marbout->currentPage())
                    <span class="page-btn active">{{ $page }}</span>
                    @elseif($page == 1 || $page == $marbout->lastPage() || abs($page - $marbout->currentPage()) <= 2)
                        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @elseif(abs($page - $marbout->currentPage()) == 3)
                        <span class="page-dots">...</span>
                        @endif
                        @endforeach

                        {{-- Next --}}
                        @if($marbout->hasMorePages())
                        <a href="{{ $marbout->appends(request()->query())->nextPageUrl() }}" class="page-btn">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        @else
                        <span class="page-btn disabled">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                        @endif
                </nav>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ===== VARIABLES ===== */
    .employee-index {
        --card-bg: white;
        --border-color: #e5e7eb;
        --hover-bg: #f9fafb;
    }

    /* ===== STATS GRID ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: var(--transition);
    }

    .stat-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        flex-shrink: 0;
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }

    .stat-icon.pink {
        background: linear-gradient(135deg, #ec4899, #db2777);
    }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--gray-900);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--gray-500);
        margin-top: 4px;
    }

    /* ===== CONTENT CARD ===== */
    .content-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }

    .content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px;
        border-bottom: 1px solid var(--gray-100);
    }

    .header-title h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 4px;
    }

    .header-title p {
        font-size: 0.875rem;
        color: var(--gray-500);
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
        color: white;
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: var(--transition);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        color: white;
    }

    /* ===== FILTERS SECTION ===== */
    .filters-section {
        padding: 20px 24px;
        background: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
    }

    .filters-grid {
        display: grid;
        grid-template-columns: 1fr auto auto auto;
        gap: 12px;
        align-items: center;
    }

    .filter-group {
        position: relative;
    }

    .search-group {
        min-width: 300px;
    }

    .search-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-input-wrapper i {
        position: absolute;
        left: 14px;
        color: var(--gray-400);
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        padding: 10px 40px 10px 42px;
        border: 1px solid var(--gray-300);
        border-radius: var(--radius);
        font-size: 0.875rem;
        background: white;
        transition: var(--transition);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-500);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .clear-search {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: var(--gray-400);
        cursor: pointer;
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .clear-search:hover {
        color: var(--gray-600);
    }

    .filter-select {
        padding: 10px 36px 10px 14px;
        border: 1px solid var(--gray-300);
        border-radius: var(--radius);
        font-size: 0.875rem;
        background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%236b7280'%3E%3Cpath d='M7 10l5 5 5-5H7z'/%3E%3C/svg%3E") no-repeat right 8px center;
        background-size: 20px;
        appearance: none;
        cursor: pointer;
        min-width: 160px;
        transition: var(--transition);
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--primary-500);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn-search {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--primary-600);
        color: white;
        border: none;
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-search:hover {
        background: var(--primary-700);
    }

    /* Active Filters */
    .active-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--gray-200);
    }

    .filter-label {
        font-size: 0.8rem;
        color: var(--gray-500);
        font-weight: 500;
    }

    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        background: var(--primary-50);
        color: var(--primary-700);
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .filter-tag i {
        font-size: 0.7rem;
    }

    .filter-tag button {
        background: none;
        border: none;
        color: var(--primary-600);
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        margin-left: 4px;
        transition: var(--transition);
    }

    .filter-tag button:hover {
        color: var(--primary-800);
    }

    .clear-all-filters {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        color: var(--danger-600);
        text-decoration: none;
        font-weight: 500;
        margin-left: auto;
        transition: var(--transition);
    }

    .clear-all-filters:hover {
        color: var(--danger-700);
    }

    /* ===== DATA TABLE ===== */
    .table-container {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
    }

    .data-table th {
        padding: 14px 16px;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--gray-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table th.th-checkbox,
    .data-table td.td-checkbox {
        width: 48px;
        text-align: center;
    }

    .data-table th.th-actions {
        width: 140px;
        text-align: center;
    }

    .data-table tbody tr {
        border-bottom: 1px solid var(--gray-100);
        transition: var(--transition);
    }

    .data-table tbody tr:hover {
        background: var(--gray-50);
    }

    .data-table td {
        padding: 16px;
        font-size: 0.875rem;
        color: var(--gray-700);
        vertical-align: middle;
    }

    /* Checkbox */
    .checkbox-input {
        width: 18px;
        height: 18px;
        border: 2px solid var(--gray-300);
        border-radius: 4px;
        cursor: pointer;
        appearance: none;
        transition: var(--transition);
        position: relative;
    }

    .checkbox-input:hover {
        border-color: var(--primary-400);
    }

    .checkbox-input:checked {
        background: var(--primary-600);
        border-color: var(--primary-600);
    }

    .checkbox-input:checked::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 1px;
        width: 5px;
        height: 9px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    /* Employee Cell */
    .employee-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .employee-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-400), var(--primary-600));
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }

    .employee-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .employee-avatar span {
        color: white;
        font-size: 0.875rem;
        font-weight: 700;
    }

    .employee-info {
        display: flex;
        flex-direction: column;
    }

    .employee-name {
        font-weight: 600;
        color: var(--gray-900);
        line-height: 1.3;
    }

    .employee-gender {
        font-size: 0.75rem;
        color: var(--gray-500);
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 2px;
    }

    .employee-gender i {
        font-size: 0.7rem;
    }

    /* Badges */
    .nip-badge {
        font-family: 'SF Mono', Monaco, monospace;
        font-size: 0.8rem;
        color: var(--gray-600);
        background: var(--gray-100);
        padding: 4px 8px;
        border-radius: 4px;
    }

    .unit-text {
        font-size: 0.875rem;
        color: var(--gray-700);
    }

    .position-text {
        font-size: 0.875rem;
        color: var(--gray-700);
    }

    .no-position {
        font-size: 0.8rem;
        color: var(--gray-400);
        font-style: italic;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-badge.active {
        background: #dcfce7;
        color: #166534;
    }

    .status-badge.inactive {
        background: var(--gray-100);
        color: var(--gray-500);
    }

    /* Action Buttons */
    .td-actions {
        text-align: center;
    }

    .action-buttons {
        display: inline-flex;
        gap: 6px;
    }

    .btn-action {
        width: 34px;
        height: 34px;
        border-radius: var(--radius-sm);
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-action.view {
        background: var(--primary-50);
        color: var(--primary-600);
    }

    .btn-action.view:hover {
        background: var(--primary-100);
        color: var(--primary-700);
    }

    .btn-action.edit {
        background: #fef3c7;
        color: #d97706;
    }

    .btn-action.edit:hover {
        background: #fde68a;
        color: #b45309;
    }

    .btn-action.delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-action.delete:hover {
        background: #fecaca;
        color: #b91c1c;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-state .empty-icon {
        width: 80px;
        height: 80px;
        background: var(--gray-100);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--gray-400);
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 8px;
    }

    .empty-state p {
        font-size: 0.875rem;
        color: var(--gray-500);
        margin: 0 0 24px;
    }

    .empty-state .btn-primary,
    .empty-state .btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: var(--transition);
    }

    .empty-state .btn-primary {
        background: var(--primary-600);
        color: white;
    }

    .empty-state .btn-primary:hover {
        background: var(--primary-700);
    }

    .empty-state .btn-secondary {
        background: white;
        color: var(--gray-700);
        border: 1px solid var(--gray-300);
    }

    .empty-state .btn-secondary:hover {
        background: var(--gray-50);
    }

    To run code,
    enable code execution and file creation in Settings>Capabilities.Continue15.17

    /* ===== PAGINATION ===== */
    .pagination-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 24px;
        border-top: 1px solid var(--gray-100);
        background: var(--gray-50);
    }

    .pagination-info {
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    .pagination-nav {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .page-btn {
        min-width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--gray-600);
        background: white;
        border: 1px solid var(--gray-200);
        text-decoration: none;
        transition: var(--transition);
    }

    .page-btn:hover:not(.disabled):not(.active) {
        background: var(--gray-100);
        color: var(--gray-900);
        border-color: var(--gray-300);
    }

    .page-btn.active {
        background: var(--primary-600);
        color: white;
        border-color: var(--primary-600);
    }

    .page-btn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .page-dots {
        padding: 0 8px;
        color: var(--gray-400);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 1024px) {
        .filters-grid {
            grid-template-columns: 1fr 1fr;
        }

        .search-group {
            grid-column: 1 / -1;
            min-width: auto;
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .content-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .btn-add {
            width: 100%;
            justify-content: center;
        }

        .filters-grid {
            grid-template-columns: 1fr;
        }

        .filter-select {
            width: 100%;
        }

        .btn-search {
            width: 100%;
            justify-content: center;
        }

        .pagination-section {
            flex-direction: column;
            gap: 16px;
        }

        .data-table th,
        .data-table td {
            padding: 12px 8px;
        }

        .employee-avatar {
            width: 36px;
            height: 36px;
        }
    }

    @media (max-width: 640px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        /* Hide some columns on mobile */
        .data-table th:nth-child(3),
        .data-table td:nth-child(3),
        .data-table th:nth-child(4),
        .data-table td:nth-child(4),
        .data-table th:nth-child(5),
        .data-table td:nth-child(5) {
            display: none;
        }
    }
</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function() {
        'use strict';

        // Select All Checkbox
        const selectAll = document.getElementById('selectAll');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                rowCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            rowCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    selectAll.checked = [...rowCheckboxes].every(cb => cb.checked);
                });
            });
        }

        // Clear Search
        window.clearSearch = function() {
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.value = '';
                document.getElementById('filterForm').submit();
            }
        };

        // Remove Filter
        window.removeFilter = function(filterName) {
            const form = document.getElementById('filterForm');
            const input = form.querySelector(`[name="${filterName}"]`);
            if (input) {
                if (input.tagName === 'SELECT') {
                    input.selectedIndex = 0;
                } else {
                    input.value = '';
                }
                form.submit();
            }
        };

        // Confirm Delete
        window.confirmDelete = function(id, name) {
            Swal.fire({
                title: 'Hapus Karyawan?',
                html: `Anda akan menghapus data <strong>${name}</strong>.<br>Tindakan ini tidak dapat dibatalkan!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-trash-alt me-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        };

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Focus search on Ctrl+K or Cmd+K
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                document.querySelector('.search-input').focus();
            }
        });

    })();
</script>
@endpush