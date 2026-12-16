-- ==========================================================
-- 02_object.sql
-- Stored Procedures, Functions, Views, Triggers, dan Events
-- Kompatibel dengan MySQL & MariaDB (Tanpa DEFINER/User)
-- ==========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ----------------------------------------------------------
-- 1. FUNCTIONS
-- ----------------------------------------------------------
DELIMITER $$

DROP FUNCTION IF EXISTS `fn_hitung_komisi_mekanik`$$
CREATE FUNCTION `fn_hitung_komisi_mekanik`(p_id_mekanik INT, p_bulan INT, p_tahun INT) RETURNS decimal(12,2)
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

-- ----------------------------------------------------------
-- 2. STORED PROCEDURES
-- ----------------------------------------------------------

DROP PROCEDURE IF EXISTS `sp_ambil_wo_berikutnya`$$
CREATE PROCEDURE `sp_ambil_wo_berikutnya`(IN p_id_mekanik INT)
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

    -- Ambil antrean paling awal (lintas hari) dan kunci barisnya agar tidak direbut mekanik lain
    SELECT id_wo INTO v_id_wo
    FROM work_order
    WHERE status_wo = 'ANTRIAN'
    ORDER BY DATE(tanggal_masuk) ASC, nomor_antrean ASC, tanggal_masuk ASC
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

DROP PROCEDURE IF EXISTS `sp_generate_kendaraan_uji`$$
CREATE PROCEDURE `sp_generate_kendaraan_uji`(IN p_jumlah INT)
BEGIN
    DECLARE i INT DEFAULT 1;
    DECLARE v_base INT;
    DECLARE v_n INT;
    DECLARE v_pel INT;
    DECLARE v_model_rand INT;
    DECLARE v_prefix_rangka VARCHAR(5);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    SELECT COALESCE(MAX(id_kendaraan), 0) INTO v_base FROM kendaraan;
    START TRANSACTION;
    WHILE i <= p_jumlah DO
        SET v_n = v_base + i;
        SET v_model_rand = 1 + FLOOR(RAND() * 7);
        -- MH1 untuk Honda (model 1-3), MH3 untuk Yamaha (model 4-6), MH8 untuk Suzuki (model 7)
        SET v_prefix_rangka = IF(v_model_rand <= 3, 'MH1JM', IF(v_model_rand <= 6, 'MH3SG', 'MH8BG'));

        INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat)
        VALUES (CONCAT('Bikers ', v_n),
                CONCAT('0812', LPAD(v_n, 8, '0')),
                CONCAT('Jl. Raya Perawang No. ', 1 + FLOOR(RAND() * 200), ', Siak'));
        SET v_pel = LAST_INSERT_ID();

        INSERT INTO kendaraan (id_pelanggan, id_model, no_polisi, no_rangka, km_terakhir)
        VALUES (v_pel,
                v_model_rand,
                CONCAT('BM ', LPAD(2000 + v_n, 4, '0'), ' MT'),
                CONCAT(v_prefix_rangka, LPAD(v_n, 12, '0')),
                0);
        SET i = i + 1;
    END WHILE;
    COMMIT;
END$$

DROP PROCEDURE IF EXISTS `sp_generate_wo_uji`$$
CREATE PROCEDURE `sp_generate_wo_uji`(IN p_jumlah INT,
                                    IN p_mulai DATETIME,
                                    IN p_akhir DATETIME)
