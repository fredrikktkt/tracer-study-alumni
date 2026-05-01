@extends('layouts.auth')
@section('title', 'Login')
@section('content')
<div class="brand">
    <img src="{{ asset('images/logounima.png') }}" alt="UNIMA" class="logo">
    <h1>Tracer Study UNIMA</h1>
    <p>Universitas Negeri Manado</p>
</div>
<h2>Masuk ke Akun Anda</h2>
<p class="subtitle">Gunakan email @unima.ac.id untuk masuk</p>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">Email UNIMA</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@unima.ac.id" required>
    </div>
    <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
    </div>
    <div class="form-group" style="display:flex; align-items:center; font-size:13px;">
        <input type="checkbox" name="remember" id="remember" style="margin-right:6px;">
        <label for="remember">Ingat saya</label>
    </div>
    <button type="submit" class="btn-primary">Masuk</button>
</form>
<div class="link-text">
    Belum punya akun? <a href="{{ route('register.email') }}">Daftar sekarang</a>
</div>
@endsection