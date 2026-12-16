@extends('layouts.app')

@section('judul', 'Data Pelanggan')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Pelanggan</h3>
        <p class="text-secondary small mb-0">Kelola profil pemilik kendaraan, kontak WhatsApp, dan jumlah unit motor terdaftar</p>
    </div>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-amber rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
    </a>
</div>

{{-- Pencarian --}}
<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama atau no. HP...">
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-secondary px-3"><i class="bi bi-search me-1"></i> Cari</button>
            @if ($q !== '')
                <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Data Pelanggan --}}
<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Nama Pelanggan</th>
                    <th>No. HP / WA</th>
                    <th>Alamat</th>
                    <th class="text-center">Unit Motor</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $p)
                    <tr>
                        <td class="ps-4 font-mono small text-secondary">#{{ $p->id_pelanggan }}</td>
                        <td class="fw-semibold">{{ $p->nama_pelanggan }}</td>
                        <td class="font-mono text-info">{{ $p->no_hp }}</td>
                        <td class="small text-secondary">{{ $p->alamat ?: '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-warning bg-opacity-15 text-warning border border-warning border-opacity-25 font-mono">
                                {{ $p->kendaraan_count }} Unit
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-sm btn-outline-warning me-1">
                                <i class="bi bi-pencil-square"></i> Ubah
                            </a>
                            <form method="POST" action="{{ route('pelanggan.destroy', $p) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus pelanggan {{ e($p->nama_pelanggan) }}?')">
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
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            Tidak ada data pelanggan ditemukan.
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