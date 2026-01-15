<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarboutKategoriJabatan extends Model
{
    use HasFactory;

    protected $table = 'marbout_kategori_jabatan';

    protected $primaryKey = 'id_katjabatan';

    protected $fillable = [
        'namajabatan',
    ];

    public $timestamps = false;

    public function jabatan()
    {
        return $this->hasMany(MarboutJabatan::class, 'id_katjabatan', 'id_katjabatan');
    }
}
