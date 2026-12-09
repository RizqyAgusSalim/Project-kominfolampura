<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SIPAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    <script>
        window.tailwind = { config: { corePlugins: { preflight: false } } };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at 15% 20%, #1E3A8A 0%, #0B1F44 55%, #07132B 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow: hidden;
            position: relative;
        }
        @keyframes floatOrb3D {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
            50% { transform: translate3d(14px, -18px, 24px) rotate(8deg); }
        }
        @keyframes cardEnter3D {
            from {
                opacity: 0;
                transform: perspective(1000px) translateY(24px) rotateX(8deg) scale(0.97);
            }
            to {
                opacity: 1;
                transform: perspective(1000px) translateY(0) rotateX(0deg) scale(1);
            }
        }
        .orb-3d {
            position: absolute;
            border-radius: 999px;
            filter: blur(48px);
            opacity: 0.35;
            pointer-events: none;
            animation: floatOrb3D 9s ease-in-out infinite;
        }
        .login-card {
            width: 100%;
            max-width: 410px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            animation: cardEnter3D 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
            position: relative;
            z-index: 10;
        }
        .btn-login-3d {
            background: linear-gradient(135deg, #1D4ED8 0%, #2563EB 100%);
            border: 0;
            border-radius: 12px;
            box-shadow: 0 8px 20px -4px rgba(29, 78, 216, 0.45);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-login-3d:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(29, 78, 216, 0.55);
        }
    </style>
</head>
<body>
<div class="orb-3d" style="width: 300px; height: 300px; background: #3B82F6; top: -60px; left: -60px;"></div>
<div class="orb-3d" style="width: 260px; height: 260px; background: #60A5FA; bottom: -50px; right: -40px; animation-delay: -4s;"></div>

<div class="card login-card p-4 p-sm-5">
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-2 shadow-sm"
             style="width: 54px; height: 54px; background: linear-gradient(135deg, #0B1F44, #1D4ED8); color: #fff;">
            <i class="bi bi-layers-half fs-4"></i>
        </div>
        <div class="fw-bold fs-3" style="color: #0B1F44; letter-spacing: 0.05em;">SIPAD</div>
        <div class="text-muted small">Sistem Permintaan Aplikasi Perangkat Daerah</div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small rounded-3" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label fw-semibold small text-slate-700">Username</label>
            <input type="text"
                   class="form-control rounded-3 py-2 @error('username') is-invalid @enderror"
                   id="username"
                   name="username"
                   value="{{ old('username') }}"
                   required
                   autofocus
                   autocomplete="username">
        </div>

        <div class="mb-4">
            <label for="password" class="form-label fw-semibold small text-slate-700">Kata Sandi</label>
            <div class="input-group">
                <input type="password"
                       class="form-control rounded-start-3 py-2 @error('password') is-invalid @enderror"
                       id="password"
                       name="password"
                       required
                       autocomplete="current-password">
                <button class="btn btn-outline-secondary rounded-end-3" type="button" id="togglePassword" aria-label="Tampilkan kata sandi">
                    <i class="bi bi-eye" id="toggleIcon"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-login-3d w-100 py-2.5 fw-semibold">
            Masuk
        </button>
    </form>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>
</body>
</html>
