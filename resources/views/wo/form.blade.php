@extends('layouts.app')

@section('judul', 'Daftar Work Order Baru')

@section('isi')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-1">Daftar Work Order Baru</h3>
                <p class="text-secondary small mb-0">Masukkan motor ke antrean servis bengkel</p>
            </div>
            <a href="{{ route('wo.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                &larr; Kembali
            </a>
        </div>

        <div class="card p-4">
            <form method="POST" action="{{ route('wo.store') }}">
                @csrf

                @if(isset($kendaraan) && $kendaraan->isNotEmpty())
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih Motor Terdaftar (Bantu Isi Otomatis)</label>
                        <select id="pilihMotor" class="form-select">
                            <option value="">-- Pilih Plat Nomor / Pemilik --</option>
                            @foreach($kendaraan as $k)
                                <option value="{{ $k->id_kendaraan }}" data-km="{{ $k->km_terakhir }}">
                                    {{ $k->no_polisi }} — {{ $k->modelKendaraan->merek->nama_merek }} {{ $k->modelKendaraan->nama_model }} ({{ $k->pelanggan->nama_pelanggan }} | KM Terakhir: {{ number_format($k->km_terakhir) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="mb-3">
                    <label for="id_kendaraan" class="form-label fw-semibold small">ID Kendaraan</label>
                    <input type="number" id="id_kendaraan" name="id_kendaraan" value="{{ old('id_kendaraan') }}" class="form-control font-mono" placeholder="Masukkan ID kendaraan" required>
                </div>

                <div class="mb-4">
                    <label for="km_masuk" class="form-label fw-semibold small">Odometer / KM Masuk Saat Ini</label>
                    <input type="number" id="km_masuk" name="km_masuk" value="{{ old('km_masuk') }}" class="form-control font-mono" placeholder="Contoh: 12500" min="0" required>
                    <div class="form-text" id="infoKm">Trigger database otomatis menolak jika KM masuk lebih kecil dari KM terakhir.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-amber px-4">
                        <i class="bi bi-check-lg me-1"></i> Daftarkan ke Antrean
                    </button>
                    <a href="{{ route('wo.index') }}" class="btn btn-outline-secondary px-3">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const pilihMotor = document.getElementById('pilihMotor');
    const inputId = document.getElementById('id_kendaraan');
    const inputKm = document.getElementById('km_masuk');
    const infoKm = document.getElementById('infoKm');

    if (pilihMotor) {
        pilihMotor.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt.value) {
                inputId.value = opt.value;
                const kmTerakhir = opt.getAttribute('data-km');
                inputKm.min = kmTerakhir;
                infoKm.innerHTML = `KM terakhir tercatat: <strong class="text-warning">${Number(kmTerakhir).toLocaleString('id-ID')} km</strong>. Masukkan angka &ge; KM terakhir.`;
            }
        });
    }
</script>
@endsection