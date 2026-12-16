<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pengingat:kirim', function () {
    $terdampak = DB::update("
        UPDATE pengingat_servis
        SET status_pengingat = 'TERKIRIM'
        WHERE status_pengingat = 'MENUNGGU'
          AND target_tanggal IS NOT NULL
          AND target_tanggal <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ");

    $this->info("Pengingat servis jatuh tempo (<= 7 hari) diperbarui: {$terdampak} baris menjadi TERKIRIM.");
})->purpose('Menandai pengingat servis jatuh tempo (<= 7 hari) menjadi TERKIRIM');

Schedule::command('pengingat:kirim')->daily();
