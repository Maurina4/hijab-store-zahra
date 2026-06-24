<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Hijab Store Zahra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #e6007e, #9c27b0);
        }
        .login-card { max-width: 420px; width: 100%; border-radius: 16px; padding: 2.5rem; }
        .btn-login { background: linear-gradient(90deg, #e6007e, #c2185b); border: none; color: #fff; font-weight: 600; }
        h2 { color: #e6007e; font-weight: 800; }
    </style>
</head>
<body>
    <div class="card login-card shadow">
        <div class="text-center mb-3">
            <h2>Hijab Store Zahra</h2>
            <p class="text-muted">Admin Dashboard Login</p>
        </div>
        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-login w-100 py-2 rounded-pill">Login ke Dashboard</button>
        </form>
        <div class="text-center mt-3">
            <a href="{{ route('password.request') }}" class="text-decoration-none" style="color:#e6007e;">Lupa Password?</a>
        </div>
    </div>
</body>
</html>