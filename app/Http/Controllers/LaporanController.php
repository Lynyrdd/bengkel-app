<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $komisi = DB::connection('laporan')
            ->table('v_laporan_komisi_mekanik')
            ->limit(15)
            ->get();

        $topPart = DB::connection('laporan')
            ->table('v_top3_part_per_model')
            ->limit(21)
            ->get();

        $totalOmzet = DB::connection('laporan')
            ->table('v_laporan_komisi_mekanik')
            ->sum('total_omzet');

        return view('laporan.index', compact('komisi', 'topPart', 'totalOmzet'));
    }

    public function komisi(Request $request)
    {
        $query = DB::connection('laporan')->table('v_laporan_komisi_mekanik');

        if ($request->filled('periode')) {
            $query->where('periode', $request->periode);
        }

        $komisi = $query->simplePaginate(25)->withQueryString();
        $totalKomisi = (clone $query)->sum('total_komisi');
        $totalOmzet = (clone $query)->sum('total_omzet');

        return view('laporan.komisi', compact('komisi', 'totalKomisi', 'totalOmzet'));
    }

    public function part(Request $request)
    {
        $query = DB::connection('laporan')->table('v_top3_part_per_model');

        if ($request->filled('model')) {
            $query->where('model_motor', 'like', '%' . $request->model . '%');
        }

        $topPart = $query->simplePaginate(30)->withQueryString();

        return view('laporan.part', compact('topPart'));
    }

    public function pelanggan(Request $request)
    {
        $query = DB::connection('laporan')->table('v_pelanggan_masked');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_pelanggan', 'like', "%{$q}%")
                    ->orWhere('no_hp_masked', 'like', "%{$q}%");
            });
        }

        $pelanggan = $query->simplePaginate(25)->withQueryString();

        return view('laporan.pelanggan', compact('pelanggan'));
    }

    public function logWo(Request $request)
    {
        $query = DB::connection('laporan')
            ->table('log_aktivitas_wo')
            ->orderByDesc('id_log');

        if ($request->filled('id_wo')) {
            $query->where('id_wo', $request->id_wo);
        }

        $logs = $query->simplePaginate(25)->withQueryString();

        return view('laporan.log_wo', compact('logs'));
    }

    public function pantauWo(Request $request)
    {
        $query = DB::connection('laporan')
            ->table('work_order')
            ->leftJoin('kendaraan', 'work_order.id_kendaraan', '=', 'kendaraan.id_kendaraan')
            ->leftJoin('mekanik', 'work_order.id_mekanik', '=', 'mekanik.id_mekanik')
            ->select(
                'work_order.id_wo',
                'work_order.kode_wo',
                'work_order.status_wo',
                'work_order.km_masuk',
                'work_order.total_tagihan',
                'work_order.created_at',
                'kendaraan.no_polisi',
                'mekanik.nama_mekanik'
            )
            ->orderByDesc('work_order.id_wo');

        if ($request->filled('status')) {
            $query->where('work_order.status_wo', $request->status);
        }

        $workOrders = $query->simplePaginate(25)->withQueryString();

        return view('laporan.pantau_wo', compact('workOrders'));
    }
}