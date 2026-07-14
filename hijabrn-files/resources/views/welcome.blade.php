@extends('layouts.app')
@section('title','Beranda')
@section('content')
{{-- Hero --}}
<div style="position:relative;overflow:hidden;margin:-2rem -1.5rem 2rem;padding:4rem 3rem;background:linear-gradient(135deg,#FFF0F5 0%,#FDF8F5 50%,#F5F0FF 100%)">
    <div style="position:absolute;top:-80px;right:-80px;width:300px;height:300px;background:rgba(249,168,212,.2);border-radius:50%;filter:blur(40px)"></div>
    <div style="max-width:640px;position:relative">
        <span class="badge-label">Mini E-Commerce · Laravel</span>
        <h1 style="font-family:'Playfair Display',serif;font-size:3rem;line-height:1.2;color:#1F2937;margin-bottom:1rem">
            Tampil Cantik &<br><span style="color:#9B6B7A">Anggun</span> Setiap Hari
        </h1>
        <p style="color:#6B7280;font-size:1.1rem;line-height:1.7;margin-bottom:2rem">
            Koleksi hijab premium dengan bahan terbaik. Tersedia dalam berbagai pilihan warna untuk semua kesempatan.
        </p>
        <div style="display:flex;gap:.75rem;flex-wrap:wrap">
            <a href="/produk" class="btn btn-primary" style="font-size:1rem;padding:.75rem 2rem">Lihat Produk →</a>
            <a href="/about"  class="btn btn-outline" style="font-size:1rem;padding:.75rem 2rem">Tentang Kami</a>
        </div>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:2.5rem">
    @foreach([['10K+','Pelanggan Puas','👤'],['6','Jenis Produk','📦'],['20+','Pilihan Warna','🎨']] as $s)
    <div style="background:#fff;border:1px solid #fce7e7;border-radius:1rem;padding:1.5rem;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,.06)">
        <div style="font-size:2rem">{{ $s[2] }}</div>
        <div style="font-family:'Playfair Display',serif;font-size:1.75rem;font-weight:700;color:#9B6B7A">{{ $s[0] }}</div>
        <div style="font-size:.8rem;color:#9CA3AF;margin-top:.25rem">{{ $s[1] }}</div>
    </div>
    @endforeach
</div>

{{-- Produk --}}
@if(isset($produk) && $produk->isNotEmpty())
<div style="margin-bottom:1rem;display:flex;align-items:center;justify-content:space-between">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem">Koleksi Pilihan</h2>
    <a href="/produk" style="color:#9B6B7A;font-size:.875rem;text-decoration:none;font-weight:500">Lihat semua →</a>
</div>
<div class="grid-3" style="margin-bottom:2.5rem">
    @foreach($produk->take(6) as $p)
    <a href="/produk/{{ $p->id }}" style="text-decoration:none">
        <div class="card" style="padding:0;overflow:hidden;cursor:pointer">
            <img src="{{ $p->foto_url }}" alt="{{ $p->nama }}" style="width:100%;height:200px;object-fit:cover">
            <div style="padding:1rem">
                <h3 style="margin-bottom:.4rem">{{ $p->nama }}</h3>
                <div class="harga">{{ $p->harga_formatted }}</div>
                <div class="stok">Stok: {{ $p->stok }}</div>
                @if($p->colors->isNotEmpty())
                <div style="display:flex;gap:4px;margin-top:.6rem;flex-wrap:wrap">
                    @foreach($p->colors->take(8) as $c)
                    <span title="{{ $c->nama_warna }}" style="width:16px;height:16px;border-radius:50%;background:{{ $c->kode_warna }};border:1px solid rgba(0,0,0,.15);display:inline-block"></span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </a>
    @endforeach
</div>
@endif

{{-- Fitur Sistem --}}
<h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;margin-bottom:1rem">Fitur Sistem</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem">
    @foreach([
        ['👤','User Management','Register, Login, Role admin/user, Token Auth (Sanctum)','/register'],
        ['📦','Produk Management','CRUD lengkap, validasi input, stok per warna','/produk'],
        ['🛒','Order / Transaksi','Keranjang, checkout, upload bukti pembayaran','/cart'],
    ] as $f)
    <a href="{{ $f[3] }}" style="text-decoration:none">
        <div class="card" style="cursor:pointer">
            <div style="font-size:2rem;margin-bottom:.75rem">{{ $f[0] }}</div>
            <h3>{{ $f[1] }}</h3>
            <p class="desc">{{ $f[2] }}</p>
            <span style="font-size:.8rem;color:#9B6B7A;margin-top:.5rem;display:inline-block">Selengkapnya →</span>
        </div>
    </a>
    @endforeach
</div>
@endsection
