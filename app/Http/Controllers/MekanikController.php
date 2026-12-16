<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MekanikController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $data = Mekanik::withCount('workOrder')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('kode_mekanik', 'like', "%{$q}%")
                      ->orWhere('nama_mekanik', 'like', "%{$q}%");
                });
            })
            ->orderBy('id_mekanik')
            ->paginate(10)
            ->withQueryString();

        return view('mekanik.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('mekanik.form', ['mekanik' => new Mekanik(['persentase_komisi' => 10, 'status_aktif' => true])]);
    }

    public function store(Request $request)
    {
        Mekanik::create($this->validasi($request));

        return redirect()->route('mekanik.index')->with('sukses', 'Mekanik berhasil ditambahkan.');
    }

    public function edit(Mekanik $mekanik)
    {
        return view('mekanik.form', compact('mekanik'));
    }

    public function update(Request $request, Mekanik $mekanik)
    {
        $mekanik->update($this->validasi($request, $mekanik));

        return redirect()->route('mekanik.index')->with('sukses', 'Data mekanik berhasil diubah.');
    }

    public function destroy(Mekanik $mekanik)
    {
        try {
            $mekanik->delete();
        } catch (QueryException $e) {
            return back()->with('galat', 'Mekanik tidak dapat dihapus karena sudah tercatat pada work order. Nonaktifkan saja statusnya.');
        }

        return redirect()->route('mekanik.index')->with('sukses', 'Mekanik berhasil dihapus.');
    }

    private function validasi(Request $request, ?Mekanik $mekanik = null): array
    {
        $data = $request->validate([
            'kode_mekanik' => [
                'required', 'string', 'max:10',
                Rule::unique('mekanik', 'kode_mekanik')->ignore($mekanik?->id_mekanik, 'id_mekanik'),
            ],
            'nama_mekanik'      => ['required', 'string', 'max:100'],
            'persentase_komisi' => ['required', 'numeric', 'between:0,100'],
        ]);

        $data['status_aktif'] = $request->boolean('status_aktif');

        return $data;
    }
}