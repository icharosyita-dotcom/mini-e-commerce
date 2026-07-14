@extends('layouts.admin')
@section('title','Tambah Produk')
@section('content')
<div style="margin-bottom:1rem">
    <a href="/admin/produk" class="btn btn-outline btn-sm">← Kembali</a>
</div>
<div style="max-width:800px">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;margin-bottom:1.5rem">Tambah Produk Baru</h2>
    <form action="/admin/produk" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
            <h3 style="margin-bottom:1rem">Info Produk</h3>
            <div class="form-group">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required placeholder="cth: Hijab Paris Premium">
            </div>
            <div class="form-group">
                <label class="form-label">Harga (Rp) *</label>
                <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" required min="0" placeholder="75000">
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi produk...">{{ old('deskripsi') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Foto Produk</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <div style="font-size:.75rem;color:#9CA3AF;margin-top:.3rem">Format: JPG, PNG, WEBP. Maks 2MB.</div>
            </div>
        </div>

        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:.25rem">Stok Per Warna</h3>
            <p style="font-size:.8rem;color:#9CA3AF;margin-bottom:1rem">Isi 0 jika warna tidak tersedia</p>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem">
                @foreach($warna_default as [$nama, $hex])
                <div style="border:1px solid #E5E7EB;border-radius:.65rem;padding:.75rem">
                    <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.5rem">
                        <span style="width:16px;height:16px;border-radius:50%;background:{{ $hex }};border:1px solid rgba(0,0,0,.15);flex-shrink:0"></span>
                        <span style="font-size:.8rem;font-weight:500;color:#374151">{{ $nama }}</span>
                    </div>
                    <input type="number" name="stok_warna[{{ $nama }}]" class="form-control" value="{{ old('stok_warna.'.$nama, 0) }}" min="0" style="padding:.4rem .6rem;font-size:.85rem">
                </div>
                @endforeach
            </div>
        </div>

        <div style="margin-top:1rem;display:flex;gap:.75rem">
            <button type="submit" class="btn btn-primary" style="padding:.7rem 2rem">Simpan Produk</button>
            <a href="/admin/produk" class="btn btn-outline" style="padding:.7rem 2rem">Batal</a>
        </div>
    </form>
</div>
@endsection
