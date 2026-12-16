<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SukuCadangController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Halaman Utama Publik
Route::get('/', function () {
    $antreanAktif = DB::table('v_antrean_aktif')->limit(20)->get();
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

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Kasir & Manajer
Route::middleware(['auth', 'peran:kasir,manajer'])->group(function () {
    Route::get('/dashboard', function () {
        $totalMotor      = DB::table('kendaraan')->count();
        $woAktif         = DB::table('v_antrean_aktif')->limit(25)->get();
        $pendapatanBulan = DB::table('work_order')
            ->where('status_wo', 'SELESAI')
            ->whereBetween('tanggal_selesai', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_biaya');

        return view('dashboard', compact('totalMotor', 'woAktif', 'pendapatanBulan'));
    })->name('dashboard');

    Route::resource('pelanggan', PelangganController::class)->except(['show']);
    Route::resource('kendaraan', KendaraanController::class)->except(['show']);
    Route::resource('suku-cadang', SukuCadangController::class)->except(['show']);
    Route::resource('mekanik', MekanikController::class)->except(['show']);

    // Halaman Laporan & Log Aktivitas
    Route::get('/laporan/komisi', [LaporanController::class, 'komisi'])->name('laporan.komisi');
    Route::get('/laporan/top-part', [LaporanController::class, 'topPart'])->name('laporan.top-part');
    Route::get('/laporan/pelanggan', [LaporanController::class, 'pelangganMasked'])->name('laporan.pelanggan');
    Route::get('/log-aktivitas', [LaporanController::class, 'logAktivitas'])->name('log.aktivitas');
});

// Area Ringkasan Laporan Manajer
Route::middleware(['auth', 'peran:manajer,kasir'])->group(function () {
    Route::get('/laporan', function () {
        $komisiMekanik   = DB::connection('laporan')->table('v_laporan_komisi_mekanik')->limit(50)->get();
        $topPart         = DB::connection('laporan')->table('v_top3_part_per_model')->limit(50)->get();
        $pendapatanTotal = DB::table('work_order')->where('status_wo', 'SELESAI')->sum('total_biaya');

        return view('dashboard', compact('komisiMekanik', 'topPart', 'pendapatanTotal'));
    })->name('laporan.index');
});

// Area Work Order (Kasir, Manajer, & Mekanik)
Route::middleware(['auth', 'peran:kasir,manajer,mekanik'])->group(function () {
    Route::get('/wo', [WorkOrderController::class, 'index'])->name('wo.index');
    Route::get('/wo/baru', [WorkOrderController::class, 'create'])->name('wo.create');
    Route::post('/wo', [WorkOrderController::class, 'store'])->name('wo.store');
    Route::post('/wo/ambil', [WorkOrderController::class, 'ambil'])->name('wo.ambil');

    Route::get('/wo/{id}', [WorkOrderController::class, 'show'])->name('wo.show');
    Route::post('/wo/{id}/jasa', [WorkOrderController::class, 'tambahJasa'])->name('wo.jasa');
    Route::post('/wo/{id}/part', [WorkOrderController::class, 'tambahPart'])->name('wo.part');
    Route::post('/wo/{id}/selesai', [WorkOrderController::class, 'selesaikan'])->name('wo.selesai');
});

// Area Portal Pelanggan
Route::middleware(['auth', 'peran:pelanggan'])->group(function () {
    Route::get('/portal-pelanggan', function () {
        $user   = auth()->user();
        $profil = DB::table('pelanggan')->where('user_id', $user->id)->first();

        if (! $profil) {
            return view('dashboard', [
                'profil'        => null,
                'motorSaya'     => collect(),
                'riwayatServis' => collect(),
                'pengingat'     => collect(),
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

        return view('dashboard', compact('profil', 'motorSaya', 'riwayatServis', 'pengingat'));
    })->name('portal.pelanggan');
});
