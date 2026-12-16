@extends('layouts.app')

@section('judul', 'Rata-rata Selang Servis Kendaraan')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('laporan.selang-servis') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari no. polisi..." class="w-full sm:w-64 min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Cari</button>
        </form>
        <div class="text-xs text-slate-500 dark:text-slate-400">
            Rata-rata jarak waktu dan kilometer antar-servis setiap kendaraan.
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">No. Polisi</th>
                        <th class="px-4 py-3 font-medium">Model</th>
                        <th class="px-4 py-3 font-medium text-right">Jumlah Servis</th>
                        <th class="px-4 py-3 font-medium text-right">Rata-rata Selang Hari</th>
                        <th class="px-4 py-3 font-medium text-right">Rata-rata Selang KM</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($selang as $row)
                        <tr>
                            <td class="px-4 py-3 font-mono font-semibold">{{ $row->no_polisi }}</td>
                            <td class="px-4 py-3">{{ $row->nama_model }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($row->jumlah_servis, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ $row->rata_selang_hari ?? '-' }} hari</td>
                            <td class="px-4 py-3 text-right font-mono">{{ $row->rata_selang_km ? number_format($row->rata_selang_km, 0, ',', '.') . ' km' : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada kendaraan dengan minimal 2 riwayat servis selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($selang->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $selang->links() }}</div>
        @endif
    </div>
@endsection
