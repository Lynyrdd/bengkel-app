@extends('layouts.app')

@section('judul', $pelanggan->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan')

@section('isi')
    <div class="max-w-xl rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 card-elevated">
        <form method="POST" action="{{ $pelanggan->exists ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}" class="space-y-4">
            @csrf
            @if($pelanggan->exists) @method('PUT') @endif

            <div>
                <label for="nama_pelanggan" class="block text-sm font-medium mb-1.5">Nama Pelanggan</label>
                <input id="nama_pelanggan" name="nama_pelanggan" type="text" required value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" placeholder="Nama lengkap pelanggan"
                    class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            </div>

            <div>
                <label for="no_hp" class="block text-sm font-medium mb-1.5">Nomor HP</label>
                <input id="no_hp" name="no_hp" type="text" required value="{{ old('no_hp', $pelanggan->no_hp) }}" placeholder="0812xxxxxxxx"
                    class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium mb-1.5">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat domisili"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">{{ old('alamat', $pelanggan->alamat) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('pelanggan.index') }}" class="min-h-[44px] px-5 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium flex items-center">Batal</a>
            </div>
        </form>
    </div>
@endsection
