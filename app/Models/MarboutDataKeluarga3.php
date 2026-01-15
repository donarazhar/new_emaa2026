<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarboutDataKeluarga3 extends Model
{
    protected $table = 'marbout_datakel3';
    protected $primaryKey = 'id_datakel3';
    public $timestamps = false;

    protected $fillable = [
        'nik3',
        'namadatakel3',
        'tempat_lahir3',
        'tgl_lahir3',
        'pendidikan3',
        'pekerjaan3',
        'status_hub3',
        'foto3',
        'id_marbout'
    ];

    /**
     * Relasi ke tabel marbout
     */
    public function marbout()
    {
        return $this->belongsTo(Marbout::class, 'id_marbout', 'id_marbout');
    }

    /**
     * Accessor untuk umur
     */
    public function getUmurAttribute()
    {
        if (!$this->tgl_lahir3) {
            return null;
        }

        try {
            $tanggalLahir = \Carbon\Carbon::parse($this->tgl_lahir3);
            return $tanggalLahir->age;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Accessor untuk foto URL
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto3 && file_exists(public_path('uploads/orangtua/' . $this->foto3))) {
            return asset('uploads/orangtua/' . $this->foto3);
        }
        return asset('images/default-avatar.png');
    }

    /**
     * Scope untuk filter berdasarkan status hubungan
     */
    public function scopeStatusHubungan($query, $status)
    {
        return $query->where('status_hub3', $status);
    }
}
