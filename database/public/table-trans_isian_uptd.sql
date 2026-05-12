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

-- Dumping structure for table public.trans_isian_uptd
CREATE TABLE IF NOT EXISTS "trans_isian_uptd" (
	"tiu_id" BIGINT NOT NULL,
	"trans_med_checkup_tmcp_id" BIGINT NOT NULL,
	"mst_kuis_uptd_mku_kode" VARCHAR(3) NOT NULL,
	"tiu_jawaban" CHAR(1) NOT NULL,
	"tiu_insertdate" TIMESTAMP NOT NULL,
	"tiu_userinsert" BIGINT NOT NULL,
	"tiu_lastupdate" TIMESTAMP NOT NULL,
	"tiu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("tiu_id"),
	CONSTRAINT "TRANS_ISIAN_UPTD_R02" FOREIGN KEY ("mst_kuis_uptd_mku_kode") REFERENCES "mst_kuisioner_uptd" ("mku_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TIU_MKU_KODE" ON "trans_isian_uptd" ("mst_kuis_uptd_mku_kode");
CREATE INDEX "TIU_TMCP_ID" ON "trans_isian_uptd" ("trans_med_checkup_tmcp_id");

-- Dumping data for table public.trans_isian_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
