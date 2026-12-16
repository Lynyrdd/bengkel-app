# Product Requirements Document (PRD)
## Proyek 6: Sistem Informasi Bengkel & Servis Kendaraan (MotoX Service Center)

---

## 1. Ringkasan Eksekutif & Tujuan Sistem
Sistem Informasi Bengkel & Servis Kendaraan adalah aplikasi web berbasis **Laravel** yang terintegrasi penuh dengan arsitektur database relasional **MariaDB / MySQL** (*Database-First Architecture*). Seluruh aturan bisnis kritis—mulai dari pencegahan perebutan antrean Work Order (*concurrency control*), validasi kompatibilitas suku cadang terhadap model kendaraan, pemotongan stok otomatis, penguncian harga historis, validasi kilometer kendaraan, hingga pembuatan pengingat servis otomatis—ditegakkan langsung di level **RDBMS** melalui *Stored Procedure*, *Function*, *Trigger*, *Constraint*, *View*, dan *Event Scheduler*.

### Penyesuaian Koneksi Database (Single-User Architecture)
Sesuai kebutuhan implementasi dan deploy:
- Aplikasi menggunakan **satu user database tunggal** (`DB_USERNAME` standar di `.env`, tanpa pemisahan multi-user database `aplikasi`/`laporan`/`admin` dan tanpa klausa `DEFINER` yang terikat host tertentu).
- Pemisahan hak akses antar peran pengguna (`manajer`, `kasir`, `mekanik`, `pelanggan`) ditegakkan di lapisan **Aplikasi Laravel** (*Middleware* & *Role-Based Access Control*), sementara kerahasiaan data laporan (seperti penyamaran nomor HP pelanggan) tetap dijaga dengan mewajibkan modul laporan membaca dari `VIEW` database (`v_pelanggan_masked`, `v_laporan_komisi_mekanik`, `v_antrean_aktif`, `v_top3_part_per_model`).

---

## 2. Arsitektur & Spesifikasi Teknologi
- **Backend Framework:** Laravel 11 / 12 (PHP 8.2+)
- **Database Engine:** MariaDB 10.4+ / MySQL 8.0+ (InnoDB Storage Engine, `utf8mb4`)
- **Frontend Stack:** Blade / Inertia.js + React + Tailwind CSS + shadcn/ui (Clean Minimalist UI dengan dukungan Light/Dark Mode)
- **Target Deployment:** aaPanel (Linux Server) dengan skema database terpisah (`01_ddl.sql`, `02_object.sql`, `03_seed-v2.sql`)

---

## 3. Aktor & Matriks Hak Akses (RBAC Aplikasi)

| Peran (`users.role`) | Tanggung Jawab & Hak Akses Utama |
| :--- | :--- |
| **Manajer (`manajer`)** | Mengelola data master (Merek, Model, Kategori Suku Cadang bertingkat, Suku Cadang, Kompatibilitas, Jasa Servis, Mekanik, Manajemen User), melihat seluruh laporan analitik (Komisi Mekanik, Top 3 Part per Model, Penjualan per Kategori Induk, Rata-rata Selang Servis), memantau audit log (`log_aktivitas_wo`), serta mengakses data pelanggan tersamar (`v_pelanggan_masked`) pada modul laporan. |
| **Kasir / Front Desk (`kasir`)** | Mendaftarkan pelanggan dan kendaraan baru, membuat Work Order (WO) baru masuk ke status `ANTRIAN` (memicu validasi KM masuk), menambahkan item jasa/suku cadang ke WO, memantau papan antrean aktif (`v_antrean_aktif`), serta mengelola status pengingat servis (`pengingat_servis`). |
| **Mekanik (`mekanik`)** | Mengambil WO berikutnya secara otomatis dari antrean terdepan (`CALL sp_ambil_wo_berikutnya`), menambahkan jasa (`CALL sp_tambah_jasa_wo`) atau suku cadang pada WO yang sedang dikerjakannya, dan menyelesaikan WO (`CALL sp_selesaikan_wo`). |
| **Pelanggan (`pelanggan`)** | Melihat daftar kendaraan miliknya, memantau status antrean servis aktif secara *real-time*, melihat riwayat servis kendaraan, dan mengecek jadwal pengingat servis berikutnya (`pengingat_servis`). |

---

## 4. Skema Database & Aturan Bisnis (Database-First Enforcement)

### 4.1 Daftar Tabel Utama (16 Tabel — Normal 3NF)
1. **`users`**: Akun autentikasi sistem dengan kolom `role` (`pelanggan`, `mekanik`, `kasir`, `manajer`).
2. **`migrations`**: Pencatat riwayat migrasi Laravel.
3. **`merek_kendaraan`**: Master merek motor (`Honda`, `Yamaha`, `Suzuki`).
4. **`model_kendaraan`**: Master tipe/model kendaraan yang berelasi ke `merek_kendaraan`.
5. **`pelanggan`**: Data pemilik kendaraan (opsional tertaut ke `users.id`).
6. **`kendaraan`**: Data unit motor (`no_polisi`, `no_rangka` unik, `km_terakhir` sebagai acuan validasi).
7. **`kategori_suku_cadang`**: Hierarki kategori bertingkat (*self-referencing* `id_induk` $ightarrow$ `id_kategori`).
8. **`suku_cadang`**: Master katalog suku cadang beserta `harga_jual` dan `stok` terkini.
9. **`kompatibilitas_suku_cadang`**: Tabel relasi *many-to-many* penentu suku cadang mana yang sah dipasang pada `id_model` tertentu.
10. **`jasa_servis`**: Master jenis layanan servis beserta `harga_jasa`, `interval_km`, dan `interval_bulan`.
11. **`mekanik`**: Profil mekanik bengkel (opsional tertaut ke `users.id`) beserta `persentase_komisi`.
12. **`work_order`**: Header transaksi servis (`status_wo`: `ANTRIAN`, `DIKERJAKAN`, `SELESAI`, `BATAL`; `km_masuk`; `total_biaya`).
13. **`detail_wo_jasa`**: Rincian jasa servis per WO beserta `harga_jasa_saat_itu`.
14. **`detail_wo_suku_cadang`**: Rincian suku cadang terpasang per WO beserta `qty` dan `harga_jual_saat_itu`.
15. **`log_aktivitas_wo`**: Tabel audit perubahan status WO yang dipartisi berdasarkan rentang tahun (`PARTITION BY RANGE (YEAR(waktu_log))` untuk `p2024`, `p2025`, `p2026`, `p_future`).
16. **`pengingat_servis`**: Jadwal servis berkala berikutnya (`target_km`, `target_tanggal`, `status_pengingat`: `MENUNGGU`, `TERKIRIM`, `SELESAI`).

### 4.2 Penegakan Aturan Bisnis oleh Objek Database

| No | Aturan Bisnis Proyek 6 | Implementasi Objek Database |
| :--- | :--- | :--- |
| **AB-1** | Mekanik mengambil WO dari antrean paling awal; 2 mekanik tidak boleh merebut WO yang sama; 1 mekanik hanya boleh mengerjakan 1 WO aktif. | **`sp_ambil_wo_berikutnya(p_id_mekanik)`**: Menggunakan `START TRANSACTION`, pengecekan status `DIKERJAKAN` milik mekanik, serta `SELECT ... WHERE status_wo = 'ANTRIAN' ORDER BY nomor_antrean ASC, tanggal_masuk ASC LIMIT 1 FOR UPDATE` untuk mengunci baris antrean. |
| **AB-2** | Suku cadang hanya boleh dipasang jika kompatibel dengan model kendaraan dan stok mencukupi; stok otomatis berkurang dan total biaya WO bertambah. | **Trigger `trg_validasi_dan_potong_stok` (`BEFORE INSERT ON detail_wo_suku_cadang`)**: Memvalidasi relasi di `kompatibilitas_suku_cadang` dan mengunci baris stok (`FOR UPDATE`), menolak dengan `SIGNAL SQLSTATE '45000'` jika tidak cocok/kurang, lalu memotong `suku_cadang.stok`.<br>**Trigger `trg_update_total_part` (`AFTER INSERT`)**: Menambahkan `qty * harga_jual_saat_itu` ke `work_order.total_biaya`. |
| **AB-3** | Kilometer kendaraan saat masuk servis tidak boleh lebih kecil dari catatan `km_terakhir`. | **Trigger `trg_cek_km_kendaraan` (`BEFORE INSERT ON work_order`)** & **`CHECK (km_masuk >= 0)`**: Membandingkan `NEW.km_masuk` dengan `kendaraan.km_terakhir` dan melempar `SIGNAL SQLSTATE '45000'` jika lebih kecil. |
| **AB-4** | Kategori suku cadang tersusun bertingkat (*parent-child*). | **Tabel `kategori_suku_cadang`**: Relasi rekursif `id_induk` $ightarrow$ `id_kategori` (`ON UPDATE CASCADE`), diolah dengan **Recursive CTE** pada laporan penjualan per kategori induk. |
| **AB-5** | Harga jasa dan suku cadang pada transaksi WO bersifat historis (*snapshot*) dan tidak berubah meski harga master diubah di kemudian hari. | **Kolom `harga_jasa_saat_itu` & `harga_jual_saat_itu`**: Diisi saat transaksi oleh `sp_tambah_jasa_wo` dan `trg_validasi_dan_potong_stok`. |
| **AB-6** | Saat WO selesai, sistem mencatat log perubahan status, memperbarui `km_terakhir` kendaraan, dan membuat pengingat servis otomatis untuk jasa ber-interval. Event harian menandai pengingat jatuh tempo $\le 7$ hari menjadi `TERKIRIM`. | **Stored Procedure `sp_selesaikan_wo(p_id_wo)`** + **Trigger `trg_after_update_wo` (`AFTER UPDATE ON work_order`)** + **Event `evt_kirim_pengingat_servis`** (`EVERY 1 DAY`). |
| **AB-7** | Nomor HP pelanggan tidak boleh terlihat utuh pada tampilan laporan. | **View `v_pelanggan_masked`**: Menyamarkan digit tengah `no_hp` menggunakan `CONCAT(LEFT(no_hp, 4), '****', RIGHT(no_hp, 3))`. |

