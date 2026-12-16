@extends('layouts.app')

@section('judul', 'Pengingat Servis Berkala')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            @foreach(['SEMUA' => 'Semua', 'MENUNGGU' => 'Menunggu', 'TERKIRIM' => 'Terkirim', 'SELESAI' => 'Selesai'] as $key => $label)
                <a href="{{ route('pengingat.index', ['status' => $key]) }}"
                   class="min-h-[40px] px-4 rounded-xl text-sm font-medium flex items-center {{ $status === $key ? 'bg-blue-800 text-white' : 'border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="POST" action="{{ route('pengingat.event') }}">
            @csrf
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors">
                Jalankan Event Jatuh Tempo (&le; 7 Hari)
            </button>
        </form>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kendaraan</th>
                        <th class="px-4 py-3 font-medium">Pelanggan</th>
                        <th class="px-4 py-3 font-medium">Jasa Servis</th>
                        <th class="px-4 py-3 font-medium">Target KM</th>
                        <th class="px-4 py-3 font-medium">Target Tanggal</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($data as $row)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <td class="px-4 py-3 font-mono font-semibold">{{ $row->no_polisi }}</td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $row->nama_pelanggan }}</td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $row->nama_jasa }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $row->target_km ? number_format($row->target_km, 0, ',', '.') . ' km' : '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $row->target_tanggal ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-lg text-xs font-medium {{ $row->status_pengingat === 'TERKIRIM' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : ($row->status_pengingat === 'SELESAI' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200') }}">
                                    {{ $row->status_pengingat }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if($row->status_pengingat !== 'SELESAI')
                                    <form method="POST" action="{{ route('pengingat.selesai', $row->id_pengingat) }}">
                                        @csrf
                                        <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-xs font-medium hover:bg-slate-100 dark:hover:bg-slate-700">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                Belum ada pengingat servis. Pengingat dibuat otomatis saat Work Order dengan jasa ber-interval diselesaikan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($data->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">
                {{ $data->links() }}
            </div>
        @endif
    </div>
@endsection
