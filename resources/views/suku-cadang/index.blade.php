@extends('layouts.app')

@section('judul', 'Suku Cadang')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Suku Cadang</h3>
        <p class="text-secondary small mb-0">Kelola stok sparepart, harga jual, dan kompatibilitas model motor</p>
    </div>
    <a href="{{ route('suku-cadang.create') }}" class="btn btn-amber rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Suku Cadang
    </a>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari kode atau nama part...">
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-secondary px-3"><i class="bi bi-search me-1"></i> Cari</button>
            @if ($q !== '')
                <a href="{{ route('suku-cadang.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Kode</th>
                    <th>Nama Part</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-end">Stok</th>
                    <th class="text-center">Model Cocok</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $p)
                    <tr>
                        <td class="ps-4 font-mono small text-secondary">#{{ $p->id_suku_cadang }}</td>
                        <td><span class="badge bg-warning bg-opacity-15 text-warning border border-warning border-opacity-25 font-mono">{{ $p->kode_part }}</span></td>
                        <td class="fw-semibold">{{ $p->nama_part }}</td>
                        <td class="small text-secondary">{{ $p->kategori->nama_kategori }}</td>
                        <td class="text-end font-mono fw-semibold">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-end font-mono">
                            <span class="badge {{ $p->stok <= 5 ? 'bg-danger' : 'bg-info text-dark' }}">
                                {{ number_format($p->stok, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="text-center font-mono small">{{ $p->model_kompatibel_count }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('suku-cadang.edit', $p) }}" class="btn btn-sm btn-outline-warning">Ubah</a>
                            <form method="POST" action="{{ route('suku-cadang.destroy', $p) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus suku cadang {{ e($p->nama_part) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-5">Tidak ada data suku cadang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection