<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title','Admin') — HijabRN Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--brand:#9B6B7A;--brand-dark:#7A5060;--sidebar:#1F2937;--sidebar-hover:#374151;--white:#FFFFFF}
        body{font-family:'Inter',sans-serif;background:#F3F4F6;color:#1F2937;min-height:100vh;display:flex;flex-direction:column}
        .layout{display:flex;min-height:100vh}
        /* Sidebar */
        .sidebar{width:240px;background:var(--sidebar);flex-shrink:0;display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:40}
        .sidebar-logo{padding:1.5rem 1.25rem;border-bottom:1px solid #374151;display:flex;align-items:center;gap:.6rem}
        .sidebar-logo span{font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:#fff}
        .sidebar-logo span em{color:var(--brand);font-style:normal}
        .sidebar-logo .badge{font-size:.6rem;background:var(--brand);color:#fff;padding:.15rem .5rem;border-radius:999px;font-weight:600;letter-spacing:.05em;text-transform:uppercase}
        .sidebar-nav{padding:1rem 0;flex:1}
        .sidebar-section{font-size:.65rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:#6B7280;padding:.5rem 1.25rem;margin-top:.75rem}
        .sidebar-link{display:flex;align-items:center;gap:.75rem;padding:.65rem 1.25rem;font-size:.875rem;color:#9CA3AF;text-decoration:none;transition:all .2s}
        .sidebar-link:hover{background:var(--sidebar-hover);color:#fff}
        .sidebar-link.active{background:var(--brand);color:#fff}
        .sidebar-link .icon{font-size:1rem;width:20px;text-align:center}
        .sidebar-footer{padding:1rem 1.25rem;border-top:1px solid #374151}
        .sidebar-user{font-size:.8rem;color:#9CA3AF;margin-bottom:.75rem}
        .sidebar-user strong{color:#fff;display:block;font-size:.875rem;margin-bottom:.15rem}
        /* Main */
        .admin-main{margin-left:240px;flex:1;display:flex;flex-direction:column;min-height:100vh}
        .admin-topbar{background:#fff;border-bottom:1px solid #E5E7EB;padding:0 2rem;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:30}
        .admin-topbar h2{font-family:'Playfair Display',serif;font-size:1.25rem;color:#1F2937}
        .admin-content{padding:2rem;flex:1}
        /* Cards */
        .card{background:#fff;border-radius:1rem;border:1px solid #E5E7EB;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:1.5rem;margin-bottom:1rem}
        .card h3{font-size:1rem;font-weight:600;color:#1F2937;margin-bottom:.5rem}
        .stat-card{background:#fff;border-radius:1rem;padding:1.25rem;border:1px solid #E5E7EB;box-shadow:0 1px 3px rgba(0,0,0,.06)}
        .stat-card .label{font-size:.75rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#6B7280;margin-bottom:.35rem}
        .stat-card .value{font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;color:#1F2937}
        /* Buttons */
        .btn{display:inline-flex;align-items:center;gap:.4rem;padding:.55rem 1.2rem;border-radius:.5rem;font-size:.85rem;font-weight:500;cursor:pointer;border:none;text-decoration:none;transition:all .2s}
        .btn-primary{background:var(--brand);color:#fff}
        .btn-primary:hover{background:var(--brand-dark)}
        .btn-outline{background:transparent;color:#374151;border:1px solid #D1D5DB}
        .btn-outline:hover{background:#F9FAFB}
        .btn-danger{background:#EF4444;color:#fff}
        .btn-danger:hover{background:#DC2626}
        .btn-success{background:#10B981;color:#fff}
        .btn-success:hover{background:#059669}
        .btn-sm{padding:.35rem .8rem;font-size:.78rem}
        /* Form */
        .form-group{margin-bottom:1.25rem}
        .form-label{display:block;font-size:.85rem;font-weight:500;color:#374151;margin-bottom:.4rem}
        .form-control{width:100%;padding:.6rem .9rem;border-radius:.5rem;border:1px solid #D1D5DB;background:#fff;font-size:.875rem;color:#1F2937;outline:none;transition:border-color .2s}
        .form-control:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(155,107,122,.12)}
        textarea.form-control{resize:vertical;min-height:90px}
        /* Alert */
        .alert{padding:.85rem 1.1rem;border-radius:.65rem;margin-bottom:1rem;font-size:.875rem}
        .alert-success{background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0}
        .alert-error{background:#FEF2F2;color:#991B1B;border:1px solid #FECACA}
        /* Table */
        .table-wrap{overflow-x:auto;border-radius:.75rem;border:1px solid #E5E7EB;background:#fff}
        table{width:100%;border-collapse:collapse}
        th{background:#F9FAFB;color:#6B7280;font-size:.72rem;letter-spacing:.08em;text-transform:uppercase;padding:.8rem 1rem;text-align:left;font-weight:600}
        td{padding:.8rem 1rem;border-top:1px solid #F3F4F6;font-size:.85rem;color:#374151}
        tr:hover td{background:#FAFAFA}
        .badge{display:inline-block;padding:.2rem .6rem;border-radius:999px;font-size:.72rem;font-weight:600}
    </style>
    @stack('styles')
</head>
<body>
<div class="layout">
    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span>🌸 Hijab<em>RN</em></span>
            <span class="badge">Admin</span>
        </div>
        <nav class="sidebar-nav">
            <div class="sidebar-section">Utama</div>
            <a href="/admin/dashboard" class="sidebar-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <span class="icon">📊</span> Dashboard
            </a>
            <div class="sidebar-section">Kelola</div>
            <a href="/admin/produk" class="sidebar-link {{ request()->is('admin/produk*') ? 'active' : '' }}">
                <span class="icon">📦</span> Produk
            </a>
            <a href="/admin/orders" class="sidebar-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                <span class="icon">🛒</span> Pesanan
            </a>
            <div class="sidebar-section">Lainnya</div>
            <a href="/" class="sidebar-link">
                <span class="icon">🌐</span> Lihat Toko
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                {{ auth()->user()->email ?? '' }}
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm" style="width:100%;justify-content:center">Keluar</button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="admin-main">
        <div class="admin-topbar">
            <h2>@yield('title','Dashboard')</h2>
            <div style="font-size:.8rem;color:#9CA3AF">{{ now()->format('l, d M Y') }}</div>
        </div>
        <div class="admin-content">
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
        </div>
    </div>
</div>
</body>
</html>
