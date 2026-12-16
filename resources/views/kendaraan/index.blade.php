@extends('layouts.app')

@section('judul', 'Data Kendaraan')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Kendaraan (Motor)</h3>
        <p class="text-secondary small mb-0">Daftar unit motor pelanggan, nomor polisi, nomor rangka, dan odometer terakhir</p>
    </div>
    <a href="{{ route('kendaraan.create') }}" class="btn btn-amber rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kendaraan
    </a>
</div>

{{-- Pencarian --}}
<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-sm-6 col-md-5">
            <input type="text" name="q" value="{{ $q }}" class="form-control"
                   placeholder="Cari plat nomor, no. rangka, atau nama pemilik...">
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-secondary px-3"><i class="bi bi-search me-1"></i> Cari</button>
            @if ($q !== '')
                <a href="{{ route('kendaraan.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Data Kendaraan --}}
<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID</th>
                    <th>No. Polisi</th>
                    <th>Model Motor</th>
                    <th>Pemilik</th>
                    <th class="text-end">KM Terakhir</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $k)
                    <tr>
                        <td class="ps-4 font-mono small text-secondary">#{{ $k->id_kendaraan }}</td>
                        <td><span class="badge bg-warning text-dark font-mono fs-6">{{ $k->no_polisi }}</span></td>
                        <td class="fw-medium">{{ $k->modelKendaraan->merek->nama_merek }} {{ $k->modelKendaraan->nama_model }}</td>
                        <td>
                            {{ $k->pelanggan->nama_pelanggan }}
                            <span class="badge bg-secondary bg-opacity-25 text-body-secondary font-mono ms-1">ID {{ $k->id_pelanggan }}</span>
                        </td>
                        <td class="text-end font-mono fw-semibold text-info">{{ number_format($k->km_terakhir, 0, ',', '.') }} km</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('kendaraan.edit', $k) }}" class="btn btn-sm btn-outline-warning me-1">
                                <i class="bi bi-pencil-square"></i> Ubah
                            </a>
                            <form method="POST" action="{{ route('kendaraan.destroy', $k) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus kendaraan {{ e($k->no_polisi) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-5">
                            <i class="bi bi-bicycle fs-2 d-block mb-2"></i>
                            Tidak ada data kendaraan ditemukan.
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