<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CbtJenisUjian extends Model
{
    protected $table = 'cbt_jenis_ujian';

    protected $fillable = [
        'kode_ujian',
        'nama_ujian',
        'status',
    ];
}
