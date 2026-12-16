-- ==========================================================
-- 03_seed-v2.sql
-- Data Master Awal + Eksekusi Stored Procedure Seeding Massal
-- Kompatibel dengan MySQL & MariaDB (Tanpa DEFINER/User)
-- ==========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ----------------------------------------------------------
-- 1. DATA REFERENSI & MASTER (Syarat Wajib Sebelum CALL SP)
-- ----------------------------------------------------------

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_11_30_171211_jalankan_ddl_db_bengkel', 1);

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Manajer Bengkel', 'manajer@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'manajer', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(2, 'Kasir Utama', 'kasir@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'kasir', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(3, 'Rizky Pratama', 'mekanik1@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'mekanik', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(4, 'Dedi Kurniawan', 'mekanik2@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'mekanik', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(5, 'Andi Saputra', 'mekanik3@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'mekanik', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(6, 'Fajar Nugroho', 'mekanik4@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'mekanik', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(7, 'Hendra Wijaya', 'mekanik5@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'mekanik', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(8, 'Bikers 1', 'pelanggan1@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'pelanggan', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(9, 'Bikers 2', 'pelanggan2@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'pelanggan', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(10, 'Bikers 3', 'pelanggan3@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'pelanggan', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(11, 'Bikers 4', 'pelanggan4@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'pelanggan', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10'),
(12, 'Bikers 5', 'pelanggan5@motox.test', '$2y$12$XkLKA7Fpc979ZY1eEnG3N.zgyu6PdebKjleEzdmhyH8lTTVKLVSuq', 'pelanggan', NULL, '2026-12-15 02:13:10', '2026-12-15 02:13:10');

INSERT INTO `merek_kendaraan` (`id_merek`, `nama_merek`) VALUES
(1, 'Honda'),
(2, 'Yamaha'),
(3, 'Suzuki'),
(4, 'Kawasaki'),
(5, 'Vespa'),
(6, 'TVS'),
(7, 'Benelli'),
(8, 'Royal Enfield'),
(9, 'KTM'),
(10, 'Piaggio');

INSERT INTO `model_kendaraan` (`id_model`, `id_merek`, `nama_model`, `tahun_produksi`) VALUES
(1, 1, 'Beat FI / ESP', 2024),
(2, 1, 'Vario 160', 2024),
(3, 1, 'PCX 160', 2024),
(4, 2, 'NMAX 155', 2024),
(5, 2, 'Aerox 155', 2024),
(6, 2, 'Mio M3 125', 2023),
(7, 3, 'Satria F150 FI', 2024),
(8, 1, 'Vario 125', 2024),
(9, 1, 'Scoopy', 2024),
(10, 1, 'Genio', 2024),
(11, 1, 'Stylo 160', 2024),
(12, 1, 'ADV 160', 2024),
(13, 1, 'Supra X 125 FI', 2023),
(14, 1, 'Supra GTR 150', 2023),
(15, 1, 'Revo X', 2023),
(16, 1, 'Sonic 150R', 2023),
(17, 1, 'CB150R StreetFire', 2024),
(18, 1, 'CB150X', 2024),
(19, 1, 'CBR150R', 2024),
(20, 1, 'CBR250RR', 2024),
(21, 1, 'CRF150L', 2024),
(22, 1, 'Forza 250', 2024),
(23, 2, 'Lexi LX 155', 2024),
(24, 2, 'Fazzio Hybrid', 2024),
(25, 2, 'Grand Filano Hybrid', 2024),
(26, 2, 'Gear 125', 2024),
(27, 2, 'FreeGo 125', 2024),
(28, 2, 'XMAX 250', 2024),
(29, 2, 'Jupiter Z1', 2023),
(30, 2, 'Vega Force', 2023),
(31, 2, 'MX King 150', 2024),
(32, 2, 'Vixion R', 2023),
(33, 2, 'MT-15', 2024),
(34, 2, 'MT-25', 2024),
(35, 2, 'YZF-R15', 2024),
(36, 2, 'YZF-R25', 2024),
(37, 2, 'XSR 155', 2024),
(38, 2, 'WR 155R', 2024),
(39, 3, 'Nex II', 2024),
(40, 3, 'Address FI', 2023),
(41, 3, 'Burgman Street 125EX', 2024),
(42, 3, 'GSX-R150', 2024),
(43, 3, 'GSX-S150', 2024),
(44, 3, 'V-Strom 250SX', 2024),
(45, 4, 'Ninja 250', 2024),
(46, 4, 'Ninja ZX-25R', 2024),
(47, 4, 'KLX 150', 2024),
(48, 4, 'KLX 230', 2024),
(49, 4, 'W175', 2024),
(50, 4, 'Versys-X 250', 2024),
(51, 5, 'LX 125 i-get', 2024),
(52, 5, 'Primavera 150', 2024),
(53, 5, 'Sprint 150', 2024),
(54, 5, 'GTS 150', 2024),
(55, 6, 'Callisto 110', 2024),
(56, 6, 'Ntorq 125', 2024),
(57, 6, 'Ronin 225', 2024),
(58, 7, 'Panarea 125', 2024),
(59, 7, 'Patagonian Eagle 250', 2024),
(60, 8, 'Classic 350', 2024),
(61, 8, 'Hunter 350', 2024),
(62, 9, 'Duke 200', 2023),
(63, 9, 'Duke 250', 2024),
(64, 10, 'Medley 150', 2024);

INSERT INTO `jasa_servis` (`id_jasa`, `kode_jasa`, `nama_jasa`, `harga_jasa`, `interval_km`, `interval_bulan`) VALUES
(1, 'JS-MTR-01', 'Servis Ringan & Pembersihan Throttle Body', '65000.00', 3000, 3),
(2, 'JS-MTR-02', 'Ganti Oli Mesin & Gardan', '20000.00', 2000, 2),
(3, 'JS-MTR-03', 'Servis CVT & Greasing Pulley', '50000.00', 8000, 6),
(4, 'JS-MTR-04', 'Ganti Kampas Rem Depan / Belakang', '25000.00', 10000, NULL),
(5, 'JS-MTR-05', 'Kuras Minyak Rem & Bleeding', '40000.00', 15000, 12),
(6, 'JS-MTR-06', 'Ganti V-Belt & Roller Set', '45000.00', 20000, 18),
(7, 'JS-MTR-07', 'Turun Mesin Ringan (Top Overhaul)', '300000.00', NULL, NULL);

-- Kategori bertingkat (parent-child) untuk mendukung Recursive CTE (AB-4)
INSERT INTO `kategori_suku_cadang` (`id_kategori`, `id_induk`, `nama_kategori`) VALUES
(1, NULL, 'Pelumas & Cairan'),
(2, NULL, 'Sistem Penggerak (CVT & Rantai)'),
(3, NULL, 'Sistem Pengereman'),
(4, NULL, 'Pengapian & Filter'),
(5, 1, 'Oli Mesin Matic'),
(6, 2, 'V-Belt & Roller'),
(7, 3, 'Kampas Rem Cakram'),
(8, 4, 'Busi & Pengapian');

-- Stok sementara diset tinggi agar sp_generate_wo_uji (syarat sc.stok >= 1000 & trigger potong stok) berjalan lancar
INSERT INTO `suku_cadang` (`id_suku_cadang`, `id_kategori`, `kode_part`, `nama_part`, `harga_jual`, `stok`) VALUES
(1, 5, 'OIL-HND-08', 'Oli MPX2 Matic 0.8L', '52000.00', 500),
(2, 5, 'OIL-HND-10', 'Oli SPX2 Matic 1.0L', '68000.00', 500),
(3, 5, 'OIL-YMH-10', 'Yamalube Super Matic 1.0L', '65000.00', 500),
(4, 5, 'OIL-SZK-10', 'Ecstar R7000 10W-40 1.0L', '62000.00', 50000),
(5, 6, 'CVT-VBLT-HND', 'V-Belt & Roller Kit Honda Matic', '165000.00', 500),
(6, 6, 'CVT-VBLT-YMH', 'V-Belt & Roller Kit Yamaha Maxi', '180000.00', 500),
(7, 7, 'BRK-PAD-UNV', 'Kampas Rem Cakram Depan (Ceramic)', '45000.00', 500),
(8, 8, 'IGN-SPK-IRD', 'Busi Iridium Denso IU24', '95000.00', 500);

INSERT INTO `kompatibilitas_suku_cadang` (`id_suku_cadang`, `id_model`) VALUES
(1, 1),
(2, 2), (2, 3),
(3, 4), (3, 5), (3, 6),
(4, 7),
(5, 1), (5, 2), (5, 3),
(6, 4), (6, 5), (6, 6),
(7, 1), (7, 2), (7, 3), (7, 4), (7, 5), (7, 6), (7, 7),
(8, 1), (8, 2), (8, 3), (8, 4), (8, 5), (8, 6), (8, 7);

-- Tautkan 5 akun mekanik (id=3..7) ke 5 profil mekanik
INSERT INTO `mekanik` (`id_mekanik`, `user_id`, `kode_mekanik`, `nama_mekanik`, `persentase_komisi`, `status_aktif`) VALUES
(1, 3, 'MK-01', 'Rizky Pratama', '15.00', 1),
(2, 4, 'MK-02', 'Dedi Kurniawan', '15.00', 1),
(3, 5, 'MK-03', 'Andi Saputra', '12.50', 1),
(4, 6, 'MK-04', 'Fajar Nugroho', '12.50', 1),
(5, 7, 'MK-05', 'Hendra Wijaya', '15.00', 1);

-- ----------------------------------------------------------
-- 2. GENERATE DATA TRANSAKSI MASSAL VIA STORED PROCEDURE
-- ----------------------------------------------------------

-- Generate 5.000 data pelanggan & kendaraan secara merata
CALL `sp_generate_kendaraan_uji`(500);

-- Tautkan 5 akun user pelanggan (id=8..12) ke pelanggan 1..5
UPDATE `pelanggan` SET `user_id` = 8  WHERE `id_pelanggan` = 1;
UPDATE `pelanggan` SET `user_id` = 9  WHERE `id_pelanggan` = 2;
UPDATE `pelanggan` SET `user_id` = 10 WHERE `id_pelanggan` = 3;
UPDATE `pelanggan` SET `user_id` = 11 WHERE `id_pelanggan` = 4;
UPDATE `pelanggan` SET `user_id` = 12 WHERE `id_pelanggan` = 5;

-- Generate data work_order beserta detail jasa & suku cadang
CALL `sp_generate_wo_uji`(500, '2025-01-01 08:00:00', '2026-12-16 17:00:00');

-- Set sisa stok akhir yang realistis
UPDATE `suku_cadang` SET `stok` = 50;

-- Simulasikan WO aktif secara konsisten dari id_wo terakhir: 1 mekanik maksimal 1 WO DIKERJAKAN (AB-1)
-- Nomor antrean diurutkan berurutan #1..#14 pada tanggal hari ini agar siap pakai
-- Mekanik 1 dibiarkan bebas agar siap menguji sp_ambil_wo_berikutnya
-- 5 WO antrean terdepan ditautkan ke kendaraan milik pelanggan 1..5 agar terlihat di portal pelanggan
SET @max_wo := (SELECT COALESCE(MAX(id_wo), 0) FROM `work_order`);
UPDATE `work_order`
SET `tanggal_masuk` = DATE_ADD(CURDATE(), INTERVAL (8 + (`id_wo` - (@max_wo - 13))) MINUTE),
    `nomor_antrean` = (`id_wo` - (@max_wo - 14)),
    `tanggal_selesai` = NULL
WHERE `id_wo` BETWEEN (@max_wo - 13) AND @max_wo;

UPDATE `work_order` SET `status_wo` = 'ANTRIAN', `id_mekanik` = NULL WHERE `id_wo` BETWEEN (@max_wo - 9) AND @max_wo;
UPDATE `work_order` wo JOIN `kendaraan` k ON k.id_pelanggan = 1 SET wo.id_kendaraan = k.id_kendaraan, wo.km_masuk = k.km_terakhir + 500 WHERE wo.id_wo = (@max_wo - 9);
UPDATE `work_order` wo JOIN `kendaraan` k ON k.id_pelanggan = 2 SET wo.id_kendaraan = k.id_kendaraan, wo.km_masuk = k.km_terakhir + 500 WHERE wo.id_wo = (@max_wo - 8);
UPDATE `work_order` wo JOIN `kendaraan` k ON k.id_pelanggan = 3 SET wo.id_kendaraan = k.id_kendaraan, wo.km_masuk = k.km_terakhir + 500 WHERE wo.id_wo = (@max_wo - 7);
UPDATE `work_order` wo JOIN `kendaraan` k ON k.id_pelanggan = 4 SET wo.id_kendaraan = k.id_kendaraan, wo.km_masuk = k.km_terakhir + 500 WHERE wo.id_wo = (@max_wo - 6);
UPDATE `work_order` wo JOIN `kendaraan` k ON k.id_pelanggan = 5 SET wo.id_kendaraan = k.id_kendaraan, wo.km_masuk = k.km_terakhir + 500 WHERE wo.id_wo = (@max_wo - 5);
UPDATE `work_order` SET `status_wo` = 'DIKERJAKAN', `id_mekanik` = 2 WHERE `id_wo` = (@max_wo - 10);
UPDATE `work_order` SET `status_wo` = 'DIKERJAKAN', `id_mekanik` = 3 WHERE `id_wo` = (@max_wo - 11);
UPDATE `work_order` SET `status_wo` = 'DIKERJAKAN', `id_mekanik` = 4 WHERE `id_wo` = (@max_wo - 12);
UPDATE `work_order` SET `status_wo` = 'DIKERJAKAN', `id_mekanik` = 5 WHERE `id_wo` = (@max_wo - 13);

-- Bangkitkan data pengingat_servis awal yang valid dari WO selesai yang memiliki jasa ber-interval (AB-6)
INSERT INTO `pengingat_servis` (`id_wo`, `id_kendaraan`, `id_jasa`, `target_km`, `target_tanggal`, `status_pengingat`)
SELECT
    wo.id_wo,
    wo.id_kendaraan,
    dj.id_jasa,
    IF(j.interval_km IS NOT NULL, wo.km_masuk + j.interval_km, NULL),
    IF(j.interval_bulan IS NOT NULL, DATE_ADD(CURDATE(), INTERVAL (wo.id_wo % 10) DAY), NULL),
    IF((wo.id_wo % 3) = 0, 'TERKIRIM', 'MENUNGGU')
FROM `work_order` wo
JOIN `detail_wo_jasa` dj ON dj.id_wo = wo.id_wo
JOIN `jasa_servis` j ON j.id_jasa = dj.id_jasa
WHERE wo.status_wo = 'SELESAI'
  AND (j.interval_km IS NOT NULL OR j.interval_bulan IS NOT NULL)
ORDER BY wo.id_wo DESC
LIMIT 25;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
