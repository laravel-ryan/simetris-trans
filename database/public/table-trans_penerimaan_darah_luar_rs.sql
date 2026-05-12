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

-- Dumping structure for table public.trans_penerimaan_darah_luar_rs
CREATE TABLE IF NOT EXISTS "trans_penerimaan_darah_luar_rs" (
	"tpdlrs_id" BIGINT NOT NULL,
	"tpdlrs_no_permintaan" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tpdlrs_tgl_permintaan" TIMESTAMP NULL DEFAULT NULL,
	"tpdlrs_no_penerimaan" VARCHAR(30) NOT NULL,
	"tpdlrs_tgl_penerimaan" TIMESTAMP NOT NULL,
	"mst_ppkrs_mppkrs_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tpdlrs_nama_instansi" VARCHAR(100) NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"tpdlrs_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mst_peg_mpg_kode_terima" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tpdlrs_nama_peg_terima" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tpdlrs_nama_penyerah" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tpdlrs_isbatal" CHAR(1) NOT NULL DEFAULT '0',
	"tpdlrs_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tpdlrs_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tpdlrs_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tpdlrs_userbatal" BIGINT NULL DEFAULT NULL,
	"tpdlrs_insertdate" TIMESTAMP NOT NULL,
	"tpdlrs_userinsert" BIGINT NOT NULL,
	"tpdlrs_lastupdate" TIMESTAMP NOT NULL,
	"tpdlrs_userupdate" BIGINT NOT NULL,
	"tpdlrs_is_selesai" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("tpdlrs_id"),
	CONSTRAINT "TRANS_PENERIMAAN_DARAH_LUA_R02" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_PENERIMAAN_DARAH_LUA_R04" FOREIGN KEY ("tpdlrs_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TPDLRS_MPPKRS_KODE" ON "trans_penerimaan_darah_luar_rs" ("mst_ppkrs_mppkrs_kode");
CREATE INDEX "TPDLRS_TKPAS_ID" ON "trans_penerimaan_darah_luar_rs" ("trans_kunj_pasien_tkpas_id");

-- Dumping data for table public.trans_penerimaan_darah_luar_rs: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
