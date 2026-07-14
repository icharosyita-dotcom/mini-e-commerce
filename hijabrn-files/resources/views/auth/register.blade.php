@extends('layouts.app')
@section('title','Daftar')
@section('content')
<div style="max-width:460px;margin:3rem auto">
    <div style="text-align:center;margin-bottom:2rem">
        <div style="font-size:3rem">✨</div>
        <h1 style="font-family:'Playfair Display',serif;font-size:1.75rem;color:#1F2937;margin-top:.5rem">Buat Akun Baru</h1>
        <p style="color:#6B7280;margin-top:.4rem;font-size:.9rem">Bergabung bersama ribuan pembeli HijabRN</p>
    </div>
    <div class="card" style="padding:2rem">
        <form action="/register" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama kamu" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@kamu.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.8rem">Buat Akun</button>
        </form>
        <p style="text-align:center;margin-top:1.25rem;font-size:.875rem;color:#6B7280">
            Sudah punya akun? <a href="/login" style="color:#9B6B7A;font-weight:600">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
