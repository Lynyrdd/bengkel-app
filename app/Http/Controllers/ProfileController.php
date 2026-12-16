<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Support\CatatLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $pelanggan = $user->isPelanggan()
            ? Pelanggan::where('user_id', $user->id)->first()
            : null;
        $mekanik = $user->isMekanik() ? $user->mekanik : null;

        return view('profile.edit', compact('user', 'pelanggan', 'mekanik'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $pelanggan = $user->isPelanggan()
            ? Pelanggan::where('user_id', $user->id)->first()
            : null;

        $rules = [
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id, 'id'),
            ],
        ];

        if ($pelanggan) {
            $rules['no_hp'] = [
                'required',
                'string',
                'max:20',
                Rule::unique('pelanggan', 'no_hp')->ignore($pelanggan->id_pelanggan, 'id_pelanggan'),
            ];
            $rules['alamat'] = ['nullable', 'string'];
        }

        $data = $request->validate($rules);

        DB::transaction(function () use ($user, $pelanggan, $data) {
            $user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            if ($pelanggan) {
                $pelanggan->update([
                    'nama_pelanggan' => $data['name'],
                    'no_hp'          => $data['no_hp'],
                    'alamat'         => $data['alamat'] ?? null,
                ]);
            }
        });

        CatatLog::aksi(0, null, 'PROFIL_AKUN', "Perbarui data akun pribadi ({$user->email})");

        return back()->with('sukses', 'Data akun pribadi berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => $data['password'],
        ]);

        CatatLog::aksi(0, null, 'GANTI_PASSWORD', 'Ganti kata sandi akun pribadi');

        return back()->with('sukses', 'Kata sandi berhasil diperbarui.');
    }
}
