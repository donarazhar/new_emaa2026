<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsalSurat extends Model
{
    protected $table = 'tbl_asalsurat';
    protected $primaryKey = 'id_asalsurat';
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        'kode_asalsurat',
        'nama_asalsurat',
        'deskripsi',
    ];

    /**
     * Relasi ke TransaksiSurat
     */
    public function transaksiSurat()
    {
        return $this->hasMany(TransaksiSurat::class, 'id_asalsurat', 'id_asalsurat');
    }

    /**
     * Scope untuk filter surat internal
     */
    public function scopeInternal($query)
    {
        return $query->where('nama_asalsurat', 'Surat Internal');
    }

    /**
     * Scope untuk filter surat eksternal
     */
    public function scopeEksternal($query)
    {
        return $query->where('nama_asalsurat', 'Surat Eksternal');
    }
}
