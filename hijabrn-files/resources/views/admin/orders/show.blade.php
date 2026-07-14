@extends('layouts.admin')
@section('title','Detail Pesanan')
@section('content')
<div style="margin-bottom:1rem">
    <a href="/admin/orders" class="btn btn-outline btn-sm">← Semua Pesanan</a>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:1.5rem;align-items:start">
    {{-- Kiri --}}
    <div>
        {{-- Info Pembeli --}}
        <div class="card">
            <h3 style="margin-bottom:1rem">👤 Info Pembeli</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;font-size:.875rem;color:#374151">
                <div><span style="color:#9CA3AF">Nama:</span><br><strong>{{ $order->nama_penerima }}</strong></div>
                <div><span style="color:#9CA3AF">HP:</span><br><strong>{{ $order->phone }}</strong></div>
                <div style="grid-column:span 2"><span style="color:#9CA3AF">Alamat:</span><br>{{ $order->alamat }}, {{ $order->kecamatan }}, {{ $order->kota }}, {{ $order->provinsi }} {{ $order->kode_pos }}</div>
                @if($order->catatan)
                <div style="grid-column:span 2"><span style="color:#9CA3AF">Catatan:</span><br><em>{{ $order->catatan }}</em></div>
                @endif
            </div>
        </div>

        {{-- Produk --}}
        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:1rem">📦 Produk Dipesan</h3>
            @foreach($order->orderItems as $item)
            <div style="display:flex;gap:1rem;align-items:center;padding:.75rem 0;border-bottom:1px solid #F3F4F6">
                <img src="{{ $item->produk->foto_url }}" style="width:56px;height:56px;object-fit:cover;border-radius:.5rem;border:1px solid #E5E7EB">
                <div style="flex:1">
                    <div style="font-weight:600">{{ $item->produk->nama }}</div>
                    <div style="font-size:.8rem;color:#9CA3AF">Warna: {{ $item->nama_warna }} · Qty: {{ $item->qty }}</div>
                </div>
                <div style="font-weight:700;color:#9B6B7A">Rp {{ number_format($item->subtotal,0,',','.') }}</div>
            </div>
            @endforeach
            <div style="display:flex;justify-content:flex-end;margin-top:1rem;font-size:1rem;font-weight:700">
                Total: <span style="color:#9B6B7A;margin-left:.5rem">{{ $order->total_formatted }}</span>
            </div>
        </div>

        {{-- Bukti Pembayaran --}}
        @if($order->payment && $order->payment->bukti_pembayaran)
        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:.75rem">🧾 Bukti Pembayaran</h3>
            <img src="{{ asset('storage/'.$order->payment->bukti_pembayaran) }}"
                 style="max-width:400px;border-radius:.75rem;border:1px solid #E5E7EB">
            <div style="margin-top:.75rem">
                <a href="{{ asset('storage/'.$order->payment->bukti_pembayaran) }}"
                   download class="btn btn-outline btn-sm">⬇ Download Bukti</a>
            </div>
        </div>
        @endif
    </div>

    {{-- Kanan --}}
    <div style="position:sticky;top:80px">
        <div class="card">
            <h3 style="margin-bottom:1rem">📋 Info Pesanan</h3>
            <div style="font-size:.85rem;color:#374151;line-height:2">
                <div><span style="color:#9CA3AF">Kode:</span> <strong style="color:#9B6B7A">{{ $order->kode_order }}</strong></div>
                <div><span style="color:#9CA3AF">Tanggal:</span> {{ $order->created_at->format('d M Y H:i') }}</div>
                <div><span style="color:#9CA3AF">Metode:</span>
                    {{ match($order->metode_pembayaran){'qris'=>'QRIS','va_bca'=>'VA BCA','va_bri'=>'VA BRI','va_bni'=>'VA BNI',default=>$order->metode_pembayaran??'-'} }}
                </div>
                @if($order->payment && $order->payment->nomor_va)
                <div><span style="color:#9CA3AF">No. VA:</span> <strong>{{ $order->payment->nomor_va }}</strong></div>
                @endif
            </div>
        </div>

        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:1rem">⚙️ Update Status</h3>
            <div style="background:{{ $order->status_color }}15;border:1px solid {{ $order->status_color }}40;border-radius:.65rem;padding:.65rem 1rem;margin-bottom:1rem;text-align:center">
                <span style="font-weight:700;color:{{ $order->status_color }}">{{ $order->status_label }}</span>
            </div>
            <form action="/admin/orders/{{ $order->id }}/status" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">Ubah Status ke:</label>
                    <select name="status" class="form-control">
                        @foreach([
                            'menunggu_verifikasi'=>'Menunggu Verifikasi',
                            'diproses'=>'Diproses',
                            'dikirim'=>'Dikirim',
                            'selesai'=>'Selesai',
                            'dibatalkan'=>'Dibatalkan',
                        ] as $val=>$label)
                        <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
