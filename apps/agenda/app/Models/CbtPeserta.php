<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtPeserta extends Model
{
    protected $table = 'cbt_peserta';

    protected $fillable = [
        'siswa_id',
        'no_ujian',
        'nama',
        'kelas',
        'jurusan',
        'username',
        'password',
        'sesi',
        'ruang',
        'foto',
        'status',
        'is_login',
        'waktu_mulai_ujian',
    ];

    protected $casts = [
        'is_login' => 'boolean',
        'waktu_mulai_ujian' => 'datetime',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(CbtJawabanPeserta::class, 'cbt_peserta_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(CbtRiwayatUjian::class, 'cbt_peserta_id');
    }
}
