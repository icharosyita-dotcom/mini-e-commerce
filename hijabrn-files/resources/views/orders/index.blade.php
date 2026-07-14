@extends('layouts.app')
@section('title','Riwayat Pesanan')
@section('content')
<div class="page-header">
    <span class="badge-label">Pesanan Saya</span>
    <h1>📦 Riwayat Pesanan</h1>
</div>

@if($orders->isEmpty())
    <div style="text-align:center;padding:4rem 2rem;background:#fff;border-radius:1rem;border:1px solid #fce7e7">
        <div style="font-size:3rem;margin-bottom:1rem">📦</div>
        <p style="color:#6B7280;margin-bottom:1rem">Belum ada pesanan.</p>
        <a href="/produk" class="btn btn-primary">Mulai Belanja</a>
    </div>
@else
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
            <tr>
                <td><strong style="color:#9B6B7A">{{ $o->kode_order }}</strong></td>
                <td>{{ $o->created_at->format('d M Y') }}</td>
                <td style="font-size:.8rem">{{ $o->orderItems->count() }} produk</td>
                <td style="font-size:.8rem">{{ match($o->metode_pembayaran){'qris'=>'QRIS','va_bca'=>'VA BCA','va_bri'=>'VA BRI','va_bni'=>'VA BNI',default=>$o->metode_pembayaran} }}</td>
                <td><strong>{{ $o->total_formatted }}</strong></td>
                <td>
                    <span style="background:{{ $o->status_color }}20;color:{{ $o->status_color }};padding:.25rem .7rem;border-radius:999px;font-size:.75rem;font-weight:600">
                        {{ $o->status_label }}
                    </span>
                </td>
                <td>
                    <a href="/orders/{{ $o->id }}" class="btn btn-outline btn-sm">Detail</a>
                    @if($o->status === 'menunggu_pembayaran')
                    <a href="/checkout/payment" onclick="sessionStorage.setItem('oid','{{ $o->id }}')" class="btn btn-primary btn-sm">Bayar</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
