<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status_pekerjaan', ['Bekerja', 'Belum Bekerja', 'Wirausaha', 'Melanjutkan Studi']);
            $table->string('nama_perusahaan')->nullable();
            $table->string('posisi_jabatan')->nullable();
            $table->string('bidang_industri')->nullable();
            $table->enum('kesesuaian_jurusan', ['Sangat Sesuai', 'Sesuai', 'Kurang Sesuai', 'Tidak Sesuai'])->nullable();
            $table->integer('gaji_range')->nullable()->comment('1=<3jt, 2=3-5jt, 3=5-10jt, 4=>10jt');
            $table->integer('waktu_tunggu_kerja')->nullable()->comment('dalam bulan');
            $table->string('lokasi_kerja')->nullable();
            $table->text('saran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('surveys');
    }
};