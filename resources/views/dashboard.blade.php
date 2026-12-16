@extends('layouts.app')

@section('judul', auth()->user()->isPelanggan() ? 'Garasi Saya' : 'Ringkasan Operasional')

@section('isi')
    @if(auth()->user()->isPelanggan())
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Garasi Saya</h2>
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    Pemilik: <span class="font-semibold">{{ $profil->nama_pelanggan ?? auth()->user()->name }}</span>
                    <span class="font-mono text-xs text-slate-500 dark:text-slate-400">({{ auth()->user()->email }})</span>
                    @if($profil?->no_hp)
                        <span class="font-mono text-slate-500 dark:text-slate-400">&middot; {{ $profil->no_hp }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            @forelse($motorSaya ?? [] as $mtr)
                <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated flex flex-col justify-between gap-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span class="inline-block font-mono text-xs font-semibold px-2.5 py-1 rounded-lg bg-blue-50 text-blue-800 dark:bg-blue-950 dark:text-blue-300 mb-2">
                                {{ $mtr->no_polisi }}
                            </span>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $mtr->nama_merek }} {{ $mtr->nama_model }}</h3>
                            <p class="font-mono text-xs text-slate-500 dark:text-slate-400 mt-1">Rangka: {{ $mtr->no_rangka }}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Odometer terakhir</div>
                            <div class="font-mono text-lg font-bold text-slate-900 dark:text-white">{{ number_format($mtr->km_terakhir, 0, ',', '.') }} km</div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2">
                        <button type="button"
                            onclick="bukaModalEditMotor({{ $mtr->id_kendaraan }}, {{ $mtr->id_model }}, @js($mtr->no_polisi), @js($mtr->no_rangka), {{ (int) $mtr->km_terakhir }})"
                            class="min-h-[38px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-medium transition-colors">
                            Ubah
                        </button>
                        <form method="POST" action="{{ route('portal.kendaraan.destroy', $mtr->id_kendaraan) }}" data-confirm="Hapus kendaraan {{ $mtr->no_polisi }} dari garasi Anda?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-[38px] px-3.5 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 hover:bg-red-50 dark:hover:bg-red-950/40 text-xs font-medium transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 text-center text-sm text-slate-600 dark:text-slate-300">
                    Belum ada unit kendaraan di garasi Anda. Tambahkan data kendaraan Anda melalui formulir di bawah ini.
                </div>
            @endforelse
        </div>

        @if($profil)
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated mb-6">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white mb-4">Tambah Kendaraan Saya</h3>
                <form method="POST" action="{{ route('portal.kendaraan.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    @csrf
                    <div>
                        <label for="id_model" class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1">Model Motor</label>
                        <select id="id_model" name="id_model" required class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                            <option value="">Pilih model...</option>
                            @foreach($daftarModel ?? [] as $m)
                                <option value="{{ $m->id_model }}" {{ (string) old('id_model') === (string) $m->id_model ? 'selected' : '' }}>
                                    {{ $m->merek->nama_merek ?? '' }} {{ $m->nama_model }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="no_polisi" class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1">Nomor Polisi</label>
                        <input id="no_polisi" name="no_polisi" type="text" required value="{{ old('no_polisi') }}" placeholder="BM 1234 XY"
                            class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                    </div>
                    <div>
                        <label for="no_rangka" class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1">Nomor Rangka</label>
                        <input id="no_rangka" name="no_rangka" type="text" required value="{{ old('no_rangka') }}" placeholder="MH1JM..."
                            class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                    </div>
                    <div>
                        <label for="km_terakhir" class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1">KM Saat Ini</label>
                        <input id="km_terakhir" name="km_terakhir" type="number" min="0" required value="{{ old('km_terakhir', 0) }}"
                            class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                    </div>
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors">
                        Tambah Motor
                    </button>
                </form>
            </div>
        @endif

        <!-- Modal Edit Motor Pelanggan -->
        <div id="edit-motor-modal" role="dialog" aria-modal="true" aria-labelledby="edit-motor-title" class="fixed inset-0 z-[300] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div class="w-full max-w-lg rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <h2 id="edit-motor-title" class="text-base font-semibold text-slate-900 dark:text-white">Ubah Data Kendaraan</h2>
                    <button type="button" onclick="tutupModalEditMotor()" aria-label="Tutup modal" class="min-w-[36px] min-h-[36px] rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <form id="edit-motor-form" method="POST" action="" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="edit_id_model" class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1">Model Motor</label>
                        <select id="edit_id_model" name="id_model" required class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                            @foreach($daftarModel ?? [] as $m)
                                <option value="{{ $m->id_model }}">{{ $m->merek->nama_merek ?? '' }} {{ $m->nama_model }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="edit_no_polisi" class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1">Nomor Polisi</label>
                            <input id="edit_no_polisi" name="no_polisi" type="text" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                        </div>
                        <div>
                            <label for="edit_km_terakhir" class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1">KM Terakhir</label>
                            <input id="edit_km_terakhir" name="km_terakhir" type="number" min="0" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                        </div>
                    </div>
                    <div>
                        <label for="edit_no_rangka" class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1">Nomor Rangka</label>
                        <input id="edit_no_rangka" name="no_rangka" type="text" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono">
                    </div>
                    <div class="pt-2 flex justify-end gap-2.5">
                        <button type="button" onclick="tutupModalEditMotor()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-medium">Batal</button>
                        <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function bukaModalEditMotor(id, idModel, noPolisi, noRangka, kmTerakhir) {
                const modal = document.getElementById('edit-motor-modal');
                const form = document.getElementById('edit-motor-form');
                const select = document.getElementById('edit_id_model');
                form.action = '/portal-pelanggan/kendaraan/' + id;
                select.value = String(idModel);
                const triggerLabel = select.closest('.mx-select-wrapper')?.querySelector('.mx-select-trigger span');
                if (triggerLabel && select.selectedIndex >= 0) {
                    triggerLabel.textContent = select.options[select.selectedIndex].text;
                }
                document.getElementById('edit_no_polisi').value = noPolisi;
                document.getElementById('edit_no_rangka').value = noRangka;
                document.getElementById('edit_km_terakhir').value = kmTerakhir;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function tutupModalEditMotor() {
                const modal = document.getElementById('edit-motor-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') tutupModalEditMotor();
            });
            document.getElementById('edit-motor-modal')?.addEventListener('click', (e) => {
                if (e.target.id === 'edit-motor-modal') tutupModalEditMotor();
            });
        </script>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">Jadwal Pengingat Servis</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3 font-medium">Motor &amp; Jasa</th>
                                <th class="px-4 py-3 font-medium">Target</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @forelse($pengingat ?? [] as $p)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-mono text-xs font-semibold">{{ $p->no_polisi }}</div>
                                        <div class="text-slate-700 dark:text-slate-200">{{ $p->nama_jasa }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-600 dark:text-slate-300">
                                        <div>{{ $p->target_km ? number_format($p->target_km, 0, ',', '.') . ' km' : '-' }}</div>
                                        <div>{{ $p->target_tanggal ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded-lg text-xs font-medium {{ $p->status_pengingat === 'TERKIRIM' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : ($p->status_pengingat === 'SELESAI' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200') }}">
                                            {{ $p->status_pengingat }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-slate-500 dark:text-slate-400">Belum ada pengingat servis terjadwal.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-7 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">Riwayat Servis Kendaraan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3 font-medium">Tanggal</th>
                                <th class="px-4 py-3 font-medium">No. Polisi</th>
                                <th class="px-4 py-3 font-medium">Mekanik</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 font-medium text-right">Biaya</th>
                                <th class="px-4 py-3 font-medium text-right">Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @forelse($riwayatServis ?? [] as $rw)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs">{{ $rw->tanggal_masuk }}</td>
                                    <td class="px-4 py-3 font-mono font-semibold">{{ $rw->no_polisi }}</td>
                                    <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $rw->nama_mekanik ?? 'Menunggu' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded-lg text-xs font-medium {{ $rw->status_wo === 'SELESAI' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300' }}">
                                            {{ $rw->status_wo }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">Rp {{ number_format($rw->total_biaya, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('portal.wo.nota', $rw->id_wo) }}" class="min-h-[34px] px-3 rounded-lg border border-slate-300 dark:border-slate-600 text-xs font-medium inline-flex items-center hover:bg-slate-100 dark:hover:bg-slate-700">
                                            Rincian
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-slate-500 dark:text-slate-400">Belum ada riwayat transaksi servis.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <!-- KPI Cards (Real DB counts) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated">
                <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Antrean Menunggu</div>
                <div class="mt-2 font-mono text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($antreanCount ?? 0, 0, ',', '.') }}</div>
                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">Status ANTRIAN</div>
            </div>
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated">
                <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Sedang Dikerjakan</div>
                <div class="mt-2 font-mono text-2xl font-bold text-blue-700 dark:text-blue-400">{{ number_format($dikerjakanCount ?? 0, 0, ',', '.') }}</div>
                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">Status DIKERJAKAN</div>
            </div>
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated">
                <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Pendapatan Bulan Ini</div>
                <div class="mt-2 font-mono text-2xl font-bold text-slate-900 dark:text-white">Rp {{ number_format($pendapatanBulan ?? 0, 0, ',', '.') }}</div>
                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">WO berstatus SELESAI</div>
            </div>
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated flex flex-col justify-between">
                <div>
                    <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Aksi Cepat</div>
                    <div class="mt-1 text-sm text-slate-700 dark:text-slate-300">Daftarkan unit masuk ke antrean bengkel.</div>
                </div>
                <a href="{{ route('wo.create') }}" class="mt-3 min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm flex items-center justify-center transition-colors">
                    Buat Work Order
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Active Queue -->
            <div class="lg:col-span-7 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Papan Antrean Aktif</h2>
                    <a href="{{ route('wo.index') }}" class="text-sm font-medium text-blue-700 dark:text-blue-400 hover:underline">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3 font-medium">Antrean</th>
                                <th class="px-4 py-3 font-medium">No. Polisi</th>
                                <th class="px-4 py-3 font-medium">Mekanik</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @forelse($woAktif ?? [] as $wo)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                                    <td class="px-4 py-3 font-mono font-semibold">
                                        <a href="{{ route('wo.show', $wo->id_wo) }}" class="text-blue-700 dark:text-blue-400 hover:underline">#{{ $wo->nomor_antrean }}</a>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-mono font-medium">{{ $wo->no_polisi }}</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $wo->nama_model }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $wo->mekanik }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded-lg text-xs font-medium {{ $wo->status_wo === 'DIKERJAKAN' ? 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200' }}">
                                            {{ $wo->status_wo }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada antrean aktif. Klik "Buat Work Order" untuk mendaftarkan servis baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Due Reminders (<= 7 days) -->
            <div class="lg:col-span-5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Pengingat Jatuh Tempo (&le; 7 Hari)</h2>
                    <a href="{{ route('pengingat.index') }}" class="text-sm font-medium text-blue-700 dark:text-blue-400 hover:underline">Kelola</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3 font-medium">Kendaraan</th>
                                <th class="px-4 py-3 font-medium">Target</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @forelse($pengingatJatuhTempo ?? [] as $p)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-mono font-semibold text-xs">{{ $p->no_polisi }}</div>
                                        <div class="text-slate-700 dark:text-slate-300">{{ $p->nama_jasa }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs">{{ $p->target_tanggal }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded-lg text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                            {{ $p->status_pengingat }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                        Tidak ada pengingat servis yang jatuh tempo dalam 7 hari ke depan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
