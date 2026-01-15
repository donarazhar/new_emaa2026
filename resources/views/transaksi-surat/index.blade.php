@extends('layouts.app')

@section('title', 'Transaksi Surat - E-MAA V.3.0')

@section('page-title', 'Transaksi Persuratan')

@push('styles')
<style>
    /* ===== PAGE HEADER ===== */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .page-header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .page-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .page-title-content h1 {
        font-size: 1.375rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 4px 0;
    }

    .page-title-content p {
        font-size: 0.8125rem;
        color: var(--gray-500);
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        color: white;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: var(--radius);
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        transition: var(--transition);
    }

    .btn-add:hover {
        background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
        box-shadow: 0 4px 16px rgba(59, 130, 246, 0.4);
        transform: translateY(-2px);
        color: white;
    }

    /* ===== STATS CARDS ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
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
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .stat-icon.primary {
        background: var(--primary-50);
        color: var(--primary-600);
    }

    .stat-icon.success {
        background: #dcfce7;
        color: #16a34a;
    }

    .stat-icon.warning {
        background: #fef3c7;
        color: #d97706;
    }

    .stat-icon.info {
        background: #e0f2fe;
        color: #0284c7;
    }

    .stat-content {
        flex: 1;
        min-width: 0;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--gray-900);
        line-height: 1.2;
    }

    .stat-label {
        font-size: 0.8125rem;
        color: var(--gray-500);
        font-weight: 500;
    }

    /* ===== FILTER CARD ===== */
    .filter-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        margin-bottom: 24px;
        overflow: hidden;
    }

    .filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--gray-100);
        background: var(--gray-50);
        cursor: pointer;
        transition: var(--transition);
    }

    .filter-header:hover {
        background: var(--gray-100);
    }

    .filter-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .filter-header-left i {
        color: var(--primary-600);
    }

    .filter-header-left span {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-700);
    }

    .filter-toggle {
        width: 28px;
        height: 28px;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border: 1px solid var(--gray-200);
        color: var(--gray-500);
        transition: var(--transition);
    }

    .filter-toggle i {
        transition: transform 0.3s ease;
    }

    .filter-card.collapsed .filter-toggle i {
        transform: rotate(-180deg);
    }

    .filter-body {
        padding: 20px;
        display: block;
    }

    .filter-card.collapsed .filter-body {
        display: none;
    }

    .filter-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 16px;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--gray-700);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .filter-label i {
        font-size: 0.75rem;
        color: var(--gray-400);
    }

    .filter-input {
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

    .filter-input:hover {
        border-color: var(--gray-300);
    }

    .filter-input:focus {
        outline: none;
        border-color: var(--primary-500);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .filter-input::placeholder {
        color: var(--gray-400);
        font-weight: 400;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    .btn-filter {
        flex: 1;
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
    }

    .btn-filter.primary {
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        color: white;
    }

    .btn-filter.primary:hover {
        background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
        transform: translateY(-1px);
    }

    .btn-filter.secondary {
        background: var(--gray-100);
        color: var(--gray-700);
        border: 1px solid var(--gray-200);
        text-decoration: none;
    }

    .btn-filter.secondary:hover {
        background: var(--gray-200);
        color: var(--gray-800);
    }

    /* ===== ACTIVE FILTERS ===== */
    .active-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: var(--primary-50);
        border-top: 1px solid var(--primary-100);
    }

    .active-filters-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--primary-700);
    }

    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: white;
        border: 1px solid var(--primary-200);
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--primary-700);
    }

    .filter-tag-remove {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-100);
        color: var(--primary-600);
        cursor: pointer;
        transition: var(--transition);
        font-size: 0.625rem;
    }

    .filter-tag-remove:hover {
        background: var(--primary-200);
    }

    .clear-all-filters {
        margin-left: auto;
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--primary-600);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: var(--transition);
    }

    .clear-all-filters:hover {
        color: var(--primary-700);
    }

    /* ===== TABLE CARD ===== */
    .table-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }

    .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--gray-100);
        background: var(--gray-50);
    }

    .table-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-title {
        font-size: 0.9375rem;
        font-weight: 700;
        color: var(--gray-800);
        margin: 0;
    }

    .table-count {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        background: var(--primary-50);
        color: var(--primary-700);
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: var(--radius-sm);
    }

    /* ===== TABLE STYLES ===== */
    .table-container {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead th {
        padding: 14px 16px;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--gray-500);
        background: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
        white-space: nowrap;
    }

    .data-table thead th.center {
        text-align: center;
    }

    .data-table tbody td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid var(--gray-100);
        font-size: 0.875rem;
        color: var(--gray-700);
    }

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .data-table tbody tr {
        transition: var(--transition);
    }

    .data-table tbody tr:hover {
        background: var(--gray-50);
    }

    /* ===== TABLE CELL COMPONENTS ===== */
    .row-number {
        width: 36px;
        height: 36px;
        background: var(--primary-50);
        color: var(--primary-700);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 700;
    }

    .surat-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .surat-number {
        font-size: 0.9375rem;
        font-weight: 700;
        color: var(--primary-600);
    }

    .surat-date {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        color: var(--gray-500);
    }

    .surat-date i {
        font-size: 0.625rem;
    }

    .surat-content {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .surat-perihal {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-800);
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .surat-from {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8125rem;
        color: var(--gray-500);
    }

    .surat-from i {
        font-size: 0.625rem;
    }

    .label-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .label-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: var(--radius-sm);
        font-size: 0.6875rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .label-tag.kategori {
        background: var(--gray-100);
        color: var(--gray-700);
    }

    .label-tag.asal {
        background: var(--primary-50);
        color: var(--primary-700);
    }

    .label-tag i {
        font-size: 0.5625rem;
    }

    /* ===== ACTION BUTTONS ===== */
    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: var(--radius);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        font-size: 0.8125rem;
    }

    .btn-action.view {
        background: var(--primary-50);
        color: var(--primary-600);
    }

    .btn-action.view:hover {
        background: var(--primary-100);
        color: var(--primary-700);
        transform: scale(1.1);
    }

    .btn-action.edit {
        background: #fef3c7;
        color: #d97706;
    }

    .btn-action.edit:hover {
        background: #fde68a;
        color: #b45309;
        transform: scale(1.1);
    }

    .btn-action.delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-action.delete:hover {
        background: #fecaca;
        color: #b91c1c;
        transform: scale(1.1);
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }

    .empty-state-icon {
        width: 80px;
        height: 80px;
        background: var(--gray-100);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--gray-400);
        font-size: 2rem;
    }

    .empty-state-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--gray-700);
        margin: 0 0 8px 0;
    }

    .empty-state-text {
        font-size: 0.875rem;
        color: var(--gray-500);
        margin: 0 0 20px 0;
    }

    .empty-state-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--primary-500);
        color: white;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: var(--radius);
        text-decoration: none;
        transition: var(--transition);
    }

    .empty-state-action:hover {
        background: var(--primary-600);
        color: white;
    }

    /* ===== PAGINATION ===== */
    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-top: 1px solid var(--gray-100);
        background: var(--gray-50);
    }

    .pagination-info {
        font-size: 0.8125rem;
        color: var(--gray-600);
    }

    .pagination-wrapper {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .pagination-wrapper .pagination {
        margin: 0;
        gap: 4px;
    }

    .pagination-wrapper .page-item .page-link {
        padding: 8px 14px;
        font-size: 0.8125rem;
        font-weight: 500;
        color: var(--gray-600);
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius);
        transition: var(--transition);
    }

    .pagination-wrapper .page-item .page-link:hover {
        background: var(--gray-100);
        border-color: var(--gray-300);
        color: var(--gray-800);
    }

    .pagination-wrapper .page-item.active .page-link {
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        border-color: var(--primary-500);
        color: white;
    }

    .pagination-wrapper .page-item.disabled .page-link {
        background: var(--gray-50);
        color: var(--gray-400);
        cursor: not-allowed;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .filter-row {
            grid-template-columns: 1fr 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-add {
            width: 100%;
            justify-content: center;
        }

        .filter-row {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .table-footer {
            flex-direction: column;
            gap: 12px;
        }

        .action-buttons {
            flex-direction: column;
            gap: 4px;
        }

        .data-table thead {
            display: none;
        }

        .data-table tbody tr {
            display: block;
            padding: 16px;
            border-bottom: 1px solid var(--gray-200);
        }

        .data-table tbody td {
            display: block;
            padding: 8px 0;
            border: none;
        }

        .data-table tbody td::before {
            content: attr(data-label);
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-500);
            display: block;
            margin-bottom: 4px;
        }
    }

    /* ===== ANIMATIONS ===== */
    .table-card,
    .filter-card,
    .stat-card {
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .data-table tbody tr {
        animation: slideIn 0.3s ease-out;
        animation-fill-mode: both;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Stagger animation for table rows */
    .data-table tbody tr:nth-child(1) {
        animation-delay: 0.05s;
    }

    .data-table tbody tr:nth-child(2) {
        animation-delay: 0.1s;
    }

    .data-table tbody tr:nth-child(3) {
        animation-delay: 0.15s;
    }

    .data-table tbody tr:nth-child(4) {
        animation-delay: 0.2s;
    }

    .data-table tbody tr:nth-child(5) {
        animation-delay: 0.25s;
    }

    .data-table tbody tr:nth-child(n+6) {
        animation-delay: 0.3s;
    }

    /* ===== TOOLTIP ===== */
    .btn-action {
        position: relative;
    }

    .btn-action::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        padding: 6px 10px;
        background: var(--gray-900);
        color: white;
        font-size: 0.6875rem;
        font-weight: 500;
        border-radius: var(--radius-sm);
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
        pointer-events: none;
        margin-bottom: 6px;
    }

    .btn-action:hover::after {
        opacity: 1;
        visibility: visible;
    }
</style>
@endpush

@section('content')
{{-- Page Header --}}
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon">
            <i class="fas fa-envelope-open-text"></i>
        </div>
        <div class="page-title-content">
            <h1>Transaksi Surat</h1>
            <p>Kelola data surat masuk dan keluar</p>
        </div>
    </div>
    <a href="{{ route('surat.create') }}" class="btn-add">
        <i class="fas fa-plus"></i>
        Tambah Surat
    </a>
</div>

{{-- Statistics Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value">{{ $transaksiSurat->total() }}</div>
            <div class="stat-label">Total Surat</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value">{{ $transaksiSurat->where('tgl_masuksurat', '>=', now()->startOfMonth())->count() ?? 0 }}</div>
            <div class="stat-label">Bulan Ini</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value">{{ $transaksiSurat->where('tgl_masuksurat', '>=', now()->startOfWeek())->count() ?? 0 }}</div>
            <div class="stat-label">Minggu Ini</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-folder-open"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value">{{ request('tahun') ?? date('Y') }}</div>
            <div class="stat-label">Tahun Aktif</div>
        </div>
    </div>
</div>

{{-- Filter Card --}}
<div class="filter-card" id="filterCard">
    <div class="filter-header" onclick="toggleFilter()">
        <div class="filter-header-left">
            <i class="fas fa-filter"></i>
            <span>Filter & Pencarian</span>
        </div>
        <div class="filter-toggle">
            <i class="fas fa-chevron-up"></i>
        </div>
    </div>
    <div class="filter-body">
        <form method="GET" action="{{ route('surat.index') }}" id="filterForm">
            <input type="hidden" name="sort" value="{{ request('sort') }}">
            <input type="hidden" name="order" value="{{ request('order') }}">

            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-search"></i>
                        Pencarian
                    </label>
                    <input type="text"
                        class="filter-input"
                        name="search"
                        placeholder="Cari no surat, perihal, atau pengirim..."
                        value="{{ request('search') }}">
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-calendar-alt"></i>
                        Tahun
                    </label>
                    <select class="filter-input" name="tahun">
                        <option value="">Semua Tahun</option>
                        @php
                        $currentYear = date('Y');
                        $years = range($currentYear, $currentYear - 5);
                        @endphp
                        @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                            {{ $year }} {{ $year == $currentYear ? '(Tahun Ini)' : '' }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-sort"></i>
                        Urutkan
                    </label>
                    <select class="filter-input" name="sort_by">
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

                <div class="filter-group">
                    <label class="filter-label">&nbsp;</label>
                    <div class="filter-actions">
                        <button type="submit" class="btn-filter primary">
                            <i class="fas fa-search"></i>
                            Cari
                        </button>
                        <a href="{{ route('surat.index') }}" class="btn-filter secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Active Filters --}}
    @if(request('tahun') || request('search') || request('sort_by'))
    <div class="active-filters">
        <span class="active-filters-label">Filter aktif:</span>

        @if(request('search'))
        <span class="filter-tag">
            <i class="fas fa-search"></i>
            "{{ request('search') }}"
            <a href="{{ route('surat.index', array_merge(request()->except('search'))) }}" class="filter-tag-remove">
                <i class="fas fa-times"></i>
            </a>
        </span>
        @endif

        @if(request('tahun'))
        <span class="filter-tag">
            <i class="fas fa-calendar"></i>
            Tahun {{ request('tahun') }}
            <a href="{{ route('surat.index', array_merge(request()->except('tahun'))) }}" class="filter-tag-remove">
                <i class="fas fa-times"></i>
            </a>
        </span>
        @endif

        @if(request('sort_by'))
        <span class="filter-tag">
            <i class="fas fa-sort"></i>
            {{ request('sort_by') == 'nomor_urut_desc' ? 'Terbaru' : (request('sort_by') == 'nomor_urut_asc' ? 'Terlama' : ucfirst(str_replace('_', ' ', request('sort_by')))) }}
            <a href="{{ route('surat.index', array_merge(request()->except('sort_by'))) }}" class="filter-tag-remove">
                <i class="fas fa-times"></i>
            </a>
        </span>
        @endif

        <a href="{{ route('surat.index') }}" class="clear-all-filters">
            <i class="fas fa-times-circle"></i>
            Hapus Semua
        </a>
    </div>
    @endif
</div>

{{-- Table Card --}}
<div class="table-card">
    <div class="table-header">
        <div class="table-header-left">
            <h2 class="table-title">
                <i class="fas fa-list me-2"></i>
                Daftar Surat
            </h2>
            <span class="table-count">{{ $transaksiSurat->total() }} surat</span>
        </div>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 70px;">No.</th>
                    <th style="width: 200px;">No. Surat & Tanggal</th>
                    <th>Perihal & Pengirim</th>
                    <th style="width: 200px;">Label</th>
                    <th style="width: 120px;" class="center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiSurat as $index => $surat)
                <tr>
                    <td data-label="No.">
                        <div class="row-number">{{ $surat->nomor_urut }}</div>
                    </td>
                    <td data-label="No. Surat & Tanggal">
                        <div class="surat-info">
                            <span class="surat-number">{{ $surat->no_transaksisurat }}</span>
                            <span class="surat-date">
                                <i class="fas fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($surat->tgl_masuksurat)->format('d M Y') }}
                            </span>
                        </div>
                    </td>
                    <td data-label="Perihal & Pengirim">
                        <div class="surat-content">
                            <span class="surat-perihal">{{ Str::limit($surat->perihal, 70) }}</span>
                            <span class="surat-from">
                                <i class="fas fa-user"></i>
                                {{ Str::limit($surat->suratdari, 45) }}
                            </span>
                        </div>
                    </td>
                    <td data-label="Label">
                        <div class="label-tags">
                            <span class="label-tag kategori">
                                <i class="fas fa-tag"></i>
                                {{ $surat->kategori->nama_kategori ?? 'N/A' }}
                            </span>
                            <span class="label-tag asal">
                                <i class="fas fa-building"></i>
                                {{ $surat->asalSurat->nama_asalsurat ?? 'N/A' }}
                            </span>
                        </div>
                    </td>
                    <td data-label="Aksi">
                        <div class="action-buttons">
                            <a href="{{ route('surat.show', $surat) }}"
                                class="btn-action view"
                                data-tooltip="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('surat.edit', $surat) }}"
                                class="btn-action edit"
                                data-tooltip="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('surat.destroy', $surat) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirmDelete(event, '{{ $surat->no_transaksisurat }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn-action delete"
                                    data-tooltip="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h3 class="empty-state-title">Tidak Ada Data</h3>
                            <p class="empty-state-text">
                                @if(request('search') || request('tahun'))
                                Tidak ditemukan surat dengan filter yang dipilih
                                @else
                                Belum ada data surat yang tersedia
                                @endif
                            </p>
                            @if(request('search') || request('tahun'))
                            <a href="{{ route('surat.index') }}" class="empty-state-action">
                                <i class="fas fa-redo"></i>
                                Reset Filter
                            </a>
                            @else
                            <a href="{{ route('surat.create') }}" class="empty-state-action">
                                <i class="fas fa-plus"></i>
                                Tambah Surat
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($transaksiSurat->hasPages())
    <div class="table-footer">
        <div class="pagination-info">
            Menampilkan {{ $transaksiSurat->firstItem() }} - {{ $transaksiSurat->lastItem() }}
            dari {{ $transaksiSurat->total() }} data
        </div>
        <div class="pagination-wrapper">
            {{ $transaksiSurat->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Toggle Filter
    function toggleFilter() {
        const filterCard = document.getElementById('filterCard');
        filterCard.classList.toggle('collapsed');

        // Save state to localStorage
        localStorage.setItem('filterCollapsed', filterCard.classList.contains('collapsed'));
    }

    // Restore filter state
    document.addEventListener('DOMContentLoaded', function() {
        const filterCard = document.getElementById('filterCard');
        const isCollapsed = localStorage.getItem('filterCollapsed') === 'true';

        if (isCollapsed) {
            filterCard.classList.add('collapsed');
        }
    });

    // Confirm Delete
    function confirmDelete(event, suratNumber) {
        event.preventDefault();

        if (confirm(`Apakah Anda yakin ingin menghapus surat "${suratNumber}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
            event.target.closest('form').submit();
        }

        return false;
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K to focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            document.querySelector('.filter-input[name="search"]').focus();
        }

        // Escape to clear search focus
        if (e.key === 'Escape') {
            document.activeElement.blur();
        }
    });
</script>
@endpush