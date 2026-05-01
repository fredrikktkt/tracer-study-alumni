@extends('layouts.app')
@section('title', 'Profile')
@section('page-title', 'Profile Saya')
@section('content')
<div class="card-custom">
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('alumni.update') }}" enctype="multipart/form-data">
        @csrf
        <div style="text-align:center; margin-bottom:25px;">
            @if($alumni->foto_profile)
                <img src="{{ asset('storage/'.$alumni->foto_profile) }}" style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:4px solid #eff6ff;">
            @else
                <div style="width:120px; height:120px; border-radius:50%; background:var(--primary); color:white; display:inline-flex; align-items:center; justify-content:center; font-size:42px; font-weight:600;">
                    {{ strtoupper(substr($alumni->nama_lengkap, 0, 1)) }}
                </div>
            @endif
            <div class="form-group" style="margin-top:15px;">
                <input type="file" name="foto_profile" accept="image/*" class="form-control">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:18px;">
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="{{ $alumni->nama_lengkap }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">NIM</label>
                <input type="text" class="form-control" value="{{ $alumni->nim }}" disabled>
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="{{ $alumni->no_telepon }}">
            </div>
            <div class="form-group">
                <label class="form-label">Fakultas</label>
                <input type="text" name="fakultas" class="form-control" value="{{ $alumni->fakultas }}">
            </div>
            <div class="form-group">
                <label class="form-label">Program Studi</label>
                <input type="text" name="program_studi" class="form-control" value="{{ $alumni->program_studi }}">
            </div>
            <div class="form-group">
                <label class="form-label">Tahun Lulus</label>
                <input type="number" name="tahun_lulus" class="form-control" value="{{ $alumni->tahun_lulus }}" min="2000" max="{{ date('Y') }}">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ $alumni->alamat }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </form>
</div>
@endsection