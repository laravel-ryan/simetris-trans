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

-- Dumping structure for table public.ref_reaksi_transfusi_darah
CREATE TABLE IF NOT EXISTS "ref_reaksi_transfusi_darah" (
	"rrtd_kode" VARCHAR(3) NOT NULL,
	"rrtd_nama" VARCHAR(100) NOT NULL,
	"rrtd_isaktif" CHAR(1) NOT NULL,
	"rrtd_lastupdate" TIMESTAMP NOT NULL,
	"rrtd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rrtd_kode")
);

-- Dumping data for table public.ref_reaksi_transfusi_darah: -1 rows
INSERT INTO "ref_reaksi_transfusi_darah" ("rrtd_kode", "rrtd_nama", "rrtd_isaktif", "rrtd_lastupdate", "rrtd_userupdate") VALUES
	('1', 'Alergi', '1', '2017-04-27 14:54:49', 358),
	('10', 'Gatal - Gatal, Bentol', '1', '2017-04-27 14:54:49', 358),
	('11', 'Gatal, Sesak Napas', '1', '2017-04-27 14:54:49', 358),
	('12', 'Kaku Anggota Tubuh', '1', '2017-04-27 14:54:49', 358),
	('13', 'Menggigil', '1', '2017-04-27 14:54:49', 358),
	('14', 'Menggigil, Demam', '1', '2017-04-27 14:54:49', 358),
	('15', 'Muntah - Muntah', '1', '2017-04-27 14:54:49', 358),
	('16', 'Nyeri Anggota Tubuh', '1', '2017-04-27 14:54:49', 358),
	('17', 'Pusing', '1', '2017-04-27 14:54:49', 358),
	('18', 'Pusing, Menggigil', '1', '2017-04-27 14:54:49', 358),
	('19', 'Ruam Merah', '1', '2017-04-27 14:54:49', 358),
	('2', 'Apnea, Bradikardi', '1', '2017-04-27 14:54:49', 358),
	('20', 'Sesak Napas / Takipnea', '1', '2017-04-27 14:54:49', 358),
	('21', 'Suspek TRALI', '1', '2017-04-27 14:54:49', 358),
	('22', 'Udema', '1', '2017-04-27 14:54:49', 358),
	('23', 'Urtikaria', '1', '2017-04-27 14:54:49', 358),
	('24', 'Takikardia', '1', '2017-11-21 14:21:16', 358),
	('3', 'Apnea/Henti Napas', '1', '2017-04-27 14:54:49', 358),
	('4', 'Bentol - Bentol', '1', '2017-04-27 14:54:49', 358),
	('5', 'Bradikardi', '1', '2017-04-27 14:54:49', 358),
	('6', 'Demam', '1', '2017-04-27 14:54:49', 358),
	('7', 'Demam, Gatal - Gatal', '1', '2017-04-27 14:54:49', 358),
	('8', 'Desaturasi', '1', '2017-04-27 14:54:49', 358),
	('9', 'Gatal - Gatal', '1', '2017-04-27 14:54:49', 358);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
