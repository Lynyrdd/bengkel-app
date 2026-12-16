@extends('layouts.app')

@section('judul', 'Buat Work Order Baru')

@section('isi')
    <div class="max-w-2xl">
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 card-elevated">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-1">Pendaftaran Antrean Servis</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300 mb-6">
                Pastikan kilometer masuk tidak lebih kecil dari catatan kilometer terakhir kendaraan.
            </p>

            <form method="POST" action="{{ route('wo.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="id_kendaraan" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Kendaraan</label>
                    <select id="id_kendaraan" name="id_kendaraan" data-remote-url="{{ route('api.cari-kendaraan') }}" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Pilih nomor polisi kendaraan...</option>
                        @foreach($kendaraan as $k)
                            <option value="{{ $k->id_kendaraan }}" {{ (string) old('id_kendaraan') === (string) $k->id_kendaraan ? 'selected' : '' }}>
                                {{ $k->no_polisi }} - {{ $k->modelKendaraan->merek->nama_merek ?? '' }} {{ $k->modelKendaraan->nama_model ?? '' }} ({{ $k->pelanggan->nama_pelanggan ?? '-' }}, KM terakhir: {{ number_format($k->km_terakhir, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="km_masuk" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Kilometer Masuk</label>
                    <input id="km_masuk" name="km_masuk" type="number" min="0" value="{{ old('km_masuk') }}" required placeholder="Contoh: 12500"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors">
                        Simpan ke Antrean
                    </button>
                    <a href="{{ route('wo.index') }}" class="min-h-[44px] px-5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-sm font-medium flex items-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
