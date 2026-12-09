<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbtRiwayatUjian extends Model
{
    protected $table = 'cbt_riwayat_ujian';

    protected $fillable = [
        'cbt_jadwal_id',
        'cbt_peserta_id',
        'waktu_mulai',
        'waktu_selesai',
        'skor_akhir',
        'nilai_esai',
        'total',
        'status_ujian',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'skor_akhir' => 'float',
        'nilai_esai' => 'float',
        'total' => 'float',
    ];

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(CbtJadwalUjian::class, 'cbt_jadwal_id');
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(CbtPeserta::class, 'cbt_peserta_id');
    }
}
