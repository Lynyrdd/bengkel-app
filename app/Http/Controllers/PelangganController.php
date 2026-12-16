<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Support\CatatLog;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $data = Pelanggan::withCount('kendaraan')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama_pelanggan', 'like', "%{$q}%")
                      ->orWhere('no_hp', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id_pelanggan')
            ->paginate(15)
            ->withQueryString();

        return view('pelanggan.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('pelanggan.form', ['pelanggan' => new Pelanggan()]);
    }

    public function cariPelanggan(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $items = Pelanggan::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nama_pelanggan', 'like', "%{$q}%")
                    ->orWhere('no_hp', 'like', "%{$q}%");
            })
            ->orderBy('nama_pelanggan')
            ->limit(20)
            ->get()
            ->map(fn ($p) => [
                'value' => (string) $p->id_pelanggan,
                'label' => "{$p->nama_pelanggan} ({$p->no_hp})",
            ]);

        return response()->json(['results' => $items]);
    }

    public function store(Request $request)
    {
        $pelanggan = Pelanggan::create($this->validasi($request));
        CatatLog::aksi(0, null, 'MASTER_PELANGGAN', "Tambah pelanggan {$pelanggan->nama_pelanggan} ({$pelanggan->no_hp})");

        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request, $pelanggan));
        CatatLog::aksi(0, null, 'MASTER_PELANGGAN', "Ubah pelanggan ID {$pelanggan->id_pelanggan} ({$pelanggan->nama_pelanggan})");

        return redirect()->route('pelanggan.index')->with('sukses', 'Data pelanggan berhasil diubah.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        try {
            $nama = $pelanggan->nama_pelanggan;
            $pelanggan->delete();
            CatatLog::aksi(0, null, 'MASTER_PELANGGAN', "Hapus pelanggan {$nama}");
        } catch (QueryException $e) {
            // Ditolak FK database (pelanggan masih punya kendaraan)
            return back()->with('galat', 'Pelanggan tidak dapat dihapus karena masih memiliki data kendaraan.');
        }

        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan berhasil dihapus.');
    }

    private function validasi(Request $request, ?Pelanggan $pelanggan = null): array
    {
        return $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp'          => [
                'required',
                'string',
                'max:20',
                Rule::unique('pelanggan', 'no_hp')->ignore($pelanggan?->id_pelanggan, 'id_pelanggan'),
            ],
            'alamat'         => ['nullable', 'string'],
        ]);
    }
}