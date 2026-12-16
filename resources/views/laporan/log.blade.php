@extends('layouts.app')

@section('judul', 'Log Aktivitas Work Order')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6">
        <form method="GET" action="{{ route('log.aktivitas') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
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
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Filter Log</button>
        </form>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Waktu Log</th>
                        <th class="px-4 py-3 font-medium">ID WO</th>
                        <th class="px-4 py-3 font-medium">Status Lama</th>
                        <th class="px-4 py-3 font-medium">Status Baru</th>
                        <th class="px-4 py-3 font-medium">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($logs as $log)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">{{ $log->waktu_log }}</td>
                            <td class="px-4 py-3 font-mono font-semibold">
                                @if($log->id_wo > 0)
                                    <a href="{{ route('wo.show', $log->id_wo) }}" class="text-blue-700 dark:text-blue-400 hover:underline">#{{ $log->id_wo }}</a>
                                @else
                                    <span class="text-xs text-slate-400">Non-WO</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $log->status_lama ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $log->status_baru }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $log->keterangan }}</td>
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
