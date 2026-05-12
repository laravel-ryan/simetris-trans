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

-- Dumping structure for table public.ref_penangguhan_donor
CREATE TABLE IF NOT EXISTS "ref_penangguhan_donor" (
	"rpd_kode" VARCHAR(3) NOT NULL,
	"rpd_nama" VARCHAR(1000) NOT NULL,
	"rpd_is_permanen" CHAR(1) NOT NULL,
	"rpd_durasi_penangguhan" BIGINT NULL DEFAULT NULL,
	"rpd_jenis_waktu" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"rpd_isaktif" CHAR(1) NOT NULL,
	"rpd_lastupdate" TIMESTAMP NOT NULL,
	"rpd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rpd_kode")
);

-- Dumping data for table public.ref_penangguhan_donor: 51 rows
INSERT INTO "ref_penangguhan_donor" ("rpd_kode", "rpd_nama", "rpd_is_permanen", "rpd_durasi_penangguhan", "rpd_jenis_waktu", "rpd_isaktif", "rpd_lastupdate", "rpd_userupdate") VALUES
	('001', 'Alergi dengan riwayat anafilaksis', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('002', 'CJD (Creutzfeldt-Jakob Disease)', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('003', 'Diabetes dengan terapi insulin', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('004', 'Penyakit keganasan', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('005', 'Kondisi infeksius (HIV, HBV, HCV, Sifilis, HTLV I, Babesiosis, Kala-Azar, Chronic Q Fever)', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('006', 'Orang berisiko tinggi HIV/AIDS', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('007', 'Pengguna narkoba', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('008', 'Penyakit autoimun', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('009', 'Penyakit Chagas', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('010', 'Penyakit hati', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('011', 'Penyakit jantung, pembuluh darah, dan kelainan darah', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('012', 'Tendensi perdarahan abnormal', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('013', 'Polycythaemia Vera', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('014', 'Xenotransplantation', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('015', 'Partner seksual penderita Hepatitis B', '1', NULL, NULL, '1', '2024-02-19 13:37:51', 42),
	('016', 'Epilepsi (setelah berhenti pengobatan tanpa serangan)', '0', 3, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('017', 'Riwayat malaria', '0', 3, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('018', 'Q Fever', '0', 2, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('019', 'Demam reumatik', '0', 2, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('020', 'Brucellosis', '0', 2, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('021', 'Osteomieltis', '0', 2, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('022', 'TBC', '0', 2, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('023', 'Menyusui', '0', 2, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('024', 'Transfusi darah', '0', 1, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('025', 'Transplantasi organ, jaringan/sumsum tulang, cangkok tulang/kulit', '0', 1, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('026', 'Mukosa terpercik darah manusia, jaringan atau sel yang ditransplantasikan', '0', 1, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('027', 'Memiliki tato/ tindik badan/ akupuntur (termasuk bekam)/ tertusuk jarum medis/ kecelakaan inokulasi', '0', 1, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('028', 'Tinggal di daerah endemik malaria', '0', 1, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('029', 'Kontak erat dengan penderita Hepatitis B', '0', 1, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('030', 'Ditahan dipenjara = 72 jam', '0', 1, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('031', 'Bedah (operasi besar)', '0', 1, 'tahun', '1', '2024-02-19 13:37:51', 42),
	('032', 'Bedah (operasi kecil)', '0', 6, 'bulan', '1', '2024-02-19 13:37:51', 42),
	('033', 'Endoskopi dengan biopsi', '0', 6, 'bulan', '1', '2024-02-19 13:37:51', 42),
	('034', 'Hamil hingga pasca melahirkan atau abortus', '0', 6, 'bulan', '1', '2024-02-19 13:37:51', 42),
	('035', 'Infeksi toxoplasmosis', '0', 6, 'bulan', '1', '2024-02-19 13:37:51', 42),
	('036', 'Tinggal bersama penderita Hepatitis', '0', 6, 'bulan', '1', '2024-02-19 13:37:51', 42),
	('037', 'Riwayat West Nile Virus (WNV)', '0', 4, 'bulan', '1', '2024-02-19 13:37:51', 42),
	('038', 'Vaksinasi Smallpox (cacar)', '0', 56, 'hari', '1', '2024-02-19 13:37:51', 42),
	('039', 'Tinggal di area berisiko WNV', '0', 28, 'hari', '1', '2024-02-19 13:37:51', 42),
	('040', 'Vaksinasi berbasis bakteri atau virus yang dilemahkan', '0', 28, 'hari', '1', '2024-02-19 13:37:51', 42),
	('041', 'Demam > 380 C, flu like illness (setelah gejala menghilang)', '0', 14, 'hari', '1', '2024-02-19 13:37:51', 42),
	('042', 'Berat badan kurang', '0', 7, 'hari', '1', '2024-02-19 13:37:51', 42),
	('043', 'HB tidak memenuhi syarat', '0', 7, 'hari', '1', '2024-02-19 13:37:51', 42),
	('044', 'Sakit kepala dan demam', '0', 7, 'hari', '1', '2024-02-19 13:37:51', 42),
	('045', 'Minum antibiotik atau obat lain untuk infeksi', '0', 7, 'hari', '1', '2024-02-19 13:37:51', 42),
	('046', 'Cabut gigi', '0', 7, 'hari', '1', '2024-02-19 13:37:51', 42),
	('047', 'Tekanan darah tidak memenuhi syarat', '0', 3, 'hari', '1', '2024-02-19 13:37:51', 42),
	('048', 'Minum aspirin atau obat yang mengandung asam asetil salisilat atau obat lain', '0', 2, 'hari', '1', '2024-02-19 13:37:51', 42),
	('049', 'Beda golongan darah', '0', 1, 'hari', '1', '2024-02-19 13:37:51', 42),
	('050', 'Kurang tidur/istirahat', '0', 1, 'hari', '1', '2024-02-19 13:37:51', 42),
	('999', 'Lainnya', '0', NULL, NULL, '1', '2024-02-19 13:37:51', 42);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
