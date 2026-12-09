@extends('layouts.app')

@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('page_title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">{{ $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1>
    <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card-sipad p-3 p-md-4" style="max-width: 640px;">
    <form method="POST" action="{{ $user->exists ? route('pengguna.update', $user) : route('pengguna.store') }}">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $user->username) }}" required>
            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">
                Kata Sandi {{ $user->exists ? '(Kosongkan jika tidak diubah)' : '' }}
                @if (!$user->exists) <span class="text-danger">*</span> @endif
            </label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" {{ $user->exists ? '' : 'required' }}>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="role" class="form-label fw-semibold">Peran <span class="text-danger">*</span></label>
            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                @foreach ($roles as $r)
                    <option value="{{ $r->value }}" {{ old('role', $user->role?->value) === $r->value ? 'selected' : '' }}>
                        {{ $r->label() }}
                    </option>
                @endforeach
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="perangkat_daerah_id" class="form-label fw-semibold">Perangkat Daerah</label>
            <select class="form-select @error('perangkat_daerah_id') is-invalid @enderror" id="perangkat_daerah_id" name="perangkat_daerah_id">
                <option value="">-- Tidak Ada / Lintas Instansi --</option>
                @foreach ($instansiList as $inst)
                    <option value="{{ $inst->id }}" {{ (string) old('perangkat_daerah_id', $user->perangkat_daerah_id) === (string) $inst->id ? 'selected' : '' }}>
                        {{ $inst->nama }} ({{ $inst->kode }})
                    </option>
                @endforeach
            </select>
            @error('perangkat_daerah_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Akun Aktif</label>
        </div>

        <button type="submit" class="btn btn-primary btn-touch px-4">Simpan</button>
    </form>
</div>
@endsection
