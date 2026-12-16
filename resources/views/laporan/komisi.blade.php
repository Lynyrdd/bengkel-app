@extends('layouts.app')

@section('judul', 'Laporan Komisi Mekanik')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Laporan Komisi & Peringkat Mekanik</h3>
        <p class="text-secondary small mb-0">Sumber: <code>v_laporan_komisi_mekanik</code> (Koneksi User Laporan)</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan.top-part') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">Top Suku Cadang</a>
        <a href="{{ route('laporan.pelanggan') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">Pelanggan (Masked)</a>
    </div>
</div>

<div class="card p-3 mb-4">
    <div class="row g-3 align-items-center justify-content-between">
        <div class="col-lg-8">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-sm-4">
                    <select name="bulan" class="form-select">
                        <option value="">-- Semua Bulan --</option>
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected((string)$bulan === (string)$m)>Bulan {{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-sm-4">
                    <input type="number" name="tahun" value="{{ $tahun }}" class="form-control font-mono" placeholder="Tahun (cth: 2026)">
                </div>
                <div class="col-auto d-flex gap-2">
                    <button class="btn btn-amber px-4">Filter</button>
                    @if($bulan || $tahun)
                        <a href="{{ route('laporan.komisi') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="col-lg-4 text-lg-end border-top border-lg-top-0 pt-2 pt-lg-0">
            <div class="small text-secondary">Total Komisi (Sesuai Filter)</div>
            <div class="fs-4 fw-bold font-mono text-success">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Peringkat</th>
                    <th>Nama Mekanik</th>
                    <th>Periode</th>
                    <th class="text-end pe-4">Total Komisi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $row)
                    <tr>
                        <td class="ps-4"><span class="badge bg-warning text-dark font-mono">#{{ $row->peringkat }}</span></td>
                        <td class="fw-semibold">{{ $row->nama_mekanik }}</td>
                        <td class="font-mono small">{{ str_pad($row->bulan, 2, '0', STR_PAD_LEFT) }}/{{ $row->tahun }}</td>
                        <td class="text-end pe-4 font-mono fw-bold text-success">Rp {{ number_format($row->total_komisi, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada data komisi selesai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $data->links() }}</div>
@endsection