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

-- Dumping structure for table public.trans_reaksi_transfusi
CREATE TABLE IF NOT EXISTS "trans_reaksi_transfusi" (
	"trt_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"trt_noreg" VARCHAR(21) NOT NULL,
	"trt_mr" VARCHAR(15) NOT NULL,
	"trt_tgl_transfusi" TIMESTAMP NOT NULL,
	"trt_reaksi" VARCHAR(1000) NOT NULL,
	"trt_lastupdate" TIMESTAMP NOT NULL,
	"trt_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("trt_id")
);
CREATE INDEX IF NOT EXISTS "TRT_TKPAS_ID" ON "trans_reaksi_transfusi" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX "TRT_MR" ON "trans_reaksi_transfusi" ("trt_mr");
CREATE INDEX "TRT_NOREG" ON "trans_reaksi_transfusi" ("trt_noreg");

-- Dumping data for table public.trans_reaksi_transfusi: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
