<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    protected $table = 'tbl_unitkerja';
    protected $primaryKey = 'id_unitkerja';
    public $timestamps = false;

    protected $fillable = [
        'nama_unitkerja',
        'alamat_unitkerja',
        'n_unitkerja',
        's_unitkerja'
    ];

    /**
     * Relasi ke tabel marbout (karyawan)
     */
    public function marbout()
    {
        return $this->hasMany(Marbout::class, 'id_unitkerja', 'id_unitkerja');
    }
}
