<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarboutDataKeluarga2 extends Model
{
    protected $table = 'marbout_datakel2';
    protected $primaryKey = 'id_datakel2';
    public $timestamps = false;

    protected $fillable = [
        'nik2',
        'namadatakel2',
        'tempat_lahir2',
        'tgl_lahir2',
        'jenkel2',
        'pendidikan2',
        'pekerjaan2',
        'status_hub2',
        'foto2',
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
        if (!$this->tgl_lahir2) {
            return null;
        }

        try {
            $tanggalLahir = \Carbon\Carbon::parse($this->tgl_lahir2);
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
        if ($this->foto2 && file_exists(public_path('uploads/anak/' . $this->foto2))) {
            return asset('uploads/anak/' . $this->foto2);
        }
        return asset('images/default-avatar.png');
    }

    /**
     * Scope untuk filter berdasarkan jenis kelamin
     */
    public function scopeJenisKelamin($query, $jenkel)
    {
        return $query->where('jenkel2', $jenkel);
    }

    /**
     * Scope untuk filter berdasarkan status hubungan
     */
    public function scopeStatusHubungan($query, $status)
    {
        return $query->where('status_hub2', $status);
    }
}
