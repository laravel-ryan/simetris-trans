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

-- Dumping structure for table public.trans_uji_golongan_darah_uptd
CREATE TABLE IF NOT EXISTS "trans_uji_golongan_darah_uptd" (
	"tugdu_id" BIGINT NOT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tugdu_rhesus" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tugdu_hasil" VARCHAR(1) NULL DEFAULT NULL::character varying,
	"tugdu_keterangan_hasil" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tugdu_isbatal" CHAR(1) NOT NULL,
	"tugdu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tugdu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tugdu_userbatal" BIGINT NULL DEFAULT NULL,
	"tugdu_insertdate" TIMESTAMP NOT NULL,
	"tugdu_userinsert" BIGINT NOT NULL,
	"tugdu_lastupdate" TIMESTAMP NOT NULL,
	"tugdu_userupdate" BIGINT NOT NULL,
	"trans_crossmatch_uptd_tcu_id" BIGINT NOT NULL,
	PRIMARY KEY ("tugdu_id"),
	CONSTRAINT "TRANS_UJI_GOLONGAN_DARAH_U_R05" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TUGDU_TCU_ID" ON "trans_uji_golongan_darah_uptd" ("trans_crossmatch_uptd_tcu_id");

-- Dumping data for table public.trans_uji_golongan_darah_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
