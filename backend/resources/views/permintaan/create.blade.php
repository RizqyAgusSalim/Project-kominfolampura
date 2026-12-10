@extends('layouts.app')

@section('title', 'Ajukan Permintaan')
@section('page_title', 'Ajukan Permintaan Baru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">Ajukan Permintaan Aplikasi</h1>
    <a href="{{ route('permintaan.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card-sipad p-3 p-md-4" style="max-width: 760px;">
    <form method="POST" action="{{ route('permintaan.store') }}" enctype="multipart/form-data" id="formPermintaan">
        @csrf

        <div class="mb-3">
            <label for="judul" class="form-label fw-semibold">Judul Permintaan <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control @error('judul') is-invalid @enderror"
                   id="judul"
                   name="judul"
                   value="{{ old('judul') }}"
                   minlength="5"
                   maxlength="150"
                   required>
            @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="jenis" class="form-label fw-semibold">Jenis Permintaan <span class="text-danger">*</span></label>
            <select class="form-select @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                <option value="">-- Pilih Jenis --</option>
                @foreach ($jenisList as $j)
                    <option value="{{ $j->value }}" {{ old('jenis') === $j->value ? 'selected' : '' }}>
                        {{ $j->label() }}
                    </option>
                @endforeach
            </select>
            @error('jenis')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Kebutuhan <span class="text-danger">*</span></label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                      id="deskripsi"
                      name="deskripsi"
                      rows="5"
                      minlength="20"
                      required>{{ old('deskripsi') }}</textarea>
            <div class="form-text">Jelaskan tujuan, pengguna utama, dan fitur yang dibutuhkan (minimal 20 karakter).</div>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="target_selesai" class="form-label fw-semibold">Target Selesai <span class="text-danger">*</span></label>
            <input type="date"
                   class="form-control @error('target_selesai') is-invalid @enderror"
                   id="target_selesai"
                   name="target_selesai"
                   value="{{ old('target_selesai') }}"
                   min="{{ now()->toDateString() }}"
                   required>
            @error('target_selesai')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="lampiran" class="form-label fw-semibold">Lampiran Pendukung (Opsional)</label>
            <input type="file"
                   class="form-control @error('lampiran') is-invalid @enderror @error('lampiran.*') is-invalid @enderror"
                   id="lampiran"
                   name="lampiran[]"
                   multiple
                   data-max-files="5"
                   accept="application/pdf,image/jpeg,image/png,.pdf,.jpg,.jpeg,.png">
            <div class="form-text">Format PDF/JPG/PNG, maksimal 2 MB per berkas (maksimal 5 berkas).</div>
            <div id="lampiranClientError" class="invalid-feedback d-none"></div>
            @error('lampiran')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @error('lampiran.*')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <ul id="lampiranPreviewList" class="list-group mt-2"></ul>
        </div>

        <button type="submit" class="btn btn-primary btn-touch px-4" id="btnSubmitForm">
            Ajukan Permintaan
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/lampiran-upload.js') }}"></script>
<script>
    document.getElementById('formPermintaan').addEventListener('submit', function () {
        const btn = document.getElementById('btnSubmitForm');
        btn.disabled = true;
        btn.textContent = 'Mengirim...';
    });
</script>
@endpush
