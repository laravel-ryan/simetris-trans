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

-- Dumping structure for table public.trans_stop_hari_rawat
CREATE TABLE IF NOT EXISTS "trans_stop_hari_rawat" (
	"tshrwt_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tshrwt_noreg" VARCHAR(21) NULL DEFAULT NULL::character varying,
	"tshrwt_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tshrwt_tgljam_stop" TIMESTAMP NULL DEFAULT NULL,
	"ref_cara_keluar_rck_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_keadaan_keluar_rkk_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tshrwt_is_meninggal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tshrwt_tgljam_meninggal" TIMESTAMP NULL DEFAULT NULL,
	"ref_sebab_meninggal_rsm_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tshrwt_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tshrwt_userupdate" BIGINT NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tshrwt_status_verif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tshrwt_tgl_verif" TIMESTAMP NULL DEFAULT NULL,
	"tshrwt_userverif" BIGINT NULL DEFAULT NULL,
	"tshrwt_is_buka_billing" CHAR(1) NOT NULL,
	"tshrwt_ket_buka_billing" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("tshrwt_id"),
	UNIQUE ("trans_kunj_pasien_tkpas_id"),
	CONSTRAINT "TRANS_STPHRRWT_TKPAS_ID_FK" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TSHRWT_TGLJAM_STOP" ON "trans_stop_hari_rawat" ("tshrwt_tgljam_stop");
CREATE INDEX "TSHRWT_MPG_KODE" ON "trans_stop_hari_rawat" ("mst_pegawai_mpg_kode");
CREATE INDEX "TSHRWT_NOMR" ON "trans_stop_hari_rawat" ("tshrwt_nomr");
CREATE INDEX "TSHRWT_NOREG" ON "trans_stop_hari_rawat" ("tshrwt_noreg");
CREATE INDEX "TSHRWT_RCK_KODE" ON "trans_stop_hari_rawat" ("ref_cara_keluar_rck_kode");
CREATE INDEX "TSHRWT_RKK_KODE" ON "trans_stop_hari_rawat" ("ref_keadaan_keluar_rkk_kode");

-- Dumping data for table public.trans_stop_hari_rawat: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
