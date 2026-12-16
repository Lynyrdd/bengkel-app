# MotoX Service Center (Sistem Informasi Bengkel & Servis Kendaraan)

Aplikasi web manajemen bengkel motor berbasis **Laravel 12** dan **MariaDB / MySQL** dengan pendekatan **Database-First Architecture**. Seluruh aturan bisnis kritis—pencegahan perebutan antrean Work Order (*row-level locking*), validasi kilometer masuk, validasi kompatibilitas suku cadang per model motor, pemotongan stok otomatis, penguncian harga historis, pencatatan audit log berpartisi, hingga pembuatan pengingat servis otomatis—ditegakkan langsung di level RDBMS melalui **Stored Procedure**, **Trigger**, **Function**, **View**, dan **Event Scheduler**.

---

## Arsitektur Sistem

- **Backend**: Laravel 12 (PHP 8.2+)
- **Database**: MariaDB 10.4+ / MySQL 8.0+ (InnoDB, `utf8mb4`)
- **Koneksi Database**: **Single-User Architecture** (satu `DB_USERNAME` pada `.env`, tanpa pemisahan user database `aplikasi`/`laporan`/`admin` dan tanpa klausa `DEFINER`). Hak akses peran ditegakkan oleh middleware aplikasi (`CekPeran`).
- **Frontend**: Blade + Tailwind CSS v4 (Vite) dengan dukungan **Light & Dark Mode** (`localStorage` + `prefers-color-scheme`) dan tata letak responsif (*mobile drawer* hingga *desktop sidebar*).

---

## Peran Pengguna & Hak Akses (RBAC)

| Peran (`users.role`) | Akun Uji (`03_seed-v2.sql`) | Wewenang Utama |
| :--- | :--- | :--- |
| `manajer` | `manajer@motox.test` | Mengelola seluruh data master (Merek & Model, Kategori Part, Suku Cadang & Kompatibilitas, Jasa Servis, Mekanik, Manajemen User), operasional WO, pengingat servis, serta seluruh laporan analitik dan audit log. |
| `kasir` | `kasir@motox.test` | Mengelola data Pelanggan & Kendaraan, mendaftarkan Work Order (`ANTRIAN`), menambah item jasa/part, mengelola Pengingat Servis, dan mengakses laporan operasional. |
| `mekanik` | `mekanik@motox.test` | Mengambil WO terdepan secara otomatis (`sp_ambil_wo_berikutnya`), menambahkan jasa (`sp_tambah_jasa_wo`) & suku cadang, serta menyelesaikan WO (`sp_selesaikan_wo`). |
| `pelanggan` | `pelanggan@motox.test` | Mengakses Portal Pelanggan (`/portal-pelanggan`) untuk memantau daftar motor miliknya, jadwal pengingat servis, dan riwayat servis. |

---

## Dokumentasi Skema Database (16 Tabel — Normal 3NF)

