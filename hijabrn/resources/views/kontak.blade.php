@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="page-header">
    <span class="badge-label">Hubungi Kami</span>
    <h1>Kontak</h1>
    <p>Ada pertanyaan? Kami siap membantu</p>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
    <div>
        <div class="card" style="margin-bottom:1rem">
            <div style="font-size:2rem;margin-bottom:.5rem">📍</div>
            <h3>Alamat</h3>
            <p class="desc">Jl. Nihad, Kota Bandung, Jawa Barat 40111</p>
        </div>
        <div class="card" style="margin-bottom:1rem">
            <div style="font-size:2rem;margin-bottom:.5rem">📧</div>
            <h3>Email</h3>
            <p class="desc">icharosyita@gmail.com</p>
        </div>
        <div class="card">
            <div style="font-size:2rem;margin-bottom:.5rem">📱</div>
            <h3>WhatsApp</h3>
            <p class="desc">082335751204</p>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom:1.25rem">Kirim Pesan</h3>
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" placeholder="Masukkan nama Anda">
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" placeholder="email@contoh.com">
        </div>
        <div class="form-group">
            <label class="form-label">Pesan</label>
            <textarea class="form-control" placeholder="Tulis pesan Anda di sini..."></textarea>
        </div>
        <button class="btn btn-primary" style="width:100%;justify-content:center">Kirim Pesan</button>
    </div>
</div>
@endsection
