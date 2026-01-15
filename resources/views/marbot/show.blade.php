@extends('layouts.app')

@section('title', 'Detail Karyawan - ' . $marbout->namaLengkap)
@section('page-title', 'Detail Karyawan')

@section('content')
<div class="employee-detail">
    {{-- Back Button & Actions --}}
    <div class="page-header">
        <a href="{{ route('marbot.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <div class="page-actions">
            <button class="btn-action-secondary" onclick="window.print()">
                <i class="fas fa-print"></i>
                <span>Cetak</span>
            </button>
            <a href="{{ route('marbot.edit', $marbout->id_marbout) }}" class="btn-action-primary">
                <i class="fas fa-edit"></i>
                <span>Edit Data</span>
            </a>
        </div>
    </div>

    {{-- Profile Card --}}
    <div class="profile-card">
        <div class="profile-card-bg"></div>
        <div class="profile-card-content">
            <div class="profile-avatar-section">
                <div class="profile-avatar">
                    @if($marbout->user && $marbout->user->foto_user)
                    <img src="{{ $marbout->user->fotoUrl }}" alt="{{ $marbout->namaLengkap }}">
                    @else
                    <div class="avatar-placeholder">
                        {{ strtoupper(substr($marbout->namaLengkap, 0, 2)) }}
                    </div>
                    @endif
                    <span class="avatar-status"></span>
                </div>
            </div>
            <div class="profile-info-section">
                <div class="profile-info-main">
                    <h1 class="profile-name">{{ $marbout->namaLengkap }}</h1>
                    <div class="profile-meta">
                        @if($marbout->nip)
                        <span class="meta-badge nip">
                            <i class="fas fa-id-badge"></i>
                            {{ $marbout->nip }}
                        </span>
                        @endif
                        @if($marbout->jabatanAktif)
                        <span class="meta-badge position">
                            <i class="fas fa-briefcase"></i>
                            {{ $marbout->jabatanAktif->kategoriJabatan->namajabatan ?? '-' }}
                        </span>
                        @endif
                        @if($marbout->unitKerja)
                        <span class="meta-badge unit">
                            <i class="fas fa-building"></i>
                            {{ $marbout->unitKerja->nama_unitkerja }}
                        </span>
                        @endif
                    </div>
                </div>
                <div class="profile-stats">
                    <div class="stat-item">
                        <span class="stat-number">{{ $marbout->dataKeluarga->count() }}</span>
                        <span class="stat-label">Pasangan</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $marbout->dataAnak->count() }}</span>
                        <span class="stat-label">Anak</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $marbout->dataOrangTua->count() }}</span>
                        <span class="stat-label">Orang Tua</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tab Navigation --}}
    <div class="tab-container">
        <div class="tab-nav">
            <button class="tab-btn active" data-tab="info">
                <i class="fas fa-user"></i>
                <span>Informasi Dasar</span>
            </button>
            <button class="tab-btn" data-tab="pasangan">
                <i class="fas fa-heart"></i>
                <span>Pasangan</span>
                @if($marbout->dataKeluarga->count() > 0)
                <span class="tab-count pink">{{ $marbout->dataKeluarga->count() }}</span>
                @endif
            </button>
            <button class="tab-btn" data-tab="anak">
                <i class="fas fa-child"></i>
                <span>Anak</span>
                @if($marbout->dataAnak->count() > 0)
                <span class="tab-count blue">{{ $marbout->dataAnak->count() }}</span>
                @endif
            </button>
            <button class="tab-btn" data-tab="orangtua">
                <i class="fas fa-users"></i>
                <span>Orang Tua</span>
                @if($marbout->dataOrangTua->count() > 0)
                <span class="tab-count green">{{ $marbout->dataOrangTua->count() }}</span>
                @endif
            </button>
        </div>

        {{-- Tab Content --}}
        <div class="tab-content">
            {{-- Info Tab --}}
            <div class="tab-panel active" id="panel-info">
                <div class="info-grid">
                    {{-- Data Pribadi --}}
                    <div class="info-card">
                        <div class="info-card-header">
                            <div class="info-card-icon blue">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <h3>Data Pribadi</h3>
                        </div>
                        <div class="info-card-body">
                            <div class="info-row">
                                <span class="info-label">Nama Lengkap</span>
                                <span class="info-value">{{ $marbout->namaLengkap }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">NIP</span>
                                <span class="info-value">{{ $marbout->nip ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Tempat, Tanggal Lahir</span>
                                <span class="info-value">
                                    {{ $marbout->tempat_lahir ?? '-' }}{{ $marbout->tempat_lahir && $marbout->tgl_lahir ? ', ' : '' }}{{ $marbout->tgl_lahir ? \Carbon\Carbon::parse($marbout->tgl_lahir)->format('d F Y') : '' }}
                                    @if($marbout->umur)
                                    <span class="age-badge">{{ $marbout->umur }} tahun</span>
                                    @endif
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Jenis Kelamin</span>
                                <span class="info-value">
                                    @if($marbout->jenkel == 'Laki-laki')
                                    <span class="gender-badge male"><i class="fas fa-mars"></i> Laki-laki</span>
                                    @elseif($marbout->jenkel == 'Perempuan')
                                    <span class="gender-badge female"><i class="fas fa-venus"></i> Perempuan</span>
                                    @else
                                    -
                                    @endif
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Golongan Darah</span>
                                <span class="info-value">
                                    @if($marbout->goldar)
                                    <span class="blood-badge">{{ $marbout->goldar }}</span>
                                    @else
                                    -
                                    @endif
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Status Pernikahan</span>
                                <span class="info-value">
                                    @if($marbout->status_nikah)
                                    <span class="status-badge {{ $marbout->status_nikah == 'Menikah' ? 'married' : ($marbout->status_nikah == 'Belum Menikah' ? 'single' : 'other') }}">
                                        {{ $marbout->status_nikah }}
                                    </span>
                                    @else
                                    -
                                    @endif
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Alamat</span>
                                <span class="info-value address">{{ $marbout->alamat ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Data Kepegawaian --}}
                    <div class="info-card">
                        <div class="info-card-header">
                            <div class="info-card-icon purple">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <h3>Data Kepegawaian</h3>
                        </div>
                        <div class="info-card-body">
                            <div class="info-row">
                                <span class="info-label">Status Kepegawaian</span>
                                <span class="info-value">
                                    @if($marbout->status_kepeg)
                                    <span class="employment-badge">{{ $marbout->status_kepeg }}</span>
                                    @else
                                    -
                                    @endif
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Unit Kerja</span>
                                <span class="info-value">{{ $marbout->unitKerja->nama_unitkerja ?? '-' }}</span>
                            </div>
                            @if($marbout->jabatanAktif)
                            <div class="info-row">
                                <span class="info-label">Jabatan</span>
                                <span class="info-value fw-semibold">{{ $marbout->jabatanAktif->kategoriJabatan->namajabatan ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Eselon</span>
                                <span class="info-value">{{ $marbout->jabatanAktif->kategoriEselon->namaeselon ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">No. SK Jabatan</span>
                                <span class="info-value mono">{{ $marbout->jabatanAktif->nosk_jabatan ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Tanggal SK</span>
                                <span class="info-value">
                                    {{ $marbout->jabatanAktif->tglsk_jabatan ? \Carbon\Carbon::parse($marbout->jabatanAktif->tglsk_jabatan)->format('d F Y') : '-' }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pasangan Tab --}}
            <div class="tab-panel" id="panel-pasangan">
                <div class="section-header">
                    <div class="section-title">
                        <h3>Data Pasangan</h3>
                        <p>Kelola informasi pasangan karyawan</p>
                    </div>
                    <button class="btn-add pink" onclick="FamilyManager.openModal('pasangan')">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Pasangan</span>
                    </button>
                </div>

                @if($marbout->dataKeluarga->count() > 0)
                <div class="family-grid">
                    @foreach($marbout->dataKeluarga as $keluarga)
                    <div class="family-card">
                        <div class="family-card-header pink">
                            <img src="{{ $keluarga->fotoUrl }}" alt="{{ $keluarga->namadatakel }}" class="family-photo">
                            <div class="family-card-actions">
                                <button class="btn-icon" onclick="FamilyManager.editPasangan({{ $keluarga->id_datakel }})" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button class="btn-icon danger" onclick="FamilyManager.delete('pasangan', {{ $keluarga->id_datakel }})" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div class="family-card-body">
                            <h4 class="family-name">{{ $keluarga->namadatakel }}</h4>
                            <span class="family-relation pink">{{ $keluarga->status_hub }}</span>
                            <ul class="family-details">
                                <li><i class="fas fa-id-card"></i> {{ $keluarga->nik ?? '-' }}</li>
                                <li><i class="fas fa-calendar-alt"></i> {{ $keluarga->tgl_lahir ? \Carbon\Carbon::parse($keluarga->tgl_lahir)->format('d M Y') : '-' }} @if($keluarga->umur)({{ $keluarga->umur }} thn)@endif</li>
                                <li><i class="fas fa-graduation-cap"></i> {{ $keluarga->pendidikan ?? '-' }}</li>
                                <li><i class="fas fa-briefcase"></i> {{ $keluarga->pekerjaan ?? '-' }}</li>
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon pink">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Belum Ada Data Pasangan</h4>
                    <p>Tambahkan data pasangan untuk melengkapi profil karyawan</p>
                    <button class="btn-add pink" onclick="FamilyManager.openModal('pasangan')">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Pasangan</span>
                    </button>
                </div>
                @endif
            </div>

            {{-- Anak Tab --}}
            <div class="tab-panel" id="panel-anak">
                <div class="section-header">
                    <div class="section-title">
                        <h3>Data Anak</h3>
                        <p>Kelola informasi anak karyawan</p>
                    </div>
                    <button class="btn-add blue" onclick="FamilyManager.openModal('anak')">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Anak</span>
                    </button>
                </div>

                @if($marbout->dataAnak->count() > 0)
                <div class="family-grid">
                    @foreach($marbout->dataAnak as $anak)
                    <div class="family-card">
                        <div class="family-card-header blue">
                            <img src="{{ $anak->fotoUrl }}" alt="{{ $anak->namadatakel2 }}" class="family-photo">
                            <div class="family-card-actions">
                                <button class="btn-icon" onclick="FamilyManager.editAnak({{ $anak->id_datakel2 }})" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button class="btn-icon danger" onclick="FamilyManager.delete('anak', {{ $anak->id_datakel2 }})" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div class="family-card-body">
                            <h4 class="family-name">{{ $anak->namadatakel2 }}</h4>
                            <span class="family-relation blue">{{ $anak->status_hub2 }}</span>
                            <ul class="family-details">
                                <li><i class="fas fa-venus-mars"></i> {{ $anak->jenkel2 ?? '-' }}</li>
                                <li><i class="fas fa-calendar-alt"></i> {{ $anak->tgl_lahir2 ? \Carbon\Carbon::parse($anak->tgl_lahir2)->format('d M Y') : '-' }} @if($anak->umur)({{ $anak->umur }} thn)@endif</li>
                                <li><i class="fas fa-graduation-cap"></i> {{ $anak->pendidikan2 ?? '-' }}</li>
                                <li><i class="fas fa-briefcase"></i> {{ $anak->pekerjaan2 ?? '-' }}</li>
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon blue">
                        <i class="fas fa-child"></i>
                    </div>
                    <h4>Belum Ada Data Anak</h4>
                    <p>Tambahkan data anak untuk melengkapi profil karyawan</p>
                    <button class="btn-add blue" onclick="FamilyManager.openModal('anak')">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Anak</span>
                    </button>
                </div>
                @endif
            </div>

            {{-- Orang Tua Tab --}}
            <div class="tab-panel" id="panel-orangtua">
                <div class="section-header">
                    <div class="section-title">
                        <h3>Data Orang Tua</h3>
                        <p>Kelola informasi orang tua karyawan</p>
                    </div>
                    <button class="btn-add green" onclick="FamilyManager.openModal('orangtua')">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Orang Tua</span>
                    </button>
                </div>

                @if($marbout->dataOrangTua->count() > 0)
                <div class="family-grid">
                    @foreach($marbout->dataOrangTua as $orangTua)
                    <div class="family-card">
                        <div class="family-card-header green">
                            <img src="{{ $orangTua->fotoUrl }}" alt="{{ $orangTua->namadatakel3 }}" class="family-photo">
                            <div class="family-card-actions">
                                <button class="btn-icon" onclick="FamilyManager.editOrangtua({{ $orangTua->id_datakel3 }})" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button class="btn-icon danger" onclick="FamilyManager.delete('orangtua', {{ $orangTua->id_datakel3 }})" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div class="family-card-body">
                            <h4 class="family-name">{{ $orangTua->namadatakel3 }}</h4>
                            <span class="family-relation green">{{ $orangTua->status_hub3 }}</span>
                            <ul class="family-details">
                                <li><i class="fas fa-id-card"></i> {{ $orangTua->nik3 ?? '-' }}</li>
                                <li><i class="fas fa-calendar-alt"></i> {{ $orangTua->tgl_lahir3 ? \Carbon\Carbon::parse($orangTua->tgl_lahir3)->format('d M Y') : '-' }} @if($orangTua->umur)({{ $orangTua->umur }} thn)@endif</li>
                                <li><i class="fas fa-graduation-cap"></i> {{ $orangTua->pendidikan3 ?? '-' }}</li>
                                <li><i class="fas fa-briefcase"></i> {{ $orangTua->pekerjaan3 ?? '-' }}</li>
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-icon green">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Belum Ada Data Orang Tua</h4>
                    <p>Tambahkan data orang tua untuk melengkapi profil karyawan</p>
                    <button class="btn-add green" onclick="FamilyManager.openModal('orangtua')">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Orang Tua</span>
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Pasangan --}}
<div class="modal fade" id="modalPasangan" tabindexTo run code, enable code execution and file creation in Settings> Capabilities.Continue15.06="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formPasangan" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="pasangan_id" name="id">
                <input type="hidden" name="id_marbout" value="{{ $marbout->id_marbout }}">
                <div class="modal-header pink">
                    <div class="modal-header-content">
                        <div class="modal-icon"><i class="fas fa-heart"></i></div>
                        <div>
                            <h5 class="modal-title" id="modalPasanganTitle">Tambah Data Pasangan</h5>
                            <p class="modal-subtitle">Lengkapi informasi pasangan</p>
                        </div>
                    </div>
                    <button type="button" class="btn-modal-close" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" class="form-control" name="namadatakel" id="pasangan_nama" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" name="nik" id="pasangan_nik" maxlength="16">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Status Hubungan</label>
                            <select class="form-select" name="status_hub" id="pasangan_status" required>
                                <option value="">Pilih Status</option>
                                <option value="Suami">Suami</option>
                                <option value="Istri">Istri</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir" id="pasangan_tempat_lahir">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tgl_lahir" id="pasangan_tgl_lahir">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pendidikan</label>
                            <input type="text" class="form-control" name="pendidikan" id="pasangan_pendidikan">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" class="form-control" name="pekerjaan" id="pasangan_pekerjaan">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Foto</label>
                            <input type="file" class="form-control" name="foto" id="pasangan_foto" accept="image/*">
                            <small class="form-hint">Format: JPG, PNG. Maks: 2MB</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-submit pink">
                        <i class="fas fa-save"></i>
                        <span>Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Modal Anak --}}
<div class="modal fade" id="modalAnak" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formAnak" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="anak_id" name="id">
                <input type="hidden" name="id_marbout" value="{{ $marbout->id_marbout }}">
                <div class="modal-header blue">
                    <div class="modal-header-content">
                        <div class="modal-icon"><i class="fas fa-child"></i></div>
                        <div>
                            <h5 class="modal-title" id="modalAnakTitle">Tambah Data Anak</h5>
                            <p class="modal-subtitle">Lengkapi informasi anak</p>
                        </div>
                    </div>
                    <button type="button" class="btn-modal-close" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" class="form-control" name="namadatakel2" id="anak_nama" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" name="nik2" id="anak_nik" maxlength="30">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Status Hubungan</label>
                            <select class="form-select" name="status_hub2" id="anak_status" required>
                                <option value="">Pilih Status</option>
                                <option value="Anak Kandung">Anak Kandung</option>
                                <option value="Anak Tiri">Anak Tiri</option>
                                <option value="Anak Angkat">Anak Angkat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-select" name="jenkel2" id="anak_jenkel">
                                <option value="">Pilih</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir2" id="anak_tempat_lahir">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tgl_lahir2" id="anak_tgl_lahir">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pendidikan</label>
                            <input type="text" class="form-control" name="pendidikan2" id="anak_pendidikan">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" class="form-control" name="pekerjaan2" id="anak_pekerjaan">
                        </div>
                        <div class="form-group full-width">
                            <label class="form-label">Foto</label>
                            <input type="file" class="form-control" name="foto2" id="anak_foto" accept="image/*">
                            <small class="form-hint">Format: JPG, PNG. Maks: 2MB</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-submit blue">
                        <i class="fas fa-save"></i>
                        <span>Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Modal Orang Tua --}}
<div class="modal fade" id="modalOrangTua" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formOrangTua" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="orangtua_id" name="id">
                <input type="hidden" name="id_marbout" value="{{ $marbout->id_marbout }}">
                <div class="modal-header green">
                    <div class="modal-header-content">
                        <div class="modal-icon"><i class="fas fa-users"></i></div>
                        <div>
                            <h5 class="modal-title" id="modalOrangTuaTitle">Tambah Data Orang Tua</h5>
                            <p class="modal-subtitle">Lengkapi informasi orang tua</p>
                        </div>
                    </div>
                    <button type="button" class="btn-modal-close" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" class="form-control" name="namadatakel3" id="orangtua_nama" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" name="nik3" id="orangtua_nik" maxlength="30">
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Status Hubungan</label>
                            <select class="form-select" name="status_hub3" id="orangtua_status" required>
                                <option value="">Pilih Status</option>
                                <option value="Ayah">Ayah</option>
                                <option value="Ibu">Ibu</option>
                                <option value="Ayah Tiri">Ayah Tiri</option>
                                <option value="Ibu Tiri">Ibu Tiri</option>
                                <option value="Ayah Angkat">Ayah Angkat</option>
                                <option value="Ibu Angkat">Ibu Angkat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir3" id="orangtua_tempat_lahir">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tgl_lahir3" id="orangtua_tgl_lahir">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pendidikan</label>
                            <input type="text" class="form-control" name="pendidikan3" id="orangtua_pendidikan">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" class="form-control" name="pekerjaan3" id="orangtua_pekerjaan">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Foto</label>
                            <input type="file" class="form-control" name="foto3" id="orangtua_foto" accept="image/*">
                            <small class="form-hint">Format: JPG, PNG. Maks: 2MB</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-submit green">
                        <i class="fas fa-save"></i>
                        <span>Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
    /* ===== PAGE STYLES ===== */
    .employee-detail {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius);
        color: var(--gray-700);
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: var(--transition);
    }

    .btn-back:hover {
        background: var(--gray-50);
        border-color: var(--gray-300);
        color: var(--gray-900);
    }

    .page-actions {
        display: flex;
        gap: 12px;
    }

    .btn-action-secondary,
    .btn-action-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: var(--transition);
        border: none;
        cursor: pointer;
    }

    .btn-action-secondary {
        background: white;
        border: 1px solid var(--gray-200);
        color: var(--gray-700);
    }

    .btn-action-secondary:hover {
        background: var(--gray-50);
    }

    .btn-action-primary {
        background: var(--primary-600);
        color: white;
    }

    .btn-action-primary:hover {
        background: var(--primary-700);
    }

    /* Profile Card */
    .profile-card {
        position: relative;
        background: white;
        border-radius: var(--radius-lg);
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid var(--gray-200);
    }

    .profile-card-bg {
        height: 120px;
        background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-700) 100%);
    }

    .profile-card-content {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        padding: 0 32px 32px;
        margin-top: -60px;
        position: relative;
    }

    .profile-avatar {
        position: relative;
        flex-shrink: 0;
    }

    .profile-avatar img,
    .profile-avatar .avatar-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: var(--shadow-lg);
        object-fit: cover;
    }

    .profile-avatar .avatar-placeholder {
        background: linear-gradient(135deg, var(--primary-400), var(--primary-600));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 700;
    }

    .avatar-status {
        position: absolute;
        bottom: 8px;
        right: 8px;
        width: 20px;
        height: 20px;
        background: var(--success-500);
        border: 3px solid white;
        border-radius: 50%;
    }

    .profile-info-section {
        flex: 1;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        padding-top: 68px;
    }

    .profile-name {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--gray-900);
        margin: 0 0 12px;
    }

    .profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .meta-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }

    .meta-badge.nip {
        background: var(--gray-100);
        color: var(--gray-700);
    }

    .meta-badge.position {
        background: var(--primary-50);
        color: var(--primary-700);
    }

    .meta-badge.unit {
        background: #fef3c7;
        color: #92400e;
    }

    .profile-stats {
        display: flex;
        gap: 32px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        display: block;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--gray-900);
    }

    .stat-label {
        font-size: 12px;
        color: var(--gray-500);
        font-weight: 500;
    }

    /* Tab Container */
    .tab-container {
        background: white;
        border-radius: var(--radius-lg);
        border: 1px solid var(--gray-200);
        overflow: hidden;
    }

    .tab-nav {
        display: flex;
        border-bottom: 1px solid var(--gray-200);
        overflow-x: auto;
        padding: 0 8px;
    }

    .tab-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 16px 20px;
        background: none;
        border: none;
        border-bottom: 2px solid transparent;
        color: var(--gray-500);
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
    }

    .tab-btn:hover {
        color: var(--gray-700);
    }

    .tab-btn.active {
        color: var(--primary-600);
        border-bottom-color: var(--primary-600);
    }

    .tab-count {
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
    }

    .tab-count.pink {
        background: #fce7f3;
        color: #be185d;
    }

    .tab-count.blue {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .tab-count.green {
        background: #dcfce7;
        color: #166534;
    }

    .tab-content {
        padding: 24px;
    }

    .tab-panel {
        display: none;
    }

    .tab-panel.active {
        display: block;
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 24px;
    }

    .info-card {
        background: var(--gray-50);
        border-radius: var(--radius-md);
        overflow: hidden;
    }

    .info-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        background: white;
        border-bottom: 1px solid var(--gray-100);
    }

    .info-card-icon {
        width: 40px;
        height: 40px;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .info-card-icon.blue {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    }

    .info-card-icon.purple {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
    }

    .info-card-header h3 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0;
    }

    .info-card-body {
        padding: 20px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid var(--gray-200);
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: var(--gray-500);
        font-size: 13px;
        font-weight: 500;
    }

    .info-value {
        color: var(--gray-900);
        font-weight: 500;
        text-align: right;
    }

    .info-value.address {
        max-width: 60%;
        text-align: right;
    }

    .info-value.mono {
        font-family: 'SF Mono', Monaco, monospace;
        font-size: 13px;
    }

    /* Badges */
    .age-badge {
        display: inline-block;
        padding: 2px 8px;
        background: var(--primary-100);
        color: var(--primary-700);
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 8px;
    }

    .gender-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 500;
    }

    .gender-badge.male {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .gender-badge.female {
        background: #fce7f3;
        color: #be185d;
    }

    .blood-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        border-radius: 50%;
        font-weight: 700;
        font-size: 13px;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .status-badge.married {
        background: #dcfce7;
        color: #166534;
    }

    .status-badge.single {
        background: var(--gray-100);
        color: var(--gray-600);
    }

    .status-badge.other {
        background: #fef3c7;
        color: #92400e;
    }

    .employment-badge {
        padding: 4px 12px;
        background: var(--primary-100);
        color: var(--primary-700);
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
    }

    /* Section Header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .section-title h3 {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 4px;
    }

    .section-title p {
        font-size: 13px;
        color: var(--gray-500);
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: none;
        border-radius: var(--radius);
        color: white;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-add.pink {
        background: linear-gradient(135deg, #ec4899, #be185d);
    }

    .btn-add.blue {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    }

    .btn-add.green {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* Family Grid */
    .family-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .family-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: var(--transition);
    }

    .family-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    .family-card-header {
        position: relative;
        height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .family-card-header.pink {
        background: linear-gradient(135deg, #f472b6, #ec4899);
    }

    .family-card-header.blue {
        background: linear-gradient(135deg, #60a5fa, #3b82f6);
    }

    .family-card-header.green {
        background: linear-gradient(135deg, #4ade80, #22c55e);
    }

    .family-photo {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.3);
        box-shadow: var(--shadow-lg);
    }

    .family-card-actions {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        gap: 6px;
    }

    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.9);
        color: var(--gray-600);
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .btn-icon:hover {
        background: white;
        transform: scale(1.1);
    }

    .btn-icon.danger:hover {
        background: #fee2e2;
        color: #dc2626;
    }

    .family-card-body {
        padding: 20px;
        text-align: center;
    }

    .family-name {
        font-size: 1rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 8px;
    }

    .family-relation {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        color: white;
        margin-bottom: 16px;
    }

    .family-relation.pink {
        background: #ec4899;
    }

    .family-relation.blue {
        background: #3b82f6;
    }

    .family-relation.green {
        background: #22c55e;
    }

    .family-details {
        list-style: none;
        padding: 0;
        margin: 0;
        text-align: left;
    }

    .family-details li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid var(--gray-100);
        font-size: 13px;
        color: var(--gray-600);
    }

    .family-details li:last-child {
        border-bottom: none;
    }

    .family-details li i {
        width: 16px;
        color: var(--gray-400);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--gray-50);
        border-radius: var(--radius-md);
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin-bottom: 20px;
    }

    .empty-icon.pink {
        background: linear-gradient(135deg, #f472b6, #ec4899);
    }

    .empty-icon.blue {
        background: linear-gradient(135deg, #60a5fa, #3b82f6);
    }

    .empty-icon.green {
        background: linear-gradient(135deg, #4ade80, #22c55e);
    }

    .empty-state h4 {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 8px;
    }

    .empty-state p {
        color: var(--gray-500);
        margin: 0 0 20px;
    }

    /* Modal Styles */
    .modal-content {
        border: none;
        border-radius: var(--radius-lg);
        overflow: hidden;
    }

    .modal-header {
        padding: 20px 24px;
        border: none;
        color: white;
    }

    .modal-header.pink {
        background: linear-gradient(135deg, #ec4899, #be185d);
    }

    .modal-header.blue {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    }

    .modal-header.green {
        background: To run code, enable code execution and file creation in Settings > Capabilities.Continue15.07linear-gradient(135deg, #22c55e, #16a34a);
    }

    .modal-header-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .modal-icon {
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .modal-title {
        font-size: 1.125rem;
        font-weight: 700;
        margin: 0;
    }

    .modal-subtitle {
        font-size: 13px;
        opacity: 0.9;
        margin: 0;
    }

    .btn-modal-close {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body {
        padding: 24px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 6px;
    }

    .form-label.required::after {
        content: '*';
        color: #dc2626;
        margin-left: 4px;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--gray-300);
        border-radius: var(--radius);
        font-size: 14px;
        transition: var(--transition);
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--primary-500);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-hint {
        display: block;
        font-size: 12px;
        color: var(--gray-500);
        margin-top: 4px;
    }

    .modal-footer {
        padding: 16px 24px;
        background: var(--gray-50);
        border: none;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-cancel {
        padding: 10px 20px;
        background: white;
        border: 1px solid var(--gray-300);
        border-radius: var(--radius);
        color: var(--gray-700);
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-cancel:hover {
        background: var(--gray-100);
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: none;
        border-radius: var(--radius);
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-submit.pink {
        background: linear-gradient(135deg, #ec4899, #be185d);
    }

    .btn-submit.blue {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    }

    .btn-submit.green {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .btn-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .profile-card-content {
            padding: 0 20px 20px;
        }

        .profile-info-section {
            padding-top: 20px;
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-name {
            font-size: 1.5rem;
        }

        .profile-stats {
            width: 100%;
            justify-content: space-around;
            padding-top: 16px;
            border-top: 1px solid var(--gray-200);
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .info-row {
            flex-direction: column;
            gap: 4px;
        }

        .info-value {
            text-align: left;
        }

        .info-value.address {
            max-width: 100%;
            text-align: left;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .tab-btn span:not(.tab-count) {
            display: none;
        }
    }
</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ===== TAB MANAGER =====
    const TabManager = (function() {
        function init() {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', () => switchTab(btn.dataset.tab));
            });
        }

        function switchTab(tabId) {
            // Update buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.tab === tabId);
            });

            // Update panels
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.toggle('active', panel.id === `panel-${tabId}`);
            });
        }

        document.addEventListener('DOMContentLoaded', init);
        return {
            switchTab
        };
    })();

    // ===== FAMILY MANAGER =====
    const FamilyManager = (function() {
        'use strict';

        const CONFIG = {
            baseUrl: "{{ url('/marbot') }}",
            csrfToken: "{{ csrf_token() }}",
            marboutId: "{{ $marbout->id_marbout }}"
        };

        const modals = {};
        const endpoints = {
            pasangan: 'keluarga',
            anak: 'anak',
            orangtua: 'orangtua'
        };

        function init() {
            modals.pasangan = new bootstrap.Modal(document.getElementById('modalPasangan'));
            modals.anak = new bootstrap.Modal(document.getElementById('modalAnak'));
            modals.orangtua = new bootstrap.Modal(document.getElementById('modalOrangTua'));

            // Form submissions
            document.getElementById('formPasangan').addEventListener('submit', e => handleSubmit(e, 'pasangan'));
            document.getElementById('formAnak').addEventListener('submit', e => handleSubmit(e, 'anak'));
            document.getElementById('formOrangTua').addEventListener('submit', e => handleSubmit(e, 'orangtua'));

            // Reset on modal close
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('hidden.bs.modal', () => {
                    modal.querySelector('form').reset();
                    const idField = modal.querySelector('input[id$="_id"]');
                    if (idField) idField.value = '';
                });
            });
        }

        function openModal(type, title = null) {
            const titles = {
                pasangan: 'Tambah Data Pasangan',
                anak: 'Tambah Data Anak',
                orangtua: 'Tambah Data Orang Tua'
            };

            const modalTitle = type === 'orangtua' ? 'modalOrangTuaTitle' : `modal${capitalize(type)}Title`;
            document.getElementById(modalTitle).textContent = title || titles[type];
            document.getElementById(`${type}_id`).value = '';
            modals[type].show();
        }

        async function editPasangan(id) {
            await loadAndEdit('pasangan', id);
        }
        async function editAnak(id) {
            await loadAndEdit('anak', id);
        }
        async function editOrangtua(id) {
            await loadAndEdit('orangtua', id);
        }

        async function loadAndEdit(type, id) {
            try {
                showLoading();
                const response = await fetch(`${CONFIG.baseUrl}/${endpoints[type]}/${id}/edit-ajax`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) throw new Error('Gagal memuat data');

                const data = await response.json();
                Swal.close();

                populateForm(type, data);

                const editTitles = {
                    pasangan: 'Edit Data Pasangan',
                    anak: 'Edit Data Anak',
                    orangtua: 'Edit Data Orang Tua'
                };

                openModal(type, editTitles[type]);
            } catch (error) {
                showError(error.message);
            }
        }

        function populateForm(type, data) {
            const mappings = {
                pasangan: {
                    'pasangan_id': 'id_datakel',
                    'pasangan_nama': 'namadatakel',
                    'pasangan_nik': 'nik',
                    'pasangan_status': 'status_hub',
                    'pasangan_tempat_lahir': 'tempat_lahir',
                    'pasangan_tgl_lahir': 'tgl_lahir',
                    'pasangan_pendidikan': 'pendidikan',
                    'pasangan_pekerjaan': 'pekerjaan'
                },
                anak: {
                    'anak_id': 'id_datakel2',
                    'anak_nama': 'namadatakel2',
                    'anak_nik': 'nik2',
                    'anak_status': 'status_hub2',
                    'anak_jenkel': 'jenkel2',
                    'anak_tempat_lahir': 'tempat_lahir2',
                    'anak_tgl_lahir': 'tgl_lahir2',
                    'anak_pendidikan': 'pendidikan2',
                    'anak_pekerjaan': 'pekerjaan2'
                },
                orangtua: {
                    'orangtua_id': 'id_datakel3',
                    'orangtua_nama': 'namadatakel3',
                    'orangtua_nik': 'nik3',
                    'orangtua_status': 'status_hub3',
                    'orangtua_tempat_lahir': 'tempat_lahir3',
                    'orangtua_tgl_lahir': 'tgl_lahir3',
                    'orangtua_pendidikan': 'pendidikan3',
                    'orangtua_pekerjaan': 'pekerjaan3'
                }
            };

            Object.entries(mappings[type]).forEach(([elementId, dataKey]) => {
                const element = document.getElementById(elementId);
                if (element) element.value = data[dataKey] || '';
            });
        }

        async function handleSubmit(e, type) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const id = document.getElementById(`${type}_id`).value;
            const url = id ?
                `${CONFIG.baseUrl}/${endpoints[type]}/${id}` :
                `${CONFIG.baseUrl}/${endpoints[type]}`;

            if (id) formData.append('_method', 'PUT');

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalHtml = submitBtn.innerHTML;

            try {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

                const response = await fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': CONFIG.csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    if (response.status === 422 && result.errors) {
                        throw new Error(Object.values(result.errors).flat().join('<br>'));
                    }
                    throw new Error(result.message || 'Terjadi kesalahan');
                }

                modals[type].hide();

                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data berhasil disimpan',
                    timer: 1500,
                    showConfirmButton: false
                });

                location.reload();
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    html: error.message
                });
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
            }
        }

        function confirmDelete(type, id) {
            const labels = {
                pasangan: 'Pasangan',
                anak: 'Anak',
                orangtua: 'Orang Tua'
            };

            Swal.fire({
                title: `Hapus Data ${labels[type]}?`,
                text: 'Data yang sudah dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) deleteData(type, id);
            });
        }

        async function deleteData(type, id) {
            try {
                showLoading('Menghapus...');

                const response = await fetch(`${CONFIG.baseUrl}/${endpoints[type]}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': CONFIG.csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) throw new Error('Gagal menghapus data');

                await Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Data berhasil dihapus',
                    timer: 1500,
                    showConfirmButton: false
                });

                location.reload();
            } catch (error) {
                showError(error.message);
            }
        }

        // Utilities
        function capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        function showLoading(text = 'Memuat...') {
            Swal.fire({
                title: text,
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });
        }

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: message
            });
        }

        document.addEventListener('DOMContentLoaded', init);

        return {
            openModal,
            editPasangan,
            editAnak,
            editOrangtua,
            delete: confirmDelete
        };
    })();
</script>
@endpush