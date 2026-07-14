@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="page-header" style="text-align:center">
    <span class="badge-label">Tentang Kami</span>
    <h1>Cerita di Balik HijabRN</h1>
    <p>Didirikan dengan cinta, untuk para muslimah modern yang anggun</p>
</div>

{{-- Hero brand section --}}
<div class="card" style="text-align:center;padding:2.5rem;margin-bottom:1.5rem;background:linear-gradient(135deg,#FFF5F5 0%,#FDF8F5 100%)">
    <div style="font-size:3.5rem;margin-bottom:1rem">🌸</div>
    <h2 style="font-family:'Playfair Display',serif;font-size:1.75rem;color:#1F2937;margin-bottom:.75rem">
        HijabRN
    </h2>
    <p style="color:#6B7280;max-width:520px;margin:0 auto;line-height:1.8">
        HijabRN hadir sebagai teman setia para muslimah dalam mengekspresikan diri dengan hijab
        berkualitas tinggi. Kami percaya bahwa menutup aurat bukan hambatan untuk tampil elegan
        dan percaya diri setiap hari.
    </p>
</div>

{{-- Values grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1.25rem;margin-bottom:1.5rem">
    @foreach([
        ['🎨','Desain Eksklusif','Setiap motif dirancang khusus oleh desainer lokal berbakat yang menggabungkan estetika modern dengan nilai islami.'],
        ['✨','Bahan Premium','Kami hanya menggunakan kain pilihan — voile, satin, dan ceruti — yang nyaman dipakai sepanjang hari.'],
        ['💝','Dibuat dengan Cinta','Setiap hijab dikerjakan oleh para pengrajin terampil dengan penuh ketelitian dan rasa cinta.'],
        ['🌿','Ramah Lingkungan','Proses produksi kami memperhatikan dampak lingkungan dengan pewarna alami dan bahan yang berkelanjutan.'],
    ] as [$icon,$judul,$deskripsi])
    <div class="card" style="text-align:center;padding:1.75rem">
        <div style="font-size:2rem;margin-bottom:.75rem">{{ $icon }}</div>
        <h3 style="margin-bottom:.5rem">{{ $judul }}</h3>
        <p class="desc" style="margin:0">{{ $deskripsi }}</p>
    </div>
    @endforeach
</div>

{{-- Our story --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">
    <div class="card">
        <span class="badge-label">Kisah Kami</span>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin:.5rem 0 .75rem">
            Dari Garasi ke Ribuan Pelanggan
        </h3>
        <p class="desc">
            HijabRN dimulai pada 2019 dari sebuah garasi kecil di Bandung. Berdiri dari semangat
            seorang perempuan muda yang kesulitan menemukan hijab yang sesuai selera — cantik,
            nyaman, dan terjangkau.
        </p>
        <p class="desc">
            Kini kami telah melayani lebih dari 5.000 pelanggan setia di seluruh Indonesia dengan
            koleksi yang terus berkembang setiap musim.
        </p>
    </div>
    <div class="card">
        <span class="badge-label">Visi & Misi</span>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin:.5rem 0 .75rem">
            Menjadi Brand Hijab Nomor Satu
        </h3>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:.6rem">
            @foreach([
                'Menghadirkan hijab berkualitas dengan harga terjangkau',
                'Memberdayakan pengrajin lokal Indonesia',
                'Menjaga kepercayaan pelanggan dengan produk halal & aman',
                'Berinovasi dalam desain tanpa meninggalkan nilai islami',
            ] as $item)
            <li style="display:flex;align-items:flex-start;gap:.6rem;font-size:.875rem;color:#374151">
                <span style="width:8px;height:8px;border-radius:50%;background:#9B6B7A;flex-shrink:0;margin-top:.35rem"></span>
                {{ $item }}
            </li>
            @endforeach
        </ul>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:2rem">
    @foreach([
        ['5.000+','Pelanggan Setia'],
        ['50+','Koleksi Hijab'],
        ['20+','Varian Warna'],
        ['4.9★','Rating Produk'],
    ] as [$angka,$label])
    <div class="card" style="text-align:center;padding:1.25rem">
        <div style="font-family:'Playfair Display',serif;font-size:1.75rem;color:#9B6B7A;font-weight:700">{{ $angka }}</div>
        <div style="font-size:.8rem;color:#6B7280;margin-top:.25rem">{{ $label }}</div>
    </div>
    @endforeach
</div>

<div style="text-align:center">
    <a href="/produk" class="btn btn-primary" style="margin-right:.5rem">Lihat Koleksi</a>
    <a href="/kontak" class="btn btn-outline">Hubungi Kami</a>
</div>
@endsection
