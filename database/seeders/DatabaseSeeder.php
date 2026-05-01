<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Alumni;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===============================================
        // Akun Default untuk Testing oleh Dosen
        // Email    : akuntest@unima.ac.id
        // Password : Tracer@2026
        // ===============================================
        $user = User::updateOrCreate(
            ['email' => 'akuntest@unima.ac.id'],
            [
                'password' => Hash::make('Tracer@2026'),
                'is_verified' => true,
                'profile_completed' => true,
            ]
        );

        Alumni::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nama_lengkap'  => 'Akun Test',
                'nim'           => '20210001001',
                'tempat_lahir'  => 'Manado',
                'tanggal_lahir' => '1995-05-10',
                'jenis_kelamin' => 'Laki-laki',
                'fakultas'      => 'Fakultas Teknik',
                'program_studi' => 'Pendidikan Teknik Informatika',
                'tahun_lulus'   => 2023,
                'no_telepon'    => '081234567890',
                'alamat'        => 'Tondano, Minahasa, Sulawesi Utara',
            ]
        );
    }
}