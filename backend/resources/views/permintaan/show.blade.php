@extends('layouts.app')

@section('title', $permintaan->kode_tiket)
@section('page_title', 'Detail Permintaan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <div class="text-muted small fw-semibold">{{ $permintaan->kode_tiket }}</div>
        <h1 class="h4 fw-bold mb-2">{{ $permintaan->judul }}</h1>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span id="statusBadge" class="badge-status" style="{{ $permintaan->status->badgeStyle() }}">
                {{ $permintaan->status->label() }}
            </span>
            <span id="prioritasBadge" class="badge rounded-pill {{ $permintaan->prioritas ? '' : 'd-none' }}"
                  style="{{ $permintaan->prioritas ? 'background-color: '.$permintaan->prioritas->color().';' : '' }}">
                {{ $permintaan->prioritas?->label() }}
            </span>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('permintaan.index') }}" class="btn btn-outline-secondary btn-sm btn-touch">Kembali</a>
        @can('update', $permintaan)
            <a href="{{ route('permintaan.edit', $permintaan) }}" class="btn btn-outline-primary btn-sm btn-touch" id="btnEditTiket">Ubah</a>
        @endcan
        @can('delete', $permintaan)
            <button type="button" class="btn btn-outline-danger btn-sm btn-touch" id="btnHapusTiket" data-bs-toggle="modal" data-bs-target="#modalHapusTiket">
                Hapus
            </button>
        @endcan
    </div>
</div>

<div class="row g-3 perspective-wrap">
    <div class="col-12 col-lg-7">
        <div class="card-sipad animate-enter-3d p-3 p-md-4 mb-3">
            <h2 class="h6 fw-bold mb-3">Informasi Permintaan</h2>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted">Perangkat Daerah</dt>
                <dd class="col-sm-8">{{ $permintaan->perangkatDaerah?->nama ?? '-' }}</dd>

                <dt class="col-sm-4 text-muted">Pemohon</dt>
                <dd class="col-sm-8">{{ $permintaan->pemohon?->name ?? '-' }}</dd>

                <dt class="col-sm-4 text-muted">Jenis</dt>
                <dd class="col-sm-8">{{ $permintaan->jenis->label() }}</dd>

                <dt class="col-sm-4 text-muted">Target Selesai</dt>
                <dd class="col-sm-8">{{ $permintaan->target_selesai?->translatedFormat('d M Y') }}</dd>

                <dt class="col-sm-4 text-muted">Developer</dt>
                <dd class="col-sm-8" id="developerText">{{ $permintaan->developer?->name ?? '-' }}</dd>

                <dt class="col-sm-4 text-muted">Deskripsi</dt>
                <dd class="col-sm-8 mb-0" style="white-space: pre-line;">{{ $permintaan->deskripsi }}</dd>
            </dl>

            <div id="alasanPenolakanBox" class="alert alert-danger mt-3 mb-0 small {{ $permintaan->alasan_penolakan ? '' : 'd-none' }}">
                <div class="fw-bold mb-1">Alasan Penolakan:</div>
                <div id="alasanPenolakanText">{{ $permintaan->alasan_penolakan }}</div>
            </div>
        </div>

        <div class="card-sipad p-3 p-md-4">
            <h2 class="h6 fw-bold mb-3">Lampiran</h2>
            @if ($permintaan->lampiran->isEmpty())
                <p class="text-muted small mb-0">Tidak ada lampiran.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($permintaan->lampiran as $file)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center gap-2">
                            <div class="small text-truncate">
                                <i class="bi bi-paperclip me-1"></i>
                                <span>{{ $file->nama_asli }}</span>
                                <span class="text-muted">({{ number_format($file->ukuran / 1024, 1) }} KB)</span>
                            </div>
                            <a href="{{ route('lampiran.unduh', $file) }}" class="btn btn-sm btn-outline-primary flex-shrink-0">
                                <i class="bi bi-download"></i> Unduh
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card-sipad animate-enter-3d p-3 p-md-4 mb-3"
             style="animation-delay: 80ms;"
             id="detailConfig"
             data-permintaan-id="{{ $permintaan->id }}"
             data-user-role="{{ auth()->user()->role->value }}"
             data-user-id="{{ auth()->id() }}"
             data-developer-id="{{ $permintaan->developer_id ?? '' }}"
             data-status="{{ $permintaan->status->value }}">
            <h2 class="h6 fw-bold mb-3">Panel Aksi</h2>
            <div id="panelAksi" class="d-flex flex-wrap gap-2">
                {{-- Dirender oleh server pada load awal, dan diperbarui oleh JS setelah transisi --}}
                @php
                    $role = auth()->user()->role->value;
                    $st = $permintaan->status->value;
                    $isAssignedDev = $role === 'developer' && (int) $permintaan->developer_id === (int) auth()->id();
                @endphp

                @if ($role === 'admin' && $st === 'diajukan')
                    <button type="button" class="btn btn-primary btn-touch" data-action="verifikasi">Verifikasi</button>
                    <button type="button" class="btn btn-danger btn-touch" data-bs-toggle="modal" data-bs-target="#modalTolak">Tolak</button>
                @elseif ($role === 'admin' && $st === 'diverifikasi')
                    <button type="button" class="btn btn-primary btn-touch" data-bs-toggle="modal" data-bs-target="#modalSetujui">Setujui &amp; Tugaskan</button>
                @elseif ($isAssignedDev && $st === 'disetujui')
                    <button type="button" class="btn btn-warning btn-touch" data-action="kerjakan">Mulai Kerjakan</button>
                @elseif ($isAssignedDev && $st === 'dikerjakan')
                    <button type="button" class="btn btn-success btn-touch" data-bs-toggle="modal" data-bs-target="#modalSelesai">Selesaikan</button>
                @else
                    <span class="text-muted small">Tidak ada aksi tersedia untuk status dan peran saat ini.</span>
                @endif
            </div>
        </div>

        <div class="card-sipad p-3 p-md-4">
            <h2 class="h6 fw-bold mb-3">Timeline Riwayat Status</h2>
            <div id="timelineRiwayat" class="d-flex flex-column gap-3">
                @foreach ($permintaan->riwayatStatus as $riwayat)
                    <div class="border-start border-2 ps-3 position-relative">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            @if ($riwayat->dari_status)
                                <span class="small text-muted">{{ $riwayat->dari_status->label() }} &rarr;</span>
                            @endif
                            <span class="badge-status" style="{{ $riwayat->ke_status->badgeStyle() }}">
                                {{ $riwayat->ke_status->label() }}
                            </span>
                        </div>
                        <div class="small text-muted">
                            Oleh <strong>{{ $riwayat->pengubah?->name ?? '-' }}</strong>
                            &middot; {{ $riwayat->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }} WIB
                        </div>
                        @if ($riwayat->catatan)
                            <div class="small mt-1">{{ $riwayat->catatan }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Modal Tolak (Admin @ diajukan) --}}
