@extends('layouts.app')

@section('judul', 'Mekanik')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Mekanik</h3>
        <p class="text-secondary small mb-0">Kelola daftar mekanik, persentase komisi jasa, dan status aktif bertugas</p>
    </div>
    <a href="{{ route('mekanik.create') }}" class="btn btn-amber rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mekanik
    </a>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari kode atau nama mekanik...">
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-secondary px-3"><i class="bi bi-search me-1"></i> Cari</button>
            @if ($q !== '')
                <a href="{{ route('mekanik.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Nama Mekanik</th>
                    <th class="text-end">Komisi (%)</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Jumlah WO</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $m)
                    <tr>
                        <td class="ps-4 font-mono small text-secondary">#{{ $m->id_mekanik }}</td>
                        <td><span class="badge bg-warning bg-opacity-15 text-warning border border-warning border-opacity-25 font-mono">{{ $m->kode_mekanik }}</span></td>
                        <td class="fw-semibold">{{ $m->nama_mekanik }}</td>
                        <td class="text-end font-mono text-success fw-semibold">{{ number_format($m->persentase_komisi, 2, ',', '.') }}%</td>
                        <td class="text-center">
                            @if ($m->status_aktif)
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center font-mono">{{ number_format($m->work_order_count) }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('mekanik.edit', $m) }}" class="btn btn-sm btn-outline-warning">Ubah</a>
                            <form method="POST" action="{{ route('mekanik.destroy', $m) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus mekanik {{ e($m->nama_mekanik) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-5">Tidak ada data mekanik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $data->links() }}
</div>
@endsection