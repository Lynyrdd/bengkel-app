<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use App\Models\User;
use App\Support\CatatLog;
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
            ->paginate(15)
            ->withQueryString();

        return view('mekanik.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('mekanik.form', [
            'mekanik'           => new Mekanik(['persentase_komisi' => 10, 'status_aktif' => true]),
            'daftarUserMekanik' => User::where('role', 'mekanik')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $mekanik = Mekanik::create($this->validasi($request));
        CatatLog::aksi(0, null, 'MASTER_MEKANIK', "Tambah mekanik {$mekanik->kode_mekanik} - {$mekanik->nama_mekanik}");

        return redirect()->route('mekanik.index')->with('sukses', 'Mekanik berhasil ditambahkan.');
    }

    public function edit(Mekanik $mekanik)
    {
        return view('mekanik.form', [
            'mekanik'           => $mekanik,
            'daftarUserMekanik' => User::where('role', 'mekanik')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Mekanik $mekanik)
    {
        $mekanik->update($this->validasi($request, $mekanik));
        CatatLog::aksi(0, null, 'MASTER_MEKANIK', "Ubah mekanik {$mekanik->kode_mekanik} - {$mekanik->nama_mekanik}");

        return redirect()->route('mekanik.index')->with('sukses', 'Data mekanik berhasil diubah.');
    }

    public function destroy(Mekanik $mekanik)
    {
        try {
            $kode = $mekanik->kode_mekanik;
            $mekanik->delete();
            CatatLog::aksi(0, null, 'MASTER_MEKANIK', "Hapus mekanik {$kode}");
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
            'user_id'           => [
                'nullable',
                'integer',
                'exists:users,id',
                Rule::unique('mekanik', 'user_id')->ignore($mekanik?->id_mekanik, 'id_mekanik'),
            ],
        ]);

        $data['status_aktif'] = $request->boolean('status_aktif');

        return $data;
    }
}