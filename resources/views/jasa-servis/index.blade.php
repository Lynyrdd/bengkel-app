@extends('layouts.app')

@section('judul', 'Master Jasa Servis')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('jasa-servis.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode atau nama jasa..." class="w-full sm:w-64 min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium">Cari</button>
        </form>
        <a href="{{ route('jasa-servis.create') }}" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm flex items-center justify-center">
            Tambah Jasa Servis
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kode</th>
                        <th class="px-4 py-3 font-medium">Nama Jasa Servis</th>
                        <th class="px-4 py-3 font-medium">Interval KM</th>
                        <th class="px-4 py-3 font-medium">Interval Bulan</th>
                        <th class="px-4 py-3 font-medium text-right">Tarif Jasa</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($data as $j)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">{{ $j->kode_jasa }}</td>
                            <td class="px-4 py-3 font-medium">{{ $j->nama_jasa }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $j->interval_km ? number_format($j->interval_km, 0, ',', '.') . ' km' : '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $j->interval_bulan ? $j->interval_bulan . ' bulan' : '-' }}</td>
                            <td class="px-4 py-3 text-right font-mono font-semibold">Rp {{ number_format($j->harga_jasa, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('jasa-servis.edit', $j) }}" class="min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-xs font-medium inline-flex items-center">Ubah</a>
                                    <form method="POST" action="{{ route('jasa-servis.destroy', $j) }}" data-confirm="Hapus jasa servis ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data jasa servis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($data->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $data->links() }}</div>
        @endif
    </div>
@endsection
