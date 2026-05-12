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

-- Dumping structure for table public.trans_mr_pj_dokter_ply
CREATE TABLE IF NOT EXISTS "trans_mr_pj_dokter_ply" (
	"tmrpjply_id" BIGINT NOT NULL,
	"mst_peg_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_jns_pj_dkt_rjpjd_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tmrpjply_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tmrpjply_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_peg_res_mpres_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tmrpjply_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"trans_kunj_tkpas_id" BIGINT NULL DEFAULT NULL,
	"tmrpjply_noreg" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"tmrpjply_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tmrpjply_is_input_irm" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrpjply_dokter_sk" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmrpjply_tgl_mulai" TIMESTAMP NULL DEFAULT NULL,
	"tmrpjply_tgl_selesai" TIMESTAMP NULL DEFAULT NULL,
	"tmrpjply_is_pengganti" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmrpjply_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tmrpjply_userinsert" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tmrpjply_id"),
	UNIQUE ("tmrpjply_noreg"),
	UNIQUE ("trans_kunj_tkpas_id")
);
CREATE INDEX IF NOT EXISTS "TMRPJPLY_MPG_KODE" ON "trans_mr_pj_dokter_ply" ("mst_peg_mpg_kode");
CREATE INDEX "TMRPJPLY_MPRES_KODE" ON "trans_mr_pj_dokter_ply" ("mst_peg_res_mpres_kode");
CREATE INDEX "TMRPJPLY_NOMR" ON "trans_mr_pj_dokter_ply" ("tmrpjply_nomr");
CREATE INDEX "TMRPJPLY_RJPJD_KODE" ON "trans_mr_pj_dokter_ply" ("ref_jns_pj_dkt_rjpjd_kode");

-- Dumping data for table public.trans_mr_pj_dokter_ply: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
