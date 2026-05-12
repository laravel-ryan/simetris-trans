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

-- Dumping structure for table public.trans_unit_pegawai
CREATE TABLE IF NOT EXISTS "trans_unit_pegawai" (
	"tup_id" BIGINT NOT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_unit_msu_kode" VARCHAR(10) NOT NULL,
	"tup_no_sk" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"tup_tgl_skmulai" TIMESTAMP NULL DEFAULT NULL,
	"tup_tgl_skakhir" TIMESTAMP NULL DEFAULT NULL,
	"tup_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tup_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tup_userupdate" BIGINT NULL DEFAULT NULL,
	"tup_tgl_sk_ditetapkan" TIMESTAMP NULL DEFAULT NULL,
	"mst_peg_mpg_kode_pengesah" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_jns_jabstruk_rjjabs_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tup_file" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tup_jenis_penugasan" CHAR(1) NOT NULL,
	"tup_file_double_penempatan" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tup_keterangan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"set_file_shar_serv_sfsserv_kod" VARCHAR(5) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("tup_id"),
	CONSTRAINT "TRANS_UNIT_PEGAWAI_FK2" FOREIGN KEY ("mst_unit_msu_kode") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "MST_UNIT_MSU_KODE_IDX_TUP" ON "trans_unit_pegawai" ("mst_unit_msu_kode");
CREATE INDEX "TUP_ISAKTIF" ON "trans_unit_pegawai" ("tup_isaktif");
CREATE INDEX "TUP_MPG_KODE" ON "trans_unit_pegawai" ("mst_pegawai_mpg_kode");
CREATE INDEX "TUP_MPG_KODE2" ON "trans_unit_pegawai" ("mst_peg_mpg_kode_pengesah");
CREATE INDEX "TUP_NO_SK" ON "trans_unit_pegawai" ("tup_no_sk");
CREATE INDEX "TUP_RJJABS_KODE" ON "trans_unit_pegawai" ("ref_jns_jabstruk_rjjabs_kode");

-- Dumping data for table public.trans_unit_pegawai: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
