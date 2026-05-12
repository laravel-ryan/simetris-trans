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

-- Dumping structure for table public.trans_request_donor
CREATE TABLE IF NOT EXISTS "trans_request_donor" (
	"trd_id" BIGINT NOT NULL,
	"trans_med_checkup_tmcp_id" BIGINT NOT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NOT NULL,
	"trd_isbatal" CHAR(1) NOT NULL,
	"trd_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"trd_insertdate" TIMESTAMP NOT NULL,
	"trd_userinsert" BIGINT NOT NULL,
	"trd_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"trd_userbatal" BIGINT NULL DEFAULT NULL,
	"trd_lastupdate" TIMESTAMP NOT NULL,
	"trd_userupdate" BIGINT NOT NULL,
	"trd_tanggal_rencana" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("trd_id")
);
CREATE INDEX IF NOT EXISTS "TRD_RJDRH_KODE" ON "trans_request_donor" ("ref_jenis_darah_rjdrh_kode");
CREATE INDEX "TRD_TMCP_ID" ON "trans_request_donor" ("trans_med_checkup_tmcp_id");

-- Dumping data for table public.trans_request_donor: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
