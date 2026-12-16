@extends('layouts.app')

@section('judul', 'Riwayat Aktivitas Work Order')

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Log Aktivitas Work Order</h3>
        <p class="text-secondary small mb-0">Catatan audit perubahan status otomatis dari trigger <code>trg_after_update_wo</code> pada tabel berpartisi <code>log_aktivitas_wo</code></p>
    </div>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center">
        <div class="col-sm-4">
            <select name="status" class="form-select">
                <option value="">-- Semua Status Baru --</option>
                @foreach (['ANTRIAN', 'DIKERJAKAN', 'SELESAI', 'BATAL'] as $st)
                    <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-amber px-4">Filter</button>
            @if($status !== '')
                <a href="{{ route('log.aktivitas') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID Log</th>
                    <th>Waktu</th>
                    <th>ID WO</th>
                    <th>Status Lama</th>
                    <th>Status Baru</th>
                    <th class="pe-4">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $log)
                    <tr>
                        <td class="ps-4 font-mono small text-secondary">#{{ $log->id_log }}</td>
                        <td class="font-mono small">{{ $log->waktu_log }}</td>
                        <td class="font-mono fw-bold text-info">WO-{{ $log->id_wo }}</td>
                        <td><span class="badge bg-secondary">{{ $log->status_lama ?? '-' }}</span></td>
                        <td><span class="badge bg-warning text-dark">{{ $log->status_baru }}</span></td>
                        <td class="pe-4 small">{{ $log->keterangan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-5">Belum ada log perubahan status Work Order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $data->links() }}</div>
@endsection