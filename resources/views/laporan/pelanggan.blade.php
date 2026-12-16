@extends('layouts.app')

@section('judul', 'Direktori Pelanggan Tersamar')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('laporan.pelanggan') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau alamat..." class="w-full sm:w-64 min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Cari</button>
        </form>
        <div class="text-xs text-slate-500 dark:text-slate-400">
            Nomor kontak disamarkan untuk menjaga privasi pelanggan.
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">ID</th>
                        <th class="px-4 py-3 font-medium">Nama Pelanggan</th>
                        <th class="px-4 py-3 font-medium">No. HP Tersamar</th>
                        <th class="px-4 py-3 font-medium">Alamat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($pelanggan as $p)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $p->id_pelanggan }}</td>
                            <td class="px-4 py-3 font-medium">{{ $p->nama_pelanggan }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-blue-700 dark:text-blue-400">{{ $p->no_hp_disamarkan }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $p->alamat ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">Data pelanggan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pelanggan->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $pelanggan->links() }}</div>
        @endif
    </div>
@endsection
