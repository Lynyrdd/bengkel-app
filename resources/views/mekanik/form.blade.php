@extends('layouts.app')

@section('judul', $mekanik->exists ? 'Ubah Mekanik' : 'Tambah Mekanik')

@section('isi')
    <div class="max-w-xl rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 card-elevated">
        <form method="POST" action="{{ $mekanik->exists ? route('mekanik.update', $mekanik) : route('mekanik.store') }}" class="space-y-4">
            @csrf
            @if($mekanik->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_mekanik" class="block text-sm font-medium mb-1.5">Kode Mekanik</label>
                    <input id="kode_mekanik" name="kode_mekanik" type="text" required value="{{ old('kode_mekanik', $mekanik->kode_mekanik) }}" placeholder="MEK-09"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
                <div>
                    <label for="persentase_komisi" class="block text-sm font-medium mb-1.5">Persentase Komisi (%)</label>
                    <input id="persentase_komisi" name="persentase_komisi" type="number" step="0.5" min="0" max="100" required value="{{ old('persentase_komisi', $mekanik->persentase_komisi) }}"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                </div>
            </div>

            <div>
                <label for="nama_mekanik" class="block text-sm font-medium mb-1.5">Nama Mekanik</label>
                <input id="nama_mekanik" name="nama_mekanik" type="text" required value="{{ old('nama_mekanik', $mekanik->nama_mekanik) }}"
                    class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            </div>

            <div>
                <label for="user_id" class="block text-sm font-medium mb-1.5">Tautkan Akun Login Mekanik (Opsional)</label>
                <select id="user_id" name="user_id" class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                    <option value="">Belum ditautkan</option>
                    @foreach($daftarUserMekanik as $u)
                        <option value="{{ $u->id }}" {{ (string) old('user_id', $mekanik->user_id) === (string) $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="status_aktif" value="1" {{ old('status_aktif', $mekanik->status_aktif) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-blue-700">
                <span>Mekanik aktif menerima Work Order</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('mekanik.index') }}" class="min-h-[44px] px-5 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium flex items-center">Batal</a>
            </div>
        </form>
    </div>
@endsection
