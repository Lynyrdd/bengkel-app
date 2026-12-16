<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\ModelKendaraan;
use App\Support\CatatLog;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $data = Kendaraan::with(['pelanggan', 'modelKendaraan.merek'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('no_polisi', 'like', "%{$q}%")
                      ->orWhere('no_rangka', 'like', "%{$q}%")
                      ->orWhereHas('pelanggan', fn ($p) => $p->where('nama_pelanggan', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('id_kendaraan')
            ->paginate(15)
            ->withQueryString();

        return view('kendaraan.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('kendaraan.form', [
            'kendaraan' => new Kendaraan(),
            'daftarModel' => $this->daftarModel(),
            'daftarPelanggan' => \App\Models\Pelanggan::orderByDesc('id_pelanggan')->limit(25)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $kendaraan = Kendaraan::create($this->validasi($request));
        CatatLog::aksi(0, null, 'MASTER_KENDARAAN', "Tambah kendaraan {$kendaraan->no_polisi}");

        return redirect()->route('kendaraan.index')->with('sukses', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Kendaraan $kendaraan)
    {
        $daftarPelanggan = \App\Models\Pelanggan::orderByDesc('id_pelanggan')->limit(25)->get();
        if ($kendaraan->pelanggan && ! $daftarPelanggan->contains('id_pelanggan', $kendaraan->id_pelanggan)) {
            $daftarPelanggan->prepend($kendaraan->pelanggan);
        }

        return view('kendaraan.form', [
            'kendaraan' => $kendaraan->load('pelanggan'),
            'daftarModel' => $this->daftarModel(),
            'daftarPelanggan' => $daftarPelanggan,
        ]);
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $kendaraan->update($this->validasi($request, $kendaraan));
        CatatLog::aksi(0, null, 'MASTER_KENDARAAN', "Ubah kendaraan {$kendaraan->no_polisi}");

        return redirect()->route('kendaraan.index')->with('sukses', 'Data kendaraan berhasil diubah.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        try {
            $noPol = $kendaraan->no_polisi;
            $kendaraan->delete();
            CatatLog::aksi(0, null, 'MASTER_KENDARAAN', "Hapus kendaraan {$noPol}");
        } catch (QueryException $e) {
            return back()->with('galat', 'Kendaraan tidak dapat dihapus karena sudah memiliki riwayat work order.');
        }

        return redirect()->route('kendaraan.index')->with('sukses', 'Kendaraan berhasil dihapus.');
    }

    private function daftarModel()
    {
        return ModelKendaraan::with('merek')->get()
            ->sortBy(fn ($m) => $m->merek->nama_merek . ' ' . $m->nama_model);
    }

    private function validasi(Request $request, ?Kendaraan $kendaraan = null): array
    {
        $id = $kendaraan?->id_kendaraan;

        $data = $request->validate([
            'id_pelanggan' => ['required', 'integer', 'exists:pelanggan,id_pelanggan'],
            'id_model'     => ['required', 'integer', 'exists:model_kendaraan,id_model'],
            'no_polisi'    => ['required', 'string', 'max:15',
                               Rule::unique('kendaraan', 'no_polisi')->ignore($id, 'id_kendaraan')],
            'no_rangka'    => ['required', 'string', 'max:50',
                               Rule::unique('kendaraan', 'no_rangka')->ignore($id, 'id_kendaraan')],
        ], [
            'id_pelanggan.exists' => 'ID pelanggan tidak ditemukan. Cek di menu Pelanggan.',
        ]);

        $data['no_polisi'] = strtoupper(trim($data['no_polisi']));
        $data['no_rangka'] = strtoupper(trim($data['no_rangka']));

        return $data;
    }
}