1. **`users`**: Menyimpan akun autentikasi (`id`, `name`, `email`, `password`, `role`: `pelanggan`, `mekanik`, `kasir`, `manajer`).
2. **`migrations`**: Pencatat riwayat migrasi Laravel.
3. **`merek_kendaraan`**: Master merek motor (`id_merek`, `nama_merek` unik).
4. **`model_kendaraan`**: Master tipe/model kendaraan (`id_model`, `id_merek` FK ke `merek_kendaraan`, `nama_model`, `tahun_produksi`).
5. **`pelanggan`**: Data pemilik kendaraan (`id_pelanggan`, `user_id` FK opsional ke `users`, `nama_pelanggan`, `no_hp` unik, `alamat`).
6. **`kendaraan`**: Unit kendaraan pelanggan (`id_kendaraan`, `id_pelanggan` FK, `id_model` FK, `no_polisi` unik, `no_rangka` unik, `km_terakhir`).
7. **`kategori_suku_cadang`**: Hierarki kategori bertingkat (*self-referencing* `id_induk` FK ke `id_kategori`, `nama_kategori`).
8. **`suku_cadang`**: Master katalog suku cadang (`id_suku_cadang`, `id_kategori` FK, `kode_part` unik, `nama_part`, `harga_jual`, `stok`).
9. **`kompatibilitas_suku_cadang`**: Tabel relasi *many-to-many* (`id_suku_cadang`, `id_model`) yang menentukan suku cadang sah untuk model kendaraan tertentu.
10. **`jasa_servis`**: Master jenis layanan servis (`id_jasa`, `kode_jasa` unik, `nama_jasa`, `harga_jasa`, `interval_km`, `interval_bulan`).
11. **`mekanik`**: Profil mekanik bengkel (`id_mekanik`, `user_id` FK opsional ke `users`, `kode_mekanik` unik, `nama_mekanik`, `persentase_komisi`, `status_aktif`).
12. **`work_order`**: Header transaksi servis (`id_wo`, `id_kendaraan` FK, `id_mekanik` FK nullable, `nomor_antrean`, `tanggal_masuk`, `tanggal_selesai`, `km_masuk`, `status_wo`: `ANTRIAN`/`DIKERJAKAN`/`SELESAI`/`BATAL`, `total_biaya`). Dilengkapi *composite index* (`idx_wo_status_antrean`, `idx_wo_status_tgl_mekanik`, `idx_wo_status_mekanik`, `idx_wo_status_kendaraan`).
13. **`detail_wo_jasa`**: Rincian jasa per WO (`id_detail_jasa`, `id_wo` FK, `id_jasa` FK, `harga_jasa_saat_itu`).
14. **`detail_wo_suku_cadang`**: Rincian suku cadang terpasang per WO (`id_detail_part`, `id_wo` FK, `id_suku_cadang` FK, `qty`, `harga_jual_saat_itu`).
15. **`log_aktivitas_wo`**: Audit perubahan status WO (`id_log`, `id_wo`, `status_lama`, `status_baru`, `keterangan`, `waktu_log`) yang dipartisi `PARTITION BY RANGE (YEAR(waktu_log))` (`p2024`, `p2025`, `p2026`, `p_future`).
16. **`pengingat_servis`**: Jadwal servis berkala berikutnya (`id_pengingat`, `id_wo` FK, `id_kendaraan` FK, `id_jasa` FK, `target_km`, `target_tanggal`, `status_pengingat`: `MENUNGGU`/`TERKIRIM`/`SELESAI`).

---

## Dokumentasi Objek Database (`02_object.sql`)

### Views (4 View)
| Nama View | Deskripsi & Kolom Utama |
| :--- | :--- |
| **`v_antrean_aktif`** | Menampilkan WO berstatus `ANTRIAN` dan `DIKERJAKAN` beserta plat nomor, model motor, dan nama mekanik (`id_wo`, `nomor_antrean`, `no_polisi`, `nama_model`, `status_wo`, `mekanik`). |
| **`v_laporan_komisi_mekanik`** | Rekap komisi bulanan per mekanik menggunakan `fn_hitung_komisi_mekanik` dan `RANK() OVER (...)` (`id_mekanik`, `nama_mekanik`, `bulan`, `tahun`, `total_komisi`, `peringkat`). |
| **`v_pelanggan_masked`** | Menyajikan data pelanggan untuk modul laporan dengan nomor HP disamarkan (`CONCAT(LEFT(no_hp, 4), '****', RIGHT(no_hp, 3))`) pada kolom `no_hp_disamarkan`. |
| **`v_top3_part_per_model`** | Menampilkan 3 suku cadang terlaris per model kendaraan pada WO `SELESAI` menggunakan CTE `RekapPart` dan `DENSE_RANK() OVER (...)` (`nama_model`, `nama_part`, `total_terjual`, `ranking`). |

### Stored Procedures (8 Prosedur)
| Nama Prosedur | Parameter | Fungsi |
| :--- | :--- | :--- |
| **`sp_ambil_wo_berikutnya`** | `IN p_id_mekanik INT` | Memastikan mekanik belum memiliki WO berstatus `DIKERJAKAN`, mengunci 1 baris antrean terdepan dengan `FOR UPDATE`, lalu mengubah statusnya menjadi `DIKERJAKAN`. Melempar `SIGNAL SQLSTATE '45000'` jika mekanik masih aktif bekerja atau antrean kosong. |
| **`sp_tambah_jasa_wo`** | `IN p_id_wo INT, IN p_id_jasa INT` | Mengambil `harga_jasa` master saat itu, menyimpannya ke `detail_wo_jasa.harga_jasa_saat_itu`, dan menambahkan nominal ke `work_order.total_biaya` dalam transaksi atomik. |
| **`sp_hapus_jasa_wo`** | `IN p_id_wo INT, IN p_id_detail_jasa INT` | Menghapus baris `detail_wo_jasa` pada WO berstatus `ANTRIAN`/`DIKERJAKAN` dan mengurangi `work_order.total_biaya` secara atomik. |
| **`sp_hapus_part_wo`** | `IN p_id_wo INT, IN p_id_detail_part INT` | Menghapus baris `detail_wo_suku_cadang` pada WO berstatus `ANTRIAN`/`DIKERJAKAN`, mengembalikan `suku_cadang.stok`, dan mengurangi `work_order.total_biaya`. |
| **`sp_batalkan_wo`** | `IN p_id_wo INT` | Membatalkan WO berstatus `ANTRIAN`/`DIKERJAKAN` menjadi `BATAL`, mengembalikan stok seluruh suku cadang yang terpasang, dan memicu pencatatan ke `log_aktivitas_wo`. |
| **`sp_selesaikan_wo`** | `IN p_id_wo INT` | Mengubah `status_wo` dari `DIKERJAKAN` menjadi `SELESAI` dan mengisi `tanggal_selesai = NOW()`. Melempar `SIGNAL SQLSTATE '45000'` jika WO tidak ditemukan atau statusnya bukan `DIKERJAKAN`. |
| **`sp_generate_kendaraan_uji`** | `IN p_jumlah INT` | Menghasilkan data uji `pelanggan` dan `kendaraan` secara massal. |
| **`sp_generate_wo_uji`** | `IN p_jumlah INT, IN p_mulai DATETIME, IN p_akhir DATETIME` | Menghasilkan puluhan ribu transaksi `work_order` beserta detail jasa dan suku cadang untuk pengujian performa index (`>= 50.000` baris). |

