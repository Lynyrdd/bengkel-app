@extends('layouts.app')

@section('judul', 'Penjualan Suku Cadang per Kategori Induk')

@section('isi')
    <div class="mb-4 text-sm text-slate-600 dark:text-slate-300">
        Rekapitulasi total kuantitas dan omzet penjualan suku cadang dari seluruh sub-kategori ke kategori induknya pada servis selesai.
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kategori Induk</th>
                        <th class="px-4 py-3 font-medium text-right">Total Kuantitas</th>
                        <th class="px-4 py-3 font-medium text-right">Total Omzet</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($rekap as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">{{ $row->nama_kategori_induk }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($row->total_qty, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-mono font-semibold">Rp {{ number_format($row->total_omzet, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada data penjualan kategori suku cadang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
