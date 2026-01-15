<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marbout extends Model
{
    protected $table = 'tbl_marbout';
    protected $primaryKey = 'id_marbout';
    public $timestamps = false;

    protected $fillable = [
        'nip',
        'tempat_lahir',
        'tgl_lahir',
        'jenkel',
        'goldar',
        'status_nikah',
        'status_kepeg',
        'alamat',
        'id_user',
        'id_unitkerja'
    ];

    /**
     * Relasi ke tabel users
     * Foreign Key: id_user (di tbl_marbout)
     * Owner Key: id_user (di tbl_user) - PRIMARY KEY tbl_user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi ke tabel unit kerja
     */
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unitkerja', 'id_unitkerja');
    }

    /**
     * Relasi ke data keluarga (Pasangan)
     */
    public function dataKeluarga()
    {
        return $this->hasMany(MarboutDataKeluarga::class, 'id_marbout', 'id_marbout');
    }

    /**
     * Relasi ke data anak
     */
    public function dataAnak()
    {
        return $this->hasMany(MarboutDataKeluarga2::class, 'id_marbout', 'id_marbout');
    }

    /**
     * Relasi ke data orang tua
     */
    public function dataOrangTua()
    {
        return $this->hasMany(MarboutDataKeluarga3::class, 'id_marbout', 'id_marbout');
    }

    /**
     * Relasi ke jabatan
     */
    public function jabatan()
    {
        return $this->hasMany(MarboutJabatan::class, 'id_marbout', 'id_marbout');
    }

    /**
     * Get jabatan aktif terakhir
     */
    public function jabatanAktif()
    {
        return $this->hasOne(MarboutJabatan::class, 'id_marbout', 'id_marbout')
            ->latest('tglsk_jabatan');
    }

    /**
     * Accessor untuk umur
     */
    public function getUmurAttribute()
    {
        if (!$this->tgl_lahir) {
            return null;
        }

        try {
            $tanggalLahir = \Carbon\Carbon::parse($this->tgl_lahir);
            return $tanggalLahir->age;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Accessor untuk nama lengkap dari user
     */
    public function getNamaLengkapAttribute()
    {
        return $this->user ? $this->user->nama_user : '-';
    }

    /**
     * Scope untuk filter berdasarkan status kepegawaian
     */
    public function scopeStatusKepegawaian($query, $status)
    {
        return $query->where('status_kepeg', $status);
    }

    /**
     * Scope untuk filter berdasarkan jenis kelamin
     */
    public function scopeJenisKelamin($query, $jenkel)
    {
        return $query->where('jenkel', $jenkel);
    }
}
