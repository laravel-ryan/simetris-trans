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

-- Dumping structure for table public.det_trans_labu_darah
CREATE TABLE IF NOT EXISTS "det_trans_labu_darah" (
	"dtlabudrh_id" BIGINT NOT NULL,
	"dtlabudrh_no_kantong" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"dtlabudrh_is_retur" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtlabudrh_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"dtlabudrh_userupdate" BIGINT NULL DEFAULT NULL,
	"trans_labu_darah_tlabudrh_id" BIGINT NULL DEFAULT NULL,
	"tr_dist_labu_drh_tdld_id" BIGINT NULL DEFAULT NULL,
	"dtlabudrh_tgl_retur" TIMESTAMP NULL DEFAULT NULL,
	"dtlabudrh_kode_labu" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"trans_ply_pasien_tppas_id" BIGINT NULL DEFAULT NULL,
	"dtlabudrh_is_batal" CHAR(1) NOT NULL,
	"dtlabudrh_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtlabudrh_userbatal" BIGINT NULL DEFAULT NULL,
	"dtlabudrh_tgl_pakai" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("dtlabudrh_id"),
	CONSTRAINT "DET_TRANS_LABU_DARAH_R01" FOREIGN KEY ("trans_labu_darah_tlabudrh_id") REFERENCES "trans_labu_darah" ("tlabudrh_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TRANS_LABU_DARAH_R02" FOREIGN KEY ("tr_dist_labu_drh_tdld_id") REFERENCES "trans_distribusi_labu_darah" ("tdld_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TRANS_LABU_DARAH_R03" FOREIGN KEY ("trans_ply_pasien_tppas_id") REFERENCES "trans_pelayanan_pasien" ("tppas_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "DTLABDRH_TLABUDRH_ID" ON "det_trans_labu_darah" ("trans_labu_darah_tlabudrh_id");
CREATE INDEX "DTLABUDRH_TDLD_ID" ON "det_trans_labu_darah" ("tr_dist_labu_drh_tdld_id");
CREATE INDEX "DTLABUDRH_TPPAS_ID" ON "det_trans_labu_darah" ("trans_ply_pasien_tppas_id");

-- Dumping data for table public.det_trans_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
