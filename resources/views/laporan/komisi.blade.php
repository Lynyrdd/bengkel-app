@extends('layouts.app')

@section('judul', 'Laporan Komisi & Peringkat Mekanik')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form method="GET" action="{{ route('laporan.komisi') }}" class="flex flex-wrap items-center gap-3">
            <select name="bulan" aria-label="Filter bulan" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                <option value="">Semua Bulan</option>
                @for($b = 1; $b <= 12; $b++)
                    <option value="{{ $b }}" {{ (string) $bulan === (string) $b ? 'selected' : '' }}>
                        Bulan {{ $b }}
                    </option>
                @endfor
            </select>
            <select name="tahun" aria-label="Filter tahun" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                <option value="">Semua Tahun</option>
                @foreach($daftarTahun as $th)
                    <option value="{{ $th }}" {{ (string) $tahun === (string) $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Terapkan</button>
        </form>

        <div class="text-sm">
            <span class="text-slate-500 dark:text-slate-400">Total Komisi Tersaring:</span>
            <span class="font-mono font-bold text-slate-900 dark:text-white ml-1">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Peringkat</th>
                        <th class="px-4 py-3 font-medium">Periode</th>
                        <th class="px-4 py-3 font-medium">Mekanik</th>
                        <th class="px-4 py-3 font-medium text-right">Total Komisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($komisi as $row)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold text-blue-700 dark:text-blue-400">#{{ $row->peringkat }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ str_pad((string) $row->bulan, 2, '0', STR_PAD_LEFT) }}/{{ $row->tahun }}</td>
                            <td class="px-4 py-3 font-medium">{{ $row->nama_mekanik }}</td>
                            <td class="px-4 py-3 text-right font-mono font-semibold">Rp {{ number_format($row->total_komisi, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada data komisi untuk periode tersebut.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($komisi->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $komisi->links() }}</div>
        @endif
    </div>
@endsection
