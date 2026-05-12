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

-- Dumping structure for table public.trans_distribusi_labu_darah
CREATE TABLE IF NOT EXISTS "trans_distribusi_labu_darah" (
	"tdld_id" BIGINT NOT NULL,
	"tdld_no" VARCHAR(30) NOT NULL,
	"trans_ruang_rawat_trrwt_id" BIGINT NULL DEFAULT NULL,
	"tdld_tgl_distribusi" TIMESTAMP NOT NULL,
	"tdld_pengambil" VARCHAR(100) NOT NULL,
	"tdld_is_batal" CHAR(1) NOT NULL,
	"tdld_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tdld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tdld_userbatal" BIGINT NULL DEFAULT NULL,
	"tdld_insertdate" TIMESTAMP NOT NULL,
	"tdld_userinsert" BIGINT NOT NULL,
	"tdld_lastupdate" TIMESTAMP NOT NULL,
	"tdld_userupdate" BIGINT NOT NULL,
	"tdld_is_reaksi" CHAR(1) NOT NULL,
	"ref_reak_transf_drh_rrtd_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tdld_tgl_reaksi" TIMESTAMP NULL DEFAULT NULL,
	"tdld_user_input_reaksi" BIGINT NULL DEFAULT NULL,
	"tdld_no_wo" BIGINT NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_unit_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("tdld_id"),
	UNIQUE ("tdld_no"),
	CONSTRAINT "TRANS_DISTRIBUSI_LABU_DARAHR01" FOREIGN KEY ("ref_alasan_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_DISTRIBUSI_LABU_DARAHR02" FOREIGN KEY ("trans_ruang_rawat_trrwt_id") REFERENCES "trans_ruang_rawat" ("trrwt_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_DISTRIBUSI_LABU_DARAHR03" FOREIGN KEY ("ref_reak_transf_drh_rrtd_kode") REFERENCES "ref_reaksi_transfusi_darah" ("rrtd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_DISTRIBUSI_LABU_DARAHR04" FOREIGN KEY ("mst_unit_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TDLD_TRRWT_ID" ON "trans_distribusi_labu_darah" ("trans_ruang_rawat_trrwt_id");

-- Dumping data for table public.trans_distribusi_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