BEGIN
    DECLARE i INT DEFAULT 0;
    DECLARE v_menit BIGINT;
    DECLARE v_min_k INT;
    DECLARE v_max_k INT;
    DECLARE v_max_m INT DEFAULT 1;
    DECLARE v_kend INT;
    DECLARE v_model INT;
    DECLARE v_km_lama INT;
    DECLARE v_km INT;
    DECLARE v_jasa INT;
    DECLARE v_jasa2 INT;
    DECLARE v_harga DECIMAL(12,2);
    DECLARE v_harga2 DECIMAL(12,2);
    DECLARE v_total DECIMAL(12,2);
    DECLARE v_wo INT;
    DECLARE v_part INT;
    DECLARE v_qty INT;
    DECLARE v_tgl DATETIME;
    DECLARE v_hari DATE DEFAULT NULL;
    DECLARE v_no INT DEFAULT 0;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    IF p_jumlah <= 0 OR p_akhir <= p_mulai THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Parameter tidak valid: jumlah harus > 0 dan tgl_akhir > tgl_mulai';
    END IF;
    SET v_menit = TIMESTAMPDIFF(MINUTE, p_mulai, p_akhir);
    SELECT MIN(id_kendaraan), MAX(id_kendaraan) INTO v_min_k, v_max_k FROM kendaraan;
    SELECT COALESCE(MAX(id_mekanik), 1) INTO v_max_m FROM mekanik WHERE status_aktif = 1;
    IF v_min_k IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Tabel kendaraan kosong: jalankan sp_generate_kendaraan_uji dulu';
    END IF;
    START TRANSACTION;
    WHILE i < p_jumlah DO
        SET v_tgl = DATE_ADD(p_mulai, INTERVAL FLOOR(i * v_menit / p_jumlah) MINUTE);
        IF v_hari IS NULL OR v_hari <> DATE(v_tgl) THEN
            SET v_hari = DATE(v_tgl);
            SET v_no = 0;
        END IF;
        SET v_no = v_no + 1;
        SET v_kend = v_min_k + FLOOR(RAND() * (v_max_k - v_min_k + 1));
        SELECT km_terakhir, id_model INTO v_km_lama, v_model
          FROM kendaraan WHERE id_kendaraan = v_kend;
        SET v_km = v_km_lama + 800 + FLOOR(RAND() * 3200);
        SET v_jasa = 1 + FLOOR(RAND() * 7);
        SELECT harga_jasa INTO v_harga FROM jasa_servis WHERE id_jasa = v_jasa;
        SET v_total = v_harga;
        SET v_jasa2 = NULL;
        IF RAND() < 0.3 THEN
            SET v_jasa2 = MOD(v_jasa + FLOOR(RAND() * 6), 7) + 1;
            SELECT harga_jasa INTO v_harga2 FROM jasa_servis WHERE id_jasa = v_jasa2;
            SET v_total = v_total + v_harga2;
        END IF;
        INSERT INTO work_order
               (id_kendaraan, id_mekanik, nomor_antrean, tanggal_masuk,
                tanggal_selesai, km_masuk, status_wo, total_biaya)
        VALUES (v_kend, 1 + FLOOR(RAND() * v_max_m), v_no, v_tgl,
                DATE_ADD(v_tgl, INTERVAL 90 + FLOOR(RAND() * 240) MINUTE),
                v_km, 'SELESAI', v_total);
        SET v_wo = LAST_INSERT_ID();
        UPDATE kendaraan SET km_terakhir = v_km WHERE id_kendaraan = v_kend;
        INSERT INTO detail_wo_jasa (id_wo, id_jasa, harga_jasa_saat_itu)
        VALUES (v_wo, v_jasa, v_harga);
        IF v_jasa2 IS NOT NULL THEN
            INSERT INTO detail_wo_jasa (id_wo, id_jasa, harga_jasa_saat_itu)
            VALUES (v_wo, v_jasa2, v_harga2);
        END IF;
        IF RAND() < 0.4 THEN
            SET v_part = NULL;
            SELECT ks.id_suku_cadang INTO v_part
              FROM kompatibilitas_suku_cadang ks
              JOIN suku_cadang sc ON sc.id_suku_cadang = ks.id_suku_cadang
             WHERE ks.id_model = v_model AND sc.stok >= 1000
             ORDER BY RAND() LIMIT 1;
            IF v_part IS NOT NULL THEN
                SET v_qty = 1 + FLOOR(RAND() * 4);
                INSERT INTO detail_wo_suku_cadang
                       (id_wo, id_suku_cadang, qty, harga_jual_saat_itu)
                VALUES (v_wo, v_part, v_qty, 0);
            END IF;
        END IF;
        SET i = i + 1;
        IF MOD(i, 1000) = 0 THEN
            COMMIT;
            START TRANSACTION;
        END IF;
    END WHILE;
    COMMIT;
