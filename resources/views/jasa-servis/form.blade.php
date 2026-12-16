@extends('layouts.app')

@section('judul', $jasa->exists ? 'Ubah Jasa Servis' : 'Tambah Jasa Servis')

@section('isi')
    <div class="max-w-xl rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 card-elevated">
        <form method="POST" action="{{ $jasa->exists ? route('jasa-servis.update', $jasa) : route('jasa-servis.store') }}" class="space-y-4">
            @csrf
            @if($jasa->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_jasa" class="block text-sm font-medium mb-1.5">Kode Jasa</label>
                    <input id="kode_jasa" name="kode_jasa" type="text" required value="{{ old('kode_jasa', $jasa->kode_jasa) }}" placeholder="SRV-001"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
                <div>
                    <label for="harga_jasa" class="block text-sm font-medium mb-1.5">Tarif Jasa (Rp)</label>
                    <input id="harga_jasa" name="harga_jasa" type="number" min="0" step="100" required value="{{ old('harga_jasa', $jasa->harga_jasa) }}"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
            </div>

            <div>
                <label for="nama_jasa" class="block text-sm font-medium mb-1.5">Nama Layanan Servis</label>
                <input id="nama_jasa" name="nama_jasa" type="text" required value="{{ old('nama_jasa', $jasa->nama_jasa) }}"
                    class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="interval_km" class="block text-sm font-medium mb-1.5">Interval Pengingat (KM)</label>
                    <input id="interval_km" name="interval_km" type="number" min="0" value="{{ old('interval_km', $jasa->interval_km) }}" placeholder="Opsional, mis. 2000"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
                <div>
                    <label for="interval_bulan" class="block text-sm font-medium mb-1.5">Interval Pengingat (Bulan)</label>
                    <input id="interval_bulan" name="interval_bulan" type="number" min="0" value="{{ old('interval_bulan', $jasa->interval_bulan) }}" placeholder="Opsional, mis. 2"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('jasa-servis.index') }}" class="min-h-[44px] px-5 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium flex items-center">Batal</a>
            </div>
        </form>
    </div>
@endsection
