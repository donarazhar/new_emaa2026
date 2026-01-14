<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriSurat extends Model
{
    protected $table = 'tbl_kategori';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi ke TransaksiSurat
     */
    public function transaksiSurat()
    {
        return $this->hasMany(TransaksiSurat::class, 'id_kategori', 'id_kategori');
    }
}