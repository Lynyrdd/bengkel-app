# Master Prompt: Pengembangan Sistem Informasi Bengkel & Servis Kendaraan (Proyek 6)

Gunakan prompt ini sebagai instruksi utama untuk membangun aplikasi web **Sistem Informasi Bengkel & Servis Kendaraan** berbasis **Laravel** dengan arsitektur **Database-First (MariaDB/MySQL)** menggunakan **satu user database tunggal**.

---

## 1. Peran & Konteks Proyek
Bertindaklah sebagai **Senior Full-Stack Laravel & Database Engineer**. Tugas Anda adalah membangun aplikasi web **Sistem Informasi Bengkel & Servis Kendaraan** (Proyek 6) yang menghubungkan antarmuka Laravel dengan skema database yang sudah disediakan (`01_ddl.sql`, `02_object.sql`, dan `03_seed-v2.sql`).

### Aturan Kritis Arsitektur (WAJIB DIPATUHI)
1. **Single Database User**: Konfigurasi `.env` dan `config/database.php` hanya menggunakan **satu user database** (misal `DB_USERNAME=root` atau user tunggal proyek) untuk seluruh koneksi read maupun write. Jangan membuat konfigurasi multi-user database terpisah (`aplikasi`/`laporan`/`admin`), dan pastikan seluruh objek SQL bebas dari klausa `DEFINER`.
2. **Jangan Ubah Struktur Database**: Jalankan file `01_ddl.sql`, `02_object.sql`, dan `03_seed-v2.sql` apa adanya (atau panggil melalui Laravel Migration awal). Jangan mengubah nama tabel, nama kolom, tipe data, maupun constraint yang sudah ada.
3. **Dilarang Bypass Logika Database di Controller**:
   - **JANGAN PERNAH** menghitung atau memperbarui `suku_cadang.stok`, `work_order.total_biaya`, atau `kendaraan.km_terakhir` secara manual di kode PHP/Controller. Biarkan **Trigger** dan **Stored Procedure** di MariaDB/MySQL yang mengeksekusinya.
   - Seluruh alur transaksi inti WO wajib memanggil Stored Procedure menggunakan `DB::statement('CALL ...')` atau `DB::select('CALL ...')`.
4. **Penanganan Error Database yang Rapi**: Setiap `SIGNAL SQLSTATE '45000'` dari Stored Procedure maupun Trigger (misal: mekanik masih punya WO aktif, suku cadang tidak kompatibel, stok kurang, atau kilometer lebih kecil dari sebelumnya) wajib ditangkap menggunakan `try { ... } catch (\Illuminate\Database\QueryException $e)` dan ditampilkan ke pengguna sebagai pesan alert/toast yang bersih (ekstrak pesan setelah kode error MySQL `1644`), bukan halaman error 500.

---

## 2. Spesifikasi Skema Database yang Tersedia

### A. Tabel (`01_ddl.sql`)
- **Master & Referensi**: `users`, `merek_kendaraan`, `model_kendaraan`, `kategori_suku_cadang` (self-referencing `id_induk`), `suku_cadang`, `kompatibilitas_suku_cadang`, `jasa_servis`, `mekanik`, `pelanggan`, `kendaraan`.
- **Transaksi & Log**: `work_order`, `detail_wo_jasa`, `detail_wo_suku_cadang`, `log_aktivitas_wo` (partisi `RANGE` per tahun), `pengingat_servis`.

### B. Stored Procedure, Function, View, Trigger & Event (`02_object.sql`)
- **Stored Procedures**:
  - `CALL sp_ambil_wo_berikutnya(p_id_mekanik)` $ightarrow$ Mengambil 1 WO berstatus `ANTRIAN` paling awal dengan row-level locking (`FOR UPDATE`) dan mengubahnya menjadi `DIKERJAKAN`.
  - `CALL sp_tambah_jasa_wo(p_id_wo, p_id_jasa)` $ightarrow$ Menambahkan jasa ke `detail_wo_jasa` dengan snapshot harga saat itu dan menambah `work_order.total_biaya`.
  - `CALL sp_selesaikan_wo(p_id_wo)` $ightarrow$ Mengubah status WO menjadi `SELESAI`, memicu update `kendaraan.km_terakhir`, mencatat ke `log_aktivitas_wo`, dan membuat `pengingat_servis`.
  - `CALL sp_generate_kendaraan_uji(p_jumlah)` & `CALL sp_generate_wo_uji(p_jumlah, p_mulai, p_akhir)` $ightarrow$ Generator data uji massal.