<div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="formTolak">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Permintaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="alasanTolak" class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea id="alasanTolak" class="form-control" rows="3" required></textarea>
                    <div class="invalid-feedback" id="errAlasanTolak"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger" id="btnSubmitTolak">Tolak Permintaan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Setujui (Admin @ diverifikasi) --}}
<div class="modal fade" id="modalSetujui" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="formSetujui">
            <div class="modal-header">
                <h5 class="modal-title">Setujui &amp; Tugaskan Developer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="selectDeveloper" class="form-label fw-semibold">Developer <span class="text-danger">*</span></label>
                    <select id="selectDeveloper" class="form-select" required>
                        <option value="">-- Pilih Developer --</option>
                        @foreach ($developers as $dev)
                            <option value="{{ $dev->id }}">{{ $dev->name }} ({{ $dev->username }})</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="errDeveloper"></div>
                </div>
                <div class="mb-3">
                    <label for="selectPrioritas" class="form-label fw-semibold">Prioritas <span class="text-danger">*</span></label>
                    <select id="selectPrioritas" class="form-select" required>
                        <option value="">-- Pilih Prioritas --</option>
                        @foreach ($prioritasList as $prio)
                            <option value="{{ $prio->value }}">{{ $prio->label() }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="errPrioritas"></div>
                </div>
                <div class="mb-2">
                    <label for="catatanSetujui" class="form-label fw-semibold">Catatan (Opsional)</label>
                    <textarea id="catatanSetujui" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitSetujui">Setujui</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Selesai (Developer @ dikerjakan) --}}
<div class="modal fade" id="modalSelesai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="formSelesai">
            <div class="modal-header">
                <h5 class="modal-title">Selesaikan Permintaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="catatanSelesai" class="form-label fw-semibold">Catatan Penyelesaian <span class="text-danger">*</span></label>
                    <textarea id="catatanSelesai" class="form-control" rows="3" required></textarea>
                    <div class="invalid-feedback" id="errCatatanSelesai"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success" id="btnSubmitSelesai">Tandai Selesai</button>
            </div>
        </form>
    </div>
</div>

@can('delete', $permintaan)
{{-- Modal Hapus (Operator @ diajukan) --}}
<div class="modal fade" id="modalHapusTiket" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Hapus Permintaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Apakah Anda yakin ingin menghapus permintaan <strong>{{ $permintaan->kode_tiket }}</strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection

@push('scripts')
<script src="{{ asset('js/permintaan-detail.js') }}"></script>
@endpush
