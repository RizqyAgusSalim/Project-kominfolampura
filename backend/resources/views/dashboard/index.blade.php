@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="card-sipad animate-enter-3d p-3 p-md-4 mb-4 border-0 text-white"
     style="background: linear-gradient(135deg, #0B1F44 0%, #1D4ED8 100%);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="small text-white-50 mb-1">
                {{ auth()->user()->role->label() }}
                @if (auth()->user()->perangkatDaerah)
                    &middot; {{ auth()->user()->perangkatDaerah->nama }}
                @endif
            </div>
            <h1 class="h3 fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}!</h1>
            <p class="small text-white-75 mb-0">
                Pantau progres dan kelola permintaan pengembangan aplikasi perangkat daerah secara terpadu.
            </p>
        </div>
        @if (auth()->user()->isOperator())
            <a href="{{ route('permintaan.create') }}" class="btn btn-light text-primary fw-semibold btn-touch shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Ajukan Permintaan Baru
            </a>
        @endif
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-0">Ringkasan Permintaan</h2>
        <small class="text-muted">Diperbarui <span id="lastUpdatedText">{{ $updatedAt }}</span></small>
    </div>
    <div class="d-flex gap-2">
        <button type="button" id="btnRefreshStats" class="btn btn-outline-primary btn-sm btn-touch">
            <i class="bi bi-arrow-clockwise me-1"></i> Muat ulang
        </button>
    </div>
</div>

<div class="row g-2 g-md-3 mb-4 perspective-wrap">
    @php
        $cards = [
            ['key' => 'total', 'label' => 'Total', 'color' => '#0B1F44', 'bg' => '#EFF6FF', 'icon' => 'bi-collection'],
            ['key' => 'diajukan', 'label' => 'Diajukan', 'color' => '#374151', 'bg' => '#F3F4F6', 'icon' => 'bi-send'],
            ['key' => 'diverifikasi', 'label' => 'Diverifikasi', 'color' => '#1E40AF', 'bg' => '#DBEAFE', 'icon' => 'bi-patch-check'],
            ['key' => 'disetujui', 'label' => 'Disetujui', 'color' => '#3730A3', 'bg' => '#E0E7FF', 'icon' => 'bi-person-check'],
            ['key' => 'dikerjakan', 'label' => 'Dikerjakan', 'color' => '#92400E', 'bg' => '#FEF3C7', 'icon' => 'bi-code-slash'],
            ['key' => 'selesai', 'label' => 'Selesai', 'color' => '#065F46', 'bg' => '#D1FAE5', 'icon' => 'bi-check2-circle'],
            ['key' => 'ditolak', 'label' => 'Ditolak', 'color' => '#991B1B', 'bg' => '#FEE2E2', 'icon' => 'bi-x-circle'],
        ];
    @endphp

    @foreach ($cards as $idx => $card)
        <div class="col-6 col-md-4 col-xl">
            <div class="card-sipad card-3d animate-enter-3d p-3 h-100" style="animation-delay: {{ $idx * 45 }}ms;">
                <div class="card-3d-inner">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted fw-medium">{{ $card['label'] }}</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                              style="width: 30px; height: 30px; background-color: {{ $card['bg'] }}; color: {{ $card['color'] }};">
                            <i class="bi {{ $card['icon'] }} small"></i>
                        </span>
                    </div>
                    <div class="fs-3 fw-bold" style="color: {{ $card['color'] }};" data-stat-key="{{ $card['key'] }}">
                        {{ $counts[$card['key']] ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card-sipad animate-enter-3d p-3" style="animation-delay: 240ms;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">5 Permintaan Terbaru</h2>
        <a href="{{ route('permintaan.index') }}" class="small text-decoration-none">Lihat semua</a>
    </div>

    @if ($terbaru->isEmpty())
        <div class="text-center py-4 text-muted">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
            Belum ada permintaan.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Instansi</th>
                        <th>Status</th>
                        <th>Target</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($terbaru as $item)
                        <tr>
                            <td class="text-nowrap fw-semibold small">{{ $item->kode_tiket }}</td>
                            <td>{{ $item->judul }}</td>
                            <td class="small">{{ $item->perangkatDaerah?->nama ?? '-' }}</td>
                            <td>
                                <span class="badge-status" style="{{ $item->status->badgeStyle() }}">
                                    {{ $item->status->label() }}
                                </span>
                            </td>
                            <td class="text-nowrap small">{{ $item->target_selesai?->translatedFormat('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('permintaan.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
