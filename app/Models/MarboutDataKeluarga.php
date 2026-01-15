<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarboutDataKeluarga extends Model
{
    protected $table = 'marbout_datakel';
    protected $primaryKey = 'id_datakel';
    public $timestamps = false;

    protected $fillable = [
        'nik',
        'namadatakel',
        'tempat_lahir',
        'tgl_lahir',
        'pendidikan',
        'pekerjaan',
        'status_hub',
        'id_marbout',
        'foto'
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
     * Accessor untuk foto URL
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto && file_exists(public_path('uploads/keluarga/' . $this->foto))) {
            return asset('uploads/keluarga/' . $this->foto);
        }
        return asset('images/default-avatar.png');
    }

    /**
     * Scope untuk filter berdasarkan status hubungan
     */
    public function scopeStatusHubungan($query, $status)
    {
        return $query->where('status_hub', $status);
    }
}
