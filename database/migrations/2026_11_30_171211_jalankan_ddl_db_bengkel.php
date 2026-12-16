<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'migrasi';

    public function up(): void
    {
        
                // Lewati jika skema sudah ada (mis. database lokal yang sudah berisi).
        if (Schema::connection('migrasi')->hasTable('pelanggan')) {
            return;
        }

        $sql = file_get_contents(database_path('sql/db_bengkel.sql'));

        // objek dimiliki user migrasi (pemilik_admin), bukan user lama
        $sql = preg_replace('/DEFINER=`[^`]+`@`[^`]+`\s*/', '', $sql);

        $db = DB::connection('migrasi');
        $delimiter = ';';
        $buffer = '';

        foreach (preg_split('/\R/', $sql) as $line) {
            $trim = trim($line);

            if ($buffer === '' && ($trim === '' || str_starts_with($trim, '--'))) {
                continue;
            }
            if (preg_match('/^DELIMITER\s+(\S+)/i', $trim, $m)) {
                $delimiter = $m[1];
                continue;
            }

            $buffer .= $line . "\n";

            if (str_ends_with(rtrim($line), $delimiter)) {
                $stmt = rtrim($buffer);
                $stmt = substr($stmt, 0, -strlen($delimiter));
                if (trim($stmt) !== '') {
                    $db->unprepared($stmt);
                }
                $buffer = '';
            }
        }
    }

    public function down(): void
    {
        // sengaja kosong: struktur tidak dihapus lewat migrasi
    }
};