@extends('layouts.app')
@section('title','Keranjang Belanja')
@section('content')
<div class="page-header">
    <span class="badge-label">Belanja</span>
    <h1>🛒 Keranjang Belanja</h1>
</div>

@if($cart->items->isEmpty())
    <div style="text-align:center;padding:4rem 2rem;background:#fff;border-radius:1rem;border:1px solid #fce7e7">
        <div style="font-size:3rem;margin-bottom:1rem">🛒</div>
        <p style="color:#6B7280;margin-bottom:1rem">Keranjang kamu masih kosong.</p>
        <a href="/produk" class="btn btn-primary">Belanja Sekarang</a>
    </div>
@else
<div style="display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start">
    {{-- Items --}}
    <div>
        @foreach($cart->items as $item)
        <div class="card" style="display:grid;grid-template-columns:80px 1fr auto;gap:1rem;align-items:center;padding:1rem">
            <img src="{{ $item->produk->foto_url }}" alt="{{ $item->produk->nama }}"
                 style="width:80px;height:80px;object-fit:cover;border-radius:.75rem;border:1px solid #fce7e7">
            <div>
                <div style="font-weight:600;color:#1F2937;margin-bottom:.25rem">{{ $item->produk->nama }}</div>
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.25rem">
                    <span style="width:12px;height:12px;border-radius:50%;background:{{ $item->color->kode_warna }};border:1px solid rgba(0,0,0,.15);display:inline-block"></span>
                    <span style="font-size:.8rem;color:#6B7280">{{ $item->color->nama_warna }}</span>
                </div>
                <div style="color:#9B6B7A;font-weight:700">{{ $item->produk->harga_formatted }}</div>
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:.5rem">
                <div style="font-weight:700;color:#1F2937">Rp {{ number_format($item->subtotal,0,',','.') }}</div>
                <form action="/cart/{{ $item->id }}/update" method="POST" style="display:flex;align-items:center;gap:.4rem">
                    @csrf @method('POST')
                    <input type="number" name="qty" value="{{ $item->qty }}" min="1" max="{{ $item->color->stok }}"
                           style="width:60px;padding:.35rem;border:1px solid #e5d0d0;border-radius:.5rem;text-align:center;font-size:.875rem">
                    <button type="submit" class="btn btn-outline btn-sm">Update</button>
                </form>
                <form action="/cart/{{ $item->id }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus item ini?')">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Summary --}}
    <div class="card" style="position:sticky;top:80px">
        <h3 style="margin-bottom:1rem;font-family:'Playfair Display',serif">Ringkasan</h3>
        @foreach($cart->items as $item)
        <div style="display:flex;justify-content:space-between;font-size:.875rem;color:#6B7280;margin-bottom:.5rem">
            <span>{{ $item->produk->nama }} ({{ $item->qty }}x)</span>
            <span>Rp {{ number_format($item->subtotal,0,',','.') }}</span>
        </div>
        @endforeach
        <div style="border-top:1px solid #fce7e7;margin:.75rem 0;padding-top:.75rem">
            <div style="display:flex;justify-content:space-between;font-weight:700;font-size:1.1rem">
                <span>Total</span>
                <span style="color:#9B6B7A">Rp {{ number_format($cart->total,0,',','.') }}</span>
            </div>
        </div>
        <a href="/checkout" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:.75rem;padding:.8rem">
            Checkout →
        </a>
        <a href="/produk" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:.5rem">
            Lanjut Belanja
        </a>
    </div>
</div>
@endif
@endsection
