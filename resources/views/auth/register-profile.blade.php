@extends('layouts.auth')
@section('title', 'Data Diri')
@section('content')
<div class="brand"><img src="{{ asset('images/logounima.png') }}" alt="UNIMA" class="logo"><h1>Lengkapi Data</h1></div>
<div class="steps">
    <div class="step done">✓</div>
    <div class="step done">✓</div>
    <div class="step done">✓</div>
    <div class="step active">4</div>
</div>
<h2>Data Mahasiswa</h2>
<p class="subtitle">Isi data berikut untuk menyelesaikan pendaftaran</p>

@if($errors->any())
    <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif

<form method="POST" action="{{ route('register.profile') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" value="{{ old('nim') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control" required>
            <option value="">-- Pilih --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">Foto Profile (Opsional)</label>
        <input type="file" name="foto_profile" class="form-control" accept="image/*">
        <small style="color:#64748b; font-size:12px;">Max 2MB, format: JPG/PNG</small>
    </div>
    <button type="submit" class="btn-primary">Selesaikan Pendaftaran</button>
</form>
@endsection