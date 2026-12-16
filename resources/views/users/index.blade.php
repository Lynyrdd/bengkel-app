@extends('layouts.app')

@section('judul', 'Manajemen User')

@section('isi')
    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 card-elevated mb-6">
        <h2 class="text-base font-semibold mb-3">Tambah Akun Pengguna</h2>
        <form method="POST" action="{{ route('users.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            @csrf
            <input type="text" name="name" required placeholder="Nama akun" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <input type="email" name="email" required placeholder="email@motox.test" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <select name="role" required class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                <option value="kasir">Kasir</option>
                <option value="mekanik">Mekanik</option>
                <option value="manajer">Manajer</option>
                <option value="pelanggan">Pelanggan</option>
            </select>
            <input type="password" name="password" required placeholder="Password min. 6" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm">Tambah User</button>
        </form>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 font-medium">ID</th>
                        <th class="px-4 py-3 font-medium">Nama</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Peran</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @foreach($data as $u)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $u->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $u->email }}</td>
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs px-2 py-0.5 rounded-lg bg-blue-50 text-blue-800 dark:bg-blue-950 dark:text-blue-300 uppercase">{{ $u->role }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" onclick="bukaEditUser({{ $u->id }}, @js($u->name), @js($u->role))" class="min-h-[36px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 text-xs font-medium">Ubah</button>
                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $u) }}" data-confirm="Hapus akun pengguna ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 text-xs font-medium">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($data->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $data->links() }}</div>
        @endif
    </div>

    <div id="edit-user-modal" role="dialog" aria-modal="true" class="fixed inset-0 z-[300] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 shadow-xl">
            <h3 class="text-base font-semibold mb-4">Ubah Akun Pengguna</h3>
            <form id="edit-user-form" method="POST" action="" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-medium mb-1">Nama</label>
                    <input id="edit-user-name" name="name" type="text" required class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Peran</label>
                    <select id="edit-user-role" name="role" required class="w-full min-h-[44px] px-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        <option value="kasir">Kasir</option>
                        <option value="mekanik">Mekanik</option>
                        <option value="manajer">Manajer</option>
                        <option value="pelanggan">Pelanggan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Kata Sandi Baru (Opsional)</label>
                    <input name="password" type="password" placeholder="Kosongkan jika tidak diubah" class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModalUser()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-sm">Batal</button>
                    <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-blue-800 text-white text-sm font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaEditUser(id, name, role) {
            document.getElementById('edit-user-form').action = '/users/' + id;
            document.getElementById('edit-user-name').value = name;
            const sel = document.getElementById('edit-user-role');
            sel.value = role;
            const lbl = sel.closest('.mx-select-wrapper')?.querySelector('.mx-select-trigger span');
            if (lbl && sel.selectedIndex >= 0) lbl.textContent = sel.options[sel.selectedIndex].text;
            const m = document.getElementById('edit-user-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function tutupModalUser() {
            const m = document.getElementById('edit-user-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutupModalUser(); });
        document.getElementById('edit-user-modal')?.addEventListener('click', (e) => { if (e.target.id === 'edit-user-modal') tutupModalUser(); });
    </script>
@endsection
