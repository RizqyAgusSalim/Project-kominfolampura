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

    <script>
        window.tailwind = {
            config: {
                corePlugins: { preflight: false }
            }
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --brand-900: #0B1F44;
            --brand-700: #1D4ED8;
            --brand-100: #E0EAFF;
            --surface: #FFFFFF;
            --bg: #F4F7FB;
            --text: #1F2937;
            --muted: #6B7280;
            --border: #E5E7EB;
        }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: radial-gradient(circle at top right, #E8F0FE 0%, var(--bg) 45%, #F8FAFC 100%);
            color: var(--text);
            font-size: 0.95rem;
            overflow-x: hidden;
        }
        .sidebar-desktop {
            width: 248px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0B1F44 0%, #102A5C 100%);
            color: #fff;
            flex-shrink: 0;
            box-shadow: 4px 0 24px rgba(11, 31, 68, 0.08);
        }
        .sidebar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: 0.04em;
            color: #fff;
            text-decoration: none;
        }
        .nav-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.78);
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: transform 0.22s ease, background-color 0.22s ease, color 0.22s ease;
        }
        .nav-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #fff;
            transform: translateX(4px);
        }
        .nav-sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(29, 78, 216, 0.9) 0%, rgba(59, 130, 246, 0.75) 100%);
            color: #fff;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.35);
        }
        .topbar-glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(229, 231, 235, 0.8);
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .card-sipad {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 16px;
            box-shadow: 0 8px 24px -8px rgba(15, 23, 42, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.04);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }
        .perspective-wrap {
            perspective: 1100px;
        }
        .card-3d {
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }
        .card-3d:hover {
            box-shadow: 0 18px 36px -12px rgba(29, 78, 216, 0.18), 0 4px 12px -4px rgba(15, 23, 42, 0.08);
        }
        .card-3d-inner {
            transform: translateZ(16px);
        }
        @keyframes enter3D {
            from {
                opacity: 0;
                transform: perspective(900px) translateY(16px) rotateX(6deg);
            }
            to {
                opacity: 1;
                transform: perspective(900px) translateY(0) rotateX(0deg);
            }
        }
        .animate-enter-3d {
            animation: enter3D 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .btn {
            border-radius: 10px;
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease;
        }
        .btn:active {
            transform: scale(0.97);
        }
        .btn-primary {
            background: linear-gradient(135deg, #1D4ED8 0%, #2563EB 100%);
            border-color: #1D4ED8;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.22);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(29, 78, 216, 0.3);
        }
        .badge-status {
            display: inline-block;
            padding: 0.38em 0.78em;
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 999px;
        }
        /* Penyelarasan DataTables Pagination pada Mobile, Tablet, dan Desktop */
        .dt-container .row {
            align-items: center;
            row-gap: 0.75rem;
        }
        .dt-container .dt-paging nav,
        .dt-container .dt-paging ul.pagination {
            margin-bottom: 0 !important;
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
        }
        @media (max-width: 767.98px) {
            .dt-container .dt-length,
            .dt-container .dt-search,
            .dt-container .dt-info,
            .dt-container .dt-paging {
                text-align: center !important;
                display: flex;
                justify-content: center;
                width: 100%;
            }
            .dt-container .dt-paging ul.pagination {
                justify-content: center;
            }
        }
        @media (min-width: 768px) {
            .dt-container .dt-paging {
                display: flex;
                justify-content: flex-end;
            }
        }
        @media (max-width: 575.98px) {
            .btn-touch {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .animate-enter-3d, .card-3d, .btn, .nav-sidebar .nav-link {
                animation: none !important;
                transition: none !important;
                transform: none !important;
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
            <i class="bi bi-layers-half me-2 text-info"></i>SIPAD
        </a>
        <small class="text-white-50 mb-4">Diskominfo Lampung Utara</small>
        @include('partials.nav-links')
    </aside>

    {{-- Sidebar Mobile Offcanvas (< 992px) --}}
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel" style="background: linear-gradient(180deg, #0B1F44 0%, #102A5C 100%) !important; width: 260px;">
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
        <header class="topbar-glass px-3 py-2 d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-label="Buka menu navigasi">
                    <i class="bi bi-list"></i>
                </button>
                <span class="fw-semibold d-none d-sm-inline text-slate-700">@yield('page_title', 'Dashboard')</span>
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
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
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
    <div id="sipadToast" class="toast align-items-center border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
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

    // Tampilkan toast otomatis untuk notifikasi flash session (login, tambah, ubah, hapus)
    @if (session('success'))
        window.addEventListener('DOMContentLoaded', () => {
            window.showSipadToast(@json(session('success')), false);
        });
    @endif
    @if (session('error'))
        window.addEventListener('DOMContentLoaded', () => {
            window.showSipadToast(@json(session('error')), true);
        });
    @endif

    // Efek tilt 3D halus pada perangkat dengan pointer presisi (desktop)
    if (window.matchMedia('(hover: hover) and (prefers-reduced-motion: no-preference)').matches) {
        document.querySelectorAll('.card-3d').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = `perspective(900px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg) translateY(-4px)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });
    }
</script>
@stack('scripts')
</body>
</html>
