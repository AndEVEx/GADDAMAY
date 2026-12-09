<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CbtPengaturan extends Model
{
    protected $table = 'cbt_pengaturan';

    protected $fillable = [
        'nama_aplikasi',
        'nama_sekolah',
        'npsn',
        'jenjang',
        'kepala_sekolah',
        'nip',
        'tahun_pelajaran',
        'id_server',
        'alamat',
        'no_telp',
        'email',
        'logo',
        'ttd',
        'blokir_browser',
        'exambro_user_agent',
    ];
}
