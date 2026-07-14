@extends('layouts.admin')
@section('title','Manajemen Produk')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem">
    <div>
        <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem">Produk</h2>
        <p style="color:#6B7280;font-size:.875rem">{{ $produk->count() }} produk terdaftar</p>
    </div>
    <a href="/admin/produk/create" class="btn btn-primary">+ Tambah Produk</a>
</div>

@if($produk->isEmpty())
    <div class="card" style="text-align:center;padding:3rem">
        <div style="font-size:3rem;margin-bottom:1rem">📦</div>
        <p style="color:#9CA3AF">Belum ada produk. Tambahkan produk pertama!</p>
        <a href="/admin/produk/create" class="btn btn-primary" style="margin-top:1rem">+ Tambah Produk</a>
    </div>
@else
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Total Stok</th>
                <th>Warna</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produk as $p)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:.75rem">
                        <img src="{{ $p->foto_url }}" style="width:44px;height:44px;object-fit:cover;border-radius:.5rem;border:1px solid #E5E7EB">
                        <div>
                            <div style="font-weight:600">{{ $p->nama }}</div>
                            <div style="font-size:.75rem;color:#9CA3AF">{{ Str::limit($p->deskripsi, 50) }}</div>
                        </div>
                    </div>
                </td>
                <td><strong style="color:#9B6B7A">{{ $p->harga_formatted }}</strong></td>
                <td>
                    <span style="background:#EFF6FF;color:#1D4ED8;padding:.2rem .6rem;border-radius:999px;font-size:.75rem;font-weight:600">
                        {{ $p->stok }} unit
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:3px;flex-wrap:wrap">
                        @foreach($p->colors as $c)
                        <span title="{{ $c->nama_warna }} ({{ $c->stok }})" style="width:14px;height:14px;border-radius:50%;background:{{ $c->kode_warna }};border:1px solid rgba(0,0,0,.15);display:inline-block"></span>
                        @endforeach
                    </div>
                </td>
                <td>
                    <div style="display:flex;gap:.4rem">
                        <a href="/admin/produk/{{ $p->id }}/edit" class="btn btn-outline btn-sm">Edit</a>
                        <form action="/admin/produk/{{ $p->id }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
