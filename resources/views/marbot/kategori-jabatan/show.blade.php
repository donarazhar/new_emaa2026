@extends('layouts.app')

@section('title', 'Detail Kategori Jabatan')
@section('page-title', 'Detail Kategori Jabatan')

@section('content')
<div class="row">
    <div class="col-lg-8 col-md-10 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Detail Kategori Jabatan
                </h5>
                <div>
                    <a href="{{ route('marbot.kategori-jabatan.edit', $kategoriJabatan->id_katjabatan) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <a href="{{ route('marbot.kategori-jabatan.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td width="30%" class="fw-bold">ID Kategori</td>
                            <td width="5%">:</td>
                            <td>{{ $kategoriJabatan->id_katjabatan }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Nama Kategori</td>
                            <td>:</td>
                            <td>
                                <span class="badge bg-primary fs-6">
                                    {{ $kategoriJabatan->namajabatan }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Jumlah Jabatan Terkait</td>
                            <td>:</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $kategoriJabatan->jabatan->count() }} Jabatan
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                @if($kategoriJabatan->jabatan->count() > 0)
                <div class="mt-4">
                    <h6 class="border-bottom pb-2 mb-3">
                        <i class="fas fa-briefcase me-2"></i>Daftar Jabatan yang Menggunakan Kategori Ini
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>No. SK</th>
                                    <th>Tanggal SK</th>
                                    <th>Nama Karyawan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    // Implementasi pagination manual untuk relasi
                                    $perPage = 5;
                                    $currentPage = request()->get('page', 1);
                                    $jabatanCollection = $kategoriJabatan->jabatan;
                                    $jabatanPaginated = new \Illuminate\Pagination\LengthAwarePaginator(
                                        $jabatanCollection->forPage($currentPage, $perPage),
                                        $jabatanCollection->count(),
                                        $perPage,
                                        $currentPage,
                                        ['path' => request()->url(), 'query' => request()->query()]
                                    );
                                @endphp
                                
                                @foreach($jabatanPaginated as $index => $jabatan)
                                <tr>
                                    <td>{{ ($jabatanPaginated->currentPage() - 1) * $jabatanPaginated->perPage() + $index + 1 }}</td>
                                    <td>{{ $jabatan->nosk_jabatan ?? '-' }}</td>
                                    <td>{{ $jabatan->tglsk_jabatan ?? '-' }}</td>
                                    <td>
                                        @if($jabatan->marbout && $jabatan->marbout->user)
                                        {{ $jabatan->marbout->user->nama_user }}
                                        @else
                                        <span class="text-muted">Belum ada karyawan</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Pagination untuk tabel jabatan --}}
                    @if($jabatanPaginated->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="small text-muted">
                            Menampilkan {{ $jabatanPaginated->firstItem() }} sampai {{ $jabatanPaginated->lastItem() }} 
                            dari {{ $jabatanPaginated->total() }} jabatan
                        </div>
                        <div>
                            {{ $jabatanPaginated->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                    @endif
                </div>
                @else
                <div class="mt-4 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada jabatan yang menggunakan kategori ini.
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection