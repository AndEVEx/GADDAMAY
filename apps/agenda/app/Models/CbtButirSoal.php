<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbtButirSoal extends Model
{
    protected $table = 'cbt_butir_soal';

    protected $fillable = [
        'cbt_bank_soal_id',
        'kode_bank_soal',
        'tipe_soal',
        'teks_pertanyaan',
        'data_opsi_json',
        'kunci_jawaban_json',
    ];

    public function bankSoal(): BelongsTo
    {
        return $this->belongsTo(CbtBankSoal::class, 'cbt_bank_soal_id');
    }

    public function getDataOpsiAttribute(): mixed
    {
        return $this->data_opsi_json ? json_decode($this->data_opsi_json, true) : null;
    }

    public function getKunciJawabanAttribute(): mixed
    {
        return $this->kunci_jawaban_json ? json_decode($this->kunci_jawaban_json, true) : null;
    }
}
