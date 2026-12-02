<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - UMKMHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 420px; border-radius: 16px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="badge bg-warning text-dark mb-2">ADMINISTRATOR PORTAL</span>
                <h4 class="fw-bold mb-1">UMKMHub Admin</h4>
                <p class="text-muted small">Masuk untuk memantau grafik & aktivitas pelaku UMKM</p>
            </div>
            @if($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email Admin</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">Masuk ke Panel Admin</button>
            </form>
            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="small text-muted text-decoration-none">← Kembali ke Login Pelaku UMKM</a>
            </div>
        </div>
    </div>
</body>
</html>
