@extends('layouts.app')

@section('judul', 'Data Kendaraan')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('kendaraan.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari no. polisi, rangka, pemilik..." class="w-full sm:w-72 min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-700">Cari</button>
        </form>
        <a href="{{ route('kendaraan.create') }}" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm flex items-center justify-center">
            Tambah Kendaraan
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">No. Polisi</th>
                        <th class="px-4 py-3 font-medium">Model</th>
                        <th class="px-4 py-3 font-medium">Pemilik</th>
                        <th class="px-4 py-3 font-medium">No. Rangka</th>
                        <th class="px-4 py-3 font-medium text-right">KM Terakhir</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($data as $k)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <td class="px-4 py-3 font-mono font-semibold">{{ $k->no_polisi }}</td>
                            <td class="px-4 py-3">{{ $k->modelKendaraan->merek->nama_merek ?? '' }} {{ $k->modelKendaraan->nama_model ?? '' }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $k->pelanggan->nama_pelanggan ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-500 dark:text-slate-400">{{ $k->no_rangka }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($k->km_terakhir, 0, ',', '.') }} km</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('kendaraan.edit', $k) }}" class="min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-xs font-medium inline-flex items-center">Ubah</a>
                                    <form method="POST" action="{{ route('kendaraan.destroy', $k) }}" data-confirm="Hapus kendaraan ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">Belum ada data kendaraan.</td>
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
