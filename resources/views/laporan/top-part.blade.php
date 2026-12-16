@extends('layouts.app')

@section('judul', 'Laporan Top 3 Suku Cadang')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Top 3 Suku Cadang Terlaris per Model</h3>
        <p class="text-secondary small mb-0">Sumber: <code>v_top3_part_per_model</code> (Koneksi User Laporan)</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan.komisi') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">Komisi Mekanik</a>
        <a href="{{ route('laporan.pelanggan') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">Pelanggan (Masked)</a>
    </div>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-sm-4">
            <input type="text" name="model" value="{{ $model }}" class="form-control" placeholder="Cari model motor (cth: Vario, NMAX)...">
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-amber px-4">Filter</button>
            @if($model !== '')
                <a href="{{ route('laporan.top-part') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Ranking</th>
                    <th>Model Kendaraan</th>
                    <th>Nama Suku Cadang</th>
                    <th class="text-end pe-4">Total Terjual</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $row)
                    <tr>
                        <td class="ps-4"><span class="badge bg-info text-dark font-mono">#{{ $row->ranking }}</span></td>
                        <td class="fw-semibold text-warning">{{ $row->nama_model }}</td>
                        <td>{{ $row->nama_part }}</td>
                        <td class="text-end pe-4 font-mono fw-bold">{{ number_format($row->total_terjual) }} pcs</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada data penjualan suku cadang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $data->links() }}</div>
@endsection