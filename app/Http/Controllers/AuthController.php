<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use App\Support\CatatLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $loginType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $kredensial = [
            $loginType => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($kredensial, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return $this->redirectBerdasarkanRole(Auth::user());
        }

        return back()
            ->withErrors(['username' => 'Email/nama atau kata sandi salah.'])
            ->onlyInput('username');
    }

    public function formRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp'        => ['required', 'string', 'max:20'],
            'alamat'       => ['nullable', 'string'],
            'password'     => ['required', 'min:6', 'confirmed'],
        ]);

        $pelangganTerkait = Pelanggan::where('no_hp', $data['no_hp'])->first();

        if ($pelangganTerkait && $pelangganTerkait->user_id !== null) {
            return back()
                ->withErrors(['no_hp' => 'Nomor HP ini sudah terhubung dengan akun pelanggan lain.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = DB::transaction(function () use ($data, $pelangganTerkait) {
            $newUser = User::create([
                'name'     => $data['nama_lengkap'],
                'email'    => $data['email'],
                'password' => $data['password'],
                'role'     => 'pelanggan',
            ]);

            if ($pelangganTerkait) {
                $pelangganTerkait->update([
                    'user_id'        => $newUser->id,
                    'nama_pelanggan' => $data['nama_lengkap'],
                    'alamat'         => $data['alamat'] ?? $pelangganTerkait->alamat,
                ]);
            } else {
                Pelanggan::create([
                    'user_id'        => $newUser->id,
                    'nama_pelanggan' => $data['nama_lengkap'],
                    'no_hp'          => $data['no_hp'],
                    'alamat'         => $data['alamat'],
                ]);
            }

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();
        CatatLog::aksi(0, null, 'REGISTER_PELANGGAN', "Pendaftaran akun pelanggan {$user->email}");

        return $this->redirectBerdasarkanRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function redirectBerdasarkanRole(User $user)
    {
        return match ($user->role) {
            'mekanik'   => redirect()->route('wo.index'),
            'pelanggan' => redirect()->route('portal.pelanggan'),
            'manajer'   => redirect()->route('laporan.index'),
            default     => redirect()->route('dashboard'),
        };
    }
}
