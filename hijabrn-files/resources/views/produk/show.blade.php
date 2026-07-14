@extends('layouts.app')
@section('title', $produk->nama)
@section('content')
<div style="margin-bottom:1rem">
    <a href="/produk" class="btn btn-outline btn-sm">← Kembali ke Produk</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;align-items:start">
    {{-- Foto --}}
    <div>
        <img src="{{ $produk->foto_url }}" alt="{{ $produk->nama }}"
             style="width:100%;border-radius:1.5rem;border:1px solid #fce7e7;object-fit:cover;aspect-ratio:1/1">
    </div>

    {{-- Detail --}}
    <div>
        <span class="badge-label">Detail Produk</span>
        <h1 style="font-family:'Playfair Display',serif;font-size:1.75rem;color:#1F2937;margin-bottom:.5rem">{{ $produk->nama }}</h1>
        <p style="font-size:1.75rem;font-weight:700;color:#9B6B7A;margin-bottom:1rem">{{ $produk->harga_formatted }}</p>

        @if($produk->deskripsi)
        <p style="color:#6B7280;line-height:1.75;margin-bottom:1.5rem">{{ $produk->deskripsi }}</p>
        @endif

        {{-- Pilih Warna --}}
        @if($produk->colors->isNotEmpty())
        <div style="margin-bottom:1.5rem">
            <p style="font-size:.8rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#9CA3AF;margin-bottom:.75rem">Pilih Warna</p>
            <div id="color-options" style="display:flex;flex-wrap:wrap;gap:.75rem">
                @foreach($produk->colors as $c)
                <label title="{{ $c->nama_warna }}" style="cursor:{{ $c->stok > 0 ? 'pointer' : 'not-allowed' }}">
                    <input type="radio" name="selected_color" value="{{ $c->id }}"
                           {{ $c->stok <= 0 ? 'disabled' : '' }}
                           style="display:none" onchange="selectColor({{ $c->id }}, '{{ $c->nama_warna }}', {{ $c->stok }})">
                    <div class="swatch-item" data-id="{{ $c->id }}"
                         style="display:inline-flex;align-items:center;gap:.5rem;border:2px solid #e5d0d0;border-radius:999px;padding:.4rem .85rem;font-size:.8rem;font-weight:500;transition:all .2s;{{ $c->stok <= 0 ? 'opacity:.4' : '' }}">
                        <span style="width:14px;height:14px;border-radius:50%;background:{{ $c->kode_warna }};border:1px solid rgba(0,0,0,.15);flex-shrink:0"></span>
                        {{ $c->nama_warna }}
                        <span style="font-size:.7rem;color:#9CA3AF">({{ $c->stok }})</span>
                    </div>
                </label>
                @endforeach
            </div>
            <div id="color-info" style="margin-top:.75rem;font-size:.875rem;color:#6B7280"></div>
        </div>
        @endif

        {{-- Add to Cart --}}
        @auth
            @if(!auth()->user()->isAdmin())
            <form action="/cart/add" method="POST">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                <input type="hidden" name="product_color_id" id="selected_color_id" value="">
                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem">
                    <label style="font-size:.875rem;font-weight:500;color:#374151">Jumlah:</label>
                    <input type="number" name="qty" value="1" min="1" max="99"
                           style="width:80px;padding:.5rem;border:1px solid #e5d0d0;border-radius:.5rem;text-align:center;font-size:.9rem">
                </div>
                <button type="submit" id="btn-cart" class="btn btn-primary" style="width:100%;justify-content:center;padding:.85rem;font-size:1rem" onclick="return checkColor()">
                    🛒 Tambah ke Keranjang
                </button>
            </form>
            @endif
        @else
            <a href="/login" class="btn btn-primary" style="width:100%;justify-content:center;padding:.85rem;font-size:1rem">
                🔐 Login untuk Membeli
            </a>
        @endauth
    </div>
</div>

@push('styles')
<style>
.swatch-item.selected { border-color:#9B6B7A!important; background:#FFF0F5; }
</style>
<script>
function selectColor(id, nama, stok) {
    document.getElementById('selected_color_id').value = id;
    document.getElementById('color-info').innerHTML = 'Dipilih: <strong>' + nama + '</strong> — Stok: <strong>' + stok + '</strong>';
    document.querySelectorAll('.swatch-item').forEach(el => el.classList.remove('selected'));
    document.querySelector('.swatch-item[data-id="'+id+'"]').classList.add('selected');
}
function checkColor() {
    if (!document.getElementById('selected_color_id').value) {
        alert('Pilih warna terlebih dahulu!');
        return false;
    }
    return true;
}
</script>
@endpush
@endsection
