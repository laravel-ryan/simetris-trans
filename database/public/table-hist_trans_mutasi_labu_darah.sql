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

-- Dumping structure for table public.hist_trans_mutasi_labu_darah
CREATE TABLE IF NOT EXISTS "hist_trans_mutasi_labu_darah" (
	"htmld_id" BIGINT NOT NULL,
	"tr_pen_labu_drh_tpld_id" BIGINT NOT NULL,
	"htmld_kode_labu" VARCHAR(30) NOT NULL,
	"htmld_status_labu" CHAR(1) NOT NULL,
	"htmld_tgl_mutasi" TIMESTAMP NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"htmld_noreg" VARCHAR(21) NULL DEFAULT NULL::character varying,
	"htmld_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mst_ruang_rs_msrrs_kode" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"htmld_norak" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"htmld_insertdate" TIMESTAMP NOT NULL,
	"htmld_userinsert" BIGINT NOT NULL,
	"htmld_lastupdate" TIMESTAMP NOT NULL,
	"htmld_userupdate" BIGINT NOT NULL,
	"ref_volume_labu_drh_rvlb_kd" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"htmld_status_lokasi_labu" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"htmld_volume_lain" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"mst_tmp_cool_brg_rs_mtcbrs_kd" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"htmld_no_baris" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("htmld_id"),
	CONSTRAINT "HIST_TRANS_MUTASI_LABU_DAR_R02" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "HIST_TRANS_MUTASI_LABU_DAR_R03" FOREIGN KEY ("mst_ruang_rs_msrrs_kode") REFERENCES "mst_ruang_rs" ("msrrs_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "HIST_TRANS_MUTASI_LABU_DAR_R04" FOREIGN KEY ("ref_volume_labu_drh_rvlb_kd") REFERENCES "ref_volume_labu_darah" ("rvlb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "HTMLD_TPLD_ID" ON "hist_trans_mutasi_labu_darah" ("tr_pen_labu_drh_tpld_id");
CREATE INDEX "HTMLD_TKPAS_ID" ON "hist_trans_mutasi_labu_darah" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX "HTMLD_KODE_LABU" ON "hist_trans_mutasi_labu_darah" ("htmld_kode_labu");
CREATE INDEX "HTMLD_MSRRS_KODE" ON "hist_trans_mutasi_labu_darah" ("mst_ruang_rs_msrrs_kode");
CREATE INDEX "HTMLD_NOMR" ON "hist_trans_mutasi_labu_darah" ("htmld_nomr");

-- Dumping data for table public.hist_trans_mutasi_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
