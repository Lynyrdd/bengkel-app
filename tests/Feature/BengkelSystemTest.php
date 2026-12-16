<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BengkelSystemTest extends TestCase
{
    private function userByRole(string $role): User
    {
        return User::where('role', $role)->firstOrFail();
    }

    public function test_halaman_publik_dan_error_handler_tampil_benar(): void
    {
        $this->get('/')->assertOk()->assertSee('MotoX Service Center');
        $this->get('/login')->assertOk()->assertSee('Masuk ke Sistem');
        $this->get('/register')->assertOk()->assertSee('Daftar Akun Pelanggan');
        $this->get('/halaman-yang-tidak-ada-404')->assertStatus(404)->assertSee('Halaman Tidak Ditemukan');
    }

    public function test_rbac_memisahkan_hak_akses_antar_peran(): void
    {
        $pelanggan = $this->userByRole('pelanggan');
        $kasir = $this->userByRole('kasir');
        $mekanik = $this->userByRole('mekanik');
        $manajer = $this->userByRole('manajer');

        // Pelanggan hanya boleh ke portal-pelanggan, ditolak 403 di dashboard & users
        $this->actingAs($pelanggan)->get('/portal-pelanggan')->assertOk()->assertSee('Tambah Kendaraan Saya');
        $this->actingAs($pelanggan)->get('/profil')->assertOk()->assertSee('Kelola Akun Pribadi');
        $this->actingAs($pelanggan)->get('/dashboard')->assertStatus(403)->assertSee('Akses Ditolak');
        $this->actingAs($pelanggan)->get('/users')->assertStatus(403);

        // Pelanggan dapat menambah, mengubah, dan menghapus motor miliknya sendiri
        $noPolUji = 'BM 9999 TST';
        $noRangkaUji = 'MH1TEST99999999';
        try {
            $this->actingAs($pelanggan)->post('/portal-pelanggan/kendaraan', [
                'id_model'    => 1,
                'no_polisi'   => $noPolUji,
                'no_rangka'   => $noRangkaUji,
                'km_terakhir' => 12345,
            ])->assertSessionHas('sukses');

            $this->assertDatabaseHas('kendaraan', [
                'no_polisi'   => $noPolUji,
                'km_terakhir' => 12345,
            ]);

            $idKendaraanUji = (int) DB::table('kendaraan')->where('no_polisi', $noPolUji)->value('id_kendaraan');

            $this->actingAs($pelanggan)->put("/portal-pelanggan/kendaraan/{$idKendaraanUji}", [
                'id_model'    => 2,
                'no_polisi'   => $noPolUji,
                'no_rangka'   => $noRangkaUji,
                'km_terakhir' => 15000,
            ])->assertSessionHas('sukses');

            $this->assertDatabaseHas('kendaraan', [
                'id_kendaraan' => $idKendaraanUji,
                'id_model'     => 2,
                'km_terakhir'  => 15000,
            ]);

            $this->actingAs($pelanggan)->delete("/portal-pelanggan/kendaraan/{$idKendaraanUji}")
                ->assertSessionHas('sukses');

            $this->assertDatabaseMissing('kendaraan', [
                'id_kendaraan' => $idKendaraanUji,
            ]);
        } finally {
            DB::table('kendaraan')->where('no_polisi', $noPolUji)->delete();
        }

        $this->actingAs($mekanik)->get('/wo')->assertOk();
        $this->actingAs($mekanik)->get('/wo/baru')->assertStatus(403);
        $this->actingAs($mekanik)->post('/wo', [])->assertStatus(403);
        $this->actingAs($mekanik)->get('/api/cari-pelanggan')->assertStatus(403);
        $this->actingAs($mekanik)->get('/users')->assertStatus(403);
        $this->actingAs($mekanik)->get('/laporan/komisi')->assertStatus(403);

        $this->actingAs($kasir)->get('/dashboard')->assertOk();
        $this->actingAs($kasir)->get('/pelanggan')->assertOk();
        $this->actingAs($kasir)->get('/kendaraan')->assertOk();
        $this->actingAs($kasir)->get('/kendaraan/create')->assertOk();
        $this->actingAs($kasir)->get('/wo/baru')->assertOk();
        $this->actingAs($kasir)->getJson('/api/cari-kendaraan?q=BM')->assertOk()->assertJsonStructure(['results']);
        $this->actingAs($kasir)->getJson('/api/cari-pelanggan?q=Bikers')->assertOk()->assertJsonStructure(['results']);
        $this->actingAs($kasir)->get('/pengingat')->assertOk();
        $pengingatUji = DB::table('pengingat_servis')->where('status_pengingat', '!=', 'SELESAI')->first();
        if ($pengingatUji) {
            $statusAsal = $pengingatUji->status_pengingat;
            $this->actingAs($kasir)->post("/pengingat/{$pengingatUji->id_pengingat}/selesai")->assertSessionHas('sukses');
            $this->assertDatabaseHas('pengingat_servis', [
                'id_pengingat'     => $pengingatUji->id_pengingat,
                'status_pengingat' => 'SELESAI',
            ]);
            DB::table('pengingat_servis')->where('id_pengingat', $pengingatUji->id_pengingat)->update(['status_pengingat' => $statusAsal]);
        }
        $this->actingAs($kasir)->get('/users')->assertStatus(403);
        $this->actingAs($kasir)->get('/laporan/komisi')->assertStatus(403);
        $this->actingAs($kasir)->get('/log-aktivitas')->assertStatus(403);
        $this->actingAs($kasir)->get('/suku-cadang')->assertStatus(403);

        $this->actingAs($manajer)->get('/dashboard')->assertOk();
        $this->actingAs($manajer)->get('/merek-model')->assertOk();
        $this->actingAs($manajer)->get('/kategori')->assertOk();
        $this->actingAs($manajer)->get('/suku-cadang')->assertOk();
        $this->actingAs($manajer)->get('/jasa-servis')->assertOk();
        $this->actingAs($manajer)->get('/mekanik')->assertOk();
        $this->actingAs($manajer)->get('/users')->assertOk();
    }

    public function test_semua_modul_laporan_dan_log_berjalan_dengan_single_user_db(): void
    {
        $manajer = $this->userByRole('manajer');

        $this->actingAs($manajer)->get('/laporan/komisi')->assertOk();
        $this->actingAs($manajer)->get('/laporan/top-part')->assertOk();
        $this->actingAs($manajer)->get('/laporan/kategori-induk')->assertOk();
        $this->actingAs($manajer)->get('/laporan/selang-servis')->assertOk();
        $this->actingAs($manajer)->get('/log-aktivitas')->assertOk();
    }

    public function test_alur_wo_lengkap_dan_aturan_bisnis_rdbms(): void
    {
        $kasir = $this->userByRole('kasir');
        $mekanikUser = $this->userByRole('mekanik');

        $kendaraan = DB::table('kendaraan')
            ->whereNotIn('id_kendaraan', function ($q) {
                $q->select('id_kendaraan')
                    ->from('work_order')
                    ->whereIn('status_wo', ['ANTRIAN', 'DIKERJAKAN']);
            })
            ->first();
        $jasa = DB::table('jasa_servis')->whereNotNull('interval_km')->first()
            ?? DB::table('jasa_servis')->first();

        $partCocok = DB::table('kompatibilitas_suku_cadang as ks')
            ->join('suku_cadang as sc', 'ks.id_suku_cadang', '=', 'sc.id_suku_cadang')
            ->where('ks.id_model', $kendaraan->id_model)
            ->where('sc.stok', '>=', 2)
            ->select('sc.*')
            ->first();

        $partTidakCocok = DB::table('suku_cadang')
            ->whereNotIn('id_suku_cadang', function ($q) use ($kendaraan) {
                $q->select('id_suku_cadang')
                    ->from('kompatibilitas_suku_cadang')
                    ->where('id_model', $kendaraan->id_model);
            })
            ->first();

        $this->assertNotNull($kendaraan);
        $this->assertNotNull($jasa);
        $this->assertNotNull($partCocok);

        $idMekanikTest = (int) ($mekanikUser->mekanik?->id_mekanik ?? 0);
        $tempMekanikId = null;
        if ($idMekanikTest === 0) {
            $tempMekanikId = DB::table('mekanik')->insertGetId([
                'kode_mekanik'      => 'TST-99',
                'nama_mekanik'      => 'Mekanik Uji Otomatis',
                'persentase_komisi' => 10.00,
                'status_aktif'      => 1,
            ]);
            $idMekanikTest = $tempMekanikId;
        }

        $kmAwal = (int) $kendaraan->km_terakhir;
        $kmBaru = $kmAwal + 500;
        $stokAwal = (int) $partCocok->stok;
        $hargaJasaAwal = (float) $jasa->harga_jasa;

        $woId = null;
        $woDiambilId = null;

        try {
            // AB-3 Negative Test: km_masuk < km_terakhir harus ditolak trigger
            if ($kmAwal > 0) {
                $this->actingAs($kasir)->post('/wo', [
                    'id_kendaraan' => $kendaraan->id_kendaraan,
                    'km_masuk'     => $kmAwal - 1,
                ])->assertSessionHas('galat');
            }

            // Buat WO valid -> status ANTRIAN
            $this->actingAs($kasir)->post('/wo', [
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'km_masuk'     => $kmBaru,
            ])->assertRedirect(route('wo.index'))->assertSessionHas('sukses');

            $woId = (int) DB::table('work_order')->max('id_wo');
            $this->assertDatabaseHas('work_order', [
                'id_wo'     => $woId,
                'status_wo' => 'ANTRIAN',
            ]);

            // Negative Test: Motor yang sudah punya WO aktif tidak boleh didaftarkan lagi
            $this->actingAs($kasir)->post('/wo', [
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'km_masuk'     => $kmBaru + 10,
            ])->assertSessionHas('galat');

            // AB-1: Mekanik ambil WO berikutnya via sp_ambil_wo_berikutnya
            $this->actingAs($mekanikUser)->post('/wo/ambil', [
                'id_mekanik' => $idMekanikTest,
            ])->assertSessionHas('sukses');

            $woDiambilId = (int) DB::table('work_order')
                ->where('id_mekanik', $idMekanikTest)
                ->where('status_wo', 'DIKERJAKAN')
                ->value('id_wo');
            $this->assertGreaterThan(0, $woDiambilId);

            // AB-1 Negative Test: Mekanik yang masih DIKERJAKAN tidak boleh ambil WO lagi
            $this->actingAs($mekanikUser)->post('/wo/ambil', [
                'id_mekanik' => $idMekanikTest,
            ])->assertSessionHas('galat');

            // Set WO uji kita ke DIKERJAKAN agar bisa diuji penyelesaiannya secara terisolasi
            DB::table('work_order')
                ->where('id_wo', $woId)
                ->update(['id_mekanik' => $idMekanikTest, 'status_wo' => 'DIKERJAKAN']);

            // Negative Test: WO kosong (0 jasa & 0 part) tidak boleh diselesaikan
            $this->actingAs($mekanikUser)->post("/wo/{$woId}/selesai")
                ->assertSessionHas('galat');

            // AB-2 Negative Test: Part tidak kompatibel ditolak trigger
            if ($partTidakCocok) {
                $this->actingAs($mekanikUser)->post("/wo/{$woId}/part", [
                    'id_suku_cadang' => $partTidakCocok->id_suku_cadang,
                    'qty'            => 1,
                ])->assertSessionHas('galat');
            }

            // AB-2 Positive Test: Part kompatibel berhasil, stok terpotong otomatis
            $this->actingAs($mekanikUser)->post("/wo/{$woId}/part", [
                'id_suku_cadang' => $partCocok->id_suku_cadang,
                'qty'            => 1,
            ])->assertSessionHas('sukses');

            $stokSetelah = (int) DB::table('suku_cadang')
                ->where('id_suku_cadang', $partCocok->id_suku_cadang)
                ->value('stok');
            $this->assertSame($stokAwal - 1, $stokSetelah);

            // Hapus part via SP sp_hapus_part_wo -> stok kembali & lalu pasang lagi
            $detailPartId = (int) DB::table('detail_wo_suku_cadang')
                ->where('id_wo', $woId)
                ->value('id_detail_part');
            $this->actingAs($mekanikUser)->delete("/wo/{$woId}/part/{$detailPartId}")
                ->assertSessionHas('sukses');
            $this->assertSame($stokAwal, (int) DB::table('suku_cadang')->where('id_suku_cadang', $partCocok->id_suku_cadang)->value('stok'));

            $this->actingAs($mekanikUser)->post("/wo/{$woId}/part", [
                'id_suku_cadang' => $partCocok->id_suku_cadang,
                'qty'            => 1,
            ])->assertSessionHas('sukses');

            // Tambah jasa via SP sp_tambah_jasa_wo, uji hapus jasa, lalu tambah lagi
            $this->actingAs($mekanikUser)->post("/wo/{$woId}/jasa", [
                'id_jasa' => $jasa->id_jasa,
            ])->assertSessionHas('sukses');

            $detailJasaId = (int) DB::table('detail_wo_jasa')
                ->where('id_wo', $woId)
                ->value('id_detail_jasa');
            $this->actingAs($mekanikUser)->delete("/wo/{$woId}/jasa/{$detailJasaId}")
                ->assertSessionHas('sukses');

            $this->actingAs($mekanikUser)->post("/wo/{$woId}/jasa", [
                'id_jasa' => $jasa->id_jasa,
            ])->assertSessionHas('sukses');

            // Selesaikan WO via SP sp_selesaikan_wo
            $this->actingAs($mekanikUser)->post("/wo/{$woId}/selesai")
                ->assertSessionHas('sukses');

            $woSelesai = DB::table('work_order')->where('id_wo', $woId)->first();
            $this->assertSame('SELESAI', $woSelesai->status_wo);

            // AB-5: Ubah harga master tidak boleh mengubah harga historis WO
            DB::table('jasa_servis')
                ->where('id_jasa', $jasa->id_jasa)
                ->update(['harga_jasa' => $hargaJasaAwal + 15000]);

            $hargaHistoris = (float) DB::table('detail_wo_jasa')
                ->where('id_wo', $woId)
                ->where('id_jasa', $jasa->id_jasa)
                ->value('harga_jasa_saat_itu');
            $this->assertEquals($hargaJasaAwal, $hargaHistoris);

            // AB-6: Log aktivitas & km_terakhir kendaraan diperbarui
            $this->assertDatabaseHas('log_aktivitas_wo', [
                'id_wo'       => $woId,
                'status_baru' => 'SELESAI',
            ]);
            $this->assertDatabaseHas('kendaraan', [
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'km_terakhir'  => $kmBaru,
            ]);

            // Negative Test: WO yang sudah SELESAI tidak boleh dibatalkan atau disisipi item
            $this->actingAs($kasir)->post("/wo/{$woId}/batal")
                ->assertSessionHas('galat');
            $this->actingAs($kasir)->post("/wo/{$woId}/jasa", ['id_jasa' => $jasa->id_jasa])
                ->assertSessionHas('galat');
            $this->actingAs($kasir)->get("/wo/{$woId}/nota")
                ->assertOk()
                ->assertSee('Nota Rincian Servis');

            // Uji Pembatalan WO pada WO baru: stok part harus kembali dan status menjadi BATAL
            $this->actingAs($kasir)->post('/wo', [
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'km_masuk'     => $kmBaru + 100,
            ])->assertSessionHas('sukses');
            $woBatalId = (int) DB::table('work_order')->max('id_wo');
            $this->actingAs($kasir)->post("/wo/{$woBatalId}/part", [
                'id_suku_cadang' => $partCocok->id_suku_cadang,
                'qty'            => 1,
            ])->assertSessionHas('sukses');
            $this->actingAs($kasir)->post("/wo/{$woBatalId}/batal")
                ->assertSessionHas('sukses');

            $this->assertDatabaseHas('work_order', [
                'id_wo'     => $woBatalId,
                'status_wo' => 'BATAL',
            ]);
            $this->assertDatabaseHas('log_aktivitas_wo', [
                'id_wo'       => $woBatalId,
                'status_baru' => 'BATAL',
            ]);
            $this->assertSame($stokAwal - 1, (int) DB::table('suku_cadang')->where('id_suku_cadang', $partCocok->id_suku_cadang)->value('stok'));

            DB::table('log_aktivitas_wo')->where('id_wo', $woBatalId)->delete();
            DB::table('detail_wo_suku_cadang')->where('id_wo', $woBatalId)->delete();
            DB::table('work_order')->where('id_wo', $woBatalId)->delete();
        } finally {
            if ($woDiambilId && $woDiambilId !== $woId) {
                DB::table('work_order')
                    ->where('id_wo', $woDiambilId)
                    ->update(['id_mekanik' => null, 'status_wo' => 'ANTRIAN']);
                DB::table('log_aktivitas_wo')->where('id_wo', $woDiambilId)->delete();
            }

            DB::table('jasa_servis')
                ->where('id_jasa', $jasa->id_jasa)
                ->update(['harga_jasa' => $hargaJasaAwal]);

            DB::table('suku_cadang')
                ->where('id_suku_cadang', $partCocok->id_suku_cadang)
                ->update(['stok' => $stokAwal]);

            DB::table('kendaraan')
                ->where('id_kendaraan', $kendaraan->id_kendaraan)
                ->update(['km_terakhir' => $kmAwal]);

            if ($woId) {
                DB::table('pengingat_servis')->where('id_wo', $woId)->delete();
                DB::table('log_aktivitas_wo')->where('id_wo', $woId)->delete();
                DB::table('detail_wo_suku_cadang')->where('id_wo', $woId)->delete();
                DB::table('detail_wo_jasa')->where('id_wo', $woId)->delete();
                DB::table('work_order')->where('id_wo', $woId)->delete();
            }

            if ($tempMekanikId) {
                DB::table('mekanik')->where('id_mekanik', $tempMekanikId)->delete();
            }
        }
    }
}
