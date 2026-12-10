@extends('layouts.app')

@section('title', $permintaan->kode_tiket)
@section('page_title', 'Detail Permintaan')

@push('styles')
<style>
    .timeline-list {
        position: relative;
        padding-left: 1.65rem;
    }
    .timeline-list::before {
        content: '';
        position: absolute;
        left: 0.45rem;
        top: 0.5rem;
        bottom: 0.5rem;
        width: 2px;
        background: linear-gradient(180deg, #BFDBFE 0%, #CBD5E1 100%);
        border-radius: 2px;
    }
    .timeline-item {
        position: relative;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .timeline-item:hover {
        border-color: #CBD5E1;
        box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.08);
    }
    .timeline-dot {
        position: absolute;
        left: -1.55rem;
        top: 1.05rem;
        width: 12px;
        height: 12px;
        border-radius: 999px;
        background-color: #1D4ED8;
        border: 2px solid #FFFFFF;
        box-shadow: 0 0 0 2px #BFDBFE;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <div class="d-inline-flex align-items-center gap-2 px-2.5 py-1 rounded-pill bg-primary-subtle text-primary small fw-semibold mb-2">
            <i class="bi bi-ticket-perforated"></i> {{ $permintaan->kode_tiket }}
        </div>
        <h1 class="h4 fw-bold mb-2 text-slate-800">{{ $permintaan->judul }}</h1>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span id="statusBadge" class="badge-status shadow-sm" style="{{ $permintaan->status->badgeStyle() }}">
                {{ $permintaan->status->label() }}
            </span>
            <span id="prioritasBadge" class="badge rounded-pill shadow-sm {{ $permintaan->prioritas ? '' : 'd-none' }}"
                  style="{{ $permintaan->prioritas ? 'background-color: '.$permintaan->prioritas->color().';' : '' }}">
                {{ $permintaan->prioritas?->label() }}
            </span>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('permintaan.index') }}" class="btn btn-outline-secondary btn-sm btn-touch">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('permintaan.cetak', $permintaan) }}" target="_blank" class="btn btn-outline-dark btn-sm btn-touch">
            <i class="bi bi-file-earmark-pdf me-1"></i> Cetak / PDF
        </a>
        @can('update', $permintaan)
            <a href="{{ route('permintaan.edit', $permintaan) }}" class="btn btn-outline-primary btn-sm btn-touch" id="btnEditTiket">
                <i class="bi bi-pencil me-1"></i> Ubah
            </a>
        @endcan
        @can('delete', $permintaan)
            <button type="button" class="btn btn-outline-danger btn-sm btn-touch" id="btnHapusTiket" data-bs-toggle="modal" data-bs-target="#modalHapusTiket">
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        @endcan
    </div>
</div>

