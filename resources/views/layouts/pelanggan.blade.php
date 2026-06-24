<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Hijab Store Zahra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root { --pink: #e6007e; --pink-dark: #c2185b; }
        body { background-color: #f8f5f7; }
        .navbar-zahra {
            background: linear-gradient(90deg, var(--pink-dark), var(--pink));
        }
        .navbar-zahra .navbar-brand, .navbar-zahra .nav-link {
            color: #fff !important; font-weight: 600;
        }
        .product-card {
            border: none; border-radius: 14px; transition: transform .2s;
        }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,.08); }
        .price-tag { color: var(--pink-dark); font-weight: 700; }
        .btn-pink { background-color: var(--pink); border-color: var(--pink); color: #fff; }
        .btn-pink:hover { background-color: var(--pink-dark); color: #fff; }
    </style>
</head>
<body>
<nav class="navbar navbar-zahra px-4 py-3">
    <span class="navbar-brand mb-0">Hijab Store Zahra</span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white">Hai, {{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>