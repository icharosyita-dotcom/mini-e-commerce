@extends('layouts.admin')
@section('title','Manajemen Pesanan')
@section('content')
<div style="margin-bottom:1.5rem">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem">Pesanan</h2>
    <p style="color:#6B7280;font-size:.875rem">{{ $orders->count() }} total pesanan</p>
</div>

@if($orders->isEmpty())
    <div class="card" style="text-align:center;padding:3rem">
        <div style="font-size:3rem;margin-bottom:1rem">🛒</div>
        <p style="color:#9CA3AF">Belum ada pesanan masuk.</p>
    </div>
@else
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pembeli</th>
                <th>Produk</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Status</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
            <tr>
                <td><strong style="color:#9B6B7A">{{ $o->kode_order }}</strong></td>
                <td>
                    <div style="font-weight:500">{{ $o->user->name }}</div>
                    <div style="font-size:.75rem;color:#9CA3AF">{{ $o->user->phone ?? '-' }}</div>
                </td>
                <td style="font-size:.8rem">{{ $o->orderItems->count() }} item</td>
                <td style="font-size:.8rem">
                    {{ match($o->metode_pembayaran){'qris'=>'QRIS','va_bca'=>'VA BCA','va_bri'=>'VA BRI','va_bni'=>'VA BNI',default=>$o->metode_pembayaran??'-'} }}
                </td>
                <td><strong>{{ $o->total_formatted }}</strong></td>
                <td>
                    <span class="badge" style="background:{{ $o->status_color }}20;color:{{ $o->status_color }}">
                        {{ $o->status_label }}
                    </span>
                </td>
                <td style="font-size:.8rem;color:#9CA3AF">{{ $o->created_at->format('d M Y') }}</td>
                <td>
                    <a href="/admin/orders/{{ $o->id }}" class="btn btn-outline btn-sm">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