END$$

DROP PROCEDURE IF EXISTS `sp_selesaikan_wo`$$
CREATE PROCEDURE `sp_selesaikan_wo`(IN p_id_wo INT)
BEGIN
    DECLARE v_jml_item INT DEFAULT 0;

    START TRANSACTION;

    SELECT (
        (SELECT COUNT(*) FROM detail_wo_jasa WHERE id_wo = p_id_wo) +
        (SELECT COUNT(*) FROM detail_wo_suku_cadang WHERE id_wo = p_id_wo)
    ) INTO v_jml_item;

    IF v_jml_item = 0 THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'GAGAL: WO belum memiliki jasa servis atau suku cadang. Gunakan Batalkan WO jika tidak ada pengerjaan.';
    END IF;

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

DROP PROCEDURE IF EXISTS `sp_tambah_jasa_wo`$$
CREATE PROCEDURE `sp_tambah_jasa_wo`(IN p_id_wo INT, IN p_id_jasa INT)
BEGIN
    DECLARE v_status VARCHAR(20);
    DECLARE v_harga DECIMAL(12,2);
    START TRANSACTION;

    SELECT status_wo INTO v_status FROM work_order WHERE id_wo = p_id_wo FOR UPDATE;

    IF v_status IS NULL OR v_status NOT IN ('ANTRIAN', 'DIKERJAKAN') THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'GAGAL: Jasa tidak dapat ditambahkan ke Work Order yang sudah selesai atau dibatalkan.';
    END IF;

    SELECT harga_jasa INTO v_harga FROM jasa_servis WHERE id_jasa = p_id_jasa;
    
    INSERT INTO detail_wo_jasa (id_wo, id_jasa, harga_jasa_saat_itu)
    VALUES (p_id_wo, p_id_jasa, v_harga);
    
    UPDATE work_order SET total_biaya = total_biaya + v_harga WHERE id_wo = p_id_wo;
    
    COMMIT;
END$$

DROP PROCEDURE IF EXISTS `sp_hapus_jasa_wo`$$
CREATE PROCEDURE `sp_hapus_jasa_wo`(IN p_id_wo INT, IN p_id_detail_jasa INT)
BEGIN
    DECLARE v_status VARCHAR(20);
    DECLARE v_harga DECIMAL(12,2);

    START TRANSACTION;

    SELECT status_wo INTO v_status FROM work_order WHERE id_wo = p_id_wo FOR UPDATE;

    IF v_status IS NULL THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'GAGAL: Work Order tidak ditemukan.';
    END IF;

    IF v_status NOT IN ('ANTRIAN', 'DIKERJAKAN') THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'GAGAL: Jasa pada Work Order yang sudah selesai atau batal tidak dapat dihapus.';
    END IF;

    SELECT harga_jasa_saat_itu INTO v_harga
    FROM detail_wo_jasa
    WHERE id_detail_jasa = p_id_detail_jasa AND id_wo = p_id_wo;

    IF v_harga IS NULL THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'GAGAL: Rincian jasa tidak ditemukan pada Work Order ini.';
    END IF;

    DELETE FROM detail_wo_jasa WHERE id_detail_jasa = p_id_detail_jasa AND id_wo = p_id_wo;
    UPDATE work_order SET total_biaya = GREATEST(0, total_biaya - v_harga) WHERE id_wo = p_id_wo;

    COMMIT;
END$$

