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
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button" onclick="bukaEditMerek({{ $mr->id_merek }}, @js($mr->nama_merek))" class="min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-xs font-medium">Ubah</button>
                                            <form method="POST" action="{{ route('merek.destroy', $mr) }}" data-confirm="Hapus merek ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium">Hapus</button>
                                            </form>
                                        </div>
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
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button" onclick="bukaEditModel({{ $md->id_model }}, {{ $md->id_merek }}, @js($md->nama_model), @js($md->tahun_produksi))" class="min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-xs font-medium">Ubah</button>
                                            <form method="POST" action="{{ route('model.destroy', $md) }}" data-confirm="Hapus model ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium">Hapus</button>
                                            </form>
                                        </div>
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

    <!-- Modal Edit Merek -->
    <div id="edit-merek-modal" role="dialog" aria-modal="true" class="fixed inset-0 z-[300] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="w-full max-w-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 shadow-xl">
            <h3 class="text-base font-semibold mb-4">Ubah Merek</h3>
            <form id="edit-merek-form" method="POST" action="" class="space-y-4">
                @csrf @method('PUT')
                <input id="edit-merek-nama" name="nama_merek" type="text" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModalMerek()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-sm">Batal</button>
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 text-white text-sm font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Model -->
    <div id="edit-model-modal" role="dialog" aria-modal="true" class="fixed inset-0 z-[300] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 shadow-xl">
            <h3 class="text-base font-semibold mb-4">Ubah Model Kendaraan</h3>
            <form id="edit-model-form" method="POST" action="" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-medium mb-1">Merek</label>
                    <select id="edit-model-merek" name="id_merek" required class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        @foreach($daftarMerek as $mr)
                            <option value="{{ $mr->id_merek }}">{{ $mr->nama_merek }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Nama Model</label>
                    <input id="edit-model-nama" name="nama_model" type="text" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Tahun Produksi</label>
                    <input id="edit-model-tahun" name="tahun_produksi" type="number" min="1990" max="2100" class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModalModel()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-sm">Batal</button>
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 text-white text-sm font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaEditMerek(id, nama) {
            document.getElementById('edit-merek-form').action = '/merek/' + id;
            document.getElementById('edit-merek-nama').value = nama;
            const m = document.getElementById('edit-merek-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function tutupModalMerek() {
            const m = document.getElementById('edit-merek-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
        function bukaEditModel(id, idMerek, nama, tahun) {
            document.getElementById('edit-model-form').action = '/model/' + id;
            const sel = document.getElementById('edit-model-merek');
            sel.value = String(idMerek);
            const lbl = sel.closest('.mx-select-wrapper')?.querySelector('.mx-select-trigger span');
            if (lbl && sel.selectedIndex >= 0) lbl.textContent = sel.options[sel.selectedIndex].text;
            document.getElementById('edit-model-nama').value = nama;
            document.getElementById('edit-model-tahun').value = tahun ?? '';
            const m = document.getElementById('edit-model-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function tutupModalModel() {
            const m = document.getElementById('edit-model-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { tutupModalMerek(); tutupModalModel(); } });
        document.getElementById('edit-merek-modal')?.addEventListener('click', (e) => { if (e.target.id === 'edit-merek-modal') tutupModalMerek(); });
        document.getElementById('edit-model-modal')?.addEventListener('click', (e) => { if (e.target.id === 'edit-model-modal') tutupModalModel(); });
    </script>
@endsection
