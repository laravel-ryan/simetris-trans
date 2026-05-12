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

-- Dumping structure for table public.mst_smf
CREATE TABLE IF NOT EXISTS "mst_smf" (
	"msmf_kode" VARCHAR(5) NOT NULL,
	"msmf_nama" VARCHAR(60) NOT NULL,
	"msmf_deskripsi" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"msmf_isaktif" CHAR(1) NOT NULL,
	"msmf_lastupdate" TIMESTAMP NOT NULL,
	"msmf_userupdate" BIGINT NOT NULL,
	"msmf_nama_lain" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mst_unit_msu_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_smf_msmf_kode_lain" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"msmf_kode_ahs" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"msmf_label" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"msmf_no_kontak" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"msmf_is_allow_emr_instr_cppt" CHAR(1) NOT NULL,
	"msmf_id_telegram" BIGINT NULL DEFAULT NULL,
	"msmf_parent" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"msmf_status_remun" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("msmf_kode"),
	CONSTRAINT "MST_SMF_R01" FOREIGN KEY ("mst_unit_msu_kode") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.mst_smf: -1 rows
INSERT INTO "mst_smf" ("msmf_kode", "msmf_nama", "msmf_deskripsi", "msmf_isaktif", "msmf_lastupdate", "msmf_userupdate", "msmf_nama_lain", "mst_unit_msu_kode", "mst_smf_msmf_kode_lain", "msmf_kode_ahs", "msmf_label", "msmf_no_kontak", "msmf_is_allow_emr_instr_cppt", "msmf_id_telegram", "msmf_parent", "msmf_status_remun") VALUES
	('1', 'KSM Kes Anak', 'Kesehatan Anak', '1', '2013-11-01 15:33:11', 42, '0001', '0335', '24|13|22|4|3|20|9', '1', 'ANAK', '081224324515', '0', 1239126200, NULL, NULL),
	('10', 'KSM Patologi Anatomi', 'Patologi Anatomi', '1', '2013-11-01 15:33:11', 42, 'NULL', '0351', '24|9', '10', 'PA', '082127388303', '0', NULL, NULL, NULL),
	('11', 'KSM Patologi Klinik & Kedokteran Laboraturium', 'Patologi Klinik & Kedokteran Laboraturium', '1', '2013-11-01 15:33:11', 42, 'NULL', '0350', '24|9', '11', 'PK', NULL, '0', NULL, NULL, NULL),
	('12', 'KSM Anestesiologi & Reanimasi', 'Anestesiologi & Reanimasi', '1', '2013-11-01 15:33:11', 42, 'NULL', '0347', '24|4|3|13|9|22', '12', 'ANESTESI', NULL, '0', NULL, NULL, NULL),
	('13', 'KSM Jantung', 'Jantung', '1', '2013-11-01 15:33:11', 42, '0011', '0339', '2|24|14|20|9', '13', 'JANTUNG', '082137121705', '0', NULL, NULL, NULL),
	('14', 'KSM Pulmonologi (Paru)', 'Pulmonologi (Paru)', '1', '2013-11-01 15:33:11', 42, '0010', '0338', '2|24|13|9', '14', 'PARU', NULL, '0', NULL, '2', NULL),
	('15', 'KSM Kedokteran Forensik', 'Kedokteran Forensik', '1', '2013-11-01 15:33:11', 42, 'NULL', '0352', '24|9', '15', 'FORENSIK', NULL, '0', NULL, NULL, NULL),
	('16', 'KSM Penyakit Gigi & Mulut', 'Gigi & Mulut', '1', '2013-11-01 15:33:11', 42, 'NULL', '0348', '24|9', '16', 'GILUT', NULL, '0', NULL, NULL, NULL),
	('17', 'KSM Bedah Mulut', 'Bedah Mulut', '1', '2013-11-01 15:33:11', 42, '0006', '0333', '24|9', '17', 'BDH MULUT', NULL, '0', NULL, NULL, NULL),
	('18', 'KSM Penyakit Mata', 'Mata', '1', '2013-11-01 15:33:11', 42, '0008', '0345', '24|9', '18', 'MATA', '081228701588', '0', 6598669354, NULL, NULL),
	('19', 'KSM Penyakit THT', 'THT', '1', '2013-11-01 15:33:11', 42, '0009', '0344', '24|9', '19', 'THT', NULL, '0', NULL, NULL, NULL),
	('2', 'KSM Penyakit Dalam', 'Penyakit Dalam', '1', '2013-11-01 15:33:11', 42, '0003', '0337', '13|24|14|4|7|12|20|9', '2', 'UPD', '081357556675', '0', NULL, NULL, NULL),
	('20', 'KSM Rehabilitasi Medik', 'Rehabilitasi Medik', '1', '2013-11-01 15:33:11', 42, 'NULL', '0346', '24|9', '20', 'REHAB', NULL, '1', NULL, NULL, NULL),
	('21', 'KSM Geriatri', 'Geriatri', '1', '2013-11-01 15:33:11', 42, '0000', '0342', '2|24|13|20|9', NULL, 'GERIATRI', NULL, '0', NULL, '2', NULL),
	('22', 'KSM Saraf', 'Saraf', '1', '2013-11-01 15:33:11', 42, '0014', '0341', '24|13|20|9', '21', 'SARAF', NULL, '0', NULL, NULL, NULL),
	('23', 'KSM Penyakit Kulit & Kelamin', 'Kulit & Kelamin', '1', '2013-11-01 15:33:11', 42, '0013', '0343', '24|9', '22', 'DV', '082220664486', '0', 6741693752, NULL, NULL),
	('24', 'KSM Dokter Umum', 'Dokter Umum', '1', '2013-11-01 15:33:11', 42, '0000', '0353', '27|24|9', NULL, 'DU', NULL, '0', NULL, NULL, NULL),
	('25', 'KSM Radio Terapi Rawat Jalan', 'Radioterapi', '0', '2013-11-01 15:33:11', 42, '0023', '0349', NULL, NULL, NULL, NULL, '0', NULL, NULL, NULL),
	('26', 'KSM Kanker Terpadu (Tulip)', 'Kanker Terpadu (Tulip)', '0', '2013-11-01 15:33:11', 42, '0007', '0337', NULL, NULL, NULL, NULL, '0', NULL, NULL, NULL),
	('27', 'KSM Triage Umum', 'Triage Umum', '0', '2013-11-01 15:33:11', 42, '0000', '0353', NULL, NULL, NULL, NULL, '0', NULL, NULL, NULL),
	('28', 'Instalasi Kesehatan Reproduksi', 'Instalasi Kesehatan Reproduksi', '0', '2013-11-01 15:33:11', 42, '0005', '0336', NULL, NULL, NULL, NULL, '0', NULL, NULL, NULL),
	('29', 'KSM Kedokteran Keluarga Layanan Primer', 'Kedokteran Keluarga Layanan Primer', '1', '2023-06-13 16:27:52', 1499, NULL, '0354', NULL, NULL, 'KKLP', NULL, '0', NULL, NULL, NULL),
	('3', 'KSM Kebidanan & Peny. Kandungan', 'Kebidanan & Penyakit Kandungan', '1', '2013-11-01 15:33:11', 42, '0004|0005', '0336', '24|12|14|9', '3', 'OBSGYN', NULL, '0', NULL, NULL, NULL),
	('4', 'KSM Bedah', 'Bedah', '1', '2013-11-01 15:33:11', 42, '0006', '0330', '24|5|6|7|2|13|20|9', '4', 'BEDAH', '081314444383', '0', 6896873776, NULL, NULL),
	('5', 'KSM Bedah Syaraf', 'Bedah Saraf', '1', '2013-11-01 15:33:11', 42, '0006', '0331', '24|4|6|7|20|9', '5', 'BDH SARAF', NULL, '0', NULL, '4', NULL),
	('6', 'KSM Bedah Orthopedi', 'Bedah Orthopedi', '1', '2013-11-01 15:33:11', 42, '0006', '0332', '24|4|5|7|20|9', '6', 'BDH ORT', '08112937950', '0', 843754567, '4', NULL),
	('7', 'KSM Urologi', 'Urologi', '1', '2013-11-01 15:33:11', 42, '0006', '0334', '24|4|5|6|9', '7', 'UROLOGI', '08112581816', '0', 6704112140, '4', NULL),
	('8', 'KSM Kesehatan Jiwa', 'Kesehatan Jiwa', '1', '2013-11-01 15:33:11', 42, '0015', '0340', '24|9', '8', 'JIWA', NULL, '0', NULL, NULL, NULL),
	('9', 'KSM Radiologi', 'Radiologi', '1', '2013-11-01 15:33:11', 42, '0023', '0349', '24|3|9', '9', 'RADIOLOGI', NULL, '0', NULL, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
