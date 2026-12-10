<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Administrator — {{ $appSettings['site_name'] ?? 'DISC Insight' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        h1, h2, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="w-100" style="max-width: 420px;">
        <div class="text-center mb-4">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-dark text-white mb-3" style="width: 44px; height: 44px;">
                <i class="fa-solid fa-compass"></i>
            </span>
            <h1 class="h4 fw-bold mb-1">Portal Administrator</h1>
            <p class="small text-secondary mb-0">{{ $appSettings['site_name'] ?? 'DISC Insight' }} — Pengelolaan Instrumen &amp; Peserta</p>
        </div>

        <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
            @if(session('error'))
                <div class="alert alert-danger small">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success small">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email Administrator</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="admin@discplatform.test"
                           required
                           autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    <label class="form-check-label small text-secondary" for="remember">Ingat sesi saya</label>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                    Masuk ke Dashboard <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
            </form>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="small text-secondary text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Halaman Publik
            </a>
        </div>
    </div>
</body>
</html>
