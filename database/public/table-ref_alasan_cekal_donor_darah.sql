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

-- Dumping structure for table public.ref_alasan_cekal_donor_darah
CREATE TABLE IF NOT EXISTS "ref_alasan_cekal_donor_darah" (
	"racdd_kode" VARCHAR(3) NOT NULL,
	"racdd_nama" VARCHAR(100) NOT NULL,
	"racdd_is_cekal_permanen" CHAR(1) NOT NULL,
	"racdd_lama_cekal" BIGINT NOT NULL,
	"racdd_isaktif" CHAR(1) NOT NULL,
	"racdd_lastupdate" TIMESTAMP NOT NULL,
	"racdd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("racdd_kode")
);

INSERT INTO ref_alasan_cekal_donor_darah (racdd_kode, racdd_nama, racdd_is_cekal_permanen, racdd_lama_cekal, racdd_isaktif, racdd_lastupdate, racdd_userupdate) 
VALUES 
('1', 'Anafilaksis', '1', 0, '1', NOW(), 1),
('2', 'CJD (Creutzfeldt-Jakob Disease)/ vCJD (Variant Creutzfeldt-Jakob Disease)', '1', 0, '1', NOW(), 1),
('3', 'Terapi insulin', '1', 0, '1', NOW(), 1),
('4', 'Penyakit keganasan', '1', 0, '1', NOW(), 1),
('5', 'Penyakit Infeksi (HIV, HBV, HCV, Sifilis, HTLV I, Babesiosis, Kala-Azar, Chronic Q Fever)', '1', 0, '1', NOW(), 1),
('6', 'Orang berisiko tinggi HIV/AIDS', '1', 0, '1', NOW(), 1),
('7', 'Pengguna narkoba', '1', 0, '1', NOW(), 1),
('8', 'Penyakit autoimun', '1', 0, '1', NOW(), 1),
('9', 'Penyakit Chagas', '1', 0, '1', NOW(), 1),
('10', 'Penyakit hati', '1', 0, '1', NOW(), 1),
('11', 'Penyakit jantung, pembuluh darah, dan kelainan darah', '1', 0, '1', NOW(), 1),
('12', 'Tendensi perdarahan abnormal', '1', 0, '1', NOW(), 1),
('13', 'Polisitemia Vera', '1', 0, '1', NOW(), 1),
('14', 'Xenotransplantasi', '1', 0, '1', NOW(), 1),
('15', 'Partner seksual penderita Hepatitis B', '1', 0, '1', NOW(), 1),
('16', 'Epilepsi (setelah berhenti pengobatan tanpa serangan)', '0', 1095, '1', NOW(), 1),
('17', 'Riwayat malaria', '0', 1095, '1', NOW(), 1),
('18', 'Q Fever', '0', 730, '1', NOW(), 1),
('19', 'Demam reumatik', '0', 730, '1', NOW(), 1),
('20', 'Brucellosis', '0', 730, '1', NOW(), 1),
('21', 'Osteomieltis', '0', 730, '1', NOW(), 1),
('22', 'TBC', '0', 730, '1', NOW(), 1),
('23', 'Menyusui', '0', 730, '1', NOW(), 1),
('24', 'Transfusi darah', '0', 365, '1', NOW(), 1),
('25', 'Transplantasi organ, jaringan/sumsum tulang, cangkok tulang/kulit', '0', 365, '1', NOW(), 1),
('26', 'Mukosa terpercik darah manusia, jaringan atau sel yang ditransplantasikan', '0', 365, '1', NOW(), 1),
('27', 'Memiliki tato/tindik badan/akupuntur (bekam/fashdu)/tertusuk jarum medis/kecelakaan inokulasi', '0', 365, '1', NOW(), 823),
('28', 'Tinggal di daerah endemik malaria', '0', 365, '1', NOW(), 1),
('29', 'Kontak erat dengan penderita Hepatitis B', '0', 365, '1', NOW(), 1),
('30', 'Ditahan dipenjara >= 72 jam', '0', 365, '1', NOW(), 1),
('31', 'Bedah (operasi besar)', '0', 365, '1', NOW(), 1),
('32', 'Bedah (operasi kecil)', '0', 180, '1', NOW(), 1),
('33', 'Endoskopi dengan biopsi', '0', 180, '1', NOW(), 1),
('34', 'Hamil hingga pasca melahirkan atau abortus', '0', 180, '1', NOW(), 1),
('35', 'Infeksi toxoplasmosis', '0', 180, '1', NOW(), 1),
('36', 'Tinggal bersama penderita Hepatitis', '0', 180, '1', NOW(), 1),
('37', 'Riwayat West Nile Virus (WNV)', '0', 240, '1', NOW(), 1),
('38', 'Vaksinasi Smallpox (cacar)', '0', 56, '1', NOW(), 1),
('39', 'Tinggal di area berisiko WNV', '0', 28, '1', NOW(), 1),
('40', 'Vaksinasi berbasis bakteri atau virus yang dilemahkan', '0', 28, '1', NOW(), 1),
('41', 'Demam > 380 C, flu like illness (setelah gejala menghilang)', '0', 14, '1', NOW(), 1),
('42', 'Berat badan kurang', '0', 7, '1', NOW(), 1),
('43', 'HB tidak memenuhi syarat', '0', 7, '1', NOW(), 1),
('44', 'Sakit kepala dan demam', '0', 7, '1', NOW(), 1),
('45', 'Minum antibiotik atau obat lain untuk infeksi', '0', 7, '1', NOW(), 1),
('46', 'Cabut gigi', '0', 7, '1', NOW(), 1),
('47', 'Tekanan darah tidak memenuhi syarat', '0', 3, '1', NOW(), 1),
('48', 'Minum aspirin atau obat yang mengandung asam asetil salisilat atau obat lain', '0', 2, '1', NOW(), 1),
('49', 'Beda golongan darah antara pendonor dengan pasien (Donor Langsung)', '0', 1, '1', NOW(), 1),
('50', 'Kurang tidur/istirahat', '0', 1, '1', NOW(), 1),
('51', 'Lainnya', '0', 0, '1', NOW(), 1);


-- Dumping data for table public.ref_alasan_cekal_donor_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
