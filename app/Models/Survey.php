<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'user_id', 'status_pekerjaan', 'nama_perusahaan', 'posisi_jabatan',
        'bidang_industri', 'kesesuaian_jurusan', 'gaji_range',
        'waktu_tunggu_kerja', 'lokasi_kerja', 'saran'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}