@extends('layouts.app')

@section('judul', 'Top 3 Suku Cadang Terlaris per Model')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6">
        <form method="GET" action="{{ route('laporan.top-part') }}" class="flex flex-wrap items-center gap-3">
            <select name="nama_model" aria-label="Filter model motor" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                <option value="">Semua Model Kendaraan</option>
                @foreach($daftarModel as $m)
                    <option value="{{ $m }}" {{ $namaModel === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Filter</button>
        </form>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Model Kendaraan</th>
                        <th class="px-4 py-3 font-medium">Peringkat</th>
                        <th class="px-4 py-3 font-medium">Nama Suku Cadang</th>
                        <th class="px-4 py-3 font-medium text-right">Total Terjual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($topPart as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $row->nama_model }}</td>
                            <td class="px-4 py-3 font-mono font-bold text-blue-700 dark:text-blue-400">#{{ $row->ranking }}</td>
                            <td class="px-4 py-3">{{ $row->nama_part }}</td>
                            <td class="px-4 py-3 text-right font-mono font-semibold">{{ number_format($row->total_terjual, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada data penjualan suku cadang pada WO selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($topPart->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $topPart->links() }}</div>
        @endif
    </div>
@endsection
