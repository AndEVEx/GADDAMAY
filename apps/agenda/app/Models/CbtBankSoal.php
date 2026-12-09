<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtBankSoal extends Model
{
    protected $table = 'cbt_bank_soal';

    protected $fillable = [
        'mata_pelajaran_id',
        'kode_mapel',
        'nama_mapel',
        'kode_bank_soal',
        'peruntukan_kelas',
        'peruntukan_jurusan',
        'jumlah_soal',
        'jumlah_opsi',
        'kkm',
        'created_by_user_id',
    ];

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function butirSoal(): HasMany
    {
        return $this->hasMany(CbtButirSoal::class, 'cbt_bank_soal_id');
    }

    public function jadwalUjian(): HasMany
    {
        return $this->hasMany(CbtJadwalUjian::class, 'cbt_bank_soal_id');
    }

    /**
     * Ekspor bank soal ke format JSON cache agar performa runner cepat.
     */
    public function syncJsonCache(): array
    {
        $soalList = $this->butirSoal()->orderBy('id')->get();
        $dataJson = [];
        foreach ($soalList as $s) {
            $dataJson[] = [
                'id_soal' => $s->id,
                'tipe_soal' => $s->tipe_soal,
                'soal' => $s->teks_pertanyaan,
                'opsi' => $s->data_opsi,
                'kunci' => $s->kunci_jawaban,
            ];
        }

        $dir = storage_path('app/cbt_json_soal');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($dir . '/' . $this->kode_bank_soal . '.json', json_encode($dataJson, JSON_PRETTY_PRINT));

        return $dataJson;
    }
}
