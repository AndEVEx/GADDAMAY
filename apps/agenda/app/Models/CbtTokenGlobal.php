<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CbtTokenGlobal extends Model
{
    protected $table = 'cbt_token_global';

    protected $fillable = [
        'token',
        'waktu_dibuat',
        'waktu_kadaluarsa',
    ];

    protected $casts = [
        'waktu_dibuat' => 'datetime',
        'waktu_kadaluarsa' => 'datetime',
    ];

    public static function getOrRefresh(bool $force = false): self
    {
        $row = self::first();
        $now = now();

        if ($force || !$row || $now->gt($row->waktu_kadaluarsa)) {
            $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            $token = substr(str_shuffle($chars), 0, 6);
            $expires = $now->copy()->addMinutes(15);

            if ($row) {
                $row->update([
                    'token' => $token,
                    'waktu_dibuat' => $now,
                    'waktu_kadaluarsa' => $expires,
                ]);
            } else {
                $row = self::create([
                    'token' => $token,
                    'waktu_dibuat' => $now,
                    'waktu_kadaluarsa' => $expires,
                ]);
            }
        }

        return $row->fresh();
    }
}
