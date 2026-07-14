@extends('layouts.app')
@section('title','Pembayaran')
@section('content')
<div class="page-header">
    <span class="badge-label">Pembayaran</span>
    <h1>💳 Instruksi Pembayaran</h1>
    <p>Kode Pesanan: <strong style="color:#9B6B7A">{{ $order->kode_order }}</strong></p>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start">
    {{-- Instruksi Pembayaran --}}
    <div>
        @if($order->payment)
        <div class="card" style="text-align:center;padding:2rem">
            @if($order->metode_pembayaran === 'qris')
                <div style="font-size:1.1rem;font-weight:600;color:#1F2937;margin-bottom:1.25rem">Scan QR Code Berikut</div>
                <div style="background:#f9f9f9;border:2px dashed #e5d0d0;border-radius:1rem;padding:2rem;display:inline-block;margin-bottom:1rem">
                    <div style="font-size:4rem">🔳</div>
                    <div style="font-size:1rem;font-weight:700;color:#9B6B7A;margin-top:.5rem">QRIS HijabRN</div>
                    <div style="font-size:.8rem;color:#9CA3AF;margin-top:.25rem">Scan menggunakan aplikasi e-wallet manapun</div>
                </div>
                <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:.75rem;padding:.85rem 1.25rem;margin-top:1rem;font-size:.875rem;color:#1E40AF">
                    ℹ️ Nominal transfer: <strong>Rp {{ number_format($order->total,0,',','.') }}</strong>
                </div>
            @else
                @php
                    $bankLabel = match($order->metode_pembayaran) {
                        'va_bca' => 'BCA', 'va_bri' => 'BRI', 'va_bni' => 'BNI', default => '',
                    };
                @endphp
                <div style="font-size:1.1rem;font-weight:600;color:#1F2937;margin-bottom:1.25rem">Transfer ke Virtual Account {{ $bankLabel }}</div>
                <div style="background:#FFF8F8;border:1px solid #fce7e7;border-radius:1rem;padding:1.5rem;display:inline-block;margin-bottom:1rem;min-width:280px">
                    <div style="font-size:.8rem;color:#9CA3AF;margin-bottom:.5rem">Nomor Virtual Account {{ $bankLabel }}</div>
                    <div style="font-size:2rem;font-weight:800;color:#9B6B7A;letter-spacing:.1em">{{ $order->payment->nomor_va }}</div>
                </div>
                <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:.75rem;padding:.85rem 1.25rem;margin-top:1rem;font-size:.875rem;color:#1E40AF">
                    ℹ️ Transfer tepat: <strong>Rp {{ number_format($order->total,0,',','.') }}</strong>
                </div>
            @endif
        </div>
        @endif

        {{-- Upload Bukti --}}
        @if($order->status === 'menunggu_pembayaran')
        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:1rem;font-family:'Playfair Display',serif">Upload Bukti Pembayaran</h3>
            <form action="/checkout/payment/upload" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <div class="form-group">
                    <label class="form-label">Foto Bukti Transfer / Screenshot</label>
                    <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
                    <div style="font-size:.8rem;color:#9CA3AF;margin-top:.35rem">Format: JPG, PNG, WEBP. Maks 2MB.</div>
                </div>
                <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;padding:.8rem">
                    ✅ Upload & Konfirmasi Pembayaran
                </button>
            </form>
        </div>
        @elseif($order->status === 'menunggu_verifikasi')
        <div class="alert alert-info" style="margin-top:1rem">
            ✅ Bukti pembayaran sudah diupload. Menunggu verifikasi admin.
        </div>
        @endif
    </div>

    {{-- Ringkasan Order --}}
    <div class="card" style="position:sticky;top:80px">
        <h3 style="margin-bottom:1rem;font-family:'Playfair Display',serif">Detail Pesanan</h3>
        @foreach($order->orderItems as $item)
        <div style="display:flex;gap:.75rem;margin-bottom:.75rem;align-items:center">
            <img src="{{ $item->produk->foto_url }}" style="width:48px;height:48px;object-fit:cover;border-radius:.5rem">
            <div style="flex:1">
                <div style="font-size:.875rem;font-weight:600;color:#1F2937">{{ $item->produk->nama }}</div>
                <div style="font-size:.75rem;color:#9CA3AF">{{ $item->nama_warna }} · {{ $item->qty }}x</div>
            </div>
            <div style="font-size:.875rem;font-weight:700;color:#9B6B7A">Rp {{ number_format($item->subtotal,0,',','.') }}</div>
        </div>
        @endforeach
        <div style="border-top:1px solid #fce7e7;margin:.75rem 0;padding-top:.75rem">
            <div style="display:flex;justify-content:space-between;font-weight:700">
                <span>Total</span>
                <span style="color:#9B6B7A">{{ $order->total_formatted }}</span>
            </div>
        </div>
        <div style="background:#FFF8F8;border-radius:.75rem;padding:.85rem;font-size:.8rem;color:#6B7280;margin-top:.5rem">
            <div><strong>Metode:</strong>
                {{ match($order->metode_pembayaran) {
                    'qris'=>'QRIS','va_bca'=>'VA BCA','va_bri'=>'VA BRI','va_bni'=>'VA BNI',default=>$order->metode_pembayaran
                } }}
            </div>
            <div style="margin-top:.35rem"><strong>Status:</strong>
                <span style="color:{{ $order->status_color }}">{{ $order->status_label }}</span>
            </div>
        </div>
        <a href="/orders" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:1rem">
            Lihat Riwayat Pesanan
        </a>
    </div>
</div>
@endsection
