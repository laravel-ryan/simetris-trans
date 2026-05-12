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

-- Dumping structure for table public.trans_status_kunj_pasien
CREATE TABLE IF NOT EXISTS "trans_status_kunj_pasien" (
	"tskpas_noreg" VARCHAR(25) NOT NULL,
	"tskpas_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_status_kunj_kode_reg" CHAR(2) NOT NULL,
	"ref_status_kunj_kode_ply" CHAR(2) NOT NULL,
	"ref_status_kunj_kode_byr" CHAR(2) NOT NULL,
	"ref_status_kunj_kode_rgn" CHAR(2) NOT NULL,
	"ref_status_kunj_kode_piut" CHAR(2) NOT NULL,
	"tskpas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tskpas_userupdate" BIGINT NULL DEFAULT NULL,
	"tskpas_ket_belum_close" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tskpas_tgl_insert_alasan" TIMESTAMP NULL DEFAULT NULL,
	"tskpas_user_insert_alasan" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tskpas_noreg")
);
CREATE INDEX IF NOT EXISTS "TSKPAS_NOMR" ON "trans_status_kunj_pasien" ("tskpas_nomr");
CREATE INDEX "TSKPAS_REG_STATUS" ON "trans_status_kunj_pasien" ("tskpas_noreg", "ref_status_kunj_kode_byr");

-- Dumping data for table public.trans_status_kunj_pasien: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
