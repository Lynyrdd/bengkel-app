@extends('layouts.app')

@section('judul', $part->exists ? 'Ubah Suku Cadang' : 'Tambah Suku Cadang')

@section('isi')
    <div class="max-w-2xl rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 card-elevated">
        <form method="POST" action="{{ $part->exists ? route('suku-cadang.update', $part) : route('suku-cadang.store') }}" class="space-y-4">
            @csrf
            @if($part->exists) @method('PUT') @endif

            <div>
                <label for="id_kategori" class="block text-sm font-medium mb-1.5">Kategori</label>
                <select id="id_kategori" name="id_kategori" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                    @foreach($daftarKategori as $idKat => $jalur)
                        <option value="{{ $idKat }}" {{ (string) old('id_kategori', $part->id_kategori) === (string) $idKat ? 'selected' : '' }}>{{ $jalur }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_part" class="block text-sm font-medium mb-1.5">Kode Part</label>
                    <input id="kode_part" name="kode_part" type="text" required value="{{ old('kode_part', $part->kode_part) }}" placeholder="HGP-001"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
                <div>
                    <label for="harga_jual" class="block text-sm font-medium mb-1.5">Harga Jual (Rp)</label>
                    <input id="harga_jual" name="harga_jual" type="number" min="0" step="100" required value="{{ old('harga_jual', $part->harga_jual) }}"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
            </div>

            <div>
                <label for="nama_part" class="block text-sm font-medium mb-1.5">Nama Suku Cadang</label>
                <input id="nama_part" name="nama_part" type="text" required value="{{ old('nama_part', $part->nama_part) }}"
                    class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            </div>

            @if(! $part->exists)
                <div>
                    <label for="stok" class="block text-sm font-medium mb-1.5">Stok Awal</label>
                    <input id="stok" name="stok" type="number" min="0" required value="{{ old('stok', 10) }}"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
            @else
                <p class="text-xs text-slate-500 dark:text-slate-400">Stok saat ini: <span class="font-mono font-semibold">{{ $part->stok }}</span> (stok berkurang otomatis saat dipasang pada Work Order).</p>
            @endif

            <div>
                <div class="text-sm font-medium mb-2">Kompatibilitas Model Kendaraan</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/40">
                    @php $selected = old('model_ids', $modelTerpilih); @endphp
                    @foreach($daftarModel as $m)
                        <label class="flex items-center gap-2.5 text-sm py-1">
                            <input type="checkbox" name="model_ids[]" value="{{ $m->id_model }}" {{ in_array($m->id_model, $selected) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-blue-700">
                            <span>{{ $m->merek->nama_merek ?? '' }} {{ $m->nama_model }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('suku-cadang.index') }}" class="min-h-[44px] px-5 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium flex items-center">Batal</a>
            </div>
        </form>
    </div>
@endsection
