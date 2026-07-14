@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div style="margin-bottom:1rem">
    <a href="{{ route('produk.index') }}" class="btn btn-outline btn-sm">← Kembali ke Daftar</a>
</div>

<div style="max-width:600px">
    <div class="page-header">
        <span class="badge-label">Form Produk</span>
        <h1>Tambah Produk Baru</h1>
    </div>

    <div class="card">
        <form action="{{ route('produk.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Produk <span style="color:#EF4444">*</span></label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="cth: Hijab Voal Ceruti Lux" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Harga (Rp) <span style="color:#EF4444">*</span></label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" placeholder="cth: 89000" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok <span style="color:#EF4444">*</span></label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok') }}" placeholder="cth: 50" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" placeholder="Deskripsi produk (opsional)">{{ old('deskripsi') }}</textarea>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <a href="{{ route('produk.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection
