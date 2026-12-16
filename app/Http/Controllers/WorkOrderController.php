<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\WorkOrder;
use App\Support\PesanDb;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkOrderController extends Controller
{
    private const STATUS = ['ANTRIAN', 'DIKERJAKAN', 'SELESAI', 'BATAL'];

    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'aktif');
        $q = trim((string) $request->query('q', ''));

        $query = WorkOrder::with(['kendaraan.modelKendaraan.merek', 'kendaraan.pelanggan', 'mekanik']);

        if ($status === 'aktif') {
            $query->whereIn('status_wo', ['ANTRIAN', 'DIKERJAKAN'])->orderBy('nomor_antrean');
        } elseif ($status === 'ANTRIAN') {
            $query->where('status_wo', 'ANTRIAN')->orderBy('nomor_antrean');
        } elseif (in_array($status, self::STATUS, true)) {
            $query->where('status_wo', $status)->orderByDesc('id_wo');
        } else {
            $status = 'semua';
            $query->orderByDesc('id_wo');
        }

        if ($q !== '') {
            $query->whereHas('kendaraan', fn ($k) => $k->where('no_polisi', 'like', "%{$q}%"));
        }

        $data = $query->paginate(10)->withQueryString();
        $mekanikAktif = Mekanik::where('status_aktif', 1)->orderBy('nama_mekanik')->get();

        $ringkasan = [
            'antrian'    => WorkOrder::where('status_wo', 'ANTRIAN')->count(),
            'dikerjakan' => WorkOrder::where('status_wo', 'DIKERJAKAN')->count(),
            'selesai'    => WorkOrder::where('status_wo', 'SELESAI')->count(),
            'omzet'      => WorkOrder::where('status_wo', 'SELESAI')->sum('total_biaya'),
        ];

        return view('wo.index', compact('data', 'status', 'q', 'mekanikAktif', 'ringkasan'));
    }

    public function create()
    {
        $kendaraan = Kendaraan::with(['pelanggan', 'modelKendaraan.merek'])
            ->orderBy('no_polisi')
            ->get();

        return view('wo.form', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kendaraan' => ['required', 'integer', 'exists:kendaraan,id_kendaraan'],
            'km_masuk'     => ['required', 'integer', 'min:0'],
        ], [
            'id_kendaraan.exists' => 'ID kendaraan tidak ditemukan. Cek di menu Kendaraan.',
        ]);

        $data['nomor_antrean'] = (int) WorkOrder::max('nomor_antrean') + 1;

        try {
            WorkOrder::create($data);
        } catch (QueryException $e) {
            return back()->withInput()->with('galat', PesanDb::dari($e));
        }

        return redirect()->route('wo.index')
            ->with('sukses', "WO berhasil didaftarkan dengan nomor antrean {$data['nomor_antrean']}.");
    }

    public function ambil(Request $request)
    {
        $data = $request->validate([
            'id_mekanik' => ['required', 'integer', 'exists:mekanik,id_mekanik'],
        ], [
            'id_mekanik.required' => 'Pilih mekanik terlebih dahulu.',
        ]);

        try {
            $hasil = DB::select('CALL sp_ambil_wo_berikutnya(?)', [$data['id_mekanik']]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return back()->with('sukses', $hasil[0]->pesan ?? 'WO berhasil diambil.');
    }

    public function show($id)
    {
        $wo = WorkOrder::with(['kendaraan.modelKendaraan.merek', 'kendaraan.pelanggan', 'mekanik'])
            ->findOrFail($id);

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

        $daftarJasa = DB::table('jasa_servis')->orderBy('nama_jasa')->get();
        $daftarPart = DB::table('suku_cadang')->orderBy('nama_part')->get();

        return view('wo.show', compact('wo', 'detailJasa', 'detailPart', 'daftarJasa', 'daftarPart'));
    }

    public function tambahJasa(Request $request, $id)
    {
        $data = $request->validate([
            'id_jasa' => ['required', 'integer', 'exists:jasa_servis,id_jasa'],
        ]);

        try {
            DB::statement('CALL sp_tambah_jasa_wo(?, ?)', [$id, $data['id_jasa']]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return back()->with('sukses', 'Jasa servis berhasil ditambahkan ke Work Order.');
    }

    public function tambahPart(Request $request, $id)
    {
        $data = $request->validate([
            'id_suku_cadang' => ['required', 'integer', 'exists:suku_cadang,id_suku_cadang'],
            'qty'            => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::table('detail_wo_suku_cadang')->insert([
                'id_wo'               => $id,
                'id_suku_cadang'      => $data['id_suku_cadang'],
                'qty'                 => $data['qty'],
                'harga_jual_saat_itu' => 0,
            ]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return back()->with('sukses', 'Suku cadang berhasil dipasang dan stok otomatis terpotong.');
    }

    public function selesaikan($id)
    {
        try {
            DB::statement('CALL sp_selesaikan_wo(?)', [$id]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return back()->with('sukses', 'Work Order selesai! Log tercatat, KM kendaraan diperbarui, dan pengingat servis dibuat.');
    }
}