---

## 5. Spesifikasi Fitur Fungsional Aplikasi Laravel

### 5.1 Modul Autentikasi & Dashboard
- Login terpadu dengan pengalihan dashboard sesuai peran (`manajer`, `kasir`, `mekanik`, `pelanggan`).
- **Ringkasan KPI Dashboard**: Jumlah antrean aktif hari ini, WO sedang dikerjakan, pendapatan jasa & suku cadang bulan berjalan, serta daftar pengingat servis yang jatuh tempo dalam 7 hari ke depan.

### 5.2 Modul Manajemen Data Master (CRUD — Minimal 4 Master, Tersedia Lengkap)
1. **Master Merek & Model Kendaraan** (`merek_kendaraan`, `model_kendaraan`): Tambah, ubah, hapus, dan filter model per merek.
2. **Master Kategori & Suku Cadang** (`kategori_suku_cadang`, `suku_cadang`, `kompatibilitas_suku_cadang`): CRUD kategori bertingkat (induk/sub-kategori), CRUD item suku cadang (kode part, harga jual, stok), serta pengaturan matriks kompatibilitas model motor.
3. **Master Jasa Servis** (`jasa_servis`): CRUD layanan servis beserta harga dan interval pengingat (`interval_km` dan `interval_bulan`).
4. **Master Mekanik & Pelanggan/Kendaraan** (`mekanik`, `pelanggan`, `kendaraan`): CRUD data mekanik (termasuk persentase komisi) dan registrasi pelanggan beserta unit kendaraan (`no_polisi`, `no_rangka`, `km_terakhir`).

### 5.3 Modul Operasional Work Order (Proses Bisnis Inti)
- **Pendaftaran Antrean WO (Kasir)**: Memilih kendaraan, menginput `km_masuk` dan `nomor_antrean` harian, lalu menyimpan ke `work_order` dengan status `ANTRIAN`. Jika `km_masuk < km_terakhir`, pesan penolakan dari trigger database ditampilkan sebagai notifikasi error yang rapi.
- **Papan Antrean Aktif (`v_antrean_aktif`)**: Menampilkan daftar WO berstatus `ANTRIAN` dan `DIKERJAKAN` beserta nomor polisi, model motor, dan nama mekanik.
- **Ambil Antrean Pekerjaan (Mekanik)**: Tombol **"Ambil WO Berikutnya"** memanggil `CALL sp_ambil_wo_berikutnya(?)`. Menangani kondisi konkurensi (3 mekanik klik bersamaan akan mendapatkan WO berbeda tanpa bentrok) dan menolak jika mekanik masih memiliki WO berstatus `DIKERJAKAN`.
- **Input Jasa & Suku Cadang WO (Mekanik / Kasir)**:
  - Menambah jasa servis memanggil `CALL sp_tambah_jasa_wo(?, ?)`.
  - Menambah suku cadang melakukan `INSERT` ke `detail_wo_suku_cadang` dengan `qty` (membiarkan trigger database memvalidasi kompatibilitas, memotong stok, mengunci harga jual saat itu, dan memperbarui `total_biaya` WO). Controller **dilarang** menghitung/mengubah `stok` atau `total_biaya` secara manual.
