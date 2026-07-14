<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'HijabRN') — Mini E-Commerce</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --brand:#9B6B7A; --brand-dark:#7A5060; --brand-light:#C9748D;
            --bg:#FDF8F5; --rose-50:#FFF1F2; --rose-100:#FFE4E6;
            --gray-50:#F9FAFB; --gray-100:#F3F4F6; --gray-400:#9CA3AF;
            --gray-500:#6B7280; --gray-700:#374151; --gray-800:#1F2937;
            --white:#FFFFFF; --shadow-sm:0 1px 3px rgba(0,0,0,.08); --shadow-md:0 4px 16px rgba(0,0,0,.10);
        }
        body { font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--gray-800); min-height:100vh; display:flex; flex-direction:column; }
        .navbar { position:sticky; top:0; z-index:50; background:rgba(255,255,255,.92); backdrop-filter:blur(12px); border-bottom:1px solid #fce7e7; padding:0 2rem; height:64px; display:flex; align-items:center; justify-content:space-between; }
        .navbar-brand { font-family:'Playfair Display',serif; font-size:1.25rem; font-weight:700; color:var(--gray-800); text-decoration:none; display:flex; align-items:center; gap:.5rem; }
        .navbar-brand span { color:var(--brand); }
        .navbar-nav { display:flex; gap:.25rem; align-items:center; }
        .nav-link { padding:.5rem 1rem; border-radius:999px; font-size:.875rem; font-weight:500; color:var(--gray-500); text-decoration:none; transition:all .2s; }
        .nav-link:hover { color:var(--brand); background:var(--rose-50); }
        .nav-link.active { background:var(--brand); color:var(--white); }
        .cart-badge { position:relative; display:inline-flex; }
        .cart-badge .badge { position:absolute; top:-6px; right:-6px; background:var(--brand); color:#fff; font-size:.65rem; font-weight:700; border-radius:999px; padding:2px 6px; min-width:18px; text-align:center; }
        .nav-user { font-size:.8rem; color:var(--gray-500); padding:.25rem .75rem; }
        main { flex:1; max-width:1100px; margin:0 auto; width:100%; padding:2rem 1.5rem; }
        .page-header { margin-bottom:2rem; }
        .page-header h1 { font-family:'Playfair Display',serif; font-size:2rem; color:var(--gray-800); }
        .page-header p { color:var(--gray-500); margin-top:.5rem; }
        .badge-label { display:inline-block; margin-bottom:.75rem; font-size:.7rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:var(--brand); background:var(--rose-50); border:1px solid #f9c0c0; border-radius:999px; padding:.35rem 1rem; }
        .card { background:var(--white); border-radius:1rem; border:1px solid #fce7e7; box-shadow:var(--shadow-sm); padding:1.5rem; margin-bottom:1rem; transition:box-shadow .2s,transform .2s; }
        .card:hover { box-shadow:var(--shadow-md); transform:translateY(-2px); }
        .card h3 { font-size:1.05rem; font-weight:600; color:var(--gray-800); margin-bottom:.4rem; }
        .card .harga { color:var(--brand); font-weight:700; font-size:1.1rem; }
        .card .stok { color:var(--gray-500); font-size:.85rem; margin-top:.25rem; }
        .card .desc { color:var(--gray-500); font-size:.875rem; margin:.5rem 0; line-height:1.6; }
        .grid-3 { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1.25rem; }
        .btn { display:inline-flex; align-items:center; gap:.4rem; padding:.6rem 1.4rem; border-radius:999px; font-size:.875rem; font-weight:500; cursor:pointer; border:none; text-decoration:none; transition:all .2s; }
        .btn-primary { background:var(--brand); color:var(--white); }
        .btn-primary:hover { background:var(--brand-dark); }
        .btn-outline { background:transparent; color:var(--gray-700); border:1px solid #e5c5c5; }
        .btn-outline:hover { background:var(--rose-50); color:var(--brand); }
        .btn-danger { background:#EF4444; color:var(--white); }
        .btn-danger:hover { background:#DC2626; }
        .btn-success { background:#10B981; color:#fff; }
        .btn-success:hover { background:#059669; }
        .btn-sm { padding:.35rem .9rem; font-size:.8rem; }
        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block; font-size:.875rem; font-weight:500; color:var(--gray-700); margin-bottom:.4rem; }
        .form-control { width:100%; padding:.65rem 1rem; border-radius:.75rem; border:1px solid #e5d0d0; background:var(--white); font-size:.9rem; color:var(--gray-800); transition:border-color .2s; outline:none; }
        .form-control:focus { border-color:var(--brand); box-shadow:0 0 0 3px rgba(155,107,122,.15); }
        textarea.form-control { resize:vertical; min-height:100px; }
        .alert { padding:.9rem 1.25rem; border-radius:.75rem; margin-bottom:1rem; font-size:.9rem; }
        .alert-success { background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; }
        .alert-error { background:#FEF2F2; color:#991B1B; border:1px solid #FECACA; }
        .alert-info { background:#EFF6FF; color:#1E40AF; border:1px solid #BFDBFE; }
        .table-wrap { overflow-x:auto; border-radius:1rem; border:1px solid #fce7e7; background:var(--white); }
        table { width:100%; border-collapse:collapse; }
        th { background:#FFF5F5; color:var(--brand); font-size:.75rem; letter-spacing:.08em; text-transform:uppercase; padding:.85rem 1rem; text-align:left; }
        td { padding:.85rem 1rem; border-top:1px solid #fef0f0; font-size:.875rem; color:var(--gray-700); }
        tr:hover td { background:#FFFAF9; }
        footer { border-top:1px solid #fce7e7; background:rgba(255,255,255,.5); padding:2rem 1.5rem; text-align:center; font-size:.8rem; color:var(--gray-400); }
        footer strong { color:var(--brand); }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar">
    <a href="/" class="navbar-brand">🌸 Hijab<span>RN</span></a>
    <div class="navbar-nav">
        <a href="/"       class="nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
        <a href="/produk" class="nav-link {{ request()->is('produk*') ? 'active' : '' }}">Produk</a>
        <a href="/about"  class="nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>
        <a href="/kontak" class="nav-link {{ request()->is('kontak') ? 'active' : '' }}">Kontak</a>

        @auth
            @if(auth()->user()->isAdmin())
                <a href="/admin/dashboard" class="nav-link" style="color:var(--brand);font-weight:600">⚙ Admin</a>
            @else
                <a href="/cart" class="nav-link cart-badge">
                    🛒
                    @php $cartCount = auth()->user()->cart?->items()->count() ?? 0; @endphp
                    @if($cartCount > 0)<span class="badge">{{ $cartCount }}</span>@endif
                </a>
                <a href="/orders" class="nav-link">📦 Pesanan</a>
            @endif
            <span class="nav-user">👤 {{ auth()->user()->name }}</span>
            <form action="/logout" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
            </form>
        @else
            <a href="/login"    class="nav-link">Masuk</a>
            <a href="/register" class="btn btn-primary btn-sm">Daftar</a>
        @endauth
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:1.25rem">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

<footer>&copy; 2025 <strong>HijabRN</strong> — Mini E-Commerce · Pemrograman Web Lanjut</footer>
</body>
</html>
