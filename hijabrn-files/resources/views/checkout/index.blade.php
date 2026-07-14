@extends('layouts.app')
@section('title','Checkout')
@section('content')
<div class="page-header">
    <span class="badge-label">Checkout</span>
    <h1>📝 Form Pengiriman</h1>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start">
    {{-- Form --}}
    <form action="/checkout" method="POST">
        @csrf
        <div class="card">
            <h3 style="margin-bottom:1.25rem;font-family:'Playfair Display',serif">Data Penerima</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama_penerima" class="form-control" value="{{ old('nama_penerima', auth()->user()->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor HP *</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Lengkap *</label>
                <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat') }}</textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div class="form-group">
                    <label class="form-label">Kecamatan *</label>
                    <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kota/Kabupaten *</label>
                    <input type="text" name="kota" class="form-control" value="{{ old('kota') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Provinsi *</label>
                    <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kode Pos *</label>
                    <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Catatan Pesanan (opsional)</label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan untuk penjual...">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div class="card" style="margin-top:1rem">
            <h3 style="margin-bottom:1.25rem;font-family:'Playfair Display',serif">Metode Pembayaran</h3>
            @foreach([
                ['qris','🔳 QRIS','Bayar dengan scan QR code'],
                ['va_bca','🏦 Virtual Account BCA','Transfer via BCA VA'],
                ['va_bri','🏦 Virtual Account BRI','Transfer via BRI VA'],
                ['va_bni','🏦 Virtual Account BNI','Transfer via BNI VA'],
            ] as [$val,$label,$desc])
            <label style="display:flex;align-items:center;gap:1rem;padding:.85rem 1rem;border:2px solid #e5d0d0;border-radius:.75rem;cursor:pointer;margin-bottom:.5rem;transition:all .2s">
                <input type="radio" name="metode_pembayaran" value="{{ $val }}" required
                       style="accent-color:#9B6B7A;width:16px;height:16px">
                <div>
                    <div style="font-weight:600;color:#1F2937">{{ $label }}</div>
                    <div style="font-size:.8rem;color:#9CA3AF">{{ $desc }}</div>
                </div>
            </label>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.9rem;font-size:1rem;margin-top:1rem">
            Buat Pesanan →
        </button>
    </form>

    {{-- Ringkasan --}}
    <div class="card" style="position:sticky;top:80px">
        <h3 style="margin-bottom:1rem;font-family:'Playfair Display',serif">Ringkasan Pesanan</h3>
        @php $total = 0; @endphp
        @foreach($cart->items as $item)
        @php $sub = $item->produk->harga * $item->qty; $total += $sub; @endphp
        <div style="display:flex;gap:.75rem;margin-bottom:.75rem;align-items:center">
            <img src="{{ $item->produk->foto_url }}" style="width:48px;height:48px;object-fit:cover;border-radius:.5rem;border:1px solid #fce7e7">
            <div style="flex:1;min-width:0">
                <div style="font-size:.875rem;font-weight:600;color:#1F2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $item->produk->nama }}</div>
                <div style="font-size:.75rem;color:#9CA3AF">{{ $item->color->nama_warna }} · {{ $item->qty }}x</div>
            </div>
            <div style="font-size:.875rem;font-weight:700;color:#9B6B7A;white-space:nowrap">Rp {{ number_format($sub,0,',','.') }}</div>
        </div>
        @endforeach
        <div style="border-top:1px solid #fce7e7;margin:.75rem 0;padding-top:.75rem">
            <div style="display:flex;justify-content:space-between;font-weight:700;font-size:1.05rem">
                <span>Total</span>
                <span style="color:#9B6B7A">Rp {{ number_format($total,0,',','.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
