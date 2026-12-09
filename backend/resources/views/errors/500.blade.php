<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 — Gangguan Server</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card shadow-sm text-center p-4" style="max-width:420px;border-radius:12px;">
        <h1 class="display-5 fw-bold text-warning">500</h1>
        <h2 class="h5 mb-2">Terjadi Kesalahan pada Server</h2>
        <p class="text-muted small mb-4">Silakan coba beberapa saat lagi.</p>
        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
    </div>
</body>
</html>
