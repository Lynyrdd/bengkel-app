@extends('layouts.app')

@section('judul', $part->exists ? 'Ubah Suku Cadang' : 'Tambah Suku Cadang')

@section('isi')
<div class="mb-4">
    <h3 class="fw-bold mb-1">{{ $part->exists ? 'Ubah Suku Cadang' : 'Tambah Suku Cadang' }}</h3>
    <p class="text-secondary small mb-0">Lengkapi spesifikasi part dan tentukan model kendaraan yang kompatibel</p>
</div>

<form method="POST"
      action="{{ $part->exists ? route('suku-cadang.update', $part) : route('suku-cadang.store') }}"
      class="card p-4" style="max-width: 640px">
    @csrf
    @if ($part->exists)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label fw-semibold small">Kategori</label>
        <select name="id_kategori" class="form-select" required>
            <option value="">-- pilih kategori --</option>
            @foreach ($daftarKategori as $id => $jalur)
                <option value="{{ $id }}" {{ (string) old('id_kategori', $part->id_kategori) === (string) $id ? 'selected' : '' }}>
                    {{ $jalur }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold small">Kode Part</label>
        <input type="text" name="kode_part" class="form-control font-mono" maxlength="30"
               value="{{ old('kode_part', $part->kode_part) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold small">Nama Part</label>
        <input type="text" name="nama_part" class="form-control"
               value="{{ old('nama_part', $part->nama_part) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold small">Harga Jual (Rp)</label>
        <input type="number" step="0.01" min="0" name="harga_jual" class="form-control font-mono"
               value="{{ old('harga_jual', $part->harga_jual) }}" required>
    </div>

    @if ($part->exists)
        <div class="mb-3">
            <label class="form-label fw-semibold small">Stok Saat Ini</label>
            <input type="text" class="form-control font-mono" value="{{ number_format($part->stok, 0, ',', '.') }}" disabled>
            <div class="form-text text-secondary">Stok hanya berubah otomatis lewat trigger database saat pemasangan part pada Work Order.</div>
        </div>
    @else
        <div class="mb-3">
            <label class="form-label fw-semibold small">Stok Awal</label>
            <input type="number" min="0" name="stok" class="form-control font-mono" value="{{ old('stok', 0) }}" required>
        </div>
    @endif

    <div class="mb-4">
        <label class="form-label fw-semibold small">Model Kendaraan yang Kompatibel</label>
        <div class="border border-secondary border-opacity-25 rounded-3 p-3" style="max-height: 220px; overflow-y: auto">
            @php $dipilih = collect(old('model_ids', $modelTerpilih))->map(fn ($v) => (int) $v)->all(); @endphp
            @foreach ($daftarModel as $m)
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="model_ids[]" value="{{ $m->id_model }}"
                           id="m{{ $m->id_model }}" {{ in_array($m->id_model, $dipilih, true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="m{{ $m->id_model }}">
                        {{ $m->merek->nama_merek }} {{ $m->nama_model }} @if($m->tahun_produksi)<span class="text-secondary small">({{ $m->tahun_produksi }})</span>@endif
                    </label>
                </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-amber rounded-pill px-4">Simpan</button>
        <a href="{{ route('suku-cadang.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
    </div>
</form>
@endsection