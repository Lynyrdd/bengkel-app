<?php

namespace App\Http\Controllers;

use App\Models\JasaServis;
use App\Support\CatatLog;
use App\Support\PesanDb;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JasaServisController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $data = JasaServis::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('kode_jasa', 'like', "%{$q}%")
                    ->orWhere('nama_jasa', 'like', "%{$q}%");
            })
            ->orderBy('kode_jasa')
            ->paginate(15)
            ->withQueryString();

        return view('jasa-servis.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('jasa-servis.form', ['jasa' => new JasaServis()]);
    }

    public function store(Request $request)
    {
        $jasa = JasaServis::create($this->validasi($request));
        CatatLog::aksi(0, null, 'MASTER_JASA', "Tambah jasa {$jasa->kode_jasa} - {$jasa->nama_jasa}");

        return redirect()->route('jasa-servis.index')->with('sukses', 'Jasa servis berhasil ditambahkan.');
    }

    public function edit(JasaServis $jasaServis)
    {
        return view('jasa-servis.form', ['jasa' => $jasaServis]);
    }

    public function update(Request $request, JasaServis $jasaServis)
    {
        $jasaServis->update($this->validasi($request, $jasaServis));
        CatatLog::aksi(0, null, 'MASTER_JASA', "Ubah jasa {$jasaServis->kode_jasa} - {$jasaServis->nama_jasa}");

        return redirect()->route('jasa-servis.index')->with('sukses', 'Data jasa servis berhasil diperbarui.');
    }

    public function destroy(JasaServis $jasaServis)
    {
        try {
            $kode = $jasaServis->kode_jasa;
            $jasaServis->delete();
            CatatLog::aksi(0, null, 'MASTER_JASA', "Hapus jasa {$kode}");
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return redirect()->route('jasa-servis.index')->with('sukses', 'Jasa servis berhasil dihapus.');
    }

    private function validasi(Request $request, ?JasaServis $jasa = null): array
    {
        return $request->validate([
            'kode_jasa'      => [
                'required',
                'string',
                'max:20',
                Rule::unique('jasa_servis', 'kode_jasa')->ignore($jasa?->id_jasa, 'id_jasa'),
            ],
            'nama_jasa'      => ['required', 'string', 'max:100'],
            'harga_jasa'     => ['required', 'numeric', 'min:0'],
            'interval_km'    => ['nullable', 'integer', 'min:0'],
            'interval_bulan' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
