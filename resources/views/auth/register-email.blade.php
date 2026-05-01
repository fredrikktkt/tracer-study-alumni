@extends('layouts.auth')
@section('title', 'Registrasi')
@section('content')
<div class="brand">
    <img src="{{ asset('images/logounima.png') }}" alt="UNIMA" class="logo">
    <h1>Tracer Study UNIMA</h1>
</div>
<div class="steps">
    <div class="step active">1</div>
    <div class="step">2</div>
    <div class="step">3</div>
    <div class="step">4</div>
</div>
<h2>Daftar Akun Baru</h2>
<p class="subtitle">Masukkan email UNIMA Anda untuk memulai</p>

@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

<form method="POST" action="{{ route('register.email') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">Email UNIMA</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}"
               placeholder="nim@unima.ac.id" pattern=".+@unima\.ac\.id" required>
        <small style="color:#64748b; font-size:12px;">Hanya email @unima.ac.id yang diperbolehkan</small>
    </div>
    <button type="submit" class="btn-primary">Kirim Kode Verifikasi</button>
</form>
<div class="link-text">
    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
</div>
@endsection