### Triggers (4 Trigger)
| Nama Trigger | Waktu & Tabel | Fungsi |
| :--- | :--- | :--- |
| **`trg_cek_km_kendaraan`** | `BEFORE INSERT ON work_order` | Membandingkan `NEW.km_masuk` dengan `kendaraan.km_terakhir`. Jika lebih kecil, membatalkan insert dengan `SIGNAL SQLSTATE '45000'`. |
| **`trg_validasi_dan_potong_stok`** | `BEFORE INSERT ON detail_wo_suku_cadang` | Memvalidasi kompatibilitas suku cadang terhadap model motor pada `kompatibilitas_suku_cadang`, mengunci baris stok (`FOR UPDATE`), menolak jika tidak cocok/stok kurang, mengunci `harga_jual_saat_itu`, dan memotong `suku_cadang.stok`. |
| **`trg_update_total_part`** | `AFTER INSERT ON detail_wo_suku_cadang` | Menambahkan `NEW.qty * NEW.harga_jual_saat_itu` ke `work_order.total_biaya`. |
| **`trg_after_update_wo`** | `AFTER UPDATE ON work_order` | Mencatat perubahan status ke `log_aktivitas_wo`. Jika status berubah menjadi `SELESAI`, memperbarui `kendaraan.km_terakhir` dan membuat baris otomatis di `pengingat_servis` untuk jasa yang memiliki `interval_km` atau `interval_bulan`. |

### Function & Event
- **Function `fn_hitung_komisi_mekanik(p_id_mekanik, p_bulan, p_tahun)`**: Menghitung total komisi mekanik dari akumulasi `detail_wo_jasa.harga_jasa_saat_itu` pada WO `SELESAI` di bulan/tahun tertentu dikalikan `mekanik.persentase_komisi / 100`.
- **Event `evt_kirim_pengingat_servis`**: Berjalan setiap 1 hari (`EVERY 1 DAY`) untuk mengubah status `pengingat_servis` dari `MENUNGGU` menjadi `TERKIRIM` apabila `target_tanggal <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)`. Penjadwalan harian yang setara juga terdaftar di [routes/console.php](file:///c:/server/www/bengkel-app/routes/console.php) melalui command `php artisan pengingat:kirim`.

---

## Instalasi & Menjalankan Proyek

1. Salin `.env.example` ke `.env` dan sesuaikan koneksi database tunggal (`DB_CONNECTION=mysql`, `DB_DATABASE=db_bengkel`, `DB_USERNAME=root`, `DB_PASSWORD=`).
2. Jalankan instalasi dependensi dan build aset:
   ```bash
   composer install
   npm install
   npm run build
   ```
3. Impor skema database berurutan (`database/sql/01_ddl.sql`, `database/sql/02_object.sql`, `database/sql/03_seed-v2.sql`) atau jalankan `php artisan migrate`.
4. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```

---

## Pengujian Otomatis

Seluruh aturan bisnis PRD (AB-1 s.d. AB-7), RBAC, error handler (`403`/`404`), dan modul laporan (termasuk **Recursive CTE** `WITH RECURSIVE kategori_tree` dan **Window Function** `LAG() OVER (...)`) diuji menggunakan PHPUnit terhadap database `db_bengkel`:

```bash
php artisan test
```
