<?php

namespace App\Support;

use Illuminate\Database\QueryException;

class PesanDb
{
    public static function dari(QueryException $e): string
    {
        $info = $e->errorInfo ?? [];
        $sqlState = $info[0] ?? null;
        $driverCode = $info[1] ?? null;
        $rawMessage = (string) ($info[2] ?? '');

        // Penolakan bisnis dari Stored Procedure atau Trigger (SIGNAL SQLSTATE '45000' / MySQL 1644)
        if ($sqlState === '45000' || $driverCode === 1644) {
            if ($rawMessage !== '') {
                return $rawMessage;
            }
        }

        if ($driverCode === 1062) {
            return 'Data duplikat terdeteksi. Periksa kembali kode atau nomor unik yang dimasukkan.';
        }

        if ($driverCode === 1451) {
            return 'Data tidak dapat dihapus karena masih digunakan oleh transaksi atau relasi lain.';
        }

        if ($driverCode === 1452) {
            return 'Referensi data induk tidak ditemukan. Pastikan pilihan relasi masih tersedia.';
        }

        report($e);

        return 'Terjadi kesalahan pada database. Silakan coba lagi.';
    }
}
