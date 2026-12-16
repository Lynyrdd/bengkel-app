<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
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
            ->withErrors(['username' => 'Username atau password salah.'])
            ->onlyInput('username');
    }

    public function formRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username'       => ['required', 'string', 'alpha_dash', 'max:50', 'unique:users,name'],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp'          => ['required', 'string', 'max:20'],
            'alamat'         => ['nullable', 'string'],
            'password'       => ['required', 'min:6', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $newUser = User::create([
                'name'     => $data['username'],
                'email'    => $data['username'] . '@pelanggan.local',
                'password' => $data['password'],
                'role'     => 'pelanggan',
            ]);

            $pelanggan = Pelanggan::where('no_hp', $data['no_hp'])->first();

            if ($pelanggan) {
                $pelanggan->update([
                    'user_id'        => $newUser->id,
                    'nama_pelanggan' => $data['nama_pelanggan'],
                    'alamat'         => $data['alamat'] ?? $pelanggan->alamat,
                ]);
            } else {
                Pelanggan::create([
                    'user_id'        => $newUser->id,
                    'nama_pelanggan' => $data['nama_pelanggan'],
                    'no_hp'          => $data['no_hp'],
                    'alamat'         => $data['alamat'],
                ]);
            }

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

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
