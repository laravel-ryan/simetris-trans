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

-- Dumping structure for table public.hist_ubah_mst_unit
CREATE TABLE IF NOT EXISTS "hist_ubah_mst_unit" (
	"humu_id" BIGINT NOT NULL,
	"mst_unit_msu_kode_lama" VARCHAR(10) NOT NULL,
	"mst_unit_msu_kode_baru" VARCHAR(10) NOT NULL,
	"humu_tanggal" TIMESTAMP NOT NULL,
	"humu_keterangan" VARCHAR(1000) NOT NULL,
	"humu_lastupdate" TIMESTAMP NOT NULL,
	"humu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("humu_id"),
	CONSTRAINT "HIST_UBAH_MST_UNIT_R01" FOREIGN KEY ("mst_unit_msu_kode_lama") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "HIST_UBAH_MST_UNIT_R02" FOREIGN KEY ("mst_unit_msu_kode_baru") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.hist_ubah_mst_unit: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
