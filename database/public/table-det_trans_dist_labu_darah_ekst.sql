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

-- Dumping structure for table public.det_trans_dist_labu_darah_ekst
CREATE TABLE IF NOT EXISTS "det_trans_dist_labu_darah_ekst" (
	"dtdlde_id" CHAR(32) NOT NULL,
	"tr_dist_labu_drh_ekst_tdlde_id" CHAR(32) NOT NULL,
	"tr_pnrm_labu_darah_tpld_id" BIGINT NOT NULL,
	"tr_krm_labu_drh_ekst_tklde_id" CHAR(32) NULL DEFAULT NULL::bpchar,
	"dtdlde_kode_labu" VARCHAR(30) NOT NULL,
	"dtdlde_kode_fisik" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"dtdlde_is_batal" CHAR(1) NOT NULL,
	"dtdlde_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"dtdlde_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtdlde_userbatal" BIGINT NULL DEFAULT NULL,
	"dtdlde_insertdate" TIMESTAMP NOT NULL,
	"dtdlde_userinsert" BIGINT NOT NULL,
	"dtdlde_lastupdate" TIMESTAMP NOT NULL,
	"dtdlde_userupdate" BIGINT NOT NULL,
	"dtdlde_is_verif" CHAR(1) NOT NULL,
	"dtdlde_tgl_verif" TIMESTAMP NULL DEFAULT NULL,
	"dtdlde_user_verif" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("dtdlde_id"),
	CONSTRAINT "DET_TRANS_DIST_LABU_DARAH__R01" FOREIGN KEY ("tr_dist_labu_drh_ekst_tdlde_id") REFERENCES "trans_dist_labu_darah_ekst" ("tdlde_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TRANS_DIST_LABU_DARAH__R03" FOREIGN KEY ("tr_krm_labu_drh_ekst_tklde_id") REFERENCES "trans_kirim_labu_darah_ekst" ("tklde_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.det_trans_dist_labu_darah_ekst: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
