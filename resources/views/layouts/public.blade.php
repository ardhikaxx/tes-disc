<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $appSettings['site_name'] ?? 'DISC Insight') — {{ $appSettings['site_tagline'] ?? 'Asesmen Gaya Perilaku DISC' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --disc-bg: #ffffff;
            --disc-surface: #f8fafc;
            --disc-surface-2: #f1f5f9;
            --disc-border: #e2e8f0;
            --disc-ink: #0f172a;
            --disc-muted: #475569;
            --disc-subtle: #64748b;
            --disc-accent: #0f172a;
            --disc-navy: #1e293b;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--disc-bg);
            color: var(--disc-ink);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }

        .editorial-nav {
            background-color: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--disc-border);
        }

        .editorial-card {
            background-color: #ffffff;
            border: 1px solid var(--disc-border);
            border-radius: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .editorial-card-hover:hover {
            border-color: #cbd5e1;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
            transform: translateY(-2px);
        }

        .btn-ink {
            background-color: var(--disc-ink);
            color: #ffffff;
            border: 1px solid var(--disc-ink);
            border-radius: 10px;
            padding: 0.72rem 1.4rem;
            font-weight: 600;
            transition: all 0.18s ease;
        }

        .btn-ink:hover, .btn-ink:focus {
            background-color: #1e293b;
            border-color: #1e293b;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-outline-ink {
            background-color: #ffffff;
            color: var(--disc-ink);
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0.72rem 1.4rem;
            font-weight: 600;
            transition: all 0.18s ease;
        }

        .btn-outline-ink:hover {
            background-color: var(--disc-surface);
            border-color: var(--disc-ink);
            color: var(--disc-ink);
        }

        .section-eyebrow {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--disc-subtle);
        }

        .editorial-footer {
            background-color: var(--disc-surface);
            border-top: 1px solid var(--disc-border);
            color: var(--disc-muted);
        }
    </style>

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg sticky-top editorial-nav py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark text-decoration-none" href="{{ route('home') }}">
                @if(!empty($appSettings['site_logo']))
                    <img src="{{ asset('storage/' . $appSettings['site_logo']) }}" alt="Logo" height="32" class="rounded">
                @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-dark text-white" style="width: 32px; height: 32px; font-size: 0.85rem;">
                        <i class="fa-solid fa-compass"></i>
                    </span>
                @endif
                <span class="font-display">{{ $appSettings['site_name'] ?? 'DISC Insight' }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('home') ? 'text-dark fw-semibold' : 'text-secondary' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('test.instructions') ? 'text-dark fw-semibold' : 'text-secondary' }}" href="{{ route('test.instructions') }}">Instruksi Tes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('privacy') ? 'text-dark fw-semibold' : 'text-secondary' }}" href="{{ route('privacy') }}">Kebijakan Privasi</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-ink btn-sm px-3 py-2" href="{{ route('test.instructions') }}">
                            Mulai Tes DISC <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="editorial-footer py-5 mt-5">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-dark text-white" style="width: 28px; height: 28px; font-size: 0.78rem;">
                            <i class="fa-solid fa-compass"></i>
                        </span>
                        <span class="fw-bold text-dark font-display">{{ $appSettings['site_name'] ?? 'DISC Insight' }}</span>
                    </div>
                    <p class="small mb-2">{{ $appSettings['footer_text'] ?? 'Platform asesmen gaya perilaku DISC berbasis metode Forced Choice untuk refleksi diri dan pengembangan komunikasi.' }}</p>
                    <p class="small text-secondary mb-0">
                        <i class="fa-regular fa-circle-info me-1"></i>
                        {{ $appSettings['instrument_disclaimer'] ?? 'Hasil tes merupakan gambaran kecenderungan perilaku, bukan diagnosis psikologis atau medis.' }}
                    </p>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <h6 class="fw-bold text-dark small text-uppercase mb-3">Navigasi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-secondary">Beranda</a></li>
                        <li><a href="{{ route('test.instructions') }}" class="text-decoration-none text-secondary">Instruksi Tes</a></li>
                        <li><a href="{{ route('test.identity') }}" class="text-decoration-none text-secondary">Mulai Pengerjaan</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-decoration-none text-secondary">Kebijakan Privasi</a></li>
                    </ul>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <h6 class="fw-bold text-dark small text-uppercase mb-3">Platform</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        @if(!empty($appSettings['contact_email']))
                            <li><i class="fa-regular fa-envelope me-1"></i> {{ $appSettings['contact_email'] }}</li>
                        @endif
                        <li><a href="{{ route('admin.login') }}" class="text-decoration-none text-secondary"><i class="fa-solid fa-lock me-1"></i> Portal Administrator</a></li>
                    </ul>
                </div>
            </div>

            <hr class="my-4 border-secondary-subtle">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-secondary">
                <span>{{ $appSettings['copyright_text'] ?? '© ' . date('Y') . ' DISC Insight. Seluruh hak cipta dilindungi.' }}</span>
                <span>Laravel {{ app()->version() }} • Editorial DISC Assessment</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    @if(session('success') || session('error') || session('info'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                @if(session('success'))
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('success')), confirmButtonColor: '#0f172a' });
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
