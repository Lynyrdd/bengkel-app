@extends('layouts.app')

@section('judul', $kendaraan->exists ? 'Ubah Kendaraan' : 'Tambah Kendaraan')

@section('isi')
@php
    $daftarPelanggan = \App\Models\Pelanggan::orderBy('nama_pelanggan')->get();
@endphp

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-1">{{ $kendaraan->exists ? 'Ubah Data Kendaraan' : 'Tambah Kendaraan Baru' }}</h3>
                <p class="text-secondary small mb-0">Lengkapi identitas motor dan pemilik kendaraan</p>
            </div>
            <a href="{{ route('kendaraan.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                &larr; Kembali
            </a>
        </div>

        <div class="card p-4">
            <form method="POST"
                  action="{{ $kendaraan->exists ? route('kendaraan.update', $kendaraan) : route('kendaraan.store') }}">
                @csrf
                @if ($kendaraan->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Pilih Pemilik (Bantu Isi ID Pelanggan)</label>
                    <select id="pilihPelanggan" class="form-select">
                        <option value="">-- Pilih Nama / No. HP Pelanggan --</option>
                        @foreach($daftarPelanggan as $p)
                            <option value="{{ $p->id_pelanggan }}"
                                {{ (string) old('id_pelanggan', $kendaraan->id_pelanggan) === (string) $p->id_pelanggan ? 'selected' : '' }}>
                                [ID {{ $p->id_pelanggan }}] {{ $p->nama_pelanggan }} ({{ $p->no_hp }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="id_pelanggan" class="form-label fw-semibold small">ID Pelanggan</label>
                    <input type="number" min="1" id="id_pelanggan" name="id_pelanggan" class="form-control font-mono"
                           value="{{ old('id_pelanggan', $kendaraan->id_pelanggan) }}" required>
                    <div class="form-text">
                        @if ($kendaraan->exists && $kendaraan->pelanggan)
                            Pemilik saat ini: <strong>{{ $kendaraan->pelanggan->nama_pelanggan }}</strong>.
                        @else
                            Otomatis terisi saat memilih nama pemilik di atas.
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label for="id_model" class="form-label fw-semibold small">Model Kendaraan</label>
                    <select id="id_model" name="id_model" class="form-select" required>
                        <option value="">-- Pilih Merek & Model Motor --</option>
                        @foreach ($daftarModel as $m)
                            <option value="{{ $m->id_model }}"
                                {{ (string) old('id_model', $kendaraan->id_model) === (string) $m->id_model ? 'selected' : '' }}>
                                {{ $m->merek->nama_merek }} {{ $m->nama_model }} @if($m->tahun_produksi)({{ $m->tahun_produksi }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-5">
                        <label for="no_polisi" class="form-label fw-semibold small">No. Polisi</label>
                        <input type="text" id="no_polisi" name="no_polisi" class="form-control font-mono text-uppercase" maxlength="15"
                               placeholder="BM 2001 MT" value="{{ old('no_polisi', $kendaraan->no_polisi) }}" required>
                    </div>
                    <div class="col-sm-7">
                        <label for="no_rangka" class="form-label fw-semibold small">No. Rangka</label>
                        <input type="text" id="no_rangka" name="no_rangka" class="form-control font-mono text-uppercase" maxlength="50"
                               placeholder="MH1JFZ110PK..." value="{{ old('no_rangka', $kendaraan->no_rangka) }}" required>
                    </div>
                </div>

                @if ($kendaraan->exists)
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">KM Terakhir</label>
                        <input type="text" class="form-control font-mono" value="{{ number_format($kendaraan->km_terakhir, 0, ',', '.') }} km" disabled>
                        <div class="form-text">Diperbarui otomatis oleh trigger database saat Work Order selesai.</div>
                    </div>
                @endif

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-amber px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Data
                    </button>
                    <a href="{{ route('kendaraan.index') }}" class="btn btn-outline-secondary px-3">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const pilihPelanggan = document.getElementById('pilihPelanggan');
    const inputIdPelanggan = document.getElementById('id_pelanggan');

    if (pilihPelanggan) {
        pilihPelanggan.addEventListener('change', function () {
            if (this.value) {
                inputIdPelanggan.value = this.value;
            }
        });
    }
</script>
@endsection