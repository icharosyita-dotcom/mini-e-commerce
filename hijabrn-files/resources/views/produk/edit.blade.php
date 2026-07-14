@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div style="margin-bottom:1rem">
    <a href="{{ route('produk.index') }}" class="btn btn-outline btn-sm">← Kembali ke Daftar</a>
</div>

<div style="max-width:600px">
    <div class="page-header">
        <span class="badge-label">Edit Produk</span>
        <h1>{{ $produk->nama }}</h1>
    </div>

    <div class="card">
        <form action="{{ route('produk.update', $produk) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Produk <span style="color:#EF4444">*</span></label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $produk->nama) }}" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Harga (Rp) <span style="color:#EF4444">*</span></label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga', $produk->harga) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok <span style="color:#EF4444">*</span></label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $produk->stok) }}" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <a href="{{ route('produk.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Update Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection
