-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost:3306
-- Generation Time: Nov 27, 2026 at 03:59 PM
-- Server version: 10.4.15-MariaDB-log
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_bengkel`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`db_bengkel`@`localhost` PROCEDURE `sp_ambil_wo_berikutnya`(IN p_id_mekanik INT)
BEGIN
    DECLARE v_id_wo INT;
    DECLARE v_sedang_kerja INT;

    START TRANSACTION;

    -- Cek apakah mekanik sedang mengerjakan WO lain
    SELECT COUNT(*) INTO v_sedang_kerja
    FROM work_order
    WHERE id_mekanik = p_id_mekanik AND status_wo = 'DIKERJAKAN';

    IF v_sedang_kerja > 0 THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'GAGAL: Mekanik masih memiliki WO yang sedang dikerjakan!';
    END IF;

    -- Ambil antrean paling awal dan kunci barisnya agar tidak direbut mekanik lain
    SELECT id_wo INTO v_id_wo
    FROM work_order
    WHERE status_wo = 'ANTRIAN'
    ORDER BY nomor_antrean ASC, tanggal_masuk ASC
    LIMIT 1
    FOR UPDATE;

    IF v_id_wo IS NULL THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'INFO: Tidak ada antrean Work Order saat ini.';
    END IF;

    UPDATE work_order
    SET id_mekanik = p_id_mekanik, status_wo = 'DIKERJAKAN'
    WHERE id_wo = v_id_wo;

    COMMIT;
    SELECT CONCAT('Berhasil mengambil WO ID: ', v_id_wo) AS pesan;
END$$

CREATE DEFINER=`db_bengkel`@`localhost` PROCEDURE `sp_selesaikan_wo`(IN p_id_wo INT)
BEGIN
    START TRANSACTION;
    UPDATE work_order
    SET status_wo = 'SELESAI', tanggal_selesai = NOW()
    WHERE id_wo = p_id_wo AND status_wo = 'DIKERJAKAN';
    
    IF ROW_COUNT() = 0 THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'GAGAL: WO tidak ditemukan atau status bukan DIKERJAKAN.';
    END IF;
    COMMIT;
END$$

CREATE DEFINER=`db_bengkel`@`localhost` PROCEDURE `sp_tambah_jasa_wo`(IN p_id_wo INT, IN p_id_jasa INT)
BEGIN
    DECLARE v_harga DECIMAL(12,2);
    START TRANSACTION;
    
    SELECT harga_jasa INTO v_harga FROM jasa_servis WHERE id_jasa = p_id_jasa;
    
    INSERT INTO detail_wo_jasa (id_wo, id_jasa, harga_jasa_saat_itu)
    VALUES (p_id_wo, p_id_jasa, v_harga);
    
    UPDATE work_order SET total_biaya = total_biaya + v_harga WHERE id_wo = p_id_wo;
    
    COMMIT;
END$$

--
-- Functions
--
CREATE DEFINER=`db_bengkel`@`localhost` FUNCTION `fn_hitung_komisi_mekanik`(p_id_mekanik INT, p_bulan INT, p_tahun INT) RETURNS decimal(12,2)
    READS SQL DATA
    DETERMINISTIC
BEGIN
    DECLARE v_total_jasa DECIMAL(12,2) DEFAULT 0;
    DECLARE v_persen DECIMAL(5,2) DEFAULT 0;

    SELECT persentase_komisi INTO v_persen FROM mekanik WHERE id_mekanik = p_id_mekanik;

    SELECT COALESCE(SUM(dj.harga_jasa_saat_itu), 0) INTO v_total_jasa
    FROM work_order wo
    JOIN detail_wo_jasa dj ON wo.id_wo = dj.id_wo
    WHERE wo.id_mekanik = p_id_mekanik
      AND wo.status_wo = 'SELESAI'
      AND MONTH(wo.tanggal_selesai) = p_bulan
      AND YEAR(wo.tanggal_selesai) = p_tahun;

    RETURN (v_total_jasa * v_persen / 100);
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `detail_wo_jasa`
--

CREATE TABLE IF NOT EXISTS `detail_wo_jasa` (
  `id_detail_jasa` int(11) NOT NULL,
  `id_wo` int(11) NOT NULL,
  `id_jasa` int(11) NOT NULL,
  `harga_jasa_saat_itu` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `detail_wo_suku_cadang`
--

CREATE TABLE IF NOT EXISTS `detail_wo_suku_cadang` (
  `id_detail_part` int(11) NOT NULL,
  `id_wo` int(11) NOT NULL,
  `id_suku_cadang` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga_jual_saat_itu` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Triggers `detail_wo_suku_cadang`
