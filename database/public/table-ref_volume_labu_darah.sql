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

-- Dumping structure for table public.ref_volume_labu_darah
CREATE TABLE IF NOT EXISTS "ref_volume_labu_darah" (
	"rvlb_kode" VARCHAR(2) NOT NULL,
	"rvlb_nama" VARCHAR(100) NOT NULL,
	"rvlb_volume" BIGINT NOT NULL,
	"rvlb_isaktif" CHAR(1) NOT NULL,
	"rvlb_is_default" CHAR(1) NOT NULL,
	"rvlb_lastupdate" TIMESTAMP NOT NULL,
	"rvlb_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rvlb_kode")
);

-- Dumping data for table public.ref_volume_labu_darah: -1 rows
INSERT INTO "ref_volume_labu_darah" ("rvlb_kode", "rvlb_nama", "rvlb_volume", "rvlb_isaktif", "rvlb_is_default", "rvlb_lastupdate", "rvlb_userupdate") VALUES
	('01', '350 ml', 350, '1', '1', '2016-10-20 09:33:56', 42),
	('02', '450 ml', 450, '1', '0', '2024-02-20 13:14:08', 6742);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
