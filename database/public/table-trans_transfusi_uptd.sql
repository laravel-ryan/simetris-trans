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

-- Dumping structure for table public.trans_transfusi_uptd
CREATE TABLE IF NOT EXISTS "trans_transfusi_uptd" (
	"ttu_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"ttu_noreg" VARCHAR(21) NOT NULL,
	"ttu_nomr" VARCHAR(15) NOT NULL,
	"ttu_tgl_monitoring" TIMESTAMP NULL DEFAULT NULL,
	"ttu_jam_mulai_transfusi" TIMESTAMP NULL DEFAULT NULL,
	"ttu_tahapan_transfusi_1" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ttu_tahapan_transfusi_2" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ttu_tahapan_transfusi_3" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ttu_tahapan_transfusi_4" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ttu_reaksi_transfusi_2" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ttu_reaksi_transfusi_3" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ttu_reaksi_transfusi_4" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ttu_jam_selesai_transfusi" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_input" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ttu_is_verif" CHAR(1) NOT NULL,
	"ttu_status_verif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_pegawai_mpg_kode_verif" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ttu_alasan_verif" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ttu_insertdate" TIMESTAMP NOT NULL,
	"ttu_userinsert" BIGINT NOT NULL,
	"ttu_lastupdate" TIMESTAMP NOT NULL,
	"ttu_userupdate" BIGINT NOT NULL,
	"ref_reak_transf_drh_rrtd_kode2" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_reak_transf_drh_rrtd_kode3" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_reak_transf_drh_rrtd_kode4" VARCHAR(3) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("ttu_id"),
	CONSTRAINT "TRANS_TRANSFUSI_UPTD_R01" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_TRANSFUSI_UPTD_R02" FOREIGN KEY ("ttu_nomr") REFERENCES "mst_pasien" ("mpas_norm") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_TRANSFUSI_UPTD_R05" FOREIGN KEY ("ref_reak_transf_drh_rrtd_kode2") REFERENCES "ref_reaksi_transfusi_darah" ("rrtd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_TRANSFUSI_UPTD_R06" FOREIGN KEY ("ref_reak_transf_drh_rrtd_kode3") REFERENCES "ref_reaksi_transfusi_darah" ("rrtd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_TRANSFUSI_UPTD_R07" FOREIGN KEY ("ref_reak_transf_drh_rrtd_kode4") REFERENCES "ref_reaksi_transfusi_darah" ("rrtd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TTU_TKPAS_ID" ON "trans_transfusi_uptd" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX "TTU_MPG_KODE_INPUT" ON "trans_transfusi_uptd" ("mst_pegawai_mpg_kode_input");
CREATE INDEX "TTU_MPG_KODE_VERIF" ON "trans_transfusi_uptd" ("mst_pegawai_mpg_kode_verif");
CREATE INDEX "TTU_NOMR" ON "trans_transfusi_uptd" ("ttu_nomr");
CREATE INDEX "TTU_NOREG" ON "trans_transfusi_uptd" ("ttu_noreg");

-- Dumping data for table public.trans_transfusi_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
