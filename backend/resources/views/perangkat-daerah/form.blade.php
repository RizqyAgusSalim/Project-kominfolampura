@extends('layouts.app')

@section('title', $instansi->exists ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah')
@section('page_title', $instansi->exists ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">{{ $instansi->exists ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah' }}</h1>
    <a href="{{ route('perangkat-daerah.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card-sipad p-3 p-md-4" style="max-width: 600px;">
    <form method="POST" action="{{ $instansi->exists ? route('perangkat-daerah.update', $instansi) : route('perangkat-daerah.store') }}">
        @csrf
        @if ($instansi->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="kode" class="form-label fw-semibold">Kode Instansi <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode', $instansi->kode) }}" required>
            @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label fw-semibold">Nama Perangkat Daerah <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $instansi->nama) }}" required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label for="jenis" class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
            <select class="form-select @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                @foreach ($jenisList as $j)
                    <option value="{{ $j->value }}" {{ old('jenis', $instansi->jenis?->value) === $j->value ? 'selected' : '' }}>
                        {{ $j->label() }}
                    </option>
                @endforeach
            </select>
            @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-touch px-4">Simpan</button>
    </form>
</div>
@endsection