<div class="row g-3 perspective-wrap">
    <div class="col-12 col-lg-7">
        <div class="card-sipad animate-enter-3d p-3 p-md-4 mb-3">
            <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                <i class="bi bi-info-circle text-primary"></i>
                <h2 class="h6 fw-bold mb-0">Informasi Permintaan</h2>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-sm mb-0 small align-top">
                    <tbody>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-2" style="width: 36%;">Perangkat Daerah</th>
                            <td class="py-2 fw-medium">{{ $permintaan->perangkatDaerah?->nama ?? '-' }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-2">Pemohon</th>
                            <td class="py-2">{{ $permintaan->pemohon?->name ?? '-' }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-2">Jenis Layanan</th>
                            <td class="py-2">{{ $permintaan->jenis->label() }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-2">Target Selesai</th>
                            <td class="py-2">{{ $permintaan->target_selesai?->translatedFormat('d M Y') }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-2">Developer</th>
                            <td class="py-2 fw-medium" id="developerText">{{ $permintaan->developer?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-semibold py-2">Deskripsi</th>
                            <td class="py-2" style="white-space: pre-line; line-height: 1.55;">{{ $permintaan->deskripsi }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="alasanPenolakanBox"
                 class="mt-3 p-3 rounded-3 border border-danger-subtle bg-danger-subtle text-danger-emphasis small {{ $permintaan->alasan_penolakan ? '' : 'd-none' }}">
                <div class="d-flex align-items-center gap-2 fw-bold mb-1">
                    <i class="bi bi-x-octagon-fill text-danger"></i>
                    <span>Alasan Penolakan</span>
                </div>
                <div id="alasanPenolakanText" style="white-space: pre-line; line-height: 1.5;">{{ $permintaan->alasan_penolakan }}</div>
            </div>
        </div>

        <div class="card-sipad animate-enter-3d p-3 p-md-4" style="animation-delay: 60ms;">
            <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                <i class="bi bi-paperclip text-primary"></i>
                <h2 class="h6 fw-bold mb-0">Lampiran Berkas</h2>
            </div>
            @if ($permintaan->lampiran->isEmpty())
                <p class="text-muted small mb-0">Tidak ada lampiran.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($permintaan->lampiran as $file)
                        <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center gap-2">
                            <div class="small text-truncate">
                                <i class="bi bi-file-earmark-text me-1 text-secondary"></i>
                                <span class="fw-medium">{{ $file->nama_asli }}</span>
                                <span class="text-muted">({{ number_format($file->ukuran / 1024, 1) }} KB)</span>
                            </div>
                            <a href="{{ route('lampiran.unduh', $file) }}"
                               class="btn btn-sm btn-outline-primary flex-shrink-0 btn-unduh-lampiran">
                                <i class="bi bi-download me-1"></i> Unduh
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
            <div class="d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                <i class="bi bi-sliders text-primary"></i>
                <h2 class="h6 fw-bold mb-0">Panel Aksi</h2>
            </div>
            <div id="panelAksi" class="d-flex flex-wrap gap-2">
                @php
                    $role = auth()->user()->role->value;
                    $st = $permintaan->status->value;
                    $isAssignedDev = $role === 'developer' && (int) $permintaan->developer_id === (int) auth()->id();
                @endphp

                @if ($role === 'admin' && $st === 'diajukan')
                    <button type="button" class="btn btn-primary btn-touch" data-action="verifikasi">
                        <i class="bi bi-check2-circle me-1"></i> Verifikasi
                    </button>
                    <button type="button" class="btn btn-danger btn-touch" data-bs-toggle="modal" data-bs-target="#modalTolak">
                        <i class="bi bi-x-circle me-1"></i> Tolak
                    </button>
                @elseif ($role === 'admin' && $st === 'diverifikasi')
                    <button type="button" class="btn btn-primary btn-touch" data-bs-toggle="modal" data-bs-target="#modalSetujui">
                        <i class="bi bi-person-check me-1"></i> Setujui &amp; Tugaskan
                    </button>
                @elseif ($isAssignedDev && $st === 'disetujui')
                    <button type="button" class="btn btn-warning btn-touch" data-action="kerjakan">
                        <i class="bi bi-play-circle me-1"></i> Mulai Kerjakan
                    </button>
                @elseif ($isAssignedDev && $st === 'dikerjakan')
                    <button type="button" class="btn btn-success btn-touch" data-bs-toggle="modal" data-bs-target="#modalSelesai">
                        <i class="bi bi-check-all me-1"></i> Selesaikan
                    </button>
                @else
                    <span class="text-muted small">Tidak ada aksi tersedia untuk status dan peran saat ini.</span>
                @endif
            </div>
        </div>

        <div class="card-sipad animate-enter-3d p-3 p-md-4" style="animation-delay: 120ms;">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-primary"></i>
                    <h2 class="h6 fw-bold mb-0">Timeline Riwayat Status</h2>
                </div>
                <span class="badge bg-light text-secondary border small" id="timelineCountBadge">{{ $permintaan->riwayatStatus->count() }} aktivitas</span>
            </div>
            <div id="timelineRiwayat" class="timeline-list d-flex flex-column gap-3">
                @foreach ($permintaan->riwayatStatus as $riwayat)
                    <div class="timeline-item">
                        <span class="timeline-dot" aria-hidden="true"></span>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                @if ($riwayat->dari_status)
                                    <span class="small text-muted">{{ $riwayat->dari_status->label() }} &rarr;</span>
                                @endif
                                <span class="badge-status" style="{{ $riwayat->ke_status->badgeStyle() }}">
                                    {{ $riwayat->ke_status->label() }}
                                </span>
                            </div>
                            <span class="text-muted" style="font-size: 0.75rem;">
                                {{ $riwayat->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>
                        <div class="small text-muted mb-1">
                            Oleh <strong class="text-dark">{{ $riwayat->pengubah?->name ?? '-' }}</strong>
                        </div>
                        @if ($riwayat->catatan)
                            <div class="small mt-2 bg-white rounded-2 p-2 border text-secondary">{{ $riwayat->catatan }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Modal Tolak (Admin @ diajukan) --}}
<div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow-lg" id="formTolak">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-x-octagon me-2"></i>Tolak Permintaan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">
                    Penolakan bersifat final dan akan tercatat pada riwayat serta surat permohonan.
                </p>
                <div class="mb-2">
                    <label for="alasanTolak" class="form-label fw-semibold small">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea id="alasanTolak" class="form-control rounded-3" rows="3" placeholder="Tuliskan alasan penolakan secara jelas..." required></textarea>
                    <div class="invalid-feedback" id="errAlasanTolak"></div>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger" id="btnSubmitTolak">Tolak Permintaan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Setujui (Admin @ diverifikasi) --}}
<div class="modal fade" id="modalSetujui" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow-lg" id="formSetujui">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Setujui &amp; Tugaskan Developer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="selectDeveloper" class="form-label fw-semibold small">Developer <span class="text-danger">*</span></label>
                    <select id="selectDeveloper" class="form-select rounded-3" required>
                        <option value="">-- Pilih Developer --</option>
                        @foreach ($developers as $dev)
                            <option value="{{ $dev->id }}">{{ $dev->name }} ({{ $dev->username }})</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="errDeveloper"></div>
                </div>
                <div class="mb-3">
                    <label for="selectPrioritas" class="form-label fw-semibold small">Prioritas <span class="text-danger">*</span></label>
                    <select id="selectPrioritas" class="form-select rounded-3" required>
                        <option value="">-- Pilih Prioritas --</option>
                        @foreach ($prioritasList as $prio)
                            <option value="{{ $prio->value }}">{{ $prio->label() }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="errPrioritas"></div>
                </div>
                <div class="mb-2">
                    <label for="catatanSetujui" class="form-label fw-semibold small">Catatan (Opsional)</label>
                    <textarea id="catatanSetujui" class="form-control rounded-3" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitSetujui">Setujui</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Selesai (Developer @ dikerjakan) --}}
<div class="modal fade" id="modalSelesai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow-lg" id="formSelesai">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success">Selesaikan Permintaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="catatanSelesai" class="form-label fw-semibold small">Catatan Penyelesaian <span class="text-danger">*</span></label>
                    <textarea id="catatanSelesai" class="form-control rounded-3" rows="3" required></textarea>
                    <div class="invalid-feedback" id="errCatatanSelesai"></div>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success" id="btnSubmitSelesai">Tandai Selesai</button>
            </div>
        </form>
    </div>
</div>

@can('delete', $permintaan)
{{-- Modal Hapus (Operator @ diajukan) --}}
<div class="modal fade" id="modalHapusTiket" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}" class="modal-content rounded-4 border-0 shadow-lg">
            @csrf
            @method('DELETE')
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Hapus Permintaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Apakah Anda yakin ingin menghapus permintaan <strong>{{ $permintaan->kode_tiket }}</strong>?</p>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection

@push('scripts')
<script src="{{ asset('js/permintaan-detail.js') }}"></script>
<script>
    document.querySelectorAll('.btn-unduh-lampiran').forEach((btn) => {
        btn.addEventListener('click', function (e) {
            if (btn.classList.contains('disabled')) {
                e.preventDefault();
                return;
            }
            btn.classList.add('disabled');
            const savedNodes = Array.from(btn.childNodes).map((n) => n.cloneNode(true));
            btn.textContent = 'Mengunduh...';
            setTimeout(() => {
                btn.classList.remove('disabled');
                btn.replaceChildren(...savedNodes);
            }, 2500);
        });
    });
</script>
@endpush
