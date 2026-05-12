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

-- Dumping structure for table public.ref_uji_golongan_darah_uptd
CREATE TABLE IF NOT EXISTS "ref_uji_golongan_darah_uptd" (
	"rugdu_kode" VARCHAR(2) NOT NULL,
	"rugdu_nama" VARCHAR(100) NOT NULL,
	"rugdu_uji_sample_1" VARCHAR(100) NOT NULL,
	"rugdu_uji_sample_2" VARCHAR(100) NOT NULL,
	"ref_kat_uji_sampl_rkusu_kode" VARCHAR(2) NOT NULL,
	"rugdu_urutan" BIGINT NOT NULL,
	"rugdu_isaktif" CHAR(1) NOT NULL,
	"rugdu_lastupdate" TIMESTAMP NOT NULL,
	"rugdu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rugdu_kode"),
	CONSTRAINT "REF_UJI_GOLONGAN_DARAH_UPTDR01" FOREIGN KEY ("ref_kat_uji_sampl_rkusu_kode") REFERENCES "ref_kategori_uji_sample_uptd" ("rkusu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.ref_uji_golongan_darah_uptd: -1 rows
INSERT INTO "ref_uji_golongan_darah_uptd" ("rugdu_kode", "rugdu_nama", "rugdu_uji_sample_1", "rugdu_uji_sample_2", "ref_kat_uji_sampl_rkusu_kode", "rugdu_urutan", "rugdu_isaktif", "rugdu_lastupdate", "rugdu_userupdate") VALUES
	('01', 'Sel grouping1', '1 Tetes sel 5%', '1 Tetes anti-A', '01', 1, '1', '2016-12-19 00:00:00', 42),
	('02', 'Sel grouping2', '1 Tetes sel 5%', '1 Tetes anti-B', '01', 2, '1', '2016-12-19 00:00:00', 42),
	('03', 'Serum grouping1', '2 Tetes serum', '1 Tetes sel A 5%', '02', 1, '1', '2016-12-19 00:00:00', 42),
	('04', 'Serum grouping2', '2 Tetes serum', '1 Tetes sel B 5%', '02', 2, '1', '2016-12-19 00:00:00', 42),
	('05', 'Serum grouping3', '2 Tetes serum', '1 Tetes sel O 5%', '02', 3, '1', '2016-12-19 00:00:00', 42),
	('06', 'Auto control uji golongan darah', '2 Tetes serum', '1 Tetes sel 5%', '03', 1, '1', '2016-12-19 00:00:00', 42),
	('07', 'Rhesus factor1', '1 Tetes sel 5%', '1 Tetes anti-D', '04', 1, '1', '2016-12-19 00:00:00', 42),
	('08', 'Rhesus factor2', '1 Tetes sel 5%', '1 Tetes B.Alb 6%', '04', 2, '1', '2016-12-19 00:00:00', 42),
	('09', 'Mayor1', 'DN 50 ul sel 1%', 'OS 25 ul serum', '05', 1, '1', '2016-12-19 00:00:00', 42),
	('10', 'Minor1', 'OS 50 ul sel 1%', 'DN 25 ul serum', '06', 1, '1', '2016-12-19 00:00:00', 42),
	('11', 'Auto control uji serasi', '50 ul sel 1% OS', '25 ul serum OS', '07', 1, '1', '2016-12-19 00:00:00', 42);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