- **Penyelesaian Servis (Mekanik / Kasir)**: Tombol **"Selesaikan WO"** memanggil `CALL sp_selesaikan_wo(?)` yang mengubah status menjadi `SELESAI`, memperbarui `km_terakhir`, mencatat log, dan membangkitkan baris pada `pengingat_servis`.

### 5.4 Modul Laporan Analitik (Berbasis VIEW, CTE, Recursive CTE, & Window Function)
1. **Laporan Komisi & Peringkat Mekanik Bulanan**: Membaca dari `v_laporan_komisi_mekanik` (memanfaatkan `fn_hitung_komisi_mekanik` dan `RANK() OVER (...)`) dengan filter bulan & tahun.
2. **Laporan Top 3 Suku Cadang Terlaris per Model Kendaraan**: Membaca dari `v_top3_part_per_model` (memanfaatkan CTE `RekapPart` dan `DENSE_RANK() OVER (...)`).
3. **Laporan Penjualan Suku Cadang per Kategori Induk (Recursive CTE)**: Menggunakan `WITH RECURSIVE` pada `kategori_suku_cadang` untuk menggabungkan total kuantitas dan omzet penjualan suku cadang dari seluruh sub-kategori ke kategori induknya.
4. **Laporan Rata-rata Selang Servis Kendaraan**: Menggunakan **Window Function** (`LAG(tanggal_masuk) OVER (PARTITION BY id_kendaraan ORDER BY tanggal_masuk)` dan `LAG(km_masuk)`) untuk menghitung rata-rata selang hari dan selang kilometer antar-servis tiap kendaraan.
5. **Laporan Data Pelanggan Tersamar**: Membaca dari `v_pelanggan_masked` dengan pagination dan pencarian.

### 5.5 Modul Riwayat & Pengingat Servis
- **Log Aktivitas WO (`log_aktivitas_wo`)**: Menampilkan riwayat transisi status WO (`ANTRIAN` $ightarrow$ `DIKERJAKAN` $ightarrow$ `SELESAI` / `BATAL`) dengan filter rentang tanggal (memanfaatkan partisi tabel).
- **Daftar Pengingat Servis (`pengingat_servis`)**: Menampilkan jadwal servis berikutnya (`MENUNGGU`, `TERKIRIM`, `SELESAI`) serta tombol simulasi jalankan event / tandai selesai.

---

## 6. Kriteria Pengujian & Skenario Demo Sidang
1. **Uji Konkurensi Antrean**: Simulasi 3 sesi mekanik menjalankan `sp_ambil_wo_berikutnya` secara bersamaan $ightarrow$ masing-masing mendapatkan nomor antrean terurut berbeda tanpa duplikasi, dan mekanik yang masih mengerjakan WO ditolak.
2. **Uji Penolakan Trigger (Negative Test)**:
   - Input suku cadang yang tidak terdaftar di `kompatibilitas_suku_cadang` untuk model motor pada WO $ightarrow$ ditolak trigger dengan pesan jelas.
   - Input `km_masuk` lebih kecil dari `km_terakhir` kendaraan $ightarrow$ ditolak trigger dengan pesan jelas.
3. **Uji Integritas Harga Historis**: Mengubah `harga_jasa` atau `harga_jual` di tabel master setelah WO selesai $ightarrow$ nilai `harga_jasa_saat_itu`, `harga_jual_saat_itu`, dan `total_biaya` pada WO lama tetap utuh.
4. **Uji Kinerja Index (`EXPLAIN`)**: Menjalankan query pencarian/laporan pada dataset $\ge 50.000$ baris `work_order` dengan memanfaatkan composite index (`idx_wo_status_tgl_mekanik`, `idx_wo_status_antrean`, `idx_detail_jasa_wo`, `idx_detail_part_wo_part`).
