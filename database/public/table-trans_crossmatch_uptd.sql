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

-- Dumping structure for table public.trans_crossmatch_uptd
CREATE TABLE IF NOT EXISTS "trans_crossmatch_uptd" (
	"tcu_id" BIGINT NOT NULL,
	"tcu_no_crossmatch" VARCHAR(20) NOT NULL,
	"tcu_tgl_crossmatch" TIMESTAMP NOT NULL,
	"tcu_is_pasien_rs" CHAR(1) NOT NULL,
	"mst_penrm_donor_mpdu_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"trans_labu_drh_tlabudrh_id" BIGINT NULL DEFAULT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"tcu_noreg" VARCHAR(21) NULL DEFAULT NULL::character varying,
	"tcu_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tr_smpl_pas_labu_drh_tspld_id" BIGINT NULL DEFAULT NULL,
	"tcu_id_sample" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_proses" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tcu_nama_pegawai_proses" VARCHAR(100) NOT NULL,
	"mst_pegawai_mpg_kode_verif" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tcu_nama_pegawai_verif" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tcu_tgl_crossmatch_verif" TIMESTAMP NULL DEFAULT NULL,
	"tcu_isverif" CHAR(1) NOT NULL,
	"tcu_isbatal" CHAR(1) NOT NULL,
	"tcu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tcu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tcu_userbatal" BIGINT NULL DEFAULT NULL,
	"tcu_insertdate" TIMESTAMP NOT NULL,
	"tcu_userinsert" BIGINT NOT NULL,
	"tcu_lastupdate" TIMESTAMP NOT NULL,
	"tcu_userupdate" BIGINT NOT NULL,
	"mst_pegawai_mpg_kode_pj" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tcu_nama_pegawai_pj" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tcu_tgl_crossmatch_pj" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("tcu_id"),
	CONSTRAINT "TRANS_CROSSMATCH_UPTD_R01" FOREIGN KEY ("mst_penrm_donor_mpdu_kode") REFERENCES "mst_penerima_donor_uptd" ("mpdu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_CROSSMATCH_UPTD_R02" FOREIGN KEY ("trans_labu_drh_tlabudrh_id") REFERENCES "trans_labu_darah" ("tlabudrh_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_CROSSMATCH_UPTD_R03" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_CROSSMATCH_UPTD_R04" FOREIGN KEY ("tr_smpl_pas_labu_drh_tspld_id") REFERENCES "trans_sample_pasien_labu_darah" ("tspld_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TCU_ID_SAMPLE" ON "trans_crossmatch_uptd" ("tcu_id_sample");
CREATE INDEX "TCU_MPDU_KODE" ON "trans_crossmatch_uptd" ("mst_penrm_donor_mpdu_kode");
CREATE INDEX "TCU_MPG_KODE_PJ" ON "trans_crossmatch_uptd" ("mst_pegawai_mpg_kode_pj");
CREATE INDEX "TCU_MPG_KODE_PROSES" ON "trans_crossmatch_uptd" ("mst_pegawai_mpg_kode_proses");
CREATE INDEX "TCU_MPG_KODE_VERIF" ON "trans_crossmatch_uptd" ("mst_pegawai_mpg_kode_verif");
CREATE INDEX "TCU_NOMR" ON "trans_crossmatch_uptd" ("tcu_nomr");
CREATE INDEX "TCU_TLABUDRH_ID" ON "trans_crossmatch_uptd" ("trans_labu_drh_tlabudrh_id");
CREATE INDEX "TCU_TKPAS_ID" ON "trans_crossmatch_uptd" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX "TCU_TSPLD_ID" ON "trans_crossmatch_uptd" ("tr_smpl_pas_labu_drh_tspld_id");

-- Dumping data for table public.trans_crossmatch_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
