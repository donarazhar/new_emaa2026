<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarboutJabatan extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini
     */
    protected $table = 'marbout_jabatan';

    /**
     * Primary key tabel
     */
    protected $primaryKey = 'id_jabatan';

    /**
     * Kolom yang dapat diisi secara mass-assignment
     */
    protected $fillable = [
        'nosk_jabatan',
        'tglsk_jabatan',
        'filesk_jabatan',
        'ukuran_file',
        'id_marbout',
        'id_katjabatan',
        'id_kateselon',
    ];

    /**
     * Nonaktifkan timestamps
     */
    public $timestamps = false;

    /**
     * Relasi ke tabel tbl_marbout (karyawan)
     */
    public function marbout()
    {
        return $this->belongsTo(Marbout::class, 'id_marbout', 'id_marbout');
    }

    /**
     * Relasi ke kategori jabatan
     */
    public function kategoriJabatan()
    {
        return $this->belongsTo(MarboutKategoriJabatan::class, 'id_katjabatan', 'id_katjabatan');
    }

    /**
     * Relasi ke kategori eselon
     */
    public function kategoriEselon()
    {
        return $this->belongsTo(MarboutKategoriEselon::class, 'id_kateselon', 'id_kateselon');
    }
}
