@extends('layouts.app')

@section('judul', 'Master Kategori Suku Cadang')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated mb-6">
        <h2 class="text-base font-semibold mb-3">Tambah Kategori Bertingkat</h2>
        <form method="POST" action="{{ route('kategori.store') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @csrf
            <select name="id_induk" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                <option value="">Tanpa induk (Kategori Akar)</option>
                @foreach($opsiInduk as $opt)
                    <option value="{{ $opt->id_kategori }}">{{ $opt->nama_kategori }}</option>
                @endforeach
            </select>
            <input type="text" name="nama_kategori" required placeholder="Nama kategori baru" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Simpan Kategori</button>
        </form>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">ID</th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium">Induk</th>
                        <th class="px-4 py-3 font-medium text-right">Jumlah Part</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @foreach($daftarKategori as $kat)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $kat->id_kategori }}</td>
                            <td class="px-4 py-3 font-medium">{{ $kat->nama_kategori }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $kat->induk->nama_kategori ?? 'Kategori Akar' }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ $kat->suku_cadang_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" onclick="bukaEditKategori({{ $kat->id_kategori }}, @js($kat->nama_kategori), @js($kat->id_induk))" class="min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-xs font-medium">Ubah</button>
                                    <form method="POST" action="{{ route('kategori.destroy', $kat) }}" data-confirm="Hapus kategori ini?">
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

    <div id="edit-kat-modal" role="dialog" aria-modal="true" class="fixed inset-0 z-[300] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 shadow-xl">
            <h3 class="text-base font-semibold mb-4">Ubah Kategori</h3>
            <form id="edit-kat-form" method="POST" action="" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-medium mb-1">Kategori Induk</label>
                    <select id="edit-kat-induk" name="id_induk" class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        <option value="">Tanpa induk (Kategori Akar)</option>
                        @foreach($opsiInduk as $opt)
                            <option value="{{ $opt->id_kategori }}">{{ $opt->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Nama Kategori</label>
                    <input id="edit-kat-nama" name="nama_kategori" type="text" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModalKat()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-sm">Batal</button>
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 text-white text-sm font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaEditKategori(id, nama, idInduk) {
            document.getElementById('edit-kat-form').action = '/kategori/' + id;
            document.getElementById('edit-kat-nama').value = nama;
            const sel = document.getElementById('edit-kat-induk');
            sel.value = idInduk ? String(idInduk) : '';
            const lbl = sel.closest('.mx-select-wrapper')?.querySelector('.mx-select-trigger span');
            if (lbl && sel.selectedIndex >= 0) lbl.textContent = sel.options[sel.selectedIndex].text;
            const m = document.getElementById('edit-kat-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function tutupModalKat() {
            const m = document.getElementById('edit-kat-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutupModalKat(); });
        document.getElementById('edit-kat-modal')?.addEventListener('click', (e) => { if (e.target.id === 'edit-kat-modal') tutupModalKat(); });
    </script>
@endsection