--
DELIMITER $$
CREATE TRIGGER `trg_update_total_part` AFTER INSERT ON `detail_wo_suku_cadang`
 FOR EACH ROW BEGIN
    UPDATE work_order
    SET total_biaya = total_biaya + (NEW.qty * NEW.harga_jual_saat_itu)
    WHERE id_wo = NEW.id_wo;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_validasi_dan_potong_stok` BEFORE INSERT ON `detail_wo_suku_cadang`
 FOR EACH ROW BEGIN
    DECLARE v_id_model INT;
    DECLARE v_cocok INT;
    DECLARE v_stok INT;
    DECLARE v_harga DECIMAL(12,2);

    -- Ambil model kendaraan dari WO
    SELECT k.id_model INTO v_id_model
    FROM work_order wo
    JOIN kendaraan k ON wo.id_kendaraan = k.id_kendaraan
    WHERE wo.id_wo = NEW.id_wo;

    -- Cek kompatibilitas
    SELECT COUNT(*) INTO v_cocok
    FROM kompatibilitas_suku_cadang
    WHERE id_suku_cadang = NEW.id_suku_cadang AND id_model = v_id_model;

    IF v_cocok = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'GAGAL: Suku cadang tidak kompatibel dengan model kendaraan ini!';
    END IF;

    -- Cek stok dan ambil harga master saat ini
    SELECT stok, harga_jual INTO v_stok, v_harga
    FROM suku_cadang WHERE id_suku_cadang = NEW.id_suku_cadang FOR UPDATE;

    IF v_stok < NEW.qty THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'GAGAL: Stok suku cadang tidak mencukupi!';
    END IF;

    -- Kunci harga saat transaksi terjadi
    SET NEW.harga_jual_saat_itu = v_harga;

    -- Potong stok master
    UPDATE suku_cadang SET stok = stok - NEW.qty WHERE id_suku_cadang = NEW.id_suku_cadang;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `jasa_servis`
--

CREATE TABLE IF NOT EXISTS `jasa_servis` (
  `id_jasa` int(11) NOT NULL,
  `kode_jasa` varchar(20) NOT NULL,
  `nama_jasa` varchar(100) NOT NULL,
  `harga_jasa` decimal(12,2) NOT NULL,
  `interval_km` int(11) DEFAULT NULL,
  `interval_bulan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_suku_cadang`
--

CREATE TABLE IF NOT EXISTS `kategori_suku_cadang` (
  `id_kategori` int(11) NOT NULL,
  `id_induk` int(11) DEFAULT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE IF NOT EXISTS `kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_model` int(11) NOT NULL,
  `no_polisi` varchar(15) NOT NULL,
  `no_rangka` varchar(50) NOT NULL,
  `km_terakhir` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `kompatibilitas_suku_cadang`
--

CREATE TABLE IF NOT EXISTS `kompatibilitas_suku_cadang` (
  `id_suku_cadang` int(11) NOT NULL,
  `id_model` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas_wo`
--

