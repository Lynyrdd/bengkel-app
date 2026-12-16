@extends('layouts.app')

@section('judul', 'Laporan Data Pelanggan (Masked)')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Laporan Pelanggan (Privasi Nomor HP)</h3>
        <p class="text-secondary small mb-0">Sumber: <code>v_pelanggan_masked</code> (Koneksi User Laporan)</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan.komisi') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">Komisi Mekanik</a>
        <a href="{{ route('laporan.top-part') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">Top Suku Cadang</a>
    </div>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-sm-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama pelanggan...">
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-amber px-4">Filter</button>
            @if($q !== '')
                <a href="{{ route('laporan.pelanggan') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Nama Pelanggan</th>
                    <th>No. HP (Disamarkan)</th>
                    <th class="pe-4">Alamat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $row)
                    <tr>
                        <td class="ps-4 font-mono small text-secondary">#{{ $row->id_pelanggan }}</td>
                        <td class="fw-semibold">{{ $row->nama_pelanggan }}</td>
                        <td class="font-mono text-warning">{{ $row->no_hp_disamarkan }}</td>
                        <td class="pe-4 small text-secondary">{{ $row->alamat ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-5">Tidak ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $data->links() }}</div>
@endsection