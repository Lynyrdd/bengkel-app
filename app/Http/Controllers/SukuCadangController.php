<?php

namespace App\Http\Controllers;

use App\Models\KategoriSukuCadang;
use App\Models\ModelKendaraan;
use App\Models\SukuCadang;
use App\Support\CatatLog;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SukuCadangController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $data = SukuCadang::with('kategori')
            ->withCount('modelKompatibel')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('kode_part', 'like', "%{$q}%")
                      ->orWhere('nama_part', 'like', "%{$q}%");
                });
            })
            ->orderBy('id_suku_cadang')
            ->paginate(15)
            ->withQueryString();

        return view('suku-cadang.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('suku-cadang.form', $this->dataForm(new SukuCadang()));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data, $request) {
            $part = SukuCadang::create($data);
            $part->modelKompatibel()->sync($request->input('model_ids', []));
            CatatLog::aksi(0, null, 'MASTER_PART', "Tambah suku cadang {$part->kode_part} - {$part->nama_part} (stok: {$part->stok})");
        });

        return redirect()->route('suku-cadang.index')->with('sukses', 'Suku cadang berhasil ditambahkan.');
    }

    public function edit(SukuCadang $sukuCadang)
    {
        return view('suku-cadang.form', $this->dataForm($sukuCadang));
    }

    public function update(Request $request, SukuCadang $sukuCadang)
    {
        $data = $this->validasi($request, $sukuCadang);
        $stokLama = (int) $sukuCadang->stok;

        DB::transaction(function () use ($data, $request, $sukuCadang, $stokLama) {
            $sukuCadang->update($data);
            $sukuCadang->modelKompatibel()->sync($request->input('model_ids', []));
            $infoStok = $stokLama !== (int) $sukuCadang->stok ? " (stok: {$stokLama} -> {$sukuCadang->stok})" : '';
            CatatLog::aksi(0, null, 'MASTER_PART', "Ubah suku cadang {$sukuCadang->kode_part} - {$sukuCadang->nama_part}{$infoStok}");
        });

        return redirect()->route('suku-cadang.index')->with('sukses', 'Data suku cadang berhasil diubah.');
    }

    public function restock(Request $request, SukuCadang $sukuCadang)
    {
        $data = $request->validate([
            'tambah_stok' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $sukuCadang->increment('stok', (int) $data['tambah_stok']);
        CatatLog::aksi(0, null, 'RESTOCK_PART', "Tambah stok {$sukuCadang->kode_part} sebanyak {$data['tambah_stok']} (stok baru: {$sukuCadang->stok})");

        return back()->with('sukses', "Stok {$sukuCadang->nama_part} berhasil ditambah sebanyak {$data['tambah_stok']}.");
    }

    public function destroy(SukuCadang $sukuCadang)
    {
        try {
            $kode = $sukuCadang->kode_part;
            $sukuCadang->delete();
            CatatLog::aksi(0, null, 'MASTER_PART', "Hapus suku cadang {$kode}");
        } catch (QueryException $e) {
            return back()->with('galat', 'Suku cadang tidak dapat dihapus karena sudah dipakai pada work order.');
        }

        return redirect()->route('suku-cadang.index')->with('sukses', 'Suku cadang berhasil dihapus.');
    }

    private function dataForm(SukuCadang $part): array
    {
        return [
            'part'            => $part,
            'daftarKategori'  => $this->daftarKategori(),
            'daftarModel'     => ModelKendaraan::with('merek')->get()
                                    ->sortBy(fn ($m) => $m->merek->nama_merek . ' ' . $m->nama_model),
            'modelTerpilih'   => $part->exists ? $part->modelKompatibel()->pluck('model_kendaraan.id_model')->all() : [],
        ];
    }

    // Jalur kategori bertingkat, mis. "Mesin > Filter > Filter Oli"
    private function daftarKategori(): array
    {
        $semua = KategoriSukuCadang::all()->keyBy('id_kategori');
        $hasil = [];

        foreach ($semua as $k) {
            $jalur = [$k->nama_kategori];
            $cur = $k;
            while ($cur->id_induk && isset($semua[$cur->id_induk])) {
                $cur = $semua[$cur->id_induk];
                array_unshift($jalur, $cur->nama_kategori);
            }
            $hasil[$k->id_kategori] = implode(' > ', $jalur);
        }

        asort($hasil);

        return $hasil;
    }

    private function validasi(Request $request, ?SukuCadang $part = null): array
    {
        $request->validate([
            'model_ids'   => ['nullable', 'array'],
            'model_ids.*' => ['integer', 'exists:model_kendaraan,id_model'],
        ]);

        return $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori_suku_cadang,id_kategori'],
            'kode_part'   => ['required', 'string', 'max:30',
                              Rule::unique('suku_cadang', 'kode_part')->ignore($part?->id_suku_cadang, 'id_suku_cadang')],
            'nama_part'   => ['required', 'string', 'max:100'],
            'harga_jual'  => ['required', 'numeric', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
        ]);
    }
}