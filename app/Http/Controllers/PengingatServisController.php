<?php

namespace App\Http\Controllers;

use App\Models\PengingatServis;
use App\Support\CatatLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengingatServisController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'SEMUA');

        $query = DB::table('pengingat_servis as ps')
            ->join('kendaraan as k', 'ps.id_kendaraan', '=', 'k.id_kendaraan')
            ->join('pelanggan as p', 'k.id_pelanggan', '=', 'p.id_pelanggan')
            ->join('jasa_servis as j', 'ps.id_jasa', '=', 'j.id_jasa')
            ->select(
                'ps.*',
                'k.no_polisi',
                'k.km_terakhir',
                'p.nama_pelanggan',
                'j.nama_jasa'
            )
            ->orderByRaw("FIELD(ps.status_pengingat, 'TERKIRIM', 'MENUNGGU', 'SELESAI')")
            ->orderBy('ps.target_tanggal');

        if (in_array($status, ['MENUNGGU', 'TERKIRIM', 'SELESAI'], true)) {
            $query->where('ps.status_pengingat', $status);
        } else {
            $status = 'SEMUA';
        }

        $data = $query->paginate(15)->withQueryString();

        return view('pengingat.index', compact('data', 'status'));
    }

    public function tandaiSelesai(int $id)
    {
        $pengingat = PengingatServis::findOrFail($id);
        $lama = $pengingat->status_pengingat;
        $pengingat->update(['status_pengingat' => 'SELESAI']);
        CatatLog::aksi((int) $pengingat->id_wo, $lama, 'SELESAI', "Tandai pengingat servis ID {$id} selesai");

        return back()->with('sukses', 'Pengingat servis ditandai selesai.');
    }

    public function jalankanEvent()
    {
        $terdampak = DB::update("
            UPDATE pengingat_servis
            SET status_pengingat = 'TERKIRIM'
            WHERE status_pengingat = 'MENUNGGU'
              AND target_tanggal IS NOT NULL
              AND target_tanggal <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ");

        CatatLog::aksi(0, 'MENUNGGU', 'TERKIRIM', "Jalankan event pengingat servis ({$terdampak} baris diperbarui)");

        return back()->with('sukses', "Simulasi event dijalankan: {$terdampak} pengingat jatuh tempo (<= 7 hari) diubah menjadi TERKIRIM.");
    }
}
