<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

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
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('pelanggan.form', ['pelanggan' => new Pelanggan()]);
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validasi($request));

        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request));

        return redirect()->route('pelanggan.index')->with('sukses', 'Data pelanggan berhasil diubah.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        try {
            $pelanggan->delete();
        } catch (QueryException $e) {
            // Ditolak FK database (pelanggan masih punya kendaraan)
            return back()->with('galat', 'Pelanggan tidak dapat dihapus karena masih memiliki data kendaraan.');
        }

        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp'          => ['required', 'string', 'max:20'],
            'alamat'         => ['nullable', 'string'],
        ]);
    }
}