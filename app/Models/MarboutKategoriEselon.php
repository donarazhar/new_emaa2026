<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarboutKategoriEselon extends Model
{
    use HasFactory;

    protected $table = 'marbout_kategori_eselon';

    protected $primaryKey = 'id_kateselon';

    protected $fillable = [
        'namaeselon',
    ];

    public $timestamps = false;

    public function jabatan()
    {
        return $this->hasMany(MarboutJabatan::class, 'id_kateselon', 'id_kateselon');
    }
}
