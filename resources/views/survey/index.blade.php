@extends('layouts.app')
@section('title', 'Survey Pekerjaan')
@section('page-title', 'Survey Pekerjaan Alumni')
@section('content')
<div class="card-custom">
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('survey.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Status Pekerjaan Saat Ini *</label>
            <select name="status_pekerjaan" class="form-select" required>
                <option value="">-- Pilih --</option>
                @foreach(['Bekerja','Belum Bekerja','Wirausaha','Melanjutkan Studi'] as $s)
                    <option value="{{ $s }}" {{ ($survey->status_pekerjaan ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Nama Perusahaan/Instansi</label>
            <input type="text" name="nama_perusahaan" class="form-control" value="{{ $survey->nama_perusahaan ?? '' }}">
        </div>
        <div class="form-group">
            <label class="form-label">Posisi/Jabatan</label>
            <input type="text" name="posisi_jabatan" class="form-control" value="{{ $survey->posisi_jabatan ?? '' }}">
        </div>
        <div class="form-group">
            <label class="form-label">Bidang Industri</label>
            <input type="text" name="bidang_industri" class="form-control" value="{{ $survey->bidang_industri ?? '' }}">
        </div>
        <div class="form-group">
            <label class="form-label">Kesesuaian dengan Jurusan</label>
            <select name="kesesuaian_jurusan" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach(['Sangat Sesuai','Sesuai','Kurang Sesuai','Tidak Sesuai'] as $s)
                    <option value="{{ $s }}" {{ ($survey->kesesuaian_jurusan ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Range Gaji</label>
            <select name="gaji_range" class="form-select">
                <option value="">-- Pilih --</option>
                <option value="1" {{ ($survey->gaji_range ?? '') == 1 ? 'selected' : '' }}>< 3 Juta</option>
                <option value="2" {{ ($survey->gaji_range ?? '') == 2 ? 'selected' : '' }}>3 - 5 Juta</option>
                <option value="3" {{ ($survey->gaji_range ?? '') == 3 ? 'selected' : '' }}>5 - 10 Juta</option>
                <option value="4" {{ ($survey->gaji_range ?? '') == 4 ? 'selected' : '' }}>> 10 Juta</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Waktu Tunggu Mendapat Kerja (bulan)</label>
            <input type="number" name="waktu_tunggu_kerja" class="form-control" value="{{ $survey->waktu_tunggu_kerja ?? '' }}" min="0">
        </div>
        <div class="form-group">
            <label class="form-label">Lokasi Kerja</label>
            <input type="text" name="lokasi_kerja" class="form-control" value="{{ $survey->lokasi_kerja ?? '' }}">
        </div>
        <div class="form-group">
            <label class="form-label">Saran untuk UNIMA</label>
            <textarea name="saran" class="form-control" rows="4">{{ $survey->saran ?? '' }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Simpan Survey</button>
    </form>
</div>
@endsection