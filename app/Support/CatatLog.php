<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatatLog
{
    public static function aksi(int $idWo, ?string $statusLama, string $statusBaru, string $keterangan): void
    {
        $user = Auth::user();
        $aktor = $user ? "{$user->name} ({$user->role})" : 'Sistem';
        $pesan = Str::limit("[{$aktor}] {$keterangan}", 255, '...');

        DB::table('log_aktivitas_wo')->insert([
            'id_wo'       => $idWo,
            'status_lama' => $statusLama ? Str::limit($statusLama, 20, '') : null,
            'status_baru' => Str::limit($statusBaru, 20, ''),
            'keterangan'  => $pesan,
            'waktu_log'   => now(),
        ]);
    }
}
