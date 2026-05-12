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

-- Dumping structure for table public.trans_hist_ubah_labu_darah
CREATE TABLE IF NOT EXISTS "trans_hist_ubah_labu_darah" (
	"thuld_id" BIGINT NOT NULL,
	"thuld_nama_tabel" VARCHAR(100) NOT NULL,
	"thuld_id_data" BIGINT NOT NULL,
	"thuld_field" VARCHAR(100) NOT NULL,
	"thuld_old_value" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"thuld_new_value" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"thuld_lastupdate" TIMESTAMP NOT NULL,
	"thuld_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("thuld_id")
);

-- Dumping data for table public.trans_hist_ubah_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
