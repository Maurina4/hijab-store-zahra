<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hijab Store Zahra - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --pink-dark: #c2185b;
            --pink: #e6007e;
        }
        body { background-color: #f4f5f7; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--pink-dark), var(--pink));
            color: #fff;
        }
        .sidebar .nav-link { color: #fff; border-radius: 8px; margin-bottom: 4px; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background-color: #fff; color: var(--pink-dark); font-weight: 600;
        }
        .btn-pink { background-color: var(--pink); border-color: var(--pink); color: #fff; }
        .btn-pink:hover { background-color: var(--pink-dark); color:#fff; }
        .card-title-pink { color: var(--pink-dark); font-weight: 700; }
        .badge-aman { background-color: #198754; }
        .badge-rendah { background-color: #dc3545; }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar p-3" style="width: 260px;">
        <h5 class="fw-bold mb-0">Hijab Store Zahra</h5>
        <small>Admin Dashboard</small>
        <hr class="border-light">
        <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-fill me-2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">
                    <i class="bi bi-box-seam me-2"></i>Produk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('stok.*') ? 'active' : '' }}" href="{{ route('stok.index') }}">
                    <i class="bi bi-archive me-2"></i>Stok
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">
                    <i class="bi bi-cart me-2"></i>Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                    <i class="bi bi-people me-2"></i>Pelanggan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('laporan.penjualan') ? 'active' : '' }}" href="{{ route('laporan.penjualan') }}">
                    <i class="bi bi-file-earmark-text me-2"></i>Laporan Penjualan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('laporan.stok') ? 'active' : '' }}" href="{{ route('laporan.stok') }}">
                    <i class="bi bi-file-earmark-text me-2"></i>Laporan Stok
                </a>
            </li>
        </ul>
        <div class="mt-auto pt-5">
            <div class="bg-white bg-opacity-25 rounded p-2 small">
                Logged in as<br><strong>{{ auth()->user()->name ?? 'admin' }}</strong>
            </div>
        </div>
    </div>

    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="card-title-pink mb-0">Admin Panel</h4>
                <small class="text-muted">Manage your inventory & sales</small>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>