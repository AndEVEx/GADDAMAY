<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbtJawabanPeserta extends Model
{
    protected $table = 'cbt_jawaban_peserta';

    protected $fillable = [
        'cbt_jadwal_id',
        'cbt_peserta_id',
        'cbt_butir_soal_id',
        'jawaban_siswa',
        'status_ragu',
    ];

    protected $casts = [
        'status_ragu' => 'boolean',
    ];

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(CbtJadwalUjian::class, 'cbt_jadwal_id');
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(CbtPeserta::class, 'cbt_peserta_id');
    }

    public function butirSoal(): BelongsTo
    {
        return $this->belongsTo(CbtButirSoal::class, 'cbt_butir_soal_id');
    }
}
