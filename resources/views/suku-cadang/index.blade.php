@extends('layouts.app')

@section('judul', 'Data Suku Cadang')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 sm:p-5 card-elevated mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('suku-cadang.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode atau nama part..." class="w-full sm:w-64 min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium">Cari</button>
        </form>
        <a href="{{ route('suku-cadang.create') }}" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm flex items-center justify-center">
            Tambah Suku Cadang
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kode Part</th>
                        <th class="px-4 py-3 font-medium">Nama Suku Cadang</th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium text-right">Harga Jual</th>
                        <th class="px-4 py-3 font-medium text-right">Stok</th>
                        <th class="px-4 py-3 font-medium text-right">Model Cocok</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($data as $p)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <td class="px-4 py-3 font-mono text-xs">{{ $p->kode_part }}</td>
                            <td class="px-4 py-3 font-medium">{{ $p->nama_part }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $p->kategori->nama_kategori ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($p->stok, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ $p->model_kompatibel_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('suku-cadang.restock', $p) }}" class="inline-flex items-center gap-1">
                                        @csrf
                                        <input type="number" name="tambah_stok" min="1" placeholder="+Stok" required aria-label="Tambah stok {{ $p->nama_part }}"
                                            class="w-20 min-h-[36px] px-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-xs font-mono">
                                        <button type="submit" class="min-h-[36px] px-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-medium">
                                            Restock
                                        </button>
                                    </form>
                                    <a href="{{ route('suku-cadang.edit', $p) }}" class="min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-xs font-medium inline-flex items-center">Ubah</a>
                                    <form method="POST" action="{{ route('suku-cadang.destroy', $p) }}" data-confirm="Hapus suku cadang ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada data suku cadang.</td>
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