CREATE TABLE IF NOT EXISTS `log_aktivitas_wo` (
  `id_log` bigint(20) NOT NULL,
  `id_wo` int(11) NOT NULL,
  `status_lama` varchar(20) DEFAULT NULL,
  `status_baru` varchar(20) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `waktu_log` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8
 PARTITION BY RANGE (year(`waktu_log`))
(PARTITION `p2024` VALUES LESS THAN (2025) ENGINE = InnoDB,
 PARTITION `p2025` VALUES LESS THAN (2026) ENGINE = InnoDB,
 PARTITION `p2026` VALUES LESS THAN (2027) ENGINE = InnoDB,
 PARTITION `p_future` VALUES LESS THAN MAXVALUE ENGINE = InnoDB);

-- --------------------------------------------------------

--
-- Table structure for table `mekanik`
--

CREATE TABLE IF NOT EXISTS `mekanik` (
  `id_mekanik` int(11) NOT NULL,
  `kode_mekanik` varchar(10) NOT NULL,
  `nama_mekanik` varchar(100) NOT NULL,
  `persentase_komisi` decimal(5,2) NOT NULL DEFAULT 10.00,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `merek_kendaraan`
--

CREATE TABLE IF NOT EXISTS `merek_kendaraan` (
  `id_merek` int(11) NOT NULL,
  `nama_merek` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `model_kendaraan`
--

CREATE TABLE IF NOT EXISTS `model_kendaraan` (
  `id_model` int(11) NOT NULL,
  `id_merek` int(11) NOT NULL,
  `nama_model` varchar(50) NOT NULL,
  `tahun_produksi` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `pengingat_servis`
--

CREATE TABLE IF NOT EXISTS `pengingat_servis` (
  `id_pengingat` int(11) NOT NULL,
  `id_wo` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `id_jasa` int(11) NOT NULL,
  `target_km` int(11) DEFAULT NULL,
  `target_tanggal` date DEFAULT NULL,
  `status_pengingat` enum('MENUNGGU','TERKIRIM','SELESAI') NOT NULL DEFAULT 'MENUNGGU'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `suku_cadang`
--

CREATE TABLE IF NOT EXISTS `suku_cadang` (
  `id_suku_cadang` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `kode_part` varchar(30) NOT NULL,
  `nama_part` varchar(100) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_antrean_aktif`
--
CREATE TABLE IF NOT EXISTS `v_antrean_aktif` (
`id_wo` int(11)
,`nomor_antrean` int(11)
,`no_polisi` varchar(15)
,`nama_model` varchar(50)
,`status_wo` enum('ANTRIAN','DIKERJAKAN','SELESAI','BATAL')
,`mekanik` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_laporan_komisi_mekanik`
--
CREATE TABLE IF NOT EXISTS `v_laporan_komisi_mekanik` (
`id_mekanik` int(11)
,`nama_mekanik` varchar(100)
,`bulan` int(2)
,`tahun` int(4)
,`total_komisi` decimal(12,2)
,`peringkat` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_pelanggan_masked`
--
CREATE TABLE IF NOT EXISTS `v_pelanggan_masked` (
`id_pelanggan` int(11)
,`nama_pelanggan` varchar(100)
,`no_hp_disamarkan` varchar(11)
,`alamat` text
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_top3_part_per_model`
--
CREATE TABLE IF NOT EXISTS `v_top3_part_per_model` (
`nama_model` varchar(50)
,`nama_part` varchar(100)
,`total_terjual` decimal(32,0)
,`ranking` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `work_order`
--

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Triggers `work_order`
--
DELIMITER $$
CREATE TRIGGER `trg_after_update_wo` AFTER UPDATE ON `work_order`
 FOR EACH ROW BEGIN
    IF OLD.status_wo <> NEW.status_wo THEN
        INSERT INTO log_aktivitas_wo (id_wo, status_lama, status_baru, keterangan)
        VALUES (NEW.id_wo, OLD.status_wo, NEW.status_wo, CONCAT('Perubahan status oleh mekanik ID: ', COALESCE(NEW.id_mekanik, 'NULL')));
    END IF;

    IF NEW.status_wo = 'SELESAI' AND OLD.status_wo <> 'SELESAI' THEN
        -- Update KM terakhir kendaraan
        UPDATE kendaraan SET km_terakhir = NEW.km_masuk WHERE id_kendaraan = NEW.id_kendaraan;

        -- Buat pengingat servis otomatis dari jasa yang memiliki interval
        INSERT INTO pengingat_servis (id_wo, id_kendaraan, id_jasa, target_km, target_tanggal)
        SELECT NEW.id_wo, NEW.id_kendaraan, j.id_jasa,
               IF(j.interval_km IS NOT NULL, NEW.km_masuk + j.interval_km, NULL),
               IF(j.interval_bulan IS NOT NULL, DATE_ADD(CURDATE(), INTERVAL j.interval_bulan MONTH), NULL)
        FROM detail_wo_jasa dj
        JOIN jasa_servis j ON dj.id_jasa = j.id_jasa
        WHERE dj.id_wo = NEW.id_wo AND (j.interval_km IS NOT NULL OR j.interval_bulan IS NOT NULL);
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_cek_km_kendaraan` BEFORE INSERT ON `work_order`
 FOR EACH ROW BEGIN
    DECLARE v_km_lama INT;
    SELECT km_terakhir INTO v_km_lama FROM kendaraan WHERE id_kendaraan = NEW.id_kendaraan;
    
    IF NEW.km_masuk < v_km_lama THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'GAGAL: Kilometer masuk tidak boleh lebih kecil dari kilometer terakhir kendaraan!';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure for view `v_antrean_aktif`
--
DROP TABLE IF EXISTS `v_antrean_aktif`;

CREATE ALGORITHM=UNDEFINED DEFINER=`db_bengkel`@`localhost` SQL SECURITY DEFINER VIEW `v_antrean_aktif` AS select `wo`.`id_wo` AS `id_wo`,`wo`.`nomor_antrean` AS `nomor_antrean`,`k`.`no_polisi` AS `no_polisi`,`mk`.`nama_model` AS `nama_model`,`wo`.`status_wo` AS `status_wo`,coalesce(`m`.`nama_mekanik`,'Belum Diambil') AS `mekanik` from (((`work_order` `wo` join `kendaraan` `k` on(`wo`.`id_kendaraan` = `k`.`id_kendaraan`)) join `model_kendaraan` `mk` on(`k`.`id_model` = `mk`.`id_model`)) left join `mekanik` `m` on(`wo`.`id_mekanik` = `m`.`id_mekanik`)) where `wo`.`status_wo` in ('ANTRIAN','DIKERJAKAN');

-- --------------------------------------------------------

--
-- Structure for view `v_laporan_komisi_mekanik`
--
DROP TABLE IF EXISTS `v_laporan_komisi_mekanik`;

CREATE ALGORITHM=UNDEFINED DEFINER=`db_bengkel`@`localhost` SQL SECURITY DEFINER VIEW `v_laporan_komisi_mekanik` AS select `m`.`id_mekanik` AS `id_mekanik`,`m`.`nama_mekanik` AS `nama_mekanik`,month(`wo`.`tanggal_selesai`) AS `bulan`,year(`wo`.`tanggal_selesai`) AS `tahun`,`fn_hitung_komisi_mekanik`(`m`.`id_mekanik`,month(`wo`.`tanggal_selesai`),year(`wo`.`tanggal_selesai`)) AS `total_komisi`,rank() over ( partition by year(`wo`.`tanggal_selesai`),month(`wo`.`tanggal_selesai`) order by `fn_hitung_komisi_mekanik`(`m`.`id_mekanik`,month(`wo`.`tanggal_selesai`),year(`wo`.`tanggal_selesai`)) desc) AS `peringkat` from (`mekanik` `m` join `work_order` `wo` on(`m`.`id_mekanik` = `wo`.`id_mekanik`)) where `wo`.`status_wo` = 'SELESAI' group by `m`.`id_mekanik`,`m`.`nama_mekanik`,year(`wo`.`tanggal_selesai`),month(`wo`.`tanggal_selesai`);

-- --------------------------------------------------------

--
-- Structure for view `v_pelanggan_masked`
--
DROP TABLE IF EXISTS `v_pelanggan_masked`;

CREATE ALGORITHM=UNDEFINED DEFINER=`db_bengkel`@`localhost` SQL SECURITY DEFINER VIEW `v_pelanggan_masked` AS select `pelanggan`.`id_pelanggan` AS `id_pelanggan`,`pelanggan`.`nama_pelanggan` AS `nama_pelanggan`,concat(left(`pelanggan`.`no_hp`,4),'****',right(`pelanggan`.`no_hp`,3)) AS `no_hp_disamarkan`,`pelanggan`.`alamat` AS `alamat` from `pelanggan`;

-- --------------------------------------------------------

--
-- Structure for view `v_top3_part_per_model`
--
DROP TABLE IF EXISTS `v_top3_part_per_model`;

CREATE ALGORITHM=UNDEFINED DEFINER=`db_bengkel`@`localhost` SQL SECURITY DEFINER VIEW `v_top3_part_per_model` AS with RekapPart as (select `mk`.`nama_model` AS `nama_model`,`sc`.`nama_part` AS `nama_part`,sum(`dp`.`qty`) AS `total_terjual`,dense_rank() over ( partition by `mk`.`id_model` order by sum(`dp`.`qty`) desc) AS `ranking` from ((((`detail_wo_suku_cadang` `dp` join `work_order` `wo` on(`dp`.`id_wo` = `wo`.`id_wo`)) join `kendaraan` `k` on(`wo`.`id_kendaraan` = `k`.`id_kendaraan`)) join `model_kendaraan` `mk` on(`k`.`id_model` = `mk`.`id_model`)) join `suku_cadang` `sc` on(`dp`.`id_suku_cadang` = `sc`.`id_suku_cadang`)) where `wo`.`status_wo` = 'SELESAI' group by `mk`.`id_model`,`mk`.`nama_model`,`sc`.`id_suku_cadang`,`sc`.`nama_part`)select `rekappart`.`nama_model` AS `nama_model`,`rekappart`.`nama_part` AS `nama_part`,`rekappart`.`total_terjual` AS `total_terjual`,`rekappart`.`ranking` AS `ranking` from `rekappart` where `rekappart`.`ranking` <= 3;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_wo_jasa`
--
ALTER TABLE `detail_wo_jasa`
  ADD PRIMARY KEY (`id_detail_jasa`),
  ADD KEY `fk_detjasa_wo` (`id_wo`),
  ADD KEY `fk_detjasa_jasa` (`id_jasa`);

--
-- Indexes for table `detail_wo_suku_cadang`
--
ALTER TABLE `detail_wo_suku_cadang`
  ADD PRIMARY KEY (`id_detail_part`),
  ADD KEY `fk_detpart_wo` (`id_wo`),
  ADD KEY `fk_detpart_part` (`id_suku_cadang`);

--
-- Indexes for table `jasa_servis`
--
ALTER TABLE `jasa_servis`
  ADD PRIMARY KEY (`id_jasa`),
  ADD UNIQUE KEY `kode_jasa` (`kode_jasa`);

--
-- Indexes for table `kategori_suku_cadang`
--
ALTER TABLE `kategori_suku_cadang`
  ADD PRIMARY KEY (`id_kategori`),
  ADD KEY `fk_kategori_induk` (`id_induk`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD UNIQUE KEY `no_polisi` (`no_polisi`),
  ADD UNIQUE KEY `no_rangka` (`no_rangka`),
  ADD KEY `fk_kendaraan_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_kendaraan_model` (`id_model`);

--
-- Indexes for table `kompatibilitas_suku_cadang`
--
ALTER TABLE `kompatibilitas_suku_cadang`
  ADD PRIMARY KEY (`id_suku_cadang`,`id_model`),
  ADD KEY `fk_komp_model` (`id_model`);

--
-- Indexes for table `log_aktivitas_wo`
--
ALTER TABLE `log_aktivitas_wo`
  ADD PRIMARY KEY (`id_log`,`waktu_log`);

--
-- Indexes for table `mekanik`
--
ALTER TABLE `mekanik`
  ADD PRIMARY KEY (`id_mekanik`),
  ADD UNIQUE KEY `kode_mekanik` (`kode_mekanik`);

--
-- Indexes for table `merek_kendaraan`
--
ALTER TABLE `merek_kendaraan`
  ADD PRIMARY KEY (`id_merek`),
  ADD UNIQUE KEY `nama_merek` (`nama_merek`);

--
-- Indexes for table `model_kendaraan`
--
ALTER TABLE `model_kendaraan`
  ADD PRIMARY KEY (`id_model`),
  ADD KEY `fk_model_merek` (`id_merek`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `no_hp` (`no_hp`);

--
-- Indexes for table `pengingat_servis`
--
ALTER TABLE `pengingat_servis`
  ADD PRIMARY KEY (`id_pengingat`),
  ADD KEY `fk_ingat_wo` (`id_wo`),
  ADD KEY `fk_ingat_kendaraan` (`id_kendaraan`),
  ADD KEY `fk_ingat_jasa` (`id_jasa`),
  ADD KEY `idx_pengingat_target` (`status_pengingat`,`target_tanggal`);

--
-- Indexes for table `suku_cadang`
--
ALTER TABLE `suku_cadang`
  ADD PRIMARY KEY (`id_suku_cadang`),
  ADD UNIQUE KEY `kode_part` (`kode_part`),
  ADD KEY `fk_part_kategori` (`id_kategori`);

--
-- Indexes for table `work_order`
--
ALTER TABLE `work_order`
  ADD PRIMARY KEY (`id_wo`),
  ADD KEY `fk_wo_kendaraan` (`id_kendaraan`),
  ADD KEY `fk_wo_mekanik` (`id_mekanik`),
  ADD KEY `idx_wo_status_antrean` (`status_wo`,`nomor_antrean`),
  ADD KEY `idx_wo_tanggal` (`tanggal_masuk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_wo_jasa`
--
ALTER TABLE `detail_wo_jasa`
  MODIFY `id_detail_jasa` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `detail_wo_suku_cadang`
--
ALTER TABLE `detail_wo_suku_cadang`
  MODIFY `id_detail_part` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `jasa_servis`
--
ALTER TABLE `jasa_servis`
  MODIFY `id_jasa` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `kategori_suku_cadang`
--
ALTER TABLE `kategori_suku_cadang`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `log_aktivitas_wo`
--
ALTER TABLE `log_aktivitas_wo`
  MODIFY `id_log` bigint(20) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `mekanik`
--
ALTER TABLE `mekanik`
  MODIFY `id_mekanik` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `merek_kendaraan`
--
ALTER TABLE `merek_kendaraan`
  MODIFY `id_merek` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `model_kendaraan`
--
ALTER TABLE `model_kendaraan`
  MODIFY `id_model` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `pengingat_servis`
--
ALTER TABLE `pengingat_servis`
  MODIFY `id_pengingat` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `suku_cadang`
--
ALTER TABLE `suku_cadang`
  MODIFY `id_suku_cadang` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `work_order`
--
ALTER TABLE `work_order`
  MODIFY `id_wo` int(11) NOT NULL AUTO_INCREMENT;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_wo_jasa`
--
ALTER TABLE `detail_wo_jasa`
  ADD CONSTRAINT `fk_detjasa_jasa` FOREIGN KEY (`id_jasa`) REFERENCES `jasa_servis` (`id_jasa`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detjasa_wo` FOREIGN KEY (`id_wo`) REFERENCES `work_order` (`id_wo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `detail_wo_suku_cadang`
--
ALTER TABLE `detail_wo_suku_cadang`
  ADD CONSTRAINT `fk_detpart_part` FOREIGN KEY (`id_suku_cadang`) REFERENCES `suku_cadang` (`id_suku_cadang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detpart_wo` FOREIGN KEY (`id_wo`) REFERENCES `work_order` (`id_wo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chk_qty_part` CHECK (`qty` > 0);

--
-- Constraints for table `jasa_servis`
--
ALTER TABLE `jasa_servis`
  ADD CONSTRAINT `chk_harga_jasa` CHECK (`harga_jasa` >= 0);

--
-- Constraints for table `kategori_suku_cadang`
--
ALTER TABLE `kategori_suku_cadang`
  ADD CONSTRAINT `fk_kategori_induk` FOREIGN KEY (`id_induk`) REFERENCES `kategori_suku_cadang` (`id_kategori`) ON UPDATE CASCADE;

--
-- Constraints for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `fk_kendaraan_model` FOREIGN KEY (`id_model`) REFERENCES `model_kendaraan` (`id_model`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kendaraan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `chk_km_awal` CHECK (`km_terakhir` >= 0);

--
-- Constraints for table `kompatibilitas_suku_cadang`
--
ALTER TABLE `kompatibilitas_suku_cadang`
  ADD CONSTRAINT `fk_komp_model` FOREIGN KEY (`id_model`) REFERENCES `model_kendaraan` (`id_model`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_komp_part` FOREIGN KEY (`id_suku_cadang`) REFERENCES `suku_cadang` (`id_suku_cadang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mekanik`
--
ALTER TABLE `mekanik`
  ADD CONSTRAINT `chk_komisi` CHECK (`persentase_komisi` >= 0 and `persentase_komisi` <= 100);

--
-- Constraints for table `model_kendaraan`
--
ALTER TABLE `model_kendaraan`
  ADD CONSTRAINT `fk_model_merek` FOREIGN KEY (`id_merek`) REFERENCES `merek_kendaraan` (`id_merek`) ON UPDATE CASCADE;

--
-- Constraints for table `pengingat_servis`
--
ALTER TABLE `pengingat_servis`
  ADD CONSTRAINT `fk_ingat_jasa` FOREIGN KEY (`id_jasa`) REFERENCES `jasa_servis` (`id_jasa`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ingat_kendaraan` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ingat_wo` FOREIGN KEY (`id_wo`) REFERENCES `work_order` (`id_wo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `suku_cadang`
--
ALTER TABLE `suku_cadang`
  ADD CONSTRAINT `fk_part_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_suku_cadang` (`id_kategori`) ON UPDATE CASCADE,
  ADD CONSTRAINT `chk_harga_part` CHECK (`harga_jual` >= 0),
  ADD CONSTRAINT `chk_stok_part` CHECK (`stok` >= 0);

--
-- Constraints for table `work_order`
--
ALTER TABLE `work_order`
  ADD CONSTRAINT `fk_wo_kendaraan` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wo_mekanik` FOREIGN KEY (`id_mekanik`) REFERENCES `mekanik` (`id_mekanik`) ON UPDATE CASCADE,
  ADD CONSTRAINT `chk_km_masuk` CHECK (`km_masuk` >= 0);

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`db_bengkel`@`localhost` EVENT `evt_kirim_pengingat_servis` ON SCHEDULE EVERY 1 DAY STARTS '2026-11-17 15:24:27' ON COMPLETION NOT PRESERVE ENABLE DO UPDATE pengingat_servis
    SET status_pengingat = 'TERKIRIM'
    WHERE status_pengingat = 'MENUNGGU'
      AND target_tanggal IS NOT NULL
      AND target_tanggal <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)$$

DELIMITER ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
