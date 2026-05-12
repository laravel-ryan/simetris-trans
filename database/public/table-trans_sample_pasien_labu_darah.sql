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

-- Dumping structure for table public.trans_sample_pasien_labu_darah
CREATE TABLE IF NOT EXISTS "trans_sample_pasien_labu_darah" (
	"tspld_id" BIGINT NOT NULL,
	"trans_labu_drh_tlabudrh_id" BIGINT NOT NULL,
	"tspld_no_sample" VARCHAR(20) NOT NULL,
	"tspld_isbatal" CHAR(1) NOT NULL,
	"tspld_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tspld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tspld_userbatal" BIGINT NULL DEFAULT NULL,
	"tspld_insertdate" TIMESTAMP NOT NULL,
	"tspld_userinsert" BIGINT NOT NULL,
	"tspld_lastupdate" TIMESTAMP NOT NULL,
	"tspld_userupdate" BIGINT NOT NULL,
	"tspld_tgl_ambil" TIMESTAMP NULL DEFAULT NULL,
	"tspld_status_verif" CHAR(1) NOT NULL,
	PRIMARY KEY ("tspld_id"),
	CONSTRAINT "TRANS_SAMPLE_PASIEN_LABU_D_R01" FOREIGN KEY ("trans_labu_drh_tlabudrh_id") REFERENCES "trans_labu_darah" ("tlabudrh_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TSPLD_NO_SAMPLE" ON "trans_sample_pasien_labu_darah" ("tspld_no_sample");
CREATE INDEX "TSPLD_TLABUDRH_ID" ON "trans_sample_pasien_labu_darah" ("trans_labu_drh_tlabudrh_id");

-- Dumping data for table public.trans_sample_pasien_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
