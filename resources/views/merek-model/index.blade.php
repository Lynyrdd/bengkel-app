@extends('layouts.app')

@section('judul', 'Master Merek & Model Kendaraan')

@section('isi')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Merek -->
        <div class="lg:col-span-5 space-y-5">
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated">
                <h2 class="text-base font-semibold mb-3">Tambah Merek</h2>
                <form method="POST" action="{{ route('merek.store') }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="nama_merek" required placeholder="Contoh: Kawasaki" class="flex-1 min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Tambah</button>
                </form>
            </div>

            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-700 font-semibold text-sm">Daftar Merek</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @foreach($daftarMerek as $mr)
                                <tr>
                                    <td class="px-4 py-3 font-medium">{{ $mr->nama_merek }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $mr->model_count }} model</td>
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('merek.destroy', $mr) }}" data-confirm="Hapus merek ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Model -->
        <div class="lg:col-span-7 space-y-5">
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated">
                <h2 class="text-base font-semibold mb-3">Tambah Model Kendaraan</h2>
                <form method="POST" action="{{ route('model.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    @csrf
                    <select name="id_merek" required class="min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        <option value="">Pilih merek...</option>
                        @foreach($daftarMerek as $mr)
                            <option value="{{ $mr->id_merek }}">{{ $mr->nama_merek }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="nama_model" required placeholder="Nama model" class="sm:col-span-2 min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Simpan Model</button>
                </form>
            </div>

            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-700 font-semibold text-sm">Daftar Model Kendaraan</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3 font-medium">Merek</th>
                                <th class="px-4 py-3 font-medium">Model</th>
                                <th class="px-4 py-3 font-medium">Tahun</th>
                                <th class="px-4 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @foreach($daftarModel as $md)
                                <tr>
                                    <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $md->merek->nama_merek ?? '-' }}</td>
                                    <td class="px-4 py-3 font-medium">{{ $md->nama_model }}</td>
                                    <td class="px-4 py-3 font-mono text-xs">{{ $md->tahun_produksi ?? '-' }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('model.destroy', $md) }}" data-confirm="Hapus model ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($daftarModel->hasPages())
                    <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $daftarModel->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