DROP PROCEDURE IF EXISTS `sp_hapus_part_wo`$$
CREATE PROCEDURE `sp_hapus_part_wo`(IN p_id_wo INT, IN p_id_detail_part INT)
BEGIN
    DECLARE v_status VARCHAR(20);
    DECLARE v_id_part INT;
    DECLARE v_qty INT;
    DECLARE v_harga DECIMAL(12,2);

    START TRANSACTION;

    SELECT status_wo INTO v_status FROM work_order WHERE id_wo = p_id_wo FOR UPDATE;

    IF v_status IS NULL THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'GAGAL: Work Order tidak ditemukan.';
    END IF;

    IF v_status NOT IN ('ANTRIAN', 'DIKERJAKAN') THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'GAGAL: Suku cadang pada Work Order yang sudah selesai atau batal tidak dapat dihapus.';
    END IF;

    SELECT id_suku_cadang, qty, harga_jual_saat_itu INTO v_id_part, v_qty, v_harga
    FROM detail_wo_suku_cadang
    WHERE id_detail_part = p_id_detail_part AND id_wo = p_id_wo;

    IF v_id_part IS NULL THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'GAGAL: Rincian suku cadang tidak ditemukan pada Work Order ini.';
    END IF;

    DELETE FROM detail_wo_suku_cadang WHERE id_detail_part = p_id_detail_part AND id_wo = p_id_wo;
    UPDATE suku_cadang SET stok = stok + v_qty WHERE id_suku_cadang = v_id_part;
    UPDATE work_order SET total_biaya = GREATEST(0, total_biaya - (v_qty * v_harga)) WHERE id_wo = p_id_wo;

    COMMIT;
END$$

DROP PROCEDURE IF EXISTS `sp_batalkan_wo`$$
CREATE PROCEDURE `sp_batalkan_wo`(IN p_id_wo INT)
BEGIN
    DECLARE v_status VARCHAR(20);

    START TRANSACTION;

    SELECT status_wo INTO v_status FROM work_order WHERE id_wo = p_id_wo FOR UPDATE;

    IF v_status IS NULL THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'GAGAL: Work Order tidak ditemukan.';
    END IF;

    IF v_status NOT IN ('ANTRIAN', 'DIKERJAKAN') THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'GAGAL: Work Order yang sudah selesai atau dibatalkan tidak dapat dibatalkan.';
    END IF;

    -- Kembalikan stok seluruh suku cadang yang sempat terpasang pada WO ini
    UPDATE suku_cadang sc
    JOIN (
        SELECT id_suku_cadang, SUM(qty) AS total_qty
        FROM detail_wo_suku_cadang
        WHERE id_wo = p_id_wo
        GROUP BY id_suku_cadang
    ) dp ON dp.id_suku_cadang = sc.id_suku_cadang
    SET sc.stok = sc.stok + dp.total_qty;

    UPDATE work_order
    SET status_wo = 'BATAL'
    WHERE id_wo = p_id_wo;

    COMMIT;
END$$

DELIMITER ;

-- ----------------------------------------------------------
-- 3. VIEWS
-- ----------------------------------------------------------

DROP TABLE IF EXISTS `v_antrean_aktif`;
DROP VIEW IF EXISTS `v_antrean_aktif`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY INVOKER VIEW `v_antrean_aktif` AS select `wo`.`id_wo` AS `id_wo`,`wo`.`nomor_antrean` AS `nomor_antrean`,`k`.`no_polisi` AS `no_polisi`,`mk`.`nama_model` AS `nama_model`,`wo`.`status_wo` AS `status_wo`,coalesce(`m`.`nama_mekanik`,'Belum Diambil') AS `mekanik` from (((`work_order` `wo` join `kendaraan` `k` on(`wo`.`id_kendaraan` = `k`.`id_kendaraan`)) join `model_kendaraan` `mk` on(`k`.`id_model` = `mk`.`id_model`)) left join `mekanik` `m` on(`wo`.`id_mekanik` = `m`.`id_mekanik`)) where `wo`.`status_wo` in ('ANTRIAN','DIKERJAKAN');

DROP TABLE IF EXISTS `v_laporan_komisi_mekanik`;
DROP VIEW IF EXISTS `v_laporan_komisi_mekanik`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY INVOKER VIEW `v_laporan_komisi_mekanik` AS select `m`.`id_mekanik` AS `id_mekanik`,`m`.`nama_mekanik` AS `nama_mekanik`,month(`wo`.`tanggal_selesai`) AS `bulan`,year(`wo`.`tanggal_selesai`) AS `tahun`,`fn_hitung_komisi_mekanik`(`m`.`id_mekanik`,month(`wo`.`tanggal_selesai`),year(`wo`.`tanggal_selesai`)) AS `total_komisi`,rank() over ( partition by year(`wo`.`tanggal_selesai`),month(`wo`.`tanggal_selesai`) order by `fn_hitung_komisi_mekanik`(`m`.`id_mekanik`,month(`wo`.`tanggal_selesai`),year(`wo`.`tanggal_selesai`)) desc) AS `peringkat` from (`mekanik` `m` join `work_order` `wo` on(`m`.`id_mekanik` = `wo`.`id_mekanik`)) where `wo`.`status_wo` = 'SELESAI' group by `m`.`id_mekanik`,`m`.`nama_mekanik`,year(`wo`.`tanggal_selesai`),month(`wo`.`tanggal_selesai`);

