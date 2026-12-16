<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\CatatLog;
use App\Support\PesanDb;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $data = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            })
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('data', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', Rule::in(['manajer', 'kasir', 'mekanik', 'pelanggan'])],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $newUser = User::create($data);
        CatatLog::aksi(0, null, 'MANAJEMEN_USER', "Tambah user {$newUser->email} (role {$newUser->role})");

        return back()->with('sukses', 'Akun pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['manajer', 'kasir', 'mekanik', 'pelanggan'])],
        ]);

        if ($user->id === auth()->id() && $data['role'] !== 'manajer') {
            return back()->with('galat', 'Anda tidak dapat menurunkan peran akun Anda sendiri.');
        }

        if ($request->filled('password')) {
            $request->validate(['password' => ['string', 'min:6']]);
            $data['password'] = $request->input('password');
        }

        $user->update($data);
        CatatLog::aksi(0, null, 'MANAJEMEN_USER', "Ubah user {$user->email} (role {$user->role})");

        return back()->with('sukses', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('galat', 'Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        try {
            $email = $user->email;
            $user->delete();
            CatatLog::aksi(0, null, 'MANAJEMEN_USER', "Hapus user {$email}");
        } catch (QueryException $e) {
            return back()->with('galat', PesanDb::dari($e));
        }

        return back()->with('sukses', 'Akun pengguna berhasil dihapus.');
    }
}
