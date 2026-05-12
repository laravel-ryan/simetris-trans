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

-- Dumping structure for table public.trans_det_notifikasi_sistem
CREATE TABLE IF NOT EXISTS "trans_det_notifikasi_sistem" (
	"tdns_id" BIGINT NOT NULL,
	"tr_notif_sys_tns_id" BIGINT NOT NULL,
	"tdns_jam_mulai_tampil" TIMESTAMP NOT NULL,
	"tdns_jam_selesai_tampil" TIMESTAMP NOT NULL,
	"tdns_interval" BIGINT NULL DEFAULT NULL,
	"tdns_is_aktif" CHAR(1) NOT NULL,
	"tdns_lastupdate" TIMESTAMP NOT NULL,
	"tdns_userupdate" BIGINT NOT NULL,
	"tdns_min_toleransi" BIGINT NOT NULL,
	"tdns_jml_hari" BIGINT NOT NULL,
	PRIMARY KEY ("tdns_id"),
	CONSTRAINT "TRANS_DET_NOTIFIKASI_SISTEMR01" FOREIGN KEY ("tr_notif_sys_tns_id") REFERENCES "trans_notifikasi_sistem" ("tns_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TDNS_TNS_ID" ON "trans_det_notifikasi_sistem" ("tr_notif_sys_tns_id");

-- Dumping data for table public.trans_det_notifikasi_sistem: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
