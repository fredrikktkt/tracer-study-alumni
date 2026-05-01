@extends('layouts.auth')
@section('title', 'Buat Password')
@section('content')
<div class="brand"><img src="{{ asset('images/logounima.png') }}" alt="UNIMA" class="logo"><h1>Buat Password</h1></div>
<div class="steps">
    <div class="step done">✓</div>
    <div class="step done">✓</div>
    <div class="step active">3</div>
    <div class="step">4</div>
</div>
<h2>Buat Password Anda</h2>
<p class="subtitle">Password harus kuat untuk keamanan akun</p>

@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

<form method="POST" action="{{ route('register.password') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" required>
        <ul class="password-rules" id="rules">
            <li id="r1"><i class="bi bi-circle"></i> Minimal 8 karakter</li>
            <li id="r2"><i class="bi bi-circle"></i> Huruf besar (A-Z)</li>
            <li id="r3"><i class="bi bi-circle"></i> Huruf kecil (a-z)</li>
            <li id="r4"><i class="bi bi-circle"></i> Angka (0-9)</li>
            <li id="r5"><i class="bi bi-circle"></i> Simbol (@$!%*#?&)</li>
        </ul>
    </div>
    <div class="form-group">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button type="submit" class="btn-primary">Lanjutkan</button>
</form>
@push('scripts')
<script>
document.getElementById('password').addEventListener('input', function(e) {
    const v = e.target.value;
    const checks = { r1: v.length >= 8, r2: /[A-Z]/.test(v), r3: /[a-z]/.test(v), r4: /[0-9]/.test(v), r5: /[@$!%*#?&]/.test(v) };
    for (let k in checks) {
        const el = document.getElementById(k);
        el.classList.toggle('valid', checks[k]);
        el.querySelector('i').className = checks[k] ? 'bi bi-check-circle-fill' : 'bi bi-circle';
    }
});
</script>
@endpush
@endsection