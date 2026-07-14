@extends('layouts.app')
@section('title','Detail Pesanan')
@section('content')
<div style="margin-bottom:1rem">
    <a href="/orders" class="btn btn-outline btn-sm">← Riwayat Pesanan</a>
</div>
<div class="page-header">
    <span class="badge-label">Detail Pesanan</span>
    <h1>{{ $order->kode_order }}</h1>
    <p>{{ $order->created_at->format('d M Y, H:i') }}</p>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:1.5rem">
    <div>
        {{-- Items --}}
        <div class="card">
            <h3 style="margin-bottom:1rem;font-family:'Playfair Display',serif">Produk Dipesan</h3>
            @foreach($order->orderItems as $item)
            <div style="display:flex;gap:1rem;align-items:center;margin-bottom:.75rem;padding-bottom:.75rem;border-bottom:1px solid #fef0f0">
                <img src="{{ $item->produk->foto_url }}" style="width:60px;height:60px;object-fit:cover;border-radius:.75rem">
                <div style="flex:1">
                    <div style="font-weight:600;color:#1F2937">{{ $item->produk->nama }}</div>
                    <div style="font-size:.8rem;color:#9CA3AF">
                        Warna: {{ $item->nama_warna }} · Jumlah: {{ $item->qty }}
                    </div>
                </div>
                <div style="font-weight:700;color:#9B6B7A">Rp {{ number_format($item->subtotal,0,',','.') }}</div>
            </div>
            @endforeach
            <div style="display:flex;justify-content:flex-end;font-weight:700;font-size:1.1rem;padding-top:.5rem">
                <span style="color:#9B6B7A">Total: {{ $order->total_formatted }}</span>
            </div>
        </div>

        {{-- Alamat --}}
        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:.75rem;font-family:'Playfair Display',serif">Alamat Pengiriman</h3>
            <p style="font-weight:600">{{ $order->nama_penerima }}</p>
            <p style="color:#6B7280;font-size:.875rem">{{ $order->phone }}</p>
            <p style="color:#6B7280;font-size:.875rem;margin-top:.4rem">
                {{ $order->alamat }}, {{ $order->kecamatan }}, {{ $order->kota }}, {{ $order->provinsi }} {{ $order->kode_pos }}
            </p>
            @if($order->catatan)
            <p style="color:#6B7280;font-size:.8rem;margin-top:.5rem;font-style:italic">Catatan: {{ $order->catatan }}</p>
            @endif
        </div>

        {{-- Upload bukti --}}
        @if($order->status === 'menunggu_pembayaran')
        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:1rem">Upload Bukti Pembayaran</h3>
            <form action="/checkout/payment/upload" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <div class="form-group">
                    <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-success">✅ Upload Bukti</button>
            </form>
        </div>
        @elseif($order->payment && $order->payment->bukti_pembayaran)
        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:.75rem">Bukti Pembayaran</h3>
            <img src="{{ asset('storage/'.$order->payment->bukti_pembayaran) }}" style="max-width:300px;border-radius:.75rem;border:1px solid #fce7e7">
        </div>
        @endif
    </div>

    {{-- Info Kanan --}}
    <div>
        <div class="card" style="position:sticky;top:80px">
            <h3 style="margin-bottom:1rem;font-family:'Playfair Display',serif">Info Pesanan</h3>
            <div style="background:{{ $order->status_color }}15;border:1px solid {{ $order->status_color }}40;border-radius:.75rem;padding:.75rem 1rem;margin-bottom:1rem;text-align:center">
                <div style="font-size:.75rem;color:#6B7280;margin-bottom:.25rem">Status</div>
                <div style="font-weight:700;color:{{ $order->status_color }};font-size:1rem">{{ $order->status_label }}</div>
            </div>
            <div style="font-size:.875rem;color:#6B7280;line-height:2">
                <div><strong>Metode:</strong> {{ match($order->metode_pembayaran){'qris'=>'QRIS','va_bca'=>'VA BCA','va_bri'=>'VA BRI','va_bni'=>'VA BNI',default=>$order->metode_pembayaran} }}</div>
                @if($order->payment && $order->payment->nomor_va)
                <div><strong>No. VA:</strong> <span style="color:#9B6B7A;font-weight:700">{{ $order->payment->nomor_va }}</span></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