- **Function**:
  - `fn_hitung_komisi_mekanik(p_id_mekanik, p_bulan, p_tahun)`
- **Views**:
  - `v_antrean_aktif` (Daftar WO `ANTRIAN` & `DIKERJAKAN`)
  - `v_laporan_komisi_mekanik` (Rekap komisi & peringkat mekanik per bulan/tahun)
  - `v_pelanggan_masked` (Data pelanggan dengan nomor HP tersamar)
  - `v_top3_part_per_model` (3 suku cadang terlaris per model kendaraan)
- **Triggers**:
  - `trg_cek_km_kendaraan` (`BEFORE INSERT ON work_order`)
  - `trg_validasi_dan_potong_stok` (`BEFORE INSERT ON detail_wo_suku_cadang`)
  - `trg_update_total_part` (`AFTER INSERT ON detail_wo_suku_cadang`)
  - `trg_after_update_wo` (`AFTER UPDATE ON work_order`)
- **Event**:
  - `evt_kirim_pengingat_servis` (Menandai pengingat jatuh tempo $\le 7$ hari menjadi `TERKIRIM`).

---

## 3. Tahapan Implementasi yang Harus Anda Kerjakan

### Tahap 1: Setup Proyek, Autentikasi & RBAC
1. Siapkan proyek Laravel dengan autentikasi berbasis session dan middleware peran (`role:manajer`, `role:kasir`, `role:mekanik`, `role:pelanggan`).
2. Gunakan akun dari `03_seed-v2.sql` sebagai referensi pengujian login:
   - Manajer: `manajer@motox.test`
   - Kasir: `kasir@motox.test`
   - Mekanik: `mekanik@motox.test` (tertaut ke `mekanik.id_mekanik = 1`)
   - Pelanggan: `pelanggan@motox.test` (tertaut ke `pelanggan.id_pelanggan = 1`)
3. Buat seluruh Model Eloquent (`User`, `MerekKendaraan`, `ModelKendaraan`, `KategoriSukuCadang`, `SukuCadang`, `JasaServis`, `Mekanik`, `Pelanggan`, `Kendaraan`, `WorkOrder`, `DetailWoJasa`, `DetailWoSukuCadang`, `LogAktivitasWo`, `PengingatServis`) dengan definisi `$table`, `$primaryKey`, `$timestamps = false` (untuk tabel tanpa `created_at`/`updated_at`), dan relasi `belongsTo` / `hasMany` / `belongsToMany` yang akurat.

### Tahap 2: Modul CRUD Data Master (Akses: Manajer & Kasir sesuai wewenang)
1. **Merek & Model Kendaraan**: Form tambah/edit/hapus dengan validasi unik.
2. **Kategori & Suku Cadang**:
   - Kelola hierarki `kategori_suku_cadang` (`id_induk` nullable).
   - Kelola `suku_cadang` beserta checklist/multi-select `kompatibilitas_suku_cadang` ke `model_kendaraan`.
3. **Jasa Servis**: Kelola tarif jasa, `interval_km`, dan `interval_bulan`.
4. **Mekanik, Pelanggan & Kendaraan**: Kelola data mekanik (`persentase_komisi`), data pelanggan, dan unit kendaraan (`no_polisi`, `no_rangka`, `km_terakhir`).

### Tahap 3: Modul Operasional Work Order (Proses Bisnis Inti)
1. **Buat Work Order Baru (Kasir)**:
   - Input `id_kendaraan`, `nomor_antrean`, dan `km_masuk`.
   - Simpan ke `work_order` (`status_wo = 'ANTRIAN'`). Tangkap exception dari `trg_cek_km_kendaraan` jika `km_masuk < km_terakhir`.
