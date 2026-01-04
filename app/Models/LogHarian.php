<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogHarian extends Model
{
    protected $table = 'log_harian';

    protected $fillable = [
        'user_id',
        'tanggal',
        'deskripsi',
        'status',
        'catatan_verifikasi',
        'disetujui_oleh',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function disetujuiOleh()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }
}
