<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\WorkOrder;
use App\Support\CatatLog;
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

        $data = $query->simplePaginate(15)->withQueryString();
        $mekanikAktif = Mekanik::where('status_aktif', 1)->orderBy('nama_mekanik')->get();

        $ringkasan = [
            'antrian'    => WorkOrder::where('status_wo', 'ANTRIAN')->count(),
            'dikerjakan' => WorkOrder::where('status_wo', 'DIKERJAKAN')->count(),
            'selesai'    => WorkOrder::where('status_wo', 'SELESAI')->count(),
            'omzet'      => WorkOrder::where('status_wo', 'SELESAI')->sum('total_biaya'),
        ];

        return view('wo.index', compact('data', 'status', 'q', 'mekanikAktif', 'ringkasan'));
    }

    public function create(Request $request)
    {
        $selectedId = old('id_kendaraan', $request->query('id_kendaraan'));

        $kendaraan = Kendaraan::with(['pelanggan', 'modelKendaraan.merek'])
            ->orderByDesc('id_kendaraan')
            ->limit(25)
            ->get();

        if ($selectedId && ! $kendaraan->contains('id_kendaraan', (int) $selectedId)) {
            $extra = Kendaraan::with(['pelanggan', 'modelKendaraan.merek'])->find($selectedId);
            if ($extra) {
                $kendaraan->prepend($extra);
            }
        }

        return view('wo.form', compact('kendaraan'));
    }

    public function cariKendaraan(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $items = Kendaraan::with(['pelanggan', 'modelKendaraan.merek'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('no_polisi', 'like', "%{$q}%")
                    ->orWhere('no_rangka', 'like', "%{$q}%")
                    ->orWhereHas('pelanggan', fn ($p) => $p->where('nama_pelanggan', 'like', "%{$q}%"));
            })
            ->orderBy('no_polisi')
            ->limit(20)
            ->get()
            ->map(fn ($k) => [
                'value' => (string) $k->id_kendaraan,
                'label' => sprintf(
                    '%s - %s %s (%s, KM: %s)',
                    $k->no_polisi,
                    $k->modelKendaraan->merek->nama_merek ?? '',
                    $k->modelKendaraan->nama_model ?? '',
                    $k->pelanggan->nama_pelanggan ?? '-',
                    number_format($k->km_terakhir, 0, ',', '.')
                ),
            ]);

        return response()->json(['results' => $items]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kendaraan' => ['required', 'integer', 'exists:kendaraan,id_kendaraan'],
            'km_masuk'     => ['required', 'integer', 'min:0'],
        ], [
            'id_kendaraan.exists' => 'ID kendaraan tidak ditemukan. Cek di menu Kendaraan.',
        ]);

        if (WorkOrder::where('id_kendaraan', $data['id_kendaraan'])->whereIn('status_wo', ['ANTRIAN', 'DIKERJAKAN'])->exists()) {
            return back()->withInput()->with('galat', 'Kendaraan ini masih memiliki Work Order aktif (ANTRIAN atau DIKERJAKAN).');
        }

        $data['nomor_antrean'] = (int) WorkOrder::whereDate('tanggal_masuk', today())->max('nomor_antrean') + 1;

        try {
            $wo = WorkOrder::create($data);
        } catch (QueryException $e) {
            return back()->withInput()->with('galat', PesanDb::dari($e));
        }

        CatatLog::aksi($wo->id_wo, null, 'ANTRIAN', "Buat WO #{$data['nomor_antrean']} kendaraan ID {$data['id_kendaraan']} (KM {$data['km_masuk']})");

        return redirect()->route('wo.index')
            ->with('sukses', "WO berhasil didaftarkan dengan nomor antrean {$data['nomor_antrean']}.");
    }

    public function ambil(Request $request)
    {
        $user = $request->user();

        if ($user->isMekanik() && $user->mekanik) {
            $idMekanik = $user->mekanik->id_mekanik;
        } else {
            $data = $request->validate([
                'id_mekanik' => ['required', 'integer', 'exists:mekanik,id_mekanik'],
            ], [
                'id_mekanik.required' => 'Pilih mekanik terlebih dahulu.',
            ]);
            $idMekanik = (int) $data['id_mekanik'];
        }

        try {
            $hasil = DB::select('CALL sp_ambil_wo_berikutnya(?)', [$idMekanik]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        $woDiambil = (int) WorkOrder::where('id_mekanik', $idMekanik)->where('status_wo', 'DIKERJAKAN')->value('id_wo');
        CatatLog::aksi($woDiambil, 'ANTRIAN', 'DIKERJAKAN', "Ambil antrean oleh mekanik ID {$idMekanik}");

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
        if ($resp = $this->cekAksesUbahWo($request, (int) $id)) {
            return $resp;
        }

        $data = $request->validate([
            'id_jasa' => ['required', 'integer', 'exists:jasa_servis,id_jasa'],
        ]);

        try {
            DB::statement('CALL sp_tambah_jasa_wo(?, ?)', [$id, $data['id_jasa']]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        CatatLog::aksi((int) $id, null, 'TAMBAH_JASA', "Tambah jasa ID {$data['id_jasa']} pada WO #{$id}");

        return back()->with('sukses', 'Jasa servis berhasil ditambahkan ke Work Order.');
    }

    public function tambahPart(Request $request, $id)
    {
        if ($resp = $this->cekAksesUbahWo($request, (int) $id)) {
            return $resp;
        }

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

        CatatLog::aksi((int) $id, null, 'TAMBAH_PART', "Pasang part ID {$data['id_suku_cadang']} (qty {$data['qty']}) pada WO #{$id}");

        return back()->with('sukses', 'Suku cadang berhasil dipasang dan stok otomatis terpotong.');
    }

    public function hapusJasa(Request $request, $id, $detailId)
    {
        if ($resp = $this->cekAksesUbahWo($request, (int) $id)) {
            return $resp;
        }

        try {
            DB::statement('CALL sp_hapus_jasa_wo(?, ?)', [(int) $id, (int) $detailId]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        CatatLog::aksi((int) $id, null, 'HAPUS_JASA', "Hapus detail jasa ID {$detailId} dari WO #{$id}");

        return back()->with('sukses', 'Jasa servis berhasil dihapus dari Work Order.');
    }

    public function hapusPart(Request $request, $id, $detailId)
    {
        if ($resp = $this->cekAksesUbahWo($request, (int) $id)) {
            return $resp;
        }

        try {
            DB::statement('CALL sp_hapus_part_wo(?, ?)', [(int) $id, (int) $detailId]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        CatatLog::aksi((int) $id, null, 'HAPUS_PART', "Hapus detail part ID {$detailId} dari WO #{$id}");

        return back()->with('sukses', 'Suku cadang dihapus dan stok dikembalikan.');
    }

    public function selesaikan(Request $request, $id)
    {
        if ($resp = $this->cekAksesUbahWo($request, (int) $id)) {
            return $resp;
        }

        try {
            DB::statement('CALL sp_selesaikan_wo(?)', [$id]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        CatatLog::aksi((int) $id, 'DIKERJAKAN', 'SELESAI', "Selesaikan WO #{$id}");

        return back()->with('sukses', 'Work Order selesai! Log tercatat, KM kendaraan diperbarui, dan pengingat servis dibuat.');
    }

    public function batalkan(Request $request, $id)
    {
        if ($resp = $this->cekAksesUbahWo($request, (int) $id)) {
            return $resp;
        }

        try {
            DB::statement('CALL sp_batalkan_wo(?)', [(int) $id]);
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        CatatLog::aksi((int) $id, null, 'BATAL', "Batalkan WO #{$id}");

        return back()->with('sukses', 'Work Order berhasil dibatalkan dan stok suku cadang telah dikembalikan.');
    }

    public function nota($id)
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

        return view('wo.nota', compact('wo', 'detailJasa', 'detailPart'));
    }

    private function cekAksesUbahWo(Request $request, int $id)
    {
        $wo = WorkOrder::findOrFail($id);

        if (! in_array($wo->status_wo, ['ANTRIAN', 'DIKERJAKAN'], true)) {
            return back()->with('galat', 'Work Order yang sudah selesai atau dibatalkan tidak dapat diubah lagi.');
        }

        $user = $request->user();
        if ($user->isMekanik()) {
            $idMekanik = $user->mekanik?->id_mekanik;
            if (! $idMekanik || $wo->status_wo !== 'DIKERJAKAN' || (int) $wo->id_mekanik !== (int) $idMekanik) {
                abort(403, 'Mekanik hanya dapat memproses Work Order berstatus DIKERJAKAN yang ditugaskan kepada dirinya.');
            }
        }

        return null;
    }
}