DROP TABLE IF EXISTS `v_pelanggan_masked`;
DROP VIEW IF EXISTS `v_pelanggan_masked`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY INVOKER VIEW `v_pelanggan_masked` AS select `pelanggan`.`id_pelanggan` AS `id_pelanggan`,`pelanggan`.`nama_pelanggan` AS `nama_pelanggan`,concat(left(`pelanggan`.`no_hp`,4),'****',right(`pelanggan`.`no_hp`,3)) AS `no_hp_disamarkan`,`pelanggan`.`alamat` AS `alamat` from `pelanggan`;

DROP TABLE IF EXISTS `v_top3_part_per_model`;
DROP VIEW IF EXISTS `v_top3_part_per_model`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY INVOKER VIEW `v_top3_part_per_model` AS with RekapPart as (select `mk`.`nama_model` AS `nama_model`,`sc`.`nama_part` AS `nama_part`,sum(`dp`.`qty`) AS `total_terjual`,dense_rank() over ( partition by `mk`.`id_model` order by sum(`dp`.`qty`) desc) AS `ranking` from ((((`detail_wo_suku_cadang` `dp` join `work_order` `wo` on(`dp`.`id_wo` = `wo`.`id_wo`)) join `kendaraan` `k` on(`wo`.`id_kendaraan` = `k`.`id_kendaraan`)) join `model_kendaraan` `mk` on(`k`.`id_model` = `mk`.`id_model`)) join `suku_cadang` `sc` on(`dp`.`id_suku_cadang` = `sc`.`id_suku_cadang`)) where `wo`.`status_wo` = 'SELESAI' group by `mk`.`id_model`,`mk`.`nama_model`,`sc`.`id_suku_cadang`,`sc`.`nama_part`)select `rekappart`.`nama_model` AS `nama_model`,`rekappart`.`nama_part` AS `nama_part`,`rekappart`.`total_terjual` AS `total_terjual`,`rekappart`.`ranking` AS `ranking` from `rekappart` where `rekappart`.`ranking` <= 3;

-- ----------------------------------------------------------
-- 4. TRIGGERS
-- ----------------------------------------------------------
DELIMITER $$

DROP TRIGGER IF EXISTS `trg_update_total_part`$$
CREATE TRIGGER `trg_update_total_part` AFTER INSERT ON `detail_wo_suku_cadang`
 FOR EACH ROW BEGIN
    UPDATE work_order
    SET total_biaya = total_biaya + (NEW.qty * NEW.harga_jual_saat_itu)
    WHERE id_wo = NEW.id_wo;
END
$$

DROP TRIGGER IF EXISTS `trg_validasi_dan_potong_stok`$$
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

DROP TRIGGER IF EXISTS `trg_after_update_wo`$$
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

DROP TRIGGER IF EXISTS `trg_cek_km_kendaraan`$$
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

-- ----------------------------------------------------------
-- 5. EVENTS
-- ----------------------------------------------------------

DROP EVENT IF EXISTS `evt_kirim_pengingat_servis`$$
CREATE EVENT `evt_kirim_pengingat_servis` ON SCHEDULE EVERY 1 DAY STARTS '2026-11-17 15:24:27' ON COMPLETION NOT PRESERVE ENABLE DO UPDATE pengingat_servis
    SET status_pengingat = 'TERKIRIM'
    WHERE status_pengingat = 'MENUNGGU'
      AND target_tanggal IS NOT NULL
      AND target_tanggal <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)$$

DELIMITER ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
