<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TransaksiSurat extends Model
{
    protected $table = 'tbl_transaksisurat';
    protected $primaryKey = 'id_transaksisurat';
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        'tahun',
        'nomor_urut',
        'no_transaksisurat',
        'tgl_masuksurat',
        'perihal',
        'id_kategori',
        'id_asalsurat',
        'suratdari',
        'disposisi',
        'status',
    ];

    protected $casts = [
        'id_kategori' => 'integer',
        'id_asalsurat' => 'integer',
        'tahun' => 'integer',
        'nomor_urut' => 'integer',
    ];

    /**
     * Boot method untuk auto-set tahun dan nomor_urut
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($surat) {
            // Set tahun dari tanggal masuk surat
            $tahun = date('Y', strtotime($surat->tgl_masuksurat));
            $surat->tahun = $tahun;

            // Get nomor urut berikutnya untuk tahun ini
            $surat->nomor_urut = static::getNextNomorUrut($tahun);
        });

        // Update tahun saat tanggal diubah
        static::updating(function ($surat) {
            if ($surat->isDirty('tgl_masuksurat')) {
                $tahunBaru = date('Y', strtotime($surat->tgl_masuksurat));
                $tahunLama = $surat->getOriginal('tahun');

                // Jika tahun berubah, update nomor urut
                if ($tahunBaru != $tahunLama) {
                    $surat->tahun = $tahunBaru;
                    $surat->nomor_urut = static::getNextNomorUrut($tahunBaru);
                }
            }
        });
    }

    /**
     * Get nomor urut berikutnya untuk tahun tertentu
     */
    public static function getNextNomorUrut($tahun)
    {
        $lastSurat = static::where('tahun', $tahun)
            ->orderBy('nomor_urut', 'desc')
            ->lockForUpdate() // Prevent race condition
            ->first();

        return $lastSurat ? $lastSurat->nomor_urut + 1 : 1;
    }

    /**
     * Get formatted ID untuk tampilan (2026-0001)
     */
    public function getFormattedIdAttribute()
    {
        return $this->tahun . '-' . str_pad($this->nomor_urut, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Relasi ke Kategori
     */
    public function kategori()
    {
        return $this->belongsTo(KategoriSurat::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Relasi ke AsalSurat
     */
    public function asalSurat()
    {
        return $this->belongsTo(AsalSurat::class, 'id_asalsurat', 'id_asalsurat');
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter berdasarkan kategori
     */
    public function scopeByKategori($query, $kategoriId)
    {
        return $query->where('id_kategori', $kategoriId);
    }

    /**
     * Scope untuk filter berdasarkan asal surat
     */
    public function scopeByAsalSurat($query, $asalSuratId)
    {
        return $query->where('id_asalsurat', $asalSuratId);
    }

    /**
     * Scope untuk filter berdasarkan tahun
     */
    public function scopeByTahun($query, $tahun)
    {
        return $query->where('tahun', $tahun);
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('no_transaksisurat', 'like', "%{$search}%")
                ->orWhere('perihal', 'like', "%{$search}%")
                ->orWhere('suratdari', 'like', "%{$search}%");
        });
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            '1' => 'Belum Disposisi',
            '2' => 'Sedang Proses',
            '3' => 'Selesai',
        ];

        return $labels[$this->status] ?? 'Unknown';
    }
}
