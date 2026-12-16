<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function komisi(Request $request)
    {
        $daftarTahun = DB::table('work_order')
            ->where('status_wo', 'SELESAI')
            ->whereNotNull('tanggal_selesai')
            ->selectRaw('DISTINCT YEAR(tanggal_selesai) AS tahun')
            ->orderByDesc('tahun')
            ->pluck('tahun');

        $bulan = (int) ($request->query('bulan') ?: now()->month);
        $tahun = (int) ($request->query('tahun') ?: ($daftarTahun->first() ?? now()->year));

        $rows = DB::select("
            SELECT
                m.id_mekanik,
                m.nama_mekanik,
                ? AS bulan,
                ? AS tahun,
                fn_hitung_komisi_mekanik(m.id_mekanik, ?, ?) AS total_komisi,
                RANK() OVER (ORDER BY fn_hitung_komisi_mekanik(m.id_mekanik, ?, ?) DESC) AS peringkat
            FROM mekanik m
            ORDER BY peringkat ASC, m.nama_mekanik ASC
        ", [$bulan, $tahun, $bulan, $tahun, $bulan, $tahun]);

        $komisi = new \Illuminate\Pagination\LengthAwarePaginator(
            $rows,
            count($rows),
            15,
            1,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $totalKomisi = collect($rows)->sum('total_komisi');

        return view('laporan.komisi', compact('komisi', 'totalKomisi', 'bulan', 'tahun', 'daftarTahun'));
    }

    public function topPart(Request $request)
    {
        $namaModel = trim((string) $request->query('nama_model', ''));

        $query = DB::table('v_top3_part_per_model');

        if ($namaModel !== '') {
            $query->where('nama_model', $namaModel);
        }

        $topPart = $query
            ->orderBy('nama_model')
            ->orderBy('ranking')
            ->simplePaginate(15)
            ->withQueryString();

        $daftarModel = DB::table('model_kendaraan')
            ->select('nama_model')
            ->distinct()
            ->orderBy('nama_model')
            ->pluck('nama_model');

        return view('laporan.top-part', compact('topPart', 'namaModel', 'daftarModel'));
    }

    public function kategoriInduk()
    {
        $rekap = DB::select("
            WITH RECURSIVE kategori_tree AS (
                SELECT
                    id_kategori,
                    id_kategori AS id_induk_akar,
                    nama_kategori AS nama_kategori_induk
                FROM kategori_suku_cadang
                WHERE id_induk IS NULL

                UNION ALL

                SELECT
                    c.id_kategori,
                    kt.id_induk_akar,
                    kt.nama_kategori_induk
                FROM kategori_suku_cadang c
                JOIN kategori_tree kt ON c.id_induk = kt.id_kategori
            )
            SELECT
                kt.id_induk_akar,
                kt.nama_kategori_induk,
                COALESCE(SUM(dp.qty), 0) AS total_qty,
                COALESCE(SUM(dp.qty * dp.harga_jual_saat_itu), 0) AS total_omzet
            FROM kategori_tree kt
            LEFT JOIN suku_cadang sc ON sc.id_kategori = kt.id_kategori
            LEFT JOIN detail_wo_suku_cadang dp ON dp.id_suku_cadang = sc.id_suku_cadang
            LEFT JOIN work_order wo ON wo.id_wo = dp.id_wo AND wo.status_wo = 'SELESAI'
            GROUP BY kt.id_induk_akar, kt.nama_kategori_induk
            ORDER BY total_omzet DESC, kt.nama_kategori_induk ASC
        ");

        return view('laporan.kategori-induk', compact('rekap'));
    }

    public function selangServis(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $sub = DB::table('work_order as wo')
            ->join('kendaraan as k', 'wo.id_kendaraan', '=', 'k.id_kendaraan')
            ->join('model_kendaraan as mk', 'k.id_model', '=', 'mk.id_model')
            ->where('wo.status_wo', 'SELESAI')
            ->selectRaw("
                wo.id_kendaraan,
                k.no_polisi,
                mk.nama_model,
                wo.tanggal_masuk,
                wo.km_masuk,
                DATEDIFF(wo.tanggal_masuk, LAG(wo.tanggal_masuk) OVER (PARTITION BY wo.id_kendaraan ORDER BY wo.tanggal_masuk, wo.id_wo)) AS selang_hari,
                (wo.km_masuk - LAG(wo.km_masuk) OVER (PARTITION BY wo.id_kendaraan ORDER BY wo.tanggal_masuk, wo.id_wo)) AS selang_km
            ");

        $query = DB::query()
            ->fromSub($sub, 's')
            ->selectRaw("
                s.id_kendaraan,
                s.no_polisi,
                s.nama_model,
                COUNT(*) AS jumlah_servis,
                ROUND(AVG(s.selang_hari), 1) AS rata_selang_hari,
                ROUND(AVG(s.selang_km), 0) AS rata_selang_km
            ")
            ->groupBy('s.id_kendaraan', 's.no_polisi', 's.nama_model')
            ->havingRaw('COUNT(*) >= 2')
            ->orderByDesc('jumlah_servis');

        if ($q !== '') {
            $query->where('s.no_polisi', 'like', "%{$q}%");
        }

        $selang = $query->simplePaginate(15)->withQueryString();

        return view('laporan.selang-servis', compact('selang', 'q'));
    }

    public function pelangganMasked(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $query = DB::table('v_pelanggan_masked');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_pelanggan', 'like', "%{$q}%")
                    ->orWhere('alamat', 'like', "%{$q}%")
                    ->orWhere('no_hp_disamarkan', 'like', "%{$q}%");
            });
        }

        $pelanggan = $query
            ->orderByDesc('id_pelanggan')
            ->simplePaginate(15)
            ->withQueryString();

        return view('laporan.pelanggan', compact('pelanggan', 'q'));
    }

    public function logAktivitas(Request $request)
    {
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');
        $idWo = $request->query('id_wo');

        $query = DB::table('log_aktivitas_wo')->orderByDesc('id_log');

        if ($dari) {
            $query->where('waktu_log', '>=', $dari . ' 00:00:00');
        }

        if ($sampai) {
            $query->where('waktu_log', '<=', $sampai . ' 23:59:59');
        }

        if ($idWo) {
            $query->where('id_wo', (int) $idWo);
        }

        $logs = $query->simplePaginate(15)->withQueryString();

        return view('laporan.log', compact('logs', 'dari', 'sampai', 'idWo'));
    }
}
