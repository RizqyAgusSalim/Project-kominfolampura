@extends('layouts.app')

@section('title', 'Perangkat Daerah')
@section('page_title', 'Perangkat Daerah')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Daftar Perangkat Daerah</h1>
    <a href="{{ route('perangkat-daerah.create') }}" class="btn btn-primary btn-touch">
        <i class="bi bi-plus-lg me-1"></i> Tambah Instansi
    </a>
</div>

<div class="card-sipad p-3">
    <div class="table-responsive">
        <table id="tabelInstansi" class="table table-hover align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Perangkat Daerah</th>
                    <th>Jenis</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td><code>{{ $item->kode }}</code></td>
                        <td class="fw-semibold">{{ $item->nama }}</td>
                        <td class="small">{{ $item->jenis->label() }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('perangkat-daerah.edit', $item) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <button type="button"
                                    class="btn btn-sm btn-outline-danger btn-hapus-instansi"
                                    data-url="{{ route('perangkat-daerah.destroy', $item) }}"
                                    data-nama="{{ $item->nama }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapusInstansi">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalHapusInstansi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapusInstansi" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Hapus Perangkat Daerah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus <strong id="namaInstansiHapus"></strong>?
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
        $('#tabelInstansi').DataTable({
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

    document.querySelectorAll('.btn-hapus-instansi').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('formHapusInstansi').action = btn.dataset.url;
            document.getElementById('namaInstansiHapus').textContent = btn.dataset.nama;
        });
    });
</script>
@endpush
