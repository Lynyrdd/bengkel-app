@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
    @if(auth()->user()->isPelanggan())
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Garasi Saya</h3>
                <p class="text-secondary mb-0">Halo, <span class="text-warning fw-semibold">{{ $profil->nama_pelanggan ?? auth()->user()->name }}</span> ({{ $profil->no_hp ?? '-' }})</p>
            </div>
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill font-mono">PELANGGAN</span>
        </div>

        <div class="row g-4 mb-4">
            @forelse($motorSaya ?? [] as $mtr)
                <div class="col-md-6">
                    <div class="card p-4 h-100 border-warning border-opacity-25">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge bg-warning text-dark font-mono fs-6 mb-2">{{ $mtr->no_polisi }}</span>
                                <h4 class="fw-bold mb-1">{{ $mtr->nama_merek }} {{ $mtr->nama_model }}</h4>
                                <div class="small text-secondary font-mono">No. Rangka: {{ $mtr->no_rangka }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small text-secondary">Odometer Terakhir</div>
                                <div class="fs-4 fw-bold font-mono text-info">{{ number_format($mtr->km_terakhir) }} km</div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card p-4 text-center text-secondary">
                        <i class="bi bi-bicycle fs-1 text-warning mb-2"></i>
                        <p class="mb-0">Belum ada unit motor yang tertaut dengan nomor HP Anda. Sebutkan nomor HP Anda ke Kasir saat registrasi servis.</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if(isset($pengingat) && $pengingat->isNotEmpty())
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-bell-fill text-warning me-2"></i>Jadwal Perawatan Berikutnya</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Plat Motor</th>
                                <th>Perawatan</th>
                                <th>Target Kilometer</th>
                                <th>Estimasi Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengingat as $p)
                                <tr>
                                    <td class="font-mono fw-bold">{{ $p->no_polisi }}</td>
                                    <td>{{ $p->nama_jasa }}</td>
                                    <td class="font-mono text-info">{{ $p->target_km ? number_format($p->target_km).' km' : '-' }}</td>
                                    <td class="font-mono">{{ $p->target_tanggal ?? '-' }}</td>
                                    <td><span class="badge bg-warning text-dark">{{ $p->status_pengingat }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-info me-2"></i>Riwayat Servis Motor</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Plat Motor</th>
                            <th>KM Masuk</th>
                            <th>Mekanik</th>
                            <th>Status</th>
                            <th class="text-end">Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatServis ?? [] as $rw)
                            <tr>
                                <td class="font-mono small">{{ $rw->tanggal_masuk }}</td>
                                <td class="font-mono fw-bold">{{ $rw->no_polisi }}</td>
                                <td class="font-mono">{{ number_format($rw->km_masuk) }} km</td>
                                <td>{{ $rw->nama_mekanik ?? 'Menunggu' }}</td>
                                <td>
                                    <span class="badge {{ $rw->status_wo === 'SELESAI' ? 'bg-success' : ($rw->status_wo === 'DIKERJAKAN' ? 'bg-info text-dark' : 'bg-secondary') }}">
                                        {{ $rw->status_wo }}
                                    </span>
                                </td>
                                <td class="text-end font-mono fw-bold text-warning">Rp {{ number_format($rw->total_biaya, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-3">Belum ada riwayat servis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif(auth()->user()->isManajer() && isset($komisiMekanik))
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Laporan Bengkel & Komisi</h3>
                <p class="text-secondary mb-0">Analitik performa mekanik dan pergerakan suku cadang motor</p>
            </div>
            <div class="card px-4 py-2 border-warning border-opacity-50">
                <small class="text-secondary">Akumulasi Omzet Servis</small>
                <div class="fs-5 fw-bold font-mono text-warning">Rp {{ number_format($pendapatanTotal ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3"><i class="bi bi-trophy-fill text-warning me-2"></i>Peringkat Komisi Mekanik</h5>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Mekanik</th>
                                    <th>Periode</th>
                                    <th class="text-end">Total Komisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($komisiMekanik as $km)
                                    <tr>
                                        <td><span class="badge bg-warning text-dark font-mono">#{{ $km->peringkat }}</span></td>
                                        <td class="fw-semibold">{{ $km->nama_mekanik }}</td>
                                        <td class="font-mono small">{{ $km->bulan }}/{{ $km->tahun }}</td>
                                        <td class="text-end font-mono text-success fw-bold">Rp {{ number_format($km->total_komisi, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card p-4 h-100">
                    <h5 class="fw-bold mb-3"><i class="bi bi-fire text-danger me-2"></i>Top 3 Suku Cadang per Motor</h5>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Model Motor</th>
                                    <th>Suku Cadang</th>
                                    <th class="text-end">Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topPart ?? [] as $tp)
                                    <tr>
                                        <td class="small fw-semibold text-info">{{ $tp->nama_model }}</td>
                                        <td class="small">{{ $tp->nama_part }}</td>
                                        <td class="text-end font-mono fw-bold">{{ $tp->total_terjual }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    @else
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Dashboard Operasional Bengkel</h3>
                <p class="text-secondary mb-0">Ringkasan aktivitas servis motor dan antrean pit-stop hari ini</p>
            </div>
            <a href="/wo/baru" class="btn btn-amber rounded-pill px-4 py-2">
                <i class="bi bi-plus-lg me-1"></i> Buat Work Order Baru
            </a>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card p-4">
                    <div class="small text-secondary mb-1">Total Motor Terdaftar</div>
                    <div class="fs-2 fw-bold font-mono text-info">{{ number_format($totalMotor ?? 0) }} <span class="fs-6 fw-normal text-secondary">Unit</span></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4">
                    <div class="small text-secondary mb-1">Antrean & Dikerjakan</div>
                    <div class="fs-2 fw-bold font-mono text-warning">{{ isset($woAktif) ? $woAktif->count() : 0 }} <span class="fs-6 fw-normal text-secondary">WO Aktif</span></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4">
                    <div class="small text-secondary mb-1">Pendapatan Bulan Ini</div>
                    <div class="fs-2 fw-bold font-mono text-success">Rp {{ number_format($pendapatanBulan ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-wrench-adjustable text-warning me-2"></i>Antrean Work Order Aktif</h5>
                <a href="/wo" class="btn btn-outline-warning btn-sm rounded-pill px-3">Kelola Semua WO &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Antrean</th>
                            <th>No. Polisi</th>
                            <th>Model Motor</th>
                            <th>Mekanik</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($woAktif ?? [] as $wo)
                            <tr>
                                <td><span class="badge bg-warning text-dark font-mono">#{{ $wo->nomor_antrean }}</span></td>
                                <td class="font-mono fw-bold">{{ $wo->no_polisi }}</td>
                                <td>{{ $wo->nama_model }}</td>
                                <td>{{ $wo->mekanik }}</td>
                                <td>
                                    <span class="badge {{ $wo->status_wo === 'DIKERJAKAN' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                        {{ $wo->status_wo }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada antrean aktif saat ini. Klik <b>Buat Work Order Baru</b> untuk mendaftarkan servis motor.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection