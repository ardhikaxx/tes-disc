<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — {{ $appSettings['site_name'] ?? 'DISC Insight' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        .admin-sidebar {
            width: 260px;
            background-color: #0f172a;
            color: #e2e8f0;
            flex-shrink: 0;
        }
        .admin-nav-link {
            color: #94a3b8;
            border-radius: 9px;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .admin-nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .admin-nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.14);
            font-weight: 600;
        }
        .admin-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex min-vh-100">
    {{-- Desktop Sidebar --}}
    <aside class="admin-sidebar d-none d-lg-flex flex-column p-3">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none px-2 py-2 mb-4">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-white text-dark" style="width: 32px; height: 32px;">
                <i class="fa-solid fa-compass"></i>
            </span>
            <div>
                <div class="fw-bold font-display lh-1">{{ $appSettings['site_name'] ?? 'DISC Insight' }}</div>
                <div class="text-secondary" style="font-size: 0.72rem;">Administrator</div>
            </div>
        </a>

        <nav class="vstack gap-1 flex-grow-1">
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line fa-fw"></i> Dashboard
            </a>
            <a href="{{ route('admin.tests.index') }}" class="admin-nav-link {{ request()->routeIs('admin.tests.*', 'admin.versions.*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-list fa-fw"></i> Instrumen &amp; Soal
            </a>
            <a href="{{ route('admin.interpretations.index') }}" class="admin-nav-link {{ request()->routeIs('admin.interpretations.*') ? 'active' : '' }}">
                <i class="fa-solid fa-book-open fa-fw"></i> Interpretasi Hasil
            </a>
            <a href="{{ route('admin.participants.index') }}" class="admin-nav-link {{ request()->routeIs('admin.participants.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users fa-fw"></i> Data Peserta
            </a>
            <a href="{{ route('admin.settings.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders fa-fw"></i> Pengaturan
            </a>
        </nav>

        <div class="pt-3 border-top border-secondary-subtle border-opacity-25 vstack gap-2">
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                <i class="fa-solid fa-arrow-up-right-from-square fa-fw"></i> Lihat Halaman Publik
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="admin-nav-link w-100 border-0 bg-transparent text-start">
                    <i class="fa-solid fa-right-from-bracket fa-fw"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Offcanvas Sidebar --}}
    <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="adminMobileNav">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold">Panel Admin DISC</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <nav class="vstack gap-1">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.tests.index') }}" class="admin-nav-link {{ request()->routeIs('admin.tests.*', 'admin.versions.*') ? 'active' : '' }}">Instrumen &amp; Soal</a>
                <a href="{{ route('admin.interpretations.index') }}" class="admin-nav-link {{ request()->routeIs('admin.interpretations.*') ? 'active' : '' }}">Interpretasi Hasil</a>
                <a href="{{ route('admin.participants.index') }}" class="admin-nav-link {{ request()->routeIs('admin.participants.*') ? 'active' : '' }}">Data Peserta</a>
                <a href="{{ route('admin.settings.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Pengaturan</a>
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">Keluar</button>
            </form>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <header class="bg-white border-bottom py-3 px-3 px-md-4 d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-dark btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileNav">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="h5 fw-bold mb-0 text-dark">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="d-flex align-items-center gap-3 small">
                <span class="text-secondary d-none d-sm-inline">
                    <i class="fa-regular fa-user-circle me-1"></i> {{ auth()->user()?->name }}
                </span>
            </div>
        </header>

        <main class="flex-grow-1 p-3 p-md-4">
            @if($errors->any())
                <div class="alert alert-danger small mb-4">
                    <div class="fw-bold mb-1">Terjadi kesalahan validasi:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

@if(session('success') || session('error') || session('info'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        @if(session('success'))
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 3200 });
        @elseif(session('error'))
            Swal.fire({ icon: 'error', title: 'Perhatian', text: @json(session('error')), confirmButtonColor: '#0f172a' });
        @elseif(session('info'))
            Swal.fire({ icon: 'info', title: 'Informasi', text: @json(session('info')), confirmButtonColor: '#0f172a' });
        @endif
    });
</script>
@endif

@stack('scripts')
</body>
</html>
