-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               PostgreSQL 18.3 on x86_64-windows, compiled by msvc-19.44.35223, 64-bit
-- Server OS:                    
-- HeidiSQL Version:             12.17.0.7270
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES  */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table public.mst_kelompok_donor_darah
CREATE TABLE IF NOT EXISTS "mst_kelompok_donor_darah" (
	"mkdd_kode" VARCHAR(5) NOT NULL,
	"mkdd_jenis_kdd" CHAR(1) NOT NULL,
	"mkdd_nama" VARCHAR(100) NOT NULL,
	"mkdd_alamat" VARCHAR(300) NULL DEFAULT NULL::character varying,
	"mkdd_notelp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mkdd_cp" VARCHAR(100) NOT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mkdd_isaktif" CHAR(1) NOT NULL,
	"mkdd_lastupdate" TIMESTAMP NOT NULL,
	"mkdd_userupdate" BIGINT NOT NULL,
	"mkdd_is_internal_rs" CHAR(1) NOT NULL,
	PRIMARY KEY ("mkdd_kode"),
	CONSTRAINT "MST_KELOMPOK_DONOR_DARAH_R01" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_KELOMPOK_DONOR_DARAH_R02" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "MKDD_RKO_KODE" ON "mst_kelompok_donor_darah" ("ref_kotakab_rko_kode");

-- Dumping data for table public.mst_kelompok_donor_darah: -1 rows
INSERT INTO "mst_kelompok_donor_darah" ("mkdd_kode", "mkdd_jenis_kdd", "mkdd_nama", "mkdd_alamat", "mkdd_notelp", "mkdd_cp", "ref_propinsi_rpr_kode", "ref_kotakab_rko_kode", "mkdd_isaktif", "mkdd_lastupdate", "mkdd_userupdate", "mkdd_is_internal_rs") VALUES
	('1', '1', 'Civitas PSIK UGM', 'PSIK UGM', '-', '-', '34', '3471', '0', '2025-08-09 09:59:45', 2510, '0'),
	('10', '1', 'Pendonor Hotel 101', 'Hotel 101', '-', '-', '34', '3471', '0', '2025-08-09 09:52:16', 2510, '0'),
	('11', '1', 'Pendonor PT Kontak Perkasa Futures', 'PT Kontak Perkasa Futures Jln. Urip Sumoharjo No. 111 Klitren Yogyakarta', '-', '-', '34', '3471', '0', '2025-08-09 10:02:13', 2510, '0'),
	('12', '1', 'Jemaat GKI Ngupasan', 'GKI Ngupasan', '-', '-', '34', '3471', '0', '2025-08-09 09:50:36', 2510, '0'),
	('13', '1', 'Pendonor Westlake', 'Westlake', '-', '-', '34', '3471', '0', '2025-08-09 10:03:03', 2510, '0'),
	('14', '1', 'Pendonor Malioboro Mall', 'Malioboro Mall', '-', '-', '34', '3471', '0', '2025-08-09 09:55:10', 2510, '0'),
	('15', '1', 'Jamaah Masjid Sudja''', 'Masjid Sudja''', '-', '-', '34', '3471', '0', '2025-08-09 09:56:24', 2510, '0'),
	('16', '1', 'Civitas Departemen Perikanan UGM', 'Departemen Perikanan UGM', '-', '-', '34', '3471', '0', '2025-08-09 09:48:51', 2510, '0'),
	('17', '1', 'Civitas Vokasi UGM', 'Vokasi UGM', '-', '-', '34', '3471', '0', '2025-08-09 10:03:52', 2510, '0'),
	('18', '1', 'Civitas FEB UGM', 'Kampus FEB UGM', '-', '-', '34', '3471', '0', '2025-08-09 09:49:17', 2510, '0'),
	('19', '1', 'Civitas MIPA UGM', 'MIPA UGM', '-', '-', '34', '3471', '0', '2025-08-09 09:56:48', 2510, '0'),
	('2', '1', 'Pendonor Hotel Mercure', 'Hotel Mercure', '-', '-', '34', '3471', '0', '2025-08-09 09:52:42', 2510, '0'),
	('20', '1', 'Pendonor Grapari Telkomsel Jogja', 'Grapari Telkomsel Jogja', '-', '-', '34', '3471', '0', '2025-08-09 09:51:11', 2510, '0'),
	('21', '1', 'Warga Balai RW 13 Malangan', 'Balai RW 13 Malangan', '-', '-', '34', '3471', '0', '2025-08-09 09:45:56', 2510, '0'),
	('22', '1', 'Civitas Biologi UGM', 'Biologi UGM', '-', '-', '34', '3471', '0', '2025-08-09 09:47:12', 2510, '0'),
	('23', '1', 'Pendonor JNE', 'JNE', '-', '-', '34', '3471', '0', '2025-08-09 09:52:58', 2510, '0'),
	('24', '1', 'Warga Gedung Muhammadiyah', 'Gedung Muhammadiyah', '-', '-', '34', '3471', '0', '2025-08-09 09:49:55', 2510, '0'),
	('25', '1', 'Civitas SD Babarsari', 'SD Babarsari', '-', '-', '34', '3471', '0', '2025-08-09 10:00:21', 2510, '0'),
	('26', '1', 'Pendonor Kantor Imigrasi Yogyakarta', 'Kantor Imigrasi Yogyakarta', '-', '-', '34', '3471', '0', '2025-08-09 09:54:45', 2510, '0'),
	('27', '1', 'Jamaah MTA Sleman', 'MTA Sleman', '-', '-', '34', '3471', '0', '2025-08-09 09:57:10', 2510, '0'),
	('28', '1', 'Warga Ngringin', 'Balai Sarpras Ngringin Condong Catur Depok Sleman', '-', '-', '34', '3471', '0', '2025-08-09 09:46:28', 2510, '0'),
	('29', '1', 'Civitas SMA N 1 Yogyakarta', 'SMA N 1 Yogyakarta', '-', '-', '34', '3471', '0', '2025-08-09 10:04:20', 2510, '0'),
	('3', '1', 'Pendonor UPD RS Sardjito', 'UPTD RSUP Dr. Sardjito', '-', '-', '34', '3471', '1', '2025-08-09 08:19:23', 2510, '0'),
	('30', '1', 'Civitas SMA N 1 Yogyakarta', 'SMA 1 Yogyakarta', '087724880815', 'JENDRA', NULL, NULL, '0', '2025-08-09 10:03:24', 2510, '0'),
	('31', '1', 'Pendonor POGI Sardjito', 'RSUP Sardjito', '082220232554', 'Rinanasita dr obsgin', '34', NULL, '0', '2025-08-09 09:58:49', 2510, '1'),
	('32', '2', 'Pendonor PPNI', NULL, '-', '-', NULL, NULL, '0', '2025-08-09 09:59:22', 2510, '0'),
	('33', '2', 'Pendonor YKAI dan Inspirasien', NULL, '081212293911', '081212293911', '34', '3404', '0', '2025-08-09 10:05:51', 2510, '0'),
	('34', '1', 'Jamaah Masjid Al Huda Ngadimulyo', 'Kampung Ngadimulyo, Pakuncen', NULL, 'Ari', '34', '3471', '0', '2025-08-09 09:55:43', 2510, '0'),
	('35', '1', 'Pendonor BBPOM DIY', 'Jl. Titi Bumi', '081578794547', 'nurlaela', '34', '3471', '0', '2025-09-27 17:13:46', 2510, '0'),
	('36', '1', 'Pengunjung Bis Donor Sardjito', 'UPTD Sardjito', '082221471229', 'Ari Setiawan', '34', '3404', '1', '2025-08-09 10:32:42', 2510, '1'),
	('37', '1', 'Civitas Akademika UGM', 'Bulaksumur', '-', '-', '34', '3404', '1', '2025-08-21 07:42:17', 2501, '0'),
	('38', '1', 'JEMAAT GEREJA GKI PAKEM', 'JLN. KALIURANG KM 20', '-', '-', '34', '3404', '1', '2025-10-12 13:39:37', 2511, '0'),
	('39', '2', 'Pengunjung Pameran Yogyakomtek', 'Gelanggang Mahasiswa UGM', '-', '-', '34', '3404', '1', '2025-10-18 06:31:33', 2510, '0'),
	('4', '1', 'Pendonor Denpom IV/2 Yogyakarta', 'Denpom IV/2 Yogyakarta', '-', '-', '34', '3471', '0', '2025-08-09 09:51:40', 2510, '0'),
	('40', '1', '12', 'bantul', '12', '12', '34', '3403', '0', '2025-11-07 11:05:54.172018', 6162, '0'),
	('41', '1', 'aaaaa', 'aaaaaa bbbbbbb', 'aa', 'aa', '21', '1307', '1', '2026-01-28 09:53:45.726109', 1450, '0'),
	('5', '1', 'Pendonor Hotel Granzuri', 'Hotel Granzuri', '-', '-', '34', '3471', '0', '2025-08-09 09:52:31', 2510, '0'),
	('6', '1', 'Pendonor Yayasan Kanker Anak Indonesia', 'Yayasan Kanker Anak Indonesia', '-', '-', '34', '3471', '0', '2025-08-09 10:05:09', 2510, '0'),
	('7', '1', 'Civitas Universitas ''Aisyiyah', 'Kampus Universitas ''Aisyiyah', '-', '-', '34', '3471', '0', '2025-08-09 09:54:11', 2510, '0'),
	('8', '1', 'Jemaat Gereja Bintaran', 'Gereja Bintaran', '-', '-', '34', '3471', '0', '2025-08-09 09:50:11', 2510, '0'),
	('9', '1', 'Warga Padukuhan Karang Malang', 'Balai Padukuhan Karang Malang', '-', '-', '34', '3471', '0', '2025-08-09 09:45:24', 2510, '0');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
