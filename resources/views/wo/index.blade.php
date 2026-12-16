@extends('layouts.app')

@section('judul', 'Work Order & Antrean')

@section('isi')
    <!-- Ringkasan Status -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 card-elevated">
            <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Antrian</div>
            <div class="mt-1 font-mono text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($ringkasan['antrian'], 0, ',', '.') }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 card-elevated">
            <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Dikerjakan</div>
            <div class="mt-1 font-mono text-2xl font-bold text-blue-700 dark:text-blue-400">{{ number_format($ringkasan['dikerjakan'], 0, ',', '.') }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 card-elevated">
            <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Selesai</div>
            <div class="mt-1 font-mono text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ number_format($ringkasan['selesai'], 0, ',', '.') }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 card-elevated">
            <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Omzet Selesai</div>
            <div class="mt-1 font-mono text-xl font-bold text-slate-900 dark:text-white">Rp {{ number_format($ringkasan['omzet'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Baris Aksi Utama -->
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form method="POST" action="{{ route('wo.ambil') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @csrf
            @if(! auth()->user()->isMekanik() || ! auth()->user()->mekanik)
                <select name="id_mekanik" required aria-label="Pilih mekanik" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <option value="">Pilih mekanik...</option>
                    @foreach($mekanikAktif as $m)
                        <option value="{{ $m->id_mekanik }}">{{ $m->kode_mekanik }} - {{ $m->nama_mekanik }}</option>
                    @endforeach
                </select>
            @endif
            <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors whitespace-nowrap">
                Ambil WO Berikutnya
            </button>
        </form>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <form method="GET" action="{{ route('wo.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari no. polisi..." class="w-full sm:w-52 min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-sm font-medium">
                    Cari
                </button>
            </form>

            @if(in_array(auth()->user()->role, ['kasir', 'manajer'], true))
                <a href="{{ route('wo.create') }}" class="min-h-[44px] px-4 rounded-xl border border-blue-700 text-blue-800 dark:text-blue-300 dark:border-blue-500 hover:bg-blue-50 dark:hover:bg-blue-950/50 font-semibold text-sm flex items-center justify-center whitespace-nowrap transition-colors">
                    Buat Work Order
                </a>
            @endif
        </div>
    </div>

    <!-- Filter Tab Status -->
    <div class="flex flex-wrap gap-2 mb-4">
        @foreach([
            'aktif' => 'Aktif',
            'ANTRIAN' => 'Antrian',
            'DIKERJAKAN' => 'Dikerjakan',
            'SELESAI' => 'Selesai',
            'BATAL' => 'Batal',
            'semua' => 'Semua',
        ] as $key => $label)
            <a href="{{ route('wo.index', ['status' => $key, 'q' => $q]) }}"
               class="min-h-[40px] px-4 rounded-xl text-sm font-medium flex items-center transition-colors {{ $status === $key ? 'bg-blue-800 text-white' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Tabel Work Order -->
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Antrean</th>
                        <th class="px-4 py-3 font-medium">Kendaraan</th>
                        <th class="px-4 py-3 font-medium">Pelanggan</th>
                        <th class="px-4 py-3 font-medium">KM Masuk</th>
                        <th class="px-4 py-3 font-medium">Mekanik</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Total Biaya</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($data as $wo)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <td class="px-4 py-3 font-mono font-semibold">#{{ $wo->nomor_antrean }}</td>
                            <td class="px-4 py-3">
                                <div class="font-mono font-semibold text-slate-900 dark:text-white">{{ $wo->kendaraan->no_polisi ?? '-' }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $wo->kendaraan->modelKendaraan->merek->nama_merek ?? '' }} {{ $wo->kendaraan->modelKendaraan->nama_model ?? '' }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $wo->kendaraan->pelanggan->nama_pelanggan ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ number_format($wo->km_masuk, 0, ',', '.') }} km</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $wo->mekanik->nama_mekanik ?? 'Belum diambil' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-lg text-xs font-medium {{ $wo->status_wo === 'SELESAI' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : ($wo->status_wo === 'DIKERJAKAN' ? 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300' : ($wo->status_wo === 'BATAL' ? 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200')) }}">
                                    {{ $wo->status_wo }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-mono font-semibold">Rp {{ number_format($wo->total_biaya, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('wo.show', $wo->id_wo) }}" class="inline-flex items-center min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-medium">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada Work Order untuk filter yang dipilih.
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
