@extends('layouts.app')

@section('judul', 'Log Aktivitas Sistem & Work Order')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6">
        <form method="GET" action="{{ route('log.aktivitas') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label for="dari" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Dari Tanggal</label>
                <input id="dari" type="date" name="dari" value="{{ $dari }}" class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            </div>
            <div>
                <label for="sampai" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Sampai Tanggal</label>
                <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            </div>
            <div>
                <label for="id_wo" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">ID Work Order</label>
                <input id="id_wo" type="number" name="id_wo" value="{{ $idWo }}" placeholder="Opsional" class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
            </div>
            <div>
                <label for="q" class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Pelaku / Aktivitas</label>
                <input id="q" type="text" name="q" value="{{ $q }}" placeholder="Cari nama, peran, part..." class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            </div>
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Filter Log</button>
        </form>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Waktu Log</th>
                        <th class="px-4 py-3 font-medium">Pelaku</th>
                        <th class="px-4 py-3 font-medium">Referensi</th>
                        <th class="px-4 py-3 font-medium">Status / Aksi</th>
                        <th class="px-4 py-3 font-medium">Rincian Perubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($logs as $log)
                        @php
                            $pelaku = 'Sistem';
                            $rincian = (string) $log->keterangan;
                            if (preg_match('/^\[([^\]]+)\]\s*(.*)$/', $rincian, $cocok)) {
                                $pelaku = $cocok[1];
                                $rincian = $cocok[2];
                            }
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">{{ $log->waktu_log }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-50 text-blue-800 dark:bg-blue-950 dark:text-blue-300">
                                    {{ $pelaku }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono font-semibold whitespace-nowrap">
                                @if($log->id_wo > 0)
                                    <a href="{{ route('wo.show', $log->id_wo) }}" class="text-blue-700 dark:text-blue-400 hover:underline">WO #{{ $log->id_wo }}</a>
                                @else
                                    <span class="text-xs text-slate-400">Non-WO</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">
                                @if($log->status_lama)
                                    <span class="text-slate-400">{{ $log->status_lama }} &rarr;</span>
                                @endif
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $log->status_baru }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $rincian }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada log aktivitas untuk filter tersebut.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
