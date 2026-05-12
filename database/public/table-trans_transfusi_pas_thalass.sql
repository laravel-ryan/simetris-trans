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

-- Dumping structure for table public.trans_transfusi_pas_thalass
CREATE TABLE IF NOT EXISTS "trans_transfusi_pas_thalass" (
	"ttpt_id" BIGINT NOT NULL,
	"trans_reg_penya_khus_trpk_id" BIGINT NOT NULL,
	"ttpt_transfusi_dependent" CHAR(1) NOT NULL,
	"ttpt_bulan_mulai_transfusi" TIMESTAMP NULL DEFAULT NULL,
	"ttpt_freq_transfusi" BIGINT NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NOT NULL,
	"ttpt_tgl_terakhir_transfusi" TIMESTAMP NULL DEFAULT NULL,
	"ttpt_tgl_first_chelat_therapy" TIMESTAMP NULL DEFAULT NULL,
	"ref_chelat_agent_tha_rcat_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"ttpt_insertdate" TIMESTAMP NOT NULL,
	"ttpt_userinsert" BIGINT NOT NULL,
	"ttpt_lastupdate" TIMESTAMP NOT NULL,
	"ttpt_userupdate" BIGINT NOT NULL,
	"ttpt_rhesus" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("ttpt_id")
);
CREATE INDEX IF NOT EXISTS "TTPT_TRPK_ID" ON "trans_transfusi_pas_thalass" ("trans_reg_penya_khus_trpk_id");

-- Dumping data for table public.trans_transfusi_pas_thalass: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
