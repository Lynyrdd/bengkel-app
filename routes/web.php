<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JasaServisController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\MerekModelController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PengingatServisController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SukuCadangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Halaman Utama Publik
Route::get('/', function () {
    $antreanAktif = DB::table('v_antrean_aktif')->limit(10)->get();
    $jasaServis   = DB::table('jasa_servis')->orderBy('harga_jasa')->get();
    $totalMekanik = DB::table('mekanik')->where('status_aktif', 1)->count();

    return view('welcome', compact('antreanAktif', 'jasaServis', 'totalMekanik'));
})->name('home');

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

    Route::get('/register', [AuthController::class, 'formRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

// Logout & Kelola Akun Pribadi (Semua Peran)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Dashboard & Operasional Kasir + Manajer
Route::middleware(['auth', 'peran:kasir,manajer'])->group(function () {
    Route::get('/dashboard', function () {
        $antreanCount = DB::table('work_order')->where('status_wo', 'ANTRIAN')->count();
        $dikerjakanCount = DB::table('work_order')->where('status_wo', 'DIKERJAKAN')->count();
        $pendapatanBulan = DB::table('work_order')
            ->where('status_wo', 'SELESAI')
            ->whereBetween('tanggal_selesai', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_biaya');

        $woAktif = DB::table('v_antrean_aktif')->limit(15)->get();

        $pengingatJatuhTempo = DB::table('pengingat_servis as ps')
            ->join('kendaraan as k', 'ps.id_kendaraan', '=', 'k.id_kendaraan')
            ->join('jasa_servis as j', 'ps.id_jasa', '=', 'j.id_jasa')
            ->whereIn('ps.status_pengingat', ['MENUNGGU', 'TERKIRIM'])
            ->whereNotNull('ps.target_tanggal')
            ->where('ps.target_tanggal', '<=', now()->addDays(7)->toDateString())
            ->select('ps.*', 'k.no_polisi', 'j.nama_jasa')
            ->orderBy('ps.target_tanggal')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'antreanCount',
            'dikerjakanCount',
            'pendapatanBulan',
            'woAktif',
            'pengingatJatuhTempo'
        ));
    })->name('dashboard');

    Route::resource('pelanggan', PelangganController::class)->except(['show']);
    Route::resource('kendaraan', KendaraanController::class)->except(['show']);
    Route::get('/api/cari-kendaraan', [WorkOrderController::class, 'cariKendaraan'])->name('api.cari-kendaraan');
    Route::get('/api/cari-pelanggan', [PelangganController::class, 'cariPelanggan'])->name('api.cari-pelanggan');
    Route::get('/wo/baru', [WorkOrderController::class, 'create'])->name('wo.create');
    Route::post('/wo', [WorkOrderController::class, 'store'])->name('wo.store');

    // Pengingat Servis
    Route::get('/pengingat', [PengingatServisController::class, 'index'])->name('pengingat.index');
    Route::post('/pengingat/{id}/selesai', [PengingatServisController::class, 'tandaiSelesai'])->name('pengingat.selesai');
    Route::post('/pengingat/jalankan-event', [PengingatServisController::class, 'jalankanEvent'])->name('pengingat.event');
});

// Master Katalog, SDM, Laporan Analitik & Audit Log (Khusus Manajer)
Route::middleware(['auth', 'peran:manajer'])->group(function () {
    Route::get('/laporan', fn () => redirect()->route('dashboard'))->name('laporan.index');

    // Laporan & Log Aktivitas
    Route::get('/laporan/komisi', [LaporanController::class, 'komisi'])->name('laporan.komisi');
    Route::get('/laporan/top-part', [LaporanController::class, 'topPart'])->name('laporan.top-part');
    Route::get('/laporan/kategori-induk', [LaporanController::class, 'kategoriInduk'])->name('laporan.kategori-induk');
    Route::get('/laporan/selang-servis', [LaporanController::class, 'selangServis'])->name('laporan.selang-servis');
    Route::get('/log-aktivitas', [LaporanController::class, 'logAktivitas'])->name('log.aktivitas');

    Route::resource('suku-cadang', SukuCadangController::class)->except(['show']);
    Route::post('/suku-cadang/{suku_cadang}/restock', [SukuCadangController::class, 'restock'])->name('suku-cadang.restock');
    Route::resource('mekanik', MekanikController::class)->except(['show']);
    Route::resource('jasa-servis', JasaServisController::class)->except(['show'])->parameters(['jasa-servis' => 'jasaServis']);

    Route::get('/merek-model', [MerekModelController::class, 'index'])->name('merek-model.index');
    Route::post('/merek', [MerekModelController::class, 'storeMerek'])->name('merek.store');
    Route::put('/merek/{merek}', [MerekModelController::class, 'updateMerek'])->name('merek.update');
    Route::delete('/merek/{merek}', [MerekModelController::class, 'destroyMerek'])->name('merek.destroy');
    Route::post('/model', [MerekModelController::class, 'storeModel'])->name('model.store');
    Route::put('/model/{model}', [MerekModelController::class, 'updateModel'])->name('model.update');
    Route::delete('/model/{model}', [MerekModelController::class, 'destroyModel'])->name('model.destroy');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// Area Work Order (Kasir, Manajer, & Mekanik)
Route::middleware(['auth', 'peran:kasir,manajer,mekanik'])->group(function () {
    Route::get('/wo', [WorkOrderController::class, 'index'])->name('wo.index');
    Route::post('/wo/ambil', [WorkOrderController::class, 'ambil'])->name('wo.ambil');

    Route::get('/wo/{id}', [WorkOrderController::class, 'show'])->name('wo.show');
    Route::get('/wo/{id}/nota', [WorkOrderController::class, 'nota'])->name('wo.nota');
    Route::post('/wo/{id}/jasa', [WorkOrderController::class, 'tambahJasa'])->name('wo.jasa');
    Route::delete('/wo/{id}/jasa/{detailId}', [WorkOrderController::class, 'hapusJasa'])->name('wo.jasa.hapus');
    Route::post('/wo/{id}/part', [WorkOrderController::class, 'tambahPart'])->name('wo.part');
    Route::delete('/wo/{id}/part/{detailId}', [WorkOrderController::class, 'hapusPart'])->name('wo.part.hapus');
    Route::post('/wo/{id}/selesai', [WorkOrderController::class, 'selesaikan'])->name('wo.selesai');
    Route::post('/wo/{id}/batal', [WorkOrderController::class, 'batalkan'])->name('wo.batal');
});

// Area Portal Pelanggan
Route::middleware(['auth', 'peran:pelanggan'])->group(function () {
    Route::get('/portal-pelanggan', function () {
        $user   = auth()->user();
        $profil = DB::table('pelanggan')->where('user_id', $user->id)->first();
        $daftarModel = \App\Models\ModelKendaraan::with('merek')->get()
            ->sortBy(fn ($m) => ($m->merek->nama_merek ?? '') . ' ' . $m->nama_model);

        if (! $profil) {
            return view('dashboard', [
                'profil'        => null,
                'motorSaya'     => collect(),
                'riwayatServis' => collect(),
                'pengingat'     => collect(),
                'daftarModel'   => $daftarModel,
            ]);
        }

        $motorSaya = DB::table('kendaraan')
            ->join('model_kendaraan', 'kendaraan.id_model', '=', 'model_kendaraan.id_model')
            ->join('merek_kendaraan', 'model_kendaraan.id_merek', '=', 'merek_kendaraan.id_merek')
            ->where('kendaraan.id_pelanggan', $profil->id_pelanggan)
            ->select('kendaraan.*', 'model_kendaraan.nama_model', 'merek_kendaraan.nama_merek')
            ->get();

        $riwayatServis = DB::table('work_order')
            ->join('kendaraan', 'work_order.id_kendaraan', '=', 'kendaraan.id_kendaraan')
            ->leftJoin('mekanik', 'work_order.id_mekanik', '=', 'mekanik.id_mekanik')
            ->where('kendaraan.id_pelanggan', $profil->id_pelanggan)
            ->select('work_order.*', 'kendaraan.no_polisi', 'mekanik.nama_mekanik')
            ->orderByDesc('work_order.tanggal_masuk')
            ->limit(20)
            ->get();

        $pengingat = DB::table('pengingat_servis')
            ->join('kendaraan', 'pengingat_servis.id_kendaraan', '=', 'kendaraan.id_kendaraan')
            ->join('jasa_servis', 'pengingat_servis.id_jasa', '=', 'jasa_servis.id_jasa')
            ->where('kendaraan.id_pelanggan', $profil->id_pelanggan)
            ->select('pengingat_servis.*', 'kendaraan.no_polisi', 'jasa_servis.nama_jasa')
            ->limit(20)
            ->get();

        return view('dashboard', compact('profil', 'motorSaya', 'riwayatServis', 'pengingat', 'daftarModel'));
    })->name('portal.pelanggan');

    Route::post('/portal-pelanggan/kendaraan', function (\Illuminate\Http\Request $request) {
        $user = $request->user();
        $profil = \App\Models\Pelanggan::where('user_id', $user->id)->first();

        if (! $profil) {
            return back()->with('galat', 'Profil pelanggan tidak ditemukan.');
        }

        $data = $request->validate([
            'id_model'    => ['required', 'integer', 'exists:model_kendaraan,id_model'],
            'no_polisi'   => ['required', 'string', 'max:15', 'unique:kendaraan,no_polisi'],
            'no_rangka'   => ['required', 'string', 'max:50', 'unique:kendaraan,no_rangka'],
            'km_terakhir' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $kendaraan = \App\Models\Kendaraan::create([
                'id_pelanggan' => $profil->id_pelanggan,
                'id_model'     => $data['id_model'],
                'no_polisi'    => strtoupper(trim($data['no_polisi'])),
                'no_rangka'    => strtoupper(trim($data['no_rangka'])),
                'km_terakhir'  => $data['km_terakhir'],
            ]);
            \App\Support\CatatLog::aksi(0, null, 'PORTAL_KENDARAAN', "Pelanggan tambah motor {$kendaraan->no_polisi} (KM {$kendaraan->km_terakhir})");
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withInput()->with('galat', \App\Support\PesanDb::dari($e));
        }

        return back()->with('sukses', 'Kendaraan berhasil ditambahkan ke garasi Anda.');
    })->name('portal.kendaraan.store');

    Route::put('/portal-pelanggan/kendaraan/{id}', function (\Illuminate\Http\Request $request, int $id) {
        $profil = \App\Models\Pelanggan::where('user_id', $request->user()->id)->firstOrFail();
        $kendaraan = \App\Models\Kendaraan::where('id_kendaraan', $id)->firstOrFail();

        if ((int) $kendaraan->id_pelanggan !== (int) $profil->id_pelanggan) {
            abort(403, 'Anda tidak berhak mengubah data kendaraan ini.');
        }

        $minKm = $kendaraan->workOrder()->exists() ? (int) $kendaraan->km_terakhir : 0;

        $data = $request->validate([
            'id_model'    => ['required', 'integer', 'exists:model_kendaraan,id_model'],
            'no_polisi'   => [
                'required',
                'string',
                'max:15',
                \Illuminate\Validation\Rule::unique('kendaraan', 'no_polisi')->ignore($kendaraan->id_kendaraan, 'id_kendaraan'),
            ],
            'no_rangka'   => [
                'required',
                'string',
                'max:50',
                \Illuminate\Validation\Rule::unique('kendaraan', 'no_rangka')->ignore($kendaraan->id_kendaraan, 'id_kendaraan'),
            ],
            'km_terakhir' => ['required', 'integer', "min:{$minKm}"],
        ]);

        try {
            $kendaraan->update([
                'id_model'    => $data['id_model'],
                'no_polisi'   => strtoupper(trim($data['no_polisi'])),
                'no_rangka'   => strtoupper(trim($data['no_rangka'])),
                'km_terakhir' => $data['km_terakhir'],
            ]);
            \App\Support\CatatLog::aksi(0, null, 'PORTAL_KENDARAAN', "Pelanggan ubah motor {$kendaraan->no_polisi} (KM {$kendaraan->km_terakhir})");
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withInput()->with('galat', \App\Support\PesanDb::dari($e));
        }

        return back()->with('sukses', 'Data kendaraan berhasil diperbarui.');
    })->name('portal.kendaraan.update');

    Route::delete('/portal-pelanggan/kendaraan/{id}', function (\Illuminate\Http\Request $request, int $id) {
        $profil = \App\Models\Pelanggan::where('user_id', $request->user()->id)->firstOrFail();
        $kendaraan = \App\Models\Kendaraan::where('id_kendaraan', $id)->firstOrFail();

        if ((int) $kendaraan->id_pelanggan !== (int) $profil->id_pelanggan) {
            abort(403, 'Anda tidak berhak menghapus data kendaraan ini.');
        }

        try {
            $noPol = $kendaraan->no_polisi;
            $kendaraan->delete();
            \App\Support\CatatLog::aksi(0, null, 'PORTAL_KENDARAAN', "Pelanggan hapus motor {$noPol}");
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('galat', 'Kendaraan tidak dapat dihapus karena sudah memiliki riwayat servis.');
        }

        return back()->with('sukses', 'Kendaraan berhasil dihapus dari garasi Anda.');
    })->name('portal.kendaraan.destroy');

    Route::get('/portal-pelanggan/wo/{id}', function (\Illuminate\Http\Request $request, int $id) {
        $profil = \App\Models\Pelanggan::where('user_id', $request->user()->id)->firstOrFail();
        $wo = \App\Models\WorkOrder::with(['kendaraan.modelKendaraan.merek', 'kendaraan.pelanggan', 'mekanik'])
            ->findOrFail($id);

        if ((int) $wo->kendaraan?->id_pelanggan !== (int) $profil->id_pelanggan) {
            abort(403, 'Anda tidak berhak melihat nota Work Order ini.');
        }

        $detailJasa = DB::table('detail_wo_jasa')
            ->join('jasa_servis', 'detail_wo_jasa.id_jasa', '=', 'jasa_servis.id_jasa')
            ->where('detail_wo_jasa.id_wo', $id)
            ->select('detail_wo_jasa.*', 'jasa_servis.kode_jasa', 'jasa_servis.nama_jasa')
            ->get();

        $detailPart = DB::table('detail_wo_suku_cadang')
            ->join('suku_cadang', 'detail_wo_suku_cadang.id_suku_cadang', '=', 'suku_cadang.id_suku_cadang')
            ->where('detail_wo_suku_cadang.id_wo', $id)
            ->select('detail_wo_suku_cadang.*', 'suku_cadang.kode_part', 'suku_cadang.nama_part')
            ->get();

        return view('wo.nota', compact('wo', 'detailJasa', 'detailPart'));
    })->name('portal.wo.nota');
});
