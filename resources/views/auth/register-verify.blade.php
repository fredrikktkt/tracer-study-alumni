@extends('layouts.auth')
@section('title', 'Verifikasi Email')
@section('content')
<div class="brand"><img src="{{ asset('images/logounima.png') }}" alt="UNIMA" class="logo"><h1>Verifikasi Email</h1></div>
<div class="steps">
    <div class="step done">✓</div>
    <div class="step active">2</div>
    <div class="step">3</div>
    <div class="step">4</div>
</div>
<h2>Masukkan Kode Verifikasi</h2>
<p class="subtitle">Kode 6 digit telah dikirim ke <strong>{{ $email }}</strong></p>

@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

<form method="POST" action="{{ route('register.verify') }}">
    @csrf
    <input type="hidden" name="email" value="{{ $email }}">
    <div class="form-group">
        <label class="form-label">Kode Verifikasi</label>
        <input type="text" name="code" class="form-control" maxlength="6"
               placeholder="000000" style="text-align:center; font-size:22px; letter-spacing:10px;" required>
    </div>
    <button type="submit" class="btn-primary">Verifikasi</button>
</form>
<div class="link-text">Kode berlaku 10 menit. <a href="{{ route('register.email') }}">Ganti email</a></div>
@endsection