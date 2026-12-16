<?php

namespace App\Support;

use Illuminate\Database\QueryException;

class PesanDb
{
    public static function dari(QueryException $e): string
    {
        $info = $e->errorInfo ?? [];

        // Penolakan yang sengaja dibuat di SP/trigger (SIGNAL SQLSTATE '45000')
        if (($info[0] ?? null) === '45000' && ! empty($info[2])) {
            return (string) $info[2];
        }

        // Galat lain: catat ke log, tampilkan kalimat umum
        report($e);

        return 'Terjadi kesalahan pada database. Silakan coba lagi.';
    }
}