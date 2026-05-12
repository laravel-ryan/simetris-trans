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

-- Dumping structure for table public.trans_ambil_wo_labu_darah
CREATE TABLE IF NOT EXISTS "trans_ambil_wo_labu_darah" (
	"tawld_id" CHAR(32) NOT NULL,
	"trans_labu_darah_tlabudrh_id" BIGINT NOT NULL,
	"tawld_jml_rencana_ambil" BIGINT NULL DEFAULT NULL,
	"tawld_tgl_rencana_ambil" TIMESTAMP NOT NULL,
	"tawld_tgl_realisasi_ambil" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_ambil" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_serah" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tawld_insertdate" TIMESTAMP NOT NULL,
	"tawld_userinsert" BIGINT NOT NULL,
	"tawld_lastupdate" TIMESTAMP NOT NULL,
	"tawld_userupdate" BIGINT NOT NULL,
	"tawld_jml_serah" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tawld_id"),
	CONSTRAINT "TRANS_AMBIL_WO_LABU_DARAH_R01" FOREIGN KEY ("trans_labu_darah_tlabudrh_id") REFERENCES "trans_labu_darah" ("tlabudrh_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.trans_ambil_wo_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
