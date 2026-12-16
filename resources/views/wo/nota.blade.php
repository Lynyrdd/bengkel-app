@extends('layouts.app')

@section('judul', 'Nota Servis #' . $wo->nomor_antrean)

@section('isi')
    @php
        $subtotalJasa = $detailJasa->sum('harga_jasa_saat_itu');
        $subtotalPart = $detailPart->sum(fn ($dp) => $dp->qty * $dp->harga_jual_saat_itu);
    @endphp

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ auth()->user()->isPelanggan() ? route('portal.pelanggan') : route('wo.show', $wo->id_wo) }}"
           class="min-h-[40px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-sm font-medium inline-flex items-center">
            Kembali
        </a>
        <button type="button" onclick="window.print()" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors">
            Cetak Nota
        </button>
    </div>

    <div class="print-sheet max-w-3xl mx-auto rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 sm:p-8 card-elevated">
        <!-- Kop Nota -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-start gap-3">
                <span class="w-10 h-10 rounded-xl bg-blue-800 text-white flex items-center justify-center shrink-0 print:border print:border-slate-300">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 01-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 11-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 016.336-4.486l-3.276 3.276a3.004 3.004 0 002.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">MotoX Service Center</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Nota Rincian Servis &amp; Suku Cadang</p>
                </div>
            </div>
            <div class="sm:text-right">
                <div class="font-mono text-sm font-bold text-slate-900 dark:text-white">INV-WO-{{ str_pad((string) $wo->id_wo, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="font-mono text-xs text-slate-500 dark:text-slate-400 mt-0.5">Antrean #{{ $wo->nomor_antrean }} &middot; {{ $wo->status_wo }}</div>
                <div class="font-mono text-xs text-slate-500 dark:text-slate-400">Masuk: {{ $wo->tanggal_masuk }}</div>
                @if($wo->tanggal_selesai)
                    <div class="font-mono text-xs text-slate-500 dark:text-slate-400">Selesai: {{ $wo->tanggal_selesai }}</div>
                @endif
            </div>
        </div>

        <!-- Info Pelanggan & Kendaraan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 py-5 border-b border-slate-200 dark:border-slate-700 text-sm">
            <div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Pelanggan</div>
                <div class="font-medium text-slate-900 dark:text-white mt-0.5">{{ $wo->kendaraan->pelanggan->nama_pelanggan ?? '-' }}</div>
                <div class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $wo->kendaraan->pelanggan->no_hp ?? '' }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Kendaraan</div>
                <div class="font-mono font-semibold text-slate-900 dark:text-white mt-0.5">{{ $wo->kendaraan->no_polisi ?? '-' }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">
                    {{ $wo->kendaraan->modelKendaraan->merek->nama_merek ?? '' }} {{ $wo->kendaraan->modelKendaraan->nama_model ?? '' }}
                </div>
            </div>
            <div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Mekanik &amp; Odometer</div>
                <div class="font-medium text-slate-900 dark:text-white mt-0.5">{{ $wo->mekanik->nama_mekanik ?? 'Belum diambil' }}</div>
                <div class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ number_format($wo->km_masuk, 0, ',', '.') }} km</div>
            </div>
        </div>

        <!-- Rincian Jasa -->
        <div class="py-5 border-b border-slate-200 dark:border-slate-700">
            <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-3">Jasa Servis</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="py-2 font-medium">Kode</th>
                            <th class="py-2 font-medium">Layanan</th>
                            <th class="py-2 font-medium text-right">Biaya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                        @forelse($detailJasa as $dj)
                            <tr>
                                <td class="py-2.5 font-mono text-xs text-slate-500">{{ $dj->kode_jasa }}</td>
                                <td class="py-2.5">{{ $dj->nama_jasa }}</td>
                                <td class="py-2.5 text-right font-mono">Rp {{ number_format($dj->harga_jasa_saat_itu, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-3 text-slate-500 text-xs">Tidak ada item jasa servis.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rincian Suku Cadang -->
        <div class="py-5 border-b border-slate-200 dark:border-slate-700">
            <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-3">Suku Cadang</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="py-2 font-medium">Suku Cadang</th>
                            <th class="py-2 font-medium text-right">Qty</th>
                            <th class="py-2 font-medium text-right">Harga</th>
                            <th class="py-2 font-medium text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                        @forelse($detailPart as $dp)
                            <tr>
                                <td class="py-2.5">
                                    <div>{{ $dp->nama_part }}</div>
                                    <div class="font-mono text-xs text-slate-500">{{ $dp->kode_part }}</div>
                                </td>
                                <td class="py-2.5 text-right font-mono">{{ $dp->qty }}</td>
                                <td class="py-2.5 text-right font-mono">Rp {{ number_format($dp->harga_jual_saat_itu, 0, ',', '.') }}</td>
                                <td class="py-2.5 text-right font-mono font-semibold">Rp {{ number_format($dp->qty * $dp->harga_jual_saat_itu, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-3 text-slate-500 text-xs">Tidak ada suku cadang yang dipasang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Ringkasan Tagihan -->
        <div class="pt-5 space-y-2 text-sm">
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-300">
                <span>Subtotal Jasa Servis</span>
                <span class="font-mono">Rp {{ number_format($subtotalJasa, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-300">
                <span>Subtotal Suku Cadang</span>
                <span class="font-mono">Rp {{ number_format($subtotalPart, 0, ',', '.') }}</span>
            </div>
            <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <span class="font-semibold text-slate-900 dark:text-white">Total Tagihan</span>
                <span class="font-mono text-2xl font-bold text-blue-700 dark:text-blue-400">
                    Rp {{ number_format($wo->total_biaya, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <!-- Area Tanda Tangan (tampil rapi saat cetak) -->
        <div class="mt-8 pt-6 border-t border-dashed border-slate-200 dark:border-slate-700 grid grid-cols-2 gap-6 text-center text-xs text-slate-500 dark:text-slate-400">
            <div>
                <div>Penerima / Pelanggan</div>
                <div class="mt-12 border-t border-slate-300 dark:border-slate-600 pt-1.5 font-medium text-slate-700 dark:text-slate-300">
                    {{ $wo->kendaraan->pelanggan->nama_pelanggan ?? 'Pelanggan' }}
                </div>
            </div>
            <div>
                <div>Hormat Kami,</div>
                <div class="mt-12 border-t border-slate-300 dark:border-slate-600 pt-1.5 font-medium text-slate-700 dark:text-slate-300">
                    MotoX Service Center
                </div>
            </div>
        </div>
    </div>
@endsection
