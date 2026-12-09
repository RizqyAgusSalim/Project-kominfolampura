<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPAD') — Diskominfo Lampung Utara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.bootstrap5.min.css" rel="stylesheet" crossorigin="anonymous">

    <style>
        :root {
            --brand-900: #0B1F44;
            --brand-700: #1D4ED8;
            --brand-100: #E0EAFF;
            --surface: #FFFFFF;
            --bg: #F4F6FA;
            --text: #1F2937;
            --muted: #6B7280;
            --border: #E5E7EB;
        }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            font-size: 0.95rem;
            overflow-x: hidden;
        }
        .sidebar-desktop {
            width: 240px;
            min-height: 100vh;
            background-color: var(--brand-900);
            color: #fff;
            flex-shrink: 0;
        }
        .sidebar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 0.04em;
            color: #fff;
            text-decoration: none;
        }
        .nav-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            padding: 0.6rem 0.85rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .nav-sidebar .nav-link:hover,
        .nav-sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.14);
            color: #fff;
        }
        .card-sipad {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        .btn {
            border-radius: 8px;
        }
        .btn-primary {
            background-color: var(--brand-700);
            border-color: var(--brand-700);
        }
        .badge-status {
            display: inline-block;
            padding: 0.35em 0.7em;
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 999px;
        }
        @media (max-width: 575.98px) {
            .btn-touch {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    {{-- Sidebar Desktop (>= 992px) --}}
    <aside class="sidebar-desktop d-none d-lg-flex flex-column p-3">
        <a href="{{ route('dashboard') }}" class="sidebar-brand mb-1">
            <i class="bi bi-layers-half me-2"></i>SIPAD
        </a>
        <small class="text-white-50 mb-4">Diskominfo Lampung Utara</small>
        @include('partials.nav-links')
    </aside>

    {{-- Sidebar Mobile Offcanvas (< 992px) --}}
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel" style="background-color: var(--brand-900) !important; width: 260px;">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold" id="sidebarMobileLabel">SIPAD</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
        </div>
        <div class="offcanvas-body">
            @include('partials.nav-links')
        </div>
    </div>

    {{-- Main Content --}}
    <div class="flex-grow-1 d-flex flex-column min-vh-100 min-w-0">
        <header class="bg-white border-bottom px-3 py-2 d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-label="Buka menu navigasi">
                    <i class="bi bi-list"></i>
                </button>
                <span class="fw-semibold d-none d-sm-inline">@yield('page_title', 'Dashboard')</span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end lh-sm">
                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->role->label() }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="p-3 p-lg-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Toast Container --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080;" aria-live="polite" aria-atomic="true">
    <div id="sipadToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="sipadToastBody"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.bootstrap5.min.js" crossorigin="anonymous"></script>
<script>
    window.showSipadToast = function (message, isError = false) {
        const toastEl = document.getElementById('sipadToast');
        const bodyEl = document.getElementById('sipadToastBody');
        toastEl.classList.remove('text-bg-success', 'text-bg-danger');
        toastEl.classList.add(isError ? 'text-bg-danger' : 'text-bg-success');
        bodyEl.textContent = message;
        const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 4000 });
        toast.show();
    };
</script>
@stack('scripts')
</body>
</html>