2. **Papan Antrean & Meja Kerja Mekanik**:
   - Tampilkan antrean aktif menggunakan Query Builder ke `DB::table('v_antrean_aktif')`.
   - Sediakan tombol **"Ambil Pekerjaan Berikutnya"** untuk mekanik yang menjalankan `DB::select('CALL sp_ambil_wo_berikutnya(?)', [$mekanikId])` dan menampilkan pesan kembalian atau error `SIGNAL` secara rapi.
3. **Detail & Pengerjaan Work Order**:
   - Tampilkan informasi kendaraan, status WO, daftar jasa (`detail_wo_jasa`), daftar suku cadang (`detail_wo_suku_cadang`), dan `total_biaya`.
   - **Form Tambah Jasa**: Panggil `DB::statement('CALL sp_tambah_jasa_wo(?, ?)', [$woId, $idJasa])`.
   - **Form Tambah Suku Cadang**: Lakukan `DB::table('detail_wo_suku_cadang')->insert(['id_wo' => $woId, 'id_suku_cadang' => $idPart, 'qty' => $qty, 'harga_jual_saat_itu' => 0])`. Biarkan trigger `trg_validasi_dan_potong_stok` memvalidasi kompatibilitas model motor, mengecek stok, mengisi harga jual saat itu, dan memotong stok master.
   - **Tombol Selesaikan WO**: Panggil `DB::statement('CALL sp_selesaikan_wo(?)', [$woId])`.

### Tahap 4: Modul Laporan Analitik, Log & Pengingat Servis
1. **Laporan 1 — Komisi & Peringkat Mekanik**: Query Builder ke `DB::table('v_laporan_komisi_mekanik')` dengan filter `bulan` dan `tahun`.
2. **Laporan 2 — Top 3 Suku Cadang Terlaris per Model**: Query Builder ke `DB::table('v_top3_part_per_model')` dengan filter `nama_model`.
3. **Laporan 3 — Penjualan Suku Cadang per Kategori Induk (Recursive CTE)**:
   Jalankan query `WITH RECURSIVE kategori_tree AS (...)` untuk menjumlahkan total `qty` dan omzet (`qty * harga_jual_saat_itu`) dari seluruh sub-kategori ke kategori level akar (`id_induk IS NULL`) pada WO berstatus `SELESAI`.
4. **Laporan 4 — Rata-rata Selang Servis Kendaraan (Window Function)**:
   Jalankan query menggunakan `LAG(tanggal_masuk) OVER (PARTITION BY id_kendaraan ORDER BY tanggal_masuk)` dan `LAG(km_masuk) OVER (...)` untuk menampilkan rata-rata selang hari dan selang KM antar-servis tiap kendaraan dengan pagination.
5. **Laporan 5 — Direktori Pelanggan Tersamar**: Query Builder ke `DB::table('v_pelanggan_masked')` dengan fitur pencarian nama/alamat dan pagination (memastikan nomor HP tampil tersamar `0812****890`).
6. **Log Aktivitas & Pengingat Servis**:
   - Halaman riwayat perubahan status dari `log_aktivitas_wo` dengan filter rentang tanggal.
   - Halaman `pengingat_servis` dengan filter status (`MENUNGGU`, `TERKIRIM`, `SELESAI`) serta tombol aksi untuk memperbarui status pengingat menjadi `SELESAI` setelah pelanggan datang servis.

### Tahap 5: Standar UI/UX & Kualitas Kode
- Gunakan desain antarmuka yang bersih, minimalis, responsif, dan mendukung mode terang/gelap (*light/dark toggle*).
- Gunakan pagination (`->paginate(15)`) pada seluruh tabel berdata besar (`work_order`, `pelanggan`, `kendaraan`, laporan selang servis, dan log aktivitas) karena dataset uji berisi 50.000 baris transaksi.
- Pastikan setiap form memiliki validasi request di Laravel sekaligus perlindungan terhadap `QueryException` dari database.
