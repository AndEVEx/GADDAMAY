<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtJadwalUjian extends Model
{
    protected $table = 'cbt_jadwal_ujian';

    protected $fillable = [
        'cbt_bank_soal_id',
        'kode_bank_soal',
        'jenis_ujian',
        'sesi',
        'waktu_mulai',
        'waktu_selesai',
        'lama_ujian',
        'waktu_minimal',
        'opsi_token',
        'opsi_hasil',
        'opsi_reset',
        'acak_soal',
        'acak_opsi',
        'token_string',
        'status',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'opsi_token' => 'boolean',
        'opsi_hasil' => 'boolean',
        'opsi_reset' => 'boolean',
        'acak_soal' => 'boolean',
        'acak_opsi' => 'boolean',
    ];

    public function bankSoal(): BelongsTo
    {
        return $this->belongsTo(CbtBankSoal::class, 'cbt_bank_soal_id');
    }

    public function jawabanPeserta(): HasMany
    {
        return $this->hasMany(CbtJawabanPeserta::class, 'cbt_jadwal_id');
    }

    public function riwayatUjian(): HasMany
    {
        return $this->hasMany(CbtRiwayatUjian::class, 'cbt_jadwal_id');
    }
}
