@extends('layouts.app')
@section('title','Daftar Produk')
@section('content')
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem">
    <div class="page-header" style="margin-bottom:0">
        <span class="badge-label">Katalog</span>
        <h1>Daftar Produk</h1>
        <p>Total: <strong>{{ $produk->count() }}</strong> produk hijab</p>
    </div>
    @auth @if(auth()->user()->isAdmin())
    <a href="/admin/produk/create" class="btn btn-primary">+ Tambah Produk</a>
    @endif @endauth
</div>

@if($produk->isEmpty())
    <div style="text-align:center;padding:4rem 2rem;background:#fff;border-radius:1rem;border:1px solid #fce7e7">
        <div style="font-size:3rem;margin-bottom:1rem">📦</div>
        <p style="color:#6B7280">Belum ada produk.</p>
    </div>
@else
    <div class="grid-3">
        @foreach($produk as $item)
        <a href="/produk/{{ $item->id }}" style="text-decoration:none">
            <div class="card" style="padding:0;overflow:hidden;cursor:pointer">
                <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" style="width:100%;height:200px;object-fit:cover">
                <div style="padding:1rem">
                    <h3 style="margin-bottom:.35rem">{{ $item->nama }}</h3>
                    <p class="desc" style="margin:.25rem 0">{{ Str::limit($item->deskripsi, 70) }}</p>
                    <p class="harga" style="margin:.5rem 0">{{ $item->harga_formatted }}</p>
                    <div style="font-size:.8rem;color:#9CA3AF">Stok total: {{ $item->stok }}</div>
                    @if($item->colors->isNotEmpty())
                    <div style="display:flex;gap:4px;margin-top:.6rem;flex-wrap:wrap">
                        @foreach($item->colors->take(10) as $c)
                        <span title="{{ $c->nama_warna }}" style="width:14px;height:14px;border-radius:50%;background:{{ $c->kode_warna }};border:1px solid rgba(0,0,0,.15);display:inline-block"></span>
                        @endforeach
                    </div>
                    @endif
                    <div style="margin-top:.75rem">
                        <span class="btn btn-primary btn-sm" style="display:inline-block">Lihat Detail →</span>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
@endif
@endsection
