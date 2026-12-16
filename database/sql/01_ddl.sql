-- ==========================================================
-- 01_ddl.sql
-- Struktur Tabel, Index, Auto Increment, dan Foreign Key/Check
-- Kompatibel dengan MySQL & MariaDB (Tanpa DEFINER/User)
-- ==========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ----------------------------------------------------------
-- 1. STRUKTUR TABEL
-- ----------------------------------------------------------

CREATE TABLE IF NOT EXISTS `detail_wo_jasa` (
  `id_detail_jasa` int(11) NOT NULL,
  `id_wo` int(11) NOT NULL,
  `id_jasa` int(11) NOT NULL,
  `harga_jasa_saat_itu` decimal(12,2) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=65723 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `detail_wo_suku_cadang` (
  `id_detail_part` int(11) NOT NULL,
  `id_wo` int(11) NOT NULL,
  `id_suku_cadang` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga_jual_saat_itu` decimal(12,2) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=24989 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `jasa_servis` (
  `id_jasa` int(11) NOT NULL,
  `kode_jasa` varchar(20) NOT NULL,
  `nama_jasa` varchar(100) NOT NULL,
  `harga_jasa` decimal(12,2) NOT NULL,
  `interval_km` int(11) DEFAULT NULL,
  `interval_bulan` int(11) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `kategori_suku_cadang` (
  `id_kategori` int(11) NOT NULL,
  `id_induk` int(11) DEFAULT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_model` int(11) NOT NULL,
  `no_polisi` varchar(15) NOT NULL,
  `no_rangka` varchar(50) NOT NULL,
  `km_terakhir` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB AUTO_INCREMENT=5001 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `kompatibilitas_suku_cadang` (
  `id_suku_cadang` int(11) NOT NULL,
  `id_model` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `log_aktivitas_wo` (
  `id_log` bigint(20) NOT NULL,
  `id_wo` int(11) NOT NULL,
  `status_lama` varchar(20) DEFAULT NULL,
  `status_baru` varchar(20) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `waktu_log` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8
 PARTITION BY RANGE (year(`waktu_log`))
(PARTITION `p2024` VALUES LESS THAN (2025) ENGINE = InnoDB,
 PARTITION `p2025` VALUES LESS THAN (2026) ENGINE = InnoDB,
 PARTITION `p2026` VALUES LESS THAN (2027) ENGINE = InnoDB,
 PARTITION `p_future` VALUES LESS THAN MAXVALUE ENGINE = InnoDB);

CREATE TABLE IF NOT EXISTS `mekanik` (
  `id_mekanik` int(11) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kode_mekanik` varchar(10) NOT NULL,
  `nama_mekanik` varchar(100) NOT NULL,
  `persentase_komisi` decimal(5,2) NOT NULL DEFAULT 10.00,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `merek_kendaraan` (
  `id_merek` int(11) NOT NULL,
  `nama_merek` varchar(50) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `model_kendaraan` (
  `id_model` int(11) NOT NULL,
  `id_merek` int(11) NOT NULL,
  `nama_model` varchar(50) NOT NULL,
  `tahun_produksi` year(4) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB AUTO_INCREMENT=5001 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `pengingat_servis` (
  `id_pengingat` int(11) NOT NULL,
  `id_wo` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `id_jasa` int(11) NOT NULL,
  `target_km` int(11) DEFAULT NULL,
  `target_tanggal` date DEFAULT NULL,
  `status_pengingat` enum('MENUNGGU','TERKIRIM','SELESAI') NOT NULL DEFAULT 'MENUNGGU'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `suku_cadang` (
  `id_suku_cadang` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `kode_part` varchar(30) NOT NULL,
  `nama_part` varchar(100) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('pelanggan','mekanik','kasir','manajer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pelanggan',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `work_order` (
  `id_wo` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `id_mekanik` int(11) DEFAULT NULL,
  `nomor_antrean` int(11) NOT NULL,
  `tanggal_masuk` datetime NOT NULL DEFAULT current_timestamp(),
  `tanggal_selesai` datetime DEFAULT NULL,
  `km_masuk` int(11) NOT NULL,
  `status_wo` enum('ANTRIAN','DIKERJAKAN','SELESAI','BATAL') NOT NULL DEFAULT 'ANTRIAN',
  `total_biaya` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB AUTO_INCREMENT=50001 DEFAULT CHARSET=utf8;

-- ----------------------------------------------------------
-- 2. PRIMARY KEY & INDEXES
-- ----------------------------------------------------------

ALTER TABLE `detail_wo_jasa`
  ADD PRIMARY KEY (`id_detail_jasa`),
  ADD KEY `fk_detjasa_jasa` (`id_jasa`),
  ADD KEY `idx_detail_jasa_wo` (`id_wo`,`id_jasa`);

ALTER TABLE `detail_wo_suku_cadang`
  ADD PRIMARY KEY (`id_detail_part`),
  ADD KEY `fk_detpart_part` (`id_suku_cadang`),
  ADD KEY `idx_detail_part_wo_part` (`id_wo`,`id_suku_cadang`,`qty`);

ALTER TABLE `jasa_servis`
  ADD PRIMARY KEY (`id_jasa`),
  ADD UNIQUE KEY `kode_jasa` (`kode_jasa`);

ALTER TABLE `kategori_suku_cadang`
  ADD PRIMARY KEY (`id_kategori`),
  ADD KEY `fk_kategori_induk` (`id_induk`);

ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD UNIQUE KEY `no_polisi` (`no_polisi`),
  ADD UNIQUE KEY `no_rangka` (`no_rangka`),
  ADD KEY `fk_kendaraan_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_kendaraan_model` (`id_model`);

ALTER TABLE `kompatibilitas_suku_cadang`
  ADD PRIMARY KEY (`id_suku_cadang`,`id_model`),
  ADD KEY `fk_komp_model` (`id_model`);

ALTER TABLE `log_aktivitas_wo`
  ADD PRIMARY KEY (`id_log`,`waktu_log`),
  ADD KEY `idx_log_wo_id_wo` (`id_wo`),
  ADD KEY `idx_log_waktu` (`waktu_log`);

ALTER TABLE `mekanik`
  ADD PRIMARY KEY (`id_mekanik`),
  ADD UNIQUE KEY `kode_mekanik` (`kode_mekanik`),
  ADD KEY `fk_mekanik_user` (`user_id`);

ALTER TABLE `merek_kendaraan`
  ADD PRIMARY KEY (`id_merek`),
  ADD UNIQUE KEY `nama_merek` (`nama_merek`);

ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `model_kendaraan`
  ADD PRIMARY KEY (`id_model`),
  ADD KEY `fk_model_merek` (`id_merek`);

ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `no_hp` (`no_hp`),
  ADD KEY `fk_pelanggan_user` (`user_id`),
  ADD KEY `idx_pelanggan_nama` (`nama_pelanggan`);

ALTER TABLE `pengingat_servis`
  ADD PRIMARY KEY (`id_pengingat`),
  ADD KEY `fk_ingat_wo` (`id_wo`),
  ADD KEY `fk_ingat_kendaraan` (`id_kendaraan`),
  ADD KEY `fk_ingat_jasa` (`id_jasa`),
  ADD KEY `idx_pengingat_target` (`status_pengingat`,`target_tanggal`);

ALTER TABLE `suku_cadang`
  ADD PRIMARY KEY (`id_suku_cadang`),
  ADD UNIQUE KEY `kode_part` (`kode_part`),
  ADD KEY `fk_part_kategori` (`id_kategori`),
  ADD KEY `idx_part_nama` (`nama_part`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

ALTER TABLE `work_order`
  ADD PRIMARY KEY (`id_wo`),
  ADD KEY `fk_wo_kendaraan` (`id_kendaraan`),
  ADD KEY `fk_wo_mekanik` (`id_mekanik`),
  ADD KEY `idx_wo_status_antrean` (`status_wo`,`nomor_antrean`),
  ADD KEY `idx_wo_tanggal` (`tanggal_masuk`),
  ADD KEY `idx_wo_status_mekanik` (`status_wo`,`id_mekanik`),
  ADD KEY `idx_wo_status_kendaraan` (`status_wo`,`id_kendaraan`),
  ADD KEY `idx_wo_status_tgl_mekanik` (`status_wo`,`tanggal_selesai`,`id_mekanik`),
  ADD KEY `idx_wo_nomor_antrean` (`nomor_antrean`);

-- ----------------------------------------------------------
-- 3. AUTO_INCREMENT
-- ----------------------------------------------------------

ALTER TABLE `detail_wo_jasa`
  MODIFY `id_detail_jasa` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=65723;

ALTER TABLE `detail_wo_suku_cadang`
  MODIFY `id_detail_part` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=24989;

ALTER TABLE `jasa_servis`
  MODIFY `id_jasa` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=8;

ALTER TABLE `kategori_suku_cadang`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;

ALTER TABLE `kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5001;

ALTER TABLE `log_aktivitas_wo`
  MODIFY `id_log` bigint(20) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=21;

ALTER TABLE `mekanik`
  MODIFY `id_mekanik` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=9;

ALTER TABLE `merek_kendaraan`
  MODIFY `id_merek` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;

ALTER TABLE `migrations`
  MODIFY `id` int(10) unsigned NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;

ALTER TABLE `model_kendaraan`
  MODIFY `id_model` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=8;

ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5001;

ALTER TABLE `pengingat_servis`
  MODIFY `id_pengingat` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `suku_cadang`
  MODIFY `id_suku_cadang` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=9;

ALTER TABLE `users`
  MODIFY `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=14;

ALTER TABLE `work_order`
  MODIFY `id_wo` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=50001;

-- ----------------------------------------------------------
-- 4. FOREIGN KEY & CHECK CONSTRAINTS
-- ----------------------------------------------------------

ALTER TABLE `detail_wo_jasa`
  ADD CONSTRAINT `fk_detjasa_jasa` FOREIGN KEY (`id_jasa`) REFERENCES `jasa_servis` (`id_jasa`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detjasa_wo` FOREIGN KEY (`id_wo`) REFERENCES `work_order` (`id_wo`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `detail_wo_suku_cadang`
  ADD CONSTRAINT `fk_detpart_part` FOREIGN KEY (`id_suku_cadang`) REFERENCES `suku_cadang` (`id_suku_cadang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detpart_wo` FOREIGN KEY (`id_wo`) REFERENCES `work_order` (`id_wo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chk_qty_part` CHECK (`qty` > 0);

ALTER TABLE `jasa_servis`
  ADD CONSTRAINT `chk_harga_jasa` CHECK (`harga_jasa` >= 0);

ALTER TABLE `kategori_suku_cadang`
  ADD CONSTRAINT `fk_kategori_induk` FOREIGN KEY (`id_induk`) REFERENCES `kategori_suku_cadang` (`id_kategori`) ON UPDATE CASCADE;

ALTER TABLE `kendaraan`
  ADD CONSTRAINT `fk_kendaraan_model` FOREIGN KEY (`id_model`) REFERENCES `model_kendaraan` (`id_model`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kendaraan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `chk_km_awal` CHECK (`km_terakhir` >= 0);

ALTER TABLE `kompatibilitas_suku_cadang`
  ADD CONSTRAINT `fk_komp_model` FOREIGN KEY (`id_model`) REFERENCES `model_kendaraan` (`id_model`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_komp_part` FOREIGN KEY (`id_suku_cadang`) REFERENCES `suku_cadang` (`id_suku_cadang`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `mekanik`
  ADD CONSTRAINT `fk_mekanik_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `chk_komisi` CHECK (`persentase_komisi` >= 0 and `persentase_komisi` <= 100);

ALTER TABLE `model_kendaraan`
  ADD CONSTRAINT `fk_model_merek` FOREIGN KEY (`id_merek`) REFERENCES `merek_kendaraan` (`id_merek`) ON UPDATE CASCADE;

ALTER TABLE `pelanggan`
  ADD CONSTRAINT `fk_pelanggan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `pengingat_servis`
  ADD CONSTRAINT `fk_ingat_jasa` FOREIGN KEY (`id_jasa`) REFERENCES `jasa_servis` (`id_jasa`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ingat_kendaraan` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ingat_wo` FOREIGN KEY (`id_wo`) REFERENCES `work_order` (`id_wo`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `suku_cadang`
  ADD CONSTRAINT `fk_part_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_suku_cadang` (`id_kategori`) ON UPDATE CASCADE,
  ADD CONSTRAINT `chk_harga_part` CHECK (`harga_jual` >= 0),
  ADD CONSTRAINT `chk_stok_part` CHECK (`stok` >= 0);

ALTER TABLE `work_order`
  ADD CONSTRAINT `fk_wo_kendaraan` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wo_mekanik` FOREIGN KEY (`id_mekanik`) REFERENCES `mekanik` (`id_mekanik`) ON UPDATE CASCADE,
  ADD CONSTRAINT `chk_km_masuk` CHECK (`km_masuk` >= 0);

SET FOREIGN_KEY_CHECKS = 1;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
