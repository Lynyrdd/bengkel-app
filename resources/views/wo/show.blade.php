@extends('layouts.app')

@section('judul', 'Detail Work Order #' . $wo->id_wo)

@section('isi')
@php
    $subtotalJasa = $detailJasa->sum('harga_jasa_saat_itu');
    $subtotalPart = $detailPart->sum(fn($p) => $p->qty * $p->harga_jual_saat_itu);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h3 class="fw-bold mb-0">Work Order #{{ $wo->id_wo }}</h3>
            <span class="badge bg-warning text-dark font-mono">Antrean #{{ $wo->nomor_antrean }}</span>
            <span class="badge {{ $wo->status_wo === 'SELESAI' ? 'bg-success' : ($wo->status_wo === 'DIKERJAKAN' ? 'bg-info text-dark' : 'bg-secondary') }}">
                {{ $wo->status_wo }}
            </span>
        </div>
        <p class="text-secondary small mb-0 mt-1">
            Motor: <strong class="font-mono text-warning">{{ $wo->kendaraan->no_polisi }}</strong> ({{ $wo->kendaraan->modelKendaraan->merek->nama_merek }} {{ $wo->kendaraan->modelKendaraan->nama_model }}) &bull;
            KM Masuk: <strong class="font-mono">{{ number_format($wo->km_masuk) }} km</strong> &bull;
            Mekanik: <strong>{{ $wo->mekanik->nama_mekanik ?? 'Belum Diambil' }}</strong>
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('wo.index') }}" class="btn btn-outline-secondary rounded-pill px-3">&larr; Kembali</a>
        @if($wo->status_wo === 'DIKERJAKAN')
            <form method="POST" action="{{ route('wo.selesai', $wo->id_wo) }}" onsubmit="return confirm('Selesaikan Work Order ini? Sistem akan mencatat log, memperbarui KM motor, dan membuat pengingat servis.')">
                @csrf
                <button class="btn btn-success rounded-pill px-4 fw-bold">
                    <i class="bi bi-check2-circle me-1"></i> Selesaikan WO
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Jasa Servis --}}
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-tools text-warning me-2"></i>Rincian Jasa Servis</h5>

            @if($wo->status_wo === 'DIKERJAKAN')
                <form method="POST" action="{{ route('wo.jasa', $wo->id_wo) }}" class="row g-2 mb-4">
                    @csrf
                    <div class="col">
                        <select name="id_jasa" class="form-select" required>
                            <option value="">-- Pilih Jasa Servis --</option>
                            @foreach($daftarJasa as $j)
                                <option value="{{ $j->id_jasa }}">{{ $j->kode_jasa }} - {{ $j->nama_jasa }} (Rp {{ number_format($j->harga_jasa, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-amber px-3">Tambah Jasa</button>
                    </div>
                </form>
            @endif

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Jasa</th>
                            <th class="text-end">Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detailJasa as $dj)
                            <tr>
                                <td class="font-mono small text-warning">{{ $dj->kode_jasa }}</td>
                                <td>{{ $dj->nama_jasa }}</td>
                                <td class="text-end font-mono">Rp {{ number_format($dj->harga_jasa_saat_itu, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada jasa servis ditambahkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Suku Cadang --}}
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-box-seam text-info me-2"></i>Penggunaan Suku Cadang</h5>

            @if($wo->status_wo === 'DIKERJAKAN')
                <form method="POST" action="{{ route('wo.part', $wo->id_wo) }}" class="row g-2 mb-4">
                    @csrf
                    <div class="col-7">
                        <select name="id_suku_cadang" class="form-select" required>
                            <option value="">-- Pilih Suku Cadang --</option>
                            @foreach($daftarPart as $p)
                                <option value="{{ $p->id_suku_cadang }}">{{ $p->kode_part }} - {{ $p->nama_part }} (Stok: {{ $p->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-2">
                        <input type="number" name="qty" value="1" min="1" class="form-control font-mono" required>
                    </div>
                    <div class="col-3">
                        <button class="btn btn-amber w-100">Pasang</button>
                    </div>
                </form>
            @endif

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Part</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detailPart as $dp)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $dp->nama_part }}</div>
                                    <div class="font-mono small text-secondary">{{ $dp->kode_part }}</div>
                                </td>
                                <td class="text-center font-mono">{{ $dp->qty }}</td>
                                <td class="text-end font-mono">Rp {{ number_format($dp->harga_jual_saat_itu, 0, ',', '.') }}</td>
                                <td class="text-end font-mono fw-semibold">Rp {{ number_format($dp->qty * $dp->harga_jual_saat_itu, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada suku cadang dipasang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Ringkasan Rincian Total Tagihan --}}
<div class="card p-4 mt-4">
    <div class="row g-3 align-items-center">
        <div class="col-md-4">
            <div class="small text-secondary">Subtotal Jasa Servis ({{ $detailJasa->count() }} item)</div>
            <div class="fs-5 fw-bold font-mono">Rp {{ number_format($subtotalJasa, 0, ',', '.') }}</div>
        </div>
        <div class="col-md-4">
            <div class="small text-secondary">Subtotal Suku Cadang ({{ $detailPart->sum('qty') }} pcs)</div>
            <div class="fs-5 fw-bold font-mono text-info">Rp {{ number_format($subtotalPart, 0, ',', '.') }}</div>
        </div>
        <div class="col-md-4 text-md-end border-top border-md-top-0 pt-3 pt-md-0">
            <div class="small text-secondary fw-semibold">Total Tagihan Work Order</div>
            <div class="fs-3 fw-bold font-mono text-warning">Rp {{ number_format($wo->total_biaya, 0, ',', '.') }}</div>
        </div>
    </div>
</div>
@endsection