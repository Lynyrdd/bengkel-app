<?php

namespace App\Http\Controllers;

use App\Models\MerekKendaraan;
use App\Models\ModelKendaraan;
use App\Support\CatatLog;
use App\Support\PesanDb;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MerekModelController extends Controller
{
    public function index()
    {
        $daftarMerek = MerekKendaraan::withCount('model')
            ->orderBy('nama_merek')
            ->get();

        $daftarModel = ModelKendaraan::with('merek')
            ->orderBy('id_merek')
            ->orderBy('nama_model')
            ->paginate(15)
            ->withQueryString();

        return view('merek-model.index', compact('daftarMerek', 'daftarModel'));
    }

    public function storeMerek(Request $request)
    {
        $data = $request->validate([
            'nama_merek' => ['required', 'string', 'max:50', 'unique:merek_kendaraan,nama_merek'],
        ]);

        $merek = MerekKendaraan::create($data);
        CatatLog::aksi(0, null, 'MASTER_MEREK', "Tambah merek {$merek->nama_merek}");

        return back()->with('sukses', 'Merek kendaraan berhasil ditambahkan.');
    }

    public function updateMerek(Request $request, MerekKendaraan $merek)
    {
        $data = $request->validate([
            'nama_merek' => [
                'required',
                'string',
                'max:50',
                Rule::unique('merek_kendaraan', 'nama_merek')->ignore($merek->id_merek, 'id_merek'),
            ],
        ]);

        $merek->update($data);
        CatatLog::aksi(0, null, 'MASTER_MEREK', "Ubah merek ID {$merek->id_merek} -> {$merek->nama_merek}");

        return back()->with('sukses', 'Merek kendaraan berhasil diperbarui.');
    }

    public function destroyMerek(MerekKendaraan $merek)
    {
        try {
            $nama = $merek->nama_merek;
            $merek->delete();
            CatatLog::aksi(0, null, 'MASTER_MEREK', "Hapus merek {$nama}");
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return back()->with('sukses', 'Merek kendaraan berhasil dihapus.');
    }

    public function storeModel(Request $request)
    {
        $data = $request->validate([
            'id_merek'       => ['required', 'integer', 'exists:merek_kendaraan,id_merek'],
            'nama_model'     => ['required', 'string', 'max:50'],
            'tahun_produksi' => ['nullable', 'integer', 'between:1990,2100'],
        ]);

        $model = ModelKendaraan::create($data);
        CatatLog::aksi(0, null, 'MASTER_MODEL', "Tambah model {$model->nama_model}");

        return back()->with('sukses', 'Model kendaraan berhasil ditambahkan.');
    }

    public function updateModel(Request $request, ModelKendaraan $model)
    {
        $data = $request->validate([
            'id_merek'       => ['required', 'integer', 'exists:merek_kendaraan,id_merek'],
            'nama_model'     => ['required', 'string', 'max:50'],
            'tahun_produksi' => ['nullable', 'integer', 'between:1990,2100'],
        ]);

        $model->update($data);
        CatatLog::aksi(0, null, 'MASTER_MODEL', "Ubah model ID {$model->id_model} -> {$model->nama_model}");

        return back()->with('sukses', 'Model kendaraan berhasil diperbarui.');
    }

    public function destroyModel(ModelKendaraan $model)
    {
        try {
            $nama = $model->nama_model;
            $model->delete();
            CatatLog::aksi(0, null, 'MASTER_MODEL', "Hapus model {$nama}");
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return back()->with('sukses', 'Model kendaraan berhasil dihapus.');
    }
}
