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
                                <form method="POST" action="{{ route('kategori.destroy', $kat) }}" data-confirm="Hapus kategori ini?">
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
@endsection
