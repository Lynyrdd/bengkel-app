@extends('layouts.app')

@section('judul', $mekanik->exists ? 'Ubah Mekanik' : 'Tambah Mekanik')

@section('isi')
<div class="mb-4">
    <h3 class="fw-bold mb-1">{{ $mekanik->exists ? 'Ubah Mekanik' : 'Tambah Mekanik' }}</h3>
    <p class="text-secondary small mb-0">Atur identitas mekanik, persentase komisi, dan status ketersediaan</p>
</div>

<form method="POST"
      action="{{ $mekanik->exists ? route('mekanik.update', $mekanik) : route('mekanik.store') }}"
      class="card p-4" style="max-width: 560px">
    @csrf
    @if ($mekanik->exists)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label fw-semibold small">Kode Mekanik</label>
        <input type="text" name="kode_mekanik" class="form-control font-mono" maxlength="10"
               value="{{ old('kode_mekanik', $mekanik->kode_mekanik) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold small">Nama Mekanik</label>
        <input type="text" name="nama_mekanik" class="form-control"
               value="{{ old('nama_mekanik', $mekanik->nama_mekanik) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold small">Persentase Komisi (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="persentase_komisi" class="form-control font-mono"
               value="{{ old('persentase_komisi', $mekanik->persentase_komisi) }}" required>
    </div>

    <div class="form-check form-switch mb-4">
        <input class="form-check-input" type="checkbox" role="switch" name="status_aktif" value="1" id="aktif"
               {{ old('status_aktif', $mekanik->status_aktif) ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="aktif">Status Aktif Bertugas</label>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-amber rounded-pill px-4">Simpan</button>
        <a href="{{ route('mekanik.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
    </div>
</form>
@endsection