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

-- Dumping structure for table public.mst_tab_utama
CREATE TABLE IF NOT EXISTS "mst_tab_utama" (
	"mtu_kode" VARCHAR(5) NOT NULL,
	"mtu_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_modul_mm_id" BIGINT NULL DEFAULT NULL,
	"mtu_nourut" BIGINT NULL DEFAULT NULL,
	"mtu_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mtu_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mtu_userupdate" BIGINT NULL DEFAULT NULL,
	"mtu_is_perlu_verif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mtu_is_auto_input_log" CHAR(1) NOT NULL,
	"mst_keg_logb_mkl_kode" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_unit_inst_mins_kode" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"ref_jns_tngkrj_rjktk_kode" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_smf_msmf_kode" VARCHAR(100) NULL DEFAULT NULL::character varying
);

-- Dumping data for table public.mst_tab_utama: 63 rows
INSERT INTO "mst_tab_utama" ("mtu_kode", "mtu_nama", "mst_modul_mm_id", "mtu_nourut", "mtu_isaktif", "mtu_lastupdate", "mtu_userupdate", "mtu_is_perlu_verif", "mtu_is_auto_input_log", "mst_keg_logb_mkl_kode", "mst_unit_inst_mins_kode", "ref_jns_tngkrj_rjktk_kode", "mst_smf_msmf_kode") VALUES
	('00002', 'REKONSILIASI OBAT', 2002, 3, '1', '2014-06-10 10:27:43', 42, '1', '0', NULL, NULL, NULL, NULL),
	('00003', 'PEMANTAUAN KHUSUS', 2002, 5, '1', '2014-06-10 10:27:43', 42, '1', '0', NULL, NULL, NULL, NULL),
	('00004', 'PENGKAJIAN FUNGSIONAL ADL', 2002, 10, '0', '2014-06-10 10:27:43', 42, '1', '0', NULL, NULL, NULL, NULL),
	('00005', 'RENCANA PENATALAKSANAAN TERINTEGRASI', 2002, 8, '1', '2014-06-10 10:27:43', 42, '1', '0', '00649', NULL, NULL, NULL),
	('00006', 'CATATAN PERKEMBANGAN DAFTAR INSTRUKSI DAN IMPLEMENTASI TERINTEGRASI', 2002, 6, '0', '2014-06-10 10:27:43', 42, '1', '0', NULL, NULL, NULL, NULL),
	('00007', 'MONITORING TERPADU RAWAT INAP', 2002, 7, '0', '2014-06-10 10:27:43', 42, '0', '0', '00138|00139|00140|00141', NULL, NULL, NULL),
	('00008', 'DISCHARGE PLANNING', 2002, 11, '1', '2014-06-10 10:27:43', 42, '1', '0', NULL, NULL, NULL, NULL),
	('00001', 'PENGKAJIAN KEPERAWATAN', 2002, 2, '1', '2014-06-10 10:27:43', 42, '1', '0', '00648', NULL, NULL, NULL),
	('00010', 'EDUKASI PASIEN', 2002, 4, '1', '2014-06-10 10:27:43', 42, '1', '0', NULL, NULL, NULL, NULL),
	('00011', 'SURVEI', 300, 1, '1', '2014-08-11 10:39:54', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00009', 'ALLO Anamnese', 2103, 1, '1', '2014-07-01 20:05:11', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00012', 'Catatan Pelaksanaan Pemberian Obat', 2002, 9, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00013', 'Subjektif', 1802, 1, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00014', 'Objektif', 1802, 2, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00020', 'Terapi', 1203, 5, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00015', 'Data Registrasi Kanker', 1203, 1, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00016', 'Data Pemeriksaan Awal', 1203, 2, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00017', 'Data Klinis', 1203, 3, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00018', 'Follow Up', 1203, 4, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00019', 'Histori Kunjungan', 1203, 5, '1', '2014-08-28 13:22:05', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00027', 'RENCANA PENATALAKSANAAN RAWAT JALAN', 2006, 2, '1', '2019-09-17 10:12:55', 823, '0', '0', NULL, NULL, NULL, NULL),
	('00030', 'Status Fitting RGP', 1200, 1, '1', '2020-06-26 07:20:40', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00047', 'DPJP & ASSESMENT MEDIS', 2002, 1, '1', '2021-03-17 09:16:05', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00023', 'Pemeriksaan Alat', 1802, 3, '1', '2014-08-28 13:22:05', 1449, '0', '0', NULL, NULL, NULL, NULL),
	('00024', 'Pengantar Rawat Inap', 1802, 4, '1', '2014-08-28 13:22:05', 1449, '0', '0', NULL, NULL, NULL, NULL),
	('00026', 'PENGKAJIAN KEPERAWATAN', 2006, 1, '1', '2017-11-10 11:15:37', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00032', 'RENCANA PENATALAKSANAAN RAWAT DARURAT', 9803, 2, '1', '2020-10-15 09:25:51', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00031', 'PENGKAJIAN KEPERAWATAN IGD', 9803, 1, '1', '2020-10-15 09:25:51', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00034', 'Asesmen Awal Medis Gawat Darurat', 1200, 1, '1', '2020-10-15 09:48:40', 744, '0', '0', NULL, NULL, NULL, NULL),
	('00035', 'PEMANTAUAN KHUSUS', 9803, 3, '1', '2020-10-15 09:25:51', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00041', 'HISTORY RESUME MEDIS', 2002, 13, '1', '2020-11-18 15:50:52', 823, '0', '0', NULL, NULL, NULL, NULL),
	('00042', 'Status Neurobehavior poli Saraf', 1200, 1, '1', '2021-03-16 13:31:42', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00043', 'Status Neurootologi poli Saraf', 1200, 1, '1', '2021-03-16 13:58:28', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00021', 'FORM PENGANTAR LABORATORIUM', 100, 10, '1', '2016-05-27 11:26:04', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00029', 'Status Oftalmologis', 1200, 1, '1', '2020-05-08 14:58:42', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00033', 'Status Neurologi Umum', 1200, 1, '1', '2020-10-13 07:20:40', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00036', 'Asesment Gizi', 9804, 1, '1', '2020-12-02 10:24:04', 358, '0', '0', NULL, NULL, '09', NULL),
	('00037', 'Indikator Klinis Kulit', 1200, 1, '1', '2020-12-23 11:31:25', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00044', 'Status Gangguan tidur poli Saraf', 1200, 1, '1', '2021-03-17 09:06:00', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00045', 'Status Nyeri poli Saraf', 1200, 1, '1', '2021-03-17 09:08:46', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00046', 'Status Neuro-Oftalmologi KSM MATA', 1200, 1, '1', '2021-03-17 09:16:05', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00048', 'Asesmen Khusus Pasien Anak', 1200, 1, '1', '2021-04-23 10:39:58', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00049', 'Status Oftalmologi Pediatrik-Strabismus', 1200, 1, '1', '2021-04-23 10:44:42', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00050', 'Status Refraksi, Lensa Kontak, Dan Low Vision', 1200, 1, '1', '2021-04-23 10:45:06', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00051', 'Status Glaukoma', 1200, 1, '1', '2021-04-23 10:45:14', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00052', 'Status Rekonstruksi, Onkologi, Dan Okuplasti', 1200, 1, '1', '2021-04-23 10:45:20', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00053', 'Status Katarak Dan Bedah Refraktif', 1200, 1, '1', '2021-04-23 10:45:28', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00055', 'Asesmen Khusus Bayi Baru Lahir', 1200, 1, '1', '2021-05-24 16:29:36', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00056', 'Pengkajian Obstetrik', 1200, 1, '1', '2021-09-02 07:59:58', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00057', 'Monitoring Dan Evaluasi Gizi', 9804, 1, '1', '2021-10-05 14:35:46', 358, '0', '0', NULL, NULL, '09', NULL),
	('00059', 'RPPT & CPPT', 9804, 1, '1', '2022-01-17 14:14:30', 358, '0', '0', NULL, NULL, '05|06|08|09|16|58|83|86|153|162', NULL),
	('00060', 'PENGELOLAAN TRANSFUSI', 9804, 1, '1', '2022-01-17 14:14:47', 358, '0', '0', NULL, NULL, '31|35|174', NULL),
	('00061', 'RENCANA TINDAKAN', 9804, 1, '1', '2022-01-17 14:15:04', 358, '0', '0', NULL, NULL, '31', NULL),
	('00063', 'Formulir Kuesioner dan Informed Consent Donor', 4922, 1, '1', '2023-05-02 10:39:01', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00022', 'Pengkajian Dokter', 1802, 2, '1', '2014-08-28 13:22:05', 1449, '0', '0', NULL, NULL, NULL, NULL),
	('00025', 'RESUME PASIEN PULANG', 2002, 12, '1', '2017-11-10 11:15:37', 42, '0', '0', NULL, NULL, NULL, NULL),
	('00028', 'Pemeriksaan Khusus Jiwa', 1200, 1, '1', '2019-12-31 10:26:27', 744, '0', '0', NULL, NULL, NULL, NULL),
	('00038', 'Pemeriksaan Lepra', 1200, 2, '1', '2020-12-29 15:44:26', 1499, '0', '0', NULL, NULL, NULL, NULL),
	('00058', 'Pemeriksaan Khusus Endokrin', 1200, 1, '1', '2021-12-31 09:00:10', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00062', 'Terapi Akupunktur', 1200, 1, '1', '2022-02-15 13:51:04', 358, '0', '0', NULL, NULL, NULL, NULL),
	('00064', 'TRANSFER PASIEN', 9804, 1, '0', '2023-05-03 16:38:41', 6732, '0', '0', NULL, NULL, '31|35|174', NULL),
	('00065', 'Partograf', 9804, 1, '1', '2024-03-18 08:51:34', 1499, '0', '0', NULL, NULL, '31|115|27|116|117|118|35', NULL),
	('00066', 'ALLOANAMNESIS', 9804, 1, '1', '2024-09-17 13:27:12', 358, '0', '0', NULL, NULL, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
