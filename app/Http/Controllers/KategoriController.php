<?php

namespace App\Http\Controllers;

use App\Models\KategoriSukuCadang;
use App\Support\CatatLog;
use App\Support\PesanDb;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $daftarKategori = KategoriSukuCadang::with('induk')
            ->withCount('sukuCadang')
            ->orderByRaw('COALESCE(id_induk, id_kategori), id_induk IS NOT NULL, nama_kategori')
            ->get();

        $opsiInduk = KategoriSukuCadang::orderBy('nama_kategori')->get();

        return view('kategori.index', compact('daftarKategori', 'opsiInduk'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'id_induk'      => ['nullable', 'integer', 'exists:kategori_suku_cadang,id_kategori'],
        ]);

        $kat = KategoriSukuCadang::create($data);
        CatatLog::aksi(0, null, 'MASTER_KATEGORI', "Tambah kategori {$kat->nama_kategori}");

        return back()->with('sukses', 'Kategori suku cadang berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriSukuCadang $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'id_induk'      => ['nullable', 'integer', 'exists:kategori_suku_cadang,id_kategori'],
        ]);

        if ((int) ($data['id_induk'] ?? 0) === $kategori->id_kategori) {
            return back()->with('galat', 'Kategori tidak dapat menjadi induk bagi dirinya sendiri.');
        }

        $kategori->update($data);
        CatatLog::aksi(0, null, 'MASTER_KATEGORI', "Ubah kategori ID {$kategori->id_kategori} -> {$kategori->nama_kategori}");

        return back()->with('sukses', 'Kategori suku cadang berhasil diperbarui.');
    }

    public function destroy(KategoriSukuCadang $kategori)
    {
        try {
            $nama = $kategori->nama_kategori;
            $kategori->delete();
            CatatLog::aksi(0, null, 'MASTER_KATEGORI', "Hapus kategori {$nama}");
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return back()->with('sukses', 'Kategori suku cadang berhasil dihapus.');
    }
}
