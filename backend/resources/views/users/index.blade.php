@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Daftar Pengguna</h1>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary btn-touch">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
    </a>
</div>

<div class="card-sipad p-3">
    <div class="table-responsive">
        <table id="tabelPengguna" class="table table-hover align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Peran</th>
                    <th>Perangkat Daerah</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td><code>{{ $u->username }}</code></td>
                        <td class="small">{{ $u->role->label() }}</td>
                        <td class="small">{{ $u->perangkatDaerah?->nama ?? '-' }}</td>
                        <td>
                            @if ($u->is_active)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pengguna.edit', $u) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @if ((int) $u->id !== (int) auth()->id())
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger btn-hapus-user"
                                        data-url="{{ route('pengguna.destroy', $u) }}"
                                        data-nama="{{ $u->name }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapusUser">
                                    Hapus
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalHapusUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapusUser" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Hapus Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus pengguna <strong id="namaUserHapus"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabelPengguna').DataTable({
            responsive: true,
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: { next: 'Berikutnya', previous: 'Sebelumnya' }
            }
        });
    });

    document.querySelectorAll('.btn-hapus-user').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('formHapusUser').action = btn.dataset.url;
            document.getElementById('namaUserHapus').textContent = btn.dataset.nama;
        });
    });
</script>
@endpush
