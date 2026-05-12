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

-- Dumping structure for table public.ref_lokasi_proses_uptd
CREATE TABLE IF NOT EXISTS "ref_lokasi_proses_uptd" (
	"rlpu_kode" VARCHAR(2) NOT NULL,
	"rlpu_nama" VARCHAR(100) NOT NULL,
	"rlpu_isaktif" CHAR(1) NOT NULL,
	"rlpu_lastupdate" TIMESTAMP NOT NULL,
	"rlpu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rlpu_kode")
);

-- Dumping data for table public.ref_lokasi_proses_uptd: -1 rows
INSERT INTO "ref_lokasi_proses_uptd" ("rlpu_kode", "rlpu_nama", "rlpu_isaktif", "rlpu_lastupdate", "rlpu_userupdate") VALUES
	('01', 'REGISTRASI', '1', '2021-03-10 16:02:39', 42),
	('02', 'PEMERIKSAAN HB', '1', '2021-03-10 16:02:39', 42),
	('03', 'PEMERIKSAAN DOKTER', '1', '2021-03-10 16:02:39', 42),
	('04', 'AFTAP', '1', '2021-03-10 16:02:39', 42),
	('05', 'IMLTD', '1', '2021-03-10 16:02:39', 42),
	('06', 'PENGOLAHAN', '1', '2021-03-10 16:02:39', 42),
	('07', 'KARANTINA', '1', '2021-03-10 16:02:39', 42),
	('08', 'PENYIMPANAN', '1', '2021-03-10 16:02:39', 42),
	('09', 'CROSSMATCH', '1', '2021-03-10 16:02:39', 42),
	('10', 'DISTRIBUSI', '1', '2021-03-10 16:02:39', 42),
	('11', 'PELAYANAN', '1', '2021-03-10 16:02:39', 42),
	('12', 'PRODUK RELEASE', '1', '2021-06-23 15:35:06', 42);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
