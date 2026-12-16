@extends('layouts.app')

@section('judul', 'Detail Work Order #' . $wo->nomor_antrean)

@section('isi')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('wo.index') }}" class="min-h-[40px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-sm font-medium inline-flex items-center">
            Kembali ke Antrean
        </a>

        @php
            $bolehUbahWo = in_array($wo->status_wo, ['ANTRIAN', 'DIKERJAKAN'], true)
                && (! auth()->user()->isMekanik() || ($wo->status_wo === 'DIKERJAKAN' && (int) $wo->id_mekanik === (int) auth()->user()->mekanik?->id_mekanik));
        @endphp

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('wo.nota', $wo->id_wo) }}" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-sm font-medium inline-flex items-center">
                Cetak Nota
            </a>

            @if($bolehUbahWo)
                <form method="POST" action="{{ route('wo.batal', $wo->id_wo) }}" data-confirm="Batalkan Work Order ini? Stok suku cadang yang sudah terpasang akan dikembalikan.">
                    @csrf
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 hover:bg-red-50 dark:hover:bg-red-950/40 font-semibold text-sm transition-colors">
                        Batalkan WO
                    </button>
                </form>
            @endif

            @if($bolehUbahWo && $wo->status_wo === 'DIKERJAKAN')
                <form method="POST" action="{{ route('wo.selesai', $wo->id_wo) }}">
                    @csrf
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition-colors">
                        Selesaikan WO
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Header Info WO -->
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 sm:p-6 card-elevated mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Nomor Antrean &amp; Status</div>
                <div class="mt-1 flex items-center gap-2">
                    <span class="font-mono text-xl font-bold">#{{ $wo->nomor_antrean }}</span>
                    <span class="px-2.5 py-0.5 rounded-lg text-xs font-medium {{ $wo->status_wo === 'SELESAI' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : ($wo->status_wo === 'DIKERJAKAN' ? 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200') }}">
                        {{ $wo->status_wo }}
                    </span>
                </div>
            </div>
            <div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Kendaraan</div>
                <div class="mt-1 font-mono font-bold text-slate-900 dark:text-white">{{ $wo->kendaraan->no_polisi ?? '-' }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">
                    {{ $wo->kendaraan->modelKendaraan->merek->nama_merek ?? '' }} {{ $wo->kendaraan->modelKendaraan->nama_model ?? '' }}
                </div>
            </div>
            <div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Pelanggan &amp; Mekanik</div>
                <div class="mt-1 text-sm font-medium text-slate-900 dark:text-white">{{ $wo->kendaraan->pelanggan->nama_pelanggan ?? '-' }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Mekanik: {{ $wo->mekanik->nama_mekanik ?? 'Belum diambil' }}</div>
            </div>
            <div class="lg:text-right">
                <div class="text-xs text-slate-500 dark:text-slate-400">Total Biaya</div>
                <div class="mt-1 font-mono text-2xl font-bold text-blue-700 dark:text-blue-400">
                    Rp {{ number_format($wo->total_biaya, 0, ',', '.') }}
                </div>
                <div class="font-mono text-xs text-slate-500 dark:text-slate-400">KM Masuk: {{ number_format($wo->km_masuk, 0, ',', '.') }} km</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Jasa Servis -->
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Rincian Jasa Servis</h2>
            </div>

            @if($bolehUbahWo)
                <form method="POST" action="{{ route('wo.jasa', $wo->id_wo) }}" class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/40 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    @csrf
                    <select name="id_jasa" required aria-label="Pilih jasa servis" class="flex-1 min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        <option value="">Pilih jasa servis...</option>
                        @foreach($daftarJasa as $j)
                            <option value="{{ $j->id_jasa }}">{{ $j->nama_jasa }} (Rp {{ number_format($j->harga_jasa, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm whitespace-nowrap">
                        Tambah Jasa
                    </button>
                </form>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kode</th>
                            <th class="px-4 py-3 font-medium">Jasa Servis</th>
                            <th class="px-4 py-3 font-medium text-right">Harga Saat Itu</th>
                            @if($bolehUbahWo)
                                <th class="px-4 py-3 font-medium text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($detailJasa as $dj)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-slate-500 dark:text-slate-400">{{ $dj->kode_jasa }}</td>
                                <td class="px-4 py-3 text-slate-900 dark:text-white">{{ $dj->nama_jasa }}</td>
                                <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($dj->harga_jasa_saat_itu, 0, ',', '.') }}</td>
                                @if($bolehUbahWo)
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('wo.jasa.hapus', [$wo->id_wo, $dj->id_detail_jasa]) }}" data-confirm="Hapus jasa ini dari Work Order?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="min-h-[34px] px-2.5 rounded-lg border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium hover:bg-red-50 dark:hover:bg-red-950/40">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $bolehUbahWo ? 4 : 3 }}" class="px-4 py-6 text-center text-slate-500 dark:text-slate-400">Belum ada jasa servis yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Suku Cadang -->
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Rincian Suku Cadang</h2>
            </div>

            @if($bolehUbahWo)
                <form method="POST" action="{{ route('wo.part', $wo->id_wo) }}" class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/40 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    @csrf
                    <select name="id_suku_cadang" required aria-label="Pilih suku cadang" class="flex-1 min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        <option value="">Pilih suku cadang...</option>
                        @foreach($daftarPart as $p)
                            <option value="{{ $p->id_suku_cadang }}">{{ $p->kode_part }} - {{ $p->nama_part }} (Stok: {{ $p->stok }})</option>
                        @endforeach
                    </select>
                    <input type="number" name="qty" min="1" value="1" required aria-label="Jumlah" class="w-full sm:w-20 min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm whitespace-nowrap">
                        Pasang Part
                    </button>
                </form>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="px-4 py-3 font-medium">Part</th>
                            <th class="px-4 py-3 font-medium text-right">Qty</th>
                            <th class="px-4 py-3 font-medium text-right">Harga Saat Itu</th>
                            <th class="px-4 py-3 font-medium text-right">Subtotal</th>
                            @if($bolehUbahWo)
                                <th class="px-4 py-3 font-medium text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($detailPart as $dp)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="text-slate-900 dark:text-white">{{ $dp->nama_part }}</div>
                                    <div class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $dp->kode_part }}</div>
                                </td>
                                <td class="px-4 py-3 text-right font-mono">{{ $dp->qty }}</td>
                                <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($dp->harga_jual_saat_itu, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono font-semibold">Rp {{ number_format($dp->qty * $dp->harga_jual_saat_itu, 0, ',', '.') }}</td>
                                @if($bolehUbahWo)
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('wo.part.hapus', [$wo->id_wo, $dp->id_detail_part]) }}" data-confirm="Hapus suku cadang ini dan kembalikan stok?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="min-h-[34px] px-2.5 rounded-lg border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium hover:bg-red-50 dark:hover:bg-red-950/40">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $bolehUbahWo ? 5 : 4 }}" class="px-4 py-6 text-center text-slate-500 dark:text-slate-400">Belum ada suku cadang yang dipasang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
