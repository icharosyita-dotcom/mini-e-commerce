@extends('layouts.app')
@section('title','Masuk')
@section('content')
<div style="max-width:420px;margin:3rem auto">
    <div style="text-align:center;margin-bottom:2rem">
        <div style="font-size:3rem">🌸</div>
        <h1 style="font-family:'Playfair Display',serif;font-size:1.75rem;color:#1F2937;margin-top:.5rem">Selamat Datang</h1>
        <p style="color:#6B7280;margin-top:.4rem;font-size:.9rem">Masuk ke akun HijabRN kamu</p>
    </div>
    <div class="card" style="padding:2rem">
        <form action="/login" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@kamu.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.5rem">
                <input type="checkbox" name="remember" id="remember" value="1">
                <label for="remember" style="font-size:.875rem;color:#6B7280">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.8rem">Masuk</button>
        </form>
        <p style="text-align:center;margin-top:1.25rem;font-size:.875rem;color:#6B7280">
            Belum punya akun? <a href="/register" style="color:#9B6B7A;font-weight:600">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
