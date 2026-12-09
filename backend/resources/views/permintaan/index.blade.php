@extends('layouts.app')

@section('title', 'Daftar Permintaan')
@section('page_title', auth()->user()->isDeveloper() ? 'Tugas Saya' : 'Daftar Permintaan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">
        {{ auth()->user()->isDeveloper() ? 'Tugas Pengembangan Saya' : 'Daftar Permintaan Aplikasi' }}
    </h1>
    @if (auth()->user()->isOperator())
        <a href="{{ route('permintaan.create') }}" class="btn btn-primary btn-touch">
            <i class="bi bi-plus-lg me-1"></i> Ajukan Baru
        </a>
    @endif
</div>

<div class="card-sipad animate-enter-3d p-3">
    <form method="GET" action="{{ route('permintaan.index') }}" class="row g-2 align-items-end mb-3">
        <div class="col-12 col-sm-6 col-md-4">
            <label for="statusFilter" class="form-label small fw-semibold mb-1">Filter Status</label>
            <select name="status" id="statusFilter" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st->value }}" {{ $statusFilter === $st->value ? 'selected' : '' }}>
                        {{ $st->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        @if ($statusFilter)
            <div class="col-auto">
                <a href="{{ route('permintaan.index') }}" class="btn btn-sm btn-outline-secondary">Atur ulang</a>
            </div>
        @endif
    </form>

    @if ($items->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            <p class="mb-3">Belum ada permintaan.</p>
            @if (auth()->user()->isOperator())
                <a href="{{ route('permintaan.create') }}" class="btn btn-primary">Ajukan Permintaan Pertama</a>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table id="tabelPermintaan" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Instansi</th>
                        <th>Jenis</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Target</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td class="text-nowrap fw-semibold small">{{ $item->kode_tiket }}</td>
                            <td>{{ $item->judul }}</td>
                            <td class="small">{{ $item->perangkatDaerah?->nama ?? '-' }}</td>
                            <td class="small">{{ $item->jenis->label() }}</td>
                            <td class="small">
                                @if ($item->prioritas)
                                    <span class="badge rounded-pill" style="background-color: {{ $item->prioritas->color() }};">
                                        {{ $item->prioritas->label() }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-status" style="{{ $item->status->badgeStyle() }}">
                                    {{ $item->status->label() }}
                                </span>
                            </td>
                            <td class="text-nowrap small" data-order="{{ $item->target_selesai?->format('Y-m-d') }}">
                                {{ $item->target_selesai?->translatedFormat('d M Y') }}
                            </td>
                            <td class="text-end text-nowrap">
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
@if ($items->isNotEmpty())
<script>
    $(function () {
        $('#tabelPermintaan').DataTable({
            responsive: true,
            order: [[0, 'desc']],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });
</script>
@endif
@endpush
