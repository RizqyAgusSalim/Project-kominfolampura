@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">Ringkasan Permintaan</h1>
        <small class="text-muted">Diperbarui <span id="lastUpdatedText">{{ $updatedAt }}</span></small>
    </div>
    <div class="d-flex gap-2">
        <button type="button" id="btnRefreshStats" class="btn btn-outline-primary btn-sm btn-touch">
            <i class="bi bi-arrow-clockwise me-1"></i> Muat ulang
        </button>
        @if (auth()->user()->isOperator())
            <a href="{{ route('permintaan.create') }}" class="btn btn-primary btn-sm btn-touch">
                <i class="bi bi-plus-lg me-1"></i> Ajukan Baru
            </a>
        @endif
    </div>
</div>

<div class="row g-2 g-md-3 mb-4">
    @php
        $cards = [
            ['key' => 'total', 'label' => 'Total', 'color' => '#0B1F44'],
            ['key' => 'diajukan', 'label' => 'Diajukan', 'color' => '#374151'],
            ['key' => 'diverifikasi', 'label' => 'Diverifikasi', 'color' => '#1E40AF'],
            ['key' => 'disetujui', 'label' => 'Disetujui', 'color' => '#3730A3'],
            ['key' => 'dikerjakan', 'label' => 'Dikerjakan', 'color' => '#92400E'],
            ['key' => 'selesai', 'label' => 'Selesai', 'color' => '#065F46'],
            ['key' => 'ditolak', 'label' => 'Ditolak', 'color' => '#991B1B'],
        ];
    @endphp

    @foreach ($cards as $card)
        <div class="col-6 col-md-4 col-xl">
            <div class="card-sipad p-3 h-100">
                <div class="small text-muted mb-1">{{ $card['label'] }}</div>
                <div class="fs-3 fw-bold" style="color: {{ $card['color'] }};" data-stat-key="{{ $card['key'] }}">
                    {{ $counts[$card['key']] ?? 0 }}
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card-sipad p-3">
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
