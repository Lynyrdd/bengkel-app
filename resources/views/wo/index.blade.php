@extends('layouts.app')

@section('judul', 'Work Order')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Work Order Servis Motor</h3>
        <p class="text-secondary mb-0 small">Kelola antrean masuk, pengambilan unit oleh mekanik, dan status pengerjaan</p>
    </div>
    @if(!auth()->user()->isMekanik())
        <a href="{{ route('wo.create') }}" class="btn btn-amber rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Daftar WO Baru
        </a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-secondary mb-1"><i class="bi bi-hourglass-split text-warning me-1"></i> Menunggu Antrean</div>
            <div class="fs-4 fw-bold font-mono text-warning">{{ number_format($ringkasan['antrian']) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-secondary mb-1"><i class="bi bi-wrench-adjustable text-info me-1"></i> Sedang Dikerjakan</div>
            <div class="fs-4 fw-bold font-mono text-info">{{ number_format($ringkasan['dikerjakan']) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-secondary mb-1"><i class="bi bi-check-circle-fill text-success me-1"></i> WO Selesai</div>
            <div class="fs-4 fw-bold font-mono text-success">{{ number_format($ringkasan['selesai']) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="small text-secondary mb-1"><i class="bi bi-cash-stack text-warning me-1"></i> Total Pendapatan Selesai</div>
            <div class="fs-5 fw-bold font-mono">Rp {{ number_format($ringkasan['omzet'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card p-4 mb-4">
    <form method="POST" action="{{ route('wo.ambil') }}">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold small mb-1">
                    <i class="bi bi-person-workspace text-warning me-1"></i> Mekanik Mengambil WO Berikutnya dari Antrean
                </label>
                @if(auth()->user()->isMekanik() && auth()->user()->mekanik)
                    <input type="hidden" name="id_mekanik" value="{{ auth()->user()->mekanik->id_mekanik }}">
                    <input type="text" class="form-control font-mono" value="{{ auth()->user()->mekanik->kode_mekanik }} - {{ auth()->user()->mekanik->nama_mekanik }}" readonly>
                @else
                    <select name="id_mekanik" class="form-select" required>
                        <option value="">-- Pilih Mekanik Bertugas --</option>
                        @foreach ($mekanikAktif as $m)
                            <option value="{{ $m->id_mekanik }}">{{ $m->kode_mekanik }} - {{ $m->nama_mekanik }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="col-auto">
                <button class="btn btn-success px-4 fw-semibold">
                    <i class="bi bi-play-fill me-1"></i> Ambil WO Berikutnya
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-sm-4 col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="aktif"      {{ $status === 'aktif' ? 'selected' : '' }}>Aktif (Antrian + Dikerjakan)</option>
                <option value="ANTRIAN"    {{ $status === 'ANTRIAN' ? 'selected' : '' }}>Antrian</option>
                <option value="DIKERJAKAN" {{ $status === 'DIKERJAKAN' ? 'selected' : '' }}>Dikerjakan</option>
                <option value="SELESAI"    {{ $status === 'SELESAI' ? 'selected' : '' }}>Selesai</option>
                <option value="BATAL"      {{ $status === 'BATAL' ? 'selected' : '' }}>Batal</option>
                <option value="semua"      {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
            </select>
        </div>
        <div class="col-sm-5 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control font-mono" placeholder="Cari plat motor (cth: BM 2001 MT)...">
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-secondary px-3"><i class="bi bi-search me-1"></i> Cari</button>
            @if ($q !== '')
                <a href="{{ route('wo.index', ['status' => $status]) }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Antrean</th>
                    <th>ID WO</th>
                    <th>Plat Motor</th>
                    <th>Model Motor</th>
                    <th>Pemilik</th>
                    <th>Mekanik</th>
                    <th>Status</th>
                    <th class="text-end">Total Biaya</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $w)
                    @php
                        $warna = match ($w->status_wo) {
                            'ANTRIAN' => 'warning',
                            'DIKERJAKAN' => 'info',
                            'SELESAI' => 'success',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td class="ps-4"><span class="badge bg-warning text-dark font-mono">#{{ $w->nomor_antrean }}</span></td>
                        <td class="font-mono small text-secondary">#{{ $w->id_wo }}</td>
                        <td class="font-mono fw-bold">{{ $w->kendaraan->no_polisi }}</td>
                        <td>{{ $w->kendaraan->modelKendaraan->merek->nama_merek }} {{ $w->kendaraan->modelKendaraan->nama_model }}</td>
                        <td>{{ $w->kendaraan->pelanggan->nama_pelanggan }}</td>
                        <td>{{ $w->mekanik->nama_mekanik ?? '-' }}</td>
                        <td><span class="badge text-bg-{{ $warna }}">{{ $w->status_wo }}</span></td>
                        <td class="text-end font-mono fw-semibold">Rp {{ number_format($w->total_biaya, 0, ',', '.') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('wo.show', $w->id_wo) }}" class="btn btn-sm {{ $w->status_wo === 'DIKERJAKAN' ? 'btn-amber' : 'btn-outline-warning' }}">
                                {{ $w->status_wo === 'DIKERJAKAN' ? 'Kerjakan' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-secondary py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada data Work Order untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection