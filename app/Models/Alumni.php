<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';
    protected $fillable = [
        'user_id', 'nama_lengkap', 'nim', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'foto_profile', 'fakultas', 'program_studi',
        'tahun_lulus', 'no_telepon', 'alamat'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}