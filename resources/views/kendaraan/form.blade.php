@extends('layouts.app')

@section('judul', $kendaraan->exists ? 'Ubah Kendaraan' : 'Tambah Kendaraan')

@section('isi')
    <div class="max-w-xl rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 card-elevated">
        <form method="POST" action="{{ $kendaraan->exists ? route('kendaraan.update', $kendaraan) : route('kendaraan.store') }}" class="space-y-4">
            @csrf
            @if($kendaraan->exists) @method('PUT') @endif

            <div>
                <label for="id_pelanggan" class="block text-sm font-medium mb-1.5">Pelanggan (Pemilik)</label>
                <select id="id_pelanggan" name="id_pelanggan" data-remote-url="{{ route('api.cari-pelanggan') }}" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                    <option value="">Pilih pelanggan...</option>
                    @foreach($daftarPelanggan as $pl)
                        <option value="{{ $pl->id_pelanggan }}" {{ (string) old('id_pelanggan', $kendaraan->id_pelanggan) === (string) $pl->id_pelanggan ? 'selected' : '' }}>
                            {{ $pl->nama_pelanggan }} ({{ $pl->no_hp }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="id_model" class="block text-sm font-medium mb-1.5">Model Kendaraan</label>
                <select id="id_model" name="id_model" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                    <option value="">Pilih model...</option>
                    @foreach($daftarModel as $m)
                        <option value="{{ $m->id_model }}" {{ (string) old('id_model', $kendaraan->id_model) === (string) $m->id_model ? 'selected' : '' }}>
                            {{ $m->merek->nama_merek ?? '' }} {{ $m->nama_model }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="no_polisi" class="block text-sm font-medium mb-1.5">Nomor Polisi</label>
                <input id="no_polisi" name="no_polisi" type="text" required value="{{ old('no_polisi', $kendaraan->no_polisi) }}" placeholder="BM 1234 XY"
                    class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
            </div>

            <div>
                <label for="no_rangka" class="block text-sm font-medium mb-1.5">Nomor Rangka</label>
                <input id="no_rangka" name="no_rangka" type="text" required value="{{ old('no_rangka', $kendaraan->no_rangka) }}" placeholder="MH1JM..."
                    class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('kendaraan.index') }}" class="min-h-[44px] px-5 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium flex items-center">Batal</a>
            </div>
        </form>
    </div>
@endsection
