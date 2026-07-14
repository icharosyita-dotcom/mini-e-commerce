@extends('layouts.admin')
@section('title','Dashboard')
@section('content')

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:1rem;margin-bottom:1.5rem">
    @foreach([
        ['📦','Total Produk',$stats['total_produk'],'#9B6B7A'],
        ['🛒','Total Pesanan',$stats['total_order'],'#3B82F6'],
        ['👥','Total Pengguna',$stats['total_user'],'#10B981'],
        ['📊','Total Stok',$stats['total_stok'],'#F59E0B'],
        ['💰','Penjualan','Rp '.number_format($stats['total_penjualan'],0,',','.'),'#8B5CF6'],
    ] as [$icon,$label,$val,$color])
    <div class="stat-card">
        <div style="font-size:1.5rem;margin-bottom:.4rem">{{ $icon }}</div>
        <div class="label">{{ $label }}</div>
        <div class="value" style="color:{{ $color }};font-size:1.5rem">{{ $val }}</div>
    </div>
    @endforeach
</div>

{{-- Pesanan Baru --}}
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem">
        <h3>🔔 Pesanan Menunggu Verifikasi</h3>
        <a href="/admin/orders" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    @if($orders_baru->isEmpty())
        <p style="color:#9CA3AF;text-align:center;padding:2rem 0">Tidak ada pesanan yang menunggu verifikasi.</p>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Kode</th><th>Pembeli</th><th>Total</th><th>Waktu</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($orders_baru as $o)
                <tr>
                    <td><strong style="color:#9B6B7A">{{ $o->kode_order }}</strong></td>
                    <td>{{ $o->user->name }}</td>
                    <td><strong>{{ $o->total_formatted }}</strong></td>
                    <td style="color:#9CA3AF">{{ $o->created_at->diffForHumans() }}</td>
                    <td><a href="/admin/orders/{{ $o->id }}" class="btn btn-primary btn-sm">Proses</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Quick Actions --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
    <div class="card">
        <h3 style="margin-bottom:1rem">⚡ Aksi Cepat</h3>
        <div style="display:flex;flex-direction:column;gap:.5rem">
            <a href="/admin/produk/create" class="btn btn-primary">+ Tambah Produk Baru</a>
            <a href="/admin/orders" class="btn btn-outline">📋 Kelola Semua Pesanan</a>
            <a href="/produk" class="btn btn-outline">🌐 Lihat Toko</a>
        </div>
    </div>
    <div class="card">
        <h3 style="margin-bottom:1rem">📈 Status Ringkasan</h3>
        <div style="font-size:.875rem;color:#6B7280;line-height:2.2">
            <div>Produk aktif: <strong style="color:#1F2937">{{ $stats['total_produk'] }}</strong></div>
            <div>Pesanan masuk: <strong style="color:#3B82F6">{{ $stats['total_order'] }}</strong></div>
            <div>Stok total: <strong style="color:#F59E0B">{{ $stats['total_stok'] }}</strong> unit</div>
            <div>Total penjualan: <strong style="color:#8B5CF6">Rp {{ number_format($stats['total_penjualan'],0,',','.') }}</strong></div>
        </div>
    </div>
</div>
@endsection
